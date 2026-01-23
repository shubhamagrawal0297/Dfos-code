<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@21012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers
class Migration_Create_table_form_via_form_audit_required_sections extends CI_Migration {

    public function up() {

        if (!$this->db->table_exists('form_via_form_audit_required_sections'))
        {
            // Create form_via_form_audit_required_sections table
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'form_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'audit_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'section_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE
                ],
                'skipped_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                    'comment' => 'When section was skipped'
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'default' => NULL
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'default' => NULL
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'default' => NULL
                ]
            ]);
            
            // Primary Key
            $this->dbforge->add_key('id', TRUE);
            
            // Create table
            $this->dbforge->create_table('form_via_form_audit_required_sections', TRUE);
            
            // Add Foreign Keys
            $this->db->query('
                ALTER TABLE `form_via_form_audit_required_sections`
                ADD CONSTRAINT `fk_form_via_form_audit_required_sections_audit`
                FOREIGN KEY (`audit_id`) REFERENCES `form_via_form_main_audits`(`fvf_main_audit_id`)
                ON DELETE CASCADE
            ');
            
            $this->db->query('
                ALTER TABLE `form_via_form_audit_required_sections`
                ADD CONSTRAINT `fk_form_via_form_audit_required_sections_section`
                FOREIGN KEY (`section_id`) REFERENCES `form_via_form_main_sections`(`fvf_section_id`)
            ');
            
            // Add Unique Constraint
            $this->db->query('
                ALTER TABLE `form_via_form_audit_required_sections`
                ADD UNIQUE KEY `unique_audit_section` (`audit_id`, `section_id`)
            ');
            
            // Add Indexes
            $this->db->query('
                CREATE INDEX `idx_cnsection_form_id` 
                ON `form_via_form_audit_required_sections` (`form_id`)
            ');

            $this->db->query('
                CREATE INDEX `idx_cnsection_audit_id` 
                ON `form_via_form_audit_required_sections` (`audit_id`)
            ');
            
            $this->db->query('
                CREATE INDEX `idx_cnsection_section_id` 
                ON `form_via_form_audit_required_sections` (`section_id`)
            ');

            echo "Table form_via_form_audit_required_sections created successfully";
        } else {
            echo "Table form_via_form_audit_required_sections already exists";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
