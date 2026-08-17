<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class UserLatLongApiController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $techfiles = array();
    }
    
    public function latlongadd_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $latitude = trim($this->input->post("latitude"));
        $longitude = trim($this->input->post("longitude"));
        
        if(!$user_id || !$latitude || !$longitude) {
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

        $array_insert =  array("user_id"=>$user_id,"latitude"=>$latitude,"longitude"=>$longitude,"created_at"=>CURRENT_DATETIME);

        $latlong_inserted = $this->Sitefunction->insertData("users_latitude_longitude",$array_insert);

        if(!$latlong_inserted){
            $status = "error";
            $message = "Something went wrong";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Latlong updated";
        $techfiles = array($latlong_inserted);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
}

?>