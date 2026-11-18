<?php
//@kiran@25042025 - Feature - 382122 - Route card view button in DFOS phone app - API
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ExternalReportApiController extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->library('authorizationcheck');
    }
    
    public function listReport_get(){
        try
        {
            $input = $this->input->get();
            $requiredFields = [
                'user_id',
                'module_id'
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields, 'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            //Validate Header Auth Token
            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $this->db->select('report_id,report_title,report_url,is_display_in_new_tab,created_at');
            $this->db->where("company_id", $decodedToken->company_id);
            $this->db->where("module_id !=", 0);
            $this->db->where("module_id", $input['module_id']);
            $this->db->where("deleted_at", "0000-00-00 00:00:00"); //@mitesh@01092026#HideSoftDeletedExternalReports
            $res = $this->db->get("tbl_external_reports");
            $external_reports = $res->result();
            
            if(empty($external_reports)) {
                $response = [
                    'status' => 'error',
                    'message' => 'There are no external reports available.'
                ];
                $this->response($response, 404);
            }

            $data = [];

            $user_id_encrypted = $this->Sitefunction->encrypt($input['user_id']);

            foreach($external_reports as $row)
            {   
                if ($row->is_display_in_new_tab == 2):
                    $row->report_url = site_url() . "admin/bold-report/view?reporturl=" . urlencode($row->report_url);
                endif;

                // Check if '?' is already in the URL
                $separator = strpos($row->report_url, '?') !== false ? '&' : '?';
                $row->report_url .= $separator . 'login-userid=' . $user_id_encrypted;
                //end
                
                $data[] = $row;
            }
            
            $response = [
                'status' => 'success',
                'message' => 'External reports listed successfully',
                'Root' => $data
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage() //$e->getLine()
            ];
            $this->response($error, 500);
        }
    }
}
?>