<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_TableManpower_planning extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('tbl_manpower_planning')) 
        {
            // Define the shifts table
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'module_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'shift_date' => [
                    'type' => 'DATE',
                    'null' => TRUE
                ],
                'shift_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'quality_incharg' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ]
            ]);

            // Set primary key
            $this->dbforge->add_key('id', TRUE);

            // Create the table
            $this->dbforge->create_table('tbl_manpower_planning');
        }

        if (!$this->db->table_exists('tbl_manpower_planning_line')) 
        {
            // Define the shifts table
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'manpower_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'line_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'line_incharge' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ]
            ]);

            // Set primary key
            $this->dbforge->add_key('id', TRUE);

            // Create the table
            $this->dbforge->create_table('tbl_manpower_planning_line');
        }

        if (!$this->db->table_exists('tbl_manpower_planning_machine_operator')) 
        {
            // Define the shifts table
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'manpower_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'machine_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'machine_operator' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => FALSE
                ],
                'shift_start' => [
                    'type' => 'TIME',
                    'null' => TRUE,
                ],
                'shift_end' => [
                    'type' => 'TIME',
                    'null' => TRUE,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ]
            ]);

            // Set primary key
            $this->dbforge->add_key('id', TRUE);

            // Create the table
            $this->dbforge->create_table('tbl_manpower_planning_machine_operator');
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
