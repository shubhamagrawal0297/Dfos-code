<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@20012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers
class Migration_Add_clm_next_section_id_to_field_options_table extends CI_Migration {

    public function up() {

        if (!$this->db->field_exists('is_conditional_section', 'form_via_form_main_sections')) {
            $fields = array(
                'is_conditional_section' => array(
                    'type' => 'TINYINT',
                    'null' => TRUE,
                    'default' => 0,
                    'comment' => 'This flag determines whether this section is conditional or normal (1: as conditional means show in options next section id selection list, 0: as normal).',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_sections', $fields);
            echo "Column 'is_conditional_section' added to 'form_via_form_main_sections' table successfully.\n";
        }
        else {
            echo "Column 'is_conditional_section' already exists in 'form_via_form_main_sections' table.\n";
        }

        if (!$this->db->field_exists('is_conditional_section_qn', 'form_via_form_main_fields')) {
            $fields = array(
                'is_conditional_section_qn' => array(
                    'type' => 'TINYINT',
                    'null' => TRUE,
                    'default' => 0,
                    'comment' => 'This flag determines whether to enable conditional section for a question (1: as enabled, 0: as disabled).',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
            echo "Column 'is_conditional_section_qn' added to 'form_via_form_main_fields' table successfully.\n";
        }
        else {
            echo "Column 'is_conditional_section_qn' already exists in 'form_via_form_main_fields' table.\n";
        }
        
        if (!$this->db->field_exists('next_section_id', 'form_via_form_main_field_options')) {
            $fields = array(
                'next_section_id' => array(
                    'type' => 'INT',
                    'null' => TRUE,
                    'default' => 0,
                    'comment' => 'This flag determines the next section id which is going to open based on the selected option.',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_field_options', $fields);
            echo "Column 'next_section_id' added to 'form_via_form_main_field_options' table successfully.\n";
        }
        else {
            echo "Column 'next_section_id' already exists in 'form_via_form_main_field_options' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
