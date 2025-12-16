<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'Resource') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Resources</label>
                    <select placeholder="Select Resource" class="form-control m-select2" id="question_resources" name="question_resources[]" multiple="" style="width: 100%;">
                        <?php foreach ($resource_list as $key => $resvalue) {
                            if (in_array($resvalue->location_id, explode(',', $question_data->question_resources))) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            } ?>
                            <option value="<?= $resvalue->location_id; ?>" <?= $selected; ?>><?= $resvalue->location_name; ?></option>
                        <?php } ?>
                    </select>

                    <div class="m-checkbox-inline ml-0 mt-3">
                        <label class="m-checkbox m-checkbox--brand fm_select_all_user">
                            <input type="checkbox" data-id="<?php echo $question_data->question_id; ?>" class="checked_resource" />Select All Resources
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'Material') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-5">
                <div class="form-group">
                    <label class="form-label">Material </label>
                    <select placeholder="Select Material" class="form-control m-select2" id="question_material" name="question_material[]" multiple="" style="width: 100%;">
                        <!-- <option value="">---Select Material---</option> -->
                        <?php foreach ($material_list as $mkey => $mvalue) {
                            if (in_array($mvalue->materialsubsku_id, explode(',', $question_data->question_material))) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                        ?>
                            <option value="<?= $mvalue->materialsubsku_id; ?>" <?= $selected; ?>><?= $mvalue->material_sub_sku; ?></option>
                        <?php } ?>
                    </select>

                    <div class="m-checkbox-inline ml-0 mt-3">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" class="checked_material" data-id="<?= $question_data->question_id ?>" /> Select All Material
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="form-group mt-5">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_value" value="1" <?= ($question_data->is_value == 1) ? "checked" : ''; ?> /> Is value
                            <span></span>
                        </label>

                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_fetchqty_btn" value="1" <?= ($question_data->is_fetchqty_btn == 1) ? "checked" : ''; ?> /> Is Fetch Qty Btn
                            <span></span>
                        </label>

                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_value_approval" value="1" <?= ($question_data->is_value_approval == 1) ? "checked" : ''; ?> /> Is value approval
                            <span></span>
                        </label>
                    </div>
                    <div class="m-radio-inline mt-4">
                        <label class="m-radio">
                            <input type="radio" name="is_value_operation" value="2" <?= ($question_data->is_value_operation == 2) ? "checked" : ''; ?> /> Plus
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="is_value_operation" value="1" <?= ($question_data->is_value_operation == 1) ? "checked" : ''; ?> /> Minus
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'sku') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">SKU </label>
                    <select placeholder="Select SKU" class="form-control m-select2" id="question_sku" name="question_sku[]" multiple="" style="width: 100%;">
                        <!-- <option value="">---Select SKU---</option> -->
                        <?php foreach ($sku_list as $mkey => $mvalue) {
                            if (in_array($mvalue->materialtype_id, explode(',', $question_data->question_sku))) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                        ?>
                            <option value="<?= $mvalue->materialtype_id; ?>" <?= $selected; ?>><?= $mvalue->material_type; ?></option>
                        <?php } ?>
                    </select>

                    <div class="m-checkbox-inline ml-0 mt-3">
                        <label class="m-checkbox m-checkbox--brand fm_select_all_user">
                            <input type="checkbox" class="checked_sku" data-id="<?php echo $question_data->question_id; ?>" /> Select All SKU
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'User') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">User</label>
                    <select placeholder="Select User" class="form-control m-select2" id="question_user" name="question_user[]" multiple="" style="width: 100%;">
                        <?php foreach ($company_user_list as $ukey => $uvalue) {
                            if (in_array($uvalue->user_id, explode(',', $question_data->question_user))) {
                                $uselected = "selected";
                            } else {
                                $uselected = "";
                            }
                        ?>
                            <option value="<?= $uvalue->user_id; ?>" <?= $uselected; ?>><?= $uvalue->name; ?></option>
                        <?php } ?>
                    </select>

                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand ml-0 mt-3 fm_select_all_user">
                            <input type="checkbox" class="checked_user" data-id="<?php echo $question_data->question_id; ?>" /> Select All User
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>