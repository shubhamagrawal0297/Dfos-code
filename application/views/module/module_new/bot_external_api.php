<?php
// @maulik@11092024##botapinewmenu
$nameLabel = "BOT";
if($_SERVER['HTTP_HOST'] == 'devn.dfos.co' || $_SERVER['HTTP_HOST'] == 'qa.dfos.co'){
    $burl = "https://qabot.dfos.co:8080/";
} else {
    if($_SERVER['HTTP_HOST'] == HERO_URL){
        $burl = "https://dfosreport.heromotocorp.com:8080/";
    } else {
        $burl = "https://bot.dfos.co:8080/";
    }
}
$isBotEdit = isset($edit_data) && !empty($edit_data);

if (!function_exists('formatBotApiDateTime')) {
    function formatBotApiDateTime($datetime)
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
            return '';
        }

        return date('d M, Y', strtotime($datetime)) . ' | ' . date('h:i A', strtotime($datetime));
    }
}

if (!function_exists('botRunDropdownActions')) {
    function botRunDropdownActions($runStatus)
    {
        $status = (int) $runStatus;
        if ($status === 1) {
            return [[
                'title' => 'Refresh',
                'class' => 'refresh_dag',
                'icon' => 'refresh_icon.svg',
                'target' => '',
            ]];
        }
        if ($status < 2) {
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

        return null;
    }
}
?>
<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<link rel="stylesheet" type="text/css" href="<?= site_url('assets/css/builder-page.css'); ?>">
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
        overflow: auto;
    }
    #botHistoryTable {
        width: 100%;
        margin: 0;
        border: none;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: auto;
    }
    #botHistoryTable th,
    #botHistoryTable td {
        text-transform: none;
        vertical-align: middle;
        border: none;
        border-bottom: 1px solid #E8EAEF;
        padding: 14px 16px;
        color: #45464E;
        font-size: 14px;
        background: #fff;
    }
    #botHistoryTable thead th {
        position: sticky;
        top: 0;
        z-index: 1;
        background: #F8F9FC;
        color: #8B8D97;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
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
        min-width: 220px;
        max-width: 380px;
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
        font-size: 12px;
        font-weight: 700;
    }
    .dfos-bot-modal .bot-history-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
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
    .dfos-bot-modal .bot-history-file {
        display: inline-block;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
        padding: 4px 8px;
        border-radius: 8px;
        background: #F3F4F6;
        color: #45464E;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 12px;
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
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13px;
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
                <h3 class="data-api-portlet-head__title">
                    <?= $isBotEdit ? 'Edit BOT' : 'Create BOT'; ?>
                </h3>
                <p class="data-api-portlet-head__subtitle">Configure bot type, description, and DAG frontend code.</p>
            </div>
            <a href="<?= site_url('admin/builder'); ?>" class="data-api-doc-btn" target="_blank" rel="noopener">Query Builder</a>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__body p-0">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/bot_external_api/store" id="bot_external_api_forms" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="edit_file" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" />
                <input type="hidden" name="dag_run_id" value="<?= isset($edit_data) ? $edit_data->dag_run_id : ''; ?>" />

                <div class="data-api-form-body">
                    <div class="data-api-section">
                        <h4 class="data-api-section__title">Basic information</h4>
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group mb-md-0">
                                <label for="api_url" class="form-label">
                                    Bot Name
                                </label>
                                <input class="form-control m-input" id="api_url" type="text" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" name="api_url" placeholder="Enter Api Name" <?= isset($edit_data) && $edit_data->api_name ? 'disabled' : 'required'; ?>>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group mb-md-0">
                                <label for="bot_type" class="form-label">
                                    Bot Type
                                </label>
                                <select class="form-control m-input m-select2" id="bot_type" name="api_type_main" required="">
                                    <option value="">Select Bot Type</option>
                                    <option value="Process" <?= isset($edit_data) && in_array($edit_data->bot_type, array('On Submission', 'Auto Run') ) ? 'selected' : ''; ?>>Process</option>
                                    <option value="IoT" <?= isset($edit_data) && in_array($edit_data->bot_type, array('IoT','Ems') ) ? 'selected' : ''; ?>>IOT</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 onSelection" style="display: <?= isset($edit_data) && in_array($edit_data->bot_type, array('On Submission', 'Auto Run', 'Iot')) ? 'block' : 'none'; ?>;">
                            <div class="form-group mb-md-0">
                                <label for="type_selection" class="form-label botTypeLabel">
                                    <?= isset($edit_data) && in_array($edit_data->bot_type, array('On Submission', 'Auto Run') ) ? 'Select Process' : (isset($edit_data) && in_array($edit_data->bot_type, array('IoT') ) ? 'Select IoT' : 'Select Process'); ?>
                                </label>
                                <select class="form-control m-input m-select2" id="type_selection" name="api_type" required="">
                                    <option value="">Select Type</option>
                                    <?php
                                    if(isset($edit_data) && in_array($edit_data->bot_type, array('On Submission', 'Auto Run') ) ){
                                        $processTypes = ['On Submission', 'Auto Run'];
                                        foreach($processTypes as $type){
                                            echo '<option value="'.$type.'" '.(isset($edit_data) && $edit_data->bot_type == $type ? 'selected' : '').'>'.$type.'</option>';
                                        }
                                    } elseif(isset($edit_data) && in_array($edit_data->bot_type, array('IoT', 'Ems') ) ){
                                        $iotTypes = ['Ems'];
                                        foreach($iotTypes as $type){
                                            echo '<option value="'.$type.'" '.(isset($edit_data) && $edit_data->bot_type == $type ? 'selected' : '').'>'.$type.'</option>';
                                        }
                                    }?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label class="form-label" for="api_description">Bot Description</label>
                                <textarea class="form-control m-input" name="api_description" id="api_description" maxlength="1000" placeholder="Enter Api Description" rows="3"><?= isset($edit_data) ? htmlspecialchars((string) $edit_data->description, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                <p class="dag-char-count" id="api_description_count" aria-live="polite">0 / 1000</p>
                            </div>
                        </div>
                    </div>
                    </div>

                    <div class="data-api-section">
                        <h4 class="data-api-section__title">AI code generation</h4>
                        <p class="data-api-section__hint">Describe the business use case to draft DAG frontend code, then review each step before using it in the editor.</p>
                            <?php $this->load->view('dag_creator/ai_panel'); ?>
                    </div>

                    <div class="data-api-section">
                            <h4 class="data-api-section__title">Code</h4>
                            <p class="data-api-section__hint">Review and edit the DAG frontend snippet before submit.</p>
                            <div class="form-group mb-0">
                                <label class="form-label sr-only" for="editor">Code</label>
                                <div id="editor"><?= isset($edit_data) ? $edit_data->code : ''; ?></div>
                                <textarea class="form-control m-input" name="code" id="code" placeholder="Enter Code" rows="6" style="display:none;"></textarea>
                            </div>
                            <div class="form-group mb-0 mt-3">
                                <label class="form-label" for="version_comment">Version comment <span class="text-danger">*</span></label>
                                <textarea class="form-control m-input" name="version_comment" id="version_comment" placeholder="What changed in this version?" rows="2" <?= $isBotEdit ? '' : 'required'; ?>></textarea>
                                <p class="data-api-section__hint mb-0 mt-2" id="version_comment_hint">Required for a new bot and whenever the code changes. Shown in History.</p>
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
                <p class="data-api-portlet-head__subtitle">Deploy, edit, and monitor published bots.</p>
            </div>
        </div>
        <div class="m-portlet__body ">
            <table class="table-bordered display" id="sample_1" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th class="bot-name-cell">Name</th>
                        <th class="bot-desc-cell">Descrption</th>
                        <th>Type</th>
                        <th>Created By</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>DAG performance</th>
                        <th>Copy URL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($list as $key => $value):

                            $fileParts = explode('.', $value->name);
                            $fileName = $fileParts[0];
                    ?>
                    <tr>
                        <td>
                            <div class="data-api-action-cell">
                            <div class="dropdown mt-2" style="display: inline-block;">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <?php if($value->run_status == 0) { ?>
                                    <a title="Deployed" class="dropdown-item deployed" rel="<?=$value->dag_run_id;?>"><img src="<?= site_url(); ?>assets/image_used/code.svg?>" alt="Deployed" class="ml-0"> Deploy </a>
                                    <?php } ?>
                                    <?php //if($value->user_id == $this->user_id) { ?>
                                    <a title="Edit" class="dropdown-item editFile" href="<?=site_url();?>admin/bot_api_builder?file=<?=$value->name;?>" rel="<?=$value->name;?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" class="ml-0"> Edit </a>
                                    <a title="History" href="javascript:void(0)" class="dropdown-item bot-history" data-bot-id="<?= (int) $value->id; ?>" data-bot-name="<?= htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8'); ?>"><img src="<?= site_url(); ?>assets/image_used/calendar-edit.svg" alt="History" class="ml-0"> History </a>
                                    <?php //} ?>
                                    <?php if( (int) $value->run_status >= 1 ) { ?>
                                    <a title="Bot Runs" href="<?= site_url('admin/bot_external_api/bot_runs?bot_id=' . (int) $value->id); ?>" class="dropdown-item"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Bot Runs" class="ml-0"> Bot Runs </a>
                                    <?php } ?>
                                    <?php foreach (botRunDropdownActions($value->run_status) as $runControl) { ?>
                                    <a title="<?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>" href="javascript:void(0)" class="dropdown-item <?= htmlspecialchars($runControl['class'], ENT_QUOTES, 'UTF-8'); ?>" rel="<?=$value->dag_run_id?>"<?php if ($runControl['target'] !== '') { ?> data-status="<?= htmlspecialchars($runControl['target'], ENT_QUOTES, 'UTF-8'); ?>"<?php } ?>>
                                        <img src="<?= site_url(); ?>assets/image_used/<?= htmlspecialchars($runControl['icon'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>" class="ml-0">
                                        <?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                    <?php } ?>
                                </div>
                            </div>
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
                        <td><?= $value->bot_type; ?></td>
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
                                <th>File</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="botHistoryBody">
                            <tr class="bot-history-empty"><td colspan="7">Loading history...</td></tr>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.0/ace.js"></script>
<script>
    var editor = ace.edit("editor");
    window.dagAceEditor = editor;
    editor.setTheme("ace/theme/monokai");
    editor.session.setMode("ace/mode/php");

    // Load PHP code into editor
    <?php if(isset($edit_data) && $edit_data->code): ?>
        editor.setValue(`<?php echo str_replace('`', '\`', $edit_data->code); ?>`, -1);
        editor.setOptions({
            fontSize: "14px",
            showPrintMargin: false,
        });
        editor.session.setUseWrapMode(true);
    <?php endif; ?>

    var isNewBotVersion = <?= $isBotEdit ? 'false' : 'true'; ?>;
    var originalBotCode = editor.getValue();

    $('#bot_type').select2({
        placeholder: "Select Bot Type",
        //allowClear: true
    });
    $('#type_selection').select2({
        placeholder: "Select Type",
        //allowClear: true
    });

    $(document).on('change', '#bot_type', function() {
        var selectedType = $(this).val();
        if (selectedType === 'Process') {
            $('#type_selection').html('<option value="">Select Process</option><option value="On Submission">On Submission</option><option value="Auto Run">Auto Run</option>');
            $('#type_selection').prop('required', true);
            $('.botTypeLabel').text('Select Process');
            $('.onSelection').show();
        } else if (selectedType === 'IoT') {
            $('#type_selection').html('<option value="">Select IoT</option><option value="Ems">Ems</option>');
            $('#type_selection').prop('required', true);
            $('.botTypeLabel').text('Select IoT');
            $('.onSelection').show();
        } else {
            $('#type_selection').html('');
            $('#type_selection').prop('required', false);
            $('.onSelection').hide();
        }
    });

    // Before form submit, copy editor content into hidden textarea
    // document.querySelector("form").addEventListener("submit", function() {
    //     document.getElementById("code").value = editor.getValue();
    // });

    $('form').on('submit', function(e) {
        console.log("jQuery submit event fired!");
        //alert("Form submitting via jQuery!");

        e.preventDefault();

        var code = editor.getValue();
        console.log("Editor value retrieved:", code.substring(0, 50) + "...");
        console.log("Full value:", code);

        var comment = $.trim($('#version_comment').val());
        var codeChanged = isNewBotVersion || code !== originalBotCode;
        $('#version_comment').removeClass('is-invalid');
        $('#version_comment_error').remove();
        if (codeChanged && comment === '') {
            $('#version_comment').addClass('is-invalid').focus();
            $('#version_comment_hint').after('<p id="version_comment_error" class="text-danger mt-2 mb-0">Add a comment before saving this version.</p>');
            return;
        }

        document.getElementById("code").value = code;
        this.submit(); // Proceed with form submission
    });
</script>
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
    bindDagCharCount('api_description', 'api_description_count');
    bindDagCharCount('dag-ai-prompt', 'dag-ai-prompt-count');
</script>
<script src="<?= site_url('assets/js/dag-code-generator.js'); ?>?v=20261003count"></script>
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

    $(document).on('click', '.deployed', function() {
        var dag_id = $(this).attr("rel");
        if(typeof dag_id !='undefined'){
            //window.location.href = site_url + "admin/bot_external_api/deployBotApi?dag_run_id=" + dag_id;
            $.ajax({
                url: site_url + "admin/DataApiController/deployBotAPI",
                type: 'post',
                data: {
                    dag_run_id: dag_id,
                },
                success: function(result) {
                    //alert(result);
                    //console.log(result);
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
            $('#botHistoryBody').html('<tr class="bot-history-empty"><td colspan="7">No code history yet.</td></tr>');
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
                + '<td><span class="bot-history-file" title="' + escapeBotHistoryText(item.file_name) + '">' + escapeBotHistoryText(item.file_name) + '</span></td>'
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
        $('#botHistoryBody').html('<tr class="bot-history-empty"><td colspan="7">Loading history...</td></tr>');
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
                    $('#botHistoryBody').html('<tr class="bot-history-empty"><td colspan="7">' + escapeBotHistoryText(result && result.message ? result.message : 'Unable to load history.') + '</td></tr>');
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
                $('#botHistoryBody').html('<tr class="bot-history-empty"><td colspan="7">Unable to load history.</td></tr>');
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
        var dag_id = $(this).attr("rel");
        
        if(typeof dag_id !='undefined'){
            $.ajax({
                url: site_url + "admin/DataApiController/checkDag",
                type: 'post',
                data: {
                    dag_run_id: dag_id,
                },
                success: function(result) {
                    alert(result);
                    location.reload();
                }
            });
        }
    });
</script>