<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Widen form_via_form_main_audit_answers.fvf_section_name from VARCHAR to TEXT.
 * Idempotent: skips when already TEXT / mediumtext / longtext.
 * VARCHAR -> TEXT is lossless (wider type); no row rewrite of values is required.
 * Uses online DDL attempts first to reduce lock impact on large tables.
 *
 * //@mitesh@16092026#FvfSectionNameText
 */
class Migration_Alter_fvf_section_name_to_text_on_form_via_form_main_audit_answers_table extends CI_Migration {

    protected $table = 'form_via_form_main_audit_answers';
    protected $column = 'fvf_section_name';

    protected function _runAlter($sql)
    {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $result = $this->db->query($sql);
        $error = $this->db->error();
        $this->db->db_debug = $dbDebug;

        return array(
            'success' => ($result !== FALSE && (int) $error['code'] === 0),
            'message' => isset($error['message']) ? $error['message'] : '',
        );
    }

    protected function _getColumnMeta()
    {
        $sql = "SELECT DATA_TYPE, IS_NULLABLE, CHARACTER_SET_NAME, COLLATION_NAME, COLUMN_TYPE
                FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND COLUMN_NAME = ?
                LIMIT 1";
        return $this->db->query($sql, array($this->table, $this->column))->row();
    }

    public function up()
    {
        if (!$this->db->table_exists($this->table)) {
            echo "Table '{$this->table}' does not exist. Skipping.\n";
            return;
        }

        if (!$this->db->field_exists($this->column, $this->table)) {
            echo "Column '{$this->column}' does not exist on '{$this->table}'. Skipping.\n";
            return;
        }

        $meta = $this->_getColumnMeta();
        if (!$meta) {
            echo "Could not read column metadata for '{$this->column}'. Skipping.\n";
            return;
        }

        $dataType = strtolower((string) $meta->DATA_TYPE);
        if ($dataType === 'text' || $dataType === 'mediumtext' || $dataType === 'longtext') {
            echo "Column '{$this->column}' is already {$meta->COLUMN_TYPE}. No change needed.\n";
            return;
        }

        if ($dataType !== 'varchar' && $dataType !== 'char') {
            echo "Column '{$this->column}' has unsupported type '{$meta->COLUMN_TYPE}'. Skipping.\n";
            return;
        }

        $nullSql = (strtoupper((string) $meta->IS_NULLABLE) === 'YES') ? 'NULL' : 'NOT NULL';
        $charsetSql = '';
        if (!empty($meta->CHARACTER_SET_NAME) && !empty($meta->COLLATION_NAME)) {
            $charsetSql = ' CHARACTER SET `' . $meta->CHARACTER_SET_NAME . '` COLLATE `' . $meta->COLLATION_NAME . '`';
        }

        // Prefer online/low-lock ALTER for large tables; fall back to default copy if needed.
        // INSTANT is omitted: VARCHAR -> TEXT is not an INSTANT-compatible change.
        $modifySql = "MODIFY COLUMN `{$this->column}` TEXT{$charsetSql} {$nullSql}";
        $attempts = array(
            "ALTER TABLE `{$this->table}` {$modifySql}, ALGORITHM=INPLACE, LOCK=NONE",
            "ALTER TABLE `{$this->table}` {$modifySql}, ALGORITHM=INPLACE, LOCK=SHARED",
            "ALTER TABLE `{$this->table}` {$modifySql}",
        );

        echo "Altering '{$this->table}.{$this->column}' from {$meta->COLUMN_TYPE} to TEXT...\n";

        foreach ($attempts as $index => $sql) {
            if ($index === 0) {
                $label = 'ALGORITHM=INPLACE, LOCK=NONE';
            } elseif ($index === 1) {
                $label = 'ALGORITHM=INPLACE, LOCK=SHARED';
            } else {
                $label = 'default ALTER';
            }

            echo "Trying {$label}...\n";
            $result = $this->_runAlter($sql);
            if ($result['success']) {
                $after = $this->_getColumnMeta();
                $afterType = $after ? $after->COLUMN_TYPE : 'TEXT';
                echo "Column '{$this->column}' updated to {$afterType} using {$label}. Data preserved.\n";
                return;
            }

            echo "Failed ({$result['message']}).\n";
        }

        show_error("Failed to alter {$this->table}.{$this->column} to TEXT after all ALTER attempts.");
    }

    public function down()
    {
        // Intentionally empty: TEXT -> VARCHAR can truncate long section names.
        echo "Down migration skipped for '{$this->column}' to avoid possible data truncation.\n";
    }
}
