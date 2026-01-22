<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_schedule_job_for_all_schedule extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $allSchedules = "select * from form_via_form_schedules f where f.deleted_at = '0000-00-00 00:00:00'";
    }

    public function down() {
        // Add your rollback logic here
    }
}
