<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class AmberDataApiModel extends CI_Model
{
    private $companyIds = [];
    private $moduleIds  = [];
    private $companyKey = '';
    private $historyDefaultLimit = 1000;
    private $historyMaxLimit     = 5000;
    private $historyMaxDays      = 0;

    public function __construct()
    {
        parent::__construct();
        $this->config->load('amber_data_api', true);

        $this->historyDefaultLimit = (int) ($this->config->item('amber_history_default_limit', 'amber_data_api') ?: 1000);
        $this->historyMaxLimit     = (int) ($this->config->item('amber_history_max_limit', 'amber_data_api') ?: 5000);

        $maxDays = $this->config->item('amber_history_max_days', 'amber_data_api');
        if ($maxDays === null || $maxDays === '' || (int) $maxDays === 0) {
            $this->historyMaxDays = 0;
        } else {
            $this->historyMaxDays = (int) $maxDays;
        }
    }

    public function setCompanyScope($companyKey)
    {
        $companies = $this->config->item('amber_companies', 'amber_data_api') ?: [];
        $companyKey = trim((string) $companyKey);

        if ($companyKey === '' || !isset($companies[$companyKey])) {
            return false;
        }

        $scope = $companies[$companyKey];
        $this->companyKey = $companyKey;
        $this->companyIds = [(int) $scope['company_id']];
        $this->moduleIds  = array_map('intval', $scope['module_ids'] ?? []);

        return true;
    }

    public function getMasterHierarchy()
    {
        if (empty($this->companyIds) || empty($this->moduleIds)) {
            return [];
        }

        $companies = $this->getCompanies();
        if (empty($companies)) {
            return [];
        }

        $modules  = $this->getModules();
        $machines = $this->getMachines();
        $tags     = $this->getTagsGroupedByResource($this->extractMachineIds($machines));

        $modulesByCompany = [];
        foreach ($modules as $module) {
            $modulesByCompany[$module->company_id][] = $module;
        }

        $machinesByModule = [];
        foreach ($machines as $machine) {
            $machinesByModule[$machine->module_id][] = $machine;
        }

        $hierarchy = [];
        foreach ($companies as $company) {
            $companyNode = [
                'company_id'   => (int) $company->company_id,
                'company_name' => $company->company_name,
                'modules'      => [],
            ];

            foreach ($modulesByCompany[$company->company_id] ?? [] as $module) {
                $moduleNode = [
                    'module_id'   => (int) $module->module_id,
                    'module_name' => $module->module_name,
                    'machines'    => [],
                ];

                foreach ($machinesByModule[$module->module_id] ?? [] as $machine) {
                    $machineId = (int) $machine->machine_id;
                    $moduleNode['machines'][] = [
                        'machine_id'   => $machineId,
                        'machine_name' => $machine->machine_name,
                        'tags'         => $tags[$machineId] ?? [],
                    ];
                }

                $companyNode['modules'][] = $moduleNode;
            }

            $hierarchy[] = $companyNode;
        }

        return $hierarchy;
    }

    public function getLatestMachineData($machineId)
    {
        $machineId = (int) $machineId;
        if (!$this->isMachineAllowed($machineId)) {
            return ['error' => 'Invalid or unauthorized machine_id.'];
        }

        $tableName = $this->resolvePlcTableName($machineId);
        if ($tableName === null) {
            return ['error' => 'PLC data table not found for this machine.'];
        }

        $row = $this->db
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get($tableName)
            ->row();

        if (empty($row)) {
            return ['error' => 'No PLC data found for this machine.'];
        }

        $tags = $this->getTagsForMachine($machineId);

        return [
            'machine_id'   => $machineId,
            'machine_name' => $this->getMachineName($machineId),
            'table_name'   => $tableName,
            'record_id'    => (int) $row->id,
            'created_at'   => $row->created_at ?? null,
            'tags'         => $this->mapPlcRowToTags($row, $tags),
        ];
    }

    public function getHistoryMachineData($machineId, $fromDate, $toDate, $page = 1, $limit = null)
    {
        $machineId = (int) $machineId;
        if (!$this->isMachineAllowed($machineId)) {
            return ['error' => 'Invalid or unauthorized machine_id.'];
        }

        $fromDate = $this->normalizeDate($fromDate);
        $toDate   = $this->normalizeDate($toDate);

        if ($fromDate === false || $toDate === false) {
            return ['error' => 'Invalid date format. Use YYYY-MM-DD.'];
        }

        if ($fromDate > $toDate) {
            return ['error' => 'fromdate cannot be greater than todate.'];
        }

        $dayDiff = (strtotime($toDate) - strtotime($fromDate)) / 86400;
        if ($this->historyMaxDays > 0 && $dayDiff > $this->historyMaxDays) {
            return ['error' => 'Date range cannot exceed ' . $this->historyMaxDays . ' days.'];
        }

        $tableName = $this->resolvePlcTableName($machineId);
        if ($tableName === null) {
            return ['error' => 'PLC data table not found for this machine.'];
        }

        $page  = max(1, (int) $page);
        $limit = (int) ($limit ?: $this->historyDefaultLimit);
        if ($limit < 1) {
            $limit = $this->historyDefaultLimit;
        }
        if ($limit > $this->historyMaxLimit) {
            $limit = $this->historyMaxLimit;
        }

        $offset = ($page - 1) * $limit;

        $this->db->where("DATE(created_at) >=", $fromDate);
        $this->db->where("DATE(created_at) <=", $toDate);
        $totalRecords = (int) $this->db->count_all_results($tableName);

        $this->db->where("DATE(created_at) >=", $fromDate);
        $this->db->where("DATE(created_at) <=", $toDate);
        $rows = $this->db
            ->order_by('id', 'DESC')
            ->limit($limit, $offset)
            ->get($tableName)
            ->result();

        $tags = $this->getTagsForMachine($machineId);
        $records = [];

        foreach ($rows as $row) {
            $records[] = [
                'record_id'  => (int) $row->id,
                'created_at' => $row->created_at ?? null,
                'tags'       => $this->mapPlcRowToTags($row, $tags),
            ];
        }

        $totalPages = $totalRecords > 0 ? (int) ceil($totalRecords / $limit) : 0;

        return [
            'machine_id'     => $machineId,
            'machine_name'   => $this->getMachineName($machineId),
            'table_name'     => $tableName,
            'fromdate'       => $fromDate,
            'todate'         => $toDate,
            'total_records'  => $totalRecords,
            'page'           => $page,
            'limit'          => $limit,
            'total_pages'    => $totalPages,
            'records'        => $records,
        ];
    }

    public function isMachineAllowed($machineId)
    {
        $machineId = (int) $machineId;
        if ($machineId <= 0 || empty($this->moduleIds)) {
            return false;
        }

        if ($this->hasIotMachineStatusTable()) {
            $this->db->select('machine_id');
            $this->db->from('iot_machine_status');
            $this->db->where('machine_id', $machineId);
            $this->db->where_in('module_id', $this->moduleIds);
            $this->db->limit(1);

            return $this->db->get()->num_rows() > 0;
        }

        return $this->isMachineMappedToAllowedModule($machineId);
    }

    private function isMachineMappedToAllowedModule($machineId)
    {
        $this->db->select('mm.location_id');
        $this->db->from('machine_maps mm');
        $this->db->join('modules m', 'm.module_id = mm.module_id');
        $this->db->where('mm.location_id', (int) $machineId);
        $this->db->where_in('m.module_id', $this->moduleIds);
        $this->db->where('mm.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('m.deleted_at', '0000-00-00 00:00:00');
        $this->db->limit(1);

        return $this->db->get()->num_rows() > 0;
    }

    private function hasIotMachineStatusTable()
    {
        return $this->db->table_exists('iot_machine_status');
    }

    private function getCompanies()
    {
        if (empty($this->companyIds)) {
            return [];
        }

        $this->db->select('company_id, company_name');
        $this->db->from('companies');
        $this->db->where_in('company_id', $this->companyIds);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->order_by('company_id', 'ASC');

        return $this->db->get()->result();
    }

    private function getModules()
    {
        if (empty($this->moduleIds) || empty($this->companyIds)) {
            return [];
        }

        $this->db->select('module_id, module_name, company_id');
        $this->db->from('modules');
        $this->db->where_in('module_id', $this->moduleIds);
        $this->db->where_in('company_id', $this->companyIds);
        $this->db->where('module_status', 0);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->order_by('module_id', 'ASC');

        return $this->db->get()->result();
    }

    private function getMachines()
    {
        if (empty($this->moduleIds)) {
            return [];
        }

        if ($this->hasIotMachineStatusTable()) {
            $moduleIds = implode(',', array_map('intval', $this->moduleIds));
            $sql = "
                SELECT ims.machine_id, ims.machine_name, ims.module_id
                FROM iot_machine_status ims
                INNER JOIN (
                    SELECT machine_id, MAX(created_at) AS latest_created_at
                    FROM iot_machine_status
                    WHERE module_id IN ({$moduleIds})
                    GROUP BY machine_id
                ) latest ON latest.machine_id = ims.machine_id
                    AND latest.latest_created_at = ims.created_at
                WHERE ims.module_id IN ({$moduleIds})
                GROUP BY ims.machine_id, ims.machine_name, ims.module_id
                ORDER BY ims.module_id ASC, ims.machine_id ASC
            ";

            return $this->db->query($sql)->result();
        }

        $this->db->select('la.location_id AS machine_id, la.location_name AS machine_name, m.module_id');
        $this->db->from('machine_maps mm');
        $this->db->join('modules m', 'm.module_id = mm.module_id');
        $this->db->join('locations la', 'la.location_id = mm.location_id');
        $this->db->where_in('m.module_id', $this->moduleIds);
        $this->db->where('mm.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('m.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('la.deleted_at', '0000-00-00 00:00:00');
        $this->db->group_by('la.location_id, la.location_name, m.module_id');
        $this->db->order_by('m.module_id', 'ASC');
        $this->db->order_by('la.location_id', 'ASC');

        return $this->db->get()->result();
    }

    private function getTagsGroupedByResource(array $resourceIds)
    {
        if (empty($resourceIds)) {
            return [];
        }

        $this->db->select('tag_id, resource_id, tag_type, parameter_name, data_type, plc_address, measurement_unit, tag_classification, virtual_production_status');
        $this->db->from('ank_tags');
        $this->db->where_in('resource_id', $resourceIds);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->order_by('tag_id', 'ASC');
        $rows = $this->db->get()->result();

        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int) $row->resource_id][] = $this->formatTagDefinition($row);
        }

        return $grouped;
    }

    private function getTagsForMachine($machineId)
    {
        $this->db->select('tag_id, resource_id, tag_type, parameter_name, data_type, plc_address, measurement_unit, tag_classification, virtual_production_status');
        $this->db->from('ank_tags');
        $this->db->where('resource_id', (int) $machineId);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->order_by('tag_id', 'ASC');

        return $this->db->get()->result();
    }

    private function formatTagDefinition($tag)
    {
        return [
            'tag_id'                    => (int) $tag->tag_id,
            'tag_type'                  => $tag->tag_type,
            'parameter_name'            => $tag->parameter_name,
            'data_type'                 => $tag->data_type,
            'plc_address'               => $tag->plc_address,
            'measurement_unit'          => $tag->measurement_unit,
            'tag_classification'        => $tag->tag_classification,
            'virtual_production_status' => $tag->virtual_production_status,
        ];
    }

    private function mapPlcRowToTags($row, array $tags)
    {
        $mapped = [];

        foreach ($tags as $tag) {
            $column = 'tag' . (int) $tag->tag_id;
            if (!property_exists($row, $column)) {
                continue;
            }

            $mapped[] = [
                'tag_id'                    => (int) $tag->tag_id,
                'tag_type'                  => $tag->tag_type,
                'parameter_name'            => $tag->parameter_name,
                'plc_address'               => $tag->plc_address,
                'measurement_unit'          => $tag->measurement_unit,
                'value'                     => $row->{$column},
            ];
        }

        return $mapped;
    }

    private function resolvePlcTableName($machineId)
    {
        $machineId = (int) $machineId;

        $module = $this->db
            ->select('m.module_id, m.row_table_reporting')
            ->from('machine_maps mm')
            ->join('modules m', 'm.module_id = mm.module_id')
            ->where('mm.location_id', $machineId)
            ->where_in('m.module_id', $this->moduleIds)
            ->where('mm.deleted_at', '0000-00-00 00:00:00')
            ->where('m.deleted_at', '0000-00-00 00:00:00')
            ->order_by('mm.machine_order', 'ASC')
            ->limit(1)
            ->get()
            ->row();

        if (empty($module)) {
            $baseTable = 'plc_floattable_' . $machineId;
            return $this->db->table_exists($baseTable) ? $baseTable : null;
        }

        if (!empty($module) && $module->row_table_reporting == '0') {
            $tableName = 'plc_floattable_' . $machineId;
        } else {
            $tableName = 'plc_floattable_' . $machineId . '_countbool';
        }

        if ($this->db->table_exists($tableName)) {
            return $tableName;
        }

        $fallbackTable = 'plc_floattable_' . $machineId;
        return $this->db->table_exists($fallbackTable) ? $fallbackTable : null;
    }

    private function getMachineName($machineId)
    {
        if ($this->hasIotMachineStatusTable()) {
            $machine = $this->db
                ->select('machine_name')
                ->from('iot_machine_status')
                ->where('machine_id', (int) $machineId)
                ->where_in('module_id', $this->moduleIds)
                ->order_by('created_at', 'DESC')
                ->limit(1)
                ->get()
                ->row();

            if (!empty($machine) && !empty($machine->machine_name)) {
                return $machine->machine_name;
            }
        }

        $location = $this->db
            ->select('location_name')
            ->from('locations')
            ->where('location_id', (int) $machineId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        return !empty($location) ? $location->location_name : '';
    }

    private function extractMachineIds(array $machines)
    {
        $ids = [];
        foreach ($machines as $machine) {
            $ids[] = (int) $machine->machine_id;
        }

        return array_values(array_unique($ids));
    }

    private function normalizeDate($date)
    {
        if (empty($date)) {
            return false;
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return false;
        }

        return date('Y-m-d', $timestamp);
    }
}
