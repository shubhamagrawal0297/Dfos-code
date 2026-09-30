<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@06072026#sub_section - Add parent_section_id and is_sub_section for sub-section hierarchy on form_via_form_main_sections

class Migration_Add_parent_section_id_and_is_sub_section_to_form_via_form_main_sections_table extends CI_Migration {

    protected $table = 'form_via_form_main_sections';
    protected $indexName = 'idx_parent_section_id';

    protected function _runAlter($sql)
    {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $result = $this->db->query($sql);
        $error = $this->db->error();
        $this->db->db_debug = $dbDebug;

        return array(
            'success' => ($result !== FALSE && (int) $error['code'] === 0),
            'message' => $error['message'] ?? '',
        );
    }

    protected function _indexExists($table, $indexName)
    {
        $database = $this->db->database;
        $query = $this->db->query("
            SELECT COUNT(1) AS count
            FROM information_schema.statistics
            WHERE table_schema = '{$database}'
              AND table_name = '{$table}'
              AND index_name = '{$indexName}'
        ");

        return ((int) $query->row()->count > 0);
    }

    public function up()
    {
        if (!$this->db->table_exists($this->table)) {
            echo "Table '{$this->table}' does not exist.\n";
            return;
        }

        $columnsToAdd = array();

        if (!$this->db->field_exists('parent_section_id', $this->table)) {
            //@mitesh@06072026#sub_section - Self-FK to fvf_section_id; NULL means main section row
            $columnsToAdd[] = "ADD COLUMN `parent_section_id` INT UNSIGNED NULL COMMENT 'Self-reference to fvf_section_id; NULL = main section, value = parent section for sub-sections'";
        } else {
            echo "Column 'parent_section_id' already exists on '{$this->table}'.\n";
        }

        if (!$this->db->field_exists('is_sub_section', $this->table)) {
            //@mitesh@06072026#sub_section - 1 = sub-section row; NULL/0 = normal main section
            $columnsToAdd[] = "ADD COLUMN `is_sub_section` TINYINT(1) NULL COMMENT '1 = sub-section row, 0 or NULL = main/normal section'";
        } else {
            echo "Column 'is_sub_section' already exists on '{$this->table}'.\n";
        }

        if (!empty($columnsToAdd)) {
            $columnSql = implode(",\n", $columnsToAdd);
            //@mitesh@06072026#sub_section - No DEFAULT on columns to avoid full table rewrite on large form_via_form_main_sections
            $attempts = array(
                "ALTER TABLE `{$this->table}`\n{$columnSql},\nALGORITHM=INSTANT",
                "ALTER TABLE `{$this->table}`\n{$columnSql},\nALGORITHM=INPLACE, LOCK=NONE",
                "ALTER TABLE `{$this->table}`\n{$columnSql}",
            );

            echo "Altering '{$this->table}' to add sub-section columns...\n";

            $added = FALSE;
            foreach ($attempts as $index => $sql) {
                $label = ($index === 0) ? 'ALGORITHM=INSTANT' : (($index === 1) ? 'ALGORITHM=INPLACE, LOCK=NONE' : 'default ALTER');
                echo "Trying {$label}...\n";

                $result = $this->_runAlter($sql);
                if ($result['success']) {
                    echo "Sub-section columns added using {$label}.\n";
                    $added = TRUE;
                    break;
                }

                echo "Failed ({$result['message']}).\n";
            }

            if (!$added) {
                show_error("Failed to add sub-section columns to '{$this->table}' after all ALTER attempts.");
            }
        }

        if (!$this->_indexExists($this->table, $this->indexName)) {
            //@mitesh@06072026#sub_section - Index for parent-child section lookups (separate ALTER from column add)
            $indexAttempts = array(
                "ALTER TABLE `{$this->table}` ADD INDEX `{$this->indexName}` (`parent_section_id`), ALGORITHM=INPLACE, LOCK=NONE",
                "ALTER TABLE `{$this->table}` ADD INDEX `{$this->indexName}` (`parent_section_id`)",
            );

            echo "Adding index '{$this->indexName}' on '{$this->table}.parent_section_id'...\n";

            $indexed = FALSE;
            foreach ($indexAttempts as $sql) {
                $result = $this->_runAlter($sql);
                if ($result['success']) {
                    echo "Index '{$this->indexName}' created on '{$this->table}'.\n";
                    $indexed = TRUE;
                    break;
                }

                echo "Failed ({$result['message']}).\n";
            }

            if (!$indexed) {
                show_error("Failed to add index '{$this->indexName}' on '{$this->table}'.");
            }
        } else {
            echo "Index '{$this->indexName}' already exists on '{$this->table}'.\n";
        }
    }

    public function down()
    {
        if (!$this->db->table_exists($this->table)) {
            echo "Table '{$this->table}' does not exist.\n";
            return;
        }

        if ($this->_indexExists($this->table, $this->indexName)) {
            $dropIndexAttempts = array(
                "ALTER TABLE `{$this->table}` DROP INDEX `{$this->indexName}`, ALGORITHM=INPLACE, LOCK=NONE",
                "ALTER TABLE `{$this->table}` DROP INDEX `{$this->indexName}`",
            );

            foreach ($dropIndexAttempts as $sql) {
                $result = $this->_runAlter($sql);
                if ($result['success']) {
                    echo "Index '{$this->indexName}' dropped from '{$this->table}'.\n";
                    break;
                }
            }
        }

        $columnsToDrop = array();

        if ($this->db->field_exists('is_sub_section', $this->table)) {
            $columnsToDrop[] = "DROP COLUMN `is_sub_section`";
        }

        if ($this->db->field_exists('parent_section_id', $this->table)) {
            $columnsToDrop[] = "DROP COLUMN `parent_section_id`";
        }

        if (empty($columnsToDrop)) {
            echo "No sub-section columns to drop from '{$this->table}'.\n";
            return;
        }

        $dropSql = implode(",\n", $columnsToDrop);
        $attempts = array(
            "ALTER TABLE `{$this->table}`\n{$dropSql},\nALGORITHM=INSTANT",
            "ALTER TABLE `{$this->table}`\n{$dropSql}",
        );

        foreach ($attempts as $sql) {
            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Sub-section columns dropped from '{$this->table}'.\n";
                return;
            }
        }

        show_error("Failed to drop sub-section columns from '{$this->table}'.");
    }
}
