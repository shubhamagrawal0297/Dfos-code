<?php
// @maulik@11092024##botapinewmenu
$nameLabel = "BOT";
if (!function_exists('formatBotApiDateTime')) {
    function formatBotApiDateTime($datetime)
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
            return '';
        }

        return date('d M, Y', strtotime($datetime)) . ' | ' . date('h:i A', strtotime($datetime));
    }
}

if (!function_exists('botCanDeploy')) {
    function botCanDeploy($runStatus)
    {
        $status = (int) $runStatus;
        return $status === 0 || $status === 5;
    }
}

if (!function_exists('botIsLive')) {
    function botIsLive($runStatus)
    {
        $status = (int) $runStatus;
        return $status === 2 || $status === 3 || $status === 4;
    }
}

if (!function_exists('botIsActive')) {
    function botIsActive($runStatus)
    {
        return (int) $runStatus === 2;
    }
}

if (!function_exists('botRunDropdownActions')) {
    function botRunDropdownActions($runStatus)
    {
        if (!botIsLive($runStatus)) {
            return [];
        }

        return [
            [
                'title' => 'Activate',
                'class' => 'play_dag changeBotState',
                'icon' => 'play_icon.svg',
                'target' => '2',
            ],
            [
                'title' => 'Pause',
                'class' => 'pause_dag changeBotState',
                'icon' => 'pause_icon.svg',
                'target' => '3',
            ],
        ];
    }
}

if (!function_exists('botRunStatusBadge')) {
    function botRunStatusBadge($runStatus)
    {
        $status = (int) $runStatus;
        if ($status === 2) {
            return ['label' => 'Active', 'class' => 'bot-run-status bot-run-status--running'];
        }
        if ($status === 3 || $status === 4) {
            return ['label' => 'Paused', 'class' => 'bot-run-status bot-run-status--paused'];
        }
        if ($status === 5) {
            return ['label' => 'Failed', 'class' => 'bot-run-status bot-run-status--failed'];
        }

        return null;
    }
}

if (!function_exists('botFileDisplayName')) {
    function botFileDisplayName($fileName)
    {
        $base = preg_replace('/\.txt$/i', '', (string) $fileName);
        $stem = preg_replace('/\d{8}_\d{6}(_\d+)?$/', '', (string) $base);
        if ($stem === '') {
            return $base;
        }

        return $stem;
    }
}

if (!function_exists('botTypeBadge')) {
    function botTypeBadge($botType)
    {
        $label = trim((string) $botType);
        if ($label === '') {
            return array('label' => '—', 'class' => 'bot-type-pill bot-type-pill--empty');
        }

        $map = array(
            'on submission' => 'submission',
            'auto run' => 'autorun',
            'ems' => 'ems',
            'machine offline alert' => 'offline',
            'iot' => 'iot',
            'process' => 'process',
        );
        $key = strtolower($label);
        $slug = isset($map[$key]) ? $map[$key] : 'other';

        return array('label' => $label, 'class' => 'bot-type-pill bot-type-pill--' . $slug);
    }
}
?>
<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<link rel="stylesheet" type="text/css" href="<?= site_url('assets/css/builder-page.css'); ?>?v=20261120rows">
<style>
    .dt-buttons {
        right: 0px !important;
    }
    #sample_1 th:nth-child(1),
    #sample_1 td:nth-child(1) {
        width: 52px;
        min-width: 52px;
        max-width: 64px;
    }
    #sample_1 th.bot-name-cell,
    #sample_1 td.bot-name-cell {
        width: 140px;
        min-width: 140px;
        max-width: 140px;
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    #sample_1 th.bot-desc-cell,
    #sample_1 td.bot-desc-cell {
        min-width: 220px;
        max-width: 320px;
        white-space: normal !important;
        vertical-align: top;
    }
    #sample_1 th.bot-desc-cell,
    #sample_1 th.bot-created-cell,
    #sample_1 th.bot-updated-cell {
        white-space: nowrap !important;
        word-break: normal;
    }
    #sample_1 .bot-desc__text {
        margin: 0;
        text-align: justify;
        text-justify: inter-word;
        line-height: 1.4;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        word-break: break-word;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        overflow: hidden;
    }
    #sample_1 .bot-desc.is-open .bot-desc__text {
        display: block;
        -webkit-line-clamp: unset;
        overflow: visible;
    }
    #sample_1 .bot-desc__more {
        display: none;
        margin-top: 4px;
        padding: 0;
        border: none;
        background: none;
        color: #5570F1;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        cursor: pointer;
    }
    #sample_1 .bot-desc.is-overflow .bot-desc__more,
    #sample_1 .bot-desc.is-open .bot-desc__more {
        display: inline-block;
    }

    #sample_1 th:nth-child(4) {
        min-width: 100px;
    }

    #sample_1 th:nth-child(5) {
        min-width: 100px;
    }

    .buttons-excel {
        margin-left: 10px;
    }

    #sample_1 th {
        text-transform: uppercase;
    }

    .control_icons {
        cursor: pointer;
    }

    #sample_1 thead tr th {
        background-color: #ffffff;
        color: #575962;
    }

    #sample_1_wrapper {
        width: 100%;
        overflow-x: auto;
    }
    .data-api-list-card .m-portlet__body {
        min-height: 240px;
    }
    .data-api-list-card:not(.is-table-ready) .m-portlet__body {
        visibility: hidden;
    }
    .data-api-list-card.is-table-ready .m-portlet__body {
        visibility: visible;
    }
    #sample_1 td.dag-perf-cell {
        min-width: 150px;
        white-space: nowrap;
        cursor: pointer;
    }
    #sample_1 td.dag-perf-cell .dag-perf {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 4px 10px;
        border-radius: 8px;
        border: 1px solid #E8EAEF;
        background: #fff;
    }
    #sample_1 td.dag-perf-cell .dag-perf__sep {
        padding: 0 4px;
    }
    #sample_1 td.dag-perf-cell:hover .dag-perf {
        border-color: #C9D0F8;
        background: #F4F6FF;
    }
    #sample_1 th:nth-child(1) { text-align: center; }
    #sample_1 td:nth-child(1),
    #sample_1 th:nth-child(1) {
        width: 52px;
        min-width: 52px;
        max-width: 64px;
        text-align: center;
    }
    .gray-color { width: 90px !important;}
    .bot-run-status {
        display: inline-block;
        border: none;
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        cursor: default;
    }
    .bot-run-status--running {
        color: #15803D;
        background-color: #DCFCE7;
    }
    .bot-run-status--paused {
        color: #C2410C;
        background-color: #FFEDD5;
    }
    .bot-run-status--failed {
        color: #B91C1C;
        background-color: #FEE2E2;
    }
    .bot-type-pill {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }
    .bot-type-pill--submission { color: #1D4ED8; background: #DBEAFE; }
    .bot-type-pill--autorun { color: #6D28D9; background: #EDE9FE; }
    .bot-type-pill--ems { color: #0F766E; background: #CCFBF1; }
    .bot-type-pill--offline { color: #C2410C; background: #FFEDD5; }
    .bot-type-pill--iot { color: #0369A1; background: #E0F2FE; }
    .bot-type-pill--process { color: #3730A3; background: #E0E7FF; }
    .bot-type-pill--empty,
    .bot-type-pill--other { color: #45464E; background: #F3F4F6; }
    .dfos-bot-modal .bot-edit-dialog {
        width: 92vw !important;
        max-width: 560px !important;
        margin: 1.25rem auto;
    }
    .dfos-bot-modal .bot-edit-body {
        padding: 8px 28px 24px;
    }
    .dfos-bot-modal .bot-edit-body .form-group {
        margin-bottom: 16px;
    }
    .dfos-bot-modal .bot-edit-body .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #45464E;
    }
    .dfos-bot-modal .bot-edit-note {
        margin: 0 0 8px;
        font-size: 12px;
        color: #8B8D97;
    }
    .dfos-bot-modal .bot-edit-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 8px;
    }
    .dfos-bot-modal .select2-container {
        width: 100% !important;
    }
    .bot-deploy-refresh {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: #EEF2FF;
        color: #5570F1;
        cursor: pointer;
    }
    .bot-deploy-refresh svg {
        width: 16px;
        height: 16px;
        animation: bot-refresh-spin 0.9s linear infinite;
    }
    .bot-deploy-refresh:disabled {
        cursor: wait;
        opacity: 0.85;
    }
    @keyframes bot-refresh-spin {
        to { transform: rotate(360deg); }
    }

    /* #sample_1.dataTable tbody td {
        word-wrap: break-word;
    } */
    /* @maulik@25102024 ## password masking */
    .input-group-addon a,
    a:hover {
        color: #565252;
    }

    .input-group .input-group-addon {
        background-color: #d5d6d9;
    }
    table.dataTable.no-footer { border-bottom: none !important;}
    #editor {
        width: 100%;
        height: 900px;
        font-size: 14px;
    }
    #version_comment.is-invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12);
    }
    .data-api-builder-page .dag-ai-prompt-label {
        font-size: 13px;
        font-weight: 600;
        color: #45464E;
    }
    .data-api-builder-page #dag-ai-generate,
    .data-api-builder-page #dag-ai-use-code {
        border-radius: 10px;
        min-height: 44px;
        font-weight: 600;
        padding: 10px 22px;
    }
    .data-api-action-cell {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 8px;
    }
    .onSelection .select2-container {
        width: 100% !important;
        width: -moz-available !important;
        width: -webkit-fill-available !important;
        width: fill-available !important;
    }
    .dfos-bot-modal .bot-history-dialog {
        width: 94vw !important;
        max-width: 1200px !important;
        margin: 1.25rem auto;
    }
    .dfos-bot-modal .modal-content {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 24px 80px rgba(16, 24, 40, 0.18);
    }
    .dfos-bot-modal .bot-history-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: nowrap;
        gap: 16px;
        padding: 22px 28px 18px;
        border-bottom: 1px solid #E8EAEF;
        background: linear-gradient(180deg, #F7F8FF 0%, #fff 100%);
    }
    .dfos-bot-modal .bot-history-heading {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        min-width: 0;
    }
    .dfos-bot-modal .bot-history-mark {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        color: #5570F1;
        background: #fff;
        border: 1px solid #E4E7FB;
        box-shadow: 0 1px 2px rgba(85, 112, 241, 0.08);
    }
    .dfos-bot-modal .bot-history-title {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        letter-spacing: normal;
        word-spacing: normal;
        color: #1F2430;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }
    .dfos-bot-modal .bot-history-note {
        margin: 4px 0 0;
        color: #8B8D97;
        font-size: 13px;
        letter-spacing: normal;
        word-spacing: normal;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }
    .dfos-bot-modal .bot-history-close {
        width: 36px;
        height: 36px;
        border: 1px solid #E8EAEF;
        border-radius: 10px;
        background: #fff;
        color: #45464E;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        flex: 0 0 auto;
    }
    .dfos-bot-modal .bot-history-close:hover {
        background: #F4F6FF;
        color: #5570F1;
    }
    .dfos-bot-modal .bot-history-body {
        padding: 20px 28px 28px;
        max-height: calc(100vh - 150px);
        overflow: auto;
        background: #fff;
    }
    .dfos-bot-modal .bot-history-help {
        margin: 0 0 16px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #F4F6FF;
        color: #45464E;
        font-size: 13px;
        line-height: 1.45;
        letter-spacing: normal;
        word-spacing: normal;
    }
    .dfos-bot-modal .bot-history-table-wrap {
        border: 1px solid #E8EAEF;
        border-radius: 14px;
        overflow-x: hidden;
        overflow-y: auto;
    }
    #botHistoryTable {
        width: 100%;
        margin: 0;
        border: none;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
    }
    #botHistoryTable th,
    #botHistoryTable td {
        text-transform: none;
        vertical-align: middle;
        border: none;
        border-bottom: 1px solid #E8EAEF;
        padding: 8px 10px;
        color: #45464E;
        font-size: 12px;
        background: #fff;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #botHistoryTable thead th {
        position: sticky;
        top: 0;
        z-index: 1;
        background: #F8F9FC;
        color: #8B8D97;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    #botHistoryTable th:last-child,
    #botHistoryTable td:last-child {
        width: 168px;
        overflow: visible;
        text-overflow: clip;
        white-space: nowrap;
    }
    #botHistoryTable tbody tr:last-child td {
        border-bottom: none;
    }
    #botHistoryTable tbody tr:hover td {
        background: #FAFBFF;
    }
    #botHistoryTable tbody tr.is-active td {
        background: #F4F6FF;
    }
    #botHistoryTable .bot-history-comment {
        min-width: 0;
        white-space: pre-wrap;
        word-break: break-word;
        color: #1F2430;
    }
    #botHistoryTable .bot-history-comment.is-empty {
        color: #C4C6D0;
    }
    .dfos-bot-modal .bot-history-version {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: #EEF2FF;
        color: #4338CA;
        font-size: 11px;
        font-weight: 700;
    }
    .dfos-bot-modal .bot-history-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }
    .dfos-bot-modal .bot-history-badge--created {
        color: #15803D;
        background: #DCFCE7;
    }
    .dfos-bot-modal .bot-history-badge--updated {
        color: #1D4ED8;
        background: #DBEAFE;
    }
    .dfos-bot-modal .bot-history-empty td {
        text-align: center;
        color: #8B8D97;
        padding: 28px 16px;
    }
    .dfos-bot-modal .bot-history-actions {
        display: flex;
        gap: 8px;
        flex-wrap: nowrap;
        justify-content: flex-end;
    }
    .dfos-bot-modal .bot-history-btn {
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.2;
        letter-spacing: normal;
        word-spacing: normal;
        cursor: pointer;
        white-space: nowrap;
        transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }
    .dfos-bot-modal .bot-history-btn:disabled {
        opacity: 0.6;
        cursor: wait;
    }
    .dfos-bot-modal .bot-history-btn--ghost {
        background: #fff;
        border: 1px solid #E8EAEF;
        color: #45464E;
    }
    .dfos-bot-modal .bot-history-btn--ghost:hover {
        background: #F4F6FF;
        border-color: #C9D0F8;
        color: #5570F1;
    }
    .dfos-bot-modal .bot-history-btn--primary {
        border: none;
        color: #fff;
        background: linear-gradient(135deg, #5570F1 0%, #3E56D8 100%);
        box-shadow: 0 2px 8px rgba(85, 112, 241, 0.28);
    }
    .dfos-bot-modal .bot-history-btn--primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(85, 112, 241, 0.35);
    }
    .dfos-bot-modal .bot-history-code {
        margin-top: 18px;
        border: 1px solid #E8EAEF;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
    }
    .dfos-bot-modal .bot-history-code-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin: 0;
        padding: 14px 16px;
        background: #F8F9FC;
        border-bottom: 1px solid #E8EAEF;
        letter-spacing: normal;
        word-spacing: normal;
    }
    .dfos-bot-modal .bot-history-kicker {
        display: block;
        margin-bottom: 2px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        word-spacing: 0.12em;
        text-transform: uppercase;
        color: #8B8D97;
    }
    .dfos-bot-modal #botHistoryCodeLabel {
        color: #1F2430;
        font-size: 15px;
    }
    #bot-history-editor {
        width: 100%;
        height: 520px;
        border-radius: 0;
    }
    .dag-perf {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .dag-perf__total {
        color: #1D4ED8;
    }
    .dag-perf__ok {
        color: #15803D;
    }
    .dag-perf__bad {
        color: #DC2626;
    }
    .dag-perf__sep {
        color: #C4C6D0;
        font-weight: 500;
    }
    .dag-perf--empty {
        color: #8B8D97;
        font-weight: 500;
    }
    /* end */
</style>
<div class="data-api-builder-page">
<div class="m-content">

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12 data-api-form-card">
        <div class="data-api-portlet-head">
            <div>
                <h3 class="data-api-portlet-head__title">Create BOT</h3>
                <p class="data-api-portlet-head__subtitle">Name the bot, choose a type, and submit. Add code later from Bot Runs.</p>
            </div>
            <div class="data-api-head-actions">
                <a href="<?= site_url('admin/builder'); ?>" class="data-api-doc-btn" target="_blank" rel="noopener">Query Builder</a>
                <a href="<?= site_url('assets/manex-docs/index.html'); ?>" class="data-api-doc-btn" target="_blank" rel="noopener noreferrer">ManEx docs</a>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__body p-0">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/bot_external_api/store" id="bot_external_api_forms" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="edit_file" value="" />
                <input type="hidden" name="dag_run_id" value="" />

                <div class="data-api-form-body">
                    <div class="data-api-section">
                        <h4 class="data-api-section__title">Basic information</h4>
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group mb-md-0">
                                <label for="api_url" class="form-label">
                                    Bot Name
                                </label>
                                <input class="form-control m-input" id="api_url" type="text" value="" name="api_url" placeholder="Enter bot name" required>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group mb-md-0">
                                <label for="bot_type" class="form-label">
                                    Bot Type
                                </label>
                                <select class="form-control m-input m-select2" id="bot_type" name="api_type" required="">
                                    <option value="">Select Bot Type</option>
                                    <option value="On Submission">On Submission</option>
                                    <option value="Auto Run">Auto Run</option>
                                    <!-- <option value="Ems">EMS</option> -->
                                    <option value="Machine Offline Alert">IOT Schedule</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="data-api-form-footer m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12 data-api-form-actions">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?= site_url(); ?>admin/bot_api_builder" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white rounded-12 data-api-list-card">
        <div class="data-api-portlet-head">
            <div>
                <h3 class="data-api-portlet-head__title">Saved BOTs</h3>
                <p class="data-api-portlet-head__subtitle">Open View to work on a bot. Deploy from the Bot Runs page.</p>
            </div>
        </div>
        <div class="m-portlet__body ">
            <table class="table-bordered display" id="sample_1" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th class="bot-name-cell">Name</th>
                        <th class="bot-desc-cell">Description</th>
                        <th>Type</th>
                        <th>Created By</th>
                        <th class="bot-created-cell">Created At</th>
                        <th class="bot-updated-cell">Updated At</th>
                        <th>DAG performance</th>
                        <th>Copy URL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($list as $key => $value):

                            $fileParts = explode('.', $value->name);
                            $fileName = $fileParts[0];
                            $typeBadge = botTypeBadge($value->bot_type);
                            $burl = external_bot_airflow_base_url(isset($value->bot_type) ? $value->bot_type : '');
                    ?>
                    <tr>
                        <td>
                            <div class="data-api-action-cell">
                            <div class="dropdown mt-2" style="display: inline-block;">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a title="View" href="<?= site_url('admin/bot_external_api/bot_runs?bot_id=' . (int) $value->id); ?>" class="dropdown-item">
                                        <img src="<?= site_url(); ?>assets/image_used/view.svg" alt="View" class="ml-0"> View
                                    </a>
                                    <?php if (!botIsActive($value->run_status)) { ?>
                                    <a title="Edit" href="javascript:void(0)" class="dropdown-item bot-edit-details"
                                        data-bot-id="<?= (int) $value->id; ?>"
                                        data-bot-name="<?= htmlspecialchars(botFileDisplayName($value->name), ENT_QUOTES, 'UTF-8'); ?>"
                                        data-bot-type="<?= htmlspecialchars((string) $value->bot_type, ENT_QUOTES, 'UTF-8'); ?>"
                                        data-can-rename="<?= botCanDeploy($value->run_status) ? '1' : '0'; ?>">
                                        <img src="<?= site_url(); ?>assets/image_used/edit.svg" alt="Edit" class="ml-0"> Edit
                                    </a>
                                    <?php } ?>
                                    <?php if (botIsLive($value->run_status)) { ?>
                                    <a title="History" href="javascript:void(0)" class="dropdown-item bot-history" data-bot-id="<?= (int) $value->id; ?>" data-bot-name="<?= htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8'); ?>"><img src="<?= site_url(); ?>assets/image_used/calendar-edit.svg" alt="History" class="ml-0"> History </a>
                                    <?php } ?>
                                    <?php foreach (botRunDropdownActions($value->run_status) as $runControl) { ?>
                                    <a title="<?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>" href="javascript:void(0)" class="dropdown-item <?= htmlspecialchars($runControl['class'], ENT_QUOTES, 'UTF-8'); ?>" rel="<?=$value->dag_run_id?>"<?php if ($runControl['target'] !== '') { ?> data-status="<?= htmlspecialchars($runControl['target'], ENT_QUOTES, 'UTF-8'); ?>"<?php } ?>>
                                        <img src="<?= site_url(); ?>assets/image_used/<?= htmlspecialchars($runControl['icon'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>" class="ml-0">
                                        <?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php if ((int) $value->run_status === 1) { ?>
                            <button type="button" class="bot-deploy-refresh refresh_dag" rel="<?= htmlspecialchars((string) $value->dag_run_id, ENT_QUOTES, 'UTF-8'); ?>" title="DAG is being created" aria-label="Refresh DAG status">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M20 12a8 8 0 1 1-2.34-5.66" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M20 4v6h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <?php } ?>
                            <?php
                                $statusBadge = botRunStatusBadge($value->run_status);
                                if ($statusBadge) {
                            ?>
                            <span class="<?= htmlspecialchars($statusBadge['class'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($statusBadge['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php } ?>
                            </div>
                        </td>
                        <td class="bot-name-cell"><?=$fileName;?></td>
                        <td class="bot-desc-cell">
                            <?php
                                $botDescription = isset($value->description) ? (string) $value->description : '';
                                if (trim($botDescription) === '') {
                                    echo '—';
                                } else {
                            ?>
                            <div class="bot-desc">
                                <p class="bot-desc__text"><?= htmlspecialchars($botDescription, ENT_QUOTES, 'UTF-8'); ?></p>
                                <button type="button" class="bot-desc__more">View more</button>
                            </div>
                            <?php } ?>
                        </td>
                        <td>
                            <span class="<?= htmlspecialchars($typeBadge['class'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($typeBadge['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </td>
                        <td><?php $createdBy = isset($value->created_by_name) ? trim($value->created_by_name) : ''; echo htmlspecialchars($createdBy !== '' ? $createdBy : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= formatBotApiDateTime(isset($value->created_at) ? $value->created_at : ''); ?></td>
                        <td><?= formatBotApiDateTime(isset($value->updated_at) ? $value->updated_at : ''); ?></td>
                        <td class="dag-perf-cell" data-bot-id="<?= (int) $value->id; ?>" data-bot-name="<?= htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8'); ?>" data-bot-runs-url="<?= site_url('admin/bot_external_api/bot_runs?bot_id=' . (int) $value->id); ?>" title="View bot runs">
                            <span class="dag-perf">
                                <span class="dag-perf__total">0</span>
                                <span class="dag-perf__sep"> | </span>
                                <span class="dag-perf__ok">0</span>
                                <span class="dag-perf__sep"> | </span>
                                <span class="dag-perf__bad">0</span>
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-secondary copy-api-url-btn"
                                data-url="<?= htmlspecialchars($burl . 'api/v1/dags/'.$fileName.'/dagRuns', ENT_QUOTES, 'UTF-8'); ?>"
                                title="Copy API URL">
                                Copy URL
                            </button>
                        </td>
                    </tr>
                    <?php
                        endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    </div>


</div>
</div>

<div class="modal fade dfos-bot-modal" id="botEditModal" tabindex="-1" role="dialog" aria-labelledby="botEditTitle" aria-hidden="true">
    <div class="modal-dialog bot-edit-dialog" role="document">
        <div class="modal-content">
            <div class="bot-history-header">
                <div class="bot-history-heading">
                    <span class="bot-history-mark" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 20h4l10-10-4-4L4 16v4z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13 7l4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h5 class="bot-history-title" id="botEditTitle">Edit bot</h5>
                        <p class="bot-history-note">Update the bot name and type.</p>
                    </div>
                </div>
                <button type="button" class="bot-history-close" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <form id="botEditForm" class="bot-edit-body" autocomplete="off">
                <input type="hidden" name="bot_id" id="bot_edit_id" value="">
                <div class="form-group">
                    <label for="bot_edit_name" class="form-label">Bot Name</label>
                    <input class="form-control m-input" id="bot_edit_name" type="text" name="api_url" placeholder="Enter bot name" required>
                    <p class="bot-edit-note" id="botEditNameNote" style="display:none;">Name is locked after the bot is live.</p>
                </div>
                <div class="form-group">
                    <label for="bot_edit_type" class="form-label">Bot Type</label>
                    <select class="form-control m-input" id="bot_edit_type" name="api_type" required>
                        <option value="">Select Bot Type</option>
                        <option value="On Submission">On Submission</option>
                        <option value="Auto Run">Auto Run</option>
                        <!-- <option value="Ems">EMS</option> -->
                        <option value="Machine Offline Alert">IOT Schedule</option>
                    </select>
                </div>
                <div class="bot-edit-actions">
                    <button type="button" class="bot-history-btn bot-history-btn--ghost" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="bot-history-btn bot-history-btn--primary" id="botEditSave">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade dfos-bot-modal" id="botHistoryModal" tabindex="-1" role="dialog" aria-labelledby="botHistoryTitle" aria-hidden="true">
    <div class="modal-dialog bot-history-dialog" role="document">
        <div class="modal-content">
            <div class="bot-history-header">
                <div class="bot-history-heading">
                    <span class="bot-history-mark" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 8v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.5 12a7.5 7.5 0 1 0 1.8-4.9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            <path d="M4 4.5V8h3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h5 class="bot-history-title" id="botHistoryTitle">History</h5>
                        <p class="bot-history-note" id="botHistoryNote"></p>
                    </div>
                </div>
                <button type="button" class="bot-history-close" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="bot-history-body">
                <p class="bot-history-help">Each code change is kept as its own file. Copy a version and paste it into the editor when you want to use that code again.</p>
                <div class="bot-history-table-wrap">
                    <table id="botHistoryTable">
                        <thead>
                            <tr>
                                <th>Version</th>
                                <th>Change</th>
                                <th>Comment</th>
                                <th>Changed by</th>
                                <th>When</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="botHistoryBody">
                            <tr class="bot-history-empty"><td colspan="6">Loading history...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div id="botHistoryCodePanel" class="bot-history-code" style="display:none;">
                    <div class="bot-history-code-head">
                        <div>
                            <span class="bot-history-kicker">Source file</span>
                            <strong id="botHistoryCodeLabel">Code</strong>
                        </div>
                        <div class="bot-history-actions">
                            <button type="button" class="bot-history-btn bot-history-btn--primary" id="botHistoryCopyCode">Copy code</button>
                        </div>
                    </div>
                    <div id="bot-history-editor"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<style>
    .data-api-builder-page #sample_1 thead tr th {
        font-size: 10px !important;
        letter-spacing: 0.03em;
        padding: 10px 8px !important;
    }
    .data-api-builder-page #sample_1 tbody td {
        font-size: 12px !important;
        padding: 8px !important;
        line-height: 1.35;
    }
    .data-api-builder-page #sample_1 th:nth-child(1),
    .data-api-builder-page #sample_1 td:nth-child(1) {
        width: 52px !important;
        min-width: 52px !important;
        max-width: 64px !important;
        padding: 6px 4px !important;
        text-align: center !important;
    }
    .data-api-builder-page .data-api-action-cell {
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 4px;
    }
    .data-api-builder-page .data-api-action-cell .dropdown {
        margin-top: 0 !important;
    }
    .data-api-builder-page .bot-run-status {
        font-size: 10px;
        padding: 2px 6px;
    }
    .data-api-builder-page .bot-type-pill {
        font-size: 11px;
        padding: 3px 8px;
    }
    .data-api-builder-page .copy-api-url-btn {
        font-size: 11px;
        padding: 4px 8px;
    }
</style>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
    }

    .dataTables_filter label {
        width: 100%;
        display: flex !important;
        align-items: center;
    }

    .dataTables_filter input {
        width: 100% !important;
        margin-left: 10px !important;
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
	button.dt-button.buttons-excel{
		margin-left:0 !important;
	}
}
</style>
<!-- @end -->
<?php $this->load->view('layout/cdn/ace'); ?>
<script>
    $('#bot_type').select2({
        placeholder: "Select Bot Type"
    });
</script>
<script type="text/javascript">
    
    // end@maulik#
    $('#sample_1').dataTable({
        "bSort": false,
        "ordering": false,
        autoWidth: false,
        stateLoadParams: function (settings, data) {
            var expected = $('#sample_1 thead th').length;
            if (!data || !data.columns || data.columns.length !== expected) {
                return false;
            }
        },
        order: [],
        dom: 'fBrtlip',
        stateSave: true,
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
        "language": {
            "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        "drawCallback": function(settings) {
            $(".company_status_change").bootstrapSwitch();
            if (typeof paintDagPerformance === 'function') {
                paintDagPerformance();
            }
            if (typeof loadDagPerformance === 'function') {
                loadDagPerformance();
            }
            if (typeof setupBotDescriptionToggles === 'function') {
                setupBotDescriptionToggles();
            }
        },
        "initComplete": function() {
            $('.data-api-list-card').addClass('is-table-ready');
            if (typeof loadDagPerformance === 'function') {
                loadDagPerformance();
            }
            if (typeof setupBotDescriptionToggles === 'function') {
                setupBotDescriptionToggles();
            }
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }, {
            aTargets: [0],
            sWidth: '52px',
            sClass: 'bot-action-cell'
        }, {
            aTargets: [1],
            sWidth: '140px',
            sClass: 'bot-name-cell'
        }]
    });
</script>
<script>
    function copyTextToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }

        var $temp = $('<textarea readonly style="position:absolute;left:-9999px;"></textarea>');
        $temp.val(text);
        $('body').append($temp);
        $temp[0].select();
        try {
            document.execCommand('copy');
            return Promise.resolve();
        } catch (err) {
            return Promise.reject(err);
        } finally {
            $temp.remove();
        }
    }

    $(document).on('click', '.copy-api-url-btn', function(e) {
        e.preventDefault();
        var url = $(this).data('url');
        var $btn = $(this);
        var originalText = $btn.text();

        copyTextToClipboard(url).then(function() {
            $btn.text('Copied!');
            setTimeout(function() {
                $btn.text(originalText);
            }, 1500);
        }).catch(function() {
            alert('Unable to copy URL. Please copy it manually.');
        });
    });

    function confirmDelete(link) {
        if (confirm("Are you sure you want to delete?")) {
            return true; // Proceed with the deletion
        } else {
            return false; // Cancel the deletion
        }
    }

    function botDeployRefreshButton(dagId) {
        return '<button type="button" class="bot-deploy-refresh refresh_dag" rel="' + $('<div>').text(dagId).html() + '" title="DAG is being created" aria-label="Refresh DAG status">' +
            '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
            '<path d="M20 12a8 8 0 1 1-2.34-5.66" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>' +
            '<path d="M20 4v6h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
            '</svg></button>';
    }

    var botEditType = '';

    $(document).on('click', '.bot-edit-details', function(e) {
        e.preventDefault();
        var canRename = $(this).attr('data-can-rename') === '1';
        botEditType = $(this).attr('data-bot-type') || '';
        $('#bot_edit_id').val($(this).attr('data-bot-id'));
        $('#bot_edit_name').val($(this).attr('data-bot-name') || '').prop('readonly', !canRename);
        $('#botEditNameNote').toggle(!canRename);
        $('#botEditModal').modal('show');
    });

    $('#botEditModal').on('shown.bs.modal', function() {
        var $sel = $('#bot_edit_type');
        if ($sel.hasClass('select2-hidden-accessible')) {
            $sel.select2('destroy');
        }
        $sel.select2({
            placeholder: 'Select Bot Type',
            dropdownParent: $('#botEditModal')
        });
        $sel.val(botEditType).trigger('change.select2');
    });

    $('#botEditForm').on('submit', function(e) {
        e.preventDefault();
        var $save = $('#botEditSave');
        if ($save.prop('disabled')) {
            return;
        }
        $save.prop('disabled', true).text('Saving...');
        $.ajax({
            url: site_url + 'admin/bot_external_api/update_details',
            type: 'post',
            dataType: 'json',
            data: {
                bot_id: $('#bot_edit_id').val(),
                api_url: $('#bot_edit_name').val(),
                api_type: $('#bot_edit_type').val()
            },
            success: function(result) {
                if (!result || !result.success) {
                    $save.prop('disabled', false).text('Save');
                    alert(result && result.message ? result.message : 'Unable to save bot details.');
                    return;
                }
                location.reload();
            },
            error: function() {
                $save.prop('disabled', false).text('Save');
                alert('Unable to save bot details.');
            }
        });
    });

    $(document).on('click', '.deployed', function() {
        var dag_id = $(this).attr("rel");
        var $cell = $(this).closest('.data-api-action-cell');
        if(typeof dag_id !='undefined'){
            if ($cell.length && $cell.find('.bot-deploy-refresh').length === 0) {
                $cell.append(botDeployRefreshButton(dag_id));
            }
            $(this).remove();
            $.ajax({
                url: site_url + "admin/DataApiController/deployBotAPI",
                type: 'post',
                data: {
                    dag_run_id: dag_id,
                },
                success: function(result) {
                    location.reload();
                }
            });
        }
    });

    $(document).on('click', '.changeBotState', function() {
        var dag_id = $(this).attr("rel");
        var status = $(this).data("status");
        
        if(typeof dag_id !='undefined'){
            $.ajax({
                url: site_url + "admin/DataApiController/changeBotAPIStatus",
                type: 'post',
                data: {
                    dag_run_id: dag_id,
                    status: status,
                },
                success: function(result) {
                    location.reload();
                }
            });
        }
    });

    function escapeBotHistoryText(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    var botHistoryEditor = null;
    var botHistoryCode = '';
    var botHistoryViewId = 0;
    var botHistoryViewVersion = 0;

    function renderBotHistoryRows(items) {
        if (!items || !items.length) {
            $('#botHistoryBody').html('<tr class="bot-history-empty"><td colspan="6">No code history yet.</td></tr>');
            return;
        }

        var html = '';
        items.forEach(function(item) {
            var actionClass = item.action === 'Created' ? 'bot-history-badge--created' : 'bot-history-badge--updated';
            var comment = item.comment ? item.comment : '';
            html += '<tr>'
                + '<td><span class="bot-history-version">v' + escapeBotHistoryText(item.version) + '</span></td>'
                + '<td><span class="bot-history-badge ' + actionClass + '">' + escapeBotHistoryText(item.action) + '</span></td>'
                + '<td class="bot-history-comment' + (comment ? '' : ' is-empty') + '">' + escapeBotHistoryText(comment ? comment : 'No comment') + '</td>'
                + '<td>' + escapeBotHistoryText(item.user_name) + '</td>'
                + '<td>' + escapeBotHistoryText(item.created_at) + '</td>'
                + '<td><div class="bot-history-actions">'
                + '<button type="button" class="bot-history-btn bot-history-btn--ghost bot-history-view" data-history-id="' + escapeBotHistoryText(item.id) + '" data-version="' + escapeBotHistoryText(item.version) + '">View code</button>'
                + '<button type="button" class="bot-history-btn bot-history-btn--primary bot-history-copy" data-history-id="' + escapeBotHistoryText(item.id) + '" data-version="' + escapeBotHistoryText(item.version) + '">Copy code</button>'
                + '</div></td>'
                + '</tr>';
        });
        $('#botHistoryBody').html(html);
    }

    function showBotHistoryCode(code, version, historyId) {
        botHistoryCode = code || '';
        botHistoryViewId = historyId;
        botHistoryViewVersion = version;
        $('#botHistoryCodeLabel').text('Version ' + version);
        $('#botHistoryBody tr').removeClass('is-active');
        $('.bot-history-view[data-history-id="' + historyId + '"]').closest('tr').addClass('is-active');
        $('#botHistoryCodePanel').show();
        if (!botHistoryEditor) {
            botHistoryEditor = ace.edit('bot-history-editor');
            botHistoryEditor.setTheme('ace/theme/monokai');
            botHistoryEditor.setReadOnly(true);
            botHistoryEditor.setOptions({
                fontSize: '14px',
                showPrintMargin: false,
                useWorker: false
            });
            botHistoryEditor.session.setUseWrapMode(true);
        }
        var mode = (botHistoryCode.indexOf('<?php') !== -1 || botHistoryCode.indexOf('$this') !== -1) ? 'ace/mode/php' : 'ace/mode/python';
        botHistoryEditor.session.setMode(mode);
        botHistoryEditor.setValue(botHistoryCode, -1);
        botHistoryEditor.resize();
    }

    function markBotHistoryCopied($button, label) {
        $button.text('Copied!');
        setTimeout(function() {
            $button.text(label);
        }, 1500);
    }

    function copyBotHistoryVersion(historyId, $button) {
        if (!historyId || !$button || !$button.length) {
            return;
        }
        var label = $button.data('label') || 'Copy code';
        if (String(botHistoryViewId) === String(historyId) && botHistoryCode) {
            copyTextToClipboard(botHistoryCode).then(function() {
                markBotHistoryCopied($button, label);
            }).catch(function() {
                alert('Unable to copy the code.');
            });
            return;
        }

        $button.prop('disabled', true);
        $.ajax({
            url: site_url + 'admin/bot_external_api/history_code',
            type: 'post',
            dataType: 'json',
            data: { history_id: historyId },
            success: function(result) {
                $button.prop('disabled', false);
                if (!result || !result.success) {
                    alert((result && result.message) ? result.message : 'Unable to copy this code.');
                    return;
                }
                copyTextToClipboard(result.code || '').then(function() {
                    markBotHistoryCopied($button, label);
                }).catch(function() {
                    alert('Unable to copy the code.');
                });
            },
            error: function() {
                $button.prop('disabled', false);
                alert('Unable to copy this code.');
            }
        });
    }

    $('.dfos-bot-modal').appendTo('body');

    var dagPerfById = {};
    var dagPerfPending = {};

    function dagPerfCountValue(value) {
        var number = parseInt(value, 10);
        return isNaN(number) ? 0 : number;
    }

    function dagPerfHtml(item) {
        var total = 0;
        var successCount = 0;
        var failedCount = 0;
        if (item && item.available) {
            total = dagPerfCountValue(item.total);
            successCount = dagPerfCountValue(item.success_count);
            failedCount = dagPerfCountValue(item.failed_count);
        }
        return '<span class="dag-perf">'
            + '<span class="dag-perf__total">' + escapeBotHistoryText(total) + '</span>'
            + '<span class="dag-perf__sep"> | </span>'
            + '<span class="dag-perf__ok">' + escapeBotHistoryText(successCount) + '</span>'
            + '<span class="dag-perf__sep"> | </span>'
            + '<span class="dag-perf__bad">' + escapeBotHistoryText(failedCount) + '</span>'
            + '</span>';
    }

    function paintDagPerformance() {
        $('#sample_1 tbody .dag-perf-cell').each(function() {
            var id = String($(this).attr('data-bot-id') || '');
            $(this).html(dagPerfHtml(dagPerfById[id]));
        });
    }

    function loadDagPerformance() {
        var ids = [];
        $('#sample_1 tbody .dag-perf-cell').each(function() {
            var id = String($(this).attr('data-bot-id') || '');
            if (!id || Object.prototype.hasOwnProperty.call(dagPerfById, id) || dagPerfPending[id]) {
                return;
            }
            ids.push(id);
        });
        if (!ids.length) {
            paintDagPerformance();
            return;
        }
        var batch = ids.slice(0, 50);
        batch.forEach(function(id) {
            dagPerfPending[id] = true;
        });
        $.ajax({
            url: site_url + 'admin/bot_external_api/dag_performance',
            type: 'post',
            dataType: 'json',
            async: true,
            global: false,
            data: { bot_ids: batch },
            complete: function() {
                batch.forEach(function(id) {
                    delete dagPerfPending[id];
                });
                if (ids.length > batch.length) {
                    loadDagPerformance();
                }
            },
            success: function(result) {
                if (result && result.success && result.items) {
                    result.items.forEach(function(item) {
                        dagPerfById[String(item.bot_id)] = item;
                    });
                }
                batch.forEach(function(id) {
                    if (!Object.prototype.hasOwnProperty.call(dagPerfById, id)) {
                        dagPerfById[id] = { available: false };
                    }
                });
                paintDagPerformance();
            },
            error: function() {
                batch.forEach(function(id) {
                    dagPerfById[id] = { available: false };
                });
                paintDagPerformance();
            }
        });
    }

    function setupBotDescriptionToggles() {
        $('#sample_1 tbody .bot-desc').each(function() {
            var wrap = this;
            var text = wrap.querySelector('.bot-desc__text');
            if (!text || wrap.classList.contains('is-open')) {
                return;
            }
            wrap.classList.toggle('is-overflow', text.scrollHeight > text.clientHeight + 1);
        });
    }

    $(document).on('click', '.bot-desc__more', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var wrap = this.closest('.bot-desc');
        if (!wrap) {
            return;
        }
        var isOpen = wrap.classList.toggle('is-open');
        this.textContent = isOpen ? 'View less' : 'View more';
        if (!isOpen) {
            setupBotDescriptionToggles();
        }
    });

    if ($('.data-api-list-card').hasClass('is-table-ready')) {
        loadDagPerformance();
        setupBotDescriptionToggles();
    }

    $(document).on('click', '#sample_1 tbody .dag-perf-cell', function(e) {
        e.preventDefault();
        var url = $(this).attr('data-bot-runs-url');
        if (url) {
            window.location.href = url;
        }
    });

    $(document).on('click', '.bot-history', function(e) {
        e.preventDefault();
        var botId = $(this).attr('data-bot-id');
        var botName = $(this).attr('data-bot-name') || 'Bot';
        $('#botHistoryTitle').text('History — ' + botName);
        $('#botHistoryNote').text('Loading...');
        $('#botHistoryBody').html('<tr class="bot-history-empty"><td colspan="6">Loading history...</td></tr>');
        $('#botHistoryCodePanel').hide();
        botHistoryCode = '';
        botHistoryViewId = 0;
        $('#botHistoryModal').modal('show');

        $.ajax({
            url: site_url + 'admin/bot_external_api/history',
            type: 'post',
            dataType: 'json',
            data: { bot_id: botId },
            success: function(result) {
                if (!result || !result.success) {
                    $('#botHistoryNote').text('');
                    $('#botHistoryBody').html('<tr class="bot-history-empty"><td colspan="6">' + escapeBotHistoryText(result && result.message ? result.message : 'Unable to load history.') + '</td></tr>');
                    return;
                }
                var note = 'Created by ' + (result.created_by || 'Unknown');
                if (result.created_at) {
                    note += ' on ' + result.created_at;
                }
                $('#botHistoryNote').text(note);
                renderBotHistoryRows(result.items || []);
            },
            error: function() {
                $('#botHistoryNote').text('');
                $('#botHistoryBody').html('<tr class="bot-history-empty"><td colspan="6">Unable to load history.</td></tr>');
            }
        });
    });

    $(document).on('click', '.bot-history-view', function() {
        var historyId = $(this).attr('data-history-id');
        var version = $(this).attr('data-version');
        var $button = $(this);
        $button.prop('disabled', true);
        $.ajax({
            url: site_url + 'admin/bot_external_api/history_code',
            type: 'post',
            dataType: 'json',
            data: { history_id: historyId },
            success: function(result) {
                $button.prop('disabled', false);
                if (!result || !result.success) {
                    alert((result && result.message) ? result.message : 'Unable to open this code.');
                    return;
                }
                showBotHistoryCode(result.code || '', result.version || version, result.history_id || historyId);
            },
            error: function() {
                $button.prop('disabled', false);
                alert('Unable to open this code.');
            }
        });
    });

    $(document).on('click', '.bot-history-copy', function() {
        var $button = $(this);
        if (!$button.data('label')) {
            $button.data('label', $button.text());
        }
        copyBotHistoryVersion($button.attr('data-history-id'), $button);
    });

    $('#botHistoryCopyCode').on('click', function() {
        var $button = $(this);
        if (!$button.data('label')) {
            $button.data('label', 'Copy code');
        }
        if (!botHistoryViewId) {
            return;
        }
        copyBotHistoryVersion(botHistoryViewId, $button);
    });

    $('#botHistoryModal').on('shown.bs.modal', function() {
        if (botHistoryEditor) {
            botHistoryEditor.resize();
        }
    });

    $(document).on('click', '.refresh_dag', function() {
        location.reload();
    });
</script>