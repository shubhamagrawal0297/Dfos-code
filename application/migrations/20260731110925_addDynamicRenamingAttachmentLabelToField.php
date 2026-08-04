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
            // Preferred for large tables when INSTANT is supported.
            // Do not combine with LOCK=NONE because some engines reject that combination.
            "ALTER TABLE form_via_form_main_fields
             ADD COLUMN attachment_label VARCHAR(255) DEFAULT NULL,
             ALGORITHM=INSTANT",
            // Fallback for versions that support online INPLACE alter.
            "ALTER TABLE form_via_form_main_fields
             ADD COLUMN attachment_label VARCHAR(255) DEFAULT NULL,
             ALGORITHM=INPLACE, LOCK=NONE",
            // Final fallback for older engines.
            "ALTER TABLE form_via_form_main_fields
             ADD COLUMN attachment_label VARCHAR(255) DEFAULT NULL"
        ];

        $lastError = array();
        $previousDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;

        foreach ($queries as $query) {
            $ok = $this->db->query($query);
            if ($ok || $this->db->field_exists('attachment_label', 'form_via_form_main_fields')) {
                $this->db->db_debug = $previousDbDebug;
                echo "Column 'attachment_label' added to 'form_via_form_main_fields' table successfully.\n";
                return;
            }

            $dbError = $this->db->error();
            $lastError = $dbError;
            if (isset($dbError['code']) && (int)$dbError['code'] === 1060) {
                $this->db->db_debug = $previousDbDebug;
                echo "Column 'attachment_label' already added by another process. Skipping.\n";
                return;
            }
        }

        $this->db->db_debug = $previousDbDebug;
        $dbError = !empty($lastError) ? $lastError : $this->db->error();
        $errMsg = isset($dbError['message']) ? $dbError['message'] : 'Unknown DB error';
        show_error("Failed to add column 'attachment_label' in 'form_via_form_main_fields'. DB error: " . $errMsg, 500);
    }

    public function down() {
        // Add your rollback logic here
    }
}
