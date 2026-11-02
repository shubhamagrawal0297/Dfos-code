<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@11112025 - Hero - Code changes required for New URL related to Bold Report
class Migration_Create_table_dfos_credentials extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('dfos_credentials')) {
            $this->db->query("CREATE TABLE IF NOT EXISTS `dfos_credentials` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `slug` varchar(255) NOT NULL,
                `value` text DEFAULT NULL,
                `cred_type` varchar(100) DEFAULT NULL,
                `created_at` datetime DEFAULT NULL,
                `updated_at` datetime DEFAULT NULL,
                `deleted_at` datetime DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `slug_unique` (`slug`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8");

            // Insert the two slug entries
            $data = array(
                array(
                    'slug' => 'boldreport_secretCode',
                    'value' => 'Rr2lF6lTSpALnjWsDNvd0uGrTcpTy8F',
                    'cred_type' => 'bold_report',
                    'created_at' => CURRENT_DATETIME
                ),
                array(
                    'slug' => 'boldreport_secretCode_site2',
                    'value' => 'k8ya12QAdmBYABTLoufOycqniSo0zQ7',
                    'cred_type' => 'bold_report',
                    'created_at' => CURRENT_DATETIME
                ),
                array(
                    'slug' => 'boldreport_baseurl_site1',
                    'value' => 'https://xreport.dfos.co/reporting/api/site/site1',
                    'cred_type' => 'bold_report',
                    'created_at' => CURRENT_DATETIME
                ),
                array(
                    'slug' => 'boldreport_baseurl_site2',
                    'value' => 'https://xreport.dfos.co/reporting/api/site/site2',
                    'cred_type' => 'bold_report',
                    'created_at' => CURRENT_DATETIME
                )
            );
            $this->db->insert_batch('dfos_credentials', $data);

        } else {
            echo "dfos_credentials table already exist -- Skipping migration\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
