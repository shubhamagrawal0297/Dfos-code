<?php
if (!function_exists('auditIdOptionMeta')) {
    function auditIdOptionMeta($option, $savedOptionId, $savedAnswer, &$nameMatched, $index)
    {
        $optionId = (is_object($option) && isset($option->fvf_main_field_option_id)) ? trim((string) $option->fvf_main_field_option_id) : '';
        $optionName = (is_object($option) && isset($option->fvf_main_field_option_name)) ? (string) $option->fvf_main_field_option_name : '';
        $selected = '';
        $savedId = trim((string) $savedOptionId);
        if ($savedId !== '' && $savedId !== '0' && $optionId === $savedId) {
            $selected = 'selected';
        } elseif (($savedId === '' || $savedId === '0') && !$nameMatched && $optionName !== '' && $optionName === (string) $savedAnswer) {
            $selected = 'selected';
            $nameMatched = true;
        }
        return array(
            'selected' => $selected,
            'label' => $optionName . str_repeat("\xE2\x80\x8B", (int) $index),
            'name' => $optionName,
        );
    }
}

if (!function_exists('auditIdOptionSyncScript')) {
    function auditIdOptionSyncScript($fieldId, $sectionCount, $questionCount, $optionId)
    {
        $fieldKey = preg_replace('/[^0-9_]/', '', $fieldId . '_' . $sectionCount . '_' . $questionCount);
        $optionIdJson = json_encode((string) $optionId);
        echo "<script>(function(){var optionId={$optionIdJson};var idField=document.getElementById('fvf_main_field_option_id_{$fieldKey}');var valueField=document.getElementById('fvf_main_field_option_value_{$fieldKey}');if(idField){idField.value=optionId;}if(valueField){valueField.value=optionId;}})();</script>";
    }
}

$isDefaultAnsAccept = $other_data->is_defaultans_accept; //@mitesh@09012025 #isDefaultAnsAccept
$drillDownEnabledAnswerTypes = (isset($other_data->drilldown_enabled_answer_types) && $other_data->drilldown_enabled_answer_types) ? $other_data->drilldown_enabled_answer_types : []; //@mitesh@20052025#DrillDown-API-Json-Fields-Dynamic

$cssClass = ""; 
$questionDisableClass = ""; 
if ($value->is_rpn_question) {
    $rpn_qtn[] = $value->fvf_main_field_id;
}
$queAnswer = ""; //@mitesh-saveasdraft - Question's answer will store here in case of save as draft
$savedFieldOptionId = "";
$queAnswerId = ""; //@mitesh-saveasdraft - Question's answer id will store here in case of save as draft
$isValue = "";
$queMultipleAnswer = [];
$answerRemark = "";
$taskResponsibleId = "";
$isNcMarked = false;
$isImprovement = false;
$isNa = false;
$isNotAudited = false;//@mitesh@24022026#NotAuditedButton
$isRNC = false;
$answerAttachment = false;
$answerMultipleImage = false;
$answerMultipleImageValue = false;
$answerAttachmentFile = false;
$answerAttachmentFileUrl = false;
$answerImage = false;
$answerImageUrl = false;
$answer_number_values = false;
$answer_number_values_array = [""]; //add default value as blank - To show one blank value text field in case of new checksheet fillup time
$taskTargetDate = "";
$ncRemark = "";
$workFlowData = false;
$isAutoFillAnswer = $value->is_autofill_answer; //@mitesh@15052025#AutofillAns
$questionRepeatId = $uniqueQuestionCount; //@mitesh@18092025#PassRepeatQuestionId
$savedUserId = "";
$draftSavedBy = ""; //@mitesh@15062026#MultiUserSecondaryForm - Holds draft saver name for display when another user's draft answer is read-only
$voiceRecordingFile = ""; //@Nilesh@30062026##-Get voice recording file from db
$voiceRecordingFileUrl = "";
$isVoiceRecord = isset($value->is_voice_record) ? $value->is_voice_record : 0;

if (isset($value->answer_object) && isset($value->answer_object->user_id) && $value->answer_object->user_id) {
    $savedUserId = $value->answer_object->user_id;
}

//@mitesh@15062026#MultiUserSecondaryForm - In secondary form, submit with logged-in user_id so each section submitter is tracked correctly
if($linked_mainaudit_id){
    $savedUserId = $this->user_id;
}

/*
if(isset($repeat_section_call) && $repeat_section_call){ //@mitesh@05082025
    $isDefaultAnsAccept = false; //if repeat section call then default answer accept will be true
    $isAutoFillAnswer = false; //if repeat section call then default answer accept will be true
}
*/
//In case of save as draft or clone the answer_object key exist in API so bind related answer in below condition
if (isset($value->answer_object) && isset($value->answer_object->answer)) {

    //@mitesh@15062026#MultiUserSecondaryForm - Lock draft answer from other user and capture saver name only when an answer exists
    if($value->answer_object->is_enable_draftanswer_edit == 0)
    {
        $cssClass = "disableAllInputs";
        $questionDisableClass = "question-div-disable";
        $draftSavedBy = !empty($value->answer_object->draft_saved_by) ? trim($value->answer_object->draft_saved_by) : '';
    }
    // echo "<pre>";
    // print_r($value->answer_object);
    // echo "</pre>";
    $queAnswer = trim($value->answer_object->answer);
    $queAnswerId = trim($value->answer_object->fvf_main_ans_id);
    $savedFieldOptionId = isset($value->answer_object->fvf_main_field_option_id) ? trim((string) $value->answer_object->fvf_main_field_option_id) : '';
    $queMultipleAnswer =   explode(",", $queAnswer);

    $isValue = $value->answer_object->is_value;
    $answerRemark = $value->answer_object->answer_remark;
    $taskResponsibleId = $value->answer_object->task_responsibility_id;
    $isNcMarked = $value->answer_object->is_nc_marked;
    if($is_clone_icon == 1) //@mitesh@03102025#As per Kiran Guidence
    {
        $isNcMarked = 0;
    }
    $isImprovement = $value->answer_object->is_improvement;
    $isNa = $value->answer_object->is_na;
    $isNotAudited = $value->answer_object->is_not_audited;//@mitesh@24022026#NotAuditedButton
    $isRNC = $value->answer_object->is_rnc;
    $answerAttachment = $value->answer_object->answer_attachment_url;
    $answerAttachmentFile = $value->answer_object->answer_attachment;
    $answerAttachmentFileUrl = $value->answer_object->answer_attachment_fileurl;
    $answerMultipleImage = $value->answer_object->answer ? explode(",", $value->answer_object->answer_multiple_image_url) : false;
    $answerMultipleImageValue = $value->answer_object->answer ? explode(",", $value->answer_object->answer) : false;
    $answerImage = $value->answer_object->answer_image;
    $answerImageUrl = $value->answer_object->answer_image_url ? explode(",", $value->answer_object->answer_image_url) : false;
    $answer_number_values = $value->answer_object->answer_number_value;
    $answer_number_values_array = $value->answer_object->answer_number_value ? explode(",", $value->answer_object->answer_number_value) : false;
    $taskTargetDate = $value->answer_object->task_target_date != '0000-00-00' ? $value->answer_object->task_target_date : '';
    $ncRemark = $value->answer_object->nc_remark;
    $workFlowData = $value->answer_object->workflow_data;
    if ($workFlowData) {
        $workFlowData->task_target_date = $taskTargetDate;
    }
    $voiceRecordingFile = isset($value->answer_object->voice_recording_file) ? $value->answer_object->voice_recording_file : "";
    $voiceRecordingFileUrl = isset($value->answer_object->voice_recording_file_url) ? $value->answer_object->voice_recording_file_url : "";

    $questionRepeatId = $uniqueQuestionCount; //@mitesh@18092025#PassRepeatQuestionId
}

//@mitesh@22122025 - Default value will be selected in date and time related fields
if ($value->fvf_main_field_type == "DateTime") {
    // Auto-select current datetime only when is_defaultdate_selected = 1; otherwise leave blank for manual entry
    $showDefaultSelectedDateTime = isset($value->is_defaultdate_selected) ? $value->is_defaultdate_selected : true;
    $defaultDateTimeValue = $showDefaultSelectedDateTime ? date("Y-m-d H:i") : "";
    $queAnswer = ($is_draft_call || $is_audit_edit) ? ($value->answer_object->answer ?? $defaultDateTimeValue) : ($is_clone_call ? $value->answer_object->answer : $defaultDateTimeValue);
    //@kiran@02032026#secondsselectionhide // Change format from HH:MM:SS to HH:MM
    if ($queAnswer) {
        $queAnswer = date('Y-m-d H:i', strtotime($queAnswer));
    }
    //end@kiran
} else if ($value->fvf_main_field_type == "Date") {
    $queAnswer = ($is_draft_call || $is_audit_edit) ? ($value->answer_object->answer ?? date("Y-m-d")) : ($is_clone_call ? $value->answer_object->answer : date("Y-m-d"));
} else if ($value->fvf_main_field_type == "Time") {
    $queAnswer = ($is_draft_call || $is_audit_edit) ? ($value->answer_object->answer ?? date("H:i")) : ($is_clone_call ? $value->answer_object->answer : date("H:i"));
}

//@mitesh@09012025 #isDefaultAnsAccept  //@mitesh@15052025#AutofillAns
if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer) {
    if (
        $value->fvf_main_field_type == "Textbox"
    ) {
        $queAnswer = "NA";
    } else if ($value->fvf_main_field_type == "DateTime") {
        $queAnswer = date("Y-m-d H:i");
    } else if ($value->fvf_main_field_type == "Date") {
        $queAnswer = date("Y-m-d");
    } else if ($value->fvf_main_field_type == "Time") {
        $queAnswer = date("H:i");
    } else if ($value->fvf_main_field_type == "Number") {
        //@mitesh@27062025#Number ans type min value should be default value and if min value is not there than 0
        $queAnswer = (isset($value->number_min_range) && $value->number_min_range)?$value->number_min_range:0;
    } else if ($value->fvf_main_field_type == "Scoring") {
        $queAnswer = $value->scoring_min_range;
    }
}

if($value->is_repeat_question == 1 || (isset($is_repeat_question) && $is_repeat_question == 1))
{
    $columnstyle = "col-md-12";//@mitesh@24112025#RepeatQuestionStyle=FullWidth
}
else if($value->customized_question_view == 1 && $value->customized_question_ui_value && $value->is_repeat_question!=1) //@mitesh@24112025#QuestionScreenCustomizedUI
{
    $columnstyle = $value->customized_question_ui_value; //@mitesh@24112025#QuestionScreenCustomizedUI
}

$previewTagId = isset($value->universal_tag_id) ? trim((string)$value->universal_tag_id) : '';
if ($previewTagId === '' && isset($value->universal_tag_question)) {
    $previewTagId = trim((string)$value->universal_tag_question);
}
if ($previewTagId === '' && isset($value_sec->universal_tag_id)) {
    $previewTagId = trim((string)$value_sec->universal_tag_id);
}

$previewTagName = isset($value->fvf_main_question_specification_first) ? trim((string)$value->fvf_main_question_specification_first) : '';
if ($previewTagName === '' && isset($value->question_specification_1)) {
    $previewTagName = trim((string)$value->question_specification_1);
}
if ($previewTagName === '' && isset($other_data->fvf_main_question_specification_first)) {
    $previewTagName = trim((string)$other_data->fvf_main_question_specification_first);
}

$previewTagIdAttr = htmlspecialchars($previewTagId, ENT_QUOTES, 'UTF-8');
$previewTagNameAttr = htmlspecialchars($previewTagName, ENT_QUOTES, 'UTF-8');
$previewMaxScoreAttr = htmlspecialchars((string)($value->fvf_main_field_type == 'Scoring' ? $value->scoring_max_range : $value->fvf_max_question_number), ENT_QUOTES, 'UTF-8');

//@mitesh@31072026#AuditEditQuestionLevelLock - Mirror activity-detail edit rule on formfields audit edit:
// when edit_option_disable=1, only questions with question_level_edit=1 stay editable.
if (
    !empty($is_audit_edit) && (int)$is_audit_edit === 1
    && isset($other_data->edit_option_disable) && (int)$other_data->edit_option_disable === 1
    && (int)($value->question_level_edit ?? 0) !== 1
) {
    $cssClass = "disableAllInputs";
    $questionDisableClass = "question-div-disable";
}
?>
<div class="p-0 <?= $columnstyle; ?> question-id-cls<?=$value->fvf_main_field_id;?>_<?=$uniqueSectionCount?> question_item_<?=$value->fvf_main_field_id;?>_<?=$uniqueSectionCount?>_<?=$uniqueQuestionCount?> <?=$cssClass;?>" style="<?= $columnstyle!="col-md-4"?'width: 100%;':''; ?>">
<input type="hidden" name="user_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" class="user_id_class" value="<?= $savedUserId ? $savedUserId : $user_id; ?>">
<input type="hidden" name="fvf_main_field_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" class="fvf_main_field_id_class" value="<?= $value->fvf_main_field_id; ?>">
<input type="hidden" name="fvf_main_field_name[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" value="<?= $value->fvf_main_field_name; ?>">
<input type="hidden" name="fvf_main_field_type[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" value="<?= $value->fvf_main_field_type; ?>">
<input type="hidden" name="fvf_main_field_option_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" id='fvf_main_field_option_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>' value=''>
<input type="hidden" name="fvf_main_field_option_jsonobject[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" id='fvf_main_field_option_jsonobject_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>' value=''>
<input type="hidden" name="fvf_main_field_option_value[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" id='fvf_main_field_option_value_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>' value=''>
<input type="hidden" name="question_repeat_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" value="<?= $questionRepeatId ?>" class="question_repeat_class_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>">
<input type="hidden" name="is_question_disabled[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" value="<?= $cssClass?'1':'0'; ?>"> <?php //@mitesh@15062026#MultiUserSecondaryForm - Flag read-only draft questions so submit API does not overwrite original draft saver user_id ?>
<input
    type="hidden"
    class="preview-tag-meta"
    question-unique-id="<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
    data-universal-tag-id="<?= $previewTagIdAttr ?>"
    data-tag-name="<?= $previewTagNameAttr ?>"
    data-field-type="<?= htmlspecialchars((string)$value->fvf_main_field_type, ENT_QUOTES, 'UTF-8') ?>"
    data-max-score="<?= $previewMaxScoreAttr ?>">

<?php
// @mitesh@05042025#FeatureAuditEdit -- added is_audit_edit condition in OR part
if ((isset($show_save_as_draft) && $show_save_as_draft) || (isset($is_audit_edit) && $is_audit_edit ==  1)) { //@mitesh@26072027 - if question list open for draft then bind hidden answer id else not (While audit clone time)...
?>
    <input type="hidden" name="fvf_main_ans_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" value='<?= $queAnswerId ?>'>
<?php
}
?>

<!-- Audit Question Div -->
<!-- //@mitesh@26052025 id=is_process_termination_1" changed with class and repeat-section-count attribute so it can works find for repeat section part-->
<div class="audit-question-div mt-1 process_termination_class" repeat-section-count="<?= $uniqueSectionCount ?>" data-is-repeat-question="<?=isset($is_repeat_question)?$is_repeat_question:0?>" data-process-ternination-count="">
    <div class="form-group m-form__group row">
        <!-- Question Div -->
        <div class="<?=$questionDisableClass;?> question-div question_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
            <div class="question-name">
                <label class="form-label question_title">
                    <strong>
                        <?php
                        #Disable Disable S.No - Checksheet Control -
                        if (isset($main_form_data->is_disable_sno) && (int)$main_form_data->is_disable_sno === 1) { ?>
                            <!-- S.No Disabled -->
                        <?php
                        }
                        else if(isset($uniqueQuestionCount) && $uniqueQuestionCount>0) {
                            // In case of same question then do not show number id
                        }
                         else {
                        ?>
                            <?= htmlspecialchars($numberid); ?>:
                        <?php
                        }
                        ?>
                        <?= htmlspecialchars($value->fvf_main_field_name); ?>
                    </strong>
                    <?php
                    if ($value->is_info_icon) {
                    ?>
                        <i title="Question Info" class="fa fa-info-circle infoIcon" data-rel="<?= $value->is_critical_point_mapping; ?>" rel="<?= $value->fvf_main_field_id; ?>"></i>
                    <?php
                    }
                    if(isset($uniqueQuestionCount) && $uniqueQuestionCount>0)
                    {
                        ?>
                        <i title="Delete" class="fa fa-times deleteIcon delete-repeat-question-<?= $question_count; ?>" onclick="removeRepeatedQuestion(<?= $value->fvf_main_field_id; ?>, <?= $uniqueSectionCount; ?>, <?= $uniqueQuestionCount; ?>,'<?= $value_sec->fvf_section_id; ?>')   "></i>
                        <?php
                    }
                    if($value->fvf_main_field_type == "Time") {
                    ?>
                        <a title="Refresh Time" data-type="time" class="refreshIcon"  rel="<?= $value->fvf_main_field_id; ?>" data-section="<?= $uniqueSectionCount?>" data-question="<?= $uniqueQuestionCount;?>" style="margin-right: 10px;">
                            <img src="<?= base_url('assets/image_used/clock-outline-blue.svg'); ?>" style="width: 25px; height: 25px;">
                        </a>
                        <?php
                    }
                    else if($value->fvf_main_field_type == "DateTime") {
                    ?>
                        <a title="Refresh Datetime" data-type="datetime" class="refreshIcon"  rel="<?= $value->fvf_main_field_id; ?>" data-section="<?= $uniqueSectionCount?>" data-question="<?= $uniqueQuestionCount;?>" style="margin-right: 10px;">
                            <img src="<?= base_url('assets/image_used/clock-outline-blue.svg'); ?>" style="width: 25px; height: 25px;">
                        </a>
                        <?php
                    }
                    else if($value->fvf_main_field_type == "Date") {
                    ?>
                        <a title="Refresh Date" data-type="date" class="refreshIcon"  rel="<?= $value->fvf_main_field_id; ?>" data-section="<?= $uniqueSectionCount?>" data-question="<?= $uniqueQuestionCount;?>" style="margin-right: 10px;">
                            <img src="<?= base_url('assets/image_used/clock-outline-blue.svg'); ?>" style="width: 25px; height: 25px;">
                        </a>
                        <?php
                    }
                    ?>
                </label>

                <!-- @maulik@15012025 ## removed condition of flags if is_info_display_view is enable and question info is available then it will show in audit screen no need for checkbox enable to show particular question info-->
                <?php if ($value->is_info_display_view) : ?>
                    <div class="info-div ml-3">
                        <ul class="question-info question_info_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            <!--@gunjan@19072024-Display Question Information-->
                            <?php
                            $questionJSON  = $value->is_question_json; // to get checkbox flag and color of question specification
                            $data = json_decode($questionJSON); // get json parameters in php

                            // echo "<pre>";
                            // print_r($questionJSON);
                            // echo "</pre>";

                            if($data)
                            {
                                if (!$questionJSON) {
                                    $data->info1->flag = 1;
                                    $data->info2->flag = 1;
                                    $data->info3->flag = 1;
                                    $data->info4->flag = 1;
                                    $data->info5->flag = 1;
                                    $data->info1->color = 'red';
                                    $data->info2->color = 'red';
                                    $data->info3->color = 'red';
                                    $data->info4->color = 'red';
                                    $data->info5->color = 'red';
                                } else if ($value->is_critical_point_mapping) {
                                    $data->info1->color = 'red';
                                    $data->info2->color = 'red';
                                    $data->info3->color = 'red';
                                    $data->info4->color = 'red';
                                    $data->info5->color = 'red';
                                }
                            }
                            ?>
                            <?php if ($value->fvf_main_field_info && $data->info1->flag) : ?>
                                <li style="color:<?php echo $data->info1->color;  ?>"><?= $value->fvf_main_field_info; ?></li>
                            <?php endif; ?>
                            <?php if ($value->fvf_main_field_info2 && $data->info2->flag) : ?>
                                <li style="color:<?php echo $data->info2->color;  ?>"><?= $value->fvf_main_field_info2; ?></li>
                            <?php endif; ?>
                            <?php if ($value->fvf_main_field_info3 && $data->info3->flag) : ?>
                                <li style="color:<?php echo $data->info3->color;  ?>"><?= $value->fvf_main_field_info3; ?></li>
                            <?php endif; ?>
                            <?php if ($value->fvf_main_field_info4 && $data->info4->flag) : ?>
                                <li style="color:<?php echo $data->info4->color;  ?>"><?= $value->fvf_main_field_info4; ?></li>
                            <?php endif; ?>
                            <?php if ($value->fvf_main_field_info5 && $data->info5->flag) : ?>
                                <li style="color:<?php echo $data->info5->color;  ?>"><?= $value->fvf_main_field_info5; ?></li>
                            <?php endif; ?>
                            <!--@gunjan@15072024-Display Question Specification-->
                        </ul>
                    </div>
                <?php endif; ?>
                <!-- end@maulik -->


                <!-- @kiran@26032026 - FR - Dynamic Question Info. for Sec Forms - API -->
                <?php if (!empty($value->dynamic_question_info)): 
                    $dynamicQuestionInfo = json_decode($value->dynamic_question_info, true);
                    if (!empty($dynamicQuestionInfo) && is_array($dynamicQuestionInfo)):
                ?>
                <div class="info-wrapper ml-3 mb-2 mt-0">
                    <div class="dynamic-info">
                        <?php foreach($dynamicQuestionInfo as $key => $infoValue): ?>
                            <div class="info-item">
                                <span class="info-label">
                                    <strong><?= htmlspecialchars(ucfirst(str_replace("_", " ", $key))) ?>&nbsp;:&nbsp;</strong>
                                </span>
                                <span class="info-value">
                                    <?= htmlspecialchars($infoValue) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; 
                endif; ?>
                <!-- end@kiran -->
                
            </div>

            <!-- Question Ans Option Div 1 -->
            <div class="question-ans-options ml-3 question_ans_options_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                <?php
                if ($value->fvf_main_field_type == "Textbox") { //Question type if starts
                    $type_settings = $value->type_settings;
                    $convertFunction = ''; // Default 1 as type

                    switch ($type_settings) {
                        case 2:
                            $convertFunction = 'toUpperCase';
                            break;
                        case 3:
                            $convertFunction = 'toLowerCase';
                            break;
                        case 4:
                            $convertFunction = 'toTitleCase';
                            break;
                    }
                ?>
                    <textarea
                        class="form-control required_input question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?=$uniqueQuestionCount?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        oninput="autoResize(this,<?= $value->fvf_main_field_id ?>,'<?= $uniqueSectionCount ?>','<?=$uniqueQuestionCount?>');convertText(this, '<?= $convertFunction; ?>')"
                        id="textbox_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        type-setting="<?= $value->type_settings ?>" required><?= $queAnswer; ?></textarea>
                <?php
                } else if ($value->fvf_main_field_type == "QrBarCode") { ?>
                    <input
                        type="text"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "QrCode") { ?>
                    <input
                        type="text"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="form-control required_input question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "Bluetooth") {
                ?>
                    <input
                        type="text"
                        id="bluetooth_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="bluetooth allow_numbers_only required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "Location") { ?>
                    <input
                        type="text"
                        id="location_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="location required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "ocr_scan") { ?>
                    <input
                        type="text"
                        id="ocr_scan_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="ocr_scan required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "SpecialBarcode") { ?>
                    <input
                        type="text"
                        id="SpecialBarcode_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="SpecialBarcode required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "rfid") { ?>
                    <input
                        type="text"
                        id="rfid_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="rfid required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "Email") { ?>
                    <input
                        type="email"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "DateTime") { ?>
                    <input
                        data-sectionkey="<?= $uniqueSectionCount ?>"
                        data-question-id="<?= $value->fvf_main_field_id; ?>"
                        data-question-type="<?= $value->fvf_main_field_type ?>"
                        type="text"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="required_input form-control <?= in_array($value->fvf_main_field_type, $drillDownEnabledAnswerTypes) ? 'other_answer_type_drilldown' : '' ?> m_datetimepicker_datetime question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "Date") {
                    $pastDays = $value->past_days;
                    $futureDays = $value->future_days;

                    $currentDate = date('Y-m-d');
                    if ($pastDays == 0 && $futureDays == 0) {
                        $minDate = "";
                        $maxDate = "";
                    } else if ($pastDays == 1 && $futureDays == 1) {
                        $minDate = $currentDate;
                        $maxDate = $currentDate;
                    } else if ($pastDays == 0) {
                        $minDate = "";
                        $maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
                    } else if ($futureDays == 0) {
                        $minDate = date('Y-m-d', strtotime("-" . min($pastDays, ($pastDays - 1)) . "days"));
                        $maxDate = "";
                    } else {
                        $minDate = date('Y-m-d', strtotime("-" . min($pastDays, ($pastDays - 1)) . "days"));
                        $maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
                    }

                    #@mitesh@16042025#DateInput=DatePicker
                    $showDefaultSelectedDate = isset($value->is_defaultdate_selected) ? $value->is_defaultdate_selected : true;
                    if (!$showDefaultSelectedDate) {
                        $currentDate = "";
                    }
                ?>
                    <input
                        data-sectionkey="<?= $uniqueSectionCount ?>"
                        data-question-id="<?= $value->fvf_main_field_id; ?>"
                        data-question-type="<?= $value->fvf_main_field_type ?>"
                        type="text"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer ? $queAnswer : $currentDate ?>"
                        data-start-date="<?= $minDate ?>"
                        data-end-date="<?= $maxDate ?>"
                        placeholder="yyyy-mm-dd"
                        class="required_input form-control <?= in_array($value->fvf_main_field_type, $drillDownEnabledAnswerTypes) ? 'other_answer_type_drilldown' : '' ?> m_datetimepicker_date question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required
                        readonly>
                <?php
                } else if ($value->fvf_main_field_type == "Time") { ?>
                    <input
                        type="text"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        value="<?= $queAnswer; ?>"
                        class="required_input form-control m_datetimepicker_time question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        data-future-time-allowed="<?= $value->is_future_time; ?>"
                        required>
                <?php
                } else if ($value->fvf_main_field_type == "Checkbox") { ?>
                    <input
                        type="hidden"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        class="checkboxquestionvalue_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        value="">

                    <?php
                    foreach ($value->field_options as $key_op => $value_op) {
                        //for remarks required option type #vipin@10Jan2023
                        if ($value->is_answer_remark_required == 1) {
                            $value_op->is_option_remark_required = 1;
                        }

                        //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                        // @bhavesh@20012026 - (&& !$queMultipleAnswer && $key_op == 0) removed this condition to support multiple checkbox default answer selection
                        if (($isDefaultAnsAccept || $isAutoFillAnswer) ) {
                            $queMultipleAnswer = [$value_op->fvf_main_field_option_name];
                        }
                    ?>
                        <?php //add name tempCheckBoxAns just to work for required functionality 
                        ?>
                        <div class="checkbox-cls">
                            <input
                                type="checkbox"
                                value="<?= $value_op->fvf_main_field_option_name; ?>"
                                <?= in_array($value_op->fvf_main_field_option_name, $queMultipleAnswer) ? 'checked' : '' ?>
                                class="checkbox-wh required_input chk_que_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                onclick="checkboxChecked(this,<?= $value->fvf_main_field_id; ?>,'<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')"
                                remarkcheck="<?= $value_op->is_option_remark_required; ?>"
                                attachmentcheck="<?= isset($value_op->is_option_attachment_required) ? $value_op->is_option_attachment_required : 0; //@mitesh@11082026#AttachmentAtOptionLevel ?>"
                                idname="<?= $value_op->fvf_main_field_option_id; ?>"
                                name="tempCheckBoxAns[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][]"
                                required>
                            <strong>
                                <span class="ml-3">
                                    <?= $value_op->fvf_main_field_option_name; #Checkbox Title Text 
                                    ?>
                                </span>
                            </strong>
                        </div>
                        <?php
                        if ($queMultipleAnswer) {
                        ?>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    var checkbox = document.querySelector('.chk_que_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>[value="<?= $value_op->fvf_main_field_option_name; ?>"]');
                                    checkboxChecked(checkbox, '<?= $value->fvf_main_field_id; ?>', '<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount ?>', 'onload');
                                });
                            </script>
                    <?php
                        }
                    }
                    ?>
                <?php
                } else if ($value->fvf_main_field_type == "Dropdown") {
                    //@mitesh@09102025#$processTerminationExistFlag => Identify which dropdown has termination exist. if exist then it will check for option level
                    $processTerminationExistFlag = in_array(1, array_column($value->field_options, 'is_process_termination')) ? 1 : 0;
                    //@mitesh@27022025#ProcessTermination - added data-question-sequence attribute 
                ?>
                    <select
                        data-questionid="<?= $value->fvf_main_field_id; ?>"
                        data-question-sequence=""
                        data-fieldtype='dropdown'
                        class="required_input form-control <?= in_array($value->fvf_main_field_type, $drillDownEnabledAnswerTypes) ? 'dropdown_answer_type_drilldown' : '' ?> DynamicSelect DynamicSelect_<?= $uniqueSectionCount ?> dropdownAnswertype type_dropdown dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?=$uniqueQuestionCount?> dropdownAnswerType_<?= $value->fvf_main_field_id; ?> question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        data-sectionkey="<?= $uniqueSectionCount ?>"
                        data-question-id="<?= $value->fvf_main_field_id; ?>"
                        data-question-type="<?= $value->fvf_main_field_type ?>"
                        id="dropdownAnswerType_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        data-section-id="<?= $value_sec->fvf_section_id; ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        onchange="return drpdownOptionSelected(this,'<?= $value->fvf_main_field_id; ?>','<?= $question_count + 1 ?>','<?= $value->is_answer_remark_required ?>','','',<?= $uniqueSectionCount ?>,'<?=$uniqueQuestionCount?>')"
                        question-unique-id="<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        maxqnum="<?= $value->fvf_max_question_number; ?>"
                        data-question-count="<?= $question_count + 1 ?>"
                        is_answer_remark_required="<?= $value->is_answer_remark_required ?>"
                        processTerminationExistFlag="<?=$processTerminationExistFlag?>"
                        answerRemark="<?= $answerRemark ?>"
                        uniqueSectionCount="<?= $uniqueSectionCount ?>"
                        required>
                        <option value="">--- Select Answer ---</option>
                        <?php
                        foreach ($value->field_options as $key_op => $value_op) {
                            //for remarks required option type #vipin@10Jan2023
                            if ($value->is_answer_remark_required == 1) {
                                $value_op->is_option_remark_required = 1;
                            }

                            //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
                                $queAnswer = $value_op->fvf_main_field_option_name;
                            }

                            $selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                            $json_value_op = json_encode($value_op, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
                        ?>
                            <option
                                data-fvf-answer-id="<?= $queAnswerId ?>"
                                data-is-parent-question="<?= $value_op->is_parent_question ?>"
                                data-optionid='<?= $value_op->fvf_main_field_option_id ?>'
                                value="<?= $value_op->fvf_main_field_option_name; ?>"
                                class="dropdownId<?= $value->fvf_main_field_id; ?>"
                                idname="<?= $value_op->fvf_main_field_option_id; ?>"
                                rel="<?= $value_op->is_notok_flag; ?>"
                                jsonobject='<?= htmlspecialchars($json_value_op, ENT_QUOTES, 'UTF-8'); ?>'
                                dropdownvalue="<?= $value_op->fvf_main_field_option_value; ?>"
                                <?= $selected ?>>
                                <?= $value_op->fvf_main_field_option_name; #Option Title 
                                ?>
                            </option>
                            <?php
                            if ($selected) { // If the option is selected, add a script to call the JavaScript function
                            ?>
                                <script>
                                    var drpDownSelector = "#dropdownAnswerType_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>";
                                    <?php
                                    if ((isset($is_draft_call) && $is_draft_call ) || isset($is_clone_call) && $is_clone_call) {
                                    ?>
                                        //@mitesh@09092025#RepeatSection - when question list load for draft then only call this function on DOMContentLoaded
                                        document.addEventListener('DOMContentLoaded', function() {
                                            callDrpdownOptionSelected(drpDownSelector, '<?= $value->fvf_main_field_id; ?>', '<?= $question_count + 1 ?>', '<?= $value->is_answer_remark_required ?>', '<?= $answerRemark ?>', 'onload', '<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>');
                                        });
                                    <?php
                                    }
                                    #@mitesh@30012025 - #TotalScroreRepeatSection
                                    #When there is ajax call for repeat section and during load this view. The DOMContentLoaded event will not trigger
                                    #So we can direcly call the releated function. 
                                    if (isset($repeat_section_call) && $repeat_section_call) {
                                    ?>
                                        callDrpdownOptionSelected(drpDownSelector, '<?= $value->fvf_main_field_id; ?>', '<?= $question_count + 1 ?>', '<?= $value->is_answer_remark_required ?>', '<?= $answerRemark ?>', 'onload', '<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>');
                                    <?php
                                    }
                                    ?>
                                </script>
                        <?php
                            }
                        }
                        ?>
                    </select>
                <?php
                } else if ($value->fvf_main_field_type == "Resource") { ?>
                    <select
                        class="required_input form-control DynamicSelect audit-id-option-select DynamicSelect_<?= $uniqueSectionCount ?> dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        id="dropdownAnswerType_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname","<?= $uniqueSectionCount ?>","<?= $uniqueQuestionCount?>")'
                        required>
                        <option value="">--- Select Resource ---</option>
                        <?php
                        $auditOptionNameMatched = false;
                        foreach ($value->field_options as $key_op => $value_op) {
                            //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
                                $queAnswer = $value_op->fvf_main_field_option_name;
                            }
                            $optionMeta = auditIdOptionMeta($value_op, $savedFieldOptionId, $queAnswer, $auditOptionNameMatched, $key_op);
                        ?>
                            <option
                                value="<?= htmlspecialchars($optionMeta['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                idname="<?= htmlspecialchars((string) $value_op->fvf_main_field_option_id, ENT_QUOTES, 'UTF-8'); ?>"
                                <?= $optionMeta['selected']; ?>>
                                <?= htmlspecialchars($optionMeta['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php
                            if ($optionMeta['selected'] === 'selected') {
                                auditIdOptionSyncScript($value->fvf_main_field_id, $uniqueSectionCount, $uniqueQuestionCount, $value_op->fvf_main_field_option_id);
                            }
                        }
                        ?>
                    </select>
                <?php
                } else if ($value->fvf_main_field_type == "Material") { ?>
                    <select
                        class="required_input form-control DynamicSelect DynamicSelect_<?= $uniqueSectionCount ?> dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        id="materialAnswerTypeMain<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        onchange="materialSelected(this,'Main','<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount?>')"
                        required>
                        <option value="">--- Select Material ---</option>
                        <?php
                        foreach ($value->field_options as $key_op => $value_op) {
                            //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
                                $queAnswer = $value_op->fvf_main_field_option_name;
                            }
                            $selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                        ?>
                            <option value="<?= $value_op->fvf_main_field_option_name; ?>" data-id="<?= $value_op->fvf_main_field_option_id; ?>" <?= $selected ?>>
                                <?= $value_op->fvf_main_field_option_name; ?></option>
                            <?php
                            if ($selected) {
                            ?>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        var dropdown = document.getElementById('materialAnswerTypeMain<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                        materialSelected(dropdown, 'Main', '<?= $value->fvf_main_field_id; ?>', '<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount?>');
                                    });
                                </script>
                        <?php
                            }
                        }
                        ?>
                    </select>
                    <?php
                    if ($value->is_fetchqty_btn) {
                    ?>
                        <div class="materialqtydiv mt-3" id="materialqtyDivMain<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" style="display: none;">
                            <button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'Main','<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount?>')">
                                Fetch Quantity
                            </button>
                            <p class="material-qtylabel" id="materialQtyLabelMain<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            </p>
                        </div>
                    <?php
                    }
                    ?>
                    <?php
                    if ($value->is_value) {
                    ?>
                        <div class="mt-2">
                            <input type="text" name="is_value[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" placeholder="Material Value" value="<?= $isValue; ?>" class="required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" required>
                        </div>
                    <?php } ?>

                <?php
                } else if ($value->fvf_main_field_type == "sku") { ?>
                    <select
                        class="required_input form-control <?= ($value->is_sku == '1') ? 'isSkuValidation' : '' ?> DynamicSelect DynamicSelect_<?= $uniqueSectionCount ?> dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        id="dropdownAnswerType_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","data-id","<?= $uniqueSectionCount ?>", "<?= $uniqueQuestionCount?>")'
                        required>
                        <option value="">--- Select SKU ---</option>
                        <?php
                        foreach ($value->field_options as $key_op => $value_op) {
                            //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
                                $queAnswer = $value_op->fvf_main_field_option_name;
                            }
                            $selected =  $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
                        ?>
                            <option value="<?= $value_op->fvf_main_field_option_name; ?>"
                                data-id="<?= $value_op->fvf_main_field_option_id; ?>"
                                jsonobject='<?= json_encode($value_op); ?>'
                                <?= $selected; ?>>
                                <?= $value_op->fvf_main_field_option_name; ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                    <?php if ($value->is_fetchqty_btn) { ?>
                        <div class="materialqtydiv mt-3" id="materialqtyDivMain<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" style="display: none;">
                            <button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'Main','<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount?>')">
                                Fetch Quantity
                            </button>
                            <p class="material-qtylabel" id="materialQtyLabelMain<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            </p>
                        </div>
                    <?php } ?>
                    <?php if ($value->is_value) { ?>
                        <div class="mt-2">
                            <input type="text" name="is_value[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" placeholder="Material Value" value="" class="required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" required>
                        </div>
                    <?php } ?>

                <?php
                } else if ($value->fvf_main_field_type == "User") { ?>
                    <select class=" required_input form-control DynamicSelect audit-id-option-select DynamicSelect_<?= $uniqueSectionCount ?> dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        id="dropdownAnswerType_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname","<?= $uniqueSectionCount ?>", "<?= $uniqueQuestionCount?>")'
                        required>
                        <option value="">--- Select User ---</option>
                        <?php
                        $auditOptionNameMatched = false;
                        foreach ($value->field_options as $key_op => $value_op) {
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
                                //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                                $queAnswer = $value_op->fvf_main_field_option_name;
                            }
                            $optionMeta = auditIdOptionMeta($value_op, $savedFieldOptionId, $queAnswer, $auditOptionNameMatched, $key_op);
                        ?>
                            <option
                                value="<?= htmlspecialchars($optionMeta['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                idname="<?= htmlspecialchars((string) $value_op->fvf_main_field_option_id, ENT_QUOTES, 'UTF-8'); ?>"
                                <?= $optionMeta['selected']; ?>>
                                <?= htmlspecialchars($optionMeta['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php
                            if ($optionMeta['selected'] === 'selected') {
                                auditIdOptionSyncScript($value->fvf_main_field_id, $uniqueSectionCount, $uniqueQuestionCount, $value_op->fvf_main_field_option_id);
                            }
                        }
                        ?>
                    </select>
                <?php
                } else if ($value->fvf_main_field_type == "Linked") { ?>
                    <select
                        class="required_input form-control <?= ($value->is_sku == '1') ? 'isSkuValidation' : '' ?> DynamicSelect audit-id-option-select DynamicSelect_<?= $uniqueSectionCount ?> dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        id="dropdownAnswerType_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname","<?= $uniqueSectionCount ?>", "<?= $uniqueQuestionCount?>")'
                        required>
                        <option value="">--- Select Value ---</option>
                        <?php
                        $auditOptionNameMatched = false;
                        foreach ($value->field_options as $key_op => $value_op) {
                            //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
                                $queAnswer = $value_op->fvf_main_field_option_name;
                            }
                            $optionMeta = auditIdOptionMeta($value_op, $savedFieldOptionId, $queAnswer, $auditOptionNameMatched, $key_op);
                        ?>
                            <option
                                value="<?= htmlspecialchars($optionMeta['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                idname="<?= htmlspecialchars((string) $value_op->fvf_main_field_option_id, ENT_QUOTES, 'UTF-8'); ?>"
                                jsonobject='<?= json_encode($value_op); ?>'
                                <?= $optionMeta['selected']; ?>>
                                <?= htmlspecialchars($optionMeta['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php
                            if ($optionMeta['selected'] === 'selected') {
                                auditIdOptionSyncScript($value->fvf_main_field_id, $uniqueSectionCount, $uniqueQuestionCount, $value_op->fvf_main_field_option_id);
                            }
                        }
                        ?>
                    </select>
                <?php
                } else if ($value->fvf_main_field_type == "Shift") {
                ?>
                    <select class="required_input form-control DynamicSelect audit-id-option-select DynamicSelect_<?= $uniqueSectionCount ?> dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        id="dropdownAnswerType_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname","<?= $uniqueSectionCount ?>", "<?= $uniqueQuestionCount?>")'
                        required>
                        <option value="">--- Select Shift ---</option>
                        <?php
                        $auditOptionNameMatched = false;
                        foreach ($value->field_options as $key_op => $value_op) {
                            //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
                                $queAnswer = $value_op->fvf_main_field_option_name;
                            }
                            $optionMeta = auditIdOptionMeta($value_op, $savedFieldOptionId, $queAnswer, $auditOptionNameMatched, $key_op);
                        ?>
                            <option
                                value="<?= htmlspecialchars($optionMeta['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                idname="<?= htmlspecialchars((string) $value_op->fvf_main_field_option_id, ENT_QUOTES, 'UTF-8'); ?>"
                                <?= $optionMeta['selected']; ?>>
                                <?= htmlspecialchars($optionMeta['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php
                            if ($optionMeta['selected'] === 'selected') {
                                auditIdOptionSyncScript($value->fvf_main_field_id, $uniqueSectionCount, $uniqueQuestionCount, $value_op->fvf_main_field_option_id);
                            }
                        }
                        ?>
                    </select>
                <?php
                } else if ($value->fvf_main_field_type == "DrillDown") {
                ?>
                    <!-- @mitesh-12062024 -->
                    <!-- @maulik@20032025 ## use htmlspecialchars function in api url -->

                    <!-- //@mitesh@07042025#PreventAutoSelectionInRepeatSection -- repeat_section_call attributed added with default false -->
                    <select
                        data-isautofill='<?= $isAutoFillAnswer ?>'
                        data-fieldtype='drilldown'
                        class="required_input form-control drillDown-select <?= in_array($value->fvf_main_field_type, $drillDownEnabledAnswerTypes) ? 'dropdown_answer_type_drilldown' : '' ?> DynamicSelect DynamicSelect_<?= $uniqueSectionCount ?> drillDown-select-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?> dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> dd_relational_<?= $value->drilldown_relational_qn_id; ?> question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        data-sectionkey="<?= $uniqueSectionCount ?>"
                        data-section-id="<?= $value_sec->fvf_section_id; ?>"
                        data-question-type="<?= $value->fvf_main_field_type ?>"
                        repeat_section_call="<?= isset($repeat_section_call) && $repeat_section_call ? 1 : 0 ?>"
                        data-question-id="<?= $value->fvf_main_field_id; ?>"
                        data-drilldown_api="<?= htmlspecialchars($value->drilldown_api, ENT_QUOTES, 'UTF-8'); ?>"
                        data-drilldownanswer="<?= $queAnswer ?>"
                        data-drilldownqueid="<?= $value->drilldown_relational_qn_id; ?>"
                        id="drillDownAnswertype_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        onchange="return drillDownOptionSelectedFn(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')"
                        maxqnum="<?= $value->fvf_max_question_number; ?>"
                        required>
                        <option value="">--- Select Answer ---</option>
                    </select>
                    <!-- @mitesh-12062024 -->
                <?php
                } else if ($value->fvf_main_field_type == "ExternalApi") {
                    //@kiran@08012024 - ExternalApi related changes
                ?>
                    <input
                        type="text"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        id="external_api_answer_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        placeholder="Answer Value"
                        value="<?= $queAnswer ?>"
                        class="required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        required>
                    <button
                        type="button"
                        class="btn default mb-2 mt-3"
                        onclick="fetchExternalApiData(<?= $value->fvf_main_field_id; ?>,'<?= $uniqueSectionCount ?>','<?=$uniqueQuestionCount?>')">
                        Fetch Data
                    </button>
                    <div class="mt-3 external_apidata_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                    </div>
                <?php
                } else if ($value->fvf_main_field_type == "Api") {
                    /*
                        @mitesh@09052025#Drilldown_API_Additional_Param - class=api_answer_type
                        data-sectionkey = section repeat number
                        data-question-id = question id added                        
                    */

                    //@mitesh17032026#PQCSLinkage
                    $selectedOptionId = "";    
                    if($_SERVER['HTTP_HOST'] == HERO_URL && isset($_GET['acceptance_form_id']))
                    {
                        $selectedOptionId = $_GET['acceptance_form_id'];
                    }
                    
                    $allowApiMultipleSelect = isset($value->allow_multiple_select)? $value->allow_multiple_select: 0; //@mitesh@03022026#ApiMultipleSelect
                    $allowMultiple = $allowApiMultipleSelect ? 'multiple' : ''; //@mitesh@03022026#ApiMultipleSelect

                    // @mitesh@21072025#FeatureApiAnsTypeExcludeSameOption -- if drilldown_exclude_same_option == 1 then and then exclude will work else work normal
                    $excludeOption = []; 

                    // Convert queAnswer string to array //@mitesh@03022026#ApiMultipleSelect- Logic changed
                    $queAnswerArr = array_map(
                        'trim',
                        explode(',', $queAnswer)
                    );

                    if (
                        isset($value_sec->saved_api_answer_data) &&
                        $value_sec->saved_api_answer_data &&
                        $value->drilldown_exclude_same_option == 1
                    ) {
                        $apiAnswers = $value_sec->saved_api_answer_data;
                      
                        //@mitesh@03022026#ApiMultipleSelect
                        $excludeOption = isset($apiAnswers->{$value->fvf_main_field_id})
                            ? $apiAnswers->{$value->fvf_main_field_id}
                            : [];
                            
                        //@mitesh@03022026#ApiMultipleSelect
                        $excludeOption = array_values(array_filter(array_map(
                            'trim',
                            explode(',', implode(',', $excludeOption))
                        )));

                        // Remove matching answers
                        $excludeOption = array_values(
                            array_filter($excludeOption, function ($v) use ($queAnswerArr) {
                                return !in_array(trim($v), $queAnswerArr, true);
                            })
                        );
                    }

                    //@mitesh@15092025#API_ExcludeSameOptionInRepeatQuestion
                    $apiQuestionSelectedAnswers = (isset($api_question_selected_answers) && $api_question_selected_answers) ? $api_question_selected_answers : [];
                    if($apiQuestionSelectedAnswers)
                    {
                        $excludeOption+=$apiQuestionSelectedAnswers;
                    }
                ?>
                    <select
                        data-fieldtype='api'
                        data-questionid="<?= $value->fvf_main_field_id; ?>"
                        data-question-sequence=""
                        class="<?= in_array($value->fvf_main_field_type, $drillDownEnabledAnswerTypes) ? 'dropdown_answer_type_drilldown' : '' ?> required_input form-control DynamicSelect DynamicSelect_<?= $uniqueSectionCount ?> dropdown_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?=$uniqueQuestionCount?> api_answer_type_<?= $value->fvf_main_field_id; ?> question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> api-select-<?= $uniqueSectionCount ?> api_answer_type_exclude_option"
                        data-question-type='<?= $value->fvf_main_field_type ?>'
                        data-section-id="<?= $value_sec->fvf_section_id; ?>"
                        data-exclude-same-option="<?= $value->drilldown_exclude_same_option; ?>"
                        <?php //@mitesh@19062026#RepeatSectionForAPI - Added data-isautofill on API select so JS can apply default/autofill after repeat-section option exclusion ?>
                        data-isautofill="<?= $isAutoFillAnswer ? 1 : 0; ?>"
                        id="api_answer_type_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>][]"
                        onchange="return apiDropdownChange(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?=$uniqueQuestionCount?>')"
                        required
                        is-multiple="<?= $allowApiMultipleSelect ?>"
                        data-sectionkey="<?= $uniqueSectionCount ?>"
                        data-question-id="<?= $value->fvf_main_field_id; ?>"
                        <?= $allowMultiple ?> 
                        >
                        <!-- @mitesh@03022026#ApiMultipleSelect multiple added, name changed to array,is-multiple attribute added -->
                        <option value="">--- Select Value ---</option>
                        <?php
                        //@mitesh@19062026#RepeatSectionForAPI - Track first non-excluded option; $key_op==0 failed when drilldown_exclude_same_option skipped index 0 in repeat section/question
                        $apiDefaultOptionAssigned = false;
                        foreach ($value->field_options as $key_op => $value_op) {
                            if(!$value_op->fvf_main_field_option_name)
                            {
                                continue;
                            }
                            // @mitesh@21072025#FeatureApiAnsTypeExcludeSameOption
                            if($excludeOption && in_array($value_op->fvf_main_field_option_name, $excludeOption)) {
                                continue; // Skip options that are in the exclude list
                            }
                            
                            //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                            //@mitesh@19062026#RepeatSectionForAPI - Default first available option (not raw index 0) when isDefaultAnsAccept/isAutoFillAnswer and exclude-same-option removes earlier options
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && !$apiDefaultOptionAssigned) {
                                $queAnswer = trim($value_op->fvf_main_field_option_name);
                                $queAnswerArr = [trim($value_op->fvf_main_field_option_name)];
                                $apiDefaultOptionAssigned = true;
                            }
                            $selected = ($queAnswer && in_array($value_op->fvf_main_field_option_name, $queAnswerArr)) ? 'selected' : '';
                            
                            //@mitesh@17032026#ForSendForAcceptanceInHero-Via PQCS
                            if($selectedOptionId && $value_op->fvf_main_field_option_id == $selectedOptionId)
                            {
                                $selected = 'selected';
                            }
                        ?>
                            <option
                                data-optionid='<?= $value_op->fvf_main_field_option_id ?>'
                                data-optionvalue='<?= $value_op->fvf_main_field_option_id ?>'
                                value="<?= $value_op->fvf_main_field_option_name; ?>"
                                api_parameters_object='<?= json_encode($value_op->api_parameters_object); ?>'
                                <?= $selected; ?>>
                                <?= $value_op->fvf_main_field_option_name; ?>
                            </option>
                            <?php
                            // If the option is selected, add a script to call the JavaScript function
                            if ($selected) {
                            ?>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        var dropdown = document.getElementById('api_answer_type_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                        apiDropdownChange(dropdown, '<?= $value->fvf_main_field_id; ?>', '<?= $uniqueSectionCount ?>','<?=$uniqueQuestionCount?>');
                                    });
                                    <?php if (isset($repeat_section_call) && $repeat_section_call) { ?>
                                    <?php //@mitesh@19062026#RepeatSectionForAPI - Call apiDropdownChange on repeat-section AJAX load; DOMContentLoaded does not fire so default API selection and drilldown chain were not initialized ?>
                                    (function() {
                                        var dropdown = document.getElementById('api_answer_type_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                        if (dropdown) {
                                            apiDropdownChange(dropdown, '<?= $value->fvf_main_field_id; ?>', '<?= $uniqueSectionCount ?>','<?=$uniqueQuestionCount?>');
                                        }
                                    })();
                                    <?php } ?>
                                </script>
                        <?php
                            }
                        }
                        ?>
                    </select>
                    <div class="mt-3 apitype_labeldata apitype_labeldata_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                    </div>
                <?php
                }
                //@kiran@08012024 - ExternalApi related changes
                /*
                ** Commented by @mitesh@03092025 As it is duplicate
                else if ($value->fvf_main_field_type == "ExternalApi") {
                ?>
                    <input type="text" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                        id="externalApiAnswer_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        placeholder="Answer Value"
                        value="<?= $queAnswer ?>"
                        class="required_input form-control"
                        required>
                    <button type="button" class="btn default mb-2"
                        onclick="fetchExternalApiData(this,<?= $value->fvf_main_field_id; ?>,'<?= $uniqueSectionCount ?>')">
                        Fetch Data
                    </button>
                    <div class="mt-3 external_apidata_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                    </div>
                <?php
                } 
                */
                else if ($value->fvf_main_field_type == "Radio") {
                ?>
                    <div class="col-md-12 row">
                        <?php
                        foreach ($value->field_options as $key_op => $value_op) {
                            //for remarks required option type #vipin@10Jan2023
                            if ($value->is_answer_remark_required == 1) {
                                $value_op->is_option_remark_required = 1;
                            }

                            //@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
                            if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
                                $queAnswer = $value_op->fvf_main_field_option_name;
                            }
                        ?>
                            <div class="col-md-2 col-sm-12 radio-img-div p-0 <?= $value->radio_viewtype == 1 ? 'col-md-12' : ''; ?>">
                                <?php if ($value_op->fvf_main_field_option_image &&  $value->radio_viewtype == 0) { ?>
                                    <label class="radi_ans ">
                                        <input
                                            data-optionid='<?= $value_op->fvf_main_field_option_id ?>'
                                            class="img-radio required_input radioInput radioid_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?> question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                            data-section-id="<?= $value_sec->fvf_section_id; ?>"
                                            type="radio"
                                            data-fieldtype='radio'
                                            name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                                            value="<?= $value_op->fvf_main_field_option_name; ?>"
                                            idname="<?= $value_op->fvf_main_field_option_id; ?>"
                                            rel="<?= $value_op->is_notok_flag; ?>"
                                            data-rel="<?= isset($value->workflow_type) ? $value->workflow_type : ''; ?>"
                                            data-radioid="<?= $value->fvf_main_field_id . "_" . $uniqueSectionCount . "_" . $uniqueQuestionCount ?>"
                                            <?= $value_op->fvf_main_field_option_name == $queAnswer ? 'checked' : '' ?>>
                                        <?php
                                        $a = str_replace('#', '', $value_op->is_color_flag);
                                        ?>
                                        <img
                                            id="<?php echo 'color_code_' . $value->fvf_main_field_id . '_' . $value_op->enable_color_code_flag . '_' . $a; ?>"
                                            onclick="imgRadioClicked(this,<?= $value->fvf_main_field_id; ?>,'<?= $value_op->enable_color_code_flag; ?>','<?= $value_op->is_color_flag; ?>', '<?= $a ?>' )"
                                            width="100"
                                            height="100"
                                            src="<?= $value_op->fvf_main_field_option_image; ?>"
                                            alt="<?= $value_op->fvf_main_field_option_name; ?>">
                                        <input type="hidden" id="colorvalchangeinfo">
                                    </label>
                                <?php } else {
                                    if (in_array($value_op->fvf_main_field_option_name, ["OK", "Ok"])) { #Pending - KT required
                                        $accessKey = 'z';
                                    } elseif (in_array($value_op->fvf_main_field_option_name, ["NOTOK", "NOT OK", "NotOk", "Not OK", "Not Ok"])) {
                                        $accessKey = 'x';
                                    } else {
                                        $accessKey = 'c';
                                    }

                                    $onselect_submit = "";
                                    $onselect_submit_class = ""; //@mitesh@11032025#AutoSubmitOnRadio

                                    if ($value->is_submit_onselect) {
                                        // $onselect_submit = 'onchange="this.form.submit()"';
                                        $onselect_submit_class = 'radio_submit'; //@mitesh@11032025#AutoSubmitOnRadio
                                    }
                                ?>
                                    <label class="radi_ans <?= $value->radio_viewtype == 1 ? 'radio-view-button radio_view_button_' . $value->fvf_main_field_id . '_' . $uniqueSectionCount.'_'. $uniqueQuestionCount : ''; ?>">
                                        <?php
                                        $a = str_replace('#', '', $value_op->is_color_flag);
                                        $isChecked = $value_op->fvf_main_field_option_name == $queAnswer;
                                        ?>
                                        <input
                                            <?= $onselect_submit; ?>
                                            class="required_input radioInput radioid_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> <?= $onselect_submit_class ?>"
                                            data-fieldtype='radio'
                                            data-section-id="<?= $value_sec->fvf_section_id; ?>"
                                            accesskey="<?= $accessKey; ?>"
                                            type="radio"
                                            name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                                            value="<?= $value_op->fvf_main_field_option_name; ?>"
                                            rel="<?= $value_op->is_notok_flag; ?>"
                                            data-rel="<?= isset($value->workflow_type) ? $value->workflow_type : ''; ?>"
                                            maxqnum="<?= $value->fvf_max_question_number; ?>"
                                            data-radioid="<?= $value->fvf_main_field_id . "_" . $uniqueSectionCount . "_" . $uniqueQuestionCount ?>"
                                            radiovalue="<?= $value_op->fvf_main_field_option_value; ?>"
                                            id="radio_answer_type_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?=$uniqueQuestionCount?>_<?= $value_op->fvf_main_field_option_id ?>"
                                            data-optionid='<?= $value_op->fvf_main_field_option_id ?>'
                                            onchange="return radioOptionSelected(this,'<?= $value->fvf_main_field_id; ?>','<?= $value_op->enable_color_code_flag; ?>','<?= $value_op->is_color_flag; ?>','<?= $a ?>','<?= $value_op->is_option_remark_required; ?>','','','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>','<?= $value_op->fvf_main_field_option_id ?>')"
                                            question-unique-id="<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                            idname="<?= $value_op->fvf_main_field_option_id; ?>"
                                            remarkcheck="<?= $value_op->is_option_remark_required; ?>"
                                            attachmentcheck="<?= isset($value_op->is_option_attachment_required) ? $value_op->is_option_attachment_required : 0; //@mitesh@11082026#AttachmentAtOptionLevel ?>"
                                            style="width: 15px;height: 15px;"
                                            <?= $isChecked ? 'checked' : '' ?>>
                                        <span
                                            id="<?php echo 'color_code_' . $value->fvf_main_field_id . '_' . $value_op->enable_color_code_flag . '_' . $a; ?>">
                                            <?= $value_op->fvf_main_field_option_name; ?>
                                        </span>

                                        <input type="hidden" id="colorvalchangeid">
                                        <?php if ($isChecked) {
                                        ?>
                                            <script>
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    callRadioOptionSelect('#radio_answer_type_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>_<?= $value_op->fvf_main_field_option_id ?>', '<?= $value->fvf_main_field_id; ?>', '<?= $value_op->enable_color_code_flag; ?>', '<?= $value_op->is_color_flag; ?>', '<?= $a ?>', '<?= $value_op->is_option_remark_required; ?>', '<?= $taskResponsibleId ?>', 'onload', '<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount ?>', '<?= $value_op->fvf_main_field_option_id ?>');
                                                });

                                                <?php
                                                #@mitesh@30012025 - #TotalScroreRepeatSection
                                                #When there is ajax call for repeat section and during load this view. The DOMContentLoaded event will not trigger
                                                #So we can direcly call the releated function. 
                                                if (isset($repeat_section_call) && $repeat_section_call) {
                                                ?>
                                                    callRadioOptionSelect('#radio_answer_type_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>_<?= $value_op->fvf_main_field_option_id ?>', '<?= $value->fvf_main_field_id; ?>', '<?= $value_op->enable_color_code_flag; ?>', '<?= $value_op->is_color_flag; ?>', '<?= $a ?>', '<?= $value_op->is_option_remark_required; ?>', '<?= $taskResponsibleId ?>', 'onload', '<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount ?>', '<?= $value_op->fvf_main_field_option_id ?>');
                                                <?php
                                                }
                                                ?>
                                            </script>

                                        <?php } ?>
                                    </label>
                                <?php } ?>
                            </div>

                        <?php
                        }
                        ?>
                        <div id="radio-button-error<?= $value->fvf_main_field_id ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" style="display: none; color: red;">Please select a value</div>
                    </div>
                <?php
                } else if ($value->fvf_main_field_type == "Number") {
                ?>
                    <?php //added by vipin@22Nov2023
                    if ($other_data->is_validation_form == 1) { #Pending - KT Required
                        /*
                        ##@mitesh@16012025 - #Answer_Formula - code moved to formviaform_mainform_audit_screen
                        if ($value->is_validation == "1" && !empty($value->esg_answer_formula)) {
                            $validation_fields[] = $value->validation_fields;
                        }
                        */
                    ?>
                        <!-- @mitesh@25042025#is_outrange_nc_enabled = is_outrange_nc_enabled attribute added -->
                        <input
                            data-sectionkey="<?= $uniqueSectionCount ?>"
                            data-question-id="<?= $value->fvf_main_field_id; ?>"
                            data-question-type="<?= $value->fvf_main_field_type ?>"
                            class="required_input form-control <?= in_array($value->fvf_main_field_type, $drillDownEnabledAnswerTypes) ? 'other_answer_type_drilldown' : '' ?>"
                            type="text"
                            inputmode="decimal"
                            autocomplete="off"
                            id="numberidv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                            name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                            value="<?= htmlspecialchars((string) $queAnswer, ENT_QUOTES, 'UTF-8') ?>"
                            oninput="return checkFormValidation(this,{is_number_range:<?= $value->is_number_range ? $value->is_number_range : 0; ?>,number_min_range:<?= $value->number_min_range; ?>,number_max_range:<?= $value->number_max_range; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>},null, '<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')"
                            esg_answer_formula="<?= htmlspecialchars($value->esg_answer_formula ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            number_max_range="<?= $value->number_max_range ?>"
                            number_min_range="<?= $value->number_min_range ?>"
                            is_number_range="<?= $value->is_number_range ? $value->is_number_range : 0; ?>"
                            is_outrange_nc_enabled="<?= $value->is_outrange_nc_enabled ?>"
                            is_remark_outrange="<?= $value->is_remark_outrange ?>"
                            required>
                    <?php }
                    //end
                    else {
                    ?>
                        <input
                            data-sectionkey="<?= $uniqueSectionCount ?>"
                            data-question-id="<?= $value->fvf_main_field_id; ?>"
                            data-question-type="<?= $value->fvf_main_field_type ?>"
                            type="text"
                            inputmode="decimal"
                            autocomplete="off"
                            id="numberidv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                            name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                            value="<?= htmlspecialchars((string) $queAnswer, ENT_QUOTES, 'UTF-8') ?>"
                            class="required_input form-control <?= in_array($value->fvf_main_field_type, $drillDownEnabledAnswerTypes) ? 'other_answer_type_drilldown' : '' ?> question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                            oninput="return checkNumberRange(this,{is_number_range:<?= $value->is_number_range ? $value->is_number_range : 0; ?>,number_min_range:<?= $value->number_min_range; ?>,number_max_range:<?= $value->number_max_range; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>,is_remark_outrange:<?= $value->is_remark_outrange; ?>,is_answer_remark:<?= $value->is_answer_remark; ?>,is_answer_remark_required:<?= $value->is_answer_remark_required; ?>},'<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>')"
                            is_outrange_nc_enabled="<?= $value->is_outrange_nc_enabled ?>"
                            required>
                        <?php

                        if ($queAnswer) {
                        ?>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    //alert("Check Number Range called");
                                    var numberRange = document.querySelector('#numberidv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                    checkNumberRange(numberRange, {
                                        is_number_range: <?= $value->is_number_range ? $value->is_number_range : 0; ?>,
                                        number_min_range: <?= $value->number_min_range; ?>,
                                        number_max_range: <?= $value->number_max_range; ?>,
                                        question_id: <?= $value->fvf_main_field_id; ?>,
                                        is_nc_flag: <?= $value->is_nc_flag; ?>,
                                        is_remark_outrange: <?= $value->is_remark_outrange; ?>,
                                        is_answer_remark: <?= $value->is_answer_remark; ?>,
                                        is_answer_remark_required: <?= $value->is_answer_remark_required; ?>
                                    }, '<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount?>' , 'onload')
                                });
                            </script>
                    <?php
                        }
                    } ?>

                <?php } else if ($value->fvf_main_field_type == 'Scoring') {
                    //check if question of range exist in form #vipin@09May2023
                    $is_range = 1;
                    $range_que[] = $value->fvf_main_field_id . "_" . $uniqueSectionCount. "_" . $uniqueQuestionCount;
                    
                    //@mitesh@27062025#AutofillForScoring
                    $isDefaultValueOfSlider = 0;
                    if(($isDefaultAnsAccept || $isAutoFillAnswer))
                    {
                        $isDefaultValueOfSlider = 1;
                    }
                    //@mitesh@15052025#AutofillAns
                    if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer) {
                        $queAnswer = $value->scoring_min_range;
                    }
                ?>
                    <div class="mt-3">
                        <div class="border-top-0">
                            <div class="range_sliderdiv">
                                <input
                                    class="required_input ex5 total_score range_slider"
                                    id="vrange_slider_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    type="text"
                                    name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                                    data-slider-min="<?= $value->scoring_min_range; ?>"
                                    data-slider-max="<?= $value->scoring_max_range; ?>"
                                    data-slider-step="<?= $value->scoring_step_range; ?>"
                                    data-slider-value="<?= $queAnswer ? $queAnswer : $value->scoring_min_range ?>"
                                    is-default-ans="<?= $isDefaultValueOfSlider //@mitesh@27062025#AutofillForScoring ?>"
                                    maxqnum="<?= $value->fvf_max_question_number; ?>"
                                    question-id="<?= $value->fvf_main_field_id; ?>"
                                    question-unique-id="<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    onchange="return rangeslidervalue(this)" />

                                <?php
                                if ($queAnswer) {
                                ?>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            callRangeslidervalue("#vrange_slider_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>");
                                        });
                                        <?php
                                        #@mitesh@30012025 - #TotalScroreRepeatSection
                                        #When there is ajax call for repeat section and during load this view. The DOMContentLoaded event will not trigger
                                        #So we can direcly call the releated function. 
                                        if (isset($repeat_section_call) && $repeat_section_call) {
                                        ?>
                                            callRangeslidervalue("#vrange_slider_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>");
                                        <?php
                                        }
                                        ?>
                                    </script>
                                <?php
                                }
                                ?>
                                <div
                                    class="clone_div"
                                    clone_id="<?= $uniqueSectionCount ?>"
                                    data-id="slider-error<?= $value->fvf_main_field_id; ?>"
                                    id="slider-error<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    style="display: none; color: red;">Please select a value</div>
                            </div>
                        </div>
                    </div>
                <?php
                } else if ($value->fvf_main_field_type == "Attachment") { ?>
                    <div class="">
                        <label class="form-label">Answer
                            <?php
                            $helpText = "";
                            if (isset($value->is_attachment_mandatory_required) && $value->is_attachment_mandatory_required == 1) {
                                $helpText = "{$value->attachment_upload_limit} attachment required";
                            } else {
                                $helpText = "Maximum {$value->attachment_upload_limit} attachment";
                            }
                            ?>
                            <span class="sub-label">(<?= $helpText ?>)</span>
                        </label>
                        <?php
                        // echo "<pre>";
                        // print_r($value);
                        // echo "</pre>";
                        if ($answerAttachment) {
                        ?>
                            <div class="mb-2 col-md-12 p-0">
                                <a
                                    class="mb-10 view_attachment view_que_attachment_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    href="<?= $answerAttachment ?>"
                                    target="_blank" rel="noopener noreferrer"
                                    title="click here to view in full screen">
                                    View Attachment
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-sm delete-saved-attachment-icon delete_que_saved_attachment_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    data-img-url="<?= $answerAttachment ?>"
                                    data-img-name=<?= basename($answerAttachment) ?>
                                    title="Delete"
                                    onclick="deleteMedia(this,'#ans_attachment_temp_file_id_','<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>','#answer_image_','saved_que_attachment','<?= $queAnswerId ?>','1')">&times;</button>
                            </div>
                        <?php
                        }
                        ?>
                        <input
                            type="hidden"
                            class="hidden_value question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                            name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                            value="<?= $queAnswer ?>"
                            id="audit_temp_file_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                        <input
                            type="file"
                            accept=".xls,.xlsx,.csv,.doc,.docx,.ppt,.pptx,.pdf,.jpg,.jpeg,.png,.gif,.bmp,.txt,.mp4"
                            <?= $value->attachment_upload_limit > 1 ? "multiple" : "" ?>
                            data-is_mandatory="<?= $value->is_attachment_mandatory_required; // @mitesh@20022024#MultipleAttachment 
                                                ?>"
                            data-max_upload_limit="<?= $value->attachment_upload_limit; // @mitesh@20022024#MultipleAttachment 
                                                    ?>"
                            name="answer_attachment[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                            id="answer_attachment_file_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                            class="required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                            onchange="readFileUploadQues(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>');" <?= !$answerAttachment ? 'required' : '' ?>>
                        <a style="display: none;" class="mb-10" id="preview_attachment_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" href="" target="_blank" rel="noopener noreferrer" title="Click here to preview attachment">Preview Attachment</a>
                    </div>
                <?php
                } else if ($value->fvf_main_field_type == "MultipleImage") { ?>
                    <div class="mt-3">
                        <label class="form-label">Answer
                            <?php

                            #@mitesh@13052025 - if in any case multi_imageupload_limit value not found or found <=0 then manually assign its value with 1 so it works smoothly
                            if (!$value->multi_imageupload_limit || $value->multi_imageupload_limit <= 0) {
                                $value->multi_imageupload_limit = 1;
                            }

                            $helpText = "";
                            if (isset($value->is_multiimage_mandatory_required) && $value->is_multiimage_mandatory_required == 1) {
                                $helpText = "{$value->multi_imageupload_limit} images required";
                            } else {
                                $helpText = "Maximum {$value->multi_imageupload_limit} image";
                            }
                            ?>
                            <span class="sub-label">(<?= $helpText ?>)</span>
                        </label>
                        <div class="MultipleImageDiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            <?php
                            if ($answerMultipleImage) {
                            ?>
                                <div class="row col-md-12">
                                    <?php
                                    foreach ($answerMultipleImage as $img) {
                                        if ($img) {
                                            $imgClass = $value->fvf_main_field_id . '_' . $uniqueSectionCount . '_' . $uniqueQuestionCount . '_' . random_int(1, 1000) . '_' . strtotime("now");
                                    ?>
                                            <div class="image-container attachment_preview_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> <?= $imgClass ?>_div">
                                                <img title="Click here to preview" src="<?= $img ?>" onclick="showDetails('<?= $img ?>')" alt="Image" class="img_preview mr-2">
                                                <span
                                                    class="delete-icon"
                                                    title="Delete"
                                                    data-class="<?= $imgClass ?>"
                                                    data-img-url="<?= $img ?>"
                                                    data-img-name=<?= basename($img) ?>
                                                    onclick="deleteMedia(this,'#audit_temp_image_id_ma_','<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>','#answer_file_ma_','saved','<?= $queAnswerId ?>','2')">&#10006;</span>
                                            </div>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            <?php
                            }
                            ?>
                            <input type="hidden" class="hidden_value question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?= $uniqueQuestionCount ?>][]" value="<?= $queAnswer ?>" id="audit_temp_image_id_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">

                            <input type="hidden" value="<?= $queAnswer ?>" class="hidden_value question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> audit_temp_image_file_cls" id="audit_temp_image_file_id_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            <input
                                type="file"
                                multiple
                                accept="image/*"
                                name="answer_multi_image[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                                id="answer_file_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                class="required_input form-control multiple_image_input answser_image_input question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> answser_image_input_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                data-max_upload_limit="<?= $value->multi_imageupload_limit; ?>"
                                data-multi_imageupload_limit="<?= ($answerMultipleImageValue && !empty($answerMultipleImageValue)) ? ($value->multi_imageupload_limit - count($answerMultipleImageValue)) : $value->multi_imageupload_limit; ?>"
                                data-is_multiimage_mandatory_required="<?= isset($value->is_multiimage_mandatory_required) ? $value->is_multiimage_mandatory_required : 1 ?>"
                                onchange="readImageUploadQues(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>','MultipleImage');"
                                <?= !$answerMultipleImage ? 'required' : '' ?>>
                            <i class="fa fa-camera ml-3 mt-2 cursor-pointer fs-30"
                                onclick="fnStartCamera('<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>','MultipleImage')">
                            </i>
                            <div class="imagepreviewdiv imagepreviewdiv_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"></div>
                        </div>
                        <!-- Camera -->
                        <div class="cameraDiv_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?> col-md-12 p-0 mt-2" style="display:none;">
                            <div class="cameraView_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?> col-md-4 pl-0">
                                <video class="video-div" id="video_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" width="320" height="240" autoplay></video>
                                <button type="button" class="btn btn-primary" onclick="fnCapureImage(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>','MultipleImage','<?= $value->multi_imageupload_limit; ?>')" accesskey="a"><i class="fa fa-camera" title="Capture"></i></button>
                                <button type="button" class="btn btn-danger" onclick="closeCamera('<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount ?>','MultipleImage')"><i class="fa fa-times" title="Cancel"></i></button>
                            </div>
                            <div class="canvasView_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> col-md-8">
                                <canvas id="capture_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" width="500" height="300" style="display: none;"></canvas>
                                <div class="cameraImagePreview_ma_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> camera-img-preview">
                                </div>
                            </div>
                        </div>
                        <!-- End -->
                    </div>
                <?php } else if($value->fvf_main_field_type == "scan_to_api") { ?>
                    <!-- //@kiran@02012026#scantoapi -->
                    <style>
                        .api-response {
                            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                            line-height: 1.6;
                            font-size: 14px;
                        }
                        .scantoapi-answer-wrapper {
                            position: relative;
                        }
                        .scantoapi-answer-wrapper-input {
                            padding-right: 35px;
                            background-color: #e9ecef !important;
                            pointer-events: none !important;
                            user-select: none;
                            caret-color: transparent;
                            width: 100% !important;
                        }
                        .scantoapi-success-icon {
                            position: absolute;
                            right: 10px;
                            top: 50%;
                            transform: translateY(-50%);
                            color: #28a745;
                            font-weight: bold;
                            font-size: 18px;
                            display: none;
                            z-index: 9999;
                        }
                        .api-key-value {
                            font-size: 14px;
                            word-break: break-all;
                        }
                        .api-key {
                            color: #000;
                            font-weight: 600;
                        }
                        .api-value {
                            color: #333;
                        }
                    </style>
                    <!-- //@kiran@23022026#scantoapiAnswerValidate -->
                    <div class="api-input-group container-fluid">
                        <div class="row align-items-end">

                            <!-- Scan Input -->
                            <div class="col-md-5 col-sm-12 mb-2">
                                <!-- <label class="font-weight-bold">Scanned Value</label> -->
                                <input
                                    type="text"
                                    name="answer_scanapi[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                                    id="scantoapi_scanvalue_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    value="<?= $queAnswer; ?>"
                                    class="form-control"
                                    placeholder="Enter or Scan Value"
                                    data-api-url="<?= htmlspecialchars($value->api_url); ?>"
                                    <?php if (!empty($queAnswer)): //@mitesh@29052026#ScanToApi - when draft answer exists, mark this input for auto-fetch on page load ?>
                                    data-scantoapi-auto-fetch="1"
                                    data-question-id="<?= $value->fvf_main_field_id; ?>"
                                    data-clone-id="<?= $uniqueSectionCount ?>"
                                    data-question-counter="<?= $uniqueQuestionCount ?>"
                                    <?php endif; //@mitesh@29052026#ScanToApi - end auto-fetch attributes ?>>
                            </div>

                            <!-- Fetch Button -->
                            <div class="col-md-2 col-sm-12 mb-2">
                                <!-- <label style="visibility:hidden;">Fetch</label> -->
                                <button
                                    type="button"
                                    class="btn btn-primary btn-block"
                                    onclick="fetchScanToApiData(<?= $value->fvf_main_field_id; ?>,'<?= $uniqueSectionCount ?>','<?=$uniqueQuestionCount?>')">
                                    Fetch Data
                                </button>
                            </div>

                            <!-- API Answer -->
                            <div class="col-md-5 col-sm-12 mb-2">
                                <!-- <label class="font-weight-bold">Scanned Answer</label> -->
                                <div class="scantoapi-answer-wrapper">
                                    <input
                                        type="text"
                                        name="answer[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                                        id="scantoapi_answer_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                        value=""
                                        class="required_input form-control scantoapi-answer-wrapper-input"
                                        placeholder="Scanned Answer"
                                        required
                                        readonly
                                    >
                                    <span class="scantoapi-success-icon"
                                        id="scantoapi_icon_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                        style="display:none;">
                                        ✓
                                    </span>
                                </div>
                            </div>

                        </div>

                        <!-- Preview Section -->
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div id="scantoapipreview_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" 
                                    class="api-preview p-3 border rounded bg-light" 
                                    style="min-height: 100px;">
                                    <p class="text-muted mb-0">
                                        No data fetched yet. Enter answer and click "Fetch Data".
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end@kiran@23022026#scantoapiAnswerValidate -->
                <?php } ?>

                <!-- //Question type if ends -->

                <!-- Answer Extra Option Div -->
                <div class="answer-extra-options answer_extra_options_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                    <!-- NC button -->
                    <input class="hidden_flag_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" id="is_nc_marked_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="is_nc_marked[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" type="hidden" value="">
                    <!-- Improvement Flag -->
                    <input class="hidden_flag_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" id="is_improvement_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="is_improvement[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" type="hidden" value="0">
                    <!-- RNC Flag -->
                    <input class="hidden_flag_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" id="is_rnc_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="is_rnc[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" type="hidden" value="0">
                    <!-- NA Flag -->
                    <input id="is_na_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="is_na[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?= $uniqueQuestionCount ?>]" type="hidden" value="0" class="is_na_hidden">
                    <!-- Not Audited Flag @mitesh@24022026#NotAuditedButton -->
                    <input id="is_not_audited_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="is_not_audited[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?= $uniqueQuestionCount ?>]" type="hidden" value="0">

                    <!-- Action Node assigned NC Users Ids -->
                    <input id="workflow_userids_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="workflow_userids[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" type="hidden" value="<?=$is_draft_call == 1 ? $value->answer_object->workflow_userids : '';?>">
                    <!-- Action Node Selected Workflow Type  -->
                    <input id="workflow_type_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="workflow_type[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" type="hidden" value="<?=$is_draft_call == 1 ? $value->answer_object->workflow_type : '';?>">
                    <!-- Action Node Target Date if applied any  -->
                    <input id="workflow_target_date_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="workflow_target_date[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" type="hidden" value="<?=$is_draft_call == 1 ? $value->answer_object->workflow_target_date : '';?>">
                    <!-- Action Node NC form id if applied any  -->
                    <input id="workflow_ncform_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="workflow_ncform_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" type="hidden" value="<?=$is_draft_call == 1 ? $value->answer_object->workflow_ncform_id : '';?>">

                    <!-- Below Inputs are pending #Pending-->
                    <input id="is_nc_hold<?= $value->fvf_main_field_id; ?>" name="is_nc_hold[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" type="hidden" value="0">

                    <!-- Question Flag Icons Div -->
                    <div class="question-flags-icons">
                        <?php if ($value->is_answer_remark) { //Answer Remark if starts #AnswerRemark
                        ?>
                            <i
                                title="Add Remark"
                                data-remark="<?= $value->is_answer_remark_required ?>"
                                class="fa fa-pencil icon-flag answer_remark_add_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?> <?= ($value->is_answer_remark_required) ? 'active-icon' : ''; ?> icon_flag_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                onclick="return answerRemarkClicked(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>')">
                            </i>

                            <!-- Check if Remark is added or not -->
                            <?php if ($answerRemark) : ?>
                                <script>
                                    // Use the same class to find the element after it has been added to the DOM
                                    document.addEventListener("DOMContentLoaded", function() {
                                        var element = document.querySelector('.answer_remark_add_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                        if (element) {
                                            answerRemarkClicked(element, '<?= $value->fvf_main_field_id; ?>', '<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>');
                                        }
                                    });
                                </script>
                            <?php endif; ?>
                            <!-- /Check if Remark is added or not -->

                        <?php
                        } //Answer Remark if ends 
                        ?>

                        <span
                            title="Mark as NC"
                            class="icon-flag ncmarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?> icon_flag_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                            style="display: <?= ($value->is_nc_flag) ? 'block' : 'none' ?>;"
                            rel="<?= isset($value->workflow_type) ? $value->workflow_type : ''; ?>"
                            checktarget="<?= $value->is_targetdate_required; ?>"
                            onclick="return markAsNCchecked(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>')">
                            <?= $value->fvf_main_field_nc_name; ?>
                        </span>

                        <!-- Check if NC was clicked or not -->
                        <?php if ($isNcMarked) : ?>
                            <script>
                                // Use the same class to find the element after it has been added to the DOM
                                document.addEventListener("DOMContentLoaded", function() {
                                    var element = document.querySelector('.ncmarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                    if (element) {
                                        markAsNCchecked(element, '<?= $value->fvf_main_field_id; ?>', '<?= $uniqueSectionCount ?>', '<?= $uniqueQuestionCount?>', <?= $taskResponsibleId ?>, "A", true, '<?= $workFlowData ? json_encode($workFlowData) : null ?>');
                                    }
                                });
                            </script>
                        <?php endif; ?>
                        <!-- /Check if NC was clicked or not -->


                        <?php
                        if ($value->is_improvement) { #MarkAsImprovement
                        ?>
                            <span
                                title="Mark as Improvement"
                                class="icon-flag improvement-flag IMarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> icon_flag_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                onclick="return markedAsImprovement(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>')">
                                I
                            </span>
                            <?php
                            if ($isImprovement) {
                            ?>
                                <script>
                                    // Use the same class to find the element after it has been added to the DOM
                                    document.addEventListener("DOMContentLoaded", function() { //#Pending
                                        var element = document.querySelector('.IMarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                        if (element) {
                                            markedAsImprovement(element, '<?= $value->fvf_main_field_id; ?>', '<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>');
                                        }
                                    });
                                </script>
                            <?php
                            }
                            ?>
                        <?php
                        } #MarkAsImprovement - End
                        ?>

                        <?php if ($value->is_rnc) { #MarkAsRNC 
                        ?>
                            <span
                                title="Mark as RNC"
                                class="icon-flag RNCMarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> icon_flag_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                onclick="return isRNCMarked(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')">
                                <?=$value->fvf_main_field_rnc_name?$value->fvf_main_field_rnc_name:'RNC'?>
                            </span>
                            <?php
                            if ($isRNC) {
                            ?>
                                <script>
                                    // Use the same class to find the element after it has been added to the DOM
                                    document.addEventListener("DOMContentLoaded", function() { //#Pending
                                        var element = document.querySelector('.RNCMarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                        if (element) {
                                            isRNCMarked(element, '<?= $value->fvf_main_field_id; ?>', '<?= $uniqueSectionCount ?>');
                                        }
                                    });
                                </script>
                            <?php
                            }
                            ?>
                        <?php } #MarkAsRNC - End 
                        ?>

                        <?php if ($value->is_na) { #MarkAsNA 
                        ?>
                            <span
                                class="icon-flag na-icon NAMarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                onclick="return isNAMarked(this,'<?= $value->fvf_main_field_id; ?>','<?= $value->fvf_main_field_type ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>')">
                                <?=$value->fvf_main_field_na_name?$value->fvf_main_field_na_name:'NA'?>
                            </span>
                            <?php
                            if ($isNa) {
                            ?>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        var element = document.querySelector('.NAMarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                        if (element) {
                                            isNAMarked(element, '<?= $value->fvf_main_field_id; ?>', '<?= $value->fvf_main_field_type ?>', '<?= $uniqueSectionCount ?>','<?=$uniqueQuestionCount?>');
                                        }
                                    });
                                </script>
                            <?php
                            }
                            ?>
                        <?php
                        } #MarkAsNA - End
                        ?>

                        <?php if ($value->is_not_audited) { //@mitesh@24022026#NotAuditedButton
                        ?>
                            <span
                                class="icon-flag not-audited-icon NotAuditedMarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                onclick="return isNotAuditedMarked(this,'<?= $value->fvf_main_field_id; ?>','<?= $value->fvf_main_field_type ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>')">
                                <?=$value->fvf_main_field_not_audited_name?$value->fvf_main_field_not_audited_name:'Not Audited'?>
                            </span>
                            <?php
                            if ($isNotAudited) {
                            ?>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        var element = document.querySelector('.NotAuditedMarked_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                        if (element) {
                                            isNotAuditedMarked(element, '<?= $value->fvf_main_field_id; ?>', '<?= $value->fvf_main_field_type ?>', '<?= $uniqueSectionCount ?>','<?=$uniqueQuestionCount?>');
                                        }
                                    });
                                </script>
                            <?php
                            }
                            ?>
                        <?php
                        } #MarkAsNA - End
                        ?>

                    </div>
                    <!-- Question Flag Icons Div -->

                    <!-- RelationalQuesAnswer Div -->
                    <div class="relationalQuesAnswer">
                        <input type="hidden" name="[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?= $uniqueQuestionCount ?>][]" value="<?= $answer_number_values; ?>">
                        <!-- AnswerNumberDiv -->
                        <div id="AnswerNumberDiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="mt-3" style="display: <?= $value->is_number_value ? 'block' : 'none'; ?>;">
                            <?php
                            $anvLoop = 0; //Answer Number Values
                            $anvCount = $answer_number_values_array ? count($answer_number_values_array) : 0;

                            $numberValueAr = [
                                'is_number_value' => $value->is_number_value,
                                'fvf_section_id' => $value_sec->fvf_section_id,
                                'uniqueSectionCount' => $uniqueSectionCount,
                                'uniqueQuestionCount' => $uniqueQuestionCount,
                                'fvf_main_field_id' => $value->fvf_main_field_id,
                                'value' => '',
                                'remove_btn' => 0
                            ];
                            ?>
                            <label class="form-label"><?= $value->number_value_label ? $value->number_value_label : 'Number Value'; ?></label><!-- @shraddha@15062024 --->
                            <div class="number_value_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                                <?php
                                foreach ($answer_number_values_array as $anv) {
                                    $numberValueAr['value'] =  $answer_number_values_array[$anvLoop];
                                    $numberValueAr['remove_btn'] =  ($anvLoop == 0) ? 0 : 1;
                                    $this->load->view("form_via_form/webaudit/main/v3/number_value", $numberValueAr);
                                    $anvLoop++;
                                }
                                ?>
                            </div>
                            <?php
                            $numberValueAr['value'] = ''; //For Add More button pass value as empty
                            $numberValueAr['remove_btn'] = 1; //For Add More button pass remove_btn = 1
                            ?>
                            <button type="button" class="btn btn-primary mt-2" onclick="cloneNumberValue(this,'<?= htmlspecialchars(json_encode($numberValueAr), ENT_QUOTES, 'UTF-8') ?>')">Add New</button>
                        </div>
                        <!-- /.AnswerNumberDiv -->
                    </div>
                    <!-- /.RelationalQuesAnswer Div -->

                    <!-- Answer Remark Div #AnswerRemark -->
                    <div id="answer_remark_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="answer_remark_div mt-3" is_answer_remark_require="<?= ($value->is_answer_remark_required) ?>" style="display: <?= ($value->is_answer_remark_required) ? 'block' : 'none'; ?>;">

                        <!-- @kiran@03072025#feature_answer_remark_label_web -->
                        <label class="form-label"><?=$value->answer_remark_label ? $value->answer_remark_label : 'Remark';?></label>
                        <!-- end@kiran -->

                        <textarea id="answer_remark_field_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="answer_remark[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" class="required_input form-control" oninput="showClearButton(this,'clear_remark<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>')" <?= ($value->is_answer_remark_required) ? 'required' : ''; ?>><?= $answerRemark ?></textarea>

                        <!-- Clear Remark button will only visible if remakr field have some value  -->
                        <input
                            id="clear_remark<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                            type="button"
                            name="Clear"
                            class="btn btn-alert mt-2 "
                            value="Clear"
                            onclick="return clearRemark('<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')"
                            style="display:<?= $answerRemark ? 'block' : 'none' ?>">

                        <?php
                        if ($answerRemark || $value->is_answer_remark_required) {
                        ?>
                            <script type="text/javascript">
                                // Call checkFormValidation function on page load
                                document.addEventListener('DOMContentLoaded', function() { //#Pending
                                    var inputElement = document.querySelector('#numberidv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
                                    checkFormValidation(inputElement, {
                                            is_answer_remark_required: '<?= $value->is_answer_remark_required; ?>',
                                            is_number_range: '<?= $value->is_number_range; ?>',
                                            number_min_range: '<?= $value->number_min_range; ?>',
                                            number_max_range: '<?= $value->number_max_range; ?>',
                                            question_id: '<?= $value->fvf_main_field_id; ?>',
                                            is_nc_flag: '<?= $value->is_nc_flag; ?>'
                                        },
                                        '<?= !empty($validation_fields) ? json_encode($validation_fields) : "" ?> ',
                                        '<?= $uniqueSectionCount ?>',
                                        '<?= $uniqueQuestionCount ?>',
                                        'onload'
                                    );
                                });
                            </script>
                        <?php
                        }
                        ?>
                    </div>
                    <!-- /.Answer Remark Div #AnswerRemark -->

                    <!-- NC marked Div #NCMarked Replacement:: #NCmarkedDiv == #nc_marked_div -->
                    <div id="nc_marked_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="mt-3" style="display: none;">

                        <!-- Div for Action Node based NC -->
                        <div class="action-workflow-div hide">
                            <div id="workflow_usernames_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="mb-2" style="display: none;">
                                <strong>Task Responsibility</strong> : <span></span>
                            </div>
                            <div id="workflow_targetdate_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="mb-2" style="display: none;">
                                <strong>Task Target Date</strong> : <span></span>
                            </div>
                            <div id="workflow_userselection_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="mb-2">
                                <label class="form-label">Task Responsibility</label>
                                <select name="workflow_manual_user_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" class="form-control DynamicSelect DynamicSelect_<?= $uniqueSectionCount ?>" style="<?= $columnstyle!="col-md-4"?'width: 100%;':''; ?>">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div id="workflow_targetselection_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="mb-2">
                                <label class="form-label">Task Target Date</label>
                                <input type="text" class="form-control m_datepicker_date_targetdate" name="workflow_manual_targetdate[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]">
                            </div>
                        </div>
                        <!-- /.Div for Action Node based NC -->

                        <!-- Workflow Data -->
                        <?php
                        #Pending - #WorkflowData whole below check is pending 
                        if (($value->is_nc_label_first == true) || ($value->is_nc_label_second == true) || ($value->is_nc_label_third == true)  || ($value->is_nc_label_fourth == true)) :
                        ?>
                            <div class="nctypediv">
                                <strong>Select Nc Type</strong>
                                <div class="question-flags-icons">
                                    <input type="hidden" name="marked_nc_type[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" id="marked_nc_type<?= $value->fvf_main_field_id; ?>" value="0">
                                    <?php if ($value->is_nc_label_first == 1) : ?>
                                        <span class="icon-flag-new markAsNcTypeFirst<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeFirst<?= $value->fvf_main_field_id; ?>" rel="<?= isset($value->workflow_type) ? $value->workflow_type : ''; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 1)">
                                            <span style="color: #575962;">
                                                <?= $value->is_nc_label_first == 1 && $value->is_nc_label_name_type1 != '' ? $value->is_nc_label_name_type1 : 'Nc Label Type 1'; ?>
                                            </span></span>
                                    <?php endif; ?>
                                    <?php if ($value->is_nc_label_second == 1) : ?>
                                        <span class="icon-flag-new markAsNcTypeSecond<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeSecond<?= $value->fvf_main_field_id; ?>" rel="<?= isset($value->workflow_type) ? $value->workflow_type : ''; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 2)">
                                            <span style="color: #575962;">
                                                <?= $value->is_nc_label_second == 1 && $value->is_nc_label_name_type2 != '' ? $value->is_nc_label_name_type2 : 'Nc Label Type 2'; ?>
                                            </span> </span>
                                    <?php endif; ?>
                                    <?php if ($value->is_nc_label_third == 1) : ?>
                                        <span class="icon-flag-new markAsNcTypeThird<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeThird<?= $value->fvf_main_field_id; ?>" rel="<?= isset($value->workflow_type) ? $value->workflow_type : ''; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 3)">
                                            <span style="color: #575962;">
                                                <?= $value->is_nc_label_third == 1 && $value->is_nc_label_name_type3 != '' ? $value->is_nc_label_name_type3 : 'Nc Label Type 3'; ?></span>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($value->is_nc_label_fourth == 1) : ?>
                                        <span class="icon-flag-new markAsNcTypeFourth<?= $value->fvf_main_field_id; ?>" id="markAsNcTypeFourth<?= $value->fvf_main_field_id; ?>" rel="<?= isset($value->workflow_type) ? $value->workflow_type : ''; ?>" checktarget="<?= $value->is_targetdate_required; ?>" onclick="return markAsNcType(this,'<?= $value->fvf_main_field_id; ?>', 4)">
                                            <span style="color: #575962;">
                                                <?= $value->is_nc_label_fourth == 1 && $value->is_nc_label_name_type4 != '' ? $value->is_nc_label_name_type4 : 'Nc Label Type 4'; ?></span>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php
                        #Pending #WorkflowData All above condition is pending
                        endif;
                        ?>
                        <!-- Workflow Data -->

                        <!-- Normal Div (Without Action Node) -->
                        <div class="action-div-normal">
                            <!-- @bhavesh@16032026 @departmentwise @nc -->
                            <?php if($value->is_department_wise_nc == 1 && $value->is_nc_flag == 1) { ?>
                            <div class="mb-3" id="task_dept_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                                <label class="form-label">Department</label>
                                <select
                                    name="task_department_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                                    class="required_input form-control ncdept_cls DynamicSelect DynamicSelect_<?= $uniqueSectionCount ?>"
                                    question_id="<?= $value->fvf_main_field_id; ?>"
                                    id="select_task_department_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    style="width: 100%;" onchange="getTaskUsersByDepartment(this)" data-multi-user-nc="<?= $value->is_multi_nc_user_selection ?>" data-selected-userids="<?= $selected_workflow_userids ?>"
                                    required>
                                    <option value="" <?= $selected_department == '' ? 'selected' : '' ?> disabled>Select Department</option>
                                    <?php
                                    foreach ($department_list as $keyRes => $dept) {
                                    ?>
                                        <option
                                            value="<?= $dept; ?>"
                                            <?= $dept == $selected_department ? 'selected' : '' ?>>
                                            <?= $dept; ?>
                                        </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <?php } ?>
                            <div class="mb-3" id="task_res_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                                <label class="form-label">Task Responsibility</label>
                                <select
                                    <?php if($value->is_multi_nc_user_selection == 1) { ?> 
                                        name="task_responsibility_multi_user[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>][]"    
                                    <?php } else { ?>
                                        name="task_responsibility_id[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"    
                                    <?php } ?>
                                    class="required_input form-control ncusers_cls DynamicSelect DynamicSelect_<?= $uniqueSectionCount ?>"
                                    question_id="<?= $value->fvf_main_field_id; ?>"
                                    id="select_task_responsibility_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    style="width: 100%;" <?= $value->is_multi_nc_user_selection == 1 ? 'multiple' : ''; ?>
                                    required>
                                    <?php if($value->is_multi_nc_user_selection == 1) { ?>
                                        <option value="0">All</option> <?php 
                                    } else { ?>
                                        <option value="" selected disabled>Select Task Responsibility</option> <?php 
                                    } 

                                    if($value->is_department_wise_nc == 0) {
                                        $selected_workflow_userids_check = $taskResponsibleId ? [$taskResponsibleId] : explode(',', $selected_workflow_userids);
                                        foreach ($responsibility_list as $keyRes => $value_res) {
                                        ?>
                                            <option
                                                value="<?= $value_res->user_id; ?>"
                                                <?= in_array($value_res->user_id, $selected_workflow_userids_check) ? 'selected' : '' ?>>
                                                <?= $value_res->name; ?>
                                            </option>
                                        <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3" id="target_date_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                                <label class="form-label">Task Target Date</label>
                                <input type="text" class="required_input form-control m_datepicker_date_targetdate" name="task_target_date[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" value="<?= $taskTargetDate; ?>">
                            </div>
                        </div>
                        <!-- Normal Div (Without Action Node) -->

                        <!-- Countermeasure Show Flag -->
                        <div class="action-div-forall">
                            <div class="nc-remark-div" style="display: <?= $value->is_countermeasure_required ? 'block' : 'none'; ?>">
                                <label class="form-label">Suggested Counter Measure</label>
                                <textarea name="nc_remark[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" class="form-control"><?= $ncRemark ?></textarea>
                            </div>
                            <div class="mt-2" style="display: <?= $value->is_nc_hold ? 'block' : 'none'; ?>">
                                <span class="icon-flag NCHoldMarked<?= $value->fvf_main_field_id; ?>" onclick="return markedASNcHold(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')">NC HOLD</span>
                            </div>
                        </div>
                        <!--/. Countermeasure Show Flag -->

                    </div>
                    <!-- /.NC marked Div #NCMarked-->

                </div>
                <!-- /.Answer Extra Option Div -->

                <?php
                #@mitesh@02072024-Hide Question Functionlity
                if ($value->fvf_main_field_type == "Dropdown") { #HiddenQuestion is only available in case of Dropdown
                ?>
                    <div class="hidden-question-list hidden-question-list-<?= $value->fvf_main_field_id ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                    </div>
                <?php
                } #HiddenQuestion - End
                ?>

                <?php if ($value->image_attachment) { #Image Attachment
                ?>
                    <!-- Image Attachment -->
                    <?php if ($value->is_local_directory && $value->local_directory_path) {
                        $fvf_main_field_id_is_dir = $value->fvf_main_field_id;
                    ?>
                        <input type="hidden" id="local_directory_path_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" value="<?= $value->local_directory_path; ?>">
                        <div class="directoryImagesDiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            <input type="hidden" name="is_local_directory[<?= $fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $fvf_main_field_id; ?>][<?= $uniqueQuestionCount ?>]" value="<?= $value->is_local_directory; ?>">
                            <div class="load_directory_images_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> row col-md-12">
                                <!-- Ajax content -->
                            </div>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="row col-md-12 mt-4">
                            <?php
                            if ($answerImage) {
                                foreach ($answerImageUrl as $ansImg) {
                                    if ($ansImg) {
                                        $imgClass = $value->fvf_main_field_id . '_' . $uniqueSectionCount .'_' . $uniqueQuestionCount . '_' . random_int(1, 1000) . '_' . strtotime("now");
                            ?>
                                        <div class="image-container answer_attachment_preview_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> <?= $imgClass ?>_div">
                                            <img title="Click here to preview" src="<?= $ansImg ?>" onclick="showDetails('<?= $ansImg ?>')" alt="Image" class="img_preview mr-2">
                                            <span
                                                class="delete-icon"
                                                title="Delete"
                                                data-class="<?= $imgClass ?>"
                                                data-img-url="<?= $ansImg ?>"
                                                data-img-name=<?= basename($ansImg) ?>
                                                onclick="deleteMedia(this,'#audit_temp_image_id_','<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>','#answer_file_','saved','<?= $queAnswerId ?>','3')">&#10006;</span>
                                        </div>
                            <?php
                                    }
                                }
                            }
                            ?>
                        </div>
                        <div class="">
                            <label class="form-label">Image Attachment <span class="req-star cursor-pointer label_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" title="Image attachment mandatory"><?= ($value->image_attachment_mandatory && !$answerImage) ? "*" : ""; ?></span></label>
                            <div class="AnswerImageDiv<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?> mb-4">
                                <input type="hidden" name="audit_temp_image[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?= $uniqueQuestionCount ?>][]" value="<?= $answerImage; ?>" class="question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> audit_temp_image_cls" id="audit_temp_image_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                                <input type="hidden" value="" class="question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> audit_temp_image_file_cls" id="audit_temp_image_file_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                                <input type="file" accept="image/*"
                                    multiple
                                    name="answer_image[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]"
                                    id="answer_file_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    class="required_input form-control answser_image_input question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    data-type="image_attachment"
                                    data-is-attachment-required="<?= $value->image_attachment_mandatory ?>"
                                    onchange="readImageUploadQues(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>','image_attachment');"
                                    <?= ($value->image_attachment_mandatory && !$answerImage) ? "required" : ""; ?>>
                                <i title="Open Camera" class="fa fa-camera ml-3 mt-2 cursor-pointer fs-30"
                                    onclick="fnStartCamera('<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>','image_attachment')">
                                </i>
                                <div class="imagepreviewdiv imagepreviewdiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> image_attachment_preview_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"></div>
                            </div>

                            <div class="cameraDiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> col-md-12 p-0" style="display:none;">
                                <div class="cameraView_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>_<?= $uniqueQuestionCount?> col-md-4 pl-0">
                                    <video class="video-div" id="video_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" width="320" height="240" autoplay></video>
                                    <button type="button" class="btn btn-primary" onclick="fnCapureImage(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>','image_attachment')" accesskey="a"><i class="fa fa-camera" title="Capture"></i></button>
                                    <button type="button" class="btn btn-danger" onclick="closeCamera('<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>','image_attachment')"><i class="fa fa-times" title="Cancel"></i></button>
                                </div>
                                <div class="canvasView_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> col-md-8">
                                    <canvas id="capture_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" width="500" height="300" style="display: none;"></canvas>
                                    <div class="cameraImagePreview_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> camera-img-preview">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                    <!-- /.Image Attachment -->
                <?php
                } #Image Attachment - End
                ?>

                <!-- AnswerAttachmentDiv -->
                <?php
                //@mitesh@11082026#AttachmentAtOptionLevel - Also render attachment when any Dropdown/Radio/Checkbox option has is_option_attachment_required, so JS can show it on option select without changing enable_attachment question-level behavior
                $hasOptionAttachmentRequired = false;
                if (in_array($value->fvf_main_field_type, ['Dropdown', 'Radio', 'Checkbox']) && !empty($value->field_options)) {
                    foreach ($value->field_options as $opCheck) {
                        if (!empty($opCheck->is_option_attachment_required) && (int)$opCheck->is_option_attachment_required === 1) {
                            $hasOptionAttachmentRequired = true;
                            break;
                        }
                    }
                }
                $showAttachmentByOption = $hasOptionAttachmentRequired && !$value->enable_attachment;
                if ($value->enable_attachment || $hasOptionAttachmentRequired) {
                    //@Nilesh@31072026#DynamicRenamingAttachmentLabel - use custom label if given
                    $attachmentLabel = !empty($value->attachment_label) ? $value->attachment_label : 'Attachment';
                    //@mitesh@11082026#AttachmentAtOptionLevel - Hide by default when only option-level flag exists; question-level enable_attachment stays always visible
                    $attachmentDivDisplay = $value->enable_attachment ? 'block' : 'none';
                ?>
                    <div id="AnswerAttachmentDiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="mt-3 option-level-attachment-div" data-attachment-label="<?= htmlspecialchars($attachmentLabel, ENT_QUOTES, 'UTF-8'); ?>" data-enable-attachment="<?= (int)$value->enable_attachment; ?>" data-option-attachment="<?= $hasOptionAttachmentRequired ? 1 : 0; ?>" style="display: <?= $attachmentDivDisplay ?>;">
                        <label class="form-label"><?= $attachmentLabel ?>
                            <?php
                            $helpText = "";
                            if(isset($value->is_attachment_mandatory_required) && $value->is_attachment_mandatory_required==1)
                            {
                                $helpText = "{$value->attachment_upload_limit} Attachment required";
                            }
                            else
                            {
                                $helpText = "Maximum {$value->attachment_upload_limit} image";
                            }
                            ?>
                            <!-- <span class="sub-label">(<?=$helpText ?>)</span> -->

                            <span class="req-star cursor-pointer label_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" title="<?= $attachmentLabel ?> mandatory"><?= ($value->enable_attachment == 1 && !$answerAttachmentFile) ? "*" : ""; ?></span>
                            <?php
                            if ($answerAttachmentFileUrl) {
                            ?>
                                <a class="mb-10 ml-2 view_attachment_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" href="<?= $answerAttachmentFileUrl ?>" target="_blank" rel="noopener noreferrer" title="click here to view in full screen">View Attachment</a>
                                <button
                                    type="button"
                                    class="btn btn-sm delete-saved-attachment-icon delete_saved_attachment_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    data-img-url="<?= $answerAttachmentFileUrl ?>"
                                    data-img-name=<?= basename($answerAttachmentFileUrl) ?>
                                    title="Delete"
                                    onclick="deleteMedia(this,'#ans_attachment_temp_file_id_','<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>','#answer_image_','saved_ans_attachment','<?= $queAnswerId ?>','1')">&times;</button>
                            <?php
                            }
                            ?>

                        </label>

                        <div id="AnswerAttachmentFieldDiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            <input class="question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" type="hidden" value="<?= $answerAttachmentFile ?>" name="answer_attachment[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" id="ans_attachment_temp_file_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            <?php //@Nilesh@07102026#EnableAttachmentImageForNoAnswerType - data-field-type added so Enable Attachment can allow image files only for no_answer_type; needed because that question has no answer field and users upload images on this same control. Other types and submit workflow stay same. ?>
                            <input type="file" id="answer_image_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="answer_enable_attachment[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" onchange="readEnableAttachmentFileUploadQues(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')" class="required_input form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" <?= ($value->enable_attachment == 1 && !$answerAttachmentFile) ? 'required' : '' ?> data-is-attachment-required="<?= $value->enable_attachment ?>" data-option-attachment-control="<?= $showAttachmentByOption ? 1 : 0; ?>" data-field-type="<?= htmlspecialchars((string) $value->fvf_main_field_type, ENT_QUOTES, 'UTF-8'); ?>" />
                            <?php //end@Nilesh@07102026#EnableAttachmentImageForNoAnswerType ?>
                            <div class="col-md-12 attachment-container p-0 attachment_container_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" style="display: none;">
                                <a class="mb-10" id="preview_ans_attachment_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" href="" target="_blank" rel="noopener noreferrer" title="Click here to preview attachment">Preview Attachment</a>
                                <span
                                    class="delete-attachment-icon delete_attachment_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    title="Delete"
                                    onclick="deleteMedia(this,'#ans_attachment_temp_file_id_','<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>','#answer_image_','realtime_ans_attachment')">&times;</span>
                            </div>
                        </div>
                    </div>
                    <!-- /.AnswerAttachmentDiv -->
                <?php
                }
                ?>

                <!-- @Nilesh@30062026#show Voice Recording File Option -->
                <?php
                if ($isVoiceRecord == 1) {
                ?>
                    <div id="VoiceRecordingDiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" class="mt-3">
                        <label class="form-label font-weight-bold">Voice Recording File
                            <span class="req-star cursor-pointer label_voice_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" title="Voice Recording mandatory"></span>
                        </label>
                        <div id="VoiceRecordingFieldDiv_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            <input class="question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" type="hidden" value="<?= $voiceRecordingFile ?>" name="voice_recording_file[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" id="voice_recording_temp_file_id_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                            <input type="file" id="voice_recording_file_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" name="voice_recording_file_input[<?= $value_sec->fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $value->fvf_main_field_id; ?>][<?=$uniqueQuestionCount?>]" onchange="uploadVoiceRecordingFileQues(this,'<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')" class="form-control question_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" accept="audio/*, .mp3, .wav, .m4a, .caf, .amr, .aac, .3gp, .ogg, .webm, .acc" />
                            
                            <div class="col-md-12 voice-preview-container mt-2 p-0 voice_preview_container_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" id="voice_recording_preview_container_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" style="<?= !$voiceRecordingFileUrl ? 'display: none;' : '' ?>">
                                <audio src="<?= $voiceRecordingFileUrl ?>" controls style="vertical-align: middle;"></audio>
                                <span
                                    class="delete-attachment-icon delete_voice_recording_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                    title="Delete"
                                    data-img-url="<?= $voiceRecordingFileUrl ?>"
                                    data-img-name="<?= basename($voiceRecordingFileUrl) ?>"
                                    style="cursor: pointer; margin-left: 10px;"
                                    onclick="deleteVoiceRecording(this, '<?= $value->fvf_main_field_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>', '<?= $queAnswerId ?>')">&times;</span>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
                <!-- @Nilesh@30062026#End - show Voice Recording File Option -->
            </div>
            <!-- /.Question Ans Option Div -->

            <?php //@mitesh@15062026#MultiUserSecondaryForm - Show who saved draft when current user cannot edit another user's draft answer ?>
            <?php if (!empty($draftSavedBy)) { ?>
            <div class="draft-saved-by-note">
                <span class="draft-saved-by-note__label">Draft Saved By:</span>
                <span class="draft-saved-by-note__name"><?= htmlspecialchars($draftSavedBy, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <?php } ?>

            <?php
            if ($value->fvf_main_field_image) { //Image Reference 
            ?>
                <div class="ques-img mt-3 ml-3">
                    <img title="Click here to preview Question Image" onclick="showDetails('<?= $value->fvf_main_field_image; ?>')" src="<?= $value->fvf_main_field_image; ?>" style="max-width: 90%;" class="mb-3 cursor-pointer">
                </div>
            <?php } ?>

            <?php
            if ($value->fvf_main_field_video) { //Video Reference 
            ?>
                <div class="ques-img mt-3 ml-3">
                    <video title="Question Video" src="<?= $value->fvf_main_field_video; ?>" controls style="width: 80%;"></video>
                </div>
            <?php } ?>

            <?php
            if ($value->fvf_main_field_pdf) { //PDF Reference 
            ?>
                <div class="ques-img mt-3 ml-3">
                    <embed title="Question PDF" src="<?= $value->fvf_main_field_pdf; ?>" type="application/pdf" style="width: 80%;height:700px;">
                </div>
            <?php } ?>
            
            <?php
            //@mitesh@28012026#question_excel
            if ($value->fvf_main_field_excel) { 
            ?>
                <div class="ques-img mt-3 ml-3">
                    <a href="<?= $value->fvf_main_field_excel ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer"> 
                        Download Excel
                    </a>
                </iframe>
                </div>
            <?php } ?>
        </div>
        <!-- /.Question Div -->
    </div>
</div>
</div>
<!-- /.Audit Question Div -->

<!-- @kiran@03062025 - Remove required attribute from all answer fields for this question on page load (edit mode) -->
<?php if(isset($isNa) && ($isNa == 1 || $isNa === '1')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            var questionDiv = document.querySelector('.question_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
            if (questionDiv) {
                // Remove required from all input, select, textarea fields with .required_input class
                var fields = questionDiv.querySelectorAll('input.required_input, select.required_input, textarea.required_input');
                fields.forEach(function(el) {
                    el.removeAttribute('required');
                    el.setAttribute('data-custom-validation', 'true');
                });
            }
        }, 200); // Delay to ensure DOM is ready (increase if needed)
    });
</script>
<?php endif; ?>

<!-- @mitesh@24022026#NotAuditedButton -->
<?php if(isset($isNotAudited) && ($isNotAudited == 1 || $isNotAudited === '1')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            var questionDiv = document.querySelector('.question_div_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>');
            if (questionDiv) {
                // Remove required from all input, select, textarea fields with .required_input class
                var fields = questionDiv.querySelectorAll('input.required_input, select.required_input, textarea.required_input');
                fields.forEach(function(el) {
                    el.removeAttribute('required');
                    el.setAttribute('data-custom-validation', 'true');
                });
            }
        }, 200); // Delay to ensure DOM is ready (increase if needed)
    });

</script>
<?php endif; ?>
<!-- end@mitesh@24022026#NotAuditedButton -->