<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@31122025 - FR - Option to set dynamic information on audit QR code.
class Migration_Add_clm_audit_qr_display_info_to_fvf_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('show_auditqr_dynamicdata', 'form_via_form_main_forms')) {
            // Define the new column
            $fields = array(
                'show_auditqr_dynamicdata' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => 'This flag determines whether to show dynamic info like week number, month, and year on the audit QR code download.', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'show_auditqr_dynamicdata' added to 'form_via_form_main_forms' table successfully.\n";
        }
        else {
            echo "Column 'show_auditqr_dynamicdata' already exists in 'form_via_form_main_forms' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
