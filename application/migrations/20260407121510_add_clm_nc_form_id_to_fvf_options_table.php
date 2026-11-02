<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// @kiran@13042026#ncformoptionwise - FR - To trigger different CAPA forms on the basis of option selected for a question. In case of NG selection, CAPA_1 to be triggered, and in case of OK-OPFI selection CAPA_2 to be selected.
class Migration_Add_clm_nc_form_id_to_fvf_options_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('option_nc_form_id', 'form_via_form_main_field_options')) {
            $fields = array(
                'option_nc_form_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'Assign the NC form (Closure form) option-wise, meaning: if NG is selected, trigger CAPA_1, if OK-OPFI is selected, trigger CAPA_2.'
                )
            );
            $this->dbforge->add_column('form_via_form_main_field_options', $fields);
            echo "Column 'option_nc_form_id' added to 'form_via_form_main_field_options' table successfully.\n";
        }
        else {
            echo "Column 'option_nc_form_id' already exists in 'form_via_form_main_field_options'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
