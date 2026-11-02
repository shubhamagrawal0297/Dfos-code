<?php
$ttm_page_config = [
    'list_row_class' => 'secondary_form_list',
    'clear_filter_url' => site_url('admin/web/formviaform/tasktome/secondary-form-list'),
    'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/secondaryFormTaskListFilter',
    'page_subtitle' => 'Complete assigned secondary form tasks',
    'show_pending_completed' => true,
    'table_toggle_url' => site_url('admin/web/formviaform/tasktome/secondary-form-list-table-view?is_uiSwitch=2'),
    'data_partial' => 'form_via_form/webaudit/tasktome/task_to_me_secondary_form_data',
    'data_vars' => [
        'secondary_form_list' => $secondary_form_list,
        'dynamic_labels' => $dynamic_labels,
        'filter_status' => $filter_status ?? 1,
    ],
    'filter_modal' => [
        'showAnserFilter' => true,
        'showResourceFilter' => true,
        'showLineFilter' => $showLineFilter ?? false,
        'lineFilterLabel' => $lineFilterLabel ?? '',
        'showAuditDateFilter' => $showAuditDateFilter ?? false,
        'auditDateFilterLabel' => $auditDateFilterLabel ?? '',
        'dynamic_labels' => $dynamic_labels,
    ],
    'activebtn' => $activebtn,
    'dynamic_labels' => $dynamic_labels,
    'offset' => $offset,
    'is_more_data' => $is_more_data,
];
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_page', compact('ttm_page_config'));
