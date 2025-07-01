<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddTableStaticReason extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('tbl_static_reason')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => FALSE
                ),
                'name' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                ),
                'reason_type' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                ),
                'planned_reason' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0
                )
            ));
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('tbl_static_reason', TRUE);

            // Insert default data
            $data = [
                [
                    'id' => 123456,
                    'name' => 'Planned Downtime',
                    'reason_type' => 'downtime',
                    'planned_reason' => 1,
                ],
                [
                    'id' => 123457,
                    'name' => 'Preventive Maintenance',
                    'reason_type' => 'downtime',
                    'planned_reason' => 1,
                ],
                [
                    'id' => 123458,
                    'name' => 'Tool Preventive Maintenance',
                    'reason_type' => 'downtime',
                    'planned_reason' => 1,
                ],
                [
                    'id' => 123459,
                    'name' => 'Other Downtime No Plan',
                    'reason_type' => 'downtime',
                    'planned_reason' => 1,
                ],
            ];
            $this->db->insert_batch('tbl_static_reason', $data);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
