<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@27112025#showExpireOnModuleclick - Migration to add 'show_expiry_alert_on_click' column to 'modules' table
class Migration_Add_clm_show_expiry_message_to_modules_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('show_expiry_alert_on_click', 'modules')) {
            // Define the new column
            $fields = array(
                'show_expiry_alert_on_click' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => 'This flag determines whether to show an expiration message when the module is clicked. Set to 1 to enable this feature.', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('modules', $fields);
            echo "Column 'show_expiry_alert_on_click' added to 'modules' table successfully.\n";
        }
        else {
            echo "Column 'show_expiry_alert_on_click' already exists in 'modules' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
