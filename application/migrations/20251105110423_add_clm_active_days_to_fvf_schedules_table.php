<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@05112025#scheduledayselection - 397874 - A feature for weekly & monthly schedules by which admin will be able to select any particular date withing these intervals. Now this audit will be visible to user on schedule screen on that day only which is selected
class Migration_Add_clm_active_days_to_fvf_schedules_table extends CI_Migration {
    
    public function up() {
        if (!$this->db->field_exists('active_days', 'form_via_form_schedules')) {
            // Define the new column
            $fields = array(
                'active_days' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => '255',    // Column lenght
                    'null' => TRUE,
                    'default' => NULL,       // Optional: Default value
                    'comment' => 'Stores active days for weekly schedules where the form is visible to users. Blank or NULL means visible every day.(Monday : 1,Tuesday:2,Wednesday:3..,Sunday:7)', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_schedules', $fields);
            echo "Column 'active_days' added to 'form_via_form_schedules' table successfully.\n";
        }
        else {
            echo "Column 'active_days' already exists in 'form_via_form_schedules' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
