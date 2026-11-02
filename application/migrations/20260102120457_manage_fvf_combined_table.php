<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Manage_fvf_combined_table extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('fvf_combined')) {
            $this->db->query("CREATE TABLE `fvf_combined` (
                `id` INT NOT NULL AUTO_INCREMENT COMMENT 'id of table, primary key',
                `audit_id` INT NULL DEFAULT NULL COMMENT 'id of each form submission',
                `module_id` INT NULL DEFAULT NULL COMMENT 'module id where the submission is',
                `company_id` INT NULL DEFAULT NULL COMMENT 'company id where the submission is, each company can have multiple modules',
                `user_id` INT NULL DEFAULT NULL COMMENT 'user id who submitted the form',
                `user_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'user name who submitted the form' COLLATE 'utf8mb4_0900_ai_ci',
                `shift_id` INT NULL DEFAULT NULL COMMENT 'which company shift this submission took place during',
                `shift_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of shift when this submission took place' COLLATE 'utf8mb4_0900_ai_ci',
                `main_form_id` INT NULL DEFAULT NULL COMMENT 'id of form being submitted',
                `main_form_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of form being submitted' COLLATE 'utf8mb4_0900_ai_ci',
                `nc_audit_id` INT NULL DEFAULT NULL COMMENT 'audit id of the form where non compliant is raised',
                `approved_at` DATETIME NULL DEFAULT NULL COMMENT 'time at which submission was approved',
                `approve_status` VARCHAR(255) NULL DEFAULT NULL COMMENT 'whether or not audit has been approved,  1  : approved, 2 : Rejected , 0 : Pending' COLLATE 'utf8mb4_0900_ai_ci',
                `approval_type` VARCHAR(255) NULL DEFAULT NULL COMMENT 'type of approval, 0-no approval , 1-area-level , 2-parallel , 3-sequencial approval' COLLATE 'utf8mb4_0900_ai_ci',
                `approver_id` INT NULL DEFAULT NULL COMMENT 'user_id of approver',
                `approver_remark` VARCHAR(255) NULL DEFAULT NULL COMMENT 'remark left by approver' COLLATE 'utf8mb4_0900_ai_ci',
                `site_id` INT NULL DEFAULT NULL COMMENT 'id of site where the audit is done',
                `site_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of site where the audit is done' COLLATE 'utf8mb4_0900_ai_ci',
                `plant_id` INT NULL DEFAULT NULL COMMENT 'id of plant where the audit is done',
                `plant_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of plant where the audit is done' COLLATE 'utf8mb4_0900_ai_ci',
                `department_id` INT NULL DEFAULT NULL COMMENT 'id of department where the audit is done',
                `department_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of department where the audit is done' COLLATE 'utf8mb4_0900_ai_ci',
                `machine_id` INT NULL DEFAULT NULL COMMENT 'id of machine associated with audit',
                `machine_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of machine associated with audit' COLLATE 'utf8mb4_0900_ai_ci',
                `subresource_id` INT NULL DEFAULT NULL COMMENT 'id of subresource associated with audit',
                `subresource_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of subresource associated with audit' COLLATE 'utf8mb4_0900_ai_ci',
                `line_id` INT NULL DEFAULT NULL COMMENT 'id of line where the audit is done',
                `line_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of line where the audit is done' COLLATE 'utf8mb4_0900_ai_ci',
                `sku_id` INT NULL DEFAULT NULL COMMENT 'id of sku associated with audit',
                `sku_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of sku associated with audit' COLLATE 'utf8mb4_0900_ai_ci',
                `is_secondary_audit` VARCHAR(255) NULL DEFAULT NULL COMMENT 'whether or not it is a secondary form' COLLATE 'utf8mb4_0900_ai_ci',
                `created_at` DATETIME NULL DEFAULT NULL COMMENT 'datetime of when audit was created',
                `updated_at` DATETIME NULL DEFAULT NULL COMMENT 'datetime of when audit was updated',
                `deleted_at` DATETIME NULL DEFAULT NULL COMMENT 'datetime of when audit was deleted',
                `answer_id` INT NULL DEFAULT NULL COMMENT 'id of answer to a question in submission',
                `section_id` INT NULL DEFAULT NULL COMMENT 'id of the section in the form',
                `section_name` TEXT NULL DEFAULT NULL COMMENT 'name of section in the form' COLLATE 'utf8mb4_0900_ai_ci',
                `question_id` INT NULL DEFAULT NULL COMMENT 'id of question in the form',
                `question_name` TEXT NULL DEFAULT NULL COMMENT 'name of question in the form' COLLATE 'utf8mb4_0900_ai_ci',
                `question_type` VARCHAR(255) NULL DEFAULT NULL COMMENT 'type of question, example dropdown, text, number, etc' COLLATE 'utf8mb4_0900_ai_ci',
                `answer` TEXT NULL DEFAULT NULL COMMENT 'actual value filled in the form question' COLLATE 'utf8mb4_0900_ai_ci',
                `answer_remark` VARCHAR(255) NULL DEFAULT NULL COMMENT 'remark left over by form filler' COLLATE 'utf8mb4_0900_ai_ci',
                `answer_image` VARCHAR(255) NULL DEFAULT NULL COMMENT 'url to image if required in an answer' COLLATE 'utf8mb4_0900_ai_ci',
                `question_option_id` INT NULL DEFAULT NULL COMMENT 'if a question for example has type dropdown there can be dropdown values that can be selected, this id refers to that',
                `question_option_value` VARCHAR(255) NULL DEFAULT NULL COMMENT 'if a question for example has type dropdown there can be dropdown values that can be selected, this name refers to that' COLLATE 'utf8mb4_0900_ai_ci',
                `answer_option_value` VARCHAR(255) NULL DEFAULT NULL COMMENT 'the answer value on the multiple options picked' COLLATE 'utf8mb4_0900_ai_ci',
                `is_nc_marked` VARCHAR(255) NULL DEFAULT NULL COMMENT '0 means compliant, 1 means non compliant' COLLATE 'utf8mb4_0900_ai_ci',
                `nc_remark` VARCHAR(255) NULL DEFAULT NULL COMMENT 'remark of why it this submission is non compliant' COLLATE 'utf8mb4_0900_ai_ci',
                `task_status` VARCHAR(255) NULL DEFAULT NULL COMMENT 'related to nc, 1 means still raised, 2 means completed' COLLATE 'utf8mb4_0900_ai_ci',
                `task_responsibility_id` INT NULL DEFAULT NULL COMMENT 'user id of which user is assigned to close the non compliance',
                `task_responsibility_name` VARCHAR(50) NULL DEFAULT NULL COMMENT 'name of user which is assignbed' COLLATE 'utf8mb4_0900_ai_ci',
                `task_target_date` DATE NULL DEFAULT NULL COMMENT 'date by when nc needs to be resolved',
                `task_assigned_at` DATETIME NULL DEFAULT NULL COMMENT 'datetime of when nc was raised',
                `task_completion_at` DATETIME NULL DEFAULT NULL COMMENT 'datetime of when nc was completed',
                `task_completion_image` VARCHAR(255) NULL DEFAULT NULL COMMENT 'image for nc completion if required' COLLATE 'utf8mb4_0900_ai_ci',
                `section_repeat_id` INT NULL DEFAULT NULL COMMENT 'if a section (group of questions) in a form is repeated, this represents how many times it is repeated, 0 means not repeated but still exists once',
                `linked_mainaudit_id` INT NULL DEFAULT NULL COMMENT 'if this audit is for a secondary form, this audit id links to the audit id of the submission of the main form in the workflow',
                `opt_questionname` VARCHAR(255) NULL DEFAULT NULL COMMENT 'name of subquestion' COLLATE 'utf8mb4_0900_ai_ci',
                `form_tag_id` INT NULL DEFAULT NULL COMMENT 'if a form is duplicate a common tag is created, this is that tag\'s id',
                `question_tag_id` INT NULL DEFAULT NULL COMMENT 'if a question is duplicate a common tag is created, this is that tag\'s id, can be referred across multiple sections with the same section',
                `section_tag_id` INT NULL DEFAULT NULL COMMENT 'if a section is duplicate a common tag is created, this is that tag\'s id, can be referred across multiple forms with the same sections',
                `update_id` INT NULL DEFAULT '-1' COMMENT 'ignore',
                `created_date` DATE AS (cast(`created_at` as date)) stored,
                `is_hide_question` TINYINT NULL DEFAULT NULL,
                `universal_tag_form` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `universal_tag_section` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `universal_tag_question` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `fvf_schedule_id` INT NULL DEFAULT '0',
                `fvf_schedule_interval_id` INT NULL DEFAULT NULL,
                `proxydate_question` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `proxy_date` DATETIME NULL DEFAULT NULL,
                `question_option_name` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `employee_id` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `fvf_main_op_quest_answer` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `ans_opt_question_id` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `time_difference` INT NULL DEFAULT '0',
                `alarm_notification_id` INT NULL DEFAULT NULL,
                `title` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `description` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `tag_value` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `answer_attachment` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `bot_engine` VARCHAR(250) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `nc_id` INT NULL DEFAULT NULL,
                `is_remark_checked` TINYINT(1) NOT NULL DEFAULT '0',
                `linked_main_form` INT NULL DEFAULT NULL,
                `workflow_userids` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `fvf_main_question_specification_fifth` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `email` VARCHAR(60) NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `assigned_users` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `assigned_user_emails` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
                `task_remark` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `approved_by` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `opt_question_id` INT NULL DEFAULT NULL,
                `opt_question_name` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `answer_type` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci',
                `module_department` INT NULL DEFAULT '0',
                `is_draft_answer` TINYINT NULL DEFAULT '0',
                `is_draft_save` INT NULL DEFAULT '0',
                PRIMARY KEY (`id`, `created_date`) USING BTREE,
                INDEX `main_form_id` (`main_form_id`) USING BTREE,
                INDEX `proxy_date` (`proxy_date`) USING BTREE,
                INDEX `module_id` (`module_id`) USING BTREE,
                INDEX `audit_id` (`audit_id`) USING BTREE,
                INDEX `question_id` (`question_id`) USING BTREE
            )
            COLLATE='utf8mb4_0900_ai_ci'
            AUTO_INCREMENT=1");
        } else {
            $columns_to_check = [
                'task_remark'       => "TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci'",
                'approved_by'       => "TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci'",
                'opt_question_id'   => "INT NULL DEFAULT NULL",
                'opt_question_name' => "TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci'",
                'answer_type'       => "TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_0900_ai_ci'",
                'module_department' => "INT NULL DEFAULT '0'",
                'is_draft_answer'   => "TINYINT NULL DEFAULT '0'",
                'is_draft_save'     => "INT NULL DEFAULT '0'",
            ];

            foreach ($columns_to_check as $column_name => $column_def) {
                if (!$this->db->field_exists($column_name, 'fvf_combined')) {
                    $this->db->query("ALTER TABLE `fvf_combined` ADD COLUMN `$column_name` $column_def");
                }
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
