<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@24072025#NextLevelHiddenQuestionRemark
class Migration_Add_column_to_form_via_form_main_opt_quest_audits_for_second_level_hidden_question extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('fvf_main_ans_id', 'form_via_form_main_opt_quest_audits')) {
            $fields = array(
                'fvf_main_ans_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL,
                    'after' => 'user_id',
                    'comment' => 'Store Answer ID of the main question for relational hidden question (second level)',
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_opt_quest_audits', $fields);
        }
        if (!$this->db->field_exists('ref_fvf_main_op_quest_audit_id', 'form_via_form_main_opt_quest_audits')) {
            $fields = array(
                'ref_fvf_main_op_quest_audit_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL,
                    'after' => 'fvf_main_ans_id',
                    'comment' => 'Store PK of same table for relational hidden question (second level)',
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_opt_quest_audits', $fields);
            $this->db->query("ALTER TABLE `form_via_form_main_opt_quest_audits` CHANGE COLUMN `fvf_main_ans_id` `fvf_main_ans_id` INT NULL");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
