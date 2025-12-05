<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_jobs_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `jobs` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `job_type` VARCHAR(50) NOT NULL,
                `payload` TEXT,
                `status` ENUM('pending','processing','done','failed') DEFAULT 'pending',
                `attempts` INT DEFAULT 0,
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");

    }

    public function down() {
        // Add your rollback logic here
    }
}
