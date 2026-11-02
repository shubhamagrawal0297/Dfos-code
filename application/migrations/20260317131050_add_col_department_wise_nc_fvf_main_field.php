<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_col_department_wise_nc_fvf_main_field extends CI_Migration {

    public function up() {
        if($this->db->table_exists('form_via_form_main_fields')) {
            if (!$this->db->field_exists('is_department_wise_nc', 'form_via_form_main_fields')) {
                $this->db->query("ALTER TABLE `form_via_form_main_fields` ADD `is_department_wise_nc` TINYINT(4) NOT NULL DEFAULT '0' AFTER `is_nc_flag`;");
            } else {
                echo "Column 'is_department_wise_nc' already exists in table 'form_via_form_main_fields'.";
            }
        } else {
            echo "Table 'form_via_form_main_fields' does not exist.";
        }
    }

    public function down() {
        if($this->db->table_exists('form_via_form_main_fields')) {
            if ($this->db->field_exists('is_department_wise_nc', 'form_via_form_main_fields')) {
                $this->db->query("ALTER TABLE `form_via_form_main_fields` DROP `is_department_wise_nc`;");
            } else {
                echo "Column 'is_department_wise_nc' does not exist in table 'form_via_form_main_fields'.";
            }
        } else {
            echo "Table 'form_via_form_main_fields' does not exist.";
        }
    }
}
