<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@20012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers
class Migration_Add_clm_enable_conditional_sections_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('enable_conditional_sections', 'form_via_form_main_forms')) {
            $fields = array(
                'enable_conditional_sections' => array(
                    'type' => 'TINYINT',
                    'null' => TRUE,
                    'default' => 0,
                    'comment' => 'This flag determines whether to enable conditional sections for a form (1: as enabled, 0: as disabled).',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'enable_conditional_sections' added to 'form_via_form_main_forms' table successfully.\n";
        }
        else {
            echo "Column 'enable_conditional_sections' already exists in 'form_via_form_main_forms' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
