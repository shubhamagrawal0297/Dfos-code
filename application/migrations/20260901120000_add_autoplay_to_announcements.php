<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@01092026#Announcements
class Migration_Add_autoplay_to_announcements extends CI_Migration
{
    public function up()
    {
        unset($this->db->data_cache['table_names']);
        if (!$this->db->table_exists('announcements')) {
            echo "Table 'announcements' does not exist.\n";
            return;
        }

        if (!$this->db->field_exists('autoplay', 'announcements')) {
            $this->dbforge->add_column('announcements', [
                'autoplay' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => FALSE,
                    'default' => 0,
                    'comment' => '1 = autoplay video in popup',
                    'after' => 'video_type',
                ],
            ]);
            echo "Column 'autoplay' added to 'announcements'.\n";
        } else {
            echo "Column 'autoplay' already exists in 'announcements'.\n";
        }

        $this->db->query("ALTER TABLE `announcements` ALTER `is_active` SET DEFAULT 0");
        echo "Default for 'is_active' set to 0.\n";
    }

    public function down()
    {
        if ($this->db->table_exists('announcements') && $this->db->field_exists('autoplay', 'announcements')) {
            $this->dbforge->drop_column('announcements', 'autoplay');
        }
    }
}
