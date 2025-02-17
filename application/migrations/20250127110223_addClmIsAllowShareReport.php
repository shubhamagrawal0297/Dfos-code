<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddClmIsAllowShareReport extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @maulik@27012025 ## is_allow_share_report
        if (!$this->db->field_exists('is_allow_share_report', 'form_via_form_main_forms')) {
            // Define the new column
            $fields = array(
                'is_allow_share_report' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => FALSE,            // Allow NULL
                    'default' => 1,         // Optional: Default value
                    'comment' => '1: Allow, 0: Not Allow', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
