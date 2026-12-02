<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'Api') : ?>
    <?php
    // Get preselected values
    $api_url = $question_data->api_url ?? '';
    $api_view_type = $question_data->api_view_type ?? 1;
    $api_param_name = $question_data->api_param_name ?? '';
    $api_parameters = [];
    if (!empty($question_data->api_parameters)) {
        $api_parameters = explode(',', $question_data->api_parameters);
    }
    $drilldown_exclude_same_option = $question_data->drilldown_exclude_same_option ?? 0;
    $allow_multiple_select = $question_data->allow_multiple_select ?? 0;
    ?>
    
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label fw-bold">Api URL <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input class="form-control m-input" type="text" 
                               placeholder="Enter API URL" 
                               name="api_url" 
                               id="api_url_<?= $question_data->question_id ?>"
                               value="<?= htmlspecialchars($api_url, ENT_QUOTES, 'UTF-8'); ?>" 
                               required>
                        <button type="button" class="btn btn-success" id="fetchApiBtn_<?= $question_data->question_id ?>">
                            <i class="fa fa-cloud-download-alt me-1"></i> Fetch Data
                        </button>
                    </div>
                    <small class="form-text text-muted">Enter a valid API endpoint that returns JSON data</small>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label fw-bold mb-2">API View Type</label>
                    <div class="m-radio-inline">
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="api_view_type" value="1" <?= $api_view_type == 1 ? 'checked' : ''; ?> />
                            Dropdown
                            <span></span>
                        </label>
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="api_view_type" value="2" <?= $api_view_type == 2 ? 'checked' : ''; ?> />
                            Qrcode
                            <span></span>
                        </label>
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="api_view_type" value="3" <?= $api_view_type == 3 ? 'checked' : ''; ?> />
                            Barcode
                            <span></span>
                        </label>
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="api_view_type" value="4" <?= $api_view_type == 4 ? 'checked' : ''; ?> />
                            Textbox
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Parameter <span class="text-danger">*</span></label>
                    <select class="form-control m-select2" 
                            name="api_param_name" 
                            id="api_param_name_<?= $question_data->question_id ?>" 
                            style="width: 100%;">
                        <?php if ($api_param_name): ?>
                            <option value="<?= $api_param_name ?>" selected><?= $api_param_name ?></option>
                        <?php else: ?>
                            <option value="">Select Parameter</option>
                        <?php endif; ?>
                    </select>
                    <small class="form-text text-muted">Main field to display from API response</small>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label fw-bold">Additional Parameters</label>
                    <select class="form-control m-select2" 
                            name="api_parameters[]" 
                            id="api_parameters_<?= $question_data->question_id ?>" 
                            style="width: 100%;" 
                            multiple>
                        <?php if (!empty($api_parameters)): ?>
                            <?php foreach ($api_parameters as $param): ?>
                                <option value="<?= $param ?>" selected><?= $param ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small class="form-text text-muted">Additional fields to fetch from API response</small>
                </div>
            </div>
            
            <div class="col-md-12 mt-3">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" 
                                   name="api_exclude_same_option" 
                                   value="1" 
                                   id="drilldown_exclude_<?= $question_data->question_id ?>"
                                   <?= $drilldown_exclude_same_option == 1 ? "checked" : ''; ?> />
                            Exclude Same Option Selection (In Repeat Section)
                            <span></span>
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        <i class="fa fa-info-circle me-1"></i>
                        In case of repeat section, exclude all those values which were selected in another section(s)
                    </small>
                </div>
            </div>

            <!-- //@mitesh@03022026#ApiMultipleSelect -->
            <div class="col-md-12 mt-3">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" 
                                   name="allow_multiple_select" 
                                   value="1" 
                                   id="allow_multiple_select_<?= $question_data->question_id ?>"
                                   <?= $allow_multiple_select == 1 ? "checked" : ''; ?> />
                                Allow Multiple Selection
                            <span></span>
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        <i class="fa fa-info-circle me-1"></i>
                        By allowing this flag, Drilldown will not work
                    </small>
                </div>
            </div>
            <!-- //end@mitesh@03022026#ApiMultipleSelect -->
            
            <!-- API Response Preview -->
            <div class="col-md-12 mt-4">
                <div class="card border-info">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fa fa-eye me-2"></i>API Response Preview</h6>
                    </div>
                    <div class="card-body">
                        <div id="apiPreview_<?= $question_data->question_id ?>" class="api-preview">
                            <p class="text-muted mb-0">No data fetched yet. Click "Fetch Data" to preview API response.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    .api-preview {
        max-height: 200px;
        overflow-y: auto;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 10px;
        font-family: monospace;
        font-size: 12px;
    }
    
    .api-preview pre {
        margin: 0;
        white-space: pre-wrap;
        word-break: break-word;
    }
    
    .btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    </style>
    
    <script>
    $(document).ready(function() {
        const questionId = "<?= $question_data->question_id ?>";
        const apiUrlInput = $(`#api_url_${questionId}`);
        const fetchBtn = $(`#fetchApiBtn_${questionId}`);
        const paramNameSelect = $(`#api_param_name_${questionId}`);
        const parametersSelect = $(`#api_parameters_${questionId}`);
        const apiPreview = $(`#apiPreview_${questionId}`);
        const drilldownCheckbox = $(`#drilldown_exclude_${questionId}`);
        
        // Initialize Select2
        paramNameSelect.select2({
            placeholder: "Select Parameter",
            allowClear: true,
            width: '100%'
        });
        
        parametersSelect.select2({
            placeholder: "Select Additional Parameters",
            allowClear: true,
            width: '100%',
            closeOnSelect: false
        });
        
        // Function to fetch API data
        function fetchApiData() {
            let apiUrl = apiUrlInput.val().trim();
            
            if (!apiUrl) {
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'API',
                    title: 'API URL Required',
                    text: 'Please enter an API URL first',
                    timer: 2000,
                    showConfirmButton: false
                });
                apiUrlInput.focus();
                return;
            }
            
            // Validate URL format
            if (!isValidUrl(apiUrl)) {
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'API',
                    title: 'Invalid URL',
                    text: 'Please enter a valid URL (e.g., https://api.example.com/data)',
                    timer: 2500,
                    showConfirmButton: false,
                    confirmColor: '#ef4444'
                });
                return;
            }

            //Append user_id and Authorization token to the API URL
            const separator = apiUrl.includes('?') ? '&' : '?';
            apiUrl = apiUrl + separator + 'user_id=' + '<?= $user_id; ?>' + '&token=' + '<?= $token; ?>' + '&url=' + '<?= site_url(); ?>';
            
            // Show loading state
            fetchBtn.prop('disabled', true);
            fetchBtn.html('<i class="fa fa-spinner fa-spin me-1"></i> Fetching...');
            apiPreview.html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-2x text-info"></i><p class="mt-2">Fetching API data...</p></div>');
            
            $.ajax({
                type: 'GET',
                url: apiUrl,
                dataType: 'json',
                timeout: 10000, // 10 seconds timeout
                //@kiran@03112026#apiHeader - pass login method and platform type on Fetch Data
                headers: {
                    "X-Login-Method": "<?= $this->session->userdata('is_sociallogin') ? 1 : 0 ?>",
                    "X-Platform-Type": "1"
                },
                beforeSend: function() {
                    console.log('Fetching API data from:', apiUrl);
                },
                success: function(response) {
                    console.log('API Response:', response);
                    
                    // Update button state
                    fetchBtn.prop('disabled', false);
                    fetchBtn.html('<i class="fa fa-cloud-download-alt me-1"></i> Fetch Data');
                    
                    // Display preview
                    displayApiPreview(response);
                    
                    // Extract and populate parameters
                    extractParameters(response);
                    
                    showSfStatusPopup({
                        tone: 'success',
                        badge: 'API',
                        title: 'Success',
                        text: 'API data fetched successfully',
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function(xhr, status, error) {
                    console.error('API Error:', error);
                    
                    // Update button state
                    fetchBtn.prop('disabled', false);
                    fetchBtn.html('<i class="fa fa-cloud-download-alt me-1"></i> Fetch Data');
                    
                    let errorMessage = 'Failed to fetch API data. ';
                    
                    if (status === 'timeout') {
                        errorMessage += 'Request timeout.';
                    } else if (xhr.status === 404) {
                        errorMessage += 'API endpoint not found (404).';
                    } else if (xhr.status === 403) {
                        errorMessage += 'Access forbidden (403).';
                    } else if (xhr.status === 500) {
                        errorMessage += 'Server error (500).';
                    } else if (error === 'parsererror') {
                        errorMessage += 'Invalid JSON response.';
                    } else {
                        errorMessage += 'Error: ' + error;
                    }
                    
                    apiPreview.html('<div class="alert alert-danger">' + errorMessage + '</div>');
                    
                    showSfStatusPopup({
                        tone: 'warning',
                        badge: 'API',
                        title: 'API Error',
                        text: errorMessage,
                        timer: 3000,
                        showConfirmButton: false,
                        confirmColor: '#ef4444'
                    });
                }
            });
        }
        
        // Function to display API preview
        function displayApiPreview(data) {
            try {
                const formattedJson = JSON.stringify(data, null, 2);
                apiPreview.html('<pre>' + formattedJson + '</pre>');
            } catch (e) {
                apiPreview.html('<div class="alert alert-warning">Unable to format JSON response</div>');
            }
        }
        
        // Function to extract parameters from API response
        function extractParameters(data) {
            // Clear existing options (except the first placeholder)
            paramNameSelect.empty().append('<option value="">Select Parameter</option>');
            parametersSelect.empty().append('<option value="">Select Additional Parameters</option>');
            
            if (!data) {
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'API',
                    title: 'No Data',
                    text: 'API returned empty response',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }
            
            // Determine if response is array or object
            let sampleItem;
            if (Array.isArray(data) && data.length > 0) {
                sampleItem = data[0];
            } else if (typeof data === 'object' && data !== null) {
                sampleItem = data;
            } else {
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'API',
                    title: 'Invalid Format',
                    text: 'API response should be JSON object or array',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }
            
            // Extract keys from sample item
            const keys = Object.keys(sampleItem);
            
            if (keys.length === 0) {
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'API',
                    title: 'No Parameters',
                    text: 'API response has no parameters',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }
            
            // Populate parameter name select (single select)
            $.each(keys, function(index, key) {
                const option = $('<option>').val(key).text(key);
                
                // Select if this was previously selected
                const previouslySelected = "<?= $api_param_name ?>";
                if (previouslySelected && previouslySelected === key) {
                    option.prop('selected', true);
                }
                
                paramNameSelect.append(option);
            });
            
            paramNameSelect.trigger('change.select2');
            
            // Populate additional parameters select (multi-select)
            $.each(keys, function(index, key) {
                const option = $('<option>').val(key).text(key);
                
                // Select if this was previously selected
                const previouslySelectedParams = <?= json_encode($api_parameters) ?>;
                if (previouslySelectedParams && previouslySelectedParams.includes(key)) {
                    option.prop('selected', true);
                }
                
                parametersSelect.append(option);
            });
            
            parametersSelect.trigger('change.select2');
            
            showSfStatusPopup({
                tone: 'success',
                badge: 'API',
                title: 'Parameters Found',
                text: 'Found ' + keys.length + ' parameters in API response',
                timer: 1500,
                showConfirmButton: false,
                confirmColor: '#1E6BAD'
            });
        }
        
        // Function to validate URL
        function isValidUrl(string) {
            try {
                new URL(string);
                return true;
            } catch (_) {
                return false;
            }
        }
        
        // Event handlers
        fetchBtn.on('click', fetchApiData);
        
        // Also allow Enter key in API URL input to trigger fetch
        apiUrlInput.on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                fetchApiData();
            }
        });
        
        // If API URL already exists on page load, fetch data automatically
        if (apiUrlInput.val().trim()) {
            // Auto-fetch after a delay
            //setTimeout(fetchApiData, 500);
        }
    });
    </script>
<?php endif; ?>
<?php if($answer_type == 'DrillDown'): ?>
    <?php
    // Get preselected values
    $is_answer_reference_audit = $question_data->is_answer_reference_audit ?? 0;
    $drilldown_exclude_same_option = $question_data->drilldown_exclude_same_option ?? 0;
    $drilldown_api = $question_data->drilldown_api ?? '';
    $drilldown_relational_qn_id = $question_data->drilldown_relational_qn_id ?? '';
    ?>
    
    <div class="p-4">
        <div class="row">
            <!-- Answer Reference Audit -->
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" 
                                   name="is_answer_reference_audit" 
                                   value="1" 
                                   id="answer_reference_audit_<?= $question_data->question_id ?>"
                                   <?= $is_answer_reference_audit == 1 ? "checked" : ''; ?> />
                            Enable Answer Reference Audit (Data as Checksheet List)
                            <span></span>
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        <i class="fa fa-info-circle me-1"></i>
                        If enabled, the data for this question's options is a checklist and uses the drill-down answer type. 
                        Users can perform an audit from the audit detail screen by clicking the answer to this question.
                    </small>
                </div>
            </div>
            
            <!-- Exclude Same Option -->
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" 
                                   name="drilldown_exclude_same_option" 
                                   value="1" 
                                   id="exclude_same_option_<?= $question_data->question_id ?>"
                                   <?= $drilldown_exclude_same_option == 1 ? "checked" : ''; ?> />
                            Exclude Same Option Selection
                            <span></span>
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        <i class="fa fa-info-circle me-1"></i>
                        In case of repeat section, exclude all those values which were selected in another section(s)
                    </small>
                </div>
            </div>
            
            <!-- API URL -->
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label class="form-label fw-bold">API URL</label>
                    <div class="input-group">
                        <input class="form-control m-input" 
                               type="text" 
                               value="<?= htmlspecialchars($drilldown_api, ENT_QUOTES, 'UTF-8'); ?>" 
                               name="drilldown_api" 
                               id="drilldown_api_<?= $question_data->question_id ?>"
                               placeholder="Enter API URL">
                    </div>
                    <small class="form-text text-muted">Enter API endpoint for POST requests (supports POST only)</small>
                </div>
            </div>
            
            <!-- Relational Question -->
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label class="form-label fw-bold">Select Relational Question</label>
                    <select class="form-control m-select2" 
                            id="drilldown_relational_qn_id_<?= $question_data->question_id ?>" 
                            name="drilldown_relational_qn_id" 
                            style="width: 100%;" 
                            placeholder="Select Question">
                        <option value="">Select Question</option>
                        <?php if (isset($relational_data) && !empty($relational_data)): ?>
                            <?php foreach ($relational_data as $key => $qData): ?>
                                <option value="<?= htmlspecialchars($qData->fvf_main_field_id, ENT_QUOTES, 'UTF-8'); ?>" 
                                        <?= $drilldown_relational_qn_id == $qData->fvf_main_field_id ? 'selected' : ''; ?>>
                                    #<?= htmlspecialchars($qData->fvf_main_field_id, ENT_QUOTES, 'UTF-8'); ?> - 
                                    <?= htmlspecialchars($qData->fvf_main_field_name, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small class="form-text text-muted">Select a question to establish relational dependency</small>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    .api-test-result {
        max-height: 200px;
        overflow-y: auto;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 10px;
        font-family: monospace;
        font-size: 12px;
    }
    
    .api-test-result pre {
        margin: 0;
        white-space: pre-wrap;
        word-break: break-word;
    }
    
    .api-test-result .alert {
        margin-bottom: 0;
    }
    </style>
<?php endif; ?>
<?php if ($answer_type == 'scan_to_api') : //@kiran@02012026#scantoapi ?>
    <?php
    // Get preselected values
    $api_url = $question_data->api_url ?? '';
    $api_view_type = $question_data->api_view_type ?? 1;
    $drilldown_exclude_same_option = $question_data->drilldown_exclude_same_option ?? 0;
    ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label fw-bold mb-2">Scan View Type</label>
                    <div class="m-radio-inline">
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="api_view_type" value="4" <?= $api_view_type == 4 ? 'checked' : ''; ?> />
                            Textbox
                            <span></span>
                        </label>
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="api_view_type" value="2" <?= $api_view_type == 2 ? 'checked' : ''; ?> />
                            Qrcode
                            <span></span>
                        </label>
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="api_view_type" value="3" <?= $api_view_type == 3 ? 'checked' : ''; ?> />
                            Barcode
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label fw-bold">Scan to Api URL <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input class="form-control m-input" type="text" 
                               placeholder="Enter API URL" 
                               name="api_url" 
                               id="api_url_<?= $question_data->question_id ?>"
                               value="<?= htmlspecialchars($api_url, ENT_QUOTES, 'UTF-8'); ?>" 
                               required>
                    </div>
                    <small class="form-text text-muted">Enter a valid GET API endpoint that returns JSON. Scanned values will be sent as a GET parameter named '<b>answer</b>'.</small>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    .btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    </style>
<?php endif; ?>