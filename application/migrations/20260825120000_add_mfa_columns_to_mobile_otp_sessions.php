<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @kiran@25082026#mobileMfaOtp - MFA second-factor sessions live in mobile_otp_sessions
 * with purpose='mfa'. Adds purpose (if missing on older installs) and pending_token
 * so the JWT minted at password-check stays inert until SMS OTP verifies.
 */
class Migration_Add_mfa_columns_to_mobile_otp_sessions extends CI_Migration {

    public function up()
    {
        if (!$this->db->table_exists('mobile_otp_sessions')) {
            echo "Migration skipped: table 'mobile_otp_sessions' does not exist.\n";
            return;
        }

        $fields = array();

        if (!$this->db->field_exists('purpose', 'mobile_otp_sessions')) {
            $fields['purpose'] = array(
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => false,
                'default'    => 'login',
                'after'      => 'otp_hash',
                'comment'    => 'login = primary mobile login; mfa = second factor after password',
            );
        }

        if (!$this->db->field_exists('pending_token', 'mobile_otp_sessions')) {
            $fields['pending_token'] = array(
                'type'       => 'TEXT',
                'null'       => true,
                'default'    => null,
                'after'      => 'purpose',
                'comment'    => 'Deferred JWT for MFA sessions; activated only after OTP verify',
            );
        }

        if (!empty($fields)) {
            $this->dbforge->add_column('mobile_otp_sessions', $fields);
            echo 'Added ' . implode(', ', array_keys($fields)) . " to 'mobile_otp_sessions'.\n";
        } else {
            echo "MFA columns already present on 'mobile_otp_sessions'.\n";
        }

        $index = $this->db->query("SHOW INDEX FROM `mobile_otp_sessions` WHERE Key_name = 'idx_mfa_user_purpose'");
        if (!$index || $index->num_rows() === 0) {
            $this->db->query("ALTER TABLE `mobile_otp_sessions` ADD INDEX `idx_mfa_user_purpose` (`user_id`, `purpose`, `is_verified`)");
            echo "Added index idx_mfa_user_purpose.\n";
        }
    }

    public function down()
    {
        if (!$this->db->table_exists('mobile_otp_sessions')) {
            return;
        }

        $index = $this->db->query("SHOW INDEX FROM `mobile_otp_sessions` WHERE Key_name = 'idx_mfa_user_purpose'");
        if ($index && $index->num_rows() > 0) {
            $this->db->query("ALTER TABLE `mobile_otp_sessions` DROP INDEX `idx_mfa_user_purpose`");
        }

        if ($this->db->field_exists('pending_token', 'mobile_otp_sessions')) {
            $this->dbforge->drop_column('mobile_otp_sessions', 'pending_token');
        }

        // purpose is part of the original mobile OTP schema — do not drop on rollback.
    }
}
