<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class NotificationControllerApi extends REST_Controller {

    protected $table_schedules = "schedules";

    public function __construct(){  
        parent::__construct();
        $techfiles = array();
    }

    public function notificationList_get(){

        $user_id = $this->input->get("user_id");
        $offset = $this->input->get("offset");

        if(!$user_id)
        {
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
        
        $fromdate = date("Y-m-d");
        $todate = date("Y-m-d", strtotime("-3 day"));
        $pagelimit = 10;
        $array_arg = array("user_id"=>$user_id,"fromdate"=>$fromdate,"todate"=>$todate,"offset"=>$offset,"pagelimit"=>$pagelimit);
        $listdata = $this->NotificationModel->getUserNotificationListApi($array_arg);

        if(count($listdata) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $is_more_data = count($listdata) === $pagelimit;
        $offset = $is_more_data ? count($listdata) + (int) $offset : $offset;

        $response = [
            'status' => 'success',
            'message' => 'Listed successfully',
            'is_more_data' => $is_more_data,
            'offset' => $offset,
            'Root' => $listdata
        ];
        $this->response($response, 200);

        
        // $status = "success";
        // $message = "Notification listed.";
        // $techfiles = $listdata;
        // $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>