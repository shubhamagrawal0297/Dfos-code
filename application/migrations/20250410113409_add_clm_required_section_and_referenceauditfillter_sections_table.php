<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@10042025#sectionAnswerReferenceRequired
class Migration_Add_clm_required_section_and_referenceauditfillter_sections_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('required_section_id', 'form_via_form_main_sections')) {
            // Define the new column
            $fields = array(
                'required_section_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'Alert will show if the selected section is not submitted before submitting this section', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_sections', $fields);
        }
        if (!$this->db->field_exists('is_referenceaudit_filled', 'form_via_form_main_sections')) {
            // Define the new column
            $fields = array(
                'is_referenceaudit_filled' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => 'Verify Answer Reference Audit Submission for Required Section', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_sections', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
