<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#@mitesh@01122025#DepartmentSorting
class Migration_Add_sort_sequence_column_to_tbl_department_master_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('order_sequence', 'tbl_department_master')) {
            // Define the new column
            $fields = array(
                'order_sequence' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => 'To manage ordering of department', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('tbl_department_master', $fields);
            echo "Column 'order_sequence' added to 'tbl_department_master' table successfully.\n";
        }
        else {
            echo "Column 'order_sequence' already exists in 'modules' tbl_department_master.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
