<?php
/**
 * AmberProductionApiController
 * Addendum A production context APIs (runs, shifts, downtime).
 */

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class AmberProductionApiController extends REST_Controller
{
    private $productionConfig = [];

    public function __construct()
    {
        parent::__construct();
        $this->config->load('amber_data_api', true);
        $this->productionConfig = $this->config->item('amber_production', 'amber_data_api') ?: [];
        $this->load->model('AmberProductionContextModel');
        $this->load->library('AmberToken', null, 'amberToken');
    }

    /**
     * GET /api/v4/amber/production/runs
     * Active: scope=active OR omit start/end
     * Historical: start, end (ISO 8601), optional cursor, limit, plant_id, machine_group_id, status
     */
    public function productionRuns_get()
    {
        if (!$this->isAuthorized()) {
            return;
        }

        try {
            $plantScopes = $this->resolvePlantScopes();
            if ($plantScopes === false) {
                return;
            }

            $scopeParam = strtolower(trim((string) $this->input->get('scope')));
            $start      = trim((string) $this->input->get('start'));
            $end        = trim((string) $this->input->get('end'));
            $isActive   = ($scopeParam === 'active') || ($start === '' && $end === '');

            if (!$isActive && ($start === '' || $end === '')) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'Historical runs require start and end (ISO 8601), or use scope=active',
                    'Root'    => [],
                ], 400);
            }

            $limit = (int) $this->input->get('limit');
            if ($limit < 1) {
                $limit = (int) ($this->productionConfig['cursor_default_limit'] ?? 1000);
            }
            $maxLimit = (int) ($this->productionConfig['cursor_max_limit'] ?? 10000);
            if ($limit > $maxLimit) {
                $limit = $maxLimit;
            }

            $cursor = $this->AmberProductionContextModel->decodeCursor($this->input->get('cursor'));
            if ($cursor === null) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'Invalid cursor',
                    'Root'    => [],
                ], 400);
            }

            $root = $this->AmberProductionContextModel->getProductionRuns([
                'plant_scopes'      => $plantScopes,
                'is_active'         => $isActive,
                'start'             => $isActive ? null : $start,
                'end'               => $isActive ? null : $end,
                'machine_group_id'  => $this->input->get('machine_group_id'),
                'status'            => $this->input->get('status'),
                'limit'             => $limit,
                'offset'            => $cursor,
            ]);

            if (empty($root['runs'])) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'No record found',
                    'Root'    => $root,
                ], 200);
            }

            return $this->response([
                'status'  => 'success',
                'message' => 'Production runs fetched successfully',
                'Root'    => $root,
            ], 200);
        } catch (Exception $e) {
            return $this->response([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'Root'    => [],
            ], 500);
        }
    }

    /**
     * GET /api/v4/amber/shifts?plant_id=
     */
    public function shifts_get()
    {
        if (!$this->isAuthorized()) {
            return;
        }

        try {
            $plantScopes = $this->resolvePlantScopes();
            if ($plantScopes === false) {
                return;
            }

            $root = $this->AmberProductionContextModel->getShiftSchedule($plantScopes);

            if (empty($root['shifts'])) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'No record found',
                    'Root'    => $root,
                ], 200);
            }

            return $this->response([
                'status'  => 'success',
                'message' => 'Shift schedule fetched successfully',
                'Root'    => $root,
            ], 200);
        } catch (Exception $e) {
            return $this->response([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'Root'    => [],
            ], 500);
        }
    }

    /**
     * GET /api/v4/amber/downtime
     * Active: scope=active OR omit start/end
     * Historical: start, end, optional category, machine_id, cursor, limit
     */
    public function downtime_get()
    {
        if (!$this->isAuthorized()) {
            return;
        }

        try {
            $plantScopes = $this->resolvePlantScopes();
            if ($plantScopes === false) {
                return;
            }

            $scopeParam = strtolower(trim((string) $this->input->get('scope')));
            $start      = trim((string) $this->input->get('start'));
            $end        = trim((string) $this->input->get('end'));
            $isActive   = ($scopeParam === 'active') || ($start === '' && $end === '');

            if (!$isActive && ($start === '' || $end === '')) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'Historical downtime requires start and end (ISO 8601), or use scope=active',
                    'Root'    => [],
                ], 400);
            }

            $limit = (int) $this->input->get('limit');
            if ($limit < 1) {
                $limit = (int) ($this->productionConfig['cursor_default_limit'] ?? 1000);
            }
            $maxLimit = (int) ($this->productionConfig['cursor_max_limit'] ?? 10000);
            if ($limit > $maxLimit) {
                $limit = $maxLimit;
            }

            $cursor = $this->AmberProductionContextModel->decodeCursor($this->input->get('cursor'));
            if ($cursor === null) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'Invalid cursor',
                    'Root'    => [],
                ], 400);
            }

            $category = strtolower(trim((string) $this->input->get('category')));
            if ($category !== '' && !in_array($category, ['planned', 'unplanned', 'process_hold'], true)) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'Invalid category. Allowed: planned, unplanned, process_hold',
                    'Root'    => [],
                ], 400);
            }

            $root = $this->AmberProductionContextModel->getDowntimeEvents([
                'plant_scopes' => $plantScopes,
                'is_active'    => $isActive,
                'start'        => $isActive ? null : $start,
                'end'          => $isActive ? null : $end,
                'machine_id'   => $this->input->get('machine_id'),
                'category'     => $category,
                'limit'        => $limit,
                'offset'       => $cursor,
            ]);

            if (empty($root['events'])) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'No record found',
                    'Root'    => $root,
                ], 200);
            }

            return $this->response([
                'status'  => 'success',
                'message' => 'Downtime events fetched successfully',
                'Root'    => $root,
            ], 200);
        } catch (Exception $e) {
            return $this->response([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'Root'    => [],
            ], 500);
        }
    }

    private function resolvePlantScopes()
    {
        $plantId = trim((string) $this->input->get('plant_id'));
        $scopes  = $this->AmberProductionContextModel->getPlantScopes($plantId);

        if ($plantId !== '' && empty($scopes)) {
            $this->response([
                'status'  => 'error',
                'message' => 'Invalid plant_id',
                'Root'    => [],
            ], 404);

            return false;
        }

        if (empty($scopes)) {
            $this->response([
                'status'  => 'error',
                'message' => 'No plant configuration found',
                'Root'    => [],
            ], 404);

            return false;
        }

        return $scopes;
    }

    private function isAuthorized()
    {
        $headers    = $this->input->request_headers();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if ($authHeader === '') {
            $this->response([
                'status'  => 'header request failed',
                'message' => 'Authorization header is missing. Use Bearer token from /api/v4/amber/authenticate',
                'Root'    => [],
            ], 401);

            return false;
        }

        if (!$this->amberToken->validateBearerToken($authHeader)) {
            $this->response([
                'status'  => 'invalid',
                'message' => 'Unauthorized access, invalid or expired token',
                'Root'    => [],
            ], 401);

            return false;
        }

        return true;
    }
    // @Nilesh@08092026## - api for amber production runs
    public function productionRunsNew_get()
    {
        if (!$this->isAuthorized()) {
            return;
        }

        try {
            $plantScopes = $this->resolvePlantScopes();
            if ($plantScopes === false) {
                return;
            }

            $scopeParam = strtolower(trim((string) $this->input->get('scope')));
            $start      = trim((string) $this->input->get('start'));
            $end        = trim((string) $this->input->get('end'));
            $isActive   = ($scopeParam === 'active') || ($start === '' && $end === '');

            if (!$isActive && ($start === '' || $end === '')) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'Historical runs require start and end (Asia/Kolkata Y-m-d H:i:s or ISO 8601), or use scope=active',
                    'Root'    => [],
                ], 400);
            }

            $limit = (int) $this->input->get('limit');
            if ($limit < 1) {
                $limit = (int) ($this->productionConfig['cursor_default_limit'] ?? 1000);
            }
            $maxLimit = (int) ($this->productionConfig['cursor_max_limit'] ?? 10000);
            if ($limit > $maxLimit) {
                $limit = $maxLimit;
            }

            $this->load->model('AmberIotProductionModel');

            $cursor = $this->AmberIotProductionModel->decodeCursor($this->input->get('cursor'));
            if ($cursor === null) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'Invalid cursor',
                    'Root'    => [],
                ], 400);
            }

            $root = $this->AmberIotProductionModel->getProductionRuns([
                'plant_scopes'      => $plantScopes,
                'is_active'         => $isActive,
                'start'             => $isActive ? null : $start,
                'end'               => $isActive ? null : $end,
                'machine_group_id'  => $this->input->get('machine_group_id'),
                'status'            => $this->input->get('status'),
                'limit'             => $limit,
                'offset'            => $cursor,
            ]);

            if (empty($root['runs'])) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'No record found',
                    'Root'    => $root,
                ], 200);
            }

            return $this->response([
                'status'  => 'success',
                'message' => 'Production runs fetched successfully',
                'Root'    => $root,
            ], 200);
        } catch (Throwable $e) {
            return $this->response([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'Root'    => [],
            ], 500);
        }
    }
    // end
}
