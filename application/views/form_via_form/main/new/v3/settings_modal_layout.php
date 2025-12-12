<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
// Common modal layout for all answer type settings
// Variables to pass:
// - $field_id: The field ID
// - $answer_type: The answer type (Radio, Checkbox, Dropdown, etc.)
// - $modal_title: Modal title
// - $modal_content: The specific settings content for this answer type
?>
<style>
    .settingsModalDiv{
        max-width: 100% !important;
        margin:0 !important;
        padding-left:15px;
        margin-top:10px !important;
        margin-bottom:10px !important;
    }
    .m-checkbox > span{
        top:-15px;
    }
</style>
<div class="modal fade settingsModalDiv" id="settingsModal_<?= $field_id; ?>" tabindex="-1" role="dialog" aria-labelledby="settingsModalLabel_<?= $field_id; ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="max-width: 90% !important; 0 auto !important;margin-top:0 !important;margin-bottom:0 !important;">
        <div class="modal-content" style="margin:0 !important; max-width: 100% !important;">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="settingsModalLabel_<?= $field_id; ?>">
                    <i class="la la-cog"></i> <?= $modal_title; ?> Settings
                    <span class="badge badge-info ml-2"><?= $answer_type; ?></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body p-0">
                <div class="settings-tabs-container" style="min-height: 400px;">
                    <?= $modal_content; ?>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="la la-times"></i> Close
                </button>
                <button type="button" class="btn btn-primary save-settings-btn" data-field-id="<?= $field_id; ?>">
                    <i class="la la-save"></i> Save Settings
                </button>
            </div>
        </div>
    </div>
</div>