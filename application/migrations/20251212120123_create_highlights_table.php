<?php
#@mitesh@11122025#DashboardHighlights
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_highlights_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `dashboard_highlights` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `title` VARCHAR(100) NULL,
                `description` TEXT NULL,
                `text_color` VARCHAR(50) NULL,
                `background_image` TEXT NULL,
                `button_title` VARCHAR(100) NULL,
                `button_url` TEXT NULL,
                `button_status` INT DEFAULT 0,
                `status` INT DEFAULT 1,
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                `deleted_at` DATETIME DEFAULT '0000-00-00 00:00:00'
            )
        ");

    }

    public function down() {
        // Add your rollback logic here
    }
}
