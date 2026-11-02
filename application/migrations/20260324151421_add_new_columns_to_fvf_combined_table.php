<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@24032026#is_na-is_rnc-fvf_combined
class Migration_Add_new_columns_to_fvf_combined_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_na', 'fvf_combined')) {
            // Define the new column
            $fields = array(
                'is_na' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 10,
                    'null' => TRUE,
                    'default' => '',
                )
            );
            // Add the column to the table
            $this->dbforge->add_column('fvf_combined', $fields);
            echo "Column 'is_na' added to 'fvf_combined' table successfully.\n";
        }
        else {
            echo "Column 'is_na' already exists in 'fvf_combined'.\n";
        }

        if (!$this->db->field_exists('is_rnc', 'fvf_combined')) {
            // Define the new column
            $fields = array(
                'is_rnc' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => 0,
                )
            );
            // Add the column to the table
            $this->dbforge->add_column('fvf_combined', $fields);
            echo "Column 'is_rnc' added to 'fvf_combined' table successfully.\n";
        }
        else {
            echo "Column 'is_rnc' already exists in 'fvf_combined'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
