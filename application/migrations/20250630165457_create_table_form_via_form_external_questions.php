<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_table_form_via_form_external_questions extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('form_via_form_external_questions')) 
        {
            $table = "CREATE TABLE IF NOT EXISTS `form_via_form_external_questions` (
                `id` int NOT NULL AUTO_INCREMENT,
                `form_id` int NOT NULL,
                `name` varchar(100) DEFAULT NULL,
                `type` varchar(50) DEFAULT NULL,
                `answer` varchar(50) DEFAULT NULL,
                `created_at` datetime DEFAULT NULL,
                `updated_at` datetime DEFAULT NULL,
                `deleted_at` datetime DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `form_id` (`form_id`),
                KEY `form_via_form_external_questions_Created_at` (`created_at`),
                CONSTRAINT `form_via_form_external_questions_ibfk_1` FOREIGN KEY (`form_id`) REFERENCES `form_via_form_main_forms` (`fvf_main_form_id`) ON DELETE CASCADE
                ) ENGINE=InnoDB AUTO_INCREMENT=128 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;";

            $this->db->query($table);
        }
        else
        {
            echo "form_via_form_external_questions table already exist -- Skipping migration\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
