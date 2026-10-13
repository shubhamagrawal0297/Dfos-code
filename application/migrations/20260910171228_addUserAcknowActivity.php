<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddUserAcknowActivity extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('user_acknowledgement_activity')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'acknowledgement_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                ),
                'user_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                ),
                'activity_status' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => FALSE,
                    'default' => 0,
                    'comment' => '0 as rejected, 1 as accepted'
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
            $this->dbforge->create_table('user_acknowledgement_activity', TRUE);
            echo "User Acknowledgement Activity Table created successfully";
        } else {
            echo "User Acknowledgement Activity Table already exists";
        }
    }

    public function down() {

    }
}
