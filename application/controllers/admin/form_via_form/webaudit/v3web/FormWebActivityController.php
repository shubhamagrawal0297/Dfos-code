<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class FormWebActivityController extends CI_Controller{
    
    

    public function __construct(){
        parent::__construct();
        $this->load->model('AuditDashModel');
        
        //@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails
        $is_open_url = $this->input->get('is_open_url') ?: $this->input->post('is_open_url');

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) && !$is_open_url) {
            redirect("login", 'refresh');die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    //Created for audit activity detail new screen #vipin@15Mar2024
    public function activityDetail($auditId){
        $is_supplier_report = $this->input->get('is_supplier_report') ?? 0;
        // #tasktomeViewButton #vipin@04Apr2024
        $screentype = $this->input->get('screentype') ?? '';
        //vipin@11Apr2024
        $redirect = $this->input->get('redirect') ?? '';
        $url = site_url() . "api/v3/formviaform/audit-detail/".$auditId."?user_id=" . $this->user_id ."&is_supplier_report=".$is_supplier_report;
        $activity_details = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        if($activity_details->other_data->approval_data->is_approval_history == 1):
            $aprhistory = site_url()."api/v3/formviaform/approval-history?user_id=".$this->user_id."&audit_id=".$auditId;
            $approvalhistory = $this->Sitefunction->callAPI("GET",$aprhistory,"",$this->Authorization);
        endif;

        #subformList #vipin@04Apr2024
        $urlsub  = site_url() . "api/v2/formviaform/subform/list?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $auditId . "&fvf_main_form_id=" . $activity_details->other_data->fvf_main_form_id;
        $subformlist = $this->Sitefunction->callAPI("GET", $urlsub, "", $this->Authorization);


        $labelApi = site_url()."api/v3/common/dynamiclabel/label-list?user_id=".$this->user_id."&module_id=".$this->module_id."&is_flag=1";
        $labelData = $this->Sitefunction->callAPI("GET",$labelApi,"","");
        if(empty($labelData)){
            $labelData = (object) array(
                "approval_date_details" => "Approval Date",
                "approved_by_details" => "Approved By",
                "approval_remark_details" => "Approval Remark",
                "approval_status_details" => "Approval Status",
                "audit_qr_details" => "Audit QR",
                "audit_date_details" => "Audit Date",
                "submitted_by_details" => "Submitted By",
                "submission_duration_details" => "Submission Duration",
                "app_question" => "Question",
                "app_answer" => "Answer",
                "main_form_answer" => "Main Form Answer"
            );
        }
        //vipin@11Apr2024
        if($redirect == 'tasktome_nc'){
            $redirect_url = site_url() . "admin/web/formviaform/tasktome/nc-list";
        }
        if($redirect == 'tasktome_sub'){
            $redirect_url = site_url() . "admin/web/formviaform/tasktome/sub-form-list";
        }
        if($redirect == 'tasktome_secondary'){
            $redirect_url = site_url() . "admin/web/formviaform/tasktome/secondary-form-list";
        }
        if($redirect == 'tasktome_nc_audit_list'){
            $redirect_url = site_url() . "admin/web/formviaform/tasktome/nc-audit-list-detail/{$auditId}";
        }
        #subformList #vipin@04Apr2024
        $this->load->view('form_via_form/webaudit/activity/audit_activity_detail',['activity_details' => $activity_details,'auditId' => $auditId,"approvalhistory"=>$approvalhistory,"labelData"=>$labelData,"is_supplier_report"=>$is_supplier_report,"screentype"=>$screentype,"subformlist"=>$subformlist,"redirect_url"=>$redirect_url]);
    }

    public function ncDetail(){
        $dynamic_labels = $this->getDynamicLabel();//@mitesh@21082024 - Dynamic label passed
        $fvf_main_ans_id = $this->input->get('fvf_main_ans_id') ?? 0;
        $fvf_main_audit_id = $this->input->get('fvf_main_audit_id') ?? 0;
        $url = site_url() . "api/v3/formviaform/audit-detail-nc/".$fvf_main_audit_id."?user_id=" . $this->user_id ."&fvf_main_ans_id=".$fvf_main_ans_id."&screen_name=nc_audit";
        $nc_details = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $this->load->view('form_via_form/webaudit/activity/nc_detail',['nc_details' => $nc_details,'dynamic_labels'=>$dynamic_labels]);
    }

    public function activityList(){
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025
        $dynamic_labels = $this->getDynamicLabel();
        $is_draft = $this->input->get('is_draft');

        //@kiran@11022026#tableviewuisession
        $this->Sitefunction->handleViewTypeTableUISession(
            $this->activityListViewSessionKey(),
            'card_view'
        );
        //@end@kiran@11022026

        $activity_type = 3;
        $activebtn = 'activity-list';
        if($is_draft == 1){
            $activity_type = 2;
            $activebtn = 'draft-list';
        }
        $post_data = $this->activityListPostData($activity_type);
        $url = site_url() . "api/v3/formviaform/audits-new";
        $data = $this->Sitefunction->callAPIv5("POST", $url, $post_data, $this->Authorization,'return');
        $list_payload = $this->activityListViewPayload($data, isset($post_data['filter_json']));
        $this->load->view('form_via_form/webaudit/activity/audit_activity_list', array_merge($list_payload, ['activebtn' => $activebtn,'dynamic_labels'=>$dynamic_labels,'activity_type' => $activity_type,'activity_page_title' => $this->activityListPageTitle($activity_type)]));
    }

    #@mitesh@07102025#ActivityScreenTableView
    public function activityListTableView(){
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025
        $dynamic_labels = $this->getDynamicLabel();
        $is_draft = $this->input->get('is_draft');
        
        //@kiran@11022026#tableviewuisession
        $this->Sitefunction->handleViewTypeTableUISession(
            $this->activityListViewSessionKey(),
            'table_view'
        );
        //@end@kiran@11022026

        $activity_type = 3;
        $activebtn = 'activity-list';
        if($is_draft == 1){
            $activity_type = 2;
            $activebtn = 'draft-list';
        }
        $post_data = $this->activityListPostData($activity_type);
        $url = site_url() . "api/v3/formviaform/audits-new";
        $data = $this->Sitefunction->callAPIv5("POST", $url, $post_data, $this->Authorization,'return');
        $list_payload = $this->activityListViewPayload($data, isset($post_data['filter_json']));
        $this->load->view('form_via_form/webaudit/activity/audit_activity_list_table_view', array_merge($list_payload, ['activebtn' => $activebtn,'dynamic_labels'=>$dynamic_labels,'activity_type' => $activity_type,'activity_page_title' => $this->activityListPageTitle($activity_type)]));
    }

    private function activityListViewSessionKey()
    {
        if ((string) $this->input->get('is_draft') === '1') {
            return 'draft_view_type';
        }
        return 'activity_view_type';
    }

    private function activityListPageTitle($activity_type)
    {
        if ((int) $activity_type !== 2) {
            return 'Activity';
        }
        $company_data = $this->session->userdata('company_data');
        $company_id = (is_array($company_data) && isset($company_data['company_id'])) ? $company_data['company_id'] : 0;
        $draft_label = $this->Sitefunction->dynamicLabelWithDisplay(array(
            'labelKey' => 'tab_mydraft',
            'module_id' => $this->module_id,
            'company_id' => $company_id,
        ));
        if (is_object($draft_label) && isset($draft_label->label_name) && $draft_label->label_name !== '') {
            return $draft_label->label_name;
        }
        return 'My Draft';
    }

    /**
     * First paint uses the same audits-new filter as the status chips.
     * All (missing or 4) stays unfiltered. Pending (1) and Completed (2) stay in the URL after refresh.
     */
    private function activityListPostData($activity_type)
    {
        $post_data = array(
            "user_id" => $this->user_id,
            "module_id" => $this->module_id,
            "offset" => 0,
            "activity_type" => $activity_type
        );
        $filter_json = $this->activityListQueryFilterJson($activity_type);
        if ($filter_json !== '') {
            $post_data['filter_json'] = $filter_json;
        }
        return $post_data;
    }

    private function activityListQueryFilterJson($activity_type)
    {
        $filter = array();
        $filter_keys = array(
            'checksheet_name',
            'ticket_no',
            'main_answer',
            'auditor_name',
            'resource_name',
            'unique_no',
            'audit_from_date',
            'audit_to_date',
        );
        foreach ($filter_keys as $key) {
            $value = $this->input->get($key);
            if ($value === null || $value === '') {
                continue;
            }
            $filter[$key] = $value;
        }

        if ((int) $activity_type !== 2) {
            $filter_status = $this->input->get('filter_status');
            if ($filter_status !== null && $filter_status !== '' && (string) $filter_status !== '4') {
                $filter['filter_status'] = $filter_status;
            }
        }

        if (!$filter) {
            return '';
        }

        return json_encode($filter);
    }

    private function activityListViewPayload($data, $apply_query_filter)
    {
        if (!$apply_query_filter) {
            return array(
                'activity_list' => $data->Root,
                'offset' => $data->offset,
                'is_more_data' => $data->is_more_data,
            );
        }

        $has_rows = is_object($data) && isset($data->Root) && is_array($data->Root);
        return array(
            'activity_list' => $has_rows ? $data->Root : array(),
            'offset' => (is_object($data) && isset($data->offset)) ? $data->offset : 0,
            'is_more_data' => (is_object($data) && isset($data->is_more_data)) ? $data->is_more_data : false,
        );
    }
    
    public function activityListFilter()
    {
        $offset = $this->input->post('offset');
        $activity_type = $this->input->post('activity_type');
        $filter = json_encode($this->input->post('filter'));
        $filter = $filter && $filter !="null" ? $filter : '';
        $general_search = trim((string) $this->input->post('general_search'));
        $post_data = array("user_id" => $this->user_id, "module_id" => $this->module_id, "offset" => $offset, 'activity_type' => $activity_type,'filter_json' => $filter);
        if ($general_search !== '') {
            $post_data['general_search'] = $general_search;
        }
        $tableView = $this->input->post('tableView');

        //@kiran@18022026 - Page showing json content while back press
        if (!$this->input->is_ajax_request()) {
            $isDraftList = (int) $activity_type === 2;
            $viewSessionKey = $isDraftList ? 'draft_view_type' : 'activity_view_type';
            $activity_view_type = $this->session->userdata($viewSessionKey);
            $activity_url = site_url()."admin/web/formviaform/main/auditedforms";
            if($activity_view_type && $activity_view_type == 'table_view'){
                $activity_url = site_url()."admin/web/formviaform/main/auditedforms-table-view";
            }
            if ($isDraftList) {
                $activity_url .= '?is_draft=1';
            }
            redirect($activity_url);
        }
        //end@kiran@18022026
        
        $viewPage = "form_via_form/webaudit/activity/audit_activity_list_cards";
        if($tableView)
        {
            $viewPage = "form_via_form/webaudit/activity/audit_activity_list_table_view_tbody";
        }

        $url = site_url() . "api/v3/formviaform/audits-new";
        $activity_list = $this->Sitefunction->callAPIv5("POST", $url, $post_data, $this->Authorization,'return');
        
        $view = $this->load->view($viewPage,[
            'activity_list'=>$activity_list->Root,
            'dynamic_labels'=>$this->getDynamicLabel(),
            'activity_type'=>$activity_type
        ],TRUE);

        $activity_list->view = $view;
        echo json_encode($activity_list);
    }

    public function deleteDraft($auditId) //@mitesh@25072024
    {
        #@mitesh@07102025#ActivityScreenTableView
        $isTableView = $this->input->get('table_view');
        if($auditId)
        {
            $url = site_url() . "api/v2/formviaform/draft/delete";
            $postData = [
                'user_id'=>$this->user_id,
                'fvf_main_audit_id'=>$auditId
            ];

            $api_response = $this->Sitefunction->callAPI("POST", $url, $postData, $this->Authorization, "return");
            
            if ($api_response->status == 'success') {
                $this->session->set_flashdata('success', $api_response->message);
            } else {
                $this->session->set_flashdata('error', $api_response->message);
            }
        }

        #@mitesh@07102025#ActivityScreenTableView
        if($isTableView)
        {
            redirect('admin/web/formviaform/main/auditedforms-table-view?is_draft=1');
        }
        else
        {
            redirect('admin/web/formviaform/main/auditedforms?is_draft=1');
        }
    }

    public function activityDataDetail($audit_id){
        deny_npd_master_information_audit($audit_id); //@mitesh@05112026#NpdMasterPqcsLock
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025
        if ($this->activityDetailRequiresListAccess() && !$this->userCanOpenListedActivity($audit_id)) {
            $this->redirectToActivityList();
            return;
        }
        $fvf_section_id = $this->input->get('fvf_section_id');//@kiran@08052024
        $is_informationform = $this->input->get('is_informationform');//@kiran@23052024#informationForm
        $is_screen = $this->input->get('is_screen');//@kiran@04062024 - detail screen as activity
        //@kiran@23052025
        $backbtn = $this->input->get('backbtn');
        if($backbtn){
            $backbtn = base64_decode($backbtn);
        }
        //end@kiran
        $dynamic_labels = $this->getDynamicLabel();
        $url = site_url() . "api/v4/formviaform/audit-detail-forms-new/".$audit_id."?user_id=" . $this->user_id ."&module_id=".$this->module_id;
        $data = $this->Sitefunction->callAPIv5("GET", $url, "", $this->Authorization);
       
        $this->load->view('form_via_form/webaudit/activity/audit_activity_list_detail',['main_form' => $data->main_form,'secondary_forms' => $data->secondary_forms,'sub_forms' => $data->sub_forms,'audit_id'=>$audit_id,'dynamic_labels'=>$dynamic_labels,"fvf_section_id"=>$fvf_section_id,"is_informationform"=>$is_informationform,"is_screen"=>$is_screen,"backbtn"=>$backbtn]);
    }

    private function activityDetailRequiresListAccess()
    {
        $query = $this->input->get();
        if (!is_array($query) || !$query) {
            return true;
        }
        $listOnlyKeys = array('view', 'clearfilter');
        foreach ($query as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            if (!in_array($key, $listOnlyKeys, true)) {
                return false;
            }
        }
        return true;
    }

    private function userCanOpenListedActivity($audit_id)
    {
        if (!ctype_digit((string) $audit_id) || (int) $audit_id < 1) {
            return false;
        }
        if ($this->listedActivityExists($audit_id, 3)) {
            return true;
        }
        return $this->listedActivityExists($audit_id, 2);
    }

    private function listedActivityExists($audit_id, $activity_type)
    {
        $user = $this->session->userdata('is_user_logged_in');
        $userRow = $this->Sitefunction->fetchDataSingleRow('users', array('user_id' => $this->user_id), 'user_admin_modules');
        $adminModules = (is_object($userRow) && isset($userRow->user_admin_modules)) ? $userRow->user_admin_modules : '';
        $this->load->model('v3/Form_audit_model');
        $arg = (object) array(
            'user_id' => $this->user_id,
            'module_id' => $this->module_id,
            'company_id' => 0,
            'user_role' => (is_array($user) && isset($user['USER_ROLE'])) ? $user['USER_ROLE'] : 0,
            'filter_search' => '',
            'offset' => 0,
            'pagelimit' => 1,
            'activity_type' => $activity_type,
            'filter_json' => '',
            'general_search' => '',
            'user_admin_modules' => $adminModules,
            'api_version' => 7,
            'platform_type' => 1,
            'only_audit_id' => (int) $audit_id,
        );
        return (bool) $this->Form_audit_model->auditsListApi($arg);
    }

    private function redirectToActivityList()
    {
        $this->session->set_flashdata('error', 'You do not have access to this activity.');
        if ($this->session->userdata('activity_view_type') === 'table_view') {
            redirect('admin/web/formviaform/main/auditedforms-table-view');
            return;
        }
        redirect('admin/web/formviaform/main/auditedforms');
    }

    public function activityMultipleFormDataDetail($audit_id,$form_id){


        $url  = site_url() . "api/v2/formviaform/secondary-forms/audit-list?user_id=" . $this->user_id . "&fvf_main_form_id=" . $form_id . "&linked_mainaudit_id=" . $audit_id;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $dynamic_labels = $this->getDynamicLabel();

        $this->load->view('form_via_form/webaudit/activity/audit_multiple_form_activity_detail',['multiple_form_list' => $data,'audit_id'=>$audit_id,'dynamic_labels'=>$dynamic_labels]);
    }

    public function activityMultipleSubFormDataDetail($audit_id,$form_id){


        $url  = site_url() . "api/v3/formviaform/subform/audit/list?user_id=" . $this->user_id . "&fvf_sub_form_id=" . $form_id . "&fvf_main_audit_id=" . $audit_id;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $dynamic_labels = $this->getDynamicLabel();
        // echo '<pre>';
        // print_r($data);
        // exit;

        $this->load->view('form_via_form/webaudit/activity/audit_multiple_sub_form_activity_detail',['multiple_form_list' => $data->audit_list,'audit_id'=>$audit_id,'dynamic_labels'=>$dynamic_labels]);
    }
    
    public function activityDataFormDetail($auditId){
        
        $redirect = $this->input->get('redirect') ?? '';
        $is_supplier_report = $this->input->get('is_supplier_report') ?? 0;
        $page_screen = $this->input->get('page_screen');//@mitesh@27062024-to identify from which page this call occures - possible values = 'audit_detail' => if value is audit_detail then show edit icon in front of question
        $fvf_section_id = $this->input->get("fvf_section_id") ?? "";//@kiran@08052024
        $linked_mainaudit_id = $this->input->get('linked_mainaudit_id');
        $is_open_url = $this->input->get('is_open_url');//@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails

        //@mitesh@27052025#AllowEditSecondaryForm -- added screen_name in below url
        $url = site_url() . "api/v3/formviaform/audit-detail/".$auditId."?user_id=" . $this->user_id ."&is_supplier_report=".$is_supplier_report."&fvf_section_id=".$fvf_section_id."&screen_name=".$page_screen."&is_open_url=".$is_open_url."&group_sub_sections=1";//@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails - Added is_open_url //@mitesh@06072026#sub_section - nest sub-sections under main section on activity detail
        $activity_details = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        if (isset($activity_details->other_data->fvf_main_form_id) && !isset($activity_details->other_data->is_audit_question_flag_count)) {
            $formData = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_main_forms",
                array("fvf_main_form_id" => $activity_details->other_data->fvf_main_form_id),
                "is_audit_question_flag_count"
            );
            $activity_details->other_data->is_audit_question_flag_count = $formData->is_audit_question_flag_count ?? 0;
        }
        if($activity_details->other_data->approval_data->is_approval_history == 1):
            $aprhistory = site_url()."api/v3/formviaform/approval-history?user_id=".$this->user_id."&audit_id=".$auditId;
            $approvalhistory = $this->Sitefunction->callAPI("GET",$aprhistory,"",$this->Authorization);
        endif;

        $currentUrl = $this->input->get('current_url');
        #subformList #vipin@04Apr2024
        // $urlsub  = site_url() . "api/v2/formviaform/subform/list?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $auditId . "&fvf_main_form_id=" . $activity_details->other_data->fvf_main_form_id;
        // $subformlist = $this->Sitefunction->callAPI("GET", $urlsub, "", $this->Authorization);


        $call_from = $this->input->get('call_from');//@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection
        $activity_detail_ui = $this->input->get('activity_detail_ui');

        $labelData = $this->getDynamicLabel();
        #subformList #vipin@04Apr2024
        $this->load->view('form_via_form/webaudit/activity/audit_form_activity_detail',[
            'activity_details' => $activity_details,
            'auditId' => $auditId,
            "approvalhistory"=>$approvalhistory,
            "labelData"=>$labelData,
            'page_screen'=>$page_screen,
            'current_url'=>$currentUrl,
            'linked_mainaudit_id'=>$linked_mainaudit_id,
            'call_from'=>$call_from, //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection
            'activity_detail_ui'=>$activity_detail_ui,
        ]);
    }

    public function activityDataSubFormDetail($fvf_sub_audit_id)
    {
        $url  = site_url() . "api/v3/formviaform/sub-audit-detail/".$fvf_sub_audit_id."?user_id=" . $this->user_id;
        $audit_detail = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        //echo "<pre>"; print_r($data); die;
        $labelData = $this->getDynamicLabel();
        $this->load->view('form_via_form/webaudit/activity/audit_sub_form_activity_detail', ['activity_details' => $audit_detail,'labelData'=>$labelData]);
    }


    public function draftSectionList($form_id,$audit_id){
        deny_npd_master_page($form_id, 'information'); //@mitesh@05112026#NpdMasterPqcsLock

        // @Nilesh@12052025##- get theme type new ui or old ui
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;

        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025
        $form_unique_number = $this->input->get("form_unique_number");
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id");
        $redirect = $this->input->get("redirect");
        $is_informationform = $this->input->get('is_informationform');//@kiran@23052024#informationForm
        $url  = site_url() . "api/v3/formviaform/sections?user_id=" . $this->user_id . "&fvf_main_form_id=" . $form_id . "&fvf_main_audit_id=" . $audit_id; //@mitesh@05082024 - Section list new api binded
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $dynamic_labels = $this->getDynamicLabel();

        #start@mitesh@05042025#FeatureAuditEdit
        $allowEditAudit = $this->input->get("is_audit_edit");
        $allowEditAudit = $allowEditAudit?1:0;

        if($allowEditAudit)
        {
            /* @mitesh@05042025#FeatureAuditEdit
            Aim : Get form data form form_id and check if enable_edit_auditing=1 or 0
            Purpose : If someone direct add is_audit_edit=1 in URL then in case it not enabled from admin so double check with form data
            */
            $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms",array("fvf_main_form_id"=>$form_id));
            if($formData && isset($formData->enable_edit_auditing) && $formData->enable_edit_auditing==0)
            {
                $allowEditAudit = 0;
            }
            else if($formData && isset($formData->enable_edit_auditing) && $formData->enable_edit_auditing==1)
            {
                /* @mitesh@05042025#FeatureAuditEdit
                Purpose : If someone direct add is_audit_edit=1 in URL then in case its enabled from admin then check the audit was submitted by logged user only
                */
                $auditData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits",array("user_id"=>$this->user_id,"fvf_main_audit_id"=>$audit_id));
                if(!$auditData)
                {
                    $allowEditAudit = 0;
                }
            }
        }
        #end@mitesh@05042025#FeatureAuditEdit
        $draftScheduleLink = $this->draftScheduleLink($audit_id); //@mitesh@05102026#ScheduleVsNormalAudit
        if(isset($selected_theme) && $selected_theme == 2 && false){

            //@kiran@07052024 - added fvf_main_audit_id section wise submission issue
            $this->load->view('form_via_form/webaudit/activity/audit_draft_section_list',[
                'section_list' => $data->section_list,
                'audit_id'=>$audit_id,
                'dynamic_labels'=>$dynamic_labels,
                "fvf_main_audit_id"=>$audit_id,
                "form_unique_number"=>$form_unique_number,
                "linked_mainaudit_id"=>$linked_mainaudit_id,
                "is_informationform"=>$is_informationform,
                "redirect"=>$redirect,
                "allowEditAudit"=>$allowEditAudit,
                "is_sectionwise_score_detail" => $data->is_sectionwise_score_detail ?? 0,
                "fvf_schedule_id" => $draftScheduleLink['fvf_schedule_id'],
                "fvf_schedule_interval_id" => $draftScheduleLink['fvf_schedule_interval_id'],
            ]);
        }else{

            //@kiran@07052024 - added fvf_main_audit_id section wise submission issue
            $this->load->view('form_via_form/webaudit/activity/audit_draft_section_list_old_ui',[
                'section_list' => $data->section_list,
                'audit_id'=>$audit_id,
                'dynamic_labels'=>$dynamic_labels,
                "fvf_main_audit_id"=>$audit_id,
                "form_unique_number"=>$form_unique_number,
                "linked_mainaudit_id"=>$linked_mainaudit_id,
                "is_informationform"=>$is_informationform,
                "redirect"=>$redirect,
                "allowEditAudit"=>$allowEditAudit,
                "is_sectionwise_score_detail" => $data->is_sectionwise_score_detail ?? 0,
                "fvf_schedule_id" => $draftScheduleLink['fvf_schedule_id'],
                "fvf_schedule_interval_id" => $draftScheduleLink['fvf_schedule_interval_id'],
            ]);

        }
    }

    //@mitesh@05102026#ScheduleVsNormalAudit - Continue a schedule draft with its schedule ids. A My Forms draft stays unlinked.
    private function draftScheduleLink($auditId)
    {
        $empty = array('fvf_schedule_id' => '', 'fvf_schedule_interval_id' => '');
        $audit = $this->Sitefunction->fetchDataSingleRow(
            'form_via_form_main_audits',
            array('fvf_main_audit_id' => $auditId),
            'fvf_schedule_id,fvf_schedule_interval_id,is_schedule_audit'
        );
        if (!$audit || empty($audit->fvf_schedule_id)) {
            return $empty;
        }
        if (isset($audit->is_schedule_audit) && (string) $audit->is_schedule_audit === '0') {
            return $empty;
        }
        return array(
            'fvf_schedule_id' => $audit->fvf_schedule_id,
            'fvf_schedule_interval_id' => $audit->fvf_schedule_interval_id ?? '',
        );
    }

    public function getDynamicLabel(){
        // @mitesh@21062024-ttm_secondary_form_view = create common function to get dynamic label via model
        return $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
    }
}
?>
