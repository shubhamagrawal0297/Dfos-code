<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class MeetingControllerApi extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('MomMeetingModel');
        $this->load->model('ImageUpload');
        $techfiles = array();
    }

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }

    public function usergroups_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if(!$user_id || !$module_id){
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

        $arg = array("user_id"=>$user_id,"module_id"=>$module_id);
        $groups = $this->MomMeetingModel->getUserGroupsApi($arg);

        if(!$groups){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "User Group listed.";
        $techfiles = $groups;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function projects_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if(!$user_id || !$module_id){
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

        $arg = array("user_id"=>$user_id,"module_id"=>$module_id);
        $projects = $this->MomMeetingModel->getMomProjects($arg);

        if(!$projects){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Projects listed.";
        $techfiles = $projects;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function meetingStore_post()
    {
        $user_id = $this->input->post("user_id");
        $module_id = $this->input->post("module_id");
        $meeting_name = $this->input->post("meeting_name");
        $user_group_id = $this->input->post("user_group_id");
        $project_id = $this->input->post("project_id");
        $start_date = $this->input->post("start_date");
        $end_date = $this->input->post("end_date");
        $frequency = $this->input->post("frequency");
        $frequency_days = $this->input->post("frequency_days");
        
        if(!$user_id || !$module_id || !$user_group_id || !$project_id || !$start_date) {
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

        $array_insert =  array(
            "user_id"=>$user_id,
            "module_id"=>$module_id,
            "name"=>$meeting_name,
            "user_group_id"=>$user_group_id,
            "project_id"=>$project_id,
            "start_date"=>$start_date,
            "end_date"=>$end_date,
            "frequency"=>$frequency,
            "frequency_days"=>$frequency_days,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );

        $mtng_inserted = $this->Sitefunction->insertData("mom_meetings",$array_insert);

        if(!$mtng_inserted){
            $status = "error";
            $message = "Something went wrong";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $arg_nt = array('project_id'=>$project_id,"user_group_id"=>$user_group_id,"user_id"=>$user_id,"start_date"=>$start_date,"meeting_name"=>$meeting_name,"module_id"=>$module_id,"type"=>"meeting_created");
        $this->MomMeetingModel->notificationMeetingUsers($arg_nt);

        $status = "success";
        $message = "Meeting Inserted";
        $techfiles = array($mtng_inserted);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function meetings_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if(!$user_id || !$module_id){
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
        
        $arg = array("user_id"=>$user_id,"module_id"=>$module_id);
        $mtng = $this->MomMeetingModel->getMeetingsApi($arg);

        if(!$mtng){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Meetings listed.";
        $techfiles = $mtng;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function myMeetingsCalendar_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $date = $this->input->get("date");
        
        if(!$user_id || !$module_id){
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
        
        $arg = array("user_id"=>$user_id,"module_id"=>$module_id,"date"=>$date ?? date('Y-m-d'));
        $meetings = $this->MomMeetingModel->getScheduledMeetingsApi($arg);
        
        if(!$meetings){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Meetings listed.";
        $techfiles = $meetings;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function closureData_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");
        $date = $this->input->get("date");

        if(!$user_id || !$id || !$date){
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
        
        $arg = array("user_id"=>$user_id,"id"=>$id,"date"=>$date);
        $clr_data = $this->MomMeetingModel->getMeetingClosureDataApi($arg);

        if(!$clr_data){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Closure data listed.";
        $techfiles = $clr_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function closureStore_post()
    {
        $user_id = $this->input->post("user_id");
        $meeting_id = $this->input->post('meeting_id');
        $project_id = $this->input->post('project_id');
        $attendance_data_json = $this->input->post('attendance_data_json');
        $remark = $this->input->post('remark');
        $date = $this->input->post('date');

        if(!$user_id || !$project_id || !$meeting_id || !$attendance_data_json) {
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

        if(!$this->is_json($attendance_data_json))  {
            $status = "error";
            $message = "Wrong Json format.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $closure_document = null;   
        if(isset($_FILES['closure_document']) && $_FILES['closure_document']['name']){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."mom/closure_documents/";
            $closure_document = $this->ImageUpload->file_upload($upload_path,'closure_document');
        }

        $array_insert =  array(
            "user_id"=>$user_id,
            "project_id"=>$project_id,
            "meeting_id"=>$meeting_id,
            "remark"=>$remark ?? null,
            "status"=>1,
            "closure_date"=>$date ?? date('Y-m-d'),
            "closure_document"=>$closure_document ?? null,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );
        
        $mtng_inserted = $this->Sitefunction->insertData("mom_meeting_closures",$array_insert);

        if(!$mtng_inserted){
            $status = "error";
            $message = "Something went wrong";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $attendance_data_ar = json_decode($attendance_data_json);
        $attendance_data_ar = array_filter($attendance_data_ar);
        
        foreach($attendance_data_ar as $key => $attendace){
            $attendance_insert =  array(
                "user_id"=>$attendace->user_id,
                "meeting_id"=>$meeting_id,
                "is_present"=>$attendace->is_present,
                "meeting_closure_id"=>$mtng_inserted,
                "created_at"=>CURRENT_DATETIME,
                "updated_at"=>CURRENT_DATETIME
            );
            $this->Sitefunction->insertData("mom_meeting_attendances",$attendance_insert);
        }

        $status = "success";
        $message = "Meeting closed";
        $techfiles = array($mtng_inserted);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function cancelStore_post()
    {
        $user_id = $this->input->post("user_id");
        $meeting_id = $this->input->post('meeting_id');
        $project_id = $this->input->post('project_id');
        $remark = $this->input->post('remark');
        $date = $this->input->post('date');
        
        if(!$user_id || !$project_id || !$meeting_id || !$date) {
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

        $array_insert =  array(
            "user_id"=>$user_id,
            "project_id"=>$project_id,
            "meeting_id"=>$meeting_id,
            "remark"=>$remark ?? null,
            "status"=>2,
            "closure_date"=>$date,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );
        
        $mtng_inserted = $this->Sitefunction->insertData("mom_meeting_closures",$array_insert);

        if(!$mtng_inserted){
            $status = "error";
            $message = "Something went wrong";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Meeting canceled";
        $techfiles = array($mtng_inserted);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>