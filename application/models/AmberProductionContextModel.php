<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class AmberProductionContextModel extends CI_Model
{
    private $productionConfig = [];
    private $plantMap         = [];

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

    public function getShiftSchedule(array $plantScopes)
    {
        $timezone = (string) ($this->productionConfig['timezone'] ?? 'Asia/Kolkata');
        $shifts   = [];

        foreach ($plantScopes as $scope) {
            $companyId = (int) $scope['company_id'];
            $this->db->select('shift_id, shift_name, company_id, start_time, end_time, working_days, updated_at');
            $this->db->from('tbl_shift');
            $this->db->where('company_id', $companyId);
            $this->db->where('deleted_at', '0000-00-00 00:00:00');
            $this->db->order_by('shift_id', 'ASC');
            $rows = $this->db->get()->result();

            foreach ($rows as $row) {
                $effectiveFrom = null;
                if (!empty($row->updated_at) && $row->updated_at !== '0000-00-00 00:00:00') {
                    $effectiveFrom = $this->toUtcIso8601($row->updated_at);
                }

                $shifts[] = [
                    'shift_id'               => $this->formatShiftId($row->shift_id, $row->shift_name),
                    'shift_name'             => (string) $row->shift_name,
                    'plant_id'               => $scope['plant_id'],
                    'start_time'             => $this->formatLocalTime($row->start_time),
                    'end_time'               => $this->formatLocalTime($row->end_time),
                    'days_of_week'           => $this->parseWorkingDays($row->working_days ?? ''),
                    'timezone'               => $timezone,
                    'change_effective_from'  => $effectiveFrom,
                ];
            }
        }

        return [
            'generated_at' => $this->nowUtcIso8601(),
            'shifts'       => $shifts,
        ];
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
                    $statusFilter
                )
            );
            $runs = $this->dedupeProductionRuns($runs);
            usort($runs, function ($a, $b) {
                return strcmp($b['actual_start'] ?? '', $a['actual_start'] ?? '');
            });

            $total = count($runs);
            $page  = array_slice($runs, $offset, $limit + 1);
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

    public function getDowntimeEvents(array $filters)
    {
        $plantScopes = $filters['plant_scopes'];
        $isActive    = !empty($filters['is_active']);
        $limit       = (int) ($filters['limit'] ?? ($this->productionConfig['cursor_default_limit'] ?? 1000));
        $offset      = (int) ($filters['offset'] ?? 0);
        $machineFilter = trim((string) ($filters['machine_id'] ?? ''));
        $categoryFilter = trim((string) ($filters['category'] ?? ''));

        $events = $this->fetchDowntimeRows(
            $plantScopes,
            $filters['start'] ?? null,
            $filters['end'] ?? null,
            $machineFilter,
            $categoryFilter,
            $isActive,
            $limit + ($isActive ? 0 : 1),
            $offset
        );

        $nextCursor = null;
        if (!$isActive && count($events) > $limit) {
            array_pop($events);
            $nextCursor = base64_encode((string) ($offset + $limit));
        }

        return [
            'generated_at' => $this->nowUtcIso8601(),
            'next_cursor'  => $nextCursor,
            'events'       => $isActive ? $events : array_slice($events, 0, $limit),
        ];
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

    public function parseIso8601ToLocal($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return false;
        }

        try {
            $dt = new DateTime($value);
            $tz = new DateTimeZone($this->productionConfig['timezone'] ?? 'Asia/Kolkata');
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
                'company_key'             => $key,
                'plant_id'                => $plantId,
                'company_id'              => (int) ($scope['company_id'] ?? 0),
                'production_module_ids'   => array_map('intval', $scope['production_module_ids'] ?? ($scope['module_ids'] ?? [])),
                'production_data_tables'  => $scope['production_data_tables'] ?? ['tbl_amber_plan_production_data'],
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
                    'plant_id'           => $scope['plant_id'],
                    'module_id'          => (int) $row->module_id,
                    'module_name'        => $row->module_name,
                    'machine_id'         => $machineId,
                    'machine_name'       => $row->location_name,
                    'mould_id'           => (int) $row->mould_id,
                    'product_code'       => $row->sap_code ?? null,
                    'product_name'       => $row->mould_name,
                    'batch_number'       => null,
                    'work_order_id'      => null,
                    'shift_id'           => $this->resolveShiftIdForTimestamp($scope['company_id'], $actualStart),
                    'planned_start'      => $plannedStart,
                    'actual_start'       => $actualStart,
                    'planned_end'        => $plannedEnd,
                    'actual_end'         => null,
                    'status'             => $status,
                    'planned_quantity'   => $this->toIntegerQuantity($row->total_plan_production ?? null), // (int) $row->total_plan_production,
                    'actual_quantity'    => $this->toIntegerQuantity($actualQty ?? null), // $actualQty,
                    'plan_row_id'        => (int) $row->id,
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

        $now   = $this->nowLocal();
        $runs  = [];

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
                    'plant_id'           => $scope['plant_id'],
                    'module_id'          => (int) $row->module_id,
                    'module_name'        => $row->module_name,
                    'machine_id'         => $machineId,
                    'machine_name'       => $row->location_name,
                    'mould_id'           => (int) $row->mould_id,
                    'product_code'       => $row->sap_code ?? null,
                    'product_name'       => $row->mould_name,
                    'batch_number'       => null,
                    'work_order_id'      => null,
                    'shift_id'           => $this->resolveShiftIdForTimestamp($scope['company_id'], $actualStart),
                    'planned_start'      => $plannedStart,
                    'actual_start'       => $actualStart,
                    'planned_end'        => $plannedEnd,
                    'actual_end'         => $actualEnd,
                    'status'             => $status,
                    'planned_quantity'   => $this->toIntegerQuantity($row->total_plan_production ?? null), // (int) $row->total_plan_production,
                    'actual_quantity'    => $this->toIntegerQuantity($actualQty ?? null), // $actualQty,
                    'plan_row_id'        => (int) $row->id,
                ]);
            }
        }

        return $runs;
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

    private function fetchHistoricalProductionRuns(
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

        $runs = [];

        $startDate = substr($startLocal, 0, 10);
        $endDate   = substr($endLocal, 0, 10);

        foreach ($plantScopes as $scope) {
            foreach ($scope['production_data_tables'] as $tableName) {
                if (!$this->db->table_exists($tableName)) {
                    continue;
                }

                $this->db->select('company_id, module_id, machine_id, machine_name, model_id, model_name, shift, shift_date, starttime_working, endtime_working, plan_production, actual_production');
                $this->db->from($tableName);
                $this->db->where('company_id', (int) $scope['company_id']);
                $this->db->group_start();
                $this->db->group_start();
                $this->db->where('endtime_working >', $startLocal);
                $this->db->where('starttime_working <', $endLocal);
                $this->db->group_end();
                $this->db->or_group_start();
                $this->db->where('shift_date >=', $startDate);
                $this->db->where('shift_date <=', $endDate);
                $this->db->group_end();
                $this->db->group_end();
                if ($statusFilter === 'completed') {
                    $this->db->where('endtime_working <=', $this->nowLocal());
                }
                $this->db->order_by('starttime_working', 'DESC');
                $rows = $this->db->get()->result();

                foreach ($rows as $row) {
                    $machineGroupId = $this->formatMachineGroupId((int) $row->module_id, '');
                    if ($machineGroupFilter !== '' && $machineGroupId !== $machineGroupFilter) {
                        continue;
                    }

                    $sap = $this->getSapCodeForModel((int) $row->model_id);
                    $status = 'completed';
                    if ($statusFilter !== '' && $status !== $statusFilter) {
                        continue;
                    }

                    $runs[] = $this->formatProductionRun([
                        'plant_id'           => $scope['plant_id'],
                        'module_id'          => (int) $row->module_id,
                        'module_name'        => '',
                        'machine_id'         => (int) $row->machine_id,
                        'machine_name'       => $row->machine_name,
                        'mould_id'           => (int) $row->model_id,
                        'product_code'       => $sap ?? null,
                        'product_name'       => $row->model_name,
                        'batch_number'       => null,
                        'work_order_id'      => null,
                        'shift_id'           => $this->formatShiftIdFromLetter($row->shift),
                        'planned_start'      => $row->starttime_working,
                        'actual_start'       => $row->starttime_working,
                        'planned_end'        => $row->endtime_working,
                        'actual_end'         => $row->endtime_working,
                        'status'             => $status,
                        'planned_quantity'   => $this->toIntegerQuantity($row->plan_production ?? null), // (int) $row->plan_production,
                        'actual_quantity'    => $this->toIntegerQuantity($row->actual_production ?? null), // $row->actual_production,
                        'plan_row_id'        => 0,
                    ]);
                }
            }
        }

        return $runs;
    }

    private function fetchDowntimeRows(
        array $plantScopes,
        $startIso,
        $endIso,
        $machineFilter,
        $categoryFilter,
        $isActive,
        $limit,
        $offset
    ) {
        $companyIds = [];
        foreach ($plantScopes as $scope) {
            $companyIds[] = (int) $scope['company_id'];
        }
        if (empty($companyIds)) {
            return [];
        }

        $machineNumericFilter = null;
        if ($machineFilter !== '') {
            $machineNumericFilter = $this->parseExternalMachineId($machineFilter);
        }

        $this->db->select('dm.id, dm.resource_id, dm.model_id, dm.rejection_date, dm.shift_hours_start, dm.shift_hours_end, dm.downtime_minutes, dm.remark, rm.id AS reason_id, rm.reason, rm.planned_reason, m.company_id');
        $this->db->from('tbl_hourly_downtime_reason dm');
        $this->db->join('tbl_reason_master rm', 'rm.id = dm.rejection_id', 'left');
        $this->db->join('machine_maps mm', "mm.location_id = dm.resource_id AND mm.deleted_at = '0000-00-00 00:00:00'", 'inner');
        $this->db->join('modules m', "m.module_id = mm.module_id AND m.deleted_at = '0000-00-00 00:00:00'", 'inner');
        $this->db->where('dm.deleted_at', '0000-00-00 00:00:00');
        $this->db->where_in('m.company_id', $companyIds);

        if ($machineNumericFilter !== null && $machineNumericFilter > 0) {
            $this->db->where('dm.resource_id', $machineNumericFilter);
        }

        if (!$isActive && $startIso !== null && $endIso !== null) {
            $startLocal = $this->parseIso8601ToLocal($startIso);
            $endLocal   = $this->parseIso8601ToLocal($endIso);
            if ($startLocal !== false && $endLocal !== false) {
                $this->db->where("CONCAT(DATE(dm.rejection_date), ' ', dm.shift_hours_end) >", $startLocal);
                $this->db->where("CONCAT(DATE(dm.rejection_date), ' ', dm.shift_hours_start) <", $endLocal);
            }
        } elseif ($isActive) {
            $this->db->where('DATE(dm.rejection_date) >=', date('Y-m-d', strtotime('-1 day', strtotime($this->todayLocal()))));
            $this->db->where('DATE(dm.rejection_date) <=', $this->todayLocal());
        }

        $this->db->order_by('dm.rejection_date', 'DESC');
        $this->db->order_by('dm.id', 'DESC');
        if (!$isActive) {
            $this->db->limit($limit, $offset);
        }

        $rows = $this->db->get()->result();
        $events = [];
        $nowTs  = $this->nowLocalTimestamp();

        foreach ($rows as $row) {
            $plantId = $this->plantIdForCompany((int) $row->company_id);
            if ($plantId === null) {
                continue;
            }

            $interval = $this->resolveDowntimeInterval(
                $row->rejection_date,
                $row->shift_hours_start,
                $row->shift_hours_end
            );
            $startLocal = $interval['start'];
            $endLocal   = $interval['end'];
            $startTs    = strtotime($startLocal);
            $endTs      = strtotime($endLocal);
            $isOngoing  = $isActive && ($startTs !== false && $endTs !== false && $nowTs >= $startTs && $nowTs < $endTs);

            $category = $this->mapDowntimeCategory((int) $row->reason_id, (int) $row->planned_reason);
            if ($categoryFilter !== '' && $category !== $categoryFilter) {
                continue;
            }

            if ($isActive && !$isOngoing) {
                continue;
            }

            $machineId = (int) $row->resource_id;
            $events[] = [
                'downtime_id'         => $this->formatDowntimeId($plantId, $machineId, (int) $row->id),
                'machine_id'          => $this->formatMachineId($machineId),
                'plant_id'            => $plantId,
                'start_time'          => $this->toUtcIso8601($startLocal),
                'end_time'            => $isOngoing ? null : $this->toUtcIso8601($endLocal),
                'category'            => $category,
                'reason_code'         => $row->reason_id ? 'RM_' . (int) $row->reason_id : null,
                'reason_label'        => $row->reason ?: null,
                'production_run_id'   => null,
            ];
        }

        return $events;
    }

    private function resolveDowntimeInterval($rejectionDate, $hourStart, $hourEnd)
    {
        $date = substr((string) $rejectionDate, 0, 10);
        $start = trim($date . ' ' . $hourStart);
        $end   = trim($date . ' ' . $hourEnd);

        $startTs = strtotime($start);
        $endTs   = strtotime($end);
        if ($startTs !== false && $endTs !== false && $endTs <= $startTs) {
            $end = date('Y-m-d H:i:s', strtotime($end . ' +1 day'));
        }

        return ['start' => $start, 'end' => $end];
    }

    private function todayLocal()
    {
        $tz = new DateTimeZone($this->productionConfig['timezone'] ?? 'Asia/Kolkata');
        return (new DateTime('now', $tz))->format('Y-m-d');
    }

    private function nowLocal()
    {
        $tz = new DateTimeZone($this->productionConfig['timezone'] ?? 'Asia/Kolkata');
        return (new DateTime('now', $tz))->format('Y-m-d H:i:s');
    }

    private function nowLocalTimestamp()
    {
        $tz = new DateTimeZone($this->productionConfig['timezone'] ?? 'Asia/Kolkata');
        return (new DateTime('now', $tz))->getTimestamp();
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
            'product_code'      => (string) ($data['product_code'] ?? $data['mould_id'] ?? ''),
            // 'product_code'      => (string) ($data['product_code'] ?: ($data['mould_id'] ?: null)),
            'product_name'      => $data['product_name'] ?: null,
            'batch_number'      => $data['batch_number'],
            'work_order_id'     => $data['work_order_id'],
            'shift_id'          => $data['shift_id'],
            'planned_start'     => $this->toUtcIso8601($data['planned_start']),
            'actual_start'      => $this->toUtcIso8601($data['actual_start']),
            'planned_end'       => $data['planned_end'] ? $this->toUtcIso8601($data['planned_end']) : null,
            'actual_end'        => $data['actual_end'] ? $this->toUtcIso8601($data['actual_end']) : null,
            'status'            => $data['status'],
            'planned_quantity'  => $this->toIntegerQuantity($data['planned_quantity'] ?? null),
            'actual_quantity'   => $data['actual_quantity'] !== null ? (int) $data['actual_quantity'] : null,
            'quantity_unit'     => (string) ($this->productionConfig['quantity_unit'] ?? 'units'),
        ];
    }

    private function toIntegerQuantity($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return round((int) $value);
    }

    private function buildProductionRunId($plantId, $moduleId, $machineId, $mouldId, $startLocal, $planRowId)
    {
        $stamp = preg_replace('/[^0-9]/', '', (string) $startLocal);
        $suffix = $planRowId > 0 ? $planRowId : substr($stamp, -6);

        return 'RUN_' . $plantId . '_' . $moduleId . '_' . $machineId . '_' . $mouldId . '_' . $suffix;
    }

    private function formatDowntimeId($plantId, $machineId, $rowId)
    {
        return 'DT_' . $plantId . '_' . $machineId . '_' . $rowId;
    }

    private function formatMachineGroupId($moduleId, $moduleName)
    {
        $prefix = (string) ($this->productionConfig['machine_group_prefix'] ?? 'MG');

        return $prefix . '_' . (int) $moduleId;
    }

    private function formatMachineId($machineId)
    {
        $prefix = (string) ($this->productionConfig['machine_id_prefix'] ?? 'M');

        return $prefix . (int) $machineId;
    }

    private function parseExternalMachineId($externalId)
    {
        $externalId = trim((string) $externalId);
        if (ctype_digit($externalId)) {
            return (int) $externalId;
        }

        $prefix = (string) ($this->productionConfig['machine_id_prefix'] ?? 'M');
        if (stripos($externalId, $prefix) === 0) {
            return (int) substr($externalId, strlen($prefix));
        }

        return (int) preg_replace('/\D/', '', $externalId);
    }

    private function mapDowntimeCategory($reasonId, $plannedReason)
    {
        $holdIds = $this->productionConfig['process_hold_reason_ids'] ?? [];
        if (in_array($reasonId, array_map('intval', $holdIds), true)) {
            return 'process_hold';
        }

        return ((int) $plannedReason === 1) ? 'planned' : 'unplanned';
    }

    private function formatShiftId($shiftId, $shiftName)
    {
        $name = strtoupper(preg_replace('/[^A-Z0-9]+/i', '_', trim((string) $shiftName)));

        // return 'SHIFT_' . ($name !== '' ? $name : (int) $shiftId);

        return  $shiftName;
    }

    private function formatShiftIdFromLetter($shiftLetter)
    {
        $shiftLetter = trim((string) $shiftLetter);
        if ($shiftLetter === '') {
            return null;
        }

        return 'SHIFT_' . strtoupper($shiftLetter);
    }

    private function resolveShiftIdForTimestamp($companyId, $localDatetime)
    {
        $this->db->select('shift_id, shift_name, start_time, end_time');
        $this->db->from('tbl_shift');
        $this->db->where('company_id', (int) $companyId);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $shifts = $this->db->get()->result();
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

        // return $this->formatShiftId($shifts[0]->shift_id, $shifts[0]->shift_name);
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

    private function getSapCodeForModel($modelId)
    {
        if ($modelId <= 0) {
            return null;
        }

        $row = $this->db
            ->select('sap_code')
            ->from('tbl_mould_planning')
            ->where('mould_id', (int) $modelId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        return $row->sap_code ?? null;
    }

    private function plantIdForCompany($companyId)
    {
        foreach ($this->plantMap as $scope) {
            if ((int) $scope['company_id'] === (int) $companyId) {
                return $scope['plant_id'];
            }
        }

        return null;
    }

    private function parseWorkingDays($workingDays)
    {
        $map = [
            'Monday'    => 1,
            'Tuesday'   => 2,
            'Wednesday' => 3,
            'Thursday'  => 4,
            'Friday'    => 5,
            'Saturday'  => 6,
            'Sunday'    => 7,
        ];

        $days = [];
        foreach (explode(',', (string) $workingDays) as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            if (isset($map[$part])) {
                $days[] = $map[$part];
            } elseif (ctype_digit($part) && (int) $part >= 1 && (int) $part <= 7) {
                $days[] = (int) $part;
            }
        }

        if (empty($days)) {
            return [1, 2, 3, 4, 5, 6];
        }

        sort($days);

        return array_values(array_unique($days));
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
