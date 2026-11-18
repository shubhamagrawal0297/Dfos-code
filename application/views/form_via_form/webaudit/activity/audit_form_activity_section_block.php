<?php //@mitesh@06072026#sub_sectionActivityDetail - Reusable activity detail section accordion + question answers block (flat section or nested sub-section) ?>
        <div class="m-accordion__item">
            <div class="m-accordion__item-head <?= $sectionHeadCollapsedClass ?> <?= $sectionColorClass ?>" role="tab" id="m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_head" onclick="scrollToOpenedHeader(this)" data-toggle="collapse"
                href="#m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_body" aria-expanded="<?= $sectionAriaExpanded ?>">
                <span class="m-accordion__item-title">
                    <?= $audit_data->fvf_section_name; ?>
                </span>
                <span class="m-accordion__item-mode">
                    <i class="la la-plus <?= $iconClass ?>"></i>
                </span>
            </div>

            <div class="m-accordion__item-body collapse<?= $sectionBodyShowClass ?>" id="m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_body" role="tabpanel"
                aria-labelledby="m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_head" data-parent="<?= isset($section_accordion_parent) ? $section_accordion_parent : '#m_accordion_6'; ?>">
                <?php
                //@mitesh@27052025#AllowEditSecondaryForm — repeat section button visibility (audit screen hides it)
                $showRepeatButton = true;
                $call_from_screen = isset($call_from) ? $call_from : '';
                if ($call_from_screen == 'audit_screen') {
                    $showRepeatButton = false;
                }
                // // @Nilesh@29052026## - Show NA and RNC count at section level
                if (($showQuestionFlagCount && ($showSectionRncCount || $showSectionNaCount)) || $showSectionScoreDetail) :
                ?>
                    <div class="section-count-actions">
                        <?php if ($showQuestionFlagCount && $showSectionRncCount) : ?>
                            <button type="button" class="section-count-btn section-count-rnc">
                                <?= htmlspecialchars($sectionRncCountLabel, ENT_QUOTES, 'UTF-8'); ?><span class="section-count-number"><?= $sectionRncCount; ?></span>
                            </button>
                        <?php endif; ?>
                        <?php if ($showQuestionFlagCount && $showSectionNaCount) : ?>
                            <button type="button" class="section-count-btn section-count-na">
                                <?= htmlspecialchars($sectionNaCountLabel, ENT_QUOTES, 'UTF-8'); ?><span class="section-count-number"><?= $sectionNaCount; ?></span>
                            </button>
                        <?php endif; ?>
                        <?php if ($showSectionScoreDetail) : ?>
                            <span class="section-count-btn section-count-score" title="Section obtained score">
                                <span class="section-count-score-label">Score :</span>
                                <?= htmlspecialchars($audit_data->section_score_display, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php
                endif;
                // end of @Nilesh@29052026
                foreach ($audit_data->question_answers as $value) {
                    ?>
                    <div class="col-md-12 p-0">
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
                            <?php if ($isAuditDetailUi) { ?>
                            <div class="activity-detail-qna-row activity-detail-qna-row--question">
                                <span class="card-field-icon" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                                </span>
                                <span class="activity-detail-qna-question-copy">
                                    <?php $activityDetailQuestionLabel = activity_detail_question_label($labelData); ?>
                                    <?php if ($activityDetailQuestionLabel !== '') { ?>
                                    <span class="activity-detail-qna-prefix"><?= $activityDetailQuestionLabel; ?></span>
                                    <?php } ?>
                                    <span class="activity-detail-qna-title"><?= $value->fvf_main_field_name; ?></span>
                                </span>
                            </div>
                            <?php } else { ?>
                            <p class="mb-2"><strong><?= $labelData->app_question ?> <?= $value->fvf_main_field_name; ?> </strong></p>
                            <?php } ?>
                            <?php 
                                endif;
                            ?>

                            <?php if ($value->fvf_main_field_type == "Attachment") : ?>
                                <?php

                                // echo "<pre>";
                                // print_r($value);
                                // echo "</pre>";

                                ?>
                                <?php if ($isAuditDetailUi) {
                                    $activityDetailAnswerLabel = activity_detail_answer_label($labelData);
                                    $activityDetailAnswerRowClass = 'activity-detail-qna-row activity-detail-qna-row--answer' . ($activityDetailAnswerLabel === '' ? ' activity-detail-qna-row--answer-no-label' : '');
                                ?>
                                <div class="activity-detail-qna-answer-block">
                                    <div class="<?= $activityDetailAnswerRowClass ?>">
                                        <?php if ($activityDetailAnswerLabel !== '' && trim((string) $value->answer) !== '') { ?>
                                        <span class="activity-detail-qna-label activity-detail-qna-label--inline"><?= $activityDetailAnswerLabel; ?></span>
                                        <?php } ?>
                                        <span class="activity-detail-qna-value">
                                    <?php } else { ?>
                                <p><strong><?= $labelData->app_answer ?></strong>
                                    <?php } ?>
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
                                                    <a href="<?= $ma; ?>" target="_blank" rel="noopener noreferrer">View Attachment</a><br>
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
                                <?php if ($isAuditDetailUi) { ?>
                                        </span>
                                    </div>
                                </div>
                                <?php } else { ?>
                                </p>
                                <?php } ?>
                            <?php elseif ($value->fvf_main_field_type == 'MultipleImage' && $value->answer && $value->answer != 'NA') : ?>
                                <?php
                                $activityDetailMultipleImages = array_values(array_filter(array_map('trim', explode(',', $value->answer))));
                                activity_detail_render_aligned_media_row($activityDetailMultipleImages, $isAuditDetailUi);
                                ?>
                            <?php else : ?>
                                <?php if ($isAuditDetailUi) {
                                    $activityDetailAnswerLabel = activity_detail_answer_label($labelData);
                                    $activityDetailAnswerRowClass = 'activity-detail-qna-row activity-detail-qna-row--answer' . ($activityDetailAnswerLabel === '' ? ' activity-detail-qna-row--answer-no-label' : '');
                                ?>
                                <div class="activity-detail-qna-answer-block">
                                    <div class="<?= $activityDetailAnswerRowClass ?>">
                                        <?php if ($activityDetailAnswerLabel !== '' && trim((string) $value->answer) !== '') { ?>
                                        <span class="activity-detail-qna-label activity-detail-qna-label--inline"><?= $activityDetailAnswerLabel; ?></span>
                                        <?php } ?>
                                        <span class="activity-detail-qna-value answer-value-cls" style="color:<?= $value->is_answer_color; ?>"><?= $value->answer; ?></span>
                                    </div>
                                </div>
                                <?php } else { ?>
                                <p><strong><?= $labelData->app_answer ?></strong> <span
                                        style="color:<?= $value->is_answer_color; ?>" class="answer-value-cls"><?= $value->answer; ?></span></p><!--@kiran@28052025-answer-value-cls -->
                                <?php } ?>
                            <?php endif; ?>

                            <!-- @Nilesh@30062026## - Voice Recording show if exists -->
                            <?php if (!empty($value->voice_recording_file_url)) : ?>
                                <div class="voice-recording-play-container mt-2 mb-2">
                                    <strong>Voice Recording:</strong>
                                    <div class="mt-1">
                                        <audio src="<?= $value->voice_recording_file_url; ?>" controls style="vertical-align: middle;"></audio>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <!-- @Nilesh@30062026## - End -->
                            <?php
                            //@mitesh@19092025#ShowAnswerSubmittedBy
                            if($value->answer_submitted_by_name)
                            {
                            ?>
                            <?php if ($isAuditDetailUi) {
                                activity_detail_render_prefix_value_row(
                                    isset($labelData->answer_submitted_by) ? $labelData->answer_submitted_by : '',
                                    $value->answer_submitted_by_name,
                                    'activity-detail-qna-row--answered-by'
                                );
                            } else { ?>
                            <p><strong><?= $labelData->answer_submitted_by ?></strong>
                                <?= $value->answer_submitted_by_name; ?>
                            </p>
                            <?php } ?>
                            <?php
                            }
                            ?>

                            <?php if ($value->answer_remark !== '') : ?>
                                <!-- @kiran@03072025#feature_answer_remark_label_web -->
                                <?php if ($isAuditDetailUi) {
                                    activity_detail_render_prefix_value_row(
                                        $value->answer_remark_label ? $value->answer_remark_label : 'Remark',
                                        $value->answer_remark,
                                        'activity-detail-qna-row--remark'
                                    );
                                } else { ?>
                                <p><strong><?=$value->answer_remark_label ? $value->answer_remark_label : 'Remark ';?> </strong><?= $value->answer_remark; ?></p>
                                <?php } ?>
                                <!-- end -->
                            <?php endif; ?>

                            <?php if ($value->is_nc_marked): ?>
                                <?php
                                    $task_assigned_by        = isset($value->task_assigned_by) && $value->task_assigned_by ? $value->task_assigned_by->name : '';
                                    $task_responsibility_name = isset($value->task_responsibility_name) && $value->task_responsibility_name ? $value->task_responsibility_name->name : '';
                                ?>

                                <div class="activity-detail-nc-table-wrap" title="View NC details" role="button" tabindex="0" aria-label="View NC details">
                                <table class="table table-sm activity-detail-nc-table">
                                    <thead>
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
                                                <td><?= activity_detail_nc_display_date($value->task_target_date); ?></td>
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
                                                            <a href="<?= $img_url; ?>" target="_blank" rel="noopener noreferrer"><img class="cursor-pointer" src="<?= $img_url; ?>" width="100"></a>
                                                        <?php
                                                        endforeach;
                                                        ?>
                                                    </td>
                                                <?php endif; ?>
                                                <!-- end@kiran@08102025 -->

                                            <?php endforeach; endif;?>
                                            <!-- end -->

                                            <?php if ($value->task_status_name): ?>
                                                <?php
                                                $ncStatusClass = 'activity-detail-nc-status';
                                                if (
                                                    (isset($value->task_status) && (string) $value->task_status === '2')
                                                    || strcasecmp(trim((string) $value->task_status_name), 'Completed') === 0
                                                ) {
                                                    $ncStatusClass .= ' activity-detail-nc-status--completed';
                                                }
                                                ?>
                                                <td><span class="<?= $ncStatusClass; ?>"><?= $value->task_status_name; ?></span></td>
                                            <?php endif; ?>

                                            <?php if ($value->task_completion_date): ?>
                                                <td><?= activity_detail_nc_display_date($value->task_completion_date); ?></td>
                                            <?php endif; ?>

                                            <?php if (!empty($value->task_completion_image)): ?>
                                                <td class="text-center">
                                                    <img class="activity-detail-nc-completion-img" title="Click here to preview"
                                                        onclick="showDetails('<?= $value->task_completion_image; ?>')"
                                                        src="<?= $value->task_completion_image; ?>" width="100" height="100" alt="">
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
                                </div>
                            <?php endif; ?>


                            <?php if ($value->answer_number_value) : ?>
                                <?php if ($isAuditDetailUi) {
                                    activity_detail_render_prefix_value_row(
                                        $value->number_value_label ? $value->number_value_label : 'Number Value',
                                        $value->answer_number_value,
                                        'activity-detail-qna-row--meta'
                                    );
                                } else { ?>
                                <p><strong><?=$value->number_value_label?$value->number_value_label:'Number Value'?> : </strong><?= $value->answer_number_value; ?></p>
                                <?php } ?>
                            <?php endif; ?>


                            <!-- @Maulik@24-06-2024 - show attachment -->
                            <?php if ($value->answer_attachment && $value->answer_attachment_fileurl) : ?>
                                <?php
                                //@Nilesh@31072026#DynamicRenamingAttachmentLabel - use custom label if given
                                $activityAttachmentLabel = !empty($value->attachment_label) ? $value->attachment_label : 'Attachment';
                                if ($isAuditDetailUi) {
                                    $activityDetailAttachmentValue = '';
                                    if (!empty($value->answer_attachment_fileurl)) {
                                        $activityDetailAttachmentValue = '<a href="' . htmlspecialchars($value->answer_attachment_fileurl, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">View Attachment</a>';
                                    }
                                    activity_detail_render_prefix_value_row($activityAttachmentLabel, $activityDetailAttachmentValue, 'activity-detail-qna-row--meta');
                                } else { ?>
                                <p><strong><?= $activityAttachmentLabel ?> : </strong>
                                    <?php
                                    if (!empty($value->answer_attachment_fileurl)) {
                                    ?>
                                        <a href="<?= $value->answer_attachment_fileurl; ?>" target="_blank" rel="noopener noreferrer">View Attachment</a>
                                    <?php
                                    }
                                    ?>
                                </p>
                                <?php } ?>
                            <?php endif; ?>
                            <!-- end -->
                            <?php if ($value->fvf_main_field_type == 'Material') : ?>
                                <?php if ($isAuditDetailUi) {
                                    activity_detail_render_prefix_value_row('Qty', $value->is_value, 'activity-detail-qna-row--meta');
                                } else { ?>
                                <p><strong>Qty : </strong><?= $value->is_value; ?></p>
                                <?php } ?>
                            <?php endif; ?>

                            <?php if ($value->answer_image) : ?>
                                <?php if ($isAuditDetailUi) {
                                    $activityDetailAnswerImages = array_values(array_filter(array_map('trim', explode(',', $value->answer_image))));
                                    activity_detail_render_aligned_media_row($activityDetailAnswerImages, $isAuditDetailUi);
                                } else { ?>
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
                                <?php } ?>
                            <?php endif; ?>

                            <?php if ($value->option_audit || (int) $value->is_repeat_question_btn === 1) : ?>
                            <div class="activity-detail-qna-actions">
                                <?php if ($value->option_audit) : ?>
                                    <?php if ($isAuditDetailUi) { ?>
                                    <div class="activity-detail-hidden-answers-wrap">
                                        <button type="button" class="activity-detail-hidden-view-btn"
                                            onclick="return viewoptionaudit(event,'<?= $value->fvf_main_ans_id; ?>')">
                                            <span class="activity-detail-hidden-view-btn__label">View</span>
                                        </button>
                                        <div id="optionaudit<?= $value->fvf_main_ans_id; ?>" class="activity-detail-hidden-answers-panel">
                                            <?php
                                            foreach ($value->option_audit as $key_opa => $value_opa) :
                                                $hiddenRemarkLabel = $value->answer_remark_label ? $value->answer_remark_label : 'Remark :';
                                            ?>
                                            <div class="activity-detail-hidden-answer-item">
                                                <?php
                                                $activityDetailHiddenEditIcon = '';
                                                if ($value_opa->is_edit_icon_hideqn) {
                                                    ob_start();
                                                ?>
                                                    <i class="edit_icon audit_hide_edit_btn fa fa-edit"
                                                        rel="<?= $value_opa->fvf_main_op_quest_audit_id; ?>"
                                                        data-rel="<?= $other_data->fvf_main_audit_id; ?>"></i>
                                                <?php
                                                    $activityDetailHiddenEditIcon = ob_get_clean();
                                                }
                                                activity_detail_render_hidden_qna_item(
                                                    $labelData,
                                                    $value_opa->opt_question_name,
                                                    $value_opa->answer_type,
                                                    $value_opa->fvf_main_op_quest_answer,
                                                    $value_opa->answer_remark ? $value_opa->answer_remark : null,
                                                    $hiddenRemarkLabel,
                                                    $activityDetailHiddenEditIcon
                                                );
                                                if ($value_opa->next_level_question_data) {
                                                    $nextLevelHiddenData = $value_opa->next_level_question_data;
                                                ?>
                                                <div class="activity-detail-hidden-nested nextlevelquestion-div">
                                                    <?php
                                                    foreach ($nextLevelHiddenData as $hiddenDrilldown) {
                                                        activity_detail_render_hidden_qna_item(
                                                            $labelData,
                                                            $hiddenDrilldown->opt_question_name,
                                                            $hiddenDrilldown->answer_type,
                                                            $hiddenDrilldown->fvf_main_op_quest_answer,
                                                            $hiddenDrilldown->answer_remark ? $hiddenDrilldown->answer_remark : null,
                                                            $hiddenRemarkLabel
                                                        );
                                                    }
                                                    ?>
                                                </div>
                                                <?php } ?>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <?php } else { ?>
                                    <button type="button" class="btn btn-primary btn-sm btn-inline"
                                        onclick="return viewoptionaudit(event,'<?= $value->fvf_main_ans_id; ?>')">View
                                    </button>
                                    <?php } ?>
                                <?php endif; ?>

                                <?php
                                if($value->is_repeat_question_btn == 1)
                                {
                                    $section_repeat_id_repeatqn = $audit_data->section_repeat_id;
                                    ?>
                                    <a class="activity-detail-repeat-link" href="<?=$redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $formID . "?fvf_main_audit_id=".$auditId."&fvf_section_id=".$audit_data->fvf_section_id."&fvf_main_field_id=".$value->fvf_main_field_id."&section_repeat_id={$audit_data->section_repeat_id}&section_repeat_id_repeatqn={$section_repeat_id_repeatqn}&last_question_repeat_id={$value->last_question_repeat_id}&backbtn=" . ($current_url);?>&reference_screen_name=audit_detail_screen">
                                        <button type="button" class="activity-detail-repeat-btn">
                                            <i class="fa fa-plus" aria-hidden="true"></i><span><?=$value->repeat_question_label?></span>
                                        </button>
                                    </a>
                                    <?php
                                }
                                ?>
                            </div>
                            <?php endif; ?>

                            <?php if ($value->option_audit && !$isAuditDetailUi) : ?>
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
                                                        data-rel="<?= $other_data->fvf_main_audit_id; ?>"></i>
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
                                                <p><strong><?=$value->answer_remark_label ? $value->answer_remark_label : 'Remark :';?> </strong><?= $value_opa->answer_remark; ?></p>
                                            <?php endif; ?>

                                            <?php
                                            if($value_opa->next_level_question_data)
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
                                                        <?php if ($hiddenDrilldown->answer_type == "Image") : ?>
                                                            <p><strong><?= $labelData->app_answer ?></strong>
                                                                <a href="javascript:void(0)" onclick="showDetails('<?= $hiddenDrilldown->fvf_main_op_quest_answer; ?>')"><img src="<?= $hiddenDrilldown->fvf_main_op_quest_answer; ?>" width="100"></a>
                                                            </p>
                                                        <?php else : ?>
                                                            <p><strong><?= $labelData->app_answer ?></strong> <?= $hiddenDrilldown->fvf_main_op_quest_answer; ?></p>
                                                        <?php endif; ?>

                                                        <?php if ($hiddenDrilldown->answer_remark) : ?>
                                                            <p><strong><?=$value->answer_remark_label ? $value->answer_remark_label : 'Remark :';?> </strong><?= $hiddenDrilldown->answer_remark; ?></p>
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

                            <?php if ($value->is_qty_apr_btn) : ?>
                                <form method="post" action="<?= site_url(); ?>admin/web/formviaform/material-qty-approve-store"
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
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
                        <?php if (!$isAuditDetailUi) { ?>
                        <hr />
                        <?php } ?>
                    </div>
                <?php
                }
                //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection
                if (
                    isset($audit_data->allow_add_repeat_section) && $audit_data->allow_add_repeat_section == 1
                    && $audit_data->is_repeat_section == 1
                    && $showRepeatButton
                    && !empty($audit_data->question_answers)
                ) {
                    $repeatLabel = $audit_data->is_repeat_label ?? 'Repeat Section';
                    $last_section_repeat_id = $audit_data->last_section_repeat_id;
                    //@mitesh@09062026#RepeatSectionIssue - Use audit-level linked_mainaudit_id from other_data; set reference_screen_name and redirect based on is_secondary for main vs secondary form repeat section URL
                    $repeatLinkedMainAuditId = !empty($other_data->linked_mainaudit_id) ? $other_data->linked_mainaudit_id : $audit_data->linked_mainaudit_id;
                    $repeatReferenceScreen = !empty($other_data->is_secondary) ? 'secondary_form' : 'audit_detail';
                    $repeatRedirect = !empty($other_data->is_secondary) ? 'tasktome_secondary' : 'tasktome';
                    $redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $formID . "?linked_mainaudit_id=" . $repeatLinkedMainAuditId . "&fvf_main_audit_id=" . $auditId . "&fvf_section_id=" . $audit_data->fvf_section_id . "&reference_screen_name=" . $repeatReferenceScreen . "&is_detailbtn_form=1&redirect=" . $repeatRedirect . "&last_section_repeat_id=" . $last_section_repeat_id . "&repeat_section=1&backbtn=" . ($current_url);
                ?>
                <div class="activity-detail-section-repeat">
                    <a class="activity-detail-repeat-link activity-detail-repeat-link--section" href="<?= $redirectionUrl ?>">
                        <button type="button" class="activity-detail-repeat-btn"><i class="fa fa-plus" aria-hidden="true"></i><span><?= $repeatLabel ?></span></button>
                    </a>
                </div>
                <?php
                }
                ?>
            </div>
        </div>
