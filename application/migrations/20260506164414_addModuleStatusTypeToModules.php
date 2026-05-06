<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddModuleStatusTypeToModules extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // Check if the column exists before trying to add it
        if (!$this->db->field_exists('module_status_type', 'modules')) {
            $fields = array(
                'module_status_type' => array(
                    'type'    => 'VARCHAR',
                    'constraint' => '50',
                    'default' => 'Draft',
                    'null'    => FALSE,
                    'comment' => 'Indicates the status type of the module (e.g., Live, UAT, Draft)',
                    // 'after'   => 'id' // Optional: position the column
                ),
            );
            $this->dbforge->add_column('modules', $fields);
            echo "Column 'module_status_type' added to 'modules' table successfully.";
        }else{
            echo "Column 'module_status_type' already exists in 'modules' table. Skipping addition.";
        }
    }

    public function down() {
        // Add your rollback logic here
        if ($this->db->field_exists('module_status_type', 'modules')) {
            // $this->dbforge->drop_column('modules', 'module_status_type');
        }
    }
}
