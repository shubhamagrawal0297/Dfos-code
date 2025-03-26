<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddProductionLossReasonToDowntimereason extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @Nilesh@17032025 - ## add new column in tbl_hourly_downtime_reason table
        if (!$this->db->field_exists('production_loss_reason', 'tbl_hourly_downtime_reason')) {
            // Define the new column
            $fields = array(
                'production_loss_reason' => array(
                    'type' => 'TEXT',       // Column type
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'Production loss for fin press ', // Column comment
                    'after' => 'remark'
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
