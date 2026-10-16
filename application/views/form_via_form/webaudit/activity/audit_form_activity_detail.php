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
        //@mitesh@06072026#sub_section - Main section with child sub-sections: outer accordion + nested sub-section accordion
        if (!empty($audit_data->has_sub_section) && !empty($audit_data->sub_sections)) {
            $main_fvf_section_id_new = $audit_data->fvf_section_id . $keys;
            $mainSectionColorClass = $audit_data->section_nc_status == 1 ? 'ncRed' : ($audit_data->section_nc_status == 2 ? 'ncGreen' : '');
            $mainIconClass = $audit_data->section_nc_status == 0 ? 'icon-down-normal' : 'icon-down-white';
            $isFirstMainSection = ($detailSectionIndex === 0);
            $detailSectionIndex++;
            $mainHeadCollapsedClass = ($isAuditDetailUi && $isFirstMainSection) ? '' : 'collapsed';
            $mainAriaExpanded = ($isAuditDetailUi && $isFirstMainSection) ? 'true' : 'false';
            $mainBodyShowClass = ($isAuditDetailUi && $isFirstMainSection) ? ' show' : '';
            $subAccordionParentId = 'm_accordion_sub_' . $main_fvf_section_id_new . '_' . $auditId;
            ?>
        <div class="m-accordion__item activity-detail-main-section-with-sub">
            <div class="m-accordion__item-head <?= $mainHeadCollapsedClass ?> <?= $mainSectionColorClass ?>" role="tab"
                id="m_accordion_5_item_<?= $main_fvf_section_id_new; ?>_<?= $auditId ?>_main_head"
                data-toggle="collapse"
                href="#m_accordion_5_item_<?= $main_fvf_section_id_new; ?>_<?= $auditId ?>_main_body"
                aria-expanded="<?= $mainAriaExpanded ?>">
                <span class="m-accordion__item-title">
                    <?= $audit_data->fvf_section_name; ?>
                </span>
                <span class="m-accordion__item-mode">
                    <i class="la la-plus <?= $mainIconClass ?>"></i>
                </span>
            </div>
            <div class="m-accordion__item-body collapse<?= $mainBodyShowClass ?>"
                id="m_accordion_5_item_<?= $main_fvf_section_id_new; ?>_<?= $auditId ?>_main_body"
                role="tabpanel"
                aria-labelledby="m_accordion_5_item_<?= $main_fvf_section_id_new; ?>_<?= $auditId ?>_main_head"
                data-parent="#m_accordion_6">
                <div class="m-accordion m-accordion--default m-accordion--solid activity-detail-subsection-accordion" id="<?= $subAccordionParentId; ?>" role="tablist">
            <?php
            $subDetailSectionIndex = 0;
            //@mitesh@06072026#sub_sectionActivityDetail - Nested accordion parent id so sub-section collapse works inside grouped main section
            $section_accordion_parent = '#' . $subAccordionParentId;
            foreach ($audit_data->sub_sections as $sub_keys => $sub_audit_data) {
                $audit_data = $sub_audit_data;
                $keys = $keys . 's' . $sub_keys;
                $fvf_section_id_new = $audit_data->fvf_section_id . $keys;
                $sectionColorClass = $audit_data->section_nc_status == 1 ? 'ncRed' : ($audit_data->section_nc_status == 2 ? 'ncGreen' : '');
                $iconClass = $audit_data->section_nc_status == 0 ? 'icon-down-normal' : 'icon-down-white';
                $isFirstDetailSection = ($isAuditDetailUi && $isFirstMainSection && $subDetailSectionIndex === 0);
                $subDetailSectionIndex++;
                $sectionHeadCollapsedClass = ($isAuditDetailUi && $isFirstDetailSection) ? '' : 'collapsed';
                $sectionAriaExpanded = ($isAuditDetailUi && $isFirstDetailSection) ? 'true' : 'false';
                $sectionBodyShowClass = ($isAuditDetailUi && $isFirstDetailSection) ? ' show' : '';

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

                $showSectionScoreDetail = !empty($other_data->is_sectionwise_score_detail) && !empty($audit_data->section_score_display);
                include APPPATH . 'views/form_via_form/webaudit/activity/audit_form_activity_section_block.php';
            }
            unset($section_accordion_parent);
            ?>
                </div>
            </div>
        </div>
            <?php
            continue;
        }

        //@kiran@04062024#repeatsectiondetail - Bug - Repeat section showing data in single section
        $fvf_section_id_new = $audit_data->fvf_section_id . $keys;
        $sectionColorClass = $audit_data->section_nc_status == 1 ? 'ncRed' : ($audit_data->section_nc_status == 2 ? 'ncGreen' : '');
        $iconClass = $audit_data->section_nc_status == 0 ? 'icon-down-normal' : 'icon-down-white';
        $isFirstDetailSection = ($detailSectionIndex === 0);
        $detailSectionIndex++;
        $sectionHeadCollapsedClass = ($isAuditDetailUi && $isFirstDetailSection) ? '' : 'collapsed';
        $sectionAriaExpanded = ($isAuditDetailUi && $isFirstDetailSection) ? 'true' : 'false';
        $sectionBodyShowClass = ($isAuditDetailUi && $isFirstDetailSection) ? ' show' : '';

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

        $showSectionScoreDetail = !empty($other_data->is_sectionwise_score_detail) && !empty($audit_data->section_score_display);
        include APPPATH . 'views/form_via_form/webaudit/activity/audit_form_activity_section_block.php';
    }
?>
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

    function editDynamicSelectLabel(data) {
        if (!data || !data.element) {
            return data && data.text ? data.text : '';
        }
        var answerName = data.element.getAttribute('data-answer-name');
        if (answerName) {
            return answerName;
        }
        return data.text || '';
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
                }).modal('toggle').off('shown.bs.modal.auditSlider').on('shown.bs.modal.auditSlider', function () {
                    // @mitesh@11082025 - redraw a scoring slider after the modal is visible
                    var $rangeSliders = $('.ex5');
                    if (!$rangeSliders.length || typeof $.fn.slider !== 'function') {
                        return;
                    }
                    $rangeSliders.slider('relayout');
                });

                //@shraddha@23052024- search functionality
                $(".DynamicSelect").select2({
                    placeholder: "Select Here",
                    dropdownParent: $(`#auditEditModel<?= $other_data->fvf_main_audit_id; ?>`),
                    templateResult: editDynamicSelectLabel,
                    templateSelection: editDynamicSelectLabel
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
