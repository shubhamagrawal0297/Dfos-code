<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormTaskControllerApi extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('FormViaFormTaskModel');
        $this->load->model('FormViaFormSubModel');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('ImageUpload');
        $techfiles = array();
    }

    public function taskList_get()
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
        
        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id);
        $auditlist = $this->FormViaFormTaskModel->getFvmTaskList($array_arg);

        if(count($auditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  
        
        $data = array();

        foreach ($auditlist as $key => $value) {

            $auditor_data = $this->User->getUserdataFromId($value->user_id);
            $value->audited_by = $auditor_data ? $auditor_data->name : "";

            $value->fvf_form_main_question_answer = "";
            if($value->is_display_resource && $value->resource_id){
                $resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value->resource_id);
                $value->fvf_form_main_question_answer = $resource_data ? $resource_data->location_name : "";
            }else if($value->fvf_form_main_question){
                $array_arg = array("fvf_main_field_id"=>$value->fvf_form_main_question,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
                $value->fvf_form_main_question_answer = $this->FormViaFormMainModel->formMainQuestionAnswer($array_arg);
            }

            $value->audit_status_name = "Submitted";
            $value->task_status_name = $this->FormViaFormMainModel->checkTaskStatus($value->fvf_main_audit_id);
            $value->is_action_tab = $this->FormViaFormMainModel->checkIsNCAudit($value->fvf_main_audit_id);
            $value->is_approve_tab = !$value->approver_users ? 0 : 1;
            
            $array_arg = array("fvf_main_form_id"=>$value->fvf_main_form_id,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
            $value->subform_data = $this->FormViaFormSubModel->getSubFormStatus($array_arg);
            $data[] = $value;
        }
        
        $status = "success";
        $message = "Audit listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function taskDetail_get()
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $user_id = $this->input->get("user_id");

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
        
        $array_arg = array("user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
        $auditlist = $this->FormViaFormTaskModel->getFvmTaskDetail($array_arg);

        if(count($auditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  
        
        $data = $auditlist;
        
        $status = "success";
        $message = "Audit listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function taskSubmit_post()
    {
        $user_id = $this->input->post("user_id");
        $task_completion_date = $this->input->post("task_completion_date");// 1,2
        $task_remark = $this->input->post("task_remark");
        $form_type = $this->input->post("form_type");
        $id = $this->input->post("id");

        if(!$id || !$user_id || !$task_completion_date || !$form_type)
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

        $task_completion_image = null;   
        if(isset($_FILES['task_completion_image']) && $_FILES['task_completion_image']){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/task_images/";
            $task_completion_image = $this->ImageUpload->file_upload($upload_path,'task_completion_image');
        }

        $task_insert = array(
            "task_remark"=>$task_remark,
            "task_completion_date"=>$task_completion_date,
            "task_completion_image"=>$task_completion_image,
            "task_responsibility_id"=>$user_id,
            "task_status"=>2,
            "task_submitted_date"=>CURRENT_DATETIME,
            "task_completion_at"=>CURRENT_DATETIME
        );
        if($form_type == "main_form"){
            $up_res = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$id,$task_insert);
        }
        if($form_type == "sub_form"){
            $up_res = $this->Sitefunction->updateData("form_via_form_sub_audit_answers","fvf_sub_ans_id",$id,$task_insert);
        }
        
        if(!$up_res){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $auditIdQueue = $this->Sitefunction->getAuditId($id);
        if($auditIdQueue)
        {
            //@mitesh@22042026#combinedtablebotcall#Add this bot as per Aviral and Dinesh request
            $this->load->model('v3/BotModel');
            $botdataarg = array(
                "audit_id" => $auditIdQueue,
                "url" => site_url()
            );
            $this->BotModel->auditSubmitCombinedTableBotStatic($botdataarg);
            //end

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormTaskControllerApi.php > taskSubmit_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }
        
        $status = "success";
        $message = "Action submitted Succesfully.";
        $techfiles = (object) array("id"=>$id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function taskAcceptSubmit_post()
    {
        $user_id = $this->input->post("user_id");
        $form_type = $this->input->post("form_type");//main_form,sub_form
        $id = $this->input->post("id"); //fvf_main_ans_id

        if(!$id || !$user_id || !$form_type)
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

        $task_insert = array(
            "task_responsibility_id"=>$user_id,
            "task_accepted_date"=>CURRENT_DATETIME
        );
        if($form_type == "main_form"){
            $up_res = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$id,$task_insert);
        }
        if($form_type == "sub_form"){
            $up_res = $this->Sitefunction->updateData("form_via_form_sub_audit_answers","fvf_sub_ans_id",$id,$task_insert);
        }

        if(!$up_res){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $auditIdQueue = $this->Sitefunction->getAuditId($id);
        if($auditIdQueue)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormTaskControllerApi.php > taskAcceptSubmit_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }
        
        $status = "success";
        $message = "Task Accepted Successfully.";
        $techfiles = (object) array("id"=>$id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function taskReScheduleSubmit_post()
    {
        $user_id = $this->input->post("user_id");
        $form_type = $this->input->post("form_type");//main_form,sub_form
        $id = $this->input->post("id"); //fvf_main_ans_id
        $task_target_date = $this->input->post("task_target_date");
        
        if(!$id || !$user_id || !$form_type || !$task_target_date)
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

        $task_insert = array(
            "task_target_date"=>$task_target_date,
        );

        if($form_type == "main_form"){
            $up_res = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$id,$task_insert);
        }
        if($form_type == "sub_form"){
            $up_res = $this->Sitefunction->updateData("form_via_form_sub_audit_answers","fvf_sub_ans_id",$id,$task_insert);
        }

        if(!$up_res){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $auditIdQueue = $this->Sitefunction->getAuditId($id);
        if($auditIdQueue)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormTaskControllerApi.php > taskReScheduleSubmit_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }
        
        $status = "success";
        $message = "Task Re-schedule Successfully.";
        $techfiles = (object) array("id"=>$id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function taskReleaseSubmit_post()
    {
        $user_id = $this->input->post("user_id");
        $id = $this->input->post("id");

        if(!$id || !$user_id){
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
        
        $task_insert = array(
            "task_status"=>1,
            "is_nc_hold"=>NULL
        );
        $up_res = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$id,$task_insert);

        if(!$up_res){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $auditIdQueue = $this->Sitefunction->getAuditId($id);
        if($auditIdQueue)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormTaskControllerApi.php > taskReleaseSubmit_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }
        
        $status = "success";
        $message = "Task Released Successfully.";
        $techfiles = (object) array("fvf_main_ans_id"=>$id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /*
    @kiran@27-4-23
    New api created for NC list for mainform and subform
    */
    public function taskListNew_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $offset = $this->input->get("offset");
        $form_id = $this->input->get("form_id");
        $is_totaltask = $this->input->get("is_totaltask");

        //Filter status 0 : All , 1 : Pending , 2 : Completed
        $filter_status = $this->input->get("filter_status");
        //Form type 1 as Main form NC 2 as Subform NC
        $form_type = $this->input->get("form_type");

        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = !empty($headers['Authorization'])?$headers['Authorization']:$headers['authorization'];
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

        $pagelimit = 20;
        $offset = $offset ?? 0;
        $arg = (object) array("module_id"=>$module_id,"user_id"=>$user_id,"offset"=>$offset,"pagelimit"=>$pagelimit,"form_type"=>$form_type,"filter_status"=>$filter_status,"form_id"=>$form_id);
        if($form_type == 2):
            $data = $this->FormViaFormTaskModel->getSubformTaskListApi($arg);
        else:
            $data = $this->FormViaFormTaskModel->getMainformTaskListApi($arg);
        endif;

        //@kiran@1-6-2023 for web return count of all
        $total_taskcount = "0";
        if($is_totaltask == 1):
            $arg->is_totaltask = 1;
            if($form_type == 2):
                $total_taskcount = $this->FormViaFormTaskModel->getSubformTaskListApi($arg);
            else:
                $total_taskcount = $this->FormViaFormTaskModel->getMainformTaskListApi($arg);
            endif;
        endif;
        //End

        //get all pending task count #vipin@10Oct2023
        $pend_arg = (object) array("module_id"=>$module_id,"user_id"=>$user_id,"offset"=>$offset,"pagelimit"=>$pagelimit,"form_type"=>$form_type,"filter_status"=>1,"form_id"=>$form_id);
        $pend_arg->is_totaltask = 1;
        if($form_type == 2):
                $total_pending_taskcount = $this->FormViaFormTaskModel->getSubformTaskListApi($pend_arg);
            else:
                // $total_taskcount = $this->FormViaFormTaskModel->getMainformTaskListApi($arg);
                $total_pending_taskcount = $this->FormViaFormTaskModel->getMainformTaskListApi($pend_arg);
            endif;
        //end
            $total_pending_taskcount = empty($total_pending_taskcount)? 0 : $total_pending_taskcount;

        if(!$data){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $is_more_data = false;
        if($offset !==''):
            $datacount = count($data);
            $is_more_data = $datacount == $pagelimit ? true : $is_more_data;
            $offset = $datacount + (int) $offset;
        endif;

        $status = "success";
        $message = "Task listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,"offset"=>$offset,"is_more_data"=>$is_more_data,"total_taskcount"=>$total_taskcount,"total_pending_taskcount"=>$total_pending_taskcount,'Root'=>$techfiles), 200);
    }
    /* @kiran@22-5-2023
    New api for main and subform list in task to me screen filter
    */
    public function taskFormList_get()
    {
        $module_id = $this->input->get('module_id');
        $user_id = $this->input->get('user_id');

        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = !empty($headers['Authorization'])?$headers['Authorization']:$headers['authorization'];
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

        $arg = (object) array("module_id"=>$module_id,"user_id"=>$user_id);
        $data = $this->FormViaFormTaskModel->getTaskFormsApi($arg);

        if(!$data){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Form list.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>