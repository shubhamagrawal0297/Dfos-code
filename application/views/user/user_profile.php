<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");

// Map user role ID to role name
$user_role_name = "";
switch ($edit_data->user_role) {
    case 1: $user_role_name = "Super Admin"; break;
    case 2: $user_role_name = "Company Admin"; break;
    case 3: $user_role_name = "User"; break;
    case 4: $user_role_name = "Site Admin"; break;
    case 5: $user_role_name = "Normal Admin"; break;
    case 6: $user_role_name = "Department Admin"; break;
    case 7: $user_role_name = "IT Admin"; break;
    case 8: $user_role_name = "Machine Manager"; break;
    default: $user_role_name = "Unknown Role"; break;
}
?>
<style>
    /* Premium Edit Profile CSS */
    .profile-redesign-wrapper {
        background-color: #f8f9fa;
        padding: 30px;
        min-height: calc(100vh - 70px);
        font-family: 'Roboto', 'Montserrat', sans-serif;
        padding-top: 20px !important;
    }

    .profile-header-card {
        background-color: #0d6efd;
        background-image: linear-gradient(135deg, #0056f6 0%, #0046cd 100%);
        border-radius: 16px;
        padding: 36px 40px;
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 8px 24px rgba(13, 110, 253, 0.15);
        transition: all 0.3s ease;
    }

    .profile-header-card:hover {
        box-shadow: 0 12px 30px rgba(13, 110, 253, 0.25);
    }

    .profile-header-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -150%;
        width: 150%;
        height: 100%;
        background: linear-gradient(
            90deg,
            rgba(255, 255, 255, 0) 0%,
            rgba(255, 255, 255, 0.1) 50%,
            rgba(255, 255, 255, 0) 100%
        );
        transform: skewX(-25deg);
        transition: all 0.75s ease;
        z-index: 2;
    }

    .profile-header-card:hover::before {
        left: 150%;
    }

    .profile-header-content {
        position: relative;
        z-index: 2;
        max-width: 75%;
    }

    .profile-header-content h1 {
        font-size: 28px;
        font-weight: 700;
        color: #ffffff !important;
        letter-spacing: -0.5px;
    }

    .profile-header-content p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.85) !important;
        margin: 0;
        line-height: 1.5;
    }

    .profile-header-decor {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 240px;
        background: rgba(255, 255, 255, 0.05);
        border-top-left-radius: 240px;
        border-bottom-left-radius: 240px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
        transition: all 0.3s ease;
    }

    .profile-header-card:hover .profile-header-decor {
        background: rgba(255, 255, 255, 0.08);
        width: 260px;
        border-top-left-radius: 260px;
        border-bottom-left-radius: 260px;
    }

    .profile-header-icon {
        width: 56px;
        height: 56px;
        color: rgba(255, 255, 255, 0.3);
        margin-left: 20px;
        z-index: 2;
        transition: all 0.3s ease;
    }

    .profile-header-card:hover .profile-header-icon {
        transform: scale(1.08) rotate(5deg);
        color: rgba(255, 255, 255, 0.45);
    }

    @media (max-width: 768px) {
        .profile-header-card {
            padding: 30px 24px;
        }
        .profile-header-content {
            max-width: 100%;
        }
        .profile-header-decor {
            display: none;
        }
    }

    .profile-redesign-card {
        background-color: #ffffff;
        border: 1px solid #eff2f5;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    .avatar-upload-box {
        text-align: center;
        padding: 10px 0;
    }

    .avatar-preview-wrapper {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 16px auto;
    }

    .avatar-preview-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e1e3ea;
    }

    .avatar-edit-pencil-btn {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #002d84;
        border: 2px solid #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.2s;
    }

    .avatar-edit-pencil-btn:hover {
        background-color: #001f5c;
    }

    .avatar-edit-pencil-btn svg {
        width: 14px;
        height: 14px;
        fill: currentColor;
    }

    .profile-details-name {
        font-size: 16px;
        font-weight: 600;
        color: #181c32;
        margin: 0 0 4px 0;
    }

    .profile-details-role {
        font-size: 13px;
        color: #7e8299;
        /* margin: 0 0 16px 0; */
    }

    .change-photo-btn {
        font-size: 14px;
        font-weight: 500;
        color: #1e60eb;
        text-decoration: none !important;
        cursor: pointer;
        transition: color 0.2s;
    }

    .change-photo-btn:hover {
        color: #1e60eb;
    }

    /* Account Navigation */
    .nav-card-title {
        font-size: 13px;
        font-weight: 600;
        color: #7e8299;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
        padding-left: 8px;
    }

    .nav-links-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .nav-link-item-row {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        border-radius: 8px;
        text-decoration: none !important;
        transition: all 0.2s ease;
        margin-bottom: 8px;
    }

    .nav-link-item-row.active {
        background-color: #f4f6fa;
        border-left: 3px solid #1e60eb;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .nav-link-item-row.active .nav-item-text {
        color: #1e60eb;
        font-weight: 600;
    }

    .nav-link-item-row.active .nav-item-icon {
        color: #1e60eb;
    }

    .nav-link-item-row:not(.active) .nav-item-text {
        color: #7e8299;
        font-weight: 500;
    }

    .nav-link-item-row:not(.active) .nav-item-icon {
        color: #7e8299;
    }

    .nav-link-item-row:hover {
        background-color: #f4f6fa;
    }

    .nav-item-icon {
        width: 18px;
        height: 18px;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .nav-item-text {
        font-size: 14px;
    }

    /* Personal Info Form Column */
    .form-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eff2f5;
        padding-bottom: 16px;
        margin-bottom: 24px;
    }

    .form-header-title-box {
        display: flex;
        align-items: center;
    }

    .form-header-title-box svg {
        width: 20px;
        height: 20px;
        color: #002d84;
        margin-right: 10px;
    }

    .form-header-title-text {
        font-size: 16px;
        font-weight: 600;
        color: #181c32;
    }

    .change-password-outline-btn {
        display: flex;
        align-items: center;
        border: 1.5px solid #d3dbe5;
        background-color: transparent;
        border-radius: 8px;
        color: #1e60eb;
        font-weight: 500;
        font-size: 13px;
        padding: 5px 16px 5px 5px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .change-password-outline-btn:hover {
        background-color: #f4f6fa;
        border-color: #b0c0d2;
    }

    .change-password-icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        background-color: #1e60eb;
        border-radius: 50%;
        margin-right: 10px;
        color: #ffffff;
    }

    .change-password-icon-wrapper svg {
        width: 14px;
        height: 14px;
        fill: currentColor;
    }

    .profile-form-label {
        font-size: 13px;
        font-weight: 500;
        color: #5f728a;
        margin-bottom: 8px;
        display: block;
    }

    .profile-form-input {
        height: 44px;
        border: 1.5px solid #d3dbe5;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 14px;
        color: #181c32;
        background-color: #ffffff;
        transition: all 0.2s;
        width: 100%;
    }

    .profile-form-input:focus {
        border-color: #002d84;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 45, 132, 0.1);
    }

    .profile-form-input-disabled {
        background-color: #eff2f5 !important;
        border-color: #eff2f5;
        color: #5f728a;
        cursor: not-allowed;
    }

    /* @kiran@24072026#mobileOtpLogin - Mobile + country code on edit profile */
    .profile-mobile-input-row {
        display: flex;
        align-items: stretch;
        gap: 10px;
    }

    /* @kiran@27072026#mobileOtpLogin - Custom country picker with flags in dropdown */
    .profile-country-code-control {
        position: relative;
        flex: 0 0 auto;
        height: 44px;
        box-sizing: border-box;
    }

    .profile-country-code-trigger {
        display: flex;
        align-items: center;
        gap: 6px;
        height: 100%;
        min-width: 96px;
        border: 1.5px solid #d3dbe5;
        border-radius: 8px;
        padding: 0 8px 0 10px;
        background-color: #ffffff;
        box-sizing: border-box;
        cursor: pointer;
        font-size: 14px;
        color: #181c32;
        font-family: inherit;
    }

    .profile-country-flag-img,
    .profile-country-code-control .country-flag-img {
        width: 22px;
        height: 16px;
        object-fit: cover;
        border-radius: 2px;
        flex-shrink: 0;
        display: block;
    }

    .profile-country-code-control .country-code-text {
        line-height: 1;
    }

    .profile-country-code-control .country-code-chevron {
        width: 0;
        height: 0;
        margin-left: 2px;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 5px solid #6b7280;
        flex-shrink: 0;
    }

    .profile-country-code-control .country-code-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        z-index: 40;
        min-width: 100%;
        margin: 0;
        padding: 4px 0;
        list-style: none;
        background: #ffffff;
        border: 1.5px solid #d3dbe5;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    }

    .profile-country-code-control .country-code-option {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        cursor: pointer;
        font-size: 14px;
        color: #181c32;
        white-space: nowrap;
    }

    .profile-country-code-control .country-code-option:hover,
    .profile-country-code-control .country-code-option.is-selected {
        background: rgba(0, 45, 132, 0.08);
    }

    .profile-country-code-trigger:focus,
    .profile-country-code-control.is-open .profile-country-code-trigger,
    .profile-mobile-input-row .profile-form-input:focus {
        border-color: #002d84;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 45, 132, 0.1);
    }

    .profile-mobile-input-row .profile-form-input {
        flex: 1 1 auto;
        min-width: 0;
    }

    .email-field-wrapper {
        position: relative;
        width: 100%;
    }

    .email-verified-badge {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #1e60eb;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .mobile-verified-label-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .mobile-verified-label-icon {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #16a34a;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
    }

    .mobile-verified-label-icon svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .email-helper-text {
        font-size: 12px;
        color: #7e8299;
        margin-top: 6px;
    }

    .employee-id-read-only-container {
        background-color: #eff2f5;
        border-radius: 8px;
        height: 44px;
        display: flex;
        align-items: center;
        padding: 0 16px;
        width: 100%;
    }

    .emp-prefix-pill {
        background-color: #1e60eb;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        margin-right: 12px;
        letter-spacing: 0.5px;
        line-height: 1;
    }

    .emp-id-text-span {
        font-size: 14px;
        font-weight: 500;
        color: #181c32;
    }

    /* Bottom Action Buttons */
    .form-actions-wrapper-row {
        display: flex;
        justify-content: flex-end;
        margin-top: 24px;
        margin-bottom: 40px;
    }

    .profile-action-btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 44px;
        padding: 0 28px;
        border: 1.5px solid #d3dbe5;
        border-radius: 8px;
        background-color: #ffffff;
        color: #5f728a;
        font-weight: 500;
        font-size: 14px;
        text-decoration: none !important;
        transition: all 0.2s ease;
        margin-right: 16px;
    }

    .profile-action-btn-cancel:hover {
        background-color: #f4f6fa;
    }

    .profile-action-btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 44px;
        padding: 0 28px;
        border: none;
        border-radius: 8px;
        background-color: #1e60eb;
        color: #ffffff;
        font-weight: 500;
        font-size: 14px;
        transition: background-color 0.2s;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(30, 96, 235, 0.15);
    }

    .profile-action-btn-submit:hover {
        background-color: #1e60eb;
        box-shadow: 0 4px 16px rgba(12, 66, 190, 0.2);
        transform: translateY(-1px);
    }

    /* Custom Change Password Modal Backdrop */
    .custom-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .custom-modal-backdrop.show {
        opacity: 1;
    }

    /* Modal Card */
    .custom-modal-card {
        background: #ffffff;
        border-radius: 16px;
        width: 90%;
        max-width: 480px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        transform: scale(0.95);
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        overflow: hidden;
    }

    .custom-modal-backdrop.show .custom-modal-card {
        transform: scale(1);
    }

    /* Modal Header */
    .custom-modal-header {
        padding: 20px 24px;
        background-color: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .custom-modal-title-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .custom-modal-title-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #1e60eb;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-modal-title-icon svg {
        width: 20px;
        height: 20px;
    }

    .custom-modal-title-text {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }

    .custom-modal-close-btn {
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 4px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .custom-modal-close-btn:hover {
        background-color: #e2e8f0;
        color: #334155;
    }

    .custom-modal-close-btn svg {
        width: 18px;
        height: 18px;
    }

    /* Modal Body */
    .custom-modal-body {
        padding: 24px;
    }

    .custom-modal-form-group {
        margin-bottom: 20px;
    }

    .custom-modal-form-group:last-child {
        margin-bottom: 0;
    }

    .custom-modal-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        margin-bottom: 8px;
    }

    .custom-modal-input {
        width: 100%;
        height: 46px;
        padding: 10px 16px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        color: #1e293b;
        background-color: #f8fafc;
        transition: all 0.2s;
    }

    .custom-modal-input::placeholder {
        color: #94a3b8;
    }

    .custom-modal-input:focus {
        background-color: #ffffff;
        border-color: #0056f6;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 86, 246, 0.15);
    }

    /* Modal Footer */
    .custom-modal-footer {
        padding: 16px 24px;
        background-color: #f8fafc;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .custom-modal-btn {
        height: 40px;
        padding: 0 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .custom-modal-btn-cancel {
        background-color: #ffffff;
        border: 1.5px solid #d3dbe5;
        color: #475569;
    }

    .custom-modal-btn-cancel:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
    }

    .custom-modal-btn-submit {
        background-color: #0056f6;
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 86, 246, 0.1);
    }

    .custom-modal-btn-submit:hover {
        background-color: #0046cd;
    }

    .custom-modal-btn-submit:disabled {
        background-color: #94a3b8;
        cursor: not-allowed;
        box-shadow: none;
    }

    .custom-modal-error-text {
        font-size: 12px;
        color: #ef4444;
        margin-top: 6px;
        display: none;
    }

    .custom-modal-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    .custom-modal-input-wrapper .custom-modal-input {
        padding-right: 48px;
    }

    .custom-modal-toggle-btn {
        position: absolute;
        right: 8px;
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 6px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        z-index: 5;
    }

    .custom-modal-toggle-btn:hover {
        background-color: #e2e8f0;
        color: #1e293b;
    }

    .custom-modal-toggle-btn svg {
        width: 18px;
        height: 18px;
        fill: none;
    }
</style>

<div class="profile-redesign-wrapper">
    <div class="profile-header-card">
        <div class="profile-header-content">
            <h1 class="mb-0">My Profile</h1>
            <!-- <p>Manage your corporate identity and account security.</p> -->
            <p>Access and manage the settings that define your account and protect your access.</p>
        </div>
        <div class="profile-header-decor">
            <svg class="profile-header-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
    </div>

    <?php $this->load->view("layout/flash_messages"); ?>

    <form method="post" action="<?=site_url();?>admin/user/profile/store" id="profileEditForm" novalidate enctype="multipart/form-data">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
        <input type="hidden" name="company_id" id="company_id_id" value="<?= $company_id; ?>" />
        <?php if(isset($user_id)) { ?>
            <input type="hidden" name="user_id" id="user_id_id" value="<?=$this->Sitefunction->encrypt($user_id);?>">
        <?php } ?>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-4 col-md-5">
                <div class="profile-left-column">
                    <!-- Avatar Card -->
                    <div class="profile-redesign-card">
                        <div class="avatar-upload-box">
                            <div class="avatar-preview-wrapper">
                                <?php
                                if($edit_data->user_avatar !='' && $edit_data->user_avatar != null){
                                    $avatar_img_path = IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$edit_data->user_avatar;
                                    if(file_exists($avatar_img_path)){
                                        $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$edit_data->user_avatar;
                                    } else {
                                        $user_avatar = site_url().'assets/app/media/img/default_user.png';
                                    }
                                } else {
                                    $user_avatar = site_url().'assets/app/media/img/default_user.png';
                                }
                                ?>
                                <img id="imagepreview" class="avatar-preview-img" src="<?=$user_avatar;?>" alt="Avatar" />
                                <!-- <div class="avatar-edit-pencil-btn" onclick="document.getElementById('user_avatar_file').click();">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                    </svg>
                                </div> -->
                            </div>
                            <input type="file" id="user_avatar_file" accept="image/*" name="user_avatar" style="display: none;" onchange="readImageUpload(this);">
                            
                            <h3 class="profile-details-name"><?= $edit_data->firstname . ' ' . $edit_data->lastname; ?></h3>
                            <p class="profile-details-role mb-0"><?= $user_role_name; ?></p>
                            
                            <a href="javascript:void(0);" class="change-photo-btn" onclick="document.getElementById('user_avatar_file').click();">Change Photo</a>
                        </div>
                    </div>

                    <!-- Account Navigation Card -->
                    <div class="profile-redesign-card">
                        <h4 class="nav-card-title">Account Navigation</h4>
                        <ul class="nav-links-list">
                            <li>
                                <a href="javascript:void(0);" class="nav-link-item-row active">
                                    <svg class="nav-item-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="nav-item-text">Personal Information</span>
                                </a>
                            </li>
                            <li>
                                <!-- <a href="javascript:void(0);" class="nav-link-item-row">
                                    <svg class="nav-item-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    <span class="nav-item-text">Notifications</span>
                                </a> -->
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-8 col-md-7">
                <div class="profile-redesign-card">
                    <!-- Card Header -->
                    <div class="form-card-header">
                        <div class="form-header-title-box">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="form-header-title-text">Personal Info</span>
                        </div>
                        <?php if($edit_data->user_role != 1):?>
                            <a href="javascript:void(0);" onclick="openPasswordModal();" class="change-password-outline-btn" title="Change Password">
                                <span class="change-password-icon-wrapper">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                                    </svg>
                                </span>
                                <span>Change Password</span>
                            </a>
                        <?php endif;?>
                    </div>

                    <!-- Fields -->
                    <!-- Employee ID -->
                    <div class="form-group mb-4">
                        <label class="profile-form-label">Employee ID</label>
                        <div class="employee-id-read-only-container">
                            <span class="emp-prefix-pill"><?= isset($emp_id_prefix) && !empty($emp_id_prefix) ? $emp_id_prefix : 'DX'; ?></span>
                            <span class="emp-id-text-span"><?= isset($user_id) ? $edit_data->employee_id : ''; ?></span>
                        </div>
                        <input type="hidden" name="employee_id_prefix" value="<?= isset($emp_id_prefix) ? $emp_id_prefix : ''; ?>">
                        <input type="hidden" name="employee_id" value="<?= isset($user_id) ? $edit_data->employee_id : ''; ?>">
                    </div>

                    <!-- First & Last Name -->
                    <div class="row">
                        <div class="col-md-6 form-group mb-4">
                            <label class="profile-form-label">First Name<span class="text-danger">*</span></label>
                            <input class="profile-form-input" type="text" value="<?=isset($user_id) ? $edit_data->firstname : '';?>" name="firstname" required="" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)">
                        </div>
                        <div class="col-md-6 form-group mb-4">
                            <label class="profile-form-label">Last Name<span class="text-danger">*</span></label>
                            <input class="profile-form-input" type="text" value="<?=isset($user_id) ? $edit_data->lastname : '';?>" name="lastname" required="" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)">
                        </div>
                    </div>

                    <!-- Corporate Email Address -->
                    <div class="form-group mb-2">
                        <label class="profile-form-label">Corporate Email Address</label>
                        <div class="email-field-wrapper">
                            <input class="profile-form-input profile-form-input-disabled" type="email" value="<?=isset($user_id) ? $edit_data->email : '';?>" name="email" required="" readonly>
                            <div class="email-verified-badge">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="email-helper-text">Contact your IT administrator to change your corporate email.</p>
                    </div>

                    <!-- //@kiran@24072026#mobileOtpLogin - Optional mobile number + country code -->
                    <div class="form-group mb-2 mt-4">
                        <label class="profile-form-label mobile-verified-label-wrap" for="profile-mobile-number">
                            Mobile number
                            <?php if (!empty($is_mobile_verified)): ?>
                                <span class="mobile-verified-label-icon" title="Verified via mobile OTP login">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                    Verified
                                </span>
                            <?php else: ?>
                                <span style="font-weight:400;color:#98a2b3;">(optional)</span>
                            <?php endif; ?>
                        </label>
                        <?php
                            $profileCountryCode = !empty($edit_data->country_code) ? $edit_data->country_code : '';
                            $profileMobileNumber = !empty($edit_data->mobile_number) ? $edit_data->mobile_number : '';
                            $profileMobileVerified = !empty($is_mobile_verified);
                        ?>
                        <?php if ($profileMobileVerified): ?>
                            <input type="hidden" name="country_code" value="<?= htmlspecialchars($profileCountryCode !== '' ? $profileCountryCode : '+91', ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="mobile_number" value="<?= htmlspecialchars($profileMobileNumber, ENT_QUOTES, 'UTF-8'); ?>">
                            <input
                                class="profile-form-input profile-form-input-disabled"
                                type="text"
                                id="profile-mobile-number"
                                value="<?= htmlspecialchars($masked_mobile ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                readonly
                                disabled
                                title="Verified mobile number" />
                            <p class="email-helper-text">Verified via mobile OTP login and cannot be changed.</p>
                        <?php else: ?>
                        <div class="profile-mobile-input-row">
                            <div class="country-code-picker profile-country-code-control" id="profile-country-picker">
                                <input type="hidden" name="country_code" id="profile-country-code" value="<?= htmlspecialchars($profileCountryCode, ENT_QUOTES, 'UTF-8'); ?>" />
                                <button type="button" class="country-code-trigger profile-country-code-trigger" aria-label="Country code" aria-haspopup="listbox" aria-expanded="false" disabled>
                                    <img
                                        class="profile-country-flag-img"
                                        id="profile-country-flag"
                                        alt=""
                                        width="22"
                                        height="16"
                                        style="visibility:hidden" />
                                    <span class="country-code-text"><?= htmlspecialchars($profileCountryCode, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="country-code-chevron" aria-hidden="true"></span>
                                </button>
                                <ul class="country-code-menu" role="listbox" hidden></ul>
                            </div>
                            <input
                                class="profile-form-input"
                                type="tel"
                                id="profile-mobile-number"
                                name="mobile_number"
                                value="<?= htmlspecialchars($profileMobileNumber, ENT_QUOTES, 'UTF-8'); ?>"
                                placeholder="10-digit mobile number"
                                inputmode="numeric"
                                autocomplete="tel-national"
                                maxlength="15" />
                        </div>
                        <p class="email-helper-text">Used for mobile OTP login.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Form Bottom Actions -->
                <div class="form-actions-wrapper-row">
                    <a href="<?=site_url();?>admin/user/profile" class="profile-action-btn-cancel">Cancel</a>
                    <button type="submit" class="btn btn-primary profile-action-btn-submit">Save Changes</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Change Password Modal -->
<div id="changePasswordModal" class="custom-modal-backdrop">
    <div class="custom-modal-card">
        <div class="custom-modal-header">
            <div class="custom-modal-title-box">
                <div class="custom-modal-title-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2c-2.76 0-5 2.24-5 5v3H6c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-8c0-1-0.9-2-2-2h-1V7c0-2.76-2.24-5-5-5zm-3 5c0-1.66 1.34-3 3-3s3 1.34 3 3v3H9V7z" fill="#ffffff" />
                        <path d="M12 13c-1.1 0-2 .9-2 2 0 0.74.4 1.38 1 1.72V19c0 .55.45 1 1 1s1-.45 1-1v-2.28c.6-.34 1-.98 1-1.72 0-1.1-.9-2-2-2z" fill="#1e60eb" />
                    </svg>
                </div>
                <span class="custom-modal-title-text">Change Password</span>
            </div>
            <button type="button" class="custom-modal-close-btn" onclick="closePasswordModal()">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form action="<?=site_url();?>admin/user-new/change-password-store" method="post" id="modalChangePasswordForm" novalidate>
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
            <?php if(isset($user_id)) { ?>
                <input type="hidden" name="user_id" value="<?=$this->Sitefunction->encrypt($user_id);?>">
            <?php } ?>
            
            <div class="custom-modal-body">
                <div class="custom-modal-form-group">
                    <label class="custom-modal-label">Old Password</label>
                    <div class="custom-modal-input-wrapper">
                        <input type="password" name="old_password" id="modal_old_password" class="custom-modal-input" placeholder="Enter current password" required>
                        <button type="button" class="custom-modal-toggle-btn" onclick="togglePasswordVisibility('modal_old_password')">
                            <svg class="eye-closed-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                            <svg class="eye-open-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="custom-modal-form-group">
                    <label class="custom-modal-label">New Password</label>
                    <div class="custom-modal-input-wrapper">
                        <input type="password" name="new_password" id="modal_new_password" class="custom-modal-input" placeholder="Enter new password" required>
                        <button type="button" class="custom-modal-toggle-btn" onclick="togglePasswordVisibility('modal_new_password')">
                            <svg class="eye-closed-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                            <svg class="eye-open-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="custom-modal-form-group">
                    <label class="custom-modal-label">Confirm Password</label>
                    <div class="custom-modal-input-wrapper">
                        <input type="password" name="confirm_password" id="modal_confirm_password" class="custom-modal-input" placeholder="Confirm new password" required>
                        <button type="button" class="custom-modal-toggle-btn" onclick="togglePasswordVisibility('modal_confirm_password')">
                            <svg class="eye-closed-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                            <svg class="eye-open-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <div id="modal-password-error" class="custom-modal-error-text"></div>
                </div>
            </div>
            
            <div class="custom-modal-footer">
                <button type="button" class="custom-modal-btn custom-modal-btn-cancel" onclick="closePasswordModal()">Cancel</button>
                <button type="submit" id="modal_submit_btn" class="custom-modal-btn custom-modal-btn-submit" disabled>Update Password</button>
            </div>
        </form>
    </div>
</div>

<?php $this->load->view("layout/footer");?>

<?php $this->load->view('login/partials/country_code_picker_script'); ?>
<script type="text/javascript">
function togglePasswordVisibility(inputId) {
    var input = $('#' + inputId);
    var btn = input.next('.custom-modal-toggle-btn');
    var eyeOpen = btn.find('.eye-open-icon');
    var eyeClosed = btn.find('.eye-closed-icon');
    
    if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        eyeOpen.show();
        eyeClosed.hide();
    } else {
        input.attr('type', 'password');
        eyeOpen.hide();
        eyeClosed.show();
    }
}

function resetPasswordVisibility(inputId) {
    var input = $('#' + inputId);
    var btn = input.next('.custom-modal-toggle-btn');
    var eyeOpen = btn.find('.eye-open-icon');
    var eyeClosed = btn.find('.eye-closed-icon');
    
    input.attr('type', 'password');
    eyeOpen.hide();
    eyeClosed.show();
}

function validateModalPassword() {
    var oldPassword = $('#modal_old_password').val();
    var newPassword = $('#modal_new_password').val();
    var confirmPassword = $('#modal_confirm_password').val();
    var passwordError = $('#modal-password-error');
    var submitButton = $('#modal_submit_btn');

    // If confirm password has been typed into, check for match
    if (confirmPassword.length > 0 && confirmPassword !== newPassword) {
        passwordError.text("New Password and confirm password do not match").css("color", "#ef4444").show();
        submitButton.prop('disabled', true);
    } else if (confirmPassword.length > 0 && confirmPassword === newPassword) {
        passwordError.text("Passwords match!").css("color", "green").show();
        // Enable submit button ONLY if all fields are non-empty
        if (oldPassword && newPassword && confirmPassword) {
            submitButton.prop('disabled', false);
        } else {
            submitButton.prop('disabled', true);
        }
    } else {
        passwordError.hide();
        submitButton.prop('disabled', true);
    }
}

function openPasswordModal() {
    // Clear fields
    $('#modal_old_password').val('');
    $('#modal_new_password').val('');
    $('#modal_confirm_password').val('');
    
    // Reset eye visibility buttons
    resetPasswordVisibility('modal_old_password');
    resetPasswordVisibility('modal_new_password');
    resetPasswordVisibility('modal_confirm_password');
    
    $('#modal-password-error').hide().text('');
    $('#modal_submit_btn').prop('disabled', true);
    
    // Show modal
    var modal = $('#changePasswordModal');
    modal.css('display', 'flex');
    // Force reflow
    modal.height();
    modal.addClass('show');
}

function closePasswordModal() {
    var modal = $('#changePasswordModal');
    modal.removeClass('show');
    setTimeout(function() {
        modal.css('display', 'none');
    }, 200);
}

$(document).ready(function() {
    // Add input listeners
    $('#modal_old_password, #modal_new_password, #modal_confirm_password').on('input', function() {
        validateModalPassword();
    });

    // Close modal if clicked outside card
    $('#changePasswordModal').on('click', function(e) {
        if ($(e.target).hasClass('custom-modal-backdrop')) {
            closePasswordModal();
        }
    });

    //@kiran@24072026#mobileOtpLogin - Custom country picker + digit-only mobile on edit profile
    (function () {
        var selectEl = document.getElementById('profile-country-code');
        var mobileInput = document.getElementById('profile-mobile-number');
        if (!selectEl) {
            return;
        }

        var selectedValue = <?= json_encode(!empty($edit_data->country_code) ? $edit_data->country_code : ''); ?>;
        var siteUrl = <?= json_encode(site_url()); ?>;

        function applyMaxLength(code) {
            if (!mobileInput) {
                return;
            }
            mobileInput.maxLength = (code === '+91') ? 10 : 15;
            mobileInput.placeholder = (code === '+91') ? '10-digit mobile number' : 'Mobile number';
        }

        applyMaxLength(selectEl.value || selectedValue);

        if (window.DfosCountryCodePicker) {
            window.DfosCountryCodePicker.init({
                root: '#profile-country-picker',
                selected: selectedValue || '',
                apiUrl: siteUrl + 'api/v1/auth/otp/country-codes',
                onChange: function (code) {
                    applyMaxLength(code);
                }
            });
        }

        if (mobileInput) {
            mobileInput.addEventListener('input', function () {
                mobileInput.value = mobileInput.value.replace(/\D/g, '');
            });
        }
    })();
});
</script>