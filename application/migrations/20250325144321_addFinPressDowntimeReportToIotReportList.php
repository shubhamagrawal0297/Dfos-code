<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddFinPressDowntimeReportToIotReportList extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // Check if the record already exists
        $query = $this->db->get_where('tbl_iot_report_list', ['report_type' => 'fin_press_downtime_report']);

        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'company_id'    => 0,
                'module_id'     => 0,
                'report_name'   => 'Fin Press Downtime & Production Loss Entry Report',
                'report_status' => '1',
                'report_type'   => 'fin_press_downtime_report',
                'report_url'    => 'admin/things-connect/fin-press-downtime/production-loss-report',
                'report_version'=> 0,
                'created_at'    => '2025-03-25 12:32:00',
                'module_type'   => 'things_connect_performance',
                'updated_at'    => '2025-03-25 12:32:00',
                'deleted_at'    => '0000-00-00 00:00:00'
            ];

            $this->db->insert('tbl_iot_report_list', $data);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
