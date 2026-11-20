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
    .bulk-full-modal .bulk-help.bulk-nc-note {
        color: #1d4ed8;
        font-weight: 700;
    }
    .bulk-action-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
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
    .bulk-field-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 6px;
    }
    .bulk-full-modal .bulk-field-head label {
        width: auto;
        margin: 0;
    }
    .bulk-module-pick-count {
        margin-left: auto;
        color: #1e6bad;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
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
        max-height: 132px !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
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
    #bulk_module_users + .select2-container .select2-search--inline,
    #bulk_form_users + .select2-container .select2-search--inline,
    #bulk_form_modules + .select2-container .select2-search--inline,
    #bulk_sec_users + .select2-container .select2-search--inline,
    #bulk_secn_users + .select2-container .select2-search--inline,
    #bulk_nc_users + .select2-container .select2-search--inline,
    #bulk_nc_modules + .select2-container .select2-search--inline {
        float: none;
        display: inline-block;
        width: auto !important;
        min-width: 190px;
        vertical-align: middle;
    }
    #bulk_module_users + .select2-container .select2-search__field,
    #bulk_form_users + .select2-container .select2-search__field,
    #bulk_form_modules + .select2-container .select2-search__field,
    #bulk_sec_users + .select2-container .select2-search__field,
    #bulk_secn_users + .select2-container .select2-search__field,
    #bulk_nc_users + .select2-container .select2-search__field,
    #bulk_nc_modules + .select2-container .select2-search__field {
        width: 190px !important;
        min-width: 190px !important;
        margin: 0;
    }
    .bulk-full-modal .select2-dropdown {
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        overflow: hidden;
        z-index: 20050;
    }
    .bulk-full-modal .select2-results__options {
        max-height: 220px !important;
        overflow-y: auto !important;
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
    .bulk-form-search {
        width: 100%;
        height: 42px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        padding: 8px 12px;
        outline: none;
    }
    .bulk-form-search:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    .bulk-search-line {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .bulk-search-line .bulk-form-search {
        flex: 1 1 auto;
        width: auto;
        min-width: 0;
    }
    .bulk-match-mode {
        flex: 0 0 118px;
        height: 42px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        padding: 0 8px;
        background: #fff;
        color: #334155;
        font-size: 13px;
    }
    .bulk-match-mode:focus {
        border-color: #93c5fd;
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    .bulk-module-cell {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        max-width: 100%;
    }
    .bulk-module-cell img {
        flex: 0 0 40px;
    }
    .bulk-module-cell span {
        min-width: 0;
        line-height: 1.35;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .bulk-form-table {
        table-layout: fixed;
        width: 100%;
    }
    .bulk-form-table .bulk-form-col-check { width: 14%; }
    .bulk-form-table .bulk-form-col-id { width: 12%; }
    .bulk-form-table .bulk-form-col-name { width: 37%; }
    .bulk-form-table .bulk-form-col-module { width: 37%; }
    .bulk-form-table th,
    .bulk-form-table td {
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .bulk-filter-split {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 0 16px;
    }
    .bulk-filter-split--3 {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1fr);
    }
    .bulk-filter-split .form-group {
        min-width: 0;
    }
    .bulk-sec-table {
        table-layout: fixed;
        width: 100%;
    }
    .bulk-sec-table .bulk-sec-col-check { width: 14%; }
    .bulk-sec-table .bulk-sec-col-main { width: 30%; }
    .bulk-sec-table .bulk-sec-col-secondary { width: 30%; }
    .bulk-sec-table .bulk-sec-col-module { width: 26%; }
    .bulk-sec-table th,
    .bulk-sec-table td {
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
        vertical-align: middle;
    }
    .bulk-sec-row td {
        vertical-align: top;
    }
    .bulk-sec-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .bulk-sec-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
    .bulk-sec-item .bulk-check {
        margin-top: 3px;
    }
    .bulk-secn-block {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        padding: 8px 10px;
    }
    .bulk-secn-kind {
        display: inline-block;
        margin-bottom: 2px;
        padding: 1px 7px;
        border-radius: 999px;
        background: #e2e8f0;
        color: #475569;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.04em;
        line-height: 1.6;
        text-transform: uppercase;
    }
    .bulk-secn-kind.is-sub {
        background: #ffedd5;
        color: #9a3412;
    }
    .bulk-secn-note {
        margin-top: 4px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.35;
    }
    .bulk-secn-subs {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 8px;
        margin-left: 8px;
        padding-left: 10px;
        border-left: 2px solid #fdba74;
    }
    .bulk-secn-tag {
        margin-top: 2px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.3;
    }
    .bulk-filter-split--tag {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(160px, 0.7fr);
    }
    .bulk-secn-table .bulk-sec-col-check { width: 12%; }
    .bulk-secn-table .bulk-sec-col-main { width: 24%; }
    .bulk-secn-table .bulk-sec-col-secondary { width: 42%; }
    .bulk-secn-table .bulk-sec-col-module { width: 22%; }
    .bulk-cell-id {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 2px;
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
                <button type="button" class="sf-action-btn" id="open_nc_users">Assign Form NC Users</button>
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
                <div class="bulk-filter-split bulk-filter-split--3">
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
                    <div class="form-group">
                        <label for="bulk_module_search">Search modules</label>
                        <div class="bulk-search-line">
                            <input type="search" class="bulk-form-search" id="bulk_module_search" placeholder="Search by module id or module name" autocomplete="off">
                            <select id="bulk_module_match" class="bulk-match-mode" aria-label="Module search match">
                                <option value="contains">Contains</option>
                                <option value="starts">Starts with</option>
                                <option value="exact">Exact</option>
                            </select>
                        </div>
                    </div>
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

<div class="modal fade bulk-full-modal" id="bulkMainFormModal" tabindex="-1" role="dialog" aria-labelledby="bulkMainFormTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="bulkMainFormTitle">Assign Main Form</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="bulk-help">Select the users and the modules. Main forms for those modules are listed below. A user already on a form is not added again. A form with no assigned users can currently be used by anyone who can open it. Assigning users limits that form to the users on the list. You can select up to 500 users at a time.</p>
                <div class="form-group">
                    <label for="bulk_form_users">Users</label>
                    <select id="bulk_form_users" multiple="multiple">
                        <?php foreach ($users as $user) : ?>
                            <option value="<?= (int) $user['id']; ?>"><?= htmlspecialchars($user['label'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="bulk-filter-split bulk-filter-split--3">
                    <div class="form-group">
                        <label for="bulk_form_department">Module department</label>
                        <select id="bulk_form_department" multiple="multiple">
                            <?php foreach ($departments as $department) : ?>
                                <option value="<?= (int) $department['id']; ?>"><?= htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?> (Dept-ID:<?= (int) $department['id']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="bulk-field-head">
                            <label for="bulk_form_modules">Modules</label>
                            <span class="bulk-module-pick-count" id="bulk_form_module_count">0/0 modules selected</span>
                            <label class="bulk-select-all" for="bulk_form_module_all">
                                <input type="checkbox" class="bulk-check" id="bulk_form_module_all">
                                <span>Select all</span>
                            </label>
                        </div>
                        <select id="bulk_form_modules" multiple="multiple"></select>
                    </div>
                    <div class="form-group">
                        <label for="bulk_form_search">Search main forms</label>
                        <div class="bulk-search-line">
                            <input type="search" class="bulk-form-search" id="bulk_form_search" placeholder="Search by form id, form name, or module name" autocomplete="off">
                            <select id="bulk_form_match" class="bulk-match-mode" aria-label="Main form search match">
                                <option value="contains">Contains</option>
                                <option value="starts">Starts with</option>
                                <option value="exact">Exact</option>
                            </select>
                        </div>
                    </div>
                </div>
                <p class="bulk-help" id="bulk_form_count" style="margin-top:0;">Select one or more modules to list their main forms.</p>
                <table class="table table-bordered bulk-module-table bulk-form-table">
                    <colgroup>
                        <col class="bulk-form-col-check">
                        <col class="bulk-form-col-id">
                        <col class="bulk-form-col-name">
                        <col class="bulk-form-col-module">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="bulk-select-head">
                                <label class="bulk-select-all" for="bulk_form_select_all">
                                    <input type="checkbox" class="bulk-check" id="bulk_form_select_all">
                                    <span>Select all</span>
                                </label>
                            </th>
                            <th>Form ID</th>
                            <th>Form name</th>
                            <th>Module</th>
                        </tr>
                    </thead>
                    <tbody id="bulk_form_list">
                        <tr><td colspan="4">Select one or more modules to list their main forms.</td></tr>
                    </tbody>
                </table>
                <p class="bulk-status" id="bulk_form_status"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="sf-action-btn" id="bulk_form_assign">Assign Main Form</button>
            </div>
            <div id="bulk_form_loader" class="bulk-loader" aria-live="polite">
                <div class="bulk-loader__card">
                    <span class="bulk-loader__spin"></span>
                    Assigning main forms...
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bulk-full-modal" id="bulkSecondaryModal" tabindex="-1" role="dialog" aria-labelledby="bulkSecondaryTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="bulkSecondaryTitle">Assign Secondary Forms</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="bulk-help">Select the users and the modules. Each secondary form is listed beside its main form. A user already on a form is not added again. A form with no assigned users can currently be used by anyone who can open it. Assigning users limits that form to the users on the list. You can select up to 500 users at a time.</p>
                <div class="form-group">
                    <label for="bulk_sec_users">Users</label>
                    <select id="bulk_sec_users" multiple="multiple">
                        <?php foreach ($users as $user) : ?>
                            <option value="<?= (int) $user['id']; ?>"><?= htmlspecialchars($user['label'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="bulk-filter-split">
                    <div class="form-group">
                        <label for="bulk_sec_department">Module department</label>
                        <select id="bulk_sec_department" multiple="multiple">
                            <?php foreach ($departments as $department) : ?>
                                <option value="<?= (int) $department['id']; ?>"><?= htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?> (Dept-ID:<?= (int) $department['id']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="bulk-field-head">
                            <label for="bulk_sec_modules">Module name</label>
                            <span class="bulk-module-pick-count" id="bulk_sec_module_count">0/0 modules selected</span>
                            <label class="bulk-select-all" for="bulk_sec_module_all">
                                <input type="checkbox" class="bulk-check" id="bulk_sec_module_all">
                                <span>Select all</span>
                            </label>
                        </div>
                        <select id="bulk_sec_modules" multiple="multiple"></select>
                    </div>
                </div>
                <div class="bulk-filter-split">
                    <div class="form-group">
                        <label for="bulk_sec_main_search">Main form</label>
                        <div class="bulk-search-line">
                            <input type="search" class="bulk-form-search" id="bulk_sec_main_search" placeholder="Search by form id or name" autocomplete="off">
                            <select id="bulk_sec_main_match" class="bulk-match-mode" aria-label="Secondary main form search match">
                                <option value="contains">Contains</option>
                                <option value="starts">Starts with</option>
                                <option value="exact">Exact</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="bulk_sec_search">Secondary form</label>
                        <div class="bulk-search-line">
                            <input type="search" class="bulk-form-search" id="bulk_sec_search" placeholder="Search by secondary form id or name" autocomplete="off">
                            <select id="bulk_sec_match" class="bulk-match-mode" aria-label="Secondary form search match">
                                <option value="contains">Contains</option>
                                <option value="starts">Starts with</option>
                                <option value="exact">Exact</option>
                            </select>
                        </div>
                    </div>
                </div>
                <p class="bulk-help" id="bulk_sec_count" style="margin-top:0;">Select one or more modules to list their secondary forms.</p>
                <table class="table table-bordered bulk-module-table bulk-sec-table">
                    <colgroup>
                        <col class="bulk-sec-col-check">
                        <col class="bulk-sec-col-main">
                        <col class="bulk-sec-col-secondary">
                        <col class="bulk-sec-col-module">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="bulk-select-head">
                                <label class="bulk-select-all" for="bulk_sec_select_all">
                                    <input type="checkbox" class="bulk-check" id="bulk_sec_select_all">
                                    <span>Select all</span>
                                </label>
                            </th>
                            <th>Main form</th>
                            <th>Secondary form</th>
                            <th>Module</th>
                        </tr>
                    </thead>
                    <tbody id="bulk_sec_list">
                        <tr><td colspan="4">Select one or more modules to list their secondary forms.</td></tr>
                    </tbody>
                </table>
                <p class="bulk-status" id="bulk_sec_status"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="sf-action-btn" id="bulk_sec_assign">Assign Secondary Forms</button>
            </div>
            <div id="bulk_sec_loader" class="bulk-loader" aria-live="polite">
                <div class="bulk-loader__card">
                    <span class="bulk-loader__spin"></span>
                    Assigning secondary forms...
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bulk-full-modal" id="bulkSectionModal" tabindex="-1" role="dialog" aria-labelledby="bulkSectionTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="bulkSectionTitle">Assign Form Sections</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="bulk-help">Select the users and the modules. Each section is listed beside its main form. When Enable Sub Section is on for a form and a section has sub sections, users are assigned on those sub sections only. A user already on a section is not added again. A section with no assigned users can currently be used by anyone who can open it. Assigning users limits that section to the users on the list. You can select up to 500 users at a time.</p>
                <div class="form-group">
                    <label for="bulk_secn_users">Users</label>
                    <select id="bulk_secn_users" multiple="multiple">
                        <?php foreach ($users as $user) : ?>
                            <option value="<?= (int) $user['id']; ?>"><?= htmlspecialchars($user['label'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="bulk-filter-split">
                    <div class="form-group">
                        <label for="bulk_secn_department">Module department</label>
                        <select id="bulk_secn_department" multiple="multiple">
                            <?php foreach ($departments as $department) : ?>
                                <option value="<?= (int) $department['id']; ?>"><?= htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?> (Dept-ID:<?= (int) $department['id']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="bulk-field-head">
                            <label for="bulk_secn_modules">Module name</label>
                            <span class="bulk-module-pick-count" id="bulk_secn_module_count">0/0 modules selected</span>
                            <label class="bulk-select-all" for="bulk_secn_module_all">
                                <input type="checkbox" class="bulk-check" id="bulk_secn_module_all">
                                <span>Select all</span>
                            </label>
                        </div>
                        <select id="bulk_secn_modules" multiple="multiple"></select>
                    </div>
                </div>
                <div class="bulk-filter-split bulk-filter-split--tag">
                    <div class="form-group">
                        <label for="bulk_secn_main_search">Main form</label>
                        <div class="bulk-search-line">
                            <input type="search" class="bulk-form-search" id="bulk_secn_main_search" placeholder="Search by form id or name" autocomplete="off">
                            <select id="bulk_secn_main_match" class="bulk-match-mode" aria-label="Section main form search match">
                                <option value="contains">Contains</option>
                                <option value="starts">Starts with</option>
                                <option value="exact">Exact</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="bulk_secn_search">Section</label>
                        <div class="bulk-search-line">
                            <input type="search" class="bulk-form-search" id="bulk_secn_search" placeholder="Search by section id or name" autocomplete="off">
                            <select id="bulk_secn_match" class="bulk-match-mode" aria-label="Section search match">
                                <option value="contains">Contains</option>
                                <option value="starts">Starts with</option>
                                <option value="exact">Exact</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="bulk_secn_tag">Universal tag</label>
                        <input type="number" class="bulk-form-search" id="bulk_secn_tag" placeholder="Enter universal tag" autocomplete="off">
                    </div>
                </div>
                <p class="bulk-help" id="bulk_secn_count" style="margin-top:0;">Select one or more modules to list their sections.</p>
                <table class="table table-bordered bulk-module-table bulk-sec-table bulk-secn-table">
                    <colgroup>
                        <col class="bulk-sec-col-check">
                        <col class="bulk-sec-col-main">
                        <col class="bulk-sec-col-secondary">
                        <col class="bulk-sec-col-module">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="bulk-select-head">
                                <label class="bulk-select-all" for="bulk_secn_select_all">
                                    <input type="checkbox" class="bulk-check" id="bulk_secn_select_all">
                                    <span>Select all</span>
                                </label>
                            </th>
                            <th>Main form</th>
                            <th>Section</th>
                            <th>Module</th>
                        </tr>
                    </thead>
                    <tbody id="bulk_secn_list">
                        <tr><td colspan="4">Select one or more modules to list their sections.</td></tr>
                    </tbody>
                </table>
                <p class="bulk-status" id="bulk_secn_status"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="sf-action-btn" id="bulk_secn_assign">Assign Form Sections</button>
            </div>
            <div id="bulk_secn_loader" class="bulk-loader" aria-live="polite">
                <div class="bulk-loader__card">
                    <span class="bulk-loader__spin"></span>
                    Assigning sections...
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bulk-full-modal" id="bulkNcModal" tabindex="-1" role="dialog" aria-labelledby="bulkNcTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="bulkNcTitle">Assign Form NC Users</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="bulk-help">Select the modules first. Users from every selected module are listed, using the same rules as the checksheet NC users dropdown. If you select users from one module and forms from another, each user is added only to forms for a module that user is assigned to. A user already on that list is not added again. Existing NC users stay on the form. A form with no NC users is not limited to a named list. Assigning users limits NC on that form to the users on the list. You can select up to 500 users at a time.</p>
                <div class="bulk-filter-split">
                    <div class="form-group">
                        <label for="bulk_nc_department">Module department</label>
                        <select id="bulk_nc_department" multiple="multiple">
                            <?php foreach ($departments as $department) : ?>
                                <option value="<?= (int) $department['id']; ?>"><?= htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?> (Dept-ID:<?= (int) $department['id']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="bulk-field-head">
                            <label for="bulk_nc_modules">Modules</label>
                            <span class="bulk-module-pick-count" id="bulk_nc_module_count">0/0 modules selected</span>
                            <label class="bulk-select-all" for="bulk_nc_module_all">
                                <input type="checkbox" class="bulk-check" id="bulk_nc_module_all">
                                <span>Select all</span>
                            </label>
                        </div>
                        <select id="bulk_nc_modules" multiple="multiple"></select>
                    </div>
                </div>
                <p class="bulk-help bulk-nc-note">Select the modules first. If you add or remove a module, the user list is refreshed, so finish the module selection before you choose users.</p>
                <div class="form-group">
                    <label for="bulk_nc_users">Users</label>
                    <select id="bulk_nc_users" multiple="multiple"></select>
                </div>
                <div class="form-group">
                    <label for="bulk_nc_search">Search forms</label>
                    <div class="bulk-search-line">
                        <input type="search" class="bulk-form-search" id="bulk_nc_search" placeholder="Search by form id, form name, or module name" autocomplete="off">
                        <select id="bulk_nc_match" class="bulk-match-mode" aria-label="NC form search match">
                            <option value="contains">Contains</option>
                            <option value="starts">Starts with</option>
                            <option value="exact">Exact</option>
                        </select>
                    </div>
                </div>
                <p class="bulk-help" id="bulk_nc_count" style="margin-top:0;">Select one or more modules to list their forms.</p>
                <table class="table table-bordered bulk-module-table bulk-form-table">
                    <colgroup>
                        <col class="bulk-form-col-check">
                        <col class="bulk-form-col-id">
                        <col class="bulk-form-col-name">
                        <col class="bulk-form-col-module">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="bulk-select-head">
                                <label class="bulk-select-all" for="bulk_nc_select_all">
                                    <input type="checkbox" class="bulk-check" id="bulk_nc_select_all">
                                    <span>Select all</span>
                                </label>
                            </th>
                            <th>Form ID</th>
                            <th>Form name</th>
                            <th>Module</th>
                        </tr>
                    </thead>
                    <tbody id="bulk_nc_list">
                        <tr><td colspan="4">Select one or more modules to list their forms.</td></tr>
                    </tbody>
                </table>
                <p class="bulk-status" id="bulk_nc_status"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="sf-action-btn" id="bulk_nc_assign">Assign Form NC Users</button>
            </div>
            <div id="bulk_nc_loader" class="bulk-loader" aria-live="polite">
                <div class="bulk-loader__card">
                    <span class="bulk-loader__spin"></span>
                    Assigning NC users...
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
    var formsUrl = '<?= site_url('admin/settings/bulk-assignment/main-forms'); ?>';
    var ncUsersUrl = '<?= site_url('admin/settings/bulk-assignment/nc-users'); ?>';
    var secondaryUrl = '<?= site_url('admin/settings/bulk-assignment/secondary-forms'); ?>';
    var sectionsUrl = '<?= site_url('admin/settings/bulk-assignment/form-sections'); ?>';
    var assignUrl = '<?= site_url('admin/settings/bulk-assignment/assign'); ?>';
    var confirmText = 'Are you sure you want to assign the selected modules to the selected users?';
    var allModules = [];
    var selected = {};
    var moduleQuery = '';
    var loaded = false;
    var allForms = [];
    var selectedForms = {};
    var formQuery = '';
    var formRequest = 0;
    var formsLoading = false;
    var formConfirmText = 'Are you sure you want to assign the selected main forms to the selected users?';
    var secGroups = [];
    var selectedSecondary = {};
    var secMainQuery = '';
    var secFormQuery = '';
    var secRequest = 0;
    var secLoading = false;
    var secConfirmText = 'Are you sure you want to assign the selected secondary forms to the selected users?';
    var secnGroups = [];
    var selectedSections = {};
    var secnMainQuery = '';
    var secnQuery = '';
    var secnTagQuery = '';
    var secnRequest = 0;
    var secnLoading = false;
    var secnConfirmText = 'Are you sure you want to assign the selected sections to the selected users?';
    var ncForms = [];
    var selectedNcForms = {};
    var ncQuery = '';
    var ncRequest = 0;
    var ncUserRequest = 0;
    var ncLoading = false;
    var ncStatusMessage = null;
    var ncConfirmText = 'Are you sure you want to assign the selected users as NC users on the selected forms?';

    $('#bulk_module_users').select2(checkPicker('Search and select'));
    $('#bulk_department').select2(checkPicker('All departments'));
    $('#bulk_form_users').select2(checkPicker('Search and select', $('#bulkMainFormModal')));
    $('#bulk_form_department').select2(checkPicker('All departments', $('#bulkMainFormModal')));
    $('#bulk_form_modules').select2(checkPicker('Search and select', $('#bulkMainFormModal')));
    $('#bulk_sec_users').select2(checkPicker('Search and select', $('#bulkSecondaryModal')));
    $('#bulk_sec_department').select2(checkPicker('All departments', $('#bulkSecondaryModal')));
    $('#bulk_sec_modules').select2(checkPicker('Search and select modules', $('#bulkSecondaryModal')));
    $('#bulk_secn_users').select2(checkPicker('Search and select', $('#bulkSectionModal')));
    $('#bulk_secn_department').select2(checkPicker('All departments', $('#bulkSectionModal')));
    $('#bulk_secn_modules').select2(checkPicker('Search and select', $('#bulkSectionModal')));
    $('#bulk_nc_users').select2(checkPicker('Search and select', $('#bulkNcModal')));
    $('#bulk_nc_department').select2(checkPicker('All departments', $('#bulkNcModal')));
    $('#bulk_nc_modules').select2(checkPicker('Search and select', $('#bulkNcModal')));
    $('#bulk_module_users, #bulk_department, #bulk_form_users, #bulk_form_department, #bulk_form_modules, #bulk_sec_users, #bulk_sec_department, #bulk_sec_modules, #bulk_secn_users, #bulk_secn_department, #bulk_secn_modules, #bulk_nc_users, #bulk_nc_department, #bulk_nc_modules').on('select2:open select2:select select2:unselect', function() {
        var select = this;
        setTimeout(function() {
            syncChecks(select);
        }, 0);
    });

    $('#bulkModuleModal, #bulkMainFormModal, #bulkSecondaryModal, #bulkSectionModal, #bulkNcModal').on('show.bs.modal shown.bs.modal', function() {
        placeFullScreen(this);
    });
    $('#open_modules').on('click', openModules);
    $('#open_main_forms').on('click', openMainForms);
    $('#open_secondary_forms').on('click', openSecondary);
    $('#open_sections').on('click', openSections);
    $('#open_nc_users').on('click', openNcUsers);
    $('#bulk_department').on('change', renderModules);
    $('#bulk_module_search').on('input', searchModules);
    $('#bulk_module_match').on('change', searchModules);
    $('#bulk_select_all').on('change', toggleVisible);
    $('#bulk_module_list').on('change', '.bulk-module-check', toggleOne);
    $('#bulk_module_assign').on('click', confirmAssign);
    $('#bulk_form_department').on('change', syncFormModuleOptions);
    $('#bulk_form_modules').on('change', onFormModulesChange);
    $('#bulk_form_module_all').on('change', toggleAllModules);
    $('#bulk_form_search').on('input', searchMainForms);
    $('#bulk_form_match').on('change', searchMainForms);
    $('#bulk_form_select_all').on('change', toggleVisibleForms);
    $('#bulk_form_list').on('change', '.bulk-form-check', toggleOneForm);
    $('#bulk_form_assign').on('click', confirmFormAssign);
    $('#bulk_nc_department').on('change', syncNcModuleOptions);
    $('#bulk_nc_modules').on('change', onNcModulesChange);
    $('#bulk_nc_module_all').on('change', toggleAllNcModules);
    $('#bulk_nc_search').on('input', searchNcForms);
    $('#bulk_nc_match').on('change', searchNcForms);
    $('#bulk_nc_select_all').on('change', toggleVisibleNcForms);
    $('#bulk_nc_list').on('change', '.bulk-nc-check', toggleOneNcForm);
    $('#bulk_nc_assign').on('click', confirmNcAssign);
    $('#bulk_sec_department').on('change', syncSecModuleOptions);
    $('#bulk_sec_modules').on('change', onSecModulesChange);
    $('#bulk_sec_module_all').on('change', toggleAllSecModules);
    $('#bulk_sec_main_search').on('input', searchSecMain);
    $('#bulk_sec_main_match').on('change', searchSecMain);
    $('#bulk_sec_search').on('input', searchSecForms);
    $('#bulk_sec_match').on('change', searchSecForms);
    $('#bulk_sec_select_all').on('change', toggleVisibleSecondary);
    $('#bulk_sec_list').on('change', '.bulk-sec-check', toggleOneSecondary);
    $('#bulk_sec_assign').on('click', confirmSecondaryAssign);
    $('#bulk_secn_department').on('change', syncSecnModuleOptions);
    $('#bulk_secn_modules').on('change', onSecnModulesChange);
    $('#bulk_secn_module_all').on('change', toggleAllSecnModules);
    $('#bulk_secn_main_search').on('input', searchSecnMain);
    $('#bulk_secn_main_match').on('change', searchSecnMain);
    $('#bulk_secn_search').on('input', searchSecnSections);
    $('#bulk_secn_match').on('change', searchSecnSections);
    $('#bulk_secn_tag').on('input', searchSecnTag);
    $('#bulk_secn_select_all').on('change', toggleVisibleSections);
    $('#bulk_secn_list').on('change', '.bulk-secn-check', toggleOneSection);
    $('#bulk_secn_assign').on('click', confirmSectionAssign);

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

    function loadModules(done) {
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
            if (typeof done === 'function') {
                done();
            }
        }).fail(function() {
            $('#bulk_module_count').text('The module list could not be loaded.');
            if (typeof done === 'function') {
                done();
            }
        });
    }

    function checkPicker(placeholder, parent) {
        return {
            placeholder: placeholder,
            width: '100%',
            closeOnSelect: false,
            dropdownParent: parent || $('#bulkModuleModal'),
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

    function writeModulePickCount(elementId, selected, total) {
        $('#' + elementId).text(selected + '/' + total + ' modules selected');
    }

    function searchMatchMode(selectId) {
        var mode = $('#' + selectId).val();
        if (mode === 'starts' || mode === 'exact' || mode === 'contains') {
            return mode;
        }
        return 'contains';
    }

    function textMatchesQuery(parts, query, mode) {
        var hay = '';
        var part = '';
        var i;
        if (query === '') {
            return true;
        }
        if (mode !== 'starts' && mode !== 'exact') {
            for (i = 0; i < parts.length; i++) {
                hay += (i === 0 ? '' : ' ') + parts[i];
            }
            return hay.toLowerCase().indexOf(query) !== -1;
        }
        for (i = 0; i < parts.length; i++) {
            part = String(parts[i] == null ? '' : parts[i]).toLowerCase();
            if (mode === 'exact' && part === query) {
                return true;
            }
            if (mode === 'starts' && query !== '' && part.indexOf(query) === 0) {
                return true;
            }
        }
        return false;
    }

    function searchModules() {
        moduleQuery = $.trim($('#bulk_module_search').val()).toLowerCase();
        renderModules();
    }

    function visibleModules() {
        var list = modulesInDepartments();
        if (moduleQuery === '') {
            return list;
        }
        return list.filter(moduleMatchesSearch);
    }

    function modulesInDepartments() {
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

    function moduleMatchesSearch(mod) {
        return textMatchesQuery([String(mod.name), String(mod.id)], moduleQuery, searchMatchMode('bulk_module_match'));
    }

    function renderModules() {
        var visible = visibleModules();
        var html = '';
        var i;
        for (i = 0; i < visible.length; i++) {
            html += moduleRow(visible[i]);
        }
        if (visible.length === 0) {
            html = '<tr><td colspan="4">' + esc(emptyModuleMessage()) + '</td></tr>';
        }
        $('#bulk_module_list').html(html);
        syncSelectAll(visible);
        $('#bulk_module_count').text(chosenCount() + ' selected. ' + visible.length + ' modules shown.');
    }

    function emptyModuleMessage() {
        if (moduleQuery !== '') {
            return 'No modules match this search.';
        }
        return 'No modules match the selected departments.';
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
            if (ok) {
                finishModuleAssign();
            }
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

    function finishModuleAssign() {
        selected = {};
        moduleQuery = '';
        $('#bulk_module_search').val('');
        $('#bulk_module_status').text('').removeClass('is-ok is-error');
        $('#bulk_module_users').val(null).trigger('change');
        $('#bulk_department').val(null).trigger('change');
        $('#bulkModuleModal').modal('hide');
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

    function openMainForms() {
        var modal = document.getElementById('bulkMainFormModal');
        document.body.appendChild(modal);
        placeFullScreen(modal);
        $(modal).modal('show');
        placeFullScreen(modal);
        if (loaded) {
            showMainFormPicker();
            return;
        }
        loadModules(function() {
            if (!loaded) {
                $('#bulk_form_count').text('The module list could not be loaded.');
                return;
            }
            showMainFormPicker();
        });
    }

    function showMainFormPicker() {
        syncFormModuleOptions();
        if (($('#bulk_form_modules').val() || []).length === 0) {
            allForms = [];
            renderForms();
        }
    }

    function syncFormModuleOptions() {
        var mods = formModulesForDepartments();
        var allow = {};
        var html = '';
        var i;
        for (i = 0; i < mods.length; i++) {
            allow[String(mods[i].id)] = true;
            html += '<option value="' + mods[i].id + '">' + esc(mods[i].name) + ' (Module-ID:#' + mods[i].id + ')</option>';
        }
        var current = $('#bulk_form_modules').val() || [];
        var kept = [];
        for (i = 0; i < current.length; i++) {
            if (allow[String(current[i])]) {
                kept.push(String(current[i]));
            }
        }
        var changed = kept.join(',') !== current.map(String).join(',');
        $('#bulk_form_modules').html(html).val(kept).trigger('change.select2');
        syncModuleSelectAll();
        if (changed) {
            loadMainForms();
        }
    }

    function onFormModulesChange() {
        syncModuleSelectAll();
        loadMainForms();
    }

    function toggleAllModules() {
        var ids = $('#bulk_form_module_all').prop('checked') ? listedModuleIds() : [];
        $('#bulk_form_modules').val(ids).trigger('change');
        setTimeout(function() {
            syncChecks(document.getElementById('bulk_form_modules'));
        }, 0);
    }

    function listedModuleIds() {
        var mods = formModulesForDepartments();
        var ids = [];
        var i;
        for (i = 0; i < mods.length; i++) {
            ids.push(String(mods[i].id));
        }
        return ids;
    }

    function syncModuleSelectAll() {
        var ids = listedModuleIds();
        var chosen = $('#bulk_form_modules').val() || [];
        var allow = {};
        var count = 0;
        var i;
        for (i = 0; i < ids.length; i++) {
            allow[ids[i]] = true;
        }
        for (i = 0; i < chosen.length; i++) {
            if (allow[String(chosen[i])] === true) {
                count++;
            }
        }
        var box = document.getElementById('bulk_form_module_all');
        box.checked = ids.length > 0 && count === ids.length;
        box.indeterminate = count > 0 && count < ids.length;
        writeModulePickCount('bulk_form_module_count', count, ids.length);
    }

    function formModulesForDepartments() {
        var chosen = $('#bulk_form_department').val() || [];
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

    function loadMainForms() {
        var moduleIds = $('#bulk_form_modules').val() || [];
        formRequest += 1;
        var ticket = formRequest;
        formQuery = '';
        $('#bulk_form_search').val('');
        if (moduleIds.length === 0) {
            formsLoading = false;
            allForms = [];
            selectedForms = {};
            renderForms();
            return;
        }
        formsLoading = true;
        $('#bulk_form_count').text('Loading forms...');
        $('#bulk_form_list').html('<tr><td colspan="4">Loading forms...</td></tr>');
        syncFormSelectAll([]);
        $.ajax({
            type: 'POST',
            url: formsUrl,
            dataType: 'json',
            data: { module_ids: moduleIds }
        }).done(function(response) {
            if (ticket !== formRequest) {
                return;
            }
            formsLoading = false;
            allForms = response && response.forms ? response.forms : [];
            keepListedForms();
            renderForms();
        }).fail(function() {
            if (ticket !== formRequest) {
                return;
            }
            formsLoading = false;
            allForms = [];
            selectedForms = {};
            $('#bulk_form_list').html('<tr><td colspan="4">The form list could not be loaded.</td></tr>');
            $('#bulk_form_count').text('The form list could not be loaded.');
            syncFormSelectAll([]);
        });
    }

    function keepListedForms() {
        var allow = {};
        var i;
        for (i = 0; i < allForms.length; i++) {
            allow[String(allForms[i].id)] = true;
        }
        Object.keys(selectedForms).forEach(function(id) {
            if (allow[id] !== true) {
                delete selectedForms[id];
            }
        });
    }

    function searchMainForms() {
        formQuery = $.trim($('#bulk_form_search').val()).toLowerCase();
        renderForms();
    }

    function visibleForms() {
        if (formQuery === '') {
            return allForms;
        }
        return allForms.filter(function(form) {
            return textMatchesQuery([form.name, form.id, form.module_name], formQuery, searchMatchMode('bulk_form_match'));
        });
    }

    function renderForms() {
        var modulesChosen = ($('#bulk_form_modules').val() || []).length;
        var visible = visibleForms();
        var html = '';
        var i;
        for (i = 0; i < visible.length; i++) {
            html += formRow(visible[i]);
        }
        if (visible.length === 0) {
            html = '<tr><td colspan="4">' + esc(emptyFormMessage(modulesChosen)) + '</td></tr>';
        }
        $('#bulk_form_list').html(html);
        syncFormSelectAll(visible);
        var shown = modulesChosen === 0 ? 0 : visible.length;
        $('#bulk_form_count').text(formChosenCount() + ' selected. ' + shown + ' forms shown.');
    }

    function emptyFormMessage(modulesChosen) {
        if (modulesChosen === 0) {
            return 'Select one or more modules to list their main forms.';
        }
        if (formQuery !== '') {
            return 'No main forms match this search.';
        }
        return 'No main forms found for the selected modules.';
    }

    function formRow(form) {
        var checked = selectedForms[form.id] ? ' checked' : '';
        return '<tr>'
            + '<td><input type="checkbox" class="bulk-check bulk-form-check" value="' + form.id + '"' + checked + '></td>'
            + '<td>' + form.id + '</td>'
            + '<td>' + esc(form.name) + '</td>'
            + '<td>' + moduleCell(form) + '</td>'
            + '</tr>';
    }

    function moduleCell(form) {
        var image = '';
        if (form.module_image) {
            image = '<img src="' + esc(form.module_image) + '" alt="" onerror="this.style.display=\'none\'">';
        }
        return '<span class="bulk-module-cell">' + image + '<span>' + esc(form.module_name) + '</span></span>';
    }

    function toggleVisibleForms() {
        var on = $('#bulk_form_select_all').prop('checked');
        var visible = visibleForms();
        var i;
        for (i = 0; i < visible.length; i++) {
            if (on) {
                selectedForms[visible[i].id] = true;
            } else {
                delete selectedForms[visible[i].id];
            }
        }
        renderForms();
    }

    function toggleOneForm() {
        var id = String($(this).val());
        if ($(this).prop('checked')) {
            selectedForms[id] = true;
        } else {
            delete selectedForms[id];
        }
        syncFormSelectAll(visibleForms());
        var shown = ($('#bulk_form_modules').val() || []).length === 0 ? 0 : visibleForms().length;
        $('#bulk_form_count').text(formChosenCount() + ' selected. ' + shown + ' forms shown.');
    }

    function syncFormSelectAll(visible) {
        var checked = 0;
        var i;
        for (i = 0; i < visible.length; i++) {
            if (selectedForms[visible[i].id]) {
                checked++;
            }
        }
        var box = document.getElementById('bulk_form_select_all');
        box.checked = visible.length > 0 && checked === visible.length;
        box.indeterminate = checked > 0 && checked < visible.length;
    }

    function formChosenCount() {
        return Object.keys(selectedForms).length;
    }

    function confirmFormAssign() {
        var userIds = $('#bulk_form_users').val() || [];
        var ids = Object.keys(selectedForms);
        if (formsLoading) {
            notifyForm(false, 'Wait for the form list to finish loading.', 'Forms are loading');
            return;
        }
        if (!userIds.length) {
            notifyForm(false, 'Select at least one user.', 'Select users');
            return;
        }
        if (!ids.length) {
            notifyForm(false, 'Select at least one main form.', 'Select forms');
            return;
        }
        openStatusSwal({
            kind: 'ask',
            badge: 'Assign Main Form',
            title: 'Are you sure?',
            message: formConfirmText,
            showCancel: true,
            confirmText: 'Yes, assign'
        }).then(function(result) {
            if (!swalConfirmed(result)) {
                return;
            }
            postFormAssign(userIds, ids);
        });
    }

    function postFormAssign(userIds, ids) {
        showFormLoader(true);
        $.ajax({
            type: 'POST',
            url: assignUrl,
            dataType: 'json',
            data: { target: 'forms', user_ids: userIds, ids: ids.join(',') }
        }).done(function(response) {
            var ok = !!(response && response.success);
            if (ok) {
                finishMainFormAssign();
            }
            notifyForm(ok, response && response.message ? response.message : 'The assignment could not be saved.', ok ? 'Assignment complete' : 'Assignment not saved');
        }).fail(function() {
            notifyForm(false, 'The assignment could not be saved.', 'Assignment not saved');
        }).always(function() {
            showFormLoader(false);
        });
    }

    function showFormLoader(on) {
        $('#bulk_form_loader').toggleClass('is-on', on);
        $('#bulk_form_assign, #bulkMainFormModal .close, #bulkMainFormModal [data-dismiss="modal"]').prop('disabled', on);
    }

    function finishMainFormAssign() {
        selectedForms = {};
        formQuery = '';
        $('#bulk_form_search').val('');
        $('#bulk_form_status').text('').removeClass('is-ok is-error');
        $('#bulk_form_users').val(null).trigger('change');
        $('#bulk_form_department').val(null).trigger('change');
        $('#bulk_form_modules').val(null).trigger('change');
        $('#bulkMainFormModal').modal('hide');
    }

    function notifyForm(ok, message, title) {
        $('#bulk_form_status').text(message).toggleClass('is-ok', ok).toggleClass('is-error', !ok);
        openStatusSwal({
            kind: ok ? 'ok' : 'ask',
            badge: ok ? 'Completed' : 'Please review',
            title: title,
            message: message,
            confirmText: 'OK',
            confirmColor: ok ? '#10b981' : '#1E6BAD'
        });
    }

    function openNcUsers() {
        var modal = document.getElementById('bulkNcModal');
        document.body.appendChild(modal);
        placeFullScreen(modal);
        $(modal).modal('show');
        placeFullScreen(modal);
        paintNcStatus();
        if (loaded) {
            showNcPicker();
            return;
        }
        loadModules(function() {
            if (!loaded) {
                $('#bulk_nc_count').text('The module list could not be loaded.');
                return;
            }
            showNcPicker();
        });
    }

    function showNcPicker() {
        syncNcModuleOptions();
        if (($('#bulk_nc_modules').val() || []).length === 0) {
            ncForms = [];
            renderNcForms();
        }
    }

    function syncNcModuleOptions() {
        var mods = ncModulesForDepartments();
        var allow = {};
        var html = '';
        var kept = [];
        var current = $('#bulk_nc_modules').val() || [];
        var i;
        for (i = 0; i < mods.length; i++) {
            allow[String(mods[i].id)] = true;
            html += '<option value="' + mods[i].id + '">' + esc(mods[i].name) + ' (Module-ID:#' + mods[i].id + ')</option>';
        }
        for (i = 0; i < current.length; i++) {
            if (allow[String(current[i])]) {
                kept.push(String(current[i]));
            }
        }
        var changed = kept.join(',') !== current.map(String).join(',');
        $('#bulk_nc_modules').html(html).val(kept).trigger('change.select2');
        syncNcModuleSelectAll();
        loadNcUsers();
        if (changed) {
            loadNcForms();
        }
    }

    function ncModulesForDepartments() {
        var chosen = $('#bulk_nc_department').val() || [];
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

    function onNcModulesChange() {
        syncNcModuleSelectAll();
        loadNcUsers();
        loadNcForms();
    }

    function loadNcUsers() {
        var moduleIds = $('#bulk_nc_modules').val() || [];
        var current = $('#bulk_nc_users').val() || [];
        ncUserRequest += 1;
        var ticket = ncUserRequest;
        if (moduleIds.length === 0) {
            $('#bulk_nc_users').html('').val(null).trigger('change.select2');
            return;
        }
        $.ajax({
            type: 'POST',
            url: ncUsersUrl,
            dataType: 'json',
            data: { module_ids: moduleIds }
        }).done(function(response) {
            if (ticket !== ncUserRequest) {
                return;
            }
            var users = response && response.users ? response.users : [];
            var allow = {};
            var html = '';
            var kept = [];
            var i;
            for (i = 0; i < users.length; i++) {
                allow[String(users[i].id)] = true;
                html += '<option value="' + users[i].id + '">' + esc(users[i].label) + '</option>';
            }
            for (i = 0; i < current.length; i++) {
                if (allow[String(current[i])]) {
                    kept.push(String(current[i]));
                }
            }
            $('#bulk_nc_users').html(html).val(kept).trigger('change.select2');
            syncChecks(document.getElementById('bulk_nc_users'));
        }).fail(function() {
            if (ticket !== ncUserRequest) {
                return;
            }
            $('#bulk_nc_users').html('').val(null).trigger('change.select2');
        });
    }

    function toggleAllNcModules() {
        var ids = $('#bulk_nc_module_all').prop('checked') ? listedNcModuleIds() : [];
        $('#bulk_nc_modules').val(ids).trigger('change');
        setTimeout(function() {
            syncChecks(document.getElementById('bulk_nc_modules'));
        }, 0);
    }

    function listedNcModuleIds() {
        var mods = ncModulesForDepartments();
        var ids = [];
        var i;
        for (i = 0; i < mods.length; i++) {
            ids.push(String(mods[i].id));
        }
        return ids;
    }

    function syncNcModuleSelectAll() {
        var ids = listedNcModuleIds();
        var chosen = $('#bulk_nc_modules').val() || [];
        var allow = {};
        var count = 0;
        var i;
        for (i = 0; i < ids.length; i++) {
            allow[ids[i]] = true;
        }
        for (i = 0; i < chosen.length; i++) {
            if (allow[String(chosen[i])] === true) {
                count++;
            }
        }
        var box = document.getElementById('bulk_nc_module_all');
        box.checked = ids.length > 0 && count === ids.length;
        box.indeterminate = count > 0 && count < ids.length;
        writeModulePickCount('bulk_nc_module_count', count, ids.length);
    }

    function loadNcForms() {
        var moduleIds = $('#bulk_nc_modules').val() || [];
        ncRequest += 1;
        var ticket = ncRequest;
        ncQuery = '';
        $('#bulk_nc_search').val('');
        if (moduleIds.length === 0) {
            ncLoading = false;
            ncForms = [];
            selectedNcForms = {};
            renderNcForms();
            return;
        }
        ncLoading = true;
        $('#bulk_nc_count').text('Loading forms...');
        $('#bulk_nc_list').html('<tr><td colspan="4">Loading forms...</td></tr>');
        syncNcSelectAll([]);
        $.ajax({
            type: 'POST',
            url: formsUrl,
            dataType: 'json',
            data: { module_ids: moduleIds }
        }).done(function(response) {
            if (ticket !== ncRequest) {
                return;
            }
            ncLoading = false;
            ncForms = response && response.forms ? response.forms : [];
            keepListedNcForms();
            renderNcForms();
        }).fail(function() {
            if (ticket !== ncRequest) {
                return;
            }
            ncLoading = false;
            ncForms = [];
            selectedNcForms = {};
            $('#bulk_nc_list').html('<tr><td colspan="4">The form list could not be loaded.</td></tr>');
            $('#bulk_nc_count').text('The form list could not be loaded.');
            syncNcSelectAll([]);
        });
    }

    function keepListedNcForms() {
        var allow = {};
        var i;
        for (i = 0; i < ncForms.length; i++) {
            allow[String(ncForms[i].id)] = true;
        }
        Object.keys(selectedNcForms).forEach(function(id) {
            if (allow[id] !== true) {
                delete selectedNcForms[id];
            }
        });
    }

    function searchNcForms() {
        ncQuery = $.trim($('#bulk_nc_search').val()).toLowerCase();
        renderNcForms();
    }

    function visibleNcForms() {
        if (ncQuery === '') {
            return ncForms;
        }
        return ncForms.filter(function(form) {
            return textMatchesQuery([form.name, form.id, form.module_name], ncQuery, searchMatchMode('bulk_nc_match'));
        });
    }

    function renderNcForms() {
        var modulesChosen = ($('#bulk_nc_modules').val() || []).length;
        var visible = visibleNcForms();
        var html = '';
        var i;
        for (i = 0; i < visible.length; i++) {
            html += ncFormRow(visible[i]);
        }
        if (visible.length === 0) {
            html = '<tr><td colspan="4">' + esc(emptyNcMessage(modulesChosen)) + '</td></tr>';
        }
        $('#bulk_nc_list').html(html);
        syncNcSelectAll(visible);
        var shown = modulesChosen === 0 ? 0 : visible.length;
        $('#bulk_nc_count').text(Object.keys(selectedNcForms).length + ' selected. ' + shown + ' forms shown.');
    }

    function emptyNcMessage(modulesChosen) {
        if (modulesChosen === 0) {
            return 'Select one or more modules to list their forms.';
        }
        if (ncQuery !== '') {
            return 'No forms match this search.';
        }
        return 'No forms found for the selected modules.';
    }

    function ncFormRow(form) {
        var checked = selectedNcForms[form.id] ? ' checked' : '';
        return '<tr>'
            + '<td><input type="checkbox" class="bulk-check bulk-nc-check" value="' + form.id + '"' + checked + '></td>'
            + '<td>' + form.id + '</td>'
            + '<td>' + esc(form.name) + '</td>'
            + '<td>' + moduleCell(form) + '</td>'
            + '</tr>';
    }

    function toggleVisibleNcForms() {
        var on = $('#bulk_nc_select_all').prop('checked');
        var visible = visibleNcForms();
        var i;
        for (i = 0; i < visible.length; i++) {
            if (on) {
                selectedNcForms[visible[i].id] = true;
            } else {
                delete selectedNcForms[visible[i].id];
            }
        }
        renderNcForms();
    }

    function toggleOneNcForm() {
        var id = String($(this).val());
        if ($(this).prop('checked')) {
            selectedNcForms[id] = true;
        } else {
            delete selectedNcForms[id];
        }
        syncNcSelectAll(visibleNcForms());
        var shown = ($('#bulk_nc_modules').val() || []).length === 0 ? 0 : visibleNcForms().length;
        $('#bulk_nc_count').text(Object.keys(selectedNcForms).length + ' selected. ' + shown + ' forms shown.');
    }

    function syncNcSelectAll(visible) {
        var checked = 0;
        var i;
        for (i = 0; i < visible.length; i++) {
            if (selectedNcForms[visible[i].id]) {
                checked++;
            }
        }
        var box = document.getElementById('bulk_nc_select_all');
        box.checked = visible.length > 0 && checked === visible.length;
        box.indeterminate = checked > 0 && checked < visible.length;
    }

    function confirmNcAssign() {
        var userIds = $('#bulk_nc_users').val() || [];
        var ids = Object.keys(selectedNcForms);
        if (ncLoading) {
            warnNc('Wait for the form list to finish loading.', 'Forms are loading');
            return;
        }
        if (!userIds.length) {
            warnNc('Select at least one user.', 'Select users');
            return;
        }
        if (!ids.length) {
            warnNc('Select at least one form.', 'Select forms');
            return;
        }
        openStatusSwal({
            kind: 'ask',
            badge: 'Assign Form NC Users',
            title: 'Are you sure?',
            message: ncConfirmText,
            showCancel: true,
            confirmText: 'Yes, assign'
        }).then(function(result) {
            if (!swalConfirmed(result)) {
                return;
            }
            postNcAssign(userIds, ids);
        });
    }

    function postNcAssign(userIds, ids) {
        ncStatusMessage = null;
        paintNcStatus();
        showNcLoader(true);
        $.ajax({
            type: 'POST',
            url: assignUrl,
            dataType: 'json',
            data: { target: 'nc_users', user_ids: userIds, ids: ids.join(',') }
        }).done(function(response) {
            var ok = !!(response && response.success);
            if (ok) {
                finishNcAssign();
            }
            notifyNc(ok, response && response.message ? response.message : 'The assignment could not be saved.', ok ? 'Assignment complete' : 'Assignment not saved');
        }).fail(function() {
            notifyNc(false, 'The assignment could not be saved.', 'Assignment not saved');
        }).always(function() {
            showNcLoader(false);
        });
    }

    function showNcLoader(on) {
        $('#bulk_nc_loader').toggleClass('is-on', on);
        $('#bulk_nc_assign, #bulkNcModal .close, #bulkNcModal [data-dismiss="modal"]').prop('disabled', on);
    }

    function finishNcAssign() {
        selectedNcForms = {};
        ncQuery = '';
        $('#bulk_nc_search').val('');
        $('#bulk_nc_users').val(null).trigger('change');
        $('#bulk_nc_department').val(null).trigger('change');
        $('#bulk_nc_modules').val(null).trigger('change');
        $('#bulkNcModal').modal('hide');
    }

    function paintNcStatus() {
        var box = $('#bulk_nc_status');
        if (!ncStatusMessage) {
            box.text('').removeClass('is-ok is-error');
            return;
        }
        box.text(ncStatusMessage.message).toggleClass('is-ok', ncStatusMessage.ok).toggleClass('is-error', !ncStatusMessage.ok);
    }

    function warnNc(message, title) {
        openStatusSwal({
            kind: 'ask',
            badge: 'Please review',
            title: title,
            message: message,
            confirmText: 'OK',
            confirmColor: '#1E6BAD'
        });
    }

    function notifyNc(ok, message, title) {
        ncStatusMessage = { ok: ok, message: message };
        paintNcStatus();
        openStatusSwal({
            kind: ok ? 'ok' : 'ask',
            badge: ok ? 'Completed' : 'Please review',
            title: title,
            message: message,
            confirmText: 'OK',
            confirmColor: ok ? '#10b981' : '#1E6BAD'
        });
    }

    function openSecondary() {
        var modal = document.getElementById('bulkSecondaryModal');
        document.body.appendChild(modal);
        placeFullScreen(modal);
        $(modal).modal('show');
        placeFullScreen(modal);
        if (loaded) {
            showSecondaryPicker();
            return;
        }
        loadModules(function() {
            if (!loaded) {
                $('#bulk_sec_count').text('The module list could not be loaded.');
                return;
            }
            showSecondaryPicker();
        });
    }

    function showSecondaryPicker() {
        syncSecModuleOptions();
        if (($('#bulk_sec_modules').val() || []).length === 0) {
            secGroups = [];
            renderSecondary();
        }
    }

    function syncSecModuleOptions() {
        var mods = secModulesForDepartments();
        var allow = {};
        var html = '';
        var kept = [];
        var current = $('#bulk_sec_modules').val() || [];
        var i;
        for (i = 0; i < mods.length; i++) {
            allow[String(mods[i].id)] = true;
            html += '<option value="' + mods[i].id + '">' + esc(mods[i].name) + ' (Module-ID:#' + mods[i].id + ')</option>';
        }
        for (i = 0; i < current.length; i++) {
            if (allow[String(current[i])]) {
                kept.push(String(current[i]));
            }
        }
        var changed = kept.join(',') !== current.map(String).join(',');
        $('#bulk_sec_modules').html(html).val(kept).trigger('change.select2');
        syncSecModuleSelectAll();
        if (changed) {
            loadSecondary();
        }
    }

    function secModulesForDepartments() {
        var chosen = $('#bulk_sec_department').val() || [];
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

    function onSecModulesChange() {
        syncSecModuleSelectAll();
        loadSecondary();
    }

    function toggleAllSecModules() {
        var ids = $('#bulk_sec_module_all').prop('checked') ? listedSecModuleIds() : [];
        $('#bulk_sec_modules').val(ids).trigger('change');
        setTimeout(function() {
            syncChecks(document.getElementById('bulk_sec_modules'));
        }, 0);
    }

    function listedSecModuleIds() {
        var mods = secModulesForDepartments();
        var ids = [];
        var i;
        for (i = 0; i < mods.length; i++) {
            ids.push(String(mods[i].id));
        }
        return ids;
    }

    function syncSecModuleSelectAll() {
        var ids = listedSecModuleIds();
        var chosen = $('#bulk_sec_modules').val() || [];
        var allow = {};
        var count = 0;
        var i;
        for (i = 0; i < ids.length; i++) {
            allow[ids[i]] = true;
        }
        for (i = 0; i < chosen.length; i++) {
            if (allow[String(chosen[i])] === true) {
                count++;
            }
        }
        var box = document.getElementById('bulk_sec_module_all');
        box.checked = ids.length > 0 && count === ids.length;
        box.indeterminate = count > 0 && count < ids.length;
        writeModulePickCount('bulk_sec_module_count', count, ids.length);
    }

    function loadSecondary() {
        var moduleIds = $('#bulk_sec_modules').val() || [];
        secRequest += 1;
        var ticket = secRequest;
        secMainQuery = '';
        secFormQuery = '';
        $('#bulk_sec_main_search, #bulk_sec_search').val('');
        if (moduleIds.length === 0) {
            secLoading = false;
            secGroups = [];
            selectedSecondary = {};
            renderSecondary();
            return;
        }
        secLoading = true;
        $('#bulk_sec_count').text('Loading secondary forms...');
        $('#bulk_sec_list').html('<tr><td colspan="4">Loading secondary forms...</td></tr>');
        syncSecondaryBoxes([]);
        $.ajax({
            type: 'POST',
            url: secondaryUrl,
            dataType: 'json',
            data: { module_ids: moduleIds }
        }).done(function(response) {
            if (ticket !== secRequest) {
                return;
            }
            secLoading = false;
            secGroups = response && response.groups ? response.groups : [];
            keepListedSecondary();
            renderSecondary();
        }).fail(function() {
            if (ticket !== secRequest) {
                return;
            }
            secLoading = false;
            secGroups = [];
            selectedSecondary = {};
            $('#bulk_sec_list').html('<tr><td colspan="4">The secondary form list could not be loaded.</td></tr>');
            $('#bulk_sec_count').text('The secondary form list could not be loaded.');
            syncSecondaryBoxes([]);
        });
    }

    function keepListedSecondary() {
        var allow = {};
        var i;
        var j;
        var forms;
        for (i = 0; i < secGroups.length; i++) {
            forms = secGroups[i].secondary || [];
            for (j = 0; j < forms.length; j++) {
                allow[String(forms[j].id)] = true;
            }
        }
        Object.keys(selectedSecondary).forEach(function(id) {
            if (allow[id] !== true) {
                delete selectedSecondary[id];
            }
        });
    }

    function searchSecMain() {
        secMainQuery = $.trim($('#bulk_sec_main_search').val()).toLowerCase();
        renderSecondary();
    }

    function searchSecForms() {
        secFormQuery = $.trim($('#bulk_sec_search').val()).toLowerCase();
        renderSecondary();
    }

    function visibleSecondaryGroups() {
        var visible = [];
        var i;
        for (i = 0; i < secGroups.length; i++) {
            var item = visibleSecondaryGroup(secGroups[i]);
            if (item) {
                visible.push(item);
            }
        }
        return visible;
    }

    function visibleSecondaryGroup(group) {
        if (!secondaryMainMatches(group)) {
            return null;
        }
        var forms = [];
        var source = group.secondary || [];
        var i;
        for (i = 0; i < source.length; i++) {
            if (secondaryFormMatches(source[i])) {
                forms.push(source[i]);
            }
        }
        if (forms.length === 0) {
            return null;
        }
        return { group: group, forms: forms };
    }

    function secondaryMainMatches(group) {
        if (secMainQuery === '') {
            return true;
        }
        return textMatchesQuery([group.name, group.id, group.module_name], secMainQuery, searchMatchMode('bulk_sec_main_match'));
    }

    function secondaryFormMatches(form) {
        return textMatchesQuery([form.name, form.id], secFormQuery, searchMatchMode('bulk_sec_match'));
    }

    function renderSecondary() {
        var modulesChosen = ($('#bulk_sec_modules').val() || []).length;
        var visible = visibleSecondaryGroups();
        var html = '';
        var shown = 0;
        var i;
        for (i = 0; i < visible.length; i++) {
            html += secondaryGroupCells(visible[i].group, visible[i].forms);
            shown += visible[i].forms.length;
        }
        if (visible.length === 0) {
            html = '<tr><td colspan="4">' + esc(emptySecondaryMessage(modulesChosen)) + '</td></tr>';
        }
        $('#bulk_sec_list').html(html);
        syncSecondaryBoxes(visible);
        writeSecondaryCount(modulesChosen === 0 ? 0 : shown);
    }

    function emptySecondaryMessage(modulesChosen) {
        if (modulesChosen === 0) {
            return 'Select one or more modules to list their secondary forms.';
        }
        if (secMainQuery !== '' || secFormQuery !== '') {
            return 'No secondary forms match this search.';
        }
        return 'No secondary forms found for the selected modules.';
    }

    function secondaryGroupCells(group, forms) {
        var secondary = '';
        var i;
        for (i = 0; i < forms.length; i++) {
            secondary += secondaryItem(forms[i]);
        }
        return '<tr class="bulk-sec-row">'
            + '<td></td>'
            + '<td><div class="bulk-cell-id">' + group.id + '</div><div>' + esc(group.name) + '</div></td>'
            + '<td><div class="bulk-sec-stack">' + secondary + '</div></td>'
            + '<td>' + moduleCell(group) + '</td>'
            + '</tr>';
    }

    function secondaryItem(form) {
        var checked = selectedSecondary[form.id] ? ' checked' : '';
        return '<div class="bulk-sec-item">'
            + '<input type="checkbox" class="bulk-check bulk-sec-check" value="' + form.id + '"' + checked + '>'
            + '<div><div class="bulk-cell-id">' + form.id + '</div><div>' + esc(form.name) + '</div></div>'
            + '</div>';
    }

    function toggleVisibleSecondary() {
        setSecondarySelected(allVisibleSecondary(), $('#bulk_sec_select_all').prop('checked'));
        paintSecondaryChecks();
    }

    function toggleOneSecondary() {
        var id = String($(this).val());
        if ($(this).prop('checked')) {
            selectedSecondary[id] = true;
        } else {
            delete selectedSecondary[id];
        }
        syncSecondaryBoxes(visibleSecondaryGroups());
        writeSecondaryCount(countVisibleSecondary());
    }

    function allVisibleSecondary() {
        var visible = visibleSecondaryGroups();
        var forms = [];
        var i;
        var j;
        for (i = 0; i < visible.length; i++) {
            for (j = 0; j < visible[i].forms.length; j++) {
                forms.push(visible[i].forms[j]);
            }
        }
        return forms;
    }

    function setSecondarySelected(forms, on) {
        var i;
        for (i = 0; i < forms.length; i++) {
            if (on) {
                selectedSecondary[forms[i].id] = true;
            } else {
                delete selectedSecondary[forms[i].id];
            }
        }
    }

    function paintSecondaryChecks() {
        $('#bulk_sec_list .bulk-sec-check').each(function() {
            $(this).prop('checked', selectedSecondary[$(this).val()] === true);
        });
        var visible = visibleSecondaryGroups();
        syncSecondaryBoxes(visible);
        writeSecondaryCount(countVisibleSecondary(visible));
    }

    function syncSecondaryBoxes(visible) {
        var totalChecked = 0;
        var total = 0;
        var i;
        for (i = 0; i < visible.length; i++) {
            var state = secondaryCheckState(visible[i].forms);
            totalChecked += state.checked;
            total += state.total;
        }
        setCheckState(document.getElementById('bulk_sec_select_all'), { checked: totalChecked, total: total });
    }

    function secondaryCheckState(forms) {
        var checked = 0;
        var i;
        for (i = 0; i < forms.length; i++) {
            if (selectedSecondary[forms[i].id]) {
                checked++;
            }
        }
        return { checked: checked, total: forms.length };
    }

    function setCheckState(box, state) {
        if (!box) {
            return;
        }
        box.checked = state.total > 0 && state.checked === state.total;
        box.indeterminate = state.checked > 0 && state.checked < state.total;
    }

    function countVisibleSecondary(visible) {
        var groups = visible || visibleSecondaryGroups();
        var count = 0;
        var i;
        for (i = 0; i < groups.length; i++) {
            count += groups[i].forms.length;
        }
        return count;
    }

    function writeSecondaryCount(shown) {
        $('#bulk_sec_count').text(Object.keys(selectedSecondary).length + ' selected. ' + shown + ' secondary forms shown.');
    }

    function confirmSecondaryAssign() {
        var userIds = $('#bulk_sec_users').val() || [];
        var ids = Object.keys(selectedSecondary);
        if (secLoading) {
            notifySecondary(false, 'Wait for the form list to finish loading.', 'Forms are loading');
            return;
        }
        if (!userIds.length) {
            notifySecondary(false, 'Select at least one user.', 'Select users');
            return;
        }
        if (!ids.length) {
            notifySecondary(false, 'Select at least one secondary form.', 'Select forms');
            return;
        }
        openStatusSwal({
            kind: 'ask',
            badge: 'Assign Secondary Forms',
            title: 'Are you sure?',
            message: secConfirmText,
            showCancel: true,
            confirmText: 'Yes, assign'
        }).then(function(result) {
            if (!swalConfirmed(result)) {
                return;
            }
            postSecondaryAssign(userIds, ids);
        });
    }

    function postSecondaryAssign(userIds, ids) {
        showSecondaryLoader(true);
        $.ajax({
            type: 'POST',
            url: assignUrl,
            dataType: 'json',
            data: { target: 'forms', user_ids: userIds, ids: ids.join(',') }
        }).done(function(response) {
            var ok = !!(response && response.success);
            if (ok) {
                finishSecondaryAssign();
            }
            notifySecondary(ok, response && response.message ? response.message : 'The assignment could not be saved.', ok ? 'Assignment complete' : 'Assignment not saved');
        }).fail(function() {
            notifySecondary(false, 'The assignment could not be saved.', 'Assignment not saved');
        }).always(function() {
            showSecondaryLoader(false);
        });
    }

    function showSecondaryLoader(on) {
        $('#bulk_sec_loader').toggleClass('is-on', on);
        $('#bulk_sec_assign, #bulkSecondaryModal .close, #bulkSecondaryModal [data-dismiss="modal"]').prop('disabled', on);
    }

    function finishSecondaryAssign() {
        selectedSecondary = {};
        $('#bulk_sec_status').text('').removeClass('is-ok is-error');
        $('#bulk_sec_users').val(null).trigger('change');
        $('#bulk_sec_department').val(null).trigger('change');
        $('#bulk_sec_modules').val(null).trigger('change');
        $('#bulkSecondaryModal').modal('hide');
    }

    function notifySecondary(ok, message, title) {
        $('#bulk_sec_status').text(message).toggleClass('is-ok', ok).toggleClass('is-error', !ok);
        openStatusSwal({
            kind: ok ? 'ok' : 'ask',
            badge: ok ? 'Completed' : 'Please review',
            title: title,
            message: message,
            confirmText: 'OK',
            confirmColor: ok ? '#10b981' : '#1E6BAD'
        });
    }

    function openSections() {
        var modal = document.getElementById('bulkSectionModal');
        document.body.appendChild(modal);
        placeFullScreen(modal);
        $(modal).modal('show');
        placeFullScreen(modal);
        if (loaded) {
            showSectionPicker();
            return;
        }
        loadModules(function() {
            if (!loaded) {
                $('#bulk_secn_count').text('The module list could not be loaded.');
                return;
            }
            showSectionPicker();
        });
    }

    function showSectionPicker() {
        syncSecnModuleOptions();
        if (($('#bulk_secn_modules').val() || []).length === 0) {
            secnGroups = [];
            renderSections();
        }
    }

    function syncSecnModuleOptions() {
        var mods = secnModulesForDepartments();
        var allow = {};
        var html = '';
        var kept = [];
        var current = $('#bulk_secn_modules').val() || [];
        var i;
        for (i = 0; i < mods.length; i++) {
            allow[String(mods[i].id)] = true;
            html += '<option value="' + mods[i].id + '">' + esc(mods[i].name) + ' (Module-ID:#' + mods[i].id + ')</option>';
        }
        for (i = 0; i < current.length; i++) {
            if (allow[String(current[i])]) {
                kept.push(String(current[i]));
            }
        }
        var changed = kept.join(',') !== current.map(String).join(',');
        $('#bulk_secn_modules').html(html).val(kept).trigger('change.select2');
        syncSecnModuleSelectAll();
        if (changed) {
            loadSections();
        }
    }

    function secnModulesForDepartments() {
        var chosen = $('#bulk_secn_department').val() || [];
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

    function onSecnModulesChange() {
        syncSecnModuleSelectAll();
        loadSections();
    }

    function toggleAllSecnModules() {
        var ids = $('#bulk_secn_module_all').prop('checked') ? listedSecnModuleIds() : [];
        $('#bulk_secn_modules').val(ids).trigger('change');
        setTimeout(function() {
            syncChecks(document.getElementById('bulk_secn_modules'));
        }, 0);
    }

    function listedSecnModuleIds() {
        var mods = secnModulesForDepartments();
        var ids = [];
        var i;
        for (i = 0; i < mods.length; i++) {
            ids.push(String(mods[i].id));
        }
        return ids;
    }

    function syncSecnModuleSelectAll() {
        var ids = listedSecnModuleIds();
        var chosen = $('#bulk_secn_modules').val() || [];
        var allow = {};
        var count = 0;
        var i;
        for (i = 0; i < ids.length; i++) {
            allow[ids[i]] = true;
        }
        for (i = 0; i < chosen.length; i++) {
            if (allow[String(chosen[i])] === true) {
                count++;
            }
        }
        var box = document.getElementById('bulk_secn_module_all');
        box.checked = ids.length > 0 && count === ids.length;
        box.indeterminate = count > 0 && count < ids.length;
        writeModulePickCount('bulk_secn_module_count', count, ids.length);
    }

    function loadSections() {
        var moduleIds = $('#bulk_secn_modules').val() || [];
        secnRequest += 1;
        var ticket = secnRequest;
        secnMainQuery = '';
        secnQuery = '';
        secnTagQuery = '';
        $('#bulk_secn_main_search, #bulk_secn_search, #bulk_secn_tag').val('');
        if (moduleIds.length === 0) {
            secnLoading = false;
            secnGroups = [];
            selectedSections = {};
            renderSections();
            return;
        }
        secnLoading = true;
        $('#bulk_secn_count').text('Loading sections...');
        $('#bulk_secn_list').html('<tr><td colspan="4">Loading sections...</td></tr>');
        syncSectionBoxes([]);
        $.ajax({
            type: 'POST',
            url: sectionsUrl,
            dataType: 'json',
            data: { module_ids: moduleIds }
        }).done(function(response) {
            if (ticket !== secnRequest) {
                return;
            }
            secnLoading = false;
            secnGroups = response && response.groups ? response.groups : [];
            keepListedSections();
            renderSections();
        }).fail(function() {
            if (ticket !== secnRequest) {
                return;
            }
            secnLoading = false;
            secnGroups = [];
            selectedSections = {};
            $('#bulk_secn_list').html('<tr><td colspan="4">The section list could not be loaded.</td></tr>');
            $('#bulk_secn_count').text('The section list could not be loaded.');
            syncSectionBoxes([]);
        });
    }

    function keepListedSections() {
        var allow = {};
        var i;
        for (i = 0; i < secnGroups.length; i++) {
            markAssignable(allow, secnGroups[i].sections || []);
        }
        Object.keys(selectedSections).forEach(function(id) {
            if (allow[id] !== true) {
                delete selectedSections[id];
            }
        });
    }

    function markAssignable(allow, sections) {
        var items = assignableItems(sections);
        var i;
        for (i = 0; i < items.length; i++) {
            allow[String(items[i].id)] = true;
        }
    }

    function searchSecnMain() {
        secnMainQuery = $.trim($('#bulk_secn_main_search').val()).toLowerCase();
        renderSections();
    }

    function searchSecnSections() {
        secnQuery = $.trim($('#bulk_secn_search').val()).toLowerCase();
        renderSections();
    }

    function searchSecnTag() {
        secnTagQuery = $.trim($('#bulk_secn_tag').val()).toLowerCase();
        renderSections();
    }

    function visibleSectionGroups() {
        var visible = [];
        var i;
        for (i = 0; i < secnGroups.length; i++) {
            var item = visibleSectionGroup(secnGroups[i]);
            if (item) {
                visible.push(item);
            }
        }
        return visible;
    }

    function visibleSectionGroup(group) {
        if (!sectionMainMatches(group)) {
            return null;
        }
        var sections = [];
        var source = group.sections || [];
        var i;
        for (i = 0; i < source.length; i++) {
            var section = visibleSection(source[i]);
            if (section) {
                sections.push(section);
            }
        }
        if (sections.length === 0) {
            return null;
        }
        return { group: group, sections: sections };
    }

    function visibleSection(section) {
        var subs = section.subsections || [];
        if (subs.length === 0) {
            return assignableVisible(section) ? section : null;
        }
        var children = matchingChildren(section, subs);
        if (children.length === 0) {
            return null;
        }
        return {
            id: section.id,
            name: section.name,
            universal_tag: section.universal_tag,
            subsections: children
        };
    }

    function matchingChildren(parent, subs) {
        var children = [];
        var i;
        for (i = 0; i < subs.length; i++) {
            if (childVisible(parent, subs[i])) {
                children.push(subs[i]);
            }
        }
        return children;
    }

    function assignableVisible(section) {
        return textMatches(section) && tagMatches(section);
    }

    function childVisible(parent, child) {
        if (!childPassesTag(parent, child)) {
            return false;
        }
        if (secnQuery === '') {
            return true;
        }
        return textMatches(child) || textMatches(parent);
    }

    function childPassesTag(parent, child) {
        if (secnTagQuery === '') {
            return true;
        }
        return tagMatches(child) || tagMatches(parent);
    }

    function sectionMainMatches(group) {
        if (secnMainQuery === '') {
            return true;
        }
        return textMatchesQuery([group.name, group.id, group.module_name], secnMainQuery, searchMatchMode('bulk_secn_main_match'));
    }

    function textMatches(item) {
        return textMatchesQuery([item.name, item.id], secnQuery, searchMatchMode('bulk_secn_match'));
    }

    function tagMatches(item) {
        return textMatchesQuery([item.universal_tag || ''], secnTagQuery, 'exact');
    }

    function renderSections() {
        var modulesChosen = ($('#bulk_secn_modules').val() || []).length;
        var visible = visibleSectionGroups();
        var html = '';
        var shown = 0;
        var i;
        for (i = 0; i < visible.length; i++) {
            html += sectionGroupCells(visible[i].group, visible[i].sections);
            shown += assignableItems(visible[i].sections).length;
        }
        if (visible.length === 0) {
            html = '<tr><td colspan="4">' + esc(emptySectionMessage(modulesChosen)) + '</td></tr>';
        }
        $('#bulk_secn_list').html(html);
        syncSectionBoxes(visible);
        writeSectionCount(modulesChosen === 0 ? 0 : shown);
    }

    function emptySectionMessage(modulesChosen) {
        if (modulesChosen === 0) {
            return 'Select one or more modules to list their sections.';
        }
        if (secnMainQuery !== '' || secnQuery !== '' || secnTagQuery !== '') {
            return 'No sections match this search.';
        }
        return 'No sections found for the selected modules.';
    }

    function sectionGroupCells(group, sections) {
        var stack = '';
        var i;
        for (i = 0; i < sections.length; i++) {
            stack += sectionItem(sections[i]);
        }
        return '<tr class="bulk-sec-row">'
            + '<td></td>'
            + '<td><div class="bulk-cell-id">' + group.id + '</div><div>' + esc(group.name) + '</div></td>'
            + '<td><div class="bulk-sec-stack">' + stack + '</div></td>'
            + '<td>' + moduleCell(group) + '</td>'
            + '</tr>';
    }

    function sectionItem(section) {
        var subs = section.subsections || [];
        if (subs.length === 0) {
            return plainSectionItem(section);
        }
        return nestedSectionItem(section, subs);
    }

    function plainSectionItem(section) {
        return '<div class="bulk-sec-item">'
            + sectionCheck(section)
            + '<div>' + sectionLabel(section, 'Section', '') + '</div>'
            + '</div>';
    }

    function nestedSectionItem(section, subs) {
        var stack = '';
        var i;
        for (i = 0; i < subs.length; i++) {
            stack += '<div class="bulk-sec-item">'
                + sectionCheck(subs[i])
                + '<div>' + sectionLabel(subs[i], 'Sub section', ' is-sub') + '</div>'
                + '</div>';
        }
        return '<div class="bulk-secn-block">'
            + '<div>' + sectionLabel(section, 'Section', '') + '</div>'
            + '<div class="bulk-secn-note">Assign users on the sub sections below. This section itself is not assigned.</div>'
            + '<div class="bulk-secn-subs">' + stack + '</div>'
            + '</div>';
    }

    function sectionCheck(section) {
        var checked = selectedSections[section.id] ? ' checked' : '';
        return '<input type="checkbox" class="bulk-check bulk-secn-check" value="' + section.id + '"' + checked + '>';
    }

    function sectionLabel(section, kind, kindClass) {
        return '<div class="bulk-secn-kind' + kindClass + '">' + kind + '</div>'
            + '<div class="bulk-cell-id">' + section.id + '</div>'
            + '<div>' + esc(section.name) + '</div>'
            + tagLine(section);
    }

    function tagLine(section) {
        if (!section.universal_tag) {
            return '';
        }
        return '<div class="bulk-secn-tag">Universal tag: ' + esc(section.universal_tag) + '</div>';
    }

    function toggleVisibleSections() {
        setSectionsSelected(allVisibleSections(), $('#bulk_secn_select_all').prop('checked'));
        paintSectionChecks();
    }

    function toggleOneSection() {
        var id = String($(this).val());
        if ($(this).prop('checked')) {
            selectedSections[id] = true;
        } else {
            delete selectedSections[id];
        }
        syncSectionBoxes(visibleSectionGroups());
        writeSectionCount(countVisibleSections());
    }

    function allVisibleSections() {
        var visible = visibleSectionGroups();
        var items = [];
        var i;
        for (i = 0; i < visible.length; i++) {
            items = items.concat(assignableItems(visible[i].sections));
        }
        return items;
    }

    function assignableItems(sections) {
        var items = [];
        var i;
        var j;
        var subs;
        for (i = 0; i < sections.length; i++) {
            subs = sections[i].subsections || [];
            if (subs.length === 0) {
                items.push(sections[i]);
                continue;
            }
            for (j = 0; j < subs.length; j++) {
                items.push(subs[j]);
            }
        }
        return items;
    }

    function setSectionsSelected(sections, on) {
        var i;
        for (i = 0; i < sections.length; i++) {
            if (on) {
                selectedSections[sections[i].id] = true;
            } else {
                delete selectedSections[sections[i].id];
            }
        }
    }

    function paintSectionChecks() {
        $('#bulk_secn_list .bulk-secn-check').each(function() {
            $(this).prop('checked', selectedSections[$(this).val()] === true);
        });
        var visible = visibleSectionGroups();
        syncSectionBoxes(visible);
        writeSectionCount(countVisibleSections(visible));
    }

    function syncSectionBoxes(visible) {
        var totalChecked = 0;
        var total = 0;
        var i;
        for (i = 0; i < visible.length; i++) {
            var state = sectionCheckState(visible[i].sections);
            totalChecked += state.checked;
            total += state.total;
        }
        setCheckState(document.getElementById('bulk_secn_select_all'), { checked: totalChecked, total: total });
    }

    function sectionCheckState(sections) {
        var items = assignableItems(sections);
        var checked = 0;
        var i;
        for (i = 0; i < items.length; i++) {
            if (selectedSections[items[i].id]) {
                checked++;
            }
        }
        return { checked: checked, total: items.length };
    }

    function countVisibleSections(visible) {
        var groups = visible || visibleSectionGroups();
        var count = 0;
        var i;
        for (i = 0; i < groups.length; i++) {
            count += assignableItems(groups[i].sections).length;
        }
        return count;
    }

    function writeSectionCount(shown) {
        $('#bulk_secn_count').text(Object.keys(selectedSections).length + ' selected. ' + shown + ' sections shown.');
    }

    function confirmSectionAssign() {
        var userIds = $('#bulk_secn_users').val() || [];
        var ids = Object.keys(selectedSections);
        if (secnLoading) {
            notifySection(false, 'Wait for the section list to finish loading.', 'Sections are loading');
            return;
        }
        if (!userIds.length) {
            notifySection(false, 'Select at least one user.', 'Select users');
            return;
        }
        if (!ids.length) {
            notifySection(false, 'Select at least one section.', 'Select sections');
            return;
        }
        openStatusSwal({
            kind: 'ask',
            badge: 'Assign Form Sections',
            title: 'Are you sure?',
            message: secnConfirmText,
            showCancel: true,
            confirmText: 'Yes, assign'
        }).then(function(result) {
            if (!swalConfirmed(result)) {
                return;
            }
            postSectionAssign(userIds, ids);
        });
    }

    function postSectionAssign(userIds, ids) {
        showSectionLoader(true);
        $.ajax({
            type: 'POST',
            url: assignUrl,
            dataType: 'json',
            data: { target: 'sections', user_ids: userIds, ids: ids.join(',') }
        }).done(function(response) {
            var ok = !!(response && response.success);
            if (ok) {
                finishSectionAssign();
            }
            notifySection(ok, response && response.message ? response.message : 'The assignment could not be saved.', ok ? 'Assignment complete' : 'Assignment not saved');
        }).fail(function() {
            notifySection(false, 'The assignment could not be saved.', 'Assignment not saved');
        }).always(function() {
            showSectionLoader(false);
        });
    }

    function showSectionLoader(on) {
        $('#bulk_secn_loader').toggleClass('is-on', on);
        $('#bulk_secn_assign, #bulkSectionModal .close, #bulkSectionModal [data-dismiss="modal"]').prop('disabled', on);
    }

    function finishSectionAssign() {
        selectedSections = {};
        $('#bulk_secn_status').text('').removeClass('is-ok is-error');
        $('#bulk_secn_users').val(null).trigger('change');
        $('#bulk_secn_department').val(null).trigger('change');
        $('#bulk_secn_modules').val(null).trigger('change');
        $('#bulkSectionModal').modal('hide');
    }

    function notifySection(ok, message, title) {
        $('#bulk_secn_status').text(message).toggleClass('is-ok', ok).toggleClass('is-error', !ok);
        openStatusSwal({
            kind: ok ? 'ok' : 'ask',
            badge: ok ? 'Completed' : 'Please review',
            title: title,
            message: message,
            confirmText: 'OK',
            confirmColor: ok ? '#10b981' : '#1E6BAD'
        });
    }

    function esc(value) {
        if (value === undefined || value === null) {
            return '';
        }
        return $('<div>').text(String(value)).html().replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
})();
</script>
