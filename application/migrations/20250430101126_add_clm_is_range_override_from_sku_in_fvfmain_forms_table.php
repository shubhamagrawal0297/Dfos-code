<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
class Migration_Add_clm_is_range_override_from_sku_in_fvfmain_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('enable_auto_apply_sku_ranges', 'form_via_form_main_forms')) {
            $fields = array(
                    'enable_auto_apply_sku_ranges' => array(
                        'type' => 'TINYINT',       // Column type
                        'constraint' => 3,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => 0,         // Optional: Default value
                        'comment' => 'When TRUE, Bluetooth questions range replaced with SKU min/max ranges', // Column comment
                    ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
