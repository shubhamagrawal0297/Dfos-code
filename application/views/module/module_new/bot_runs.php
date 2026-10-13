<?php
$botId = (int) $bot_id;
$botName = (string) $bot_name;
$botFile = (string) $bot_file;
$botCode = (string) $bot_code;
$botDagRunId = (string) $bot_dag_run_id;
$botDescription = (string) $bot_description;
$botType = (string) $bot_type;
$botRunStatus = isset($bot->run_status) ? (int) $bot->run_status : 0;
$botStatusLabel = '';
$botStatusTone = '';
if ($botRunStatus === 2) {
    $botStatusLabel = 'Active';
    $botStatusTone = 'is-active';
} elseif ($botRunStatus === 3 || $botRunStatus === 4) {
    $botStatusLabel = 'Paused';
    $botStatusTone = 'is-paused';
} elseif ($botRunStatus === 5) {
    $botStatusLabel = 'Failed';
    $botStatusTone = 'is-failed';
} elseif ($botRunStatus === 1) {
    $botStatusLabel = 'Deploying';
    $botStatusTone = 'is-deploying';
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
$botTypeBadge = botTypeBadge($botType);

if (!function_exists('botRunsActionIcon')) {
    function botRunsActionIcon($file)
    {
        return '<img src="' . site_url('assets/image_used/' . $file) . '" alt="" class="bot-runs-btn-icon" aria-hidden="true">';
    }
}
?>
<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<link rel="stylesheet" type="text/css" href="<?= site_url('assets/css/builder-page.css'); ?>">
<style>
    .bot-runs-page {
        padding-bottom: 24px;
    }
    .bot-runs-page .data-api-portlet-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
    }
    .bot-runs-page .bot-runs-head-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .bot-runs-page .bot-runs-back,
    .bot-runs-page .bot-runs-refresh,
    .bot-runs-page .bot-runs-docs,
    .bot-runs-page .bot-runs-history {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #E8EAEF;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #45464E;
        text-decoration: none;
        background: #fff;
        white-space: nowrap;
        cursor: pointer;
    }
    .bot-runs-page .bot-runs-btn-icon,
    .dfos-bot-modal .bot-runs-btn-icon {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        object-fit: contain;
    }
    .bot-runs-page .bot-runs-deploy .bot-runs-btn-icon,
    .bot-runs-page .bot-runs-test .bot-runs-btn-icon,
    .bot-runs-page .bot-history-btn--primary .bot-runs-btn-icon,
    .bot-runs-page .bot-history-btn--run .bot-runs-btn-icon,
    .dfos-bot-modal .bot-history-btn--primary .bot-runs-btn-icon,
    .dfos-bot-modal .bot-history-btn--run .bot-runs-btn-icon {
        filter: brightness(0) invert(1);
    }
    .bot-runs-page .bot-runs-back:hover,
    .bot-runs-page .bot-runs-refresh:hover {
        background: #F8F9FC;
        color: #1F2430;
        border-color: #D0D5DD;
        text-decoration: none;
    }
    .bot-runs-page .bot-runs-docs {
        background: #F0F9FF;
        border-color: #BAE6FD;
        color: #0369A1;
    }
    .bot-runs-page .bot-runs-docs:hover {
        background: #E0F2FE;
        border-color: #7DD3FC;
        color: #075985;
        text-decoration: none;
    }
    .bot-runs-page .bot-runs-history {
        background: #F5F3FF;
        border-color: #DDD6FE;
        color: #6D28D9;
    }
    .bot-runs-page .bot-runs-history:hover {
        background: #EDE9FE;
        border-color: #C4B5FD;
        color: #5B21B6;
        text-decoration: none;
    }
    .bot-runs-page .data-api-portlet-head__title {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .bot-runs-page .bot-runs-name.is-active {
        color: #15803D;
    }
    .bot-runs-page .bot-runs-name.is-paused {
        color: #C2410C;
    }
    .bot-runs-page .bot-runs-status {
        display: inline-flex;
        align-items: center;
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }
    .bot-runs-page .bot-runs-status.is-active {
        color: #15803D;
        background: #DCFCE7;
    }
    .bot-runs-page .bot-runs-status.is-paused {
        color: #C2410C;
        background: #FFEDD5;
    }
    .bot-runs-page .bot-runs-status.is-failed {
        color: #B91C1C;
        background: #FEE2E2;
    }
    .bot-runs-page .bot-runs-status.is-deploying {
        color: #3730A3;
        background: #EEF2FF;
    }
    .bot-runs-page .bot-type-pill {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }
    .bot-runs-page .bot-type-pill--submission { color: #1D4ED8; background: #DBEAFE; }
    .bot-runs-page .bot-type-pill--autorun { color: #6D28D9; background: #EDE9FE; }
    .bot-runs-page .bot-type-pill--ems { color: #0F766E; background: #CCFBF1; }
    .bot-runs-page .bot-type-pill--offline { color: #C2410C; background: #FFEDD5; }
    .bot-runs-page .bot-type-pill--iot { color: #0369A1; background: #E0F2FE; }
    .bot-runs-page .bot-type-pill--process { color: #3730A3; background: #E0E7FF; }
    .bot-runs-page .bot-type-pill--empty,
    .bot-runs-page .bot-type-pill--other { color: #45464E; background: #F3F4F6; }
    .bot-runs-page .bot-runs-name.is-failed {
        color: #B91C1C;
    }
    .bot-runs-page .bot-runs-deploy {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        border-radius: 10px;
        padding: 7px 16px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        background: #5570F1;
        cursor: pointer;
    }
    .bot-runs-page .bot-runs-deploy:hover {
        background: #3E56D8;
    }
    .bot-runs-page .bot-runs-deploy:disabled {
        opacity: 0.6;
        cursor: wait;
    }
    .bot-runs-page .bot-deploy-refresh {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        padding: 0;
        border: none;
        border-radius: 10px;
        background: #EEF2FF;
        color: #5570F1;
        cursor: pointer;
    }
    .bot-runs-page .bot-deploy-refresh svg {
        width: 16px;
        height: 16px;
        animation: bot-refresh-spin 0.9s linear infinite;
    }
    @keyframes bot-refresh-spin {
        to { transform: rotate(360deg); }
    }
    .bot-runs-page .bot-runs-test {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        border-radius: 10px;
        padding: 7px 16px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        background: #16A34A;
        cursor: pointer;
    }
    .bot-runs-page .bot-runs-test:hover {
        background: #15803D;
    }
    .bot-runs-page .bot-runs-test:disabled {
        opacity: 0.6;
        cursor: wait;
    }
    .bot-runs-page .bot-runs-edit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #FDE68A;
        border-radius: 10px;
        padding: 7px 16px;
        font-size: 13px;
        font-weight: 600;
        color: #B45309;
        background: #FFFBEB;
        cursor: pointer;
    }
    .bot-runs-page .bot-runs-edit:hover {
        background: #FEF3C7;
        border-color: #FBBF24;
        color: #92400E;
    }
    .bot-runs-page .bot-runs-edit-panel {
        display: none;
        margin: 0 24px 8px;
        padding: 16px 0 8px;
        border-top: 1px solid #E8EAEF;
    }
    .bot-runs-page .bot-runs-edit-panel.is-open {
        display: block;
    }
    .bot-runs-page .bot-runs-edit-panel .data-api-section {
        margin-bottom: 16px;
    }
    .bot-runs-page #bot-runs-editor {
        width: 100%;
        height: 520px;
        border: 1px solid #E8EAEF;
        border-radius: 12px;
        overflow: hidden;
    }
    .bot-runs-page .bot-runs-edit-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
        flex-wrap: wrap;
    }
    .bot-runs-page #botRunsVersionComment.is-invalid {
        border-color: #ef4444 !important;
    }
    .bot-runs-page .bot-runs-help {
        margin: 0 0 16px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #F4F6FF;
        color: #45464E;
        font-size: 13px;
        line-height: 1.45;
    }
    .bot-runs-page .bot-runs-table-wrap {
        border: 1px solid #E8EAEF;
        border-radius: 14px;
        overflow: auto;
        background: #fff;
    }
    #botDagRunsTable {
        width: 100%;
        margin: 0;
        border: none;
        border-collapse: separate;
        border-spacing: 0;
    }
    #botDagRunsTable th,
    #botDagRunsTable td {
        text-transform: none;
        vertical-align: middle;
        border: none;
        border-bottom: 1px solid #E8EAEF;
        padding: 14px 16px;
        color: #45464E;
        font-size: 14px;
        background: #fff;
        white-space: nowrap;
    }
    #botDagRunsTable thead th {
        position: sticky;
        top: 0;
        z-index: 1;
        background: #F8F9FC;
        color: #8B8D97;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    #botDagRunsTable tbody tr:last-child td {
        border-bottom: none;
    }
    #botDagRunsTable tbody tr:hover td,
    #botDagRunsTable tbody tr.is-active td {
        background: #F4F6FF;
    }
    #botDagRunsTable .bot-history-empty td {
        text-align: center;
        color: #8B8D97;
        padding: 28px 16px;
        white-space: normal;
    }
    .bot-runs-page .bot-dag-run-id {
        display: inline-block;
        max-width: 280px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 12px;
    }
    .bot-runs-page .bot-dag-run-date {
        display: flex;
        flex-direction: column;
        gap: 2px;
        line-height: 1.3;
    }
    .bot-runs-page .bot-dag-run-date em {
        font-style: normal;
        color: #1F2430;
        font-weight: 600;
    }
    .bot-runs-page .bot-dag-run-date small {
        color: #8B8D97;
        font-size: 12px;
    }
    .bot-runs-page .bot-dag-run-state {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }
    .bot-runs-page .bot-dag-run-state--success { color: #15803D; background: #DCFCE7; }
    .bot-runs-page .bot-dag-run-state--failed,
    .bot-runs-page .bot-dag-run-state--upstream_failed { color: #B91C1C; background: #FEE2E2; }
    .bot-runs-page .bot-dag-run-state--running { color: #1D4ED8; background: #DBEAFE; }
    .bot-runs-page .bot-dag-run-state--queued,
    .bot-runs-page .bot-dag-run-state--scheduled { color: #92400E; background: #FEF3C7; }
    .bot-runs-page .bot-history-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        cursor: pointer;
        white-space: nowrap;
    }
    .bot-runs-page .bot-history-btn--ghost {
        background: #fff;
        border: 1px solid #E8EAEF;
        color: #45464E;
    }
    .bot-runs-page .bot-history-btn--ghost:hover {
        background: #F8F9FC;
        border-color: #D0D5DD;
        color: #1F2430;
    }
    .bot-runs-page .bot-history-btn--primary {
        border: none;
        color: #fff;
        background: #5570F1;
    }
    .bot-runs-page .bot-history-btn--primary:hover {
        background: #3E56D8;
    }
    .bot-runs-page .bot-history-btn--run {
        border: none;
        color: #fff;
        background: #16A34A;
    }
    .bot-runs-page .bot-history-btn--run:hover {
        background: #15803D;
    }
    .bot-runs-page .bot-history-btn--view {
        border: 1px solid #BAE6FD;
        color: #0369A1;
        background: #E0F2FE;
    }
    .bot-runs-page .bot-history-btn--view:hover {
        background: #BAE6FD;
        border-color: #7DD3FC;
        color: #075985;
    }
    #botRunsEditCancel:hover {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #B91C1C;
    }
    .bot-runs-page .bot-history-btn:disabled {
        opacity: 0.6;
        cursor: wait;
    }
    .bot-runs-page .bot-history-code {
        margin-top: 18px;
        border: 1px solid #E8EAEF;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        display: none;
    }
    .bot-runs-page .bot-history-code.is-open {
        display: flex;
        flex-direction: column;
        min-height: 520px;
    }
    .bot-runs-page .bot-history-code-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        background: #F8F9FC;
        border-bottom: 1px solid #E8EAEF;
    }
    .bot-runs-page .bot-history-kicker {
        display: block;
        margin-bottom: 2px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        word-spacing: 0.12em;
        text-transform: uppercase;
        color: #8B8D97;
    }
    .bot-runs-page #botDagRunLogLabel {
        display: block;
        color: #1F2430;
        font-size: 15px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-weight: 600;
        overflow-wrap: anywhere;
    }
    .bot-runs-page .bot-dag-log-task-meta {
        margin: 4px 0 0;
        color: #8B8D97;
        font-size: 12px;
    }
    .bot-runs-page .bot-history-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
    }
    .bot-runs-page .bot-dag-try-select {
        min-width: 88px;
        border: 1px solid #E8EAEF;
        border-radius: 8px;
        padding: 6px 8px;
        font-size: 12px;
        font-weight: 600;
        color: #45464E;
        background: #fff;
    }
    .bot-runs-page .bot-dag-log-view {
        flex: 1 1 auto;
        min-height: 420px;
        max-height: calc(100vh - 280px);
        overflow: auto;
        padding: 14px 16px;
        background: #111827;
        color: #E5E7EB;
    }
    .bot-runs-page .bot-dag-log-empty {
        margin: 0;
        padding: 18px 8px;
        text-align: center;
        color: #9CA3AF;
        font-size: 13px;
    }
    .bot-runs-page .bot-dag-log-line {
        display: grid;
        grid-template-columns: minmax(210px, 240px) minmax(0, 1fr);
        gap: 12px;
        align-items: start;
        padding: 3px 0;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 12px;
        line-height: 1.55;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }
    .bot-runs-page .bot-dag-log-line.is-blank { min-height: 10px; }
    .bot-runs-page .bot-dag-log-line.is-plain,
    .bot-runs-page .bot-dag-log-line.is-section { grid-template-columns: 1fr; }
    .bot-runs-page .bot-dag-log-line.is-section { margin: 10px 0 6px; color: #93C5FD; font-weight: 700; }
    .bot-runs-page .bot-dag-log-group {
        margin: 4px 0 12px;
    }
    .bot-runs-page .bot-dag-log-group__toggle {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        color: #93C5FD;
        list-style: none;
        user-select: none;
    }
    .bot-runs-page .bot-dag-log-group__toggle::-webkit-details-marker {
        display: none;
    }
    .bot-runs-page .bot-dag-log-group__mark {
        width: 0;
        height: 0;
        border-top: 5px solid transparent;
        border-bottom: 5px solid transparent;
        border-left: 6px solid #93C5FD;
        flex: 0 0 auto;
    }
    .bot-runs-page .bot-dag-log-group[open] .bot-dag-log-group__mark {
        transform: rotate(90deg);
    }
    .bot-runs-page .bot-dag-log-group__title {
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 3px;
    }
    .bot-runs-page .bot-dag-log-group__toggle:hover .bot-dag-log-group__title {
        color: #BFDBFE;
    }
    .bot-runs-page .bot-dag-log-group__body {
        margin-top: 12px;
        padding-left: 18px;
    }
    .bot-runs-page .bot-dag-log-line.is-error { background: rgba(248, 113, 113, 0.08); margin: 0 -8px; padding-left: 8px; padding-right: 8px; border-radius: 4px; }
    .bot-runs-page .bot-dag-log-line.is-warn { background: rgba(251, 191, 36, 0.08); margin: 0 -8px; padding-left: 8px; padding-right: 8px; border-radius: 4px; }
    .bot-runs-page .bot-dag-log-line.is-step .bot-dag-log-msg { color: #C4B5FD; font-weight: 600; }
    .bot-runs-page .bot-dag-log-time { color: #9CA3AF; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .bot-runs-page .bot-dag-log-msg { color: #F3F4F6; min-width: 0; }
    .bot-runs-page .bot-dag-log-loc { color: #7DD3FC; }
    .bot-runs-page .bot-dag-log-level { font-weight: 700; }
    .bot-runs-page .bot-dag-log-level.is-info { color: #38BDF8; }
    .bot-runs-page .bot-dag-log-level.is-error { color: #F87171; }
    .bot-runs-page .bot-dag-log-level.is-warn { color: #FBBF24; }
    .bot-runs-page .bot-dag-log-level.is-debug { color: #9CA3AF; }
    @media (max-width: 767px) {
        .bot-runs-page .bot-dag-log-line { grid-template-columns: 1fr; }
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
    }
    .dfos-bot-modal .bot-history-title {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #1F2430;
        line-height: 1.35;
    }
    .dfos-bot-modal .bot-history-note {
        margin: 4px 0 0;
        color: #8B8D97;
        font-size: 13px;
        line-height: 1.4;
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
    #botHistoryTable tbody tr:last-child td { border-bottom: none; }
    #botHistoryTable tbody tr:hover td,
    #botHistoryTable tbody tr.is-active td { background: #F4F6FF; }
    #botHistoryTable .bot-history-comment {
        min-width: 0;
        white-space: pre-wrap;
        word-break: break-word;
        color: #1F2430;
    }
    #botHistoryTable .bot-history-comment.is-empty { color: #C4C6D0; }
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
    .dfos-bot-modal .bot-history-badge--created { color: #15803D; background: #DCFCE7; }
    .dfos-bot-modal .bot-history-badge--updated { color: #1D4ED8; background: #DBEAFE; }
    .dfos-bot-modal .bot-history-empty td {
        text-align: center;
        color: #8B8D97;
        padding: 28px 16px;
    }
    .dfos-bot-modal .bot-history-actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }
    .dfos-bot-modal .bot-history-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
    .dfos-bot-modal .bot-history-btn:disabled { opacity: 0.6; cursor: wait; }
    .dfos-bot-modal .bot-history-btn--ghost {
        background: #fff;
        border: 1px solid #E8EAEF;
        color: #45464E;
    }
    .dfos-bot-modal .bot-history-btn--ghost:hover {
        background: #F8F9FC;
        border-color: #D0D5DD;
        color: #1F2430;
    }
    .dfos-bot-modal .bot-history-btn--primary {
        border: none;
        color: #fff;
        background: #5570F1;
    }
    .dfos-bot-modal .bot-history-btn--primary:hover {
        background: #3E56D8;
    }
    .dfos-bot-modal .bot-history-btn--view {
        border: 1px solid #BAE6FD;
        color: #0369A1;
        background: #E0F2FE;
    }
    .dfos-bot-modal .bot-history-btn--view:hover {
        background: #BAE6FD;
        border-color: #7DD3FC;
        color: #075985;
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
        padding: 14px 16px;
        background: #F8F9FC;
        border-bottom: 1px solid #E8EAEF;
    }
    .dfos-bot-modal .bot-history-kicker {
        display: block;
        margin-bottom: 2px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #8B8D97;
    }
    .dfos-bot-modal #botHistoryCodeLabel { color: #1F2430; font-size: 15px; }
    #bot-history-editor { width: 100%; height: 520px; }
</style>
<div class="data-api-builder-page bot-runs-page" id="botRunsPage" data-bot-id="<?= $botId; ?>">
    <div class="m-content">
        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12 data-api-form-card">
            <div class="data-api-portlet-head">
                <div>
                    <h3 class="data-api-portlet-head__title">
                        <span class="bot-runs-name<?= $botStatusTone !== '' ? ' ' . $botStatusTone : ''; ?>"><?= htmlspecialchars($botName, ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="<?= htmlspecialchars($botTypeBadge['class'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($botTypeBadge['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php if ($botStatusLabel !== '') { ?>
                        <span class="bot-runs-status <?= $botStatusTone; ?>"><?= htmlspecialchars($botStatusLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php } ?>
                    </h3>
                    <p class="data-api-portlet-head__subtitle" id="botDagRunsNote">Latest 5 bot runs</p>
                </div>
                <div class="bot-runs-head-actions">
                    <button type="button" class="bot-runs-edit" id="botRunsEditOpen"><?= botRunsActionIcon('edit.svg'); ?>Edit</button>
                    <?php if ($botRunStatus === 0 || $botRunStatus === 5) { ?>
                    <button type="button" class="bot-runs-deploy" id="botRunsDeploy" data-dag-run-id="<?= htmlspecialchars($botDagRunId, ENT_QUOTES, 'UTF-8'); ?>"><?= botRunsActionIcon('code.svg'); ?>Deploy</button>
                    <?php } ?>
                    <?php if ($botRunStatus === 1) { ?>
                    <button type="button" class="bot-deploy-refresh refresh_dag" rel="<?= htmlspecialchars($botDagRunId, ENT_QUOTES, 'UTF-8'); ?>" title="DAG is being created" aria-label="Refresh DAG status">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M20 12a8 8 0 1 1-2.34-5.66" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M20 4v6h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <?php } ?>
                    <button type="button" class="bot-runs-history bot-history" data-bot-id="<?= $botId; ?>" data-bot-name="<?= htmlspecialchars($botName, ENT_QUOTES, 'UTF-8'); ?>"><?= botRunsActionIcon('history.svg'); ?>History</button>
                    <a class="bot-runs-docs" href="<?= site_url('assets/manex-docs/index.html'); ?>" target="_blank" rel="noopener noreferrer"><?= botRunsActionIcon('document-text.svg'); ?>ManEx docs</a>
                    <button type="button" class="bot-runs-test" id="botRunsTest"><?= botRunsActionIcon('play_icon.svg'); ?>Test Run</button>
                    <button type="button" class="bot-runs-refresh" id="botRunsRefresh"><?= botRunsActionIcon('refresh_icon.svg'); ?>Refresh runs</button>
                    <a class="bot-runs-back" href="<?= site_url('admin/bot_api_builder'); ?>"><?= botRunsActionIcon('arrow-left.svg'); ?>Back to bots</a>
                </div>
            </div>
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="botRunsEditPanel" class="bot-runs-edit-panel">
                <form method="post" action="<?= site_url('admin/bot_external_api/store'); ?>" id="botRunsEditForm" autocomplete="off">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="api_url" value="<?= htmlspecialchars($botName, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="edit_file" value="<?= htmlspecialchars($botFile, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="bot_runs_id" value="<?= (int) $botId; ?>">
                    <input type="hidden" name="dag_run_id" value="<?= htmlspecialchars($botDagRunId, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="api_description" id="api_description" value="<?= htmlspecialchars($botDescription, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="api_type" value="<?= htmlspecialchars($botType, ENT_QUOTES, 'UTF-8'); ?>">
                    <textarea name="code" id="botRunsEditCode" hidden></textarea>
                    <div class="data-api-section">
                        <h4 class="data-api-section__title">AI code generation</h4>
                        <p class="data-api-section__hint">Describe the ManEx flow. Generated code starts from data fetched by audit_id, then calls existing ManEx functions. Bot user and linked-audit checks are general validation, not part of this snippet. For-loops are not used. This prompt is saved as the bot description.</p>
                        <?php $this->load->view('dag_creator/ai_panel', array('dag_ai_prompt' => $botDescription)); ?>
                    </div>
                    <div class="data-api-section">
                        <h4 class="data-api-section__title">Code</h4>
                        <p class="data-api-section__hint">Review and edit the DAG frontend snippet before save.</p>
                        <div id="bot-runs-editor"><?= htmlspecialchars($botCode, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                    </div>
                    <div class="form-group mb-0 mt-3">
                        <label class="form-label" for="botRunsVersionComment">Version comment <span class="text-danger">*</span></label>
                        <textarea class="form-control m-input" name="version_comment" id="botRunsVersionComment" placeholder="What changed in this version?" rows="2"></textarea>
                    </div>
                    <div class="bot-runs-edit-actions">
                        <button type="submit" class="bot-history-btn bot-history-btn--primary"><?= botRunsActionIcon('tick-circle.svg'); ?>Save</button>
                        <button type="button" class="bot-history-btn bot-history-btn--ghost" id="botRunsEditCancel"><?= botRunsActionIcon('close_icon.svg'); ?>Cancel</button>
                    </div>
                </form>
            </div>
            <div class="m-portlet__body">
                <p class="bot-runs-help">Open View Log to read the latest task log. From there you can switch the last five tries, rerun the task, and refresh when the new log is ready.</p>
                <div class="bot-runs-table-wrap">
                    <table id="botDagRunsTable">
                        <thead>
                            <tr>
                                <th>Run id</th>
                                <th>State</th>
                                <th>Type</th>
                                <th>Execution</th>
                                <th>Started</th>
                                <th>Ended</th>
                                <th>Duration</th>
                                <th>Log</th>
                            </tr>
                        </thead>
                        <tbody id="botDagRunsBody">
                            <tr class="bot-history-empty"><td colspan="8">Loading bot runs...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div id="botDagRunLogPanel" class="bot-history-code">
                    <div class="bot-history-code-head">
                        <div>
                            <span class="bot-history-kicker">Task log</span>
                            <strong id="botDagRunLogLabel">Log</strong>
                            <p class="bot-dag-log-task-meta" id="botDagRunLogMeta"></p>
                        </div>
                        <div class="bot-history-actions">
                            <select id="botDagTaskSelect" class="bot-dag-try-select" style="display:none;"></select>
                            <select id="botDagTrySelect" class="bot-dag-try-select" aria-label="Task tries"></select>
                            <button type="button" class="bot-history-btn bot-history-btn--run" id="botDagRunRerun"><?= botRunsActionIcon('play_icon.svg'); ?>Rerun</button>
                            <button type="button" class="bot-history-btn bot-history-btn--ghost" id="botDagRunRefresh"><?= botRunsActionIcon('refresh_icon.svg'); ?>Refresh</button>
                            <button type="button" class="bot-history-btn bot-history-btn--ghost" id="botDagRunLogCopy"><?= botRunsActionIcon('document-copy.svg'); ?>Copy log</button>
                        </div>
                    </div>
                    <div id="botDagRunLogView" class="bot-dag-log-view"></div>
                </div>
            </div>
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
                            <button type="button" class="bot-history-btn bot-history-btn--ghost" id="botHistoryCopyCode"><?= botRunsActionIcon('document-copy.svg'); ?>Copy code</button>
                        </div>
                    </div>
                    <div id="bot-history-editor"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.0/ace.js"></script>
<script src="<?= site_url('assets/js/dag-code-generator.js'); ?>?v=20261008runs"></script>
<script>
    function bindDagCharCount(fieldId, counterId) {
        var field = document.getElementById(fieldId);
        var counter = document.getElementById(counterId);
        if (!field || !counter) {
            return;
        }
        var max = parseInt(field.getAttribute('maxlength'), 10);
        if (isNaN(max) || max <= 0) {
            max = 1000;
        }
        var updateCount = function() {
            if (field.value.length > max) {
                field.value = field.value.slice(0, max);
            }
            counter.textContent = field.value.length + ' / ' + max;
        };
        field.addEventListener('input', updateCount);
        updateCount();
    }
    bindDagCharCount('dag-ai-prompt', 'dag-ai-prompt-count');
</script>
<script>
    var botRunsBotId = String($('#botRunsPage').attr('data-bot-id') || '');
    var botRunsEditor = null;
    var originalBotRunsCode = <?= json_encode($botCode, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); ?>;
    if (typeof originalBotRunsCode !== 'string') {
        originalBotRunsCode = '';
    }

    function ensureBotRunsEditor() {
        if (botRunsEditor) {
            return botRunsEditor;
        }
        botRunsEditor = ace.edit('bot-runs-editor');
        window.dagAceEditor = botRunsEditor;
        botRunsEditor.setTheme('ace/theme/monokai');
        botRunsEditor.session.setMode('ace/mode/python');
        botRunsEditor.setOptions({
            fontSize: '14px',
            showPrintMargin: false
        });
        botRunsEditor.session.setUseWrapMode(true);
        botRunsEditor.setValue(originalBotRunsCode, -1);
        return botRunsEditor;
    }

    function paintBotRunsEditor() {
        var editor = ensureBotRunsEditor();
        if (editor.getValue() === '' && originalBotRunsCode !== '') {
            editor.setValue(originalBotRunsCode, -1);
        }
        editor.resize(true);
        if (editor.renderer && editor.renderer.updateFull) {
            editor.renderer.updateFull();
        }
        editor.gotoLine(1, 0, false);
        return editor;
    }

    function openBotRunsEditor() {
        $('#botRunsEditPanel').addClass('is-open');
        paintBotRunsEditor();
        window.setTimeout(paintBotRunsEditor, 0);
        var panel = document.getElementById('botRunsEditPanel');
        if (panel && panel.scrollIntoView) {
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function closeBotRunsEditor() {
        $('#botRunsEditPanel').removeClass('is-open');
        $('#botRunsVersionComment').removeClass('is-invalid');
        $('#botRunsVersionCommentError').remove();
    }

    $(document).on('click', '#botRunsEditOpen', function() {
        if ($('#botRunsEditPanel').hasClass('is-open')) {
            closeBotRunsEditor();
            return;
        }
        openBotRunsEditor();
    });

    $(document).on('click', '#botRunsEditCancel', function() {
        closeBotRunsEditor();
    });

    $('#botRunsEditForm').on('submit', function(e) {
        var code = ensureBotRunsEditor().getValue();
        document.getElementById('botRunsEditCode').value = code;
        var promptText = $.trim($('#dag-ai-prompt').val());
        if (promptText !== '') {
            $('#api_description').val(promptText.substring(0, 1000));
        }
        var comment = $.trim($('#botRunsVersionComment').val());
        $('#botRunsVersionComment').removeClass('is-invalid');
        $('#botRunsVersionCommentError').remove();
        if (code !== originalBotRunsCode && comment === '') {
            e.preventDefault();
            $('#botRunsVersionComment').addClass('is-invalid').focus();
            $('#botRunsVersionComment').after('<p id="botRunsVersionCommentError" class="text-danger mt-2 mb-0">Add a comment before saving this version.</p>');
        }
    });

    $(document).on('click', '.refresh_dag', function() {
        location.reload();
    });

    $(document).on('click', '#botRunsDeploy', function() {
        var dagId = $(this).attr('data-dag-run-id');
        var $btn = $(this);
        if (typeof dagId === 'undefined' || dagId === '') {
            return;
        }
        $btn.prop('disabled', true);
        $.ajax({
            url: site_url + 'admin/DataApiController/deployBotAPI',
            type: 'post',
            data: {
                dag_run_id: dagId
            },
            complete: function() {
                location.reload();
            }
        });
    });

    function escapeBotHistoryText(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    function copyTextToClipboard(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text);
        }
        return $.Deferred(function(deferred) {
            var area = document.createElement('textarea');
            area.value = text;
            document.body.appendChild(area);
            area.select();
            try {
                document.execCommand('copy');
                deferred.resolve();
            } catch (error) {
                deferred.reject(error);
            }
            document.body.removeChild(area);
        }).promise();
    }

    var botHistoryEditor = null;
    var botHistoryCode = '';
    var botHistoryViewId = 0;

    function botRunsActionIcon(file) {
        return '<img src="' + site_url + 'assets/image_used/' + file + '" alt="" class="bot-runs-btn-icon" aria-hidden="true">';
    }

    function botRunsButtonLabel($button, file, label) {
        $button.html(botRunsActionIcon(file) + label);
    }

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
                + '<button type="button" class="bot-history-btn bot-history-btn--view bot-history-view" data-history-id="' + escapeBotHistoryText(item.id) + '" data-version="' + escapeBotHistoryText(item.version) + '">' + botRunsActionIcon('view.svg') + 'View code</button>'
                + '<button type="button" class="bot-history-btn bot-history-btn--ghost bot-history-copy" data-history-id="' + escapeBotHistoryText(item.id) + '" data-version="' + escapeBotHistoryText(item.version) + '">' + botRunsActionIcon('document-copy.svg') + 'Copy code</button>'
                + '</div></td>'
                + '</tr>';
        });
        $('#botHistoryBody').html(html);
    }

    function showBotHistoryCode(code, version, historyId) {
        botHistoryCode = code || '';
        botHistoryViewId = historyId;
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
        botRunsButtonLabel($button, 'document-copy.svg', 'Copied!');
        setTimeout(function() {
            botRunsButtonLabel($button, 'document-copy.svg', label);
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

    $('#botHistoryModal').appendTo('body');

    $(document).on('click', '.bot-history', function(e) {
        e.preventDefault();
        var historyBotId = $(this).attr('data-bot-id');
        var historyBotName = $(this).attr('data-bot-name') || 'Bot';
        $('#botHistoryTitle').text('History — ' + historyBotName);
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
            data: { bot_id: historyBotId },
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

    function dagRunStateClass(state) {
        var key = String(state || '').toLowerCase();
        if (key === 'success') {
            return 'bot-dag-run-state--success';
        }
        if (key === 'failed' || key === 'upstream_failed') {
            return 'bot-dag-run-state--failed';
        }
        if (key === 'running') {
            return 'bot-dag-run-state--running';
        }
        return 'bot-dag-run-state--queued';
    }

    function formatDagRunDateCell(value) {
        var text = String(value || '').trim();
        if (text === '' || text === '—') {
            return '<span class="bot-dag-run-date">—</span>';
        }
        var parts = text.split(' | ');
        if (parts.length === 2) {
            return '<span class="bot-dag-run-date"><em>' + escapeBotHistoryText(parts[0]) + '</em><small>' + escapeBotHistoryText(parts[1]) + '</small></span>';
        }
        return '<span class="bot-dag-run-date">' + escapeBotHistoryText(text) + '</span>';
    }

    function renderDagRunRows(items) {
        if (!items || !items.length) {
            $('#botDagRunsBody').html('<tr class="bot-history-empty"><td colspan="8">No bot runs were found.</td></tr>');
            return;
        }
        var html = '';
        items.forEach(function(item) {
            var runId = item.dag_run_id || '';
            var state = item.state || '';
            html += '<tr>'
                + '<td><span class="bot-dag-run-id" title="' + escapeBotHistoryText(runId) + '">' + escapeBotHistoryText(runId) + '</span></td>'
                + '<td><span class="bot-dag-run-state ' + dagRunStateClass(state) + '">' + escapeBotHistoryText(state || 'unknown') + '</span></td>'
                + '<td>' + escapeBotHistoryText(item.run_type || '—') + '</td>'
                + '<td>' + formatDagRunDateCell(item.execution_date) + '</td>'
                + '<td>' + formatDagRunDateCell(item.start_date) + '</td>'
                + '<td>' + formatDagRunDateCell(item.end_date) + '</td>'
                + '<td>' + escapeBotHistoryText(item.duration || '—') + '</td>'
                + '<td><button type="button" class="bot-history-btn bot-history-btn--view bot-dag-run-log-btn" data-dag-run-id="' + escapeBotHistoryText(runId) + '">' + botRunsActionIcon('view.svg') + 'View Log</button></td>'
                + '</tr>';
        });
        $('#botDagRunsBody').html(html);
    }

    function tryDecodeJsonLogString(text) {
        if (text.charAt(0) !== '"' && text.charAt(0) !== '[') {
            return text;
        }
        try {
            var decoded = JSON.parse(text);
            if (typeof decoded === 'string') {
                return decoded;
            }
            if (Array.isArray(decoded)) {
                return decoded.join('\n');
            }
        } catch (error) {
            return text;
        }
        return text;
    }

    function normalizeDagLogText(raw) {
        var text = tryDecodeJsonLogString(String(raw || ''));
        text = text.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
        var literalBreaks = (text.match(/\\n/g) || []).length;
        var realBreaks = (text.match(/\n/g) || []).length;
        if (literalBreaks > 0 && literalBreaks >= realBreaks) {
            text = text.replace(/\\r\\n/g, '\n').replace(/\\n/g, '\n').replace(/\\t/g, '\t');
        }
        return extractDagTaskBodyLog(text);
    }

    function dagLogGroupTitle(line) {
        var text = String(line);
        var match = text.match(/::group::\s*(.+?)\s*$/) || text.match(/(?:^|[\s-])start::\s*(.+?)\s*$/i);
        if (!match) {
            return '';
        }
        return String(match[1]).replace(/\s*=+\s*$/, '').trim();
    }

    function dagLogIsGroupEnd(line) {
        return /::endgroup::|(?:^|[\s-])end::\s*$/i.test(line);
    }

    function dagLogGroupSection(title) {
        if (/^\s*pre[- ]?(task[- ]?)?execut/i.test(title)) {
            return 'pre';
        }
        if (/^\s*post[- ]?(task[- ]?)?execut/i.test(title)) {
            return 'post';
        }
        return 'body';
    }

    function extractDagGroupedBodyLog(text) {
        var kept = [];
        var skipDepth = 0;
        String(text).split('\n').forEach(function(line) {
            var title = dagLogGroupTitle(line);
            if (title) {
                if (skipDepth > 0) {
                    skipDepth += 1;
                    return;
                }
                if (dagLogGroupSection(title) !== 'body') {
                    skipDepth = 1;
                    return;
                }
                kept.push(line);
                return;
            }
            if (dagLogIsGroupEnd(line)) {
                if (skipDepth > 0) {
                    skipDepth -= 1;
                    return;
                }
                kept.push(line);
                return;
            }
            if (skipDepth === 0) {
                kept.push(line);
            }
        });
        return kept.join('\n');
    }

    function dagLogLineIsFrameworkChrome(line) {
        var text = String(line).trim();
        if (text === '') {
            return false;
        }
        if (text.indexOf('***') === 0) {
            return true;
        }
        if (/\{(taskinstance|local_task_job(?:_runner)?|standard_task_runner|task_command|dagbag)\.py:\d+\}/i.test(text)) {
            return true;
        }
        return /\b(Dependencies all met|Starting attempt|Exporting (the following )?env vars|Marking task as|Task exited with return code|downstream tasks scheduled)\b/i.test(text);
    }

    function extractDagHeuristicBodyLog(text) {
        var lines = String(text).split('\n');
        var start = 0;
        var end = lines.length;
        while (start < end && (lines[start].trim() === '' || dagLogLineIsFrameworkChrome(lines[start]))) {
            start += 1;
        }
        while (end > start && (lines[end - 1].trim() === '' || dagLogLineIsFrameworkChrome(lines[end - 1]))) {
            end -= 1;
        }
        return lines.slice(start, end).join('\n');
    }

    function extractDagTaskBodyLog(text) {
        if (String(text).trim() === '') {
            return text;
        }
        var body = /::group::\s*(pre|post)/i.test(text)
            ? extractDagGroupedBodyLog(text)
            : extractDagHeuristicBodyLog(text);
        body = body.replace(/^\n+|\n+$/g, '');
        return body.trim() === '' ? 'No task body log was returned.' : body;
    }

    function splitDagLogLines(text) {
        var lines = text.split('\n');
        if (lines.length > 1) {
            return lines;
        }
        return text.split(/(?=\[\d{4}-\d{2}-\d{2})/);
    }

    function dagLogLevelClass(level) {
        var key = String(level || '').toUpperCase();
        if (key === 'ERROR' || key === 'CRITICAL' || key === 'FATAL') {
            return 'is-error';
        }
        if (key === 'WARNING' || key === 'WARN') {
            return 'is-warn';
        }
        if (key === 'INFO') {
            return 'is-info';
        }
        if (key === 'DEBUG') {
            return 'is-debug';
        }
        return '';
    }

    function parseDagLogLine(line) {
        var match = String(line).match(/^\[([^\]]+)\]\s*(?:\{([^}]*)\}\s+)?([A-Z]+)\s+-\s(.*)$/);
        if (!match) {
            return null;
        }
        return { time: match[1], loc: match[2] || '', level: match[3], message: match[4] };
    }

    function appendLogText(parent, className, value) {
        var node = document.createElement('span');
        node.className = className;
        node.textContent = value;
        parent.appendChild(node);
    }

    function buildDagLogLineEl(line) {
        if (dagLogIsGroupEnd(line) || dagLogGroupTitle(line)) {
            return null;
        }
        var row = document.createElement('div');
        if (line === '') {
            row.className = 'bot-dag-log-line is-blank';
            row.textContent = '\u00a0';
            return row;
        }
        if (/^===== .+ =====\s*$/.test(line)) {
            row.className = 'bot-dag-log-line is-section';
            row.textContent = line.replace(/^===== | =====$/g, '');
            return row;
        }
        var parsed = parseDagLogLine(line);
        if (!parsed) {
            row.className = 'bot-dag-log-line is-plain';
            row.textContent = line;
            return row;
        }
        var levelClass = dagLogLevelClass(parsed.level);
        row.className = 'bot-dag-log-line' + (levelClass ? ' ' + levelClass : '');
        if (/\[STEP\s+\d+\]/i.test(parsed.message)) {
            row.classList.add('is-step');
        }
        var time = document.createElement('span');
        time.className = 'bot-dag-log-time';
        time.textContent = '[' + parsed.time + ']';
        var msg = document.createElement('span');
        msg.className = 'bot-dag-log-msg';
        if (parsed.loc) {
            appendLogText(msg, 'bot-dag-log-loc', '{' + parsed.loc + '} ');
        }
        appendLogText(msg, 'bot-dag-log-level ' + levelClass, parsed.level);
        msg.appendChild(document.createTextNode(' - ' + parsed.message));
        row.appendChild(time);
        row.appendChild(msg);
        return row;
    }

    function buildDagLogGroupEl(title, bodyLines) {
        var wrap = document.createElement('details');
        wrap.className = 'bot-dag-log-group';
        var summary = document.createElement('summary');
        summary.className = 'bot-dag-log-group__toggle';
        var mark = document.createElement('span');
        mark.className = 'bot-dag-log-group__mark';
        mark.setAttribute('aria-hidden', 'true');
        var label = document.createElement('span');
        label.className = 'bot-dag-log-group__title';
        label.textContent = title;
        summary.appendChild(mark);
        summary.appendChild(label);
        var body = document.createElement('div');
        body.className = 'bot-dag-log-group__body';
        bodyLines.forEach(function(line) {
            var row = buildDagLogLineEl(line);
            if (row) {
                body.appendChild(row);
            }
        });
        wrap.appendChild(summary);
        wrap.appendChild(body);
        return wrap;
    }

    function takeDagLogGroup(lines, start) {
        var title = dagLogGroupTitle(lines[start]);
        if (!title || dagLogGroupSection(title) !== 'body') {
            return null;
        }
        var body = [];
        var index = start + 1;
        while (index < lines.length && !dagLogIsGroupEnd(lines[index])) {
            body.push(lines[index]);
            index += 1;
        }
        if (index < lines.length && dagLogIsGroupEnd(lines[index])) {
            index += 1;
        }
        return { title: title, body: body, next: index };
    }

    function renderDagRunLogInto(view, raw) {
        if (!view) {
            return;
        }
        var text = normalizeDagLogText(raw);
        view.setAttribute('data-log', text);
        view.innerHTML = '';
        if (text.trim() === '') {
            view.innerHTML = '<p class="bot-dag-log-empty">No log content was returned.</p>';
            return;
        }
        var fragment = document.createDocumentFragment();
        var lines = splitDagLogLines(text);
        var index = 0;
        while (index < lines.length) {
            var group = takeDagLogGroup(lines, index);
            if (group) {
                fragment.appendChild(buildDagLogGroupEl(group.title, group.body));
                index = group.next;
                continue;
            }
            var row = buildDagLogLineEl(lines[index]);
            if (row) {
                fragment.appendChild(row);
            }
            index += 1;
        }
        view.appendChild(fragment);
    }

    var botLogContext = { dagRunId: '', taskId: '', tryNumber: 1, tasks: [] };

    function currentLogTask() {
        var found = null;
        botLogContext.tasks.forEach(function(item) {
            if (item.task_id === botLogContext.taskId) {
                found = item;
            }
        });
        return found;
    }

    function latestTryNumber(task) {
        if (!task) {
            return 1;
        }
        if (task.try_number) {
            return Number(task.try_number);
        }
        if (task.tries && task.tries.length) {
            return Number(task.tries[task.tries.length - 1]);
        }
        return 1;
    }

    function latestTryOptions(tries, selected) {
        var list = (tries && tries.length ? tries.slice() : []).map(Number);
        var current = Number(selected || 1);
        if (list.indexOf(current) === -1) {
            list.push(current);
        }
        if (!list.length) {
            list = [1];
        }
        list.sort(function(left, right) {
            return left - right;
        });
        return list.length > 5 ? list.slice(list.length - 5) : list;
    }

    function fillTryDropdown(tries, selected) {
        var options = '';
        latestTryOptions(tries, selected).forEach(function(tryNumber) {
            options += '<option value="' + escapeBotHistoryText(tryNumber) + '"' + (Number(tryNumber) === Number(selected) ? ' selected' : '') + '>Try ' + escapeBotHistoryText(tryNumber) + '</option>';
        });
        $('#botDagTrySelect').html(options);
    }

    function paintLogHeader() {
        var task = currentLogTask();
        $('#botDagRunLogLabel').text(botLogContext.taskId || 'Log');
        var meta = 'Try ' + botLogContext.tryNumber;
        if (task && task.state) {
            meta += ' · ' + task.state;
        }
        if (task && task.duration) {
            meta += ' · ' + task.duration;
        }
        $('#botDagRunLogMeta').text(meta);
        fillTryDropdown(task && task.tries ? task.tries : [botLogContext.tryNumber], botLogContext.tryNumber);
        if (botLogContext.tasks.length > 1) {
            var taskOptions = '';
            botLogContext.tasks.forEach(function(item) {
                taskOptions += '<option value="' + escapeBotHistoryText(item.task_id) + '"' + (item.task_id === botLogContext.taskId ? ' selected' : '') + '>' + escapeBotHistoryText(item.task_id) + '</option>';
            });
            $('#botDagTaskSelect').html(taskOptions).show();
        } else {
            $('#botDagTaskSelect').hide();
        }
    }

    function applyLogTasks(dagRunId, items, preferredTaskId, preferredTry) {
        botLogContext.dagRunId = dagRunId;
        botLogContext.tasks = items || [];
        var first = botLogContext.tasks[0] || { task_id: preferredTaskId || '', try_number: 1, tries: [1] };
        var selected = first;
        botLogContext.tasks.forEach(function(item) {
            if (preferredTaskId && item.task_id === preferredTaskId) {
                selected = item;
            }
        });
        botLogContext.taskId = selected.task_id || '';
        botLogContext.tryNumber = preferredTry ? Number(preferredTry) : latestTryNumber(selected);
        if (selected.tries && selected.tries.indexOf(botLogContext.tryNumber) === -1) {
            selected.tries = selected.tries.concat([botLogContext.tryNumber]);
        }
        paintLogHeader();
    }

    function loadCurrentTryLog() {
        var view = document.getElementById('botDagRunLogView');
        if (!view || !botLogContext.taskId) {
            return;
        }
        view.innerHTML = '<p class="bot-dag-log-empty">Loading log...</p>';
        $.ajax({
            url: site_url + 'admin/bot_external_api/dag_run_task_log',
            type: 'post',
            dataType: 'json',
            data: {
                bot_id: botRunsBotId,
                dag_run_id: botLogContext.dagRunId,
                task_id: botLogContext.taskId,
                try_number: botLogContext.tryNumber
            },
            success: function(result) {
                if (!result || !result.success) {
                    renderDagRunLogInto(view, (result && result.message) ? result.message : 'Unable to load this log.');
                    return;
                }
                renderDagRunLogInto(view, result.log || 'No log content was returned.');
            },
            error: function() {
                renderDagRunLogInto(view, 'Unable to load this log.');
            }
        });
    }

    function loadDagRunLog(dagRunId, $button, preferredTry) {
        $('#botDagRunLogPanel').addClass('is-open');
        $('#botDagRunLogLabel').text(dagRunId || 'Log');
        $('#botDagRunLogMeta').text('Loading the latest task log...');
        var view = document.getElementById('botDagRunLogView');
        if (view) {
            view.innerHTML = '<p class="bot-dag-log-empty">Loading log...</p>';
        }
        $.ajax({
            url: site_url + 'admin/bot_external_api/dag_run_tasks',
            type: 'post',
            dataType: 'json',
            data: { bot_id: botRunsBotId, dag_run_id: dagRunId },
            success: function(result) {
                if ($button) {
                    $button.prop('disabled', false);
                }
                if (!result || !result.success || !result.items || !result.items.length) {
                    renderDagRunLogInto(view, (result && result.message) ? result.message : 'No tasks were found for this run.');
                    return;
                }
                applyLogTasks(dagRunId, result.items, botLogContext.taskId, preferredTry);
                loadCurrentTryLog();
            },
            error: function() {
                if ($button) {
                    $button.prop('disabled', false);
                }
                renderDagRunLogInto(view, 'Unable to load this log.');
            }
        });
    }

    function loadBotRuns() {
        $.ajax({
            url: site_url + 'admin/bot_external_api/dag_runs',
            type: 'post',
            dataType: 'json',
            data: { bot_id: botRunsBotId },
            success: function(result) {
                if (!result || !result.success) {
                    $('#botDagRunsNote').text('');
                    $('#botDagRunsBody').html('<tr class="bot-history-empty"><td colspan="8">' + escapeBotHistoryText(result && result.message ? result.message : 'Unable to load bot runs.') + '</td></tr>');
                    return;
                }
                $('#botDagRunsNote').text('Latest 5 bot runs' + (result.dag_id ? ' for ' + result.dag_id : ''));
                renderDagRunRows(result.items || []);
            },
            error: function() {
                $('#botDagRunsNote').text('');
                $('#botDagRunsBody').html('<tr class="bot-history-empty"><td colspan="8">Unable to load bot runs.</td></tr>');
            }
        });
    }

    $(document).on('click', '.bot-dag-run-log-btn', function() {
        var $button = $(this);
        var dagRunId = $button.attr('data-dag-run-id');
        $button.prop('disabled', true);
        $('#botDagRunsBody tr').removeClass('is-active');
        $button.closest('tr').addClass('is-active');
        botLogContext.taskId = '';
        loadDagRunLog(dagRunId, $button);
        var panel = document.getElementById('botDagRunLogPanel');
        if (panel && panel.scrollIntoView) {
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    $(document).on('click', '#botRunsRefresh', function() {
        $('#botDagRunsNote').text('Refreshing...');
        loadBotRuns();
    });

    $(document).on('click', '#botRunsTest', function() {
        var $button = $(this);
        $button.prop('disabled', true);
        botRunsButtonLabel($button, 'play_icon.svg', 'Starting...');
        $.ajax({
            url: site_url + 'admin/bot_external_api/dag_run_test',
            type: 'post',
            dataType: 'json',
            data: { bot_id: botRunsBotId },
            success: function(result) {
                $button.prop('disabled', false);
                botRunsButtonLabel($button, 'play_icon.svg', 'Test Run');
                if (!result || !result.success) {
                    alert((result && result.message) ? result.message : 'Unable to start a test run.');
                    return;
                }
                $('#botDagRunsNote').text('Test run started. Refreshing...');
                loadBotRuns();
            },
            error: function() {
                $button.prop('disabled', false);
                botRunsButtonLabel($button, 'play_icon.svg', 'Test Run');
                alert('Unable to start a test run.');
            }
        });
    });

    $(document).on('change', '#botDagTrySelect', function() {
        botLogContext.tryNumber = Number($(this).val() || 1);
        paintLogHeader();
        loadCurrentTryLog();
    });

    $(document).on('change', '#botDagTaskSelect', function() {
        botLogContext.taskId = $(this).val() || '';
        applyLogTasks(botLogContext.dagRunId, botLogContext.tasks, botLogContext.taskId);
        loadCurrentTryLog();
    });

    $(document).on('click', '#botDagRunRefresh', function() {
        if (!botLogContext.dagRunId) {
            return;
        }
        loadDagRunLog(botLogContext.dagRunId, $(this), botLogContext.tryNumber);
    });

    $(document).on('click', '#botDagRunRerun', function() {
        var $button = $(this);
        if (!botLogContext.dagRunId || !botLogContext.taskId) {
            return;
        }
        $button.prop('disabled', true);
        $.ajax({
            url: site_url + 'admin/bot_external_api/dag_run_rerun',
            type: 'post',
            dataType: 'json',
            data: {
                bot_id: botRunsBotId,
                dag_run_id: botLogContext.dagRunId,
                task_id: botLogContext.taskId
            },
            success: function(result) {
                $button.prop('disabled', false);
                if (!result || !result.success) {
                    alert((result && result.message) ? result.message : 'Unable to rerun this task.');
                    return;
                }
                var nextTry = botLogContext.tryNumber + 1;
                if (result.items && result.items.length) {
                    applyLogTasks(botLogContext.dagRunId, result.items, botLogContext.taskId);
                    nextTry = Math.max(nextTry, latestTryNumber(currentLogTask()));
                }
                var task = currentLogTask();
                if (task) {
                    if (!task.tries) {
                        task.tries = [];
                    }
                    if (task.tries.indexOf(nextTry) === -1) {
                        task.tries.push(nextTry);
                    }
                    task.try_number = nextTry;
                }
                botLogContext.tryNumber = nextTry;
                paintLogHeader();
                renderDagRunLogInto(document.getElementById('botDagRunLogView'), 'Airflow is rerunning this task as Try ' + nextTry + '. Click Refresh when the new log is ready.');
            },
            error: function() {
                $button.prop('disabled', false);
                alert('Unable to rerun this task.');
            }
        });
    });

    $(document).on('click', '#botDagRunLogCopy', function() {
        var $button = $(this);
        var view = document.getElementById('botDagRunLogView');
        var raw = view ? (view.getAttribute('data-log') || '') : '';
        if (!raw) {
            return;
        }
        copyTextToClipboard(raw).then(function() {
            botRunsButtonLabel($button, 'document-copy.svg', 'Copied!');
            setTimeout(function() {
                botRunsButtonLabel($button, 'document-copy.svg', 'Copy log');
            }, 1500);
        }).catch(function() {
            alert('Unable to copy this log.');
        });
    });

    loadBotRuns();
</script>
