<!-- //@mitesh@09042026#preview-all-sections -->
<style>
    .preview-answer-wrapper {
        min-height: 38px; border-color: #ebedf2 !important; background-color:#d6eded !important;
    }
    .preview-section-counts {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }
    .preview-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-width: 104px;
        padding: 8px 18px;
        border-radius: 5px;
        font-size: 15px;
        line-height: 1.2;
        font-weight: 600;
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
    }
    .preview-count-na {
        color: #fd7e14;
        background: #fff0e4;
    }
</style>
<div class="preview-section-wrapper mb-4 border shadow-sm bg-white">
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
    <div class="preview_section_<?=$section->fvf_section_id?>">
        <div data-preview-section-id="<?=$section->fvf_section_id?>" class="preview-section-header p-2 text-white d-flex align-items-center justify-content-between" style="background-color: #3f6ad8 !important;">
            <div class="d-flex align-items-center">
                <i class="fa fa-circle mr-2" style="font-size: 10px;"></i>
                <strong style="font-size: 1.1rem;"><?=$section->fvf_section_name?></strong>
            </div>
        </div>
        <div data-preview-section-id="<?=$section->fvf_section_id?>" class="preview-section-body p-3 bg-light">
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
                        <span class="preview-count-badge preview-count-na">
                            <span class="count-label"><?=$section_na_count_label?>:</span>
                            <span class="count-value"><?=$section_na_count?></span>
                        </span>
                    <?php } ?>
                </div>
            <?php } ?>
            <!-- end@nilesh -->
            <?php
            foreach($question_data as $question_no=>$question)
            {
            ?>
            <div class="preview-question-card mb-3 p-3 border rounded bg-white shadow-xs">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="font-weight-bold text-dark"><?=$question_no+1?>: <?=$question->fvf_main_field_name?></span>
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
                            <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper">
                                <span class="text-muted">
                                <?php
                                foreach($answer as $ans)
                                {
                                    ?>
                                    <img src="<?=$ans?>" class="img-thumbnail" style="width:70px;height:70px;object-fit:cover;border:2px solid #007bff;">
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
                                    <strong><a href="<?=$ans?>" target="_blank">View Attachment</a></strong>
                                </div>
                            </div>
                            <?php
                            }
                        }
                        else
                        {
                        ?>
                        <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper">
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
                        <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper">
                            <span class="text-muted">
                                NA
                            </span>
                        </div>
                        <?php
                    }
                    else if($question->answer_object->is_not_audited == 1)
                    {
                        ?>
                        <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper">
                            <span class="text-muted">
                                Not Audited
                            </span>
                        </div>
                        <?php
                    }
                    else
                    {
                        ?>
                        <div class="p-2 border rounded text-dark bg-white">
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
                <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper">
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
                <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper">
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
                <div class="p-2 border rounded text-dark bg-white preview-answer-wrapper">
                    <span class="text-muted">        
                        <div class="d-inline-block m-1 text-center">
                            <img src="<?=$question->answer_object->answer_image_url?>" class="img-thumbnail" style="width:70px;height:70px;object-fit:cover;border:2px solid #007bff;">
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
