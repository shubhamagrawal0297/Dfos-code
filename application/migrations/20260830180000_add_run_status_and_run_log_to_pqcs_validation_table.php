<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@30082026#PqcsVendorMaterialBot

class Migration_Add_run_status_and_run_log_to_pqcs_validation_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('run_status', 'pqcs_vendor_material_validation')) {
            $this->dbforge->add_column('pqcs_vendor_material_validation', array(
                'run_status' => array(
                    'type' => 'INT',
                    'null' => TRUE,
                    'default' => 0,
                    'comment' => '0 = Not run, 1 = Generate master forms ran once',
                ),
            ));
            echo "Column 'run_status' added to 'pqcs_vendor_material_validation' table.\n";
        } else {
            echo "Column 'run_status' already exists in 'pqcs_vendor_material_validation'.\n";
        }

        if (!$this->db->field_exists('run_log', 'pqcs_vendor_material_validation')) {
            $this->dbforge->add_column('pqcs_vendor_material_validation', array(
                'run_log' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                    'comment' => 'Generate master forms result message',
                ),
            ));
            echo "Column 'run_log' added to 'pqcs_vendor_material_validation' table.\n";
        } else {
            echo "Column 'run_log' already exists in 'pqcs_vendor_material_validation'.\n";
        }
    }

    public function down() {
    }
}
