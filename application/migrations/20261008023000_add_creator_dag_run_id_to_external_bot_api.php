<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_creator_dag_run_id_to_external_bot_api extends CI_Migration {

    public function up()
    {
        if (!$this->db->table_exists('externalBotApi')) {
            echo "externalBotApi table does not exist -- Skipping migration\n";
            return;
        }
        if ($this->db->field_exists('creator_dag_run_id', 'externalBotApi')) {
            echo "Column 'creator_dag_run_id' already exists on externalBotApi.\n";
            return;
        }

        $this->dbforge->add_column('externalBotApi', array(
            'creator_dag_run_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 80,
                'null' => TRUE,
                'after' => 'dag_run_id',
            ),
        ));
        echo "Column 'creator_dag_run_id' added to externalBotApi.\n";
    }

    public function down()
    {
        if ($this->db->table_exists('externalBotApi') && $this->db->field_exists('creator_dag_run_id', 'externalBotApi')) {
            $this->dbforge->drop_column('externalBotApi', 'creator_dag_run_id');
        }
    }
}
