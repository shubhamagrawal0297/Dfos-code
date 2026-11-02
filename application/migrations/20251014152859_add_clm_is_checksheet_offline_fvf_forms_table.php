<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@28082025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode)
class Migration_Add_clm_is_checksheet_offline_fvf_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_checksheet_offline', 'form_via_form_main_forms')) {
            $fields = array(
                'is_checksheet_offline' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,            // Optional: Default value
                    'comment' => 'This column indicates whether a checksheet is available for offline audit submission (1 as available)', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
