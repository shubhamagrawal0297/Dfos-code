<?php
/**
 * OpenApiController
 * * Handles external analytics requests for Hero & Minda.
 * * @Nilesh
 * * @27-04-2026
 */

if (! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class OpenApiController extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Load required resources
        $this->load->model('Sitefunction');
    }

    /**
     * @Nilesh@27042026
     * Get analytics of submissions for specific modules.
     * * GET: /OpenApiController/processSubmissionData
    */
    public function processSubmissionData_get()
    {
        try {
            // 1. Authorization Check
            $static_token = $this->Sitefunction->getSecretApiKey();
            $headers = $this->input->request_headers();
            $auth_header = $headers['Authorization'] ?? $headers['authorization'] ?? "";

            if (empty($auth_header)) {
                return $this->response([
                    'status'  => 'header request failed',
                    'message' => 'Authorization header is missing',
                    'Root'    => []
                ], 200);
            }

            if ($auth_header !== $static_token) {
                return $this->response([
                    'status'  => 'invalid',
                    'message' => 'Unauthorized access or session expired',
                    'Root'    => []
                ], 200);
            }

            // 2. Data Retrieval
            // Logic: Fetches submission counts and site details grouped by module
            $raw_sql = "SELECT m.module_id,m.module_name,co.company_id,co.company_name,COUNT(aud.fvf_main_audit_id) AS total_submission,MAX(aud.created_at) AS last_date_of_submission,m.module_status,CASE WHEN aud.site_id != 0 THEN s.site_id ELSE 0 END AS site_id,CASE WHEN aud.site_id != 0 THEN s.site_name ELSE '0' END AS site_name FROM modules AS m JOIN companies AS co ON co.company_id = m.company_id AND co.deleted_at = 0 JOIN form_via_form_main_audits AS aud ON aud.module_id = m.module_id AND aud.deleted_at = 0 LEFT JOIN sites AS s ON s.deleted_at = 0 AND s.site_id = aud.site_id WHERE m.module_type = 'form_via_form' AND m.deleted_at = 0 GROUP BY m.module_id, m.module_name, co.company_id, co.company_name, m.module_status";

            $query = $this->db->query($raw_sql);

            // 3. Result Validation
            if (!$query || $query->num_rows() === 0) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'No record found',
                    'Root'    => []
                ], 200);
            }

            $result = $query->result();

            // 4. Success Response
            $this->response([
                'status'  => 'success',
                'message' => 'Records listed successfully',
                'Root'    => $result
            ], 200);
        }catch (Exception $e) {
            // Log the error for debugging
            // log_message('error', 'API Error in processSubmissionData_get: ' . $e->getMessage());

            // 5. Catch-all Error Response
            $this->response([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'Root'    => []
            ], 500);
        }
    }

    /**
     * @Nilesh@27042026
     * Get analytics of Iot Planning for specific Machine.
     * * GET: /OpenApiController/IotPlanningData
    */
    public function IotPlanningData_get()
    {
        try {
            // 1. Authorization Check
            $static_token = $this->Sitefunction->getSecretApiKey();
            $headers = $this->input->request_headers();
            $auth_header = $headers['Authorization'] ?? $headers['authorization'] ?? "";

            if (empty($auth_header)) {
                return $this->response([
                    'status'  => 'header request failed',
                    'message' => 'Authorization header is missing',
                    'Root'    => []
                ], 200);
            }

            if ($auth_header !== $static_token) {
                return $this->response([
                    'status'  => 'invalid',
                    'message' => 'Unauthorized access or session expired',
                    'Root'    => []
                ], 200);
            }

            // 2. Data Retrieval
            // Logic: Fetches submission counts and Planning details grouped by Machine
            // $raw_sql = "SELECT m.module_id AS module_id,m.module_name AS module_name,co.company_id AS company_id,co.company_name AS company_name,l.location_id AS machine_id,l.location_name AS machine_name,m.module_type AS module_type, CASE WHEN l.planning_required_status = 1 THEN MAX(tbl.end_date) WHEN l.planning_required_status = 0 THEN CONVERT_TZ(NOW(), '+00:00', '+05:30') ELSE NULL END AS last_production_planning_done_date FROM modules AS m JOIN companies AS co ON co.company_id = m.company_id AND co.deleted_at = 0 AND m.deleted_at = 0 JOIN machine_maps AS mm ON mm.module_id = m.module_id AND mm.deleted_at = 0 AND m.deleted_at = 0 JOIN locations AS l ON l.location_id = mm.location_id AND l.deleted_at = 0 AND mm.deleted_at = 0 JOIN tbl_production_planning AS tbl ON tbl.location_id = mm.location_id AND tbl.deleted_at = 0 AND mm.deleted_at = 0 WHERE l.location_status = 1 AND m.deleted_at = 0 AND m.module_type IN ('things_connect_performance', 'audit') GROUP BY l.location_id";

            // Step 1: Get all machine IDs
            $machines = $this->db->query("
                SELECT DISTINCT l.location_id
                FROM modules m
                JOIN machine_maps AS mm ON mm.module_id = m.module_id AND mm.deleted_at = 0
                JOIN locations AS l ON l.location_id = mm.location_id AND l.deleted_at = 0
                WHERE l.location_status = 1 AND m.deleted_at = 0
            ")->result();

            // Step 2: Build UNION ALL dynamically
            $unions = [];
            foreach ($machines as $row) {
                $id = (int) $row->location_id;
                $tableName = "plc_floattable_{$id}";
                if($this->db->table_exists($tableName)) {
                    $unions[] = "SELECT {$id} AS machine_id, MAX(created_at) AS last_data_received_on_the_machine_date FROM {$tableName}";
                } else {
                    // If the table doesn't exist, we can still include a placeholder to maintain the structure
                    $unions[] = "SELECT {$id} AS machine_id, NULL AS last_data_received_on_the_machine_date";
                }
            }

            $unionSql = implode(" UNION ALL ", $unions);

            // Step 3: Use as subquery
            $sql = "
                SELECT
                    m.module_id, m.module_name,
                    co.company_id, co.company_name,
                    l.location_id AS machine_id, l.location_name AS machine_name,
                    m.module_type,
                    plc.last_data_received_on_the_machine_date,
                    CASE WHEN l.planning_required_status = 1 THEN MAX(tbl.end_date) WHEN l.planning_required_status = 0 THEN CONVERT_TZ(NOW(), '+00:00', '+05:30') ELSE NULL END AS last_production_planning_done_date
                FROM modules m
                JOIN companies co ON co.company_id = m.company_id AND co.deleted_at = 0
                JOIN machine_maps mm ON mm.module_id = m.module_id AND mm.deleted_at = 0
                JOIN locations l ON l.location_id = mm.location_id AND l.deleted_at = 0
                JOIN tbl_production_planning AS tbl ON tbl.location_id = mm.location_id AND tbl.deleted_at = 0 AND mm.deleted_at = 0
                JOIN ({$unionSql}) AS plc ON plc.machine_id = l.location_id
                WHERE l.location_status = 1 AND m.deleted_at = 0
                AND m.module_type IN ('things_connect_performance', 'audit') 
                GROUP BY l.location_id 
                ORDER BY l.location_id ASC
            ";
            
            $query = $this->db->query($sql);

            // 3. Result Validation
            if (!$query || $query->num_rows() === 0) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'No record found',
                    'Root'    => []
                ], 200);
            }

            $result = $query->result();

            // 4. Success Response
            $this->response([
                'status'  => 'success',
                'message' => 'Records listed successfully',
                'Root'    => $result
            ], 200);
        }catch (Exception $e) {
            // Log the error for debugging
            // log_message('error', 'API Error in IotPlanningData : ' . $e->getMessage());

            // 5. Catch-all Error Response
            $this->response([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'Root'    => []
            ], 500);
        }
    }
    // end@Nilesh
    
}
?>