<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@11072026#PQCS_Vendor_Material_Management

class Migration_Add_pqcs_vendor_material_validation_columns extends CI_Migration {

    public function up() {
        $columns = $this->db->query("SHOW COLUMNS FROM pqcs_vendor_material_validation")->result_array();
        $existing = array_column($columns, 'Field');

        if (!in_array('plant', $existing)) {
            $this->db->query("ALTER TABLE `pqcs_vendor_material_validation` ADD COLUMN `plant` VARCHAR(50) NOT NULL DEFAULT '' AFTER `material`");
        }
        if (!in_array('part_name', $existing)) {
            $this->db->query("ALTER TABLE `pqcs_vendor_material_validation` ADD COLUMN `part_name` VARCHAR(255) NOT NULL DEFAULT '' AFTER `scp_vendor`");
        }
        if (!in_array('is_workflow_created', $existing)) {
            $this->db->query("ALTER TABLE `pqcs_vendor_material_validation` ADD COLUMN `is_workflow_created` TINYINT(1) NOT NULL DEFAULT 0 AFTER `part_name`");
        }
        echo "pqcs_vendor_material_validation columns updated successfully.\n";
    }

    public function down() {
    }
}
