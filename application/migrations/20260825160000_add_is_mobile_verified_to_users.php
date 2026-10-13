<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@kiran@25082026#mobileOtpLogin - Persist mobile OTP verification on users row
class Migration_Add_is_mobile_verified_to_users extends CI_Migration
{
    public function up()
    {
        if (!$this->db->field_exists('is_mobile_verified', 'users')) {
            $this->dbforge->add_column('users', [
                'is_mobile_verified' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'unsigned'   => true,
                    'null'       => false,
                    'default'    => 0,
                    'after'      => 'mobile_number',
                    'comment'    => '1 = mobile number verified via OTP (login/MFA/password reset)',
                ],
            ]);
            echo "Column 'is_mobile_verified' added to 'users' table.\n";
        } else {
            echo "Column 'is_mobile_verified' already exists in 'users'.\n";
        }
    }

    public function down()
    {
        if ($this->db->field_exists('is_mobile_verified', 'users')) {
            $this->dbforge->drop_column('users', 'is_mobile_verified');
        }
    }
}
