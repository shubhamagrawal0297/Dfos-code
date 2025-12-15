<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
// Dropdown answer type settings template
$field_id = isset($field_id) ? $field_id : '';
$question_data = isset($question_data) ? $question_data : (object)[];
$answer_options = isset($answer_options) ? $answer_options : [];
?>
<div class="p-4">
    <div class="table-responsive">
        <table class="table table-bordered resourceTbl mb-0" id="dropdownOptionTable_<?= $field_id ?>" style="width: 100% !important;">
            <thead>
                <tr>
                    <th>Dropdown Name</th>
                    <th>Dropdown Value</th>
                    <th>Is Remark Req</th>
                    <th>Is NotOk</th>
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
                                <input type="text" name="answer_option[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                       value="<?= htmlspecialchars($ovalue->ans_option_name); ?>" 
                                       class="form-control m-input" placeholder="Enter dropdown name">
                            </td>
                            <td>
                                <input type="text" name="ans_option_value[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                       value="<?= htmlspecialchars($ovalue->fvf_main_field_option_value); ?>" 
                                       class="form-control m-input" placeholder="Enter dropdown value">
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="is_option_remark_required[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                                   <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> class="form-control" />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group mb-0">
                                    <div class="m-checkbox-inline">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" value="1" name="is_notok_flag[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                                   <?= ($ovalue->is_notok_flag) ? "checked" : ''; ?> class="IsNotOkFlag" />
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
                                                   <?= ($ovalue->enable_color_code_flag) ? "checked" : ''; ?> class="enableColorCodeFlag" />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="color" name="is_color_flag[<?= $field_id ?>][<?= $ovalue->ans_option_id ?>]" 
                                       value="<?= $ovalue->is_color_flag ?: '#000000' ?>" class="form-control">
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
                            <input type="text" name="answer_option[<?= $field_id ?>][]" value="" class="form-control m-input" placeholder="Enter dropdown name">
                        </td>
                        <td>
                            <input type="text" name="ans_option_value[<?= $field_id ?>][]" value="" class="form-control m-input" placeholder="Enter dropdown value">
                        </td>
                        <td>
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" name="is_option_remark_required[<?= $field_id ?>][]" class="form-control" />
                                        <span></span>
                                    </label>
                                </div>
                            </div>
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
                                        <input type="checkbox" value="1" name="enable_color_code_flag[<?= $field_id ?>][]" class="enableColorCodeFlag" />
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </td>
                        <td>
                            <input type="color" name="is_color_flag[<?= $field_id ?>][]" value="#000000" class="form-control">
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
            <button type="button" class="btn btn-success add-dropdown-option" data-field-id="<?= $field_id ?>">
                <i class="la la-plus"></i> Add New Option
            </button>
        </div>
    </div>
</div>