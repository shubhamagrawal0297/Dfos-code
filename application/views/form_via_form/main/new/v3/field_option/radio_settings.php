<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
// Radio answer type settings template
$field_id = isset($field_id) ? $field_id : '';
$question_data = isset($question_data) ? $question_data : (object)[];
$answer_options = isset($answer_options) ? $answer_options : [];

// Generate empty row template for JavaScript
$empty_row_html = '';
$new_random_id = 'new_'.time().random_int(10,100);
ob_start();
?>
<tr class="new-option-row">
    <td>
        <div class="form-group mb-0">
            <input type="text" name="answer_option[<?=$new_random_id;?>]" value="" class="form-control m-input" placeholder="Enter Radio Name">
        </div>
    </td>
    <td>
        <div class="form-group mb-0">
            <input type="text" name="ans_option_value[<?=$new_random_id;?>]" value="" class="form-control m-input" placeholder="Enter Radio Value">
        </div>
    </td>
    <td>
        <input class="form-control m-input" type="file" accept="image/*" name="ans_option_image[<?=$new_random_id;?>]">
    </td>
    <td>
        <div class="form-group mb-0">
            <div class="m-checkbox-inline">
                <label class="m-checkbox m-checkbox--brand">
                    <input type="checkbox" value="1" name="is_notok_flag[<?=$new_random_id;?>]" class="IsNotOkFlag" />
                    <span></span>
                </label>
            </div>
        </div>
    </td>
    <td>
        <div class="form-group mb-0">
            <div class="m-checkbox-inline">
                <label class="m-checkbox m-checkbox--brand">
                    <input type="checkbox" value="1" name="is_option_remark_required[<?=$new_random_id;?>]" class="dataFlag" />
                    <span></span>
                </label>
            </div>
        </div>
    </td>
    <?php //@mitesh@11082026#AttachmentAtOptionLevel - New option-level checkbox so attachment can be required for a specific radio option on audit ?>
    <td>
        <div class="form-group mb-0">
            <div class="m-checkbox-inline">
                <label class="m-checkbox m-checkbox--brand">
                    <input type="checkbox" value="1" name="is_option_attachment_required[<?=$new_random_id;?>]" class="dataFlag" />
                    <span></span>
                </label>
            </div>
        </div>
    </td>
    <td>
        <div class="form-group mb-0">
            <div class="m-checkbox-inline">
                <label class="m-checkbox m-checkbox--brand">
                    <input type="checkbox" value="1" name="enable_color_code_flag[<?=$new_random_id;?>]" class="enableColorCodeFlag" />
                    <span></span>
                </label>
            </div>
        </div>
    </td>
    <td>
        <div class="form-group mb-0">
            <input type="color" name="is_color_flag[<?=$new_random_id;?>]" value="#000000" class="form-control color-picker p-0">
        </div>
    </td>
    <!-- @kiran@07042026#ncformoptionwise -->
    <td>
        <div class="form-group mb-0">
            <select name="option_nc_form_id[<?=$new_random_id;?>]" class="form-control m-input">
                <option value="">Select NC Form</option>
                <?php foreach($nc_forms as $nc_form): ?>
                    <option value="<?= $nc_form->fvf_main_form_id; ?>"><?= $nc_form->fvf_main_form_name; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </td>
    <!-- end@kiran@07042026#ncformoptionwise -->
    <td>
        <button type="button" class="btn btn-sm btn-icon btn-outline-danger remove-option-row" 
                data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>">
            <i class="la la-trash"></i>
        </button>
    </td>
</tr>
<?php
$empty_row_html = ob_get_clean();
// Escape for JavaScript
$empty_row_js = str_replace(["\n", "\r", "'"], ['', '', "\\'"], $empty_row_html);
?>
<div class="p-4">
    <!-- Radio View Type -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="form-group">
                <div class="m-checkbox-inline">
                    <label class="m-checkbox m-checkbox--brand">
                        <input type="checkbox" value="1" name="radio_viewtype"  
                               <?= (isset($question_data->radio_viewtype) && $question_data->radio_viewtype == 1) ? "checked" : ''; ?> /> 
                        View as button
                        <span style="top:0px;"></span>
                    </label>
                </div>
            </div>
        </div>
        <!-- //@kiran@20012026#conditionalsectionopen -->
        <?php if($formData->enable_conditional_sections == 1): ?>
        <div class="col-md-6">
            <div class="form-group">
                <div class="m-checkbox-inline">
                    <label class="m-checkbox m-checkbox--brand">
                        <input type="checkbox" value="1" name="is_conditional_section_qn"  
                            <?= (isset($question_data->is_conditional_section_qn) && $question_data->is_conditional_section_qn == 1) ? "checked" : ''; ?> class="isConditionalSectionQn" />
                        Is Conditional Section Question <small>(Skipping sections)</small>
                        <span style="top:0px;"></span>
                    </label>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <!-- end -->
    </div>

    <!-- Radio Options Table -->
    <div class="table-responsive" style="overflow-x: auto;">
        <table class="table table-bordered resourceTbl mb-0" id="radioOptionTable_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" style="width: 100% !important; min-width: 1000px;">
            <thead>
                <tr>
                    <th style="min-width: 300px;word-break: break-word;">Radio Name</th>
                    <th style="min-width: 100px;word-break: break-word;">Radio Value</th>
                    <th style="min-width: 200px;word-break: break-word;">Image</th>
                    <th style="min-width: 100px;word-break: break-word;">Is NotOk</th>
                    <th style="min-width: 100px;word-break: break-word;">Is Remark Req</th>
                    <?php //@mitesh@11082026#AttachmentAtOptionLevel - Column header beside Is Remark Req for option-level attachment requirement ?>
                    <th style="min-width: 120px;word-break: break-word;">Is Attachment Req</th>
                    <th style="min-width: 100px;word-break: break-word;">Enable Color Code</th>
                    <th style="min-width: 100px;word-break: break-word;">Select Color</th>
                    
                    <!-- @kiran@07042026#ncformoptionwise -->
                    <th style="min-width: 200px;word-break: break-word;">NC Form</th>
                    <!-- end@kiran@07042026#ncformoptionwise -->

                    <th style="min-width: 100px;word-break: break-word;">Action</th>
                    <!-- @kiran@20012026#conditionalsectionopen -->
                    <?php if ($allow_next_section_selection): ?>
                        <th style="min-width: 300px;word-break: break-word;">Conditional Section <small>(Only selected section will be required)</small></th>
                    <?php endif; ?>
                    <!-- end@kiran@20012026#conditionalsectionopen -->
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($answer_options)): ?>
                    <?php foreach ($answer_options as $okey => $ovalue): ?>
                        <tr>
                            <td>
                                <div class="form-group mb-0">
                                    <input type="text" name="answer_option[<?= $ovalue->ans_option_id ?>]" 
                                           value="<?= htmlspecialchars($ovalue->fvf_main_field_option_name); ?>" 
                                           class="form-control m-input" placeholder="Enter Radio Name">
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <input type="text" name="ans_option_value[<?= $ovalue->ans_option_id ?>]" 
                                           value="<?= htmlspecialchars($ovalue->fvf_main_field_option_value); ?>" 
                                           class="form-control m-input" placeholder="Enter Radio Value">
                                </div>
                            </td>
                            <td style="width: 250px">
                                <input class="form-control m-input" type="file" accept="image/*" 
                                       name="ans_option_image[<?= $ovalue->ans_option_id ?>]" 
                                       id="ans_option_image[<?= $ovalue->ans_option_id ?>]">
                                <?php if (isset($ovalue) && !empty($ovalue->fvf_main_field_option_image)): ?>
                                    <?php $fvf_main_field_option_image = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/option_image/' . $ovalue->fvf_main_field_option_image; ?>
                                    <div class="mt-2">
                                        <i style="cursor: pointer; float: right;" class="fa fa-close text-danger remove-option-image" 
                                           data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" 
                                           data-option-id="<?= htmlspecialchars($ovalue->ans_option_id, ENT_QUOTES, 'UTF-8'); ?>"></i>
                                        <img src="<?= htmlspecialchars($fvf_main_field_option_image, ENT_QUOTES, 'UTF-8'); ?>" 
                                             class="img-thumbnail" alt="" width="80" height="80">
                                        <input type="hidden" name="existing_option_image[<?= $ovalue->ans_option_id ?>]" 
                                               value="<?= htmlspecialchars($ovalue->fvf_main_field_option_image, ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="is_notok_flag[<?= $ovalue->ans_option_id ?>]" 
                                                   class="IsNotOkFlag" <?= (isset($ovalue->is_notok_flag) && $ovalue->is_notok_flag) ? "checked" : ''; ?> />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="is_option_remark_required[<?= $ovalue->ans_option_id ?>]" 
                                                   class="dataFlag" <?= (isset($ovalue->is_option_remark_required) && $ovalue->is_option_remark_required) ? "checked" : ''; ?> />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <?php //@mitesh@11082026#AttachmentAtOptionLevel - Bind saved is_option_attachment_required value for existing radio options ?>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="is_option_attachment_required[<?= $ovalue->ans_option_id ?>]" 
                                                   class="dataFlag" <?= (isset($ovalue->is_option_attachment_required) && $ovalue->is_option_attachment_required) ? "checked" : ''; ?> />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="enable_color_code_flag[<?= $ovalue->ans_option_id ?>]" 
                                                   class="enableColorCodeFlag" <?= (isset($ovalue->enable_color_code_flag) && $ovalue->enable_color_code_flag) ? "checked" : ''; ?> />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <input type="color" name="is_color_flag[<?= $ovalue->ans_option_id ?>]" 
                                           value="<?= isset($ovalue->is_color_flag) && !empty($ovalue->is_color_flag) ? htmlspecialchars($ovalue->is_color_flag, ENT_QUOTES, 'UTF-8') : '#000000'; ?>" 
                                           class="form-control color-picker p-0">
                                </div>
                            </td>
                            <!-- @kiran@07042026#ncformoptionwise -->
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <select name="option_nc_form_id[<?= $ovalue->ans_option_id ?>]" class="form-control m-select2" data-placeholder="Select NC Form">
                                            <option value="">Select NC Form</option>
                                            <?php foreach($nc_forms as $nc_form): ?>
                                                <option value="<?= $nc_form->fvf_main_form_id ?>" <?= (isset($ovalue->option_nc_form_id) && $ovalue->option_nc_form_id == $nc_form->fvf_main_form_id) ? "selected" : ''; ?>><?= $nc_form->fvf_main_form_name ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <!-- end@kiran@07042026#ncformoptionwise -->
                            <td>
                                <?php if($allowQuestionCreation){ ?>
                                <button type="button" class="btn btn-sm btn-icon btn-outline-danger remove-option-row" 
                                        data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" 
                                        data-option-id="<?= htmlspecialchars($ovalue->ans_option_id, ENT_QUOTES, 'UTF-8'); ?>">
                                    <i class="la la-trash"></i>
                                </button>
                                <?php } ?>
                            </td>
                            <!-- @kiran@20012026#conditionalsectionopen -->
                            <?php if ($allow_next_section_selection): ?>
                                <td>
                                    <div class="form-group mb-0 next_section_dropdown" style="display: <?= $question_data->is_conditional_section_qn == 1 ? 'block' : 'none'; ?>;">
                                        <select name="next_section_id[<?= $ovalue->ans_option_id ?>]" class="form-control m-select2" data-placeholder="Select Section">
                                            <option value="">Select Section</option>
                                            <?php foreach ($sections as $section): ?>
                                                <option value="<?= $section->fvf_section_id ?>" <?= isset($ovalue->next_section_id) && $ovalue->next_section_id == $section->fvf_section_id ? 'selected' : ''; ?>><?= $section->fvf_section_name ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </td>
                            <?php endif; ?>
                            <!-- end@kiran@20012026#conditionalsectionopen -->
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default empty row - same as JS template -->
                    <?= $empty_row_html; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Add New Row Button -->
    <?php if($allowQuestionCreation){ ?>
    <div class="row mt-3">
        <div class="col-12">
            <button type="button" class="btn btn-success add-radio-option" 
                    data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>"
                    onclick="addRadioOption('<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>')">
                <i class="la la-plus"></i> Add New Option
            </button>
        </div>
    </div>
    <?php } ?>
</div>

<script>
// Add new radio option row using extracted template with random IDs
function addRadioOption(fieldId) {
    var tableId = '#radioOptionTable_' + fieldId;
    var randomId = 'new_' + Date.now() + '_' + Math.floor(Math.random() * 10000);
    // Get the template from PHP
    var template = '<?= $empty_row_js ?>';
    
    // PHP random ID that needs to be replaced
    var phpRandomId = '<?= $new_random_id; ?>';
    
    // Replace all field names with new random ID
    template = template
        .replace(new RegExp('name="answer_option\\[' + phpRandomId + '\\]"', 'g'), 'name="answer_option[' + randomId + ']"')
        .replace(new RegExp('name="ans_option_value\\[' + phpRandomId + '\\]"', 'g'), 'name="ans_option_value[' + randomId + ']"')
        .replace(new RegExp('name="ans_option_image\\[' + phpRandomId + '\\]"', 'g'), 'name="ans_option_image[' + randomId + ']"')
        .replace(new RegExp('name="is_notok_flag\\[' + phpRandomId + '\\]"', 'g'), 'name="is_notok_flag[' + randomId + ']"')
        .replace(new RegExp('name="is_option_remark_required\\[' + phpRandomId + '\\]"', 'g'), 'name="is_option_remark_required[' + randomId + ']"')
        //@mitesh@11082026#AttachmentAtOptionLevel - Replace random id for new attachment required checkbox when adding radio option row
        .replace(new RegExp('name="is_option_attachment_required\\[' + phpRandomId + '\\]"', 'g'), 'name="is_option_attachment_required[' + randomId + ']"')
        .replace(new RegExp('name="enable_color_code_flag\\[' + phpRandomId + '\\]"', 'g'), 'name="enable_color_code_flag[' + randomId + ']"')
        .replace(new RegExp('name="is_color_flag\\[' + phpRandomId + '\\]"', 'g'), 'name="is_color_flag[' + randomId + ']"')
        .replace(new RegExp('name="option_nc_form_id\\[' + phpRandomId + '\\]"', 'g'), 'name="option_nc_form_id[' + randomId + ']"');
    
    // Add data-random-id attribute to the remove button
    template = template.replace(
        /data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>"/g,
        'data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" data-random-id="' + randomId + '"'
    );
    
    $(tableId + ' tbody').append(template);
}

// Store function globally for common modal to call
window.addOptionRow_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?> = function() {
    addRadioOption('<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>');
};
</script>