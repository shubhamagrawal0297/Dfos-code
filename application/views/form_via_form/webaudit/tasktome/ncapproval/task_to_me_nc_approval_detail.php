<?php
//@kiran@25062024#ncapprovalweb
$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
$this->load->view('form_via_form/webaudit/tasktome/ttm_nc_detail_field_helpers');

//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl && !empty($approval_data)) {
    $backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-approval-list?activebtn=' . $approval_data->activebtn;
}

//@kiran@04062024 - detail screen as activity
$auditData = $this->Sitefunction->fetchData('form_via_form_main_audits', ['fvf_main_audit_id' => $audit_id], 'linked_mainaudit_id,fvf_main_audit_id')[0] ?? '';
$linked_mainaudit_id = $auditData->linked_mainaudit_id ? $auditData->linked_mainaudit_id : $audit_id;
$viewDetailsUrl = site_url() . 'admin/web/formviaform/main/auditedform/list/detail/' . $linked_mainaudit_id . '?is_screen=audit_approval';
?>
<style>
    .m-body .m-content.activity-detail-page-content {
        padding: 24px 24px 20px;
        background: #F8FAFC;
    }
    .m-portlet.activity-detail-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        border: 1px solid #E9EAEC;
    }
    .m-portlet.activity-detail-portlet > .m-portlet__head.activity-detail-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 24px !important;
        border-bottom: 1px solid #E9EAEC;
        background: #ffffff;
    }
    .m-portlet.activity-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }
    .activity-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .activity-detail-header__text {
        min-width: 0;
        flex: 1;
        order: 1;
    }
    .activity-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .activity-detail-header__id {
        display: inline-block;
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: 0.01em;
    }
    .activity-detail-header__actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        margin-left: auto;
        order: 2;
        flex-wrap: wrap;
    }
    .activity-detail-view-btn {
        display: inline-flex;
        align-items: center;
        padding: 5px 14px;
        min-height: 32px;
        border-radius: 6px;
        border: 1px solid #1E293B;
        background: #1E293B;
        color: #ffffff;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.18s ease, border-color 0.18s ease;
    }
    .activity-detail-view-btn:hover {
        background: #334155;
        border-color: #334155;
        color: #ffffff;
        text-decoration: none;
    }
    .m-portlet.activity-detail-portlet > .m-portlet__body.activity-detail-body {
        padding: 20px !important;
        background: #F8FAFC;
    }
    .activity-detail-portlet .activity-detail-body .row {
        margin-left: 0;
        margin-right: 0;
    }
    .activity-detail-portlet .activity-detail-body .col-md-12 {
        padding-left: 0;
        padding-right: 0;
    }
    .activity-detail-portlet .detailblock {
        margin: 0 !important;
        padding: 20px !important;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .activity-detail-portlet .activity-detail-infra-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 28px;
        width: 100%;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .activity-detail-portlet .activity-detail-infra-item--full {
        grid-column: 1 / -1;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-label-row,
    .activity-detail-portlet .activity-detail-nc-stack-field .card-label-row,
    .activity-detail-portlet .ttm-nc-form-label-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-field-icon,
    .activity-detail-portlet .activity-detail-nc-stack-field .card-field-icon,
    .activity-detail-portlet .ttm-nc-form-label-row .card-field-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        color: #059669;
    }
    .activity-detail-portlet .card-field-icon--question {
        width: 14px;
        height: 14px;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-field-icon svg,
    .activity-detail-portlet .activity-detail-nc-stack-field .card-field-icon svg,
    .activity-detail-portlet .ttm-nc-form-label-row .card-field-icon svg {
        width: 12px;
        height: 12px;
        display: block;
    }
    .activity-detail-portlet .card-field-icon--question svg {
        width: 14px;
        height: 14px;
    }
    .activity-detail-portlet .activity-detail-infra-item .meta-label,
    .activity-detail-portlet .activity-detail-nc-stack-field .meta-label,
    .activity-detail-portlet .ttm-nc-form-label-row .meta-label {
        font-size: 12px;
        font-weight: 600;
        color: #059669;
        line-height: 1.35;
        margin: 0;
    }
    .activity-detail-portlet .activity-detail-infra-item .meta-value,
    .activity-detail-portlet .activity-detail-nc-stack-field .meta-value {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        line-height: 1.45;
        word-break: break-word;
    }
    .activity-detail-portlet .meta-value--images img {
        border-radius: 6px;
        margin-top: 6px;
        margin-right: 6px;
        border: 1px solid #E9EAEC;
        cursor: pointer;
    }
    .activity-detail-portlet .ttm-nc-approval-panel {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #E9EAEC;
    }
    .activity-detail-portlet .detailblock .form-control {
        border-radius: 8px;
        border: 1px solid #E9EAEC;
        font-size: 13px;
    }
    .activity-detail-portlet .detailblock .form-control:focus {
        border-color: #5570F1;
        box-shadow: 0 0 0 3px rgba(85, 112, 241, 0.12);
    }
    .activity-detail-portlet .ttm-nc-approval-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }
    .activity-detail-portlet .ttm-nc-approval-actions .btn {
        width: 100%;
        border-radius: 8px;
        font-weight: 600;
        min-height: 40px;
    }
    @media (max-width: 767px) {
        .m-body .m-content.activity-detail-page-content {
            padding: 16px 12px;
        }
        .m-portlet.activity-detail-portlet > .m-portlet__head.activity-detail-head,
        .m-portlet.activity-detail-portlet > .m-portlet__body.activity-detail-body {
            padding: 16px !important;
        }
        .activity-detail-header {
            flex-direction: column;
            align-items: stretch;
        }
        .activity-detail-header__actions {
            margin-left: 0;
            width: 100%;
            justify-content: flex-start;
        }
        .activity-detail-portlet .activity-detail-infra-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .activity-detail-portlet .ttm-nc-approval-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
<script>document.body.classList.add('activity-page-ui');</script>
<div class="m-content activity-detail-page-content">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="activity-detail-header">
                    <div class="activity-detail-header__text">
                        <h1 class="activity-detail-header__title">NC Approve/Reject</h1>
                        <span class="activity-detail-header__id">#<?= $audit_id ?></span>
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
            <form action="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-approval-store" method="Post">
                <input type="hidden" name="fvf_main_audit_id" value="<?= $audit_id; ?>">
                <div class="detailblock">
                    <div class="activity-detail-infra-grid">
                                    <div class="activity-detail-infra-item">
                                        <div class="card-label-row">
                                            <?= ttm_nc_detail_icon_svg('section') ?>
                                            <span class="meta-label">Section Name</span>
                                        </div>
                                        <span class="meta-value"><?= htmlspecialchars($nc_detail ? (string) $nc_detail->fvf_section_name : '', ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                    <div class="activity-detail-infra-item">
                                        <div class="card-label-row">
                                            <?= ttm_nc_detail_icon_svg('question') ?>
                                            <span class="meta-label"><?= htmlspecialchars($dynamicLabel->app_question, ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                        <span class="meta-value"><?= htmlspecialchars($nc_detail ? (string) $nc_detail->fvf_main_field_name : '', ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                    <div class="activity-detail-infra-item activity-detail-infra-item--full">
                                        <div class="card-label-row">
                                            <?= ttm_nc_detail_icon_svg('answer') ?>
                                            <span class="meta-label"><?= htmlspecialchars($dynamicLabel->app_answer, ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                        <span class="meta-value"><?= htmlspecialchars($nc_detail ? (string) $nc_detail->answer : '', ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>

                                    <?php if (!empty($nc_detail->answer_remark)) : ?>
                                        <?php ttm_nc_detail_render_field('Remark', $nc_detail ? $nc_detail->answer_remark : '', ['icon' => 'remark']); ?>
                                    <?php endif; ?>

                                    <?php if (!empty($nc_detail->task_remark)) : ?>
                                        <?php ttm_nc_detail_render_field('Task Remark', $nc_detail ? $nc_detail->task_remark : '', ['icon' => 'remark']); ?>
                                    <?php endif; ?>

                                    <?php if (!empty($nc_detail->task_status_name)) : ?>
                                        <?php ttm_nc_detail_render_field('Task Status', $nc_detail ? $nc_detail->task_status_name : '', ['icon' => 'status']); ?>
                                    <?php endif; ?>

                                    <?php if (!empty($nc_detail->task_responsibility_name)) : ?>
                                        <?php ttm_nc_detail_render_field('Task Responsibility', $nc_detail ? $nc_detail->task_responsibility_name : '', ['icon' => 'user']); ?>
                                    <?php endif; ?>

                                    <?php if (!empty($nc_detail->task_assigned_by)) : ?>
                                        <?php ttm_nc_detail_render_field('Task Assigned By', $nc_detail ? $nc_detail->task_assigned_by : '', ['icon' => 'user']); ?>
                                    <?php endif; ?>

                                    <?php if (!empty($nc_detail->task_target_date)) : ?>
                                        <?php ttm_nc_detail_render_field('Task Target Date', $nc_detail ? $nc_detail->task_target_date : '', ['icon' => 'calendar']); ?>
                                    <?php endif; ?>

                                    <?php
                                    //@kiran@13062024 answer image show issue
                                    if ($nc_detail->answer_image_url) :
                                        ob_start();
                                        $multi_ans = explode(',', $nc_detail->answer_image_url);
                                        foreach ($multi_ans as $img_url) :
                                    ?>
                                            <img style="cursor: pointer;" title="Click here to preview" onclick="showDetails('<?= $img_url; ?>')" src="<?= $img_url; ?>" width="100">
                                    <?php
                                        endforeach;
                                        ttm_nc_detail_render_field('Answer Image', ob_get_clean(), ['icon' => 'image', 'allow_html' => true, 'images' => true, 'full_width' => true]);
                                    endif;
                                    ?>

                                    <?php if ($nc_detail->task_status == 2) : ?>
                                        <?php ttm_nc_detail_render_field('Task Completion Date', $nc_detail->task_completion_date, ['icon' => 'calendar']); ?>
                                        <?php if ($nc_detail->task_completion_image) :
                                            ob_start();
                                        ?>
                                            <img title="Click here to preview" onclick="showDetails('<?= $nc_detail->task_completion_image; ?>')" style="border: 1px solid black; cursor: pointer;" src="<?= $nc_detail->task_completion_image; ?>" width="100" height="100">
                                        <?php
                                            ttm_nc_detail_render_field('Task Completion Image', ob_get_clean(), ['icon' => 'image', 'allow_html' => true, 'images' => true, 'full_width' => true]);
                                        endif; ?>
                                    <?php endif; ?>

                                    <?php if (!empty(get_object_vars($nc_detail->nc_approve_data))) : ?>
                                        <?php
                                        if ($nc_detail->nc_approve_data->nc_approve_status_name) {
                                            ttm_nc_detail_render_field('NC approve status', $nc_detail->nc_approve_data->nc_approve_status_name, ['icon' => 'status']);
                                        }
                                        if ($nc_detail->nc_approve_data->nc_approver_remark) {
                                            ttm_nc_detail_render_field('NC approval remark', $nc_detail->nc_approve_data->nc_approver_remark, ['icon' => 'remark', 'full_width' => true]);
                                        }
                                        if ($nc_detail->nc_approve_data->nc_approved_by) {
                                            ttm_nc_detail_render_field('NC approved by', $nc_detail->nc_approve_data->nc_approved_by, ['icon' => 'user']);
                                        }
                                        ?>
                                    <?php endif; ?>
                                </div>

                                <?php if ($nc_detail->is_nc_apr_btn) : ?>
                                    <div class="ttm-nc-approval-panel">
                                        <form method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/nc-approve">
                                            <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                            <input type="hidden" name="fvf_main_ans_id" value="<?= $nc_detail->fvf_main_ans_id; ?>">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <?php ttm_nc_detail_render_form_label('NC Approval Remark', 'remark'); ?>
                                                    <textarea class="form-control" name="nc_approver_remark"></textarea>
                                                </div>
                                                <div class="col-md-12 ttm-nc-approval-actions">
                                                    <button type="Submit" name="nc_approve_status" class="btn btn-success" value="1">NC Approve</button>
                                                    <button type="Submit" name="nc_approve_status" class="btn btn-danger" value="2">NC Reject</button>
                                                    <button type="Submit" name="nc_approve_status" class="btn btn-warning" value="3">NC Return</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/image_preview'); ?>
