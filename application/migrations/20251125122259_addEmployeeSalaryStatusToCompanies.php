<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddEmployeeSalaryStatusToCompanies extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('employee_salary_status', 'companies')) {
            // Define the new column
            $fields = array(
                'employee_salary_status' => array(
                    'type' => 'int',       // Column type
                    'constraint' => '2',    // Column lenght
                    'null' => TRUE,
                    'default' => 0,        // Optional: Default value
                    'comment' => 'employee salary status field added', // Column comment
                    'after' => 'font_color'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('companies', $fields);
            echo "Column 'employee_salary_status' added to 'companies' table successfully.\n";
        }
        else {
            echo "Column 'employee_salary_status' already exists in 'companies' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
