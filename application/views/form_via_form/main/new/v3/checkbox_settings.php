<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
// Checkbox answer type settings template
// Variables: $field_id, $question_data, $answer_options
$field_id = isset($field_id) ? $field_id : '';
$question_data = isset($question_data) ? $question_data : (object)[];
$answer_options = isset($answer_options) ? $answer_options : [];
?>
<style>
    .m-checkbox > span{
        top: 2px !important;
    }
</style>
<div class="p-4">
    <!-- Checkbox Options Table -->
    <div class="table-responsive">
        <table class="table table-bordered resourceTbl mb-0" id="checkboxOptionTable_<?= $field_id ?>" style="width: 100% !important;">
            <thead>
                <tr>
                    <th style="width: 60%;">Checkbox Value</th>
                    <th style="width: 30%;">Settings</th>
                    <th style="width: 10%;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($answer_options)): ?>
                    <?php foreach ($answer_options as $okey => $ovalue): ?>
                        <tr data-option-id="<?= $ovalue->ans_option_id ?>">
                            <td>
                                <div class="form-group mb-0">
                                    <input type="text" 
                                           name="answer_option[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                           value="<?= htmlspecialchars($ovalue->ans_option_name); ?>" 
                                           class="form-control" 
                                           placeholder="Enter checkbox value" 
                                           required>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" 
                                                   value="1" 
                                                   name="is_option_remark_required[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                                   class="dataFlag" 
                                                   <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> /> 
                                            Is Remark Required
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <button type="button" 
                                        class="btn btn-sm btn-icon btn-outline-danger remove-option-row" 
                                        data-field-id="<?= $field_id ?>" 
                                        data-option-id="<?= $ovalue->ans_option_id ?>"
                                        title="Remove">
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
                                <input type="text" 
                                       name="answer_option[<?= $field_id ?>][]" 
                                       value="" 
                                       class="form-control" 
                                       placeholder="Enter checkbox value" 
                                       required>
                            </div>
                        </td>
                        <td>
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" 
                                               value="1" 
                                               name="is_option_remark_required[<?= $field_id ?>][]" 
                                               class="dataFlag" /> 
                                        Is Remark Required
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <button type="button" 
                                    class="btn btn-sm btn-icon btn-outline-danger remove-option-row" 
                                    data-field-id="<?= $field_id ?>"
                                    title="Remove">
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
            <button type="button" class="btn btn-success add-checkbox-option" data-field-id="<?= $field_id ?>">
                <i class="la la-plus"></i> Add New Checkbox Option
            </button>
        </div>
    </div>
</div>