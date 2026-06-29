<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDonwtimeReasonTable extends CI_Migration {

    public function up() {
        $this->load->dbforge();

        // Validate database name
        $database = $this->db->database;
        if ($database !== 'dfos_picl') {
            echo "Migration skipped: This migration is only for 'dfos_picl' database. Current database: {$database}";
            return;
        }

        if (! $this->db->table_exists('downtime_losses_reason')) {
            $fields = [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'downtime_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => false,
                ],
                'loss_category' => [
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null' => false,
                ],
                'loss_reason' => [
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null' => false,
                ],
                'department' => [
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null' => true,
                ],
                'remark' => [
                    'type' => 'text',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => false,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ];

            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', true);
            $this->dbforge->create_table('downtime_losses_reason', true);
            echo "Downtime Losses Reason table created successfully.";
        }else {
            echo "Downtime Losses Reason table already exists.";
        }
    }

    public function down() {
        $this->load->dbforge();

        // Validate database name
        $database = $this->db->database;
        if ($database !== 'dfos_picl') {
            echo "Rollback skipped: This migration is only for 'dfos_picl' database. Current database: {$database}";
            return;
        }

        if ($this->db->table_exists('downtime_losses_reason')) {
            $this->dbforge->drop_table('downtime_losses_reason', true);
        }
    }
}
