<?php
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-list';
}
$data = !empty($nc_list) ? $nc_list[0] : null;

if (!function_exists('ttm_nc_status_text_color')) {
    function ttm_nc_status_text_color($backgroundColor)
    {
        // UI-only helper: pick a readable text color based on background luminance.
        $color = strtolower(ltrim(trim((string) $backgroundColor), '#'));
        if (!preg_match('/^[0-9a-f]{6}$/', $color)) {
            return '#111827';
        }

        $r = hexdec(substr($color, 0, 2));
        $g = hexdec(substr($color, 2, 2));
        $b = hexdec(substr($color, 4, 2));

        $luminance = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;
        return $luminance > 0.65 ? '#111827' : '#ffffff';
    }
}

if (!function_exists('ttm_nc_status_soft_bg')) {
    function ttm_nc_status_soft_bg($backgroundColor, $mixWithWhite = 0.82)
    {
        // UI-only helper: wash a solid status color into a light transparent tint.
        $color = strtolower(ltrim(trim((string) $backgroundColor), '#'));
        if (!preg_match('/^[0-9a-f]{6}$/', $color)) {
            return '#F1F5F9';
        }

        $r = hexdec(substr($color, 0, 2));
        $g = hexdec(substr($color, 2, 2));
        $b = hexdec(substr($color, 4, 2));
        $t = max(0, min(1, (float) $mixWithWhite));

        $nr = (int) round($r + (255 - $r) * $t);
        $ng = (int) round($g + (255 - $g) * $t);
        $nb = (int) round($b + (255 - $b) * $t);

        return sprintf('#%02x%02x%02x', $nr, $ng, $nb);
    }
}

if (!function_exists('ttm_nc_status_soft_text')) {
    function ttm_nc_status_soft_text($backgroundColor)
    {
        // UI-only helper: darker readable text for light tinted status pills.
        $color = strtolower(ltrim(trim((string) $backgroundColor), '#'));
        if (!preg_match('/^[0-9a-f]{6}$/', $color)) {
            return '#334155';
        }

        $r = hexdec(substr($color, 0, 2));
        $g = hexdec(substr($color, 2, 2));
        $b = hexdec(substr($color, 4, 2));

        // Blend toward a dark slate so text stays readable on soft backgrounds.
        $nr = (int) round($r * 0.35);
        $ng = (int) round($g * 0.35);
        $nb = (int) round($b * 0.35);

        return sprintf('#%02x%02x%02x', $nr, $ng, $nb);
    }
}

if (!function_exists('ttm_nc_approval_answer_cell')) {
    function ttm_nc_approval_answer_cell($details)
    {
        $answer = ($details && isset($details->answer)) ? (string) $details->answer : '';
        if ($answer === '') {
            return '';
        }
        if (!$details || ($details->fvf_main_field_type ?? '') !== 'Attachment') {
            return $answer;
        }

        $links = [];
        foreach (explode(',', $answer) as $file) {
            $file = trim($file);
            if ($file === '') {
                continue;
            }
            $path = IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/answertype_attachment/' . $file;
            $href = htmlspecialchars(site_url() . $path, ENT_QUOTES, 'UTF-8');
            $label = htmlspecialchars($file, ENT_QUOTES, 'UTF-8');
            $links[] = '<a class="ttm-nc-attachment-link" href="' . $href . '" target="_blank" rel="noopener noreferrer">' . $label . '</a>';
        }

        return $links ? implode(', ', $links) : $answer;
    }
}

$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/datatable_custom.css">
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style>
    a:hover { text-decoration: none; }

    .hidden {
        display: none;
    }

    .m-body .m-content.ttm-nc-approval-tabular-page {
        padding: 3px 0 0;
        background: #F2F3F8 !important;
    }

    .ttm-nc-approval-tabular-page .activity-detail-portlet {
        background: transparent;
        border: none;
        box-shadow: none;
        overflow: visible;
        margin-bottom: 0;
    }

    .ttm-nc-approval-tabular-page .activity-detail-portlet > .m-portlet__head.activity-detail-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 16px 18px 14px !important;
        margin-bottom: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .ttm-nc-approval-tabular-page .activity-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }

    .ttm-nc-approval-tabular-page .activity-detail-portlet > .m-portlet__body.activity-detail-body {
        padding: 0 !important;
        background: transparent;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__text {
        min-width: 0;
        flex: 1;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__subtitle {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748B;
        line-height: 1.45;
        word-break: break-word;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        flex-shrink: 0;
        margin-left: auto;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions .nc-detail-action-report-btn,
    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions .nc-detail-dynamic-btn,
    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions .activity-detail-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        height: 38px;
        border-radius: 10px;
        border: 1.5px solid #E2E2E2 !important;
        background: transparent !important;
        box-shadow: none;
        text-decoration: none !important;
        cursor: pointer;
        transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
        flex-shrink: 0;
        padding: 8px 16px !important;
        width: auto !important;
        gap: 8px;
        color: #757575 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        white-space: nowrap;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions .nc-detail-action-report-btn:hover,
    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions .nc-detail-dynamic-btn:hover,
    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions .activity-detail-back-btn:hover {
        background: #F8F8F8 !important;
        border-color: #BDBDBD !important;
        color: #424242 !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.10);
        text-decoration: none !important;
    }

    .ttm-nc-approval-tabular-page .sf-flow-table-area {
        --sf-flow-row-gutter: 12px;
        --sf-flow-section-gap: 18px;
        padding: 0 !important;
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
        margin-bottom: var(--sf-flow-section-gap, 18px);
    }

    .ttm-nc-approval-tabular-page .sf-flow-table-area .dataTables_wrapper {
        display: flex;
        flex-direction: column;
        gap: var(--sf-flow-section-gap, 18px);
        background: transparent;
        border: none;
        box-shadow: none;
        overflow: visible;
    }

    .ttm-nc-approval-tabular-page .sf-flow-table-main {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .ttm-nc-approval-tabular-page .sf-flow-table-main > .sf-flow-table-toolbar,
    .ttm-nc-approval-tabular-page .sf-flow-table-main > .d-flex {
        display: flex !important;
        align-items: center;
        justify-content: flex-start;
        flex-wrap: wrap;
        width: 100%;
        gap: 14px 18px;
        margin: 0 !important;
        padding: 18px 20px 16px var(--sf-flow-row-gutter, 12px);
        border-bottom: 1px solid #eef2f7;
    }

    .ttm-nc-approval-tabular-page .sf-dt-table-panel {
        border: none !important;
        border-radius: 0;
        background: #ffffff;
        box-shadow: none;
        overflow: visible;
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .ttm-nc-approval-tabular-page .sf-dt-table-panel .dataTables_scroll,
    .ttm-nc-approval-tabular-page .sf-dt-table-panel .dataTables_scrollBody {
        border: none !important;
        box-shadow: none;
        flex: 1 1 auto;
        min-height: 0;
    }

    .ttm-nc-approval-tabular-page .sf-dt-table-panel .dataTables_scrollBody {
        overflow-x: auto !important;
        overflow-y: auto !important;
    }

    .ttm-nc-approval-tabular-page .sf-dt-table-panel table.dataTable {
        border: none !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }

    .ttm-nc-approval-tabular-page #sample_1 > thead,
    .ttm-nc-approval-tabular-page #sample_1 thead th,
    .ttm-nc-approval-tabular-page .dataTables_scrollHead thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border: none !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 13px 16px !important;
        vertical-align: middle;
    }

    .ttm-nc-approval-tabular-page .dataTables_scrollBody thead th {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        border: none !important;
        background: transparent !important;
        line-height: 0;
    }

    .ttm-nc-approval-tabular-page #sample_1 thead th.th-status,
    .ttm-nc-approval-tabular-page .dataTables_scrollHead thead th.th-status {
        text-align: center;
    }

    .ttm-nc-approval-tabular-page #sample_1 thead th:first-child,
    .ttm-nc-approval-tabular-page .dataTables_scrollHead thead th:first-child {
        text-align: center !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td {
        padding: 14px 16px !important;
        font-size: 13px;
        font-weight: 400;
        color: #374151;
        line-height: 1.5;
        vertical-align: top !important;
        background: #ffffff !important;
        border: none !important;
        border-bottom: 1px solid #eef2f7 !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-checkbox {
        width: 56px;
        min-width: 56px;
        max-width: 56px;
        text-align: center;
        vertical-align: middle !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-question,
    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-answer,
    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-wrap {
        white-space: normal !important;
        min-width: 180px;
        max-width: 360px;
        word-break: break-word;
        overflow-wrap: anywhere;
        overflow: hidden !important;
    }

    .ttm-nc-approval-tabular-page a.ttm-nc-attachment-link {
        color: #2563eb;
        font-weight: 600;
        text-decoration: underline;
        word-break: break-all;
    }

    .ttm-nc-approval-tabular-page a.ttm-nc-attachment-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-question {
        min-width: 220px;
        max-width: 420px;
        color: #1F2937;
        font-weight: 500;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-answer {
        min-width: 200px;
        max-width: 380px;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-status {
        text-align: center;
        vertical-align: middle !important;
        white-space: nowrap;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-status .ttm-nc-status-pill {
        margin: 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 26px;
        padding: 4px 12px;
        border-radius: 999px;
        border: 1px solid rgba(15, 23, 42, 0.06);
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        box-shadow: none;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody tr:hover td {
        background: #f8fafc !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody tr[style*="background-color"]:hover td {
        filter: brightness(0.98);
    }

    /* Flow-style checkbox (m-checkbox) */
    .ttm-nc-approval-tabular-page .sf-id-cell {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin: 0 !important;
        padding: 0;
        min-height: 28px;
        width: 100%;
    }

    .ttm-nc-approval-tabular-page .sf-id-cell .m-checkbox-list,
    .ttm-nc-approval-tabular-page td.td-checkbox .m-checkbox-list {
        margin: 0;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .ttm-nc-approval-tabular-page .sf-id-cell .m-checkbox,
    .ttm-nc-approval-tabular-page td.td-checkbox .m-checkbox {
        margin: 0;
        padding-left: 24px;
        min-height: 22px;
        line-height: 22px;
    }

    .ttm-nc-approval-tabular-page .sf-id-cell .m-checkbox > span,
    .ttm-nc-approval-tabular-page td.td-checkbox .m-checkbox > span {
        top: 0 !important;
        margin: 0 !important;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        height: 20px;
        width: 20px;
        background: #fff;
    }

    .ttm-nc-approval-tabular-page .sf-id-cell .m-checkbox > input:checked ~ span,
    .ttm-nc-approval-tabular-page td.td-checkbox .m-checkbox > input:checked ~ span {
        background: #3b82f6;
        border-color: #3b82f6;
    }

    .ttm-nc-approval-tabular-page .sf-id-cell .m-checkbox > input:checked ~ span:after,
    .ttm-nc-approval-tabular-page td.td-checkbox .m-checkbox > input:checked ~ span:after {
        border-color: #fff !important;
    }

    .ttm-nc-approval-tabular-page .sf-id-cell .rowCheckbox,
    .ttm-nc-approval-tabular-page .sf-id-cell .selectAllCheckbox,
    .ttm-nc-approval-tabular-page td.td-checkbox .rowCheckbox {
        transform: none !important;
        margin: 0 !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable thead th.th-nc-action,
    .ttm-nc-approval-tabular-page .dataTables_scrollHead thead th.th-nc-action,
    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-nc-action {
        min-width: 140px;
        width: 150px;
        vertical-align: middle !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable thead th.th-nc-remark,
    .ttm-nc-approval-tabular-page .dataTables_scrollHead thead th.th-nc-remark,
    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-nc-remark {
        min-width: 180px;
        width: 200px;
        vertical-align: middle !important;
    }

    .ttm-nc-approval-tabular-page .action-dropdown,
    .ttm-nc-approval-tabular-page .remark-input {
        width: 100%;
        margin: 0;
        border: 1px solid #dbe3ee;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        font-size: 13px;
        box-shadow: none;
    }

    .ttm-nc-approval-tabular-page .action-dropdown {
        height: 36px;
        padding: 0 28px 0 10px;
    }

    .ttm-nc-approval-tabular-page .remark-input {
        min-height: 64px;
        padding: 8px 10px;
        resize: vertical;
    }

    .ttm-nc-approval-tabular-page .sf-id-cell__label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-actions {
        display: none;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 0;
        padding: 16px 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-actions.is-visible {
        display: flex;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        height: 40px;
        padding: 0 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: none;
        transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn--submit {
        background: #2563eb;
        border: 1.5px solid #2563eb;
        color: #ffffff;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn--submit:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.18);
    }

    /* Footer card */
    .ttm-nc-approval-tabular-page .sf-dt-footer {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px 20px;
        width: 100%;
        margin: 0;
        padding: 14px 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        box-sizing: border-box;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer__meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px 18px;
        min-width: 0;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_length,
    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_info {
        display: block !important;
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
        text-align: left;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_length label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-size: 13px;
        font-weight: 500;
        color: #64748b;
        white-space: nowrap;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_length select {
        width: auto !important;
        min-width: 68px;
        height: 36px !important;
        margin: 0 !important;
        padding: 0 30px 0 12px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        background-color: #fff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 10px center !important;
        background-size: 12px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        font-size: 14px !important;
        font-weight: 600;
        color: #334155 !important;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_info {
        position: relative;
        padding-left: 18px !important;
        font-size: 13px;
        font-weight: 500;
        color: #64748b !important;
        line-height: 1.4;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_info::before {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;
        width: 1px;
        height: 22px;
        background: #dbe3ee;
        transform: translateY(-50%);
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate {
        display: inline-flex !important;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        float: none !important;
        margin: 0 0 0 auto !important;
        padding: 0 !important;
        text-align: right;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 36px !important;
        height: 36px !important;
        padding: 0 12px !important;
        margin: 0 !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        background: #fff !important;
        background-image: none !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        color: #475569 !important;
        font-size: 14px !important;
        font-weight: 600;
        line-height: 1;
        text-decoration: none !important;
        cursor: pointer;
        box-sizing: border-box;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.previous,
    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.next {
        min-width: 36px !important;
        padding: 0 !important;
        font-size: 16px;
        font-weight: 500;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.current,
    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.current:hover {
        background: #ffffff !important;
        border-color: #dbe3ee !important;
        color: #2563eb !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        color: #1e293b !important;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.disabled,
    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.disabled:hover {
        opacity: 0.42;
        cursor: not-allowed;
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        box-shadow: none !important;
    }

    .ttm-nc-approval-tabular-page .sf-dt-footer .dataTables_paginate .ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 36px;
        padding: 0 4px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Search toolbar */
    .ttm-nc-approval-tabular-page .dataTables_wrapper > .d-flex,
    .ttm-nc-approval-tabular-page .sf-flow-table-main > .sf-flow-table-toolbar {
        justify-content: flex-start !important;
        align-items: center !important;
    }

    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter,
    .ttm-nc-approval-tabular-page .sf-flow-table-main .dataTables_filter {
        float: none !important;
        margin: 0 !important;
        text-align: left !important;
    }

    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter label,
    .ttm-nc-approval-tabular-page #sample_1_filter label {
        position: relative !important;
        display: block !important;
        width: 100%;
        max-width: 320px;
        margin: 0 !important;
    }

    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter img,
    .ttm-nc-approval-tabular-page #sample_1_filter img {
        display: none !important;
    }

    .ttm-nc-approval-tabular-page #sample_1_filter input[type="search"],
    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"] {
        box-sizing: border-box !important;
        width: 260px !important;
        min-width: 260px !important;
        height: 40px !important;
        padding: 0 16px 0 48px !important;
        margin: 0 !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        background-color: #fff !important;
        background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
        background-repeat: no-repeat !important;
        background-position: 16px center !important;
        background-size: 16px 16px !important;
        font-size: 14px !important;
        color: #1f2937 !important;
    }

    .ttm-nc-approval-tabular-page #sample_1_filter input[type="search"]::placeholder,
    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"]::placeholder {
        color: #94a3b8;
    }

    .ttm-nc-approval-tabular-page #sample_1_filter input[type="search"]:focus,
    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"]:focus {
        outline: none;
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    @media (max-width: 767px) {
        .m-body .m-content.ttm-nc-approval-tabular-page {
            padding: 16px 12px;
        }

        .ttm-nc-approval-tabular-page .ttm-nc-detail-header {
            flex-direction: column;
            align-items: stretch;
        }

        .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions {
            margin-left: 0;
            justify-content: flex-start;
        }

        .ttm-nc-approval-tabular-page .ttm-nc-bulk-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn {
            width: 100%;
        }
    }
</style>
<script>document.body.classList.add('activity-page-ui', 'sf-flow-page', 'ttm-nc-approval-tabular-page');</script>
<div class="m-content sf-flow-page ttm-nc-approval-tabular-page">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet rounded-12">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="ttm-nc-detail-header">
                    <div class="ttm-nc-detail-header__text">
                        <h1 class="ttm-nc-detail-header__title">NC Audit List Details</h1>
                        <?php if ($data && !empty($data->form_name)) { ?>
                            <p class="ttm-nc-detail-header__subtitle"><?= $data->form_name ?></p>
                        <?php } ?>
                    </div>
                    <div class="ttm-nc-detail-header__actions">
                        <?php
                        if ($dynamic_button) {
                            foreach ($dynamicButtonData as $dynamic_button_data) {
                                ?>
                                <a target="<?= $dynamic_button_data->disp_new_tab == 0 ? '_self' : '_blank' ?>" rel="noopener noreferrer" class="nc-detail-dynamic-btn" href="<?= $dynamic_button_data->button_url ?>"><?= $dynamic_button_data->button_name ?></a>
                                <?php
                            }
                        }
                        if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                            $selectedModuleId = $this->module_id;
                            $moduleDepartment = $this->db->query("SELECT module_department FROM modules WHERE module_id = ($selectedModuleId)")->row();
                            if ($moduleDepartment) {
                                $modDept = $moduleDepartment->module_department;
                                if (in_array($modDept, [2])) {
                                    ?>
                                    <a target="_blank" rel="noopener noreferrer" class="nc-detail-action-report-btn" href="https://dfos.heromotocorp.com/dfos/admin/bold-report/view?reporturl=https://dfosreport.heromotocorp.com/reporting/site/site1/reports/252650af-d38c-4c7e-a88d-777ebd04246d/Hero_moto_corp/Hero%20Action%20Plan%20report?audit_id=<?= $audit_id ?>">Action Report</a>
                                    <?php
                                }
                            }
                        }
                        ?>
                        <a href="<?= $backUrl ?>" class="activity-detail-back-btn">
                            <span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body activity-detail-body">
            <?php $this->load->view('layout/flash_messages'); ?>
            <div id="tabular-view">
                <form action="<?= site_url(); ?>admin/web/formviaform/auditStatus" method="post">
                    <div class="sf-flow-table-area sf-flow-table-area--loading" id="nc_approval_table_container">
                        <div id="nc_approval_table_skeleton" class="sf-flow-table-skeleton" aria-hidden="true">
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                        </div>
                        <table id="sample_1" class="nclist_datatable display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="sf-id-cell sf-id-cell--head">
                                            <div class="m-checkbox-list">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="" class="selectAllCheckbox" id="selectAll" title="Select All">
                                                    <span></span>
                                                </label>
                                            </div>
                                            <span class="sf-id-cell__label">Select</span>
                                        </div>
                                    </th>
                                    <th class="th-nc-action">Action</th>
                                    <th class="th-nc-remark">Remark</th>
                                    <th><?= $dynamic_labels->app_question ? $dynamic_labels->app_question : 'Question' ?></th>
                                    <?php
                                    //@mitesh@11022026#AnswerRemarkColumn
                                    if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                                        ?>
                                        <th>Process No</th>
                                        <?php
                                    }
                                    ?>
                                    <?php if ($data && $data->answer !== '') { ?>
                                        <th><?= $dynamic_labels->app_answer ? $dynamic_labels->app_answer : 'Answer';  ?></th>
                                    <?php } ?>
                                    <!-- @mitesh@10022026#AnswerRemarkColumn -->
                                    <th><?= ($_SERVER['HTTP_HOST'] == HERO_URL) ? 'NC Observation' : 'Answer Remark'; ?></th>
                                    <?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
                                        <th><?= $dynamic_labels->submitted_by_list ?></th>
                                    <?php } ?>
                                    <?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
                                        <th><?= $dynamic_labels->audit_date_list ?></th>
                                    <?php } ?>
                                    <?php
                                    if (!empty($nc_list) && $nc_list[0]->nc_form_id != '') {
                                        $this->db->select("fvf_main_field_name");
                                        $this->db->from('form_via_form_main_fields');
                                        $this->db->where('fvf_main_form_id', $nc_list[0]->nc_form_id);
                                        $query = $this->db->get();
                                        $closureFormQuestions = $query->result();
                                        $questionNumRows = $query->num_rows();
                                        foreach ($closureFormQuestions as $row) { ?>
                                            <th><?php echo $row->fvf_main_field_name; ?></th>
                                        <?php }
                                    } ?>
                                    <th class="th-status">NC Closure Status</th>
                                    <th class="th-status">Sent for Approval Status</th>
                                    <th class="th-status">Approval Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1;
                                foreach ($nc_list as $data) :

                                    $moduleId = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", array("fvf_main_ans_id" => $data->fvf_main_form_id))[0] ?? "";

                                    $this->db->select("a.fvf_main_audit_id,ans.*");
                                    $this->db->from('form_via_form_main_audits a');
                                    $this->db->join('form_via_form_main_audit_answers ans', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
                                    $this->db->where('nc_id', $data->answer_id);
                                    $this->db->order_by('a.fvf_main_audit_id', 'DESC');
                                    $query = $this->db->get();
                                    $auditDetails1 = $query->result();
                                    $numRows = $query->num_rows();
                                    ?>
                                    <tr style="<?php
                                    if ($data->process_cate_auditcolor != "") {
                                        echo "background-color: $data->process_cate_auditcolor;";
                                    } else {
                                        if ($data->task_status == 1) {
                                            //echo "background-color: #ffc107;";
                                        } elseif ($data->task_status == 2) {
                                            //echo "background-color: #28a745;";
                                        }
                                    }
                                    ?>color:black;">
                                        <td class="td-checkbox">
                                            <?php if ($data->show_checkbox == 1) { ?>
                                                <div class="m-checkbox-list">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" name="approveAudit[]" class="rowCheckbox" id="approveAudit<?= $i ?>" onclick="checkBox()" value="<?php echo $data->answer_id; ?>">
                                                        <span></span>
                                                    </label>
                                                </div>
                                            <?php } ?>
                                            <input type="hidden" name="userId" value="<?php echo $data->user_id; ?>">
                                        </td>
                                        <td class="td-nc-action">
                                            <?php if ($data->show_checkbox == 1) { ?>
                                                <select class="form-control action-dropdown" name="action_dropdown[<?= $data->answer_id ?>]" data-id="<?= $data->answer_id ?>" style="display:none;">
                                                    <option value="" selected disabled>Select</option>
                                                    <option value="Approve">Approve</option>
                                                    <option value="Reject">Reject</option>
                                                </select>
                                            <?php } ?>
                                        </td>
                                        <td class="td-nc-remark">
                                            <?php if ($data->show_checkbox == 1) { ?>
                                                <textarea class="form-control remark-input" name="remark_input[<?= $data->answer_id ?>]" id="remark_<?= $data->answer_id ?>" style="display:none;" disabled placeholder="Rejection Remark"><?= $data->answer_remark ?? ''; ?></textarea>
                                            <?php } ?>
                                        </td>
                                        <td class="td-question"><?= $data->question_name ?></td>
                                        <?php
                                        if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                                            $sectionName = $data->fvf_section_name ?? '';
                                            $sectionName = explode("-", $sectionName);
                                            $processNo = isset($sectionName[0]) ? trim($sectionName[0]) : "-";
                                            ?>
                                            <td><?= is_numeric($processNo) ? $processNo : '-'; ?></td>
                                            <?php
                                        }
                                        ?>
                                        <?php if ($data->answer !== '') { ?>
                                            <td class="td-answer"><?= $data->answer ?></td>
                                        <?php } ?>
                                        <!-- @mitesh@10022026-#AnswerRemarkColumn -->
                                        <td class="td-wrap"><?= $data->answer_remark ?? ''; ?></td>
                                        <?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
                                            <td><?= $data->audited_by ?></td>
                                        <?php } ?>
                                        <?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
                                            <td><?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?></td>
                                        <?php } ?>
                                        <?php
                                        $statusText = '';
                                        $backgroundColor = '';

                                        if ($data->process_cate_auditcolor != "") {
                                            $backgroundColor = $data->process_cate_auditcolor;
                                        } else {
                                            if ($data->task_status == 1) {
                                                $statusText = 'Pending';
                                                $backgroundColor = '#ffc107';
                                            } elseif ($data->task_status == 2) {
                                                if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                                                    $statusText = 'Submitted';
                                                    $backgroundColor = '#90ee90';
                                                } else {
                                                    $statusText = 'Completed';
                                                    $backgroundColor = '#28a745';
                                                }
                                            }
                                        }
                                        if ($data->is_remark_checked == 1) {
                                            $sentForApprovalStatus = 'Sent for approval';
                                            $sentForApprovalStatusbackgroundColor = '#9AB9EB';
                                        } else {
                                            $sentForApprovalStatus = 'Closed';
                                            $sentForApprovalStatusbackgroundColor = '#28a745';
                                        }

                                        if ($data->nc_approve_status == 1) {
                                            $approveStatus = 'Approved';
                                            $approveStatusbackgroundColor = '#28a745';
                                        } elseif ($data->nc_approve_status == 2) {
                                            $approveStatus = 'Reject';
                                            $approveStatusbackgroundColor = '#f4516c';
                                        } elseif ($data->nc_approve_status == 3) {
                                            $approveStatus = 'Return';
                                            $approveStatusbackgroundColor = '#ffc107';
                                        } else {
                                            $approveStatus = 'Pending';
                                            $approveStatusbackgroundColor = '#ffc107';
                                        }

                                        $closureStatusTextColor = ttm_nc_status_soft_text($backgroundColor);
                                        $sentForApprovalStatusTextColor = ttm_nc_status_soft_text($sentForApprovalStatusbackgroundColor);
                                        $approveStatusTextColor = ttm_nc_status_soft_text($approveStatusbackgroundColor);
                                        $closureStatusSoftBg = ttm_nc_status_soft_bg($backgroundColor);
                                        $sentForApprovalStatusSoftBg = ttm_nc_status_soft_bg($sentForApprovalStatusbackgroundColor);
                                        $approveStatusSoftBg = ttm_nc_status_soft_bg($approveStatusbackgroundColor);
                                        ?>
                                        <?php $i = 0;
                                        for ($k = 1; $k <= $questionNumRows; $k++) {
                                            $closureAnswer = $auditDetails1[$i] ?? null;
                                            ?>
                                            <td class="td-wrap"><?php echo ttm_nc_approval_answer_cell($closureAnswer); ?></td>
                                            <?php $i++;
                                        } ?>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $closureStatusSoftBg; ?>; color: <?= $closureStatusTextColor; ?>;"><?= $statusText; ?></span>
                                        </td>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $sentForApprovalStatusSoftBg; ?>; color: <?= $sentForApprovalStatusTextColor; ?>;"><?= $sentForApprovalStatus; ?></span>
                                        </td>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $approveStatusSoftBg; ?>; color: <?= $approveStatusTextColor; ?>;"><?= $approveStatus; ?></span>
                                        </td>
                                    </tr>
                                    <?php $i++;
                                endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="ttm-nc-bulk-actions" id="ttmNcBulkActions">
                        <button type="submit" name="action" id="submitButton" class="ttm-nc-bulk-btn ttm-nc-bulk-btn--submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', ['showAnserFilter' => false, 'showResourceFilter' => false]); ?>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/DatatableJsCss'); ?>

<script>
function wrapNcApprovalDataTableFooter(tableSelector) {
    var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
    if (!$wrapper.length) {
        return;
    }

    var $scroll = $wrapper.find('.dataTables_scroll').first();
    if ($scroll.length && !$scroll.parent().hasClass('sf-dt-table-panel')) {
        $scroll.wrap('<div class="sf-dt-table-panel"></div>');
    }

    var $main = $wrapper.children('.sf-flow-table-main').first();
    if (!$main.length) {
        $main = $('<div class="sf-flow-table-main"></div>');
        $wrapper.prepend($main);
    }

    $wrapper.children('.d-flex').appendTo($main);
    $wrapper.children('.sf-flow-table-toolbar').appendTo($main);
    $wrapper.children('.sf-dt-table-panel').appendTo($main);
    $main.find('> .sf-dt-table-panel').appendTo($main);

    var $footer = $wrapper.children('.sf-dt-footer').first();
    if (!$footer.length) {
        $footer = $('<div class="sf-dt-footer" aria-label="Table pagination"></div>');
        $wrapper.append($footer);
    }

    var $length = $wrapper.find('.dataTables_length').first();
    var $info = $wrapper.find('.dataTables_info').first();
    var $paginate = $wrapper.find('.dataTables_paginate').first();

    var $meta = $footer.children('.sf-dt-footer__meta').first();
    if (!$meta.length) {
        $meta = $('<div class="sf-dt-footer__meta"></div>');
        $footer.prepend($meta);
    }

    if ($length.length) {
        $length.appendTo($meta);
    }
    if ($info.length) {
        $info.appendTo($meta);
    }
    if ($paginate.length) {
        $paginate.appendTo($footer);
    }
}

function syncNcApprovalTableHorizontalScroll(tableSelector) {
    var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
    if (!$wrapper.length) {
        return;
    }

    var $scrollBody = $wrapper.find('.dataTables_scrollBody');
    var $scrollHead = $wrapper.find('.dataTables_scrollHead');

    if (!$scrollBody.length || !$scrollHead.length) {
        return;
    }

    $scrollHead.scrollLeft($scrollBody.scrollLeft());
    $scrollBody.off('scroll.ncApprovalSync').on('scroll.ncApprovalSync', function() {
        $scrollHead.scrollLeft(this.scrollLeft);
    });
}

var ncApprovalTableSkeletonHidden = false;

function hideNcApprovalTableSkeleton() {
    if (ncApprovalTableSkeletonHidden) {
        return;
    }
    ncApprovalTableSkeletonHidden = true;
    $('#nc_approval_table_skeleton').remove();
    $('#nc_approval_table_container').removeClass('sf-flow-table-area--loading');
}

function resetNcRowAction(actionDropdown, remarkInput) {
    actionDropdown.hide();
    actionDropdown.val('');
    actionDropdown.css('border-color', '');
    remarkInput.hide();
    remarkInput.val('');
    remarkInput.css('border-color', '');
    remarkInput.prop('required', false);
    remarkInput.prop('disabled', true);
}

function syncNcRowActionControls(visibleRows) {
    //@mitesh@18052026 - Show per-row action dropdown only for checked rows
    $('input.rowCheckbox', visibleRows).each(function() {
        var rowId = $(this).val();
        var actionDropdown = $('.action-dropdown[data-id="' + rowId + '"]');
        var remarkInput = $('#remark_' + rowId);

        if ($(this).is(':checked')) {
            actionDropdown.show();
            return;
        }

        resetNcRowAction(actionDropdown, remarkInput);
    });
}

function toggleNcApprovalSubmit(hasSelection) {
    if (hasSelection) {
        $('#submitButton').show();
        $('#ttmNcBulkActions').addClass('is-visible');
        return;
    }

    $('#submitButton').hide();
    $('#ttmNcBulkActions').removeClass('is-visible');
}

function checkBox() {
    //@bhavesh-25022026 Select-all sync for approval tabular view
    if ($.fn.DataTable.isDataTable('#sample_1')) {
        var visibleRows = $('#sample_1').DataTable().rows({ page: 'current' }).nodes();
        var getCheckedBoxes = $(visibleRows).find('input.rowCheckbox').filter(':checked').length;
        var visibleCheckboxes = $(visibleRows).find('input.rowCheckbox').length;
        var $selectAll = $('#selectAll');
        var $selectAllWrap = $selectAll.closest('.m-checkbox');

        if (visibleCheckboxes === 0) {
            $selectAll.hide();
            if ($selectAllWrap.length) {
                $selectAllWrap.hide();
            }
        } else {
            $selectAll.show();
            if ($selectAllWrap.length) {
                $selectAllWrap.show();
            }
        }

        toggleNcApprovalSubmit(getCheckedBoxes !== 0);

        var total = $('input.rowCheckbox', visibleRows).length;
        var checked = $('input.rowCheckbox:checked', visibleRows).length;
        $selectAll.prop('checked', total > 0 && total === checked);
        syncNcRowActionControls(visibleRows);
    } else {
        toggleNcApprovalSubmit(true);
    }
}

$('#selectAll').click(function() {
    $('.rowCheckbox').prop('checked', this.checked);
    checkBox();
});

var dynamicLabel = JSON.parse('<?= json_encode($dynamic_labels); ?>');

function searchFilter() {
    var filter_search = $('.search_filter').val();
    if (filter_search != undefined || filter_search != '') {
        var offset = 0;
    }
    $('.loadMore').attr('rel', 0);
    formList();
}

var xhr;

function formList() {
    if (xhr && xhr.readyState !== 4) {
        xhr.abort();
    }
    var filter_status = $('.search_filter').val();
    var offset = $('.loadMore').attr('rel');
    if (offset == 0) {
        document.querySelector('.nc_list').innerHTML = '';
    }

    var formDataArray = $('#filter').serializeArray();
    var formDataObject = {};
    $.each(formDataArray, function(index, item) {
        formDataObject[item.name] = item.value;
    });

    xhr = $.ajax({
        type: 'POST',
        url: site_url + 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncAuditTaskListDetailFilter',
        data: {
            audit_id: <?= (int) $audit_id ?>,
            offset: offset,
            filter: formDataObject
        },
        success: function(data) {
            data = JSON.parse(data);
            document.querySelector('.nc_list').insertAdjacentHTML('beforeend', data.view);

            $('.loadMore').attr('rel', data.offset);
            if (!data.is_more_data) {
                $('.loadMore').hide();
            } else {
                $('.loadMore').show();
            }
            if (formDataObject) {
                $('#clear_filter').show();
            }
            $('#exampleModal').modal('hide');
        }
    });
}

window.addEventListener('pageshow', function() {
    if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
        var filter_status = $('.search_filter').val();
        if (filter_status == 2) {
            searchFilter();
            $('.search_filter').val(filter_status).trigger('change');
        }
    }
});
</script>

<script>
    $(document).ready(function() {
        var url = new URL(window.location.href);
        var screenParam = url.searchParams.get('screen');

        if (screenParam === 'tabular_view') {
            $('#table_view').text('Switch to Normal View');
            url.searchParams.delete('screen');
            $('#table_view').attr('href', url.toString());
        } else {
            $('#table_view').text('Switch to Tabular View');
            url.searchParams.set('screen', 'tabular_view');
            $('#table_view').attr('href', url.toString());
        }

        $('#table_view').on('click', function(e) {
            e.preventDefault();

            var url = new URL(window.location.href);
            var screenParam = url.searchParams.get('screen');
            var loader = $('<div class="ajax-loader"></div>').appendTo('body');

            if (screenParam === 'tabular_view') {
                url.searchParams.delete('screen');
                $('#table_view').text('Switch to Tabular View');
            } else {
                url.searchParams.set('screen', 'tabular_view');
                $('#table_view').text('Switch to Normal View');
            }

            $('#table_view').attr('href', url.toString());
            window.location.href = url.toString();
            $.ajax({
                url: url.toString(),
                type: 'GET',
                success: function(data) {},
                complete: function() {
                    loader.remove();
                }
            });
        });

        $('#sample_1').DataTable({
            order: [],
            paging: true,
            ordering: false,
            scrollX: true,
            scrollCollapse: true,
            autoWidth: false,
            dom: '<"sf-flow-table-main"<"sf-flow-table-toolbar"f><"sf-dt-table-panel"t>>' +
                 '<"sf-dt-footer"lip>',
            buttons: [],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            lengthChange: true,
            pagingType: 'full_numbers',
            language: {
                search: '',
                searchPlaceholder: 'Search records...',
                lengthMenu: 'Show _MENU_',
                info: '_START_ to _END_ of _TOTAL_ entries',
                infoEmpty: '0 entries',
                infoFiltered: '(filtered from _MAX_)',
                paginate: {
                    first: '«',
                    last: '»',
                    previous: '‹',
                    next: '›'
                }
            },
            initComplete: function() {
                wrapNcApprovalDataTableFooter('#sample_1');

                var $filter = $('#sample_1_filter');
                $filter.find('label').contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $filter.find('img').remove();

                var $searchInput = $filter.find('input[type="search"]');
                $searchInput.attr('placeholder', 'Search records...');

                this.api().columns.adjust();
                syncNcApprovalTableHorizontalScroll('#sample_1');
                hideNcApprovalTableSkeleton();
                checkBox();
            },
            drawCallback: function() {
                wrapNcApprovalDataTableFooter('#sample_1');
                this.api().columns.adjust();
                syncNcApprovalTableHorizontalScroll('#sample_1');
                hideNcApprovalTableSkeleton();
                checkBox();
            }
        });

        $(window).on('resize.ncApprovalTable', function() {
            if ($.fn.DataTable.isDataTable('#sample_1')) {
                $('#sample_1').DataTable().columns.adjust();
                syncNcApprovalTableHorizontalScroll('#sample_1');
            }
        });
    });

    //@mitesh@18052026 - New functionality for rejecting individual NCs with remarks
    $(document).on('change', '.action-dropdown', function() {
        var rowId = $(this).data('id');
        var remarkInput = $('#remark_' + rowId);
        if ($(this).val() === 'Reject') {
            remarkInput.prop('disabled', false);
            remarkInput.prop('required', true);
            remarkInput.show();
            return;
        }

        remarkInput.prop('disabled', true);
        remarkInput.prop('required', false);
        remarkInput.val('');
        remarkInput.hide();
    });

    function ncApprovalRowError(actionDropdown, remarkInput) {
        var action = actionDropdown.val();
        if (!action) {
            actionDropdown.css('border-color', 'red');
            return 'action';
        }

        actionDropdown.css('border-color', '');
        if (action !== 'Reject') {
            return '';
        }

        if (!remarkInput.val().trim()) {
            remarkInput.css('border-color', 'red');
            return 'remark';
        }

        remarkInput.css('border-color', '');
        return '';
    }

    function ncApprovalSubmitError(form) {
        var missingAction = false;
        var missingRemark = false;

        form.find('.rowCheckbox:checked').each(function() {
            var rowId = $(this).val();
            var rowError = ncApprovalRowError(
                form.find('.action-dropdown[data-id="' + rowId + '"]'),
                form.find('#remark_' + rowId)
            );
            if (rowError === 'action') {
                missingAction = true;
            }
            if (rowError === 'remark') {
                missingRemark = true;
            }
        });

        if (missingAction) {
            return 'Please select an action for all selected rows.';
        }
        if (missingRemark) {
            return 'Please enter rejection remark for selected rejected items.';
        }
        return '';
    }

    $(document).on('click', '#submitButton', function(e) {
        var errorMsg = ncApprovalSubmitError($(this).closest('form'));
        if (errorMsg !== '') {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: errorMsg
            });
            return false;
        }

        $('#loading_ajax').show();
    });
</script>
