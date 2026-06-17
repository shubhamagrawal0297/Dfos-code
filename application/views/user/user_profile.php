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
}

.profile-redesign-header {
    margin-bottom: 24px;
}

.profile-redesign-header h1 {
    font-size: 26px;
    font-weight: 700;
    color: #181c32;
    margin: 0 0 6px 0;
}

.profile-redesign-header p {
    font-size: 14px;
    color: #7e8299;
    margin: 0;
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
    margin: 0 0 16px 0;
}

.change-photo-btn {
    font-size: 14px;
    font-weight: 500;
    color: #002d84;
    text-decoration: none !important;
    cursor: pointer;
    transition: color 0.2s;
}

.change-photo-btn:hover {
    color: #001f5c;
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
    border-left: 3px solid #002d84;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

.nav-link-item-row.active .nav-item-text {
    color: #002d84;
    font-weight: 600;
}

.nav-link-item-row.active .nav-item-icon {
    color: #002d84;
}

.nav-link-item-row:not(.active) .nav-item-text {
    color: #5f728a;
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
    color: #002d84;
    font-weight: 500;
    font-size: 13px;
    padding: 8px 16px;
    text-decoration: none !important;
    transition: all 0.2s ease;
}

.change-password-outline-btn:hover {
    background-color: #f4f6fa;
    border-color: #b0c0d2;
}

.change-password-outline-btn svg {
    width: 14px;
    height: 14px;
    margin-right: 8px;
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
    color: #002d84;
    display: flex;
    align-items: center;
    justify-content: center;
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
    background-color: #002d84;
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
    background-color: #002d84;
    color: #ffffff;
    font-weight: 500;
    font-size: 14px;
    transition: background-color 0.2s;
    cursor: pointer;
}

.profile-action-btn-submit:hover {
    background-color: #001f5c;
}
</style>

<div class="profile-redesign-wrapper">
    <div class="profile-redesign-header">
        <h1>Edit Profile</h1>
        <p>Manage your corporate identity and account security.</p>
    </div>

    <?php $this->load->view("layout/flash_messages"); ?>

    <form method="post" action="<?=site_url();?>admin/user/profile/store" id="profileEditForm" novalidate enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= $csrf; ?>" />
        <input type="hidden" name="company_id" id="company_id_id" value="<?= $company_id; ?>" />
        <?php if(isset($user_id)) { ?>
            <input type="hidden" name="user_id" id="user_id_id" value="<?=$this->Sitefunction->encrypt($user_id);?>">
        <?php } ?>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-4 col-md-5">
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
                            <div class="avatar-edit-pencil-btn" onclick="document.getElementById('user_avatar_file').click();">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                </svg>
                            </div>
                        </div>
                        <input type="file" id="user_avatar_file" accept="image/*" name="user_avatar" style="display: none;" onchange="readImageUpload(this);">
                        
                        <h3 class="profile-details-name"><?= $edit_data->firstname . ' ' . $edit_data->lastname; ?></h3>
                        <p class="profile-details-role"><?= $user_role_name; ?></p>
                        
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
                            <a href="javascript:void(0);" class="nav-link-item-row">
                                <svg class="nav-item-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span class="nav-item-text">Notifications</span>
                            </a>
                        </li>
                    </ul>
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
                            <a href="<?= site_url();?>admin/user/change-password" class="change-password-outline-btn" title="Change Password">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 4c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8zm1 10H11v-4h2v4zm0-6H11V6h2v2z"/>
                                </svg>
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
                </div>

                <!-- Form Bottom Actions -->
                <div class="form-actions-wrapper-row">
                    <a href="<?=site_url();?>admin/user/profile" class="profile-action-btn-cancel">Cancel</a>
                    <button type="submit" class="profile-action-btn-submit">Save Changes</button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php $this->load->view("layout/footer");?>