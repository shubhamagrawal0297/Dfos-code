<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@01042025#moduledetailnewrow
class Migration_Add_clm_fyyear_and_attachemtn_module_details_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('financial_year', 'module_details')) {
            $fields = array(
                    'financial_year' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 255,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => '', // Column comment
                    ),
            );
            $this->dbforge->add_column('module_details', $fields);
        }
        if (!$this->db->field_exists('attachment_file', 'module_details')) {
            $fields = array(
                    'attachment_file' => array(
                        'type' => 'TEXT',       // Column type
                        'constraint' => '',       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => '', // Column comment
                    ),
            );
            $this->dbforge->add_column('module_details', $fields);
        }
        if (!$this->db->field_exists('attachment_file_path', 'module_details')) {
            $fields = array(
                    'attachment_file_path' => array(
                        'type' => 'TEXT',       // Column type
                        'constraint' => '',       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => 'Contain path of attachment_file column value', // Column comment
                    ),
            );
            $this->dbforge->add_column('module_details', $fields);
        }
        if (!$this->db->field_exists('deleted_at', 'module_details')) {
            $fields = array(
                    'deleted_at' => array(
                        'type' => 'DATETIME',       // Column type
                        'constraint' => '',       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => '', // Column comment
                    ),
            );
            $this->dbforge->add_column('module_details', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
