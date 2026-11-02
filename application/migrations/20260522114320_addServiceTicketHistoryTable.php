<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddServiceTicketHistoryTable extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('service_ticket_history')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE,
                ),
                'tickets_id' => array(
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
                'issue_related_to' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'close_description' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'close_images' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'acknowledgement_count' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => FALSE,
                    'default'    => 0,
                ),
                'ticket_status' => array(
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => FALSE,
                    'default'    => 1,
                    'comment'    => '1 =  ReOpen, 0 = Closed',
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
                    'default' => '0000-00-00 00:00:00',
                ),
            ));

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('tickets_id');
            $this->dbforge->create_table('service_ticket_history');

            echo "Table 'service_ticket_history' created successfully.\n";
        } else {
            echo "Table 'service_ticket_history' already exists. No changes made.\n";
        }
    }

    public function down() {
        if ($this->db->table_exists('service_ticket_history')) {
            $this->dbforge->drop_table('service_ticket_history', TRUE);
            echo "Table 'service_ticket_history' dropped successfully.\n";
        }
    }
}
