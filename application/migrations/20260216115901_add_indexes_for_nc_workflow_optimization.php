<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// @kiran@16022026
// Performance Optimization – Add indexes for NC list & workflow query optimization
class Migration_Add_indexes_for_nc_workflow_optimization extends CI_Migration {

    public function up()
    {
        $database = $this->db->database;

        $indexes = [

            // form_via_form_main_audits
            'form_via_form_main_audits' => [

                // Module + secondary + draft filtering
                'idx_main_audit_module' => 'module_id, is_secondary_audit, deleted_at, is_draft_save',

                // Secondary audit lookup
                'idx_secondary_lookup' => 'linked_mainaudit_id, fvf_main_form_id, deleted_at',

                // Audit approval filtering
                'idx_audit_main_lookup' => 'fvf_main_audit_id, deleted_at, approve_status',
            ],

            // form_via_form_ifblock_status
            'form_via_form_ifblock_status' => [
                'idx_ifblock_lookup' => 'audit_id, form_id, is_auditable, is_terminate',
            ],

            // form_via_form_main_audit_answers
            'form_via_form_main_audit_answers' => [

                // NC marked filtering
                'idx_ans_audit_nc' => 'fvf_main_audit_id, is_nc_marked, deleted_at',

                // Task responsibility filtering
                'idx_ans_task_status' => 'task_status, task_responsibility_id',
            ],
            
            // form_via_form_main_forms
            'form_via_form_main_forms' => [
                'idx_form_module_deleted' => 'module_id, deleted_at, fvf_main_form_id',
            ],
        ];

        foreach ($indexes as $table_name => $table_indexes) {
            foreach ($table_indexes as $index_name => $columns) {

                // Check if index already exists
                $query = $this->db->query("
                    SELECT COUNT(1) AS count
                    FROM information_schema.statistics
                    WHERE table_schema = '{$database}'
                      AND table_name = '{$table_name}'
                      AND index_name = '{$index_name}'
                ");

                if ((int)$query->row()->count === 0) {

                    $this->db->query("
                        CREATE INDEX {$index_name}
                        ON {$table_name} ({$columns})
                    ");

                    echo "Created index: {$index_name} on {$table_name} ({$columns})\n";

                } else {
                    echo "Index {$index_name} already exists on {$table_name}, skipping.\n";
                }
            }
        }
    }

    public function down()
    {
        // Optional rollback (safe to leave empty in prod migrations)
        // Add DROP INDEX statements here only if you are 100% sure
    }
}