<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ChecksheetAuditDraftController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('ChecksheetAuditDraftModel');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $this->load->model('NotificationModel');
        $this->load->model('QuestionModel');
        $this->load->model('ImageUpload');
        $this->load->model('ScheduleModel');
        $techfiles = array();
	}

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
    
    public function checksheetAuditDraftList_get()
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
                    $audit_list = $this->ChecksheetAuditDraftModel->getChecksheetAuditDraft($decodedToken);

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

    public function checksheetAuditDraftView_get($audit_unique_id)
    {
        $user_id = trim($this->input->get("user_id"));
        $section_id = trim($this->input->get("section_id"));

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
                    $audit_unique_data = $this->Sitefunction->getIdWiseData("checksheet_audit_drafts","audit_unique_id",$audit_unique_id);

                    $checksheet_id = $audit_unique_data->checksheet_id;

                    $section_data = $this->QuestionModel->getSectionListApi($checksheet_id,$section_id);

                    $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
                    $is_signature = $checksheet_data ? $checksheet_data->is_signature : 0;

                    if(isset($section_data) && $section_data !='false' && !empty($section_data))
                    {
                        $data = array();
                        
                        foreach ($section_data as $key => $value) {

                            $value->is_signature = $is_signature;
                            
                            $question_data = $this->QuestionModel->getQuestionListApi($value->section_id,$checksheet_id);
                            $value->question_list = $question_data !='' ? $question_data : array();

                            if(!empty($value->question_list)) {

                                $question_array = array();

                                foreach ($value->question_list as $key => $value_que) {
                                    
                                    $draft_question = $this->ChecksheetAuditDraftModel->checkQuestionInDraft($audit_unique_id,$value_que->question_id);

                                    $option_data = $this->QuestionModel->getQuestionAnswerOptionApi($value_que->question_id);

                                    $value_que->section_name = $value->section_name;
                                    $value_que->answer = isset($draft_question->answer) ? $draft_question->answer : "";
                                    $value_que->schedule_id = isset($draft_question->schedule_id) ? $draft_question->schedule_id : "0";
                                    $value_que->answer_remark = isset($draft_question->answer_remark) ? $draft_question->answer_remark : "";;
                                    $value_que->is_value_comment = isset($draft_question->is_value_comment) ? $draft_question->is_value_comment : "";
                                    $value_que->answer_description = isset($draft_question->answer_description) ? $draft_question->answer_description : "";

                                    $value_que->ans_deviation = isset($draft_question->ans_option_note) ? $draft_question->ans_option_note : "";

                                    $value_que->is_scoring_value_comment = isset($draft_question->is_scoring_value_comment) ? $draft_question->is_scoring_value_comment : "";
                                    
                                    $value_que->is_improvement_point = isset($draft_question->is_improvement_point) ? $draft_question->is_improvement_point : "0";

                                    $value_que->is_repeated_nc = isset($draft_question->is_repeated_nc) ? $draft_question->is_repeated_nc : "0";

                                    $value_que->task_target_date = isset($draft_question->task_target_date) && $draft_question->task_target_date !='0000-00-00' ? $draft_question->task_target_date : "";

                                    $value_que->task_responsibility_id = isset($draft_question->task_responsibility_id) ? $draft_question->task_responsibility_id : "0";

                                    $value_que->task_counter_measure = isset($draft_question->task_counter_measure) ? $draft_question->task_counter_measure : "0";

                                    $value_que->task_responsibility_name = "";
                                    if(isset($draft_question->task_responsibility_id) && $draft_question->task_responsibility_id !='' && $draft_question->task_responsibility_id !="0"){
                                        $response_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$draft_question->task_responsibility_id);
                                        $value_que->task_responsibility_name = $response_data !='' ? $response_data->firstname." ".$response_data->lastname : ""; 
                                    }
                                    
                                    $value_que->question_image = $value_que->question_image !='' ? site_url().QUESTION_IMAGE_PATH.$value_que->question_image : "";
                                    
                                    $value_que->answer_option = $option_data !='' ? $option_data : array();
                                    
                                    if(isset($draft_question->answer_image) && $draft_question->answer_image !='')
                                    {
                                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/".$draft_question->answer_image;

                                        if(file_exists($image_url))
                                        {
                                            $answer_image_url = site_url().$image_url;
                                            $value_que->answer_image = $answer_image_url;
                                        }
                                        else
                                        {
                                            $value_que->answer_image = "";
                                        }
                                        
                                        $value_que->answer_image_name = $draft_question->answer_image;
                                    }
                                    else
                                    {
                                        $value_que->answer_image = "";
                                        $value_que->answer_image_name = "";
                                    }

                                    /* workflow*/
                                    $array_arg = array("question_id"=>$value_que->question_id);
                                    $this->load->model('ChecksheetWorkflowModel');
                                    $checkworkflow = $this->ChecksheetWorkflowModel->checkAlreadyAssigned($array_arg);
                                    $value_que->checksheet_workflow = "no";
                                    $value_que->task_responsibility_name_workflow = "";
                                    $value_que->task_target_date_workflow = "";
                                    if($checkworkflow){
                                        $value_que->checksheet_workflow = "yes";
                                        $response_name = $this->ChecksheetWorkflowModel->getAssingedResponsiblityName($array_arg);
                                        if($response_name){
                                            $value_que->task_responsibility_name_workflow = $response_name->task_responsibility_name_workflow;
                                            $value_que->task_target_date_workflow = $response_name->task_target_date_workflow;
                                        }
                                    }
                                    /* end*/

                                    $question_array[] = $value_que;
                                }

                                $value->question_list = $question_array;

                                $data[] = $value;
                            }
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

    public function checksheetAuditDraft_post()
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

        $draft_save = trim($this->input->post("draft_save"));
        $audit_unique_id = trim($this->input->post("audit_unique_id"));
        $is_section_wise_audit = trim($this->input->post("is_section_wise_audit"));
        $section_id = trim($this->input->post("section_id"));

        $module_id = trim($this->input->post("module_id"));

        $total_score = trim($this->input->post("total_score"));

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

                        if($is_section_wise_audit ==1 && $audit_unique_id !='' && $audit_unique_id !=null && $section_id && $section_id !=''){
                            $this->ChecksheetAuditDraftModel->deleteDraftOldData($audit_unique_id,$section_id);
                        }
                        
                        if($audit_unique_id !=null && $audit_unique_id !=''){

                            //Delete Old Data of this audit_unique_id
                            
                            if($is_section_wise_audit !=1){
                                
                                $this->Sitefunction->deleteData("checksheet_audit_drafts","audit_unique_id",$audit_unique_id);
                            }

                            $audit_unique_id = $audit_unique_id;

                        }else{
                            $rand_number = random_int(10,100);
                            $audit_unique_id = strtotime(CURRENT_DATETIME).$rand_number;
                        }
                        
                        if($schedule_id !='' && $schedule_id !=0 && $schedule_id !=null){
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
                                    "module_id"=>$module_id !='' ? $module_id : 1,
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
                                    "answer_description"=>isset($value->answer_description) ? $value->answer_description : "",
                                    "approve_status"=>0,
                                    "ans_option_note"=>$ans_option_note,
                                    "total_score"=>$total_score ? $total_score : 0,
                                    "audit_image"=>$audit_image,
                                    "is_scoring_value_comment"=>isset($value->is_scoring_value_comment) ? $value->is_scoring_value_comment : "",
                                    "is_improvement_point"=>isset($value->is_improvement_point) ? $value->is_improvement_point : 0,
                                    "is_repeated_nc"=>isset($value->is_repeated_nc) ? $value->is_repeated_nc : 0,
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
                                
                                $inserted_id = $this->Sitefunction->insertData("checksheet_audit_drafts",$insert_array);

                                if($ans_option_note == 'NotOk'){
                                    if(isset($value->task_responsibility_id) && $value->task_responsibility_id !=''){
                                        $deviation_array = array("task_responsibility_id"=>$value->task_responsibility_id,"task_target_date"=>$value->task_target_date,"task_counter_measure"=>$value->task_counter_measure,"audit_id"=>$inserted_id);
                                        $this->AssignNotokAudit($deviation_array);
                                    }
                                }

                            }
                        }
                        
                        if(isset($inserted_id) && $inserted_id !='')
                        {
                            $audit_unique_id = (string)$audit_unique_id;
                            $data = array("audit_unique_id"=>$audit_unique_id,"notok_question"=>$notok_question);

                            $data['device_id'] = "0";
                            $data['section_final_submit'] = "0";

                            if(isset($is_section_wise_audit) && $is_section_wise_audit == 1){

                                /* compare audited section and actual section */
                                $audit_count = $this->ChecksheetAuditDraftModel->checkDraftAuditSectionCount($audit_unique_id,$checksheet_id);

                                /* if audited section and actual section is equal then yes */
                                if($audit_count == "yes"){

                                    $array_audit = array("audit_unique_id"=>$audit_unique_id,"schedule_id"=>$schedule_id,"schedule_date"=>$schedule_date,"user_data"=>$decodedToken,"user_id"=>$user_id,"checksheet_id"=>$checksheet_id);

                                    $audit_response = $this->ChecksheetAuditDraftModel->insertDraftTableDataInAuditTable($array_audit);

                                    //final audit submitted
                                    if($audit_response !=''){

                                        $data['notok_question'] = $audit_response['notok_question'];

                                        /* Return device_id */
                                        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
                                        $data['device_id'] = $checksheet_data->device_id;
                                        /* end */
                                        $data['section_final_submit'] = "1";
                                    }
                                    
                                }
                            }

                            if(isset($data['section_final_submit']) && $data['section_final_submit'] == 1){
                                $message = "Audit submitted successfully.";
                            }else{
                                $message = "Audit saved in draft successfully.";
                            }
                        
                            $status = "success";
                            $message = $message;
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
            
            $inserted_id = $this->Sitefunction->updateData("checksheet_audit_drafts","audit_id",$deviation_array['audit_id'],$insert_task);
        }
    }
}

?>