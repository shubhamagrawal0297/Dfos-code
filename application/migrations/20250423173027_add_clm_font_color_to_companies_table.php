<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@23042025-Improvement - Welcome text color set option for either white or black
class Migration_Add_clm_font_color_to_companies_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('font_color', 'companies')) {
            $fields = array(
                    'font_color' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 50,       // Column length
                        'null' => TRUE,            // Allow NULL
                        'default' => NULL,         // Optional: Default value
                        'comment' => 'This column is used to show top header font color', // Column comment
                    ),
            );
            $this->dbforge->add_column('companies', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
