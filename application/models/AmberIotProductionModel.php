<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class AmberIotProductionModel extends CI_Model
{
    private $productionConfig = [];
    private $plantMap         = [];
    private $sapCodeByModel   = [];
    private $shiftsByCompany  = [];

    public function __construct()
    {
        parent::__construct();
        $this->config->load('amber_data_api', true);
        $this->productionConfig = $this->config->item('amber_production', 'amber_data_api') ?: [];
        $this->buildPlantMap();
    }

    public function getPlantScopes($plantIdFilter = null)
    {
        $plantIdFilter = trim((string) $plantIdFilter);
        if ($plantIdFilter === '') {
            return array_values($this->plantMap);
        }

        foreach ($this->plantMap as $scope) {
            if ($scope['plant_id'] === $plantIdFilter) {
                return [$scope];
            }
        }

        return [];
    }

    public function decodeCursor($cursor)
    {
        $cursor = trim((string) $cursor);
        if ($cursor === '') {
            return 0;
        }

        $decoded = base64_decode($cursor, true);
        if ($decoded === false || !ctype_digit($decoded)) {
            return null;
        }

        return (int) $decoded;
    }

    public function getProductionRuns(array $filters)
    {
        $plantScopes = $filters['plant_scopes'];
        $isActive    = !empty($filters['is_active']);
        $limit       = (int) ($filters['limit'] ?? ($this->productionConfig['cursor_default_limit'] ?? 1000));
        $offset      = (int) ($filters['offset'] ?? 0);
        $machineGroupFilter = trim((string) ($filters['machine_group_id'] ?? ''));
        $statusFilter       = trim((string) ($filters['status'] ?? ''));

        $runs       = [];
        $nextCursor = null;

        if ($isActive) {
            $runs = array_merge($runs, $this->fetchActivePlanningRuns($plantScopes, $machineGroupFilter));
            if ($statusFilter !== '') {
                $runs = array_values(array_filter($runs, function ($run) use ($statusFilter) {
                    return ($run['status'] ?? '') === $statusFilter;
                }));
            }

            $runs = array_values(array_filter($runs, function ($run) {
                return in_array($run['status'], ['running', 'paused'], true);
            }));
        } else {
            $runs = array_merge(
                $runs,
                $this->fetchHistoricalPlanningRuns(
                    $plantScopes,
                    $filters['start'] ?? null,
                    $filters['end'] ?? null,
                    $machineGroupFilter,
                    $statusFilter
                ),
                $this->fetchHistoricalProductionRuns(
                    $plantScopes,
                    $filters['start'] ?? null,
                    $filters['end'] ?? null,
                    $machineGroupFilter,
                    $statusFilter,
                    $offset + $limit + 1
                )
            );
            $runs = $this->dedupeProductionRuns($runs);
            usort($runs, function ($a, $b) {
                return strcmp($b['actual_start'] ?? '', $a['actual_start'] ?? '');
            });

            $page = array_slice($runs, $offset, $limit + 1);
            if (count($page) > $limit) {
                array_pop($page);
                $nextCursor = base64_encode((string) ($offset + $limit));
            }
            $runs = $page;
        }

        return [
            'generated_at' => $this->nowUtcIso8601(),
            'next_cursor'  => $nextCursor,
            'runs'         => $runs,
        ];
    }

    public function parseIso8601ToLocal($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return false;
        }

        $tz = new DateTimeZone($this->productionConfig['timezone'] ?? 'Asia/Kolkata');

        $local = DateTime::createFromFormat('Y-m-d H:i:s', $value, $tz);
        if ($local instanceof DateTime && $local->format('Y-m-d H:i:s') === $value) {
            return $value;
        }

        $localNoSeconds = DateTime::createFromFormat('Y-m-d H:i', $value, $tz);
        if ($localNoSeconds instanceof DateTime && $localNoSeconds->format('Y-m-d H:i') === $value) {
            return $localNoSeconds->format('Y-m-d H:i:s');
        }

        try {
            $dt = new DateTime($value);
            $dt->setTimezone($tz);

            return $dt->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return false;
        }
    }

    private function buildPlantMap()
    {
        $companies = $this->config->item('amber_companies', 'amber_data_api') ?: [];
        foreach ($companies as $key => $scope) {
            $plantId = (string) ($scope['plant_id'] ?? strtoupper(str_replace('-', '_', $key)));
            $this->plantMap[$plantId] = [
                'company_key'            => $key,
                'plant_id'               => $plantId,
                'company_id'             => (int) ($scope['company_id'] ?? 0),
                'production_module_ids'  => array_map('intval', $scope['production_module_ids'] ?? ($scope['module_ids'] ?? [])),
                'production_data_tables' => $scope['production_data_tables'] ?? ['tbl_amber_plan_production_data'],
            ];
        }
    }

    private function fetchActivePlanningRuns(array $plantScopes, $machineGroupFilter)
    {
        $runs = [];
        $now  = $this->nowLocal();

        foreach ($plantScopes as $scope) {
            $moduleIds = $scope['production_module_ids'];
            if (empty($moduleIds)) {
                continue;
            }

            $this->db->select('p.id, p.location_id, p.mould_id, p.start_date, p.start_time, p.end_date, p.end_time, p.total_plan_production, p.production_status, p.created_at, md.mould_name, md.sap_code, m.module_id, m.module_name, l.location_name');
            $this->db->from('tbl_production_planning p');
            $this->db->join('tbl_mould_planning md', 'md.mould_id = p.mould_id', 'left');
            $this->db->join('locations l', 'l.location_id = p.location_id', 'left');
            $this->db->join('machine_maps mm', "mm.location_id = p.location_id AND mm.deleted_at = '0000-00-00 00:00:00'", 'inner');
            $this->db->join('modules m', "m.module_id = mm.module_id AND m.deleted_at = '0000-00-00 00:00:00'", 'inner');
            $this->db->where('p.deleted_at', '0000-00-00 00:00:00');
            $this->db->where('m.company_id', (int) $scope['company_id']);
            $this->db->where_in('m.module_id', $moduleIds);
            $this->db->where("'{$now}' >= CONCAT(p.start_date, ' ', IFNULL(NULLIF(p.start_time,''), '00:00:00'))", null, false);
            $this->db->where("'{$now}' <= CONCAT(p.end_date, ' ', IFNULL(NULLIF(p.end_time,''), '23:59:59'))", null, false);
            $rows = $this->db->get()->result();

            foreach ($rows as $row) {
                $machineGroupId = $this->formatMachineGroupId((int) $row->module_id, $row->module_name);
                if ($machineGroupFilter !== '' && $machineGroupId !== $machineGroupFilter) {
                    continue;
                }

                $plannedStart = trim($row->start_date . ' ' . ($row->start_time ?: '00:00:00'));
                $plannedEnd   = trim($row->end_date . ' ' . ($row->end_time ?: '23:59:59'));
                $actualStart  = !empty($row->created_at) && $row->created_at !== '0000-00-00 00:00:00'
                    ? $row->created_at
                    : $plannedStart;

                $status = 'running';
                if (isset($row->production_status) && (string) $row->production_status === '2') {
                    $status = 'paused';
                }

                $machineId = (int) $row->location_id;
                $actualQty = $this->sumActualProductionForMachineModel(
                    $scope,
                    $machineId,
                    (int) $row->mould_id,
                    date('Y-m-d', strtotime($plannedStart))
                );

                $runs[] = $this->formatProductionRun([
                    'plant_id'         => $scope['plant_id'],
                    'module_id'        => (int) $row->module_id,
                    'module_name'      => $row->module_name,
                    'machine_id'       => $machineId,
                    'machine_name'     => $row->location_name,
                    'mould_id'         => (int) $row->mould_id,
                    'product_code'     => $row->sap_code ?? null,
                    'product_name'     => $row->mould_name,
                    'batch_number'     => null,
                    'work_order_id'    => null,
                    'shift_id'         => $this->resolveShiftIdForTimestamp($scope['company_id'], $actualStart),
                    'planned_start'    => $plannedStart,
                    'actual_start'     => $actualStart,
                    'planned_end'      => $plannedEnd,
                    'actual_end'       => null,
                    'status'           => $status,
                    'planned_quantity' => $this->toIntegerQuantity($row->total_plan_production ?? null),
                    'actual_quantity'  => $this->toIntegerQuantity($actualQty ?? null),
                    'plan_row_id'      => (int) $row->id,
                ]);
            }
        }

        return $runs;
    }

    private function fetchHistoricalPlanningRuns(
        array $plantScopes,
        $startIso,
        $endIso,
        $machineGroupFilter,
        $statusFilter
    ) {
        if ($startIso === null || $endIso === null) {
            return [];
        }

        $startLocal = $this->parseIso8601ToLocal($startIso);
        $endLocal   = $this->parseIso8601ToLocal($endIso);
        if ($startLocal === false || $endLocal === false) {
            return [];
        }

        $now  = $this->nowLocal();
        $runs = [];

        foreach ($plantScopes as $scope) {
            $moduleIds = $scope['production_module_ids'];
            if (empty($moduleIds)) {
                continue;
            }

            $planStartExpr = "CONCAT(p.start_date, ' ', IFNULL(NULLIF(p.start_time,''), '00:00:00'))";
            $planEndExpr   = "CONCAT(p.end_date, ' ', IFNULL(NULLIF(p.end_time,''), '23:59:59'))";

            $this->db->select('p.id, p.location_id, p.mould_id, p.start_date, p.start_time, p.end_date, p.end_time, p.total_plan_production, p.production_status, p.created_at, md.mould_name, md.sap_code, m.module_id, m.module_name, l.location_name');
            $this->db->from('tbl_production_planning p');
            $this->db->join('tbl_mould_planning md', 'md.mould_id = p.mould_id', 'left');
            $this->db->join('locations l', 'l.location_id = p.location_id', 'left');
            $this->db->join('machine_maps mm', "mm.location_id = p.location_id AND mm.deleted_at = '0000-00-00 00:00:00'", 'inner');
            $this->db->join('modules m', "m.module_id = mm.module_id AND m.deleted_at = '0000-00-00 00:00:00'", 'inner');
            $this->db->where('p.deleted_at', '0000-00-00 00:00:00');
            $this->db->where('m.company_id', (int) $scope['company_id']);
            $this->db->where_in('m.module_id', $moduleIds);
            $this->db->where("{$planEndExpr} > '{$startLocal}'", null, false);
            $this->db->where("{$planStartExpr} < '{$endLocal}'", null, false);

            $rows = $this->db->get()->result();

            // echo $this->db->last_query();
            // exit;

            foreach ($rows as $row) {
                $machineGroupId = $this->formatMachineGroupId((int) $row->module_id, $row->module_name);
                if ($machineGroupFilter !== '' && $machineGroupId !== $machineGroupFilter) {
                    continue;
                }

                $plannedStart = trim($row->start_date . ' ' . ($row->start_time ?: '00:00:00'));
                $plannedEnd   = trim($row->end_date . ' ' . ($row->end_time ?: '23:59:59'));
                $actualStart  = !empty($row->created_at) && $row->created_at !== '0000-00-00 00:00:00'
                    ? $row->created_at
                    : $plannedStart;

                $isStillActive = ($now >= $plannedStart && $now <= $plannedEnd);
                if ($isStillActive) {
                    $status = 'running';
                    if (isset($row->production_status) && (string) $row->production_status === '2') {
                        $status = 'paused';
                    }
                    $actualEnd = null;
                } else {
                    $status = 'completed';
                    $actualEnd = $plannedEnd;
                }

                if ($statusFilter !== '' && $status !== $statusFilter) {
                    continue;
                }

                $machineId = (int) $row->location_id;
                $actualQty = $this->sumActualProductionForMachineModel(
                    $scope,
                    $machineId,
                    (int) $row->mould_id,
                    date('Y-m-d', strtotime($plannedStart))
                );

                $runs[] = $this->formatProductionRun([
                    'plant_id'         => $scope['plant_id'],
                    'module_id'        => (int) $row->module_id,
                    'module_name'      => $row->module_name,
                    'machine_id'       => $machineId,
                    'machine_name'     => $row->location_name,
                    'mould_id'         => (int) $row->mould_id,
                    'product_code'     => $row->sap_code ?? null,
                    'product_name'     => $row->mould_name,
                    'batch_number'     => null,
                    'work_order_id'    => null,
                    'shift_id'         => $this->resolveShiftIdForTimestamp($scope['company_id'], $actualStart),
                    'planned_start'    => $plannedStart,
                    'actual_start'     => $actualStart,
                    'planned_end'      => $plannedEnd,
                    'actual_end'       => $actualEnd,
                    'status'           => $status,
                    'planned_quantity' => $this->toIntegerQuantity($row->total_plan_production ?? null),
                    'actual_quantity'  => $this->toIntegerQuantity($actualQty ?? null),
                    'plan_row_id'      => (int) $row->id,
                ]);
            }
        }

        return $runs;
    }

    private function fetchHistoricalProductionRuns(
        array $plantScopes,
        $startIso,
        $endIso,
        $machineGroupFilter,
        $statusFilter,
        $rowLimit
    ) {
        if ($startIso === null || $endIso === null) {
            return [];
        }

        if ($statusFilter !== '' && $statusFilter !== 'completed') {
            return [];
        }

        $startLocal = $this->parseIso8601ToLocal($startIso);
        $endLocal   = $this->parseIso8601ToLocal($endIso);
        if ($startLocal === false || $endLocal === false) {
            return [];
        }

        $startDate = substr($startLocal, 0, 10);
        $endDate   = substr($endLocal, 0, 10);
        $window = [
            'start_local'    => $startLocal,
            'end_local'      => $endLocal,
            'start_date'     => $startDate,
            'end_date'       => $endDate,
            'shift_date_min' => date('Y-m-d', strtotime($startDate . ' -1 day')),
            'shift_date_max' => date('Y-m-d', strtotime($endDate . ' +1 day')),
        ];
        $moduleIdFilter = $this->parseMachineGroupModuleId($machineGroupFilter);
        $nowLocal = ($statusFilter === 'completed') ? $this->nowLocal() : null;

        $pendingRows = [];
        $modelIds    = [];

        foreach ($plantScopes as $scope) {
            foreach ($scope['production_data_tables'] as $tableName) {
                if (!$this->db->table_exists($tableName)) {
                    continue;
                }

                $rows = $this->queryHistoricalOeeRows(
                    $tableName,
                    (int) $scope['company_id'],
                    $window,
                    $moduleIdFilter,
                    $nowLocal,
                    $rowLimit
                );

                foreach ($rows as $row) {
                    if ($moduleIdFilter === null && $machineGroupFilter !== '') {
                        $machineGroupId = $this->formatMachineGroupId((int) $row->module_id, '');
                        if ($machineGroupId !== $machineGroupFilter) {
                            continue;
                        }
                    }

                    $modelId = (int) $row->model_id;
                    if ($modelId > 0) {
                        $modelIds[$modelId] = $modelId;
                    }

                    $pendingRows[] = [
                        'plant_id' => $scope['plant_id'],
                        'row'      => $row,
                    ];
                }
            }
        }

        $this->warmSapCodesForModels(array_values($modelIds));

        $runs = [];
        foreach ($pendingRows as $item) {
            $row = $item['row'];
            $runs[] = $this->formatProductionRun([
                'plant_id'         => $item['plant_id'],
                'module_id'        => (int) $row->module_id,
                'module_name'      => '',
                'machine_id'       => (int) $row->machine_id,
                'machine_name'     => $row->machine_name,
                'mould_id'         => (int) $row->model_id,
                'product_code'     => $this->getCachedSapCodeForModel((int) $row->model_id),
                'product_name'     => $row->model_name,
                'batch_number'     => null,
                'work_order_id'    => null,
                'shift_id'         => $this->formatShiftIdFromLetter($row->shift),
                'planned_start'    => $row->starttime_working,
                'actual_start'     => $row->starttime_working,
                'planned_end'      => $row->endtime_working,
                'actual_end'       => $row->endtime_working,
                'status'           => 'completed',
                'planned_quantity' => $this->toIntegerQuantity($row->plan_production ?? null),
                'actual_quantity'  => $this->toIntegerQuantity($row->actual_production ?? null),
                'plan_row_id'      => 0,
            ]);
        }

        return $runs;
    }

    private function queryHistoricalOeeRows($tableName, $companyId, array $window, $moduleIdFilter, $nowLocal, $rowLimit)
    {
        $this->db->select('company_id, module_id, machine_id, machine_name, model_id, model_name, shift, shift_date, starttime_working, endtime_working, plan_production, actual_production');
        $this->db->from($tableName);
        $this->db->where('company_id', (int) $companyId);
        $this->db->where('shift_date >=', $window['shift_date_min']);
        $this->db->where('shift_date <=', $window['shift_date_max']);
        $this->db->group_start();
        $this->db->group_start();
        $this->db->where('endtime_working >', $window['start_local']);
        $this->db->where('starttime_working <', $window['end_local']);
        $this->db->group_end();
        $this->db->or_group_start();
        $this->db->where('shift_date >=', $window['start_date']);
        $this->db->where('shift_date <=', $window['end_date']);
        $this->db->group_end();
        $this->db->group_end();
        if ($moduleIdFilter !== null) {
            $this->db->where('module_id', (int) $moduleIdFilter);
        }
        if ($nowLocal !== null) {
            $this->db->where('endtime_working <=', $nowLocal);
        }
        $this->db->order_by('starttime_working', 'DESC');
        $rowLimit = (int) $rowLimit;
        if ($rowLimit > 0) {
            $this->db->limit($rowLimit);
        }

        return $this->db->get()->result();
    }

    private function parseMachineGroupModuleId($machineGroupId)
    {
        $machineGroupId = trim((string) $machineGroupId);
        if ($machineGroupId === '') {
            return null;
        }

        $prefix = (string) ($this->productionConfig['machine_group_prefix'] ?? 'MG') . '_';
        if (stripos($machineGroupId, $prefix) !== 0) {
            return null;
        }

        $suffix = substr($machineGroupId, strlen($prefix));
        if ($suffix === '' || !ctype_digit($suffix)) {
            return null;
        }

        return (int) $suffix;
    }

    private function dedupeProductionRuns(array $runs)
    {
        $unique = [];
        foreach ($runs as $run) {
            $key = $run['production_run_id'] ?? hash('sha256', json_encode($run));
            $unique[$key] = $run;
        }

        return array_values($unique);
    }

    private function formatProductionRun(array $data)
    {
        $machineGroupId = $this->formatMachineGroupId($data['module_id'], $data['module_name']);
        $runId = $this->buildProductionRunId(
            $data['plant_id'],
            $data['module_id'],
            $data['machine_id'],
            $data['mould_id'],
            $data['actual_start'],
            $data['plan_row_id']
        );

        return [
            'production_run_id' => $runId,
            'plant_id'          => $data['plant_id'],
            'machine_group_id'  => $machineGroupId,
            'machine_id'        => $data['machine_id'],
            'product_code'      => $this->formatProductCode($data['product_code'] ?? null, $data['mould_id'] ?? null),
            'product_name'      => $data['product_name'] ?: null,
            'batch_number'      => $data['batch_number'],
            'work_order_id'     => $data['work_order_id'],
            'shift_id'          => $data['shift_id'],
            // 'planned_start'     => $this->toUtcIso8601($data['planned_start']),
            // 'actual_start'      => $this->toUtcIso8601($data['actual_start']),
            'planned_start'     => $data['planned_start'],
            'actual_start'      => $data['actual_start'],
            'planned_end'       => $data['planned_end'], //? $this->toUtcIso8601($data['planned_end']) : null,
            'actual_end'        => $data['actual_end'], //? $this->toUtcIso8601($data['actual_end']) : null,
            'status'            => $data['status'],
            'planned_quantity'  => $this->toIntegerQuantity($data['planned_quantity'] ?? null),
            'actual_quantity'   => $data['actual_quantity'] !== null ? (int) $data['actual_quantity'] : null,
            'quantity_unit'     => (string) ($this->productionConfig['quantity_unit'] ?? 'units'),
        ];
    }

    private function formatProductCode($productCode, $mouldId)
    {
        $code = $productCode ?? $mouldId;
        if ($code === null || $code === '' || (string) $code === '0') {
            return null;
        }

        return (string) $code;
    }

    private function toIntegerQuantity($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) round((float) $value);
    }

    private function buildProductionRunId($plantId, $moduleId, $machineId, $mouldId, $startLocal, $planRowId)
    {
        $stamp = preg_replace('/[^0-9]/', '', (string) $startLocal);
        $suffix = $planRowId > 0 ? $planRowId : substr($stamp, -6);

        return 'RUN_' . $plantId . '_' . $moduleId . '_' . $machineId . '_' . $mouldId . '_' . $suffix;
    }

    private function formatMachineGroupId($moduleId, $moduleName)
    {
        $prefix = (string) ($this->productionConfig['machine_group_prefix'] ?? 'MG');

        return $prefix . '_' . (int) $moduleId;
    }

    private function formatShiftId($shiftId, $shiftName)
    {
        return $shiftName;
    }

    private function formatShiftIdFromLetter($shiftLetter)
    {
        $shiftLetter = trim((string) $shiftLetter);
        if ($shiftLetter === '') {
            return null;
        }

        return $shiftLetter;
    }

    private function resolveShiftIdForTimestamp($companyId, $localDatetime)
    {
        $companyId = (int) $companyId;
        if (!isset($this->shiftsByCompany[$companyId])) {
            $this->db->select('shift_id, shift_name, start_time, end_time');
            $this->db->from('tbl_shift');
            $this->db->where('company_id', $companyId);
            $this->db->where('deleted_at', '0000-00-00 00:00:00');
            $this->shiftsByCompany[$companyId] = $this->db->get()->result();
        }

        $shifts = $this->shiftsByCompany[$companyId];
        if (empty($shifts)) {
            return null;
        }

        $time = date('H:i:s', strtotime($localDatetime));
        foreach ($shifts as $shift) {
            $start = $this->formatLocalTime($shift->start_time) . ':00';
            $end   = $this->formatLocalTime($shift->end_time) . ':00';
            if ($start <= $end) {
                if ($time >= $start && $time < $end) {
                    return $this->formatShiftId($shift->shift_id, $shift->shift_name);
                }
            } elseif ($time >= $start || $time < $end) {
                return $this->formatShiftId($shift->shift_id, $shift->shift_name);
            }
        }

        return $shifts[0]->shift_name;
    }

    private function sumActualProductionForMachineModel(array $scope, $machineId, $modelId, $shiftDate)
    {
        $total = 0;
        foreach ($scope['production_data_tables'] as $tableName) {
            if (!$this->db->table_exists($tableName)) {
                continue;
            }

            $this->db->select_sum('actual_production', 'qty');
            $this->db->from($tableName);
            $this->db->where('company_id', (int) $scope['company_id']);
            $this->db->where('machine_id', (int) $machineId);
            $this->db->where('model_id', (int) $modelId);
            $this->db->where('shift_date', $shiftDate);
            $row = $this->db->get()->row();
            if (!empty($row->qty)) {
                $total += (int) $row->qty;
            }
        }

        return $total > 0 ? $total : null;
    }

    private function getCachedSapCodeForModel($modelId)
    {
        $modelId = (int) $modelId;
        if ($modelId <= 0) {
            return null;
        }

        if (array_key_exists($modelId, $this->sapCodeByModel)) {
            return $this->sapCodeByModel[$modelId];
        }

        $this->warmSapCodesForModels([$modelId]);

        return $this->sapCodeByModel[$modelId] ?? null;
    }

    private function warmSapCodesForModels(array $modelIds)
    {
        $pending = [];
        foreach ($modelIds as $modelId) {
            $modelId = (int) $modelId;
            if ($modelId <= 0 || array_key_exists($modelId, $this->sapCodeByModel)) {
                continue;
            }
            $pending[$modelId] = $modelId;
        }

        if (empty($pending)) {
            return;
        }

        foreach ($pending as $modelId) {
            $this->sapCodeByModel[$modelId] = null;
        }

        $rows = $this->db
            ->select('mould_id, sap_code')
            ->from('tbl_mould_planning')
            ->where_in('mould_id', array_values($pending))
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result();

        $assigned = [];
        foreach ($rows as $row) {
            $mouldId = (int) $row->mould_id;
            if (isset($assigned[$mouldId])) {
                continue;
            }
            $assigned[$mouldId] = true;
            $this->sapCodeByModel[$mouldId] = $row->sap_code ?? null;
        }
    }

    private function nowLocal()
    {
        $tz = new DateTimeZone($this->productionConfig['timezone'] ?? 'Asia/Kolkata');
        return (new DateTime('now', $tz))->format('Y-m-d H:i:s');
    }

    private function formatLocalTime($time)
    {
        if (empty($time)) {
            return '00:00';
        }

        return substr((string) $time, 0, 5);
    }

    private function nowUtcIso8601()
    {
        $dt = new DateTime('now', new DateTimeZone('UTC'));

        return $dt->format('Y-m-d\TH:i:s') . '.000Z';
    }

    private function toUtcIso8601($mysqlDatetime)
    {
        if (empty($mysqlDatetime) || $mysqlDatetime === '0000-00-00 00:00:00') {
            return null;
        }

        try {
            $tz = new DateTimeZone($this->productionConfig['timezone'] ?? 'Asia/Kolkata');
            $dt = DateTime::createFromFormat('Y-m-d H:i:s', substr($mysqlDatetime, 0, 19), $tz);
            if (!$dt) {
                $dt = new DateTime($mysqlDatetime, $tz);
            }
            $dt->setTimezone(new DateTimeZone('UTC'));

            return $dt->format('Y-m-d\TH:i:s') . '.000Z';
        } catch (Exception $e) {
            return null;
        }
    }
}
