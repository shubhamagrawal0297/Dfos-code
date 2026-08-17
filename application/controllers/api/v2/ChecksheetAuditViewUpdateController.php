<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ChecksheetAuditViewUpdateController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('QuestionModel');
        $this->load->model('ChecksheetWorkflowModel');
        $this->load->model('CheckOptionQuesModel');
        $techfiles = array();
    }
    
    public function AuditUpdateView_get($audit_unique_id)
    {
        $user_id = $this->input->get("user_id");

        if(!$audit_unique_id || !$user_id){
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

        $audit_unique_data = $this->Sitefunction->getIdWiseData("checksheet_audits","audit_unique_id",$audit_unique_id);
        $checksheet_id = $audit_unique_data->checksheet_id;
        $section_list = $this->QuestionModel->getSectionListApi($checksheet_id,$section_id);

        if(count($section_list) == 0 || !$audit_unique_data){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  

        $data = array();

        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        $is_signature = $checksheet_data ? $checksheet_data->is_signature : 0;

        foreach ($section_list as $key => $value) {

            $value->is_signature = $is_signature;

            $question_list = $this->QuestionModel->getQuestionListApi($value->section_id,$checksheet_id);

            if($question_list && count($question_list) > 0){

                $question_array = array();

                foreach ($question_list as $keyQ => $value_que) {
                    
                    $option_data = $this->QuestionModel->getQuestionAnswerOptionApi($value_que->question_id,$value_que->answer_type);
                    
                    $audit_data = $this->ChecksheetAuditModel->getQuestionDataAudited($audit_unique_id,$value_que->question_id);

                    $value_que->section_name = $value->section_name;
                    $value_que->answer = isset($audit_data->answer) ? $audit_data->answer : "";
                    $value_que->audit_id = isset($audit_data->audit_id) ? $audit_data->audit_id : "";
                    $value_que->schedule_id = isset($audit_data->schedule_id) ? $audit_data->schedule_id : "0";
                    $value_que->answer_remark = isset($audit_data->answer_remark) ? $audit_data->answer_remark : "";
                    $value_que->answer_description = isset($audit_data->answer_description) ? $audit_data->answer_description : "";
                    $value_que->ans_deviation = isset($audit_data->ans_option_note) ? $audit_data->ans_option_note : "";
                    $value_que->is_value_comment= isset($audit_data->is_value_comment) ? $audit_data->is_value_comment : "";
                    $value_que->is_scoring_value_comment = isset($audit_data->is_scoring_value_comment) ? $audit_data->is_scoring_value_comment : "";
                    $value_que->is_improvement_point = isset($audit_data->is_improvement_point) ? $audit_data->is_improvement_point : "0";
                    $value_que->is_repeated_nc = isset($audit_data->is_repeated_nc) ? $audit_data->is_repeated_nc : "0";
                    $value_que->task_target_date = isset($audit_data->task_target_date) && $audit_data->task_target_date !='0000-00-00' ? $audit_data->task_target_date : "";
                    $value_que->task_responsibility_id = isset($audit_data->task_responsibility_id) ? $audit_data->task_responsibility_id : "0";
                    $value_que->task_counter_measure  = isset($audit_data->task_counter_measure) ? $audit_data->task_counter_measure : "0";

                    $value_que->scoring_step_range = $value_que->scoring_step_range ? $value_que->scoring_step_range : "1";

                    $value_que->task_responsibility_name;
                    if($audit_data && $audit_data->task_responsibility_id){
                        $response_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$audit_data->task_responsibility_id);
                        $value_que->task_responsibility_name = $response_data !='' ? $response_data->firstname." ".$response_data->lastname : "";
                    }
                    
                    $value_que->question_image = "";
                    $value_que->answer_image = "";
                    $value_que->auditor_signature = "";
                    $value_que->answer_image_name = "";

                    if($value_que->question_image){
                        $image_url = QUESTION_IMAGE_PATH.$value_que->question_image;
                        $value_que->question_image = file_exists($image_url) ?  site_url().$image_url : "";
                    }
                    if($audit_data->answer_image){
                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/".$audit_data->answer_image;
                        $value_que->answer_image = file_exists($image_url) ?  site_url().$image_url : "";
                        $value_que->answer_image_name = $audit_data->answer_image;
                    }
                    if($audit_data->auditor_signature){
                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/".$audit_data->auditor_signature;
                        $value_que->auditor_signature = file_exists($image_url) ?  site_url().$image_url : "";
                    }


                    /* workflow*/
                    /*$array_arg = array("question_id"=>$value_que->question_id);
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
                    }*/

                    $array_arg = array("question_id"=>$value_que->question_id);
                    $question_workflow = $this->ChecksheetWorkflowModel->checkAnyQuestionWorkflow($array_arg);
                    
                    $value_que->workflow_type = "0";
                    $value_que->task_responsibility_name_workflow = "";
                    $value_que->task_target_date_workflow = "";
                    $value_que->workflow_users = array();
                    $value_que->cw_unique_id = "";
                    $value_que->checksheet_workflow = "no";

                    if($checksheet_data->is_checksheet_flow == 1 && $checksheet_data->checksheet_workflow_users){
                        
                        $value_que->workflow_type = "1";//checksheet_workflow
                        $wk_users = $this->User->getUsernamesFromIds($checksheet_data->checksheet_workflow_users);
                        $value_que->task_responsibility_name_workflow = $wk_users;

                    }else if($question_workflow){
                        
                        if($question_workflow->cw_is_volunteer == 1){
                            
                            $value_que->workflow_type = "3";//question_volunteer_workflow
                            $value_que->workflow_users = $this->User->getUserdataFromIds($question_workflow->users);

                            $value_que->task_target_date_workflow = $question_workflow->cw_targetdate;
                            
                            $value_que->cw_unique_id = $question_workflow->cw_unique_id;

                        }else{
                            
                            $value_que->workflow_type = "2";//question_workflow
                            $wk_users = $this->User->getUsernamesFromIds($question_workflow->users);
                            $value_que->task_target_date_workflow = $question_workflow->cw_targetdate;
                            $value_que->task_responsibility_name_workflow = $wk_users;

                            $value_que->cw_unique_id = $question_workflow->cw_unique_id;

                        }
                    }

                    /* workflow end*/

                    $array_option = array();
                    foreach ($option_data as $key_op => $value_op) {
                        $value_op->is_already_selected = 0;
                        if($audit_data->answer == $value_op->ans_option_name){
                            $value_op->is_already_selected = 1;
                        }
                        $array_option[] = $value_op;
                    }
                    
                    $value_que->answer_option = $array_option ? $array_option : array();

                    $question_array[] = $value_que;
                }

                $value->question_list = $question_array;
                $data[] = $value;

            }
        }

        $status = "success";
        $message = "Audit Data listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function AuditUpdateViewV2_get($audit_unique_id)
    {
        $user_id = $this->input->get("user_id");

        if(!$audit_unique_id || !$user_id){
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

        $audit_unique_data = $this->Sitefunction->getIdWiseData("checksheet_audits","audit_unique_id",$audit_unique_id);
        $checksheet_id = $audit_unique_data->checksheet_id;
        $section_list = $this->QuestionModel->getSectionListApi($checksheet_id,$section_id);

        if(count($section_list) == 0 || !$audit_unique_data){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  

        $data = array();

        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        $is_signature = $checksheet_data ? $checksheet_data->is_signature : 0;

        $array_infra = array("site_id"=>$audit_unique_data->site_id,"plant_id"=>$audit_unique_data->plant_id,"area_id"=>$audit_unique_data->area_id);
        $infra_data = $this->ChecksheetAuditModel->getInfraDataName($array_infra);

        $checksheet_object = (object) array("module_id"=>$checksheet_data->module_id,"checksheet_name"=>$checksheet_data->checksheet_name,"checksheet_id"=>$checksheet_data->checksheet_id,"is_allow_new_audit"=>$checksheet_data->is_allow_new_audit,"is_checksheet_site"=>$checksheet_data->is_checksheet_site,"is_checksheet_plant"=>$checksheet_data->is_checksheet_plant,"is_checksheet_area"=>$checksheet_data->is_checksheet_area,"checksheet_type"=>$checksheet_data->checksheet_type ? $checksheet_data->checksheet_type : "1");

        foreach ($section_list as $key => $value) {

            $value->is_signature = $is_signature;

            $question_list = $this->QuestionModel->getQuestionListApi($value->section_id,$checksheet_id);

            if($question_list && count($question_list) > 0){

                $question_array = array();

                foreach ($question_list as $keyQ => $value_que) {
                    
                    $audit_data = $this->ChecksheetAuditModel->getQuestionDataAudited($audit_unique_id,$value_que->question_id);

                    /* Ans Option start */
                    $option_data = $this->QuestionModel->getQuestionAnswerOptionApi($value_que->question_id,$value_que->answer_type);
                    if($value_que->answer_type == "Resource"){
                        $array_arg = array("question_resources"=>$value_que->question_resources);
                        $resouces_data = $this->QuestionModel->getQuestionResourceList($array_arg);
                        $option_data = $resouces_data;
                    }
                    if($value_que->answer_type == "Material"){
                        $array_arg = array("question_material"=>$value_que->question_material);
                        $material_data = $this->QuestionModel->getQuestionMaterialList($array_arg);
                        $option_data = $material_data;
                    }
                    if($value_que->answer_type == "User"){
                        $array_arg = array("question_user"=>$value_que->question_user);
                        $user_data = $this->QuestionModel->getQuestionUserList($array_arg);
                        $option_data = $user_data;
                    }
                    $is_option_workflow = 0;
                    $array_option = array();
                    foreach ($option_data as $key_op => $value_aop) {
                        $value_aop->is_already_selected = 0;
                        if($audit_data->answer == $value_aop->ans_option_name){
                            $value_aop->is_already_selected = 1;
                        }
                        $value_aop->task_responsibility_name_workflow = "";
                        if($value_aop->workflow_usersids){
                            $is_option_workflow = 1;
                            $wk_users = $this->User->getUsernamesFromIds($value_aop->workflow_usersids);
                            $value_aop->task_responsibility_name_workflow = $wk_users;
                        }
                        $op_questions_ar = array();
                        if($value_que->answer_type == "Dropdown"){
                            $op_questions = $this->CheckOptionQuesModel->getOptionQuestionsApi($value_aop->question_id,$value_aop->ans_option_id);
                            foreach ($op_questions as $keyoqo => $value_oqo) {
                                $option_question_options = $this->CheckOptionQuesModel->getOptionQuestionOptionsApi($value_oqo->opt_question_id);
                                $value_oqo->option_question_options = $option_question_options;
                                $op_questions_ar[] = $value_oqo;
                            }
                        }
                        $value_aop->option_questions = $op_questions_ar;    
                        $array_option[] = $value_aop;
                    }
                    $value_que->answer_option = $array_option ? $array_option : array();
                    /* end Ans option*/

                    $value_que->section_name = $value->section_name;
                    $value_que->answer = isset($audit_data->answer) ? $audit_data->answer : "";
                    $value_que->audit_id = isset($audit_data->audit_id) ? $audit_data->audit_id : "";
                    $value_que->schedule_id = isset($audit_data->schedule_id) ? $audit_data->schedule_id : "0";
                    $value_que->answer_remark = isset($audit_data->answer_remark) ? $audit_data->answer_remark : "";
                    $value_que->answer_description = isset($audit_data->answer_description) ? $audit_data->answer_description : "";
                    $value_que->ans_deviation = isset($audit_data->ans_option_note) ? $audit_data->ans_option_note : "";
                    $value_que->is_value_comment= isset($audit_data->is_value_comment) ? $audit_data->is_value_comment : "";
                    $value_que->is_scoring_value_comment = isset($audit_data->is_scoring_value_comment) ? $audit_data->is_scoring_value_comment : "";
                    $value_que->is_improvement_point = isset($audit_data->is_improvement_point) ? $audit_data->is_improvement_point : "0";
                    $value_que->is_repeated_nc = isset($audit_data->is_repeated_nc) ? $audit_data->is_repeated_nc : "0";
                    $value_que->task_target_date = isset($audit_data->task_target_date) && $audit_data->task_target_date !='0000-00-00' ? $audit_data->task_target_date : "";
                    $value_que->task_responsibility_id = isset($audit_data->task_responsibility_id) ? $audit_data->task_responsibility_id : "0";
                    $value_que->task_counter_measure  = isset($audit_data->task_counter_measure) ? $audit_data->task_counter_measure : "0";

                    $value_que->scoring_step_range = $value_que->scoring_step_range ? $value_que->scoring_step_range : "1";

                    $value_que->task_responsibility_name;
                    if($audit_data && $audit_data->task_responsibility_id){
                        $response_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$audit_data->task_responsibility_id);
                        $value_que->task_responsibility_name = $response_data !='' ? $response_data->firstname." ".$response_data->lastname : "";
                    }

                    $value_que->is_editable_answer = 0;
                    if($value_que->answer){
                        $value_que->is_editable_answer = 1;
                    }
                    
                    $value_que->question_image = "";
                    $value_que->answer_image = "";
                    $value_que->auditor_signature = "";
                    $value_que->answer_image_name = "";

                    if($value_que->question_image){
                        $image_url = QUESTION_IMAGE_PATH.$value_que->question_image;
                        $value_que->question_image = file_exists($image_url) ?  site_url().$image_url : "";
                    }
                    if($audit_data->answer_image){
                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/".$audit_data->answer_image;
                        $value_que->answer_image = file_exists($image_url) ?  site_url().$image_url : "";
                        $value_que->answer_image_name = $audit_data->answer_image;
                    }
                    if($audit_data->auditor_signature){
                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/".$audit_data->auditor_signature;
                        $value_que->auditor_signature = file_exists($image_url) ?  site_url().$image_url : "";
                    }

                    $array_arg = array("question_id"=>$value_que->question_id);
                    $question_workflow = $this->ChecksheetWorkflowModel->checkAnyQuestionWorkflow($array_arg);
                    
                    $value_que->workflow_type = "0";
                    $value_que->task_responsibility_name_workflow = "";
                    $value_que->task_target_date_workflow = "";
                    $value_que->workflow_users = array();
                    $value_que->cw_unique_id = "";
                    $value_que->checksheet_workflow = "no";

                    if($checksheet_data->is_checksheet_flow == 1 && $checksheet_data->checksheet_workflow_users){
                        $value_que->workflow_type = "1";//checksheet_workflow
                        $wk_users = $this->User->getUsernamesFromIds($checksheet_data->checksheet_workflow_users);
                        $value_que->task_responsibility_name_workflow = $wk_users;
                    }else if($question_workflow){
                        if($question_workflow->cw_is_volunteer == 1){
                            $value_que->workflow_type = "3";//question_volunteer_workflow
                            $value_que->workflow_users = $this->User->getUserdataFromIds($question_workflow->users);
                            $value_que->task_target_date_workflow = $question_workflow->cw_targetdate;
                            $value_que->cw_unique_id = $question_workflow->cw_unique_id;
                        }else{
                            $value_que->workflow_type = "2";//question_workflow
                            $wk_users = $this->User->getUsernamesFromIds($question_workflow->users);
                            $value_que->task_target_date_workflow = $question_workflow->cw_targetdate;
                            $value_que->task_responsibility_name_workflow = $wk_users;
                            $value_que->cw_unique_id = $question_workflow->cw_unique_id;
                        }
                    }else if($is_option_workflow){
                        $value_que->workflow_type = "4";
                    }
                    /* workflow end*/

                    $question_array[] = $value_que;

                }

                $value->question_list = $question_array;
                $data[] = $value;

            }
        }
        
        $data_return = array("checksheet_data"=>$checksheet_object,"infra_data"=>$infra_data,"section_data"=>$data);
        
        $status = "success";
        $message = "Audit Data listed.";
        $techfiles = $data_return;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /*public function AuditUpdateStore_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $question_answer_json = trim($this->input->post("question_answer_json"));
        $audit_unique_id = trim($this->input->post("audit_unique_id"));
        $total_score = trim($this->input->post("total_score"));

        $auditor_signature_base64 = $this->input->post("auditor_signature_base64");//Passing from Web

        if(!$audit_unique_id || !$user_id || !$question_answer_json){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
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
            $message = "Not valid json.";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $auditor_signature = '';
        if($_FILES['auditor_signature'] && $_FILES['auditor_signature']['tmp_name']){
            $pathext = $_FILES['auditor_signature']['name'];
            $ext = pathinfo($pathext, PATHINFO_EXTENSION);
            $signature_image_name = $audit_unique_id.".".$ext;
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/";
            $auditor_signature = $this->ImageUpload->file_upload($upload_path,'auditor_signature');
        }
        if($auditor_signature_base64){
            $signature_image_name = $audit_unique_id.".png";
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/";
            $auditor_signature = $this->ImageUpload->uploadbase64Image($auditor_signature_base64,$upload_path,$signature_image_name);
        }

        $question_answer_array = json_decode($question_answer_json);

        foreach ($question_answer_array as $key => $value) {
            if($value->answer && $value->audit_id){
                $ans_option_note = isset($value->ans_option_note) ? $value->ans_option_note : "";

            }
        }
    }*/
    
}

?>