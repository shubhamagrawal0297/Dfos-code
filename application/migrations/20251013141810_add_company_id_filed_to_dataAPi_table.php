<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_company_id_filed_to_dataAPi_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('company_id', 'dataAPi')) {
            $fields = array(
                'company_id' => array(
                    'type' => 'int',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => null,            // Optional: Default value
                    'comment' => '', // Column comment
                ),
            );
            $this->dbforge->add_column('dataAPi', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
