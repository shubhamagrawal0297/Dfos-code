<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @kiran@21082026#mfaChallenge
 *
 * Turns `user_otps` into the server-side record of an MFA login challenge.
 *
 * Previously the identity used to build the post-OTP session travelled to the
 * client inside an AES-CBC blob (`dataValue`) and came back trusted. These
 * columns let the server keep that state itself and hand the client nothing but
 * an opaque, single-use reference.
 *
 * `attempts` and `used_at` already exist on this table but were never written
 * by any code, so they are reused here rather than duplicated.
 */
class Migration_AddMfaChallengeToUserOtps extends CI_Migration {

    public function up() {
        $this->load->dbforge();

        if (!$this->db->table_exists('user_otps')) {
            echo "Migration skipped: table 'user_otps' does not exist.";
            return;
        }

        $fields = [];

        if (!$this->db->field_exists('challenge_token', 'user_otps')) {
            // Opaque handle given to the client in place of the encrypted user row.
            $fields['challenge_token'] = [
                'type' => 'VARCHAR',
                'constraint' => 64,
                'null' => true,
                'default' => null,
                'comment' => 'Opaque single-use handle for this MFA login challenge',
            ];
        }

        if (!$this->db->field_exists('otp_hash', 'user_otps')) {
            // sha256 of the OTP. The legacy plaintext `otp` column is left in
            // place so OTPs issued before this deploy can still be verified.
            $fields['otp_hash'] = [
                'type' => 'CHAR',
                'constraint' => 64,
                'null' => true,
                'default' => null,
                'comment' => 'sha256 of the OTP; replaces plaintext storage in otp',
            ];
        }

        if (!$this->db->field_exists('pending_token', 'user_otps')) {
            // JWT minted at password-check time but not written to
            // users.Authorization until the OTP actually verifies.
            $fields['pending_token'] = [
                'type' => 'TEXT',
                'null' => true,
                'default' => null,
                'comment' => 'JWT held until OTP verification succeeds',
            ];
        }

        if (!$this->db->field_exists('ip_address', 'user_otps')) {
            $fields['ip_address'] = [
                'type' => 'VARCHAR',
                'constraint' => 45,
                'null' => true,
                'default' => null,
            ];
        }

        if (!$this->db->field_exists('user_agent', 'user_otps')) {
            $fields['user_agent'] = [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'default' => null,
            ];
        }

        if ($fields) {
            $this->dbforge->add_column('user_otps', $fields);
            echo "Added " . implode(', ', array_keys($fields)) . " to 'user_otps'. ";
        } else {
            echo "All MFA challenge columns already present on 'user_otps'. ";
        }

        // Lookups are always by challenge_token, and it must be unique.
        $indexes = $this->db->query("SHOW INDEX FROM `user_otps` WHERE Key_name = 'uniq_user_otps_challenge_token'");
        if ($indexes->num_rows() === 0) {
            $this->db->query("ALTER TABLE `user_otps` ADD UNIQUE INDEX `uniq_user_otps_challenge_token` (`challenge_token`)");
            echo "Added unique index on challenge_token.";
        } else {
            echo "Unique index on challenge_token already present.";
        }
    }

    public function down() {
        $this->load->dbforge();

        if (!$this->db->table_exists('user_otps')) {
            return;
        }

        $indexes = $this->db->query("SHOW INDEX FROM `user_otps` WHERE Key_name = 'uniq_user_otps_challenge_token'");
        if ($indexes->num_rows() > 0) {
            $this->db->query("ALTER TABLE `user_otps` DROP INDEX `uniq_user_otps_challenge_token`");
        }

        foreach (['challenge_token', 'otp_hash', 'pending_token', 'ip_address', 'user_agent'] as $col) {
            if ($this->db->field_exists($col, 'user_otps')) {
                $this->dbforge->drop_column('user_otps', $col);
            }
        }
    }
}
