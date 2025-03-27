<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@26032025 - Bug - Unable to complete the draft audit, as the pending sections are not opening for audit submission and throws 504 Gateway timoeout error.
class Migration_Add_index_fields_opt_questions_table extends CI_Migration {

    public function up() {
        $database = $this->db->database; // Get the current database name
        $table_name = 'form_via_form_main_fields_opt_questions';

        // Define the indexes to be created
        $indexes = [
            'idx_optqn_option_id' => 'option_id',
            'idx_optqn_question_id' => 'question_id'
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
