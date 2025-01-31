<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_AddDesignationRoleTypeDOJToUsers extends CI_Migration
{

    public function up()
    {
        if (!$this->db->field_exists('user_designation', 'users')) {
            // Add your migration logic here
            $fields = array(
                'user_designation' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => '', // Column comment
                ),
                'role_type' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => '', // Column comment
                ),
                'date_of_joining' => array(
                    'type' => 'DATE',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => '', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('users', $fields);
        }
    }

    public function down()
    {
        // Add your rollback logic here
    }
}
