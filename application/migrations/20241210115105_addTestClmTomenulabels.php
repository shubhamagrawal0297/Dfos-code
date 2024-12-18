<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddTestClmTomenulabels extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('textclm', 'menu_labels')) {
            // Define the new column
            $fields = array(
                'textclm' => array(
                    'type' => 'varchar',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'This is a comment for the new column', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('menu_labels', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
