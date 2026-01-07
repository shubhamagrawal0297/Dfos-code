<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddSectionValueToFVFSection extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('fvf_section_value', 'form_via_form_main_sections')) {
            // Define the new column
            $fields = array(
                'fvf_section_value' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => '', // Column comment
                    'after' => 'fvf_section_name', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_sections', $fields);
            echo "Column 'fvf_section_value' added to 'form_via_form_main_sections' table successfully.\n";
        }
        else {
            echo "Column 'fvf_section_value' already exists in 'form_via_form_main_sections'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
