<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_clm_gn_api_flg_form_via_form_main_forms extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @gunjan@24022025 - ## add new column in main form_via_form_main_forms table
        if (!$this->db->field_exists('gn_api_flg', 'form_via_form_main_forms')) {
            // Define the new column
            $fields = array(
                'gn_api_flg' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => '0 : form name is not generated with Genarate name API
                                1 : form name is generated with Genarate name API', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
