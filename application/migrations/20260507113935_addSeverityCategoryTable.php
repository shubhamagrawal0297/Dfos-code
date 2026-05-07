<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddSeverityCategoryTable extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if(!$this->db->table_exists('service_ticket_severity_category')) {
            // 1. Table Schema
            $this->dbforge->add_field(array(
                'category_id' => array(
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ),
                'severity_id' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => TRUE,
                ),
                'category_name' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => FALSE,
                ),
                'created_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'updated_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'deleted_at' => array(
                    'type'    => 'DATETIME',
                    'default' => '0000-00-00 00:00:00'
                ),
            ));

            $this->dbforge->add_key('category_id', TRUE);
            // Adding an index for the foreign key column
            $this->dbforge->add_key('severity_id'); 
            $this->dbforge->create_table('service_ticket_severity_category');

            $insert_data = [];

            $categories = [
                4 => [ // Critical
                    "Application not functioning", "Unable to submit data", "Login failure", 
                    "Machine offline", "Workflow not functioning as expected", 
                    "Unable to select machine/area", "Others"
                ],
                3 => [ // High
                    "New user creation", "User mapping issues", "Schedule updates", 
                    "Model/SKU updates", "Rename/label changes", "Others"
                ],
                2 => [ // Medium
                    "Shift time modification", "Data mismatch between reports and dashboard", 
                    "Machine running but data not updating", "Dashboard alignment issues", 
                    "Missing graphs/columns in reports", "Others"
                ],
                1 => [ // Low
                    "New feature requests", "Filters not working in dashboards/reports", 
                    "Drill-down functionality not working", "Dashboard data not refreshing", 
                    "High loading time", "Email notifications not being sent", 
                    "Request to add more machines/areas in current process", 
                    "Hardware not working", "Others"
                ]
            ];

            foreach ($categories as $severity_id => $names) {
                foreach ($names as $name) {
                    $insert_data[] = [
                        'severity_id'   => $severity_id,
                        'category_name' => $name,
                        'created_at'    => CURRENT_DATETIME,
                        'updated_at'    => CURRENT_DATETIME
                    ];
                }
            }

            // 3. Batch Insert
            if (!empty($insert_data)) {
                $this->db->insert_batch('service_ticket_severity_category', $insert_data);
            }
            echo "Table 'service_ticket_severity_category' created and seeded successfully.\n";
        }else{
            echo "Table 'service_ticket_severity_category' already exists. No changes made.\n";
        }   
    }

    public function down() {
        // Add your rollback logic here
    }
}
