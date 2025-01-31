<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddWidthModulesUrl extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @maulik@16012025 ## module dashboard width add
        if (!$this->db->field_exists('width', 'modules_url')) {
            // Define the new column
            $fields = array(
                'width' => array(
                    'type' => 'SMALLINT',       // Column type
                    'constraint' => 5,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => null,         // Optional: Default value
                    'comment' => 'This field contain width of module dashboards', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('modules_url', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
