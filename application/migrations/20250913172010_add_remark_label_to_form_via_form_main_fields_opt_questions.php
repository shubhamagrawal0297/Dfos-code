<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@13092025#IsOptionRemarkMandatory
class Migration_Add_remark_label_to_form_via_form_main_fields_opt_questions extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('remark_label', 'form_via_form_main_fields_opt_questions')) {
            $fields = array(
                'remark_label' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                    'default' => null,
                    'comment' => 'Dynamic Remark Label for Drodown, checkbox and radio type question',
                )
            );
            $this->dbforge->add_column('form_via_form_main_fields_opt_questions', $fields);
            echo "Added 'remark_label' column to 'form_via_form_main_fields_opt_questions' table.\n";
        }
        else
        {
            echo "'remark_label' column already exists in 'form_via_form_main_fields_opt_questions' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
