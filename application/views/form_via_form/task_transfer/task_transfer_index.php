<?php
$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_list_shared_styles');

$fromUsers = isset($from_users) ? $from_users : array();
$toUsers = isset($to_users) ? $to_users : array();
$modules = isset($modules) ? $modules : array();
$logs = isset($logs) ? $logs : array();
$previewUrl = isset($preview_url) ? $preview_url : '';
$storeUrl = isset($store_url) ? $store_url : '';
$usersUrl = isset($users_url) ? $users_url : '';
$detailsUrl = isset($details_url) ? $details_url : '';

if (!function_exists('ttTransferUserLabel')) {
    function ttTransferUserLabel($user, $includeInactive)
    {
        $name = trim(isset($user->name) ? $user->name : '');
        $label = $name . ' (ID: ' . (int) $user->user_id . ')';
        $isInactive = ((int) $user->user_status !== 0 || (string) $user->deleted_at !== '0000-00-00 00:00:00');
        if ($includeInactive && $isInactive) {
            $label .= ' (Inactive)';
        }
        return $label;
    }
}
?>
<script>document.body.classList.add('activity-page-ui');</script>
<style>
    .tt-page .m-content.activity-page-content { padding-top: 18px; }
    .tt-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        max-width: 100%;
        box-sizing: border-box;
    }
    .tt-card + .tt-card { margin-top: 20px; }
    /* // @shiv-shankar - UI change keeping task transfer fields inside the card on every screen width */
    .tt-page,
    .tt-page .m-portlet,
    .tt-page .m-portlet__body,
    #taskTransferForm,
    .tt-form-grid,
    .tt-field {
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }
    .tt-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        width: 100%;
    }
    .tt-field--modules,
    .tt-field--forms { grid-column: 1 / -1; }
    .tt-field-hint {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: #64748b;
        font-weight: 400;
        letter-spacing: 0;
        text-transform: none;
        max-width: 100%;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .tt-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 8px;
    }
    .tt-field label .tt-required {
        color: #dc2626;
        margin-left: 2px;
        font-weight: 700;
    }
    .tt-field select {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        height: 42px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 0 12px;
        background: #fff;
        color: #1f2937;
        font-size: 14px;
        box-sizing: border-box;
    }
    .tt-field .select2-container {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        display: block;
        box-sizing: border-box;
    }
    .tt-field .select2-container .select2-search--inline {
        float: none;
        display: block;
        width: 100% !important;
        max-width: 100% !important;
    }
    .tt-field .select2-container .select2-search--inline .select2-search__field {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box;
    }
    .tt-field .select2-container--default .select2-selection--single,
    .tt-field .select2-container--default .select2-selection--multiple {
        min-height: 42px;
        height: auto;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        position: relative;
        line-height: 1.4;
        max-width: 100%;
        overflow: hidden;
        box-sizing: border-box;
    }
    .tt-field .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px;
        padding: 0 52px 0 12px;
        color: #1f2937;
    }
    .tt-field .select2-container--default .select2-selection--single .select2-selection__arrow,
    .tt-field .select2-container--default .select2-selection--multiple .select2-selection__arrow {
        top: 50%;
        right: 4px;
        left: auto;
        width: 24px;
        height: 24px;
        margin: 0;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    .tt-field .select2-container--default .select2-selection--single .select2-selection__clear,
    .tt-field .select2-container--default .select2-selection--single .select2-selection__rendered .select2-selection__clear,
    .tt-field .select2-container--default .select2-selection--multiple .select2-selection__clear {
        position: absolute;
        top: 50%;
        right: 28px;
        left: auto;
        float: none;
        margin: 0;
        transform: translateY(-50%);
        line-height: 1;
        height: 20px;
        width: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        z-index: 2;
    }
    .tt-field .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: block;
        padding: 4px 52px 4px 8px;
        overflow: hidden;
        white-space: normal;
        max-width: 100%;
        box-sizing: border-box;
    }
    .tt-field .select2-container--default .select2-selection--multiple .select2-selection__choice {
        display: inline-flex;
        align-items: center;
        margin-top: 4px;
        margin-bottom: 4px;
        border-radius: 8px;
        line-height: 1.4;
    }
    .tt-field .select2-container--default .select2-selection--multiple .select2-selection__choice .select2-selection__choice__remove {
        position: static;
        top: 0;
        float: none;
        line-height: 1;
        margin-right: 6px;
        font-size: 16px;
    }
    .select2-dropdown { z-index: 1050 !important; }
    .tt-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 18px;
    }
    .tt-btn {
        height: 42px;
        border-radius: 10px;
        padding: 0 18px;
        font-size: 14px;
        font-weight: 600;
        border: 1.5px solid #e5e7eb;
        background: #fff;
        color: #334155;
        cursor: pointer;
        white-space: nowrap;
        box-sizing: border-box;
    }
    .tt-btn-primary {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }
    .tt-btn-primary:disabled {
        background: #93c5fd;
        border-color: #93c5fd;
        cursor: not-allowed;
    }
    .tt-preview {
        display: none;
        margin-top: 18px;
        padding: 16px 18px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .tt-preview.is-visible { display: block; }
    .tt-preview__title {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .tt-preview__grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    .tt-preview__item {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        text-align: left;
        width: 100%;
        font-family: inherit;
    }
    .tt-preview__item.is-clickable {
        cursor: pointer;
    }
    .tt-preview__item.is-clickable:hover,
    .tt-preview__item.is-active {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .tt-preview__item.is-empty {
        cursor: default;
    }
    .tt-preview__item.is-empty .tt-preview__label-text,
    .tt-preview__item.is-empty strong,
    .tt-preview__item.is-empty .tt-preview__view {
        opacity: 0.72;
    }
    .tt-preview__label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 4px;
        line-height: 1.3;
    }
    .tt-preview__label-text {
        min-width: 0;
        flex: 1 1 auto;
    }
    .tt-info {
        flex: 0 0 auto;
        border: none;
        background: transparent;
        padding: 0;
        margin: 0;
        line-height: 0;
        cursor: pointer;
        opacity: 1;
    }
    .tt-info img {
        width: 18px;
        height: 18px;
        display: block;
    }
    .tt-info:focus {
        outline: none;
    }
    .tt-info:focus img,
    .tt-info.is-open img {
        filter: none;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.28);
        border-radius: 50%;
    }
    .tt-info-popover {
        max-width: 360px;
        z-index: 1080;
    }
    .tt-info-popover .popover-body {
        color: #000;
        font-size: 13px;
        line-height: 1.45;
        padding: 10px 12px;
    }
    .tt-info-popover .popover-body p {
        margin: 0 0 10px;
    }
    .tt-info-popover .popover-body p:last-child {
        margin-bottom: 0;
    }
    .tt-preview__view {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        font-style: normal;
        font-weight: 600;
        color: #2563eb;
    }
    .tt-preview__hint {
        margin: 0 0 12px;
        font-size: 12px;
        color: #64748b;
    }
    .tt-details__search {
        width: 100%;
        max-width: 420px;
        height: 38px;
        margin-bottom: 10px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 0 12px;
        font-size: 13px;
    }
    .tt-details {
        display: none;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
    }
    .tt-details.is-visible { display: block; }
    .tt-details__title {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .tt-details__table {
        width: 100%;
        border-collapse: collapse;
        min-width: 920px;
    }
    .tt-details__table th,
    .tt-details__table td {
        padding: 8px 10px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 12px;
        color: #334155;
        text-align: left;
        vertical-align: top;
    }
    .tt-details__table th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        background: #fff;
        position: sticky;
        top: 0;
    }
    .tt-details__wrap {
        max-height: 420px;
        overflow: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
    }
    .tt-preview__item strong {
        font-size: 18px;
        color: #0f172a;
    }
    .tt-preview__total {
        margin-top: 12px;
        font-size: 14px;
        font-weight: 700;
        color: #1e40af;
    }
    .tt-preview__modules {
        margin: 0 0 12px;
        color: #475569;
        font-size: 13px;
    }
    .tt-log-table {
        width: 100%;
        border-collapse: collapse;
    }
    .tt-log-table th,
    .tt-log-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
        color: #334155;
        text-align: left;
    }
    .tt-log-table th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        background: #f8fafc;
    }
    .tt-status {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }
    .tt-status--success { background: #d1fae5; color: #047857; }
    .tt-status--failed { background: #fee2e2; color: #b91c1c; }
    .tt-empty {
        padding: 24px 8px;
        text-align: center;
        color: #64748b;
        font-size: 14px;
    }
    .tt-log-scroll {
        width: 100%;
        max-width: 100%;
    }
    @media (max-width: 1199px) {
        .tt-form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 991px) {
        .tt-page,
        .tt-page .m-portlet.activity-portlet,
        .tt-page .m-portlet__body,
        .tt-page .tt-card,
        .tt-page form,
        .tt-page .tt-form-grid,
        .tt-page .tt-preview,
        .tt-page .tt-preview__grid,
        .tt-page .tt-field,
        .tt-page .tt-actions {
            min-width: 0;
            max-width: 100%;
            box-sizing: border-box;
        }
        .tt-form-grid,
        .tt-preview__grid { grid-template-columns: minmax(0, 1fr); }
        .tt-field--modules,
        .tt-field--forms { grid-column: auto; }
        .tt-field select,
        .tt-field .select2-container,
        .tt-field .select2-container .select2-selection,
        .tt-field .select2-container .select2-selection__rendered {
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box;
        }
        .tt-field .select2-container--default .select2-selection--single .select2-selection__rendered,
        .tt-field .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            padding-right: 28px !important;
        }
        .tt-field-hint {
            white-space: normal;
            overflow-wrap: break-word;
        }
        .tt-actions {
            flex-wrap: wrap;
            justify-content: flex-end;
        }
        .tt-btn {
            white-space: normal;
            height: auto;
            min-height: 42px;
        }
    }
    @media (max-width: 767px) {
        .m-body .m-content.activity-page-content.tt-page {
            padding-left: 10px;
            padding-right: 10px;
        }
        .tt-page .m-portlet.activity-portlet {
            --activity-gutter-x: 12px;
        }
        .tt-page .tt-card {
            padding: 14px 12px;
        }
    }
    /* // @shiv-shankar - UI change keeping the task transfer form and buttons inside the screen */
    @media (max-width: 767px) {
        .tt-page,
        .tt-page .m-content,
        .tt-card,
        .tt-form-grid {
            max-width: 100%;
            box-sizing: border-box;
        }
        .tt-card {
            padding: 16px;
        }
        .tt-page .m-portlet.activity-portlet > .m-portlet__body {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }
        .tt-field .select2-container--default .select2-selection--single .select2-selection__rendered,
        .tt-field .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .tt-details__wrap {
            max-width: 100%;
        }
        .tt-actions {
            flex-direction: column;
            align-items: stretch;
        }
        .tt-btn {
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .activity-page-header__title,
        .activity-page-header__subtitle {
            overflow-wrap: anywhere;
        }
    }
    .sf-status-swal.swal2-popup {
        width: 420px;
        padding: 28px 28px 22px;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
    }
    .sf-status-swal-confirm .swal2-title { display: none; }
    .sf-status-swal-confirm .swal2-header { padding: 0; }
    .sf-status-swal .swal2-content { margin: 0; padding: 0; }
    .sf-status-swal .swal2-actions { margin: 22px 0 0; gap: 10px; }
    .sf-status-swal .swal2-styled {
        min-width: 110px;
        padding: 10px 22px;
        border-radius: 999px !important;
        font-size: 14px;
        font-weight: 600;
        box-shadow: none !important;
    }
    .sf-status-swal .swal2-confirm {
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28) !important;
    }
    .sf-status-swal .swal2-cancel {
        background: #f1f5f9 !important;
        color: #475569 !important;
    }
    .sf-status-swal .swal2-cancel:hover { background: #e2e8f0 !important; }
    .sf-status-popup { text-align: center; }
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
    .sf-status-popup__text p { margin: 0; }
    .sf-status-popup__text p + p { margin-top: 10px; }
</style>
<div class="m-content activity-page-content tt-page">
    <?php $this->load->view('layout/flash_messages'); ?>
    <div class="m-portlet m-portlet--mobile activity-portlet">
        <div class="m-portlet__head activity-page-head">
            <div class="m-portlet__head-caption">
                <div class="activity-page-header">
                    <div class="activity-page-header__top">
                        <div class="activity-page-header__intro">
                            <h1 class="activity-page-header__title">Task Transfer</h1>
                            <p class="activity-page-header__subtitle">Transfer pending Task To Me work from a leaving user to an existing user. Select one or more modules.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="tt-card">
                <form id="taskTransferForm" method="post" action="<?= htmlspecialchars($storeUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="tt-form-grid">
                        <div class="tt-field tt-field--modules">
                            <label for="filter_module_id">Module <span class="tt-required" aria-hidden="true">*</span></label>
                            <select name="filter_module_id[]" id="filter_module_id" multiple="multiple" required data-placeholder="Select one or more modules" aria-required="true">
                                <?php foreach ($modules as $module) :
                                    $moduleLabel = $module->module_name . ' (ID: ' . (int) $module->module_id . ')';
                                ?>
                                    <option value="<?= (int) $module->module_id ?>"><?= htmlspecialchars($moduleLabel, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="tt-field-hint">Search and select one or more Form Via Form modules. Each selected module is transferred with the same assignment rules.</span>
                        </div>
                        <div class="tt-field tt-field--forms">
                            <label for="filter_form_id">Forms</label>
                            <select name="filter_form_id[]" id="filter_form_id" multiple="multiple" data-placeholder="Select forms (optional)">
                            </select>
                            <span class="tt-field-hint">Optional. Leave blank to transfer all forms in the selected module(s). Only active main forms are listed. Linked secondary forms for a selected main form are included automatically.</span>
                        </div>
                        <div class="tt-field">
                            <label for="from_user_id">From User <span class="tt-required" aria-hidden="true">*</span></label>
                            <select name="from_user_id" id="from_user_id" required data-placeholder="Search by name or user ID" aria-required="true">
                                <option value=""></option>
                                <?php foreach ($fromUsers as $user) : ?>
                                    <option value="<?= (int) $user->user_id ?>"><?= htmlspecialchars(ttTransferUserLabel($user, true), ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="tt-field">
                            <label for="to_user_id">To User <span class="tt-required" aria-hidden="true">*</span></label>
                            <select name="to_user_id" id="to_user_id" required data-placeholder="Search by name or user ID" aria-required="true">
                                <option value=""></option>
                                <?php foreach ($toUsers as $user) : ?>
                                    <option value="<?= (int) $user->user_id ?>"><?= htmlspecialchars(ttTransferUserLabel($user, false), ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="transfer_type" id="transfer_type" value="ttm_only">

                    <div id="transferPreview" class="tt-preview" aria-live="polite"></div>

                    <div class="tt-actions">
                        <button type="button" class="tt-btn" id="previewTransferBtn">Show records to transfer</button>
                        <button type="submit" class="tt-btn tt-btn-primary" id="confirmTransferBtn" disabled>Transfer records</button>
                    </div>
                </form>
            </div>

            <div class="tt-card">
                <h3 class="activity-page-header__title" style="font-size:18px;margin-bottom:14px;">Transfer log</h3>
                <?php if (empty($logs)) : ?>
                    <div class="tt-empty">No transfers have been completed yet.</div>
                <?php else : ?>
                    <div class="tt-log-scroll" style="overflow-x:auto;">
                        <table class="tt-log-table">
                            <thead>
                                <tr>
                                    <th>Module</th>
                                    <th>From User</th>
                                    <th>To User</th>
                                    <th>Transfer type</th>
                                    <th>TTM records</th>
                                    <th>Activities</th>
                                    <th>Transferred by</th>
                                    <th>Date &amp; time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $log) :
                                    $typeLabel = ($log->transfer_type === 'ttm_and_activities') ? 'TTM + Activities' : 'TTM Tasks Only';
                                    $statusClass = ($log->status === 'success') ? 'tt-status--success' : 'tt-status--failed';
                                    $transferredAt = !empty($log->transferred_at) ? date('d M Y, h:i a', strtotime($log->transferred_at)) : '-';
                                ?>
                                    <tr>
                                        <td><?= htmlspecialchars($log->module_name ? $log->module_name : '-', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($log->from_user_name, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($log->to_user_name, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= (int) $log->ttm_count ?></td>
                                        <td><?= (int) $log->activity_count ?></td>
                                        <td><?= htmlspecialchars($log->transferred_by_name, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($transferredAt, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="tt-status <?= $statusClass ?>"><?= htmlspecialchars(ucfirst($log->status), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('layout/footer'); ?>
<script>
(function ($) {
    var previewUrl = <?= json_encode($previewUrl) ?>;
    var usersUrl = <?= json_encode($usersUrl) ?>;
    var detailsUrl = <?= json_encode($detailsUrl) ?>;
    var infoIconUrl = <?= json_encode(site_url('assets/image_used/info-circle-gray.svg')) ?>;
    var $preview = $('#transferPreview');
    var $submit = $('#confirmTransferBtn');
    var previewReady = false;
    var userSelect2Options = {
        placeholder: 'Search by name or user ID',
        allowClear: true,
        width: '100%'
    };
    var toUserSelect2Options = {
        placeholder: 'Search by name or user ID',
        allowClear: true,
        width: '100%',
        //@mitesh@18092026#TaskTransferSameUser - Do not show disabled (From User) options in To User dropdown
        templateResult: function (data) {
            if (!data.id) {
                return data.text;
            }
            if ($(data.element).prop('disabled')) {
                return null;
            }
            return data.text;
        }
    };

    function selectedText($el) {
        return $.trim($el.find('option:selected').text());
    }

    function selectedModuleIds() {
        var vals = $('#filter_module_id').val();
        if (!vals) {
            return [];
        }
        return $.isArray(vals) ? vals : [vals];
    }

    function selectedModuleLabel() {
        var labels = [];
        $('#filter_module_id option:selected').each(function () {
            labels.push($.trim($(this).text()).replace(/ \(ID: \d+\)$/, ''));
        });
        return labels.join(', ') || 'selected module(s)';
    }

    function selectedFormIds() {
        var vals = $('#filter_form_id').val();
        if (!vals) {
            return [];
        }
        return $.isArray(vals) ? vals : [vals];
    }

    function selectedFormLabel() {
        var labels = [];
        $('#filter_form_id option:selected').each(function () {
            labels.push($.trim($(this).text()));
        });
        return labels.join(', ');
    }

    function formLabel(form) {
        return $.trim(form.fvf_main_form_name || '') + ' (ID: ' + form.fvf_main_form_id + ')';
    }

    function initFormSelect2() {
        var $el = $('#filter_form_id');
        if ($el.hasClass('select2-hidden-accessible')) {
            $el.select2('destroy');
        }
        $el.select2({
            placeholder: 'Select forms (optional)',
            allowClear: true,
            width: '100%',
            closeOnSelect: true
        });
    }

    function fillFormSelect(forms) {
        var $el = $('#filter_form_id');
        $el.empty();
        $.each(forms || [], function (_, form) {
            $el.append($('<option>', {
                value: form.fvf_main_form_id,
                text: formLabel(form)
            }));
        });
        initFormSelect2();
    }

    function resetPreview() {
        previewReady = false;
        $submit.prop('disabled', true);
        destroyPreviewInfoPopovers();
        $preview.removeClass('is-visible').empty();
    }

    function groupInfoHtml(groupKey) {
        var copy = {
            nc: {
                counted: 'Pending NC (non-conformity) answers on live audits and live forms where the From User is the task owner, a workflow user, an NC secondary user, or an NC answer approver. Closed NCs and deleted audits or forms are not counted.',
                transfer: 'Those pending NC assignments are moved to the To User. This is the open NC work that appears in Task To Me NC.'
            },
            sub_nc: {
                counted: 'Pending NC answers on live sub-form audits where the From User is the NC task owner. The parent main form must still be active. Closed NCs and deleted records are not counted.',
                transfer: 'Sub-form NC ownership is moved to the To User.'
            },
            secondary_ifblock: {
                counted: 'If-block user rows where the From User is listed in if-block users. The if-block form, its parent main form, and the parent main audit must all be active (not deleted).',
                transfer: 'The From User is replaced with the To User on those if-block user lists. This is not the same number as Task To Me Secondary cards: TTM also requires the user on the secondary form assigned-users list and a still-pending secondary submission.'
            },
            form_section_assignments: {
                counted: 'Form setup on live forms, not one Task To Me card per audit. It includes the form assigned-users list, sub-form assigned-users, and section assigned users.',
                transfer: 'The From User is replaced with the To User on those lists. Assigned users control who can fill that form, sub-form, or section. One form row can cover many Task To Me Secondary cards for that form.'
            },
            audit_nc_approvers: {
                counted: 'Approval assignments on live forms and live pending audits: form audit approvers, form NC approvers, sequential approvers, pending audit approver, pending sequence audit approver, pending audit approver list, and closed NCs waiting for NC approval.',
                transfer: 'Those approver assignments are moved to the To User. Form-level approver lists are setup for future approvals. They do not mean a Task To Me approval card exists unless an audit or NC is actually waiting.'
            },
            nc_assign_areas: {
                counted: 'This is not a form or a Task To Me card. It is a plant/area already mapped to the From User (user areas) that is also used by at least one live audit in the selected module. The details list shows the area name, not a form, because the assignment lives on the user, not on a form.',
                transfer: 'That area mapping is copied to the To User so they can receive NC work for the same area. The From User keeps the area. Nothing is removed from any form.'
            },
            activities: {
                counted: 'Live main-form audits submitted by the From User in the selected module or forms. Deleted audits and deleted forms are not counted.',
                transfer: 'Audit ownership is moved to the To User.'
            }
        };
        var info = copy[groupKey];
        if (!info) {
            return '';
        }

        return '<p><strong>What this count is</strong><br>' + info.counted + '</p>'
            + '<p><strong>What transfer does</strong><br>' + info.transfer + '</p>';
    }

    function breakdownItem(label, count, groupKey) {
        var extra = parseInt(count, 10) > 0 ? ' is-clickable' : ' is-empty';
        var viewHtml = parseInt(count, 10) > 0 ? '<em class="tt-preview__view">View records</em>' : '';
        var clickable = parseInt(count, 10) > 0 ? ' role="button" tabindex="0"' : '';
        return '<div class="tt-preview__item' + extra + '" data-group="' + groupKey + '"' + clickable + '>'
            + '<span class="tt-preview__label">'
            + '<span class="tt-preview__label-text">' + escapeText(label) + '</span>'
            + '<button type="button" class="tt-info" data-group-info="' + groupKey + '" aria-label="About ' + escapeText(label) + '">'
            + '<img src="' + infoIconUrl + '" alt="" />'
            + '</button>'
            + '</span>'
            + '<strong>' + count + '</strong>'
            + viewHtml
            + '</div>';
    }

    function destroyPreviewInfoPopovers() {
        $preview.find('.tt-info').each(function () {
            var $icon = $(this);
            if ($icon.data('bs.popover')) {
                $icon.popover('dispose');
            }
        });
        $('.tt-info-popover').remove();
    }

    function initPreviewInfoPopovers() {
        destroyPreviewInfoPopovers();
        $preview.find('.tt-info').each(function () {
            var $icon = $(this);
            var html = groupInfoHtml(String($icon.attr('data-group-info') || ''));
            if (!html || typeof $icon.popover !== 'function') {
                return;
            }
            $icon.popover({
                trigger: 'focus',
                html: true,
                placement: 'top',
                container: 'body',
                content: html,
                template: '<div class="m-popover popover tt-info-popover" role="tooltip"><div class="arrow"></div><div class="popover-body"></div></div>'
            });
        });
    }

    function escapeText(value) {
        return $('<div>').text(value || '').html();
    }

    function userLabel(user, isFrom) {
        var name = $.trim(user.name || ((user.firstname || '') + ' ' + (user.lastname || '')));
        name += ' (ID: ' + user.user_id + ')';
        var isInactive = parseInt(user.user_status, 10) !== 0 || String(user.deleted_at || '') !== '0000-00-00 00:00:00';
        if (isFrom && isInactive) {
            name += ' (Inactive)';
        }
        return name;
    }

    function initUserSelect2($el) {
        if ($el.hasClass('select2-hidden-accessible')) {
            $el.select2('destroy');
        }
        $el.select2($el.attr('id') === 'to_user_id' ? toUserSelect2Options : userSelect2Options);
    }

    function fillUserSelect($el, users, isFrom) {
        $el.empty().append($('<option>', { value: '' }));
        $.each(users || [], function (_, user) {
            $el.append($('<option>', {
                value: user.user_id,
                text: userLabel(user, isFrom)
            }));
        });
        initUserSelect2($el);
    }

    //@mitesh@18092026#TaskTransferSameUser - Hide From User from To User list so both cannot be the same
    function syncToUserExclusion() {
        var fromUserId = String($('#from_user_id').val() || '');
        var $to = $('#to_user_id');
        var toUserId = String($to.val() || '');
        var clearToUser = (fromUserId !== '' && toUserId === fromUserId);

        $to.find('option').each(function () {
            var optionValue = String($(this).attr('value') || '');
            if (optionValue === '') {
                $(this).prop('disabled', false);
                return;
            }
            $(this).prop('disabled', fromUserId !== '' && optionValue === fromUserId);
        });

        if (clearToUser) {
            $to.val('');
        }

        //@mitesh@18092026#TaskTransferSameUser - Re-init Select2 so disabled flags refresh (avoids stale gray options)
        initUserSelect2($to);
        if (clearToUser) {
            $to.trigger('change');
        }
    }

    function resetUserSelects() {
        fillUserSelect($('#from_user_id'), [], true);
        fillUserSelect($('#to_user_id'), [], false);
        syncToUserExclusion();
    }

    function reloadUsersForModule() {
        resetPreview();
        var moduleIds = selectedModuleIds();
        if (!moduleIds.length) {
            resetUserSelects();
            fillFormSelect([]);
            return;
        }

        fillUserSelect($('#from_user_id'), [], true);
        fillUserSelect($('#to_user_id'), [], false);
        fillFormSelect([]);

        $.post(usersUrl, {
            filter_module_id: moduleIds
        }, null, 'json').done(function (res) {
            if (!res || !res.ok) {
                resetUserSelects();
                fillFormSelect([]);
                if (window.Swal) {
                    fireStatusSwal({
                        badge: 'Warning',
                        title: 'Module filter',
                        text: (res && res.message) ? res.message : 'Unable to load users for the selected module.'
                    });
                }
                return;
            }
            fillUserSelect($('#from_user_id'), res.from_users, true);
            fillUserSelect($('#to_user_id'), res.to_users, false);
            syncToUserExclusion();
            fillFormSelect(res.forms);
        }).fail(function () {
            resetUserSelects();
            fillFormSelect([]);
            if (window.Swal) {
                fireStatusSwal({
                    badge: 'Warning',
                    title: 'Module filter',
                    text: 'Unable to load users for the selected module.'
                });
            }
        });
    }

    function statusPopupHtml(options) {
        var badge = options.badge || 'Warning';
        var title = options.title || '';
        var body = options.html
            ? '<div class="sf-status-popup__text">' + options.html + '</div>'
            : '<p class="sf-status-popup__text">' + escapeText(options.text || '') + '</p>';
        return ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon">&#9888;</div>'
            + '  <span class="sf-status-popup__badge">' + escapeText(badge) + '</span>'
            + '  <h3 class="sf-status-popup__title">' + escapeText(title) + '</h3>'
            + body
            + '</div>';
    }

    function fireStatusSwal(options) {
        if (!window.Swal) {
            return null;
        }
        return Swal.fire({
            html: statusPopupHtml(options),
            showCancelButton: !!options.showCancelButton,
            confirmButtonText: options.confirmButtonText || 'OK',
            cancelButtonText: options.cancelButtonText || 'Cancel',
            confirmButtonColor: options.confirmButtonColor || '#2563eb',
            cancelButtonColor: options.cancelButtonColor || '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        });
    }

    function warn(title, text) {
        fireStatusSwal({ badge: 'Warning', title: title, text: text });
    }

    $('#filter_module_id').select2({
        placeholder: 'Select one or more modules',
        allowClear: true,
        width: '100%',
        closeOnSelect: true
    });
    initFormSelect2();
    initUserSelect2($('#from_user_id'));
    initUserSelect2($('#to_user_id'));

    $('#from_user_id, #to_user_id, #filter_form_id').on('change', resetPreview);
    $('#from_user_id').on('change', syncToUserExclusion);
    $('#filter_module_id').on('change', reloadUsersForModule);
    syncToUserExclusion();

    $('#previewTransferBtn').on('click', function () {
        var fromUserId = $('#from_user_id').val();
        var toUserId = $('#to_user_id').val();
        var moduleIds = selectedModuleIds();
        var formIds = selectedFormIds();

        if (!moduleIds.length) {
            warn('Select module', 'Please select at least one module.');
            return;
        }
        if (!fromUserId || !toUserId) {
            warn('Select users', 'Please select both From User and To User.');
            return;
        }
        if (fromUserId === toUserId) {
            warn('Same user', 'From User and To User must be different.');
            return;
        }

        $preview.addClass('is-visible').html('<div class="tt-preview__title">Counting records...</div>');
        $submit.prop('disabled', true);

        $.post(previewUrl, {
            from_user_id: fromUserId,
            to_user_id: toUserId,
            transfer_type: 'ttm_only',
            filter_module_id: moduleIds,
            filter_form_id: formIds
        }, null, 'json').done(function (res) {
            if (!res || !res.ok) {
                previewReady = false;
                $preview.html('<div class="tt-preview__title">' + (res && res.message ? res.message : 'Unable to count records.') + '</div>');
                return;
            }

            var b = res.breakdown || {};
            var html = '';
            html += '<div class="tt-preview__title">Records that will be transferred</div>';
            html += '<p class="tt-preview__modules">Module <strong>' + escapeText(res.module_name || selectedModuleLabel()) + '</strong>. From <strong>' + escapeText(res.from_user_name || selectedText($('#from_user_id'))) + '</strong> to <strong>' + escapeText(res.to_user_name || selectedText($('#to_user_id'))) + '</strong>' + (res.form_name ? '. Forms <strong>' + escapeText(res.form_name) + '</strong>' : '') + '</p>';
            html += '<p class="tt-preview__hint">Click a card with records to see form ID, form name, section, assigned date, and status.</p>';
            html += '<div class="tt-preview__grid">';
            html += breakdownItem('NC tasks', b.nc || 0, 'nc');
            html += breakdownItem('Sub-form NC', b.sub_nc || 0, 'sub_nc');
            html += breakdownItem('Secondary / if-block', b.secondary_ifblock || 0, 'secondary_ifblock');
            html += breakdownItem('Form / section assignments', (b.form_assigned_users || 0) + (b.sub_form_assigned_users || 0) + (b.section_users || 0), 'form_section_assignments');
            html += breakdownItem('Audit / NC approvers', (b.form_approver_users || 0) + (b.form_nc_approvers || 0) + (b.nc_approval_answers || 0) + (b.sequence_approvers || 0) + (b.audit_approvers || 0) + (b.audit_approver_list || 0), 'audit_nc_approvers');
            html += breakdownItem('NC Assign areas', b.nc_assign_areas || 0, 'nc_assign_areas');
            if (res.include_activities) {
                html += breakdownItem('Activities', b.activities || 0, 'activities');
            }
            html += '</div>';
            if (res.modules && res.modules.length > 1) {
                html += '<p class="tt-preview__modules" style="margin-top:12px;">';
                $.each(res.modules, function (_, row) {
                    html += escapeText(row.module_name) + ': ' + (row.total_count || 0) + ' record(s). ';
                });
                html += '</p>';
            }
            html += '<div class="tt-preview__total">Total records: ' + (res.total_count || 0) + '</div>';
            html += '<div id="transferRecordDetails" class="tt-details" aria-live="polite"></div>';
            destroyPreviewInfoPopovers();
            $preview.html(html);
            initPreviewInfoPopovers();
            //@mitesh@28092026#TaskTransferEmptyDisable - Enable Transfer only when preview has records
            var totalCount = parseInt(res.total_count, 10) || 0;
            previewReady = totalCount > 0;
            $submit.prop('disabled', totalCount < 1);
        }).fail(function () {
            previewReady = false;
            $preview.html('<div class="tt-preview__title">Unable to count records. Please try again.</div>');
        });
    });

    function cellValue(value) {
        return escapeText(value ? value : '-');
    }

    function renderRecordDetails(res) {
        var $box = $('#transferRecordDetails');
        if (!$box.length) {
            return;
        }
        if (!res || !res.ok) {
            $box.addClass('is-visible').html('<div class="tt-details__title">' + escapeText((res && res.message) ? res.message : 'Unable to load records.') + '</div>');
            return;
        }

        var columns = res.columns || {};
        var rows = res.rows || [];
        var html = '<div class="tt-details__title">' + escapeText(res.title || 'Records') + ' (' + (res.count || rows.length) + ')</div>';
        if (res.hint) {
            html += '<p class="tt-preview__hint">' + escapeText(res.hint) + '</p>';
        }
        if (!rows.length) {
            $box.addClass('is-visible').html(html + '<p class="tt-preview__hint">No records found for this card.</p>');
            return;
        }
        if (res.truncated) {
            html += '<p class="tt-preview__hint">Showing the first ' + rows.length + ' records.</p>';
        }
        html += '<input type="text" class="tt-details__search" placeholder="Search form name, form ID, or Audit ID (TTM #)..." />';
        html += '<div class="tt-details__wrap"><table class="tt-details__table"><thead><tr>';
        $.each(columns, function (key, label) {
            html += '<th>' + escapeText(label) + '</th>';
        });
        html += '</tr></thead><tbody>';
        $.each(rows, function (_, row) {
            html += '<tr>';
            $.each(columns, function (key) {
                html += '<td>' + cellValue(row[key]) + '</td>';
            });
            html += '</tr>';
        });
        html += '</tbody></table></div>';
        $box.addClass('is-visible').html(html);
        $box.find('.tt-details__search').on('keyup', function () {
            var q = $.trim($(this).val()).toLowerCase();
            $box.find('.tt-details__table tbody tr').each(function () {
                var text = $(this).text().toLowerCase();
                $(this).toggle(q === '' || text.indexOf(q) !== -1);
            });
        });
    }

    $preview.on('click', '.tt-preview__item.is-clickable', function (e) {
        if ($(e.target).closest('.tt-info').length) {
            return;
        }
        var groupKey = $(this).data('group');
        var $box = $('#transferRecordDetails');
        $preview.find('.tt-preview__item').removeClass('is-active');
        $(this).addClass('is-active');
        $box.addClass('is-visible').html('<div class="tt-details__title">Loading records...</div>');

        $.post(detailsUrl, {
            from_user_id: $('#from_user_id').val(),
            transfer_type: 'ttm_only',
            filter_module_id: selectedModuleIds(),
            filter_form_id: selectedFormIds(),
            record_group: groupKey
        }, null, 'json').done(renderRecordDetails).fail(function () {
            renderRecordDetails({ ok: false, message: 'Unable to load records. Please try again.' });
        });
    });

    $('#taskTransferForm').on('submit', function (e) {
        if (!previewReady) {
            e.preventDefault();
            return;
        }
        e.preventDefault();
        var form = this;
        var totalText = $.trim($preview.find('.tt-preview__total').text()) || 'the selected records';
        var moduleLabel = selectedModuleLabel();
        var formLabelText = selectedFormLabel();
        var fromUserLabel = selectedText($('#from_user_id')) || 'the selected from user';
        var toUserLabel = selectedText($('#to_user_id')) || 'the selected to user';
        var confirmHtml = '<p>This will move pending TTM assignments in <strong>' + escapeText(moduleLabel) + '</strong>' + (formLabelText ? ' for <strong>' + escapeText(formLabelText) + '</strong>' : '') + ' from <strong>' + escapeText(fromUserLabel) + '</strong> to <strong>' + escapeText(toUserLabel) + '</strong>. Each module uses the same assignment rules.</p><p style="margin-top:10px;font-weight:700;">' + escapeText(totalText) + '</p>';
        if (!window.Swal) {
            if (window.confirm('Transfer ' + totalText + ' in ' + moduleLabel + (formLabelText ? ' for ' + formLabelText : '') + ' from ' + fromUserLabel + ' to ' + toUserLabel + '?')) {
                previewReady = false;
                form.submit();
            }
            return;
        }
        fireStatusSwal({
            badge: 'Confirm',
            title: 'Confirm transfer',
            html: confirmHtml,
            showCancelButton: true,
            confirmButtonText: 'Transfer now',
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#64748b'
        }).then(function (result) {
            if (result.isConfirmed) {
                previewReady = false;
                form.submit();
            }
        });
    });
})(jQuery);
</script>
