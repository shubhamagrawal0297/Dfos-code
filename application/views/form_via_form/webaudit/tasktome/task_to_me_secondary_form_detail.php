<?php $this->load->view("layout/header"); ?>
<?php
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url().'admin/web/formviaform/tasktome/secondary-form-list';
}
$this->load->view('form_via_form/webaudit/activity/activity_detail_portlet_styles');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
?>
<style>
    .m-body .m-content.ttm-secondary-detail-page {
        padding: 24px 24px 20px;
        background: #F8FAFC;
    }
    .m-portlet.ttm-secondary-detail-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        border: 1px solid #E9EAEC;
    }
    .m-portlet.ttm-secondary-detail-portlet > .m-portlet__head.ttm-secondary-detail-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 24px 28px 20px !important;
        border-bottom: 1px solid #E9EAEC;
        background: #ffffff;
    }
    .m-portlet.ttm-secondary-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }
    .ttm-secondary-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .ttm-secondary-detail-header__text {
        min-width: 0;
        flex: 1;
        order: 1;
    }
    .ttm-secondary-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .ttm-secondary-detail-header__id {
        display: inline-block;
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: 0.01em;
    }
    .ttm-secondary-detail-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        min-height: 32px;
        border-radius: 6px;
        border: 1px solid #5570F1;
        background: transparent;
        color: #5570F1;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        flex-shrink: 0;
        margin-left: auto;
        order: 2;
    }
    .ttm-secondary-detail-back-btn:hover {
        background: rgba(85, 112, 241, 0.06);
        border-color: #5570F1;
        color: #4461E8;
        text-decoration: none;
    }
    .ttm-secondary-detail-back-btn__chev {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
    }
    .m-portlet.ttm-secondary-detail-portlet > .m-portlet__body.ttm-secondary-detail-body {
        padding: 20px 28px 28px !important;
        background: #F8FAFC;
    }
    .ttm-secondary-detail-portlet .ttm-secondary-detail-dynamic-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        width: 100%;
        margin-bottom: 16px;
    }
    .ttm-secondary-detail-portlet .dynamic-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        margin: 0;
        width: 100%;
    }
    .ttm-secondary-detail-portlet .dynamic-buttons .btn {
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
    .ttm-secondary-detail-portlet .subFormBtn {
        display: block;
        width: 100%;
        text-align: left;
        margin-bottom: 12px !important;
        padding: 14px 16px !important;
        border-radius: 12px !important;
        border: 1px solid #FDE68A !important;
        background: #FFFBEB !important;
        color: #92400E !important;
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        text-decoration: none;
    }
    .ttm-secondary-detail-portlet .subFormBtn[style*="green"] {
        border-color: #A7F3D0 !important;
        background: #ECFDF5 !important;
        color: #065F46 !important;
    }
    .ttm-secondary-detail-portlet .subFormBtn[style*="grey"] {
        border-color: #E2E8F0 !important;
        background: #F8FAFC !important;
        color: #64748B !important;
    }
    .ttm-secondary-detail-portlet .subFormBtn[style*="#64C9FA"],
    .ttm-secondary-detail-portlet .subFormBtn[style*="yellow"] {
        border-color: #FDE68A !important;
        background: #FFFBEB !important;
        color: #92400E !important;
    }
    @media (max-width: 767px) {
        .m-body .m-content.ttm-secondary-detail-page {
            padding: 16px 12px;
        }
        .m-portlet.ttm-secondary-detail-portlet > .m-portlet__head.ttm-secondary-detail-head,
        .m-portlet.ttm-secondary-detail-portlet > .m-portlet__body.ttm-secondary-detail-body {
            padding: 16px !important;
        }
        .ttm-secondary-detail-header {
            flex-direction: column;
            align-items: stretch;
        }
        .ttm-secondary-detail-back-btn {
            margin-left: 0;
            align-self: flex-start;
        }
    }
</style>

<div class="m-content activity-detail-page-content ttm-secondary-detail-page">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet ttm-secondary-detail-portlet">
        <div class="m-portlet__head activity-detail-head ttm-secondary-detail-head">
            <div class="m-portlet__head-caption">
                <div class="ttm-secondary-detail-header">
                    <div class="ttm-secondary-detail-header__text">
                        <h1 class="ttm-secondary-detail-header__title">Secondary Form Detail</h1>
                        <span class="ttm-secondary-detail-header__id">#<?= $audit_id ?></span>
                    </div>
                    <a href="<?= $backUrl; ?>" class="ttm-secondary-detail-back-btn">
                        <span class="ttm-secondary-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                        Back
                    </a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body activity-detail-body ttm-secondary-detail-body">
            <?php if (!empty($secondary_dynamic_buttons)) : ?>
            <div class="ttm-secondary-detail-dynamic-actions">
            <div class="dynamic-buttons">
                    <?php foreach ($secondary_dynamic_buttons as $secondary_button) : ?>
                        <?php if ($secondary_button->button_url_type == 2) : ?>
                            <a href="javascript:void(0)" data-id="<?= $secondary_button->modules_url_id ?>" class="btn btn-dark btn-dynamic botApibutton"><?= $secondary_button->title ?></a>
                        <?php elseif ($secondary_button->disp_new_tab == 2) : ?>
                            <a href="javascript:void(0)" data-url="<?= $secondary_button->url ?>" class="btn btn-dark btn-dynamic api-button"><?= $secondary_button->title ?></a>
                        <?php else :
                            $secondary_button->linked_mainaudit_id = $linked_mainaudit_id;
                            $secondary_button->fvf_main_audit_id = $fvf_main_audit_id;
                            $secondary_button->url = $this->FormViaFormMainModel->getButtonURLquestionAnswerID($secondary_button);
                        ?>
                            <a href="<?= $secondary_button->url ?>" class="btn btn-dark btn-dynamic" <?= $secondary_button->disp_new_tab == 1 ? 'target="_blank" rel="noopener noreferrer"' : '' ?>><?= $secondary_button->title ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
            </div>
            </div>
            <?php endif; ?>

            <?php if ($filter_status != 1) { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">
                        <?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details", [
                            'main_form' => $main_form,
                            'secondary_forms' => $secondaryFormList,
                            'dynamic_labels' => $dynamic_labels,
                            'page_screen' => 'task_to_me_secondary',
                            'showExpandIcon' => true
                        ]); ?>
                    </div>
                </div>
            </div>
            <?php } else {
                foreach ($secondaryFormList as $value) {
                    if ($value->secondary_audit_status == '1') {
                        set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

                        $url_pending = site_url() . "admin/web/formviaform/main/formfields/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id . "&redirect=tasktome_secondary";
                        if ($value->is_section_wise_audit) {
                            if ($value->is_section_show) {
                                $url_pending = site_url() . "admin/web/formviaform/main/section/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id . "&redirect=tasktome_secondary";
                            }
                            if ($value->fvf_section_id && !$value->is_section_show) {
                                $url_pending .= "&fvf_section_id=" . $value->fvf_section_id;
                            }
                        }

                        if (isset($other_data) && isset($other_data->is_detailbtn_form) && $other_data->is_detailbtn_form == 1) {
                            $url_pending .= "&is_detailbtn_form={$other_data->is_detailbtn_form}";
                        }

                        if ($url_pending) {
                            $url_pending .= "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                        }

                        if ($value->fvf_main_audit_id) {
                            $url_pending .= "&fvf_main_audit_id=" . $value->fvf_main_audit_id;
                        }
                        $pending_backgroundcolor = "yellow";
                        if ($value->is_draft_save == 1) {
                            $pending_backgroundcolor = "#64C9FA";
                        }
                        ?>
                        <a class="btn btn-primary col-md-12 subFormBtn" style="background: <?= $pending_backgroundcolor ?> !important;margin-bottom:10px;color:black;text-decoration: none;" href="<?= $url_pending; ?>"><?= $value->fvf_main_form_name; ?></a>
                        <?php if ($value->is_allow_multiple_audit && false) { ?>
                            <a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="margin-top: -3px;margin-left: 3px;font-size: 35px;color: black;vertical-align: middle;"></i></a>
                        <?php }
                    }

                    if ($value->secondary_audit_status == '2') {
                        $url_completed = site_url() . "admin/web/formviaform/main/auditedform/list/detail/" . $value->lastAuditData->fvf_main_audit_id . "?is_screen=closure_form_audit";
                        if ($value->is_allow_multiple_audit) {
                            $url_completed = site_url() . "admin/web/formviaform/secondary/auditedforms/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id;
                        } ?>
                        <div class="btn btn-primary subFormBtn" style="background: green !important;margin-bottom:4px;text-align:left">
                            <a href="<?= $url_completed; ?>" target="_blank" rel="noopener noreferrer" style="color:white;text-decoration: none;">
                                <p><strong><?= $value->fvf_main_form_name; ?></strong></p>
                                <p><strong>Last Submitted By:</strong> <?= $value->lastAuditData->audited_by; ?></p>
                                <p><strong>Last Submitted Date:</strong> <?= date("d M, Y h:i A", strtotime($value->lastAuditData->created_at)); ?></p>
                            </a>
                            <?php if ($value->lastAuditData->auditQRcode) : ?>
                            <?php endif; ?>
                        </div>
                        <?php if ($value->is_allow_multiple_audit) {
                            set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
                            $url_pending = site_url() . "admin/web/formviaform/main/formfields/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id . "&redirect=tasktome_secondary";
                            if ($value->is_section_wise_audit) {
                                if ($value->is_section_show) {
                                    $url_pending = site_url() . "admin/web/formviaform/main/section/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id . "&redirect=tasktome_secondary";
                                }
                                if ($value->fvf_section_id && !$value->is_section_show) {
                                    $url_pending .= "&fvf_section_id=" . $value->fvf_section_id;
                                }
                            }
                            if ($url_pending) {
                                $url_pending .= "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                            }
                        ?>
                        <a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="margin-top: -9px;margin-left: 3px;font-size: 35px;color: black;vertical-align: middle;"></i>asdfaf</a>
                        <?php }
                    }

                    if ($value->secondary_audit_status == '3') { ?>
                        <div class="btn btn-primary col-md-12 subFormBtn" style="background: grey !important;margin-bottom:10px;">
                            <a style="color:black;"><?= $value->fvf_main_form_name; ?></a>
                        </div>
                    <?php }
                }
            } ?>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view('form_via_form/webaudit/activity/activity_detail_portlet_scripts'); ?>
<?php $this->load->view('layout/image_preview'); ?>
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
    var dynamicVariables = {
        module_id: <?= json_encode(isset($module_id) ? $module_id : ''); ?>,
        form_id: <?= json_encode(isset($form_id) ? $form_id : ''); ?>,
        audit_id: <?= json_encode(isset($audit_id) ? $audit_id : ''); ?>,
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
<?php if ($filter_status != 1 && !empty($main_form) && !empty($main_form->lastAuditData)) { ?>
<script>
    $(function() {
        var $head = $('#m_accordion_5_item_<?= (int) $main_form->fvf_main_form_id; ?>_<?= (int) $main_form->lastAuditData->fvf_main_audit_id; ?>_head');
        if ($head.length && $head.hasClass('collapsed')) {
            $head.trigger('click');
        }
    });
</script>
<?php } ?>
