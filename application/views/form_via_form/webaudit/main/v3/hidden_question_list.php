<div class="hide-questions-div<?= $question_id; ?> hide-questions-div-section<?= $section_id; ?>" id="hidequestiondiv<?= isset($value_op) && $value_op ? $value_op->fvf_main_field_option_id : 0; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
    <hr>
    <?php 
    //@mitesh@06082025#RemoveQuestionWhichDontHaveAnyOptions - From Checkbox, Radio and Dropdown questions, if there are no options then don't show the question
    foreach ($option_questions as $key_oqqn => $value_opqn_qn) : $numberidqop = $key_oqqn + 1; 
    ?>
        <div class="question-div mt-4 submission-edit-hidden-q">

            <input type="hidden" name="opt_question_id[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->opt_question_id; ?>">
            <input type="hidden" name="opt_question_name[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->opt_question_name; ?>">
            <input type="hidden" name="answer_type[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->answer_type; ?>">

            <div class="question-name">
                <label class="form-label submission-edit-hidden-q__label" style="width: 100%;text-align: left;">
                    <strong><?= $numberidqop; ?>: <?= $value_opqn_qn->opt_question_name; ?></strong>
                    <?php
                    //@mitesh@25052026#DateTimeManualChangesAndValidation
                    if ($value_opqn_qn->answer_type == "DateTime") {
                    ?>
                        <a title="Refresh Datetime" data-type="datetime" class="refreshIcon" rel="<?= $value_opqn_qn->opt_question_id; ?>" data-section="<?= $uniqueSectionCount ?>" data-question="<?= $uniqueQuestionCount; ?>" style="margin-right: 10px;">
                            <img src="<?= base_url('assets/image_used/clock-outline-blue.svg'); ?>" style="width: 25px; height: 25px;">
                        </a>
                    <?php
                    } else if ($value_opqn_qn->answer_type == "Date") {
                    ?>
                        <a title="Refresh Date" data-type="date" class="refreshIcon" rel="<?= $value_opqn_qn->opt_question_id; ?>" data-section="<?= $uniqueSectionCount ?>" data-question="<?= $uniqueQuestionCount; ?>" style="margin-right: 10px;">
                            <img src="<?= base_url('assets/image_used/clock-outline-blue.svg'); ?>" style="width: 25px; height: 25px;">
                        </a>
                    <?php
                    }
                    //end@mitesh@25052026#DateTimeManualChangesAndValidation
                    ?>
                </label>
            </div>
            <div class="question-ans-options submission-edit-hidden-q__field ml-3">
                <?php
                $optQueAns = "";
                $optQueId = ""; //@mitesh@31012025 #StoreHiddenQuestionId - For Draft
                $optQueValue = ""; //@mitesh@31012025 #StoreHiddenQuestionId - For Draft
                $fvf_main_op_quest_audit_id = ""; // @mitesh@02072025#HiddenQuestionDrillDown - Pass form_via_form_main_opt_quest_audits PK as hidden value to get draft answers
                $answerRemark = ""; //@mitesh@25072025#NextLevelHiddenQuestionRemark - To get the remark of hidden question
                
                //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
                $remarkLabel = (isset($value_opqn_qn->remark_label) && $value_opqn_qn->remark_label && $value_opqn_qn->remark_label!="")?$value_opqn_qn->remark_label:"Remark"; //@mitesh@13092025#IsOptionRemarkMandatory - Default Remark Label
                /* @mitesh@02072025#HiddenQuestionDrillDown $value_opqn_qn->answer_object_hide->answer_type == $value_opqn_qn->answer_type - This condition is used to check if the answer type matches the expected type for the hidden question.
                  This is to ensure that the hidden question's answer type is consistent with the main question
                */                
                if (isset($value_opqn_qn->answer_object_hide) && isset($value_opqn_qn->answer_object_hide->answer) && $value_opqn_qn->answer_object_hide->answer_type == $value_opqn_qn->answer_type) {
                    
                    $optQueAns = $value_opqn_qn->answer_object_hide->answer;
                    $optQueId = $value_opqn_qn->answer_object_hide->ans_opt_question_id; //@mitesh@31012025 #StoreHiddenQuestionId
                    $optQueValue = $value_opqn_qn->answer_object_hide->ans_opt_question_value; //@mitesh@31012025 #StoreHiddenQuestionId
                    $fvf_main_op_quest_audit_id = $value_opqn_qn->answer_object_hide->fvf_main_op_quest_audit_id; // @mitesh@02072025#HiddenQuestionDrillDown
                    $answerRemark = $value_opqn_qn->answer_object_hide->answer_remark; // @mitesh@25072025#NextLevelHiddenQuestionRemark
                    if(isset($is_clone_icon) && $is_clone_icon == 1) //@mitesh@13092025#IsOptionRemarkMandatory
                    {
                        $fvf_main_op_quest_audit_id = "";
                    }
                }
                ?>

                <input type="hidden" name="ans_opt_question_id[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" class="ans_opt_question_id_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" value="<?= $optQueId ?>">
                <input type="hidden" name="ans_opt_question_value[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" class="ans_opt_question_value_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" value="<?= $optQueValue ?>">
                <!-- // @mitesh@02072025#HiddenQuestionDrillDown Added hidden value below -->
                <input type="hidden" name="fvf_main_op_quest_audit_id[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" class="fvf_main_op_quest_audit_id_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" value="<?= $fvf_main_op_quest_audit_id ?>">

                <?php 
                if ($value_opqn_qn->answer_type == "Textbox") { ?>
                    <input type="text" name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input form-control hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" required>
                    <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please enter a value</div>
                <?php }
                else if ($value_opqn_qn->answer_type == "Number") { ?>
                    <input type="number" name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input form-control hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" required>
                    <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please enter a number value</div>
                <?php } 
                else if ($value_opqn_qn->answer_type == "Date") {
                    // @Nilesh@03062026##- date validation for past and future days in hidden question
                    $pastDays = isset($value_opqn_qn->past_days) ? (int)$value_opqn_qn->past_days : 0;
                    $futureDays = isset($value_opqn_qn->future_days) ? (int)$value_opqn_qn->future_days : 0;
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
                    // end@Nilesh@03062026##- date validation for past and future days in hidden question
                    ?>
                    <input type="text" name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input form-control m_datetimepicker_date question_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" data-start-date="<?= $minDate ?>" data-end-date="<?= $maxDate ?>" placeholder="yyyy-mm-dd" readonly required>
                    <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please select date</div>
                <?php } 
                else if ($value_opqn_qn->answer_type == "DateTime") { ?>
                    <input type="text" name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input  form-control m_datetimepicker_datetime question_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" required>
                    <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please select date and time</div>
                <?php } 
                else if ($value_opqn_qn->answer_type == "Dropdown") { ?>
                    <select
                        onchange="setHiddenQuestionData(
                            this,
                            'select',
                            <?= $value_opqn_qn->opt_question_id; ?>,
                            '<?= $uniqueSectionCount ?>',
                            '<?= $uniqueQuestionCount ?>'
                            );hideShowHiddenRemark('dropdown',this,'remark-div-<?= $question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount?>')"
                        class="required_input form-control DynamicSelectHidden hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>"
                        data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>"
                        id="option_question_dropdownAnswer<?= $question_id; ?>_<?= strtotime("now") ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?><?=random_int(1,1000)?>"
                        name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]"
                        style="width: 100%;"
                        required>
                        <option value="">--- Select Answer ---</option>
                        <?php
                        $optionCount = count($value_opqn_qn->option_question_options);#@mitesh@03032025-If only one option in hidden then it should be autoselected
                        foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                        ?>
                            <option
                                data-fvf-answer-id="<?= $optQueId ?>"
                                data-ans_opt_question_id="<?= $value_oqqnop->ans_opt_question_id; ?>"
                                data-opt_question_id="<?= $value_oqqnop->opt_question_id; ?>"
                                data-ans_opt_question_value="<?= $value_oqqnop->ans_opt_question_value; ?>"
                                data-rel_option_exists="<?= $value_oqqnop->rel_option_exists; ?>"
                                data-is-option-remark-required="<?= $value_oqqnop->is_option_remark_required; ?>"
                                data-is-option-remark-mandatory="<?= $value_oqqnop->is_option_remark_mandatory; ?>"
                                value="<?= $value_oqqnop->ans_opt_question_name; ?>"
                                <?= ($value_oqqnop->ans_opt_question_name == $optQueAns || $optionCount==1) ? 'selected' : '' ?>>
                                <?= $value_oqqnop->ans_opt_question_name; ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                    <!-- <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please select a value</div> -->
                <?php } 
                else if ($value_opqn_qn->answer_type == "Radio") { ?>
                    <?php
                    $radioCount = 0;
                    foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                    ?>
                        <div class="RadioDiv row">
                            <div class="hidden-w-2">
                                <input
                                    onchange="setHiddenQuestionData(
                                        this,
                                        'radio',
                                        <?= $value_opqn_qn->opt_question_id; ?>,
                                        '<?= $uniqueSectionCount ?>',
                                        '<?= $uniqueQuestionCount ?>',
                                        '<?= $value_oqqnop->ans_opt_question_id; ?>',
                                        '<?= $value_oqqnop->ans_opt_question_value; ?>'
                                    )"
                                    onclick="radioCheckedOptionQuestion(this,<?= $value_opqn_qn->opt_question_id; ?>,'<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')"
                                    type="radio"
                                    class="required_input radioQuestionOpQuestion_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>"
                                    data-is-option-remark-required="<?= $value_oqqnop->is_option_remark_required; ?>"
                                    data-is-option-remark-mandatory="<?= $value_oqqnop->is_option_remark_mandatory; ?>"
                                    data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>"
                                    name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]"
                                    value="<?= $value_oqqnop->ans_opt_question_name; ?>"
                                    <?= $value_oqqnop->ans_opt_question_name == $optQueAns ? 'checked' : '' ?>
                                    required>
                                <?php
                                if ($radioCount == 0) {
                                ?>
                                    <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please select a value</div>
                                <?php
                                }
                                ?>
                            </div>
                            <div class="col-10 pl-0 ml-4">
                                <label class="" style=""><?= $value_oqqnop->ans_opt_question_name; ?></label>
                            </div>
                        </div>
                    <?php
                        $radioCount++;
                    }
                    ?>
                <?php } 
                else if ($value_opqn_qn->answer_type == "Checkbox") { ?>
                    <?php
                    $optQueAnsCheckbox = explode(",", $optQueAns);
                    ?>
                    <input type="hidden" name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" class="hidden_question_value required_input checkboxQuestionValueOpqn_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" value="<?= $optQueAns; ?>">
                    <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please select a value</div>
                    <?php
                    foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                    ?>
                        <div class="" style="display: block;width: 100%;">
                            <input
                                type="checkbox"
                                value="<?= $value_oqqnop->ans_opt_question_name; ?>"
                                data-ans_opt_question_id="<?= $value_oqqnop->ans_opt_question_id; ?>"
                                data-ans_opt_question_value="<?= $value_oqqnop->ans_opt_question_value; ?>"
                                <?= in_array($value_oqqnop->ans_opt_question_name, $optQueAnsCheckbox) ? 'checked' : '' ?>
                                style="width: 20px; height: 20px;"
                                class="required_input checkboxQuestionOpQuestion_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>"
                                data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>"
                                data-is-option-remark-required="<?= $value_oqqnop->is_option_remark_required; ?>"
                                data-is-option-remark-mandatory="<?= $value_oqqnop->is_option_remark_mandatory; ?>"
                                onclick="checkboxCheckedOptionQuestion(this,<?= $value_opqn_qn->opt_question_id; ?>,'<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')">&nbsp;&nbsp;&nbsp;<strong>
                                <font>
                                    <?= $value_oqqnop->ans_opt_question_name; ?>
                                </font>
                            </strong>
                        </div>
                    <?php
                    }
                    ?>
                <?php } 
                else if ($value_opqn_qn->answer_type == 'Scoring') {
                    // @mitesh@22042024#scoring_in_hidden_question
                ?>
                    <div class="mt-3">
                        <div class="border-top-0">
                            <div class="range_sliderdiv">
                                <input 
                                class="ex5 hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" 
                                data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" 
                                type="text" name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" 
                                data-slider-min="<?= $value_opqn_qn->scoring_min_range; ?>" 
                                data-slider-max="<?= $value_opqn_qn->scoring_max_range; ?>" 
                                data-slider-step="<?= $value_opqn_qn->scoring_step_range; ?>" 
                                data-slider-value="<?= $optQueAns ? $optQueAns : 0 ?>" 
                                id="vrange_slider_<?= $value_opqn_qn->question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                />
                                <div 
                                class="hidden_question_error error_<?= $value_opqn_qn->question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                                >Please select a range</div>
                            </div>
                        </div>
                    </div>
                    <?php
                    if ($optQueAns) {
                    ?>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                callRangeslidervalue("#vrange_slider_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>");
                            });
                        </script>
                    <?php
                    }
                    ?>
                <?php } 
                else if ($value_opqn_qn->answer_type == "Material") { ?>
                    <select
                        class="form-control select2removed hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>"
                        data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>"
                        name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]"
                        id="materialAnswerTypeMainHide<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>"
                        onchange="materialSelected(this,'MainHide','<?= $value_opqn_qn->opt_question_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>'),
                    setHiddenQuestionData(
                            this,
                            'material',
                            <?= $value_opqn_qn->opt_question_id; ?>,
                            '<?= $uniqueSectionCount ?>',
                            '<?= $uniqueQuestionCount ?>'
                            )"
                        style="width: 100%;"
                        required>
                        <option value="">--- Select Answer ---</option>
                        <?php
                        foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                        ?>
                            <option
                                data-ans_opt_question_id="<?= $value_oqqnop->ans_opt_question_id; ?>"
                                data-ans_opt_question_value="<?= $value_oqqnop->ans_opt_question_value; ?>"
                                value="<?= $value_oqqnop->ans_opt_question_name; ?>"
                                data-id="<?= $value_oqqnop->ans_opt_question_id; ?>"
                                <?= $value_oqqnop->ans_opt_question_name == $optQueAns ? 'selected' : '' ?>>
                                <?= $value_oqqnop->ans_opt_question_name; ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                    <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please select a value</div>
                    <div class="materialqtydiv mt-3" id="materialqtyDivMainHide<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>" style="display: none;">
                        <button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'MainHide','<?= $value_opqn_qn->opt_question_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount ?>')">
                            Fetch Quantity
                        </button>
                        <p class="material-qtylabel" id="materialQtyLabelMainHide<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount ?>">
                        </p>
                    </div>
                    <?php if ($value_opqn_qn->is_value) : ?>
                        <div class="mt-2">
                            <input type="text" name="is_value_hideq[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" placeholder="Material Value" value="" class="form-control" required>
                        </div>
                    <?php endif; ?>

                <?php } 
                else if ($value_opqn_qn->answer_type == "Image") {
                    ?>
                    <div class="mt-3">
                        <input is-required="<?= $value_opqn_qn->image_attachment_mandatory == 1 ? (isset($value_opqn_qn->answer_object_hide->answer_type_image_url) && $value_opqn_qn->answer_object_hide->answer_type_image_url ? '0' : '1') : "0"; ?>" type="hidden" name="option_question_answer[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="audit_temp_image_cls" id="audit_temp_image_id_<?= $question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?>" data-class="<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">
                        <div class="hidden_question_error error-<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>">Please upload an image</div>
                        <input accept="image/*" type="file" id="answer_file_<?= $question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?>" class="form-control" onchange="readImageUploadQues(this,'<?= $question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>','<?= $uniqueSectionCount ?>','<?= $uniqueQuestionCount?>','hidden_question');" <?= $value_opqn_qn->image_attachment_mandatory == 1 ? (isset($value_opqn_qn->answer_object_hide->answer_type_image_url) && $value_opqn_qn->answer_object_hide->answer_type_image_url ? '' : 'required') : ""; ?>>
                        <a href="<?= isset($value_opqn_qn->answer_object_hide->answer_type_image_url) ? $value_opqn_qn->answer_object_hide->answer_type_image_url : 'javascript:void(0)' ?>" target="_blank" rel="noopener noreferrer"><img class="mt-3 mb-3" width="100" id="imagepreview_<?= $question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>_<?= $uniqueSectionCount ?>_<?= $uniqueQuestionCount?>" src="<?= isset($value_opqn_qn->answer_object_hide->answer_type_image_url) ? $value_opqn_qn->answer_object_hide->answer_type_image_url : '' ?>" alt="" /></a>
                    </div>
                <?php } ?>

                <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                <div class="mt-3 mb-3 remark-div-<?= $question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?>" style="display: none;">
                    <div class="question-name">
                        
                        <!-- //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory -->
                        <label class="form-label" style="font-size: 13px;"><?=$remarkLabel?></label>
                        <textarea class="required_input form-control " disabled name="hidden_answer_remark[<?= $section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $question_id; ?>][<?= $uniqueQuestionCount; ?>][<?= $value_opqn_qn->opt_question_id; ?>]"><?=$answerRemark?></textarea>
                    </div>
                </div>

            </div>

            <div class="answer-div-<?= $question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>-<?= $uniqueSectionCount ?>-<?= $uniqueQuestionCount ?> submission-edit-hidden-q__children"></div>
        </div>
    <?php endforeach; ?>
</div>
<?php
$this->load->view('form_via_form/webaudit/main/v3/file_upload_js');
?>