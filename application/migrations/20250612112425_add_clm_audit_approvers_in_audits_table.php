<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@12062025 - 387261 - Audit approval in TTM to be implemented at audit id level.
class Migration_Add_clm_audit_approvers_in_audits_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('audit_approvers', 'form_via_form_main_audits')) {
            $fields = array(
                'audit_approvers' => array(
                    'type' => 'TEXT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,            // Optional: Default value
                    'comment' => 'This column contains the value for audit approvers, which is used to display the audit for approval only to this user.', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audits', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
