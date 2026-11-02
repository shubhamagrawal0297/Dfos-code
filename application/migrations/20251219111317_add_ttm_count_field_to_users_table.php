<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_ttm_count_field_to_users_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('ttm_count', 'users')) {
            // Define the new column
            $fields = array(
                'ttm_count' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => 'Task to me count', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('users', $fields);
            echo "Column 'ttm_count' added to 'users' table successfully.\n";
        }
        else {
            echo "Column 'ttm_count' already exists in 'users'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
