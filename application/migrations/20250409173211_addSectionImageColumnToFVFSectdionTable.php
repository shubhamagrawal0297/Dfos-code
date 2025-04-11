<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddSectionImageColumnToFVFSectdionTable extends CI_Migration {

    #@mitesh@09042025#section_image
    public function up() {
        if (!$this->db->field_exists('section_image', 'form_via_form_main_sections')) {
            // Define the new column
            $fields = array(
                'section_image' => array(
                    'type' => 'TEXT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'Section images (Comma seperated in case of multiple)', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_sections', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
