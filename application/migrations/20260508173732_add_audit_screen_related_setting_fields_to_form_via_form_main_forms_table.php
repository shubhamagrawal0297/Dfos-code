<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@08052026#AuditScreenSettings
class Migration_Add_audit_screen_related_setting_fields_to_form_via_form_main_forms_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('show_preview_button', 'form_via_form_main_forms')) {
            $fields = array(
                'show_preview_button' => array(
                    'type'    => 'TINYINT',
                    'constraint' => '1',
                    'default' => '1',
                    'comment' => 'Show preview button in audit screen',
                    // 'after'   => 'id' // Optional: position the column
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'show_preview_button' added to 'form_via_form_main_forms' table successfully.\n";
        }else{
           echo "Column 'show_preview_button' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }

        if (!$this->db->field_exists('show_save_as_draft_button', 'form_via_form_main_forms')) {
            $fields = array(
                'show_save_as_draft_button' => array(
                    'type'    => 'TINYINT',
                    'constraint' => '1',
                    'default' => '1',
                    'comment' => 'Show save as draft button in audit screen',
                    // 'after'   => 'id' // Optional: position the column
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'show_save_as_draft_button' added to 'form_via_form_main_forms' table successfully.\n";
        }else{
           echo "Column 'show_save_as_draft_button' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }

        if (!$this->db->field_exists('show_clear_button', 'form_via_form_main_forms')) {
            $fields = array(
                'show_clear_button' => array(
                    'type'    => 'TINYINT',
                    'constraint' => '1',
                    'default' => '1',
                    'comment' => 'Show clear button in audit screen',
                    // 'after'   => 'id' // Optional: position the column
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'show_clear_button' added to 'form_via_form_main_forms' table successfully.\n";
        }else{
           echo "Column 'show_clear_button' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }

        if (!$this->db->field_exists('show_cancel_button', 'form_via_form_main_forms')) {
            $fields = array(
                'show_cancel_button' => array(
                    'type'    => 'TINYINT',
                    'constraint' => '1',
                    'default' => '1',
                    'comment' => 'Show cancel button in audit screen',
                    // 'after'   => 'id' // Optional: position the column
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'show_cancel_button' added to 'form_via_form_main_forms' table successfully.\n";
        }else{
           echo "Column 'show_cancel_button' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }

        if (!$this->db->field_exists('submit_button_label', 'form_via_form_main_forms')) {
            $fields = array(
                'submit_button_label' => array(
                    'type'    => 'VARCHAR',
                    'constraint' => '100',
                    'default' => 'Submit',
                    'comment' => 'Manage submit button label in audit screen',
                    // 'after'   => 'id' // Optional: position the column
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'submit_button_label' added to 'form_via_form_main_forms' table successfully.\n";
        }else{
           echo "Column 'submit_button_label' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }

        if (!$this->db->field_exists('save_as_draft_button_label', 'form_via_form_main_forms')) {
            $fields = array(
                'save_as_draft_button_label' => array(
                    'type'    => 'VARCHAR',
                    'constraint' => '100',
                    'default' => 'Save as draft',
                    'comment' => 'Manage save as draft button label in audit screen',
                    // 'after'   => 'id' // Optional: position the column
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'save_as_draft_button_label' added to 'form_via_form_main_forms' table successfully.\n";
        }else{
           echo "Column 'save_as_draft_button_label' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }

    }

    public function down() {
        // Add your rollback logic here
    }
}
