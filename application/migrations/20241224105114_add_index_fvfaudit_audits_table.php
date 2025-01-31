<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_index_fvfaudit_audits_table extends CI_Migration {

    public function up() {

        $database = $this->db->database; // Get the current database name
        $table_name = 'form_via_form_main_audits';

        // Define the indexes to be created
        $indexes = [
            'idx_audits_linked_mainaudit_id' => 'linked_mainaudit_id',
            'idx_audits_user_id' => 'user_id',
            'idx_audits_fvf_main_form_id' => 'fvf_main_form_id',
            'idx_audit_module_id' => 'module_id',
            'idx_audits_nc_id' => 'nc_id',
        ];

        foreach ($indexes as $index_name => $column_name) {
            // Check if the index already exists
            $query = $this->db->query("
                SELECT COUNT(1) AS count
                FROM information_schema.statistics
                WHERE table_schema = '{$database}'
                AND table_name = '{$table_name}'
                AND index_name = '{$index_name}'
            ");
            
            if ($query->row()->count == 0) {
                // Create the index if it does not exist
                $this->db->query("CREATE INDEX {$index_name} ON {$table_name}({$column_name})");
                //echo "Created index: {$index_name} on column: {$column_name}\n";
            } else {
                //echo "Index {$index_name} already exists, skipping creation.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
