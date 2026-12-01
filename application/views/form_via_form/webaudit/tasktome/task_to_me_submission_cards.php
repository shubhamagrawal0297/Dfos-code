<?php
$ttm_items    = isset($ttm_items) ? $ttm_items : [];
$ttm_card_mode = isset($ttm_card_mode) ? $ttm_card_mode : 'nc';
//@mitesh@19112026#NpdNcAuditNormalView - Hero still defaults NC audit details to tabular, except NPD department 13
$ttmUseTabularNcAudit = ($_SERVER['HTTP_HOST'] == HERO_URL);
if ($ttmUseTabularNcAudit && $ttm_card_mode === 'nc_audit') {
    $ttmModuleId = isset($this->module_id) ? (int) $this->module_id : 0;
    $ttmModuleDeptRow = $ttmModuleId > 0
        ? $this->db->query("SELECT module_department FROM modules WHERE module_id = {$ttmModuleId}")->row()
        : null;
    if ($ttmModuleDeptRow && (int) $ttmModuleDeptRow->module_department === 13) {
        $ttmUseTabularNcAudit = false;
    }
}

foreach ($ttm_items as $data) {
    $redirectUrl     = '';
    $title           = '';
    $ticket          = null;
    $auditDate       = null;
    $statusLabel     = 'Pending';
    $statusBadgeClass = 'badge-pending';
    $isCompleted     = false;
    $isRejected      = false;
    $imageScreenName = 'TTM - NC List Screen';
    $hasQuestion     = false;
    $questionValue   = '';
    $hasAnswerRemark = false;
    $answerRemarkLabel = 'Remark - ';
    $showSubmittedBy = true;
    $showSecondaryFormBtn = false;
    $secondaryFormBtnUrl = '';
    $secondaryFormBtnLabel = '';
    $showNcCardColorBtn = false;
    $ncCardColor = '';
    $showNextNcSecondaryBtn = false;
    $nextNcSecondaryLabel = '';

    switch ($ttm_card_mode) {
        case 'nc':
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-detail?audit_id=' . $data->audit_id . '&nc_id=' . $data->answer_id . '&nc_audit_id=' . $data->audit_id;
            if (isset($data->is_closureform_pending) && $data->is_closureform_pending == 1) {
                $backBtnUrlEncoded = isset($backBtnUrl) ? base64_encode($backBtnUrl) : (base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']));
                $redirectUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $data->nc_form_id . '?nc_id=' . $data->answer_id . '&redirect=tasktome_nc&reference_screen_name=ttmnclist&nc_audit_id=' . $data->audit_id . '&backbtn=' . $backBtnUrlEncoded;
            }
            $title = $data->form_name;
            $ticket = $data->audit_id;
            $auditDate = $data->audit_date;
            if ($data->task_status == '2') {
                $statusLabel = 'Completed';
                $statusBadgeClass = 'badge-completed';
            } elseif ($data->task_status == '3') {
                $statusLabel = 'Disabled';
                $statusBadgeClass = 'badge-pending';
            } else {
                $statusLabel = 'Pending';
                $statusBadgeClass = 'badge-pending';
            }
            $isCompleted = ($data->process_cate_auditcolor == '' && $data->task_status == '2');
            $hasQuestion = !empty($dynamic_labels->app_question);
            $questionValue = $data->question_name;
            $hasAnswerRemark = !empty($data->answer_remark);
            $answerRemarkLabel = $data->answer_remark_label ? $data->answer_remark_label : 'Remark - ';
            $imageScreenName = 'TTM - NC List Screen';
            break;

        case 'nc_audit_detail':
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-detail?audit_id=' . $data->audit_id . '&nc_id=' . $data->answer_id . '&nc_audit_id=' . $data->audit_id . '&screen=nc-audit-list-detail';
            if (isset($data->is_closureform_pending) && $data->is_closureform_pending == 1 && $data->task_status == 1) {
                $backBtnUrlEncoded = isset($backBtnUrl) ? base64_encode($backBtnUrl) : (base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']));
                $redirectUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $data->nc_form_id . '?nc_id=' . $data->answer_id . '&redirect=tasktome_nc&reference_screen_name=ttmnclist&nc_audit_id=' . $data->audit_id . '&backbtn=' . $backBtnUrlEncoded;
            }
            $title = $data->form_name;
            $ticket = $data->audit_id;
            $auditDate = $data->audit_date;
            if ($data->task_status == '2') {
                $statusLabel = 'Completed';
                $statusBadgeClass = 'badge-completed';
            } elseif ($data->task_status == '3') {
                $statusLabel = 'Disabled';
                $statusBadgeClass = 'badge-pending';
            } else {
                $statusLabel = 'Pending';
                $statusBadgeClass = 'badge-pending';
            }
            $isCompleted = ($data->process_cate_auditcolor == '' && $data->task_status == '2');
            $hasQuestion = !empty($dynamic_labels->app_question);
            $questionValue = $data->question_name;
            $hasAnswerRemark = !empty($data->answer_remark);
            $answerRemarkLabel = $data->answer_remark_label ? $data->answer_remark_label : 'Remark - ';
            $imageScreenName = 'TTM - NC Audit List Detail Screen';
            if (!empty($data->next_ncsecondary_name)) {
                $showNextNcSecondaryBtn = true;
                $nextNcSecondaryLabel = '<b>' . $dynamic_labels->next_formname_label . '</b> ' . $data->next_ncsecondary_name;
            }
            break;

        case 'secondary':
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/secondary-form-detail?audit_id=' . $data->fvf_main_audit_id . '&form_id=' . $data->fvf_main_form_id . '&filter_status=' . $filter_status;
            $title = $data->fvf_main_form_name;
            $ticket = $data->fvf_main_audit_id;
            $auditDate = $data->created_at;
            if (isset($filter_status) && $filter_status && $filter_status == 2) {
                $statusLabel = 'Completed';
                $statusBadgeClass = 'badge-completed';
            } else {
                $statusLabel = 'Pending';
                $statusBadgeClass = 'badge-pending';
            }
            $isCompleted = (isset($filter_status) && $filter_status && $filter_status == 2) && ($data->process_cate_auditcolor == '');
            $imageScreenName = 'TTM - Seconday Form List Screen';
            if (isset($data->secondaryFormData) && $data->secondaryFormData) {
                if ($data->secondaryFormData->is_section_wise_audit == 1 && $data->secondaryFormData->is_section_show == 1) {
                    $secondaryFormBtnUrl = site_url() . 'admin/web/formviaform/main/section/' . $data->secondaryFormData->form_id . '?linked_mainaudit_id=' . $data->fvf_main_audit_id . '&redirect=tasktome_secondary&is_detailbtn_form=1&backbtn=' . base64_encode(site_url() . 'admin/web/formviaform/tasktome/secondary-form-list' . '?' . $_SERVER['QUERY_STRING']);
                } else {
                    $secondaryFormBtnUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $data->secondaryFormData->form_id . '?linked_mainaudit_id=' . $data->fvf_main_audit_id . '&is_detailbtn_form=1&backbtn=' . base64_encode(site_url() . 'admin/web/formviaform/tasktome/secondary-form-list' . '?' . $_SERVER['QUERY_STRING']);
                    if ($data->secondaryFormData->fvf_section_id) {
                        $secondaryFormBtnUrl .= '&fvf_section_id=' . $data->secondaryFormData->fvf_section_id;
                    }
                }
                if ($data->secondaryFormData->fvf_main_audit_id) {
                    $secondaryFormBtnUrl .= '&fvf_main_audit_id=' . $data->secondaryFormData->fvf_main_audit_id;
                }
                if ($data->secondaryFormData->open_url_status == 0) {
                    $showSecondaryFormBtn = true;
                    $secondaryFormBtnLabel = '<b>' . $data->secondaryFormData->labelData->label_name . '</b> ' . $data->secondaryFormData->form_name;
                }
            }
            break;

        case 'sub':
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/sub-form-detail?audit_id=' . $data->fvf_main_audit_id . '&form_id=' . $data->fvf_main_form_id . '&filter_status=' . $filter_status;
            $title = $data->fvf_main_form_name;
            $ticket = $data->fvf_main_audit_id;
            $auditDate = $data->created_at;
            if (isset($_GET['filter_status']) && $_GET['filter_status'] && $_GET['filter_status'] == 2) {
                $statusLabel = 'Completed';
                $statusBadgeClass = 'badge-completed';
            } else {
                $statusLabel = 'Pending';
                $statusBadgeClass = 'badge-pending';
            }
            $isCompleted = (isset($_GET['filter_status']) && $_GET['filter_status'] && $_GET['filter_status'] == 2) && ($data->process_cate_auditcolor == '');
            break;

        case 'nc_audit':
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-list-detail/' . $data->audit_id;
            if ($ttmUseTabularNcAudit) { //@mitesh@11022026#AnswerRemarkColumn - Default Tabular view for Hero only; NPD department 13 stays on normal view
                $redirectUrl .= '?screen=tabular_view';
            }
            $title = $data->form_name;
            $ticket = isset($data->fvf_main_audit_id) ? $data->fvf_main_audit_id : $data->audit_id;
            $auditDate = $data->audit_date;
            if ($data->task_status == 2) {
                $statusLabel = 'Completed';
                $statusBadgeClass = 'badge-completed';
            } elseif ($data->task_status == 1 || $data->task_status == 0) {
                $statusLabel = 'Pending';
                $statusBadgeClass = 'badge-pending';
            } elseif ($data->task_status == 3) {
                $statusLabel = 'Disabled';
                $statusBadgeClass = 'badge-pending';
            }
            $isCompleted = ($data->process_cate_auditcolor == '' && $data->task_status == 2);
            $imageScreenName = 'TTM - NC Audit List Screen';
            if (!empty($data->nc_card_color)) {
                $showNcCardColorBtn = true;
                $ncCardColor = $data->nc_card_color;
            }
            break;

        case 'audit_approval':
            $redirectUrl = site_url() . 'admin/web/formviaform/approval/audit-detail/' . $data->fvf_main_audit_id . '?adata=' . $data->adata . '&screen=ttm';
            $title = $data->fvf_main_form_name;
            $ticket = $data->fvf_main_audit_id;
            $auditDate = $data->audit_date;
            if ($data->approve_status == 0) {
                $statusLabel = 'Pending';
                $statusBadgeClass = 'badge-pending';
            } elseif ($data->approve_status == 1) {
                $statusLabel = 'Approved';
                $statusBadgeClass = 'badge-completed';
            } elseif ($data->approve_status == 2) {
                $statusLabel = 'Rejected';
                $statusBadgeClass = 'badge-rejected';
                $isRejected = true;
            }
            $isCompleted = ($data->approve_status == 1);
            $imageScreenName = 'TTM - Audit Approval Screen';
            break;

        case 'nc_assign':
            $backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-assign-audit-list';
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-assign-audit-list/detail/' . $data->fvf_main_audit_id . '?adata=' . $data->adata . '&screen=ttm&backUrl=' . $backUrl;
            $title = $data->fvf_main_form_name;
            $ticket = $data->fvf_main_audit_id;
            $auditDate = $data->audit_date;
            if ($data->nc_approval_status == 0) {
                $statusLabel = 'Pending';
                $statusBadgeClass = 'badge-pending';
            } elseif ($data->nc_approval_status == 1) {
                $statusLabel = 'Completed';
                $statusBadgeClass = 'badge-completed';
            } elseif ($data->nc_approval_status == 2) {
                $statusLabel = 'Rejected';
                $statusBadgeClass = 'badge-rejected';
                $isRejected = true;
            }
            $isCompleted = ($data->nc_approval_status == 1);
            $imageScreenName = 'TTM - Audit Approval Screen';
            break;

        case 'nc_approval':
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-approval-detail?audit_id=' . $data->fvf_main_audit_id . '&nc_id=' . $data->fvf_main_ans_id;
            $title = $data->fvf_main_form_name;
            $ticket = $data->fvf_main_audit_id;
            $auditDate = $data->created_at;
            if ($data->process_cate_auditcolor == '') {
                if ($data->is_remark_checked == '3') {
                    $statusLabel = 'Rejected';
                    $statusBadgeClass = 'badge-rejected';
                    $isRejected = true;
                } elseif ($data->nc_approve_status == '1') {
                    $statusLabel = 'Completed';
                    $statusBadgeClass = 'badge-completed';
                } elseif ($data->nc_approve_status == '2') {
                    $statusLabel = 'Rejected';
                    $statusBadgeClass = 'badge-rejected';
                    $isRejected = true;
                } else {
                    $statusLabel = 'Pending';
                    $statusBadgeClass = 'badge-pending';
                }
            }
            $isCompleted = ($data->process_cate_auditcolor == '' && $data->nc_approve_status == '1' && $data->is_remark_checked != '3');
            $hasQuestion = !empty($dynamic_labels->app_question);
            $questionValue = $data->fvf_main_field_name;
            break;

        case 'nc_audit_approval':
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-approval-list-detail/' . $data->audit_id . '?screen=tabular_view';
            $title = $data->form_name;
            $ticket = isset($data->fvf_main_audit_id) ? $data->fvf_main_audit_id : $data->audit_id;
            $auditDate = $data->audit_date;
            if (isset($_GET['filter_status']) && $_GET['filter_status'] && $_GET['filter_status'] == 2) {
                $statusLabel = 'Completed';
                $statusBadgeClass = 'badge-completed';
            } elseif ($data->process_cate_auditcolor == '') {
                if ($data->task_status == '3') {
                    $statusLabel = 'Disabled';
                    $statusBadgeClass = 'badge-pending';
                } elseif ($data->task_status == '2') {
                    $statusLabel = 'Completed';
                    $statusBadgeClass = 'badge-completed';
                } else {
                    $statusLabel = 'Pending';
                    $statusBadgeClass = 'badge-pending';
                }
            }
            $isCompleted = (isset($_GET['filter_status']) && $_GET['filter_status'] && $_GET['filter_status'] == 2)
                || ($data->process_cate_auditcolor == '' && $data->task_status == '2');
            break;
    }

    $hasCustomColor = (isset($data->process_cate_auditcolor) && $data->process_cate_auditcolor != '');
    $processCateTone = $hasCustomColor ? activity_process_cate_tone($data->process_cate_auditcolor) : '';
    $cardClasses = 'submission-card'
        . ($isCompleted ? ' is-completed' : '')
        . ($isRejected ? ' is-rejected' : '')
        . ($hasCustomColor ? ' card-custom-color' : '')
        . ($processCateTone === 'pass' ? ' card-cate-pass' : '')
        . ($processCateTone === 'fail' ? ' card-cate-fail' : '');
    $cardAccentStyle = $hasCustomColor
        ? 'style="--card-accent-color:' . htmlspecialchars($data->process_cate_auditcolor, ENT_QUOTES, 'UTF-8') . ';"'
        : '';

    $dynamicAnswerCount = 0;
    if (!empty($data->answer_json)) {
        foreach ($data->answer_json as $ans) {
            $answerValue = isset($ans->answer) ? trim($ans->answer) : '';
            if ($ans->fvf_main_field_type == 'MultipleImage') {
                $imageParts = $answerValue !== '' ? array_filter(array_map('trim', explode(',', $answerValue))) : [];
                if (!empty($imageParts)) {
                    $dynamicAnswerCount++;
                }
            } elseif ($answerValue !== '') {
                $dynamicAnswerCount++;
            }
        }
    }

    $hasProxyDate = isset($dynamic_labels->proxy_date_list) && !empty($data->proxyDate);
    $hasResource = (!empty($data->resource_label) && !empty($data->resource_name));
    $hasSku = (!empty($data->sku_name));
    $hasSubmittedBy = $showSubmittedBy && isset($dynamic_labels->submitted_by_list) && isset($data->audited_by) && trim($data->audited_by) !== '';
    $hasAuditDate = isset($dynamic_labels->audit_date_list) && !empty($auditDate);
    $hasTicketRow = isset($dynamic_labels->ticket_no_list) && $ticket !== null && $ticket !== '';
    $hasFixedTopPrimary = $hasSubmittedBy || $hasAuditDate || $hasQuestion || $hasAnswerRemark;
    $hasFixedTop = $hasFixedTopPrimary || $hasProxyDate || $hasSku;
    $hasDynamicBottom = ($dynamicAnswerCount > 0) || $hasResource;
    $hasCardContent = $hasFixedTop || $hasDynamicBottom;
?>
<div class="col-md-6">
    <div class="card-link">
        <div class="<?=$cardClasses?>" <?=$cardAccentStyle?>>

            <div class="card-status-strip"></div>

            <div class="card-inner">

                <div class="card-header-row">
                    <span class="card-form-icon" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </span>
                    <div class="card-title-marquee" title="<?=htmlspecialchars($title, ENT_QUOTES, 'UTF-8')?>">
                        <h3 class="card-title"><span class="card-title-text"><?=htmlspecialchars($title, ENT_QUOTES, 'UTF-8')?></span></h3>
                    </div>
                    <span class="card-status-badge <?=$statusBadgeClass?>">
                        <span class="badge-dot"></span>
                        <?=$statusLabel?>
                    </span>
                </div>

                <?php if ($hasTicketRow) { ?>
                <div class="card-ticket-duration-row">
                    <div class="card-ticket-duration-line1">
                        <div class="card-ticket-id-group">
                            <span class="card-ticket-id"># <?=$ticket?></span>
                            <button
                                class="copy-audit-id-btn card-no-nav"
                                data-copy-value="<?=$ticket?>"
                                onclick="event.preventDefault();event.stopPropagation();copyAuditId(this);return false;"
                            >
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <rect x="9" y="9" width="13" height="13" rx="2"/>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                </svg>
                                <span class="copy-tooltip">Copy</span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <?php if ($hasCardContent || $hasTicketRow) { ?>
                <div class="card-divider"></div>
                <?php } ?>

                <?php if ($hasFixedTop) { ?>
                <div class="card-fixed-top-row<?=!$hasDynamicBottom ? ' card-fixed-top-row--before-footer' : ''?>">
                    <div class="card-fixed-top">
                        <div class="card-fixed-fields-stack">
                        <?php if ($hasFixedTopPrimary) { ?>
                        <div class="card-meta-grid card-meta-grid--fixed-top">
                            <?php if ($hasSubmittedBy) { ?>
                            <div class="card-meta-item">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$dynamic_labels->submitted_by_list?></span>
                                </div>
                                <span class="meta-value"><?=htmlspecialchars($data->audited_by, ENT_QUOTES, 'UTF-8')?></span>
                            </div>
                            <?php } ?>
                            <?php if ($hasAuditDate) { ?>
                            <div class="card-meta-item">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                            <line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/>
                                            <line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$dynamic_labels->audit_date_list?></span>
                                </div>
                                <span class="meta-value"><?=(new DateTime($auditDate))->format('d F Y \a\t h:i a')?></span>
                            </div>
                            <?php } ?>
                        </div>
                        <?php } ?>

                        <?php if ($hasQuestion) { ?>
                            <div class="card-stack-field">
                                <div class="card-label-row">
                                    <span class="card-field-icon card-field-icon--question" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="-2 -2 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22z"/>
                                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$dynamic_labels->app_question?></span>
                                </div>
                                <span class="meta-value"><?=htmlspecialchars($questionValue, ENT_QUOTES, 'UTF-8')?></span>
                            </div>
                        <?php } ?>

                        <?php if ($hasAnswerRemark) { ?>
                            <div class="card-stack-field">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=htmlspecialchars($answerRemarkLabel, ENT_QUOTES, 'UTF-8')?></span>
                                </div>
                                <span class="meta-value"><?=htmlspecialchars($data->answer_remark, ENT_QUOTES, 'UTF-8')?></span>
                            </div>
                        <?php } ?>

                        <?php if ($hasSku) { ?>
                            <div class="card-stack-field">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$data->sku_label?></span>
                                </div>
                                <span class="meta-value"><?=htmlspecialchars($data->sku_name, ENT_QUOTES, 'UTF-8')?></span>
                            </div>
                        <?php } ?>

                        <?php if ($hasProxyDate) { ?>
                            <div class="card-stack-field">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                            <line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/>
                                            <line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$dynamic_labels->proxy_date_list?></span>
                                </div>
                                <span class="meta-value"><?=htmlspecialchars($data->proxyDate, ENT_QUOTES, 'UTF-8')?></span>
                            </div>
                        <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <?php if ($hasDynamicBottom) { ?>
                <div class="card-body-row<?=$hasFixedTop ? ' card-body-row--dynamic' : ''?>">
                    <div class="card-body-fields">
                        <div class="card-fields-stack card-fields-stack--dynamic">
                        <?php if ($dynamicAnswerCount > 0) { ?>
                        <div class="card-dynamic-answers-wrap">
                            <div class="card-dynamic-answers-panel">
                        <?php
                        if (!empty($data->answer_json)) {
                            foreach ($data->answer_json as $ans) {
                                if ($ans->fvf_main_field_type != 'MultipleImage') {
                                    $answerValue = isset($ans->answer) ? trim($ans->answer) : '';
                                    if ($answerValue === '') {
                                        continue;
                                    }
                                    $answerLabel = (isset($ans->question_prefix) && trim($ans->question_prefix) !== '') ? trim($ans->question_prefix) : '';
                                    if ($answerLabel === '' && !empty($dynamic_labels->app_answer)) {
                                        $answerLabel = $dynamic_labels->app_answer;
                                    }
                        ?>
                            <div class="card-stack-field<?=($answerLabel === '' ? ' card-stack-field--value-only' : '')?>">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <?php if ($answerLabel !== '') { ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                                        </svg>
                                        <?php } else { ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                        <?php } ?>
                                    </span>
                                    <?php if ($answerLabel !== '') { ?>
                                    <span class="meta-label"><?=htmlspecialchars($answerLabel, ENT_QUOTES, 'UTF-8')?></span>
                                    <?php } ?>
                                </div>
                                <span class="meta-value"><pre><?=nl2br($answerValue)?></pre></span>
                            </div>
                        <?php
                                }
                            }
                        }
                        if (!empty($data->answer_json)) {
                            foreach ($data->answer_json as $ans) {
                                if ($ans->fvf_main_field_type == 'MultipleImage') {
                                    $answerValue = isset($ans->answer) ? trim($ans->answer) : '';
                                    $images = $answerValue !== '' ? array_filter(array_map('trim', explode(',', $answerValue))) : [];
                                    if (empty($images)) {
                                        continue;
                                    }
                                    $answerLabel = (isset($ans->question_prefix) && trim($ans->question_prefix) !== '') ? trim($ans->question_prefix) : '';
                                    if ($answerLabel === '' && !empty($dynamic_labels->app_answer)) {
                                        $answerLabel = $dynamic_labels->app_answer;
                                    }
                        ?>
                            <div class="card-stack-field card-stack-field--images<?=($answerLabel === '' ? ' card-stack-field--value-only' : '')?>">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <?php if ($answerLabel !== '') { ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                                        </svg>
                                        <?php } else { ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <polyline points="21 15 16 10 5 21"/>
                                        </svg>
                                        <?php } ?>
                                    </span>
                                    <?php if ($answerLabel !== '') { ?>
                                    <span class="meta-label"><?=htmlspecialchars($answerLabel, ENT_QUOTES, 'UTF-8')?></span>
                                    <?php } ?>
                                </div>
                                <span class="meta-value meta-value--images">
                                    <?php foreach ($images as $img) {
                                        if (!$img) {
                                            continue;
                                        }
                                    ?>
                                        <img
                                            src="<?=htmlspecialchars($img, ENT_QUOTES, 'UTF-8')?>"
                                            alt="Image"
                                            width="20"
                                            height="20"
                                            title="Click here to preview"
                                            class="cursor_pointer"
                                            style="border-radius:4px"
                                            onclick="event.preventDefault();event.stopPropagation();showDetails('<?=htmlspecialchars($img, ENT_QUOTES, 'UTF-8')?>',true,'<?=htmlspecialchars($imageScreenName, ENT_QUOTES, 'UTF-8')?>')"
                                        />
                                    <?php } ?>
                                </span>
                            </div>
                        <?php
                                }
                            }
                        }
                        ?>
                            </div>
                            <button type="button" class="card-view-more-btn card-no-nav" hidden onclick="return toggleCardDynamicAnswers(this, event);">
                                View more
                            </button>
                        </div>
                        <?php } ?>

                        <?php if ($hasResource) { ?>
                            <div class="card-stack-field">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=htmlspecialchars($data->resource_label, ENT_QUOTES, 'UTF-8')?></span>
                                </div>
                                <span class="meta-value"><?=htmlspecialchars($data->resource_name, ENT_QUOTES, 'UTF-8')?></span>
                            </div>
                        <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <div class="card-footer-bar">
                    <div class="card-footer-row">
                    <?php if ($showSecondaryFormBtn) { ?>
                        <button type="button" class="card-action-btn card-no-nav card-secondary-form-btn" data-href="<?=htmlspecialchars($secondaryFormBtnUrl, ENT_QUOTES, 'UTF-8')?>" onclick="event.preventDefault();event.stopPropagation();window.location.href=this.dataset.href;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                            <span><?=$secondaryFormBtnLabel?></span>
                        </button>
                    <?php } ?>
                    <?php if ($showNcCardColorBtn) { ?>
                        <span class="card-action-btn card-no-nav" style="background-color:<?=htmlspecialchars($ncCardColor, ENT_QUOTES, 'UTF-8')?>;border-radius:25px;" onclick="event.preventDefault();event.stopPropagation();">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                        </span>
                    <?php } ?>
                    <?php if ($showNextNcSecondaryBtn) { ?>
                        <span class="card-action-btn card-no-nav card-secondary-form-btn card-next-nc-secondary-btn" onclick="event.preventDefault();event.stopPropagation();">
                            <span><?=$nextNcSecondaryLabel?></span>
                        </span>
                    <?php } ?>
                    </div>
                    <a href="<?= htmlspecialchars($redirectUrl, ENT_QUOTES, 'UTF-8') ?>" title="View Details" class="card-action-btn card-action-btn--primary card-no-nav">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                            <polyline points="15 3 21 3 21 9"/>
                            <line x1="10" y1="14" x2="21" y2="3"/>
                        </svg>
                        <span>View Details</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
<?php } ?>

<?php if (empty($ttm_items)) { ?>
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" alt="No records found" />
        </div>
    </div>
<?php } ?>
