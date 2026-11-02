<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@03062026#sectionwisescoredetail - Feature: Display section-wise total score in audit detail screen
class Migration_Add_clm_is_sectionwise_score_detail_fvf_forms_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_sectionwise_score_detail', 'form_via_form_main_forms')) {
            $fields = array(
                'is_sectionwise_score_detail' => array(
                    'type' => 'TINYINT',
                    'null' => TRUE,
                    'default' => 0,
                    'comment' => 'This flag is used to show section-wise obtained score in audit detail screen (1: enabled, 0: disabled).',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'is_sectionwise_score_detail' added to 'form_via_form_main_forms' table successfully.\n";
        } else {
            echo "Column 'is_sectionwise_score_detail' already exists in 'form_via_form_main_forms' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
