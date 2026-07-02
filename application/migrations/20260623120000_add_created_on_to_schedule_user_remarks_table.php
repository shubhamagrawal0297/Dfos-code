<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@23062026#ScheduleRemarkCreatedOn - Add created_on to schedule_user_remarks

class Migration_Add_created_on_to_schedule_user_remarks_table extends CI_Migration {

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

    public function up()
    {
        $table = 'schedule_user_remarks';

        if (!$this->db->table_exists($table)) {
            echo "Table '{$table}' does not exist.\n";
            return;
        }

        if ($this->db->field_exists('created_on', $table)) {
            echo "Column 'created_on' already exists on '{$table}'.\n";
            return;
        }

        if (!$this->db->field_exists('created_at', $table)) {
            echo "Column 'created_at' does not exist on '{$table}'. Cannot backfill created_on.\n";
            return;
        }

        $afterClause = ' AFTER `created_at`';
        $attempts = array(
            "ALTER TABLE `{$table}` ADD COLUMN `created_on` DATETIME NULL DEFAULT NULL COMMENT 'Remark created on'{$afterClause}, ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` ADD COLUMN `created_on` DATETIME NULL DEFAULT NULL COMMENT 'Remark created on'{$afterClause}, ALGORITHM=INPLACE, LOCK=NONE",
            "ALTER TABLE `{$table}` ADD COLUMN `created_on` DATETIME NULL DEFAULT NULL COMMENT 'Remark created on'{$afterClause}",
        );

        echo "Adding 'created_on' to '{$table}'...\n";

        $added = FALSE;
        foreach ($attempts as $index => $sql) {
            $label = ($index === 0) ? 'ALGORITHM=INSTANT' : (($index === 1) ? 'ALGORITHM=INPLACE' : 'default ALTER');
            echo "Trying {$label}...\n";

            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Column 'created_on' added using {$label}.\n";
                $added = TRUE;
                break;
            }

            echo "Failed ({$result['message']}).\n";
        }

        if (!$added) {
            show_error('Failed to add created_on column after all ALTER attempts.');
        }

        $this->db->query("UPDATE `{$table}` SET `created_on` = `created_at` WHERE `created_on` IS NULL AND `created_at` IS NOT NULL");
        $affected = $this->db->affected_rows();
        echo "Backfilled 'created_on' from 'created_at' for {$affected} row(s).\n";
    }

    public function down()
    {
        $table = 'schedule_user_remarks';

        if (!$this->db->table_exists($table)) {
            echo "Table '{$table}' does not exist.\n";
            return;
        }

        if (!$this->db->field_exists('created_on', $table)) {
            echo "Column 'created_on' does not exist on '{$table}'.\n";
            return;
        }

        $attempts = array(
            "ALTER TABLE `{$table}` DROP COLUMN `created_on`, ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` DROP COLUMN `created_on`",
        );

        foreach ($attempts as $sql) {
            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Column 'created_on' dropped from '{$table}'.\n";
                return;
            }
        }

        show_error('Failed to drop created_on column.');
    }
}
