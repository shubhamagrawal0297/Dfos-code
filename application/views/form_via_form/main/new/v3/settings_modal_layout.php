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
        padding-left: 0 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }
    .settingsModalDiv.show {
        padding-top: 72px !important;
        padding-bottom: 16px !important;
        display: flex !important;
        align-items: flex-start !important;
        justify-content: center !important;
        overflow: hidden !important;
    }
    .settingsModalDiv .modal-dialog {
        max-width: 90% !important;
        margin: 0 auto !important;
        width: calc(100% - 32px) !important;
        transform: none !important;
        top: 0 !important;
    }
    .settingsModalDiv .modal-content {
        margin: 0 !important;
        max-width: 100% !important;
        max-height: calc(100vh - 72px);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .settingsModalDiv .modal-header,
    .settingsModalDiv .modal-footer {
        flex: 0 0 auto;
    }
    .settingsModalDiv .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        max-height: none;
    }
    @media (max-width: 575.98px) {
        .settingsModalDiv.show {
            padding-top: 12px !important;
            padding-bottom: 8px !important;
        }
        .settingsModalDiv .modal-dialog {
            max-width: calc(100% - 16px) !important;
            margin: 0 auto !important;
            width: calc(100% - 16px) !important;
        }
        .settingsModalDiv .modal-content {
            max-height: calc(100vh - 20px);
        }
    }
    .select2-dropdown {
        z-index:99999 !important;
    }
    .table-bordered th, .table-bordered td {
        border-left: 1px solid #E1E2E9 !important;
        border-right: 1px solid #E1E2E9 !important;
        border-top: 1px solid #E1E2E9 !important;
        border-bottom: 1px solid #E1E2E9 !important;
    }
</style>
<div class="modal fade settingsModalDiv" id="settingsModal_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1" role="dialog" aria-labelledby="settingsModalLabel_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="settingsModalLabel_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>">
                    <i class="la la-cog"></i> <?= htmlspecialchars($modal_title ?? 'Question', ENT_QUOTES, 'UTF-8'); ?> Settings
                    <span class="badge badge-info ml-2"><?= htmlspecialchars($answer_type ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body p-0">
                <div class="settings-tabs-container mb-4" style="min-height: auto;">
                    <form id="optionSettingsForm_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" 
                        class="option-settings-form" 
                        action="<?= site_url('admin/form_via_form/v3/FormQuestionCreateController/saveQuestionOptions'); ?>" 
                        method="POST" 
                        enctype="multipart/form-data">
                        
                        <!-- Hidden field for question/field ID -->
                        <input type="hidden" name="field_id" value="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>">
                        
                        <!-- CSRF token if needed -->
                        <?php if (isset($this->security)): ?>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <?php endif; ?>
                        
                        <!-- Answer type for identification -->
                        <input type="hidden" name="answer_type" value="<?= htmlspecialchars($answer_type ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                        <!-- Deleted option id's -->
                        <input type="hidden" name="removed_option_ids" value="">
                            
                        <?= $modal_content ?? ''; ?>

                    </form>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="la la-times"></i> Close
                </button>
                <?php if($allowQuestionCreation){ ?>
                <button type="button" class="btn btn-primary save-settings-btn" 
                        onclick="saveQuestionOptions('<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>')" 
                        data-form-id="optionSettingsForm_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>">
                    <i class="la la-save"></i> Save Settings
                </button>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<script>
    $(document)
        .off('shown.bs.modal.settingsModalFix', '.settingsModalDiv')
        .on('shown.bs.modal.settingsModalFix', '.settingsModalDiv', function() {
        $(this).scrollTop(0);
        $(this).find('.modal-body').scrollTop(0);
    });
</script>

<script>
    // Form submission handler
    function saveQuestionOptions(fieldId) {
        var formId = 'optionSettingsForm_' + fieldId;
        var $form = $('#' + formId);
        var answer_type = `<?= htmlspecialchars($answer_type ?? '', ENT_QUOTES, 'UTF-8'); ?>`;
        
        if (!$form.length) {
            console.error('Form not found: ' + formId);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Form not found. Please refresh the page.',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Show loading state
        var $saveBtn = $('.save-settings-btn[data-form-id="' + formId + '"]');
        var originalText = $saveBtn.html();
        $saveBtn.html('<i class="la la-spinner la-spin"></i> Saving...').prop('disabled', true);
        
        // Validate form
        if(answer_type == 'Dropdown' || answer_type == 'Radio' || answer_type == 'Checkbox'){
            var isValid = validateOptionsForm(fieldId);
            if (!isValid) {
                $saveBtn.html(originalText).prop('disabled', false);
                return;
            }
        }
        
        // Create FormData for file uploads
        var formData = new FormData($form[0]);
        
        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                // Restore button state
                $saveBtn.html(originalText).prop('disabled', false);
                
                if (response && response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Settings saved successfully.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Close modal after success
                    setTimeout(function() {
                        $('#settingsModal_' + fieldId).modal('hide');
                        
                        // Optionally refresh or update UI
                        if (typeof reloadQuestionList === 'function') {
                            reloadQuestionList();
                        }
                    }, 1500);
                    
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: (response && response.message) || 'Failed to save settings.',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                $saveBtn.html(originalText).prop('disabled', false);
                
                // Try to parse error response
                var errorMsg = 'An error occurred while saving settings. Please try again.';
                try {
                    var jsonResponse = JSON.parse(xhr.responseText);
                    if (jsonResponse && jsonResponse.message) {
                        errorMsg = jsonResponse.message;
                    }
                } catch (e) {
                    // If not JSON, check for HTML error
                    if (xhr.status === 404) {
                        errorMsg = 'The requested page was not found (404). Please check the URL.';
                    } else if (xhr.status === 500) {
                        errorMsg = 'Server error (500). Please contact administrator.';
                    }
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error ' + xhr.status,
                    text: errorMsg,
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    // Form validation function
    function validateOptionsForm(fieldId) {
        var isValid = true;
        var errorMessages = [];
        
        // Check if at least one option is filled
        var optionCount = 0;
        var hasValidOption = false;
        
        $('input[name^="answer_option"]').each(function() {
            optionCount++;
            if ($(this).val().trim() !== '') {
                hasValidOption = true;
            }
        });
        
        if (optionCount === 0 || !hasValidOption) {
            errorMessages.push('Please add at least one valid option.');
            isValid = false;
        }
        
        if (!isValid) {
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                html: errorMessages.join('<br>'),
                confirmButtonText: 'OK'
            });
        }
        
        return isValid;
    }

    $(document).off('click.removeOptionRow', '.remove-option-row').on('click.removeOptionRow', '.remove-option-row', function(e) {
        var $btn = $(this);
        var option_id = $btn.data('option-id');
        
        Swal.fire({
            title: 'Are you sure?',
            html: "<b>Do you really want to delete this Option?</b>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancel',
            confirmButtonText: 'Yes',
        }).then((result) => {
            if (result.isConfirmed) {
                var $form = $btn.closest('form');
                var $removedContainer = $form.find('[name="removed_option_ids"]');
                
                var currentValue = $removedContainer.val();
                var removedIds = currentValue ? currentValue.split(',') : [];
                
                if (option_id && removedIds.indexOf(option_id.toString()) === -1) {
                    removedIds.push(option_id.toString());
                    $removedContainer.val(removedIds.join(','));
                }
                
                $btn.closest('tr').remove();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: 'Option has been removed.',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    });

    //@kiran@27012026#conditionalsectionopen - show/hide next section dropdown
    $(".isConditionalSectionQn").on('change',function(e) {
        if($(this).is(':checked')){
            //show next section dropdown
            $(".next_section_dropdown").show(); 
        }else{
            //hide next section dropdown
            $(".next_section_dropdown").hide(); 
            $(".next_section_dropdown").val('');
        }
    });
    //end@kiran

</script>