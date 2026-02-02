<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@20012026#PQCS_Material_Vendor_validation
class Migration_Create_material_plant_validation_table_hero extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `pqcs_vendor_material_validation` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `material` TEXT NOT NULL,
                `scp_vendor` TEXT NOT NULL,
                `status` TINYINT(1) DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                `deleted_at` TIMESTAMP DEFAULT NULL
            )
        ");
        echo "Table pqcs_vendor_material_validation created successfully.\n";
    }

    public function down() {
        // Add your rollback logic here
    }
}
