<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ScheduleController extends REST_Controller {

    protected $table_schedules = "schedules";

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('ChecksheetModel');
        $this->load->model('ScheduleModel');
        $techfiles = array();
    }

    public function scheduleList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        $company_id = trim($this->input->get("company_id"));
        $date = trim($this->input->get("date"));
        
        if(!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = !empty($headers['Authorization'])?$headers['Authorization']:$headers['authorization'];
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

        if(!$date){
            $date = date("Y-m-d");
        }

        $decodedToken->date = $date;
        if($module_id){
            $decodedToken->module_id = $module_id;    
        }
        if($company_id){
            $decodedToken->company_id = $company_id;    
        }
        $schedule_data = $this->ScheduleModel->getScheduleListOfMonth($decodedToken);
        
        if(count($schedule_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $schedule_data;

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function todayScheduleList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $date = trim($this->input->get("date"));
        $module_id = trim($this->input->get("module_id"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $status = "error";
                    $message = "Record not found";
                    $techfiles = array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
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