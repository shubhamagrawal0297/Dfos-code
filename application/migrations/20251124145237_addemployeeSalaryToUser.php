<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddemployeeSalaryToUser extends CI_Migration {

    public function up() {
        // Add your migration logic here
        
        if (!$this->db->field_exists('employee_salary', 'users')) {
            // Define the new column
            $fields = array(
                'employee_salary' => array(
                    'type' => 'DECIMAL',       // Column type
                    'constraint' => '10,2',    // Column lenght
                    'null' => TRUE,
                    'default' => NULL,        // Optional: Default value
                    'comment' => 'employee salary field added for man power planning', // Column comment
                    'after' => 'special_access'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('users', $fields);
            echo "Column 'employee_salary' added to 'users' table successfully.\n";
        }
        else {
            echo "Column 'employee_salary' already exists in 'users' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
