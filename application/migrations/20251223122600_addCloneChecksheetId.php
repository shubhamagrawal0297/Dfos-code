<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddCloneChecksheetId extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('clone_alarm_id', 'alarms')) {
            // Define the new column
            $fields = array(
                'clone_alarm_id' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => '', // Column comment
                    'after' => 'closure_form_id', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('alarms', $fields);
            echo "Column 'clone_alarm_id' added to 'alarms' table successfully.\n";
        }
        else {
            echo "Column 'clone_alarm_id' already exists in 'alarms'.\n";
        }

         // Add your migration logic here
        if (!$this->db->field_exists('clone_remark', 'alarms')) {
            // Define the new column
            $fields = array(
                'clone_remark' => array(
                    'type' => 'TEXT',       // Column type
                    'null' => TRUE,
                    'default' => NULL,       // Optional: Default value
                    'comment' => '', // Column comment
                    'after' => 'clone_alarm_id', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('alarms', $fields);
            echo "Column 'clone_remark' added to 'alarms' table successfully.\n";
        }
        else {
            echo "Column 'clone_remark' already exists in 'alarms'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
