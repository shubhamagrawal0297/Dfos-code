<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@15042025#universal_tag_id
class Migration_Add_clm_universal_tag_id_fvf_sections_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('universal_tag_id', 'form_via_form_main_sections')) {
            $fields = array(
                    'universal_tag_id' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 100,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => 'This field contains a unique tag identifier for tag-based reports.', // Column comment
                    ),
            );
            $this->dbforge->add_column('form_via_form_main_sections', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
