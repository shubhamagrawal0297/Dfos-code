<?php
/**
 * Activity page only — modal & SweetAlert2 presentation (no business logic).
 * Scoped via body.activity-page-ui set on Activity list / detail pages.
 */
?>
<style>
    /* ── Bootstrap modals (Activity page) ── */
    body.activity-page-ui .modal.activity-page-modal.show {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 1.75rem 12px !important;
    }
    body.activity-page-ui .submission-edit-modal.activity-page-modal.show {
        align-items: flex-start !important;
        padding-top: 72px !important;
        padding-bottom: 16px !important;
        overflow: hidden !important;
    }
    /* Fallback selectors for older bootstrap state classes */
    .submission-edit-modal.activity-page-modal.show,
    .submission-edit-modal.activity-page-modal.in,
    .submission-edit-modal.activity-page-modal[style*="display: block"] {
        display: flex !important;
        align-items: flex-start !important;
        justify-content: center !important;
        padding-top: 72px !important;
        padding-bottom: 16px !important;
        overflow: hidden !important;
    }
    body.activity-page-ui .modal.activity-page-modal.show .modal-dialog {
        margin: 0 auto !important;
        top: auto !important;
        transform: none !important;
    }
    .submission-edit-modal.activity-page-modal.show .modal-dialog,
    .submission-edit-modal.activity-page-modal.in .modal-dialog,
    .submission-edit-modal.activity-page-modal[style*="display: block"] .modal-dialog {
        margin: 0 auto !important;
        top: 0 !important;
        transform: none !important;
    }
    body.activity-page-ui .submission-edit-modal.activity-page-modal .submission-edit-modal__dialog {
        width: min(900px, calc(100% - 24px)) !important;
        max-width: min(900px, calc(100% - 24px)) !important;
        min-height: 0 !important;
    }
    body.activity-page-ui .nc-detail-modal.activity-page-modal .nc-detail-modal__dialog {
        width: min(560px, calc(100% - 24px)) !important;
        max-width: min(560px, calc(100% - 24px)) !important;
        min-height: 0 !important;
    }
    @media (max-width: 767.98px) {
        body.activity-page-ui .modal.activity-page-modal.show {
            align-items: flex-start !important;
            padding: 0.75rem 8px !important;
        }
        body.activity-page-ui .submission-edit-modal.activity-page-modal.show {
            padding-top: 12px !important;
            padding-bottom: 8px !important;
        }
        .submission-edit-modal.activity-page-modal.show,
        .submission-edit-modal.activity-page-modal.in,
        .submission-edit-modal.activity-page-modal[style*="display: block"] {
            padding-top: 12px !important;
            padding-bottom: 8px !important;
        }
        body.activity-page-ui .submission-edit-modal.activity-page-modal .submission-edit-modal__dialog,
        body.activity-page-ui .nc-detail-modal.activity-page-modal .nc-detail-modal__dialog {
            width: calc(100% - 16px) !important;
            max-width: calc(100% - 16px) !important;
        }
    }
    body.activity-page-ui .activity-page-modal .modal-content,
    body.activity-page-ui .submission-edit-modal .modal-content.submission-edit-modal__content {
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 64px rgba(15, 23, 42, 0.14), 0 4px 16px rgba(15, 23, 42, 0.06);
    }
    body.activity-page-ui .submission-edit-modal .modal-content.submission-edit-modal__content {
        margin-top: 5% !important;
    }
    body.activity-page-ui .activity-page-modal .modal-header,
    body.activity-page-ui .submission-edit-modal .modal-content .modal-header.submission-edit-modal__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 18px !important;
        min-height: 0;
        border-bottom: 1px solid #E5E7EB;
        background: #ffffff;
        box-shadow: 0 1px 0 rgba(15, 23, 42, 0.04);
    }
    body.activity-page-ui .activity-page-modal .modal-header .modal-title,
    body.activity-page-ui .submission-edit-modal .submission-edit-modal__title {
        margin: 0;
        padding: 0;
        font-size: 17px;
        font-weight: 700;
        color: #111827;
        line-height: 1.25;
    }
    body.activity-page-ui .activity-page-modal .modal-header .close,
    body.activity-page-ui .submission-edit-modal .submission-edit-modal__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        padding: 0 !important;
        margin: 0 !important;
        border: none;
        border-radius: 8px;
        background: transparent !important;
        color: #64748B;
        font-size: 20px;
        line-height: 1;
        opacity: 1;
        float: none;
        text-shadow: none;
    }
    body.activity-page-ui .activity-page-modal .modal-header .close:hover,
    body.activity-page-ui .submission-edit-modal .submission-edit-modal__close:hover {
        background: #F3F4F6 !important;
        color: #111827;
    }
    body.activity-page-ui .activity-page-modal .modal-body,
    body.activity-page-ui .submission-edit-modal .modal-content .modal-body.submission-edit-modal__body {
        padding: 18px 20px 20px !important;
        background: #F8FAFC;
        border-top: none;
    }
    body.activity-page-ui .submission-edit-modal .modal-content .modal-body.submission-edit-modal__body,
    body.activity-page-ui .nc-detail-modal .modal-content .modal-body.nc-detail-modal__body {
        max-height: calc(84vh - 110px);
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* NC Details modal shell */
    .nc-detail-modal .nc-detail-modal__dialog {
        max-width: 560px;
        width: calc(100% - 32px);
        margin: 1.75rem auto;
    }
    .nc-detail-modal .modal-content.nc-detail-modal__content {
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 64px rgba(15, 23, 42, 0.14);
    }
    .nc-detail-modal .modal-header.nc-detail-modal__header {
        padding: 14px 18px !important;
        border-bottom: 1px solid #E5E7EB;
        background: #FFFFFF;
    }
    .nc-detail-modal .nc-detail-modal__title {
        font-size: 17px;
        font-weight: 700;
        color: #111827;
    }
    .nc-detail-modal .nc-detail-modal__close {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0 !important;
        margin: 0 !important;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        background: #FFFFFF !important;
        opacity: 1;
        color: #64748B;
        cursor: pointer !important;
        float: none;
        text-shadow: none;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .nc-detail-modal .nc-detail-modal__close span {
        display: block;
        line-height: 1;
        font-size: 22px;
        font-weight: 400;
    }
    .nc-detail-modal .nc-detail-modal__close:hover {
        background: #F3F4F6 !important;
        border-color: #CBD5E1;
        color: #111827;
    }
    .nc-detail-modal .modal-body.nc-detail-modal__body {
        padding: 16px 18px 18px !important;
        background: #F1F5F9;
    }
    body.activity-page-ui .nc-detail-modal .modal-body.nc-detail-modal__body,
    .nc-detail-modal .modal-body.nc-detail-modal__body {
        max-height: calc(84vh - 110px);
        overflow-y: auto;
    }

    /* QR / image preview modals when opened from Activity */
    body.activity-page-ui #auditQRcodeModel .qr-preview-modal__header,
    body.activity-page-ui #imagePreviewModal .img-preview-modal__header {
        padding: 12px 18px;
    }
    body.activity-page-ui #auditQRcodeModel .qr-preview-modal__body,
    body.activity-page-ui #imagePreviewModal .img-preview-modal__body {
        background: #F8FAFC;
    }

    /* ── SweetAlert2 — screenshot-style confirm (Activity page only) ── */
    body.activity-page-ui .dfos-confirm-popup.swal2-popup {
        width: min(440px, calc(100vw - 32px)) !important;
        padding: 32px 28px 26px !important;
        border-radius: 16px !important;
        border: 1px solid #E5E7EB !important;
        box-shadow: 0 24px 64px rgba(15, 23, 42, 0.16), 0 4px 16px rgba(15, 23, 42, 0.08) !important;
        font-family: inherit !important;
        text-align: center !important;
    }
    body.activity-page-ui .dfos-confirm-popup .swal2-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 0;
    }
    body.activity-page-ui .dfos-confirm-popup .swal2-icon {
        margin: 0 auto 14px !important;
        border: none !important;
    }
    body.activity-page-ui .dfos-confirm-popup .swal2-icon.swal2-warning {
        width: 56px !important;
        height: 56px !important;
        border: none !important;
        border-radius: 50% !important;
        background: #FEF3C7 !important;
        color: #92400E !important;
        box-shadow: none !important;
    }
    body.activity-page-ui .dfos-confirm-popup .swal2-icon.swal2-warning .swal2-icon-content {
        font-size: 28px !important;
        font-weight: 700 !important;
        color: #92400E !important;
        line-height: 56px !important;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-badge {
        display: inline-block;
        margin: 0 0 10px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #FFFBEB;
        color: #92400E;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        line-height: 1.3;
    }
    body.activity-page-ui .dfos-confirm-popup .swal2-title {
        display: none !important;
    }
    body.activity-page-ui .dfos-confirm-popup .swal2-html-container {
        margin: 0 0 22px !important;
        padding: 0 !important;
        font-size: 14px !important;
        font-weight: 400 !important;
        color: #6B7280 !important;
        line-height: 1.55 !important;
        text-align: center !important;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-title {
        margin: 0 0 8px;
        font-size: 22px;
        font-weight: 700;
        color: #111827;
        line-height: 1.3;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-text {
        margin: 0;
        font-size: 14px;
        color: #6B7280;
        line-height: 1.55;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-text strong {
        color: #374151;
        font-weight: 600;
    }
    body.activity-page-ui .dfos-confirm-popup .swal2-actions {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 12px !important;
        width: 100% !important;
        margin: 0 !important;
        flex-wrap: wrap;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-height: 42px !important;
        padding: 0 22px !important;
        margin: 0 !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.22) !important;
        transition: background 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease !important;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-btn--primary {
        border: none !important;
        background: linear-gradient(135deg, #F59E0B, #FBBF24) !important;
        color: #ffffff !important;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-btn--primary:hover {
        background: linear-gradient(135deg, #D97706, #F59E0B) !important;
        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.32) !important;
        transform: translateY(-1px);
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-btn--danger {
        border: none !important;
        background: linear-gradient(135deg, #DC2626, #EF4444) !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(220, 38, 38, 0.28) !important;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-btn--danger:hover {
        background: linear-gradient(135deg, #B91C1C, #DC2626) !important;
        box-shadow: 0 4px 12px rgba(185, 28, 28, 0.35) !important;
        transform: translateY(-1px);
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-btn--cancel {
        border: none !important;
        background: #EEF2FF !important;
        color: #374151 !important;
        box-shadow: none !important;
    }
    body.activity-page-ui .dfos-confirm-popup .dfos-confirm-btn--cancel:hover {
        background: #E0E7FF !important;
        color: #111827 !important;
        transform: translateY(-1px);
    }

    /* Page header back button (matches Secondary Form List reference) */
    body.activity-page-ui .dfos-page-back-btn,
    .activity-detail-back-btn {
        display: inline-flex !important;
        align-items: center;
        gap: 4px;
        padding: 5px 12px !important;
        width: auto !important;
        height: auto !important;
        min-height: 32px;
        border-radius: 6px !important;
        border: 1px solid #5570F1 !important;
        background: transparent !important;
        color: #5570F1 !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        text-decoration: none !important;
        text-transform: none !important;
        box-shadow: none !important;
        line-height: 1.4 !important;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }
    body.activity-page-ui .dfos-page-back-btn:hover,
    .activity-detail-back-btn:hover {
        background: rgba(85, 112, 241, 0.06) !important;
        border-color: #5570F1 !important;
        color: #4461E8 !important;
        text-decoration: none !important;
    }
    body.activity-page-ui .dfos-page-back-btn__chev,
    .activity-detail-back-btn__chev {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
    }
</style>
<script>
    (function() {
        if (document.body) {
            document.body.classList.add('activity-page-ui');
        } else {
            document.addEventListener('DOMContentLoaded', function() {
                document.body.classList.add('activity-page-ui');
            });
        }
    })();
</script>
