<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddTableModuleApprovalQuestions extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @maulik@07022025 ## module_approval
        if (!$this->db->table_exists('module_approval_questions')) 
        {
            // Define the new table
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'name' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ),
            ));

            // Set the primary key
            $this->dbforge->add_key('id', TRUE);

            // Create the table
            $this->dbforge->create_table('module_approval_questions', TRUE);
        }
        // Insert default data
        $data = [
            [
                'name' => 'User are able to login DFOS App',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'User are able to scan the QR Pasted on Racks',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Data is reflecting on the dashboard',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Data is reflecting on the reports',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Dashboard is access able to Users',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Report is access able to Users',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->insert_batch('module_approval_questions', $data);
    }

    public function down() {
        // Add your rollback logic here
    }
}