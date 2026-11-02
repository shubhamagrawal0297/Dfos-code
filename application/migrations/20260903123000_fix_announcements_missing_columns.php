<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@03092026#Announcements - Re-apply columns skipped when CI table cache was stale
class Migration_Fix_announcements_missing_columns extends CI_Migration
{
    public function up()
    {
        unset($this->db->data_cache['table_names']);
        if (!$this->db->table_exists('announcements')) {
            echo "Table 'announcements' does not exist.\n";
            return;
        }

        if (!$this->db->field_exists('module_ids', 'announcements')) {
            $this->dbforge->add_column('announcements', [
                'module_ids' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                    'comment' => 'Comma separated module ids. NULL/empty = home/login announcement',
                    'after' => 'target_user_ids',
                ],
            ]);
            echo "Column 'module_ids' added to 'announcements'.\n";
        } else {
            echo "Column 'module_ids' already exists in 'announcements'.\n";
        }

        if (!$this->db->field_exists('pdf', 'announcements')) {
            $this->dbforge->add_column('announcements', [
                'pdf' => [
                    'type' => 'VARCHAR',
                    'constraint' => 500,
                    'null' => TRUE,
                    'comment' => 'Stored PDF filename under uploads/announcements/',
                    'after' => 'image',
                ],
            ]);
            echo "Column 'pdf' added to 'announcements'.\n";
        } else {
            echo "Column 'pdf' already exists in 'announcements'.\n";
        }
    }

    public function down()
    {
        // Keep columns; they are required by the announcements feature.
    }
}
