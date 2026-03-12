<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_remark_col_schedule_tbl extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('form_via_form_schedules')) {
            echo "Table 'form_via_form_schedules' does not exist.\n";
        } else {
            if (!$this->db->field_exists('change_sch_remark', 'form_via_form_schedules')) {
                // Define the new column
                $fields = array(
                    'change_sch_remark' => array(
                        'type' => 'TEXT',       // Column type
                        //'constraint' => 150,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => 'Change Schedule Remark', // Column comment
                        'after' => 'fvf_schedule_enddate', // Column comment
                    ),
                    'change_sch_by' => array(
                        'type' => 'INT',       // Column type
                        //'constraint' => 150,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => 'Change Schedule By', // Column comment
                        'after' => 'change_sch_remark', // Column comment
                    ),
                    'change_sch_date' => array(
                        'type' => 'DATETIME',       // Column type
                        //'constraint' => 150,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => 'Change Schedule Date', // Column comment
                        'after' => 'change_sch_by', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('form_via_form_schedules', $fields);
                echo "Column 'change_sch_remark' added to 'form_via_form_schedules' table successfully.\n";
            }
            else {
                echo "Column 'change_sch_remark' already exists in 'form_via_form_schedules'.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
        if ($this->db->table_exists('form_via_form_schedules')) {
            if ($this->db->field_exists('change_sch_remark', 'form_via_form_schedules')) {
                // Drop the column
                $this->dbforge->drop_column('form_via_form_schedules', 'change_sch_remark');
                echo "Column 'change_sch_remark' dropped from 'form_via_form_schedules' table successfully.\n";
            } else {
                echo "Column 'change_sch_remark' does not exist in 'form_via_form_schedules'.\n";
            }
        } else {
            echo "Table 'form_via_form_schedules' does not exist.\n";
        }
    }
}
