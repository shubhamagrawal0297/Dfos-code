<!-- //@mitesh@13052026#ChangeUserButtonForWorkspaceOnly -->
<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/datatable_custom.css">
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">

<style type="text/css">
    .datepicker {
        z-index: 9999 !important;
    }

    .swal2-icon.swal2-warning {
        font-size: 15px !important;
    }

    .sf-status-popup__details {
        margin-top: 20px;
        padding: 16px 18px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        text-align: left;
    }

    .sf-status-popup__details-row + .sf-status-popup__details-row {
        margin-top: 10px;
    }

    .sf-status-popup__details-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 3px;
    }

    .sf-status-popup__details-value {
        font-size: 14px;
        line-height: 1.5;
        color: #1f2937;
        word-break: break-word;
    }

    .sf-status-popup__pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 6px;
    }

    .sf-status-popup__pill {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        word-break: break-word;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
    }

    .sf-status-popup__pill--form {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .sf-status-popup__pill--user {
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .sf-status-swal.sf-change-user-confirm-swal.swal2-popup {
        width: 600px !important;
        max-width: calc(100vw - 32px) !important;
        min-height: 420px !important;
        padding: 36px 36px 30px !important;
    }

    .sf-change-user-confirm-swal .sf-status-popup__details {
        min-height: 120px;
    }

    .sf-change-user-confirm-swal .swal2-actions {
        margin-top: 28px !important;
    }

    .swal2-container.sf-change-user-confirm-swal {
        z-index: 2005 !important;
    }

    .sf-flow-page #sample_1 > thead,
    .sf-flow-page #sample_1 thead th,
    .sf-flow-page .dataTables_scrollHead thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border-color: #e2e8f0 !important;
    }

    .sf-flow-page .dataTables_scrollHead {
        background: #fff;
        overflow: hidden !important;
    }

    .sf-flow-page .dataTables_scrollHead table {
        margin-bottom: 0 !important;
    }

    .sf-flow-page .dataTables_scrollBody {
        border-bottom: 1px solid #e2e8f0;
        overflow-x: auto !important;
        overflow-y: auto !important;
    }

    .sf-change-user-page--loading .sf-change-user-header-content {
        visibility: hidden !important;
        position: absolute !important;
        width: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
        pointer-events: none;
    }

    .sf-change-user-header-skeleton {
        display: none;
        padding: 18px 20px;
    }

    .sf-change-user-page--loading .sf-change-user-header-skeleton {
        display: block;
    }

    .sf-change-user-header-skeleton__line {
        height: 28px;
        width: min(320px, 70%);
        border-radius: 8px;
        background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
        background-size: 200% 100%;
        animation: sf-change-user-shimmer 1.4s ease-in-out infinite;
    }

    .sf-change-user-skeleton-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .sf-change-user-skeleton-toolbar__search {
        flex: 1 1 260px;
        max-width: 320px;
        height: 40px !important;
        margin-bottom: 0 !important;
    }

    .sf-change-user-skeleton-toolbar__btn {
        flex: 0 0 150px;
        height: 38px !important;
        margin-bottom: 0 !important;
    }

    @keyframes sf-change-user-shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    .sf-change-user-page .m-body .m-content {
        background: #F2F3F8;
    }

    .sf-flow-page .sf-flow-table-area {
        --sf-flow-row-gutter: 12px;
    }

    .sf-flow-page .sf-flow-table-area .dataTables_wrapper > .d-flex {
        padding-left: var(--sf-flow-row-gutter) !important;
    }

    .sf-flow-page #sample_1_filter label {
        position: relative !important;
        display: block !important;
        width: 100%;
        max-width: 320px;
        margin-bottom: 0 !important;
    }

    .sf-flow-page #sample_1_filter img {
        display: none !important;
    }

    .sf-flow-page #sample_1_filter input[type="search"] {
        box-sizing: border-box !important;
        width: 100% !important;
        min-width: 260px !important;
        height: 40px !important;
        padding: 0 16px 0 48px !important;
        margin-left: 0 !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        background-color: #fff !important;
        background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
        background-repeat: no-repeat !important;
        background-position: 16px center !important;
        background-size: 16px 16px !important;
        font-size: 14px !important;
        color: #1f2937 !important;
    }

    .sf-flow-page #sample_1_filter input[type="search"]::placeholder {
        color: #94a3b8;
    }

    .sf-flow-page #sample_1_filter input[type="search"]:focus {
        outline: none;
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    .sf-flow-page #sample_1 thead th:first-child,
    .sf-flow-page #sample_1 tbody td:first-child {
        width: 56px !important;
        min-width: 56px !important;
        max-width: 56px !important;
        text-align: center !important;
        vertical-align: middle !important;
    }

    .sf-flow-page #sample_1 thead th:nth-child(4),
    .sf-flow-page #sample_1 tbody td:nth-child(4) {
        min-width: 120px !important;
    }

    .sf-flow-page #sample_1 thead th:nth-child(5),
    .sf-flow-page #sample_1 tbody td:nth-child(5) {
        min-width: 180px !important;
    }
    .sf-formname-modal #userSelect.form-control.m-input {
        height: 42px !important;
        padding: 10px 16px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        color: #1f2937 !important;
        background: #fff !important;
        appearance: auto;
        -webkit-appearance: auto;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }
    .sf-formname-modal #userSelect.form-control.m-input:focus {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
        background: #fff !important;
    }
    #changeUserModal.sf-formname-modal .sf-formname-modal__content,
    #changeUserModal.sf-formname-modal .sf-formname-modal__body,
    #changeUserModal.sf-formname-modal .modal-dialog {
        overflow: visible !important;
    }
    #changeUserModal .sf-formname-modal__header {
        align-items: center !important;
    }
    #changeUserModal .sf-formname-modal__header-inner {
        align-items: center !important;
        gap: 16px;
    }
    #changeUserModal .sf-formname-modal__icon {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    #changeUserModal .sf-formname-modal__icon img {
        display: block;
        width: 20px;
        height: 20px;
        object-fit: contain;
    }
    #changeUserModal .sf-formname-modal__header-text {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 52px;
    }
    #changeUserModal .sf-formname-modal__title.modal-title {
        margin: 0 !important;
        padding: 0 !important;
        line-height: 1.3 !important;
    }
    #changeUserModal .sf-formname-modal__subtitle {
        margin: 4px 0 0 !important;
        line-height: 1.4 !important;
    }
    #changeUserModal .select2-container {
        width: 100% !important;
        z-index: 2001 !important;
    }
    #changeUserModal .select2-container--default .select2-selection--single {
        height: 42px !important;
        min-height: 42px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        background: #fff !important;
        position: relative;
    }
    #changeUserModal .select2-container--default .select2-selection--single .select2-selection__rendered {
        display: block !important;
        width: 100% !important;
        height: 42px !important;
        line-height: 42px !important;
        padding: 0 52px 0 16px !important;
        margin: 0 !important;
        color: #1f2937 !important;
        font-size: 14px !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #changeUserModal .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94a3b8 !important;
        line-height: 42px !important;
        margin: 0 !important;
    }
    #changeUserModal .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute;
        top: 50%;
        right: 30px;
        transform: translateY(-50%);
        float: none !important;
        margin: 0 !important;
        padding: 0;
        width: 18px;
        height: 18px;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 400;
        line-height: 1;
        color: #94a3b8;
        cursor: pointer;
        z-index: 2;
    }
    #changeUserModal .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #64748b;
    }
    #changeUserModal .select2-container--default .select2-selection--single .select2-selection__arrow {
        position: absolute;
        top: 0;
        right: 0;
        height: 42px !important;
        width: 28px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        pointer-events: none;
    }
    #changeUserModal .select2-container--default .select2-selection--single .select2-selection__arrow b {
        position: static !important;
        margin: 0 !important;
        border-color: #64748b transparent transparent transparent !important;
        border-width: 5px 4px 0 4px !important;
    }
    body.change-user-modal-open .select2-dropdown {
        z-index: 2002 !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
    }
    #changeUserModal .select2-dropdown .select2-search--dropdown {
        display: block;
        padding: 8px 10px 6px;
    }
    #changeUserModal .select2-dropdown .select2-search--dropdown .select2-search__field {
        width: 100% !important;
        box-sizing: border-box;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        padding: 6px 10px !important;
        height: 34px !important;
        font-size: 14px !important;
        color: #1f2937 !important;
        outline: none;
    }
    #changeUserModal .select2-dropdown .select2-search--dropdown .select2-search__field:focus {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    #changeUserModal .select2-results__options {
        max-height: 220px;
        overflow-y: auto;
    }
</style>
<script>document.body.classList.add('sf-change-user-page', 'sf-change-user-page--loading');</script>
<form id="assignUserForm" action="<?= site_url('admin/formviaform/report/assignUser') ?>" method="POST">
<div class="m-content sf-flow-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-list-page-header-card" id="change_user_header_card">
        <div class="sf-change-user-header-skeleton" id="change_user_header_skeleton" aria-hidden="true">
            <div class="sf-change-user-header-skeleton__line"></div>
        </div>
        <div class="sf-change-user-header-content">
        <div class="m-portlet__head sf-list-page-head">
            <div class="m-portlet__head-caption sf-list-page-head__inner">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text sf-page-head">
                        <span class="sf-page-head__icon">
                            <img src="<?= site_url(); ?>assets/image_used/Manage.svg" alt="">
                        </span>
                        <span class="sf-page-head__text">
                            Reassign User<?= !empty($forms) ? ' - ' . $forms[0]->fvf_main_form_name : '' ?>
                        </span>
                    </h3>
                </div>
            </div>
        </div>
        </div>
    </div>
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="m-portlet m-portlet--mobile rounded-12 sf-list-page-table-card">
        <div class="m-portlet__body sf-flow-table-area sf-flow-table-area--loading" id="change_user_table_container">
            <div id="change_user_table_skeleton" class="sf-flow-table-skeleton" aria-hidden="true">
                <div class="sf-change-user-skeleton-toolbar">
                    <div class="sf-flow-table-skeleton__row sf-change-user-skeleton-toolbar__search"></div>
                    <div class="sf-flow-table-skeleton__row sf-change-user-skeleton-toolbar__btn"></div>
                </div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
                <div class="sf-flow-table-skeleton__row"></div>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>
                            <div class="sf-id-cell sf-id-cell--head">
                                <div class="m-checkbox-list">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" id="select_all" value="" />
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </th>
                        <th>Form</th>
                        <th>Form Type</th>
                        <th>Audit ID</th>
                        <th>Audited By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(!empty($forms)){
                        foreach($forms as $val){
                            ?>
                            <tr>
                                <td>
                                    <div class="sf-id-cell">
                                        <div class="m-checkbox-list">
                                            <label class="m-checkbox m-checkbox--brand">
                                                <input type="checkbox" class="checkbox" value="<?= $val->fvf_main_audit_id; ?>" name="audit_id[]" data-assigned-users="<?= htmlspecialchars((string) ($val->assigned_users ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                                <span></span>
                                            </label>
                                        </div>
                                    </div>
                                </td>
                                <td><?= $val->fvf_main_form_name; ?></td>
                                <td><?= $val->linked_mainaudit_id?'Secondary Form':'Main Form'; ?></td>
                                <td><?= $val->fvf_main_audit_id; ?></td>
                                <td><?= $val->audited_by; ?></td>
                            </tr>
                            <?php
                        }
                    } else { ?>
                        <tr>
                            <td colspan="5" class="text-center">No Audit Data Found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="consumption_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Remark
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="consumption_div">

                </div>
            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>
<div class="modal hide fade sf-formname-modal" id="changeUserModal" tabindex="-1" role="dialog" aria-labelledby="changeUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content sf-formname-modal__content">
            <div class="modal-header sf-formname-modal__header">
                <div class="sf-formname-modal__header-inner">
                    <div class="sf-formname-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/Manage.svg" width="20" alt="">
                    </div>
                    <div class="sf-formname-modal__header-text">
                        <h3 class="modal-title sf-formname-modal__title" id="changeUserModalLabel">Reassign User</h3>
                        <p class="sf-formname-modal__subtitle">Select a user to assign to the selected forms</p>
                    </div>
                </div>
                <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-formname-modal__body">
                <div class="sf-formname-modal__field">
                    <label for="userSelect">Select User</label>
                    <select class="form-control m-input" id="userSelect" name="selected_user" data-sf-manual-select2="1">
                        <option value="">Select a user...</option>
                    </select>
                </div>
                <div class="sf-formname-modal__footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="submitChangeUser">Submit</button>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    function wrapChangeUserDataTableFooter(tableSelector) {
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

        $wrapper.find('.dataTables_processing').appendTo($main.find('.sf-dt-table-panel').first().length
            ? $main.find('.sf-dt-table-panel').first()
            : $main);
    }

    function syncChangeUserTableHorizontalScroll(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $scrollBody = $wrapper.find('.dataTables_scrollBody');
        var $scrollHead = $wrapper.find('.dataTables_scrollHead');

        if (!$scrollBody.length || !$scrollHead.length) {
            return;
        }

        $scrollHead.scrollLeft($scrollBody.scrollLeft());

        $scrollBody.off('scroll.sfChangeUserSync').on('scroll.sfChangeUserSync', function() {
            $scrollHead.scrollLeft(this.scrollLeft);
        });
    }

    function syncChangeUserTableLayout() {
        if (!$.fn.DataTable.isDataTable('#sample_1')) {
            return;
        }
        $('#sample_1').DataTable().columns.adjust();
        syncChangeUserTableHorizontalScroll('#sample_1');
    }

    var changeUserPageSkeletonHidden = false;

    function hideChangeUserPageSkeleton() {
        if (changeUserPageSkeletonHidden) {
            return;
        }
        changeUserPageSkeletonHidden = true;
        $('body').removeClass('sf-change-user-page--loading');
        $('#change_user_header_skeleton').remove();
        $('#change_user_table_skeleton').remove();
        $('#change_user_table_container').removeClass('sf-flow-table-area--loading');
    }

    var changeUserLookup = <?= json_encode($users_lookup ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

    function initChangeUserSelect2() {
        var $select = $('#userSelect');
        if (!$select.length) {
            return;
        }

        if ($select.data('select2')) {
            $select.select2('destroy');
        }

        $select.select2({
            placeholder: 'Select a user...',
            width: '100%',
            allowClear: true,
            minimumResultsForSearch: 0,
            dropdownParent: $('#changeUserModal')
        });

        $select.off('select2:open.changeUserSearch select2:close.changeUserSearch')
            .on('select2:open.changeUserSearch', function () {
                $(document).off('focusin.bs.modal');
                window.setTimeout(function () {
                    var $search = $('#changeUserModal .select2-container--open .select2-search__field');
                    if ($search.length) {
                        $search.trigger('focus');
                    }
                }, 0);
            })
            .on('select2:close.changeUserSearch', function () {
                if ($('#changeUserModal').hasClass('show')) {
                    $('#changeUserModal').trigger('focus');
                }
            });
    }

    function escapeHtml(text) {
        return $('<div>').text(text || '').html();
    }

    function getReassignConfirmDetails() {
        var formNames = [];
        var formCounts = {};

        $('.checkbox:checked').each(function () {
            var formName = $.trim($(this).closest('tr').find('td').eq(1).text());
            if (!formName) {
                return;
            }
            if (!formCounts[formName]) {
                formCounts[formName] = 0;
                formNames.push(formName);
            }
            formCounts[formName]++;
        });

        var formLabel = formNames.map(function (name) {
            return formCounts[name] > 1 ? name + ' (' + formCounts[name] + ' audits)' : name;
        });

        return {
            formLabels: formLabel,
            userName: $.trim($('#userSelect option:selected').text()),
            selectedCount: $('.checkbox:checked').length,
            uniqueFormCount: formNames.length
        };
    }

    function buildReassignConfirmPillsHtml(confirmDetails) {
        var formPillsHtml = confirmDetails.formLabels.map(function (label) {
            return '<span class="sf-status-popup__pill sf-status-popup__pill--form">' + escapeHtml(label) + '</span>';
        }).join('');

        var userPillHtml = '<span class="sf-status-popup__pill sf-status-popup__pill--user">' + escapeHtml(confirmDetails.userName) + '</span>';

        return {
            formPillsHtml: formPillsHtml,
            userPillHtml: userPillHtml
        };
    }

    function refreshReassignUserSelect() {
        var allowedUserIds = {};
        $('.checkbox:checked').each(function () {
            var assignedUsers = ($(this).attr('data-assigned-users') || '').toString();
            if (!assignedUsers) {
                return;
            }
            assignedUsers.split(',').forEach(function (userId) {
                userId = $.trim(userId);
                if (userId) {
                    allowedUserIds[userId] = true;
                }
            });
        });

        var $select = $('#userSelect');
        var currentValue = $select.val();
        var hadSelect2 = !!$select.data('select2');

        if (hadSelect2) {
            $select.select2('destroy');
        }

        $select.find('option:not(:first)').remove();

        changeUserLookup.forEach(function (user) {
            if (allowedUserIds[String(user.id)]) {
                $select.append($('<option>', {
                    value: user.id,
                    text: user.name
                }));
            }
        });

        if (currentValue && allowedUserIds[String(currentValue)]) {
            $select.val(currentValue);
        } else {
            $select.val('');
        }

        if ($('#changeUserModal').hasClass('show')) {
            initChangeUserSelect2();
            $select.trigger('change');
        }
    }

    $(document).ready(function() {
        $('#sample_1').DataTable({
            order: [],
            ordering: false,
            autoWidth: false,
            scrollX: true,
            scrollCollapse: true,
            paging: true,
            pageLength: 10,
            dom: '<"d-flex justify-content-between align-items-center"f<"assignUserWrapper">>rtlip',
            columnDefs: [
                { targets: 0, width: '56px', orderable: false },
                { targets: 3, width: '120px' }
            ],
            "language": {
                "search": "",
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            initComplete: function() {
                $('.assignUserWrapper').html(
                    '<button type="button" class="sf-bulk-user-btn sf-bulk-user-btn--assign change-user-btn" title="Reassign User">' +
                    '<img src="<?= site_url(); ?>assets/image_used/Manage.svg" alt="">' +
                    '<span>Reassign User</span>' +
                    '</button>'
                );

                $('.change-user-btn').on('click', function () {
                    refreshReassignUserSelect();
                    $('#changeUserModal').modal('show');
                });

                wrapChangeUserDataTableFooter('#sample_1');

                var $searchInput = $('#sample_1_filter input[type="search"]');
                $('#sample_1_filter img').remove();
                $searchInput.attr('placeholder', 'Search');

                syncChangeUserTableLayout();
                hideChangeUserPageSkeleton();
            },
            drawCallback: function() {
                wrapChangeUserDataTableFooter('#sample_1');
                syncChangeUserTableLayout();
                hideChangeUserPageSkeleton();
            }
        });

        $(window).on('resize.sfChangeUserTable', function() {
            syncChangeUserTableLayout();
        });

        // @shraddha27052024- multiple delete
        $('#select_all').on('click',function(){
            if(this.checked){
                $('.checkbox').each(function(){
                    this.checked = true;
                });
            }else{
                $('.checkbox').each(function(){
                    this.checked = false;
                });
            }
            toggleChangeUserBtn();
            refreshReassignUserSelect();
        });
        $(document).on('click', '.checkbox', function() {
            if($('.checkbox:checked').length == $('.checkbox').length){
                $('#select_all').prop('checked',true);
            }else{
                $('#select_all').prop('checked',false);
            }
            toggleChangeUserBtn();
            refreshReassignUserSelect();
        });//end

        function toggleChangeUserBtn() {
            if ($('.checkbox:checked').length > 0) {
                $('.change-user-btn').addClass('is-visible');
            } else {
                $('.change-user-btn').removeClass('is-visible');
            }
        }

        $('#changeUserModal')
            .on('shown.bs.modal', function () {
                $('body').addClass('change-user-modal-open');
                $(document).off('focusin.bs.modal');
                initChangeUserSelect2();
            })
            .on('hidden.bs.modal', function () {
                $('body').removeClass('change-user-modal-open');
                var $select = $('#userSelect');
                if ($select.data('select2')) {
                    $select.select2('destroy');
                }
            });

        $('#submitChangeUser').on('click', function (e) {
            e.preventDefault();

            if ($('.checkbox:checked').length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No forms selected',
                    text: 'Please select at least one form to reassign.',
                    confirmButtonColor: '#2563eb',
                    customClass: {
                        popup: 'sf-status-swal sf-status-swal-result'
                    }
                });
                return;
            }

            if (!$('#userSelect').val()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No user selected',
                    text: 'Please select a user before submitting.',
                    confirmButtonColor: '#2563eb',
                    customClass: {
                        popup: 'sf-status-swal sf-status-swal-result'
                    }
                });
                return;
            }

            var confirmDetails = getReassignConfirmDetails();
            var confirmPills = buildReassignConfirmPillsHtml(confirmDetails);
            var popupHtml = ''
                + '<div class="sf-status-popup">'
                + '  <div class="sf-status-popup__icon is-disable">&#9888;</div>'
                + '  <span class="sf-status-popup__badge is-disable">Reassign User</span>'
                + '  <h3 class="sf-status-popup__title">Are you sure?</h3>'
                + '  <p class="sf-status-popup__text">You are about to reassign the selected audit' + (confirmDetails.selectedCount > 1 ? 's' : '') + ' to a new user.</p>'
                + '  <div class="sf-status-popup__details">'
                + '    <div class="sf-status-popup__details-row">'
                + '      <span class="sf-status-popup__details-label">Selected Form' + (confirmDetails.uniqueFormCount > 1 ? 's' : '') + '</span>'
                + '      <div class="sf-status-popup__pills">' + confirmPills.formPillsHtml + '</div>'
                + '    </div>'
                + '    <div class="sf-status-popup__details-row">'
                + '      <span class="sf-status-popup__details-label">Reassign To</span>'
                + '      <div class="sf-status-popup__pills">' + confirmPills.userPillHtml + '</div>'
                + '    </div>'
                + '  </div>'
                + '</div>';

            Swal.fire({
                html: popupHtml,
                showCancelButton: true,
                confirmButtonText: 'Yes, Reassign',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#94a3b8',
                allowOutsideClick: false,
                focusConfirm: false,
                customClass: {
                    popup: 'sf-status-swal sf-status-swal-confirm sf-change-user-confirm-swal',
                    container: 'sf-change-user-confirm-swal'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    $('#changeUserModal').modal('hide');
                    $('#assignUserForm').trigger('submit');
                }
            });
        });
    });
</script>