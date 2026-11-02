<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_IsFutureTimeColFvfMainField extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('is_future_time', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'is_future_time' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => 11,       // Column length
                    'null' => TRUE,
                    'default' => 1,       // Optional: Default value
                    'comment' => '1=Can select future time, 0=Disable future time selection', // Column comment
                    'after' => 'is_conditional_section_qn', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
            echo "Column 'is_future_time' added to 'form_via_form_main_fields' table successfully.\n";
        }
        else {
            echo "Column 'is_future_time' already exists in 'form_via_form_main_fields'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
