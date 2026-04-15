<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddSeverityToServiceTicket extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if($this->db->table_exists('service_tickets')) {
            if (!$this->db->field_exists('service_severity', 'service_tickets')) {
                // Define the new column
                $fields = array(
                    'requester_id' => array(
                        'type'       => 'INT',
                        'constraint' => 11,
                        'unsigned'   => TRUE,
                        'default'    => 0,
                        // 'after'      => 'user_id' // Adjust 'after' based on your table structure
                    ),
                    'service_severity' => array(
                        'type'       => 'VARCHAR',
                        'constraint' => '255',
                        'null'       => TRUE,
                        // 'after'      => 'requester_id'
                    ),
                    'service_category' => array(
                        'type'       => 'VARCHAR',
                        'constraint' => '255',
                        'null'       => TRUE,
                        // 'after'      => 'service_severity'
                    )
                );

                // Add the column to the table
                $this->dbforge->add_column('service_tickets', $fields);
                echo "Column 'service_severity' added to 'service_tickets' table successfully.\n";
         
            }
            else {
                echo "Column 'service_severity' already exists in 'service_tickets'.\n";
            }
        } else {
            echo "service_tickets Table does not exist";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
