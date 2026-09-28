<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddUserAcknowlegeTable extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('user_acknowledgement')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'acknowlegment_title' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'acknowlegment_description' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'acknowlegment_checkbox_title' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'acknowlegment_button_title' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                    'default' => NULL,
                ),
                'acknowlegment_status' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => FALSE,
                    'default' => 0,
                    'comment' => '0 as draft, 1 as Live, 2 as Archived'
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
                    'default' => '0000-00-00 00:00:00',
                ),
            ));

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('user_acknowledgement', TRUE);
            echo "User Acknowledgement Table created successfully";
        }else{
            echo "User Acknowledgement Table already exists";
        }
    }

    public function down() {
      
    }
}
