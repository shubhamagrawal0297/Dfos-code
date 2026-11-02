<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_column_theme_in_users_tbl extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('theme_type', 'users')) {
            $fields = array(
                'theme_type' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 1,            // Optional: Default value
                    'comment' => 'Theme value default old theme is 1, 2 = new, 3 = dark', // Column comment
                ),
            );
            $this->dbforge->add_column('users', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
