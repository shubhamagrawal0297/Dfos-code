<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddLicenseKeyToModule extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('license_key', 'modules')) {
            $fields = array(
                'license_key' => array(
                    'type' => 'varchar',
                    'constraint' => 255,
                    'null' => FALSE,
                    'default' => '',
                    'comment' => 'License key for the module',
                ),
            );
            $this->dbforge->add_column('modules', $fields);
            echo "Column 'license_key' added to 'modules' table successfully.\n";
        } else {
            echo "Column 'license_key' already exists in 'modules' table.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
      
    }
}
