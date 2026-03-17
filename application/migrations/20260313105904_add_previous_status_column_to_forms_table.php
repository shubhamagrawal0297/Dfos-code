<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@16032026#PQCSLinkage
class Migration_Add_previous_status_column_to_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('previous_workflow_status', 'form_via_form_main_forms')) {
            $fields = array(
                'previous_workflow_status' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => 'Previous workflow status', // Column comment
                )
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'previous_workflow_status' added to 'form_via_form_main_forms' table.\n";
        }else{
            echo "Column 'previous_workflow_status' already exists in 'form_via_form_main_forms'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
