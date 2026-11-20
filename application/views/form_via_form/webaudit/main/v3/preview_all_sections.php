<!-- //@mitesh@09042026#preview-all-sections -->
<style>
    .preview-answer-wrapper {
        min-height: 38px; border-color: #ebedf2 !important; background-color:#d6eded !important;
    }
    .preview-section-counts {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }
    .preview-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 60px;
        padding: 7px 10px;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.2;
        font-weight: 500;
        border: 1px solid transparent;
    }
    .preview-count-badge .count-label {
        font-weight: 700;
    }
    .preview-count-badge .count-value {
        color: #344054;
        font-weight: 600;
    }
    .preview-count-rnc {
        color: #0d6efd;
        background: #e9f2ff;
        border-color: #cfe2ff;
    }
    .preview-count-na {
        color: #fd7e14;
        background: #fff0e4;
        border-color: #ffe0c7;
    }
    .preview-count-total {
        color: #198754;
        background: #e8f7ed;
        border-color: #c9ebd6;
        margin-left: auto;
    }
    .preview-tag-score-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 8px;
        margin: 2px 0 14px 0;
    }
    .preview-tag-score-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e4e7ec;
        color: #344054;
        font-size: 13px;
        line-height: 1.2;
    }
    .preview-tag-score-item .tag-label {
        font-weight: 700;
        color: #2563eb;
    }
    .preview-tag-score-item .tag-value {
        font-weight: 600;
        color: #101828;
    }
</style>
<div class="preview-section-wrapper mb-4">
    <?php
    $section_data = $apidata->section_data;
    $show_question_flag_count = isset($apidata->other_data->is_audit_question_flag_count) && $apidata->other_data->is_audit_question_flag_count == 1;
    foreach($section_data as $section)
    {
        $question_data = $section->question_data;
        $section_na_count = 0;
        $section_rnc_count = 0;
        $section_na_labels = [];
        $section_rnc_labels = [];
        $section_has_na_question = false;
        $section_has_rnc_question = false;
        $section_score_obtained = 0;
        $section_score_max = 0;
        $section_grouped_tag_score = [];

        foreach($question_data as $count_question)
        {
            if(isset($count_question->is_na) && $count_question->is_na == 1)
            {
                $section_has_na_question = true;
                $section_na_labels[] = isset($count_question->fvf_main_field_na_name) ? trim($count_question->fvf_main_field_na_name) : '';
            }

            if(isset($count_question->is_rnc) && $count_question->is_rnc == 1)
            {
                $section_has_rnc_question = true;
                $section_rnc_labels[] = isset($count_question->fvf_main_field_rnc_name) ? trim($count_question->fvf_main_field_rnc_name) : '';
            }

            if(isset($count_question->answer_object) && $count_question->answer_object)
            {
                // @Nilesh@18052026 - Count NA and RNC answers in the section
                if(isset($count_question->answer_object->is_na) && $count_question->answer_object->is_na == 1)
                {
                    $section_na_count++;
                }

                if(isset($count_question->answer_object->is_rnc) && $count_question->answer_object->is_rnc == 1)
                {
                    $section_rnc_count++;
                }
                // end@Nilesh
            }

            $question_field_type = isset($count_question->fvf_main_field_type) ? $count_question->fvf_main_field_type : '';
            $question_max_score = 0;
            if($question_field_type == 'Scoring')
            {
                $question_max_score = (isset($count_question->scoring_max_range) && $count_question->scoring_max_range !== '' && $count_question->scoring_max_range !== null && is_numeric($count_question->scoring_max_range)) ? (float)$count_question->scoring_max_range : 0;
            }
            else
            {
                $question_max_score = isset($count_question->fvf_max_question_number) ? (float)$count_question->fvf_max_question_number : 0;
            }

            if($question_max_score > 0)
            {
                $question_obtained_score = null;
                if(isset($count_question->answer_object) && $count_question->answer_object)
                {
                    if(!empty($count_question->answer_object->is_na) || !empty($count_question->answer_object->is_not_audited))
                    {
                        $question_obtained_score = null;
                    }
                    else if($question_field_type == 'Scoring' && isset($count_question->answer_object->answer) && $count_question->answer_object->answer !== '' && is_numeric($count_question->answer_object->answer))
                    {
                        $question_obtained_score = (float)$count_question->answer_object->answer;
                    }
                    else if(in_array($question_field_type, ['Radio', 'Dropdown'], true))
                    {
                        if(isset($count_question->answer_object->answer_option_value) && $count_question->answer_object->answer_option_value !== '' && is_numeric($count_question->answer_object->answer_option_value))
                        {
                            $question_obtained_score = (float)$count_question->answer_object->answer_option_value;
                        }
                        else if(isset($count_question->answer_object->fvf_main_field_option_id) && !empty($count_question->field_options))
                        {
                            foreach($count_question->field_options as $field_option)
                            {
                                if(isset($field_option->fvf_main_field_option_id) && $field_option->fvf_main_field_option_id == $count_question->answer_object->fvf_main_field_option_id && isset($field_option->fvf_main_field_option_value) && is_numeric($field_option->fvf_main_field_option_value))
                                {
                                    $question_obtained_score = (float)$field_option->fvf_main_field_option_value;
                                    break;
                                }
                            }
                        }
                        else if(isset($count_question->answer_object->answer) && $count_question->answer_object->answer !== '' && is_numeric($count_question->answer_object->answer))
                        {
                            $question_obtained_score = (float)$count_question->answer_object->answer;
                        }
                    }
                    else if(isset($count_question->answer_object->answer) && $count_question->answer_object->answer !== '' && is_numeric($count_question->answer_object->answer))
                    {
                        $question_obtained_score = (float)$count_question->answer_object->answer;
                    }
                }

                //@kiran@11062026#previewtotalscore - Max from all scorable questions; obtained only from filled numeric answers (same as audit form total score)
                $skip_for_na = false;
                if(isset($count_question->answer_object) && $count_question->answer_object)
                {
                    if(!empty($count_question->answer_object->is_na) || !empty($count_question->answer_object->is_not_audited))
                    {
                        $skip_for_na = true;
                    }
                }

                if(!$skip_for_na)
                {
                    $section_score_max += $question_max_score;
                    if($question_obtained_score !== null)
                    {
                        $section_score_obtained += $question_obtained_score;
                    }

                    $question_tag_id = isset($count_question->universal_tag_id) ? trim((string)$count_question->universal_tag_id) : '';
                    if($question_tag_id === '' && isset($count_question->universal_tag_question))
                    {
                        $question_tag_id = trim((string)$count_question->universal_tag_question);
                    }
                    if($question_tag_id === '' && isset($section->universal_tag_id))
                    {
                        $question_tag_id = trim((string)$section->universal_tag_id);
                    }

                    if($question_tag_id !== '')
                    {
                        $question_tag_name = isset($count_question->fvf_main_question_specification_first) ? trim((string)$count_question->fvf_main_question_specification_first) : '';
                        if($question_tag_name === '' && isset($count_question->question_specification_1))
                        {
                            $question_tag_name = trim((string)$count_question->question_specification_1);
                        }
                        if($question_tag_name === '' && isset($apidata->fvf_main_question_specification_first))
                        {
                            $question_tag_name = trim((string)$apidata->fvf_main_question_specification_first);
                        }

                        if(!isset($section_grouped_tag_score[$question_tag_id]))
                        {
                            $section_grouped_tag_score[$question_tag_id] = [
                                'tag_name' => $question_tag_name,
                                'obtained' => 0,
                                'max' => 0
                            ];
                        }
                        if($section_grouped_tag_score[$question_tag_id]['tag_name'] === '' && $question_tag_name !== '')
                        {
                            $section_grouped_tag_score[$question_tag_id]['tag_name'] = $question_tag_name;
                        }
                        $section_grouped_tag_score[$question_tag_id]['max'] += $question_max_score;
                        if($question_obtained_score !== null)
                        {
                            $section_grouped_tag_score[$question_tag_id]['obtained'] += $question_obtained_score;
                        }
                    }
                }
            }
        }

        //@Nilesh@20052026 - Show NA count only when all questions use same NA label, default NA when labels are empty
        $section_na_unique_labels = array_values(array_unique($section_na_labels));
        $show_section_na_count = $section_has_na_question && count($section_na_unique_labels) == 1;
        $section_na_count_label = $show_section_na_count && $section_na_unique_labels[0] !== '' ? $section_na_unique_labels[0] : 'NA';
        // end@Nilesh

        //@Nilesh@20052026 - Show RNC count only when all questions use same RNC label, default RNC when labels are empty
        $section_rnc_unique_labels = array_values(array_unique($section_rnc_labels));
        $show_section_rnc_count = $section_has_rnc_question && count($section_rnc_unique_labels) == 1;
        $section_rnc_count_label = $show_section_rnc_count && $section_rnc_unique_labels[0] !== '' ? $section_rnc_unique_labels[0] : 'RNC';
        // end@Nilesh
    ?>
    <?php
        $preview_main_section_name = isset($section->parent_section_name) ? trim((string)$section->parent_section_name) : '';
        $preview_sub_section_name = isset($section->fvf_section_name) ? trim((string)$section->fvf_section_name) : '';
        $has_distinct_sub_section_header = $preview_main_section_name !== '' && $preview_main_section_name !== $preview_sub_section_name;
    ?>
    <div class="preview_section_<?=$section->fvf_section_id?> audit-section-group">
        <div data-preview-section-id="<?=$section->fvf_section_id?>" class="preview-section-header">
            <?php if($has_distinct_sub_section_header) { ?>
                <div class="audit-main-section-header">
                    <!-- <span class="audit-section-number-badge"><?=$section_no + 1?></span> -->
                    <!-- <i class="fa fa-folder-open-o"></i> -->
                    <span class="audit-main-section-text" title="<?=htmlspecialchars($preview_main_section_name, ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($preview_main_section_name, ENT_QUOTES, 'UTF-8')?></span>
                </div>
                <div class="audit-sub-section-header">
                    <!-- <i class="fa fa-level-up fa-rotate-90"></i> -->
                    <span class="audit-sub-section-text" title="<?=htmlspecialchars($preview_sub_section_name, ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($preview_sub_section_name, ENT_QUOTES, 'UTF-8')?></span>
                </div>
            <?php } else { ?>
                <div class="audit-main-section-header">
                    <!-- <span class="audit-section-number-badge"><?=$section_no + 1?></span> -->
                    <!-- <i class="fa fa-folder-open-o"></i> -->
                    <span class="audit-main-section-text" title="<?=htmlspecialchars($section->fvf_section_name, ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($section->fvf_section_name, ENT_QUOTES, 'UTF-8')?></span>
                </div>
            <?php } ?>
        </div>
        <div data-preview-section-id="<?=$section->fvf_section_id?>" class="preview-section-body">
            <!-- @Nilesh@18052026 - Display NA and RNC counts -->
            <?php if($show_question_flag_count) { ?>
                <div class="preview-section-counts">
                    <?php if($show_section_rnc_count) { ?>
                        <span class="preview-count-badge preview-count-rnc">
                            <span class="count-label"><?=$section_rnc_count_label?>:</span>
                            <span class="count-value"><?=$section_rnc_count?></span>
                        </span>
                    <?php } ?>
                    <?php if($show_section_na_count) { ?>
                        <span class="preview-count-badge preview-count-na audit-na-badge">
                            <span class="count-label"><?=$section_na_count_label?>:</span>
                            <span class="count-value"><?=$section_na_count?></span>
                        </span>
                    <?php } ?>
                    <?php if($section_score_max > 0) {
                        $section_score_percentage = number_format(($section_score_obtained / $section_score_max) * 100, 2);
                        $section_obtained_display = strpos((string)$section_score_obtained, '.') !== false ? rtrim(rtrim(number_format($section_score_obtained, 2, '.', ''), '0'), '.') : $section_score_obtained;
                        $section_max_display = strpos((string)$section_score_max, '.') !== false ? rtrim(rtrim(number_format($section_score_max, 2, '.', ''), '0'), '.') : $section_score_max;
                        ?>
                        <span class="preview-count-badge preview-count-total preview-total-score-badge" data-fixed-score="1">
                            <span class="count-label">Total Score:</span>
                            <span class="count-value preview-total-score-value"><?=htmlspecialchars($section_obtained_display . '/' . $section_max_display . '(' . $section_score_percentage . '%)', ENT_QUOTES, 'UTF-8')?></span>
                        </span>
                    <?php } ?>
                </div>
                <?php if(!empty($section_grouped_tag_score)) { ?>
                    <div class="preview-tag-score-list">
                        <?php
                        ksort($section_grouped_tag_score, SORT_NATURAL);
                        foreach($section_grouped_tag_score as $tag_id => $tag_score) {
                            $tag_name = isset($tag_score['tag_name']) && $tag_score['tag_name'] !== '' ? $tag_score['tag_name'] : ('Tag ' . $tag_id);
                            $tag_obtained = isset($tag_score['obtained']) ? (float)$tag_score['obtained'] : 0;
                            $tag_max = isset($tag_score['max']) ? (float)$tag_score['max'] : 0;
                            if($tag_max <= 0) { continue; }
                            $tag_percentage = number_format(($tag_obtained / $tag_max) * 100, 2);
                            $tag_obtained_display = strpos((string)$tag_obtained, '.') !== false ? rtrim(rtrim(number_format($tag_obtained, 2, '.', ''), '0'), '.') : $tag_obtained;
                            $tag_max_display = strpos((string)$tag_max, '.') !== false ? rtrim(rtrim(number_format($tag_max, 2, '.', ''), '0'), '.') : $tag_max;
                        ?>
                            <span class="preview-tag-score-item">
                                <span class="tag-label"><?=htmlspecialchars($tag_name, ENT_QUOTES, 'UTF-8')?>:</span>
                                <span class="tag-value"><?=htmlspecialchars($tag_obtained_display . '/' . $tag_max_display . '(' . $tag_percentage . '%)', ENT_QUOTES, 'UTF-8')?></span>
                            </span>
                        <?php } ?>
                    </div>
                <?php } ?>
            <?php } ?>
            <!-- end@nilesh -->
            <?php
            foreach($question_data as $question_no=>$question)
            {
            ?>
            <div class="preview-question-card audit-question-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="font-weight-bold text-dark audit-question-label"><span class="audit-question-number"><?=$question_no+1?></span> <?=$question->fvf_main_field_name?></span>
                </div>
            
                <?php
                if(isset($question->answer_object) && $question->answer_object)
                {
                    if($question->answer_object->answer)
                    {
                        if(isset($question->answer_object->answer_multiple_image_url) && $question->answer_object->answer_multiple_image_url)
                        {
                            $answer = explode(",", $question->answer_object->answer_multiple_image_url);
                            ?>
                            <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper audit-answer-box">
                                <span class="text-muted">
                                <?php
                                foreach($answer as $ans)
                                {
                                    ?>
                                    <img src="<?=$ans?>" class="img-thumbnail" title="Click here to preview" onclick="showDetails(this.src)" style="width:70px;height:70px;object-fit:cover;border:2px solid #007bff;cursor:pointer;">
                                    <?php
                                }
                                ?>
                                <!-- <div style="font-size:10px;color:#007bff;">Multiple Image</div> -->
                                </span>
                            </div>
                            <?php
                        }
                        else if(isset($question->answer_object->answer_attachment_url) && $question->answer_object->answer_attachment_url)
                        {
                            $answer = explode(",", $question->answer_object->answer_attachment_url);
                            ?>
                            <?php
                            foreach($answer as $ans)
                            {
                            ?>
                            <div class="preview-answer-wrapper">
                                <div class="p-1 mb-1" style="border-left:3px solid #007bff; background:#f0f7ff;">
                                    <i class="fa fa-file-excel-o text-primary mr-2"></i>
                                    <strong><a href="<?=$ans?>" target="_blank" rel="noopener noreferrer">View Attachment</a></strong>
                                </div>
                            </div>
                            <?php
                            }
                        }
                        else
                        {
                        ?>
                        <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper audit-answer-box">
                            <span class="text-muted">
                                <?=$question->answer_object->answer?>
                            </span>
                        </div>
                        <?php
                        }
                    }
                    else if($question->answer_object->is_na == 1)
                    {
                        ?>
                        <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper audit-answer-box">
                            <span class="text-muted">
                                NA
                            </span>
                        </div>
                        <?php
                    }
                    else if($question->answer_object->is_not_audited == 1)
                    {
                        ?>
                        <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper audit-answer-box">
                            <span class="text-muted">
                                Not Audited
                            </span>
                        </div>
                        <?php
                    }
                    else
                    {
                        ?>
                        <div class="p-2 border rounded text-dark bg-white audit-answer-box">
                            <span class="text-muted">
                                No answer provided
                            </span>
                        </div>
                        <?php
                    }
                }
                ?>
                <?php
                if(isset($question->answer_object) && $question->answer_object && $question->answer_object->answer_remark)
                {
                ?>
                <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper audit-answer-box">
                    <span class="text-muted">      
                        <?=$question->answer_remark_label && $question->answer_remark_label != ''?$question->answer_remark_label:'Remark'?> : <?=$question->answer_object->answer_remark?>
                    </span>
                </div>
                <?php
                }
                ?>

                <?php
                if(isset($question->answer_object) && $question->answer_object && $question->answer_object->answer_number_value)
                {
                ?>
                <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper audit-answer-box">
                    <span class="text-muted">      
                        <?=$question->number_value_label??'Number Value'?> : <?=$question->answer_object->answer_number_value?>
                    </span>
                </div>
                <?php
                }
                ?>

                <?php
                if(isset($question->answer_object) && $question->answer_object && $question->answer_object->answer_image_url)
                {
                ?>
                <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper audit-answer-box">
                    <span class="text-muted">        
                        <div class="d-inline-block m-1 text-center">
                            <img src="<?=$question->answer_object->answer_image_url?>" class="img-thumbnail" title="Click here to preview" onclick="showDetails(this.src)" style="width:70px;height:70px;object-fit:cover;border:2px solid #007bff;cursor:pointer;">
                            <div style="font-size:10px;color:#007bff;">Image Attachment</div>
                        </div>
                    </span>
                </div>
                <?php
                }
                ?>
            </div>
            <?php
            }
            ?>
        </div>
    </div>
    <?php
    }
    ?>
</div>
