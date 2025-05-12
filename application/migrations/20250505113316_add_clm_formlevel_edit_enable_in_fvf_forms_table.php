<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@05052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API
class Migration_Add_clm_formlevel_edit_enable_in_fvf_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('enable_edit_auditing', 'form_via_form_main_forms')) {
            $fields = array(
                'enable_edit_auditing' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => 'This column displays the audit level editing icon on the activity screen, allowing users to edit the audit after submission', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
