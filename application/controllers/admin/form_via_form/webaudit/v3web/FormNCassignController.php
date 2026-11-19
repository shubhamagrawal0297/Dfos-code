<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
//@kiran@10092025#ncassigntab_itc
class FormNCassignController extends CI_Controller{
    
    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }
    
    public function __destruct() {
        // Close database connection if it exists
        if (isset($this->db) && is_object($this->db)) {
            $this->db->close();
        }
    }

    //@kiran@09092025#ncassigntab_itc
    public function ncAssignAuditList(){
        $data = [];
        $filter_status = 4;
        $offset = 0;
        $requestHeader = $this->getQueryStringFilter();
        if (!$requestHeader['filter_json']):
            $headerPrm = array("filter_status" => $filter_status);
            $requestHeader['filter_json'] = json_encode($headerPrm);
        endif;
        $url = site_url() . "api/v3/formviaform/task-to-me/ncassign/audit-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&filter_status=" . $filter_status . "&offset=" . $offset;
        $apidata = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $activebtn = 'nc-assign-list';
        $dynamic_labels = $this->getDynamicLabel();
        $data['audits'] = $apidata->Root;
        $data['activebtn'] = $activebtn;
        $data['dynamic_labels'] = $dynamic_labels;
        $data['offset'] = $offset;
        $data['is_more_data']  =  $apidata->is_more_data;
        $this->load->view('form_via_form/webaudit/tasktome/ncassign/task_to_me_ncassign_list',$data);
    }
    public function ncAssignAuditListFilter()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }
        $offset = $this->input->post('offset');
        $requestHeader = $this->getRequestFilter();
        $url = site_url() . "api/v3/formviaform/task-to-me/ncassign/audit-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset;
        $nc_approvallist = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $dynamic_labels = $this->getDynamicLabel();
        $view = $this->load->view('form_via_form/webaudit/tasktome/ncassign/task_to_me_audit_ncassign_list_data', [
            'approvals' => $nc_approvallist->Root,
            'dynamic_labels' => $dynamic_labels
        ], TRUE);

        $nc_approvallist->view = $view;

        echo json_encode($nc_approvallist);
    }
    public function ncAssignAuditListDetail($audit_id){
        $data = [];
        // Ensure database library is loaded in constructor if not already
        $url = site_url() . "api/v3/formviaform/task-to-me/ncassign/audit-detail?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $audit_id. "&module_id=".$this->module_id;
        $apiData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['answers'] = $apiData->audit_questions;
        $data['closureform_questions'] = $apiData->closureform_questions;
        $data['audit_id'] = $audit_id;
        $data['factoryAuditData'] = $apiData->factoryAuditData;
        $data['obtained_score_percentage'] = $apiData->obtained_score_percentage; //@kiran@29092025 - Find obtained score percentage  
        $this->load->view('form_via_form/webaudit/tasktome/ncassign/task_to_me_ncassign_detail',$data);
    }
    public function getAssignNcModal($answer_id){
        
        $data = [];
        $answerjson = $this->input->post('answerJson');
        $answerjsonData = $answerjson ? json_decode($answerjson) : [];

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "JSON parse error: " . json_last_error_msg();
            die();
        }

        $area_id = $answerjsonData->area_id ? $answerjsonData->area_id : 0;
        $this->db->from('users')
            ->select('user_id, CONCAT(firstname, " ", lastname) as name')
            ->where('user_status', 0)
            ->where('user_role !=', 2)
            ->where('department','NC') //ITC based condition
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where("FIND_IN_SET('".$this->module_id."', user_modules) !=", 0);
        if($area_id){
            $this->db->where("user_id IN (SELECT user_id FROM user_areas WHERE area_id = {$area_id})");
        }
        $usersQ = $this->db->get();
        $users = $usersQ->result();

        $data['nc_users'] = $users;
        $data['answerData'] = $answerjsonData;
        $data['answer_id'] = $answer_id;
        $this->load->view('form_via_form/webaudit/tasktome/ncassign/assign_nc_modal',$data);
    }
    public function ncAssignStore(){
        $fvf_main_ans_id = $this->input->post('fvf_main_ans_id');
        $task_responsibility_id = $this->input->post('task_responsibility_id');
        $task_remark = $this->input->post('task_remark');
        $task_target_date = $this->input->post('task_target_date');
        if(!$task_responsibility_id || !$fvf_main_ans_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $fvf_main_ans_id = base64_decode($fvf_main_ans_id);

        $post_data = array(
            "user_id" => $this->user_id,
            "fvf_main_ans_id" => $fvf_main_ans_id,
            "task_responsibility_id" => $task_responsibility_id,
            "task_remark" => $task_remark,
            "task_target_date" => $task_target_date
        );
        $url  = site_url() . "api/v3/formviaform/task-to-me/ncassign/assign-nc";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization,'return');

        $this->session->set_flashdata($api_response->status, $api_response->message ? $api_response->message : 'Something went wrong');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function getApproveNcModal($answer_id){
        
        $data = [];
        $answerjson = $this->input->post('answerJson');
        $answerjsonData = $answerjson ? json_decode($answerjson) : [];
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "JSON parse error: " . json_last_error_msg();
            die();
        }

        $factoryauditdata = $this->input->post('factoryauditdata');
        $factoryauditdata = $factoryauditdata ? json_decode($factoryauditdata) : false;
        
        $apr_type = $this->input->post('apr_type');
        $data['answerData'] = $answerjsonData;
        $data['apr_type'] = $apr_type;
        $data['factoryauditdata'] = $factoryauditdata;

        $this->load->view('form_via_form/webaudit/tasktome/ncassign/approve_nc_modal',$data);
    }
    public function ncassignApproveStore(){
        $fvf_main_ans_id = $this->input->post('fvf_main_ans_id');
        $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
        $nc_approve_status = $this->input->post('nc_approve_status');
        $nc_approver_remark = $this->input->post('nc_approver_remark');
        $nc_approver_remark = $this->input->post('nc_approver_remark');
        $apr_type = $this->input->post('apr_type');
        $approver_id = $this->user_id;

        if(!$approver_id || !$fvf_main_ans_id || !$nc_approve_status || !$apr_type || !$fvf_main_audit_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $fvf_main_ans_id = base64_decode($fvf_main_ans_id);
        $fvf_main_audit_id = base64_decode($fvf_main_audit_id);
        $apr_type = base64_decode($apr_type);
        
        $approve_stag = 1; //qps_approval
        if($apr_type == 'ops_approval'){
            $approve_stag = 2;
        }else if($apr_type == 'cps_approval'){
            $approve_stag = 3;
        }
        
        $post_data = array(
            "user_id" => $this->user_id,
            "fvf_main_ans_id"=>$fvf_main_ans_id,
            "fvf_main_audit_id"=>$fvf_main_audit_id,
            "nc_approve_status"=>$nc_approve_status,
            "nc_approver_remark"=>$nc_approver_remark,
            "nc_approver_id"=>$approver_id,
            "nc_approval_stage"=> $approve_stag,
        );
        $url  = site_url() . "api/v3/formviaform/task-to-me/ncassign/approve-nc";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization,'return');

        $this->session->set_flashdata($api_response->status, $api_response->message ? $api_response->message : 'Something went wrong');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    //Common functions
    function getQueryStringFilter(){
        $getParams = $_GET;
        if (isset($getParams['clearfilter'])) {
            unset($getParams['clearfilter']);
        }
        $filteredParams = array_filter((is_array($getParams)?$getParams:[]), function ($value) {
            return !empty($value);
        });
        $requestHeader = [
            'filter_json' => $filteredParams ? json_encode($filteredParams) : ''
        ];
        return $requestHeader;
    }
    function getDynamicLabel(){
        return $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
    }
    function getRequestFilter(){
        $requestHeader = [];
        $filterData = $this->input->post('filter');
        if (isset($filterData['checksheet_name']) && $filterData['checksheet_name']) {
            $requestHeader['checksheet_name'] = $filterData['checksheet_name'];
        }
        if (isset($filterData['ticket_no']) && $filterData['ticket_no']) {
            $requestHeader['ticket_no'] = $filterData['ticket_no'];
        }
        if (isset($filterData['main_answer']) && $filterData['main_answer']) {
            $requestHeader['main_answer'] = $filterData['main_answer'];
        }
        if (isset($filterData['auditor_name']) && $filterData['auditor_name']) {
            $requestHeader['auditor_name'] = $filterData['auditor_name'];
        }
        if (isset($filterData['resource_name']) && $filterData['resource_name']) {
            $requestHeader['resource_name'] = $filterData['resource_name'];
        }
        if (isset($filterData['unique_no']) && $filterData['unique_no']) {
            $requestHeader['unique_no'] = $filterData['unique_no'];
        }
        if (isset($filterData['filter_status']) && $filterData['filter_status'] !=  '') {
            $requestHeader['filter_status'] = $filterData['filter_status'];
        }

        if ($requestHeader) {
            $requestHeader = [
                'filter_json' => json_encode($requestHeader)
            ];
        }

        return $requestHeader ? $requestHeader : null;
    }
    //end@kiran

    //@kiran@29092025 - answer detail modal
    public function getAnswerdetailModel($answer_id){
        $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
        if(!$fvf_main_audit_id || !$answer_id){ 
            echo "Invalid data found.";
            die();
        }
        $data = [];
        $url = site_url() . "api/v3/formviaform/audit-detail/".$fvf_main_audit_id."?user_id=" . $this->user_id . "&fvf_main_ans_id=" . $answer_id;
        $apiData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['answerData'] = !empty($apiData->audit_detail) ? $apiData->audit_detail[0] : false;
        $data['fvf_main_ans_id'] = $answer_id;
        $this->load->view('form_via_form/webaudit/tasktome/ncassign/answer_detail_modal',$data);
    }
    //end@kiran
}
?>