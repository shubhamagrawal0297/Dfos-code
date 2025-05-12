<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/*
* @mitesh@06022025 #Nc_card_color
* Feature - NC Audit Card highlight color to change with respect to dependency 
*/
class Migration_Add_nc_card_color_column_to_form_via_form_main_audits_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('nc_card_color', 'form_via_form_main_audits')) {
            // Define the new column
            $fields = array(
                'nc_card_color' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'To show NC card color in TTM - NC Audits and NC Approvals tab', // Column comment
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
