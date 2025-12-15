<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
// Radio answer type settings template
// Variables: $field_id, $question_data
$field_id = isset($field_id) ? $field_id : '';
$question_data = isset($question_data) ? $question_data : (object)[];
$answer_options = isset($answer_options) ? $answer_options : [];
?>
<div class="p-4">
    <input type="hidden" name="element_id" class="element_id" value="innerElements_<?= $field_id ?>" />
    
    <!-- Radio View Type -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="form-group">
                <div class="m-checkbox-inline">
                    <label class="m-checkbox m-checkbox--brand">
                        <input type="checkbox" value="1" name="radio_viewtype[<?= $field_id ?>]" 
                               <?= (isset($question_data->radio_viewtype) && $question_data->radio_viewtype == 1) ? "checked" : ''; ?> /> 
                        View as button
                        <span style="top:0px;"></span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Radio Options Table -->
    <div class="table-responsive">
        <table class="table table-bordered resourceTbl mb-0" id="radioOptionTable_<?= $field_id ?>" style="width: 100% !important;">
            <thead>
                <tr>
                    <th>Radio Name</th>
                    <th>Radio Value</th>
                    <th>Image</th>
                    <th>Is NotOk</th>
                    <th>Is Remark Req</th>
                    <th>Enable Color Code</th>
                    <th>Select Color</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($answer_options)): ?>
                    <?php foreach ($answer_options as $okey => $ovalue): ?>
                        <tr>
                            <td>
                                <div class="form-group mb-0">
                                    <input type="text" name="answer_option[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                           value="<?= htmlspecialchars($ovalue->fvf_main_field_option_name); ?>" 
                                           class="form-control m-input" placeholder="Enter Radio Name">
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <input type="text" name="ans_option_value[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                           value="<?= htmlspecialchars($ovalue->fvf_main_field_option_value); ?>" 
                                           class="form-control m-input" placeholder="Enter Radio Value">
                                </div>
                            </td>
                            <td style="width: 250px">
                                <input class="form-control m-input" type="file" accept="image/*" 
                                       name="ans_option_image[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                       id="ans_option_image[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]">
                                <?php if (isset($ovalue) && $ovalue->fvf_main_field_option_image): ?>
                                    <?php $fvf_main_field_option_image = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/option_image/' . $ovalue->fvf_main_field_option_image; ?>
                                    <div class="mt-2">
                                        <i style="cursor: pointer; float: right;" class="fa fa-close text-danger remove-option-image" 
                                           data-field-id="<?= $field_id ?>" data-option-id="<?= $ovalue->ans_option_id ?>"></i>
                                        <img src="<?= $fvf_main_field_option_image; ?>" class="img-thumbnail" alt="" width="80" height="80">
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="is_notok_flag[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                                   class="IsNotOkFlag" <?= ($ovalue->is_notok_flag) ? "checked" : ''; ?> />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="is_option_remark_required[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                                   class="dataFlag" <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="enable_color_code_flag[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                                   class="enableColorCodeFlag" <?= ($ovalue->enable_color_code_flag) ? "checked" : ''; ?> />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <input type="color" name="is_color_flag[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                           value="<?= $ovalue->is_color_flag ?: '#000000' ?>" class="form-control color-picker">
                                </div>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-icon btn-outline-danger remove-option-row" 
                                        data-field-id="<?= $field_id ?>" data-option-id="<?= $ovalue->ans_option_id ?>">
                                    <i class="la la-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default empty row -->
                    <tr>
                        <td>
                            <div class="form-group mb-0">
                                <input type="text" name="answer_option[<?= $field_id ?>][]" value="" class="form-control m-input" placeholder="Enter Radio Name">
                            </div>
                        </td>
                        <td>
                            <div class="form-group mb-0">
                                <input type="text" name="ans_option_value[<?= $field_id ?>][]" value="" class="form-control m-input" placeholder="Enter Radio Value">
                            </div>
                        </td>
                        <td>
                            <input class="form-control m-input" type="file" accept="image/*" name="ans_option_image[<?= $field_id ?>][]">
                        </td>
                        <td>
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" name="is_notok_flag[<?= $field_id ?>][]" class="IsNotOkFlag" />
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" name="is_option_remark_required[<?= $field_id ?>][]" class="dataFlag" />
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" name="enable_color_code_flag[<?= $field_id ?>][]" class="enableColorCodeFlag" />
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="form-group mb-0">
                                <input type="color" name="is_color_flag[<?= $field_id ?>][]" value="#000000" class="form-control color-picker">
                            </div>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-icon btn-outline-danger remove-option-row" data-field-id="<?= $field_id ?>">
                                <i class="la la-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Add New Row Button -->
    <div class="row mt-3">
        <div class="col-12">
            <button type="button" class="btn btn-success add-radio-option" data-field-id="<?= $field_id ?>">
                <i class="la la-plus"></i> Add New Option
            </button>
        </div>
    </div>
</div>