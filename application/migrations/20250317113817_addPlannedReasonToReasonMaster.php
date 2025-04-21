<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddPlannedReasonToReasonMaster extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // @Nilesh@17032025 - ## add new column in tbl_reason_master table
         if (!$this->db->field_exists('planned_reason', 'tbl_reason_master')) {
            // Define the new column
            $fields = array(
                'planned_reason' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 1,       // Column length
                    'default' => 0,         // Optional: Default value
                    'comment' => '0 as Unplanned reason 1 as planned reason', // Column comment
                    'after' => 'reason_type'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('tbl_reason_master', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
