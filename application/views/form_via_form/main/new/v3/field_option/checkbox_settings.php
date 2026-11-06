<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
// Checkbox answer type settings template
$field_id = isset($field_id) ? $field_id : '';
$question_data = isset($question_data) ? $question_data : (object)[];
$answer_options = isset($answer_options) ? $answer_options : [];

// Generate empty row template for JavaScript
$empty_row_html = '';
$new_random_id = 'new_'.time().random_int(10,100);
ob_start();
?>
<tr class="new-option-row">
    <td style="width: 50%;">
        <div class="form-group mb-0">
            <input type="text" name="answer_option[<?=$new_random_id;?>]" value="" class="form-control m-input" placeholder="Enter Checkbox Value" required>
        </div>
    </td>
    <td style="width: 40%;">
        <div class="form-group mb-0">
            <div class="m-checkbox-inline">
                <label class="m-checkbox m-checkbox--brand">
                    <input type="checkbox" value="1" name="is_option_remark_required[<?=$new_random_id;?>]" class="dataFlag" />
                    Is Remark Required
                    <span></span>
                </label>
                <?php //@mitesh@11082026#AttachmentAtOptionLevel - Checkbox option-level attachment required beside remark required ?>
                <label class="m-checkbox m-checkbox--brand ml-3">
                    <input type="checkbox" value="1" name="is_option_attachment_required[<?=$new_random_id;?>]" class="dataFlag" />
                    Is Attachment Required
                    <span></span>
                </label>
            </div>
        </div>
    </td>
    <td style="width: 10%;" class="text-center">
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
<style>
    .m-checkbox > span{
        top: 2px !important;
    }
</style>
<div class="p-4">
    <!-- Checkbox Options Table -->
    <div class="table-responsive">
        <table class="table table-bordered resourceTbl mb-0" id="checkboxOptionTable_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" style="width: 100% !important;">
            <thead>
                <tr>
                    <th style="width: 50%;">Checkbox Value</th>
                    <th style="width: 40%;">Settings</th>
                    <th style="width: 10%;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($answer_options)): ?>
                    <?php foreach ($answer_options as $okey => $ovalue): ?>
                        <tr>
                            <td>
                                <div class="form-group mb-0">
                                    <input type="text" 
                                           name="answer_option[<?= $ovalue->ans_option_id ?>]" 
                                           value="<?= htmlspecialchars($ovalue->fvf_main_field_option_name); ?>" 
                                           class="form-control m-input" 
                                           placeholder="Enter Checkbox Value" 
                                           required>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" 
                                                   value="1" 
                                                   name="is_option_remark_required[<?= $ovalue->ans_option_id ?>]" 
                                                   class="dataFlag" 
                                                   <?= (isset($ovalue->is_option_remark_required) && $ovalue->is_option_remark_required) ? "checked" : ''; ?> /> 
                                            Is Remark Required
                                            <span></span>
                                        </label>
                                        <?php //@mitesh@11082026#AttachmentAtOptionLevel - Bind saved attachment required for existing checkbox options ?>
                                        <label class="m-checkbox m-checkbox--brand ml-3">
                                            <input type="checkbox" 
                                                   value="1" 
                                                   name="is_option_attachment_required[<?= $ovalue->ans_option_id ?>]" 
                                                   class="dataFlag" 
                                                   <?= (isset($ovalue->is_option_attachment_required) && $ovalue->is_option_attachment_required) ? "checked" : ''; ?> /> 
                                            Is Attachment Required
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if($allowQuestionCreation){ ?>
                                <button type="button" 
                                        class="btn btn-sm btn-icon btn-outline-danger remove-option-row" 
                                        data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" 
                                        data-option-id="<?= htmlspecialchars($ovalue->ans_option_id, ENT_QUOTES, 'UTF-8'); ?>"
                                        title="Remove">
                                    <i class="la la-trash"></i>
                                </button>
                                <?php } ?>
                            </td>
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
            <button type="button" class="btn btn-success add-checkbox-option" 
                    data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>"
                    onclick="addCheckboxOption('<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>')">
                <i class="la la-plus"></i> Add New Checkbox Option
            </button>
        </div>
    </div>
    <?php } ?>
</div>

<script>
// Add new checkbox option row using extracted template with random IDs
function addCheckboxOption(fieldId) {
    var tableId = '#checkboxOptionTable_' + fieldId;
    var randomId = 'new_' + Date.now() + '_' + Math.floor(Math.random() * 10000);
    // Get the template from PHP
    var template = '<?= $empty_row_js ?>';
    
    // Get the PHP random ID from the template
    var phpRandomId = '<?= $new_random_id; ?>';
    
    // Replace all field names with new random ID
    template = template
        .replace(new RegExp('name="answer_option\\[' + phpRandomId + '\\]"', 'g'), 'name="answer_option[' + randomId + ']"')
        .replace(new RegExp('name="is_option_remark_required\\[' + phpRandomId + '\\]"', 'g'), 'name="is_option_remark_required[' + randomId + ']"')
        //@mitesh@11082026#AttachmentAtOptionLevel - Replace random id for attachment required when adding checkbox option row
        .replace(new RegExp('name="is_option_attachment_required\\[' + phpRandomId + '\\]"', 'g'), 'name="is_option_attachment_required[' + randomId + ']"');
    
    // Add data-random-id attribute to the remove button
    template = template.replace(
        /data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>"/g,
        'data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" data-random-id="' + randomId + '"'
    );
    
    $(tableId + ' tbody').append(template);
}

// Store function globally for common modal to call
window.addOptionRow_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?> = function() {
    addCheckboxOption('<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>');
};
</script>
