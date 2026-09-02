<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@02092026#UserTaskActivityTransfer
class Migration_AddUserTaskTransferLogTables extends CI_Migration {

    public function up()
    {
        if (!$this->db->table_exists('fvf_user_task_transfers')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE,
                ),
                'company_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE,
                    'default' => 0,
                ),
                'module_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE,
                    'default' => 0,
                ),
                'from_user_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE,
                    'default' => 0,
                ),
                'to_user_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE,
                    'default' => 0,
                ),
                'transfer_type' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 32,
                    'null' => FALSE,
                    'comment' => 'ttm_only / ttm_and_activities',
                ),
                'ttm_count' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE,
                    'default' => 0,
                ),
                'activity_count' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE,
                    'default' => 0,
                ),
                'breakdown_json' => array(
                    'type' => 'LONGTEXT',
                    'null' => TRUE,
                ),
                'transferred_by' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE,
                    'default' => 0,
                ),
                'transferred_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ),
                'status' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => FALSE,
                    'default' => 'success',
                ),
                'error_message' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
            ));
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('module_id');
            $this->dbforge->add_key('company_id');
            $this->dbforge->create_table('fvf_user_task_transfers', TRUE);
        }
    }

    public function down()
    {
        if ($this->db->table_exists('fvf_user_task_transfers')) {
            $this->dbforge->drop_table('fvf_user_task_transfers', TRUE);
        }
    }
}
