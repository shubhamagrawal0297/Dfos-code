<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_index_to_fvf_schedules_table extends CI_Migration {

    public function up() {
        $database = $this->db->database; // Get the current database name
        $table_name = 'form_via_form_schedules';

        // Define the indexes to be created
        $indexes = [
            'idx_fvfschedules_module_id' => 'module_id',
            'idx_fvfschedules_company_id' => 'company_id',
            'idx_fvfschedules_plant_id' => 'plant_id',
            'idx_fvfschedules_area_id' => 'area_id',
            'idx_fvfschedules_resource_id' => 'resource_id'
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
                echo "Created index: {$index_name} on column: {$column_name}\n";
            } else {
                echo "Index {$index_name} already exists, skipping creation.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
