<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@10022026#impSecurityResetpassword
class Migration_Add_clm_reset_token_to_users_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('reset_token', 'users')) {
            $fields = array(
                'reset_token' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 64,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'This field Contain reset password token', // Column comment
                ),
            );
            $this->dbforge->add_column('users', $fields);
            echo "Column 'reset_token' added to 'users' table.\n";
        }else{
            echo "Column 'reset_token' already exists in 'users'.\n";
        }

        if (!$this->db->field_exists('reset_token_expiry', 'users')) {
            $fields = array(
                'reset_token_expiry' => array(
                    'type' => 'DATETIME',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'This field Contain reset password request timestamp', // Column comment
                ),
            );
            $this->dbforge->add_column('users', $fields);
            echo "Column 'reset_token_expiry' added to 'users' table.\n";
        }else{
            echo "Column 'reset_token_expiry' already exists in 'users'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
