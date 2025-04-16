<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_clm_fvf_fields_is_currentdate_selected extends CI_Migration {
    
    public function up() {
        if (!$this->db->field_exists('is_defaultdate_selected', 'form_via_form_main_fields')) {
            $fields = array(
                    'is_defaultdate_selected' => array(
                        'type' => 'TINYINT',       // Column type
                        'constraint' => 3,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => 1,         // Optional: Default value
                        'comment' => 'This field contains a flag to show current date in date answer type 1 : show : 0 : hide.', // Column comment
                    ),
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
