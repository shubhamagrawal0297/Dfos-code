<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_two_columns_to_fvf_combined_table extends CI_Migration {

    public function up() {
        if($this->db->table_exists('fvf_combined')) {
            if (!$this->db->field_exists('called_from', 'fvf_combined')) {
                // Define the new column
                $fields = array(
                    'called_from' => array(
                        'type'       => 'VARCHAR',
                        'constraint' => "100",
                        'null'       => TRUE,
                        'default' => null,
                    )
                );

                // Add the column to the table
                $this->dbforge->add_column('fvf_combined', $fields);
                echo "Column 'called_from' added to 'fvf_combined' table successfully.\n";
            }
            else {
                echo "Column 'called_from' already exists in 'fvf_combined'.\n";
            }

            if (!$this->db->field_exists('entry_date', 'fvf_combined')) {
                // Define the new column
                $fields = array(
                    'entry_date' => array(
                        'type'       => 'DATETIME',
                        'null'       => TRUE,
                        'default' => null,
                    )
                );

                // Add the column to the table
                $this->dbforge->add_column('fvf_combined', $fields);
                echo "Column 'entry_date' added to 'fvf_combined' table successfully.\n";
            }
            else {
                echo "Column 'entry_date' already exists in 'fvf_combined'.\n";
            }
        } else {
            echo "fvf_combined Table does not exist";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
