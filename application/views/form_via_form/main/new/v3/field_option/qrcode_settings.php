<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'QrCode') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                        <div class="m-radio-inline mt-4">
                        <label class="m-radio">
                            <input type="radio" name="qrcode_type" value="" <?= ($question_data->qrcode_type == '') ? "checked" : ''; ?> /> None
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="qrcode_type" value="resource" <?= ($question_data->qrcode_type == 'resource') ? "checked" : ''; ?> /> Resource/Machine
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="qrcode_type" value="model" <?= ($question_data->qrcode_type == 'model') ? "checked" : ''; ?> /> Model
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="qrcode_type" value="material" <?= ($question_data->qrcode_type == 'material') ? "checked" : ''; ?> /> Material
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_view_info_button" value="1" <?= ($is_view_info_button == 1) ? "checked" : ''; ?> /> Enable View-info button
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'QrBarCode') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_qrcode_answer" value="1" <?= ($question_data->is_qrcode_answer == 1) ? "checked" : ''; ?> /> Is Qrcode Answer
                            <span></span>
                        </label>
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_qrcode_showalert" value="1" <?= ($question_data->is_qrcode_showalert == 1) ? "checked" : ''; ?> /> Is Qrcode Alert
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Checksheet</label>
                    <select placeholder="Select Module" class="form-control m-select2 qr_linked_checksheets" id="qr_linked_checksheet_id_<?= $question_data->question_id ?>" name="qr_linked_checksheet_id" style="width: 100%;">
                        <option value="">Select Checksheet</option>
                        <?php foreach ($qr_checklist as $ukey => $mvalue) {
                            $selected = ($question_data->qr_linked_checksheet_id == $mvalue->fvf_main_form_id) ? "selected" : "";
                        ?>
                            <option value="<?= $mvalue->fvf_main_form_id; ?>" <?= $selected; ?>><?= $mvalue->fvf_main_form_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Questions</label>
                    <select class="form-control m-select2 qr_linked_questions" id="qr_linked_question_id_<?= $question_data->question_id ?>" name="qr_linked_question_id" style="width: 100%;">
                        <option value="">Select Question</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    $(document).ready(function() {
        const questionId = "<?= $question_data->question_id ?>";
        const checksheetSelect = $(`#qr_linked_checksheet_id_${questionId}`);
        const questionSelect = $(`#qr_linked_question_id_${questionId}`);
        
        // Function to load questions when checksheet changes
        function loadQuestions(checksheetId) {
            if (!checksheetId) {
                questionSelect.empty().append('<option value="">---Select Question---</option>');
                questionSelect.trigger('change');
                return;
            }
            $.ajax({
                type: 'GET',
                url: site_url + "admin/form_via_form/v3/FormQuestionCreateController/getChecksheetQuestions",
                data: {
                    checksheet_id: checksheetId
                },
                success: function(data) {
                    try {
                        const questions = JSON.parse(data);
                        questionSelect.empty().append('<option value="">Select Question</option>');
                        
                        if (questions && questions.length > 0) {
                            $.each(questions, function(key, value) {
                                const option = $('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name);
                                
                                // Select if this was previously selected
                                const previouslySelected = "<?= $question_data->qr_linked_question_id ?>";
                                if (previouslySelected && previouslySelected == value.fvf_main_field_id) {
                                    option.prop('selected', true);
                                }
                                
                                questionSelect.append(option);
                            });
                        }
                        
                        questionSelect.trigger('change');
                    } catch (e) {
                        console.error('Error parsing questions data:', e);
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
        
        // Event handler for checksheet change
        checksheetSelect.on('change', function() {
            const checksheetId = $(this).val();
            loadQuestions(checksheetId);
        });
        
        // Load questions if checksheet is already selected on page load
        const currentChecksheetId = checksheetSelect.val();
        if (currentChecksheetId) {
            loadQuestions(currentChecksheetId);
        }

    });
    </script>
<?php endif; ?>
<?php if ($answer_type == 'SpecialBarcode') : ?>
    <?php
    // Get preselected values
    $selected_module_id = $question_data->special_barcode_module_id ?? '';
    $selected_checksheet_id = $question_data->special_barcode_checksheet_id ?? '';
    $selected_question_id = $question_data->special_barcode_question_id ?? '';
    
    // Get selected parameters array
    $selected_parameters = [];
    if (!empty($question_data->special_barcode_parameters)) {
        $selected_parameters = explode(',', $question_data->special_barcode_parameters);
    }
    ?>
    
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Modules</label>
                    <select placeholder="Select Module" class="form-control m-select2 special_barcode_modules" id="special_barcode_module_<?= $question_data->question_id ?>" name="special_barcode_module_id" style="width: 100%;">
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
                    <select placeholder="Select Checksheet" class="form-control m-select2 special_barcode_checksheets" id="special_barcode_checksheet_<?= $question_data->question_id ?>" name="special_barcode_checksheet_id" style="width: 100%;">
                        <option value="">Select Checksheet</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Questions</label>
                    <select placeholder="Select Question" class="form-control m-select2 special_barcode_questions" id="special_barcode_question_<?= $question_data->question_id ?>" name="special_barcode_question_id" style="width: 100%;">
                        <option value="">Select Question</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Parameters</label>
                    <select placeholder="Select Parameter" class="form-control m-select2 special_barcode_parameters" id="special_barcode_parameters_<?= $question_data->question_id ?>" name="special_barcode_parameters[]" multiple style="width: 100%;">
                        <option value="">Select Parameters</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    $(document).ready(function() {
        const questionId = "<?= $question_data->question_id ?>";
        const moduleSelect = $(`#special_barcode_module_${questionId}`);
        const checksheetSelect = $(`#special_barcode_checksheet_${questionId}`);
        const questionSelect = $(`#special_barcode_question_${questionId}`);
        const parametersSelect = $(`#special_barcode_parameters_${questionId}`);
        const siteUrl = "<?= site_url() ?>";
        
        // Store loaded questions for reuse in parameters dropdown
        let loadedQuestions = [];
        
        // Function to load checksheets when module changes
        function loadChecksheets(moduleId) {
            if (!moduleId) {
                checksheetSelect.empty().append('<option value="">Select Checksheet</option>');
                checksheetSelect.val('').trigger('change');
                questionSelect.empty().append('<option value="">Select Question</option>');
                questionSelect.val('').trigger('change');
                parametersSelect.empty().append('<option value="">Select Parameters</option>');
                parametersSelect.val(null).trigger('change');
                loadedQuestions = [];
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
                            
                            // AFTER populating checksheets, trigger change event to load questions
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
                questionSelect.empty().append('<option value="">Select Question</option>');
                parametersSelect.empty();
                loadedQuestions = [];
                return;
            }
            
            $.ajax({
                type: 'GET',
                url: siteUrl + "admin/form_via_form/v3/FormQuestionCreateController/getChecksheetQuestions",
                data: {
                    checksheet_id: checksheetId
                },
                beforeSend: function() {
                    questionSelect.prop('disabled', true);
                    parametersSelect.prop('disabled', true);
                    questionSelect.empty().append('<option value="">Loading questions...</option>');
                    parametersSelect.empty().append('<option value="">Loading parameters...</option>');
                },
                success: function(response) {
                    console.log('Questions AJAX response:', response);
                    questionSelect.prop('disabled', false);
                    parametersSelect.prop('disabled', false);
                    
                    try {
                        let questions;
                        if (typeof response === 'string') {
                            questions = JSON.parse(response);
                        } else {
                            questions = response;
                        }
                        
                        console.log('Parsed questions:', questions);
                        
                        // Store questions for reuse
                        loadedQuestions = questions || [];
                        
                        // Populate question dropdown
                        questionSelect.empty().append('<option value="">Select Question</option>');
                        
                        // Populate parameters dropdown with same questions
                        parametersSelect.empty();
                        
                        if (loadedQuestions.length > 0) {
                            $.each(loadedQuestions, function(key, value) {
                                console.log('Adding question:', value);
                                
                                // Add to question dropdown
                                const questionOption = $('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name);
                                
                                // Select if this was previously selected as main question
                                const previouslySelectedQuestion = "<?= $selected_question_id ?>";
                                if (previouslySelectedQuestion && previouslySelectedQuestion == value.fvf_main_field_id) {
                                    questionOption.prop('selected', true);
                                    console.log('Selected question:', value.fvf_main_field_id);
                                }
                                
                                questionSelect.append(questionOption);
                                
                                // Add to parameters dropdown
                                const parameterOption = $('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name);
                                
                                // Select if this was previously selected as parameter
                                const previouslySelectedParameters = <?= json_encode($selected_parameters) ?>;
                                if (previouslySelectedParameters && previouslySelectedParameters.includes(value.fvf_main_field_id)) {
                                    parameterOption.prop('selected', true);
                                    console.log('Selected parameter:', value.fvf_main_field_id);
                                }
                                
                                parametersSelect.append(parameterOption);
                            });
                        } else {
                            questionSelect.append('<option value="">No questions found</option>');
                            parametersSelect.append('<option value="">No parameters found</option>');
                        }
                        
                        questionSelect.trigger('change.select2');
                        parametersSelect.trigger('change.select2');
                        
                        console.log('Question select options:', questionSelect.html());
                        console.log('Parameters select options:', parametersSelect.html());
                        
                    } catch (e) {
                        console.error('Error parsing questions data:', e);
                        questionSelect.empty().append('<option value="">Error loading questions</option>');
                        parametersSelect.empty().append('<option value="">Error loading parameters</option>');
                        questionSelect.trigger('change.select2');
                        parametersSelect.trigger('change.select2');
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
                    questionSelect.prop('disabled', false);
                    parametersSelect.prop('disabled', false);
                    questionSelect.empty().append('<option value="">Error loading questions</option>');
                    parametersSelect.empty().append('<option value="">Error loading parameters</option>');
                    questionSelect.trigger('change.select2');
                    parametersSelect.trigger('change.select2');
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
            
            if (currentModuleId) {
                // If module is selected, load checksheets first
                loadChecksheets(currentModuleId);
            }
            if (currentChecksheetId) {
                // If no module but checksheet is selected, load questions directly
                loadQuestions(currentChecksheetId);
            }
        }
        
        // Call loadInitialData after a short delay to ensure DOM is ready
        setTimeout(loadInitialData, 100);
    });
    </script>
<?php endif; ?>