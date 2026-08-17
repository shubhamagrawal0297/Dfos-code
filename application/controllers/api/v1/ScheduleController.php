<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ScheduleController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('ChecksheetModel');
        $this->load->model('Sitefunction');
        $this->load->model('ScheduleModel');
        $techfiles = array();
	}

	public function scheduleList_get()
	{
		$user_id = trim($this->input->get("user_id"));
		$date = trim($this->input->get("date"));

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
                	if($date ==''){
                		$date = date("Y-m-d");
                	}

                    $array_arg = array("date"=>$date,"user_id"=>$user_id);
                    $schedule_data = $this->ScheduleModel->ScheduleListApi($array_arg);
                    
                    if(isset($schedule_data) && $schedule_data !='false' && !empty($schedule_data))
                    {
                        $data = array();

                        foreach ($schedule_data as $key => $value) {

                            $status_audit = "";

                            $pass_argument = array("schedule_id"=>$value->schedule_id,"date"=>$date,"frequency"=>$value->frequency,"schedule_date"=>$value->schedule_date,'schedule_type'=>$value->schedule_type,'user_id'=>$user_id);

                            $status_audit = $this->ScheduleModel->checkAuditSubmitedForSchedule($pass_argument);

                            if($status_audit !=''){
                                $schedule_audit_status = "Completed";
                            }else if($status_audit == "" && $date == date("Y-m-d")){
                                $schedule_audit_status = "Pending";
                            }else if($status_audit == "" && $date > date("Y-m-d")){
                                $schedule_audit_status = "Pending";
                            }else{
                                $schedule_audit_status = "Skip";
                            }

                            $value->schedule_audit_status = $schedule_audit_status;

                            $data[] = $value;
                        }

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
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

    public function scheduleAuditStatusList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $date = trim($this->input->get("date"));
        
        if(isset($user_id) && $user_id !='' && $date !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                //$decodedToken = $this->Sitefunction->getIdWiseData("users","user_id",$user_id);

                if($decodedToken != false) 
                {
                    $date_end = date("d",strtotime($date));
                    $data_date_array = array();

                    // List of all loop
                    for($i = 1; $i <= $date_end; $i++){

                        $year = date("Y",strtotime($date));
                        $month = date("m",strtotime($date));
                        $date_check = $year . "-" . $month . "-" . str_pad($i, 2, '0', STR_PAD_LEFT);  

                        //Get all schedule list for before date
                        $schedule_list = $this->ScheduleModel->ScheduleAuditStatusCheckApi($user_id,$date_check);

                        $schedule_all_status = array();

                        if($schedule_list !='')
                        {

                            foreach ($schedule_list as $key => $value) {
                               
                                $status_audit = "";

                                $pass_argument = array("schedule_id"=>$value->schedule_id,"date"=>$date_check,"frequency"=>$value->frequency,"schedule_date"=>$value->schedule_date,'schedule_type'=>$value->schedule_type,'user_id'=>$user_id);

                                // Check user submitted for date 
                                $status_audit = $this->ScheduleModel->checkAuditSubmitedForSchedule($pass_argument);

                                if($status_audit !=''){
                                    $schedule_audit_status = "Completed";
                                }else if($status_audit == "" && $date == date("Y-m-d")){
                                    $schedule_audit_status = "Pending";
                                }else if($status_audit == "" && $date > date("Y-m-d")){
                                    $schedule_audit_status = "Pending";
                                }else{
                                    $schedule_audit_status = "Pending";//Skip
                                }

                                $schedule_all_status[] = $schedule_audit_status;
                           }
                        }

                       $data_date_array[$date_check] = $schedule_all_status;
                    }
                    
                    if(isset($data_date_array) && $data_date_array !='false' && !empty($data_date_array))
                    {
                        $data_return = array();

                        foreach ($data_date_array as $key => $value) {

                            $value_stat = array_unique($value);

                            if(count($value_stat) > 1 && in_array('Completed', $value_stat)){
                                $schedule_audit_status = 'Orange';
                            }else{
                                if(isset($value_stat[0]) && $value_stat[0] == 'Pending'){
                                    $schedule_audit_status = 'Red';
                                }else if(isset($value_stat[0]) && $value_stat[0] == 'Completed'){
                                    $schedule_audit_status = 'Green';
                                }else{
                                    $schedule_audit_status = "";
                                }
                            }
                            $return_arr = array();
                            $date_return = $key." 00:00:00";
                            $return_arr['date'] = $date_return;
                            if($key == date("Y-m-d") && $schedule_audit_status !='Green'){
                                $schedule_audit_status = "Orange";
                            }
                            $return_arr['schedule_audit_status'] = $schedule_audit_status;

                            $data_return[] = $return_arr;
                        }

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data_return;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "schedule not found.";
                        $techfiles = array(); 
                    }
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