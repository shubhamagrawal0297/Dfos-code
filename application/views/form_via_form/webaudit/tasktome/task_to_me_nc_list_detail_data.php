<?php
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_submission_cards', [
    'ttm_items' => $nc_list ?? [],
    'ttm_card_mode' => 'nc_audit_detail',
    'dynamic_labels' => $dynamic_labels,
    'backBtnUrl' => isset($backBtnUrl) ? $backBtnUrl : null,
]);
