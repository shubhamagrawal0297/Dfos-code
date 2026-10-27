<?php
$this->load->view('layout/header');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style>
    .bulk-assignment-page .bulk-card > .m-portlet__body {
        padding-left: 0;
        padding-right: 0;
    }
    .bulk-assignment-page .bulk-help {
        margin: 0 0 16px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.5;
        text-align: left;
    }
    .bulk-action-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }
    .bulk-action-grid .sf-action-btn {
        width: 100% !important;
        height: auto !important;
        min-height: 38px;
        margin: 0 !important;
        white-space: normal;
    }
    .bulk-full-modal {
        padding: 0 !important;
        z-index: 10050 !important;
    }
    .bulk-full-modal .modal-dialog,
    .modal.show.bulk-full-modal .modal-dialog {
        position: fixed !important;
        top: 16px !important;
        left: 16px !important;
        right: 16px !important;
        bottom: 16px !important;
        width: auto !important;
        max-width: none !important;
        height: auto !important;
        min-height: 0 !important;
        margin: 0 !important;
        transform: none !important;
        display: flex !important;
        align-items: stretch !important;
    }
    .bulk-full-modal .modal-content {
        position: relative;
        width: 100%;
        height: 100%;
        max-height: 100%;
        border: 0;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
    }
    .bulk-loader {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 20;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.86);
    }
    .bulk-loader.is-on {
        display: flex;
    }
    .bulk-loader__card {
        text-align: center;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
    }
    .bulk-loader__spin {
        display: block;
        width: 36px;
        height: 36px;
        margin: 0 auto 12px;
        border: 3px solid #dbe3ee;
        border-top-color: #1E6BAD;
        border-radius: 50%;
        animation: bulk-spin 0.8s linear infinite;
    }
    @keyframes bulk-spin {
        to { transform: rotate(360deg); }
    }
    .bulk-full-modal .modal-body {
        flex: 1;
        overflow: auto;
    }
    .bulk-full-modal label {
        display: block;
        width: 100%;
        margin-left: 0;
        text-align: left;
    }
    .bulk-module-table {
        width: 100%;
        margin-top: 8px;
    }
    .bulk-module-table th,
    .bulk-module-table td {
        vertical-align: middle;
        text-align: left;
    }
    .bulk-module-table img {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }
    .bulk-select-all {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        font-weight: 600;
        color: #334155;
        white-space: nowrap;
    }
    .bulk-module-table thead th {
        vertical-align: middle;
    }
    .bulk-select-head {
        width: 118px;
    }
    .bulk-check-option {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .bulk-full-modal .bulk-check {
        appearance: none;
        -webkit-appearance: none;
        width: 16px;
        height: 16px;
        margin: 0;
        border: 1.5px solid #cbd5e1;
        border-radius: 4px;
        background: #fff;
        display: inline-grid;
        place-content: center;
        flex: 0 0 16px;
        vertical-align: middle;
        cursor: pointer;
    }
    .bulk-check-option .bulk-check {
        pointer-events: none;
    }
    .bulk-full-modal .bulk-check:checked {
        background: #2563eb;
        border-color: #2563eb;
    }
    .bulk-full-modal .bulk-check:checked::after {
        content: '';
        width: 4px;
        height: 8px;
        border: solid #fff;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
        margin-top: -2px;
    }
    .bulk-full-modal .bulk-check:indeterminate {
        background: #2563eb;
        border-color: #2563eb;
    }
    .bulk-full-modal .bulk-check:indeterminate::after {
        content: '';
        width: 8px;
        height: 2px;
        background: #fff;
    }
    .bulk-full-modal .select2-container {
        width: 100% !important;
    }
    .bulk-full-modal .select2-container--default .select2-selection--multiple {
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        min-height: 42px !important;
        background: #fff;
        padding: 4px 8px;
    }
    .bulk-full-modal .select2-container--default.select2-container--focus .select2-selection--multiple,
    .bulk-full-modal .select2-container--default.select2-container--open .select2-selection--multiple {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    .bulk-full-modal .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: #eff6ff !important;
        border: 1px solid #bfdbfe !important;
        color: #1d4ed8 !important;
        border-radius: 999px !important;
        padding: 2px 8px !important;
        margin: 3px 4px 3px 0 !important;
        font-size: 12px;
    }
    .bulk-full-modal .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #2563eb !important;
        margin-right: 4px;
    }
    .bulk-full-modal .select2-container--default .select2-selection--multiple .select2-selection__placeholder {
        color: #94a3b8;
        line-height: 28px;
    }
    .bulk-full-modal .select2-dropdown {
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        overflow: hidden;
        z-index: 20050;
    }
    .bulk-full-modal .select2-results__option {
        padding: 8px 14px;
        font-size: 13px;
        color: #334155;
    }
    .bulk-full-modal .select2-results__option--highlighted[aria-selected] {
        background: #eff6ff !important;
        color: #1d4ed8 !important;
    }
    .bulk-full-modal .select2-results__option[aria-selected=true] {
        background: #f8fafc;
        color: #1d4ed8;
    }
    .bulk-full-modal .select2-search--dropdown .select2-search__field {
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        padding: 6px 10px !important;
        outline: none;
    }
    .bulk-status.is-ok { color: #166534; }
    .bulk-status.is-error { color: #991b1b; }
    @media (max-width: 900px) {
        .bulk-action-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>

<div class="m-content sf-flow-page bulk-assignment-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-list-page-header-card">
        <div class="m-portlet__head sf-list-page-head">
            <div class="m-portlet__head-caption sf-list-page-head__inner">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text sf-page-head">
                        <span class="sf-page-head__icon">
                            <img src="<?= site_url(); ?>assets/image_used/people.svg" alt="">
                        </span>
                        <span class="sf-page-head__text">Bulk Assignment</span>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="m-portlet bulk-card">
        <div class="m-portlet__body">
            <p class="bulk-help">Choose what to assign. Each action opens its own selection screen. Only active users and records in this company can be used.</p>
            <div class="bulk-action-grid">
                <button type="button" class="sf-action-btn" id="open_modules">Assign Modules</button>
                <button type="button" class="sf-action-btn" id="open_main_forms">Assign Main Form</button>
                <button type="button" class="sf-action-btn" id="open_secondary_forms">Assign Secondary Forms</button>
                <button type="button" class="sf-action-btn" id="open_sections">Assign Form Sections</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bulk-full-modal" id="bulkModuleModal" tabindex="-1" role="dialog" aria-labelledby="bulkModuleTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="bulkModuleTitle">Assign Modules</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="bulk-help">Select the users, then choose the modules. A module already on a user is not added again. A user with a blank module list can currently open every module. Assigning modules limits that user to the modules on the list. You can select up to 500 users at a time.</p>
                <div class="form-group">
                    <label for="bulk_module_users">Users</label>
                    <select id="bulk_module_users" multiple="multiple">
                        <?php foreach ($users as $user) : ?>
                            <option value="<?= (int) $user['id']; ?>"><?= htmlspecialchars($user['label'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="bulk_department">Module department</label>
                    <select id="bulk_department" multiple="multiple">
                        <?php foreach ($departments as $department) : ?>
                            <option value="<?= (int) $department['id']; ?>"><?= htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?> (Dept-ID:<?= (int) $department['id']; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p class="bulk-help" id="bulk_module_count" style="margin-top:0;">Select a department to filter the module list.</p>
                <table class="table table-bordered bulk-module-table">
                    <thead>
                        <tr>
                            <th class="bulk-select-head">
                                <label class="bulk-select-all" for="bulk_select_all">
                                    <input type="checkbox" class="bulk-check" id="bulk_select_all">
                                    <span>Select all</span>
                                </label>
                            </th>
                            <th style="width:110px;">Module ID</th>
                            <th style="width:70px;">Image</th>
                            <th>Module name</th>
                        </tr>
                    </thead>
                    <tbody id="bulk_module_list"></tbody>
                </table>
                <p class="bulk-status" id="bulk_module_status"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="sf-action-btn" id="bulk_module_assign">Assign Modules</button>
            </div>
            <div id="bulk_module_loader" class="bulk-loader" aria-live="polite">
                <div class="bulk-loader__card">
                    <span class="bulk-loader__spin"></span>
                    Assigning modules...
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>
<script>
(function() {
    if (!document.getElementById('bulk-swal-z')) {
        var swalZ = document.createElement('style');
        swalZ.id = 'bulk-swal-z';
        swalZ.textContent = '.swal2-container{z-index:30000 !important;}';
        document.head.appendChild(swalZ);
    }
    var modulesUrl = '<?= site_url('admin/settings/bulk-assignment/modules'); ?>';
    var assignUrl = '<?= site_url('admin/settings/bulk-assignment/assign'); ?>';
    var confirmText = 'Are you sure you want to assign the selected modules to the selected users?';
    var allModules = [];
    var selected = {};
    var loaded = false;

    $('#bulk_module_users').select2(checkPicker('Search and select users'));
    $('#bulk_department').select2(checkPicker('All departments'));
    $('#bulk_module_users, #bulk_department').on('select2:open select2:select select2:unselect', function() {
        var select = this;
        setTimeout(function() {
            syncChecks(select);
        }, 0);
    });

    $('#bulkModuleModal').on('show.bs.modal shown.bs.modal', function() {
        placeFullScreen(this);
    });
    $('#open_modules').on('click', openModules);
    $('#bulk_department').on('change', renderModules);
    $('#bulk_select_all').on('change', toggleVisible);
    $('#bulk_module_list').on('change', '.bulk-module-check', toggleOne);
    $('#bulk_module_assign').on('click', confirmAssign);

    function openModules() {
        var modal = document.getElementById('bulkModuleModal');
        document.body.appendChild(modal);
        placeFullScreen(modal);
        $(modal).modal('show');
        placeFullScreen(modal);
        if (!loaded) {
            loadModules();
        }
    }

    function placeFullScreen(modal) {
        if (!modal) {
            return;
        }
        modal.removeAttribute('aria-hidden');
        modal.setAttribute('aria-modal', 'true');
        setImportant(modal, {
            position: 'fixed',
            top: '0',
            left: '0',
            right: '0',
            bottom: '0',
            width: '100vw',
            height: '100vh',
            padding: '0',
            margin: '0',
            overflow: 'visible',
            'z-index': '20000'
        });
        setImportant(modal.querySelector('.modal-dialog'), {
            position: 'fixed',
            top: '16px',
            left: '16px',
            right: 'auto',
            bottom: 'auto',
            width: 'calc(100vw - 32px)',
            height: 'calc(100vh - 32px)',
            'max-width': 'none',
            'min-height': '0',
            margin: '0',
            transform: 'none',
            display: 'flex'
        });
        setImportant(modal.querySelector('.modal-content'), {
            width: '100%',
            height: '100%',
            'max-height': '100%',
            margin: '0'
        });
    }

    function setImportant(el, rules) {
        if (!el) {
            return;
        }
        Object.keys(rules).forEach(function(key) {
            el.style.setProperty(key, rules[key], 'important');
        });
    }

    function loadModules() {
        $('#bulk_module_count').text('Loading modules...');
        $.ajax({
            type: 'POST',
            url: modulesUrl,
            dataType: 'json',
            data: {}
        }).done(function(response) {
            loaded = !!(response && response.success);
            allModules = loaded && response.modules ? response.modules : [];
            renderModules();
        }).fail(function() {
            $('#bulk_module_count').text('The module list could not be loaded.');
        });
    }

    function checkPicker(placeholder) {
        return {
            placeholder: placeholder,
            width: '100%',
            closeOnSelect: false,
            dropdownParent: $('#bulkModuleModal'),
            templateResult: checkOption
        };
    }

    function checkOption(option) {
        if (!option.id) {
            return option.text;
        }
        var select = option.element ? option.element.parentNode : null;
        var chosen = select ? ($(select).val() || []) : [];
        var box = $('<span class="bulk-check-option"></span>');
        box.append($('<input type="checkbox" class="bulk-check" tabindex="-1">').prop('checked', chosen.indexOf(String(option.id)) !== -1));
        box.append($('<span></span>').text(option.text));
        return box;
    }

    function syncChecks(select) {
        var picker = $(select).data('select2');
        if (!picker || !picker.$results) {
            return;
        }
        picker.$results.find('.select2-results__option').each(function() {
            var on = $(this).attr('aria-selected') === 'true';
            $(this).find('input').prop('checked', on);
        });
    }

    function visibleModules() {
        var chosen = $('#bulk_department').val() || [];
        if (chosen.length === 0) {
            return allModules;
        }
        var allow = {};
        var i;
        for (i = 0; i < chosen.length; i++) {
            allow[String(chosen[i])] = true;
        }
        return allModules.filter(function(mod) {
            return allow[String(mod.department_id)] === true;
        });
    }

    function renderModules() {
        var visible = visibleModules();
        var html = '';
        var i;
        for (i = 0; i < visible.length; i++) {
            html += moduleRow(visible[i]);
        }
        if (visible.length === 0) {
            html = '<tr><td colspan="4">No modules match the selected departments.</td></tr>';
        }
        $('#bulk_module_list').html(html);
        syncSelectAll(visible);
        $('#bulk_module_count').text(chosenCount() + ' selected. ' + visible.length + ' modules shown.');
    }

    function moduleRow(mod) {
        var checked = selected[mod.id] ? ' checked' : '';
        var image = '';
        if (mod.image) {
            image = '<img src="' + esc(mod.image) + '" alt="" onerror="this.style.display=\'none\'">';
        }
        return '<tr>'
            + '<td><input type="checkbox" class="bulk-check bulk-module-check" value="' + mod.id + '"' + checked + '></td>'
            + '<td>' + mod.id + '</td>'
            + '<td>' + image + '</td>'
            + '<td>' + esc(mod.name) + '</td>'
            + '</tr>';
    }

    function toggleVisible() {
        var on = $('#bulk_select_all').prop('checked');
        var visible = visibleModules();
        var i;
        for (i = 0; i < visible.length; i++) {
            if (on) {
                selected[visible[i].id] = true;
            } else {
                delete selected[visible[i].id];
            }
        }
        renderModules();
    }

    function toggleOne() {
        var id = String($(this).val());
        if ($(this).prop('checked')) {
            selected[id] = true;
        } else {
            delete selected[id];
        }
        syncSelectAll(visibleModules());
        $('#bulk_module_count').text(chosenCount() + ' selected. ' + visibleModules().length + ' modules shown.');
    }

    function syncSelectAll(visible) {
        var checked = 0;
        var i;
        for (i = 0; i < visible.length; i++) {
            if (selected[visible[i].id]) {
                checked++;
            }
        }
        var box = document.getElementById('bulk_select_all');
        box.checked = visible.length > 0 && checked === visible.length;
        box.indeterminate = checked > 0 && checked < visible.length;
    }

    function chosenCount() {
        return Object.keys(selected).length;
    }

    function chosenIds() {
        return Object.keys(selected);
    }

    function confirmAssign() {
        var userIds = $('#bulk_module_users').val() || [];
        var ids = chosenIds();
        if (!userIds.length) {
            notify(false, 'Select at least one user.', 'Select users');
            return;
        }
        if (!ids.length) {
            notify(false, 'Select at least one module.', 'Select modules');
            return;
        }
        openStatusSwal({
            kind: 'ask',
            badge: 'Assign Modules',
            title: 'Are you sure?',
            message: confirmText,
            showCancel: true,
            confirmText: 'Yes, assign'
        }).then(function(result) {
            if (!swalConfirmed(result)) {
                return;
            }
            postAssign(userIds, ids);
        });
    }

    function postAssign(userIds, ids) {
        showLoader(true);
        $.ajax({
            type: 'POST',
            url: assignUrl,
            dataType: 'json',
            data: { target: 'modules', user_ids: userIds, ids: ids.join(',') }
        }).done(function(response) {
            var ok = !!(response && response.success);
            notify(ok, response && response.message ? response.message : 'The assignment could not be saved.', ok ? 'Assignment complete' : 'Assignment not saved');
        }).fail(function() {
            notify(false, 'The assignment could not be saved.', 'Assignment not saved');
        }).always(function() {
            showLoader(false);
        });
    }

    function showLoader(on) {
        $('#bulk_module_loader').toggleClass('is-on', on);
        $('#bulk_module_assign, #bulkModuleModal .close, #bulkModuleModal [data-dismiss="modal"]').prop('disabled', on);
    }

    function notify(ok, message, title) {
        $('#bulk_module_status').text(message).toggleClass('is-ok', ok).toggleClass('is-error', !ok);
        openStatusSwal({
            kind: ok ? 'ok' : 'ask',
            badge: ok ? 'Completed' : 'Please review',
            title: title,
            message: message,
            confirmText: 'OK',
            confirmColor: ok ? '#10b981' : '#1E6BAD'
        });
    }

    function openStatusSwal(options) {
        return Swal.fire({
            html: statusPopup(options.kind, options.badge, options.title, options.message),
            showCancelButton: !!options.showCancel,
            confirmButtonText: options.confirmText || 'OK',
            cancelButtonText: 'Cancel',
            confirmButtonColor: options.confirmColor || '#1E6BAD',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        });
    }

    function statusPopup(kind, badge, title, message) {
        var tone = kind === 'ok' ? 'is-enable' : 'is-disable';
        var icon = kind === 'ok' ? '&#10003;' : '&#9888;';
        return '<div class="sf-status-popup">'
            + '<div class="sf-status-popup__icon ' + tone + '">' + icon + '</div>'
            + '<span class="sf-status-popup__badge ' + tone + '">' + esc(badge) + '</span>'
            + '<h3 class="sf-status-popup__title">' + esc(title) + '</h3>'
            + '<p class="sf-status-popup__text">' + esc(message) + '</p>'
            + '</div>';
    }

    function swalConfirmed(result) {
        return !!(result && (result.isConfirmed || result.value));
    }

    function esc(value) {
        if (value === undefined || value === null) {
            return '';
        }
        return $('<div>').text(String(value)).html();
    }
})();
</script>
