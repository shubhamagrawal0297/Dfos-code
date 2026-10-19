<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_external_bot_api_history_table extends CI_Migration {

    public function up() {
        if ($this->db->table_exists('externalBotApiHistory')) {
            echo "externalBotApiHistory table already exists -- Skipping migration\n";
            return;
        }

        $table = "CREATE TABLE IF NOT EXISTS `externalBotApiHistory` (
            `id` int NOT NULL AUTO_INCREMENT,
            `bot_id` int NOT NULL,
            `version` int NOT NULL,
            `file_name` varchar(255) NOT NULL,
            `action` varchar(20) NOT NULL COMMENT 'created or updated',
            `comment` text DEFAULT NULL,
            `user_id` int NOT NULL DEFAULT 0,
            `description` text DEFAULT NULL,
            `bot_type` varchar(150) DEFAULT NULL,
            `created_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `bot_version` (`bot_id`, `version`),
            KEY `bot_id` (`bot_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;";

        $this->db->query($table);
        echo "externalBotApiHistory table created successfully.\n";
    }

    public function down() {
        if ($this->db->table_exists('externalBotApiHistory')) {
            $this->dbforge->drop_table('externalBotApiHistory', TRUE);
        }
    }
}
