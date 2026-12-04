<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'Number') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Min Number</label>
                    <input class="form-control m-input number_min_range" type="number" placeholder="Enter Min Number" name="number_min_range" value="<?= $question_data->number_min_range; ?>" step="0.0001">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Max Number</label>
                    <input class="form-control m-input number_max_range" type="number" placeholder="Enter Max Number" name="number_max_range" value="<?= $question_data->number_max_range; ?>" step="0.0001">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" value="1" name="is_remark_outrange" <?= ($question_data->is_remark_outrange == 1) ? "checked" : ''; ?> /> Is Remark Mandatory of Outrange
                            <span></span>
                        </label>

                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" value="1" name="is_outrange_nc_enabled" <?= ($question_data->is_outrange_nc_enabled == 1) ? "checked" : ''; ?> /> Is Outrange NC enabled
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'Scoring') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Min Score<span id="alert">*</span></label>
                    <input class="form-control m-input" type="number" placeholder="Enter Min Score" name="scoring_min_range" value="<?= $question_data->scoring_min_range; ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Max Score<span id="alert">*</span></label>
                    <input class="form-control m-input" type="number" placeholder="Enter Max Score" name="scoring_max_range" value="<?= $question_data->scoring_max_range; ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Step Range<span id="alert">*</span></label>
                    <input class="form-control m-input" type="number" placeholder="Enter Step Range" name="scoring_step_range" value="<?= $question_data->scoring_step_range; ?>">
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'Bluetooth') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Bluetooth Min Value</label>
                    <input class="form-control m-input bluetooth_min_range" type="number" placeholder="Enter Min Value" name="bluetooth_min_range" value="<?= $question_data->number_min_range; ?>" step="0.0001">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Bluetooth Max Value</label>
                    <input class="form-control m-input bluetooth_max_range" type="number" placeholder="Enter Max Value" name="bluetooth_max_range" value="<?= $question_data->number_max_range; ?>" step="0.0001">
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'Date') : ?>
    <div class="p-4">
        <!-- Note Section -->
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <strong>Note:</strong> Add value 1 to consider current day</strong>
        </div>
        
        <!-- Days Selection Controls -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label class="form-label mb-2 fw-bold">Past Days (Before Today)</label>
                    <div class="input-group input-group-lg">
                        <button type="button" class="btn btn-outline-secondary btn-pastDays-minus d-flex justify-content-center align-items-center" style="width: 50px;">
                            <i class="fa fa-minus" aria-hidden="true"></i>
                        </button>
                        <input class="form-control text-center pastDays_<?= $question_data->fvf_main_field_id ?> daysCount number-only-input past-day-input" 
                            type="text" 
                            placeholder="Enter Past Days" 
                            name="past_days" 
                            id="pastDaysCount_<?= $question_data->fvf_main_field_id ?>" 
                            data-question="<?= $question_data->fvf_main_field_id ?>"  
                            value="<?= $question_data->past_days ?>" 
                            min="0" 
                            max="365" />
                        <button type="button" class="btn btn-outline-secondary btn-pastDays-plus d-flex justify-content-center align-items-center" style="width: 50px;">
                            <i class="fa fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                    <small class="form-text text-muted mt-1 d-block">Maximum selectable days in the past</small>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label class="form-label mb-2 fw-bold">Future Days (After Today)</label>
                    <div class="input-group input-group-lg">
                        <button type="button" class="btn btn-outline-secondary btn-futureDays-minus d-flex justify-content-center align-items-center" style="width: 50px;">
                            <i class="fa fa-minus" aria-hidden="true"></i>
                        </button>
                        <input type="text" 
                            class="form-control text-center futureDays_<?= $question_data->fvf_main_field_id ?> daysCount number-only-input" 
                            id="hidden_future_days_value" 
                            name="future_days"  
                            value="<?= $question_data->future_days ?>" 
                            placeholder="Enter Future Days"
                            min="0" 
                            max="365" />
                        <button type="button" class="btn btn-outline-secondary btn-futureDays-plus d-flex justify-content-center align-items-center" style="width: 50px;">
                            <i class="fa fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                    <small class="form-text text-muted mt-1 d-block">Maximum selectable days in the future</small>
                </div>
            </div>
        </div>
        
        <!-- Info Card -->
        <div class="card mt-1 border-info">
            <div class="card-body bg-light">
                <h6 class="card-title text-info"><i class="fa fa-info-circle me-2"></i>&nbsp;How it works</h6>
                <ul class="mb-0">
                    <li>Set <strong>Past Days</strong> to allow selection of dates before today</li>
                    <li>Set <strong>Future Days</strong> to allow selection of dates after today</li>
                    <li>Value <code>1</code> means "today" is included in the range</li>
                    <li>Value <code>0</code> means no restriction in that direction</li>
                    <li>Maximum allowed value is 365 days (1 year)</li>
                </ul>
            </div>
        </div>
    </div>

    <style>
    /* Custom CSS for Date Controls */
    .input-group-lg > .form-control {
        height: 50px;
        font-size: 1.1rem;
        font-weight: 500;
    }
    .input-group-lg > .btn {
        height: 50px;
        border-color: #ced4da;
        color: #000000;
    }
    .input-group-lg > .btn:hover {
        background-color: #f8f9fa;
        border-color: #6c757d;
    }
    .input-group-lg > .btn:active {
        background-color: #e9ecef;
        transform: scale(0.98);
    }
    .form-control:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    .daysCount {
        font-weight: 600;
        color: #2c3e50;
    }
    .number-only-input {
        -moz-appearance: textfield;
    }
    .number-only-input::-webkit-outer-spin-button,
    .number-only-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    /* Animation for value change */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .value-changed {
        animation: pulse 0.3s ease-in-out;
        background-color: #e8f4fd !important;
    }
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .input-group-lg > .form-control,
        .input-group-lg > .btn {
            height: 45px;
        }
        
        .input-group-lg > .btn {
            width: 45px !important;
        }
    }
    </style>

    <script>
    $(document).ready(function() {
        const questionId = "<?= $question_data->fvf_main_field_id ?>";
        const pastDaysInput = $(`#pastDaysCount_${questionId}`);
        const futureDaysInput = $(`#hidden_future_days_value`);
        
        // Initialize inputs with default value if empty
        if (!pastDaysInput.val().trim()) pastDaysInput.val('0');
        if (!futureDaysInput.val().trim()) futureDaysInput.val('0');
        
        // Function to validate and update input value
        function updateValue(input, change) {
            let currentValue = parseInt(input.val()) || 0;
            let newValue = currentValue + change;
            
            // Validate range (0 to 365)
            if (newValue < 0) newValue = 0;
            if (newValue > 365) {
                newValue = 365;
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'Days',
                    title: 'Maximum 365 days allowed',
                    text: 'Maximum 365 days allowed',
                    confirmText: 'OK',
                    confirmColor: '#f59e0b'
                });
            }
            
            // Update value with animation
            input.val(newValue);
            input.addClass('value-changed');
            setTimeout(() => input.removeClass('value-changed'), 300);
        }

        // Past Days Controls
        $(`.btn-pastDays-minus`).on('click', function() {
            updateValue(pastDaysInput, -1);
        });
        
        $(`.btn-pastDays-plus`).on('click', function() {
            updateValue(pastDaysInput, 1);
        });
        
        // Future Days Controls
        $(`.btn-futureDays-minus`).on('click', function() {
            updateValue(futureDaysInput, -1);
        });
        
        $(`.btn-futureDays-plus`).on('click', function() {
            updateValue(futureDaysInput, 1);
        });
        
        // Input validation
        $('.daysCount').on('input', function() {
            let value = $(this).val();
            // Remove non-numeric characters
            value = value.replace(/[^\d]/g, '');
            // Validate range
            if (value !== '') {
                let numValue = parseInt(value);
                if (numValue < 0) numValue = 0;
                if (numValue > 365) {
                    numValue = 365;
                    showSfStatusPopup({
                    tone: 'warning',
                    badge: 'Days',
                    title: 'Maximum 365 days allowed',
                    text: 'Maximum 365 days allowed',
                    confirmText: 'OK',
                    confirmColor: '#f59e0b'
                });
                }
                value = numValue.toString();
            }
            $(this).val(value);
        });
        
        // Allow only numbers
        $('.number-only-input').on('keypress', function(e) {
            const charCode = e.which ? e.which : e.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                e.preventDefault();
                return false;
            }
            return true;
        });
        
        // Add keyboard shortcuts
        $(document).on('keydown', function(e) {
            const activeInput = $('.daysCount:focus');
            if (activeInput.length) {
                if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    updateValue(activeInput, 1);
                } else if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    updateValue(activeInput, -1);
                }
            }
        });
    });
    </script>
<?php endif; ?>
<?php if ($answer_type == 'MultipleImage' || $answer_type == 'Attachment') : ?>
    <?php
    // Determine field values based on answer type
    $upload_limit = '';
    $is_mandatory_required = false;
    
    if ($answer_type == 'MultipleImage') {
        $upload_limit = $question_data->multi_imageupload_limit;
        $is_mandatory_required = $question_data->is_multiimage_mandatory_required;
    } elseif ($answer_type == 'Attachment') {
        $upload_limit = $question_data->attachment_upload_limit;
        $is_mandatory_required = $question_data->is_attachment_mandatory_required;
    }
    
    // Set default value if empty
    if (empty($upload_limit) || $upload_limit < 1) {
        $upload_limit = 1;
    }
    ?>
    
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group mb-3">
                    <label class="form-label fw-bold">Number of files required</label>
                    <input class="form-control m-input multi_imageupload_limit_hidden" 
                           name="multi_imageupload_limit_hidden" 
                           type="hidden" 
                           value="<?= $upload_limit ?>">

                    <div class="d-flex align-items-center mt-2">
                        <button type="button" 
                                class="btn btn-outline-secondary btn-minus-<?= $question_data->fvf_main_field_id ?> d-flex align-items-center justify-content-center me-2" 
                                data-question="<?= $question_data->fvf_main_field_id ?>"
                                style="width: 45px; height: 45px; color:#000;">
                            <i class="fa fa-minus"></i>
                        </button>
                        
                        <input class="form-control text-center multi_imageupload_limit" 
                               name="multi_imageupload_limit" 
                               type="text" 
                               value="<?= $upload_limit ?>" 
                               placeholder="Enter number"
                               min="1" 
                               max="20"
                               id="fileCount_<?= $question_data->fvf_main_field_id ?>"
                               style="width: 120px; height: 45px;">
                        
                        <button type="button" 
                                class="btn btn-outline-secondary btn-plus-<?= $question_data->fvf_main_field_id ?> d-flex align-items-center justify-content-center ms-2" 
                                data-question="<?= $question_data->fvf_main_field_id ?>"
                                style="width: 45px; height: 45px; color:#000;">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12 mt-3">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="hidden" 
                                   class="is_multiimage_mandatory_required_hidden-<?= $question_data->fvf_main_field_id ?>" 
                                   name="is_multiimage_mandatory_required_hidden" 
                                   value="<?= $is_mandatory_required ? "1" : '0'; ?>">
                            
                            <input type="checkbox" 
                                   name="is_multiimage_mandatory_required" 
                                   data-key="<?= $question_data->fvf_main_field_id ?>" 
                                   value="1" 
                                   class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" 
                                   <?= ($is_mandatory_required) ? "checked" : ''; ?> /> 
                            
                            Is Mandatory Required
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    /* Upload Styles */
    .multi_imageupload_limit {
        font-weight: 600;
        font-size: 1.1rem;
        color: #2c3e50;
    }

    .btn-outline-secondary {
        border-color: #ced4da;
    }

    .btn-outline-secondary:hover:not(:disabled) {
        background-color: #f8f9fa;
        border-color: #6c757d;
    }

    .btn-outline-secondary:active:not(:disabled) {
        background-color: #e9ecef;
        transform: scale(0.98);
    }

    .btn-outline-secondary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Number Input Styling */
    .multi_imageupload_limit {
        -moz-appearance: textfield;
    }

    .multi_imageupload_limit::-webkit-outer-spin-button,
    .multi_imageupload_limit::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Animation for count change */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .count-changing {
        animation: pulse 0.3s ease-in-out;
        background-color: #e8f4fd !important;
    }
    </style>

    <script>
    $(document).ready(function() {
        const fieldId = "<?= $question_data->fvf_main_field_id ?>";
        const answerType = "<?= $answer_type ?>";
        
        const countInput = $(`#fileCount_${fieldId}`);
        const minusBtn = $(`.btn-minus-${fieldId}`);
        const plusBtn = $(`.btn-plus-${fieldId}`);
        const mandatoryCheckbox = $(`.is_multiimage_mandatory_required[data-key="${fieldId}"]`);
        const hiddenMandatory = $(`.is_multiimage_mandatory_required_hidden-${fieldId}`);
        const hiddenCount = $(`.multi_imageupload_limit_hidden[name="multi_imageupload_limit_hidden"]`);
        
        // Initialize input value
        if (!countInput.val().trim() || parseInt(countInput.val()) < 1) {
            countInput.val('1');
            hiddenCount.val('1');
        }
        
        // Function to update count with validation
        function updateFileCount(change) {
            let currentValue = parseInt(countInput.val()) || 1;
            let newValue = currentValue + change;
            const fileType = answerType === 'MultipleImage' ? 'image' : 'file';
            
            // Validate range (1 to 20)
            if (newValue < 1) {
                newValue = 1;
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'Limit',
                    title: 'Minimum Limit',
                    text: 'Minimum 1 ' + fileType + ' required',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else if (newValue > 20) {
                newValue = 20;
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'Limit',
                    title: 'Maximum Limit',
                    text: 'Maximum 20 ' + fileType + 's allowed',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
            
            // Update values
            countInput.val(newValue);
            hiddenCount.val(newValue);
            
            // Animate the change
            countInput.addClass('count-changing');
            setTimeout(() => countInput.removeClass('count-changing'), 300);
        }
        
        // Minus button click
        minusBtn.on('click', function() {
            updateFileCount(-1);
        });
        
        // Plus button click
        plusBtn.on('click', function() {
            updateFileCount(1);
        });
        
        // Input change validation
        countInput.on('input', function() {
            let value = $(this).val();
            const fileType = answerType === 'MultipleImage' ? 'image' : 'file';
            
            // Remove non-numeric characters
            value = value.replace(/[^\d]/g, '');
            
            // Validate range
            if (value !== '') {
                let numValue = parseInt(value);
                if (numValue < 1) {
                    numValue = 1;
                    showSfStatusPopup({
                        tone: 'warning',
                        badge: 'Limit',
                        title: 'Minimum Limit',
                        text: 'Minimum 1 ' + fileType + ' required',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else if (numValue > 20) {
                    numValue = 20;
                    showSfStatusPopup({
                        tone: 'warning',
                        badge: 'Limit',
                        title: 'Maximum Limit',
                        text: 'Maximum 20 ' + fileType + 's allowed',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
                value = numValue.toString();
            } else {
                value = '1';
            }
            
            $(this).val(value);
            hiddenCount.val(value);
        });
        
        // Only allow numbers
        countInput.on('keypress', function(e) {
            const charCode = e.which ? e.which : e.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                e.preventDefault();
                return false;
            }
            return true;
        });
        
        // Keyboard shortcuts
        $(document).on('keydown', function(e) {
            if (countInput.is(':focus')) {
                if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    updateFileCount(1);
                } else if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    updateFileCount(-1);
                }
            }
        });
        
        // Add input focus effect
        countInput.on('focus', function() {
            $(this).select();
        });
    });
    </script>
<?php endif; ?>
<!-- @bhavesh@06022026#FutureTimeSelection -->
<?php if ($answer_type == 'Time') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12 mt-3">
                <div class="form-group d-flex mb-0">
                    <div class="m-switch m-switch--outline m-switch--warning">
                        <label>
                            <input type="checkbox" 
                                   name="futureTime_selected" 
                                   value="1" 
                                   <?= (isset($question_data) && $question_data->is_future_time == 1) ? "checked" : ''; ?> />
                                    
                            <span></span>
                        </label>
                    </div>
                    <span class="switch-label ml-3 mt-1">Allow Future Time Selection</span>
                </div>
                <small class="form-text text-muted">
                    <i class="fa fa-info-circle me-1"></i>
                    Selecting this option will allow users to select future time values in the time picker.
                </small>
            </div>
        </div>
    </div>
<?php endif; ?>
<!-- @bhavesh@06022026#FutureTimeSelection End -->