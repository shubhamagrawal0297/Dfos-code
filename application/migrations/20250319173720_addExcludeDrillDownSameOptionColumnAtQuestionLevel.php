<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddExcludeDrillDownSameOptionColumnAtQuestionLevel extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('drilldown_exclude_same_option', 'form_via_form_main_fields')) {
            // Define the new column
            $fields = array(
                'drilldown_exclude_same_option' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => FALSE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => 'Want to exclude same drilldown option from next repeat section', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
