<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class SectionController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('QuestionModel');
        $this->load->model('Sitefunction');
        $this->load->model('SectionModel');
        $techfiles = array();
	}

	public function sectionList_get()
	{
		$user_id = trim($this->input->get("user_id"));
        $checksheet_id = trim($this->input->get("checksheet_id"));
        $audit_unique_id = trim($this->input->get("audit_unique_id"));

        if(isset($user_id) && $user_id !='' && $checksheet_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $section_data = $this->QuestionModel->getSectionListApi($checksheet_id);
                    
                    if(isset($section_data) && $section_data !='false' && !empty($section_data))
                    {
                        $data = array();

                        foreach ($section_data as $key => $value) {

                            $value->section_audit_status = "Pending";

                            if($audit_unique_id && $audit_unique_id !=''){
                                $array_arg = array("section_id"=>$value->section_id,"checksheet_id"=>$checksheet_id,"user_id"=>$user_id,"audit_unique_id"=>$audit_unique_id);
                                $value->section_audit_status = $this->SectionModel->checkSectionAuditStatus($array_arg);
                            }

                            $value->checksheet_id = $checksheet_id;

                            $data[] = $value;
                        }

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data;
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