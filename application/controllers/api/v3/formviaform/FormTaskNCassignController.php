<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//@kiran@09092025#ncassigntab_itc
class FormTaskNCassignController extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
        $this->load->model('v3/Form_task_model');
    }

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

            $headers = $this->input->request_headers();
            $filter_json = json_decode($headers['filter_json']);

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
            
            $audits = $this->Form_task_model->auditsNCassignList($arg);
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

        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
}
?>