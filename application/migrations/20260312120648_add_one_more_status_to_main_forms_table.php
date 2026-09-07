<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@16032026#PQCSLinkage
class Migration_Add_one_more_status_to_main_forms_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $this->db->query("ALTER TABLE `form_via_form_main_forms`
            CHANGE COLUMN `workflow_approve_status` `workflow_approve_status` INT NULL DEFAULT '0' COMMENT 'Pending - 0 , Approved - 1 , Rejected - 2 , Draft  - 3 , Sent for Approval - 4, Pending at Approver 1 - 5, Pending at Approver 2 - 6, Master File - 7, Hidden - 8, NPD Master - 9, NPD Draft - 10, NPD QAV - 11, Cloned From Library - 12, Linked - 13' AFTER `is_approval_required`;
        ");

        if (!$this->db->field_exists('pqcs_linked_with', 'form_via_form_main_forms')) {
            $fields = array(
                'pqcs_linked_with' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'Parent form id if linked with any', // Column comment
                )
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'pqcs_linked_with' added to 'form_via_form_main_forms' table.\n";
        }else{
            echo "Column 'pqcs_linked_with' already exists in 'form_via_form_main_forms'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
