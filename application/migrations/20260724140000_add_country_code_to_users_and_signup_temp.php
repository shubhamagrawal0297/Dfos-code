<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@kiran@24072026#mobileOtpLogin - Persist country code for web/app signup and OTP login users
class Migration_Add_country_code_to_users_and_signup_temp extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('country_code', 'users')) {
            $this->dbforge->add_column('users', array(
                'country_code' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 6,
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'E.164 country dial code e.g. +91 (nullable for existing users)',
                ),
            ));
            echo "Column 'country_code' added to 'users' table.\n";
        } else {
            echo "Column 'country_code' already exists in 'users'.\n";
        }

        if (!$this->db->field_exists('country_code', 'signup_temp')) {
            $this->dbforge->add_column('signup_temp', array(
                'country_code' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 6,
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'E.164 country dial code from signup form/app',
                ),
            ));
            echo "Column 'country_code' added to 'signup_temp' table.\n";
        } else {
            echo "Column 'country_code' already exists in 'signup_temp'.\n";
        }
    }

    public function down() {
        if ($this->db->field_exists('country_code', 'users')) {
            $this->dbforge->drop_column('users', 'country_code');
        }
        if ($this->db->field_exists('country_code', 'signup_temp')) {
            $this->dbforge->drop_column('signup_temp', 'country_code');
        }
    }
}
