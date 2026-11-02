<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Alter_reference_audit_id extends CI_Migration {

    public function up() {
        
        // Add your migration logic here
        // $tables = $this->db->query("SELECT data_model_table_name FROM data_model WHERE data_model_table_name IS NOT NULL AND deleted_at = '0000-00-00 00:00:00'")->result();

        // foreach ($tables as $row) {
        //     if ($this->db->field_exists('reference_audit_id', $row->data_model_table_name)) {
        //         echo "Column 'reference_audit_id' already exists in '{$row->data_model_table_name}'.\n";
        //         $sql = "ALTER TABLE `{$row->data_model_table_name}`
        //             MODIFY COLUMN `reference_audit_id` VARCHAR(255) NULL";
        //         $this->db->query($sql);
        //     } else {
                
        //         //@kiran@29122025 - PICL specific condition to skip adding column
        //         // if (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] == 'web.dfos.co' && isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/picl') !== false) {
        //         //     //Skip this migration for picl because it goes in lopp of adding column again and again
        //         //     echo "Skipping adding 'reference_audit_id' column in '{$row->data_model_table_name}' for picl environment.\n";
        //         //     continue;
        //         // }
        //         //end@kiran

        //         echo "Column 'reference_audit_id' added in '{$row->data_model_table_name}'.\n";
        //         $sql = "ALTER TABLE `{$row->data_model_table_name}`
        //             ADD COLUMN `reference_audit_id` VARCHAR(255) NULL";
        //         $this->db->query($sql);
        //     }
        // }
    }

    public function down() {
        // Add your rollback logic here
    }
}
