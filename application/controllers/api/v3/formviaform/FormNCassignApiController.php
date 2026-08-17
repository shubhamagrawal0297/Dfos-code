<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
//@kiran@09092025#ncassigntab_itc
class FormNCassignApiController extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
        $this->load->model('v3/Form_ncassign_model');
        $this->load->model('v3/Form_task_model');
    }

    public function __destruct() {
        // Close database connection if it exists
        if (isset($this->db) && is_object($this->db)) {
            $this->db->close();
        }
    }

    /**
     * ✅ Fetch all the audits with match area is assigned to login user (NC assign tab)
     */
    public function ncassignAudits_get()
    {
        try {

            $user_id = $this->input->get("user_id");
            $module_id = $this->input->get("module_id");
            $offset = $this->input->get("offset");
            $filter_status = $this->input->get("filter_status");//0:Pending 1:Approved 2:Rejected

            $param_req = ['user_id','module_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error) :
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;
            
            //Check is login user department exists in below deparments
            $deparmentAr = ['quality_mgr','ops_mgr','campus_mgr'];
            if(!in_array($decodedToken->department,$deparmentAr)){
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            }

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
            
            $audits = $this->Form_ncassign_model->auditsNCassignList($arg);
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

        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 500);
        }
    }

    /**
     * ✅ Fetch all Question & answer based on audit ID (Tab : NC assign detail screen)
     */
    public function ncassignAuditDetail_get()
    {
        try {
            $user_id = $this->input->get("user_id");
            $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
            $module_id = $this->input->get("module_id");
            $offset = $this->input->get('offset');

            // ✅ Validate required parameters
            $param_req = ['user_id','fvf_main_audit_id','module_id'];
            if ($param_error = $this->authorizationcheck->checkRequiredParameters($param_req)) {
                return $this->response($param_error, 403);
            }

            // ✅ Validate Authorization
            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) {
                return $this->response([
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ], 403);
            }

            // ✅ Department check
            $allowedDepartments = ['quality_mgr','ops_mgr','campus_mgr'];
            $userDepartment     = $decodedToken->department;
            if (!in_array($userDepartment, $allowedDepartments)) {
                return $this->response([
                    'status' => 'error',
                    'message' => 'No record found'
                ], 404);
            }

            // ✅ Prepare request object
            $pagelimit = 1000;
            $arg = (object) [
                "user_id"        => $user_id,
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "module_id" => $module_id,
                "decodedToken"   => $decodedToken,
                "offset" => $offset,
                "pagelimit" => $pagelimit
            ];

            // ✅ Fetch audits
            $audits = $this->Form_ncassign_model->auditDetailNCassign($arg);
            if (!$audits) {
                return $this->response([
                    'status' => 'error',
                    'message' => 'No record found'
                ], 404);
            }

            //Check is Factory manager form submitted IF yes then hide NC assign button
            $factFormData = $this->Form_ncassign_model->findFactoryManagerForm(["main_form_id"=>$audits[0]->fvf_main_form_id]);
            $isFactFormAudited = false;
            $factory_mgr_status = false;
            $factoryAuditData = false;
            if($factFormData){
                $isFactFormAudited = $this->db->select('fvf_main_audit_id')
                    ->from('form_via_form_main_audits')
                    ->where('linked_mainaudit_id',$audits[0]->fvf_main_audit_id)
                    ->where('fvf_main_form_id',$factFormData->fvf_main_form_id)
                    ->order_by('created_at','desc')
                    ->get()
                    ->row();
                if($isFactFormAudited){
                    $factoryAuditData = $this->db->select('fvf_main_audit_id,answer_option_value,answer,fvf_main_field_name,answer_remark,created_at,deleted_at')
                        ->from('form_via_form_main_audit_answers')
                        ->where('fvf_main_audit_id',$isFactFormAudited->fvf_main_audit_id)
                        ->where('fvf_main_form_id',$factFormData->fvf_main_form_id)
                        ->where('fvf_main_field_type','Radio')
                        ->order_by('created_at','desc')
                        ->get()
                        ->row();
                    $factory_mgr_status = $factoryAuditData && $factoryAuditData->answer_option_value == 2 ? 'Rejected' : 'Approved';
                }
            }
            //end

            //Closure form questions
            $form_id = $audits[0]->fvf_main_form_id;
            $closureform_questions = [];
            if($form_id){
                $mainFormData = $this->db->select('nc_form_id')
                    ->from('form_via_form_main_forms')
                    ->where('fvf_main_form_id',$form_id)
                    ->limit(1)
                    ->get()
                    ->row();
                if($mainFormData && $mainFormData->nc_form_id){
                    $closureform_questions = $this->db->select('fvf_main_field_id,fvf_main_field_name')
                        ->from('form_via_form_main_fields')
                        ->where('fvf_main_form_id',$mainFormData->nc_form_id)
                        ->where('deleted_at','0000-00-00 00:00:00')
                        ->get()
                        ->result();
                }
            }
            //end
            
            $data = [];
            $obtained_score = []; //Find obtained score percentage
            $max_score = []; //Find obtained score percentage

            foreach ($audits as $audit) 
            {
                $audit = $this->initializeApprovalFlags($audit);

                if ($audit->task_status > 1)  { //NC assigned
                    // Process Approvals sequentially
                    $qualityApr = $this->getApprovalData($audit, 1, 'quality_mgr', $userDepartment, 'qps');
                    if ($qualityApr) {
                        $audit->qps_approval_data = $qualityApr;

                        $opsApr = $this->getApprovalData($audit, 2, 'ops_mgr', $userDepartment, 'ops');
                        if ($opsApr) {
                            $audit->ops_approval_data = $opsApr;

                            $campusApr = $this->getApprovalData($audit, 3, 'campus_mgr', $userDepartment, 'cps');
                            if ($campusApr) {
                                $audit->cps_approval_data = $campusApr;
                                //IF factory manager form is submitted and factory manager rejected audit then allow campus manager to change status of existing action. Factory manager rejected + Current user is campus manager + Campus approval was done before factory audit
                                if($factory_mgr_status == 'Rejected' 
                                && $decodedToken->department == 'campus_mgr' 
                                && isset($campusApr->created_at) 
                                && isset($factoryAuditData->created_at)
                                && strtotime($campusApr->created_at) < strtotime($factoryAuditData->created_at)) { // Additional check
                                    $audit->is_cps_apr_btn = 1;
                                }
                                //end
                            }
                        }
                    }
                }
                
                if($audit->task_status == 0){ //NC not assigned
                    $audit->is_ncassign_btn = 1; //Allow user to assign NC (NC assign) button
                    //Check is factory manager form submitted
                    if($factFormData && $isFactFormAudited){
                        $audit->is_ncassign_btn = 0; //Hide NC assign button if Factory mgr form is submitted
                    }
                    if($audit->answer >= $audit->fvf_max_question_number){
                        $audit->is_ncassign_btn = 0; //@kiran@01102025 - Hide NC assign button if obtained score is equal to max score
                    }
                }

                //Find answers closureform audit answers
                $audit->closure_audit_ans = null;
                if($audit->task_status == 2):
                    $closureAuditAns = $this->db->select('fvf_main_audit_id,fvf_main_field_id,fvf_main_field_name,answer,answer_image,created_at')
                        ->from('form_via_form_main_audit_answers')
                        ->where('fvf_main_audit_id',$audit->closureform_audit_id)
                        ->where('deleted_at','0000-00-00 00:00:00')
                        ->order_by('created_at','desc')
                        ->get()
                        ->result();
                    if(!empty($closureAuditAns)){
                        $audit->closure_audit_ans = array_reduce($closureAuditAns, function($carry, $item) {
                            if ($item->answer_image) :
                                $answer_image_ex = explode(',', $item->answer_image);
                                $answer_multi = array();
                                foreach ($answer_image_ex as $multi_img) :
                                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img, $item->created_at);
                                    if ($image_url_multi) :
                                        $answer_multi[] = $image_url_multi;
                                    endif;
                                endforeach;
                                $item->answer_image = implode(',', $answer_multi);
                            endif;
                            $carry[$item->fvf_main_field_id] = $item;
                            return $carry;
                        }, []);   
                    }
                endif;
                //end

                //Find obtained score percentage
                $obtained_score[] = $audit->answer;
                $max_score[] = $audit->fvf_max_question_number;

                $data[] = $audit;
            }

            //@kiran@29092025 - Find obtained score percentage
            $obtained_score_percentage = $this->Form_ncassign_model->calculateObtainedScorePercentage(array_sum($obtained_score), array_sum($max_score));
            //end@kiran

            return $this->response([
                'status'  => 'success',
                'message' => 'NC assign audit detail listed successfully',
                'Root'    => 
                    [
                        'audit_questions' => $data,
                        "closureform_questions" => $closureform_questions,
                        "factoryAuditData" => $factoryAuditData,
                        "obtained_score_percentage" => $obtained_score_percentage ?? null
                    ]
            ], 200);

        } catch (Exception $e) {
            return $this->response([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * ✅ Initialize default flags for approvals
     */
    private function initializeApprovalFlags($audit)
    {
        $audit->is_qps_apr_btn       = 0;
        $audit->qps_apr_status_name  = "Pending";

        $audit->is_ops_apr_btn       = 0;
        $audit->ops_apr_status_name  = "Pending";

        $audit->is_cps_apr_btn       = 0;
        $audit->cps_apr_status_name  = "Pending";

        if($audit->task_status == 0){ //NC not assigned
            $audit->qps_apr_status_name  = "NA";
            $audit->ops_apr_status_name  = "NA";
            $audit->cps_apr_status_name  = "NA";
        }
        
        $audit->is_ncassign_btn = 0; //NC assign button flag

        return $audit;
    }
    /**
     * ✅ Fetch approval data dynamically based on stage & department
     */
    private function getApprovalData($audit, $stage, $role, $userDepartment, $prefix)
    {
        $this->db->select('id,nc_approve_status,nc_approver_id,nc_approver_remark,created_at')
        ->from('form_via_form_nc_approvers')
        ->where('fvf_main_ans_id', $audit->fvf_main_ans_id)
        ->where('nc_approval_stage', $stage)
        ->order_by('id','desc');
        if($audit->task_completion_at):
            $this->db->where('created_at >=', $audit->task_completion_at);
        endif;
        $approval = $this->db->get()->row();

        $btnFlag  = "is_{$prefix}_apr_btn";
        $statusNm = "{$prefix}_apr_status_name";

        // Show button only if role matches & task is assignable
        $audit->$btnFlag = ($userDepartment === $role && $audit->task_status == 2) ? 1 : 0;

        if ($approval) {
            $audit->$statusNm = $approval->nc_approve_status == 1 ? 'Approved' : 'Rejected';
            $audit->$btnFlag  = 0; // Hide button once action is taken

            $approverData = $this->User->getUserdataFromId($approval->nc_approver_id);

            $approval->nc_approved_by        = $approverData->name ?? "";
            $approval->nc_approve_status_name = $audit->$statusNm;
            $approval->fvf_main_field_name         = $audit->fvf_main_field_name;
            $approval->approved_at           = date('d-M-Y h:i A', strtotime($approval->created_at));
        }

        return $approval;
    }

    /**
     * ✅ Raise NC from NC assign tab detail screen
     */
    public function ncassignRaiseNC_post()
    {
        try {

            $user_id = $this->input->post("user_id");
            $task_responsibility_id = $this->input->post("task_responsibility_id");
            $fvf_main_ans_id = $this->input->post('fvf_main_ans_id');

            $task_target_date = $this->input->post('task_target_date');
            $task_remark = $this->input->post('task_remark');

            $param_req = ['user_id','task_responsibility_id','fvf_main_ans_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
            if ($param_error) :
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;
            
            //Check is login user department exists in below deparments
            $deparmentAr = ['quality_mgr','ops_mgr','campus_mgr'];
            if(!in_array($decodedToken->department,$deparmentAr)){
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            }

            $assignNCar = array(
                "is_nc_marked" => 1,
                "task_responsibility_id" => $task_responsibility_id,
                "task_assignedby_id" => $user_id,
                "task_target_date" => $task_target_date,
                "task_remark" => $task_remark,
                "task_status" => 1,
                "task_assigned_at" => CURRENT_DATETIME
            );
            $isupdated = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$assignNCar);

            if(!$isupdated){
                $response = [
                    'status' => 'error',
                    'message' => 'Something went wrong'
                ];
                $this->response($response, 500);
            }

            $auditIdQueue = $this->Sitefunction->getAuditId($fvf_main_ans_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v3/formviaform/FormNCassignApiController.php > ncassignRaiseNC_post');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }

            $response = [
                'status' => 'success',
                'message' => 'Nc assigned successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 500);
        }
    }

    /**
     * ✅ Approve/Reject NC from NC assign tab detail screen
     */
    public function ncassignApproveNC_post()
    {
        try {

            $user_id = $this->input->post("user_id");
            $fvf_main_ans_id = $this->input->post('fvf_main_ans_id');
            $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
            $nc_approve_status = $this->input->post("nc_approve_status");
            $nc_approver_remark = $this->input->post("nc_approver_remark");
            $nc_approver_id = $this->input->post("nc_approver_id");
            $nc_approval_stage = $this->input->post("nc_approval_stage");

            $param_req = ['user_id','fvf_main_ans_id','fvf_main_audit_id','nc_approver_id','nc_approval_stage'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
            if ($param_error) :
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $answerData = $this->db->select('fvf_main_ans_id,fvf_main_form_id')
                ->from('form_via_form_main_audit_answers')
                ->where('fvf_main_ans_id',$fvf_main_ans_id)
                ->where('deleted_at','0000-00-00 00:00:00')
                ->get()
                ->row();
            if(!$answerData){
                $response = [
                    'status' => 'error',
                    'message' => 'Answer data not found.'
                ];
                $this->response($response, 404);
            }
            
            //Check is login user department exists in below deparments
            $deparmentAr = ['quality_mgr','ops_mgr','campus_mgr'];
            if(!in_array($decodedToken->department,$deparmentAr)){
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            }
            
            //nc_approve_status : 1 : Approved 2 : Rejected

            $this->db->trans_start();

            $nc_approve_insert = array(
                "fvf_main_ans_id"=>$fvf_main_ans_id,
                "nc_approve_status"=>$nc_approve_status,
                "nc_approver_remark"=>$nc_approver_remark,
                "nc_approver_id"=>$nc_approver_id,
                "nc_audit_type"=>"main",
                "nc_approval_stage"=> $nc_approval_stage,
                "created_at"=>CURRENT_DATETIME
            );

            //Check already exists
            $alreadyExits = $this->Sitefunction->fetchDataSingleRow("form_via_form_nc_approvers",[
                "fvf_main_ans_id" => $fvf_main_ans_id,
                "nc_approval_stage" => $nc_approval_stage,
                "nc_audit_type"=>"main",
            ],"id");
            //end
            
            if($alreadyExits){
                $isinserted = $this->Sitefunction->updateData("form_via_form_nc_approvers","id",$alreadyExits->id,$nc_approve_insert);
            }else{
                $isinserted = $this->Sitefunction->insertData("form_via_form_nc_approvers",$nc_approve_insert);
            }

            if(!$isinserted){

                $this->db->trans_rollback();

                $response = [
                    'status' => 'error',
                    'message' => 'Something went wrong'
                ];
                $this->response($response, 500);
            }

            // IF any of the approver reject NC then open NC for re-submission
            if($nc_approve_status == 2){
                $open_nc_up = array(
                    "task_status" => 1,
                    "task_completion_at" => "0000-00-00 00:00:00",
                    "task_completion_date" => '0000-00-00',
                    "closureform_audit_id" => null,
                    "nc_secondary_users" => NULL,
                    "bot_engine" => "nc-reopen" //To indetify is NC rejected and re-opened
                );
                $isupdated = $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_ans_id", $fvf_main_ans_id, $open_nc_up);
                
                if(!$isupdated){
                    $this->db->trans_rollback();
                    throw new Exception('Something went wrong while updating NC status.');
                }
            }
            //end

            // Here, if the approval status is "Reject OR Approve" and the approval stage is "Campus Approval", then delete audit of Factory Manager approval form & Admin manager approval form.
            if($nc_approval_stage == 3 && ($nc_approve_status == 2 || $nc_approve_status == 1)){
                try {
                    $factorymgr_formid = $this->Form_ncassign_model->findFactoryManagerForm(["main_form_id"=>$answerData->fvf_main_form_id]);
                    $adminmgr_formid = $this->Form_ncassign_model->findAdminManagerForm(["main_form_id"=>$answerData->fvf_main_form_id]);
                    $deleteForm_audit = [];
                    if($factorymgr_formid){
                        $deleteForm_audit[] = $factorymgr_formid->fvf_main_form_id;
                    }
                    if($adminmgr_formid){
                        $deleteForm_audit[] = $adminmgr_formid->fvf_main_form_id;
                    }
                    if(!empty($deleteForm_audit)){
                        //$this->deleteFormAudit($deleteForm_audit, $fvf_main_audit_id, false);//Code commented by @kiran@1010102025
                        //@kiran@10102025 - Retrigger secondary form functionality
                        $this->enableReTriggerForm($deleteForm_audit, $fvf_main_audit_id);
                        $this->updateIfblockStatus($deleteForm_audit, $fvf_main_audit_id, false);
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'API call ncassign enable factory form error: ' . $e->getMessage());
                }
            }
            //end

            $this->db->trans_complete();

            // This API call will be moved to the bot in the future. Here, if the approval status is "Approved" and the approval stage is "Campus Approval", call the API to check if all NCs for the current audit are approved. If yes, then enable the Factory Manager approval form.
            if($nc_approval_stage == 3){
                try {
                    $post_data = array(
                        "user_id" => $user_id,
                        "fvf_main_audit_id"=> $fvf_main_audit_id
                    );
                    $url  = site_url() . "api/v3/formviaform/task-to-me/ncassign/enable-factoryapr-form";
                    $this->Sitefunction->callAPI("POST", $url, $post_data,$decodedToken->Authorization);
                } catch (\Throwable $e) {
                    log_message('error', 'API call ncassign enable factory form error: ' . $e->getMessage());
                }
            }

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/api/v3/formviaform/FormNCassignApiController.php > ncassignApproveNC_post > For Audit ID');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            $auditIdQueue = $this->Sitefunction->getAuditId($fvf_main_ans_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v3/formviaform/FormNCassignApiController.php > ncassignApproveNC_post > For Answer ID');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }

            $response = [
                'status' => 'success',
                'message' => 'Nc approved successfully',
                'Root'=> []
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 500);
        }
    }

    /**
     * ✅ This api used to check if all NCs for the current audit are approved. If yes, then enable the Factory Manager approval form.
     */
    public function ncassignEnableFactoryaprform_post(){
        try {

            $user_id = $this->input->post("user_id");
            $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');

            $param_req = ['user_id','fvf_main_audit_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
            if ($param_error) :
                $this->response($param_error, 403);
            endif;

            // $decodedToken = $this->authorizationcheck->checkAuthorization();
            // if (!$decodedToken) :
            //     $response = [
            //         'status' => 'invalid',
            //         'message' => SESSION_EXPIRE_MSG
            //     ];
            //     $this->response($response, 403);
            // endif;
            
            /*
            @kiran@01102025 - Assign NC is mandatory for the checkpoints with an obtained score of less than max score
            */
            // Get total NCs for this audit 
            // Get total NCs for this audit based on two logics:
            // 1. is_nc_marked = 1 AND task_status > 0
            // 2. answer < fvf_max_question_number (from form_via_form_main_fields)
            // Get last answer for each fvf_main_field_id for this audit
            // Get last answer for each fvf_main_field_id for this audit
            $subQuery = $this->db
                ->select('MAX(question_repeat_id) as max_repeat_id, fvf_main_field_id')
                ->from('form_via_form_main_audit_answers')
                ->where('fvf_main_audit_id', $fvf_main_audit_id)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->group_by('fvf_main_field_id')
                ->get_compiled_select();
            $this->db->select('COUNT(ans.fvf_main_ans_id) as count, ans.fvf_main_form_id,group_concat(ans.fvf_main_ans_id) as answer_ids')
                ->from('form_via_form_main_audit_answers ans')
                ->join("($subQuery) last_ans", 'ans.fvf_main_field_id = last_ans.fvf_main_field_id AND ans.question_repeat_id = last_ans.max_repeat_id', 'inner')
                ->join('form_via_form_main_fields fld', 'ans.fvf_main_field_id = fld.fvf_main_field_id', 'left')
                ->where('ans.fvf_main_audit_id', $fvf_main_audit_id)
                ->where('ans.deleted_at', '0000-00-00 00:00:00')
                ->where("(
                    (ans.is_nc_marked = 1 AND ans.task_status > 0) 
                    OR 
                    (fld.fvf_max_question_number > 0 AND ans.answer < fld.fvf_max_question_number)
                )")
                ->group_by('ans.fvf_main_form_id');
            $totalNCData = $this->db->get()->row();
            $totalNCs = $totalNCData->count;
            
            if(!$totalNCData || $totalNCs == 0){
                $response = [
                    'status' => 'error',
                    'message' => 'No NC found for this audit'
                ];
                $this->response($response, 404);
            }

            $answer_ids = $totalNCData->answer_ids;

            /* end@kiran@01102025 */

            // Get approved NCs at stage 3
            $approvedNCs = $this->db->select('COUNT(DISTINCT ans.fvf_main_ans_id) as count')
                ->from('form_via_form_main_audit_answers ans')
                ->join('form_via_form_nc_approvers apr','ans.fvf_main_ans_id = apr.fvf_main_ans_id','INNER')
                ->where("ans.fvf_main_ans_id IN ($answer_ids)") //@kiran@01102025
                ->where('ans.fvf_main_audit_id',$fvf_main_audit_id)
                ->where('ans.deleted_at','0000-00-00 00:00:00')
                ->where('apr.nc_approval_stage',3) //Third level Campus approver
                ->where('apr.nc_approve_status',1)//Approved
                ->order_by('apr.id','desc')
                ->get()
                ->row()->count;

            // Validate
            if ($totalNCs > 0 && $totalNCs == $approvedNCs) {
                //Find factory manager form-id
                $factFormData = $this->Form_ncassign_model->findFactoryManagerForm(["main_form_id"=>$totalNCData->fvf_main_form_id]);
                if($factFormData){
                    //Enable factory manager approval form
                    $factorymgr_formid = $factFormData->fvf_main_form_id;
                    $updateSts = array(
                        "is_auditable" => 1
                    );
                    $this->db->where('audit_id', $fvf_main_audit_id);
                    $this->db->where('form_id', $factorymgr_formid);
                    $this->db->update('form_via_form_ifblock_status', $updateSts);
                }
            } else {
                //Find factory manager form-id
                $factFormData = $this->Form_ncassign_model->findFactoryManagerForm(["main_form_id"=>$totalNCData->fvf_main_form_id]);
                if($factFormData){
                    //Enable factory manager approval form
                    $factorymgr_formid = $factFormData->fvf_main_form_id;
                    $updateSts = array(
                        "is_auditable" => 0
                    );
                    $this->db->where('audit_id', $fvf_main_audit_id);
                    $this->db->where('form_id', $factorymgr_formid);
                    $this->db->update('form_via_form_ifblock_status', $updateSts);
                }
            }

            $response = [
                'status' => 'success',
                'message' => 'Api called successfully',
                'Root'=> []
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 500);
        }
    }

    /**
     * API to delete admin manager and factory manager forms
     * based on respective approval/rejection actions
     */
    public function adminFactoryActionDelete_post()
    {
        try {
            // Get input parameters
            $user_id = $this->input->post("user_id");
            $audit_id = $this->input->post('audit_id');

            // Validate required parameters
            $param_req = ['user_id', 'audit_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'post');
            
            if ($param_error) {
                $this->response($param_error, 403);
                return;
            }

            // Authorization check (commented out but kept for reference)
            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) {
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
                return;
            }
            
            // Get audit data
            $auditData = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_main_audits",
                [
                    "fvf_main_audit_id" => $audit_id,
                    "deleted_at" => "0000-00-00 00:00:00"
                ],
                "fvf_main_audit_id, fvf_main_form_id, linked_mainaudit_id"
            );
            
            if (!$auditData) {
                $response = [
                    'status' => 'error',
                    'message' => 'No audit record found'
                ];
                $this->response($response, 404);
                return;
            }

            // Get form data
            $formData = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_main_forms",
                [
                    "fvf_main_form_id" => $auditData->fvf_main_form_id,
                    "deleted_at" => "0000-00-00 00:00:00"
                ],
                "fvf_main_form_id, linked_main_form"
            );
            
            if (!$formData || !$formData->linked_main_form) {
                $response = [
                    'status' => 'error',
                    'message' => 'No form record found'
                ];
                $this->response($response, 404);
                return;
            }

            // Find related forms
            $factoryMgrForm = $this->Form_ncassign_model->findFactoryManagerForm(["main_form_id" => $formData->linked_main_form]);
            $adminMgrForm = $this->Form_ncassign_model->findAdminManagerForm(["main_form_id" => $formData->linked_main_form]);

            // Process based on form type and status
            if ($auditData->fvf_main_form_id == $factoryMgrForm->fvf_main_form_id && $adminMgrForm) {
                $this->processFactoryManagerForm($auditData, $factoryMgrForm, $adminMgrForm);
            } 
            elseif ($auditData->fvf_main_form_id == $adminMgrForm->fvf_main_form_id && $factoryMgrForm) {
                $this->processAdminManagerForm($auditData, $adminMgrForm, $factoryMgrForm);
            }

            $response = [
                'status' => 'success',
                'message' => 'Bot based API called successfully',
                'Root' => []
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 500);
        }
    }

    /**
     * Process factory manager form actions
     */
    private function processFactoryManagerForm($auditData, $factoryMgrForm, $adminMgrForm)
    {
        $factoryAuditData = $this->db->select('fvf_main_audit_id, answer_option_value, answer, fvf_main_field_name, answer_remark')
            ->from('form_via_form_main_audit_answers')
            ->where('linked_mainaudit_id', $auditData->linked_mainaudit_id)
            ->where('fvf_main_form_id', $factoryMgrForm->fvf_main_form_id)
            ->where('fvf_main_field_type', 'Radio')
            ->order_by('created_at', 'desc')
            ->get()
            ->row();
        $factoryMgrStatus = ($factoryAuditData && $factoryAuditData->answer_option_value == 2) ? 'Rejected' : 'Approved';
        if ($factoryMgrStatus == 'Approved') {
            //$this->deleteFormAudit([$adminMgrForm->fvf_main_form_id], $auditData->linked_mainaudit_id, true); //codecommented @kiran@10102025
            //@kiran@10102025
            $this->enableReTriggerForm([$adminMgrForm->fvf_main_form_id], $auditData->linked_mainaudit_id);
            $this->updateIfblockStatus([$adminMgrForm->fvf_main_form_id], $auditData->linked_mainaudit_id, true);
            //end
        }
    }
    
    /**
     * Process admin manager form actions
     */
    private function processAdminManagerForm($auditData, $adminMgrForm, $factoryMgrForm)
    {
        $adminAuditData = $this->db->select('fvf_main_audit_id, answer_option_value, answer, fvf_main_field_name, answer_remark')
            ->from('form_via_form_main_audit_answers')
            ->where('linked_mainaudit_id', $auditData->linked_mainaudit_id)
            ->where('fvf_main_form_id', $adminMgrForm->fvf_main_form_id)
            ->where('fvf_main_field_type', 'Radio')
            ->order_by('created_at', 'desc')
            ->get()
            ->row();
        $adminMgrStatus = ($adminAuditData && $adminAuditData->answer_option_value == 2) ? 'Rejected' : 'Approved';
        if ($adminMgrStatus == 'Rejected') {
            //$this->deleteFormAudit([$factoryMgrForm->fvf_main_form_id], $auditData->linked_mainaudit_id, true); //codecommented @kiran@10102025
            //@kiran@10102025
            $this->enableReTriggerForm([$factoryMgrForm->fvf_main_form_id], $auditData->linked_mainaudit_id);
            $this->updateIfblockStatus([$factoryMgrForm->fvf_main_form_id], $auditData->linked_mainaudit_id, true);
            //end
        }
    }

    private function enableReTriggerForm($formIdArry,$linkedAuditId){
        // Set retrigger on
        $this->db->where_in('fvf_main_form_id', $formIdArry);
        $this->db->where('linked_mainaudit_id', $linkedAuditId);
        $this->db->update('form_via_form_main_audits', ["enable_audit_resubmission" => 1]);
    }
    private function updateIfblockStatus($formIdArry,$linkedAuditId,$isAuditable){
        // Update ifblock status
        $this->db->where_in('form_id', $formIdArry);
        $this->db->where('audit_id', $linkedAuditId);
        $this->db->update('form_via_form_ifblock_status', ['is_auditable' => $isAuditable ? 1 : 0]);
    }

    /**
     * Delete form audit and related data
     */
    private function deleteFormAudit($formIdArry, $linkedAuditId, $isAuditable)
    {
        $deleteData = ["deleted_at" => CURRENT_DATETIME];

        // Delete audit
        $this->db->where_in('fvf_main_form_id', $formIdArry);
        $this->db->where('linked_mainaudit_id', $linkedAuditId);
        $this->db->update('form_via_form_main_audits', $deleteData);

        // Delete answers
        $this->db->where_in('fvf_main_form_id', $formIdArry);
        $this->db->where('linked_mainaudit_id', $linkedAuditId);
        $this->db->update('form_via_form_main_audit_answers', $deleteData);

        // Update ifblock status
        $this->db->where_in('form_id', $formIdArry);
        $this->db->where('audit_id', $linkedAuditId);
        $this->db->update('form_via_form_ifblock_status', ['is_auditable' => $isAuditable ? 1 : 0]);

        $auditId = $this->Sitefunction->getAuditIdFromLinkedAuditId($linkedAuditId);
        if($auditId)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditId, 'application/controllers/api/v3/formviaform/FormNCassignApiController.php > deleteFormAudit');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }
    }

    /**
     * API to mark audit as Draft admin edit approval rejection
     * based on respective approval/rejection actions
     * @kiran@28092025
     */
    public function adminEditRejectMarkDraft_post()
    {
        try {
            // Get input parameters
            $user_id = $this->input->post("user_id");
            $audit_id = $this->input->post('audit_id');

            // Validate required parameters
            $param_req = ['user_id', 'audit_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'post');
            
            if ($param_error) {
                $this->response($param_error, 403);
                return;
            }

            // Authorization check (commented out but kept for reference)
            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) {
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
                return;
            }
            
            // Get audit data
            $auditData = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_main_audits",
                [
                    "fvf_main_audit_id" => $audit_id,
                    "deleted_at" => "0000-00-00 00:00:00"
                ],
                "fvf_main_audit_id, fvf_main_form_id, linked_mainaudit_id"
            );
            
            if (!$auditData) {
                $response = [
                    'status' => 'error',
                    'message' => 'No audit record found'
                ];
                $this->response($response, 404);
                return;
            }

            // Get form data
            $formData = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_main_forms",
                [
                    "fvf_main_form_id" => $auditData->fvf_main_form_id,
                    "deleted_at" => "0000-00-00 00:00:00"
                ],
                "fvf_main_form_id, linked_main_form"
            );
            if (!$formData || !$formData->linked_main_form) {
                $response = [
                    'status' => 'error',
                    'message' => 'No form record found'
                ];
                $this->response($response, 404);
                return;
            }

            //Find Admin Edit approval form
            $adminEditForm = $this->Form_ncassign_model->findAdminEditApprovalForm(["main_form_id" => $formData->linked_main_form]);
            if (!$adminEditForm) {
                $response = [
                    'status' => 'error',
                    'message' => 'No Admin Edit approval form found'
                ];
                $this->response($response, 404);
                return;
            }

            if($auditData->fvf_main_form_id != $adminEditForm->fvf_main_form_id){
                $response = [
                    'status' => 'error',
                    'message' => 'This audit is not related to Admin Edit approval form'
                ];
                $this->response($response, 400);
                return;
            }

            //Check admin edit approval audit approval rejected
            $adminAuditData = $this->db->select('fvf_main_audit_id, answer_option_value, answer, fvf_main_field_name, answer_remark')
                ->from('form_via_form_main_audit_answers')
                ->where('fvf_main_audit_id', $auditData->fvf_main_audit_id)
                ->where('fvf_main_form_id', $adminEditForm->fvf_main_form_id)
                ->where('fvf_main_field_type', 'Radio')
                ->order_by('created_at', 'desc')
                ->get()
                ->row();
            $adminMgrStatus = ($adminAuditData && $adminAuditData->answer_option_value == 2) ? 'Rejected' : 'Approved';
            if ($adminMgrStatus != 'Rejected') {

                if($adminMgrStatus == 'Approved'){
                    // Mark audit as approved if already approved
                    $this->db->where('fvf_main_audit_id', $auditData->linked_mainaudit_id);
                    $this->db->where('deleted_at', '0000-00-00 00:00:00');
                    $this->db->update('form_via_form_main_audits', ["approve_status" => 1, 'approver_id' => $user_id, 'approved_at' => CURRENT_DATETIME]);
                }

                $response = [
                    'status' => 'error',
                    'message' => 'Admin Edit approval is not rejected'
                ];
                $this->response($response, 400);
                return;
            }

            $this->db->trans_start();

            // Mark audit as draft as Admin Edit approval rejection
            $this->db->where('fvf_main_audit_id', $auditData->linked_mainaudit_id);
            $this->db->where('deleted_at', '0000-00-00 00:00:00');
            $this->db->update('form_via_form_main_audits', ['is_draft_save' => 1, "approve_status" => 0]);

            //Delete This audit because admin edit approval rejection
            // $this->db->where('fvf_main_audit_id', $auditData->fvf_main_audit_id);
            // $this->db->where('deleted_at', '0000-00-00 00:00:00');
            // $this->db->update('form_via_form_main_audits', ['deleted_at' => CURRENT_DATETIME]);
            
            // $this->db->where('fvf_main_audit_id', $auditData->fvf_main_audit_id);
            // $this->db->where('deleted_at', '0000-00-00 00:00:00');
            // $this->db->update('form_via_form_main_audit_answers', ['deleted_at' => CURRENT_DATETIME]);

            //@kiran@10102025
            $this->enableReTriggerForm([$adminEditForm->fvf_main_form_id], $auditData->linked_mainaudit_id);
            $this->updateIfblockStatus([$adminEditForm->fvf_main_form_id], $auditData->linked_mainaudit_id, false);
            //end
            

            // Mark last section answers as draft
            $lastSection = $this->db->select('fvf_section_id')
                ->from('form_via_form_main_sections')
                ->where('fvf_main_form_id', $adminEditForm->linked_main_form)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->order_by('order_sequence', 'desc')
                ->limit(1)
                ->get()
                ->row();
            if ($lastSection) {
                $this->db->where('fvf_main_audit_id', $auditData->linked_mainaudit_id);
                $this->db->where('fvf_section_id', $lastSection->fvf_section_id);
                $this->db->where('deleted_at', '0000-00-00 00:00:00');
                $this->db->update('form_via_form_main_audit_answers', ['is_draft_answer' => 1]);
            }

            $this->db->trans_complete();

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditData->linked_mainaudit_id,'application/controllers/api/v3/formviaform/FormNCassignApiController.php > adminEditRejectMarkDraft_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            $response = [
                'status' => 'success',
                'message' => 'Bot based API called successfully (Admin Rejected)',
                'Root' => []
            ];
            $this->response($response, 200);

        } catch (Exception $e) {

            $this->db->trans_rollback();
            
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 500);
        }
    }
}
?>