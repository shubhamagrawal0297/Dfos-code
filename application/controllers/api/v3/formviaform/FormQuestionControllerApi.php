<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class FormQuestionControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
    }
    /*
    - List main-Audits for approval
    - User_id in approvers or user_id belongs to that area
    */
    public function alreadyAuditCheck_post()
    {
    	try {
            $check_audit = true;
            $data = $this->input->post("data");
            $data_array = json_decode(base64_decode($data),true);
            $form_type = $data_array['type'];
            $secondary_form_id = $data_array['secondary_form_id'];
            $linked_mainaudit_id = $data_array['linked_mainaudit_id'];
            $nc_id = $data_array['nc_id'];
            $nc_form_id = $data_array['nc_form_id'];
            if($form_type == 'secondary_form'){
                if(empty($linked_mainaudit_id) && empty($secondary_form_id)){
                    $response = [
                        "status"=>'incomplete',
                        "message"=>'Please complete all fields.',
                    ];
                    $this->response($response, 200);
                }
                $arg = (object) array("form_id"=>$secondary_form_id,"linked_mainaudit_id"=>$linked_mainaudit_id,"type" => $form_type);
                $check_audit = $this->Form_audit_model->checkAlreadyAudit($arg);
            }
            else if($form_type == 'nc_closure'){
                if(empty($nc_id)){
                    $response = [
                        "status"=>'incomplete',
                        "message"=>'Please complete all fields.',
                    ];
                    $this->response($response, 200);
                }
                $arg = (object) array("nc_id"=>$nc_id,"type" => $form_type,"form_id" => $nc_form_id);
                $check_audit = $this->Form_audit_model->checkAlreadyAudit($arg);
            }
            if($check_audit){
                $response = [
                    'status' => 'error',
                    'message' => 'Already audited this form'
                ];
                $this->response($response, 200);
            }
            else{
                $response = [
                    'status' => 'success',
                ];
                $this->response($response, 200);
            }
            $response = [
                'status' => 'success',
                'message' => 'Audit Approvals Listed successfully',
                'is_more_data'=> $is_more_data,
                'offset' => $offset,
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    } 
    
}
?>