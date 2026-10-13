<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_more_columns_to_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_internally_created', 'form_via_form_main_forms')) {
            $fields = array(
                'is_internally_created' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => '0 = Not Created, 1 = Created', // Column comment
                )
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'is_internally_created' added to 'form_via_form_main_forms' table.\n";
        }else{
            echo "Column 'form_via_form_main_forms' already exists in 'form_via_form_main_forms'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
