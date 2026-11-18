<?php $this->load->view("layout/header"); ?>
<?php
//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url() . 'admin/web/formviaform/tasktome/sub-form-list';
}
$viewDetailsUrl = site_url() . "admin/web/formviaform/main/auditedform/detail/new/" . $audit_id . "?redirect=tasktome_sub";
?>
<style>
    .m-body .m-content.ttm-sub-form-detail-page {
        padding: 24px 24px 20px;
        background: #F8FAFC;
    }
    .m-portlet.ttm-sub-form-detail-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        border: 1px solid #E9EAEC;
    }
    .m-portlet.ttm-sub-form-detail-portlet > .m-portlet__head.ttm-sub-form-detail-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 24px 28px 20px !important;
        border-bottom: 1px solid #E9EAEC;
        background: #ffffff;
    }
    .m-portlet.ttm-sub-form-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }
    .ttm-sub-form-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .ttm-sub-form-detail-header__text {
        min-width: 0;
        flex: 1;
        order: 1;
    }
    .ttm-sub-form-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .ttm-sub-form-detail-header__id {
        display: inline-block;
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: 0.01em;
    }
    .ttm-sub-form-detail-header__actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        margin-left: auto;
        order: 2;
        flex-wrap: wrap;
    }
    .ttm-sub-form-detail-header__actions .activity-detail-view-btn,
    .ttm-sub-form-detail-header__actions .ttm-sub-form-detail-back-btn {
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
    .ttm-sub-form-detail-header__actions .activity-detail-view-btn {
        gap: 8px;
        padding: 8px 12px !important;
        border: 1.5px solid #90BCE8;
        background: #EBF3FB;
        color: #1E6BAD;
        box-shadow: none;
    }
    .ttm-sub-form-detail-header__actions .activity-detail-view-btn:hover {
        background: #D6E9F8;
        border-color: #1E6BAD;
        color: #145591;
        text-decoration: none;
        box-shadow: 0 2px 6px rgba(30, 107, 173, 0.18);
    }
    .ttm-sub-form-detail-header__actions .ttm-sub-form-detail-back-btn {
        gap: 2px;
        padding: 8px 14px !important;
        border: 1.5px solid #5570F1 !important;
        background: transparent !important;
        color: #5570F1 !important;
        box-shadow: none !important;
        margin: 0 !important;
    }
    .ttm-sub-form-detail-header__actions .ttm-sub-form-detail-back-btn:hover {
        background: rgba(85, 112, 241, 0.06) !important;
        border-color: #5570F1 !important;
        color: #4461E8 !important;
        text-decoration: none;
    }
    .ttm-sub-form-detail-back-btn__chev {
        font-size: 13px;
        line-height: 1;
        font-weight: 400;
    }
    .m-portlet.ttm-sub-form-detail-portlet > .m-portlet__body.ttm-sub-form-detail-body {
        padding: 20px 28px 28px !important;
        background: #F8FAFC;
    }
    .ttm-sub-form-detail-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .ttm-sub-form-detail-row {
        display: flex;
        align-items: stretch;
        gap: 8px;
        width: 100%;
    }
    .ttm-sub-form-detail-portlet .subFormBtn {
        display: block;
        flex: 1 1 auto;
        width: 100%;
        text-align: left;
        margin: 0 !important;
        padding: 14px 16px !important;
        border-radius: 12px !important;
        border: 1px solid #FDE68A !important;
        background: #FFFBEB !important;
        color: #92400E !important;
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        text-decoration: none;
    }
    .ttm-sub-form-detail-portlet .subFormBtn p {
        margin: 0 0 4px;
        font-size: 13px;
        color: inherit;
    }
    .ttm-sub-form-detail-portlet .subFormBtn p:last-child {
        margin-bottom: 0;
    }
    .ttm-sub-form-detail-portlet .subFormBtn[style*="green"] {
        border-color: #A7F3D0 !important;
        background: #ECFDF5 !important;
        color: #065F46 !important;
    }
    .ttm-sub-form-detail-portlet .subFormBtn[style*="grey"] {
        border-color: #E2E8F0 !important;
        background: #F8FAFC !important;
        color: #64748B !important;
        pointer-events: none;
    }
    .ttm-sub-form-detail-portlet .subFormBtn[style*="yellow"] {
        border-color: #FDE68A !important;
        background: #FFFBEB !important;
        color: #92400E !important;
    }
    .ttm-sub-form-detail-portlet .task-icon {
        margin: 0;
        border-radius: 8px;
        width: 34px;
        height: 34px;
        padding: 7px;
        flex-shrink: 0;
        align-self: center;
        box-sizing: border-box;
    }
    .ttm-sub-form-detail-portlet .ttm-sub-form-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        min-width: 40px;
        height: 40px;
        align-self: center;
        flex-shrink: 0;
        color: #111827;
        text-decoration: none;
        border-radius: 10px;
        border: 1px solid #E9EAEC;
        background: #ffffff;
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }
    .ttm-sub-form-detail-portlet .ttm-sub-form-add-btn:hover {
        background: #F8FAFC;
        border-color: #CBD5E1;
        color: #111827;
        text-decoration: none;
    }
    .ttm-sub-form-detail-portlet .ttm-sub-form-add-btn i {
        font-size: 22px;
        line-height: 1;
    }
    @media (max-width: 767px) {
        .m-body .m-content.ttm-sub-form-detail-page {
            padding: 16px 12px;
        }
        .m-portlet.ttm-sub-form-detail-portlet > .m-portlet__head.ttm-sub-form-detail-head,
        .m-portlet.ttm-sub-form-detail-portlet > .m-portlet__body.ttm-sub-form-detail-body {
            padding: 16px !important;
        }
        .ttm-sub-form-detail-header {
            flex-direction: column;
            align-items: stretch;
        }
        .ttm-sub-form-detail-header__actions {
            margin-left: 0;
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>
<script>document.body.classList.add('activity-page-ui', 'ttm-page-ui', 'ttm-sub-form-detail-page');</script>

<div class="m-content activity-detail-page-content ttm-sub-form-detail-page">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet ttm-sub-form-detail-portlet">
        <div class="m-portlet__head activity-detail-head ttm-sub-form-detail-head">
            <div class="m-portlet__head-caption">
                <div class="ttm-sub-form-detail-header">
                    <div class="ttm-sub-form-detail-header__text">
                        <h1 class="ttm-sub-form-detail-header__title">Sub Form Detail</h1>
                        <span class="ttm-sub-form-detail-header__id">#<?= $audit_id ?></span>
                    </div>
                    <div class="ttm-sub-form-detail-header__actions">
                        <?php if (!empty($other_data->is_detailbtn_form)) : ?>
                            <a href="<?= $viewDetailsUrl; ?>" class="activity-detail-view-btn">View Details</a>
                        <?php endif; ?>
                        <a href="<?= $backUrl ?>" class="ttm-sub-form-detail-back-btn">
                            <span class="ttm-sub-form-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body activity-detail-body ttm-sub-form-detail-body">
            <div class="ttm-sub-form-detail-list">
                <?php foreach ($subformlist as $key => $value) { ?>
                    <?php
                    $colmdclass = 'col-md-12';
                    if ($value->is_allow_multiple_audit) {
                        $colmdclass = 'col-md-11';
                    }
                    $url_pending = site_url() . "admin/web/formviaform/sub/formfields/" . $value->fvf_sub_form_id . "?fvf_main_audit_id=" . $value->fvf_main_audit_id . "&fvf_main_form_id=" . $value->fvf_main_form_id . "&redirect=tasktome_sub";
                    ?>
                    <div class="ttm-sub-form-detail-row">
                        <?php if (!$value->is_auditable_form && $value->audit_status == 'Pending') : ?>
                            <a class="btn btn-primary <?= $colmdclass ?> subFormBtn" style="background: grey !important;pointer-events:none;color:white;"><?= $value->fvf_sub_form_name; ?></a>
                        <?php endif; ?>

                        <?php if ($value->audit_status == 'Completed') :
                            $url_completed = site_url() . "admin/web/formviaform/subform/audits/" . $value->fvf_main_audit_id . "/" . $value->fvf_sub_form_id;
                        ?>
                            <a href="<?= $url_completed; ?>" target="_blank" rel="noopener noreferrer" class="<?php if ($value->is_subform_nc_marked == 1) {
                                echo "btn btn-primary " . $colmdclass . " subFormBtn detailc";
                            } else {
                                echo "btn btn-primary " . $colmdclass . " subFormBtn";
                            } ?>" style="background: green !important;color:white;text-align:left;">
                                <p><strong><?= $value->fvf_sub_form_name; ?></strong></p>
                                <p><strong>Last Submitted By : </strong> <?= $value->lastAuditData->audited_by; ?></p>
                                <p><strong>Last Submitted Date : </strong> <?= date("d M, Y h:i A", strtotime($value->lastAuditData->created_at)); ?></p>
                            </a>
                        <?php endif; ?>

                        <?php if ($value->is_auditable_form && $value->audit_status == "Pending") : ?>
                            <a href="<?= $url_pending; ?>" class="btn btn-primary <?= $colmdclass ?> subFormBtn" style="background: yellow !important;color:black;"><?= $value->fvf_sub_form_name; ?></a>
                        <?php endif; ?>

                        <?php if ($value->activity_tabstatus_code) : ?>
                            <img class="task-icon" style="background-color: <?= $value->activity_tabstatus_code ?>" src="<?= site_url(); ?>assets/image_used/task-square.svg" alt="">
                        <?php endif; ?>

                        <?php if ($value->is_allow_multiple_audit) : ?>
                            <a href="<?= $url_pending; ?>" class="ttm-sub-form-add-btn" title="Add submission" aria-label="Add submission">
                                <i class="fa fa-plus-circle"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
