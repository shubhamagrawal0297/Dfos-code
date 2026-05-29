<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddQuestionFlagCountToMainForm extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_audit_question_flag_count', 'form_via_form_main_forms')) {
            $fields = array(
                'is_audit_question_flag_count' => array(
                    'type' => 'TINYINT',
                    'constraint' => '1',
                    'null' => FALSE,
                    'default' => 0,
                    'comment' => 'Show audit question flag counts in audit screen',
                ),
            );

            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'is_audit_question_flag_count' added to 'form_via_form_main_forms' table successfully.\n";
        } else {
            echo "Column 'is_audit_question_flag_count' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }
    }

    public function down() {
        if ($this->db->field_exists('is_audit_question_flag_count', 'form_via_form_main_forms')) {
            $this->dbforge->drop_column('form_via_form_main_forms', 'is_audit_question_flag_count');
            echo "Column 'is_audit_question_flag_count' dropped from 'form_via_form_main_forms' table successfully.\n";
        }
    }
}
