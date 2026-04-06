<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@06042026#RejectRemarkForNCAudit
class Migration_Add_rejection_remark_field_to_form_via_form_main_audit_answers_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('rejection_remark', 'form_via_form_main_audit_answers')) {
            // Define the new column
            $fields = array(
                'rejection_remark' => array(
                    'type'       => 'TEXT',
                    'null'       => TRUE,
                    'default' => null,
                )
            );

            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
            echo "Column 'rejection_remark' added to 'form_via_form_main_audit_answers' table successfully.\n";
        }
        else {
            echo "Column 'rejection_remark' already exists in 'form_via_form_main_audit_answers'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
