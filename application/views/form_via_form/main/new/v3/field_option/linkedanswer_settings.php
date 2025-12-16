<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'Linked') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Modules</label>
                    <select placeholder="Select Module" class="form-control m-select2 linked_modules linked_answer_type" name="linked_module_id" style="width: 100%;" onchange="return linkedModulesChanged(this)">
                        <option value="">---Select Module---</option>
                        <?php foreach ($fvf_modules as $ukey => $mvalue) {
                            if ($question_data->linked_module_id == $mvalue->module_id) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                        ?>
                            <option value="<?= $mvalue->module_id; ?>" <?= $selected; ?>><?= $mvalue->module_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Checksheets</label>
                    <select placeholder="Select Checksheet" class="form-control m-select2 linked_checksheets" name="linked_checksheet_id" style="width: 100%;">
                        <option value="">---Select Checksheet---</option>
                        <?php foreach ($forms as $ukey => $mvalue) { ?>
                            <option value="<?= $mvalue->fvf_main_form_id; ?>" selected><?= $mvalue->fvf_main_form_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Questions</label>
                    <select placeholder="Select Question" class="form-control m-select2 linked_questions" name="linked_question_id[]" style="width: 100%;" multiple>
                        <option value="">---Select Question---</option>
                        <?php foreach ($questions as $ukey => $mvalue) { ?>
                            <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Range</label>
                    <select placeholder="Select Range" class="form-control m-select2 linked_ranges" name="linked_range_type" style="width: 100%;">
                        <option value="all" <?= $question_data->linked_range_type == 'all' ? 'selected' : ''; ?>>All</option>
                        <option value="today" <?= $question_data->linked_range_type == 'today' ? 'selected' : ''; ?>>Today's</option>
                        <option value="week" <?= $question_data->linked_range_type == 'week' ? 'selected' : ''; ?>>Week</option>
                        <option value="month" <?= $question_data->linked_range_type == 'month' ? 'selected' : ''; ?>>Month</option>
                        <option value="latest" <?= $question_data->linked_range_type == 'latest' ? 'selected' : ''; ?>>Latest</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_sku_reference_field" value="1" <?= ($question_data->is_sku_reference_field == 1) ? "checked" : ''; ?> /> Is SKU reference Question
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>