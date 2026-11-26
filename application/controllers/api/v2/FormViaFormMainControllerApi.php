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
        $location_qrcode_id = trim($this->input->get("location_qrcode_id"));
        $form_unique_number = $this->input->get("form_unique_number");

        //vipin@23Mar2024
        $offset = $this->input->get("offset");
        
        //vipin@26Mar2024
        $filter_search = $this->input->get("filter_search");

        //@mitesh@31072026#MyFormsNewUI - web sends include_uat=1; mobile omits it and stays Live only
        $include_uat = $this->input->get("include_uat");
        $sort = $this->input->get("sort");
                
        if(!$user_id || !$module_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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

        //@kiran@29012025#checkmodulestatusapi - Bug :- If the module is disabled, the user should not be able to perform submissions
        $moduleData = $this->FormViaFormMainModel->checkModuleStatusApi($module_id);
        if(!$moduleData){
            $status = "error";
            $message = "This module has been disabled by Admin.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        //end

        //#vipin@23Mar2024
        $pagelimit = 20;
        
        $array_arg = array(
            "company_id"=>$decodedToken->company_id,
            "module_id"=>$module_id,
            "user_id"=>$user_id,
            "location_qrcode_id"=>$location_qrcode_id,
            "form_unique_number"=>$form_unique_number,
            "offset"=>$offset,
            "pagelimit"=>$pagelimit,
            "filter_search"=>$filter_search,
            "include_uat"=>$include_uat,
            "sort"=>$sort,
        );
        $data = $this->FormViaFormMainModel->getMainFormListApi($array_arg);
        //@mitesh@01102026#MyFormsCountsAlways - counts are returned for every caller; include_uat still controls the list
        $formCounts = $this->FormViaFormMainModel->getMainFormListCountsApi($array_arg);
        //@mitesh@01102026#MyFormsUatLabel - label copy only; status 15 still means Under UAT
        $uatStatusText = 'Awaiting UAT';

        if(count($data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $returnData = array(
                'status'=>$status,
                'message'=>$message,
                'Root'=>$techfiles,
                'form_counts'=>$formCounts,
                'uat_status_text'=>$uatStatusText
            );
            $this->response($returnData, 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $data;

        $returnData = array(
            'status'=>$status,
            'message'=>$message,
            'Root'=>$techfiles,
            'form_counts'=>$formCounts,
            'uat_status_text'=>$uatStatusText
        );

        //vipin@23Mar2024
        if($offset !==''):
            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;
            $returnData['is_more_data'] = $is_more_data;
            $returnData['offset'] = $offset;
        endif;

        $this->response($returnData, 200);
    }
        
    public function mainFormAuditList_get()
    {
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $filter_search = $this->input->get("filter_search");
        $offset = $this->input->get("offset");
        $activity_type = $this->input->get("activity_type");
        $is_totalaudit = $this->input->get("is_totalaudit");//used inweb for pagination
        
        if(!$module_id || !$user_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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
        
        //Render limit chnages 12 to 50 (subhanhsu)
        $pagelimit = 10;

        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"company_id"=>$decodedToken->company_id,"user_role"=>$decodedToken->user_role,"filter_search"=>$filter_search,"offset"=>$offset,"pagelimit"=>$pagelimit,"activity_type"=>$activity_type);
        $auditlist = $this->FormViaFormMainModel->getMainAuditListApi($array_arg);
        //@kiran@13-7-2023 for web return count of all audits
        $total_auditcount = 0;
        if($is_totalaudit == 1):
            $array_arg['is_totalaudit'] = 1;
            $total_auditcount = $this->FormViaFormMainModel->getMainAuditListApi($array_arg);
        endif;
        //End

        if(count($auditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  

        $data = array();

        foreach ($auditlist as $key => $value) {

            $value->area_name = "";
            if($value->area_id){
                $res = $this->db->query("SELECT department_name as area_name FROM departments WHERE department_id = '".$value->area_id."'");
                $value->area_name = $res->num_rows() > 0 ? $res->row()->area_name : "";
            }

            $value->linked_mainaudit_id = $value->linked_mainaudit_id ? $value->linked_mainaudit_id : ''; 
            
            $value->answer = $value->answer ? $value->answer : "";
            $value->audit_status_name = "Submitted";
            
            $value->task_status_name = $this->FormViaFormMainModel->checkTaskStatus($value->fvf_main_audit_id);
            $value->task_status = ($value->task_status_name == 'Completed') ? 2 : 0;

            $value->is_action_tab = $this->FormViaFormMainModel->checkIsNCAudit($value->fvf_main_audit_id);
            $value->is_approve_tab = !$value->approver_users ? 0 : 1;
            // get SKU in activity list #vipin@21Aug2023
            $value->sku_name = "";
            if($value->sku_id):
                $sku_data = $this->Sitefunction->fetchData("material_types",array("materialtype_id"=>$value->sku_id),"material_type")[0] ?? "";
                $value->sku_name = $sku_data->material_type ?? "";
            endif;
            /* Answer Display Logic */
            $resource_answer = "";
            $question_answer = "";
            $value->resource_name = "";
            if($value->resource_id):
                $resource_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$value->resource_id),"location_name")[0] ?? "";
                $value->resource_name = $resource_data->location_name ?? "";
            endif;
            if($value->is_display_resource && $value->resource_id){
                $resource_answer = $resource_data ? $resource_data->location_name : "";
            }
            if($value->fvf_form_main_question){
                $array_arg = array("fvf_main_field_id"=>$value->fvf_form_main_question,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
                $question_answer = $this->FormViaFormMainModel->formMainQuestionAnswer($array_arg);
            }
            $value->answer = ($resource_answer && $question_answer) ? $resource_answer."-".$question_answer : ( ($resource_answer) ? $resource_answer : $question_answer);
            /* End */

            //masking of form name #vipin@27mar2023
            if($value->is_checksheet_display_type == 2 && !empty($value->checksheet_masking_name)){
                $value->fvf_main_form_name = $value->checksheet_masking_name;
            }

            if($value->is_checksheet_display_type == 3 && !empty($value->is_checksheet_question)){
                $array_arg = array("fvf_main_field_id"=>$value->is_checksheet_question,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
                $masking_question_answer = $this->FormViaFormMainModel->formMainQuestionAnswer($array_arg);
                if($masking_question_answer != ''){
                    $value->fvf_main_form_name = $masking_question_answer;
                }
            }
            //end of masking of form name

            $value->fvf_main_field_option_color = $this->FormViaFormMainModel->getFvFAnswerColor($value->fvf_main_audit_id);
            
            $value->fvf_form_main_image_question_image = "";
            $image_questiondata = $this->FormViaFormMainModel->getfvfMainImageQuestionImage($value->fvf_form_main_image_question,$value->fvf_main_audit_id);
            if($image_questiondata && $image_questiondata->answer_image){
                $image_url = $this->ImageUpload->getAnswerImageUrl($image_questiondata->answer_image,$value->created_at);
                $value->fvf_form_main_image_question_image = $image_url ? $image_url : "";
            }

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->user_id),"firstname,lastname")[0] ?? "";
            $value->audited_by = $auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : "";

            $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$value->fvf_main_audit_id.".png";
            $value->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';

            $value->is_clone_icon = "1";

            if($value->audit_duration):
                $seconds_auration = strtotime($value->audit_duration) - strtotime('TODAY');
                $value->audit_duration = $this->Sitefunction->convertSecondsToHMS($seconds_auration);
            endif;
                        
            //@kiran@15-6-23 Scoring display issue
            $argscore = array("form_id"=>$value->fvf_main_form_id,"audit_id"=>$value->fvf_main_audit_id);
            $scoring_max_range = $this->FormViaFormMainModel->getFormMaxScore($argscore);
            $actual_score = $this->FormViaFormMainModel->getAuditActualScore($argscore);
            if($actual_score !==false && $scoring_max_range > 0){
               $actual_score = $actual_score !=='' ? $actual_score : 0;
               $value->actual_max_score = $actual_score.'/'.$scoring_max_range;
            }else{
               $value->actual_max_score = 'NA'; 
            }

            $value->is_pending_ext_form = 0;
            $value->process_cate_auditcolor = "";

            //Pending-dot and activity color enabled in web-audit
            /*if($is_totalaudit && $activity_type == 1):
                //@kiran@05072023 - Show yellow icon in activity list if there is any pending secondary or subform to submit
                $this->load->model('FormViaFormSecondaryModel');
                $value->is_pending_ext_form = $this->FormViaFormSecondaryModel->checkAnyPendingForm((object)array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id));
                //@kiran@12072023 - Process-Categorization (Show Activity block color dynamic)
                $value->process_cate_auditcolor = $this->FormViaFormMainModel->getProcessCateAuditColor((object)array("audit_id"=>$value->fvf_main_audit_id,"form_id"=>$value->fvf_main_form_id));
            endif;*/

                        
            $data[] = $value;
        }

        $is_more_data = false;
        if($offset !==''):
            $datacount = count($data);
            $is_more_data = $datacount == $pagelimit ? true : $is_more_data;
            $offset = $datacount + (int) $offset;
        endif;

        $status = "success";
        $message = "Audit listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,"offset"=>$offset,"total_auditcount"=>$total_auditcount,"is_more_data"=>$is_more_data,'Root'=>$techfiles), 200);
    }
    
    public function uploadTempImage_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $date = trim($this->input->post("date"));
        $is_attachment = trim($this->input->post("is_attachment"));//Pass 1 in case of call api for answer attachment
        $is_open_url = trim($this->input->post("is_open_url"));
        
        if(!$user_id  || !$_FILES['audit_temp_image'] || !$_FILES['audit_temp_image']['tmp_name']) {
            $status = 'incomplete';
            // $message = 'Please complete all fields.';
            $message = 'Image upload failed. Please check your internet connection or try a again.'; //@kiran@20032026 - HUL nesa
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization']) && !$is_open_url) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        if(!$is_open_url){
            $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
            
            if (!$decodedToken) {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
                $techfiles = array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }

        $audit_temp_image = '';
        $audit_temp_image_url = '';
        $date = $date ? date('Y-m-d',strtotime($date)) : date('Y-m-d',strtotime(CURRENT_DATETIME));
        if(isset($_FILES['audit_temp_image']) && $_FILES['audit_temp_image'] !=''){
            $upload_path = ANSWER_IMAGE_PATH;
            $argimg = (object)array("fileName"=>'audit_temp_image',"upload_path"=>$upload_path,"is_date"=>1,"date"=>$date);//is_date=>1
            $audit_temp_image = $this->ImageUpload->imageUploadNew($argimg);
            $audit_temp_image_url = $this->ImageUpload->getAnswerImageUrl($audit_temp_image,$date);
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
        $is_open_url = trim($this->input->post("is_open_url"));
        
        if(!$user_id  || !$_FILES['audit_temp_file'] || !$_FILES['audit_temp_file']['tmp_name']) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization']) && !$is_open_url) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);

            $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
            if (!$decodedToken) {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
                $techfiles = array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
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
            $message = $this->ImageUpload->uploadFailureReason('audit_temp_file');
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "File uploaded";
        $techfiles = (object) array("audit_temp_file"=>$audit_temp_file,"audit_temp_file_url"=>$audit_temp_file_url);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    // @Nilesh@29062026##-upload Voice Recording file 
    public function uploadVoiceRecordingFile_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $date = trim($this->input->post("date"));
        $is_open_url = trim($this->input->post("is_open_url"));
        
        if(!$user_id  || !$_FILES['audit_temp_voice_record_file'] || !$_FILES['audit_temp_voice_record_file']['tmp_name']) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $allowed_voice_extensions = ['mp3', 'wav', 'm4a', 'caf', 'amr', 'aac', 'ogg', 'webm', 'acc','mp42'];

        $file_name = $_FILES['audit_temp_voice_record_file']['name'];
        $tmp_name = $_FILES['audit_temp_voice_record_file']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_voice_extensions, true)) {
            $status = 'error';
            $message = 'Only voice recording files are allowed.';
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization']) && !$is_open_url) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        if(!$is_open_url){
            $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
            
            if (!$decodedToken) {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
                $techfiles = array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }

        $audit_temp_voice = '';
        $audit_temp_voice_url = '';
        $date = $date ? date('Y-m-d',strtotime($date)) : date('Y-m-d',strtotime(CURRENT_DATETIME));
        if(isset($_FILES['audit_temp_voice_record_file']) && $_FILES['audit_temp_voice_record_file'] !=''){
            $upload_path = ANSWER_IMAGE_PATH;
            $argimg = (object)array("fileName"=>'audit_temp_voice_record_file',"upload_path"=>$upload_path,"is_date"=>1,"date"=>$date);//is_date=>1
            $audit_temp_voice = $this->ImageUpload->imageUploadNew($argimg);
            // echo $audit_temp_voice;exit;
            $audit_temp_voice_url = $this->ImageUpload->getAnswerImageUrl($audit_temp_voice,$date);
        }
        
        if(!$audit_temp_voice){
            $status = "error";
            $message = "Something went wrong";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Voice recording uploaded";
        $techfiles = (object) array("audit_temp_voice"=>$audit_temp_voice,"audit_temp_voice_url"=>$audit_temp_voice_url);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    // @Nilesh@end

    //New
    public function fvmAuditApprove_post()
    {
        $user_id = $this->input->post("user_id");
        $approve_status = $this->input->post("approve_status");// 1,2
        $approver_remark = $this->input->post("approver_remark");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

        if(!$user_id || !$fvf_main_audit_id || !$approve_status) 
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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

        /*$check_approved = $this->Sitefunction->fetchData("form_via_form_audit_approvers",array("audit_id"=>$fvf_main_audit_id),"id")[0] ?? "";
        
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
        }*/

        //Commented by:@kiran@20112023
        /*if(!$hierarchical_approval_data){
            $audit_approve = array(
                "approve_status"=>$approve_status,
                "approver_remark"=>$approver_remark,
                "approver_id"=>$user_id,
                "approved_at"=>CURRENT_DATETIME
            );
            $up_res = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$audit_approve);
        }*/
        
        //@kiran@20112023
        $audit_approve = array(
            "approve_status"=>$approve_status,
            "approver_remark"=>$approver_remark,
            "approver_id"=>$user_id,
            "approved_at"=>CURRENT_DATETIME
        );
        $up_res = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$audit_approve);
        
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

        //@kiran@13032024#supplierapproveredit-This parameter is used to enable the edit functionality for approvers in the HeroMoto supplier audit report. 
        $is_supplier_report = $this->input->get("is_supplier_report"); 

        if(!$fvf_main_audit_id || !$user_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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

        $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$auditdetaildata->fvf_main_form_id),"fvf_main_form_id,fvf_main_form_name,approver_users,module_id,is_section_wise_audit,fvf_nc_approvers,nc_form_id,edit_option_disable")[0] ?? "";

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


        //@kiran@31072023 - New edit-icon based on conditions
        $is_edit_icon_new = "1";
        // if($auditdetaildata->is_secondary_audit !=1): // remove if condition by vipin as secondary form have same condition of main form
            $argedt = (object)array("audit_id"=>$auditdetaildata->fvf_main_audit_id,"form_id"=>$auditdetaildata->fvf_main_form_id,"auditor_id"=>$auditdetaildata->user_id,"user_id"=>$user_id,"approve_status"=>$auditdetaildata->approve_status,"nc_form_id"=>$form_data->nc_form_id);
            //@kiran@13032024#supplierapproveredit-allow audit edit for apprver heromoto
            $argedt->is_approver =  $is_supplier_report ? $approve_data->is_apr_rjc_btn : 0;
            //End
            $is_edit_icon_new = $this->FormViaFormMainModel->isEditBtnApi($argedt);
        // endif;
        //add for edit option disable for checksheet #vipin@19Dec2023
        if($form_data->edit_option_disable == 1):
            $is_edit_icon_new = 0;
        endif;

        $auditdata = array();
        foreach ($auditdetail as $key => $value) {

            if($value->fvf_main_field_type == "Attachment"){
                $value->answer = $value->answer ?  site_url()."uploads/form_via_form/answertype_attachment/".$value->answer : "";
            }

            if($value->answer_image):
                $answer_image_ex = explode(',',$value->answer_image);
                $answer_multi = array();
                foreach($answer_image_ex as $multi_img):
                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img,$auditdetaildata->created_at);
                    if($image_url_multi):
                        $answer_multi[] = $image_url_multi;
                    endif;
                endforeach;
                $value->answer_image = implode(',',$answer_multi);
            endif;

            //Commented @kiran@31072023
            /*$value->is_edit_icon = "0";
            $edit_arr = array("Textbox","Number","Dropdown","Checkbox","Radio","User","Resource","Date","DateTime","Scoring");
            if(in_array($value->fvf_main_field_type,$edit_arr) && $value->task_status <= 1 && $value->user_id == $user_id && !$value->workflow_userids && $value->is_hide_question == 0){
                $is_edit_btn = $this->FormViaFormMainModel->checkAuditEditBtn(array("audit_id"=>$fvf_main_audit_id,"approve_status"=>$approve_data->approve_status));
                $value->is_edit_icon = $is_edit_btn ? "1" : "0";
            }*/

            //@kiran@31072023 - Is edit icon
            $value->is_edit_icon = $is_edit_icon_new;
            // add no_answer_type #vipin@31Oct2023
            // add time and shift #vipin@16Jan2024
            // add Bluetooth @kiran@29012024
            $edit_arr = array("Textbox","Number","Dropdown","Checkbox","Radio","User","Resource","Date","DateTime","Scoring","Linked","no_answer_type","Time", "Shift","Bluetooth");
            if(!in_array($value->fvf_main_field_type,$edit_arr)):
                $value->is_edit_icon = "0";
            endif;
            // if nc marked for number and radio type answer then disable edit #vipin@08feb2024
            if($value->is_nc_marked == '1' && in_array($value->fvf_main_field_type,array("Number","Radio","Dropdown"))){
                $value->is_edit_icon = "0";
            }

            $option_audit_data = array();
            if($value->fvf_main_field_type == 'Dropdown'):
                $option_audit = $this->FormViaFormMainModel->getFvFOptionAuditListApi($value->fvf_main_ans_id,$value->fvf_main_field_option_id);
                foreach($option_audit as $op_audit):
                    $op_audit->is_edit_icon_hideqn = "0";
                    if($op_audit->answer_type == 'Image' && $op_audit->fvf_main_op_quest_answer):
                        $op_audit->fvf_main_op_quest_answer = $this->ImageUpload->getAnswerImageUrl($op_audit->fvf_main_op_quest_answer,$auditdetaildata->created_at);
                    endif;
                    $edit_arr = array("Textbox","Number","Dropdown","Checkbox","Radio","Date","DateTime","Image");
                    if(in_array($op_audit->answer_type,$edit_arr) && $user_id == $auditdetaildata->user_id):
                        $op_audit->is_edit_icon_hideqn = $is_edit_icon_new ? "1" : "0";
                    endif;
                    $option_audit_data[] = $op_audit;
                endforeach;
            endif;
            $value->option_audit = $option_audit_data;

            if($value->fvf_main_field_type == "MultipleImage" && $value->answer):
                $answer_ex = explode(',',$value->answer);
                $answer_multi = array();
                foreach($answer_ex as $multi_img):
                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img,$auditdetaildata->created_at);
                    if($image_url_multi):
                        $answer_multi[] = $image_url_multi;
                    endif;
                endforeach;
                $value->answer = implode(',',$answer_multi);
            endif;

            $value->is_qty_apr_btn = 0;
            $field_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value->fvf_main_field_id),"is_value_approval,order_sequence,scoring_max_range,number_min_range,number_max_range,qrcode_type")[0] ?? "";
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
            
            //@kiran@08082023 - Show Outrange answer color-red
            if($field_data->number_min_range !=='' && $field_data->number_max_range && $value->fvf_main_field_type == 'Number'):
                $value->is_answer_color = ($value->answer < $field_data->number_min_range || $value->answer > $field_data->number_max_range) ? "#F54819" : $value->is_answer_color;
            endif;
            //End

            //@kiran : Proper Sequencing of Section and Question
            $section_data = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$value->fvf_section_id),"order_sequence")[0] ?? "";
            $value->order_sequence_question = $field_data->order_sequence ?? 0;
            $value->order_sequence_section = $section_data->order_sequence ?? 0;

            //@kiran : Scoring answer show score max range
            if($value->fvf_main_field_type == 'Scoring' && $field_data->scoring_max_range):
                $value->answer = $value->answer !=='' ? $value->answer." / ".$field_data->scoring_max_range : ($value->is_na ? $value->is_na : '');
            endif;

            //@kiran@25012024-QrCode answer pass actual name based on id
            if($value->fvf_main_field_type == 'QrCode' && $value->answer):
                if($field_data->qrcode_type == 'resource'):
                    $locationName = $this->Sitefunction->fetchData("locations",array("location_id"=>$value->answer),"location_name")[0]->location_name ?? "";
                    $value->answer = $locationName;
                endif;
                if($field_data->qrcode_type == 'model'):
                    $modelName = $this->Sitefunction->fetchData("tbl_mould_planning",array("mould_id"=>$value->answer),"mould_name")[0]->mould_name ?? "";
                    $value->answer = $modelName;
                endif;
            endif;
            //End
            
            //@kiran@27-6-23 Answer as NA if is_na marked
            $value->answer = $value->is_na ? $value->is_na : $value->answer;

            $auditdata[] = $value;
            
        }

        $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id,"is_QRscan"=>$is_QRscan,"fvf_section_id"=>$fvf_section_id);
        $task_data = $this->FormViaFormMainModel->getTaskListApi($array_arg);

        $ncformdata = "";
        if($task_data && $form_data->nc_form_id):
            $ncformdata = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$form_data->nc_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_id,fvf_main_form_name,is_allow_multiple_audit")[0] ?? "";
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
            if($value->workflow_userids && $value->workflow_type && $value->task_status !=2 && !$value->task_responsibility_id){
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
            
            //@kiran@11-08-2023 - NC-form based on answer action workflow
            if($value->workflow_ncform_id):
                $ansFormData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->workflow_ncform_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_id,fvf_main_form_name")[0] ?? "";
                $ncformdata = $ansFormData ?? $ncformdata;
            endif;
            //@End@ans-workflow

            $ncform_obj = (object)array();
            if($ncformdata):
                $ncform_obj->nc_id = $value->fvf_main_ans_id;
                $ncauditdata = $this->Sitefunction->fetchData("form_via_form_main_audits",array("nc_id"=>$ncform_obj->nc_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_audit_id,COUNT(fvf_main_audit_id) as total_audit,user_id as auditor_id,created_at")[0] ?? "";
                $ncform_obj->nc_form_id = $ncformdata->fvf_main_form_id ?? 0;
                $ncform_obj->nc_form_name = $ncformdata->fvf_main_form_name ?? "";
                $ncform_obj->is_nc_form_btn = !$ncauditdata->fvf_main_audit_id && !$value->is_task_accept_btn && $value->is_task_submit ? 1 : 0;
                $ncform_obj->is_nc_detail_btn = $ncauditdata->fvf_main_audit_id ? 1 : 0;
                $ncform_obj->nc_audit_id = $ncauditdata->fvf_main_audit_id ?? "";
                
                //@kiran@30112023
                $ncform_obj->is_allow_multiple_audit = $ncformdata->is_allow_multiple_audit;
                $ncform_obj->total_audit = $ncauditdata ? (int)$ncauditdata->total_audit : 0;
                
                $ncform_obj->lastaudit_data = (object)array();
                if($ncauditdata->fvf_main_audit_id):
                    $audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$ncauditdata->auditor_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$ncauditdata->fvf_main_audit_id.".png";
                    $auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
                    $ncform_obj->lastaudit_data = (object) array(
                        "fvf_main_audit_id"=>$ncauditdata->fvf_main_audit_id,
                        "created_at"=>$ncauditdata->created_at,
                        "total_audit"=>$ncform_obj->total_audit,
                        "auditQRcode"=>$auditQRcode,
                        "audited_by"=>$audited_by
                    );
                endif;

                $value->is_task_submit = 0;
            endif;
            $value->ncform_obj = $ncform_obj;
            /* End nc flow */

            //@kiran show answer image in task detail
            if($value->answer_image):
                $answer_image_ex = explode(',',$value->answer_image);
                $answer_multi = array();
                foreach($answer_image_ex as $multi_img):
                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img,$auditdetaildata->created_at);
                    if($image_url_multi):
                        $answer_multi[] = $image_url_multi;
                    endif;
                endforeach;
                $value->answer_image = implode(',',$answer_multi);
            endif;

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
        
        $array_arg1 = array("fvf_main_audit_id" => $fvf_main_audit_id);
        $this->db->select('audit_duration');
        $res = $this->db->get_where('form_via_form_main_audits', $array_arg1);
        $audit_duration = $res->result()[0]->audit_duration; 
        if($audit_duration):
                $seconds_auration = strtotime($audit_duration) - strtotime('TODAY');
                $actual_duration = $this->Sitefunction->convertSecondsToHMS($seconds_auration);
            endif;
        

        /*$this->db->select_sum('scoring_max_range');
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->like('fvf_main_field_type', 'Scoring');
        $res = $this->db->get('form_via_form_main_fields'); 
        $scoring_max_range = $res->result()[0]->scoring_max_range;
        
        $this->db->select_sum('answer');
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->like('fvf_main_field_type', 'Scoring');
        $answer = $this->db->get('form_via_form_main_audit_answers'); 
        $actual_score = $answer->result()[0]->answer; */
        
        $argscore = array("form_id"=>$fvf_main_form_id,"audit_id"=>$fvf_main_audit_id);
        $scoring_max_range = $this->FormViaFormMainModel->getFormMaxScore($argscore);
        $actual_score = $this->FormViaFormMainModel->getAuditActualScore($argscore);
        if($actual_score !==false && $scoring_max_range > 0){
           $actual_score = $actual_score !=='' ? $actual_score : 0; 
           $actual_max_score = $actual_score.'/'.$scoring_max_range;
           //@kiran added below two lines for showing percentage
           $score_percentage = number_format( ( ($actual_score / $scoring_max_range) * 100),2);
           $actual_max_score = $actual_max_score." (".$score_percentage."%)";
        }else{
           $actual_max_score = 'NA'; 
        }
        

        $other_data = (object) array("is_action_tab"=>$is_action_tab,"is_approve_tab"=>$is_approve_tab,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_name"=>$fvf_main_form_name,"fvf_main_form_id"=>$fvf_main_form_id,"module_id"=>$module_id,"auditor_signature"=>$auditor_signature,"is_draft_save"=>$auditdetaildata->is_draft_save,"is_section_wise_audit"=>$form_data->is_section_wise_audit,"audited_by"=>$audited_by,"audited_date"=>$audited_date,"audit_status_name"=>$audit_status_name,"task_status_name"=>$task_status_name,"task_status"=>$task_status, "audit_duration"=> $actual_duration,"actual_max_score" => $actual_max_score,"audited_by_id" => $auditdetaildata->user_id,"linked_mainaudit_id"=>$auditdetaildata->linked_mainaudit_id);

        $this->load->model("ChecksheetAuditModel");
        // add sku_id
        $array_infra = array("sku_id"=>$auditdetaildata->sku_id,"site_id"=>$auditdetaildata->site_id,"plant_id"=>$auditdetaildata->plant_id,"area_id"=>$auditdetaildata->area_id,"line_id"=>$auditdetaildata->line_id,"resource_id"=>$auditdetaildata->resource_id,"subresource_id"=>$auditdetaildata->subresource_id);
        $infra_data = $this->ChecksheetAuditModel->getInfraDataName($array_infra);

        $infra_data->resource_question = $auditdetaildata->resource_question ?? "";
        $infra_data->subresource_question = $auditdetaildata->subresource_question ?? "";
        $infra_data->proxydate_question = $auditdetaildata->proxydate_question ?? "";
        $infra_data->sku_question = $auditdetaildata->sku_question ?? "";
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

        //@kiran@01082023 - Secondary api call loader show check
        $other_data->is_secondary_loader = 0;
        $other_data->is_secondary_loader_time = 0;
        /*if($auditdetaildata->is_secondary_audit !=1):
            $this->load->model('FormViaFormSecondaryModel');
            $other_data->is_secondary_loader = $this->FormViaFormSecondaryModel->secondaryLoaderCheckApi((object)array("audit_id"=>$fvf_main_audit_id,"form_id"=>$auditdetaildata->fvf_main_form_id));
            $other_data->is_secondary_loader_time = $other_data->is_secondary_loader ? 2 : 0;//Time in minutes
        endif;*/
        //end

        //@kiran@07032024#sequenceapproval- Icon to show approval history
        if ($auditdetaildata->approval_type == 3) ://Sequence approval
            // Hide this because it's already displayed in the icon of history
            $approve_data->approver_name = "";
            $approve_data->approver_remark = "";
            $approve_data->approve_date = "";
            $checkHistory = $this->Sitefunction->fetchData("form_via_form_main_audit_approvers",["audit_id"=>$auditdetaildata->fvf_main_audit_id])[0] ?? false;
            $approve_data->is_approval_history = $checkHistory ? 1 : 0;
            if ($approve_data->approve_status == 0):
                $other_data->is_approve_tab = 1;
                $checka = $this->db->query("SELECT id FROM form_via_form_main_approvers WHERE approver_id = {$user_id} AND form_id = {$auditdetaildata->fvf_main_form_id} AND deleted_at = '0000-00-00 00:00:00' AND approver_id NOT IN ( SELECT approver_id FROM form_via_form_main_audit_approvers WHERE audit_id = {$auditdetaildata->fvf_main_audit_id} ) ORDER BY seq_no ASC LIMIT 1")->row();
                $approve_data->is_apr_rjc_btn = !empty($checka) ? 1 : 0;
            endif;
        endif;
        //End@kiran@sequenceaproval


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
                $image_url = $this->ImageUpload->getAnswerImageUrl($image_questiondata->answer_image,$value->created_at);
                $value->fvf_form_main_image_question_image = $image_url ? $image_url : "";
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
        $type = $this->input->get("type"); //@kiran@16012026#qrscansecondaryform
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id"); //@kiran@16012026#qrscansecondaryform
        //@mitesh@09062026#RepeatSectionIssue - Added fvf_main_audit_id and repeat_section GET params to identify repeat-section flow on submitted audit
        $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id"));
        $repeat_section = trim($this->input->get("repeat_section"));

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
        
        //$formdata = $this->FormViaFormMainModel->getMainFormDetailApi($fvf_main_form_id);//@kiran@27052025 - line commented
        //@kiran@27052025 - new code added with deleted_at check and status check //@kiran@14102025#checksheetofflineapi
        //@mitesh@09062026#RepeatSectionIssue - Added fv.enable_edit_auditing in select to allow repeat section when edit auditing is enabled
        $formdata = $this->db->select('fv.fvf_main_form_id, fv.fvf_main_form_name, fv.is_fvf_main_site, fv.is_fvf_main_plant, fv.is_fvf_main_area, fv.is_signature, fv.control_number, fv.fvf_main_type, fv.is_section_wise_audit, fv.module_id, fv.is_section_shift_audit, fv.is_section_show, fv.is_section_shift_timecheck, fv.assigned_users,fvf_main_form_status,is_checksheet_offline,linked_main_form,fv.is_allow_multiple_audit,fv.enable_edit_auditing,fv.workflow_approve_status')
            ->from('form_via_form_main_forms fv')
            ->where('fvf_main_form_id', $fvf_main_form_id)
            ->where('deleted_at','0000-00-00 00:00:00')
            //->where('fvf_main_form_status',0)//@kiran@27052025-389265 - Improvement - Form QR Scanning Message Change (On scanning the the checksheet QR if its status is disabled) 
            ->limit(1)
            ->get()
            ->row();

        if(!$formdata){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
 
        //@kiran@30092026 - Bug [Internal] Scanning a Pending status form redirects to No Record Found page on mobile
        $workflowStatus = (int) $formdata->workflow_approve_status;
        if (!in_array($workflowStatus, array(1, 15), true)) { //Accepted , UAT
            $status = "error";
            $message = "This checksheet is not approved for audit. Please contact your administrator.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        //end@kiran@30092026

        //@kiran@27062025 - 389265 - Improvement - Form QR Scanning Message Change (On scanning the the checksheet QR if its status is disabled)
        if($formdata->fvf_main_form_status == 1){
            $status = "error";
            $message = "The display status for this form checksheet is set to disabled.Please contact your administrator.";
            //@kiran@03092025 - 394405 - PPAP - Checksheet status disabled alert to be changed to (This checksheet audit has been submitted and requires no further action)
            if (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] == 'web.dfos.co' && isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/ppap') !== false) {
                $message = "This checksheet audit has already been submitted. No further action required.";
            }
            //end@kiran
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        //@kiran@03032025 - Bug : QA 2 Server : Access via QR : Any user can audit any check sheet using this feature even if that user is not assigned to that check sheet.
        if($formdata->assigned_users){
            $assigned_users_ex = explode(',',$formdata->assigned_users);
            if(!empty($assigned_users_ex) && !in_array($user_id,$assigned_users_ex)){
                $status = "error";
                $message = "This form has not been assigned to you.";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }
        //End

        //@kiran@07112024 - Feature - On scanning the Checksheet QR code, open the existing draft audit if the is_shift_wise_audit check is enabled. - API
        $formdata->fvf_main_audit_id = "";
        if($formdata->is_section_wise_audit == 1 && $formdata->is_section_shift_audit == 1){
            $auditID = $this->FormViaFormMainModel->getShiftLastAuditID($formdata);
            $formdata->fvf_main_audit_id = $auditID ?? "";
        }

        //@kiran@16012026#qrscansecondaryform- Access via QR : If the is_section_wise_audit check is enabled, the first section should be assigned to the user who is auditing the check sheet. // Find first section ID in case of is section show is not enabled
        $formdata->fvf_section_id = NULL;
        if($formdata->is_section_wise_audit == 1 && $formdata->is_section_show != 1){
            $this->db->select("fvf_section_id,fvf_section_users");
            $this->db->where("fvf_main_form_id",$formdata->fvf_main_form_id);
            $this->db->where("is_hide_section",0);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->order_by("order_sequence","asc");
            $this->db->where("(fvf_section_users IS NULL OR fvf_section_users = '' OR find_in_set('".$user_id."',fvf_section_users))");
            $this->db->limit(1,0);
            $section = $this->db->get("form_via_form_main_sections");
            if($section->num_rows() > 0){
                $formdata->fvf_section_id = $section->row()->fvf_section_id;
            }else{
                $status = "error";
                $message = "No section found.";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }
        //end@kiran@16012026#qrscansecondaryform
        
        //@kiran@16012026#qrscansecondaryform - Validate if secondary form already submitted then show error message
        if($type == 'secondary_form' && $linked_mainaudit_id){

            //Validate linked_mainaudit_id
            $this->db->select("fvf_main_audit_id,fvf_main_form_id");
            $this->db->from("form_via_form_main_audits");
            $this->db->where("fvf_main_audit_id",$linked_mainaudit_id);
            $this->db->where("(linked_mainaudit_id IS NULL OR linked_mainaudit_id = 0)",NULL,FALSE);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->limit(1,0);
            $audit = $this->db->get();
            if(!$audit->num_rows() > 0){
                //Return error invalid QR-code
                $status = "error";
                $message = "Invalid QR-code.";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }

            //Validate Form - linked_main_form with linked_mainaudit_id - Form not matched
            $mainFormAudit = $audit->row();
            if($mainFormAudit->fvf_main_form_id && $mainFormAudit->fvf_main_form_id != $formdata->linked_main_form){
                $status = "error";
                $message = "Invalid QR-code for this form.";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }

            //@kiran@19012026#qrscansecondaryform - Validate does form is available to audit and assigned to user
            $assigned_users = $formdata->assigned_users;
            if($assigned_users){
                $assigned_users_ex = explode(',', $assigned_users);
                if($assigned_users_ex && !in_array($user_id, $assigned_users_ex)){
                    $status = "error";
                    $message = "This form has not been assigned to you.";
                    $techfiles = (object) array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }
            }

            //Validate if secondary form available to audit
            $this->db->select('id');
            $this->db->from('form_via_form_ifblock_status');
            $this->db->where('form_id',$formdata->fvf_main_form_id);
            $this->db->where('audit_id',$linked_mainaudit_id);
            $this->db->where('is_auditable',1);
            $this->db->where('is_terminate',0);
            $this->db->group_start();
            $this->db->where('ifblock_users IS NOT NULL');
            $this->db->like('ifblock_users', $user_id, 'both');
            $this->db->or_where('ifblock_users IS NULL');
            $this->db->group_end();
            $this->db->limit(1,0);
            $ifblock = $this->db->get();
            if(!$ifblock->num_rows() > 0){
                $status = "error";
                $message = "This form is not available to audit.";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }

            //Get Already submitted audit
            $this->db->select('fvf_main_audit_id,is_draft_save');
            $this->db->where("linked_mainaudit_id",$linked_mainaudit_id);
            $this->db->where("fvf_main_form_id",$formdata->fvf_main_form_id);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->order_by('fvf_main_audit_id','desc');
            $this->db->limit(1,0);
            $audit = $this->db->get("form_via_form_main_audits");
            if($audit->num_rows() > 0){
                $audit = $audit->row();
                if($audit->is_draft_save == 1){ //In-draft
                    $formdata->fvf_main_audit_id = $audit->fvf_main_audit_id;
                    $formdata->is_section_wise_audit = "1";
                    $formdata->is_section_show = "1";
                }else{
                    if(!$formdata->is_allow_multiple_audit){
                        //@mitesh@09062026#RepeatSectionIssue - Skip "already submitted" error when repeat_section=1 or enable_edit_auditing=1 and fvf_main_audit_id matches existing audit; set audit id for continuation
                        $isRepeatSectionRequest = ($repeat_section == 1 || $formdata->enable_edit_auditing == 1);
                        $isContinuingExistingAudit = $fvf_main_audit_id && (int)$fvf_main_audit_id === (int)$audit->fvf_main_audit_id;
                        if($isRepeatSectionRequest && $isContinuingExistingAudit){
                            $formdata->fvf_main_audit_id = $audit->fvf_main_audit_id;
                            $formdata->is_section_wise_audit = "1";
                            $formdata->is_section_show = "1";
                        }else{
                            $status = "error";
                            $message = "This audit has already been submitted.";
                            $techfiles = (object) array();
                            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                        }
                    }
                }
            }
        }
        //end@kiran@16012026#qrscansecondaryform
        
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

        //@kiran@23052025 - Delete draft remove audit id from intervals table
        $auditData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits",["fvf_main_audit_id"=>$fvf_main_audit_id],"fvf_schedule_id,fvf_schedule_interval_id");
        if($auditData && $auditData->fvf_schedule_interval_id){
            $updateAudit = array("audit_id"=>NULL);
            $this->Sitefunction->updateData("form_via_form_schedule_intervals","id",$auditData->fvf_schedule_interval_id,$updateAudit);

            $scheduleIdData = $this->Sitefunction->getScheduleIdFromIntervalId($auditData->fvf_schedule_interval_id);
            if($scheduleIdData)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfScheduleCombined($scheduleIdData,'application/controllers/api/v2/FormViaFormMainControllerApi.php > draftDelete_post');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }

            //@kiran@16092025 - delete log added for draft audit delete #ActivityLog-start
            $logData = [
                "action" => "delete",
                "table_name" => "form_via_form_schedule_intervals",
                "table_id" => $fvf_main_audit_id,
                "user_id" => $decodedToken->user_id,
                "log_type" => 'audit_delete',
                "additional_data" => "set audit_id = 0 in form_via_form_schedule_intervals table and updated following table with key linked_mainaudit_id = fvf_main_audit_id: form_via_form_main_audits,form_via_form_main_audit_answers",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            //end@kiran #ActivityLog-end

        }
        //end

        //@kiran@11082025 - Hard delete code removed and soft delete code added
        $current_datetime = CURRENT_DATETIME;
        $is_deleted = $this->db->query("UPDATE form_via_form_main_audits SET deleted_at = '{$current_datetime}' WHERE fvf_main_audit_id = '{$fvf_main_audit_id}' AND is_draft_save = 1");
        $is_deleted = $this->db->query("UPDATE form_via_form_main_audit_answers SET deleted_at = '{$current_datetime}' WHERE fvf_main_audit_id = '{$fvf_main_audit_id}'");
        //end@kiran

        //@mitesh@16122025#ProcessQueueForFvfCombined
        $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/api/v2/FormViaFormMainControllerApi.php > draftDelete_post');
        //end@mitesh@16122025#ProcessQueueForFvfCombined

        //@kiran@16092025 - #ActivityLog-start
        $logData = [
            "action" => "delete",
            "table_name" => "form_via_form_main_audits",
            "table_id" => $fvf_main_audit_id,
            "user_id" => $decodedToken->user_id,
            "log_type" => 'audit_delete',
            "additional_data" => "Also updated following table : form_via_form_sub_audits,form_via_form_main_audit_answers,form_via_form_sub_audit_answers,material_store",
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        //end@kiran #ActivityLog-end
        
        $status = "success";
        $message = "Draft deleted successfully";
        $techfiles = (object) array("is_deleted"=>$is_deleted);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
  




    public function uploadOpenFile_post(){

        $audit_temp_file = '';
        $audit_temp_file_url = '';
        if(isset($_FILES['audit_temp_file']) && $_FILES['audit_temp_file'] !=''){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answertype_attachment/";
            $audit_temp_file = $this->ImageUpload->file_upload($upload_path,'audit_temp_file');
            $audit_temp_file_url = site_url().$upload_path.$audit_temp_file;
        }
        
        if(!$audit_temp_file){
            $status = "error";
            $message = $this->ImageUpload->uploadFailureReason('audit_temp_file');
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "File uploaded";
        $techfiles = (object) array("audit_temp_file"=>$audit_temp_file,"audit_temp_file_url"=>$audit_temp_file_url);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    

    public function uploadOpenImage_post()
    {
        $user_id = trim($this->input->post("user_id"));
        
        /*$audit_temp_image = '';  
        $audit_temp_image_url = ''; 
        if(isset($_FILES['audit_temp_image']) && $_FILES['audit_temp_image'] !=''){
            $upload_path = ANSWER_IMAGE_PATH;
            $audit_temp_image = $this->ImageUpload->file_upload($upload_path,'audit_temp_image');
            $audit_temp_image_url = $this->ImageUpload->getAnswerImageUrl($audit_temp_image,CURRENT_DATETIME);
        }*/

        $audit_temp_image = '';
        $audit_temp_image_url = '';
        if(isset($_FILES['audit_temp_image']) && $_FILES['audit_temp_image'] !=''){
            $upload_path = ANSWER_IMAGE_PATH;
            $argimg = (object)array("fileName"=>'audit_temp_image',"upload_path"=>$upload_path,"is_date"=>1);//is_date=>1
            $audit_temp_image = $this->ImageUpload->imageUploadNew($argimg);
            $audit_temp_image_url = $this->ImageUpload->getAnswerImageUrl($audit_temp_image,CURRENT_DATETIME);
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
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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

        // print_r($answer_data);exit;

        /*
            @mitesh@24022026#NotAuditedButton -- 
            Added main form field data - 
            to check if NA and Not Audited etc flags are enabled or not, 
            based on this in edit audit i need to show buttons
        */
        $mainformfield_data = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields",['fvf_main_field_id'=>$answer_data->fvf_main_field_id]);
        $answer_data->main_form_fields = $mainformfield_data;
        //end@mitesh@24022026#NotAuditedButton

        //@kiran@26-6-2023
        $answer_data->is_na_ans = $answer_data->is_na_ans ? "1" : "0";
        
        //@mitesh@24022026#NotAuditedButton
        $answer_data->is_not_audited_ans = $answer_data->is_not_audited_ans ? "1" : "0";

        //@kiran@29-6-23
        $answer_data->answer_multiple_image_url = "";
        $answer_data->answer_image_url = "";
        if($answer_data->answer && in_array($answer_data->fvf_main_field_type,array("MultipleImage"))):
            $answer_ex = array_filter(explode(',',$answer_data->answer));
            $images_ar = [];
            foreach($answer_ex as $ans_img):
                $img_url = $this->ImageUpload->getAnswerImageUrl($ans_img,$answer_data->created_at);
                if($img_url):
                    $images_ar[] = $img_url;
                endif;
            endforeach;
            $answer_data->answer_multiple_image_url = $images_ar ? implode(',',$images_ar) : "";
        endif;
        if($answer_data->answer_image):
            $answer_ex = array_filter(explode(',', $answer_data->answer_image));
            $images_ar = [];
            $answer_image_new = [];
            foreach ($answer_ex as $ans_img) {
                $img_url = $this->ImageUpload->getAnswerImageUrl($ans_img, $answer_data->created_at);
                if (!empty($img_url)) {
                    $images_ar[] = $img_url;
                    $answer_image_new[] = $ans_img;
                }
            }
            $answer_data->answer_image_url = !empty($images_ar) ? implode(',', $images_ar) : '';
            $answer_data->answer_image = !empty($answer_image_new) ? implode(',', $answer_image_new) : '';
        endif;
        
        //@Nilesh@03072026#VoiceRecording File url passed
        $answer_data->voice_recording_file_url = "";
        if($answer_data->voice_recording_file):
            $answer_data->voice_recording_file_url = $this->ImageUpload->getAnswerImageUrl($answer_data->voice_recording_file,$answer_data->created_at);
        endif;
        //@Nilesh@03072026#VoiceRecording File url passed end

        //@kiran@19022025#attachmentmultiselect - Attachment Type Multiselection
        $answer_data->answer_attachment_url = "";
        if($answer_data->answer && in_array($answer_data->fvf_main_field_type,array("Attachment"))):
            $attach_ex = array_filter(explode(',',$answer_data->answer));
            $attach_ar = [];
            $attach_ar_name = [];
            foreach($attach_ex as $ans_img):
                $attach_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answertype_attachment/".$ans_img;
                $attach_url = file_exists($attach_path) ? site_url() . $attach_path : '';
                if($attach_url):
                    $attach_ar[] = $attach_url;
                    $attach_ar_name[] = $ans_img;
                endif;
            endforeach;
            $answer_data->answer_attachment_url = $attach_ar ? implode(',',$attach_ar) : "";
            $answer_data->answer = !empty($attach_ar_name) ? implode(',', $attach_ar_name) : '';
        endif;
        //End@kiran
        
        // @Maulik@01072024 - add attachment url in audit edit
        $answer_data->answer_attachment_fileurl = "";
        if($answer_data->answer_attachment){
            $answer_data->answer_attachment_fileurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_attachment, $answer_data->created_at);
        }
        //end@maulik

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
        $answer_image = trim($this->input->post("answer_image"));
        $answer_attachment = trim($this->input->post("answer_attachment"));//#M01 @maulik@010724 pass answer attachment in audit submit #enable attachment audit edit api
        $is_value = trim($this->input->post("is_value"));
        $answer_remark = trim($this->input->post("answer_remark")); 
        $voice_recording_file = trim($this->input->post("voice_recording_file"));

        //added
        $is_nc_marked = trim($this->input->post("is_nc_marked")); 
        $task_responsibility_id = trim($this->input->post("task_responsibility_id"));
        
        $task_target_date = trim($this->input->post("task_target_date"));
        $task_status = trim($this->input->post("task_status")); 

        //@kiran@26-6-23
        $is_na = trim($this->input->post("is_na"));
        
        //@mitesh@24022026#NotAuditedButton
        $is_not_audited = trim($this->input->post("is_not_audited"));

        // @Nilesh@24032026#RNCEditButton
        $is_rnc = trim($this->input->post("is_rnc"));

        //@kiran@18-08-2023
        $workflow_type = trim($this->input->post("workflow_type"));
        $workflow_userids = trim($this->input->post("workflow_userids"));
        $workflow_ncform_id = trim($this->input->post("workflow_ncform_id"));

        //@kiran@12012024-optionid store in edit
        $fvf_main_field_option_id = $this->input->post("fvf_main_field_option_id");
        $fvf_main_field_option_value = $this->input->post("fvf_main_field_option_value");

        //@kiran@04072024#hideqnauditedit - JSON data of hide question answers
        $option_question_answer = $this->input->post('option_question_answer');
        //End@kiran

        //@kiran@05072024 - Feature - Number Value to be Added in Edit Option
        $answer_number_value = trim($this->input->post("answer_number_value"));

        //@kiran@03062025#EditAuditNcButton - NC remark added in edit answer
        $nc_remark = trim($this->input->post("nc_remark"));

        if(!$user_id || !$fvf_main_ans_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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

        $answer_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_ans_id"=>$fvf_main_ans_id),"fvf_main_audit_id,fvf_main_field_id,fvf_main_field_type,linked_mainaudit_id,fvf_main_form_id,task_status")[0] ?? "";
        if(!$answer_data){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        //@kiran@02032026#secondsselectionhide // Change format from HH:MM:SS to HH:MM // If DateTime and seconds not present, add :00
        if (
            $answer_data->fvf_main_field_type == 'DateTime' &&
            !empty($answer) &&
            strlen($answer) == 16
        ) {
            $answer .= ':00';
        }
        //End
        
        $update_ans = array("answer"=>$answer,"updated_at"=>CURRENT_DATETIME);

        //@kiran@12012024-Store option-id in edit
        if($fvf_main_field_option_id){
            $update_ans['fvf_main_field_option_id'] = $fvf_main_field_option_id;
        }
        if($fvf_main_field_option_value):
            $update_ans['answer_option_value'] = $fvf_main_field_option_value;
        endif;
        //End

        //@kiran@26-6-23
        if($is_na !== ''):
            $update_ans['is_na'] = $is_na ? 'NA' : null;
            if($is_na == 1):
                $update_ans['answer'] = "";
                $update_ans['is_not_audited'] = null;//@mitesh@24022026#NotAuditedButton
                $update_ans['answer_remark'] = ""; //@mitesh@24022026#NotAuditedButton
            endif;
        endif;
        
        //@mitesh@24022026#NotAuditedButton
        if($is_not_audited !== ''):
            $update_ans['is_not_audited'] = $is_not_audited ? 'Not Audited' : null;
            if($is_not_audited == 1):
                $update_ans['answer'] = "";
                $update_ans['is_na'] = null;
            endif;
        endif;

        // @Nilesh@24032026##RNCEditButton
        if($is_rnc !== ''){
            $update_ans['is_rnc'] = $is_rnc ? $is_rnc : 0;
        }
        
        if($is_value || $is_value == 0):
            $update_ans['is_value'] = $is_value;
        endif;
        
        if($is_nc_marked == 1 && $task_status !=2){
            $update_ans['is_nc_marked'] = $is_nc_marked;
            if(isset($task_responsibility_id)){
                $update_ans['task_responsibility_id'] = $task_responsibility_id;
            }
            if(isset($task_target_date)){
                $update_ans['task_target_date'] = $task_target_date;
            }
        }

        //@kiran@09022024-NEW NC mark on edit answer //@kiran@13042026#ncformoptionwise - task_status check added
        if($is_nc_marked == 1 && $answer_data->task_status != 2):
            $update_ans['is_nc_marked'] = 1;
            $update_ans['task_status'] = 1;
            $update_ans['task_assigned_at'] = CURRENT_DATETIME;
            if(isset($task_responsibility_id) && $task_responsibility_id):
                $update_ans['task_responsibility_id'] = $task_responsibility_id;
            endif;
            if(isset($task_target_date) && $task_target_date):
                $update_ans['task_target_date'] = $task_target_date;
            endif;
        endif;
        //End

        //@kiran@13042026#ncformoptionwise - FR - To trigger different CAPA forms on the basis of option selected for a question. In case of NG selection, CAPA_1 to be triggered, and in case of OK-OPFI selection CAPA_2 to be selected.
        if($fvf_main_field_option_id && in_array($answer_data->fvf_main_field_type,['Dropdown','Radio'])){
            $optionData = $this->db->from('form_via_form_main_field_options')
                ->select('option_nc_form_id')
                ->where('fvf_main_field_option_id', $fvf_main_field_option_id)
                ->where('deleted_at', 0)
                ->get()
                ->row();
            if($optionData && $optionData->option_nc_form_id){
                $update_ans['option_nc_form_id'] = $optionData->option_nc_form_id;
            }
        }
        //End

        if($workflow_type):
            $update_ans['workflow_type'] = $workflow_type;
            $update_ans['workflow_userids'] = $workflow_userids;
            $update_ans['workflow_ncform_id'] = $workflow_ncform_id ?? NULL;
            if($task_responsibility_id):
                $update_ans['workflow_userids'] = $task_responsibility_id;
            endif;
        endif;

        $update_ans['answer_remark'] = $answer_remark;
        $update_ans['answer_image'] = $answer_image;
        $update_ans['answer_attachment'] = $answer_attachment; //@maulik@010724 pass answer attachment in audit submit

        // @Nilesh@03072026#RecordVoiceEditUpdate - Voice Recording Update in Edit Answer
        if($voice_recording_file){
            $update_ans['voice_recording_file'] = $voice_recording_file;
        }
        //End

        //@kiran@05072024 - Feature - Number Value to be Added in Edit Option
        $update_ans['answer_number_value'] = $answer_number_value !=='' ? $answer_number_value : null;

        //@kiran@03062025#EditAuditNcButton - NC remark added in edit answer
        if($nc_remark !==''){
            $update_ans['nc_remark'] = $nc_remark;
        }

        //@kiran@27072023 - Option-id not insert before this date
        if(!$fvf_main_field_option_id && in_array($answer_data->fvf_main_field_type,['Dropdown','Radio','Checkbox'])):
            $array_op = array("fvf_main_field_id"=>$answer_data->fvf_main_field_id,"field_answer"=>$answer);
            $option_data = $this->FormViaFormMainModel->getAnsOptionId($array_op);
            if($option_data && $option_data->optionids):
                $update_ans['fvf_main_field_option_id'] = $option_data->optionids;
                $update_ans['answer_option_value'] = $option_data->fvf_main_field_option_value;
            endif;
        endif;
        if(!$fvf_main_field_option_id && $answer_data->fvf_main_field_type == "Resource"){
            $array_arg = array("location_name"=>$answer,"company_id"=>$decodedToken->company_id);
            $resource_data = $this->FormViaFormMainModel->getResourceIdFromName($array_arg);
            if($resource_data){
                $update_ans['location_id'] = $resource_data->location_id;
                $update_ans['fvf_main_field_option_id'] = $resource_data->location_id;
            }
        }
        //@kiran@12012024-option-id
        if($fvf_main_field_option_id && $fvf_main_field_type == 'Resource'):
            $update_ans['location_id'] = $fvf_main_field_option_id;
        endif;
        //end
        if(!$fvf_main_field_option_id && $answer_data->fvf_main_field_type == "User"){
            $array_arg = array("username"=>$answer,"company_id"=>$decodedToken->company_id);
            $userdata = $this->FormViaFormMainModel->getUserIdFromName($array_arg);
            if($userdata){
                $update_ans['fvf_main_field_option_id'] = $userdata->user_id;
            }
        }
        $resolvedOptionId = isset($update_ans['fvf_main_field_option_id']) ? $update_ans['fvf_main_field_option_id'] : $fvf_main_field_option_id;
        $this->applyIdBackedAnswerOptionValue($update_ans, $answer_data->fvf_main_field_type, $resolvedOptionId, $fvf_main_field_option_value);
        //end

        //@kiran@03062025#EditAuditNcButton - Remove NC marking in NA and NC task responsibility
        if(($is_na !=='' && $is_na == 1) || ($is_not_audited !== '' && $is_not_audited == 1)){ //@mitesh@24022026#NotAuditedButton - Or condition added for Not audited
            $update_ans['is_nc_marked'] = 0;
            $update_ans['nc_remark'] = "";
            $update_ans['fvf_main_field_option_id'] = 0;
            $update_ans['task_responsibility_id'] = 0;
            $update_ans['answer_option_value'] = null;
            $update_ans['task_target_date'] = '0000-00-00';
            $update_ans['task_status'] = 0;
            $update_ans['task_assigned_at'] = null;
            $update_ans['answer_number_value'] = null;
            $update_ans['workflow_type'] = null;
        }
        //end
        
        $is_updated = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$update_ans);

        //@mitesh@02072025#HiddenQuestionDrillDown - Soft Delete the existing answers if found
        $existingRefAuditIds = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_opt_quest_audits",['fvf_main_ans_id'=>$fvf_main_ans_id],"GROUP_CONCAT(fvf_main_op_quest_audit_id) as fvf_main_op_quest_audit_id_list");
        $existingRefAuditIds = $existingRefAuditIds->fvf_main_op_quest_audit_id_list;
        if($existingRefAuditIds)
        {
            $this->db->query("UPDATE form_via_form_main_opt_quest_audits SET deleted_at = '".CURRENT_DATETIME."' WHERE ref_fvf_main_op_quest_audit_id IN ($existingRefAuditIds)");
        }

        //@kiran@04072024#hideqnauditedit
        if($answer_data->fvf_main_field_type == 'Dropdown'):
            $option_question_answer_decode = $option_question_answer ? json_decode($option_question_answer) : false;
            if($option_question_answer_decode):
                foreach($option_question_answer_decode as $opqn_answer):
                    $insertHideQn = array(
                        "user_id"=>$user_id,
                        "fvf_main_ans_id"=>$fvf_main_ans_id,
                        "opt_question_id"=>$opqn_answer->opt_question_id,
                        "opt_question_name"=>$opqn_answer->opt_question_name,
                        "answer_type"=>$opqn_answer->answer_type,
                        "fvf_main_op_quest_answer"=> ($opqn_answer->fvf_main_op_quest_answer !=='') ? $opqn_answer->fvf_main_op_quest_answer : "",
                        //"fvf_main_op_quest_answer_remark"=>$opqn_answer->fvf_main_op_quest_answer_remark ?? "",//@mitesh@25072025#NextLevelHiddenQuestionRemark - Code line commented
                        "is_value"=>$opqn_answer->is_value ? $opqn_answer->is_value : NULL,
                        "ans_opt_question_id" => $opqn_answer->ans_opt_question_id ? $opqn_answer->ans_opt_question_id : null, //@kiran@05022025#dropdownoptionquestionaudit
                        "ans_opt_question_value" => $opqn_answer->ans_opt_question_value !=='' ? $opqn_answer->ans_opt_question_value : null, //@kiran@05022025#dropdownoptionquestionaudit
                        "fvf_main_op_quest_answer_remark" => $opqn_answer->answer_remark !=='' ? $opqn_answer->answer_remark : null, //@mitesh@25072025#NextLevelHiddenQuestionRemark
                        "updated_at"=>CURRENT_DATETIME
                    );
                    
                    //@mitesh@02072025#HiddenQuestionDrillDown - if audit id found then update the record against it 
                    if(isset($opqn_answer->fvf_main_op_quest_audit_id) && $opqn_answer->fvf_main_op_quest_audit_id)
                    {
                        $whereCondition = array("fvf_main_op_quest_audit_id"=>$opqn_answer->fvf_main_op_quest_audit_id);
                    }
                    else
                    {
                        $whereCondition = array("opt_question_id"=>$opqn_answer->opt_question_id,"fvf_main_ans_id"=>$fvf_main_ans_id);
                    }

                    $hideAuditData = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits",$whereCondition,"fvf_main_op_quest_audit_id,ref_fvf_main_op_quest_audit_id")[0] ?? false;

                    if($hideAuditData):
                        //@mitesh@24092025#HiddenQuestionAnswerInAuditDetailCard - For level 2 hidden question answer there is no need of fvf_main_ans_id
                        if($hideAuditData->ref_fvf_main_op_quest_audit_id)
                        {
                            $insertHideQn['fvf_main_ans_id'] = null;//To avoid update fvf_main_ans_id if record is mapped with ref id
                        }
                        $insertHideQn['deleted_at'] = "0000-00-00 00:00:00"; //@mitesh@02072025#HiddenQuestionDrillDown - Update the deleted flag if record matched
                        $this->Sitefunction->updateData("form_via_form_main_opt_quest_audits","fvf_main_op_quest_audit_id",$hideAuditData->fvf_main_op_quest_audit_id,$insertHideQn);
                    else:
                        $insertHideQn['created_at'] = CURRENT_DATETIME;
                        $inserted_id = $this->Sitefunction->insertData("form_via_form_main_opt_quest_audits",$insertHideQn);

                        // @mitesh@02072025#HiddenQuestionDrillDown - Map the audit id with ref audit id
                        $refHiddenDrilldown = $this->getRefHiddenDrilldown($opqn_answer->opt_question_id,$fvf_main_ans_id);
                        if($refHiddenDrilldown && $refHiddenDrilldown->fvf_main_op_quest_audit_id)
                        {
                            $ref_fvf_main_op_quest_audit_id = $inserted_id;
                            $updateData = [
                                'ref_fvf_main_op_quest_audit_id'=>$refHiddenDrilldown->fvf_main_op_quest_audit_id,
                                'fvf_main_ans_id'=>null, #Updating fvf_main_ans_id as null due to avoid report related changes, as it fetch all data related to fvf_main_ans_id, To get this ans id we can join on same table with PK =  fvf_main_op_quest_audit_id with ref_fvf_main_op_quest_audit_id
                            ];
                            $this->Sitefunction->updateData("form_via_form_main_opt_quest_audits","fvf_main_op_quest_audit_id",$ref_fvf_main_op_quest_audit_id,$updateData);

                            /*
                            To get all record based on answer id use below query 

                            SELECT a.*
                            FROM form_via_form_main_opt_quest_audits a
                            LEFT JOIN form_via_form_main_opt_quest_audits b 
                                ON a.ref_fvf_main_op_quest_audit_id = b.fvf_main_op_quest_audit_id
                            WHERE a.fvf_main_ans_id = 1442737 OR b.fvf_main_ans_id = 1442737

                            */
                        }
                    endif;

                endforeach;
            else:
                //Delete data in-case of no answer selected for qn
                $this->Sitefunction->deleteData("form_via_form_main_opt_quest_audits","fvf_main_ans_id",$fvf_main_ans_id);
            endif;
        endif;
        //End - @kiran@04072024#hideqnauditedit

        if(!$is_updated){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        // Insert edit logs
        $insert_log = array("user_id"=>$user_id,"answer_id"=>$fvf_main_ans_id,"created_at"=>CURRENT_DATETIME);
        $this->Sitefunction->insertData("form_via_form_main_audit_answer_edit_logs",$insert_log);

        //$audit_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_ans_id"=>$fvf_main_ans_id),"fvf_main_audit_id")[0] ?? "";//@kiran@09052024
        if($answer_data->fvf_main_audit_id){
            $update_adt = array("is_hide_inserted"=>0);
            $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$answer_data->fvf_main_audit_id,$update_adt);
        }
        
        //@kiran@09052024#ifblocktriggereditaudit
        $checkIFblock = $this->Sitefunction->fetchData("form_via_form_ifblock_status",["audit_id"=>$answer_data->linked_mainaudit_id ? $answer_data->linked_mainaudit_id : $answer_data->fvf_main_audit_id])[0] ?? false;
        if($checkIFblock):
            $url = site_url() . "api/v2/formviaform/secondary/ifblock-status-new";
            $post_data = array("fvf_main_audit_id"=>$answer_data->fvf_main_audit_id,"is_edit_mode"=>1,"user_id"=>$user_id);
            $this->Sitefunction->callAPI("POST", $url, $post_data,$decodedToken->Authorization);
        endif;
        //end

        //@kiran@29072024#botforbuttonNew - Feature - BOT to be triggered after editing of answers
        $this->load->model("v3/BotModel");
        $findModuleID = $this->Sitefunction->fetchData("form_via_form_main_forms",["fvf_main_form_id"=>$answer_data->fvf_main_form_id],"module_id")[0] ?? false;
        if($findModuleID):
            $btnlocationID = 10; //Button Location ID defined in dynamic button add screen
            $findBot = $this->Sitefunction->fetchData("modules_url",["module_id"=>$findModuleID->module_id,"button_url_type"=>'3',"is_button_location"=>$btnlocationID])[0] ?? false;
            if($findBot):
                $argb = array("form_id"=>$answer_data->fvf_main_form_id,"audit_id"=>$answer_data->fvf_main_audit_id,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                $this->BotModel->dynamicButtonBotApi($argb);
            endif;
        endif;
        //End
        
        //@kiran@20082024#processcategoryaudit - Update the color code if a color already exists at audit time for these audits. If yes, then compare the answer ID and update the new answer color code based on the condition.
        try {
            if($answer !=='') {
                $mainAuditID = $answer_data->linked_mainaudit_id ? $answer_data->linked_mainaudit_id : $answer_data->fvf_main_audit_id;
                $formType = $answer_data->linked_mainaudit_id ? 3 : 1;
                $matchAnswer = $answer;
                $processCategoryData = $this->db->query(
                    'SELECT color_code FROM form_via_form_processcate_conditions WHERE left_form_id = ? AND left_form_type = ? AND process_type = 1 AND question_id = ? AND answer_value = ? LIMIT 1',
                    array((int) $answer_data->fvf_main_form_id, (int) $formType, (int) $answer_data->fvf_main_field_id, (string) $matchAnswer)
                )->row();
                //Match new answer with process conditions and update color
                if($processCategoryData && $processCategoryData->color_code) {
                    $processCategorizationAuditData = json_encode(array("audit_id"=>$answer_data->fvf_main_audit_id,"answer_id"=>$fvf_main_ans_id,"answer"=>$matchAnswer));
                    $processCategorizationColorValue = $processCategoryData->color_code;
                    $updateCateAudit = array("process_cate_auditcolor"=>$processCategorizationColorValue,"process_cate_auditdata"=>$processCategorizationAuditData);
                    $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$mainAuditID,$updateCateAudit);
                }
            }
        } catch (Exception $e) {
            //Some error   
        }
        //End@kiran@20082024#processcategoryaudit

        //@kiran@19062025#combinedtablebotcall - 387970 - Need to call this dag and pass audit id and url on any form audit, edit of an audit, or deletion in an audit:
        $this->load->model('v3/BotModel');
        $botdataarg = array(
            "audit_id" => $answer_data->fvf_main_audit_id,
            "url" => site_url()
        );
        $this->BotModel->auditSubmitCombinedTableBotStatic($botdataarg);
        //end

        //@mitesh@09122025#ProcessQueueForFvfCombined
        $this->Sitefunction->addQueueForFvfCombined($answer_data->fvf_main_audit_id, 'application/controllers/api/v2/FormViaFormMainControllerApi.php > answerDataEditStore_post');
        //end@mitesh@09122025#ProcessQueueForFvfCombined

        $status = "success";
        $message = "Answer Updated";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    //@mitesh@02072025#HiddenQuestionDrillDown
    private function applyIdBackedAnswerOptionValue(&$updateAns, $fieldType, $optionId, $optionValue)
    {
        $idBackedTypes = array('User', 'Resource', 'Linked', 'Shift', 'Material');
        if (!in_array($fieldType, $idBackedTypes, true)) {
            return;
        }
        $optionId = trim((string) $optionId);
        if ($optionId === '' || $optionId === '0' || !ctype_digit($optionId)) {
            return;
        }
        $optionValue = trim((string) $optionValue);
        if ($optionValue !== '' && $optionValue !== '0' && ctype_digit($optionValue)) {
            return;
        }
        $updateAns['answer_option_value'] = $optionId;
    }

    public function getRefHiddenDrilldown($opt_question_id,$fvfMainAnsId)
    {
        $this->db->select('a.fvf_main_op_quest_audit_id');
        $this->db->from('form_via_form_main_fields_opt_questions f');
        $this->db->join('form_via_form_main_opt_quest_audits a', 'f.rel_opt_question_id = a.opt_question_id');
        $this->db->where('f.opt_question_id', $opt_question_id);
        $this->db->where('a.fvf_main_ans_id', $fvfMainAnsId);
        $query = $this->db->get();
        return $query->row(); // returns a single object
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
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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
        $sentForApproval = $this->input->post("sentForApproval"); //Sent for approval flag when NC audit is sent for approval fro NC audit Tab
        $is_remark_checked = $this->input->post("is_remark_checked"); // is_remark_checked flag is 2 which means audit is closed after approve or reject
        $rejection_remark = $this->input->post("rejection_remark"); //@mitesh@06042026#RejectRemarkForNCAudit

        if(!$nc_approve_status || !$user_id || !$fvf_main_ans_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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

        $fvf_main_ans_ids = isset($fvf_main_ans_id) ? explode(',', $fvf_main_ans_id) : [];
        foreach ($fvf_main_ans_ids as $fvf_main_ans_id) {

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

            //@gunjan@16072024# Update Sent for approval status in answers table while checking sentForApproval flag
            // if($sentForApproval==1)
            // {
            //     $updateAuditStatus = array("is_remark_checked" => $is_remark_checked);
            //     $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$updateAuditStatus);
            // }

            //@kiran@07082024 - Send for approval mark as completed for NC approval submit - above code if($sentForApproval==1) is commented by kiran
            $updateAuditStatus = array("is_remark_checked" => 2);//2:Completed
            $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$updateAuditStatus);
            //End@kiran

            $approve_status_name  = $nc_approve_status == 1 ? "NC Approved" : ($nc_approve_status == 3 ? "NC Return" : "NC Rejected");

            if($nc_approve_status == 3 || $nc_approve_status == 2){ //@gunjan@10082024 - enabled task pending flow for Nc reject
                $update_nc = array(
                    "task_status"=>1,
                    "is_remark_checked" => 3,
                    "rejection_remark" => $rejection_remark //@mitesh@06042026#RejectRemarkForNCAudit
                ); //@gunjan@13082024 - add is_remark_checked=3 while returning or rejecting NC form for approval status
                $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$update_nc);
                $this->db->query("delete FROM form_via_form_nc_approvers where fvf_main_ans_id = $fvf_main_ans_id"); //@gunjan@12082024 - Audit status is deleted when user reject and add new form to activate sent for approval option.
            }
            
            //@kiran@11072024#botforbuttonNew - Button BOT on NC approval
            $this->load->model("v3/BotModel");
            $ansData = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",["fvf_main_ans_id"=>$fvf_main_ans_id],"fvf_main_form_id,fvf_main_audit_id")[0] ?? false;
            if($ansData && in_array($nc_approve_status,[1,2])):
                $findModuleID = $this->Sitefunction->fetchData("form_via_form_main_forms",["fvf_main_form_id"=>$ansData->fvf_main_form_id],"module_id")[0] ?? false;
                if($findModuleID):
                    $btnlocationID = $nc_approve_status == 1 ? 8 : 9; // 8 as Approved Bot , 9 : Rejected bot
                    $findBot = $this->Sitefunction->fetchData("modules_url",["module_id"=>$findModuleID->module_id,"button_url_type"=>'3',"is_button_location"=>$btnlocationID])[0] ?? false;
                    if($findBot):
                        $argb = array("form_id"=>$ansData->fvf_main_form_id,"audit_id"=>$ansData->fvf_main_audit_id,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                        $this->BotModel->dynamicButtonBotApi($argb);
                    endif;
                endif;
            endif;
            //End

            $auditIdQueue = $this->Sitefunction->getAuditId($fvf_main_ans_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormMainControllerApi.php > fvmNCApprove_post');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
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
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormMainControllerApi.php > fvmMaterialQtyApprove_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }

        $status = "success";
        $message = $approve_status_name." successfully.";
        $techfiles = (object) array("fvf_main_ans_id"=>$fvf_main_ans_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /*
    @kiran@25-7-23
    - This api returns status of if-block yellow dot (Pending forms)
    - This api returns color-code of process categorization
    */
    public function auditlistStatusData_get()
    {
        $user_id = $this->input->get('user_id');
        $module_id = $this->input->get('module_id');
        $is_newflow = $this->input->get('is_newflow');
        $offset = $this->input->get("offset");

        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->fetchData("users",array("user_id"=>$user_id),"user_role")[0] ?? "";
        if(!$decodedToken){
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $pagelimit = 10;
        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"user_role"=>$decodedToken->user_role,"offset"=>$offset,"pagelimit"=>$pagelimit,"company_id"=>$decodedToken->company_id);
        $audits = $this->FormViaFormMainModel->getMainAuditListStatusDataApi($array_arg);
        $formIds = array_column($audits, 'fvf_main_form_id');

        $this->load->model('FormViaFormSecondaryModel');

        $data = array();

        $secondary_forms = $this->db->select('fvf_main_form_id,fvf_main_form_name,linked_main_form,process_cate_color,assigned_users')->from('form_via_form_main_forms')->where('deleted_at','0000-00-00 00:00:00')->where('fvf_main_form_status',0)->where_in('linked_main_form',$formIds)->get()->result();
        $secondaryFormIds = array_column($secondary_forms, 'fvf_main_form_id');

        //@kiran@31082023 - check termination-categorization
        $terminationCateForms = $this->FormViaFormSecondaryModel->getTerminationCategorizationForms($formIds);
        //End
        $terminationfar = []; //@mitesh@31122024
        $auditedForms = []; //@mitesh@31122024
        
        foreach($audits as $audit){
            
            $audit->is_pending_ext_form = 0;
            $audit->process_cate_auditcolor = "";

            /*If-block pending form-status*/
            if($secondaryFormIds):
                
                $this->db->select('fvf_main_form_id');
                $this->db->from('form_via_form_main_audits');
                $this->db->where('linked_mainaudit_id', $audit->fvf_main_audit_id);
                $this->db->where_in('fvf_main_form_id', $secondaryFormIds);
                $this->db->where('deleted_at', '0000-00-00 00:00:00');
                //$this->db->where('is_draft_save !=', 1);
                $this->db->where('is_secondary_audit', 1);
                $this->db->order_by("created_at","desc");
                $auditedFormsQuery = $this->db->get();
                $auditedForms = array_column($auditedFormsQuery->result_array(), 'fvf_main_form_id');

                /*@kiran@05092023 - If-block status-data*/
                $ifstatus_data = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("audit_id"=>$audit->fvf_main_audit_id),"ifblock_id,ifblock_users,form_id,is_auditable,is_terminate,created_at") ?? false;
                /*end*/

                //@kiran@31082023 - check termination exits
                $is_termination_check = false;
                $mainform_id = $audit->fvf_main_form_id;
                if (!empty($terminationCateForms['termination'])) {
                    $terminationcheck = array_filter((is_array($terminationCateForms['termination'])?$terminationCateForms['termination']:[]), function ($item) use ($mainform_id) {
                        return $item->fvf_main_form_id === $mainform_id;
                    });
                    $is_termination_check = !empty($terminationcheck);
                }
                $is_terminate_mainform = false;
                $is_terminate_sndform = false;
                if ($is_termination_check) {
                    $terminationfar = array_column($terminationCateForms['termination'], 'left_node_id');
                    if (in_array($mainform_id, $terminationfar)) {
                        $argt = (object) [
                            "form_id" => $mainform_id,
                            "type" => 1,
                            "audit_id" => $audit->fvf_main_audit_id,
                            "mainform_id" => $mainform_id
                        ];
                        $is_terminate_mainform = $this->FormViaFormSecondaryModel->checkProcessTermination($argt);
                    }
                }
                //End

                //@kiran@05092023 - Match if-block in flowy
                if($is_newflow == 1)
                {
                    $query = "SELECT fvf_node_connector_id FROM form_via_form_node_connector WHERE fvf_main_form_id = ? AND nodeName = 'deviation' LIMIT 1";
                    $checkifblock = $this->db->query($query, array($audit->fvf_main_form_id));
                    $is_statusapi = true;
                    if($checkifblock->num_rows() > 0):
                        $is_statusapi = false;
                        if($ifstatus_data){
                            /*Retrieve the last cron-update time and compare it with the last-audit time. If the last-audit time is greater than the last update time, it means the cron job has not been updated. If it is less than, it means the cron job has been updated, and you can return the pending and disabled forms to the user.*/
                            usort($ifstatus_data, function($a, $b) {
                                return strtotime($b->created_at) - strtotime($a->created_at);
                            });
                            $firstItem = reset($ifstatus_data);
                            $lastAuditData = $this->db->query("SELECT fvf_main_audit_id, fvf_main_form_id as form_id, is_secondary_audit, updated_at FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND (linked_mainaudit_id = ? OR fvf_main_audit_id = ?) ORDER BY updated_at DESC LIMIT 0,1", array($audit->fvf_main_audit_id, $audit->fvf_main_audit_id))->row();
                            $updt_check = $firstItem && strtotime($firstItem->created_at) >= strtotime($lastAuditData->updated_at) ? 1 : 0;
                            if($updt_check == 1){
                                $is_statusapi = true;
                            }
                        }
                    endif;
                }
                
            endif;

            foreach($secondary_forms as $secondform){
                
                if($secondform->linked_main_form != $audit->fvf_main_form_id)continue;
                
                //@kiran@31082023 Check-termination
                if ($is_termination_check) {
                    if ($is_terminate_mainform)continue;
                    if (!$is_terminate_sndform) {
                        if (in_array($secondform->fvf_main_form_id, $terminationfar)) {
                            $argt = (object) ["form_id" => $secondform->fvf_main_form_id,"mainform_id" => $audit->fvf_main_form_id,"type" => 2,"audit_id" => $audit->fvf_main_audit_id];
                            $is_terminate_sndform = $this->FormViaFormSecondaryModel->checkProcessTermination($argt);
                        }
                    }
                    if ($is_terminate_sndform && !in_array($secondform->fvf_main_form_id, $auditedForms)) {
                        continue;
                    }
                }

                //audited
                if (in_array($secondform->fvf_main_form_id, $auditedForms))continue;

                //@kiran@10082023 - check assigned users exits
                $assigned_users = explode(',',$secondform->assigned_users);
                if(!in_array($user_id,$assigned_users))continue;

                //@kiran@05092023 If-status api not called then return no-data
                $check_ifblock_cnd = $this->Sitefunction->fetchData("form_via_form_if_blocks",array("right_form_id"=>$secondform->fvf_main_form_id,"deleted_at"=>null),"id")[0] ?? "";
                if(!$is_statusapi && $is_newflow == 1 && $check_ifblock_cnd){
                    //continue;
                    //@kiran@22092023 - Ifblock multiple form open not auditable issue resolved
                    $current_formid = $secondform->fvf_main_form_id;
                    $check_ifblock_id = array_reduce($ifstatus_data, function ($carry, $item) use ($current_formid) {
                        if ($item->form_id == $current_formid && $item->ifblock_id > 0) {
                            return $item;
                        }
                        return $carry;
                    }, null);
                    if(!$check_ifblock_id)continue;
                }

                //Check-sequence
                $nodeData = $this->FormViaFormSecondaryModel->checkFormInSequence($secondform->fvf_main_form_id,$audit->fvf_main_form_id);
                if($nodeData && $nodeData->preview_form_id):
                    if (in_array($nodeData->preview_form_id, $auditedForms)):
                        $audit->is_pending_ext_form = 1;break;
                    endif;
                    continue;
                endif;

                //If-block check
                $current_formid = $secondform->fvf_main_form_id;
                $ifstatus_formdata = array_reduce($ifstatus_data, function ($carry, $item) use ($current_formid) {
                    if ($item->form_id == $current_formid) {
                        return $item;
                    }
                    return $carry;
                }, null);
                if(!$ifstatus_formdata && !$check_ifblock_cnd):
                    $audit->is_pending_ext_form = 1;break;
                endif;
                //@kiran@03112023
                if($ifstatus_formdata->is_auditable == 1 && $ifstatus_formdata->ifblock_id == 0):
                    $audit->is_pending_ext_form = 1;break;
                endif;
                if($ifstatus_formdata->ifblock_id == 0):
                    continue;
                endif;
                
                if($ifstatus_formdata->ifblock_users):
                    $ifblock_users_ex = array_filter(explode(',',$ifstatus_formdata->ifblock_users));
                    if(in_array($user_id,$ifblock_users_ex)):
                        $audit->is_pending_ext_form = 1;break;
                    endif;
                else:
                    $audit->is_pending_ext_form = 1;break;
                endif;
            }
            /*If-block-End*/

            /* Process categorization-check*/
            if(!$auditedForms && $audit->process_cate_color):
                $audit->process_cate_auditcolor = $audit->process_cate_color;
            endif;
            if($auditedForms):
                $lastaudited_formid = end($auditedForms);
                $lastaudited_formdata = array_filter($secondary_forms, function($item) use ($lastaudited_formid) {
                    return isset($item->fvf_main_form_id) && $item->fvf_main_form_id === $lastaudited_formid;
                });
                if($lastaudited_formdata->process_cate_color):
                    $audit->process_cate_auditcolor = $lastaudited_formdata->process_cate_color;
                endif;
            endif;

            //@kiran@31082023 - check process-categorization
            $categorizationcheck = array_filter(is_array($terminationCateForms['categorization'])?$terminationCateForms['categorization']:[],function ($item) use ($mainform_id){
                return $item->fvf_main_form_id == $mainform_id;
            });
            if($categorizationcheck):
                if(!$audit->process_cate_auditcolor):
                    $secondq = $this->db->query("SELECT fvf.color_code
                        FROM form_via_form_processcate_conditions AS fvf
                        JOIN form_via_form_main_audit_answers AS fmaa ON fvf.question_id = fmaa.fvf_main_field_id
                        WHERE (fmaa.fvf_main_audit_id = ".$audit->fvf_main_audit_id." OR fmaa.linked_mainaudit_id = ".$audit->fvf_main_audit_id.") AND fvf.form_id = ".$audit->fvf_main_form_id." AND fvf.process_type = 1
                          AND fmaa.answer = fvf.answer_value
                        ORDER BY fmaa.created_at DESC LIMIT 1");
                    $lastauditData = $secondq->num_rows() > 0 ? $secondq->row() : "";
                    if($lastauditData->color_code){
                        $audit->process_cate_auditcolor = $lastauditData->color_code;
                    }
                endif;
            endif;
            /* end - process cate */

            unset($audit->fvf_main_form_id);
            unset($audit->created_at);
            unset($audit->user_id);
            unset($audit->process_cate_color);

            $data[] = $audit;
        }

        $is_more_data = false;
        if($offset !==''):
            $datacount = count($data);
            $is_more_data = $datacount == $pagelimit ? true : $is_more_data;
            $offset = $datacount + (int) $offset;
        endif;

        $status = "success";
        $message = "Audit Status Data-listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,"offset"=>$offset,"is_more_data"=>$is_more_data,'Root'=>$techfiles), 200);
    }

    /*@kiran@26072023 - Hide-question-edit-view */
    public function hideAnswerView_get()
    {
        $user_id = $this->input->get('user_id');
        $fvf_main_op_quest_audit_id = $this->input->get('fvf_main_op_quest_audit_id');
        $fvf_main_audit_id = $this->input->get('fvf_main_audit_id');

        if(!$fvf_main_op_quest_audit_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $hideans_data = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits",array("fvf_main_op_quest_audit_id"=>$fvf_main_op_quest_audit_id))[0] ?? "";
        if(!$hideans_data){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        // @Nilesh@04062026## - added past_days,future_days for date question type in hide answer view
        $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_questions",array("opt_question_id"=>$hideans_data->opt_question_id),"image_attachment_mandatory,is_value_operation,is_value,question_material,scoring_step_range,scoring_max_range,scoring_min_range,past_days,future_days")[0] ?? "";
        // Convert objects to arrays
        $hideans_data = (array) $hideans_data;
        $question_data = (array) $question_data;
        $mergedArray = array_merge($hideans_data, $question_data);
        $hideans_data = (object) $mergedArray;

        $option_question_options = $this->FormViaFormMainModel->getFvfOptionQuestionOptionsApi($hideans_data->opt_question_id);
        $hideans_data->option_question_options = $option_question_options ? $option_question_options : array();

        $hideans_data->image_answer_url = "";
        if($hideans_data->answer_type == 'Image' && $hideans_data->fvf_main_op_quest_answer):
            $hideans_data->image_answer_url = $this->ImageUpload->getAnswerImageUrl($hideans_data->fvf_main_op_quest_answer,$hideans_data->created_at);
        endif;

        $hideans_data->form_unique_number = "";
        $hideans_data->is_watermark = "0";
        if($fvf_main_audit_id && $hideans_data->answer_type == 'Image'):
            $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$fvf_main_audit_id),"fvf_main_form_id,form_unique_number")[0] ?? "";
            $hideans_data->form_unique_number = $audit_data->form_unique_number;
            $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$audit_data->fvf_main_form_id),"is_watermark")[0] ?? "";
            $hideans_data->is_watermark = $form_data->is_watermark ? $form_data->is_watermark : "0";
        endif;

        $status = "success";
        $message = "Hide-Ans Record listed";
        $techfiles = $hideans_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function hideAnswerStore_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $fvf_main_op_quest_audit_id = trim($this->input->post("fvf_main_op_quest_audit_id"));
        $fvf_main_op_quest_answer = trim($this->input->post("fvf_main_op_quest_answer"));

        //@kiran@05022025#dropdownoptionquestionaudit
        $ans_opt_question_id = trim($this->input->post("ans_opt_question_id"));
        $ans_opt_question_value = trim($this->input->post("ans_opt_question_value"));
        $hidden_answer_remark = trim($this->input->post("answer_remark"));//@mitesh@24072025#NextLevelHiddenQuestionRemark
        
        if(!$user_id || !$fvf_main_op_quest_audit_id) {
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

        $update_ans = array(
            "fvf_main_op_quest_answer"=>$fvf_main_op_quest_answer,
            "ans_opt_question_id" => $ans_opt_question_id ? $ans_opt_question_id : null,
            "ans_opt_question_value" => $ans_opt_question_value !=='' ? $ans_opt_question_value : null,
            "fvf_main_op_quest_answer_remark" => $hidden_answer_remark,//@mitesh@24072025#NextLevelHiddenQuestionRemark
        );
        $is_updated = $this->Sitefunction->updateData("form_via_form_main_opt_quest_audits","fvf_main_op_quest_audit_id",$fvf_main_op_quest_audit_id,$update_ans);

        if(!$is_updated){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        //@mitesh@09122025#ProcessQueueForFvfCombined
        $fvf_main_audit_id = $this->db->query("
                SELECT fvf_main_audit_id 
                FROM form_via_form_main_audit_answers 
                WHERE fvf_main_ans_id = (
                    SELECT fvf_main_ans_id 
                    FROM form_via_form_main_opt_quest_audits
                    WHERE fvf_main_op_quest_audit_id = ?
                )
            ", [$fvf_main_op_quest_audit_id])->row('fvf_main_audit_id');

        if($fvf_main_audit_id)
        {
            //@mitesh@09122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/api/v2/FormViaFormMainControllerApi.php > hideAnswerStore_post');
            //end@mitesh@09122025#ProcessQueueForFvfCombined
        }
        //end@mitesh@09122025#ProcessQueueForFvfCombined

        $status = "success";
        $message = "Answer Updated";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    /*end*/
}

?>