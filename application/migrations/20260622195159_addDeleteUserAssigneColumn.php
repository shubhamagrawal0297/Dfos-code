<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDeleteUserAssigneColumn extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('data_model')) {
            echo "Table 'data_model' does not exist.\n";
        } else {
            if (!$this->db->field_exists('delete_user_assigne', 'data_model')) {
                // Define the new column
                $fields = array(
                    'delete_user_assigne' => array(
                        'type' => 'TEXT',       // Column type
                        //'constraint' => 150,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => '', // Column comment
                        'after' => 'assign_users', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('data_model', $fields);
                echo "Column 'delete_user_assigne' added to 'data_model' table successfully.\n";
            }
            else {
                echo "Column 'delete_user_assigne' already exists in 'data_model'.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
