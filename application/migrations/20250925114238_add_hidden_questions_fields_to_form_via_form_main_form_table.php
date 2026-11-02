<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@25092025#HiddenQuestionAnswerInAuditDetailCard - Migration file to add hidden_questions field in form_via_form_main_forms table
class Migration_Add_hidden_questions_fields_to_form_via_form_main_form_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('form_hidden_questions', 'form_via_form_main_forms')) {
            $fields = array(
                'form_hidden_questions' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'save hidden questions ids - to show in audit list',
                    'after' => 'fvf_form_main_question'
                )
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Added 'form_hidden_questions' field to 'form_via_form_main_forms' table.\n";
        } else {
            echo "form_hidden_questions field already exist in 'form_via_form_main_forms' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
