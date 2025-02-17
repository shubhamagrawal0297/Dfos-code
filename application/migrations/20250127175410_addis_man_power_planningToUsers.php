<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Addis_man_power_planningToUsers extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('is_man_power_planning', 'users')) {
            // Define the column to add
            $fields = [
                'is_man_power_planning' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,       // Single digit (0 or 1)
                    'null'       => FALSE,   // NOT NULL
                    'default'    => 0,       // Default value is 0
                    'after'      => 'user_designation' // Add after the 'company_id' column (optional)
                ],
            ];

            // Add the column to the table
            $this->dbforge->add_column('users', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
