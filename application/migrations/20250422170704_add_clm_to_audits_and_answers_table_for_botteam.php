<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_clm_to_audits_and_answers_table_for_botteam extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('bot_engine', 'form_via_form_main_audits')) {
            $fields = array(
                    'bot_engine' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 250,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => 'This column stores metadata and details about bot.', // Column comment
                    ),
            );
            $this->dbforge->add_column('form_via_form_main_audits', $fields);
        }
        if (!$this->db->field_exists('bot_engine', 'form_via_form_main_audit_answers')) {
            $fields = array(
                    'bot_engine' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 250,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => 'This column stores metadata and details about bot.', // Column comment
                    ),
            );
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
