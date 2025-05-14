<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@13052025 - SKU list status related issue
class Migration_Change_defaultvalue_material_description_status_clm extends CI_Migration {
    
    public function up() {
        $this->db->query("ALTER TABLE `materials_description` CHANGE COLUMN `material_status` `material_status` TINYINT NOT NULL DEFAULT '0' AFTER `avg_consumption`;");
    }

    public function down() {
        // Add your rollback logic here
    }
}
