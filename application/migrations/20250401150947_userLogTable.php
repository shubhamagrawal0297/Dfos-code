<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_UserLogTable extends CI_Migration
{

    public function up()
    {
        if (!$this->db->table_exists('operational_logs')) {
            // Define the new table
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'user_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'ID of the user whose data has been changed'
                ),
                'operation' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 10,
                    'null' => FALSE,
                    'comment' => 'Type of operation -- Insert/Update/Delete'
                ),
                'changed_by' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'ID of the user who changed the data'
                ),
                'ip_address' => array(
                    'type' => 'varchar',
                    'constraint' => 50,
                    'null' => TRUE,
                    'comment' => 'IP Address of the user who changing the data'
                ),
                'change_log' => array(
                    'type' => 'TEXT',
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
            ));

            // Set the primary key
            $this->dbforge->add_key('id', TRUE);

            // Create the table
            $this->dbforge->create_table('operational_logs', TRUE);

            $this->db->query('ALTER TABLE `operational_logs` ADD INDEX `user_id` (`user_id`) USING BTREE, ADD INDEX `changed_by` (`changed_by`) USING BTREE;');
        }
    }

    public function down()
    {
        // Add your rollback logic here
    }
}
