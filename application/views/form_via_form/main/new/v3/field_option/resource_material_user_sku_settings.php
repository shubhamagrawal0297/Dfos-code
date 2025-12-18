<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
?>
<?php if ($answer_type == 'Resource') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label fw-bold">Resources</label>
                    <select placeholder="Select Resource" class="form-control m-select2" id="question_resources_<?= $question_data->question_id ?>" name="question_resources[]" multiple="multiple" style="width: 100%;">
                        <?php 
                        // Get pre-selected resources from database
                        $preselected_resources = [];
                        if (!empty($question_data->question_resources)) {
                            $preselected_resources = explode(',', $question_data->question_resources);
                        }
                        foreach ($answer_options as $key => $resvalue) {
                            $selected = in_array($resvalue->location_id, $preselected_resources) ? "selected" : "";
                        ?>
                            <option value="<?= $resvalue->location_id; ?>" <?= $selected; ?>><?= $resvalue->location_name; ?></option>
                        <?php } ?>
                    </select>
                    <div class="m-checkbox-inline ml-0 mt-3">
                        <label class="m-checkbox m-checkbox--brand fm_select_all_user">
                            <input type="checkbox" id="select_all_resources_<?= $question_data->question_id ?>" class="checked_resource" />
                            Select All Resources
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            const questionId = "<?= $question_data->question_id ?>";
            const selectElement = $(`#question_resources_${questionId}`);
            const selectAllCheckbox = $(`#select_all_resources_${questionId}`);
            
            // Store the original pre-selected values
            let originalSelectedValues = [];
            selectElement.find('option:selected').each(function() {
                originalSelectedValues.push($(this).val());
            });

            // Select all checkbox click handler
            selectAllCheckbox.on('change', function() {
                if ($(this).is(':checked')) {
                    // Select all options
                    const allValues = selectElement.find('option').map(function() {
                        return $(this).val();
                    }).get();
                    selectElement.val(allValues).trigger('change');
                } else {
                    // Deselect all options
                    selectElement.val(null).trigger('change');
                    selectElement.val(originalSelectedValues).trigger('change');
                }
            });
        });
    </script>
<?php endif; ?>
<?php if ($answer_type == 'Material') : ?>
    <?php
    // Get pre-selected materials from database
    $preselected_materials = [];
    if (!empty($question_data->question_material)) {
        $preselected_materials = explode(',', $question_data->question_material);
    }
    ?>
    
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label fw-bold">Material</label>
                    <select placeholder="Select Material" class="form-control m-select2" id="question_material_<?= $question_data->question_id ?>" name="question_material[]" multiple="multiple" style="width: 100%;">
                        <?php foreach ($answer_options as $mkey => $mvalue) {
                            $selected = in_array($mvalue->materialsubsku_id, $preselected_materials) ? "selected" : "";
                        ?>
                            <option value="<?= $mvalue->materialsubsku_id; ?>" <?= $selected; ?>><?= $mvalue->material_sub_sku; ?></option>
                        <?php } ?>
                    </select>

                    <div class="m-checkbox-inline ml-0 mt-3">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" id="select_all_materials_<?= $question_data->question_id ?>" class="checked_material" /> Select All Material
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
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
    
    <script>
    $(document).ready(function() {
        const questionId = "<?= $question_data->question_id ?>";
        const selectElement = $(`#question_material_${questionId}`);
        const selectAllCheckbox = $(`#select_all_materials_${questionId}`);
        
        // Store the original pre-selected values
        let originalSelectedValues = [];
        selectElement.find('option:selected').each(function() {
            originalSelectedValues.push($(this).val());
        });

        // Select all checkbox click handler
        selectAllCheckbox.on('change', function() {
            if ($(this).is(':checked')) {
                // Select all options
                const allValues = selectElement.find('option').map(function() {
                    return $(this).val();
                }).get();
                selectElement.val(allValues).trigger('change');
            } else {
                // Deselect all options
                selectElement.val(null).trigger('change');
                selectElement.val(originalSelectedValues).trigger('change');
            }
        });
    });
    </script>
<?php endif; ?>
<?php if ($answer_type == 'sku') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label fw-bold">SKU</label>
                    <?php
                    // Get pre-selected SKUs from database
                    $preselected_skus = [];
                    if (!empty($question_data->question_sku)) {
                        $preselected_skus = explode(',', $question_data->question_sku);
                    }
                    ?>
                    <select placeholder="Select SKU" class="form-control m-select2" id="question_sku_<?= $question_data->question_id ?>" name="question_sku[]" multiple="multiple" style="width: 100%;">
                        <?php foreach ($answer_options as $mkey => $mvalue) {
                            $selected = in_array($mvalue->materialtype_id, $preselected_skus) ? "selected" : "";
                        ?>
                            <option value="<?= $mvalue->materialtype_id; ?>" <?= $selected; ?>><?= $mvalue->material_type; ?></option>
                        <?php } ?>
                    </select>

                    <div class="m-checkbox-inline ml-0 mt-3">
                        <label class="m-checkbox m-checkbox--brand fm_select_all_user">
                            <input type="checkbox" id="select_all_sku_<?= $question_data->question_id ?>" class="checked_sku" /> Select All SKU
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        const questionId = "<?= $question_data->question_id ?>";
        const selectElement = $(`#question_sku_${questionId}`);
        const selectAllCheckbox = $(`#select_all_sku_${questionId}`);
        
        // Store the original pre-selected values
        let originalSelectedValues = [];
        selectElement.find('option:selected').each(function() {
            originalSelectedValues.push($(this).val());
        });

        // Select all checkbox click handler
        selectAllCheckbox.on('change', function() {
            if ($(this).is(':checked')) {
                // Select all options
                const allValues = selectElement.find('option').map(function() {
                    return $(this).val();
                }).get();
                selectElement.val(allValues).trigger('change');
            } else {
                // Deselect all options
                selectElement.val(null).trigger('change');
                selectElement.val(originalSelectedValues).trigger('change');
            }
        });
    });
    </script>
<?php endif; ?>
<?php if ($answer_type == 'User') : ?>
    <div class="p-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label fw-bold">User</label>
                    <?php
                    // Get pre-selected users from database
                    $preselected_users = [];
                    if (!empty($question_data->question_user)) {
                        $preselected_users = explode(',', $question_data->question_user);
                    }
                    ?>
                    <select placeholder="Select User" class="form-control m-select2" id="question_user_<?= $question_data->question_id ?>" name="question_user[]" multiple="multiple" style="width: 100%;">
                        <?php foreach ($answer_options as $ukey => $uvalue) {
                            $uselected = in_array($uvalue->user_id, $preselected_users) ? "selected" : "";
                        ?>
                            <option value="<?= $uvalue->user_id; ?>" <?= $uselected; ?>><?= $uvalue->name; ?></option>
                        <?php } ?>
                    </select>

                    <div class="m-checkbox-inline">
                        <label class="m-checkbox m-checkbox--brand ml-0 mt-3 fm_select_all_user">
                            <input type="checkbox" id="select_all_user_<?= $question_data->question_id ?>" class="checked_user" /> Select All User
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        const questionId = "<?= $question_data->question_id ?>";
        const selectElement = $(`#question_user_${questionId}`);
        const selectAllCheckbox = $(`#select_all_user_${questionId}`);
        
        // Store the original pre-selected values
        let originalSelectedValues = [];
        selectElement.find('option:selected').each(function() {
            originalSelectedValues.push($(this).val());
        });

        // Select all checkbox click handler
        selectAllCheckbox.on('change', function() {
            if ($(this).is(':checked')) {
                // Select all options
                const allValues = selectElement.find('option').map(function() {
                    return $(this).val();
                }).get();
                selectElement.val(allValues).trigger('change');
            } else {
                // Deselect all options
                selectElement.val(null).trigger('change');
                selectElement.val(originalSelectedValues).trigger('change');
            }
        });
    });
    </script>
<?php endif; ?>