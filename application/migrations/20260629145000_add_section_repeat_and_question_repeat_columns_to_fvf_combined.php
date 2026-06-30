<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@29062026#fvf_combined-repeat-columns - Add section/question repeat ids for combined rows

class Migration_Add_section_repeat_and_question_repeat_columns_to_fvf_combined extends CI_Migration {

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

    protected function _addColumnsWithFallback($table, $columns)
    {
        $columnSql = implode(",\n", $columns);
        $attempts = array(
            "ALTER TABLE `{$table}`\n{$columnSql},\nALGORITHM=INSTANT",
            "ALTER TABLE `{$table}`\n{$columnSql},\nALGORITHM=INPLACE, LOCK=NONE",
            "ALTER TABLE `{$table}`\n{$columnSql}",
        );

        foreach ($attempts as $index => $sql) {
            $label = ($index === 0) ? 'ALGORITHM=INSTANT' : (($index === 1) ? 'ALGORITHM=INPLACE, LOCK=NONE' : 'default ALTER');
            echo "Trying {$label}...\n";

            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Columns updated using {$label}.\n";
                return TRUE;
            }

            echo "Failed ({$result['message']}).\n";
        }

        return FALSE;
    }

    public function up() {
        $table = 'fvf_combined';

        if (!$this->db->table_exists($table)) {
            echo "Table '{$table}' does not exist.\n";
            return;
        }

        $columnsToAdd = array();
        
        if (!$this->db->field_exists('question_repeat_id', $table)) {
            $columnsToAdd[] = "ADD COLUMN `question_repeat_id` INT NULL DEFAULT NULL";
        } else {
            echo "Column 'question_repeat_id' already exists on '{$table}'.\n";
        }

        if (empty($columnsToAdd)) {
            echo "No new columns to add on '{$table}'.\n";
            return;
        }

        echo "Altering '{$table}' to add repeat id columns...\n";

        if (!$this->_addColumnsWithFallback($table, $columnsToAdd)) {
            show_error("Failed to alter '{$table}' after all ALTER attempts.");
        }
    }

    public function down() {
        $table = 'fvf_combined';

        if (!$this->db->table_exists($table)) {
            echo "Table '{$table}' does not exist.\n";
            return;
        }

        $columnsToDrop = array();

        if ($this->db->field_exists('question_repeat_id', $table)) {
            $columnsToDrop[] = "DROP COLUMN `question_repeat_id`";
        }

        if (empty($columnsToDrop)) {
            echo "No repeat id columns to drop from '{$table}'.\n";
            return;
        }

        $dropSql = implode(",\n", $columnsToDrop);
        $attempts = array(
            "ALTER TABLE `{$table}`\n{$dropSql},\nALGORITHM=INSTANT",
            "ALTER TABLE `{$table}`\n{$dropSql}",
        );

        foreach ($attempts as $sql) {
            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Repeat id columns dropped from '{$table}'.\n";
                return;
            }
        }

        show_error("Failed to drop repeat id columns from '{$table}'.");
    }
}
