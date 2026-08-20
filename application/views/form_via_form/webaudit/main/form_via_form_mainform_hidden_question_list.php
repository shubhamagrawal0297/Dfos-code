<div class="hide-questions-div<?= $question_id; ?> hide-questions-div-section<?= $section_id; ?> mt-3 ml-3" id="hidequestiondiv<?= $value_op->fvf_main_field_option_id; ?>">
    <hr>
    <?php foreach ($option_questions as $key_oqqn => $value_opqn_qn) : $numberidqop = $key_oqqn + 1; ?>
        <div class="question-div">

            <input type="hidden" name="opt_question_id[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->opt_question_id; ?>">
            <input type="hidden" name="opt_question_name[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->opt_question_name; ?>">
            <input type="hidden" name="answer_type[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_opqn_qn->answer_type; ?>">

            <div class="question-name">
                <label class="form-label" style="width: 100%;text-align: left;">
                    <strong><?= $numberidqop; ?>:&nbsp;<?= $value_opqn_qn->opt_question_name; ?></strong>
                </label>
            </div>
            <div class="question-ans-options ml-3">
                <?php
                $optQueAns = "";
                if (isset($value_opqn_qn->answer_object_hide) && isset($value_opqn_qn->answer_object_hide->answer)) {
                    $optQueAns = $value_opqn_qn->answer_object_hide->answer;
                }
                ?>
                <?php if ($value_opqn_qn->answer_type == "Textbox") { ?>
                    <input type="text" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input form-control hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" required>
                <?php } ?>

                <?php if ($value_opqn_qn->answer_type == "Number") { ?>
                    <input type="number" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input form-control hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" required>
                <?php } ?>

                <?php if ($value_opqn_qn->answer_type == "Date") {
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
                    <input type="text" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input form-control m_datetimepicker_date hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" data-start-date="<?= $minDate ?>" data-end-date="<?= $maxDate ?>" placeholder="yyyy-mm-dd" readonly required>
                <?php } ?>

                <?php if ($value_opqn_qn->answer_type == "DateTime") { ?>
                    <input type="text" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $optQueAns; ?>" class="required_input  form-control m_datetimepicker_datetime hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" required>
                <?php } ?>
                <?php if ($value_opqn_qn->answer_type == "Dropdown") { ?>
                    <select class="required_input form-control select2removed hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" id="option_question_dropdownAnswer<?= $question_id; ?>_<?=strtotime("now")?>" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" style="width: 100%;" required>
                        <option value="">--- Select Answer ---</option>
                        <?php
                        foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                        ?>
                            <option value="<?= $value_oqqnop->ans_opt_question_name; ?>" <?= $value_oqqnop->ans_opt_question_name == $optQueAns ? 'selected' : '' ?>>
                                <?= $value_oqqnop->ans_opt_question_name; ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                <?php } ?>
                <?php if ($value_opqn_qn->answer_type == "Radio") { ?>
                    <?php
                    foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                    ?>
                        <div class="RadioDiv row">
                            <div class="col-1">
                                <input type="radio" class="required_input hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?= $value_oqqnop->ans_opt_question_name; ?>" <?= $value_oqqnop->ans_opt_question_name == $optQueAns ? 'checked' : '' ?> required>
                            </div>
                            <div class="col-10">
                                <label class="" style=""><?= $value_oqqnop->ans_opt_question_name; ?></label>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                <?php } ?>

                <?php if ($value_opqn_qn->answer_type == "Checkbox") { ?>
                    <?php
                    $optQueAnsCheckbox = explode(",", $optQueAns);
                    ?>
                    <input type="hidden" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" class="required_input checkboxquestionvalueopqn<?= $value_opqn_qn->opt_question_id; ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" value="<?= $optQueAns; ?>">
                    <?php
                    foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                    ?>
                        <div class="" style="display: block;width: 100%;">
                            <input type="checkbox" value="<?= $value_oqqnop->ans_opt_question_name; ?>" <?= in_array($value_oqqnop->ans_opt_question_name, $optQueAnsCheckbox) ? 'checked' : '' ?> style="width: 20px; height: 20px;" class="checkboxquestionopquestion<?= $value_opqn_qn->opt_question_id; ?> hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" onclick="checkboxcheckedoptionquestion(this,<?= $value_opqn_qn->opt_question_id; ?>)">&nbsp;&nbsp;&nbsp;<strong>
                                <font>
                                    <?= $value_oqqnop->ans_opt_question_name; ?>
                                </font>
                            </strong>
                        </div>
                    <?php
                    }
                    ?>
                <?php } ?>

                <?php
                if ($value_opqn_qn->answer_type == 'Scoring') {
                ?>
                    <div class="mt-3">
                        <div class="border-top-0">
                            <div class="range_sliderdiv">
                                <input class="ex5 hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" type="text" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" data-slider-min="<?= $value_opqn_qn->scoring_min_range; ?>" data-slider-max="<?= $value_opqn_qn->scoring_max_range; ?>" data-slider-step="<?= $value_opqn_qn->scoring_step_range; ?>" data-slider-value="" />
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <?php if ($value_opqn_qn->answer_type == "Material") { ?>
                    <select class="form-control select2removed hideanswer<?= $value_opqn_qn->question_id; ?>-<?= $value_opqn_qn->opt_question_id; ?>" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" id="materialAnswerTypeMainHide<?= $value_opqn_qn->opt_question_id; ?>" onchange="materialSelected(this,'MainHide','<?= $value_opqn_qn->opt_question_id; ?>')" style="width: 100%;" required>
                        <option value="">--- Select Answer ---</option>
                        <?php
                        foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
                        ?>
                            <option value="<?= $value_oqqnop->ans_opt_question_name; ?>" data-id="<?= $value_oqqnop->ans_opt_question_id; ?>">
                                <?= $value_oqqnop->ans_opt_question_name; ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                    <div class="materialqtydiv mt-3" id="materialqtyDivMainHide<?= $value_opqn_qn->opt_question_id; ?>" style="display: none;">
                        <button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'MainHide','<?= $value_opqn_qn->opt_question_id; ?>')">Fetch
                            Quantity</button>
                        <p class="material-qtylabel" id="materialQtyLabelMainHide<?= $value_opqn_qn->opt_question_id; ?>">
                        </p>
                    </div>
                    <?php if ($value_opqn_qn->is_value) : ?>
                        <div class="mt-2">
                            <input type="text" name="is_value_hideq[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" placeholder="Material Value" value="" class="form-control" required>
                        </div>
                    <?php endif; ?>

                <?php } ?>

                <?php if ($value_opqn_qn->answer_type == "Image") { ?>
                    <div class="mt-3 ml-3">
                        <input type="hidden" name="option_question_answer[<?= $section_id; ?>][0-<?=$uniqueSectionCount?>][<?= $question_id; ?>][<?= $value_opqn_qn->opt_question_id; ?>]" value="<?=$optQueAns;?>" class="audit_temp_image_cls" id="audit_temp_image_id<?= $question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>">
                        <input type="file" id="answer_file<?= $question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>" class="form-control" onchange="readImageUploadQues(this,'<?= $question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>');" <?= $value_opqn_qn->image_attachment_mandatory ? (isset($value_opqn_qn->answer_object_hide->answer_type_image_url) && $value_opqn_qn->answer_object_hide->answer_type_image_url ?'':'required' ) : ""; ?>>
                        <a href="<?=isset($value_opqn_qn->answer_object_hide->answer_type_image_url) ? $value_opqn_qn->answer_object_hide->answer_type_image_url :'javascript:void(0)'?>" target="_blank" rel="noopener noreferrer"><img class="mt-3 mb-3" width="100" id="imagepreview<?= $question_id; ?>_<?= $value_opqn_qn->opt_question_id; ?>" src="<?=isset($value_opqn_qn->answer_object_hide->answer_type_image_url) ? $value_opqn_qn->answer_object_hide->answer_type_image_url :''?>" alt=""/></a>
                    </div>
                <?php } ?>

            </div>
        </div>
    <?php endforeach; ?>
</div>