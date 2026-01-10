<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@03072025#feature_answer_remark_label
class Migration_Add_answer_remark_label_to_form_via_form_main_fields_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('answer_remark_label', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'answer_remark_label' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'To set Dynamic Label value for Answer Remark\n', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);

            echo "answer_remark_label added in form_via_form_main_fields";
        }
        else
        {
            echo "answer_remark_label already exist in form_via_form_main_fields -- Skipping migration\n";
        }
    }
    
    public function down() {
        // Add your rollback logic here
    }
}
