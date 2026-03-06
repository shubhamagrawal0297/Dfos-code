<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@18022026#allowmainauditorsecondaryedit - Option to edit secondary form answer to the main form audit user by giving special access to the user.
class Migration_Add_clm_allow_main_auditor_secondary_edit_to_forms_table extends CI_Migration {
    
    public function up() {
        if (!$this->db->field_exists('allow_main_auditor_secondary_edit', 'form_via_form_main_forms')) {
            $fields = array(
                'allow_main_auditor_secondary_edit' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => 'This field Contain flag allow main form auditor to edit secondary form audit data (Default : 0 : OFF , 1 : Allow)', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'allow_main_auditor_secondary_edit' added to 'form_via_form_main_forms' table.\n";
        }else{
            echo "Column 'allow_main_auditor_secondary_edit' already exists in 'form_via_form_main_forms'.\n";
        }
    }

    public function down() {
        
    }
}
