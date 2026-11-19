<?php
//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-list';
} else {
    $backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-list';
}
$listItem = !empty($nc_list) ? $nc_list[0] : null;

if (!function_exists('ttm_nc_status_text_color')) {
    function ttm_nc_status_text_color($backgroundColor)
    {
        $normalized = strtolower(ltrim(trim((string) $backgroundColor), '#'));
        $greenBackgrounds = ['28a745', '198754', '10b981', '059669', '2e7d32', '4caf50', '90ee90'];

        return in_array($normalized, $greenBackgrounds, true) ? '#ffffff' : '#111827';
    }
}

$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style>
    a:hover { text-decoration: none; }

    .m-body .m-content.ttm-nc-audit-tabular-page {
        padding: 3px 0 0;
        background: #F2F3F8 !important;
    }

    .ttm-nc-audit-tabular-page .activity-detail-portlet {
        background: transparent;
        border: none;
        box-shadow: none;
        overflow: visible;
        margin-bottom: 0;
    }

    .ttm-nc-audit-tabular-page .activity-detail-portlet > .m-portlet__head.activity-detail-head {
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

    .ttm-nc-audit-tabular-page .activity-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }

    .ttm-nc-audit-tabular-page .activity-detail-portlet > .m-portlet__body.activity-detail-body {
        padding: 0 !important;
        background: transparent;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__text {
        min-width: 0;
        flex: 1;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__subtitle {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748B;
        line-height: 1.45;
        word-break: break-word;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        flex-shrink: 0;
        margin-left: auto;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .view-toggle-btn,
    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .nc-detail-action-report-btn,
    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .activity-detail-back-btn {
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
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .nc-detail-action-report-btn,
    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .activity-detail-back-btn {
        padding: 8px 16px !important;
        width: auto !important;
        gap: 8px;
        color: #757575 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        white-space: nowrap;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .view-toggle-btn {
        width: 38px;
        padding: 0;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .view-toggle-btn:hover,
    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .nc-detail-action-report-btn:hover,
    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .activity-detail-back-btn:hover {
        background: #F8F8F8 !important;
        border-color: #BDBDBD !important;
        color: #424242 !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.10);
        text-decoration: none !important;
    }

    .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions .view-toggle-btn img {
        width: 18px;
        height: 18px;
        object-fit: contain;
        display: block;
    }

    .ttm-nc-audit-tabular-page .sf-flow-table-area {
        --sf-flow-row-gutter: 12px;
        --sf-flow-section-gap: 18px;
        padding: 0 !important;
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
        margin-bottom: var(--sf-flow-section-gap, 18px);
    }

    .ttm-nc-audit-tabular-page .sf-flow-table-area .dataTables_wrapper {
        display: flex;
        flex-direction: column;
        gap: var(--sf-flow-section-gap, 18px);
        background: transparent;
        border: none;
        box-shadow: none;
        overflow: visible;
    }

    .ttm-nc-audit-tabular-page .sf-flow-table-main {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    /* Footer card — match workflow listing (gap above via wrapper gap) */
    .ttm-nc-audit-tabular-page .sf-dt-footer {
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

    .ttm-nc-audit-tabular-page .sf-dt-footer__meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px 18px;
        min-width: 0;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_length,
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_info {
        display: block !important;
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
        text-align: left;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_length label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-size: 13px;
        font-weight: 500;
        color: #64748b;
        white-space: nowrap;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_length select {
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

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_info {
        position: relative;
        padding-left: 18px !important;
        font-size: 13px;
        font-weight: 500;
        color: #64748b !important;
        line-height: 1.4;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_info::before {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;
        width: 1px;
        height: 22px;
        background: #dbe3ee;
        transform: translateY(-50%);
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate {
        display: inline-flex !important;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        float: none !important;
        margin: 0 0 0 auto !important;
        padding: 0 !important;
        text-align: right;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button {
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

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.previous,
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.next {
        min-width: 36px !important;
        padding: 0 !important;
        font-size: 16px;
        font-weight: 500;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.current,
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.current:hover {
        background: #ffffff !important;
        border-color: #dbe3ee !important;
        color: #2563eb !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        color: #1e293b !important;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.disabled,
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.disabled:hover,
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.disabled:active {
        opacity: 0.42;
        cursor: not-allowed;
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        box-shadow: none !important;
    }

    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 36px;
        padding: 0 4px;
        color: #94a3b8;
        font-weight: 600;
    }

    .ttm-nc-audit-tabular-page .sf-dt-table-panel {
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

    .ttm-nc-audit-tabular-page .sf-dt-table-panel .dataTables_scroll {
        border: none !important;
        box-shadow: none;
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .ttm-nc-audit-tabular-page .sf-dt-table-panel .dataTables_scrollBody {
        border: none !important;
        box-shadow: none;
        flex: 1 1 auto;
        min-height: 0;
        overflow-x: auto !important;
        overflow-y: auto !important;
    }

    .ttm-nc-audit-tabular-page .sf-dt-table-panel table.dataTable {
        border: none !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }

    .ttm-nc-audit-tabular-page .nclist_datatable thead th,
    .ttm-nc-audit-tabular-page .dataTables_scrollHead thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border: none !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 13px 16px !important;
        vertical-align: middle;
    }

    .ttm-nc-audit-tabular-page .dataTables_scrollBody thead th {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        border: none !important;
        background: transparent !important;
        line-height: 0;
    }

    .ttm-nc-audit-tabular-page .nclist_datatable thead th.th-status,
    .ttm-nc-audit-tabular-page .dataTables_scrollHead thead th.th-status {
        text-align: center;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody td {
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

    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-checkbox {
        width: 56px;
        min-width: 56px;
        max-width: 56px;
        text-align: center;
        vertical-align: top !important;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-question,
    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-answer,
    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-wrap {
        white-space: normal !important;
        min-width: 180px;
        max-width: 360px;
        word-break: break-word;
        overflow-wrap: anywhere;
        overflow: hidden !important;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-question {
        min-width: 220px;
        max-width: 420px;
        color: #1F2937;
        font-weight: 500;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-question a {
        color: #1E6BAD;
        font-weight: 600;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-question a:hover {
        color: #145591;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-answer {
        min-width: 200px;
        max-width: 380px;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-status {
        text-align: center;
        vertical-align: top !important;
        white-space: nowrap;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody td.td-status .ttm-nc-status-pill {
        margin: 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 26px;
        padding: 4px 12px;
        border-radius: 999px;
        border: none;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        box-shadow: none;
        cursor: default;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody tr:hover td {
        background: #f8fafc !important;
    }

    .ttm-nc-audit-tabular-page table.dataTable.display tbody tr.odd > *,
    .ttm-nc-audit-tabular-page table.dataTable.display tbody tr.even > *,
    .ttm-nc-audit-tabular-page table.dataTable.stripe tbody tr.odd > *,
    .ttm-nc-audit-tabular-page table.dataTable.stripe tbody tr.even > * {
        box-shadow: none !important;
    }

    .ttm-nc-audit-tabular-page tbody .dtfc-fixed-left,
    .ttm-nc-audit-tabular-page tbody .dtfc-fixed-right {
        background: #ffffff !important;
    }

    .ttm-nc-audit-tabular-page table.dataTable tbody tr:hover > .dtfc-fixed-left,
    .ttm-nc-audit-tabular-page table.dataTable tbody tr:hover > .dtfc-fixed-right {
        background: #f8fafc !important;
    }

    .ttm-nc-audit-tabular-page thead .dtfc-fixed-left,
    .ttm-nc-audit-tabular-page thead .dtfc-fixed-right {
        background: #f8fafc !important;
    }

    /* Modern checkbox */
    .ttm-nc-audit-tabular-page .rowCheckbox {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        width: 18px;
        height: 18px;
        margin: 2px 0 0;
        border: 1.5px solid #CBD5E1;
        border-radius: 5px;
        background: #ffffff;
        cursor: pointer;
        position: relative;
        vertical-align: top;
        flex-shrink: 0;
        transition: background 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .ttm-nc-audit-tabular-page .rowCheckbox:hover {
        border-color: #94A3B8;
    }

    .ttm-nc-audit-tabular-page .rowCheckbox:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(85, 112, 241, 0.18);
    }

    .ttm-nc-audit-tabular-page .rowCheckbox:checked {
        background: #5570F1;
        border-color: #5570F1;
    }

    .ttm-nc-audit-tabular-page .rowCheckbox:checked::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 1px;
        width: 5px;
        height: 10px;
        border: solid #ffffff;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .ttm-nc-audit-tabular-page .nc-detail-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 160px;
        height: 40px;
        padding: 0 20px;
        margin-top: 18px;
        border-radius: 9px;
        border: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        background: #5570F1;
        color: #fff;
        box-shadow: 0 2px 8px rgba(85, 112, 241, 0.24);
    }

    .ttm-nc-audit-tabular-page .nc-detail-submit-btn:hover {
        background: #4461E8;
        color: #fff;
    }

    .ttm-nc-audit-tabular-page .dataTables_wrapper > .d-flex,
    .ttm-nc-audit-tabular-page .sf-flow-table-main > .d-flex,
    .ttm-nc-audit-tabular-page .sf-flow-table-main > .sf-flow-table-toolbar {
        display: flex !important;
        justify-content: flex-start !important;
        align-items: center !important;
        flex-wrap: wrap;
        gap: 14px 18px;
        width: 100%;
        margin: 0 !important;
        padding: 18px 20px 16px 16px !important;
        border-bottom: 1px solid #eef2f7;
        background: #ffffff;
        order: 0;
    }

    .ttm-nc-audit-tabular-page .sf-flow-table-main > .sf-dt-table-panel {
        order: 1;
    }

    .ttm-nc-audit-tabular-page .sf-flow-table-main .dataTables_filter {
        float: none !important;
        margin: 0 !important;
        text-align: left !important;
    }

    .ttm-nc-audit-tabular-page .dataTables_wrapper .dataTables_filter,
    .ttm-nc-audit-tabular-page .sf-flow-table-main .dataTables_filter {
        float: none !important;
        margin: 0 !important;
        text-align: left !important;
    }

    .ttm-nc-audit-tabular-page .dataTables_wrapper .dataTables_filter label,
    .ttm-nc-audit-tabular-page .sf-flow-table-main .dataTables_filter label {
        position: relative !important;
        display: block !important;
        width: 100%;
        max-width: 320px;
        margin: 0 !important;
    }

    .ttm-nc-audit-tabular-page .dataTables_wrapper .dataTables_filter img,
    .ttm-nc-audit-tabular-page .sf-flow-table-main .dataTables_filter img {
        display: none !important;
    }

    .ttm-nc-audit-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"],
    .ttm-nc-audit-tabular-page .sf-flow-table-main .dataTables_filter input[type="search"] {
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

    .ttm-nc-audit-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"]::placeholder,
    .ttm-nc-audit-tabular-page .sf-flow-table-main .dataTables_filter input[type="search"]::placeholder {
        color: #94a3b8;
    }

    .ttm-nc-audit-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"]:focus,
    .ttm-nc-audit-tabular-page .sf-flow-table-main .dataTables_filter input[type="search"]:focus {
        outline: none;
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    @media (max-width: 767px) {
        .m-body .m-content.ttm-nc-audit-tabular-page {
            padding: 16px 12px;
        }

        .ttm-nc-audit-tabular-page .ttm-nc-detail-header {
            flex-direction: column;
            align-items: stretch;
        }

        .ttm-nc-audit-tabular-page .ttm-nc-detail-header__actions {
            margin-left: 0;
            justify-content: flex-start;
        }
    }
</style>
<script>document.body.classList.add('activity-page-ui', 'sf-flow-page', 'ttm-nc-audit-tabular-page');</script>
<div class="m-content sf-flow-page ttm-nc-audit-tabular-page">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet rounded-12">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="ttm-nc-detail-header">
                    <div class="ttm-nc-detail-header__text">
                        <h1 class="ttm-nc-detail-header__title">NC Audit List Details</h1>
                        <?php if ($listItem && !empty($listItem->form_name)) { ?>
                            <p class="ttm-nc-detail-header__subtitle"><?= $listItem->form_name ?></p>
                        <?php } ?>
                    </div>
                    <div class="ttm-nc-detail-header__actions">
                        <?php if ($_SERVER['HTTP_HOST'] == HERO_URL && empty($hide_nc_view_toggle)): ?>
                            <a id="table_view" title="Switch to Normal View" href="#" class="view-toggle-btn">
                                <img src="<?= site_url('assets/icons/card_view.png'); ?>" alt="Switch to Normal View">
                            </a>
                        <?php endif; ?>
                        <?php
                        if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                            $selectedModuleId = $this->module_id;
                            $moduleDepartment = $this->db->query("SELECT module_department FROM modules WHERE module_id = ($selectedModuleId)")->row();
                            if ($moduleDepartment) {
                                $modDept = $moduleDepartment->module_department;
                                if (in_array($modDept, [2])) {
                                    ?>
                                    <a target="_blank" class="nc-detail-action-report-btn" href="https://dfos.heromotocorp.com/dfos/admin/bold-report/view?reporturl=https://dfosreport.heromotocorp.com/reporting/site/site1/reports/252650af-d38c-4c7e-a88d-777ebd04246d/Hero_moto_corp/Hero%20Action%20Plan%20report?audit_id=<?= $audit_id ?>">Action Report</a>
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
                <form action="<?= site_url(); ?>admin/web/formviaform/auditApprove" method="post">
                    <div class="sf-flow-table-area">
                        <table id="sample_1" class="nclist_datatable table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" name="" class="selectAllCheckbox" id="selectAll"> All</th>
                                    <?php if ($listItem && $listItem->resource_name !== NULL && $listItem->resource_name !== '') { ?>
                                        <th><?= $listItem->resource_label ?></th>
                                    <?php } ?>
                                    <?php if ($listItem && $listItem->sku_name !== NULL && $listItem->sku_name !== '') { ?>
                                        <th><?= $listItem->sku_label ?></th>
                                    <?php } ?>
                                    <th><?= $dynamic_labels->app_question ?></th>
                                    <?php if (isset($dynamic_labels->app_answer) && $dynamic_labels->app_answer !== '') { ?>
                                        <th><?= $dynamic_labels->app_answer ?></th>
                                    <?php } ?>
                                    <?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
                                        <th><?= $dynamic_labels->submitted_by_list ?></th>
                                    <?php } ?>
                                    <?php if (isset($dynamic_labels->ticket_no_list) && $dynamic_labels->ticket_no_list !== '') { ?>
                                        <th><?= $dynamic_labels->ticket_no_list ?></th>
                                    <?php } ?>
                                    <?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
                                        <th><?= $dynamic_labels->audit_date_list ?></th>
                                    <?php } ?>
                                    <th class="th-status">NC Closure Status</th>
                                    <th class="th-status">Sent for Approval Status</th>
                                    <th class="th-status">Approval Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1;
                                foreach ($nc_list as $data) :
                                    $statusText = '';
                                    $backgroundColor = '';

                                    $rejection_remark = ""; //@mitesh@06042026#RejectRemarkForNCAudit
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
                                    } elseif ($data->is_remark_checked == 0) {
                                        $sentForApprovalStatus = 'Pending';
                                        $sentForApprovalStatusbackgroundColor = '#ffc107';
                                    } elseif ($data->is_remark_checked == 3) {
                                        $sentForApprovalStatus = 'Pending';
                                        $sentForApprovalStatusbackgroundColor = '#ffc107';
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

                                    if ($data->is_remark_checked == 3) {
                                        $approveStatus = 'Reject';
                                        $approveStatusbackgroundColor = '#f4516c';
                                        $rejection_remark = $data->rejection_remark ?? ''; //@mitesh@06042026#RejectRemarkForNCAudit
                                    }

                                    $closureStatusTextColor = ttm_nc_status_text_color($backgroundColor);
                                    $sentForApprovalStatusTextColor = ttm_nc_status_text_color($sentForApprovalStatusbackgroundColor);
                                    $approveStatusTextColor = ttm_nc_status_text_color($approveStatusbackgroundColor);
                                    ?>
                                    <tr>
                                        <td class="td-checkbox">
                                            <?php if ($data->show_checkbox == 1) { ?>
                                                <input type="checkbox" name="approveAudit[]" class="rowCheckbox" id="approveAudit<?= $i ?>" onclick="checkBox()" value="<?php echo $data->answer_id; ?>">
                                            <?php } ?>
                                        </td>
                                        <?php if ($data->resource_name !== NULL && $data->resource_name !== '') { ?>
                                            <td class="td-wrap"><?= $data->resource_name ?></td>
                                        <?php } ?>
                                        <?php if ($data->sku_name !== NULL && $data->sku_name !== '') { ?>
                                            <td class="td-wrap"><?= $data->sku_name ?></td>
                                        <?php } ?>
                                        <td class="td-question">
                                            <?php
                                            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-detail?audit_id=' . $data->audit_id . '&nc_id=' . $data->answer_id . '&screen=tabular_view';
                                            if (isset($data->is_closureform_pending) && $data->is_closureform_pending == 1) {
                                                set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
                                                $redirectUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $data->nc_form_id . '?nc_id=' . $data->answer_id . '&redirect=tasktome_nc&reference_screen_name=ttmnclist&nc_audit_id=' . $data->audit_id . '&screen=tabular_view&backbtn=' . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                                            }
                                            ?>
                                            <a href="<?= $redirectUrl; ?>"><?= $data->question_name ?></a>
                                        </td>
                                        <?php if (isset($dynamic_labels->app_answer) && $dynamic_labels->app_answer !== '') { ?>
                                            <td class="td-answer"><?= $data->answer ?></td>
                                        <?php } ?>
                                        <?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
                                            <td><?= $data->audited_by ?></td>
                                        <?php } ?>
                                        <?php if (isset($dynamic_labels->ticket_no_list) && $dynamic_labels->ticket_no_list !== '') { ?>
                                            <td><?= $data->audit_id ?></td>
                                        <?php } ?>
                                        <?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
                                            <td><?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?></td>
                                        <?php } ?>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $backgroundColor; ?>; color: <?= $closureStatusTextColor; ?>;"><?= $statusText; ?></span>
                                        </td>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $sentForApprovalStatusbackgroundColor; ?>; color: <?= $sentForApprovalStatusTextColor; ?>;"><?= $sentForApprovalStatus; ?></span>
                                        </td>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $approveStatusbackgroundColor; ?>; color: <?= $approveStatusTextColor; ?>;"><?= $approveStatus; ?></span>
                                            <?php if ($rejection_remark != "") { //@mitesh@06042026#RejectRemarkForNCAudit ?>
                                                <br>
                                                <small>Remark : <?= $rejection_remark; ?></small>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php $i++;
                                endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <input type="submit" value="Send for approval" id="approvalButton" class="nc-detail-submit-btn" style="display:none;">
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/DatatableJsCss'); ?>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<!-- FixedColumns -->
<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

<!-- After DataTables CSS so footer/pagination styles win -->
<style>
    .ttm-nc-audit-tabular-page .sf-flow-table-area .dataTables_wrapper {
        gap: var(--sf-flow-section-gap, 18px) !important;
    }
    .ttm-nc-audit-tabular-page .sf-dt-footer {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px 20px;
        width: 100%;
        margin: 0 !important;
        padding: 14px 18px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button {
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
        font-weight: 600 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        cursor: pointer;
        box-sizing: border-box;
    }
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.current,
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.current:hover {
        background: #ffffff !important;
        border-color: #dbe3ee !important;
        color: #2563eb !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    }
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.previous,
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.next {
        min-width: 36px !important;
        padding: 0 !important;
        font-size: 16px !important;
    }
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.disabled,
    .ttm-nc-audit-tabular-page .sf-dt-footer .dataTables_paginate .paginate_button.disabled:hover {
        opacity: 0.42;
        cursor: not-allowed;
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        box-shadow: none !important;
    }
</style>

<script>
    function checkBox() {
        //@bhavesh-25022026 Code modificaation for showing approval button / select-all sync
        if ($.fn.DataTable.isDataTable('#sample_1')) {
            var visibleRows = $('#sample_1').DataTable().rows({ page: 'current' }).nodes();
            var getCheckedBoxes = $(visibleRows).find('input.rowCheckbox').filter(':checked').length;
            var visibleCheckboxes = $(visibleRows).find('input.rowCheckbox').length;

            if (visibleCheckboxes === 0) {
                $('#selectAll').hide();
            } else {
                $('#selectAll').show();
            }

            if (getCheckedBoxes === 0) {
                $('#approvalButton').hide();
            } else {
                $('#approvalButton').show();
            }

            var total = $('input.rowCheckbox', visibleRows).length;
            var checked = $('input.rowCheckbox:checked', visibleRows).length;
            $('#selectAll').prop('checked', total > 0 && total === checked);
        } else {
            var checkedCount = $('.rowCheckbox:checked').length;
            if (checkedCount > 0) {
                $('#approvalButton').show();
            } else {
                $('#approvalButton').hide();
            }
        }
    }

    $('#selectAll').click(function() {
        $('.rowCheckbox').prop('checked', this.checked);
        checkBox();
    });

    function wrapNcAuditDetailDataTableFooter(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $main = $wrapper.children('.sf-flow-table-main').first();
        if (!$main.length) {
            $main = $('<div class="sf-flow-table-main"></div>');
            $wrapper.prepend($main);
        }

        var $scroll = $wrapper.children('.dataTables_scroll').first();
        if (!$scroll.length) {
            $scroll = $main.children('.dataTables_scroll').first();
        }
        if ($scroll.length && !$scroll.parent().hasClass('sf-dt-table-panel')) {
            $scroll.wrap('<div class="sf-dt-table-panel"></div>');
        }

        $wrapper.children('.d-flex, .sf-flow-table-toolbar').appendTo($main);
        $wrapper.children('.sf-dt-table-panel').appendTo($main);
        $main.children('.sf-dt-table-panel').appendTo($main);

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
        $footer.children('.dataTables_length').appendTo($meta);
        $footer.children('.dataTables_info').appendTo($meta);
        $wrapper.children('.dataTables_paginate').appendTo($footer);
        $meta.children('.dataTables_paginate').appendTo($footer);
    }

    var dynamicLabel = JSON.parse('<?= json_encode($dynamic_labels); ?>');

    $(document).ready(function() {
        var url = new URL(window.location.href);
        url.searchParams.delete('screen');
        $('#table_view').attr('href', url.toString());

        $('#table_view').on('click', function(e) {
            e.preventDefault();
            var loader = $('<div class="ajax-loader"></div>').appendTo('body');
            window.location.href = $('#table_view').attr('href');
            $.ajax({
                url: $('#table_view').attr('href'),
                type: 'GET',
                complete: function() {
                    loader.remove();
                }
            });
        });

        $(document).on('change', '.rowCheckbox', function() {
            checkBox();
        });

        var table = $('#sample_1').DataTable({
            order: [],
            dom: '<"sf-flow-table-main"<"d-flex sf-flow-table-toolbar"f>t><"sf-dt-footer"<"sf-dt-footer__meta"li>p>',
            pageLength: 100,
            lengthChange: true,
            lengthMenu: [10, 50, 100, 200, 500],
            ordering: false,
            scrollX: true,
            scrollY: 400,
            scrollCollapse: true,
            autoWidth: false,
            pagingType: 'simple_numbers',
            fixedColumns: {
                left: 2
            },
            language: {
                search: '',
                searchPlaceholder: 'Search',
                lengthMenu: '_MENU_ items per page',
                info: '_START_ - _END_ of _TOTAL_ items',
                infoEmpty: '0 - 0 of 0 items',
                infoFiltered: '(filtered from _MAX_ total items)',
                paginate: {
                    previous: '‹',
                    next: '›'
                }
            },
            columnDefs: [
                {
                    targets: [1, 2],
                    createdCell: function(td) {
                        $(td).css({
                            "min-width": "200px",
                            "max-width": "200px",
                            "width": "200px"
                        });
                    }
                }
            ],
            initComplete: function() {
                var $wrapper = $(this).closest('.dataTables_wrapper');
                var $main = $wrapper.children('.sf-flow-table-main').first();
                var $toolbar = $main.children('.sf-flow-table-toolbar').first();
                var $filter = $toolbar.find('.dataTables_filter').first();
                if (!$filter.length) {
                    $filter = $wrapper.find('.dataTables_filter').first();
                }

                $filter.find('label').contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $filter.find('img').remove();
                $filter.find('input[type="search"]').attr('placeholder', 'Search');

                if ($filter.length && $toolbar.length && !$filter.closest('.sf-flow-table-toolbar').length) {
                    $toolbar.prepend($filter);
                }

                if ($toolbar.length) {
                    $main.prepend($toolbar);
                }

                wrapNcAuditDetailDataTableFooter('#sample_1');
                checkBox();
                this.api().columns.adjust();
            },
            drawCallback: function() {
                wrapNcAuditDetailDataTableFooter('#sample_1');
                checkBox();
            }
        });

        table.columns.adjust();

        $(window).on('resize.ncAuditDetailTable', function() {
            if ($.fn.DataTable.isDataTable('#sample_1')) {
                $('#sample_1').DataTable().columns.adjust();
            }
        });
    });
</script>
