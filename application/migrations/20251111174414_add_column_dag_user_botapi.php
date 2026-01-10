<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_column_dag_user_botapi extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('dag_user', 'externalBotApi')) {
            $fields = array(
                'dag_user' => array(
                    'type' => 'int',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,            // Optional: Default value
                    'comment' => 'Dag user action', // Column comment
                ),
            );
            $this->dbforge->add_column('externalBotApi', $fields);
        }

        $this->db->query("ALTER TABLE `externalBotApi` MODIFY `run_status` INT COMMENT '0=no, 1=deployed, 2=active, 3=paused';");
    }

    public function down() {
        // Add your rollback logic here
    }
}
