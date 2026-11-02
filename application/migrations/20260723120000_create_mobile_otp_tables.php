<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@23072026#mobileOtpLogin - Tables for "Login with mobile number" OTP feature (Android/iOS/Web)
class Migration_Create_mobile_otp_tables extends CI_Migration {

    public function up() {

        // One row per OTP verification session. Created on /send, reused (reset) on
        // /resend so the client keeps the same otp_session_token, consumed on /verify.
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `mobile_otp_sessions` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `session_token` VARCHAR(64) NOT NULL,
                `user_id` INT UNSIGNED NULL DEFAULT NULL,
                `country_code` VARCHAR(6) NOT NULL,
                `mobile_number` VARCHAR(15) NOT NULL,
                `otp_hash` VARCHAR(255) NOT NULL,
                `purpose` VARCHAR(30) NOT NULL DEFAULT 'login',
                `attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,
                `max_attempts` TINYINT UNSIGNED NOT NULL DEFAULT 5,
                `resend_count` TINYINT UNSIGNED NOT NULL DEFAULT 0,
                `is_verified` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
                `is_locked` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
                `ip_address` VARCHAR(45) NOT NULL,
                `user_agent` VARCHAR(255) NULL DEFAULT NULL,
                `device_type` VARCHAR(20) NULL DEFAULT NULL,
                `expires_at` DATETIME NOT NULL,
                `verified_at` DATETIME NULL DEFAULT NULL,
                `invalidated_at` DATETIME NULL DEFAULT NULL,
                `created_at` DATETIME NOT NULL,
                `updated_at` DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_session_token` (`session_token`),
                KEY `idx_mobile_lookup` (`mobile_number`, `is_verified`, `is_locked`, `expires_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8
        ");

        // Append-only audit / rate-limit log. One row is inserted every time an OTP
        // is actually dispatched (both fresh sends and resends). Kept separate from
        // mobile_otp_sessions so the hourly rate-limit counts are simple, exact and
        // unaffected by session reuse on resend.
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `mobile_otp_requests` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `mobile_number` VARCHAR(15) NOT NULL,
                `country_code` VARCHAR(6) NOT NULL,
                `ip_address` VARCHAR(45) NOT NULL,
                `request_type` VARCHAR(10) NOT NULL DEFAULT 'send',
                `session_token` VARCHAR(64) NULL DEFAULT NULL,
                `created_at` DATETIME NOT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_mobile_created` (`mobile_number`, `created_at`),
                KEY `idx_ip_created` (`ip_address`, `created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8
        ");

        echo "Tables 'mobile_otp_sessions' and 'mobile_otp_requests' created successfully.\n";
    }

    public function down() {
        $this->db->query("DROP TABLE IF EXISTS `mobile_otp_requests`");
        $this->db->query("DROP TABLE IF EXISTS `mobile_otp_sessions`");
    }
}
