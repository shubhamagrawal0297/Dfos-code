<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// @kiran@09022026
// Performance Optimization – Add indexes for linear next section query & related lookups
class Migration_Add_indexes_for_linear_section_flow_lotomaster extends CI_Migration {

    public function up()
    {
        $database = $this->db->database;

        $indexes = [

            // form_via_form_main_field_options
            'form_via_form_main_field_options' => [
                'idx_field_options_next_section_id' => 'next_section_id',
                'idx_field_options_next_section'    => 'next_section_id, deleted_at',
                'idx_field_options_field'           => 'fvf_main_field_id, deleted_at',
            ],

            // form_via_form_main_sections
            'form_via_form_main_sections' => [
                'idx_sections_form_deleted_order' => 'fvf_main_form_id, deleted_at, order_sequence',
            ],

            // form_via_form_main_fields
            'form_via_form_main_fields' => [
                'idx_fields_section_conditional' => 'fvf_section_id, is_conditional_section_qn, deleted_at',
            ],

            // form_via_form_main_audit_answers
            'form_via_form_main_audit_answers' => [
                'idx_audit_answers_lookup' => 'fvf_main_audit_id, fvf_section_id, deleted_at, is_draft_answer',
            ],

            // form_via_form_audit_required_sections
            'form_via_form_audit_required_sections' => [
                'idx_required_sections' => 'audit_id, section_id, deleted_at',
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
