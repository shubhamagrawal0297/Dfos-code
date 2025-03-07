<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Is_multiimage_mandatory_required extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @maulik@12022025 ## attachment_upload_limit and is_attachment_mandatory_required field
        if (!$this->db->field_exists('attachment_upload_limit', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'attachment_upload_limit' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => FALSE,            // Allow NULL
                    'default' => 1,         // Optional: Default value
                    'comment' => '', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
        if (!$this->db->field_exists('is_attachment_mandatory_required', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'is_attachment_mandatory_required' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => FALSE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => '1: Required, 0: Not Required', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
        if (!$this->db->field_exists('is_multiimage_mandatory_required', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'is_multiimage_mandatory_required' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => FALSE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => '1: Required, 0: Not Required', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
    }
 
    public function down() {
        // Add your rollback logic here
    }
}
