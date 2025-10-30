<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@08102025 - 396353 - License expiring message flashing on Module and correction of date format for Project Detail
class Migration_Add_clm_expiring_soon_to_module_details_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('expiring_soon', 'modules')) {
            $fields = array(
                'expiring_soon' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,            // Optional: Default value
                    'comment' => 'This column identifies shows that will expire soon in the module list (where 1 = Expires soon and 0 = Active).', // Column comment
                ),
            );
            $this->dbforge->add_column('modules', $fields);
        }
        if ($this->db->field_exists('expiring_soon', 'module_details')) {
            $this->dbforge->drop_column('module_details', 'expiring_soon');
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
