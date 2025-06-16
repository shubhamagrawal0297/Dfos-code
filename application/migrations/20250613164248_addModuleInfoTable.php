<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddModuleInfoTable extends CI_Migration {

    public function up() {
        // Add your migration logic here

        if (!$this->db->table_exists('module_info')) {
            // Define the new table
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'module_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'reference to module id from modules table' // Note: dbforge doesn't support comment natively
                ),
                'company_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'reference to company id'
                ),
                'info_title' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                ),
                'info_description' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'info_attachment' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                ),
                'info_attachment_file_path' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ),
                'updated_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ),
                'deleted_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                    'default' => '0000-00-00 00:00:00', // Default not supported for DATETIME by dbforge
                ),
            ));


            // Set the primary key
            $this->dbforge->add_key('id', TRUE);

            // Create the table
            $this->dbforge->create_table('module_info', TRUE);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
