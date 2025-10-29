<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddSapQrCodeToModelPlanning extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('sap_code_qrcode', 'tbl_mould_planning')) {
            // Define the new column
            $fields = array(
                'sap_code_qrcode' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => '255',    // Column lenght
                    'null' => TRUE,
                    'default' => NULL,        // Optional: Default value
                    'comment' => 'sap code qrcode column', // Column comment
                    'after' => 'sap_code'
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('tbl_mould_planning', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
