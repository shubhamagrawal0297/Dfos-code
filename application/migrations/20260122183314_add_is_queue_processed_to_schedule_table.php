<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//mitesh@22012026#ScheduleJobWorker
class Migration_Add_is_queue_processed_to_schedule_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_queue_processed', 'form_via_form_schedules')) {
            $this->db->query("ALTER TABLE form_via_form_schedules ADD COLUMN is_queue_processed TINYINT(1) DEFAULT 0");
        }
    }

    public function down() {
    }
}
