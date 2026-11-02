<?php
$this->load->view('layout/header');
$details = isset($details) && is_array($details) ? $details : array();
$columns = isset($details['columns']) && is_array($details['columns']) ? $details['columns'] : array();
$rows = isset($details['rows']) && is_array($details['rows']) ? $details['rows'] : array();
$tableName = isset($details['table']) ? $details['table'] : '';
$refLabel = isset($details['label']) ? $details['label'] : 'Record';
$refId = isset($details['id']) ? (int) $details['id'] : 0;
$rowCount = count($rows);
$lookupAuditIds = isset($lookup_audit_ids) && is_array($lookup_audit_ids) ? $lookup_audit_ids : array();
$missingAuditIds = isset($missing_audit_ids) && is_array($missing_audit_ids) ? $missing_audit_ids : array();
$isAuditLookup = !empty($lookupAuditIds);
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
    .fvf-details-back {
        flex-shrink: 0;
        text-decoration: none !important;
    }
    .fvf-details-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 20px;
        width: 100%;
    }
    .fvf-details-meta-item {
        min-width: 140px;
    }
    .fvf-details-meta-item__label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 2px;
    }
    .fvf-details-meta-item__value {
        font-size: 13px;
        color: #1e293b;
        font-weight: 600;
    }
    .fvf-details-meta-item--wide {
        flex: 1 1 100%;
        min-width: 0;
    }
    .fvf-details-meta-item__value--wrap {
        font-weight: 500;
        word-break: break-word;
    }
    .fvf-details-empty {
        padding: 32px 20px;
        text-align: center;
        color: #64748b;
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
                <a href="<?= site_url('admin/settings/manage-fvf-combined'); ?>" class="sf-action-btn fvf-details-back">
                    <span>Back</span>
                </a>
            </div>
        </div>
    </div>

    <div class="sf-flow-toolbar">
        <div class="sf-flow-toolbar__card">
            <div class="sf-flow-toolbar__top sf-flow-toolbar__content">
                <div class="fvf-details-meta-row">
                    <?php if ($isAuditLookup) : ?>
                        <div class="fvf-details-meta-item">
                            <span class="fvf-details-meta-item__label">Table</span>
                            <span class="fvf-details-meta-item__value"><?= htmlspecialchars($tableName, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="fvf-details-meta-item">
                            <span class="fvf-details-meta-item__label">Audit IDs</span>
                            <span class="fvf-details-meta-item__value"><?= count($lookupAuditIds); ?></span>
                        </div>
                        <div class="fvf-details-meta-item">
                            <span class="fvf-details-meta-item__label">Rows</span>
                            <span class="fvf-details-meta-item__value"><?= (int) $rowCount; ?></span>
                        </div>
                        <div class="fvf-details-meta-item fvf-details-meta-item--wide">
                            <span class="fvf-details-meta-item__label">Entered audit IDs</span>
                            <span class="fvf-details-meta-item__value fvf-details-meta-item__value--wrap"><?= htmlspecialchars(implode(', ', $lookupAuditIds), ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <?php if (!empty($missingAuditIds)) : ?>
                            <div class="fvf-details-meta-item fvf-details-meta-item--wide">
                                <span class="fvf-details-meta-item__label">No rows found for</span>
                                <span class="fvf-details-meta-item__value fvf-details-meta-item__value--wrap"><?= htmlspecialchars(implode(', ', $missingAuditIds), ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        <?php endif; ?>
                    <?php else : ?>
                        <div class="fvf-details-meta-item">
                            <span class="fvf-details-meta-item__label">Job ID</span>
                            <span class="fvf-details-meta-item__value">#<?= (int) $job->id; ?></span>
                        </div>
                        <div class="fvf-details-meta-item">
                            <span class="fvf-details-meta-item__label">Job type</span>
                            <span class="fvf-details-meta-item__value"><?= htmlspecialchars($job_type_label, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="fvf-details-meta-item">
                            <span class="fvf-details-meta-item__label">Table</span>
                            <span class="fvf-details-meta-item__value"><?= htmlspecialchars($tableName, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="fvf-details-meta-item">
                            <span class="fvf-details-meta-item__label"><?= htmlspecialchars($refLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="fvf-details-meta-item__value">#<?= $refId; ?></span>
                        </div>
                        <div class="fvf-details-meta-item">
                            <span class="fvf-details-meta-item__label">Rows</span>
                            <span class="fvf-details-meta-item__value"><?= (int) $rowCount; ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile rounded-12">
                <div class="m-portlet__body sf-flow-table-area" id="sf_flow_table_container">
                    <?php if (empty($columns)) : ?>
                        <div class="fvf-details-empty">No table columns found.</div>
                    <?php else : ?>
                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <?php foreach ($columns as $column) : ?>
                                        <th><?= htmlspecialchars($column, ENT_QUOTES, 'UTF-8'); ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rows)) : ?>
                                    <tr>
                                        <td colspan="<?= count($columns); ?>" class="fvf-details-empty">No rows found in <?= htmlspecialchars($tableName, ENT_QUOTES, 'UTF-8'); ?>.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($rows as $row) : ?>
                                        <tr>
                                            <?php foreach ($columns as $column) : ?>
                                                <?php
                                                $cell = array_key_exists($column, $row) ? $row[$column] : null;
                                                $cellText = ($cell === null) ? '' : (string) $cell;
                                                ?>
                                                <td><?= htmlspecialchars($cellText, ENT_QUOTES, 'UTF-8'); ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/newDesignJsCss'); ?>
<?php $this->load->view('layout/DatatableJsCss'); ?>

<?php if (!empty($columns) && !empty($rows)) : ?>
<script>
(function() {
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

    $('#sample_1').DataTable({
        order: [],
        ordering: false,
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
        initComplete: function() {
            var $searchInput = $('#sample_1_filter input[type="search"]');
            $('#sample_1_filter img').remove();
            $searchInput.attr('placeholder', 'Search');
            wrapSfDataTableFooter('#sample_1');
        },
        drawCallback: function() {
            wrapSfDataTableFooter('#sample_1');
        }
    });
})();
</script>
<?php endif; ?>
