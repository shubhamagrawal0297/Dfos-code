<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddColumnsToDataApiTbl extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('method', 'dataAPi') && !$this->db->field_exists('parameters', 'dataAPi')) {
            // Define the new column
            $fields = array(
                'method' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 50,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => 'GET',         // Optional: Default value
                    'comment' => 'GET,POST,PUT,DELETE,PATCH', // Column comment
                ),
                'parameters' => array(
                    'type' => 'TEXT',       // Column type
                    'constraint' => '',       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'comma seperated parameters', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('dataAPi', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
