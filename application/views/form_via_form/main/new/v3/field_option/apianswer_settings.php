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
                        <input type="checkbox" name="drilldown_exclude_same_option_api" value="1" <?= (isset($qvalue) && $question_data->drilldown_exclude_same_option == 1) ? "checked" : ''; ?>>
                        <span></span>
                    </label>
                </span>
                <span class="switch-label ml-3 mt-1">Exclude Same Option Selection (In Repeat Section)</span>
            </div>
        </div>
    </div>
<?php endif; ?>