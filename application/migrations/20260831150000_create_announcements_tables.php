<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@31082026#Announcements
class Migration_Create_announcements_tables extends CI_Migration {

    public function up()
    {
        if (!$this->db->table_exists('announcements')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `announcements` (
                    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `company_id` INT UNSIGNED NULL,
                    `title` VARCHAR(255) NOT NULL,
                    `description` TEXT NULL,
                    `image` VARCHAR(500) NULL COMMENT 'Stored filename under uploads/announcements/',
                    `video_url` VARCHAR(500) NULL,
                    `video_type` ENUM('youtube','vimeo','mp4','none') NOT NULL DEFAULT 'none',
                    `autoplay` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = autoplay video in popup',
                    `content_type` VARCHAR(50) NOT NULL COMMENT 'Comma separated: text,image,video',
                    `type` ENUM('feature','news','alert','maintenance','offer') NOT NULL DEFAULT 'news',
                    `popup_size` ENUM('small','medium','large','fullscreen') NOT NULL DEFAULT 'medium',
                    `button_label` VARCHAR(100) NOT NULL DEFAULT 'Got it',
                    `cta_label` VARCHAR(100) NULL,
                    `cta_url` VARCHAR(500) NULL,
                    `target_role` VARCHAR(255) NOT NULL DEFAULT 'all' COMMENT 'all OR comma separated role ids',
                    `target_user_ids` TEXT NULL COMMENT 'Comma separated user ids, NULL means all users',
                    `start_date` DATETIME NULL,
                    `end_date` DATETIME NULL,
                    `show_frequency` ENUM('once','always','daily','weekly') NOT NULL DEFAULT 'once',
                    `is_active` TINYINT(1) NOT NULL DEFAULT 0,
                    `sort_order` INT NOT NULL DEFAULT 0,
                    `created_by` INT UNSIGNED NULL,
                    `updated_by` INT UNSIGNED NULL,
                    `created_at` DATETIME NULL,
                    `updated_at` DATETIME NULL,
                    `deleted_at` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT 'Soft delete',
                    PRIMARY KEY (`id`),
                    KEY `idx_announcements_company` (`company_id`),
                    KEY `idx_announcements_active` (`is_active`, `deleted_at`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
            echo "Table 'announcements' created successfully.\n";
        } else {
            echo "Table 'announcements' already exists. Skipping.\n";
        }

        if (!$this->db->table_exists('announcement_views')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `announcement_views` (
                    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `announcement_id` INT UNSIGNED NOT NULL,
                    `user_id` INT UNSIGNED NOT NULL,
                    `action` ENUM('seen','skipped','clicked_cta') NOT NULL DEFAULT 'seen',
                    `viewed_at` DATETIME NULL,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uq_user_announcement` (`announcement_id`, `user_id`),
                    KEY `idx_announcement_views_user` (`user_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
            echo "Table 'announcement_views' created successfully.\n";
        } else {
            echo "Table 'announcement_views' already exists. Skipping.\n";
        }

        // CI3 caches SHOW TABLES; raw CREATE TABLE does not refresh it.
        unset($this->db->data_cache['table_names']);
    }

    public function down()
    {
        $this->dbforge->drop_table('announcement_views', TRUE);
        echo "Table 'announcement_views' dropped.\n";

        $this->dbforge->drop_table('announcements', TRUE);
        echo "Table 'announcements' dropped.\n";
    }
}
