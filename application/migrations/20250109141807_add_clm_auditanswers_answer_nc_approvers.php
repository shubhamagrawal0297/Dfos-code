<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@09012025#questionncapprovers
class Migration_Add_clm_auditanswers_answer_nc_approvers extends CI_Migration {
    
    public function up() {
        if (!$this->db->field_exists('answer_nc_approvers', 'form_via_form_main_audit_answers')) {
            // Define the new column
            $fields = array(
                'answer_nc_approvers' => array(
                    'type' => 'text',       // Column type
                    'constraint' => '',       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'This field contain ids(users table user_id) of NC approvers', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
