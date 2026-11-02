<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_pqcs_confirmation_field_to_form_via_form_main_forms_table extends CI_Migration {

    public function up() {
         if (!$this->db->field_exists('pqcs_confirmation', 'form_via_form_main_forms')) {
                // Define the new column
                $fields = array(
                    'pqcs_confirmation' => array(
                        'type' => 'TINYINT',       // Column type
                        'constraint' => 1,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => '0',         // Optional: Default value
                        'comment' => '', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('form_via_form_main_forms', $fields);
                echo "pqcs_confirmation column created in form_via_form_main_forms table \n";
        }
        else
        {
            echo "pqcs_confirmation field already exist in the form_via_form_main_forms table \n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
