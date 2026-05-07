<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddServiceTicketseverityTable extends CI_Migration {

    public function up() {
        // Add your migration logic here
       if(!$this->db->table_exists('service_ticket_severity')) {
            // 1. Define the table schema
            $this->dbforge->add_field(array(
                'severity_id' => array(
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ),
                'severity_name' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => FALSE,
                ),
                'created_at' => array(
                    'type'    => 'DATETIME',
                    'default' => NULL,
                ),
                'updated_at' => array(
                    'type' => 'DATETIME',
                    'default' => NULL
                ),
                'deleted_at' => array(
                    'type' => 'DATETIME',
                    'default' => '0000-00-00 00:00:00'
                ),
            ));

            $this->dbforge->add_key('severity_id', TRUE);
            $this->dbforge->create_table('service_ticket_severity');

            // 2. Insert the default rows
            $data = array(
                array('severity_name' => 'Low', 'created_at' => CURRENT_DATETIME, 'updated_at' => CURRENT_DATETIME),
                array('severity_name' => 'Medium', 'created_at' => CURRENT_DATETIME, 'updated_at' => CURRENT_DATETIME),
                array('severity_name' => 'High', 'created_at' => CURRENT_DATETIME, 'updated_at' => CURRENT_DATETIME),
                array('severity_name' => 'Critical', 'created_at' => CURRENT_DATETIME, 'updated_at' => CURRENT_DATETIME),
            );
            $this->db->insert_batch('service_ticket_severity', $data);

            echo "Table 'service_ticket_severity' created and default rows inserted.\n";
        }else{
            echo "Table 'service_ticket_severity' already exists. No changes made.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
