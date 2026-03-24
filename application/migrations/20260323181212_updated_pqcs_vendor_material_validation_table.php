<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Updated_pqcs_vendor_material_validation_table extends CI_Migration {

    public function up() {
        $this->db->query("
            DROP TABLE IF EXISTS `pqcs_vendor_material_validation`;
        ");
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `pqcs_vendor_material_validation` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `material` TEXT NOT NULL,
                `plant` TEXT NOT NULL,
                `scp_vendor` TEXT NOT NULL,
                `part_name` TEXT NOT NULL,
                `is_workflow_created` TINYINT(1) DEFAULT 0 COMMENT '0 = Not Created, 1 = Created',
                `status` TINYINT(1) DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                `deleted_at` TIMESTAMP DEFAULT NULL
            )
        ");

        echo "pqcs_vendor_material_validation table updated successfully.";
    }

    public function down() {
        // Add your rollback logic here
    }
}
