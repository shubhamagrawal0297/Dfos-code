<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_fvf_schedule_combined_table extends CI_Migration {

    public function up() {

        if (!$this->db->table_exists('fvf_schedule_combined')) {
            $this->db->query("CREATE TABLE `fvf_schedule_combined` (
                -- /* ---------- From form_via_form_schedules ---------- */
                `id` INT NOT NULL AUTO_INCREMENT,
                `fvf_schedule_id` INT NOT NULL,
                `module_id` INT NOT NULL,
                `company_id` INT NOT NULL,
                `fvf_main_form_id` INT NOT NULL,
                `fvf_main_form_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',

                `site_id` INT NULL DEFAULT NULL,
                `site_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',

                `plant_id` INT NULL DEFAULT NULL,
                `plant_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',

                `area_id` INT NOT NULL DEFAULT '0',
                `area_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',

                `shift_id` INT NOT NULL DEFAULT '0',
                `shift_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',

                `resource_id` INT NULL DEFAULT '0',
                `resource_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',

                `subresource_id` INT NULL DEFAULT '0',
                `subresource_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',

                `fvf_schedule_type` TINYINT NOT NULL,
                `fvf_schedule_users` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
                `fvf_schedule_frequency` VARCHAR(20) NOT NULL COLLATE 'latin1_swedish_ci',
                `fvf_schedule_startdate` DATE NULL DEFAULT NULL,
                `fvf_schedule_enddate` DATE NULL DEFAULT NULL,
                `fvf_schedule_frequency_days` INT NOT NULL DEFAULT '0',
                `fvf_schedule_frequency_daily` TINYINT NULL DEFAULT '1',
                `fvf_schedule_scheduled_by` INT NOT NULL DEFAULT '0',

                `schedule_created_at` DATETIME NOT NULL,
                `schedule_updated_at` DATETIME NOT NULL,
                `schedule_deleted_at` DATETIME NOT NULL,

                `fvf_schedule_status` TINYINT NULL DEFAULT '0',
                `schedule_json_data` LONGTEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
                `reference_audit_id` INT NULL DEFAULT NULL,
                `bot_engine` INT NULL DEFAULT NULL,
                `active_days` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',

                -- /* ---------- From form_via_form_schedule_intervals ---------- */
                `interval_id` BIGINT NOT NULL,
                `user_id` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `user_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `startdate` DATE NULL DEFAULT NULL,
                `enddate` DATE NULL DEFAULT NULL,
                `audit_id` INT NULL DEFAULT NULL,
                `is_allow_once` INT NULL DEFAULT NULL,
                `is_skip` TINYINT NOT NULL DEFAULT '0',
                `is_notplanned_marked` TINYINT NOT NULL DEFAULT '0',

                `interval_created_at` DATETIME NULL DEFAULT NULL,
                `interval_updated_at` DATETIME NOT NULL,

                /* ---------- Keys ---------- */
                PRIMARY KEY (`id`),
                INDEX `idx_flat_schedule_id` (`fvf_schedule_id`),
                INDEX `idx_flat_audit_id` (`audit_id`)
            )
            ENGINE=InnoDB
            COLLATE='latin1_swedish_ci';");
        }

    }

    public function down() {
        // Add your rollback logic here
    }
}
