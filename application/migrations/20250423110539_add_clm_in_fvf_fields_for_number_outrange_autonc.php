<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@23042025 - Feature - 382621 - Need a check to hide and show the NC task responsibility option in the number answer type - API
class Migration_Add_clm_in_fvf_fields_for_number_outrange_autonc extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_outrange_nc_enabled', 'form_via_form_main_fields')) {
            $fields = array(
                    'is_outrange_nc_enabled' => array(
                        'type' => 'TINYINT',       // Column type
                        'constraint' => 3,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => 1,         // Optional: Default value
                        'comment' => 'When the entered number value falls outside the valid range, the UI must display the option to assign an NC task.', // Column comment
                    ),
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
