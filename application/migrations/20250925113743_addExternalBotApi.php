<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddExternalBotApi extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('externalBotApi')) 
        {
            $table = "CREATE TABLE IF NOT EXISTS `externalBotApi` (
                `id` int NOT NULL AUTO_INCREMENT,
                `user_id` int NOT NULL,
                `name` varchar(150) DEFAULT NULL,
                `description` text DEFAULT NULL,
                `query` text DEFAULT NULL,
                `dag_run_id` varchar(50) DEFAULT NULL,
                `created_at` datetime DEFAULT NULL,
                `updated_at` datetime DEFAULT NULL,
                `deleted_at` datetime DEFAULT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;";

            $this->db->query($table);
        }
        else
        {
            echo "externalBotApi table already exist -- Skipping migration\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
