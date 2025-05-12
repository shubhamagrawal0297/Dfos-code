<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Dynamic_module_label_schedule_update extends CI_Migration
{

    public function up()
    {
        if ($this->db->field_exists('is_on_off', 'new_dynamic_label')) {
            $this->db->query("UPDATE `new_dynamic_label` SET `is_on_off`=1 WHERE  `label_slug`='tab_schedule';");
        }
    }
    public function down()
    {
        // Add your rollback logic here
    }
}
