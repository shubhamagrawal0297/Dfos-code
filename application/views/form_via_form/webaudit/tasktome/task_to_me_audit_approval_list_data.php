<?php
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_submission_cards', [
    'ttm_items' => $approvals ?? [],
    'ttm_card_mode' => 'audit_approval',
    'dynamic_labels' => $dynamic_labels,
    'filter_status' => isset($filter_status) ? $filter_status : null,
]);
