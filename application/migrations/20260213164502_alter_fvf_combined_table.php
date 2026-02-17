<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@13022026 - Create missing npd pqcs forms
class Migration_Alter_fvf_combined_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // if($this->db->field_exists('is_remark_checked', 'fvf_combined')) {
        //     $this->db->query("ALTER TABLE `fvf_combined` CHANGE COLUMN `is_remark_checked` `is_remark_checked` TINYINT(1) NULL DEFAULT '0'");
        // }
    }

    public function down() {
        // Add your rollback logic here
    }
}
