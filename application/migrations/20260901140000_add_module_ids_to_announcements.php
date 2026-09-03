<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@01092026#Announcements
class Migration_Add_module_ids_to_announcements extends CI_Migration
{
    public function up()
    {
        unset($this->db->data_cache['table_names']);
        if (!$this->db->table_exists('announcements')) {
            echo "Table 'announcements' does not exist.\n";
            return;
        }

        if ($this->db->field_exists('module_ids', 'announcements')) {
            echo "Column 'module_ids' already exists in 'announcements'.\n";
            return;
        }

        $this->dbforge->add_column('announcements', [
            'module_ids' => [
                'type' => 'TEXT',
                'null' => TRUE,
                'comment' => 'Comma separated module ids. NULL/empty = home/login announcement',
                'after' => 'target_user_ids',
            ],
        ]);
        echo "Column 'module_ids' added to 'announcements'.\n";
    }

    public function down()
    {
        if ($this->db->table_exists('announcements') && $this->db->field_exists('module_ids', 'announcements')) {
            $this->dbforge->drop_column('announcements', 'module_ids');
        }
    }
}
