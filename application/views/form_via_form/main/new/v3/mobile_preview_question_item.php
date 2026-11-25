<?php
//@kiran@07072026#fvfMobilePreviewQuestionItem
$answer_type = isset($question->fvf_main_field_type) ? $question->fvf_main_field_type : 'Textbox';
$question_name = isset($question->fvf_main_field_name) ? $question->fvf_main_field_name : 'Question';
$field_options = isset($question->field_options) ? $question->field_options : [];
$is_na = !empty($question->is_na);
$na_label = !empty($question->fvf_main_field_na_name) ? $question->fvf_main_field_na_name : 'NA';
$current_date = date('Y-m-d');
$current_time = date('H:i');
$dropdown_types = ['Dropdown', 'User', 'Resource', 'Material', 'sku', 'Shift', 'Api', 'DrillDown', 'Linked'];
$radio_viewtype = isset($question->radio_viewtype) ? (int)$question->radio_viewtype : 0;

//@kiran@22072026#fvfMobilePreviewAnswerRemark - "Add Remark" flag; the web audit screen shows this as a pencil
//icon that opens a popup, but the mobile app shows it as a plain inline textbox, so render it that way here too.
$is_answer_remark = !empty($question->is_answer_remark);
$is_answer_remark_required = !empty($question->is_answer_remark_required);
$answer_remark_label = !empty($question->answer_remark_label) ? $question->answer_remark_label : 'Remark';

//@kiran@22072026#fvfMobilePreviewQuestionFlags - Status flags (NC / Improvement / RNC / NA / Not Audited),
//matches form_via_form_main_fields columns used by the real audit screen (is_nc_flag, is_improvement, is_rnc,
//is_na, is_not_audited) so nothing is missing from the mobile preview vs the Esper Android app.
$is_nc = !empty($question->is_nc_flag);
$nc_label = !empty($question->fvf_main_field_nc_name) ? $question->fvf_main_field_nc_name : 'NC';
$is_improvement = !empty($question->is_improvement);
$is_rnc = !empty($question->is_rnc);
$rnc_label = !empty($question->fvf_main_field_rnc_name) ? $question->fvf_main_field_rnc_name : 'RNC';
$is_not_audited = !empty($question->is_not_audited);
$not_audited_label = !empty($question->fvf_main_field_not_audited_name) ? $question->fvf_main_field_not_audited_name : 'Not Audited';
$has_status_flags = $is_nc || $is_improvement || $is_rnc || $is_na;

//Number Value add-on (is_number_value / number_value_label)
$is_number_value = !empty($question->is_number_value);
$number_value_label = !empty($question->number_value_label) ? $question->number_value_label : 'Number Value';

//Extra media capture add-ons - independent of the primary answer type (image_attachment / enable_attachment / is_voice_record)
$is_image_attachment = !empty($question->image_attachment);
$is_enable_attachment = !empty($question->enable_attachment);
$is_voice_record = !empty($question->is_voice_record);
$has_media_addons = $is_image_attachment || $is_enable_attachment || $is_voice_record;

//@kiran@22072026#fvfMobilePreviewRepeatQn - Repeat Question button (is_repeat_question / repeat_question_label)
$is_repeat_question = !empty($question->is_repeat_question);
$repeat_question_label = !empty($question->repeat_question_label) ? $question->repeat_question_label : 'Repeat Question';

//Info bullets (Info 1-5) - gated by is_info_display_view + per-line flag/color from is_question_json, same as the real audit screen
$info_bullets = [];
if (!empty($question->is_info_display_view)) {
    $questionJson = !empty($question->is_question_json) ? json_decode($question->is_question_json) : null;
    $infoFieldMap = [
        1 => isset($question->fvf_main_field_info) ? $question->fvf_main_field_info : '',
        2 => isset($question->fvf_main_field_info2) ? $question->fvf_main_field_info2 : '',
        3 => isset($question->fvf_main_field_info3) ? $question->fvf_main_field_info3 : '',
        4 => isset($question->fvf_main_field_info4) ? $question->fvf_main_field_info4 : '',
        5 => isset($question->fvf_main_field_info5) ? $question->fvf_main_field_info5 : '',
    ];
    foreach ($infoFieldMap as $infoIndex => $infoText) {
        $infoText = trim((string)$infoText);
        if ($infoText === '') {
            continue;
        }
        $infoKey = 'info' . $infoIndex;
        $infoFlag = isset($questionJson->$infoKey->flag) ? (int)$questionJson->$infoKey->flag : 1;
        if (!$infoFlag) {
            continue;
        }
        $infoColor = !empty($questionJson->$infoKey->color) ? $questionJson->$infoKey->color : (!empty($question->is_critical_point_mapping) ? 'red' : '#111827');
        $info_bullets[] = array('text' => $infoText, 'color' => $infoColor);
    }
}
$has_info_content = !empty($info_bullets);

//@kiran@22072026#fvfMobilePreviewQuestionImage
//@kiran@31072026#fvfMobilePreviewQuestionMedia - Show all attached question media (image / video / pdf / excel) in one row
$resolveQuestionMediaUrl = function ($value, $relativeBase) {
    $value = trim((string)$value);
    if ($value === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $value)) {
        return $value;
    }
    return site_url() . $relativeBase . ltrim($value, '/');
};

$question_image_src = $resolveQuestionMediaUrl(
    isset($question->fvf_main_field_image) ? $question->fvf_main_field_image : '',
    FVF_QUESTION_IMAGE_PATH
);
$question_video_src = $resolveQuestionMediaUrl(
    isset($question->fvf_main_field_video) ? $question->fvf_main_field_video : '',
    IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/question_video/'
);
$question_pdf_src = $resolveQuestionMediaUrl(
    isset($question->fvf_main_field_pdf) ? $question->fvf_main_field_pdf : '',
    IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/question_pdf/'
);
$question_excel_src = $resolveQuestionMediaUrl(
    isset($question->fvf_main_field_excel) ? $question->fvf_main_field_excel : '',
    IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/question_excel/'
);
$has_question_media = ($question_image_src !== '' || $question_video_src !== '' || $question_pdf_src !== '' || $question_excel_src !== '');
?>
<div class="mobile-preview-card">
    <div class="mobile-preview-card-header">
        <span class="mobile-preview-question-title"><?= htmlspecialchars($question_name); ?></span>
        <?php if ($has_info_content) : ?>
            <i class="fa fa-info-circle mobile-preview-info-icon"></i>
        <?php else : ?>
            <i class="fa fa-info-circle mobile-preview-info-icon mobile-preview-info-icon-muted"></i>
        <?php endif; ?>
    </div>

    <?php if ($has_info_content) : ?>
        <ul class="mobile-preview-info-list">
            <?php foreach ($info_bullets as $info_bullet) : ?>
                <li style="color: <?= htmlspecialchars($info_bullet['color']); ?>;"><?= htmlspecialchars($info_bullet['text']); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($has_question_media) : ?>
        <div class="mobile-preview-question-media-row">
            <?php if ($question_image_src !== '') : ?>
                <a class="mobile-preview-question-media-item" href="<?= htmlspecialchars($question_image_src); ?>" target="_blank" rel="noopener noreferrer" title="Question Image">
                    <img class="mobile-preview-question-media-thumb" src="<?= htmlspecialchars($question_image_src); ?>" alt="Question Image">
                </a>
            <?php endif; ?>
            <?php if ($question_video_src !== '') : ?>
                <a class="mobile-preview-question-media-item mobile-preview-question-media-video" href="<?= htmlspecialchars($question_video_src); ?>" target="_blank" rel="noopener noreferrer" title="Question Video">
                    <video class="mobile-preview-question-media-thumb" src="<?= htmlspecialchars($question_video_src); ?>" muted preload="metadata"></video>
                    <span class="mobile-preview-question-media-play"><i class="fa fa-play"></i></span>
                </a>
            <?php endif; ?>
            <?php if ($question_pdf_src !== '') : ?>
                <a class="mobile-preview-question-media-item mobile-preview-question-media-file" href="<?= htmlspecialchars($question_pdf_src); ?>" target="_blank" rel="noopener noreferrer" title="Question PDF">
                    <span class="mobile-preview-question-media-file-icon is-pdf">
                        <i class="fa fa-file-text"></i>
                        <span>PDF</span>
                    </span>
                </a>
            <?php endif; ?>
            <?php if ($question_excel_src !== '') : ?>
                <a class="mobile-preview-question-media-item mobile-preview-question-media-file" href="<?= htmlspecialchars($question_excel_src); ?>" target="_blank" rel="noopener noreferrer" title="Question Excel">
                    <span class="mobile-preview-question-media-file-icon is-excel">
                        <i class="fa fa-file"></i>
                    </span>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="mobile-preview-card-body">
        <?php if ($answer_type === 'DateTime') : ?>
            <div class="mobile-preview-datetime-row">
                <div class="mobile-preview-plain-input"><?= htmlspecialchars($current_date); ?></div>
                <div class="mobile-preview-datetime-time-group">
                    <div class="mobile-preview-plain-input"><?= htmlspecialchars($current_time); ?></div>
                    <span class="mobile-preview-clock-btn" title="Time"><i class="fa fa-clock-o"></i></span>
                </div>
            </div>
        <?php elseif ($answer_type === 'Date') : ?>
            <?php //@kiran@22072026#fvfMobilePreviewDateTextbox - Date answer type shows plain textbox in mobile app (no date picker) ?>
            <div class="mobile-preview-text-input"><?= htmlspecialchars($current_date); ?></div>
        <?php elseif ($answer_type === 'Time') : ?>
            <div class="mobile-preview-time-row">
                <div class="mobile-preview-plain-input mobile-preview-plain-input-flex"><?= htmlspecialchars($current_time); ?></div>
                <span class="mobile-preview-clock-btn" title="Time"><i class="fa fa-clock-o"></i></span>
            </div>
        <?php elseif ($answer_type === 'no_answer_type') : ?>
            <div class="mobile-preview-no-answer">
                <span class="mobile-preview-flag-btn"><i class="fa fa-pencil"></i></span>
                <?php if ($is_na) : ?>
                    <span class="mobile-preview-flag-btn mobile-preview-na-btn"><?= htmlspecialchars($na_label); ?></span>
                <?php endif; ?>
            </div>
        <?php elseif (in_array($answer_type, $dropdown_types, true)) : ?>
            <?php
            $selected_option = '';
            if (!empty($field_options)) {
                $selected_option = $field_options[0]->ans_option_name ?? $field_options[0]->fvf_main_field_option_name ?? '';
            }
            $placeholder_map = [
                'User' => 'Select User',
                'Resource' => 'Select Resource',
                'Material' => 'Select Material',
                'sku' => 'Select SKU',
                'Shift' => 'Select Shift',
            ];
            $placeholder = $placeholder_map[$answer_type] ?? 'Select Answer';
            ?>
            <div class="mobile-preview-dropdown">
                <span><?= $selected_option ? htmlspecialchars($selected_option) : $placeholder; ?></span>
                <i class="fa fa-chevron-down"></i>
            </div>
        <?php elseif ($answer_type === 'ExternalApi') : ?>
            <?php //@kiran@22072026#fvfMobilePreviewExternalApi - Text input + Fetch Data button (matches mobile app) ?>
            <div class="mobile-preview-external-api-row">
                <div class="mobile-preview-text-input mobile-preview-external-api-input"></div>
                <span class="mobile-preview-external-api-btn">Fetch Data</span>
            </div>
        <?php elseif ($answer_type === 'scan_to_api') : ?>
            <?php //@kiran@23072026#fvfMobilePreviewScanToApi - Enter Answer (+ mic) + Fetch Data, then Scanned Answer box ?>
            <div class="mobile-preview-scan-to-api">
                <div class="mobile-preview-external-api-row">
                    <div class="mobile-preview-text-input mobile-preview-external-api-input mobile-preview-scan-to-api-input">
                        <span>Enter Answer</span>
                        <i class="fa fa-microphone"></i>
                    </div>
                    <span class="mobile-preview-external-api-btn">Fetch Data</span>
                </div>
                <div class="mobile-preview-text-input mobile-preview-scanned-answer">Scanned Answer</div>
            </div>
        <?php elseif ($answer_type === 'Bluetooth') : ?>
            <?php //@kiran@23072026#fvfMobilePreviewBluetooth - Weighing Data textbox + Start Reading button ?>
            <div class="mobile-preview-bluetooth">
                <div class="mobile-preview-text-input">Weighing Data</div>
                <span class="mobile-preview-bluetooth-btn">Start Reading</span>
            </div>
        <?php elseif ($answer_type === 'QrCode' || $answer_type === 'QrBarCode') : ?>
            <?php //@kiran@23072026#fvfMobilePreviewQrCode - Square scan button (matches mobile app) ?>
            <div class="mobile-preview-action-box">
                <i class="fa fa-qrcode"></i>
            </div>
        <?php elseif ($answer_type === 'MultipleImage') : ?>
            <?php
            //@kiran@23072026#fvfMobilePreviewMultipleImage - Required note + camera button
            $multi_image_limit = (isset($question->multi_imageupload_limit) && $question->multi_imageupload_limit > 0) ? (int)$question->multi_imageupload_limit : 1;
            $multi_image_mandatory = !isset($question->is_multiimage_mandatory_required) || (int)$question->is_multiimage_mandatory_required === 1;
            ?>
            <?php if ($multi_image_mandatory) : ?>
                <div class="mobile-preview-attachment-note">Note : <?= $multi_image_limit; ?> image<?= $multi_image_limit > 1 ? 's' : ''; ?> <?= $multi_image_limit > 1 ? 'are' : 'is'; ?> required to be upload.</div>
            <?php endif; ?>
            <div class="mobile-preview-action-box">
                <i class="fa fa-camera"></i>
            </div>
        <?php elseif ($answer_type === 'Radio') : ?>
            <?php if ($radio_viewtype === 1) : ?>
                <div class="mobile-preview-radio-button-group">
                    <?php if (!empty($field_options)) : ?>
                        <?php foreach ($field_options as $opt_index => $option) :
                            $option_name = $option->ans_option_name ?? $option->fvf_main_field_option_name ?? '';
                        ?>
                            <div class="mobile-preview-radio-btn<?= $opt_index === 0 ? ' is-selected' : ''; ?>">
                                <?= htmlspecialchars($option_name); ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="mobile-preview-radio-btn is-selected">Option 1</div>
                        <div class="mobile-preview-radio-btn">Option 2</div>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <div class="mobile-preview-radio-group">
                    <?php if (!empty($field_options)) : ?>
                        <?php foreach ($field_options as $opt_index => $option) :
                            $option_name = $option->ans_option_name ?? $option->fvf_main_field_option_name ?? '';
                        ?>
                            <label class="mobile-preview-radio-item">
                                <input type="radio" disabled <?= $opt_index === 0 ? 'checked' : ''; ?>>
                                <span><?= htmlspecialchars($option_name); ?></span>
                            </label>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <label class="mobile-preview-radio-item"><input type="radio" disabled checked><span>Option 1</span></label>
                        <label class="mobile-preview-radio-item"><input type="radio" disabled><span>Option 2</span></label>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php elseif ($answer_type === 'Checkbox') : ?>
            <div class="mobile-preview-checkbox-group">
                <?php if (!empty($field_options)) : ?>
                    <?php foreach ($field_options as $option) :
                        $option_name = $option->ans_option_name ?? $option->fvf_main_field_option_name ?? '';
                    ?>
                        <label class="mobile-preview-checkbox-item">
                            <input type="checkbox" disabled>
                            <span><?= htmlspecialchars($option_name); ?></span>
                        </label>
                    <?php endforeach; ?>
                <?php else : ?>
                    <label class="mobile-preview-checkbox-item"><input type="checkbox" disabled><span>Option 1</span></label>
                <?php endif; ?>
            </div>
        <?php elseif ($answer_type === 'Scoring') : ?>
            <?php
            //@kiran@21072026#fvfMobilePreviewScoring - show Min/Max range + slider with current value bubble
            $fmt_score_num = function ($n) {
                $n = (float)$n;
                return (fmod($n, 1) == 0.0) ? (string)(int)$n : rtrim(rtrim(sprintf('%.2f', $n), '0'), '.');
            };
            $scoring_min = (isset($question->scoring_min_range) && $question->scoring_min_range !== '') ? (float)$question->scoring_min_range : 0;
            $scoring_max = (isset($question->scoring_max_range) && $question->scoring_max_range !== '') ? (float)$question->scoring_max_range : 100;
            if ($scoring_max <= $scoring_min) {
                $scoring_max = $scoring_min + 100;
            }
            $scoring_current = $scoring_min;
            $scoring_percent = ($scoring_max > $scoring_min) ? (($scoring_current - $scoring_min) / ($scoring_max - $scoring_min)) * 100 : 0;
            ?>
            <div class="mobile-preview-scoring">
                <div class="mobile-preview-scoring-row">
                    <div class="mobile-preview-scoring-minmax">
                        <span class="mobile-preview-scoring-label">Min</span>
                        <span class="mobile-preview-scoring-value"><?= htmlspecialchars($fmt_score_num($scoring_min)); ?></span>
                    </div>
                    <div class="mobile-preview-scoring-slider">
                        <div class="mobile-preview-scoring-bubble" style="left: <?= $scoring_percent; ?>%;"><?= htmlspecialchars($fmt_score_num($scoring_current)); ?></div>
                        <div class="mobile-preview-scoring-track"></div>
                        <div class="mobile-preview-scoring-fill" style="width: <?= $scoring_percent; ?>%;"></div>
                        <div class="mobile-preview-scoring-thumb" style="left: <?= $scoring_percent; ?>%;"></div>
                    </div>
                    <div class="mobile-preview-scoring-minmax">
                        <span class="mobile-preview-scoring-label">Max</span>
                        <span class="mobile-preview-scoring-value"><?= htmlspecialchars($fmt_score_num($scoring_max)); ?></span>
                    </div>
                </div>
            </div>
        <?php elseif ($answer_type === 'Attachment') : ?>
            <?php
            //@kiran@21072026#fvfMobilePreviewAttachmentLocation - Attachment: required-count note + upload box
            $attachment_limit = (isset($question->attachment_upload_limit) && $question->attachment_upload_limit > 0) ? (int)$question->attachment_upload_limit : 1;
            $attachment_mandatory = !empty($question->is_attachment_mandatory_required);
            ?>
            <?php if ($attachment_mandatory) : ?>
                <div class="mobile-preview-attachment-note">Note : <?= $attachment_limit; ?> file<?= $attachment_limit > 1 ? 's' : ''; ?> <?= $attachment_limit > 1 ? 'are' : 'is'; ?> required to be upload.</div>
            <?php endif; ?>
            <div class="mobile-preview-attachment-box">
                <i class="fa fa-paperclip"></i>
            </div>
        <?php elseif ($answer_type === 'Location') : ?>
            <div class="mobile-preview-location-row">
                <div class="mobile-preview-location-icon"><i class="fa fa-crosshairs"></i></div>
                <div class="mobile-preview-location-input">Search Place</div>
            </div>
        <?php elseif ($answer_type === 'Number') : ?>
            <?php //@kiran@23072026#fvfMobilePreviewNumber - Enter value textbox (matches mobile app) ?>
            <div class="mobile-preview-text-input">Enter value</div>
        <?php elseif ($answer_type === 'Textbox') : ?>
            <div class="mobile-preview-textarea">Enter answer</div>
        <?php else : ?>
            <div class="mobile-preview-text-input"><?= htmlspecialchars($answer_type); ?> field</div>
        <?php endif; ?>

        <?php if ($answer_type !== 'no_answer_type') : ?>
            <?php if ($is_answer_remark) : ?>
                <div class="mobile-preview-remark-row">
                    <label class="mobile-preview-remark-label"><?= htmlspecialchars($answer_remark_label); ?><?= $is_answer_remark_required ? ' *' : ''; ?></label>
                    <div class="mobile-preview-text-input">Enter <?= htmlspecialchars($answer_remark_label); ?></div>
                </div>
            <?php endif; ?>

            <?php if ($is_number_value) : ?>
                <?php //@kiran@22072026#fvfMobilePreviewNumberValueTextbox - Number Value shows plain textbox in mobile app ?>
                <div class="mobile-preview-remark-row">
                    <label class="mobile-preview-remark-label"><?= htmlspecialchars($number_value_label); ?></label>
                    <div class="mobile-preview-text-input">Enter Value</div>
                </div>
            <?php endif; ?>

            <?php if ($has_status_flags) : ?>
                <div class="mobile-preview-status-flags">
                    <?php if ($is_nc) : ?>
                        <span class="mobile-preview-status-btn"><?= htmlspecialchars($nc_label); ?></span>
                    <?php endif; ?>
                    <?php if ($is_improvement) : ?>
                        <span class="mobile-preview-status-btn">I</span>
                    <?php endif; ?>
                    <?php if ($is_rnc) : ?>
                        <span class="mobile-preview-status-btn"><?= htmlspecialchars($rnc_label); ?></span>
                    <?php endif; ?>
                    <?php if ($is_na) : ?>
                        <span class="mobile-preview-status-btn"><?= htmlspecialchars($na_label); ?></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($is_not_audited) : ?>
                <div class="mobile-preview-not-audited-row">
                    <span class="mobile-preview-status-btn mobile-preview-not-audited-btn"><?= htmlspecialchars($not_audited_label); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($has_media_addons) : ?>
                <div class="mobile-preview-media-addons">
                    <?php if ($is_image_attachment) : ?>
                        <span class="mobile-preview-media-btn mobile-preview-media-btn-dark"><i class="fa fa-camera"></i></span>
                    <?php endif; ?>
                    <?php if ($is_enable_attachment) : ?>
                        <span class="mobile-preview-media-btn mobile-preview-media-btn-outline"><i class="fa fa-paperclip"></i></span>
                    <?php endif; ?>
                    <?php if ($is_voice_record) : ?>
                        <span class="mobile-preview-media-btn mobile-preview-media-btn-dark"><i class="fa fa-microphone"></i></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($is_repeat_question) : ?>
            <div class="mobile-preview-repeat-qn-row">
                <span class="mobile-preview-repeat-qn-btn">
                    <i class="fa fa-plus"></i> <?= htmlspecialchars($repeat_question_label); ?>
                </span>
            </div>
        <?php endif; ?>
    </div>
</div>
