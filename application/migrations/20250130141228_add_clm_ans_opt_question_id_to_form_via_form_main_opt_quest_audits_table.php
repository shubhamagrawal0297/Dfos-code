<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@30012025#dropdownoptionquestionaudit - Feature - Hide Question option Id to be stored in DB Audits level - API
class Migration_Add_clm_ans_opt_question_id_to_form_via_form_main_opt_quest_audits_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('ans_opt_question_id', 'form_via_form_main_opt_quest_audits')) {
            $fields = array(
                'ans_opt_question_id' => array(
                    'type' => 'varchar',
                    'constraint' => 50,
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'Contain primary key of form_via_form_main_fields_opt_question_options',
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_opt_quest_audits', $fields);
        }
        if (!$this->db->field_exists('ans_opt_question_value', 'form_via_form_main_opt_quest_audits')) {
            $fields = array(
                'ans_opt_question_value' => array(
                    'type' => 'varchar',
                    'constraint' => 50,
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'Contain column value of form_via_form_main_fields_opt_question_options field ans_opt_question_value',
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_opt_quest_audits', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
