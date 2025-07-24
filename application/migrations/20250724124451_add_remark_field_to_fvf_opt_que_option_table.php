<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@24072025#NextLevelHiddenQuestionRemark
class Migration_Add_remark_field_to_fvf_opt_que_option_table extends CI_Migration {

    public function up() {
        // Check if the column exists
        if (!$this->db->field_exists('is_option_remark_required', 'form_via_form_main_fields_opt_question_options')) {
            $this->db->query("
                ALTER TABLE `form_via_form_main_fields_opt_question_options`
                ADD COLUMN `is_option_remark_required` TINYINT NULL DEFAULT 0 
                COMMENT '1 = Remark required for selected option, 0 = Not required' 
                AFTER `answer_type`
            ");

            echo "Column 'is_option_remark_required' added to 'form_via_form_main_fields_opt_question_options' table.\n";
        } else {
            echo "Column 'is_option_remark_required' already exists in 'form_via_form_main_fields_opt_question_options' table.\n";
        }
        
        if (!$this->db->field_exists('answer_remark', 'form_via_form_main_opt_quest_audits')) {
            $this->db->query("
                ALTER TABLE `form_via_form_main_opt_quest_audits`
                ADD COLUMN `answer_remark` TEXT NULL
                COMMENT 'Remark for the selected answer'
                AFTER `ans_opt_question_value`
            ");
            echo "Column 'answer_remark' added to 'form_via_form_main_opt_quest_audits' table.\n";
        } else {
            echo "Column 'answer_remark' already exists in 'form_via_form_main_opt_quest_audits' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
