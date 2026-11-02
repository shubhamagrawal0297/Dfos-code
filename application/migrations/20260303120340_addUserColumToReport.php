<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddUserColumToReport extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('tbl_iot_report_label')) {
            echo "Table 'tbl_iot_report_label' does not exist.\n";
        } else {
            if (!$this->db->field_exists('user_ids', 'tbl_iot_report_label')) {
                // Define the new column
                $fields = array(
                    'user_ids' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 255,       // Column length
                        'null' => TRUE,
                        'default' => NULL,       // Optional: Default value
                        'comment' => 'user ids store comma seprated for user base access report', // Column comment
                        'after' => 'report_type', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('tbl_iot_report_label', $fields);
                echo "Column 'user_ids' added to 'tbl_iot_report_label' table successfully.\n";
            }
            else {
                echo "Column 'user_ids' already exists in 'tbl_iot_report_label'.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
