<!-- //@mitesh@09042026#preview-all-sections -->
<div class="preview-section-wrapper mb-4 border shadow-sm bg-white">
    <?php
    $section_data = $apidata->section_data;
    foreach($section_data as $section)
    {
        $question_data = $section->question_data;
    ?>
    <div class="preview-section-header p-2 text-white d-flex align-items-center" style="background-color: #3f6ad8 !important;">
        <i class="fa fa-circle mr-2" style="font-size: 10px;"></i>
        <strong style="font-size: 1.1rem;"><?=$section->fvf_section_name?></strong>
    </div>
    <div class="preview-section-body p-3 bg-light">
        <div class="preview-question-card mb-3 p-3 border rounded bg-white shadow-xs">
            <?php
            foreach($question_data as $question_no=>$question)
            {
            ?>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="font-weight-bold text-dark"><?=$question_no+1?>: <?=$question->fvf_main_field_name?></span>
            </div>
            <div class="p-2 border rounded text-dark bg-white" style="min-height: 38px; border-color: #ebedf2 !important; background-color:#fcfcfc !important;">
                <span class="text-muted">
                    <?php
                    if(isset($question->answer_object) && $question->answer_object)
                    {
                        if($question->answer_object->answer)
                        {
                            ?>
                            <?=$question->answer_object->answer?>
                            <?php
                        }
                        else if($question->answer_object->is_na == 1)
                        {
                            ?>
                            NA
                            <?php
                        }
                        else if($question->answer_object->is_not_audited == 1)
                        {
                            ?>
                            Not Audited
                            <?php
                        }
                        else
                        {
                            ?>
                            <i>No answer provided</i>
                            <?php
                        }
                    }
                    ?>
                </span>
            </div>
            
            <?php
            if(isset($question->answer_object) && $question->answer_object && $question->answer_object->answer_remark)
            {
            ?>
            <div class="p-2 border rounded text-dark bg-white" style="min-height: 38px; border-color: #ebedf2 !important; background-color:#fcfcfc !important;">
                <span class="text-muted">      
                    <?=$question->answer_remark_label??'Remark'?> : <?=$question->answer_object->answer_remark?>
                </span>
            </div>
            <?php
            }
            ?>

            <?php
            if(isset($question->answer_object) && $question->answer_object && $question->answer_object->answer_number_value)
            {
            ?>
            <div class="p-2 border rounded text-dark bg-white" style="min-height: 38px; border-color: #ebedf2 !important; background-color:#fcfcfc !important;">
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
            <div class="p-2 border rounded text-dark bg-white" style="min-height: 38px; border-color: #ebedf2 !important; background-color:#fcfcfc !important;">
                <span class="text-muted">        
                    <img src="<?=$question->answer_object->answer_image_url?>" alt="" width="100" height="100">
                </span>
            </div>
            <?php
            }
            ?>
            <?php
            }
            ?>
        </div>
    </div>
    <?php
    }
    ?>
</div>