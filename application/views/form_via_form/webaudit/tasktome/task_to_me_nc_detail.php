<?php $this->load->view("layout/header"); ?>
<?php $this->load->view('form_via_form/webaudit/activity/activity_detail_portlet_styles'); ?>
<?php $this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles'); ?>
<?php
//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url().'admin/web/formviaform/tasktome/nc-list';
}
$redirectBackViewButton = 'tasktome_nc';
if ($backScreen) {
    if ($backScreen == 'nc-audit-list-detail') {
        $backUrl = site_url().'admin/web/formviaform/tasktome/nc-audit-list-detail/'.$audit_id;
        $redirectBackViewButton = 'tasktome_nc_audit_list';
    } else if ($backScreen == 'tabular_view') {
        $backUrl = site_url().'admin/web/formviaform/tasktome/nc-audit-list-detail/'.$audit_id.'?screen=tabular_view';
        $redirectBackViewButton = 'tasktome_nc_audit_list';
    }
}
$viewDetailsUrl = site_url().'admin/web/formviaform/main/auditedform/list/detail/'.$other_data->linked_mainaudit_id.'?is_screen=tasktome_ncdetail';
?>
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
    .activity-detail-header__actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        margin-left: auto;
        order: 2;
        flex-wrap: wrap;
    }
    .activity-detail-header__actions .activity-detail-view-btn__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        line-height: 0;
    }
    .activity-detail-header__actions .activity-detail-view-btn__icon svg {
        width: 14px;
        height: 14px;
        display: block;
    }
    .m-portlet.activity-detail-portlet > .m-portlet__body.activity-detail-body {
        --ttm-nc-detail-section-gap: 20px;
        padding: var(--ttm-nc-detail-section-gap) 28px 28px !important;
        background: #F8FAFC;
    }
    .activity-detail-portlet .dynamic-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: var(--ttm-nc-detail-section-gap, 20px);
        padding: 0;
    }
    .activity-detail-portlet .dynamic-buttons:not(:has(.btn-dynamic)) {
        display: none;
        margin-bottom: 0;
    }
    .activity-detail-portlet .dynamic-buttons .btn-dynamic {
        float: none !important;
        margin: 0 !important;
    }
    .activity-detail-portlet #m_accordion_nc_list {
        display: flex;
        flex-direction: column;
        gap: var(--ttm-nc-detail-section-gap, 20px);
        background: transparent;
        border: none;
        box-shadow: none;
        padding: 0;
        margin: 0;
    }
    .activity-detail-portlet #m_accordion_nclist {
        display: flex;
        flex-direction: column;
        gap: 12px;
        background: transparent;
        border: none;
        box-shadow: none;
    }
    .activity-detail-portlet #m_accordion_nclist > .m-accordion__item {
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        margin: 0;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-accordion-head-inner.detail-0,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-accordion-head-inner.detail-1,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-accordion-head-inner.detail-2,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-accordion-head-inner.detail-3,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-accordion-head-inner.detail-success,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-title.detail-0,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-title.detail-1,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-title.detail-2,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-title.detail-3,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-title.detail-success {
        border-left: none !important;
        padding-left: 0 !important;
    }
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-head {
        padding: 0 !important;
        background: #ffffff !important;
        border-bottom: none;
        cursor: pointer;
        display: block;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-accordion-head-inner {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-header-band {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px;
        background: #F8FAFC;
        border-bottom: 1px solid #E9EAEC;
    }
    .activity-detail-portlet #m_accordion_nclist .detail-0 .ttm-nc-card-header-band,
    .activity-detail-portlet #m_accordion_nclist .detail-1 .ttm-nc-card-header-band,
    .activity-detail-portlet #m_accordion_nclist .detail-2 .ttm-nc-card-header-band,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-pending .ttm-nc-card-header-band,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-completed .ttm-nc-card-header-band {
        background: #F0FDF4;
        border-bottom-color: #BBF7D0;
    }
    .activity-detail-portlet #m_accordion_nclist .detail-3 .ttm-nc-card-header-band {
        background: #F9FAFB;
        border-bottom-color: #E5E7EB;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-form-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 0;
        margin: 0;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-form-icon,
    .activity-detail-portlet #m_accordion_nclist .detail-0 .ttm-nc-card-form-icon,
    .activity-detail-portlet #m_accordion_nclist .detail-1 .ttm-nc-card-form-icon,
    .activity-detail-portlet #m_accordion_nclist .detail-2 .ttm-nc-card-form-icon,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-pending .ttm-nc-card-form-icon,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-completed .ttm-nc-card-form-icon {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #D1FAE5;
        color: #059669;
    }
    .activity-detail-portlet #m_accordion_nclist .detail-3 .ttm-nc-card-form-icon {
        background: #F3F4F6;
        color: #6B7280;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-form-icon svg {
        width: 15px;
        height: 15px;
        display: block;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-header-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        word-break: break-word;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-preview {
        padding: 16px;
        background: #ffffff;
    }
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-head:not(.collapsed) .ttm-nc-card-preview {
        border-bottom: 1px solid #F1F5F9;
    }
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-mode {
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
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-mode > i.la {
        font-size: 0 !important;
        width: 18px;
        height: 18px;
        margin: 0 !important;
        position: relative;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        color: transparent !important;
    }
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-head.collapsed .m-accordion__item-mode > i.la::before {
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
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-head:not(.collapsed) .m-accordion__item-mode > i.la::before {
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
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item-body {
        border-top: 0;
        padding: 16px !important;
        margin: 0 !important;
        background: #FAFBFC;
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
    .activity-detail-portlet #m_accordion_nc_list > .detailblock {
        margin-top: 0 !important;
        padding: 18px !important;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel {
        padding: 0 !important;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        width: 100%;
        box-sizing: border-box;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__form,
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-form {
        display: flex;
        flex-direction: column;
        width: 100%;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__body {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        gap: 20px;
        padding: 24px !important;
        box-sizing: border-box;
        width: 100%;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__footer {
        flex-shrink: 0;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        width: 100%;
        margin: 0;
        padding: 16px 24px !important;
        border-top: 1px solid #E9EAEC;
        background: #FAFBFC;
        box-sizing: border-box;
    }
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian {
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        margin: 0;
    }
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian .m-accordion__item-head {
        padding: 0 !important;
        background: #ffffff !important;
        border-bottom: 1px solid #F1F5F9;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .activity-detail-portlet #m_accordion_nc_list > .main_form_accordian .m-accordion__item-body {
        border-top: 0;
        padding: 16px !important;
        margin: 0 !important;
        background: #FAFBFC;
    }
    .activity-detail-portlet .detailblock .col-md-6,
    .activity-detail-portlet .detailblock .col-md-12 {
        margin-bottom: 4px;
    }
    .activity-detail-portlet .detailblock p {
        margin-bottom: 0.25rem;
        font-size: 13px;
        color: #374151;
    }
    .activity-detail-portlet .activity-detail-infra-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 28px;
        width: 100%;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .activity-detail-portlet .activity-detail-infra-item {
        margin: 0;
        padding: 0;
        min-width: 0;
    }
    .activity-detail-portlet .activity-detail-infra-item--full {
        grid-column: 1 / -1;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-label-row,
    .activity-detail-portlet .activity-detail-nc-stack-field .card-label-row,
    .activity-detail-portlet .ttm-nc-form-label-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-field-icon,
    .activity-detail-portlet .activity-detail-nc-stack-field .card-field-icon,
    .activity-detail-portlet .ttm-nc-form-label-row .card-field-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 12px;
        height: 12px;
        flex-shrink: 0;
    }
    .activity-detail-portlet .card-field-icon--question {
        width: 14px;
        height: 14px;
    }
    .activity-detail-portlet .activity-detail-infra-item .card-field-icon svg,
    .activity-detail-portlet .activity-detail-nc-stack-field .card-field-icon svg,
    .activity-detail-portlet .ttm-nc-form-label-row .card-field-icon svg {
        width: 12px;
        height: 12px;
        display: block;
    }
    .activity-detail-portlet .card-field-icon--question svg {
        width: 14px;
        height: 14px;
    }
    .activity-detail-portlet .activity-detail-infra-item .meta-label,
    .activity-detail-portlet .activity-detail-nc-stack-field .meta-label,
    .activity-detail-portlet .ttm-nc-form-label-row .meta-label {
        font-size: 12px;
        font-weight: 600;
        line-height: 1.35;
        margin: 0;
        color: #059669;
    }
    .activity-detail-portlet #m_accordion_nclist .activity-detail-infra-item .card-field-icon,
    .activity-detail-portlet #m_accordion_nclist .activity-detail-nc-stack-field .card-field-icon,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-form-label-row .card-field-icon {
        color: #059669;
    }
    /* Hold NC: gray labels/icons */
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-hold .activity-detail-infra-item .card-field-icon,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-hold .activity-detail-nc-stack-field .card-field-icon,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-hold .activity-detail-infra-item .meta-label,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-hold .activity-detail-nc-stack-field .meta-label,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item.detail-3 .activity-detail-infra-item .card-field-icon,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item.detail-3 .activity-detail-nc-stack-field .card-field-icon,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item.detail-3 .activity-detail-infra-item .meta-label,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item.detail-3 .activity-detail-nc-stack-field .meta-label {
        color: #6B7280;
    }
    .activity-detail-portlet .activity-detail-infra-item .meta-value,
    .activity-detail-portlet .activity-detail-nc-stack-field .meta-value {
        display: block;
        margin: 0;
        padding: 0 0 0 18px;
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        line-height: 1.45;
        word-break: break-word;
    }
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-hold .activity-detail-infra-item .meta-value,
    .activity-detail-portlet #m_accordion_nclist .ttm-nc-card-tone-hold .activity-detail-nc-stack-field .meta-value,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item.detail-3 .activity-detail-infra-item .meta-value,
    .activity-detail-portlet #m_accordion_nclist .m-accordion__item.detail-3 .activity-detail-nc-stack-field .meta-value {
        color: #6B7280;
    }
    .activity-detail-portlet .meta-value--images img {
        border-radius: 6px;
        margin-top: 6px;
        margin-right: 6px;
        border: 1px solid #E9EAEC;
    }
    .activity-detail-portlet #m_accordion_nclist .activity-detail-nc-header-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin: 0;
        padding: 0;
    }
    .activity-detail-portlet #m_accordion_nclist .activity-detail-nc-stack-field {
        min-width: 0;
    }
    .activity-detail-portlet .detailblock p strong {
        font-weight: 600;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-form-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin: 0 !important;
        padding: 0 !important;
        width: 100%;
        float: none !important;
        box-sizing: border-box;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel label {
        display: block;
        width: 100%;
        margin: 0 !important;
        padding: 0;
        font-size: 12px;
        font-weight: 600;
        color: #374151;
        line-height: 1.35;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .form-control {
        display: block;
        width: 100% !important;
        max-width: 100%;
        min-height: 40px;
        padding: 9px 12px !important;
        border-radius: 8px;
        border: 1px solid #E9EAEC;
        font-size: 13px;
        background: #ffffff;
        box-sizing: border-box;
        float: none !important;
        margin: 0 !important;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel input[type="file"].form-control {
        padding: 7px 10px !important;
        line-height: 1.4;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .form-control:focus {
        border-color: #5570F1;
        box-shadow: 0 0 0 3px rgba(85, 112, 241, 0.12);
        outline: none;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel #imagepreview {
        display: block;
        margin-top: 8px;
        max-width: 120px;
        border-radius: 6px;
        border: 1px solid #E9EAEC;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__footer .btn,
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__footer .btn-success,
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__footer .btn-primary,
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        min-width: 110px;
        padding: 8px 24px !important;
        margin: 0 !important;
        float: none !important;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        box-shadow: none !important;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__footer .btn-success,
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-btn {
        background: transparent !important;
        border: 1px solid #5570F1 !important;
        color: #5570F1 !important;
    }
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__footer .btn-success:hover,
    .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-btn:hover {
        background: rgba(85, 112, 241, 0.06) !important;
        border-color: #5570F1 !important;
        color: #4461E8 !important;
    }
    .activity-detail-portlet .detailblock .form-control {
        border-radius: 8px;
        border: 1px solid #E9EAEC;
        font-size: 13px;
    }
    .activity-detail-portlet .detailblock .form-control:focus {
        border-color: #5570F1;
        box-shadow: 0 0 0 3px rgba(85, 112, 241, 0.12);
    }
    .activity-detail-portlet .detailblock .btn-success {
        border-radius: 8px;
        padding: 8px 22px;
        font-weight: 600;
        min-height: 38px;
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
    @media (max-width: 767px) {
        .m-body .m-content.activity-detail-page-content {
            padding: 16px 12px;
        }
        .m-portlet.activity-detail-portlet > .m-portlet__head.activity-detail-head {
            padding: 18px 16px 16px !important;
        }
        .m-portlet.activity-detail-portlet > .m-portlet__body.activity-detail-body {
            padding: 16px !important;
        }
        .activity-detail-header__title {
            font-size: 20px;
        }
        .activity-detail-header {
            flex-direction: column;
            align-items: stretch;
        }
        .activity-detail-header__text {
            order: 1;
        }
        .activity-detail-header__actions {
            order: 2;
            margin-left: 0;
            width: 100%;
            justify-content: flex-start;
        }
        .activity-detail-portlet .detailblock .col-md-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        .activity-detail-portlet .activity-detail-infra-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__body {
            padding: 20px 16px !important;
            gap: 16px;
        }
        .activity-detail-portlet #m_accordion_nc_list > .detailblock.ttm-nc-submit-panel .ttm-nc-submit-panel__footer {
            padding: 14px 16px !important;
        }
    }
</style>
<div class="m-content activity-detail-page-content">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="activity-detail-header">
                    <div class="activity-detail-header__text">
                        <h1 class="activity-detail-header__title">NC Detail</h1>
                        <span class="activity-detail-header__id">#<?= $audit_id ?></span>
                    </div>
                    <div class="activity-detail-header__actions">
                        <a href="<?= $viewDetailsUrl; ?>" class="activity-detail-back-btn">
                            <span class="activity-detail-view-btn__icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                    <polyline points="15 3 21 3 21 9"/>
                                    <line x1="10" y1="14" x2="21" y2="3"/>
                                </svg>
                            </span>
                            View Details
                        </a>
                        <a href="<?= $backUrl; ?>" class="activity-detail-back-btn">
                            <span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body activity-detail-body">
            <div class="dynamic-buttons">
                <?php if (!empty($other_data->is_detailbtn_task)): ?>
                    <!-- @kiran@04062024 - detail screen as activity -->
                    <!-- site_url() . "admin/web/formviaform/main/auditedform/detail/new/" . $audit_id ."?redirect={$redirectBackViewButton}" -->
                <?php endif; ?>
                <?php if (!empty($nc_dynamic_button)) : ?>
                    <?php foreach ($nc_dynamic_button as $nc_button) : ?>
                        <?php if ($nc_button->button_url_type == 2) : ?>
                            <a href="javascript:void(0)" data-id="<?= $nc_button->modules_url_id ?>" class="btn btn-dark btn-dynamic botApibutton"><?= $nc_button->title ?></a>
                        <?php elseif ($nc_button->disp_new_tab == 2) : ?>
                            <a href="javascript:void(0)" data-url="<?= $nc_button->url ?>" class="btn btn-dark btn-dynamic api-button"><?= $nc_button->title ?></a>
                        <?php else : ?>
                            <a href="<?= $nc_button->url ?>" class="btn btn-dark btn-dynamic" <?= $nc_button->disp_new_tab == 1 ? 'target="_blank" rel="noopener noreferrer"' : '' ?>><?= $nc_button->title ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_nc_list" role="tablist">
                <?php $this->load->view("form_via_form/webaudit/tasktome/ttm_nc_detail_field_helpers"); ?>
                <?php $this->load->view("form_via_form/webaudit/tasktome/task_to_me_common_nc_detail_view", [
                    'nc_detail' => $nc_detail,
                    'dynamicLabel' => $dynamicLabel,
                    'screen' => 'task_to_me'
                ]); ?>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>

<script>
    $(document).on('focus', '.m_datepicker_completiondate', function() {
        $(this).datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose: true
        })
    });
</script>
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
    var dynamicVariables = {
        module_id: <?= json_encode(isset($module_id) ? $module_id : ''); ?>,
        form_id: <?= json_encode(isset($nc_detail) ? $nc_detail[0]->fvf_main_form_id : ''); ?>,
        audit_id: <?= json_encode(isset($audit_id) ? $audit_id : ''); ?>,
        nc_id: <?= json_encode(isset($nc_id) ? $nc_id : ''); ?>,
        section_id: <?= json_encode(isset($nc_detail) ? $nc_detail[0]->fvf_section_id : ''); ?>
    };

    replaceDynamicVariable(dynamicVariables);

    $(`#m_accordion_nclist_item_nc_tab_head`).trigger('click');
</script>
<script>
    $(document).ready(function() {
        $('.api-button').click(function() {
            var url = $(this).data('url');
            callAPI(url);
        });
    });
</script>
