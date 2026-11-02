<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddShowUiNumberInActivityToChecksheetControl extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('show_ui_number_in_activity', 'form_via_form_main_forms')) {
            $fields = array(
                'show_ui_number_in_activity' => array(
                    'type'       => 'TINYINT',
                    'constraint' => '1',
                    'default'    => '0',
                    'comment'    => 'Show checksheet UI Number next to form name on Activity list and detail',
                ),
            );

            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'show_ui_number_in_activity' added to 'form_via_form_main_forms' table successfully.\n";
        } else {
            echo "Column 'show_ui_number_in_activity' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }
    }

    public function down() {

    }
}
