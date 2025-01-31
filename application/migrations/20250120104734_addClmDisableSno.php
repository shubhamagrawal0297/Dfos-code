<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddClmDisableSno extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @maulik@20012025 ## disable sno
        if (!$this->db->field_exists('is_disable_sno', 'form_via_form_main_forms')) {
            // Define the new column
            $fields = array(
                'is_disable_sno' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => FALSE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => '1: Disable, 0: Enable', // Column comment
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
