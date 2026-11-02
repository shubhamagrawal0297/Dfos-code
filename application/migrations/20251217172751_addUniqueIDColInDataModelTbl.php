<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddUniqueIDColInDataModelTbl extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_unique', 'data_model_tags')) {
            // Define the new column
            $fields = array(
                'is_unique' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => 'Grouping data based on this unique field, 1=fetch id based on this field while importing data', // Column comment
                    'after' => 'disp_status', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('data_model_tags', $fields);
            echo "Column 'is_unique' added to 'data_model_tags' table successfully.\n";
        }
        else {
            echo "Column 'is_unique' already exists in 'data_model_tags'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
