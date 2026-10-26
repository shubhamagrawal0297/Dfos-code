<?php
$this->load->view('layout/header');
$companyId = (int) $company_id;
$deletedAt = '0000-00-00 00:00:00';
$panels = array(
    array(
        'key' => 'modules',
        'title' => 'Module assignment',
        'query_label' => 'Module query',
        'fetch_label' => 'Fetch Modules',
        'selected_label' => 'Selected Modules',
        'assign_label' => 'Assign Modules',
        'placeholder' => 'SELECT module_id FROM modules WHERE ...',
        'example' => "SELECT module_id FROM modules WHERE company_id = {$companyId} AND deleted_at = '{$deletedAt}' AND module_name LIKE '%audit%'",
        'note' => 'Only one SELECT is allowed. Put module_id in the first column, one ID per row. UPDATE, DELETE, INSERT, and any other statement is rejected. A module ID that is already on the user is not added again. A blank module list means that user can open every module; assigning modules limits the user to the modules on the list.',
        'confirm' => 'The selected modules will be assigned to the selected users. Module IDs that are already assigned will be skipped. Users with a blank module list can currently open every module; assigning modules will limit them to the modules on their list. Do you want to continue?',
    ),
    array(
        'key' => 'forms',
        'title' => 'Form assignment',
        'query_label' => 'Form query',
        'fetch_label' => 'Fetch Forms',
        'selected_label' => 'Selected Forms',
        'assign_label' => 'Assign Forms',
        'placeholder' => 'SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE ...',
        'example' => "SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = {$companyId} AND deleted_at = '{$deletedAt}' AND fvf_main_form_name LIKE '%check%'",
        'note' => 'Only one SELECT is allowed. Put fvf_main_form_id in the first column, one ID per row. UPDATE, DELETE, INSERT, and any other statement is rejected. A user who is already listed on a form is not added again. A form with no assigned users is open to everyone who can open it; adding users limits that form to the people on the list.',
        'confirm' => 'The selected users will be added to each selected form. Users already listed on a form will be skipped. A form with no assigned users is currently open to everyone who can open it; adding users will limit that form to the people on the list. Do you want to continue?',
    ),
    array(
        'key' => 'sections',
        'title' => 'Section assignment',
        'query_label' => 'Section query',
        'fetch_label' => 'Fetch Sections',
        'selected_label' => 'Selected Sections',
        'assign_label' => 'Assign Sections',
        'placeholder' => 'SELECT s.fvf_section_id FROM form_via_form_main_sections s WHERE ...',
        'example' => "SELECT s.fvf_section_id FROM form_via_form_main_sections s INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = s.fvf_main_form_id WHERE f.company_id = {$companyId} AND s.deleted_at = '{$deletedAt}' AND f.deleted_at = '{$deletedAt}' AND s.fvf_section_name LIKE '%section%'",
        'note' => 'Only one SELECT is allowed. Put fvf_section_id in the first column, one ID per row. UPDATE, DELETE, INSERT, and any other statement is rejected. A user who is already listed on a section is not added again. A section with no assigned users is open to everyone who can open it; adding users limits that section to the people on the list.',
        'confirm' => 'The selected users will be added to each selected section. Users already listed on a section will be skipped. A section with no assigned users is currently open to everyone who can open it; adding users will limit that section to the people on the list. Do you want to continue?',
    ),
);
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style>
    .bulk-assignment-page .bulk-card {
        margin-bottom: 16px;
    }
    .bulk-assignment-page .bulk-card > .m-portlet__body {
        padding-left: 0;
        padding-right: 0;
    }
    .bulk-assignment-page .bulk-section-title {
        margin: 0 0 14px;
        padding: 0;
        text-align: left;
        font-size: 16px;
        font-weight: 600;
        color: #3f4254;
    }
    .bulk-assignment-page .bulk-card label {
        display: block;
        width: 100%;
        margin-left: 0;
        padding-left: 0;
        text-align: left;
    }
    .bulk-assignment-page .bulk-help,
    .bulk-assignment-page .bulk-example {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
    }
    .bulk-assignment-page .bulk-example code {
        display: block;
        margin-top: 4px;
        padding: 8px 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #334155;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .bulk-assignment-page .bulk-query-row {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }
    .bulk-assignment-page .bulk-query-row textarea {
        flex: 1;
        min-height: 96px;
        font-family: Consolas, Monaco, monospace;
        font-size: 13px;
    }
    .bulk-assignment-page .bulk-query-row .sf-action-btn {
        margin: 0 !important;
        flex: 0 0 auto;
    }
    .bulk-assignment-page textarea[readonly] {
        background: #f8fafc;
        min-height: 72px;
    }
    .bulk-assignment-page .bulk-status {
        min-height: 18px;
        margin: 10px 0 0;
        font-size: 13px;
    }
    .bulk-assignment-page .bulk-status.is-ok { color: #166534; }
    .bulk-assignment-page .bulk-status.is-error { color: #991b1b; }
    .bulk-assignment-page .select2-container { width: 100% !important; }
    @media (max-width: 768px) {
        .bulk-assignment-page .bulk-query-row { flex-direction: column; }
        .bulk-assignment-page .bulk-query-row .sf-action-btn { width: 100%; }
    }
</style>

<div class="m-content sf-flow-page bulk-assignment-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-list-page-header-card">
        <div class="m-portlet__head sf-list-page-head">
            <div class="m-portlet__head-caption sf-list-page-head__inner">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text sf-page-head">
                        <span class="sf-page-head__icon">
                            <img src="<?= site_url(); ?>assets/image_used/multi_users.svg" alt="">
                        </span>
                        <span class="sf-page-head__text">Bulk Assignment</span>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="m-portlet bulk-card">
        <div class="m-portlet__body">
            <p class="bulk-help" style="margin-top:0;">Select the users first. The same users are used for module, form, and section assignment. Only active users in this company are listed. You can select up to 500 users at a time.</p>
            <div class="form-group" style="margin-bottom:0;">
                <label for="bulk_user_ids">Users</label>
                <select id="bulk_user_ids" multiple="multiple">
                    <?php foreach ($users as $user) : ?>
                        <option value="<?= (int) $user['id']; ?>"><?= htmlspecialchars($user['label'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <?php foreach ($panels as $panel) : ?>
        <div class="m-portlet bulk-card">
            <div class="m-portlet__body">
                <h3 class="bulk-section-title"><?= htmlspecialchars($panel['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <label for="<?= $panel['key']; ?>_query"><?= htmlspecialchars($panel['query_label'], ENT_QUOTES, 'UTF-8'); ?></label>
                <div class="bulk-query-row">
                    <textarea id="<?= $panel['key']; ?>_query" class="form-control" spellcheck="false" placeholder="<?= htmlspecialchars($panel['placeholder'], ENT_QUOTES, 'UTF-8'); ?>"></textarea>
                    <button type="button" class="sf-action-btn bulk-fetch" data-target="<?= $panel['key']; ?>"><?= htmlspecialchars($panel['fetch_label'], ENT_QUOTES, 'UTF-8'); ?></button>
                </div>
                <p class="bulk-help"><?= htmlspecialchars($panel['note'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="bulk-example">Example<button type="button" class="btn btn-link btn-sm bulk-use-example" data-target="<?= $panel['key']; ?>">Use this query</button>
                    <code><?= htmlspecialchars($panel['example'], ENT_QUOTES, 'UTF-8'); ?></code>
                </p>
                <div class="form-group" style="margin-top:14px;">
                    <label for="<?= $panel['key']; ?>_ids"><?= htmlspecialchars($panel['selected_label'], ENT_QUOTES, 'UTF-8'); ?></label>
                    <textarea id="<?= $panel['key']; ?>_ids" class="form-control" readonly="readonly" placeholder="IDs from the SELECT query appear here"></textarea>
                </div>
                <button type="button" class="sf-action-btn bulk-assign" data-target="<?= $panel['key']; ?>" data-confirm="<?= htmlspecialchars($panel['confirm'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($panel['assign_label'], ENT_QUOTES, 'UTF-8'); ?></button>
                <p class="bulk-status" id="<?= $panel['key']; ?>_status"></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php $this->load->view('layout/footer'); ?>
<script>
(function() {
    var fetchUrl = '<?= site_url('admin/settings/bulk-assignment/fetch'); ?>';
    var assignUrl = '<?= site_url('admin/settings/bulk-assignment/assign'); ?>';

    $('#bulk_user_ids').select2({
        placeholder: 'Select users',
        width: '100%',
        closeOnSelect: false
    });

    $('.bulk-use-example').on('click', function() {
        var target = $(this).data('target');
        var example = $(this).closest('.bulk-example').find('code').text();
        $('#' + target + '_query').val(example).trigger('focus');
    });

    $('.bulk-fetch').on('click', function() {
        fetchIds($(this));
    });

    $('.bulk-assign').on('click', function() {
        confirmAssign($(this));
    });

    function fetchIds($button) {
        var target = $button.data('target');
        var query = $.trim($('#' + target + '_query').val());
        if (!query) {
            notify(target, false, 'Write a SELECT query first.', 'Query required');
            return;
        }
        setBusy($button, true);
        $.ajax({
            type: 'POST',
            url: fetchUrl,
            dataType: 'json',
            data: { target: target, query: query }
        }).done(function(response) {
            var ok = !!(response && response.success);
            $('#' + target + '_ids').val(ok && response.ids ? response.ids : '');
            notify(target, ok, response && response.message ? response.message : 'The query could not be run.', ok ? 'IDs ready' : 'Query not used');
        }).fail(function() {
            $('#' + target + '_ids').val('');
            notify(target, false, 'The query could not be run.', 'Query not used');
        }).always(function() {
            setBusy($button, false);
        });
    }

    function confirmAssign($button) {
        var target = $button.data('target');
        var userIds = $('#bulk_user_ids').val() || [];
        var ids = $.trim($('#' + target + '_ids').val());
        if (!userIds.length) {
            notify(target, false, 'Select at least one user.', 'Select users');
            return;
        }
        if (!ids) {
            notify(target, false, 'Fetch IDs and review them before assigning.', 'Fetch IDs first');
            return;
        }
        setBusy($button, true);
        Swal.fire({
            title: 'Confirm assignment',
            text: $button.data('confirm'),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, assign',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1E6BAD',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusCancel: true
        }).then(function(result) {
            if (!result.value) {
                setBusy($button, false);
                return;
            }
            postAssign($button, target, userIds, ids);
        });
    }

    function postAssign($button, target, userIds, ids) {
        setBusy($button, true);
        $.ajax({
            type: 'POST',
            url: assignUrl,
            dataType: 'json',
            data: { target: target, user_ids: userIds, ids: ids }
        }).done(function(response) {
            var ok = !!(response && response.success);
            notify(target, ok, response && response.message ? response.message : 'The assignment could not be saved.', ok ? 'Assignment complete' : 'Assignment not saved');
        }).fail(function() {
            notify(target, false, 'The assignment could not be saved.', 'Assignment not saved');
        }).always(function() {
            setBusy($button, false);
        });
    }

    function notify(target, ok, message, title) {
        var $status = $('#' + target + '_status');
        $status.text(message).toggleClass('is-ok', ok).toggleClass('is-error', !ok);
        Swal.fire({
            icon: ok ? 'success' : 'error',
            title: title || (ok ? 'Completed' : 'Please review'),
            text: message,
            confirmButtonColor: '#1E6BAD'
        });
    }

    function setBusy($button, busy) {
        if (busy) {
            if (!$button.data('label')) {
                $button.data('label', $button.text());
            }
            $button.prop('disabled', true).text('Please wait...');
            return;
        }
        $button.prop('disabled', false).text($button.data('label'));
        $button.removeData('label');
    }
})();
</script>
