<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ChecksheetAuditController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('ChecksheetAuditModel');
        $this->load->model('ChecksheetWorkflowModel');
        $this->load->model('EmailModel');
        $this->load->model('NotificationModel');
        $this->load->model('ScheduleModel');
        $this->load->model('ImageUpload');
        $this->load->model('CheckOptionQuesModel');
        $techfiles = array();
	}

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }

	public function checksheetAudit_post_06122020()
	{
        /* sample for json */
        /*[{"section_name":"Toilet Header","answer_image":"","ans_option_note":"","answer":"123","is_value_comment":"","answer_remark":"","answer_type":"Textbox","question_name":"Test Textinput","section_id":"1","question_id":"49","answer_description":"","schedule_id":"0"},{"section_name":"Section Radio","answer_image":"","ans_option_note":"NotOk","answer":"NotOk","is_value_comment":"1234","answer_remark":"test remark","answer_type":"Radio","question_name":"test question ","section_id":"4","question_id":"11","answer_description":"test descriptio","schedule_id":"0"}]*/
        /* end */
        
		$user_id = trim($this->input->post("user_id"));
        $checksheet_id = trim($this->input->post("checksheet_id"));
        $schedule_id = trim($this->input->post("schedule_id"));
        $question_answer_json = trim($this->input->post("question_answer_json"));
        $department_id = trim($this->input->post("department_id"));
        $location_id = trim($this->input->post("location_id"));
        $schedule_date = trim($this->input->post("schedule_date"));

        $module_id = trim($this->input->post("module_id"));
        $total_score = trim($this->input->post("total_score"));
        $audit_duration = trim($this->input->post("audit_duration"));

        if(isset($user_id) && $user_id !='' && $checksheet_id !='' && $checksheet_id !='' && $question_answer_json !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    if($this->is_json($question_answer_json)){

                        $question_answer_array = json_decode($question_answer_json);

                        $notok_question = "no";

                        $rand_number = random_int(10,100);
                        $audit_unique_id = strtotime(CURRENT_DATETIME).$rand_number;
                        
                        if($schedule_id && $schedule_id !='' && $schedule_id !=0){
                            $schedule_data = $this->Sitefunction->getIdWiseData("schedules","schedule_id",$schedule_id);
                            $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$schedule_data->location_id);
                            $department_id = $location_data->department_id;
                            $location_id = $location_data->location_id;
                        }
                        else
                        {
                            //check user have any scheduled checksheet and not audited for that checksheet then pass schedule_id
                            $scheduled_checksheet_id = $this->ChecksheetAuditModel->checkAnyScheduleForAudit($user_id,$checksheet_id);

                            if($department_id !="" && $location_id !=""){
                                //
                            }else{
                                $schedule_data = $this->Sitefunction->getIdWiseData("schedules","schedule_id",$scheduled_checksheet_id);
                                $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$schedule_data->location_id);
                                $department_id = $location_data->department_id;
                                $location_id = $location_data->location_id;
                            }
                        }

                        $audit_image = '';   
                        if(isset($_FILES['audit_image']) && $_FILES['audit_image'] !='')
                        {
                            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."audit_image/";
                            $audit_image = $this->ImageUpload->file_upload($upload_path,'audit_image');
                        } 

                        $auditor_signature = '';
                        if($_FILES['auditor_signature'] && $_FILES['auditor_signature']['tmp_name']){
                            $pathext = $_FILES['auditor_signature']['name'];
                            $ext = pathinfo($pathext, PATHINFO_EXTENSION);
                            $signature_image_name = $audit_unique_id.".".$ext;
                            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/";
                            $auditor_signature = $this->ImageUpload->file_upload($upload_path,'auditor_signature');
                        }
                        $auditor_signature_base64 = $this->input->post("auditor_signature_base64");//Passing from Web
                        if($auditor_signature_base64){
                            $signature_image_name = $audit_unique_id.".png";
                            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/";
                            $auditor_signature = $this->ImageUpload->uploadbase64Image($auditor_signature_base64,$upload_path,$signature_image_name);
                        }

                        $audit_duration = gmdate("H:i:s", $audit_duration);

                        foreach ($question_answer_array as $key => $value) {

                            if($value->answer !=null && $value->answer !="")
                            {
                                $ans_option_note = isset($value->ans_option_note) ? $value->ans_option_note : "";

                                //Radio button deviation selected
                                if(isset($value->ans_deviation) && $value->ans_deviation == 'NotOk'){
                                    $ans_option_note = $value->ans_deviation;
                                }

                                if($ans_option_note == 'NotOk'){
                                    $notok_question = "yes";
                                }

                                if($value->answer_type == 'Number'){
                                    //Check if is_number_range == 1 and answer between min and max range or not
                                    if($value->answer !=''){
                                        $number_range_check = $this->ChecksheetAuditModel->checkNumberNotOkRange($value->question_id,$value->answer);
                                        if($number_range_check == 'yes'){
                                            $notok_question = "yes";
                                            $ans_option_note = "NotOk";
                                        }
                                    }
                                }
                                
                                $insert_array = array(
                                    "audit_unique_id"=>$audit_unique_id,
                                    "user_id"=>$user_id,
                                    "module_id"=>$module_id ? $module_id : 1,
                                    "checksheet_id"=>$checksheet_id,
                                    "section_id"=>$value->section_id,
                                    "department_id"=>isset($department_id) && $department_id !='' ? $department_id : 0,
                                    "location_id"=>isset($location_id) && $location_id !='' ? $location_id : 0,
                                    "section_name"=>isset($value->section_name) ? $value->section_name : '',
                                    "question_id"=>isset($value->question_id) ? $value->question_id : '',
                                    "question_name"=>$value->question_name,
                                    "answer_type"=>$value->answer_type,
                                    "answer"=>$value->answer,
                                    "schedule_id"=>isset($schedule_id) && $schedule_id !='' && $schedule_id !=null ? $schedule_id : 0,
                                    "answer_remark"=>isset($value->answer_remark) ? $value->answer_remark : '',
                                    "is_value_comment"=>isset($value->is_value_comment) ? $value->is_value_comment : '',
                                    "answer_image"=>$answer_image,
                                    "answer_description"=>isset($value->answer_description) ? $value->answer_description : "",
                                    "approve_status"=>0,
                                    "ans_option_note"=>$ans_option_note,
                                    "total_score"=>$total_score ? $total_score : 0,
                                    "audit_image"=>$audit_image,
                                    "is_scoring_value_comment"=>isset($value->is_scoring_value_comment) ? $value->is_scoring_value_comment : "",
                                    "is_improvement_point"=>isset($value->is_improvement_point) ? $value->is_improvement_point : 0,
                                    "is_repeated_nc"=>isset($value->is_repeated_nc) ? $value->is_repeated_nc : 0,
                                    "audit_duration"=>$audit_duration,
                                    "auditor_signature"=>$auditor_signature,
                                    "created_at"=>CURRENT_DATETIME,
                                    "updated_at"=>CURRENT_DATETIME,
                                );

                                if(isset($scheduled_checksheet_id) && $scheduled_checksheet_id !=''){
                                    $insert_array['schedule_id'] = $scheduled_checksheet_id;
                                }

                                if($schedule_id !='' && $schedule_id !=0 && $schedule_id !=null){
                                    $created_time = date("H:i:s",strtotime(CURRENT_DATETIME));
                                    if($schedule_date !=null && $schedule_date !=''){
                                        $created_at = $schedule_date." ".$created_time;
                                    }else{
                                        $created_at = CURRENT_DATETIME;
                                    }
                                    $insert_array['created_at'] = $created_at;
                                }
                                

                                $insert_array['answer_image'] = "";
                                
                                /* Answer Image Code*/
                                if(isset($value->audit_temp_image)){
                                    //audit_temp_image : passed in api/v2/checksheet/audit/tempimageupload api
                                    $insert_array['answer_image'] = $value->audit_temp_image;
                                }else{
                                    //Old app before (25092020)
                                    if(isset($value->answer_image) && $value->answer_image){
                                        if (filter_var($value->answer_image, FILTER_VALIDATE_URL) !== false) {
                                            $answer_image = basename($value->answer_image);
                                            $insert_array['answer_image'] = $answer_image;
                                        }
                                    }
                                    //web
                                    if(isset($value->answer_image_name) && $value->answer_image_name){
                                        if (filter_var($value->answer_image_name, FILTER_VALIDATE_URL) !== false) {
                                            $answer_image = basename($value->answer_image_name);
                                            $insert_array['answer_image'] = $answer_image;
                                        }
                                    }
                                }
                                /* End*/
                                
                                $inserted_id = $this->Sitefunction->insertData("checksheet_audits",$insert_array);

                                if($inserted_id && $value->option_question_answer){
                                    $insert_arg = array("option_question_answer"=>$value->option_question_answer,"audit_id"=>$inserted_id,"user_id"=>$user_id);
                                    $this->insertOptionQuestionAudit($insert_arg);
                                }

                                if($ans_option_note == 'NotOk'){
                                    if(isset($value->task_responsibility_id) && $value->task_responsibility_id !=''){
                                        $deviation_array = array("task_responsibility_id"=>$value->task_responsibility_id,"task_target_date"=>$value->task_target_date,"task_counter_measure"=>$value->task_counter_measure,"audit_id"=>$inserted_id);
                                        $task_inserted = $this->AssignNotokAudit($deviation_array);

                                        if($task_inserted){
                                            /* Send Notification for responsible user */
                                            $noti_arg = array("user_id"=>$user_id,"task_responsibility_id"=>$value->task_responsibility_id,"audit_id"=>$inserted_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"target_date"=>$value->task_target_date);
                                            $this->NotificationModel->sendNotificationTaskResponsibility($noti_arg);
                                            $this->EmailModel->sendEmailTaskResponsibility($noti_arg);
                                            /* end */
                                        }
                                    }

                                    /* checksheet workflow*/
                                    if(!$value->task_responsibility_id && $ans_option_note == "NotOk"){
                                        $this->load->model('ChecksheetWorkflowModel');
                                        $deviation_array = array("task_counter_measure"=>$value->task_counter_measure,"audit_id"=>$inserted_id,"question_id"=>$value->question_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname);
                                        $workflowinserted = $this->ChecksheetWorkflowModel->AssignChecksheetQuestionWorkflow($deviation_array);
                                    }
                                    /* end */
                                }
                            }
                        }
                        
                        if(isset($inserted_id) && $inserted_id !='')
                        {
                            $audit_unique_id = (string)$audit_unique_id;
                            $data = array("audit_unique_id"=>$audit_unique_id,"notok_question"=>$notok_question);
                            
                            /* Notification for all approver */
                            $noti_arg = array("audit_unique_id"=>$audit_unique_id,"user_id"=>$user_id,"checksheet_id"=>$checksheet_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname);
                            $this->NotificationModel->checksheetAuditApproverNotificationSend($noti_arg);
                            /* end */
                            
                            /* Return device_id */
                            $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
                            //$data['device_id'] = $checksheet_data->device_id;
                            $data['device_id'] = "0";
                            /* end */
                            
                            $status = "success";
                            $message = "Record inserted Successfully.";
                            $techfiles = $data;
                        }
                        else
                        {
                            $status = "error";
                            $message = "Insert Error.";
                            $techfiles = array(); 
                        }

                    } else {

                        $status = "error";
                        $message = "Not valid json.";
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

    function insertOptionQuestionAudit($array_arg){
        //"option_question_answer":[{"opt_question_id":8,"opt_question_name":"Test","answer_type":"Radio","check_op_quest_answer":"yes","check_op_quest_answer_remark":"test remark"}]
        foreach ($array_arg['option_question_answer'] as $key => $value) {
            $insert_array = array(
                "user_id"=>$array_arg['user_id'],
                "audit_id"=>$array_arg['audit_id'],
                "opt_question_id"=>$value->opt_question_id,
                "opt_question_name"=>$value->opt_question_name,
                "answer_type"=>$value->answer_type,
                "check_op_quest_answer"=>$value->check_op_quest_answer,
                "check_op_quest_answer_remark"=>$value->check_op_quest_answer_remark
            );
            $inserted_id = $this->Sitefunction->insertData("checksheet_opt_quest_audits",$insert_array);
        }
    }

    public function AssignNotokAudit($deviation_array)
    {
        //$deviation_array = json_decode($deviation_array);
        
        if($deviation_array !='')
        {
            $insert_task = array(
                "task_target_date"=>isset($deviation_array['task_target_date']) ? $deviation_array['task_target_date'] : "",
                "task_responsibility_id"=>isset($deviation_array['task_responsibility_id']) ? $deviation_array['task_responsibility_id'] : "",
                "task_counter_measure"=>isset($deviation_array['task_counter_measure']) ? $deviation_array['task_counter_measure'] : "",
                "task_status"=>1,
                "task_created_at"=>CURRENT_DATETIME
            );
            
            $inserted_id = $this->Sitefunction->updateData("checksheet_audits","audit_id",$deviation_array['audit_id'],$insert_task);

            return $inserted_id;
        }
    }

    public function checksheetAuditList_get()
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
                    $audit_list = $this->ChecksheetAuditModel->getChecksheetAudit($decodedToken);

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

    public function checksheetAuditView_get($audit_unique_id)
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
                    $audit_list = $this->ChecksheetAuditModel->getAuditViewList($audit_unique_id,$user_id);

                    if(isset($audit_list) && $audit_list !='')
                    {
                        $data = array();

                        foreach ($audit_list as $key => $value) {

                            if($value->answer_image){
                                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/".$value->answer_image;
                                $value->answer_image = file_exists($image_url) ?  site_url().$image_url : "";
                            }
                            if($value->task_completion_image){
                                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."task_image/".$value->task_completion_image;
                                $value->task_completion_image = file_exists($image_url) ?  site_url().$image_url : "";
                            }
                            if($value->task_image){
                                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."task_image/".$value->task_image;
                                $value->task_image = file_exists($image_url) ?  site_url().$image_url : "";
                            }
                            if($value->auditor_signature){
                                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/".$value->auditor_signature;
                                $value->auditor_signature = file_exists($image_url) ?  site_url().$image_url : "";
                            }

                            $task_responsibility_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);

                            $value->task_responsibility_id = $task_responsibility_data !='' ? $task_responsibility_data->firstname." ".$task_responsibility_data->lastname : 'Not Assigned yet.';

                            $value->is_repeated_nc = $value->is_repeated_nc == 0 ? "No" : "Yes";
                            $value->is_improvement_point = $value->is_improvement_point == 0 ? "No" : "Yes";

                            $value->task_target_date = $value->task_target_date == "0000-00-00" ? "" : $value->task_target_date;

                            /* New parameters */
                            $task_status = $value->task_status;
                            if($task_status == "0"){
                                $value->task_status = "Pending";
                            }else if($task_status == "1"){
                                $value->task_status = "Submitted";
                            }else if($task_status == "2"){
                                $value->task_status = "Completed";
                            }

                            $nc_approve_status = $value->nc_approve_status;
                            $value->nc_approve_status_name = "";
                            if($nc_approve_status == "0"){
                                $value->nc_approve_status_name = "Pending";
                            }else if($nc_approve_status == "1"){
                                $value->nc_approve_status_name = "Approved";
                            }else if($nc_approve_status == "2"){
                                $value->nc_approve_status_name = "Rejected";
                            }

                            $value->task_completion_date = $value->task_completion_date == "0000-00-00" ? "" : $value->task_completion_date;

                            if($value->cw_unique_id && $value->task_status !=2){
                                $value->task_responsibility_id = $this->ChecksheetWorkflowModel->getTaskUsersByUniqueId($value->cw_unique_id);
                            }

                            /* end */

                            /* get Option Audit data*/
                            $option_audit = $this->CheckOptionQuesModel->getOptionAuditListApi($value->audit_id);
                            $value->option_audit = $option_audit;
                            /* end */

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

    public function AuditNotOkImage_post()
    {
    	$user_id = trim($this->input->post("user_id"));
    	$question_id = trim($this->input->post("question_id"));
    	$checksheet_id = trim($this->input->post("checksheet_id"));
        $audit_temp_image = trim($this->input->post("audit_temp_image"));

        if(isset($user_id) && $user_id !='' && $question_id !='')
        {
            $headers = $this->input->request_headers();
             //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {  
                    $this->ChecksheetAuditModel->deleteAlreadyUploadedNotOkImage($checksheet_id,$question_id,$user_id);

                    $audit_temp_image = '';   
                    
                    if(isset($_FILES['audit_temp_image']) && $_FILES['audit_temp_image'] !='')
                    {
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/";
                        $audit_temp_image = $this->ImageUpload->file_upload($upload_path,'audit_temp_image');
                    } 
                    
                    $insert_image = array(
                        "audit_temp_image"=>$audit_temp_image,
                        "user_id"=>$user_id,
                        "question_id"=>$question_id,
                        //"checksheet_id"=>$checksheet_id,
                        "created_at"=>CURRENT_DATETIME
                    );

                    $inserted_id = $this->Sitefunction->insertData("audit_temp_image",$insert_image);

                    if($inserted_id)
                    {
                    	$audit_image_url = site_url().$upload_path.$audit_temp_image;
                    	$data = array("audit_temp_image"=>$audit_image_url);
                    	
                        $status = "success";
                        $message = "Task assigned Successfully.";
                        $techfiles = $data;
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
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

    public function uploadTempImage_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $question_id = trim($this->input->post("question_id"));
        
        if(!$user_id || !$question_id || !$_FILES['audit_temp_image'] || !$_FILES['audit_temp_image']['tmp_name']) {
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
        if(isset($_FILES['audit_temp_image']) && $_FILES['audit_temp_image'] !=''){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/";
            $audit_temp_image = $this->ImageUpload->file_upload($upload_path,'audit_temp_image');
        }
        
        if(!$audit_temp_image){
            $status = "error";
            $message = "Something went wrong";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $audit_temp_image_url = site_url()."uploads/answer_image/".$audit_temp_image;

        $status = "success";
        $message = "Image uploaded";
        $techfiles = (object) array("audit_temp_image"=>$audit_temp_image,"audit_temp_image_url"=>$audit_temp_image_url);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /* New changes - 6-12-2020 : kiran*/
    public function checksheetAudit_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $checksheet_id = trim($this->input->post("checksheet_id"));
        $schedule_id = trim($this->input->post("schedule_id"));
        $question_answer_json = trim($this->input->post("question_answer_json"));
        $schedule_date = trim($this->input->post("schedule_date"));
        $module_id = trim($this->input->post("module_id"));
        $total_score = trim($this->input->post("total_score"));
        $audit_duration = trim($this->input->post("audit_duration"));

        $site_id = trim($this->input->post("site_id"));
        $plant_id = trim($this->input->post("plant_id"));
        $area_id = trim($this->input->post("area_id"));

        if(!$user_id || !$checksheet_id || !$question_answer_json || !$module_id){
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

        if(!$this->is_json($question_answer_json)){
            $status = "error";
            $message = "Wrong Json format.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $rand_number = random_int(10,100);
        $audit_unique_id = strtotime(CURRENT_DATETIME).$rand_number;

        $question_answer_array = json_decode($question_answer_json);

        $auditor_signature = '';
        if($_FILES['auditor_signature'] && $_FILES['auditor_signature']['tmp_name']){
            $pathext = $_FILES['auditor_signature']['name'];
            $ext = pathinfo($pathext, PATHINFO_EXTENSION);
            $signature_image_name = $audit_unique_id.".".$ext;
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/";
            $auditor_signature = $this->ImageUpload->file_upload($upload_path,'auditor_signature');
        }
        $auditor_signature_base64 = $this->input->post("auditor_signature_base64");//Passing from Web
        if($auditor_signature_base64){
            $signature_image_name = $audit_unique_id.".png";
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/";
            $auditor_signature = $this->ImageUpload->uploadbase64Image($auditor_signature_base64,$upload_path,$signature_image_name);
        }

        if(!$schedule_id){
            $scheduled_id = $this->ChecksheetAuditModel->checkAnyScheduleForAudit($user_id,$checksheet_id);
        }

        $audit_duration = gmdate("H:i:s", $audit_duration);
        $notok_question = "";
        $send_report_ids = "";
        
        foreach ($question_answer_array as $key => $value) {
            if($value->answer || $value->answer_type == "no_answer_type"){
                $ans_option_note = $value->ans_option_note;
                if(isset($value->ans_deviation) && $value->ans_deviation == 'NotOk'){
                    $ans_option_note = $value->ans_deviation;
                }

                if($ans_option_note == 'NotOk'){
                    $notok_question = "yes";
                }
                
                //If number in not range then consider as NotOk
                if($value->answer_type == 'Number'){
                    $number_range_check = $this->ChecksheetAuditModel->checkNumberNotOkRange($value->question_id,$value->answer);
                    if($number_range_check == 'yes'){
                        $notok_question = "yes";
                        $ans_option_note = "NotOk";
                    }
                }

                $insert_array = array(
                    "audit_unique_id"=>$audit_unique_id,
                    "user_id"=>$user_id,
                    "module_id"=>$module_id,
                    "checksheet_id"=>$checksheet_id,
                    "section_id"=>$value->section_id,
                    "section_name"=>$value->section_name,
                    "question_id"=>$value->question_id,
                    "question_name"=>$value->question_name,
                    "answer_type"=>$value->answer_type,
                    "answer"=>$value->answer ? $value->answer : "",
                    "schedule_id"=>$schedule_id ? $schedule_id : 0,
                    "answer_remark"=>isset($value->answer_remark) ? $value->answer_remark : '',
                    "is_value_comment"=>isset($value->is_value_comment) ? $value->is_value_comment : '',
                    "answer_description"=>isset($value->answer_description) ? $value->answer_description : "",
                    "approve_status"=>0,
                    "ans_option_note"=>$ans_option_note,
                    "total_score"=>$total_score ? $total_score : 0,
                    "audit_image"=>"",
                    "is_scoring_value_comment"=>isset($value->is_scoring_value_comment) ? $value->is_scoring_value_comment : "",
                    "is_improvement_point"=>isset($value->is_improvement_point) ? $value->is_improvement_point : 0,
                    "is_repeated_nc"=>isset($value->is_repeated_nc) ? $value->is_repeated_nc : 0,
                    "audit_duration"=>$audit_duration,
                    "auditor_signature"=>$auditor_signature,
                    "schedule_id"=>$scheduled_id ? $scheduled_id : 0,
                    "site_id"=>$site_id ? $site_id : 0,
                    "plant_id"=>$plant_id ? $plant_id : 0,
                    "area_id"=>$area_id ? $area_id : 0,
                    "created_at"=>CURRENT_DATETIME,
                    "updated_at"=>CURRENT_DATETIME,
                );

                $insert_array['workflow_type'] = isset($value->workflow_type) ? $value->workflow_type : 0;
                $insert_array['cw_unique_id'] = isset($value->cw_unique_id) ? $value->cw_unique_id : "";
                $insert_array['task_target_date'] = isset($value->task_target_date) && $value->task_target_date ? $value->task_target_date : "0000-00-00";

                if($value->workflow_type){
                    $insert_array['task_status'] = 1;
                }

                if($schedule_date && $scheduled_id){
                    $created_time = date("H:i:s",strtotime(CURRENT_DATETIME));
                    $created_at = $schedule_date." ".$created_time;
                    $insert_array['created_at'] = $created_at;
                }

                if(isset($value->audit_temp_image)){
                    $insert_array['answer_image'] = $value->audit_temp_image;
                }

                if($value->answer_type == "Resource"){
                    $array_arg = array("location_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                    $resource_data = $this->ChecksheetAuditModel->getResourceIdFromName($array_arg);
                    if($resource_data){
                        $insert_array['location_id'] = $resource_data->location_id;
                    }
                }

                if($value->answer_type == "Dropdown" || $value->answer_type == "Radio" || $value->answer_type == "Checkbox") {
                    $array_op = array("question_id"=>$value->question_id,"answer"=>$value->answer);
                    $option_data = $this->ChecksheetAuditModel->getAnsOptionId($array_op);
                    if($option_data && $option_data->optionids){
                        $insert_array['ans_option_id'] = $option_data->optionids;
                        $send_report_ids = $option_data->report_usersids ? $option_data->report_usersids : $send_report_ids;
                    }
                }

                $inserted_id = $this->Sitefunction->insertData("checksheet_audits",$insert_array);

                if($inserted_id && $value->option_question_answer){
                    $insert_arg = array("option_question_answer"=>$value->option_question_answer,"audit_id"=>$inserted_id,"user_id"=>$user_id);
                    $this->insertOptionQuestionAudit($insert_arg);
                }

                if(isset($value->task_responsibility_id) && $value->task_responsibility_id){
                    $deviation_array = array("task_responsibility_id"=>$value->task_responsibility_id,"task_target_date"=>$value->task_target_date,"task_counter_measure"=>$value->task_counter_measure,"audit_id"=>$inserted_id);
                    $task_inserted = $this->AssignNotokAudit($deviation_array);
                    if($task_inserted){
                        //Send Notification for responsible user
                        $email_arg = array("user_id"=>$user_id,"task_responsibility_id"=>$value->task_responsibility_id,"audit_id"=>$inserted_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"target_date"=>$value->task_target_date);
                        $this->EmailModel->sendEmailTaskResponsibility($email_arg);

                        $noti_arg = array("user_id"=>$user_id,"checksheet_id"=>$checksheet_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"responsibility_id"=>$value->task_responsibility_id,"audit_id"=>$audit_id,"audit_unique_id"=>$audit_unique_id,"send_notification"=>array("action_assigned"));
                        $this->NotificationModel->checksheetAuditNotification($noti_arg);
                        
                    }
                }

                //checksheet workflow
                if(!$value->task_responsibility_id && $ans_option_note == "NotOk"){
                    $deviation_array = array("task_counter_measure"=>$value->task_counter_measure,"audit_id"=>$inserted_id,"question_id"=>$value->question_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"audit_unique_id"=>$audit_unique_id);
                    $workflowinserted = $this->ChecksheetWorkflowModel->AssignChecksheetQuestionWorkflow($deviation_array);
                }
            }
        }

        if(!$inserted_id){
            $status = "error";
            $message = "Insert Error.";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $audit_unique_id = (string)$audit_unique_id;
        $data = array("audit_unique_id"=>$audit_unique_id,"notok_question"=>$notok_question);
        
        //Notification
        $noti_arg = array("audit_unique_id"=>$audit_unique_id,"user_id"=>$user_id,"checksheet_id"=>$checksheet_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"send_notification"=>array("approver","monitor"));
        $this->NotificationModel->checksheetAuditNotification($noti_arg);
        
        $data['device_id'] = "0";

        if($send_report_ids){
            $array_arg = array("report_usersids"=>$send_report_ids,"checksheet_id"=>$checksheet_id,"audit_unique_id"=>$audit_unique_id,"user_id"=>$user_id,"audited_by"=>$decodedToken->firstname." ".$decodedToken->lastname,"checksheet_id"=>$checksheet_id);
            $this->ChecksheetWorkflowModel->sendReportToMailFlowUser($array_arg);
        }
                
        $status = "success";
        $message = "Record inserted Successfully.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function uploadTempImageDelete_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $image = trim($this->input->post("audit_temp_image"));
        
        if(!$user_id || !$image) {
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

        $file_url = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/".$image;
        if(!file_exists($file_url)){
            $status = "not found";
            $message = "Image not found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 404);
        }
        
        unlink($file_url);

        $status = "success";
        $message = "Image removed";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function checksheetAuditDraftSave_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $checksheet_id = trim($this->input->post("checksheet_id"));
        $schedule_id = trim($this->input->post("schedule_id"));
        $question_answer_json = trim($this->input->post("question_answer_json"));
        $schedule_date = trim($this->input->post("schedule_date"));
        $module_id = trim($this->input->post("module_id"));
        $total_score = trim($this->input->post("total_score"));
        $audit_duration = trim($this->input->post("audit_duration"));
        $audit_unique_id = trim($this->input->post("audit_unique_id"));

        $site_id = trim($this->input->post("site_id"));
        $plant_id = trim($this->input->post("plant_id"));
        $area_id = trim($this->input->post("area_id"));

        if(!$user_id || !$checksheet_id || !$question_answer_json || !$module_id){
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

        if(!$this->is_json($question_answer_json)){
            $status = "error";
            $message = "Wrong Json format.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $is_editmode = 1;
        if(!$audit_unique_id){
            $is_editmode = 0;
            $rand_number = random_int(10,100);
            $audit_unique_id = strtotime(CURRENT_DATETIME).$rand_number;
        }else{
            $array_draft_up = array("is_draft_save"=>0);
            $this->Sitefunction->updateData("checksheet_audits","audit_unique_id",$audit_unique_id,$array_draft_up);
        }
        
        $question_answer_array = json_decode($question_answer_json);

        $auditor_signature = '';
        if($_FILES['auditor_signature'] && $_FILES['auditor_signature']['tmp_name']){
            $pathext = $_FILES['auditor_signature']['name'];
            $ext = pathinfo($pathext, PATHINFO_EXTENSION);
            $signature_image_name = $audit_unique_id.".".$ext;
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/";
            $auditor_signature = $this->ImageUpload->file_upload($upload_path,'auditor_signature');
        }
        $auditor_signature_base64 = $this->input->post("auditor_signature_base64");//Passing from Web
        if($auditor_signature_base64){
            $signature_image_name = $audit_unique_id.".png";
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/";
            $auditor_signature = $this->ImageUpload->uploadbase64Image($auditor_signature_base64,$upload_path,$signature_image_name);
        }

        if(!$schedule_id){
            $scheduled_id = $this->ChecksheetAuditModel->checkAnyScheduleForAudit($user_id,$checksheet_id);
        }

        $audit_duration = gmdate("H:i:s", $audit_duration);
        $notok_question = "";
        $send_report_ids = "";
        
        foreach ($question_answer_array as $key => $value) {

            if ( $value->is_editable_answer) {
                continue; // Skip Question answer to insert
            }

            if($value->answer || $value->answer_type == "no_answer_type"){
                $ans_option_note = $value->ans_option_note;
                if(isset($value->ans_deviation) && $value->ans_deviation == 'NotOk'){
                    $ans_option_note = $value->ans_deviation;
                }
                if($ans_option_note == 'NotOk'){
                    $notok_question = "yes";
                }
                //If number in not range then consider as NotOk
                if($value->answer_type == 'Number'){
                    $number_range_check = $this->ChecksheetAuditModel->checkNumberNotOkRange($value->question_id,$value->answer);
                    if($number_range_check == 'yes'){
                        $notok_question = "yes";
                        $ans_option_note = "NotOk";
                    }
                }
                $insert_array = array(
                    "audit_unique_id"=>$audit_unique_id,
                    "user_id"=>$user_id,
                    "module_id"=>$module_id,
                    "checksheet_id"=>$checksheet_id,
                    "section_id"=>$value->section_id,
                    "section_name"=>$value->section_name,
                    "question_id"=>$value->question_id,
                    "question_name"=>$value->question_name,
                    "answer_type"=>$value->answer_type,
                    "answer"=>$value->answer ? $value->answer : "",
                    "schedule_id"=>$schedule_id ? $schedule_id : 0,
                    "answer_remark"=>isset($value->answer_remark) ? $value->answer_remark : '',
                    "is_value_comment"=>isset($value->is_value_comment) ? $value->is_value_comment : '',
                    "answer_description"=>isset($value->answer_description) ? $value->answer_description : "",
                    "approve_status"=>0,
                    "ans_option_note"=>$ans_option_note,
                    "total_score"=>$total_score ? $total_score : 0,
                    "audit_image"=>"",
                    "is_scoring_value_comment"=>isset($value->is_scoring_value_comment) ? $value->is_scoring_value_comment : "",
                    "is_improvement_point"=>isset($value->is_improvement_point) ? $value->is_improvement_point : 0,
                    "is_repeated_nc"=>isset($value->is_repeated_nc) ? $value->is_repeated_nc : 0,
                    "audit_duration"=>$audit_duration,
                    "auditor_signature"=>$auditor_signature,
                    "schedule_id"=>$scheduled_id ? $scheduled_id : 0,
                    "site_id"=>$site_id ? $site_id : 0,
                    "plant_id"=>$plant_id ? $plant_id : 0,
                    "area_id"=>$area_id ? $area_id : 0,
                    "is_draft_save"=>$is_editmode ? 0 : 1,
                    "created_at"=>CURRENT_DATETIME,
                    "updated_at"=>CURRENT_DATETIME,
                );
                $insert_array['workflow_type'] = isset($value->workflow_type) ? $value->workflow_type : 0;
                $insert_array['cw_unique_id'] = isset($value->cw_unique_id) ? $value->cw_unique_id : "";
                $insert_array['task_target_date'] = isset($value->task_target_date) && $value->task_target_date ? $value->task_target_date : "0000-00-00";
                if($value->workflow_type){
                    $insert_array['task_status'] = 1;
                }
                if($schedule_date && $scheduled_id){
                    $created_time = date("H:i:s",strtotime(CURRENT_DATETIME));
                    $created_at = $schedule_date." ".$created_time;
                    $insert_array['created_at'] = $created_at;
                }
                if(isset($value->audit_temp_image)){
                    $insert_array['answer_image'] = $value->audit_temp_image;
                }
                if($value->answer_type == "Resource"){
                    $array_arg = array("location_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                    $resource_data = $this->ChecksheetAuditModel->getResourceIdFromName($array_arg);
                    if($resource_data){
                        $insert_array['location_id'] = $resource_data->location_id;
                    }
                }
                if($value->answer_type == "Dropdown" || $value->answer_type == "Radio" || $value->answer_type == "Checkbox") {
                    $array_op = array("question_id"=>$value->question_id,"answer"=>$value->answer);
                    $option_data = $this->ChecksheetAuditModel->getAnsOptionId($array_op);
                    if($option_data && $option_data->optionids){
                        $insert_array['ans_option_id'] = $option_data->optionids;
                        $send_report_ids = $option_data->report_usersids ? $option_data->report_usersids : $send_report_ids;
                    }
                }
                $inserted_id = $this->Sitefunction->insertData("checksheet_audits",$insert_array);
                if($inserted_id && $value->option_question_answer){
                    $insert_arg = array("option_question_answer"=>$value->option_question_answer,"audit_id"=>$inserted_id,"user_id"=>$user_id);
                    $this->insertOptionQuestionAudit($insert_arg);
                }
                if(isset($value->task_responsibility_id) && $value->task_responsibility_id){
                    $deviation_array = array("task_responsibility_id"=>$value->task_responsibility_id,"task_target_date"=>$value->task_target_date,"task_counter_measure"=>$value->task_counter_measure,"audit_id"=>$inserted_id);
                    $task_inserted = $this->AssignNotokAudit($deviation_array);
                    if($task_inserted){
                        //Send Notification for responsible user
                        $email_arg = array("user_id"=>$user_id,"task_responsibility_id"=>$value->task_responsibility_id,"audit_id"=>$inserted_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"target_date"=>$value->task_target_date);
                        $this->EmailModel->sendEmailTaskResponsibility($email_arg);

                        $noti_arg = array("user_id"=>$user_id,"checksheet_id"=>$checksheet_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"responsibility_id"=>$value->task_responsibility_id,"audit_id"=>$audit_id,"audit_unique_id"=>$audit_unique_id,"send_notification"=>array("action_assigned"));
                        $this->NotificationModel->checksheetAuditNotification($noti_arg);
                        
                    }
                }
                //checksheet workflow
                if(!$value->task_responsibility_id && $ans_option_note == "NotOk"){
                    $deviation_array = array("task_counter_measure"=>$value->task_counter_measure,"audit_id"=>$inserted_id,"question_id"=>$value->question_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"audit_unique_id"=>$audit_unique_id);
                    $workflowinserted = $this->ChecksheetWorkflowModel->AssignChecksheetQuestionWorkflow($deviation_array);
                }
            }
        }

        if(!$inserted_id){
            $status = "error";
            $message = "Insert Error.";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $audit_unique_id = (string)$audit_unique_id;
        $data = array("audit_unique_id"=>$audit_unique_id,"notok_question"=>$notok_question);
        
        //Notification
        $noti_arg = array("audit_unique_id"=>$audit_unique_id,"user_id"=>$user_id,"checksheet_id"=>$checksheet_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"send_notification"=>array("approver","monitor"));
        $this->NotificationModel->checksheetAuditNotification($noti_arg);
        
        $data['device_id'] = "0";

        if($send_report_ids){
            $array_arg = array("report_usersids"=>$send_report_ids,"checksheet_id"=>$checksheet_id,"audit_unique_id"=>$audit_unique_id,"user_id"=>$user_id,"audited_by"=>$decodedToken->firstname." ".$decodedToken->lastname,"checksheet_id"=>$checksheet_id);
            $this->ChecksheetWorkflowModel->sendReportToMailFlowUser($array_arg);
        }
        
        if($is_editmode){
            $message = "Audited Successfully.";
        }else{
            $message = "Audit saved in draft Successfully.";
        }

        $status = "success";
        $message = $message;
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>