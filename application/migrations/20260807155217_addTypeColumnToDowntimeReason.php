<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddTypeColumnToDowntimeReason extends CI_Migration {

    public function up() {
        $this->load->dbforge();

        $database = $this->db->database;
        if ($database !== 'dfos_picl') {
            echo "Migration skipped: This migration is only for 'dfos_picl' database. Current database: {$database}";
            return;
        }

        if ($this->db->table_exists('downtime_losses_reason')) {
            if (!$this->db->field_exists('loss_type', 'downtime_losses_reason')) {
                // loss_type: 0 = Assembly, 1 = Winding
                $fields = [
                    'loss_type' => [
                        'type' => 'TINYINT',
                        'constraint' => 1,
                        'unsigned' => true,
                        'null' => false,
                        'default' => 0,
                        'comment' => '0 = Assembly, 1 = Winding',
                    ],
                ];

                $this->dbforge->add_column('downtime_losses_reason', $fields);
                echo "Column 'loss_type' added to 'downtime_losses_reason' successfully. Default 0 (Assembly), 1 (Winding).";
            } else {
                echo "Column 'loss_type' already exists in 'downtime_losses_reason'.";
            }
        } else {
            echo "Migration skipped: Table 'downtime_losses_reason' does not exist.";
        }

        // Insert Winding Line Traceability Report into tbl_iot_report_list
        if ($this->db->table_exists('tbl_iot_report_list')) {
            $query = $this->db->get_where('tbl_iot_report_list', [
                'report_type' => 'winding_line_traceability'
            ]);

            if ($query->num_rows() == 0) {
                $data = [
                    'company_id'    => 0,
                    'module_id'     => 0,
                    'report_name'   => 'Winding Line Traceability Report',
                    'report_status' => '1',
                    'report_type'   => 'winding_line_traceability',
                    'report_url'    => 'admin/winding/line/tracebility/report',
                    'report_version'=> 0,
                    'created_at'    => CURRENT_DATETIME,
                    'module_type'   => 'things_connect_performance',
                    'updated_at'    => CURRENT_DATETIME,
                    'deleted_at'    => '0000-00-00 00:00:00'
                ];

                $this->db->insert('tbl_iot_report_list', $data);
                echo " Winding Line Traceability Report inserted into 'tbl_iot_report_list' successfully.";
            } else {
                echo " Winding Line Traceability Report already exists in 'tbl_iot_report_list'.";
            }
        } else {
            echo " Table 'tbl_iot_report_list' does not exist.";
        }
    }

    public function down() {
       
    }
}
