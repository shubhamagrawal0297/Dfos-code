<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@20251201 - Update fvf_main_field_option_value datatype to VARCHAR in fvf_field_options table
class Migration_Update_clm_datatype_fvf_main_field_option_value_to_fvf_field_options_table extends CI_Migration {

    public function up() {
        // Check the column data type before altering
        $query = $this->db->query("SHOW COLUMNS FROM `form_via_form_main_field_options` LIKE 'fvf_main_field_option_value'");
        $column = $query->row();
        
        if ($column && stripos($column->Type, 'VARCHAR') === false) {
            // Alter the table only if module_id is not already TEXT
            $this->db->query("ALTER TABLE `form_via_form_main_field_options` CHANGE COLUMN `fvf_main_field_option_value` `fvf_main_field_option_value` VARCHAR(50) NULL DEFAULT NULL AFTER `fvf_main_field_option_name`");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
