<div class="col-md-12 p-0 number_value_add_more add_more_<?= $fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?=$remove_btn?>">
    <div class="input-group mb-2">
        <input type="<?= $is_number_value == 1 ? 'number' : 'text' ?>" name="answer_number_value[<?= $fvf_section_id; ?>][0-<?= $uniqueSectionCount ?>][<?= $fvf_main_field_id; ?>][<?= $uniqueQuestionCount ?>][]" class="number_input_field_<?= $fvf_main_field_id; ?>_<?= $uniqueSectionCount ?> form-control mb-2 number_input_<?= $fvf_main_field_id; ?>_<?= $uniqueSectionCount ?>_<?=$remove_btn?>" data-number-type="<?= $is_number_value ?>" value="<?= $value ?>" />
        <?php
        if ($remove_btn) {
        ?>
            <i title="Remove" class="remove_btn fa fa-close ml-3" onclick="removeNumberInput(this)"></i>
        <?php
        }
        ?>
    </div>
</div>