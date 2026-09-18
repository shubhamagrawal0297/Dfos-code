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
        // show all php errors & warnings for debugging (remove in production)
        // error_reporting(E_ALL);
        // ini_set('display_errors', 1);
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

        // @Nilesh@28052026##machine production data api
    public function machineProductionData_get(){
        try {

            $machine_id = $this->input->get("machine_id");
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");

            if(empty($machine_id)){
                $response = [
                    'status' => 'error',
                    'message' => 'Machine id is required'
                ];
                $this->response($response, 400);
            }

            if($fromdate && $todate){
                $fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
            }else{
                $fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
            }

            $get_tablename = $this->getMachineTableName($machine_id);
            if(empty($get_tablename)){
                $response = [
                    'status' => 'error',
                    'message' => 'Oee Partitioned Data table not found for this machine'
                ];
                $this->response($response, 404);
            }

            // database query to get machine production data
            $rejectionSql = "SELECT dt.resource_id, dt.model_id, SUM(dt.rejection_quantity) AS rejection_quantity, SUM(dt.rejection_weight) AS rejection_weight, GROUP_CONCAT(DISTINCT rm.reason) AS rejection_reason, GROUP_CONCAT(DISTINCT sm.master_name) AS station_master, SUM(CASE WHEN dt.reason_id = 123456 THEN dt.rejection_quantity ELSE 0 END) AS rework_trial_qty FROM tbl_up_down_time_reason dt LEFT JOIN tbl_reason_master rm ON rm.id = dt.reason_id LEFT JOIN tbl_station_master sm ON sm.id = dt.station_master_id WHERE dt.deleted_at = '0000-00-00 00:00:00' AND dt.resource_id = ".$machine_id." AND dt.reason_date BETWEEN '".$fromdate."' AND '".$todate."' GROUP BY dt.resource_id, dt.model_id";

            $sql = "SELECT p.machine_id, p.machine_name, p.model_id, IF(p.model_name IS NULL OR p.model_name = '', 'No Plan', p.model_name) AS model_name, SUM(p.actual_production) AS actual_production, SUM(p.plan_production) AS plan_production, SUM(p.downtime) AS downtime, MIN(p.starttime_working) AS fromdate, MAX(p.endtime_working) AS todate, COALESCE(r.rejection_quantity, 0) AS rejection_qty, COALESCE(r.rejection_weight, 0) AS rejection_weight, COALESCE(r.rejection_reason, '') AS rejection_reason, COALESCE(r.station_master, '') AS station_master, COALESCE(r.rework_trial_qty, 0) AS rework_trial_qty FROM ".$get_tablename." p LEFT JOIN (".$rejectionSql.") AS r ON r.resource_id = p.machine_id AND r.model_id = p.model_id WHERE p.machine_id = ".$machine_id." AND p.shift_date BETWEEN '".$fromdate."' AND '".$todate."' GROUP BY p.model_id";

            $result = $this->db->query($sql)->result() ?? array();
            // echo $this->db->last_query();exit;
            if(empty($result)) {
                $response = [
                    'status' => 'error',
                    'message' => 'No production data found for the specified machine and date range'
                ];
                $this->response($response, 404);
            }

            $total_sql = "SELECT machine_id, machine_name, GROUP_CONCAT(DISTINCT model_id ORDER BY model_id SEPARATOR ',') AS model_id, GROUP_CONCAT(DISTINCT model_name ORDER BY model_name SEPARATOR ',') AS model_name, SUM(actual_production) AS actual_production, SUM(plan_production) AS plan_production, SUM(downtime) AS downtime, MIN(fromdate) AS fromdate, MAX(todate) AS todate, SUM(rejection_qty) AS rejection_qty, SUM(rejection_weight) AS rejection_weight, GROUP_CONCAT(DISTINCT rejection_reason SEPARATOR ',') AS rejection_reason, GROUP_CONCAT(DISTINCT station_master SEPARATOR ',') AS station_master, SUM(rework_trial_qty) AS rework_trial_qty FROM (SELECT p.machine_id, p.machine_name, p.model_id, IF(p.model_name IS NULL OR p.model_name = '', 'No Plan', p.model_name) AS model_name, SUM(p.actual_production) AS actual_production, SUM(p.plan_production) AS plan_production, SUM(p.downtime) AS downtime, MIN(p.starttime_working) AS fromdate, MAX(p.endtime_working) AS todate, COALESCE(r.rejection_quantity, 0) AS rejection_qty, COALESCE(r.rejection_weight, 0) AS rejection_weight, COALESCE(r.rejection_reason, '') AS rejection_reason, COALESCE(r.station_master, '') AS station_master, COALESCE(r.rework_trial_qty, 0) AS rework_trial_qty FROM ".$get_tablename." p LEFT JOIN (".$rejectionSql.") AS r ON r.resource_id = p.machine_id AND r.model_id = p.model_id WHERE p.machine_id = ".$machine_id." AND p.shift_date BETWEEN '".$fromdate."' AND '".$todate."' GROUP BY p.model_id) AS total_data GROUP BY machine_id, machine_name";

            $total_results = $this->db->query($total_sql)->row() ?? array();

            $data = ['result' => $result,'total_results'=>$total_results];

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);
        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    // @Nilesh@28052026##function to get machine table name
    private function getMachineTableName($machine_id){
        $tablename = "";
        $checkTableExists = $this->db->query("SELECT la.location_id,la.location_name,md.module_id,md.company_id,CONCAT('tbl_oee_partitioned_',md.module_id) AS partitioned_table FROM machine_maps m JOIN modules AS md ON md.module_id = m.module_id JOIN locations AS la ON m.location_id = la.location_id WHERE m.location_id = ".$machine_id." AND md.module_status = 0 AND md.module_type = 'things_connect_performance' AND m.deleted_at = '0000-00-00 00:00:00'  ORDER BY m.machine_order ASC")->result() ?? "";
        // echo $this->db->last_query();exit;
        if(!empty($checkTableExists)){
            foreach ($checkTableExists as $tkey => $tvalue) {
                if($this->db->table_exists($tvalue->partitioned_table)){
                    $tablename = $tvalue->partitioned_table;
                    break;  
                }
            }
        }
        return $tablename;
    }

    // @Nilesh@02062026##-function to get service ticket data for bot api
    public function getServiceTicketDataForBot_get(){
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
            $ticket_id = $this->input->get("ticket_id");
            
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");
          

            if(!empty($fromdate) && !empty($todate)){
                $fromdate_has_time = preg_match('/\d{1,2}:\d{2}/', $fromdate);
                $todate_has_time = preg_match('/\d{1,2}:\d{2}/', $todate);
                $fromdate = $fromdate_has_time ? date("Y-m-d H:i:s", strtotime($fromdate)) : date("Y-m-d 00:00:00", strtotime($fromdate));
                $todate = $todate_has_time ? date("Y-m-d H:i:s", strtotime($todate)) : date("Y-m-d 23:59:59", strtotime($todate));
            }else{
                $fromdate = date("Y-m-d 00:00:00");
                $todate = date("Y-m-d 23:59:59");
            }

            $ticket_check = "";
            if(!empty($ticket_id)){
                $ticket_check = " AND st.id = ".$this->db->escape($ticket_id);
            }

            // 2. Data Retrieval
            // Logic: Fetches all service tickets with corresponding display status in selected date range.
            $raw_sql = "SELECT st.id AS ticket_id,st.service_ticket_no,st.module_id,IFNULL(m.module_name, 'Other') AS module_name,IFNULL(m.module_department, 0) AS module_department,st.service_subject,st.service_type,st.service_remark,st.service_image,st.user_id,st.user_name,IFNULL(CONCAT(ur.firstname, ' ', ur.lastname), st.user_name) AS raised_by,ur.email AS raised_by_email,ur.company_id,co.company_name,st.contact_number,st.status AS status_id,CASE WHEN st.status = 1 AND st.is_escalation_send = 1 THEN 'Escalated' WHEN st.status = 1 AND st.is_escalation_send = 0 AND st.reopen_description IS NOT NULL THEN 'Reopened' WHEN st.status = 1 AND st.is_escalation_send = 0 AND st.reopen_description IS NULL THEN 'Pending' WHEN st.status IN (2, 3, 4) THEN 'Closed' ELSE '' END AS status_name,CASE WHEN st.status = 1 AND st.is_escalation_send = 1 THEN 'escalated' WHEN st.status = 1 AND st.is_escalation_send = 0 AND st.reopen_description IS NOT NULL THEN 'reopened' WHEN st.status = 1 AND st.is_escalation_send = 0 AND st.reopen_description IS NULL THEN 'pending' WHEN st.status IN (2, 3, 4) THEN 'closed' ELSE '' END AS status_key,st.is_escalation_send,st.closed_by AS closed_by_id,IFNULL(CONCAT(cu.firstname, ' ', cu.lastname), '') AS closed_by,st.closed_remark,st.closed_at,st.issue_related_to,st.issue_attachment,st.service_severity,st.service_category,st.reopen_description,st.reopen_images,st.reopen_created_at,st.rating,st.feedback_description,st.feedback_date,st.created_at,st.updated_at FROM service_tickets AS st LEFT JOIN users AS ur ON ur.user_id = st.user_id LEFT JOIN users AS cu ON cu.user_id = st.closed_by LEFT JOIN modules AS m ON m.module_id = st.module_id LEFT JOIN companies AS co ON co.company_id = ur.company_id WHERE st.deleted_at IS NULL AND (st.created_at BETWEEN ".$this->db->escape($fromdate)." AND ".$this->db->escape($todate)." OR st.updated_at BETWEEN ".$this->db->escape($fromdate)." AND ".$this->db->escape($todate).") ".$ticket_check." ORDER BY st.updated_at DESC";

            $query = $this->db->query($raw_sql);

            // echo $this->db->last_query();exit;

            // 3. Result Validation
            if (!$query || $query->num_rows() === 0) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'No record found',
                    'Root'    => []
                ], 200);
            }

            $result = $query->result();

            foreach($result as $key => $value){
                $ticket_id = $value->ticket_id;
                $service_image = $value->service_image;
                $issue_attachment = $value->issue_attachment;
                $reopen_images = $value->reopen_images;

                if(!empty($service_image)){
                    $service_image_array = explode(",", $service_image);
                    $service_image_urls = [];
                    foreach($service_image_array as $svalue){
                        $svalue = trim($svalue);
                        if(!empty($svalue)){
                            $service_image_urls[] = site_url() . "uploads/service_images/" . $svalue;
                        }
                    }
                    $result[$key]->service_image = $service_image_urls;
                }else{
                    $result[$key]->service_image = [];
                }

                $result[$key]->issue_attachment = !empty($issue_attachment) ? site_url() . "uploads/closure_attachment/" . $issue_attachment : "";

                if(!empty($reopen_images)){
                    $reopen_images_array = explode(",",$reopen_images);
                    foreach($reopen_images_array as $rkey => $rvalue){
                        $reopen_images_array[$rkey] = !empty($rvalue) ? site_url() . "uploads/service_images/" . trim($rvalue) : "";
                    }
                    $result[$key]->reopen_images = $reopen_images_array;
                }else{
                    $result[$key]->reopen_images = [];
                }

                $result[$key]->service_ticket_history = $this->get_service_ticket_history($value->ticket_id);
            }

            // 4. Success Response
            $this->response([
                'status'  => 'success',
                'message' => 'Records listed successfully',
                'fromdate' => $fromdate,
                'todate'   => $todate,
                'Root'    => $result
            ], 200);
        }catch (Exception $e) {
            // Log the error for debugging
            // log_message('error', 'API Error in getServiceTicketDataForBot: ' . $e->getMessage());

            // 5. Catch-all Error Response
            $this->response([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'Root'    => []
            ], 500);
        }
    }
   
        // @Nilesh@02062026##function to get service ticket history
        private function get_service_ticket_history($ticket_id){
            $history_sql = "SELECT sth.* FROM service_ticket_history AS sth WHERE sth.tickets_id = ".$ticket_id." ORDER BY sth.id ASC";

            $history_query = $this->db->query($history_sql);

            if($history_query && $history_query->num_rows() > 0){
                $result = $history_query->result();
                foreach($result as $key => $value){

                    $result[$key]->ticket_status = $value->ticket_status == 1 ? "Reopened" : "Closed";
                    $reopen_images = $value->reopen_images;
                    $close_images = $value->close_images;
                    if(!empty($reopen_images)){
                        $reopen_images_array = explode(",", $reopen_images);
                        foreach($reopen_images_array as $rkey => $rvalue){
                            $reopen_images_array[$rkey] = !empty($rvalue) ? site_url() . "uploads/service_images/" . trim($rvalue) : "";
                        }
                        $result[$key]->reopen_images = $reopen_images_array;
                    }else{
                        $result[$key]->reopen_images = [];
                    }

                    $result[$key]->close_images = !empty($close_images) ? site_url() . "uploads/closure_attachment/" . $close_images : "";
                }
                return $result;
            }
            return [];
        }
        // end@Nilesh

        // @Nilesh@18082026## - api for module wise submission data
        public function moduleSubmissionData_get(){
            try 
            {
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
                // Logic: Fetches all module wise submission data
                $raw_sql = "SELECT m.module_id AS module_id,m.module_name AS module_name,COALESCE(m.module_department, 0) AS module_department,co.company_id AS company_id,co.company_name AS company_name,COUNT(aud.fvf_main_audit_id) AS total_submission,MAX(aud.created_at) AS last_date_of_submission,m.module_status AS module_status,case when aud.site_id != 0 then s.site_id ELSE 0 END AS site_id,case when aud.site_id != 0 then s.site_name ELSE 0 END AS site_name FROM modules AS m JOIN companies AS co ON co.company_id = m.company_id AND co.deleted_at = 0 JOIN form_via_form_main_audits AS aud ON aud.module_id = m.module_id AND aud.deleted_at = 0 left JOIN sites AS s ON s.deleted_at = 0 AND s.site_id = aud.site_id WHERE m.module_type = 'form_via_form' AND m.deleted_at = 0 GROUP BY m.module_id, m.module_name, co.company_id, co.company_name, m.module_status";
            
                $query = $this->db->query($raw_sql);

                // echo $this->db->last_query();exit;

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
                return $this->response([
                    'status'  => 'error',
                    'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                    'Root'    => []
                ], 500);
            }
        }
        // end@Nilesh@18082026## - api for module wise submission data
        // @Nilesh@18082026## - api for module wise user submission data
        public function moduleUserSubmissionData_get(){
            try 
            {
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

                $fromdate = $this->input->get("fromdate");
                $todate = $this->input->get("todate");
              
                if(!empty($fromdate) && !empty($todate)){
                    $fromdate_has_time = preg_match('/\d{1,2}:\d{2}/', $fromdate);
                    $todate_has_time = preg_match('/\d{1,2}:\d{2}/', $todate);
                    $fromdate = $fromdate_has_time ? date("Y-m-d H:i:s", strtotime($fromdate)) : date("Y-m-d 00:00:00", strtotime($fromdate));
                    $todate = $todate_has_time ? date("Y-m-d H:i:s", strtotime($todate)) : date("Y-m-d 23:59:59", strtotime($todate));

                }else{
                    $fromdate = date("Y-m-d 00:00:00");
                    $todate = date("Y-m-d 23:59:59");
                }

                // 2. Data Retrieval
                // Logic: Fetches all module wise submission data
                $raw_sql = "WITH u1 AS (WITH cte1 AS (SELECT t1.company_id, t1.company_name, t2.module_id, t2.module_name, t2.module_type,COALESCE(t2.module_department, 0) AS module_department FROM companies t1 LEFT JOIN modules t2 ON t1.company_id = t2.company_id AND t2.module_status = 0 AND t2.module_type = 'form_via_form' AND t2.deleted_at = 0 WHERE t1.company_status = 0 AND t1.deleted_at = 0),cte2 AS (SELECT t3.company_id, t3.user_id, t3.user_modules, CONCAT(firstname, ' ', lastname) un,t3.email FROM users t3 WHERE t3.user_status = 0 AND t3.deleted_at = 0 AND email NOT LIKE '%@dfos.ai' AND email NOT LIKE '%@designx.in' AND t3.user_modules IS NOT NULL AND t3.user_modules <> '')SELECT c1.company_id, c1.company_name, c1.module_id, c1.module_name, c1.module_type AS type_of_module,COALESCE(c1.module_department, 0) AS module_department,c2.user_id, un user_name, c2.email FROM cte1 c1 LEFT JOIN cte2 c2 ON c1.company_id = c2.company_id AND FIND_IN_SET(c1.module_id, c2.user_modules) > 0),u2 AS (SELECT DATE_FORMAT(t4.created_at, '%Y-%m') mon,t5.company_id,t4.module_id,t4.user_id,COUNT(DISTINCT t4.fvf_main_audit_id) ts,SUM(CASE WHEN t4.is_secondary_audit = 0 THEN 1 ELSE 0 END) main_form_count,SUM(CASE WHEN t4.is_secondary_audit = 1 THEN 1 ELSE 0 END) secondary_form_count FROM form_via_form_main_audits t4 LEFT JOIN form_via_form_main_forms t5 ON t4.fvf_main_form_id = t5.fvf_main_form_id  AND t5.deleted_at = 0 WHERE t4.deleted_at = 0 AND t4.created_at >= '".$fromdate."' AND t4.created_at <= '".$todate."' GROUP BY 1, 2, 3, 4)SELECT u1.*, mon sub_month,IFNULL(ts, 0) no_of_audits_done,IFNULL(main_form_count, 0) audits_in_main_form,IFNULL(secondary_form_count, 0) audits_in_secondary_form FROM u1 LEFT JOIN u2 ON u1.company_id = u2.company_id AND u1.module_id = u2.module_id AND u1.user_id = u2.user_id ORDER BY u1.company_id, u1.module_id, u1.user_id";
            
                $query = $this->db->query($raw_sql);

                // echo $this->db->last_query();exit;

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
                return $this->response([
                    'status'  => 'error',
                    'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                    'Root'    => []
                ], 500);
            }
        }
        // end@Nilesh@18082026## - api for module wise user submission data
    }
