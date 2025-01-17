<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_AddIsSendToMasterMainForms extends CI_Migration
{

    public function up()
    {
        // Add your migration logic here
        
        if (!$this->db->field_exists('is_sendtomaster', 'form_via_form_main_forms')) {
            $fields = array(
                'is_sendtomaster' => array(
                    'type' => 'INT',
                    'constraint' => 3,
                    'null' => FALSE,
                    'default' => 0,
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
        }
    }

    public function down()
    {
        // Add your rollback logic here
    }
}
