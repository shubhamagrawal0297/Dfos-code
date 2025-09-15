<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
class Migration_Add_is_option_remark_mandatory_to_form_via_form_main_fields_opt_question_option_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_option_remark_mandatory', 'form_via_form_main_fields_opt_question_options')) {
            $fields = array(
                'is_option_remark_mandatory' => array(
                    'type' => 'boolean',
                    'default' => '0',
                    'comment' => 'To check if the remark for option is mandatory or not',
                    'after' => 'is_option_remark_required'
                )
            );
            $this->dbforge->add_column('form_via_form_main_fields_opt_question_options', $fields);
            echo "Added 'is_option_remark_mandatory' column to 'form_via_form_main_fields_opt_question_options' table.\n";
        }
        else
        {
            echo "'is_option_remark_mandatory' column already exists in 'form_via_form_main_fields_opt_question_options' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
