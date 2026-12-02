<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'Linked') : ?>
    <?php
    // Get preselected values
    $selected_module_id = $question_data->linked_module_id ?? '';
    $selected_checksheet_id = $question_data->linked_checksheet_id ?? '';
    $selected_question_ids = [];
    if (!empty($question_data->linked_question_id)) {
        $selected_question_ids = explode(',', $question_data->linked_question_id);
    }
    $selected_range_type = $question_data->linked_range_type ?? '';
    ?>
    
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Modules</label>
                    <select placeholder="Select Module" class="form-control m-select2 linked_modules" id="linked_module_<?= $question_data->question_id ?>" name="linked_module_id" style="width: 100%;">
                        <option value="">Select Module</option>
                        <?php foreach ($fvf_modules as $ukey => $mvalue) {
                            $selected = ($selected_module_id == $mvalue->module_id) ? "selected" : "";
                        ?>
                            <option value="<?= $mvalue->module_id; ?>" <?= $selected; ?>><?= $mvalue->module_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Checksheets</label>
                    <select placeholder="Select Checksheet" class="form-control m-select2 linked_checksheets" id="linked_checksheet_<?= $question_data->question_id ?>" name="linked_checksheet_id" style="width: 100%;">
                        <option value="">Select Checksheet</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Questions</label>
                    <select placeholder="Select Question" class="form-control m-select2 linked_questions" id="linked_questions_<?= $question_data->question_id ?>" name="linked_question_id[]" multiple style="width: 100%;">
                        <option value="">Select Questions</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Range</label>
                    <select placeholder="Select Range" class="form-control m-select2 linked_ranges" id="linked_range_<?= $question_data->question_id ?>" name="linked_range_type" style="width: 100%;">
                        <option value="">Select Range</option>
                        <option value="all" <?= $selected_range_type == 'all' ? 'selected' : ''; ?>>All</option>
                        <option value="today" <?= $selected_range_type == 'today' ? 'selected' : ''; ?>>Today's</option>
                        <option value="week" <?= $selected_range_type == 'week' ? 'selected' : ''; ?>>Week</option>
                        <option value="month" <?= $selected_range_type == 'month' ? 'selected' : ''; ?>>Month</option>
                        <option value="latest" <?= $selected_range_type == 'latest' ? 'selected' : ''; ?>>Latest</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6 mt-3">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_sku_reference_field" value="1" <?= ($question_data->is_sku_reference_field == 1) ? "checked" : ''; ?> /> Is SKU reference Question
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    $(document).ready(function() {
        const questionId = "<?= $question_data->question_id ?>";
        const moduleSelect = $(`#linked_module_${questionId}`);
        const checksheetSelect = $(`#linked_checksheet_${questionId}`);
        const questionsSelect = $(`#linked_questions_${questionId}`);
        const rangeSelect = $(`#linked_range_${questionId}`);
        const siteUrl = "<?= site_url() ?>";

        // Function to load checksheets when module changes
        function loadChecksheets(moduleId) {
            if (!moduleId) {
                checksheetSelect.empty().append('<option value="">Select Checksheet</option>');
                checksheetSelect.val('').trigger('change.select2');
                questionsSelect.empty().append('<option value="">Select Questions</option>');
                questionsSelect.val(null).trigger('change.select2');
                return;
            }
            
            $.ajax({
                type: 'GET',
                url: siteUrl + "admin/form_via_form/v3/FormQuestionCreateController/getModuleChecksheets",
                data: {
                    module_id: moduleId
                },
                beforeSend: function() {
                    checksheetSelect.prop('disabled', true);
                    checksheetSelect.empty().append('<option value="">Loading checksheets...</option>');
                    checksheetSelect.trigger('change.select2');
                },
                success: function(response) {
                    checksheetSelect.prop('disabled', false);
                    
                    try {
                        let checksheets;
                        if (typeof response === 'string') {
                            checksheets = JSON.parse(response);
                        } else {
                            checksheets = response;
                        }
                        
                        checksheetSelect.empty().append('<option value="">Select Checksheet</option>');
                        
                        if (checksheets && checksheets.length > 0) {
                            $.each(checksheets, function(key, value) {
                                const option = $('<option>').val(value.fvf_main_form_id).text(value.fvf_main_form_name);
                                
                                // Select if this was previously selected
                                const previouslySelected = "<?= $selected_checksheet_id ?>";
                                if (previouslySelected && previouslySelected == value.fvf_main_form_id) {
                                    option.prop('selected', true);
                                }
                                
                                checksheetSelect.append(option);
                            });
                            
                            checksheetSelect.trigger('change.select2');
                            
                        } else {
                            checksheetSelect.append('<option value="">No checksheets found</option>');
                            checksheetSelect.trigger('change.select2');
                        }
                        
                    } catch (e) {
                        console.error('Error parsing checksheets data:', e);
                        checksheetSelect.empty().append('<option value="">Error loading checksheets</option>');
                        checksheetSelect.trigger('change.select2');
                        showSfStatusPopup({
                            tone: 'warning',
                            badge: 'Checksheet',
                            title: 'Error',
                            text: 'Failed to load checksheets',
                            timer: 2000,
                            showConfirmButton: false,
                            confirmColor: '#ef4444'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    checksheetSelect.prop('disabled', false);
                    checksheetSelect.empty().append('<option value="">Error loading checksheets</option>');
                    checksheetSelect.trigger('change.select2');
                    console.error('AJAX Error:', error);
                    showSfStatusPopup({
                        tone: 'warning',
                        badge: 'Checksheet',
                        title: 'Error',
                        text: 'Failed to load checksheets from server',
                        timer: 2000,
                        showConfirmButton: false,
                        confirmColor: '#ef4444'
                    });
                }
            });
        }
        
        // Function to load questions when checksheet changes
        function loadQuestions(checksheetId) {
            console.log('loadQuestions called with checksheetId:', checksheetId);
            
            if (!checksheetId) {
                questionsSelect.empty().append('<option value="">Select Questions</option>');
                questionsSelect.val(null).trigger('change.select2');
                return;
            }
            
            $.ajax({
                type: 'GET',
                url: siteUrl + "admin/form_via_form/FormViaFormMainQuestionController/getChecksheetQuestions",
                data: {
                    checksheet_id: checksheetId
                },
                beforeSend: function() {
                    questionsSelect.prop('disabled', true);
                    questionsSelect.empty().append('<option value="">Loading questions...</option>');
                    questionsSelect.trigger('change.select2');
                },
                success: function(response) {
                    console.log('Questions AJAX response:', response);
                    questionsSelect.prop('disabled', false);
                    
                    try {
                        let questions;
                        if (typeof response === 'string') {
                            questions = JSON.parse(response);
                        } else {
                            questions = response;
                        }
                        
                        // Populate questions dropdown
                        questionsSelect.empty().append('<option value="">Select Questions</option>');
                        
                        if (questions && questions.length > 0) {
                            $.each(questions, function(key, value) {
                                console.log('Adding question:', value);
                                
                                const questionOption = $('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name);
                                
                                // Select if this was previously selected
                                const previouslySelectedQuestions = <?= json_encode($selected_question_ids) ?>;
                                if (previouslySelectedQuestions && previouslySelectedQuestions.includes(value.fvf_main_field_id)) {
                                    questionOption.prop('selected', true);
                                    console.log('Selected question:', value.fvf_main_field_id);
                                }
                                
                                questionsSelect.append(questionOption);
                            });
                        } else {
                            questionsSelect.append('<option value="">No questions found</option>');
                        }
                        
                        questionsSelect.trigger('change.select2');
                        
                        console.log('Questions select options:', questionsSelect.html());
                        
                    } catch (e) {
                        console.error('Error parsing questions data:', e);
                        questionsSelect.empty().append('<option value="">Error loading questions</option>');
                        questionsSelect.trigger('change.select2');
                        showSfStatusPopup({
                            tone: 'warning',
                            badge: 'Questions',
                            title: 'Error',
                            text: 'Failed to load questions',
                            timer: 2000,
                            showConfirmButton: false,
                            confirmColor: '#ef4444'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Questions AJAX error:', error);
                    questionsSelect.prop('disabled', false);
                    questionsSelect.empty().append('<option value="">Error loading questions</option>');
                    questionsSelect.trigger('change.select2');
                    console.error('AJAX Error:', error);
                    showSfStatusPopup({
                        tone: 'warning',
                        badge: 'Questions',
                        title: 'Error',
                        text: 'Failed to load questions from server',
                        timer: 2000,
                        showConfirmButton: false,
                        confirmColor: '#ef4444'
                    });
                }
            });
        }
        
        // Event handlers
        moduleSelect.on('change', function() {
            const moduleId = $(this).val();
            loadChecksheets(moduleId);
        });
        
        checksheetSelect.on('change', function() {
            const checksheetId = $(this).val();
            loadQuestions(checksheetId);
        });
        
        // Load data on page load
        function loadInitialData() {
            const currentModuleId = `<?=$selected_module_id;?>`;
            const currentChecksheetId = `<?=$selected_checksheet_id;?>`;
            
            console.log('Initial load - Module ID:', currentModuleId, 'Checksheet ID:', currentChecksheetId);
            if (currentModuleId && currentModuleId != 0) {
                // If module is selected, load checksheets first
                loadChecksheets(currentModuleId);
            }
            if (currentChecksheetId && currentChecksheetId != 0) {
                // If no module but checksheet is selected, load questions directly
                loadQuestions(currentChecksheetId);
            }
        }
        
        // Call loadInitialData after a short delay to ensure DOM is ready
        setTimeout(loadInitialData, 100);
        
    });
    </script>
<?php endif; ?>