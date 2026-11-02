<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_external_bot_api_tables extends CI_Migration {

    public function up()
    {
        if (!$this->db->table_exists('externalBotApi')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `externalBotApi` (
                    `id` int NOT NULL AUTO_INCREMENT,
                    `user_id` int NOT NULL,
                    `company_id` int DEFAULT NULL,
                    `name` varchar(150) DEFAULT NULL,
                    `description` text DEFAULT NULL,
                    `query` text DEFAULT NULL,
                    `dag_run_id` varchar(50) DEFAULT NULL,
                    `creator_dag_run_id` varchar(80) DEFAULT NULL,
                    `bot_type` varchar(150) DEFAULT 'On Submission',
                    `run_status` int DEFAULT 0 COMMENT '0=not deployed, 1=deploying, 2=active, 3=paused, 4=paused, 5=failed',
                    `dag_user` int DEFAULT NULL COMMENT 'Dag user action',
                    `created_at` datetime DEFAULT NULL,
                    `updated_at` datetime DEFAULT NULL,
                    `deleted_at` datetime DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_external_bot_api_company` (`company_id`),
                    KEY `idx_external_bot_api_dag_run` (`dag_run_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
            ");
            echo "Table 'externalBotApi' created successfully.\n";
        } else {
            echo "Table 'externalBotApi' already exists. Skipping create.\n";
        }

        if (!$this->db->table_exists('externalBotApiHistory')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `externalBotApiHistory` (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
            ");
            echo "Table 'externalBotApiHistory' created successfully.\n";
        } else {
            echo "Table 'externalBotApiHistory' already exists. Skipping create.\n";
        }

        unset($this->db->data_cache['table_names']);
    }

    public function down()
    {
        if ($this->db->table_exists('externalBotApiHistory')) {
            $this->dbforge->drop_table('externalBotApiHistory', TRUE);
            echo "Table 'externalBotApiHistory' dropped.\n";
        }

        if ($this->db->table_exists('externalBotApi')) {
            $this->dbforge->drop_table('externalBotApi', TRUE);
            echo "Table 'externalBotApi' dropped.\n";
        }
    }
}
