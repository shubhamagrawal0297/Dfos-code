<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#@kiran@04022025#centraldblogin
class Migration_Add_clm_enable_central_db_in_companies_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('enable_central_db', 'companies')) {
            $fields = array(
                'enable_central_db' => array(
                    'type' => 'TINYINT',
                    'constraint' => 3,
                    'null' => TRUE,
                    'default' => 0,
                    'comment' => '0 : Disable, 1 : Enable means that this companys users are registered in the central database, and they can access the app without setting the config URL.',
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('companies', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
