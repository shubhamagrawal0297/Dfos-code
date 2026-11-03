<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@22102026#fvf_combined-opt-answer-remark - Nullable remark column; existing rows stay NULL

class Migration_Add_fvf_main_op_quest_answer_remark_to_fvf_combined extends CI_Migration {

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

    public function up()
    {
        $table = 'fvf_combined';
        $column = 'fvf_main_op_quest_answer_remark';

        if (!$this->db->table_exists($table)) {
            echo "Table '{$table}' does not exist.\n";
            return;
        }

        if ($this->db->field_exists($column, $table)) {
            echo "Column '{$column}' already exists on '{$table}'.\n";
            return;
        }

        $addSql = "ADD COLUMN `{$column}` TEXT NULL DEFAULT NULL";
        $attempts = array(
            "ALTER TABLE `{$table}`\n{$addSql},\nALGORITHM=INSTANT",
            "ALTER TABLE `{$table}`\n{$addSql},\nALGORITHM=INPLACE, LOCK=NONE",
            "ALTER TABLE `{$table}`\n{$addSql}",
        );

        echo "Altering '{$table}' to add '{$column}'...\n";

        foreach ($attempts as $index => $sql) {
            $label = ($index === 0) ? 'ALGORITHM=INSTANT' : (($index === 1) ? 'ALGORITHM=INPLACE, LOCK=NONE' : 'default ALTER');
            echo "Trying {$label}...\n";

            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Column '{$column}' added using {$label}. Existing rows stay NULL.\n";
                return;
            }

            echo "Failed ({$result['message']}).\n";
        }

        show_error("Failed to add '{$column}' on '{$table}' after all ALTER attempts.");
    }

    public function down()
    {
        $table = 'fvf_combined';
        $column = 'fvf_main_op_quest_answer_remark';

        if (!$this->db->table_exists($table) || !$this->db->field_exists($column, $table)) {
            echo "Column '{$column}' is not present on '{$table}'.\n";
            return;
        }

        $dropSql = "DROP COLUMN `{$column}`";
        $attempts = array(
            "ALTER TABLE `{$table}`\n{$dropSql},\nALGORITHM=INSTANT",
            "ALTER TABLE `{$table}`\n{$dropSql}",
        );

        foreach ($attempts as $sql) {
            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Column '{$column}' dropped from '{$table}'.\n";
                return;
            }
        }

        show_error("Failed to drop '{$column}' from '{$table}'.");
    }
}
