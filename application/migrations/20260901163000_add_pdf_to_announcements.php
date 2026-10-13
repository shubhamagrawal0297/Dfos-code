<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@01092026#Announcements
class Migration_Add_pdf_to_announcements extends CI_Migration
{
    public function up()
    {
        unset($this->db->data_cache['table_names']);
        if (!$this->db->table_exists('announcements')) {
            echo "Table 'announcements' does not exist.\n";
            return;
        }

        if ($this->db->field_exists('pdf', 'announcements')) {
            echo "Column 'pdf' already exists in 'announcements'.\n";
            return;
        }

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
    }

    public function down()
    {
        if ($this->db->table_exists('announcements') && $this->db->field_exists('pdf', 'announcements')) {
            $this->dbforge->drop_column('announcements', 'pdf');
        }
    }
}
