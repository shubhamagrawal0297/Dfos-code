<?php
//@kiran@25062024#ncapprovalweb
$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
$this->load->view('form_via_form/webaudit/activity/activity_detail_portlet_styles');
$this->load->view('form_via_form/webaudit/tasktome/ttm_nc_detail_field_helpers');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<?php

$dynamic_labels = $dynamicLabel;

$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-approval-list';
}

$auditMeta = $this->Sitefunction->fetchData(
    'form_via_form_main_audits',
    ['fvf_main_audit_id' => $audit_id],
    'linked_mainaudit_id,fvf_main_audit_id,user_id,created_at'
)[0] ?? null;

$linked_mainaudit_id = ($auditMeta && !empty($auditMeta->linked_mainaudit_id)) ? $auditMeta->linked_mainaudit_id : $audit_id;
$viewDetailsUrl = site_url() . 'admin/web/formviaform/main/auditedform/list/detail/' . $linked_mainaudit_id . '?is_screen=audit_approval';

$auditorMeta = $auditMeta
    ? ($this->Sitefunction->fetchData(
        'users',
        ['user_id' => $auditMeta->user_id, 'deleted_at' => '0000-00-00 00:00:00'],
        "CONCAT(firstname,' ',lastname) as audited_by"
    )[0] ?? null)
    : null;

$submittedByLabel = $dynamic_labels->submitted_by_details ?? ($dynamic_labels->submitted_by_list ?? 'Submitted By');
$auditDateLabel = $dynamic_labels->audit_date_details ?? ($dynamic_labels->audit_date_list ?? 'Audit Date');
$auditDateValue = $auditMeta && !empty($auditMeta->created_at)
    ? (new DateTime($auditMeta->created_at))->format('d F, Y | h:i a')
    : '';
$submittedByValue = $auditorMeta->audited_by ?? '';

$hasTaskFields = (
    !empty($nc_detail->task_status_name)
    || !empty($nc_detail->task_responsibility_name)
    || !empty($nc_detail->task_assigned_by)
    || ($nc_detail->task_status == 2 && !empty($nc_detail->task_completion_date))
);
$hasNcFields = (
    !empty($nc_detail->nc_approve_data)
    && (
        !empty($nc_detail->nc_approve_data->nc_approve_status_name)
        || !empty($nc_detail->nc_approve_data->nc_approver_remark)
        || !empty($nc_detail->nc_approve_data->nc_approved_by)
    )
);
?>
<style>
    .m-body .m-content.ttm-nc-approval-detail-page {
        padding: 24px 24px 20px;
        background: #F8FAFC;
    }
    .ttm-nc-approval-detail-page .activity-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .ttm-nc-approval-detail-page .activity-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
    }
    .ttm-nc-approval-detail-page .activity-detail-header__id {
        display: inline-block;
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #1E293B;
    }
    .ttm-nc-approval-detail-page .activity-detail-header__actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        margin-left: auto;
    }
    .ttm-nc-approval-detail-page .activity-detail-view-btn,
    .ttm-nc-approval-detail-page .activity-detail-back-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        height: 38px !important;
        min-height: 38px !important;
        box-sizing: border-box;
        font-size: 13px;
        font-weight: 600;
        line-height: 1 !important;
        text-decoration: none;
        white-space: nowrap;
        border-radius: 10px !important;
    }
    .ttm-nc-approval-detail-page .activity-detail-view-btn {
        gap: 8px;
        padding: 8px 12px !important;
        border: 1.5px solid #90BCE8;
        background: #EBF3FB;
        color: #1E6BAD;
        border-radius: 10px !important;
    }
    .ttm-nc-approval-detail-page .activity-detail-view-btn:hover {
        background: #D6E9F8;
        border-color: #1E6BAD;
        color: #145591;
        text-decoration: none;
    }
    .ttm-nc-approval-detail-page .activity-detail-back-btn {
        gap: 2px;
        padding: 8px 14px !important;
        border: 1.5px solid #5570F1 !important;
        background: transparent !important;
        color: #5570F1 !important;
        border-radius: 10px !important;
        box-shadow: none !important;
        margin: 0 !important;
    }
    .ttm-nc-approval-detail-page .activity-detail-back-btn:hover {
        background: rgba(85, 112, 241, 0.06) !important;
        border-color: #5570F1 !important;
        color: #4461E8 !important;
        text-decoration: none;
    }
    .ttm-nc-approval-detail-page .activity-detail-back-btn__chev {
        font-size: 13px;
        line-height: 1;
        font-weight: 400;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-main-card {
        margin-top: 0;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-main-card > .m-accordion__item-head {
        cursor: default;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-main-card > .m-accordion__item-body {
        display: block !important;
        height: auto !important;
        visibility: visible !important;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel {
        margin-top: 0;
        padding-top: 0;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .detailblock.activity-detail-infra-panel {
        margin: 0 !important;
        flex-direction: column;
        flex-wrap: wrap;
        align-items: stretch;
        gap: 0;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .detailblock.activity-detail-infra-panel > .activity-detail-infra-grid {
        width: 100%;
        max-width: 100%;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .activity-detail-infra-grid--qa-row {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-section-divider {
        width: 100%;
        margin: 16px 0;
        border: 0;
        border-top: 1px solid #E9EAEC;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .meta-value--status-pill {
        padding-left: 18px;
        font-weight: 400;
    }
    .ttm-nc-approval-detail-page .ttm-nc-status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 26px;
        padding: 4px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .ttm-nc-approval-detail-page .ttm-nc-status-pill--approved {
        background: #D1FAE5;
        color: #065F46;
        border-color: #A7F3D0;
    }
    .ttm-nc-approval-detail-page .ttm-nc-status-pill--rejected {
        background: #FEE2E2;
        color: #991B1B;
        border-color: #FECACA;
    }
    .ttm-nc-approval-detail-page .ttm-nc-status-pill--return {
        background: #FFEDD5;
        color: #9A3412;
        border-color: #FED7AA;
    }
    .ttm-nc-approval-detail-page .ttm-nc-status-pill--pending {
        background: #FEF3C7;
        color: #92400E;
        border-color: #FDE68A;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .activity-detail-infra-grid .activity-detail-infra-item .card-label-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .activity-detail-infra-grid .card-field-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        color: #059669;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .activity-detail-infra-grid .card-field-icon--question {
        width: 14px;
        height: 14px;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .activity-detail-infra-grid .card-field-icon svg {
        width: 12px;
        height: 12px;
        display: block;
    }
    .ttm-nc-approval-detail-page .ttm-nc-detail-panel .activity-detail-infra-grid .card-field-icon--question svg {
        width: 14px;
        height: 14px;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-panel {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #E9EAEC;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-panel .form-control {
        border-radius: 8px;
        border: 1px solid #E9EAEC;
        font-size: 13px;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 40px;
        padding: 8px 16px;
        border-radius: 8px;
        border: 1.5px solid transparent;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.2;
        box-shadow: none;
        transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 16px;
        height: 16px;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn__icon svg {
        width: 16px;
        height: 16px;
        display: block;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--approve {
        background: #ECFDF5 !important;
        border-color: #A7F3D0 !important;
        color: #047857 !important;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--approve:hover,
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--approve:focus {
        background: #D1FAE5 !important;
        border-color: #6EE7B7 !important;
        color: #065F46 !important;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.16);
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--reject {
        background: #FEF2F2 !important;
        border-color: #FECACA !important;
        color: #B91C1C !important;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--reject:hover,
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--reject:focus {
        background: #FEE2E2 !important;
        border-color: #FCA5A5 !important;
        color: #991B1B !important;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.14);
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--return {
        background: #FFF7ED !important;
        border-color: #FED7AA !important;
        color: #C2410C !important;
    }
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--return:hover,
    .ttm-nc-approval-detail-page .ttm-nc-approval-btn--return:focus {
        background: #FFEDD5 !important;
        border-color: #FDBA74 !important;
        color: #9A3412 !important;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.16);
    }
    @media (max-width: 767px) {
        .m-body .m-content.ttm-nc-approval-detail-page {
            padding: 16px 12px;
        }
        .ttm-nc-approval-detail-page .ttm-nc-detail-panel .activity-detail-infra-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .ttm-nc-approval-detail-page .ttm-nc-approval-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
<script>document.body.classList.add('activity-page-ui', 'ttm-nc-approval-detail-page');</script>
<div class="m-content activity-detail-page-content ttm-nc-approval-detail-page">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="activity-detail-header">
                    <div class="activity-detail-header__text">
                        <h1 class="activity-detail-header__title">NC Approve/Reject</h1>
                        <span class="activity-detail-header__id">#<?= (int) $audit_id ?></span>
                    </div>
                    <div class="activity-detail-header__actions">
                        <a href="<?= $viewDetailsUrl ?>" class="activity-detail-view-btn">View Details</a>
                        <a href="<?= $backUrl ?>" class="activity-detail-back-btn">
                            <span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body activity-detail-body">
            <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">
                <div class="m-accordion__item main_form_accordian ttm-nc-approval-main-card">
                    <div class="m-accordion__item-head" role="tab" aria-expanded="true">
                        <span class="m-accordion__item-title detail-success">
                            <h4><?= htmlspecialchars($nc_detail->fvf_main_form_name ?? '', ENT_QUOTES, 'UTF-8') ?></h4>
                            <?php if ($submittedByValue !== '') {
                                $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                                    'icon' => 'user',
                                    'label' => $submittedByLabel,
                                    'value' => htmlspecialchars($submittedByValue, ENT_QUOTES, 'UTF-8'),
                                ]);
                            } ?>
                            <?php if ($auditDateValue !== '') {
                                $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                                    'icon' => 'calendar',
                                    'label' => $auditDateLabel,
                                    'value' => $auditDateValue,
                                ]);
                            } ?>
                        </span>
                    </div>
                    <div class="m-accordion__item-body collapse show" role="tabpanel">
                        <div class="ttm-nc-detail-panel">
                                <div class="detailblock activity-detail-infra-panel">
                                    <div class="activity-detail-infra-grid activity-detail-infra-grid--qa-row">
                                    <?php
                                    ttm_nc_detail_render_field('Section Name', $nc_detail->fvf_section_name ?? '', ['icon' => 'section', 'allow_empty' => true]);
                                    ttm_nc_detail_render_field($dynamicLabel->app_question ?? 'Question', $nc_detail->fvf_main_field_name ?? '', ['icon' => 'question', 'allow_empty' => true]);
                                    ttm_nc_detail_render_field($dynamicLabel->app_answer ?? 'Answer', $nc_detail->answer ?? '', ['icon' => 'answer', 'allow_empty' => true]);
                                    ?>
                                    </div>

                                    <?php if ($hasTaskFields) { ?>
                                    <hr class="ttm-nc-detail-section-divider">
                                    <div class="activity-detail-infra-grid">
                                    <?php
                                    if (!empty($nc_detail->task_status_name)) {
                                        ttm_nc_detail_render_field('Task Status', $nc_detail->task_status_name, ['icon' => 'status']);
                                    }
                                    if (!empty($nc_detail->task_responsibility_name)) {
                                        ttm_nc_detail_render_field('Task Responsibility', $nc_detail->task_responsibility_name, ['icon' => 'user']);
                                    }
                                    if (!empty($nc_detail->task_assigned_by)) {
                                        ttm_nc_detail_render_field('Task Assigned By', $nc_detail->task_assigned_by, ['icon' => 'user']);
                                    }
                                    if ($nc_detail->task_status == 2 && !empty($nc_detail->task_completion_date)) {
                                        ttm_nc_detail_render_field('Task Completion Date', $nc_detail->task_completion_date, ['icon' => 'calendar']);
                                    }
                                    ?>
                                    </div>
                                    <?php } ?>

                                    <?php if ($hasNcFields) { ?>
                                    <hr class="ttm-nc-detail-section-divider">
                                    <div class="activity-detail-infra-grid">
                                    <?php
                                    if (!empty($nc_detail->nc_approve_data) && !empty($nc_detail->nc_approve_data->nc_approve_status_name)) {
                                        ttm_nc_detail_render_field('NC approve status', $nc_detail->nc_approve_data->nc_approve_status_name, [
                                            'icon' => 'status',
                                            'status_pill' => true,
                                            'status_code' => $nc_detail->nc_approve_data->nc_approve_status ?? null,
                                        ]);
                                    }
                                    if (!empty($nc_detail->nc_approve_data) && !empty($nc_detail->nc_approve_data->nc_approver_remark)) {
                                        ttm_nc_detail_render_field('NC approval remark', $nc_detail->nc_approve_data->nc_approver_remark, ['icon' => 'remark', 'full_width' => true]);
                                    }
                                    if (!empty($nc_detail->nc_approve_data) && !empty($nc_detail->nc_approve_data->nc_approved_by)) {
                                        ttm_nc_detail_render_field('NC approved by', $nc_detail->nc_approve_data->nc_approved_by, ['icon' => 'user']);
                                    }
                                    ?>
                                    </div>
                                    <?php } ?>
                                </div>

                                <?php if ($nc_detail->is_nc_apr_btn) : ?>
                                <div class="ttm-nc-approval-panel">
                                    <form id="nc-approval-store-form" method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/nc-approve">
                                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <input type="hidden" name="fvf_main_ans_id" value="<?= $nc_detail->fvf_main_ans_id; ?>">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <?php ttm_nc_detail_render_form_label('NC Approval Remark', 'remark'); ?>
                                                <textarea class="form-control" name="nc_approver_remark"></textarea>
                                            </div>
                                            <div class="col-md-12 ttm-nc-approval-actions">
                                                <button type="button" data-nc-approve-status="1" class="btn ttm-nc-approval-btn ttm-nc-approval-btn--approve">
                                                    <span class="ttm-nc-approval-btn__icon" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                                    </span>
                                                    NC Approve
                                                </button>
                                                <button type="button" data-nc-approve-status="2" class="btn ttm-nc-approval-btn ttm-nc-approval-btn--reject">
                                                    <span class="ttm-nc-approval-btn__icon" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                                    </span>
                                                    NC Reject
                                                </button>
                                                <button type="button" data-nc-approve-status="3" class="btn ttm-nc-approval-btn ttm-nc-approval-btn--return">
                                                    <span class="ttm-nc-approval-btn__icon" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/></svg>
                                                    </span>
                                                    NC Return
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/image_preview'); ?>
<?php if (!empty($nc_detail->is_nc_apr_btn)) : ?>
<script>
    function showNcApprovalConfirmSwal(config) {
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon ' + config.iconClass + '">'
            + config.iconHtml
            + '  </div>'
            + '  <span class="sf-status-popup__badge ' + config.iconClass + '">' + config.badgeLabel + '</span>'
            + '  <h3 class="sf-status-popup__title">Are you sure?</h3>'
            + '  <p class="sf-status-popup__text">' + config.message + '</p>'
            + '</div>';

        return Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: config.confirmButtonText,
            cancelButtonText: 'Cancel',
            confirmButtonColor: config.confirmButtonColor,
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        });
    }

    function getNcApprovalConfirmConfig(statusValue) {
        if (statusValue === '1') {
            return {
                iconClass: 'is-enable',
                iconHtml: '&#10003;',
                badgeLabel: 'NC Approve',
                message: 'You are about to <strong>approve</strong> this NC. Do you want to continue?',
                confirmButtonText: 'Yes, Approve',
                confirmButtonColor: '#10b981'
            };
        }
        if (statusValue === '2') {
            return {
                iconClass: 'is-disable',
                iconHtml: '&#9888;',
                badgeLabel: 'NC Reject',
                message: 'You are about to <strong>reject</strong> this NC. Do you want to continue?',
                confirmButtonText: 'Yes, Reject',
                confirmButtonColor: '#ef4444'
            };
        }
        return {
            iconClass: 'is-disable',
            iconHtml: '&#9888;',
            badgeLabel: 'NC Return',
            message: 'You are about to <strong>return</strong> this NC. Do you want to continue?',
            confirmButtonText: 'Yes, Return',
            confirmButtonColor: '#f59e0b'
        };
    }

    $(function() {
        $(document).on('click', '.ttm-nc-approval-detail-page .ttm-nc-approval-btn[data-nc-approve-status]', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var $btn = $(this);
            if ($btn.prop('disabled')) {
                return;
            }

            var approveStatus = String($btn.attr('data-nc-approve-status') || '');
            var $form = $btn.closest('form#nc-approval-store-form');
            if (!$form.length) {
                return;
            }

            var confirmConfig = getNcApprovalConfirmConfig(approveStatus);

            showNcApprovalConfirmSwal(confirmConfig).then(function(result) {
                if (!result.isConfirmed) {
                    return;
                }

                $form.find('input[name="nc_approve_status"]').remove();
                $('<input>', {
                    type: 'hidden',
                    name: 'nc_approve_status',
                    value: approveStatus
                }).appendTo($form);

                $form.find('.ttm-nc-approval-btn[data-nc-approve-status]').prop('disabled', true);
                $form[0].submit();
            });
        });
    });
</script>
<?php endif; ?>
