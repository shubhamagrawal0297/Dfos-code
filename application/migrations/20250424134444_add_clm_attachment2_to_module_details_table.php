<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_clm_attachment2_to_module_details_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('attachment_file2', 'module_details')) {
            $fields = array(
                    'attachment_file2' => array(
                        'type' => 'TEXT',       // Column type
                        'constraint' => '',       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => '', // Column comment
                    ),
            );
            $this->dbforge->add_column('module_details', $fields);
        }
        if (!$this->db->field_exists('attachment_file2_path', 'module_details')) {
            $fields = array(
                    'attachment_file2_path' => array(
                        'type' => 'TEXT',       // Column type
                        'constraint' => '',       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => 'Contain path of attachment_file2 column value', // Column comment
                    ),
            );
            $this->dbforge->add_column('module_details', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
