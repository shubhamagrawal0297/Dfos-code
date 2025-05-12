<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddProdcessStatusToAlarm extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('alarm_process_status', 'alarms')) {
            // Define the new column
            $fields = array(
                'alarm_process_status' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => '1',    // Column lenght
                    'default' => '0',         // Optional: Default value
                    'comment' => '0 as draft, 1 as Accepted, 2 as Rejected, 3 as Cloned from Library', // Column comment
                    'after' => 'is_sendtomaster'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('alarms', $fields);

            $this->db->query("UPDATE `alarms` SET `alarm_process_status` = 1");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
