<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddSapIDColFvfCombined extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('fvf_combined')) {
            echo "Table 'fvf_combined' does not exist.\n";
        } else {
            if (!$this->db->field_exists('sap_id', 'fvf_combined')) {
                // Define the new column
                $fields = array(
                    'sap_id' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 100,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => '', // Column comment
                        'after' => 'universal_tag_form', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('fvf_combined', $fields);
                echo "Column 'sap_id' added to 'fvf_combined' table successfully.\n";
            }
            else {
                echo "Column 'sap_id' already exists in 'fvf_combined'.\n";
            }

            if ($this->db->field_exists('answer', 'fvf_combined')) {
                $fields = array(
                    'answer' => array(
                        'type' => 'TEXT',       // Column type
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => '', // Column comment
                    ),
                );
                $this->dbforge->modify_column('fvf_combined', $fields);
                echo "Column 'answer' modified to TEXT in 'fvf_combined' table successfully.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
