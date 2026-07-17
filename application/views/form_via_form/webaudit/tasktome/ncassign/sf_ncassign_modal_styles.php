<style>
    /* //@mitesh@17072026#AuditScreenNewUI - Modal layering/offset fix for the
       NC-assign pages (same approach as the audit submission screen). The fixed
       page header (.m-header, z-index 9999) sat above Bootstrap's default modal
       z-index (1050), so modals could render behind/flush with it. Raise the
       modals + backdrop above the header and reserve top padding so every modal
       (Approval Detail, Assign NC, Approve NC, Answer Detail — all carry
       .sf-ncassign-modal) always keeps a clear margin below the header.
       .modal-dialog-centered keeps centering itself within the remaining space,
       so nothing can slide up under the header. Pure CSS: Bootstrap's
       show/hide/backdrop behavior is untouched. */
    .modal.sf-ncassign-modal {
        z-index: 10050 !important;
        /* padding-top: 2% !important; */
    }

    .modal-backdrop {
        z-index: 10040 !important;
    }

    .sf-ncassign-modal .modal-dialog {
        max-width: 780px;
    }
    .sf-ncassign-modal.sf-ncassign-modal--wide .modal-dialog {
        max-width: 920px;
    }
    .sf-ncassign-modal__detail-grid {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }
    .sf-ncassign-modal__detail-item {
        font-size: 14px;
        line-height: 1.55;
        color: #334155;
    }
    .sf-ncassign-modal__detail-item strong {
        display: inline-block;
        min-width: 130px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-right: 8px;
        vertical-align: top;
    }
    .sf-ncassign-modal__detail-item span,
    .sf-ncassign-modal__detail-item .sf-ncassign-modal__detail-value {
        color: #1f2937;
        font-weight: 500;
        word-break: break-word;
    }
    .sf-ncassign-modal__section-divider {
        border: 0;
        border-top: 1px solid #eef2f7;
        margin: 18px 0;
    }
    .sf-ncassign-modal__detail-table-wrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
    }
    .sf-ncassign-modal .sf-ncassign-detail-table {
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .sf-ncassign-modal .sf-ncassign-detail-table thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 12px 14px !important;
        white-space: nowrap;
        vertical-align: middle;
    }
    .sf-ncassign-modal .sf-ncassign-detail-table tbody td {
        padding: 12px 14px !important;
        font-size: 13px;
        color: #334155;
        border-top: 1px solid #eef2f7 !important;
        vertical-align: top;
        white-space: nowrap;
    }
    .sf-ncassign-modal .sf-ncassign-detail-table tbody tr:hover td {
        background: #fafbfc;
    }
    .sf-ncassign-modal .sf-formname-modal__field label {
        text-transform: none;
        letter-spacing: normal;
        font-size: 13px;
    }
    .sf-ncassign-modal .sf-formname-modal__field .form-control,
    .sf-ncassign-modal .sf-formname-modal__field textarea.form-control {
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        color: #1f2937 !important;
        background: #fff !important;
    }
    .sf-ncassign-modal .sf-formname-modal__field .form-control:focus,
    .sf-ncassign-modal .sf-formname-modal__field textarea.form-control:focus {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
    }
    .sf-ncassign-modal .sf-ncassign-modal__footer .btn-success,
    .sf-ncassign-modal .sf-ncassign-modal__footer .btn-primary {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        color: #fff;
    }
    .sf-ncassign-modal .sf-ncassign-modal__footer .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        color: #fff;
    }
    .sf-ncassign-modal .sf-ncassign-modal__footer .btn-secondary {
        background: #fff;
        border: 1px solid #dbe3ee;
        color: #475569;
    }

    .sf-ncassign-modal .sf-formname-modal__close,
    .sf-ncassign-modal button.close.sf-formname-modal__close {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin: 0;
        padding: 0;
        width: 36px;
        height: 36px;
        border: 1px solid #dbe3ee !important;
        border-radius: 10px;
        background: #ffffff !important;
        opacity: 1 !important;
        color: #64748b !important;
        font-size: 22px;
        line-height: 1;
        text-shadow: none !important;
        cursor: pointer !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    .sf-ncassign-modal .sf-formname-modal__close > span {
        display: block;
        line-height: 1;
        font-weight: 600;
        pointer-events: none;
    }

    .sf-ncassign-modal .sf-formname-modal__close:hover,
    .sf-ncassign-modal .sf-formname-modal__close:focus {
        background: #f1f5f9 !important;
        border-color: #cbd5e1 !important;
        color: #334155 !important;
        opacity: 1 !important;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        transform: translateY(-1px);
        cursor: pointer !important;
        text-decoration: none !important;
    }

    .sf-ncassign-modal .sf-formname-modal__close:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
</style>
