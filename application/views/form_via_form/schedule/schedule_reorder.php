<!-- //@mitesh@29102025#ScheduleReorder -->
<?php 
    $this->load->view("layout/header");
?>
<style type="text/css">
    .hide{
        display: none;
    }
    #schedule-upload-message {
        margin: auto;
        color: white;
        text-align: center;
        font-size: 2rem;
        margin: auto 15%;
    }

    /* Drag & drop zone (same look as audit screen attachments) */
    .reorder-upload {
        position: relative;
        width: 100%;
    }
    .reorder-upload-zone {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        margin: 0;
        padding: 10px 14px;
        text-align: left;
        cursor: pointer;
        background: #f8fafc;
        border: 2px dashed #55a1ff45;
        border-radius: 10px;
        transition: border-color 0.15s ease, background 0.15s ease;
        box-sizing: border-box;
    }
    .reorder-upload-zone:hover {
        border-color: #3b82f6;
        background: #f3f7ff;
    }
    .reorder-upload-zone.is-dragover {
        border-color: #1e60eb;
        background: #eff6ff;
    }
    .reorder-upload.has-error .reorder-upload-zone {
        border-color: #f87171;
        background: #fef5f5;
    }
    .reorder-upload-icon-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(30, 96, 235, 0.08);
        color: #1e60eb;
    }
    .reorder-upload-icon {
        width: 18px;
        height: 18px;
        display: block;
    }
    .reorder-upload-copy {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
        flex: 1 1 auto;
    }
    .reorder-upload-text {
        font-size: 13px;
        font-weight: 500;
        color: #4b5563;
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .reorder-upload-browse {
        color: #1e60eb;
        font-weight: 700;
    }
    .reorder-upload-note {
        font-size: 11px;
        color: #9ca3af;
        line-height: 1.3;
    }
    .reorder-upload input[type="file"].reorder-upload-native {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 1px !important;
        height: 1px !important;
        margin: 0 !important;
        padding: 0 !important;
        opacity: 0 !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        border: 0 !important;
        pointer-events: none !important;
    }
    .reorder-upload-error {
        display: none;
        position: relative;
        width: fit-content;
        max-width: 100%;
        margin-top: 8px;
        padding: 5px 12px 5px 30px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 8px;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
    }
    .reorder-upload-error::before {
        content: "\f06a";
        font-family: FontAwesome;
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 13px;
        color: #ef4444;
    }
    .reorder-upload.has-error .reorder-upload-error {
        display: block;
    }

    /* Page header (same pattern as Section List header) */
    .reorder-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    .reorder-header-main {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        flex: 1 1 auto;
    }
    .reorder-header-icon {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e0e7ff;
        color: #4f46e5;
    }
    .reorder-header-icon svg {
        width: 20px;
        height: 20px;
        display: block;
    }
    .reorder-header-body {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
        overflow: hidden;
    }
    .reorder-title {
        margin: 0;
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #0f172a;
        letter-spacing: -0.02em;
        line-height: 1.25;
        white-space: nowrap;
    }
    .reorder-form-name {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.25;
        color: #d97706;
    }
    .reorder-back {
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        min-height: 34px;
        padding: 6px 14px !important;
        border-radius: 999px !important;
        border: 1px solid #c7d2fe !important;
        background: #ffffff !important;
        color: #1e40af !important;
        font-size: 13px;
        font-weight: 600;
        text-transform: none !important;
        box-shadow: none !important;
    }
    .reorder-back:hover,
    .reorder-back:focus {
        background: #eff6ff !important;
        color: #1e3a8a !important;
        text-decoration: none !important;
    }

    /* Footer actions */
    .reorder-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 14px 20px;
        border-top: 1px solid #e2e8f0;
    }
    .reorder-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 0 20px !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        text-transform: none !important;
        transition: background 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }
    .reorder-btn--cancel {
        border: 1px solid #e2e8f0 !important;
        background: #ffffff !important;
        color: #374151 !important;
        box-shadow: none !important;
    }
    .reorder-btn--cancel:hover {
        background: #f8fafc !important;
        color: #111827 !important;
    }
    .reorder-btn--primary {
        border: none !important;
        background: linear-gradient(135deg, #4f46e5, #6366f1) !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25) !important;
    }
    .reorder-btn--primary:hover {
        background: linear-gradient(135deg, #4338ca, #4f46e5) !important;
        box-shadow: 0 4px 12px rgba(67, 56, 202, 0.32) !important;
        transform: translateY(-1px);
    }

    @media (max-width: 576px) {
        .reorder-header {
            padding: 12px;
        }
        .reorder-header-body {
            flex-wrap: wrap;
        }
        .reorder-title {
            white-space: normal;
        }
    }
</style>
<div class="m-content">
    <!-- with php excel -->
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <?php
        $url_back = !$fvf_main_form_id ? "admin/formviaform/schedules-all" : "admin/formviaform/schedule/list/".$fvf_main_form_id;
        $reorderFormName = $formData ? (string)$formData->fvf_main_form_name : '';
        ?>
        <div class="reorder-header">
            <div class="reorder-header-main">
                <span class="reorder-header-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <polyline points="3 5 4 6 6 4"></polyline>
                        <polyline points="3 11 4 12 6 10"></polyline>
                        <polyline points="3 17 4 18 6 16"></polyline>
                    </svg>
                </span>
                <div class="reorder-header-body">
                    <h3 class="reorder-title">Schedule Re-Order</h3>
                    <?php if ($reorderFormName !== '') { ?>
                        <span class="reorder-form-name" title="<?= htmlspecialchars($reorderFormName, ENT_QUOTES, 'UTF-8'); ?>">(Form : <?= htmlspecialchars($reorderFormName, ENT_QUOTES, 'UTF-8'); ?>)</span>
                    <?php } ?>
                </div>
            </div>
            <a href="<?=site_url().$url_back;?>" class="btn reorder-back hidden"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?php $this->load->view("layout/flash_messages"); ?>
                <div class="m-portlet__body">
                    <form id="scheduleReorderForm" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/schedules/re-order-store" enctype="multipart/form-data" novalidate>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                        <div class="m-portlet__body">
                            <div class="row">
                                <div class="ml-3 mb-3">
                                    <b>Note:</b> Download the Excel file, update the values in the “Schedule Order No” column, and then upload the same file here to update the schedule order.
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Upload File</label>
                                        <div class="reorder-upload" id="reorderUpload">
                                            <input type="file" name="excel_file" id="reorderExcelFile" class="form-control reorder-upload-native" required="" value="" accept=".xlsx" />
                                            <label class="reorder-upload-zone" for="reorderExcelFile">
                                                <span class="reorder-upload-icon-wrap" aria-hidden="true">
                                                    <svg class="reorder-upload-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                    </svg>
                                                </span>
                                                <span class="reorder-upload-copy">
                                                    <span class="reorder-upload-text">Drag &amp; drop or <span class="reorder-upload-browse">browse</span></span>
                                                    <span class="reorder-upload-note">Excel file (.xlsx) only</span>
                                                </span>
                                            </label>
                                            <div class="reorder-upload-error" id="reorderUploadError" role="alert"></div>
                                        </div>
                                        <!-- <a href="<?= site_url(); ?>sample_csv/user_add_csv_techfiles.csv" download>Download sample file</a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="reorder-actions">
                            <button type="button" onclick="location.reload();" class="btn reorder-btn reorder-btn--cancel">Cancel</button>
                            <button type="submit" name="upload" value="2" class="btn reorder-btn reorder-btn--primary"><i class="fa fa-upload" aria-hidden="true"></i> Excel Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- end -->
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>

<script type="text/javascript">
    function showUploadMessage(){
        $("#loading_ajax").show();
        $("#loading_ajax").css('display','flex');
        $("#loading_ajax").css('display','flex');
        $("#loading_ajax").html('<div id="schedule-upload-message">We are uploading schedules to the database. Please refrain from performing any activities or closing your browser until the schedules have been successfully uploaded.</div>').show();
    }

    (function bindScheduleReorderUpload() {
        var $wrap = $('#reorderUpload');
        var $input = $('#reorderExcelFile');
        var $zone = $wrap.find('.reorder-upload-zone');
        var $text = $wrap.find('.reorder-upload-text');
        var $error = $('#reorderUploadError');

        function showError(message) {
            $error.text(message);
            $wrap.addClass('has-error');
        }

        function clearError() {
            $error.text('');
            $wrap.removeClass('has-error');
        }

        function updateSelectedText() {
            var file = $input[0].files && $input[0].files[0];
            if (!file) {
                $text.html('Drag &amp; drop or <span class="reorder-upload-browse">browse</span>');
                return;
            }
            $text.empty().append('Selected ', $('<span class="reorder-upload-browse"></span>').text(file.name));
        }

        function getFileError() {
            var file = $input[0].files && $input[0].files[0];
            if (!file) {
                return 'Please upload the Excel file before submitting.';
            }
            if (!/\.xlsx$/i.test(file.name)) {
                return 'Please upload a valid Excel file (.xlsx).';
            }
            return '';
        }

        $zone.on('dragenter dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $zone.addClass('is-dragover');
        });

        $zone.on('dragleave dragend drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $zone.removeClass('is-dragover');
        });

        $zone.on('drop', function(e) {
            var dt = e.originalEvent && e.originalEvent.dataTransfer;
            if (!dt || !dt.files || !dt.files.length) {
                return;
            }
            $input[0].files = dt.files;
            $input.trigger('change');
        });

        $input.on('change', function() {
            updateSelectedText();
            clearError();
        });

        $('#scheduleReorderForm').on('submit', function(e) {
            var message = getFileError();
            if (message) {
                e.preventDefault();
                showError(message);
                return;
            }
            showUploadMessage();
        });
    })();
</script>