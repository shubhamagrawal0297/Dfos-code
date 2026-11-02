<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddVoiceRecordToMainFields extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_voice_record', 'form_via_form_main_fields')) {
            $fields = array(
                'is_voice_record' => array(
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => FALSE,
                    'default'    => 0,
                    'comment'    => '0 : Disable : 1 : Enable'
                )
            );
            $this->dbforge->add_column('form_via_form_main_fields', $fields);
            echo "Column 'is_voice_record' added to 'form_via_form_main_fields' table successfully.\n";
        } else {
            echo "Column 'is_voice_record' already exists in 'form_via_form_main_fields'.\n";
        }
    }

    public function down() {
       
    }
}
