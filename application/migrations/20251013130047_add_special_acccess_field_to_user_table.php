<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_special_acccess_field_to_user_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('special_access', 'users')) {
            $fields = array(
                'special_access' => array(
                    'type' => 'JSON',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => null,            // Optional: Default value
                    'comment' => 'To Store Special access in JSON', // Column comment
                ),
            );
            $this->dbforge->add_column('users', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
