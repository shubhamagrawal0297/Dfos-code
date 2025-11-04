<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@29102025#ScheduleReorder
class Migration_Add_schedule_order_to_form_via_form_schedules_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('schedule_order_no', 'form_via_form_schedules')) {
            // Define the new column
            $fields = array(
                'schedule_order_no' => array(
                    'type' => 'integer',       // Column type
                    'constraint' => '255',    // Column lenght
                    'null' => TRUE,
                    'default' => NULL,        // Optional: Default value
                    'comment' => 'Schedule Order Sequence', // Column comment
                    'after' => 'fvf_schedule_id'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_schedules', $fields);
            echo "Column 'schedule_order_no' added to 'form_via_form_schedules' table successfully.\n";
        }
        else {
            echo "Column 'schedule_order_no' already exists in 'form_via_form_schedules' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
