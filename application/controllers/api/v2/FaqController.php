<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FaqController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('FaqModel');
        $techfiles = array();
    }

    public function FaqList_get()
    {
    	$user_id = $this->input->get("user_id");
	   	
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
	    $faq_list = $this->FaqModel->getAllFaqList();

        if(count($faq_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  
        $status = "success";
        $message = "FAQ Data listed.";
        $techfiles = $faq_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    
}

?>