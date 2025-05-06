<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddIsSendToMasterToAlaram extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('is_sendtomaster', 'alarms')) {
            // Define the new column
            $fields = array(
                'is_sendtomaster' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => '1', 
                    'default' => '0',         // Optional: Default value
                    'comment' => 'send alaram flow to master check 0 as not send 1 as send', // Column comment
                    'after' => 'alarm_type'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('alarms', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
