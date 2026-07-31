<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDynamicRenamingAttachmentLabelToField extends CI_Migration {

    public function up() {
        if ($this->db->field_exists('attachment_label', 'form_via_form_main_fields')) {
            echo "Column 'attachment_label' already exists in 'form_via_form_main_fields' table. Skipping addition.\n";
            return;
        }

        // Keep lock wait small so migration fails fast instead of hanging on busy servers.
        // If the DB user cannot set session vars, continue with defaults.
        @$this->db->query("SET SESSION lock_wait_timeout = 5");
        @$this->db->query("SET SESSION innodb_lock_wait_timeout = 5");

        $queries = [
            // Preferred for large tables on MySQL 8+ (metadata-only add column at end).
            "ALTER TABLE form_via_form_main_fields
             ADD COLUMN attachment_label VARCHAR(255) DEFAULT NULL,
             ALGORITHM=INSTANT, LOCK=NONE",
            // Fallback for versions that do not support INSTANT.
            "ALTER TABLE form_via_form_main_fields
             ADD COLUMN attachment_label VARCHAR(255) DEFAULT NULL,
             ALGORITHM=INPLACE, LOCK=NONE",
            // Final fallback for older engines.
            "ALTER TABLE form_via_form_main_fields
             ADD COLUMN attachment_label VARCHAR(255) DEFAULT NULL"
        ];

        foreach ($queries as $query) {
            $ok = $this->db->query($query);
            if ($ok) {
                echo "Column 'attachment_label' added to 'form_via_form_main_fields' table successfully.\n";
                return;
            }

            $dbError = $this->db->error();
            if (isset($dbError['code']) && (int)$dbError['code'] === 1060) {
                echo "Column 'attachment_label' already added by another process. Skipping.\n";
                return;
            }
        }

        $dbError = $this->db->error();
        $errMsg = isset($dbError['message']) ? $dbError['message'] : 'Unknown DB error';
        show_error("Failed to add column 'attachment_label' in 'form_via_form_main_fields'. DB error: " . $errMsg, 500);
    }

    public function down() {
        // Add your rollback logic here
    }
}
