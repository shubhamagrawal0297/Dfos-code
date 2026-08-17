<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

// ini_set('display_errors',1);

class TTAT_AlarmControllerApi extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model("TTAT_alarm_model");
        $this->load->model('ImageUpload');
        $techfiles = array();
    }
    
    public function list_alarms_get()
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

        $arg = array("user_id"=>$user_id,"module_id"=>$module_id);
        $alarms = $this->TTAT_alarm_model->getTTATalarmsApi($arg);

        if(!$alarms){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Alarm listed.";
        $techfiles = $alarms;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function list_notifications_get()
    {
        $user_id = $this->input->get("user_id");
        $alarm_id = $this->input->get("alarm_id");

        if(!$user_id || !$alarm_id){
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

        $arg = array("user_id"=>$user_id,"alarm_id"=>$alarm_id,"alarm_type"=>$alarm_type);
        $alarms = $this->TTAT_alarm_model->getTTATalarmNotificationsApi($arg);

        if(!$alarms){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Alarm listed.";
        $techfiles = $alarms;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function notificationClosureStore_post()
    {
        $user_id = $this->input->post("user_id");
        $id = $this->input->post("id");
        $action_date = $this->input->post("action_date");
        $action_remark = $this->input->post("action_remark");
        $action_image = $this->input->post("action_image");

        if(!$user_id || !$id){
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

        $action_image = null;   
        if(isset($_FILES['action_image']) && $_FILES['action_image']){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."ttat/action_images/";
            $action_image = $this->ImageUpload->file_upload($upload_path,'action_image');
        }
        
        $closer_data = array(
            "action_remark"=>$action_remark,
            "action_date"=>$action_date ?? date('Y-m-d'),
            "action_by_id"=>$user_id,
            "action_image"=>$action_image,
            "action_status"=>1,
            "action_submitted_at"=>CURRENT_DATETIME
        );

        $is_closed = $this->Sitefunction->updateData("ttat_alarm_notifications","id",$id,$closer_data);

        if(!$is_closed){
            $status = "error";
            $message = "Alarm closure error.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Alarm closed.";
        $techfiles = $closer_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function notificationClosureDetail_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");

        if(!$user_id || !$id){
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

        $arg = array("user_id"=>$user_id,"id"=>$id);
        $alarm_closer_data = $this->TTAT_alarm_model->getTTATnotificationClouserDetail($arg);

        if(!$alarm_closer_data){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Alarm listed.";
        $techfiles = $alarm_closer_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>