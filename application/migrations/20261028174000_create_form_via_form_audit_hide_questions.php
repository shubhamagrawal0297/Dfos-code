<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@28102026#auditQnHide - Questions hidden for one main form audit id on a target form

class Migration_Create_form_via_form_audit_hide_questions extends CI_Migration {

    public function up()
    {
        if ($this->db->table_exists('form_via_form_audit_hide_questions')) {
            echo "form_via_form_audit_hide_questions table already exists -- Skipping migration\n";
            return;
        }

        //@kiran@29102026#auditQnHide - bot_engine, created_at, and updated_at are optional
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `form_via_form_audit_hide_questions` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `linked_mainaudit_id` INT NOT NULL COMMENT 'Main form audit id',
                `target_form_id` INT NOT NULL,
                `target_question_id` INT NOT NULL,
                `bot_engine` VARCHAR(255) NULL DEFAULT NULL,
                `created_at` DATETIME NULL DEFAULT NULL,
                `updated_at` DATETIME NULL DEFAULT NULL,
                `deleted_at` DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_audit_hide_questions_lookup` (`linked_mainaudit_id`, `target_form_id`, `target_question_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");
        echo "form_via_form_audit_hide_questions table created successfully.\n";
    }

    public function down()
    {
        if ($this->db->table_exists('form_via_form_audit_hide_questions')) {
            $this->dbforge->drop_table('form_via_form_audit_hide_questions', TRUE);
        }
    }
}
