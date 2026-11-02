<?php
$ttm_page_config = [
    'list_row_class' => 'nc_assign_list',
    'clear_filter_url' => site_url('admin/web/formviaform/tasktome/nc-assign-audit-list'),
    'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormNCassignController/ncAssignAuditListFilter',
    'page_subtitle' => 'Review and assign NC audit tasks',
    'show_pending_completed' => true,
    'show_all_filter' => true,
    'show_rejected_filter' => false,
    'data_partial' => 'form_via_form/webaudit/tasktome/ncassign/task_to_me_audit_ncassign_list_data',
    'data_vars' => [
        'approvals' => $audits,
        'dynamic_labels' => $dynamic_labels,
    ],
    'filter_modal' => [
        'showAnserFilter' => false,
        'showResourceFilter' => true,
        'is_allfilter' => true,
        'dynamic_labels' => $dynamic_labels,
    ],
    'activebtn' => $activebtn,
    'dynamic_labels' => $dynamic_labels,
    'offset' => $offset ?? 0,
    'is_more_data' => $is_more_data,
];
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_page', compact('ttm_page_config'));
