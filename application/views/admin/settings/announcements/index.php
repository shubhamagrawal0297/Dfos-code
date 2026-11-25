<?php $this->load->view("layout/header"); ?>
<style>
    .ann-content-icons { display: flex; gap: 8px; color: #6C7D91; align-items: center; }
    .ann-scope-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
    }
    .ann-scope-badge--home {
        background: #EEF2FF;
        color: #4338CA;
    }
    .ann-scope-badge--module {
        background: #ECFDF5;
        color: #047857;
    }
    .ann-scope-modules {
        margin-top: 6px;
        font-size: 12px;
        color: #475569;
        line-height: 1.4;
        max-width: 260px;
    }
    .ann-filter-row .form-group { margin-bottom: 12px; }
    .ann-filter-row .btn { min-width: 100px; height: 38px; border: none; border-radius: 4px; font-size: 14px; font-weight: 500; }
    .ann-filter-row .btn-success { background-color: #5570F1; color: #fff; }
    .ann-filter-row .btn-secondary { background-color: #F8FAFC; color: #6C7D91; }
    .ann-filter-btn-group { display: flex; gap: 10px; align-items: center; }
    .ann-filter-btn-group .btn { flex: 1; display: inline-flex; align-items: center; justify-content: center; }

    /* Single search field styling */
    .ann-search-wrap { position: relative; width: 100%; }
    .ann-search-wrap .ann-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 14px;
        height: 14px;
        opacity: 0.6;
        pointer-events: none;
    }
    .ann-search-wrap .ann-search-input {
        padding-left: 36px !important;
        height: 38px !important;
        border: 1px solid #E1E2E9 !important;
        border-radius: 4px !important;
        font-size: 14px !important;
        color: #495057 !important;
        background-color: #fff !important;
        box-shadow: none !important;
    }
    .ann-search-wrap .ann-search-input:focus { border-color: #5570F1 !important; }

    /* Themed Select2 dropdown */
    .ann-filter-row .select2-container { width: 100% !important; }
    .ann-filter-row .select2-container--default .select2-selection--single {
        height: 38px !important;
        border: 1px solid #E1E2E9 !important;
        border-radius: 4px !important;
        padding: 5px 12px !important;
        background-color: #fff !important;
        display: flex;
        align-items: center;
    }
    .ann-filter-row .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px !important;
        color: #495057 !important;
        font-size: 14px !important;
        padding-left: 0 !important;
    }
    .ann-filter-row .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
        right: 8px !important;
    }
    .ann-filter-row .select2-container--default.select2-container--focus .select2-selection--single,
    .ann-filter-row .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #5570F1 !important;
    }

    /* Themed Datepicker */
    .ann-datepicker-group { display: flex; position: relative; width: 100%; }
    .ann-datepicker-group .ann-datepicker {
        height: 38px !important;
        border: 1px solid #E1E2E9 !important;
        border-right: none !important;
        border-radius: 4px 0 0 4px !important;
        background-color: #fff !important;
        cursor: pointer;
        font-size: 14px !important;
        color: #495057 !important;
    }
    .ann-datepicker-group .input-group-append .input-group-text {
        height: 38px !important;
        background-color: #fff !important;
        border: 1px solid #E1E2E9 !important;
        border-left: none !important;
        border-radius: 0 4px 4px 0 !important;
        color: #6C7D91 !important;
        cursor: pointer;
        padding: 0 12px !important;
        display: flex;
        align-items: center;
    }
    .ann-datepicker-group:focus-within .ann-datepicker,
    .ann-datepicker-group:focus-within .input-group-append .input-group-text {
        border-color: #5570F1 !important;
    }
    .datepicker.datepicker-dropdown {
        z-index: 99999 !important;
        border: 1px solid #E1E2E9 !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
        border-radius: 8px !important;
        padding: 8px !important;
    }

    /* Hide any duplicate datatable search box */
    #sample_1_filter,
    .dataTables_filter {
        display: none !important;
    }

    /* Table headers and sort icon spacing */
    #sample_1 thead th {
        white-space: nowrap !important;
        vertical-align: middle !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #2C2D33 !important;
        border-bottom: 1px solid #E1E2E9 !important;
        padding: 12px 30px 12px 14px !important;
        position: relative;
    }
    #sample_1 thead th.sorting,
    #sample_1 thead th.sorting_asc,
    #sample_1 thead th.sorting_desc {
        padding-right: 32px !important;
        background-position: right 12px center !important;
        cursor: pointer;
    }
    #sample_1 thead th.ann-col-status {
        min-width: 120px !important;
        text-align: center !important;
        padding-right: 32px !important;
        padding-left: 14px !important;
    }
    #sample_1 thead th.ann-col-action {
        min-width: 90px !important;
        text-align: center !important;
        padding-left: 14px !important;
        padding-right: 14px !important;
        background-image: none !important;
        cursor: default !important;
    }
    #sample_1 thead th.ann-col-action:after,
    #sample_1 thead th.ann-col-action:before {
        display: none !important;
    }
    #sample_1 tbody td.ann-col-status,
    #sample_1 tbody td.ann-col-action {
        text-align: center !important;
    }
</style>
<div class="m-content ann-list-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption" style="width: 100%;">
                <div class="row align-items-center w-100 m-0 py-2">
                    
                    <!-- Title Column: Takes full width on mobile, half on tablet/desktop -->
                    <div class="col-12 col-sm-6 mb-2 mb-sm-0">
                        <h3 class="m-portlet__head-text m-0">Announcements</h3>
                    </div>
                    
                    <!-- Button Column: Aligns left on mobile, right on tablet/desktop -->
                    <div class="col-12 col-sm-6 d-flex justify-content-sm-end justify-content-start">
                        <a href="<?= site_url('admin/settings/announcements/create'); ?>" class="btn ann-btn">
                            <img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;" alt="">Add New
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <form class="m-form ann-filter-row" method="get" action="<?= site_url('admin/settings/announcements'); ?>">
                <div class="row align-items-end">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="form-group">
                            <label class="form-label">Search</label>
                            <div class="ann-search-wrap">
                                <img src="<?= site_url(); ?>assets/image_used/Search.svg" class="ann-search-icon" alt="">
                                <input class="form-control m-input ann-search-input" type="text" name="search" id="filter_search" value="<?= htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search title" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2">
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control m-input select2" name="is_active" id="filter_status">
                                <option value="">All status</option>
                                <option value="1" <?= (($filters['is_active'] ?? '') === '1') ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?= (($filters['is_active'] ?? '') === '0') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2">
                        <div class="form-group">
                            <label class="form-label">From date</label>
                            <div class="input-group date ann-datepicker-group">
                                <input class="form-control m-input ann-datepicker" type="text" name="start_date" id="start_date" value="<?= htmlspecialchars($filters['start_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
                                <span class="input-group-addon ann-datepicker-addon"><i class="la la-calendar"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2">
                        <div class="form-group">
                            <label class="form-label">To date</label>
                            <div class="input-group date ann-datepicker-group">
                                <input class="form-control m-input ann-datepicker" type="text" name="end_date" id="end_date" value="<?= htmlspecialchars($filters['end_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
                                <span class="input-group-addon ann-datepicker-addon"><i class="la la-calendar"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-lg-3">
                        <div class="form-group ann-filter-btn-group">
                            <button type="submit" class="btn btn-success">Filter</button>
                            <a href="<?= site_url('admin/settings/announcements'); ?>" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__body">
            <div class="m-portlet__body">
            <table class="table-bordered display hidden" id="sample_1" style="width:100%;">
                <thead>
                    <tr>
                        <th>Sr.No</th>
                        <th>Title</th>
                        <th>Shown On</th>
                        <th>Content</th>
                        <th>Target Role</th>
                        <th>Frequency</th>
                        <th>Schedule</th>
                        <th>Views</th>
                        <th class="text-center ann-col-status">Status</th>
                        <th class="text-center ann-col-action">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($announcements)): ?>
                        <?php $srNo = 0; ?>
                        <?php foreach ($announcements as $row): ?>
                            <?php
                                $srNo++;
                                $contentBits = array_filter(array_map('trim', explode(',', (string) $row['content_type'])));
                                $schedule = [];
                                if (!empty($row['start_date']) && $row['start_date'] !== '0000-00-00 00:00:00') {
                                    $schedule[] = date('d/m/Y', strtotime($row['start_date']));
                                }
                                if (!empty($row['end_date']) && $row['end_date'] !== '0000-00-00 00:00:00') {
                                    $schedule[] = date('d/m/Y', strtotime($row['end_date']));
                                }
                            ?>
                            <tr>
                                <td><?= (int) $srNo; ?></td>
                                <td><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if (empty($row['module_names'])): ?>
                                        <span class="ann-scope-badge ann-scope-badge--home">Home</span>
                                    <?php else: ?>
                                        <span class="ann-scope-badge ann-scope-badge--module">Module</span>
                                        <div class="ann-scope-modules"><?= htmlspecialchars(implode(', ', $row['module_names']), ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="ann-content-icons">
                                        <?php if (in_array('text', $contentBits, true)): ?><i class="fa fa-font" title="Text"></i><?php endif; ?>
                                        <?php if (in_array('image', $contentBits, true)): ?><i class="fa fa-image" title="Image"></i><?php endif; ?>
                                        <?php if (in_array('pdf', $contentBits, true)): ?><i class="fa fa-file-pdf-o" title="PDF"></i><?php endif; ?>
                                        <?php if (in_array('video', $contentBits, true)): ?><i class="fa fa-play-circle" title="Video"></i><?php endif; ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($row['target_role_label'] ?? 'All Roles', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars(ucfirst((string) $row['show_frequency']), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= !empty($schedule) ? htmlspecialchars(implode(' - ', $schedule), ENT_QUOTES, 'UTF-8') : 'Always'; ?></td>
                                <td><?= (int) $row['view_count']; ?></td>
                                <td class="text-center ann-col-status">
                                    <span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input type="checkbox" class="ann-toggle-status" data-id="<?= (int) $row['id']; ?>" <?= ((int) $row['is_active'] === 1) ? 'checked' : ''; ?>>
                                            <span></span>
                                        </label>
                                    </span>
                                </td>
                                <td class="text-center ann-col-action">
                                    <div class="dropdown">
                                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" alt="Actions" style="margin-top: 4px">
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="<?= site_url('admin/settings/announcements/edit/' . (int) $row['id']); ?>">
                                                <img src="<?= site_url(); ?>assets/image_used/edit.svg" alt="Edit"> Edit
                                            </a>
                                            <a class="dropdown-item" href="<?= site_url('admin/settings/announcements/stats/' . (int) $row['id']); ?>">
                                                <img src="<?= site_url(); ?>assets/image_used/chart.svg" alt="Stats"> Stats
                                            </a>
                                            <a class="dropdown-item" href="javascript:void(0)" onclick="showSweetAlert('<?= site_url('admin/settings/announcements/delete/' . (int) $row['id']); ?>')">
                                                <img src="<?= site_url(); ?>assets/image_used/Delete.svg" alt="Delete" class="deleteIcon ml-0"> Delete
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<style>
    .ann-list-page .m-portlet__head {
        padding-left: 24px !important;
        padding-right: 24px !important;
    }
    .ann-list-page .m-portlet.bg-white {
        background-color: #fff !important;
        width: 100%;
        overflow: hidden;
    }
    .ann-list-page .m-portlet .m-portlet__body .m-portlet__body {
        padding: 20px 24px 16px !important;
    }
    .ann-list-page .dataTables_wrapper,
    .ann-list-page .dataTables_scroll,
    .ann-list-page .dataTables_scrollHead,
    .ann-list-page .dataTables_scrollBody {
        width: 100% !important;
    }
    .ann-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 110px;
        width: auto !important;
        height: 38px !important;
        padding: 8px 18px !important;
        border-radius: 8px !important;
        border: 1px solid rgba(85, 112, 241, 0.45) !important;
        background: rgba(85, 112, 241, 0.12) !important;
        color: #5570F1 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        box-shadow: none !important;
        transition: background .15s ease, border-color .15s ease, color .15s ease;
    }
    .ann-btn img {
        width: 16px;
        height: 16px;
        margin-right: 8px;
        filter: invert(37%) sepia(72%) saturate(1844%) hue-rotate(213deg) brightness(98%) contrast(93%);
    }
    .ann-btn:hover,
    .ann-btn:focus {
        background: rgba(85, 112, 241, 0.22) !important;
        border-color: #5570F1 !important;
        color: #3d56d6 !important;
        text-decoration: none;
    }
    .sf-status-swal.swal2-popup {
        width: 420px;
        padding: 28px 28px 22px;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
    }
    .sf-status-swal-confirm .swal2-title,
    .sf-status-swal-confirm .swal2-icon {
        display: none !important;
    }
    .sf-status-swal-confirm .swal2-header {
        padding: 0;
    }
    .sf-status-swal .swal2-content {
        margin: 0;
        padding: 0;
    }
    .sf-status-swal .swal2-actions {
        margin: 22px 0 0;
        gap: 10px;
    }
    .sf-status-swal .swal2-styled {
        min-width: 110px;
        padding: 10px 22px;
        border-radius: 999px !important;
        font-size: 14px;
        font-weight: 600;
        box-shadow: none !important;
    }
    .sf-status-swal .swal2-confirm {
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.28) !important;
    }
    .sf-status-swal .swal2-cancel {
        background: #f1f5f9 !important;
        color: #475569 !important;
    }
    .sf-status-swal .swal2-cancel:hover {
        background: #e2e8f0 !important;
    }
    .sf-status-popup {
        text-align: center;
    }
    .sf-status-popup__icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
    }
    .sf-status-popup__icon.is-disable {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #b45309;
    }
    .sf-status-popup__badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .sf-status-popup__badge.is-disable {
        background: #fffbeb;
        color: #b45309;
    }
    .sf-status-popup__title {
        margin: 0 0 8px;
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.3;
    }
    .sf-status-popup__text {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #64748b;
    }
    @media (max-width: 767px) {
        .ann-list-page .m-portlet .m-portlet__body .m-portlet__body {
            padding: 16px 14px !important;
        }
        .ann-filter-btn-group {
            width: 100%;
        }
        .ann-filter-btn-group .btn {
            width: 50%;
        }
        .dataTables_wrapper {
            display: flex;
            flex-direction: column;
            overflow-x: auto;
        }
    }
</style>
<script>
    $(document).ready(function () {
        if ($.fn.select2) {
            $('#filter_status').select2({
                minimumResultsForSearch: -1,
                width: '100%'
            });
        }

        if ($.fn.datepicker) {
            $('.ann-datepicker').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true,
                clearBtn: true,
                orientation: 'bottom auto',
                templates: {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>'
                }
            });

            $('.ann-datepicker-group .input-group-text').on('click', function () {
                $(this).closest('.ann-datepicker-group').find('.ann-datepicker').datepicker('show').focus();
            });
        }

        var table = $('#sample_1').DataTable({
            order: [],
            dom: 'rtlip',
            scrollX: true,
            columnDefs: [
                { targets: [9], orderable: false }
            ],
            language: {
                lengthMenu: '_MENU_ items per page',
                info: '_START_ - _END_ of _TOTAL_ items',
            },
        });

        $('#filter_search').on('keyup', function () {
            table.search(this.value).draw();
        });

        $('#sample_1').removeClass('hidden');
    });

    $(document).on('change', '.ann-toggle-status', function () {
        var $el = $(this);
        $.ajax({
            url: "<?= site_url('admin/settings/announcements/toggle-status'); ?>",
            type: "POST",
            dataType: "json",
            data: { id: $el.data('id') },
            success: function (response) {
                if (!response || !response.status) {
                    $el.prop('checked', !$el.prop('checked'));
                }
            },
            error: function () {
                $el.prop('checked', !$el.prop('checked'));
            }
        });
    });

    function showSweetAlert(url) {
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon is-disable">&#9888;</div>'
            + '  <span class="sf-status-popup__badge is-disable">Delete</span>'
            + '  <h3 class="sf-status-popup__title">Are you sure?</h3>'
            + '  <p class="sf-status-popup__text">Are you sure you want to delete?</p>'
            + '</div>';

        Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
</script>
