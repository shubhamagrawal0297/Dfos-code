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
        border-left: 8px solid #198754;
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
</style>

<?php

$autoOpen = true;
if(isset($call_from) && $call_from == "audit_screen")
{
    $autoOpen = false;
}
$useActivityDetailUi = ((isset($page_screen) && $page_screen === 'audit_detail') || (isset($call_from) && $call_from === 'audit_screen'));

if (!empty($main_form)) {
?>
    <div class="m-accordion__item lineno-78 main_form_accordian">
        <?php if(isset($showExpandIcon) && $showExpandIcon && !$useActivityDetailUi){ ?>
        <div style="position:absolute; margin-top:15px; right:80px; top:12px;">
            <div class="btn btn-default expandAll expCollbtn" style="background-color:#F8FAFC">
                <text>Expand All</text>
                <i class="la la-plus" style="color:#575962; margin-left:5px"></i>
            </div>
        </div>
        <?php } ?>
        <div class="m-accordion__item-head collapsed" style="background:#fff;" role="tab"
            id="m_accordion_5_item_<?= $main_form->fvf_main_form_id; ?>_<?= $main_form->lastAuditData->fvf_main_audit_id ?>_head"
            data-toggle="collapse"
            href="#m_accordion_5_item_<?= $main_form->fvf_main_form_id; ?>_<?= $main_form->lastAuditData->fvf_main_audit_id ?>_body"
            aria-expanded="false"
            onclick="getFormData(<?= $main_form->fvf_main_form_id; ?>,<?= $main_form->lastAuditData->fvf_main_audit_id ?>)">
            <span class="m-accordion__item-title detail-success">
                <h4><?= $main_form->fvf_main_form_name; ?></h4>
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
                <span class="m-accordion__item-mode">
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
                <span class="m-accordion__item-mode">
                    <a title="Click here to open form" href="<?= $redirectUrl; ?>"><i class="fa fa-plus-circle no-expand" style="margin-top: 0px;margin-left: -87%;font-size: 30px;color: black;vertical-align: middle;padding-right:21px"></i></a>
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
            <span class="m-accordion__item-mode activity-detail-chevron-mode">
                <i class="la la-plus" style="color:#575962"></i>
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
                    is_open_url: "<?= isset($is_open_url) ? $is_open_url : ''; ?>" //@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails -- Passed is_open_url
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