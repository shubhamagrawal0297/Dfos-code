<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddQrlabelFileTable extends CI_Migration {

    public function up() {
        // Add your migration logic here
         if(!$this->db->table_exists('qr_label_upload')){
            $this->dbforge->add_field([
                'qr_label_id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ],
                'company_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => FALSE,
                    'comment' => 'reference to company id from companies table' // Note: dbforge doesn't support comment natively
                ),
                'modules_url_id' => array(
                    'type' => 'int',
                    'constraint' => 11,
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment' => 'reference to modules_url_id from modules_url table' // Note: dbforge doesn't support comment natively
                ),
                'qr_file_name'  => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment' => 'qr files name' // Note: dbforge doesn't support comment natively
                ),
                'qr_label_file' => array(
                    'type' => 'TEXT',
                    'constraint' => NULL,
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment' => 'qr label files url' // Note: dbforge doesn't support comment natively
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ),
                'updated_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ),
                'deleted_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                    'default' => '0000-00-00 00:00:00', // Default not supported for DATETIME by dbforge
                ),
            ]);

            $this->dbforge->add_key('qr_label_id', TRUE);
            $this->dbforge->create_table('qr_label_upload', TRUE);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
