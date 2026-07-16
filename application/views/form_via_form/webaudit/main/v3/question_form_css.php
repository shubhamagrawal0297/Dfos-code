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
        margin-right: 2px;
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
        padding: 8px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-radius: 7px;
    }

    .section-name__content {
        min-width: 0;
        flex: 1 1 auto;
        display: flex;
        align-items: center;
    }

    .section-name .form-label {
        margin-bottom: 0;
        width: 100%;
        display: flex;
        align-items: center;
    }

    /* //@mitesh@07072026#sub_sectionCloneStrip - Clone blue strip: flex layout for main-section pill + sub-section label */
    .section-name .form-label strong,
    .section-name .form-label .section-name__title {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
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
        align-self: center;
        margin: 0;
        padding: 0;
        line-height: 1;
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
    }

    .section-name .sectionInfoIcon {
        display: block;
        width: 16px;
        height: 16px;
        object-fit: cover;
    }

    .section-name .section-name__text {
        flex: 1 1 auto;
        min-width: 0;
        line-height: 1.4;
        display: inline-flex;
        align-items: center;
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
        min-width: 92px;
        padding: 7px 14px;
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

    .open_url_back_btn {
        float: left;
        margin-top: -7px;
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
            flex-wrap: wrap;
        }
        .section_na_btn {
            margin-left: auto;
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
        font-size: 16px;
        color: white;
        border-radius: 50%;
        background-color: rgba(255, 0, 0, 0.7);
        height: 22px;
        margin-top: 1px;
        width: 21px;
        text-align: center;
    }

    .delete-saved-attachment-icon {
        cursor: pointer;
        font-size: 16px;
        color: white;
        border-radius: 50%;
        background-color: rgba(255, 0, 0, 0.7);
        height: 22px;
        margin-top: 1px;
        width: 21px;
        padding: 0px;
        vertical-align:top;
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
    /* @Nilesh@02012026#preview model css  */
    .preview-question-card {
        border: 1px solid #ebedf2 !important;
        border-radius: 0.75rem !important;
    }
    .preview-section-header {
        border-radius: 4px 4px 0 0;
    }
    .preview-section-title-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        line-height: 1.2;
    }
    .preview-section-title-main {
        display: inline-flex;
        align-items: center;
        width: fit-content;
        min-width: min-content;
        max-width: 100%;
        padding: 9px 10px;
        border-radius: 6px;
        border: 1px solid rgba(255, 255, 255, 0.55);
        background: rgba(255, 255, 255, 0.16);
        font-size: 0.9em;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 2px;
        white-space: normal;
    }
    .preview-section-title-sub {
        font-size: 1rem;
        font-weight: 400;
        color: #ffffff;
        margin-top: 2px;
    }
    .preview-section-title-single {
        font-size: 1.05rem;
        line-height: 1.2;
        font-weight: 700;
        color: #ffffff;
    }
    .shadow-xs {
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    #previewContent {
        background-color: #f4f5f8 !important; /* Slightly grey background to make cards pop */
    }
    /* @end@nilesh */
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
    .section_na_btn{
        margin-right: 0;
        margin-top: 2px;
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
</style>
