<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class DashboardLabelSettingController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model("LabelSettingModel");
        $techfiles = array();
    }

    public function labelList_get()
    {
        $screen_type = trim($this->input->get("screen_type"));
        $module_id = trim($this->input->get("module_id"));
        $user_id = trim($this->input->get("user_id"));
        $headers = $this->input->request_headers();
                    //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
        {
            $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
            if($decodedToken != false) 
            {
                
                $data = $this->LabelSettingModel->getModuleLabelList($module_id,$screen_type);
                if(!empty($data)){
                    $status = "success";
                    $message = "Record listed";
                    $techfiles = $data;
                }else{
                    $status = "error";
                    $message = "Record Not Found!";
                    $techfiles = array();
                }
                // $status = "success";
                // $message = "Record listed";
                // $techfiles = $data;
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
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>