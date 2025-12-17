<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_company_id_to_highlights_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('company_id', 'dashboard_highlights')) {
            // Define the new column
            $fields = array(
                'company_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => '', // Column comment
                    'after' => 'id', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('dashboard_highlights', $fields);
            echo "Column 'company_id' added to 'dashboard_highlights' table successfully.\n";
        }
        else {
            echo "Column 'company_id' already exists in 'dashboard_highlights'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
