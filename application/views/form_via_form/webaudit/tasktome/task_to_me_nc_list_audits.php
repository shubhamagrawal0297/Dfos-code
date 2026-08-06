<?php
$ttm_page_config = [
    'list_row_class' => 'nc_list',
    'clear_filter_url' => site_url('admin/web/formviaform/tasktome/nc-audit-list'),
    'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncTaskAuditListFilter',
    'page_subtitle' => 'Review NC audit assignments',
    'show_pending_completed' => true,
    'show_all_filter' => true,
    'data_partial' => 'form_via_form/webaudit/tasktome/task_to_me_nc_list_audit_data',
    'data_vars' => [
        'nc_list' => $nc_list,
        'dynamic_labels' => $dynamic_labels,
    ],
    /* //@mitesh@20072026#TTM_Search - NC Audits normal view: match table-view filter fields
       (no Main Form Answer / Resource Name). Other TTM tabs unchanged. */
    'filter_modal' => [
        'showAnserFilter' => false,
        'showResourceFilter' => false,
        'is_allfilter' => true,
        'dynamic_labels' => $dynamic_labels,
    ],
    'activebtn' => $activebtn,
    'dynamic_labels' => $dynamic_labels,
    'no_header_enable' => $no_header_enable ?? 0,
    'offset' => $offset,
    'is_more_data' => $is_more_data,
    'table_toggle_url' => site_url('admin/web/formviaform/tasktome/nc-audit-list-table-view?is_uiSwitch=2'),
];
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_page', compact('ttm_page_config'));
