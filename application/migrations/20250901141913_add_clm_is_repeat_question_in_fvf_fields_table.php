<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@01092025#isrepeatquestion - Feature - Repeat question feature to added - Admin & API
class Migration_Add_clm_is_repeat_question_in_fvf_fields_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_repeat_question', 'form_via_form_main_fields')) {
            $fields = array(
                'is_repeat_question' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,            // Optional: Default value
                    'comment' => 'This column is used to indentify is repeat question functionality enabled.(1 : as enabled)', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
        if (!$this->db->field_exists('repeat_question_label', 'form_via_form_main_fields')) {
            $fields = array(
                'repeat_question_label' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => '255',     // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,            // Optional: Default value
                    'comment' => 'This column is used set dynamic label of repeat question button.', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
