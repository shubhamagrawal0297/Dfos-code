<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Align_external_bot_api_builder_columns extends CI_Migration {

    public function up()
    {
        if (!$this->db->table_exists('externalBotApi')) {
            echo "externalBotApi table does not exist -- Skipping migration\n";
            return;
        }

        if (!$this->db->field_exists('creator_dag_run_id', 'externalBotApi')) {
            $this->dbforge->add_column('externalBotApi', array(
                'creator_dag_run_id' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 80,
                    'null' => TRUE,
                    'after' => 'dag_run_id',
                ),
            ));
            echo "Column 'creator_dag_run_id' added to externalBotApi.\n";
        } else {
            echo "Column 'creator_dag_run_id' already exists on externalBotApi.\n";
        }

        if ($this->db->field_exists('run_status', 'externalBotApi')) {
            $this->db->query("ALTER TABLE `externalBotApi` MODIFY `run_status` INT DEFAULT 0 COMMENT '0=not deployed, 1=deploying, 2=active, 3=paused, 4=paused, 5=failed'");
            echo "Column 'run_status' comment updated on externalBotApi.\n";
        }
    }

    public function down()
    {
        if (!$this->db->table_exists('externalBotApi')) {
            return;
        }

        if ($this->db->field_exists('run_status', 'externalBotApi')) {
            $this->db->query("ALTER TABLE `externalBotApi` MODIFY `run_status` INT DEFAULT 0 COMMENT '0=no, 1=deployed, 2=active, 3=paused'");
        }
    }
}
