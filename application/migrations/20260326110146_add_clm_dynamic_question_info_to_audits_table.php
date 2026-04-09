<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@26032026 - FR - Dynamic Question Info. for Sec Forms - API
class Migration_Add_clm_dynamic_question_info_to_audits_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('dynamic_question_info', 'form_via_form_main_audits')) {
            $fields = array(
                'dynamic_question_info' => array(
                    'type' => 'JSON',
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'Dynamic question info for form via form main audits (Example:{"product_name": "Screen","min": 50,"max": 40})'
                )
            );
            $this->dbforge->add_column('form_via_form_main_audits', $fields);
            echo "Column 'dynamic_question_info' added to 'form_via_form_main_audits' table successfully.\n";
        }
        else {
            echo "Column 'dynamic_question_info' already exists in 'form_via_form_main_audits'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
