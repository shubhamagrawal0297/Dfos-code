<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDynamicRenamingAttachmentLabelToField extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if(!$this->db->field_exists('attachment_label', 'form_via_form_main_fields')) {
            $this->db->query("ALTER TABLE form_via_form_main_fields ADD COLUMN attachment_label VARCHAR(255) DEFAULT NULL");
            echo "Column 'attachment_label' added to 'form_via_form_main_fields' table successfully.\n";
        } else {
            echo "Column 'attachment_label' already exists in 'form_via_form_main_fields' table. Skipping addition.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
