<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@24032025#ssoMultiEmail
class Migration_Add_clm_sso_enable_in_users_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('enable_sso', 'users')) {
            $fields = array(
                    'enable_sso' => array(
                        'type' => 'TINYINT',       // Column type
                        'constraint' => 3,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => 0,         // Optional: Default value
                        'comment' => 'Enable SSO login. If enabled, the user will not be able to log in using an ID and password.', // Column comment
                    ),
            );
            $this->dbforge->add_column('users', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
