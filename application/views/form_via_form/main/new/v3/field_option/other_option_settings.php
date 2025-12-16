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
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Min Score<span id="alert">*</span></label>
                    <input class="form-control m-input" type="number" placeholder="Enter Min Score" name="scoring_min_range" value="<?= $question_data->scoring_min_range; ?>">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Max Score<span id="alert">*</span></label>
                    <input class="form-control m-input" type="number" placeholder="Enter Max Score" name="scoring_max_range" value="<?= $question_data->scoring_max_range; ?>">
                </div>
            </div>
            <div class="col-md-12">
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
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="from-group">
                    <span><strong>Note: </strong>Add value 1 to consider current day</span>
                </div>
            </div>
        </div>
        <!-- @mitesh@01052025#input_date_number_text -->
        <div class="row mt-4 mb-3">
            <div class="col-md-6">
                <div class="from-group d-flex">
                    <label class="form-label mt-3 mr-3">Past Days</label>
                    <button type="button" class="mt-1 btn btn-secondary btn-pastDays-minus d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                        <i class="fa fa-minus" aria-hidden="true"></i>
                    </button>
                    <input class="hidden_past_days form-control m-input text-center pastDays_<?= $question_data->question_id ?> daysCount number-only-input control-input past-day-input" type="text" placeholder="Enter Past Days" name="past_days" id="pastDaysCount_<?= $question_data->question_id ?>" data-question="<?= $question_data->question_id ?>"  value="<?= $question_data->past_days ?>" />
                    <button type="button" class="mt-1 ml-0 btn btn-secondary btn-pastDays-plus control-btn d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <div class="from-group d-flex">
                    <label class="form-label mt-3 mr-3">Future Days</label>
                    <button type="button" class="mt-1 btn btn-secondary btn-futureDays-minus me-2 d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                        <i class="fa fa-minus" aria-hidden="true"></i>
                    </button>
                    <input type="text" class="hidden_future_days form-control m-input text-center futureDays_<?= $question_data->question_id ?> daysCount number-only-input control-input" id="hidden_future_days_value" name="future_days"  value="<?= $question_data->future_days ?>" />
                    <butotn type="button" class="mt-1 ml-0 btn btn-secondary btn-futureDays-plus d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- End -->
    </div>
<?php endif; ?>
<?php if ($answer_type == 'Attachment') : ?>
    <div class="p-4">
        <div class="row mb-4" id="MultiImageDiv">
            <div class="col-md-12">
                <div class="form-group mb-1">
                    <label class="form-label">Number of files required</label>
                </div>
                <div class="form-group d-flex">
                    <input type="hidden" class="modal_type" name="model_type" value="Attachment">
                    <input class="form-control m-input multi_imageupload_limit_hidden" name="multi_imageupload_limit_hidden" value="<?= $question_data->attachment_upload_limit; ?>" type="hidden" readonly>
                    <input class="form-control m-input col-md-3" name="multi_imageupload_limit" value="<?= $question_data->attachment_upload_limit; ?>" type="text" placeholder="Enter number of files" readonly>

                    <a class="btn btn-secondary btn-minus-<?= $question_data->question_id ?>" data-question="<?= $question_data->fvf_main_field_id ?>">
                        <i class="fa fa-minus" aria-hidden="true"></i>
                    </a>
                    <a class="btn btn-secondary btn-plus-<?= $question_data->question_id ?>" data-question="<?= $question_data->fvf_main_field_id ?>">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </a>
                </div>
                
            </div>
            <div class="col-md-12 mt-3">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="hidden" class="is_multiimage_mandatory_required_hidden-<?= $question_data->fvf_main_field_id ?>" name="is_multiimage_mandatory_required_hidden" value="<?= $question_data->is_attachment_mandatory_required ? "1" : '0'; ?>">
                            <input type="checkbox" name="is_multiimage_mandatory_required" data-key="<?= $question_data->fvf_main_field_id ?>" value="<?= $question_data->is_multiimage_mandatory_required; ?>" class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" <?= ($question_data->is_attachment_mandatory_required) ? "checked" : ''; ?> /> Is Mandatory Required
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'MultipleImage') : ?>
    <div class="p-4">
        <div class="row mb-4" id="MultiImageDiv">
            <div class="col-md-12">
                <div class="form-group mb-1">
                    <label class="form-label">Number of files required</label>
                </div>
                <div class="form-group d-flex">
                    <input type="hidden" class="modal_type" name="model_type" value="MultipleImage">
                    <input class="form-control m-input multi_imageupload_limit_hidden" name="multi_imageupload_limit_hidden" type="hidden" value="<?= $question_data->multi_imageupload_limit; ?>" readonly>
                    <input class="form-control m-input multi_imageupload_limit col-md-3" name="multi_imageupload_limit" type="text" value="<?= $question_data->multi_imageupload_limit; ?>" placeholder="Enter number of files" readonly>

                    <a class="btn btn-secondary btn-minus-<?= $question_data->question_id ?>" data-question="<?= $question_data->fvf_main_field_id ?>">
                        <i class="fa fa-minus" aria-hidden="true"></i>
                    </a>
                    <a class="btn btn-secondary btn-plus-<?= $question_data->question_id ?>" data-question="<?= $question_data->fvf_main_field_id ?>">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-12 mt-3">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="hidden" class="is_multiimage_mandatory_required_hidden-<?= $question_data->fvf_main_field_id ?>" name="is_multiimage_mandatory_required_hidden" value="<?= $question_data->is_multiimage_mandatory_required ? "1" : '0'; ?>">
                            <input type="checkbox" name="is_multiimage_mandatory_required" data-key="<?= $question_data->fvf_main_field_id ?>" value="<?= $question_data->is_multiimage_mandatory_required; ?>" class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" <?= ($question_data->is_multiimage_mandatory_required) ? "checked" : ''; ?> /> Is Mandatory Required
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>