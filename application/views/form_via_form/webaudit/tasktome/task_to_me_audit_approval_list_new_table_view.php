<!-- #@bhavesh@08022026#Audit Approval Table View -->
<?php $this->load->view("layout/header"); ?>
<?php
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');

$filterBtnClass = 'active';
$isPending = true;
$isApproved = false;
$isRejected = false;
if (isset($_GET['filter_status'])) {
    if ((string) $_GET['filter_status'] === '2') {
        $isPending = false;
        $isApproved = true;
        $isRejected = false;
    } elseif ((string) $_GET['filter_status'] === '3') {
        $isPending = false;
        $isApproved = false;
        $isRejected = true;
    } elseif ((string) $_GET['filter_status'] === '1') {
        $isPending = true;
        $isApproved = false;
        $isRejected = false;
    }
}
?>
<script>document.body.classList.add('activity-page-ui', 'ttm-page-ui');</script>
<style>
    a:hover { text-decoration: none; }
	pre {
        font-family: inherit;
		font-size: inherit;
		color: inherit;
		margin-bottom: 0;
    }
	strong, b { color: #000000bd; }

    /* ── Filter bar (parity with auditedforms-table-view) ── */
    .filter-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
        width: 100%;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .view-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        padding: 0;
        cursor: pointer;
        transition: all 0.18s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        flex-shrink: 0;
        margin-right: auto;
        text-decoration: none;
    }
    .view-toggle-btn:hover {
        background: #F9FAFB;
        border-color: #9CA3AF;
        box-shadow: 0 2px 5px rgba(0,0,0,0.09);
        text-decoration: none;
    }
    .view-toggle-btn img {
        width: 22px;
        height: 22px;
        object-fit: contain;
        display: block;
    }
    .status-filter-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .status-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 18px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        color: #6B7280;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        white-space: nowrap;
        line-height: 1;
    }
    .status-filter-btn:hover:not(.active):not(.filter-btn-selected) {
        background: #F9FAFB;
        border-color: #D1D5DB;
        color: #374151;
        box-shadow: 0 2px 4px rgba(0,0,0,0.07);
    }
    .status-filter-btn.active,
    .status-filter-btn.filter-btn-selected {
        background: #EEF2FF;
        border-color: #818CF8;
        color: #1E40AF;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(79,70,229,0.14);
    }
    .filter-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }
    .status-filter-btn.pending {
        border-color: #FDE68A;
        color: #92400E;
    }
    .status-filter-btn.pending .filter-dot { background: #F59E0B; }
    .status-filter-btn.pending:hover:not(.active):not(.filter-btn-selected) {
        background: #FFFBEB;
        border-color: #FCD34D;
    }
    .status-filter-btn.pending.active,
    .status-filter-btn.pending.filter-btn-selected {
        background: #FEF3C7;
        border-color: #F59E0B;
        color: #92400E;
        box-shadow: 0 1px 4px rgba(245,158,11,0.20);
    }
    .status-filter-btn.pending.active .filter-dot,
    .status-filter-btn.pending.filter-btn-selected .filter-dot { background: #D97706; }
    .status-filter-btn.completed {
        border-color: #A7F3D0;
        color: #065F46;
    }
    .status-filter-btn.completed .filter-dot { background: #10B981; }
    .status-filter-btn.completed:hover:not(.active):not(.filter-btn-selected) {
        background: #ECFDF5;
        border-color: #6EE7B7;
    }
    .status-filter-btn.completed.active,
    .status-filter-btn.completed.filter-btn-selected {
        background: #D1FAE5;
        border-color: #10B981;
        color: #065F46;
        box-shadow: 0 1px 4px rgba(16,185,129,0.18);
    }
    .status-filter-btn.completed.active .filter-dot,
    .status-filter-btn.completed.filter-btn-selected .filter-dot { background: #059669; }
    .status-filter-btn.rejected {
        border-color: #FECACA;
        color: #991B1B;
    }
    .status-filter-btn.rejected .filter-dot { background: #EF4444; }
    .status-filter-btn.rejected:hover:not(.active):not(.filter-btn-selected) {
        background: #FEF2F2;
        border-color: #FCA5A5;
    }
    .status-filter-btn.rejected.active,
    .status-filter-btn.rejected.filter-btn-selected {
        background: #FEE2E2;
        border-color: #EF4444;
        color: #991B1B;
        box-shadow: 0 1px 4px rgba(239,68,68,0.18);
    }
    .status-filter-btn.rejected.active .filter-dot,
    .status-filter-btn.rejected.filter-btn-selected .filter-dot { background: #DC2626; }
    .filter-bar-divider {
        width: 1px;
        height: 28px;
        background: #E5E7EB;
        margin: 0 4px;
        flex-shrink: 0;
    }
    .filter-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 18px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        color: #374151;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        white-space: nowrap;
        line-height: 1;
    }
    .filter-action-btn:hover {
        background: #F9FAFB;
        border-color: #9CA3AF;
        color: #111827;
        box-shadow: 0 2px 5px rgba(0,0,0,0.09);
    }
    .clear-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 16px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #FCA5A5;
        background: #FEF2F2;
        color: #DC2626;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .clear-filter-btn:hover {
        background: #FEE2E2;
        border-color: #F87171;
        color: #B91C1C;
        box-shadow: 0 2px 6px rgba(220,38,38,0.12);
        text-decoration: none;
    }
    .clear-filter-btn svg { flex-shrink: 0; }

    .m-body .m-content.activity-page-content {
        padding: 24px 24px 20px;
    }
    .m-portlet.activity-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        --activity-gutter-x: 32px;
    }
    .m-portlet.activity-portlet > .m-portlet__head.activity-page-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 32px var(--activity-gutter-x) 22px !important;
        border-bottom: 1px solid #E9EAEC;
        width: 100%;
        overflow: visible;
    }
    .m-portlet.activity-portlet > .m-portlet__head.activity-page-head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
        vertical-align: initial;
    }
    .m-portlet.activity-portlet > .m-portlet__body {
        padding: 28px var(--activity-gutter-x) 32px !important;
    }
    .m-portlet.activity-portlet > .m-portlet__body > .row {
        margin-left: 0;
        margin-right: 0;
    }
    .activity-page-header {
        width: 100%;
        display: grid;
        grid-template-columns: max-content minmax(0, 1fr);
        column-gap: 20px;
        row-gap: 14px;
        align-items: center;
    }
    .activity-page-header__top {
        display: contents;
    }
    .activity-page-header__intro {
        grid-column: 1;
        grid-row: 1;
        min-width: 0;
        align-self: center;
        padding-bottom: 14px;
        border-bottom: 1px solid #F1F5F9;
    }
    .activity-page-header__title {
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        margin: 0 0 4px;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .activity-page-header__subtitle {
        font-size: 13px;
        font-weight: 400;
        color: #64748B;
        margin: 0;
        line-height: 1.45;
    }
    .activity-page-header__tools.filter-bar {
        grid-column: 2;
        grid-row: 1;
        margin-bottom: 0;
        width: 100%;
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        align-self: center;
        padding-bottom: 14px;
        border-bottom: 1px solid #F1F5F9;
        flex-wrap: wrap;
    }
    .activity-page-header__tools-end {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        min-width: 0;
        width: 100%;
    }
    .activity-page-header__tools-end .view-toggle-btn {
        margin-right: 0;
    }
    /* @mitesh@20072026#TTM_Search - Match card-view: search inline before Pending/Completed, tabs below */
    .activity-page-header__tools.filter-bar {
        flex-wrap: nowrap;
    }
    .activity-page-header__tools-end {
        flex-wrap: nowrap;
    }
    .activity-page-header__tools-end .activity-page-header__search-col {
        display: flex;
        align-items: center;
        flex: 1 1 auto;
        min-width: 240px;
        max-width: 420px;
        width: 320px;
        order: 0;
    }
    .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
    .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
        min-width: 360px;
        max-width: 520px;
        width: 460px;
        flex: 1 1 420px;
    }
    .activity-page-header__tools-end .status-filter-group,
    .activity-page-header__tools-end .filter-action-btn,
    .activity-page-header__tools-end .clear-filter-btn,
    .activity-page-header__tools-end .view-toggle-btn,
    .activity-page-header__tools-end .filter-bar-divider {
        flex: 0 0 auto;
    }
    .activity-page-header__bottom .ttm-tab-group {
        grid-column: 1 / -1;
        grid-row: 2;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        align-self: stretch;
    }

    @media (max-width: 1199px) {
        .activity-page-header {
            grid-template-columns: 1fr;
        }
        .activity-page-header__intro {
            grid-column: 1;
            grid-row: 1;
        }
        .activity-page-header__tools.filter-bar {
            grid-column: 1;
            grid-row: 2;
            width: 100%;
            justify-content: flex-start;
            flex-wrap: nowrap;
        }
        .activity-page-header__tools-end {
            justify-content: flex-start;
            flex-wrap: nowrap;
        }
        .activity-page-header__tools-end .activity-page-header__search-col {
            max-width: 360px;
            width: 280px;
            min-width: 200px;
            flex: 1 1 240px;
            order: 0;
        }
        .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
        .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
            min-width: 280px;
            max-width: 420px;
            width: 340px;
            flex: 1 1 300px;
        }
        .activity-page-header__bottom .ttm-tab-group {
            grid-column: 1 / -1;
            grid-row: 3;
        }
    }

    @media (max-width: 767px) {
        .m-portlet.activity-portlet {
            --activity-gutter-x: 16px;
        }
        .m-portlet.activity-portlet > .m-portlet__head.activity-page-head {
            padding-top: 20px !important;
            padding-bottom: 16px !important;
        }
        .activity-page-header {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .activity-page-header__top {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }
        .activity-page-header__intro,
        .activity-page-header__tools.filter-bar {
            width: 100%;
            padding-bottom: 12px;
            border-bottom: 1px solid #F1F5F9;
        }
        .activity-page-header__tools.filter-bar {
            justify-content: flex-start;
            align-items: flex-start;
        }
        .activity-page-header__tools.filter-bar {
            flex-wrap: wrap;
        }
        .activity-page-header__tools-end {
            justify-content: flex-start;
            flex-wrap: wrap;
            width: 100%;
        }
        /* @mitesh@20072026#TTM_Search - Mobile: keep search full-width after Search/Clear appear */
        .activity-page-header__tools-end .activity-page-header__search-col,
        .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
        .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            flex: 1 1 100% !important;
            order: 0;
        }
        .activity-page-header__tools-end .status-filter-group {
            flex: 1 1 100%;
            width: 100%;
            min-width: 0;
        }
        .activity-page-header__tools-end .filter-bar-divider {
            display: none;
        }
        .activity-page-header__title {
            font-size: 20px;
        }
    }

    /* Table cell status underline — do not affect toolbar chips */
    .activity-table b.pending {
        border-radius: 3px;
        border-top: none !important;
        border-bottom: 3px solid #F59E0B;
        padding-bottom: 2px;
        display: inline-block;
    }
    .activity-table b.completed {
        border-radius: 3px;
        border-top: none !important;
        border-bottom: 3px solid #10B981;
        padding-bottom: 2px;
        display: inline-block;
    }
    .activity-table b.rejected {
        border-radius: 3px;
        border-top: none !important;
        border-bottom: 3px solid #EF4444;
        padding-bottom: 2px;
        display: inline-block;
    }
    .activity-table th.th-checkbox-col,
    .activity-table td.td-checkbox-col {
        width: 44px !important;
        min-width: 44px !important;
        max-width: 44px !important;
        padding: 14px 6px 14px 12px !important;
        text-align: center;
        white-space: nowrap;
    }
    .activity-table th.th-checkbox-col {
        vertical-align: middle !important;
        padding: 13px 6px 13px 12px !important;
    }
    .activity-table td.td-checkbox-col {
        vertical-align: top !important;
    }
    .rowCheckbox,
    .approval_select_all {
        width: 16px;
        height: 16px;
        margin: 2px 0 0;
        cursor: pointer;
        vertical-align: top;
        flex-shrink: 0;
    }
    .activity-table th.th-checkbox-col .approval_select_all {
        margin-top: 0;
    }
    .ttm-bulk-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-bottom: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .ttm-bulk-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 18px;
        height: 38px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        transition: all 0.18s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        white-space: nowrap;
        line-height: 1;
    }
    .ttm-bulk-btn svg {
        flex-shrink: 0;
    }
    .ttm-bulk-btn--approve {
        border-color: #A7F3D0;
        background: #ECFDF5;
        color: #065F46;
    }
    .ttm-bulk-btn--approve:hover:not(:disabled):not(.is-disabled) {
        background: #D1FAE5;
        border-color: #6EE7B7;
        color: #065F46;
        box-shadow: 0 2px 4px rgba(16,185,129,0.12);
    }
    .ttm-bulk-btn--reject {
        border-color: #FECACA;
        background: #FEF2F2;
        color: #991B1B;
    }
    .ttm-bulk-btn--reject:hover:not(:disabled):not(.is-disabled) {
        background: #FEE2E2;
        border-color: #FCA5A5;
        color: #991B1B;
        box-shadow: 0 2px 4px rgba(239,68,68,0.12);
    }
    .ttm-bulk-btn:disabled,
    .ttm-bulk-btn.is-disabled {
        opacity: 0.45;
        cursor: not-allowed;
        box-shadow: none;
    }

    /* Mobile: keep Approve Selected + Reject Selected on one line */
    @media (max-width: 767px) {
        .ttm-bulk-actions {
            display: flex;
            flex-wrap: nowrap;
            align-items: stretch;
            justify-content: stretch;
            gap: 8px;
            width: 100%;
        }
        .ttm-bulk-actions .ttm-bulk-btn {
            flex: 1 1 0;
            min-width: 0;
            justify-content: center;
            padding: 0 10px;
            font-size: 12.5px;
            height: 38px;
        }
    }

    body.activity-page-ui .dfos-confirm-popup .ttm-bulk-swal-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        margin: 0 auto 14px;
        border-radius: 50%;
        font-size: 28px;
        font-weight: 700;
        line-height: 1;
    }
    body.activity-page-ui .dfos-confirm-popup .ttm-bulk-swal-hero {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 4px;
    }
    body.activity-page-ui .dfos-confirm-popup .ttm-bulk-swal-hero .dfos-confirm-badge {
        margin-bottom: 0;
    }
    body.activity-page-ui .dfos-confirm-popup .ttm-bulk-swal-icon--approve {
        background: #D1FAE5;
        color: #059669;
    }
    body.activity-page-ui .swal2-container {
        z-index: 10060 !important;
    }

    /* Bulk approve/reject remark modals */
    #exampleBulkAuditModal .modal-dialog,
    #exampleBulkAuditRejectModal .modal-dialog {
        max-width: 520px;
        margin-top: 9%;
        margin-left: auto;
        margin-right: auto;
        margin-bottom: 24px;
        transform: none !important;
    }
    #exampleBulkAuditModal .modal-content,
    #exampleBulkAuditRejectModal .modal-content {
        border: none;
        border-radius: 18px !important;
        box-shadow: 0 24px 64px rgba(0,0,0,0.18), 0 4px 16px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    #exampleBulkAuditModal .modal-header,
    #exampleBulkAuditRejectModal .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 24px 18px;
        border-bottom: 1px solid #F1F3F6;
        background: #ffffff;
    }
    #exampleBulkAuditModal .ttm-brm-header-left,
    #exampleBulkAuditRejectModal .ttm-brm-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    #exampleBulkAuditModal .ttm-brm-icon,
    #exampleBulkAuditRejectModal .ttm-brm-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    #exampleBulkAuditModal .ttm-brm-icon {
        background: #D1FAE5;
        color: #059669;
    }
    #exampleBulkAuditRejectModal .ttm-brm-icon {
        background: #FEE2E2;
        color: #DC2626;
    }
    #exampleBulkAuditModal .modal-title,
    #exampleBulkAuditRejectModal .modal-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        line-height: 1.25;
    }
    #exampleBulkAuditModal .ttm-brm-subtitle,
    #exampleBulkAuditRejectModal .ttm-brm-subtitle {
        margin: 2px 0 0;
        font-size: 12px;
        color: #9CA3AF;
        font-weight: 400;
        line-height: 1.4;
    }
    #exampleBulkAuditModal .ttm-brm-close,
    #exampleBulkAuditRejectModal .ttm-brm-close {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1.5px solid #E5E7EB;
        background: #F9FAFB;
        color: #6B7280;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 18px;
        line-height: 1;
        padding: 0;
        transition: all 0.18s ease;
        flex-shrink: 0;
    }
    #exampleBulkAuditModal .ttm-brm-close {
        border-color: #A7F3D0;
        background: #ECFDF5;
        color: #059669;
    }
    #exampleBulkAuditModal .ttm-brm-close:hover {
        background: #D1FAE5;
        border-color: #6EE7B7;
        color: #047857;
    }
    #exampleBulkAuditRejectModal .ttm-brm-close:hover {
        background: #FEE2E2;
        border-color: #FCA5A5;
        color: #B91C1C;
    }
    #exampleBulkAuditModal .modal-body,
    #exampleBulkAuditRejectModal .modal-body {
        background: #F8F9FB;
        padding: 24px;
    }
    #exampleBulkAuditModal .ttm-brm-field,
    #exampleBulkAuditRejectModal .ttm-brm-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    #exampleBulkAuditModal .ttm-brm-label,
    #exampleBulkAuditRejectModal .ttm-brm-label {
        font-size: 12px;
        font-weight: 700;
        color: #6B7280;
        margin: 0;
    }
    #exampleBulkAuditModal .ttm-brm-textarea,
    #exampleBulkAuditRejectModal .ttm-brm-textarea {
        width: 100%;
        min-height: 110px;
        padding: 12px 14px;
        border: 1.5px solid #E5E7EB;
        border-radius: 10px;
        background: #ffffff;
        font-size: 13.5px;
        color: #1F2937;
        resize: vertical;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }
    #exampleBulkAuditModal .ttm-brm-textarea:focus,
    #exampleBulkAuditRejectModal .ttm-brm-textarea:focus {
        border-color: #818CF8;
        box-shadow: 0 0 0 3px rgba(129,140,248,0.15);
        outline: none;
    }
    #exampleBulkAuditModal .ttm-brm-textarea::placeholder,
    #exampleBulkAuditRejectModal .ttm-brm-textarea::placeholder {
        color: #C4C9D4;
    }
    #exampleBulkAuditModal .modal-footer,
    #exampleBulkAuditRejectModal .modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        border-top: 1px solid #F1F3F6;
        background: #ffffff;
    }
    #exampleBulkAuditModal .ttm-brm-cancel,
    #exampleBulkAuditRejectModal .ttm-brm-cancel {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        border-radius: 10px;
        border: 1.5px solid #E5E7EB;
        background: #F9FAFB;
        color: #6B7280;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    #exampleBulkAuditModal .ttm-brm-cancel:hover,
    #exampleBulkAuditRejectModal .ttm-brm-cancel:hover {
        background: #F3F4F6;
        border-color: #D1D5DB;
        color: #374151;
    }
    #exampleBulkAuditModal .ttm-brm-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #10B981, #34D399);
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(16,185,129,0.28);
        transition: all 0.2s ease;
    }
    #exampleBulkAuditModal .ttm-brm-submit:hover {
        background: linear-gradient(135deg, #059669, #10B981);
        box-shadow: 0 4px 12px rgba(5,150,105,0.32);
    }
    #exampleBulkAuditRejectModal .ttm-brm-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #DC2626, #EF4444);
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(220,38,38,0.28);
        transition: all 0.2s ease;
    }
    #exampleBulkAuditRejectModal .ttm-brm-submit:hover {
        background: linear-gradient(135deg, #B91C1C, #DC2626);
        box-shadow: 0 4px 12px rgba(185,28,28,0.32);
    }
    /* //@mitesh@20072026#TTM_Search - Mobile only: clear fixed app header so
       Bulk Approve/Reject modals are fully visible (desktop keeps margin-top: 9%). */
    @media (max-width: 576px) {
        #exampleBulkAuditModal .modal-dialog,
        #exampleBulkAuditRejectModal .modal-dialog {
            margin: 72px 16px 16px;
            max-width: calc(100% - 32px);
        }
    }

    /* ── Data table (parity with secondary form table view) ── */
    .table-container {
        overflow-y: auto;
        max-height: 70vh;
        height: auto;
        position: relative;
        width: 100%;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #E9EAEC;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
    }
    .activity-table {
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .activity-table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #F9FAFB;
        font-size: 11px;
        font-weight: 700;
        text-transform: none;
        letter-spacing: normal;
        color: #6B7280;
        padding: 13px 16px;
        border: none;
        border-bottom: 1px solid #E5E7EB;
        white-space: nowrap;
        box-shadow: 0 1px 0 #E5E7EB;
    }
    .activity-table tbody td {
        padding: 14px 16px;
        font-size: 13px;
        font-weight: 400;
        color: #374151;
        line-height: 1.5;
        border: none;
        border-bottom: 1px solid #F3F4F6;
        vertical-align: top !important;
        max-width: 400px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .activity-table tbody td.td-audit-details,
    .activity-table tbody td.td-answer-col {
        vertical-align: top !important;
        white-space: normal;
        max-width: 320px;
    }
    .activity-table tbody td.td-form-name {
        white-space: normal;
        overflow: visible;
        text-overflow: unset;
        max-width: 200px;
        min-width: 0;
        word-break: break-word;
        overflow-wrap: anywhere;
        line-height: 1.45;
    }
    .activity-table tbody td.td-form-name a {
        display: block;
        color: #1E6BAD;
        font-weight: 600;
        text-decoration: none;
    }
    .activity-table tbody td.td-form-name a:hover {
        color: #145591;
        text-decoration: none;
    }
    .activity-table .tbl-form-name-text {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        overflow: hidden;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .activity-table .tbl-form-name-text b {
        display: inline;
        font-weight: 600;
    }
    .activity-table .tbl-meta-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        width: 100%;
    }
    .activity-table .tbl-meta-item {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
        width: 100%;
    }
    .activity-table .meta-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #9CA3AF;
        line-height: 1.3;
    }
    .activity-table .meta-value {
        font-size: 13px;
        font-weight: 500;
        color: #1F2937;
        line-height: 1.45;
        word-break: break-word;
    }
    .activity-table tbody tr:hover td {
        background: #FAFBFC;
    }
    .activity-table tbody tr:last-child td {
        border-bottom: none;
    }
    .activity-table tbody td a:not(.btn) {
        color: #1E6BAD;
        font-weight: 600;
    }
    .activity-table tbody td a:not(.btn):hover {
        color: #145591;
    }
    #scrollSentinel { height: 1px; }
    .dt-more-container { display: none !important; }

    @keyframes shimmer-sweep {
        0%   { background-position: -200% 0; }
        100% { background-position:  200% 0; }
    }
    .sh {
        border-radius: 6px;
        background: linear-gradient(90deg, #F3F4F6 25%, #EAEBEE 50%, #F3F4F6 75%);
        background-size: 200% 100%;
        animation: shimmer-sweep 1.4s ease-in-out infinite;
    }
    .shimmer-table-row td {
        padding: 14px 16px;
        border-bottom: 1px solid #F3F4F6;
    }
    .sh-cell { height: 14px; border-radius: 4px; }
    .sh-cell--sm  { width: 48px; }
    .sh-cell--md  { width: 120px; }
    .sh-cell--lg  { width: 180px; }

    @media (max-width: 767px) {
        .table-container {
            height: auto;
            max-height: 70vh;
        }
    }
</style>
<div class="m-content activity-page-content">
<?php $this->load->view('layout/flash_messages'); ?>
	<div class="m-portlet m-portlet--mobile activity-portlet">
		<div class="m-portlet__head activity-page-head">
			<div class="m-portlet__head-caption">
				<div class="activity-page-header">
					<div class="activity-page-header__top">
						<div class="activity-page-header__intro">
							<h1 class="activity-page-header__title">Task To Me</h1>
							<p class="activity-page-header__subtitle">Review audits pending your approval</p>
						</div>
						<div class="filter-bar activity-page-header__tools">

					<div class="activity-page-header__tools-end">
					<?php /* @mitesh@20072026#TTM_Search - Quick search before view toggle / status filters */ ?>
					<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_quick_search'); ?>
					<a id="switchToTabularView" title="Switch to Normal View" href="<?= site_url('admin/web/formviaform/tasktome/approval/audit-list?is_uiSwitch=1') ?>" class="view-toggle-btn">
						<img src="<?= site_url('assets/icons/card_view.png'); ?>" alt="Switch to Card View">
					</a>
					<div class="status-filter-group">
						<button type="button" data-value="1" class="filter-btn status-filter-btn pending <?= $isPending ? $filterBtnClass : '' ?>">
							<span class="filter-dot"></span> Pending
						</button>
						<button type="button" data-value="2" class="filter-btn status-filter-btn completed <?= $isApproved ? $filterBtnClass : '' ?>">
							<span class="filter-dot"></span> Approved
						</button>
						<button type="button" data-value="3" class="filter-btn status-filter-btn rejected <?= $isRejected ? $filterBtnClass : '' ?>">
							<span class="filter-dot"></span> Rejected
						</button>
					</div>
					<span class="filter-bar-divider" aria-hidden="true"></span>
					<button type="button" class="filter-action-btn" data-toggle="modal" data-target="#exampleModal" id="filterBtn">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
						</svg>
						Filter
					</button>
					<a href="<?= site_url('admin/web/formviaform/tasktome/approval/audit-list-table-view') ?>" type="button" class="clear-filter-btn" id="clear_filter" style="display: none;">
						<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
						</svg>
						Clear Filter
					</a>
					</div>

						</div>
					</div>
					<?php $this->load->view("form_via_form/webaudit/tasktome/task_to_me_header", ['activebtn' => $activebtn, 'no_header_enable' => $no_header_enable ?? 0]); ?>
				</div>
			</div>
		</div>
        <div class="m-portlet__body">
			<?php if(!empty($approvals) && $approvals[0]->approve_status == 0): ?>
			<div class="ttm-bulk-actions">
				<button type="button" data-value="1" class="bulkAuditApproval ttm-bulk-btn ttm-bulk-btn--approve" disabled>
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
						<polyline points="20 6 9 17 4 12"></polyline>
					</svg>
					Approve Selected
				</button>
				<button type="button" data-value="1" class="bulkAuditReject ttm-bulk-btn ttm-bulk-btn--reject" disabled>
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
						<line x1="18" y1="6" x2="6" y2="18"></line>
						<line x1="6" y1="6" x2="18" y2="18"></line>
					</svg>
					Reject Selected
				</button>
			</div>
			<?php endif; ?>

			<div class="row p-0 audit_approval_list" style="width:100%">
				<?php
					$this->load->view('form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_data_table_view', [
						'approvals' => $approvals,
						'dynamic_labels' => $dynamic_labels,
					]);
				?>
			</div>
			<div class="dt-more-container mt-2">
				<button class="loadMore btn btn-primary" style="display:none;" rel="<?= (int) $offset ?>"></button>
			</div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>

<!-- Filter Modal -->
 <!-- @mitesh@28042025#filter_btn_ttm - Add modal view below footer  -->
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', [
    'showAnserFilter' => true,
    'showResourceFilter' => true,
    'showAuditStatus' => true,
    'showLineFilter' => $showLineFilter ?? false,
    'lineFilterLabel' => $lineFilterLabel ?? 'Line',
    'showAreaFilter' => $showAreaFilter ?? false,
    'areaFilterLabel' => $areaFilterLabel ?? 'Area',
    'showAuditDateFilter' => $showAuditDateFilter ?? false,
    'auditDateFilterLabel' => $auditDateFilterLabel ?? 'Audit Date',
    'dynamic_labels' => $dynamic_labels,
]); ?>
<!-- /.Filter Modal -->

<div class="modal fade" id="exampleBulkAuditModal" tabindex="-1" role="dialog" aria-labelledby="bulkAuditApprovalModalLabel" aria-hidden="true">
  	<div class="modal-dialog" role="document">
    	<div class="modal-content">
			<form id="bulkAuditApprovalForm" method="POST" action="<?= site_url() ?>admin/form_via_form/webaudit/v3web/FormWebApprovalController/bulkApprovalStore">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
				<div class="modal-header">
					<div class="ttm-brm-header-left">
						<div class="ttm-brm-icon" aria-hidden="true">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
								<polyline points="20 6 9 17 4 12"></polyline>
							</svg>
						</div>
						<div>
							<h5 class="modal-title" id="bulkAuditApprovalModalLabel">Bulk Audit Approval</h5>
							<p class="ttm-brm-subtitle">Add a remark before approving selected audits</p>
						</div>
					</div>
					<button type="button" class="ttm-brm-close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="ttm-brm-field">
						<label class="ttm-brm-label" for="bulkAuditApprovalRemark">Remark</label>
						<textarea id="bulkAuditApprovalRemark" name="approver_remark" class="ttm-brm-textarea" placeholder="Enter your approval remark (optional)" rows="4"><?= htmlspecialchars((string) (isset($_GET['remark']) ? $_GET['remark'] : ''), ENT_QUOTES, 'UTF-8') ?></textarea>
					</div>
					<input type="hidden" name="fvf_main_audit_id" value="">
				</div>
				<div class="modal-footer">
					<button type="button" class="ttm-brm-cancel" data-dismiss="modal">Cancel</button>
					<button type="submit" value="1" name="approve_status" class="ttm-brm-submit">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						Approve
					</button>
				</div>
			</form>
    	</div>
  	</div>
</div>
<div class="modal fade" id="exampleBulkAuditRejectModal" tabindex="-1" role="dialog" aria-labelledby="bulkAuditRejectModalLabel" aria-hidden="true">
  	<div class="modal-dialog" role="document">
    	<div class="modal-content">
			<form id="bulkAuditRejectForm" method="POST" action="<?= site_url() ?>admin/form_via_form/webaudit/v3web/FormWebApprovalController/bulkApprovalStore">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
				<div class="modal-header">
					<div class="ttm-brm-header-left">
						<div class="ttm-brm-icon" aria-hidden="true">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
								<line x1="18" y1="6" x2="6" y2="18"></line>
								<line x1="6" y1="6" x2="18" y2="18"></line>
							</svg>
						</div>
						<div>
							<h5 class="modal-title" id="bulkAuditRejectModalLabel">Bulk Audit Reject</h5>
							<p class="ttm-brm-subtitle">Add a remark before rejecting selected audits</p>
						</div>
					</div>
					<button type="button" class="ttm-brm-close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="ttm-brm-field">
						<label class="ttm-brm-label" for="bulkAuditRejectRemark">Remark</label>
						<textarea id="bulkAuditRejectRemark" name="approver_remark" class="ttm-brm-textarea" placeholder="Enter your rejection remark (optional)" rows="4"><?= htmlspecialchars((string) (isset($_GET['remark']) ? $_GET['remark'] : ''), ENT_QUOTES, 'UTF-8') ?></textarea>
					</div>
					<input type="hidden" name="fvf_main_audit_id" value="">
				</div>
				<div class="modal-footer">
					<button type="button" class="ttm-brm-cancel" data-dismiss="modal">Cancel</button>
					<button type="submit" value="2" name="approve_status" class="ttm-brm-submit">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
						Reject
					</button>
				</div>
			</form>
    	</div>
  	</div>
</div>

<?php /* @mitesh@20072026#TTM_Search - Quick search scripts */ ?>
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_quick_search_scripts'); ?>

<script>
	$(function(){
		<?php
		if(isset($_GET['clearfilter']) && $_GET['clearfilter'] == 1)
		{
			?>
			$('#clear_filter').css('display', 'inline-flex');
			<?php
		}
		?>
	});

	$(document).on('click', '.status-filter-btn', function() {
		$('.status-filter-btn').removeClass('active');
		$(this).addClass('active');
	});

	var dynamicLabel = JSON.parse('<?=json_encode($dynamic_labels); ?>');
	function searchFilter(){
		var filter_search = $('.search_filter').val();
		if(filter_search != undefined || filter_search != ''){
			var offset = 0;
		}
		$('.loadMore').attr('rel',0);
		formList();
	}

	function _shimmerRowHTML() {
		var row = '<tr class="shimmer-table-row">';
		if (document.querySelector('.th-checkbox-col')) {
			row += '<td class="td-checkbox-col"><div class="sh sh-cell sh-cell--sm"></div></td>';
		}
		row += '<td><div class="sh sh-cell sh-cell--lg"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--sm"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--md"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--lg"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--md"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--lg"></div></td>';
		return row + '</tr>';
	}
	function showShimmer(count) {
		var tbody = document.querySelector('.activity_list_data');
		if (!tbody) return;
		var html = '';
		for (var i = 0; i < count; i++) { html += _shimmerRowHTML(); }
		tbody.insertAdjacentHTML('beforeend', html);
	}
	function removeShimmers() {
		document.querySelectorAll('.shimmer-table-row').forEach(function(el){ el.remove(); });
	}

	var isLoading = false;
	var hasMoreData = <?= json_encode((bool) $is_more_data) ?>;
	var xhr;
	function formList(){
		if (isLoading) return;
		if (xhr && xhr.readyState !== 4) {
			xhr.abort();
		}
		var filter_status = $('.search_filter').val();
		var offset = $('.loadMore').attr('rel');
		if(offset == 0){
			document.querySelector('.audit_approval_list').innerHTML = '';
		}

		if(filter_status == 1){
			$('.bulkAuditApproval').show();
			$('.bulkAuditReject').show();
		} else {
			$('.bulkAuditApproval').hide();
			$('.bulkAuditReject').hide();
			$('.rowCheckbox').prop('checked', false);
			$('#approvalSelectAll').prop('checked', false).prop('indeterminate', false);
			updateBulkActionButtonsState();
		}

		isLoading = true;
		if (offset != 0) {
			showShimmer(2);
		}

		var formDataArray = $('#filter').serializeArray();
		var formDataObject = {};
		$.each(formDataArray, function(index, item) {
			if (item.name === 'clearfilter') {
				return;
			}
            formDataObject[item.name] = item.value;
        });

		//@mitesh@20072026#TTM_Search - Pass listing quick search with table-view AJAX filter
		var generalSearch = typeof getTtmGeneralSearchForRequest === 'function'
			? getTtmGeneralSearchForRequest()
			: (typeof getActivityGeneralSearchValue === 'function' ? getActivityGeneralSearchValue() : '');

		var queryString = $.param(formDataObject);
		if (typeof appendGeneralSearchToUrl === 'function') {
			queryString = appendGeneralSearchToUrl(queryString, generalSearch);
		} else if (generalSearch) {
			//@mitesh@20072026#TTM_Search - Keep general_search in URL separately from modal filter
			queryString += (queryString ? '&' : '') + 'general_search=' + encodeURIComponent(generalSearch);
		}
		var hasModalFilter = false;
		if (typeof hasActivityModalFilterFields === 'function' && typeof getActivityFilledFilterFields === 'function') {
			hasModalFilter = hasActivityModalFilterFields(getActivityFilledFilterFields(formDataArray));
		} else {
			['checksheet_name','ticket_no','main_answer','auditor_name','resource_name','unique_no','area','line','audit_from_date','audit_to_date'].forEach(function(k) {
				if (formDataObject[k]) hasModalFilter = true;
			});
		}
		if (hasModalFilter) {
			queryString += (queryString ? '&' : '') + 'clearfilter=1';
		}
		var newUrl = window.location.origin + window.location.pathname + (queryString ? '?' + queryString : '');
		window.history.pushState({ path: newUrl }, '', newUrl);
		if (typeof syncActivityQuickSearchActions === 'function') {
			syncActivityQuickSearchActions();
		}
		document.getElementById('switchToTabularView').href = newUrl.replace('approval/audit-list-table-view', 'approval/audit-list');

		var postData = {
			offset: offset,
			filter: formDataObject,
			general_search: generalSearch,
			newUrl: newUrl,
			tableView: true
		};
		if (typeof withTtmCsrfToken === 'function') {
			postData = withTtmCsrfToken(postData);
		}

		xhr = $.ajax({
			type: 'POST',
			global: false,
			url: site_url + 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/auditApprovalsListFilter',
			data: postData,
			success: function(data) {
				removeShimmers();
				makeFilterBtnActive();
				data = JSON.parse(data);
				if (offset == 0) {
					$('.audit_approval_list').append(data.view);
				} else {
					var tbody = document.querySelector('.activity_list_data');
					if (tbody) {
						tbody.insertAdjacentHTML('beforeend', data.view);
					}
				}
				$('.loadMore').attr('rel', data.offset);
				hasMoreData = !!data.is_more_data;
				if (formDataObject) {
					$('#clear_filter').css('display', 'inline-flex');
				}
				hideClearButton(formDataArray);
				isLoading = false;
				updateBulkActionButtonsState();
				updateSelectAllCheckboxState();
				$('#exampleModal').modal('hide');
			},
			error: function() {
				removeShimmers();
				isLoading = false;
			}
		});
	}

	$(function(){
		var sentinel = document.getElementById('scrollSentinel');
		if (!sentinel || !window.IntersectionObserver) return;

		var scrollRoot = document.querySelector('.table-container');
		var observerOptions = { rootMargin: '200px 0px' };
		if (scrollRoot) {
			observerOptions.root = scrollRoot;
		}

		var observer = new IntersectionObserver(function(entries) {
			entries.forEach(function(entry) {
				if (entry.isIntersecting && hasMoreData && !isLoading) {
					formList();
				}
			});
		}, observerOptions);

		observer.observe(sentinel);
	});

	window.addEventListener('pageshow', function() {
		if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
            var filter_status = $('.search_filter').val();
            if(filter_status == 2){
                searchFilter();
				$('.search_filter').val(filter_status).trigger('change');
            }
        }
	});

	// $('.search_filter').select2({
	// 	minimumResultsForSearch: Infinity
	// });

	function getSelectedApprovalIds() {
		var selectedApprovals = [];
		$('.approval_checkbox:checked').each(function() {
			selectedApprovals.push($(this).val());
		});
		return selectedApprovals;
	}

	function updateBulkActionButtonsState() {
		var hasSelection = getSelectedApprovalIds().length > 0;
		$('.bulkAuditApproval, .bulkAuditReject').prop('disabled', !hasSelection);
	}

	function updateSelectAllCheckboxState() {
		var $checkboxes = $('.approval_checkbox');
		var $selectAll = $('#approvalSelectAll');
		if (!$selectAll.length) {
			return;
		}
		if (!$checkboxes.length) {
			$selectAll.prop('checked', false).prop('indeterminate', false);
			return;
		}
		var checkedCount = $checkboxes.filter(':checked').length;
		$selectAll.prop('checked', checkedCount === $checkboxes.length);
		$selectAll.prop('indeterminate', checkedCount > 0 && checkedCount < $checkboxes.length);
	}

	$(document).on('change', '#approvalSelectAll', function() {
		var isChecked = $(this).prop('checked');
		$('.approval_checkbox').prop('checked', isChecked);
		updateBulkActionButtonsState();
	});

	$(document).on('change', '.approval_checkbox', function() {
		updateBulkActionButtonsState();
		updateSelectAllCheckboxState();
	});

	$(document).on('click', '.bulkAuditApproval', function() {
		if ($(this).prop('disabled')) {
			return;
		}

		var selectedApprovals = getSelectedApprovalIds();
		if (selectedApprovals.length === 0) {
			return;
		}

		$('#bulkAuditApprovalForm [name="fvf_main_audit_id"]').val(selectedApprovals.join(','));
		$('#exampleBulkAuditModal').modal('show');
	});
	$(document).on('click', '.bulkAuditReject', function() {
		if ($(this).prop('disabled')) {
			return;
		}

		var selectedApprovals = getSelectedApprovalIds();
		if (selectedApprovals.length === 0) {
			return;
		}

		$('#bulkAuditRejectForm [name="fvf_main_audit_id"]').val(selectedApprovals.join(','));
		$('#exampleBulkAuditRejectModal').modal('show');
	});

	function showBulkAuditConfirmSwal(config) {
		var htmlContent = '';

		if (config.isApprove) {
			htmlContent = '<div class="ttm-bulk-swal-hero">'
				+ '<div class="ttm-bulk-swal-icon ttm-bulk-swal-icon--approve" aria-hidden="true">&#10003;</div>'
				+ '<span class="dfos-confirm-badge">' + config.badgeLabel + '</span>'
				+ '</div>';
		} else {
			htmlContent = '<span class="dfos-confirm-badge">' + config.badgeLabel + '</span>';
		}

		var swalOptions = {
			title: ' ',
			html: htmlContent
				+ '<p class="dfos-confirm-title">Are you sure?</p>'
				+ '<p class="dfos-confirm-text">' + config.message + '</p>',
			showCancelButton: true,
			confirmButtonText: config.confirmButtonText,
			cancelButtonText: 'Cancel',
			allowOutsideClick: false,
			buttonsStyling: false,
			customClass: {
				popup: 'dfos-confirm-popup',
				confirmButton: 'dfos-confirm-btn ' + (config.isApprove ? 'dfos-confirm-btn--primary' : 'dfos-confirm-btn--danger'),
				cancelButton: 'dfos-confirm-btn dfos-confirm-btn--cancel'
			}
		};

		if (!config.isApprove) {
			swalOptions.icon = 'warning';
		}

		return Swal.fire(swalOptions);
	}

	$('#bulkAuditApprovalForm').on('submit', function(e) {
		e.preventDefault();
		var form = this;
		var $form = $(form);

		showBulkAuditConfirmSwal({
			isApprove: true,
			badgeLabel: 'Approve Selected',
			message: 'You are about to <strong>approve</strong> the selected audit(s). Do you want to continue?',
			confirmButtonText: 'Yes, Approve'
		}).then(function(result) {
			if (!result.isConfirmed) {
				return;
			}
			var $approveStatus = $form.find('input[name="approve_status"]');
			if (!$approveStatus.length) {
				$('<input>', { type: 'hidden', name: 'approve_status', value: '1' }).appendTo($form);
			} else {
				$approveStatus.val('1');
			}
			form.submit();
		});
	});

	$('#bulkAuditRejectForm').on('submit', function(e) {
		e.preventDefault();
		var form = this;
		var $form = $(form);

		showBulkAuditConfirmSwal({
			isApprove: false,
			badgeLabel: 'Reject Selected',
			message: 'You are about to <strong>reject</strong> the selected audit(s). Do you want to continue?',
			confirmButtonText: 'Yes, Reject'
		}).then(function(result) {
			if (!result.isConfirmed) {
				return;
			}
			var $approveStatus = $form.find('input[name="approve_status"]');
			if (!$approveStatus.length) {
				$('<input>', { type: 'hidden', name: 'approve_status', value: '2' }).appendTo($form);
			} else {
				$approveStatus.val('2');
			}
			form.submit();
		});
	});

	$(function() {
		updateBulkActionButtonsState();
	});

	const queryString = window.location.search;
	if(queryString.includes('filter_status')) {
		document.getElementById('switchToTabularView').href = document.getElementById('switchToTabularView').href + queryString;
	}
</script>

<script>
document.getElementById('switchToTabularView').addEventListener('click', function (e) {
    const baseUrl = this.getAttribute('href');
    const queryString = window.location.search; // gets latest query string
	queryString = ""; //@kiran@11022026#tableviewuisession
    if (queryString) {
        e.preventDefault();
        window.location.href = baseUrl + queryString;
    }
});
</script>

<?php
$this->load->view("layout/image_preview");
?>