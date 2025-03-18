<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddBau_username extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @gunjan@12032025 - ## add bau_username field in service_tickets table
        if (!$this->db->field_exists('bau_username', 'service_tickets')) {
            // Define the new column
            $fields = array(
                    'bau_username' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 50,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => 0,         // Optional: Default value
                        'comment' => 'to store username provided by bot', // Column comment
                    ),
            );
            // Add the column to the table
            $this->dbforge->add_column('service_tickets', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
