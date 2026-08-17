<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormMainControllerApi extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('ImageUpload');
        $this->load->model('FormViaFormSubModel');
        $this->load->model('FormViaFormWorkFlowModel');
        $techfiles = array();
    }

    public function mainFormList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
                
        if(!$user_id || !$module_id) {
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

        $array_arg = array("company_id"=>$decodedToken->company_id,"module_id"=>$module_id,"user_id"=>$user_id);
        $formlist_data = $this->FormViaFormMainModel->getMainFormListApi($array_arg);

        if(count($formlist_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $formlist_data;

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function mainFormAuditList_get()
    {
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $filter_search = $this->input->get("filter_search");

        if(!$module_id || !$user_id)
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

        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"company_id"=>$decodedToken->company_id,"user_role"=>$decodedToken->user_role,"filter_search"=>$filter_search);
        $auditlist = $this->FormViaFormMainModel->getMainAuditListApi($array_arg); 

        if(count($auditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  

        $data = array();

        foreach ($auditlist as $key => $value) {

            $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_name")[0] ?? "";
            $value->fvf_main_form_name = $form_data->fvf_main_form_name ?? "";
            $value->fvf_form_main_question = $form_data->fvf_form_main_question ?? "";
            $value->is_display_resource = $form_data->is_display_resource ?? "";
            $value->approver_users = $form_data->approver_users ?? "";
            $value->fvf_form_main_image_question = $form_data->fvf_form_main_image_question ?? "";

            $value->answer = $value->answer ? $value->answer : "";
            $value->audit_status_name = "Submitted";
            
            $value->task_status_name = $this->FormViaFormMainModel->checkTaskStatus($value->fvf_main_audit_id);
            $value->task_status = ($value->task_status_name == 'Completed') ? 2 : 0;

            $value->is_action_tab = $this->FormViaFormMainModel->checkIsNCAudit($value->fvf_main_audit_id);
            $value->is_approve_tab = !$value->approver_users ? 0 : 1;

            /* Answer Display Logic */
            $resource_answer = "";
            $question_answer = "";
            if($value->is_display_resource && $value->resource_id){
                $resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value->resource_id);
                $resource_answer = $resource_data ? $resource_data->location_name : "";
            }
            if($value->fvf_form_main_question){
                $array_arg = array("fvf_main_field_id"=>$value->fvf_form_main_question,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
                $question_answer = $this->FormViaFormMainModel->formMainQuestionAnswer($array_arg);
            }
            $value->answer = ($resource_answer && $question_answer) ? $resource_answer."-".$question_answer : ( ($resource_answer) ? $resource_answer : $question_answer);
            /* End */

            $value->fvf_main_field_option_color = $this->FormViaFormMainModel->getFvFAnswerColor($value->fvf_main_audit_id);
            
            /*$array_arg = array("fvf_main_form_id"=>$value->fvf_main_form_id,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
            $value->subform_data = $this->FormViaFormSubModel->getSubFormStatus($array_arg);
            if($value->subform_data){
                $subColorNew = $this->FormViaFormSubModel->getFvFAuditColorSubform($value->subform_data,$value->fvf_main_field_option_color);
                $value->fvf_main_field_option_color = $subColorNew ? $subColorNew : $value->fvf_main_field_option_color;
            }*/

            $value->fvf_form_main_image_question_image = "";
            $image_questiondata = $this->FormViaFormMainModel->getfvfMainImageQuestionImage($value->fvf_form_main_image_question,$value->fvf_main_audit_id);
            if($image_questiondata && $image_questiondata->answer_image){
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$image_questiondata->answer_image;
                $value->fvf_form_main_image_question_image = file_exists($image_url) ?  site_url().$image_url : "";
            }

            $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
            $value->audited_by = $auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : "";

            $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$value->fvf_main_audit_id.".png";
            $value->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';

            $value->is_clone_icon = "1";

            if($value->audit_duration):
                $seconds_auration = strtotime($value->audit_duration) - strtotime('TODAY');
                $value->audit_duration = $this->Sitefunction->convertSecondsToHMS($seconds_auration);
            endif;

            $data[] = $value;
        }

        $status = "success";
        $message = "Audit listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function uploadTempImage_post()
    {
        $user_id = trim($this->input->post("user_id"));
        
        if(!$user_id  || !$_FILES['audit_temp_image'] || !$_FILES['audit_temp_image']['tmp_name']) {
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

        $audit_temp_image = '';  
        $audit_temp_image_url = ''; 
        if(isset($_FILES['audit_temp_image']) && $_FILES['audit_temp_image'] !=''){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/";
            $audit_temp_image = $this->ImageUpload->file_upload($upload_path,'audit_temp_image');
            $audit_temp_image_url = site_url().$upload_path.$audit_temp_image;
        }
        
        if(!$audit_temp_image){
            $status = "error";
            $message = "Something went wrong";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Image uploaded";
        $techfiles = (object) array("audit_temp_image"=>$audit_temp_image,"audit_temp_image_url"=>$audit_temp_image_url);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function uploadTempFile_post()
    {
        $user_id = trim($this->input->post("user_id"));
        
        if(!$user_id  || !$_FILES['audit_temp_file'] || !$_FILES['audit_temp_file']['tmp_name']) {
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
        
        $audit_temp_file = '';
        $audit_temp_file_url = '';
        if(isset($_FILES['audit_temp_file']) && $_FILES['audit_temp_file'] !=''){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answertype_attachment/";
            $audit_temp_file = $this->ImageUpload->file_upload($upload_path,'audit_temp_file');
            $audit_temp_file_url = site_url().$upload_path.$audit_temp_file;
        }
        
        if(!$audit_temp_file){
            $status = "error";
            $message = "Something went wrong";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "File uploaded";
        $techfiles = (object) array("audit_temp_file"=>$audit_temp_file,"audit_temp_file_url"=>$audit_temp_file_url);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function fvmAuditApprove_02082022_post()
    {
        $user_id = $this->input->post("user_id");
        $approve_status = $this->input->post("approve_status");// 1,2
        $approver_remark = $this->input->post("approver_remark");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

        if(!$approve_status || !$user_id || !$fvf_main_audit_id)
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

        //0 as Pending , 1 as Approved 2 as Rejected

        $audit_approve = array(
            "approve_status"=>$approve_status,
            "approver_remark"=>$approver_remark,
            "approver_id"=>$user_id,
            "approved_at"=>CURRENT_DATETIME
        );
        $up_res = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$audit_approve);

        if(!$up_res){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $approve_status_name  = $approve_status == 1 ? "Approved" : "Rejected";

        $status = "success";
        $message = $approve_status_name." successfully.";
        $techfiles = (object) array("fvf_main_audit_id"=>$fvf_main_audit_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function mainFormAuditDetailNew02082022_get()
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $user_id = $this->input->get("user_id");
        $is_QRscan = $this->input->get("is_QRscan");

        if(!$fvf_main_audit_id || !$user_id)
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
        
        $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id,"is_QRscan"=>$is_QRscan);
        $auditdetail = $this->FormViaFormMainModel->getMainAuditDetailNewApi($array_arg);

        if(count($auditdetail) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $approve_data = array();

        $auditdetaildata = $this->Sitefunction->getIdWiseData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id);
        
        $auditor_data = $this->User->getUserdataFromId($auditdetaildata->user_id);

        $form_data = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$auditdetaildata->fvf_main_form_id);

        $is_approve_tab = $this->FormViaFormMainModel->checkIsApproveTab(array("approver_users"=>$form_data->approver_users,"user_id"=>$user_id,"area_id"=>$auditdetaildata->area_id,"user_type"=>$decodedToken->user_type));

        if($auditdetaildata){

            $approve_status = $auditdetaildata->approve_status;
            $approve_status_name = "";
            if($approve_status == "0"){
                $approve_status_name = "Pending";
            }else if($approve_status == "1"){
                $approve_status_name = "Approved";
            }else if($approve_status == "2"){
                $approve_status_name = "Rejected";
            }
            $approve_data['approve_status'] = $approve_status_name;

            $approver_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$auditdetaildata->approver_id);
            $approver_name = $approver_data ? $approver_data->firstname." ".$approver_data->lastname : '';
            $approve_data['approver_name'] = $approver_name;
            $approve_date = $auditdetaildata->approved_at;
            $approve_data['approve_date'] = $approve_date != "0000-00-00" ? $approve_date : "";
            $approve_data['approver_remark'] = $auditdetaildata->approver_remark;

            /*$approve_data['is_apr_rjc_btn'] = 0;
            if($form_data && $approve_status == 0 && $decodedToken->user_type == 'Approver'){
                if($decodedToken->department_id && $auditdetaildata->area_id == $decodedToken->department_id){
                    $approve_data['is_apr_rjc_btn'] = 1;
                }else if( $form_data->approver_users && in_array($user_id, explode(',',$form_data->approver_users) ) ) {
                    $approve_data['is_apr_rjc_btn'] = 1;
                }
            }*/
            
            $approve_data['is_apr_rjc_btn'] = 0;
            if($approve_status == 0){
                $approve_data['is_apr_rjc_btn'] = $is_approve_tab;
            }

        }
        $approve_data = (object) $approve_data;

        $auditdata = array();
        foreach ($auditdetail as $key => $value) {

            if($value->fvf_main_field_type == "Attachment"){
                $value->answer = $value->answer ?  site_url()."uploads/form_via_form/answertype_attachment/".$value->answer : "";
            }

            $value->answer_image = $value->answer_image ?  site_url()."uploads/form_via_form/answer_images/".$value->answer_image : "";
            $option_audit = $this->FormViaFormMainModel->getFvFOptionAuditListApi($value->fvf_main_ans_id);
            $value->option_audit = $option_audit;

            $value->is_edit_icon = "0";
            $edit_arr = array("Textbox","Number","Dropdown","Checkbox","Radio","User","Material","Resource","Date","DateTime","Scoring");
            if(in_array($value->fvf_main_field_type,$edit_arr) && !$value->task_responsibility_id && !$value->workflow_userids && $value->user_id == $user_id && $value->is_hide_question == 0){
                $value->is_edit_icon = "1";
            }
            
            $auditdata[] = $value;
        }

        $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id,"is_QRscan"=>$is_QRscan);
        $task_data = $this->FormViaFormMainModel->getTaskListApi($array_arg);

        $task_detail = array();
        foreach ($task_data as $key => $value) {

            $value->is_task_submit = 0;
            $value->is_task_accept_btn = 0;
            $value->task_responsibility_name = "";
            $value->mobile_number = "";

            $value->task_assigned_by = $auditor_data ? $auditor_data->name : "";
            
            if($value->task_responsibility_id){
                $taskuser_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
                $value->task_responsibility_name = $taskuser_data ? $taskuser_data->firstname." ".$taskuser_data->lastname : "";
                $value->mobile_number = $taskuser_data ? $taskuser_data->mobile_number : "";
            }

            $workflow_userids_ex = $value->workflow_userids ? explode(',', $value->workflow_userids) : array();
            if(($value->task_responsibility_id == $user_id || in_array($user_id,$workflow_userids_ex)) && $value->task_status !=2){
                $value->is_task_submit = 1;
            }
            if($value->workflow_userids && $value->workflow_type && $value->task_status !=2){
                $value->task_responsibility_name = $this->User->getUsernamesFromIds($value->workflow_userids);

                $taskuser_data = $this->User->getUserdataFromId($workflow_userids_ex[0]);
                $value->mobile_number = $taskuser_data ? $taskuser_data->mobile_number : "";

                if(!$value->task_responsibility_id && count($workflow_userids_ex) > 1 && $value->is_task_submit){
                    $value->is_task_accept_btn = 1;
                    $value->is_task_submit = 0;
                }
            }
            if($value->task_responsibility_id && $value->task_responsibility_id != $user_id){
                $value->is_task_submit = 0;
            }
            $value->task_responsibility_name = $value->task_responsibility_name ? $value->task_responsibility_name : "";

            if($value->task_completion_image){
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/task_images/".$value->task_completion_image;
                $value->task_completion_image = file_exists($image_url) ?  site_url().$image_url : "";
            }
            
            $question_data = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$value->question_id);
            $value->is_task_completion_image_required = $question_data ? $question_data->is_task_completion_image_required : "1";
            $value->is_dynamic_completion_date = $question_data ? $question_data->is_dynamic_completion_date : "0";

            if($value->task_completion_at){
                $value->task_completion_date = $value->task_completion_date." ".date("h:i A",strtotime($value->task_completion_at));
            }

            $task_detail[] = $value;
        }

        $is_action_tab = $this->FormViaFormMainModel->checkIsNCAudit($fvf_main_audit_id,$is_QRscan);

        $fvf_main_form_name = $form_data ? $form_data->fvf_main_form_name : "";
        $module_id = $form_data ? $form_data->module_id : "";
        $fvf_main_form_id = $form_data ? $form_data->fvf_main_form_id : "";
        $audited_by = $auditor_data ? $auditor_data->name : "";
        $audited_date = $auditdetaildata->created_at;
        $audit_status_name = "Submitted";
        $task_status_name = $this->FormViaFormMainModel->checkTaskStatus($fvf_main_audit_id);
        $task_status = ($task_status_name == 'Completed') ? 2 : 0;

        $auditor_signature = "";
        if($auditdetaildata->auditor_signature){
            $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/auditor_signature/".$auditdetaildata->auditor_signature;
            $auditor_signature = file_exists($image_url) ?  site_url().$image_url : "";
        }

        $other_data = (object) array("is_action_tab"=>$is_action_tab,"is_approve_tab"=>$is_approve_tab,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_name"=>$fvf_main_form_name,"fvf_main_form_id"=>$fvf_main_form_id,"module_id"=>$module_id,"auditor_signature"=>$auditor_signature,"is_draft_save"=>$auditdetaildata->is_draft_save,"is_section_wise_audit"=>$form_data->is_section_wise_audit,"audited_by"=>$audited_by,"audited_date"=>$audited_date,"audit_status_name"=>$audit_status_name,"task_status_name"=>$task_status_name,"task_status"=>$task_status);

        $this->load->model("ChecksheetAuditModel");
        $array_infra = array("site_id"=>$auditdetaildata->site_id,"plant_id"=>$auditdetaildata->plant_id,"area_id"=>$auditdetaildata->area_id,"resource_id"=>$auditdetaildata->resource_id,"subresource_id"=>$auditdetaildata->subresource_id);
        $infra_data = $this->ChecksheetAuditModel->getInfraDataName($array_infra);

        $infra_data->resource_question = $auditdetaildata->resource_question ?? "";
        $infra_data->subresource_question = $auditdetaildata->subresource_question ?? "";
        $infra_data->proxydate_question = $auditdetaildata->proxydate_question ?? "";
        $infra_data->proxy_date = $auditdetaildata->proxy_date ?? "";
        $other_data->resource_question = $infra_data->resource_question ?? "";
        $other_data->resource_name = $infra_data->resource_name ?? "";

        $infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$decodedToken->company_id,"label_type"=>"infra"));
        $infra_data->site_label = $infra_label->site;
        $infra_data->plant_label = $infra_label->plant;
        $infra_data->area_label = $infra_label->area;

        $data = array("audit_detail"=>$auditdata,"task_detail"=>$task_detail,"approve_detail"=>$approve_data,"other_data"=>$other_data,"infra_data"=>$infra_data);

        $status = "success";
        $message = "Audit detail listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    //New
    public function fvmAuditApprove_post()
    {
        $user_id = $this->input->post("user_id");
        $approve_status = $this->input->post("approve_status");// 1,2
        $approver_remark = $this->input->post("approver_remark");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

        if(!$approve_status || !$user_id || !$fvf_main_audit_id)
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

        $check_approved = $this->Sitefunction->fetchData("form_via_form_audit_approvers",array("audit_id"=>$fvf_main_audit_id),"id")[0] ?? "";
        
        $audit_approve_insert = array(
            "audit_id"=>$fvf_main_audit_id,
            "approve_status"=>$approve_status,
            "approver_remark"=>$approver_remark,
            "approver_id"=>$user_id,
            "audit_type"=>"main",
            "approval_stage"=>!$check_approved ? 1 : 2,
            "approved_at"=>CURRENT_DATETIME,
            "created_at"=>CURRENT_DATETIME
        );
        $this->Sitefunction->insertData("form_via_form_audit_approvers",$audit_approve_insert);

        $hierarchical_approval_data = $this->FormViaFormMainModel->checkIsHierarchicalApproval($fvf_main_audit_id);
        if($hierarchical_approval_data){
            $check_approval = $this->FormViaFormMainModel->checkIsHierarchicalApprovalDone($hierarchical_approval_data);
            $hierarchical_approval_data = $check_approval;
        }

        if(!$hierarchical_approval_data){
            $audit_approve = array(
                "approve_status"=>$approve_status,
                "approver_remark"=>$approver_remark,
                "approver_id"=>$user_id,
                "approved_at"=>CURRENT_DATETIME
            );
            $up_res = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$audit_approve);
        }
        
        $approve_status_name  = $approve_status == 1 ? "Approved" : "Rejected";

        $status = "success";
        $message = $approve_status_name." successfully.";
        $techfiles = (object) array("fvf_main_audit_id"=>$fvf_main_audit_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    //New
    public function mainFormAuditDetailNew_get()
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $user_id = $this->input->get("user_id");
        $is_QRscan = $this->input->get("is_QRscan");
        $fvf_section_id = $this->input->get("fvf_section_id");

        if(!$fvf_main_audit_id || !$user_id)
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
        
        $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id,"is_QRscan"=>$is_QRscan,"fvf_section_id"=>$fvf_section_id);
        $auditdetail = $this->FormViaFormMainModel->getMainAuditDetailNewApi($array_arg);

        if(count($auditdetail) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $approve_data = array();

        $auditdetaildata = $this->Sitefunction->getIdWiseData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id);
        
        $auditor_data = $this->User->getUserdataFromId($auditdetaildata->user_id);

        $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$auditdetaildata->fvf_main_form_id),"fvf_main_form_id,fvf_main_form_name,approver_users,module_id,is_section_wise_audit,fvf_nc_approvers,nc_form_id")[0] ?? "";

        // Approval Data

        $is_stage1_completed = $this->Sitefunction->fetchData("form_via_form_audit_approvers",array("audit_id"=>$fvf_main_audit_id,"approval_stage"=>1),"id")[0] ?? "";
        
        $is_approve_tab = $this->FormViaFormMainModel->checkIsApproveTab(array("approver_users"=>$form_data->approver_users,"user_id"=>$user_id,"area_id"=>$auditdetaildata->area_id,"user_type"=>$decodedToken->user_type,"is_stage1_completed"=>$is_stage1_completed));
        $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$form_data->module_id),"is_hierarchical_approval,is_onlyNcDetail")[0] ?? "";
        
        $approve_obj = (object) array("approve_status"=>$auditdetaildata->approve_status,"approved_at"=>$auditdetaildata->approved_at,"approver_id"=>$auditdetaildata->approver_id,"approver_remark"=>$auditdetaildata->approver_remark);
        $arg_aprdata = array("is_hierarchical_approval"=>$module_data->is_hierarchical_approval,"audit_id"=>$fvf_main_audit_id,"user_id"=>$user_id,"approve_data"=>$approve_obj);
        $approve_data = $this->FormViaFormMainModel->getAuditApprovalData($arg_aprdata);

        $approve_data->is_apr_rjc_btn = $auditdetaildata->approve_status == 0 ? $is_approve_tab : 0;

        $approval_history = $this->FormViaFormMainModel->getAuditApprovals(array("audit_id"=>$fvf_main_audit_id));

        if($module_data->is_hierarchical_approval && !$auditdetaildata->approve_status){
            if($is_stage1_completed){
                $arg_apr = array("user_id"=>$user_id,"audit_id"=>$fvf_main_audit_id,"area_id"=>$auditdetaildata->area_id);
                $is_approve_btn = $this->FormViaFormMainModel->checkIsApproveBtn($arg_apr);
                $approve_data->is_apr_rjc_btn = $is_approve_btn;
            }
        }
        // end Approval data

        $auditdata = array();
        foreach ($auditdetail as $key => $value) {

            if($value->fvf_main_field_type == "Attachment"){
                $value->answer = $value->answer ?  site_url()."uploads/form_via_form/answertype_attachment/".$value->answer : "";
            }

            if($value->answer_image):
                $answer_image_ex = explode(',',$value->answer_image);
                $answer_multi = array();
                foreach($answer_image_ex as $multi_img):
                    $image_url_multi = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$multi_img;
                    if(file_exists($image_url_multi)):
                        $answer_multi[] = site_url().$image_url_multi;
                    endif;
                endforeach;
                $value->answer_image = implode(',',$answer_multi);
            endif;

            $option_audit = $this->FormViaFormMainModel->getFvFOptionAuditListApi($value->fvf_main_ans_id);
            $value->option_audit = $option_audit;

            $value->is_edit_icon = "0";
            $edit_arr = array("Textbox","Number","Dropdown","Checkbox","Radio","User","Resource","Date","DateTime","Scoring");
            if(in_array($value->fvf_main_field_type,$edit_arr) && !$value->task_responsibility_id && !$value->workflow_userids && $value->user_id == $user_id && $value->is_hide_question == 0){
                $is_edit_btn = $this->FormViaFormMainModel->checkAuditEditBtn(array("audit_id"=>$fvf_main_audit_id,"approve_status"=>$approve_data->approve_status));
                $value->is_edit_icon = $is_edit_btn ? "1" : "0";
            }

            if($value->fvf_main_field_type == "MultipleImage" && $value->answer):
                $answer_ex = explode(',',$value->answer);
                $answer_multi = array();
                foreach($answer_ex as $multi_img):
                    $image_url_multi = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$multi_img;
                    if(file_exists($image_url_multi)):
                        $answer_multi[] = site_url().$image_url_multi;
                    endif;
                endforeach;
                $value->answer = implode(',',$answer_multi);
            endif;

            $value->is_qty_apr_btn = 0;
            $field_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value->fvf_main_field_id),"is_value_approval")[0] ?? "";
            if($field_data->is_value_approval):
                $qty_data = $this->Sitefunction->fetchData("material_store",array("answer_id"=>$value->fvf_main_ans_id),"is_approved")[0] ?? "";
                $value->is_qty_apr_btn = $qty_data && !$qty_data->is_approved ? 1 : 0;
            endif;

            /* Planned Value*/
            $planned_value = $this->FormViaFormMainModel->getQuestionPlannedValueApi($value->fvf_main_field_id);
            $value->is_answer_color = "";
            if($planned_value && is_numeric($value->answer) && $value->answer > $planned_value):
                $value->is_answer_color = "#F54819";
            endif;
            /* end*/
            
            $auditdata[] = $value;
        }

        $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id,"is_QRscan"=>$is_QRscan,"fvf_section_id"=>$fvf_section_id);
        $task_data = $this->FormViaFormMainModel->getTaskListApi($array_arg);

        $ncformdata = "";
        if($task_data && $form_data->nc_form_id):
            $ncformdata = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$form_data->nc_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_id,fvf_main_form_name")[0] ?? "";
        endif;

        $task_detail = array();
        foreach ($task_data as $key => $value) {

            $value->is_task_submit = 0;
            $value->is_task_accept_btn = 0;
            $value->task_responsibility_name = "";
            $value->mobile_number = "";

            $value->task_assigned_by = $auditor_data ? $auditor_data->name : "";
            
            if($value->task_responsibility_id){
                $taskuser_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
                $value->task_responsibility_name = $taskuser_data ? $taskuser_data->firstname." ".$taskuser_data->lastname : "";
                $value->mobile_number = $taskuser_data ? $taskuser_data->mobile_number : "";
            }

            $workflow_userids_ex = $value->workflow_userids ? explode(',', $value->workflow_userids) : array();
            if(($value->task_responsibility_id == $user_id || in_array($user_id,$workflow_userids_ex)) && $value->task_status !=2){
                $value->is_task_submit = 1;
            }
            if($value->workflow_userids && $value->workflow_type && $value->task_status !=2){
                $value->task_responsibility_name = $this->User->getUsernamesFromIds($value->workflow_userids);

                $taskuser_data = $this->User->getUserdataFromId($workflow_userids_ex[0]);
                $value->mobile_number = $taskuser_data ? $taskuser_data->mobile_number : "";

                if(!$value->task_responsibility_id && count($workflow_userids_ex) > 1 && $value->is_task_submit){
                    $value->is_task_accept_btn = 1;
                    $value->is_task_submit = 0;
                }
            }
            if($value->task_responsibility_id && $value->task_responsibility_id != $user_id){
                $value->is_task_submit = 0;
            }
            $value->task_responsibility_name = $value->task_responsibility_name ? $value->task_responsibility_name : "";

            if($value->task_completion_image){
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/task_images/".$value->task_completion_image;
                $value->task_completion_image = file_exists($image_url) ?  site_url().$image_url : "";
            }
            
            $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value->question_id),'is_task_completion_image_required,is_dynamic_completion_date')[0] ?? "";
            $value->is_task_completion_image_required = $question_data->is_task_completion_image_required ?? "0";
            $value->is_dynamic_completion_date = $question_data->is_dynamic_completion_date ?? "0";

            if($value->task_completion_at){
                $value->task_completion_date = $value->task_completion_date." ".date("h:i A",strtotime($value->task_completion_at));
            }

            $value->is_task_release_btn = 0;
            if($value->is_nc_hold){
                $value->is_task_release_btn = ($user_id == $auditdetaildata->user_id) ? 1 : 0;
                $value->is_task_submit = 0;
            }

            /* NC approval flow */
            $value->is_nc_apr_btn = 0;
            $value->nc_approve_data = NULL;
            $nc_approvers_ex = $form_data->fvf_nc_approvers ? explode(',',$form_data->fvf_nc_approvers) : array();
            if(in_array($user_id,$nc_approvers_ex)){
                $arg_nc = array("fvf_main_ans_id"=>$value->fvf_main_ans_id);
                $value->nc_approve_data = $this->FormViaFormMainModel->ncApproveStatus($arg_nc);
                if($value->nc_approve_data && $value->task_status == 2):
                    $value->is_nc_apr_btn = in_array($value->nc_approve_data->nc_approve_status,[1,2]) ? 0 : 1;
                endif;
                if(!$value->nc_approve_data && $value->task_status == 2):
                    $value->is_nc_apr_btn = 1;
                endif;
            }
            /* end NC */

            /* NC Form Flow */
            $ncform_obj = (object)array();
            if($ncformdata):
                $ncform_obj->nc_id = $value->fvf_main_ans_id;
                $ncauditdata = $this->Sitefunction->fetchData("form_via_form_main_audits",array("nc_id"=>$ncform_obj->nc_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_audit_id")[0] ?? "";
                $ncform_obj->nc_form_id = $ncformdata->fvf_main_form_id ?? 0;
                $ncform_obj->nc_form_name = $ncformdata->fvf_main_form_name ?? "";
                $ncform_obj->is_nc_form_btn = !$ncauditdata && !$value->is_task_accept_btn && $value->is_task_submit ? 1 : 0;
                $ncform_obj->is_nc_detail_btn = $ncauditdata ? 1 : 0;
                $ncform_obj->nc_audit_id = $ncauditdata->fvf_main_audit_id ?? "";
                $value->is_task_submit = 0;
            endif;
            $value->ncform_obj = $ncform_obj;
            /* End nc flow */

            $task_detail[] = $value;
        }

        $is_action_tab = $this->FormViaFormMainModel->checkIsNCAudit($fvf_main_audit_id,$is_QRscan);

        $fvf_main_form_name = $form_data ? $form_data->fvf_main_form_name : "";
        $module_id = $form_data ? $form_data->module_id : "";
        $fvf_main_form_id = $form_data ? $form_data->fvf_main_form_id : "";
        $audited_by = $auditor_data ? $auditor_data->name : "";
        $audited_date = $auditdetaildata->created_at;
        $audit_status_name = "Submitted";
        $task_status_name = $this->FormViaFormMainModel->checkTaskStatus($fvf_main_audit_id);
        $task_status = ($task_status_name == 'Completed') ? 2 : 0;

        $auditor_signature = "";
        if($auditdetaildata->auditor_signature){
            $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/auditor_signature/".$auditdetaildata->auditor_signature;
            $auditor_signature = file_exists($image_url) ?  site_url().$image_url : "";
        }

        $other_data = (object) array("is_action_tab"=>$is_action_tab,"is_approve_tab"=>$is_approve_tab,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_name"=>$fvf_main_form_name,"fvf_main_form_id"=>$fvf_main_form_id,"module_id"=>$module_id,"auditor_signature"=>$auditor_signature,"is_draft_save"=>$auditdetaildata->is_draft_save,"is_section_wise_audit"=>$form_data->is_section_wise_audit,"audited_by"=>$audited_by,"audited_date"=>$audited_date,"audit_status_name"=>$audit_status_name,"task_status_name"=>$task_status_name,"task_status"=>$task_status);

        $this->load->model("ChecksheetAuditModel");
        $array_infra = array("site_id"=>$auditdetaildata->site_id,"plant_id"=>$auditdetaildata->plant_id,"area_id"=>$auditdetaildata->area_id,"resource_id"=>$auditdetaildata->resource_id,"subresource_id"=>$auditdetaildata->subresource_id);
        $infra_data = $this->ChecksheetAuditModel->getInfraDataName($array_infra);

        $infra_data->resource_question = $auditdetaildata->resource_question ?? "";
        $infra_data->subresource_question = $auditdetaildata->subresource_question ?? "";
        $infra_data->proxydate_question = $auditdetaildata->proxydate_question ?? "";
        $infra_data->proxy_date = $auditdetaildata->proxy_date ?? "";
        $other_data->resource_question = $infra_data->resource_question ?? "";
        $other_data->resource_name = $infra_data->resource_name ?? "";

        $other_data->is_onlyNcDetail = 0;
        if($module_data->is_onlyNcDetail && $decodedToken->user_role !=5 && $user_id != $auditdetaildata->user_id && count($task_data) > 0):
            $other_data->is_onlyNcDetail = 1;
        endif;

        $infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$decodedToken->company_id,"label_type"=>"infra"));
        $infra_data->site_label = $infra_label->site;
        $infra_data->plant_label = $infra_label->plant;
        $infra_data->area_label = $infra_label->area;

        $data = array("audit_detail"=>$auditdata,"task_detail"=>$task_detail,"approve_detail"=>$approve_data,"other_data"=>$other_data,"infra_data"=>$infra_data,"approval_history"=>$approval_history);

        $status = "success";
        $message = "Audit detail listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function mainFormAuditTodoList_get()
    {
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        
        if(!$module_id || !$user_id)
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

        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"company_id"=>$decodedToken->company_id);
        $auditlist = $this->FormViaFormMainModel->getMainAuditListApi($array_arg); 

        if(count($auditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  

        $data = array();

        foreach ($auditlist as $key => $value) {
            $value->answer = $value->answer ? $value->answer : "";
            $value->audit_status_name = "Submitted";
            
            $value->task_status_name = $this->FormViaFormMainModel->checkTaskStatus($value->fvf_main_audit_id);
            $value->task_status = ($value->task_status_name == 'Completed') ? 2 : 0;

            $value->is_action_tab = $this->FormViaFormMainModel->checkIsNCAudit($value->fvf_main_audit_id);
            $value->is_approve_tab = !$value->approver_users ? 0 : 1;

            $value->answer = "";
            if($value->is_display_resource && $value->resource_id){
                $resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value->resource_id);
                $value->answer = $resource_data ? $resource_data->location_name : "";
            }else if($value->fvf_form_main_question){
                $array_arg = array("fvf_main_field_id"=>$value->fvf_form_main_question,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
                $value->answer = $this->FormViaFormMainModel->formMainQuestionAnswer($array_arg);
            }
            
            $value->fvf_main_field_option_color = $this->FormViaFormMainModel->getFvFAnswerColor($value->fvf_main_audit_id);

            $value->fvf_form_main_image_question_image = "";
            $image_questiondata = $this->FormViaFormMainModel->getfvfMainImageQuestionImage($value->fvf_form_main_image_question,$value->fvf_main_audit_id);
            if($image_questiondata && $image_questiondata->answer_image){
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$image_questiondata->answer_image;
                $value->fvf_form_main_image_question_image = file_exists($image_url) ?  site_url().$image_url : "";
            }
            
            $array_arg = array("fvf_main_form_id"=>$value->fvf_main_form_id,"fvf_main_audit_id"=>$value->fvf_main_audit_id,"user_id"=>$user_id);
            $subform_data = $this->FormViaFormSubModel->getSubFormStatusTodoList($array_arg);
            if($subform_data){
                $value->subform_data = $subform_data;
                $data[] = $value;
            }
        }

        $status = "success";
        $message = "Audit listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function formDetail_get($fvf_main_form_id){

        $user_id = $this->input->get("user_id");

        if(!$fvf_main_form_id || !$user_id)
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
        
        $formdata = $this->FormViaFormMainModel->getMainFormDetailApi($fvf_main_form_id);

        if(!$formdata){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Form data.";
        $techfiles = $formdata;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function draftDelete_post()
    {
        $user_id = $this->input->post("user_id");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

        if(!$fvf_main_audit_id || !$user_id){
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

        $is_deleted = $this->db->query("DELETE FROM form_via_form_main_audits WHERE fvf_main_audit_id = '".$fvf_main_audit_id."' AND is_draft_save = 1");
        
        $status = "success";
        $message = "Draft deleted.";
        $techfiles = (object) array("is_deleted"=>$is_deleted);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function answerDataEditView_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $fvf_main_ans_id = trim($this->input->get("fvf_main_ans_id"));
        
        if(!$user_id || !$fvf_main_ans_id) {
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
        
        $answer_data = $this->FormViaFormMainModel->getAnswerDataEditView(array("fvf_main_ans_id"=>$fvf_main_ans_id));

        if(!$answer_data){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $answer_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function answerDataEditStore_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $fvf_main_ans_id = trim($this->input->post("fvf_main_ans_id"));
        $answer = trim($this->input->post("answer"));
        $is_value = trim($this->input->post("is_value"));
        
        if(!$user_id || !$fvf_main_ans_id) {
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
        
        $update_ans = array("answer"=>$answer);
        
        if($is_value || $is_value == 0):
            $update_ans['is_value'] = $is_value;
        endif;

        $is_updated = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$update_ans);

        if(!$is_updated){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $auditIdQueue = $this->Sitefunction->getAuditId($fvf_main_ans_id);
        if($auditIdQueue)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormMainControllerApi_new.php > answerDataEditStore_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }

        // Insert edit logs
        $insert_log = array("user_id"=>$user_id,"answer_id"=>$fvf_main_ans_id,"created_at"=>CURRENT_DATETIME);
        $this->Sitefunction->insertData("form_via_form_main_audit_answer_edit_logs",$insert_log);

        $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_ans_id"=>$fvf_main_ans_id),"fvf_main_audit_id")[0] ?? "";
        if($audit_data->fvf_main_audit_id){
            $update_adt = array("is_hide_inserted"=>0);
            $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$audit_data->fvf_main_audit_id,$update_adt);
        }

        $status = "success";
        $message = "Answer Updated";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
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

        $fixed_cmp_length = 8;
        $total_str_length = strlen($form_unique_number);
        $form_unique_number = substr($form_unique_number,0,$fixed_cmp_length);
        $form_unique_number_trim = strlen(trim($form_unique_number));
        if($form_unique_number_trim < $total_str_length):
            $add_space = $fixed_cmp_length - $form_unique_number_trim;
            $spaces_extra = str_repeat('&nbsp;', $add_space);
            $form_unique_number_new = trim($form_unique_number).$spaces_extra;
        endif;

        //$form_unique_number = substr($form_unique_number,0,18);
        
        $arg_check = array("deleted_at"=>"0000-00-00 00:00:00","form_unique_number LIKE "=>$form_unique_number);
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

    /* NC approval */
    public function fvmNCApprove_post()
    {
        $user_id = $this->input->post("user_id");
        $nc_approve_status = $this->input->post("nc_approve_status");
        $nc_approver_remark = $this->input->post("nc_approver_remark");
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");

        if(!$nc_approve_status || !$user_id || !$fvf_main_ans_id){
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

        $nc_approve_insert = array(
            "fvf_main_ans_id"=>$fvf_main_ans_id,
            "nc_approve_status"=>$nc_approve_status,
            "nc_approver_remark"=>$nc_approver_remark,
            "nc_approver_id"=>$user_id,
            "nc_audit_type"=>"main",
            "nc_approval_stage"=>1,
            "created_at"=>CURRENT_DATETIME
        );
        $this->Sitefunction->insertData("form_via_form_nc_approvers",$nc_approve_insert);

        $approve_status_name  = $nc_approve_status == 1 ? "NC Approved" : ($nc_approve_status == 3 ? "NC Return" : "NC Rejected");

        if($nc_approve_status == 3){
            $update_nc = array("task_status"=>1);
            $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$update_nc);
        }

        $auditIdQueue = $this->Sitefunction->getAuditId($fvf_main_ans_id);
        if($auditIdQueue)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormMainControllerApi_new.php > fvmNCApprove_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }

        $status = "success";
        $message = $approve_status_name." successfully.";
        $techfiles = (object) array("fvf_main_ans_id"=>$fvf_main_ans_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    /* end Nc approval */

    public function fvmMaterialQtyApprove_post()
    {
        $user_id = $this->input->post("user_id");
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $is_approved = $this->input->post("is_approved"); // 2 as Rejected ,1 as Approved 
        
        if(!$user_id || !$fvf_main_ans_id){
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
        
        $update_qty = array(
            "is_approved"=>$is_approved ?? 0,
        );
        $this->Sitefunction->updateData("material_store","answer_id",$fvf_main_ans_id,$update_qty);
        $approve_status_name  = $is_approved == 1 ? "Approved" : "Rejected";

        $update_ans = array("is_value_approved"=>$is_approved ?? 0,"is_value_approvedby"=>$user_id);
        $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$update_ans);
        
        $auditIdQueue = $this->Sitefunction->getAuditId($fvf_main_ans_id);
        if($auditIdQueue)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormMainControllerApi_new.php > fvmMaterialQtyApprove_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }

        $status = "success";
        $message = $approve_status_name." successfully.";
        $techfiles = (object) array("fvf_main_ans_id"=>$fvf_main_ans_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>