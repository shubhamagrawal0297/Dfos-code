<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_customized_question_ui_fields_to_form_via_form_main_fields_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('customized_question_view', 'form_via_form_main_fields')) {
            $fields = array(
                'customized_question_view' => array(
                    'type' => 'int',       // Column type
                    'null' => FALSE,            // Allow NULL
                    'default' => 0,            // Optional: Default value
                    'comment' => '0=Custom UI Not Enabled,1=Custom UI Enabled', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
        if (!$this->db->field_exists('customized_question_ui_value', 'form_via_form_main_fields')) {
            $fields = array(
                'customized_question_ui_value' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => '255',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => "",            // Optional: Default value
                    'comment' => '', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
