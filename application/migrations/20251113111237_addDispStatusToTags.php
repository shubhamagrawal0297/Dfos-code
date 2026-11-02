<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDispStatusToTags extends CI_Migration {

    public function up() {
        // Add your migration logic here
         if (!$this->db->field_exists('disp_status', 'data_model_tags')) {
            // Define the new column
            $fields = array(
                'disp_status' => array(
                    'type' => 'int',       // Column type
                    'constraint' => '4',    // Column lenght
                    'null' => TRUE,
                    'default' => 1,        // Optional: Default value
                    'comment' => 'parameter display status in report', // Column comment
                    'after' => 'order_sequence'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('data_model_tags', $fields);
            echo "Column 'disp_status' added to 'data_model_tags' table successfully.\n";
        }
        else {
            echo "Column 'disp_status' already exists in 'data_model_tags' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
