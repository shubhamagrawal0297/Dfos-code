<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddTblSubReason extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('tbl_sub_reason')) {
            // Define the new table
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'reason_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => TRUE,
                ),
                'reason_name' => array(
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
                    'null' => FALSE,
                    'default' => '0000-00-00 00:00:00',
                ),
            ));

            // Set the primary key
            $this->dbforge->add_key('id', TRUE);

            // Create the table
            $this->dbforge->create_table('tbl_sub_reason', TRUE);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
