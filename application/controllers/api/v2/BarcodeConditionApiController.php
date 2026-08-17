<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class BarcodeConditionApiController extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
    }

    public function formDataUniqueNumber_post(){

        $user_id = $this->input->post("user_id");
        $form_unique_number = $this->input->post("form_unique_number");
        $module_id = $this->input->post("module_id");

        if(!$form_unique_number || !$user_id)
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

        $barconditions = $this->Sitefunction->fetchData("form_barcode_conditions",array("module_id"=>$module_id));
        if(!$barconditions){
            $status = "error";
            $message = "No condition founds";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $final_unique_number = "";
        foreach($barconditions as $ctn){
            $sub_res = substr($form_unique_number,$ctn->start,$ctn->end);
            $final_unique_number .= $sub_res;
        }
        $arg_check = array("deleted_at"=>"0000-00-00 00:00:00","form_unique_number LIKE "=>$final_unique_number);
        if($module_id):
            $arg_check['module_id'] = $module_id;
        endif;

        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms",$arg_check,"fvf_main_form_id,fvf_main_form_name,module_id,assigned_users,is_section_wise_audit")[0] ?? "";
        $assigned_users = $formdata->assigned_users ? array_filter(explode(',',$formdata->assigned_users)) : [];
        if($assigned_users && !in_array($user_id,$assigned_users)):
            $formdata = "";
        endif;
        
        if(!$formdata){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $formdata->fvf_section_id = "";
        if($formdata->is_section_wise_audit):
            $fvf_section_data = $this->FormViaFormMainModel->getMainFormSectionListApi(array("fvf_main_form_id"=>$formdata->fvf_main_form_id,"is_first"=>1));
            $formdata->fvf_section_id = $fvf_section_data->fvf_section_id ?? "";
        endif;

        $status = "success";
        $message = "Form data.";
        $techfiles = $formdata;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>