<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@02032026#sectionwiseNA - We need to give NA option for sections also just like it is given on question level - Api
class Migration_Add_clm_is_section_na_to_fvf_sections_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_section_na', 'form_via_form_main_sections')) {
            $fields = array(
                'is_section_na' => array(
                    'type' => 'TINYINT',       // Column type
                    'constraint' => 3,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => 'This flag contain section level na flag (Default : 0 : OFF , 1 : Allow)', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_sections', $fields);
            echo "Column 'is_section_na' added to 'form_via_form_main_sections' table.\n";
        }else{
            echo "Column 'is_section_na' already exists in 'form_via_form_main_sections'.\n";
        }
        if (!$this->db->field_exists('section_na_label', 'form_via_form_main_sections')) {
            $fields = array(
                'section_na_label' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'This flag contain section level na label', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_sections', $fields);
            echo "Column 'section_na_label' added to 'form_via_form_main_sections' table.\n";
        }else{
            echo "Column 'section_na_label' already exists in 'form_via_form_main_sections'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
