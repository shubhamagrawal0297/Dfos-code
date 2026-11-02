<?php
$ttm_page_config = [
    'list_row_class' => 'nc_approval_list',
    'clear_filter_url' => site_url('admin/web/formviaform/tasktome/nc-approval-list'),
    'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncApprovalListFilter',
    'page_subtitle' => 'Review NC items pending your approval',
    'show_pending_completed' => true,
    'show_rejected_filter' => true,
    'completed_label' => 'Approved',
    'data_partial' => 'form_via_form/webaudit/tasktome/ncapproval/task_to_me_nc_approval_filter',
    'data_vars' => [
        'ncApprovals' => $ncApprovals,
        'dynamic_labels' => $dynamic_labels,
    ],
    'filter_modal' => [
        'showAnserFilter' => true,
        'showResourceFilter' => true,
        'showAuditStatus' => true,
        'dynamic_labels' => $dynamic_labels,
    ],
    'activebtn' => $activebtn,
    'dynamic_labels' => $dynamic_labels,
    'offset' => $offset,
    'is_more_data' => $is_more_data,
];
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_page', compact('ttm_page_config'));
