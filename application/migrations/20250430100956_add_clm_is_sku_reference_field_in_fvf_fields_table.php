<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
class Migration_Add_clm_is_sku_reference_field_in_fvf_fields_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_sku_reference_field', 'form_via_form_main_fields')) {
            $fields = array(
                    'is_sku_reference_field' => array(
                        'type' => 'TINYINT',       // Column type
                        'constraint' => 3,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => 0,         // Optional: Default value
                        'comment' => 'When TRUE, this field provides SKU data for weight range validation', // Column comment
                    ),
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
