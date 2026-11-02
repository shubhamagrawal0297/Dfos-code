<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@05082025 - Add bot_engine column in form_via_form_schedules table
class Migration_Add_clm_bot_engine_in_schedules_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('bot_engine', 'form_via_form_schedules')) {
            $fields = array(
                'bot_engine' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,            // Optional: Default value
                    'comment' => 'This column is used to indentify group of schedules based on engine number (Microservice team)', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_schedules', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
