<?php
$this->load->view('layout/header');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/datatable_custom.css">
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style>
    .sf-flow-page #sample_1 > thead,
    .sf-flow-page #sample_1 thead th,
    .sf-flow-page .dataTables_scrollHead thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border-color: #e2e8f0 !important;
    }
    .sf-flow-table-area--loading .sf-flow-table-skeleton { display: block; }
    .sf-flow-table-area--loading #sample_1,
    .sf-flow-table-area--loading #sample_1_wrapper,
    .sf-flow-table-area--loading .dataTables_wrapper {
        visibility: hidden !important;
        position: absolute !important;
        width: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
        pointer-events: none;
    }
    .sf-flow-table-skeleton {
        display: none;
        padding: 20px;
        min-height: 320px;
        background: #fff;
    }
    .sf-flow-table-skeleton__row {
        height: 48px;
        margin-bottom: 10px;
        border-radius: 6px;
        background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
        background-size: 200% 100%;
        animation: sf-flow-shimmer 1.4s ease-in-out infinite;
    }
    @keyframes sf-flow-shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
    .sf-status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }
    .sf-status-badge--active { background: #dcfce7; color: #166534; }
    .sf-status-badge--inactive { background: #fee2e2; color: #991b1b; }
    .sf-status-badge--pending { background: #e2e8f0; color: #334155; }
    .sf-status-badge--processing { background: #dbeafe; color: #1d4ed8; }
    .sf-status-badge--queued { background: #fef3c7; color: #92400e; }
    .sf-status-badge--unknown { background: #f1f5f9; color: #64748b; }
    .fvf-jobs-filter-row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 12px;
        width: 100%;
    }
    .fvf-jobs-filter-row .form-group {
        margin-bottom: 0;
        min-width: 160px;
    }
    .fvf-jobs-filter-row .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 4px;
    }
    .fvf-jobs-filter-row .form-control {
        height: 38px;
        border-radius: 8px;
    }
    .fvf-jobs-utility-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        width: 100%;
        flex-basis: 100%;
        margin-top: 4px;
        padding-top: 12px;
        border-top: 1px solid #e2e8f0;
    }
    .fvf-jobs-utility-row .sf-action-btn {
        margin: 0 !important;
    }
    .fvf-missed-progress {
        width: 100%;
        flex-basis: 100%;
        margin-top: 8px;
        padding: 12px 14px;
        border: 1px solid #dbeafe;
        background: #f8fbff;
        border-radius: 10px;
    }
    .fvf-missed-progress[hidden] {
        display: none !important;
    }
    .fvf-missed-progress__toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 0;
        margin: 0;
        border: 0 !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        cursor: pointer;
        text-align: left;
        appearance: none;
        -webkit-appearance: none;
    }
    .fvf-missed-progress__toggle:focus,
    .fvf-missed-progress__toggle:focus-visible,
    .fvf-missed-progress__toggle:active {
        border: 0 !important;
        outline: none !important;
        box-shadow: none !important;
    }
    .fvf-missed-progress__title {
        font-size: 13px;
        font-weight: 700;
        color: #1e3a5f;
        margin: 0;
    }
    .fvf-missed-progress__chevron {
        color: #1e3a5f;
        transition: transform 0.2s ease;
    }
    .fvf-missed-progress.is-collapsed .fvf-missed-progress__chevron {
        transform: rotate(-90deg);
    }
    .fvf-missed-progress.is-collapsed .fvf-missed-progress__body {
        display: none;
    }
    .fvf-missed-progress__body {
        margin-top: 8px;
    }
    .fvf-missed-progress__text {
        font-size: 12px;
        color: #334155;
        margin: 0 0 8px;
    }
    .fvf-missed-progress__bar {
        height: 8px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .fvf-missed-progress__bar-fill {
        display: block;
        height: 100%;
        width: 0;
        background: #1E6BAD;
        border-radius: 999px;
        transition: width 0.3s ease;
    }
    .fvf-missed-progress__ids {
        margin-top: 8px;
        max-height: 72px;
        overflow: auto;
        font-size: 12px;
        line-height: 1.45;
        color: #475569;
        word-break: break-word;
    }
    #fvf_audit_id_input,
    #fvf_view_audit_ids_input {
        margin-top: 12px;
        height: 38px;
        border-radius: 8px;
        text-align: left;
    }
    .fvf-payload-pre {
        text-align: left;
        white-space: pre-wrap;
        word-break: break-word;
        max-height: 220px;
        overflow: auto;
        background: #f8fafc;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        padding: 10px 12px;
        margin: 8px 0 0;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.45;
    }
    .fvf-payload-swal.swal2-popup {
        width: 460px !important;
        padding: 20px 20px 16px;
        border-radius: 16px;
    }
    .fvf-payload-swal .swal2-title {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        padding: 0;
        margin: 0 0 4px;
    }
    .fvf-payload-swal .swal2-content {
        margin: 0;
        padding: 0;
    }
    .fvf-payload-swal .swal2-actions {
        margin: 14px 0 0;
    }
    .fvf-rerun-swal.swal2-popup {
        width: 380px !important;
        padding: 22px 22px 18px;
    }
    .fvf-rerun-swal .swal2-validation-message {
        margin: 10px 0 0;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }
    .fvf-rerun-swal .swal2-validation-message:empty {
        display: none !important;
    }
    .fvf-utility-swal.swal2-popup {
        width: 460px !important;
    }
    .fvf-utility-note {
        margin: 4px 0 0;
        padding: 12px 14px;
        text-align: left;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid #1E6BAD;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.55;
        color: #334155;
    }
    .fvf-utility-note__label {
        display: block;
        margin-bottom: 4px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #1E6BAD;
    }
    .fvf-utility-field-label {
        display: block;
        margin: 14px 0 6px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
    }
    .fvf-run-loader {
        width: 36px;
        height: 36px;
        margin: 0 auto 14px;
        border: 3px solid #dbeafe;
        border-top-color: #1E6BAD;
        border-radius: 50%;
        animation: fvf-run-spin 0.8s linear infinite;
    }
    @keyframes fvf-run-spin {
        to { transform: rotate(360deg); }
    }
    .fvf-running-swal .swal2-actions {
        display: none !important;
    }
    .sf-flow-page.manage-fvf-jobs-page .sf-flow-table-area {
        --sf-flow-row-gutter: 18px;
    }
    .sf-flow-page.manage-fvf-jobs-page .dataTables_wrapper {
        margin-top: 0 !important;
    }
    .sf-flow-page.manage-fvf-jobs-page .sf-flow-table-main > .d-flex {
        justify-content: flex-start !important;
        padding: 18px 20px 16px var(--sf-flow-row-gutter, 18px) !important;
        margin: 0 !important;
    }
    .sf-flow-page.manage-fvf-jobs-page #sample_1_filter,
    .sf-flow-page.manage-fvf-jobs-page .sf-flow-table-main .dataTables_filter {
        float: none !important;
        text-align: left !important;
        margin: 0 !important;
    }
    .sf-flow-page.manage-fvf-jobs-page #sample_1_filter input[type="search"],
    .sf-flow-page.manage-fvf-jobs-page .dataTables_filter input[type="search"] {
        padding: 0 16px 0 44px !important;
        margin-left: 0 !important;
        background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
        background-repeat: no-repeat !important;
        background-position: 16px center !important;
        background-size: 16px 16px !important;
    }
    .manage-fvf-jobs-page th.fvf-job-actions-col,
    .manage-fvf-jobs-page td.fvf-job-actions-col {
        position: sticky;
        left: 0;
        z-index: 3;
        min-width: 72px;
        width: 72px;
        max-width: 72px;
        text-align: center;
        overflow: visible;
        background: #ffffff !important;
        box-shadow: 6px 0 8px -4px rgba(15, 23, 42, 0.18);
    }
    .manage-fvf-jobs-page thead th.fvf-job-actions-col,
    .manage-fvf-jobs-page .dataTables_scrollHead th.fvf-job-actions-col {
        z-index: 5;
        background: #f8fafc !important;
    }
    .manage-fvf-jobs-page .fvf-job-actions-menu {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .manage-fvf-jobs-page .fvf-job-actions-toggle {
        border: 0;
        background: transparent;
        box-shadow: none;
        padding: 0;
        line-height: 1;
        cursor: pointer;
    }
    .manage-fvf-jobs-page .fvf-job-actions-toggle img {
        width: 20px;
        height: 20px;
        margin-top: 2px;
    }
    .fvf-job-actions-panel {
        display: inline-block;
        width: max-content;
        min-width: 180px;
        padding: 6px 0;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
        z-index: 2000;
    }
    .fvf-job-actions-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #334155;
        padding: 8px 14px;
        text-decoration: none;
        white-space: nowrap;
    }
    .fvf-job-actions-item i {
        width: 14px;
        text-align: center;
        color: #64748b;
    }
    .fvf-job-actions-item:hover {
        background: #f8fafc;
        color: #1e293b;
        text-decoration: none;
    }
    .manage-fvf-jobs-page #sample_1,
    .manage-fvf-jobs-page .dataTables_scrollHead table,
    .manage-fvf-jobs-page .dataTables_scrollBody table {
        border-collapse: separate;
        border-spacing: 0;
    }
</style>

<div class="m-content sf-flow-page manage-fvf-jobs-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-list-page-header-card">
        <div class="m-portlet__head sf-list-page-head">
            <div class="m-portlet__head-caption sf-list-page-head__inner">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text sf-page-head">
                        <span class="sf-page-head__icon">
                            <img src="<?= site_url(); ?>assets/image_used/task-square-active.svg" alt="">
                        </span>
                        <span class="sf-page-head__text">Manage Supervisor Jobs</span>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view('layout/flash_messages'); ?>

    <div class="sf-flow-toolbar" id="sf_flow_toolbar">
        <div class="sf-flow-toolbar__card">
            <div class="sf-flow-toolbar__top sf-flow-toolbar__content">
                <div class="fvf-jobs-filter-row">
                    <div class="form-group">
                        <label class="form-label" for="fvf_from_date">From date</label>
                        <input type="date" class="form-control" id="fvf_from_date" value="<?= htmlspecialchars($from_date, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="fvf_to_date">To date</label>
                        <input type="date" class="form-control" id="fvf_to_date" value="<?= htmlspecialchars($to_date, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="fvf_status">Status</label>
                        <select class="form-control" id="fvf_status">
                            <option value="">All status</option>
                            <?php foreach ($statuses as $status) : ?>
                                <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars(ucfirst($status), ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="fvf_job_type">Job type</label>
                        <select class="form-control" id="fvf_job_type">
                            <option value="">All job types</option>
                            <?php foreach ($job_types as $jobTypeValue => $jobTypeLabel) : ?>
                                <option value="<?= htmlspecialchars($jobTypeValue, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($jobTypeLabel, ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group fvf-jobs-filter-actions">
                        <button type="button" class="sf-action-btn" id="fvf_filter_btn">
                            <span>Filter</span>
                        </button>
                        <button type="button" class="sf-action-btn" id="fvf_reset_btn">
                            <span>Reset</span>
                        </button>
                    </div>
                </div>
                <div class="fvf-jobs-utility-row">
                    <button type="button" class="sf-action-btn" id="fvf_process_audit_btn">
                        <span>Process Audit</span>
                    </button>
                    <button type="button" class="sf-action-btn" id="fvf_failed_jobs_btn">
                        <span>Process Failed Jobs</span>
                    </button>
                    <button type="button" class="sf-action-btn" id="fvf_missed_audits_btn">
                        <span>Process Missed Audits</span>
                    </button>
                    <button type="button" class="sf-action-btn" id="fvf_view_combined_btn">
                        <span>View FVF Combined Records by Audit ID</span>
                    </button>
                    <div id="fvf_missed_progress" class="fvf-missed-progress is-collapsed" hidden>
                        <button type="button" class="fvf-missed-progress__toggle" id="fvf_missed_progress_toggle" aria-expanded="false">
                            <span class="fvf-missed-progress__title">Missed audits status</span>
                            <i class="fa fa-chevron-down fvf-missed-progress__chevron" aria-hidden="true"></i>
                        </button>
                        <div class="fvf-missed-progress__body" id="fvf_missed_progress_body">
                            <p class="fvf-missed-progress__text" id="fvf_missed_progress_text"></p>
                            <div class="fvf-missed-progress__bar" aria-hidden="true">
                                <span class="fvf-missed-progress__bar-fill" id="fvf_missed_progress_bar"></span>
                            </div>
                            <div class="fvf-missed-progress__ids" id="fvf_missed_progress_ids"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile rounded-12">
                <div class="m-portlet__body sf-flow-table-area sf-flow-table-area--loading" id="sf_flow_table_container">
                    <div id="sf_flow_table_skeleton" class="sf-flow-table-skeleton" aria-hidden="true">
                        <?php for ($i = 0; $i < 8; $i++) : ?>
                            <div class="sf-flow-table-skeleton__row"></div>
                        <?php endfor; ?>
                    </div>
                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th class="fvf-job-actions-col">Actions</th>
                                <th>Job ID</th>
                                <th>Job Type</th>
                                <th>Reference</th>
                                <th>Call From</th>
                                <th>API URL</th>
                                <th>Status</th>
                                <th>Attempts</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Payload</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/newDesignJsCss'); ?>
<?php $this->load->view('layout/DatatableJsCss'); ?>

<script>
(function() {
    var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
    var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
    var defaultFromDate = '<?= htmlspecialchars($from_date, ENT_QUOTES, 'UTF-8'); ?>';
    var defaultToDate = '<?= htmlspecialchars($to_date, ENT_QUOTES, 'UTF-8'); ?>';

    function hideSfFlowTableSkeleton() {
        $('#sf_flow_table_container').removeClass('sf-flow-table-area--loading');
    }

    function wrapSfDataTableFooter(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $scroll = $wrapper.children('.dataTables_scroll').first();
        if ($scroll.length && !$scroll.parent().hasClass('sf-dt-table-panel')) {
            $scroll.wrap('<div class="sf-dt-table-panel"></div>');
        }

        var $main = $wrapper.children('.sf-flow-table-main').first();
        if (!$main.length) {
            $main = $('<div class="sf-flow-table-main"></div>');
            $wrapper.prepend($main);
        }

        $wrapper.children('.d-flex').appendTo($main);
        $wrapper.children('.sf-dt-table-panel').appendTo($main);

        var $footer = $wrapper.children('.sf-dt-footer').first();
        if (!$footer.length) {
            $footer = $('<div class="sf-dt-footer" aria-label="Table pagination"></div>');
            $wrapper.append($footer);
        }

        var $meta = $footer.children('.sf-dt-footer__meta').first();
        if (!$meta.length) {
            $meta = $('<div class="sf-dt-footer__meta"></div>');
            $footer.prepend($meta);
        }

        $wrapper.children('.dataTables_length').appendTo($meta);
        $wrapper.children('.dataTables_info').appendTo($meta);
        $wrapper.children('.dataTables_paginate').appendTo($footer);
        $wrapper.find('.dataTables_processing').appendTo(
            $main.find('.sf-dt-table-panel').first().length
                ? $main.find('.sf-dt-table-panel').first()
                : $main
        );
    }

    function datesAreValid() {
        var fromDate = $('#fvf_from_date').val();
        var toDate = $('#fvf_to_date').val();
        if (!fromDate || !toDate) {
            Swal.fire({ icon: 'error', title: 'Invalid dates', text: 'Please select both From and To dates.' });
            return false;
        }
        if (fromDate > toDate) {
            Swal.fire({ icon: 'error', title: 'Invalid dates', text: 'From date cannot be greater than To date.' });
            return false;
        }
        return true;
    }

    var table = $('#sample_1').DataTable({
        order: [],
        dom: '<"d-flex justify-content-between align-items-center"f>rtlip',
        scrollX: true,
        language: {
            search: '',
            searchPlaceholder: 'Search',
            lengthMenu: '_MENU_ items per page',
            info: '_START_ - _END_ of _TOTAL_ items'
        },
        pageLength: 10,
        lengthMenu: [10, 50, 100, 200, 500],
        processing: true,
        serverSide: true,
        ordering: false,
        serverMethod: 'post',
        ajax: {
            url: site_url + 'admin/settings/manage-fvf-combined/list-filter',
            data: function(d) {
                d[csrf_name] = csrf_token;
                d.from_date = $('#fvf_from_date').val();
                d.to_date = $('#fvf_to_date').val();
                d.status = $('#fvf_status').val();
                d.job_type = $('#fvf_job_type').val();
            }
        },
        initComplete: function() {
            var $searchInput = $('#sample_1_filter input[type="search"]');
            $('#sample_1_filter img').remove();
            $searchInput.attr('placeholder', 'Search');
            hideSfFlowTableSkeleton();
            wrapSfDataTableFooter('#sample_1');
            $('#sample_1').closest('.dataTables_wrapper').find('.dataTables_scrollBody').on('scroll', closeFvfJobActionMenus);
        },
        drawCallback: function() {
            hideSfFlowTableSkeleton();
            wrapSfDataTableFooter('#sample_1');
            closeFvfJobActionMenus();
        },
        columns: [
            { data: 'actions', orderable: false, searchable: false, className: 'fvf-job-actions-col', width: '72px' },
            { data: 'id' },
            { data: 'job_type' },
            { data: 'reference' },
            { data: 'call_from' },
            { data: 'api_url' },
            { data: 'status_html' },
            { data: 'attempts' },
            { data: 'created_at' },
            { data: 'updated_at' },
            { data: 'payload_raw', visible: false }
        ]
    });

    $('#fvf_filter_btn').on('click', function() {
        if (!datesAreValid()) {
            return;
        }
        table.ajax.reload();
    });

    $('#fvf_reset_btn').on('click', function() {
        $('#fvf_from_date').val(defaultFromDate);
        $('#fvf_to_date').val(defaultToDate);
        $('#fvf_status').val('');
        $('#fvf_job_type').val('');
        table.ajax.reload();
    });

    function closeFvfJobActionMenus() {
        $('.fvf-job-actions-toggle[aria-expanded="true"]').attr('aria-expanded', 'false');
        $('.fvf-job-actions-panel').each(function() {
            var $panel = $(this);
            var $home = $panel.data('fvfHome');
            $panel.prop('hidden', true).css({
                position: '',
                top: '',
                left: '',
                zIndex: '',
                visibility: '',
                display: '',
                width: ''
            });
            if ($home && $home.length) {
                $home.append($panel);
            }
        });
    }

    function openFvfJobActionMenu(toggle) {
        var $toggle = $(toggle);
        var $menu = $toggle.closest('.fvf-job-actions-menu');
        var $panel = $menu.children('.fvf-job-actions-panel');
        if (!$panel.length) {
            return;
        }
        $toggle.attr('aria-expanded', 'true');
        $panel.data('fvfHome', $menu);
        $panel.appendTo(document.body).prop('hidden', false).css({
            position: 'fixed',
            display: 'inline-block',
            width: 'max-content',
            visibility: 'hidden',
            top: '0px',
            left: '0px',
            zIndex: 2000
        });

        var rect = toggle.getBoundingClientRect();
        var menuWidth = Math.min($panel.outerWidth() || 180, 220);
        var menuHeight = $panel.outerHeight() || 0;
        var left = rect.left;
        var top = rect.bottom + 4;
        if (left + menuWidth > window.innerWidth - 8) {
            left = Math.max(8, rect.right - menuWidth);
        }
        if (top + menuHeight > window.innerHeight - 8) {
            top = Math.max(8, rect.top - menuHeight - 4);
        }

        $panel.css({
            top: top + 'px',
            left: left + 'px',
            visibility: 'visible'
        });
    }

    function getRowDataByJobId(jobId) {
        var found = {};
        table.rows({ page: 'current' }).every(function() {
            var data = this.data() || {};
            if (String(data.id) === String(jobId)) {
                found = data;
                return false;
            }
        });
        return found;
    }

    function formatPayload(payload) {
        if (payload == null || payload === '') {
            return 'No payload';
        }
        if (typeof payload === 'object') {
            try {
                return JSON.stringify(payload, null, 2);
            } catch (err) {
                return String(payload);
            }
        }
        return String(payload);
    }

    function escapeHtml(value) {
        return $('<div>').text(value).html();
    }

    $('#sample_1').on('click', '.fvf-job-actions-toggle', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var isOpen = $(this).attr('aria-expanded') === 'true';
        closeFvfJobActionMenus();
        if (!isOpen) {
            openFvfJobActionMenu(this);
        }
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.fvf-job-actions-menu, .fvf-job-actions-panel').length) {
            closeFvfJobActionMenus();
        }
    });

    $(window).on('resize', closeFvfJobActionMenus);

    $(document).on('click', '.fvf-job-payload-btn', function(e) {
        e.preventDefault();
        closeFvfJobActionMenus();
        var jobId = $(this).data('id');
        var payloadText = formatPayload(getRowDataByJobId(jobId).payload_raw);
        Swal.fire({
            title: 'Job payload',
            html: '<pre class="fvf-payload-pre">' + escapeHtml(payloadText) + '</pre>',
            confirmButtonText: 'Close',
            confirmButtonColor: '#1E6BAD',
            customClass: { popup: 'sf-status-swal sf-status-swal-result fvf-payload-swal' }
        });
    });

    $(document).on('click', '.fvf-job-rerun-btn', function(e) {
        e.preventDefault();
        closeFvfJobActionMenus();
        var jobId = $(this).data('id');
        Swal.fire({
            html: '<div class="sf-status-popup">'
                + '<h3 class="sf-status-popup__title">Re-run job?</h3>'
                + '<p class="sf-status-popup__text">Job ID ' + jobId + ' will be queued again. The existing worker will pick it up.</p>'
                + '</div>',
            showCancelButton: true,
            confirmButtonText: 'Yes, re-run',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1E6BAD',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: { popup: 'sf-status-swal sf-status-swal-confirm fvf-rerun-swal' }
        }).then(function(result) {
            if (!result.value) {
                return;
            }
            var postData = { job_id: jobId };
            postData[csrf_name] = csrf_token;
            $.ajax({
                type: 'POST',
                url: site_url + 'admin/settings/manage-fvf-combined/rerun',
                data: postData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Queued',
                            text: response.message,
                            customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                        }).then(function() {
                            table.ajax.reload(null, false);
                        });
                        return;
                    }
                    Swal.fire({ icon: 'error', title: 'Error', text: response.message });
                },
                error: function() {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to re-run this job.' });
                }
            });
        });
    });

    function utilityNoteHtml(note) {
        return '<div class="fvf-utility-note">'
            + '<span class="fvf-utility-note__label">What this does</span>'
            + note
            + '</div>';
    }

    function utilitySuccessMessage(action, auditId) {
        if (action === 'process_audit') {
            return 'Audit ID ' + auditId + ' processed successfully.';
        }
        if (action === 'failed_jobs') {
            return 'Failed jobs processed successfully.';
        }
        return 'Missed audits processed successfully.';
    }

    function confirmUtility(title, text, onConfirm) {
        Swal.fire({
            html: '<div class="sf-status-popup">'
                + '<h3 class="sf-status-popup__title">' + escapeHtml(title) + '</h3>'
                + utilityNoteHtml(text)
                + '</div>',
            showCancelButton: true,
            confirmButtonText: 'Yes, run',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1E6BAD',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: { popup: 'sf-status-swal sf-status-swal-confirm fvf-rerun-swal fvf-utility-swal' }
        }).then(function(result) {
            if (result.value) {
                onConfirm();
            }
        });
    }

    function showUtilityResult(success, message, reloadTable) {
        if (success) {
            Swal.fire({
                html: '<div class="sf-status-popup">'
                    + '<h3 class="sf-status-popup__title">Success</h3>'
                    + '<p class="sf-status-popup__text">' + escapeHtml(message) + '</p>'
                    + '</div>',
                confirmButtonText: 'Close',
                confirmButtonColor: '#1E6BAD',
                customClass: { popup: 'sf-status-swal sf-status-swal-confirm fvf-rerun-swal' }
            }).then(function() {
                if (reloadTable) {
                    table.ajax.reload(null, false);
                }
            });
            return;
        }
        Swal.fire({
            title: 'Error',
            html: '<p class="sf-status-popup__text">' + escapeHtml(message) + '</p>',
            confirmButtonText: 'Close',
            customClass: { popup: 'sf-status-swal sf-status-swal-result fvf-rerun-swal' }
        }).then(function() {
            if (reloadTable) {
                table.ajax.reload(null, false);
            }
        });
    }

    function runUtility(action, auditId, options) {
        options = options || {};
        if (!options.silent) {
            Swal.fire({
                html: '<div class="sf-status-popup">'
                    + '<div class="fvf-run-loader" aria-hidden="true"></div>'
                    + '<h3 class="sf-status-popup__title">Running...</h3>'
                    + '<p class="sf-status-popup__text">Please wait. This can take some time.</p>'
                    + '</div>',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                customClass: { popup: 'sf-status-swal sf-status-swal-confirm fvf-rerun-swal fvf-running-swal' }
            });
        } else if (options.progressText) {
            $('.fvf-running-swal .sf-status-popup__text').text(options.progressText);
        }

        var postData = { action: action };
        if (auditId) {
            postData.audit_id = auditId;
        }
        postData[csrf_name] = csrf_token;

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/settings/manage-fvf-combined/run-utility',
            data: postData,
            dataType: 'json',
            timeout: 90000,
            success: function(response) {
                var message = (response && response.message) || utilitySuccessMessage(action, auditId);
                if (options.silent) {
                    options.onDone(!!(response && response.success), response && response.success ? message : ((response && response.message) || 'Unable to run this URL.'));
                    return;
                }
                if (response.success) {
                    showUtilityResult(true, message, action !== 'missed_audits');
                    if (action === 'missed_audits') {
                        lastMissedStatus = 'processing';
                        showMissedStatus(message);
                        refreshMissedAuditsProgress(true);
                    }
                    return;
                }
                showUtilityResult(false, (response && response.message) || 'Unable to run this URL.', false);
            },
            error: function(xhr, status) {
                var errorText = status === 'timeout'
                    ? 'The request timed out. Please try again.'
                    : 'Unable to run this URL.';
                if (options.silent) {
                    options.onDone(false, errorText);
                    return;
                }
                showUtilityResult(false, errorText, false);
            }
        });
    }

    function parseAuditIdList(raw) {
        var parts = String(raw || '').split(',');
        var ids = [];
        var seen = {};
        var index;
        if (!$.trim(raw)) {
            return { error: 'Please enter at least one audit ID.' };
        }
        for (index = 0; index < parts.length; index++) {
            var token = $.trim(parts[index]);
            if (token === '') {
                continue;
            }
            if (!/^[1-9]\d*$/.test(token)) {
                return { error: 'Enter audit IDs as numbers separated by commas. Example: 88311, 88312.' };
            }
            if (!seen[token]) {
                seen[token] = true;
                ids.push(token);
            }
        }
        if (!ids.length) {
            return { error: 'Please enter at least one audit ID.' };
        }
        return { ids: ids };
    }

    function runProcessAuditList(auditIds) {
        var index = 0;
        var lines = [];
        var anySuccess = false;
        var anyFailed = false;

        Swal.fire({
            html: '<div class="sf-status-popup">'
                + '<div class="fvf-run-loader" aria-hidden="true"></div>'
                + '<h3 class="sf-status-popup__title">Running...</h3>'
                + '<p class="sf-status-popup__text">Please wait. This can take some time.</p>'
                + '</div>',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            customClass: { popup: 'sf-status-swal sf-status-swal-confirm fvf-rerun-swal fvf-running-swal' }
        });

        function finishList() {
            var message = lines.join(' ');
            if (!anyFailed) {
                message = 'Audit IDs ' + auditIds.join(', ') + ' processed successfully.';
            }
            showUtilityResult(!anyFailed, message, anySuccess);
        }

        function runNext() {
            var auditId;
            if (index >= auditIds.length) {
                finishList();
                return;
            }
            auditId = auditIds[index];
            index += 1;
            runUtility('process_audit', auditId, {
                silent: true,
                progressText: 'Processing audit ID ' + auditId + ' (' + index + ' of ' + auditIds.length + ').',
                onDone: function(success, message) {
                    if (success) {
                        anySuccess = true;
                    } else {
                        anyFailed = true;
                    }
                    lines.push('Audit ID ' + auditId + ': ' + message);
                    runNext();
                }
            });
        }

        runNext();
    }

    $('#fvf_process_audit_btn').on('click', function() {
        Swal.fire({
            html: '<div class="sf-status-popup">'
                + '<h3 class="sf-status-popup__title">Process audit?</h3>'
                + utilityNoteHtml('Fetches the latest details for each audit ID and updates that record in the FVF Combined table. Enter one audit ID, or several IDs separated by commas. Example: 88311, 88312. Each audit is processed one after another, in the same way as a single audit. A repeated ID is processed only once.')
                + '<label class="fvf-utility-field-label" for="fvf_audit_id_input">Audit IDs</label>'
                + '<input type="text" id="fvf_audit_id_input" class="form-control" placeholder="88311, 88312" autocomplete="off">'
                + '</div>',
            showCancelButton: true,
            confirmButtonText: 'Yes, run',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1E6BAD',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: { popup: 'sf-status-swal sf-status-swal-confirm fvf-rerun-swal fvf-utility-swal' },
            preConfirm: function() {
                var parsed = parseAuditIdList($('#fvf_audit_id_input').val());
                if (parsed.error) {
                    Swal.showValidationMessage(parsed.error);
                    return false;
                }
                return parsed.ids;
            }
        }).then(function(result) {
            if (!result.value || !result.value.length) {
                return;
            }
            if (result.value.length === 1) {
                runUtility('process_audit', result.value[0]);
                return;
            }
            runProcessAuditList(result.value);
        });
    });

    $('#fvf_view_combined_btn').on('click', function() {
        Swal.fire({
            html: '<div class="sf-status-popup">'
                + '<h3 class="sf-status-popup__title">View FVF Combined records?</h3>'
                + utilityNoteHtml('Opens the FVF Combined rows for the audit IDs you enter, in the same table as View details. Enter one audit ID, or several IDs separated by commas. Example: 252940, 253350. Up to 500 IDs can be opened at once.')
                + '<label class="fvf-utility-field-label" for="fvf_view_audit_ids_input">Audit IDs</label>'
                + '<input type="text" id="fvf_view_audit_ids_input" class="form-control" placeholder="252940, 253350" autocomplete="off">'
                + '</div>',
            showCancelButton: true,
            confirmButtonText: 'View records',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1E6BAD',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: { popup: 'sf-status-swal sf-status-swal-confirm fvf-rerun-swal fvf-utility-swal' },
            preConfirm: function() {
                var parsed = parseAuditIdList($('#fvf_view_audit_ids_input').val());
                if (parsed.error) {
                    Swal.showValidationMessage(parsed.error);
                    return false;
                }
                if (parsed.ids.length > 500) {
                    Swal.showValidationMessage('Enter up to 500 audit IDs at a time.');
                    return false;
                }
                return parsed.ids;
            }
        }).then(function(result) {
            if (!result.value || !result.value.length) {
                return;
            }
            window.location = site_url + 'admin/settings/manage-fvf-combined/view-by-audit?audit_ids=' + encodeURIComponent(result.value.join(','));
        });
    });

    $('#fvf_failed_jobs_btn').on('click', function() {
        confirmUtility(
            'Process failed jobs?',
            'Re-runs all failed jobs, including jobs that failed for any reason, so they can be processed again.',
            function() {
                runUtility('failed_jobs');
            }
        );
    });

    $('#fvf_missed_audits_btn').on('click', function() {
        confirmUtility(
            'Process missed audits?',
            'Inserts every completed audit that is missing from the FVF Combined table. The status panel under this button shows how far the check has reached and how many audits have been written.',
            function() {
                runUtility('missed_audits');
            }
        );
    });

    var missedProgressTimer = null;
    var missedPanelExpanded = false;
    var lastMissedStatus = '';

    function setMissedPanelExpanded(expanded) {
        missedPanelExpanded = !!expanded;
        $('#fvf_missed_progress').toggleClass('is-collapsed', !missedPanelExpanded);
        $('#fvf_missed_progress_toggle').attr('aria-expanded', missedPanelExpanded ? 'true' : 'false');
    }

    function missedProgressLabel(status) {
        if (status === 'processing') {
            return 'Processing';
        }
        if (status === 'done') {
            return 'Completed';
        }
        if (status === 'failed') {
            return 'Failed';
        }
        return 'Idle';
    }

    function missedProgressVisible(progress) {
        if (!progress) {
            return false;
        }
        if (progress.total) {
            return true;
        }
        if (progress.status === 'processing' || progress.status === 'failed') {
            return true;
        }
        return progress.status === 'done' && !!progress.message;
    }

    function showMissedStatus(text) {
        $('#fvf_missed_progress_text').text(text || 'Missed audits run started.');
        $('#fvf_missed_progress').removeAttr('hidden');
        setMissedPanelExpanded(true);
    }

    function missedProgressText(progress, processed, total, inCombined) {
        if (progress.message) {
            return progress.message;
        }
        return missedProgressLabel(progress.status)
            + ': ' + processed + ' of ' + total + ' processed'
            + ' · ' + inCombined + ' written to FVF Combined';
    }

    function renderMissedAuditsProgress(progress) {
        if (!missedProgressVisible(progress)) {
            $('#fvf_missed_progress').attr('hidden', true);
            return;
        }

        var processed = progress.processed || 0;
        var total = progress.total || 0;
        var inCombined = progress.in_combined || 0;
        var percent = total > 0 ? Math.min(100, Math.round((processed / total) * 100)) : 0;
        var text = missedProgressText(progress, processed, total, inCombined);
        if (progress.status === 'processing') {
            if (progress.current_audit_id) {
                text += ' · current audit ' + progress.current_audit_id;
            }
            if (progress.started_at) {
                text += ' · started ' + progress.started_at;
            }
        } else {
            var lastRun = progress.finished_at || progress.updated_at || progress.started_at;
            if (lastRun) {
                text += ' · last run ' + lastRun;
            }
        }

        $('#fvf_missed_progress_text').text(text);
        $('#fvf_missed_progress_bar').css('width', percent + '%');
        $('#fvf_missed_progress_ids').text(
            progress.audit_ids && progress.audit_ids.length
                ? 'Audit IDs: ' + progress.audit_ids.join(', ')
                : ''
        );
        $('#fvf_missed_progress').removeAttr('hidden');
        if (progress.status === 'processing' && lastMissedStatus !== 'processing') {
            setMissedPanelExpanded(true);
        }
        if (lastMissedStatus === '' && progress.status !== 'processing') {
            setMissedPanelExpanded(false);
        }
        var previousStatus = lastMissedStatus;
        lastMissedStatus = progress.status || '';
        if (previousStatus === 'processing' && lastMissedStatus !== 'processing' && progress.message) {
            showUtilityResult(lastMissedStatus !== 'failed', progress.message, false);
        }
    }

    function refreshMissedAuditsProgress(keepPolling) {
        $.ajax({
            type: 'GET',
            url: site_url + 'admin/settings/manage-fvf-combined/missed-audits-status',
            dataType: 'json',
            global: false,
            success: function(response) {
                var progress = response && response.progress ? response.progress : null;
                renderMissedAuditsProgress(progress);
                if (keepPolling && progress && progress.status === 'processing') {
                    startMissedAuditsPolling();
                    return;
                }
                if (progress && progress.status !== 'processing') {
                    stopMissedAuditsPolling();
                }
            }
        });
    }

    function startMissedAuditsPolling() {
        if (missedProgressTimer) {
            return;
        }
        missedProgressTimer = setInterval(function() {
            refreshMissedAuditsProgress(true);
        }, 4000);
    }

    function stopMissedAuditsPolling() {
        if (!missedProgressTimer) {
            return;
        }
        clearInterval(missedProgressTimer);
        missedProgressTimer = null;
    }

    $('#fvf_missed_progress_toggle').on('click', function() {
        setMissedPanelExpanded(!missedPanelExpanded);
    });

    refreshMissedAuditsProgress(true);
})();
</script>
