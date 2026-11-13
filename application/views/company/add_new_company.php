<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style type="text/css">
    /* Premium Modern Styling for Add New Company Page */
    .company-form-container {
        font-family: 'Outfit', sans-serif !important;
        background-color: #F8FAFC !important;
        padding: 30px 10px !important;
    }

    .main-page-title {
        font-family: 'Outfit', sans-serif !important;
        font-weight: 700 !important;
        font-size: 26px !important;
        color: #0F172A !important;
        margin-bottom: 6px !important;
    }

    .main-page-desc {
        font-family: 'Outfit', sans-serif !important;
        font-size: 14px !important;
        color: #64748B !important;
        margin-bottom: 25px !important;
    }

    .company-card {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important;
        padding: 32px !important;
        margin-bottom: 30px !important;
    }

    /* Section Headers */
    .form-section-header {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        font-size: 16px !important;
        font-weight: 600 !important;
        color: #0F172A !important;
        padding-bottom: 12px !important;
        border-bottom: 1px solid #F1F5F9 !important;
        margin-top: 30px !important;
        margin-bottom: 20px !important;
    }

    .form-section-header:first-of-type {
        margin-top: 0 !important;
    }

    .form-section-header svg {
        color: #1E3A8A !important;
        stroke: #1E3A8A !important;
    }

    /* Form Fields Styling */
    .form-group label {
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        margin-bottom: 6px !important;
    }

    .form-group label span.required-star {
        color: #EF4444 !important;
    }

    .form-control, .select2-container--default .select2-selection--single {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        padding: 8px 14px !important;
        font-size: 14px !important;
        color: #334155 !important;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
    }

    .select2-container--default .select2-selection--single {
        padding: 6px 10px !important;
    }

    .form-control:focus, .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #3B82F6 !important;
        background-color: #FFFFFF !important;
    }

    /* Base URL Input Group */
    .input-group-custom {
        display: flex !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        overflow: hidden !important;
    }

    .input-group-custom .input-group-prefix {
        background-color: #F1F5F9 !important;
        color: #64748B !important;
        padding: 0 16px !important;
        display: flex !important;
        align-items: center !important;
        font-size: 14px !important;
        border-right: 1px solid #CBD5E1 !important;
        user-select: none !important;
    }

    .input-group-custom .form-control {
        border: none !important;
        border-radius: 0 !important;
        flex: 1 !important;
    }

    /* Switch Styling */
    .switch-row {
        margin: 20px 0 !important;
    }

    .switch-label-text {
        font-size: 14px !important;
        font-weight: 500 !important;
        color: #475569 !important;
    }

    /* Logo Upload Section */
    .logo-upload-container {
        display: flex !important;
        gap: 20px !important;
        align-items: center !important;
    }

    .logo-upload-zone {
        flex: 1 !important;
        border: 2px dashed #CBD5E1 !important;
        border-radius: 8px !important;
        background-color: #F8FAFC !important;
        padding: 20px !important;
        text-align: center !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
    }

    .logo-upload-zone:hover {
        border-color: #3B82F6 !important;
        background-color: #EFF6FF !important;
    }

    .logo-upload-zone .upload-text {
        font-size: 13px !important;
        color: #475569 !important;
        margin-top: 6px !important;
    }

    .logo-upload-zone .upload-text .upload-link {
        color: #1D4ED8 !important;
        font-weight: 600 !important;
    }

    .logo-upload-zone .upload-hint {
        font-size: 11px !important;
        color: #94A3B8 !important;
        margin-top: 4px !important;
    }

    .logo-preview-box {
        width: 100px !important;
        height: 100px !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 8px !important;
        overflow: hidden !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #FFFFFF !important;
    }

    .logo-preview-box img {
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: contain !important;
    }

    /* Color Picker Styles */
    .color-pickers-row {
        display: flex !important;
        gap: 20px !important;
        flex-wrap: wrap !important;
    }

    .color-picker-control {
        flex: 1 !important;
        min-width: 200px !important;
    }

    .color-picker-input-group {
        display: flex !important;
        align-items: center !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        height: 42px !important;
        overflow: hidden !important;
        padding-left: 10px !important;
        position: relative !important;
    }

    .color-preview-swatch {
        width: 38px !important;
        height: 24px !important;
        border-radius: 4px !important;
        border: 1px solid rgba(0,0,0,0.1) !important;
        cursor: pointer !important;
    }

    .color-hex-text-input {
        border: none !important;
        height: 100% !important;
        flex: 1 !important;
        padding: 0 12px !important;
        font-size: 14px !important;
        color: #334155 !important;
        font-family: monospace !important;
        background: transparent !important;
    }

    .color-hex-text-input:focus {
        outline: none !important;
    }

    /* Datepicker Styling with Icon */
    .datepicker-wrapper {
        position: relative !important;
    }

    .datepicker-wrapper .calendar-icon {
        position: absolute !important;
        right: 14px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        pointer-events: none !important;
        color: #64748B !important;
    }

    /* // @shiv-shankar - UI change keeping the DD-MM-YYYY field clear of the calendar icon and usable on small screens */
    .datepicker-wrapper .form-control {
        width: 100% !important;
        padding-right: 40px !important;
    }

    .datepicker-dropdown {
        font-family: 'Outfit', sans-serif !important;
        z-index: 10050 !important;
    }

    @media (max-width: 767px) {
        .datepicker-dropdown {
            left: 8px !important;
            right: 8px !important;
            width: auto !important;
            max-width: calc(100vw - 16px) !important;
        }
        .form-actions-footer {
            flex-wrap: wrap !important;
            margin-right: 0 !important;
        }
        .form-actions-footer .btn-cancel-custom,
        .form-actions-footer .btn-submit-custom {
            width: 100% !important;
        }
    }

    /* Production Planning Custom Radio Cards */
    .planning-desc-text {
        font-size: 13px !important;
        color: #64748B !important;
        margin-bottom: 15px !important;
    }

    .planning-options-grid {
        display: flex !important;
        gap: 15px !important;
        flex-wrap: wrap !important;
    }

    .planning-option-card {
        flex: 1 !important;
        min-width: 180px !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 8px !important;
        padding: 16px 20px !important;
        background-color: #FFFFFF !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        user-select: none !important;
        margin-bottom: 0 !important;
    }

    .planning-option-card:hover {
        border-color: #CBD5E1 !important;
        background-color: #F8FAFC !important;
    }

    .planning-option-card input[type="radio"] {
        display: none !important;
    }

    .radio-custom-circle {
        width: 18px !important;
        height: 18px !important;
        border: 2px solid #CBD5E1 !important;
        border-radius: 50% !important;
        display: inline-block !important;
        position: relative !important;
        transition: all 0.2s ease !important;
    }

    .planning-option-card input[type="radio"]:checked + .radio-custom-circle {
        border-color: #1E3A8A !important;
    }

    .planning-option-card input[type="radio"]:checked + .radio-custom-circle::after {
        content: "" !important;
        width: 10px !important;
        height: 10px !important;
        background-color: #1E3A8A !important;
        border-radius: 50% !important;
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
    }

    .planning-option-card.active-card {
        border-color: #1E3A8A !important;
        background-color: #F0F4FF !important;
    }

    .card-text-wrapper {
        display: flex !important;
        flex-direction: column !important;
    }

    .card-text-wrapper .card-title {
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #0F172A !important;
    }

    .card-text-wrapper .card-subtitle {
        font-size: 12px !important;
        color: #64748B !important;
        margin-top: 2px !important;
    }

    /* Actions Footer Buttons */
    .form-actions-footer {
        display: flex !important;
        justify-content: flex-end !important;
        gap: 12px !important;
        margin-right: 35px !important;
        margin-top: 40px !important;
        border-top: 1px solid #F1F5F9 !important;
        padding-top: 25px !important;
    }

    .btn-cancel-custom {
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        color: #475569 !important;
        font-weight: 500 !important;
        padding: 10px 24px !important;
        border-radius: 6px !important;
        font-size: 14px !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
    }

    .btn-cancel-custom:hover {
        background-color: #F8FAFC !important;
        color: #1E293B !important;
        border-color: #94A3B8 !important;
    }

    .btn-submit-custom {
        background-color: #1E60F2 !important;
        border: 1px solid transparent !important;
        color: #FFFFFF !important;
        font-weight: 500 !important;
        padding: 10px 28px !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        transition: all 0.2s ease !important;
        cursor: pointer !important;
    }

    .btn-submit-custom:hover {
        background-color: #1D4ED8 !important;
    }

    /* Custom Form Validation Styles */
    .invalid-feedback-custom {
        display: block !important;
        color: #EF4444 !important;
        font-size: 12px !important;
        margin-top: 4px !important;
        font-weight: 400 !important;
    }

    /* @shiv.shankar - Added custom invalid styling to consistently highlight validation errors across input fields, Select2 dropdowns, and input groups. */
    .is-invalid-custom, .select2-container--default .select2-selection--single.is-invalid-custom,
    .input-group-custom.is-invalid-custom {
        border-color: #EF4444 !important;
    }

    /* Custom Twin Header styles matching list page */
    .company-header-container {
        border-radius: 12px !important;
        border: 1px solid #E2E8F0 !important;
        background-color: #FFFFFF !important;
        padding: 20px 24px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01) !important;
    }
    .company-active-tab {
        background-color: #5670F1 !important;
        border: 1px solid transparent !important;
        color: #FFFFFF !important;
        padding: 10px 20px !important;
        border-radius: 4px !important;
        font-weight: 400 !important;
        font-size: 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    .company-active-tab img {
        filter: brightness(0) invert(1) !important;
    }
    .company-inactive-tab {
        background-color: #F8FAFC !important;
        border: 1px solid transparent !important;
        color: #6C7D91 !important;
        padding: 10px 20px !important;
        border-radius: 4px !important;
        font-weight: 400 !important;
        font-size: 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    .company-inactive-tab img {
        filter: grayscale(100%) opacity(0.6) !important;
    }
    .company-inactive-tab:hover {
        background-color: #E9ECF8 !important;
        border-color: transparent !important;
        color: #5670F1 !important;
    }
    .company-inactive-tab:hover img {
        filter: none !important;
    }
    .company-back-btn {
        background-color: #FFFFFF !important;
        border: 1px solid #3B82F6 !important;
        color: #3B82F6 !important;
        padding: 8px 20px !important;
        border-radius: 8px !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    .company-back-btn:hover {
        background-color: #EFF6FF !important;
        border-color: #1D4ED8 !important;
        color: #1D4ED8 !important;
        text-decoration: none !important;
    }
</style>


<!-- @shiv.shankar - Added class col-sm-12 for small screens and make sure it is applied to all rows and columns for consistency.-->
<div class="m-content company-form-container">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <!-- Tabs Row matching standard digital_twin_header pattern -->
            <div class="row mb-0 bg-white ml-0 mr-0 company-header-container">
                <div class="col-md-12 col-sm-12 btn-twin-header pl-0 pr-0" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; flex-direction: column;">
                        <h1 class="main-page-title" style="margin: 0 0 2px 0 !important; font-size: 20px !important; font-weight: 600 !important;"><?=isset($company_id) ? "Edit Company" : "Add Company";?></h1>
                        <p class="main-page-desc" style="margin: 0 !important; font-size: 13px !important; color: #64748B !important;">Configure enterprise settings and administrative credentials for the organization.</p>
                    </div>
                    <div>
                        <a href="<?=site_url('admin/company/list');?>" class="company-back-btn">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-top: -1px;"><polyline points="15 18 9 12 15 6"></polyline></svg> Back
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="company-card">
                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form" action="<?=site_url();?>admin/company/register" method="post" id="addCompanyForm" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                    <input type="hidden" name="register_admin" value="yes">
                    
                    <?php if(isset($company_id) && $company_id): ?>
                        <input type="hidden" name="company_id" value="<?=$company_id;?>">
                        <input type="hidden" name="company_admin_id" id="user_id_id" value="<?=isset($company_admindata) && $company_admindata !='' ? $company_admindata->user_id : "";?>">
                    <?php endif; ?>

                    <!-- Section: Company Information -->
                    <div class="form-section-header">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="9" y1="22" x2="9" y2="16"></line><line x1="15" y1="22" x2="15" y2="16"></line><line x1="9" y1="16" x2="15" y2="16"></line><path d="M8 6h.01"></path><path d="M16 6h.01"></path><path d="M8 10h.01"></path><path d="M16 10h.01"></path><path d="M12 6h.01"></path><path d="M12 10h.01"></path></svg>
                        Company Information
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 col-sm-12 form-group">
                            <label>Company Name <span class="required-star">*</span></label>
                            <input class="form-control" type="text" placeholder="e.g. Acme Corp" name="company_name" data-current="<?=isset($company_id) && !empty($edit_data) ? htmlspecialchars($edit_data->company_name, ENT_QUOTES) : "";?>" value="<?=isset($company_id) && !empty($edit_data) ? htmlspecialchars($edit_data->company_name, ENT_QUOTES) : "";?>" maxlength="100" required>
                        </div>
                        <div class="col-md-6 col-sm-12 form-group">
                            <label>Industry <span class="required-star">*</span></label>
                            <select id="industry_id" name="industry_id" class="form-control" required>
                                <option value=""></option>
                                <?php
                                    $industry_list = $this->Sitefunction->getTableData("industries");
                                    foreach ($industry_list as $key => $value) {
                                ?>
                                    <option value="<?=$value->industry_id;?>" <?=isset($company_id) && $edit_data->industry_id == $value->industry_id ? "selected" : "";?>><?=$value->industry_name;?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-12 col-sm-12 form-group" style="margin-top: 15px;">
                            <label>Base URL</label>
                            <div class="input-group-custom">
                                <div class="input-group-prefix">https://</div>
                                <input class="form-control" type="text" placeholder="company-portal.com" name="company_base_url" autocomplete="off" value="<?=isset($company_id) ? $edit_data->company_base_url : "";?>">
                            </div>
                        </div>
                    </div>

                    <!-- Section: Contact Person -->
                    <div class="form-section-header">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Contact Person
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 col-sm-12 form-group">
                            <label>Firstname <span class="required-star">*</span></label>
                            <input class="form-control" type="text" placeholder="John" name="firstname" value="<?=isset($company_id) ? $company_admindata->firstname : "";?>" required>
                        </div>
                        <div class="col-md-6 col-sm-12 form-group">
                            <label>Lastname <span class="required-star">*</span></label>
                            <input class="form-control" type="text" placeholder="Doe" name="lastname" value="<?=isset($company_id) ? $company_admindata->lastname : "";?>" required>
                        </div>
                        <div class="col-md-12 col-sm-12 form-group" style="margin-top: 15px;">
                            <label>Email <span class="required-star">*</span></label>
                            <input class="form-control" type="email" placeholder="john.doe@company.com" name="email" data-current="<?=isset($company_id) && !empty($company_admindata) ? htmlspecialchars($company_admindata->email, ENT_QUOTES) : "";?>" value="<?=isset($company_id) && !empty($company_admindata) ? htmlspecialchars($company_admindata->email, ENT_QUOTES) : "";?>" autocomplete="nope" required>
                        </div>
                    </div>
 
                    <!-- Section: Credentials & Settings -->
                    <div class="form-section-header">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        Credentials & Settings
                    </div>
                    
                    <div class="row">
                        <!-- <div class="col-md-6 col-sm-12 form-group">
                            <label>Initial Password<?php if (empty($company_id)): ?> <span class="required-star">*</span><?php endif; ?></label>
                            <input class="form-control" type="password" placeholder="<?= empty($company_id) ? '••••••••' : 'Leave blank to keep current password'; ?>" id="password" name="password" value="" <?= empty($company_id) ? 'required' : ''; ?> autocomplete="new-password">
                        </div> -->
                        
                        <!-- @shiv.shankar - Added custom password input styles and make sure it is applied to all rows and columns for consistency.-->
                        <div class="col-md-6 col-sm-12 form-group">
                            <label>Initial Password<?php if (empty($company_id)): ?> <span class="required-star">*</span><?php endif; ?></label>
                            <div class="password-input-wrapper" style="position: relative; display: flex;">
                                <input class="form-control" type="password" placeholder="<?= empty($company_id) ? '••••••••' : 'Leave blank to keep current password'; ?>" id="password" name="password" value="" <?= empty($company_id) ? 'required' : ''; ?> autocomplete="new-password" style="padding-right: 70px;">
                                
                                <div style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%); display: flex; gap: 2px;">
                                    <button type="button" class="btn btn-sm toggle-password" style="background: transparent; border: none; padding: 4px; color: #64748B; cursor: pointer;" title="Show/Hide Password">
                                        <!-- Eye Icon -->
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </button>
                                    <button type="button" class="btn btn-sm generate-password" style="background: transparent; border: none; padding: 4px; color: #1E60F2; cursor: pointer;" title="Auto-Generate Password">
                                        <!-- Wand Icon -->
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2v6h-6"></path><path d="M21 13a9 9 0 1 1-3-7.7L21 8"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12 form-group">
                            <label>Employee-Id Prefix</label>
                            <input class="form-control" type="text" placeholder="e.g. EMP-" name="emp_id_prefix" autocomplete="off" value="<?=isset($company_id) ? $edit_data->emp_id_prefix : "";?>">
                        </div>
                        
                        <div class="col-md-12 col-sm-12">
                            <div class="switch-row" style="display: flex; align-items: center; gap: 10px; margin: 20px 0 !important;">
                                <span class="m-switch m-switch--outline m-switch--warning">
                                    <label class="mb-0">
                                        <input type="checkbox" id="super_dashboard_status" name="super_dashboard_status" value="1" <?=!empty($edit_data) && $edit_data->super_dashboard_status == "1" ? "checked" : ''; ?> >
                                        <span></span>
                                    </label>
                                </span>
                                <label for="super_dashboard_status" class="switch-label-text mb-0" style="cursor: pointer;">Enable Super Dashboard Status</label>
                            </div>
                            <?php if(isset($company_id) && $company_id > 0) : ?>
                                <div class="switch-row" style="display: flex; align-items: center; gap: 10px; margin: 20px 0 !important;">
                                    <span class="m-switch m-switch--outline m-switch--warning">
                                        <label class="mb-0">
                                            <input type="checkbox" id="employee_salary_status" name="employee_salary_status" value="1" <?=!empty($edit_data) && $edit_data->employee_salary_status == 1 ? "checked" : ''; ?> >
                                            <span></span>
                                        </label>
                                    </span>
                                    <label for="employee_salary_status" class="switch-label-text mb-0" style="cursor: pointer;">Employee Salary</label>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Section: Branding & Validity -->
                    <div class="form-section-header">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 14.7255 3.09032 17.1962 4.85857 19C5.32111 19.4625 5.21041 20.0883 4.9392 20.6307L4.5 21.5L5.3693 21.0608C5.91169 20.7896 6.53748 20.6789 7 21.1414C8.80383 22.9097 11.2745 22 12 22Z"></path><circle cx="7.5" cy="10.5" r="1.5"></circle><circle cx="11.5" cy="7.5" r="1.5"></circle><circle cx="16.5" cy="9.5" r="1.5"></circle><circle cx="15.5" cy="14.5" r="1.5"></circle></svg>
                        Branding & Validity
                    </div>
                    
                    <div class="row">
                        <!-- Logo Upload Box -->
                        <div class="col-md-6 col-sm-12 form-group">
                            <label>Company Logo</label>
                            <div class="logo-upload-container">
                                <div class="logo-upload-zone" onclick="document.getElementById('company_logo_input').click();">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 8px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                    <div class="upload-text"><span class="upload-link">Upload a file</span> or drag and drop</div>
                                    <div class="upload-hint">PNG, JPG, SVG up to 5MB</div>
                                    <input type="file" id="company_logo_input" name="company_logo" accept="image/*" style="display: none;" onchange="readImageUpload1(this);">
                                </div>
                                <div class="logo-preview-box">
                                    <?php if(isset($edit_data) && $edit_data->company_logo): ?>
                                        <img id="imagepreview" src="<?=site_url();?>uploads/company_logos/<?=$edit_data->company_logo;?>">
                                    <?php else: ?>
                                        <img id="imagepreview" src="" style="display: none;">
                                        <svg id="preview-placeholder-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                    <?php endif;?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Theme and Font Colors & Valid Till -->
                        <div class="col-md-6 col-sm-12">
                            <div class="color-pickers-row">
                                <div class="color-picker-control form-group">
                                    <label>Theme Color</label>
                                    <div class="color-picker-input-group">
                                        <div class="color-preview-swatch" id="theme_color_preview" style="background-color: <?=isset($company_id) ? $edit_data->theme_color : "#000000";?>" onclick="document.getElementById('theme_color').click();"></div>
                                        <input type="text" class="color-hex-text-input" id="theme_color_hex" value="<?=isset($company_id) ? $edit_data->theme_color : "#000000";?>">
                                        <input type="color" name="theme_color" id="theme_color" style="position: absolute; left: 10px; top: 9px; width: 38px; height: 24px; opacity: 0; pointer-events: none; border: none; padding: 0;" value="<?=isset($company_id) ? $edit_data->theme_color : "#000000";?>">
                                    </div>
                                </div>
                                <div class="color-picker-control form-group">
                                    <label>Font Color</label>
                                    <div class="color-picker-input-group">
                                        <div class="color-preview-swatch" id="font_color_preview" style="background-color: <?=isset($company_id) && $edit_data->font_color ? $edit_data->font_color : "#ffffff";?>" onclick="document.getElementById('font_color').click();"></div>
                                        <input type="text" class="color-hex-text-input" id="font_color_hex" value="<?=isset($company_id) && $edit_data->font_color ? $edit_data->font_color : "#ffffff";?>">
                                        <input type="color" name="font_color" id="font_color" style="position: absolute; left: 10px; top: 9px; width: 38px; height: 24px; opacity: 0; pointer-events: none; border: none; padding: 0;" value="<?=isset($company_id) && $edit_data->font_color ? $edit_data->font_color : "#ffffff";?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group" style="margin-top: 15px;">
                                <label>Valid Till</label>
                                <div class="datepicker-wrapper">
                                    <?php // @shiv-shankar - UI change showing Valid Till as DD-MM-YYYY ?>
                                    <input class="form-control" size="16" type="text" id="datepicker_todate" name="valid_till" value="<?=(!empty($edit_data) && $edit_data->valid_till != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->valid_till)) : '');?>" placeholder="DD-MM-YYYY" readonly style="cursor: pointer; background-color: #FFFFFF !important;">
                                    <svg class="calendar-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section: Production Planning -->
                    <div class="form-section-header">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                        Production Planning
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="planning-desc-text">Select the primary metric for production scheduling and capacity calculation.</div>
                            
                            <div class="planning-options-grid">
                                <label class="planning-option-card <?= (!empty($edit_data) && $edit_data->production_planning_type == "quantity") || (empty($edit_data) || $edit_data->production_planning_type == "") ? 'active-card' : ''; ?>">
                                    <input type="radio" name="production_planning_type" value="quantity" <?=(!empty($edit_data) && $edit_data->production_planning_type == "quantity" ? "checked" : (isset($edit_data) && $edit_data->production_planning_type != "" ? "" : "checked")); ?>>
                                    <span class="radio-custom-circle"></span>
                                    <div class="card-text-wrapper">
                                        <span class="card-title">Quantity Based</span>
                                        <span class="card-subtitle">Target unit counts</span>
                                    </div>
                                </label>
                                
                                <label class="planning-option-card <?= !empty($edit_data) && $edit_data->production_planning_type == "time" ? 'active-card' : ''; ?>">
                                    <input type="radio" name="production_planning_type" value="time" <?=!empty($edit_data) && $edit_data->production_planning_type == "time" ? "checked" : ''; ?>>
                                    <span class="radio-custom-circle"></span>
                                    <div class="card-text-wrapper">
                                        <span class="card-title">Time Based</span>
                                        <span class="card-subtitle">Hourly optimization</span>
                                    </div>
                                </label>
                                
                                <label class="planning-option-card <?= !empty($edit_data) && $edit_data->production_planning_type == "shift" ? 'active-card' : ''; ?>">
                                    <input type="radio" name="production_planning_type" value="shift" <?=!empty($edit_data) && $edit_data->production_planning_type == "shift" ? "checked" : ''; ?>>
                                    <span class="radio-custom-circle"></span>
                                    <div class="card-text-wrapper">
                                        <span class="card-title">Shift Based</span>
                                        <span class="card-subtitle">Rotational crew logic</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Buttons -->
                    <div class="form-actions-footer">
                        <a href="<?=site_url();?>admin/company/list" class="btn-cancel-custom">Cancel</a>
                        <button type="submit" class="btn-submit-custom">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
    $(document).ready(function() {
        // Initialize Select2 search dropdown
        $("#industry_id").select2({
            placeholder: "Select Industry"
        });

        // @shiv.shankar - Added password auto-generation functionality.-->
        // Toggle Password Visibility
        $('.toggle-password').on('click', function() {
            var pwdInput = $('#password');
            var icon = $(this).find('svg');
            
            if (pwdInput.attr('type') === 'password') {
                pwdInput.attr('type', 'text');
                // Eye-off icon
                icon.html('<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>');
            } else {
                pwdInput.attr('type', 'password');
                // Normal eye icon
                icon.html('<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>');
            }
        });

        // Auto-Generate Secure Password
        $('.generate-password').on('click', function() {
            var length = 12;
            var charsetLower = "abcdefghijklmnopqrstuvwxyz";
            var charsetUpper = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            var charsetNum = "0123456789";
            var charsetSpecial = "~`!@#$%^&*()-_+={}[]|\\;:\"<>,./?";
            
            var password = "";
            
            // Guarantee at least one of each required character type
            password += charsetLower.charAt(Math.floor(Math.random() * charsetLower.length));
            password += charsetUpper.charAt(Math.floor(Math.random() * charsetUpper.length));
            password += charsetNum.charAt(Math.floor(Math.random() * charsetNum.length));
            password += charsetSpecial.charAt(Math.floor(Math.random() * charsetSpecial.length));
            
            // Fill the rest randomly
            var allCharset = charsetLower + charsetUpper + charsetNum + charsetSpecial;
            for (var i = 0; i < length - 4; ++i) {
                password += allCharset.charAt(Math.floor(Math.random() * allCharset.length));
            }
            
            // Shuffle the final string so pattern isn't predictable
            password = password.split('').sort(function(){return 0.5-Math.random()}).join('');
            
            var pwdInput = $('#password');
            pwdInput.val(password);
            
            // Auto-reveal the generated password so the user can copy it
            if (pwdInput.attr('type') === 'password') {
                $('.toggle-password').trigger('click');
            }
            
            // Run validation immediately to turn the field green/valid
            pwdInput.valid(); 
        });

        // @shiv-shankar - UI change opening Valid Till in DD-MM-YYYY and keeping the calendar on screen
        $("#datepicker_todate").datepicker({
            format: 'dd-mm-yyyy',
            startDate: new Date(),
            autoclose: true,
            todayHighlight: true,
            orientation: 'bottom auto',
            container: 'body'
        });

        $('.datepicker-wrapper').on('click', function() {
            $('#datepicker_todate').focus();
        });

        // Toggle Active-Card classes on planning radio selection
        $('input[name="production_planning_type"]').on('change', function() {
            $('.planning-option-card').removeClass('active-card');
            $(this).closest('.planning-option-card').addClass('active-card');
        });

        // Theme and Font color sync handlers
        $('#theme_color').on('input change', function() {
            var val = $(this).val();
            $('#theme_color_preview').css('background-color', val);
            $('#theme_color_hex').val(val);
        });
        $('#theme_color_hex').on('input change', function() {
            var val = $(this).val().trim();
            if(/^#[0-9A-F]{6}$/i.test(val)) {
                $('#theme_color').val(val);
                $('#theme_color_preview').css('background-color', val);
            }
        });

        $('#font_color').on('input change', function() {
            var val = $(this).val();
            $('#font_color_preview').css('background-color', val);
            $('#font_color_hex').val(val);
        });
        $('#font_color_hex').on('input change', function() {
            var val = $(this).val().trim();
            if(/^#[0-9A-F]{6}$/i.test(val)) {
                $('#font_color').val(val);
                $('#font_color_preview').css('background-color', val);
            }
        });

        // Custom validator method to disallow past dates
        $.validator.addMethod("notPastDate", function(value, element) {
            if (this.optional(element) || !value) {
                return true;
            }
            var parts = value.split('-');
            if (parts.length !== 3) {
                parts = value.split('/');
            }
            if (parts.length === 3) {
                var day = parseInt(parts[0], 10);
                var month = parseInt(parts[1], 10) - 1;
                var year = parseInt(parts[2], 10);
                var selectedDate = new Date(year, month, day);
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                return selectedDate >= today;
            }
            return true;
        }, "Valid Till date cannot be a past date.");

        // Synchronous duplicate company name check
        $.validator.addMethod("checkCompanyAlready", function(value, element) {
            var current = ($(element).attr('data-current') || '').trim();
            var val = (value || '').trim();
            var normCurrent = current.replace(/\s+/g, ' ').toLowerCase();
            var normVal = val.replace(/\s+/g, ' ').toLowerCase();
            if (normCurrent !== '' && normCurrent === normVal) {
                return true;
            }
            if (!val) {
                return true;
            }
            var isValid = true;
            $.ajax({
                url: site_url + "admin/login/UserLoginController/checkCompanyAlready",
                type: "get",
                async: false,
                cache: false,
                dataType: "text",
                data: {
                    company_id: $('[name="company_id"]').val() || 0,
                    user_id: $('[name="company_id"]').val() || 0,
                    current_company_name: current,
                    company_name: val
                },
                success: function(response) {
                    var clean = (response ? String(response).trim().toLowerCase() : '');
                    isValid = (clean === "true" || clean === "1");
                },
                error: function() {
                    isValid = true;
                }
            });
            return isValid;
        }, "This company name is already registered with us.");

        // @shiv.shankar - Added custom validator for strong password policy.
        // Custom validator for strong password policy
        $.validator.addMethod("strongPassword", function(value, element) {
            if (this.optional(element) && value === "") {
                return true; // Valid if optional and empty (for editing company)
            }
            
            var hasLength = value.length >= 10;
            var hasUpper  = /[A-Z]/.test(value);
            var hasLower  = /[a-z]/.test(value);
            var hasNumber = /[0-9]/.test(value);
            // Matches the exact special characters requested
            var hasSpecial= /[~`!@#$%^&*()\-_+={}\[\]|\\;:"<>,.\/?]/.test(value); 
            
            return hasLength && hasUpper && hasLower && hasNumber && hasSpecial;
        }, "Make sure you use at least 10 characters.Your password should have at least one capital letter, one small letter, one special character (~`!@#$%^&*()-_+={}[]|\\;:\"<>,./?), and one numeric.");

        // Synchronous duplicate email check
        $.validator.addMethod("checkEmailAlready", function(value, element) {
            var current = ($(element).attr('data-current') || '').trim();
            var val = (value || '').trim();
            var normCurrent = current.replace(/\s+/g, ' ').toLowerCase();
            var normVal = val.replace(/\s+/g, ' ').toLowerCase();
            if (normCurrent !== '' && normCurrent === normVal) {
                return true;
            }
            if (!val) {
                return true;
            }
            var isValid = true;
            $.ajax({
                url: site_url + "admin/login/UserLoginController/checkEmailAlready",
                type: "get",
                async: false,
                cache: false,
                dataType: "text",
                data: {
                    user_id: $('#user_id_id').val() || 0,
                    company_id: typeof $('[name="company_id"]').val() != 'undefined' ? $('[name="company_id"]').val() : 0,
                    register_admin: typeof $('[name="register_admin"]').val() != 'undefined' ? $('[name="register_admin"]').val() : 0,
                    email: val
                },
                success: function(response) {
                    var clean = (response ? String(response).trim().toLowerCase() : '');
                    isValid = (clean === "true" || clean === "1");
                },
                error: function() {
                    isValid = true;
                }
            });
            return isValid;
        }, "This email is already registered with us.");

        // Form Validation Rules using jQuery validation plugin
        $("#addCompanyForm").validate({
            ignore: [],
            onfocusout: function(element) {
                // Do not trigger duplicate ajax checks on blur/outside click to prevent browser reload icon
                if ($(element).attr("name") === "company_name" || $(element).attr("name") === "email") {
                    return;
                }
                if (!this.checkable(element) && (element.name in this.submitted || !this.optional(element))) {
                    this.element(element);
                }
            },
            rules: {
                valid_till: {
                    notPastDate: true
                },
                industry_id: "required",
                company_name: {
                    required: true,
                    maxlength: 100,
                    checkCompanyAlready: true
                },
                firstname: "required",
                lastname: "required",
                email: {
                    required: true,
                    email: true,
                    checkEmailAlready: true
                },
                password: {
                    required: <?= empty($company_id) ? 'true' : 'false'; ?>,
                    strongPassword: true, // @shiv.shankar - used for password input wrapper.
                    minlength: 6
                }
            },
            messages: {
                valid_till: {
                    notPastDate: "Valid Till date cannot be a past date."
                },
                industry_id: "Please fill out this field.",
                company_name: {
                    required: "Please enter company name",
                    maxlength: "Company name cannot exceed 100 characters.",
                    checkCompanyAlready: "This company name is already registered with us."
                },
                firstname: "Please enter first name",
                lastname: "Please enter last name",
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address",
                    checkEmailAlready: "This email is already registered with us."
                },
                password: {
                    required: "Please enter strong password",
                    // minlength: "Password must be at least 6 characters long"
                } // @shiv.shankar - used for password input wrapper.
            },
            submitHandler: function(form) {
                if (typeof window.getCsrfHash === 'function') {
                    var hash = window.getCsrfHash();
                    var $csrf = $(form).find('input[name="csrf_token"], input[name="<?= $this->security->get_csrf_token_name(); ?>"]');
                    if ($csrf.length) {
                        $csrf.val(hash);
                    }
                }
                HTMLFormElement.prototype.submit.call(form);
            },
            errorElement: 'div',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback-custom');
                if (element.attr("name") == "industry_id") {
                    error.insertAfter(element.next('.select2-container'));
                } else if (element.attr("name") == "company_base_url") {
                    error.insertAfter(element.closest('.input-group-custom'));
                } else if (element.attr("name") == "company_logo") {
                    error.insertAfter(element.closest('.logo-upload-container'));
                } else if (element.attr("name") == "valid_till") {
                    error.insertAfter(element.closest('.datepicker-wrapper'));
                } else if (element.attr("name") == "password") {
                    error.insertAfter(element.closest('.password-input-wrapper')); // @shiv.shankar - used for password input wrapper.
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element, errorClass, validClass) {
                if ($(element).attr("name") == "industry_id") {
                    $(element).next('.select2-container').find('.select2-selection').addClass('is-invalid-custom');
                } else if ($(element).attr("name") == "company_base_url") {
                    $(element).closest('.input-group-custom').addClass('is-invalid-custom');
                } else if (element.attr("name") == "password") {
                    $(element).closest('.password-input-wrapper').addClass('is-invalid-custom'); // @shiv.shankar - used for password input wrapper.
                } else {
                    $(element).addClass('is-invalid-custom');
                }
            },
            unhighlight: function(element, errorClass, validClass) {
                if ($(element).attr("name") == "industry_id") {
                    $(element).next('.select2-container').find('.select2-selection').removeClass('is-invalid-custom');
                } else if ($(element).attr("name") == "company_base_url") {
                    $(element).closest('.input-group-custom').removeClass('is-invalid-custom');
                } else if (element.attr("name") == "password") {
                    $(element).closest('.password-input-wrapper').removeClass('is-invalid-custom'); // @shiv.shankar - used for password input wrapper.
                } else {
                    $(element).removeClass('is-invalid-custom');
                }
            }
        });

        // Trigger validation on Select2 value change
        $("#industry_id").on("change", function() {
            $(this).valid();
        });

        // Trigger validation on datepicker change
        $("#datepicker_todate").on("change changeDate", function() {
            $(this).valid();
        });
    });

    // Image Upload and Preview
    function readImageUpload1(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-placeholder-icon').hide();
                $('#imagepreview')
                    .attr('src', e.target.result)
                    .show();
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>