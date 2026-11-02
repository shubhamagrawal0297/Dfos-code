<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Alter_jobs_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if ($this->db->field_exists('status', 'jobs')) {
            $this->db->query("ALTER TABLE `jobs` MODIFY COLUMN `status` ENUM('pending','processing','done','failed','unknown','queued') NULL DEFAULT 'pending' COLLATE 'utf8mb4_0900_ai_ci' AFTER `payload`;
            ");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
