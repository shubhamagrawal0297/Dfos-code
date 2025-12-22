<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Alter_reference_audit_id extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $tables = $this->db->query("SELECT data_model_table_name FROM data_model WHERE data_model_table_name IS NOT NULL AND deleted_at = '0000-00-00 00:00:00'")->result();

        foreach ($tables as $row) {
            $sql = "ALTER TABLE `{$row->data_model_table_name}`
                    MODIFY COLUMN `reference_audit_id` VARCHAR(255) NULL";
            $this->db->query($sql);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
