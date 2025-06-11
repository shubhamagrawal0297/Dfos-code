<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@06062025#allowauditresubmit - 386658 - Allow edit answer based on approval status (Audit level) Show re-submit button in activity list screen in case of audit approval marked as status"Reject"
class Migration_Add_clm_enable_audit_resubmission_audits_table extends CI_Migration {
    
    public function up() {
        if (!$this->db->field_exists('enable_audit_resubmission', 'form_via_form_main_audits')) {
            $fields = array(
                'enable_audit_resubmission' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => 'This column displays a re-submit button in the activity list. The flag (enable_audit_resubmission) should only be true if the audit approval has been rejected.', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audits', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
