<?php
$this->load->view("layout/header");
$edit_data = isset($edit_data) ? $edit_data : null;
$acknowledgement_id = isset($acknowledgement_id) ? $acknowledgement_id : '';
$is_edit = !empty($edit_data) && isset($edit_data->acknowlegment_status) && (int) $edit_data->acknowlegment_status === 0;
$form_title = $is_edit ? (string) $edit_data->acknowlegment_title : '';
$form_description = $is_edit ? (string) $edit_data->acknowlegment_description : '';
$form_checkbox_title = $is_edit ? (string) $edit_data->acknowlegment_checkbox_title : '';
$form_button_title = $is_edit ? (string) $edit_data->acknowlegment_button_title : '';
$list_data = !empty($user_acknowledgement_list) ? $user_acknowledgement_list : array();
$ack_preview_map = array();
$sessionUser = $this->session->userdata('is_user_logged_in');
$ackPreviewUserRole = (is_array($sessionUser) && isset($sessionUser['USER_ROLE'])) ? (int) $sessionUser['USER_ROLE'] : 0;
$isAckViewOnly = $ackPreviewUserRole === 1;
$ackFieldLimits = !empty($ack_field_limits) ? $ack_field_limits : array(
    'title' => 100,
    'description' => 1000,
    'checkbox_title' => 150,
    'button_title' => 50,
);
$ackTitleMax = (int) $ackFieldLimits['title'];
$ackDescriptionMax = (int) $ackFieldLimits['description'];
$ackCheckboxMax = (int) $ackFieldLimits['checkbox_title'];
$ackButtonMax = (int) $ackFieldLimits['button_title'];
$ackToggleText = function ($text) {
    $text = (string) $text;
    $safeFull = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    if (strlen($text) <= 50) {
        return $safeFull;
    }
    $safeShort = htmlspecialchars(substr($text, 0, 50), ENT_QUOTES, 'UTF-8');
    return '<span class="ack-text-clip">'
        . '<span class="ack-text-short">' . $safeShort . '...</span>'
        . '<span class="ack-text-full">' . $safeFull . '</span>'
        . ' <button type="button" class="ack-text-toggle">View more</button>'
        . '</span>';
};
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    .acknowledgement-table-portlet,
    #sample_1 {
        font-family: 'Outfit', sans-serif !important;
    }
    .acknowledgement-table-portlet {
        background-color: #FFFFFF !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        padding: 24px !important;
    }
    #sample_1_wrapper #sample_1 {
        border-collapse: collapse !important;
        border: none !important;
    }
    #sample_1_wrapper thead th,
    #sample_1_wrapper .dataTables_scrollHead thead th,
    #sample_1_wrapper .dataTables_scrollHead table thead th,
    .dataTables_scrollHead table thead th,
    #sample_1 thead th {
        background-color: #F8FAFC !important;
        color: #2C2D33 !important;
        font-size: 14px !important;
        font-weight: 400 !important;
        letter-spacing: normal !important;
        text-transform: uppercase !important;
        border-bottom: 1px solid #E1E2E9 !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        padding: 10px 12px !important;
        vertical-align: middle !important;
    }
    #sample_1_wrapper tbody td {
        padding: 10px 12px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #E1E2E9 !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        font-size: 14px !important;
        color: #6E7079 !important;
        font-family: Poppins !important;
        font-weight: 400;
        background-color: #FFFFFF !important;
    }
    #sample_1_wrapper tbody tr:hover td {
        background-color: #F8FAFC !important;
    }
    #sample_1_wrapper th:nth-child(2),
    #sample_1_wrapper td:nth-child(2),
    .dataTables_scrollHead th:nth-child(2),
    #sample_1_wrapper th:nth-child(3),
    #sample_1_wrapper td:nth-child(3),
    .dataTables_scrollHead th:nth-child(3),
    #sample_1_wrapper th:nth-child(4),
    #sample_1_wrapper td:nth-child(4),
    .dataTables_scrollHead th:nth-child(4),
    #sample_1_wrapper th:nth-child(5),
    #sample_1_wrapper td:nth-child(5),
    .dataTables_scrollHead th:nth-child(5) {
        min-width: 225px !important;
        width: 225px !important;
        white-space: normal !important;
    }
    #sample_1_wrapper #sample_1_filter {
        float: left !important;
        margin-bottom: 15px !important;
    }
    #sample_1_wrapper #sample_1_filter label {
        position: relative !important;
        display: inline-flex !important;
        align-items: center !important;
        margin-bottom: 0 !important;
        height: 40px !important;
        line-height: 1 !important;
    }
    #sample_1_wrapper #sample_1_filter img {
        position: absolute !important;
        left: 14px !important;
        top: 50% !important;
        right: auto !important;
        bottom: auto !important;
        transform: translateY(-50%) !important;
        margin: 0 !important;
        width: 14px !important;
        height: 14px !important;
        pointer-events: none !important;
        vertical-align: middle !important;
    }
    #sample_1_wrapper #sample_1_filter input {
        border: 1px solid #DBE3EE !important;
        border-radius: 10px !important;
        padding: 8px 16px 8px 38px !important;
        font-size: 14px !important;
        color: #1F2937 !important;
        background-color: #FFFFFF !important;
        height: 40px !important;
        line-height: 24px !important;
        outline: none !important;
        width: 260px !important;
        box-sizing: border-box !important;
    }
    table.dataTable.display tbody td{
        border-top: 1px solid #ddd !important;
        border-bottom: 1px solid #ddd !important;
    }
    #sample_1_wrapper .dt-buttons {
        float: right !important;
        margin-bottom: 15px !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    #sample_1_wrapper button.dt-button.buttons-excel,
    #sample_1_wrapper button.dt-button.buttons-pdf {
        background-color: #EAF8F0 !important;
        border: 1px solid #519C66 !important;
        color: #519C66 !important;
        border-radius: 10px !important;
        padding: 8px 20px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        height: 40px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        box-shadow: none !important;
        margin-left: 10px !important;
        text-transform: none !important;
    }
    /* // @shiv-shankar - UI change stacking search and Excel full width like the module images list */
    @media (max-width: 767px) {
        #sample_1_wrapper .dt-buttons {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            float: none !important;
            align-items: stretch !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        #sample_1_wrapper button.dt-button.buttons-excel,
        #sample_1_wrapper button.dt-button.buttons-pdf {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-bottom: 16px !important;
            justify-content: center !important;
            display: flex !important;
        }
        #sample_1_wrapper #sample_1_filter {
            float: none !important;
            text-align: left !important;
            margin-bottom: 12px !important;
            width: 100% !important;
            display: block !important;
        }
        #sample_1_wrapper #sample_1_filter label {
            width: 100% !important;
            display: block !important;
        }
        #sample_1_wrapper #sample_1_filter input {
            width: 100% !important;
            max-width: 100% !important;
            display: block !important;
            box-sizing: border-box !important;
        }
    }
    .sf-dt-footer {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 12px 20px !important;
        width: 100% !important;
        margin: 20px 0 0 0 !important;
        padding: 14px 18px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }
    .sf-dt-footer__meta {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 10px 18px !important;
    }
    .sf-dt-footer .dataTables_length,
    .sf-dt-footer .dataTables_info {
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .sf-dt-footer .dataTables_length select {
        width: auto !important;
        min-width: 68px !important;
        height: 36px !important;
        padding: 0 30px 0 12px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        background-color: #fff !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #334155 !important;
    }
    .sf-dt-footer .dataTables_info {
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #64748b !important;
    }
    .sf-dt-footer .dataTables_paginate {
        display: inline-flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        margin-left: auto !important;
        float: none !important;
        padding: 0 !important;
    }
    .sf-dt-footer .dataTables_paginate .paginate_button {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 36px !important;
        height: 36px !important;
        margin: 0 3px !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
        background: #fff !important;
        color: #475569 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        padding: 0 12px !important;
    }
    .sf-dt-footer .dataTables_paginate .paginate_button.current,
    .sf-dt-footer .dataTables_paginate .paginate_button.current:hover {
        background: #1f73bc !important;
        border-color: #1f73bc !important;
        color: #fff !important;
    }
    .dataTables_scroll {
        overflow: hidden !important;
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        margin-top: 15px !important;
        background-color: #FFFFFF !important;
    }
    div.dt-buttons{
        right: 0 !important;
    }
    button.dt-button{
        margin-right : 0 !important;
    }
    .dataTables_wrapper{
        margin-top:0 !important;
    }
    .company-header-container {
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        padding: 20px 24px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
        font-family: 'Outfit', sans-serif !important;
    }
    .add-acknowledgement-card {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important;
        padding: 32px !important;
        margin-bottom: 30px !important;
        font-family: 'Outfit', sans-serif !important;
    }
    .add-acknowledgement-card .m-portlet__head {
        border-bottom: none !important;
        height: auto !important;
        padding: 0 0 20px 0 !important;
    }
    .add-acknowledgement-card .m-portlet__body {
        padding: 0 !important;
    }
    .add-acknowledgement-card label {
        font-family: 'Outfit', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        margin-bottom: 8px !important;
    }
    .add-acknowledgement-card .form-control {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        padding: 8px 14px !important;
        font-size: 14px !important;
        color: #334155 !important;
        box-shadow: none !important;
        font-family: 'Outfit', sans-serif !important;
    }
    .add-acknowledgement-card textarea.form-control {
        height: auto !important;
        min-height: 90px !important;
    }
    .add-acknowledgement-card .form-control:focus {
        border-color: #3B82F6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
        outline: none !important;
    }
    .add-acknowledgement-card .form-control.is-invalid-custom,
    .add-acknowledgement-card .form-control.is-invalid-custom:focus {
        border-color: #EF4444 !important;
        box-shadow: none !important;
    }
    .add-acknowledgement-card label.ack-field-error {
        display: block !important;
        color: #EF4444 !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        line-height: 1.4 !important;
        margin: 4px 0 0 !important;
    }
    .add-acknowledgement-card .btn-success {
        background-color: #5670F1 !important;
        border: none !important;
        border-radius: 8px !important;
        color: #FFFFFF !important;
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 14px !important;
    }
    .add-acknowledgement-card .btn-secondary {
        background-color: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 8px !important;
        color: #6C7D91 !important;
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        text-decoration: none !important;
        display: inline-block !important;
    }
    .add-acknowledgement-card .btn-secondary:hover {
        background-color: #F8FAFC !important;
        color: #475569 !important;
        border-color: #CBD5E1 !important;
    }
    .ack-field-label-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }
    .ack-field-label-row label {
        margin-bottom: 0 !important;
    }
    .ack-char-count {
        font-family: 'Outfit', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #94A3B8;
        white-space: nowrap;
        float: right; /* @shiv-shankar - UI change placing the character count on the right side of the field */
    }
    #sample_1_wrapper .m-switch,
    #sample_1_wrapper .m-switch > label {
        position: relative;
        display: inline-block;
        vertical-align: middle;
    }
    #sample_1_wrapper .m-switch input:empty {
        margin-left: 0 !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        height: 100% !important;
    }
    body.ack-preview-open { overflow: hidden; }
    .ack-preview-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 10100;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-sizing: border-box;
    }
    .ack-preview-overlay.is-open { display: flex; }
    .ack-preview-overlay .ann-popup {
        pointer-events: auto;
        position: relative;
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        width: min(560px, 100%);
        height: auto;
        max-width: 100%;
        max-height: min(90vh, calc(100dvh - 32px));
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);
        box-sizing: border-box;
    }
    .ack-preview-overlay .ack-popup__close-x {
        display: none;
        position: absolute;
        top: 12px;
        right: 12px;
        width: 32px;
        height: 32px;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #64748B;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }
    .ack-preview-overlay.is-view-only .ack-popup__close-x {
        display: inline-flex;
    }
    .ack-preview-overlay .ack-popup__close-x:hover,
    .ack-preview-overlay .ack-popup__close-x:focus {
        background: #F1F5F9;
        color: #334155;
        outline: none;
    }
    .ack-preview-overlay .ack-popup__close-x svg {
        display: block;
        width: 16px;
        height: 16px;
    }
    .ack-preview-overlay .ann-popup__inner {
        display: flex;
        flex-direction: column;
        height: auto;
        max-height: min(90vh, calc(100dvh - 32px));
        padding: 24px 24px 20px;
        min-height: 0;
        box-sizing: border-box;
    }
    .ack-preview-overlay .ack-popup__icon {
        width: 56px;
        height: 56px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: #E8EEFE;
        color: #5B6CFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ack-preview-overlay .ack-popup__icon svg {
        display: block;
        width: 42px;
        height: 42px;
    }
    .ack-preview-overlay .ann-popup__title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
        margin: 0 0 8px;
        flex-shrink: 0;
        text-align: center;
        overflow-wrap: anywhere;
    }
    .ack-preview-overlay .ann-popup__desc {
        font-size: 14px;
        line-height: 1.6;
        color: #4B5563;
        margin: 0 0 16px;
        white-space: pre-wrap;
        overflow: auto;
        flex: 0 1 auto;
        min-height: 0;
        padding-right: 4px;
        overflow-wrap: anywhere;
    }
    .ack-preview-overlay .ack-popup__footer {
        flex-shrink: 0;
        padding-top: 0;
    }
    @media (max-width: 640px) {
        .ack-preview-overlay {
            padding: 12px;
            align-items: center;
        }
        .ack-preview-overlay .ann-popup {
            width: 100%;
            border-radius: 14px;
            max-height: min(92vh, calc(100dvh - 24px));
        }
        .ack-preview-overlay .ann-popup__inner {
            padding: 20px 16px 16px;
            max-height: min(92vh, calc(100dvh - 24px));
        }
        .ack-preview-overlay .ann-popup__title {
            font-size: 18px;
        }
        .ack-preview-overlay .ann-popup__desc {
            font-size: 13px;
            margin: 0 0 12px;
        }
    }
    .ack-preview-overlay .ack-popup__check {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0 0 10px;
        padding: 12px 14px;
        font-size: 14px;
        line-height: 1.45;
        color: #4B5563;
        cursor: pointer;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
    }
    .ack-preview-overlay .ack-popup__note {
        margin: 0 0 14px;
        padding: 0 2px;
        font-size: 12px;
        line-height: 1.5;
        color: #64748B;
        text-align: center;
    }
    .ack-preview-overlay .ack-popup__check input {
        width: 18px;
        height: 18px;
        margin: 2px 0 0;
        flex-shrink: 0;
        accent-color: #5B6CFF;
        background: #fff;
        border: 1px solid #CBD5E1;
        border-radius: 4px;
        appearance: auto;
    }
    .ack-preview-overlay .ack-popup__check span {
        min-width: 0;
        flex: 1 1 auto;
    }
    .ack-preview-overlay .ann-popup__actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ack-preview-overlay .ack-popup__submit-btn {
        border: none;
        background: #5570F1;
        color: #fff;
        border-radius: 8px;
        padding: 10px 18px;
        font-weight: 600;
        cursor: pointer;
        min-width: 120px;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ack-preview-overlay .ack-popup__submit-btn.is-disabled {
        background: #CBD5E1;
        cursor: not-allowed;
    }
    .dropdown-menu .ack-preview-open,
    .dropdown-menu .ack-launch-btn,
    .dropdown-menu .ack-delete-btn {
        display: block;
        width: 100%;
        text-align: left;
        background: transparent;
        border: 0;
        box-shadow: none;
        cursor: pointer;
    }
    #sample_1 .ack-text-clip {
        white-space: normal;
        display: inline-block;
        max-width: 225px;
        vertical-align: top;
    }
    #sample_1 .ack-text-full {
        display: none;
        white-space: pre-wrap;
    }
    #sample_1 .ack-text-clip.is-expanded .ack-text-short {
        display: none;
    }
    #sample_1 .ack-text-clip.is-expanded .ack-text-full {
        display: inline;
    }
    #sample_1 .ack-text-toggle {
        display: inline;
        border: none;
        background: none;
        color: #5570F1;
        font-size: 13px;
        font-weight: 600;
        padding: 0;
        cursor: pointer;
        font-family: 'Outfit', sans-serif;
    }
    #sample_1 .btn-status {
        width: auto !important;
        min-width: 82px;
        pointer-events: none;
        border: none;
        cursor: default;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container" style="margin-bottom: 24px !important;">
                <div class="col-md-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; flex-direction: column;">
                        <h1 class="main-page-title" style="margin: 0 0 2px 0 !important; font-size: 20px !important; font-weight: 600 !important; font-family: 'Outfit', sans-serif !important; color: #0F172A !important;">
                            <?= $is_edit ? 'Edit User Consent' : 'Add User Consent'; ?>
                        </h1>
                        <p class="main-page-desc" style="margin: 0 !important; font-size: 13px !important; color: #64748B !important; font-family: 'Outfit', sans-serif !important;">Manage user consent content, checkbox text and button title.</p>
                    </div>
                </div>
            </div>

            <div class="m-portlet m-portlet--tab add-acknowledgement-card">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-login__form m-form" id="userAcknowledgementForm" action="<?= site_url(); ?>admin/user/acknowledgement/add" method="post" novalidate>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php if ($is_edit) { ?>
                    <input type="hidden" name="acknowledgement_id" value="<?= (int) $acknowledgement_id; ?>">
                    <?php } ?>
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="ack-field-label-row">
                                        <label>Consent Title <span class="required-star">*</span></label>
                                        <span class="ack-char-count" data-ack-counter="acknowlegment_title"><?= strlen($form_title); ?> / <?= $ackTitleMax; ?></span>
                                    </div>
                                    <input class="form-control m-input" type="text" placeholder="Consent title" name="acknowlegment_title" maxlength="<?= $ackTitleMax; ?>" value="<?= htmlspecialchars($form_title, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Checkbox Title <span class="required-star">*</span></label>
                                    <span class="ack-char-count" data-ack-counter="acknowlegment_title"><?= strlen($form_checkbox_title); ?> / <?= $ackCheckboxMax; ?></span>
                                    <input class="form-control m-input" type="text" placeholder="Checkbox title" name="acknowlegment_checkbox_title" maxlength="<?= $ackCheckboxMax; ?>" value="<?= htmlspecialchars($form_checkbox_title, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Consent Description <span class="required-star">*</span></label>
                                    <span class="ack-char-count" data-ack-counter="acknowlegment_title"><?= strlen($form_description); ?> / <?= $ackDescriptionMax; ?></span>
                                    <textarea class="form-control m-input" name="acknowlegment_description" rows="4" maxlength="<?= $ackDescriptionMax; ?>" placeholder="Consent description"><?= htmlspecialchars($form_description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="ack-field-label-row">
                                        <label>Button Title <span class="required-star">*</span></label>
                                        <span class="ack-char-count" data-ack-counter="acknowlegment_button_title"><?= strlen($form_button_title); ?> / <?= $ackButtonMax; ?></span>
                                    </div>
                                    <input class="form-control m-input" type="text" placeholder="Button title" name="acknowlegment_button_title" maxlength="<?= $ackButtonMax; ?>" value="<?= htmlspecialchars($form_button_title, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot pl-0 pr-0 pb-0" style="border-top: 1px solid #E2E8F0 !important; padding: 20px 0 0 0 !important; margin-top: 24px !important; background: transparent !important;">
                            <div class="row">
                                <div class="col-12 text-right">
                                    <a href="<?= site_url(); ?>admin/user/acknowledgement/list" class="btn btn-secondary" style="margin-right: 10px;">Cancel</a>
                                    <button type="Submit" class="btn btn-success"><?= $is_edit ? 'Update' : 'Submit'; ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white acknowledgement-table-portlet" id="acknowledgement-table-container" style="display: none;">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Checkbox Title</th>
                        <th>Button Title</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list_data as $value) {
                        $row_id = (int) $value->id;
                        $row_title = (string) $value->acknowlegment_title;
                        $row_description = (string) $value->acknowlegment_description;
                        $row_checkbox = (string) $value->acknowlegment_checkbox_title;
                        $row_button = (string) $value->acknowlegment_button_title;
                        $row_status_code = (int) $value->acknowlegment_status;
                        $row_status = $row_status_code === 0 ? 'Draft' : ($row_status_code === 1 ? 'Live' : 'Archived');
                        $show_edit_delete = ($row_status_code === 0);
                        $ack_preview_map[$row_id] = array(
                            'title' => $row_title,
                            'description' => $row_description,
                            'checkbox' => $row_checkbox,
                            'button' => $row_button
                        );
                        $status_class = 'expired-color';
                        if ($row_status_code === 1) {
                            $status_class = 'active-color';
                        } elseif ($row_status_code === 2) {
                            $status_class = 'stopped-color';
                        }
                    ?>
                    <tr>
                        <td><?= $row_id; ?></td>
                        <td><?= $ackToggleText($row_title); ?></td>
                        <td><?= $ackToggleText($row_description); ?></td>
                        <td><?= $ackToggleText($row_checkbox); ?></td>
                        <td><?= $ackToggleText($row_button); ?></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-status <?= $status_class; ?>"><?= htmlspecialchars($row_status, ENT_QUOTES, 'UTF-8'); ?></button>
                        </td>
                        <td class="text-center">
                            <div class="dropdown">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" alt="Actions" style="margin-top: 4px">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <?php if ($show_edit_delete) { ?>
                                    <a class="dropdown-item" href="<?= site_url(); ?>admin/user/acknowledgement/list?acknowledgement_id=<?= $row_id; ?>">
                                        <img src="<?= site_url(); ?>assets/image_used/Metrix.svg" alt="Edit"> Edit
                                    </a>
                                    <button type="button" class="dropdown-item ack-delete-btn" data-id="<?= $row_id; ?>" data-title="<?= htmlspecialchars($row_title, ENT_QUOTES, 'UTF-8'); ?>">
                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg" alt="Delete"> Delete
                                    </button>
                                    <button type="button" class="dropdown-item ack-launch-btn" data-id="<?= $row_id; ?>">
                                        <img src="<?= site_url(); ?>assets/image_used/launch.svg" alt="Launch"> Launch
                                    </button>
                                    <?php } ?>
                                    <button type="button" class="dropdown-item ack-preview-open" data-id="<?= $row_id; ?>">
                                        <img src="<?= site_url(); ?>assets/image_used/view.svg" alt="View"> View
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="ack-preview-overlay" id="ackPreviewOverlay" aria-hidden="true">
    <div class="ann-popup" role="dialog" aria-modal="true" aria-labelledby="ackPreviewTitle" tabindex="-1">
        <button type="button" class="ack-popup__close-x" id="ackPreviewClose" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18"></path>
            </svg>
        </button>
        <div class="ann-popup__inner">
            <div class="ack-popup__icon" aria-hidden="true">
                <svg width="50" height="50" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2 4.5 5.5v5.2c0 5.1 3.4 9.8 7.5 11.3 4.1-1.5 7.5-6.2 7.5-11.3V5.5L12 2z"></path>
                    <path d="M12 8.2c-1.1 0-2 .8-2 1.8v.9h-.5c-.5 0-.9.4-.9.9v2.4c0 .5.4.9.9.9h5c.5 0 .9-.4.9-.9v-2.4c0-.5-.4-.9-.9-.9H14v-.9c0-1-.9-1.8-2-1.8zm0 1.2c.4 0 .7.3.7.6v.9h-1.4v-.9c0-.3.3-.6.7-.6z" fill="#E8EEFE"></path>
                </svg>
            </div>
            <h3 class="ann-popup__title" id="ackPreviewTitle"></h3>
            <p class="ann-popup__desc" id="ackPreviewDesc"></p>
            <div class="ack-popup__footer">
                <label class="ack-popup__check">
                    <input type="checkbox" id="ackPreviewCheckbox">
                    <span id="ackPreviewCheckboxLabel"></span>
                </label>
                <p class="ack-popup__note"><strong>Note:</strong> This is a preview only. Users will see this popup after login.</p>
                <div class="ann-popup__actions">
                    <button type="button" class="ack-popup__submit-btn is-disabled" id="ackPreviewSubmit" aria-disabled="true"></button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $(document).ready(function(){
        function getAckLengthMessage(fieldName, maxLength) {
            var messages = {
                acknowlegment_title: 'Consent title cannot exceed ' + maxLength + ' characters.',
                acknowlegment_description: 'Consent description cannot exceed ' + maxLength + ' characters.',
                acknowlegment_checkbox_title: 'Checkbox title cannot exceed ' + maxLength + ' characters.',
                acknowlegment_button_title: 'Button title cannot exceed ' + maxLength + ' characters.'
            };
            return messages[fieldName] || ('This field cannot exceed ' + maxLength + ' characters.');
        }

        function updateAckCharCounter(input) {
            var $counter = $('#userAcknowledgementForm .ack-char-count[data-ack-counter="' + input.name + '"]');
            if (!$counter.length) {
                return;
            }
            var maxLength = parseInt(input.getAttribute('maxlength'), 10);
            var currentLength = (input.value || '').length;
            if (isNaN(maxLength)) {
                $counter.text(String(currentLength));
                return;
            }
            $counter.text(currentLength + ' / ' + maxLength);
        }

        function trimAckFieldValue(value) {
            return $.trim(value || '');
        }

        $('#userAcknowledgementForm').validate({
            rules: {
                acknowlegment_title: {
                    required: true,
                    maxlength: <?= (int) $ackTitleMax; ?>,
                    normalizer: trimAckFieldValue
                },
                acknowlegment_description: {
                    required: true,
                    maxlength: <?= (int) $ackDescriptionMax; ?>,
                    normalizer: trimAckFieldValue
                },
                acknowlegment_checkbox_title: {
                    required: true,
                    maxlength: <?= (int) $ackCheckboxMax; ?>,
                    normalizer: trimAckFieldValue
                },
                acknowlegment_button_title: {
                    required: true,
                    maxlength: <?= (int) $ackButtonMax; ?>,
                    normalizer: trimAckFieldValue
                }
            },
            messages: {
                acknowlegment_title: {
                    required: 'Consent title is required.',
                    maxlength: getAckLengthMessage('acknowlegment_title', <?= (int) $ackTitleMax; ?>)
                },
                acknowlegment_description: {
                    required: 'Consent description is required.',
                    maxlength: getAckLengthMessage('acknowlegment_description', <?= (int) $ackDescriptionMax; ?>)
                },
                acknowlegment_checkbox_title: {
                    required: 'Checkbox title is required.',
                    maxlength: getAckLengthMessage('acknowlegment_checkbox_title', <?= (int) $ackCheckboxMax; ?>)
                },
                acknowlegment_button_title: {
                    required: 'Button title is required.',
                    maxlength: getAckLengthMessage('acknowlegment_button_title', <?= (int) $ackButtonMax; ?>)
                }
            },
            errorElement: 'label',
            errorClass: 'ack-field-error',
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid-custom');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid-custom');
            },
            submitHandler: function(form) {
                $(form).find('[name="acknowlegment_title"], [name="acknowlegment_description"], [name="acknowlegment_checkbox_title"], [name="acknowlegment_button_title"]').each(function() {
                    this.value = trimAckFieldValue(this.value);
                    updateAckCharCounter(this);
                });
                form.submit();
            }
        });

        $('#userAcknowledgementForm').on('input', 'input, textarea', function() {
            updateAckCharCounter(this);
        });
        $('#userAcknowledgementForm').find('[name="acknowlegment_title"], [name="acknowlegment_button_title"]').each(function() {
            updateAckCharCounter(this);
        });

        function getAckExcelCellText(data, node) {
            var $full = $(node).find('.ack-text-full');
            if ($full.length) {
                return $.trim($full.text());
            }
            if (node) {
                return $.trim($(node).text());
            }
            if (data === null || typeof data === 'undefined') {
                return '';
            }
            return String(data);
        }

        $('#sample_1').DataTable({
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4],
                        modifier: {
                            page: 'all',
                            search: 'applied',
                            order: 'applied'
                        },
                        format: {
                            body: function (data, row, column, node) {
                                return getAckExcelCellText(data, node);
                            }
                        }
                    }
                }
            ],
            "language": {
                "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 10,
            "drawCallback": function() {
                var $wrapper = $('#sample_1_wrapper');
                var $footer = $wrapper.children('.sf-dt-footer').first();
                if (!$footer.length) {
                    $footer = $('<div class="sf-dt-footer" aria-label="Table pagination"></div>');
                    $wrapper.append($footer);
                }
                var $meta = $footer.children('.sf-dt-footer__meta').first();
                if (!$meta.length) {
                    $meta = $('<div class="sf-dt-footer__meta"></div>');
                    $footer.prepend($meta);
                }
                $wrapper.children('.dataTables_length').appendTo($meta);
                $wrapper.children('.dataTables_info').appendTo($meta);
                $wrapper.children('.dataTables_paginate').appendTo($footer);
            },
            "lengthMenu": [ 10, 50, 100, 200, 500, 1000 ],
            "bSort": false,
            "initComplete": function() {
                $('#acknowledgement-table-container').fadeIn(200);
                setTimeout(function(){
                    var table = $('#sample_1').DataTable();
                    table.columns.adjust();
                }, 100);
            }
        });

        $('#sample_1').on('click', '.ack-text-toggle', function(event) {
            event.preventDefault();
            event.stopPropagation();
            var $wrap = $(this).closest('.ack-text-clip');
            $wrap.toggleClass('is-expanded');
            $(this).text($wrap.hasClass('is-expanded') ? 'View less' : 'View more');
        });

        function postAckLaunch(acknowledgementId) {
            $.ajax({
                type: 'POST',
                url: site_url + 'admin/user/acknowledgement/launch',
                dataType: 'json',
                data: {
                    acknowledgement_id: acknowledgementId
                },
                success: function(response) {
                    if (response && response.status === true) {
                        window.location.href = site_url + 'admin/user/acknowledgement/list';
                        return;
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Unable to launch',
                            text: (response && response.message) ? response.message : 'Please try again.',
                            icon: 'error'
                        });
                    }
                },
                error: function() {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Unable to launch',
                            text: 'Please try again.',
                            icon: 'error'
                        });
                    }
                }
            });
        }

        $(document).off('click.ackLaunch').on('click.ackLaunch', '.ack-launch-btn', function(event) {
            event.preventDefault();
            event.stopPropagation();
            var acknowledgementId = $(this).attr('data-id');
            if (!acknowledgementId) {
                return;
            }
            $('.dropdown-menu.show').removeClass('show');
            if (typeof Swal === 'undefined') {
                if (window.confirm('This will set the selected consent to Live and archive all other active consents.')) {
                    postAckLaunch(acknowledgementId);
                }
                return;
            }
            Swal.fire({
                title: 'Launch this consent?',
                text: 'This will set the selected consent to Live and archive all other active consents.',
                icon: 'warning',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#5570F1',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Yes, launch it',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.value === true || result.isConfirmed === true) {
                    postAckLaunch(acknowledgementId);
                }
            });
        });

        function getAckDeleteUrl(acknowledgementId) {
            return site_url + 'admin/user/acknowledgement/delete?acknowledgement_id=' + encodeURIComponent(acknowledgementId);
        }

        function getAckDeleteMessage(title) {
            if (title !== '') {
                return 'This will delete "' + title + '". This action cannot be undone from the list.';
            }
            return 'This will delete the selected consent.';
        }

        function goToAckDelete(acknowledgementId) {
            window.location.href = getAckDeleteUrl(acknowledgementId);
        }

        $(document).off('click.ackDelete').on('click.ackDelete', '.ack-delete-btn', function(event) {
            event.preventDefault();
            event.stopPropagation();
            var $btn = $(this);
            var acknowledgementId = $btn.attr('data-id');
            var title = $.trim($btn.attr('data-title') || '');
            if (!acknowledgementId) {
                return;
            }
            $('.dropdown-menu.show').removeClass('show');
            $('.dropdown.show').removeClass('show');
            if (typeof Swal === 'undefined') {
                if (window.confirm(getAckDeleteMessage(title))) {
                    goToAckDelete(acknowledgementId);
                }
                return;
            }
            Swal.fire({
                title: 'Delete this consent?',
                text: getAckDeleteMessage(title),
                icon: 'warning',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Delete',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.value === true || result.isConfirmed === true) {
                    goToAckDelete(acknowledgementId);
                }
            });
        });

        $('#sample_1').on('change', '.acknowledgement_status_change', function(event) {
            var $this = $(event.target);
            var state = event.target.checked;
            var acknowledgementId = $this.attr('rel');
            var status = state === true ? 1 : 0;

            $.ajax({
                type: 'POST',
                url: site_url + 'admin/user/acknowledgement/change-status',
                dataType: 'json',
                data: {
                    acknowledgement_id: acknowledgementId,
                    acknowlegment_status: status
                },
                success: function(response) {
                    if (!response || response.status !== true) {
                        $this.prop('checked', !state);
                    }
                },
                error: function() {
                    $this.prop('checked', !state);
                }
            });
        });

        var ackPreviewMap = <?= json_encode($ack_preview_map, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var isAckViewOnly = <?= $isAckViewOnly ? 'true' : 'false'; ?>;

        function getAckPreviewData($btn) {
            var rowId = String($btn.attr('data-id') || '');
            if (ackPreviewMap && ackPreviewMap[rowId]) {
                return ackPreviewMap[rowId];
            }
            return null;
        }

        function isAckPreviewOpen() {
            return $('#ackPreviewOverlay').hasClass('is-open');
        }

        function canCloseAckPreviewWithoutCheck() {
            return isAckViewOnly === true;
        }

        function hideAckActionMenus() {
            $('.dropdown-menu.show').removeClass('show');
            $('.dropdown.show').removeClass('show');
        }

        function syncAckPreviewButton() {
            var isBlocked = !$('#ackPreviewCheckbox').is(':checked');
            $('#ackPreviewSubmit').toggleClass('is-disabled', isBlocked);
            $('#ackPreviewSubmit').attr('aria-disabled', isBlocked ? 'true' : 'false');
        }

        function closeAckPreview() {
            $('#ackPreviewOverlay').removeClass('is-open is-view-only').attr('aria-hidden', 'true');
            $('body').removeClass('ack-preview-open');
        }

        function fillAckPreview(data) {
            var checkboxTitle = data.checkbox || 'I acknowledge that I have read this notice.';
            var buttonTitle = data.button || 'Continue';
            $('#ackPreviewTitle').text(data.title || '');
            $('#ackPreviewDesc').text(data.description || '');
            $('#ackPreviewCheckboxLabel').text(checkboxTitle);
            $('#ackPreviewSubmit').text(buttonTitle);
            $('#ackPreviewCheckbox').prop('checked', false);
            syncAckPreviewButton();
        }

        function openAckPreview($btn) {
            var data = getAckPreviewData($btn);
            if (!data) {
                return;
            }
            fillAckPreview(data);
            hideAckActionMenus();
            $('#ackPreviewOverlay')
                .appendTo('body')
                .toggleClass('is-view-only', canCloseAckPreviewWithoutCheck())
                .addClass('is-open')
                .attr('aria-hidden', 'false');
            $('body').addClass('ack-preview-open');
            $('#ackPreviewOverlay .ann-popup').trigger('focus');
        }

        function handleAckPreviewEscape(event) {
            if (!isAckPreviewOpen()) {
                return;
            }
            if (event.key !== 'Escape' && event.which !== 27) {
                return;
            }
            event.preventDefault();
            event.stopPropagation();
            if (canCloseAckPreviewWithoutCheck()) {
                closeAckPreview();
            }
        }

        document.addEventListener('keydown', handleAckPreviewEscape, true);

        $(document).off('click.ackPreviewOpen').on('click.ackPreviewOpen', '.ack-preview-open', function(event) {
            event.preventDefault();
            event.stopPropagation();
            openAckPreview($(this));
        });

        $('#ackPreviewClose').on('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            if (!canCloseAckPreviewWithoutCheck()) {
                return;
            }
            closeAckPreview();
        });
        $('#ackPreviewCheckbox').on('change input click', function(event) {
            event.stopPropagation();
            syncAckPreviewButton();
        });
        $('#ackPreviewSubmit').on('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            if ($(this).hasClass('is-disabled')) {
                return;
            }
            closeAckPreview();
        });
        $('#ackPreviewOverlay').on('click', function(event) {
            event.stopPropagation();
        });
        $('#ackPreviewOverlay .ann-popup').on('click', function(event) {
            event.stopPropagation();
        });
    });
</script>
