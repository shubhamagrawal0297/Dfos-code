<?php
$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
$this->load->view('form_via_form/webaudit/activity/activity_detail_portlet_styles');
$this->load->view('form_via_form/webaudit/tasktome/ttm_nc_detail_field_helpers');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<?php
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url() . 'admin/web/formviaform/approval/audit-list?activebtn=' . $approval_data->activebtn;
    if ($screen == 'ttm') {
        $backUrl = site_url() . 'admin/web/formviaform/tasktome/approval/audit-list';
    }
}

$linked_mainaudit_id = !empty($approval_data->linked_mainaudit_id) ? $approval_data->linked_mainaudit_id : $fvf_main_audit_id;
$viewDetailsUrl = site_url() . 'admin/web/formviaform/main/auditedform/list/detail/' . $linked_mainaudit_id . '?is_screen=audit_approval';

$approvalStatusTone = 'pending';
if (isset($approval_data->approve_status)) {
    $approveStatus = (int) $approval_data->approve_status;
    if ($approveStatus === 1) {
        $approvalStatusTone = 'approved';
    } elseif ($approveStatus === 2) {
        $approvalStatusTone = 'rejected';
    }
}
?>
<style>
    .m-body .m-content.activity-detail-page-content.audit-approval-detail-page {
        padding: 24px 24px 20px;
        background: #F8FAFC;
    }
    .m-portlet.activity-detail-portlet.audit-approval-detail-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        border: 1px solid #E9EAEC;
    }
    .m-portlet.audit-approval-detail-portlet > .m-portlet__head.activity-detail-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 24px !important;
        border-bottom: 1px solid #E9EAEC;
        background: #ffffff;
    }
    .m-portlet.audit-approval-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }
    .audit-approval-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .audit-approval-detail-header__text {
        min-width: 0;
        flex: 1;
        order: 1;
    }
    .audit-approval-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .audit-approval-detail-header__id {
        display: inline-block;
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: 0.01em;
    }
    .audit-approval-detail-header__actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        margin-left: auto;
        order: 2;
        flex-wrap: wrap;
    }
    .audit-approval-detail-header__actions .activity-detail-view-btn,
    .audit-approval-detail-header__actions .activity-detail-back-btn {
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
        border-radius: 10px;
        transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
    }
    .audit-approval-detail-header__actions .activity-detail-view-btn {
        gap: 8px;
        width: 132px;
        min-width: 132px;
        padding: 8px 12px !important;
        border: 1.5px solid #90BCE8;
        background: #EBF3FB;
        color: #1E6BAD;
        box-shadow: none;
    }
    .audit-approval-detail-header__actions .activity-detail-view-btn:hover {
        background: #D6E9F8;
        border-color: #1E6BAD;
        color: #145591;
        text-decoration: none;
        box-shadow: 0 2px 6px rgba(30, 107, 173, 0.18);
    }
    .audit-approval-detail-header__actions .activity-detail-back-btn {
        gap: 2px;
        width: auto !important;
        min-width: 0 !important;
        padding: 8px 14px !important;
        border: 1.5px solid #5570F1 !important;
        background: transparent !important;
        color: #5570F1 !important;
        box-shadow: none !important;
        margin: 0 !important;
    }
    .audit-approval-detail-header__actions .activity-detail-back-btn:hover {
        background: rgba(85, 112, 241, 0.06) !important;
        border-color: #5570F1 !important;
        color: #4461E8 !important;
        text-decoration: none;
    }
    .audit-approval-detail-header__actions .activity-detail-back-btn__chev {
        display: inline-block;
        margin: 0;
        padding: 0;
        font-size: 13px;
        line-height: 1;
        font-weight: 400;
    }
    .m-portlet.audit-approval-detail-portlet > .m-portlet__body.activity-detail-body {
        padding: 20px !important;
        background: #F8FAFC;
    }
    .audit-approval-detail-portlet .activity-detail-body .row {
        margin-left: 0;
        margin-right: 0;
    }
    .audit-approval-detail-portlet .activity-detail-body .col-md-12,
    .audit-approval-detail-portlet .activity-detail-body .col-lg-12 {
        padding-left: 0;
        padding-right: 0;
    }
    .audit-approval-detail-portlet .audit-approval-accordion-wrap {
        margin-bottom: 18px;
    }
    .audit-approval-detail-portlet .audit-approval-dynamic-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        width: 100%;
        margin-bottom: 16px;
    }
    .audit-approval-detail-portlet .dynamic-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        margin: 0;
        width: 100%;
    }
    .audit-approval-detail-portlet .dynamic-buttons .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 32px;
        padding: 6px 14px;
        margin: 0 !important;
        float: none !important;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
    }
    .audit-approval-detail-portlet .detailblock {
        margin: 0 !important;
        padding: 20px !important;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--pending {
        border-left: 4px solid #F59E0B;
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--approved {
        border-left: 4px solid #10B981;
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--rejected {
        border-left: 4px solid #EF4444;
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--pending .activity-detail-infra-item .meta-label,
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--pending .ttm-nc-form-label-row .meta-label {
        color: #B45309;
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--pending .activity-detail-infra-item .card-field-icon,
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--pending .ttm-nc-form-label-row .card-field-icon {
        color: #D97706;
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--approved .activity-detail-infra-item .meta-label,
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--approved .ttm-nc-form-label-row .meta-label {
        color: #059669;
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--approved .activity-detail-infra-item .card-field-icon,
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--approved .ttm-nc-form-label-row .card-field-icon {
        color: #059669;
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--rejected .activity-detail-infra-item .meta-label,
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--rejected .ttm-nc-form-label-row .meta-label {
        color: #B91C1C;
    }
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--rejected .activity-detail-infra-item .card-field-icon,
    .audit-approval-detail-portlet .detailblock.audit-approval-detailblock--rejected .ttm-nc-form-label-row .card-field-icon {
        color: #DC2626;
    }
    .audit-approval-detail-portlet .activity-detail-infra-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 28px;
        width: 100%;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .audit-approval-detail-portlet .activity-detail-infra-item--full {
        grid-column: 1 / -1;
    }
    .audit-approval-detail-portlet .activity-detail-infra-item .card-label-row,
    .audit-approval-detail-portlet .ttm-nc-form-label-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }
    .audit-approval-detail-portlet .activity-detail-infra-item .card-field-icon,
    .audit-approval-detail-portlet .ttm-nc-form-label-row .card-field-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        color: #059669;
    }
    .audit-approval-detail-portlet .activity-detail-infra-item .card-field-icon svg,
    .audit-approval-detail-portlet .ttm-nc-form-label-row .card-field-icon svg {
        width: 12px;
        height: 12px;
        display: block;
    }
    .audit-approval-detail-portlet .activity-detail-infra-item .meta-label,
    .audit-approval-detail-portlet .ttm-nc-form-label-row .meta-label {
        font-size: 12px;
        font-weight: 600;
        color: #059669;
        line-height: 1.35;
        margin: 0;
    }
    .audit-approval-detail-portlet .activity-detail-infra-item .meta-value {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        line-height: 1.45;
        word-break: break-word;
    }
    .audit-approval-detail-portlet .ttm-audit-approval-panel {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #E9EAEC;
    }
    .audit-approval-detail-portlet .detailblock .form-control {
        border-radius: 8px;
        border: 1px solid #E9EAEC;
        font-size: 13px;
    }
    .audit-approval-detail-portlet .detailblock .form-control:focus {
        border-color: #5570F1;
        box-shadow: 0 0 0 3px rgba(85, 112, 241, 0.12);
    }
    .audit-approval-detail-portlet .ttm-audit-approval-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }
    .audit-approval-detail-portlet .ttm-audit-approval-btn {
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
    .audit-approval-detail-portlet .ttm-audit-approval-btn__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 16px;
        height: 16px;
    }
    .audit-approval-detail-portlet .ttm-audit-approval-btn__icon svg {
        width: 16px;
        height: 16px;
        display: block;
    }
    .audit-approval-detail-portlet .ttm-audit-approval-btn--approve {
        background: #ECFDF5 !important;
        border-color: #A7F3D0 !important;
        color: #047857 !important;
    }
    .audit-approval-detail-portlet .ttm-audit-approval-btn--approve:hover,
    .audit-approval-detail-portlet .ttm-audit-approval-btn--approve:focus {
        background: #D1FAE5 !important;
        border-color: #6EE7B7 !important;
        color: #065F46 !important;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.16);
    }
    .audit-approval-detail-portlet .ttm-audit-approval-btn--reject {
        background: #FEF2F2 !important;
        border-color: #FECACA !important;
        color: #B91C1C !important;
    }
    .audit-approval-detail-portlet .ttm-audit-approval-btn--reject:hover,
    .audit-approval-detail-portlet .ttm-audit-approval-btn--reject:focus {
        background: #FEE2E2 !important;
        border-color: #FCA5A5 !important;
        color: #991B1B !important;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.14);
    }
    @media (max-width: 767px) {
        .m-body .m-content.activity-detail-page-content.audit-approval-detail-page {
            padding: 16px 12px;
        }
        .m-portlet.audit-approval-detail-portlet > .m-portlet__head.activity-detail-head,
        .m-portlet.audit-approval-detail-portlet > .m-portlet__body.activity-detail-body {
            padding: 16px !important;
        }
        .audit-approval-detail-header {
            flex-direction: column;
            align-items: stretch;
        }
        .audit-approval-detail-header__actions {
            margin-left: 0;
            width: 100%;
            justify-content: flex-start;
        }
        .audit-approval-detail-portlet .activity-detail-infra-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .audit-approval-detail-portlet .ttm-audit-approval-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="m-content activity-detail-page-content audit-approval-detail-page">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet audit-approval-detail-portlet">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="audit-approval-detail-header">
                    <div class="audit-approval-detail-header__text">
                        <h1 class="audit-approval-detail-header__title">Audit Approve/Reject</h1>
                        <span class="audit-approval-detail-header__id">#<?= (int) $fvf_main_audit_id ?></span>
                    </div>
                    <div class="audit-approval-detail-header__actions">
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
            <div class="audit-approval-accordion-wrap">
                <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">
                    <?php $this->load->view('form_via_form/webaudit/activity/audit_activity_main_form_details', [
                        'main_form' => $main_form->main_form,
                        'secondary_forms' => $main_form->secondary_forms,
                        'dynamic_labels' => $dynamic_labels,
                        'activity_detail_ui' => true,
                        'showExpandIcon' => true,
                    ]); ?>
                </div>
            </div>

            <form id="audit-approval-store-form" action="<?= site_url(); ?>admin/web/formviaform/approval/audit-store" method="Post">
                <input type="hidden" name="fvf_main_audit_id" value="<?= $fvf_main_audit_id; ?>">

                <?php if (!empty($approvals_dynamic_buttons)) : ?>
                    <div class="audit-approval-dynamic-actions">
                        <div class="dynamic-buttons">
                            <?php foreach ($approvals_dynamic_buttons as $approval_button) : ?>
                                <?php if ($approval_button->button_url_type == 2) : ?>
                                    <a href="javascript:void(0)" data-id="<?= $approval_button->modules_url_id ?>" class="btn btn-dark btn-dynamic botApibutton"><?= $approval_button->title ?></a>
                                <?php elseif ($approval_button->disp_new_tab == 2) : ?>
                                    <a href="javascript:void(0)" data-url="<?= $approval_button->url ?>" class="btn btn-dark btn-dynamic api-button"><?= $approval_button->title ?></a>
                                <?php else : ?>
                                    <a href="<?= $approval_button->url ?>" class="btn btn-dark btn-dynamic" <?= $approval_button->disp_new_tab == 1 ? 'target="_blank"' : '' ?>><?= $approval_button->title ?></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="detailblock audit-approval-detailblock audit-approval-detailblock--<?= htmlspecialchars($approvalStatusTone, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="activity-detail-infra-grid">
                        <?php
                        ttm_nc_detail_render_field('Form', $approval_data->fvf_main_form_name, ['icon' => 'document']);
                        ttm_nc_detail_render_field('Audited by', $approval_data->audited_by, ['icon' => 'user']);
                        ttm_nc_detail_render_field('Audit Date', $approval_data->audit_date, ['icon' => 'calendar']);
                        if ($approval_data->approve_status) {
                            ttm_nc_detail_render_field('Approve Status', $approval_data->approve_status_name, ['icon' => 'status']);
                            ttm_nc_detail_render_field('Approved By', $approval_data->approved_by, ['icon' => 'user']);
                            ttm_nc_detail_render_field('Approval Remark', $approval_data->approver_remark, ['icon' => 'remark', 'full_width' => true]);
                            ttm_nc_detail_render_field('Approval Date', $approval_data->approve_date, ['icon' => 'calendar']);
                        }
                        ?>
                    </div>

                    <?php if (!$approval_data->approve_status) : ?>
                        <div class="ttm-audit-approval-panel">
                            <?php ttm_nc_detail_render_form_label('Remark', 'remark'); ?>
                            <textarea name="approver_remark" class="form-control"></textarea>
                            <div class="ttm-audit-approval-actions">
                                <button type="button" data-approve-status="1" class="btn ttm-audit-approval-btn ttm-audit-approval-btn--approve">
                                    <span class="ttm-audit-approval-btn__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    </span>
                                    Approve
                                </button>
                                <button type="button" data-approve-status="2" class="btn ttm-audit-approval-btn ttm-audit-approval-btn--reject">
                                    <span class="ttm-audit-approval-btn__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                    </span>
                                    Reject
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('form_via_form/webaudit/activity/activity_detail_portlet_scripts'); ?>

<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
    var dynamicVariables = {
        module_id: <?= json_encode(isset($module_id) ? $module_id : ''); ?>,
        form_id: <?= json_encode(isset($approval_data->fvf_main_form_id) ? $approval_data->fvf_main_form_id : ''); ?>,
        audit_id: <?= json_encode(isset($fvf_main_audit_id) ? $fvf_main_audit_id : ''); ?>,
        nc_id: <?= json_encode(isset($nc_id) ? $nc_id : ''); ?>,
        section_id: <?= json_encode(isset($section_id) ? $section_id : ''); ?>
    };

    replaceDynamicVariable(dynamicVariables);
</script>
<script>
    $(document).ready(function() {
        $('.api-button').click(function() {
            var url = $(this).data('url');
            callAPI(url);
        });
    });
</script>
<?php if (!$approval_data->approve_status) : ?>
<script>
    function showAuditApprovalConfirmSwal(config) {
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon ' + (config.isApprove ? 'is-enable' : 'is-disable') + '">'
            + (config.isApprove ? '&#10003;' : '&#9888;')
            + '  </div>'
            + '  <span class="sf-status-popup__badge ' + (config.isApprove ? 'is-enable' : 'is-disable') + '">' + config.badgeLabel + '</span>'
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

    $(document).on('click', '#audit-approval-store-form .ttm-audit-approval-btn[data-approve-status]', function() {
        var $btn = $(this);
        if ($btn.prop('disabled')) {
            return;
        }

        var approveStatus = String($btn.data('approve-status'));
        var isApprove = approveStatus === '1';
        var $form = $('#audit-approval-store-form');

        showAuditApprovalConfirmSwal({
            isApprove: isApprove,
            badgeLabel: isApprove ? 'Approve Audit' : 'Reject Audit',
            message: isApprove
                ? 'You are about to <strong>approve</strong> this audit. Do you want to continue?'
                : 'You are about to <strong>reject</strong> this audit. Do you want to continue?',
            confirmButtonText: isApprove ? 'Yes, Approve' : 'Yes, Reject',
            confirmButtonColor: isApprove ? '#10b981' : '#ef4444'
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            $form.find('input[name="approve_status"]').remove();
            $('<input>', {
                type: 'hidden',
                name: 'approve_status',
                value: approveStatus
            }).appendTo($form);

            $btn.prop('disabled', true);
            $form.find('.ttm-audit-approval-btn[data-approve-status]').prop('disabled', true);
            $form[0].submit();
        });
    });
</script>
<?php endif; ?>
<?php if (!empty($main_form->main_form) && !empty($main_form->main_form->lastAuditData)) { ?>
<script>
    $(function() {
        var $head = $('#m_accordion_5_item_<?= (int) $main_form->main_form->fvf_main_form_id; ?>_<?= (int) $main_form->main_form->lastAuditData->fvf_main_audit_id; ?>_head');
        if ($head.length && $head.hasClass('collapsed')) {
            $head.trigger('click');
        }
    });
</script>
<?php } ?>
