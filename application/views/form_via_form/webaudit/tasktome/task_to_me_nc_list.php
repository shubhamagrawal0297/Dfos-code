<?php
$ttm_page_config = [
    'list_row_class' => 'nc_list',
    'clear_filter_url' => site_url('admin/web/formviaform/tasktome/nc-list'),
    'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncTaskListFilter',
    'page_subtitle' => 'Review and action your assigned NC tasks',
    'show_pending_completed' => true,
    'show_all_filter' => false,
    'show_rejected_filter' => false,
    'data_partial' => 'form_via_form/webaudit/tasktome/task_to_me_nc_list_data',
    'data_vars' => [
        'nc_list' => $nc_list,
        'dynamic_labels' => $dynamic_labels,
    ],
    'filter_modal' => [
        'showAnserFilter' => false,
        'showResourceFilter' => false,
        'dynamic_labels' => $dynamic_labels,
    ],
    'activebtn' => $activebtn,
    'dynamic_labels' => $dynamic_labels,
    'no_header_enable' => $no_header_enable ?? 0,
    'offset' => $offset,
    'is_more_data' => $is_more_data,
];
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_page', compact('ttm_page_config'));
