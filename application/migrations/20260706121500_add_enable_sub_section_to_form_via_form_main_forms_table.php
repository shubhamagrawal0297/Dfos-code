<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@06072026#sub_section - Add enable_sub_section on form_via_form_main_forms to gate sub-section UI per checksheet (NULL/0=off, 1=on)

class Migration_Add_enable_sub_section_to_form_via_form_main_forms_table extends CI_Migration {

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

        if (!$this->db->table_exists($table)) {
            echo "Table '{$table}' does not exist.\n";
            return;
        }

        if ($this->db->field_exists('enable_sub_section', $table)) {
            echo "Column 'enable_sub_section' already exists on '{$table}'.\n";
            return;
        }

        //@mitesh@06072026#sub_section - TINYINT(1) NULL with no DEFAULT for fast metadata-only ALTER on large table
        $attempts = array(
            "ALTER TABLE `{$table}` ADD COLUMN `enable_sub_section` TINYINT(1) NULL COMMENT 'Enable sub-sections inside main sections (NULL or 0 = disabled, 1 = enabled)', ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` ADD COLUMN `enable_sub_section` TINYINT(1) NULL COMMENT 'Enable sub-sections inside main sections (NULL or 0 = disabled, 1 = enabled)', ALGORITHM=INPLACE, LOCK=NONE",
            "ALTER TABLE `{$table}` ADD COLUMN `enable_sub_section` TINYINT(1) NULL COMMENT 'Enable sub-sections inside main sections (NULL or 0 = disabled, 1 = enabled)'",
        );

        echo "Adding 'enable_sub_section' to '{$table}'...\n";

        foreach ($attempts as $index => $sql) {
            $label = ($index === 0) ? 'ALGORITHM=INSTANT' : (($index === 1) ? 'ALGORITHM=INPLACE, LOCK=NONE' : 'default ALTER');
            echo "Trying {$label}...\n";

            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Column 'enable_sub_section' added using {$label}.\n";
                return;
            }

            echo "Failed ({$result['message']}).\n";
        }

        show_error("Failed to add enable_sub_section column to '{$table}' after all ALTER attempts.");
    }

    public function down()
    {
        $table = 'form_via_form_main_forms';

        if (!$this->db->table_exists($table)) {
            echo "Table '{$table}' does not exist.\n";
            return;
        }

        if (!$this->db->field_exists('enable_sub_section', $table)) {
            echo "Column 'enable_sub_section' does not exist on '{$table}'.\n";
            return;
        }

        $attempts = array(
            "ALTER TABLE `{$table}` DROP COLUMN `enable_sub_section`, ALGORITHM=INSTANT",
            "ALTER TABLE `{$table}` DROP COLUMN `enable_sub_section`",
        );

        foreach ($attempts as $sql) {
            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Column 'enable_sub_section' dropped from '{$table}'.\n";
                return;
            }
        }

        show_error("Failed to drop enable_sub_section column from '{$table}'.");
    }
}
