<?php $this->load->view("layout/header"); ?>
<?php $this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles'); ?>
<style>
    .m-body .m-content.activity-detail-page-content {
        padding: 24px 24px 20px;
        background: #F8FAFC;
    }
    .m-portlet.activity-detail-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        border: 1px solid #E9EAEC;
    }
    .m-portlet.activity-detail-portlet > .m-portlet__head.activity-detail-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 24px 28px 20px !important;
        border-bottom: 1px solid #E9EAEC;
        background: #ffffff;
    }
    .m-portlet.activity-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }
    .activity-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .activity-detail-back-btn {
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
        margin-left: auto;
        order: 2;
    }
    .activity-detail-back-btn:hover {
        background: rgba(85, 112, 241, 0.06);
        border-color: #5570F1;
        color: #4461E8;
        text-decoration: none;
    }
    .activity-detail-back-btn__chev {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
    }
    .activity-detail-header__text {
        min-width: 0;
        flex: 1;
        order: 1;
    }
    .activity-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .activity-detail-header__id {
        display: inline-block;
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: 0.01em;
    }
    .m-portlet.activity-detail-portlet > .m-portlet__body.activity-detail-body {
        padding: 20px 28px 28px !important;
        background: #F8FAFC;
    }
    .activity-detail-portlet #m_accordion_5 {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .activity-detail-portlet #m_accordion_6 {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    /* //@mitesh@06072026#sub_sectionActivityDetail - Nested sub-section accordion inside main section on activity detail */
    .activity-detail-portlet #m_accordion_6 .activity-detail-subsection-accordion {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin: 0;
    }
    /* //@mitesh@06072026#sub_sectionActivityDetail - Padding for main section body that wraps sub-section accordions */
    .activity-detail-portlet #m_accordion_6 .activity-detail-main-section-with-sub > .m-accordion__item-body {
        padding: 12px 14px 14px !important;
    }
    /* //@mitesh@06072026#sub_sectionActivityDetail - Sub-section row card styling inside grouped main section */
    .activity-detail-portlet #m_accordion_6 .activity-detail-subsection-accordion > .m-accordion__item {
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        overflow: hidden;
        background: #F8FAFC;
        margin: 0 !important;
    }
    .activity-detail-portlet #m_accordion_5 > .m-accordion__item,
    .activity-detail-portlet #m_accordion_5 > .main_form_accordian {
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        margin: 0;
    }
    .activity-detail-portlet #m_accordion_5 > .main_form_accordian,
    .activity-detail-portlet #m_accordion_5 > .m-accordion__item:has(.m-accordion__item-title.detail-success) {
        border-left: 4px solid #10B981;
    }
    .activity-detail-portlet #m_accordion_5 > .m-accordion__item:has(.m-accordion__item-title.detail-yellow) {
        border-left: 4px solid #F59E0B;
    }
    .activity-detail-portlet #m_accordion_5 > .m-accordion__item:has(.detail-yellow) {
        border-left: 4px solid #F59E0B;
    }
    .activity-detail-portlet .main_form_accordian {
        position: relative;
    }
    .activity-detail-portlet .main_form_accordian .m-accordion__item-head {
        align-items: flex-start;
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-head-end {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-shrink: 0;
        width: auto;
        min-width: 0;
        margin-left: auto;
        align-self: flex-start;
        padding: 0;
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
    }
    .activity-detail-portlet .main_form_accordian > .m-accordion__item-head.collapsed .activity-detail-head-end {
        width: auto;
        min-width: 0;
        padding: 0;
        gap: 0;
    }
    .activity-detail-portlet .main_form_accordian > .m-accordion__item-head.collapsed .activity-detail-head-actions {
        display: none !important;
        visibility: hidden;
        pointer-events: none;
        height: 0;
        overflow: hidden;
        margin: 0;
        padding: 0;
    }
    .activity-detail-portlet .main_form_accordian > .m-accordion__item-head:not(.collapsed) .activity-detail-head-actions {
        display: flex;
        align-items: center;
        width: auto;
        visibility: visible;
        pointer-events: auto;
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-chevron-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        width: auto;
        height: auto;
        min-height: 28px;
        margin: 0;
        padding: 4px;
        border-radius: 6px;
        background: transparent;
        border: none;
        box-sizing: border-box;
        flex-shrink: 0;
        cursor: pointer;
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-chevron-wrap:hover {
        background: rgba(15, 23, 42, 0.04);
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-head-end .m-accordion__item-mode {
        margin-top: 0;
        width: auto;
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-chevron-wrap > i.la {
        width: 14px;
        height: 14px;
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-head-actions .expCollbtn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center;
        gap: 6px;
        width: auto;
        min-width: 0;
        height: auto;
        min-height: 28px;
        padding: 4px 6px !important;
        margin: 0;
        border-radius: 6px !important;
        border: 1px solid rgba(15, 23, 42, 0.12) !important;
        background: rgba(15, 23, 42, 0.02) !important;
        color: #4B5563 !important;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.01em;
        line-height: 1 !important;
        box-shadow: none;
        cursor: pointer;
        box-sizing: border-box;
        white-space: nowrap;
        vertical-align: middle;
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-head-actions .expCollbtn:hover {
        background: rgba(15, 23, 42, 0.06) !important;
        border: 1px solid rgba(15, 23, 42, 0.18) !important;
        color: #111827 !important;
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-head-actions .expCollbtn .expCollbtn__label,
    .activity-detail-portlet .main_form_accordian .activity-detail-head-actions .expCollbtn text {
        display: inline-flex;
        align-items: center;
        font-size: 11.5px;
        line-height: 1;
        margin: 0;
        padding: 0;
    }
    .activity-detail-portlet .main_form_accordian .activity-detail-head-actions .expCollbtn > i.la {
        width: 16px !important;
        height: 16px !important;
        flex: 0 0 16px;
        align-self: center;
        position: relative;
        top: 0;
        margin: 0 !important;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-head {
        padding: 16px 18px !important;
        background: #ffffff !important;
        border-bottom: 1px solid #F1F5F9;
        cursor: pointer;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-head:not(.collapsed) {
        border-bottom-color: #E9EAEC;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title {
        flex: 1;
        min-width: 0;
        padding-left: 0 !important;
        border-left: none !important;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title.detail-success,
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title.detail-yellow {
        border-left: none !important;
        padding-left: 0 !important;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title h4 {
        margin: 0 0 6px;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .activity-detail-portlet #m_accordion_5 > .m-accordion__item:not(.main_form_accordian) .m-accordion__item-title h4 {
        font-size: 13.5px;
        font-weight: 700;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title.detail-success h4::before {
        content: '';
        flex-shrink: 0;
        width: 30px;
        height: 30px;
        border-radius: 7px;
        background: #D1FAE5 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none' stroke='%23059669' stroke-width='2'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpolyline points='14 2 14 8 20 8'/%3E%3Cline x1='16' y1='13' x2='8' y2='13'/%3E%3Cline x1='16' y1='17' x2='8' y2='17'/%3E%3C/svg%3E") center center no-repeat;
        background-size: 15px 15px;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title.detail-yellow h4::before {
        background-color: #FEF3C7;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none' stroke='%23D97706' stroke-width='2'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpolyline points='14 2 14 8 20 8'/%3E%3Cline x1='16' y1='13' x2='8' y2='13'/%3E%3Cline x1='16' y1='17' x2='8' y2='17'/%3E%3C/svg%3E");
    }
    .activity-detail-portlet .m-accordion__item-title .activity-detail-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 2px;
        line-height: 1.5;
    }
    .activity-detail-portlet .m-accordion__item-title .activity-detail-meta-row .card-field-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        color: #059669;
    }
    .activity-detail-portlet .m-accordion__item-title .activity-detail-meta-row .card-field-icon svg {
        width: 13px;
        height: 13px;
        display: block;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title strong,
    .activity-detail-portlet #m_accordion_7 .m-accordion__item-title strong {
        font-size: 11.5px;
        font-weight: 600;
        color: #059669;
        text-transform: none;
        letter-spacing: normal;
    }
    .activity-detail-portlet .m-accordion__item-title .activity-detail-meta-row .activity-detail-meta-value {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title {
        font-size: 13px;
        color: #374151;
        line-height: 1.5;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-mode,
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-mode,
    .activity-detail-portlet #m_accordion_7 .m-accordion__item-mode {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin: 0;
        padding: 0;
        width: 28px;
        height: 28px;
        vertical-align: middle;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-mode > i.la,
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-mode > i.la,
    .activity-detail-portlet #m_accordion_7 .m-accordion__item-mode > i.la,
    .activity-detail-portlet .main_form_accordian .activity-detail-chevron-mode > i.la,
    .activity-detail-portlet .expCollbtn > i.la {
        font-size: 0 !important;
        width: 18px;
        height: 18px;
        margin: 0 !important;
        position: relative;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-head.collapsed .m-accordion__item-mode > i.la::before,
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head.collapsed .m-accordion__item-mode > i.la::before,
    .activity-detail-portlet #m_accordion_7 .m-accordion__item-head.collapsed .m-accordion__item-mode > i.la::before,
    .activity-detail-portlet .main_form_accordian .m-accordion__item-head.collapsed .activity-detail-chevron-mode > i.la::before,
    .activity-detail-portlet .expCollbtn.expandAll > i.la::before {
        content: '' !important;
        display: block;
        width: 8px;
        height: 8px;
        margin: 0 !important;
        border-right: 2px solid #64748B;
        border-bottom: 2px solid #64748B;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, calc(-50% - 1px)) rotate(45deg);
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-head:not(.collapsed) .m-accordion__item-mode > i.la::before,
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head:not(.collapsed) .m-accordion__item-mode > i.la::before,
    .activity-detail-portlet #m_accordion_7 .m-accordion__item-head:not(.collapsed) .m-accordion__item-mode > i.la::before,
    .activity-detail-portlet .main_form_accordian .m-accordion__item-head:not(.collapsed) .activity-detail-chevron-mode > i.la::before,
    .activity-detail-portlet .expCollbtn.collapsedAll > i.la::before {
        content: '' !important;
        display: block;
        width: 8px;
        height: 8px;
        margin: 0 !important;
        border-right: 2px solid #64748B;
        border-bottom: 2px solid #64748B;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, calc(-50% + 1px)) rotate(-135deg);
    }
    .activity-detail-portlet #m_accordion_5 .task-icon {
        margin: 0 !important;
        vertical-align: middle;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-body {
        border-top: 0;
        padding: 12px 18px 18px !important;
        margin: 0 !important;
        background: #FAFBFC;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-body.show,
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-body.collapse.show {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 12px 18px 18px !important;
    }
    .activity-detail-portlet #m_accordion_5 .main_form_accordian > .m-accordion__item-body.show > .detailblock,
    .activity-detail-portlet #m_accordion_5 .main_form_accordian > .m-accordion__item-body.collapse.show > .detailblock {
        margin: 0 !important;
    }
    .activity-detail-portlet .subFormBtn {
        display: block;
        width: 100%;
        text-align: left;
        margin-bottom: 12px !important;
        padding: 14px 16px !important;
        border-radius: 12px !important;
        border: 1px solid #FDE68A !important;
        background: #FFFBEB !important;
        color: #92400E !important;
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .activity-detail-portlet .detailblock {
        margin: 0 !important;
        padding: 0 !important;
        background: transparent;
        border: none;
        border-radius: 0;
    }
    .activity-detail-portlet .detailblock.row {
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100%;
    }
    .activity-detail-portlet .detailblock.activity-detail-infra-panel {
        margin: 0 !important;
        padding: 18px !important;
        display: flex;
        flex-wrap: nowrap;
        align-items: flex-start;
        justify-content: flex-start;
        gap: 20px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 10px;
    }
    .activity-detail-portlet .detailblock.activity-detail-infra-panel > .activity-detail-infra-grid {
        flex: 1 1 auto;
        min-width: 0;
        width: auto;
        max-width: none;
    }
    .activity-detail-portlet .activity-detail-infra-item--full {
        grid-column: 1 / -1;
    }
    .activity-detail-portlet .activity-detail-infra-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 28px;
        width: 100%;
        margin: 0;
        padding: 0;
        background: transparent;
        border: none;
        border-radius: 0;
        box-sizing: border-box;
    }
    .activity-detail-portlet .activity-detail-infra-item {
        margin: 0;
        padding: 0;
        min-width: 0;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-label-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-field-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        color: #059669;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-field-icon svg {
        width: 12px;
        height: 12px;
    }
    .activity-detail-portlet .activity-detail-infra-item .meta-label {
        font-size: 12px;
        font-weight: 600;
        color: #059669;
        text-transform: none;
        letter-spacing: normal;
        line-height: 1.35;
    }
    .activity-detail-portlet .activity-detail-infra-item .meta-value {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        line-height: 1.45;
        word-break: break-word;
    }
    .activity-detail-portlet .activity-detail-infra-item--duration .meta-value,
    .activity-detail-portlet .detailblock p.activity-detail-infra-item--duration {
        font-family: 'SF Mono', 'Fira Code', ui-monospace, Menlo, Monaco, Consolas, 'Courier New', monospace;
        font-variant-numeric: tabular-nums;
        letter-spacing: 0.02em;
    }
    .activity-detail-portlet .detailblock p {
        margin-bottom: 8px;
        font-size: 13px;
        color: #374151;
        line-height: 1.5;
    }
    .activity-detail-portlet .detailblock p strong {
        display: block;
        font-size: 10.5px;
        font-weight: 600;
        color: #059669;
        text-transform: none;
        letter-spacing: normal;
        margin-bottom: 2px;
    }
    .activity-detail-portlet .detailblock .col-md-2 {
        padding: 18px 20px 18px 0;
        display: flex;
        align-items: flex-start;
        justify-content: flex-end;
    }
    .activity-detail-portlet .detailblock.activity-detail-infra-panel > .activity-detail-infra-qr,
    .activity-detail-portlet .detailblock.activity-detail-infra-panel > .col-md-2 {
        flex: 0 0 auto;
        width: auto;
        max-width: none;
        margin-left: auto;
        padding: 0;
        display: flex;
        align-items: flex-start;
        justify-content: flex-end;
    }
    .activity-detail-portlet .detailblock.activity-detail-infra-panel > .activity-detail-infra-qr a,
    .activity-detail-portlet .detailblock.activity-detail-infra-panel > .col-md-2 a {
        display: inline-flex;
        line-height: 0;
    }
    .activity-detail-portlet .detailblock.activity-detail-infra-panel > .activity-detail-infra-qr img,
    .activity-detail-portlet .detailblock.activity-detail-infra-panel > .col-md-2 img {
        display: block;
        width: 100px;
        height: auto;
    }
    .activity-detail-portlet #m_accordion_6,
    .activity-detail-portlet #m_accordion_7 {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }
    .activity-detail-portlet #m_accordion_7 > .m-accordion__item {
        border: 1px solid #E9EAEC;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
    }
    .activity-detail-portlet #m_accordion_7 .m-accordion__item-head {
        padding: 12px 14px !important;
        background: #ffffff !important;
        border-bottom: 1px solid #F1F5F9;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .activity-detail-portlet #m_accordion_7 .m-accordion__item-title strong {
        font-size: 11px;
        font-weight: 600;
        color: #059669;
        text-transform: none;
        letter-spacing: normal;
    }
    .activity-detail-portlet #m_accordion_7 .m-accordion__item-body {
        padding: 0 14px 14px !important;
        margin: 0 !important;
        background: #FAFBFC;
    }
    .activity-detail-portlet #m_accordion_6 > .m-accordion__item {
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        overflow: hidden;
        background: #F8FAFC;
        margin: 0 !important;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head {
        padding: 10px 16px !important;
        border-bottom: none;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        min-height: 0;
        background: #EFF6FF !important;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head .m-accordion__item-title {
        flex: 1;
        min-width: 0;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head .m-accordion__item-mode > i {
        margin-right: 0 !important;
        font-size: 0 !important;
        line-height: 0;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head:not(.collapsed) {
        border-bottom: 1px solid #F1F5F9;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head.ncRed {
        background: #FEF2F2 !important;
        color: #991B1B;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head.ncGreen {
        background: #ECFDF5 !important;
        color: #065F46;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #065F46;
        line-height: 1.35;
        padding-left: 10px;
        border-left: 3px solid #10B981;
        letter-spacing: 0.02em;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head.ncRed .m-accordion__item-title,
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-head.ncGreen .m-accordion__item-title {
        color: inherit;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body.collapse:not(.show) {
        display: none !important;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body.collapse.show {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding: 10px 16px 14px !important;
        background: #FFFFFF;
        border-top: 1px solid #E2E8F0;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body .section-count-actions {
        margin: 0;
        padding: 0;
        gap: 10px;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 {
        padding: 0;
        margin-bottom: 0;
        width: 100%;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 > div {
        position: relative;
        padding: 14px 16px;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 8px;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 > div:has(.edit_icon) {
        padding-right: 48px;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body hr {
        display: none !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        height: 0 !important;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body p {
        margin-bottom: 8px;
        font-size: 13px;
        line-height: 1.5;
        color: #374151;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body p:empty {
        display: none !important;
        margin: 0 !important;
        padding: 0 !important;
        height: 0 !important;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 > div > [style*="display: none"],
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 > div > [style*="display:none"] {
        display: none !important;
        margin: 0 !important;
        padding: 0 !important;
        height: 0 !important;
        min-height: 0 !important;
        overflow: hidden !important;
        border: none !important;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body p strong {
        font-size: 11.5px;
        font-weight: 600;
        color: #059669;
        text-transform: none;
        letter-spacing: normal;
    }
    .activity-detail-portlet {
        --activity-detail-qna-prefix-size: 13px;
        --activity-detail-qna-title-size: 13px;
        --activity-detail-qna-label-size: 13px;
        --activity-detail-qna-value-size: 13px;
        --activity-detail-qna-line-height: 1.45;
        --activity-detail-qna-stack-gap: 8px;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 > div > :is(
        .activity-detail-qna-row,
        .activity-detail-qna-answer-block,
        .activity-detail-nc-table-wrap,
        .activity-detail-qna-actions
    ) {
        margin-top: 0;
        margin-bottom: 0;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 > div > :is(
        .activity-detail-qna-row,
        .activity-detail-qna-answer-block,
        .activity-detail-nc-table-wrap,
        .activity-detail-qna-actions
    ) + :is(
        .activity-detail-qna-row,
        .activity-detail-qna-answer-block,
        .activity-detail-nc-table-wrap,
        .activity-detail-qna-actions
    ) {
        margin-top: var(--activity-detail-qna-stack-gap);
    }
    .activity-detail-portlet .activity-detail-hidden-answers-panel,
    .activity-detail-portlet .activity-detail-hidden-nested {
        font-size: var(--activity-detail-qna-value-size);
    }
    .activity-detail-portlet .activity-detail-qna-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }
    .activity-detail-portlet .activity-detail-qna-row:last-child {
        margin-bottom: 0;
    }
    .activity-detail-portlet .activity-detail-qna-row .card-field-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        margin-top: 0;
        align-self: center;
        color: #059669;
    }
    .activity-detail-portlet .activity-detail-qna-row .card-field-icon svg {
        width: 13px;
        height: 13px;
    }
    .activity-detail-portlet .activity-detail-qna-answer-block {
        margin-bottom: 0;
    }
    .activity-detail-portlet .activity-detail-qna-answer-block .activity-detail-qna-label--standalone {
        display: block;
        margin: 0 0 4px 22px;
        padding: 0;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer {
        align-items: baseline;
        margin-bottom: 0;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer .card-field-icon {
        align-self: center;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer-no-label {
        gap: 0;
        align-items: center;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer-no-label .activity-detail-qna-value {
        display: inline;
        flex: 0 1 auto;
        width: auto;
        max-width: 100%;
    }
    .activity-detail-portlet .activity-detail-qna-label--inline,
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-label--inline,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-label--inline {
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
        margin: 0;
        font-size: var(--activity-detail-qna-label-size);
        font-weight: 600;
        color: #059669;
        text-transform: none;
        letter-spacing: normal;
        line-height: var(--activity-detail-qna-line-height);
        white-space: nowrap;
    }
    .activity-detail-portlet .activity-detail-qna-row--question {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .activity-detail-portlet .activity-detail-qna-row--question > .card-field-icon {
        flex-shrink: 0;
        align-self: center;
        margin-top: 2px;
        color: #059669;
    }
    .activity-detail-portlet .activity-detail-qna-row--question .activity-detail-qna-question-copy {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 4px 8px;
        flex: 1;
        min-width: 0;
    }
    .activity-detail-portlet .activity-detail-qna-row--question .activity-detail-qna-question-copy:not(:has(.activity-detail-qna-prefix)) {
        gap: 0;
    }
    .activity-detail-portlet .activity-detail-qna-row--question .activity-detail-qna-question-copy .activity-detail-qna-prefix {
        color: #059669;
    }
    .activity-detail-portlet .activity-detail-qna-row--question .activity-detail-qna-question-copy .activity-detail-qna-title {
        color: #111827;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer .activity-detail-qna-label--inline {
        color: #059669;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer .activity-detail-qna-value {
        color: #111827;
        font-weight: 700;
    }
    .activity-detail-portlet .activity-detail-qna-align-col {
        margin-left: 22px;
        margin-right: 0;
        max-width: calc(100% - 22px);
        box-sizing: border-box;
    }
    .activity-detail-portlet .activity-detail-qna-media-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 0;
        margin-bottom: 0;
    }
    .activity-detail-portlet .activity-detail-qna-image-link {
        display: inline-flex;
        flex-shrink: 0;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #E5E7EB;
        background: #F9FAFB;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        line-height: 0;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }
    .activity-detail-portlet .activity-detail-qna-image-link:hover {
        border-color: #CBD5E1;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.1);
        transform: translateY(-1px);
        text-decoration: none;
    }
    .activity-detail-portlet .activity-detail-qna-image {
        display: block;
        width: 72px;
        height: 72px;
        object-fit: cover;
        object-position: center;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer .card-field-icon {
        color: #059669;
    }
    .activity-detail-portlet .activity-detail-qna-label,
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-label,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-label {
        display: block;
        font-size: var(--activity-detail-qna-label-size);
        font-weight: 600;
        color: #059669;
        text-transform: none;
        letter-spacing: normal;
        line-height: var(--activity-detail-qna-line-height);
        margin-bottom: 4px;
    }
    .activity-detail-portlet .activity-detail-qna-row--question .activity-detail-qna-label {
        margin-bottom: 0;
        color: #475569;
    }
    .activity-detail-portlet .activity-detail-qna-prefix,
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-prefix,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-prefix {
        font-size: var(--activity-detail-qna-prefix-size);
        font-weight: 600;
        color: #059669;
        text-transform: none;
        letter-spacing: normal;
        line-height: var(--activity-detail-qna-line-height);
        flex-shrink: 0;
    }
    .activity-detail-portlet .activity-detail-qna-title,
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-title,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-title {
        font-size: var(--activity-detail-qna-title-size);
        font-weight: 700;
        color: #1F2937;
        text-transform: none;
        letter-spacing: normal;
        line-height: var(--activity-detail-qna-line-height);
        word-break: break-word;
    }
    .activity-detail-portlet .activity-detail-qna-value,
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-value,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-value {
        display: block;
        flex: 1;
        min-width: 0;
        font-size: var(--activity-detail-qna-value-size);
        font-weight: 700;
        color: #111827;
        line-height: var(--activity-detail-qna-line-height);
        word-break: break-word;
    }
    .activity-detail-portlet .activity-detail-qna-row--remark .activity-detail-qna-title,
    .activity-detail-portlet .activity-detail-qna-row--answered-by .activity-detail-qna-title,
    .activity-detail-portlet .activity-detail-qna-row--meta .activity-detail-qna-title {
        font-weight: 400;
        color: #111827;
    }
    .activity-detail-portlet .activity-detail-qna-row--remark .activity-detail-qna-question-copy,
    .activity-detail-portlet .activity-detail-qna-row--answered-by .activity-detail-qna-question-copy,
    .activity-detail-portlet .activity-detail-qna-row--meta .activity-detail-qna-question-copy {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 4px 8px;
        flex: 1;
        min-width: 0;
    }
    .activity-detail-portlet .activity-detail-qna-row--remark .activity-detail-qna-question-copy:not(:has(.activity-detail-qna-prefix)),
    .activity-detail-portlet .activity-detail-qna-row--answered-by .activity-detail-qna-question-copy:not(:has(.activity-detail-qna-prefix)),
    .activity-detail-portlet .activity-detail-qna-row--meta .activity-detail-qna-question-copy:not(:has(.activity-detail-qna-prefix)) {
        gap: 0;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer .card-field-icon {
        align-self: center;
        margin-top: 0;
        position: relative;
        top: -2px;
    }
    .activity-detail-portlet .activity-detail-qna-row--answered-by,
    .activity-detail-portlet .activity-detail-qna-row--remark,
    .activity-detail-portlet .activity-detail-qna-row--meta,
    .activity-detail-portlet .activity-detail-qna-row--answer-media {
        margin-left: 0;
        max-width: 100%;
        align-items: flex-start;
    }
    .activity-detail-portlet .activity-detail-qna-row--answer-media .activity-detail-qna-media-row {
        margin-top: 0;
        margin-left: 0;
        padding-left: 0;
        width: 100%;
    }
    .activity-detail-portlet #m_accordion_5 > .m-accordion__item:has(.detail-yellow) .m-accordion__item-head {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding: 12px 18px !important;
        cursor: pointer;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title.detail-yellow {
        border-left: none !important;
        padding: 0 !important;
        text-align: left;
        flex: 1;
        min-width: 0;
        width: auto;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title.detail-yellow[style] {
        border-left: none !important;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title.detail-yellow h4 {
        margin: 0;
        font-size: 13.5px;
        font-weight: 700;
        justify-content: flex-start;
        text-align: left;
        width: auto;
    }
    .activity-detail-portlet #m_accordion_5 .m-accordion__item-title.detail-yellow h4::before {
        display: none;
    }
    .activity-detail-portlet .ncBorder,
    .activity-detail-portlet .ncBorderGreen {
        border-width: 2px !important;
        border-radius: 10px;
        padding: 14px 16px !important;
    }
    .activity-detail-portlet .ncBorder {
        border-color: #FCA5A5 !important;
        background: #FFFBFB;
    }
    .activity-detail-portlet .ncBorderGreen {
        border-color: #047857 !important;
        background: #F0FDF4;
    }
    /* NC assignment table inside question answer */
    .activity-detail-portlet .activity-detail-nc-table-wrap {
        margin-top: 12px;
        border: 1px solid #FECACA;
        border-radius: 10px;
        overflow: hidden;
        background: #FFFFFF;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        cursor: pointer;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .activity-detail-portlet .activity-detail-nc-table-wrap:hover {
        border-color: #F87171;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.12);
    }
    .activity-detail-portlet .ncBorderGreen .activity-detail-nc-table-wrap:hover {
        border-color: #065F46;
        box-shadow: 0 4px 12px rgba(4, 120, 87, 0.16);
    }
    .activity-detail-portlet .ncBorderGreen .activity-detail-nc-table-wrap {
        border-color: #059669;
    }
    .activity-detail-portlet .activity-detail-nc-table {
        width: 100%;
        margin: 0 !important;
        border: none !important;
        border-collapse: collapse;
        font-size: 13px;
        table-layout: auto;
    }
    .activity-detail-portlet .activity-detail-nc-table thead th {
        background: #FEF2F2;
        color: #991B1B;
        font-size: 11px;
        font-weight: 700;
        text-transform: none;
        letter-spacing: normal;
        padding: 10px 14px;
        border: none !important;
        border-bottom: 1px solid #FECACA !important;
        white-space: nowrap;
        vertical-align: middle;
    }
    .activity-detail-portlet .ncBorderGreen .activity-detail-nc-table thead th {
        background: #ECFDF5;
        color: #166534;
        border-bottom-color: #BBF7D0 !important;
    }
    .activity-detail-portlet .activity-detail-nc-table tbody td {
        padding: 12px 14px;
        color: #374151;
        font-size: 13px;
        line-height: 1.45;
        border: none !important;
        border-bottom: 1px solid #F3F4F6 !important;
        vertical-align: middle;
        background: #FFFFFF;
    }
    .activity-detail-portlet .activity-detail-nc-table tbody tr:last-child td {
        border-bottom: none !important;
    }
    .activity-detail-portlet .activity-detail-nc-table tbody tr:hover td {
        background: #FAFAFA;
    }
    .activity-detail-portlet .activity-detail-nc-status {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        background: #FEF3C7;
        color: #92400E;
        border: 1px solid #FDE68A;
    }
    .activity-detail-portlet .activity-detail-nc-status--completed {
        background: #047857;
        color: #FFFFFF;
        border-color: #065F46;
    }
    .activity-detail-portlet .activity-detail-nc-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .activity-detail-portlet .activity-detail-nc-completion-img,
    .activity-detail-portlet .activity-detail-nc-table img.cursor-pointer {
        border: 1px solid #E5E7EB !important;
        border-radius: 8px;
        cursor: pointer;
        object-fit: cover;
        transition: box-shadow 0.15s ease, border-color 0.15s ease;
    }
    .activity-detail-portlet .activity-detail-nc-completion-img:hover,
    .activity-detail-portlet .activity-detail-nc-table img.cursor-pointer:hover {
        border-color: #C7D2FE !important;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
    }
    .activity-detail-portlet .nextlevelquestion-div {
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        background: #F8FAFC;
        margin-top: 10px;
    }
    .activity-detail-portlet .activity-detail-qna-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
        margin-bottom: 0;
    }
    .activity-detail-portlet .activity-detail-qna-actions:not(:has(> *)) {
        display: none !important;
        margin: 0 !important;
        padding: 0 !important;
        height: 0 !important;
        min-height: 0 !important;
        overflow: hidden;
    }
    .activity-detail-portlet .activity-detail-hidden-answers-wrap {
        width: 100%;
    }
    .activity-detail-portlet .activity-detail-hidden-view-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border: 1px solid #A7F3D0;
        border-radius: 8px;
        background: #ECFDF5;
        color: #059669;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.3;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .activity-detail-portlet .activity-detail-hidden-view-btn:hover {
        background: #D1FAE5;
        border-color: #6EE7B7;
        color: #047857;
    }
    .activity-detail-portlet .activity-detail-hidden-view-btn::after {
        content: '';
        display: inline-block;
        width: 0;
        height: 0;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 5px solid currentColor;
        transition: transform 0.2s ease;
    }
    .activity-detail-portlet .activity-detail-hidden-view-btn.is-expanded::after {
        transform: rotate(180deg);
    }
    .activity-detail-portlet .activity-detail-hidden-answers-panel {
        display: none !important;
        margin: 0 !important;
        padding: 0 !important;
        height: 0 !important;
        min-height: 0 !important;
        overflow: hidden;
        border: none;
        background: transparent;
    }
    .activity-detail-portlet .activity-detail-hidden-answers-panel.is-open {
        display: block !important;
        height: auto !important;
        min-height: 0;
        overflow: visible;
        margin-top: 12px !important;
        padding: 12px 14px !important;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        background: #F8FAFC;
    }
    .activity-detail-portlet .activity-detail-hidden-answer-item + .activity-detail-hidden-answer-item {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #E5E7EB;
    }
    .activity-detail-portlet .activity-detail-hidden-qna-card {
        padding: 10px 12px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        background: #FFFFFF;
    }
    .activity-detail-portlet .activity-detail-hidden-qna-card__head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }
    .activity-detail-portlet .activity-detail-hidden-qna-card__head .activity-detail-qna-row--question {
        flex: 1;
        min-width: 0;
        margin: 0;
    }
    .activity-detail-portlet .activity-detail-hidden-qna-card__head .edit_icon {
        flex-shrink: 0;
        margin-top: 2px;
    }
    .activity-detail-portlet .activity-detail-hidden-qna-card__body > :is(
        .activity-detail-qna-answer-block,
        .activity-detail-qna-row
    ) {
        margin-top: 0;
        margin-bottom: 0;
    }
    .activity-detail-portlet .activity-detail-hidden-qna-card__body > :is(
        .activity-detail-qna-answer-block,
        .activity-detail-qna-row
    ) + :is(
        .activity-detail-qna-answer-block,
        .activity-detail-qna-row
    ) {
        margin-top: var(--activity-detail-qna-stack-gap);
    }
    .activity-detail-portlet .activity-detail-hidden-qna-card__head + .activity-detail-hidden-qna-card__body {
        margin-top: var(--activity-detail-qna-stack-gap);
    }
    .activity-detail-portlet .activity-detail-hidden-answer-item > .activity-detail-hidden-nested {
        margin-top: var(--activity-detail-qna-stack-gap);
    }
    .activity-detail-portlet .activity-detail-hidden-nested {
        padding: 10px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        background: #F8FAFC;
    }
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-hidden-qna-card + .activity-detail-hidden-qna-card {
        margin-top: var(--activity-detail-qna-stack-gap);
    }
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-row,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-row {
        margin-top: 0;
        margin-bottom: 0;
    }
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-row--remark,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-row--remark {
        margin-left: 0;
        max-width: 100%;
    }
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-row--question,
    .activity-detail-portlet .activity-detail-hidden-answers-panel .activity-detail-qna-row--answer,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-row--question,
    .activity-detail-portlet .activity-detail-hidden-nested .activity-detail-qna-row--answer {
        font-size: var(--activity-detail-qna-value-size);
    }
    .activity-detail-portlet .edit_icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        margin: 0;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #059669;
        font-size: 0 !important;
        line-height: 0;
        cursor: pointer;
        vertical-align: middle;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 > div > .edit_icon {
        position: absolute;
        top: 12px;
        right: 12px;
        float: none;
        z-index: 2;
    }
    .activity-detail-portlet .edit_icon:hover {
        background: #ECFDF5;
        color: #065F46;
    }
    .activity-detail-portlet .edit_icon::before {
        content: '' !important;
        display: block;
        width: 16px;
        height: 16px;
        font-family: inherit !important;
        background-color: currentColor;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 20h9'/%3E%3Cpath d='M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z'/%3E%3C/svg%3E");
        mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 20h9'/%3E%3Cpath d='M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z'/%3E%3C/svg%3E");
        -webkit-mask-size: contain;
        mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        mask-position: center;
    }
    .activity-detail-portlet .repeat-section-btn {
        border-radius: 8px;
        border: 1px solid #E5E7EB;
        background: #F9FAFB;
        font-size: 12px;
        font-weight: 500;
    }
    .activity-detail-portlet .activity-detail-answer-image-block {
        margin-top: 12px;
    }
    .activity-detail-portlet .activity-detail-answer-image-label {
        margin-top: 12px;
        margin-bottom: 10px;
    }
    .activity-detail-portlet .activity-detail-repeat-link {
        display: flex;
        justify-content: flex-end;
        margin-top: 12px;
        text-decoration: none;
    }
    .activity-detail-portlet .activity-detail-section-repeat {
        display: flex;
        justify-content: flex-end;
        width: 100%;
        padding: 14px 0 4px;
        margin-top: 4px;
        border-top: 1px solid #E5E7EB;
        clear: both;
    }
    .activity-detail-portlet .activity-detail-section-repeat .activity-detail-repeat-link {
        margin-top: 0;
    }
    .activity-detail-portlet .activity-detail-repeat-link:hover {
        text-decoration: none;
    }
    .activity-detail-portlet #m_accordion_6 .m-accordion__item-body > .col-md-12 > div:has(.edit_icon) .activity-detail-repeat-link {
        position: absolute;
        top: 12px;
        right: 52px;
        margin-top: 0;
        z-index: 2;
    }
    .activity-detail-portlet .activity-detail-repeat-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: 1px solid #A7F3D0 !important;
        background: #ECFDF5 !important;
        color: #047857 !important;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .activity-detail-portlet .activity-detail-repeat-btn:hover {
        background: #D1FAE5 !important;
        border-color: #6EE7B7 !important;
        color: #065F46 !important;
    }
    .activity-detail-portlet .activity-detail-repeat-btn i {
        font-size: 12px;
        line-height: 1;
        color: #047857 !important;
    }
    @media (max-width: 767px) {
        .m-body .m-content.activity-detail-page-content {
            padding: 16px 16px 20px;
        }
        .m-portlet.activity-detail-portlet > .m-portlet__head.activity-detail-head,
        .m-portlet.activity-detail-portlet > .m-portlet__body.activity-detail-body {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        .activity-detail-header__title {
            font-size: 20px;
        }
        .activity-detail-portlet .detailblock .row.col-md-10 {
            margin-left: 0;
            margin-right: 0;
            max-width: 100%;
            flex: 0 0 100%;
        }
        .activity-detail-portlet .detailblock .col-md-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        .activity-detail-portlet .detailblock.activity-detail-infra-panel {
            flex-wrap: wrap;
            padding: 16px !important;
            gap: 16px;
        }
        .activity-detail-portlet .activity-detail-infra-grid {
            grid-template-columns: 1fr;
            gap: 12px;
            flex: 1 1 100%;
        }
        .activity-detail-portlet .detailblock.activity-detail-infra-panel > .activity-detail-infra-qr,
        .activity-detail-portlet .detailblock.activity-detail-infra-panel > .col-md-2 {
            margin-left: 0;
            width: 100%;
            justify-content: flex-start;
        }
        .activity-detail-back-btn {
            margin-left: 0;
            width: 100%;
            justify-content: center;
        }
        .activity-detail-header {
            flex-direction: column;
            align-items: stretch;
        }
        .activity-detail-header__text {
            order: 1;
        }
        .activity-detail-back-btn {
            order: 2;
        }
    }
</style>
<div class="m-content activity-detail-page-content">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="activity-detail-header">
                        <?php
                        //@kiran@08052024
                        $url_rediect = site_url() . "admin/web/formviaform/main/auditedforms";
                        
                        #@mitesh@07102025#ActivityScreenTableView
                        $backPageView = (isset($_GET['view']) && $_GET['view']) ? $_GET['view']:'';
                        if($backPageView == "tabular")
                        {
                            $url_rediect = site_url()."admin/web/formviaform/main/auditedforms-table-view";
                        }
                        if ($fvf_section_id) :
                            $url_rediect = $_SERVER['HTTP_REFERER'];
                        endif;
                        //@kiran@23052024#informationForm
                        if($is_informationform == 1){
                            $url_rediect = site_url()."admin/formviaform/gui/flow";
                        }
                        //@kiran@04062024 - detail screen as activity
                        if($is_screen){
                            $url_rediect = $_SERVER['HTTP_REFERER'];
                        }

                        if(isset($_GET['audit_id']) && $_GET['audit_id'])
                        {
                            $url_rediect = site_url() . "admin/web/formviaform/main/auditedform/list/detail/" . $_GET['audit_id'];
                        }

                        //@kiran@23052025
                        if($backbtn){
                            $url_rediect = $backbtn;
                        }
                        //end
                        //@Nilesh@27112026## - A section detail opened from Task To Me should return to that section list.
                        $detailRedirect = isset($_GET['redirect']) ? (string) $_GET['redirect'] : '';
                        if ($detailRedirect === 'tasktome_secondary'
                            && !empty($fvf_section_id)
                            && empty($is_informationform)
                            && strpos((string) $url_rediect, '/main/section/') === false
                            && !empty($main_form->fvf_main_form_id)) {
                            $detailLinkedId = isset($_GET['linked_mainaudit_id']) ? (string) $_GET['linked_mainaudit_id'] : '';
                            if ($detailLinkedId === '' && !empty($main_form->lastAuditData->linked_mainaudit_id)) {
                                $detailLinkedId = (string) $main_form->lastAuditData->linked_mainaudit_id;
                            }
                            if ($detailLinkedId !== '' && $detailLinkedId !== '0') {
                                $sectionQuery = array(
                                    'linked_mainaudit_id' => $detailLinkedId,
                                    'redirect' => 'tasktome_secondary',
                                );
                                if (!empty($_GET['is_detailbtn_form'])) {
                                    $sectionQuery['is_detailbtn_form'] = 1;
                                }
                                if (!empty($_GET['backbtn'])) {
                                    $sectionQuery['backbtn'] = $_GET['backbtn'];
                                }
                                $url_rediect = site_url('admin/web/formviaform/main/section/' . (int) $main_form->fvf_main_form_id) . '?' . http_build_query($sectionQuery);
                            }
                        }

                        ?>
                        <div class="activity-detail-header__text">
                            <h1 class="activity-detail-header__title">Activity Detail</h1>
                            <span class="activity-detail-header__id">#<?= $audit_id ?></span>
                        </div>
                        <a href="<?= htmlspecialchars((string) $url_rediect, ENT_QUOTES, 'UTF-8'); ?>" class="activity-detail-back-btn">
                            <span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                            Back
                        </a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body activity-detail-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">
                        <!-- @mitesh@21062024-ttm_secondary_form_view - bind common view for main form details -->
                        <?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details",[
                            'main_form'=>$main_form,
                            'secondary_forms'=>$secondary_forms,
                            'dynamic_labels'=>$dynamic_labels,
                            'page_screen'=>'audit_detail',
                            'showExpandIcon' => true //@bhavesh@31122025 - To hide expand icon
                        ]); ?>
                        <!-- /.@mitesh@21062024-ttm_secondary_form_view-bind common view for main form details -->
                        

                        <?php if (!empty($sub_forms)) {
                            foreach ($sub_forms as $sub_form) {
                                if ($sub_form->is_detail_view == 1) {
                                    if ($sub_form->lastAuditData->total_audit == 1) {
                                        $onclick = "getSubFormData(" . $sub_form->fvf_sub_form_id . "," . $sub_form->lastAuditData->fvf_sub_audit_id . "," . $sub_form->lastAuditData->linked_mainaudit_id . ")";
                                        $header_id = $sub_form->fvf_sub_form_id . '_' . $sub_form->lastAuditData->fvf_sub_audit_id;
                                    } else {
                                        $onclick = "getMultipleSubFormData(" . $sub_form->fvf_sub_form_id . "," . $sub_form->lastAuditData->linked_mainaudit_id . ")";
                                        $header_id = $sub_form->fvf_sub_form_id;
                                    }
                        ?>
                        <div class="m-accordion__item">
                            <div class="m-accordion__item-head collapsed"
                                role="tab" id="m_accordion_5_item_<?= $header_id; ?>_s_head" data-toggle="collapse"
                                href="#m_accordion_5_item_<?= $header_id; ?>_s_body" aria-expanded="false"
                                onclick="<?= $onclick ?>">
                                <span class="m-accordion__item-title detail-success">
                                    <h4><?= $sub_form->fvf_sub_form_name; ?></h4>
                                    <?php if (isset($dynamic_labels->submitted_by_details)) {
                                        $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                                            'icon' => 'user',
                                            'label' => $dynamic_labels->submitted_by_details,
                                            'value' => $sub_form->lastAuditData->audited_by,
                                        ]);
                                    } ?>
                                    <?php if (isset($dynamic_labels->audit_date_details)) {
                                        $this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
                                            'icon' => 'calendar',
                                            'label' => $dynamic_labels->audit_date_details,
                                            'value' => (new DateTime($sub_form->lastAuditData->created_at))->format('d F, Y | h:i a'),
                                        ]);
                                    } ?>
                                </span>
                                <span class="m-accordion__item-mode">
                                    <i class="la la-plus"></i>
                                </span>
                            </div>
                            <div class="m-accordion__item-body collapse"
                                id="m_accordion_5_item_<?= $header_id; ?>_s_body" class=" " role="tabpanel"
                                aria-labelledby="m_accordion_5_item_<?= $header_id; ?>_s_head"
                                data-parent="#m_accordion_5">
                            </div>
                        </div>
                        <?php } else { ?>
                        <div class="btn btn-primary col-md-12 subFormBtn">
                            <div><?= $sub_form->fvf_sub_form_name; ?></div>
                        </div>
                        <?php }
                            }
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>

<script>


//@shraddha@23052024- Show oppened particular section on submit edit any answer in a particular section
var hash = window.location.hash;
if (hash) {
    var value = hash.match(/\d+/g)[0];
    var fvf_main_form_id = hash.match(/\d+/g)[1];
    var fvf_section_id = hash.match(/\d+/g)[2];
    var fvf_main_audit_id = hash.match(/\d+/g)[3];

    // console.log("value: " + value);
    // console.log("fvf_main_form_id: " + fvf_main_form_id);
    // console.log("fvf_section_id: " + fvf_section_id);
    // console.log("fvf_main_audit_id: " + fvf_main_audit_id);
    // console.log("#m_accordion_5_item_" + fvf_section_id + "_" + <?= $main_form->lastAuditData->fvf_main_audit_id ?> + "_body");
    // console.log('#m_accordion_5_item_' + fvf_main_form_id + '_' + <?= $main_form->lastAuditData->fvf_main_audit_id ?> + '_head');

    getFormData(fvf_main_form_id, fvf_main_audit_id);
    
    var bodyID = "#m_accordion_5_item_" + fvf_section_id + "_" + fvf_main_audit_id + "_body";
    
    $("#m_accordion_5_item_" + fvf_section_id + "_" + fvf_main_audit_id + "_body").addClass('show');
    $('#m_accordion_5_item_' + fvf_main_form_id + '_' + fvf_main_audit_id + '_head').click();
    // $('#m_accordion_5_item_' + fvf_main_form_id + '_' + <?= $main_form->lastAuditData->fvf_main_audit_id ?> + '_head').addClass('shrshr123Test')
    // $("#m_accordion_5_item_" + fvf_section_id + "_" + <?= $main_form->lastAuditData->fvf_main_audit_id ?> + "_body").click();  
}//end

//@kiran@06052024 - Open audit data on load in case of closure form audit
let is_screenname = `<?=$is_screen;?>`;
if(is_screenname == 'closure_form_audit' && !hash){
    let mainformdataJson = `<?=json_encode($main_form);?>`;
    if(mainformdataJson){
        let mainformdataobj = JSON.parse(mainformdataJson);
        $(`#m_accordion_5_item_${mainformdataobj.fvf_main_form_id}_${mainformdataobj.fvf_main_audit_id}_head`).trigger('click');
    }
}
//End

var xhr;

//@mitesh@21062024-ttm_secondary_form_view => function getFormData(form_id, audit_id) is moved into application/views/form_via_form/webaudit/activity/audit_activity_main_form_details.php

function getSubFormData(fvf_sub_form_id, sub_form_audit_id, audit_id) {
    // debugger;
    if ($('#m_accordion_5_item_' + fvf_sub_form_id + '_' + sub_form_audit_id + '_s_head').hasClass('collapsed')) {
        xhr = $.ajax({
            type: 'GET',
            url: site_url +
                'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityDataSubFormDetail/' +
                sub_form_audit_id,
            success: function(data) {

                // console.log(filter_status);
                // data = JSON.parse(data);
                if (data.status == 'error') {
                    $('.loadMore').hide()
                    xhr.abort();
                    return;
                }
                $('#m_accordion_5_item_' + fvf_sub_form_id + '_' + sub_form_audit_id + '_s_body').html(
                    data);
            }
        });
    }
}
/*
//@mitesh@27062024-this function is moved in common file -- application/views/form_via_form/webaudit/activity/audit_activity_main_form_details.php
function getMultipleFormData(form_id, audit_id) {
    if ($('#m_accordion_5_item_' + form_id + '_head').hasClass('collapsed')) {
        xhr = $.ajax({
            type: 'GET',
            url: site_url +
                'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityMultipleFormDataDetail/' +
                audit_id + '/' + form_id,
            // data:{form_id:form_id,audit_id:audit_id},   
            success: function(data) {

                // console.log(filter_status);
                // data = JSON.parse(data);
                if (data.status == 'error') {
                    $('.loadMore').hide()
                    xhr.abort();
                    return;
                }
                $('#m_accordion_5_item_' + form_id + '_body').html(data);
            }
        });
    }
}*/

function getMultipleSubFormData(form_id, audit_id) {
    if ($('#m_accordion_5_item_' + form_id + '_s_head').hasClass('collapsed')) {
        xhr = $.ajax({
            type: 'GET',
            url: site_url +
                'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityMultipleSubFormDataDetail/' +
                audit_id + '/' + form_id,
            // data:{form_id:form_id,audit_id:audit_id},   
            success: function(data) {

                // console.log(filter_status);
                // data = JSON.parse(data);
                if (data.status == 'error') {
                    $('.loadMore').hide()
                    xhr.abort();
                    return;
                }
                $('#m_accordion_5_item_' + form_id + '_s_body').html(data);
            }
        });
    }
}

function activityDetailGetOpenMainBody() {
    var $accordion = $('.activity-detail-portlet .main_form_accordian #m_accordion_6');
    if ($accordion.length) {
        return $accordion.closest('.m-accordion__item-body');
    }
    var $body = $('.activity-detail-portlet .main_form_accordian > .m-accordion__item-body.show');
    if (!$body.length) {
        $body = $('.activity-detail-portlet .main_form_accordian > .m-accordion__item-body').first();
    }
    return $body;
}

//@mitesh@06072026#sub_sectionActivityDetail - Expand/collapse includes nested sub-section accordions under grouped main sections
function activityDetailToggleAllSections(shouldExpand) {
    var $body = activityDetailGetOpenMainBody();
    if (!$body.length) {
        return;
    }
    var $allSectionItems = $body.find('#m_accordion_6 > .m-accordion__item, .activity-detail-subsection-accordion > .m-accordion__item');
    $allSectionItems.each(function() {
        var $item = $(this);
        var $head = $item.children('.m-accordion__item-head').first();
        var $sectionBody = $item.children('.m-accordion__item-body').first();
        if (!$head.length || !$sectionBody.length) {
            return;
        }
        $sectionBody.addClass('collapse');
        if (shouldExpand) {
            $head.removeClass('collapsed').attr('aria-expanded', 'true');
            $sectionBody.addClass('show');
        } else {
            $head.addClass('collapsed').attr('aria-expanded', 'false');
            $sectionBody.removeClass('show');
        }
    });
}

//@mitesh@06072026#sub_sectionActivityDetail - Fix collapse markup for flat sections and nested sub-section accordions
function activityDetailFixSectionCollapseMarkup($container) {
    if (!$container || !$container.length) {
        return;
    }
    $container.find('#m_accordion_6 > .m-accordion__item > .m-accordion__item-body, .activity-detail-subsection-accordion > .m-accordion__item > .m-accordion__item-body').each(function() {
        var $sectionBody = $(this);
        if (!$sectionBody.hasClass('collapse')) {
            $sectionBody.addClass('collapse');
        }
    });
}

//@mitesh@06072026#sub_sectionActivityDetail - Open first main section and first nested sub-section on activity detail load
function activityDetailOpenFirstSectionOnly($container) {
    if (!$container || !$container.length) {
        return;
    }
    activityDetailFixSectionCollapseMarkup($container);
    var $topItems = $container.find('#m_accordion_6 > .m-accordion__item');
    $topItems.each(function(index) {
        var $item = $(this);
        var $head = $item.children('.m-accordion__item-head').first();
        var $sectionBody = $item.children('.m-accordion__item-body').first();
        if (!$head.length || !$sectionBody.length) {
            return;
        }
        $sectionBody.addClass('collapse');
        if (index === 0) {
            $head.removeClass('collapsed').attr('aria-expanded', 'true');
            $sectionBody.addClass('show');
            var $subAccordion = $item.find('.activity-detail-subsection-accordion').first();
            if ($subAccordion.length) {
                $subAccordion.children('.m-accordion__item').each(function(subIndex) {
                    var $subItem = $(this);
                    var $subHead = $subItem.children('.m-accordion__item-head');
                    var $subBody = $subItem.children('.m-accordion__item-body');
                    $subBody.addClass('collapse');
                    if (subIndex === 0) {
                        $subHead.removeClass('collapsed').attr('aria-expanded', 'true');
                        $subBody.addClass('show');
                    } else {
                        $subHead.addClass('collapsed').attr('aria-expanded', 'false');
                        $subBody.removeClass('show');
                    }
                });
            }
        } else {
            $head.addClass('collapsed').attr('aria-expanded', 'false');
            $sectionBody.removeClass('show');
        }
    });
    activityDetailSyncExpCollBtnLabel();
}

function activityDetailSyncExpCollBtnLabel() {
    var $btn = $('.activity-detail-portlet .main_form_accordian .expCollbtn');
    if (!$btn.length) {
        return;
    }
    var $openSections = $('.activity-detail-portlet .main_form_accordian #m_accordion_6 > .m-accordion__item > .m-accordion__item-head:not(.collapsed)');
    if ($openSections.length) {
        $btn.removeClass('expandAll').addClass('collapsedAll');
        $btn.find('.expCollbtn__label, text').text('Collapse All');
    } else {
        $btn.removeClass('collapsedAll').addClass('expandAll');
        $btn.find('.expCollbtn__label, text').text('Expand All');
    }
}

function activityDetailUpdateExpCollBtnVisibility() {
    var $head = $('.activity-detail-portlet .main_form_accordian > .m-accordion__item-head');
    var $actions = $head.find('.activity-detail-head-actions');
    if (!$actions.length) {
        return;
    }
    var $mainBody = $('.activity-detail-portlet .main_form_accordian > .m-accordion__item-body');
    var isParentOpen = !$head.hasClass('collapsed') && $mainBody.hasClass('show');
    if (isParentOpen) {
        $actions.css({ display: '', visibility: '', pointerEvents: '' });
        activityDetailSyncExpCollBtnLabel();
    } else {
        $actions.css({ display: 'none', visibility: 'hidden', pointerEvents: 'none' });
    }
}

function activityDetailExpCollBtnClick(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    var $btn = $(e && e.currentTarget ? e.currentTarget : '.activity-detail-portlet .main_form_accordian .expCollbtn').closest('.expCollbtn');
    if (!$btn.length) {
        return false;
    }
    if ($btn.hasClass('collapsedAll')) {
        activityDetailToggleAllSections(false);
    } else if ($btn.hasClass('expandAll')) {
        activityDetailToggleAllSections(true);
    }
    activityDetailSyncExpCollBtnLabel();
    return false;
}

$(document).on('click', '.activity-detail-portlet .expCollbtn', function(e) {
    activityDetailExpCollBtnClick(e);
});

$(document).on('click', '.activity-detail-portlet .main_form_accordian > .m-accordion__item-head', function() {
    setTimeout(activityDetailUpdateExpCollBtnVisibility, 320);
});

$(document).on('click', '.activity-detail-portlet .main_form_accordian #m_accordion_6 > .m-accordion__item > .m-accordion__item-head', function() {
    setTimeout(activityDetailSyncExpCollBtnLabel, 320);
});

$(document).ready(function() {
    activityDetailUpdateExpCollBtnVisibility();
});

$(document).on('click', '.expandAll', function() {
    if ($(this).closest('.activity-detail-portlet').length) {
        return;
    }
    $('.show .m-accordion__item-head.collapsed').each(function() {
        $(this).removeClass('collapsed');
        $(this).next('.m-accordion__item-body').addClass('show');
    });
    $(this).find('text').text('Collapse All');
    $(this).removeClass('expandAll').addClass('collapsedAll');
});

$(document).on('click', '.collapsedAll', function() {
    if ($(this).closest('.activity-detail-portlet').length) {
        return;
    }
    $('.show .m-accordion__item-head').each(function() {
        if (!$(this).hasClass('collapsed')) {
            $(this).click();
        }
    });
    $(this).find('text').text('Expand All');
    $(this).removeClass('collapsedAll').addClass('expandAll');
});
</script>