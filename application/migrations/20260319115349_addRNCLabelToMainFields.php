<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddRNCLabelToMainFields extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('fvf_main_field_rnc_name', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'fvf_main_field_rnc_name' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => true,
                    'default' => '',       // Optional: Default value
                    'comment' => 'RNC audit Label', // Column comment
                    //'after' => 'is_na', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
            echo "Column 'fvf_main_field_rnc_name' added to 'form_via_form_main_fields' table successfully.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
