<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDataTableModel extends CI_Migration {

    public function up() {
        // Add your migration logic here

         if(!$this->db->table_exists('data_model')){
            $this->dbforge->add_field([
                'data_model_id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ],
                'company_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'reference to company id from companies table' // Note: dbforge doesn't support comment natively
                ),
                'module_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment' => 'reference to module id from modules table' // Note: dbforge doesn't support comment natively
                ),
                'data_model_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => TRUE,
                    'default'    => NULL,
                ],
                'data_model_table_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => TRUE,
                    'default'    => NULL,
                ],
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
            ]);

            $this->dbforge->add_key('data_model_id', TRUE);
            $this->dbforge->create_table('data_model', TRUE);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
