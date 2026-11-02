<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_user_col_data_model_tbl extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('data_model')) {
            echo "Table 'data_model' does not exist.\n";
        } else {
            if (!$this->db->field_exists('assign_users', 'data_model')) {
                // Define the new column
                $fields = array(
                    'assign_users' => array(
                        'type' => 'TEXT',       // Column type
                        //'constraint' => 150,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => '', // Column comment
                        'after' => 'module_id', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('data_model', $fields);
                echo "Column 'assign_users' added to 'data_model' table successfully.\n";
            }
            else {
                echo "Column 'assign_users' already exists in 'data_model'.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
