<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddOrderSeqToLocation extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // Add your migration logic here
        if (!$this->db->field_exists('order_sequence', 'ank_tags')) {
            // Define the new column
            $fields = array(
                'order_sequence' => array(
                    'type' => 'int',       // Column type
                    'constraint' => '11',    // Column lenght
                    'null' => TRUE,
                    'default' => NULL,        // Optional: Default value
                    'comment' => 'parameter Order Sequence', // Column comment
                    'after' => 'status'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('ank_tags', $fields);
            echo "Column 'order_sequence' added to 'ank_tags' table successfully.\n";
        }
        else {
            echo "Column 'order_sequence' already exists in 'ank_tags' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
