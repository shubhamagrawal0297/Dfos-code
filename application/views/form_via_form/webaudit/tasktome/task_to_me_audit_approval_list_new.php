<?php
$ttm_page_config = [
    'list_row_class' => 'nc_list',
    'clear_filter_url' => site_url('admin/web/formviaform/tasktome/approval/audit-list'),
    'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/auditApprovalsListFilter',
    'page_subtitle' => 'Review audits pending your approval',
    'show_pending_completed' => true,
    'show_rejected_filter' => true,
    'completed_label' => 'Approved',
    'data_partial' => 'form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_data',
    'data_vars' => [
        'approvals' => $approvals,
        'dynamic_labels' => $dynamic_labels,
        'filter_status' => $filter_status ?? 1,
    ],
    'filter_modal' => [
        'showAuditStatus' => true,
        'showAnserFilter' => true,
        'showResourceFilter' => true,
        'showLineFilter' => $showLineFilter ?? false,
        'lineFilterLabel' => $lineFilterLabel ?? 'Line',
        'showAreaFilter' => $showAreaFilter ?? false,
        'areaFilterLabel' => $areaFilterLabel ?? 'Area',
        'showAuditDateFilter' => $showAuditDateFilter ?? false,
        'auditDateFilterLabel' => $auditDateFilterLabel ?? 'Audit Date',
        'dynamic_labels' => $dynamic_labels,
    ],
    'activebtn' => $activebtn,
    'dynamic_labels' => $dynamic_labels,
    'offset' => $offset,
    'is_more_data' => $is_more_data,
    'table_toggle_url' => site_url('admin/web/formviaform/tasktome/approval/audit-list-table-view?is_uiSwitch=2'),
];
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_page', compact('ttm_page_config'));
