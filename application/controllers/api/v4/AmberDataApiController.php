<?php
/**
 * AmberDataApiController
 * External partner APIs for Amber integration.
 * Isolated auth/config from OpenApiController and other integrations.
 */

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class AmberDataApiController extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->config->load('amber_data_api', true);
        $this->load->model('AmberDataApiModel');
        $this->load->library('AmberToken', null, 'amberToken');
    }

    /**
     * POST /api/v4/amber/authenticate
     * Body: { "client_id": "...", "client_secret": "..." }
     */
    public function authenticate_post()
    {
        try {
            $payload = json_decode($this->input->raw_input_stream, true);
            if (!is_array($payload)) {
                $payload = [];
            }

            $clientId     = trim((string) ($payload['client_id'] ?? $this->post('client_id')));
            $clientSecret = trim((string) ($payload['client_secret'] ?? $this->post('client_secret')));

            if ($clientId === '' || $clientSecret === '') {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'client_id and client_secret are required',
                    'Root'    => [],
                ], 400);
            }

            if (!$this->amberToken->validateClientCredentials($clientId, $clientSecret)) {
                return $this->response([
                    'status'  => 'invalid',
                    'message' => 'Invalid client credentials',
                    'Root'    => [],
                ], 401);
            }

            $tokenData = $this->amberToken->generateToken($clientId);

            return $this->response([
                'status'  => 'success',
                'message' => 'Token generated successfully',
                'Root'    => $tokenData,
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
     * GET /api/v4/amber/master-data
     */
    public function masterData_get()
    {
        if (!$this->isAuthorized()) {
            return;
        }

        try {
            $data = $this->AmberDataApiModel->getMasterHierarchy();

            if (empty($data)) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'No record found',
                    'Root'    => [],
                ], 200);
            }

            return $this->response([
                'status'  => 'success',
                'message' => 'Records listed successfully',
                'Root'    => $data,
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
     * GET /api/v4/amber/machine/latest-data?machine_id=
     */
    public function latestData_get()
    {
        if (!$this->isAuthorized()) {
            return;
        }

        try {
            $machineId = (int) $this->input->get('machine_id');
            if ($machineId <= 0) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'machine_id is required',
                    'Root'    => [],
                ], 400);
            }

            $result = $this->AmberDataApiModel->getLatestMachineData($machineId);
            if (isset($result['error'])) {
                return $this->response([
                    'status'  => 'error',
                    'message' => $result['error'],
                    'Root'    => [],
                ], 404);
            }

            return $this->response([
                'status'  => 'success',
                'message' => 'Latest data fetched successfully',
                'Root'    => $result,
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
     * GET /api/v4/amber/machine/history-data?machine_id=&fromdate=&todate=&page=&limit=
     */
    public function historyData_get()
    {
        if (!$this->isAuthorized()) {
            return;
        }

        try {
            $machineId = (int) $this->input->get('machine_id');
            $fromDate  = trim((string) $this->input->get('fromdate'));
            $toDate    = trim((string) $this->input->get('todate'));
            $page      = (int) $this->input->get('page');
            $limit     = $this->input->get('limit');

            if ($machineId <= 0) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'machine_id is required',
                    'Root'    => [],
                ], 400);
            }

            if ($fromDate === '' || $toDate === '') {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'fromdate and todate are required (YYYY-MM-DD)',
                    'Root'    => [],
                ], 400);
            }

            $result = $this->AmberDataApiModel->getHistoryMachineData(
                $machineId,
                $fromDate,
                $toDate,
                $page > 0 ? $page : 1,
                $limit
            );

            if (isset($result['error'])) {
                return $this->response([
                    'status'  => 'error',
                    'message' => $result['error'],
                    'Root'    => [],
                ], 400);
            }

            return $this->response([
                'status'  => 'success',
                'message' => 'History data fetched successfully',
                'Root'    => $result,
            ], 200);
        } catch (Exception $e) {
            return $this->response([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'Root'    => [],
            ], 500);
        }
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
}
