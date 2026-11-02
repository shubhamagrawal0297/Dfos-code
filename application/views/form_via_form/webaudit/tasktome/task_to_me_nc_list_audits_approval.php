<?php
$ttm_page_config = [
    'list_row_class' => 'nc_list',
    'clear_filter_url' => site_url('admin/web/formviaform/tasktome/nc-audit-approval-list'),
    'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormWebNcAuditApprovalController/ncTaskAuditListFilter',
    'page_subtitle' => 'Review NC audit approval assignments',
    'show_pending_completed' => true,
    'data_partial' => 'form_via_form/webaudit/tasktome/task_to_me_nc_list_audit_approval_data',
    'data_vars' => [
        'nc_list' => $nc_list,
        'dynamic_labels' => $dynamic_labels,
    ],
    'filter_modal' => [
        'showAnserFilter' => true,
        'showResourceFilter' => true,
        'dynamic_labels' => $dynamic_labels,
    ],
    'activebtn' => $activebtn,
    'dynamic_labels' => $dynamic_labels,
    'no_header_enable' => $no_header_enable ?? 0,
    'offset' => $offset,
    'is_more_data' => $is_more_data,
];
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_page', compact('ttm_page_config'));
