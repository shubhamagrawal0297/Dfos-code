<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_User_password_history_tbl extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('user_password_history')) {
            
            // Define the table structure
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
                    'comment' => 'Foreign key to users table'
                ),
                'password' => array(
                    'type' => 'TEXT',
                    'null' => FALSE,
                    'comment' => 'Hashed password'
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'default' => NULL,
                    'null' => TRUE,
                    'comment' => 'Timestamp when password was created/changed'
                ),
                'updated_at' => array(
                    'type' => 'DATETIME',
                    'default' => NULL,
                    'null' => TRUE,
                    'comment' => 'Timestamp when password was updated/changed'
                )
            ));
            
            // Add primary key
            $this->dbforge->add_key('id', TRUE);
            
            // Create the table
            $this->dbforge->create_table('user_password_history', TRUE);
            
            // Add index on user_id for better query performance
            $this->db->query('ALTER TABLE `user_password_history` ADD INDEX `idx_user_id` (`user_id`)');
        } else {
            echo "Table 'user_password_history' already exists.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
