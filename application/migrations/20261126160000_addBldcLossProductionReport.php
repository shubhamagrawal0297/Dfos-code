<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddBldcLossProductionReport extends CI_Migration {

    public function up() {
        $database = $this->db->database;
        if ($database !== 'dfos_picl') {
            echo "Migration skipped: This migration is only for 'dfos_picl' database. Current database: {$database}";
            return;
        }

        if (!$this->db->table_exists('tbl_iot_report_list')) {
            echo " Table 'tbl_iot_report_list' does not exist.";
            return;
        }

        $report = $this->db->get_where('tbl_iot_report_list', [
            'report_type' => 'bldc_loss_production_report'
        ])->row();

        if (empty($report)) {
            $this->db->insert('tbl_iot_report_list', [
                'company_id'     => 0,
                'module_id'      => 0,
                'report_name'    => 'BLDC Loss Production Report',
                'report_status'  => '1',
                'report_type'    => 'bldc_loss_production_report',
                'report_url'     => 'admin/bldc/loss/production/report',
                'report_version' => 0,
                'created_at'     => CURRENT_DATETIME,
                'module_type'    => 'things_connect_performance',
                'updated_at'     => CURRENT_DATETIME,
                'deleted_at'     => '0000-00-00 00:00:00'
            ]);
            $report_id = $this->db->insert_id();
            echo " BLDC Loss Production Report inserted into 'tbl_iot_report_list' successfully.";
        } else {
            $report_id = $report->id;
            echo " BLDC Loss Production Report already exists in 'tbl_iot_report_list'.";
        }

        $this->copyLossReportLabels($report_id);
    }

    private function copyLossReportLabels($report_id) {
        if (empty($report_id) || !$this->db->table_exists('tbl_iot_report_label')) {
            return;
        }

        $lossReport = $this->db->get_where('tbl_iot_report_list', [
            'report_type' => 'loss_managment_report'
        ])->row();
        if (empty($lossReport)) {
            return;
        }

        $labels = $this->db->get_where('tbl_iot_report_label', [
            'report_id' => $lossReport->id,
            'deleted_at' => '0000-00-00 00:00:00'
        ])->result();

        foreach ($labels as $label) {
            $exists = $this->db->get_where('tbl_iot_report_label', [
                'report_id' => $report_id,
                'module_id' => $label->module_id,
                'company_id' => $label->company_id,
                'deleted_at' => '0000-00-00 00:00:00'
            ])->row();
            if (!empty($exists)) {
                continue;
            }

            $this->db->insert('tbl_iot_report_label', [
                'company_id'    => $label->company_id,
                'module_id'     => $label->module_id,
                'report_id'     => $report_id,
                'report_name'   => 'BLDC Loss Production Report',
                'report_status' => '1',
                'report_type'   => 'things_connect_performance',
                'user_ids'      => $label->user_ids,
                'created_at'    => CURRENT_DATETIME,
                'updated_at'    => CURRENT_DATETIME,
                'deleted_at'    => '0000-00-00 00:00:00'
            ]);
        }
    }

    public function down() {
    }
}
