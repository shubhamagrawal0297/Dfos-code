<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddSapIDColFvfMForms extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('form_via_form_main_forms')) {
            echo "Table 'form_via_form_main_forms' does not exist.\n";
        } else {
            if (!$this->db->field_exists('sap_id', 'form_via_form_main_forms')) {
                // Define the new column
                $fields = array(
                    'sap_id' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 100,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => '', // Column comment
                        'after' => 'universal_tag_id', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('form_via_form_main_forms', $fields);
                echo "Column 'sap_id' added to 'form_via_form_main_forms' table successfully.\n";
            }
            else {
                echo "Column 'sap_id' already exists in 'form_via_form_main_forms'.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
