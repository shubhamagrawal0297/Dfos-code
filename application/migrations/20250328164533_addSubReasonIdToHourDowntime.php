<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddSubReasonIdToHourDowntime extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @Nilesh@280325 - ## add new column in tbl_hourly_downtime_reason table
        if (!$this->db->field_exists('sub_reason_id', 'tbl_hourly_downtime_reason')) {
            // Define the new column
            $fields = array(
                'sub_reason_id' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => '11', 
                    'default' => 0,         // Optional: Default value
                    'comment' => 'Sub Reason Id ', // Column comment
                    'after' => 'rejection_id'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('tbl_hourly_downtime_reason', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
