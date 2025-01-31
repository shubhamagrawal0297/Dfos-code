<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Update_datatype_intervals_table_user_id_clm extends CI_Migration {
    
    public function up() {
        $this->db->query("ALTER TABLE `form_via_form_schedule_intervals` CHANGE COLUMN `user_id` `user_id` TEXT NULL COLLATE 'utf8mb4_0900_ai_ci' AFTER `fvf_schedule_id`;");
    }

    public function down() {
        // Add your rollback logic here
    }
}
