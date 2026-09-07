<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @kiran@21082026#mfaChallengeHotfix
 *
 * Fixes "Unknown column 'attempts' in 'field list'" on MFA login.
 *
 * `user_otps` is not created by any migration in this repo - it was added
 * out of band. `attempts` and `used_at` happened to exist on the dev database
 * and were assumed to be schema, so migrations 20260821120000 and
 * 20260821140000 never created them. On any environment where they are absent,
 * createMfaChallenge() fails and MFA login is broken.
 *
 * This migration:
 *   1. creates `user_otps` in full when the table is missing entirely - the
 *      earlier migrations early-return in that case, which would leave a fresh
 *      environment with no table and a runtime failure instead of a clear one;
 *   2. adds `attempts` and `used_at` when the table exists without them;
 *   3. adds the (user_id, otp_sent_at) index used by the per-user OTP send
 *      budgets - until now the table had only PRIMARY and the unique index on
 *      challenge_token.
 *
 * Every step is guarded, so this is a no-op on environments already correct.
 */
class Migration_AddOtpAttemptColumnsToUserOtps extends CI_Migration {

    public function up() {
        $this->load->dbforge();

        if (!$this->db->table_exists('user_otps')) {
            // Full definition, so a fresh environment ends up identical to one
            // that ran every migration in order.
            $this->db->query("
                CREATE TABLE `user_otps` (
                    `id` int NOT NULL AUTO_INCREMENT,
                    `user_id` int NOT NULL,
                    `otp` varchar(6) NOT NULL,
                    `expires_at` datetime NOT NULL,
                    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
                    `used` tinyint(1) DEFAULT '0',
                    `attempts` int DEFAULT '0' COMMENT 'This field Contain number of attempts for OTP verification (Default : 0 : No attempts)',
                    `used_at` datetime DEFAULT NULL COMMENT 'This field Contain date and time of OTP verification (Default : NULL : No used)',
                    `challenge_token` varchar(64) DEFAULT NULL COMMENT 'Opaque single-use handle for this MFA login challenge',
                    `otp_hash` char(64) DEFAULT NULL COMMENT 'sha256 of the OTP; replaces plaintext storage in otp',
                    `pending_token` text COMMENT 'JWT held until OTP verification succeeds',
                    `ip_address` varchar(45) DEFAULT NULL,
                    `user_agent` varchar(255) DEFAULT NULL,
                    `otp_sent_at` datetime DEFAULT NULL COMMENT 'When the current OTP was issued; NULL means none sent yet',
                    `resend_count` int NOT NULL DEFAULT '0' COMMENT 'Number of resends issued against this challenge',
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_user_otps_challenge_token` (`challenge_token`),
                    KEY `idx_user_otps_user_sent` (`user_id`, `otp_sent_at`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
            echo "Created table 'user_otps' with the full MFA challenge schema. ";
            return;
        }

        $fields = [];

        if (!$this->db->field_exists('attempts', 'user_otps')) {
            $fields['attempts'] = [
                'type' => 'INT',
                'null' => true,
                'default' => 0,
                'comment' => 'This field Contain number of attempts for OTP verification (Default : 0 : No attempts)',
            ];
        }

        if (!$this->db->field_exists('used_at', 'user_otps')) {
            $fields['used_at'] = [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
                'comment' => 'This field Contain date and time of OTP verification (Default : NULL : No used)',
            ];
        }

        if ($fields) {
            $this->dbforge->add_column('user_otps', $fields);
            echo "Added " . implode(', ', array_keys($fields)) . " to 'user_otps'. ";
        } else {
            echo "Columns 'attempts' and 'used_at' already present on 'user_otps'. ";
        }

        // Per-user OTP send budgets filter on user_id + otp_sent_at; without this
        // index every OTP send would scan a table that grows one row per login.
        $index = $this->db->query("SHOW INDEX FROM `user_otps` WHERE Key_name = 'idx_user_otps_user_sent'");
        if ($index->num_rows() === 0) {
            $this->db->query("ALTER TABLE `user_otps` ADD INDEX `idx_user_otps_user_sent` (`user_id`, `otp_sent_at`)");
            echo "Added index idx_user_otps_user_sent.";
        } else {
            echo "Index idx_user_otps_user_sent already present.";
        }
    }

    public function down() {
        $this->load->dbforge();

        if (!$this->db->table_exists('user_otps')) {
            return;
        }

        $index = $this->db->query("SHOW INDEX FROM `user_otps` WHERE Key_name = 'idx_user_otps_user_sent'");
        if ($index->num_rows() > 0) {
            $this->db->query("ALTER TABLE `user_otps` DROP INDEX `idx_user_otps_user_sent`");
        }

        foreach (['attempts', 'used_at'] as $col) {
            if ($this->db->field_exists($col, 'user_otps')) {
                $this->dbforge->drop_column('user_otps', $col);
            }
        }
    }
}
