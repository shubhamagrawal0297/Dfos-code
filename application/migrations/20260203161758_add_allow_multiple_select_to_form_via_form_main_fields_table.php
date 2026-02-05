<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@03022026#ApiMultipleSelect
class Migration_Add_allow_multiple_select_to_form_via_form_main_fields_table extends CI_Migration {

    public function up() {
        // if (!$this->db->field_exists('allow_multiple_select', 'form_via_form_main_fields')) {
        //     // Define the new column
        //     $fields = array(
        //         'allow_multiple_select' => array(
        //             'type' => 'TINYINT',       // Column type
        //             'constraint' => 3,       // Column length
        //             'null' => FALSE,            // Allow NULL
        //             'default' => 0,         // Optional: Default value
        //             'comment' => 'Allow multiple select for API Ans Type', // Column comment
        //             'after' => 'drilldown_exclude_same_option', // Column comment
        //         ),
        //     );
        //     // Add the column to the table
        //     $this->dbforge->add_column('form_via_form_main_fields', $fields);

        //     echo "Column 'allow_multiple_select' added to 'form_via_form_main_fields' table.\n";
        // }
    }

    public function down() {
        // Add your rollback logic here
    }
}
