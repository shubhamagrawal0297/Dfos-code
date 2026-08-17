<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class DashboardApiController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model("DashboardApiModel");
        $techfiles = array();
    }

    public function dashboardapi_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));

        $fromdate = trim($this->input->get("fromdate"));
        $todate = trim($this->input->get("todate"));

        if($user_id && $module_id)
        {
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (!empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $decodedToken->module_id = $module_id;
                    $decodedToken->fromdate = $fromdate;
                    $decodedToken->todate = $todate;

                    $decodedToken->conditionfield = "task_responsibility_id";
                    $task_tome = $this->DashboardApiModel->getDashboardTaskDataCount($decodedToken);
                    $decodedToken->conditionfield = "user_id";
                    $task_byme = $this->DashboardApiModel->getDashboardTaskDataCount($decodedToken);
                    
                    $checksheet_wise_audit = $this->DashboardApiModel->getChecksheetWiseAuditCount($decodedToken);
                    
                    $data = array(
                        "task_tome"=>$task_tome,
                        "task_byme"=>$task_byme,
                        "checksheet_wise_audit"=>$checksheet_wise_audit,
                    );

                    $status = "success";
                    $message = "Record listed";
                    $techfiles = $data;
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>