<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@18092025#isrepeatquestion - Feature - Repeat question feature to added - Admin & API
class Migration_Add_clm_repeat_question_id_answers_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('question_repeat_id', 'form_via_form_main_audit_answers')) {
            $fields = array(
                'question_repeat_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,            // Optional: Default value
                    'after' => 'section_repeat_id',
                    'comment' => 'This column is used to indentify is repeat question index (Default : 0)', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
