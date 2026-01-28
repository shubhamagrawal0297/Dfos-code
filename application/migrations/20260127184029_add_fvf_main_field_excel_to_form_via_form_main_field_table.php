<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@28012026#question_excel
class Migration_Add_fvf_main_field_excel_to_form_via_form_main_field_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('fvf_main_field_excel', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'fvf_main_field_excel' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,
                    'default' => NULL,       // Optional: Default value
                    'comment' => 'Question Excel', // Column comment
                    'after' => 'fvf_main_field_pdf', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
            echo "Column 'fvf_main_field_excel' added to 'form_via_form_main_fields' table successfully.\n";
        }
        else {
            echo "Column 'fvf_main_field_excel' already exists in 'form_via_form_main_fields'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
