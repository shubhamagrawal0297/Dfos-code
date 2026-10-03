<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_comment_to_external_bot_api_history extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('externalBotApiHistory')) {
            echo "externalBotApiHistory table does not exist -- Skipping migration\n";
            return;
        }
        if ($this->db->field_exists('comment', 'externalBotApiHistory')) {
            echo "Column 'comment' already exists on externalBotApiHistory.\n";
            return;
        }

        $this->dbforge->add_column('externalBotApiHistory', array(
            'comment' => array(
                'type' => 'TEXT',
                'null' => TRUE,
                'after' => 'action',
            ),
        ));
        echo "Column 'comment' added to externalBotApiHistory.\n";
    }

    public function down() {
        if ($this->db->table_exists('externalBotApiHistory') && $this->db->field_exists('comment', 'externalBotApiHistory')) {
            $this->dbforge->drop_column('externalBotApiHistory', 'comment');
        }
    }
}
