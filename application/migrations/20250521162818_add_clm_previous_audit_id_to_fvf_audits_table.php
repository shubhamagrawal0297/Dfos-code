<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@21052025 - 382872 - In the form via form tables, I need a column: previous_form_audit_id so there is a link between audit ids between adjacent forms instead of just the linked_mainaudit_id.
class Migration_Add_clm_previous_audit_id_to_fvf_audits_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('previous_audit_id', 'form_via_form_main_audits')) {
            $fields = array(
                'previous_audit_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => null,         // Optional: Default value
                    'comment' => 'This column contains the audit ID of the previously submitted form.', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audits', $fields);
        }
        if (!$this->db->field_exists('previous_form_id', 'form_via_form_main_audits')) {
            $fields = array(
                'previous_form_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => null,         // Optional: Default value
                    'comment' => 'This column contains the form ID of the previously submitted form.', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audits', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
