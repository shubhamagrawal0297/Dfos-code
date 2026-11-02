<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@14052025 -Improvement - Delete bot_user & bot_pass from bot_config table
class Migration_Remove_clm_botuser_pass_bot_configurations_table extends CI_Migration {

    public function up() {
        // Check if the columns exist before trying to drop them
        if ($this->db->field_exists('bot_user', 'bot_configurations')) {
            $this->dbforge->drop_column('bot_configurations', 'bot_user');
        }
        
        if ($this->db->field_exists('bot_pass', 'bot_configurations')) {
            $this->dbforge->drop_column('bot_configurations', 'bot_pass');
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
