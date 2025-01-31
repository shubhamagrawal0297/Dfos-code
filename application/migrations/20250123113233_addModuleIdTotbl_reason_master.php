<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddModuleIdTotbl_reason_master extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // Check if the column does not exist before adding
        if (!$this->db->field_exists('module_id', 'tbl_reason_master')) {
            // Define the column to add
            $fields = array(
                'module_id' => array(
                    'type'       => 'INT',
                    'constraint' => 11,     // Optional: Define the size
                    'null'       => FALSE,  // NOT NULL
                    'default'    => 0,      // Default value
                    'after'      => 'company_id' // Add after the 'reason' column (optional)
                )
            );

            // Add the column to the table
            $this->dbforge->add_column('tbl_reason_master', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
