<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddOrderSequenceToLocation extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('locations')) {
            echo "Table 'locations' does not exist.\n";
        } else {
            if (!$this->db->field_exists('order_sequence', 'locations')) {
                // Define the new column
                $fields = array(
                    'order_sequence' => array(
                        'type' => 'INT',       // Column type
                        'constraint' => 11,       // Column length
                        'null' => TRUE,
                        'default' => 0,       // Optional: Default value
                        'comment' => 'order sequence for machine', // Column comment
                        'after' => 'batch_compatible', // Column comment
                    )
                );
                // Add the column to the table
                $this->dbforge->add_column('locations', $fields);
                echo "Column 'order_sequence' added to 'locations' table successfully.\n";
            }
            else {
                echo "Column 'order_sequence' already exists in 'locations'.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
