<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_parent_form_id_to_form_via_form_main_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('parent_form_id', 'form_via_form_main_forms')) {
            $fields = array(
                'parent_form_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,            // Optional: Default value
                    'comment' => 'For PQCS, Main form ID will be stored here when Checksheet created from PQCS 1 and 2 ', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);

            echo "parent_form_id column added to form_via_form_main_forms table\n";
        }
        else{
            echo "parent_form_id column already exist in form_via_form_main_forms -- Skipping migration\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
