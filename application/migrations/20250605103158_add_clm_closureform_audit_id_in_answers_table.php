<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@05062025#ncauditsclosurestatus - 386659 - The NC Audits tab displays the status based on the NC closure form workflow status
class Migration_Add_clm_closureform_audit_id_in_answers_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('closureform_audit_id', 'form_via_form_main_audit_answers')) {
            $fields = array(
                'closureform_audit_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => null,         // Optional: Default value
                    'comment' => 'This column contains the audit ID from the audits table, which is submitted to close the NC.', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
