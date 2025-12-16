<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'QrCode') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                        <div class="m-radio-inline mt-4">
                        <label class="m-radio">
                            <input type="radio" name="qrcode_type" value="" <?= ($question_data->qrcode_type == '') ? "checked" : ''; ?> /> None
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="qrcode_type" value="resource" <?= ($question_data->qrcode_type == 'resource') ? "checked" : ''; ?> /> Resource/Machine
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="qrcode_type" value="model" <?= ($question_data->qrcode_type == 'model') ? "checked" : ''; ?> /> Model
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="qrcode_type" value="material" <?= ($question_data->qrcode_type == 'material') ? "checked" : ''; ?> /> Material
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_view_info_button" value="1" <?= ($is_view_info_button == 1) ? "checked" : ''; ?> /> Enable View-info button
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'QrBarCode') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_qrcode_answer" value="1" <?= ($question_data->is_qrcode_answer == 1) ? "checked" : ''; ?> /> Is Qrcode Answer
                            <span></span>
                        </label>
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_qrcode_showalert" value="1" <?= ($question_data->is_qrcode_showalert == 1) ? "checked" : ''; ?> /> Is Qrcode Alert
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Checksheet</label>
                    <select placeholder="Select Module" class="form-control m-select2 qr_linked_checksheets" id="qr_linked_checksheet_id" name="qr_linked_checksheet_id" style="width: 100%;" onchange="return linkedChecksheetChanged(this)">
                        <option value="">---Select Module---</option>
                        <?php foreach ($qr_checklist as $ukey => $mvalue) {
                            if ($question_data->qr_linked_checksheet_id == $mvalue->fvf_main_form_id) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                        ?>
                            <option value="<?= $mvalue->fvf_main_form_id; ?>" <?= $selected; ?>><?= $mvalue->fvf_main_form_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Questions</label>
                    <select class="form-control m-select2 qr_linked_questions" name="qr_linked_question_id" style="width: 100%;">
                        <option value="">---Select Question---</option>
                        <?php foreach ($qr_questions as $ukey => $mvalue) { ?>
                            <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($answer_type == 'SpecialBarcode') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Modules</label>
                    <select placeholder="Select Module" class="form-control m-select2 special_barcode_modules" name="special_barcode_module_id" style="width: 100%;" onchange="return specialBarcodeModulesChanged(this)">
                        <option value="">---Select Module---</option>
                        <?php foreach ($fvf_modules as $ukey => $mvalue) {
                            if ($question_data->special_barcode_module_id == $mvalue->module_id) {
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
                    <select placeholder="Select Checksheet" class="form-control m-select2 special_barcode_checksheets" name="special_barcode_checksheet_id" style="width: 100%;">
                        <option value="">---Select Checksheet---</option>
                        <?php foreach ($special_barcode_forms as $ukey => $mvalue) { ?>
                            <option value="<?= $mvalue->fvf_main_form_id; ?>" selected><?= $mvalue->fvf_main_form_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Questions</label>
                    <select placeholder="Select Question" class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id" style="width: 100%;">
                        <option value="">---Select Question---</option>
                        <?php foreach ($special_barcode_questions as $ukey => $mvalue) { ?>
                            <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Parameters</label>
                    <select Select Parameter class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[]" multiple style="width: 100%;">
                        <option value="">---Select Parameters---</option>
                        <?php foreach ($special_barcode_parameters as $ukey => $mvalue) { ?>
                            <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>