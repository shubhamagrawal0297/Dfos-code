<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ReasonMasterApiController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('IOTModel');
        $this->load->model('LocationModel');
        $this->load->model("ModuleModel");
        $this->load->model('ComputerVisionModel');
        $techfiles = array();
    }
    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
    public function reasonStore_post()
    {
        $user_id = $this->input->post("user_id");
        $rejection_reason = $this->input->post('rejection_reason');
        $reason_type = $this->input->post('reason_type');
        $rejecton_json = $this->input->post('rejecton_json');

        $id = $this->input->post('id');

        if(!$user_id || !$rejecton_json) {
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

        if(!$this->is_json($rejecton_json)){
            $status = "error";
            $message = "Wrong Json format.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $dataList = json_decode($rejecton_json);
        // echo "<pre>";print_r($dataList);exit();

        if(!empty($dataList)){
            foreach ($dataList as $key => $value) {
                $dataArray = array(
                    "company_id" => $decodedToken->company_id,
                    "user_id" => $user_id,
                    "reason" => !empty($value->reason) ? $value->reason : '',
                    "reason_type" => !empty($value->type) ? $value->type : "rejection",
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($value->id) && $value->id > 0){
                    $this->Sitefunction->updateData("tbl_reason_master","id",$value->id,$dataArray);
                    $message = "Updated succesfully.";
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_reason_master",$dataArray);
                    $message = "Inserted succesfully.";
                }
            }
        }
        $techfiles = array();
        $status = "success";
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}