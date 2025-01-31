<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddActive_multiplerTotbl_production_planning extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // Check if the column does not exist before adding
        if (!$this->db->field_exists('active_multipler', 'tbl_production_planning')) {
            // Define the column to add
            $fields = array(
                'active_multipler' => array(
                    'type'       => 'INT',
                    'constraint' => 11,     // Optional: Define the size
                    'null'       => FALSE,  // NOT NULL
                    'default'    => 0,      // Default value
                    'after'      => 'total_plan_production' // Add after the 'reason' column (optional)
                )
            );

            // Add the column to the table
            $this->dbforge->add_column('tbl_production_planning', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
