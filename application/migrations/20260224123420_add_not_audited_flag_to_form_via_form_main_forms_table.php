<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@24022026#NotAuditedButton
class Migration_Add_not_audited_flag_to_form_via_form_main_forms_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('is_not_audited', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'is_not_audited' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 1,       // Column length
                    'null' => false,
                    'default' => false,       // Optional: Default value
                    'comment' => 'is not audited flag', // Column comment
                    //'after' => 'is_na', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
            echo "Column 'is_not_audited' added to 'form_via_form_main_fields' table successfully.\n";
        }
        if (!$this->db->field_exists('fvf_main_field_not_audited_name', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'fvf_main_field_not_audited_name' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => true,
                    'default' => '',       // Optional: Default value
                    'comment' => 'Not Audited Label', // Column comment
                    //'after' => 'is_na', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
            echo "Column 'fvf_main_field_not_audited_name' added to 'form_via_form_main_fields' table successfully.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
