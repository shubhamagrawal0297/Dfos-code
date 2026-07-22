<?php
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_submission_cards', [
    'ttm_items' => $ncApprovals ?? [],
    'ttm_card_mode' => 'nc_approval',
    'dynamic_labels' => $dynamic_labels,
]);
