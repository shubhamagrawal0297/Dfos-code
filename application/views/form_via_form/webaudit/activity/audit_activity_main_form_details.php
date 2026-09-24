<style>
    p {
        margin-bottom: 0.25rem;
    }

    .detailblock {
        margin-bottom: 15px;
        padding: 5px;
    }

    hr {
        padding-top: 0px;
        padding-bottom: 0px;
    }

    .detail-success {
        border-left: none;
    }

    h4 {
        color: #000;
    }

    .m-accordion .m-accordion__item .m-accordion__item-head {
        padding: 0.5rem 0.5rem;
        border-bottom: 1px solid #ebedf2;
    }

    .m-accordion .m-accordion__item .m-accordion__item-head .m-accordion__item-mode>i {
        font-size: 2rem;
        margin-right: 8px;
    }

    .m-accordion.m-accordion--bordered .m-accordion__item .m-accordion__item-body,
    .m-accordion.m-accordion--default .m-accordion__item .m-accordion__item-body {
        border-top: 0px solid #ebedf2;
    }

    .subFormBtn {
        text-align: left;
        margin-bottom: 10px;
    }

    .m-accordion .m-accordion__item .m-accordion__item-head.collapsed .m-accordion__item-mode>i:before {
        content: "\f110";
    }

    .m-accordion .m-accordion__item .m-accordion__item-head .m-accordion__item-mode>i:before {
        content: "\f113";
    }

    .task-icon {
        margin-right: 53px;
        border-radius: 15px;
        width: 26px;
        padding: 4px;
        vertical-align: super;
        margin-bottom: 6px;
        margin-top: 17px;
    }
    .expandAll .la-plus:before {
        content: "\f110";
    }
    .collapsedAll .la-plus:before {
        content: "\f113";
    }
    .activity-main-form-head {
        background: #fff !important;
        padding: 16px 18px !important;
        border-bottom: 1px solid #E9EAEC;
        align-items: flex-start;
        gap: 12px;
    }
    .activity-main-form-title {
        display: block;
        min-width: 0;
    }
    .activity-main-form-title > h4 {
        margin: 0;
    }
    .activity-main-form-title.detail-success {
        border-left: none !important;
        padding-left: 0 !important;
    }
    .main_form_accordian:not(.activity-main-form--ncclosure) {
        border-left: none !important;
    }
    .main_form_accordian .activity-detail-meta-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 4px;
        line-height: 1.35;
        white-space: normal;
    }
    .main_form_accordian .activity-detail-meta-row strong {
        display: inline-flex;
        align-items: center;
        margin: 0;
        color: #059669;
        font-size: 12px;
        font-weight: 600;
    }
    .main_form_accordian .activity-detail-meta-row .activity-detail-meta-value {
        display: inline-flex;
        align-items: center;
        margin-left: 2px;
        color: #111827;
        font-size: 12px;
        font-weight: 600;
    }
    .main_form_accordian .activity-detail-meta-row .card-field-icon {
        flex-shrink: 0;
        color: #059669;
        width: 13px;
        height: 13px;
        margin-top: 0;
    }
    .main_form_accordian .activity-detail-meta-row .card-field-icon svg {
        width: 13px;
        height: 13px;
        display: block;
    }
    .activity-main-form-status-mode .task-icon {
        margin: 0;
        border-radius: 15px;
        width: 26px;
        padding: 4px;
        vertical-align: middle;
    }
    .activity-main-form-add-mode {
        width: auto;
        min-width: 0;
        margin: 0 2px 0 0;
        padding: 0;
    }
    .activity-main-form-add-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 999px;
        text-decoration: none;
        color: #111827;
    }
    .activity-main-form-add-link:hover {
        background: #F3F4F6;
        color: #111827;
        text-decoration: none;
    }
    .activity-main-form-add-link .fa.fa-plus-circle.no-expand {
        margin: 0;
        padding: 0;
        font-size: 24px;
        line-height: 1;
        vertical-align: middle;
    }
    .activity-main-form-chevron i.la {
        color: #575962;
    }
    .activity-main-form-expand-legacy {
        position: absolute;
        margin-top: 15px;
        right: 80px;
        top: 12px;
    }
    .activity-main-form-expand-btn {
        background-color: #F8FAFC;
    }
    .activity-main-form-expand-btn i.la {
        color: #575962;
        margin-left: 5px;
    }
    .main_form_accordian.activity-main-form--ncclosure {
        border: 1px solid #E9EAEC !important;
        border-left: 4px solid #10B981 !important;
        border-radius: 12px !important;
        overflow: hidden;
        background: #FFFFFF;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian.activity-main-form--ncclosure,
    .main_form_accordian.activity-main-form--ncclosure {
        border-left: 4px solid #10B981 !important;
    }
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head,
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head.m-accordion__item-head {
        display: flex !important;
        align-items: flex-start !important;
        gap: 12px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        padding: 20px 24px !important;
        background: #ffffff !important;
        border-bottom: 1px solid #E9EAEC !important;
    }
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .m-accordion__item-title.activity-main-form-title,
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .m-accordion__item-title.activity-main-form-title {
        flex: 1 1 auto !important;
        min-width: 0 !important;
        width: auto !important;
        display: block !important;
        border-left: none !important;
        padding-left: 0 !important;
        vertical-align: top !important;
    }
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .m-accordion__item-mode.activity-main-form-chevron,
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .m-accordion__item-mode.activity-detail-chevron-mode {
        display: flex !important;
        vertical-align: top !important;
    }
    .main_form_accordian.activity-main-form--ncclosure .activity-main-form-title.detail-success > h4 {
        margin: 0 0 6px;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .main_form_accordian.activity-main-form--ncclosure .activity-main-form-title.detail-success > h4::before {
        content: '';
        flex-shrink: 0;
        width: 30px;
        height: 30px;
        border-radius: 7px;
        background: #D1FAE5 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none' stroke='%23059669' stroke-width='2'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpolyline points='14 2 14 8 20 8'/%3E%3Cline x1='16' y1='13' x2='8' y2='13'/%3E%3Cline x1='16' y1='17' x2='8' y2='17'/%3E%3C/svg%3E") center center no-repeat;
        background-size: 15px 15px;
    }
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .activity-main-form-chevron,
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .activity-detail-chevron-mode,
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .activity-main-form-chevron,
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .activity-detail-chevron-mode {
        margin-left: auto !important;
        margin-right: 0 !important;
        flex: 0 0 auto !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: auto !important;
        min-width: 28px;
        align-self: flex-start !important;
    }
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .activity-main-form-chevron > i.la,
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head .activity-detail-chevron-mode > i.la {
        font-size: 0 !important;
        width: 18px;
        height: 18px;
        margin: 0 !important;
        position: relative;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
    }
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head.collapsed .activity-main-form-chevron > i.la::before,
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head.collapsed .activity-detail-chevron-mode > i.la::before {
        content: '' !important;
        display: block;
        width: 8px;
        height: 8px;
        margin: 0 !important;
        border-right: 2px solid #64748B;
        border-bottom: 2px solid #64748B;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, calc(-50% - 1px)) rotate(45deg);
    }
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head:not(.collapsed) .activity-main-form-chevron > i.la::before,
    .main_form_accordian.activity-main-form--ncclosure > .activity-main-form-head:not(.collapsed) .activity-detail-chevron-mode > i.la::before {
        content: '' !important;
        display: block;
        width: 8px;
        height: 8px;
        margin: 0 !important;
        border-right: 2px solid #64748B;
        border-bottom: 2px solid #64748B;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, calc(-50% + 1px)) rotate(-135deg);
    }
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian.activity-main-form--ncclosure > .m-accordion__item-body,
    .main_form_accordian.activity-main-form--ncclosure > .m-accordion__item-body {
        padding: 16px 16px 16px !important;
        background: #fff !important;
        border-top: 0 !important;
    }
    /* NC closure inner sections — align with secondary form detail (activity_detail_portlet_styles) */
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 16px !important;
        margin-bottom: 0 !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 > .m-accordion__item,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 > .m-accordion__item {
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
        background: #F8FAFC !important;
        overflow: hidden;
        margin: 0 !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        padding: 14px 16px 12px !important;
        border: none !important;
        border-bottom: none !important;
        background: #EFF6FF !important;
        cursor: pointer;
        min-height: 0;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head:not(.collapsed),
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head:not(.collapsed) {
        border-bottom: 1px solid #F1F5F9 !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncRed,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncRed {
        background: #FEF2F2 !important;
        color: #991B1B;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncRed:not(.collapsed),
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncRed:not(.collapsed) {
        border-bottom: 1px solid #FCA5A5 !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncGreen,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncGreen {
        background: #ECFDF5 !important;
        color: #065F46;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncGreen:not(.collapsed),
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncGreen:not(.collapsed) {
        border-bottom: 1px solid #86EFAC !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head .m-accordion__item-title,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head .m-accordion__item-title {
        flex: 1 1 auto !important;
        min-width: 0 !important;
        display: block !important;
        width: auto !important;
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.35;
        padding-left: 0 !important;
        border-left: none !important;
        color: #065F46 !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncRed .m-accordion__item-title,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncRed .m-accordion__item-title {
        color: #991B1B !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncGreen .m-accordion__item-title,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head.ncGreen .m-accordion__item-title {
        color: #065F46 !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head .m-accordion__item-mode,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-head .m-accordion__item-mode {
        margin-left: auto !important;
        flex: 0 0 auto !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-body.collapse.show,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-body.collapse.show {
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
        background: #FFFFFF !important;
        border-top: 1px solid #E2E8F0 !important;
        padding: 16px 16px 14px !important;
        margin: 0 !important;
    }
    .activity-detail-portlet .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-body > .col-md-12,
    .main_form_accordian.activity-main-form--ncclosure #m_accordion_6 .m-accordion__item-body > .col-md-12 {
        padding: 0 !important;
        margin-bottom: 0 !important;
        width: 100%;
    }
    .main_form_accordian.activity-main-form--ncclosure .activity-detail-qna-row,
    .main_form_accordian.activity-main-form--ncclosure .activity-detail-qna-answer-block {
        margin-bottom: 6px;
    }
</style>

<?php

$autoOpen = true;
if(isset($call_from) && $call_from == "audit_screen")
{
    $autoOpen = false;
}
$useActivityDetailUi = (
    (isset($page_screen) && ($page_screen === 'audit_detail' || $page_screen === 'task_to_me_secondary' || $page_screen === 'ncclosure_secondary'))
    || (isset($call_from) && $call_from === 'audit_screen')
    || !empty($activity_detail_ui)
);

if (!empty($main_form)) {
    $isNcClosureScreen = isset($page_screen) && $page_screen === 'ncclosure_secondary';
?>
    <div class="m-accordion__item lineno-78 main_form_accordian<?= $isNcClosureScreen ? ' activity-main-form--ncclosure' : '' ?>">
        <?php if(isset($showExpandIcon) && $showExpandIcon && !$useActivityDetailUi){ ?>
        <div class="activity-main-form-expand-legacy">
            <div class="btn btn-default expandAll expCollbtn activity-main-form-expand-btn">
                <text>Expand All</text>
                <i class="la la-plus"></i>
            </div>
        </div>
        <?php } ?>
        <div class="m-accordion__item-head activity-main-form-head collapsed" role="tab"
            id="m_accordion_5_item_<?= $main_form->fvf_main_form_id; ?>_<?= $main_form->lastAuditData->fvf_main_audit_id ?>_head"
            data-toggle="collapse"
            href="#m_accordion_5_item_<?= $main_form->fvf_main_form_id; ?>_<?= $main_form->lastAuditData->fvf_main_audit_id ?>_body"
            aria-expanded="false"
            onclick="getFormData(<?= $main_form->fvf_main_form_id; ?>,<?= $main_form->lastAuditData->fvf_main_audit_id ?>)">
            <span class="m-accordion__item-title detail-success activity-main-form-title">
                <h4><?= htmlspecialchars(activity_form_display_name($main_form->fvf_main_form_name, $main_form), ENT_QUOTES, 'UTF-8'); ?></h4>
                <?php if (isset($dynamic_labels->submitted_by_details)) {
                    $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                        'icon' => 'user',
                        'label' => $dynamic_labels->submitted_by_details,
                        'value' => $main_form->lastAuditData->audited_by,
                    ]);
                } ?>
                <?php if (isset($dynamic_labels->audit_date_details)) {
                    $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                        'icon' => 'calendar',
                        'label' => $dynamic_labels->audit_date_details,
                        'value' => (new DateTime($main_form->lastAuditData->created_at))->format('d F, Y | h:i a'),
                    ]);
                }
                ?>
                <?php
                //@mitesh17032026#PQCSLinkage
                if (!empty($main_form->lastAuditData->linked_pqcs_forms)) {
                    $forms = explode(',', $main_form->lastAuditData->linked_pqcs_forms);

                    foreach ($forms as $form) {
                        echo '<strong>Linked PQCS </strong>' . trim($form) . '<br>';
                    }
                }
                ?>
            </span>
            <?php
            if ($main_form->activity_tabstatus_code) {
            ?>
                <span class="m-accordion__item-mode activity-main-form-status-mode">
                    <img class="task-icon" style="background-color: <?= $main_form->activity_tabstatus_code ?>" src="<?= site_url(); ?>assets/image_used/task-square.svg" alt="">
                </span>
            <?php
            }
            ?>
            <?php
            if (isset($ncFormObject) && $ncFormObject && $ncFormObject->is_allow_multiple_audit && $screen == "task_to_me" && isset($showPlusSignForMF) && $showPlusSignForMF) {
                //@mitesh@11122024 - To show plus icon innfront of colsureform in case of multiple allow
                $redirectUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $ncFormObject->nc_form_id . '?nc_id=' . $ncFormObject->nc_id . '&redirect=tasktome_nc&reference_screen_name=ttmnclist&nc_audit_id=' . $ncAuditId . "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
            ?>
                <span class="m-accordion__item-mode activity-main-form-add-mode">
                    <a class="activity-main-form-add-link" title="Click here to open form" href="<?= $redirectUrl; ?>"><i class="fa fa-plus-circle no-expand"></i></a>
                </span>
            <?php
            }
            ?>
            <?php if(isset($showExpandIcon) && $showExpandIcon && $useActivityDetailUi){ ?>
            <div class="activity-detail-head-end">
                <div class="activity-detail-head-actions">
                    <button type="button" class="btn btn-default expandAll expCollbtn" onclick="activityDetailExpCollBtnClick(event);">
                        <span class="expCollbtn__label">Expand All</span>
                        <i class="la la-plus" aria-hidden="true"></i>
                    </button>
                </div>
                <span class="activity-detail-chevron-wrap m-accordion__item-mode activity-detail-chevron-mode" aria-hidden="true">
                    <i class="la la-plus"></i>
                </span>
            </div>
            <?php } else { ?>
            <span class="m-accordion__item-mode activity-detail-chevron-mode activity-main-form-chevron">
                <i class="la la-plus"></i>
            </span>
            <?php } ?>
        </div>
        <div class="m-accordion__item-body collapse"
            id="m_accordion_5_item_<?= $main_form->fvf_main_form_id; ?>_<?= $main_form->lastAuditData->fvf_main_audit_id ?>_body"
            role="tabpanel"
            aria-labelledby="m_accordion_5_item_<?= $main_form->fvf_main_form_id; ?>_head"
            data-parent="#m_accordion_5">
            Loading ...
        </div>
    </div>
<?php
}
?>

<?php

//@kiran@06082024#ncsecondaryclosure - Task status stripe to be hidden for fire and safety all modules for hero
$isHideSuccessBorder = 0;
// if ($_SERVER['HTTP_HOST'] == 'dfos.azurewebsites.net'):
if ($_SERVER['HTTP_HOST'] == HERO_URL):
    $sessionModuleId = $this->session->userdata("is_user_logged_in")['module_id'];
    $moduleData = $this->Sitefunction->fetchData("modules", ["module_id" => $sessionModuleId], "module_department")[0] ?? false;
    if ($moduleData->module_department == 6):
        $isHideSuccessBorder = 1;
    endif;
endif;
//End@kiran@06082024#ncsecondaryclosure

if (!empty($secondary_forms)) {
    $plusSignDisplayed = [];
    foreach ($secondary_forms as $secondary_form) {
        // echo "<pre>";
        // print_r($secondary_form);
        // echo "</pre>";
        // if ($secondary_form->is_detail_view == 1 && $secondary_form->secondary_audit_status != 1) {
        if (isset($secondary_form->audited_by) && $secondary_form->audited_by) {
            $onclick = "getFormData(" . $secondary_form->fvf_main_form_id . "," . $secondary_form->fvf_main_audit_id . ")";
            $header_id = $secondary_form->fvf_main_form_id . '_' . $secondary_form->fvf_main_audit_id;

?>
            <div class="m-accordion__item">
                <div class="m-accordion__item-head collapsed" style="background:#fff;"
                    role="tab" id="m_accordion_5_item_<?= $header_id; ?>_head" data-toggle="collapse"
                    href="#m_accordion_5_item_<?= $header_id; ?>_body" aria-expanded="false"
                    onclick="<?= $onclick ?>">
                    <span class="m-accordion__item-title <?= !$isHideSuccessBorder ? 'detail-success' : ''; ?>">
                        <h4><?= $secondary_form->fvf_main_form_name; ?></h4>
                        <?php if (isset($dynamic_labels->submitted_by_details)) {
                            $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                                'icon' => 'user',
                                'label' => $dynamic_labels->submitted_by_details,
                                'value' => $secondary_form->audited_by,
                            ]);
                        } ?>
                        <?php if (isset($dynamic_labels->audit_date_details)) {
                            $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                                'icon' => 'calendar',
                                'label' => $dynamic_labels->audit_date_details,
                                'value' => (new DateTime($secondary_form->created_at))->format('d F, Y | h:i a'),
                            ]);
                        } ?>
                    </span>
                    <?php
                    if ($secondary_form->activity_tabstatus_code) {
                    ?>
                        <span class="m-accordion__item-mode">
                            <img class="task-icon" style="background-color: <?= $secondary_form->activity_tabstatus_code ?>" src="<?= site_url(); ?>assets/image_used/task-square.svg" alt="">
                        </span>
                    <?php
                    }
                    ?>
                    <span class="m-accordion__item-mode">
                        <?php
                        //if(isset($page_screen) && $page_screen == 'secondary_form')

                        //@mitesh@27052025#AllowEditSecondaryForm - $page_screen Value changed from secondary_form to task_to_me_secondary
                        if (isset($page_screen) && ($page_screen == 'task_to_me_secondary' || $page_screen == 'ncclosure_secondary')) //@kiran@30072024#ncsecondaryclosure
                        {
                            //@mitesh-27062024-- if this page called from secondary form detail page then following details will be attached
                            if ($secondary_form->is_allow_multiple_audit) {
                                if (!in_array($secondary_form->fvf_main_form_id, $plusSignDisplayed)) { #in_array if starts
                                    $plusSignDisplayed[] = $secondary_form->fvf_main_form_id;
                                    //changes by vipin#18nov2023
                                    set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

                                    $varRedirect = $page_screen == 'ncclosure_secondary' ? 'ncclosure_secondary' : 'tasktome_secondary';
                                    $redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $secondary_form->fvf_main_form_id . "?linked_mainaudit_id=" . $secondary_form->linked_mainaudit_id . "&redirect=" . $varRedirect;
                                    if ($secondary_form->is_section_wise_audit) {
                                        if ($secondary_form->is_section_show) {
                                            $redirectionUrl = site_url() . "admin/web/formviaform/main/section/" . $secondary_form->fvf_main_form_id . "?linked_mainaudit_id=" . $secondary_form->linked_mainaudit_id . "&redirect=" . $varRedirect;
                                        }
                                        if ($secondary_form->fvf_section_id && !$secondary_form->is_section_show) {
                                            $redirectionUrl .= "&fvf_section_id=" . $secondary_form->fvf_section_id;
                                        }
                                    }

                                    if ($redirectionUrl) {
                                        $redirectionUrl .= "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                                    }
                        ?>
                                    <a title="Click here to open form" href="<?= $redirectionUrl; ?>"><i class="fa fa-plus-circle no-expand" style="margin-top: 0px;margin-left: -87%;font-size: 30px;color: black;vertical-align: middle;padding-right:21px"></i></a>
                        <?php
                                } #in_array if ends
                            }
                        }
                        ?>
                        <i class="la la-plus" style="color:#575962"></i>
                    </span>
                </div>
                <div class="m-accordion__item-body collapse" id="m_accordion_5_item_<?= $header_id; ?>_body"
                    class=" " role="tabpanel" aria-labelledby="m_accordion_5_item_<?= $header_id; ?>_head"
                    data-parent="#m_accordion_5" style="margin:10px;">
                    Loading ...
                </div>
            </div>
        <?php
        } else if ($secondary_form->is_detail_view == 1 && $secondary_form->secondary_audit_status != 1) {
            if ($secondary_form->lastAuditData->total_audit == 1) {
                $onclick = "getFormData(" . $secondary_form->fvf_main_form_id . "," . $secondary_form->lastAuditData->fvf_main_audit_id . ")";
                $header_id = $secondary_form->fvf_main_form_id . '_' . $secondary_form->lastAuditData->fvf_main_audit_id;
            } else {
                $onclick = "getMultipleFormData(" . $secondary_form->fvf_main_form_id . "," . $secondary_form->lastAuditData->linked_mainaudit_id . ")";
                $header_id = $secondary_form->fvf_main_form_id;
            }
        ?>
            <div class="m-accordion__item">
                <div class="m-accordion__item-head collapsed" style="background:#fff;"
                    role="tab" id="m_accordion_5_item_<?= $header_id; ?>_head" data-toggle="collapse"
                    href="#m_accordion_5_item_<?= $header_id; ?>_body" aria-expanded="false"
                    onclick="<?= $onclick ?>">
                    <span class="m-accordion__item-title <?= !$isHideSuccessBorder ? 'detail-success' : ''; ?>">
                        <h4><?= $secondary_form->fvf_main_form_name; ?></h4>
                        <?php if (isset($dynamic_labels->submitted_by_details)) {
                            $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                                'icon' => 'user',
                                'label' => $dynamic_labels->submitted_by_details,
                                'value' => $secondary_form->lastAuditData->audited_by,
                            ]);
                        } ?>
                        <?php if (isset($dynamic_labels->audit_date_details)) {
                            $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                                'icon' => 'calendar',
                                'label' => $dynamic_labels->audit_date_details,
                                'value' => (new DateTime($secondary_form->lastAuditData->created_at))->format('d F, Y | h:i a'),
                            ]);
                        } ?>
                    </span>
                    <?php
                    if ($secondary_form->activity_tabstatus_code) {
                    ?>
                        <span class="m-accordion__item-mode">
                            <img class="task-icon" style="background-color: <?= $secondary_form->activity_tabstatus_code ?>" src="<?= site_url(); ?>assets/image_used/task-square.svg" alt="">
                        </span>
                    <?php
                    }
                    ?>
                    <span class="m-accordion__item-mode">
                        <?php
                        //if(isset($page_screen) && $page_screen == 'secondary_form')

                        //@mitesh@27052025#AllowEditSecondaryForm - $page_screen Value changed from secondary_form to task_to_me_secondary
                        if (isset($page_screen) && ($page_screen == 'task_to_me_secondary' || $page_screen == 'ncclosure_secondary')) //@kiran@30072024#ncsecondaryclosure
                        {
                            if (!in_array($secondary_form->fvf_main_form_id, $plusSignDisplayed)) {
                                $plusSignDisplayed[] = $secondary_form->fvf_main_form_id;
                                //@mitesh-27062024-- if this page called from secondary form detail page then following details will be attached
                                if ($secondary_form->is_allow_multiple_audit) {
                                    //changes by vipin#18nov2023
                                    set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

                                    $varRedirect = $page_screen == 'ncclosure_secondary' ? 'ncclosure_secondary' : 'tasktome_secondary';
                                    $redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $secondary_form->fvf_main_form_id . "?linked_mainaudit_id=" . $secondary_form->lastAuditData->linked_mainaudit_id . "&redirect=" . $varRedirect;
                                    if ($secondary_form->is_section_wise_audit) {
                                        if ($secondary_form->is_section_show) {
                                            $redirectionUrl = site_url() . "admin/web/formviaform/main/section/" . $secondary_form->fvf_main_form_id . "?linked_mainaudit_id=" . $secondary_form->lastAuditData->linked_mainaudit_id . "&redirect=" . $varRedirect;
                                        }
                                        if ($secondary_form->fvf_section_id && !$secondary_form->is_section_show) {
                                            $redirectionUrl .= "&fvf_section_id=" . $secondary_form->fvf_section_id;
                                        }
                                    }

                                    if ($redirectionUrl) {
                                        $redirectionUrl .= "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                                    }
                            ?>
                                    <a title="Click here to open form" href="<?= $redirectionUrl; ?>"><i class="fa fa-plus-circle no-expand" style="margin-top: 0px;margin-left: -87%;font-size: 30px;color: black;vertical-align: middle;padding-right:21px"></i></a>
                            <?php
                                }
                            }
                        }
                        ?>
                        <i class="la la-plus" style="color:#575962"></i>
                    </span>
                </div>
                <div class="m-accordion__item-body collapse" id="m_accordion_5_item_<?= $header_id; ?>_body"
                    class=" " role="tabpanel" aria-labelledby="m_accordion_5_item_<?= $header_id; ?>_head"
                    data-parent="#m_accordion_5" style="margin:10px;">
                    Loading ...
                </div>
            </div>
            <?php
        } else {
            if (isset($page_screen) && $page_screen == 'audit_detail') {
                $redirectionUrl = "javascript:void(0)";
            } else {
                //@kiran@06062025#ncauditsclosurestatus- 386659 - redirect parameter value changed from tasktome_secondary to tasktome_ncaudits_detail
                $redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $secondary_form->fvf_main_form_id . "?linked_mainaudit_id=" . $secondary_form->linked_mainaudit_id . "&redirect=tasktome_ncaudits_detail&reference_screen_name=secondary_form&is_detailbtn_form=1";
                if ($secondary_form->is_section_wise_audit) {
                    if ($secondary_form->is_section_show) {
                        $redirectionUrl = site_url() . "admin/web/formviaform/main/section/" . $secondary_form->fvf_main_form_id . "?linked_mainaudit_id=" . $secondary_form->linked_mainaudit_id . "&redirect=tasktome_ncaudits_detail&reference_screen_name=secondary_form&is_detailbtn_form=1";
                    }
                    if ($secondary_form->fvf_section_id && !$secondary_form->is_section_show) {
                        $redirectionUrl .= "&fvf_section_id=" . $secondary_form->fvf_section_id;
                    }
                }
                //@kiran@16012026#sectionwiseusersecondaryform
                if($secondary_form->fvf_main_audit_id){
                    $redirectionUrl .= "&fvf_main_audit_id=".$secondary_form->fvf_main_audit_id;
                }
                //end@kiran@16012026#sectionwiseusersecondaryform
                if ($redirectionUrl) {
                    $redirectionUrl .= "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                }
                set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
            }

            //@kiran@16012026#sectionwiseusersecondaryform
            $pending_backgroundcolor = "yellow";
            if($secondary_form->is_draft_save == 1){
                $pending_backgroundcolor = "#64C9FA";
            }
            //end@kiran@16012026#sectionwiseusersecondaryform
            if ($secondary_form->fvf_main_form_name) {
            ?>
                <!-- <div class="btn btn-primary col-md-12 subFormBtn" style="background: yellow !important;margin-bottom:10px;">
                <div  style="color:black;text-decoration: none;"></div>
            </div> -->
                <div class="m-accordion__item">
                    <div onclick="window.location.href='<?= $redirectionUrl ?>'" class="m-accordion__item-head collapsed" style="background:#fff;"
                        role="tab">
                        <span class="m-accordion__item-title detail-yellow"
                            style="border-left: 8px solid <?= $pending_backgroundcolor; ?>;">
                            <h4><?= $secondary_form->fvf_main_form_name; ?></h4>
                        </span>
                    </div>
                </div>
<?php
            }
        }
    }
}
?>

<script>
    <?php
    if($autoOpen)
    {
    ?>
    //start@mitesh@08052025#DefaultFirstSectionOpen
    document.addEventListener('DOMContentLoaded', function() {
        const firstMainAccordionHead = document.querySelector('.main_form_accordian > .m-accordion__item-head');

        if (firstMainAccordionHead) {
            firstMainAccordionHead.click();
        }
        if (typeof activityDetailUpdateExpCollBtnVisibility === 'function') {
            setTimeout(activityDetailUpdateExpCollBtnVisibility, 400);
        }
    });
    //end@mitesh@08052025#DefaultFirstSectionOpen
    <?php
    }
    ?>
    
    //@mitesh@27062024-Prevent click event on click of plus icon inside accordian
    document.querySelectorAll('.fa.fa-plus-circle.no-expand').forEach(function(element) {
        element.addEventListener('click', function(event) {
            event.stopPropagation();
        });
    });

    function getFormData(form_id, audit_id) {
        // debugger;
        if ($('#m_accordion_5_item_' + form_id + '_' + audit_id + '_head').hasClass('collapsed')) {
            xhr = $.ajax({
                type: 'GET',
                url: site_url + 'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityDataFormDetail/' + audit_id,
                data: {
                    fvf_section_id: <?= $fvf_section_id ?? 0; ?>,
                    linked_mainaudit_id: <?= $secondary_form->linked_mainaudit_id ?? 0; ?>,
                    page_screen: "<?= isset($page_screen) ? $page_screen : ''; ?>",
                    current_url: "<?= base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']) ?>",
                    call_from: "<?= isset($call_from) ? $call_from : ''; ?>",
                    is_open_url: "<?= isset($is_open_url) ? $is_open_url : ''; ?>", //@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails -- Passed is_open_url
                    activity_detail_ui: <?= !empty($useActivityDetailUi) ? 1 : 0; ?>
                }, //@kiran@08052024 //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection -- added call_from above
                success: function(data) {

                    // console.log(filter_status);
                    // data = JSON.parse(data);
                    if (data.status == 'error') {
                        $('.loadMore').hide()
                        xhr.abort();
                        return;
                    }
                    var $loadedBody = $('#m_accordion_5_item_' + form_id + '_' + audit_id + '_body');
                    $loadedBody.html(data);
                    if (typeof activityDetailFixSectionCollapseMarkup === 'function') {
                        activityDetailFixSectionCollapseMarkup($loadedBody);
                    }
                    
                    //start@mitesh@08052025#DefaultFirstSectionOpen
                    <?php if ($useActivityDetailUi) { ?>
                    if (typeof activityDetailOpenFirstSectionOnly === 'function') {
                        activityDetailOpenFirstSectionOnly($loadedBody);
                    }
                    <?php } else { ?>
                    const firstMainAccordionItem = $loadedBody.closest('.m-accordion__item');
                    const firstNestedAccordionHead = firstMainAccordionItem.find('#m_accordion_6 > .m-accordion__item > .m-accordion__item-head').first();

                    if (firstNestedAccordionHead.length && firstNestedAccordionHead.hasClass('collapsed')) {
                        firstNestedAccordionHead.trigger('click');
                    }
                    <?php } ?>
                    //end@mitesh@08052025#DefaultFirstSectionOpen
                    if (typeof activityDetailUpdateExpCollBtnVisibility === 'function') {
                        setTimeout(activityDetailUpdateExpCollBtnVisibility, 350);
                    }
                }
            });
        }
    }

    function getMultipleFormData(form_id, audit_id) {
        if ($('#m_accordion_5_item_' + form_id + '_head').hasClass('collapsed')) {
            xhr = $.ajax({
                type: 'GET',
                url: site_url +
                    'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityMultipleFormDataDetail/' +
                    audit_id + '/' + form_id,
                // data:{form_id:form_id,audit_id:audit_id},   
                success: function(data) {

                    // console.log(filter_status);
                    // data = JSON.parse(data);
                    if (data.status == 'error') {
                        $('.loadMore').hide()
                        xhr.abort();
                        return;
                    }
                    $('#m_accordion_5_item_' + form_id + '_body').html(data);
                }
            });
        }
    }

    
</script>