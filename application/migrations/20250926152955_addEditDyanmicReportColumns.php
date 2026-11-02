<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddEditDyanmicReportColumns extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $query = $this->db->get_where('report_columns', ['report_name' => 'rejection_report', 'report_column_type' => 'shots']);
        if ($query->num_rows() > 0) {
            // Update if exists
            $data = [
                'report_column_name' => 'Model/SKU',
                'report_column_type' => 'model',
            ];
            $this->db->where([
                'report_name' => 'rejection_report',
                'report_column_type' => 'shots'
            ]);
            $this->db->update('report_columns', $data);
        }

        // update downtime report columns 
        $query = $this->db->get_where('report_columns', ['report_name' => 'downtime_report', 'report_column_type' => 'stop_time']);
        if ($query->num_rows() > 0) {
            // Update if exists
            $data = [
                'report_column_name' => 'Model/SKU',
                'report_column_type' => 'model',
            ];
            $this->db->where([
                'report_name' => 'downtime_report',
                'report_column_type' => 'stop_time'
            ]);
            $this->db->update('report_columns', $data);
        }

        $query = $this->db->get_where('report_columns', ['report_name' => 'downtime_report', 'report_column_type' => 'mark_as_no_plan']);
        if ($query->num_rows() > 0) {
            // Update if exists
            $data = [
                'report_column_name' => 'UnPlanned Downtime (mins.)',
                'report_column_type' => 'unplanned_downtime_mins',
            ];
            $this->db->where([
                'report_name' => 'downtime_report',
                'report_column_type' => 'mark_as_no_plan'
            ]);
            $this->db->update('report_columns', $data);
        }

        // end
    }

    public function down() {
        // Add your rollback logic here
    }
}
