<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@28102026#auditQnHide - Secondary form switch for dynamic question hide by main form audit id

class Migration_Add_enable_dynamic_question_hide_to_form_via_form_main_forms extends CI_Migration {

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
        $table = 'form_via_form_main_forms';

        if ($this->db->field_exists('enable_dynamic_question_hide', $table)) {
            echo "Column 'enable_dynamic_question_hide' already exists on '{$table}'.\n";
            return;
        }

        if ($this->db->field_exists('enable_audit_question_hide', $table)) {
            $this->renameAuditQuestionHideColumn($table);
            return;
        }

        $attempts = array(
            "ALTER TABLE `{$table}` ADD COLUMN `enable_dynamic_question_hide` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Enable dynamic question hide on this secondary form', ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` ADD COLUMN `enable_dynamic_question_hide` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Enable dynamic question hide on this secondary form', ALGORITHM=INPLACE, LOCK=NONE",
            "ALTER TABLE `{$table}` ADD COLUMN `enable_dynamic_question_hide` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Enable dynamic question hide on this secondary form'",
        );

        echo "Adding 'enable_dynamic_question_hide' to '{$table}'...\n";
        $this->runUntilSuccess($attempts, "Column 'enable_dynamic_question_hide' added using %s.\n", 'Failed to add enable_dynamic_question_hide column after all ALTER attempts.');
    }

    public function down()
    {
        $table = 'form_via_form_main_forms';

        if (!$this->db->field_exists('enable_dynamic_question_hide', $table)) {
            echo "Column 'enable_dynamic_question_hide' does not exist on '{$table}'.\n";
            return;
        }

        $attempts = array(
            "ALTER TABLE `{$table}` DROP COLUMN `enable_dynamic_question_hide`, ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` DROP COLUMN `enable_dynamic_question_hide`",
        );

        $this->runUntilSuccess($attempts, "Column 'enable_dynamic_question_hide' dropped from '{$table}'.\n", 'Failed to drop enable_dynamic_question_hide column.');
    }

    //@kiran@28102026#auditQnHide - Keep databases that already added the first column name
    private function renameAuditQuestionHideColumn($table)
    {
        $attempts = array(
            "ALTER TABLE `{$table}` RENAME COLUMN `enable_audit_question_hide` TO `enable_dynamic_question_hide`, ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` CHANGE COLUMN `enable_audit_question_hide` `enable_dynamic_question_hide` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Enable dynamic question hide on this secondary form', ALGORITHM=INPLACE, LOCK=NONE",
            "ALTER TABLE `{$table}` CHANGE COLUMN `enable_audit_question_hide` `enable_dynamic_question_hide` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Enable dynamic question hide on this secondary form'",
        );

        echo "Renaming 'enable_audit_question_hide' to 'enable_dynamic_question_hide'...\n";
        $this->runUntilSuccess($attempts, "Column renamed using %s.\n", 'Failed to rename enable_audit_question_hide column after all ALTER attempts.');
    }

    private function runUntilSuccess($attempts, $successTemplate, $errorMessage)
    {
        foreach ($attempts as $index => $sql) {
            $label = ($index === 0) ? 'ALGORITHM=INSTANT' : (($index === 1) ? 'ALGORITHM=INPLACE' : 'default ALTER');
            echo "Trying {$label}...\n";

            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo sprintf($successTemplate, $label);
                return;
            }

            echo "Failed ({$result['message']}).\n";
        }

        show_error($errorMessage);
    }
}
