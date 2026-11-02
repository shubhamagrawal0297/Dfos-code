<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddRatingToServiceTicket extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if($this->db->table_exists('service_tickets')) {
            if (!$this->db->field_exists('rating', 'service_tickets')) {
                // Define the new column
                $fields = array(
                    'rating' => array(
                        'type'       => 'INT',
                        'constraint' => 1,
                        'null'       => TRUE,
                        'default' => 0,
                        'comment' => 'service ticket rating', // Column comment
                        // 'after'      => 'status' // Places it after your status column
                    ),
                    'feedback_description' => array(
                        'type'       => 'TEXT',
                        'null'       => TRUE,
                        'comment' => 'service ticket feedback description', // Column comment
                        // 'after'      => 'product_rating'
                    ),
                    'feedback_date' => array(
                        'type'       => 'DATETIME',
                        'null'       => TRUE,
                        'comment' => 'service ticket feedback date', // Column comment
                        // 'after'      => 'feedback_text'
                    )
                );

                // Add the column to the table
                $this->dbforge->add_column('service_tickets', $fields);
                echo "Column 'rating' added to 'service_tickets' table successfully.\n";
            }
            else {
                echo "Column 'rating' already exists in 'service_tickets'.\n";
            }
        } else {
            echo "service_tickets Table does not exist";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
