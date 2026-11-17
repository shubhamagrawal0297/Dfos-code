<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@11072026#PQCS_Vendor_Material_Management

class PqcsVendorMaterialValidationModel extends CI_Model {

    protected $table = 'pqcs_vendor_material_validation';

    public function getById($id) {
        return $this->db
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->get($this->table)
            ->row();
    }

    public function normalizeRow($scp_vendor, $plant, $material, $part_name) {
        return array(
            'scp_vendor' => trim((string) $scp_vendor),
            'plant' => trim((string) $plant),
            'material' => trim((string) $material),
            'part_name' => trim((string) $part_name),
        );
    }

    /**
     * One live row per vendor and material. deleted_at is a timestamp, so a live row is deleted_at IS NULL.
     */
    public function duplicateExists($row, $excludeId = null) {
        $this->db
            ->where('scp_vendor', $row['scp_vendor'])
            ->where('material', $row['material'])
            ->where('deleted_at IS NULL', null, false);

        if ($excludeId) {
            $this->db->where('id !=', (int) $excludeId);
        }

        return $this->db->count_all_results($this->table) > 0;
    }

    public function insertRow($row) {
        $data = array_merge($row, array(
            'status' => 1,
            'is_workflow_created' => 0,
            'created_at' => CURRENT_DATETIME,
            'updated_at' => CURRENT_DATETIME,
        ));
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function updateRow($id, $row) {
        $data = array_merge($row, array(
            'updated_at' => CURRENT_DATETIME,
        ));
        $this->db->where('id', (int) $id)->update($this->table, $data);
        return $this->db->affected_rows();
    }

    public function updateStatus($id, $status) {
        return $this->db
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->update($this->table, array(
                'status' => (int) $status,
                'updated_at' => CURRENT_DATETIME,
            ));
    }

    public function updateRunLog($id, $remark) {
        return $this->db
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->update($this->table, array(
                'run_log' => (string) $remark,
                'updated_at' => CURRENT_DATETIME,
            ));
    }

    private function applyListFilters($search = '') {
        $this->db->from($this->table);
        $this->db->where('deleted_at IS NULL', null, false);

        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('scp_vendor', $search);
            $this->db->or_like('plant', $search);
            $this->db->or_like('material', $search);
            $this->db->or_like('part_name', $search);
            $this->db->or_like('id', $search);
            $this->db->group_end();
        }
    }

    public function countAll() {
        $this->applyListFilters();
        return $this->db->count_all_results();
    }

    public function countFiltered($search = '') {
        $this->applyListFilters($search);
        return $this->db->count_all_results();
    }

    public function getDatatableRows($post) {
        $search = isset($post['search']['value']) ? trim($post['search']['value']) : '';
        $start = isset($post['start']) ? (int) $post['start'] : 0;
        $length = isset($post['length']) ? (int) $post['length'] : 10;

        $columns = 'id, scp_vendor, plant, material, part_name, status, is_workflow_created, created_at, updated_at';
        if ($this->db->field_exists('run_log', $this->table)) {
            $columns .= ', run_log';
        }
        $this->db->select($columns);
        $this->applyListFilters($search);
        $this->db->order_by('id', 'DESC');
        if ($length > 0) {
            $this->db->limit($length, $start);
        }
        return $this->db->get()->result_array();
    }

    /**
     * Active live rows, newest first. Used only to pick bulk workflow creation targets.
     *
     * @return array<int,array<string,mixed>>
     */
    public function getActiveRowsOrderedDesc() {
        return $this->db
            ->select('id, scp_vendor, material')
            ->from($this->table)
            ->where('status', 1)
            ->where('deleted_at IS NULL', null, false)
            ->order_by('id', 'DESC')
            ->get()
            ->result_array();
    }

    public function getExportRowsChunk($offset, $limit) {
        return $this->db
            ->select('scp_vendor, plant, material, part_name, status, created_at, updated_at')
            ->from($this->table)
            ->where('deleted_at IS NULL', null, false)
            ->order_by('id', 'DESC')
            ->limit((int) $limit, (int) $offset)
            ->get()
            ->result_array();
    }

    public function countExportableRows() {
        $this->db->from($this->table);
        $this->db->where('deleted_at IS NULL', null, false);
        return (int) $this->db->count_all_results();
    }

    public function getExportRows() {
        return $this->db
            ->select('scp_vendor, plant, material, part_name, status, created_at, updated_at')
            ->from($this->table)
            ->where('deleted_at IS NULL', null, false)
            ->order_by('id', 'DESC')
            ->get()
            ->result_array();
    }
}
