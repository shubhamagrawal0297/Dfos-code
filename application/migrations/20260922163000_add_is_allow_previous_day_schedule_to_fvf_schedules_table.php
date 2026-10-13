<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_is_allow_previous_day_schedule_to_fvf_schedules_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_allow_previous_day_schedule', 'form_via_form_schedules')) {
            $fields = array(
                'is_allow_previous_day_schedule' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => FALSE,
                    'default' => 0,
                    'comment' => 'When enabled, pending schedule from previous day shows Start Audit on calendar',
                ),
            );
            $this->dbforge->add_column('form_via_form_schedules', $fields);
            echo "Column 'is_allow_previous_day_schedule' added to 'form_via_form_schedules' table successfully.\n";
        } else {
            echo "Column 'is_allow_previous_day_schedule' already exists in 'form_via_form_schedules' table.\n";
        }
    }

    public function down() {
        if ($this->db->field_exists('is_allow_previous_day_schedule', 'form_via_form_schedules')) {
            $this->dbforge->drop_column('form_via_form_schedules', 'is_allow_previous_day_schedule');
        }
    }
}
