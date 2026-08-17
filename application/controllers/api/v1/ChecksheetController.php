<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ChecksheetController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('ChecksheetModel');
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $techfiles = array();
    }

    public function checksheetList_get()
    {
        $user_id = trim($this->input->get("user_id"));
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
                    $array_arg = array("module_id"=>$module_id,"user_id"=>$user_id,"company_id"=>$decodedToken->company_id);
                    $checksheet_data = $this->ChecksheetModel->CheckSheetListApi($array_arg);
                    
                    if(isset($checksheet_data) && $checksheet_data !='false' && !empty($checksheet_data))
                    {
						 
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $checksheet_data;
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

}

?>