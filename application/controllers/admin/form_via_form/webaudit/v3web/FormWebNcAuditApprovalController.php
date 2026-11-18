<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class FormWebNcAuditApprovalController extends CI_Controller{
    
    

    public function __construct(){
        parent::__construct();
        // $this->load->model('AuditDashModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) && !$is_open_url) {
            redirect("login", 'refresh');die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    public function getQueryStringFilter()
    {
        $getParams = $_GET;
        if(isset($getParams['clearfilter']))
        {
            unset($getParams['clearfilter']);
        }

        //@mitesh@20072026#TTM_Search - Strip general_search from GET so it is not mixed into filter_json
        $general_search = '';
        if (isset($getParams['general_search'])) {
            $general_search = trim((string) $getParams['general_search']);
            unset($getParams['general_search']);
        }

        $filteredParams = array_filter((is_array($getParams)?$getParams:[]), function($value) {
            return !empty($value);
        });
        
        $requestHeader = [
            //'filter_json'=>json_encode($filteredParams)
            //@kiran@25062024#ncapprovalweb
            'filter_json'=>$filteredParams ? json_encode($filteredParams) : ''
        ];
        //@mitesh@20072026#TTM_Search - Pass general_search header independently for NC Approval Audits list
        if ($general_search !== '') {
            $requestHeader['general_search'] = $general_search;
        }

        return $requestHeader;
    }

    public function getDynamicLabel(){
        // @mitesh@21062024-ttm_secondary_form_view = create common function to get dynamic label via model
        return $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
    }

    
//@mitesh-30052024 Tasktome-NC Audit List
    public function ncAuditApprovalTaskList(){ 
        $requestHeader = $this->getQueryStringFilter();

        $dynamic_labels = $this->getDynamicLabel();
        //echo "hello";die;
        $no_header_enable = 0;
        if(!isset($dynamic_labels->tab_nc_audit_approval)){
            redirect(site_url().'admin/web/formviaform/tasktome/nc-list');
            exit;
        }

        set_ttm_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

        $filter_status = '1';
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list-audits-approval?user_id=" . $this->user_id ."&module_id=".$this->module_id ."&offset=0&filter_status=".$filter_status;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization,'return',$requestHeader); 
        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_audits_approval',['nc_list' => $data->Root,'offset' => $data->offset,'is_more_data' => $data->is_more_data,'activebtn' => 'nc-audit-approval-list','dynamic_labels'=>$dynamic_labels,'no_header_enable'=>$no_header_enable]);
    }

    //@gunjan-01072024 load more call for Tasktome-NC Audit Approval List
    public function ncTaskAuditListFilter()
    { 
        $newURL = $this->input->post('newUrl');
        if($newURL)
        {
            set_ttm_previous_url_cookie($newURL);//@mitesh-17062024-To set previous url as filtered url for TTM filter
        }
        //echo "hello";die;
        $offset = $this->input->post('offset');
        $requestHeader = $this->getRequestFilter();
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list-audits-approval?user_id=" . $this->user_id ."&module_id=".$this->module_id ."&offset=" . $offset;
        $nc_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization,'return',$requestHeader);
        $dynamic_labels = $this->getDynamicLabel();
        $view = $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_audit_approval_data',[
            'nc_list'=>$nc_list->Root,
            'dynamic_labels'=>$dynamic_labels
        ],TRUE);

        $nc_list->view = $view;

        echo json_encode($nc_list);
    }

    public function getRequestFilter()
    {
        $requestHeader = [];
        $filterData = $this->input->post('filter');
        if(isset($filterData['checksheet_name']) && $filterData['checksheet_name']) {
            $requestHeader['checksheet_name'] = $filterData['checksheet_name'];
        }
        if(isset($filterData['ticket_no']) && $filterData['ticket_no']) {
            $requestHeader['ticket_no'] = $filterData['ticket_no'];
        }
        if(isset($filterData['main_answer']) && $filterData['main_answer']) {
            $requestHeader['main_answer'] = $filterData['main_answer'];
        }
        if(isset($filterData['auditor_name']) && $filterData['auditor_name']) {
            $requestHeader['auditor_name'] = $filterData['auditor_name'];
        }
        if(isset($filterData['resource_name']) && $filterData['resource_name']) {
            $requestHeader['resource_name'] = $filterData['resource_name'];
        }
        if(isset($filterData['unique_no']) && $filterData['unique_no']) {
            $requestHeader['unique_no'] = $filterData['unique_no'];
        }
        if(isset($filterData['filter_status']) && $filterData['filter_status'] !=  '') {
            $requestHeader['filter_status'] = $filterData['filter_status'];
        }

        //@mitesh@20072026#TTM_Search - Read listing quick search from AJAX POST for NC Approval Audits
        $general_search = trim((string) $this->input->post('general_search'));

        if($requestHeader)
        {
            $requestHeader = [
                'filter_json'=>json_encode($requestHeader)
            ];
        } else {
            $requestHeader = [];
        }

        //@mitesh@20072026#TTM_Search - Keep general_search outside filter_json
        if ($general_search !== '') {
            $requestHeader['general_search'] = $general_search;
        }

        return $requestHeader?$requestHeader:null;
    }

    public function ncAuditTaskListDetail($audit_id)
    {
        $dynamic_labels = $this->getDynamicLabel();
        $no_header_enable = 0;
        if (!isset($dynamic_labels->tab_nc_audit_approval)) {
            redirect(site_url().'admin/web/formviaform/tasktome/nc-list');
            exit;
        }

        // Set default filter status and offset
        $filter_status = '1';
        $offset = '0';
        $pagelimit = '';
        // Check for 'screen' parameter
        $screen = $this->input->get('screen'); //@maulik@13062024 get screen parameter
        if ($screen === 'tabular_view') {
            $offset = '';
            $pagelimit = '500';  // Set offset to blank to fetch all data
        }

        // @gunjan-03072024 - NC audit data which has sent for approval status
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-sentforapproval-list?audit_id={$audit_id}&user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset={$offset}&filter_status={$filter_status}&pagelimit={$pagelimit}";
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');

        // echo "<pre>";
        // print_r($data);
        // die;

        //@mitesh@12092025#TTMDynamicButtonForNCAuditApproval
        $dynamicButton = false;
        if($data->Root && isset($data->Root[0]->fvf_main_form_id) && $data->Root[0]->fvf_main_form_id)
        {
            $form_id = $data->Root[0]->fvf_main_form_id;
            $nc_id = $data->Root[0]->nc_id;
            $section_id = $data->Root[0]->fvf_section_id;

            $dynamicButtonData = $this->db->select('title as button_name,url as button_url,checksheet_id,disp_new_tab')
                    ->from('modules_url')
                    ->where('module_id' , $this->module_id)
                    ->where('checksheet_id' , $form_id)
                    ->where('is_button_location',13)
                    ->where('button_url_type','1')
                    ->where("url != '' AND url IS NOT NULL")
                    ->get()
                    ->result();

            if($dynamicButtonData)
            {
                $dynamicButton = true;
                foreach($dynamicButtonData as $dynamicButtons)
                {
                    $dynamicButtons->button_url = str_replace(
                        ['{audit_id}', '{module_id}', '{nc_id}', '{form_id}', '{section_id}'],
                        [$audit_id, $this->module_id, $nc_id, $form_id, $section_id],
                        $dynamicButtons->button_url
                    );
                }
            }
        }
        //end@mitesh@12092025#TTMDynamicButtonForNCAuditApproval

        $grouped = [];
        foreach ($data->Root as $row) {
            if($row->option_nc_form_id)
            {
                $grouped[$row->option_nc_form_id][] = $row;
            }
            else
            {
                $grouped['normal_nc'][] = $row;
            }
        }

        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_approval_detail', [
            'nc_list' => $data->Root,
            'grouped' => $grouped,
            'offset' => $data->offset,
            'is_more_data' => $data->is_more_data,
            'activebtn' => 'nc-list',
            'dynamic_labels' => $dynamic_labels,
            'no_header_enable' => $no_header_enable,
            'screen' => $screen,
            'audit_id'=>$audit_id,
            'dynamic_button'=>$dynamicButton,//@mitesh@12092025#TTMDynamicButtonForNCAuditApproval
            'dynamicButtonData'=>$dynamicButtonData//@mitesh@12092025#TTMDynamicButtonForNCAuditApproval
        ]);
    }

    //@gunjan@03072024-function for Approving or rejecting NC audits for in bulk
    public function formviaformApproveRejectAuditBackup()
    {
        $ids = $this->input->post('approveAudit');
        //$auditId = $this->input->post('auditId'); 
        $userId = $this->input->post('userId'); 
        $action = $this->input->post('action');
        $currentDateTime = date("Y-m-d H:i:s");
        $nc_approver_remark = '';
        $sentForApproval = 1;
        //die;
        if (!empty($ids)) {
            foreach ($ids as $ids) { 

                if ($action == 'Approve') {
                    $status = 1; 
                } elseif ($action == 'Reject') {
                    $status = 2; 
                }
                $is_remark_checked = 2;

                $post_data = array("fvf_main_ans_id"=>$ids,"nc_approve_status"=>$status,"nc_approver_remark"=>$nc_approver_remark,"user_id"=>$this->user_id,"sentForApproval"=>$sentForApproval,"is_remark_checked"=>$is_remark_checked);
                $url  = site_url()."api/v2/formviaform/task/nc-approve-submit";
                $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");
                if($api_response && $api_response->status == "error"){
                    $this->session->set_flashdata('error', $api_response->message);
                    redirect($_SERVER['HTTP_REFERER']);
                }
                // Insert into form_via_form_nc_approvers table
                    // $insert_data = array(
                    //     'fvf_main_ans_id' => $ids,
                    //     'nc_approver_id' => $userId,
                    //     'nc_approve_status' => $status,
                    //     'nc_approval_stage' => 1,
                    //     'nc_audit_type' => 'main',
                    //     'created_at' => $currentDateTime
                    // );
                    
                    // $this->db->insert('form_via_form_nc_approvers', $insert_data); 

                $updateAuditStatus = array("is_remark_checked" => $is_remark_checked);
                $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$ids,$updateAuditStatus);

                $auditIdQueue = $this->Sitefunction->getAuditId($ids);
                if($auditIdQueue)
                {
                    //@mitesh@16122025#ProcessQueueForFvfCombined
                    $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > remarkViewStatus');
                    //end@mitesh@16122025#ProcessQueueForFvfCombined
                }
            } 
            $url = $_SERVER['HTTP_REFERER'];
            $this->session->set_flashdata('success', 'Selected audit successufully updated');
            redirect($url,'refresh');die();
        }
        else
        {
            $url = $_SERVER['HTTP_REFERER'];
            $this->session->set_flashdata('error', 'Please select checkbox.');
            redirect($url,'refresh');die();
        }
        
    }

    //@mitesh@18052026 - New functionality for rejecting individual NCs with remarks
    public function formviaformApproveRejectAudit()
    {
        $ids = $this->input->post('approveAudit');
        $action_dropdown = $this->input->post('action_dropdown');
        $remark_input = $this->input->post('remark_input');

        $userId = $this->input->post('userId'); 
        $currentDateTime = date("Y-m-d H:i:s");
        $nc_approver_remark = '';
        $sentForApproval = 1;
        
        if (!empty($ids)) {
            $has_error = false;
            $msg = '';
            foreach ($ids as $ans_id) {
                $action = isset($action_dropdown[$ans_id]) ? $action_dropdown[$ans_id] : 'Approve';
                $status = ($action == 'Reject') ? 2 : 1;
                $reject_remark = ($status == 2 && isset($remark_input[$ans_id]) && !empty($remark_input[$ans_id])) ? $remark_input[$ans_id] : '';
                $is_remark_checked = 2;

                $post_data = array(
                    "fvf_main_ans_id"=>$ans_id,
                    "nc_approve_status"=>$status,
                    "nc_approver_remark"=>$nc_approver_remark,
                    "user_id"=>$this->user_id,
                    "sentForApproval"=>$sentForApproval,
                    "is_remark_checked"=>$is_remark_checked,
                    "rejection_remark"=>$reject_remark 
                );

                $url  = site_url()."api/v2/formviaform/task/nc-approve-submit";
                $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");
                if($api_response && $api_response->status == "error"){
                    $has_error = true;
                    $msg = $api_response->message;
                }
            }
            if($has_error){
                $this->session->set_flashdata('error', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
            else{
                $this->session->set_flashdata('success', "Selected audits successfully updated.");
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
        else
        {
            $url = $_SERVER['HTTP_REFERER'];
            $this->session->set_flashdata('error', 'Please select checkbox.');
            redirect($url,'refresh');die();
        }
        
    }

    //@end

    
}
?>