<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class ChecksheetAuditTaskController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('ChecksheetWorkflowModel');
        $this->load->model('EmailModel');
        $this->load->model('ChecksheetAuditTaskModel');
        $this->load->model('NotificationModel');
        $this->load->model('ImageUpload');
        $techfiles = array();
    }

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }

    public function AuditNotOkView_get($audit_unique_id)
    {
        $user_id = trim($this->input->get("user_id"));
        $task_to_me = trim($this->input->get("task_to_me"));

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
                    $audit_list = $this->ChecksheetAuditTaskModel->getAuditViewTaskList($audit_unique_id,$user_id,$task_to_me,"notokview");

                    if(isset($audit_list) && $audit_list !='')
                    {
                        $data = array();

                        foreach ($audit_list as $key => $value) {
                            
                            $question_data = $this->Sitefunction->getIdWiseData("questions","question_id",$value->question_id);
                            $value->is_task_completion_image_required = $question_data ? $question_data->is_task_completion_image_required : "1";
                            $value->is_dynamic_completion_date = $question_data ? $question_data->is_dynamic_completion_date : "0";

                            // condition for workflow
                            if($task_to_me == 'yes' && $value->cw_unique_id && $value->task_status !='Completed'){ 
                                $task_responsibility_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
                            } else {
                                $task_responsibility_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
                            }

                            $value->task_responsibility_id = $task_responsibility_data !='' ? $task_responsibility_data->firstname." ".$task_responsibility_data->lastname : 'Not Assigned yet.';

                            $value->task_target_date = $value->task_target_date != "0000-00-00" ? $value->task_target_date : date("Y-m-d");

                            $task_status = $task_to_me == 'yes' && $value->task_status == 'Submitted' ? "Pending" : $value->task_status;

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

                            /* workflow users name */
                            if($task_to_me !='yes' && $value->workflow_type && $value->task_status !='Completed'){
                                $task_status = "Submitted";

                            }
                            if($value->workflow_type && $value->task_status !=2){
                                if($value->workflow_type == 1){
                                    $value->task_responsibility_id = $this->ChecksheetWorkflowModel->getChecksheetWorkflowUsers($value->checksheet_id);
                                }
                                if($value->workflow_type == 2 && $value->cw_unique_id){
                                    $value->task_responsibility_id = $this->ChecksheetWorkflowModel->getTaskUsersByUniqueId($value->cw_unique_id);
                                }
                            }
                            /* end */

                            $value->task_status = $task_status;

                            /* general task form */
                            $value->taskform_answer = array();
                            if($task_to_me == "yes"){
                                $this->load->model("GeneralTaskFormModel");
                                $array_arg = array("task_type"=>"audit","task_id"=>$value->audit_id);
                                $value->taskform_answer = $this->GeneralTaskFormModel->taskFormFieldAnswerApi($array_arg);
                            }
                            /* end */

                            $nc_approve_status = $value->nc_approve_status;
                            $value->nc_approve_status_name = "";
                            if($nc_approve_status == "0"){
                                $value->nc_approve_status_name = "Pending";
                            }else if($nc_approve_status == "1"){
                                $value->nc_approve_status_name = "Approved";
                            }else if($nc_approve_status == "2"){
                                $value->nc_approve_status_name = "Rejected";
                            }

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

    public function TaskAssignedByMe_get()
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
                    $audit_list = $this->ChecksheetAuditTaskModel->getChecksheetTaskByMeList($decodedToken);

                    if(isset($audit_list) && $audit_list !='')
                    {
                        $data = array();

                        foreach ($audit_list as $key => $value) {
                            
                            $status_task_data = $this->ChecksheetAuditTaskModel->checkAuditTaskStatus($value->audit_unique_id);
                            $status_task = $status_task_data->task_status !='' ? explode(',', $status_task_data->task_status) : array();

                            $task_status = "Pending";

                            if(in_array(0, $status_task)){
                                $task_status = "Pending";
                            }else if(in_array(1, $status_task)){
                                $task_status = "Submitted";
                            }else if(in_array(2, $status_task)){
                                $task_status = "Completed";
                            }

                            $value->task_status = $task_status;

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

    public function TaskAssignedToMe_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        $date = trim($this->input->get("date"));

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
                    $decodedToken->date = $date;
                    $audit_list = $this->ChecksheetAuditTaskModel->getChecksheetTaskToMeList($decodedToken);

                    if($audit_list)
                    {
                        $data = array();

                        foreach ($audit_list as $key => $value) {

                            $value->created_at = $value->created_at !='0000-00-00 00:00:00' ? $value->created_at : date("Y-m-d H:i:s");

                            $value->task_target_date = $value->task_target_date !='0000-00-00' ? $value->task_target_date : "";

                            $status_task_data = $this->ChecksheetAuditTaskModel->checkAuditTaskStatus($value->audit_unique_id,$user_id);
                            $status_task = $status_task_data->task_status !='' ? explode(',', $status_task_data->task_status) : array();
                            if(in_array(0, $status_task) || in_array(1, $status_task)){
                                $task_status = "Pending";
                            }else if(in_array(2, $status_task)){
                                $task_status = "Completed";
                            }else{
                                $task_status = "Pending";
                            }
                            $value->task_status = $task_status;

                            $taskuser_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);//Assigned By
                            $value->firstname = $taskuser_data ? $taskuser_data->firstname : "";
                            $value->lastname = $taskuser_data ? $taskuser_data->lastname : "";

                            /* main question*/
                            $value->checksheet_main_question_answer = "";
                            if($value->checksheet_main_question){
                                $array_mans = array("audit_unique_id"=>$value->audit_unique_id,"question_id"=>$value->checksheet_main_question);
                                $value->checksheet_main_question_answer = $this->ChecksheetAuditModel->getMainQuestionAnswer($array_mans);
                            }
                            /* end */

                            /* Status */
                            if($value->approve_status == 0){
                                $value->approve_status = "Pending";
                            }else if($value->approve_status == 1){
                                $value->approve_status = "Approved";
                            }else{
                                $value->approve_status = "Rejected";
                            }
                            $value->audit_status_name = "Submitted";
                            $value->task_status_name = $this->ChecksheetAuditModel->checkTaskStatusAudit($value->audit_unique_id);
                            $value->is_approve_tab = !$value->checksheet_approvers ? 0 : 1;
                            $value->is_action_tab = !$value->task_status_name ? 0 : 1;
                            
                            /*end*/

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
    
    public function TaskResponsibilityList_get()
    {
        $user_id = trim($this->input->get("user_id"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {                    
                    $user_list = $this->CommonConnectionModel->getResponsibilityUserList($decodedToken);

                    if(isset($user_list) && $user_list !='')
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $user_list;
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

    public function TaskByMeInsert_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $audit_id = trim($this->input->post("audit_id"));
        $task_target_date = trim($this->input->post("task_target_date"));
        $task_responsibility_id = trim($this->input->post("task_responsibility_id"));
        $task_counter_measure = trim($this->input->post("task_counter_measure"));
        $task_image = trim($this->input->post("task_image"));

        if(isset($user_id) && $user_id !='' && $audit_id !='' && $task_responsibility_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {      
                    $task_image = '';   
                    if(isset($_FILES['task_image']) && $_FILES['task_image'] !='')
                    {
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."task_image/";
                        $task_image = $this->ImageUpload->file_upload($upload_path,'task_image');
                    } 

                    $insert_task = array(
                        "task_target_date"=>$task_target_date,
                        "task_responsibility_id"=>$task_responsibility_id,
                        "task_counter_measure"=>$task_counter_measure,
                        "task_status"=>1,
                        "task_image"=>$task_image,
                        "task_created_at"=>CURRENT_DATETIME
                    );

                    $inserted_id = $this->Sitefunction->updateData("checksheet_audits","audit_id",$audit_id,$insert_task);

                    if($inserted_id)
                    {
                        /* Send Notification for responsible user */
                        $noti_arg = array("user_id"=>$user_id,"task_responsibility_id"=>$task_responsibility_id,"audit_id"=>$audit_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"target_date"=>$task_target_date);
                        $this->NotificationModel->sendNotificationTaskResponsibility($noti_arg);
                        $this->EmailModel->sendEmailTaskResponsibility($noti_arg);
                        /* end */

                        $status = "success";
                        $message = "Task assigned Successfully.";
                        $techfiles = array($inserted_id);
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

    public function TaskToMeInsert_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $audit_id = trim($this->input->post("audit_id"));
        $task_remark = trim($this->input->post("task_remark"));
        $task_completion_date = trim($this->input->post("task_completion_date"));

        if(isset($user_id) && $user_id !='' && $audit_id !='' && $task_remark !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {     
                    $task_completion_image = '';   
                    if(isset($_FILES['task_completion_image']) && $_FILES['task_completion_image'] !='')
                    {
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."task_image/";
                        $task_completion_image = $this->ImageUpload->file_upload($upload_path,'task_completion_image');
                    }

                    $insert_task = array(
                        "task_remark"=>$task_remark,
                        "task_completion_date"=>$task_completion_date,
                        "task_status"=>2,
                        "task_completion_image"=>$task_completion_image,
                    );
                    $insert_task['task_completion_at'] = $task_completion_date." ".date("H:i:s");
                    /* insert for workflow*/
                    $insert_task['task_responsibility_id'] = $user_id;
                    /* end*/

                    $inserted_id = $this->Sitefunction->updateData("checksheet_audits","audit_id",$audit_id,$insert_task);
                    
                    if($inserted_id)
                    {
                        /* Send Notification for Task assigne user */
                        $email_arg = array("user_id"=>$user_id,"audit_id"=>$audit_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname);
                        $this->EmailModel->sendEmailTaskAssigneUser($email_arg);

                        $noti_arg = array("assignee_id"=>$user_id,"audit_id"=>$audit_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"send_notification"=>array("action_completed"));
                        $this->NotificationModel->checksheetAuditNotification($noti_arg);
                        /* end */
                        
                        $status = "success";
                        $message = "Task Completed Successfully.";
                        $techfiles = array($inserted_id);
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
    
    public function NCApproveReject_post()
    {
        //0 : Pending , 1 : Approved , 2 : Rejected
        $user_id = trim($this->input->post("user_id"));
        $audit_id = trim($this->input->post("audit_id"));
        $nc_approve_status = trim($this->input->post("nc_approve_status"));
        
        if($user_id && $audit_id && $nc_approve_status)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {     
                    $insert_task = array(
                        "nc_approve_status"=>$nc_approve_status,
                        "nc_approved_at"=>CURRENT_DATETIME
                    );
                    
                    $inserted_id = $this->Sitefunction->updateData("checksheet_audits","audit_id",$audit_id,$insert_task);
                    
                    if($inserted_id)
                    {
                        $nc_message = $nc_approve_status == 1 ? "Approved" : "Rejected";
                        
                        $status = "success";
                        $message = $nc_message." successfully.";
                        $techfiles = array($inserted_id);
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

    public function TaskReschedule_post()
    {
        $user_id = $this->input->post("user_id");
        $audit_id = $this->input->post("audit_id");
        $task_target_date = $this->input->post("task_target_date");

        if(!$audit_id || !$user_id || !$task_target_date){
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
        
        $task_reschedule = array(
            "task_target_date"=>$task_target_date,
        );
        $up_res = $this->Sitefunction->updateData("checksheet_audits","audit_id",$audit_id,$task_reschedule);

        if(!$up_res){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Task Re-schedule successfully.";
        $techfiles = (object) array("audit_id"=>$audit_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function TaskResponsibilityListV2_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        $form_id = trim($this->input->get("form_id"));
        $area_id = trim($this->input->get("area_id"));

        if(!$user_id)
        {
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

        $formdata = null;
        if($form_id){
            $mformdata = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$form_id),"fvf_main_form_id,fvf_nc_users")[0] ?? "";
            $formdata = $mformdata->fvf_nc_users ? $mformdata : null;
        }
        
        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"company_id"=>$decodedToken->company_id,"formdata"=>$formdata,"area_id"=>$area_id);
        $userlist = $this->User->getUserlistResponsiblity($array_arg);

        if(count($userlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "User listed.";
        $techfiles = $userlist;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>