<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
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
            $isFreshAudit = $this->input->post("isFreshAudit");
            $is_final_audited = $this->input->post("is_final_audited");

            //Token parameter
            $token = $this->input->post("token");
            $dag_run_id = $this->input->post("dag_run_id");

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

            //@kiran@21052025 - 382872 - In the form via form tables, I need a column: previous_form_audit_id so there is a link between audit ids between adjacent forms instead of just the linked_mainaudit_id.
            $previousAuditData = null;
            if($isFreshAudit == 1 && $linked_mainaudit_id){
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