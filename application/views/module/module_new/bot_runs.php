<?php
$botId = (int) $bot_id;
$botName = (string) $bot_name;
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
    .bot-runs-page .bot-runs-refresh {
        display: inline-flex;
        align-items: center;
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
    .bot-runs-page .bot-runs-back:hover,
    .bot-runs-page .bot-runs-refresh:hover {
        background: #F4F6FF;
        color: #5570F1;
        border-color: #C9D0F8;
        text-decoration: none;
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
        background: #F4F6FF;
        border-color: #C9D0F8;
        color: #5570F1;
    }
    .bot-runs-page .bot-history-btn--primary {
        border: none;
        color: #fff;
        background: linear-gradient(135deg, #5570F1 0%, #3E56D8 100%);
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
</style>
<div class="data-api-builder-page bot-runs-page" id="botRunsPage" data-bot-id="<?= $botId; ?>">
    <div class="m-content">
        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12 data-api-form-card">
            <div class="data-api-portlet-head">
                <div>
                    <h3 class="data-api-portlet-head__title">Bot Runs — <?= htmlspecialchars($botName, ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p class="data-api-portlet-head__subtitle" id="botDagRunsNote">Latest 5 bot runs</p>
                </div>
                <div class="bot-runs-head-actions">
                    <button type="button" class="bot-runs-refresh" id="botRunsRefresh">Refresh runs</button>
                    <a class="bot-runs-back" href="<?= site_url('admin/bot_api_builder'); ?>">Back to bots</a>
                </div>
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
                            <button type="button" class="bot-history-btn bot-history-btn--primary" id="botDagRunRerun">Rerun</button>
                            <button type="button" class="bot-history-btn bot-history-btn--ghost" id="botDagRunRefresh">Refresh</button>
                            <button type="button" class="bot-history-btn bot-history-btn--ghost" id="botDagRunLogCopy">Copy log</button>
                        </div>
                    </div>
                    <div id="botDagRunLogView" class="bot-dag-log-view"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<script>
    var botRunsBotId = String($('#botRunsPage').attr('data-bot-id') || '');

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
                + '<td><button type="button" class="bot-history-btn bot-history-btn--primary bot-dag-run-log-btn" data-dag-run-id="' + escapeBotHistoryText(runId) + '">View Log</button></td>'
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
        var match = String(line).match(/::group::\s*(.+?)\s*$/);
        if (!match) {
            return '';
        }
        return String(match[1]).replace(/\s*=+\s*$/, '').trim();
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
            if (/::endgroup::/.test(line)) {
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
        if (/::endgroup::/.test(line)) {
            return null;
        }
        var groupTitle = dagLogGroupTitle(line);
        if (groupTitle) {
            if (dagLogGroupSection(groupTitle) !== 'body') {
                return null;
            }
            var groupRow = document.createElement('div');
            groupRow.className = 'bot-dag-log-line is-section';
            groupRow.textContent = groupTitle;
            return groupRow;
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
        splitDagLogLines(text).forEach(function(line) {
            var row = buildDagLogLineEl(line);
            if (row) {
                fragment.appendChild(row);
            }
        });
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
            $button.text('Copied!');
            setTimeout(function() {
                $button.text('Copy log');
            }, 1500);
        }).catch(function() {
            alert('Unable to copy this log.');
        });
    });

    loadBotRuns();
</script>
