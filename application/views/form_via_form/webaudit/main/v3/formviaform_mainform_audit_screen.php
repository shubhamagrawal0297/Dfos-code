<?php
if ($is_open_url) {
    $this->load->view("layout/header_open_url");
} else {
    $this->load->view("layout/header");
}
$is_secondary = !empty($other_data) ? $other_data->is_secondary : ''; #For secondary form submission => is_secondary_audit = 1 and linked_mainaudit_id = Main Audit Id is must
$rererenceAnswerId = (isset($_GET['reference_answer_id']) && $_GET['reference_answer_id']) ? $_GET['reference_answer_id'] : '';
#Load CSS File
$this->load->view("form_via_form/webaudit/main/v3/question_form_css");
if (!empty($is_detailbtn_form) && isset($reference_screen_name) && $reference_screen_name == 'secondary_form') {
    $this->load->view("form_via_form/webaudit/activity/audit_embed_detail_styles");
}

$repeatSectionCounter = isset($last_section_repeat_id) && $last_section_repeat_id ? ($last_section_repeat_id + 1) : ($uniqueSectionCount + 1);
$show_question_flag_count = isset($other_data->is_audit_question_flag_count) && $other_data->is_audit_question_flag_count == 1;
?>
<div class="m-content">
    <!-- Row 1 -->
    <div class="row">

        <?php
        if (!$is_open_url && false) //Make it false to hide below button
        {
        ?>
            <div class="col-md-12">
                <?php
                $currentUrl = current_url();
                $newUiUrl = str_replace('formfields', 'audit', $currentUrl);
                $finalUrl = $newUiUrl . "?" . http_build_query($_GET);
                ?>
                <a class="btn btn-primary float-right mb-3" href="<?= htmlspecialchars((string) $finalUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Switch to OLD UI</a>
            </div>
        <?php
        }
        ?>
        <!-- Col 1 -->
        <div class="col-md-12">

            <!-- AuditView -->
            <div class="AuditView">
                <!-- @maulik@17072024 - Back button not required in the Open URL form -->
                <?php if (!$is_open_url) {
                    // Get the previous URL from the cookie
                    if (isset($_GET['backbtn']) && $_GET['backbtn']) {
                        store_audit_back_url($_GET['backbtn']); //@mitesh@15072026#LongBackUrlManagement - sticky origin (intermediate does not overwrite)
                        $backUrl = decode_audit_backbtn_value($_GET['backbtn'])['url']; // page-level BACK (e.g. section list) — keep one-level-up behavior //@mitesh@15072026#LongBackUrlManagement
                    } elseif ($storedBackUrl = get_stored_audit_back_url()) { //@mitesh@15072026#LongBackUrlManagement
                        //@mitesh@15072026#LongBackUrlManagement - session fallback when backbtn omitted from URL
                        $backUrl = $storedBackUrl; //@mitesh@15072026#LongBackUrlManagement
                    } else {
                        $backUrl = get_audit_previous_url_cookie();
                    }

                    $currentUrl = current_url();
                    if (http_build_query($_GET)) {
                        $currentUrl .= "?" . http_build_query($_GET);
                    }

                    if ($currentUrl == $backUrl) #If current and back url same then redirect to HTTP_REFERER if set else redirect to formlist
                    {
                        $backUrl = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('admin/web/formviaform/main/formlist');
                    }

                    // echo "Back URL = ".$backUrl;
                    // echo "<br>";
                    // echo "Current URL = ".$currentUrl;
                    // echo "<br>";
                    // echo "HTTP REF = ".$_SERVER['HTTP_REFERER'];
                    // echo "<br>";

                    // Check if the cookie exists and set a default value if it doesn't
                    if (!$backUrl) {
                        $backUrl = site_url() . 'admin/web/formviaform/main/formlist';
                    }

                    if (isset($alarm_id) && $alarm_id > 0) {
                        $backUrl = site_url('admin/alarmMail/details/') . $alarm_id;
                    }

                    //@Nilesh@27112026## - Section form fields should return to the section list, not skip it.
                    if ((string) $redirect === 'tasktome_secondary'
                        && !empty($fvf_section_id_audit)
                        && !empty($linked_mainaudit_id)
                        && (empty($alarm_id) || (int) $alarm_id <= 0)
                        && strpos((string) $backUrl, '/main/section/') === false) {
                        $sectionFormId = !empty($fvf_main_form_id) ? (int) $fvf_main_form_id : (int) ($other_data->fvf_main_form_id ?? 0);
                        if ($sectionFormId > 0) {
                            $sectionQuery = array(
                                'linked_mainaudit_id' => $linked_mainaudit_id,
                                'redirect' => 'tasktome_secondary',
                            );
                            if (!empty($is_detailbtn_form)) {
                                $sectionQuery['is_detailbtn_form'] = 1;
                            }
                            if (!empty($_GET['backbtn'])) {
                                $sectionQuery['backbtn'] = $_GET['backbtn'];
                            }
                            $backUrl = site_url('admin/web/formviaform/main/section/' . $sectionFormId) . '?' . http_build_query($sectionQuery);
                        }
                    }

                ?>
                    <button type="button" data-backurl="<?= htmlspecialchars((string) $backUrl, ENT_QUOTES, 'UTF-8') ?>"
                        class="audit-flow-back-btn open_url_back_btn"><span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>Back</button>
                <?php } ?>
                <!-- end@maulik -->
                <?php
                //@mitesh@08072026#sub_sectionTitleParent - For sub-section audit pages show form name + main section name in top title
                $mainFormTitleText = $other_data ? $other_data->fvf_main_form_name : '';
                $parentSectionTitleName = '';
                if (!empty($sectionlist) && is_array($sectionlist)) {
                    foreach ($sectionlist as $titleSection) {
                        if (!empty($titleSection->parent_section_id) && !empty($titleSection->parent_section_name)) {
                            $parentSectionTitleName = $titleSection->parent_section_name;
                            break;
                        }
                    }
                }
                ?>
                <strong
                    class="main_form_title"><?= $mainFormTitleText !== '' ? htmlspecialchars($mainFormTitleText, ENT_QUOTES, 'UTF-8') : '&nbsp;'; ?></strong>
                <!-- @Maulik @27-05-2024 secondary dynamic report button -->

                <!-- Audit Dynamic buttons -->
                <!-- #Pending - KT_Req for Audit dynamic buttons  -->
                <?php $this->load->view("form_via_form/webaudit/main/v3/dynamic_buttons"); ?>
                <!-- /.Audit Dynamic buttons -->
            </div>
            <!--  /.AuditView -->


            <?php
            $ncDetailsFirstObject = isset($ncDetails->nc_detail[0]) ? $ncDetails->nc_detail[0] : false;
            if ($ncDetailsFirstObject) {
                #Pending - KT_Req for gunjan code below
                //@gunjan@08072024-Add sens ro approval button in behalf of is_remak_checked column on basis of main ans id
                $approvalData = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", array("fvf_main_ans_id" => $ncDetailsFirstObject->fvf_main_ans_id))[0] ?? "";
                if ($ncDetailsFirstObject && $ncDetailsFirstObject->task_status == 2 && $approvalData->is_remark_checked == 0) {
            ?>
                    <form action="<?= site_url('admin/web/formviaform/auditApprove'); ?>" method="post">
                        <input type="hidden" name="approveAudit[]" id="approveAudit"
                            value="<?php echo $ncDetailsFirstObject->fvf_main_ans_id; ?>">
                        <input type="submit" value="Send for approval" id="approvalButton" class="btn btn-primary text-white">
                    </form>
            <?php
                }
            }
            //@gunjan@08072024@end
            ?>
            <?php $this->load->view("layout/flash_messages"); #to show flash messages 
            ?>

            <!-- form_data div -->
            <div class="m-portlet m-portlet--tab form_data">

                <!-- Audit Form Start -->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="fvfAuditForm"
                    action="<?= site_url(); ?>admin/web/formviaform/store-audit">
                    <input type="hidden" name="audit_view_type" value="<?= htmlspecialchars((string) (isset($_GET['view']) ? $_GET['view'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="csrf_token"
                                                        value="<?= $this->security->get_csrf_hash(); ?>" />
                    <?php //@mitesh@15072026#LongBackUrlManagement - session fallback for hidden backbtn when query param omitted ?>
                    <input type="hidden" name="backbtn"
                        value="<?= htmlspecialchars((string) ((isset($_GET['backbtn']) && $_GET['backbtn']) ? $_GET['backbtn'] : (get_stored_audit_backbtn_encoded() ? get_stored_audit_backbtn_encoded() : '')), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="reference_answer_id" value="<?= htmlspecialchars((string) $rererenceAnswerId, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="ref_module_id"
                        value="<?= htmlspecialchars((string) ((isset($_GET['ref_module_id']) && $_GET['ref_module_id']) ? $_GET['ref_module_id'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="isLinkedMainFormIsClosureForm"
                        value="<?= $isLinkedMainFormIsClosureForm ?>">
                    <input type="hidden" name="is_draft">
                    <input type="hidden" name="redirect_url" value="<?= $redirect_url; ?>">
                    <input type="hidden" name="redirect" value="<?= $redirect; ?>">
                    <input type="hidden" name="fvf_main_form_id"
                        value="<?= $other_data ? $other_data->fvf_main_form_id : ''; ?>">
                    <input type="hidden" name="fvf_section_id_audit" value="<?= $fvf_section_id_audit; ?>">
                    <input type="hidden" name="fvf_main_audit_id" value="<?= $fvf_main_audit_id; ?>">
                    <input type="hidden" name="last_section_repeat_id" value="<?= $last_section_repeat_id; ?>">
                    <input type="hidden" name="last_question_repeat_id" value="<?= $last_question_repeat_id; ?>">
                    <input type="hidden" name="clone_reference_audit_id" value="<?= $clone_reference_audit_id; ?>">
                    <input type="hidden" name="fvf_schedule_id" value="<?= $fvf_schedule_id; ?>">
                    <input type="hidden" name="fvf_schedule_interval_id" value="<?= $fvf_schedule_interval_id ?? ''; ?>">
                    <input type="hidden" name="is_schedule_audit" value="<?= !empty($is_schedule_audit) ? 1 : 0; ?>">
                    <input type="hidden" name="is_open_url" value="<?= $is_open_url; ?>">
                    <input type="hidden" name="encode_url" value="<?= $encode_url; ?>">

                    <!-- #Pending #KT_Req for is_process_termination_val -->
                    <input type="hidden" id="is_process_termination_val" name="is_process_termination_val" value="0">
                    <input type="hidden" name="is_secondary_audit" value="<?= $is_secondary; ?>">
                    <input type="hidden" name="linked_mainaudit_id" value="<?= $linked_mainaudit_id; ?>">
                    <input type="hidden" name="previous_url" value="<?= $previous_url; ?>">

                    <!-- Alarm Closure -->
                    <input type="hidden" name="alarm_notification_id" value="<?= $alarm_notification_id; ?>">
                    <input type="hidden" name="alarm_type" value="<?= $alarm_type; ?>">
                    <input type="hidden" name="closure_module_id" value="<?= $closure_module_id; ?>">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <!-- end -->

                    <!--  NC form -->
                    <input type="hidden" name="nc_id" value="<?= $nc_id; ?>">
                    <!--  end  -->

                    <input type="hidden" name="audit_duration" value="<?= time(); ?>">
                    <input type="hidden" name="form_unique_number" value="<?= $form_unique_number; ?>">

                    <!-- //@kiran@06062025#allowauditresubmit - 386658 - 386658 - User clicked on resubmit button -->
                    <input type="hidden" name="is_resubmit_icon" value="<?= $is_resubmit_icon; ?>">

                    <!-- //@kiran@03092025#reschedulebutton - 394460 -->
                    <input type="hidden" name="botref_schedule_id" value="<?= $botref_schedule_id; ?>">
                    <!-- end@kiran -->

                    <!-- //@mitesh@16092025#FeatureAuditEdit -->
                    <input type="hidden" name="section_repeat_id" value="<?= $section_repeat_id; ?>">
                    <input type="hidden" name="section_repeat_id_repeatqn" value="<?= $section_repeat_id_repeatqn; ?>">

                    <input type="hidden" name="reference_screen_name" value="<?= $reference_screen_name; ?>">

                    <?php
                    // start@mitesh07052025#FeatureAuditEdit
                    if ((isset($show_save_as_draft) && $show_save_as_draft) || (isset($is_audit_edit) && $is_audit_edit ==  1)) {
                    ?>
                        <input type="hidden" name="deleted_answer_ids" value="">
                        <!--@kiran@23052025-Pass flag in submit api on audit edit-->
                        <?php if ($is_audit_edit == 1): ?>
                            <input type="hidden" name="is_audit_edit" value="1">
                        <?php endif; ?>
                        <!-- end -->
                    <?php
                    }
                    // end@mitesh07052025#FeatureAuditEdit

                    ?>
                    <!-- m-portlet__body -->
                    <div class="m-portlet__body pt-0">
                        <?php
                        if ($reference_screen_name == 'secondary_form' && $is_detailbtn_form) {
                        ?>
                            <div class="col-md-12 audit-embed-detail-panel">
                                <div class="row">
                                    <div class="col-lg-12 mt-4">
                                        <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5"
                                            role="tablist">
                                            <!-- @mitesh@21062024-ttm_secondary_form_view - bind common view for main form details -->
                                            <?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details", [
                                                'main_form' => $main_form->main_form,
                                                'secondary_forms' => $main_form->secondary_forms,
                                                'dynamic_labels' => $dynamic_labels,
                                                'call_from' => 'audit_screen',
                                                'linkedPQCSForms' => $linkedPQCSForms //@mitesh17032026#PQCSLinkage
                                            ]); ?>
                                            <!-- /.@mitesh@21062024-ttm_secondary_form_view-bind common view for main form details -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        else if ($is_open_url && $showMainFormDetailsOpenUrl) { //@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails
                        ?>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-lg-12 mt-4">
                                        <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5"
                                            role="tablist">
                                            <!-- @mitesh@21062024-ttm_secondary_form_view - bind common view for main form details -->
                                            <?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details", [
                                                'main_form' => $main_form->main_form,
                                                'secondary_forms' => $main_form->secondary_forms,
                                                'dynamic_labels' => $dynamic_labels,
                                                'call_from' => 'audit_screen',
                                                'is_open_url' => $is_open_url
                                            ]); ?>
                                            <!-- /.@mitesh@21062024-ttm_secondary_form_view-bind common view for main form details -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }

                        if ($isTTMClosureForm) {
                        ?>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-lg-12 mt-4">
                                        <div class="m-accordion m-accordion--default m-accordion--solid"
                                            id="m_accordion_nc_list" role="tablist">
                                            <!-- @mitesh@21062024-task_to_me_common_nc_detail_view -->
                                            <?php
                                            $this->load->view("form_via_form/webaudit/tasktome/task_to_me_common_nc_detail_view", [
                                                'nc_detail' => $ncDetails->nc_detail,
                                                'dynamicLabel' => $dynamic_labels,
                                                'screen' => 'question_list'
                                            ]);
                                            ?>
                                            <!-- /.@mitesh@21062024-task_to_me_common_nc_detail_view -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>

                        <?php
                        //Setup Infra Questions, Total Score and Min max UI and Questions
                        //@mitesh@08072026#sub_sectionTitleParent - parentSectionTitleName shown left of Total Score inside infra_questions (conditional)
                        //@mitesh@16072026#cloneMainSectionHeader - On clone/closure, parent name is shown above each sub-section strip instead of a single top title
                        $cloneOrClosureParentInStrip = !empty($is_clone_icon) || (!empty($other_data->is_closure_form) && (int) $other_data->is_closure_form === 1);
                        $this->load->view('form_via_form/webaudit/main/v3/infra_questions', [
                            'parentSectionTitleName' => $cloneOrClosureParentInStrip ? '' : ($parentSectionTitleName ?? ''),
                        ]);
                        ?>

                        <!-- Section Main Div Start -->
                        <div class="col-md-12" style="margin-top: 1%;">
                            <?php
                            $question_count_total = 0;
                            $rpn_qtn = array();

                            $uniqueSectionId = '';
                            $uniqueSectionCount = 0;

                            $totalSections = !empty($sectionlist) ? count($sectionlist) : 0;

                            // echo "<pre>";
                            // print_r($sectionlist);
                            // echo "</pre>";

                            $questionCounting = 1;

                            if (empty($sectionlist)) {
                                $sectionlist = [];
                            }
                            // Section for loop starts
                            $sectionLoop = 0;
                            $validation_fields = []; #@mitesh@16012025 - #Answer_Formula
                            //@mitesh@16072026#cloneMainSectionHeader - Clone/closure list: show parent main section above each sub-section blue strip
                            $isClosureFormView = !empty($other_data->is_closure_form) && (int) $other_data->is_closure_form === 1;

                            foreach ($sectionlist as $keyS => $value_sec) {
                                if ($sectionLoop > 0) {
                                    $questionCounting += $sectionQuestionCount;
                                }

                                $sectionLoop++;
                                $sectionQuestionCount = count($value_sec->question_data);
                                $showRepeatSectionButton = true; //To hide/show repeat section button                                
                                $isDifferentSection = true; //To identify unique section in loop

                                if ($uniqueSectionId == $value_sec->fvf_section_id) {
                                    $isDifferentSection = false;
                                    $uniqueSectionCount++;
                                } else {
                                    $uniqueSectionCount = 0;
                                }

                                if (isset($sectionlist[$keyS + 1]) && $sectionlist[$keyS + 1]->fvf_section_id == $value_sec->fvf_section_id) {
                                    $showRepeatSectionButton = false;
                                }

                                $uniqueSectionId = $value_sec->fvf_section_id;

                                //@mitesh@06072026#sub_section - Draft filter only for section-wise audit; main section with sub-sections loads child fvf_section_id rows (URL keeps parent id)
                                if ($is_draft_audit && $is_section_wise_audit && $fvf_section_id_audit != $value_sec->fvf_section_id) //if this is draft audit then dont show other section details other than selected one from dtaft screen
                                {
                                    continue;
                                }

                                //@Nilesh@20052026 - Preview count label show/hide based on section question NA/RNC labels
                                $section_na_labels = [];
                                $section_rnc_labels = [];
                                $section_has_na_question = false;
                                $section_has_rnc_question = false;
                                foreach ($value_sec->question_data as $preview_label_question) {
                                    if (isset($preview_label_question->is_na) && $preview_label_question->is_na == 1) {
                                        $section_has_na_question = true;
                                        $section_na_labels[] = isset($preview_label_question->fvf_main_field_na_name) ? trim($preview_label_question->fvf_main_field_na_name) : '';
                                    }

                                    if (isset($preview_label_question->is_rnc) && $preview_label_question->is_rnc == 1) {
                                        $section_has_rnc_question = true;
                                        $section_rnc_labels[] = isset($preview_label_question->fvf_main_field_rnc_name) ? trim($preview_label_question->fvf_main_field_rnc_name) : '';
                                    }
                                }
                                $section_na_unique_labels = array_values(array_unique($section_na_labels));
                                $show_section_na_count = $section_has_na_question && count($section_na_unique_labels) == 1;
                                $section_na_count_label = $show_section_na_count && $section_na_unique_labels[0] !== '' ? $section_na_unique_labels[0] : 'NA';

                                $section_rnc_unique_labels = array_values(array_unique($section_rnc_labels));
                                $show_section_rnc_count = $section_has_rnc_question && count($section_rnc_unique_labels) == 1;
                                $section_rnc_count_label = $show_section_rnc_count && $section_rnc_unique_labels[0] !== '' ? $section_rnc_unique_labels[0] : 'RNC';
                                // end@Nilesh
                            ?>
                                <!-- Section Loop Div Start -->

                                <?php
                                $add_pt1_class = ($is_draft_audit && $sectionLoop > 1) ? 'pt-1' : '';

                                if (true
                                    // ($is_draft_audit || $is_clone_icon) && $sectionLoop == 1 ||
                                    // (!$is_draft_audit && !$is_clone_icon) ||
                                    // ($is_clone_icon && $sectionLoop > 1 && $isDifferentSection)
                                ) {
                                ?>
                                    <!-- Section Div Start -->
                                     <!-- @mitesh@02032026#SectionWiseNA -- Added a class section-<?=$value_sec->fvf_section_id?> below-->
                                    <div class="section-div <?= $add_pt1_class ?> section-<?=$value_sec->fvf_section_id?>" data-preview-flag-count-show="<?= $show_question_flag_count ? 1 : 0 ?>" data-preview-na-count-show="<?= $show_section_na_count ? 1 : 0 ?>" data-preview-na-count-label="<?= htmlspecialchars($section_na_count_label, ENT_QUOTES, 'UTF-8') ?>" data-preview-rnc-count-show="<?= $show_section_rnc_count ? 1 : 0 ?>" data-preview-rnc-count-label="<?= htmlspecialchars($section_rnc_count_label, ENT_QUOTES, 'UTF-8') ?>" data-preview-section-tag-id="<?= htmlspecialchars(isset($value_sec->universal_tag_id) ? trim((string)$value_sec->universal_tag_id) : '', ENT_QUOTES, 'UTF-8') ?>" data-preview-section-tag-name="<?= htmlspecialchars(isset($other_data->fvf_main_question_specification_first) ? trim((string)$other_data->fvf_main_question_specification_first) : '', ENT_QUOTES, 'UTF-8') ?>" data-preview-main-section-name="<?= htmlspecialchars(isset($value_sec->parent_section_name) ? trim((string)$value_sec->parent_section_name) : '', ENT_QUOTES, 'UTF-8') ?>" data-preview-sub-section-name="<?= htmlspecialchars(isset($value_sec->fvf_section_name) ? trim((string)$value_sec->fvf_section_name) : '', ENT_QUOTES, 'UTF-8') ?>">
                                    <?php
                                }
                                    ?>
                                    <!-- Section Name Div -->
                                    <?php
                                    // @mitesh07052025#FeatureAuditEdit - Prevent multiple section names in repeat sections
                                    // $should_show_section_name =
                                    //     (!$is_draft_audit && !$is_clone_icon) ||
                                    //     $sectionLoop == 1 ||
                                    //     ($is_clone_icon && $sectionLoop > 1 && $isDifferentSection);
                                    $should_show_section_name = 1;

                                    if ($should_show_section_name):
                                        //@mitesh@16072026#cloneMainSectionHeader - On clone/closure, print main section name above every sub-section (top title alone is not enough for later parents)
                                        $currentParentSectionId = !empty($value_sec->parent_section_id) ? (int) $value_sec->parent_section_id : 0;
                                        $currentParentSectionName = !empty($value_sec->parent_section_name) ? trim((string) $value_sec->parent_section_name) : '';
                                        $showCloneMainSectionHeader = ($is_clone_icon || $isClosureFormView)
                                            && $currentParentSectionId > 0
                                            && $currentParentSectionName !== '';
                                    ?>
                                        <?php if ($showCloneMainSectionHeader): ?>
                                            <div class="audit-parent-section-title clone-main-section-header mb-2" data-clone-main-section-id="<?= (int) $currentParentSectionId; ?>">
                                                <span class="audit-parent-section-title__text"><?= htmlspecialchars($currentParentSectionName, ENT_QUOTES, 'UTF-8'); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="section-name">
                                            <div class="section-name__content">
                                            <label class="form-label">
                                                <strong class="section-name__title">
                                                    <?php if ($value_sec->section_image): ?>
                                                        <a title="Click here to preview" class="image-preview-a section-name__icon-link" href="javascript:void(0)" onclick="showDetails('<?= $value_sec->section_image ?>')">
                                                            <img src="<?= $value_sec->section_image ?>" class="cursor-pointer sectionInfoIcon">
                                                        </a>
                                                    <?php else: ?>
                                                        <i class="fa fa-circle section-name__icon-dot" aria-hidden="true"></i>
                                                    <?php endif; ?>
                                                    <span class="section-name__text"><?= $value_sec->fvf_section_name; ?></span>
                                                </strong>
                                            </label>
                                            </div>
                                            <?php
                                                // @mitesh@02032026#SectionWiseNA
                                                if($value_sec->is_section_na == 1)
                                                {
                                                    ?>
                                                    <button type="button" class="btn btn-sm section_na_btn section_na_<?= $value_sec->fvf_section_id; ?>" onclick="add_na_section('<?= $value_sec->fvf_section_id; ?>')"><?=$value_sec->section_na_label??'Mark All NA'?></button>    
                                                    <?php
                                                }
                                                ?>
                                        </div>
                                    <?php endif; ?>
                                    <!-- /.Section Name Div -->

                                    <input type="hidden" name="fvf_section_name[<?= $value_sec->fvf_section_id; ?>]"
                                        value="<?= $value_sec->fvf_section_name; ?>">
                                    <input type="hidden" name="fvf_section_id[<?= $value_sec->fvf_section_id; ?>]"
                                        class="fvf_section_id_class" value="<?= $value_sec->fvf_section_id; ?>">

                                    <?php
                                    $question_count_total += count($value_sec->question_data);

                                    ##@mitesh@16012025 - #Answer_Formula - code moved from formviaform_mainform_questions - As its creating issue while section_wise_audit is off
                                    if ($other_data->is_validation_form == 1) {
                                        foreach ($value_sec->question_data as $key => $value) {
                                            if ($value->fvf_main_field_type == "Number" && $value->is_validation == "1" && !empty($value->esg_answer_formula)) {
                                                $validation_fields[] = $value->validation_fields;
                                            }
                                        }
                                    }

                                    //Common view for Question listing and Repeat section questions
                                    $this->load->view("form_via_form/webaudit/main/v3/formviaform_mainform_questions", [
                                        'value_sec' => $value_sec,
                                        'uniqueSectionCount' => $uniqueSectionCount,
                                        'question_count' => $questionCounting,
                                        'validation_fields' => $validation_fields #@mitesh@16012025 - #Answer_Formula
                                    ]);

                                    ?>

                                    <div id="cloneAppendDiv<?= $value_sec->fvf_section_id; ?>_<?= $keyS ?>"
                                        style="width: 100%;"></div>
                                    <!-- Repeat Question -->
                                    <?php if ($value_sec->is_repeat_section && $showRepeatSectionButton) {
                                        $repeat_label = !empty($value_sec->is_repeat_label) ? $value_sec->is_repeat_label : 'Repeat Section';
                                    ?>
                                        <div class="row col-md-12 ml-0">
                                            <button type="button" class="btn default btn-repeat-section process_termination_class"
                                                onclick="return repeatSection(this,<?= $value_sec->fvf_section_id; ?>,'<?= $other_data->fvf_main_form_id; ?>','<?= $keyS ?>')"><i
                                                    class="fa fa-plus mr-2"></i><?= $repeat_label ?></button> <span
                                                class="mt-2">
                                                <span
                                                    class="repeatCountNumberBtn<?= $value_sec->fvf_section_id; ?> repeatCountBtn"><?= ($repeatSectionCounter) ?></span></span>
                                        </div>
                                    <?php
                                    }
                                    ?>

                                    <?php
                                    // @mitesh07052025#FeatureAuditEdit - Close section Loop Div based on flow context
                                    // $should_close_div =
                                    //     ($is_draft_audit && $sectionLoop == $totalSections) ||
                                    //     ($is_clone_icon && (!$isDifferentSection )) ||
                                    //     (!$is_draft_audit && !$is_clone_icon);
                                    $should_close_div = 1;

                                    if ($should_close_div):
                                    ?>
                                    </div>
                                    <!-- Section Div End -->

                                <?php endif; ?>
                                <!-- /.Section Loop Div -->

                            <?php
                            } // Section for loop ends

                            #Singnature
                            if ($is_signature == 1 && !$fvf_main_audit_id) { ?>
                                <div class="col-md-8 row">
                                    <label class="col-form-label">Signature</label>
                                    <div class="m-signature-pad col-md-12 p-0">
                                        <div class="m-signature-pad--body">
                                            <canvas id="signature-pad" class="signature-pad" width="700"
                                                height="250"></canvas>
                                            <input type="hidden" name="auditor_signature" id="auditor_signature" value="">
                                        </div>
                                        <button type="button" class="btn" id="clear_signature"
                                            style="float: right;">Clear</button>
                                    </div>
                                </div>
                            <?php } #Signature End 
                            ?>
                        </div>
                        <!-- /.Section Main Div Start -->

                        <!-- Section Footer Div -->
                        <?php if ($other_data && !$other_data->is_hide_submit_btn) { ?>
                            <div class="m-portlet__foot m-portlet__foot--fit" style="margin-top: 2%;">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12 pl-0 pr-0">
                                            <?php if(!$is_open_url) { ?>
                                                <!-- <button type="button" class="btn m-btn--pill btn-lg m-btn m-btn--custom btn-primary mb-2 hide-on-mobile btn-custom-dg" id="btnPreview" >Preview</button> -->
                                                <?php
                                                if($showPreviewButton)
                                                { //@mitesh@09042026#preview-all-sections
                                                ?>
                                                    <button type="button" class="btn m-btn--pill btn-lg m-btn m-btn--custom btn-primary mb-2 hide-on-mobile btn-custom-dg" id="btnPreviewAll" >Preview</button>
                                                <?php 
                                                } 
                                                ?>
                                            <?php } ?>
                                            <?php
                                            if ($show_save_as_draft) { //@mitesh-saveasdraft
                                            ?>
                                                <button type="button" class="btn m-btn--pill btn-custom-dg btn-lg m-btn m-btn--custom mb-2"
                                                    id="draftBtn"><?=$save_as_draft_button_label?></button>
                                            <?php
                                            }
                                            ?>
                                            <button type="Submit" class="btn m-btn--pill btn-custom-dg btn-success btn-lg m-btn m-btn--custom mb-2" id="submitBtn" onclick="fnCheckRpnValue(event)"><?=$submit_button_label?></button>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                             <span id="timer"></span>
                                            <?php if ($is_secondary) {
                                                $back_url = $previous_url;
                                            } else {
                                                if (!empty($redirect_url)) {
                                                    $back_url = $redirect_url;
                                                } else {
                                                    $back_url = site_url() . 'admin/web/formviaform/main/formlist';
                                                }
                                            }

                                            if (isset($alarm_id) && $alarm_id > 0) {
                                                $back_url = site_url('admin/alarmMail/details/') . $alarm_id;
                                            }

                                            ?>

                                            <?php if($show_cancel_button) { ?>
                                                <a href="<?= $back_url; ?>"
                                                    class="float-right btn m-btn--pill btn-secondary btn-lg m-btn m-btn--custom m-btn--label-accent hide-on-mobile">Cancel</a>
                                            <?php } ?>

                                            <?php
                                            if ($show_clear_btn) {
                                                // @mitesh@05042025#FeatureAuditEdit - Make clear button conditional for audit edit part
                                            ?>
                                                <a href="javascript:void(0)" onclick="clearForm()"
                                                    class="btn float-right m-btn--pill btn-dark btn-lg m-btn m-btn--custom m-btn--label-accent hide-on-mobile mb-2">Clear</a>
                                            <?php
                                            }
                                            ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <!-- /.Section Footer Div -->

                    </div>

                    <!-- /.m-portlet__body -->

                </form>
                <!-- /.Audit Form End -->

            </div>
            <!-- /.form_data div -->

        </div>
        <!-- /.Col 1 -->

    </div>
    <!-- /.Row 1 -->
</div>
<!-- /.m-content -->

<!-- Modals HTML -->

<!-- Question info view model -->
<?php
$this->load->view('form_via_form/webaudit/main/v3/modals');
?>
<!-- /.Modals HTML -->

<?php $this->load->view("layout/footer"); ?>
<script>
    //@mitesh@28092026#previewModalAfterJquery - Bind after footer jQuery; inline $ in modals.php ran before jquery and threw "$ is not defined"
    $(document).on('shown.bs.modal', '#previewModal', function () {
        $('.modal-backdrop').last().addClass('preview-modal-backdrop');
    });
    $(document).on('hidden.bs.modal', '#previewModal', function () {
        $('.modal-backdrop.preview-modal-backdrop').removeClass('preview-modal-backdrop');
    });
</script>
<?php $this->load->view("layout/image_preview"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.css">
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.js"></script>
<script type="text/javascript" src="<?= site_url(); ?>assets/js/signaturepad/signature_pad.min.js"></script>
<script>
    var repeatSectionCount = {}; //For repeat section count for individial section - section id wise
    var isDraftClicked = false; //To identify if Save as draft button is clicked or not
    var form_id = "<?= $fvf_main_form_id; ?>";
    var numberid = <?= $question_count_total + 1 ?>; //As count starts from zero so add plus 1 to match total question counts
    var totalScoreAr = [];
    var totalScoreGivenAr = [];
    var sliderInteracted = {};
    //@kiran@14-6-2023&&23102023 Dynamic caluculation of Scoring and Radio type
    var totalScoreSum = 0;
    var minValue;
    var maxValue;
    var avgValue;
    var is_min_max_sku = <?= $other_data ? $other_data->is_min_max_sku : '""' ?>;
    var is_min_max_avg = <?= $other_data ? $other_data->is_min_max_avg : '""' ?>;
    var isOpenUrl = '<?= $is_open_url ? 1 : 0 ?>';
    var is_error = 0;
    var validationFields; //@mitesh@16012025 - #Answer_Formula
    //@mitesh@09012025 #isDefaultAnsAccept
    var isDefaultAnsAccept = "<?= $other_data->is_defaultans_accept == 1 ? true : false ?>";
    //@mitesh@22062026 - Audit edit drilldown autofill fix: Added isAuditEditMode from PHP is_audit_edit; audit edit loads saved child answers into data-drilldownanswer so existing autofill check (!drilldownanswer) skipped first-option select on parent dropdown change
    var isAuditEditMode = <?= !empty($is_audit_edit) ? '1' : '0' ?>;
    //@mitesh@22062026#DraftDrilldownAutofill - Same drilldown autofill-on-parent-change as audit edit when reopening a saved draft (is_draft_audit)
    var isDraftCallMode = <?= !empty($is_draft_audit) ? '1' : '0' ?>;
    var isRepeatSectionCall = false; //@mitesh@07042025#PreventAutoSelectionInRepeatSection
    var formChanged = false;

    //@mitesh@17092025 = On click of enter in bluetooth input focus should move to next bluetooth input
    $('input.bluetooth','input[type=number]').on('keydown', function(event) {
        if (event.key === 'Enter') {
            // Prevent the default action (e.g., form submission)
            event.preventDefault();
            // Get the current index of the input in the collection
            var currentIndex = $('input.bluetooth').index(this);
            // Find the next input in the collection
            var nextInput = $('input.bluetooth').eq(currentIndex + 1);
            // If the next input exists, focus it
            if (nextInput.length) {
                nextInput.focus();
            } else {
                // If there is no next input, you can loop back to the first one or do nothing
                $('input.bluetooth').first().focus();
            }
        }
    });

    calculateTotalScore();

    function calculateTotalScore() { //@kiran@23102023
        const processedQuestionIds = {};
        let totalSum = 0;

        document.querySelectorAll('.preview-tag-meta[question-unique-id]').forEach(function(element) {
            const questionUniqueId = element.getAttribute('question-unique-id');
            if (!questionUniqueId || processedQuestionIds[questionUniqueId]) {
                return;
            }
            processedQuestionIds[questionUniqueId] = true;

            if (isQuestionNAMarked(questionUniqueId)) {
                return;
            }

            const $meta = $(element);
            const $questionItem = $meta.closest('[class*="question_item_"]');
            const fieldType = ($meta.attr('data-field-type') || '').trim();
            let maxScore = parseFloat($meta.attr('data-max-score'));

            if (fieldType === 'Scoring') {
                const sliderMax = parseFloat($questionItem.find('.range_slider').attr('data-slider-max'));
                if (!isNaN(sliderMax) && sliderMax > 0) {
                    maxScore = sliderMax;
                }
            } else if (fieldType === 'Dropdown') {
                const dropdownMax = parseFloat($questionItem.find('select[maxqnum]').attr('maxqnum'));
                if (!isNaN(dropdownMax) && dropdownMax > 0) {
                    maxScore = dropdownMax;
                }
            } else if (fieldType === 'Radio') {
                const radioMax = parseFloat($questionItem.find('input[type="radio"][maxqnum]').first().attr('maxqnum'));
                if (!isNaN(radioMax) && radioMax > 0) {
                    maxScore = radioMax;
                }
            }

            if (!isNaN(maxScore) && maxScore > 0) {
                totalSum += maxScore;
            }
        });

        totalScoreSum = totalSum;
        calculateTotalScoreValue();
    }

    //Common select2 binding -- DynamicSelect_0 == First section //
    <?php
    for ($sCount = 0; $sCount < $totalSections; $sCount++) {
    ?>
        $('.DynamicSelect_' + <?= $sCount ?>).select2({
            placeholder: "Select Value",
            width:'style',
            templateResult: auditDynamicSelectLabel,
            templateSelection: auditDynamicSelectLabel
        });
    <?php
    }
    ?>

    function autoResize(thiselement, question_id, cloneId = "0",questionCounter = '0') { //#Pending - for testing
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        thiselement.style.height = 'auto'; // Reset the height to auto
        thiselement.style.height = thiselement.scrollHeight + 'px'; // Set the height based on the content
        var thisNc = $('.ncmarked_' + questionSelector);
        var ncValue = $('#is_nc_marked_id_' + questionSelector).val();
        if (ncValue == 1) {
            markAsNCchecked(thisNc, question_id, cloneId, questionCounter);
        }
    }

    function convertText(textarea, conversionType = '') {
        if (conversionType) {
            let text = textarea.value;
            let convertedText;
            switch (conversionType) {
                case 'toLowerCase':
                    convertedText = text.toLowerCase();
                    break;
                case 'toUpperCase':
                    convertedText = text.toUpperCase();
                    break;
                case 'toTitleCase':
                    convertedText = text.replace(/\w\S*/g, function(txt) {
                        return txt.charAt(0).toUpperCase() + txt
                            .substr(1).toLowerCase();
                    });
                    break;
                default:
                    convertedText = text;
            }
            textarea.value = convertedText;
        }
    }

    function answerRemarkClicked(thiselement, question_id, cloneId = "0",questionCounter = '0') { //#AnswerRemark
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var remarkRequired = $(".answer_remark_add_" + questionSelector).attr('data-remark');
        if (remarkRequired == 0) {
            $("#answer_remark_div_" + questionSelector).toggle();
            $(".answer_remark_add_" + questionSelector).toggleClass("active-icon");
        }
    }

    //To clear Answer Remark
    function clearRemark(question_id, cloneId = '0',questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        let selector = 'answer_remark_field_' + questionSelector;
        $('textarea#' + selector).val('');
        $('#clear_remark' + questionSelector).hide(); //Hide clear button after cleared the input
    }

    //To hide show clear button below remark field
    function showClearButton(thiselement, selector) {
        if ($(thiselement).val()) {
            $("#" + selector).show();
        } else {
            $("#" + selector).hide();
        }
    }

    function repeatSection(thiselement, section_id, form_id, section_repeat_no = 0) {
        if (!repeatSectionCount[section_id]) { //if no object for same saction id found then initialize it with 1
            // repeatSectionCount[section_id] = 1;
            repeatSectionCount[section_id] = $(`input[name='fvf_section_name[${section_id}]']`).length;//@mitesh@01082025#RepeatSectionCounterBug
        }
        let repeatSectionNumber = repeatSectionCount[section_id]; //Pass this value to create repeat secion html - to bind [0-0], [1-0] input name
        var nextRepeatSectionNumber = repeatSectionNumber + 1;
        var questionCounter = '0';

        isRepeatSectionCall = true; //@mitesh@07042025#PreventAutoSelectionInRepeatSection
        $.ajax({
            url: site_url + "admin/web/formviaform/get_question",
            type: "POST",
            beforeSend: function() {
                $("#loading_ajax").show();
            },
            complete: function() {
                $("#loading_ajax").hide();
            },
            data: {
                'form_id': form_id,
                'section_id': section_id,
                'repeat_section_count': nextRepeatSectionNumber,
                'is_open_url': isOpenUrl, //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
                'fvf_main_audit_id': '<?= $fvf_main_audit_id ?>', //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
                'is_clone_icon': '<?= $is_clone_icon ?>', //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
                'is_draft_audit': '0', //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time  @mitesh07052025#FeatureAuditEdit -- Passed 0 manually as it featch previous section's answers
                'linked_mainaudit_id': '<?= $linked_mainaudit_id ?>', //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
                'is_audit_edit': isAuditEditMode //@mitesh@31072026#AuditEditQuestionLevelLock
            },
            dataType: 'json',
            success: function(res) {
                if (res.status) {
                    $('#cloneAppendDiv' + section_id + '_' + section_repeat_no).append(res.view);
                    $('.DynamicSelect_' + nextRepeatSectionNumber).select2({
                        placeholder: "--- Select Value ---",
                        width:'style',
                        templateResult: auditDynamicSelectLabel,
                        templateSelection: auditDynamicSelectLabel
                    });
                    repeatSectionCount[section_id] = repeatSectionCount[section_id] + 1; //increase repeat section count for related section id
                    repeatSectionNumberBinding(section_id);
                    calculateTotalScore();
                    reAssignProcessTerminationCount();//@mitesh@15092025#ProcessTerminationBugFix
                    if ($(".ex5").length) { //Bind slider js only when it exist in UI
                        bindSliderJs();
                    }

                    //@mitesh@10032025#DrillDownWithDifferentSection
                    $(`.drillDown-select-${nextRepeatSectionNumber}-${questionCounter}[data-section-id='${section_id}']`).each(function() {
                        let drillDownQuestionId = $(this).attr('data-drilldownqueid');
                        let parentQuestion = $(".question_" + drillDownQuestionId + "_0_"+questionCounter);
                        if (parentQuestion.length) {
                            let parentQuestionId = parentQuestion.attr("id");
                            let parentSectionId = $("#" + parentQuestionId).attr("data-section-id");
                            let currentSectionId = $(this).attr("data-section-id");
                            if (parentSectionId != currentSectionId) {
                                let fieldType = $("#" + parentQuestionId).attr("data-fieldtype");
                                //alert(fieldType);
                                //alert(parentSectionId + " - " + currentSectionId);
                                if (fieldType == "radio") {
                                    parentQuestion = $(".question_" + drillDownQuestionId + "_0_"+questionCounter+":checked");
                                }
                                
                                getDrillDownSelect("6", drillDownQuestionId, fieldType, null, nextRepeatSectionNumber, questionCounter, parentSectionId, parentQuestion);
                            }
                        }
                    });

                    // start@mitesh07052025#FeatureAuditEdit - Hide delete button if only 1 section left of same section id in repeat
                    let sameSectionCount = $(".section_div_" + section_id).length;
                    if (sameSectionCount > 1) {
                        $(".section_delete_div_" + section_id).show();
                    }
                    // end@mitesh07052025#FeatureAuditEdit - Hide delete button if only 1 section left of same section id in repeat


                    // @mitesh@21072025#FeatureApiAnsTypeExcludeSameOption 
                    $(`.api-select-${nextRepeatSectionNumber}[data-section-id='${section_id}']`).each(function() {
                        var apiQuestionSelector = $(this);
                        var selectedQuestionId = $(this).attr("data-question-id"); //New binded div having api answer type -- on click of repeat section
                        
                        $(".api_answer_type_exclude_option").each(function() {
                            //@mitesh@19062026#RepeatSectionForAPI - Skip current repeat-section dropdown; excluding its own selection was clearing the default before re-select could run
                            if (this === apiQuestionSelector[0]) {
                                return;
                            }
                            var selectedValue = $(this).val(); // Get the selected value from the select tag
                            var question_id = $(this).attr("data-question-id"); // Get question ID from the select tag
                            var selectedOption = $(this).find("option:selected");
                            var answer = selectedOption.text().trim(); // Get selected option text (answer)
                            var option_id = selectedOption.attr("data-optionid"); // Get option ID
                            var excludeSameOption = $(this).attr("data-exclude-same-option"); // if exclude same option == 1 then and then remove the selected option in repeat section

                            //@mitesh@03022026#ApiMultipleSelect
                            if (question_id && option_id && selectedValue && (selectedQuestionId == question_id) && excludeSameOption == 1) {
                                var valuesArr = Array.isArray(selectedValue)
                                    ? selectedValue
                                    : [selectedValue];

                                valuesArr.forEach(function (val) {
                                    apiQuestionSelector.find(`option[value='${val}']`).remove();
                                });
                            }
                        });
                        //@mitesh@19062026#RepeatSectionForAPI - After other sections' values are removed, auto-select first remaining option for isDefaultAnsAccept/isAutoFillAnswer when exclude-same-option is on
                        autoSelectFirstApiOptionIfNeeded(apiQuestionSelector);
                    });

                    markFormAsChanged();
                }
            }
        });
    }

    function repeatSectionNumberBinding(section_id) {
        //this function will bind repeat section count with latest number 1,2,3 etc 
        //while Repeat section button click and delete section button click
        var currentCounter = "<?= $repeatSectionCounter ?>";
        var updatedCounter = currentCounter;
        $(".repeatCountNumber" + section_id).each(function(index) {
            $(this).html(parseInt(currentCounter) + index);
            updatedCounter = parseInt(currentCounter) + index;
        });
        $(".repeatCountNumberBtn" + section_id).html(updatedCounter);

        //@mitesh@27022025#ProcessTermination - Bind dyanmic index number to achive process termination flow 
        $("[class*='is_process_termination_']").each(function(index) {
            const $el = $(this);
            const classesToRemove = $el.attr("class")
                .split(" ")
                .filter(cls => cls.startsWith("is_process_termination_"));

            $el.removeClass(classesToRemove.join(" "));
            $el.addClass("is_process_termination_" + (index + 1));

            //$el.find("select").attr("data-question-sequence", ((index + 2))); //@mitesh@27022025#ProcessTermination - Bind dropdown dyanmic index number

            numberid = (index + 1);
        });
    }

    //@mitesh@28092026#SubSectionDraftDeleteBtn - Same hide rule as FeatureAuditEdit, keyed by the rendered section id (child id for sub-sections)
    function hideSectionDeleteBtnIfSingleCopy(sectionId) {
        if (!sectionId) {
            return 0;
        }
        var sameSectionCount = $(".section_div_" + sectionId).length;
        if (sameSectionCount === 1) {
            $(".section_delete_div_" + sectionId).hide();
        }
        return sameSectionCount;
    }

    function deleteSection(id, thiselement, section_id) {
        Swal.fire({
            title: 'Are you sure you want to remove this section?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove it!',
            cancelButtonText: 'No, cancel!',
            allowOutsideClick: false, // This prevents closing the modal on outside click
        }).then((result) => {
            if (result.isConfirmed) {
                // start@mitesh07052025#FeatureAuditEdit - Get deleted section answer ids to pass in api
                const matchedValues = [];
                let uniqueSectionNumber = $(thiselement).data('unique-section-number');

                let prefix = `fvf_main_ans_id[${section_id}][0-${uniqueSectionNumber}]`;

                $(`input[name^='${prefix}'`).each(function() {
                    matchedValues.push($(this).val());
                });

                // Update the hidden input
                let $deletedInput = $("input[name='deleted_answer_ids']");
                let existingValues = $deletedInput.val();

                // Merge or assign values
                if (existingValues) {
                    let existingArray = existingValues.split(',').filter(Boolean);
                    let mergedArray = existingArray.concat(matchedValues);
                    // Remove duplicates if needed
                    let uniqueArray = [...new Set(mergedArray)];
                    $deletedInput.val(uniqueArray.join(','));
                } else {
                    $deletedInput.val(matchedValues.join(','));
                }

                // end@mitesh07052025#FeatureAuditEdit - Get deleted section answer ids to pass in api

                $(thiselement).closest(id).remove();

                // start@mitesh07052025#FeatureAuditEdit - Hide delete button if only 1 section left of same section id in repeat
                hideSectionDeleteBtnIfSingleCopy(section_id);
                // end@mitesh07052025#FeatureAuditEdit - Hide delete button if only 1 section left of same section id in repeat

                repeatSectionNumberBinding(section_id);
                calculateTotalScore();
                reAssignProcessTerminationCount();//@mitesh@15092025#ProcessTerminationBugFix
            }
        });
    }

    function clearForm() {
        Swal.fire({
            title: 'Are you sure want to clear form?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, clear it!',
            cancelButtonText: 'No!',
            allowOutsideClick: false, // This prevents closing the modal on outside click
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.reload();
            }
        });
    }

    function checkFormValidation(thiselement, range_object, validation_fields = null, cloneId = "0",questionCounter = '0', callFrom = "") {
        if (!thiselement) {
            return false; //@mitesh@10022025
        }
        let question_id = range_object.question_id;
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        // let showRemark = true;
        let showRemark = false; //@mitesh@22122025
        checkNumberRange(thiselement, range_object, cloneId, questionCounter, callFrom, showRemark);
        var fields_array = (validation_fields && validation_fields.trim() !== "") ? JSON.parse(validation_fields) : (validationFields ? JSON.parse(validationFields) : false); //Here validationFields is variable declared inside formviaform_mainform_questions.php file 
        if (!fields_array) {
            return false;
        }

        for (let i = 0; i < fields_array.length; i++) {
            var isAllValueFilled = true;
            for (let key in fields_array[i]) {
                // alert(key);

                let selector = key + "_" + cloneId +"_"+ questionCounter;
                var formula = $("#numberidv_" + selector).attr("esg_answer_formula");
                if (fields_array[i].hasOwnProperty(key)) {
                    const values = fields_array[i][key];
                    values.forEach(function(element) {
                        var fieldInputValue = parseFloat($("#numberidv_" + element + "_" + cloneId+ "_" +questionCounter).val());
                        if (isNaN(fieldInputValue)) {
                            isAllValueFilled = false;
                            $("#numberidv_" + selector).val('');
                        } else {
                            formula = formula.split(element).join(fieldInputValue);
                        }

                    })
                }
                if (isAllValueFilled) {
                    formula = formula.split('{').join('(');
                    formula = formula.split('}').join(')');
                    const rawResult = math.evaluate(formula);
                    const formulaText = cleanFormulaNumber(rawResult);
                    const result = isFinite(Number(formulaText)) ? Number(formulaText) : rawResult;
                    $("#numberidv_" + selector).val(isFinite(Number(formulaText)) ? formulaText : rawResult);
                    var formulaInput = document.getElementById("numberidv_" + selector);
                    if (formulaInput && formulaInput.setCustomValidity) {
                        formulaInput.setCustomValidity('');
                    }

                    // var current_val = $(thisa).val();
                    $("#numberidv_" + selector).attr('style', 'border-color:lightgray !important');

                    //NC trigger if out of range
                    var thisnc = $("#numberidv_" + selector).parent().find('.ncmarked_' + selector);
                    var select_element = $(thisnc).parent().parent();
                    var nc_value = select_element.find('#is_nc_marked_id_' + selector).val();
                    if (nc_value == 1) {
                        markAsNCchecked(thisnc, key, cloneId, questionCounter);
                    }
                    var number_min_range = $("#numberidv_" + selector).attr("number_min_range");
                    var number_max_range = $("#numberidv_" + selector).attr("number_max_range");
                    var is_outrange_nc_enabled = $("#numberidv_" + selector).attr("is_outrange_nc_enabled");
                    var is_remark_outrange = $("#numberidv_" + selector).attr("is_remark_outrange");
                    if (number_max_range >
                        0.0000
                    ) { //@kiran@6052024 - Bug :- In the formula validation, if we don't define range in the number answer type then it's considered as out of range (NC) Question.
                        if (result < number_min_range || result > number_max_range) {
                            $("#numberidv_" + selector).attr('style', 'border-color:red !important');
                            if(is_outrange_nc_enabled == 1)
                            {
                                markAsNCchecked(thisnc, key, cloneId, questionCounter); //NC trigger if out range
                            }
                            if(is_remark_outrange == 1)
                            {
                                //@mitesh@22122025
                                hideShowRemark(true, key, cloneId, questionCounter, callFrom); 
                            }
                        }
                    }
                }
            }

        }
    }

    //Execute on click on NC button
    function markAsNCchecked(thiselement, question_id, cloneId = '0',questionCounter = '0', taskResposiblityId = false, callFrom = "", setNCbuttonActive = null, workFlowData = null) {
        
        $("#loading_ajax").show();

        workFlowData = workFlowData ? (JSON.parse(workFlowData)) : '';
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        let qndiv = $('.question_ans_options_' + questionSelector);
        let ansopdiv = $('.answer_extra_options_' + questionSelector);
        let ncmarkedDiv = $(ansopdiv).find('#nc_marked_div_' + questionSelector);

        let fvf_main_field_id = question_id; //To pass in ajax for action node check #ActionNodeCheck
        let fvf_main_form_id = form_id; //To pass in ajax for action node check #ActionNodeCheck
        let fvf_main_field_option_id = ""; //To pass in ajax for action node check #ActionNodeCheck
        let answer = getAnswerValue(qndiv); //To pass in ajax for action node check #ActionNodeCheck

        let ncButtonSelector = '.ncmarked_' + questionSelector;

        //@kiran@02042026#multiuserResponsiblitykiran
        let departmentSelect = $('#select_task_department_id_'+questionSelector);
        let currentDeptValue = departmentSelect.val();
        if(currentDeptValue == ''){
            $('#select_task_department_id_'+questionSelector).val('');
            $('#select_task_responsibility_id_'+questionSelector).val('');
        }
        //@kiran@02042026
        $('#select_task_department_id_'+questionSelector).trigger('change');
        $('#select_task_responsibility_id_'+questionSelector).trigger('change');

        //Set-color and nc-marked
        if (setNCbuttonActive) {
            //setNCbuttonActive will be true when is_not_ok flag is 1. so in that case Nc will applied
            $(ansopdiv).find(ncButtonSelector).addClass('active-icon');
        } else if (setNCbuttonActive === false) {
            //setNCbuttonActive will be false when is_not_ok flag is 0. so in that case Nc will removed
            $(ansopdiv).find(ncButtonSelector).removeClass('active-icon');
        } else {
            //if this function called normally then it will toggle the active-icon class to change button color with red/normal
            $(ansopdiv).find(ncButtonSelector).toggleClass('active-icon');
        }

        //Get value of hidden input
        let ncmarked_input = $(ansopdiv).find('#is_nc_marked_id_' + questionSelector);
        let ncmarked_value = ncmarked_input.val();
        if ($(ansopdiv).find(ncButtonSelector).hasClass('active-icon')) { //if button has active-icon class then assing hidden input value to 1 else 0
            ncmarked_value = 1;
        } else {
            ncmarked_value = 0;
        }
        ncmarked_input.val(ncmarked_value); //Set hidden input value

        if (!ncmarked_value) { //Not-marked

            //Bind Workflow Hidden Values with ''
            bindWorkFlowHiddenValues(ansopdiv, questionSelector, false);

            if (!taskResposiblityId) {
                ncmarkedDiv.hide();
            }

            $("#loading_ajax").hide();
            
            return false;
        } else {
            ncmarkedDiv.show();
        }

        //Check Action Node - Start #ActionNodeCheck
        let selectedOption = $('.dropdown_' + questionSelector).find(":selected");
        if (selectedOption.attr('idname')) {
            let option_id = selectedOption.attr('idname');
            fvf_main_field_option_id = option_id ? option_id : 0;
        }

        //post data for ajax call #ActionNodeCheck
        let requestData = {
            fvf_main_field_id: fvf_main_field_id,
            fvf_main_form_id: fvf_main_form_id,
            fvf_main_field_option_id: fvf_main_field_option_id,
            answer: answer
        };

        $.ajax({
            url: site_url + 'admin/form_via_form/webaudit/FormViaFormWebController/workflowCheckApi?is_open_url=<?= $is_open_url ?>',
            type: 'POST',
            data: requestData,
            dataType: 'json',
            beforeSend: function() {
                $("#loading_ajax").show();
                $(ncmarkedDiv).find('.action-workflow-div').hide(); //NC Details Div with Action Node Data
                $(ncmarkedDiv).find('.action-div-normal').hide(); // NC Details Div without Action Node Data (When no Action Node data found)
            },
            success: function(response) {
                var is_target_date = $(thiselement).attr('checktarget');
                if (response) {
                    //Action Node details found
                    $(ncmarkedDiv).find('.action-workflow-div').show(); //NC Details Div with Action Node Data

                    //Bind Workflow Hidden Values with response values
                    bindWorkFlowHiddenValues(ansopdiv, questionSelector, response);

                    $('#workflow_userselection_div_' + questionSelector + ' > select').find('option').remove();
                    $('#workflow_userselection_div_' + questionSelector + ' > select').append($("<option></option>").attr("value", '').text("---Select Option---"));

                    //Condition for binding workflow user dropdown
                    if (response.is_user_dropdown == 1) {
                        $(ncmarkedDiv).find('#workflow_userselection_div_' + questionSelector).show(); //Show Workflow user selection

                        //Bind user list came from API
                        if (response.workflow_user_array) {
                            $.each(response.workflow_user_array, function(key, value) {
                                $('#workflow_userselection_div_' + questionSelector + ' > select').append($("<option></option>")
                                    .attr("value", value.user_id).text(value.name));

                                if (workFlowData) { //For Save as Draft - If workflow data found then bind its value
                                    if (workFlowData.workflow_userids) { //Bind action node user id
                                        $('#workflow_userselection_div_' + questionSelector + ' > select').val(workFlowData.workflow_userids).trigger("change");
                                    }

                                    if (workFlowData.task_target_date) { //Bind action node task target date value
                                        $("#workflow_targetselection_div_" + questionSelector + " input").val(workFlowData.task_target_date);
                                    }
                                }
                            });
                        }

                        $(ncmarkedDiv).find('#workflow_usernames_div_' + questionSelector).hide(); //Hide predefined NC user list
                        $(ncmarkedDiv).find('#workflow_usernames_div_' + questionSelector + ' > span').html('');

                    } else {
                        $(ncmarkedDiv).find('#workflow_userselection_div_' + questionSelector).hide(); //Hide Workflow user selection
                        $(ncmarkedDiv).find('#workflow_usernames_div_' + questionSelector).show(); //Show predefined NC user list came from API
                        $(ncmarkedDiv).find('#workflow_usernames_div_' + questionSelector + ' > span').html(response.workflow_user_names);
                    }

                    $(ncmarkedDiv).find('#workflow_targetselection_div_' + questionSelector).hide();

                    //Condition for binding workflow task target date
                    if (response.workflow_target_date) { //if target date found in API then show it else give datepicker to select it
                        $(ncmarkedDiv).find('#workflow_targetdate_div_' + questionSelector).show();
                        $(ncmarkedDiv).find('#workflow_targetdate_div_' + questionSelector + ' > span').html(response.workflow_target_date);

                        $("#loading_ajax").hide(); //@mitesh@01072025
                    } else {
                        $(ncmarkedDiv).find('#workflow_targetdate_div_' + questionSelector).hide();
                        $(ncmarkedDiv).find('#workflow_targetdate_div_' + questionSelector + ' > span').html('');

                        $(ansopdiv).find('#workflow_target_date_' + questionSelector).val('');

                        if (is_target_date == 1) { //Show target date only when its enabled in information tab - Target date show == 1
                            $(ncmarkedDiv).find('#workflow_targetselection_div_' + questionSelector).show();
                        }

                        $("#loading_ajax").hide();//@mitesh@01072025
                    }
                } else {
                    $(ncmarkedDiv).find('.action-div-normal').show(); // NC Details Div without Action Node Data (When no Action Node data found)
                    if (is_target_date == 1) {
                        $("#target_date_div_" + questionSelector).show();
                        $("#target_date_div_" + questionSelector).find(
                            '.m_datepicker_date_targetdate').prop('required', true);

                        $("#loading_ajax").hide();//@mitesh@01072025
                    } else {
                        $("#target_date_div_" + questionSelector).hide();
                        $("#target_date_div_" + questionSelector).find(
                            '.m_datepicker_date_targetdate').prop('required', false);

                        $("#loading_ajax").hide();//@mitesh@01072025
                    }
                }
            },
            error:function(){
                $("#loading_ajax").hide();
            },
            complete:function(){
                // $("#loading_ajax").hide();//@mitesh@01072025
            }
        });
        //Check Action Node - End #ActionNodeCheck
    }

    //#MarkAsImprovement
    function markedAsImprovement(thiselement, question_id, cloneId = '0', questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        let imp_value = $('#is_improvement_id_' + questionSelector).val();

        if (imp_value != 0) {
            $('#is_improvement_id_' + questionSelector).val(0);
            $(".IMarked_" + questionSelector).removeClass("active-icon-green");
        } else {
            $('#is_improvement_id_' + questionSelector).val(1);
            $(".IMarked_" + questionSelector).addClass("active-icon-green");
        }
    }

    //#MarkAsRNC
    function isRNCMarked(thiselement, question_id, cloneId = '0', questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        let rnc_value = $('#is_rnc_id_' + questionSelector).val();
        if (rnc_value != 0) {
            $('#is_rnc_id_' + questionSelector).val(0);
            $(".RNCMarked_" + questionSelector).removeClass("active-icon");
        } else {
            $('#is_rnc_id_' + questionSelector).val(1);
            $(".RNCMarked_" + questionSelector).addClass("active-icon");
        }
    }

    //#MarkAsNA
    function isNAMarked(thiselement, question_id, question_type = '', cloneId = '0',questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        let naValueSelector = $('#is_na_id_' + questionSelector);
        let na_value = naValueSelector.val();
        let ansopdiv = $(".answer_extra_options_" + questionSelector);

        //@mitesh@10022026#HideErrorLabelWhenClickOnNA
        let questionType = $(".question_"+questionSelector).attr('type');
        if(questionType == "text" || questionType == "email")
        {
            // find nearest question div and hide all error labels inside it
            $(thiselement)
                .closest('.question-div')
                .find('label.error')
                .hide();

            // also remove error class from inputs
            $(thiselement)
                .closest('.question-div')
                .find('.error')
                .removeClass('error');
        }
        else if(questionType == "radio")
        {
            $("#radio-button-error"+questionSelector).hide();
        }
        //end@mitesh@10022026#HideErrorLabelWhenClickOnNA

        if (na_value != 0) {
            naValueSelector.val(0);
            $(".NAMarked_" + questionSelector).removeClass("active-icon");

            $(".question_div_" + questionSelector).css("background", "none").css("pointer-events", "all");

            $(".question_div_" + questionSelector).find("[data-custom-validation]").each(function() {
                $(this).attr("required", true); // add the 'required' attribute
                $(this).removeAttr("data-custom-validation"); // remove custom validation attribute
                $(this).css("pointer-events", "all"); // Allow pointer event - i.e allow input //@mitesh@26052025
            });

            //@mitesh@24022026#NotAuditedButton
            $(".NotAuditedMarked_" + questionSelector).css('pointer-events', 'all');

            // $('#dropdownAnswerType_' + questionSelector).prop('disabled', false);
            // $('#drillDownAnswertype_' + questionSelector).prop('disabled', false);
            $('.dropdown_' + questionSelector).prop('disabled', false); //All dropdown has same class so no need to specify each select input class here

            let remarkCheck = $(".answer_remark_add_" + questionSelector).attr("data-remark");
            $("#answer_file_ma_"+questionSelector).attr("required",true);//@mitesh@24112025#NA_In_MultipleImageAnswerType
            hideShowRemark(remarkCheck, question_id, cloneId, questionCounter, ''); //When is_remark_mandatory == 1 then this will auto select Remark button and open the remark text box. else work as it is
            calculateTotalScore();
        } else {

            naValueSelector.val(1);
            $(".NAMarked_" + questionSelector).addClass("active-icon");
            $(".question_" + questionSelector).val(""); //Add this common class to each input,textarea so that its value will be blank on click of NA
            $(".cameraImagePreview_" + questionSelector).html(""); //Clear Camera image previews
            $(".imagepreviewdiv_" + questionSelector).attr("src", "").hide(); //Clear Uploaded image via file select previews
            $(".view_attachment_" + questionSelector).hide(); //Hide answer attachment if uploaded previously
            $("#preview_attachment_" + questionSelector).attr("href", "").hide();
            closeCamera(question_id, cloneId, 'MultipleImage'); //Close the camera if its open
            closeCamera(question_id, cloneId, 'image_attachment'); //Close the camera if its open

            //@mitesh@24112025#NA_In_MultipleImageAnswerType
            $(".imagepreviewdiv_ma_"+questionSelector).html("");
            $(".attachment_preview_"+questionSelector).html("");
            $("#answer_file_ma_"+questionSelector).val("").attr("data-multi_imageupload_limit",parseInt($("#answer_file_ma_"+questionSelector).attr("data-max_upload_limit")));
            //end@mitesh@24112025#NA_In_MultipleImageAnswerType

            /*Disable all other options */
            $(".question_div_" + questionSelector).css("background", "whitesmoke").css("pointer-events", "none");
            $(".question_div_" + questionSelector + ' .infoIcon').css("pointer-events", "all"); //Even after clicked on NA user can still get question info upon clicking on it

            // Clear Dropdown Values
            // $('#dropdownAnswerType_' + questionSelector).prop('disabled', true);
            // $('#dropdownAnswerType_' + questionSelector).val('').trigger('change');
            // $('#drillDownAnswertype_' + questionSelector).prop('disabled', true);
            // $('#drillDownAnswertype_' + questionSelector).val('').trigger('change');

            $(".dropdown_" + questionSelector).prop('disabled', true); //All dropdown has same class so no need to specify each select input class here
            $(".dropdown_" + questionSelector).val('').trigger('change'); //All dropdown has same class so no need to specify each select input class here

            //Clear External API response html
            $(".external_apidata_" + questionSelector).html("");

            $(".question_div_" + questionSelector).find("[required]").each(function() {
                $(this).removeAttr("required"); // remove the 'required' attribute
                $(this).attr("data-custom-validation", "true"); // add a custom validation attribute to identify that from which input required has been removed so its easy to add required again
                $(this).css("pointer-events", "none"); // DisAllow pointer event - i.e do not allow input //@mitesh@26052025
            });

            if (question_type) {
                //@mitesh@28062024 - on click of NA clear the drill down selected value and options
                getDrillDownSelect("3", question_id, question_type.toLowerCase(), null, cloneId, questionCounter);
            }

            $(thiselement).css('pointer-events', 'all'); //So that NA button can clickable in question div
            $(".question_info_" + questionSelector).css('pointer-events', 'all'); //So that Question Info button can clickable in question div

            $(".icon_flag_" + questionSelector).removeClass('active-icon').removeClass('active-icon-green'); //UnMark all flags 

            //@mitesh@24022026#NotAuditedButton
            $(".NotAuditedMarked_" + questionSelector).removeClass('active-icon').removeClass('active-icon-green').css('pointer-events', 'none'); //UnMark all flags 

            //Bind Workflow Hidden Values with ''
            bindWorkFlowHiddenValues(ansopdiv, questionSelector, false);
            $(".hidden_flag_" + questionSelector).val(''); //Remove the values of hidden flag (i.e NC, RNC, Improvement)
            $("#nc_marked_div_" + questionSelector).hide();
            $("#nc_marked_div_" + questionSelector).find('input, textarea').val('');
            $("#nc_marked_div_" + questionSelector).find('select').val('').trigger('change'); //To make select value empty and remove select2 selected option
            $("#answer_remark_div_" + questionSelector).hide();
            clearRemark(question_id, cloneId); //Clear the remark if any

            //Uncheck checkboxes
            $('.chk_que_' + questionSelector + ',.radioid_' + questionSelector).prop("checked", false);

            //Clear Number input
            $(".add_more_" + questionSelector + "_1").remove(); //Remove all other number input expect first input
            $(".number_input_" + questionSelector + "_0").val(""); //First input value set as blank

            //Remove applied style if any
            $('.radio_view_button_' + questionSelector).removeAttr('style'); //Clear the radio background if any
            $('#select2-dropdownAnswerType_' + questionSelector + '-container').removeAttr('style');
            $("#numberidv_" + questionSelector).attr('style', 'border-color:lightgray !important');

            //Range Slider
            // if ($("#vrange_slider_" + questionSelector).length) {
            //     var minval = $('#vrange_slider_' + questionSelector).data('slider').min;
            //     $('#vrange_slider_' + questionSelector).slider('setValue', minval);
            //     $('#vrange_slider_' + questionSelector).removeClass('slide_changed');
            //     $('#vrange_slider_' + questionSelector).trigger('slideStart');
            //     rangeslidervalue();
            // }
            //@kiran@11062026#nascoringreset - On NA, reset Scoring slider to 0 (not answered), same as section Mark All NA
            if ($("#vrange_slider_" + questionSelector).length) {
                var sliderElem = $('#vrange_slider_' + questionSelector);
                sliderElem.slider('setValue', 0);
                sliderElem.val("");
                sliderElem.removeClass('slide_changed');
            }
            clearQuestionScoreFromTotal(questionSelector);
            $(".checkboxquestionvalue_"+questionSelector).val('');//Clear the checkbox values if any set in hidden
            $(".number_input_field_" + question_id + "_" + cloneId).val("");
        }
    }

    //@mitesh@24022026#NotAuditedButton
    function isNotAuditedMarked(thiselement, question_id, question_type = '', cloneId = '0',questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        let notAuditedValueSelector = $('#is_not_audited_id_' + questionSelector);
        let not_audited_value = notAuditedValueSelector.val();
        let ansopdiv = $(".answer_extra_options_" + questionSelector);

        //@mitesh@10022026#HideErrorLabelWhenClickOnNA
        let questionType = $(".question_"+questionSelector).attr('type');
        if(questionType == "text" || questionType == "email")
        {
            // find nearest question div and hide all error labels inside it
            $(thiselement)
                .closest('.question-div')
                .find('label.error')
                .hide();

            // also remove error class from inputs
            $(thiselement)
                .closest('.question-div')
                .find('.error')
                .removeClass('error');
        }
        else if(questionType == "radio")
        {
            $("#radio-button-error"+questionSelector).hide();
        }
        //end@mitesh@10022026#HideErrorLabelWhenClickOnNA

        if (not_audited_value != 0) {
            notAuditedValueSelector.val(0);
            $(".NotAuditedMarked_" + questionSelector).removeClass("active-icon");

            $(".question_div_" + questionSelector).css("background", "none").css("pointer-events", "all");

            $(".question_div_" + questionSelector).find("[data-custom-validation]").each(function() {
                $(this).attr("required", true); // add the 'required' attribute
                $(this).removeAttr("data-custom-validation"); // remove custom validation attribute
                $(this).css("pointer-events", "all"); // Allow pointer event - i.e allow input //@mitesh@26052025
            });

            $(".NAMarked_" + questionSelector).css('pointer-events', 'all');

            // $('#dropdownAnswerType_' + questionSelector).prop('disabled', false);
            // $('#drillDownAnswertype_' + questionSelector).prop('disabled', false);
            $('.dropdown_' + questionSelector).prop('disabled', false); //All dropdown has same class so no need to specify each select input class here

            $("#answer_file_ma_"+questionSelector).attr("required",true);//@mitesh@24112025#NA_In_MultipleImageAnswerType
            
            // let remarkCheck = $(".answer_remark_add_" + questionSelector).attr("data-remark");
            // hideShowRemark(remarkCheck, question_id, cloneId, questionCounter, ''); //When is_remark_mandatory == 1 then this will auto select Remark button and open the remark text box. else work as it is
            hideShowRemark(false, question_id, cloneId, questionCounter, 'NotAuditedMarked',0); //When is_remark_mandatory == 1 then this will auto select Remark button and open the remark text box. else work as it is
        } else {

            notAuditedValueSelector.val(1);
            $(".NotAuditedMarked_" + questionSelector).addClass("active-icon");
            $(".question_" + questionSelector).val(""); //Add this common class to each input,textarea so that its value will be blank on click of NA
            $(".cameraImagePreview_" + questionSelector).html(""); //Clear Camera image previews
            $(".imagepreviewdiv_" + questionSelector).attr("src", "").hide(); //Clear Uploaded image via file select previews
            $(".view_attachment_" + questionSelector).hide(); //Hide answer attachment if uploaded previously
            $("#preview_attachment_" + questionSelector).attr("href", "").hide();
            closeCamera(question_id, cloneId, 'MultipleImage'); //Close the camera if its open
            closeCamera(question_id, cloneId, 'image_attachment'); //Close the camera if its open

            //@mitesh@24112025#NA_In_MultipleImageAnswerType
            $(".imagepreviewdiv_ma_"+questionSelector).html("");
            $(".attachment_preview_"+questionSelector).html("");
            $("#answer_file_ma_"+questionSelector).val("").attr("data-multi_imageupload_limit",parseInt($("#answer_file_ma_"+questionSelector).attr("data-max_upload_limit")));
            //end@mitesh@24112025#NA_In_MultipleImageAnswerType

            /*Disable all other options */
            $(".question_div_" + questionSelector).css("background", "whitesmoke").css("pointer-events", "none");
            $(".question_div_" + questionSelector + ' .infoIcon').css("pointer-events", "all"); //Even after clicked on NA user can still get question info upon clicking on it

            // Clear Dropdown Values
            // $('#dropdownAnswerType_' + questionSelector).prop('disabled', true);
            // $('#dropdownAnswerType_' + questionSelector).val('').trigger('change');
            // $('#drillDownAnswertype_' + questionSelector).prop('disabled', true);
            // $('#drillDownAnswertype_' + questionSelector).val('').trigger('change');

            $(".dropdown_" + questionSelector).prop('disabled', true); //All dropdown has same class so no need to specify each select input class here
            $(".dropdown_" + questionSelector).val('').trigger('change'); //All dropdown has same class so no need to specify each select input class here

            //Clear External API response html
            $(".external_apidata_" + questionSelector).html("");

            $(".question_div_" + questionSelector).find("[required]").each(function() {
                $(this).removeAttr("required"); // remove the 'required' attribute
                $(this).attr("data-custom-validation", "true"); // add a custom validation attribute to identify that from which input required has been removed so its easy to add required again
                $(this).css("pointer-events", "none"); // DisAllow pointer event - i.e do not allow input //@mitesh@26052025
            });

            if (question_type) {
                //@mitesh@28062024 - on click of NA clear the drill down selected value and options
                getDrillDownSelect("3", question_id, question_type.toLowerCase(), null, cloneId, questionCounter);
            }

            $(thiselement).css('pointer-events', 'all'); //So that NA button can clickable in question div
            $(".question_info_" + questionSelector).css('pointer-events', 'all'); //So that Question Info button can clickable in question div

            $(".icon_flag_" + questionSelector).removeClass('active-icon').removeClass('active-icon-green'); //UnMark all flags 
            $(".NAMarked_" + questionSelector).removeClass('active-icon').removeClass('active-icon-green').css('pointer-events', 'none'); //UnMark all flags

            //Bind Workflow Hidden Values with ''
            bindWorkFlowHiddenValues(ansopdiv, questionSelector, false);
            $(".hidden_flag_" + questionSelector).val(''); //Remove the values of hidden flag (i.e NC, RNC, Improvement)
            $("#nc_marked_div_" + questionSelector).hide();
            $("#nc_marked_div_" + questionSelector).find('input, textarea').val('');
            $("#nc_marked_div_" + questionSelector).find('select').val('').trigger('change'); //To make select value empty and remove select2 selected option
            $("#answer_remark_div_" + questionSelector).hide();
            //clearRemark(question_id, cloneId); //Clear the remark if any

            //Uncheck checkboxes
            $('.chk_que_' + questionSelector + ',.radioid_' + questionSelector).prop("checked", false);

            //Clear Number input
            $(".add_more_" + questionSelector + "_1").remove(); //Remove all other number input expect first input
            $(".number_input_" + questionSelector + "_0").val(""); //First input value set as blank

            //Remove applied style if any
            $('.radio_view_button_' + questionSelector).removeAttr('style'); //Clear the radio background if any
            $('#select2-dropdownAnswerType_' + questionSelector + '-container').removeAttr('style');
            $("#numberidv_" + questionSelector).attr('style', 'border-color:lightgray !important');

            //Range Slider
            // if ($("#vrange_slider_" + questionSelector).length) {
            //     var minval = $('#vrange_slider_' + questionSelector).data('slider').min;
            //     $('#vrange_slider_' + questionSelector).slider('setValue', minval);
            //     $('#vrange_slider_' + questionSelector).removeClass('slide_changed');
            //     $('#vrange_slider_' + questionSelector).trigger('slideStart');
            //     rangeslidervalue();
            // }
            //@kiran@11062026#nascoringreset - On Not Audited, reset Scoring slider to 0 (not answered)
            if ($("#vrange_slider_" + questionSelector).length) {
                var sliderElem = $('#vrange_slider_' + questionSelector);
                sliderElem.slider('setValue', 0);
                sliderElem.val("");
                sliderElem.removeClass('slide_changed');
            }
            clearQuestionScoreFromTotal(questionSelector);

            $(".checkboxquestionvalue_"+questionSelector).val('');//Clear the checkbox values if any set in hidden
            $("#fvf_main_field_option_value_"+questionSelector).val('');//Clear the checkbox option values if any set in hidden
            $("#fvf_main_field_option_id_"+questionSelector).val('');//Clear the checkbox option id if any set in hidden

            $(".number_input_field_" + question_id + "_" + cloneId).val("");
            let remarkCheck = true;
            hideShowRemark(remarkCheck, question_id, cloneId, questionCounter, 'NotAuditedMarked',1);
        }
    }

    //Function for Binding Workflow Hidden Values
    function bindWorkFlowHiddenValues(ansopdiv, questionSelector, response = false) {
        $(ansopdiv).find('#workflow_userids_' + questionSelector).val(response ? response.workflow_userids : '');
        $(ansopdiv).find('#workflow_type_' + questionSelector).val(response ? response.workflow_type : '');
        $(ansopdiv).find('#workflow_target_date_' + questionSelector).val(response ? response.workflow_target_date : '');
        $(ansopdiv).find("#workflow_ncform_id_" + questionSelector).val(response ? response.workflow_ncform_id : '');
    }

    function getAnswerValue(qndiv) {
        let answerInputs = qndiv.find('[name]');
        let matchingAnswerInputs = answerInputs.filter(function() {
            return $(this).attr('name').indexOf('answer') !== -1;
        });
        let answerValue;
        if (matchingAnswerInputs.length > 0) {
            let firstInput = matchingAnswerInputs.eq(0);
            if (firstInput.is(':checkbox')) {
                answerValue = matchingAnswerInputs.filter(':checked').map(function() {
                    return this.value;
                }).get().join(', ');
            } else if (firstInput.is(':radio')) {
                answerValue = matchingAnswerInputs.filter(':checked').val();
            } else {
                answerValue = firstInput.val();
            }
        }
        return answerValue;
    }

    function cloneNumberValue(thiselement = null, numberValueAr) { //To Add More number values
        numberValueAr = JSON.parse(numberValueAr);
        $.ajax({
            url: site_url + "admin/web/formviaform/get_number_html",
            type: "POST",
            data: numberValueAr,
            dataType: 'json',
            success: function(res) {
                if (res.status) {
                    $(".number_value_" + numberValueAr.fvf_main_field_id + "_" + numberValueAr.uniqueSectionCount+"_"+numberValueAr.uniqueQuestionCount).append(res.view);
                }
            }
        });
    }

    function materialSelected(thiselement, type, id, cloneId = "0", questionCounter = '0') {
        $(thiselement).parent().find("#materialqtyDiv" + type + id + "_" + cloneId + "_" + questionCounter).show();
        $(thiselement).parent().find("#materialQtyLabel" + type + id + "_" + cloneId + "_" + questionCounter).text("");
        if (type == 'Main') {
            getOptionId(thiselement, id, 'selected', 'data-id', cloneId, questionCounter);
        }
    }

    function fetchMaterialQty(thiselement, type, id, cloneId = "0", questionCounter = '0') { //#Pending = Need to test it
        var material_id = $("#materialAnswerType" + type + id + "_" + cloneId + "_" + questionCounter).find(":selected").attr("data-id");
        if (material_id) {
            $.ajax({
                url: site_url + "admin/web/formviaform/findmaterialqty?is_open_url=<?= $is_open_url ?>",
                type: "GET",
                data: {
                    material_id: material_id
                },
                success: function(res) {
                    $(thiselement).parent().find("#materialQtyLabel" + type + id + "_" + cloneId+ "_" + questionCounter).text(res);
                }
            });
        }
    }

    /*
    ** Commented by @mitesh@03092025 As it is duplicate function
    function fetchExternalApiData(thisa, question_id, cloneId, questionCounter) {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        let answer = $(`#externalApiAnswer_${questionSelector}`).val();
        if (!answer) {
            return false;
        }
        $.ajax({
            url: site_url + "admin/form_via_form/webaudit/FormViaFormWebController/getExternalApiData",
            type: "GET",
            data: {
                question_id: question_id,
                answer: answer
            },
            success: function(res) {
                let dataview_div = $(`.external_apidata_${questionSelector}`);
                var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
                if (!res) {
                    dataview_div.html('There is some issue from API end. Please try again.');
                } else {
                    res.forEach(function(value, index) {
                        for (var key in value) {
                            htmlappend += "<p><strong>" + key + "</strong> : " + value[key] + "</p>";
                        }
                        htmlappend += "<hr>";
                    });
                }
                htmlappend += "</div>";
                dataview_div.html(htmlappend);
            }
        });
    }
    */

    function removeNumberInput(thiselement) { //To mangae remove btn of number values (After add more)
        $(thiselement).closest('div.number_value_add_more').remove();
    }

    function checkboxChecked(thiselement, question_id, cloneId = "0", questionCounter = "0", callFrom = "") {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;

        var data = $('.chk_que_' + questionSelector + ':checked').map(function() {
            return this.value;
        }).get().join(',');

        getOptionId(thiselement, question_id, 'checked', 'idname', cloneId, questionCounter);

        var remarkCheck = false;
        remarkCheck = $('.chk_que_' + questionSelector + ':checked').toArray().some(function(checkbox) {
            return $(checkbox).attr("remarkcheck") == 1;
        });

        hideShowRemark(remarkCheck, question_id, cloneId, questionCounter, callFrom);

        //@mitesh@11082026#AttachmentAtOptionLevel - Show attachment if any checked checkbox option has attachment required (same pattern as remark)
        var attachmentCheck = $('.chk_que_' + questionSelector + ':checked').toArray().some(function(checkbox) {
            return $(checkbox).attr("attachmentcheck") == 1;
        });
        hideShowAttachment(attachmentCheck, question_id, cloneId, questionCounter, callFrom);

        $(".checkboxquestionvalue_" + questionSelector).val(data);
    }

    function drpdownOptionSelected(thiselement, question_id, questionSeqId = '', isAnswerRemarkRequired = '', remakrValue = '', callFrom = "", cloneId = "0", questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var selectedDropdown = $("#dropdownAnswerType_" + questionSelector);
        var currentSectionId = $(thiselement).attr("data-section-id"); //@mitesh@10032025#DrillDownWithDifferentSection
        getDrillDownSelect("1", question_id, 'dropdown', thiselement, cloneId, questionCounter, currentSectionId); //@mitesh@10032025#DrillDownWithDifferentSection

        //@mitesh@02072024-get hidden question=>if selected option has value is_parent_question == 1 then call api to get hidden question
        var isParentQuestion = selectedDropdown.find('option:selected').data('is-parent-question');
        var fvfAnswerId = selectedDropdown.find('option:selected').data('fvf-answer-id');
        var selectedOptionId = selectedDropdown.find('option:selected').data('optionid');
        var sectionId = selectedDropdown.data('section-id');
        getHiddenQuestions(isParentQuestion, question_id, selectedOptionId, sectionId, fvfAnswerId, cloneId, questionCounter);
        //@end@mitesh@02072024-get hidden question

        var thisNc = $(".ncmarked_" + questionSelector);
        var ncValue = $("#is_nc_marked_id_" + questionSelector).val();
        var isNotOkFlag = selectedDropdown.find('option:selected').attr("rel");

        if ((ncValue == 1 || isNotOkFlag == 1) && callFrom == "") { //here callFrom != "" when it called during draft time -- onload and blank when called intrernally via js
            let setNCbuttonActive = isNotOkFlag == 1 ? true : false;
            markAsNCchecked(thisNc, question_id, cloneId, questionCounter, false, "B", setNCbuttonActive);
        } else if ((isNotOkFlag == 1) && callFrom == "onload") { //#Pending - Testing required
            let setNCbuttonActive = isNotOkFlag == 1 ? true : false;
            markAsNCchecked(thisNc, question_id, cloneId, questionCounter, false, "B", setNCbuttonActive);
        }

        if (isNotOkFlag != 1) {
            //let setNCbuttonActive = false; //@kiran@02042026#multiuserResponsiblitykiran
            //markAsNCchecked(thisNc, question_id, cloneId, questionCounter, false, "B", setNCbuttonActive); //@kiran@02042026#multiuserResponsiblitykiran
        }

        fetchApiDataHideQuestion(thiselement, question_id, cloneId, questionCounter); // auto fill answer #Pending-KT
        getOptionId(thiselement, question_id, 'selected', 'idname', cloneId, questionCounter);

        var option_data_json = selectedDropdown.find('option:selected').attr('jsonobject');
        var processTerminationExistFlag = selectedDropdown.attr('processTerminationExistFlag'); //@mitesh@09102025#Identify which dropdown has termination exist. if exist then it will check for option level
        if (option_data_json == undefined) {
            option_data_json = '{}';
        }

        var option_data_json = JSON.parse(option_data_json);
        var is_process_termination = option_data_json.is_process_termination;

        questionSeqId = $(thiselement).attr("data-question-sequence"); //@mitesh@27022025#ProcessTermination - get dynamic assigned value of attr data-question-sequence
        questionSeqId = parseInt(questionSeqId);
        
        let totalQuestionInDom = $(".process_termination_class").length;

        if(processTerminationExistFlag == 1)
        {
            if (is_process_termination == 1) {
                terminateProcess(thiselement,questionSeqId,totalQuestionInDom);
            } else {
                revertTerminateProcess(thiselement,questionSeqId,totalQuestionInDom);
            }
        }

        var remarkCheck = option_data_json.is_option_remark_required;
        hideShowRemark(remarkCheck, question_id, cloneId, questionCounter, callFrom);

        //@mitesh@11082026#AttachmentAtOptionLevel - Show/require attachment when selected dropdown option has is_option_attachment_required
        var attachmentCheck = option_data_json.is_option_attachment_required;
        hideShowAttachment(attachmentCheck, question_id, cloneId, questionCounter, callFrom);

        let max_number = parseFloat(selectedDropdown.attr("maxqnum"));
        let scoreradio_value = parseFloat(selectedDropdown.find('option:selected').attr("dropdownvalue"));
        scoreradio_value = !isNaN(scoreradio_value) ? scoreradio_value : 0;
        if (isQuestionNAMarked(questionSelector)) {
            clearQuestionScoreFromTotal(questionSelector);
        } else if (!isNaN(max_number) && !isNaN(scoreradio_value) && max_number > 0) {
            totalScoreGivenAr[question_id + "_" + cloneId + "_" + questionCounter] = scoreradio_value; //@mitesh@29012025 #TotalScroreRepeatSection
            totalScoreAr[question_id + "_" + cloneId + "_" + questionCounter] = max_number; //@mitesh@29012025 #TotalScroreRepeatSection
            calculateTotalScoreValue();
        }
    }

    function terminateProcess(thiselement,questionSeqId,totalQuestionInDom)
    {
        for (var i = (questionSeqId); i < (totalQuestionInDom); i++) {
            let currentIndex = i;
            let $currentSection = $(".process_termination_class[data-process-ternination-count="+currentIndex+"]");

            let nextIndex = i+1;
            let $section = $(".process_termination_class[data-process-ternination-count="+nextIndex+"]");
            
            $currentSection.find(".deleteIcon").css("pointer-events", "none");

            if($section.hasClass("btn-repeat-question"))
            {
                $section.css("pointer-events", "all").attr("disabled", true);
            }  

            if($section.hasClass("btn-repeat-section"))
            {
                $section.css("pointer-events", "all").attr("disabled", true);
            }

            // Disable NA buttons and revert if active
            $section.find('.icon-flag.na-icon.active-icon')
                .css("pointer-events", "none")
                .trigger("click");
            
            //@mitesh@24022026#NotAuditedButton
            $section.find('.icon-flag.not-audited-icon.active-icon')
                .css("pointer-events", "none")
                .trigger("click");

            // Hide validation errors
            $section.find('label.error').hide();

            // Disable and adjust required fields in the current section
            $section.find("[required]").each(function() {
                const $el = $(this);

                // If checkbox, uncheck it
                if ($el.is(':checkbox') || $el.is(':radio')) { //@mitesh@27022025#ProcessTermination
                    if ($el.prop("checked")) //If checkbox is checked then trigger click and uncheck it
                    {
                        $el.trigger("click").prop('checked', false);
                    }
                } else if ($el.is('select')) { //@mitesh@27022025#ProcessTermination
                    if ($el.val()) {
                        $el.val("").trigger("change");
                    }
                } else {
                    $el.val(""); // Clear value for other input types
                }

                $el
                    .removeAttr("required")
                    .attr("data-custom-validation", "true")
                    .css("pointer-events", "none");
            });

            $section.find(".radio-view-button").each(function() { //Radio - View as button - Remove additonally applied style
                const $el = $(this);
                $el.removeAttr("style");
            });

            $section.find(".range_slider").each(function() { //Set range slider value to 0
                const $el = $(this);
                $el.slider('setValue', "0");
                $el.val("");
            });

            $section.find(".hidden_value").each(function() { //Added hidden_value class to hidden inputs 
                const $el = $(this);
                $el.val("");
            });

            $section.find("[type=file]").each(function() { //Added hidden_value class to hidden inputs 
                const $el = $(this);
                if ($el.attr("data-max_upload_limit") !== undefined) {
                    $el.attr("data-multi_imageupload_limit", $el.attr("data-max_upload_limit"));
                }
                $el.val("");
            });

            $section.find(".imagepreviewdiv").each(function() { //Added hidden_value class to hidden inputs 
                const $el = $(this);
                $el.html("");
            });

            $section.find("[type=radio]").each(function() { //@mitesh@27022025#ProcessTermination
                const $el = $(this);
                $el.prop('checked', false);
                $el
                    .removeAttr("required")
                    .attr("data-custom-validation", "true")
                    .css("pointer-events", "none");
            });

            // Mark section as disabled
            $section.addClass("disabledbutton");
            $section.closest(".sectionQuestions").find(".section-delete-btn").attr("disabled", true); //@mitesh@27022025#ProcessTermination - disabled repeat section button
        }

        // Set the termination value
        $("#is_process_termination_val").val(1);
        //$(".btn-repeat-section").css("pointer-events", "none").attr("disabled", true); //@mitesh@27022025#ProcessTermination - disabled delete repeat section button
    }

    function revertTerminateProcess(thiselement,questionSeqId,totalQuestionInDom)
    {
        for (let i = questionSeqId; i < (totalQuestionInDom); i++) {

            let currentIndex = i;
            let $currentSection = $(".process_termination_class[data-process-ternination-count="+currentIndex+"]");

            $currentSection.find(".deleteIcon").css("pointer-events", "all");

            let nextIndex = i+1;
            let $section = $(".process_termination_class[data-process-ternination-count="+nextIndex+"]");

            if($section.hasClass("btn-repeat-question"))
            {
                $section.css("pointer-events", "all").attr("disabled", false);
            }

            if($section.hasClass("btn-repeat-section"))
            {
                $section.css("pointer-events", "all").attr("disabled", false);
            }

            const hasNAActiveIcon = $section.find("span.icon-flag.na-icon.active-icon").length > 0;

            //@mitesh@24022026#NotAuditedButton
            const hasNotAuditedActiveIcon = $section.find("span.icon-flag.not-audited-icon.active-icon").length > 0;

            // Restore inputs with data-custom-validation
            $section.find("[data-custom-validation]").each(function() {

                //@mitesh@24022026#NotAuditedButton - hasNotAuditedActiveIcon added in OR condition
                if (hasNAActiveIcon || hasNotAuditedActiveIcon) {
                    return;
                }
                $(this).removeAttr("data-custom-validation")
                    .attr("required", true)
                    .css("pointer-events", "all");
            });

            $section.find("[type=radio]").each(function() { //@mitesh@27022025#ProcessTermination
                const $el = $(this);
                $el
                    .removeAttr("data-custom-validation", "true")
                    .css("pointer-events", "all");
            });

            // Allow NA buttons clickable
            $section.find(".icon-flag.na-icon").css("pointer-events", "all");
            
            // Allow Not Audited buttons clickable - @mitesh@24022026#NotAuditedButton
            $section.find(".icon-flag.not-audited-icon").css("pointer-events", "all");

            // Remove disabled class
            $section.removeClass("disabledbutton");
            $section.closest(".sectionQuestions").find(".section-delete-btn").attr("disabled", false); //@mitesh@27022025#ProcessTermination - enable delete repeated section button
        }

        // Set the hidden field once, outside the loop
        $("#is_process_termination_val").val(0);
    }

    function keepEnteredNumberText(rawValue) {
        var value = rawValue == null ? '' : String(rawValue);
        if (value === '' || value === '-' || value === '.' || value === '-.' || value === '+') {
            return value;
        }
        if (/^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/.test(value)) {
            return value;
        }
        var negative = value.charAt(0) === '-';
        var body = negative ? value.slice(1) : value;
        body = body.replace(/[^\d.]/g, '');
        var dotIndex = body.indexOf('.');
        if (dotIndex !== -1) {
            body = body.slice(0, dotIndex + 1) + body.slice(dotIndex + 1).replace(/\./g, '');
        }
        return (negative ? '-' : '') + body;
    }

    function trimTrailingNumberZeros(rawValue) {
        var value = rawValue == null ? '' : String(rawValue);
        if (!/^[+-]?\d+\.\d+$/.test(value)) {
            return value;
        }
        return value.replace(/(\.\d*?)0+$/, '$1').replace(/\.$/, '');
    }

    function cleanFormulaNumber(result) {
        var numeric = typeof result === 'number' ? result : Number(result);
        if (!isFinite(numeric)) {
            return result;
        }
        return trimTrailingNumberZeros(numeric.toFixed(12));
    }

    $(document).on('blur', 'input[inputmode="decimal"]', function () {
        var trimmedNumber = trimTrailingNumberZeros($(this).val());
        if (trimmedNumber !== $(this).val()) {
            $(this).val(trimmedNumber);
        }
    });

    function checkNumberRange(thiselement, range_object, cloneId = '', questionCounter = '0', callFrom = "", showRemark = false) {
        let question_id = range_object.question_id;
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var current_val = $(thiselement).val();
        var thisnc = $('.ncmarked_' + questionSelector);
        var nc_value = $('#is_nc_marked_id_' + questionSelector).val();

        // @mitesh@25042025#is_outrange_nc_enabled
        var is_outrange_nc_enabled = $(thiselement).attr('is_outrange_nc_enabled');

        // if (nc_value == 1 && callFrom == '') {
        //     markAsNCchecked(thisnc, question_id, cloneId, questionCounter, '', 'AA', true);
        // }
        var is_remark_outrange = range_object.is_remark_outrange;
        var is_answer_remark = range_object.is_answer_remark;
        var is_answer_remark_required = range_object.is_answer_remark_required;

        if (is_answer_remark_required != 1 && is_answer_remark == 1) {
            hideShowRemark(true, question_id, cloneId, questionCounter, callFrom, 0);
        }

        if (is_answer_remark_required != 1) {
            hideShowRemark(false, question_id, cloneId, questionCounter, callFrom);
        }

        //@mitesh@25122025
        if(!is_remark_outrange)
        {
            is_remark_outrange = $(thiselement).attr('is_remark_outrange');
        }

        //@mitesh@22122025
        if(is_remark_outrange == 0)
        {
            hideShowRemark(false, question_id, cloneId, questionCounter, callFrom);
        }

        current_val = keepEnteredNumberText(current_val);
        if (callFrom === 'onload') {
            current_val = trimTrailingNumberZeros(current_val);
        }
        if (current_val !== $(thiselement).val()) {
            $(thiselement).val(current_val);
        }
        if (thiselement && thiselement.setCustomValidity) {
            var enteredNumberComplete = current_val === '' || /^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/.test(current_val);
            thiselement.setCustomValidity(enteredNumberComplete ? '' : 'Enter a valid number.');
        }

        if (range_object.is_number_range && (current_val < range_object.number_min_range || current_val > range_object
                .number_max_range) && current_val != '') {
            if (is_remark_outrange == 1) {
                hideShowRemark(true, question_id, cloneId, questionCounter, callFrom);
            }
            $(thiselement).attr('style', 'border-color:red !important');

            if (showRemark) {
                // $("#answer_remark_div_" + questionSelector).css('display', 'block'); //#Pending need to check useful or not
                //@mitesh@22122025
                hideShowRemark(true, question_id, cloneId, questionCounter, callFrom);
            }

            // @mitesh@25042025#is_outrange_nc_enabled
            if (is_outrange_nc_enabled == 1) {
                markAsNCchecked(thisnc, question_id, cloneId, questionCounter, false, 'BB', true); //NC trigger if out range
            }
        } else {
            $(thiselement).attr('style', 'border-color:lightgray !important');
            markAsNCchecked(thisnc, question_id, cloneId, questionCounter, '', 'CC', false);
        }
    }

    //@mitesh@19062026#RepeatSectionForAPI - New helper: when drilldown_exclude_same_option removes already-used options in a new repeat section, pick the first remaining option for default/autofill (isDefaultAnsAccept/isAutoFillAnswer)
    function autoSelectFirstApiOptionIfNeeded($apiSelect) {
        if (!$apiSelect || !$apiSelect.length || $apiSelect.attr('data-exclude-same-option') != 1) {
            return;
        }
        if (!(isDefaultAnsAccept || $apiSelect.data('isautofill') == 1)) {
            return;
        }
        var currentVal = $apiSelect.val();
        if (currentVal) {
            var currentVals = Array.isArray(currentVal) ? currentVal : [currentVal];
            var hasValidSelection = currentVals.some(function(val) {
                return val && $apiSelect.find('option[value="' + val.replace(/"/g, '\\"') + '"]').length;
            });
            if (hasValidSelection) {
                return;
            }
        }
        var $firstOption = $apiSelect.find('option').filter(function() {
            return $(this).val() !== '';
        }).first();
        if ($firstOption.length) {
            $apiSelect.val($firstOption.val()).trigger('change');
        }
    }

    function apiDropdownChange(thiselement, question_id, cloneId = "0", questionCounter = '0') {
        var currentSectionId = $(thiselement).attr("data-section-id");
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var isMultiple = $(thiselement).attr('is-multiple'); //@mitesh@03022026#ApiMultipleSelect
        
        getDrillDownSelect("4", question_id, 'api', null, cloneId, questionCounter, currentSectionId);
        $(".apitype_labeldata_" + questionSelector).html("");

        /*
        var apioption_json = $('option:selected', thiselement).attr('api_parameters_object');
        if (apioption_json) {
            var apidata = JSON.parse(apioption_json);
            if (apidata.length) {
                var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
                for (var i = 0; i < apidata.length; i++) {
                    htmlappend += "<p><strong>" + apidata[i].key + "</strong> : " + apidata[i].value + "</p>";
                }
                htmlappend += "</div>";
                $(".apitype_labeldata_" + questionSelector).html(htmlappend);
            }
        }
        */

        //start@mitesh@03022026#ApiMultipleSelect
        var keyValueMap = {}; // { key: [values] }
        $('option:selected', thiselement).each(function () {
            var apioption_json = $(this).attr('api_parameters_object');
            if (!apioption_json) return;

            try {
                var apidata = JSON.parse(apioption_json);
                console.log($(this).val());

                if (Array.isArray(apidata)) {
                    apidata.forEach(function (item) {
                        if (!keyValueMap[item.key]) {
                            keyValueMap[item.key] = [];
                        }

                        // Avoid duplicate values
                        // if (!keyValueMap[item.key].includes(item.value)) {
                            keyValueMap[item.key].push(item.value);
                        // }
                    });
                }
            } catch (e) {
                console.error('Invalid JSON in api_parameters_object', e);
            }
        });

        // Build HTML
        var htmlappend = "<div style='border: 1px solid #d3d3d3ab;padding: 9px 6px 0px 17px;'>";
        $.each(keyValueMap, function (key, values) {
            htmlappend +=
                "<p><strong>" +
                key +
                "</strong> : " +
                values.join(', ') +
                "</p>";
        });

        htmlappend += "</div>";

        // Render
        if (Object.keys(keyValueMap).length) {
            $(".apitype_labeldata_" + questionSelector).html(htmlappend);
        } else {
            $(".apitype_labeldata_" + questionSelector).empty();
        }
        //end@mitesh@03022026#ApiMultipleSelect

        //@kiran@19062024 - Store option ID for api answer
        
        /*
        ** @mitesh@03022026#ApiMultipleSelect-Commented below 2 lines
        selected_option_id = $(thiselement).find('option:selected').attr('data-optionid');
        $('#fvf_main_field_option_id_' + questionSelector).val(selected_option_id);
        */

        //start@mitesh@03022026#ApiMultipleSelect
        var apiQuestionSelector = '#fvf_main_field_option_id_' + questionSelector;
        var $target = $(apiQuestionSelector);

        // Get existing values
        var existingVal = $target.val();
        if(isMultiple == 1)
        {
            var existingArr = existingVal
                ? existingVal.split(',').map(v => v.trim())
                : [];
        }
        else
        {
            var existingArr = [];
        }

        // Collect selected option IDs
        $(thiselement).find('option:selected').each(function () {
            var optionId = $(this).data('optionid');

            if (optionId !== undefined && !existingArr.includes(String(optionId))) {
                existingArr.push(optionId);
            }
        });

        // Set updated value
        $target.val(existingArr.join(','));
        //end@mitesh@03022026#ApiMultipleSelect
        
        //End
    }

    function drillDownOptionSelectedFn(thiselement, question_id, cloneId = "0", questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        let currentSectionId = $(thiselement).attr("data-section-id");
        getDrillDownSelect("2", question_id, 'dropdown', thiselement, cloneId, questionCounter, currentSectionId);
        //@kiran@19062024 - Store option ID for api answer
        selected_option_id = $(thiselement).find('option:selected').attr('data-optionid');
        $('#fvf_main_field_option_id_' + questionSelector).val(selected_option_id);
        //End
    }

    function getDrillDownSelect(callFrom, question_id, question_type, thiselement = null, cloneId = "0", questionCounter = '0', parentSectionId = null, parentQuestion = null) {
        //console.log("CallFrom = " + callFrom);
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        //console.log("questionSelector = " + questionSelector);
        if (callFrom == 6) //@mitesh@10032025#DrillDownWithDifferentSection
        {
            var drillDownSelector = $(".drillDown-select-" + cloneId + '-' + questionCounter + ":not([data-section-id='" + parentSectionId + "'])"); //@mitesh@10032025#DrillDownWithDifferentSection
        } else {
            var drillDownSelector = $(".drillDown-select-" + cloneId + '-' + questionCounter + "[data-section-id='" + parentSectionId + "']");
        }

        if (cloneId == 0) { //@mitesh@10032025#DrillDownWithDifferentSection
            var drillDownRelSelector = $(".dd_relational_" + question_id + ":not([data-section-id='" + parentSectionId + "'])");
            //var currentSectionId = $(".drillDown-select-" + cloneId).first().attr('data-section-id');
            if (drillDownRelSelector.length && parentSectionId) {
                drillDownAjax(callFrom, drillDownRelSelector, question_id, question_type, thiselement, cloneId, questionCounter, parentSectionId, parentQuestion);
            }
        }

        if (drillDownSelector.length) {
            drillDownAjax(callFrom, drillDownSelector, question_id, question_type, thiselement, cloneId, questionCounter, parentSectionId, parentQuestion);
        }
    }

    //@mitesh@10032025#DrillDownWithDifferentSection
    function drillDownAjax(callFrom, drillDownSelector, question_id, question_type, thiselement = null, cloneId = "0", questionCounter = '0', parentSectionId = null, parentQuestion = null) {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        drillDownSelector.each(function() {
            currentSectionId = $(this).attr("data-section-id");

            var selectedDrillDown = $(this);
            var selectedDrillDownQuestionId = selectedDrillDown.attr('data-question-id'); //@mitesh@29012025
            var selectedDrillDownQuestionSelector = selectedDrillDownQuestionId + "_" + cloneId; //@mitesh@29012025
            //alert(selectedDrillDownQuestionSelector);
            var selectedValue = "";
            var selectedOptionId = "";
            var selectedQuestionType = "";
            var inputSelector = "";
            var selectedSectionCloneId = "";

            if (question_type == 'dropdown') {
                //inputSelector = "dropdownAnswerType_" + questionSelector;
                let updatedQuestionSelector = questionSelector;
                if (callFrom == "6") { //6 = Repeat Section in case of different section drill down //@mitesh@10032025#DrillDownWithDifferentSection
                    let parts = questionSelector.split("_");
                    updatedQuestionSelector = parts[0] + "_0_"+questionCounter;
                    //alert(callFrom+"-- "+updatedQuestionSelector);
                    //alert("Inside = dropdownAnswerType_" + updatedQuestionSelector);
                }
                inputSelector = "dropdownAnswerType_" + updatedQuestionSelector;
                if (thiselement) {
                    selectedQuestionType = $(thiselement);
                    selectedValue = $(thiselement).val();
                    selectedOptionId = $(thiselement).find("option:selected").data('optionid');
                    selectedSectionCloneId = thiselement.getAttribute('data-sectionkey');
                } else {
                    selectedQuestionType = $("#" + inputSelector);
                    selectedValue = (selectedQuestionType).val();
                    selectedOptionId = (selectedQuestionType).find("option:selected").data("optionid");
                    selectedSectionCloneId = selectedQuestionType.attr('data-sectionkey');
                }
                //alert(callFrom+" -- "+selectedValue);
            } else if (question_type == 'api') {
                let updatedQuestionSelector = questionSelector;
                if (callFrom == "6") {
                    let parts = questionSelector.split("_");
                    updatedQuestionSelector = parts[0] + "_0_"+questionCounter;
                }
                inputSelector = "#api_answer_type_" + updatedQuestionSelector;
                // alert("Parent SectionId = " + parentSectionId);
                // alert("Current SectionId = " + currentSectionId);
                //alert(questionSelector);
                selectedQuestionType = $(inputSelector);
                selectedValue = (selectedQuestionType).val();
                selectedOptionId = (selectedQuestionType).find("option:selected").data("optionid");
            } else if (question_type == 'radio') {
                if (thiselement) {
                    inputSelector = thiselement;
                    selectedQuestionType = $(inputSelector);
                    selectedValue = thiselement.value;
                    selectedOptionId = thiselement.getAttribute('data-optionid');
                } else if (parentQuestion) {
                    selectedQuestionType = parentQuestion;
                    selectedValue = (selectedQuestionType).val();
                    selectedOptionId = (selectedQuestionType).attr('data-optionid');
                }
            } else if (question_type == 'drilldown') { //@mitesh@02052024#NewCodeForDrillDownAnsTypeAdded
                let updatedQuestionSelector = questionSelector;
                if (callFrom == "6") { //6 = Repeat Section in case of different section drill down //@mitesh@10032025#DrillDownWithDifferentSection
                    let parts = questionSelector.split("_");
                    updatedQuestionSelector = parts[0] + "_0_"+questionCounter;
                    //alert(callFrom+"-- "+updatedQuestionSelector);
                    //alert("Inside = dropdownAnswerType_" + updatedQuestionSelector);
                }
                inputSelector = "drillDownAnswertype_" + updatedQuestionSelector;
                //alert("inputSelector = "+inputSelector);
                if (thiselement) {
                    selectedQuestionType = $(thiselement);
                    selectedValue = $(thiselement).val();
                    selectedOptionId = $(thiselement).find("option:selected").data('optionid');
                    selectedSectionCloneId = thiselement.getAttribute('data-sectionkey');
                } else {
                    selectedQuestionType = $("#" + inputSelector);
                    selectedValue = (selectedQuestionType).val();
                    selectedOptionId = (selectedQuestionType).find("option:selected").data("optionid");
                    selectedSectionCloneId = selectedQuestionType.attr('data-sectionkey');
                }
                //alert(callFrom+" -- "+selectedValue);
            }

            if ((question_id == $(this).data('drilldownqueid')) && selectedValue) {
                let infraQuestions = {};
                $(".infra_question").each(function() {
                    if ($(this).is("input, textarea, select")) {
                        infraQuestions[$(this).attr("name")] = $(this).val()
                    }
                });

                //@mitesh@17032025#PassSelectedValuesInDrillDown
                var commaSeparatedList = false;
                var uniqueValues = {}; // Initialize the uniqueValues as an object

                $(".dropdown_answer_type_drilldown").each(function() {
                    //isRepeatSectionCall = $(this).attr("repeat_section_call"); //@mitesh@07042025#PreventAutoSelectionInRepeatSection
                    var sectionKey = $(this).attr("data-sectionkey"); //Repeat Section Count Number
                    var question_id = $(this).attr("data-question-id"); // Get question ID from the select tag
                    var question_type = $(this).attr("data-question-type"); // Get question Type
                    var selectedOption = $(this).find("option:selected");
                    var answer = selectedOption.text().trim(); // Get selected option text (answer)
                    var option_id = selectedOption.attr("data-optionid"); // Get option ID
                    var option_value = selectedOption.is('[data-optionvalue]') ? selectedOption.attr("data-optionvalue") : '';

                    if (question_id && option_id && answer) {

                        if (!uniqueValues[sectionKey]) {
                            uniqueValues[sectionKey] = []; // Initialize an empty array for this sectionKey if it doesn't exist
                        }
                        var existingEntry = uniqueValues[sectionKey].find(item => item.question_id === question_id && item.answer === answer);

                        // If question_id exists but with a different answer, allow a new entry
                        if (!existingEntry) {
                            uniqueValues[sectionKey].push({
                                "question_type": question_type, //@mitesh@09052025#Drilldown_API_Additional_Param
                                "question_id": question_id,
                                "answer": answer,
                                "option_id": option_id,
                                "option_value": option_value //@mitesh@02052025#DrilldownOptionValue = Pass option value in drilldown api = selected_values
                            });
                        }
                    }
                });

                //start@mitesh@20052025#Drilldown_API_Number_Input_Value
                $(".other_answer_type_drilldown").each(function() {
                    var sectionKey = $(this).attr("data-sectionkey"); //Repeat Section Count Number
                    var question_id = $(this).attr("data-question-id"); // Get question ID
                    var question_type = $(this).attr("data-question-type"); // Get question Type
                    var answer = $(this).val();

                    if (question_id && answer) {

                        if (!uniqueValues[sectionKey]) {
                            uniqueValues[sectionKey] = []; // Initialize an empty array for this sectionKey if it doesn't exist
                        }
                        var existingEntry = uniqueValues[sectionKey].find(item => item.question_id === question_id && item.answer === answer);

                        // If question_id exists but with a different answer, allow a new entry
                        if (!existingEntry) {
                            uniqueValues[sectionKey].push({
                                "question_type": question_type,
                                "question_id": question_id,
                                "answer": answer,
                                "option_id": '',
                                "option_value": ''
                            });
                        }
                    }
                }); //end@mitesh@20052025#Drilldown_API_Number_Input_Value

                //End--@mitesh@17032025#PassSelectedValuesInDrillDown

                $.ajax({
                    url: $(this).data("drilldown_api"),
                    type: "POST",
                    dataType: "json",
                    //@kiran@19102026#SocialLogin - Add headers for social login drilldown api call
                    headers: {
                        "X-Login-Method": "<?= $this->session->userdata('is_sociallogin') ? 1 : 0 ?>",
                        "X-Platform-Type": "1"
                    },
                    //End@kiran@19102026#SocialLogin - Add headers for social login drilldown api call
                    data: {
                        selected_values: Object.keys(uniqueValues).length ? JSON.stringify(uniqueValues) : "", // Ensuring it's always a string
                        current_section_key: cloneId,
                        answer: selectedValue,
                        option_id: selectedOptionId,
                        user_id: "<?= $user_id ?>",
                        token: "<?= $token ?>",
                        url: "<?= site_url() ?>", //@maulik@24042025 - ## apend site_url()
                        fvf_schedule_id: "<?= $fvf_schedule_id ?>",
                        infra_data: JSON.stringify(infraQuestions) // Ensuring infraQuestions is always passed as a JSON string
                    },
                    success: function(res) {
                        if (res.status == 'success') {
                            let isAutoFillAnswer = selectedDrillDown.data('isautofill');
                            //@mitesh@09012025 #isDefaultAnsAccept - If draft audit and it user already selected answer previously then it will be auto selected else first option will autoselected in case of isDefaultAnsSelect flag = 1
                            let defaultSelectFirstOption = false;
                            //@mitesh@22062026 - Audit edit drilldown autofill fix: savedDrillDownAnswer stores prior saved value from data-drilldownanswer; isDrillDownPageLoad true only on initial load (callFrom 3) so saved answers still restore on page open
                            let savedDrillDownAnswer = selectedDrillDown.data("drilldownanswer");
                            let isDrillDownPageLoad = (callFrom == '3');
                            //@mitesh@22062026 - Changed: on audit edit or draft reopen user change (dropdown/api/radio/drilldown, callFrom 1/2/4/5), auto-select first option when isDefaultAnsAccept or isAutoFillAnswer even if data-drilldownanswer has old value; old logic tried to restore stale answer which was missing from new parent-filtered options
                            if ((!savedDrillDownAnswer || ((isAuditEditMode == 1 || isDraftCallMode == 1) && !isDrillDownPageLoad)) && (isDefaultAnsAccept || isAutoFillAnswer) && callFrom != '6') { //@mitesh@17062026#AutofillForRepeatSection - allow autofill on user change in repeat section; block only on repeat-section init (callFrom 6)
                                defaultSelectFirstOption = true;
                            }
                            var options = createDrillDownOptions(res.data.records, defaultSelectFirstOption, selectedDrillDownQuestionSelector); //@mitesh@29012025 - selectedDrillDownQuestionSelector added
                            selectedDrillDown.html(options);

                            if (selectedDrillDown.val() && (isDefaultAnsAccept || isAutoFillAnswer) && callFrom != '6') //@mitesh@17062026#AutofillForRepeatSection - chain state/city autofill when country selected in repeated section
                            {
                                selectedDrillDown.trigger("change");
                            }

                            if (!defaultSelectFirstOption) { //@mitesh@09012025 #isDefaultAnsAccept - If condition added
                                if (selectedDrillDown.attr("data-drilldownanswer")) {
                                    selectedDrillDown.val(selectedDrillDown.attr("data-drilldownanswer")).trigger("change");
                                }
                            }
                        } else {
                            var options = createDrillDownOptions([]);
                            selectedDrillDown.html(options);
                        }
                    },
                    error: function() {
                        var options = createDrillDownOptions([]);
                        selectedDrillDown.html(options);
                    }
                });
            } else if (question_id == $(this).data('drilldownqueid') && (selectedQuestionType && !(selectedQuestionType).val())) {
                var options = createDrillDownOptions([]);
                selectedDrillDown.html(options);

                /*@mitesh@28062024 - When there is no value found (Case like :: Cleared the input or NA )
                                     then related question's value should be updated by below lines

                                     ex : country - state - city
                                     if country selected then based on it state selected 
                                     and based on it city selected, but if i click on NA (Insicde country question) 
                                     then state and city dropdown values should be emptied 
                */

                var drillDownQuestionID = selectedDrillDown.data('question-id');
                clearRelatedDrillDownOptions(drillDownQuestionID);
            }
        });
    }

    function clearRelatedDrillDownOptions(drillDownQuestionID) //@mitesh@28062024
    {
        //alert("FN Call = "+drillDownQuestionID);
        $("[data-drilldownqueid=" + drillDownQuestionID + "]").each(function() {
            $(this).html(createDrillDownOptions([]));
            if ($(this).data('question-id')) {
                /*
                Make recursive call to get chained drilldown question and clear its value
                */
                clearRelatedDrillDownOptions($(this).data('question-id'));
            }
        });
    }

    //@mitesh@09012025 #isDefaultAnsAccept - Second parameter i.e defaultSelectFirstOption added with default value 
    function createDrillDownOptions(data, defaultSelectFirstOption = false, questionSelector = false) {
        let optionHtml = "<option data-optionid='' data-optionvalue='' value='' selected>--- Select Answer ---</option>";
        data.forEach((value, key) => {
            //@mitesh@02052025#DrilldownOptionValue = Passed data-optionvalue 
            optionHtml += "<option data-optionid='" + (value.fvf_main_field_option_id ?? 0) + "' data-optionvalue='" + value.fvf_main_field_option_value + "' value='" + value.fvf_main_field_option_name + "'";
            //@mitesh@09012025 #isDefaultAnsAccept Add `selected` attribute for the first option
            if (key === 0 && defaultSelectFirstOption) {
                optionHtml += " selected";
                if (questionSelector) //@mitesh@29012025
                {
                    selected_option_id = value.fvf_main_field_option_id ?? 0;
                    $('#fvf_main_field_option_id_' + questionSelector).val(selected_option_id);
                }
            }
            optionHtml += ">" + value.fvf_main_field_option_name + "</option>";
        });
        return optionHtml;
    }

    function isQuestionNAMarked(questionSelector) {
        return $('#is_na_id_' + questionSelector).val() == '1';
    }

    //@mitesh@31082026#DrillDownRequiredValidation - Select2 hides the native select so jquery.validate ignore:":hidden" skips it
    function isDrillDownRequiredExempt($select) {
        if (isDraftClicked || !$select.is('[required]') || $select.prop('disabled')) {
            return true;
        }
        var $questionDiv = $select.closest('.question-div');
        if (!$questionDiv.length || $questionDiv.is(':hidden') || $questionDiv.hasClass('question-div-disable') || $questionDiv.hasClass('disableAllInputs')) {
            return true;
        }
        if ($select.closest('.disabledbutton').length) {
            return true;
        }
        if ($questionDiv.find('input[id^="is_na_id_"]').val() === '1') {
            return true;
        }
        if ($questionDiv.find('input[id^="is_not_audited_id_"]').val() === '1') {
            return true;
        }
        return false;
    }

    function toggleDrillDownRequiredError($select, showError) {
        var errorId = $select.attr('id') + '-error';
        var $error = $('#' + errorId);
        if (!showError) {
            $error.hide();
            return $error;
        }
        if (!$error.length) {
            $error = $('<label class="error"></label>').attr({
                id: errorId,
                for: $select.attr('id')
            });
            var $select2 = $select.next('.select2-container');
            ($select2.length ? $select2 : $select).after($error);
        }
        $error.text('This field is required.').show();
        return $error;
    }

    function validateRequiredDrillDownFields() {
        if (isDraftClicked) {
            return true;
        }
        var $firstError = null;
        $('select.drillDown-select').each(function() {
            var $select = $(this);
            if (isDrillDownRequiredExempt($select) || $select.val()) {
                toggleDrillDownRequiredError($select, false);
                return;
            }
            var $error = toggleDrillDownRequiredError($select, true);
            if (!$firstError) {
                $firstError = $error;
            }
        });
        if (!$firstError) {
            return true;
        }
        $('html, body').animate({
            scrollTop: $firstError.offset().top - 200
        }, 500);
        return false;
    }

    function clearQuestionScoreFromTotal(questionSelector) {
        if (!questionSelector) {
            return;
        }
        delete totalScoreGivenAr[questionSelector];
        delete totalScoreAr[questionSelector];
        calculateTotalScore();
    }

    function calculateTotalScoreValue() {
        // Loop through the object keys
        for (let key in totalScoreGivenAr) { //@mitesh@29012025 #TotalScroreRepeatSection
            // Check if an element with the current question-unique-id exists in the DOM
            let elementExists = document.querySelector(`[question-unique-id="${key}"]`);

            if (!elementExists || isQuestionNAMarked(key)) {
                // If the element does not exist, remove the corresponding key-value pair from the object
                delete totalScoreGivenAr[key];
                delete totalScoreAr[key];
            }
        }
        let totalScoreGivenSum = Object.values(totalScoreGivenAr).reduce((sum, current) => sum + current, 0);
        let totalPerc = totalScoreSum != 0 ? ((totalScoreGivenSum / totalScoreSum) * 100).toFixed(2) : '0';
        let totalScore = totalScoreGivenSum + '/' + totalScoreSum + '(' + totalPerc + '%)';
        $("#totalscorevalue").text(totalScore);
    }

    function hideShowRemark(remarkCheck, question_id, cloneId, questionCounter, callFrom = "", remarkMandatory = 1) {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var remarkDiv = $('#answer_remark_div_' + questionSelector);
        var remarkField = $('#answer_remark_field_' + questionSelector);
        var answerRemarkFlag = $('.answer_remark_add_' + questionSelector);
        
        //@mitesh@24022026#NotAuditedButton
        if(remarkMandatory == 1){
            remarkDiv.css('pointer-events', 'all');
        }
        if (remarkCheck == 1) {
            answerRemarkFlag.addClass('active-icon');
            remarkDiv.css('display', 'block');
            answerRemarkFlag.attr('data-remark', remarkMandatory);
            remarkField.attr('required', true);
        } else {
            answerRemarkFlag.removeClass('active-icon');
            remarkDiv.css('display', 'none');
            answerRemarkFlag.attr('data-remark', 0);
            if (callFrom == "") { //When called from on click event of any input then callFrom == ''
                clearRemark(question_id, cloneId, questionCounter); //Clear the remark if any
            }
            remarkField.removeAttr('required');
        }
    }

    //@mitesh@11082026#AttachmentAtOptionLevel - Show/hide attachment: option-level first, then question-level Enable Attachment (1=Mandatory, 2=Non Mandatory) as fallback so it stays when option flag is off
    function hideShowAttachment(attachmentCheck, question_id, cloneId, questionCounter, callFrom = "") {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var attachmentDiv = $('#AnswerAttachmentDiv_' + questionSelector);
        var attachmentField = $('#answer_image_' + questionSelector);
        var attachmentTemp = $('#ans_attachment_temp_file_id_' + questionSelector);
        var reqStar = $('.label_' + questionSelector);

        if (!attachmentDiv.length) {
            return;
        }

        //@mitesh@11082026#AttachmentAtOptionLevel - enable_attachment can be 1 (Mandatory) or 2 (Non Mandatory); both mean question-level attachment is ON
        var enableAttachmentVal = parseInt(attachmentDiv.attr('data-enable-attachment') || '0', 10);
        var enableAttachment = enableAttachmentVal > 0;
        var isQuestionAttachmentMandatory = enableAttachmentVal === 1;
        var hasSavedAttachment = attachmentTemp.length && attachmentTemp.val();
        var isOptionAttachmentRequired = (attachmentCheck == 1 || attachmentCheck === true || attachmentCheck == '1');

        // Priority 1: option-level Is Attachment Required
        if (isOptionAttachmentRequired) {
            attachmentDiv.css('display', 'block');
            if (!hasSavedAttachment) {
                attachmentField.attr('required', true);
                reqStar.text('*');
            } else {
                attachmentField.removeAttr('required');
                reqStar.text('');
            }
            attachmentField.attr('data-is-attachment-required', '1');
            return;
        }

        // Priority 2: question-level Enable Attachment — keep visible when option-level is not set
        if (enableAttachment) {
            attachmentDiv.css('display', 'block');
            if (isQuestionAttachmentMandatory && !hasSavedAttachment) {
                attachmentField.attr('required', true);
                reqStar.text('*');
                attachmentField.attr('data-is-attachment-required', '1');
            } else {
                //@mitesh@11082026#AttachmentAtOptionLevel - Restore Non Mandatory / already-uploaded question-level state after leaving an option that forced attachment
                attachmentField.removeAttr('required');
                reqStar.text('');
                attachmentField.attr('data-is-attachment-required', isQuestionAttachmentMandatory ? '1' : '0');
            }
            return;
        }

        // Neither option-level nor question-level: hide
        attachmentDiv.css('display', 'none');
        attachmentField.removeAttr('required');
        attachmentField.attr('data-is-attachment-required', '0');
        reqStar.text('');
        if (callFrom == "") {
            //@mitesh@11082026#AttachmentAtOptionLevel - Clear only when user changes option (not draft/onload)
            attachmentField.val('');
            attachmentTemp.val('');
            $('.attachment_container_' + questionSelector).hide();
            $('#preview_ans_attachment_' + questionSelector).attr('href', '').hide();
        }
    }

    function getHiddenQuestions(isParentQuestion, question_id, selected_option_id, section_id, fvfAnswerId = '', cloneId = '0', questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var hiddenQuestionSelector = $(`.hidden-question-list-` + questionSelector);
        hiddenQuestionSelector.html(""); //Empty the html first

        if (isParentQuestion && selected_option_id) {
            $.ajax({
                url: site_url + `admin/web/formviaform/get-hidden-question`,
                type: "POST",
                dataType: 'JSON',
                beforeSend: function() {
                    $("#loading_ajax").show();
                },
                data: {
                    clone_id: cloneId,
                    question_counter: questionCounter,
                    section_id: section_id,
                    question_id: question_id,
                    selected_option_id: selected_option_id,
                    fvf_main_ans_id: fvfAnswerId,
                    is_open_url: isOpenUrl,
                    is_clone_icon: "<?= $is_clone_icon ?>",//@mitesh@31072025#HiddenQuestionDrillDown
                },
                success: function(res) {
                    if (res.status) {
                        hiddenQuestionSelector.html(res.view);
                        $("#loading_ajax").hide();

                        showRemarkInCloneAndDraft(hiddenQuestionSelector);//@mitesh@25072025#NextLevelHiddenQuestionRemark

                        // @mitesh@02072025#HiddenQuestionDrillDown
                        if (hiddenQuestionSelector.find('.DynamicSelectHidden').length > 0) {

                            //@mitesh@02072025#HiddenQuestionDrillDown - For existing answer - Draft or Clone. when Option is autoselected then based on its answer call further function
                            hiddenQuestionSelector.find('.DynamicSelectHidden').each(function(){
                                let selectedValue = $(this).val();
                                if(selectedValue)
                                {   
                                    let hiddenDrilldownParam = {
                                        clone_id: cloneId?cloneId:"0",
                                        question_counter: questionCounter?questionCounter:"0",//@mitesh@10092025#RepeatQuestion
                                        section_id: section_id,
                                        question_id: question_id,
                                        selected_option_id: $(this).find('option:selected').attr("data-opt_question_id"),
                                        rel_option_id: $(this).find('option:selected').attr("data-ans_opt_question_id"),
                                        rel_option_value: $(this).val(),
                                        fvf_main_ans_id: fvfAnswerId,
                                        is_open_url: isOpenUrl,
                                        is_clone_icon: "<?= $is_clone_icon ?>",
                                    };
                                    getNextLevelHiddenQuestion(hiddenDrilldownParam);
                                }
                            });
                            
                            // Initialize select2
                            hiddenQuestionSelector.find('.DynamicSelectHidden').select2({
                                placeholder: "--- Select Value ---",
                                width: 'style'
                            });

                            // Bind change event only if the element exists
                            hiddenQuestionSelector.find('.DynamicSelectHidden').on('change', function() {
                                let selectedValue = $(this).val();
                                let hasMoreHiddenQuestion = $(this).find('option:selected').attr("data-rel_option_exists");
                                let hiddenDrilldownParam = {
                                        clone_id: cloneId?cloneId:"0",
                                        question_counter: questionCounter?questionCounter:"0",//@mitesh@10092025#RepeatQuestion
                                        section_id: section_id,
                                        question_id: question_id,
                                        selected_option_id: $(this).find('option:selected').attr("data-opt_question_id"),
                                        rel_option_id: $(this).find('option:selected').attr("data-ans_opt_question_id"),
                                        rel_option_value: $(this).val(),
                                        fvf_main_ans_id: "",
                                        is_open_url: isOpenUrl,
                                        is_clone_icon: "<?= $is_clone_icon ?>",
                                };
                                if(selectedValue && hasMoreHiddenQuestion == "1")
                                {
                                    getNextLevelHiddenQuestion(hiddenDrilldownParam);//Get Relational Drilldown 
                                }
                                else
                                {
                                    $(`.answer-div-${hiddenDrilldownParam.question_id}-${hiddenDrilldownParam.selected_option_id}-${hiddenDrilldownParam.clone_id}-${hiddenDrilldownParam.question_counter}`).html(""); //Empty the answer div if no value selected or no more hidden question
                                }
                            });
                        }
                        // end@mitesh@02072025#HiddenQuestionDrillDown

                        // @mitesh@22042024#scoring_in_hidden_question
                        bindSliderJs();
                    } else {
                        hiddenQuestionSelector.html("");
                        $("#loading_ajax").hide();
                    }
                },
                complete: function() {
                   // $("#loading_ajax").hide();
                },
                error: function(jqXHR, exception) {
                    hiddenQuestionSelector.html("");
                    console.log("Error while fetching hidden question data");
                    console.log(jqXHR);
                    $("#loading_ajax").hide();
                }
            });
        }
    }

    var auditSelectClickedOption = null;

    function auditDynamicSelectLabel(data) {
        if (!data || !data.element) {
            return data && data.text ? data.text : '';
        }
        var answerName = data.element.getAttribute('data-answer-name');
        return answerName || data.text || '';
    }

    function takeAuditClickedOption(selectEl) {
        if (!auditSelectClickedOption || !selectEl || auditSelectClickedOption.parentNode !== selectEl) {
            return $();
        }
        var $option = $(auditSelectClickedOption);
        auditSelectClickedOption = null;
        return $option;
    }

    $(document).on('select2:selecting.auditOptionIdentity', 'select.audit-id-option-select', function (e) {
        var args = e.params && e.params.args;
        var data = args && args.data;
        auditSelectClickedOption = data && data.element ? data.element : null;
    });

    $(document).on('select2:select.auditOptionIdentity', 'select.audit-id-option-select', function (e) {
        var data = e.params && e.params.data;
        if (!data || !data.element || !this.id || this.id.indexOf('dropdownAnswerType_') !== 0) {
            return;
        }
        auditSelectClickedOption = data.element;
        var suffix = this.id.substring('dropdownAnswerType_'.length);
        var parts = suffix.split('_');
        if (parts.length < 3) {
            return;
        }
        var questionCounter = parts.pop();
        var cloneId = parts.pop();
        getOptionId(this, parts.join('_'), 'selected', 'idname', cloneId, questionCounter);
    });

    function getOptionId(thiselement, question_id, type, attrName = 'idname', cloneId, questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var selected_option_id = '';
        var selected_option_jsonobject = ''; // Initialize selected_option_jsonobject
        if (type == 'selected') {
            var selectedDropdown = $("#dropdownAnswerType_" + questionSelector);
            var $clickedOption = takeAuditClickedOption(selectedDropdown[0]);
            var selectedOption = $clickedOption.length ? $clickedOption : selectedDropdown.find("option:selected");
            selected_option_id = selectedOption.attr(attrName);
            selected_option_jsonobject = selectedOption.attr('jsonobject');

            $('#fvf_main_field_option_jsonobject_' + questionSelector).val(selected_option_jsonobject);

            if (selected_option_jsonobject != undefined) {
                var jsonObject = JSON.parse(selected_option_jsonobject);

                if (jsonObject.enable_color_code_flag == "1") {
                    if (selectedDropdown.data('select2')) //if select2 is applied then below condition will execute @mitesh@saveasdraft@19072024
                    {
                        selectedDropdown.next().find('.select2-selection__rendered').css({
                            "background-color": jsonObject.is_color_flag,
                            "color": "white"
                        });
                    } else {
                        selectedDropdown.css({
                            "background-color": jsonObject.is_color_flag,
                            "color": "white"
                        });
                    }
                } else {
                    if (selectedDropdown.data('select2')) //if select2 is applied then below condition will execute @mitesh@saveasdraft@19072024
                    {
                        selectedDropdown.next().find('.select2-selection__rendered').css({
                            "background-color": '',
                            "color": "#3f4047"
                        });
                    } else {
                        selectedDropdown.css({
                            "background-color": jsonObject.is_color_flag,
                            "color": "white"
                        });
                    }
                }
                // hideShowTaskResponsibility(question_id,jsonObject,cloneId);//@miteesh@saveasdraft@18072024 #Pending - Need to test if this is required or not.
            }

        } else if (type == 'checked') {
            selected_option_id = $('.chk_que_' + questionSelector + ':checked').map(function() {
                return $(this).attr(attrName);
            }).get().join(',');
        }

        $('#fvf_main_field_option_id_' + questionSelector).val(selected_option_id);
        $('#fvf_main_field_option_value_' + questionSelector).val(selected_option_id);
    }

    function fetchApiDataHideQuestion(thiselement, question_id, cloneId = "0", questionCounter = '0') {

        var ingredientQn = 15587; //#Pending - Why static??
        if (ingredientQn != question_id) {
            return;
        }

        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        var selectedDropdown = $("#dropdownAnswerType_" + questionSelector);

        var drpAnswer = selectedDropdown.val();
        var drpAnswerId = selectedDropdown.find('option:selected').attr("idname");

        $.ajax({
            type: 'GET',
            url: site_url + "admin/web/formviaform/auto-answer/hide-question?is_open_url=<?= $is_open_url ?>",
            data: {
                question_id: question_id,
                drpAnswer: drpAnswer,
                drpAnswerId: drpAnswerId
            },
            dataType: "json",
            success: function(data) {
                var batchNumberQn = data.batchNoId;
                var expiryDateQn = data.expDateId;
                var weightId = data.weightId;
                var temperatureId = data.temperatureId;
                $(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + batchNumberQn + '-' + cloneId + '-' + questionCounter).val(data.batch_no);
                $(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + expiryDateQn + '-' + cloneId + '-' + questionCounter).val(data.expiry_date);
                $(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + weightId + '-' + cloneId + '-' + questionCounter).val(data.weight);
                $(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + temperatureId + '-' + cloneId + '-' + questionCounter).val(data.temprature);
            }
        });
    }

    function fetchExternalApiData(question_id, cloneId, questionCounter = '0') {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;

        let answer = $(`#external_api_answer_` + questionSelector).val();
        if (!answer) {
            return false;
        }
        $.ajax({
            url: site_url + "admin/form_via_form/webaudit/FormViaFormWebController/getExternalApiData",
            type: "GET",
            data: {
                question_id: question_id,
                answer: answer
            },
            success: function(res) {
                let dataview_div = $(`.external_apidata_` + questionSelector);
                var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
                if (!res) {
                    dataview_div.html('No data found ! Please try again with proper Answer value');
                    return false;
                } else {
                    res.forEach(function(value, index) {
                        for (var key in value) {
                            htmlappend += "<p><strong>" + key + "</strong> : " + value[key] + "</p>";
                        }
                        htmlappend += "<hr>";
                    });
                }
                htmlappend += "</div>";
                dataview_div.html(htmlappend);
            }
        });
    }
    
    //@kiran@02012026#scantoapi
    function fetchScanToApiData(question_id, cloneId, questionCounter = '0') {
        const questionSelector = `${question_id}_${cloneId}_${questionCounter}`;
        const answerInput = $(`#scantoapi_scanvalue_${questionSelector}`);
        const apiUrl = answerInput.data('api-url');
        const apiPreview = $(`#scantoapipreview_${questionSelector}`);
        
        // Validation
        if (!answerInput.length || !apiUrl) {
            console.error('Missing required elements');
            return false;
        }

        const answer = answerInput.val().trim();
        if (!answer) {
            apiPreview.html('<div class="alert alert-warning">Please enter an answer first.</div>');
            return false;
        }

        // Construct URL safely
        const separator = apiUrl.includes('?') ? '&' : '?';
        const encodedAnswer = encodeURIComponent(answer);
        const newApiURL = `${apiUrl}${separator}answer=${encodedAnswer}&user_id=<?=$user_id;?>&token=<?= $token ?>`;

        // Add loading state
        apiPreview.html('<div class="alert alert-info">Loading API response...</div>');
        
        $.ajax({
            type: 'GET',
            url: newApiURL,
            dataType: 'json',
            timeout: 10000,
            cache: false,
            success: function(response) {
                console.log('API Response:', response);
                
                try {

                    //@kiran@23022026#scantoapiAnswerValidate Condition 1: If API explicitly returns status error
                    if (response.status && response.status.toLowerCase() === 'error') {
                        apiPreview.html(
                            `<div class="alert alert-danger">
                                ${response.message ? response.message : 'API returned error.'}
                            </div>`
                        );
                        scanApiAnswerset(questionSelector,''); //@kiran@23022026#scantoapiAnswerValidate
                        return;
                    }
                    //end@kiran

                    // Format the response as Key in bold : Value in normal font
                    const formattedResponse = formatApiResponse(response);
                    apiPreview.html(formattedResponse);

                    scanApiAnswerset(questionSelector,answer);
                    
                    // Optional: Trigger event for other components
                    $(document).trigger('apiDataFetched', {
                        questionId: question_id,
                        selector: questionSelector,
                        data: response
                    });
                } catch (e) {
                    console.error('Formatting error:', e);
                    apiPreview.html('<div class="alert alert-warning">Invalid API response format.</div>');
                    
                    scanApiAnswerset(questionSelector,'');
                }
            },
            error: function(xhr, status, error) {
                console.error('API Error:', error, 'Status:', status);
                
                let errorMessage = 'Failed to fetch API data. ';
                if (status === 'timeout') {
                    errorMessage += 'Request timed out.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage += xhr.responseJSON.message;
                } else if (error) {
                    errorMessage += error;
                }
                
                apiPreview.html(`<div class="alert alert-danger">${errorMessage}</div>`);

                scanApiAnswerset(questionSelector,'');
            }
        });
    }

    //@kiran@23022026#scantoapiAnswerValidate
    function scanApiAnswerset(selectorInput, scan_value) {

        const answerFinalIn = $(`#scantoapi_answer_${selectorInput}`);
        const icon = $(`#scantoapi_icon_${selectorInput}`);

        if (!answerFinalIn.length) {
            console.warn("Answer input not found for:", selectorInput);
            return;
        }

        if (!scan_value || scan_value.trim() === '') {

            // Clear value
            answerFinalIn.val('');

            // Keep required true (so submission fails if empty)
            answerFinalIn.prop('required', true);

            // Remove validation success state
            answerFinalIn.removeClass('is-valid');
            
            // Hide green tick
            if (icon.length) {
                icon.hide();
            }

            return;
        }

        // Set value
        answerFinalIn.val(scan_value);
        // Ensure required stays active
        answerFinalIn.prop('required', true);
        // Trigger validation refresh
        answerFinalIn.trigger('input');
        if (typeof answerFinalIn.valid === "function") {
            answerFinalIn.valid();
        }
        
        // Show green tick
        if (icon.length) {
            icon.show();
        }
    }
    //end#scantoapiAnswerValidate

    //@mitesh@29052026#ScanToApi - On draft/edit load, auto-call fetchScanToApiData for every scan_to_api question that has a saved answer,
    // so the API preview panel and the Scanned Answer field are restored without the user clicking "Fetch Data" manually.
    function initScanToApiDraftFetch() {
        $('[data-scantoapi-auto-fetch="1"]').each(function() {
            const $input = $(this);
            if (!$input.val().trim()) {
                return; //@mitesh@29052026#ScanToApi - skip if value is somehow empty (safety guard)
            }

            fetchScanToApiData(
                $input.data('question-id'),     //@mitesh@29052026#ScanToApi - question field id
                String($input.data('clone-id')),         //@mitesh@29052026#ScanToApi - section clone index
                String($input.data('question-counter'))  //@mitesh@29052026#ScanToApi - question repeat counter
            );
        });
    }
    //end@mitesh@29052026#ScanToApi

    function formatApiResponse(data) {
        // Handle null or undefined
        if (data === null || data === undefined) {
            return '<div class="api-response">null</div>';
        }
        
        // Handle strings, numbers, booleans
        if (typeof data !== 'object') {
            return `<div class="api-response">${data}</div>`;
        }
        
        // Handle arrays
        if (Array.isArray(data)) {
            // If array is empty
            if (data.length === 0) {
                return '<div class="api-response">Empty array</div>';
            }
            
            let html = '<div class="api-response">';
            
            // Check if array contains objects
            if (typeof data[0] === 'object' && data[0] !== null) {
                // Array of objects
                data.forEach((item, index) => {
                    html += `<div class="api-item mb-3">`;
                    html += `<h6 class="mb-2 text-primary">Item ${index + 1}:</h6>`;
                    html += formatObject(item);
                    html += `</div>`;
                });
            } else {
                // Plain array (strings, numbers, etc.)
                html += '<div class="api-plain-array">';
                data.forEach((item, index) => {
                    html += `<div class="api-array-item">
                        <strong>${index}:</strong> ${formatValue(item)}
                    </div>`;
                });
                html += '</div>';
            }
            
            html += '</div>';
            return html;
        }
        
        // Handle plain object
        return `<div class="api-response">${formatObject(data)}</div>`;
    }
    function formatObject(obj) {
        if (!obj || typeof obj !== 'object') {
            return formatValue(obj);
        }
        
        if (Array.isArray(obj)) {
            // This shouldn't happen, but just in case
            return formatApiResponse(obj);
        }
        
        let html = '<div class="api-object">';
        
        // Sort keys alphabetically for better readability
        const sortedKeys = Object.keys(obj).sort();
        
        sortedKeys.forEach(key => {
            const value = obj[key];
            html += `<div class="api-key-value mb-2">
                <strong class="api-key">${escapeHtml(key)}:</strong>
                <span class="api-value">${formatValue(value)}</span>
            </div>`;
        });
        
        html += '</div>';
        return html;
    }
    function formatValue(value) {
        if (value === null || value === undefined) {
            return '<span class="text-muted">null</span>';
        }
        
        if (typeof value === 'boolean') {
            return `<span class="text-primary">${value}</span>`;
        }
        
        if (typeof value === 'number') {
            return `<span class="text-success">${value}</span>`;
        }
        
        if (typeof value === 'string') {
            // Check if it's a date or just a regular string
            if (value.match(/^\d{4}-\d{2}-\d{2}/) || value.match(/^\d{2}\/\d{2}\/\d{4}/)) {
                return `<span class="text-info">${escapeHtml(value)}</span>`;
            }
            return escapeHtml(value);
        }
        
        if (typeof value === 'object') {
            if (Array.isArray(value)) {
                return formatApiResponse(value);
            }
            // Nested object
            return formatObject(value);
        }
        
        return escapeHtml(String(value));
    }
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    //end@kiran@02012025#scantoapi

    function radioOptionSelected(
        thiselement,
        question_id,
        enable_color_code_flag,
        is_color_flag,
        a,
        is_option_remark_required,
        taskResposiblityId = '',
        callFrom = '',
        cloneId = "0",
        questionCounter = '0',
        fvf_main_field_option_id = ""
    ) {

        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;
        // alert(questionSelector);

        var currentSectionId = $(thiselement).attr("data-section-id"); //@mitesh@10032025#DrillDownWithDifferentSection
        getDrillDownSelect("5", question_id, 'radio', thiselement, cloneId, questionCounter, currentSectionId);
        let resultdata = a; //a = ColorFlag

        //HideShowRemark
        let remarkCheck = false;
        if (is_option_remark_required == '1') {
            remarkCheck = true;
        }
        hideShowRemark(remarkCheck, question_id, cloneId, questionCounter, callFrom);

        //@mitesh@11082026#AttachmentAtOptionLevel - Read attachment required from radio option attribute (mirrors remarkcheck behavior)
        let attachmentCheck = ($(thiselement).attr("attachmentcheck") == '1');
        hideShowAttachment(attachmentCheck, question_id, cloneId, questionCounter, callFrom);

        var radioSelector = '.radio_view_button_' + questionSelector + '_' + fvf_main_field_option_id;
        /*@kiran@31-5-23 radio as button color change on select*/
        $('.radio_view_button_' + questionSelector).css('background-color', '#eee').css('color', '#000'); //Radio other than clickable one
        $(thiselement).closest('.radio_view_button_' + questionSelector).css('color', '#fff'); //Clickable Radio
        if (enable_color_code_flag == '1' && is_color_flag != '') {
            $(thiselement).closest('.radio_view_button_' + questionSelector).css('background-color', is_color_flag);
        } else {
            $(thiselement).closest('.radio_view_button_' + questionSelector).css('background-color', '#000');
        }

        /*@Kiran@14-6-23&&23-10-2023 Calculate Radio answer as score */
        let max_number = parseFloat($(thiselement).attr("maxqnum"));
        let scoreradio_value = parseFloat($(thiselement).attr("radiovalue"));

        //@mitesh@03112025#PassRadioOptionIdWhenSelected
        let radioOptionId = parseFloat($(thiselement).attr("data-optionid"));
        if(radioOptionId)
        {
            $('#fvf_main_field_option_id_' + questionSelector).val(radioOptionId); //@mitesh@01102025
        }
        //end@mitesh@03112025#PassRadioOptionIdWhenSelected

        if(scoreradio_value)
        {
            $('#fvf_main_field_option_value_' + questionSelector).val(scoreradio_value); //@mitesh@01102025
        }
        scoreradio_value = !isNaN(scoreradio_value) ? scoreradio_value : 0;
        if (isQuestionNAMarked(questionSelector)) {
            clearQuestionScoreFromTotal(questionSelector);
        } else if (!isNaN(max_number) && !isNaN(scoreradio_value) && max_number > 0) {
            totalScoreGivenAr[question_id + "_" + cloneId + "_" + questionCounter] = scoreradio_value; //@mitesh@29012025 #TotalScroreRepeatSection
            totalScoreAr[question_id + "_" + cloneId + "_" + questionCounter] = max_number; //@mitesh@29012025 #TotalScroreRepeatSection
            calculateTotalScoreValue();
        }
        /*end*/

        var is_notok_flag = $(thiselement).attr("rel");
        var thisnc = $('.ncmarked_' + questionSelector);
        if (is_notok_flag == 1 && callFrom == "") { //here callFrom != "" when it called during draft time -- onload and blank when called intrernally via js
            $(thisnc).removeClass('active-icon');
            let setNCbuttonActive = true;
            markAsNCchecked(thisnc, question_id, cloneId, questionCounter, '', '', setNCbuttonActive);
            return;
        } else if (is_notok_flag == 1 && callFrom == "onload") {
            $(thisnc).removeClass('active-icon');
            let setNCbuttonActive = true;
            markAsNCchecked(thisnc, question_id, cloneId, questionCounter, '', '', setNCbuttonActive);
            return;
        }

        if (is_notok_flag != 1) //#Pending Testing
        {
            //$(thisnc).removeClass('active-icon');
            let setNCbuttonActive = false;
            markAsNCchecked(thisnc, question_id, cloneId, questionCounter, '', '', setNCbuttonActive);
        }

        $('#is_nc_marked_id_' + questionSelector).val(0);
        $(thisnc).removeClass('active-icon');
        $('#nc_marked_div_' + questionSelector).hide();
    }

    function rangeslidervalue(thiselement, setMinValue = false) {
        if (!thiselement) {
            return;
        }
        let selectedId = $(thiselement).attr('id');
        if (!selectedId) {
            return;
        }
        // let qid = $(thiselement).attr('question-id'); // @Maulik@14062024
        let qid = $(thiselement).attr('question-unique-id'); //@mitesh@29012025 #TotalScroreRepeatSection
        if (qid && isQuestionNAMarked(qid)) {
            clearQuestionScoreFromTotal(qid);
            return;
        }
        $(thiselement).addClass('slide_changed');
        $(thiselement).trigger('keyup');
        var scoresar = $("#" + selectedId + ".slide_changed").map(function() {
            return parseInt(setMinValue ? $(this).attr('data-slider-value') : $(this).val()); //#@mitesh@30012025 - #TotalScroreRepeatSection
        }).get();

        if (!isNaN(scoresar)) {
            totalScoreGivenAr[qid] = scoresar.reduce((partialSum, a) => partialSum + a, 0);
        }

        var maxScore = parseInt($(thiselement).attr('data-slider-max'));
        if (!isNaN(maxScore)) {
            totalScoreAr[qid] = maxScore;
        }
        calculateTotalScoreValue();
    }

    function callRangeslidervalue(selector) {
        //This function is called on load #@mitesh@30012025 - #TotalScroreRepeatSection
        var rangeSlider = document.querySelector(selector);
        rangeslidervalue(rangeSlider, true);
    }

    function callDrpdownOptionSelected(selector, fvf_main_field_id, question_count, is_answer_remark_required, answerRemark, calledOn, uniqueSectionCount, questionCounter = '0') {
        //This function is called on load #@mitesh@30012025 - #TotalScroreRepeatSection
        var dropdown = document.querySelector(selector);
        drpdownOptionSelected(dropdown, fvf_main_field_id, question_count, is_answer_remark_required, answerRemark, calledOn, uniqueSectionCount, questionCounter);
    }

    function callRadioOptionSelect(selector, fvf_main_field_id, enable_color_code_flag, is_color_flag, a, is_option_remark_required, taskResponsibleId, calledOn, uniqueSectionCount, questionCounter = '0', fvf_main_field_option_id) {
        //This function is called on load #@mitesh@30012025 - #TotalScroreRepeatSection
        var radio = document.querySelector(selector);
        radioOptionSelected(radio, fvf_main_field_id, enable_color_code_flag, is_color_flag, a, is_option_remark_required, taskResponsibleId, calledOn, uniqueSectionCount, questionCounter, fvf_main_field_option_id);
    }

    function bindSliderJs() {
        //Loop of each slider to get its min max and step value and bind individually
        $(".ex5").each(function() {
            var sliderInput = $(this);
            var min = parseFloat(sliderInput.attr("data-slider-min"));
            var max = parseFloat(sliderInput.attr("data-slider-max"));
            var step = parseFloat(sliderInput.attr("data-slider-step"));
            var sliderValue = parseFloat(sliderInput.attr("data-slider-value")); //Check for draft answer first
            var isDefaultValueOfSlider = sliderInput.attr("is-default-ans"); //@mitesh@27062025#AutofillForScoring
            if (!sliderValue) //If not draft answer then check for changed slider value
            {
                sliderValue = parseFloat(sliderInput.attr("data-value"));
            }

            sliderInput.slider({
                min: min,
                max: max,
                step: step,
                value: sliderValue,
                ticks: [min, max], // Ticks at min and max @mitesh@11082025
                ticks_labels: [min, max], // Labels for min and max @mitesh@11082025
            });
            // Track interaction for each slider

            var sliderId = $(this).attr("id");
            sliderInteracted[sliderId] = false;

            //@mitesh@27062025#AutofillForScoring added min !== undefined && min !== null & isDefaultValueOfSlider below, 
            if ((min !== undefined && min !== null) || sliderValue || isDefaultValueOfSlider == 1) //@mitesh@26072024 - if came from save as draft and if slider value already exist then mark it as interacted
            {
                sliderInteracted[sliderId] = true;
            }

            $(this).on("slide", function() {
                sliderInteracted[sliderId] = true;
            });
            $(this).on("slideStart", function() {
                sliderInteracted[sliderId] = true;
            });
        });
    }

    $(document).on('click', '.infoIcon', function(e) {
        var question_id = $(this).attr("rel");
        var is_critical = $(this).attr("data-rel");
        if (question_id) {
            $.ajax({
                type: 'GET',
                url: site_url +
                    "admin/web/formviaform/get_question_info?is_open_url=<?= $is_open_url ?>",
                data: {
                    question_id: question_id,
                    is_critical: is_critical
                },
                dataType: 'json',
                success: function(data) {
                    if (!data.status) {
                        return false;
                    }
                    $(".infoModelData").html(data.view);
                    $('#infoModel').modal('toggle');
                }
            });
        }
    });

    function fnCheckRpnValue(event) {
        // #Pending
    }


    function checkHiddenAnswerValues(event, is_process_termination_val) { //@mitesh@27022025#ProcessTermination - is_process_termination_val parameter added
        return new Promise(function(resolve, reject) {
            if (!isDraftClicked) {
                let hasError = false;
                $('[name^="option_question_answer"]').each(function() {
                    var $input = $(this);
                    var inputValue = $input.val();
                    var errorClass = $input.attr('data-class');
                    var errorMessage = $(".error-" + errorClass);
                    var isRequired = $input.is('[is-required]') ? $input.attr('is-required') : 1;

                    //@mitesh@25052026#DateTimeManualChangesAndValidation
                    if ($input.hasClass('m_datetimepicker_date') || $input.hasClass('m_datetimepicker_datetime')) {
                        var fieldType = $input.hasClass('m_datetimepicker_date') ? 'date' : 'datetime';
                        if (!validateDateInputOnBlur($input, fieldType)) {
                            hasError = true;
                            return;
                        }
                    }
                    //end@mitesh@25052026#DateTimeManualChangesAndValidation

                    if (inputValue === '' && isRequired == 1) {
                        // Show the error message
                        //errorMessage.show(); //Commented @mitesh@26052025 - As there are two validation message shown so
                        // let updatedErrorClass = errorClass.replace(/-/g, "_");
                        // if ($('.hidden_question_error.error-'+errorClass).is(':visible')) {
                        //     $('#answer_file_'+updatedErrorClass+'-error').hide();
                        // }

                        hasError = true;
                    } else {
                        // Hide the error message if the value is not empty
                        errorMessage.hide();
                    }
                });

                //@mitesh@27022025#ProcessTermination
                if (is_process_termination_val != 1) {
                    for (var sliderId in sliderInteracted) {
                        var id_v = sliderId.replace(/vrange_slider_/g, '');
                        if (!sliderInteracted.hasOwnProperty(sliderId)) {
                            continue;
                        }
                        var is_na = $('#is_na_id_' + id_v).val(); // Check if NA is marked for this question @kiran@03062025
                        if (!sliderInteracted[sliderId] && is_na != 1) {
                            if($("#slider-error" + id_v).length)
                            {
                                $("#slider-error" + id_v).show();
                                hasError = true;
                            }
                        } else {
                            $("#slider-error" + id_v).hide();
                        }
                    }
                }

                if (hasError) {
                    event.preventDefault();
                    reject("Relational Question validation error exist");
                } else {
                    resolve("No validation errors");
                }
            } else {
                resolve("Draft mode, no validation");
            }
        });
    }

    function escapeForJQueryId(id) {
        return id.replace(/([:\\[\\]\\.])/g, '\\\\$1');
    }

    // Detect change in any form element
    function markFormAsChanged() {
        $('form :input').on('change input', function() {
            formChanged = true;
        });
    }

    $(function() {
        markFormAsChanged();
        initScanToApiDraftFetch(); //@mitesh@29052026#ScanToApi - restore API fetch result for draft scan_to_api questions on page load

        $(".disableAllInputs").css("pointer-events", "none"); //@mitesh@15062026#MultiUserSecondaryForm - Do not set outer background; gray disabled styling stays on inputs only
        $(".disableAllInputs button").prop("disabled", true);
        // $(".disableAllInputs")
        // .find("input, select, textarea, button")
        // .prop("disable", true).css("pointer-events", "none"); 

        reAssignProcessTerminationCount();//@mitesh@15092025#ProcessTerminationBugFix

        //@mitesh@01082025#RepeatSectionCounterBug-Start - Rebind repeat section number on load
        let prevValue = null;

        $(`input[name^='fvf_section_name[']`).each(function () {
            const $input = $(this);
            const nameAttr = $input.attr('name');

            // Extract section_id from the name using RegExp
            const match = nameAttr.match(/^fvf_section_name\[(\d+)\]$/);
            if (!match) return;

            const section_id = match[1];
            const currentValue = $input.val();

            // Compare with previous value
            if (prevValue == null || currentValue !== prevValue) {
                repeatSectionNumberBinding(section_id);
            }

            prevValue = currentValue;
        });
        //@mitesh@01082025#RepeatSectionCounterBug-End

        $(".dropdownAnswertype").each(function() { //@mitesh@22052025 - When there is preselected values in dropdown then call dropdownselected event for further processing
            if ($(this).val()) {
                var drpDownSelector = $(this).attr('id');
                var questionId = $(this).attr('data-questionid');
                var questionCount = $(this).attr('data-question-count');
                var is_answer_remark_required = $(this).attr('is_answer_remark_required');
                var answerRemark = $(this).attr('answerRemark');
                var uniqueSectionCount = $(this).attr('uniqueSectionCount');
                callDrpdownOptionSelected("#" + drpDownSelector, questionId, questionCount, is_answer_remark_required, answerRemark, 'onload', uniqueSectionCount);
            }
        });

        <?php
        if ($is_draft_audit) #start@mitesh07052025#FeatureAuditEdit
        {
        ?>
            let sameSectionCount = hideSectionDeleteBtnIfSingleCopy(<?= (int) $fvf_section_id_audit ?>);
            repeatSectionCount[<?= (int) $fvf_section_id_audit ?>] = (sameSectionCount - 1);
            //@mitesh@28092026#SubSectionDraftDeleteBtn - Parent URL id does not match child sub-section buttons; apply the same single-copy hide per rendered id
            $(".section-delete-btn").each(function () {
                hideSectionDeleteBtnIfSingleCopy($(this).attr("data-section-id"));
            });
        <?php
        }
        #end@mitesh07052025#FeatureAuditEdit
        ?>

        //start@mitesh@01052025#DropDownAutoOpenTAB
        // Capture the Tab key press to open the Select2 dropdown 
        $(document).on('keyup', function(e) {
            if (e.key === 'Tab') {
                const $focusedElement = $(document.activeElement);

                // Check if the focused element is a Select2 selection (or the original select element)
                if ($focusedElement.hasClass('select2-selection') || $focusedElement.is('select.DynamicSelect')) {
                    const $select = $focusedElement.hasClass('select2-selection') ?
                        $focusedElement.closest('.select2-container').prev('.DynamicSelect') :
                        $focusedElement;

                    // Open the dropdown if it's not already open
                    if (!$select.data('select2').isOpen()) {
                        $select.select2('open');
                    }
                }
            }
        });

        // Close the dropdown after an option is selected
        $('.DynamicSelect').on('select2:select', function() {
            const $select = $(this);
            const $selection = $select.next('.select2-container').find('.select2-selection');

            // Close the dropdown after selection
            setTimeout(function() {
                $selection.blur(); // Close dropdown
            }, 0);
        });

        //end@mitesh@01052025#DropDownAutoOpenTAB

        $('.allow_numbers_only').on('input', function() {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });

        <?php
        #@mitesh@16012025 - #Answer_Formula
        if (!empty($validation_fields)) {
        ?>
            validationFields = '<?= json_encode($validation_fields); ?>';
        <?php
        }
        ?>
        // Check if validationFields is not empty
        if (typeof validationFields !== "undefined" && validationFields && validationFields.length > 0) {
            // Dynamically load math.js only if validationFields has a value
            var script = document.createElement('script');
            script.src = "<?= site_url(); ?>assets/externaljscss/mathjs/math.js";
            script.onload = function() {
                console.log("math.js loaded successfully");
                // You can now use math.js functionality here, like math.evaluate()
            };
            document.head.appendChild(script);
        }
        //Common function bind. So it can wokr on load as well as after repeat sectino load;
        bindCommonFunctions();

        $(".radio_submit").on("change", function() { //@mitesh@11032025#AutoSubmitOnRadio
            $("#fvfAuditForm").submit(); // Triggers the submit event
        });

        //@mitesh@10022026#ScrollToTopIfError - Once radio is clicked the error message should be hide
        $(".radioInput").on("click", function() {
            let redioSelector = $(this).attr('data-radioid');
            $("#radio-button-error" + redioSelector).hide();
        });
        $(".DynamicSelect").on("change", function() {
            if($(this).val())
            {
                let selector = $(this).attr('id');
                $("#" + selector+"-error").hide();
            }
        });

        $("#fvfAuditForm").on("submit", function(event) { //#Pending
            is_error = 0;
            event.preventDefault();
            var is_process_termination_val = $("#is_process_termination_val").val()

            checkHiddenAnswerValues(event, is_process_termination_val).then(function(response) { //@mitesh@27022025#ProcessTermination - is_process_termination_val argument passed
                $('.checkbox-cls label.error').each(function() {
                    $(this).appendTo($(this).parent()); //To align chcekbox input validation error
                });

                $('.radi_ans label.error').each(function() {
                    $(this).appendTo($(this).parent()); //To align radio input validation error
                });

                var allSlidersInteracted = true;
                for (var sliderId in sliderInteracted) {
                    var id_v = sliderId.replace(/vrange_slider_/g, '');
                    if (!sliderInteracted.hasOwnProperty(sliderId)) {
                        continue;
                    }
                    if (!sliderInteracted[sliderId]) {
                        if($("#vrange_slider_" + id_v).length == 0) { //@mitesh@22072025 - Check if slider error element exists
                            continue; //If slider not found then skip
                        }
                        let is_question_terminate = $("#vrange_slider_" + id_v).closest('.audit-question-div').attr('class')
                            .includes('disabledbutton');
                        if (is_question_terminate) {
                            //@kiran@080124-No need to check required if question-level terminate applied
                            allSlidersInteracted = true;
                            $("#slider-error" + id_v).hide();
                        } else {
                            //@mitesh@27042024#SaveAsDraftIssue-Added !isDraftClicked condition
                            if ($("#is_na_id_" + id_v).val() != 1 && !isDefaultAnsAccept && !isDraftClicked) { //Check if selected range slider marked as NA or not and isDefaultAnsAccept flag is OFF 
                                if($("#slider-error" + id_v).length)
                                {
                                    $("#slider-error" + id_v).show();
                                    allSlidersInteracted = false;
                                }
                            }
                        }
                    } else {
                        $("#slider-error" + id_v).hide();
                    }
                }

                if (is_min_max_sku == 1 && is_min_max_avg == 1) { //#Pending - KT required
                    var sku_value = $('.isSkuValidation option:selected').val();
                    if (sku_value == '') {
                        event.preventDefault();
                        console.log("min max condition doesnot match");
                        return false;
                    }
                    var sku_data = $('.isSkuValidation option:selected').attr('jsonobject');
                    if (sku_data == undefined) {
                        sku_data = '{"sku_min_range" : 0,"sku_max_range" : 0}';
                    }
                    var sku_data = JSON.parse(sku_data);
                    var minSku = parseInt(sku_data.sku_min_range);
                    var maxSku = parseInt(sku_data.sku_max_range);
                    var minAnsVal = parseInt($('#minValue').html());
                    var maxAnsVal = parseInt($('#maxValue').html());
                    if (minSku > minAnsVal || maxSku < maxAnsVal) {
                        event.preventDefault();
                        swal.fire('Min/Max of sku are not in limit');
                        // Show error message or perform required action
                        console.log("min max condition doesnot match");
                        return false;
                    }
                }

                // for radio button
                var allRadioIds = [];
                $(".radioInput").each(function() {
                    var radioId = $(this).attr('data-radioid');
                    allRadioIds.push(radioId); // Push the data-radioid into the array
                });

                var uniqueArray = [...new Set(allRadioIds)];
                var is_na = 0;
                var is_not_audited = 0;
                if (is_process_termination_val != 1 && !isDraftClicked) {
                    var firstErrorElement = null; //@mitesh@10022026#ScrollToTopIfError

                    for (var i = 0; i < uniqueArray.length; i++) {
                        $('#radio-button-error' + uniqueArray[i]).hide();
                        is_na = $('#is_na_id_' + uniqueArray[i]).val();
                        is_not_audited = $('#is_not_audited_id_' + uniqueArray[i]).val();
                        if (is_na == 0 && is_not_audited == 0) {
                            var radioGroupChecked = $('.radioid_' + uniqueArray[i] + ':checked').length > 0;
                            if (!radioGroupChecked) {
                                var errorEl = $('#radio-button-error' + uniqueArray[i]); //@mitesh@10022026#ScrollToTopIfError
                                errorEl.show();
                                is_error = 1;
                                event.preventDefault();
                                // store first error only
                                if (!firstErrorElement) {
                                    firstErrorElement = errorEl;
                                }
                                // alert("Please select an option for radioId110519.");
                                // isValid = false;
                            }
                        }
                    }

                    // scroll after loop //@mitesh@10022026#ScrollToTopIfError
                    if (firstErrorElement) {
                        $('html, body').animate({
                            scrollTop: firstErrorElement.offset().top - 200 // adjust gap if needed
                        }, 500);
                    }
                }

                let imageUploadCountErrorFlag = false;
                let imageUploadCountError = $("input.multiple_image_input");
                imageUploadCountError.each(function() {
                    let $input = $(this);
                    if ($input.attr("image-upload-count-error") === 'true' && $input.attr("data-is_multiimage_mandatory_required") == "1") {

                        // create error if not exists
                        if (!$input.next('.error-text').length) {
                            $('<span class="error-text text-danger" style="float:left;"></span>')
                                .insertAfter($input);
                        }

                        $input.next('.error-text')
                            .text('Please upload all required images');

                        imageUploadCountErrorFlag = true;

                        // 🔥 SCROLL TO INPUT
                        $('html, body').animate({
                            scrollTop: $input.offset().top - 100   // adjust for fixed header
                        }, 600);

                        // optional: highlight the input
                        $input.addClass('border border-danger');

                        // optional: focus input
                        $input.focus();
                    }
                    else
                    {
                        $input.next('.error-text').remove();
                        $input.removeClass('border border-danger');
                    }
                });

                if (!allSlidersInteracted) {

                    let isDraftButtonClicked = $("input[name=is_draft]").val();
                    if (isDraftButtonClicked) { //When save as draft clicked then dont check if all sliders are interected or not
                        return true;
                    }
                    event.preventDefault();
                    // alert('Please Fill all Questions')
                    // Show error message or perform required action
                    console.log("Please interact with all sliders");
                    return false;
                } else if(imageUploadCountErrorFlag){
                    event.preventDefault();
                    return false;
                } else {
                    //@mitesh@25052026#DateTimeManualChangesAndValidation
                    let dateFieldInvalidErrorFlag = false;
                    $('.m_datetimepicker_date, .m_datetimepicker_datetime').each(function() {
                        var $input = $(this);
                        var fieldType = $input.hasClass('m_datetimepicker_date') ? 'date' : 'datetime';
                        if (!validateDateInputOnBlur($input, fieldType)) {
                            dateFieldInvalidErrorFlag = true;
                        }
                    });

                    if (dateFieldInvalidErrorFlag) {
                        event.preventDefault();
                        return false;
                    }
                    //end@mitesh@25052026#DateTimeManualChangesAndValidation

                    //@mitesh@31082026#DrillDownRequiredValidation
                    if (!validateRequiredDrillDownFields()) {
                        is_error = 1;
                        event.preventDefault();
                        return false;
                    }

                    if ($("#fvfAuditForm").valid() && is_error == 0) {
                        // Disable the submit button
                        var submitBtn = $('#submitBtn');
                        // var duration = 10; // Duration in seconds

                        <?php
                        if($showPreviewButton && $showConfirmationOnLastSectionSubmit)
                        {
                            ?>
                            if(!isPreviewButtonClicked)
                            {
                            swal.fire("<?= $confirmation_message ?>");
                            return false;
                            }
                            else
                            {
                                handleSubmission(submitBtn);
                            }
                            <?php
                        }
                        else
                        {
                        ?>
                            handleSubmission(submitBtn);
                        <?php
                        }
                        ?>
                    }
                }
            }).catch(function(error) {
                // Handle any errors that occurred in yourAsyncFunction
                console.error('An error occurred:', error);
            });

        });

        function handleSubmission(submitBtn)
        {
            submitBtn.prop('disabled', true);
            $("#draftBtn").prop('disabled', true);

            //if (!isDraftClicked) { //@mitesh@16012025 - When Submit btn is clicked //Commented by @mitesh@20032025#SaveAsDraftIssue
            //event.preventDefault();

            //Form Submission
            // Gather form data — always send a single CSRF token synced with the cookie
            var csrfToken = (typeof window.getCsrfHash === 'function')
                ? window.getCsrfHash()
                : $("#fvfAuditForm input[name=csrf_token]").first().val();
            $("#fvfAuditForm input[name=csrf_token]").val(csrfToken);
            $('#fvfAuditForm input[inputmode="decimal"]').each(function() {
                var trimmedNumber = trimTrailingNumberZeros($(this).val());
                if (trimmedNumber !== $(this).val()) {
                    $(this).val(trimmedNumber);
                }
            });
            var formDataArray = $("#fvfAuditForm").serializeArray().filter(function(item) {
                return item.name !== 'csrf_token';
            });
            formDataArray.push({name: 'csrf_token', value: csrfToken});
            var formData = $.param(formDataArray);
            // Get the form action URL dynamically
            var actionUrl = $("#fvfAuditForm").attr('action');
            // Perform the AJAX request

            // Just a safety double-check
            if (!$("#fvfAuditForm").valid()) {
                event.preventDefault();
                return false;
            }

            setTimeout(function(){
                $.ajax({
                    url: actionUrl, // Replace with your server endpoint URL
                    type: 'POST', // HTTP method (POST or GET)
                    data: formData, // Data to be sent to the server
                    dataType: 'json', // Expected response type
                    beforeSend: function() {
                        // Show loading indicator
                        submitBtn.prop('disabled', true);
                        $("#draftBtn").prop('disabled', true);
                        $("#loading_ajax").show();
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false);
                        $("#draftBtn").prop('disabled', false);
                        $("#loading_ajax").hide();
                    },
                    success: function(response) {
                        // response = JSON.parse(response);
                        //console.log(response);
                        if (response.csrf_token) {
                            $("#fvfAuditForm input[name=csrf_token]").val(response.csrf_token);
                        }

                        if (response.redirection_url) {
                            if (response.redirection_url == "backStep2") {
                                window.history.go(-2);
                            } else {
                                // Check if the redirection URL starts with "https://" or "http://"
                                if (response.redirection_url.startsWith("https://") || response.redirection_url.startsWith("http://")) {
                                    window.location.href = response.redirection_url; // Use the URL as is
                                } else {
                                    // Prepend the base URL if it's not an absolute URL
                                    window.location.href = "<?= site_url() ?>" + response.redirection_url;
                                }
                            }
                        } else {
                            swal.fire(response.message);
                            // Re-enable the buttons
                            submitBtn.prop('disabled', false);
                            $("#draftBtn").prop('disabled', false);
                        }

                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 403) {
                            swal.fire("Session expired or access denied. Please reload the page and try again.");
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            swal.fire(xhr.responseJSON.message);
                        } else {
                            swal.fire("Something went wrong! Please reload the page and try again");
                        }
                        submitBtn.prop('disabled', false);
                        $("#draftBtn").prop('disabled', false);
                    }
                });
            },100);
        }

        $(document).on('focus', '.m_datepicker_date_targetdate', function() {
            $(this).datepicker({
                todayHighlight: true,
                format: 'yyyy-mm-dd',
                autoclose: true
            })
        });

        if ($(".ex5").length) { //Bind slider js only when it exist in UI
            bindSliderJs();
        }

        if (document.getElementById('signature-pad')) //@mitesh@28062024-To prevent signature pad error in console if there is no signratre related question in form
        {
            var signaturePad = new SignaturePad(document.getElementById('signature-pad'));
            var saveButton = document.getElementById('save_signature');
            var cancelButton = document.getElementById('clear_signature');
            cancelButton.addEventListener('click', function(event) {
                signaturePad.clear();
                document.getElementById('auditor_signature').value = "";
            });
            $('form').submit(function(e) {
                if (signaturePad.isEmpty()) {
                    document.getElementById('auditor_signature').value = "";
                } else {
                    var data = signaturePad.toDataURL('image/png');
                    if (data) {
                        document.getElementById('auditor_signature').value = data;
                    }
                }
            });
        }

        $(".open_url_back_btn").click(function() {
            let backUrl = $(this).data('backurl');
            if (formChanged) {
                Swal.fire({
                    title: 'Are you sure you want to exit?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes!',
                    cancelButtonText: 'No',
                    allowOutsideClick: false, // This prevents closing the modal on outside click
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = backUrl;
                    }
                });
            }
            else
            {
                window.location.href = backUrl;
            }
        });

        // SaveAsDraft click event //
        $("#draftBtn").click(function() {
            // updateObjectValuesToTrue(sliderInteracted);#Pending
            // console.log(sliderInteracted);updateObjectValuesToTrue
            $("form#fvfAuditForm input[name=is_draft]").val(1);
            $("form#fvfAuditForm .required_input").removeAttr("required");
            isDraftClicked = true;
            $("form#fvfAuditForm").submit();
        });

        $("#submitBtn").click(function() {
            $("form#fvfAuditForm input[name=is_draft]").val("");
        });

        calculateMinMaxAvg();
        $('form :input,form select').on('change keyup', function(event) {
            calculateMinMaxAvg();
        });

        //@mitesh@24072024-To show draft message alert if draft exist
        <?php
        if ($other_data && $other_data->is_draft_alert == 1 && !$rererenceAnswerId) {
        ?>
            Swal.fire({
                title: '<?= $other_data->is_draft_message ?>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes!',
                cancelButtonText: 'No, Go to Draft List',
                allowOutsideClick: false, // This prevents closing the modal on outside click
            }).then((result) => {
                if (!result.isConfirmed) {
                    window.location.href = "<?= site_url(); ?>admin/web/formviaform/main/auditedforms?is_draft=1";
                }
            });
        <?php
        }
        ?>
        //end@mitesh@24072024-To show draft message alert if draft exist
    });

    function calculateMinMaxAvg() {
        inputValues = [];
        $('[id*="dropdownAnswerType_"]').each(function() {
            var num = $(this).val();
            if (!isNaN(parseInt(num)) && parseInt(num) == num && num) {
                inputValues.push(parseInt(num));
            }
        });
        $('[id*="vrange_slider_"]').each(function() {
            if ($(this).hasClass('slide_changed')) {
                inputValues.push(parseInt($(this).val()));
            }
        });
        $('[id*="numberidv_"]').each(function() {
            var num = $(this).val();
            if (!isNaN(parseInt(num)) && parseInt(num) == num) {
                inputValues.push(parseInt(num));
            }
        });

        $('[id*="bluetooth_"]').each(function() {
            var num = $(this).val();
            if (!isNaN(parseInt(num)) && parseInt(num) == num) {
                inputValues.push(parseInt(num));
            }
        });

        $('[id*="radio_answer_type_"]').each(function() {
            if ($(this).prop('checked')) {
                var num = $(this).attr('radiovalue');
                if (!isNaN(parseInt(num)) && parseInt(num) == num) {
                    inputValues.push(parseInt(num));
                }
            }
        });

        minValue = 0;
        maxValue = 0;
        avgValue = 0;

        if (inputValues.length > 0) {
            var minValue = Math.min.apply(null, inputValues);
            var maxValue = Math.max.apply(null, inputValues);
            var sum = inputValues.reduce((acc, val) => acc + val, 0);
            var avgValue = sum / inputValues.length;
            avgValue = Number.isInteger(avgValue) ? avgValue : avgValue.toFixed(2);
        }

        $('#minValue').html(minValue);
        $('#maxValue').html(maxValue);
        $('#avgValue').html(avgValue);
    }
</script>
<!-- #Maulik@18062024 - dynamic variable -->
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
    var dynamicVariables = {
        module_id: <?= json_encode(isset($module_id) ? $module_id : ''); ?>,
        form_id: <?= json_encode(isset($other_data->fvf_main_form_id) ? $other_data->fvf_main_form_id : ''); ?>,
        audit_id: <?= json_encode(isset($linked_mainaudit_id) ? $linked_mainaudit_id : ''); ?>,
        nc_id: <?= json_encode(isset($nc_id) ? $nc_id : ''); ?>,
        // #M0407@maulik@04072024 - add section id dynamic
        section_id: <?= json_encode(!empty($sectionlist) ? $sectionlist[0]->fvf_section_id : ''); ?>
    };

    replaceDynamicVariable(dynamicVariables);
</script>

<!-- @kiran@02092025#isrepeatquestion - Repeat Question Button click event code -->
<script>
    function repeatQuestion(thiselement, section_id, question_id, form_id, uniqueSectionCount, question_repeat_no = 0, question_count, questionType='') {
        let repeatQuestionNumber = $(`.question-id-cls${question_id}_${uniqueSectionCount}`).length;
        var nextRepeatQuestionNumber = repeatQuestionNumber + 1;
        isRepeatSectionCall = true; //@mitesh@07042025#PreventAutoSelectionInRepeatSection
        
        //@mitesh@15092025#API_ExcludeSameOptionInRepeatQuestion
        var apiQuestionSelectedAnswers = [];
        if ($(".api_answer_type_" + question_id).length && questionType == 'Api') {
            $(".api_answer_type_" + question_id).each(function() {
                if ($(this).attr('data-exclude-same-option') == 1) {
                    //apiQuestionSelectedAnswers.push($(this).val());
                    var apiSelectedVal = $(this).val();
                    if (Array.isArray(apiSelectedVal)) {
                        apiSelectedVal.forEach(v => {
                            if (!apiQuestionSelectedAnswers.includes(v)) {
                                apiQuestionSelectedAnswers.push(v);
                            }
                        });
                    } else if (apiSelectedVal && !apiQuestionSelectedAnswers.includes(apiSelectedVal)) {
                        apiQuestionSelectedAnswers.push(apiSelectedVal);
                    }

                }
            });
        }

        $.ajax({
            url: site_url + "admin/web/formviaform/main/form/repeat-question",
            type: "POST",
            beforeSend: function() {
              $("#loading_ajax").show();  
            },
            data: {
                'form_id': form_id,
                'section_id': section_id,
                'question_id': question_id,
                'repeat_section_count': uniqueSectionCount,
                'question_repeat_no' : nextRepeatQuestionNumber,
                'is_open_url': isOpenUrl, //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
                'fvf_main_audit_id': '<?= $fvf_main_audit_id ?>', //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
                'is_clone_icon': '<?= $is_clone_icon ?>', //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
                'is_draft_audit': '0', //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time  @mitesh07052025#FeatureAuditEdit -- Passed 0 manually as it featch previous section's answers
                'linked_mainaudit_id': '<?= $linked_mainaudit_id ?>', //@mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
                'question_count': question_count,
                'api_question_selected_answers': apiQuestionSelectedAnswers, //To Exclude Selected API Answer Type's answers @mitesh@15092025#API_ExcludeSameOptionInRepeatQuestion
                'is_audit_edit': isAuditEditMode //@mitesh@31072026#AuditEditQuestionLevelLock
            },
            dataType: 'json',
            success: function(res) {
                if (res.status) {
                    $('#questioncloneAppendDiv' + section_id + '_' + question_id + '_' + uniqueSectionCount + '_' + question_repeat_no).append(res.view);
                    $('#questioncloneAppendDiv' + section_id + '_' + question_id + '_' + uniqueSectionCount + '_' + question_repeat_no).css("width", "100%");

                    $('.DynamicSelect_' + uniqueSectionCount).each(function() {
                        if (!$(this).hasClass('select2-hidden-accessible')) {
                            $(this).select2({
                                placeholder: "--- Select Value ---",
                                width: 'style',
                                templateResult: auditDynamicSelectLabel,
                                templateSelection: auditDynamicSelectLabel
                            });
                        }
                    });

                    if ($(".ex5").length) { //Bind slider js only when it exist in UI
                        bindSliderJs();
                    }

                    reAssignProcessTerminationCount();
                    calculateTotalScore();
                    markFormAsChanged();
                }
            },
            complete: function() {
                $("#loading_ajax").hide();
            }
        });
    }

    //@mitesh@15092025#ProcessTerminationBugFix
    function reAssignProcessTerminationCount()
    {
        $(".process_termination_class").each(function(i){
            let index = (i+1);
            $(this).attr("data-process-ternination-count",index);
            $(this).find('select').each(function() {
                $(this).attr("data-question-sequence", index);
            });
        });
    }

    //@mitesh@09092025#RepeatQuestionDelete - To remove repeated question with confirmation and also get deleted question answer ids
    function removeRepeatedQuestion(fieldId, uniqueSectionId, uniqueQuestionId, section_id) {
        Swal.fire({
            title: 'Are you sure you want to remove this question?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove it!',
            cancelButtonText: 'No, cancel!',
            allowOutsideClick: false, // This prevents closing the modal on outside click
        }).then((result) => {
            if (result.isConfirmed) {
                const matchedValues = [];
                let prefix = `fvf_main_ans_id[${section_id}][0-${uniqueSectionId}][${fieldId}][${uniqueQuestionId}]`; // Adjust the prefix as needed
                matchedValues.push($(`input[name^='${prefix}'`).val());
                
                // Update the hidden input
                let $deletedInput = $("input[name='deleted_answer_ids']");
                let existingValues = $deletedInput.val();

                // Merge or assign values
                if (existingValues) {
                    let existingArray = existingValues.split(',').filter(Boolean);
                    let mergedArray = existingArray.concat(matchedValues);
                    // Remove duplicates if needed
                    let uniqueArray = [...new Set(mergedArray)];
                    $deletedInput.val(uniqueArray.join(','));
                } else {
                    $deletedInput.val(matchedValues.join(','));
                }

                $(`.question_item_${fieldId}_${uniqueSectionId}_${uniqueQuestionId}`).remove();

                //ReIndexing of Repeat Question Numbers
                $(".question_repeat_class_"+fieldId+"_"+uniqueSectionId).each(function(i){
                    $(this).val(i);
                });

                calculateTotalScore();
            }
        });
    }
</script>
<!-- end@kiran -->

<!-- @Nilesh@02012026--button preview  -->
<script>
    $(document).on("click", "#btnPreview", function(){
        let previewHtml = getPreviewHtml();
        $('#previewContent').html(previewHtml);
        $('#previewModal').modal('show');
    });

    function getPreviewHtml()
    {
        let previewHtml = '';
        const showQuestionFlagCount = <?= $show_question_flag_count ? 'true' : 'false'; ?>;
        let previewSectionCounter = 0;
        // 1. Loop through each Section Div
        $('.section-div').each(function() {
            previewSectionCounter++;
            //@mitesh@07072026#sub_sectionCloneStrip - Read full strip text (pill + sub-section) for preview modal after clone UI split
            const sectionName = $(this).find('.section-name').text().replace(/\s+/g, ' ').trim();
            const previewMainSectionName = $.trim($(this).attr('data-preview-main-section-name') || '');
            const previewSubSectionName = $.trim($(this).attr('data-preview-sub-section-name') || sectionName);
            const hasDistinctSubSectionHeader = previewMainSectionName !== '' && previewMainSectionName !== previewSubSectionName;
            const previewHeaderLabelHtml = hasDistinctSubSectionHeader
                ? `<div class="audit-main-sub-stack">
                        <div class="audit-main-section-header">
                            <span class="audit-main-section-text" title="${escapePreviewHtml(previewMainSectionName)}">${escapePreviewHtml(previewMainSectionName)}</span>
                        </div>
                        <div class="audit-sub-section-header">
                            <span class="audit-sub-section-text" title="${escapePreviewHtml(previewSubSectionName)}">${escapePreviewHtml(previewSubSectionName)}</span>
                        </div>
                   </div>`
                : `<div class="audit-main-section-header">
                        <!-- <span class="audit-section-number-badge">${previewSectionCounter}</span> -->
                        <!-- <i class="fa fa-folder-open-o"></i> -->
                        <span class="audit-main-section-text" title="${escapePreviewHtml(sectionName)}">${escapePreviewHtml(sectionName)}</span>
                   </div>`;
            // @Nilesh@18052026 - Count NA and RNC answers in the section
            const sectionNaCount = getSectionNaCount($(this));
            const sectionRncCount = getSectionRncCount($(this));

            const sectionNaCountMeta = getSectionNaCountMeta($(this));
            const sectionRncCountMeta = getSectionRncCountMeta($(this));
            const sectionTotalScore = getSectionTotalScore($(this));
            // end@Nilesh
            // #d6eded
            previewHtml += `
                <div class="preview-section-wrapper audit-section-group">
                    <div class="preview-section-header">
                        ${previewHeaderLabelHtml}
                    </div>
                    <div class="preview-section-body">
                        ${showQuestionFlagCount ? `
                        <div class="preview-section-counts">
                            ${sectionRncCountMeta.show ? `
                                <span class="preview-count-badge preview-count-rnc">
                                    <span class="count-label">${sectionRncCountMeta.label}:</span>
                                    <span class="count-value">${sectionRncCount}</span>
                                </span>
                            ` : ``}
                            ${sectionNaCountMeta.show ? `
                                <span class="preview-count-badge preview-count-na audit-na-badge">
                                    <span class="count-label">${sectionNaCountMeta.label}:</span>
                                    <span class="count-value">${sectionNaCount}</span>
                                </span>
                            ` : ``}
                            ${sectionTotalScore.show ? `
                                <span class="preview-count-badge preview-count-total preview-total-score-badge" data-fixed-score="1">
                                    <span class="count-label">Total Score:</span>
                                    <span class="count-value preview-total-score-value">${escapePreviewHtml(sectionTotalScore.text)}</span>
                                </span>
                            ` : ``}
                        </div>
                        ${getSectionTagScoreHtml($(this))}
                        ` : ``}`;

                // 2. Target the actual question rows inside the section
                let previewQuestionCounter = 0;
                $(this).find('.sectionQuestions .form-group').each(function() {
                    previewQuestionCounter++;
                    const labelElement = $(this).find('label').first();
                    const label = labelElement.text().replace('*', '').trim();
                    let value = '';

                    // Handle standard inputs (Text, Number, Date)
                    const input = $(this).find('input[type="text"], input[type="email"], input[type="number"], input[type="date"], textarea');
                    if (input.length > 0) {
                        value = input.val();

                    }
                    // Handle Dropdowns
                    const select = $(this).find('select');

                    //@mitesh@03022026#ApiMultipleSelect - Code changed for multiple selection dropdown
                    if (select.length > 0) {
                        if (!select.is(':visible')) {
                            // console.log("Skipping hidden or dynamic select:", select.attr('name'));
                        } else {
                            const selectedOptions = select.find('option:selected');
                            let values = [];

                            selectedOptions.each(function () {
                                const val = $(this).val();
                                if (val !== undefined && val !== null && String(val).trim() !== '') {
                                    values.push(val);
                                }
                            });

                            // Final value
                            value = values.length ? values.join(', ') : "";
                        }
                    }


                    // Handle Radio Buttons
                    const checkedRadio = $(this).find('input[type="radio"]:checked');

                    if (checkedRadio.length > 0) {
                        // 1. Get the clean text label
                        // We look for a label associated with this radio ID or the closest label wrapper
                        let radioId = checkedRadio.attr('id');
                        let labelText = "";
                        
                        if (radioId) {
                            // Look for <label for="radio_id">
                            labelText = $(`label[for="${radioId}"]`).text().trim();
                        }
                        
                        // 2. Fallback: If no 'for' label, check if radio is inside a label or has a sibling span
                        if (!labelText) {
                            // This clones the parent, removes any script tags, and then takes the text
                            let tempContainer = checkedRadio.closest('label, .radio-wrapper, .question-ans-options').clone();
                            tempContainer.find('script').remove(); // REMOVE THE SCRIPT TAG
                            labelText = tempContainer.text().trim();
                        }

                        // 3. Construct clean Preview HTML
                        // We use a checkmark icon instead of a real input to keep the preview clean
                        value = `<div class="preview-radio-selected">
                                    ${labelText}
                                </div>`;
                    }

                    // Handle Radio Buttons
                    // const radio = $(this).find('input[type="radio"]:checked');
                    // if (radio.length > 0) {
                    //     let radioHtml = radio.prop('outerHTML');
                    //     console.log(radioHtml);
                    //     // Often the label for a radio is a sibling span or label
                    //     value = radio.closest('label').text().trim() || radio.next().text().trim();
                    // }

                    // Handle Checkboxes
                    const checkboxes = $(this).find('input[type="checkbox"]:checked');
                    if (checkboxes.length > 0) {
                        let vals = [];
                        checkboxes.each(function() {
                            vals.push($(this).closest('label').text().trim() || $(this).next().text().trim());
                        });
                        value = vals.join(', ');
                    }

                    // Target the container for the specific question
                    const $questionContainer = $(this); 
                    let attachmentHtml = "";

                    // 1. Find Saved Images (Look for the specific image preview container)
                    const savedImages = $questionContainer.find('.image-container img, .imagepreviewdiv img');
                    savedImages.each(function() {
                        const src = $(this).attr('src');
                        if (src && !src.includes('default')) { // Avoid showing default placeholders
                            attachmentHtml += `
                                <div class="d-inline-block m-1 text-center">
                                    <img src="${src}" class="img-thumbnail" title="Click here to preview" onclick="showDetails(this.src)" style="width:70px;height:70px;object-fit:cover;border:2px solid #007bff;cursor:pointer;">
                                </div>`;
                        }
                    });

                    // 2. Find Saved Documents (Look for the "View Attachment" link)
                    const savedDocs = $questionContainer.find('a.view_attachment');
                    savedDocs.each(function() {
                        const href = $(this).attr('href');
                        if (href && href !== "#") {
                            let attachment = href.split(',');
                            attachment.forEach((fileName, index) => {
                                attachmentHtml += `
                                <div class="p-1 mb-1" style="border-left:3px solid #007bff; background:#f0f7ff;">
                                    <i class="fa fa-file-excel-o text-primary mr-2"></i>
                                    <strong><a href="${fileName}" target="_blank" rel="noopener noreferrer">View Attachment</a></strong>
                                </div>`;
                                if(index < attachment.length - 1) {
                                    attachmentHtml += `<br>`;
                                }
                            });
                        }
                    });

                    const allFileInputs = $questionContainer.find('input[type="file"]');
                    allFileInputs.each(function() {
                        const inputFiles = this.files;
                        if (inputFiles && inputFiles.length > 0) {
                            const fileNames = Array.from(inputFiles).map(f => f.name).join(', ');
                            //@Nilesh@31072026#DynamicRenamingAttachmentLabel - use custom label in audit preview if given
                            const $ansAttachDiv = $(this).closest('[id^="AnswerAttachmentDiv"]');
                            const previewAttachmentLabel = ($ansAttachDiv.length && $ansAttachDiv.data('attachment-label'))
                                ? $ansAttachDiv.data('attachment-label')
                                : 'Attachment';
                            
                            // We only show the "New" text if the preview isn't already handled by a browser preview
                            attachmentHtml += `
                                <div class="p-1 mb-1" style="border-left:3px solid #28a745; background:#f4fff6;">
                                    <i class="fa fa-paperclip text-success mr-2"></i>
                                    <small class="text-success">${previewAttachmentLabel}:</small> <strong>${fileNames}</strong>
                                </div>`;
                        }
                    });

                

                    // Find ALL file inputs within this section (Images and Attachments)
                    // const allFileInputs = $questionContainer.find('input[type="file"]');

                    // allFileInputs.each(function() {
                    //     const currentInput = $(this);
                    //     const inputFiles = currentInput[0].files; // Correct way to access the DOM element

                    //     // 1. Check for Image Previews (Generated after upload)
                    //     // We look for the sibling preview div of the current input
                    //     const imgPreview = currentInput.closest('div').find('.imagepreviewdiv img');
                        
                    //     if (imgPreview.length > 0) {
                    //         imgPreview.each(function() {
                    //             attachmentHtml += `
                    //                 <div class="d-inline-block m-1 text-center">
                    //                     <img src="${$(this).attr('src')}" class="img-thumbnail" style="width:70px;height:70px;object-fit:cover;">
                    //                 </div>`;
                    //         });
                    //     } 
                        
                    //     // 2. Check for Document Previews (The "Preview Attachment" link)
                    //     const docLink = currentInput.closest('div').find('a[id^="preview_ans_attachment_"]');
                    //     if (docLink.length > 0 && docLink.is(':visible')) {
                    //         const linkHref = docLink.attr('href');
                    //         const fileName = linkHref.split('/').pop(); // Gets the filename from URL
                    //         // attachmentHtml += `<div class="p-1"><i class="fa fa-file mr-2"></i>${fileName} (Uploaded)</div>`;
                    //         const fileNames = Array.from(inputFiles).map(f => f.name).join(', ');
                    //         attachmentHtml += `<div class="p-1"><i class="fa fa-paperclip mr-2"></i>${fileNames}</div>`;
                    //     }

                    //     // 3. Fallback: If file is selected but not yet uploaded/previewed
                    //     else if (inputFiles && inputFiles.length > 0) {
                    //         const fileNames = Array.from(inputFiles).map(f => f.name).join(', ');
                    //         attachmentHtml += `<div class="p-1"><i class="fa fa-paperclip mr-2"></i>${fileNames}</div>`;
                    //     }
                    // });

                    // Assign the final HTML to your value variable
                    if (attachmentHtml !== "") {
                        value += `<div class="preview-answer-wrapper">${attachmentHtml}</div>`;
                    }

                    // Only add to preview if a label exists and it's not a hidden field
                    if (label && label !== "" && !$(this).parents('.d-none').length) {
                        
                        let background_color = (value && value.trim() !== "") ? "#d6eded" : "#fcfcfc";
                        
                        previewHtml += `
                            <div class="preview-question-card audit-question-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="font-weight-bold text-dark audit-question-label"><span class="audit-question-number">${previewQuestionCounter}</span>${label}</span>
                                </div>
                                <div class="p-2 border rounded text-dark bg-white audit-answer-box" style="min-height: 38px; border-color: #ebedf2 !important; background-color:${background_color} !important;">
                                    ${value ? value : '<span class="text-muted"><i>No answer provided</i></span>'}
                                </div>
                            </div>`;
                    
                    }
                });

                previewHtml += `</div></div>`;
        });  
        
        return previewHtml;
    }

    function getSectionNaCount($section)
    {
        var activeNaCount = $section.find('.sectionQuestions .form-group .na-icon.active-icon').length;
        if (activeNaCount > 0) {
            return activeNaCount;
        }

        return $section.find('input[id^="is_na_id_"]').filter(function() {
            return $(this).val() == '1';
        }).length;
    }

    function getSectionRncCount($section)
    {
        var activeRncCount = $section.find('.sectionQuestions .form-group span[class*="RNCMarked_"].active-icon').length;
        if (activeRncCount > 0) {
            return activeRncCount;
        }

        return $section.find('input[id^="is_rnc_id_"]').filter(function() {
            return $(this).val() == '1';
        }).length;
    }

    function getSectionNaCountMeta($section)
    {
        var naLabels = [];
        $section.find('.sectionQuestions .form-group .na-icon').each(function() {
            var label = $.trim($(this).text());
            if ($.inArray(label, naLabels) === -1) {
                naLabels.push(label);
            }
        });

        var show = naLabels.length > 0 && naLabels.length <= 1;
        var label = show && naLabels.length == 1 && naLabels[0] !== '' ? naLabels[0] : 'NA';

        return {
            show: show,
            label: escapePreviewHtml(label)
        };
    }

    function getSectionRncCountMeta($section)
    {
        var showAttr = $section.attr('data-preview-rnc-count-show');
        var labelAttr = $section.attr('data-preview-rnc-count-label');

        if (typeof showAttr !== 'undefined') {
            labelAttr = $.trim(labelAttr || '');
            return {
                show: showAttr == '1',
                label: labelAttr != '' ? escapePreviewHtml(labelAttr) : 'RNC'
            };
        }

        var rncLabels = [];
        $section.find('.sectionQuestions .form-group span[class*="RNCMarked_"]').each(function() {
            var label = $.trim($(this).text());
            if ($.inArray(label, rncLabels) === -1) {
                rncLabels.push(label);
            }
        });

        var show = rncLabels.length > 0 && rncLabels.length <= 1;
        var label = show && rncLabels.length == 1 && rncLabels[0] !== '' ? rncLabels[0] : 'RNC';

        return {
            show: show,
            label: escapePreviewHtml(label)
        };
    }

    function getSectionTagScoreHtml($section)
    {
        var groupedTagScores = getSectionGroupedTagScores($section);
        if (!groupedTagScores.length) {
            return '';
        }

        var itemsHtml = groupedTagScores.map(function(group) {
            var tagLabel = group.tagName ? group.tagName : ('Tag ' + group.tagId);
            return `
                <span class="preview-tag-score-item">
                    <span class="tag-label">${escapePreviewHtml(tagLabel)}:</span>
                    <span class="tag-value">${escapePreviewHtml(formatPreviewScoreText(group.obtained, group.max))}</span>
                </span>
            `;
        }).join('');

        return `<div class="preview-tag-score-list">${itemsHtml}</div>`;
    }

    function getPreviewQuestionItem($meta)
    {
        var $questionItem = $meta.closest('[class*="question_item_"]');
        return $questionItem.length ? $questionItem : $meta.parent();
    }

    function getPreviewQuestionMaxScore($meta)
    {
        var $questionItem = getPreviewQuestionItem($meta);
        var fieldType = $.trim($meta.attr('data-field-type') || '');
        var maxScore = parseFloat($meta.attr('data-max-score'));

        if (fieldType === 'Scoring') {
            var sliderMax = parseFloat($questionItem.find('.range_slider').attr('data-slider-max'));
            if (!isNaN(sliderMax) && sliderMax > 0) {
                maxScore = sliderMax;
            }
        } else if (fieldType === 'Dropdown') {
            var dropdownMax = parseFloat($questionItem.find('select[maxqnum]').attr('maxqnum'));
            if (!isNaN(dropdownMax) && dropdownMax > 0) {
                maxScore = dropdownMax;
            }
        } else if (fieldType === 'Radio') {
            var radioMax = parseFloat($questionItem.find('input[type="radio"][maxqnum]').first().attr('maxqnum'));
            if (!isNaN(radioMax) && radioMax > 0) {
                maxScore = radioMax;
            }
        }

        return (!isNaN(maxScore) && maxScore > 0) ? maxScore : null;
    }

    function getPreviewQuestionObtainedScore($meta)
    {
        var $questionItem = getPreviewQuestionItem($meta);
        var fieldType = $.trim($meta.attr('data-field-type') || '');
        var questionUniqueId = $.trim($meta.attr('question-unique-id') || '');
        var obtainedScore = NaN;

        if (fieldType === 'Scoring') {
            var $slider = $questionItem.find('.range_slider[question-unique-id="' + questionUniqueId + '"]');
            obtainedScore = parseFloat($slider.val());
        } else if (fieldType === 'Dropdown') {
            var $selected = $questionItem.find('select[maxqnum] option:selected');
            obtainedScore = parseFloat($selected.attr('dropdownvalue'));
            if (isNaN(obtainedScore)) {
                var hiddenOptionValue = parseFloat($questionItem.find('[id^="fvf_main_field_option_value_"]').val());
                if (!isNaN(hiddenOptionValue)) {
                    obtainedScore = hiddenOptionValue;
                }
            }
        } else if (fieldType === 'Radio') {
            var $checked = $questionItem.find('input[type="radio"]:checked');
            obtainedScore = parseFloat($checked.attr('radiovalue'));
            if (isNaN(obtainedScore)) {
                var hiddenOptionValue = parseFloat($questionItem.find('[id^="fvf_main_field_option_value_"]').val());
                if (!isNaN(hiddenOptionValue)) {
                    obtainedScore = hiddenOptionValue;
                }
            }
        } else if (questionUniqueId && (questionUniqueId in totalScoreGivenAr)) {
            obtainedScore = parseFloat(totalScoreGivenAr[questionUniqueId]);
        }

        return isNaN(obtainedScore) ? null : obtainedScore;
    }

    function getPreviewQuestionScores($meta)
    {
        var questionUniqueId = $.trim($meta.attr('question-unique-id') || '');
        if (questionUniqueId && isQuestionNAMarked(questionUniqueId)) {
            return null;
        }

        var maxScore = getPreviewQuestionMaxScore($meta);
        if (maxScore === null) {
            return null;
        }

        var obtainedScore = getPreviewQuestionObtainedScore($meta);
        if (obtainedScore === null) {
            obtainedScore = 0;
        }

        return { obtained: obtainedScore, max: maxScore };
    }

    function getSectionGroupedTagScores($section)
    {
        var grouped = {};
        var processedQuestionIds = {};

        $section.find('.preview-tag-meta[question-unique-id]').each(function() {
            var $element = $(this);
            var questionUniqueId = $.trim($element.attr('question-unique-id') || '');
            if (!questionUniqueId || processedQuestionIds[questionUniqueId]) {
                return;
            }
            processedQuestionIds[questionUniqueId] = true;

            var tagId = $.trim($element.attr('data-universal-tag-id') || '');
            if (tagId === '') {
                tagId = $.trim($section.attr('data-preview-section-tag-id') || '');
            }
            if (tagId === '') {
                return;
            }

            var tagName = $.trim($element.attr('data-tag-name') || '');
            if (tagName === '') {
                tagName = $.trim($section.attr('data-preview-section-tag-name') || '');
            }

            var questionScores = getPreviewQuestionScores($element);
            if (!questionScores) {
                return;
            }

            if (!grouped[tagId]) {
                grouped[tagId] = { tagId: tagId, tagName: tagName, obtained: 0, max: 0 };
            } else if (!grouped[tagId].tagName && tagName) {
                grouped[tagId].tagName = tagName;
            }

            grouped[tagId].obtained += questionScores.obtained;
            grouped[tagId].max += questionScores.max;
        });

        return Object.keys(grouped).sort(function(a, b) {
            var an = parseFloat(a);
            var bn = parseFloat(b);
            if (!isNaN(an) && !isNaN(bn)) {
                return an - bn;
            }
            return a.localeCompare(b);
        }).map(function(tagId) {
            return grouped[tagId];
        });
    }

    function getSectionTotalScore($section)
    {
        var processedQuestionIds = {};
        var obtained = 0;
        var max = 0;

        $section.find('.preview-tag-meta[question-unique-id]').each(function() {
            var $meta = $(this);
            var questionUniqueId = $.trim($meta.attr('question-unique-id') || '');
            if (!questionUniqueId || processedQuestionIds[questionUniqueId]) {
                return;
            }
            processedQuestionIds[questionUniqueId] = true;

            var questionScores = getPreviewQuestionScores($meta);
            if (!questionScores) {
                return;
            }

            obtained += questionScores.obtained;
            max += questionScores.max;
        });

        if (max <= 0) {
            return { show: false, text: '' };
        }

        return { show: true, text: formatPreviewScoreText(obtained, max) };
    }

    function formatPreviewScoreText(obtainedScore, maxScore)
    {
        var safeObtained = !isNaN(obtainedScore) ? obtainedScore : 0;
        var safeMax = !isNaN(maxScore) ? maxScore : 0;
        var percentage = safeMax > 0 ? ((safeObtained / safeMax) * 100).toFixed(2) : '0.00';
        return formatPreviewScoreNumber(safeObtained) + '/' + formatPreviewScoreNumber(safeMax) + '(' + percentage + '%)';
    }

    function formatPreviewScoreNumber(value)
    {
        var parsedValue = parseFloat(value);
        if (isNaN(parsedValue)) {
            return '0';
        }
        if (Number.isInteger(parsedValue)) {
            return parsedValue.toString();
        }
        return parseFloat(parsedValue.toFixed(2)).toString();
    }

    function escapePreviewHtml(value)
    {
        return $('<div>').text(value).html();
    }

    //@mitesh@16072026#preview-all-sections-subsection - collect all rendered section ids from current page (normal + sub-sections)
    function getCurrentPageSectionIds()
    {
        var sectionIds = [];
        $('.section-div').each(function() {
            var className = $(this).attr('class') || '';
            var match = className.match(/\bsection-(\d+)\b/);
            if (match && match[1] && $.inArray(match[1], sectionIds) === -1) {
                sectionIds.push(match[1]);
            }
        });

        return sectionIds;
    }
</script>
<!-- @end@Nilesh -->

<!-- //@mitesh@09042026#preview-all-sections -->
<script>
    var isPreviewButtonClicked = false;
    $(document).on('click', '#btnPreviewAll', function() {
        isPreviewButtonClicked = true;
        let fvf_main_audit_id = "<?= $fvf_main_audit_id ?>";
        let fvf_main_form_id = "<?= $fvf_main_form_id ?>";
        $.ajax({
            url: "<?= base_url('admin/web/formviaform/main/form/preview-all') ?>",
            beforeSend: function(){
              $("#loading_ajax").show();  
            },
            complete: function(){
              $("#loading_ajax").hide();  
            },
            type: "POST",
            data: { 
                fvf_main_audit_id: fvf_main_audit_id,
                fvf_main_form_id: fvf_main_form_id
            },
            success: function(response) {
                response = JSON.parse(response);
                if(response.status){
                    $('#previewContent').html(response.view);
                    let currentSectionId = "<?= $fvf_section_id_audit ?>";
                    let currentSectionIds = getCurrentPageSectionIds();
                    let $existingSection = $();
                    let currentSectionPreviewHtml = getPreviewHtml();
                    let isEditAudit = '<?=$is_audit_edit?>';
                    if (currentSectionIds.length > 0) {
                        $.each(currentSectionIds, function(_, sectionId) {
                            $existingSection = $existingSection.add(`.preview_section_${sectionId}`);
                        });
                    } else {
                        $existingSection = $(`.preview_section_${currentSectionId}`);
                    }

                    if ($existingSection.length) {
                        // Replace first occurrence
                        $existingSection.first().replaceWith(currentSectionPreviewHtml);

                        // Remove remaining duplicates
                        $existingSection.not(':first').remove();
                    } else {
                        $('#previewContent').append(currentSectionPreviewHtml);
                    }

                    $('#previewModal').modal('show');
                }
                else
                {
                    let currentSectionPreviewHtml = getPreviewHtml();
                    $('#previewContent').html(currentSectionPreviewHtml);
                    $('#previewModal').modal('show');
                }
            }
        });
    });
</script>
<!-- //end@mitesh@09042026#preview-all-sections -->
<script>
    // @mitesh@02032026#SectionWiseNA
    function add_na_section(fvf_section_id)
    {
        let is_na_marked = $(".section_na_"+fvf_section_id).attr("is-na-marked");
        if(is_na_marked)
        {
            $(".section-" + fvf_section_id).find(".na-icon").each(function(){
                if ($(this).closest('.disableAllInputs').length) { //@mitesh@18062026#MultiUserSecondaryForm - skip read-only draft questions
                    return;
                }
                if($(this).hasClass('active-icon'))
                {
                    $(this).trigger('click');
                }
            });
            $(".section_na_"+fvf_section_id).removeAttr("is-na-marked").css('background-color','').css('color','#000');

            /*
            swal.fire({
                title: 'Are you sure?',
                text: 'You want to unmark all NA',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes!'
            }).then((result) => {
                if (result.isConfirmed) {
                    
                    // $(".section-" + fvf_section_id)
                    //     .find("input, select, textarea, button, fieldset, i,span").not("input:hidden").not(".section_na_"+fvf_section_id)
                    //     .prop("disabled", false).css('pointer-events','all').css('opacity','1').val("");

                    // $(".section-" + fvf_section_id).find(".is_na_hidden").val(0);
                    // $(".section-" + fvf_section_id).find(".na-icon").removeClass('active-icon');
                    

                    $(".section-" + fvf_section_id).find(".na-icon").each(function(){
                        if($(this).hasClass('active-icon'))
                        {
                            $(this).trigger('click');
                        }
                    });
                    $(".section_na_"+fvf_section_id).removeAttr("is-na-marked").css('background-color','').css('color','#000');
                }
            });
            */
        }
        else
        {
            $(".section-" + fvf_section_id).find(".na-icon").each(function(){
                if ($(this).closest('.disableAllInputs').length) { //@mitesh@18062026#MultiUserSecondaryForm - skip read-only draft questions
                    return;
                }
                if(!$(this).hasClass('active-icon'))
                {
                    $(this).trigger('click');
                }
            });

            $(".section_na_"+fvf_section_id).attr("is-na-marked",true).css('background-color','#f00a1d').css('color','#fff');
            
            /*
            swal.fire({
                title: 'Are you sure?',
                text: 'You want to mark all applicable checkpoints in this section as NA?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes!'
            }).then((result) => {
                if (result.isConfirmed) {
                    
                    // $(".section-" + fvf_section_id)
                    //     .find("input, select, textarea, button, fieldset, i,span").not("input:hidden").not(".section_na_"+fvf_section_id)
                    //     .prop("disabled", true).css('pointer-events','none').css('opacity','0.5').val("");

                    // $(".section-" + fvf_section_id).find(".is_na_hidden").val(1);
                    // $(".section-" + fvf_section_id).find(".error, [id^='radio-button-error']").text("");
                    // $(".section-" + fvf_section_id).find(".na-icon").removeClass('active-icon');
                    
                    $(".section-" + fvf_section_id).find(".na-icon").each(function(){
                        if(!$(this).hasClass('active-icon'))
                        {
                            $(this).trigger('click');
                        }
                    });

                    $(".section_na_"+fvf_section_id).attr("is-na-marked",true).css('background-color','#f00a1d').css('color','#fff');
                }
            });  
            */ 
        }
    }
</script>
<!-- //@mitesh@09042026#preview-all-sections -->
<!-- @Nilesh@15052026## marked as N/A if section is fully marked -->
<script>
    var is_mark_na_clicked = "<?= $is_mark_na ?? 0 ?>";
    $(document).ready(function() {
        if(is_mark_na_clicked == 1)
        {
            // Execute your default function with the PHP dynamic ID
            add_na_section('<?= $fvf_section_id_audit ?? '' ?>');

            // Smooth scroll to the bottom of the webpage
            $("html, body").animate({ scrollTop: $(document).height() }, "slow");
            
        }
    });
</script>
<!-- //end@mitesh@09042026#preview-all-sections -->

<!-- @end@Nilesh -->
<?php
//JS code for setup infra
$this->load->view('form_via_form/webaudit/main/v3/infra_question_js');
$this->load->view('form_via_form/webaudit/main/v3/file_upload_js');
#@mitesh@05022024
$this->load->view('form_via_form/webaudit/main/v3/common_jscode');
?>
