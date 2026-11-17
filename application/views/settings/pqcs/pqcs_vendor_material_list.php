<?php
$user_role = $this->session->userdata('is_user_logged_in')['USER_ROLE'];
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
    }
    .sf-status-badge--active {
        background: #dcfce7;
        color: #166534;
    }
    .sf-status-badge--inactive {
        background: #fee2e2;
        color: #991b1b;
    }
    .sf-workflow-create-btn {
        display: inline-flex;
        align-items: center;
        padding: 5px 14px;
        border: 1px solid #2563eb;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .sf-workflow-create-btn:hover:not(:disabled) {
        background: #2563eb;
        color: #ffffff;
    }
    .sf-flow-page.pqcs-vendor-material-page .sf-flow-actions .action_btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        margin: 0 6px 0 0;
        padding: 0;
        border-radius: 7px;
        background: rgba(239, 239, 239) !important;
        color: #000000;
    }
    .sf-flow-page.pqcs-vendor-material-page .sf-flow-actions .action_btn:last-child {
        margin-right: 0;
    }
    .sf-flow-page.pqcs-vendor-material-page .sf-flow-actions .action_btn i {
        font-size: 20px;
        line-height: 1;
        color: #000000;
    }
    .pqcs-check-workflow-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }
    .sf-vc-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        margin: 0;
    }
    .sf-vc-switch input { opacity: 0; width: 0; height: 0; }
    .sf-vc-switch__slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #cbd5e1;
        transition: .3s;
        border-radius: 24px;
    }
    .sf-vc-switch__slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }
    .sf-vc-switch input:checked + .sf-vc-switch__slider {
        background-color: #10b981;
    }
    .sf-vc-switch input:checked + .sf-vc-switch__slider:before {
        transform: translateX(20px);
    }
    .pqcs-import-note {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 12px;
    }

    .sf-flow-page.pqcs-vendor-material-page .sf-flow-table-area {
        --sf-flow-row-gutter: 18px;
    }

    .sf-flow-page.pqcs-vendor-material-page .dataTables_wrapper {
        margin-top: 0 !important;
    }

    .sf-flow-page.pqcs-vendor-material-page .sf-flow-table-main > .d-flex {
        justify-content: flex-start !important;
        padding: 18px 20px 16px var(--sf-flow-row-gutter, 18px) !important;
        margin: 0 !important;
    }

    .sf-flow-page.pqcs-vendor-material-page #sample_1_filter,
    .sf-flow-page.pqcs-vendor-material-page .sf-flow-table-main .dataTables_filter {
        float: none !important;
        text-align: left !important;
        margin: 0 !important;
    }

    .sf-flow-page.pqcs-vendor-material-page #sample_1_filter label,
    .sf-flow-page.pqcs-vendor-material-page .sf-flow-table-main .dataTables_filter label {
        margin: 0 !important;
    }

    .sf-flow-page.pqcs-vendor-material-page #sample_1_filter input[type="search"],
    .sf-flow-page.pqcs-vendor-material-page .dataTables_filter input[type="search"] {
        padding: 0 16px 0 44px !important;
        margin-left: 0 !important;
        background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
        background-repeat: no-repeat !important;
        background-position: 16px center !important;
        background-size: 16px 16px !important;
    }

    .sf-flow-page.pqcs-vendor-material-page #sample_1 th.pqcs-toggle-head,
    .sf-flow-page.pqcs-vendor-material-page #sample_1 td.pqcs-toggle-cell {
        text-align: center !important;
        vertical-align: middle !important;
    }

    .sf-flow-page.pqcs-vendor-material-page .pqcs-toggle-cell .sf-vc-switch {
        vertical-align: middle;
    }

    .sf-flow-page.pqcs-vendor-material-page #sample_1 td.pqcs-remark-cell,
    .sf-flow-page.pqcs-vendor-material-page .dataTables_scrollBody td.pqcs-remark-cell {
        white-space: normal !important;
        min-width: 220px;
        max-width: 360px;
        vertical-align: middle !important;
    }

    .pqcs-remark {
        display: inline-block;
        max-width: 340px;
        font-size: 12px;
        line-height: 1.45;
        color: #475569;
        word-break: break-word;
    }

    .sf-status-popup__note {
        margin: 12px 0 0;
        padding: 10px 12px;
        border-radius: 8px;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        line-height: 1.5;
        text-align: left;
    }

    #pqcs_material_modal .modal-body,
    #pqcs_import_modal .modal-body {
        padding: 12px 24px 20px !important;
    }

    #pqcs_material_modal .modal-header,
    #pqcs_import_modal .modal-header {
        padding: 24px 24px 16px !important;
    }

    #pqcs_material_modal .modal-footer,
    #pqcs_import_modal .modal-footer {
        padding: 16px 24px 24px !important;
        border-top: 1px solid #e2e8f0;
    }

    #pqcs_material_modal .modal-body .row,
    #pqcs_import_modal .modal-body .row {
        margin-left: 0;
        margin-right: 0;
    }

    #pqcs_material_modal .modal-body .row > [class*="col-"],
    #pqcs_import_modal .modal-body .row > [class*="col-"] {
        padding-left: 12px;
        padding-right: 12px;
    }
</style>

<div class="m-content sf-flow-page pqcs-vendor-material-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-list-page-header-card">
        <div class="m-portlet__head sf-list-page-head">
            <div class="m-portlet__head-caption sf-list-page-head__inner">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text sf-page-head">
                        <span class="sf-page-head__icon">
                            <img src="<?= site_url(); ?>assets/image_used/document-text-active.svg" alt="">
                        </span>
                        <span class="sf-page-head__text">PQCS Vendor Material Management</span>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view('layout/flash_messages'); ?>

    <div class="sf-flow-toolbar" id="sf_flow_toolbar">
        <div class="sf-flow-toolbar__card">
            <div class="sf-flow-toolbar__top sf-flow-toolbar__content">
                <div class="sf-flow-toolbar__left">
                    <button type="button" class="sf-action-btn" id="pqcs_add_btn">
                        <img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" alt="">
                        <span>Add Record</span>
                    </button>
                    <button type="button" class="sf-action-btn" id="pqcs_import_btn">
                        <img src="<?= site_url(); ?>assets/image_used/document-upload.svg" alt="">
                        <span>Import Excel</span>
                    </button>
                    <a href="<?= site_url('admin/pqcs/vendor-material/template'); ?>" class="sf-action-btn">
                        <img src="<?= site_url(); ?>assets/image_used/document-text-active.svg" alt="">
                        <span>Download Template</span>
                    </a>
                    <button type="button" class="sf-action-btn" id="pqcs_create_workflow_all_btn">
                        <img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" alt="">
                        <span>Create Workflow</span>
                    </button>
                </div>
                <div class="sf-flow-toolbar__right">
                    <a href="<?= site_url('admin/pqcs/vendor-material/export'); ?>" class="sf-action-btn">
                        <img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" alt="">
                        <span>Export Excel</span>
                    </a>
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
                                <th>Vendor Code</th>
                                <th>Plant</th>
                                <th>Material Name</th>
                                <th>Part Name</th>
                                <th>Workflow</th>
                                <th>Remarks</th>
                                <th class="pqcs-toggle-head">Active / InActive</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="pqcs_material_modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pqcs_material_modal_title">Add PQCS Vendor Material</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="pqcs_material_form">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="id" id="pqcs_material_id" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Vendor Code <span class="required-star">*</span></label>
                                <input type="text" class="form-control" name="scp_vendor" id="pqcs_scp_vendor" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Plant <span class="required-star">*</span></label>
                                <input type="text" class="form-control" name="plant" id="pqcs_plant" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Material Name <span class="required-star">*</span></label>
                                <input type="text" class="form-control" name="material" id="pqcs_material" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Part Name <span class="required-star">*</span></label>
                                <input type="text" class="form-control" name="part_name" id="pqcs_part_name" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="pqcs_material_submit_btn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="pqcs_import_modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import PQCS Vendor Material</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="pqcs_import_form" enctype="multipart/form-data">
                <div class="modal-body">
                    <p class="pqcs-import-note">
                        Use the official template with columns:
                        <strong>Vendor Code, Plant, Material Name, Part Name</strong>.
                        Rows with the same Vendor Code and Material Name as an existing record will be skipped.
                    </p>
                    <div class="form-group">
                        <label>Excel File <span class="required-star">*</span></label>
                        <input type="file" class="form-control" name="import_file" id="pqcs_import_file" accept=".xlsx,.xls" required>
                    </div>
                    <div id="pqcs_import_errors" class="text-danger" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Import</button>
                </div>
            </form>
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

    function showControlStatusConfirmSwal(config) {
        var statusAction = config.isEnable ? 'Activate' : 'Deactivate';
        var confirmColor = config.isEnable ? '#10b981' : '#f59e0b';
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon ' + (config.isEnable ? 'is-enable' : 'is-disable') + '">'
            + (config.isEnable ? '&#10003;' : '&#9888;')
            + '  </div>'
            + '  <span class="sf-status-popup__badge ' + (config.isEnable ? 'is-enable' : 'is-disable') + '">' + config.badgeLabel + '</span>'
            + '  <h3 class="sf-status-popup__title">Are you sure?</h3>'
            + '  <p class="sf-status-popup__text">' + config.message + '</p>'
            + '</div>';

        return Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: 'Yes, ' + statusAction,
            cancelButtonText: 'Cancel',
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        });
    }

    function resetMaterialForm() {
        $('#pqcs_material_id').val('');
        $('#pqcs_scp_vendor, #pqcs_plant, #pqcs_material, #pqcs_part_name').val('');
        $('#pqcs_material_modal_title').text('Add PQCS Vendor Material');
    }

    $('#pqcs_add_btn').on('click', function() {
        resetMaterialForm();
        $('#pqcs_material_modal').modal('show');
    });

    $(document).on('click', '.pqcs-material-edit-btn', function() {
        $('#pqcs_material_id').val($(this).data('id'));
        $('#pqcs_scp_vendor').val($(this).data('vendor'));
        $('#pqcs_plant').val($(this).data('plant'));
        $('#pqcs_material').val($(this).data('material'));
        $('#pqcs_part_name').val($(this).data('part'));
        $('#pqcs_material_modal_title').text('Edit PQCS Vendor Material');
        $('#pqcs_material_modal').modal('show');
    });

    $('#pqcs_import_btn').on('click', function() {
        $('#pqcs_import_form')[0].reset();
        $('#pqcs_import_errors').hide().html('');
        $('#pqcs_import_modal').modal('show');
    });

    $('#pqcs_material_form').on('submit', function(e) {
        e.preventDefault();
        var $btn = $('#pqcs_material_submit_btn');
        $btn.prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/pqcs/vendor-material/store',
            data: $(this).serialize() + '&' + csrf_name + '=' + csrf_token,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#pqcs_material_modal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                    }).then(function() {
                        $('#sample_1').DataTable().ajax.reload(null, false);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                        customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                    });
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to save the record.' });
            },
            complete: function() {
                $btn.prop('disabled', false);
            }
        });
    });

    $('#pqcs_import_form').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append(csrf_name, csrf_token);

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/pqcs/vendor-material/import',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#pqcs_import_modal').modal('hide');
                    var msg = response.message;
                    if (response.errors && response.errors.length) {
                        msg += '\n\n' + response.errors.join('\n');
                    }
                    Swal.fire({
                        icon: 'success',
                        title: 'Import Complete',
                        text: msg,
                        customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                    }).then(function() {
                        $('#sample_1').DataTable().ajax.reload(null, false);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Import Failed',
                        text: response.message,
                        customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                    });
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to import the file.' });
            }
        });
    });

    $('#pqcs_create_workflow_all_btn').on('click', function() {
        var $btn = $(this);
        if ($btn.prop('disabled')) {
            return;
        }

        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon is-enable">&#43;</div>'
            + '  <span class="sf-status-popup__badge is-enable">PQCS Workflow</span>'
            + '  <h3 class="sf-status-popup__title">Create workflows?</h3>'
            + '  <p class="sf-status-popup__text">This will create a workflow for every active record that does not already have one. Matching records are picked from newest to oldest, and each one follows the same process as the Create Workflow action on a row.</p>'
            + '  <p class="sf-status-popup__note">Note: This process runs in the background. You can keep working on this page. Refresh the list later to see the updated workflow status and remarks.</p>'
            + '</div>';

        Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: 'Yes, Create Workflows',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: { popup: 'sf-status-swal sf-status-swal-confirm' }
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            $btn.prop('disabled', true);
            $btn.find('span').text('Starting...');

            $.ajax({
                type: 'POST',
                url: site_url + 'admin/pqcs/vendor-material/create-workflow-all',
                data: {
                    csrf_token: csrf_token
                },
                dataType: 'json',
                success: function(response) {
                    var queued = parseInt(response.queued, 10) || 0;
                    if (!response.success) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Unable to Start',
                            text: response.message,
                            customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                        });
                        return;
                    }

                    Swal.fire({
                        icon: queued > 0 ? 'success' : 'info',
                        title: queued > 0 ? 'Started in Background' : 'Nothing to Create',
                        text: response.message,
                        customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                    });
                },
                error: function() {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to start workflow creation.' });
                },
                complete: function() {
                    $btn.prop('disabled', false);
                    $btn.find('span').text('Create Workflow');
                }
            });
        });
    });

    $(document).on('click', '.pqcs-check-workflow-btn', function() {
        var $btn = $(this);
        var recordId = $btn.data('id');
        if ($btn.prop('disabled')) {
            return;
        }

        $btn.prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/pqcs/vendor-material/check-workflow',
            data: {
                id: recordId,
                csrf_token: csrf_token
            },
            dataType: 'json',
            success: function(response) {
                if (!response.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to Check',
                        text: response.message,
                        customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                    });
                    return;
                }

                if (response.exists) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Form Exists',
                        text: response.message,
                        customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                    }).then(function() {
                        $('#sample_1').DataTable().ajax.reload(null, false);
                    });
                    return;
                }

                var popupHtml = ''
                    + '<div class="sf-status-popup">'
                    + '  <div class="sf-status-popup__icon is-enable">&#43;</div>'
                    + '  <span class="sf-status-popup__badge is-enable">PQCS Workflow</span>'
                    + '  <h3 class="sf-status-popup__title">Form does not exist</h3>'
                    + '  <p class="sf-status-popup__text">This form does not exist. Do you want to create the workflow for this record?</p>'
                    + '</div>';

                Swal.fire({
                    html: popupHtml,
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Create Workflow',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#94a3b8',
                    allowOutsideClick: false,
                    focusConfirm: false,
                    customClass: { popup: 'sf-status-swal sf-status-swal-confirm' }
                }).then(function(result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: site_url + 'admin/pqcs/vendor-material/create-checked-workflow',
                        data: {
                            id: recordId,
                            csrf_token: csrf_token
                        },
                        dataType: 'json',
                        success: function(createResponse) {
                            if (createResponse.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Workflow Created',
                                    text: createResponse.message,
                                    customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                                }).then(function() {
                                    $('#sample_1').DataTable().ajax.reload(null, false);
                                });
                                return;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Unable to Create',
                                text: createResponse.message,
                                customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                            });
                        },
                        error: function() {
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to create the workflow.' });
                        }
                    });
                });
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to check this form.' });
            },
            complete: function() {
                $btn.prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.pqcs-create-workflow-btn', function() {
        var $btn = $(this);
        var recordId = $btn.data('id');

        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon is-enable">&#43;</div>'
            + '  <span class="sf-status-popup__badge is-enable">PQCS Workflow</span>'
            + '  <h3 class="sf-status-popup__title">Create workflow?</h3>'
            + '  <p class="sf-status-popup__text">A PQCS workflow will be created for this record and the bot will be triggered.</p>'
            + '</div>';

        Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: 'Yes, Create',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: { popup: 'sf-status-swal sf-status-swal-confirm' }
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            $btn.prop('disabled', true).text('Creating...');

            $.ajax({
                type: 'POST',
                url: site_url + 'admin/pqcs/vendor-material/create-workflow',
                data: {
                    id: recordId,
                    csrf_token: csrf_token
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Workflow Created',
                            text: response.message,
                            customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                        }).then(function() {
                            $('#sample_1').DataTable().ajax.reload(null, false);
                        });
                    } else {
                        $btn.prop('disabled', false).text('Create Workflow');
                        Swal.fire({
                            icon: 'error',
                            title: 'Unable to Create',
                            text: response.message,
                            customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                        });
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text('Create Workflow');
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to create the workflow.' });
                }
            });
        });
    });

    $(document).on('change', '.pqcs-material-status-toggle', function() {
        var $toggle = $(this);
        var previousChecked = !$toggle.prop('checked');
        var isEnable = $toggle.prop('checked');
        var recordId = $toggle.data('id');

        showControlStatusConfirmSwal({
            badgeLabel: 'PQCS Vendor Material Status',
            message: 'Do you really want to ' + (isEnable ? 'activate' : 'deactivate') + ' this record?',
            isEnable: isEnable
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/pqcs/vendor-material/update-status',
                    data: {
                        id: recordId,
                        status: isEnable ? 1 : 0,
                        csrf_token: csrf_token
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated',
                                text: response.message,
                                customClass: { popup: 'sf-status-swal sf-status-swal-result' }
                            }).then(function() {
                                $('#sample_1').DataTable().ajax.reload(null, false);
                            });
                        } else {
                            $toggle.prop('checked', previousChecked);
                            Swal.fire({ icon: 'error', title: 'Error', text: response.message });
                        }
                    },
                    error: function() {
                        $toggle.prop('checked', previousChecked);
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to update status.' });
                    }
                });
            } else {
                $toggle.prop('checked', previousChecked);
            }
        });
    });

    $('#sample_1').dataTable({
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
            url: site_url + 'admin/pqcs/vendor-material/list-filter',
            data: function(d) {
                d[csrf_name] = csrf_token;
            }
        },
        initComplete: function() {
            var $searchInput = $('#sample_1_filter input[type="search"]');
            $('#sample_1_filter img').remove();
            $searchInput.attr('placeholder', 'Search');
            hideSfFlowTableSkeleton();
            wrapSfDataTableFooter('#sample_1');
        },
        drawCallback: function() {
            hideSfFlowTableSkeleton();
            wrapSfDataTableFooter('#sample_1');
        },
        columnDefs: [
            { targets: 5, className: 'pqcs-remark-cell' },
            { targets: 6, className: 'pqcs-toggle-cell' }
        ],
        columns: [
            { data: 'scp_vendor' },
            { data: 'plant' },
            { data: 'material' },
            { data: 'part_name' },
            { data: 'workflow_html' },
            { data: 'remarks' },
            { data: 'status_toggle' },
            { data: 'created_at' },
            { data: 'updated_at' },
            { data: 'actions' }
        ]
    });
})();
</script>
