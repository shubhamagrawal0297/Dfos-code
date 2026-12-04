<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
$this->load->view('layout/header');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<?php

$questionJsonMap = [];
if (!empty($existing_questions)) {
    foreach ($existing_questions as $sectionQuestion) {
        $questionId = trim((string) ($sectionQuestion->fvf_main_field_id ?? ''));
        if ($questionId === '' || !ctype_digit($questionId)) {
            continue;
        }
        $questionJsonMap[$questionId] = '';
    }
}
$questionJsonText = json_encode($questionJsonMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
if ($questionJsonText === false) {
    $questionJsonText = '{}';
}
?>
<style>
.swal2-container {
    z-index: 20000;
}
.swal2-popup.sf-status-swal .swal2-icon {
    display: none !important;
}
.swal2-popup .sf-status-popup__title,
.swal2-popup .sf-status-popup__text,
.swal2-popup .sf-status-popup__badge {
    text-align: center;
}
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

/*@kiran@21072026#fvfMobilePreviewDrawer - Mobile Preview: converted from a centered modal to a right-docked
slide-over panel (matches the SafetyCulture-style drawer), with a dimmed backdrop over the rest of the page.*/
.fvf-mobile-preview-modal {
    position: fixed;
    z-index: 999999;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    background-color: rgba(15, 23, 42, 0);
    box-sizing: border-box;
    display: flex;
    align-items: stretch;
    justify-content: flex-end;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.25s ease, background-color 0.25s ease, visibility 0.25s ease;
}
.fvf-mobile-preview-modal.is-open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    background-color: rgba(15, 23, 42, 0.45);
}
.fvf-mobile-preview-modal-content {
    background-color: #fefefe;
    margin: 0;
    border: none;
    border-left: 1px solid #d1d5db;
    /*@kiran@21072026#fvfMobilePreviewNarrowPanel - Snugged to the phone's rendered width (~287px after the
    0.7 zoom) plus a small breathing margin, instead of the previous 460px which left a wide empty gutter.*/
    width: 340px;
    max-width: 92vw;
    height: 100%;
    max-height: 100%;
    border-radius: 0;
    position: relative;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: -18px 0 40px rgba(15, 23, 42, 0.18);
    transform: translateX(100%);
    transition: transform 0.28s ease;
}
.fvf-mobile-preview-modal.is-open .fvf-mobile-preview-modal-content {
    transform: translateX(0);
}
.fvf-mobile-preview-modal-header {
    /*@kiran@21072026#fvfMobilePreviewHideHeader - Hidden so the mobile view gets the full panel height.
    Click outside the panel (on the dimmed backdrop) to close it.*/
    display: none;
}
.fvf-mobile-preview-modal-title-wrap {
    min-width: 0;
    flex: 1;
}
.fvf-mobile-preview-modal-label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: 2px;
}
.fvf-mobile-preview-modal-title {
    margin: 0;
    font-size: 17px;
    font-weight: 600;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.fvfMobilePreviewBodyContent {
    /*@kiran@21072026#fvfMobilePreviewScrollFix - The phone is sized to safely fit almost every screen (see
    .mobile-preview-phone), so this outer scroll is mainly a fallback for very short browser windows: it lets
    the whole popup scroll to reveal the rest of the phone (including its bottom buttons) if needed.*/
    overflow-y: auto;
    overflow-x: hidden;
    flex: 1;
    min-height: 0;
    padding: 16px 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    -webkit-overflow-scrolling: touch;
}
.fvfMobilePreviewBodyContent::-webkit-scrollbar {
    width: 6px;
}
.fvfMobilePreviewBodyContent::-webkit-scrollbar-thumb {
    background: rgba(40, 53, 147, 0.25);
    border-radius: 999px;
}
.fvfMobilePreviewBodyContent .mobile-preview-layout {
    width: 100%;
}
body.fvf-mobile-preview-open {
    overflow: hidden;
}
.fvf-mobile-preview-close {
    color: #64748b;
    font-size: 28px;
    font-weight: bold;
    line-height: 1;
    cursor: pointer;
    flex-shrink: 0;
    padding-left: 8px;
}
.fvf-mobile-preview-close:hover {
    color: #111827;
}
.section-question-json-output {
    margin: 0;
    padding: 16px;
    border: 1px solid #E8EAEF;
    border-radius: 10px;
    background: #F8FAFC;
    color: #45464E;
    font-size: 13px;
    white-space: pre-wrap;
    word-break: break-word;
}
</style>

<div class="m-content p-3">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head p-3" style="margin-bottom: 15px;">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;">
                    <a href="<?= !empty($sections_back_url) ? $sections_back_url : site_url('admin/formviaform/main/field/sections/' . $form_id); ?>" class="btn btn-white back-btn float-left mr-3"> 
                        <i class="la la-arrow-left"></i> Back 
                    </a>
                    
                    <button type="button" class="btn btn-primary float-right ml-3 fvfMobilePreviewBtn">
                        <i class="la la-mobile"></i> Mobile Preview
                    </button>
                    <button type="button" id="section-question-json-btn" class="btn btn-secondary ml-3 change-previewbtn float-right">JSON</button>
                    
                    <?php if($allowQuestionCreation){ ?>
                    <a href="<?= site_url(); ?>admin/formviaform/main/field/questions/<?= $section_id ?>/<?= $form_id; ?>?redirect=<?= urlencode(current_url()); ?>" class="btn btn-secondary ml-3 change-previewbtn float-right"> 
                        <i class="la la-exchange"></i>
                        <span style="vertical-align: super;margin-left: 6px;">Reorder</span>
                    </a>
                    <a href="<?= site_url(); ?>admin/formviaform/main/field/customized-ui/<?= $section_id; ?>/<?= $form_id; ?>?redirect=<?= urlencode(current_url()); ?>" class="btn btn-secondary ml-3 change-previewbtn float-right"> <img src="<?= base_url(); ?>assets/image_used/arrow-3.svg">Customized View</a>
                    <?php } ?>

                    <h5 class="form-section-name"><?= $formData->fvf_main_form_name; ?> > <?= $sectionData->fvf_section_name ?></h5>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body p-4">
            <div class=""> <!--table-responsive-->
                <form action="<?= site_url(); ?>admin/form_via_form/v3/FormQuestionCreateController/storeQuestion/<?= $form_id; ?>/<?= $section_id; ?>" method="post" id="questionCreateFormV3">
                    <input type="hidden" name="form_id" value="<?= $form_id; ?>">
                    <input type="hidden" name="section_id" value="<?= $section_id; ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <table id="questionsTable" class="table table-bordered m-0" style="width:100%; border-collapse: separate; border-spacing: 0;">
                        <thead>
                            <tr>
                                <th style="width: 10%; border-right: 1px solid #dee2e6 !important;">Field ID</th>
                                <th style="width: 35%; border-right: 1px solid #dee2e6 !important;">Question</th>
                                <th style="width: 20%; border-right: 1px solid #dee2e6 !important;">Answer Types</th>
                                <th style="width: 15%;border-right: 1px solid #dee2e6 !important;">Universal Tag ID</th>
                                <th style="width: 10%; border-right: 1px solid #dee2e6 !important;">Settings</th>
                                <th style="width: 15%;">Action</th>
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
                        <tfoot id="tableFooter" style="display: table-footer-group;">
                            <tr>
                                <td colspan="6" class="text-left py-3" style="border-top: 2px solid #dee2e6 !important;">
                                    <?php if($allowQuestionCreation){ ?>
                                    <?php $hasQuestions = isset($existing_questions) && !empty($existing_questions); ?>
                                    <button type="submit" class="btn btn-primary" id="saveQuestionsBtn" <?= $hasQuestions ? '' : 'disabled'; ?>>
                                        <i class="la la-save"></i> Save Questions
                                    </button>
                                    <button type="button" class="btn btn-secondary float-right ml-3 addQuestionBtn" style="border: 1px solid lightgrey;">
                                        <i class="la la-plus"></i> Add Questions
                                    </button>
                                    <?php } ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                    <p class="mt-2"><strong>Note : </strong>The settings and info icons become available only after you save the question.</p>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="section-question-json-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Question JSON</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <pre id="section-question-json-output" class="section-question-json-output"><?= htmlspecialchars($questionJsonText, ENT_QUOTES, 'UTF-8'); ?></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" id="section-question-json-copy">Copy</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div id="fvfMobilePreviewModal" class="fvf-mobile-preview-modal">
    <div class="fvf-mobile-preview-modal-content">
        <div class="fvf-mobile-preview-modal-header">
            <div class="fvf-mobile-preview-modal-title-wrap">
                <span class="fvf-mobile-preview-modal-label">Checksheet Preview</span>
                <h5 class="fvf-mobile-preview-modal-title" title="<?= htmlspecialchars($formData->fvf_main_form_name); ?>"><?= htmlspecialchars($formData->fvf_main_form_name); ?></h5>
            </div>
            <span class="fvf-mobile-preview-close" title="Close">&times;</span>
        </div>
        <div class="fvfMobilePreviewBodyContent"></div>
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

    $(document).on('click', '#section-question-json-btn', function() {
        $('#section-question-json-modal').modal('show');
    });

    $(document).on('click', '#section-question-json-copy', function() {
        var output = document.getElementById('section-question-json-output');
        if (!output) {
            return;
        }
        var text = output.textContent || '';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text);
            return;
        }
        var area = document.createElement('textarea');
        area.value = text;
        document.body.appendChild(area);
        area.select();
        document.execCommand('copy');
        area.remove();
    });

    //@kiran@31072026#fvfSaveQuestionsScrollRestore - After Save Questions, scroll to last added/updated question
    const scrollTargetKey = 'fvfQuestionCreateScrollTarget_<?= (int)$form_id; ?>_<?= (int)$section_id; ?>';
    let lastTouchedFieldId = null;
    let lastTouchedQuestionText = '';

    function restoreScrollToLastQuestion() {
        let target = null;
        try {
            const raw = sessionStorage.getItem(scrollTargetKey);
            if (!raw) {
                return;
            }
            sessionStorage.removeItem(scrollTargetKey);
            target = JSON.parse(raw);
        } catch (e) {
            return;
        }
        if (!target) {
            return;
        }

        setTimeout(function() {
            let $row = $();
            const fieldId = target.fieldId ? String(target.fieldId) : '';
            const questionText = target.questionText ? String(target.questionText).trim() : '';

            // Existing saved questions keep the same field ID after reload
            if (fieldId && fieldId.indexOf('new_') !== 0) {
                $row = $('#row_' + fieldId);
            }

            // New questions get a DB ID after save — match by question text
            if (!$row.length && questionText) {
                $('#questionsTableBody tr:not(#emptyRowMessage)').each(function() {
                    const rowText = $(this).find('.question-text').val();
                    if (rowText && String(rowText).trim() === questionText) {
                        $row = $(this);
                        return false;
                    }
                });
            }

            // Fallback: last row (typical when adding a new question at the bottom)
            if (!$row.length) {
                $row = $('#questionsTableBody tr:not(#emptyRowMessage)').last();
            }

            if ($row.length && $row[0]) {
                $row[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                const restoreFieldId = $row.data('field-id');
                if (restoreFieldId) {
                    highlightRow(restoreFieldId);
                }
            }
        }, 150);
    }

    restoreScrollToLastQuestion();

    // Track last question the user added/edited so we can return there after save
    $(document).on('focus input change', '.question-text, .answer-type, .tag-id', function() {
        const $row = $(this).closest('tr');
        lastTouchedFieldId = $row.data('field-id');
        lastTouchedQuestionText = ($row.find('.question-text').val() || '').trim();
    });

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
                $('.addQuestionBtn').html('<i class="la la-spinner la-spin"></i> Adding...').prop('disabled', true);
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
                //@kiran@01102026 - Enable Save Questions once a question row exists
                syncSaveQuestionsButton();
                
                console.log('Added new row with Field ID:', fieldId);
            },
            error: function(xhr, status, error) {
                alert('Error adding question row. Please try again.');
                console.error('AJAX Error:', error);
            },
            complete: function() {
                $('.addQuestionBtn').html('<i class="la la-plus"></i> Add Questions').prop('disabled', false);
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
    $('.addQuestionBtn').click(function(e) {
        e.preventDefault();
        addNewRow();
    });
    
    $('#cancelBtn').click(function() {
        showSfStatusPopup({
            tone: 'warning',
            badge: 'Questions',
            title: 'Are you sure?',
            text: 'Are you sure you want to cancel? All unsaved questions will be lost.',
            showCancel: true,
            confirmText: 'OK',
            cancelText: 'Cancel',
            confirmColor: '#f59e0b'
        }).then(function (result) {
            if (!sfStatusAccepted(result)) {
                return;
            }
            $('#questionsTableBody').empty();
            $('#questionsTableBody').append(`
                <tr id="emptyRowMessage" class="empty-table-message">
                    <td colspan="6">
                        No questions added yet. Click 'Add Questions' to get started.
                    </td>
                </tr>
            `);
            $('#tableFooter').show();
        });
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
            //@kiran@31072026#fvfSaveQuestionsScrollRestore - Remember last added/updated question for post-save scroll
            const $fallbackRow = $('#questionsTableBody tr:not(#emptyRowMessage)').filter(function() {
                return String($(this).data('field-id')).indexOf('new_') === 0;
            }).last();
            const $targetRow = lastTouchedFieldId
                ? $('#questionsTableBody tr[data-field-id="' + lastTouchedFieldId + '"]')
                : ($fallbackRow.length ? $fallbackRow : $('#questionsTableBody tr:not(#emptyRowMessage)').last());

            try {
                sessionStorage.setItem(scrollTargetKey, JSON.stringify({
                    fieldId: $targetRow.data('field-id') || lastTouchedFieldId || '',
                    questionText: ($targetRow.find('.question-text').val() || lastTouchedQuestionText || '').trim()
                }));
            } catch (err) {}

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

    // Keep preview modal above layout/header stacking contexts
    $('#fvfMobilePreviewModal').appendTo('body');

    function collectPreviewQuestions() {
        const previewQuestions = [];
        $('#questionsTableBody tr:not(#emptyRowMessage)').each(function() {
            const fieldId = $(this).data('field-id');
            const questionName = $(this).find('.question-text').val().trim();
            const answerType = $(this).find('.answer-type').val();
            if (!questionName) {
                return;
            }
            previewQuestions.push({
                field_id: fieldId,
                name: questionName,
                type: answerType
            });
        });
        return previewQuestions;
    }

    //@kiran@21072026#fvfMobilePreviewScrollFix - Native overflow scrolling on .mobile-preview-scroll-area already
    //handles this (it's the only scrollable region in the modal), so no hover-gated wheel hijacking is needed.

    function openMobilePreviewModal() {
        const $modal = $('#fvfMobilePreviewModal');
        if (!$modal.parent().is('body')) {
            $modal.appendTo('body');
        }
        $modal.addClass('is-open');
        $('body').addClass('fvf-mobile-preview-open');
    }

    function closeMobilePreviewModal() {
        $('#fvfMobilePreviewModal').removeClass('is-open');
        $('body').removeClass('fvf-mobile-preview-open');
    }

    //@kiran@21072026#fvfMobilePreviewSectionList - Caches the last rendered "Section List" screen HTML so the
    //back arrow inside a section's detail view can return to the list without another round-trip.
    let lastSectionListHtml = null;

    function renderMobilePreviewContent(html) {
        const $content = $('#fvfMobilePreviewModal .fvfMobilePreviewBodyContent');
        $content.html(html);

        const previewMode = $content.find('.mobile-preview-layout').attr('data-preview-mode');
        if (previewMode === 'section-list') {
            lastSectionListHtml = html;
        }
    }

    function openMobilePreview() {
        const previewQuestions = collectPreviewQuestions();

        const $btn = $('.fvfMobilePreviewBtn');
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="la la-spinner la-spin"></i> Loading...');

        $.ajax({
            type: 'POST',
            url: baseUrl + 'admin/formviaform/main/field/mobile-preview/<?= $form_id; ?>/<?= $section_id; ?>',
            data: {
                preview_questions: previewQuestions,
                builder_section_id: <?= (int)$section_id; ?>//@kiran@22072026#fvfMobilePreviewSectionQuestionsFix
            },
            success: function(response) {
                renderMobilePreviewContent(response);
                openMobilePreviewModal();
            },
            error: function() {
                alert('Unable to load mobile preview. Please try again.');
            },
            complete: function() {
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
    }

    //@kiran@21072026#fvfMobilePreviewSectionList - Loads a single section's questions (mobile-preview-section-detail screen)
    //@kiran@22072026#fvfMobilePreviewSectionQuestionsFix - Only send live builder questions when opening the SAME
    //section currently open in the question builder. Otherwise other sections were showing the builder section's
    //questions (e.g. clicking "Api and Drilldown" showed Section 1 Date/Time/User fields).
    function openMobilePreviewSectionDetail(sectionId) {
        const builderSectionId = <?= (int)$section_id; ?>;
        const clickedSectionId = parseInt(sectionId, 10);
        const postData = {
            builder_section_id: builderSectionId
        };
        if (clickedSectionId === builderSectionId) {
            postData.preview_questions = collectPreviewQuestions();
        }

        const $scrollArea = $('#fvfMobilePreviewModal .mobile-preview-scroll-area');
        $scrollArea.css('opacity', 0.5);

        $.ajax({
            type: 'POST',
            url: baseUrl + 'admin/formviaform/main/field/mobile-preview-section/<?= $form_id; ?>/' + sectionId,
            data: postData,
            success: function(response) {
                renderMobilePreviewContent(response);
            },
            error: function() {
                alert('Unable to load section preview. Please try again.');
                $scrollArea.css('opacity', 1);
            }
        });
    }

    $('.fvfMobilePreviewBtn').on('click', function() {
        openMobilePreview();
    });

    $(document).on('click', '#fvfMobilePreviewModal .mobile-preview-section-item', function() {
        const sectionId = $(this).data('section-id');
        if (sectionId) {
            openMobilePreviewSectionDetail(sectionId);
        }
    });

    $(document).on('click', '#fvfMobilePreviewModal .mobile-preview-back-to-sections', function() {
        if (lastSectionListHtml) {
            renderMobilePreviewContent(lastSectionListHtml);
        }
    });

    $(document).on('keyup', '#fvfMobilePreviewModal .mobile-preview-section-search-input', function() {
        const term = $(this).val().trim().toLowerCase();
        const $items = $('#fvfMobilePreviewModal .mobile-preview-section-item');
        let visibleCount = 0;

        $items.each(function() {
            const matches = !term || $(this).data('section-name').indexOf(term) !== -1;
            $(this).toggle(matches);
            if (matches) {
                visibleCount++;
            }
        });

        $('#fvfMobilePreviewModal .mobile-preview-section-no-match').toggle(visibleCount === 0);
    });
    //end@kiran@21072026#fvfMobilePreviewSectionList

    $(document).on('click', '.fvf-mobile-preview-close', function() {
        closeMobilePreviewModal();
    });

    $(document).on('click', '#fvfMobilePreviewModal', function(e) {
        if ($(e.target).is('#fvfMobilePreviewModal')) {
            closeMobilePreviewModal();
        }
    });

    // Clone question handler
    $(document).on('click', '.cloneQuestion', function() {
        var $btn = $(this);
        var fieldId = $btn.data('field-id');
        var $sourceRow = $('#row_' + fieldId);

        if (!$sourceRow.length) {
            return;
        }

        // Capture source values before AJAX
        var questionText = $sourceRow.find('.question-text').val();
        var answerType = $sourceRow.find('.answer-type').val();
        var tagId = $sourceRow.find('.tag-id').val();

        var nextRowNumber = $('#questionsTableBody tr:not(#emptyRowMessage)').length + 1;

        $btn.html('<i class="la la-spinner la-spin"></i>').prop('disabled', true);

        $.ajax({
            url: baseUrl + 'admin/form_via_form/v3/FormQuestionCreateController/get_question_row_template',
            type: 'POST',
            data: { row_number: nextRowNumber },
            success: function(response) {
                $('#emptyRowMessage').remove();

                var $newRow = $(response);

                // Populate cloned values
                $newRow.find('.question-text').val(questionText);
                $newRow.find('.answer-type').val(answerType);
                $newRow.find('.tag-id').val(tagId);

                // Always append cloned question at the end of the list
                $('#questionsTableBody').append($newRow);

                var newFieldId = $newRow.data('field-id');

                // Track clone source so storeQuestion can copy flags + options on save
                $('#questionCreateFormV3').append(
                    '<input type="hidden" class="clone-source-tracker" name="clone_source_id[' + newFieldId + ']" value="' + fieldId + '">'
                );

                // Initialize Select2 for the cloned row
                $newRow.find('.answer-type').select2({
                    templateResult: formatAnswerTypeOption,
                    templateSelection: formatAnswerTypeOption,
                    width: '100%',
                    placeholder: 'Select answer type',
                    allowClear: false,
                    escapeMarkup: function(m) { return m; }
                });

                // Sync the select2 display to the chosen answer type
                $newRow.find('.answer-type').trigger('change.select2');

                $('#tableFooter').show();
                updateRowNumbers();
                updateStripedRows();
                //@kiran@01102026 - Enable Save Questions once a question row exists
                syncSaveQuestionsButton();

                highlightRow(newFieldId);
                $newRow[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            },
            error: function() {
                alert('Error cloning question. Please try again.');
            },
            complete: function() {
                $btn.html('<i class="la la-clone"></i>').prop('disabled', false);
            }
        });
    });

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
        $btn.html('<i class="la la-spinner la-spin"></i>').prop('disabled', true);

        // Check if modal already exists and is open
        const existingModal = $('#settingsModal_' + fieldId);
        if (existingModal.length && existingModal.hasClass('show')) {
            existingModal.modal('show');
            $btn.html('<i class="la la-cog"></i>').prop('disabled', false);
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
                    let select2Options = {
                        width: '100%',
                        dropdownParent: modal,
                        dropdownPosition: 'below'
                    };
                    if (answerType === 'sku' || answerType === 'User' || answerType === 'Resource') {
                        select2Options.closeOnSelect = false;
                        select2Options.selectOnClose = false;
                    }
                    modal.find('.m-select2').select2(select2Options);
                }
                
                // Initialize color pickers
                modal.find('.color-picker').each(function() {
                    $(this).attr('type', 'color');
                });
                
                // Show modal
                modal.modal('show');
                
                // Handle modal hidden event
                modal.on('hidden.bs.modal', function() {
                    $(this).remove();
                    $('.modal-backdrop').remove();
                });

                // Reset button
                $btn.html('<i class="la la-cog"></i>').prop('disabled', false);
            },
            error: function(xhr, status, error) {
                alert('Error loading settings: ' + error);
                $btn.html('<i class="la la-cog"></i>').prop('disabled', false);
            }
        });
    });
</script>

<script>
    function escapeSfStatusText(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function sfStatusAccepted(result) {
        return !!(result && (result.isConfirmed || result.value));
    }

    if (typeof window.showSfStatusPopup !== 'function') {
        window.showSfStatusPopup = function (options) {
            var tone = options.tone || 'warning';
            var isSuccess = tone === 'success';
            var iconClass = isSuccess ? 'is-enable' : 'is-disable';
            var icon = isSuccess ? '&#10003;' : '&#9888;';
            var confirmColor = options.confirmColor;
            var iconStyle = isSuccess
                ? 'background:linear-gradient(135deg,#d1fae5 0%,#a7f3d0 100%);color:#047857;'
                : 'background:linear-gradient(135deg,#fef3c7 0%,#fde68a 100%);color:#b45309;';
            var badgeStyle = isSuccess
                ? 'background:#ecfdf5;color:#047857;'
                : 'background:#fffbeb;color:#b45309;';
            if (!confirmColor) {
                if (isSuccess) {
                    confirmColor = '#10b981';
                } else if (tone === 'delete') {
                    confirmColor = '#ef4444';
                } else {
                    confirmColor = '#f59e0b';
                }
            }
            var popupHtml = '<div class="sf-status-popup" style="text-align:center;">'
                + '<div class="sf-status-popup__icon ' + iconClass + '" style="width:64px;height:64px;margin:0 auto 16px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;' + iconStyle + '">' + icon + '</div>'
                + '<span class="sf-status-popup__badge ' + iconClass + '" style="display:inline-block;padding:5px 14px;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;margin-bottom:12px;' + badgeStyle + '">' + escapeSfStatusText(options.badge) + '</span>'
                + '<h3 class="sf-status-popup__title" style="margin:0 0 8px;font-size:20px;font-weight:700;color:#1f2937;line-height:1.3;text-align:center;">' + escapeSfStatusText(options.title) + '</h3>'
                + '<p class="sf-status-popup__text" style="margin:0;font-size:14px;line-height:1.6;color:#64748b;text-align:center;">' + escapeSfStatusText(options.text) + '</p>'
                + '</div>';
            var popupClass = 'sf-status-swal sf-status-swal-confirm';
            if (isSuccess) {
                popupClass += ' sf-status-swal-result';
            }
            return Swal.fire({
                html: popupHtml,
                showCancelButton: options.showCancel === true,
                showConfirmButton: options.showConfirmButton !== false,
                confirmButtonText: options.confirmText || 'OK',
                cancelButtonText: options.cancelText || 'Cancel',
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#94a3b8',
                allowOutsideClick: false,
                focusConfirm: false,
                timer: options.timer || undefined,
                customClass: { popup: popupClass },
                onOpen: function (popup) {
                    var defaultIcons = popup.querySelectorAll('.swal2-icon');
                    var iconIndex;
                    var confirmBtn = popup.querySelector('.swal2-confirm');
                    var cancelBtn = popup.querySelector('.swal2-cancel');
                    for (iconIndex = 0; iconIndex < defaultIcons.length; iconIndex++) {
                        defaultIcons[iconIndex].style.display = 'none';
                    }
                    popup.style.borderRadius = '16px';
                    popup.style.padding = '28px 28px 22px';
                    if (confirmBtn) {
                        confirmBtn.style.backgroundColor = confirmColor;
                        confirmBtn.style.borderRadius = '999px';
                        confirmBtn.style.minWidth = '110px';
                        confirmBtn.style.fontWeight = '600';
                        confirmBtn.style.boxShadow = 'none';
                    }
                    if (cancelBtn) {
                        cancelBtn.style.backgroundColor = '#94a3b8';
                        cancelBtn.style.borderRadius = '999px';
                        cancelBtn.style.fontWeight = '600';
                    }
                }
            });
        };
    }

    //@kiran@01102026 - Save Questions stays disabled until a question row exists
    function syncSaveQuestionsButton() {
        var questionCount = $('#questionsTableBody tr:not(#emptyRowMessage)').length;
        $('#saveQuestionsBtn').prop('disabled', questionCount === 0);
        if (questionCount !== 0 || $('#emptyRowMessage').length) {
            return;
        }
        $('#questionsTableBody').append(
            '<tr id="emptyRowMessage" class="empty-table-message"><td colspan="6">No questions added yet. Click \'Add Questions\' to get started.</td></tr>'
        );
    }

    function deleteQuestion(question_id_delete) {
        
        //@kiran@06032026
        var is_new = question_id_delete.toString().includes('new');
        if (is_new) {
            var question_name = $('#row_' + question_id_delete).find('.question-text').val();
            if (question_name) {
                showSfStatusPopup({
                    tone: 'delete',
                    badge: 'Question',
                    title: 'Are you sure?',
                    text: 'Do you really want to delete this Question?',
                    showCancel: true,
                    confirmText: 'Yes',
                    cancelText: 'Cancel',
                    confirmColor: '#ef4444'
                }).then((result) => {
                    if (sfStatusAccepted(result)) {
                        $('#row_' + question_id_delete).remove();
                        $('input[name="clone_source_id[' + question_id_delete + ']"]').remove();
                        syncSaveQuestionsButton();
                    }
                });
            } else {
                $('#row_' + question_id_delete).remove();
                $('input[name="clone_source_id[' + question_id_delete + ']"]').remove();
                syncSaveQuestionsButton();
            }
            return;
        }
        //end@kiran@06032026

        showSfStatusPopup({
            tone: 'delete',
            badge: 'Question',
            title: 'Are you sure?',
            text: 'Do you really want to delete this Question?',
            showCancel: true,
            confirmText: 'Yes',
            cancelText: 'Cancel',
            confirmColor: '#ef4444'
        }).then((result) => {
            if (sfStatusAccepted(result)) {
                $.ajax({
                    type: 'POST',
                    url: site_url + "admin/form_via_form/v3/FormQuestionCreateController/deleteQuestion",
                    data: { question_id: question_id_delete },
                    dataType: 'json', // Expect JSON response
                    success: function(response) {
                        // Check the success flag from the response
                        if (response.success) {
                            showSfStatusPopup({
                                tone: 'success',
                                badge: 'Question',
                                title: 'Deleted!',
                                text: response.message || 'Question deleted successfully.',
                                confirmText: 'OK'
                            }).then(function () {
                                // Optionally reload or remove the question from UI
                                window.location.reload();
                                // OR: Remove the question element from DOM
                                //$('#row' + question_id_delete).remove();
                            });
                        } else {
                            showSfStatusPopup({
                                tone: 'warning',
                                badge: 'Question',
                                title: 'Error!',
                                text: response.message || 'Failed to delete question.',
                                confirmText: 'OK',
                                confirmColor: '#ef4444'
                            });
                        }
                    },
                    error: function() {
                        showSfStatusPopup({
                            tone: 'warning',
                            badge: 'Question',
                            title: 'Error!',
                            text: 'An error occurred while deleting question. Please try again.',
                            confirmText: 'OK',
                            confirmColor: '#ef4444'
                        });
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
                
            },
            error: function(xhr, status, error) {
                alert('Error loading settings: ' + error);
            }
        });
    }
</script>