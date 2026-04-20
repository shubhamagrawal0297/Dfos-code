<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// @mitesh@15042026#QuestionLevelEdit
class Migration_Add_question_level_edit_flag_to_form_via_form_main_fields_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('question_level_edit', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'question_level_edit' => array(
                    'type'       => 'TINYINT',
                    'constraint' => "1",
                    'null'       => TRUE,
                    'default' => 0,
                    'comment' => '1=Enable, 2=Disable, 0=Default Disable for exising records'
                )
            );

            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
            echo "Column 'question_level_edit' added to 'form_via_form_main_fields' table successfully.\n";
        }
        else {
            echo "Column 'question_level_edit' already exists in 'form_via_form_main_fields'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
