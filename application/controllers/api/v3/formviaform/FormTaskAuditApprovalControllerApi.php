<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class FormTaskAuditApprovalControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_task_model');
        $this->load->model('v3/Form_audit_model');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('v3/FormViaFormAuditApprovalModel');
    }
    
    
    public function allAuditNCList_get()
    {

        /*
            - @gunjan@01-07-2023
            - List all main-audits which has NC  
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
            $filter_json = json_decode(getHeaderDataByName("filter_json")); //@kiran@06022026#headernamechangephpfpm
            $general_search = trim((string) getHeaderDataByName("general_search")); //@mitesh@20072026#TTM_Search - Read TTM listing quick search from X-General-Search header

            $pagelimit = 10;
            $arg = (object) array(
                "user_id"=>$user_id,
                "module_id"=>$module_id,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_status"=>$filter_status,
                "filter_json"=>$filter_json,
                "general_search"=>$general_search //@mitesh@20072026#TTM_Search - Pass quick search into model arg (AND with filter_json)
            );

            //$audits = $this->FormViaFormAuditApprovalModel->allNcListApi($arg);
            $audits = $this->FormViaFormAuditApprovalModel->allNcListApi($arg);
            
            if(!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record founddd'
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
                $argans = (object)array(
                    "fvf_main_audit_id"=>$audit->fvf_main_audit_id,
                    "fvf_form_main_question"=>$audit->fvf_form_main_question,
                    "sku_id"=>$audit->sku_id,
                    "resource_id"=>$audit->resource_id,
                    "area_id"=> $audit->area_id,//@kiran@22072025#areainActivityTTm
                    "module_id" => $module_id, //@kiran@22072025#areainActivityTTm
                    "is_display_resource"=>$audit->is_display_resource,
                    "resource_label"=>$infraLabel->resource,
                    "sku_label"=>$audit->sku_question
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
                $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                //End@kiran@03012024
                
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
                // 'message' => $e->getMessage()
                'message' =>'ffff'
            ];
            $this->response($response, 400);
        }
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

            $filter_json = json_decode(getHeaderDataByName("filter_json")); //@kiran@06022026#headernamechangephpfpm
            $general_search = trim((string) getHeaderDataByName("general_search")); //@mitesh@20072026#TTM_Search - Read TTM listing quick search from X-General-Search header

            // $pagelimit = 10;
            $pagelimit = $pagelimit  ? $pagelimit  : 10; //Maulik@13062024 changing pagelimit parameter in case of table view
            $arg = (object) array(
                "user_id"=>$user_id,
                'audit_id'=>$audit_id,
                "module_id"=>$module_id,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_status"=>$filter_status,
                "filter_json"=>$filter_json,
                "general_search"=>$general_search //@mitesh@20072026#TTM_Search - Pass quick search into model arg (AND with filter_json)
            );

            if($audit_id)
            {
                $audits = $this->FormViaFormAuditApprovalModel->mainAuditNCListApi($arg);#Only main for audit with Nc details listed here
            }
            // else
            // {
            //     $audits = $this->Form_task_model->auditsNCListApi($arg);
            // }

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
                //if($audit->task_status == 2 && $audit->is_remark_checked == 1 && $audit->fvf_nc_approvers == 1){
                if($audit->task_status == 2 && $audit->is_remark_checked == 1){ //@gunjan@29082024 - removed nc approver check for self nc approve logic 
                    //$audit['show_checkbox'] = 1;
                    $audit->show_checkbox = 1;
                    
                }
                else
                {
                    $audit->show_checkbox = 0;
                }
                //end
                
                if($audit->is_secondary_audit)://Secondary-form
                    $linkForm = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$audit->linked_main_form),"fvf_main_form_name")[0] ?? "";
                    $audit->form_name = $audit->form_name." (".$linkForm->fvf_main_form_name.")";
                endif;

                if($audit->type_flag == 2)://Sub-form
                    $linkForm = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$audit->fvf_main_form_id),"fvf_main_form_name")[0] ?? "";
                    $audit->form_name = $audit->form_name." (".$linkForm->fvf_main_form_name.")";                    
                endif;

                //@kiran@26122023-Process-categorization
                $audit->process_cate_auditcolor = "";
                if($audit->type_flag == 1):
                    $argpr = array("fvf_main_form_id"=>$audit->fvf_main_form_id,"fvf_main_audit_id"=>$audit->audit_id);
                    $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                endif;
                if($audit->type_flag == 2):
                    $argpr = array("fvf_main_form_id"=>$audit->linked_main_form,"fvf_main_audit_id"=>$audit->linked_mainaudit_id);
                    $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                endif;
                //End-process-categorization

                //@kiran@03012024-Activity main-answer
                $audit->resource_name = "";
                $audit->sku_name = "";
                $audit->answer = $audit->answer ? $audit->answer : ""; //@kiran@25062024 - Pass answer in nc list;
                $audit->resource_label = "";
                $audit->sku_label = "";
                if($audit->type_flag == 1):
                    $argans = (object)array("fvf_main_audit_id"=>$audit->audit_id,"fvf_form_main_question"=>$audit->fvf_form_main_question,"sku_id"=>$audit->sku_id,"resource_id"=>$audit->resource_id,"is_display_resource"=>$audit->is_display_resource,"resource_label"=>$infraLabel->resource,"sku_label"=>$audit->sku_question,"sku_label"=>$audit->sku_question);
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
                $audit->is_closureform_pending = 0; //Completed or not available NC form 
                if ($audit->nc_form_id):
                    $ncFormData = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $audit->nc_form_id,"deleted_at"=>"0000-00-00 00:00:00"), "fvf_main_form_name,is_allow_multiple_audit")[0] ?? "";
                    if($ncFormData):
                        $audit->is_closureform_pending = $ncFormData->is_allow_multiple_audit == 1 ? 1 : (($audit->task_status == 0 || $audit->task_status == 1) ? 1 : 0);
                    endif;
                endif;
                //end@kiran@24062024 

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

    public function allAuditNCListNew_get()
    {
        /*
            - @gunjan@01-07-2023
            - List all main-audits which has NC  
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
            //$filter_json = json_decode($headers['filter_json']);
            $filter_json = json_decode(getHeaderDataByName("filter_json")); //@mitesh@30012026#headernamechangephpfpm
            $general_search = trim((string) getHeaderDataByName("general_search")); //@mitesh@20072026#TTM_Search - Read TTM listing quick search from X-General-Search header

            $pagelimit = 10;
            $arg = (object) array(
                "user_id"=>$user_id,
                "module_id"=>$module_id,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_status"=>$filter_status,
                "filter_json"=>$filter_json,
                "general_search"=>$general_search //@mitesh@20072026#TTM_Search - Pass quick search into model arg (AND with filter_json)
            );

            //$audits = $this->FormViaFormAuditApprovalModel->allNcListApi($arg);
            $audits = $this->FormViaFormAuditApprovalModel->allNcListApi($arg);
            echo "<pre>";
            print_r($audits);
            echo "</pre>";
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
                // $audit->process_cate_auditcolor = "";
                // $argpr = array("fvf_main_form_id"=>$audit->fvf_main_form_id,"fvf_main_audit_id"=>$audit->fvf_main_audit_id);
                // $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                //End-process-categorization

                //@kiran@03012024-Activity main-answer
                // $argans = (object)array(
                //     "fvf_main_audit_id"=>$audit->fvf_main_audit_id,
                //     "fvf_form_main_question"=>$audit->fvf_form_main_question,
                //     "sku_id"=>$audit->sku_id,
                //     "resource_id"=>$audit->resource_id,
                //     "is_display_resource"=>$audit->is_display_resource,
                //     "resource_label"=>$infraLabel->resource,
                //     "sku_label"=>$audit->sku_question
                // );
                
                // $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                // $audit->resource_name = $auditansData->resource_name;
                // $audit->resource_label = $auditansData->resource_label;
                // $audit->sku_name = $auditansData->sku_name;
                // $audit->sku_label = $auditansData->sku_label;
                // $audit->answer = $auditansData->answer;
                //End@kiran@03012024
                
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


    /* NC approval */
    public function formviaformApproveAudit_post()
    {
        $user_id = $this->input->post("user_id");
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $sentForApproval = $this->input->post("sentForApproval");
        
        if(!$user_id || !$fvf_main_ans_id){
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
        //@gunjan@16072024# Update Sent for approval status in answers table while checking sentForApproval flag
        foreach ($fvf_main_ans_ids as $fvf_main_ans_id) {
            $updateAuditStatus = array("is_remark_checked" => $sentForApproval);
            $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$updateAuditStatus);

            $auditIdQueue = $this->Sitefunction->getAuditId($fvf_main_ans_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v3/formviaform/FormTaskAuditApprovalControllerApi.php > formviaformApproveAudit_post');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
        }

        //@kiran@07082024#botforbuttonNew - Feature - BOT API for NC send for approval - Admin & API 
        $this->load->model("v3/BotModel");
        if($fvf_main_ans_ids[0]):
            $answer_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",["fvf_main_ans_id"=>$fvf_main_ans_ids[0]],"fvf_main_form_id,fvf_main_audit_id")[0] ?? false;
            if($answer_data):
                $findModuleID = $this->Sitefunction->fetchData("form_via_form_main_forms",["fvf_main_form_id"=>$answer_data->fvf_main_form_id],"module_id")[0] ?? false;
                if($findModuleID):
                    $btnlocationID = 11; //Button Location ID defined in dynamic button add screen
                    $findBot = $this->Sitefunction->fetchData("modules_url",["module_id"=>$findModuleID->module_id,"button_url_type"=>'3',"is_button_location"=>$btnlocationID])[0] ?? false;
                    if($findBot):
                        $argb = array("form_id"=>$answer_data->fvf_main_form_id,"audit_id"=>$answer_data->fvf_main_audit_id,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                        log_message("debug","kiran-sendfor".json_encode($argb));
                        $this->BotModel->dynamicButtonBotApi($argb);
                    endif;
                endif;
            endif;
        endif;
        //End@kiran

        $status = "success";
        $message = "Selected audit successufully updated.";
        $techfiles = (object) array("fvf_main_ans_id"=>$fvf_main_ans_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    /* end Nc approval */
 
}
?>