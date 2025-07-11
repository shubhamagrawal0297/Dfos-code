<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddCRPointsTable extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('module_cr_points')) {
            // Define the new table
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'cr_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'reference to cr id from module_cr table' // Note: dbforge doesn't support comment natively
                ),
                'module_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'reference to module id from modules table' // Note: dbforge doesn't support comment natively
                ),
                'point_title' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                ),
                'point_description' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'point_attachment' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                ),
                'point_attachment_file_path' => array(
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
            $this->dbforge->create_table('module_cr_points', TRUE);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
