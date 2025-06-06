<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddModelColToReasonMaster extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('model_id', 'tbl_hourly_downtime_reason')) {
            // Define the new column
            $fields = array(
                'model_id' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => '10',    // Column lenght
                    'default' => '0',         // Optional: Default value
                    'comment' => 'downtime planning model id', // Column comment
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
