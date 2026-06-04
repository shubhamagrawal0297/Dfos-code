<?php //$this->load->view("layout/header"); 
?>
<?php $other_data = $activity_details->other_data;
$formID = $other_data->fvf_main_form_id; //@shraddha@23052024- get form id
$audit_detail = $activity_details->audit_detail;
$showQuestionFlagCount = isset($other_data->is_audit_question_flag_count) && $other_data->is_audit_question_flag_count == 1;
?>
<style>
    .edit_icon {
        float: right;
        cursor: pointer;
        font-size: 20px;
    }

    .ncBorder {
        padding: 10px;
        border: 4px solid red !important;
    }

    .ncBorderGreen {
        padding: 10px;
        border: 4px solid green !important;
    }

    .ncGreen {
        background: green !important;
        color: white;
    }

    .ncRed {
        background: red !important;
        color: white;
    }

    .icon-down-normal {
        color: #575962 !important
    }

    .icon-down-white {
        color: #fff !important
    }

    .ref-pending {
        background-color: orange;
        color: white;
    }

    .ref-draft {
        background-color: #64C9FA;
        color: white;
    }

    .ref-submitted {
        background-color: #598527;
        color: white;
    }

    .repeat-section-btn{
        float: right;
        background: lightgray;
    }
    .answer-value-cls{
        word-wrap: break-word;
    }
    .nextlevelquestion-div{
        padding: 10px;
        border: 2px solid #d8d8d8ff;
        border-radius: 5px;
        margin-top: 10px;
        background-color: #f9f9f9;
    }
    .btn-inline {
        display: inline-block;
        margin-right: 6px;
    }
    .section-count-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        /* margin: 16px 0 18px; */
        margin-bottom: 18px;
        padding-left: 15px;
    }
    .section-count-btn {
        min-width: 110px;
        border: 0;
        border-radius: 6px;
        padding: 8px 18px;
        font-size: 16px;
        font-weight: 700;
        text-align: center;
        cursor: default;
    }
    .section-count-rnc {
        background: #eaf3ff;
        color: #006bff;
    }
    .section-count-na {
        background: #fff0e3;
        color: #ff6b1a;
    }
    .section-count-number {
        color: #173b63;
        margin-left: 10px;
    }
    #m_accordion_6 .m-accordion__item-head .m-accordion__item-mode.section-score-mode {
        white-space: nowrap;
        padding-right: 20px;
        text-align: right;
        vertical-align: middle;
    }
    #m_accordion_6 .m-accordion__item-head .section-score-detail-badge {
        display: inline-block;
        vertical-align: middle;
        margin-right: 12px;
        font-size: 13px;
        font-weight: 600;
        color: #575962;
        line-height: 1.4;
    }
    #m_accordion_6 .m-accordion__item-head.ncRed .section-score-detail-badge,
    #m_accordion_6 .m-accordion__item-head.ncGreen .section-score-detail-badge {
        color: #fff;
    }
    #m_accordion_6 .m-accordion__item-head .m-accordion__item-mode.section-score-mode > i {
        display: inline-block;
        vertical-align: middle;
        margin-right: 0;
    }
</style>

<?php if ($other_data->infra_object) : ?>
    <div class="row detailblock">
        <!-- <div class="detailblock"> -->
        <!-- <label class="col-md-12"><strong>Infra Data</strong></label> -->
        <div class="row col-md-10">
            <?php foreach ($other_data->infra_object as $infra_key => $infra_value) { ?>
                <!-- shraddha@17062024- show Proxy Date in month and year format -->
                <!-- #proxydate@maulik@11072024 - showing proxydate value -->
                <p class="col-md-6"><strong><?= $infra_key; ?></strong> <?= $infra_value; ?></p>
                <!-- end@maulik -->
            <?php } ?>
            <?php if ($other_data->approval_data->approve_status_name) { ?>
                <p class="col-md-6"><strong><?= $labelData->approval_status_details ?></strong> <?= $other_data->approval_data->approve_status_name; ?></p>
            <?php } ?>
            <?php if ($other_data->approval_data->approve_date != '0000-00-00 00:00:00' && $other_data->approval_data->approve_date != '' && isset($labelData->approval_date_details)) : ?>
                <p class="col-md-6"><strong><?= $labelData->approval_date_details ?></strong> <?= $other_data->approval_data->approve_date; ?></p>
            <?php endif; ?>
            <?php if ($other_data->approval_data->approver_name && isset($labelData->approved_by_details)) : ?>
                <p class="col-md-6"><strong><?= $labelData->approved_by_details ?></strong> <?= $other_data->approval_data->approved_by_name; ?></p>
            <?php endif; ?>
            <?php if ($other_data->approval_data->approver_remark && isset($labelData->approval_remark_details)) : ?>
                <p class="col-md-6"><strong><?= $labelData->approval_remark_details; ?></strong> <?= $other_data->approval_data->approver_remark; ?></p>
            <?php endif; ?>

            <?php if ($other_data->approval_data->is_approval_history == 1) : ?>
                <p class="col-md-6"><strong>Approval history : </strong><button class="btn btn-primary" data-toggle="modal"
                        data-target="#approvalhistorymodel">Approval history</button></p>
                <div class="modal fade" id="approvalhistorymodel" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Approval History</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="max-height: 300px; overflow-y: auto;">
                                <div class="ahistory col-md-12">
                                    <?php foreach ($approvalhistory as $avalue) : ?>
                                        <div class="ahistory-section col-md-12"
                                            style="margin-top: 10px;box-shadow: 1px 1px 4px 1px;padding: 8px;">
                                            <?php if (isset($labelData->approval_status_details)) { ?>
                                                <p><strong><?= $labelData->approval_status_details ?></strong> <?= $avalue->approve_status_name; ?></p>
                                            <?php }
                                            if (isset($labelData->approved_by_details)) { ?>
                                                <p><strong><?= $labelData->approved_by_details ?></strong> <?= $avalue->approved_by; ?></p>

                                            <?php }
                                            if (isset($labelData->approval_remark_details)) { ?>
                                                <p><strong><?= $labelData->approval_remark_details ?></strong> <?= $avalue->approver_remark; ?></p>
                                            <?php }
                                            if (isset($labelData->approval_date_details)) { ?>
                                                <p><strong><?= $labelData->approval_date_details ?></strong> <?= $avalue->approval_date; ?></p>
                                            <?php } ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endif; ?>
        </div>

        <?php if (isset($labelData->audit_qr_details)) : ?>
            <div class="col-md-2">
                <a href="javascript:void(0)" onclick="showAuditQRcode('<?= $other_data->fvf_main_audit_id ?>')">
                    <img src="<?= $other_data->auditQRcode ?>" alt="" width='100px'>
                </a>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
<div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_6" role="tablist">
    <?php
    foreach ($audit_detail as $keys => $audit_data) {
        //@kiran@04062024#repeatsectiondetail - Bug - Repeat section showing data in single section
        $fvf_section_id_new = $audit_data->fvf_section_id . $keys;
        $sectionColorClass = $audit_data->section_nc_status == 1 ? 'ncRed' : ($audit_data->section_nc_status == 2 ? 'ncGreen' : '');
        $iconClass = $audit_data->section_nc_status == 0 ? 'icon-down-normal' : 'icon-down-white';

        // @Nilesh@29052026## - Show NA and RNC count at section level
        $sectionNaCount = 0;
        $sectionRncCount = 0;
        $sectionNaLabels = [];
        $sectionRncLabels = [];
        $sectionHasNaQuestion = false;
        $sectionHasRncQuestion = false;

        if (is_array($audit_data->question_answers)) {
            foreach ($audit_data->question_answers as $countQuestion) {
                if (isset($countQuestion->question_is_na) && $countQuestion->question_is_na == 1) {
                    $sectionHasNaQuestion = true;
                    $sectionNaLabels[] = isset($countQuestion->fvf_main_field_na_name) ? trim($countQuestion->fvf_main_field_na_name) : '';
                }

                if (isset($countQuestion->question_is_rnc) && $countQuestion->question_is_rnc == 1) {
                    $sectionHasRncQuestion = true;
                    $sectionRncLabels[] = isset($countQuestion->fvf_main_field_rnc_name) ? trim($countQuestion->fvf_main_field_rnc_name) : '';
                }

                $questionNaLabel = isset($countQuestion->fvf_main_field_na_name) && trim($countQuestion->fvf_main_field_na_name) !== '' ? trim($countQuestion->fvf_main_field_na_name) : 'NA';
                $answerValue = isset($countQuestion->answer) ? trim((string) $countQuestion->answer) : '';
                $isSavedAsNaAnswer = isset($countQuestion->question_is_na) && $countQuestion->question_is_na == 1 && (strcasecmp($answerValue, $questionNaLabel) === 0 || strcasecmp($answerValue, 'NA') === 0);

                if ((isset($countQuestion->is_na) && $countQuestion->is_na == 1) || $isSavedAsNaAnswer) {
                    $sectionNaCount++;
                }

                if (isset($countQuestion->is_rnc) && $countQuestion->is_rnc == 1) {
                    $sectionRncCount++;
                }
            }
        }

        $sectionNaUniqueLabels = array_values(array_unique($sectionNaLabels));
        $showSectionNaCount = $sectionHasNaQuestion && count($sectionNaUniqueLabels) == 1;
        $sectionNaCountLabel = $showSectionNaCount && $sectionNaUniqueLabels[0] !== '' ? $sectionNaUniqueLabels[0] : 'NA';

        $sectionRncUniqueLabels = array_values(array_unique($sectionRncLabels));
        $showSectionRncCount = $sectionHasRncQuestion && count($sectionRncUniqueLabels) == 1;
        $sectionRncCountLabel = $showSectionRncCount && $sectionRncUniqueLabels[0] !== '' ? $sectionRncUniqueLabels[0] : 'RNC';
        // end of @Nilesh@29052026
    ?>
        <div class="m-accordion__item">
            <div class="m-accordion__item-head collapsed <?= $sectionColorClass ?>" role="tab" id="m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_head" onclick="scrollToOpenedHeader(this)" data-toggle="collapse"
                href="#m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_body" aria-expanded="false">
                <span class="m-accordion__item-title">
                    <?= $audit_data->fvf_section_name; ?>
                </span>
                <span class="m-accordion__item-mode section-score-mode">
                    <?php if (!empty($other_data->is_sectionwise_score_detail) && !empty($audit_data->section_score_display)) { ?>
                        <span class="section-score-detail-badge" title="Section obtained score"><?= htmlspecialchars($audit_data->section_score_display, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php } ?>
                    <i class="la la-plus <?= $iconClass ?>"></i>
                </span>
            </div>

            <div class="m-accordion__item-body collapse" id="m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_body" class=" " role="tabpanel"
                aria-labelledby="m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_head" data-parent="#m_accordion_6"
                style="padding-top: 11px;">
                <?php
                $lastIndex = is_array($audit_data->question_answers) ? (count($audit_data->question_answers) - 1) : 0;
                $currentIndex = 0;
                // // @Nilesh@29052026## - Show NA and RNC count at section level
                if ($showQuestionFlagCount && ($showSectionRncCount || $showSectionNaCount)) :
                ?>
                    <div class="section-count-actions">
                        <?php if ($showSectionRncCount) : ?>
                            <button type="button" class="section-count-btn section-count-rnc">
                                <?= htmlspecialchars($sectionRncCountLabel, ENT_QUOTES, 'UTF-8'); ?>:<span class="section-count-number"><?= $sectionRncCount; ?></span>
                            </button>
                        <?php endif; ?>
                        <?php if ($showSectionNaCount) : ?>
                            <button type="button" class="section-count-btn section-count-na">
                                <?= htmlspecialchars($sectionNaCountLabel, ENT_QUOTES, 'UTF-8'); ?>:<span class="section-count-number"><?= $sectionNaCount; ?></span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php
                endif;
                // end of @Nilesh@29052026
                foreach ($audit_data->question_answers as $value) { 
                    // echo "<pre>";
                    // print_r($value);
                    // echo "</pre>";
                    
                    ?>
                    <div class="col-md-12">
                        <!-- <div class="<?= ($value->is_nc_marked == '1') ? 'ncBorder nc' . $other_data->fvf_main_audit_id : '' ?>" rel="<?= $value->fvf_main_ans_id; ?>"> -->
                        <div class="<?= ($value->is_nc_marked == '1') ? (($value->task_status == '2') ? 'ncBorderGreen' : 'ncBorder') : '' ?> <?= $value->is_nc_marked == 1 ? 'nc' . $other_data->fvf_main_audit_id : '' ?>"
                            rel="<?= $value->fvf_main_ans_id; ?>">
                            <?php
                            //&& $page_screen=='audit_detail' @kiran@28062024 - Condition removed now all edit icon will be visible in all screen
                            if ($value->is_edit_icon) : ?>
                                <i class="edit_icon audit_edit_btn<?= $other_data->fvf_main_audit_id; ?> fa fa-edit" style="z-index:2" rel="<?= $value->fvf_main_ans_id; ?>" sectionID="<?= $fvf_section_id_new; ?>" id="goto<?= $value->fvf_main_ans_id; ?>"></i>
                            <?php endif; ?>
                            <!-- @shraddha24052024- add sectionID attr -->
                            
                            <?php 
                                //@kiran@03102025 - Hide question label if it is repeat question
                                if(!$value->question_repeat_id): 
                            ?>
                            <p class="mb-2"><strong><?= $labelData->app_question ?> <?= $value->fvf_main_field_name; ?> </strong></p>
                            <?php 
                                endif;
                            ?>

                            <?php if ($value->fvf_main_field_type == "Attachment") : ?>
                                <?php

                                // echo "<pre>";
                                // print_r($value);
                                // echo "</pre>";

                                ?>
                                <p><strong><?= $labelData->app_answer ?></strong>
                                    <?php
                                    if (!$value->is_na) {
                                        if ($value->answer) {
                                            //@mitesh@25022024#MultipleAttachment
                                            $multipleAttachment = explode(",", $value->answer);
                                            // echo "<pre>";
                                            // print_r($multipleAttachment);
                                            // echo "</pre>";
                                            foreach ($multipleAttachment as $ma) {
                                                if (basename($ma)) { #@mitesh@03032025-If attachment as valid filename then it will shown below
                                            ?>
                                                    <a href="<?= $ma; ?>" target="_blank">View Attachment</a><br>
                                        <?php
                                                }
                                            }
                                        }
                                    } else {
                                        ?>
                                        <?= $value->answer; ?>
                                    <?php
                                    }
                                    ?>
                                </p>
                            <?php elseif ($value->fvf_main_field_type == 'MultipleImage' && $value->answer && $value->answer != 'NA') : ?>
                                <?php $multi_ans = explode(',', $value->answer);
                                foreach ($multi_ans as $img_url) :
                                ?>
                                    <a class="ml-2" title="Click here to preview" href="javascript:void(0)" onclick="showDetails('<?= $img_url; ?>')"><img src="<?= $img_url; ?>" width="100"></a>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <p><strong><?= $labelData->app_answer ?></strong> <span
                                        style="color:<?= $value->is_answer_color; ?>" class="answer-value-cls"><?= $value->answer; ?></span></p><!--@kiran@28052025-answer-value-cls -->
                            <?php endif; ?>

                            <?php
                            //@mitesh@19092025#ShowAnswerSubmittedBy
                            if($value->answer_submitted_by_name)
                            {
                            ?>
                            <p><strong><?= $labelData->answer_submitted_by ?></strong>
                                <?= $value->answer_submitted_by_name; ?>
                            </p>
                            <?php
                            }
                            ?>

                            <?php if ($value->answer_remark !== '') : ?>
                                <!-- <p><strong>Remark : </strong><?= $value->answer_remark; ?></p> -->
                                <!-- @kiran@03072025#feature_answer_remark_label_web -->
                                <p><strong><?=$value->answer_remark_label ? $value->answer_remark_label : 'Remark :';?> </strong><?= $value->answer_remark; ?></p>
                                <!-- end -->
                            <?php endif; ?>

                            <?php if ($value->is_nc_marked): ?>
                                <?php
                                    $task_assigned_by        = isset($value->task_assigned_by) && $value->task_assigned_by ? $value->task_assigned_by->name : '';
                                    $task_responsibility_name = isset($value->task_responsibility_name) && $value->task_responsibility_name ? $value->task_responsibility_name->name : '';
                                ?>

                                <table class="table table-bordered table-sm table-responsive mt-2 mb-2">
                                    <thead class="table-dark text-white">
                                        <tr>
                                            <?php if ($task_assigned_by): ?>
                                                <th>Assigned By</th>
                                            <?php endif; ?>

                                            <?php if ($task_responsibility_name): ?>
                                                <th>Responsibility</th>
                                            <?php endif; ?>

                                            <?php if ($value->task_target_date): ?>
                                                <th>Target Date</th>
                                            <?php endif; ?>

                                            <?php if ($value->task_remark): ?>
                                                <th>NC Remark</th>
                                            <?php endif; ?>

                                            <!-- //@kiran@25092025#ShowTaskDetailsInAuditDetail - Show approval and NC closure data -->
                                            <?php 
                                                if(!empty($value->nc_closuredata)) : 
                                                    foreach($value->nc_closuredata as $nckey => $closureData):
                                            ?>
                                                <th><?=$closureData->fvf_main_field_name;?>
                                                <!-- @kiran@08102025#ncassigntab_itc - Show closure image in nc detail activity -->
                                                <?php if($closureData->answer_image):?>
                                                    <th>Closure Image</th>
                                                <?php endif;?>
                                                <!-- end@kiran -->
                                            <?php endforeach; endif;?>
                                            <!-- end -->

                                            <?php if ($value->task_status_name): ?>
                                                <th>NC Status</th>
                                            <?php endif; ?>

                                            <?php if ($value->task_completion_date): ?>
                                                <th>Completion Date</th>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($value->task_completion_image)): ?>
                                                <th class="text-center">Completion Image</th>
                                            <?php endif; ?>

                                            <!-- //@kiran@25092025#ShowTaskDetailsInAuditDetail - NC Show approval -->
                                            <?php 
                                                if(!empty($value->nc_approvaldata)) : 
                                            ?>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action By</th>
                                                <th class="text-center">Remark</th>
                                                <th class="text-center">Date</th>
                                            <?php endif;?>
                                            <!-- end -->
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <?php if ($task_assigned_by): ?>
                                                <td><?= $task_assigned_by; ?></td>
                                            <?php endif; ?>

                                            <?php if ($task_responsibility_name): ?>
                                                <td><?= $task_responsibility_name; ?></td>
                                            <?php endif; ?>

                                            <?php if ($value->task_target_date): ?>
                                                <td><?= $value->task_target_date; ?></td>
                                            <?php endif; ?>

                                            <?php if ($value->task_remark): ?>
                                                <td><?= $value->task_remark; ?></td>
                                            <?php endif; ?>

                                            <!-- //@kiran@25092025#ShowTaskDetailsInAuditDetail - Show approval and NC closure data -->
                                            <?php
                                                if(!empty($value->nc_closuredata)) : 
                                                    foreach($value->nc_closuredata as $nckey => $closureData):
                                            ?>
                                                <td>
                                                    <?=$closureData->answer;?>
                                                </td>
                                                <!-- @kiran@08102025#ncassigntab_itc - Show closure image in nc detail activity -->
                                                <?php if ($closureData->answer_image) : ?>
                                                    <td>
                                                        <?php
                                                        $multi_ans = explode(',', $closureData->answer_image);
                                                        foreach ($multi_ans as $img_url) :
                                                        ?>
                                                            <a href="<?= $img_url; ?>" target="_blank"><img class="cursor-pointer" src="<?= $img_url; ?>" width="100"></a>
                                                        <?php
                                                        endforeach;
                                                        ?>
                                                    </td>
                                                <?php endif; ?>
                                                <!-- end@kiran@08102025 -->

                                            <?php endforeach; endif;?>
                                            <!-- end -->

                                            <?php if ($value->task_status_name): ?>
                                                <td><?= $value->task_status_name; ?></td>
                                            <?php endif; ?>

                                            <?php if ($value->task_completion_date): ?>
                                                <td><?= $value->task_completion_date !='0000-00-00 00:00:00' ? $value->task_completion_date : ''; ?></td>
                                            <?php endif; ?>

                                            <?php if (!empty($value->task_completion_image)): ?>
                                                <td class="text-center">
                                                    <img title="Click here to preview"
                                                        onclick="showDetails('<?= $value->task_completion_image; ?>')"
                                                        style="border: 1px solid black; cursor: pointer;"
                                                        src="<?= $value->task_completion_image; ?>" width="100" height="100">
                                                </td>
                                            <?php endif; ?>

                                            <!-- //@kiran@25092025#ShowTaskDetailsInAuditDetail - NC Show approval -->
                                            <?php 
                                                if(!empty($value->nc_approvaldata)) : 
                                            ?>
                                                <td class="text-center"><?=$value->nc_approvaldata->nc_approve_status == 1 ? 'Approved' : 'Rejected';?></td>
                                                <td class="text-center"><?=$value->nc_approvaldata->nc_approvedby_name;?></td>
                                                <td class="text-center"><?=$value->nc_approvaldata->nc_approver_remark;?></td>
                                                <td class="text-center"><?=$value->nc_approvaldata->nc_approval_date;?></td>
                                            <?php endif;?>
                                            <!-- end -->
                                            
                                        </tr>
                                    </tbody>
                                </table>
                            <?php endif; ?>


                            <?php if ($value->answer_number_value) : ?>
                                <p><strong><?=$value->number_value_label?$value->number_value_label:'Number Value'?> : </strong><?= $value->answer_number_value; ?></p>
                            <?php endif; ?>


                            <!-- @Maulik@24-06-2024 - show attachment -->
                            <?php if ($value->answer_attachment && $value->answer_attachment_fileurl) : ?>
                                <p><strong>Attachment : </strong>
                                    <?php
                                    if (!empty($value->answer_attachment_fileurl)) {
                                    ?>
                                        <a href="<?= $value->answer_attachment_fileurl; ?>" target="_blank">View Attachment</a>
                                    <?php
                                    }
                                    ?>
                                </p>
                            <?php endif; ?>
                            <!-- end -->
                            <?php if ($value->fvf_main_field_type == 'Material') : ?>
                                <p><strong>Qty : </strong><?= $value->is_value; ?></p>
                            <?php endif; ?>

                            <?php if ($value->answer_image) : ?>
                                <p>
                                    <strong>Answer Image : </strong><br>
                                    <?php
                                    $multi_ans = explode(',', $value->answer_image);
                                    foreach ($multi_ans as $img_url) :
                                    ?>
                                        <img class="cursor-pointer" onclick="showDetails('<?= $img_url; ?>')" src="<?= $img_url; ?>" width="100">
                                    <?php
                                    endforeach;
                                    ?>
                                </p>
                            <?php endif; ?>

                            <div class="mt-3">
                                <?php if ($value->option_audit) : ?>
                                    <button type="button" class="btn btn-primary btn-sm btn-inline"
                                        onclick="return viewoptionaudit(event,'<?= $value->fvf_main_ans_id; ?>')">View
                                    </button>
                                <?php endif; ?>

                                <?php
                                if($value->is_repeat_question_btn == 1)
                                {
                                    $section_repeat_id_repeatqn = $audit_data->section_repeat_id;
                                    ?>
                                    <a href="<?=$redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $formID . "?fvf_main_audit_id=".$auditId."&fvf_section_id=".$audit_data->fvf_section_id."&fvf_main_field_id=".$value->fvf_main_field_id."&section_repeat_id={$audit_data->section_repeat_id}&section_repeat_id_repeatqn={$section_repeat_id_repeatqn}&last_question_repeat_id={$value->last_question_repeat_id}&backbtn=" . ($current_url);?>&reference_screen_name=audit_detail_screen">
                                        <button type="button" class="btn btn-sm btn-success btn-inline" >
                                            <i class="fa fa-plus mr-2"></i><?=$value->repeat_question_label?>
                                        </button>
                                    </a>
                                    <?php
                                }
                                ?>
                            </div>

                            <?php if ($value->option_audit) : ?>
                                <div id="optionaudit<?= $value->fvf_main_ans_id; ?>" style="display: none;">
                                    <?php
                                    foreach ($value->option_audit as $key_opa => $value_opa) :
                                    ?>
                                        <div class="detailblock mt-3">
                                            <p>
                                                <strong><?= $labelData->app_question ?></strong> <?= $value_opa->opt_question_name; ?>

                                                <?php if ($value_opa->is_edit_icon_hideqn) : ?>
                                                    <i class="edit_icon audit_hide_edit_btn fa fa-edit"
                                                        rel="<?= $value_opa->fvf_main_op_quest_audit_id; ?>"
                                                        data-rel="<?= $other_data->fvf_main_audit_id; ?>"></i></button>
                                                <?php endif; ?>
                                            </p>
                                            <?php if ($value_opa->answer_type == "Image") : ?>
                                                <p><strong><?= $labelData->app_answer ?></strong>
                                                    <a href="javascript:void(0)" onclick="showDetails('<?= $value_opa->fvf_main_op_quest_answer; ?>')"><img src="<?= $value_opa->fvf_main_op_quest_answer; ?>" width="100"></a>
                                                </p>
                                            <?php else : ?>
                                                <p><strong><?= $labelData->app_answer ?></strong> <?= $value_opa->fvf_main_op_quest_answer; ?></p>
                                            <?php endif; ?>

                                             <?php if($value_opa->answer_remark) : //@mitesh@24072025#NextLevelHiddenQuestionRemark ?>
                                                <!-- @kiran@03072025#feature_answer_remark_label_web -->
                                                <p><strong><?=$value->answer_remark_label ? $value->answer_remark_label : 'Remark :';?> </strong><?= $value_opa->answer_remark; ?></p>
                                                <!-- end -->
                                            <?php endif; ?>

                                            <?php
                                            if($value_opa->next_level_question_data) //@mitesh@02072025#HiddenQuestionDrillDown - Show hidden drilldown answers
                                            {
                                                $nextLevelHiddenData = $value_opa->next_level_question_data;
                                                ?>
                                                <div class="detailblock mt-4 nextlevelquestion-div">
                                                    <?php
                                                    foreach($nextLevelHiddenData as $hiddenDrilldown)
                                                    {
                                                        ?>
                                                        
                                                        <p class="mt-4">
                                                            <strong><?= $labelData->app_question ?></strong> <?= $hiddenDrilldown->opt_question_name; ?>
                                                        </p>
                                                        <?php if ($hiddenDrilldown->answer_type == "Image") :
                                                            ?>
                                                            <p><strong><?= $labelData->app_answer ?></strong>
                                                                <a href="javascript:void(0)" onclick="showDetails('<?= $hiddenDrilldown->fvf_main_op_quest_answer; ?>')"><img src="<?= $hiddenDrilldown->fvf_main_op_quest_answer; ?>" width="100"></a>
                                                            </p>
                                                        <?php else : ?>
                                                            <p><strong><?= $labelData->app_answer ?></strong> <?= $hiddenDrilldown->fvf_main_op_quest_answer; ?></p>
                                                        <?php endif; ?>

                                                        <?php
                                                        if ($hiddenDrilldown->answer_remark) : ?>
                                                            <!-- @kiran@03072025#feature_answer_remark_label_web -->
                                                            <p><strong><?=$value->answer_remark_label ? $value->answer_remark_label : 'Remark :';?> </strong><?= $hiddenDrilldown->answer_remark; ?></p>
                                                            <!-- end -->
                                                        <?php endif; ?>
                                                        <?php
                                                    }  
                                                    ?>
                                                </div>
                                                <?php  
                                                }

                                            ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php
                            //@mitesh@27052025#AllowEditSecondaryForm
                            
                            //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection
                            /**
                             * repeat section button is also visible on question listing screen 
                             * when repeat seciton is on and when we show previously filled section details 
                             * so make it conditional like if this common page called from audit_list scren 
                             * then dont show repeat section button
                             */
                            $showRepeatButton = true;
                            $call_from_screen = isset($call_from) ? $call_from : '';
                            if($call_from_screen == 'audit_screen')
                            {
                                $showRepeatButton = false;
                            }
                            if(isset($audit_data->allow_add_repeat_section) && $audit_data->allow_add_repeat_section == 1 && $audit_data->is_repeat_section == 1 && ($currentIndex === $lastIndex) && $showRepeatButton)
                            {
                                $repeatLabel = $audit_data->is_repeat_label??'Repeat Section'; //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
                                $last_section_repeat_id = $audit_data->last_section_repeat_id;
                                //@mitesh@27042026#linked_mainaudit_id_repeat_section_bug - added linked_mainaudit_id
                                $redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $formID . "?linked_mainaudit_id=" . $audit_data->linked_mainaudit_id."&fvf_main_audit_id=".$auditId."&fvf_section_id=".$audit_data->fvf_section_id."&reference_screen_name=secondary_form&is_detailbtn_form=1&redirect=tasktome_secondary&last_section_repeat_id=".$last_section_repeat_id."&repeat_section=1&backbtn=" . ($current_url);
                                ?>
                                <p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <a href="<?=$redirectionUrl?>">
                                            <button type="button" class="btn btn-sm repeat-section-btn rounded"><i class="fa fa-plus mr-2"></i>
                                                <?=$repeatLabel?>
                                            </button>
                                        </a> 
                                    </div>
                                </div>
                                </p>
                                <?php
                            }
                            ?>

                            <?php if ($value->is_qty_apr_btn) : ?>
                                <form method="post" action="<?= site_url(); ?>admin/web/formviaform/material-qty-approve-store"
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                    <input type="hidden" name="fvf_main_ans_id" value="<?= $value->fvf_main_ans_id; ?>">
                                    <div class="col-md-12 row">
                                        <div class="col-md-6 mb-4 mt-4">
                                            <button type="Submit" name="is_approved" class="btn btn-success" style="width:100%;"
                                                value="1">Qty Approve</button>
                                        </div>
                                        <div class="col-md-6 mb-4 mt-4">
                                            <button type="Submit" name="is_approved" class="btn btn-danger" style="width:100%;"
                                                value="2">Qty Reject</button>
                                        </div>
                                    </div>
                                </form>
                            <?php endif; ?>

                            <?php
                            // @mitesh@18092024
                            if (isset($value->is_answer_reference_audit) && isset($value->reference_auditdata) && $value->reference_auditdata) :
                                $referenceAuditData = $value->reference_auditdata;
                                $referenceModuleId = false;
                                if ($this->module_id != $referenceAuditData->module_id) {
                                    $referenceModuleId = $referenceAuditData->module_id;
                                }
                                $referenceAuditRedirectionUrl = "javascript:void(0);";
                                $referenceBtnClass = $referenceAuditData->reference_audit_status == 0 ? 'ref-pending' : ($referenceAuditData->reference_audit_status == 1 ? 'ref-draft' : 'ref-submitted');

                                if ($referenceAuditData->reference_audit_status == 0 || $referenceAuditData->reference_audit_status == 1) //0 = Form is Pending to be fill. 1= Form is Partial filled (Saved as Draft)
                                {
                                    $referenceAuditRedirectionUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $referenceAuditData->fvf_main_form_id;

                                    if ($referenceAuditData->is_section_wise_audit) {
                                        if ($referenceAuditData->is_section_wise_audit == 1 && $referenceAuditData->is_section_show == 1) {
                                            if ($referenceAuditData->reference_audit_status == 1) #DraftSaved
                                            {
                                                $referenceAuditRedirectionUrl = site_url() . 'admin/web/formviaform/main/draft/section/list/' . $referenceAuditData->fvf_main_form_id . '/' . $referenceAuditData->fvf_main_audit_id;
                                            } else {
                                                $referenceAuditRedirectionUrl = site_url() . 'admin/web/formviaform/main/section/' . $referenceAuditData->fvf_main_form_id . '?fvf_main_audit_id=' . $referenceAuditData->fvf_main_audit_id;
                                            }
                                        } else if ($referenceAuditData->is_section_wise_audit == 1 && $referenceAuditData->is_section_show == 0) {
                                            $referenceAuditRedirectionUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $referenceAuditData->fvf_main_form_id . '?fvf_section_id=' . $referenceAuditData->fvf_section_id . '&fvf_main_audit_id=' . $referenceAuditData->fvf_main_audit_id;
                                        } else if ($referenceAuditData->is_section_wise_audit == 0 && $referenceAuditData->is_section_show == 1) {
                                            $referenceAuditRedirectionUrl = site_url() . 'admin/web/formviaform/main/section/' . $referenceAuditData->fvf_main_form_id;
                                        } else if ($referenceAuditData->is_section_wise_audit == 0 && $referenceAuditData->is_section_show == 0) {
                                            $referenceAuditRedirectionUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $referenceAuditData->fvf_main_form_id . '?fvf_section_id=' . $referenceAuditData->fvf_section_id;
                                        }
                                    }

                                    if ($referenceAuditRedirectionUrl) {
                                        // Check if $url already contains a query string
                                        $currentUrl = isset($current_url) && $current_url ? $current_url : base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                                        if (strpos($referenceAuditRedirectionUrl, '?') !== false) {
                                            $referenceAuditRedirectionUrl .= "&backbtn=" . $currentUrl;
                                        } else {
                                            $referenceAuditRedirectionUrl .= "?backbtn=" . $currentUrl;
                                        }

                                        $referenceAuditRedirectionUrl .= "&reference_answer_id=" . $referenceAuditData->reference_answer_id;

                                        if ($referenceModuleId) {
                                            $referenceAuditRedirectionUrl .= "&ref_module_id=$referenceModuleId";
                                        }
                                    }
                                } else if ($referenceAuditData->reference_audit_status == 2) //Form is filled (Audit submitted)
                                {
                                    $referenceAuditRedirectionUrl = site_url() . "admin/web/formviaform/main/auditedform/list/detail/" . $referenceAuditData->fvf_main_audit_id . "?audit_id=" . $auditId; //Redirect it to submission list
                                    if ($referenceModuleId) {
                                        $referenceAuditRedirectionUrl .= "&ref_module_id=$referenceModuleId";
                                    }
                                }

                            ?>
                                <a href="<?= $referenceAuditRedirectionUrl ?>"><button type="button" class="btn btn-sm mt-2 <?= $referenceBtnClass ?>"><?= $referenceAuditData->answer_button_name ?></button></a>
                            <?php endif; ?>
                        </div>
                        <hr />
                    </div>
                <?php 
                $currentIndex++;
                } ?>
            </div>
        </div>
    <?php } ?>
</div>

<!-- @kiran@08052024 - Signature display -->
<?php if ($other_data->auditor_signature) : ?>
    <div class="signature-div">
        <div class="signature-view" style="width: 100%;padding: 10px;border: 2px solid lightgrey;">
            <img src="<?= $other_data->auditor_signature; ?>" style="width:100%;height:200px;" />
        </div>
    </div>
<?php endif; ?>
<!-- End -->

<div class="modal fade" id="auditEditModel<?= $other_data->fvf_main_audit_id; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="padding:20px;">
                <h5 class="modal-title">
                    Submission Edit
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="audit_edit_view<?= $other_data->fvf_main_audit_id; ?>" style="display: inline-block;width: 100%;">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="ncDetailModel<?= $other_data->fvf_main_audit_id; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="padding:15px;">
                <h5 class="modal-title">NC Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body" style="padding:15px">
                <div class="nc_detail_view<?= $other_data->fvf_main_audit_id; ?>">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="auditHideEditModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="padding:10px;">
                <h5 class="modal-title">
                    Submission Edit
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="audit_hide_edit_view">
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$this->load->view("layout/image_preview");
?>

<script type="text/javascript">
    // @shraddha@24052024- particular dropdown section open on submit edit answer form
    var hash = window.location.hash;
    if (hash) {
        // debugger;
        var value = 'goto' + hash.match(/\d+/g)[0];
        var fvf_main_form_id = hash.match(/\d+/g)[1];
        var fvf_section_id = hash.match(/\d+/g)[2];
        $("#m_accordion_5_item_" + fvf_section_id + "_" + <?= $auditId ?> + "_body").addClass("show");
    } //end


    function viewoptionaudit(event, id) {
        event.stopPropagation();
        $("#optionaudit" + id).toggle();
    }

    $(`.audit_edit_btn<?= $other_data->fvf_main_audit_id; ?>`).off('click').on('click', function(e) {
        //@kiran@02052024 - screen freeze on edit icon click issue resolved by adding fvf_main_audit_id in click and content model
        //$(document).on('click', `.audit_edit_btn<?= $other_data->fvf_main_audit_id; ?>`, function(e) { //@mitesh@27022224 - As its called twice so comment this and added .off and click event above
        e.stopPropagation();
        var fvf_main_ans_id = $(this).attr("rel");
        var fvf_section_id = $(this).attr("sectionID"); //@shraddha@24052024
        $.ajax({
            type: 'GET',
            url: site_url + "admin/web/formviaform/webaudit/mainform/audit-edit-view",
            data: {
                fvf_main_ans_id: fvf_main_ans_id,
                formID: '<?= $formID; ?>', //@shraddha@23052024- pass form id
                fvf_section_id: fvf_section_id //@shraddha@24052024- add sectionID attr
            },
            success: function(data) {
                $(`.audit_edit_view<?= $other_data->fvf_main_audit_id; ?>`).html(data);
                $(`#auditEditModel<?= $other_data->fvf_main_audit_id; ?>`).modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('toggle').on('shown.bs.modal', function () {
                    $(".ex5").slider('relayout'); // @mitesh@11082025
                });

                //@shraddha@23052024- search functionality
                $(".DynamicSelect").select2({
                    placeholder: "Select Here",
                    dropdownParent: $(`#auditEditModel<?= $other_data->fvf_main_audit_id; ?>`)
                }); //end
            }
        });
    });



    //@kiran@03052024 - screen freeze on NC click issue resolved by adding fvf_main_audit_id in click and content model
    $(document).on('click', '.nc<?= $other_data->fvf_main_audit_id; ?>', function(e) {

        //@mitesh@27052025#AllowEditSecondaryForm
        if ($(e.target).closest('a').length) {
            return; // Skip the rest of the handler
        }

        var fvf_main_ans_id = $(this).attr("rel");
        var fvf_main_audit_id = <?= $auditId ?>;
        $.ajax({
            type: 'GET',
            url: site_url + "admin/web/formviaform/webaudit/mainform/audit-nc-detail",
            data: {
                fvf_main_ans_id: fvf_main_ans_id,
                fvf_main_audit_id: fvf_main_audit_id
            },
            success: function(data) {
                $(".nc_detail_view<?= $other_data->fvf_main_audit_id; ?>").html(data);
                $('#ncDetailModel<?= $other_data->fvf_main_audit_id; ?>').modal('toggle');
            }
        });
    });


    $(document).off('click', '.audit_hide_edit_btn').on('click', '.audit_hide_edit_btn', function(e) { //@mitesh@05022025 - This is in loop so it bind twice so added .off method and then added .on
        var fvf_main_op_quest_audit_id = $(this).attr("rel");
        var fvf_main_audit_id = $(this).attr("data-rel");
        // $(".audit_hide_edit_view").html('');
        // $(".audit_edit_view").removeAttr(style);
        $.ajax({
            type: 'GET',
            url: site_url + "admin/web/formviaform/webaudit/mainform/audit-hide-edit-view",
            data: {
                fvf_main_op_quest_audit_id: fvf_main_op_quest_audit_id,
                fvf_main_audit_id: fvf_main_audit_id
            },
            success: function(data) {
                $(".audit_hide_edit_view").html(data);
                $('#auditHideEditModel').modal('toggle');
            }
        });
    });
</script>




<script>
    // JavaScript to automatically open accordion section based on URL hash
    // document.addEventListener('DOMContentLoaded', function() {
    //     var hash = window.location.hash;
    //     debugger;
    //     if (hash) {

    //     var value = 'goto'+hash.match(/\d+/g)[0];
    //     // var fvf_main_form_id = hash.match(/\d+/g)[1];
    //     // var fvf_section_id = hash.match(/\d+/g)[2];
    //         hash = hash.split('#').join('')
    //         var target = document.querySelector('[id="' + hash + '"]');
    //         // $('#'+hash).parent()
    //         if (target) {
    //             var parentAccordion = $('#' + hash).parent().parent().parent().find('.m-accordion__item-head');
    //             if (parentAccordion) {
    //                 parentAccordion.click(); // Simulate click to open accordion section
    //             }
    //         }
    //     }
    // });


    function scrollToOpenedHeader(thiselement) {
        setTimeout(function() {
            window.scrollTo(0, thiselement.offsetTop + 200);
        }, 200);
    }
</script>
