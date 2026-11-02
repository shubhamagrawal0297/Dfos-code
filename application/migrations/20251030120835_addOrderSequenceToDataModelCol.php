<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddOrderSequenceToDataModelCol extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('order_sequence', 'data_model_tags')) {
            // Define the new column
            $fields = array(
                'order_sequence' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => '11',    // Column lenght
                    'null' => TRUE,
                    'default' => 0,        // Optional: Default value
                    'comment' => 'for column order sequence', // Column comment
                    'after' => 'data_tag_length'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('data_model_tags', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
