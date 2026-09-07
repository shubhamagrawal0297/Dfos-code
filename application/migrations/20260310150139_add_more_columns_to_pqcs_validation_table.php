<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_more_columns_to_pqcs_validation_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('part_name', 'pqcs_vendor_material_validation')) {
            $fields = array(
                'part_name' => array(
                    'type' => 'TEXT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => '', // Column comment
                    'after' => 'scp_vendor', // Column comment
                )
            );
            $this->dbforge->add_column('pqcs_vendor_material_validation', $fields);
            echo "Column 'part_name' added to 'pqcs_vendor_material_validation' table.\n";
        }else{
            echo "Column 'part_name' already exists in 'pqcs_vendor_material_validation'.\n";
        }

        if (!$this->db->field_exists('is_workflow_created', 'pqcs_vendor_material_validation')) {
            $fields = array(
                'is_workflow_created' => array(
                    'type' => 'TINYINT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => 0,         // Optional: Default value
                    'comment' => '0 = Not Created, 1 = Created', // Column comment
                    'after' => 'part_name', // Column comment
                )
            );
            $this->dbforge->add_column('pqcs_vendor_material_validation', $fields);
            echo "Column 'is_workflow_created' added to 'pqcs_vendor_material_validation' table.\n";
        }else{
            echo "Column 'is_workflow_created' already exists in 'pqcs_vendor_material_validation'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
