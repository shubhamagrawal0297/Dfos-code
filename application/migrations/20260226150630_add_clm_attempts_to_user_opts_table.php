<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@26022026#newvapt2026 - OTP send & verify (VAPT Hardened)
class Migration_Add_clm_attempts_to_user_opts_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('attempts', 'user_otps')) {
            $fields = array(
                'attempts' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => 'This field Contain number of attempts for OTP verification (Default : 0 : No attempts)', // Column comment
                ),
            );
            $this->dbforge->add_column('user_otps', $fields);
            echo "Column 'attempts' added to 'user_otps' table.\n";
        }else{
            echo "Column 'attempts' already exists in 'user_otps'.\n";
        }
        if (!$this->db->field_exists('used_at', 'user_otps')) {
            $fields = array(
                'used_at' => array(
                    'type' => 'DATETIME',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'This field Contain date and time of OTP verification (Default : NULL : No used)', // Column comment
                ),
            );
            $this->dbforge->add_column('user_otps', $fields);
            echo "Column 'used_at' added to 'user_otps' table.\n";
        }else{
            echo "Column 'used_at' already exists in 'user_otps'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
