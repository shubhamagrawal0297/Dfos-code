<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
// This file contains the HTML template for a question row
// Variables that can be passed:
// - $row_number: The row number (display order)
// - $question_data: Object with existing question data from database
$row_number = isset($row_number) ? $row_number : 1;
$question_data = isset($question_data) ? $question_data : (object)array();

// Set default values
$question_text = isset($question_data->fvf_main_field_name) ? $question_data->fvf_main_field_name : '';
$answer_type = isset($question_data->fvf_main_field_type) ? $question_data->fvf_main_field_type : 'Textbox';
$tag_id = isset($question_data->universal_tag_id) ? $question_data->universal_tag_id : '';
$field_id = isset($question_data->fvf_main_field_id) ? $question_data->fvf_main_field_id : 'new_' . $row_number;

// Base URL for icons
$icon_base_url = site_url('assets/image_used/');

?>

<tr id="row_<?= $field_id; ?>" data-row-index="<?= $row_number; ?>" data-field-id="<?= $field_id; ?>">
    <td style="border-right: 1px solid #dee2e6 !important;" class="row-number">
        <?= $field_id; ?>
    </td>
    <td style="border-right: 1px solid #dee2e6 !important;">
        <!-- Hidden field for actual field ID -->
        <input type="hidden" name="field_id[]" value="<?= $field_id; ?>">
        <textarea name="name[]" class="form-control question-text" rows="2" placeholder="Enter question text..." required><?= htmlspecialchars($question_text); ?></textarea>
        <div class="text-danger question-error" style="display: none; font-size: 12px; margin-top: 5px;"></div>
    </td>
    <td style="border-right: 1px solid #dee2e6 !important;">
        <select name="type[]" class="form-control answer-type select2-hidden-accessible" data-row="<?= $row_number; ?>" data-field-id="<?= $field_id; ?>" style="width:100%">
            <option value="DateTime" data-rel="<?= $icon_base_url; ?>video-time.svg" <?= $answer_type == 'DateTime' ? 'selected' : ''; ?>> DateTime</option>
            <option value="Date" data-rel="<?= $icon_base_url; ?>calendar-2.svg" <?= $answer_type == 'Date' ? 'selected' : ''; ?>>Date</option>
            <option value="Time" data-rel="<?= $icon_base_url; ?>clock.svg" <?= $answer_type == 'Time' ? 'selected' : ''; ?>> Time</option>
            <option value="no_answer_type" data-rel="<?= $icon_base_url; ?>minus-square.svg" <?= $answer_type == 'no_answer_type' ? 'selected' : ''; ?>>No Answer Type</option>
            <option value="Checkbox" data-rel="<?= $icon_base_url; ?>tick-circle.svg" <?= $answer_type == 'Checkbox' ? 'selected' : ''; ?>>Checkbox</option>
            <option value="Dropdown" data-rel="<?= $icon_base_url; ?>arrow-square-down.svg" <?= $answer_type == 'Dropdown' ? 'selected' : ''; ?>>Dropdown</option>
            <option value="Number" data-rel="<?= $icon_base_url; ?>24-support.svg" <?= $answer_type == 'Number' ? 'selected' : ''; ?>>Number</option>
            <option value="Textbox" data-rel="<?= $icon_base_url; ?>text.svg" <?= $answer_type == 'Textbox' ? 'selected' : ''; ?>>Textbox</option>
            <option value="Scoring" data-rel="<?= $icon_base_url; ?>align-horizontally.svg" <?= $answer_type == 'Scoring' ? 'selected' : ''; ?>>Scoring</option>
            <option value="Radio" data-rel="<?= $icon_base_url; ?>level.svg" <?= $answer_type == 'Radio' ? 'selected' : ''; ?>>Radio</option>
            <option value="Resource" data-rel="<?= $icon_base_url; ?>box.svg" <?= $answer_type == 'Resource' ? 'selected' : ''; ?>>Resource</option>
            <option value="Material" data-rel="<?= $icon_base_url; ?>truck.svg" <?= $answer_type == 'Material' ? 'selected' : ''; ?>>Material</option>
            <option value="sku" data-rel="<?= $icon_base_url; ?>maximize.svg" <?= $answer_type == 'sku' ? 'selected' : ''; ?>>SKU</option>
            <option value="User" data-rel="<?= $icon_base_url; ?>user.svg" <?= $answer_type == 'User' ? 'selected' : ''; ?>>User</option>
            <option value="Api" data-rel="<?= $icon_base_url; ?>driver.svg" <?= $answer_type == 'Api' ? 'selected' : ''; ?>>Api</option>
            <option value="QrBarCode" data-rel="<?= $icon_base_url; ?>scanner.svg" <?= $answer_type == 'QrBarCode' ? 'selected' : ''; ?>>QrBarCode</option>
            <option value="QrCode" data-rel="<?= $icon_base_url; ?>scan-barcode.svg" <?= $answer_type == 'QrCode' ? 'selected' : ''; ?>>QrCode</option>
            <option value="Attachment" data-rel="<?= $icon_base_url; ?>paperclip-2.svg" <?= $answer_type == 'Attachment' ? 'selected' : ''; ?>>Attachment</option>
            <option value="Location" data-rel="<?= $icon_base_url; ?>location.svg" <?= $answer_type == 'Location' ? 'selected' : ''; ?>>Location</option>
            <option value="ocr_scan" data-rel="<?= $icon_base_url; ?>finger-scan.svg" <?= $answer_type == 'ocr_scan' ? 'selected' : ''; ?>>OCR Scan</option>
            <option value="Linked" data-rel="<?= $icon_base_url; ?>link.svg" <?= $answer_type == 'Linked' ? 'selected' : ''; ?>>Linked</option>
            <option value="SpecialBarcode" data-rel="<?= $icon_base_url; ?>spacebar-code.svg" <?= $answer_type == 'SpecialBarcode' ? 'selected' : ''; ?>>SpecialBarcode</option>
            <option value="rfid" data-rel="<?= $icon_base_url; ?>iframe.svg" <?= $answer_type == 'rfid' ? 'selected' : ''; ?>>rfid</option>
            <option value="MultipleImage" data-rel="<?= $icon_base_url; ?>multi-image.svg" <?= $answer_type == 'MultipleImage' ? 'selected' : ''; ?>>MultipleImage</option>
            <option value="Bluetooth" data-rel="<?= $icon_base_url; ?>bluetooth-circle.svg" <?= $answer_type == 'Bluetooth' ? 'selected' : ''; ?>>Bluetooth</option>
            <option value="Email" data-rel="<?= $icon_base_url; ?>sms-notification.svg" <?= $answer_type == 'Email' ? 'selected' : ''; ?>>Email</option>
            <option value="ExternalApi" data-rel="<?= $icon_base_url; ?>keyboard.svg" <?= $answer_type == 'ExternalApi' ? 'selected' : ''; ?>>External API</option>
            <option value="Shift" data-rel="<?= $icon_base_url; ?>people.svg" <?= $answer_type == 'Shift' ? 'selected' : ''; ?>>Shift</option>
            <option value="DrillDown" data-rel="<?= $icon_base_url; ?>external-drive.svg" <?= $answer_type == 'DrillDown' ? 'selected' : ''; ?>>DrillDown</option>
            <option value="scan_to_api" data-rel="<?= $icon_base_url; ?>scanner.svg" <?= $answer_type == 'scan_to_api' ? 'selected' : ''; ?>>Scan To Api</option>
    </td>
    <td style="border-right: 1px solid #dee2e6 !important;">
        <input type="number" name="tag_id[]" value="<?= htmlspecialchars($tag_id); ?>" class="form-control tag-id" placeholder="Enter tag ID">
    </td>
    <td style="border-right: 1px solid #dee2e6 !important;">
        <?php
            $noSettingAnsType = ['ExternalApi','Email','rfid','ocr_scan','Location','no_answer_type','DateTime'];
            if(!$question_data->fvf_main_field_type || ($question_data->fvf_main_field_type && !in_array($question_data->fvf_main_field_type,$noSettingAnsType)) ):
        ?>
        <div class="btn-group">
            <button type="button" class="btn btn-sm btn-outline-primary settings-btn" data-field-id="<?= $field_id; ?>" data-answer-type="<?= $answer_type; ?>" 
            <?=empty($question_data->fvf_main_field_id) ? 'disabled style="color:grey;border-color:grey;"' : '';?> >
                <i class="la la-cog"></i>
            </button>
        </div>
        <?php elseif($question_data->fvf_main_field_type == 'ExternalApi'): ?>
            <div class="btn-group">
                <a href="<?=site_url();?>admin/formviaform/question/external/add/<?=$question_data->fvf_main_form_id;?>/<?=$question_data->fvf_section_id;?>/<?=$field_id;?>?backurl=<?=urlencode(current_url());?>" class="btn btn-sm btn-outline-primary" title="Add API Configuration" data-toggle="tooltip">
                    <i class="la la-cog"></i>
                </a>
            </div>
        <?php endif; ?>
        <div class="btn-group">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="return showInformationSettings('<?=$field_id;?>')" <?=empty($question_data->fvf_main_field_id) ? 'disabled style="color:grey;border-color:grey;"' : '';?>>
                <i class="la la-info"></i>
            </button>
        </div>
    </td>
    <td>
        <?php if(!empty($question_data->fvf_main_field_id)):?>
            <?php if($allowQuestionCreation){ ?>
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-outline-primary cloneQuestion" data-field-id="<?=$field_id;?>" title="Clone Question">
                    <i class="la la-clone"></i>
                </button>
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="return deleteQuestion(<?=$field_id;?>)" >
                    <i class="la la-trash"></i>
                </button>
            </div>
            <?php if($question_data && $question_data->fvf_main_field_type == 'Dropdown'):?>
                <a type="button" class="btn btn-sm btn-outline-primary" href="<?=site_url();?>admin/formviaform/option/question/add/<?=$field_id;?>?redirect=<?= urlencode(current_url()); ?>" target="_blank" rel="noopener noreferrer">
                    <i class="la la-plus" alt="Add Dropdown Questions"></i>
                </a>
            <?php endif;?>
            <?php } ?>
        <?php else: ?>
            <!-- //@kiran@06032026 -->
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="return deleteQuestion('<?=$field_id;?>')" >
                    <i class="la la-trash"></i>
                </button>
            </div>
            <!-- end@kiran -->
        <?php endif;?>
    </td>
</tr>