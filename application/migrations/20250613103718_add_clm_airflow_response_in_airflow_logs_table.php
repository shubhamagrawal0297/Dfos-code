<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@13062025 - Improvement - Airflow log to be stored at product end
class Migration_Add_clm_airflow_response_in_airflow_logs_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('response_data', 'airflow_logs')) {
            $fields = array(
                'response_data' => array(
                    'type' => 'TEXT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,            // Optional: Default value
                    'comment' => 'This column contains the value return response of airflow api call.', // Column comment
                ),
            );
            $this->dbforge->add_column('airflow_logs', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
