<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'Api') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Api URL<span id="alert">*</span></label>
                    <input class="form-control m-input" type="text" placeholder="Enter API URL" name="api_url" value="<?php echo htmlspecialchars($question_data->api_url, ENT_QUOTES, 'UTF-8'); ?>" required="">
                    <button type="button" class="btn btn-success mt-2 mb-3" onclick="return fetchApiData(this)">Fetch Data</button>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="m-radio-inline mt-2">
                        <label class="m-radio">
                            <input type="radio" name="api_view_type" value="1" <?= $question_data->api_view_type == 1 ? 'checked' : ''; ?> /> Dropdown
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="api_view_type" value="2" <?= $question_data->api_view_type == 2 ? 'checked' : ''; ?> /> Qrcode
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="api_view_type" value="3" <?= $question_data->api_view_type == 3 ? 'checked' : ''; ?> /> Barcode
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="api_view_type" value="4" <?= $question_data->api_view_type == 4 ? 'checked' : ''; ?> /> Textbox
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Parameter<span id="alert">*</span></label>
                    <select class="form-control m-select2" name="api_param_name" id="api_param_name" style="width: 100%;">
                        <option value="<?= $question_data->api_param_name; ?>" selected><?= $question_data->api_param_name; ?></option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Parameters</label>
                    <select class="form-control m-select2" name="api_parameters[]" id="api_parameters" style="width: 100%;" multiple="">
                        <?php
                        if ($question_data->api_parameters) :
                            $ex_api_parameters = explode(',', $question_data->api_parameters);
                            foreach ($ex_api_parameters as $keyapi => $section_data_apiparam) :
                        ?>
                                <option value="<?= $section_data_apiparam; ?>" selected><?= $section_data_apiparam; ?></option>
                        <?php endforeach;
                        endif; ?>
                    </select>
                </div>
            </div>
            <!-- //@mitesh@23072025#DrillDownExcludeRepeatSelection -->
            <div class="col-md-6 d-flex">
                <span class="m-switch m-switch--outline m-switch--warning">
                    <label title="In case of repeat section, exclude all those values which selected in another section(s)">
                        <input type="checkbox" name="drilldown_exclude_same_option_api" value="1" <?= (isset($question_data) && $question_data->drilldown_exclude_same_option == 1) ? "checked" : ''; ?>>
                        <span></span>
                    </label>
                </span>
                <span class="switch-label ml-3 mt-1">Exclude Same Option Selection (In Repeat Section)</span>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if($answer_type == 'DrillDown'): ?>
    <div class="p-4">
        <div class="row">
            <!-- @kiran@17102024#answerreferenceaudit -->
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <span class="m-switch m-switch--outline m-switch--warning">
                        <label class="round-switch" title="If the value of this field is 1, it means the data for this question's options is a checklist and uses the drill-down answer type. The user can perform an audit from the audit detail screen by clicking the answer to this question, and the answer will be the checklist ID.">
                            <input type="checkbox" name="is_answer_reference_audit" value="1" <?= (isset($question_data->is_answer_reference_audit) && $question_data->is_answer_reference_audit == 1) ? "checked" : ''; ?>>
                            <span></span>
                        </label>
                    </span>
                    &nbsp; Enable Answer Reference Audit (Data as Checksheet List)&nbsp;&nbsp;&nbsp;
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <span class="m-switch m-switch--outline m-switch--warning">
                        <label class="round-switch" title="In case of repeat section, exclude all those values which selected in another section(s)">
                            <input type="checkbox" name="drilldown_exclude_same_option_drilldown" value="1" <?= (isset($question_data->drilldown_exclude_same_option) && $question_data->drilldown_exclude_same_option == 1) ? "checked" : ''; ?>>
                            <span></span>
                        </label>
                    </span>
                    &nbsp; Exclude Same Option Selection&nbsp;&nbsp;&nbsp;
                </div>
            </div>
            <!-- End@kiran -->
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label class="form-label"> Add API URL </label>
                    <input class="form-control m-input" type="text" value="<?= isset($question_data->drilldown_api) ? htmlspecialchars($question_data->drilldown_api, ENT_QUOTES, 'UTF-8') : ''; ?>" name="drilldown_api" placeholder="Enter API URL">
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="example-email-input" class="form-label">
                        Select Relational Question
                    </label>
                    <select class="form-control " id="drilldown_relational_qn_id" name="drilldown_relational_qn_id" style="width: 100%;" placeholder="Select Question">
                        <option value="">---Select Question---</option>
                        <?php if (isset($relational_data) && !empty($relational_data)): ?>
                            <?php foreach ($relational_data as $key => $qData): ?>
                                <option value="<?= htmlspecialchars($qData->fvf_main_field_id, ENT_QUOTES, 'UTF-8'); ?>" <?= isset($question_data->drilldown_relational_qn_id) && $question_data->drilldown_relational_qn_id == $qData->fvf_main_field_id ? 'selected' : ''; ?>>#<?= htmlspecialchars($qData->fvf_main_field_id, ENT_QUOTES, 'UTF-8'); ?> - <?= htmlspecialchars($qData->fvf_main_field_name, ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>