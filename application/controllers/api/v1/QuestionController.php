<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class QuestionController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('QuestionModel');
        $this->load->model('CheckOptionQuesModel');
        $this->load->model('ChecksheetModel');
        $this->load->model('ChecksheetWorkflowModel');
        $techfiles = array();
    }

    public function questionList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $checksheet_id = trim($this->input->get("checksheet_id"));
        $section_id = trim($this->input->get("section_id"));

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
                    $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
                    $is_signature = $checksheet_data ? $checksheet_data->is_signature : 0;
					
					# Add By Ankit
					if($checksheet_data->checksheet_type==1)
					{
						$checkSheet_type = 'Regular';
					}else if($checksheet_data->checksheet_type==2){
						$checkSheet_type = 'Store';
					}
					# End Add By Ankit
                    
					$section_data = $this->QuestionModel->getSectionListApi($checksheet_id,$section_id);

                    if(isset($section_data) && $section_data !='false' && !empty($section_data))
                    {
                        $data = array();
                        
                        foreach ($section_data as $key => $value) {

                            $value->is_signature = $is_signature;
                            
							# Add By Ankit
							$value->checksheet_type = $checkSheet_type;
							# End Add By Ankit
							
                            $question_data = $this->QuestionModel->getQuestionListApi($value->section_id,$checksheet_id);
                            $value->question_list = $question_data !='' ? $question_data : array();

                            if(!empty($value->question_list)) {

                                $question_array = array();

                                foreach ($value->question_list as $key => $value_que) {
                                    
                                    $is_option_workflow = 0;

                                    $option_data = $this->QuestionModel->getQuestionAnswerOptionApi($value_que->question_id,$value_que->answer_type);
                                    $option_ar = array();

                                    foreach ($option_data as $keyap => $value_aop) {

                                        $value_aop->task_responsibility_name_workflow = "";
                                        if($value_aop->workflow_usersids){
                                            $is_option_workflow = 1;
                                            $wk_users = $this->User->getUsernamesFromIds($value_aop->workflow_usersids);
                                            $value_aop->task_responsibility_name_workflow = $wk_users;
                                        }

                                        $op_questions_ar = array();
                                        $op_questions = $this->CheckOptionQuesModel->getOptionQuestionsApi($value_aop->question_id,$value_aop->ans_option_id);
                                        foreach ($op_questions as $keyoqo => $value_oqo) {
                                            $option_question_options = $this->CheckOptionQuesModel->getOptionQuestionOptionsApi($value_oqo->opt_question_id);
                                            $value_oqo->option_question_options = $option_question_options;
                                            $op_questions_ar[] = $value_oqo;
                                        }
                                        $value_aop->option_questions = $op_questions_ar;
                                        $option_ar[] = $value_aop;
                                    }
                                    $value_que->answer_option = $option_ar !='' ? $option_ar : array();

                                    if($value_que->answer_type == "Resource"){
                                        $array_arg = array("question_resources"=>$value_que->question_resources);
                                        $resouces_data = $this->QuestionModel->getQuestionResourceList($array_arg);
                                        $value_que->answer_option = $resouces_data;
                                    }

                                    if($value_que->answer_type == "Material"){
                                        $array_arg = array("question_material"=>$value_que->question_material);
                                        $material_data = $this->QuestionModel->getQuestionMaterialList($array_arg);
                                        $value_que->answer_option = $material_data;
                                    }

                                    if($value_que->answer_type == "User"){
                                        $array_arg = array("question_user"=>$value_que->question_user);
                                        $user_data = $this->QuestionModel->getQuestionUserList($array_arg);
                                        $value_que->answer_option = $user_data;
                                    }

                                    $value_que->section_name = $value->section_name;
                                    $value_que->answer = "";
                                    $value_que->schedule_id = "0";
                                    $value_que->answer_remark = "";
                                    $value_que->is_value_comment = "";
                                    $value_que->answer_image = "";
                                    $value_que->answer_description = "";
                                    $value_que->ans_deviation = "";
                                    $value_que->is_scoring_value_comment = "";
                                    $value_que->is_improvement_point = "0";
                                    $value_que->is_repeated_nc = "0";
                                    
                                    $value_que->task_target_date = "";
                                    $value_que->task_responsibility_id = "";
                                    $value_que->task_counter_measure = "";
                                    $value_que->task_responsibility_name = "";

                                    $value_que->answer_image_name = "";
                                                                        
                                    $value_que->question_image = $value_que->question_image !='' ? site_url().QUESTION_IMAGE_PATH.$value_que->question_image : "";

                                    $value_que->scoring_step_range = $value_que->scoring_step_range ? $value_que->scoring_step_range : "1";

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

    public function questionListV2_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $checksheet_id = trim($this->input->get("checksheet_id"));
        $section_id = trim($this->input->get("section_id"));

        if(!$checksheet_id || !$user_id)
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
        
        $section_data = $this->QuestionModel->getSectionListApi($checksheet_id,$section_id);

        if(count($section_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        $is_signature = $checksheet_data ? $checksheet_data->is_signature : 0;

        if($checksheet_data->checksheet_type==1){
            $checkSheet_type = 'Regular';
        }else if($checksheet_data->checksheet_type==2){
            $checkSheet_type = 'Store';
        }
        
        $checksheet_object = (object) array("module_id"=>$checksheet_data->module_id,"checksheet_name"=>$checksheet_data->checksheet_name,"checksheet_id"=>$checksheet_data->checksheet_id,"is_allow_new_audit"=>$checksheet_data->is_allow_new_audit,"is_checksheet_site"=>$checksheet_data->is_checksheet_site,"is_checksheet_plant"=>$checksheet_data->is_checksheet_plant,"is_checksheet_area"=>$checksheet_data->is_checksheet_area,"checksheet_type"=>$checksheet_data->checksheet_type ? $checksheet_data->checksheet_type : "1");

        $data = array();
                        
        foreach ($section_data as $key => $value) {

            $value->is_signature = $is_signature;
            $value->checksheet_type = $checkSheet_type ? $checkSheet_type : "";
            
            $question_data = $this->QuestionModel->getQuestionListApi($value->section_id,$checksheet_id);
            $value->question_list = $question_data ? $question_data : array();

            if($value->question_list) {

                $question_array = array();

                foreach ($value->question_list as $key => $value_que) {
                    
                    $is_option_workflow = 0;

                    $option_data = $this->QuestionModel->getQuestionAnswerOptionApi($value_que->question_id,$value_que->answer_type);
                    $option_ar = array();

                    foreach ($option_data as $keyap => $value_aop) {

                        $value_aop->task_responsibility_name_workflow = "";
                        if($value_aop->workflow_usersids){
                            $is_option_workflow = 1;
                            $wk_users = $this->User->getUsernamesFromIds($value_aop->workflow_usersids);
                            $value_aop->task_responsibility_name_workflow = $wk_users;
                        }

                        $op_questions_ar = array();
                        $op_questions = $this->CheckOptionQuesModel->getOptionQuestionsApi($value_aop->question_id,$value_aop->ans_option_id);
                        foreach ($op_questions as $keyoqo => $value_oqo) {
                            $option_question_options = $this->CheckOptionQuesModel->getOptionQuestionOptionsApi($value_oqo->opt_question_id);
                            $value_oqo->option_question_options = $option_question_options;
                            $op_questions_ar[] = $value_oqo;
                        }
                        $value_aop->option_questions = $op_questions_ar;
                        $option_ar[] = $value_aop;
                    }
                    $value_que->answer_option = $option_ar !='' ? $option_ar : array();

                    if($value_que->answer_type == "Resource" && $value_que->question_resources){
                        $array_arg = array("question_resources"=>$value_que->question_resources);
                        $resouces_data = $this->QuestionModel->getQuestionResourceList($array_arg);
                        $value_que->answer_option = $resouces_data;
                    }

                    if($value_que->answer_type == "Material" && $value_que->question_material){
                        $array_arg = array("question_material"=>$value_que->question_material);
                        $material_data = $this->QuestionModel->getQuestionMaterialList($array_arg);
                        $value_que->answer_option = $material_data;
                    }

                    if($value_que->answer_type == "User" && $value_que->question_user){
                        $array_arg = array("question_user"=>$value_que->question_user);
                        $user_data = $this->QuestionModel->getQuestionUserList($array_arg);
                        $value_que->answer_option = $user_data;
                    }

                    $value_que->section_name = $value->section_name;
                    $value_que->answer = "";
                    $value_que->schedule_id = "0";
                    $value_que->answer_remark = "";
                    $value_que->is_value_comment = "";
                    $value_que->answer_image = "";
                    $value_que->answer_description = "";
                    $value_que->ans_deviation = "";
                    $value_que->is_scoring_value_comment = "";
                    $value_que->is_improvement_point = "0";
                    $value_que->is_repeated_nc = "0";
                    
                    $value_que->task_target_date = "";
                    $value_que->task_responsibility_id = "";
                    $value_que->task_counter_measure = "";
                    $value_que->task_responsibility_name = "";

                    $value_que->answer_image_name = "";

                    $value_que->is_editable_answer = 0;
                                                        
                    $value_que->question_image = $value_que->question_image !='' ? site_url().QUESTION_IMAGE_PATH.$value_que->question_image : "";

                    $value_que->scoring_step_range = $value_que->scoring_step_range ? $value_que->scoring_step_range : "1";

                    /* workflow*/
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

        $data_return = array("checksheet_data"=>$checksheet_object,"section_data"=>$data);

        $status = "success";
        $message = "Question listed.";
        $techfiles = $data_return;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }


    //Practical test API
    public function questionListV2PracticalTest_get()
    {
        //$user_id = trim($this->input->get("user_id"));
        $checksheet_id = trim($this->input->get("checksheet_id"));
        //$section_id = trim($this->input->get("section_id"));

        if(!$checksheet_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $section_data = $this->QuestionModel->getSectionListApi($checksheet_id);

        if(count($section_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        $is_signature = $checksheet_data ? $checksheet_data->is_signature : 0;

        if($checksheet_data->checksheet_type==1){
            $checkSheet_type = 'Regular';
        }else if($checksheet_data->checksheet_type==2){
            $checkSheet_type = 'Store';
        }
        
        $checksheet_object = (object) array("module_id"=>$checksheet_data->module_id,"checksheet_name"=>$checksheet_data->checksheet_name,"checksheet_id"=>$checksheet_data->checksheet_id,"is_allow_new_audit"=>$checksheet_data->is_allow_new_audit,"is_checksheet_site"=>$checksheet_data->is_checksheet_site,"is_checksheet_plant"=>$checksheet_data->is_checksheet_plant,"is_checksheet_area"=>$checksheet_data->is_checksheet_area,"checksheet_type"=>$checksheet_data->checksheet_type ? $checksheet_data->checksheet_type : "1");

        $data = array();
                        
        foreach ($section_data as $key => $value) {

            $value->is_signature = $is_signature;
            $value->checksheet_type = $checkSheet_type ? $checkSheet_type : "";
            
            $question_data = $this->QuestionModel->getQuestionListApi($value->section_id,$checksheet_id);
            $value->question_list = $question_data ? $question_data : array();

            if($value->question_list) {

                $question_array = array();
                $questionDa = array();
                foreach ($value->question_list as $key => $value_que) {
                    
                    $is_option_workflow = 0;

                    $option_data = $this->QuestionModel->getQuestionAnswerOptionApi($value_que->question_id,$value_que->answer_type);
                    $option_ar = array();

                    $questionData['question_id'] = $value_que->question_id;
                    $questionData['user_id'] = $value_que->user_id;
                    $questionData['checksheet_id'] = $value_que->checksheet_id;
                    $questionData['section_id'] = $value_que->section_id;
                    $questionData['answer_type'] = $value_que->answer_type;
                    $questionData['question_name'] = $value_que->question_name;

                    foreach ($option_data as $keyap => $value_aop) {

                        $value_aop->task_responsibility_name_workflow = "";
                        if($value_aop->workflow_usersids){
                            $is_option_workflow = 1;
                            $wk_users = $this->User->getUsernamesFromIds($value_aop->workflow_usersids);
                            $value_aop->task_responsibility_name_workflow = $wk_users;
                        }

                        $op_questions_ar = array();
                        $op_questions = $this->CheckOptionQuesModel->getOptionQuestionsApi($value_aop->question_id,$value_aop->ans_option_id);
                        foreach ($op_questions as $keyoqo => $value_oqo) {
                            $option_question_options = $this->CheckOptionQuesModel->getOptionQuestionOptionsApi($value_oqo->opt_question_id);
                            $value_oqo->option_question_options = $option_question_options;
                            $op_questions_ar[] = $value_oqo;
                        }
                        $value_aop->option_questions = $op_questions_ar;
                        $option_ar[] = $value_aop;
                    }
                    $questionData['answer_option'] = $option_ar !='' ? $option_ar : array();

                    if($value_que->answer_type == "Resource"){
                        $array_arg = array("question_resources"=>$value_que->question_resources);
                        $resouces_data = $this->QuestionModel->getQuestionResourceList($array_arg);
                        $questionData['answer_option'] = $resouces_data;
                    }

                    if($value_que->answer_type == "Material"){
                        $array_arg = array("question_material"=>$value_que->question_material);
                        $material_data = $this->QuestionModel->getQuestionMaterialList($array_arg);
                        $questionData['answer_option'] = $material_data;
                    }

                    if($value_que->answer_type == "User"){
                        $array_arg = array("question_user"=>$value_que->question_user);
                        $user_data = $this->QuestionModel->getQuestionUserList($array_arg);
                        $questionData['answer_option'] = $user_data;
                    }

                    /* workflow end*/

                    $question_array[] = $questionData;
                }
                $value->question_list = $question_array;

                $data[] = $value;
            }
        }

        $data_return = array("checksheet_data"=>$checksheet_object,"section_data"=>$data);

        $status = "success";
        $message = "Question listed.";
        $techfiles = $data_return;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>