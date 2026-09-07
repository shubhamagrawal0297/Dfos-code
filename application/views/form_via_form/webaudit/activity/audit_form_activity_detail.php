<?php //$this->load->view("layout/header"); 
?>
<?php $this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles'); ?>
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
        gap: 10px;
        margin: 0;
        padding: 0;
    }
    .section-count-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        border: 1px solid transparent;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 14px;
        font-weight: 600;
        line-height: 1;
        text-align: center;
        cursor: default;
    }
    .section-count-rnc {
        background: #eaf3ff;
        border-color: #cfe2ff;
        color: #006bff;
    }
    .section-count-na {
        background: #fff0e3;
        border-color: #ffd9bd;
        color: #ff6b1a;
    }
    .section-count-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        margin-left: 2px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        color: #ffffff;
    }
    .section-count-rnc .section-count-number {
        background: #006bff;
    }
    .section-count-na .section-count-number {
        background: #ff6b1a;
    }
    .section-count-score {
        background: #f4f5f8;
        border-color: #e2e5ec;
        color: #45464e;
    }
    .section-count-score-label {
        color: #059669;
        font-weight: 600;
    }
</style>

<?php
$isAuditEmbedUi = (isset($call_from) && $call_from === 'audit_screen');
$isAuditDetailUi = (
    (isset($page_screen) && ($page_screen === 'audit_detail' || $page_screen === 'task_to_me_secondary' || $page_screen === 'ncclosure_secondary'))
    || $isAuditEmbedUi
    || !empty($activity_detail_ui)
);
$skipDuplicateInfraMeta = (
    (isset($page_screen) && ($page_screen === 'audit_detail' || $page_screen === 'task_to_me_secondary' || $page_screen === 'ncclosure_secondary'))
    || $isAuditEmbedUi
    || !empty($activity_detail_ui)
);
if (!function_exists('activity_detail_is_skipped_duplicate_infra_meta')) {
    /** Display-only: Submitted By / Date already shown on the accordion header */
    function activity_detail_is_skipped_duplicate_infra_meta($infra_key, $labelData, $skipDuplicateInfraMeta)
    {
        return $skipDuplicateInfraMeta
            && (
                (!empty($labelData->submitted_by_details) && $infra_key === $labelData->submitted_by_details)
                || (!empty($labelData->audit_date_details) && $infra_key === $labelData->audit_date_details)
            );
    }
}
if (!function_exists('activity_detail_question_label')) {
    function activity_detail_question_label($labelData)
    {
        return (isset($labelData->app_question) && trim((string) $labelData->app_question) !== '')
            ? trim((string) $labelData->app_question)
            : '';
    }
}
if (!function_exists('activity_detail_answer_label')) {
    function activity_detail_answer_label($labelData)
    {
        return (isset($labelData->app_answer) && trim((string) $labelData->app_answer) !== '')
            ? trim((string) $labelData->app_answer)
            : '';
    }
}
if (!function_exists('activity_detail_display_label')) {
    /** Display-only: normalize prefix labels for activity detail UI */
    function activity_detail_display_label($label, $fallback = '')
    {
        $label = trim((string) ($label !== '' && $label !== null ? $label : $fallback));
        return trim($label, " \t\n\r\0\x0B:-");
    }
}
if (!function_exists('activity_detail_render_prefix_value_row')) {
    function activity_detail_render_prefix_value_row($label, $value, $rowClass = '')
    {
        $label = activity_detail_display_label($label);
        if ($label === '' && trim((string) $value) === '') {
            return;
        }
        $rowClass = trim('activity-detail-qna-row ' . $rowClass);
        ?>
        <div class="<?= $rowClass ?>">
            <span class="activity-detail-qna-question-copy">
                <?php if ($label !== '') { ?>
                <span class="activity-detail-qna-prefix"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php } ?>
                <span class="activity-detail-qna-title"><?= $value; ?></span>
            </span>
        </div>
        <?php
    }
}
if (!function_exists('activity_detail_render_media_row_start')) {
    function activity_detail_render_media_row_start()
    {
        ?>
        <div class="activity-detail-qna-row activity-detail-qna-row--answer-media">
            <div class="activity-detail-qna-media-row">
        <?php
    }
}
if (!function_exists('activity_detail_render_media_row_end')) {
    function activity_detail_render_media_row_end()
    {
        ?>
            </div>
        </div>
        <?php
    }
}
if (!function_exists('activity_detail_render_image_links')) {
    function activity_detail_render_image_links($imageUrls, $isAuditDetailUi)
    {
        foreach ($imageUrls as $img_url) {
            $img_url = trim((string) $img_url);
            if ($img_url === '') {
                continue;
            }
            if ($isAuditDetailUi) { ?>
            <a class="activity-detail-qna-image-link" title="Click here to preview" href="javascript:void(0)" onclick="showDetails('<?= $img_url; ?>')">
                <img class="activity-detail-qna-image" src="<?= $img_url; ?>" alt="">
            </a>
            <?php } else { ?>
            <a class="ml-2" title="Click here to preview" href="javascript:void(0)" onclick="showDetails('<?= $img_url; ?>')"><img src="<?= $img_url; ?>" width="100"></a>
            <?php }
        }
    }
}
if (!function_exists('activity_detail_render_aligned_media_row')) {
    function activity_detail_render_aligned_media_row($imageUrls, $isAuditDetailUi)
    {
        if (empty($imageUrls)) {
            return;
        }
        if ($isAuditDetailUi) {
            activity_detail_render_media_row_start();
            activity_detail_render_image_links($imageUrls, $isAuditDetailUi);
            activity_detail_render_media_row_end();
            return;
        }
        activity_detail_render_image_links($imageUrls, $isAuditDetailUi);
    }
}
if (!function_exists('activity_detail_nc_display_date')) {
    /** Display-only: hide invalid zero dates in NC table cells */
    function activity_detail_nc_display_date($date)
    {
        $date = trim((string) $date);
        if ($date === '' || strpos($date, '0000-00-00') === 0) {
            return '—';
        }
        return $date;
    }
}
if (!function_exists('activity_detail_infra_icon_type')) {
    function activity_detail_infra_icon_type($infra_key)
    {
        $keyLower = strtolower($infra_key);
        if (strpos($keyLower, 'duration') !== false) {
            return 'duration';
        }
        if (strpos($keyLower, 'ticket') !== false) {
            return 'ticket';
        }
        if (strpos($keyLower, 'submitted') !== false || strpos($keyLower, 'audited') !== false || strpos($keyLower, 'approved by') !== false || strpos($keyLower, 'approver') !== false) {
            return 'user';
        }
        if (strpos($keyLower, 'status') !== false) {
            return 'status';
        }
        if (strpos($keyLower, 'date') !== false || strpos($keyLower, 'remark') !== false) {
            return 'calendar';
        }
        return 'default';
    }
    function activity_detail_infra_item_class($infra_key, $labelData)
    {
        if (!empty($labelData->submission_duration_list) && stripos($infra_key, $labelData->submission_duration_list) !== false) {
            return ' activity-detail-infra-item--duration';
        }
        if (strpos(strtolower($infra_key), 'duration') !== false) {
            return ' activity-detail-infra-item--duration';
        }
        return '';
    }
}
if (!function_exists('activity_detail_render_hidden_question_row')) {
    function activity_detail_render_hidden_question_row($labelData, $questionName)
    {
        ?>
        <div class="activity-detail-qna-row activity-detail-qna-row--question">
            <span class="card-field-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
            </span>
            <span class="activity-detail-qna-question-copy">
                <?php $activityDetailQuestionLabel = activity_detail_question_label($labelData); ?>
                <?php if ($activityDetailQuestionLabel !== '') { ?>
                <span class="activity-detail-qna-prefix"><?= $activityDetailQuestionLabel; ?></span>
                <?php } ?>
                <span class="activity-detail-qna-title"><?= $questionName; ?></span>
            </span>
        </div>
        <?php
    }
}
if (!function_exists('activity_detail_render_hidden_answer_block')) {
    function activity_detail_render_hidden_answer_block($labelData, $answerType, $answer)
    {
        $activityDetailAnswerLabel = activity_detail_answer_label($labelData);
        $activityDetailAnswerRowClass = 'activity-detail-qna-row activity-detail-qna-row--answer' . ($activityDetailAnswerLabel === '' ? ' activity-detail-qna-row--answer-no-label' : '');
        ?>
        <div class="activity-detail-qna-answer-block">
            <div class="<?= $activityDetailAnswerRowClass ?>">
                <?php if ($activityDetailAnswerLabel !== '' && trim((string) $answer) !== '') { ?>
                <span class="activity-detail-qna-label activity-detail-qna-label--inline"><?= $activityDetailAnswerLabel; ?></span>
                <?php } ?>
                <span class="activity-detail-qna-value">
                    <?php if ($answerType === 'Image') { ?>
                    <a class="activity-detail-qna-image-link" href="javascript:void(0)" onclick="showDetails('<?= $answer; ?>')">
                        <img class="activity-detail-qna-image" src="<?= $answer; ?>" alt="">
                    </a>
                    <?php } else { ?>
                    <?= $answer; ?>
                    <?php } ?>
                </span>
            </div>
        </div>
        <?php
    }
}
if (!function_exists('activity_detail_render_hidden_qna_item')) {
    function activity_detail_render_hidden_qna_item($labelData, $questionName, $answerType, $answer, $remark = null, $remarkLabel = 'Remark :', $editIconHtml = '')
    {
        ?>
        <div class="activity-detail-hidden-qna-card">
            <div class="activity-detail-hidden-qna-card__head">
                <?php activity_detail_render_hidden_question_row($labelData, $questionName); ?>
                <?php if ($editIconHtml !== '') {
                    echo $editIconHtml;
                } ?>
            </div>
            <div class="activity-detail-hidden-qna-card__body">
                <?php activity_detail_render_hidden_answer_block($labelData, $answerType, $answer); ?>
                <?php if ($remark) {
                    activity_detail_render_prefix_value_row($remarkLabel, $remark, 'activity-detail-qna-row--remark');
                } ?>
            </div>
        </div>
        <?php
    }
}
?>
<?php
//@mitesh@26082026#HideEmptyInfraPanel - Display-only: do not render the white infra box when every field is skipped or empty
$activityDetailInfraItems = !empty($other_data->infra_object) ? (array) $other_data->infra_object : [];
$activityDetailHasVisibleInfra = false;
foreach ($activityDetailInfraItems as $infra_key => $infra_value) {
    if (activity_detail_is_skipped_duplicate_infra_meta($infra_key, $labelData, $skipDuplicateInfraMeta)) {
        continue;
    }
    if (trim((string) $infra_value) !== '') {
        $activityDetailHasVisibleInfra = true;
        break;
    }
}
$activityDetailApproval = isset($other_data->approval_data) ? $other_data->approval_data : null;
$activityDetailHasApprovalMeta = (
    !empty($activityDetailApproval->approve_status_name)
    || (
        !empty($activityDetailApproval->approve_date)
        && $activityDetailApproval->approve_date != '0000-00-00 00:00:00'
        && isset($labelData->approval_date_details)
    )
    || (!empty($activityDetailApproval->approver_name) && isset($labelData->approved_by_details))
    || (!empty($activityDetailApproval->approver_remark) && isset($labelData->approval_remark_details))
    || (!empty($activityDetailApproval->is_approval_history) && (int) $activityDetailApproval->is_approval_history === 1)
);
$activityDetailHasQr = isset($labelData->audit_qr_details) && !empty($other_data->auditQRcode);
$showActivityDetailInfraPanel = $activityDetailHasVisibleInfra || $activityDetailHasApprovalMeta || $activityDetailHasQr;
?>
<?php if ($showActivityDetailInfraPanel) : ?>
    <div class="row detailblock<?= $isAuditDetailUi ? ' activity-detail-infra-panel' : '' ?>">
        <div class="<?= $isAuditDetailUi ? 'activity-detail-infra-grid' : 'row col-md-10' ?>">
            <?php foreach ($activityDetailInfraItems as $infra_key => $infra_value) { ?>
                <?php
                if (activity_detail_is_skipped_duplicate_infra_meta($infra_key, $labelData, $skipDuplicateInfraMeta)) {
                    continue;
                }
                ?>
                <?php if ($isAuditDetailUi) {
                    $iconType = activity_detail_infra_icon_type($infra_key);
                    $itemClass = activity_detail_infra_item_class($infra_key, $labelData);
                ?>
                <div class="activity-detail-infra-item<?= $itemClass ?>">
                    <div class="card-label-row">
                        <span class="card-field-icon" aria-hidden="true">
                            <?php if ($iconType === 'duration') { ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <?php } elseif ($iconType === 'user') { ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <?php } elseif ($iconType === 'ticket') { ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9V7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4Z"/><path d="M13 5v14"/></svg>
                            <?php } elseif ($iconType === 'status') { ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <?php } else { ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <?php } ?>
                        </span>
                        <span class="meta-label"><?= $infra_key; ?></span>
                    </div>
                    <span class="meta-value"><?= $infra_value; ?></span>
                </div>
                <?php } else { ?>
                <p class="col-md-6"><strong><?= $infra_key; ?></strong> <?= $infra_value; ?></p>
                <?php } ?>
            <?php } ?>
            <?php if ($other_data->approval_data->approve_status_name) { ?>
                <?php if ($isAuditDetailUi) { ?>
                <div class="activity-detail-infra-item">
                    <div class="card-label-row">
                        <span class="card-field-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </span>
                        <span class="meta-label"><?= $labelData->approval_status_details ?></span>
                    </div>
                    <span class="meta-value"><?= $other_data->approval_data->approve_status_name; ?></span>
                </div>
                <?php } else { ?>
                <p class="col-md-6"><strong><?= $labelData->approval_status_details ?></strong> <?= $other_data->approval_data->approve_status_name; ?></p>
                <?php } ?>
            <?php } ?>
            <?php if ($other_data->approval_data->approve_date != '0000-00-00 00:00:00' && $other_data->approval_data->approve_date != '' && isset($labelData->approval_date_details)) : ?>
                <?php if ($isAuditDetailUi) { ?>
                <div class="activity-detail-infra-item">
                    <div class="card-label-row">
                        <span class="card-field-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </span>
                        <span class="meta-label"><?= $labelData->approval_date_details ?></span>
                    </div>
                    <span class="meta-value"><?= $other_data->approval_data->approve_date; ?></span>
                </div>
                <?php } else { ?>
                <p class="col-md-6"><strong><?= $labelData->approval_date_details ?></strong> <?= $other_data->approval_data->approve_date; ?></p>
                <?php } ?>
            <?php endif; ?>
            <?php if ($other_data->approval_data->approver_name && isset($labelData->approved_by_details)) : ?>
                <?php if ($isAuditDetailUi) { ?>
                <div class="activity-detail-infra-item">
                    <div class="card-label-row">
                        <span class="card-field-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <span class="meta-label"><?= $labelData->approved_by_details ?></span>
                    </div>
                    <span class="meta-value"><?= $other_data->approval_data->approved_by_name; ?></span>
                </div>
                <?php } else { ?>
                <p class="col-md-6"><strong><?= $labelData->approved_by_details ?></strong> <?= $other_data->approval_data->approved_by_name; ?></p>
                <?php } ?>
            <?php endif; ?>
            <?php if ($other_data->approval_data->approver_remark && isset($labelData->approval_remark_details)) : ?>
                <?php if ($isAuditDetailUi) { ?>
                <div class="activity-detail-infra-item">
                    <div class="card-label-row">
                        <span class="card-field-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </span>
                        <span class="meta-label"><?= $labelData->approval_remark_details; ?></span>
                    </div>
                    <span class="meta-value"><?= $other_data->approval_data->approver_remark; ?></span>
                </div>
                <?php } else { ?>
                <p class="col-md-6"><strong><?= $labelData->approval_remark_details; ?></strong> <?= $other_data->approval_data->approver_remark; ?></p>
                <?php } ?>
            <?php endif; ?>

            <?php if ($other_data->approval_data->is_approval_history == 1) : ?>
                <?php if ($isAuditDetailUi) { ?>
                <div class="activity-detail-infra-item activity-detail-infra-item--full">
                    <div class="card-label-row">
                        <span class="meta-label">Approval history</span>
                    </div>
                    <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#approvalhistorymodel">Approval history</button>
                </div>
                <?php } else { ?>
                <p class="col-md-6"><strong>Approval history : </strong><button class="btn btn-primary" data-toggle="modal"
                        data-target="#approvalhistorymodel">Approval history</button></p>
                <?php } ?>
                <div class="modal fade activity-page-modal" id="approvalhistorymodel" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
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

        <?php if ($activityDetailHasQr) : ?>
            <div class="col-md-2 activity-detail-infra-qr">
                <a href="javascript:void(0)" onclick="showAuditQRcode('<?= $other_data->fvf_main_audit_id ?>')">
                    <img src="<?= $other_data->auditQRcode ?>" alt="" width="100">
                </a>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
<div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_6" role="tablist">
    <?php
    $detailSectionIndex = 0;
    foreach ($audit_detail as $keys => $audit_data) {
        //@kiran@04062024#repeatsectiondetail - Bug - Repeat section showing data in single section
        $fvf_section_id_new = $audit_data->fvf_section_id . $keys;
        $sectionColorClass = $audit_data->section_nc_status == 1 ? 'ncRed' : ($audit_data->section_nc_status == 2 ? 'ncGreen' : '');
        $iconClass = $audit_data->section_nc_status == 0 ? 'icon-down-normal' : 'icon-down-white';
        $isFirstDetailSection = ($detailSectionIndex === 0);
        $detailSectionIndex++;
        $sectionHeadCollapsedClass = ($isAuditDetailUi && $isFirstDetailSection) ? '' : 'collapsed';
        $sectionAriaExpanded = ($isAuditDetailUi && $isFirstDetailSection) ? 'true' : 'false';
        $sectionBodyShowClass = ($isAuditDetailUi && $isFirstDetailSection) ? ' show' : '';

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

        $showSectionScoreDetail = !empty($other_data->is_sectionwise_score_detail) && !empty($audit_data->section_score_display);
    ?>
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
                aria-labelledby="m_accordion_5_item_<?= $fvf_section_id_new; ?>_<?= $auditId ?>_head" data-parent="#m_accordion_6">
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

<div class="modal fade submission-edit-modal activity-page-modal" id="auditEditModel<?= $other_data->fvf_main_audit_id; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered submission-edit-modal__dialog" role="document">
        <div class="modal-content submission-edit-modal__content">
            <div class="modal-header submission-edit-modal__header">
                <h5 class="modal-title submission-edit-modal__title">
                    Submission Edit
                </h5>
                <button type="button" class="close submission-edit-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body submission-edit-modal__body">
                <div class="audit_edit_view<?= $other_data->fvf_main_audit_id; ?> submission-edit-modal__host">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade activity-page-modal nc-detail-modal" id="ncDetailModel<?= $other_data->fvf_main_audit_id; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered nc-detail-modal__dialog" role="document">
        <div class="modal-content nc-detail-modal__content">
            <div class="modal-header nc-detail-modal__header">
                <h5 class="modal-title nc-detail-modal__title">NC Details</h5>
                <button type="button" class="close nc-detail-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body nc-detail-modal__body">
                <div class="nc_detail_view<?= $other_data->fvf_main_audit_id; ?> nc-detail-modal__host">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade submission-edit-modal activity-page-modal" id="auditHideEditModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered submission-edit-modal__dialog" role="document">
        <div class="modal-content submission-edit-modal__content">
            <div class="modal-header submission-edit-modal__header">
                <h5 class="modal-title submission-edit-modal__title">
                    Submission Edit
                </h5>
                <button type="button" class="close submission-edit-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body submission-edit-modal__body">
                <div class="audit_hide_edit_view submission-edit-modal__host">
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
        var $panel = $("#optionaudit" + id);
        var $btn = $(event.currentTarget);
        if ($panel.hasClass('activity-detail-hidden-answers-panel')) {
            $panel.toggleClass('is-open');
            var isOpen = $panel.hasClass('is-open');
            $btn.toggleClass('is-expanded', isOpen);
            $btn.find('.activity-detail-hidden-view-btn__label').text(isOpen ? 'View less' : 'View');
        } else {
            $panel.toggle();
        }
        return false;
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
                if (typeof syncEditOptionAttachmentVisibility === 'function') {
                    syncEditOptionAttachmentVisibility();
                }
                if (typeof syncEditOptionRemarkVisibility === 'function') {
                    syncEditOptionRemarkVisibility();
                }
            }
        });
    });



    function openNcDetailModal(fvf_main_ans_id) {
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
    }

    //@kiran@03052024 - NC details open from assignment table click
    $(document).on('click', '.nc<?= $other_data->fvf_main_audit_id; ?> .activity-detail-nc-table-wrap', function(e) {
        if ($(e.target).closest('a, img').length) {
            return;
        }
        e.preventDefault();
        e.stopPropagation();
        var fvf_main_ans_id = $(this).closest('.nc<?= $other_data->fvf_main_audit_id; ?>').attr('rel');
        if (fvf_main_ans_id) {
            openNcDetailModal(fvf_main_ans_id);
        }
    });

    $(document).on('keydown', '.nc<?= $other_data->fvf_main_audit_id; ?> .activity-detail-nc-table-wrap', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            var fvf_main_ans_id = $(this).closest('.nc<?= $other_data->fvf_main_audit_id; ?>').attr('rel');
            if (fvf_main_ans_id) {
                openNcDetailModal(fvf_main_ans_id);
            }
        }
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
