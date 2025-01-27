<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddAllQueryToMigrate extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('question_prefix', 'form_via_form_main_fields')) {
            $this->db->query("ALTER TABLE `form_via_form_main_fields` ADD COLUMN `question_prefix` VARCHAR(255) NULL DEFAULT '' AFTER `is_question_json`;");
            $this->db->query("UPDATE form_via_form_main_fields AS fields JOIN form_via_form_main_forms AS forms ON FIND_IN_SET(fields.fvf_main_field_id, forms.fvf_form_main_question) > 0 SET fields.question_prefix = forms.answer_prefix WHERE forms.fvf_form_main_question != '' AND forms.answer_prefix != '' AND forms.deleted_at='0000-00-00 00:00:00' AND fields.deleted_at='0000-00-00 00:00:00';");
        }

        if (!$this->db->field_exists('reference_audit_id', 'form_via_form_schedules')) {
            $this->db->query("ALTER TABLE `form_via_form_schedules` ADD COLUMN `reference_audit_id` INT(10) NULL DEFAULT NULL;");
        }

        $this->db->query("ALTER TABLE `tbl_mould_planning` CHANGE COLUMN `line_id` `line_id` VARCHAR(255) NOT NULL ;");

        $dbquery = $this->db->query("SELECT * FROM user_persona_screens WHERE name_slug = 'audit_report'");
        if($dbquery->num_rows() == 0){
            $this->db->query("INSERT INTO `user_persona_screens` (`name`, `name_slug`, `created_at`) VALUES ('Audit Report', 'audit_report', '2024-11-20 12:35:13');");
            $this->db->query("INSERT INTO `user_persona_access_levels` (`screen_id`, `name`, `name_slug_access`, `created_at`) VALUES ('5', 'Audit Delete', 'audit_report_audit_delete', '2024-11-20 12:37:17');");
        }

        $dbquery = $this->db->query("SELECT * FROM user_persona_screens WHERE name_slug = 'raise_ticket'");
        if($dbquery->num_rows() == 0){
            $this->db->query("INSERT INTO `user_persona_screens` (`name`, `name_slug`, `created_at`) VALUES ('Raise Ticket', 'raise_ticket', '2024-12-02 10:40:13');");

            $this->db->query("INSERT INTO `user_persona_access_levels` (`screen_id`, `name`, `name_slug_access`, `created_at`) VALUES ('6', 'Action', 'raise_ticket_action_column', '2024-12-02 10:42:17');");
        }

        if (!$this->db->field_exists('planning_required_status', 'locations')) {
            $this->db->query("ALTER TABLE `locations` ADD COLUMN `planning_required_status` INT NULL DEFAULT 1 AFTER `compatibility_status`;");
        }
        
        if (!$this->db->field_exists('issue_related_to', 'service_tickets')) {
            $this->db->query("ALTER TABLE `service_tickets` ADD COLUMN `issue_related_to` VARCHAR(255) NULL DEFAULT NULL AFTER `closed_at`;");
        }
        
        if (!$this->db->field_exists('issue_attachment', 'service_tickets')) {
            $this->db->query("ALTER TABLE `service_tickets` ADD COLUMN `issue_attachment` TEXT NULL AFTER `closed_at`;");
        }

        if (!$this->db->field_exists('is_escalation_send', 'service_tickets')) {
            $this->db->query("ALTER TABLE `service_tickets` ADD COLUMN `is_escalation_send` INT NOT NULL DEFAULT '0' AFTER `deleted_at`;");
        }

        $this->db->query("ALTER TABLE `service_tickets` CHANGE COLUMN `service_image` `service_image` TEXT NULL COLLATE 'utf8mb4_0900_ai_ci' AFTER `service_remark`;");

        if (!$this->db->field_exists('user_designation', 'users')) {
            $this->db->query("ALTER TABLE `users` ADD COLUMN `user_designation` VARCHAR(255) NULL DEFAULT NULL AFTER `enable_password`;");
        }

        if (!$this->db->field_exists('role_type', 'users')) {
            $this->db->query("ALTER TABLE `users` ADD COLUMN `role_type` VARCHAR(255) NULL DEFAULT NULL AFTER `user_designation`;");
        }

        if (!$this->db->field_exists('date_of_joining', 'users')) {
            $this->db->query("ALTER TABLE `users` ADD COLUMN `date_of_joining` DATE NULL DEFAULT NULL AFTER `role_type`;");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
