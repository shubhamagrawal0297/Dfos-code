<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@29052026#WorkflowHoldStatus
class Migration_Add_hold_status_to_workflow_approve_status extends CI_Migration {

    public function up() {
        $this->db->query("ALTER TABLE `form_via_form_main_forms`
            CHANGE COLUMN `workflow_approve_status` `workflow_approve_status` INT NULL DEFAULT '0' COMMENT 'Pending - 0 , Approved - 1 , Rejected - 2 , Draft  - 3 , Sent for Approval - 4, Pending at Approver 1 - 5, Pending at Approver 2 - 6, Master File - 7, Hidden - 8, NPD Master - 9, NPD Draft - 10, NPD QAV - 11, Cloned From Library - 12, Linked - 13, Hold - 14' AFTER `is_approval_required`;
        ");
    }

    public function down() {
        $this->db->query("ALTER TABLE `form_via_form_main_forms`
            CHANGE COLUMN `workflow_approve_status` `workflow_approve_status` INT NULL DEFAULT '0' COMMENT 'Pending - 0 , Approved - 1 , Rejected - 2 , Draft  - 3 , Sent for Approval - 4, Pending at Approver 1 - 5, Pending at Approver 2 - 6, Master File - 7, Hidden - 8, NPD Master - 9, NPD Draft - 10, NPD QAV - 11, Cloned From Library - 12, Linked - 13' AFTER `is_approval_required`;
        ");
    }
}
