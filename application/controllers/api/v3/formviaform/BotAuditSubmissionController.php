<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
//@kiran@22052025#botcallsubmit - BOT call on audit submit
class BotAuditSubmissionController extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('authorizationcheck');
    }
    
    //@kiran@22052025#botcallsubmit - BOT call on audit submit
    public function botHandleSubmission_post(){
        try {
            
            $user_id = $this->input->post("user_id");
            $auditor_id = $this->input->post("auditor_id");
            $audit_id = $this->input->post("audit_id");
            $fvf_section_id = $this->input->post("fvf_section_id");
            $isFreshAudit = $this->input->post("isFreshAudit");
            $is_final_audited = $this->input->post("is_final_audited");
            $isAuditEditMode = $this->input->post("isAuditEditMode");
            //log_message("debug","bot-api-data".json_encode($_POST));
            //Token parameter
            $token = $this->input->post("token");
            $dag_run_id = $this->input->post("dag_run_id");

            $nc_id = $this->input->post("nc_id");//@kiran@05062025#ncauditsclosurestatus

            $param_req = ['dag_run_id','audit_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
            if ($param_error) :
                $this->response($param_error, 403);
            endif;

            $tokenMatch = $this->Sitefunction->encrypt($dag_run_id);
            if($token != $tokenMatch){
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            }

            $auditData = $this->getAuditData($audit_id); 
            if (!$auditData) :
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $linked_mainaudit_id = $auditData->linked_mainaudit_id;

            // @kiran@02052025 - 378256 - Insert "Hide Question Field" row during form auditing and set the default answer to N/A
            if ($is_final_audited == 1 && !$isAuditEditMode)
            {
                $this->db->from("form_via_form_main_fields fq")
                ->join('form_via_form_main_sections fs', 'fs.fvf_section_id = fq.fvf_section_id')
                ->select('
                    fq.fvf_main_field_id,
                    fq.fvf_section_id,
                    fq.fvf_main_form_id,
                    fq.fvf_main_field_name,
                    fq.fvf_main_field_type,
                    fs.fvf_section_name
                ')
                ->where('fq.fvf_main_form_id', $auditData->fvf_main_form_id)
                ->where('fq.is_hide_question', 1)
                ->where('fq.deleted_at', '0000-00-00 00:00:00')
                ->where('fs.deleted_at', '0000-00-00 00:00:00');
                $hideQuestions = $this->db->get()->result();
                if (!empty($hideQuestions)) {
                    $insertHideQn = [];
                    foreach ($hideQuestions as $hideQn) {
                        $insertHideQn[] = [
                            "user_id" => $auditData->user_id,
                            "fvf_main_audit_id" => $auditData->fvf_main_audit_id,
                            "fvf_main_form_id" => $hideQn->fvf_main_form_id,
                            "fvf_main_field_id" => $hideQn->fvf_main_field_id,
                            "fvf_main_field_name" => $hideQn->fvf_main_field_name,
                            "fvf_main_field_type" => $hideQn->fvf_main_field_type,
                            "answer" => "NA",
                            "fvf_section_id" => $hideQn->fvf_section_id,
                            "fvf_section_name" => $hideQn->fvf_section_name ?: "",
                            "linked_mainaudit_id" => $linked_mainaudit_id ?: 0,
                            "is_secondary_audit" => $auditData->is_secondary_audit ?: 0,
                            "monthyear" => $requireYearMonth ?? null,
                            "section_repeat_id" => 0,
                            "is_hide_question" => 1, //@kiran@26032026
                            "created_at" => CURRENT_DATETIME
                        ];
                    }
                    $this->db->insert_batch('form_via_form_main_audit_answers', $insertHideQn);
                }
            }
            // end@kiran@02052025

            //@kiran@21052025 - 382872 - In the form via form tables, I need a column: previous_form_audit_id so there is a link between audit ids between adjacent forms instead of just the linked_mainaudit_id.
            $previousAuditData = null;
            if($isFreshAudit == 1 && $linked_mainaudit_id && !$isAuditEditMode){
                $this->load->model('v3/Form_audit_model');
                $previousAuditData = $this->Form_audit_model->findPreviousFormAuditID([
                    'fvf_main_form_id' => $auditData->fvf_main_form_id,
                    'linked_main_form' => $auditData->linked_main_form,
                    'linked_mainaudit_id' => $linked_mainaudit_id
                ]);
                if($previousAuditData){
                    $updatePreData = array(
                        "previous_audit_id" => $previousAuditData['previous_audit_id'],
                        "previous_form_id" => $previousAuditData['previous_form_id'],
                    );
                    $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$audit_id,$updatePreData);
                }
            }
            //End@kiran@21052025

            //@kiran@05062025#ncauditsclosurestatus - 386659 - The NC Audits tab displays the status based on the NC closure form workflow status
            if($nc_id && $isFreshAudit == 1){
                $updatencaudit = array("closureform_audit_id"=>$audit_id);
                $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$nc_id,$updatencaudit);

                $auditIdQueue = $this->Sitefunction->getAuditId($nc_id);
                if($auditIdQueue)
                {
                    //@mitesh@16122025#ProcessQueueForFvfCombined
                    $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v3/formviaform/BotAuditSubmissionController.php > botHandleSubmission_post > FOR NC');
                    //end@mitesh@16122025#ProcessQueueForFvfCombined
                }
            }
            //end

            //@kiran@19062025#combinedtablebotcall - 387970 - Need to call this dag and pass audit id and url on any form audit, edit of an audit, or deletion in an audit:
            if($is_final_audited == 1){
                $this->load->model('v3/BotModel');
                $botdataarg = array(
                    "audit_id" => $audit_id,
                    "url" => site_url()
                );
                $this->BotModel->auditSubmitCombinedTableBotStatic($botdataarg);
            }
            //end

            //@kiran@12072025 - Need to call ifblock api in this bot because the sometime ifblock api is not called in android in hulnesa
            // if($is_final_audited == 1 && !$isAuditEditMode){
            //     $this->load->model("v3/Form_audit_model");
            //     $this->Form_audit_model->fnIfblockApiCall($user_id, $audit_id);
            // }
            //end

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($audit_id,'application/controllers/api/v3/formviaform/BotAuditSubmissionController.php > botHandleSubmission_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
            
            $response = [
                'status' => 'success',
                'message' => 'Audit Data-updated Successfully',
                'Root' => ["audit_id"=>$audit_id]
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
    
    protected function getAuditData($fvf_main_audit_id)
    { 
        $this->db->select('a.*, f.fvf_main_form_name,f.linked_main_form');
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'a.fvf_main_form_id = f.fvf_main_form_id', 'left');
        $this->db->where('a.fvf_main_audit_id', $fvf_main_audit_id);
        $query = $this->db->get();
        if (!$query->num_rows() > 0) {
            return false;
        }
        return $query->row();
    }
}
?>