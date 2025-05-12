<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Update_clmmodule_id_question_tags extends CI_Migration {

    public function up() {
        // Check the column data type before altering
        $query = $this->db->query("SHOW COLUMNS FROM `global_tags` LIKE 'module_id'");
        $column = $query->row();
        
        if ($column && stripos($column->Type, 'text') === false) {
            // Alter the table only if module_id is not already TEXT
            $this->db->query("ALTER TABLE `global_tags` 
                CHANGE COLUMN `module_id` `module_id` TEXT NOT NULL 
                COLLATE 'latin1_swedish_ci' AFTER `module_group_id`");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
