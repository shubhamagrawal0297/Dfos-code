<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@17062026#AuditAnswerDeletedBy - Track user who soft-deleted audit answer rows

class Migration_Add_deleted_by_to_form_via_form_main_audit_answers_table extends CI_Migration {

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

    public function up() {
        $table = 'form_via_form_main_audit_answers';

        if ($this->db->field_exists('deleted_by', $table)) {
            echo "Column 'deleted_by' already exists on '{$table}'.\n";
            return;
        }

        $attempts = array(
            "ALTER TABLE `{$table}` ADD COLUMN `deleted_by` INT NULL DEFAULT NULL, ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` ADD COLUMN `deleted_by` INT NULL DEFAULT NULL, ALGORITHM=INPLACE, LOCK=NONE",
            "ALTER TABLE `{$table}` ADD COLUMN `deleted_by` INT NULL DEFAULT NULL",
        );

        echo "Adding 'deleted_by' to '{$table}'...\n";

        foreach ($attempts as $index => $sql) {
            $label = ($index === 0) ? 'ALGORITHM=INSTANT' : (($index === 1) ? 'ALGORITHM=INPLACE' : 'default ALTER');
            echo "Trying {$label}...\n";

            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Column 'deleted_by' added using {$label}.\n";
                return;
            }

            echo "Failed ({$result['message']}).\n";
        }

        show_error('Failed to add deleted_by column after all ALTER attempts.');
    }

    public function down() {
        $table = 'form_via_form_main_audit_answers';

        if (!$this->db->field_exists('deleted_by', $table)) {
            echo "Column 'deleted_by' does not exist on '{$table}'.\n";
            return;
        }

        $attempts = array(
            "ALTER TABLE `{$table}` DROP COLUMN `deleted_by`, ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` DROP COLUMN `deleted_by`",
        );

        foreach ($attempts as $sql) {
            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Column 'deleted_by' dropped from '{$table}'.\n";
                return;
            }
        }

        show_error('Failed to drop deleted_by column.');
    }
}
