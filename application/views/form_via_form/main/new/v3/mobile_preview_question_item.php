<?php
//@kiran@07072026#fvfMobilePreviewQuestionItem
$answer_type = isset($question->fvf_main_field_type) ? $question->fvf_main_field_type : 'Textbox';
$question_name = isset($question->fvf_main_field_name) ? $question->fvf_main_field_name : 'Question';
$field_options = isset($question->field_options) ? $question->field_options : [];
$is_na = !empty($question->is_na);
$na_label = !empty($question->fvf_main_field_na_name) ? $question->fvf_main_field_na_name : 'NA';
$current_date = date('Y-m-d');
$current_time = date('H:i');
$dropdown_types = ['Dropdown', 'User', 'Resource', 'Material', 'sku', 'Shift', 'Api', 'ExternalApi', 'DrillDown', 'Linked', 'scan_to_api'];
$radio_viewtype = isset($question->radio_viewtype) ? (int)$question->radio_viewtype : 0;
?>
<div class="mobile-preview-card">
    <div class="mobile-preview-card-header">
        <span class="mobile-preview-question-title"><?= htmlspecialchars($question_name); ?></span>
        <?php if (!empty($question->is_info_icon)) : ?>
            <i class="fa fa-info-circle mobile-preview-info-icon"></i>
        <?php else : ?>
            <i class="fa fa-info-circle mobile-preview-info-icon mobile-preview-info-icon-muted"></i>
        <?php endif; ?>
    </div>

    <div class="mobile-preview-card-body">
        <?php if ($answer_type === 'DateTime') : ?>
            <div class="mobile-preview-datetime-row">
                <div class="mobile-preview-field-box">
                    <label>Select Date</label>
                    <span><?= $current_date; ?></span>
                </div>
                <div class="mobile-preview-field-box mobile-preview-time-box">
                    <label>Select Time</label>
                    <span><?= $current_time; ?></span>
                    <span class="mobile-preview-clock-btn"><i class="fa fa-clock-o"></i></span>
                </div>
            </div>
        <?php elseif ($answer_type === 'Date') : ?>
            <div class="mobile-preview-field-box mobile-preview-field-full">
                <label>Select Date</label>
                <span><?= $current_date; ?></span>
            </div>
        <?php elseif ($answer_type === 'Time') : ?>
            <div class="mobile-preview-field-box mobile-preview-field-full mobile-preview-time-box">
                <label>Select Time</label>
                <span><?= $current_time; ?></span>
                <span class="mobile-preview-clock-btn"><i class="fa fa-clock-o"></i></span>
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
                'ExternalApi' => 'Select Answer',
            ];
            $placeholder = $placeholder_map[$answer_type] ?? 'Select Answer';
            ?>
            <div class="mobile-preview-dropdown">
                <span><?= $selected_option ? htmlspecialchars($selected_option) : $placeholder; ?></span>
                <i class="fa fa-chevron-down"></i>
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
            <div class="mobile-preview-text-input">Enter number</div>
        <?php elseif ($answer_type === 'Textbox') : ?>
            <div class="mobile-preview-textarea">Enter answer</div>
        <?php else : ?>
            <div class="mobile-preview-text-input"><?= htmlspecialchars($answer_type); ?> field</div>
        <?php endif; ?>

        <?php if ($is_na && $answer_type !== 'no_answer_type') : ?>
            <div class="mobile-preview-flags">
                <span class="mobile-preview-flag-btn mobile-preview-na-btn"><?= htmlspecialchars($na_label); ?></span>
            </div>
        <?php endif; ?>
    </div>
</div>
