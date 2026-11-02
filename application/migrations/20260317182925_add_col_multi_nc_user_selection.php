<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_col_multi_nc_user_selection extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if($this->db->table_exists('form_via_form_main_fields')) {
            if (!$this->db->field_exists('is_multi_nc_user_selection', 'form_via_form_main_fields')) {
                $this->db->query("ALTER TABLE `form_via_form_main_fields` ADD `is_multi_nc_user_selection` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'if 1 then multiple user can be selected for nc' AFTER `is_department_wise_nc`;");
            } else {
                echo "Column already exists";
            }
        } else {
            echo "Table does not exist";
        }
    }

    public function down() {
        // Add your rollback logic here
        if($this->db->table_exists('form_via_form_main_fields')) {
            if ($this->db->field_exists('is_multi_nc_user_selection', 'form_via_form_main_fields')) {
                $this->db->query("ALTER TABLE `form_via_form_main_fields` DROP COLUMN `is_multi_nc_user_selection`;");
            } else {
                echo "Column does not exist";
            }
        } else {
            echo "Table does not exist";
        }
    }
}
