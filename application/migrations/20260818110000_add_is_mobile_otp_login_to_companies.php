<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@kiran@18082026#mobileOtpLogin - Company-level enable/disable for mobile OTP login (default off)
class Migration_Add_is_mobile_otp_login_to_companies extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_mobile_otp_login', 'companies')) {
            $this->dbforge->add_column('companies', array(
                'is_mobile_otp_login' => array(
                    'type' => 'INT',
                    'constraint' => 1,
                    'null' => TRUE,
                    'default' => 1, //Default Enabled
                    'comment' => '1 = mobile OTP login enabled for company users; 0 = disabled (default)',
                ),
            ));
            echo "Column 'is_mobile_otp_login' added to 'companies' table.\n";
        } else {
            echo "Column 'is_mobile_otp_login' already exists in 'companies'.\n";
        }
    }

    public function down() {
        if ($this->db->field_exists('is_mobile_otp_login', 'companies')) {
            $this->dbforge->drop_column('companies', 'is_mobile_otp_login');
        }
    }
}
