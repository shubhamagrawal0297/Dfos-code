<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ChecksheetAuditApproveController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('ChecksheetAuditModel');
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $techfiles = array();
	}

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }

    public function checksheetAuditApproveList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));

        if(isset($user_id) && $user_id !='' && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $decodedToken->module_id = $module_id;
                    $audit_list = $this->ChecksheetAuditModel->getChecksheetAudit($decodedToken,"Approver");

                    if(isset($audit_list) && $audit_list !='')
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $audit_list;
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

    public function checksheetAuditApproveView_get($audit_unique_id)
    {
        $user_id = trim($this->input->get("user_id"));

        if(isset($user_id) && $user_id !='' && $audit_unique_id !='')
        {
            $headers = $this->input->request_headers();
             //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $audit_list = $this->ChecksheetAuditModel->getAuditViewList($audit_unique_id,$user_id,"Approver");

                    if(isset($audit_list) && $audit_list !='')
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $audit_list;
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

    public function checksheetApproveInsert_post()
    {
        /* 1 as approved 2 as rejected */

        $user_id = trim($this->input->post("user_id"));
        $audit_unique_id = trim($this->input->post("audit_unique_id"));
        $approve_status = trim($this->input->post("approve_status"));

        if(isset($user_id) && $user_id !='' && $audit_unique_id !='' && $approve_status !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $data_update = array(
                        "approve_date"=>date("Y-m-d",strtotime(CURRENT_DATETIME)),
                        "approver_id"=>$user_id,
                        "approve_status"=>$approve_status
                    );

                    $updated_id = $this->Sitefunction->updateData("checksheet_audits","audit_unique_id",$audit_unique_id,$data_update);

                    if($updated_id)
                    {
                        $status = "success";
                        $message = "Record updated Successfully.";
                        $techfiles = array();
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