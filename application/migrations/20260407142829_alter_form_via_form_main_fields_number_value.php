<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@07042026
class Migration_Alter_form_via_form_main_fields_number_value extends CI_Migration {

    public function up() {
        $this->db->query("ALTER TABLE `form_via_form_main_fields`
                CHANGE COLUMN `number_min_range` `number_min_range` FLOAT(14,4) NULL DEFAULT NULL AFTER `is_info_display_view`,
                CHANGE COLUMN `number_max_range` `number_max_range` FLOAT(14,4) NULL DEFAULT NULL AFTER `number_min_range`;");
    }

    public function down() {
    }
}
