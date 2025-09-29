<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDataModelTable extends CI_Migration {

    public function up() {
        // Add your migration logic here

        if(!$this->db->table_exists('data_model_tags')){
            $this->dbforge->add_field([
                'data_tag_id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ],
                'location_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'reference to machine id from location table' // Note: dbforge doesn't support comment natively
                ),
                'data_tag_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => TRUE,
                    'default'    => NULL,
                ],
                'data_tag_column' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => TRUE,
                    'default'    => NULL,
                ],
                'data_tag_data_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => TRUE,
                    'default'    => NULL,
                ],
                'data_tag_length' => [
                    'type'       => 'INT',
                    'constraint' => 11,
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

            $this->dbforge->add_key('data_tag_id', TRUE);
            $this->dbforge->create_table('data_model_tags', TRUE);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
