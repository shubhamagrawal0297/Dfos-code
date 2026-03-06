<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_not_audited_flag_to_form_via_form_main_audit_answers_table extends CI_Migration {

    //@mitesh@24022026#NotAuditedButton
    public function up() {
        if (!$this->db->field_exists('is_not_audited', 'form_via_form_main_audit_answers')) {
            // Define the new column
            $fields = array(
                'is_not_audited' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 100,       // Column length
                    'null' => true,
                    'default' => '',       // Optional: Default value
                    'comment' => 'is not audited flag value', // Column comment
                    //'after' => 'is_na', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
            echo "Column 'is_not_audited' added to 'form_via_form_main_audit_answers' table successfully.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
