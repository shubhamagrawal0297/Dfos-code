<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class FormApprovalControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
    }
    /*
    - List main-Audits for approval
    - User_id in approvers or user_id belongs to that area
    */
    public function auditsApproval_get()
    {
    	try {

            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_status = $this->input->get("filter_status");//0:Pending 1:Approved 2:Rejected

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

            if($decodedToken->user_type !='Approver'):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $headers = $this->input->request_headers();
            $filter_json = json_decode(getHeaderDataByName("filter_json")); //@kiran@06022026#headernamechangephpfpm

            $pagelimit = 10;
            $arg = (object) array(
                "user_id"=>$user_id,
                "module_id"=>$module_id,
                "decodedToken"=>$decodedToken,
                "filter_status"=>$filter_status,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_json"=>$filter_json
            );
            
            $audits = $this->Form_audit_model->auditsApprovalList($arg);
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
                $argans = (object)array(
                    "fvf_main_audit_id"=>$audit->fvf_main_audit_id,"fvf_form_main_question"=>$audit->fvf_form_main_question,"sku_id"=>$audit->sku_id,"resource_id"=>$audit->resource_id,"is_display_resource"=>$audit->is_display_resource,"resource_label"=>$infraLabel->resource,
                    "sku_label"=>$audit->sku_question,
                    "area_id"=> $audit->area_id,//@kiran@22072025#areainActivityTTm
                    "module_id" => $module_id, //@kiran@22072025#areainActivityTTm
                    "created_at"=>$audit->audit_date //@kiran@09062025#imageinactivity
                );
                $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                $audit->resource_name = $auditansData->resource_name;
                $audit->resource_label = $auditansData->resource_label;
                $audit->sku_name = $auditansData->sku_name;
                $audit->sku_label = $auditansData->sku_label;
                $audit->answer = $auditansData->answer;
                $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                //End@kiran@03012024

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

                //@kiran@06032024#sequenceapproval-Sequence approval check
                if($audit->approval_type == 3){
                    $sequenceAprData = $this->Sitefunction->fetchData("form_via_form_main_audit_approvers", array("audit_id" => $audit->fvf_main_audit_id, "approver_id" => $user_id))[0] ?? false;
                    if ($sequenceAprData) {
                        $audit->approve_status_name = ($sequenceAprData->approve_status == 1) ? 'Approved' : (($sequenceAprData->approve_status == 2) ? 'Rejected' : '');
                        $audit->approve_status = $sequenceAprData->approve_status;
                        $audit->approved_by = $decodedToken->firstname." ".$decodedToken->lastname;
                        $audit->approve_date = date('Y-m-d', strtotime($sequenceAprData->created_at));
                        $audit->approver_remark = $sequenceAprData->approver_remark;
                    }
                }
                // End

                $audit->adata =  base64_encode(json_encode($audit,true));
                $data[] = $audit;
            endforeach;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Audit Approvals Listed successfully',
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

    public function ncApprovals_get()
    {
        try {

            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_status = $this->input->get("filter_status");//0:Pending 1:Approved 2:Rejected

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
                "decodedToken"=>$decodedToken,
                "filter_status"=>$filter_status,
                "offset"=>$offset,
                "pagelimit"=>$pagelimit,
                "filter_json"=>$filter_json
            );
            $this->load->model('v3/Form_task_model');
            $audits = $this->Form_task_model->ncAuditApprovalList($arg);//print_r($audits);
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
                $argans = (object)array("fvf_main_audit_id"=>$audit->fvf_main_audit_id,"fvf_form_main_question"=>$audit->fvf_form_main_question,"sku_id"=>$audit->sku_id,"resource_id"=>$audit->resource_id,"is_display_resource"=>$audit->is_display_resource,
                "area_id"=> $audit->area_id,//@kiran@22072025#areainActivityTTm
                "module_id" => $module_id, //@kiran@22072025#areainActivityTTm
                "resource_label"=>$infraLabel->resource,"sku_label"=>$audit->sku_question);
                $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                $audit->resource_name = $auditansData->resource_name;
                $audit->resource_label = $auditansData->resource_label;
                $audit->sku_name = $auditansData->sku_name;
                $audit->sku_label = $auditansData->sku_label;
                $audit->answer = $auditansData->answer;
                $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                //End@kiran@03012024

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
                'message' => 'NC Approvals Listed successfully',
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

    public function materialQtyApprovals_get()
    {
        try {

            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_status = $this->input->get("filter_status");//0:Pending 1:Approved 2:Rejected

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
            $arg = (object) array("user_id"=>$user_id,"module_id"=>$module_id,"decodedToken"=>$decodedToken,"filter_status"=>$filter_status,"offset"=>$offset,"pagelimit"=>$pagelimit);
            $audits = $this->Form_audit_model->materialQtyApprovalList($arg);
            if(!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];
            foreach($audits as $audit):
                //@kiran@26122023-Process-categorization
                $audit->process_cate_auditcolor = "";
                $argpr = array("fvf_main_form_id"=>$audit->fvf_main_form_id,"fvf_main_audit_id"=>$audit->fvf_main_audit_id);
                $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                //End-process-categorization

                //@kiran@03012024-Activity main-answer
                $audit->resource_name = "";
                $audit->resource_label = "";
                $audit->sku_label = "";
                $audit->sku_name = "";
                $audit->answer = "";
                //End@kiran@03012024
                
                $data[] = $audit;
            endforeach;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Qty Approvals Listed successfully',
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
    
    //@kiran@05032024#sequenceapproval-Multiple (Sequencial) approval hi story api
    public function historyApprovals_get(){
        try {

            $audit_id = $this->input->get("audit_id");
            $user_id = $this->input->get("user_id");

            $param_req = ['audit_id', 'user_id'];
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

            $arg = (object) array("user_id"=>$user_id,"audit_id"=>$audit_id);
            $audits = $this->Form_audit_model->getApprovalsHistory($arg);
            if(!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
			
            $data = $audits;

            $response = [
                'status' => 'success',
                'message' => 'History of Approvals Listed successfully',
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
    //@kiran@05032024#sequenceapproval- New api for audit approval store
    public function approvalSubmitNew_post(){
        
        try {
            $user_id = $this->input->post("user_id");
            $approve_status = $this->input->post("approve_status");// 1 : approved,2 : rejected
            $approver_remark = $this->input->post("approver_remark");
            $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
            $isBotMendatory = $this->input->post("isBotMendatory"); // 1 // @maulik@07052025 #isBotMendatory  add new parameter
            
            $param_req = ['fvf_main_audit_id', 'user_id','approve_status'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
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

            // Check if audit IDs contain comma
            if (strpos($fvf_main_audit_id, ',') !== false) {
                $auditIds = explode(',', $fvf_main_audit_id);
                foreach ($auditIds as $auditId) {
                    $auditdata = $this->Sitefunction->fetchData("form_via_form_main_audits",["fvf_main_audit_id" => $auditId], 'fvf_main_form_id,module_id,approval_type')[0] ?? false;
                    if($auditdata->approval_type == 3){//Sequencial approval
                        $sequenceApprove = array(
                            "audit_id"=>$auditId,
                            "approve_status"=>$approve_status,
                            "approver_remark"=>$approver_remark,
                            "approver_id"=>$user_id,
                            "created_at"=>CURRENT_DATETIME,
                            "updated_at"=>CURRENT_DATETIME
                        );
                        $this->Sitefunction->insertData("form_via_form_main_audit_approvers",$sequenceApprove);

                        //@kiran@05032024-Match count of approval if it match then store final approval in audit table
                        $is_approvestore = 0;
                        $approveCheckQuery = "
                            SELECT COUNT(id) AS approval_count FROM form_via_form_main_approvers 
                            WHERE form_id = ? AND deleted_at = '0000-00-00 00:00:00'
                            UNION ALL 
                            SELECT COUNT(id) AS approval_count FROM form_via_form_main_audit_approvers 
                            WHERE audit_id = ?
                        ";
                        $approveCheck = $this->db->query($approveCheckQuery, [$auditdata->fvf_main_form_id, $auditId])->result();
                        if (!empty($approveCheck) && isset($approveCheck[0]->approval_count, $approveCheck[1]->approval_count) &&
                            $approveCheck[0]->approval_count == $approveCheck[1]->approval_count) {
                            $is_approvestore = 1;
                        }
                        
                        //@kiran@12032024#sequenceapproval - Consider audit status as rejected if rejected by any level of approver
                        if($approve_status == 2):
                            $is_approvestore = 1;//Audit Rejected
                        endif;
                        //End

                        if($is_approvestore):
                            $audit_approve = array(
                                "approve_status" => $approve_status,
                                "approver_remark" => $approver_remark,
                                "approver_id" => $user_id,
                                "approved_at" => CURRENT_DATETIME
                            );

                            //@kiran@06062025#allowauditresubmit - 386658 - Allow edit answer based on approval status (Audit level) Show re-submit button in activity list screen in case of audit approval marked as status"Reject"
                            if($approve_status == 2){//Rejected
                                $audit_approve["enable_audit_resubmission"] = 1; // This column displays a re-submit button in the activity list
                            }
                            //end
                            
                            $up_res = $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $auditId, $audit_approve);
                        endif;
                        //End
                    }else{
                        $audit_approve = array(
                            "approve_status"=>$approve_status,
                            "approver_remark"=>$approver_remark,
                            "approver_id"=>$user_id,
                            "approved_at"=>CURRENT_DATETIME
                        );

                        //@kiran@06062025#allowauditresubmit - 386658 - Allow edit answer based on approval status (Audit level) Show re-submit button in activity list screen in case of audit approval marked as status"Reject"
                        if($approve_status == 2){//Rejected
                            $audit_approve["enable_audit_resubmission"] = 1; // This column displays a re-submit button in the activity list
                        }
                        //end
                        
                        $up_res = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$auditId,$audit_approve);
                    }
                }
            } else {
                // Single audit ID
                $auditdata = $this->Sitefunction->fetchData("form_via_form_main_audits",["fvf_main_audit_id" => $fvf_main_audit_id], 'fvf_main_form_id,module_id,approval_type')[0] ?? false;
                if($auditdata->approval_type == 3){//Sequencial approval
                    $sequenceApprove = array(
                        "audit_id"=>$fvf_main_audit_id,
                        "approve_status"=>$approve_status,
                        "approver_remark"=>$approver_remark,
                        "approver_id"=>$user_id,
                        "created_at"=>CURRENT_DATETIME,
                        "updated_at"=>CURRENT_DATETIME
                    );
                    $this->Sitefunction->insertData("form_via_form_main_audit_approvers",$sequenceApprove);

                    //@kiran@05032024-Match count of approval if it match then store final approval in audit table
                    $is_approvestore = 0;
                    $approveCheckQuery = "
                        SELECT COUNT(id) AS approval_count FROM form_via_form_main_approvers 
                        WHERE form_id = ? AND deleted_at = '0000-00-00 00:00:00'
                        UNION ALL 
                        SELECT COUNT(id) AS approval_count FROM form_via_form_main_audit_approvers 
                        WHERE audit_id = ?
                    ";
                    $approveCheck = $this->db->query($approveCheckQuery, [$auditdata->fvf_main_form_id, $fvf_main_audit_id])->result();
                    if (!empty($approveCheck) && isset($approveCheck[0]->approval_count, $approveCheck[1]->approval_count) &&
                        $approveCheck[0]->approval_count == $approveCheck[1]->approval_count) {
                        $is_approvestore = 1;
                    }
                    
                    //@kiran@12032024#sequenceapproval - Consider audit status as rejected if rejected by any level of approver
                    if($approve_status == 2):
                        $is_approvestore = 1;//Audit Rejected
                    endif;
                    //End

                    if($is_approvestore):
                        $audit_approve = array(
                            "approve_status" => $approve_status,
                            "approver_remark" => $approver_remark,
                            "approver_id" => $user_id,
                            "approved_at" => CURRENT_DATETIME
                        );

                        //@kiran@06062025#allowauditresubmit - 386658 - Allow edit answer based on approval status (Audit level) Show re-submit button in activity list screen in case of audit approval marked as status"Reject"
                        if($approve_status == 2){//Rejected
                            $audit_approve["enable_audit_resubmission"] = 1; // This column displays a re-submit button in the activity list
                        }
                        //end
                        
                        $up_res = $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $fvf_main_audit_id, $audit_approve);
                    endif;
                    //End
                }else{
                    $audit_approve = array(
                        "approve_status"=>$approve_status,
                        "approver_remark"=>$approver_remark,
                        "approver_id"=>$user_id,
                        "approved_at"=>CURRENT_DATETIME
                    );

                    //@kiran@06062025#allowauditresubmit - 386658 - Allow edit answer based on approval status (Audit level) Show re-submit button in activity list screen in case of audit approval marked as status"Reject"
                    if($approve_status == 2){//Rejected
                        $audit_approve["enable_audit_resubmission"] = 1; // This column displays a re-submit button in the activity list
                    }
                    //end
                    
                    $up_res = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$audit_approve);
                }
            }

            
            // @maulik@07052025 #isBotMendatory if found empty then bot will call else not call
            if (empty($isBotMendatory)) {
                //@kiran@11072024#botforbuttonNew - Button BOT on Audit approval
                $this->load->model("v3/BotModel");
                $btnlocationID = $approve_status == 1 ? 6 : 7; // 8 as Approved Bot , 9 : Rejected bot
                $findBot = $this->Sitefunction->fetchData("modules_url",["module_id"=>$auditdata->module_id,"button_url_type"=>'3',"is_button_location"=>$btnlocationID])[0] ?? false;
                if($findBot):
                    if (strpos($fvf_main_audit_id, ',') !== false) {
                        $auditIds = explode(',', $fvf_main_audit_id);
                        foreach ($auditIds as $auditId) {
                            $argb = array("form_id"=>$auditdata->fvf_main_form_id,"audit_id"=>$auditId,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                            $this->BotModel->dynamicButtonBotApi($argb);
                        }
                    } else {
                        $fvf_main_audit_id = $fvf_main_audit_id;
                        $argb = array("form_id"=>$auditdata->fvf_main_form_id,"audit_id"=>$fvf_main_audit_id,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                        $this->BotModel->dynamicButtonBotApi($argb);
                    }
                endif;
                //End
            }
            // end

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/api/v3/formviaform/FormApprovalControllerApi.php > approvalSubmitNew_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            $approve_status_name  = $approve_status == 1 ? "Approved" : "Rejected";
            $response = [
                'status' => 'success',
                'message' => 'Audit '.$approve_status_name.' successfully',
                'Root'=> (object)array()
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

    //@kiran@05032024#sequenceapproval- New api for audit approval store
    // public function approvalSubmitNew_post(){
        
    //     try {
    //         $user_id = $this->input->post("user_id");
    //         $approve_status = $this->input->post("approve_status");// 1 : approved,2 : rejected
    //         $approver_remark = $this->input->post("approver_remark");
    //         $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

    //         $param_req = ['fvf_main_audit_id', 'user_id','approve_status'];
    //         $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
    //         if ($param_error):
    //             $this->response($param_error, 403);
    //         endif;

    //         $decodedToken = $this->authorizationcheck->checkAuthorization();
    //         if (!$decodedToken):
    //             $response = [
    //                 'status' => 'invalid',
    //                 'message' => SESSION_EXPIRE_MSG
    //             ];
    //             $this->response($response, 403);
    //         endif;

    //         $auditdata = $this->Sitefunction->fetchData("form_via_form_main_audits",["fvf_main_audit_id" => $fvf_main_audit_id], 'fvf_main_form_id,module_id,approval_type')[0] ?? false;
    //         if($auditdata->approval_type == 3){//Sequencial approval
    //             $sequenceApprove = array(
    //                 "audit_id"=>$fvf_main_audit_id,
    //                 "approve_status"=>$approve_status,
    //                 "approver_remark"=>$approver_remark,
    //                 "approver_id"=>$user_id,
    //                 "created_at"=>CURRENT_DATETIME,
    //                 "updated_at"=>CURRENT_DATETIME
    //             );
    //             $this->Sitefunction->insertData("form_via_form_main_audit_approvers",$sequenceApprove);

    //             //@kiran@05032024-Match count of approval if it match then store final approval in audit table
    //             $is_approvestore = 0;
    //             $approveCheckQuery = "
    //                 SELECT COUNT(id) AS approval_count FROM form_via_form_main_approvers 
    //                 WHERE form_id = ? AND deleted_at = '0000-00-00 00:00:00'
    //                 UNION ALL 
    //                 SELECT COUNT(id) AS approval_count FROM form_via_form_main_audit_approvers 
    //                 WHERE audit_id = ?
    //             ";
    //             $approveCheck = $this->db->query($approveCheckQuery, [$auditdata->fvf_main_form_id, $fvf_main_audit_id])->result();
    //             if (!empty($approveCheck) && isset($approveCheck[0]->approval_count, $approveCheck[1]->approval_count) &&
    //                 $approveCheck[0]->approval_count == $approveCheck[1]->approval_count) {
    //                 $is_approvestore = 1;
    //             }
                
    //             //@kiran@12032024#sequenceapproval - Consider audit status as rejected if rejected by any level of approver
    //             if($approve_status == 2):
    //                 $is_approvestore = 1;//Audit Rejected
    //             endif;
    //             //End

    //             if($is_approvestore):
    //                 $audit_approve = array(
    //                     "approve_status" => $approve_status,
    //                     "approver_remark" => $approver_remark,
    //                     "approver_id" => $user_id,
    //                     "approved_at" => CURRENT_DATETIME
    //                 );
    //                 $up_res = $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $fvf_main_audit_id, $audit_approve);
    //             endif;
    //             //End
    //         }else{
    //             $audit_approve = array(
    //                 "approve_status"=>$approve_status,
    //                 "approver_remark"=>$approver_remark,
    //                 "approver_id"=>$user_id,
    //                 "approved_at"=>CURRENT_DATETIME
    //             );
    //             $up_res = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$audit_approve);
    //         }

    //         //@kiran@11072024#botforbuttonNew - Button BOT on Audit approval
    //         $this->load->model("v3/BotModel");
    //         $btnlocationID = $approve_status == 1 ? 6 : 7; // 8 as Approved Bot , 9 : Rejected bot
    //         $findBot = $this->Sitefunction->fetchData("modules_url",["module_id"=>$auditdata->module_id,"button_url_type"=>'3',"is_button_location"=>$btnlocationID])[0] ?? false;
    //         if($findBot):
    //             $argb = array("form_id"=>$auditdata->fvf_main_form_id,"audit_id"=>$fvf_main_audit_id,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
    //             $this->BotModel->dynamicButtonBotApi($argb);
    //         endif;
    //         //End
            
    //         $approve_status_name  = $approve_status == 1 ? "Approved" : "Rejected";
    //         $response = [
    //             'status' => 'success',
    //             'message' => 'Audit '.$approve_status_name.' successfully',
    //             'Root'=> (object)array()
    //         ];
    //         $this->response($response, 200);

    //     }catch (Exception $e) {
    //         $response = [
    //             'status' => 'error',
    //             'message' => $e->getMessage()
    //         ];
    //         $this->response($response, 400);
    //     }
    // }
    
}
?>