<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@18092025#ncassigntab_itc - This column identifies the assigner of the Non-Conformance (NC). If this column is null or empty, the system will use the value from the user_id column to determine the assigner
class Migration_Add_clm_task_assigned_by_id_in_answers_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('task_assignedby_id', 'form_via_form_main_audit_answers')) {
            $fields = array(
                'task_assignedby_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,            // Optional: Default value
                    'after' => 'nc_remark',
                    'comment' => 'This column identifies the assigner of the Non-Conformance (NC). If this column is null or empty, the system will use the value from the user_id column to determine the assigner', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
