<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddReOpenFieldsToServiceTicket extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if($this->db->table_exists('service_tickets')) {
            if (!$this->db->field_exists('reopen_description', 'service_tickets')) {
                $fields = [
                    'reopen_description' => [
                        'type' => 'TEXT',
                        'null' => TRUE,
                        // 'after' => 'description' // Position it after your main description field
                    ],
                    'reopen_images' => [
                        'type' => 'TEXT',
                        'null' => TRUE,
                        // 'after' => 'reopen_description'
                    ],
                    'reopen_created_at' => [
                        'type' => 'DATETIME',
                        'null' => TRUE,
                        // 'after' => 'reopen_images'
                    ],
                ];

                $this->dbforge->add_column('service_tickets', $fields);
            }else {
                echo "Column 'reopen_description' already exists in 'service_tickets'.\n";
            }
        }else {
            echo "service_tickets Table does not exist";
        }
       
    }

    public function down() {
        // Add your rollback logic here
    }
}
