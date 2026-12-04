<style type="text/css">
    .form_data {
        top: 9px !important;
    }

    .main_form_accordian {
        border: 2px solid #e7dcdc !important;
    }

    .AuditView {
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
        z-index: 10;
        border-radius: 0;
        text-align: center;
    }

    .disabledbutton {
        pointer-events: none;
        opacity: 0.4;
    }

    .AuditView>p {
        font-size: 13px;
    }

    .m-select2 {
        width: 100%;
    }

    .infoIcon, .refreshIcon {
        font-size: 25px;
        float: right;
        cursor: pointer;
        font-weight: bold;
        color: #aba6a6;
    }

    .deleteIcon {
        font-size: 25px;
        float: right;
        cursor: pointer;
        font-weight: normal;
        color: #e86d6d;
        margin-right: 1%;
    }

    .closeiconimage {
        position: relative;
        font-size: 20px;
        cursor: pointer;
        float: right;
        top: 5px;
        right: 16%;
        color: #a93f3f;
    }

    .delete-upload-img {
        border: 1px solid grey;
        padding: 3px;
        width: 150px;
        margin: 3px;
    }

    .slider {
        width: 100% !important;
    }

    .repeatSecBorder {
        border: 1px solid lightgrey;
    }

    .slider .tooltip.bs-tooltip-bottom {
        display: none !important;
    }

    .bs-tooltip-bottom {
        display: none !important;
    }

    .question-div {
        width: 100%;
        box-shadow: 0px 0px 4px -1px;
        padding: 12px 20px;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .section-div {
        box-shadow: 0px 0px 3px 2px #00000026;
        padding-top: 8px;
        padding-bottom: 10px;
        margin-bottom: 10px;
        border-radius: 10px;
    }

    .sectionQuestions {
        margin: 10px;
        padding: 5px;
        border-radius: 5px;
        padding-top: 15px;
    }

    .section-name {
        color: #FFFFFF;
        background: rgb(56 97 176);
        margin-bottom: 10px;
        margin-left: 8px;
        margin-right: 8px;
        margin-top: 0;
        padding: 8px 10px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: nowrap;
        gap: 10px;
        border-radius: 7px;
    }

    /* //@mitesh@16072026#mainSectionTopGap - Main-only section (no parent header above): keep blue bar off the card top edge */
    .section-div > .section-name:first-child {
        margin-top: 2px;
    }

    .section-name__content {
        min-width: 0;
        flex: 1 1 auto;
        display: flex;
        align-items: flex-start;
    }

    .section-name .form-label {
        margin-bottom: 0;
        width: 100%;
        display: block;
    }

    /* //@mitesh@16072026#sectionNameNaWrap - Icon + text on one row; long text wraps beside image and under NA button */
    .section-name .form-label strong,
    .section-name .form-label .section-name__title {
        display: flex;
        align-items: flex-start;
        flex-wrap: nowrap;
        gap: 8px;
        width: 100%;
        word-break: break-word;
        line-height: 1.4;
    }

    .section-name .section-name__icon-link,
    .section-name .section-name__icon-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        align-self: flex-start;
        margin: 0;
        padding: 0;
        line-height: 1;
        margin-top: 3px;
    }

    .section-name .section-name__icon-link {
        margin-left: 0 !important;
    }

    .section-name .section-name__icon-dot {
        font-size: 8px;
        width: 10px;
        min-width: 10px;
        height: 10px;
        text-align: center;
        margin-top: 5px;
    }

    .section-name .sectionInfoIcon {
        display: block;
        width: 18px;
        height: 18px;
        object-fit: cover;
        border-radius: 50%;
    }

    .section-name .section-name__text {
        flex: 1 1 auto;
        min-width: 0;
        max-width: 100%;
        line-height: 1.4;
        display: block;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    /* //@mitesh@07072026#sub_sectionCloneStrip - White pill badge for parent main section name on clone/closure screen */
    .section-name__main-pill {
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        color: rgb(56 97 176);
        font-size: 12px;
        font-weight: 700;
        padding: 4px 12px;
        margin-top: 2px;
        border-radius: 999px;
        line-height: 1.3;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
    }

    /* //@mitesh@07072026#sub_sectionCloneStrip - Sub-section label text beside main-section pill on clone screen */
    .section-name__sub {
        font-size: 14px;
        font-weight: 700;
        color: #ffffff;
    }

    .RadioDiv {
        width: 100%;
    }

    .RadioDiv>div>label {
        float: left;
        font-size: 15px;
        width: max-content !important
    }

    .RadioDiv>div>input {
        height: 20px;
        width: 20px;
        margin-left: 4px;
    }

    .icon-flag {
        background: lightgrey;
        padding: 0px 12px 3px 12px;
        border: 1px solid lightgrey;
        font-size: 14px;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 5px;
        line-height: 30px;
        padding-top: 5px;
    }

    .preview-section-counts {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .preview-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 60px;
        padding: 7px 10px;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.2;
        font-weight: 500;
        border: 1px solid transparent;
    }

    .preview-count-badge .count-label {
        font-weight: 700;
    }

    .preview-count-badge .count-value {
        color: #344054;
        font-weight: 600;
    }

    .preview-count-rnc {
        color: #0d6efd;
        background: #e9f2ff;
        border-color: #cfe2ff;
    }

    .preview-count-na {
        color: #fd7e14;
        background: #fff0e4;
        border-color: #ffe0c7;
    }

    .preview-count-total {
        color: #198754;
        background: #e8f7ed;
        border-color: #c9ebd6;
        margin-left: auto;
    }

    .preview-tag-score-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        flex-wrap: wrap;
        gap: 8px;
        margin: 2px 0 14px 0;
    }

    .preview-tag-score-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e4e7ec;
        color: #344054;
        font-size: 13px;
        line-height: 1.2;
    }

    .preview-tag-score-item .tag-label {
        font-weight: 700;
        color: #2563eb;
    }

    .preview-tag-score-item .tag-value {
        font-weight: 600;
        color: #101828;
    }

    .question-flags-icons {
        margin-top: 10px;
        /* margin-left: 10px; */
        display: inline-flex;
        width: 100%;
    }

    .active-icon {
        background: #f00a1d;
        border: 1px solid #f00a1d;
        color: #fff;
    }

    .active-icon-green {
        background: #47951f;
        border: 1px solid #47951f;
        color: #fff;
    }

    .improvement-flag {
        width: 36px;
        text-align: center;
    }

    .range_sliderdiv {
        min-height: 20px;
        padding: 19px;
        margin-bottom: 20px;
        background-color: #f5f5f5;
        border: 1px solid #e3e3e3;
        border-radius: 4px;
        -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05);
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05);
    }

    .slider.slider-horizontal {
        width: 100%;
    }

    .tooltip {
        opacity: 1;
    }

    .m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 250px;
        border: 2px solid #CCCCCC;
    }

    .material-qtylabel {
        font-weight: bold;
        margin-bottom: -5px;
        font-size: 14px;
    }

    .DynamicSelect {
        width: 100% !important;
    }

    .infraselection .select2-container {
        width: 100% !important;
    }

    .infraselection .select2-container--default .select2-selection--single {
        min-height: 40px;
        height: auto;
        line-height: 1.25;
        position: relative;
    }

    .infraselection .select2-container--default .select2-selection--single .select2-selection__rendered {
        display: block;
        line-height: 1.25;
        padding: 0.65rem 1.25rem;
    }

    .infraselection .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50%;
        transform: translateY(-50%);
        height: auto;
        margin-top: 0;
    }

    .select2-search--dropdown .select2-search__field {
        width: 100% !important;
        padding: 6px 8px;
        box-sizing: border-box;
    }

    .img-delete-icon {
        border: 1px solid grey;
        vertical-align: top;
        padding: 4px;
        cursor: pointer;
    }

    .repeatCount {
        background: #9b2929;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
    }

    .repeatCountBtn {
        padding: 5px 10px;
        margin-left: 10px;
        background: #9b2929;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
    }

    .icon-flag-new {
        background: lightgrey;
        padding: 0 10px;
        border: 1px solid lightgrey;
        font-size: 14px;
        border-radius: 5px;
        cursor: pointer;
        margin-left: 5px;
        line-height: 30px;
        padding-top: 5px;
    }

    .select2-dropdown {
        z-index: 100000;
    }

    .form_data {
        top: 50px;
        position: relative;
    }

    .open_url_back_btn.audit-flow-back-btn,
    a.audit-flow-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        float: left;
        margin: 0 12px 8px 0;
        padding: 5px 12px;
        min-height: 32px;
        border-radius: 6px;
        border: 1px solid #5570F1;
        background: transparent;
        color: #5570F1;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.2;
        text-decoration: none;
        text-transform: none;
        box-shadow: none;
        cursor: pointer;
    }

    .open_url_back_btn.audit-flow-back-btn:hover,
    a.audit-flow-back-btn:hover,
    a.audit-flow-back-btn:focus {
        background: rgba(85, 112, 241, 0.06);
        border-color: #5570F1;
        color: #4461E8;
        text-decoration: none;
    }

    .audit-flow-back-btn .activity-detail-back-btn__chev {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
    }

    .main_form_title {
        text-align: center;
        font-size: 15px;
        word-wrap: break-word;
    }

    /* //@mitesh@08072026#sub_sectionTitleParent - Parent section name (left) and Total Score (right) on one row */
    .audit-title-score-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: nowrap;
        text-align: left;
        margin-top: 1rem !important;
        margin-bottom: 0.25rem;
    }
    .audit-title-score-row__left {
        min-width: 0;
        flex: 1 1 auto;
        max-width: calc(100% - 160px);
    }
    .audit-title-score-row__right {
        flex: 0 0 auto;
        margin-left: auto;
        text-align: right;
        white-space: nowrap;
    }
    .audit-parent-section-title {
        display: inline-flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        max-width: 100%;
        font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: 0.01em;
        line-height: 1.35;
        color: #1E3A8A;
        padding: 8px 12px;
        border-radius: 7px;
        border: 1px solid #BFDBFE;
        background: #EFF6FF;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .audit-parent-section-title__text {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .audit-parent-section-title.is-collapsed .audit-parent-section-title__text {
        -webkit-line-clamp: 1;
        line-clamp: 1;
    }
    .audit-parent-section-title.is-expanded .audit-parent-section-title__text {
        -webkit-line-clamp: unset;
        line-clamp: unset;
        display: block;
    }
    .audit-parent-section-title__toggle {
        border: 0;
        background: transparent;
        color: #1D4ED8;
        font-size: 11.5px;
        font-weight: 700;
        padding: 0;
        line-height: 1.2;
        cursor: pointer;
        text-decoration: underline;
    }
    .audit-parent-section-title__toggle:hover,
    .audit-parent-section-title__toggle:focus {
        color: #1E40AF;
        outline: none;
    }

    /* //@mitesh@16072026#cloneMainSectionHeader - Main section label above each sub-section on clone/closure list */
    .clone-main-section-header {
        width: 98.5%;
        margin: 2px 8px 8px 8px !important;
    }

    .clone-main-section-header .audit-parent-section-title__text {
        white-space: normal;
        display: block;
        word-break: break-word;
    }

    .audit-total-score-label {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: 0.01em;
        line-height: 1.3;
        color: #475569;
        word-break: break-word;
        padding: 9px 12px;
        border-radius: 7px;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        font-variant-numeric: tabular-nums;
    }
    .audit-total-score-label #totalscorevalue {
        color: #0F172A;
        font-weight: 700;
        margin-left: 2px;
    }

    @media (max-width: 767px) {
        .audit-title-score-row {
            flex-wrap: wrap;
            align-items: stretch;
        }
        .audit-title-score-row__left {
            max-width: 100%;
            flex: 1 1 100%;
        }
        .audit-title-score-row__right {
            flex: 1 1 100%;
            margin-left: 0;
            text-align: left;
        }
        .audit-total-score-label {
            width: 100%;
            justify-content: flex-start;
        }
        .section-name {
            flex-wrap: nowrap;
        }
        .section_na_btn {
            margin-left: 0;
            flex: 0 0 auto;
        }
    }

    .question_title {
        width: 100%;
        text-align: left;
        color: black;
    }

    .question-info {
        padding-left: 17px !important;
    }

    .section-delete-btn {
        padding: 3px 8px;
        margin-bottom: 8px;
        border-radius: 14px;
    }

    .color-danger {
        background-color: #cb4242 !important;
        color: white
    }

    .close {
        line-height: normal !important;
        cursor: pointer;
    }

    .swal2-icon-show {
        font-size: 15px !important;
    }

    .remove_btn {
        float: left;
        cursor: pointer;
        transform: scale(1.3);
        top: 15px;
        position: relative;
    }

    .answser_image_input {
        width: 93%;
        float: left;
    }

    .cursor-pointer {
        cursor: pointer
    }

    .video-div {
        border: 2px solid lightgrey;
        padding: 5px;
    }

    .fs-30 {
        font-size: 30px;
    }

    .camera-img-preview {
        flex-wrap: wrap;
        display: inline-flex;
    }

    .imagepreviewdiv {
        margin-top: 25px
    }

    .checkbox-cls {
        width: 100%;
        display: flex;
        align-items: center;
        margin-top: 6px;
    }

    .checkbox-wh {
        width: 20px;
        height: 20px;
    }

    .hidden-w-2 {
        width: 2%;
        margin-left: 10px;
        text-align: center;
    }

    /* Radio CSS */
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

    /* Radio CSS Ends */

    .image-container {
        position: relative;
        display: inline-block;
        margin-top: 10px;
    }

    .img_preview {
        cursor: pointer;
        display: block;
        height: 68px;
        margin-bottom: 10px;
        float: left
    }

    .delete-icon {
        position: inherit;
        top: -9px;
        right: 13%;
        height: 20px;
        float: right;
        background-color: rgba(255, 0, 0, 0.7);
        color: white;
        padding: 5px;
        cursor: pointer;
        border-radius: 50%;
        font-size: 12px;
        line-height: 10px;
    }

    .attachment-container {
        align-items: center;
        display: flex;
        margin-top: 5px;
    }

    .attachment-container a {
        margin-right: 10px;
        /* Adjust space between link and icon */
    }

    .delete-attachment-icon {
        cursor: pointer;
        font-size: 12px;
        font-weight: bold;
        color: white !important;
        border-radius: 50%;
        background-color: #ff5268; /* vibrant pinkish red */
        height: 24px;
        width: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 1px;
        text-align: center;
        vertical-align: middle;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        transition: background-color 0.2s, transform 0.1s;
    }
    .delete-attachment-icon:hover {
        background-color: #e03b54;
    }

    .delete-saved-attachment-icon {
        cursor: pointer;
        font-size: 12px;
        font-weight: bold;
        color: white !important;
        border-radius: 50%;
        background-color: #ff5268;
        height: 24px;
        width: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 1px;
        padding: 0px;
        vertical-align: middle;
        border: none;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        transition: background-color 0.2s, transform 0.1s;
    }
    .delete-saved-attachment-icon:hover {
        background-color: #e03b54;
    }

    .swal-img {
        margin-top: 8px;
        height: 68px;
    }

    .camera-delete-icon {
        top: -5px !important;
        right: 7% !important;
    }

    .sub-label {
        font-size: 12px;
    }

    .error {
        margin: 0px !important;
    }

    .checkbox-cls .error {
        padding-left: 15px;
    }

    .req-star {
        color: red;
        vertical-align: text-top;
    }

    .swal_a {
        font-size: 13px;
    }

    .view_attachment{
        vertical-align: bottom;
    }

    .hidden_question_error{
        color:red;
        font-size: 14px;
        display: none;
    }

    .sectionInfoIcon{
		width: 16px;
		border-radius: 8px;
		border: 1px solid #f4e7e7;
	}

	.image-preview-a{
		text-decoration: none!important;
        margin-left: 8px;
	}
    
    .select2-container {
        box-sizing: border-box;
        width: 100%;
    }

    .deleteIcon.disabled {
        pointer-events: none;   /* Prevent click */
        opacity: 0.5;           /* Visual indication of being disabled */
        cursor: not-allowed;
    }

    .disableAllInputs, .disableAllInputs span,.disableAllInputs i{
        pointer-events: none !important;   /* Prevent click */
        opacity: 0.9;
        cursor: not-allowed;
    }

    .question-div-disable,.question-div-disable button,.question-div-disable input,.question-div-disable textarea{
        background: #d7d4d4ff !important;
        cursor: not-allowed !important;
    }
    //@mitesh@15062026#MultiUserSecondaryForm - Styles for "Draft Saved By" note shown on read-only draft answers from another user
    .draft-saved-by-note {
        margin-top: 8px;
        padding: 0 12px 4px;
        font-size: 12px;
        line-height: 1.4;
    }
    .draft-saved-by-note__label {
        font-weight: 600;
        color: #6B7280;
    }
    .draft-saved-by-note__name {
        font-weight: 700;
        color: #1E40AF;
        margin-left: 4px;
    }
    /* .question-div-disable input[type="radio"],
    .question-div-disable input[type="checkbox"] {
        accent-color: gray;
    } */

    .disableAllInputs input,
    .disableAllInputs textarea,
    .disableAllInputs button {
        pointer-events: none !important;
        cursor: not-allowed;
    }
    /* === AUDIT PREVIEW MODAL UI IMPROVEMENTS === */
    .audit-preview-modal .modal-header {
        background: #f8fafc;
        border-bottom: 2px solid #e8ecf0;
        padding: 16px 20px;
    }

    .audit-preview-modal .modal-title {
        font-size: 16px;
        font-weight: 700;
        color: #1a3a5c;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .audit-preview-modal .modal-body {
        padding: 16px 20px;
        background: #f4f6f9;
    }

    .audit-preview-modal .modal-footer {
        background: #f8fafc;
        border-top: 1px solid #e8ecf0;
        padding: 12px 20px;
    }

    .audit-preview-modal .modal-dialog {
        max-width: 900px;
        width: 90%;
    }

    .audit-preview-close-btn {
        background: #1a3a5c;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 10px 28px;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.2s;
    }

    .audit-preview-close-btn:hover,
    .audit-preview-close-btn:focus {
        background: #2196f3;
        color: #ffffff;
    }

    .audit-preview-modal .modal-body::-webkit-scrollbar {
        width: 6px;
    }

    .audit-preview-modal .modal-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .audit-preview-modal .modal-body::-webkit-scrollbar-thumb {
        background: #b0bec5;
        border-radius: 10px;
    }

    .audit-preview-modal .modal-body::-webkit-scrollbar-thumb:hover {
        background: #78909c;
    }

    #previewContent {
        background-color: #f4f6f9 !important;
    }

    .audit-section-group {
        background: #ffffff;
        border: 1px solid #e0e6ed;
        border-radius: 10px;
        margin-bottom: 16px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }

    .preview-section-header {
        padding: 10px 12px 8px;
        background: #ffffff;
    }

    .audit-main-sub-stack {
        display: block;
    }

    .audit-main-section-header {
        background: #1a3a5c;
        color: #ffffff;
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 600;
        border-left: 4px solid #4fc3f7;
        border-radius: 6px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 0;
    }

    .audit-section-number-badge {
        width: 22px;
        height: 22px;
        min-width: 22px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.45);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        flex: 0 0 auto;
        margin-top: 1px;
    }

    .audit-main-section-header > .fa {
        flex: 0 0 auto;
        margin-top: 2px;
    }

    .audit-main-section-text {
        flex: 1 1 auto;
        min-width: 0;
        display: block;
        line-height: 1.4;
        word-break: break-word;
        white-space: normal;
    }

    .audit-sub-section-header {
        background: #e8f4fd;
        color: #1a3a5c;
        padding: 10px 16px 10px 24px;
        font-size: 13px;
        font-weight: 600;
        border-left: 3px solid #2196f3;
        margin: 8px 0 0px 0px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .audit-sub-section-text {
        display: inline-block;
        line-height: 1.3;
    }

    .preview-section-body {
        padding: 12px 14px 14px;
        background: #f8fbfd;
    }

    .preview-question-card,
    .audit-question-card {
        background: #ffffff;
        border: 1px solid #e8ecf0 !important;
        border-radius: 8px !important;
        padding: 12px 16px;
        margin: 8px 0;
        transition: box-shadow 0.2s;
    }

    .preview-question-card:hover,
    .audit-question-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .audit-question-label {
        font-size: 13px;
        color: #555;
        font-weight: 500 !important;
        margin-bottom: 8px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .audit-question-number {
        background: #e8f4fd;
        color: #1a3a5c;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 10px;
        min-width: 22px;
        text-align: center;
        line-height: 1.35;
    }

    .audit-answer-box {
        background: #e8f8f5 !important;
        border: 1px solid #b2dfdb !important;
        border-radius: 6px !important;
        padding: 8px 12px;
        font-size: 13px;
        color: #333;
        min-height: 36px;
    }

    .audit-na-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fff3e0;
        color: #e65100;
        border: 1px solid #ffcc80;
        border-radius: 7px;
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 600;
        margin: 8px 0;
    }

    .shadow-xs {
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    /* === END AUDIT PREVIEW MODAL UI IMPROVEMENTS === */
    .refreshIcon{
        margin-right: 10px;
        /* width: 155px; */
        font-size: 13px;
        color: #5c6fe9 !important;
        padding: 6px;
        text-align: justify;
        background-color: #f4f5f8;
        margin-top: -4px;
        border: 1px solid #dadce1;
        margin-bottom: 4px;
    }

    /* @mitesh@02032026#SectionWiseNA */
    /* @mitesh@14072026#sectionNaAlign - Keep Mark All NA aligned to top-right when section title wraps */
    /* @mitesh@16072026#sectionNameNaWrap - Pin NA button to top-right while long title wraps beside section image */
    .section_na_btn{
        margin-right: 0;
        margin-top: 0;
        height: 26px;
        flex: 0 0 auto;
        white-space: nowrap;
        align-self: flex-start;
    }

    /* @mitesh@09032026#CheckboxUiIssueFixing */
    .checkbox-cls{
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 6px;
    }

    .checkbox-cls input[type="checkbox"]{
        flex: 0 0 auto;
        width: 16px;
        height: 16px;
        margin-top: 4px;
    }

    .checkbox-cls span{
        display: block;
        line-height: 1.4;
    }
    /* @Nilesh@18032026##- hide buttons in mobile view screen */
    /* Typically, 768px is the cutoff for tablets/phones */
    @media (max-width: 768px) {
        .hide-on-mobile {
            display: none !important;
        }

        .btn-custom-dg{
            line-height: 1.25 !important;
            padding: 0.75rem 2rem !important;
        }
    }
    /* end */

    /* Number answer type: hide spinner arrows. Input stays type=number. */
    .m-content input[type="number"]::-webkit-outer-spin-button,
    .m-content input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .m-content input[type="number"] {
        -moz-appearance: textfield;
        appearance: textfield;
    }
</style>
