<?php
$this->load->view("layout/header");
$is_show = 1;
$redirect_url = $this->input->get('redirect'); // @maulik@23092024- ##backURL
if ($mainform_data->is_secondary == 1) {
    $is_show = 0;
}
?>
<style type="text/css">
    .section_btns {
        text-align: left;
        font-size: 16px;
        /*        width: 90%;*/
        width: 87%;
    }

    .section-name-button {
        margin-top: 2.2rem;
    }
    /* @gunjan@25062024-css added to fix sidebar menus */
    .m-aside-menu .m-menu__nav > .m-menu__item > .m-menu__link > .m-menu__link-text {
        display: block;
        /* margin-top: -1.25rem; @maulik@06012025 ## commented because of mismatching issue with workflow listing screen */ 
        text-align: center;
        font-weight: 400;
    }

    .m-aside-menu .m-menu__nav > .m-menu__item > .m-menu__link {
        display: block;
        position: relative;
        text-align: center;
        /* height: 82px; @maulik@06012025 ## commented because of mismatching issue with workflow listing screen */
        padding: 1.25rem 1rem;
    }
    .m-portlet{
        margin-bottom: 0px!important;
    }

    /* //@mitesh@10082026#PqcsUploadWizardUi - Step guide + drag-drop upload (UI only) */
    .pqcs-wizard-page {
        max-width: none;
        width: 100%;
        margin: 0 0 24px;
        box-sizing: border-box;
    }
    .m-body .m-content.pqcs-wizard-page {
        padding-top: 0;
    }
    .pqcs-page-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
        width: 100%;
    }
    .pqcs-page-head__title {
        flex: 1 1 auto;
        min-width: 0;
        text-align: left;
    }
    .pqcs-page-head h4 {
        margin: 0;
        color: #1e3a8a;
        font-weight: 700;
        font-size: 20px;
        text-align: left;
    }
    .pqcs-page-head__meta {
        margin: 4px 0 0;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.4;
        color: #64748b;
    }
    .pqcs-page-head__actions {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-left: auto;
        flex-shrink: 0;
    }
    /* Match Activity Detail back button (audit_activity_list_detail) */
    .pqcs-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        height: auto;
        min-height: 32px;
        border-radius: 6px;
        border: 1px solid #5570F1;
        background: transparent;
        color: #5570F1;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        text-transform: none;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        box-shadow: none;
        flex-shrink: 0;
        margin: 0;
    }
    .pqcs-back-btn:hover {
        background: rgba(85, 112, 241, 0.06);
        border-color: #5570F1;
        color: #4461E8;
        text-decoration: none;
    }
    .pqcs-back-btn__chev {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
    }
    /* Match Back button size/alignment; red outline for delete only */
    .pqcs-delete-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        height: auto;
        min-height: 32px;
        border-radius: 6px;
        border: 1px solid #dc2626;
        background: transparent;
        color: #dc2626;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        text-transform: none;
        line-height: 1.2;
        box-shadow: none;
        flex-shrink: 0;
        margin: 0;
        float: none !important;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        box-sizing: border-box;
        vertical-align: middle;
    }
    .pqcs-delete-btn:hover,
    .pqcs-delete-btn:focus {
        background: rgba(220, 38, 38, 0.06);
        border-color: #dc2626;
        color: #b91c1c;
        text-decoration: none;
    }
    .pqcs-delete-btn__icon {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
        display: inline-flex;
        align-items: center;
    }
    .pqcs-page-head__actions .pqcs-delete-btn,
    .pqcs-page-head__actions .pqcs-back-btn {
        align-self: center;
    }
    /* //@mitesh@10082026#PqcsConnectedStepper - linear 1---2---3---4 UI only */
    .pqcs-stepper {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        gap: 0;
        margin: 8px 0 16px;
        padding: 18px 12px 16px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        overflow-x: auto;
    }
    .pqcs-stepper__seg {
        display: flex;
        align-items: stretch;
        flex: 1 1 0;
        min-width: 150px;
    }
    .pqcs-stepper__seg:last-child {
        flex: 1 1 0;
    }
    .pqcs-stepper__item {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 8px;
        padding: 14px 12px 12px;
        border-radius: 12px;
        border: 1px solid #e8eef5;
        background: #f8fafc;
        opacity: 0.85;
        position: relative;
        min-width: 0;
    }
    .pqcs-stepper__item.is-done {
        opacity: 1;
        border-color: #bbf7d0;
        background: #f0fdf4;
    }
    .pqcs-stepper__item.is-current {
        opacity: 1;
        border-color: #93c5fd;
        background: #eff6ff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    .pqcs-stepper__connector {
        width: 28px;
        flex: 0 0 28px;
        align-self: center;
        height: 0;
        border-top: 2px dotted #cbd5e1;
        margin: 0 2px;
        position: relative;
        top: -6px;
    }
    .pqcs-stepper__seg.is-done-path .pqcs-stepper__connector {
        border-top-color: #86efac;
    }
    .pqcs-stepper__seg.is-current-path .pqcs-stepper__connector {
        border-top-color: #93c5fd;
    }
    .pqcs-stepper__icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        background: #e2e8f0;
        color: #64748b;
        flex-shrink: 0;
        line-height: 1;
    }
    .pqcs-stepper__item.is-done .pqcs-stepper__icon {
        background: #16a34a;
        color: #fff;
    }
    .pqcs-stepper__item.is-current .pqcs-stepper__icon {
        background: #2563eb;
        color: #fff;
    }
    .pqcs-stepper__head {
        display: flex;
        align-items: baseline;
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
        line-height: 1.25;
    }
    .pqcs-stepper__num {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
    }
    .pqcs-stepper__item.is-done .pqcs-stepper__num {
        color: #15803d;
    }
    .pqcs-stepper__item.is-current .pqcs-stepper__num {
        color: #1d4ed8;
    }
    .pqcs-stepper__title {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }
    .pqcs-stepper__desc {
        font-size: 11px;
        color: #64748b;
        line-height: 1.35;
        margin: 0;
        max-width: 100%;
    }
    .pqcs-stepper__badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: auto;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        background: #e2e8f0;
        color: #475569;
    }
    .pqcs-stepper__item.is-done .pqcs-stepper__badge {
        background: #dcfce7;
        color: #15803d;
    }
    .pqcs-stepper__item.is-current .pqcs-stepper__badge {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .pqcs-hint {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 18px;
        padding: 10px 14px;
        border-radius: 10px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        font-size: 13px;
        color: #1e40af;
        line-height: 1.4;
    }
    .pqcs-hint__icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #2563eb;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        font-style: normal;
    }
    /* //@mitesh@03092026#PqcsViewerWizardUi - SCP L1 notice (presentation only) */
    .pqcs-hint.is-warn {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }
    .pqcs-hint.is-warn .pqcs-hint__icon {
        background: #dc2626;
    }
    .pqcs-hint.is-warn strong {
        font-weight: 700;
        color: #991b1b;
    }
    @media (max-width: 767px) {
        .pqcs-stepper {
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px;
        }
        .pqcs-stepper__seg {
            flex: 1 1 calc(50% - 10px);
            min-width: 140px;
        }
        .pqcs-stepper__connector {
            display: none;
        }
    }
    .pqcs-step-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 16px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .pqcs-step-card.is-current {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
    }
    .pqcs-step-card.is-done {
        border-color: #bbf7d0;
    }
    .pqcs-step-card__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #eef2f7;
    }
    .pqcs-step-card.is-current .pqcs-step-card__head {
        background: #eff6ff;
    }
    .pqcs-step-card.is-done .pqcs-step-card__head {
        background: #f0fdf4;
    }
    .pqcs-step-card__title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }
    .pqcs-step-card__sub {
        margin: 2px 0 0;
        font-size: 12px;
        color: #6b7280;
    }
    .pqcs-step-card__status {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        background: #e5e7eb;
        color: #374151;
        white-space: nowrap;
    }
    .pqcs-step-card.is-current .pqcs-step-card__status {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .pqcs-step-card.is-done .pqcs-step-card__status {
        background: #dcfce7;
        color: #15803d;
    }
    .pqcs-step-card__body {
        padding: 18px;
    }
    .pqcs-step-card__body .m-portlet {
        box-shadow: none !important;
        border: 0 !important;
        background: transparent !important;
    }
    .pqcs-step-card__body .m-portlet__body {
        padding: 0 !important;
    }
    .pqcs-upload-zone {
        position: relative;
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        padding: 18px 12px;
        text-align: center;
        background: #f9fafb;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 0;
        width: 100%;
    }
    .pqcs-upload-zone:hover,
    .pqcs-upload-zone.is-dragover {
        border-color: #1e60eb;
        background: #f3f7ff;
    }
    .pqcs-upload-icon-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(30, 96, 235, 0.06);
        color: #1e60eb;
        margin-bottom: 8px;
    }
    .pqcs-upload-icon {
        width: 20px;
        height: 20px;
    }
    .pqcs-upload-text {
        font-size: 14px;
        color: #4b5563;
    }
    .pqcs-upload-browse {
        color: #1e60eb;
        font-weight: 600;
    }
    .pqcs-upload-note {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 4px;
    }
    .pqcs-upload-filename {
        margin-top: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #1d4ed8;
        word-break: break-all;
    }
    /* Cover the drop zone so the chosen file stays on the control and is included in the submit. */
    .pqcs-file-input-hidden {
        position: absolute !important;
        inset: 0 !important;
        width: 100% !important;
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        opacity: 0 !important;
        cursor: pointer !important;
        border: 0 !important;
        z-index: 2;
    }
    .pqcs-upload-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        justify-content: flex-end;
        margin-top: 16px;
        width: 100%;
    }
    .pqcs-upload-actions .btn,
    .pqcs-btn-upload,
    .pqcs-btn-sample {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 38px;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.2;
        box-shadow: none;
        text-decoration: none;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease, filter .15s ease;
    }
    .pqcs-upload-actions .btn-success,
    .pqcs-btn-upload {
        background: #2563eb;
        border: 1px solid #2563eb;
        color: #fff;
    }
    .pqcs-upload-actions .btn-success:hover,
    .pqcs-upload-actions .btn-success:focus,
    .pqcs-btn-upload:hover,
    .pqcs-btn-upload:focus {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #fff;
        filter: none;
    }
    .pqcs-upload-actions .btn-secondary,
    .pqcs-btn-sample {
        background: #fff;
        border: 1px solid #93c5fd;
        color: #2563eb;
    }
    .pqcs-upload-actions .btn-secondary:hover,
    .pqcs-upload-actions .btn-secondary:focus,
    .pqcs-btn-sample:hover,
    .pqcs-btn-sample:focus {
        background: #eff6ff;
        border-color: #60a5fa;
        color: #1d4ed8;
    }
    @media (max-width: 576px) {
        .pqcs-upload-actions {
            justify-content: stretch;
        }
        .pqcs-upload-actions .btn,
        .pqcs-btn-upload,
        .pqcs-btn-sample {
            flex: 1 1 auto;
        }
    }
    .pqcs-progress {
        display: none;
        margin-top: 14px;
        width: 100%;
    }
    .pqcs-progress.is-visible {
        display: block;
    }
    .pqcs-progress__meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 6px;
    }
    .pqcs-progress__title {
        font-size: 12px;
        font-weight: 600;
        color: #4b5563;
    }
    .pqcs-progress__pct {
        font-size: 12px;
        font-weight: 700;
        color: #15803d;
        font-variant-numeric: tabular-nums;
    }
    .pqcs-progress__track {
        width: 100%;
        height: 10px;
        border-radius: 999px;
        background: #e5e7eb;
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.06);
    }
    .pqcs-progress__bar {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%);
        box-shadow: 0 0 0 1px rgba(22, 163, 74, 0.15);
        transition: width 0.12s ease;
    }
    .pqcs-done-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        margin: 0;
    }
    .pqcs-done-row__label {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }
    .pqcs-done-row__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin: 0;
        justify-content: flex-end;
    }
    .pqcs-done-row__actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        margin: 0;
        box-shadow: none;
        text-decoration: none;
        line-height: 1.2;
    }
    .pqcs-done-row__actions .btn svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }
    .pqcs-done-row__actions .btn-success,
    .pqcs-done-row__actions .pqcs1_report,
    .pqcs-done-row__actions .pqcs2_report,
    .pqcs-done-row__actions a.btn.btn-success {
        background: #2563eb !important;
        border: 1px solid #2563eb !important;
        color: #fff !important;
    }
    .pqcs-done-row__actions .btn-success:hover,
    .pqcs-done-row__actions .pqcs1_report:hover,
    .pqcs-done-row__actions .pqcs2_report:hover,
    .pqcs-done-row__actions a.btn.btn-success:hover {
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        color: #fff !important;
    }
    .pqcs-done-row__actions .btn-primary,
    .pqcs-done-row__actions a.btn.btn-primary {
        background: #1e3a8a !important;
        border: 1px solid #1e3a8a !important;
        color: #fff !important;
    }
    .pqcs-done-row__actions .btn-primary:hover,
    .pqcs-done-row__actions a.btn.btn-primary:hover {
        background: #172554 !important;
        border-color: #172554 !important;
        color: #fff !important;
    }
    .pqcs-flow-callout {
        display: flex;
        flex-direction: column;
        gap: 14px;
        padding: 16px;
        border-radius: 12px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
    }
    .pqcs-flow-in-step1 {
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px dashed #fdba74;
    }
    .pqcs-flow-in-step1 .pqcs-flow-callout {
        margin: 0;
    }
    .pqcs-flow-callout__note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0;
    }
    .pqcs-flow-callout__icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffedd5;
        color: #c2410c;
        font-size: 14px;
        font-weight: 700;
        line-height: 1;
    }
    .pqcs-flow-callout__text {
        margin: 0;
        font-size: 14px;
        line-height: 1.45;
        color: #9a3412;
        font-weight: 600;
    }
    .pqcs-flow-callout__text span {
        display: block;
        margin-top: 2px;
        font-size: 13px;
        font-weight: 500;
        color: #c2410c;
    }
    .pqcs-flow-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        align-self: flex-start;
        min-height: 42px;
        padding: 10px 18px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(180deg, #f97316 0%, #ea580c 100%);
        color: #fff !important;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(234, 88, 12, 0.28);
        transition: filter .15s ease, transform .12s ease;
    }
    .pqcs-flow-cta:hover,
    .pqcs-flow-cta:focus {
        color: #fff !important;
        filter: brightness(1.04);
        text-decoration: none !important;
    }
    .pqcs-flow-cta__arrow {
        font-size: 16px;
        line-height: 1;
    }
    @media (max-width: 576px) {
        .pqcs-done-row {
            align-items: flex-start;
        }
        .pqcs-done-row__actions {
            width: 100%;
            justify-content: flex-start;
        }
        .pqcs-flow-cta {
            width: 100%;
        }
    }

    /* //@mitesh@10082026#PqcsStep4ReviewUi - Step 4 visual only; logic unchanged */
    .pqcs-combined-report {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 8px 16px;
        border-radius: 10px;
        background: #2563eb !important;
        border: 1px solid #2563eb !important;
        color: #fff !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        margin-bottom: 4px;
    }
    .pqcs-combined-report:hover,
    .pqcs-combined-report:focus {
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        color: #fff !important;
        text-decoration: none !important;
    }
    .verification_messsage,
    .pqcs-verify-hint {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e3a8a;
        font-size: 14px;
        line-height: 1.45;
        margin: 0;
    }
    .verification_messsage .pqcs-verify-hint__icon,
    .pqcs-verify-hint .pqcs-verify-hint__icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #2563eb;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        font-style: normal;
        line-height: 1;
    }
    .verification_messsage .pqcs-verify-hint__icon i,
    .pqcs-verify-hint .pqcs-verify-hint__icon i {
        margin: 0;
        line-height: 1;
        font-size: 12px;
        display: block;
    }
    .verification_messsage strong,
    .pqcs-verify-hint strong {
        margin: 0;
        font-weight: 600;
        color: #1e3a8a;
        line-height: 1.45;
    }
    /* //@mitesh@10082026#PqcsStep4ConfirmUi - Confirm checkbox/button presentation only */
    .pqcs_confirmation {
        margin-top: 4px;
    }
    .pqcs-confirm-card {
        display: block;
        padding: 18px 18px 16px;
        border-radius: 12px;
        background: #f0f7ff;
        border: 1px solid #bfdbfe;
        box-shadow: 0 1px 2px rgba(30, 64, 175, 0.06);
    }
    .pqcs-confirm-card__head {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
    }
    .pqcs-confirm-card__icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #1e40af;
        color: #fff !important;
        font-size: 18px;
        line-height: 1;
    }
    .pqcs-confirm-card__title {
        margin: 0 0 4px;
        font-size: 16px;
        font-weight: 700;
        color: #1e3a8a !important;
        line-height: 1.3;
    }
    .pqcs-confirm-card__desc {
        margin: 0;
        font-size: 13px;
        color: #475569 !important;
        line-height: 1.45;
    }
    .pqcs-confirm-tile {
        display: flex !important;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
        margin: 0 0 14px;
        padding: 14px 16px;
        border-radius: 10px;
        background: #fff !important;
        border: 2px solid #93c5fd;
        cursor: pointer;
        transition: border-color .15s ease, box-shadow .15s ease;
        box-sizing: border-box;
    }
    .pqcs-confirm-tile:hover {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .pqcs-confirm-tile__input {
        width: 20px !important;
        height: 20px !important;
        min-width: 20px;
        margin: 2px 0 0 !important;
        flex-shrink: 0;
        cursor: pointer;
        accent-color: #2563eb;
    }
    .pqcs-confirm-tile__text {
        flex: 1;
        min-width: 0;
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: #1e293b !important;
        line-height: 1.45;
        cursor: pointer;
    }
    .pqcs-confirm-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .pqcs-confirm-btn,
    button.pqcs-confirm-btn,
    .pqcs-confirm-card .pqcs-confirm-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 10px 24px !important;
        border-radius: 10px !important;
        border: none !important;
        background: #1e3a8a !important;
        color: #fff !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.28);
        cursor: pointer;
        transition: background .15s ease, filter .15s ease;
    }
    .pqcs-confirm-btn:hover,
    .pqcs-confirm-btn:focus,
    button.pqcs-confirm-btn:hover,
    button.pqcs-confirm-btn:focus {
        background: #172554 !important;
        color: #fff !important;
        filter: brightness(1.03);
        outline: none;
    }
    .pqcs-confirm-btn__icon {
        font-size: 14px;
        line-height: 1;
    }
    .pqcs-review-success {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        margin-bottom: 16px;
    }
    .pqcs-review-success__icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #d1fae5;
        color: #059669;
        font-size: 16px;
    }
    .pqcs-review-success__text {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #065f46;
        line-height: 1.35;
    }
    .pqcs-linkage-panel {
        padding: 16px 18px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        margin-bottom: 14px;
    }
    .pqcs-linkage-panel__title {
        margin: 0 0 4px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .pqcs-optional-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        line-height: 1.3;
    }
    .pqcs-linkage-panel__hint {
        margin: 0 0 14px;
        font-size: 13px;
        color: #64748b;
        line-height: 1.45;
    }
    .pqcs-linkage-panel__hint strong {
        color: #475569;
        font-weight: 600;
    }
    .pqcs-linkage-panel .form-group {
        margin-bottom: 12px;
    }
    .pqcs-linkage-panel label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }
    .pqcs-linkage-panel .select2-container {
        width: 100% !important;
    }
    .pqcs-linkage-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 8px 18px;
        border-radius: 10px;
        border: none;
        background: #1e3a8a;
        color: #fff !important;
        font-size: 13px;
        font-weight: 600;
    }
    .pqcs-linkage-save:hover,
    .pqcs-linkage-save:focus {
        background: #172554;
        color: #fff !important;
    }
    .pqcs-acceptance-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
    }
    .pqcs-acceptance-row__note {
        flex: 1;
        min-width: 180px;
        margin: 0;
        font-size: 13px;
        color: #475569;
        line-height: 1.4;
    }
    .pqcs-accept-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 18px;
        border-radius: 10px;
        background: linear-gradient(180deg, #1e40af 0%, #1e3a8a 100%) !important;
        border: none !important;
        color: #fff !important;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);
    }
    .pqcs-accept-cta:hover,
    .pqcs-accept-cta:focus {
        color: #fff !important;
        filter: brightness(1.05);
        text-decoration: none !important;
    }
    @media (max-width: 576px) {
        .pqcs-confirm-card__head {
            flex-direction: column;
        }
        .pqcs-confirm-btn,
        .pqcs-accept-cta,
        .pqcs-linkage-save {
            width: 100%;
        }
    }

    /* //@mitesh@10082026#PqcsUploadWizardUi - Match Manage Control / view-controls SweetAlert look */
    .sf-status-swal.swal2-popup {
        width: 420px;
        padding: 28px 28px 22px;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
    }
    .sf-status-swal-confirm .swal2-title,
    .sf-status-swal-confirm .swal2-icon {
        display: none !important;
    }
    .sf-status-swal-confirm .swal2-header {
        padding: 0;
    }
    .sf-status-swal .swal2-content {
        margin: 0;
        padding: 0;
    }
    .sf-status-swal .swal2-actions {
        margin: 22px 0 0;
        gap: 10px;
    }
    .sf-status-swal .swal2-styled {
        min-width: 110px;
        padding: 10px 22px;
        border-radius: 999px !important;
        font-size: 14px;
        font-weight: 600;
        box-shadow: none !important;
    }
    .sf-status-swal .swal2-confirm {
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28) !important;
    }
    .sf-status-swal.sf-status-swal--danger .swal2-confirm {
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.28) !important;
    }
    .sf-status-swal .swal2-cancel {
        background: #f1f5f9 !important;
        color: #475569 !important;
    }
    .sf-status-swal .swal2-cancel:hover {
        background: #e2e8f0 !important;
    }
    .sf-status-popup {
        text-align: center;
    }
    .sf-status-popup__icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
    }
    .sf-status-popup__icon.is-enable {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #047857;
    }
    .sf-status-popup__icon.is-disable {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #b45309;
    }
    .sf-status-popup__icon.is-error {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #b91c1c;
    }
    .sf-status-popup__badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .sf-status-popup__badge.is-enable {
        background: #ecfdf5;
        color: #047857;
    }
    .sf-status-popup__badge.is-disable {
        background: #fffbeb;
        color: #b45309;
    }
    .sf-status-popup__badge.is-error {
        background: #fef2f2;
        color: #b91c1c;
    }
    .sf-status-popup__title {
        margin: 0 0 8px;
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.3;
    }
    .sf-status-popup__text {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #64748b;
    }
    @media (max-width: 767px) {
        .pqcs-stepper__seg {
            flex: 1 1 100%;
        }
    }

    /* //@mitesh@10082026#StdExcelUploadUi - Standard Excel upload screen (presentation only) */
    .std-excel-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.06);
        overflow: hidden;
        margin: 8px 0 24px;
        width: 100%;
    }
    .std-excel-card__head {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 18px 22px;
        background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
        border-bottom: 1px solid #eef2f7;
    }
    .std-excel-card__icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #1d4ed8;
    }
    .std-excel-card__icon svg {
        width: 22px;
        height: 22px;
    }
    .std-excel-card__title {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }
    .std-excel-card__title .std-excel-required,
    .std-excel-file-label .std-excel-required {
        color: #dc2626;
        margin-left: 2px;
        font-weight: 700;
    }
    .std-excel-file-label {
        display: block;
        margin: 0 0 8px;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .std-excel-card__sub {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748b;
        line-height: 1.45;
    }
    .std-excel-card__body {
        padding: 22px;
    }
    .std-excel-card__body .pqcs-upload-zone {
        padding: 36px 20px;
        border-radius: 12px;
        border-width: 2px;
        border-color: #cbd5e1;
        background: #f8fafc;
        min-height: 180px;
        justify-content: center;
    }
    .std-excel-card__body .pqcs-upload-zone:hover,
    .std-excel-card__body .pqcs-upload-zone.is-dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .std-excel-card__body .pqcs-upload-icon-wrapper {
        width: 56px;
        height: 56px;
        margin-bottom: 12px;
        border-radius: 14px;
        background: #dbeafe;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .std-excel-card__body .pqcs-upload-icon {
        width: 28px;
        height: 28px;
        color: #2563eb;
    }
    .std-excel-card__body .pqcs-upload-text {
        font-size: 15px;
        font-weight: 600;
        color: #334155;
    }
    .std-excel-card__body .pqcs-upload-note {
        margin-top: 6px;
        font-size: 13px;
        color: #64748b;
    }
    .std-excel-card__footer {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-top: 18px;
    }
    .std-excel-note {
        flex: 1 1 280px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0;
        padding: 12px 14px;
        border-radius: 10px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        font-size: 13px;
        line-height: 1.45;
    }
    .std-excel-note__icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f59e0b;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
    }
    .std-excel-note strong {
        color: #78350f;
        font-weight: 700;
    }
    .std-excel-card__footer .pqcs-upload-actions {
        margin: 0;
        flex: 0 0 auto;
        margin-left: auto;
    }
    .std-excel-file-error {
        display: none;
        margin-top: 8px;
        color: #b91c1c;
        font-size: 13px;
        font-weight: 600;
    }
    .std-excel-card .pqcs-upload-zone.is-invalid {
        border-color: #f87171;
        background: #fef2f2;
    }
    @media (max-width: 576px) {
        .std-excel-card__footer {
            flex-direction: column;
        }
        .std-excel-card__footer .pqcs-upload-actions {
            width: 100%;
            margin-left: 0;
        }
    }
</style>
<?php
//@mitesh@10082026#PqcsUploadWizardUi - Shared upload-zone markup helper (presentation only)
if (!function_exists('pqcs_render_upload_zone')) {
    function pqcs_render_upload_zone($inputId, $inputName, $acceptNote = 'Supports .xlsx Excel files', $accept = '.xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
    {
        ?>
        <div class="pqcs-upload-wrap position-relative">
            <label for="<?= htmlspecialchars($inputId, ENT_QUOTES, 'UTF-8'); ?>" class="pqcs-upload-zone">
                <div class="pqcs-upload-icon-wrapper" aria-hidden="true">
                    <svg class="pqcs-upload-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                </div>
                <div class="pqcs-upload-text">Drag & drop or <span class="pqcs-upload-browse">browse</span></div>
                <div class="pqcs-upload-note"><?= htmlspecialchars($acceptNote, ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="pqcs-upload-filename" data-file-label-for="<?= htmlspecialchars($inputId, ENT_QUOTES, 'UTF-8'); ?>" style="display:none;"></div>
                <input
                    class="form-control pqcs-file-input-hidden"
                    type="file"
                    id="<?= htmlspecialchars($inputId, ENT_QUOTES, 'UTF-8'); ?>"
                    name="<?= htmlspecialchars($inputName, ENT_QUOTES, 'UTF-8'); ?>"
                    required
                    accept="<?= htmlspecialchars($accept, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </div>
        <?php
    }
}
?>
<?php $this->load->view("layout/flash_messages"); ?>
<div class="m-content pqcs-wizard-page">
    <?php
    //@mitesh@07102026#PqcsUploadPartMeta - Display only. Name format is P_{vendor}_{part number}_{part name}
    //@mitesh@08102026#PqcsUploadPartMeta - Part name stops at the next underscore (suffix such as _0 is not shown)
    //@mitesh@07102026#NpdPqcsUploadSteps - NPD (dept 13; QA 70/71) does not show part number or part name
    $isNpdPqcsPage = (($_SERVER['HTTP_HOST'] == HERO_URL && in_array((int) $modDept, [13], true)) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array((int) $modDept, [70, 71], true)));
    $pqcsPartNumber = '';
    $pqcsPartName = '';
    if (!$isNpdPqcsPage) {
        $pqcsNameParts = explode('_', (string) $form_data->fvf_main_form_name, 4);
        if (count($pqcsNameParts) === 4 && $pqcsNameParts[0] === 'P' && $pqcsNameParts[2] !== '' && $pqcsNameParts[3] !== '') {
            $pqcsPartNumber = $pqcsNameParts[2];
            $partNameEnd = strpos($pqcsNameParts[3], '_');
            $pqcsPartName = trim($partNameEnd === false ? $pqcsNameParts[3] : substr($pqcsNameParts[3], 0, $partNameEnd));
        }
    }
    ?>
    <div class="pqcs-page-head pt-3 px-3">
        <div class="pqcs-page-head__title">
            <h4><?= htmlspecialchars($form_data->fvf_main_form_name, ENT_QUOTES, 'UTF-8'); ?></h4>
            <?php if ($pqcsPartNumber !== '' && $pqcsPartName !== '') { ?>
                <div class="pqcs-page-head__meta">Part Number: <?= htmlspecialchars($pqcsPartNumber, ENT_QUOTES, 'UTF-8'); ?> &nbsp;|&nbsp; Part Name: <?= htmlspecialchars($pqcsPartName, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } ?>
        </div>
        <div class="pqcs-page-head__actions">
            <?php
            //@mitesh@10082026#PqcsUploadWizardUi - Placement/style only; show conditions unchanged from DeletePQCSWorkFlow
            if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [13])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70,71]))) && ((int) $workflowApproveStatus === 10) && ($workflowApproveStatus != 1 && $workflowApproveStatus != 2) && ($auditCount>0))#10 = NPD Draft, 1 = Accepted, 2 = Rejected. Show only after NPD PQCS 1 is uploaded.
            {
            ?>
                <!-- @mitesh@14042025#DeletePQCSWorkFlow //@mitesh@22092026#NpdDeletePqcsDraftStatus - NPD label -->
                <!-- //@mitesh@07102026#NpdPqcsUploadSteps - label only; show conditions unchanged (hidden once Accepted or Rejected) -->
                <a onclick="showSweetAlert('<?=site_url('admin/formviaform/main/pqcs/delete/'.base64_encode($fvf_main_form_id))?>', true)" href="javascript:void(0)" class="pqcs-delete-btn delete-pqcs">
                    <span class="pqcs-delete-btn__icon" aria-hidden="true">✕</span>
                    Re-Upload NPD PQCS
                </a>
            <?php
            }
            else if(((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [2])) || (($_SERVER['HTTP_HOST'] == 'devn.dfos.co' && $module_id == 1540)) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) && ($workflowApproveStatus != 1 && $workflowApproveStatus != 2) && ($auditCount>0 || $mainFormAuditCount>0))#1 = Accepted, 2 = Rejected,70 and 71 for QA and 13 for Hero = NPD PQCS Vendor only
            {
                //@mitesh@05022026#AllowScpUserToUploadPQCSExcel
                //@mitesh@30112026#PqcsReuploadSameAsUpload - Re-Upload deletes PQCS; same user as the upload form ($isScpUser)
                if($isScpUser)
                {
            ?>
                <!-- @mitesh@14042025#DeletePQCSWorkFlow -->
                <a onclick="showSweetAlert('<?=site_url('admin/formviaform/main/pqcs/delete/'.base64_encode($fvf_main_form_id))?>')" href="javascript:void(0)" class="pqcs-delete-btn delete-pqcs">
                    <span class="pqcs-delete-btn__icon" aria-hidden="true">✕</span>
                    Re-Upload PQCS
                </a>
            <?php
                }
            }
            ?>
            <!-- @maulik@23092024- ##backURL -->
            <a href="<?= $redirect_url ? urldecode($redirect_url) : site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id; ?>" class="pqcs-back-btn">
                <span class="pqcs-back-btn__chev" aria-hidden="true">&lt;</span>
                Back
            </a>
        </div>
    </div>

    <!--  create section -->
    
    <?php
    if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [13])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71]))) && ((int) $workflowApproveStatus === 10)) // NPD Draft (10) and dept 13 (QA 70/71). Otherwise this department uses standard excel below.
    {
    ?>
    <?php
    //@mitesh@07102026#NpdPqcsUploadSteps - UI gate only. Forms, field names, and upload endpoints are unchanged.
    $npdPqcs1Done = ((int) $auditCount > 0);
    $npdFlowDone = !empty($processFlowDiagramUploaded);
    $npdPqcs2Done = ((int) $mainFormAuditCount > 0);
    $npdStep1Complete = ($npdPqcs1Done && $npdFlowDone);
    $npdStep1Current = !$npdStep1Complete;
    $npdStep2Current = ($npdStep1Complete && !$npdPqcs2Done);
    ?>
    <div class="pqcs-stepper" aria-label="NPD PQCS upload steps">
        <div class="pqcs-stepper__seg <?= $npdStep1Complete ? 'is-done-path' : ($npdStep1Current ? 'is-current-path' : ''); ?>">
            <div class="pqcs-stepper__item <?= $npdStep1Current ? 'is-current' : ($npdStep1Complete ? 'is-done' : ''); ?>">
                <span class="pqcs-stepper__icon" aria-hidden="true"><?= $npdStep1Complete ? '✓' : '1'; ?></span>
                <div class="pqcs-stepper__head">
                    <span class="pqcs-stepper__num">1</span>
                    <span class="pqcs-stepper__title">Upload NPD PQCS 1</span>
                </div>
                <p class="pqcs-stepper__desc">Upload NPD PQCS 1 Excel, then the process flow diagram</p>
                <span class="pqcs-stepper__badge"><?= $npdStep1Current ? 'In progress' : ($npdStep1Complete ? 'Completed' : 'Upcoming'); ?></span>
            </div>
            <span class="pqcs-stepper__connector" aria-hidden="true"></span>
        </div>
        <div class="pqcs-stepper__seg <?= $npdPqcs2Done ? 'is-done-path' : ($npdStep2Current ? 'is-current-path' : ''); ?>">
            <div class="pqcs-stepper__item <?= $npdStep2Current ? 'is-current' : ($npdPqcs2Done ? 'is-done' : ''); ?>">
                <span class="pqcs-stepper__icon" aria-hidden="true"><?= $npdPqcs2Done ? '✓' : '2'; ?></span>
                <div class="pqcs-stepper__head">
                    <span class="pqcs-stepper__num">2</span>
                    <span class="pqcs-stepper__title">Upload NPD PQCS 2</span>
                </div>
                <p class="pqcs-stepper__desc">Upload the NPD PQCS 2 Excel file</p>
                <span class="pqcs-stepper__badge"><?= $npdStep2Current ? 'In progress' : ($npdPqcs2Done ? 'Completed' : 'Upcoming'); ?></span>
            </div>
        </div>
    </div>
    <p class="pqcs-hint">
        <span class="pqcs-hint__icon" aria-hidden="true">i</span>
        <span><?= ($npdStep1Complete && $npdPqcs2Done) ? 'NPD PQCS upload is complete.' : 'Follow these steps in order. The highlighted step is what you need to do now.'; ?></span>
    </p>

    <div class="pqcs-step-card <?= $npdStep1Current ? 'is-current' : 'is-done'; ?>" style="display:block">
        <div class="pqcs-step-card__head">
            <div>
                <h5 class="pqcs-step-card__title">Step 1 · NPD PQCS 1</h5>
                <p class="pqcs-step-card__sub"><?php
                    if ($npdStep1Complete) {
                        echo 'NPD PQCS 1 Excel file is uploaded and the process flow diagram is complete.';
                    } elseif ($npdPqcs1Done) {
                        echo 'NPD PQCS 1 is uploaded. Complete the Process Flow Diagram below before NPD PQCS 2.';
                    } else {
                        echo 'Upload the NPD PQCS 1 Excel file to begin.';
                    }
                ?></p>
            </div>
            <span class="pqcs-step-card__status"><?= $npdStep1Complete ? 'Completed' : 'In progress'; ?></span>
        </div>
        <div class="pqcs-step-card__body">
            <div class="m-portlet m-portlet--tab bg-white">
                <!--@gunjan@17102024-NDP PQCS excel file upload -->
                <form id="ndpPqcs" class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none";  } ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <?php if (!empty($redirect_url)) : ?>
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(urldecode($redirect_url), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <div class="m-portlet__body" style="padding: 24px 18px;">
                        <div class="form-group m-form__group mb-0">
                            <label for="ndp_pqcs1_excel_input">NPD PQCS1</label>
                            <?php pqcs_render_upload_zone('ndp_pqcs1_excel_input', 'ndp_excel_file'); ?>
                        </div>
                        <div class="pqcs-upload-actions">
                            <button type="Submit" class="btn btn-success pqcs-btn-upload">Upload</button>
                            <a href="<?= site_url(); ?>sample_csv/PQCS_Upload_Excel_Template.xlsx" class="btn btn-secondary pqcs-btn-sample" download="NPD_PQCS_Upload_Excel_Template.xlsx">Sample File</a>
                        </div>
                        <div class="pqcs-progress" data-progress-wrap="progressPqcsNdp">
                            <div class="pqcs-progress__meta">
                                <span class="pqcs-progress__title">Uploading…</span>
                                <span class="pqcs-progress__pct" data-progress-label>0%</span>
                            </div>
                            <div class="pqcs-progress__track">
                                <div id="progressPqcsNdp" class="pqcs-progress__bar" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="m-portlet__body" style="padding: 24px 18px;display:<?php if($auditCount>0){ echo "block";} else{ echo "none"; } ?>">
                    <div class="pqcs-done-row">
                        <p class="pqcs-done-row__label">NPD PQCS1</p>
                        <div class="pqcs-done-row__actions">
                            <a href="<?=$staticReports['npd_pqcs1'];?>" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75h9.5L18 6.25V20.25a.75.75 0 0 1-.75.75H6.75A.75.75 0 0 1 6 20.25V3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                Report
                            </a>
                        </div>
                    </div>
                    <div class="pqcs-flow-in-step1" style="display:<?php if($auditCount>0 && !$processFlowDiagramUploaded){ echo "block";} else{ echo "none"; } ?>">
                        <div class="pqcs-flow-callout">
                            <div class="pqcs-flow-callout__note">
                                <span class="pqcs-flow-callout__icon" aria-hidden="true">!</span>
                                <p class="pqcs-flow-callout__text">
                                    Process Flow Diagram is required
                                    <span>Complete this before you can upload NPD PQCS 2.</span>
                                </p>
                            </div>
                            <a href="<?= isset($pqcs1_url) ? $pqcs1_url : '#'; ?>" class="pqcs-flow-cta">
                                Upload Process Flow Diagram
                                <span class="pqcs-flow-cta__arrow" aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pqcs-step-card <?= $npdStep2Current ? 'is-current' : ($npdPqcs2Done ? 'is-done' : ''); ?>" style="display:<?php if($npdStep1Complete){ echo "block";} else{ echo "none"; } ?>">
        <div class="pqcs-step-card__head">
            <div>
                <h5 class="pqcs-step-card__title">Step 2 · NPD PQCS 2</h5>
                <p class="pqcs-step-card__sub"><?= $npdPqcs2Done
                    ? 'NPD PQCS 2 Excel file is uploaded and processed.'
                    : 'Upload the NPD PQCS 2 Excel file after NPD PQCS 1 and the process flow diagram.'; ?></p>
            </div>
            <span class="pqcs-step-card__status"><?= $npdPqcs2Done ? 'Completed' : 'In progress'; ?></span>
        </div>
        <div class="pqcs-step-card__body">
            <div class="m-portlet m-portlet--tab bg-white">
                <form id="npdpqcs2" class="m-form m-form--fit m-form--label-align-right" method="post" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <?php if (!empty($redirect_url)) : ?>
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(urldecode($redirect_url), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <div class="m-portlet__body" style="padding: 24px 18px;">
                        <div class="form-group m-form__group mb-0">
                            <label for="ndp_pqcs2_excel_input">NPD PQCS2</label>
                            <?php pqcs_render_upload_zone('ndp_pqcs2_excel_input', 'question_excel_file'); ?>
                        </div>
                        <div class="pqcs-upload-actions">
                            <button type="Submit" class="btn btn-success pqcs-btn-upload">Upload</button>
                            <a href="<?= site_url(); ?>sample_csv/PQCS_Upload_Excel_Template.xlsx" class="btn btn-secondary pqcs-btn-sample" download="NPD_PQCS_Upload_Excel_Template.xlsx">Sample File</a>
                        </div>
                        <div class="pqcs-progress" data-progress-wrap="progressPqcs2npd">
                            <div class="pqcs-progress__meta">
                                <span class="pqcs-progress__title">Uploading…</span>
                                <span class="pqcs-progress__pct" data-progress-label>0%</span>
                            </div>
                            <div class="pqcs-progress__track">
                                <div id="progressPqcs2npd" class="pqcs-progress__bar" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="m-portlet__body" style="padding: 24px 18px;display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>">
                    <div class="pqcs-done-row">
                        <p class="pqcs-done-row__label">NPD PQCS2</p>
                        <div class="pqcs-done-row__actions">
                            <a href="<?=$staticReports['npd_pqcs2'];?>" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75h9.5L18 6.25V20.25a.75.75 0 0 1-.75.75H6.75A.75.75 0 0 1 6 20.25V3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <?php
        //@mitesh@07102026#NpdHideStandardExcel - NPD PQCS does not show Standard Excel Upload
        ?>
    <?php // } ?>
    <!-- @maulik@07102024 -- Add if else condition -->
    <!-- @maulik@22102024 -- ## add in_array -->
    <?php
    } else if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [13])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) // Dept 13 (QA 70/71) when workflow is not NPD Draft: standard excel only
    {
    ?>
        <div class="std-excel-card">
            <div class="std-excel-card__head">
                <span class="std-excel-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <h5 class="std-excel-card__title">Standard Excel Upload <span class="std-excel-required" aria-hidden="true">*</span></h5>
                    <p class="std-excel-card__sub">Upload the question Excel file using the sample template. Drag and drop or browse to select an .xlsx file.</p>
                </div>
            </div>
            <div class="std-excel-card__body">
                <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <?php if (!empty($redirect_url)) : ?>
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(urldecode($redirect_url), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <div class="form-group m-form__group mb-0">
                        <label class="std-excel-file-label" for="standard_excel_input_npd">Excel file <span class="std-excel-required" aria-hidden="true">*</span></label>
                        <?php pqcs_render_upload_zone('standard_excel_input_npd', 'question_excel_file'); ?>
                        <div class="std-excel-file-error" role="alert">Please select an Excel file before uploading.</div>
                    </div>
                    <div class="std-excel-card__footer">
                        <div class="std-excel-note">
                            <span class="std-excel-note__icon" aria-hidden="true">!</span>
                            <span><strong>Note:-</strong> Questions with the mentioned answer type will be replaced with Textbox : Resources, Materials, SKU, QRBarCode, Linked, SpecialBarCode</span>
                        </div>
                        <div class="pqcs-upload-actions">
                            <button type="Submit" class="btn btn-success pqcs-btn-upload">Upload</button>
                            <a href="<?= site_url(); ?>sample_csv/form_via_form_question_upload.xlsx" class="btn btn-secondary pqcs-btn-sample" download>Sample File</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php
    } else if((($_SERVER['HTTP_HOST'] == HERO_URL && in_array($modDept, [2])) || (($_SERVER['HTTP_HOST'] == 'devn.dfos.co' && $module_id == 1540)) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && in_array($modDept, [70, 71])))) // 70 and 71 for QA and 2 for Hero url
    {
    ?>
        <?php
        //@mitesh@05022026#AllowScpUserToUploadPQCSExcel
        if($isScpUser)
        {
            //@mitesh@10082026#PqcsUploadWizardUi - Step states from existing flags only (no logic change)
            $pqcs1Done = ((int) $auditCount > 0);
            $pqcsFlowDone = !empty($processFlowDiagramUploaded);
            $pqcs2Done = ((int) $mainFormAuditCount > 0);
            // Logical keys stay 1–4 for gate checks (workflow unchanged)
            if (!$pqcs1Done) {
                $pqcsActiveStep = 1;
            } elseif (!$pqcsFlowDone) {
                $pqcsActiveStep = 2;
            } elseif (!$pqcs2Done) {
                $pqcsActiveStep = 3;
            } else {
                $pqcsActiveStep = 4;
            }
            //@mitesh@10082026#PqcsFlowInsideStep1 - Process Flow is UI-nested in Step 1 (same show/hide & URL)
            $pqcsFlowInsideStep1 = ($pqcs1Done && !$pqcsFlowDone); // same as old Step 2 card visibility
            $pqcsStep1Complete = ($pqcs1Done && $pqcsFlowDone);
            $pqcsStep1Current = !$pqcsStep1Complete; // upload PQCS1 and/or process flow still needed
            $pqcsDispPqcs1 = 1;
            $pqcsDispPqcs2 = 2;
            $pqcsDispReview = 3;
            $pqcsDispAcceptance = 4;
            $pqcsConfirmed = !empty($form_data->pqcs_confirmation);
            $pqcsHasAcceptanceBtn = !empty($sentForAcceptance);
            //@mitesh@03092026#PqcsStep4Status5Ui - display only: status 5 treated as completed like 1 and 4
            $pqcsAcceptanceDoneStatuses = [1, 4, 5];
            $pqcsWizardSteps = [
                1 => [
                    'title' => 'Upload PQCS 1',
                    'desc' => 'Upload PQCS 1 Excel; process flow is part of this step when required',
                ],
                2 => ['title' => 'Upload PQCS 2', 'desc' => 'Upload the PQCS 2 Excel file'],
                3 => ['title' => 'Review & Confirm', 'desc' => 'Open reports, confirm; link PQCS if applicable'],
                4 => ['title' => 'Send for Acceptance', 'desc' => 'Submit PQCS for acceptance when ready'],
            ];
        ?>
            <div class="pqcs-stepper" aria-label="PQCS upload steps">
                <?php
                $pqcsStepKeys = array_keys($pqcsWizardSteps);
                $pqcsStepTotal = count($pqcsStepKeys);
                $pqcsStepIndex = 0;
                foreach ($pqcsWizardSteps as $stepNum => $stepMeta) {
                    $pqcsStepIndex++;
                    if ((int) $stepNum === 1) {
                        $isDone = $pqcsStep1Complete;
                        $isCurrent = !$pqcsStep1Complete;
                    } elseif ((int) $stepNum === 2) {
                        $isDone = $pqcs2Done;
                        $isCurrent = $pqcsStep1Complete && !$pqcs2Done;
                    } elseif ((int) $stepNum === 3) {
                        //@mitesh@27082026#PqcsStepperSequenceUi - display only: Review cannot look done until PQCS 2 exists
                        $isDone = $pqcs2Done && $pqcsConfirmed;
                        $isCurrent = $pqcs2Done && !$pqcsConfirmed;
                    } else {
                        // Step 4: current while Send for Acceptance button is available; done after sent/accepted
                        //@mitesh@27082026#PqcsStepperSequenceUi - display only: later steps follow PQCS 2
                        $isCurrent = $pqcs2Done && $pqcsConfirmed && $pqcsHasAcceptanceBtn;
                        $isDone = $pqcs2Done && $pqcsConfirmed && !$pqcsHasAcceptanceBtn && in_array((int) $workflowApproveStatus, $pqcsAcceptanceDoneStatuses, true);
                    }
                    $itemClass = $isCurrent ? 'is-current' : ($isDone ? 'is-done' : '');
                    $badge = $isCurrent ? 'In progress' : ($isDone ? 'Completed' : 'Upcoming');
                    $segClass = $isDone ? 'is-done-path' : ($isCurrent ? 'is-current-path' : '');
                    $iconHtml = $isDone && !$isCurrent
                        ? '✓'
                        : ((int) $stepNum === 4 && $isCurrent
                            ? '<i class="fa fa-paper-plane" aria-hidden="true"></i>'
                            : (int) $stepNum);
                    ?>
                    <div class="pqcs-stepper__seg <?= $segClass; ?>">
                        <div class="pqcs-stepper__item <?= $itemClass; ?>">
                            <span class="pqcs-stepper__icon" aria-hidden="true"><?= $iconHtml; ?></span>
                            <div class="pqcs-stepper__head">
                                <span class="pqcs-stepper__num"><?= (int) $stepNum; ?></span>
                                <span class="pqcs-stepper__title"><?= htmlspecialchars($stepMeta['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <p class="pqcs-stepper__desc"><?= htmlspecialchars($stepMeta['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <span class="pqcs-stepper__badge"><?= $badge; ?></span>
                        </div>
                        <?php if ($pqcsStepIndex < $pqcsStepTotal) { ?>
                            <span class="pqcs-stepper__connector" aria-hidden="true"></span>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
            <p class="pqcs-hint">
                <span class="pqcs-hint__icon" aria-hidden="true">i</span>
                <span>Follow these steps in order. The highlighted step is what you need to do now.</span>
            </p>

            <!-- pqcs 1 show (+ Process Flow Diagram nested when required — same gates as before) -->
            <div class="pqcs-step-card <?= $pqcsStep1Current ? 'is-current' : ($pqcsStep1Complete ? 'is-done' : ''); ?>" style="display:block">
                <div class="pqcs-step-card__head">
                    <div>
                        <h5 class="pqcs-step-card__title">Step <?= (int) $pqcsDispPqcs1; ?> · PQCS 1</h5>
                        <?php //@mitesh@23092026#PqcsStepSubCopyUi - display-only copy from existing step flags ?>
                        <p class="pqcs-step-card__sub"><?php
                            if ($pqcsStep1Complete) {
                                echo 'PQCS 1 Excel file is uploaded and processed.';
                            } elseif ($pqcsFlowInsideStep1) {
                                echo 'PQCS 1 is uploaded. Complete the Process Flow Diagram below before PQCS 2.';
                            } else {
                                echo 'Upload the PQCS 1 Excel file to begin.';
                            }
                        ?></p>
                    </div>
                    <span class="pqcs-step-card__status"><?= $pqcsStep1Complete ? 'Completed' : 'In progress'; ?></span>
                </div>
                <div class="pqcs-step-card__body">
                    <div class="m-portlet m-portlet--tab bg-white">
                        <!--@gunjan@15062024-PQCS2 excel file upload --> 
                        <form id="upload_form" class="m-form m-form--fit m-form--label-align-right" style="display:<?php if($auditCount=='0'){ echo "block";} else{ echo "none";  } ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <?php if (!empty($redirect_url)) : ?>
                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(urldecode($redirect_url), ENT_QUOTES, 'UTF-8'); ?>">
                            <?php endif; ?>
                            <input type="hidden" name="fvf_main_form_name" value="<?= htmlspecialchars($form_data->fvf_main_form_name, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="file_type" value="PQCS1">
                            <div class="m-portlet__body">
                                <div class="form-group m-form__group mb-0">
                                    <label for="pqcs1_excel_input">PQCS1 Excel file</label>
                                    <?php pqcs_render_upload_zone('pqcs1_excel_input', 'question_excel_file'); ?>
                                </div>
                                <div class="pqcs-upload-actions">
                                    <button type="Submit" class="btn btn-success pqcs-btn-upload">Upload</button>
                                    <a href="<?= site_url(); ?>sample_csv/PQCS_Upload_Excel_Template.xlsx" class="btn btn-secondary pqcs-btn-sample" download>Download Sample File</a>
                                </div>
                                <div class="pqcs-progress" data-progress-wrap="progressPqcs1">
                                    <div class="pqcs-progress__meta">
                                        <span class="pqcs-progress__title">Uploading…</span>
                                        <span class="pqcs-progress__pct" data-progress-label>0%</span>
                                    </div>
                                    <div class="pqcs-progress__track">
                                        <div id="progressPqcs1" class="pqcs-progress__bar" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                        <div class="m-portlet__body" style="display:<?php if($auditCount>0){ echo "block";} else{ echo "none"; } ?>"> 
                            <div class="pqcs-done-row">
                                <p class="pqcs-done-row__label">PQCS1</p>
                                <div class="pqcs-done-row__actions">
                                    <a href="<?=$staticReports['hero_pqcs1_sample'];?>" target="_blank" rel="noopener noreferrer" class="btn btn-success pqcs1_report">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75h9.5L18 6.25V20.25a.75.75 0 0 1-.75.75H6.75A.75.75 0 0 1 6 20.25V3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                        View Report
                                    </a>
                                    <?php
                                        $file_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx";
                                        if (file_exists($file_path)) {
                                            $file_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx");
                                            ?>
                                            <a class="btn btn-primary" target="_blank" rel="noopener noreferrer" href="<?= $file_url ?>">
                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 4v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                                Download PQCS
                                            </a>
                                            <?php
                                        }
                                    ?>
                                </div>
                            </div>
                            <?php //@mitesh@10082026#PqcsFlowInsideStep1 - same condition & $pqcs1_url as former Step 2 card ?>
                            <div class="pqcs-flow-in-step1" style="display:<?php if($auditCount>0 && !$processFlowDiagramUploaded){ echo "block";} else{ echo "none"; } ?>">
                                <div class="pqcs-flow-callout">
                                    <div class="pqcs-flow-callout__note">
                                        <span class="pqcs-flow-callout__icon" aria-hidden="true">!</span>
                                        <p class="pqcs-flow-callout__text">
                                            Process Flow Diagram is required
                                            <span>Complete this before you can upload PQCS 2.</span>
                                        </p>
                                    </div>
                                    <a href="<?=$pqcs1_url?>" class="pqcs-flow-cta">
                                        Upload Process Flow Diagram
                                        <span class="pqcs-flow-cta__arrow" aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!--@end-->
                    </div>
                </div>
            </div>

            <!-- pqcs 2 show (unchanged visibility gate) -->
            <div class="pqcs-step-card <?= $pqcsActiveStep == 3 ? 'is-current' : ($pqcs2Done ? 'is-done' : ''); ?>" style="display:<?php if($auditCount>0 && $processFlowDiagramUploaded) { echo "block";} else{ echo "none"; } ?>">
                <div class="pqcs-step-card__head">
                    <div>
                        <h5 class="pqcs-step-card__title">Step <?= (int) $pqcsDispPqcs2; ?> · PQCS 2</h5>
                        <?php //@mitesh@23092026#PqcsStepSubCopyUi - display-only copy from existing $pqcs2Done ?>
                        <p class="pqcs-step-card__sub"><?= $pqcs2Done
                            ? 'PQCS 2 Excel file is uploaded and processed.'
                            : ('Upload the PQCS 2 Excel file after PQCS 1' . (!$processFlowDiagramUploaded ? '' : ' and the process flow diagram') . '.'); ?></p>
                    </div>
                    <span class="pqcs-step-card__status"><?= $pqcs2Done ? 'Completed' : ($pqcsActiveStep == 3 ? 'In progress' : 'Upcoming'); ?></span>
                </div>
                <div class="pqcs-step-card__body">
                    <div class="m-portlet m-portlet--tab bg-white">
                    <form id="pqcs2" class="m-form m-form--fit m-form--label-align-right" method="post" enctype="multipart/form-data" style="display:<?php if($mainFormAuditCount=='0'){ echo "block";} else{ echo "none"; } ?>">
                            <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <?php if (!empty($redirect_url)) : ?>
                            <input type="hidden" name="redirect" value="<?= htmlspecialchars(urldecode($redirect_url), ENT_QUOTES, 'UTF-8'); ?>">
                            <?php endif; ?>
                            <input type="hidden" name="fvf_main_form_name" value="<?= htmlspecialchars($form_data->fvf_main_form_name, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="file_type" value="PQCS2">
                            <div class="m-portlet__body">
                                <div class="form-group m-form__group mb-0">
                                    <label for="pqcs2_excel_input">PQCS2 Excel file</label>
                                    <?php pqcs_render_upload_zone('pqcs2_excel_input', 'question_excel_file'); ?>
                                </div>
                                <div class="pqcs-upload-actions">
                                    <button type="Submit" class="btn btn-success pqcs-btn-upload">Upload</button>
                                    <a href="<?= site_url(); ?>sample_csv/PQCS_Upload_Excel_Template.xlsx" class="btn btn-secondary pqcs-btn-sample" download>Download Sample File</a>
                                </div>
                                <div class="pqcs-progress" data-progress-wrap="progressPqcs2">
                                    <div class="pqcs-progress__meta">
                                        <span class="pqcs-progress__title">Uploading…</span>
                                        <span class="pqcs-progress__pct" data-progress-label>0%</span>
                                    </div>
                                    <div class="pqcs-progress__track">
                                        <div id="progressPqcs2" class="pqcs-progress__bar" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                        <div class="m-portlet__body" style="display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>"> 
                            <div class="pqcs-done-row">
                                <p class="pqcs-done-row__label">PQCS2</p>
                                <div class="pqcs-done-row__actions">
                                    <a href="<?=$staticReports['PQCS_2_Satyam_Auto'];?>" target="_blank" rel="noopener noreferrer" class="btn btn-success pqcs2_report">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75h9.5L18 6.25V20.25a.75.75 0 0 1-.75.75H6.75A.75.75 0 0 1 6 20.25V3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                        View Report
                                    </a>
                                    <?php 
                                        $file2_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx";
                                        if (file_exists($file2_path)) {
                                            $file2_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx");
                                            echo '<a class="btn btn-primary" target="_blank" rel="noopener noreferrer" href="' . $file2_url . '"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 4v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Download PQCS</a>';
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pqcs-step-card <?= ($pqcs2Done && !$pqcsConfirmed) ? 'is-current' : ($pqcsConfirmed ? 'is-done' : ''); ?>" style="display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>">
                <div class="pqcs-step-card__head">
                    <div>
                        <h5 class="pqcs-step-card__title">Step <?= (int) $pqcsDispReview; ?> · Review & Confirm</h5>
                        <p class="pqcs-step-card__sub">Open both reports and confirm verification. Link PQCS only if applicable.</p>
                    </div>
                    <span class="pqcs-step-card__status"><?= $pqcsConfirmed ? 'Completed' : 'In progress'; ?></span>
                </div>
                <div class="pqcs-step-card__body">
            <?php
            //@mitesh@10082026#PqcsStep4ReviewUi - visual redesign only; same conditions/forms/IDs
            if(isset($staticReports['pqcs_combined_report']) && $department == "HMCL") { ?>
            <div class="mb-3">
                <a href="<?=$staticReports['pqcs_combined_report'];?>" target="_blank" rel="noopener noreferrer" class="pqcs-combined-report">
                    <i class="fa fa-file-text-o" aria-hidden="true"></i>
                    Combined Report
                </a>
            </div>
            <?php } ?>

            <div class="pqcs_confirmation mb-3" style="display:none">
                                <?php
                                //@mitesh@10082026#PqcsStep4ConfirmUi - same form/fields/IDs; presentation only
                                if(empty($form_data->pqcs_confirmation)){
                                ?>
                                <div class="pqcs-confirm-card">
                                    <div class="pqcs-confirm-card__head">
                                        <span class="pqcs-confirm-card__icon" aria-hidden="true"><i class="fa fa-check-square-o"></i></span>
                                        <div>
                                            <h6 class="pqcs-confirm-card__title">Verify reports before confirming</h6>
                                            <p class="pqcs-confirm-card__desc">Both PQCS reports are open. Tick the box below, then confirm to continue.</p>
                                        </div>
                                    </div>
                                    <form id="pqcsForm" action="<?= site_url('admin/form_via_form/main/pqcs/confirmation'); ?>" method="post">
                                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id ?>">
                                        <label class="pqcs-confirm-tile" for="pqcs_confirmation">
                                            <input class="pqcs-confirm-tile__input"
                                                type="checkbox"
                                                id="pqcs_confirmation"
                                                name="pqcs_confirmation"
                                                value="1"
                                                required>
                                            <span class="pqcs-confirm-tile__text">Select the checkbox to confirm that the reports have been confirmed and verified.</span>
                                        </label>
                                        <div class="pqcs-confirm-actions">
                                            <button type="submit" class="pqcs-confirm-btn">
                                                <i class="fa fa-check pqcs-confirm-btn__icon" aria-hidden="true"></i>
                                                Confirm
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <?php
                                }
                                else
                                {
                                    ?>
                                    <div class="pqcs-review-success mb-0">
                                        <span class="pqcs-review-success__icon" aria-hidden="true"><i class="fa fa-check"></i></span>
                                        <p class="pqcs-review-success__text">PQCS is confirmed and verified</p>
                                    </div>
                                    <?php
                                }
                                ?>
            </div>
            <?php
            if(!empty($form_data->pqcs_confirmation))
            {
            ?>
            <div class="pqcs-next-actions">
                <div class="pqcs-review-success">
                    <span class="pqcs-review-success__icon" aria-hidden="true"><i class="fa fa-check"></i></span>
                    <p class="pqcs-review-success__text">PQCS is confirmed and verified</p>
                </div>
                <!-- //@mitesh@16032026#PQCSLinkage -->
                <!-- //@mitesh@10082026#PqcsLinkOptionalNote - optional UI note only; form/logic unchanged -->
                <div class="pqcs-linkage-panel">
                    <h6 class="pqcs-linkage-panel__title">
                        Link PQCS
                        <span class="pqcs-optional-badge">If Applicable</span>
                    </h6>
                    <p class="pqcs-linkage-panel__hint"><strong>Optional.</strong> Only if applicable — select the form where the part number is similar and the PQCS1 and PQCS2 Excel files are the same. You can skip this and continue to Send for Acceptance.</p>
                                <form action="<?=site_url('admin/pqcs/save-linkage')?>" method="post" id="pqcs_linkage_form">
                                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id ?>">
                                    <div class="form-group">
                                        <label for="link_pqcs">Available forms</label>
                                        <select name="link_pqcs[]" id="link_pqcs" class="form-control select2" style="width: 100%;" multiple>
                                            <?php foreach($link_pqcs as $lp){ 
                                                $label = $lp->fvf_main_form_id.' - '.$lp->fvf_main_form_name;
                                                $subLabel = '';
                                                if($lp->pqcs1_uploaded && $lp->pqcs2_uploaded)
                                                {
                                                    $subLabel .= "PQCS 1 & 2 uploaded";
                                                }
                                                else if($lp->pqcs1_uploaded)
                                                {
                                                    $subLabel .= "Only PQCS 1 uploaded";
                                                }
                                                else if($lp->pqcs2_uploaded)
                                                {
                                                    $subLabel .= "Only PQCS 2 uploaded";
                                                }
                                                
                                                if($lp->workflow_approve_status == 13 && $lp->pqcs_linked_with)
                                                {
                                                    $subLabel .= $subLabel ? " | " : "";
                                                    $subLabel .= "PQCS is Linked with ".$lp->pqcs_linked_with." - ".$lp->pqcs_linked_form_name;
                                                }

                                                $statusLabel = "";
                                                if($lp->workflow_approve_status == 0)
                                                {
                                                    $statusLabel = "Pending";
                                                }
                                                else if($lp->workflow_approve_status == 1)
                                                {
                                                    $statusLabel = "Accepted";
                                                }
                                                else if($lp->workflow_approve_status == 2)
                                                {
                                                    $statusLabel = "Rejected";
                                                }
                                                else if($lp->workflow_approve_status == 3)
                                                {
                                                    $statusLabel = "Draft";
                                                }
                                                else if($lp->workflow_approve_status == 4)
                                                {
                                                    $statusLabel = "Sent for Acceptance";
                                                }
                                                else if($lp->workflow_approve_status == 5)
                                                {
                                                    $statusLabel = "Pending at HMCL Approver";
                                                }
                                                else if($lp->workflow_approve_status == 6)
                                                {
                                                    $statusLabel = "Pending at Approver 2";
                                                }
                                                else if($lp->workflow_approve_status == 7)
                                                {
                                                    $statusLabel = "Master File";
                                                }
                                                else if($lp->workflow_approve_status == 8)
                                                {
                                                    $statusLabel = "Hidden";
                                                }
                                                else if($lp->workflow_approve_status == 9)
                                                {
                                                    $statusLabel = "NPD Master";
                                                }
                                                else if($lp->workflow_approve_status == 10)
                                                {
                                                    $statusLabel = "NPD Draft";
                                                }
                                                else if($lp->workflow_approve_status == 11)
                                                {
                                                    $statusLabel = "NPD QAV";
                                                }
                                                else if($lp->workflow_approve_status == 12)
                                                {
                                                    $statusLabel = "Cloned From Library";
                                                }
                                                else if($lp->workflow_approve_status == 13)
                                                {
                                                    $statusLabel = "Linked";
                                                }
                                                else if($lp->workflow_approve_status == 14)
                                                {
                                                    $statusLabel = "Hold";
                                                }

                                                $label .= " (".$statusLabel.")";

                                                if($subLabel)
                                                {
                                                    $label .= " (".$subLabel.")";
                                                }
                                                ?>
                                                
                                                <option 
                                                    <?= in_array($lp->fvf_main_form_id, $linkedPqcs) ? "selected" : ""; ?> 
                                                    value="<?= $lp->fvf_main_form_id; ?>"
                                                    data-pqcs1="<?= $lp->pqcs1_uploaded ?>"
                                                    data-pqcs2="<?= $lp->pqcs2_uploaded ?>"
                                                    data-linked="<?= ($lp->workflow_approve_status == 13 && $lp->pqcs_linked_with) ? 1 : 0 ?>"
                                                    >
                                                    <?= $label; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group mb-0 pqcs-linkage-save-wrap" style="display:none">
                                        <button type="submit" class="pqcs-linkage-save">Save Linkage</button>
                                    </div>
                                </form>
                </div>
                <!-- //@mitesh@16032026#PQCSLinkage -->
            </div>
            <?php
            }
            else
            {
                ?>
                <div class="verification_messsage pqcs-verify-hint" style="display:<?php if($mainFormAuditCount>0){ echo "flex";} else{ echo "none"; } ?>">
                    <span class="pqcs-verify-hint__icon" aria-hidden="true">i</span>
                    <strong>Please review the PQCS 1 and PQCS 2 reports thoroughly from step 1 and step 2 before advancing to the next step.</strong>
                </div>
                <?php
            }
            ?>
                </div><!-- /.pqcs-step-card__body -->
            </div><!-- /.pqcs-step-card step 3 review -->

            <?php //@mitesh@10082026#PqcsStep4AcceptanceUi - same $sentForAcceptance gate/URL; presentation split only ?>
            <div class="pqcs-step-card <?= ($pqcs2Done && $pqcsConfirmed && $pqcsHasAcceptanceBtn) ? 'is-current' : (($pqcs2Done && $pqcsConfirmed && in_array((int) $workflowApproveStatus, $pqcsAcceptanceDoneStatuses, true)) ? 'is-done' : ''); ?>" style="display:<?php if($pqcs2Done && !empty($form_data->pqcs_confirmation)){ echo "block";} else{ echo "none"; } ?>">
                <div class="pqcs-step-card__head">
                    <div>
                        <h5 class="pqcs-step-card__title">Step <?= (int) $pqcsDispAcceptance; ?> · Send for Acceptance</h5>
                        <p class="pqcs-step-card__sub">Submit this PQCS for acceptance when confirmation is complete.</p>
                    </div>
                    <span class="pqcs-step-card__status"><?= ($pqcs2Done && $pqcsConfirmed && $pqcsHasAcceptanceBtn) ? 'In progress' : (($pqcs2Done && in_array((int) $workflowApproveStatus, $pqcsAcceptanceDoneStatuses, true)) ? 'Completed' : 'Upcoming'); ?></span>
                </div>
                <div class="pqcs-step-card__body">
                <?php if($sentForAcceptance){ ?>
                <div class="pqcs-acceptance-row">
                    <p class="pqcs-acceptance-row__note">Ready for the next workflow action.</p>
                    <a href="<?= $sentForAcceptance->url .= (strpos($sentForAcceptance->url, '?') !== false ? '&' : '?') . 'acceptance_form_id=' . $fvf_main_form_id; ?>" class="pqcs-accept-cta"><?=$sentForAcceptance->title?></a>
                </div>
                <?php } else if ((int) $workflowApproveStatus === 4 || (int) $workflowApproveStatus === 5) { ?>
                <div class="pqcs-review-success mb-0">
                    <span class="pqcs-review-success__icon" aria-hidden="true"><i class="fa fa-check"></i></span>
                    <p class="pqcs-review-success__text">Already sent for acceptance</p>
                </div>
                <?php } else if ((int) $workflowApproveStatus === 1) { ?>
                <div class="pqcs-review-success mb-0">
                    <span class="pqcs-review-success__icon" aria-hidden="true"><i class="fa fa-check"></i></span>
                    <p class="pqcs-review-success__text">PQCS has been accepted</p>
                </div>
                <?php } ?>
                </div><!-- /.pqcs-step-card__body -->
            </div><!-- /.pqcs-step-card step 4 acceptance -->
        <?php
        }
        else
        {
            //@mitesh@03092026#PqcsViewerWizardUi - report links only (no stepper/status); same gates/URLs
            ?>
            <p class="pqcs-hint is-warn">
                <span class="pqcs-hint__icon" aria-hidden="true">!</span>
                <span><strong>Kindly upload PQCS by <?=$scp_user_data->scp1_email?> (SCP L1)</strong></span>
            </p>

            <div class="pqcs-step-card" style="display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>">
                <div class="pqcs-step-card__head">
                    <div>
                        <h5 class="pqcs-step-card__title">PQCS 1</h5>
                        <p class="pqcs-step-card__sub">View or download the PQCS 1 file.</p>
                    </div>
                </div>
                <div class="pqcs-step-card__body">
                    <div class="pqcs-done-row">
                        <p class="pqcs-done-row__label">PQCS1</p>
                        <div class="pqcs-done-row__actions">
                            <a href="<?=$staticReports['hero_pqcs1_sample'];?>" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75h9.5L18 6.25V20.25a.75.75 0 0 1-.75.75H6.75A.75.75 0 0 1 6 20.25V3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                Report
                            </a>
                            <?php
                                $file_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx";
                                if (file_exists($file_path)) {
                                    $file_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx");
                                    ?>
                                    <a class="btn btn-primary" target="_blank" rel="noopener noreferrer" href="<?= $file_url ?>">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 4v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        Download
                                    </a>
                                    <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pqcs-step-card" style="display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>">
                <div class="pqcs-step-card__head">
                    <div>
                        <h5 class="pqcs-step-card__title">PQCS 2</h5>
                        <p class="pqcs-step-card__sub">View or download the PQCS 2 file.</p>
                    </div>
                </div>
                <div class="pqcs-step-card__body">
                    <div class="pqcs-done-row">
                        <p class="pqcs-done-row__label">PQCS2</p>
                        <div class="pqcs-done-row__actions">
                            <a href="<?=$staticReports['PQCS_2_Satyam_Auto'];?>" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75h9.5L18 6.25V20.25a.75.75 0 0 1-.75.75H6.75A.75.75 0 0 1 6 20.25V3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                Report
                            </a>
                            <?php
                                $file2_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx";
                                if (file_exists($file2_path)) {
                                    $file2_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx");
                                    echo '<a class="btn btn-primary" target="_blank" rel="noopener noreferrer" href="' . $file2_url . '"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 4v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Download</a>';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            if(isset($staticReports['pqcs_combined_report']) && $department == "HMCL") { ?>
            <div class="pqcs-step-card" style="display:<?php if($mainFormAuditCount>0){ echo "block";} else{ echo "none"; } ?>">
                <div class="pqcs-step-card__head">
                    <div>
                        <h5 class="pqcs-step-card__title">Combined Report</h5>
                        <p class="pqcs-step-card__sub">Open the combined PQCS report.</p>
                    </div>
                </div>
                <div class="pqcs-step-card__body">
                    <a href="<?=$staticReports['pqcs_combined_report'];?>" target="_blank" rel="noopener noreferrer" class="btn btn-success pqcs-combined-report">
                        Combined Report
                    </a>
                </div>
            </div>
            <?php } ?>

            <?php
        }
        ?>

    <?php
        } else if ((($_SERVER['HTTP_HOST'] == HERO_URL && !in_array($modDept, [2])) || ($_SERVER['HTTP_HOST'] == 'qa.dfos.co' && !in_array($modDept, [70, 71])))) {
    ?>

        <!-- //@mitesh@10082026#StdExcelUploadUi - standard excel (same form action/fields/note) -->
        <div class="std-excel-card">
            <div class="std-excel-card__head">
                <span class="std-excel-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <h5 class="std-excel-card__title">Standard Excel Upload <span class="std-excel-required" aria-hidden="true">*</span></h5>
                    <p class="std-excel-card__sub">Upload the question Excel file using the sample template. Drag and drop or browse to select an .xlsx file.</p>
                </div>
            </div>
            <div class="std-excel-card__body">
                <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <?php if (!empty($redirect_url)) : ?>
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(urldecode($redirect_url), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <div class="form-group m-form__group mb-0">
                        <label class="std-excel-file-label" for="standard_excel_input">Excel file <span class="std-excel-required" aria-hidden="true">*</span></label>
                        <?php pqcs_render_upload_zone('standard_excel_input', 'question_excel_file'); ?>
                        <div class="std-excel-file-error" role="alert">Please select an Excel file before uploading.</div>
                    </div>
                    <div class="std-excel-card__footer">
                        <!-- @maulik@20092024 - add note -->
                        <div class="std-excel-note">
                            <span class="std-excel-note__icon" aria-hidden="true">!</span>
                            <span><strong>Note:-</strong> Questions with the mentioned answer type will be replaced with Textbox : Resources, Materials, SKU, QRBarCode, Linked, SpecialBarCode</span>
                        </div>
                        <div class="pqcs-upload-actions">
                            <button type="Submit" class="btn btn-success pqcs-btn-upload">Upload</button>
                            <a href="<?= site_url(); ?>sample_csv/form_via_form_question_upload.xlsx" class="btn btn-secondary pqcs-btn-sample" download>Sample File</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php } else {  ?>
        <!-- //@mitesh@10082026#StdExcelUploadUi - standard excel alt host path (same form action/fields/note) -->
        <div class="std-excel-card">
            <div class="std-excel-card__head">
                <span class="std-excel-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <h5 class="std-excel-card__title">Standard Excel Upload <span class="std-excel-required" aria-hidden="true">*</span></h5>
                    <p class="std-excel-card__sub">Upload the question Excel file using the sample template. Drag and drop or browse to select an .xlsx file.</p>
                </div>
            </div>
            <div class="std-excel-card__body">
                <form name="uploadform" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload/new" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <?php if (!empty($redirect_url)) : ?>
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(urldecode($redirect_url), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <div class="form-group mb-0">
                        <label class="std-excel-file-label" for="standard_excel_input_alt">Excel file <span class="std-excel-required" aria-hidden="true">*</span></label>
                        <?php pqcs_render_upload_zone('standard_excel_input_alt', 'question_excel_file'); ?>
                        <div class="std-excel-file-error" role="alert">Please select an Excel file before uploading.</div>
                    </div>
                    <div class="std-excel-card__footer">
                        <div class="std-excel-note">
                            <span class="std-excel-note__icon" aria-hidden="true">!</span>
                            <span><strong>Note:-</strong> Questions with the mentioned answer type will be replaced with Textbox : Resources, Materials, SKU, QRBarCode, Linked, SpecialBarCode</span>
                        </div>
                        <div class="pqcs-upload-actions">
                            <button type="Submit" class="btn btn-success pqcs-btn-upload">Upload</button>
                            <?php //@mitesh@28092026#sub_sectionExcelSample - Always the sub-section sample (section flags included); upload save logic unchanged ?>
                            <a href="<?= site_url(); ?>sample_csv/sample_main_and_sub_section_question.xlsx" class="btn btn-secondary pqcs-btn-sample" download>Sample File</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php } ?>
    <!--  end -->
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-3.5.1.min.js"></script>
<?php //@mitesh@30112026#PqcsLinkSelect2 - jquery reload drops vendors select2; load select2 again for the same init ?>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/select2/select2.min.css" type="text/css" />
<script src="<?= site_url(); ?>assets/externaljscss/select2/select2.min.js"></script>
<script src="<?= site_url(); ?>assets/js/pqcs-send-acceptance-loader.js"></script>
<script>
/* //@mitesh@11082026#PqcsUploadProgressFix - Upload bytes map to 0–90%; 100% only when AJAX finishes (server processing) */
function pqcsShowUploadProgress(barId, percentComplete, options) {
    options = options || {};
    var $bar = $('#' + barId);
    if (!$bar.length) {
        return;
    }
    var $wrap = $bar.closest('.pqcs-progress');
    var rawPct = Math.max(0, Math.min(100, Number(percentComplete) || 0));
    var pct = options.complete ? 100 : Math.min(90, rawPct);
    var title = options.complete ? 'Done' : (pct >= 90 ? 'Processing…' : 'Uploading…');
    $wrap.addClass('is-visible').show();
    $bar.css('width', pct + '%');
    $wrap.find('[data-progress-label]').text(Math.round(pct) + '%');
    $wrap.find('.pqcs-progress__title').text(title);
}

/* //@mitesh@11082026#PqcsUploadProgressFix - Wire xhr.upload progress (0–90) + complete (100); logic/endpoints unchanged */
function pqcsBindAjaxUploadProgress(barId) {
    return function () {
        var xhr = new window.XMLHttpRequest();
        xhr.upload.addEventListener('progress', function (evt) {
            if (!evt.lengthComputable || !evt.total) {
                return;
            }
            var uploadPct = (evt.loaded / evt.total) * 90;
            pqcsShowUploadProgress(barId, uploadPct);
        }, false);
        return xhr;
    };
}

/* Keep the selected workbook on the request. An empty file input still posts a blank path. */
function pqcsBuildExcelFormData(form) {
    var input = form.querySelector('input[type="file"]');
    var file = input && input.files && input.files.length ? input.files[0] : null;
    if (!file) {
        pqcsFireStatusSwal({
            type: 'error',
            badge: 'Error',
            title: 'Error',
            text: 'Please select excel file.',
            confirmButtonText: 'OK'
        });
        return null;
    }
    var formData = new FormData(form);
    if (input.name) {
        formData.set(input.name, file, file.name);
    }
    return formData;
}

/* //@mitesh@10082026#PqcsUploadWizardUi - Same Swal shell as Manage Control / view-controls (presentation only) */
function pqcsBuildStatusPopupHtml(options) {
    var type = options.type || 'warning';
    var iconClass = type === 'success' ? 'is-enable' : (type === 'error' ? 'is-error' : 'is-disable');
    var iconHtml = type === 'success' ? '&#10003;' : (type === 'error' ? '&#10005;' : '&#9888;');
    var badge = options.badge || (type === 'success' ? 'Success' : (type === 'error' ? 'Error' : 'Confirm'));
    var title = options.title || '';
    var text = options.text || '';
    return ''
        + '<div class="sf-status-popup">'
        + '  <div class="sf-status-popup__icon ' + iconClass + '">' + iconHtml + '</div>'
        + '  <span class="sf-status-popup__badge ' + iconClass + '">' + badge + '</span>'
        + '  <h3 class="sf-status-popup__title">' + title + '</h3>'
        + '  <p class="sf-status-popup__text">' + text + '</p>'
        + '</div>';
}

function pqcsFireStatusSwal(options) {
    var isDanger = !!options.danger;
    return Swal.fire({
        html: pqcsBuildStatusPopupHtml(options),
        showCancelButton: !!options.showCancelButton,
        confirmButtonText: options.confirmButtonText || 'OK',
        cancelButtonText: options.cancelButtonText || 'Cancel',
        confirmButtonColor: options.confirmButtonColor || (isDanger ? '#ef4444' : '#2563eb'),
        cancelButtonColor: options.cancelButtonColor || '#94a3b8',
        allowOutsideClick: false,
        focusConfirm: false,
        customClass: {
            popup: 'sf-status-swal sf-status-swal-confirm' + (isDanger ? ' sf-status-swal--danger' : '')
        }
    });
}

function showSweetAlert(url, showLoader) {
    pqcsFireStatusSwal({
        type: 'warning',
        badge: 'Delete',
        title: 'Are you sure?',
        text: 'Are you sure you want to delete?',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        danger: true
    }).then(function (result) {
        if (result.isConfirmed) {
            if (showLoader && $('#loading_ajax').length) {
                $('#loading_ajax').show();
            }
            window.location.href = url;
        }
    });
}
</script>
<script>
    $(document).ready(function() {

        let scrollPosition = 0;

        $('#link_pqcs').on('select2:selecting', function () {

            scrollPosition = $('.select2-results__options').scrollTop();
        });

        $('#link_pqcs').on('select2:select', function () {

            setTimeout(function () {
                $('.select2-results__options').scrollTop(scrollPosition);
            }, 0);
        });

            $('#upload_form').on('submit', function(e) {
            e.preventDefault();
            var formData = pqcsBuildExcelFormData(this);
            if (!formData) {
                return;
            }
            pqcsShowUploadProgress('progressPqcs1', 0);
            $.ajax({
                beforeSend: function() {
                  $("#loading_ajax").show();  
                },
                complete: function() {
                  $("#loading_ajax").hide();  
                },
                xhr: pqcsBindAjaxUploadProgress('progressPqcs1'),
                url: '<?php echo site_url().'admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS'; ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success:function(data) {
                    //window.location.href = data;
                    //alert(data); // Show any response from the server
                    data = JSON.parse(data);
                    pqcsShowUploadProgress('progressPqcs1', 100, { complete: true });
                    pqcsFireStatusSwal({
                        type: data.status ? 'success' : 'error',
                        badge: data.status ? 'Success' : 'Error',
                        title: data.status ? 'Success' : 'Error',
                        text: data.message || '',
                        confirmButtonText: 'OK'
                    }).then(function () {
                        if(data.status)
                        {
                            window.location.href = data.url;
                        }
                        else
                        {
                            window.location.reload();
                        }
                    });
                },
                error: function()
                {
                    pqcsShowUploadProgress('progressPqcs1', 100, { complete: true });
                    pqcsFireStatusSwal({
                        type: 'error',
                        badge: 'Error',
                        title: 'Error',
                        text: 'Something went wrong! Please try again',
                        confirmButtonText: 'OK'
                    }).then(function () {
                        window.location.reload();
                    });
                }
            });
        });

        //@mitesh@16032026#PQCSLinkage
        $('#pqcsForm').on('submit', function (e) {
            e.preventDefault(); // Stop normal form submit

            var form = this;

            pqcsFireStatusSwal({
                type: 'warning',
                badge: 'Confirm',
                title: 'Are you sure?',
                text: "You want to confirm? This action can't be undone.",
                showCancelButton: true,
                confirmButtonText: 'Yes, Confirm',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit(); // Submit form if user clicks Yes
                }
            });

        });

        //@mitesh@16032026#PQCSLinkage
        if($("#link_pqcs").length)
        {
            $("#link_pqcs").select2({
                placeholder:' Select PQCS',
                allowClear: true,
                closeOnSelect: false
            });

            //@mitesh@10082026#PqcsLinkageSaveVisibility - show Save when a selection exists (UI only)
            //@mitesh@24102026#PqcsLinkageClearAll - keep Save visible after every linked option is cleared so unlink can be saved
            var pqcsInitialLinkCount = ($("#link_pqcs").val() || []).length;
            function pqcsToggleLinkageSaveBtn() {
                var selected = $("#link_pqcs").val();
                var hasSelection = selected && selected.length > 0;
                var clearedLinkedPqcs = pqcsInitialLinkCount > 0 && !hasSelection;
                if (hasSelection || clearedLinkedPqcs) {
                    $(".pqcs-linkage-save-wrap").show();
                } else {
                    $(".pqcs-linkage-save-wrap").hide();
                }
            }
            pqcsToggleLinkageSaveBtn();
            $("#link_pqcs").on("change select2:select select2:unselect select2:clear", pqcsToggleLinkageSaveBtn);
        }

        //@mitesh@16032026#PQCSLinkage
        var allowSubmit = false;
        $('form#pqcs_linkage_form').on('submit', function(e){
            
            if(allowSubmit){
                return true;
            }

            var showAlert = false;
            var message = new Set();

            $('#link_pqcs option:selected').each(function(){

                var pqcs1 = $(this).data('pqcs1');
                var pqcs2 = $(this).data('pqcs2');
                var linked = $(this).data('linked');

                if(pqcs1 && pqcs2){
                    message.add("PQCS 1 & PQCS 2 already uploaded form(s)");
                    showAlert = true;
                }
                else if(pqcs1){
                    message.add("Only PQCS 1 uploaded form");
                    showAlert = true;
                }
                else if(pqcs2){
                    message.add("Only PQCS 2 uploaded form");
                    showAlert = true;
                }

                if(linked){
                    message.add("Already linked PQCS form(s)");
                    showAlert = true;
                }

            });

            if(showAlert){
                e.preventDefault();

                pqcsFireStatusSwal({
                    type: 'warning',
                    badge: 'Confirm',
                    title: 'Are you sure?',
                    text: "You have selected following types of forms<br>" + Array.from(message).join("<br>") + "<br><br>Do you want to continue?",
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Submit',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if(result.isConfirmed){
                        allowSubmit = true;
                        $('form#pqcs_linkage_form').submit();
                    }
                });
            }

        });

    });

    let pqcs1ReportClicked = false;
    let pqcs2ReportClicked = false;
    $(".pqcs1_report").click(function(){
        pqcs1ReportClicked = true;
        showPQCSConfirmationCheckbox();
    });
    $(".pqcs2_report").click(function(){
        pqcs2ReportClicked = true;
        showPQCSConfirmationCheckbox();
    });

    function showPQCSConfirmationCheckbox()
    {
        if(pqcs1ReportClicked && pqcs2ReportClicked)
        {
            $(".pqcs_confirmation").css("display", "block");
            $(".verification_messsage").hide();
        }
        else
        {
            $(".pqcs_confirmation").hide();
        }
    }
</script>
<script>
        $(document).ready(function() {
            $('#pqcs2').on('submit', function(e) {
                e.preventDefault();
                var formData = pqcsBuildExcelFormData(this);
                if (!formData) {
                    return;
                }
                pqcsShowUploadProgress('progressPqcs2', 0);
                $.ajax({
                    xhr: pqcsBindAjaxUploadProgress('progressPqcs2'),
                    url: '<?php echo site_url().'admin/formviaform/main/field/process-excel'; ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success:function(data) {
                        data = JSON.parse(data);
                        pqcsShowUploadProgress('progressPqcs2', 100, { complete: true });
                        if(data.status)
                        {
                            <?php
                            if($staticReports['pqcs_combined_report'])
                            {
                            ?>
                               //window.open('<?=$staticReports['pqcs_combined_report'];?>','_blank');
                            <?php
                            }
                            ?>
                        }
                        
                        pqcsFireStatusSwal({
                            type: data.status ? 'success' : 'error',
                            badge: data.status ? 'Success' : 'Error',
                            title: data.status ? 'Success' : 'Error',
                            text: data.message || '',
                            confirmButtonText: 'OK'
                        }).then(function () {
                            //window.location.href = data.url;
                            window.location.reload();
                        }); 
                    },
                    error: function() {
                        pqcsShowUploadProgress('progressPqcs2', 100, { complete: true });
                    }
                });
            });
        });
    </script>

<script>
    function pqcsShowNpdUploadResult(data, barId) {
        var parsed = null;
        if (data) {
            try {
                parsed = (typeof data === 'string') ? JSON.parse(data) : data;
            } catch (err) {
                parsed = null;
            }
        }
        pqcsShowUploadProgress(barId, 100, { complete: true });
        if (!parsed || typeof parsed.status === 'undefined') {
            pqcsFireStatusSwal({
                type: 'error',
                badge: 'Error',
                title: 'Error',
                text: 'Something went wrong! Please try again',
                confirmButtonText: 'OK'
            }).then(function () {
                window.location.reload();
            });
            return;
        }
        pqcsFireStatusSwal({
            type: parsed.status ? 'success' : 'error',
            badge: parsed.status ? 'Success' : 'Error',
            title: parsed.status ? 'Success' : 'Error',
            text: parsed.message || '',
            confirmButtonText: 'OK'
        }).then(function () {
            if (parsed.status && parsed.url) {
                window.location.href = parsed.url;
            } else {
                window.location.reload();
            }
        });
    }
</script>
<script>
        $(document).ready(function() {
            $('#ndpPqcs').on('submit', function(e) {
                e.preventDefault();
                var formData = pqcsBuildExcelFormData(this);
                if (!formData) {
                    return;
                }
                pqcsShowUploadProgress('progressPqcsNdp', 0);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total * 100;
                                pqcsShowUploadProgress('progressPqcsNdp', percentComplete);
                            }
                        }, false);
                        return xhr;
                    },
                    url: '<?php echo site_url().'admin/formviaform/main/field/ndp-excel'; ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success:function(data) {
                        pqcsShowNpdUploadResult(data, 'progressPqcsNdp');
                    },
                    error: function() {
                        pqcsShowNpdUploadResult(null, 'progressPqcsNdp');
                    }
                });
            });
        });
    </script>

<script>
        $(document).ready(function() {
            $('#npdpqcs2').on('submit', function(e) {
                e.preventDefault();
                var formData = pqcsBuildExcelFormData(this);
                if (!formData) {
                    return;
                }
                pqcsShowUploadProgress('progressPqcs2npd', 0);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total * 100;
                                pqcsShowUploadProgress('progressPqcs2npd', percentComplete);
                            }
                        }, false);
                        return xhr;
                    },
                    url: '<?php echo site_url().'admin/formviaform/main/field/process-excel-npd'; ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success:function(data) {
                        pqcsShowNpdUploadResult(data, 'progressPqcs2npd');
                    },
                    error: function() {
                        pqcsShowNpdUploadResult(null, 'progressPqcs2npd');
                    }
                });
            });
        });
    </script>

<script>
/* //@mitesh@10082026#PqcsUploadWizardUi - Drag/drop + filename label for upload zones (UI only; form names/IDs unchanged) */
(function ($) {
    function updatePqcsFileLabel(input) {
        var $input = $(input);
        var id = $input.attr('id');
        if (!id) {
            return;
        }
        var $label = $('[data-file-label-for="' + id + '"]');
        var file = input.files && input.files[0] ? input.files[0] : null;
        if (file) {
            $label.text(file.name).show();
        } else {
            $label.text('').hide();
        }
    }

    $(document).on('change', '.pqcs-file-input-hidden', function () {
        updatePqcsFileLabel(this);
        if (this.files && this.files.length) {
            var $form = $(this).closest('form[name="uploadform"]');
            $form.find('.std-excel-file-error').hide();
            $form.find('.pqcs-upload-zone').removeClass('is-invalid');
        }
    });

    /* Standard Excel Upload only: block empty submit without the browser file tooltip. Form action and fields stay the same. */
    $('#standard_excel_input, #standard_excel_input_alt').removeAttr('required');
    $(document).on('submit', 'form[name="uploadform"]', function (e) {
        var input = this.querySelector('input[name="question_excel_file"]');
        var hasFile = input && input.files && input.files.length > 0;
        if (hasFile) {
            return;
        }
        e.preventDefault();
        $(this).find('.pqcs-upload-zone').addClass('is-invalid');
        $(this).find('.std-excel-file-error').show();
    });

    $(document).on('dragenter dragover', '.pqcs-upload-zone', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).addClass('is-dragover');
    });

    $(document).on('dragleave drop', '.pqcs-upload-zone', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('is-dragover');
    });

    $(document).on('drop', '.pqcs-upload-zone', function (e) {
        var inputId = $(this).attr('for');
        var input = inputId ? document.getElementById(inputId) : null;
        var files = e.originalEvent && e.originalEvent.dataTransfer
            ? e.originalEvent.dataTransfer.files
            : null;
        if (!input || !files || !files.length) {
            return;
        }
        try {
            var dt = new DataTransfer();
            dt.items.add(files[0]);
            input.files = dt.files;
            $(input).trigger('change');
        } catch (err) {
            // Older browsers: user can still use browse
        }
    });
})(jQuery);
</script>
<?php $this->load->view('layout/cdn/toastr'); ?>
 
