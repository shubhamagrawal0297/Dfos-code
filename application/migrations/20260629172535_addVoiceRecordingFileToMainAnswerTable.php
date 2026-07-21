<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddVoiceRecordingFileToMainAnswerTable extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('voice_recording_file', 'form_via_form_main_audit_answers')) {
            $fields = array(
                'voice_recording_file' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                    'default'    => NULL
                )
            );
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
            echo "Column 'voice_recording_file' added to 'form_via_form_main_audit_answers' table successfully.\n";
        } else {
            echo "Column 'voice_recording_file' already exists in 'form_via_form_main_audit_answers'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
