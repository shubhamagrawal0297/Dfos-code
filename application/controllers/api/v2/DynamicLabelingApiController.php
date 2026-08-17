<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class DynamicLabelingApiController extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $this->load->model("DynamicLabelingModel");
        $techfiles = array();
    }
    
    public function dynamicLabels_get()
    {
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");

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
        
        $array_arg = array("module_id"=>$module_id);
        $dynamiclabels = $this->DynamicLabelingModel->getDynamicLablesApi($array_arg);

        if(count($dynamiclabels) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $data = array();

        foreach ($dynamiclabels as $key => $value) {
            $data[$value->dynamiclabel_type] = $value->dynamiclabel_name;
        }
        
        $status = "success";
        $message = "Label listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);

    }
    
}

?>