<!-- @kiran@06022026#secondaryformnewui -->

<style>
    .ttm-secondary-form-board {
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .ttm-secondary-form-board__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        border-bottom: 1px solid #E9EAEC;
        background: #ffffff;
        flex-wrap: wrap;
    }
    .ttm-secondary-form-board__title {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        flex: 1;
    }
    .ttm-secondary-form-board__icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #EFF6FF;
        color: #2563EB;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ttm-secondary-form-board__icon svg {
        width: 18px;
        height: 18px;
        display: block;
    }
    .ttm-secondary-form-board__name {
        font-size: 15px;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        word-break: break-word;
    }
    .ttm-secondary-form-board .datatable-search-wrapper {
        flex-shrink: 0;
    }
    .ttm-secondary-form-board .dataTables_filter {
        margin: 0;
    }
    .ttm-secondary-form-board .dataTables_filter label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        font-size: 13px;
        font-weight: 600;
        color: #64748B;
    }
    .ttm-secondary-form-board .dataTables_filter input {
        border: 1px solid #E9EAEC;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        width: 220px;
        outline: none;
        margin-left: 0;
    }
    .ttm-secondary-form-board .dataTables_filter input:focus {
        border-color: #5570F1;
        box-shadow: 0 0 0 3px rgba(85, 112, 241, 0.12);
    }
    .ttm-secondary-form-status-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }
    .ttm-secondary-form-status-table thead th {
        background: #F8FAFC;
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 20px;
        border-bottom: 1px solid #E9EAEC;
    }
    .ttm-secondary-form-status-table tbody tr {
        background: #ffffff;
        transition: background 0.15s ease;
    }
    .ttm-secondary-form-status-table tbody tr.row-pending,
    .ttm-secondary-form-status-table tbody tr.row-normal {
        background: #ffffff;
    }
    .ttm-secondary-form-status-table tbody td {
        padding: 18px 24px;
        vertical-align: middle;
        border-bottom: 1px solid #E9EAEC;
        font-size: 14px;
        color: #1F2937;
        background: transparent;
    }
    .ttm-secondary-form-status-table tbody tr:last-child td {
        border-bottom: none;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-name-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-row-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-row-icon img {
        width: 20px;
        height: 20px;
        object-fit: contain;
        display: block;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-row-icon i {
        font-size: 17px;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-row-icon.badge-pending,
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-row-icon.badge-partially-saved {
        background: #FEF3C7;
        color: #B45309;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-row-icon.badge-completed {
        background: #D1FAE5;
        color: #059669;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-row-icon.badge-disabled {
        background: #F1F5F9;
        color: #64748B;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-row-title {
        font-size: 14px;
        font-weight: 600;
        color: #1F2937;
        line-height: 1.45;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-status-badge {
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 999px;
        display: inline-block;
        line-height: 1.2;
        border: none;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-status-badge.badge-pending {
        background: #FEF3C7;
        color: #92400E;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-status-badge.badge-partially-saved {
        background: #DBEAFE;
        color: #1E40AF;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-status-badge.badge-completed {
        background: #D1FAE5;
        color: #065F46;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-status-badge.badge-disabled {
        background: #F1F5F9;
        color: #64748B;
    }
    .ttm-secondary-form-status-table tbody td:nth-child(2) {
        text-align: center;
    }
    .ttm-secondary-form-status-table tbody td:nth-child(3) {
        text-align: center;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-action-cell {
        text-align: center;
        vertical-align: middle;
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-open-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 108px;
        background: #1A41AD;
        color: #ffffff;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px;
        text-decoration: none;
        border: 1px solid #1A41AD;
        line-height: 1.2;
        white-space: nowrap;
        transition: background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        box-shadow: 0 1px 2px rgba(26, 65, 173, 0.18);
    }
    .ttm-secondary-form-status-table tbody .ttm-secondary-form-open-btn:hover {
        background: #15368F;
        border-color: #15368F;
        color: #ffffff;
        text-decoration: none;
        box-shadow: 0 2px 6px rgba(26, 65, 173, 0.24);
    }
    .ttm-secondary-form-status-table tbody .clickable-row {
        cursor: pointer;
    }
    .ttm-secondary-form-status-table tbody .clickable-row:hover {
        background: #F8FAFC !important;
    }
    .ttm-secondary-form-status-table tbody .clickable-row:hover td {
        background: transparent;
    }
    .ttm-secondary-form-board .dataTables_wrapper .bottom {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        padding: 12px 20px 16px;
        border-top: 1px solid #F1F5F9;
        clear: both;
    }
    .ttm-secondary-form-board .dataTables_wrapper .dataTables_paginate {
        display: inline-flex !important;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
        text-align: right;
        line-height: 1;
    }
    .ttm-secondary-form-board .dataTables_wrapper .dataTables_paginate .paginate_button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        margin: 0 !important;
        padding: 0 10px !important;
        float: none !important;
        border-radius: 6px !important;
        border: 1px solid #E9EAEC !important;
        color: #374151 !important;
        background: #ffffff !important;
        font-size: 13px;
        font-weight: 600;
        line-height: 1 !important;
        vertical-align: middle;
        box-sizing: border-box;
    }
    .ttm-secondary-form-board .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
    .ttm-secondary-form-board .dataTables_wrapper .dataTables_paginate .paginate_button.next {
        min-width: 32px;
        padding: 0 !important;
    }
    .ttm-secondary-form-board .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #EFF6FF !important;
        border-color: #BFDBFE !important;
        color: #1D4ED8 !important;
    }
    .ttm-secondary-form-board .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: 0.45;
        cursor: default;
    }
    .ttm-secondary-form-status-table thead th:nth-child(2),
    .ttm-secondary-form-status-table thead th:nth-child(3) {
        text-align: center;
    }
    table.dataTable.no-footer {
        border-bottom: none !important;
    }
    @media (max-width: 767px) {
        .ttm-secondary-form-board__header {
            flex-direction: column;
            align-items: stretch;
        }
        .ttm-secondary-form-board .dataTables_filter input {
            width: 100%;
        }
        .ttm-secondary-form-status-table tbody tr {
            display: block;
            padding: 14px 16px;
            border-bottom: 1px solid #E9EAEC;
        }
        .ttm-secondary-form-status-table tbody td {
            display: block;
            padding: 6px 0;
            border: none;
        }
        .ttm-secondary-form-status-table tbody td:nth-child(2),
        .ttm-secondary-form-status-table tbody td:nth-child(3) {
            text-align: left;
        }
        .ttm-secondary-form-status-table tbody td:last-child {
            padding-top: 10px;
        }
        .ttm-secondary-form-status-table tbody .ttm-secondary-form-open-btn {
            width: 100%;
        }
    }
</style>

<div class="ttm-secondary-form-board">
    <div class="ttm-secondary-form-board__header">
        <div class="ttm-secondary-form-board__title">
            <span class="ttm-secondary-form-board__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </span>
            <span class="ttm-secondary-form-board__name"><?= htmlspecialchars($main_form->fvf_main_form_name, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <div class="datatable-search-wrapper"></div>
    </div>

    <table id="formStatusTable" class="table ttm-secondary-form-status-table align-middle">
        <thead>
            <tr>
                <th style="width:55%">Form Name</th>
                <th style="width:20%">Status</th>
                <th style="width:25%">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($secondaryFormList as $value): ?>
        <?php
        $status = (string) $value->secondary_audit_status;

        if ($status === '1') {
            $statusText  = ($value->is_draft_save == 1) ? 'Partially Saved' : 'Pending';
            $statusClass = ($value->is_draft_save == 1) ? 'badge-partially-saved' : 'badge-pending';
            $rowClass    = 'row-pending';
        } elseif ($status === '2') {
            $statusText  = 'Completed';
            $statusClass = 'badge-completed';
            $rowClass    = 'row-normal';
        } else {
            $statusText  = 'Disabled';
            $statusClass = 'badge-disabled';
            $rowClass    = 'row-normal';
        }

        $pendingUrl = '';
        if ($status === '1') {
            set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

            $pendingUrl = site_url(
                "admin/web/formviaform/main/formfields/".$value->fvf_main_form_id
            )."?linked_mainaudit_id=".$value->linked_mainaudit_id.
            "&redirect=tasktome_secondary&is_detailbtn_form=1";

            if ($value->is_section_wise_audit) {
                if ($value->is_section_show) {
                    $pendingUrl = site_url(
                        "admin/web/formviaform/main/section/".$value->fvf_main_form_id
                    )."?linked_mainaudit_id=".$value->linked_mainaudit_id.
                    "&redirect=tasktome_secondary&is_detailbtn_form=1";
                }
                if ($value->fvf_section_id && !$value->is_section_show) {
                    $pendingUrl .= "&fvf_section_id=".$value->fvf_section_id;
                }
            }

            if ($value->fvf_main_audit_id) {
                $pendingUrl .= "&fvf_main_audit_id=".$value->fvf_main_audit_id;
            }

            $pendingUrl .= "&backbtn=".base64_encode(current_url().'?'.$_SERVER['QUERY_STRING']);
        }
        ?>
        <tr class="<?= $rowClass ?> <?= ($status === '1') ? 'clickable-row' : '' ?>"
            <?= ($status === '1') ? 'data-href="'.$pendingUrl.'"' : '' ?>>
            <td>
                <div class="ttm-secondary-form-name-wrap">
                    <span class="ttm-secondary-form-row-icon <?= $statusClass ?>">
                        <?php if ($status === '1'): ?>
                            <img src="<?= base_url() ?>assets/image_used/calendar-clock.png" alt="">
                        <?php elseif ($status === '2'): ?>
                            <i class="fa fa-check-circle"></i>
                        <?php else: ?>
                            <i class="fa fa-lock"></i>
                        <?php endif; ?>
                    </span>
                    <span class="ttm-secondary-form-row-title"><?= htmlspecialchars($value->fvf_main_form_name, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </td>
            <td>
                <span class="ttm-secondary-form-status-badge <?= $statusClass ?>"><?= $statusText ?></span>
            </td>
            <td class="ttm-secondary-form-action-cell">
            <?php if ($status === '1'): ?>
                <a href="<?= $pendingUrl ?>" class="ttm-secondary-form-open-btn">Open Form</a>
            <?php elseif ($status === '2'): ?>
                <?php
                $url_completed = site_url(
                    "admin/web/formviaform/main/auditedform/list/detail/".
                    $value->lastAuditData->fvf_main_audit_id
                )."?is_screen=closure_form_audit";

                if ($value->is_allow_multiple_audit) {
                    $url_completed = site_url(
                        "admin/web/formviaform/secondary/auditedforms/".$value->fvf_main_form_id
                    )."?linked_mainaudit_id=".$value->linked_mainaudit_id;
                }
                ?>
                <a href="<?= $url_completed ?>" target="_blank" rel="noopener noreferrer" class="ttm-secondary-form-open-btn">View</a>
            <?php else: ?>
                <span class="text-muted">—</span>
            <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
