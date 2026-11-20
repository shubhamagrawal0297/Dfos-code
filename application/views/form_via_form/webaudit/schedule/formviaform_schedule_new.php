<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    /* @mitesh@01102026#MyScheduleActivityShell - same white block and header as the Activity page */
    .m-body .m-content.schedule-page {
        padding: 24px 24px 20px;
    }

    .schedule-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        margin-bottom: 0;
        --schedule-gutter-x: 32px;
    }

    .schedule-portlet > .m-portlet__head.schedule-page-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 32px var(--schedule-gutter-x) 22px !important;
        border-bottom: 1px solid #E9EAEC;
        width: 100%;
    }

    .schedule-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        width: 100%;
    }

    .schedule-page-header__intro {
        min-width: 0;
    }

    .schedule-page-header__title {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }

    .schedule-page-header__subtitle {
        margin: 0;
        font-size: 13px;
        font-weight: 400;
        color: #64748B;
        line-height: 1.45;
    }

    .schedule-portlet > .row.m-portlet__body {
        margin-left: 0;
        margin-right: 0;
        padding: 28px calc(var(--schedule-gutter-x) - 15px) 32px !important;
    }

    .schedule-list-search-row {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: flex-end;
        margin: 0 0 0 auto;
        position: relative;
        top: auto;
        left: auto;
        right: auto;
        z-index: 2;
        width: auto;
        min-width: 0;
    }

    .schedule-page .schedule-flash-wrap .sf-flash-banner {
        margin-top: 0;
        margin-bottom: 16px;
    }

    .schedule-list-toolbar {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        flex-wrap: wrap;
        justify-content: flex-end;
        width: auto;
    }

    .schedule-tools-divider {
        width: 1px;
        height: 28px;
        background: #E5E7EB;
        margin: 0 4px;
        flex-shrink: 0;
    }

    .schedule-status-filter-wrap {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        background: transparent;
        border: 0;
        border-radius: 0;
        padding: 0;
        gap: 8px;
    }

    .schedule-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 38px;
        padding: 0 18px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB !important;
        outline: none;
        background: #ffffff;
        color: #6B7280;
        font-size: 13.5px;
        font-weight: 500;
        line-height: 1.25;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.18s ease;
    }

    .schedule-filter-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
        background: currentColor;
    }

    .schedule-filter-btn:hover,
    .schedule-filter-btn:focus {
        background: #F9FAFB;
        border-color: #D1D5DB !important;
        color: #374151;
    }

    .schedule-filter-btn[data-value="1"] {
        border-color: #FDE68A !important;
        color: #92400E;
    }

    .schedule-filter-btn[data-value="1"] .schedule-filter-dot {
        background: #F59E0B;
    }

    .schedule-filter-btn[data-value="1"]:hover,
    .schedule-filter-btn[data-value="1"]:focus {
        background: #FFFBEB;
        border-color: #FCD34D !important;
        color: #92400E;
    }

    .schedule-filter-btn[data-value="2"] {
        border-color: #A7F3D0 !important;
        color: #065F46;
    }

    .schedule-filter-btn[data-value="2"] .schedule-filter-dot {
        background: #10B981;
    }

    .schedule-filter-btn[data-value="2"]:hover,
    .schedule-filter-btn[data-value="2"]:focus {
        background: #ECFDF5;
        border-color: #6EE7B7 !important;
        color: #065F46;
    }

    .schedule-status-filter-wrap .schedule-filter-btn.filter-btn-selected[data-value="1"] {
        background: #FEF3C7 !important;
        border-color: #F59E0B !important;
        color: #92400E !important;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(245, 158, 11, 0.20) !important;
    }

    .schedule-status-filter-wrap .schedule-filter-btn.filter-btn-selected[data-value="1"] .schedule-filter-dot {
        background: #D97706;
    }

    .schedule-status-filter-wrap .schedule-filter-btn.filter-btn-selected[data-value="2"] {
        background: #D1FAE5 !important;
        border-color: #10B981 !important;
        color: #065F46 !important;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(16, 185, 129, 0.18) !important;
    }

    .schedule-status-filter-wrap .schedule-filter-btn.filter-btn-selected[data-value="2"] .schedule-filter-dot {
        background: #059669;
    }

    .schedule-search-wrap {
        margin-top: 0;
        margin-bottom: 0;
        flex-shrink: 0;
    }

    .schedule-list-col {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .schedule-search-input-wrap {
        position: relative;
    }

    .schedule-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #8d98ad;
        font-size: 14px;
        pointer-events: none;
        z-index: 1;
    }

    #schedule_search {
        width: 285px;
        min-width: 285px;
        max-width: 285px;
        height: 36px;
        padding: 0 12px 0 34px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        font-size: 13px;
        font-weight: 400;
        color: #374151;
    }

    #schedule_search::placeholder {
        color: #9CA3AF;
        font-size: 12.5px;
    }

    #schedule_search:focus {
        border-color: #93C5FD;
        box-shadow: 0 0 0 3px rgba(59, 168, 254, 0.14);
        outline: none;
    }

    .schedule-quick-search-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        max-width: 100%;
    }

    .schedule-quick-search__actions {
        display: none;
        align-items: center;
        gap: 6px;
        flex: 0 0 auto;
    }

    .schedule-quick-search-wrap.has-value .schedule-quick-search__actions,
    .schedule-quick-search-wrap.is-searched .schedule-quick-search__actions {
        display: inline-flex;
    }

    .schedule-quick-search__btn--search,
    .schedule-quick-search__btn--clear {
        display: none;
    }

    .schedule-quick-search-wrap.has-value .schedule-quick-search__btn--search,
    .schedule-quick-search-wrap.is-searched .schedule-quick-search__btn--clear {
        display: inline-flex;
    }

    .schedule-quick-search__btn {
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 36px;
        padding: 0 12px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        white-space: nowrap;
    }

    .schedule-quick-search__btn svg {
        flex-shrink: 0;
    }

    .schedule-quick-search__btn--clear {
        border: 1px solid rgba(107, 114, 128, 0.22);
        background: rgba(107, 114, 128, 0.08);
        color: #6B7280;
    }

    .schedule-quick-search__btn--clear:hover {
        background: rgba(107, 114, 128, 0.14);
        border-color: rgba(107, 114, 128, 0.32);
        color: #374151;
    }

    .schedule-quick-search__btn--search {
        border: 1px solid rgba(99, 102, 241, 0.28);
        background: rgba(99, 102, 241, 0.1);
        color: #4F46E5;
    }

    .schedule-quick-search__btn--search:hover {
        background: rgba(99, 102, 241, 0.16);
        border-color: rgba(99, 102, 241, 0.38);
        color: #4338CA;
    }

    .schedule-calendar-panel {
        background: #fafbfe;
        border: 1px solid #ebeff7;
        border-radius: 12px;
        padding: 13px;
        overflow: hidden;
        position: relative;
        z-index: 1;
    }

    .schedule-div {
        border: 1px solid #ebeff7;
        background: #f9fbff;
        padding: 14px;
        border-radius: 12px;
        max-height: 520px;
        overflow-y: scroll;
    }

    .schedule-div::-webkit-scrollbar {
        width: 7px;
    }

    .schedule-div::-webkit-scrollbar-thumb {
        background: #b0bbd0;
        border-radius: 5px;
    }

    .schedule-row {
        position: relative;
        padding: 14px 16px;
        padding-right: 108px;
        border-radius: 12px;
        margin: 0 0 14px 0;
        border: 1px solid #e5e9f4;
        box-shadow: 0 3px 12px rgba(26, 35, 58, 0.08);
        color: #23262f;
        font-size: 15px;
        background: #fff;
        overflow: hidden;
    }

    .schedule-row:last-child {
        margin-bottom: 0;
    }

    .schedule-row .schedule-field {
        margin-bottom: 8px;
        min-width: 0;
    }

    .schedule-row .schedule-label {
        font-weight: 600;
        color: #2d3446;
    }

    .schedule-row .schedule-value {
        color: #3a445d;
        word-break: break-word;
    }

    .schedule-header {
        margin-bottom: 8px;
        padding-bottom: 6px;
        border-bottom: 1px dashed rgba(0, 0, 0, 0.12);
    }

    .schedule-status-badge {
        position: absolute;
        top: 10px;
        right: 12px;
        border-radius: 30px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .2px;
        text-transform: uppercase;
        color: #fff;
        z-index: 1;
        max-width: calc(100% - 24px);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        pointer-events: none;
    }

    .schedule-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 6px;
    }

    .schedule-action-btn {
        min-width: 160px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        box-shadow: none;
    }

    .btn-start-audit {
        background: #2f58c9;
        color: #fff !important;
    }

    .btn-start-audit:hover,
    .btn-start-audit:focus {
        background: #2649ab;
    }

    .btn-add-remark {
        background: #ee4d71;
        color: #fff;
    }

    .btn-add-remark:hover,
    .btn-add-remark:focus {
        background: #da3f62;
        color: #fff;
    }

    #schedule_user_remark_id.is-invalid {
        border: 1.5px solid #f4516c !important;
        box-shadow: 0 0 0 3px rgba(244, 81, 108, 0.12) !important;
    }

    .schedule-remark-error {
        display: none;
        color: #f4516c;
        font-size: 12.5px;
        font-weight: 500;
        margin-top: 8px;
        line-height: 1.4;
    }

    .schedule-remark-error.is-visible {
        display: block;
    }

    #add_remark_model.modal.show {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 24px 16px !important;
        overflow-y: auto;
    }

    #add_remark_model .schedule-remark-dialog {
        max-width: 560px;
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        margin: 0 auto !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #add_remark_model .schedule-remark-dialog::before,
    #add_remark_model .schedule-remark-dialog::after {
        display: none !important;
        content: none !important;
        height: 0 !important;
    }

    #add_remark_model .schedule-remark-modal {
        width: 100%;
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 18px 48px rgba(15, 23, 42, 0.18);
    }

    #add_remark_model .schedule-remark-modal__header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 22px 16px !important;
        border-bottom: 1px solid #E9EAEC;
    }

    #add_remark_model .schedule-remark-modal__heading {
        min-width: 0;
    }

    #add_remark_model .schedule-remark-modal__header .modal-title {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: -0.02em;
        line-height: 1.3;
    }

    #add_remark_model .schedule-remark-modal__meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin: 6px 0 0;
        font-size: 13px;
        font-weight: 500;
        color: #64748B;
        line-height: 1.4;
    }

    #add_remark_model .schedule-remark-modal__ref {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        background: #EEF2FF;
        color: #2f58c9;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.01em;
        line-height: 1.5;
    }

    #add_remark_model .schedule-remark-modal__form {
        flex-basis: 100%;
        color: #2f58c9;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.45;
        word-break: break-word;
    }

    #add_remark_model .schedule-remark-modal__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        margin: 0;
        padding: 0;
        border: 1px solid #E5E7EB;
        border-radius: 9px;
        background: #F8FAFC;
        color: #64748B;
        cursor: pointer;
        box-shadow: none;
        transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease;
    }

    #add_remark_model .schedule-remark-modal__close:hover,
    #add_remark_model .schedule-remark-modal__close:focus {
        background: #F1F5F9;
        border-color: #D1D5DB;
        color: #334155;
        outline: none;
    }

    #add_remark_model .schedule-remark-modal__body {
        padding: 20px 22px 18px !important;
    }

    #add_remark_model .schedule-remark-field {
        margin-bottom: 0;
    }

    #add_remark_model .schedule-remark-field label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    #add_remark_model #schedule_user_remark_id {
        min-height: 112px;
        padding: 12px 14px;
        border: 1.5px solid #E5E7EB;
        border-radius: 10px;
        background: #fff;
        color: #1E293B;
        font-size: 14px;
        line-height: 1.5;
        resize: vertical;
        box-shadow: none;
    }

    #add_remark_model #schedule_user_remark_id::placeholder {
        color: #94A3B8;
    }

    #add_remark_model #schedule_user_remark_id:focus {
        border-color: #2f58c9;
        box-shadow: 0 0 0 3px rgba(47, 88, 201, 0.12);
        outline: none;
    }

    #add_remark_model .schedule-remark-modal__footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 22px !important;
        border-top: 1px solid #E9EAEC;
        background: #fff;
    }

    #add_remark_model .schedule-remark-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 108px;
        height: 40px;
        margin: 0;
        padding: 0 18px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        line-height: 1;
        box-shadow: none;
    }

    #add_remark_model .schedule-remark-btn--cancel {
        background: #fff;
        border: 1.5px solid #E5E7EB;
        color: #475569;
    }

    #add_remark_model .schedule-remark-btn--cancel:hover,
    #add_remark_model .schedule-remark-btn--cancel:focus {
        background: #F8FAFC;
        border-color: #D1D5DB;
        color: #334155;
    }

    #add_remark_model .schedule-remark-btn--submit {
        background: #2f58c9;
        border: 1.5px solid #2f58c9;
        color: #fff;
    }

    #add_remark_model .schedule-remark-btn--submit:hover,
    #add_remark_model .schedule-remark-btn--submit:focus {
        background: #2649ab;
        border-color: #2649ab;
        color: #fff;
    }

    @media (max-width: 575px) {
        #add_remark_model .schedule-remark-modal__header,
        #add_remark_model .schedule-remark-modal__body,
        #add_remark_model .schedule-remark-modal__footer {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }

        #add_remark_model .schedule-remark-modal__footer {
            flex-direction: column-reverse;
        }

        #add_remark_model .schedule-remark-btn {
            width: 100%;
        }
    }

    .btn-view-detail {
        background: #16a2b8;
        color: #fff !important;
    }

    .btn-view-detail:hover,
    .btn-view-detail:focus {
        background: #0f8b9e;
    }

    .schedule-empty-state {
        text-align: center;
        color: #6f7890;
        background: #fff;
        border: 1px dashed #d6deee;
        border-radius: 10px;
        padding: 24px 12px;
        font-weight: 500;
    }

    .schedule-pending {
        border-left: 6px solid #f7c033;
    }
    .schedule-pending .schedule-status-badge {
        background: #d8a11a;
    }

    .schedule-completed {
        border-left: 6px solid #59b054;
    }
    .schedule-completed .schedule-status-badge {
        background: #3d8e39;
    }

    .schedule-pending-daily {
        border-left: 6px solid #9ca6b8;
    }
    .schedule-pending-daily .schedule-status-badge {
        background: #6f7d95;
    }

    .schedule-skip {
        border-left: 6px solid #ea4334;
    }
    .schedule-skip .schedule-status-badge {
        background: #c93427;
    }

    .schedule-draft {
        border-left: 6px solid #64c9fa;
    }
    .schedule-draft .schedule-status-badge {
        background: #3797c5;
    }

    .datepicker-inline {
        z-index: 1 !important;
    }

    #m_datepicker_1 .datepicker-inline {
        width: 285px;
        min-width: 285px;
        max-width: 100%;
        border: 0;
        background: transparent;
        padding: 0;
    }

    #m_datepicker_1 .datepicker {
        width: 100%;
        border: 0;
        background: transparent;
    }

    #m_datepicker_1 .datepicker table {
        width: 100%;
        margin: 0;
    }

    #m_datepicker_1 .datepicker table tr td,
    #m_datepicker_1 .datepicker table tr th {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        font-size: 14px;
        transition: all .15s ease;
    }

    #m_datepicker_1 .datepicker-switch {
        font-size: 22px;
        font-weight: 700;
        color: #2f3a50;
        letter-spacing: .2px;
    }

    #m_datepicker_1 .prev,
    #m_datepicker_1 .next {
        color: #6d7890;
        font-size: 18px;
        font-weight: 700;
    }

    #m_datepicker_1 .prev:hover,
    #m_datepicker_1 .next:hover {
        background: #edf2ff;
        color: #2f58c9;
    }

    #m_datepicker_1 th.dow {
        color: #7b869e;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    #m_datepicker_1 td.day {
        color: #3f4a63;
        font-weight: 500;
    }

    #m_datepicker_1 td.day.old,
    #m_datepicker_1 td.day.new {
        color: #b0b8ca;
    }

    #m_datepicker_1 td.day:hover {
        background: #ecf1ff;
        color: #244ab5;
    }

    #m_datepicker_1 td.today {
        background: #e8f7ef !important;
        color: #1f7a47 !important;
        font-weight: 700;
    }

    #m_datepicker_1 td.active,
    #m_datepicker_1 td.active:hover {
        background: #5979e8 !important;
        color: #fff !important;
        box-shadow: 0 3px 8px rgba(59, 95, 206, 0.35);
    }

    #load-more-btn {
        border-radius: 8px;
        padding: 8px 18px;
        font-weight: 600;
    }

    @media (max-width: 991px) {
        /* Use more horizontal space on mobile/tablet; desktop layout unchanged */
        .m-body .m-content.schedule-page {
            padding: 16px 12px 16px;
        }

        .schedule-portlet {
            --schedule-gutter-x: 16px;
            margin-bottom: 0;
        }

        .schedule-portlet > .m-portlet__head.schedule-page-head {
            padding: 20px var(--schedule-gutter-x) 16px !important;
        }

        .schedule-page-header {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .schedule-page-header__title {
            font-size: 20px;
        }

        .schedule-page .m-portlet__body.row,
        .schedule-page .row.m-portlet__body {
            padding: 16px var(--schedule-gutter-x) 20px !important;
            margin-left: 0;
            margin-right: 0;
        }

        .schedule-page .m-portlet__body > [class*="col-"] {
            padding-left: 0;
            padding-right: 0;
        }

        .schedule-tools-divider {
            display: none;
        }

        .schedule-list-search-row {
            position: relative;
            top: auto;
            margin: 0;
            width: 100%;
            justify-content: stretch;
        }

        .schedule-list-toolbar {
            flex-wrap: wrap;
            justify-content: stretch;
            align-items: stretch;
            width: 100%;
            gap: 8px;
        }

        .schedule-status-filter-wrap {
            width: 100%;
            display: flex;
        }

        .schedule-status-filter-wrap .schedule-filter-btn {
            flex: 1 1 0;
            text-align: center;
            padding: 7px 12px;
        }

        .schedule-quick-search-wrap {
            width: 100%;
            max-width: 100%;
        }

        .schedule-search-wrap {
            flex: 1 1 auto;
            width: auto;
            min-width: 0;
        }

        #schedule_search {
            width: 100% !important;
            min-width: 0;
            max-width: 100%;
        }

        .schedule-calendar-panel {
            margin-bottom: 12px;
            padding: 8px;
        }

        .schedule-div {
            padding: 10px;
        }

        .schedule-row {
            padding: 12px 12px;
            padding-right: 12px;
            padding-top: 40px;
            margin-bottom: 12px;
        }

        .schedule-actions {
            flex-direction: column;
        }

        .schedule-action-btn {
            width: 100%;
            min-width: 0;
        }

        #m_datepicker_1 .datepicker-inline {
            width: 100%;
            min-width: 0;
        }

        #m_datepicker_1 .datepicker table tr td,
        #m_datepicker_1 .datepicker table tr th {
            width: auto;
            height: 32px;
            font-size: 13px;
        }

        #m_datepicker_1 .datepicker-switch {
            font-size: 18px;
        }
    }

    @media (max-width: 575px) {
        .m-body .m-content.schedule-page {
            padding: 12px 8px 12px;
        }
    }
</style>
<?php
set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
$scheduleStatus = (isset($_GET['filter_status']) && (string) $_GET['filter_status'] === '2') ? 2 : 1;
$scheduleSearch = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
$scheduleSearchActive = ($scheduleSearch !== '');
?>
<div class="m-content schedule-page">
    <div class="schedule-flash-wrap">
        <?php $this->load->view("layout/flash_messages"); ?>
    </div>
    <div class="m-portlet m-portlet--mobile schedule-portlet">
                <div class="m-portlet__head schedule-page-head">
                    <div class="schedule-page-header">
                        <div class="schedule-page-header__intro">
                            <h1 class="schedule-page-header__title">My Schedule</h1>
                            <p class="schedule-page-header__subtitle">View and manage your scheduled forms.</p>
                        </div>
                        <div class="schedule-list-search-row">
                            <div class="schedule-list-toolbar">
                                <div class="schedule-status-filter-wrap">
                                    <button type="button" data-value="1" class="schedule-filter-btn<?= $scheduleStatus === 1 ? ' filter-btn-selected' : '' ?>"><span class="schedule-filter-dot" aria-hidden="true"></span>Pending</button>
                                    <button type="button" data-value="2" class="schedule-filter-btn<?= $scheduleStatus === 2 ? ' filter-btn-selected' : '' ?>"><span class="schedule-filter-dot" aria-hidden="true"></span>Completed</button>
                                </div>
                                <span class="schedule-tools-divider" aria-hidden="true"></span>
                                <div class="schedule-quick-search-wrap<?= $scheduleSearchActive ? ' is-searched has-value' : '' ?>">
                                    <div class="schedule-search-wrap schedule-search-input-wrap">
                                        <i class="la la-search schedule-search-icon"></i>
                                        <input type="text" class="form-control" id="schedule_search" placeholder="Search schedule" value="<?= htmlspecialchars($scheduleSearch, ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
                                    </div>
                                    <div class="schedule-quick-search__actions">
                                        <button type="button" id="scheduleSearchSubmit" class="schedule-quick-search__btn schedule-quick-search__btn--search" title="Search" aria-label="Search">
                                            <span>Search</span>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                                <polyline points="12 5 19 12 12 19"></polyline>
                                            </svg>
                                        </button>
                                        <button type="button" id="scheduleSearchClear" class="schedule-quick-search__btn schedule-quick-search__btn--clear" title="Clear search" aria-label="Clear search">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                            <span>Clear</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row m-portlet__body">
                    <div class="col-lg-4 col-md-4">
                        <div class="form-group schedule-calendar-panel">
                            <div class id="m_datepicker_1" style="clear: both;width: 100%;display: flex;"></div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-8 schedule-list-col">
                        <div id="scheduleList" class="schedule-div">
                            <!-- Dynamic-data -->
                        </div>
                        <button class="btn btn-success mt-2" id="load-more-btn" style="display:none;">Load More</button>
                    </div>
                </div>
    </div>
</div>
<!-- Map model -->
<div class="modal fade" id="add_remark_model" tabindex="-1" role="dialog" aria-labelledby="scheduleRemarkTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered schedule-remark-dialog" role="document">
        <div class="modal-content schedule-remark-modal">
            <div class="modal-header schedule-remark-modal__header">
                <div class="schedule-remark-modal__heading">
                    <h5 class="modal-title" id="scheduleRemarkTitle">Schedule Remark</h5>
                    <p class="schedule-remark-modal__meta">Reference ID <span class="schedule-remark-modal__ref">#<span class="referenceID"></span></span><span class="schedule-remark-modal__form"></span></p>
                </div>
                <button type="button" class="schedule-remark-modal__close" data-dismiss="modal" aria-label="Close">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form id="schedule_remark_form" action="<?= site_url(); ?>admin/web/formviaform/schedule/remarkstore" method="post" onsubmit="return requireScheduleRemark(this)">
                <input type="hidden" name="fvf_schedule_id" value="" class="fvf_schedule_id_cls">
                <input type="hidden" name="created_on" id="schedule_created_on_id" value="">
                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                <div class="modal-body schedule-remark-modal__body">
                    <div class="form-group schedule-remark-field">
                        <label for="schedule_user_remark_id">Remark</label>
                        <textarea class="form-control" name="schedule_user_remark" id="schedule_user_remark_id" placeholder="Remark" rows="4"></textarea>
                        <div class="schedule-remark-error">Remark is mandatory.</div>
                    </div>
                </div>
                <div class="modal-footer schedule-remark-modal__footer">
                    <button type="button" class="btn schedule-remark-btn schedule-remark-btn--cancel" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary schedule-remark-btn schedule-remark-btn--submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End map model -->
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $("#sample_1").DataTable();
    $('#m_datepicker_1').datepicker({
        todayHighlight: true,
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    }).datepicker('setDate', new Date());

    let current_date = `<?= $current_date; ?>`;
    let date = current_date;

    let offset = 0;
    let scheduleFilterStatus = <?= (int) $scheduleStatus ?>;
    let appliedSearch = document.getElementById("schedule_search").value;
    const schedulePageLimit = 50;
    const contentContainer = document.getElementById("scheduleList");
    const loadMoreButton = document.getElementById("load-more-btn");
    syncScheduleQuery();
    syncScheduleSearchActions();
    getSchedules(current_date, 1, appliedSearch);

    $(".schedule-filter-btn").on("click", function() {
        scheduleFilterStatus = $(this).data("value");
        makeScheduleFilterBtnActive();
        offset = 0;
        syncScheduleQuery();
        getSchedules(date, 2, appliedSearch);
    });

    function makeScheduleFilterBtnActive() {
        $(".schedule-filter-btn").removeClass("filter-btn-selected");
        $(`.schedule-filter-btn[data-value='${scheduleFilterStatus}']`).addClass("filter-btn-selected");
    }

    loadMoreButton.addEventListener("click", function() {
        getSchedules(date, false, appliedSearch);
    });
    $('#m_datepicker_1').on('changeDate', function(e) {
        date = e.format('yyyy-mm-dd');
        offset = 0;
        getSchedules(date, 2, appliedSearch);
    });

    function syncScheduleQuery() {
        var params = new URLSearchParams(window.location.search);
        params.set('filter_status', String(scheduleFilterStatus) === '2' ? '2' : '1');
        if (appliedSearch) {
            params.set('search', appliedSearch);
        } else {
            params.delete('search');
        }
        var query = params.toString();
        var nextUrl = window.location.pathname + (query ? '?' + query : '') + window.location.hash;
        window.history.replaceState(null, '', nextUrl);
    }

    function syncScheduleSearchActions() {
        var $wrap = $('.schedule-quick-search-wrap');
        var hasValue = $.trim($('#schedule_search').val()) !== '';
        $wrap.toggleClass('has-value', hasValue);
        $wrap.toggleClass('is-searched', appliedSearch !== '');
    }

    function runScheduleSearch() {
        appliedSearch = $.trim($('#schedule_search').val());
        $('#schedule_search').val(appliedSearch);
        offset = 0;
        syncScheduleQuery();
        syncScheduleSearchActions();
        getSchedules(date, 2, appliedSearch);
    }

    function clearScheduleSearch() {
        appliedSearch = '';
        $('#schedule_search').val('');
        offset = 0;
        syncScheduleQuery();
        syncScheduleSearchActions();
        getSchedules(date, 2, '');
    }

    $('#scheduleSearchSubmit').on('click', function(e) {
        e.preventDefault();
        runScheduleSearch();
    });
    $('#scheduleSearchClear').on('click', function(e) {
        e.preventDefault();
        clearScheduleSearch();
    });
    $('#schedule_search').on('input', function() {
        syncScheduleSearchActions();
    });
    $('#schedule_search').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            runScheduleSearch();
        }
    });

    function getSchedules(date, flag = false, filter = '') {
        if (flag == 1 || flag == 2) {
            loadMoreButton.style.display = "none";
        }
        $.ajax({
            type: 'GET',
            url: site_url + "admin/web/formviaform/schedule/filter",
            data: {
                date: date,
                searchValue: filter,
                offset: offset,
                filter_status: scheduleFilterStatus
            },
            success: function(data) {

                var jsondata = jQuery.parseJSON(data);
                let schedule_html = ``;

                if ((flag == 1 || flag == 2) && !jsondata.length) { //Pageload
                    const emptyLabel = scheduleFilterStatus == 2 ? 'completed' : 'pending';
                    contentContainer.innerHTML = '<div class="schedule-empty-state">No ' + emptyLabel + ' schedules found for this date.</div>';
                    loadMoreButton.style.display = "none";
                    return false;
                }
                if (flag == 2 && jsondata.length) { //Date change
                    contentContainer.innerHTML = '';
                    contentContainer.scrollTop = 0;
                }

                if (!jsondata.length) {
                    loadMoreButton.style.display = "none";
                    return false;
                }

                loadMoreButton.style.display = jsondata.length < schedulePageLimit ? "none" : "block";

                offset += jsondata.length; //Change offset value

                $.each(jsondata, function(i, value) {
                    let plant_html = '';
                    let area_html = '';
                    let resource_html = '';
                    let subresource_html = '';
                    let remark_html = '';
                    let audit_done_html = '';
                    let audit_url = '';
                    let audit_btn = '';
                    let audit_remark_btn = '';
                    let schedule_json_data = '';
                    let status_label = value.schedule_audit_status ? value.schedule_audit_status : 'Pending';

                    //let status_class = value.schedule_audit_status == 'Pending' ? 'schedule-pending' : (value.schedule_audit_status == 'Completed' ? 'schedule-completed' : 'schedule-skip');

                    let status_class = "schedule-skip";
                    if (value.schedule_audit_status == 'Pending') {
                        status_class = 'schedule-pending';
                    } else if (value.schedule_audit_status == 'Completed') {
                        status_class = 'schedule-completed';
                    } else if (value.schedule_audit_status == 'Skip') {
                        status_class = 'schedule-skip';
                    } else if (value.schedule_audit_status == 'Draft') {
                        status_class = 'schedule-draft';
                    }


                    //@kiran@26082026 - Use show_start_audit_btn from schedule list API; audit URL is still built on frontend
                    let is_auditbtn = value.show_start_audit_btn == 1;
                    if (is_auditbtn) {
                        if (value.schedule_audit_status == 'Completed' && value.is_daily_frequency == 1) {
                            status_class = 'schedule-pending-daily';
                        }
                        if (value.is_section_wise_audit == 1 && value.is_section_show == 1) {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/section/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id;
                        } else if (value.is_section_wise_audit == 1 && value.is_section_show == 0) {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id + "&fvf_section_id=" + value.fvf_section_id;
                        } else {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id;
                        }
                        if (value.fvf_schedule_interval_id) {
                            audit_url += "&fvf_schedule_interval_id=" + value.fvf_schedule_interval_id;
                        }
                    }
                    //end@kiran@26082026

                    if (audit_url) {
                        audit_url += "&backbtn=" + btoa(unescape(encodeURIComponent(window.location.href)));
                    }

                    if (is_auditbtn) {
                        audit_btn = `<a href="${audit_url}" class="btn schedule-action-btn btn-start-audit">Start Audit</a>`;
                    }
                    if (status_class != 'schedule-completed' && value.schedule_audit_status !='Draft') {
                        audit_remark_btn = buildScheduleRemarkButton(value);
                    }

                    if (value.plant_name) {
                        plant_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">${value.plant_label}</span> : <span class="schedule-value">${value.plant_name}</span></div>
                        `;
                    }
                    if (value.area_name) {
                        area_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">${value.area_label}</span> : <span class="schedule-value">${value.area_name}</span></div>
                        `;
                    }
                    if (value.resource_name) {
                        resource_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">${value.resource_label}</span> : <span class="schedule-value">${value.resource_name}</span></div>
                        `;
                    }
                    if (value.subresource_name) {
                        subresource_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">${value.subresource_label}</span> : <span class="schedule-value">${value.subresource_name}</span></div>
                        `;
                    }
                    if (value.schedule_user_remark) {
                        remark_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">Remark</span> : <span class="schedule-value">${value.schedule_user_remark}</span></div>
                        `;
                    }
                    if (value.schedule_json_data) {
                        let parsedScheduleJson = JSON.parse(value.schedule_json_data);
                        $.each(parsedScheduleJson, function(jsonKey, jsonVal) {
                            schedule_json_data += `<div class="col-md-6 schedule-field"><span class="schedule-label">${jsonKey}</span> : <span class="schedule-value">${jsonVal}</span></div>
                        `;
                        });
                    }
                    if (value.audit_done_today > 0) {
                        audit_done_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">Audit done today</span> : <span class="schedule-value">${value.audit_done_today} / ${value.audit_total_today}</span></div>
                        `;
                    }

                    //@kiran@19082025 - Improvement: On the Schedule Calendar screen, add a 'View Detail' button for submitted schedules.
                    function base64Encode(str) {
                        return btoa(unescape(encodeURIComponent(str)));
                    }
                    let is_viewdetail_btn = '';
                    if(value.fvf_main_audit_id && value.fvf_main_audit_id > 0){
                        let auditdetail_url = "";
                        let current_url = new URL(window.location.href);
                        if(value.schedule_audit_status == "Draft"){
                            auditdetail_url = `${site_url}admin/web/formviaform/main/draft/section/list/${value.fvf_main_form_id}/${value.fvf_main_audit_id}?fvf_schedule_id=${value.fvf_schedule_id}&fvf_main_audit_id=${value.fvf_main_audit_id}&backUrl=${current_url}`;
                        } else {
                            current_url = base64Encode(current_url);
                            auditdetail_url = `${site_url}admin/web/formviaform/main/auditedform/list/detail/${value.fvf_main_audit_id}?backbtn=${current_url}`;
                        }
                        is_viewdetail_btn = `<a href="${auditdetail_url}" class="btn schedule-action-btn btn-view-detail">View Detail</a>`;
                    }
                    //end@kiran@19082025

                    //@kiran@03092025#reschedulebutton - 394460 - Feature - Dynamic Button for Schedule (Re-Schedule) - Pass data of reschedule button
                    let rescheduleBtnhtml = '';
                    if(value.reschedule_data){
                        let current_url = new URL(window.location.href);
                        // Check if current_url has search parameters
                        let urlObj = new URL(value.reschedule_data.reschedule_button_url, window.location.origin);
                        let backBtnParam = urlObj.search ? `&backBtn=${base64Encode(current_url)}` : `?backBtn=${base64Encode(current_url)}`;
                        let target="";
                        if(value.reschedule_data.disp_new_tab == 1){
                            target = 'target="_blank" rel="noopener noreferrer"';
                        }
                        let reschedule_form_url = `${value.reschedule_data.reschedule_button_url}${backBtnParam}&botref_schedule_id=${value.fvf_schedule_id}`;
                        let reschedulestatus_bg = '#2C88D9'; //Default Blue(Pending)
                        if(value.reschedule_data.reschedule_btn_status == 2){
                            reschedulestatus_bg = '#59B054'; //Green(Completed)
                            reschedule_form_url = `${site_url}admin/web/formviaform/main/auditedform/list/detail/${value.reschedule_data.reschedule_audit_id}?backbtn=${base64Encode(current_url)}`;
                        }
                        if(value.reschedule_data.reschedule_btn_status > 0){
                            rescheduleBtnhtml = `<a href="${reschedule_form_url}" ${target} class="btn schedule-action-btn" style="background:${reschedulestatus_bg};color:#fff !important;">${value.reschedule_data.reschedule_button_name}</a>`;
                        }
                    }
                    //end@kiran@03092025

                    //@mitesh@24032026#ShowPQCSLinkedDetailsInSchedule - Added checksheet name with linked details
                    let schedule_row = `
                    <div class="row schedule-row scheduleData ${status_class}">
                        <span class="schedule-status-badge">${status_label}</span>
                        <div class="col-md-6 schedule-field schedule-header">
                            <span class="schedule-label">Checksheet Name</span> : <span class="schedule-value">${value.form_name}
                            ${(value.pqcs_linked_with && value.workflow_approve_status == 13) ? `<br><span class="badge badge-pill badge-warning">Linked With #${value.pqcs_linked_with} - ${value.linked_form_name}</span>` : ''}
                            </span>
                        </div>
                        <div class="col-md-6 schedule-field schedule-header">
                            <span class="schedule-label">ReferenceID</span> : <span class="schedule-value">#${value.fvf_schedule_id}</span>
                        </div>
                        ${plant_html}
                        ${area_html}
                        ${resource_html}
                        ${subresource_html}
                        ${remark_html}
                        ${schedule_json_data}
                        ${audit_done_html}
                        <div class="col-md-12 schedule-actions">
                            ${audit_btn}
                            ${audit_remark_btn}
                            ${is_viewdetail_btn}
                            ${rescheduleBtnhtml}
                        </div>
                    </div>`;
                    schedule_html += schedule_row;
                });

                contentContainer.innerHTML += schedule_html;
            }
        });
    }

    function getSelectedScheduleDate() {
        const datepicker = $('#m_datepicker_1').datepicker('getDate');
        if (!datepicker) {
            return date;
        }

        const timezoneOffset = datepicker.getTimezoneOffset() * 60000;
        const localDate = new Date(datepicker.getTime() - timezoneOffset);
        const year = localDate.getUTCFullYear();
        const month = String(localDate.getUTCMonth() + 1).padStart(2, '0');
        const day = String(localDate.getUTCDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function clearScheduleRemarkError() {
        $("#schedule_user_remark_id").removeClass("is-invalid");
        $(".schedule-remark-error").removeClass("is-visible");
    }

    function requireScheduleRemark(form) {
        var remarkEl = form.schedule_user_remark;
        if (!remarkEl) {
            return true;
        }
        if (remarkEl.value.trim() === "") {
            remarkEl.classList.add("is-invalid");
            var errorEl = form.querySelector(".schedule-remark-error");
            if (errorEl) {
                errorEl.classList.add("is-visible");
            }
            remarkEl.focus();
            return false;
        }
        clearScheduleRemarkError();
        return true;
    }

    function scheduleRemarkIdLiteral(scheduleId) {
        var rawId = String(scheduleId === null || scheduleId === undefined ? '' : scheduleId);
        if (/^\d+$/.test(rawId) === false) {
            return '0';
        }
        return rawId;
    }

    function buildScheduleRemarkButton(value) {
        var remarkBtn = document.createElement('button');
        var formName = value && value.form_name !== null && value.form_name !== undefined ? String(value.form_name) : '';
        remarkBtn.className = 'btn schedule-action-btn btn-add-remark';
        remarkBtn.setAttribute('data-form-name', formName);
        remarkBtn.setAttribute('onclick', 'loadRemarkModel(' + scheduleRemarkIdLiteral(value && value.fvf_schedule_id) + ', this)');
        remarkBtn.textContent = 'Add Remark';
        return remarkBtn.outerHTML;
    }

    function getScheduleRemarkFormName(trigger) {
        if (!trigger || typeof trigger.getAttribute !== 'function') {
            return '';
        }
        return trigger.getAttribute('data-form-name') || '';
    }

    function loadRemarkModel(schedule_id, trigger) {
        $(".fvf_schedule_id_cls").val(schedule_id);
        $(".referenceID").text(schedule_id);
        $(".schedule-remark-modal__form").text(getScheduleRemarkFormName(trigger));
        $("#schedule_created_on_id").val(getSelectedScheduleDate());
        $("#schedule_user_remark_id").val("");
        clearScheduleRemarkError();
        $("#add_remark_model").modal('toggle');
    }

    $("#schedule_user_remark_id").on("input", function() {
        if (this.value.trim() !== "") {
            clearScheduleRemarkError();
        }
    });

</script>