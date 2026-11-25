<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    .image-repo-card {
        font-family: 'Outfit', sans-serif !important;
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important;
        padding: 32px !important;
        margin-bottom: 30px !important;
    }

    .image-repo-card .m-portlet__body {
        padding: 0 !important;
    }

    .image-repo-card label {
        font-family: 'Outfit', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        margin-bottom: 8px !important;
    }

    .image-repo-card label span {
        color: #EF4444 !important;
    }

    .image-repo-card .form-control {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        padding: 8px 14px !important;
        font-size: 14px !important;
        color: #334155 !important;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
        font-family: 'Outfit', sans-serif !important;
    }

    /* @shiv.shankar - Added custom select2 styles*/
    .image-repo-card .select2-container--default .select2-selection--single {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        display: block !important; 
        position: relative !important; 
        box-shadow: none !important;
        font-family: 'Outfit', sans-serif !important;
    }

    /* @shiv.shankar - Added custom select2 styles*/
    .image-repo-card .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        padding: 0 30px 0 14px !important; /* Sets top and bottom padding to 0 */
        margin: 0 !important; /* Removes inherited theme margins */
        color: #334155 !important;
        font-size: 14px !important;
        display: block !important;
        text-align: left !important;
        vertical-align: middle !important;
    }

    .image-repo-card .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94A3B8 !important;
    }

    /* @shiv.shankar - Added custom select2 styles*/
    .image-repo-card .select2-container--default .select2-selection--single .select2-selection__arrow b {
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        margin-top: -2px !important;
        margin-left: -4px !important;
        border-color: #94A3B8 transparent transparent transparent !important;
        border-style: solid !important;
        border-width: 5px 4px 0 4px !important;
    }

    /* @shiv.shankar - Added custom select2 styles*/
    .image-repo-card .select2-container--default .select2-selection--single .select2-selection__arrow b {
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        margin-top: -2px !important;
        margin-left: -4px !important;
        border-color: #94A3B8 transparent transparent transparent !important;
        border-style: solid !important;
        border-width: 5px 4px 0 4px !important;
    }

    /* @shiv.shankar - Added custom select2 styles*/
    .image-repo-card .select2-container {
        width: 100% !important;
        display: block !important;
    }

    .image-repo-card .form-control:focus,
    .image-repo-card .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #3B82F6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
        outline: none !important;
    }

    /* Form buttons */
    .image-repo-card .btn-success {
        background-color: #5670F1 !important;
        border: none !important;
        border-radius: 8px !important;
        color: #FFFFFF !important;
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        transition: all 0.15s ease !important;
        cursor: pointer !important;
    }

    .image-repo-card .btn-success:hover {
        background-color: #445cc7 !important;
    }

    .image-repo-card .btn-secondary {
        background-color: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 8px !important;
        color: #6C7D91 !important;
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        transition: all 0.15s ease !important;
        text-decoration: none !important;
        display: inline-block !important;
    }

    .image-repo-card .btn-secondary:hover {
        background-color: #F8FAFC !important;
        color: #475569 !important;
        border-color: #CBD5E1 !important;
    }

    /* Page Header Section */
    .company-header-container {
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        padding: 20px 24px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        font-family: 'Outfit', sans-serif !important;
    }

    .image-repo-back-btn {
        background-color: #FFFFFF !important;
        border: 1px solid #3B82F6 !important;
        color: #3B82F6 !important;
        padding: 8px 20px !important;
        border-radius: 8px !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
        font-family: 'Outfit', sans-serif !important;
    }

    .image-repo-back-btn:hover {
        background-color: #F0F6FF !important;
        border-color: #2563EB !important;
        color: #2563EB !important;
        text-decoration: none !important;
    }

    .image-repo-card .form-control.is-invalid {
        border-color: #EF4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12) !important;
    }

    .image-repo-date-error {
        display: none;
        margin: 8px 0 0;
        color: #EF4444;
        font-family: 'Outfit', sans-serif !important;
        font-size: 13px;
        font-weight: 500;
    }

    .image-repo-card .image-repo-date {
        cursor: pointer;
        background-color: #FFFFFF !important;
        width: 100% !important;
        padding-right: 40px !important;
    }

    /* // @shiv-shankar - UI change matching the DD-MM-YYYY calendar icon and keeping it on screen */
    .image-repo-date-field {
        position: relative;
    }
    .image-repo-date-field .calendar-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #64748B;
    }
    .datepicker-dropdown {
        font-family: 'Outfit', sans-serif !important;
        z-index: 10050 !important;
    }
    .image-repo-actions {
        border-top: 1px solid #E2E8F0 !important;
        padding-top: 24px;
        margin-top: 24px;
        text-align: right;
    }
    @media (max-width: 767px) {
        .datepicker-dropdown {
            left: 8px !important;
            right: 8px !important;
            width: auto !important;
            max-width: calc(100vw - 16px) !important;
        }
        .image-repo-actions {
            text-align: left;
        }
        .image-repo-actions .btn {
            width: 100%;
            margin: 0 0 10px 0 !important;
        }
    }
</style>
<!-- <link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css"> -->
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Section -->
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container" style="margin-bottom: 24px !important;">
                <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; flex-direction: column;">
                        <h1 class="main-page-title" style="margin: 0 0 2px 0 !important; font-size: 20px !important; font-weight: 600 !important; font-family: 'Outfit', sans-serif !important; color: #0F172A !important;">Image Repository</h1>
                        <p class="main-page-desc" style="margin: 0 !important; font-size: 13px !important; color: #64748B !important; font-family: 'Outfit', sans-serif !important;">Select date range and company to download ZIP file of images.</p>
                    </div>
                    <div>
                        <a href="<?= site_url() ?>admin/company/list" class="image-repo-back-btn">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-top: -1px;"><polyline points="15 18 9 12 15 6"></polyline></svg> Back
                        </a>
                    </div>
                </div>
            </div>

            <div class="m-portlet m-portlet--tab image-repo-card">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form id="image-repo-form" class="m-login__form m-form" action="<?= site_url(); ?>admin/download-image-zip" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <!-- @shiv.shankar - Added overflow-x: hidden to the m-portlet__body to prevent horizontal scrollbar on small screens and make sure it is applied to all rows and columns for consistency.-->
                    <div class="m-portlet__body" style="overflow-x: hidden;">
                        <?php
                        $companyList = $this->Sitefunction->getTableData("companies");
                        ?>
                        <div class="row">
                            <div class="col-md-3 col-12 mb-4 mb-md-0">
                                <div class="form-group mb-0">
                                    <label>Start Date <span>*</span></label>
                                    <div class="image-repo-date-field">
                                        <?php // @shiv-shankar - UI change showing the image repository start date as DD-MM-YYYY ?>
                                        <input type="text" id="start_date_display" class="form-control image-repo-date" placeholder="DD-MM-YYYY" autocomplete="off" readonly required>
                                        <svg class="calendar-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    </div>
                                    <input type="hidden" id="start_date" name="start_date" value="">
                                </div>
                            </div>
                            <div class="col-md-3 col-12 mb-4 mb-md-0">
                                <div class="form-group mb-0">
                                    <label>End Date <span>*</span></label>
                                    <div class="image-repo-date-field">
                                        <?php // @shiv-shankar - UI change showing the image repository end date as DD-MM-YYYY ?>
                                        <input type="text" id="end_date_display" class="form-control image-repo-date" placeholder="DD-MM-YYYY" autocomplete="off" readonly required>
                                        <svg class="calendar-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    </div>
                                    <input type="hidden" id="end_date" name="end_date" value="">
                                    <p id="image-repo-date-error" class="image-repo-date-error" role="alert" aria-live="polite"></p>
                                </div>
                            </div>
                            <div class="col-md-6 col-12 mb-4 mb-md-0">
                                <div class="form-group mb-0">
                                    <label>Select Company <span>*</span> </label>
                                    <select id="company_id" name="company_id" class="form-control" required="">
                                        <option value=""></option>
                                        <?php
                                        foreach ($companyList as $key => $value) {
                                        ?>
                                            <option value="<?= $value->company_id; ?>"><?= $value->company_id; ?> - <?= $value->company_name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="image-repo-actions">
                                    <a href="<?= site_url(); ?>admin/company/list" class="btn btn-secondary mr-2">Cancel</a>
                                    <button type="Submit" class="btn btn-success">
                                        Download Zip
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<!-- <script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script> -->
<script type="text/javascript">
    $("#company_id").select2({
        placeholder: "Select Company",
        width: '100%'
    });

    // @shiv-shankar - UI change showing image repository dates as DD-MM-YYYY while the download still receives YYYY-MM-DD
    (function () {
        var $startDisplay = $('#start_date_display');
        var $endDisplay = $('#end_date_display');
        var $startHidden = $('#start_date');
        var $endHidden = $('#end_date');
        var $error = $('#image-repo-date-error');
        var dateRangeMessage = 'End Date cannot be earlier than Start Date.';
        var pickerOptions = {
            format: 'dd-mm-yyyy',
            endDate: new Date(),
            autoclose: true,
            todayHighlight: true,
            orientation: 'bottom auto',
            container: 'body'
        };

        function formatIsoDate(date) {
            var month;
            var day;
            if (!date || isNaN(date.getTime())) {
                return '';
            }
            month = date.getMonth() + 1;
            day = date.getDate();
            return date.getFullYear() + '-' + (month < 10 ? '0' : '') + month + '-' + (day < 10 ? '0' : '') + day;
        }

        function isEndBeforeStart(startDate, endDate) {
            if (!startDate || !endDate || isNaN(startDate.getTime()) || isNaN(endDate.getTime())) {
                return false;
            }
            return endDate.getTime() < startDate.getTime();
        }

        function showDateError(message) {
            $endDisplay.toggleClass('is-invalid', message !== '');
            $endDisplay[0].setCustomValidity(message);
            $error.text(message).toggle(message !== '');
        }

        function refreshDateRange() {
            var startDate = $startDisplay.datepicker('getDate');
            var endDate = $endDisplay.datepicker('getDate');

            $startHidden.val(formatIsoDate(startDate));
            $endHidden.val(formatIsoDate(endDate));

            if (isEndBeforeStart(startDate, endDate)) {
                showDateError(dateRangeMessage);
                return;
            } else {
                showDateError('');
            }
            
        }

        function syncEndMinDate() {
            var startDate = $startDisplay.datepicker('getDate');
            $endDisplay.datepicker('setStartDate', startDate || false);
            refreshDateRange();
        }

        $startDisplay.datepicker(pickerOptions).on('changeDate', syncEndMinDate);
        $endDisplay.datepicker(pickerOptions).on('changeDate', refreshDateRange);
        $startDisplay.on('change', syncEndMinDate);
        $endDisplay.on('change', refreshDateRange);

        function hasUnparsedDate($display, date) {
            return $.trim($display.val()) !== '' && !date;
        }

        $('#image-repo-form').on('submit', function (event) {
            var startDate;
            var endDate;
            refreshDateRange();
            startDate = $startDisplay.datepicker('getDate');
            endDate = $endDisplay.datepicker('getDate');
            if (hasUnparsedDate($startDisplay, startDate) || hasUnparsedDate($endDisplay, endDate)) {
                event.preventDefault();
                showDateError('Please select a valid Start Date and End Date.');
                $endDisplay[0].reportValidity();
                return;
            }
            if (!isEndBeforeStart(startDate, endDate)) {
                return;
            }
            event.preventDefault();
            $endDisplay[0].reportValidity();
        });
    })();
</script>