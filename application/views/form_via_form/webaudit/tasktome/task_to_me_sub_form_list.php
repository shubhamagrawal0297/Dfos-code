<?php
$ttm_page_config = [
    'list_row_class' => 'sub_form_list',
    'clear_filter_url' => site_url('admin/web/formviaform/tasktome/sub-form-list'),
    'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/subFormTaskListFilter',
    'page_subtitle' => 'Complete assigned sub form tasks',
    'show_pending_completed' => true,
    'data_partial' => 'form_via_form/webaudit/tasktome/task_to_me_sub_form_list_data',
    'data_vars' => [
        'sub_form_list' => $sub_form_list,
        'dynamic_labels' => $dynamic_labels,
        'filter_status' => isset($_GET['filter_status']) ? $_GET['filter_status'] : 1,
    ],
    'filter_modal' => [
        'showAnserFilter' => true,
        'showResourceFilter' => true,
        'dynamic_labels' => $dynamic_labels,
    ],
    'activebtn' => $activebtn,
    'dynamic_labels' => $dynamic_labels,
    'offset' => $offset,
    'is_more_data' => $is_more_data,
];
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_page', compact('ttm_page_config'));
