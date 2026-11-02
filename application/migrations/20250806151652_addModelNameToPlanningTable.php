<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddModelNameToPlanningTable extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('model_name', 'tbl_production_planning')) {
            $fields = array(
                'model_name' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'model name column added to planning table',
                    'after' => 'mould_id'
                )
            );
            $this->dbforge->add_column('tbl_production_planning', $fields);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
