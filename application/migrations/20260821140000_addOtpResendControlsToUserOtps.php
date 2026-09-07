<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @kiran@21082026#mfaRateLimit
 *
 * Adds the state needed to police OTP resends:
 *   otp_sent_at  - when the current OTP was issued, for the 60 second cooldown.
 *                  Also distinguishes the initial send (NULL) from a resend.
 *   resend_count - how many times this challenge has been resent, for the cap.
 */
class Migration_AddOtpResendControlsToUserOtps extends CI_Migration {

    public function up() {
        $this->load->dbforge();

        if (!$this->db->table_exists('user_otps')) {
            echo "Migration skipped: table 'user_otps' does not exist.";
            return;
        }

        $fields = [];

        if (!$this->db->field_exists('otp_sent_at', 'user_otps')) {
            $fields['otp_sent_at'] = [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
                'comment' => 'When the current OTP was issued; NULL means none sent yet',
            ];
        }

        if (!$this->db->field_exists('resend_count', 'user_otps')) {
            $fields['resend_count'] = [
                'type' => 'INT',
                'null' => false,
                'default' => 0,
                'comment' => 'Number of resends issued against this challenge',
            ];
        }

        if ($fields) {
            $this->dbforge->add_column('user_otps', $fields);
            echo "Added " . implode(', ', array_keys($fields)) . " to 'user_otps'.";
        } else {
            echo "OTP resend control columns already present on 'user_otps'.";
        }
    }

    public function down() {
        $this->load->dbforge();

        if (!$this->db->table_exists('user_otps')) {
            return;
        }

        foreach (['otp_sent_at', 'resend_count'] as $col) {
            if ($this->db->field_exists($col, 'user_otps')) {
                $this->dbforge->drop_column('user_otps', $col);
            }
        }
    }
}
