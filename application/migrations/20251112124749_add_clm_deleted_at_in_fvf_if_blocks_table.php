<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@12112025#ifblocksoftdelete - Feature - 398248 - Add soft delete for if-block conditions
class Migration_Add_clm_deleted_at_in_fvf_if_blocks_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('deleted_at', 'form_via_form_if_blocks')) {
            // Define the new column
            $fields = array(
                'deleted_at' => array(
                    'type' => 'DATETIME',       // Column type
                    'null' => TRUE,
                    'default' => NULL,       // Optional: Default value
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_if_blocks', $fields);
            echo "Column 'deleted_at' added to 'form_via_form_if_blocks' table successfully.\n";
        }
        else {
            echo "Column 'deleted_at' already exists in 'form_via_form_if_blocks' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
