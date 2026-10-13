<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@11082026#AttachmentAtOptionLevel - Migration to store option-level "Is Attachment Required" for Dropdown/Radio/Checkbox so audit screen can show attachment when that option is selected.
class Migration_Add_is_option_attachment_required_to_fvf_options_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_option_attachment_required', 'form_via_form_main_field_options')) {
            $fields = array(
                'is_option_attachment_required' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => TRUE,
                    'default' => 0,
                    'comment' => 'If 1, show and require attachment on audit screen when this option is selected (Dropdown/Radio/Checkbox).',
                    'after' => 'is_option_remark_required'
                )
            );
            $this->dbforge->add_column('form_via_form_main_field_options', $fields);
            echo "Column 'is_option_attachment_required' added to 'form_via_form_main_field_options' table successfully.\n";
        } else {
            echo "Column 'is_option_attachment_required' already exists in 'form_via_form_main_field_options'.\n";
        }
    }

    public function down() {
        if ($this->db->field_exists('is_option_attachment_required', 'form_via_form_main_field_options')) {
            $this->dbforge->drop_column('form_via_form_main_field_options', 'is_option_attachment_required');
            echo "Column 'is_option_attachment_required' dropped from 'form_via_form_main_field_options' table.\n";
        }
    }
}
