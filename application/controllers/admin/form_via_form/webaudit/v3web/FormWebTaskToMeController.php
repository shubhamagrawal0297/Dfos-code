<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class FormWebTaskToMeController extends CI_Controller
{



    public function __construct()
    {
        parent::__construct();
        // $this->load->model('AuditDashModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) && !$is_open_url) {
            redirect("login", 'refresh');
            die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    public function getQueryStringFilter()
    {
        $getParams = $_GET;
        if (isset($getParams['clearfilter'])) {
            unset($getParams['clearfilter']);
        }

        //@kiran@11022026#tableviewuisession - If user is coming from table view, return empty filter
        $is_uiSwitch = $this->input->get("is_uiSwitch");
        if($is_uiSwitch){
            return [];
        }
        //end@kiran@11022026

        //@mitesh@20072026#TTM_Search - Strip general_search from GET filter_json; send separately so modal filters stay unchanged
        $general_search = '';
        if (isset($getParams['general_search'])) {
            $general_search = trim((string) $getParams['general_search']);
            unset($getParams['general_search']);
        }

        $filteredParams = array_filter((is_array($getParams)?$getParams:[]), function ($value) {
            return !empty($value);
        });

        $requestHeader = [
            //'filter_json'=>json_encode($filteredParams)
            //@kiran@25062024#ncapprovalweb
            'filter_json' => $filteredParams ? json_encode($filteredParams) : ''
        ];
        //@mitesh@20072026#TTM_Search - Attach general_search header independently from filter_json
        if ($general_search !== '') {
            $requestHeader['general_search'] = $general_search;
        }

        return $requestHeader;
    }

    //Created for audit activity detail new screen #vipin@15Mar2024
    public function ncTaskList()
    {
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025
        $requestHeader = $this->getQueryStringFilter();
        $dynamic_labels = $this->getDynamicLabel();
        $no_header_enable = 0;
        if (!isset($dynamic_labels->tab_nc) && isset($dynamic_labels->tab_secondaryform)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/secondary-form-list');
            exit;
        }
        if (!isset($dynamic_labels->tab_nc) && !isset($dynamic_labels->tab_secondaryform) && isset($dynamic_labels->tab_subform)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/sub-form-list');
            exit;
        }
        if (!isset($dynamic_labels->tab_nc) && !isset($dynamic_labels->tab_secondaryform) && !isset($dynamic_labels->tab_subform) && isset($dynamic_labels->tab_nc_audit)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-audit-list');
            exit;
        }
        
        ##@mitesh@16012024 - Audit approver tab check added in below if condition
        if (!isset($dynamic_labels->tab_nc) && !isset($dynamic_labels->tab_secondaryform) && !isset($dynamic_labels->tab_subform) && !isset($dynamic_labels->tab_audit_approval)) {
            $no_header_enable = 1;
        }

        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

        $filter_status = '1';
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=0&filter_status=" . $filter_status;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list', ['nc_list' => $data->Root, 'offset' => $data->offset, 'is_more_data' => $data->is_more_data, 'activebtn' => 'nc-list', 'dynamic_labels' => $dynamic_labels, 'no_header_enable' => $no_header_enable]);
    }

    //@mitesh-30052024 Tasktome-NC Audit List
    public function ncAuditTaskList()
    {
        $requestHeader = $this->getQueryStringFilter();

        $dynamic_labels = $this->getDynamicLabel();

        $no_header_enable = 0;
        if (!isset($dynamic_labels->tab_nc_audit)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-list');
            exit;
        }

        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

        //@kiran@11022026#tableviewuisession
        $this->Sitefunction->handleViewTypeTableUISession(
            'nc_audit_view_type',
            'card_view'
        );
        //@end@kiran@11022026

        $filter_status = '4'; //@kiran@30072024#ncsecondaryclosure - default filter changed from (1:pending) to (4:All)
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list-audits?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=0&filter_status=" . $filter_status;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_audits', ['nc_list' => $data->Root, 'offset' => $data->offset, 'is_more_data' => $data->is_more_data, 'activebtn' => 'nc-audit-list', 'dynamic_labels' => $dynamic_labels, 'no_header_enable' => $no_header_enable]);
    }

    //@mitesh-30052024 load more call for Tasktome-NC Audit List
    public function ncTaskAuditListFilter()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }

        $offset = $this->input->post('offset');
        $requestHeader = $this->getRequestFilter();
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list-audits?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset;
        $nc_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $dynamic_labels = $this->getDynamicLabel();
        $view = $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_audit_data', [
            'nc_list' => $nc_list->Root,
            'dynamic_labels' => $dynamic_labels
        ], TRUE);

        $nc_list->view = $view;

        echo json_encode($nc_list);
    }

    public function ncAuditTaskListDetailFilter()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }
        
        $offset = $this->input->post('offset');
        $audit_id = $this->input->post('audit_id');
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list?audit_id={$audit_id}&user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset;
        $nc_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');

        $dynamic_labels = $this->getDynamicLabel();
        $view = $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_detail_data', [
            'nc_list' => $nc_list->Root,
            'dynamic_labels' => $dynamic_labels,
            'backBtnUrl'=>$newURL
        ], TRUE);

        $nc_list->view = $view;

        echo json_encode($nc_list);
    }

    public function ncAuditTaskListDetail($audit_id)
    {
        $dynamic_labels = $this->getDynamicLabel();
        $no_header_enable = 0;
        if (!isset($dynamic_labels->tab_nc_audit)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-list');
            exit;
        }

        // Set default filter status and offset
        $filter_status = '1';
        $offset = '0';
        $pagelimit = '';
        // Check for 'screen' parameter
        $screen = $this->input->get('screen'); //@maulik@13062024 get screen parameter
        //@mitesh@19112026#NpdNcAuditNormalView - NPD (department 13) stays on the normal detail view
        $hideNcViewToggle = $this->isNpdModuleDepartment();
        if ($hideNcViewToggle && $screen === 'tabular_view') {
            $screen = '';
        }
        if ($screen === 'tabular_view') {
            $offset = '';
            $pagelimit = '500';  // Set offset to blank to fetch all data
        }

        // @Maulik-13062024 - add pagelimit parameter for tabular view
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list?audit_id={$audit_id}&user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset={$offset}&filter_status={$filter_status}&pagelimit={$pagelimit}";
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');

        // Load view with data
        // echo "<pre>";
        // print_r($data);
        // die;
        $viewData = [
            'nc_list' => $data->Root,
            'offset' => $data->offset,
            'is_more_data' => $data->is_more_data,
            'activebtn' => 'nc-list',
            'dynamic_labels' => $dynamic_labels,
            'no_header_enable' => $no_header_enable,
            'screen' => $screen,
            'audit_id' => $audit_id,
            'hide_nc_view_toggle' => $hideNcViewToggle
        ];

        if ($screen === 'tabular_view') {
            $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_detail_table_view', $viewData);
            return;
        }

        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_detail', $viewData);
    }

    // public function ncAuditTaskListDetail($audit_id)
    // {
    //     $dynamic_labels = $this->getDynamicLabel();
    //     $no_header_enable = 0;
    //     if(!isset($dynamic_labels->tab_nc_audit)){
    //         redirect(site_url().'admin/web/formviaform/tasktome/nc-list');
    //         exit;
    //         }

    //     $filter_status = '1';
    //     $url = site_url() . "api/v3/formviaform/task-to-me/nc-list?audit_id={$audit_id}&user_id=" .              $this->user_id ."&module_id=".$this->module_id ."&offset=0&filter_status=".$filter_status;
    //     $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization,'return');
    //     $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_detail',['nc_list' => $data->Root,'offset' => $data->offset,'is_more_data' => $data->is_more_data,'activebtn' => 'nc-list','dynamic_labels'=>$dynamic_labels,'no_header_enable'=>$no_header_enable]);
    // }

    public function getRequestFilter()
    {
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
        if (isset($filterData['area']) && $filterData['area'] !=  '') {
            $requestHeader['area'] = $filterData['area'];
        }
        if (isset($filterData['line']) && $filterData['line'] !=  '') {
            $requestHeader['line'] = $filterData['line'];
        }
        if (isset($filterData['audit_from_date']) && $filterData['audit_from_date'] !=  '') {
            $requestHeader['audit_from_date'] = $filterData['audit_from_date'];
        }
        if (isset($filterData['audit_to_date']) && $filterData['audit_to_date'] !=  '') {
            $requestHeader['audit_to_date'] = $filterData['audit_to_date'];
        }

        //@mitesh@20072026#TTM_Search - Read listing quick search from POST (separate from modal #filter fields)
        $general_search = trim((string) $this->input->post('general_search'));

        if ($requestHeader) {
            $requestHeader = [
                'filter_json' => json_encode($requestHeader)
            ];
        } else {
            $requestHeader = [];
        }

        //@mitesh@20072026#TTM_Search - Keep general_search outside filter_json so Clear Filter / modal logic stay independent
        if ($general_search !== '') {
            $requestHeader['general_search'] = $general_search;
        }

        return $requestHeader ? $requestHeader : null;
    }

    // list of form with load more option #vipin@03Apr2024
    public function ncTaskListFilter()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }

        $offset = $this->input->post('offset');
        $offset = $this->input->post('offset');
        $requestHeader = $this->getRequestFilter();
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset;
        $nc_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $dynamic_labels = $this->getDynamicLabel();

        $view = $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_data', [
            'nc_list' => $nc_list->Root,
            'dynamic_labels' => $dynamic_labels,
            'backBtnUrl'=>$newURL
        ], TRUE);

        $nc_list->view = $view;

        echo json_encode($nc_list);
    }

    public function secondaryFormTaskList()
    {
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025

        $requestHeader = $this->getQueryStringFilter();
        $dynamic_labels = $this->getDynamicLabel();
        if (!isset($dynamic_labels->tab_secondaryform)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-list');
            exit;
        }

        //@kiran@11022026#tableviewuisession
        $this->Sitefunction->handleViewTypeTableUISession(
            'secondary_form_view_type',
            'card_view'
        );
        //@end@kiran@11022026

        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']); //@mitesh-17062024-To set previous url as current url for TTM filter

        $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-audit-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=0";
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $filter_status = $_GET['filter_status'] ?? 1;

        $showLineFilter	= $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'show_ttm_line_filter','module_id'=>$this->module_id));
        $lineFilterLabel = "";
        if($showLineFilter && $showLineFilter->is_display == 1 && $showLineFilter->is_column_display == 1){
            $lineFilterLabel = $showLineFilter->label_name;
            $showLineFilter = true;
        }else{
            $showLineFilter = false;
        }

        $showAuditDateFilter = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'show_ttm_audit_date_filter','module_id'=>$this->module_id));
        $auditDateFilterLabel = "";
        if($showAuditDateFilter && $showAuditDateFilter->is_display == 1 && $showAuditDateFilter->is_column_display == 1){
            $auditDateFilterLabel = $showAuditDateFilter->label_name;
            $showAuditDateFilter = true;
        }else{
            $showAuditDateFilter = false;
        }

        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_secondary_form_list', [
            'secondary_form_list' => $data->Root,
            'offset' => $data->offset,
            'is_more_data' => $data->is_more_data,
            'activebtn' => 'secondary-form-list',
            'dynamic_labels' => $dynamic_labels,
            'filter_status' => $filter_status,
            'showLineFilter' => $showLineFilter,
            'showAuditDateFilter' => $showAuditDateFilter,
            'lineFilterLabel' => $lineFilterLabel,
            'auditDateFilterLabel' => $auditDateFilterLabel,
        ]);
    }

    //@mitesh@09012026#secondaryformtabularview
    public function secondaryFormTaskListTableView()
    {
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025

        $requestHeader = $this->getQueryStringFilter();
        $dynamic_labels = $this->getDynamicLabel();
        if (!isset($dynamic_labels->tab_secondaryform)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-list');
            exit;
        }
        
        //@kiran@11022026#tableviewuisession
        $this->Sitefunction->handleViewTypeTableUISession(
            'secondary_form_view_type',
            'table_view'
        );
        //@end@kiran@11022026

        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']); //@mitesh-17062024-To set previous url as current url for TTM filter

        $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-audit-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=0";
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $filter_status = $_GET['filter_status'] ?? 1;

        $showLineFilter	= $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'show_ttm_line_filter','module_id'=>$this->module_id));
        $lineFilterLabel = "";
        if($showLineFilter && $showLineFilter->is_display == 1){
            $lineFilterLabel = $showLineFilter->label_name;
            $showLineFilter = true;
        }else{
            $showLineFilter = false;
        }

        $showAuditDateFilter = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'show_ttm_audit_date_filter','module_id'=>$this->module_id));
        $auditDateFilterLabel = "";
        if($showAuditDateFilter && $showAuditDateFilter->is_display == 1){
            $auditDateFilterLabel = $showAuditDateFilter->label_name;
            $showAuditDateFilter = true;
        }else{
            $showAuditDateFilter = false;
        }

        $nextSecondaryFormColumn = $this->getNextSecondaryFormColumnConfig();

        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_secondary_form_list_table_view', array_merge([
            'secondary_form_list' => $data->Root,
            'offset' => $data->offset,
            'is_more_data' => $data->is_more_data,
            'activebtn' => 'secondary-form-list',
            'dynamic_labels' => $dynamic_labels,
            'filter_status' => $filter_status,
            'showLineFilter' => $showLineFilter,
            'showAuditDateFilter' => $showAuditDateFilter,
            'lineFilterLabel' => $lineFilterLabel,
            'auditDateFilterLabel' => $auditDateFilterLabel,
        ], $nextSecondaryFormColumn));
    }

    //@mitesh@09012026#secondaryformtabularview
    public function secondaryFormTaskListFilter()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }

        $offset = $this->input->post('offset');
        $requestHeader = $this->getRequestFilter();
        $tableView = $this->input->post('tableView');//@mitesh@09012026#secondaryformtabularview

        $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-audit-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset;
        
        $secondary_form_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $dynamic_labels = $this->getDynamicLabel();

        $filter_status = 1;
        $filterData = $this->input->post('filter');
        if (isset($filterData['filter_status']) && $filterData['filter_status'] !=  '') {
            $filter_status = $filterData['filter_status'];
        }

        //@mitesh@09012026#secondaryformtabularview
        $viewPage = "form_via_form/webaudit/tasktome/task_to_me_secondary_form_data";
        $viewData = [
            'secondary_form_list' => $secondary_form_list->Root,
            'dynamic_labels' => $dynamic_labels,
            'filter_status' => $filter_status,
        ];
        if($tableView)
        {
            $viewPage = "form_via_form/webaudit/tasktome/task_to_me_secondary_form_list_table_view_tbody";
            $viewData = array_merge($viewData, $this->getNextSecondaryFormColumnConfig());
        }

        $view = $this->load->view($viewPage, $viewData, TRUE);

        $secondary_form_list->view = $view;
        echo json_encode($secondary_form_list);
    }

    public function subFormTaskList()
    {
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025

        $requestHeader = $this->getQueryStringFilter();
        $dynamic_labels = $this->getDynamicLabel();
        if (!isset($dynamic_labels->tab_subform)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-list');
            exit;
        }

        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']); //@mitesh-17062024-To set previous url as current url for TTM filter

        $url = site_url() . "api/v3/formviaform/task-to-me/sub-closure-audit-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=0";
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_sub_form_list', ['sub_form_list' => $data->Root, 'offset' => $data->offset, 'is_more_data' => $data->is_more_data, 'activebtn' => 'sub-form-list', 'dynamic_labels' => $dynamic_labels]);
    }

    public function subFormTaskListFilter()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }

        $offset = $this->input->post('offset');
        $requestHeader = $this->getRequestFilter();
        $url = site_url() . "api/v3/formviaform/task-to-me/sub-closure-audit-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset . "&filter_status=" . $filter_status;
        $sub_form_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $dynamic_labels = $this->getDynamicLabel();

        $filter_status = 1;
        $filterData = $this->input->post('filter');
        if (isset($filterData['filter_status']) && $filterData['filter_status'] !=  '') {
            $filter_status = $filterData['filter_status'];
        }

        $view = $this->load->view('form_via_form/webaudit/tasktome/task_to_me_sub_form_list_data', [
            'sub_form_list' => $sub_form_list->Root,
            'dynamic_labels' => $dynamic_labels,
            'filter_status' => $filter_status,
        ], TRUE);

        $sub_form_list->view = $view;
        echo json_encode($sub_form_list);
    }

    public function ncDataDetail()
    {
        $audit_id = $this->input->get('audit_id');
        $nc_id = $this->input->get('nc_id');
        $dynamicLabel = $this->getDynamicLabel();
        $backScreen = $this->input->get('screen');
        $module_id = $this->module_id;
        $nc_audit_id = $this->input->get('nc_audit_id');

        /* @Maulik @27052025 show ttm nc dynamic buttons with multiple locations select
        1: NC, 2: Secondary Form, 3: Approval (All), 4: Workflow, 5: Form Audit */
        $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_audit_id" => $audit_id))[0] ?? '';
        if ($module_id) {
            $nc_dynamic_buttons = $this->Sitefunction->fetchData(
                "modules_url",
                "module_id = " . $this->module_id . " AND FIND_IN_SET(1, is_button_location) > 0 AND checksheet_id = " . $audit_data->fvf_main_form_id,
                "",
                "created_at",
                "desc"
            );
        }

        $url = site_url() . "api/v3/formviaform/audit-detail-nc/" . $audit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&fvf_main_ans_id=" . $nc_id . "&screen_name=nc_closure";
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_detail', [
            'nc_detail' => $data->nc_detail,
            'other_data' => $data->other_data,
            'audit_id' => $audit_id,
            'nc_id' => $nc_id,
            'dynamicLabel' => $dynamicLabel,
            'nc_dynamic_button' => $nc_dynamic_buttons,
            'backScreen' => $backScreen,
            'module_id' => $module_id,
            'ncAuditId'=>$nc_audit_id,
            'url_nc_audit_id' => $nc_id, //@kiran@27062024
            'user_id' => $this->user_id,
            'module_id' => $this->module_id,
            'authorization' => $this->Authorization,
            'dynamic_labels' => $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id)
        ]); // #maulik@18062024 - add dynamic value in view
    }

    public function secondaryFormlist()
    {
        $audit_id = $this->input->get('audit_id');
        $form_id = $this->input->get('form_id');
        $filter_status = $this->input->get('filter_status');
        $filter_status = $filter_status ? $filter_status : 1;

        //@mitesh@18092026#TtmSecondaryDetailDirectUrlAccess - Block direct URL access when audit is not on TTM Secondary list
        $this->assertTtmSecondaryListDetailAccess($audit_id, $form_id);

        /* @Maulik @27052025 show ttm secondary form dynamic buttons
        1: NC, 2: Secondary Form, 3: Approval (All), 4: Workflow, 5: Form Audit */
        $checksheet_data = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $form_id))[0] ?? '';
        // $secondary_dynamic_buttons = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$this->module_id, "is_button_location"=>2, "checksheet_id"=>$checksheet_data->fvf_main_form_id),"","created_at","desc");
        if ($this->module_id) {
            $secondary_dynamic_buttons = $this->Sitefunction->fetchData(
                "modules_url",
                "module_id = " . $this->module_id . " AND FIND_IN_SET(2, is_button_location) > 0 AND checksheet_id = " . $checksheet_data->fvf_main_form_id,
                "",
                "created_at",
                "desc"
            );
        }

        $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-forms/" . $audit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&fvf_main_form_id=" . $form_id . "&filter_status=" . $filter_status;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        //@mitesh@27062024- Call API to get main and secondary form details
        $url = site_url() . "api/v4/formviaform/audit-detail-forms-new/" . $audit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&screen_name=question_list";
        $formData = $this->Sitefunction->callAPIv5("GET", $url, "", $this->Authorization);

        $this->load->model("FormViaFormMainModel"); //@kiran@05022026 - Load model for getButtonURLquestionAnswerID function

        //@kiran@06022026#secondaryformnewui - New UI for secondary form screen
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;
        $fileName = "form_via_form/webaudit/tasktome/task_to_me_secondary_form_detail";
        if($selected_theme == 2 && $filter_status != 2){
            $fileName = "form_via_form/webaudit/tasktome/new-design/secondary/secondary_form_detail";
        }
        //end@kiran@06022026

        $this->load->view($fileName, [
            'filter_status' => $filter_status,
            'secondaryFormList' => $data->forms,
            'main_form' => $formData->main_form,
            'other_data' => $data->other_data,
            'audit_id' => $audit_id,
            'fvf_main_audit_id' => $audit_id,
            'form_id' => $form_id,
            'module_id' => $this->module_id,
            'secondary_dynamic_buttons' => $secondary_dynamic_buttons,
            'dynamic_labels' => $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id)
        ]); // #maulik@18062024 - add dynamic value in view
    }

    /**
     * Allow TTM Secondary detail only when the main audit is visible on Secondary Form list
     * (Pending or Completed) for the logged-in user.
     */
    private function assertTtmSecondaryListDetailAccess($audit_id, $form_id)
    {
        $this->load->model('v3/Form_task_model');

        $canView = $this->Form_task_model->canUserViewTtmSecondaryMainAudit((object) array(
            'fvf_main_audit_id' => (int) $audit_id,
            'fvf_main_form_id' => (int) $form_id,
            'user_id' => $this->user_id,
            'module_id' => $this->module_id,
        ));

        if ($canView) {
            return;
        }

        $this->session->set_flashdata('error', 'Unauthorized Access');
        redirect(site_url() . 'admin/web/formviaform/tasktome/secondary-form-list');
        die;
    }

    public function subFormlist()
    {
        $audit_id = $this->input->get('audit_id');
        $form_id = $this->input->get('form_id');
        $filter_status = $this->input->get('filter_status');

        $url = site_url() . "api/v3/formviaform/task-to-me/sub-closure-forms/" . $audit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&fvf_main_form_id=" . $form_id . "&filter_status=" . $filter_status;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        // print_r($data);
        // exit;
        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_sub_form_detail', ['subformlist' => $data->forms, 'other_data' => $data->other_data, 'audit_id' => $audit_id]);
    }

    public function getDynamicLabel()
    {
        // @mitesh@21062024-ttm_secondary_form_view = create common function to get dynamic label via model
        return $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
    }

    private function getNextSecondaryFormColumnConfig()
    {
        $this->load->model('v3/Dynamic_label_model');
        $labelData = $this->Dynamic_label_model->getDynamicSingleLabel((object) [
            'label_slug' => 'show_nextsecondary_ttmcard',
            'module_id' => $this->module_id,
            'is_web' => 1,
        ]);

        return [
            'showNextSecondaryFormColumn' => (bool) $labelData,
            'nextSecondaryFormColumnLabel' => $labelData ? ($labelData->label_name ?: 'Next Secondary Form') : '',
        ];
    }

    public function auditApprovals()
    {
        $requestHeader = $this->getQueryStringFilter();
        $dynamic_labels = $this->getDynamicLabel();
        if (!isset($dynamic_labels->tab_audit_approval)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-list');
            exit;
        }

        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

        //@kiran@11022026#tableviewuisession
        $this->Sitefunction->handleViewTypeTableUISession(
            'audit_approval_view_type',
            'card_view'
        );
        //@end@kiran@11022026

        $filter_status = (isset($_GET['filter_status']) && $_GET['filter_status'] !== '') ? $_GET['filter_status'] : 1;
        $offset = 0;

        $url = site_url() . "api/v3/formviaform/task-to-me/audits-approval?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&filter_status=" . $filter_status . "&offset=" . $offset;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $lineFilterLabel = 'Line';
        $showLineFilter = true;

        $areaFilterLabel = 'Area';
        $showAreaFilter = true;

        $auditDateFilterLabel = 'Audit Date';
        $showAuditDateFilter = true;

        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_new', ['approvals' => $data->Root, 'offset' => $data->offset, 'is_more_data' => $data->is_more_data, 'activebtn' => 'audit_approvals', 'dynamic_labels' => $dynamic_labels, 'filter_status' => $filter_status, 'showLineFilter' => $showLineFilter, 'lineFilterLabel' => $lineFilterLabel, 'showAreaFilter' => $showAreaFilter, 'areaFilterLabel' => $areaFilterLabel, 'showAuditDateFilter' => $showAuditDateFilter, 'auditDateFilterLabel' => $auditDateFilterLabel]);
    }

    public function auditApprovalsListFilter()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }
        $offset = $this->input->post('offset');
        $tableView = $this->input->post('tableView');
        $viewPage = "form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_data";
        if($tableView)
        {
            if($offset > 0) {
                $viewPage = "form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_data_table_view_tbody";    
            } else {
                $viewPage = "form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_data_table_view";
            }
        }
        $requestHeader = $this->getRequestFilter();
        $url = site_url() . "api/v3/formviaform/task-to-me/audits-approval?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset;
        $approvals = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $dynamic_labels = $this->getDynamicLabel();

        $filter_status = 1;
        $filterData = $this->input->post('filter');
        if (isset($filterData['filter_status']) && $filterData['filter_status'] !=  '') {
            $filter_status = $filterData['filter_status'];
        }

        $view = $this->load->view($viewPage, [
            'approvals' => $approvals->Root,
            'dynamic_labels' => $dynamic_labels,
            'filter_status' => $filter_status,
        ], TRUE);

        $approvals->view = $view;
        echo json_encode($approvals);
    }

    //@kiran@25062024#ncapprovalweb - NC approval fuctionality in web
    public function ncApprovalList()
    {
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025

        $requestHeader = $this->getQueryStringFilter();
        $dynamic_labels = $this->getDynamicLabel();
        if (!isset($dynamic_labels->tab_nc_approval)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-approval-list');
            exit;
        }

        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

        $activebtn = 1; #Pending
        $offset = 0;

        if (!$requestHeader['filter_json']):
            $headerPrm = array("filter_status" => "1");
            $requestHeader['filter_json'] = json_encode($headerPrm);
        endif;

        $url = site_url() . "api/v3/formviaform/task-to-me/nc-approval?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&filter_status=" . $activebtn . "&offset=" . $offset;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $this->load->view('form_via_form/webaudit/tasktome/ncapproval/task_to_me_nc_approval_list', ['ncApprovals' => $data->Root, 'offset' => $data->offset, 'is_more_data' => $data->is_more_data, 'activebtn' => 'nc_approvals', 'dynamic_labels' => $dynamic_labels, 'filter_status' => $filter_status]);
    }
    public function ncApprovalListFilter()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }

        $offset = $this->input->post('offset');
        $requestHeader = $this->getRequestFilter();
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-approval?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset;
        $nc_approvallist = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $dynamic_labels = $this->getDynamicLabel();
        $view = $this->load->view('form_via_form/webaudit/tasktome/ncapproval/task_to_me_nc_approval_filter', [
            'ncApprovals' => $nc_approvallist->Root,
            'dynamic_labels' => $dynamic_labels
        ], TRUE);

        $nc_approvallist->view = $view;

        echo json_encode($nc_approvallist);
    }
    public function ncApprovalDetail()
    {
        $audit_id = $this->input->get('audit_id');
        $nc_id = $this->input->get('nc_id');
        $dynamicLabel = $this->getDynamicLabel();
        $backScreen = $this->input->get('screen');
        $module_id = $this->module_id;

        $url = site_url() . "api/v3/formviaform/audit-detail-nc/" . $audit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&fvf_main_ans_id=" . $nc_id . "&screen_name=nc_approval";
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $this->load->view('form_via_form/webaudit/tasktome/ncapproval/task_to_me_nc_approval_detail', [
            'nc_detail' => $data->nc_detail[0],
            'other_data' => $data->other_data,
            'audit_id' => $audit_id,
            'nc_id' => $nc_id,
            'dynamicLabel' => $dynamicLabel,
            'backScreen' => $backScreen,
            'module_id' => $module_id
        ]);
    }
    public function ncApprovalStore()
    {
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $nc_approver_remark = $this->input->post("nc_approver_remark");
        $nc_approve_status = $this->input->post("nc_approve_status");

        if (!$this->user_id || !$fvf_main_ans_id || !$nc_approve_status) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array(
            "user_id" => $this->user_id,
            "fvf_main_ans_id" => $fvf_main_ans_id,
            "nc_approve_status" => $nc_approve_status,
            "nc_approver_remark" => $nc_approver_remark
        );
        $url = site_url() . "api/v2/formviaform/task/nc-approve-submit";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Submitted Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }
    //End@kiran

    //@kiran@30102025#ncauditstableview
    public function ncAuditTaskListTableView(){
        $requestHeader = $this->getQueryStringFilter();
        $dynamic_labels = $this->getDynamicLabel();
        $no_header_enable = 0;
        if (!isset($dynamic_labels->tab_nc_audit)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-list');
            exit;
        }
        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

        //@kiran@11022026#tableviewuisession
        $this->Sitefunction->handleViewTypeTableUISession(
            'nc_audit_view_type',
            'table_view'
        );
        //@end@kiran@11022026

        $filter_status = '4'; //@kiran@30072024#ncsecondaryclosure - default filter changed from (1:pending) to (4:All)
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list-audits?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=0&filter_status=" . $filter_status;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_audits_table_view', ['nc_list' => $data->Root, 'offset' => $data->offset, 'is_more_data' => $data->is_more_data, 'activebtn' => 'nc-audit-list', 'dynamic_labels' => $dynamic_labels, 'no_header_enable' => $no_header_enable]);
    }
    public function ncTaskAuditListFilterTableView()
    {
        $newURL = $this->input->post('newUrl');
        if ($newURL) {
            set_ttm_previous_url_cookie($newURL); //@mitesh-17062024-To set previous url as filtered url for TTM filter
        }
        $offset = $this->input->post('offset');
        $requestHeader = $this->getRequestFilter();
        $url = site_url() . "api/v3/formviaform/task-to-me/nc-list-audits?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=" . $offset;
        $nc_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);
        $dynamic_labels = $this->getDynamicLabel();
        $view = $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_table_view_tbody', [
            'nc_list' => $nc_list->Root,
            'dynamic_labels' => $dynamic_labels
        ], TRUE);
        $nc_list->view = $view;
        echo json_encode($nc_list);
    }
    //end@kiran@30102025#ncauditstableview

    // @bhavesh@08022026 - Audit Approval Table View
    public function auditApprovalsTableView()
    {
        $requestHeader = $this->getQueryStringFilter();
        $dynamic_labels = $this->getDynamicLabel();
        if (!isset($dynamic_labels->tab_audit_approval)) {
            redirect(site_url() . 'admin/web/formviaform/tasktome/nc-list');
            exit;
        }

        set_ttm_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

        //@kiran@11022026#tableviewuisession
        $this->Sitefunction->handleViewTypeTableUISession(
            'audit_approval_view_type',
            'table_view'
        );
        //@end@kiran@11022026

        $filter_status = (isset($_GET['filter_status']) && $_GET['filter_status'] !== '') ? $_GET['filter_status'] : 1;
        $offset = 0;

        $url = site_url() . "api/v3/formviaform/task-to-me/audits-approval?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&filter_status=" . $filter_status . "&offset=" . $offset;
        $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return', $requestHeader);

        $lineFilterLabel = 'Line';
        $showLineFilter = true;

        $areaFilterLabel = 'Area';
        $showAreaFilter = true;

        $auditDateFilterLabel = 'Audit Date';
        $showAuditDateFilter = true;

        $this->load->view('form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_new_table_view', ['approvals' => $data->Root, 'offset' => $data->offset, 'is_more_data' => $data->is_more_data, 'activebtn' => 'audit_approvals', 'dynamic_labels' => $dynamic_labels, 'filter_status' => $filter_status, 'showLineFilter' => $showLineFilter, 'lineFilterLabel' => $lineFilterLabel, 'showAreaFilter' => $showAreaFilter, 'areaFilterLabel' => $areaFilterLabel, 'showAuditDateFilter' => $showAuditDateFilter, 'auditDateFilterLabel' => $auditDateFilterLabel]);
    }

    //@mitesh@19112026#NpdNcAuditNormalView - Hero NPD modules use the normal NC audit detail, without the tabular switch
    private function isNpdModuleDepartment()
    {
        if ($_SERVER['HTTP_HOST'] != HERO_URL) {
            return false;
        }
        $moduleId = (int) $this->module_id;
        if ($moduleId <= 0) {
            return false;
        }
        $row = $this->db->query("SELECT module_department FROM modules WHERE module_id = {$moduleId}")->row();
        return $row && (int) $row->module_department === 13;
    }
}
