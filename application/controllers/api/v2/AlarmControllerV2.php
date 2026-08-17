<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class AlarmControllerV2 extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model("AlarmModel");
        $this->load->model('ImageUpload');
        $techfiles = array();
    }
    
    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }

    public function AlarmList_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        //$company_id = $this->input->get("company_id");

        if(!$user_id){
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

        $alarm_list = $this->AlarmModel->alarmListData($module_id);

        if(count($alarm_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $data = array();
        foreach ($alarm_list as $key => $value) {
            unset($value->flowdata);
            unset($value->alarm_workflow_thumb);

            $triggerData = $this->Sitefunction->fetchData('ank_trigger_push_notification', array('alarm_id'=>$value->alarm_id, 'module_id'=>$module_id));
            $value->trigger_count = count($triggerData);
            $data[] = $value;
        }

        $status = "success";
        $message = "Alarm Data listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function AlarmTriggerList_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $alarm_id = $this->input->get("alarm_id");

        if(!$user_id){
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

        $trigger_list = $this->AlarmModel->alarmTriggerList($alarm_id, $module_id, $user_id);

        if(!$trigger_list){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        foreach ($trigger_list as $key => $value) {
            $value->approver_tab = 0;

            if($value->approve_status == 0){
                $approver_users = $value->approver_users;
                if($approver_users){
                    $appUserArr = explode(',', $approver_users);
                    if(in_array($user_id, $appUserArr)){
                        $value->approver_tab = 1;
                    }
                }
            }

            $value->is_action = ($value->completion_date) ? 1 : 0;
            $value->is_approve = ($value->approve_status != 0) ? 1 : 0;

            $value->approve_status_name = 'Pending';
            if($value->approve_status == 1){
                $value->approve_status_name = 'Approved';
            }
            if($value->approve_status == 2){
                $value->approve_status_name = 'Rejected';
            }

        }

        $status = "success";
        $message = "Trigger Data listed.";
        $techfiles = $trigger_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function AlarmTriggerDetail_get()
    {
        $user_id = $this->input->get("user_id");
        $trigger_id = $this->input->get("trigger_id");

        if(!$trigger_id && !$user_id){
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

        $trigger_detail = $this->Sitefunction->fetchData('ank_trigger_push_notification', array('id'=>$trigger_id));
        if(count($trigger_detail) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        /*foreach ($trigger_detail as $key => $value) {
            if($value->completion_date){
                $action->action_status = 'Completed';
            }else{
                $action->action_status = 'Pending';
            }
            $action->completion_date = $value->completion_date;
            $action->remark = $value->remark;
            $action->user_id = $value->action_by;

            $action_data[] = $action;
        }*/

        $action = (object) array();
        if($trigger_detail[0]->completion_date){
            $action->action_status = 'Approved';
        }else{
            $action->action_status = 'Pending';
        }
        $action->completion_date = $trigger_detail[0]->completion_date;
        $action->remark = $trigger_detail[0]->remark;
        $action->user_id = $trigger_detail[0]->action_by;
        $action_data = $action;

        /*foreach ($trigger_detail as $akey => $avalue) {
            $approve->approve_status = 'Pending';
            if($avalue->approve_status == 1){
                $approve->approve_status = 'Completed';
            }
            if($avalue->approve_status == 2){
                $approve->approve_status = 'Rejected';
            }
            $approve->approved_date = $avalue->approved_date;
            $approve->approved_by = $avalue->approved_by;

            $approver_data[] = $approve;
        }*/

        $approve = (object) array();
        $approve->approve_status = 'Pending';
        if($trigger_detail[0]->approve_status == 1){
            $approve->approve_status = 'Approved';
        }
        if($trigger_detail[0]->approve_status == 2){
            $approve->approve_status = 'Rejected';
        }
        $approve->approved_date = $trigger_detail[0]->approved_date;
        $approve->approved_by = $trigger_detail[0]->approved_by;

        $alarm_detail = $this->Sitefunction->fetchData('alarms', array('alarm_id'=>$trigger_detail[0]->alarm_id));

        $approver_tab = 0;
        if($trigger_detail[0]->approve_status == 0){
            $approver_users = $alarm_detail[0]->approver_users;
            if($approver_users){
                $appUserArr = explode(',', $approver_users);
                if(in_array($user_id, $appUserArr)){
                    $approver_tab = 1;
                }
            }    
        }
        
        $approve->is_approve = $approver_tab;
        $approver_data = $approve;

        $tdata = array();
        foreach ($trigger_detail as $tkey => $tvalue) {
            unset($tvalue->remark);
            unset($tvalue->completion_date);
            unset($tvalue->action_by);
            unset($tvalue->approve_status);
            unset($tvalue->approved_by);
            unset($tvalue->approved_date);

            $tdata[] = $tvalue;
        }
        $trigger_data = $tdata;

        $data = array("trigger_detail"=>$trigger_data,"action_detail"=>$action_data,"approve_detail"=>$approver_data);

        $status = "success";
        $message = "Trigger Data listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function AlarmTriggerAction_post()
    {
        $user_id = $this->input->post("user_id");
        $trigger_id = $this->input->post("trigger_id");
        $completion_date = $this->input->post("completion_date");
        $remark = $this->input->post("remark");

        if(!$trigger_id && !$user_id && !$completion_date){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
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

        $trigger_action = array(
            "completion_date"=>$completion_date,
            "remark"=>($remark) ? $remark : '',
            "action_by"=>$user_id,
        );
        $this->Sitefunction->updateData("ank_trigger_push_notification","id",$trigger_id,$trigger_action);

        $status = "success";
        $message = "Submitted Succesfully.";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function AlarmTriggerApprove_post()
    {
        $user_id = $this->input->post("user_id");
        $trigger_id = $this->input->post("trigger_id");
        $approve_status = $this->input->post("approve_status"); //1=Accept, 2=Reject

        if(!$trigger_id && !$user_id){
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

        $trigger_approve = array(
            "approve_status"=>$approve_status,
            "approved_date"=>date('Y-m-d'),
            "approved_by"=>$user_id,
        );
        $this->Sitefunction->updateData("ank_trigger_push_notification","id",$trigger_id,$trigger_approve);

        $status = "success";
        $message = "Submitted Succesfully.";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function AlarmTriggerClosure_post()
    {
        $user_id = $this->input->post("user_id");
        $alarm_trigger_id = $this->input->post('alarm_trigger_id');
        $remark = $this->input->post('remark');
        $date = $this->input->post('date');
        //$image = $this->input->post('image');
        //echo 'test';
        //echo '<pre>'; print_r($_POST); print_r($_FILES['alarmClosureImage']); die();
        if(!$alarm_trigger_id && !$user_id){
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

        $closure_file_name = NULL;
        if(isset($_FILES['alarmClosureImage']) && $_FILES['alarmClosureImage']) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."alarmClosure/";
            $closure_file_name = $this->ImageUpload->file_upload($upload_path,'alarmClosureImage');
        }
        //echo 'd';die();
        $multiClosure = explode(',', $alarm_trigger_id);
        if(count($multiClosure) > 1) {//echo 'test';die();
            foreach ($multiClosure as $key => $value) {
                $trigger_closure = array(
                    "alarm_trigger_id"=>$value,
                    "remark"=>NULL,
                    "date"=>date('Y-m-d'),
                    "image"=>NULL,
                    "closure_by"=>$user_id,
                );
                $this->Sitefunction->insertData("alarm_closure",$trigger_closure);        
            }
        } else { //echo 'else';die();
            $trigger_closure = array(
                "alarm_trigger_id"=>$alarm_trigger_id,
                "remark"=>($remark) ? $remark : NULL,
                "date"=>($date) ? date('Y-m-d', strtotime($date)) : NULL,
                "image"=>$closure_file_name,
                "closure_by"=>$user_id,
            );
            $this->Sitefunction->insertData("alarm_closure",$trigger_closure);
        }
        

        $status = "success";
        $message = "Submitted Succesfully.";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function AlarmTagDataList_get()
    {
        $user_id = $this->input->get("user_id");
        $analog_id = $this->input->get("analog_id");
        $row_id = $this->input->get("row_id");

        if(!$user_id && !$analog_id && !$row_id){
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
        $this->load->model("ComputerVisionModel");
        $array_arg = array('analog_id'=>$analog_id,"batch_compatible"=>1);
        $viewData = $this->ComputerVisionModel->recordsFromViewPlcCronTableAnalogIDWise($array_arg);
        $location_id = $viewData->resource_id ?? 0;
        $tablename = "plc_floattable_".$location_id;

        $raw_data = $this->SitefunctionIot->get_data_by_id($tablename,"id",$row_id,"*",array(),"","","","row");
        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        if(empty($viewData) && empty($raw_data) && !empty($tag_data)){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $data = array();
        foreach ($tag_data as $key => $row) {
            $row_arr = new stdClass();
            $tag_columns = 'tag'.$row->tag_id;
            $lastActiveTime = $raw_data->created_at;
            $lastRawData = $raw_data->$tag_columns ?? '';

            $row_arr->tag_id = $row->tag_id; 
            $row_arr->tag_name = $row->tag_type ?? ''; 
            $row_arr->last_raw_data = $lastRawData;
            $row_arr->last_active_time = $lastActiveTime ?? '';
            $data[] = $row_arr;
        }
        $status = "success";
        $message = "Alarm Data listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>