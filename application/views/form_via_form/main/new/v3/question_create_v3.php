<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
$this->load->view('layout/header');
?>
<style>
.btn.btn-white {
    background-color: #fff;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 400;
    color: #6C7D91;
    padding: 9.5px 8px !important;
    text-transform: uppercase;
    height: 38px;
    width: 75px;
    margin-top: 0px;
}
.form-section-name{
    text-align: center;color: #45464E;margin-bottom: 0px; word-break: break-all; width: 65%; margin-left: 80px;margin-top:10px;
}

/* Improved table styling */
.m-portlet__body {
    padding: 10px !important;
}

.table-bordered {
    border: 1px solid #ebedf2 !important;
}

.table-bordered th {
    border: 1px solid #ebedf2 !important;
    background-color: #f7f8fa;
    font-weight: 600;
    color: #575962;
    vertical-align: middle;
    padding: 12px 15px;
}

.table-bordered td {
    border: 1px solid #ebedf2 !important;
    padding: 12px 15px;
    vertical-align: middle;
}

.table thead th {
    border-bottom: 2px solid #ebedf2 !important;
}

.table tbody tr:hover {
    background-color: #f9f9f9;
}

/* Form controls styling */
.form-control {
    border: 1px solid #d9d9d9;
    border-radius: 4px;
    padding: 8px 12px;
}

.form-control:focus {
    border-color: #716aca;
    box-shadow: 0 0 0 0.2rem rgba(113, 106, 202, 0.25);
}

textarea.form-control {
    resize: vertical;
    min-height: 80px;
}

select.form-control {
    height: 40px;
}

/* Table responsive - Fixed scrolling */
.table-responsive {
    max-height: 500px;
    overflow-y: auto;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #ebedf2;
    border-radius: 4px;
}

/* Button spacing improvements */
.btn {
    margin-bottom: 5px;
}

/* Card/portlet border improvements */
.m-portlet {
    border: 1px solid #ebedf2;
    box-shadow: 0 1px 15px 1px rgba(69, 65, 78, 0.08);
}

.m-portlet__head {
    border-bottom: 1px solid #ebedf2;
    padding-bottom: 15px !important;
    margin-bottom: 10px;
}

/* Fix footer styling */
tfoot tr td {
    background-color: #f8f9fa;
    border-top: 2px solid #dee2e6 !important;
}

/* Row number styling */
.row-number {
    font-weight: bold;
    color: #575962;
    text-align: center;
    user-select: none;
}

/* Error styling */
.question-error {
    color: #dc3545;
    font-size: 12px;
}

/* Empty table message */
.empty-table-message {
    text-align: center;
    padding: 30px !important;
    color: #6c757d;
    font-style: italic;
}
</style>

<div class="m-content p-3">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head p-3" style="margin-bottom: 15px;">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;">
                    <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-white back-btn float-left mr-3"> 
                        <i class="la la-arrow-left"></i> Back 
                    </a>
                    
                    <button id="addQuestionBtn" class="btn btn-secondary float-right ml-3">
                        <i class="la la-plus"></i> Add Questions
                    </button>

                    <a href="<?= site_url(); ?>admin/formviaform/main/field/questions/<?= $fvf_section_id ?>/<?= $fvf_main_form_id; ?>?redirect=<?= urlencode(current_url()); ?>" class="btn btn-secondary ml-3 change-previewbtn float-right"> 
                        <i class="la la-exchange"></i> Change Preview
                    </a>

                    <h5 class="form-section-name"><?= $formData->fvf_main_form_name; ?> > <?= $sectionData->fvf_section_name ?></h5>
                </div>
            </div>
        </div>
        <div class="m-portlet__body p-4">
            <div class=""> <!--table-responsive-->
                <form action="<?= site_url(); ?>admin/formviaform/main/v3/question-store/<?= $form_id; ?>/<?= $section_id; ?>" method="post" id="questionCreateFormV3">
                    <input type="hidden" name="form_id" value="<?= $form_id; ?>">
                    <input type="hidden" name="section_id" value="<?= $section_id; ?>">
                    <table id="questionsTable" class="table table-bordered m-0" style="width:100%; border-collapse: separate; border-spacing: 0;">
                        <thead>
                            <tr>
                                <th style="width: 10%; border-right: 1px solid #dee2e6 !important;">Field ID</th>
                                <th style="width: 38%; border-right: 1px solid #dee2e6 !important;">Question</th>
                                <th style="width: 18%; border-right: 1px solid #dee2e6 !important;">Answer Types</th>
                                <th style="width: 15%;border-right: 1px solid #dee2e6 !important;">Universal Tag ID</th>
                                <th style="width: 10%; border-right: 1px solid #dee2e6 !important;">Settings</th>
                                <th style="width: 10%;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="questionsTableBody">
                            <?php
                            // Load existing questions if any
                            if (isset($existing_questions) && !empty($existing_questions)) {
                                foreach ($existing_questions as $index => $question) {
                                    $data['row_number'] = $index + 1;
                                    $data['question_data'] = $question;
                                    $this->load->view('form_via_form/main/new/v3/question_row_template', $data);
                                }
                            } else {
                                // Show empty message
                                ?>
                                <tr id="emptyRowMessage" class="empty-table-message">
                                    <td colspan="6">
                                        No questions added yet. Click 'Add Questions' to get started.
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                        <tfoot id="tableFooter" style="display: <?= (isset($existing_questions) && !empty($existing_questions)) ? 'table-footer-group' : 'none'; ?>;">
                            <tr>
                                <td colspan="6" class="text-center py-3" style="border-top: 2px solid #dee2e6 !important;">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="la la-save"></i> Save Questions
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary ml-2" id="cancelBtn">
                                        <i class="la la-times"></i> Cancel
                                    </button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$this->load->view('layout/footer');
$this->load->view("layout/newDesignJsCss");
$this->load->view('layout/DatatableJsCss');
?>

<script>
$(document).ready(function() {
    // Base URL for AJAX calls
    const baseUrl = '<?= site_url(); ?>';

    // Initialize Select2 for existing answer type dropdowns
    initializeSelect2();
    
    // Function to add new row via AJAX
    function addNewRow() {
        const currentRowCount = $('#questionsTableBody tr:not(#emptyRowMessage)').length;
        const nextRowNumber = currentRowCount + 1;
        
        $.ajax({
            url: baseUrl + 'admin/form_via_form/v3/FormQuestionCreateController/get_question_row_template',
            type: 'POST',
            data: { row_number: nextRowNumber },
            beforeSend: function() {
                $('#addQuestionBtn').html('<i class="la la-spinner la-spin"></i> Adding...').prop('disabled', true);
            },
            success: function(response) {
                // Remove empty row message if it exists
                $('#emptyRowMessage').remove();
                
                // Append new row
                $('#questionsTableBody').append(response);

                // Initialize Select2 for the new dropdown
                initializeSelect2();
                
                // Show footer if this is the first row
                if (currentRowCount === 0) {
                    $('#tableFooter').show();
                }
                
                // Update UI
                updateRowNumbers();
                updateStripedRows();
                
                // Get the new row's field ID
                const newRow = $('#questionsTableBody tr:last');
                const fieldId = newRow.data('field-id');
                
                // Scroll to new row
                newRow[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                
                // Highlight new row
                highlightRow(fieldId);
                
                // Focus on question textarea
                newRow.find('.question-text').focus();
                
                console.log('Added new row with Field ID:', fieldId);
            },
            error: function(xhr, status, error) {
                alert('Error adding question row. Please try again.');
                console.error('AJAX Error:', error);
            },
            complete: function() {
                $('#addQuestionBtn').html('<i class="la la-plus"></i> Add Questions').prop('disabled', false);
            }
        });
    }
    
    // Function to update row numbers (display order)
    function updateRowNumbers() {
        $('#questionsTableBody tr:not(#emptyRowMessage)').each(function(index) {
            const newRowNumber = index + 1;
            const $row = $(this);
            
            // Update display row number
            $row.attr('data-row-index', newRowNumber);
            
            // Update button data attributes
            $row.find('.settings-btn').attr('data-row', newRowNumber);
            $row.find('.answer-type').attr('data-row', newRowNumber);
        });
    }
    
    // Function to update striped rows
    function updateStripedRows() {
        $('#questionsTableBody tr:not(#emptyRowMessage)').each(function(index) {
            if (index % 2 === 0) {
                $(this).css('background-color', '#f8f9fa');
            } else {
                $(this).css('background-color', 'white');
            }
        });
    }
    
    // Function to highlight a row by field ID
    function highlightRow(fieldId) {
        const $row = $(`#row_${fieldId}`);
        $row.css('background-color', '#e8f4fd');
        setTimeout(() => {
            const index = $row.index();
            if (index % 2 === 0) {
                $row.css('background-color', '#f8f9fa');
            } else {
                $row.css('background-color', 'white');
            }
        }, 1500);
    }
    
    // Event Listeners
    $('#addQuestionBtn').click(function() {
        addNewRow();
    });
    
    $('#cancelBtn').click(function() {
        if (confirm('Are you sure you want to cancel? All unsaved questions will be lost.')) {
            $('#questionsTableBody').empty();
            $('#questionsTableBody').append(`
                <tr id="emptyRowMessage" class="empty-table-message">
                    <td colspan="6">
                        No questions added yet. Click 'Add Questions' to get started.
                    </td>
                </tr>
            `);
            $('#tableFooter').hide();
        }
    });
    
    // Form validation
    $('#questionCreateFormV3').submit(function(e) {
        let isValid = true;
        let firstError = null;
        
        // Validate each question text
        $('.question-text').each(function() {
            const $textarea = $(this);
            const $errorDiv = $textarea.siblings('.question-error');
            const fieldId = $textarea.closest('tr').data('field-id');
            
            if ($textarea.val().trim() === '') {
                isValid = false;
                $errorDiv.text('Question text is required').show();
                $textarea.addClass('is-invalid');
                
                if (!firstError) {
                    firstError = $textarea;
                }
                
                console.log('Validation failed for Field ID:', fieldId);
            } else {
                $errorDiv.hide();
                $textarea.removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required question fields.');
            if (firstError) {
                firstError.focus();
                firstError.closest('tr')[0].scrollIntoView({ behavior: 'smooth' });
            }
        } else {
            // Log form data before submission
            console.log('Form submitted with data:');
            const formData = [];
            $('#questionsTableBody tr:not(#emptyRowMessage)').each(function() {
                const fieldId = $(this).data('field-id');
                const name = $(this).find('.question-text').val();
                const type = $(this).find('.answer-type').val();
                const tagId = $(this).find('.tag-id').val();
                
                formData.push({
                    field_id: fieldId,
                    name: name,
                    type: type,
                    tag_id: tagId
                });
            });
            console.table(formData);
        }
    });
    
    // Remove error when user starts typing
    $(document).on('input', '.question-text', function() {
        $(this).removeClass('is-invalid');
        $(this).siblings('.question-error').hide();
    });
    
    // Keyboard shortcut
    $(document).keydown(function(e) {
        if (e.ctrlKey && e.key === 'Enter') {
            e.preventDefault();
            addNewRow();
        }
    });
    
    // Initialize striped rows
    updateStripedRows();

    // Function to format Select2 options with icons
    function formatAnswerTypeOption(option) {
        if (!option.id) {
            return option.text;
        }
        const iconUrl = $(option.element).data('rel');
        if (iconUrl) {
            return $(
                '<span><img src="' + iconUrl + '" style="width: 16px; height: 16px; margin-right: 8px; vertical-align: middle;">' + option.text + '</span>'
            );
        }
        return option.text;
    }

    // Function to initialize Select2 for answer types
    function initializeSelect2() {
        $('.answer-type').select2({
            templateResult: formatAnswerTypeOption,
            templateSelection: formatAnswerTypeOption,
            width: '100%',
            placeholder: 'Select answer type',
            allowClear: false,
            escapeMarkup: function(m) {
                return m;
            }
        });
    }

});
</script>

<script>
    $(document).on('click', '.settings-btn', function() {
        const $btn = $(this);
        const fieldId = $btn.data('field-id');
        const answerType = $('#row_' + fieldId).find('.answer-type').val();
        
        // Show loading
        $btn.html('<i class="la la-spinner la-spin"></i> Loading...').prop('disabled', true);

        // Check if modal already exists and is open
        const existingModal = $('#settingsModal_' + fieldId);
        if (existingModal.length && existingModal.hasClass('show')) {
            existingModal.modal('show');
            $btn.html('<i class="la la-cog"></i> Settings').prop('disabled', false);
            return;
        }
        
        // Remove existing modal if any
        $('.modal-backdrop').remove();
        $('.modal').remove();

        // Load settings via AJAX
        $.ajax({
            url: site_url + 'admin/form_via_form/v3/FormQuestionCreateController/get_answer_settings/' + fieldId,
            type: 'POST',
            data: {
                field_id: fieldId,
                answer_type: answerType
            },
            success: function(response) {
                
                // Append modal to body
                $('body').append(response);
                
                // Initialize modal
                const modal = $('#settingsModal_' + fieldId);
                
                // Initialize Select2 in modal if exists
                if ($.fn.select2) {
                    modal.find('.m-select2').select2({
                        width: '100%'
                    });
                }
                
                // Initialize color pickers
                modal.find('.color-picker').each(function() {
                    $(this).attr('type', 'color');
                });
                
                // Remove option row functionality
                modal.on('click', '.remove-option-row', function() {
                    if (confirm('Are you sure you want to remove this option?')) {
                        $(this).closest('tr').remove();
                    }
                });
                
                // Show modal
                modal.modal('show');
                
                // Handle modal hidden event
                modal.on('hidden.bs.modal', function() {
                    $(this).remove();
                    $('.modal-backdrop').remove();
                });
                
                // Save settings button
                modal.find('.save-settings-btn').click(function() {
                    saveSettings(fieldId, answerType, modal);
                });
                
                // Reset button
                $btn.html('<i class="la la-cog"></i> Settings').prop('disabled', false);
            },
            error: function(xhr, status, error) {
                alert('Error loading settings: ' + error);
                $btn.html('<i class="la la-cog"></i> Settings').prop('disabled', false);
            }
        });
    });

    // Function to save settings
    function saveSettings(fieldId, answerType, modal) {
        const formData = new FormData();
        
        // Collect all form data from modal
        modal.find('input, select, textarea').each(function() {
            const $input = $(this);
            const name = $input.attr('name');
            const value = $input.val();
            const type = $input.attr('type');
            
            if (name) {
                if (type === 'file') {
                    // Handle file inputs
                    const files = $input[0].files;
                    if (files.length > 0) {
                        formData.append(name, files[0]);
                    }
                } else if (type === 'checkbox' || type === 'radio') {
                    if ($input.is(':checked')) {
                        formData.append(name, value || '1');
                    }
                } else {
                    formData.append(name, value || '');
                }
            }
        });
        
        // Add field ID and answer type
        formData.append('field_id', fieldId);
        formData.append('answer_type', answerType);
        
        // Show saving indicator
        const saveBtn = modal.find('.save-settings-btn');
        saveBtn.html('<i class="la la-spinner la-spin"></i> Saving...').prop('disabled', true);
        
        // Send data via AJAX
        $.ajax({
            url: site_url + 'admin/form_via_form/v3/FormQuestionCreateController/save_answer_settings',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const result = JSON.parse(response);
                if (result.success) {
                    // Show success message
                    showToast('Success', 'Settings saved successfully!', 'success');
                    
                    // Close modal after delay
                    setTimeout(function() {
                        modal.modal('hide');
                    }, 1000);
                } else {
                    showToast('Error', result.message || 'Failed to save settings', 'error');
                    saveBtn.html('<i class="la la-save"></i> Save Settings').prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                showToast('Error', 'Failed to save settings: ' + error, 'error');
                saveBtn.html('<i class="la la-save"></i> Save Settings').prop('disabled', false);
            }
        });
    }

    // Toast notification function
    function showToast(title, message, type = 'info') {
        // You can implement your own toast notification or use an existing one
        alert(message); // Simple alert for now
    }
</script>

<script>
function deleteQuestion(question_id_delete) {
    Swal.fire({
        title: 'Are you sure?',
        html: "<b>Do you really want to delete this Question?</b>",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: site_url + "admin/form_via_form/v3/FormQuestionCreateController/deleteQuestion",
                data: { question_id: question_id_delete },
                dataType: 'json', // Expect JSON response
                success: function(response) {
                    // Check the success flag from the response
                    if (response.success) {
                        Swal.fire(
                            'Deleted!',
                            response.message || 'Question deleted successfully.',
                            'success'
                        ).then(() => {
                            // Optionally reload or remove the question from UI
                            window.location.reload();
                            // OR: Remove the question element from DOM
                            //$('#row' + question_id_delete).remove();
                        });
                    } else {
                        Swal.fire(
                            'Error!',
                            response.message || 'Failed to delete question.',
                            'error'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire(
                        'Error!',
                        'An error occurred while deleting question. Please try again.',
                        'error'
                    );
                }
            });
        }
    });
}
</script>

<script>
    function showInformationSettings(fieldId){
        if(!fieldId){
            return false;
        }
        const answerType = $('#row_' + fieldId).find('.answer-type').val();

        // Remove existing modal if any
        $('.modal-backdrop').remove();
        $('.modal').remove();

        // Load settings via AJAX
        $.ajax({
            url: site_url + 'admin/form_via_form/v3/FormQuestionCreateController/get_information_settings/' + fieldId,
            type: 'POST',
            data: {
                field_id: fieldId,
                answer_type: answerType
            },
            success: function(response) {
                
                // Append modal to body
                $('body').append(response);
                
                // Initialize modal
                const modal = $('#informationModal_' + fieldId);
                
                // Initialize Select2 in modal if exists
                if ($.fn.select2) {
                    modal.find('.m-select2').select2({
                        width: '100%'
                    });
                }
                
                // Show modal
                modal.modal('show');
                
                // Handle modal hidden event
                modal.on('hidden.bs.modal', function() {
                    $(this).remove();
                    $('.modal-backdrop').remove();
                });
                
                // Save settings button
                modal.find('.save-information-btn').click(function() {
                    saveInformationSettings(fieldId, answerType, modal);
                });

            },
            error: function(xhr, status, error) {
                alert('Error loading settings: ' + error);
            }
        });
    }
    function saveInformationSettings(fieldId, answerType, modal){
        
    }
</script>