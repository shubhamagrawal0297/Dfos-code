<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_final_preview_flag_to_form_via_form_main_forms_table extends CI_Migration {

    //@mitesh@05052026#PreviewMandatoryFlag
    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('is_preview_mandatory', 'form_via_form_main_forms')) {
            $this->db->query(
                "ALTER TABLE form_via_form_main_forms
                ADD COLUMN is_preview_mandatory TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Require preview before submitting the final section',
                ALGORITHM=INSTANT;"
            );
            
            echo "Column 'is_preview_mandatory' added to form_via_form_main_forms table successfully\n";
        }
        else
        {
            echo "Column 'is_preview_mandatory' is already exist in form_via_form_main_forms table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
