<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_user_col_data_model_tag_tbl extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('data_model_tags')) {
            echo "Table 'data_model_tags' does not exist.\n";
        } else {
            if (!$this->db->field_exists('assign_users', 'data_model_tags')) {
                // Define the new column
                $fields = array(
                    'assign_users' => array(
                        'type' => 'TEXT',       // Column type
                        //'constraint' => 150,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => '', // Column comment
                        'after' => 'editable', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('data_model_tags', $fields);
                echo "Column 'assign_users' added to 'data_model_tags' table successfully.\n";
            }
            else {
                echo "Column 'assign_users' already exists in 'data_model_tags'.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
