<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class FormTaskControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_task_model');
        $this->load->model('v3/Form_audit_model');
        $this->load->model('FormViaFormMainModel');
    }
    
    public function auditNCList_get()
    { 
    	try {
            
            $audit_id = $this->input->get("audit_id");#Main Form Audit ID
            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $pagelimit = $this->input->get("pagelimit"); //Maulik@13062024 pagelimit passing in case of table view
            $filter_status = $this->input->get("filter_status");//1 Pending 2 Completed

            $param_req = ['module_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $headers = $this->input->request_headers();
            // $filter_json = json_decode($headers['filter_json']);
            $filter_json = json_decode(getHeaderDataByName("filter_json")); //@mitesh@30012026#headernamechangephpfpm

            // $pagelimit = 10;
            $pagelimit = $pagelimit  ? $pagelimit  : 10; //Maulik@13062024 changing pagelimit parameter in case of table view
            $arg = (object) array(
                "user_id"=>$user_id,
                'audit_id'=>$audit_id,
                "module_id"=>$module_id,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_status"=>$filter_status,
                "filter_json"=>$filter_json
            );

            if($audit_id)
            { 
                $audits = $this->Form_task_model->mainAuditNCListApi($arg);#Only main for audit with Nc details listed here
            }
            else
            { 
                $audits = $this->Form_task_model->auditsNCListApi($arg);
            }

            if(!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $data = [];

            $infraLabel = $this->Form_audit_model->getInfraLabels($decodedToken->company_id,"resource");

            foreach($audits as $audit):
                //@gunjan@19072024-add show_checkbox variable as per task_status,is_remark_checked and fvf_nc_approvers
                //if($audit->task_status == 2 && $audit->is_remark_checked == 0 && $audit->fvf_nc_approvers != 0){
                    if($audit->task_status == 2 && ($audit->is_remark_checked == 0 || $audit->is_remark_checked == 3)){
                    //$audit['show_checkbox'] = 1;
                    //$audit->show_checkbox = 1;//@kiran@02082024#ncsecondaryclosure : code Commented by kiran
                    //@kiran@02082024#ncsecondaryclosure : Show send for approval checkbox to only task closure user 

                    //@gunjan@29082024-Add condition for checkbox display as per is_self_nc_approve
                    // if($audit->is_self_nc_approve==1)
                    // {
                    //    $approverId = $audit->auditor_id;
                    // }
                    // else{
                    //     $approverId = $audit->task_responsibility_id;
                    // }
                    //@gunjan@17092024 - above code commented by gunjan and updated sent for approval condition on behalf of fvf_nc_approvers and is_self_nc_approve
                    if($audit->is_self_nc_approve==1)
                    {
                        $approverId = $audit->task_responsibility_id; //@gunjan@17092024- sent for approval checkbox will be enable for the user who close the NC
                    }
                    elseif($audit->is_self_nc_approve==0 && $audit->fvf_nc_approvers != 0)
                    {
                        $approverId = $audit->task_responsibility_id; 
                    }

                    //@kiran@09012025#questionncapprovers
                    elseif($audit_id && $audit->answer_nc_approvers != ''){
                        $approverId = $audit->task_responsibility_id; 
                    }
                    //End@kiran

                    else{
                        $approverId = '';
                    }
                    $audit->show_checkbox = $approverId && $user_id == $approverId ? 1 : 0; 
                    //$audit->show_checkbox = $audit->task_responsibility_id && $user_id == $audit->task_responsibility_id ? 1 : 0; //@gunjan@29082024 - code commented by gunjan
                }
                else
                {
                    $audit->show_checkbox = 0;
                }
                //end

                // @gunjan@02092024 - proxy date based on is_fvf_main_proxydate
                $proxyDate = ''; //echo $audit->proxy_date;
                if ($audit->proxy_date) {
                    if ($audit->is_fvf_main_proxydate == 1) {
                        $audit->proxyDate = date('M-Y', strtotime($audit->proxy_date));
                    } elseif ($audit->is_fvf_main_proxydate == 2 || $audit->is_fvf_main_proxydate == 0) {
                        $audit->proxyDate = date('d/m/Y', strtotime($audit->proxy_date));
                    }
                }
                //@end

                //@kiran@03072025#feature_answer_remark_label
                $questionData = $this->db->select('answer_remark_label')
                    ->where('fvf_main_field_id', $audit->question_id)
                    ->get('form_via_form_main_fields')->row();
                if($questionData && $questionData->answer_remark_label){
                    $audit->answer_remark_label = $questionData->answer_remark_label;
                } else {
                    $audit->answer_remark_label = '';
                }
                //end@kiran

                //@gunjan@30102024 - Checksheet Masking
                //Get questions Answers 
                $question_ids = [];
                array_push($question_ids, $audit->is_checksheet_question);
                array_push($question_ids, $audit->fvf_form_main_image_question);
                $question_ids = implode(',', array_filter($question_ids));
                $questionAnswerAr = [];
                if ($question_ids) :
                    $questionAnswerAr = $this->db->query("SELECT fvf_main_field_id,answer, answer_image FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$audit->audit_id} AND fvf_main_field_id IN ({$question_ids})")->result();
                endif;
                //End
                //Checksheet-Name dynamic
                if ($audit->is_checksheet_display_type == 2 && $audit->checksheet_masking_name) :
                    $audit->form_name = $audit->checksheet_masking_name;
                endif;
                if ($audit->is_checksheet_display_type == 3 && $audit->is_checksheet_question) :
                    $is_checksheet_question = $audit->is_checksheet_question;
                    $mainansData = array_reduce($questionAnswerAr, function ($carry, $item) use ($is_checksheet_question) {
                        if ($item->fvf_main_field_id == $is_checksheet_question) {
                            return $item;
                        }
                        return $carry;
                    }, null);
                    $audit->form_name = $mainansData->answer ?? $audit->form_name;
                endif;
                //End checksheet-name
                //@end

                if($audit->is_secondary_audit)://Secondary-form
                    $linkForm = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$audit->linked_main_form),"fvf_main_form_name,fvf_form_main_question")[0] ?? "";
                    if($linkForm) //@mitesh@18052026#ShowSecondaryformNameInQuestionCard
                    {
                        $audit->form_name = $audit->form_name." (".$linkForm->fvf_main_form_name.")";
                    }
                    //@kiran@27032025 - Feature - Display Serial no. in NC Card
                    $audit->fvf_form_main_question = $linkForm ? $linkForm->fvf_form_main_question : $audit->fvf_form_main_question;
                    //end
                endif;

                if($audit->type_flag == 2)://Sub-form
                    $linkForm = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$audit->fvf_main_form_id),"fvf_main_form_name")[0] ?? "";
                    $audit->form_name = $audit->form_name." (".$linkForm->fvf_main_form_name.")";                    
                endif;

                //@kiran@26122023-Process-categorization
                //$audit->process_cate_auditcolor = ""; //@kiran@27112025 - audit color based on audits table field
                if($audit->type_flag == 1):
                    $argpr = array("fvf_main_form_id"=>$audit->fvf_main_form_id,"fvf_main_audit_id"=>$audit->audit_id,"process_cate_auditcolor"=>$audit->process_cate_auditcolor);
                    $process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                endif;
                if($audit->type_flag == 2):
                    $argpr = array("fvf_main_form_id"=>$audit->linked_main_form,"fvf_main_audit_id"=>$audit->linked_mainaudit_id,"process_cate_auditcolor"=>$audit->process_cate_auditcolor);
                    $process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                endif;
                $audit->process_cate_auditcolor = isset($process_cate_auditcolor) && $process_cate_auditcolor ? $process_cate_auditcolor : ""; //@kiran@27112025 - audit color based on audits table field
                //End-process-categorization

                //@kiran@03012024-Activity main-answer
                $audit->resource_name = "";
                $audit->sku_name = "";
                $audit->answer = $audit->answer ? $audit->answer : ""; //@kiran@25062024 - Pass answer in nc list;
                $audit->resource_label = "";
                $audit->sku_label = "";
                if($audit->type_flag == 1):
                    $argans = (object)array(
                        "fvf_main_audit_id"=>$audit->audit_id,"fvf_form_main_question"=>$audit->fvf_form_main_question,"sku_id"=>$audit->sku_id,
                        "resource_id"=>$audit->resource_id,
                        "area_id"=> $audit->area_id,//@kiran@22072025#areainActivityTTm
                        "module_id" => $module_id, //@kiran@22072025#areainActivityTTm
                        "is_display_resource"=>$audit->is_display_resource,"resource_label"=>$infraLabel->resource,"sku_label"=>$audit->sku_question,
                        "created_at"=>$audit->audit_date //@kiran@09062025#imageinactivity
                    );
                    $argans->screen_name = 'nclist';//@kiran@19032025 - Feature - Display Serial no. in NC Card
                    $argans->answer_id = !$audit_id ? $audit->answer_id : null;//@kiran@27032025 - Feature - Display Serial no. in NC Card
                    $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                    $audit->resource_name = $auditansData->resource_name;
                    $audit->resource_label = $auditansData->resource_label;
                    $audit->sku_name = $auditansData->sku_name;
                    $audit->sku_label = $auditansData->sku_label;
                    
                    //$audit->answer = $auditansData->answer;
                    $audit->answer = $auditansData->answer ? $auditansData->answer : $audit->answer;//@kiran@25062024 - Pass answer in nc list;
                    $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                endif;
                //End@kiran@03012024

                //@kiran@24062024 - Add a check for whether the closure form is available
                $audit->nc_form_id = $audit->workflow_ncform_id ? $audit->workflow_ncform_id : $audit->nc_form_id;

                //@kiran@13042026#ncformoptionwise
                if($audit->option_nc_form_id){
                    $audit->nc_form_id = $audit->option_nc_form_id;
                }
                //End@kiran

                $audit->is_closureform_pending = 0; //Completed or not available NC form 
                if ($audit->nc_form_id):
                    $ncFormData = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $audit->nc_form_id,"deleted_at"=>"0000-00-00 00:00:00"), "fvf_main_form_name,is_allow_multiple_audit")[0] ?? "";
                    if($ncFormData):
                        $audit->is_closureform_pending = $ncFormData->is_allow_multiple_audit == 1 ? 1 : (($audit->task_status == 0 || $audit->task_status == 1) ? 1 : 0);
                    endif;
                endif;
                //end@kiran@24062024 

                //@kiran@03012025 - BUG - HERO/ After rejection of Action Plan Verification Form, the form is re-directed to NC Closure Form which is to be filled by NC user. But the user (user2) who rejected the Action Plan Verification Form is able to audit the NC Closure Form, even (Due to nc_secondaryform_users in answers table this issue arrise)
                if($audit->task_responsibility_id && $audit->nc_form_id && $audit->task_status !=2 && $audit_id){
                    $taskUsers = explode(',',$audit->task_responsibility_id);
                    if($audit->workflow_userids){
                        $exWorkflowUser = explode(',',$audit->workflow_userids);
                        $taskUsers = array_merge($taskUsers,$exWorkflowUser);
                    }
                    if(is_array($taskUsers) && !in_array($user_id,$taskUsers)){
                        $audit->task_status = 4; //Disabled means that if a user is not present in the task users list, the app shows the task as pending. However, when the user clicks on the task, they are directed to the detail screen. If the user is assigned in the task users list, they are redirected to the submit form.
                    }
                }
                //End@03012025

                //@kiran@30072024#ncsecondaryclosure
                $audit->next_ncsecondary_name = '';
                if ($audit->nc_secondary_users && $audit_id):
                    $audit->next_ncsecondary_name = $this->Form_task_model->getNextClosureSecondaryFormName(["answer_id"=>$audit->answer_id,"user_id"=>$user_id,"closureform_audit_id"=>$audit->closureform_audit_id]);
                endif;
                //End@kiran@30072024#ncsecondaryclosure

                $data[] = $audit;
            endforeach;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int)$offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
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

    public function allAuditNCList_get()
    {
        /*
            - @mitesh@28-05-2023
            - List all main-audits which has NC or its secondary form having NC 
        */
        try {
            
            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_status = $this->input->get("filter_status");//1 Pending 2 Completed

            $param_req = ['module_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $headers = $this->input->request_headers();
            // $filter_json = json_decode($headers['filter_json']);
            $filter_json = json_decode(getHeaderDataByName("filter_json")); //@mitesh@30012026#headernamechangephpfpm

            $pagelimit = 15;
            $arg = (object) array(
                "user_id"=>$user_id,
                "module_id"=>$module_id,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_status"=>$filter_status,
                "filter_json"=>$filter_json
            );

            $audits = $this->Form_task_model->allNcListApi($arg);
            
            if(!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $data = [];

            $infraLabel = $this->Form_audit_model->getInfraLabels($decodedToken->company_id,"resource");

            foreach($audits as $audit):
                //@kiran@26122023-Process-categorization
                //$audit->process_cate_auditcolor = "";
                $argpr = array("fvf_main_form_id"=>$audit->fvf_main_form_id,"fvf_main_audit_id"=>$audit->fvf_main_audit_id,"process_cate_auditcolor"=>$audit->process_cate_auditcolor);
                $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                //End-process-categorization

                //@kiran@03012024-Activity main-answer
                $argans = (object)array(
                    "fvf_main_audit_id"=>$audit->fvf_main_audit_id,
                    "fvf_form_main_question"=>$audit->fvf_form_main_question,
                    "sku_id"=>$audit->sku_id,
                    "resource_id"=>$audit->resource_id,
                    "area_id"=> $audit->area_id,//@kiran@22072025#areainActivityTTm
                    "module_id" => $module_id, //@kiran@22072025#areainActivityTTm
                    "is_display_resource"=>$audit->is_display_resource,
                    "resource_label"=>$infraLabel->resource,
                    "sku_label"=>$audit->sku_question,
                    "screen_name"=>"nclist", //@kiran@19032025 - Feature - Display Serial no. in NC Card
                    "created_at"=>$audit->audit_date //@kiran@09062025#imageinactivity
                );

                // @gunjan@02092024 - proxy date based on is_fvf_main_proxydate
                $proxyDate = '';
                if ($audit->proxy_date) {
                    if ($audit->is_fvf_main_proxydate == 1) {
                        $audit->proxyDate = date('M-Y', strtotime($audit->proxy_date));
                    } elseif ($audit->is_fvf_main_proxydate == 2 || $audit->is_fvf_main_proxydate == 0) {
                        $audit->proxyDate = date('d/m/Y', strtotime($audit->proxy_date));
                    }
                }
                //@end

                //@gunjan@30102024 - Checksheet Masking
                //Get questions Answers 
                $question_ids = [];
                array_push($question_ids, $audit->is_checksheet_question);
                array_push($question_ids, $audit->fvf_form_main_image_question);
                $question_ids = implode(',', array_filter($question_ids));
                $questionAnswerAr = [];
                if ($question_ids) :
                    $questionAnswerAr = $this->db->query("SELECT fvf_main_field_id,answer, answer_image FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$audit->fvf_main_audit_id} AND fvf_main_field_id IN ({$question_ids})")->result();
                endif;
                //End
                //Checksheet-Name dynamic
                if ($audit->is_checksheet_display_type == 2 && $audit->checksheet_masking_name) :
                    $audit->form_name = $audit->checksheet_masking_name;
                endif;
                if ($audit->is_checksheet_display_type == 3 && $audit->is_checksheet_question) :
                    $is_checksheet_question = $audit->is_checksheet_question;
                    $mainansData = array_reduce($questionAnswerAr, function ($carry, $item) use ($is_checksheet_question) {
                        if ($item->fvf_main_field_id == $is_checksheet_question) {
                            return $item;
                        }
                        return $carry;
                    }, null);
                    $audit->form_name = $mainansData->answer ?? $audit->form_name;
                endif;
                //End checksheet-name
                //@end
                
                $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                $audit->resource_name = $auditansData->resource_name;
                $audit->resource_label = $auditansData->resource_label;
                $audit->sku_name = $auditansData->sku_name;
                $audit->sku_label = $auditansData->sku_label;
                $audit->answer = $auditansData->answer;
                //End@kiran@03012024
                $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                $data[] = $audit;
            endforeach;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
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
    
    public function subauditNCList_get()
    {
        try {
            
            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_status = $this->input->get("filter_status");//1 Pending 2 Completed

            $param_req = ['module_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $pagelimit = 10;
            $arg = (object) array("user_id"=>$user_id,"module_id"=>$module_id,"offset"=>$offset,"pagelimit"=>$pagelimit,"filter_status"=>$filter_status);
            $audits = $this->Form_task_model->subauditsNCListApi($arg);
            if(!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $data = [];

            foreach($audits as $audit):
                $linkForm = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$audit->fvf_main_form_id),"fvf_main_form_name")[0] ?? "";
                $audit->fvf_sub_form_name = $audit->fvf_sub_form_name." (".$linkForm->fvf_main_form_name.")";
                $data[] = $audit;
            endforeach;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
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

    public function subNCDetail_get($fvf_sub_ans_id)
    {
        try {
            
            $user_id = $this->input->get("user_id");

            $param_req = ['user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $pagelimit = 10;
            $arg = (object) array("user_id"=>$user_id,"fvf_sub_ans_id"=>$fvf_sub_ans_id);
            $ncData = $this->Form_task_model->getSubNCDetailApi($arg);
            if(!$ncData):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $ncData->task_responsibility_name = $this->User->getUsernamesFromIds($ncData->task_responsibility_id);
            $ncData->task_completion_date = $ncData->task_completion_date !='0000-00-00' ? $ncData->task_completion_date : '';
            $ncData->task_target_date = $ncData->task_target_date !='0000-00-00' ? $ncData->task_target_date : '';
            $ncData->task_completion_image = $ncData->task_completion_image ? $ncData->task_completion_image : '';
            if($ncData->task_completion_image){
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/task_images/".$ncData->task_completion_image;
                $ncData->task_completion_image = file_exists($image_url) ?  site_url().$image_url : "";
            }

            $ncData->answer_image_url = '';
            if($ncData->answer_image):
                $answer_image_ex = explode(',',$ncData->answer_image);
                $answer_multi = array();
                foreach($answer_image_ex as $multi_img):
                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img,$ncData->created_at);
                    if($image_url_multi):
                        $answer_multi[] = $image_url_multi;
                    endif;
                endforeach;
                $ncData->answer_image_url = implode(',',$answer_multi);
            endif;

            $ncData->is_task_submit = 0;
            
            if($ncData->task_status !=2 && $user_id == $ncData->task_responsibility_id):
                $ncData->is_task_submit = 1;
            endif;

            $ncData->ncform_obj = (object)[];
            if($ncData->nc_form_id){
                $ncAuditData = $this->Sitefunction->fetchData("form_via_form_sub_audits",array("nc_id"=>$ncData->fvf_sub_ans_id),"fvf_sub_audit_id,fvf_sub_form_id")[0] ?? "";
                $ncFormData = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_sub_form_id"=>$ncData->nc_form_id),"fvf_sub_form_name")[0] ?? "";
                $ncData->ncform_obj->nc_id = $ncData->fvf_sub_ans_id;
                $ncData->ncform_obj->nc_form_id = $ncData->nc_form_id;
                $ncData->ncform_obj->is_nc_detail_btn = $ncAuditData->fvf_sub_audit_id ? 1 : 0;
                $ncData->ncform_obj->nc_form_name = $ncFormData->fvf_sub_form_name ? $ncFormData->fvf_sub_form_name : "";
                $ncData->ncform_obj->nc_audit_id = $ncAuditData->fvf_sub_audit_id ? $ncAuditData->fvf_sub_audit_id : "";
                $ncData->ncform_obj->is_allow_multiple_audit = "0";
                $ncData->ncform_obj->total_audit = 0;
                $ncData->ncform_obj->is_nc_form_btn = 0;
            }
            
            $data = $ncData;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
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

    public function subclosureAuditList_get()
    {
        /*
            - @kiran@31-10-2023
            - List main-audits belongs to subform assigned to login user
        */
        try {
            
            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_status = $this->input->get("filter_status");//1 Pending 2 Completed

            $param_req = ['module_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;
            
            $headers = $this->input->request_headers();
            // $filter_json = json_decode($headers['filter_json']);
            $filter_json = json_decode(getHeaderDataByName("filter_json")); //@mitesh@30012026#headernamechangephpfpm

            $pagelimit = 10;
            $arg = (object) array(
                "user_id"=>$user_id,
                "module_id"=>$module_id,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_status"=>$filter_status,
                "filter_json"=>$filter_json
            );
            $audits = $this->Form_task_model->subFormclosureMainAuditsApi($arg);
            if(!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $data = [];

            $infraLabel = $this->Form_audit_model->getInfraLabels($decodedToken->company_id,"resource");

            foreach($audits as $audit):
                //@kiran@26122023-Process-categorization
                $audit->process_cate_auditcolor = "";
                $argpr = array("fvf_main_form_id"=>$audit->fvf_main_form_id,"fvf_main_audit_id"=>$audit->fvf_main_audit_id);
                $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                //End-process-categorization

                //@kiran@03012024-Activity main-answer
                $argans = (object)array("fvf_main_audit_id"=>$audit->fvf_main_audit_id,"fvf_form_main_question"=>$audit->fvf_form_main_question,"sku_id"=>$audit->sku_id,"resource_id"=>$audit->resource_id,"is_display_resource"=>$audit->is_display_resource,"resource_label"=>$infraLabel->resource,"sku_label"=>$audit->sku_question);
                $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                $audit->resource_name = $auditansData->resource_name;
                $audit->resource_label = $auditansData->resource_label;
                $audit->sku_name = $auditansData->sku_name;
                $audit->sku_label = $auditansData->sku_label;
                $audit->answer = $auditansData->answer;
                //End@kiran@03012024
                $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                // @gunjan@02092024 - proxy date based on is_fvf_main_proxydate
                $proxyDate = '';
                if ($audit->proxy_date) {
                    if ($audit->is_fvf_main_proxydate == 1) {
                        $audit->proxyDate = date('M-Y', strtotime($audit->proxy_date));
                    } elseif ($audit->is_fvf_main_proxydate == 2 || $audit->is_fvf_main_proxydate == 0) {
                        $audit->proxyDate = date('d/m/Y', strtotime($audit->proxy_date));
                    }
                }
                //@end

                //@gunjan@30102024 - Checksheet Masking
                //Get questions Answers 
                $question_ids = [];
                array_push($question_ids, $audit->is_checksheet_question);
                array_push($question_ids, $audit->fvf_form_main_image_question);
                $question_ids = implode(',', array_filter($question_ids));
                $questionAnswerAr = [];
                if ($question_ids) :
                    $questionAnswerAr = $this->db->query("SELECT fvf_main_field_id,answer, answer_image FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$audit->fvf_main_audit_id} AND fvf_main_field_id IN ({$question_ids})")->result();
                endif;
                //End
                //Checksheet-Name dynamic
                if ($audit->is_checksheet_display_type == 2 && $audit->checksheet_masking_name) :
                    $audit->fvf_main_form_name = $audit->checksheet_masking_name;
                endif;
                if ($audit->is_checksheet_display_type == 3 && $audit->is_checksheet_question) :
                    $is_checksheet_question = $audit->is_checksheet_question;
                    $mainansData = array_reduce($questionAnswerAr, function ($carry, $item) use ($is_checksheet_question) {
                        if ($item->fvf_main_field_id == $is_checksheet_question) {
                            return $item;
                        }
                        return $carry;
                    }, null);
                    $audit->fvf_main_form_name = $mainansData->answer ?? $audit->fvf_main_form_name;
                endif;
                //End checksheet-name
                //@end

                $data[] = $audit;
            endforeach;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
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

    public function subFormsClosure_get($fvf_main_audit_id)
    {
        /*
            - @kiran@31-10-2023
            - List subforms belongs to main-audit
        */
        try {
            
            $user_id = $this->input->get("user_id");
            $fvf_main_form_id = $this->input->get("fvf_main_form_id");
            $filter_status = $this->input->get("filter_status");//1 Pending 2 Completed

            $param_req = ['user_id','fvf_main_form_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $arg = (object) array("user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id,"filter_status"=>$filter_status);
            $subforms = $this->Form_task_model->getSubFormsListApi($arg);
            if(!$subforms):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];
            foreach($subforms as $subForm){
                $subForm->lastAuditData = (object)[];
                $subForm->is_auditable_form = 1;
                $subForm->audit_status = "Pending";

                //@gunjan@09102024 - get color against question
                $this->load->model('v3/Form_audit_model');
                $getQuestionColor = $this->Form_audit_model->getQuestionColor($subForm->fvf_main_audit_id);
                $subForm->activity_tabstatus_code = $getQuestionColor->color_code ?? '';
                //@end

                if($subForm->auditor_id):
                    $subForm->is_auditable_form = $subForm->is_allow_multiple_audit == 1 ? 1 : 0;
                    $subForm->audit_status = "Completed";
                    $audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$subForm->auditor_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $auditQRcode = $this->Form_audit_model->getSubAuditQRcode($subForm->fvf_sub_audit_id);
                    $subForm->lastAuditData = (object)array(
                        "audited_by"=>$audited_by,
                        "auditQRcode"=>$auditQRcode,
                        "total_audit"=>(int)$subForm->total_audit,
                        "created_at"=>$subForm->audit_date,
                        "fvf_sub_audit_id"=>$subForm->fvf_sub_audit_id,
                        "linked_mainaudit_id"=>$subForm->fvf_main_audit_id
                    );
                endif;
                if(!$subForm->fvf_main_audit_id):
                    $subForm->fvf_main_audit_id = $fvf_main_audit_id;
                    $mainformData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$subForm->fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_name,is_sequence_wise_audit")[0] ?? "";
                    if(!$mainformData)continue;
                    if($mainformData->is_sequence_wise_audit == 1):
                        $previousForm = $this->db->query("SELECT left_node_type,node1,fvf_node_connector_id,(SELECT CONCAT(left_node_id,'##',left_node_type) FROM form_via_form_node_connector WHERE fvf_main_form_id = {$subForm->fvf_main_form_id} AND node2 = nd.node1) AS check_previous_node FROM form_via_form_node_connector nd WHERE fvf_main_form_id = {$subForm->fvf_main_form_id} AND left_node_id = {$subForm->fvf_sub_form_id}")->row();
                        if($previousForm->check_previous_node):
                            $previousFormData = explode('##',$previousForm->check_previous_node);
                            if($previousFormData[1] == 'main_form'):
                                if($subForm->order_sequence == 1):
                                    $subForm->is_auditable_form = 1;
                                else:
                                    $previousSequenceForm = $this->db->query("SELECT sf.fvf_sub_form_id,a.fvf_sub_audit_id,MAX(order_sequence) AS sequence FROM form_via_form_sub_forms sf LEFT JOIN form_via_form_sub_audits a ON sf.fvf_sub_form_id = a.fvf_sub_form_id AND a.fvf_main_audit_id = {$fvf_main_audit_id} WHERE fvf_main_form_id = {$subForm->fvf_main_form_id} AND order_sequence < {$subForm->order_sequence}")->row();
                                    if(!$previousSequenceForm->fvf_sub_audit_id):
                                        $subForm->is_auditable_form = 0;
                                    endif;
                                endif;
                            endif;
                            if($previousFormData[1] == 'sub_form'):
                                $previousAudit = $this->Sitefunction->fetchData("form_via_form_sub_audits",array("fvf_sub_form_id"=>$previousFormData[0],"fvf_main_audit_id"=>$fvf_main_audit_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_sub_audit_id")[0] ?? "";
                                if(!$previousAudit):
                                    $subForm->is_auditable_form = 0;
                                    $subForm->audit_status = "Pending";
                                endif;
                            endif;
                        endif;
                    endif;
                endif;
                unset($subForm->fvf_sub_audit_id);
                unset($subForm->auditor_id);
                unset($subForm->audit_date);
                $data[] = $subForm;
            }

            if(empty($data)):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $other_data = (object)array();
            //View-detail btn NC-closure screen
            $moduleData = $this->Sitefunction->fetchData("modules",array("module_id"=>$subforms[0]->module_id),"is_detailbtn_form")[0] ?? "";
            $other_data->is_detailbtn_form = $moduleData->is_detailbtn_form ?? "0";
            $other_data->activity_tabstatus_code = ''; //@gunjan@09102024 - get color against question
            
            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> ["forms"=>$data,"other_data"=>$other_data],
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

    public function secondaryclosureAuditList_get()
    {
        /*
            - @kiran@31-10-2023
            - List main-audits belongs to secondaryform assigned to login user
        */
        try {
            
            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_status = $this->input->get("filter_status");//1 Pending 2 Completed

            $param_req = ['module_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $headers = $this->input->request_headers();
            // $filter_json = json_decode($headers['filter_json']);
            $filter_json = json_decode(getHeaderDataByName("filter_json")); //@mitesh@30012026#headernamechangephpfpm

            $pagelimit = 10;
            $arg = (object) array(
                "user_id"=>$user_id,
                "module_id"=>$module_id,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_status"=>$filter_status,
                "filter_json"=>$filter_json
            );
            $audits = $this->Form_task_model->secondaryFormclosureMainAuditsApi($arg);
            if(!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $data = [];

            $infraLabel = $this->Form_audit_model->getInfraLabels($decodedToken->company_id,"resource");

            foreach($audits as $audit):
                //@kiran@26122023-Process-categorization
                $argpr = array("fvf_main_form_id"=>$audit->fvf_main_form_id,"fvf_main_audit_id"=>$audit->fvf_main_audit_id,"process_cate_auditcolor"=>$audit->process_cate_auditcolor);
                $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                //End-process-categorization

                //@kiran@03012024-Activity main-answer
                $argans = (object)array(
                    "fvf_main_audit_id"=>$audit->fvf_main_audit_id,
                    "fvf_form_main_question"=>$audit->fvf_form_main_question,
                    "sku_id"=>$audit->sku_id,
                    "resource_id"=>$audit->resource_id,
                    "area_id"=> $audit->area_id,//@kiran@22072025#areainActivityTTm
                    "module_id" => $module_id, //@kiran@22072025#areainActivityTTm
                    "is_display_resource"=>$audit->is_display_resource,
                    "resource_label"=>$infraLabel->resource,
                    "sku_label"=>$audit->sku_question,
                    "created_at"=>$audit->created_at, //@kiran@09062025#imageinactivity,
                    "screen_name"=>'secondary'//@mitesh@26052026#ShowSelectedQuestionAnsersOnTTMSecondaryFormList
                );
                $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                $audit->resource_name = $auditansData->resource_name;
                $audit->resource_label = $auditansData->resource_label;
                $audit->sku_name = $auditansData->sku_name;
                $audit->sku_label = $auditansData->sku_label;
                $audit->answer = $auditansData->answer;
                //End@kiran@03012024
                $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                
                // @gunjan@02092024 - proxy date based on is_fvf_main_proxydate
                $proxyDate = '';
                if ($audit->proxy_date) {
                    if ($audit->is_fvf_main_proxydate == 1) {
                        $audit->proxyDate = date('M-Y', strtotime($audit->proxy_date));
                    } elseif ($audit->is_fvf_main_proxydate == 2 || $audit->is_fvf_main_proxydate == 0) {
                        $audit->proxyDate = date('d/m/Y', strtotime($audit->proxy_date));
                    }
                }
                //@end

                //@gunjan@30102024 - Checksheet Masking
                //Get questions Answers 
                $question_ids = [];
                array_push($question_ids, $audit->is_checksheet_question);
                array_push($question_ids, $audit->fvf_form_main_image_question);
                $question_ids = implode(',', array_filter($question_ids));
                $questionAnswerAr = [];
                if ($question_ids) :
                    $questionAnswerAr = $this->db->query("SELECT fvf_main_field_id,answer, answer_image FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$audit->fvf_main_audit_id} AND fvf_main_field_id IN ({$question_ids})")->result();
                endif;
                //End
                //Checksheet-Name dynamic
                if ($audit->is_checksheet_display_type == 2 && $audit->checksheet_masking_name) :
                    $audit->fvf_main_form_name = $audit->checksheet_masking_name;
                endif;
                if ($audit->is_checksheet_display_type == 3 && $audit->is_checksheet_question) :
                    $is_checksheet_question = $audit->is_checksheet_question;
                    $mainansData = array_reduce($questionAnswerAr, function ($carry, $item) use ($is_checksheet_question) {
                        if ($item->fvf_main_field_id == $is_checksheet_question) {
                            return $item;
                        }
                        return $carry;
                    }, null);
                    $audit->fvf_main_form_name = $mainansData->answer ?? $audit->fvf_main_form_name;
                endif;
                //End checksheet-name
                //@end

                //@kiran@07012026#ttmsecondarytabformbutton
                $this->load->model('v3/Dynamic_label_model');
                $showNextSecondaryTtmCard = $this->Dynamic_label_model->getDynamicSingleLabel((object)array('label_slug'=>'show_nextsecondary_ttmcard','module_id'=>$module_id,'is_web'=>1));
                if($showNextSecondaryTtmCard){
                    $args = array('fvf_main_form_id'=>$audit->fvf_main_form_id,'fvf_main_audit_id'=>$audit->fvf_main_audit_id,'user_id' => $user_id);
                    $secondaryFormData = $this->Form_task_model->getNextSecondaryFormName($args);
                    if($secondaryFormData){
                        $secondaryFormData->linked_mainaudit_id = $audit->fvf_main_audit_id;
                        $secondaryFormData->linked_main_form = $audit->fvf_main_form_id;
                        $secondaryFormData->fvf_section_id = NULL;

                        //@kiran@20012026#sectionwiseusersecondaryform - Show section wise audit if draft save
                        if($secondaryFormData->fvf_main_audit_id && $secondaryFormData->is_draft_save == 1){
                            $secondaryFormData->is_section_wise_audit = "1";
                            $secondaryFormData->is_section_show = "1";
                        }
                        //@end

                        if($secondaryFormData->is_section_wise_audit == 1 && $secondaryFormData->is_section_show != 1){
                            //@kiran@19012026#sectionwiseusersecondaryform - Find section ID based on user assigned section and check only if is section show is not enabled
                            $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$secondaryFormData->form_id,"user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id ?? ""));
                            if($sectionData){
                                $secondaryFormData->fvf_section_id = $sectionData->fvf_section_id;
                            }
                            //@end@kiran
                        }
                        $audit->secondaryFormData = $secondaryFormData;
                        $audit->secondaryFormData->labelData = $showNextSecondaryTtmCard;
                    }
                }
                //end@kiran

                $data[] = $audit;
            endforeach;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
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

    public function secondaryFormsClosure_get($fvf_main_audit_id)
    {
        /*
            - @kiran@31-10-2023
            - List secondaryforms belongs to main-audit
        */
        try {
            
            $user_id = $this->input->get("user_id");
            $fvf_main_form_id = $this->input->get("fvf_main_form_id");
            $filter_status = $this->input->get("filter_status");//1 Pending 2 Completed

            $param_req = ['user_id','fvf_main_form_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $arg = (object) array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id,"user_id"=>$user_id,"filter_status"=>$filter_status);
            if($filter_status == 2){
                //@kiran@15102025 - Retrigger secondary based on resubmission flag
                $secondforms = $this->Form_task_model->getSecondaryFormsListCompletedApi($arg);
            }else{
                $secondforms = $this->Form_task_model->getSecondaryFormsListApi($arg);
            }
            if(!$secondforms):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];
            foreach($secondforms as $secondForm):
                
                if(!$secondForm->linked_mainaudit_id):
                    $secondForm->linked_mainaudit_id = $fvf_main_audit_id;
                endif;
                
                //@gunjan@10102024 - get color against question
                    $this->load->model('v3/Form_audit_model');
                    $getQuestionColor = $this->Form_audit_model->getQuestionColor($secondForm->fvf_main_audit_id);
                    $secondForm->activity_tabstatus_code = $getQuestionColor->color_code ?? '';
                //@end

                $secondForm->lastAuditData = (object)[];
                $statusData = $this->Sitefunction->fetchData('form_via_form_ifblock_status',['audit_id'=>$fvf_main_audit_id,'form_id'=>$secondForm->fvf_main_form_id])[0] ?? "";

                //@kiran@02122024 - Bug :- A user who is not assigned to a secondary form is able to audit that form via multiple audit in Android and iOS
                if($secondForm->is_allow_multiple_audit == 1 && !empty($secondForm->assigned_users)) {
                    $assigned_users = $statusData->ifblock_users ? $statusData->ifblock_users : $secondForm->assigned_users;
                    $assigned_users_ex = $assigned_users ? array_filter(explode(',',$assigned_users)) : [];
                    if($assigned_users_ex && !in_array($user_id,$assigned_users_ex)){
                        $secondForm->is_allow_multiple_audit = '0'; // Remove multiple audit icon
                    }
                }
                //End

                $secondForm->secondary_audit_status = "1";
                //@kiran@16012026#sectionwiseusersecondaryform - !is_draft_save condition added
                if($secondForm->auditor_id && !$secondForm->is_draft_save):
                    $secondForm->secondary_audit_status = "2";
                    $audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$secondForm->auditor_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $auditQRcode = $this->Form_audit_model->getAuditQRcode($secondForm->fvf_main_audit_id);
                    $secondForm->lastAuditData = (object)array(
                        "audited_by"=>$audited_by,
                        "auditQRcode"=>$auditQRcode,
                        "created_at"=>$secondForm->audit_date,
                        "total_audit"=>(int)$secondForm->total_audit,
                        "fvf_main_audit_id"=>$secondForm->fvf_main_audit_id,
                        "linked_mainaudit_id"=>$secondForm->linked_mainaudit_id
                    );
                    unset($secondForm->fvf_main_audit_id);
                    unset($secondForm->auditor_id);
                    unset($secondForm->audit_date);
                    unset($secondForm->total_audit);

                    $secondForm->fvf_section_id = "";
                    if($secondForm->is_allow_multiple_audit && $secondForm->is_section_wise_audit == 1 && $secondForm->is_section_show != 1){
                        $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$secondForm->fvf_main_form_id,"user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id ?? ""));
                        $secondForm->fvf_section_id = $sectionData->fvf_section_id ?? "";
                    }

                    $data[] = $secondForm;
                    continue;
                endif;

                //@kiran@20012026#sectionwiseusersecondaryform - Show section wise audit if draft save
                if($secondForm->fvf_main_audit_id && $secondForm->is_draft_save == 1){
                    $secondForm->is_section_wise_audit = "1";
                    $secondForm->is_section_show = "1";
                }
                //@end
                
                //@kiran@18032024#ifblockapproval - Hide form if main-form audit not approved
                if($secondForm->is_approval_required == 1):
                    $linkAudit = $this->Sitefunction->fetchData("form_via_form_main_audits",["fvf_main_audit_id"=>$secondForm->linked_mainaudit_id],"approve_status")[0] ?? false;
                    if($linkAudit && $linkAudit->approve_status != 1):
                        continue; // Remove form form list if main-audit is not approved
                    endif;
                endif;
                //End@kiran@@18032024#ifblockapproval

                $secondForm->fvf_section_id = "";
                if($secondForm->is_section_wise_audit == 1 && $secondForm->is_section_show != 1){
                    $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$secondForm->fvf_main_form_id,"user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id ?? ""));
                    $secondForm->fvf_section_id = $sectionData->fvf_section_id ?? "";
                }

                if($statusData->is_terminate == 1):
                    $secondForm->secondary_audit_status = "3";//Terminated
                    continue;//Remove terminated forms
                elseif($statusData->ifblock_users):
                    $ifblock_users_ex = $statusData->ifblock_users ? array_filter(explode(',',$statusData->ifblock_users)) : [];
                    $secondForm->secondary_audit_status = in_array($user_id,$ifblock_users_ex) ? "1" : "3";
                elseif($statusData->ifblock_id == 0 && $statusData->is_auditable == 0):
                    $secondForm->secondary_audit_status = "3";//Disabled
                endif;

                //Remove disabled forms from list if disabled flag enabled
                if($secondForm->is_hide_disabled_subform == 1 && $secondForm->secondary_audit_status == 3):
                    continue;
                endif;

                //unset($secondForm->fvf_main_audit_id); //@kiran@16012026#sectionwiseusersecondaryform - line commented
                unset($secondForm->auditor_id);
                unset($secondForm->audit_date);
                unset($secondForm->total_audit);
                
                $data[] = $secondForm;

            endforeach;

            if(empty($data)):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $other_data = (object)array();

            //View-detail btn NC-closure screen
            $moduleData = $this->Sitefunction->fetchData("modules",array("module_id"=>$secondforms[0]->module_id),"is_detailbtn_form")[0] ?? "";
            $other_data->is_detailbtn_form = $moduleData->is_detailbtn_form ?? "0";
            $other_data->activity_tabstatus_code = ''; //@gunjan@10102024 - get color against question
            
            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> ["forms"=>$data,"other_data"=>$other_data],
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

    //NC form multiple audits-list api
    public function ncFormaudits_get(){
        try {
            
            $nc_id = $this->input->get("nc_id");
            $param_req = ['user_id','nc_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $this->db->select('a.created_at,a.nc_id,a.fvf_main_form_id,a.nc_audit_id,a.fvf_main_audit_id,CONCAT(u.firstname," ",u.lastname) as audited_by_name,f.fvf_main_form_name');
            $this->db->from('form_via_form_main_audits a');
            $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id', 'left');
            $this->db->join('users u', 'a.user_id = u.user_id', 'left');
            $this->db->where('a.nc_id', $nc_id);
            $query = $this->db->get();
            if (!$query->num_rows() > 0):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $result = $query->result();
            
            $data = [];
            foreach($result as $row):
                $row->auditQRcode = $this->Form_audit_model->getAuditQRcode($row->fvf_main_audit_id);
                $data[] = $row;
            endforeach;

            $response = [
                'status' => 'success',
                'message' => 'NC-audit listed successfully',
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

    //@kiran@27122023 - Display Pending task count api for app
    public function taskCountApi_get()
    {
        try {
            
            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $count_type = $this->input->get("count_type");

            $param_req = ['module_id', 'user_id', 'count_type'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            /*$decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;*/

            $taskCount = "0";
            if($count_type == 'task_count'):
                
                $arg = (object) array("user_id"=>$user_id,"module_id"=>$module_id);

                //@kiran@05092024#showsecondarycount
                $checkNCaudiTab = $this->db->query("SELECT `nd`.`label_slug` FROM `new_dynamic_label` `nd` LEFT JOIN `new_dynamic_label_modulwise` `ndm` ON `ndm`.`dynamic_label_id` = `nd`.`id` AND `module_id` = {$module_id} WHERE (`ndm`.`module_id` = {$module_id} OR `ndm`.`module_id` IS NULL) AND `nd`.`label_type` = 2 AND (`ndm`.`is_column_display` = 1 OR `ndm`.`is_column_display` IS NULL OR `nd`.`is_on_off` =0) AND nd.label_slug = 'tab_nc_audit' ORDER BY `nd`.`created_at` DESC LIMIT 1")->row();
                $is_ncaudit_tab = $checkNCaudiTab && $checkNCaudiTab->label_slug ? 1 : 0;
                $arg->is_ncaudit_tab = $is_ncaudit_tab;
                //End@kiran

                $taskCount = $this->Form_task_model->getCountsApi($arg);

                //@kiran@05092024#showsecondarycount - Feature - Task to me count be shown of secondary form in Side Bar
                $arg = (object) array("user_id"=>$user_id,"module_id"=>$module_id);
                $secondaryMainAuditCount = $this->Form_task_model->getSecondaryCountsApi($arg);
                $taskCount = (string)((int)$taskCount + (int)$secondaryMainAuditCount);
                //End@kiran

            endif;

            $countData = (object)array(
                "pending_task"=>$taskCount
            );

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $countData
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

    function getLineList_get(){
        try {
            $module_id = $this->input->get("module_id");
            $area_id = $this->input->get("area_id");
            if($area_id){
                $lineData = "SELECT l.* FROM `lines` l JOIN departments d ON d.department_id = l.department_id WHERE FIND_IN_SET($module_id,d.area_modules) > 0 AND d.department_id = $area_id AND l.status = 0 AND d.deleted_at = '0000-00-00 00:00:00' AND l.deleted_at = '0000-00-00 00:00:00' ;";
            }else{
                $lineData = "SELECT l.* FROM `lines` l JOIN departments d ON d.department_id = l.department_id WHERE FIND_IN_SET($module_id,d.area_modules) > 0 AND l.status = 0 AND d.deleted_at = '0000-00-00 00:00:00' AND l.deleted_at = '0000-00-00 00:00:00' ;";
            }
            $result = $this->db->query($lineData);
            $linesData = $result->result_array();
            
            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $linesData
            ];
            $this->response($response, 200);
        }
        catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    function getAreaList_get(){
        try {
            $module_id = $this->input->get("module_id");
            $areaData = "SELECT * FROM `departments` WHERE FIND_IN_SET($module_id,area_modules) > 0 AND deleted_at = '0000-00-00 00:00:00' ;";
            $result = $this->db->query($areaData);
            $areasData = $result->result_array();
            
            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $areasData
            ];
            $this->response($response, 200);
        }
        catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
}
?>