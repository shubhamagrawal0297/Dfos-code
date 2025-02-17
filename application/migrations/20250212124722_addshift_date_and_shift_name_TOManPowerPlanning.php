<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Addshift_date_and_shift_name_TOManPowerPlanning extends CI_Migration {

    public function up() {
        // Add your migration logic here shift date columns
        if (!$this->db->field_exists('shift_date', 'tbl_manpower_planning')) {
            // Define the column to add
            $fields = [
                'shift_date' => [
                    'type'       => 'DATE',
                    'null'       => TRUE,   // NOT NULL
                    'after'      => 'shift_id', // Add after the 'company_id' column (optional)
                    'comment' => 'Contain shift date',
                ]
            ];
            // Add the column to the table
            $this->dbforge->add_column('tbl_manpower_planning', $fields);
        }
        if (!$this->db->field_exists('shift_name', 'tbl_manpower_planning')) {
            // Define the column to add
            $fields = [
                'shift_name' => [
                    'type' => 'varchar',
                    'constraint' => 255,
                    'null' => TRUE,
                    'default' => NULL,
                    'after'      => 'shift_date', // Add after the 'company_id' column (optional)
                    'comment' => 'Contain shift name',
                ]
            ];
            // Add the column to the table
            $this->dbforge->add_column('tbl_manpower_planning', $fields);
        }

        // add shift date and shift to line incharge table 
        if (!$this->db->field_exists('shift_date', 'tbl_manpower_planning_line')) {
            // Define the column to add
            $fields = [
                'shift_date' => [
                    'type'       => 'DATE',
                    'null'       => TRUE,   // NOT NULL
                    'after'      => 'line_incharge', // Add after the 'company_id' column (optional)
                    'comment' => 'Contain shift date',
                ]
            ];
            // Add the column to the table
            $this->dbforge->add_column('tbl_manpower_planning_line', $fields);
        }
        if (!$this->db->field_exists('shift_name', 'tbl_manpower_planning_line')) {
            // Define the column to add
            $fields = [
                'shift_name' => [
                    'type' => 'varchar',
                    'constraint' => 255,
                    'null' => TRUE,
                    'default' => NULL,
                    'after'      => 'shift_date', // Add after the 'company_id' column (optional)
                    'comment' => 'Contain shift name',
                ]
            ];
            // Add the column to the table
            $this->dbforge->add_column('tbl_manpower_planning_line', $fields);
        }

        // add shift date and shift to operator table 
        if (!$this->db->field_exists('shift_date', 'tbl_manpower_planning_machine_operator')) {
            // Define the column to add
            $fields = [
                'shift_date' => [
                    'type'       => 'DATE',
                    'null'       => TRUE,   // NOT NULL
                    'after'      => 'machine_operator', // Add after the 'company_id' column (optional)
                    'comment' => 'Contain shift date',
                ]
            ];
            // Add the column to the table
            $this->dbforge->add_column('tbl_manpower_planning_machine_operator', $fields);
        }
        if (!$this->db->field_exists('shift_name', 'tbl_manpower_planning_machine_operator')) {
            // Define the column to add
            $fields = [
                'shift_name' => [
                    'type' => 'varchar',
                    'constraint' => 255,
                    'null' => TRUE,
                    'default' => NULL,
                    'after'      => 'shift_date', // Add after the 'company_id' column (optional)
                    'comment' => 'Contain shift name',
                ]
            ];
            // Add the column to the table
            $this->dbforge->add_column('tbl_manpower_planning_machine_operator', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
