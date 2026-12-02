<style type="text/css">
    .select2 {
        width: 100% !important;
    }

    .select2-container--open {
        z-index: 9999999
    }

    .icon-flag {
        background: lightgrey;
        padding: 5px 12px !important;
        border: 1px solid lightgrey;
        font-size: 14px;
        border-radius: 5px;
        cursor: pointer;

        /* @mitesh@24022026#NotAuditedButton - Below css line commented */
        /* margin-left: 5px; */ 
        line-height: 30px;
    }

    .question-flags-icons {
        /* margin-top: 10px;
    margin-left: 10px; */
        display: inline-flex;
        width: 100%;
    }

    .active-icon {
        background: #f00a1d;
        border: 1px solid #f00a1d;
        color: #fff;
    }

    .hide-btn {
        display: none;
    }

    .modal-body {
        max-height: calc(84vh);
        overflow-y: scroll;
        overflow-x: hidden;
    }

    /* #forNAButton{
    padding:15px;
} */

    #hidequestiondiv {
        margin-left: 0px !important;
    }

    .datepicker {
        z-index: 2000 !important;
    }

    .hidden-w-2 {
        width: 4% !important;
    }

    .edit-file {
        font-size: 22px;
        color: black;
        cursor: pointer;
        float: inline-end;
    }

    .delete-file {
        font-size: 22px;
        color: #dd9393;
        cursor: pointer;
        float: inline-end;
    }

    .upload-image {
        display: none;
        /* width: 90%;
        float: right */
    }

    .cancel-image {
        cursor: pointer;
        margin-top: 12px;
        margin-left: 10px;
        font-size: 17px;
        color: #dd9393;
    }

    .file-select-option {
        width: 80%;
    }

    .hr-design {
        border: 1px solid #f1f1f1;
        width: 90%;
    }

    .help-text {
        float: inline-end;
        color: #dd9393;
        font-style: italic;
        margin-bottom: 20px;
    }

    .max-w-100 {
        max-width: fit-content;
    }

    .answer-value-cls{
        word-wrap: break-word;
    }

    /* Submission Edit modal — presentation only */
    .submission-edit-modal .modal-content.submission-edit-modal__content {
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
    }
    .submission-edit-modal .modal-content .modal-header.submission-edit-modal__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 16px;
        min-height: 0;
        border-bottom: 1px solid #E5E7EB;
        background: #ffffff;
        box-shadow: 0 1px 0 rgba(15, 23, 42, 0.04);
    }
    .submission-edit-modal .modal-header.submission-edit-modal__header .close.submission-edit-modal__close {
        padding: 0;
        margin: 0;
        background: transparent;
        border-radius: 8px;
    }
    .submission-edit-modal .submission-edit-modal__header .modal-title {
        margin: 0;
        padding: 0;
        line-height: 1.25;
    }
    .submission-edit-modal .submission-edit-modal__title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        line-height: 1.25;
    }
    .submission-edit-modal .submission-edit-modal__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        margin: 0;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #64748B;
        font-size: 20px;
        line-height: 1;
        opacity: 1;
        float: none;
        text-shadow: none;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .submission-edit-modal .submission-edit-modal__close span {
        line-height: 1;
    }
    .submission-edit-modal .submission-edit-modal__close:hover {
        background: #F3F4F6;
        color: #111827;
    }
    .submission-edit-modal .modal-content .modal-body.submission-edit-modal__body {
        padding: 16px 20px 20px;
        max-height: calc(84vh - 120px);
        overflow-y: auto;
        overflow-x: hidden;
        background: #F8FAFC;
        border-top: none;
    }
    .submission-edit-modal .submission-edit-modal__host {
        display: block;
        width: 100%;
    }
    .submission-edit-modal .edit_view {
        --submission-edit-align-x: 16px;
    }
    .submission-edit-modal .edit_view .detail_view {
        padding: 14px var(--submission-edit-align-x);
        margin-bottom: 14px;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 10px;
    }
    .submission-edit-modal .edit_view .detail_view p {
        margin: 0 0 8px;
        font-size: 13px;
        line-height: 1.5;
        color: #374151;
    }
    .submission-edit-modal .edit_view .detail_view p:last-child {
        margin-bottom: 0;
    }
    .submission-edit-modal .edit_view .detail_view p strong {
        font-size: 10.5px;
        font-weight: 600;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-right: 4px;
    }
    .submission-edit-modal .edit_view > hr {
        display: none;
    }
    .submission-edit-modal .edit_view .help-text {
        float: none;
        display: block;
        margin: 0 0 12px;
        padding: 8px 12px;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        color: #B45309;
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        border-radius: 8px;
    }
    .submission-edit-modal .edit_view .question-ans-options > .row {
        margin-left: 0;
        margin-right: 0;
    }
    .submission-edit-modal .submission-edit-image-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px var(--submission-edit-align-x, 16px);
        margin-top: 0 !important;
        border-bottom: 1px solid #F1F5F9;
    }
    .submission-edit-modal .submission-edit-image-item.mt-3 {
        margin-top: 0 !important;
    }
    .submission-edit-modal .submission-edit-image-item:last-of-type {
        border-bottom: none;
    }
    .submission-edit-modal .submission-edit-image-item .view_uploaded_file {
        float: none !important;
        width: auto !important;
        max-width: none;
        flex: 0 0 auto;
        padding: 0;
        align-self: center;
    }
    .submission-edit-modal .submission-edit-image-item .view_uploaded_file img {
        display: block;
        width: 72px;
        height: 72px;
        object-fit: cover;
        object-position: center;
        border-radius: 8px;
        border: 1px solid #E5E7EB;
        background: #F9FAFB;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        cursor: pointer;
    }
    .submission-edit-modal .submission-edit-image-item > .col-md-8,
    .submission-edit-modal .submission-edit-image-item > .float-left.max-w-100,
    .submission-edit-modal .submission-edit-image-item > .submission-edit-image-controls {
        float: none !important;
        width: auto !important;
        flex: 1 1 auto;
        min-width: 0;
        max-width: 100%;
        margin-top: 0 !important;
        padding: 0;
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        align-self: stretch;
    }
    .submission-edit-modal .submission-edit-image-item > .col-md-8.mt-4,
    .submission-edit-modal .submission-edit-image-item > .mt-4 {
        margin-top: 0 !important;
    }
    .submission-edit-modal .submission-edit-image-item .hr-design {
        display: none;
    }
    .submission-edit-modal .submission-edit-image-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: nowrap;
        gap: 8px;
        margin-bottom: 0;
        margin-left: auto;
        flex: 0 0 auto;
        order: 2;
    }
    .submission-edit-modal .submission-edit-upload-row.upload-image {
        display: none !important;
        flex: 1 1 auto;
        min-width: 0;
        max-width: 100%;
        order: 1;
        align-items: center;
        gap: 8px;
        margin: 0;
    }
    .submission-edit-modal .submission-edit-upload-row.upload-image[style*="display: block"] {
        display: flex !important;
    }
    .submission-edit-modal .submission-edit-upload-row .file-select-option {
        flex: 1 1 auto;
        min-width: 0;
        width: auto !important;
        max-width: 100%;
        margin-top: 0 !important;
        float: none !important;
    }
    .submission-edit-modal .submission-edit-camera-btn {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        padding: 0;
        margin: 0 !important;
        border: 1px solid #C7D2FE;
        border-radius: 8px;
        background: rgba(99, 102, 241, 0.08);
        color: #4F46E5;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .submission-edit-modal .submission-edit-camera-btn:hover {
        background: rgba(99, 102, 241, 0.14);
        border-color: #A5B4FC;
        color: #4338CA;
    }
    .submission-edit-modal .submission-edit-camera-btn svg {
        display: block;
    }
    .submission-edit-modal .submission-edit-cancel-btn.cancel-image.upload-image {
        display: none !important;
        order: 3;
        flex: 0 0 auto;
        margin-left: auto !important;
        margin-top: 0 !important;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: rgba(100, 116, 139, 0.1);
        color: #64748B !important;
        font-size: 14px;
        line-height: 1;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .submission-edit-modal .submission-edit-cancel-btn.cancel-image.upload-image[style*="display: block"] {
        display: inline-flex !important;
    }
    .submission-edit-modal .submission-edit-cancel-btn.cancel-image.upload-image:hover {
        background: rgba(100, 116, 139, 0.16);
        color: #475569 !important;
    }
    .submission-edit-modal .submission-edit-image-item > .col-md-8 > [class*="cameraDiv"],
    .submission-edit-modal .submission-edit-image-item > .submission-edit-image-controls > [class*="cameraDiv"] {
        order: 10;
        flex: 0 0 100%;
        width: 100%;
        max-width: 100%;
        align-self: stretch;
    }
    .submission-edit-modal .submission-edit-camera-panel[class*="cameraDiv"] {
        flex-direction: column;
        align-items: stretch;
        margin-top: 12px;
        padding: 14px 16px;
        background: #F8FAFC;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        gap: 12px;
        box-sizing: border-box;
    }
    .submission-edit-modal .submission-edit-camera-view[class*="cameraView"] {
        width: 100% !important;
        max-width: 100%;
        padding: 0 !important;
        float: none !important;
    }
    .submission-edit-modal .submission-edit-camera-view[class*="cameraView"][style*="display: block"] {
        display: grid !important;
        grid-template-columns: 1fr auto auto;
        grid-template-rows: auto auto;
        gap: 12px;
        align-items: center;
    }
    .submission-edit-modal .submission-edit-camera-preview {
        grid-column: 1 / -1;
        grid-row: 1;
        position: relative;
        width: 100%;
        max-width: 520px;
        margin: 0 auto;
        aspect-ratio: 4 / 3;
        min-height: 180px;
        background: linear-gradient(160deg, #475569 0%, #1E293B 55%, #0F172A 100%);
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #CBD5E1;
        box-shadow: inset 0 2px 10px rgba(15, 23, 42, 0.35);
    }
    .submission-edit-modal .submission-edit-camera-preview video {
        width: 100% !important;
        height: 100% !important;
        max-width: 100%;
        object-fit: cover;
        display: block;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        background: #0F172A;
    }
    .submission-edit-modal .submission-edit-camera-view > .submission-edit-camera-capture-btn,
    .submission-edit-modal .submission-edit-camera-view > .btn.btn-primary {
        grid-column: 2;
        grid-row: 2;
        justify-self: end;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 0 16px !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 8px !important;
        background: #5570F1 !important;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        box-shadow: 0 1px 3px rgba(85, 112, 241, 0.35);
        transition: background 0.15s ease, box-shadow 0.15s ease;
    }
    .submission-edit-modal .submission-edit-camera-view > .submission-edit-camera-capture-btn:hover,
    .submission-edit-modal .submission-edit-camera-view > .btn.btn-primary:hover {
        background: #4461E8 !important;
        box-shadow: 0 2px 6px rgba(85, 112, 241, 0.4);
    }
    .submission-edit-modal .submission-edit-camera-view > .submission-edit-camera-close-btn,
    .submission-edit-modal .submission-edit-camera-view > .btn.btn-danger {
        grid-column: 3;
        grid-row: 2;
        justify-self: end;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 0 16px !important;
        margin: 0 !important;
        border: 1px solid #E5E7EB !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        color: #64748B !important;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        box-shadow: none;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .submission-edit-modal .submission-edit-camera-view > .submission-edit-camera-close-btn:hover,
    .submission-edit-modal .submission-edit-camera-view > .btn.btn-danger:hover {
        background: #F8FAFC !important;
        border-color: #CBD5E1 !important;
        color: #475569 !important;
    }
    .submission-edit-modal .submission-edit-camera-view .submission-edit-camera-btn-label {
        display: inline;
    }
    .submission-edit-modal .submission-edit-camera-view .fa {
        font-size: 14px;
        line-height: 1;
    }
    .submission-edit-modal .submission-edit-camera-canvas-view[class*="canvasView"] {
        width: 100% !important;
        max-width: 100%;
        padding: 0 !important;
        float: none !important;
    }
    .submission-edit-modal .submission-edit-camera-canvas-view [class*="cameraImagePreview"] {
        display: flex !important;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 4px;
    }
    .submission-edit-modal .submission-edit-camera-canvas-view [class*="cameraImagePreview"] img {
        border-radius: 8px;
        border: 1px solid #E5E7EB !important;
        padding: 0 !important;
    }
    .submission-edit-modal .edit_view .question-ans-options .help-text {
        margin-left: var(--submission-edit-align-x, 16px);
        margin-right: var(--submission-edit-align-x, 16px);
    }
    .submission-edit-modal .edit-file,
    .submission-edit-modal .delete-file {
        float: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        margin: 0 !important;
        padding: 0;
        border-radius: 8px;
        font-size: 14px;
        line-height: 1;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .submission-edit-modal .edit-file {
        color: #4F46E5 !important;
        background: rgba(99, 102, 241, 0.08);
    }
    .submission-edit-modal .edit-file:hover {
        background: rgba(99, 102, 241, 0.14);
        color: #4338CA !important;
    }
    .submission-edit-modal .delete-file {
        color: #DC2626 !important;
        background: rgba(220, 38, 38, 0.08);
    }
    .submission-edit-modal .delete-file:hover {
        background: rgba(220, 38, 38, 0.12);
        color: #B91C1C !important;
    }
    .submission-edit-modal .cancel-image {
        float: none !important;
    }
    .submission-edit-modal .submission-edit-upload-row .file-select-option {
        border-radius: 8px;
        border-color: #D1D5DB;
        font-size: 13px;
    }
    .submission-edit-modal .submission-edit-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #E9EAEC;
    }
    .submission-edit-modal .submission-edit-form-actions .btn {
        float: none !important;
        margin: 0 !important;
        min-height: 36px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        box-shadow: none;
    }
    .submission-edit-modal .submission-edit-form-actions .btn-primary {
        background: #1E40AF;
        border-color: #1E40AF;
    }
    .submission-edit-modal .submission-edit-form-actions .btn-primary:hover {
        background: #1D4ED8;
        border-color: #1D4ED8;
    }
    .submission-edit-modal .submission-edit-form-actions .btn-danger {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        color: #374151;
    }
    .submission-edit-modal .submission-edit-form-actions .btn-danger:hover {
        background: #F9FAFB;
        border-color: #D1D5DB;
        color: #111827;
    }
    .submission-edit-modal .question-ans-options {
        display: block;
        width: 100%;
    }
    .submission-edit-modal .question-ans-options label {
        display: block;
        margin-bottom: 8px;
        font-size: 11px;
        font-weight: 600;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .submission-edit-modal label.error,
    .submission-edit-modal .question-ans-options label.error,
    .submission-edit-modal #showErrMsg.error {
        font-weight: 400;
        font-size: 12px;
        text-transform: none;
        letter-spacing: normal;
        color: #DC2626;
        margin-top: 4px;
        margin-bottom: 0;
    }
    .submission-edit-modal .question-ans-options .form-control {
        border-radius: 8px;
        border-color: #D1D5DB;
        font-size: 13px;
    }
    .submission-edit-modal .question-ans-options select.form-control,
    .submission-edit-modal .submission-edit-hidden-q select.form-control {
        height: 38px;
        min-height: 38px;
        padding: 0 36px 0 12px;
        line-height: 38px;
        box-sizing: border-box;
    }
    .submission-edit-modal .submission-edit-new-answer {
        padding: 14px 16px;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 10px;
        margin-bottom: 14px;
    }
    .submission-edit-modal .submission-edit-field-label {
        display: block;
        margin: 0 0 10px;
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .submission-edit-modal .req-star {
        color: #DC2626;
        margin-left: 2px;
        font-weight: 700;
    }
    .submission-edit-modal .answer-attachment-preview-wrap {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .submission-edit-modal .delete-saved-attachment-icon {
        cursor: pointer;
        font-size: 14px;
        font-weight: 700;
        color: #fff !important;
        border-radius: 50%;
        background-color: #ff5268;
        height: 22px;
        width: 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: none;
        line-height: 1;
        vertical-align: middle;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
    }
    .submission-edit-modal .delete-saved-attachment-icon:hover {
        background-color: #e03b54;
    }
    /* NA / RNC / NC / Not Audited — Submission Edit modal only */
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        width: auto;
        margin: 10px 0 0;
    }
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons .icon-flag {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-height: 32px;
        padding: 6px 16px !important;
        margin: 0 !important;
        font-size: 12px !important;
        font-weight: 600;
        line-height: 1.2 !important;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-radius: 8px;
        border: 1px solid #CBD5E1;
        background: #FFFFFF;
        color: #475569;
        cursor: pointer;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        user-select: none;
    }
    /* Respect server-side flag visibility (inline display:none must win over inline-flex above) */
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons .icon-flag[style*="display: none"],
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons .icon-flag[style*="display:none"] {
        display: none !important;
    }
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons .icon-flag:hover {
        background: #F8FAFC;
        border-color: #94A3B8;
        color: #334155;
    }
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons .icon-flag.active-icon {
        background: #4F46E5;
        border-color: #4F46E5;
        color: #FFFFFF;
        box-shadow: 0 1px 3px rgba(79, 70, 229, 0.35);
    }
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons .icon-flag.active-icon:hover {
        background: #4338CA;
        border-color: #4338CA;
        color: #FFFFFF;
    }
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons .icon-flag.ncmarked.active-icon {
        background: #DC2626;
        border-color: #DC2626;
        box-shadow: 0 1px 3px rgba(220, 38, 38, 0.3);
    }
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons .icon-flag.ncmarked.active-icon:hover {
        background: #B91C1C;
        border-color: #B91C1C;
    }
    .submission-edit-modal .submission-edit-new-answer .question-flags-icons + br {
        display: none;
    }
    .submission-edit-modal .submission-edit-new-answer #workflow_data_post,
    .submission-edit-modal .submission-edit-new-answer #workflow_data_div[style*="display: none"],
    .submission-edit-modal .submission-edit-new-answer .responsbility-div-workflow[style*="display: none"],
    .submission-edit-modal .submission-edit-new-answer .department-div-normal[style*="display: none"],
    .submission-edit-modal .submission-edit-new-answer .responsbility-div-normal[style*="display: none"] {
        margin: 0;
        padding: 0;
    }
    .submission-edit-modal .submission-edit-hidden-list {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }
    .submission-edit-modal .submission-edit-hidden-list > hr {
        display: none;
    }
    .submission-edit-modal .hide-questions-div {
        padding: 0;
        border: none;
        background: transparent;
    }
    .submission-edit-modal .hide-questions-div > hr {
        display: none !important;
    }
    .submission-edit-modal .submission-edit-hidden-q {
        margin-top: 14px;
        padding: 14px 16px;
        background: #F8FAFC;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
    }
    .submission-edit-modal .submission-edit-hidden-q:first-child {
        margin-top: 0;
    }
    .submission-edit-modal .submission-edit-hidden-q__label {
        display: block;
        margin: 0 0 10px;
        width: 100%;
        text-align: left !important;
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1.4;
    }
    .submission-edit-modal .submission-edit-hidden-q__label strong {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
        text-transform: inherit;
        letter-spacing: inherit;
    }
    .submission-edit-modal .submission-edit-hidden-q__field {
        margin-left: 0 !important;
        padding: 0;
    }
    .submission-edit-modal [class*="answer-div-"].submission-edit-hidden-q__children {
        display: none;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        min-height: 0 !important;
    }
    .submission-edit-modal [class*="answer-div-"].submission-edit-hidden-q__children.is-populated,
    .submission-edit-modal [class*="answer-div-"].submission-edit-hidden-q__children:has(.submission-edit-hidden-q, .hide-questions-div) {
        display: block;
        margin-top: 12px !important;
        padding: 12px 14px 12px 16px !important;
        background: #ffffff !important;
        border: 1px solid #E5E7EB !important;
        border-left: 3px solid #C7D2FE !important;
        border-radius: 0 8px 8px 0 !important;
    }
    .submission-edit-modal .submission-edit-hidden-q__children hr,
    .submission-edit-modal .submission-edit-hidden-q__children > hr,
    .submission-edit-modal .submission-edit-hidden-q__children .hide-questions-div > hr {
        display: none !important;
        margin: 0 !important;
        padding: 0 !important;
        height: 0 !important;
        border: none !important;
        overflow: hidden;
    }
    .submission-edit-modal .submission-edit-hidden-q__children .submission-edit-hidden-q {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #F1F5F9;
        background: #FAFBFC;
    }
    .submission-edit-modal .submission-edit-hidden-q__children .submission-edit-hidden-q:first-child {
        margin-top: 0;
        padding-top: 0;
        border-top: none;
        background: #ffffff;
    }
    .submission-edit-modal .submission-edit-hidden-q .hidden_question_error {
        margin-top: 6px;
        font-size: 12px;
        color: #DC2626;
    }
    .submission-edit-modal .submission-edit-hidden-q [class*="remark-div-"] {
        margin-top: 10px !important;
    }
    .submission-edit-modal .submission-edit-hidden-q [class*="remark-div-"] .form-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .submission-edit-modal .submission-edit-hidden-q .RadioDiv {
        margin-bottom: 6px;
    }
    .submission-edit-modal .submission-edit-hidden-q .RadioDiv label {
        font-size: 13px;
        font-weight: 400;
        color: #374151;
        text-transform: none;
        letter-spacing: normal;
    }
    .submission-edit-modal .select2-container--default .select2-selection--single {
        display: flex !important;
        align-items: center !important;
        border: 1px solid #D1D5DB !important;
        border-radius: 8px !important;
        min-height: 38px !important;
        height: 38px !important;
        box-sizing: border-box;
        line-height: normal !important;
        position: relative !important;
    }
    .submission-edit-modal .select2-container--default .select2-selection--single .select2-selection__rendered {
        flex: 1 1 auto;
        min-width: 0;
        line-height: 1.35 !important;
        font-size: 13px !important;
        color: #111827 !important;
        padding: 0 36px 0 12px !important;
        margin: 0 !important;
    }
    .submission-edit-modal .select2-container--default .select2-selection--single .select2-selection__arrow {
        position: absolute !important;
        top: 0 !important;
        bottom: 0 !important;
        right: 10px !important;
        left: auto !important;
        height: auto !important;
        width: 1.9rem !important;
        margin: 0 !important;
        transform: none !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .submission-edit-modal .select2-container--default .select2-selection--single .select2-selection__arrow::before {
        position: static !important;
        top: auto !important;
        left: auto !important;
        transform: none !important;
        line-height: 1 !important;
        display: block !important;
        margin: 0 !important;
    }
    .submission-edit-modal .select2-container--default .select2-selection--single .select2-selection__arrow b {
        display: none !important;
        margin: 0 !important;
    }
    .submission-edit-modal .select2-container--default.select2-container--focus .select2-selection--single,
    .submission-edit-modal .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #818CF8 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
    }
    .submission-edit-modal .select2-container {
        width: 100% !important;
        vertical-align: middle;
    }
    .submission-edit-modal .select2-dropdown {
        z-index: 10050 !important;
    }
    .submission-edit-modal .select2-search__field {
        pointer-events: auto !important;
        width: 100% !important;
    }

</style>
<?php
//@mitesh@24022026#NotAuditedButton
$mainFormFields = isset($audit_data->main_form_fields)?$audit_data->main_form_fields:false;

if (!function_exists('editAuditMatchedOptionId')) {
    function editAuditMatchedOptionId($fieldOptions, $savedOptionId)
    {
        $savedOptionId = trim((string) $savedOptionId);
        if ($savedOptionId === '' || $savedOptionId === '0' || !is_array($fieldOptions)) {
            return '';
        }
        $savedIds = array_map('trim', explode(',', $savedOptionId));
        foreach ($fieldOptions as $option) {
            if (!is_object($option)) {
                continue;
            }
            $optionId = isset($option->fvf_main_field_option_id) ? (string) $option->fvf_main_field_option_id : '';
            if ($optionId !== '' && in_array($optionId, $savedIds, true)) {
                return $optionId;
            }
        }
        return '';
    }
}

if (!function_exists('editAuditOptionLabel')) {
    function editAuditOptionLabel($optionMeta, $optionName, $index)
    {
        if (is_array($optionMeta) && isset($optionMeta['label']) && $optionMeta['label'] !== '') {
            return $optionMeta['label'];
        }
        return (string) $optionName . str_repeat("\xE2\x80\x8B", (int) $index);
    }
}

if (!function_exists('editAuditSelectOptionMeta')) {
    function editAuditSelectOptionMeta($fieldOptions, $auditData)
    {
        if (is_object($fieldOptions)) {
            $fieldOptions = (array) $fieldOptions;
        }
        if (!is_array($fieldOptions)) {
            return array();
        }
        $savedOptionId = isset($auditData->fvf_main_field_option_id) ? $auditData->fvf_main_field_option_id : '';
        $matchedId = editAuditMatchedOptionId($fieldOptions, $savedOptionId);
        $savedAnswer = isset($auditData->answer) ? (string) $auditData->answer : '';
        $nameMatched = false;
        $meta = array();
        foreach ($fieldOptions as $index => $option) {
            $optionId = (is_object($option) && isset($option->fvf_main_field_option_id)) ? (string) $option->fvf_main_field_option_id : '';
            $optionName = (is_object($option) && isset($option->fvf_main_field_option_name)) ? (string) $option->fvf_main_field_option_name : '';
            $selected = '';
            if ($matchedId !== '') {
                $selected = ($optionId === $matchedId) ? 'selected' : '';
            } elseif (!$nameMatched && $optionName === $savedAnswer) {
                $selected = 'selected';
                $nameMatched = true;
            }
            $meta[$index] = array(
                'value' => $optionId !== '' ? $optionId : $optionName,
                'answer_name' => $optionName,
                'label' => $optionName . str_repeat("\xE2\x80\x8B", (int) $index),
                'selected' => $selected,
            );
        }
        return $meta;
    }
}
?>
<div class="edit_view">
    <div class="detail_view">
        <p><strong>Question : </strong><?= $audit_data->fvf_main_field_name; ?></p>
        <?php if ($audit_data->fvf_main_field_type != "no_answer_type" && $audit_data->fvf_main_field_type != "MultipleImage" && $audit_data->fvf_main_field_type != "Attachment") { ?>
            <p><strong>Answer : </strong>
                <span class="answer-value-cls"><?= $audit_data->answer; ?></span> <!--@kiran@28052025-answer-value-cls -->
            </p>
        <?php } ?>
        <?php if ($audit_data->fvf_main_field_type == 'Material') : ?>
            <p><strong>Material value : </strong><?= $audit_data->answer_material_value; ?></p>
        <?php endif; ?>
    </div>
    <hr>
    <form id="submitQuestionForm" method="post"
        action="<?= site_url(); ?>admin/web/formviaform/webaudit/mainform/audit-edit-store">

        <input type="hidden" name="fvf_main_field_type" value="<?= $audit_data->fvf_main_field_type ?>">
        <input type="hidden" name="hidden_fvf_main_field_id" value="<?= $audit_data->fvf_main_field_id ?>">
        <input type="hidden" name="fvf_main_form_id" value="<?= $form_id; ?>"> <!--@shraddha@23052024- pass form-id with input field-->
        <input type="hidden" name="fvf_main_audit_id" value="<?= $audit_data->fvf_main_audit_id; ?>"> <!--@shraddha@23052024- pass Audit_id with input field-->
        <input type="hidden" name="fvf_section_id" value="<?= $fvf_section_id; ?>"> <!--@shraddha@23052024- pass section-id with input field-->
        <input type="hidden" name="fvf_main_ans_id" value="<?= $audit_data->fvf_main_ans_id; ?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <input type="hidden" name="answer_image" value="<?= $audit_data->answer_image; ?>">
        <input type="hidden" name="date" id="date_id" value="<?= $audit_data->created_at; ?>">
        <input type="hidden" name="fvf_main_field_option_id" id='fvf_main_field_option_id'
            value="<?= $audit_data->fvf_main_field_option_id; ?>">
        <input type="hidden" name="fvf_main_field_jsonobject" id='fvf_main_field_jsonobject'
            value="<?= $audit_data->fvf_main_field_option_id; ?>">
        <input type="hidden" name="fvf_main_field_option_value" id='fvf_main_field_option_value'
            value="<?= $audit_data->answer_option_value; ?>">
        <div id='forNAButton'>
            <div class="submission-edit-new-answer question-ans-options">
                <?php if ($audit_data->fvf_main_field_type != "no_answer_type" && $audit_data->fvf_main_field_type != "MultipleImage" && $audit_data->fvf_main_field_type != "Attachment") { ?>
                    <label class="submission-edit-field-label">New Answer</label>
                    <?php 
                    if ($audit_data->fvf_main_field_type == "Time") { ?>
                    <a title="Refresh Time" data-type="time" class="refreshIcon"  rel="<?= $audit_data->fvf_main_field_id; ?>" data-section="<?= $fvf_section_id?>" data-question="<?= $uniqueQuestionCount;?>" style="margin-right: 10px;">
                        <img src="<?= base_url('assets/image_used/clock-outline-blue.svg'); ?>" style="width: 25px; height: 25px;">
                    </a>
                    <?php 
                    }
                    else if ($audit_data->fvf_main_field_type == "DateTime") {
                    ?>
                    <a title="Refresh Date Time" data-type="datetime" class="refreshIcon"  rel="<?= $audit_data->fvf_main_field_id; ?>" data-section="<?= $fvf_section_id?>" data-question="<?= $uniqueQuestionCount;?>" style="margin-right: 10px;">
                        <img src="<?= base_url('assets/image_used/clock-outline-blue.svg'); ?>" style="width: 25px; height: 25px;">
                    </a>
                    <?php
                    }
                    else if ($audit_data->fvf_main_field_type == "Date") {
                    ?>
                    <a title="Refresh Date" data-type="date" class="refreshIcon"  rel="<?= $audit_data->fvf_main_field_id; ?>" data-section="<?= $fvf_section_id?>" data-question="<?= $uniqueQuestionCount;?>" style="margin-right: 10px;">
                        <img src="<?= base_url('assets/image_used/clock-outline-blue.svg'); ?>" style="width: 25px; height: 25px;">
                    </a>
                    <?php
                    }
                    ?>
                <?php } ?>
                <?php if ($audit_data->fvf_main_field_type == "Textbox") {
                    $type_settings = $audit_data->type_settings;
                    if ($type_settings == 1) {
                        $convertFunction = ''; // Default 1 as type
                    }
                    if ($type_settings == 2) {
                        $convertFunction = 'toUpperCase';
                    } else if ($type_settings == 3) {
                        $convertFunction = 'toLowerCase';
                    } else if ($type_settings == 4) {
                        $convertFunction = 'toTitleCase';
                    }
                ?>
                    <!-- #@mitesh@30052025#EditAuditNcButton - on input ncCheck() function added -->
                    <textarea name="answer" id="Textbox" class="form-control"
                        oninput="ncCheck(this,true);autoResize(this); <?= $convertFunction ? "convertText(this, '{$convertFunction}');" : "" ?>"
                        onfocus="autoResize(this)" type-setting="<?= $audit_data->type_settings ?>"
                        required><?php echo $audit_data->answer; ?></textarea>

                    <script>
                        function convertText(textarea, conversionType) {
                            let text = textarea.value;
                            let convertedText;
                            switch (conversionType) {
                                case 'toLowerCase':
                                    convertedText = text.toLowerCase();
                                    break;
                                case 'toUpperCase':
                                    convertedText = text.toUpperCase();
                                    break;
                                case 'toTitleCase':
                                    convertedText = text.replace(/\w\S*/g, function(txt) {
                                        return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
                                    });
                                    break;
                                default:
                                    convertedText = text;
                            }
                            textarea.value = convertedText;
                        }
                    </script>
                <?php } ?>
                <?php if ($audit_data->fvf_main_field_type == "Number") { ?>
                    <!-- <input type="number" name="answer" value="<?php echo $audit_data->answer; ?>" class="form-control" step="any" required onkeyup="return checkNCworkflow(<?= $audit_data->fvf_main_field_id; ?>)"> -->
                    
                    <!-- @mitesh@25042025#is_outrange_nc_enabled = is_outrange_nc_enabled attribute added, id added, is_remark_outrange added  -->
                    <input type="text" inputmode="decimal" autocomplete="off" name="answer" value="<?= htmlspecialchars((string) $audit_data->answer, ENT_QUOTES, 'UTF-8'); ?>" class="form-control"
                        required
                        id="numberidv_<?= $audit_data->fvf_main_field_id; ?>"
                        is_outrange_nc_enabled="<?= $audit_data->is_outrange_nc_enabled ?>"
                        is_remark_outrange="<?= $audit_data->is_remark_outrange ?>"
                        onkeyup="return changeNumberAns(this,{is_number_range:<?= $audit_data->is_number_range; ?>,number_min_range:<?= $audit_data->number_min_range; ?>,number_max_range:<?= $audit_data->number_max_range; ?>,question_id:<?= $audit_data->fvf_main_field_id; ?>,is_targetdate_required:<?= $audit_data->is_targetdate_required; ?>})"
                        >
                <?php } ?>

                <?php
                if ($audit_data->fvf_main_field_type == "MultipleImage") {
                    #@mitesh@17022025-#editMultipleImage
                    //$imageValues = explode(",", $audit_data->answer);
                    // echo "<pre>";
                    // print_r($audit_data);
                    // echo "</pre>";
                    $maxImage = $audit_data->multi_imageupload_limit;
                    $isMultiImageMandatory = $audit_data->is_multiimage_mandatory_required;
                    $imageUrl = explode(",", $audit_data->answer_multiple_image_url);
                    $maxUploadLimit = $audit_data->multi_imageupload_limit;
                    if (count($imageUrl) != $maxUploadLimit) {
                        for ($k = 0; $k < $maxUploadLimit; $k++) {
                            if (!isset($imageUrl[$k])) {
                                $imageUrl[$k] = "";
                            }
                        }
                    }
                ?>
                    <div class="row">
                        <div class="col-md-12">
                            <?php
                            if ($isMultiImageMandatory == 1) {
                                echo "<p class='help-text'>* All the images are mandatory</p>";
                            }
                            ?>
                        </div>
                        <input type="hidden" class="maxImage" value="<?= $maxImage ?>">
                        <input type="hidden" class="isMultiImageMandatory" value="<?= $isMultiImageMandatory ?>">
                        <input type="hidden" name="answer" value="<?php echo $audit_data->answer; ?>">
                        <?php
                        $i = 1;
                        foreach ($imageUrl as $image) {
                        ?>
                            <div class="col-md-12 mt-3 submission-edit-image-item">
                                <div class="col-md-4 float-left view_uploaded_file">
                                    <img
                                        src="<?= $image ? $image : site_url('assets/app/media/img/no_image1.png') ?>"
                                        alt="<?= $image ? 'Image' : 'No Image Attached' ?>"
                                        width="100"
                                        id="imagepreview<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>"
                                        title="Click here to preview"
                                        onclick="showDetails(this.src)"
                                        style="cursor:pointer;">
                                </div>
                                <div class="col-md-8 mt-4 float-left max-w-100 submission-edit-image-controls">
                                    <div class="submission-edit-image-actions">
                                    <?php
                                    if ($isMultiImageMandatory == 0) {
                                    ?>
                                        <i class="fa fa-trash color-red delete-file ml-2 <?= !$image ? 'hide-btn' : '' ?>" data-field-type="<?= $audit_data->fvf_main_field_type ?>" title="Delete Attachment"></i>
                                    <?php
                                    }
                                    ?>
                                    <i class="fa fa-edit edit-file multi_image" title="Edit Image"></i>
                                    </div>
                                    <div class="submission-edit-upload-row upload-image">
                                    <input
                                        accept="image/*"
                                        type="file"
                                        name="answer_image"
                                        id="answer_file<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>"
                                        data-current-img="<?= basename($image); ?>"
                                        class="form-control float-left file-select-option current-img-<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>"
                                        onchange="readImageUploadQues(this,'<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>','MultipleImage','imagepreview<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>');"
                                        <?= $audit_data->image_attachment_mandatory ? "required" : ""; ?>>
                                    <button type="button" class="submission-edit-camera-btn cursor-pointer"
                                        onclick="fnStartCamera(this,'<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>')"
                                        title="Take photo">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                            <circle cx="12" cy="13" r="4"/>
                                        </svg>
                                    </button>
                                    </div>
                                    <button type="button" class="submission-edit-cancel-btn upload-image cancel-image" title="Cancel" aria-label="Cancel">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </button>

                                    <div class="cameraDiv<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?> col-md-12 p-0 submission-edit-camera-panel" style="display:none;">
                                        <!-- Add field id to hide only camera #vipin@12may2023 -->
                                        <div class="cameraView<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?> col-md-12 pl-0 submission-edit-camera-view">
                                            <div class="submission-edit-camera-preview">
                                                <video id="video<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>" autoplay playsinline muted></video>
                                            </div>
                                            <button type="button" class="btn btn-primary submission-edit-camera-capture-btn current-img-<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>"
                                                data-current-img="<?= basename($image); ?>"
                                                onclick="fnCapureImage(this,'<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>','MultipleImage')"
                                                accesskey="a" title="Capture">
                                                <i class="fa fa-camera" aria-hidden="true"></i>
                                                <span class="submission-edit-camera-btn-label">Capture</span>
                                            </button>
                                            <button type="button" class="btn btn-danger submission-edit-camera-close-btn"
                                                onclick="closeCamera(this,'<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>')" title="Close camera">
                                                <i class="fa fa-times" aria-hidden="true"></i>
                                                <span class="submission-edit-camera-btn-label">Cancel</span>
                                            </button>
                                            <!-- <button type="button" class="btn btn-primary" onclick="fnUploadCapturedImages(this,'<?= $audit_data->fvf_main_ans_id; ?>')">Upload All</button> -->
                                        </div>
                                        <div class="canvasView<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?> col-md-12 submission-edit-camera-canvas-view">
                                            <canvas id="capture<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>" width="500" height="300"
                                                style="display: none;"></canvas>
                                            <div class="cameraImagePreview<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>"
                                                style="flex-wrap: wrap;display: inline-flex;"></div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <hr class="hr-design">
                        <?php
                            $i++;
                        }
                        ?>
                    </div>
                <?php
                }
                ?>

                <?php
                if ($audit_data->fvf_main_field_type == "Attachment") {
                    // echo "<pre>";
                    // print_r($audit_data);
                    // echo "</pre>";
                    #@mitesh@25022025#MultipleAttachment
                    $imageUrl = explode(",", $audit_data->answer_attachment_url);
                    $maxAttachment = $audit_data->attachment_upload_limit;
                    $isAttachmentMandatory = $audit_data->is_attachment_mandatory_required;

                    // echo "<pre>";
                    // echo "Max Attachment = " . $maxAttachment;
                    // echo "<br>";
                    // echo "Is Attachment Mandatory = " . $isAttachmentMandatory;
                    // echo "</pre>";
                    if (count($imageUrl) != $maxAttachment) {
                        for ($k = 0; $k < $maxAttachment; $k++) {
                            if (!isset($imageUrl[$k])) {
                                $imageUrl[$k] = "";
                            }
                        }
                    }
                ?>
                    <div class="row">
                        <div class="col-md-12">
                            <?php
                            if ($isAttachmentMandatory == 1) {
                                echo "<p class='help-text'>* All the attachment are mandatory</p>";
                            }
                            ?>
                        </div>
                        <input type="hidden" class="maxAttachment" value="<?= $maxAttachment ?>">
                        <input type="hidden" class="isAttachmentMandatory" value="<?= $isAttachmentMandatory ?>">
                        <input type="hidden" name="answer" value="<?php echo $audit_data->answer; ?>">
                        <?php
                        $i = 1;
                        foreach ($imageUrl as $image) {
                        ?>
                            <div class="col-md-12 mt-3 submission-edit-image-item">
                                <div class="col-md-4 float-left view_uploaded_file">
                                    <?php
                                    if ($image) {
                                    ?>
                                        <a href="<?= $image ?>" target="_blank" rel="noopener noreferrer" id="attachment_preview<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>">View Attachment</a>
                                    <?php
                                    } else {
                                    ?>
                                        No Attachment
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="col-md-8 float-left submission-edit-image-controls">
                                    <div class="submission-edit-image-actions">
                                    <?php
                                    if ($isAttachmentMandatory == 0) {
                                    ?>
                                        <i class="fa fa-trash color-red delete-file ml-2 <?= !$image ? 'hide-btn' : '' ?>" data-field-type="<?= $audit_data->fvf_main_field_type ?>" title="Delete Attachment"></i>
                                    <?php
                                    }
                                    ?>
                                    <i class="fa fa-edit edit-file" title="Edit Attachment"></i>
                                    </div>
                                    <div class="submission-edit-upload-row upload-image">
                                    <input
                                        type="file"
                                        name="answer_image"
                                        id="answer_file<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>"
                                        data-current-img="<?= basename($image); ?>"
                                        class="form-control float-left file-select-option current-img-<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>"
                                        onchange="readImageUploadQues(this,'<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>','Attachment','imagepreview<?= $audit_data->fvf_main_ans_id; ?>_<?= $i ?>');"
                                        <?= $audit_data->image_attachment_mandatory ? "required" : ""; ?>>
                                    </div>
                                    <button type="button" class="submission-edit-cancel-btn upload-image cancel-image" title="Cancel" aria-label="Cancel">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </button>
                                </div>

                            </div>
                            <hr class="hr-design">
                        <?php
                            $i++;
                        }
                        ?>
                    </div>
                <?php
                }
                ?>

                <!-- @Maulik @25Apr2024 add filter to date selection based on past_days and future_days value -->
                <?php if ($audit_data->fvf_main_field_type == "Date") {
                    $pastDays = $audit_data->past_days;
                    $futureDays = $audit_data->future_days;

                    $currentDate = date('Y-m-d');
                    if ($pastDays == 0 && $futureDays == 0) {
                        $minDate = "";
                        $maxDate = "";
                    } else if ($pastDays == 1 && $futureDays == 1) {
                        $minDate = $currentDate;
                        // $maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
                        $maxDate = $currentDate;
                    } else if ($pastDays == 0) {
                        $minDate = "";
                        $maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
                    } else if ($futureDays == 0) {
                        $minDate = date('Y-m-d', strtotime("-" . min($pastDays, ($pastDays - 1)) . "days"));
                        $maxDate = "";
                    } else {
                        $minDate = date('Y-m-d', strtotime("-" . min($pastDays, ($pastDays - 1)) . "days"));
                        $maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
                    }
                ?>
                    <!-- //@mitesh@23042025#DateAndSliderInAuditEdit -->
                    <input type="text" 
                        class="form-control m_datetimepicker_date"
                        id="dateId<?= $value->fvf_main_field_id; ?>" 
                        name="answer"
                        data-start-date="<?= $minDate ?>" 
                        data-end-date="<?= $maxDate ?>"
                        value="<?= $audit_data->answer; ?>" class="form-control" 
                        required 
                        placeholder="yyyy-mm-dd"
                        readonly
                        >
                <?php } ?>

                <?php 
                    if ($audit_data->fvf_main_field_type == "DateTime") { 
                        //@kiran@02032026#secondsselectionhide // Change format from HH:MM:SS to HH:MM
                        if($audit_data->answer){
                            $audit_data->answer = date('Y-m-d H:i', strtotime($audit_data->answer));
                        }
                        //end@kiran
                ?>
                    <input type="text" name="answer" id="dateTimeQues" value="<?php echo $audit_data->answer; ?>"
                        class="form-control m_datetimepicker_datetime dateTimeQues" required readonly>
                <?php } ?>

                <?php if ($audit_data->fvf_main_field_type == "Time") { ?>
                    <input type="text" name="answer" value="<?php echo $audit_data->answer; ?>"
                        class="form-control m_datetimepicker_time" data-future-time-allowed="<?= $audit_data->is_future_time; ?>" required readonly>
                <?php } ?>

                <?php if ($audit_data->fvf_main_field_type == "Dropdown") {
                    $editOptionMeta = editAuditSelectOptionMeta($audit_data->field_options, $audit_data);
                ?>
                    <select
                        class="form-control DynamicSelect dropdownTypeAnswers edit-option-select"
                        data-section-id="<?= $fvf_section_id; ?>"
                        name="answer"
                        required
                        id="dropdownAnswerType"
                        data-id="dropdownAnswerType<?= $audit_data->fvf_main_field_id; ?>"
                        onchange="return changeDropdown(this,<?= $audit_data->fvf_main_field_id; ?>)">
                        <!-- <select class="form-control DynamicSelect" name="answer" required id="dropdownAnswerType" onchange="return checkNCworkflow(<?= $audit_data->fvf_main_field_id; ?>)"> -->
                        <option value="">--- Select Value ---</option>
                        <?php
                        foreach ($audit_data->field_options as $key_op => $value_op) {
                            $optionMeta = isset($editOptionMeta[$key_op]) ? $editOptionMeta[$key_op] : array('value' => $value_op->fvf_main_field_option_name, 'answer_name' => $value_op->fvf_main_field_option_name, 'selected' => '');
                        ?>
                            <option
                                data-is-parent-question="<?= $value_op->is_parent_question ?>"
                                data-optionid='<?= $value_op->fvf_main_field_option_id ?>'
                                value="<?= htmlspecialchars($optionMeta['value'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['answer_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-remark-required="<?= isset($value_op->is_option_remark_required) ? (int) $value_op->is_option_remark_required : 0; ?>"
                                data-attachment-required="<?= isset($value_op->is_option_attachment_required) ? (int) $value_op->is_option_attachment_required : 0; //@mitesh@11082026#AttachmentAtOptionLevel ?>"
                                jsonobject='<?= json_encode($value_op); ?>'
                                rel="<?= $value_op->is_notok_flag; ?>"
                                data-color-flag="<?= $value_op->is_color_flag; ?>"
                                data-enable-color="<?= $value_op->enable_color_code_flag; ?>"
                                optionid="<?= $value_op->fvf_main_field_option_id; ?>"
                                <?= $optionMeta['selected'] ?>>
                                <?= htmlspecialchars(editAuditOptionLabel($optionMeta, $value_op->fvf_main_field_option_name, $key_op), ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                <?php
                }
                ?>

                <?php if ($audit_data->fvf_main_field_type == "Resource") {
                    $editOptionMeta = editAuditSelectOptionMeta($audit_data->field_options, $audit_data);
                ?>
                    <div id="questiondiv_<?= $audit_data->fvf_main_ans_id ?>">
                        <select class="form-control DynamicSelect edit-option-select" id="questiondivSelectResource" name="answer"
                            onchange="getOptionId(this,'selected','idname')" required>
                            <option value="">--- Select Resource ---</option>
                            <?php
                            foreach ($audit_data->field_options as $key_op => $value_op) {
                                $optionMeta = isset($editOptionMeta[$key_op]) ? $editOptionMeta[$key_op] : array('value' => $value_op->fvf_main_field_option_name, 'answer_name' => $value_op->fvf_main_field_option_name, 'selected' => '');
                            ?>
                                <option value="<?= htmlspecialchars($optionMeta['value'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-answer-name="<?= htmlspecialchars($optionMeta['answer_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    <?= $optionMeta['selected'] ?>
                                    idname="<?= $value_op->fvf_main_field_option_id; ?>">
                                    <?= htmlspecialchars(editAuditOptionLabel($optionMeta, $value_op->fvf_main_field_option_name, $key_op), ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                <?php } ?>

                <?php if ($audit_data->fvf_main_field_type == "User") {
                    $editOptionMeta = editAuditSelectOptionMeta($audit_data->field_options, $audit_data);
                ?>
                    <select class="form-control DynamicSelect edit-option-select" name="answer"
                        onchange="getOptionId(this,'selected','idname')" required>
                        <option value="">--- Select Resource ---</option>
                        <?php
                        foreach ($audit_data->field_options as $key_op => $value_op) {
                            $optionMeta = isset($editOptionMeta[$key_op]) ? $editOptionMeta[$key_op] : array('value' => $value_op->fvf_main_field_option_name, 'answer_name' => $value_op->fvf_main_field_option_name, 'selected' => '');
                        ?>
                            <option value="<?= htmlspecialchars($optionMeta['value'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['answer_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                <?= $optionMeta['selected'] ?>
                                idname="<?= $value_op->fvf_main_field_option_id; ?>">
                                <?= htmlspecialchars(editAuditOptionLabel($optionMeta, $value_op->fvf_main_field_option_name, $key_op), ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php
                        }
                        ?>
                    </select>
                <?php } ?>

                <?php if ($audit_data->fvf_main_field_type == "Linked") {
                    $editOptionMeta = editAuditSelectOptionMeta($audit_data->field_options, $audit_data);
                ?>
                    <select class="form-control DynamicSelect edit-option-select" name="answer"
                        onchange="getOptionId(this,'selected','idname')" required>
                        <option value="">--- Select Resource ---</option>
                        <?php
                        foreach ($audit_data->field_options as $key_op => $value_op) {
                            $optionMeta = isset($editOptionMeta[$key_op]) ? $editOptionMeta[$key_op] : array('value' => $value_op->fvf_main_field_option_name, 'answer_name' => $value_op->fvf_main_field_option_name, 'selected' => '');
                        ?>
                            <option value="<?= htmlspecialchars($optionMeta['value'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['answer_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                <?= $optionMeta['selected'] ?>
                                idname="<?= $value_op->fvf_main_field_option_id; ?>">
                                <?= htmlspecialchars(editAuditOptionLabel($optionMeta, $value_op->fvf_main_field_option_name, $key_op), ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php
                        }
                        ?>
                    </select>
                <?php } ?>

                <?php if ($audit_data->fvf_main_field_type == "Material") {
                    $editOptionMeta = editAuditSelectOptionMeta($audit_data->field_options, $audit_data);
                ?>
                    <select class="form-control DynamicSelect edit-option-select" name="answer" id="materialDrpId"
                        onchange="materialSelected(this,'Main','<?= $audit_data->fvf_main_field_id; ?>')" required>
                        <option value="">--- Select Material ---</option>
                        <?php
                        foreach ($audit_data->field_options as $key_op => $value_op) {
                            $optionMeta = isset($editOptionMeta[$key_op]) ? $editOptionMeta[$key_op] : array('value' => $value_op->fvf_main_field_option_name, 'answer_name' => $value_op->fvf_main_field_option_name, 'selected' => '');
                        ?>
                            <option value="<?= htmlspecialchars($optionMeta['value'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['answer_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                <?= $optionMeta['selected'] ?>
                                data-id="<?= $value_op->fvf_main_field_option_id; ?>">
                                <?= htmlspecialchars(editAuditOptionLabel($optionMeta, $value_op->fvf_main_field_option_name, $key_op), ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php
                        }
                        ?>
                    </select>

                    <?php if ($audit_data->is_value) : ?>
                        <div class="materialqtydiv mt-3" id="materialqtyDivMain<?= $audit_data->fvf_main_field_id; ?>"
                            style="display: none;">
                            <button type="button" class="btn default mb-2"
                                onclick="fetchMaterialQty(this,'Main','<?= $audit_data->fvf_main_field_id; ?>')">Fetch
                                Quantity</button>
                            <p class="material-qtylabel" id="materialQtyLabelMain<?= $audit_data->fvf_main_field_id; ?>"></p>
                        </div>
                        <div class="mt-2">
                            <input type="text" name="is_value" placeholder="Material Value" value="" class="form-control"
                                required>
                        </div>
                    <?php endif; ?>
                <?php } ?>

                <?php if ($audit_data->fvf_main_field_type == "Radio") { ?>
                    <style type="text/css">
                        /* HIDE RADIO */
                        .img-radio {
                            position: absolute;
                            opacity: 0;
                            width: 0;
                            height: 0;
                        }

                        /* IMAGE STYLES */
                        .radi_ans>[type=radio]+img {
                            cursor: pointer;
                            border: 2px solid black;
                        }

                        /* CHECKED STYLES */
                        .radi_ans>[type=radio]:checked+img {
                            outline: 2px solid #f00;
                            padding: 2px;
                        }
                    </style>
                    <?php if ($audit_data->radio_viewtype == 1) : ?>
                        <style type="text/css">
                            .radio-view-button>input[type="radio"] {
                                display: none !important;
                                /* Hide the default radio button */
                            }

                            .radio-view-button {
                                display: inline-block;
                                padding: 10px 20px;
                                background-color: #eee;
                                border: 1px solid #ccc;
                                cursor: pointer;
                                width: 100%;
                                text-align: center;
                            }

                            .radio-view-button>input[type="radio"]:checked+label {
                                background-color: #ccc;
                            }
                        </style>
                    <?php endif; ?>
                    <?php
                    foreach ($audit_data->field_options as $key_op => $value_op) {
                        if ($value_op->fvf_main_field_option_name == $audit_data->answer) {
                            $is_option_remark_required = $value_op->is_option_remark_required;
                        }
                    ?>
                        <?php if ($value_op->fvf_main_field_option_image) :
                            $checked = '';
                            $style = '';
                            $is_color_f = 'black';
                            if ($value_op->fvf_main_field_option_name == $audit_data->answer) {
                                $checked = 'checked';
                                if ($value_op->is_color_flag) {
                                    $is_color_f = $is_color_f;
                                }
                                $style = 'outline: 2px solid ' . $is_color_f . ' !important;';
                            }
                        ?>
                            <label class="radi_ans ">
                                <input class="img-radio" type="radio" name="answer"
                                    value="<?= $value_op->fvf_main_field_option_name; ?>"
                                    idname="<?= $value_op->fvf_main_field_option_id; ?>" rel="<?= $value_op->is_notok_flag; ?>"
                                    attachmentcheck="<?= isset($value_op->is_option_attachment_required) ? (int) $value_op->is_option_attachment_required : 0; //@mitesh@11082026#AttachmentAtOptionLevel ?>"
                                    data-remark-required="<?= isset($value_op->is_option_remark_required) ? (int) $value_op->is_option_remark_required : 0; ?>"
                                    data-rel="<?= $audit_data->workflow_type; ?>" class="img-radio" <?= $checked ?>>
                                <?php
                                $a = str_replace('#', '', $value_op->is_color_flag);

                                ?>
                                <img id="<?php echo 'color_code_' . $audit_data->fvf_main_field_id . '_' . $value_op->enable_color_code_flag . '_' . $a; ?>"
                                    onclick="imgRadioClicked(this,<?= $audit_data->fvf_main_field_id; ?>,'<?= $value_op->enable_color_code_flag; ?>','<?= $value_op->is_color_flag; ?>', '<?= $a ?>',<?= $audit_data->is_answer_remark ?>,<?= $audit_data->is_answer_remark_required ?>,<?= $value_op->is_option_remark_required; ?> )"
                                    width="100" height="100" src="<?= $value_op->fvf_main_field_option_image; ?>"
                                    alt="<?= $value_op->fvf_main_field_option_name; ?>" style="<?= $style ?>">
                                <input type="hidden" id="colorvalchangeinfo">
                            </label>
                        <?php else :
                            $a = str_replace('#', '', $value_op->is_color_flag);
                            $checked = '';
                            $is_color_f = '';
                            $style = '';
                            if ($value_op->fvf_main_field_option_name == $audit_data->answer) {
                                $checked = 'checked';
                                if ($audit_data->radio_viewtype == 1) {
                                    $is_color_f = 'black';
                                    if ($value_op->enable_color_code_flag == 1) {
                                        $is_color_f = $value_op->is_color_flag;
                                    }
                                }
                                if (!empty($is_color_f)) {
                                    $style = 'background-color: ' . $is_color_f . '; color: #fff;';
                                }
                            }
                        ?>
                            <label class="radi_ans pl-3 <?= $audit_data->radio_viewtype == 1 ? 'radio-view-button' : ''; ?>"
                                style="<?= $style ?>">
                                <?php

                                ?>
                                <input type="radio" name="answer" value="<?= $value_op->fvf_main_field_option_name; ?>"
                                    rel="<?= $value_op->is_notok_flag; ?>" targetDate="<?= $audit_data->is_targetdate_required; ?>"
                                    <?= $checked ?> style="padding-left: 5px;" required
                                    onchange="return changeRadio(this,<?= $audit_data->fvf_main_field_id; ?>,'<?= $value_op->enable_color_code_flag; ?>','<?= $value_op->is_color_flag; ?>', '<?= $a ?>','<?= $audit_data->is_answer_remark ?>','<?= $audit_data->is_answer_remark_required ?>','<?= $value_op->is_option_remark_required; ?>' )"
                                    radiovalue="<?= $value_op->fvf_main_field_option_value; ?>"
                                    data-remark-required="<?= isset($value_op->is_option_remark_required) ? (int) $value_op->is_option_remark_required : 0; ?>"
                                    attachmentcheck="<?= isset($value_op->is_option_attachment_required) ? (int) $value_op->is_option_attachment_required : 0; //@mitesh@11082026#AttachmentAtOptionLevel ?>"
                                    idname="<?= $value_op->fvf_main_field_option_id; ?>">
                                <span class="" style=""><?= $value_op->fvf_main_field_option_name; ?></span>
                            </label>
                        <?php endif; ?>
                    <?php
                    }
                    ?>
                <?php } ?>

                <?php if ($audit_data->fvf_main_field_type == "Checkbox") { ?>
                    <input type="hidden" name="answer" class="checkboxquestionvalue" value="<?= $audit_data->answer ?>">
                    <?php
                    foreach ($audit_data->field_options as $key_op => $value_op) {
                    ?>
                        <div class="" style="display: block;width: 100%;">
                            <input type="checkbox" value="<?= $value_op->fvf_main_field_option_name; ?>"
                                <?php echo in_array($value_op->fvf_main_field_option_name, explode(',', $audit_data->answer)) ?  "checked" : "";  ?>
                                style="width: 20px; height: 20px;" class="checkboxquestion" onclick="checkboxchecked(this)"
                                data-remark-required="<?= isset($value_op->is_option_remark_required) ? (int) $value_op->is_option_remark_required : 0; ?>"
                                attachmentcheck="<?= isset($value_op->is_option_attachment_required) ? (int) $value_op->is_option_attachment_required : 0; //@mitesh@11082026#AttachmentAtOptionLevel ?>"
                                idname="<?= $value_op->fvf_main_field_option_id; ?>" required>&nbsp;&nbsp;&nbsp;<strong>
                                <font><?= $value_op->fvf_main_field_option_name; ?></font>
                            </strong>
                        </div>
                    <?php
                    }
                    ?>
                <?php } ?>

                <?php
                if ($audit_data->fvf_main_field_type == 'Scoring') {
                    $is_range = 1;
                ?>
                    <div class="mt-3">
                        <div class="border-top-0">
                            <div class="range_sliderdiv">
                                <input class="ex5" type="text" id="vrange_slider" name="answer"
                                    data-slider-min="<?= $audit_data->scoring_min_range; ?>"
                                    data-slider-max="<?= $audit_data->scoring_max_range; ?>"
                                    data-slider-step="<?= $audit_data->scoring_step_range; ?>"
                                    data-slider-value="<?= $audit_data->answer; ?>" />
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <?php if ($audit_data->fvf_main_field_type == "Shift") {
                    $editOptionMeta = editAuditSelectOptionMeta($audit_data->field_options, $audit_data);
                ?>
                    <select class="form-control DynamicSelect edit-option-select" name="answer"
                        onchange="getOptionId(this,'selected','idname')" required>
                        <option value="">--- Select Shift ---</option>
                        <?php
                        foreach ($audit_data->field_options as $key_op => $value_op) {
                            $optionMeta = isset($editOptionMeta[$key_op]) ? $editOptionMeta[$key_op] : array('value' => $value_op->fvf_main_field_option_name, 'answer_name' => $value_op->fvf_main_field_option_name, 'selected' => '');
                        ?>
                            <option value="<?= htmlspecialchars($optionMeta['value'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-answer-name="<?= htmlspecialchars($optionMeta['answer_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                <?= $optionMeta['selected'] ?>
                                idname="<?= $value_op->fvf_main_field_option_id; ?>">
                                <?= htmlspecialchars(editAuditOptionLabel($optionMeta, $value_op->fvf_main_field_option_name, $key_op), ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php
                        }
                        ?>
                    </select>
                <?php } ?>

                <!-- #@mitesh@30052025#EditAuditNcButton -->
                <div class="question-flags-icons submission-edit-flags">
                    <span
                        style="display: <?=$audit_data->is_nc_flag==1?'block':'none'?>;"
                        title="Mark as NC"
                        class="icon-flag ncmarked ml-0"
                        data-question-id="<?= $audit_data->fvf_main_field_id; ?>"
                        rel="<?= isset($audit_data->workflow_type) ? $audit_data->workflow_type : ''; ?>"
                        checktarget="<?= $audit_data->is_targetdate_required; ?>"
                        onclick="return markAsNCchecked(this,'<?= $audit_data->fvf_main_field_id; ?>')">
                        <?= $audit_data->fvf_main_field_nc_name?$audit_data->fvf_main_field_nc_name:'NC'; ?>
                    </span>
                    <?php if ($audit_data->is_na) : ?>
                        <input id="is_na_id" name="is_na" type="hidden" value="0">
                        <span 
                            style="display: <?= $audit_data->is_na ? 'block' : 'none' ?>;"
                            class="icon-flag NAMarked na_button_<?= $audit_data->fvf_main_ans_id ?>"
                            onclick="return isNAMarked(this,'<?= $audit_data->fvf_main_ans_id ?>')"><?=$audit_data->fvf_main_field_na_name?$audit_data->fvf_main_field_na_name:'NA'?>
                        </span>
                    <?php endif; ?>
                    <?php if ($audit_data->is_rnc) { #MarkAsRNC ?>
                            <input id="is_rnc_id" name="is_rnc" type="hidden" value="0">
                            <span title="Mark as RNC" style="display: <?= $audit_data->is_rnc ? 'block' : 'none' ?>;"
                                class="icon-flag RNCAuditMarked RNCMarked_<?= $audit_data->fvf_main_ans_id ?> icon_flag_<?= $audit_data->fvf_main_field_id; ?>"
                                onclick="return isRNCMarked(this,'<?= $audit_data->fvf_main_ans_id ?>')">
                                <?= $audit_data->fvf_main_field_rnc_name?$audit_data->fvf_main_field_rnc_name:'RNC'; ?>
                            </span>
                    <?php } #MarkAsRNC - End 
                    ?>
                    <!-- @mitesh@24022026#NotAuditedButton -->
                    <?php
                    if ($audit_data->is_not_audited || ($mainFormFields && isset($mainFormFields->is_not_audited) && $mainFormFields->is_not_audited == 1)) : ?>
                        <input id="is_not_audited_id" name="is_not_audited" type="hidden" value="0">
                        <span 
                            style="display: <?= $audit_data->is_not_audited || (($mainFormFields && isset($mainFormFields->is_not_audited) && $mainFormFields->is_not_audited == 1))  ? 'block' : 'none' ?>;"
                            class="icon-flag NotAuditedMarked not_audited_button_<?= $audit_data->fvf_main_ans_id ?>"
                            onclick="return isNotAuditedMarked(this,'<?= $audit_data->fvf_main_ans_id ?>')"><?=$audit_data->fvf_main_field_not_audited_name?$audit_data->fvf_main_field_not_audited_name:'Not Audited'?>
                        </span>
                    <?php endif; ?>
                    <!-- end@mitesh@24022026#NotAuditedButton -->
                </div>
                
                <?php //if($audit_data->is_nc_marked) { 
                ?>
                <br>
                <input type="hidden" id="is_nc_marked" name="is_nc_marked" value="<?= $audit_data->is_nc_marked; ?>">
                <div id="workflow_data_post">
                    <input type="hidden" name="workflow_type" id="workflow_type"
                        value="<?= $workflow_data->workflow_type ?? 0; ?>">
                    <input type="hidden" name="workflow_userids" id="workflow_userids"
                        value="<?= $workflow_data->workflow_userids ?? ''; ?>">
                    <input type="hidden" name="workflow_target_date" id="workflow_target_date"
                        value="<?= $workflow_data->workflow_target_date ?? ''; ?>">
                    <input type="hidden" name="workflow_ncform_id" id="workflow_ncform_id"
                        value="<?= $workflow_data->workflow_ncform_id ?? 0; ?>">
                </div>
                <div class="mt-3" id="workflow_data_div"
                    style="display: <?= ($workflow_data->workflow_type && $workflow_data->is_user_dropdown == 0 && $audit_data->is_nc_marked) ? 'block' : 'none'; ?>">
                    <div id="workflow_usernames_div">
                        <p><strong>Task Responsbility : </strong>
                            <span><?= $workflow_data->workflow_user_names; ?></span>
                        </p>
                    </div>
                    <div id="workflow_targetdate_div">
                        <p class="mb-0"><strong>Task Target Date : </strong>
                            <span><?= $workflow_data->workflow_target_date; ?></span>
                        </p>
                    </div>
                </div>

                <div class="responsbility-div-workflow mt-3"
                    style="display:<?= ($workflow_data->workflow_type && $workflow_data->is_user_dropdown == 1 && $audit_data->is_nc_marked) ? 'block' : 'none'; ?>">
                    <label>Responsbility User</label>
                    <select class="form-control UserSelect" name="task_responsibility_id_workflow"
                        <?= $workflow_data->is_user_dropdown == 1 ? 'required' : ''; ?>>
                        <option value="">--- Select Responsbility ---</option>
                        <?php foreach ($workflow_data->workflow_user_array as $key_op => $value_op) { ?>
                            <option value="<?= $value_op->user_id; ?>"
                                <?= $audit_data->task_responsibility_id == $value_op->user_id ? ' selected="selected"' : ''; ?>>
                                <?= $value_op->name; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="department-div-normal mt-3" style="display:<?= (!$workflow_data->workflow_type && $audit_data->is_nc_marked && $audit_data->main_form_fields->is_department_wise_nc == 1) ? 'block' : 'none'; ?>" data-is-department-wise-nc="<?= $audit_data->main_form_fields->is_department_wise_nc; ?>">
                    <label>Department</label>
                    <select class="form-control DepartmentSelect" name="task_department_id" onchange="getTaskUsersByDepartment(this)" data-multi-nc-user-selection="<?= $audit_data->main_form_fields->is_multi_nc_user_selection; ?>">
                        <option value="">--- Select Department ---</option>
                        <?php foreach ($departments as $key_op => $value_op) { ?>
                            <option value="<?= $value_op; ?>"
                                <?= $audit_data->task_department_id == $value_op ? ' selected="selected"' : ''; ?>>
                                <?= $value_op; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="responsbility-div-normal mt-3"
                    style="display:<?= (!$workflow_data->workflow_type && $audit_data->is_nc_marked) ? 'block' : 'none'; ?>">
                    <label>Responsbility User</label>
                    <select data-is-multiple="<?=$audit_data->main_form_fields->is_multi_nc_user_selection; ?>" class="form-control UserSelect" name="<?= $audit_data->main_form_fields->is_multi_nc_user_selection == 1 ? 'task_responsibility_multi_user[]' : 'task_responsibility_id'; ?>" <?= $audit_data->main_form_fields->is_multi_nc_user_selection == 1 ? 'multiple' : ''; ?>>
                        <?php if($audit_data->main_form_fields->is_multi_nc_user_selection == 1) { ?>
                            <option value="0">All</option> <?php 
                        } else { ?>
                            <option value="">--- Select Responsbility ---</option>
                        <?php } ?>
                        <?php 
                        if($audit_data->main_form_fields->is_department_wise_nc != 1):
                        foreach ($apidata_responsbility as $key_op => $value_op) { ?>
                            <option value="<?= $value_op->user_id; ?>"
                                <?= $audit_data->task_responsibility_id == $value_op->user_id ? ' selected="selected"' : ''; ?>>
                                <?= $value_op->name; ?></option>
                        <?php } 
                        endif;?>
                    </select>
                </div>
                <?php //}  
                ?>


                <?php //if($audit_data->is_targetdate_required && $audit_data->is_nc_marked == 1) { 
                ?>
                <br>
                <div class="targetdate"
                    style="display:<?= ($audit_data->is_targetdate_required && $audit_data->is_nc_marked == 1) ? 'block' : 'none'; ?>">
                    <label>Target Date </label>
                    <input type="text" name="task_target_date" value="<?php echo ($audit_data->task_target_date && $audit_data->task_target_date != '0000-00-00') ? $audit_data->task_target_date : ''; ?>"
                        class="form-control m_datepicker_targetdate"
                        <?= ($audit_data->is_targetdate_required && $audit_data->is_nc_marked == 1) ? 'required' : ''; ?>>
                </div>
                <?php //} 
                ?>

                <label id="showErrMsg" class="error" for="errorMsg" style="display: none;"></label>
                <!-- @mitesh@04072024 -->
                <div id="AnswerNumberDiv<?= $audit_data->fvf_main_field_id; ?>" class="mt-3" style="display: <?= $audit_data->is_number_value ? 'block' : 'none'; ?>;">
                    <?php
                    $answer_number_values = explode(",", $audit_data->answer_number_value);
                    ?>
                    <input type="hidden" name="answer_number_value[<?= $fvf_section_id; ?>][0-0][<?= $audit_data->fvf_main_field_id; ?>]" value="<?= $audit_data->answer_number_value ?>">
                    <?php
                    $anvLoop = 0;
                    $anvCount = count($answer_number_values);
                    foreach ($answer_number_values as $anv) {
                        if ($anvLoop == 0) {
                    ?>
                            <label class="form-label"><?= $audit_data->number_value_label ? $audit_data->number_value_label : 'Number Value'; ?></label><!-- @shraddha@15062024 --->
                            <div id="AnswerNumberFieldDiv<?= $audit_data->fvf_main_field_id; ?>">
                                <input type="<?= $audit_data->is_number_value == 1 ? 'number' : 'text' ?>" name="answer_number_value[<?= $fvf_section_id; ?>][0-0][<?= $audit_data->fvf_main_field_id; ?>][]" class="form-control number_value_field answer_number_field_<?= $audit_data->fvf_main_field_id; ?> mb-2" data-number-type="<?= $audit_data->is_number_value ?>" value="<?= $answer_number_values[$anvLoop] ?>" />
                            </div>
                            <button type="button" class="btn btn-primary mt-2" onclick="cloneNumberValue(<?= $audit_data->fvf_main_field_id; ?>)">Add New</button>
                        <?php
                        } else {
                        ?>
                            <script>
                                $(function() {
                                    cloneNumberValue(<?= $audit_data->fvf_main_field_id; ?>, "<?= $answer_number_values[$anvLoop] ?>");
                                });
                            </script>
                    <?php
                        }
                        $anvLoop++;
                    }
                    ?>
                </div>
                <!-- @mitesh@04072024 -->

                <?php
                $is_option_remark_required = 0;
                if (!empty($audit_data->field_options) && in_array($audit_data->fvf_main_field_type, ['Dropdown', 'Radio', 'Checkbox'], true)) {
                    $selectedRemarkAnswers = $audit_data->fvf_main_field_type === 'Checkbox'
                        ? array_map('trim', explode(',', (string) $audit_data->answer))
                        : array(trim((string) $audit_data->answer));
                    $selectedRemarkOptionIds = array_filter(array_map('trim', explode(',', (string) $audit_data->fvf_main_field_option_id)));
                    foreach ($audit_data->field_options as $opRemarkCheck) {
                        $optionName = trim((string) $opRemarkCheck->fvf_main_field_option_name);
                        $optionId = isset($opRemarkCheck->fvf_main_field_option_id) ? (string) $opRemarkCheck->fvf_main_field_option_id : '';
                        $nameMatched = in_array($optionName, $selectedRemarkAnswers, true);
                        $idMatched = $optionId !== '' && in_array($optionId, $selectedRemarkOptionIds, true);
                        if (!$nameMatched && !$idMatched) {
                            continue;
                        }
                        if (!empty($opRemarkCheck->is_option_remark_required) && (int) $opRemarkCheck->is_option_remark_required === 1) {
                            $is_option_remark_required = 1;
                            break;
                        }
                    }
                }
                $remarkRequired = !empty($audit_data->is_answer_remark_required) || !empty($is_option_remark_required);
                $is_answer_remark = 'display:none;';
                $required = '';
                if ($audit_data->is_answer_remark || $audit_data->answer_remark || $is_option_remark_required) {
                    $is_answer_remark = '';
                    if ($remarkRequired) {
                        $required = 'required';
                    }
                }
                ?>
                <!-- <br> -->
                <div id="AnswerRemarkDiv" style="<?= $is_answer_remark ?>" class="mt-2" data-question-remark="<?= !empty($audit_data->is_answer_remark) ? '1' : '0'; ?>" data-question-remark-required="<?= !empty($audit_data->is_answer_remark_required) ? '1' : '0'; ?>">
                    <!-- @kiran@04072025#feature_answer_remark_label_web -->
                    <label class="form-label"><?=$audit_data->answer_remark_label ? $audit_data->answer_remark_label : 'Remark';?>
                        <span class="req-star label_edit_remark_star" title="Remark mandatory"><?= $remarkRequired ? '*' : ''; ?></span>
                    </label>
                    <!-- end -->
                    <input type="text" name="answer_remark" id="answerRemark"
                     value="<?php echo $audit_data->answer_remark; ?>" class="form-control<?= $remarkRequired ? ' required' : ''; ?>" data-is-remark-required="<?= $remarkRequired ? '1' : '0'; ?>" <?= $required ?>>
                </div>

                <?php //if($audit_data->answer_image): 
                ?>
                <?php if ($audit_data->image_attachment) : ?>
                    <br>
                    Answer Image
                    <p>
                        <input type="hidden" name="answer_image" value="<?= $audit_data->answer_image; ?>">
                        <!-- <span style="font-size:22px;margin-left: 108px;">&times;</span><br> -->
                        <?php foreach (explode(',', $audit_data->answer_image) as $key => $value) {
                            $image_url_multi = $this->ImageUpload->getAnswerImageUrl($value, $audit_data->created_at);
                            if (!empty($image_url_multi) && !empty($value)) {
                                $audit_image_data[] = $value;

                        ?>
                    <div class="col-md-4 p-0 mb-3 mt-3">
                        <?php
                                if (false) { #@mitesh@17012025 - Code commented with if-false as if user wants to change or remove image then they can upload new image - Confirmed with @deep
                        ?>
                            <i class="fa fa-close closeiconimage"
                                onclick='deleteCaptureImage(this,<?= $audit_data->fvf_main_ans_id; ?>)' rel="<?= $value ?>"></i>
                        <?php
                                }
                        ?>
                        <img src="<?= $image_url_multi ?>" width="100" title="Click here to preview" onclick="showDetails(this.src)" style="cursor:pointer;">
                    </div>
            <?php }
                        } ?>

            <div class="mt-2">
                <?php if ($value->is_local_directory && $value->local_directory_path) : ?>
                    <?php $fvf_main_field_id_is_dir = $audit_data->fvf_main_ans_id; ?>
                    <input type="hidden" id="local_directory_path<?= $audit_data->fvf_main_ans_id; ?>"
                        value="<?= $value->local_directory_path; ?>">
                    <div class="directoryImagesDiv<?= $audit_data->fvf_main_ans_id; ?>">
                        <input type="hidden"
                            name="is_local_directory[<?= $fvf_section_id; ?>][0-0][<?= $fvf_main_field_id; ?>]"
                            value="<?= $value->is_local_directory; ?>">
                        <div class="load-directory-images<?= $audit_data->fvf_main_ans_id; ?> row col-md-12">
                            <!-- Ajax content -->
                        </div>
                    </div>
                <?php else : ?>
                    <div class="answerImageClone<?= $audit_data->fvf_main_ans_id; ?>">
                        <div class="AnswerImageDiv<?= $audit_data->fvf_main_ans_id; ?> mb-4">
                            <input type="hidden" name="audit_temp_image" value="<?= is_array($audit_image_data) ? implode(',', $audit_image_data) : '' ?>" class="audit_temp_image_cls" id="audit_temp_image_id<?= $audit_data->fvf_main_ans_id; ?>">
                            <input type="hidden" value="" class="audit_temp_image_file_cls"
                                id="audit_temp_image_file_id<?= $audit_data->fvf_main_ans_id; ?>">
                            <input type="file" name="answer_image" id="answer_file<?= $audit_data->fvf_main_ans_id; ?>"
                                class="form-control"
                                onchange="readImageUploadQues(this,'<?= $audit_data->fvf_main_ans_id; ?>');"
                                <?= $audit_data->image_attachment_mandatory ? "required" : ""; ?>
                                style="width: 89%;float: left;">
                            <i class="fa fa-camera ml-3 mt-2"
                                onclick="fnStartCamera(this,'<?= $audit_data->fvf_main_ans_id; ?>')"
                                style="font-size:30px;"></i>
                            <div class="imagepreviewdiv<?= $audit_data->fvf_main_ans_id; ?>"></div>
                        </div>
                        <!-- Camera -->
                        <div class="cameraDiv<?= $audit_data->fvf_main_ans_id; ?> col-md-12 p-0" style="display:none;">
                            <!-- Add field id to hide only camera #vipin@12may2023 -->
                            <div class="cameraView<?= $audit_data->fvf_main_ans_id; ?> col-md-4 pl-0">
                                <video id="video<?= $audit_data->fvf_main_ans_id; ?>" width="320" height="240"
                                    style="border:2px solid lightgrey;padding: 5px;" autoplay></video>
                                <button type="button" class="btn btn-default"
                                    onclick="fnCapureImage(this,'<?= $audit_data->fvf_main_ans_id; ?>')"
                                    accesskey="a">Capture</button>
                                <button type="button" class="btn btn-default"
                                    onclick="closeCamera(this,'<?= $audit_data->fvf_main_ans_id; ?>')">Cancel</button>
                                <!-- <button type="button" class="btn btn-primary" onclick="fnUploadCapturedImages(this,'<?= $audit_data->fvf_main_ans_id; ?>')">Upload All</button> -->
                            </div>
                            <div class="canvasView col-md-8">
                                <canvas id="capture<?= $audit_data->fvf_main_ans_id; ?>" width="500" height="300"
                                    style="display: none;"></canvas>
                                <div class="cameraImagePreview<?= $audit_data->fvf_main_ans_id; ?>"
                                    style="flex-wrap: wrap;display: inline-flex;"></div>
                            </div>
                        </div>
                        <!-- End -->
                    </div>
                <?php endif; ?>
            </div>

            </p>
        <?php endif; ?>
        <!-- #M01@maulik@01072024 - show attachment in audit edit view -->
        <?php
        //@mitesh@11082026#AttachmentAtOptionLevel - Also show attachment when any Dropdown/Radio/Checkbox option has is_option_attachment_required
        $hasOptionAttachmentRequired = false;
        if (!empty($audit_data->field_options) && in_array($audit_data->fvf_main_field_type, ['Dropdown', 'Radio', 'Checkbox'], true)) {
            foreach ($audit_data->field_options as $opCheck) {
                if (!empty($opCheck->is_option_attachment_required) && (int) $opCheck->is_option_attachment_required === 1) {
                    $hasOptionAttachmentRequired = true;
                    break;
                }
            }
        }
        $showEditAttachmentBlock = !empty($audit_data->enable_attachment) || $hasOptionAttachmentRequired || !empty($audit_data->answer_attachment);
        $attachmentLabel = !empty($audit_data->attachment_label) ? $audit_data->attachment_label : 'Attachment';
        $editEnableAttachmentVal = isset($audit_data->enable_attachment) ? (int) $audit_data->enable_attachment : 0;
        $editAttachmentInitialDisplay = ($editEnableAttachmentVal > 0) ? 'block' : 'none';
        if ($hasOptionAttachmentRequired && $editEnableAttachmentVal <= 0) {
            // Option-level only: hide by default; JS shows when a required option is selected / already selected
            $editAttachmentInitialDisplay = 'none';
        }
        if ($showEditAttachmentBlock) :
        ?>
            <?php if (!empty($audit_data->answer_attachment_fileurl)) : ?>
            <p class="mt-4 answer-attachment-preview-wrap" id="AnswerAttachmentPreview<?= $audit_data->fvf_main_ans_id; ?>" style="word-break: break-all;display: <?= $editAttachmentInitialDisplay ?>;"><strong><?= htmlspecialchars($attachmentLabel, ENT_QUOTES, 'UTF-8'); ?> : </strong>
                <a href="<?= $audit_data->answer_attachment_fileurl; ?>" target="_blank" rel="noopener noreferrer" id="preview_ans_attachment_edit_<?= $audit_data->fvf_main_ans_id; ?>">View Attachment</a>
                <button type="button"
                    class="delete-saved-attachment-icon"
                    title="Remove attachment"
                    onclick="deleteSavedAttachmentEdit(this, '<?= $audit_data->fvf_main_ans_id; ?>')">&times;</button>
            </p>
            <?php endif; ?>
            <!-- @maulik@21062024 -->
            <div id="AnswerAttachmentDiv<?= $audit_data->fvf_main_ans_id; ?>"
                 class="mt-2 option-level-attachment-div"
                 data-attachment-label="<?= htmlspecialchars($attachmentLabel, ENT_QUOTES, 'UTF-8'); ?>"
                 data-enable-attachment="<?= $editEnableAttachmentVal; ?>"
                 data-option-attachment="<?= $hasOptionAttachmentRequired ? 1 : 0; ?>"
                 style="display: <?= $editAttachmentInitialDisplay ?>;">
                <div id="AnswerAttachmentFieldDiv<?= $audit_data->fvf_main_ans_id; ?>">
                    <label class="form-label font-weight-bold"><?= htmlspecialchars($attachmentLabel, ENT_QUOTES, 'UTF-8'); ?>
                        <span class="req-star label_edit_attachment_<?= $audit_data->fvf_main_ans_id; ?>" title="<?= htmlspecialchars($attachmentLabel, ENT_QUOTES, 'UTF-8'); ?> mandatory"><?= ($editEnableAttachmentVal === 1 && empty($audit_data->answer_attachment)) ? '*' : ''; ?></span>
                    </label>
                    <input type="hidden" value="<?= htmlspecialchars((string) ($audit_data->answer_attachment ?? ''), ENT_QUOTES, 'UTF-8'); ?>" name="answer_attachment" id="audit_temp_file_id<?= $audit_data->fvf_main_ans_id; ?>">
                    <?php //@Nilesh@07102026#EnableAttachmentImageForNoAnswerType - data-field-type added so Activity tab Submission Edit can allow image files on Enable Attachment only for no_answer_type; needed because that question has no answer field and users upload images on this same control. Other types and edit-submit workflow stay same. ?>
                    <input type="file" id="answer_image<?= $audit_data->fvf_main_ans_id; ?>" name="answer_image" onchange="readEnableAttachmentFileUploadQues(this,'<?= $audit_data->fvf_main_ans_id; ?>')" class="form-control" data-is-attachment-required="<?= ($editEnableAttachmentVal === 1) ? '1' : '0'; ?>" <?= ($editEnableAttachmentVal === 1 && empty($audit_data->answer_attachment)) ? 'required' : ''; ?> data-field-type="<?= htmlspecialchars((string) $audit_data->fvf_main_field_type, ENT_QUOTES, 'UTF-8'); ?>" />
                    <?php //end@Nilesh@07102026#EnableAttachmentImageForNoAnswerType ?>
                    <!-- #M01@maulik@01072024 - show error msg for invalid file -->
                    <p style="margin-top: 5px;color:red;"><span id="error_msg<?= $audit_data->fvf_main_ans_id; ?>"></span></p>
                </div>
            </div>
            <!-- end -->
        <?php endif; ?>

        <!-- @Nilesh@17072026## - Voice Recording upload/play in question edit modal -->
        <?php if (!empty($audit_data->is_voice_record) && $audit_data->is_voice_record == 1) : ?>
            <?php
                $editVoiceFile = isset($audit_data->voice_recording_file) ? $audit_data->voice_recording_file : '';
                $editVoiceFileUrl = isset($audit_data->voice_recording_file_url) ? $audit_data->voice_recording_file_url : '';
            ?>
            <div id="VoiceRecordingEditDiv<?= $audit_data->fvf_main_ans_id; ?>" class="mt-3">
                <label class="form-label font-weight-bold">Voice Recording</label>
                <div id="VoiceRecordingEditFieldDiv<?= $audit_data->fvf_main_ans_id; ?>">
                    <input type="hidden" value="<?= htmlspecialchars($editVoiceFile, ENT_QUOTES, 'UTF-8'); ?>" name="voice_recording_file" id="voice_recording_temp_file_id_edit_<?= $audit_data->fvf_main_ans_id; ?>">
                    <input type="file" id="voice_recording_file_edit_<?= $audit_data->fvf_main_ans_id; ?>" name="voice_recording_file_input" onchange="uploadVoiceRecordingEditQues(this,'<?= $audit_data->fvf_main_ans_id; ?>')" class="form-control" accept="audio/*, .mp3, .wav, .m4a, .caf, .amr, .aac, .3gp, .ogg, .webm, .acc" />
                    <div class="col-md-12 voice-preview-container mt-2 p-0" id="voice_recording_preview_container_edit_<?= $audit_data->fvf_main_ans_id; ?>" style="<?= empty($editVoiceFileUrl) ? 'display: none;' : '' ?>">
                        <audio src="<?= htmlspecialchars($editVoiceFileUrl, ENT_QUOTES, 'UTF-8'); ?>" controls style="vertical-align: middle; max-width: 100%;"></audio>
                        <span
                            class="delete-attachment-icon"
                            title="Delete"
                            data-img-url="<?= htmlspecialchars($editVoiceFileUrl, ENT_QUOTES, 'UTF-8'); ?>"
                            data-img-name="<?= htmlspecialchars(basename((string)$editVoiceFileUrl), ENT_QUOTES, 'UTF-8'); ?>"
                            style="cursor: pointer; margin-left: 10px; font-size: 18px; color: #dc3545;"
                            onclick="deleteVoiceRecordingEdit(this, '<?= $audit_data->fvf_main_ans_id; ?>')">&times;</span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!-- @Nilesh@17072026## - End Voice Recording in question edit modal -->

        <!-- @mitesh@02072024-Hide Question Functionlity-->
        <?php
        if ($audit_data->fvf_main_field_type == "Dropdown") {
        ?>
            <div class="mb-5 hidden-question-list submission-edit-hidden-list hidden-question-list-<?= $audit_data->fvf_main_field_id ?>">
            </div>
        <?php
        }
        ?>
        <!-- @end@mitesh@02072024-Hide Question Functionlity-->

            </div>
        </div>
        <div class="submission-edit-form-actions">
            <button type="button"
                    class="btn btn-danger m-btn m-btn--custom"
                    data-dismiss="modal">
                Cancel
            </button>
            <button type="Submit" class="btn btn-primary m-btn m-btn--custom">
                Submit
            </button>
        </div>

    </form>
</div>

<!-- //@mitesh@23042025#DateAndSliderInAuditEdit -->
<?php if ($audit_data->fvf_main_field_type == 'Scoring' || $audit_data->fvf_main_field_type == 'Dropdown') : ?>
    <link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.css">
    <script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.js"></script>
<?php endif; ?>

<script src="<?= site_url(); ?>assets/js/validator/validation.js?<?= time(); ?>" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
<script>
    var currentQnAnswerType = `<?= $audit_data->fvf_main_field_type; ?>`; //@kiran@13052024 - Check dropdown answer type
</script>

<script type="text/javascript">
    var video_data = {};

    /* Submission Edit — show nested hidden-question slots only when populated (UI only) */
    function submissionEditSyncNestedHiddenPanels($scope) {
        var $root = $scope && $scope.length ? $scope : $('.submission-edit-modal');
        if (!$root.length) {
            return;
        }
        $root.find('.submission-edit-hidden-q__children').each(function() {
            var $slot = $(this);
            var hasContent = $slot.find('.submission-edit-hidden-q, .hide-questions-div, select, textarea, input:not([type="hidden"])').length > 0;
            $slot.toggleClass('is-populated', hasContent);
        });
    }

    $(document).ajaxSuccess(function(event, xhr, settings) {
        if (!settings || !settings.url || settings.url.indexOf('get-hidden-question') === -1) {
            return;
        }
        if (!$('.submission-edit-modal:visible').length) {
            return;
        }
        setTimeout(function() {
            submissionEditSyncNestedHiddenPanels($('.submission-edit-modal:visible'));
        }, 0);
    });

    var editSelectClickedOption = null;

    function isPositiveEditOptionId(value) {
        var idText = value == null ? '' : String(value);
        return /^\d+$/.test(idText) && idText !== '0';
    }

    function editOptionValueUsesChosenId() {
        return currentQnAnswerType === 'User' || currentQnAnswerType === 'Resource' || currentQnAnswerType === 'Linked' || currentQnAnswerType === 'Shift' || currentQnAnswerType === 'Material';
    }

    function readPositiveOptionId($option) {
        if (!$option || !$option.length) {
            return '';
        }
        var attrNames = ['idname', 'optionid', 'data-optionid', 'data-id'];
        var index;
        for (index = 0; index < attrNames.length; index++) {
            var attrValue = $option.attr(attrNames[index]);
            if (isPositiveEditOptionId(attrValue)) {
                return String(attrValue);
            }
        }
        if (isPositiveEditOptionId($option.val())) {
            return String($option.val());
        }
        return '';
    }

    function writeEditOptionIdentity(optionId) {
        if (!isPositiveEditOptionId(optionId)) {
            return;
        }
        $('#submitQuestionForm #fvf_main_field_option_id').val(String(optionId));
        if (editOptionValueUsesChosenId()) {
            $('#submitQuestionForm #fvf_main_field_option_value').val(String(optionId));
        }
    }

    function selectedEditOptionId($selected) {
        var positiveId = readPositiveOptionId($selected);
        if (positiveId !== '') {
            return positiveId;
        }
        var attrNames = ['optionid', 'idname', 'data-optionid', 'data-id'];
        var index;
        for (index = 0; index < attrNames.length; index++) {
            var attrValue = $selected.attr(attrNames[index]);
            if (attrValue !== undefined && attrValue !== '') {
                return attrValue;
            }
        }
        return '';
    }

    $(document).off('select2:selecting.editOptionIdentity', '#submitQuestionForm select.edit-option-select')
        .on('select2:selecting.editOptionIdentity', '#submitQuestionForm select.edit-option-select', function (e) {
            var args = e.params && e.params.args;
            var data = args && args.data;
            editSelectClickedOption = data && data.element ? data.element : null;
        });

    $(document).off('select2:select.editOptionIdentity', '#submitQuestionForm select.edit-option-select')
        .on('select2:select.editOptionIdentity', '#submitQuestionForm select.edit-option-select', function (e) {
            var data = e.params && e.params.data;
            var optionEl = data && data.element ? data.element : editSelectClickedOption;
            if (optionEl) {
                writeEditOptionIdentity(readPositiveOptionId($(optionEl)));
            }
        });

    function readEditSelectAnswer($input) {
        if ($input.is('select')) {
            var answerName = $input.find('option:selected').attr('data-answer-name');
            if (answerName !== undefined) {
                return answerName;
            }
        }
        return $input.val();
    }

    //@mitesh@16102026#DuplicateOptionEdit - post the option label, store the chosen option id
    function applyEditOptionAnswerFields() {
        $('#submitQuestionForm select.edit-option-select').each(function () {
            var $select = $(this);
            if (!$select.attr('name')) {
                return;
            }
            var $selected = $select.find('option:selected');
            var answerName = $selected.attr('data-answer-name');
            if (answerName === undefined) {
                return;
            }
            var optionId = selectedEditOptionId($selected);
            if (isPositiveEditOptionId(optionId)) {
                writeEditOptionIdentity(optionId);
            }
            $('<input>', {
                type: 'hidden',
                name: 'answer',
                'class': 'edit-option-answer-name',
                value: answerName
            }).insertAfter($select);
            $select.removeAttr('name');
        });
    }

    //@shraddha@24052024- custom form validation
    $("#submitQuestionForm").submit(function(event) {
        console.log("IN");
        let fieldType = $("input[name=fvf_main_field_type]").val();
        if (fieldType == "Number") {
            var $numberAnswer = $(this).find('input[name="answer"][inputmode="decimal"]');
            var trimmedNumber = trimTrailingNumberZeros($numberAnswer.val());
            if (trimmedNumber !== $numberAnswer.val()) {
                $numberAnswer.val(trimmedNumber);
            }
        }

        if (fieldType == "Attachment") {
            let maxAttachment = $(".maxAttachment").val();
            let isAttachmentMandatory = $(".isAttachmentMandatory").val();
            let currentFiles = $("input[name=answer]").val() ? $("input[name=answer]").val().split(',').length : 0;
            if (isAttachmentMandatory == 1) {
                if (maxAttachment != currentFiles) {
                    swal.fire(`Please upload all ${maxAttachment} required attachment`);
                    return false;
                }
            } else {
                if (currentFiles == 0 || !currentFiles) {
                    swal.fire(`Please upload atleast 1 attachment`);
                    return false;
                }
            }
        } else if (fieldType == "MultipleImage") {
            let maxImage = $(".maxImage").val();
            let isMultiImageMandatory = $(".isMultiImageMandatory").val();
            let currentFiles = $("input[name=answer]").val() ? $("input[name=answer]").val().split(',').length : 0;
            if (isMultiImageMandatory == 1) {
                if (maxImage != currentFiles) {
                    swal.fire(`Please upload all ${maxImage} required images`);
                    return false;
                }
            } else {
                if (currentFiles == 0 || !currentFiles) {
                    swal.fire(`Please upload atleast 1 image`);
                    return false;
                }
            }
        }

        $("#showErrMsg").html('');
        var isNAMarked = $("#is_na_id").val();
        var isNotAuditedMarked = $("#is_not_audited_id").val();
        var r = $("#is_na_id").parents().eq(3).find($("input[type='radio']")).val();

        if (isNAMarked == 0 && isNotAuditedMarked == 0) {
            console.log("IN NA");

            $("#showErrMsg").css('display', 'block');
            var isChecked = false;
            if (currentQnAnswerType == 'Radio') {
                var radioVal = $("#is_na_id").parents().eq(3).find($("input[type='radio']:checked")).val();
                if (typeof radioVal === 'undefined') {

                    alert("Please select at least one option");
                    $("#showErrMsg").html("Please select at least one option");
                    return false;
                }
            }

            if (currentQnAnswerType == 'Checkbox') {

                /*$('input[type="checkbox"]').each(function() {
                    if ($(this).prop('checked')) {
                        isChecked = true;
                        return false; // Exit the loop early
                    }
                });
                if (isChecked == false) {
                    $("#showErrMsg").html("Please select at least one option");
                    return false;
                }*/

                //@kiran@03062024 - Checkbox one selection required if not a NA
                var data = $('.question-ans-options').find('.checkboxquestion:checked').map(function() {
                    return this.value;
                }).get().join(',');
                if (!data) {
                    $("#showErrMsg").css('display', 'block').html("Please select at least one option");
                    return false;
                }
                //End@kiran

            }

            if (!blockEditSubmitIfInvalid(event)) {
                return false;
            }
        }
        applyEditOptionAnswerFields();
        // return false;
    }); //end

    $("#submitQuestionForm").on("click", "button[type='Submit'], button[type='submit']", function (event) {
        if ($('#is_na_id').val() == 1 || $('#is_not_audited_id').val() == 1) {
            return;
        }
        if (!blockEditSubmitIfInvalid(event)) {
            return false;
        }
    });

    function blockEditSubmitIfInvalid(event) {
        if (isEditRemarkMissing()) {
            if (event) {
                event.preventDefault();
            }
            $("#showErrMsg").css('display', 'block').html("Please enter remark");
            $('#answerRemark').focus();
            return false;
        }
        if (isEditRequiredAttachmentMissing()) {
            if (event) {
                event.preventDefault();
            }
            $("#showErrMsg").css('display', 'block').html("Please upload attachment");
            return false;
        }
        return true;
    }

    function isSelectedEditOptionRemarkRequired() {
        if (typeof getCurrentEditRemarkCheck === 'function') {
            return getCurrentEditRemarkCheck();
        }
        var $dropdownOption = $('#dropdownAnswerType option:selected');
        var $radioOption = $('input[name="answer"][type="radio"]:checked');
        if ($dropdownOption.attr('data-remark-required') == 1 || $dropdownOption.attr('remarkcheck') == 1) {
            return true;
        }
        if ($radioOption.attr('data-remark-required') == 1 || $radioOption.attr('remarkcheck') == 1) {
            return true;
        }
        return $('.checkboxquestion:checked').toArray().some(function (checkbox) {
            return $(checkbox).attr('data-remark-required') == 1 || $(checkbox).attr('remarkcheck') == 1;
        });
    }

    function isEditRemarkMissing() {
        var $remarkField = $('#answerRemark');
        if (!$remarkField.length || $remarkField.prop('disabled')) {
            return false;
        }
        if ($('#is_na_id').val() == 1 || $('#is_not_audited_id').val() == 1) {
            return false;
        }
        var isRequired = $remarkField.prop('required')
            || $remarkField.attr('data-is-remark-required') == 1
            || isSelectedEditOptionRemarkRequired();
        if (!isRequired) {
            return false;
        }
        return !$.trim($remarkField.val());
    }

    function isEditRequiredAttachmentMissing() {
        var ansId = '<?= $audit_data->fvf_main_ans_id; ?>';
        var $attachDiv = $('#AnswerAttachmentDiv' + ansId);
        var $attachInput = $('#answer_image' + ansId);
        var $attachHidden = $('#audit_temp_file_id' + ansId);
        if (!$attachDiv.length || !$attachDiv.is(':visible')) {
            return false;
        }
        if ($attachInput.attr('data-is-attachment-required') != 1) {
            return false;
        }
        return !$attachHidden.val() && !$attachInput.val();
    }

    /* Keep Select2 dropdown inside modal so search input accepts keyboard focus */
    function submissionEditSelect2DropdownParent() {
        var $root = $('#submitQuestionForm');
        if (!$root.length) {
            $root = $('#forNAButton');
        }
        var $modal = $root.closest('.submission-edit-modal');
        if (!$modal.length) {
            $modal = $root.closest('.modal');
        }
        return $modal.length ? $modal : $(document.body);
    }

    function initSubmissionEditSelect2($elements, placeholder, extraOptions) {
        var $parent = submissionEditSelect2DropdownParent();
        var options = $.extend({
            placeholder: placeholder,
            dropdownParent: $parent
        }, extraOptions || {});
        $elements.each(function() {
            var $el = $(this);
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
            $el.select2(options);
        });
    }

    initSubmissionEditSelect2($('.UserSelect'), 'Select Responsbility User');
    initSubmissionEditSelect2($('.DepartmentSelect'), 'Select Department');

    $(".m_datetimepicker_datetime").datetimepicker({
        autoclose: true,
        format: 'yyyy-mm-dd hh:ii', //@kiran@31052024
    });

    //Date Only #@mitesh@16042025#DateInput=DatePicker
    $(document).on('focus', '.m_datetimepicker_date', function() {
        var $this = $(this);

        if ($this.data('datepicker')) {
            return; // already initialized
        }

        var startDate = $this.attr('data-start-date');
        var endDate = $this.attr('data-end-date');

        $this.datepicker({
            format: 'yyyy-mm-dd',
            todayHighlight: true,
            autoclose: true,
            startDate: startDate,
            endDate: endDate
        });
    });

    // $(".m_datetimepicker_time").timepicker({
    //     showMeridian: false,
    //     minuteStep: 1,
    //     secondStep: 1, //@kiran@31052024
    //     showSeconds: true, //@kiran@31052024
    // });

    //Timepicker
    $(document).on('focus', '.m_datetimepicker_time', function() {
        // @bhavesh@05022025 - Time answer type setting popup
        var isFutureTimeAllowed = $(this).data('future-time-allowed');
        console.log("isFutureTimeAllowed:", isFutureTimeAllowed);
        var timepickerOptions = {
            showMeridian: false,
            minuteStep: 1,
            todayHighlight: true,
            //secondStep: 1, //@kiran@26022026#secondsselectionhide - commented
            showSeconds: false, //@kiran@26022026#secondsselectionhide - set false 
            autoclose: true
        };
        
        // Only restrict to current time when is_future_time == 0
        if(isFutureTimeAllowed == 0) {
            var now = new Date();
            var currentTime = now.getHours() + ':' + now.getMinutes() + ':' + now.getSeconds();
            timepickerOptions.maxTime = currentTime;
        }
        console.log("Timepicker Options:", timepickerOptions);
        $(this).timepicker(timepickerOptions)
        .on('show.timepicker', function() {
            setTimeout(function() {
                $('.bootstrap-timepicker-widget input.bootstrap-timepicker-hour').attr('readonly', true);
                $('.bootstrap-timepicker-widget input.bootstrap-timepicker-minute').attr('readonly', true);
                //$('.bootstrap-timepicker-widget input.bootstrap-timepicker-second').attr('readonly', true);//@kiran@26022026#secondsselectionhide - commented
            }, 10);
        });

        // Add changeTime event handler to validate against future time
        if(isFutureTimeAllowed == 0) {
            $(this).on('changeTime.timepicker', function(e) {
                var selectedTime = e.time;
                var selectedHours = selectedTime.hours || selectedTime.hours;
                var selectedMinutes = selectedTime.minutes || selectedTime.minutes;
                var selectedSeconds = selectedTime.seconds || selectedTime.seconds;
                
                var now = new Date();
                var currentHours = now.getHours();
                var currentMinutes = now.getMinutes();
                var currentSeconds = now.getSeconds();
                
                // Convert times to total seconds for comparison
                var selectedTotalSeconds = (selectedHours * 3600) + (selectedMinutes * 60) + selectedSeconds;
                var currentTotalSeconds = (currentHours * 3600) + (currentMinutes * 60) + currentSeconds;
                
                // If selected time is in the future
                if(selectedTotalSeconds > currentTotalSeconds) {
                    //alert('Future time selection is not allowed!');
                    
                    // Reset to current time
                    var currentTime = currentHours.toString().padStart(2, '0') + ':' + 
                                    currentMinutes.toString().padStart(2, '0') + ':' + 
                                    currentSeconds.toString().padStart(2, '0');
                    
                    $(this).timepicker('setTime', currentTime);
                }
            });
        }

        // End @bhavesh@05022025 - Time answer type setting popup
    });

    //@mitesh@23042025#DateAndSliderInAuditEdit
    <?php if ($is_range == '1') { ?>
        bindSliderJs();
    <?php } ?>

    //@mitesh@23042025#DateAndSliderInAuditEdit
    function bindSliderJs() {
        if (typeof $.fn.slider !== 'function') {
            return;
        }
        //Loop of each slider to get its min max and step value and bind individually
        $(".ex5").each(function() {
            var sliderInput = $(this);
            var min = parseFloat(sliderInput.attr("data-slider-min"));
            var max = parseFloat(sliderInput.attr("data-slider-max"));
            var step = parseFloat(sliderInput.attr("data-slider-step"));
            var sliderValue = parseFloat(sliderInput.attr("data-slider-value")); //Check for draft answer first
            if (!sliderValue) //If not draft answer then check for changed slider value
            {
                sliderValue = parseFloat(sliderInput.attr("data-value"));
            }

            sliderInput.slider({
                tooltip: 'always',
                min: min,
                max: max,
                step: step,
                value: sliderValue,
                ticks: [min, max], // Ticks at min and max @mitesh@11082025
                ticks_labels: [min, max], // Labels for min and max @mitesh@11082025
            });
        });
    }
</script>

<script type="text/javascript">
    /*function checkboxchecked(thisa) {
    var id1 = ".checkboxquestion";
    var data = $(id1 + ':checked').map(function() {
        return this.value;
    }).get().join(',');
    $(".checkboxquestionvalue").val("");
    $(".checkboxquestionvalue").val(data);
    getOptionId(thisa, 'checked', 'idname');
}*/
    //@kiran@03062024
    //
    function checkboxchecked(thisa) {
        $(thisa).prop('checked', $(thisa).prop('checked'));
        var data = $(thisa).parents('.question-ans-options').find('.checkboxquestion:checked').map(function() {
            return this.value;
        }).get().join(',');
        $(".checkboxquestionvalue").val("");
        $(".checkboxquestionvalue").val(data);
        getOptionId(thisa, 'checked', 'idname');
        //@mitesh@11082026#AttachmentAtOptionLevel - Show attachment if any checked checkbox option requires it
        var attachmentCheck = $(thisa).parents('.question-ans-options').find('.checkboxquestion:checked').toArray().some(function(checkbox) {
            return readEditOptionAttachmentFlag($(checkbox));
        });
        hideShowAttachmentEdit(attachmentCheck);
        if (typeof applyEditRemarkRequiredState === 'function') {
            var remarkCheck = $(thisa).parents('.question-ans-options').find('.checkboxquestion:checked').toArray().some(function(checkbox) {
                return typeof readEditOptionRemarkFlag === 'function' && readEditOptionRemarkFlag($(checkbox));
            });
            applyEditRemarkRequiredState(remarkCheck);
        }
    }
    //End@kiran
</script>

<!-- Material qty api -->
<script type="text/javascript">
    function materialSelected(thiselement, type, id) {
        $("#materialqtyDiv" + type + id).show();
        $("#materialQtyLabel" + type + id).text("");
        if (type == 'Main') {
            getOptionId(thiselement, 'selected', 'data-id');
        }
    }

    function fetchMaterialQty(thiselement, type, id) {
        var material_id = $("#materialDrpId option:selected").attr("data-id");
        if (material_id) {
            $.ajax({
                url: site_url + "admin/web/formviaform/findmaterialqty",
                type: "GET",
                data: {
                    material_id: material_id
                },
                success: function(res) {
                    $("#materialQtyLabel" + type + id).text(res);
                }
            });
        }
    }

    function fnStartCamera(thisa, question_id) {
        $(".cameraDiv" + question_id).css("display", 'flex');
        //vipin@12may2023
        $(".cameraView" + question_id).css("display", 'block');
        answer_type_img = $(thisa).attr("data-rel");
        video = document.querySelector("#video" + question_id);
        var mediaDevices = navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false,
        }).then((stream) => {
            video.srcObject = stream;
            video.addEventListener("loadedmetadata", () => {
                video.play();
            });
            video_data = video;
        }).catch(alert);
        webcamthis = thisa;
    }

    function fnCapureImage(thisa, question_id, clickedFrom = null) {
        var photocanvas = document.getElementById("photocanvas");
        canvas = document.querySelector("#capture" + question_id);
        var context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        var data_base64 = canvas.toDataURL('image/png');
        /*Upload image direct*/
        var image_asfile = convertBase64File(data_base64);
        var this_preview = $(thisa).parent('div').parent('div').find(".cameraImagePreview" + question_id);
        var image_name_div = $('.cameraDiv' + question_id).parent('div').find("#audit_temp_image_id" + question_id);

        uploadFileCamera(image_asfile, question_id, thisa, clickedFrom).done(function(value) {
            var data_return = JSON.parse(value);
            var old_names = image_name_div.val();
            // var new_names = old_names != '' ? old_names + "," + data_return.audit_temp_image : data_return.audit_temp_image; //@mitesh@17012024 - We have to replace the old image with new image
            var new_names = data_return.audit_temp_image;
            image_name_div.val(new_names);

            if (clickedFrom != "MultipleImage") {
                var image_html = `<div>
                <i class="fa fa-close closeiconimage" 
                onclick='deleteCaptureImage(this,${question_id})' 
                rel="${data_return.audit_temp_image}"></i>
                <img src="${data_base64}" rel="${data_return.audit_temp_image}"
                title="Click here to preview" onclick="showDetails(this.src)"
                style="margin-right:2px;border:1px solid grey;padding:3px;width:150px;cursor:pointer;">
                </div>`;
                this_preview.append(image_html);
                $("#answer_file" + question_id).removeAttr('required');
            } else {
                $('#imagepreview' + question_id)
                    .attr('src', data_base64)
                    .width(100)
                    .height(100);

                closeCamera(thisa, question_id);
            }
        });
        /*end*/
    }

    function deleteCaptureImage(thisa, question_id) {
        $(thisa).parent('div').remove();
        var image_name = $(thisa).attr('rel');
        var image_name_div = $('.cameraDiv' + question_id).parent('div').find("#audit_temp_image_id" + question_id);
        var old_names = image_name_div.val();
        var string_ar = old_names ? old_names.split(',') : [];
        var filteredArray = string_ar.filter(function(e) {
            return e !== image_name
        })
        image_name_div.val(filteredArray.join(','));
    }

    function uploadImageAjaxWebcam(data, question_id = null, thisa = null, clickedFrom = null) {
        let datepass = $('#date_id').val();
        data.append('date', datepass);
        return $.ajax({
            url: site_url + "admin/web/formviaform/tempimage/upload",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            success: function(res) {
                var data = JSON.parse(res);
                console.log(data);
                if (clickedFrom == "MultipleImage") {
                    //@mitesh@17022025-#editMultipleImage
                    let currentAnswer = $("input[name=answer]").val();
                    let currentImage = $(thisa).attr("data-current-img");
                    let newAnswer = '';
                    if(currentAnswer)
                    {
                        newAnswer = currentImage?currentAnswer.replace(currentImage, data.audit_temp_image):cleanCommaSeperatedString(currentAnswer+","+data.audit_temp_image);
                    }
                    else
                    {
                        newAnswer = data.audit_temp_image;
                    }
                    $("input[name=answer]").val(newAnswer);
                    $(".current-img-" + question_id).attr("data-current-img", data.audit_temp_image);
                }
            }
        });
    }

    function convertBase64File(str) {
        var pos = str.indexOf(';base64,');
        var type = str.substring(5, pos);
        var b64 = str.substr(pos + 8);
        var imageContent = atob(b64);
        var buffer = new ArrayBuffer(imageContent.length);
        var view = new Uint8Array(buffer);
        for (var n = 0; n < imageContent.length; n++) {
            view[n] = imageContent.charCodeAt(n);
        }
        return new File([buffer], 'camera.png', {
            type: type
        });
    }

    function uploadFileCamera(image_asfile, question_id = null, thisa = null, clickedFrom = null) {
        var data = new FormData();
        data.append('answer_image', image_asfile);
        data.append('csrf_token', $("#csrf_token_id").val());
        return uploadImageAjaxWebcam(data, question_id, thisa, clickedFrom).done(function(value) {});
    }

    function closeCamera(thia, id) {
        myImages = [];
        if (video_data) {
            video_data.srcObject.getTracks().forEach(function(track) {
                track.stop();
            });
            //Hide camera div section
            // $(".cameraDiv"+id).css('display','none');
            // to hide camera only #vipin@12may2023
            $(".cameraView" + id).css('display', 'none');
            // cameraView
        }
    }
    // #M01@maulik@01072024 - store uploaded image in hidden file in audit edit view
    //@Nilesh@07102026#EnableAttachmentImageForNoAnswerType - Allow image upload in Activity tab Submission Edit when Enable Attachment is ON for no_answer_type
    // Why: Enable Attachment was blocking png/jpeg/jpg/svg on all questions. For no_answer_type there is no answer field, so the same attachment control must accept image files as well. Other question types keep the existing image-block. Activity edit submit/save flow is unchanged.
    function readEnableAttachmentFileUploadQues(input, id) {
        const maxSize = 10 * 1024 * 1024;

        if (!input.files || !input.files[0]) {
            return;
        }

        const file = input.files[0];
        if (isEnableAttachmentImageBlocked(input, file)) {
            $('#error_msg' + id).html('<strong>Note : </strong>Image files are not allowed. Please upload a different file type.')
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            $('#error_msg' + id).html('<strong>Note : </strong>File size exceeds 10 MB. Please upload a smaller file.')
            input.value = '';
            return;
        }

        // Same notice as the Attachment answer type. Image block and 10 MB check stay above this.
        if (!isEditAttachmentExtensionAllowed(file.name)) {
            notifyEditRejectedAttachmentExtension(id, file.name);
            input.value = '';
            return;
        }

        uploadEnableAttachmentAnswer(input, file, id);
    }

    function editAttachmentAllowedExtensions() {
        return ['xls', 'xlsx', 'csv', 'doc', 'docx', 'ppt', 'pptx', 'pdf', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'txt', 'mp4'];
    }

    function isEditAttachmentExtensionAllowed(fileName) {
        var extension = String(fileName || '').split('.').pop().toLowerCase();
        return editAttachmentAllowedExtensions().indexOf(extension) !== -1;
    }

    function notifyEditRejectedAttachmentExtension(id, fileName) {
        var allowed = editAttachmentAllowedExtensions().join(', ');
        var safeName = String(fileName || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
        $('#error_msg' + id).html('<strong>Note : </strong>Invalid file type: ' + safeName + '. Allowed formats: ' + allowed);
        if (typeof swal !== 'undefined') {
            swal.fire('❌ Invalid file type: ' + safeName + '\n\nAllowed formats: ' + allowed);
        }
    }

    function isEnableAttachmentImageBlocked(input, file) {
        const fieldType = (input.getAttribute('data-field-type') || '').toLowerCase();
        if (fieldType === 'no_answer_type') {
            return false;
        }
        const disallowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml'];
        return disallowedTypes.includes(file.type);
    }
    //end@Nilesh@07102026#EnableAttachmentImageForNoAnswerType

    function uploadEnableAttachmentAnswer(thisa, file, id) {
        var data = new FormData();
        data.append('answer_image', $(thisa).closest('div').find("#answer_image" + id).get(0).files[0]);
        data.append('csrf_token', $("#csrf_token_id").val());
        $.ajax({
            url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            success: function(res) {
                var data = null;
                try {
                    data = (typeof res === 'string') ? JSON.parse(res) : res;
                } catch (e) {
                    data = null;
                }
                if (data && data.csrf_token) {
                    $("#csrf_token_id").val(data.csrf_token);
                }
                if (data && data.audit_temp_image) {
                    //  #M01@maulik@01072024 - hide error msg after valid file upload
                    $('#error_msg' + id).html('');
                    $(thisa).closest('div').find("#audit_temp_file_id" + id).val(data.audit_temp_image);
                    return;
                }
                $(thisa).val('');
                $('#error_msg' + id).html('<strong>Note : </strong>There is some issue with uploaded file. Please check and try again.');
            },
            error: function() {
                $(thisa).val('');
                $('#error_msg' + id).html('<strong>Note : </strong>There is some issue with uploaded file. Please check and try again.');
            }
        });
    }

    // @Nilesh@17072026## - Voice Recording upload/delete in question edit modal
    function uploadVoiceRecordingEditQues(input, ansId) {
        if (!input.files || input.files.length === 0) {
            return;
        }
        var data = new FormData();
        data.append('audit_temp_voice_record_file', input.files[0]);
        data.append('csrf_token', $("#csrf_token_id").val() || $("input[name='csrf_token']").val());
        data.append('user_id', '<?= $this->user_id ?>');
        data.append('is_open_url', '<?= !empty($is_open_url) ? 1 : 0 ?>');
        data.append('date', $('#date_id').val() || '');

        $.ajax({
            url: site_url + "admin/web/formviaform/voice-recording/file/upload",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $("#loading_ajax").show();
            },
            complete: function() {
                $("#loading_ajax").hide();
            },
            success: function(res) {
                var data = (typeof res === 'string') ? JSON.parse(res) : res;
                if (data && data.status === "success") {
                    if (data.csrf_token) {
                        $("#csrf_token_id").val(data.csrf_token);
                        $("input[name='csrf_token']").val(data.csrf_token);
                    }
                    $("#voice_recording_temp_file_id_edit_" + ansId).val(data.Root.audit_temp_voice);
                    var container = $("#voice_recording_preview_container_edit_" + ansId);
                    container.find("audio").attr("src", data.Root.audit_temp_voice_url);
                    container.find(".delete-attachment-icon").attr("data-img-url", data.Root.audit_temp_voice_url);
                    container.find(".delete-attachment-icon").attr("data-img-name", data.Root.audit_temp_voice);
                    container.show();
                } else {
                    Swal.fire({
                        title: data && data.message ? data.message : "Failed to upload voice recording",
                        icon: 'warning',
                        confirmButtonText: 'Ok'
                    });
                    $(input).val("");
                }
            },
            error: function() {
                Swal.fire({
                    title: "Error uploading voice recording",
                    icon: 'error',
                    confirmButtonText: 'Ok'
                });
                $(input).val("");
            }
        });
    }

    function deleteVoiceRecordingEdit(thiselement, ansId) {
        var fileUrl = $(thiselement).attr("data-img-url");
        if (!fileUrl) {
            $("#voice_recording_temp_file_id_edit_" + ansId).val("");
            $("#voice_recording_file_edit_" + ansId).val("");
            var container = $("#voice_recording_preview_container_edit_" + ansId);
            container.find("audio").attr("src", "");
            container.hide();
            return;
        }

        Swal.fire({
            title: 'Are you sure you want to delete this voice recording?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: site_url + "admin/web/formviaform/delete-media",
                    type: "POST",
                    data: {
                        'file_path': fileUrl,
                        'answer_id': ansId,
                        'column_type': 3,
                        'csrf_token': $("#csrf_token_id").val() || $("input[name='csrf_token']").val()
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#loading_ajax").show();
                    },
                    complete: function() {
                        $("#loading_ajax").hide();
                    },
                    success: function() {
                        $("#voice_recording_temp_file_id_edit_" + ansId).val("");
                        $("#voice_recording_file_edit_" + ansId).val("");
                        $(thiselement).removeAttr("data-img-url").removeAttr("data-img-name");
                        var container = $("#voice_recording_preview_container_edit_" + ansId);
                        container.find("audio").attr("src", "");
                        container.hide();
                    },
                    error: function() {
                        Swal.fire({
                            title: "Error deleting voice recording from server",
                            icon: 'error',
                            confirmButtonText: 'Ok'
                        });
                    }
                });
            }
        });
    }
    // @Nilesh@17072026## - End Voice Recording edit modal JS

    function readImageUploadQues(input, id, type = null, selector = null) { //@mitesh@17022025-#editMultipleImage - added type and selector
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                if (type == "MultipleImage") {
                    $('#' + selector)
                        .attr('src', e.target.result)
                        .width(100)
                        .height(100);
                } else if (type == "Attachment") {
                    $('#' + selector)
                        .attr('src', e.target.result)
                        .width(100)
                        .height(100);
                } else {
                    $(input).closest('div').find('#imagepreview' + id)
                        .attr('src', e.target.result)
                        .width(100)
                        .height(100);
                }
            };
            reader.readAsDataURL(input.files[0]);
            uploadAnswerImage(input, input.files[0], id, type);
        }
    }

    function uploadAnswerImage(thisa, file, id, type = null) { //@mitesh@17022025-#editMultipleImage added type param
        var data = new FormData();
        if (type == "Attachment") {
            data.append('answer_attachment', file);
        } else {
            data.append('answer_image', $(thisa).closest('div').find("#answer_file" + id).get(0).files[0]);
        }
        data.append('csrf_token', $("#csrf_token_id").val());
        uploadImageAjax(thisa, data, id, type);
    }

    function uploadImageAjax(thisa, data, id, requestFrom = null) { //@mitesh@17022025-#editMultipleImage - added requestFrom param, #@mitesh@25022025#MultipleAttachment
        let datepass = $('#date_id').val();
        data.append('date', datepass);
        let ajaxUrl = site_url + "admin/web/formviaform/tempimage/upload";
        if (requestFrom == 'Attachment') {
            ajaxUrl = site_url + "admin/web/formviaform/tempfile/upload";
        }
        $.ajax({
            url: ajaxUrl,
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            success: function(res) {
                res = res.trim();            
                if(res !== '' && res !== '[]')
                {
                    var data = JSON.parse(res);
                    console.log(data);

                    if (requestFrom != "MultipleImage" && requestFrom != "Attachment") {
                        $("#csrf_token_id").val(data.csrf_token);
                        var image_name_div = $('.cameraDiv' + id).parent('div').find("#audit_temp_image_id" + id);
                        var image_file_name_div = $('.cameraDiv' + id).parent('div').find("#audit_temp_image_file_id" +
                            id).val();
                        var old_names = image_name_div.val();

                        list = old_names ? old_names.split(',') : [];
                        let index = list.indexOf(image_file_name_div);
                        if (index !== -1) {
                            list.splice(index, 1); // Removes 'banana' from the array
                        }
                        // list.splice(list.indexOf(image_file_name_div), 1);
                        old_names = list.join(',');

                        //var new_names = old_names != '' ? old_names + "," + data.audit_temp_image : data.audit_temp_image; //@mitesh@17012024 - We have to replace the old image with new image
                        var new_names = data.audit_temp_image;
                        image_name_div.val(new_names);

                        $(thisa).closest('div').find("#audit_temp_image_id" + id).val(new_names);
                        $(thisa).closest('div').find("#audit_temp_image_file_id" + id).val(data.audit_temp_image);
                        $(thisa).closest('div').find("#answer_file" + id).prop('required', false);
                    } else {
                        //@mitesh@25022025-#editMultipleImage
                        let currentAnswer = $("input[name=answer]").val();
                        let currentImage = $(thisa).attr("data-current-img");
                        var newAnswer = '';

                        if (requestFrom == "Attachment") {
                            if (!currentImage) {
                                if (currentAnswer) {
                                    newAnswer = currentAnswer + "," + data.audit_temp_file;
                                } else {
                                    newAnswer = data.audit_temp_file;
                                }
                            } else {
                                newAnswer = currentAnswer.replace(currentImage, data.audit_temp_file);
                            }
                            $(thisa).attr("data-current-img", data.audit_temp_file);

                            $(thisa).closest('.col-md-8').find('.cancel-image').click();
                            $(thisa).closest('.col-md-8').find('.delete-file').removeClass('hide-btn');
                            $(thisa).closest('.col-md-8').siblings('.view_uploaded_file').html(`<a href="${data.audit_temp_file_url}" target="_blank" rel="noopener noreferrer" id="attachment_preview${id}">View Attachment</a>`);
                        } else {
                            if (!currentImage) {
                                newAnswer = currentAnswer + "," + data.audit_temp_image;
                            } else {
                                newAnswer = currentAnswer.replace(currentImage, data.audit_temp_image);
                            }
                            $(thisa).attr("data-current-img", data.audit_temp_image);

                            $(thisa).closest('.col-md-8').find('.cancel-image').click();
                            $(thisa).closest('.col-md-8').find('.delete-file').removeClass('hide-btn');
                        }

                        newAnswer = cleanCommaSeperatedString(newAnswer);

                        $("input[name=answer]").val(newAnswer);
                        $(".current-img-" + id).attr("data-current-img", data.audit_temp_image);
                    }
                }
                else
                {
                    swal.fire({
                        title: "Error",
                        text: "Something went wrong while uploading the file.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                }
            }
        });
    }

    function cleanCommaSeperatedString(str)
    {
        if(str)
        {
            return str.split(',')        // Split into array
                    .filter(Boolean)   // Remove empty values
                    .join(',');
        }
        return '';
    }

    function isNAMarked(thiselement, answer_id) {
        var select_element = $(thiselement).parent().parent();
        var na_value = select_element.find('#is_na_id').val();
        if (na_value != 0) {
            select_element.find('#is_na_id').val(0);

            select_element.find(".NAMarked").removeClass("active-icon"); //@shraddha@14052024 - enable NA
            $(thiselement).parents().eq(3).find($("input[type='checkbox']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable Checkbox
            $(thiselement).parents().eq(3).find($("input[type='radio']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable radiobutton
            $(thiselement).parents().eq(3).find($("select[name='answer']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable dropdown
            $(thiselement).parents().eq(3).find($("input[type='date']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable date
            $(thiselement).parents().eq(3).find($("input[type='number']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable Number field
            $(thiselement).parents().eq(3).find($("input[type='text']")).removeAttr(
                'disabled'); //@shraddha@20052024 - enable textarea box

            $(thiselement).parents().eq(3).find($("#Textbox")).removeAttr(
                'disabled');

            $(thiselement).parents().eq(3).find($("select[id='questiondivSelectResource']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable Resource dropdown

            $(thiselement).parents().eq(3).find($("input[id='dateTimeQues']")).removeAttr(
                'disabled'); //@shraddha@15052024-enable date-time
            <?php if ($is_range == '1') { ?>
                $('#vrange_slider').slider("enable"); //@shraddha@15052024-enable score
            <?php } ?>

            // $(thiselement).parents().eq(3).find($("input[type='number']")).removeAttr('disabled'); //@shraddha@14052024 - enable Number field for new one
            // $(thiselement).parents().eq(3).find($("input[type='number']")).removeAttr('disabled'); //@shraddha@14052024 - enable Number field for new one

            /*Disable all other options */
            $(thiselement).parents().eq(2).css("background", "none");
            $(thiselement).parents().eq(2).css("pointer-events", "all");
            $(thiselement).parents().eq(3).find("[data-custom-validation1]").each(function() {
                $(this).removeAttr("data-custom-validation1"); // remove the  custom validation attribute
                $(this).attr("required", "true"); // add 'required' attribute
            });
            $(".not_audited_button_" + answer_id).css('pointer-events', 'all'); //@mitesh@24022026#NotAuditedButton
        } else {

            // @Nilesh@24032026##remove RNC if NA
            select_element.find(".RNCAuditMarked").removeClass("active-icon");
            select_element.find('#is_rnc').val(0);
            
            select_element.find(".ncmarked").removeClass("active-icon");  //@mitesh@16062025
            select_element.find('#is_nc_marked').val(0);
            
            select_element.find('#is_na_id').val(1);

            /*Number NA Question*/
            $(thiselement).parents().find($("input[type='number']")).val('').attr('disabled', 'disabled');
            $(thiselement).parents().find($("#Textbox")).val('').attr('disabled', 'disabled');

            /*Dropdown NA Question*/
            $(thiselement).parents().find($("select[id='dropdownAnswerType']")).val(
                ''); //@shraddha@14052024 - deselect selected value
            $(thiselement).parents().find($("select[id='dropdownAnswerType']")).prop('disabled',
                true); //@shraddha@14052024 - disable selectbox

            $(thiselement).parents().find($(".DynamicSelect")).prop('disabled',
                true); // @Maulik

            $('#select2-dropdownAnswerType-container').removeAttr(
                'style'); // @Maulik @22052024 remove selected color when NA is selected
            $('.responsbility-div-normal').hide();
            $('select[name="task_responsibility_id"]').attr("required", false);
            $('.department-div-normal').hide();
            $('select[name="task_department_id"]').attr("required", false);
            $('#workflow_userids').val('');
            $('#workflow_userids').attr("required", false);
            $('#workflow_type').val('');
            $('#workflow_type').attr("required", false);
            $('#AnswerNumberDiv<?= $audit_data->fvf_main_field_id ?>').hide();

            $(thiselement).parents().eq(2).find("select[name=task_responsibility_id]").val('').trigger('change');
            $("#AnswerRemarkDiv").hide();
            // $('.responsbility-div-workflow').hide();
            // $('#workflow_data_div').hide();

            /*Checkbox NA Question*/
            $(thiselement).parents().find($("input[type='checkbox']")).prop('checked',
                false); //@shraddha@14052024 - uncheck Checkbox
            $(thiselement).parents().find($("input[type='checkbox']")).not(':checked').attr('disabled',
                true); //@shraddha@14052024 - disable Checkbox

            // textbox NA question
            $(thiselement).parents().find($("input[type='text']")).val('').attr('disabled', 'disabled');

            // date NA question
            $(thiselement).parents().find($("input[type='date']")).val('').attr('disabled', 'disabled');


            /*Radio NA Question*/
            $(thiselement).parents().find($(".radi_ans")).css('background-color', 'rgb(238, 238, 238)').css('color',
                'rgb(0, 0, 0)'); //@shraddha@14052024 - change color of radio
            $(thiselement).parents().find($("input[type='radio']")).prop('checked',
                false); //@shraddha@14052024 - uncheck radio button
            $(thiselement).parents().find($("input[type='radio']")).not(':checked').attr('disabled',
                true); //@shraddha@14052024 - disable radio button

            /*Date NA Question*/
            $(thiselement).parents().eq(3).find($("input[type='date']")).val(
                ''); //dateId @shraddha@15052024--remove date val
            $(thiselement).parents().eq(3).find($("input[type='date']")).attr('disabled',
                'disabled'); //@shraddha@15052024--disable date

            $(thiselement).parents().eq(3).find($("input[id='dateTimeQues']")).attr('disabled',
                'disabled'); //@shraddha@17052024--disable date time

            $(thiselement).parents().eq(3).find('#audit_temp_image_id' + answer_id).val('');
            $(thiselement).parents().eq(3).find('#Textbox').attr('disabled',
                'disabled'); //@shraddha@20052024 - disable textarea box
            $(thiselement).parents().eq(3).find('#audit_temp_image_file_id' + answer_id).val('');
            $(thiselement).parents().eq(3).find('#answer_file' + answer_id).val('');
            $(thiselement).parents().eq(3).find('.cameraImagePreview' + answer_id).html('');
            $(thiselement).parents().eq(3).find('number').attr('style', 'border-color:lightgray !important');
            select_element.find(".NAMarked").addClass("active-icon");

            // #M01 @maulik01072024 - remove selected attachment when NA is enabled in audit edit view
            $(thiselement).parents().eq(3).find('#answer_image' + answer_id).val('');

            $('#audit_temp_file_id' + answer_id).val('');
            //end#M01

            /*Disable all other options */
            //$(thiselement).parents().eq(2).css("background", "whitesmoke");
            //$('#forNAButton').css("background", "whitesmoke");

            // $(thiselement).parents().eq(2).css("pointer-events", "none"); //@shraddha@14052024 - comment this line for enable NA option
            // $(thiselement).parents().eq(3).find("input").prop('required',false);
            $(thiselement).parents().eq(3).find("[required]").each(function() {
                $(this).removeAttr("required"); // remove the 'required' attribute
                $(this).attr("data-custom-validation1", "true"); // add a custom validation attribute
            });

            <?php if ($is_range == '1') { ?>
                /*Score NA Question*/
                var minval = $('#vrange_slider').data('slider').min;
                $('#vrange_slider').slider('setValue', minval);
                $('#vrange_slider').removeClass('slide_changed');
                $('#vrange_slider').trigger('slideStart');

                $('#vrange_slider').slider("disable"); //@shraddha@15052024-disable score
            <?php } ?>

            // var dt = $(thiselement).parents().eq(3).find($("input[class='dateTimeQues']")).val();
            // console.log('date_time: ' + dt);


            // $(thiselement).parents().eq(3).find($("input[class='dateTimeQues']")).val('').attr('disabled');


            /*Resource NA Question*/
            //@shraddha@15052024 - disable resource selectbox
            $(thiselement).parents().eq(4).find($("select[id='questiondivSelectResource']")).prop('disabled', true);
            //@shraddha@15052024 - deselect selected resource
            $(thiselement).parents().eq(4).find($("select[id='questiondivSelectResource']")).val('').trigger('change');


            //$(thiselement).parents().closest("div.questiondiv_" + answer_id).find("select[name=answer]").val('');
            //$(thiselement).parents().closest(".questiondiv_" + answer_id).find("select[name=answer]").prop('disabled',true);

            $('.closeiconimage').closest('.col-md-4').remove();

            //vipin@28Mar2024
            $(thiselement).parents().eq(3).find('#dropdownAnswerType').val('').trigger('change');
            $(thiselement).parents().eq(3).find('#Textbox').val('');
            $(thiselement).parents().eq(3).find('#checkboxquestion').val('');
            $(thiselement).parents().eq(3).find('#radioId').val('');
            $(thiselement).css('pointer-events', 'all');
            /* end */
            
            $(".not_audited_button_" + answer_id).css('pointer-events', 'none');//@mitesh@24022026#NotAuditedButton
        }
    }

    //@mitesh@24022026#NotAuditedButton
    function isNotAuditedMarked(thiselement, answer_id) {
        var select_element = $(thiselement).parent().parent();
        var not_audited_value = select_element.find('#is_not_audited_id').val();
        if (not_audited_value != 0) {
            select_element.find('#is_not_audited_id').val(0);

            select_element.find(".NotAuditedMarked").removeClass("active-icon"); //@shraddha@14052024 - enable NA
            $(thiselement).parents().eq(3).find($("input[type='checkbox']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable Checkbox
            $(thiselement).parents().eq(3).find($("input[type='radio']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable radiobutton
            $(thiselement).parents().eq(3).find($("select[name='answer']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable dropdown
            $(thiselement).parents().eq(3).find($("input[type='date']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable date
            $(thiselement).parents().eq(3).find($("input[type='number']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable Number field
            $(thiselement).parents().eq(3).find($("input[type='text']")).removeAttr(
                'disabled'); //@shraddha@20052024 - enable textarea box

            $(thiselement).parents().eq(3).find($("#Textbox")).removeAttr(
                'disabled');

            $(thiselement).parents().eq(3).find($("select[id='questiondivSelectResource']")).removeAttr(
                'disabled'); //@shraddha@14052024 - enable Resource dropdown

            $(thiselement).parents().eq(3).find($("input[id='dateTimeQues']")).removeAttr(
                'disabled'); //@shraddha@15052024-enable date-time
            <?php if ($is_range == '1') { ?>
                $('#vrange_slider').slider("enable"); //@shraddha@15052024-enable score
            <?php } ?>

            // $(thiselement).parents().eq(3).find($("input[type='number']")).removeAttr('disabled'); //@shraddha@14052024 - enable Number field for new one
            // $(thiselement).parents().eq(3).find($("input[type='number']")).removeAttr('disabled'); //@shraddha@14052024 - enable Number field for new one

            /*Disable all other options */
            $(thiselement).parents().eq(2).css("background", "none");
            $(thiselement).parents().eq(2).css("pointer-events", "all");
            $(thiselement).parents().eq(3).find("[data-custom-validation1]").each(function() {
                $(this).removeAttr("data-custom-validation1"); // remove the  custom validation attribute
                $(this).attr("required", "true"); // add 'required' attribute
            });
            
            $(".na_button_" + answer_id).css('pointer-events', 'all');
            
            //Hide remark text field if Not audited is not marked
            hideShowRemark(false,false);
            $(".icon-flag").css('pointer-events','all');
        } else {

            // @Nilesh@24032026##remove RNC if Not Audited
            select_element.find(".RNCAuditMarked").removeClass("active-icon");
            select_element.find('#is_rnc').val(0);

            $(".icon-flag").not(select_element).css('pointer-events','none');
            select_element.find(".ncmarked").removeClass("active-icon");  //@mitesh@16062025
            select_element.find('#is_nc_marked').val(0);
            select_element.find('#is_na_id').val(0);
            select_element.find('#is_not_audited_id').val(1);

            /*Number NA Question*/
            $(thiselement).parents().find($("input[type='number']")).val('').attr('disabled', 'disabled');
            $(thiselement).parents().find($("#Textbox")).val('').attr('disabled', 'disabled');

            /*Dropdown NA Question*/
            $(thiselement).parents().find($("select[id='dropdownAnswerType']")).val(
                ''); //@shraddha@14052024 - deselect selected value
            $(thiselement).parents().find($("select[id='dropdownAnswerType']")).prop('disabled',
                true); //@shraddha@14052024 - disable selectbox

            $(thiselement).parents().find($(".DynamicSelect")).prop('disabled',
                true); // @Maulik

            $('#select2-dropdownAnswerType-container').removeAttr(
                'style'); // @Maulik @22052024 remove selected color when NA is selected
            $('.responsbility-div-normal').hide();
            $('select[name="task_responsibility_id"]').attr("required", false);

            $(thiselement).parents().eq(2).find("select[name=task_responsibility_id]").val('').trigger('change');
            
            /*Checkbox NA Question*/
            $(thiselement).parents().find($("input[type='checkbox']")).prop('checked',
                false); //@shraddha@14052024 - uncheck Checkbox
            $(thiselement).parents().find($("input[type='checkbox']")).not(':checked').attr('disabled',
                true); //@shraddha@14052024 - disable Checkbox

            // textbox NA question
            $(thiselement).parents().find($("input[type='text']")).not("#answerRemark").val('').attr('disabled', 'disabled');

            // date NA question
            $(thiselement).parents().find($("input[type='date']")).val('').attr('disabled', 'disabled');

            /*Radio NA Question*/
            $(thiselement).parents().find($(".radi_ans")).css('background-color', 'rgb(238, 238, 238)').css('color',
                'rgb(0, 0, 0)'); //@shraddha@14052024 - change color of radio
            $(thiselement).parents().find($("input[type='radio']")).prop('checked',
                false); //@shraddha@14052024 - uncheck radio button
            $(thiselement).parents().find($("input[type='radio']")).not(':checked').attr('disabled',
                true); //@shraddha@14052024 - disable radio button

            /*Date NA Question*/
            $(thiselement).parents().eq(3).find($("input[type='date']")).val(
                ''); //dateId @shraddha@15052024--remove date val
            $(thiselement).parents().eq(3).find($("input[type='date']")).attr('disabled',
                'disabled'); //@shraddha@15052024--disable date

            $(thiselement).parents().eq(3).find($("input[id='dateTimeQues']")).attr('disabled',
                'disabled'); //@shraddha@17052024--disable date time

            $(thiselement).parents().eq(3).find('#audit_temp_image_id' + answer_id).val('');
            $(thiselement).parents().eq(3).find('#Textbox').attr('disabled',
                'disabled'); //@shraddha@20052024 - disable textarea box
            $(thiselement).parents().eq(3).find('#audit_temp_image_file_id' + answer_id).val('');
            $(thiselement).parents().eq(3).find('#answer_file' + answer_id).val('');
            $(thiselement).parents().eq(3).find('.cameraImagePreview' + answer_id).html('');
            $(thiselement).parents().eq(3).find('number').attr('style', 'border-color:lightgray !important');
            select_element.find(".NAMarked").removeClass("active-icon");
            select_element.find(".NotAuditedMarked").addClass("active-icon");

            // #M01 @maulik01072024 - remove selected attachment when NA is enabled in audit edit view
            $(thiselement).parents().eq(3).find('#answer_image' + answer_id).val('');

            $('#audit_temp_file_id' + answer_id).val('');
            //end#M01

            /*Disable all other options */
            //$(thiselement).parents().eq(2).css("background", "whitesmoke");
            //$('#forNAButton').css("background", "whitesmoke");

            // $(thiselement).parents().eq(2).css("pointer-events", "none"); //@shraddha@14052024 - comment this line for enable NA option
            // $(thiselement).parents().eq(3).find("input").prop('required',false);
            $(thiselement).parents().eq(3).find("[required]").each(function() {
                $(this).removeAttr("required"); // remove the 'required' attribute
                $(this).attr("data-custom-validation1", "true"); // add a custom validation attribute
            });

            <?php if ($is_range == '1') { ?>
                /*Score NA Question*/
                var minval = $('#vrange_slider').data('slider').min;
                $('#vrange_slider').slider('setValue', minval);
                $('#vrange_slider').removeClass('slide_changed');
                $('#vrange_slider').trigger('slideStart');

                $('#vrange_slider').slider("disable"); //@shraddha@15052024-disable score
            <?php } ?>

            /*Resource NA Question*/
            //@shraddha@15052024 - disable resource selectbox
            $(thiselement).parents().eq(4).find($("select[id='questiondivSelectResource']")).prop('disabled', true);
            //@shraddha@15052024 - deselect selected resource
            $(thiselement).parents().eq(4).find($("select[id='questiondivSelectResource']")).val('').trigger('change');

            $('.closeiconimage').closest('.col-md-4').remove();

            //vipin@28Mar2024
            $(thiselement).parents().eq(3).find('#dropdownAnswerType').val('').trigger('change');
            $(thiselement).parents().eq(3).find('#Textbox').val('');
            $(thiselement).parents().eq(3).find('#checkboxquestion').val('');
            $(thiselement).parents().eq(3).find('#radioId').val('');
            $(".na_button_" + answer_id).css('pointer-events', 'none');
            $(thiselement).css('pointer-events', 'all');
            /* end */

            $('.department-div-normal').hide();
            $('select[name="task_department_id"]').attr("required", false);
            $('#workflow_userids').val('');
            $('#workflow_userids').attr("required", false);
            $('#workflow_type').val('');
            $('#workflow_type').attr("required", false);
            $('#AnswerNumberDiv<?= $audit_data->fvf_main_field_id ?>').hide();
            $('#AnswerRemarkDiv').hide();

            //show remark text field if Not audited is marked
            hideShowRemark(true,true);
        }
    }

    function hideShowRemark(show = true,required=true)
    {
        if(show)
        {
            $("#AnswerRemarkDiv").show().css('pointer-events','all')
            $("#answerRemark").removeAttr('disabled');
            if(required)
            {
                $("#answerRemark").attr('required',true);
            }
        }
        else
        {
            $("#AnswerRemarkDiv").hide();
            $("#answerRemark").attr('disabled',true).attr('required',false);
        }
    }
    // @Nilesh@23032026##RNCEditbutton
     //#MarkAsRNC
    function isRNCMarked(thiselement, answer_id) {
        let rnc_value = $('#is_rnc_id').val();

        var isNAMarked = $("#is_na_id").val();
        var isNotAuditedMarked = $("#is_not_audited_id").val();

        if(isNAMarked == 1 || isNotAuditedMarked == 1){
            $('#is_rnc_id').val(0);
            $(".RNCMarked_" + answer_id).removeClass("active-icon");
        }else{
            if (rnc_value != 0) {
                $('#is_rnc_id').val(0);
                $(".RNCMarked_" + answer_id).removeClass("active-icon");
            } else {
                $('#is_rnc_id').val(1);
                $(".RNCMarked_" + answer_id).addClass("active-icon");
            }
        }

        
    }
</script>
<!-- End -->

<?php 
if ($audit_data->is_nc_marked){
?>
<script>
    //alert("Inside");
</script>
<?php
} 
?>
<script type="text/javascript">
    function checkNCworkflow(question_id,is_not_ok_flag,callFrom="") {
        let fvf_main_field_id = question_id;
        let fvf_main_form_id = `<?= $audit_data->fvf_main_form_id; ?>`;
        var fvf_main_field_option_id = $("#dropdownAnswerType option:selected").attr('optionid');
        let answer = getAnswerValue();

        //@kiran@03062024#EditAuditNcButton - If answer is empty then return false
        if(answer == null || answer == undefined || answer == '') {
            return false;
        }

        let requestData = {
            fvf_main_field_id: fvf_main_field_id,
            fvf_main_form_id: fvf_main_form_id,
            fvf_main_field_option_id: fvf_main_field_option_id,
            answer: answer
        };

        var ncValue = $('#is_nc_marked').val();
        if(ncValue == 1)
        {
            $.ajax({
                url: site_url + 'admin/form_via_form/webaudit/FormViaFormWebController/workflowCheckApi',
                type: 'POST',
                data: requestData,
                dataType: 'json',
                beforeSend: function() {
                    $("#loading_ajax").show();
                    $('.responsbility-div-workflow').hide();
                    $('#workflow_data_div').hide();
                },
                success: function(response) {
                    if (response) {

                        $('#workflow_userids').val(response.workflow_userids);
                        $('#workflow_type').val(response.workflow_type);
                        $('#workflow_target_date').val(response.workflow_target_date);
                        $("#workflow_ncform_id").val(response.workflow_ncform_id);

                        $('.responsbility-div-normal').hide();
                        $('select[name="task_responsibility_id"]').attr("required", false);

                        $('.responsbility-div-workflow').hide();
                        $('select[name="task_responsibility_id_workflow"]').attr("required", false); //@mitesh@21082024
                        $('#workflow_data_div').hide();

                        if (response.is_user_dropdown == 1) {
                            $('.responsbility-div-workflow').show();
                            $('select[name="task_responsibility_id_workflow"]').attr("required", true); //@mitesh@21082024
                            $('.workflow_data_div').hide();
                            if (response.workflow_user_array) {
                                $('.responsbility-div-workflow > select').html(""); //Empty the HTML of option first then append new list @mitesh@21082024
                                $.each(response.workflow_user_array, function(key, value) {
                                    $('.responsbility-div-workflow > select').append($("<option></option>")
                                        .attr("value", value.user_id).text(value.name));
                                });
                            }
                        } else {
                            $('#workflow_data_div').show();
                            $('#workflow_usernames_div').find('span').html(response.workflow_user_names);
                            if (response.workflow_target_date) //@mitesh@21082024
                            {
                                $('#workflow_targetdate_div').show();
                                $('#workflow_targetdate_div').find('span').html(response.workflow_target_date);
                                $(".targetdate").hide();
                                $('.targetdate input[name="task_target_date"]').val("").attr("disabled", true);
                            } else {
                                $('#workflow_targetdate_div').hide(); //@mitesh@21082024 //Hide the task Target Date span, if data not found from api
                            }
                        }
                    } else {
                        //@mitesh@11062025
                        hideTaskResponsibilityDetails(question_id); 
                    }
                },
                error:function(){
                    $("#loading_ajax").hide();
                },
                complete:function(){
                    $("#loading_ajax").hide();
                }
            });
        }
        else
        {
            //@mitesh@11062025
            hideTaskResponsibilityDetails(question_id); 
        }
    }

    function hideTaskResponsibilityDetails(question_id) //Common function to hide task resp @mitesh@11062025
    {
        $('.responsbility-div-workflow').hide();
        $('select[name="task_responsibility_id_workflow"]').attr("required", false); //@mitesh@21082024
        // $('.responsbility-div-normal').show();
        $('#workflow_userids' + question_id).val('');
        $('#workflow_type' + question_id).val('');
        $("#workflow_ncform_id" + question_id).val('');
        $("#workflow_data_div").hide();
    }
    
    // #@mitesh@30052025#EditAuditNcButton
    function ncCheck(thiselement,conditional=false,setNCbuttonActive = null)
    {   
        var thisNc = $('.ncmarked');
        var question_id = (thisNc).attr("data-question-id");
        var ncValue = $('#is_nc_marked').val();
        if (conditional) {
            if (ncValue == 1) {
                markAsNCchecked(thisNc, question_id,setNCbuttonActive);
            }
        }
        else
        {
            markAsNCchecked(thisNc, question_id,setNCbuttonActive);
        }
    }
    
    // #@mitesh@30052025#EditAuditNcButton
    function markAsNCchecked(thiselement,question_id,setNCbuttonActive){
        //@kiran@03062024#EditAuditNcButton - Prevent NC marking if NA is active
        if ($("#is_na_id").val() == 1) {
            return false;
        }
        //end

        if (setNCbuttonActive) {
            //setNCbuttonActive will be true when is_not_ok flag is 1. so in that case Nc will applied
            $(thiselement).addClass("active-icon");
            $("#is_nc_marked").val(1);
        } else if (setNCbuttonActive === false) {
            //setNCbuttonActive will be false when is_not_ok flag is 0. so in that case Nc will removed
            $(thiselement).removeClass("active-icon");
            $("#is_nc_marked").val(0);
        } else {
            //if this function called normally then it will toggle the active-icon class to change button color with red/normal
            $(thiselement).toggleClass("active-icon");
        }

        if ($(thiselement).hasClass("active-icon")) {
            // $("#is_nc_marked").val(1);
            // $('.responsbility-div-normal').show();
            // $('select[name="task_responsibility_id"]').attr("required", true);

            $('.responsbility-div-workflow').hide();
            $('select[name="task_responsibility_id_workflow"]').attr("required", false);
            $('.responsbility-div-normal').show();
            if($('.department-div-normal').data('is-department-wise-nc') == 1){
                $('.department-div-normal').show();
            }
            $('select[name="task_responsibility_id"]').attr("required", true);
            $('#workflow_userids' + question_id).val('');
            $('#workflow_type' + question_id).val('');
            $("#workflow_ncform_id" + question_id).val('');
            $("#workflow_data_div").hide();
            <?php
            if ($audit_data->is_targetdate_required) { //Show target date only when flag is enalbed
            ?>
                $(".targetdate").show();
            <?php
            }
            ?>
            $('.targetdate input[name="task_target_date"]').val("").attr("disabled", false);
            $('#is_nc_marked').val(1);
            checkNCworkflow(question_id, 1,"A");
            
        } else {
            $("#is_nc_marked").val(0);
            $('.responsbility-div-normal').hide();
            $('.department-div-normal').hide();
            $('select[name="task_responsibility_id"]').attr("required", false).val("").trigger("change");
            checkNCworkflow(question_id, "","D");
        }

        $('select[name="task_responsibility_multi_user[]"]').val('');
        $('select[name="task_responsibility_multi_user[]"]').trigger('change');
    }

    function getAnswerValue() {
        let answerInputs = $('.question-ans-options').find('[name]');
        let matchingAnswerInputs = answerInputs.filter(function() {
            return $(this).attr('name').indexOf('answer') !== -1;
        });
        let answerValue;
        if (matchingAnswerInputs.length > 0) {
            let firstInput = matchingAnswerInputs.eq(0);
            if (firstInput.is(':checkbox')) {
                answerValue = firstInput.filter(':checked').map(function() {
                    return this.value;
                }).get().join(', ');
            } else if (firstInput.is(':radio')) {
                let radioName = firstInput.attr('name'); // Get the name of the radio group
                let checkedRadio = $('input[name="' + radioName + '"]:checked');
                answerValue = checkedRadio.val();
            } else {
                answerValue = readEditSelectAnswer(firstInput);
            }
        }
        return answerValue;
    }
</script>

<script type="text/javascript">
    // Maulik @01-05-2024 show selected color in dropdown and responsibility div if notok flag is enabled
    $(document).ready(function() {

        // @mitesh@25042025#is_outrange_nc_enabled
        var numberRange = document.querySelector('#numberidv_<?= $audit_data->fvf_main_field_id; ?>');
        if (numberRange) {
            changeNumberAns(numberRange, 
            {
                is_number_range:<?= $audit_data->is_number_range?$audit_data->is_number_range:0; ?>,
                number_min_range:<?= $audit_data->number_min_range; ?>,
                number_max_range:<?= $audit_data->number_max_range; ?>,
                question_id:<?= $audit_data->fvf_main_field_id; ?>,
                is_targetdate_required:<?= $audit_data->is_targetdate_required; ?>
            });
        }
        // end@mitesh@25042025#is_outrange_nc_enabled

        $('.edit-file').click(function() {
            var $row = $(this).closest('.submission-edit-image-controls, .col-md-8');
            $row.find('.submission-edit-image-actions').hide();
            $row.find('.delete-file').hide();
            $(this).hide();
            $row.find('.upload-image').show();
        });
        $('.cancel-image').click(function() {
            var $row = $(this).closest('.submission-edit-image-controls, .col-md-8');
            $row.find('.upload-image').hide();
            $(this).hide();
            $row.find('.submission-edit-image-actions').show();
            $row.find('.edit-file').show();
            $row.find('.delete-file').show();
        });

        //@mitesh@11082026#AttachmentAtOptionLevel - Apply current option attachment state before other onload handlers
        syncEditOptionAttachmentVisibility();
        syncEditOptionRemarkVisibility();
        bindEditOptionAttachmentEvents();

        //@mitesh@04072024
        $('.dropdownTypeAnswers').each(function() {
            if ($(this).val()) {
                changeDropdown($(this), '<?= $audit_data->fvf_main_field_id; ?>');
            }
        });
        //@mitesh@04072024

        var selectedOption = $('#dropdownAnswerType').find('option:selected');
        if (selectedOption.length) { //@kiran@13052024 - Check Is dropdown answer
            var relAttribute = selectedOption.attr('rel');
            var is_color_flag_Attribute = selectedOption.attr('data-color-flag');
            var enable_color_code_flag_Attribute = selectedOption.attr('data-enable-color');
            if (enable_color_code_flag_Attribute == 1) {
                $('#dropdownAnswerType').next().find('.select2-selection__rendered').css({
                    "background-color": is_color_flag_Attribute,
                    "color": "white"
                });
            } else {
                $('#dropdownAnswerType').next().find('.select2-selection__rendered').css({
                    "background-color": '',
                    "color": "#3f4047"
                });
            }
            if (relAttribute && relAttribute != 0) {
                $('.responsbility-div-normal').show();
                $('select[name="task_responsibility_id"]').attr("required", true);
            } else {
                $('.responsbility-div-normal').hide();
                $('select[name="task_responsibility_id"]').attr("required", false);

            }
            var is_option_remark_required_flag = selectedOption.attr('data-remark-required');
            if (typeof applyEditRemarkRequiredState === 'function') {
                applyEditRemarkRequiredState(is_option_remark_required_flag == 1);
            } else if (is_option_remark_required_flag == 1) {
                $('#AnswerRemarkDiv').show();
            } else {
                $('#AnswerRemarkDiv').hide();
            }
            //@mitesh@11082026#AttachmentAtOptionLevel
            hideShowAttachmentEdit(readEditOptionAttachmentFlag(selectedOption));
        }

        //@mitesh@11082026#AttachmentAtOptionLevel - Sync again after Select2 init from the parent detail page
        syncEditOptionAttachmentVisibility();
        if (typeof syncEditOptionRemarkVisibility === 'function') {
            syncEditOptionRemarkVisibility();
        }
        setTimeout(syncEditOptionAttachmentVisibility, 0);
        setTimeout(function () {
            syncEditOptionAttachmentVisibility();
            if (typeof syncEditOptionRemarkVisibility === 'function') {
                syncEditOptionRemarkVisibility();
            }
        }, 200);
    });
    // end

    //@mitesh@11082026#AttachmentAtOptionLevel - Match audit screen: option json / data-attachment-required / attachmentcheck
    function readEditOptionAttachmentFlag($el) {
        if (!$el || !$el.length) {
            return false;
        }
        var attrFlag = $el.attr('data-attachment-required');
        if (attrFlag === undefined) {
            attrFlag = $el.attr('attachmentcheck');
        }
        if (attrFlag == 1 || attrFlag === true || attrFlag === '1') {
            return true;
        }
        var jsonRaw = $el.attr('jsonobject');
        if (!jsonRaw) {
            return false;
        }
        try {
            var parsed = JSON.parse(jsonRaw);
            return parsed.is_option_attachment_required == 1 || parsed.is_option_attachment_required === true || parsed.is_option_attachment_required == '1';
        } catch (e) {
            return false;
        }
    }

    function readEditOptionRemarkFlag($el) {
        if (!$el || !$el.length) {
            return false;
        }
        var attrFlag = $el.attr('data-remark-required');
        if (attrFlag === undefined) {
            attrFlag = $el.attr('remarkcheck');
        }
        if (attrFlag == 1 || attrFlag === true || attrFlag === '1') {
            return true;
        }
        var jsonRaw = $el.attr('jsonobject');
        if (!jsonRaw) {
            return false;
        }
        try {
            var parsed = JSON.parse(jsonRaw);
            return parsed.is_option_remark_required == 1 || parsed.is_option_remark_required === true || parsed.is_option_remark_required == '1';
        } catch (e) {
            return false;
        }
    }

    function getCurrentEditRemarkCheck() {
        var answerType = '<?= $audit_data->fvf_main_field_type; ?>';
        if (answerType === 'Dropdown') {
            return readEditOptionRemarkFlag($('#dropdownAnswerType option:selected'));
        }
        if (answerType === 'Radio') {
            return readEditOptionRemarkFlag($('input[name="answer"]:checked'));
        }
        if (answerType === 'Checkbox') {
            return $('.checkboxquestion:checked').toArray().some(function (checkbox) {
                return readEditOptionRemarkFlag($(checkbox));
            });
        }
        return false;
    }

    function applyEditRemarkRequiredState(isOptionRemarkRequired) {
        if ($('#is_na_id').val() == 1 || $('#is_not_audited_id').val() == 1) {
            return;
        }
        var $remarkDiv = $('#AnswerRemarkDiv');
        var $remarkField = $('#answerRemark');
        var $star = $('.label_edit_remark_star');
        if (!$remarkDiv.length || !$remarkField.length) {
            return;
        }
        var questionRemarkOn = $remarkDiv.attr('data-question-remark') == 1;
        var questionRemarkRequired = $remarkDiv.attr('data-question-remark-required') == 1;
        var isRequired = isOptionRemarkRequired === true || isOptionRemarkRequired == 1 || isOptionRemarkRequired == '1' || questionRemarkRequired;
        if (isRequired) {
            $remarkDiv.show();
            $remarkField.removeAttr('disabled').attr('required', true).attr('data-is-remark-required', '1').addClass('required');
            $star.text('*');
            syncEditRemarkValidateRule(true);
            return;
        }
        if (questionRemarkOn) {
            $remarkDiv.show();
            $remarkField.removeAttr('disabled').removeAttr('required').attr('data-is-remark-required', '0').removeClass('required');
            $star.text('');
            syncEditRemarkValidateRule(false);
            return;
        }
        $remarkDiv.hide();
        $remarkField.removeAttr('required').attr('data-is-remark-required', '0').removeClass('required');
        $star.text('');
        syncEditRemarkValidateRule(false);
    }

    function syncEditRemarkValidateRule(isRequired) {
        var $form = $('#submitQuestionForm');
        var $remarkField = $('#answerRemark');
        if (!isRequired) {
            clearEditRemarkSubmitError();
        }
        if (!$form.length || !$remarkField.length || !$form.data('validator')) {
            return;
        }
        if (isRequired) {
            $remarkField.rules('add', { required: true });
            return;
        }
        $remarkField.rules('remove', 'required');
    }

    function clearEditRemarkSubmitError() {
        var $err = $('#showErrMsg');
        if ($err.length && $.trim($err.text()) === 'Please enter remark') {
            $err.hide().empty();
        }
        $('#answerRemark').removeClass('error');
        $('#answerRemark-error, label[for="answerRemark"].error').remove();
    }

    function syncEditOptionRemarkVisibility() {
        applyEditRemarkRequiredState(getCurrentEditRemarkCheck());
    }

    function getCurrentEditAttachmentCheck() {
        var answerType = '<?= $audit_data->fvf_main_field_type; ?>';
        if (answerType === 'Dropdown') {
            return readEditOptionAttachmentFlag($('#dropdownAnswerType option:selected'));
        }
        if (answerType === 'Radio') {
            return readEditOptionAttachmentFlag($('input[name="answer"]:checked'));
        }
        if (answerType === 'Checkbox') {
            return $('.checkboxquestion:checked').toArray().some(function (checkbox) {
                return readEditOptionAttachmentFlag($(checkbox));
            });
        }
        return false;
    }

    function bindEditOptionAttachmentEvents() {
        $(document).off('.optionAttachmentEdit');
        $(document).on('change.optionAttachmentEdit select2:select.optionAttachmentEdit', '#dropdownAnswerType', function () {
            var $option = $(this).find('option:selected');
            hideShowAttachmentEdit(readEditOptionAttachmentFlag($option));
            applyEditRemarkRequiredState(readEditOptionRemarkFlag($option));
        });
        $(document).on('change.optionAttachmentEdit', '.question-ans-options input[type="radio"][name="answer"]', function () {
            hideShowAttachmentEdit(readEditOptionAttachmentFlag($(this)));
            applyEditRemarkRequiredState(readEditOptionRemarkFlag($(this)));
        });
        $(document).on('change.optionAttachmentEdit', '.question-ans-options .checkboxquestion', function () {
            hideShowAttachmentEdit(getCurrentEditAttachmentCheck());
            applyEditRemarkRequiredState(getCurrentEditRemarkCheck());
        });
    }

    //@mitesh@11082026#AttachmentAtOptionLevel - Edit modal: option-level first, then question-level enable_attachment (1=Mandatory, 2=Non Mandatory)
    function hideShowAttachmentEdit(attachmentCheck, callFrom) {
        callFrom = callFrom || '';
        var ansId = '<?= $audit_data->fvf_main_ans_id; ?>';
        var attachmentDiv = $('#AnswerAttachmentDiv' + ansId);
        var attachmentField = $('#answer_image' + ansId);
        var attachmentTemp = $('#audit_temp_file_id' + ansId);
        var attachmentPreview = $('#AnswerAttachmentPreview' + ansId);
        var reqStar = $('.label_edit_attachment_' + ansId);

        if (!attachmentDiv.length) {
            return;
        }

        var enableAttachmentVal = parseInt(attachmentDiv.attr('data-enable-attachment') || '0', 10);
        var enableAttachment = enableAttachmentVal > 0;
        var isQuestionAttachmentMandatory = enableAttachmentVal === 1;
        var hasSavedAttachment = attachmentTemp.length && attachmentTemp.val();
        var isOptionAttachmentRequired = (attachmentCheck == 1 || attachmentCheck === true || attachmentCheck == '1');
        setEditAttachmentPreviewVisible(attachmentPreview, hasSavedAttachment);

        if (isOptionAttachmentRequired) {
            attachmentDiv.css('display', 'block');
            if (!hasSavedAttachment) {
                attachmentField.attr('required', true);
                reqStar.text('*');
            } else {
                attachmentField.removeAttr('required');
                reqStar.text('');
            }
            attachmentField.attr('data-is-attachment-required', '1');
            return;
        }

        if (enableAttachment) {
            attachmentDiv.css('display', 'block');
            if (isQuestionAttachmentMandatory && !hasSavedAttachment) {
                attachmentField.attr('required', true);
                reqStar.text('*');
                attachmentField.attr('data-is-attachment-required', '1');
            } else {
                attachmentField.removeAttr('required');
                reqStar.text('');
                attachmentField.attr('data-is-attachment-required', isQuestionAttachmentMandatory ? '1' : '0');
            }
            return;
        }

        attachmentDiv.css('display', 'none');
        attachmentField.removeAttr('required');
        attachmentField.attr('data-is-attachment-required', '0');
        reqStar.text('');
        if (callFrom === '') {
            attachmentField.val('');
            if (!hasSavedAttachment) {
                attachmentTemp.val('');
            }
        }
    }

    function setEditAttachmentPreviewVisible(attachmentPreview, hasSavedAttachment) {
        if (!attachmentPreview.length) {
            return;
        }
        attachmentPreview.css('display', hasSavedAttachment ? 'flex' : 'none');
    }

    function deleteSavedAttachmentEdit(thiselement, ansId) {
        Swal.fire({
            title: 'Are you sure you want to delete this?',
            text: "You won't be able to revert this!",
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            allowOutsideClick: false
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }
            $('#audit_temp_file_id' + ansId).val('');
            $('#answer_image' + ansId).val('');
            $('#preview_ans_attachment_edit_' + ansId).attr('href', 'javascript:void(0)');
            $('#AnswerAttachmentPreview' + ansId).hide();
            $(thiselement).remove();
            if (typeof hideShowAttachmentEdit === 'function' && typeof getCurrentEditAttachmentCheck === 'function') {
                hideShowAttachmentEdit(getCurrentEditAttachmentCheck(), 'onload');
            }
        });
    }

    function syncEditOptionAttachmentVisibility() {
        hideShowAttachmentEdit(getCurrentEditAttachmentCheck(), 'onload');
    }

    function changeDropdown(thiselement, question_id) {
        //@mitesh@11082026#AttachmentAtOptionLevel - Run before getOptionId so Select2/json parse cannot skip it
        hideShowAttachmentEdit(readEditOptionAttachmentFlag($(thiselement).find('option:selected')));
        applyEditRemarkRequiredState(readEditOptionRemarkFlag($(thiselement).find('option:selected')));
        getOptionId(thiselement, 'selected', 'optionid');

        //@mitesh@02072024-get hidden question=>if selected option has value is_parent_question == 1 then call api to get hidden question
        var isParentQuestion = $(thiselement).find('option:selected').data('is-parent-question');
        var selectedOptionId = $(thiselement).find('option:selected').data('optionid');
        var sectionId = $(thiselement).data('section-id');
        getHiddenQuestions(isParentQuestion, question_id, selectedOptionId, sectionId);
        //@end@mitesh@02072024-get hidden question
        try { //@mitesh@21082024
            var is_not_ok_flag = $(thiselement).find('option:selected').attr("rel");
            if (is_not_ok_flag == 1) {
                $('.responsbility-div-workflow').hide();
                $('select[name="task_responsibility_id_workflow"]').attr("required", false);
                $('.responsbility-div-normal').show();
                $('select[name="task_responsibility_id"]').attr("required", true);
                $('#workflow_userids' + question_id).val('');
                $('#workflow_type' + question_id).val('');
                $("#workflow_ncform_id" + question_id).val('');
                $("#workflow_data_div").hide();
                <?php
                if ($audit_data->is_targetdate_required) { //Show target date only when flag is enalbed
                ?>
                    $(".targetdate").show();
                <?php
                }
                ?>
                $('.targetdate input[name="task_target_date"]').val("").attr("disabled", false);
                checkNCworkflow(question_id, is_not_ok_flag,"B");
                $('#is_nc_marked').val(1);
                $(".ncmarked").addClass("active-icon");
            } else {
                $('.responsbility-div-workflow').hide();
                $('select[name="task_responsibility_id_workflow"]').attr("required", false);
                $('#workflow_userids' + question_id).val('');
                $('#workflow_type' + question_id).val('');
                $("#workflow_ncform_id" + question_id).val('');
                $("#workflow_data_div").hide();
                $(".targetdate").hide();
                $('#is_nc_marked').val(0);
                $(".ncmarked").removeClass("active-icon");
            }
        } catch (e) {
            console.log('nc workflow does not exist')
        }
    }

    //@mitesh@04072024-#hidequestion-edit audit answer
    function getHiddenQuestions(isParentQuestion, question_id, selected_option_id, section_id) {
        var hiddenQuestionSelector = $(`.hidden-question-list-${question_id}`);

        hiddenQuestionSelector.html(""); //Empty the html first

        if (isParentQuestion && selected_option_id) {
            $.ajax({
                url: site_url + `admin/web/formviaform/get-hidden-question`,
                type: "POST",
                dataType: 'JSON',
                data: {
                    clone_id: 0,
                    section_id: section_id,
                    question_id: question_id,
                    selected_option_id: selected_option_id,
                    fvf_main_ans_id: '<?= $audit_data->fvf_main_ans_id ?>'
                },
                success: function(res) {
                    if (res.status) {
                        hiddenQuestionSelector.html(res.view);
                        showRemarkInCloneAndDraft(hiddenQuestionSelector);//@mitesh@24072025#NextLevelHiddenQuestionRemark
                        initSubmissionEditSelect2(hiddenQuestionSelector.find('.DynamicSelectHidden'), '--- Select Value ---', {
                            width: 'style'
                        });

                        //@mitesh@02072025#HiddenQuestionDrillDown - For existing answer - Draft or Clone. when Option is autoselected then based on its answer call further function
                        hiddenQuestionSelector.find('.DynamicSelectHidden').each(function(){
                            let selectedValue = $(this).val();
                            if(selectedValue)
                            {   
                                let hiddenDrilldownParam = {
                                    clone_id: "0",
                                    section_id: section_id,
                                    question_id: question_id,
                                    selected_option_id: $(this).find('option:selected').attr("data-opt_question_id"),
                                    rel_option_id: $(this).find('option:selected').attr("data-ans_opt_question_id"),
                                    rel_option_value: $(this).val(),
                                    fvf_main_ans_id: <?= $audit_data->fvf_main_ans_id ?>,
                                    is_open_url: "0",
                                    question_counter: "0"
                                };
                                getNextLevelHiddenQuestion(hiddenDrilldownParam);
                            }
                        });

                        // Bind change event only if the element exists
                        hiddenQuestionSelector.find('.DynamicSelectHidden').on('change', function() {
                            let selectedValue = $(this).val();
                            let hiddenDrilldownParam = {
                                clone_id: "0",
                                section_id: section_id,
                                question_id: question_id,
                                selected_option_id: $(this).find('option:selected').attr("data-opt_question_id"),
                                rel_option_id: $(this).find('option:selected').attr("data-ans_opt_question_id"),
                                rel_option_value: $(this).val(),
                                fvf_main_ans_id: "",
                                is_open_url: "0",
                                question_counter: "0"
                            };
                            getNextLevelHiddenQuestion(hiddenDrilldownParam);//Get Relational Drilldown 
                        });
                    } else {
                        hiddenQuestionSelector.html("");
                    }
                    submissionEditSyncNestedHiddenPanels($('.submission-edit-modal'));
                    //@mitesh@23042025#DateAndSliderInAuditEdit
                    bindSliderJs();
                },
                error: function(jqXHR, exception) {
                    hiddenQuestionSelector.html("");
                    submissionEditSyncNestedHiddenPanels($('.submission-edit-modal'));

                    console.log("Error while fetching hidden question data");
                    console.log(jqXHR);
                }
            });
        }
    }
    //@end@mitesh@04072024-#hidequestion-edit audit answer

    //thisa,id,enable_color_code_flag,is_color_flag, a,is_answer_remark,is_answer_remark_required,is_option_remark_required
    function changeRadio(thiselement, question_id, enable_color_code_flag, is_color_flag, a, is_answer_remark,
        is_answer_remark_required, is_option_remark_required) {
        getOptionId(thiselement, 'checked', 'idname');

        if (is_option_remark_required == '1') {
            applyEditRemarkRequiredState(true);
        } else if (is_option_remark_required == '0') {
            applyEditRemarkRequiredState(false);
            if (is_answer_remark == '0') {
                $('#answerRemark').val('');
            }
        }

        //@mitesh@11082026#AttachmentAtOptionLevel
        hideShowAttachmentEdit(readEditOptionAttachmentFlag($(thiselement)));

        $(thiselement).parents('.question-ans-options').find('.radio-view-button').css('background-color', '#eee');
        $(thiselement).parents('.question-ans-options').find('.radio-view-button').css('color', '#000');
        $(thiselement).closest('.radio-view-button').css('color', '#fff');
        if (enable_color_code_flag == '1' && is_color_flag != '') {
            $(thiselement).closest('.radio-view-button').css('background-color', is_color_flag);
        } else {
            $(thiselement).closest('.radio-view-button').css('background-color', '#000');
        }

        $('.responsbility-div-normal').hide();
        $('select[name="task_responsibility_id"]').attr("required", false);

        $('.targetdate').hide();
        $('#is_nc_marked').val('0');
        $(".ncmarked").removeClass("active-icon"); //#@mitesh@30052025#EditAuditNcButton
        var is_notok_flag = $(thiselement).attr("rel");
        var is_targetdate_required = $(thiselement).attr("targetDate");
        if (is_notok_flag && is_notok_flag == 1) {
            $('#is_nc_marked').val('1');
            $('.responsbility-div-normal').show();
            let setNCbuttonActive = true;
            ncCheck(thiselement,false,setNCbuttonActive);//#@mitesh@30052025#EditAuditNcButton
            $('select[name="task_responsibility_id"]').attr("required", true);

            if (is_targetdate_required == '1') {
                $('.targetdate').show();
            }
            return;
        }

        if (is_notok_flag != 1)
        {
            //$(thisnc).removeClass('active-icon');
            let setNCbuttonActive = false;
            ncCheck(thiselement,false,setNCbuttonActive);//#@mitesh@30052025#EditAuditNcButton
        }

        try {
            //checkNCworkflow(question_id,'','B');
        } catch (e) {
            console.log('nc workflow does not exist')
        }
    }

    function getOptionId(thiselement, type, attrName = 'idname') {
        var selected_option_id = '';
        var selected_radiovalue = '';
        var selected_option_jsonobject = ''; // Initialize selected_option_jsonobject
        if (type == 'selected') {
            selected_option_id = $(thiselement).find('option:selected').attr(attrName);
            selected_option_jsonobject = $(thiselement).find('option:selected').attr('jsonobject');
            $('#fvf_main_field_jsonobject').val(selected_option_jsonobject);
            var selectedOption = $(thiselement).find("option:selected");

            //@mitesh@11082026#AttachmentAtOptionLevel - Apply before JSON.parse so a bad jsonobject cannot skip attachment
            if (currentQnAnswerType == 'Dropdown') {
                hideShowAttachmentEdit(readEditOptionAttachmentFlag(selectedOption));
            }

            //@kiran@13052024 - Check dropdown answer type
            if (selected_option_jsonobject) {
                var jsonValue = selected_option_jsonobject;
                var jsonObject = JSON.parse(jsonValue);

                if (jsonObject.enable_color_code_flag == "1") {
                    $('#dropdownAnswerType').next().find('.select2-selection__rendered').css({
                        "background-color": jsonObject.is_color_flag,
                        "color": "white"
                    });
                } else {
                    $('#dropdownAnswerType').next().find('.select2-selection__rendered').css({
                        "background-color": '',
                        "color": "#3f4047"
                    });
                }
            }
            // var is_notok_flag = $(thiselement).attr("rel");
            var is_notok_flag = $(thiselement).find('option:selected').attr('rel');
            if (!is_notok_flag || is_notok_flag === "" || is_notok_flag == 0) {
                $('.responsbility-div-normal').hide();
                $('select[name="task_responsibility_id"]').attr("required", false);
                $('.department-div-normal').hide();
                $('select[name="task_department_id"]').attr("required", false);

                $('#is_nc_marked').val('0');
            } else {
                $('.responsbility-div-normal').show();
                $('select[name="task_responsibility_id"]').attr("required", true);
                $(thiselement).closest('.question-ans-options').find('.department-div-normal').data('isDepartmentWiseNc') == 1 ? $(thiselement).closest('.question-ans-options').find('.department-div-normal').show() : $(thiselement).closest('.question-ans-options').find('.department-div-normal').hide();
                $(thiselement).closest('.question-ans-options').find('.department-div-normal').data('isDepartmentWiseNc') == 1 ? $('select[name="task_department_id"]').attr("required", true) : $('select[name="task_department_id"]').attr("required", false);
                $(thiselement).closest('.question-ans-options').find('select[name="task_responsibility_id"]').val('');
                $(thiselement).closest('.question-ans-options').find('select[name="task_responsibility_id"]').trigger('change');
                $(thiselement).closest('.question-ans-options').find('select[name="task_responsibility_multi_user[]"]').val('');
                $(thiselement).closest('.question-ans-options').find('select[name="task_responsibility_multi_user[]"]').trigger('change');

                $('#is_nc_marked').val('1');
            }

            // answer remark div
            if (currentQnAnswerType == 'Dropdown') { //@kiran@13052024 - Check dropdown answer type
                applyEditRemarkRequiredState(readEditOptionRemarkFlag($(thiselement).find('option:selected')));
            }
        }
        if (type == 'checked') {
            selected_option_id = $(thiselement).parent().parent().find('input:checked').map(function() {
                return $(this).attr(attrName);
            }).get().join(',');

            selected_radiovalue = $(thiselement).parent().parent().find('input:checked').map(function() {
                return $(this).attr('radiovalue');
            }).get().join(',');

        }
        if (type == 'selected' && editOptionValueUsesChosenId()) {
            var $clickedOption = editSelectClickedOption ? $(editSelectClickedOption) : $();
            editSelectClickedOption = null;
            var chosenId = readPositiveOptionId($clickedOption);
            if (!chosenId) {
                chosenId = readPositiveOptionId($(thiselement).find('option:selected'));
            }
            writeEditOptionIdentity(chosenId);
            return;
        }
        $('#fvf_main_field_option_id').val(selected_option_id);
        $('#fvf_main_field_option_value').val(selected_radiovalue);
    }

    function keepEnteredNumberText(rawValue) {
        var value = rawValue == null ? '' : String(rawValue);
        if (value === '' || value === '-' || value === '.' || value === '-.' || value === '+') {
            return value;
        }
        if (/^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/.test(value)) {
            return value;
        }
        var negative = value.charAt(0) === '-';
        var body = negative ? value.slice(1) : value;
        body = body.replace(/[^\d.]/g, '');
        var dotIndex = body.indexOf('.');
        if (dotIndex !== -1) {
            body = body.slice(0, dotIndex + 1) + body.slice(dotIndex + 1).replace(/\./g, '');
        }
        return (negative ? '-' : '') + body;
    }

    function trimTrailingNumberZeros(rawValue) {
        var value = rawValue == null ? '' : String(rawValue);
        if (!/^[+-]?\d+\.\d+$/.test(value)) {
            return value;
        }
        return value.replace(/(\.\d*?)0+$/, '$1').replace(/\.$/, '');
    }

    $(document).on('blur', 'input[name="answer"][inputmode="decimal"]', function () {
        var trimmedNumber = trimTrailingNumberZeros($(this).val());
        if (trimmedNumber !== $(this).val()) {
            $(this).val(trimmedNumber);
        }
    });

    function changeNumberAns(thiselement, json_object) {
        var question_id = json_object.question_id;
        var current_val = keepEnteredNumberText($(thiselement).val());
        if (current_val !== $(thiselement).val()) {
            $(thiselement).val(current_val);
        }
        if (thiselement && thiselement.setCustomValidity) {
            var enteredNumberComplete = current_val === '' || /^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/.test(current_val);
            thiselement.setCustomValidity(enteredNumberComplete ? '' : 'Enter a valid number.');
        }
        
        // @mitesh@25042025#is_outrange_nc_enabled
        var is_outrange_nc_enabled = $(thiselement).attr('is_outrange_nc_enabled');
        var is_remark_outrange = $(thiselement).attr('is_remark_outrange');

        //@mitesh@02052025#ShowRemarkBugInAuditEdit
        var showRemark = "<?=$is_answer_remark?>";

        if(is_remark_outrange == 1 || showRemark == "") //@mitesh@02052025#ShowRemarkBugInAuditEdit
        {
            $("#AnswerRemarkDiv").show();
            $("#answerRemark").attr("required",true);
        }
        else
        {
            $("#AnswerRemarkDiv").hide();
            $("#answerRemark").removeAttr("required");
        }
        // end@mitesh@25042025#is_outrange_nc_enabled
        
        $(thiselement).attr('style', 'border-color:lightgray !important');
        $('.responsbility-div-normal').hide();
        $('select[name="task_responsibility_id"]').attr("required", false);

        $('.targetdate').hide();
        $('#is_nc_marked').val('0');

        if (json_object.is_number_range && (current_val < json_object.number_min_range || current_val > json_object
                .number_max_range)) {
            $(thiselement).attr('style', 'border-color:red !important');
            
            // @mitesh@25042025#is_outrange_nc_enabled = is_outrange_nc_enabled == 1 condition added
            if(is_outrange_nc_enabled == 1)
            {
                $('#is_nc_marked').val('1');
                $('.responsbility-div-normal').show();
                $('select[name="task_responsibility_id"]').attr("required", true);

                if (json_object.is_targetdate_required == '1') {
                    $('.targetdate').show();
                }
            }
        }

        try {
            checkNCworkflow(question_id,'',"C");
        } catch (e) {
            console.log('nc workflow does not exist')
        }
    }
</script>

<script type="text/javascript">
    function autoResize(thiselement) {
        thiselement.style.height = 'auto'; // Reset the height to auto
        thiselement.style.height = thiselement.scrollHeight + 'px'; // Set the height based on the content
    }
</script>

<script type="text/javascript">
    function imgRadioClicked(thisa, id, enable_color_code_flag, is_color_flag, a, is_answer_remark,
        is_answer_remark_required, is_option_remark_required) {
        console.log('check')
        // debugger;
        var spanid = '#color_code_' + id + '_' + enable_color_code_flag + '_' + a;
        var colordata = 'outline: 2px solid ' + is_color_flag + ' !important';

        var colorvalchangeid = $("#colorvalchangeinfo").val();
        $("#colorvalchangeinfo").val(spanid);
        $(thisa).prev().attr('checked', true);
        var thisb = $(thisa).prev();
        changeRadio(thisb, id, enable_color_code_flag, is_color_flag, a, is_answer_remark, is_answer_remark_required,
            is_option_remark_required);
        console.log("data");
        $(colorvalchangeid).attr('style', 'outline: 2px solid black !important');
        if ((enable_color_code_flag == '1') && ($(thisa).is(':checked'))) {
            console.log('hii');
            $(spanid).attr('style', 'outline: 2px solid black !important');
            return 1;
        } else {
            $(spanid).attr('style', colordata);
            return 1;
        }
    }
</script>

<script>
    // @Nilesh@24032026#RNCButton
    <?php if ($audit_data->is_rnc_ans == '1') { ?>
        isRNCMarked($('.RNCAuditMarked'), '<?= $audit_data->fvf_main_ans_id ?>');
    <?php } ?>
    <?php if ($audit_data->is_na_ans == '1') { ?>
        isNAMarked($('.NAMarked'), '<?= $audit_data->fvf_main_ans_id ?>');
    <?php } ?>

    // @mitesh@24022026#NotAuditedButton
    <?php if ($audit_data->is_not_audited_ans == '1') { ?>
        isNotAuditedMarked($('.NotAuditedMarked'), '<?= $audit_data->fvf_main_ans_id ?>');
    <?php } ?>
</script>

<!-- @mitesh@04072024 -->
<script>
    /*
    *Commented by @mitesh@05022024 as its new version added in common_js file
    function checkboxcheckedoptionquestion(thisa, id) {
        var id1 = ".checkboxquestionopquestion" + id;
        var data = $(thisa).parents('.question-ans-options').find(id1 + ':checked').map(function() {
            return this.value;
        }).get().join(',');
        $(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn" + id).val("");
        $(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn" + id).val(data);
    }*/

    function cloneNumberValue(question_id, value = "") {
        // Clone the first input field and clear its value
        var clone = $(".answer_number_field_" + question_id).first().clone().val(value);

        // Create a remove button
        var removeButton = $('<i style="float: left; cursor: pointer;transform: scale(1.3);top: 15px;position: relative;" class="fa fa-close ml-3 remove_textbox"></i>');

        // Create a wrapper div for the cloned input and remove button
        var wrapperDiv = $('<div class="input-group mb-2"></div>');

        // Append the cloned input and remove button to the wrapper div
        wrapperDiv.append(clone).append(removeButton);

        // Append the wrapper div to the container
        $('#AnswerNumberFieldDiv' + question_id).append(wrapperDiv);

        // Number value alpha-numeric validation
        var numberType = clone.data('number-type');
        if (numberType == 2) {
            clone.attr('type', 'text');
        }

        // Attach click event to the remove button
        removeButton.on('click', function() {
            wrapperDiv.remove();
        });
    }

    //Datepicker for Target Date in case of not ok flag to specific option
    $(document).on('focus', '.m_datepicker_targetdate', function() {
        $(this).datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose: true
        })
    });

    $(function() {
        $(".delete-file").off('click').on('click', function() {
            var currentImage = $(this).closest('.col-md-8').find('input[name="answer_image"]').attr('data-current-img');
            let currentAnswer = $("input[name=answer]").val();

            // Show SweetAlert2 confirmation dialog
            Swal.fire({
                title: ' ',
                html: '<span class="dfos-confirm-badge">Remove attachment</span><p class="dfos-confirm-title">Are you sure?</p><p class="dfos-confirm-text">Do you want to <strong>remove</strong> this?</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel',
                buttonsStyling: false,
                customClass: {
                    popup: 'dfos-confirm-popup',
                    confirmButton: 'dfos-confirm-btn dfos-confirm-btn--primary',
                    cancelButton: 'dfos-confirm-btn dfos-confirm-btn--cancel'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the deletion logic if the user confirms
                    let newAnswer = currentAnswer.split(',').filter(function(file) {
                        return file !== currentImage;
                    }).join(',');

                    $("input[name=answer]").val(newAnswer);
                    $(this).closest('.col-md-8').find('input[name="answer_image"]').attr('data-current-img', "").val("");

                    // Optionally, hide or remove the image preview or any other related UI
                    $(this).closest('.col-md-8').find('img').hide(); // Hide the image preview, if any
                    //Swal.fire('Removed!', 'The image has been removed.', 'success');
                    if ($(this).attr("data-field-type") == "Attachment") {
                        $(this).closest('.col-md-8').siblings('.view_uploaded_file').html("No Attachment");
                    } else {
                        $(this).closest('.col-md-8').siblings('.view_uploaded_file').find('img').attr('src', '<?= site_url('assets/app/media/img/no_image1.png') ?>');
                    }
                    $(this).hide();
                } else {
                    // Optionally, you can notify the user if they cancel
                    //Swal.fire('Cancelled', 'The image was not removed.', 'info');
                }
            });
        });


    });

    $(document).on('click', '.refreshIcon', function() {
        var questionType = $(this).data('type');//@mitesh@21042026

        var currentTime = new Date();
        var hours = currentTime.getHours().toString().padStart(2, '0');
        var minutes = currentTime.getMinutes().toString().padStart(2, '0');
        var seconds = currentTime.getSeconds().toString().padStart(2, '0');
        var formattedTime = hours + ':' + minutes + ':' + seconds;
        var formattedDate = currentTime.getFullYear() + '-' + (currentTime.getMonth() + 1).toString().padStart(2, '0') + '-' + currentTime.getDate().toString().padStart(2, '0');
        var formattedDateTime = formattedDate + ' ' + hours + ':' + minutes;
        const $timeInput = $(this).closest('.question-ans-options').find('[name="answer"]');
        $timeInput.val(formattedTime);

        if(questionType == 'time') {
            // Set the time to current time
            $timeInput.timepicker('setTime', formattedTime);

            // If timepicker is initialized, update it properly
            if($timeInput.data('timepicker')) {
                // Destroy and reinitialize with proper format
                $timeInput.timepicker('remove');
                
                // Reinitialize with 24-hour format
                $timeInput.timepicker({
                    showMeridian: false, // Force 24-hour format
                    showSeconds: false, //@kiran@26022026#secondsselectionhide - set false 
                    minuteStep: 1,
                    //secondStep: 1, //@kiran@26022026#secondsselectionhide - commented
                    autoclose: true
                }).timepicker('setTime', formattedTime);
            }
            
            // Trigger events
            $timeInput.trigger('change');
            $timeInput.trigger('changeTime');
        } else if(questionType == 'date') {
            $timeInput.val(formattedDate);
            // console.log("Refreshing Date for Question ID:", questionId, "Formatted Date:", formattedDate);
        } else if(questionType == 'datetime') {
            $timeInput.val(formattedDateTime);
            // console.log("Refreshing DateTime for Question ID:", questionId, "Formatted DateTime:", formattedDateTime);
        }
    });
</script>
<!-- @mitesh@04072024 -->

<script>
    function getTaskUsersByDepartment(element) {
        var department = $(element).val();
        var isMultiNcUserSelection = $(element).data('multi-nc-user-selection');
        var allUsers = <?= json_encode($apidata_responsbility) ?>;
        if (!allUsers) {
            allUsers = [];
        }
        var users = allUsers.filter(function(user) {
            return user.department == (department == 'NA' ? '' : department);
        });
        // var options = '<option value="" disabled>--- Select Responsbility ---</option>'; //@mitesh@07042026 - Line commnted and let initial value of option set as blank so it cannot get selected when user select only one value
        var options = '';
        if(isMultiNcUserSelection == 1) {
            options += '<option value="0">All</option>';
        }
        $.each(users, function(index, user) {
            options += '<option value="' + user.user_id + '">' + user.name + '</option>';
        });
        $(".UserSelect").html(options);
        initSubmissionEditSelect2($('.UserSelect'), 'Select Responsbility User');

        $('select[name="task_responsibility_multi_user[]"]').val('');
        $('select[name="task_responsibility_multi_user[]"]').trigger('change');
    }
    // select all option for multi select dropdown
    $(document).on('change', '.UserSelect', function() {
        var isMultiNcUserSelection = $(this).data('is-multiple');
        if(isMultiNcUserSelection == 1) {
            if (this._selectingAll) return;
            var vals = $(this).val() || [];
            var selectedUsers = $(this).val();
            if (vals.indexOf('0') !== -1) {
                var allUserValues = [];
                $(this).find('option').each(function() {
                    if (this.value !== '0' && this.value !== "") {
                        allUserValues.push(this.value);
                    }
                });
                this._selectingAll = true;
                $(this).val(allUserValues).trigger('change');//Commented by @mitesh@07042026
                this._selectingAll = false;
                selectedUsers = allUserValues;
            }
            var isMultiNcUserSelection = $('[name="task_department_id"]').data('multi-nc-user-selection');
            //console.log(isMultiNcUserSelection);
            // update workflow_userids with this selected users
            var workflow_userids = selectedUsers;
            //console.log(workflow_userids.join(','));
            if(isMultiNcUserSelection == 1 && workflow_userids.length >= 1) {
                $('#workflow_userids').val(workflow_userids.join(','));
                $('#workflow_type').val(6); //changed from 1 to 6 workflow type @kiran@01042026#multiuserResponsiblitykiran
            } else {
                $('#workflow_userids').val('');
            }
        }
        else
        {
            let selectedElement = $(this).attr('name');
            if(selectedElement == 'task_responsibility_id')
            {
                $("select[name=task_responsibility_id_workflow]").val("");
            }
        }
    });
</script>

<?php
#@mitesh@05022024
$this->load->view('form_via_form/webaudit/main/v3/common_jscode');
$this->load->view("form_via_form/webaudit/main/v3/question_form_css");
?>