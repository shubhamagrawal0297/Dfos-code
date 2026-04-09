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
                    if(isset($question->answer_object) && $question->answer_object && $question->answer_object->answer)
                    {
                        ?>
                        <?=$question->answer_object->answer?>
                        <?php
                    }
                    else
                    {
                        ?>
                        <i>No answer provided</i>
                        <?php
                    }
                    ?>
                </span>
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