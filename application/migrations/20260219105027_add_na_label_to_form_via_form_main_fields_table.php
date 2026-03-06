<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@19022026#NaLabelDynamic
class Migration_Add_na_label_to_form_via_form_main_fields_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('fvf_main_field_na_name', 'form_via_form_main_fields'))
        {
            $this->db->query("ALTER TABLE form_via_form_main_fields ADD COLUMN fvf_main_field_na_name VARCHAR(255) NULL AFTER fvf_main_field_nc_name");
        }
    }

    public function down() {
        
    }
}
