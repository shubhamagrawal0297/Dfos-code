<?php
//@kiran@07072026#fvfMobilePreviewPopup
$form_name = isset($formData->fvf_main_form_name) ? $formData->fvf_main_form_name : 'Form Preview';
$preview_sections = isset($preview_sections) ? $preview_sections : [];
$total_question_count = isset($total_question_count) ? (int)$total_question_count : 0;
$current_section_name = isset($sectionData->fvf_section_name) ? $sectionData->fvf_section_name : '';
$current_section_id = isset($current_section_id) ? (int)$current_section_id : 0;
$preview_mode = isset($preview_mode) ? $preview_mode : 'all-sections'; //@kiran@21072026#fvfMobilePreviewSectionList - 'all-sections' | 'section-detail'
$setup_infra_fields = isset($setup_infra_fields) ? $setup_infra_fields : []; //@kiran@21072026#fvfMobilePreviewSetupInfra
//@kiran@31072026#fvfMobilePreviewFooterButtons - Dynamic footer buttons from questions API other_data
$footer_buttons = isset($footer_buttons) && is_array($footer_buttons) ? $footer_buttons : array(
    'show_preview' => true,
    'show_draft' => true,
    'show_submit' => true,
    'preview_label' => 'Preview',
    'draft_label' => 'Save as draft',
    'submit_label' => 'Submit',
);
$has_footer_buttons = !empty($footer_buttons['show_preview'])
    || !empty($footer_buttons['show_draft'])
    || !empty($footer_buttons['show_submit']);
$display_question_count = min(1, $total_question_count);
$progress_percent = $total_question_count > 0 ? min(100, round(($display_question_count / $total_question_count) * 100)) : 0;
?>
<style>
    .mobile-preview-layout {
        display: flex;
        align-items: center;
        width: 100%;
        height: 100%;
        min-height: 0;
        flex: 1;
    }
    .mobile-preview-phone {
        width: 390px;
        max-width: 100%;
        /*@kiran@21072026#fvfMobilePreviewZoom - Laid out ~1.43x larger internally (so more content fits before
        scrolling, mimicking browser zoom at 70%), then scaled back down visually via zoom:0.7 below. Only the
        phone is affected - the rest of the popup and page stay at normal 100% size.*/
        /*@kiran@21072026#fvfMobilePreviewTaller - Notes footer + header removed and popup is now a full-height
        right-docked panel (no outer margin), so there's a lot more room; the budget below was raised accordingly
        (50px padding-only reserve, 1300px cap) so the phone renders taller.*/
        height: 1300px;
        height: min(1300px, calc((100vh - 50px) / 0.7));
        max-height: 1300px;
        max-height: min(1300px, calc((100vh - 50px) / 0.7));
        zoom: 0.7;
        border: 6px solid #6b7280;
        border-radius: 32px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
        display: flex;
        flex-direction: column;
        pointer-events: auto;
        margin: 0 auto;
        flex-shrink: 0;
    }
    .mobile-preview-phone-top,
    .mobile-preview-phone-bottom {
        flex-shrink: 0;
    }
    .mobile-preview-status-bar {
        background: #283593;
        color: #fff;
        font-size: 11px;
        padding: 6px 14px;
        display: flex;
        justify-content: space-between;
    }
    .mobile-preview-header {
        background: #283593;
        color: #fff;
        padding: 10px 12px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .mobile-preview-header-title {
        flex: 1;
        text-align: center;
        font-size: 15px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .mobile-preview-header-btn {
        border: 1px solid rgba(255,255,255,0.85);
        color: #fff;
        background: transparent;
        border-radius: 4px;
        font-size: 11px;
        padding: 4px 8px;
        min-width: 48px;
    }
    .mobile-preview-header-back {
        border: none;
        min-width: 24px;
        padding: 4px 6px;
        font-size: 16px;
    }
    .mobile-preview-back-to-sections {
        cursor: pointer;
    }
    .mobile-preview-progress-wrap {
        background: #fff;
        padding: 8px 12px 10px;
    }
    .mobile-preview-progress-bar {
        height: 4px;
        background: #e5e7eb;
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 6px;
    }
    .mobile-preview-progress-fill {
        height: 100%;
        background: #22c55e;
        width: <?= $progress_percent; ?>%;
    }
    .mobile-preview-progress-meta {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: #64748b;
    }
    .mobile-preview-scroll-area {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
        background: #fff;
        overscroll-behavior: contain;
        touch-action: pan-y;
    }
    .mobile-preview-scroll-area::-webkit-scrollbar {
        width: 4px;
    }
    .mobile-preview-scroll-area::-webkit-scrollbar-thumb {
        background: rgba(40, 53, 147, 0.35);
        border-radius: 999px;
    }
    .mobile-preview-section-bar {
        background: #eceff3;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        position: sticky;
        top: 0;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .mobile-preview-section-bar-name:before {
        content: "• ";
    }
    .mobile-preview-section-bar.has-section-image .mobile-preview-section-bar-name:before {
        content: none;
    }
    /*@kiran@22072026#fvfMobilePreviewSectionImage - Small section image before section name on question list*/
    .mobile-preview-section-bar-image {
        flex-shrink: 0;
        width: 22px;
        height: 22px;
        border-radius: 4px;
        object-fit: cover;
        border: 1px solid #cbd5e1;
        background: #fff;
    }
    .mobile-preview-section-bar-title {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        flex: 1;
    }
    .mobile-preview-section-bar.is-current {
        background: #dfe8f3;
    }
    /*@kiran@21072026#fvfMobilePreviewSectionSpacing - Extra breathing room between the sticky section header and
    the first question card right below it (only targets the card immediately after the bar, not every card).*/
    .mobile-preview-section-bar + .mobile-preview-card {
        margin-top: 16px;
    }
    .mobile-preview-section-na-btn {
        flex-shrink: 0;
        background: #6b7280;
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        white-space: nowrap;
    }
    .mobile-preview-repeat-section-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 4px 14px 12px;
    }
    .mobile-preview-repeat-section-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #283593;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 8px;
    }
    .mobile-preview-repeat-section-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #e11d48;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
    }
    .mobile-preview-card {
        /*@kiran@21072026#fvfMobilePreviewConsistentSpacing - Same 14px left/right margin as the Section List
        screen's items, so both screens line up with a consistent, symmetric inset from the phone edges.*/
        margin: 0 14px 10px 14px;
        background: #d6eded;
        border: 1px solid #cfe7e7;
        border-radius: 10px;
        padding: 10px 12px;
    }
    /*@kiran@21072026#fvfMobilePreviewSetupInfra - Site/Plant/Area/Line/Resource/Sub Resource/Proxy Date card,
    shown once at the top of the preview (see FormMobilePreviewController::buildSetupInfraFields).*/
    .mobile-preview-infra-card {
        margin: 12px 14px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 14px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
    }
    .mobile-preview-infra-field {
        margin-bottom: 14px;
    }
    .mobile-preview-infra-field:last-child {
        margin-bottom: 0;
    }
    .mobile-preview-infra-label {
        display: block;
        font-size: 13px;
        color: #111827;
        margin-bottom: 6px;
    }
    .mobile-preview-infra-select {
        background: #283593;
        color: #fff;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 14px;
    }
    .mobile-preview-infra-date {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        padding: 10px 12px;
        font-size: 13px;
        color: #94a3b8;
    }
    .mobile-preview-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 10px;
    }
    .mobile-preview-question-title {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        word-break: break-word;
    }
    .mobile-preview-info-icon {
        color: #94a3b8;
        font-size: 14px;
        margin-top: 2px;
    }
    .mobile-preview-info-icon-muted {
        opacity: 0.55;
    }
    .mobile-preview-datetime-row {
        display: flex;
        gap: 8px;
        align-items: stretch;
    }
    .mobile-preview-datetime-time-group {
        flex: 1;
        display: flex;
        gap: 8px;
        align-items: stretch;
        min-width: 0;
    }
    .mobile-preview-datetime-row > .mobile-preview-plain-input {
        flex: 1;
        min-width: 0;
    }
    .mobile-preview-datetime-time-group .mobile-preview-plain-input {
        flex: 1;
        min-width: 0;
    }
    .mobile-preview-plain-input {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        padding: 12px 10px;
        font-size: 13px;
        color: #111827;
        min-height: 48px;
        display: flex;
        align-items: center;
        box-sizing: border-box;
    }
    .mobile-preview-plain-input-flex {
        flex: 1;
        min-width: 0;
    }
    .mobile-preview-field-box {
        position: relative;
        flex: 1;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        padding: 14px 10px 8px;
        min-height: 48px;
    }
    .mobile-preview-field-full {
        width: 100%;
    }
    .mobile-preview-field-box label {
        position: absolute;
        top: -8px;
        left: 8px;
        background: #fff;
        padding: 0 4px;
        font-size: 10px;
        color: #64748b;
        margin: 0;
    }
    .mobile-preview-field-box span {
        font-size: 13px;
        color: #111827;
    }
    .mobile-preview-time-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .mobile-preview-time-row {
        display: flex;
        align-items: stretch;
        gap: 8px;
    }
    .mobile-preview-clock-btn {
        flex-shrink: 0;
        width: 48px;
        height: auto;
        min-height: 48px;
        border-radius: 8px;
        background: #283593;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .mobile-preview-dropdown {
        background: #283593;
        color: #fff;
        border-radius: 8px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 14px;
        min-height: 44px;
    }
    /*@kiran@22072026#fvfMobilePreviewExternalApi - Textbox + Fetch Data button side by side*/
    .mobile-preview-external-api-row {
        display: flex;
        align-items: stretch;
        gap: 8px;
    }
    .mobile-preview-external-api-input {
        flex: 1;
        min-width: 0;
    }
    .mobile-preview-external-api-btn {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #283593;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        padding: 0 14px;
        border-radius: 8px;
        white-space: nowrap;
        min-height: 42px;
    }
    /*@kiran@23072026#fvfMobilePreviewAnswerTypes - Bluetooth / QrCode / scan_to_api / MultipleImage UI*/
    .mobile-preview-scan-to-api {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .mobile-preview-scan-to-api-input {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: #94a3b8;
    }
    .mobile-preview-scan-to-api-input .fa {
        color: #111827;
        font-size: 14px;
        flex-shrink: 0;
    }
    .mobile-preview-scanned-answer {
        background: #f1f5f9;
        color: #94a3b8;
    }
    .mobile-preview-bluetooth {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .mobile-preview-bluetooth-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 44px;
        background: #22c55e;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        border-radius: 8px;
    }
    .mobile-preview-action-box {
        width: 48px;
        height: 48px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #111827;
        font-size: 20px;
    }
    .mobile-preview-text-input,
    .mobile-preview-textarea {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        padding: 10px 12px;
        font-size: 13px;
        color: #94a3b8;
        min-height: 42px;
    }
    .mobile-preview-textarea {
        min-height: 64px;
    }
    .mobile-preview-attachment-note {
        font-size: 11px;
        color: #dc2626;
        margin-bottom: 8px;
        line-height: 1.4;
    }
    .mobile-preview-attachment-box {
        width: 56px;
        height: 56px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #111827;
        font-size: 20px;
    }
    .mobile-preview-location-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .mobile-preview-location-icon {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border: 1.5px solid #111827;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #111827;
        font-size: 16px;
    }
    .mobile-preview-location-input {
        flex: 1;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        padding: 10px 12px;
        font-size: 13px;
        color: #94a3b8;
    }
    .mobile-preview-no-answer,
    .mobile-preview-flags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 4px;
    }
    .mobile-preview-flag-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        padding: 0 8px;
    }
    .mobile-preview-na-btn {
        min-width: 42px;
    }
    /*@kiran@22072026#fvfMobilePreviewAnswerRemark - Simple textbox for the "Add Remark" flag (is_answer_remark),
    matching the mobile app instead of the web audit screen's pencil-icon-and-popup pattern.*/
    .mobile-preview-remark-row {
        margin-top: 10px;
    }
    .mobile-preview-remark-label {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 4px;
    }
    /*@kiran@22072026#fvfMobilePreviewQuestionFlags - Info bullets (Info 1-5), Number Value add-on, NC/I/RNC/NA
    status buttons, Not Audited button and the camera/attachment/voice media add-ons shown per-question.*/
    .mobile-preview-info-list {
        margin: 6px 14px 0;
        padding: 0;
        list-style: none;
    }
    .mobile-preview-info-list li {
        font-size: 12px;
        line-height: 1.5;
    }
    /*@kiran@22072026#fvfMobilePreviewQuestionImage
      @kiran@31072026#fvfMobilePreviewQuestionMedia - Horizontal row for image / video / pdf / excel (matches mobile app)*/
    .mobile-preview-question-media-row {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        gap: 8px;
        padding: 8px 14px 4px;
    }
    .mobile-preview-question-media-item {
        position: relative;
        width: 72px;
        height: 72px;
        border-radius: 4px;
        overflow: hidden;
        background: #e5e7eb;
        flex-shrink: 0;
        display: block;
        text-decoration: none;
    }
    .mobile-preview-question-media-thumb {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        background: #111827;
    }
    .mobile-preview-question-media-play {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #e53935;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.25);
        pointer-events: none;
    }
    .mobile-preview-question-media-play .fa {
        margin-left: 2px;
    }
    .mobile-preview-question-media-file {
        background: #eef0f3;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .mobile-preview-question-media-file-icon {
        width: 42px;
        height: 48px;
        border-radius: 3px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        color: #1e293b;
        font-size: 28px;
        line-height: 1;
    }
    .mobile-preview-question-media-file-icon.is-pdf {
        color: #1e3a5f;
    }
    .mobile-preview-question-media-file-icon.is-pdf span {
        position: absolute;
        bottom: 8px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 8px;
        font-weight: 700;
        letter-spacing: 0.4px;
        color: #fff;
        background: #1e3a5f;
        padding: 1px 3px;
        border-radius: 1px;
        line-height: 1.1;
    }
    .mobile-preview-question-media-file-icon.is-excel {
        color: #111827;
        font-size: 30px;
    }
    /* legacy single-image class kept for safety if older markup is cached */
    .mobile-preview-question-image-wrap {
        display: flex;
        justify-content: center;
        padding: 6px 14px 8px;
    }
    .mobile-preview-question-image {
        max-width: 55%;
        max-height: 120px;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 4px;
    }
    .mobile-preview-number-value-row {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        margin-top: 10px;
    }
    .mobile-preview-number-value-placeholder {
        font-size: 13px;
        color: #94a3b8;
    }
    .mobile-preview-number-value-add {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 6px;
        background: #15803d;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    .mobile-preview-status-flags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 10px;
    }
    .mobile-preview-status-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 1;
        min-width: 44px;
        height: 34px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f1f5f9;
        color: #111827;
        font-size: 12px;
        font-weight: 600;
        padding: 0 8px;
        white-space: nowrap;
    }
    /*@kiran@22072026#fvfMobilePreviewStatusBtnWidth - Cap flag buttons at 1/4 row so a single NA matches top-row NA size*/
    .mobile-preview-status-flags .mobile-preview-status-btn {
        flex: 1 1 0;
        max-width: calc((100% - 24px) / 4);
    }
    .mobile-preview-not-audited-row {
        margin-top: 8px;
    }
    .mobile-preview-not-audited-btn {
        padding: 0 14px;
    }
    .mobile-preview-media-addons {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }
    /*@kiran@22072026#fvfMobilePreviewRepeatQn - Per-question Repeat Qn button (+ icon + dynamic label)*/
    .mobile-preview-repeat-qn-row {
        margin-top: 10px;
    }
    .mobile-preview-repeat-qn-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #283593;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 8px;
    }
    .mobile-preview-repeat-qn-btn .fa {
        font-size: 12px;
    }
    .mobile-preview-media-btn {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .mobile-preview-media-btn-dark {
        background: #111827;
        color: #fff;
    }
    .mobile-preview-media-btn-outline {
        background: #fff;
        border: 1.5px solid #111827;
        color: #111827;
    }
    .mobile-preview-radio-group,
    .mobile-preview-checkbox-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .mobile-preview-radio-button-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }
    .mobile-preview-radio-btn {
        display: block;
        width: 100%;
        padding: 14px 16px;
        background-color: #eeeeee;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        text-align: center;
        font-size: 15px;
        font-weight: 500;
        color: #111827;
        line-height: 1.3;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }
    .mobile-preview-radio-btn.is-selected {
        background-color: #111827;
        color: #ffffff;
        border-color: #111827;
    }
    .mobile-preview-radio-item,
    .mobile-preview-checkbox-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        margin: 0;
    }
    .mobile-preview-scoring {
        margin-top: 8px;
    }
    .mobile-preview-scoring-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .mobile-preview-scoring-minmax {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
        min-width: 30px;
    }
    .mobile-preview-scoring-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        line-height: 1.4;
    }
    .mobile-preview-scoring-value {
        font-size: 13px;
        color: #111827;
        font-weight: 600;
        line-height: 1.4;
    }
    .mobile-preview-scoring-slider {
        position: relative;
        flex: 1;
        height: 40px;
        display: flex;
        align-items: center;
    }
    .mobile-preview-scoring-bubble {
        position: absolute;
        top: 4px;
        transform: translate(-50%, -100%);
        background: #283593;
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 10px;
        white-space: nowrap;
    }
    .mobile-preview-scoring-bubble::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: -4px;
        transform: translateX(-50%);
        border-width: 4px 4px 0 4px;
        border-style: solid;
        border-color: #283593 transparent transparent transparent;
    }
    .mobile-preview-scoring-track {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 4px;
        transform: translateY(-50%);
        background: #cbd5e1;
        border-radius: 999px;
    }
    .mobile-preview-scoring-fill {
        position: absolute;
        top: 50%;
        left: 0;
        height: 4px;
        transform: translateY(-50%);
        background: #283593;
        border-radius: 999px;
    }
    .mobile-preview-scoring-thumb {
        position: absolute;
        top: 50%;
        left: 0;
        width: 18px;
        height: 18px;
        transform: translate(-50%, -50%);
        border-radius: 50%;
        background: #283593;
        border: 3px solid #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.3);
    }
    .mobile-preview-footer {
        display: flex;
        gap: 8px;
        padding: 10px 12px 14px;
        background: #fff;
        border-top: 1px solid #e5e7eb;
    }
    .mobile-preview-footer-btn {
        flex: 1;
        border: none;
        border-radius: 999px;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        padding: 10px 8px;
        text-align: center;
    }
    .mobile-preview-footer-btn.preview { background: #283593; }
    .mobile-preview-footer-btn.draft { background: #f59e0b; }
    .mobile-preview-footer-btn.submit { background: #6b8e23; }
    .mobile-preview-scroll-hint {
        text-align: center;
        font-size: 11px;
        color: #94a3b8;
        padding: 6px 12px 10px;
    }
    .mobile-preview-empty {
        margin: 24px 12px;
        text-align: center;
        color: #64748b;
        font-size: 14px;
        font-style: italic;
    }
</style>

<div class="mobile-preview-layout" data-preview-mode="<?= htmlspecialchars($preview_mode); ?>" <?= $preview_mode === 'section-detail' ? 'data-form-id="' . (int)($form_id ?? 0) . '"' : ''; ?>>
    <div class="mobile-preview-phone">
        <div class="mobile-preview-phone-top">
            <div class="mobile-preview-status-bar">
                <span><?= date('g:i'); ?></span>
                <span>Mobile Preview</span>
                <span>100%</span>
            </div>

            <div class="mobile-preview-header">
                <span class="mobile-preview-header-btn mobile-preview-header-back<?= $preview_mode === 'section-detail' ? ' mobile-preview-back-to-sections' : ''; ?>"><i class="la la-angle-left"></i></span>
                <div class="mobile-preview-header-title"><?= htmlspecialchars($form_name); ?></div>
                <span class="mobile-preview-header-btn">Clear</span>
            </div>

            <div class="mobile-preview-progress-wrap">
                <div class="mobile-preview-progress-bar">
                    <div class="mobile-preview-progress-fill"></div>
                </div>
                <div class="mobile-preview-progress-meta">
                    <span><?= $progress_percent; ?> %</span>
                    <span>1 / <?= $total_question_count; ?></span>
                </div>
            </div>
        </div>

        <div class="mobile-preview-scroll-area" tabindex="0">
            <?php if (!empty($setup_infra_fields)) : ?>
                <div class="mobile-preview-infra-card">
                    <?php foreach ($setup_infra_fields as $infraField) : ?>
                        <div class="mobile-preview-infra-field">
                            <label class="mobile-preview-infra-label"><?= htmlspecialchars($infraField['label']); ?></label>
                            <?php if ($infraField['type'] === 'proxydate') : ?>
                                <div class="mobile-preview-infra-date"><?= htmlspecialchars($infraField['placeholder']); ?></div>
                            <?php else : ?>
                                <div class="mobile-preview-infra-select"><?= htmlspecialchars($infraField['placeholder']); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($preview_sections)) : ?>
                <?php foreach ($preview_sections as $preview_section) :
                    $isCurrentSection = $current_section_id > 0 && (int)$preview_section['section_id'] === $current_section_id;
                    $sectionImage = !empty($preview_section['section_image']) ? $preview_section['section_image'] : '';
                ?>
                    <div class="mobile-preview-section-bar<?= $isCurrentSection ? ' is-current' : ''; ?><?= $sectionImage !== '' ? ' has-section-image' : ''; ?>">
                        <span class="mobile-preview-section-bar-title">
                            <?php if ($sectionImage !== '') : ?>
                                <img class="mobile-preview-section-bar-image" src="<?= htmlspecialchars($sectionImage); ?>" alt="">
                            <?php endif; ?>
                            <span class="mobile-preview-section-bar-name"><?= htmlspecialchars($preview_section['section_name']); ?></span>
                        </span>
                        <?php if (!empty($preview_section['is_section_na'])) : ?>
                            <span class="mobile-preview-section-na-btn"><?= htmlspecialchars($preview_section['section_na_label']); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php foreach ($preview_section['questions'] as $question) :
                        $this->load->view('form_via_form/main/new/v3/mobile_preview_question_item', ['question' => $question]);
                    endforeach; ?>

                    <?php if (!empty($preview_section['is_repeat_section'])) : ?>
                        <div class="mobile-preview-repeat-section-row">
                            <span class="mobile-preview-repeat-section-btn">
                                <i class="fa fa-plus"></i> <?= htmlspecialchars($preview_section['repeat_section_label']); ?>
                            </span>
                            <span class="mobile-preview-repeat-section-count">1</span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="mobile-preview-empty">
                    No questions to preview. Add and save questions first.
                </div>
            <?php endif; ?>
        </div>

        <div class="mobile-preview-phone-bottom">
            <?php if ($total_question_count > 4) : ?>
                <div class="mobile-preview-scroll-hint">Hover and scroll inside the phone to view all questions</div>
            <?php endif; ?>

            <?php if ($has_footer_buttons) : ?>
            <div class="mobile-preview-footer">
                <?php if (!empty($footer_buttons['show_preview'])) : ?>
                    <div class="mobile-preview-footer-btn preview"><?= htmlspecialchars($footer_buttons['preview_label']); ?></div>
                <?php endif; ?>
                <?php if (!empty($footer_buttons['show_draft'])) : ?>
                    <div class="mobile-preview-footer-btn draft"><?= htmlspecialchars($footer_buttons['draft_label']); ?></div>
                <?php endif; ?>
                <?php if (!empty($footer_buttons['show_submit'])) : ?>
                    <div class="mobile-preview-footer-btn submit"><?= htmlspecialchars($footer_buttons['submit_label']); ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
