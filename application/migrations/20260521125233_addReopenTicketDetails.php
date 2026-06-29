<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddReopenTicketDetails extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('service_ticket_reopen_details')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE,
                ),
                'service_ticket_id' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => TRUE,
                    'null'       => FALSE,
                    'default'    => 0,
                ),
                'reopen_description' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'reopen_images' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'reopen_status' => array(
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => FALSE,
                    'default'    => 1,
                ),
                'created_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'updated_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'deleted_at' => array(
                    'type'    => 'DATETIME',
                    'default' => '0000-00-00 00:00:00'
                ),
            ));

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('service_ticket_id');
            $this->dbforge->create_table('service_ticket_reopen_details');

            echo "Table 'service_ticket_reopen_details' created successfully.\n";
        } else {
            echo "Table 'service_ticket_reopen_details' already exists. No changes made.\n";
        }
    }

    public function down() {
        if ($this->db->table_exists('service_ticket_reopen_details')) {
            $this->dbforge->drop_table('service_ticket_reopen_details', TRUE);
            echo "Table 'service_ticket_reopen_details' dropped successfully.\n";
        }
    }
}
