<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Custom_query_table extends CI_Migration {

    //@mitesh@17022026#CustomQueryTable
    public function up() {
        $this->db->query("CREATE TABLE IF NOT EXISTS custom_query (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            query_string LONGTEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            updated_by VARCHAR(255) DEFAULT NULL
        )");
    }

    public function down() {
        $this->db->query("DROP TABLE IF EXISTS custom_query;");
    }
}
