<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@19032025 - Feature - Flag source audit ID while cloning an audit
class Migration_Add_clone_auditid_in_fvf_audits_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('clone_reference_audit_id', 'form_via_form_main_audits')) {
            $fields = array(
                'clone_reference_audit_id' => array(
                    'type' => 'int',       // Column type
                    'constraint' => '',       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'This field contains a cloned audit reference ID (current table primary key).', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_audits', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
