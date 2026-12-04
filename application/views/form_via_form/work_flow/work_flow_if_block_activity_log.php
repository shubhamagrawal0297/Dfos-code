<?php
$this->load->view("layout/header");
$workflowId = (int) $fvf_main_form_id;
$connectorId = (int) $connector_id;
$backUrl = site_url('admin/formviaform/workflow/ifblock/list/' . $workflowId . '?' . http_build_query(array(
    'iconclick' => 'ifblock',
    'connector_id' => $connectorId,
)));
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style type="text/css">
    .sf-flow-page .sf-list-page-table-card.m-portlet {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
    .sf-flow-page .sf-list-page-table-card > .m-portlet__body {
        padding: 0;
        background: transparent;
    }
    .sf-flow-page #ifb_activity_log_table > tbody > tr > td {
        vertical-align: top;
    }
    .ifb-log-card {
        min-width: 280px;
    }
    .ifb-log-meta {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 8px 22px;
        margin-bottom: 8px;
        font-size: 13px;
        color: #1e293b;
        white-space: nowrap;
    }
    .ifb-log-meta b {
        color: #64748b;
        font-weight: 600;
        margin-right: 4px;
    }
    .sf-flow-page table.dataTable .ifb-log-mini {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        background: #fff;
    }
    .sf-flow-page table.dataTable .ifb-log-mini thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        text-align: left;
        padding: 6px 8px !important;
        border: 1px solid #e2e8f0 !important;
    }
    .sf-flow-page table.dataTable .ifb-log-mini tbody td {
        padding: 6px 8px !important;
        border: 1px solid #e2e8f0 !important;
        vertical-align: top;
        word-break: break-word;
        background: #fff !important;
    }
    .ifb-log-raw {
        white-space: pre-wrap;
        word-break: break-word;
        max-width: 720px;
    }
    .sf-flow-page .ifb-log-empty {
        margin: 0;
        padding: 28px 20px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #fff;
        color: #64748b;
    }
    .sf-flow-page #ifb_activity_log_table_wrapper .sf-flow-table-main > .d-flex {
        justify-content: flex-start;
    }
    .sf-flow-page #ifb_activity_log_table_wrapper .dataTables_filter {
        float: none;
        margin-left: 0;
        text-align: left;
    }
    .sf-flow-page #ifb_activity_log_table_filter input[type="search"] {
        background-color: #fff !important;
        background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
        background-repeat: no-repeat !important;
        background-position: 16px center !important;
        background-size: 16px 16px !important;
    }
</style>
<div class="m-content sf-flow-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-list-page-header-card">
        <div class="m-portlet__head sf-list-page-head">
            <div class="m-portlet__head-caption sf-list-page-head__inner">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text sf-page-head">
                        <span class="sf-page-head__icon">
                            <img src="<?= site_url(); ?>assets/image_used/document-text.svg" alt="">
                        </span>
                        <span class="sf-page-head__text">IF Block Condition Activity Log</span>
                    </h3>
                </div>
                <a href="<?= htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-white sf-page-back-btn">
                    <i class="la la-angle-left sf-page-back-btn__icon" aria-hidden="true"></i>
                    Back
                </a>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile rounded-12 sf-list-page-table-card">
        <div class="m-portlet__body sf-flow-table-area">
            <?php if (empty($rows)) { ?>
                <p class="ifb-log-empty">No activity log for this IF block.</p>
            <?php } else { ?>
                <table id="ifb_activity_log_table" class="table table-bordered ifb-log-table" style="width:100%">
                    <thead>
                        <tr>
                            <th>Datetime</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row) {
                            $detail = $row['detail'];
                            $showOperatorColumn = false;
                            foreach ($detail['conditions'] as $condition) {
                                if ($condition['operator'] !== '') {
                                    $showOperatorColumn = true;
                                    break;
                                }
                            }
                        ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $row['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars((string) $row['user_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars((string) $row['action'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <!-- ##Nilesh@27112026##- - Readable IF block condition detail -->
                                    <div class="ifb-log-card">
                                        <?php if ((int) $detail['unique_id'] > 0 || $detail['operator'] !== '' || $detail['users'] !== '') { ?>
                                            <div class="ifb-log-meta">
                                                <?php if ((int) $detail['unique_id'] > 0) { ?>
                                                    <span><b>Unique Id</b><?= (int) $detail['unique_id']; ?></span>
                                                <?php } ?>
                                                <?php if ($detail['operator'] !== '') { ?>
                                                    <span><b>Operator</b><?= htmlspecialchars((string) $detail['operator'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                <?php } ?>
                                                <?php if ($detail['users'] !== '') { ?>
                                                    <span><b>Users</b><?= htmlspecialchars((string) $detail['users'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($detail['conditions'])) { ?>
                                            <table class="ifb-log-mini">
                                                <thead>
                                                    <tr>
                                                        <th>Question</th>
                                                        <th>Answer</th>
                                                        <?php if ($showOperatorColumn) { ?>
                                                            <th>Operator</th>
                                                        <?php } ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($detail['conditions'] as $condition) { ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars((string) $condition['question'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                            <td><?= htmlspecialchars((string) $condition['answer'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                            <?php if ($showOperatorColumn) { ?>
                                                                <td><?= htmlspecialchars((string) $condition['operator'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                            <?php } ?>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        <?php } ?>
                                        <?php if ($detail['raw'] !== '') { ?>
                                            <div class="ifb-log-raw"><?= htmlspecialchars((string) $detail['raw'], ENT_QUOTES, 'UTF-8'); ?></div>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script src="<?= site_url(); ?>assets/js/if_block_activity_log_table.js?v=20261127c"></script>
