<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddColumnBotApi extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('run_status', 'externalBotApi')) {
            $fields = array(
                'run_status' => array(
                    'type' => 'int',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,            // Optional: Default value
                    'comment' => '0=no, 1=deployed', // Column comment
                ),
            );
            $this->dbforge->add_column('externalBotApi', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
