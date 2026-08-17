<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class CountApiController extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $this->load->model("ChecksheetAuditTaskModel");
        $this->load->model("FormViaFormTaskModel");
        $this->load->model("FormViaFormDashboardModel");
        $techfiles = array();
    }

    public function countDataTaskPending_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $module_type = $this->input->get("module_type");

        if(!$user_id || !$module_id || !$module_type){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $audit_taskcount = "0";
        $formvia_taskcount = "0";
        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"module_type"=>$module_type);
        if($module_type == "audit"){
            $audit_taskcount = $this->ChecksheetAuditTaskModel->getAuditPendingTaskCount($array_arg);
        }
        if($module_type == "form_via_form"){
            //get all pending task count #vipin@10Oct2023
            $pend_arg = (object) array("module_id"=>$module_id,"user_id"=>$user_id,"filter_status"=>1);
            $pend_arg->is_totaltask = 1;
            $formvia_taskcount_main = $this->FormViaFormTaskModel->getMainformTaskListApi($pend_arg);
            $formvia_taskcount_main = empty($formvia_taskcount_main) ? '0':$formvia_taskcount_main;
            $formvia_taskcount_sub = $this->FormViaFormTaskModel->getSubformTaskListApi($pend_arg);
            $formvia_taskcount_sub = empty($formvia_taskcount_sub) ? '0':$formvia_taskcount_sub;
            
            $formvia_taskcount = $formvia_taskcount_main + $formvia_taskcount_sub;

            //@kiran@18102023 - Datatype issue resolved
            $formvia_taskcount = strval($formvia_taskcount);


            // $formvia_taskcount = $this->FormViaFormTaskModel->getAuditPendingTaskCount($array_arg);
        }

        $data_return = array("fvf_task_count"=>$formvia_taskcount,"audit_taskcount"=>$audit_taskcount);

        $status = "success";
        $message = "Listed Succesfully.";
        $techfiles = (object) $data_return;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function fvfCounts_get(){

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if(!$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        if($module_id){

            $is_admin = 0;
            if($decodedToken->user_role == 5):
                $is_admin = 1;
            endif;

            $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"is_admin"=>$is_admin);

            $total_submission = $this->FormViaFormDashboardModel->countApiTotalAudit($array_arg);

            $total_task = $this->FormViaFormDashboardModel->countApiTask($array_arg);

            $array_arg['task_type'] = "closed";
            $total_task_closed = $this->FormViaFormDashboardModel->countApiTask($array_arg);

            $array_arg['task_type'] = "open";
            $total_task_open = $this->FormViaFormDashboardModel->countApiTask($array_arg);

            $array_arg['task_type'] = "";
            $array_arg['is_admin'] = 0;
            $total_task_byme = $this->FormViaFormDashboardModel->countApiTask($array_arg);

            $array_arg['taskto'] = "tome";
            $array_arg['is_admin'] = 1;
            $total_task_tome = $this->FormViaFormDashboardModel->countApiTask($array_arg);

        } else {

            $arg_count = array("user_id"=>$user_id,"module_id"=>null,"is_admin"=>0,"task_type"=>"open","taskto"=>"tome");
            $total_app_pendig_count = $this->FormViaFormDashboardModel->countApiTask($arg_count);

            $total_submission = 0;
            $total_task = 0;
            $total_task_closed = 0;
            $total_task_open = 0;
            $total_task_byme = 0;
            $total_task_tome = 0;

        }
        
        $data_return = array(
            "total_submission"=>$total_submission,
            "total_task"=>$total_task,
            "total_task_closed"=>$total_task_closed,
            "total_task_open"=>$total_task_open,
            "total_task_byme"=>$total_task_byme,
            "total_task_tome"=>$total_task_tome,
            "total_app_pendig_count"=>$total_app_pendig_count ? $total_app_pendig_count : 0
        );

        $status = "success";
        $message = "Listed Succesfully.";
        $techfiles = (object) $data_return;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>