<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_InsertDataToreport_columns extends CI_Migration {

    public function up() {

        // downtime report column insert
        $query = $this->db->get_where('report_columns', ['report_name' => 'downtime_add_popup']);
        if ($query->num_rows() == 0) {
            // Insert the record if it does not exist
            $data = [
                'report_column_name' => 'Downtime Min',
                'report_column_type' => 'downtime_min',
                'report_name' => 'downtime_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Downtime Reason',
                'report_column_type' => 'downtime_reason',
                'report_name' => 'downtime_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Station Master',
                'report_column_type' => 'station_master',
                'report_name' => 'downtime_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Remark',
                'report_column_type' => 'remark',
                'report_name' => 'downtime_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Action',
                'report_column_type' => 'action',
                'report_name' => 'downtime_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);
        }

        // rejection report columns insert 
        $query = $this->db->get_where('report_columns', ['report_name' => 'rejection_add_popup']);
        if ($query->num_rows() == 0) {
            // Insert the record if it does not exist
            $data = [
                'report_column_name' => 'SKU',
                'report_column_type' => 'sku',
                'report_name' => 'rejection_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Rejection Quantity',
                'report_column_type' => 'rejection_quantity',
                'report_name' => 'rejection_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Rejection Weight(In Gram)',
                'report_column_type' => 'rejection_weight',
                'report_name' => 'rejection_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Rejection Reason',
                'report_column_type' => 'rejection_reason',
                'report_name' => 'rejection_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Station Master',
                'report_column_type' => 'station_master',
                'report_name' => 'rejection_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Remark',
                'report_column_type' => 'remark',
                'report_name' => 'rejection_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);

            $data = [
                'report_column_name' => 'Action',
                'report_column_type' => 'action',
                'report_name' => 'rejection_add_popup',
                'created_at' => '2025-01-17 17:55:00'
            ];
            $this->db->insert('report_columns', $data);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
