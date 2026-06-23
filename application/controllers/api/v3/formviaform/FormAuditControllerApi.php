<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class FormAuditControllerApi extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
        $this->load->model('FormViaFormMainModel');
    }

    public function auditList_get()
    {
        try {

            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_search = $this->input->get("filter_search");
            $activity_type = $this->input->get("activity_type");
            $is_totalaudit = $this->input->get("is_totalaudit");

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
            $arg = (object) array("user_id" => $user_id, "module_id" => $module_id, "company_id" => $decodedToken->company_id, "user_role" => $decodedToken->user_role, "filter_search" => $filter_search, "offset" => $offset, "pagelimit" => $pagelimit, "activity_type" => $activity_type);
            $audits = $this->Form_audit_model->auditsListApi($arg);
            if (!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = array();

            $infraLabel = $this->Form_audit_model->getInfraLabels($decodedToken->company_id, "resource");

            foreach ($audits as $audit) {

                // $audit->is_clone_icon = "1";
                // #M0207@maulik@02072024 - hide and show audit clone option in mobile based on is_audit_clone_feature value
                $audit->is_clone_icon = $audit->is_audit_clone_feature;
                // end#M0207@maulik

                $audit->linked_mainaudit_id = $audit->linked_mainaudit_id ? $audit->linked_mainaudit_id : '';

                $audit->auditQRcode = $this->Form_audit_model->getAuditQRcode($audit->fvf_main_audit_id);

                //@kiran@15-6-23 Scoring display issue //@kiran@11062026#activitylistingscore - Use same logic as activity detail obtained score
                $audit->actual_max_score = "";
                if ($audit->is_total_score == 1): //Total score enabled
                    $audit->actual_max_score = 'NA';
                    $scoreSummary = $this->Form_audit_model->getAuditTotalScoreSummary($audit->fvf_main_audit_id, $audit->fvf_main_form_id);
                    if ($scoreSummary['total_score_max'] > 0) {
                        $audit->actual_max_score = $scoreSummary['total_score_obtain'] . '/' . $scoreSummary['total_score_max'];
                    }
                endif;
                //End scoring

                //Get questions Answers 
                $question_ids = [];
                array_push($question_ids, $audit->is_checksheet_question);
                array_push($question_ids, $audit->fvf_form_main_image_question);
                $question_ids = implode(',', array_filter($question_ids));
                $questionAnswerAr = [];
                if ($question_ids):
                    $questionAnswerAr = $this->db->query("SELECT fvf_main_field_id,answer, answer_image FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$audit->fvf_main_audit_id} AND fvf_main_field_id IN ({$question_ids})")->result();
                endif;
                //End

                //@kiran@03012024-Activity main-answer
                $argans = (object) array("fvf_main_audit_id" => $audit->fvf_main_audit_id, "fvf_form_main_question" => $audit->fvf_form_main_question, "sku_id" => $audit->sku_id, "resource_id" => $audit->resource_id, "is_display_resource" => $audit->is_display_resource, "resource_label" => $infraLabel->resource, "sku_label" => $audit->sku_question, "answer_prefix" => $audit->answer_prefix);
                //@kiran@28032024 - Resource from audit list function
                $argans->resource_name = $audit->resource_name;
                $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                $audit->resource_name = $auditansData->resource_name;
                $audit->resource_label = $auditansData->resource_label;
                $audit->sku_name = $auditansData->sku_name;
                $audit->sku_label = $auditansData->sku_label;
                $audit->answer = $auditansData->answer;
                $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                //End@kiran@03012024

                //Checksheet-Name dynamic
                if ($audit->is_checksheet_display_type == 2 && $audit->checksheet_masking_name):
                    $audit->fvf_main_form_name = $audit->checksheet_masking_name;
                endif;
                if ($audit->is_checksheet_display_type == 3 && $audit->is_checksheet_question):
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

                //Image question answer-image
                $audit->fvf_form_main_image_question_image = '';
                if ($audit->fvf_form_main_image_question):
                    $fvf_form_main_image_question = $audit->fvf_form_main_image_question;
                    $mainansData = array_reduce($questionAnswerAr, function ($carry, $item) use ($fvf_form_main_image_question) {
                        if ($item->fvf_main_field_id == $fvf_form_main_image_question) {
                            return $item;
                        }
                        return $carry;
                    }, null);
                    if ($mainansData && $mainansData->answer_image):
                        $audit->fvf_form_main_image_question_image = $this->ImageUpload->getAnswerImageUrl($mainansData->answer_image, $audit->created_at);
                    endif;
                endif;
                //End answer-image

                //Process-categorization
                $audit->process_cate_auditcolor = "";
                if ($activity_type == 1):
                    $argpr = array("fvf_main_form_id" => $audit->fvf_main_form_id, "fvf_main_audit_id" => $audit->fvf_main_audit_id);
                    $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                endif;

                //@kiran@090124-Workflow-status includes task-secondaryform-approval, showing a border color in the activity screen based on the status.
                $audit->audit_workflow_status = 0; // Hide status
                if ($decodedToken->api_version >= 4):
                    $argst = array("fvf_main_audit_id" => $audit->fvf_main_audit_id, "fvf_main_form_id" => $audit->fvf_main_form_id, "approve_status" => $audit->approve_status, "area_id" => $audit->area_id, "approver_users" => $audit->approver_users, "approval_type" => $audit->approval_type);
                    $audit->audit_workflow_status = $this->Form_audit_model->getAuditWorkflowStatusApi($argst);
                endif;
                //End

                //Remove extra parameters
                unset($audit->is_checksheet_question);
                unset($audit->checksheet_masking_name);
                unset($audit->is_checksheet_display_type);
                unset($audit->fvf_form_main_question);
                unset($audit->sku_id);
                unset($audit->resource_id);
                unset($audit->is_draft_save);
                unset($audit->is_display_resource);
                unset($audit->fvf_form_main_image_question);

                $data[] = $audit;
            }

            $data = $audits;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'is_more_data' => $is_more_data,
                'offset' => $offset,
                'Root' => $data
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    //@kiran@28032024#activityadvancedfilter - Due to the filter_json parameter, we have changed the existing API from GET to POST. This API is used in the activity list, draft list, and advanced search.
    public function auditListNew_post()
    {
        try {

            $module_id = $this->input->post("module_id");
            $user_id = $this->input->post("user_id");
            $offset = $this->input->post("offset");
            $filter_search = $this->input->post("filter_search");
            $activity_type = $this->input->post("activity_type");
            $is_totalaudit = $this->input->post("is_totalaudit");
            $filter_json = $this->input->post("filter_json"); //@kiran@28032024#activityadvancedfilter
            $general_search = $this->input->post("general_search");

            $param_req = ['module_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, "POST");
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
            $arg = (object) array("user_id" => $user_id, "module_id" => $module_id, "company_id" => $decodedToken->company_id, "user_role" => $decodedToken->user_role, "filter_search" => $filter_search, "offset" => $offset, "pagelimit" => $pagelimit, "activity_type" => $activity_type, "filter_json" => $filter_json, "general_search" => $general_search ? trim($general_search) : '', "user_admin_modules" => $decodedToken->user_admin_modules, "api_version" => $decodedToken->api_version);
            $audits = $this->Form_audit_model->auditsListApi($arg);
            if (!$audits):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;


            $data = array();

            $infraLabel = $this->Form_audit_model->getInfraLabels($decodedToken->company_id, "resource");

            foreach ($audits as $audit) {

                // $audit->is_clone_icon = "1";
                // #M0207@maulik@02072024 - hide and show audit clone option in mobile based on is_audit_clone_feature value
                $audit->is_clone_icon = $audit->is_audit_clone_feature;
                // end#M0207@maulik

                // @gunjan@13082024 - proxy date based on is_fvf_main_proxydate
                $proxyDate = '';
                if ($audit->proxy_date) {
                    if ($audit->is_fvf_main_proxydate == 1) {
                        $audit->proxyDate = date('M-Y', strtotime($audit->proxy_date));
                    } elseif ($audit->is_fvf_main_proxydate == 2 || $audit->is_fvf_main_proxydate == 0) {
                        $audit->proxyDate = date('d/m/Y', strtotime($audit->proxy_date));
                    }
                }
                //@end

                $audit->linked_mainaudit_id = $audit->linked_mainaudit_id ? $audit->linked_mainaudit_id : '';

                $audit->auditQRcode = $this->Form_audit_model->getAuditQRcode($audit->fvf_main_audit_id);

                //@kiran@15-6-23 Scoring display issue //@kiran@11062026#activitylistingscore - Use same logic as activity detail obtained score
                $audit->actual_max_score = "";
                if ($audit->is_total_score == 1): //Total score enabled
                    $audit->actual_max_score = 'NA';
                    $scoreSummary = $this->Form_audit_model->getAuditTotalScoreSummary($audit->fvf_main_audit_id, $audit->fvf_main_form_id);
                    if ($scoreSummary['total_score_max'] > 0) {
                        $audit->actual_max_score = $scoreSummary['total_score_obtain'] . '/' . $scoreSummary['total_score_max'];
                    }
                endif;
                //End scoring

                //Get questions Answers 
                $question_ids = [];
                array_push($question_ids, $audit->is_checksheet_question);
                array_push($question_ids, $audit->fvf_form_main_image_question);
                $question_ids = implode(',', array_filter($question_ids));
                $questionAnswerAr = [];
                if ($question_ids):
                    $questionAnswerAr = $this->db->query("SELECT fvf_main_field_id,answer, answer_image FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$audit->fvf_main_audit_id} AND fvf_main_field_id IN ({$question_ids})")->result();
                endif;
                //End

                //@kiran@03012024-Activity main-answer
                $argans = (object) array(
                    "fvf_main_audit_id" => $audit->fvf_main_audit_id, 
                    "fvf_form_main_question" => $audit->fvf_form_main_question, 
                    "form_hidden_questions" => $audit->form_hidden_questions, //@mitesh@25092025#HiddenQuestionAnswerInAuditDetailCard
                    "sku_id" => $audit->sku_id, 
                    "resource_id" => $audit->resource_id, 
                    "is_display_resource" => $audit->is_display_resource, 
                    "resource_label" => $infraLabel->resource, 
                    "sku_label" => $audit->sku_question,
                    "area_id"=> $audit->area_id,//@kiran@22072025#areainActivityTTm
                    "module_id" => $module_id, //@kiran@22072025#areainActivityTTm
                    "created_at"=>$audit->created_at, //@kiran@09062025#imageinactivity
                    "screen_name" => "activity", //@kiran@16022026
                );
                //@kiran@28032024 - Resource from audit list function
                $argans->resource_name = $audit->resource_name;
                $argans->answer_prefix = $audit->answer_prefix;
                $auditansData = $this->Form_audit_model->getAuditResourceAnswerApi($argans);
                $audit->resource_name = $auditansData->resource_name;
                $audit->resource_label = $auditansData->resource_label;
                $audit->sku_name = $auditansData->sku_name;
                $audit->sku_label = $auditansData->sku_label;
                $audit->answer = $auditansData->answer;
                $audit->answer_json = $auditansData->answer_json;//@mitesh@31032025#378599 - DisplayPrefixInBold
                //End@kiran@03012024

                //@kiran@06062025#allowauditresubmit - 386658 Only show when login user is auditor and activity type is not a draft
                $audit->enable_audit_resubmission = ($audit->enable_audit_resubmission && $user_id == $audit->user_id && $activity_type != 2) ? $audit->enable_audit_resubmission : 0;
                //end

                //Checksheet-Name dynamic
                if ($audit->is_checksheet_display_type == 2 && $audit->checksheet_masking_name):
                    $audit->fvf_main_form_name = $audit->checksheet_masking_name;
                endif;
                if ($audit->is_checksheet_display_type == 3 && $audit->is_checksheet_question):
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

                //Image question answer-image
                $audit->fvf_form_main_image_question_image = '';
                if ($audit->fvf_form_main_image_question):
                    $fvf_form_main_image_question = $audit->fvf_form_main_image_question;
                    $mainansData = array_reduce($questionAnswerAr, function ($carry, $item) use ($fvf_form_main_image_question) {
                        if ($item->fvf_main_field_id == $fvf_form_main_image_question) {
                            return $item;
                        }
                        return $carry;
                    }, null);
                    if ($mainansData && $mainansData->answer_image):
                        $audit->fvf_form_main_image_question_image = $this->ImageUpload->getAnswerImageUrl($mainansData->answer_image, $audit->created_at);
                    endif;
                endif;
                //End answer-image

                //Process-categorization
                //@kiran@16082024#processcategoryaudit
                //$audit->process_cate_auditcolor = "";//commented kiran
                $audit->process_cate_auditcolor = $audit->process_cate_auditcolor ? $audit->process_cate_auditcolor : "";
                //end@kiran //@kiran@12122024 - !$audit->process_cate_auditcolor
                if ($activity_type == 1 && !$audit->process_cate_auditcolor) :
                    $argpr = array("fvf_main_form_id" => $audit->fvf_main_form_id, "fvf_main_audit_id" => $audit->fvf_main_audit_id);
                    $audit->process_cate_auditcolor = $this->Form_audit_model->processCategorizationApi($argpr);
                endif;

                //@kiran@090124-Workflow-status includes task-secondaryform-approval, showing a border color in the activity screen based on the status.
                /*$audit->audit_workflow_status = 0; // Hide status
                if ($decodedToken->api_version >= 4 && $activity_type != 2):
                    $argst = array("fvf_main_audit_id" => $audit->fvf_main_audit_id, "fvf_main_form_id" => $audit->fvf_main_form_id, "approve_status" => $audit->approve_status, "area_id" => $audit->area_id, "approver_users" => $audit->approver_users, "approval_type" => $audit->approval_type);
                    $audit->audit_workflow_status = $this->Form_audit_model->getAuditWorkflowStatusApi($argst);
                endif;*/ //@kiran@17022026#activityworkflowfilter - code commented because status managed via query

                //@kiran@23022026#activityworkflowfilter - Code added to resolve datatype issue in ios
                $audit->audit_workflow_status = (int)$audit->audit_workflow_status;
                //end@kiran

                //@mitesh@26072024 #saveasdraft - Show is any question level draft in audit for draft list
                if ($decodedToken->api_version >= 7 && $activity_type == 2):
                    $audit->audit_workflow_status = 1; // Pending
                    //Check any draft exits in audit answers table
                    $isDraftQuestion = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", ["fvf_main_audit_id" => $audit->fvf_main_audit_id, "is_draft_answer" => 1], "fvf_main_audit_id")[0] ?? false;
                    if ($isDraftQuestion):
                        $audit->audit_workflow_status = 4;//Saved Draft In answers table - To show status of audit as draf in Blue color
                    endif;
                endif;
                //End
                
                //@kiran@05052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API
                $audit->enable_edit_auditing = $this->shouldAllowAuditEditing($audit,$user_id);

                //@mitesh@17062026#AuditEditLoadPreviousAnswers - Resolve fvf_section_id for activity Edit URL when section-wise audit hides section list (same logic as formlist API)
                $audit->fvf_section_id = ''; //@mitesh@17062026#AuditEditLoadPreviousAnswers - Default empty; only set when formfields URL needs a section id
                if ($audit->is_section_wise_audit == 1 && $audit->is_section_show != 1) { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Match formlist: section id required when section list is not shown
                    $sectionData = $this->FormViaFormMainModel->nextSectionIdApi([ //@mitesh@17062026#AuditEditLoadPreviousAnswers - Reuse existing next-section lookup for this audit/user
                        'fvf_main_form_id' => $audit->fvf_main_form_id,
                        'user_id' => $user_id,
                        'fvf_main_audit_id' => $audit->fvf_main_audit_id,
                    ]);
                    $audit->fvf_section_id = $sectionData->fvf_section_id ?? ''; //@mitesh@17062026#AuditEditLoadPreviousAnswers - Pass section id to activity list for correct formfields Edit link
                    if (!$audit->fvf_section_id && $audit->fvf_main_audit_id) { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Fallback when all sections complete: use first assigned section (same as formlist)
                        $sectionData = $this->FormViaFormMainModel->nextSectionIdApi([
                            'fvf_main_form_id' => $audit->fvf_main_form_id,
                            'user_id' => $user_id,
                        ]);
                        $audit->fvf_section_id = $sectionData->fvf_section_id ?? ''; //@mitesh@17062026#AuditEditLoadPreviousAnswers - Ensures Edit still opens a valid section for completed audits
                    }
                }
                //end@mitesh@17062026#AuditEditLoadPreviousAnswers

                //Remove extra parameters
                unset($audit->is_checksheet_question);
                unset($audit->checksheet_masking_name);
                unset($audit->is_checksheet_display_type);
                unset($audit->fvf_form_main_question);
                unset($audit->sku_id);
                unset($audit->resource_id);
                unset($audit->is_draft_save);
                unset($audit->is_display_resource);
                unset($audit->fvf_form_main_image_question);

                $data[] = $audit;
            }

            $data = $audits;

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'is_more_data' => $is_more_data,
                'offset' => $offset,
                'Root' => $data
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    /**
     * @kiran@05052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API
     * Checks if audit editing should be disabled based on approval status, NC closures, or secondary form submissions */
    function shouldAllowAuditEditing($audit,$login_user_id) {
        // If editing is not enabled, return false immediately
        if ($audit->enable_edit_auditing != 1) {
            return '0';
        }
        //IF login user is not a auditor then disable flag
        if ($audit->user_id != $login_user_id){
            return '0';
        }
        // Check if audit is approved (if approval_type is set and is approved)
        if ($audit->approval_type && $audit->approve_status) {
            return '0';
        }
        // Check if any NC is closed for this audit
        $hasClosedNC = $this->db->from('form_via_form_main_audit_answers')
            ->select('fvf_main_ans_id')
            ->where('fvf_main_audit_id', $audit->fvf_main_audit_id)
            ->where('fvf_main_form_id', $audit->fvf_main_form_id)
            ->where('task_status', 2) // NC closed
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();
        if ($hasClosedNC) {
            return '0';
        }

        // Check if any secondary form is submitted for this audit
        $hasSubmittedSecondaryForm = $this->db->from('form_via_form_main_audits')
            ->select('fvf_main_audit_id')
            ->where('linked_mainaudit_id', $audit->fvf_main_audit_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();
        if ($hasSubmittedSecondaryForm) {
            return '0';
        }
        // If none of the disabling conditions are met, allow editing
        return '1';
    }

    public function auditDetail_get($fvf_main_audit_id)
    {
        try {

            $user_id = $this->input->get("user_id");
            $is_QRscan = $this->input->get("is_QRscan");
            $fvf_section_id = $this->input->get("fvf_section_id");

            //@kiran@13032024#supplierapproveredit-This parameter is used to enable the edit functionality for approvers in the HeroMoto supplier audit report. 
            $is_supplier_report = $this->input->get("is_supplier_report");

            //@kiran@27052025 - 385905 - Audit Level Edit in Secondary form (repeat section) as well same as main form - API
            $screen_name = $this->input->get("screen_name");//task_to_me_secondary , activity

            $fvf_main_ans_id = $this->input->get("fvf_main_ans_id"); //@kiran@29092025#specificanswerdetail - answer_id for only specific answer detail

            $param_req = ['user_id'];

            //@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails
            $is_open_url = $this->input->get("is_open_url");
            $is_open_url = $is_open_url ? $is_open_url : 0;
            if($is_open_url == 0)
            {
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
            }
            //end@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails

            $arg = (object) array("user_id" => $user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_section_id" => $fvf_section_id, "is_supplier_report" => $is_supplier_report, "is_QRscan" => $is_QRscan, "screen_name" => $screen_name, "department" => $decodedToken->department, "fvf_main_ans_id"=>$fvf_main_ans_id,"is_open_url"=>$is_open_url); //@kiran@19092025 - Deparment added  //@kiran@29092025#specificanswerdetail
            $detailData = $this->Form_audit_model->getAuditDetailApi($arg);
            if (!$detailData):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = $detailData;

            $response = [
                'status' => 'success',
                'message' => 'Detail Listed successfully',
                'Root' => $data
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    public function auditDetailNC_get($fvf_main_audit_id)
    {
        $user_id = $this->input->get("user_id");
        $fvf_main_ans_id = $this->input->get("fvf_main_ans_id"); //answer_id for only specific NC detail
        $screen_name = $this->input->get("screen_name"); //nc_approval,nc_closure , nc_audit (activity screen)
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

        $arg = (object) array(
            "user_id" => $user_id,
            "fvf_main_audit_id" => $fvf_main_audit_id,
            "fvf_main_ans_id" => $fvf_main_ans_id,
            "screen_name" => $screen_name
        );



        $ncList = $this->Form_audit_model->getAuditNcDetailApi($arg);




        if (!$ncList):
            $response = [
                'status' => 'error',
                'message' => 'No record found'
            ];
            $this->response($response, 404);
        endif;

        $data = array();

        foreach ($ncList as $ncData) {

            $task_user_ids = $ncData->task_responsibility_id ? $ncData->task_responsibility_id : $ncData->workflow_userids;
            $ncData->task_responsibility_name = $this->User->getUsernamesFromIds($task_user_ids);

            //@kiran@18092025#ncassigntab_itc - Task assigned by column added in db
            $task_assignedby_id = $ncData->task_assignedby_id ? $ncData->task_assignedby_id : $ncData->user_id;
            //end@kiran
            $auditorData = $this->User->getUserdataFromId($task_assignedby_id);
            $ncData->task_assigned_by = $auditorData->name ?? "";
            $ncData->mobile_number = $auditorData->mobile_number ?? "";
            $ncData->task_completion_date = $ncData->task_completion_date != '0000-00-00' ? $ncData->task_completion_date : '';
            $ncData->task_target_date = $ncData->task_target_date != '0000-00-00' ? $ncData->task_target_date : '';
            $ncData->task_completion_image = $ncData->task_completion_image ?? '';
            if ($ncData->task_completion_image) {
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/task_images/" . $ncData->task_completion_image;
                $ncData->task_completion_image = file_exists($image_url) ? site_url() . $image_url : "";
            }

            //@gunjan@30102024 - Checksheet Masking
            //Get questions Answers 
            $question_ids = [];
            if (!empty($ncData->is_checksheet_question)) {
                array_push($question_ids, $ncData->is_checksheet_question);

            }
            if (!empty($ncData->fvf_form_main_image_question)) {
                array_push($question_ids, $ncData->fvf_form_main_image_question);
            }
            $question_ids = implode(',', array_filter($question_ids));
            $questionAnswerAr = [];
            if ($question_ids):
                $questionAnswerAr = $this->db->query("SELECT fvf_main_field_id,answer, answer_image FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$ncData->fvf_main_audit_id} AND fvf_main_field_id IN ({$question_ids})")->result();
            endif;
            //End
            //Checksheet-Name dynamic
            if ($ncData->is_checksheet_display_type == 2 && $ncData->checksheet_masking_name):
                $ncData->fvf_main_form_name = $ncData->checksheet_masking_name;
            endif;
            if ($ncData->is_checksheet_display_type == 3 && $ncData->is_checksheet_question):
                $is_checksheet_question = $ncData->is_checksheet_question;
                $mainansData = array_reduce($questionAnswerAr, function ($carry, $item) use ($is_checksheet_question) {
                    if ($item->fvf_main_field_id == $is_checksheet_question) {
                        return $item;
                    }
                    return $carry;
                }, null);
                $ncData->fvf_main_form_name = $mainansData->answer ?? $ncData->fvf_main_form_name;
            endif;
            //End checksheet-name
            //@end

            /* NC approval flow */
            $ncData->is_nc_apr_btn = 0;
            $ncData->nc_approve_data = $this->FormViaFormMainModel->ncApproveStatus(['fvf_main_ans_id' => $ncData->fvf_main_ans_id]) ?? (object) [];
            if ($screen_name == 'nc_approval'):
                $nc_approvers_ex = $ncData->fvf_nc_approvers ? explode(',', $ncData->fvf_nc_approvers) : array();
                //@gunjan@30082024 - if else condition is added on basis of is_self_nc_approve check if is_self_nc_approve is 1 then auditor will be able to approve or reject the Nc

                if (!empty($ncData->nc_approve_data) && $ncData->is_self_nc_approve == 1 && $ncData->task_status == 2) {
                    if(!empty($ncData->nc_approve_data->nc_approve_status))
                    {
                        $ncData->is_nc_apr_btn = in_array($ncData->nc_approve_data->nc_approve_status, [1, 2]) ? 0 : 1;
                    }
                    else
                    {
                        $ncData->is_nc_apr_btn = 1;
                    }

                    //$ncData->is_nc_apr_btn = 1;

                } else {
                    if (in_array($user_id, $nc_approvers_ex)):
                        if (!empty($ncData->nc_approve_data) && $ncData->nc_approve_data && $ncData->task_status == 2):
                            $ncData->is_nc_apr_btn = in_array($ncData->nc_approve_data->nc_approve_status, [1, 2]) ? 0 : 1;
                        endif;
                        if (!$ncData->nc_approve_data && $ncData->task_status == 2):
                            $ncData->is_nc_apr_btn = 1;
                        endif;
                    endif;
                }
                //@end
            endif;
            /* end NC */

            $ncData->answer_image_url = '';
            if ($ncData->answer_image):
                $answer_image_ex = explode(',', $ncData->answer_image);
                $answer_multi = array();
                foreach ($answer_image_ex as $multi_img):
                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img, $ncData->created_at);
                    if ($image_url_multi):
                        $answer_multi[] = $image_url_multi;
                    endif;
                endforeach;
                $ncData->answer_image_url = implode(',', $answer_multi);
            endif;

            //@kiran@12042024 - Action workflow answer level NC form
            $ncData->nc_form_id = $ncData->workflow_ncform_id ? $ncData->workflow_ncform_id : $ncData->nc_form_id;

            //@kiran@13042026#ncformoptionwise
            if ($ncData->option_nc_form_id) {
                $ncData->nc_form_id = $ncData->option_nc_form_id;
            }
            //@end

            $ncData->ncform_obj = (object) [];
            if ($ncData->nc_form_id) {
                //@kiran@09052024 - added deleted check - Bug :- Closure form is showing in nc, even after deleted the closure form
                $ncFormData = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $ncData->nc_form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_name,is_allow_multiple_audit")[0] ?? "";
                if ($ncFormData) {
                    $ncAuditData = $this->Sitefunction->fetchData("form_via_form_main_audits", array("nc_id" => $ncData->fvf_main_ans_id), "user_id,fvf_main_audit_id,fvf_main_form_id,COUNT(fvf_main_audit_id) as total_audit,created_at")[0] ?? "";
                    $ncData->ncform_obj->nc_id = $ncData->fvf_main_ans_id;
                    $ncData->ncform_obj->nc_form_id = $ncData->nc_form_id;
                    $ncData->ncform_obj->is_nc_detail_btn = $ncAuditData->fvf_main_audit_id ? 1 : 0;
                    $ncData->ncform_obj->nc_form_name = $ncFormData->fvf_main_form_name ? $ncFormData->fvf_main_form_name : "";
                    $ncData->ncform_obj->nc_audit_id = $ncAuditData->fvf_main_audit_id ? $ncAuditData->fvf_main_audit_id : "";

                    //@gunjan@04092024 - if screen name is not equal to nc_closure then is_allow_multiple_audit will be pass 0
                    if ($screen_name == 'nc_closure') {
                        //@kiran@30112023
                        $ncData->ncform_obj->is_allow_multiple_audit = $ncFormData->is_allow_multiple_audit;
                        
                        //@kiran@12122024 - Bug :- A user who is not assigned to a secondary form is able to audit that form via multiple audit in Android and iOS
                        if($ncData->ncform_obj->is_allow_multiple_audit == 1 && $user_id != $ncAuditData->user_id){
                            $ncData->ncform_obj->is_allow_multiple_audit = '0';   
                        }

                    } else {
                        $ncData->ncform_obj->is_allow_multiple_audit = 0;
                    }
                    //@end
                    $ncData->ncform_obj->total_audit = $ncAuditData->fvf_main_audit_id ? (int) $ncAuditData->total_audit : 0;
                    $ncData->ncform_obj->created_at = $ncAuditData->fvf_main_audit_id ? $ncAuditData->created_at : '';
                    $ncData->ncform_obj->audited_by = "";
                    if ($ncAuditData->user_id):
                        $ncAuditor = $this->User->getUserdataFromId($ncAuditData->user_id);
                        $ncData->ncform_obj->audited_by = $ncAuditor ? $ncAuditor->name : "";
                    endif;

                    $ncData->ncform_obj->is_nc_form_btn = 0; //Pass 0 for audit-detail screen
                }
            }

            //NC-closure screen
            if ($fvf_main_ans_id):
                $ncData->is_task_submit = 0;
                $ncData->is_task_accept_btn = 0;
                $field_data = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $ncData->fvf_main_field_id), "is_task_completion_image_required,is_dynamic_completion_date,answer_remark_label")[0] ?? ""; //@kiran@03072025#feature_answer_remark_label
                $ncData->is_task_completion_image_required = $field_data->is_task_completion_image_required ?? "";
                $ncData->is_dynamic_completion_date = $field_data->is_dynamic_completion_date ?? "";

                //@kiran@03072025#feature_answer_remark_label
                $ncData->answer_remark_label = $field_data->answer_remark_label ?? "";
                //end

                if ($ncData->task_status != 2):
                    $ncData->is_task_submit = 1;
                endif;
                //@kiran@04072025 - Accept button related code commented hide accept button in NC-closure screen
                /*if (!$ncData->task_responsibility_id && $ncData->workflow_userids):
                    $ncData->is_task_accept_btn = 1;
                    $ncData->is_task_submit = 0;
                endif;*/
                if (isset($ncData->ncform_obj->nc_form_id)):
                    $ncData->ncform_obj->is_nc_form_btn = !$ncAuditData->fvf_main_audit_id && !$ncData->is_task_accept_btn && $ncData->is_task_submit ? 1 : 0;
                    $ncData->is_task_submit = 0;
                endif;
            endif;
            //End NC-closure

            $ncData->is_task_release_btn = 0;
            if ($ncData->is_nc_hold):
                $ncData->is_task_release_btn = ($user_id == $ncData->auditor_id) ? 1 : 0;
                $ncData->is_task_submit = 0;
            endif;

            $data[] = $ncData;
        }




        //@kiran@04062024 -  detail screen as activity - Add linked audit id in other data
        $auditData = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_audit_id" => $fvf_main_audit_id), "sku_id,site_id,plant_id,area_id,line_id,resource_id,subresource_id,module_id,linked_mainaudit_id")[0] ?? "";



        $other_data = (object) array("infra_object" => "", "is_detailbtn_task" => "0", "linked_mainaudit_id" => $auditData->linked_mainaudit_id ? $auditData->linked_mainaudit_id : $fvf_main_audit_id);



        if ($screen_name == 'nc_closure'):



            $infra_label = $this->Sitefunction->infraLabels(array("company_id" => $decodedToken->company_id ?? 0, "label_type" => "infra"));

            $array_infra = array("sku_id" => $auditData->sku_id, "site_id" => $auditData->site_id, "plant_id" => $auditData->plant_id, "area_id" => $auditData->area_id, "line_id" => $auditData->line_id, "resource_id" => $auditData->resource_id, "subresource_id" => $auditData->subresource_id);

            $infra_data = $this->Form_audit_model->getInfraDataNew($array_infra);
            $infra_object = array(
                "Site" => $infra_data->site_name,
                "Plant" => $infra_data->plant_name,
                "Line" => $infra_data->line_name,
                "Area" => $infra_data->area_name,
                "Resource" => $infra_data->resource_name,
                "Subresource" => $infra_data->subresource_name,
                "Sku" => $infra_data->sku_name
            );



            if ($infra_label->site):
                $infra_object[$infra_label->site] = $infra_object['Site'];
            endif;
            if ($infra_label->plant):
                $infra_object[$infra_label->plant] = $infra_object['Plant'];
            endif;
            if ($infra_label->area):
                $infra_object[$infra_label->area] = $infra_object['Area'];
            endif;
            if ($infra_label->resource):
                $infra_object[$infra_label->resource] = $infra_object['Resource'];
            endif;
            if ($infra_label->subresource):
                $infra_object[$infra_label->subresource] = $infra_object['Subresource'];
            endif;
            $infra_object = array_filter($infra_object);
            $other_data->infra_object = !empty($infra_object) ? (object) $infra_object : "";

            //View-detail btn NC-closure screen
            $moduleData = $this->Sitefunction->fetchData("modules", array("module_id" => $auditData->module_id), "is_detailbtn_task")[0] ?? "";
            $other_data->is_detailbtn_task = $moduleData->is_detailbtn_task ?? "0";

        endif;


        $response = [
            'status' => 'success',
            'message' => 'NC Detail Listed successfully',
            'Root' => ["nc_detail" => $data, "other_data" => $other_data]
        ];
        $this->response($response, 200);
        try {

        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    //Not-used
    public function auditDetailSecondaryforms_get($fvf_main_audit_id)
    {
        try {

            $user_id = $this->input->get("user_id");
            $fvf_main_form_id = $this->input->get("fvf_main_form_id");

            $param_req = ['user_id', 'fvf_main_form_id'];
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

            $arg = (object) array("user_id" => $user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_main_form_id" => $fvf_main_form_id, 'user_role' => $decodedToken->user_role);
            $secondforms = $this->Form_audit_model->getAuditSecondaryForms($arg);
            if (!$secondforms):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];
            foreach ($secondforms as $secondForm) {
                $secondForm->lastAuditData = (object) [];
                if ($secondForm->auditor_id):
                    $audited_by = $this->Sitefunction->fetchData("users", array("user_id" => $secondForm->auditor_id), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $auditQRcode = $this->Form_audit_model->getAuditQRcode($secondForm->fvf_main_audit_id);
                    $secondForm->lastAuditData = (object) array(
                        "audited_by" => $audited_by,
                        "auditQRcode" => $auditQRcode,
                        "total_audit" => (int) $secondForm->total_audit,
                        "created_at" => $secondForm->audit_date,
                        "fvf_main_audit_id" => $secondForm->fvf_main_audit_id,
                        "linked_mainaudit_id" => $secondForm->linked_mainaudit_id
                    );
                    unset($secondForm->fvf_main_audit_id);
                    unset($secondForm->linked_mainaudit_id);
                    unset($secondForm->auditor_id);
                    unset($secondForm->audit_date);
                    unset($secondForm->total_audit);

                endif;
                $data[] = $secondForm;
            }

            $response = [
                'status' => 'success',
                'message' => 'Audited Secondary-form Listed successfully',
                'Root' => ["secondary_forms" => $data]
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    //Not-used
    public function auditDetailSubforms_get($fvf_main_audit_id)
    {
        try {

            $user_id = $this->input->get("user_id");
            $fvf_main_form_id = $this->input->get("fvf_main_form_id");

            $param_req = ['user_id', 'fvf_main_form_id'];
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

            $arg = (object) array("user_id" => $user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_main_form_id" => $fvf_main_form_id, 'user_role' => $decodedToken->user_role);
            $subforms = $this->Form_audit_model->getAuditSubForms($arg);
            if (!$subforms):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];
            foreach ($subforms as $subForm) {
                $subForm->lastAuditData = (object) [];
                if ($subForm->auditor_id):
                    $audited_by = $this->Sitefunction->fetchData("users", array("user_id" => $subForm->auditor_id), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $auditQRcode = $this->Form_audit_model->getSubAuditQRcode($subForm->fvf_sub_audit_id);
                    $subForm->lastAuditData = (object) array(
                        "audited_by" => $audited_by,
                        "auditQRcode" => $auditQRcode,
                        "total_audit" => (int) $subForm->total_audit,
                        "created_at" => $subForm->audit_date,
                        "fvf_sub_audit_id" => $subForm->fvf_sub_audit_id,
                        "linked_mainaudit_id" => $subForm->fvf_main_audit_id
                    );

                    unset($subForm->fvf_sub_audit_id);
                    unset($subForm->fvf_sub_audit_id);
                    unset($subForm->auditor_id);
                    unset($subForm->audit_date);
                    unset($subForm->total_audit);

                endif;
                $data[] = $subForm;
            }

            $response = [
                'status' => 'success',
                'message' => 'Audited Sub-form Listed successfully',
                'Root' => ["secondary_forms" => $data]
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    public function auditdetailForms_get($fvf_main_audit_id)
    {

        try {

            $user_id = $this->input->get("user_id");
            $fvf_main_form_id = $this->input->get("fvf_main_form_id");
            $screen_name = $this->input->get("screen_name"); //@mitesh@24062024-Possible value = question_list (To remove pending forms from list)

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

            $auditData = $this->Form_audit_model->getAuditData($fvf_main_audit_id);
            if (!$auditData):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $fvf_main_form_id = $fvf_main_form_id ? $fvf_main_form_id : $auditData->fvf_main_form_id;

            $mainAuditDetail = (object) array(
                "audited_by" => $auditData->audited_by_name,
                "total_audit" => 1,
                "created_at" => $auditData->created_at,
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "linked_mainaudit_id" => ""
            );
            $main_form = (object) array(
                "fvf_main_form_id" => $fvf_main_form_id,
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "fvf_main_form_name" => $auditData->fvf_main_form_name,
                "is_detail_view" => "1",
                "lastAuditData" => $mainAuditDetail
            );

            $arg = (object) array("user_id" => $user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_main_form_id" => $fvf_main_form_id, 'user_role' => $decodedToken->user_role);
            $secondforms = $this->Form_audit_model->getAuditedSecondaryForms($arg);
            $secondary_list = [];

            /*@kiran@090124-show pending forms*/
            if ($decodedToken->api_version >= 4 && $screen_name != "question_list"):
                $pendingSecondforms = $this->Form_audit_model->getPendingSecondaryForms($arg);
                if (!empty($pendingSecondforms)): //@kiran@01032024-Suzuki issue
                    $secondforms = array_merge($secondforms, $pendingSecondforms);
                endif;
            endif;
            /*End*/

            foreach ($secondforms as $secondForm) {
                $secondForm->lastAuditData = (object) [];
                if ($secondForm->auditor_id):
                    $audited_by = $this->Sitefunction->fetchData("users", array("user_id" => $secondForm->auditor_id), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $auditQRcode = $this->Form_audit_model->getAuditQRcode($secondForm->fvf_main_audit_id);
                    $secondForm->lastAuditData = (object) array(
                        "audited_by" => $audited_by,
                        "auditQRcode" => $auditQRcode,
                        "total_audit" => (int) $secondForm->total_audit,
                        "created_at" => $secondForm->audit_date,
                        "fvf_main_audit_id" => $secondForm->fvf_main_audit_id,
                        "linked_mainaudit_id" => $secondForm->linked_mainaudit_id
                    );
                    unset($secondForm->fvf_main_audit_id);
                    unset($secondForm->linked_mainaudit_id);
                    unset($secondForm->auditor_id);
                    unset($secondForm->audit_date);
                    unset($secondForm->total_audit);
                endif;

                //@kiran@18032024#ifblockapproval - Remove pending forms from list if main-audit is rejected
                if ($secondForm->is_approval_required && !$secondForm->auditor_id):
                    if ($auditData->approve_status == 2):
                        continue;
                    endif;
                endif;
                //end@kiran@18032024#ifblockapproval

                $secondForm->is_detail_view = isset($secondForm->is_detail_view) && $secondForm->is_detail_view == 0 ? "0" : "1";
                $secondary_list[] = $secondForm;
            }

            $subform_list = []; //@mitesh@24062024-To remove sub form list in case of question list screen
            if ($screen_name != "question_list") {
                $arg = (object) array("user_id" => $user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_main_form_id" => $fvf_main_form_id, 'user_role' => $decodedToken->user_role);
                $subforms = $this->Form_audit_model->getAuditedSubForms($arg);

                foreach ($subforms as $subForm) {
                    $subForm->lastAuditData = (object) [];
                    if ($subForm->auditor_id):
                        $audited_by = $this->Sitefunction->fetchData("users", array("user_id" => $subForm->auditor_id), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                        $auditQRcode = $this->Form_audit_model->getSubAuditQRcode($subForm->fvf_sub_audit_id);
                        $subForm->lastAuditData = (object) array(
                            "audited_by" => $audited_by,
                            "auditQRcode" => $auditQRcode,
                            "total_audit" => (int) $subForm->total_audit,
                            "created_at" => $subForm->audit_date,
                            "fvf_sub_audit_id" => $subForm->fvf_sub_audit_id,
                            "linked_mainaudit_id" => $subForm->fvf_main_audit_id
                        );
                        unset($subForm->auditor_id);
                        unset($subForm->audit_date);
                        unset($subForm->total_audit);
                    endif;
                    $subForm->is_detail_view = "1";
                    $subform_list[] = $subForm;
                }
            }

            $response = [
                'status' => 'success',
                'message' => 'Audited forms Listed successfully',
                'Root' => ["main_form" => $main_form, "secondary_forms" => $secondary_list, "sub_forms" => $subform_list, "module_id" => $auditData->module_id]
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    public function subauditDetail_get($fvf_sub_audit_id)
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

            $arg = (object) array("user_id" => $user_id, "fvf_sub_audit_id" => $fvf_sub_audit_id);
            $detailData = $this->Form_audit_model->getsubAuditDetailApi($arg);
            if (!$detailData):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = $detailData;

            $response = [
                'status' => 'success',
                'message' => 'Sub-Detail Listed successfully',
                'Root' => $data
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    /* #TagSerialId @maulik@07-08-2024 - API for Tag serial id update */
    public function updateTagSerialId_post()
    {
        try {
            $user_id = $this->input->post("user_id");
            $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
            $tag_serial_id = $this->input->post("tag_serial_id");

            if (!$user_id || !$fvf_main_audit_id) {
                $status = 'incomplete';
                $message = 'Please complete all fields.';
                $techfiles = array();
                $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
            }

            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (empty($headers['Authorization'])) {
                $status = "header request failed";
                $message = '';
                $techfiles = array();
                $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
            }

            $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

            if (!$decodedToken) {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
                $techfiles = array();
                $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
            }

            $update_data = array("tag_serial_id" => $tag_serial_id);
            $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $fvf_main_audit_id, $update_data);


            $status = "success";
            $message = "Tag serial id successfully updated.";
            $this->response(array('status' => $status, 'message' => $message), 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    // end@maulik
}
