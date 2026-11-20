<?php 
?>
<style type="text/css">
    .select2-dropdown {z-index: 1050 !important;}
    /* @pravesh @17052024 for change password and login checkbox */
    .form-check-input{margin-top: 3px;margin-left: -186px;}
    ._checkbox_span{margin-left: 20px;}
    .row_margin10{margin-top: 10px;}
    /* @maulik@25102024 ## password masking */
    .input-group-addon a, a:hover{color:#565252;}
    .input-group .input-group-addon{background-color: #d5d6d9;}
    /* end */
    /* @maulik@13122024 ##add designation,role type and date of joining */
    .datepicker {
        z-index: 10001 !important; /* Ensure it's above the modal (z-index of Bootstrap modal is 1050) */
    }
    /* @kiran@24072026#mobileOtpLogin - Country code + mobile on Digital Twin user form */
    .dt-mobile-input-row {
        display: flex;
        align-items: stretch;
        gap: 8px;
    }
    .dt-country-code-select {
        flex: 0 0 110px;
        width: 110px;
        min-width: 110px;
        height: 38px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 0 28px 0 8px;
        background: #fff;
        box-sizing: border-box;
        appearance: auto;
        -webkit-appearance: menulist;
        overflow: visible;
        text-overflow: clip;
        white-space: nowrap;
    }
    .dt-mobile-input-row .form-control {
        flex: 1 1 auto;
        min-width: 0;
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
    .mobile-verified-input {
        background-color: #f3f4f6 !important;
        border-color: #e5e7eb !important;
        color: #6b7280 !important;
        cursor: not-allowed;
        opacity: 1;
    }
    .dt-employee-id-row {
        display: flex;
        align-items: flex-start;
        width: 100%;
    }
    .dt-employee-id-field {
        flex: 1 1 auto;
        min-width: 0;
    }
    #userInsertNew label.error {
        display: block;
        width: 100%;
        margin-top: 4px;
    }
</style>

<!-- @shiv.shankar@20112026 - Red border highlight on validation error -->
<style>
    /* Red border highlight on validation error */
    #userInsertNew input.error,
    #userInsertNew select.error,
    #userInsertNew textarea.error,
    #userInsertNew #mobile_number.mobile-input-error {
        border: 1px solid #dc3545 !important;
    }

    #userInsertNew input.error:focus,
    #userInsertNew select.error:focus,
    #userInsertNew textarea.error:focus,
    #userInsertNew #mobile_number.mobile-input-error:focus {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        outline: none;
    }

    /* Optional: highlight Select2 dropdowns if validated */
    #userInsertNew select.error + .select2-container .select2-selection {
        border: 1px solid #dc3545 !important;
    }
</style>

<div id="validationMessageContainer" class="col-md-12 mt-1"></div>
<form class="m-form m-form--fit" method="post" action="<?= site_url(); ?>admin/user/insert" id="userInsertNew" novalidate autocomplete="off">
<?php // @shiv-shankar - UI change stopping the browser from filling a new user's email and password ?>
<input type="text" name="prevent_autofill_user" autocomplete="username" tabindex="-1" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">
<input type="password" name="prevent_autofill_pass" autocomplete="current-password" tabindex="-1" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;">
<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" id="user_id_id" name="user_id" value="<?= $user_data->user_id ?? ''; ?>">
    <input type="hidden" name="user_qrcode" value="<?= $user_data->user_qrcode ?? ''; ?>">
    <!-- #vipin@12Apr2023 -->
    <input type="hidden" name="user_type" value="<?= $user_data->user_type ?? ''; ?>">
    <input type="hidden" name="user_role" value="<?= $user_data->user_role ?? ''; ?>">
    <!-- end -->
    <div class="m-portlet__body pt-2 pb-2">
        <div class="row userCreate">
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">
                        First Name <span id="alert">*</span>
                    </label>
                    <!-- add onkeypress #vipin@10Apr2023 -->
                    <input class="form-control m-input" type="text" id="firstName" value="<?= $user_data->firstname ?? ''; ?>" name="firstname" required="" placeholder="First Name *" maxlength="100" onkeypress="return (event.charCode > 64 && 
        event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <?php //@Nilesh@15102026## - Last Name placeholder uses one space ?>
                    <input class="form-control m-input" type="text" id="lastName" value="<?= $user_data->lastname ?? ''; ?>" name="lastname" placeholder="Last Name" maxlength="100" onkeypress="return (event.charCode > 64 && 
        event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)" title="Last Name">
                </div>
                <!-- End add onkeypress #vipin@10Apr2023 -->
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Email <span id="alert">*</span></label>
                    <input class="form-control m-input" type="email" id="Email" value="<?= $user_data->email ?? ''; ?>" name="email" required="" placeholder="Email *" autocomplete="off" maxlength="150" readonly onfocus="this.removeAttribute('readonly');"> <!-- @maulik@24012025 ## disabled email edit //@kiran@04032025 - Improvement - User EMail to be editable -->
                </div>
            </div>

            <!-- @maulik@25102024 ## password masking -->
            <!-- @kiran@19032025 - Improvement - Password hide for all the users  -->
            <?php if(!$user_data){?>
            <div class="col-md-4 mt-1">
                <div class="form-group">
                    <label class="form-label">Temporary Password<span id="alert">&nbsp;*</span></label>
                    <!-- @maulik@25102024 ## password masking -->
                    <div class="input-group toggle-password" id="show_hide_password">
                        <input class="form-control m-input" type="password" id="password" value="<?= $user_data->password_de ?? ''; ?>" name="password" placeholder="Password *" required autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
                        <div class="input-group-addon">
                            <a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <!-- end -->
                    <!-- <input class="form-control m-input" type="text" id="password" value="<?= $user_data->password_de ?? ''; ?>" name="password" placeholder="Password *" title="Password"> -->
                    <!-- @maulik@01102024 - remove user role condition to show checkbox to normal admin and it admin also -->

                    <!-- @gunjan@03122024 - code commented by gunjan for checkbox -->
                    <!-- <input class="form-check-input form-control" type="checkbox" name="is_new_password" <?=($user_data->is_new_password == '1' ? 'checked':''); ?> value="1" id="flexCheckDefault">
                    <span class="_checkbox_span"> Change Password on Login</span>  -->
                </div>
            </div>
            <?php } ?>
            <!-- end -->
            
            <div class="col-md-4 mt-1">
                <div class="form-group">
                    <label class="form-label mobile-verified-label-wrap">
                        Mobile No
                        <?php if (!empty($is_mobile_verified)): ?>
                            <span class="mobile-verified-label-icon" title="Verified via mobile OTP login">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                Verified
                            </span>
                        <?php endif; ?>
                    </label>
                    <?php
                        $dtCountryCode = !empty($user_data->country_code) ? $user_data->country_code : '';
                        $isMobileVerified = !empty($is_mobile_verified);
                    ?>
                    <?php if ($isMobileVerified): ?>
                        <input type="hidden" name="country_code" value="<?= htmlspecialchars($dtCountryCode !== '' ? $dtCountryCode : '+91', ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="mobile_number" value="<?= htmlspecialchars($user_data->mobile_number ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <input
                            class="form-control m-input mobile-verified-input"
                            type="text"
                            value="<?= htmlspecialchars($masked_mobile ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            readonly
                            disabled
                            title="Verified mobile number">
                    <?php else: ?>
                        <div class="dt-mobile-input-row">
                            <select class="dt-country-code-select" id="dt-country-code" name="country_code" aria-label="Country code" title="Country code" disabled>
                            </select>
                            <input id="mobile_number" class="form-control m-input" type="tel" value="<?= htmlspecialchars($user_data->mobile_number ?? '', ENT_QUOTES, 'UTF-8'); ?>" name="mobile_number" placeholder="Mobile number" inputmode="numeric" maxlength="15" oninput="validateMobileNumber1()" title="Mobile No">
                        </div>
                        <div id="mobileNumberError1" class="error"></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-4 mt-1">
                <div class="form-group">
                    <label class="form-label">Land Line No</label> 
                    <input id="LandLineNo1" class="form-control m-input" type="number" value="<?= $user_data->landline1 ?? ''; ?>" name="land_line_no1" placeholder="Land Line No" title="Land Line No">
                </div>
            </div>

            <div class="col-md-4 mt-1">
                <div class="form-group">
                    <label for="user_designation">Designation</label>
                    <!-- @mitesh@28082025#DigitalTwinDepartmentDesignationDropdown -->
                    <select class="form-control" name="user_designation" id="digital_twin_designation">
                        <option value="">-- Select Designation --</option>
                        <?php if (!empty($user_departments)): ?>
                            <?php foreach ($user_designations as $designation): ?>
                                <option value="<?= htmlspecialchars($designation['user_designation']); ?>"
                                    <?= (isset($user_data->user_designation) && $user_data->user_designation === $designation['user_designation']) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($designation['user_designation']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-4 mt-1">
                <div class="form-group">
                    <label class="form-label">Role Type</label> 
                    <select class="modulelist" id="role_type" name="role_type" style="width: 100%;">
                        <!-- @maulik@20012025 ## show distinct role types dynamically from table -->
                        <option value="">Select Role Type</option>
                        <?php foreach ($role_types as $type): ?>
                            <option value="<?= htmlspecialchars($type['role_type']) ?>" <?= strtolower($type['role_type']) === strtolower($user_data->role_type) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($type['role_type']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="col-md-4 mt-1">
                <div class="form-group">
                    <label class="form-label" style="width:100%;">Department</label>
                    <!-- @mitesh@28082025#DigitalTwinDepartmentDesignationDropdown -->
                    <select class="form-control" name="department" id="digital_twin_department">
                        <option value="">-- Select Department --</option>
                        <?php if (!empty($user_departments)): ?>
                            <?php foreach ($user_departments as $dept): ?>
                                <option value="<?= htmlspecialchars($dept['department']); ?>"
                                    <?= (isset($user_data->department) && $user_data->department === $dept['department']) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($dept['department']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>

                </div>
            </div>
            <div class="col-md-8 mt-1">
                <div class="form-group">
                    <label class="form-label" style="width:100%;">Employee ID <span id="alert">*</span><small>(No prefix needed in employee ID field.)</small></label>
                    <div class="dt-employee-id-row">
                        <!-- @maulik@23-07-2024 add condition of emp id prefix -->
                        <?php if ($emp_id_prefix) : ?> 
                            <input type="text" class="form-control col-3 mr-3" name="emp_id_prefix" id="emp_id_prefix" value="<?= $emp_id_prefix; ?>" placeholder="Employee Prefix" readonly>
                        <?php endif; ?>
                        <?php 
                        $employee_id_new = $user_data ? $user_data->employee_id : '';
                        if ($user_data->employee_id && strpos($user_data->employee_id, $emp_id_prefix) === 0) {
                            $employee_id_new = substr($employee_id_new, strlen($emp_id_prefix));
                        }
                        ?>
                        <!-- end@maulik -->
                        <div class="dt-employee-id-field">
                            <input class="form-control m-input" type="text" value="<?= $employee_id_new ?? ''; ?>" name="employee_id" placeholder="Employee Id *" required>
                        </div>
                    </div>
                    <!-- @kiran@21042025 -->
                    <?php if($user_data->employee_id):?>
                    <div class="mt-1">
                        <small><span>Your Employee ID - <?=$user_data->employee_id;?></span></small>
                    </div>
                    <?php endif;?>
                    <!-- end -->
                </div>
            </div>
            <div class="col-md-4 mt-1">
                <div class="form-group">
                    <?php //@Nilesh@15102026## - Show the joining date as DD/MM/YYYY ?>
                    <label class="form-label">Date Of Joining (DD/MM/YYYY)</label>
                    <!-- <input type="text" id="date_of_joining" name="date_of_joining" value="<?= isset($user_data->date_of_joining) ? date('m/d/Y', strtotime($user_data->date_of_joining)) : date('m/d/Y') ?>" class="date_of_joining form-control"> -->
                    <input type="text" id="date_of_joining" name="date_of_joining" value="<?= isset($user_data) ? (!empty($user_data->date_of_joining) ? date('d/m/Y', strtotime($user_data->date_of_joining)) : '') : date('d/m/Y') ?>" class="date_of_joining form-control" autocomplete="off">
                </div>
            </div>
            <?php if($employee_salary_status == 1 && in_array($user_role, array(2,7))) : ?>
                <div class="col-md-4 mt-1">
                    <label>Employee Salary (Monthly)</label>
                    <input type="text" class="form-control" name="employee_salary" id="employee_salary" value="<?= ($user_data->employee_salary ?? ''); ?>" placeholder="Employee Salary" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" >
                </div>
            <?php endif; ?>
            <div class="col-md-12 mt-1">
                <div class="form-group">
                    <label>User modules</label>
                    <select class="modulelist user_module_select" name="user_modules[]" style="width: 100%;" id="user_modules_create" multiple>
                        <option value="" disabled>Select Module</option>
                        <?php $selected_modules = $user_data->user_modules ?? array(); ?>
                        <?php foreach ($module_list as $module) : ?>
                            <option value="<?= $module->module_id; ?>" <?=(is_array($selected_modules) && in_array($module->module_id, $selected_modules)) ? 'selected' : ''; ?>><?= $module->module_name; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="m-checkbox-inline mt-1">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" id="checkAllModules_create" name="checkAllModules_create">Select All
							<span></span>
						</label>
					</div>
                </div> 
            </div>
            <?php
            if($user_data->user_role == 7) #IT ADMIN
            {
                $special_access = json_decode($user_data->special_access, true);
            ?>
            <div class="col-md-12 mt-1">
                <div class="form-group">
                    <label class="form-label">Special Acess <span id="alert"></span></label>
                    <br>
                    <input class="checkbox" type="checkbox" name="special_access[can_access_data_api]" value="1" <?= (isset($special_access['can_access_data_api']) && $special_access['can_access_data_api'] == 1) ? 'checked' : '' ?>> Can Access Data API Builder<br>
                    <input class="checkbox" type="checkbox" name="special_access[can_access_external_bot_api]" value="1" <?= (isset($special_access['can_access_external_bot_api']) && $special_access['can_access_external_bot_api'] == 1) ? 'checked' : '' ?>> Can Access BOT API Builder<br>
                    <input class="checkbox" type="checkbox" name="special_access[can_access_data_model_api]" value="1" <?= (isset($special_access['can_access_data_model_api']) && $special_access['can_access_data_model_api'] == 1) ? 'checked' : '' ?>> Can Access Data Model<br>
                    <!-- <input class="checkbox" type="checkbox" name="special_access[can_access_dfos_chat_ai]" value="1" <?= (isset($special_access['can_access_dfos_chat_ai']) && $special_access['can_access_dfos_chat_ai'] == 1) ? 'checked' : '' ?>> Can Access Df-OS Chat AI<br> -->
                    <input class="checkbox" type="checkbox" name="special_access[can_access_manage_supervisor_jobs]" value="1" <?= (isset($special_access['can_access_manage_supervisor_jobs']) && $special_access['can_access_manage_supervisor_jobs'] == 1) ? 'checked' : '' ?>> Can Access Manage Supervisor Jobs<br>
                    <input class="checkbox" type="checkbox" name="special_access[can_access_bulk_assignment]" value="1" <?= (isset($special_access['can_access_bulk_assignment']) && $special_access['can_access_bulk_assignment'] == 1) ? 'checked' : '' ?>> Can Access Bulk Assignment<br>
                </div> 
            </div>
            <?php
            }
            ?>

        </div>

    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success">
                        Submit
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script src="<?= site_url(); ?>assets/js/validator/validation.js?<?= time(); ?>" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script type="text/javascript">
    $(".user_module_select").select2({
        placeholder: "Select Modules"
    });
</script>

<script type="text/javascript">
    $("#userInsertNew").submit(function(e) {
        e.preventDefault();
        //@Nilesh@15102026## - Trim first name so spaces alone fail as required
        var $firstName = $('#firstName');
        $firstName.val($.trim($firstName.val()));
        //@Nilesh@15102026## - Trim email before the format check
        var $email = $('#Email');
        $email.val($.trim($email.val()));
        //@Nilesh@15102026## - Trim landline; a blank value stays optional
        var $landline = $('#LandLineNo1');
        $landline.val($.trim($landline.val()));
        //@Nilesh@15102026## - Trim joining date; a blank value stays optional
        var $joiningDate = $('#date_of_joining');
        $joiningDate.val($.trim($joiningDate.val()));
        if (!$(this).valid()) {
            return;
        }
        if ($(this).valid()) {
            $.ajax({
                type: 'post',
                url: $(this).attr('action'),
                data: $(this).serialize(),
                success: function(response) {
                    //alert(data); 
                    $('#validationMessageContainer').html('');
                    if (response.success) {
                        $('#sample_1').DataTable().ajax.reload(null, false);
                        $('#userAddEditView').modal('hide');
                    } else {
                        let errorHtml = `<p class="error">* ${response.error ? response.error : 'Something went wrong'}</p>`;
                        $('#validationMessageContainer').html(errorHtml);
                    }

                    //@gunjan@13122024 - Scroll to top after successful submission
                    // $('#modal-content').animate({ scrollTop: 0 }, 'slow');
                    $('html, body').animate({ scrollTop: 0 }, 'slow');
                }
            });
        }
    });

//     $("button[type='Submit']").on('click', function() {
//     $('html, body').animate({ scrollTop: 0 }, 'slow');
// });

    // function validateMobileNumber1() {
    //     var mobileNumberInput = document.getElementById('mobile_number');
    //     var mobileNumberError = document.getElementById('mobileNumberError1');
    //     var countryCodeSelect = document.getElementById('dt-country-code');
    //     if (!mobileNumberInput || !mobileNumberError) {
    //         return;
    //     }

    //     mobileNumberInput.value = mobileNumberInput.value.replace(/\D/g, '');
    //     var mobileNumber = mobileNumberInput.value.trim();
    //     var countryCode = countryCodeSelect ? countryCodeSelect.value : '+91';
    //     var $mobileInput = $(mobileNumberInput);

    //     if (mobileNumber.length === 0) {
    //         mobileNumberError.textContent = '';
    //         $mobileInput.removeClass('error');
    //         return;
    //     }

    //     // if (countryCode === '+91') {
    //     //     mobileNumberError.textContent = (mobileNumber.length === 10) ? '' : 'Please enter a valid 10-digit mobile number';
    //     //     $mobileInput.removeClass('error');
    //     // } else if (mobileNumber.length < 6 || mobileNumber.length > 15) {
    //     //     mobileNumberError.textContent = 'Please enter a valid mobile number';
    //     //     $mobileInput.removeClass('error');
    //     // } else {
    //     //     mobileNumberError.textContent = '';
    //     // }
    // }

    // @shiv.shankar@20112026 - simplify the code for error highlighting
    function validateMobileNumber1() {
        var mobileNumberInput = document.getElementById('mobile_number');
        var mobileNumberError = document.getElementById('mobileNumberError1');
        var countryCodeSelect = document.getElementById('dt-country-code');
        if (!mobileNumberInput || !mobileNumberError) {
            return;
        }

        mobileNumberInput.value = mobileNumberInput.value.replace(/\D/g, '');
        var mobileNumber = mobileNumberInput.value.trim();
        var countryCode = countryCodeSelect ? countryCodeSelect.value : '+91';
        var $mobileInput = $(mobileNumberInput);

        if (mobileNumber.length === 0) {
            mobileNumberError.textContent = '';
            $mobileInput.removeClass('mobile-input-error');
            return;
        }

        if (countryCode === '+91') {
            if (mobileNumber.length === 10) {
                mobileNumberError.textContent = '';
                $mobileInput.removeClass('mobile-input-error');
            } else {
                mobileNumberError.textContent = 'Please enter a valid 10-digit mobile number';
                $mobileInput.addClass('mobile-input-error');
            }
        } else if (mobileNumber.length < 6 || mobileNumber.length > 15) {
            mobileNumberError.textContent = 'Please enter a valid mobile number';
            $mobileInput.addClass('mobile-input-error');
        } else {
            mobileNumberError.textContent = '';
            $mobileInput.removeClass('mobile-input-error');
        }
    }

    function validateMobileNumber2() {
        var mobileNumberInput = document.getElementById('mobile_number2');
        var mobileNumberError = document.getElementById('mobileNumberError2');
        var mobileNumber = mobileNumberInput.value.trim();
        if ((mobileNumber.length === 10 && /^\d+$/.test(mobileNumber)) || (mobileNumber.length === 0)) {
            mobileNumberError.textContent = '';
        } else {
            mobileNumberError.textContent = 'Please enter a valid 10-digit mobile number';
        }
    }

    //@kiran@24072026#mobileOtpLogin - Load country codes for Digital Twin user mobile field
    (function () {
        var isMobileVerified = <?= !empty($is_mobile_verified) ? 'true' : 'false'; ?>;
        if (isMobileVerified) {
            return;
        }

        var selectEl = document.getElementById('dt-country-code');
        var mobileInput = document.getElementById('mobile_number');
        if (!selectEl) {
            return;
        }

        var selectedValue = <?= json_encode(!empty($user_data->country_code) ? $user_data->country_code : ''); ?>;

        function applyMaxLength(code) {
            if (!mobileInput) {
                return;
            }
            mobileInput.maxLength = (code === '+91') ? 10 : 15;
            mobileInput.placeholder = (code === '+91') ? '10-digit mobile number' : 'Mobile number';
            validateMobileNumber1();
        }

        applyMaxLength(selectEl.value || selectedValue);
        selectEl.addEventListener('change', function () {
            applyMaxLength(selectEl.value);
        });

        //@kiran@27072026#mobileOtpLogin - Country listing only from country-codes API
        var siteUrl = <?= json_encode(site_url()); ?>;
        fetch(siteUrl + 'api/v1/auth/otp/country-codes', {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        })
            .then(function (res) { return res.json(); })
            .then(function (payload) {
                if (!payload || payload.status !== 'success' || !payload.Root || !payload.Root.country_codes) {
                    selectEl.disabled = true;
                    return;
                }
                var codes = payload.Root.country_codes;
                var apiDefault = payload.Root.default || '';
                var keep = selectedValue || apiDefault;
                var keepExists = codes.some(function (item) { return item.code === keep; });
                if (!keepExists) {
                    keep = apiDefault || (codes[0] ? codes[0].code : '');
                }
                selectEl.innerHTML = '';
                codes.forEach(function (item) {
                    var opt = document.createElement('option');
                    opt.value = item.code;
                    opt.textContent = item.label || item.code;
                    if (item.code === keep) {
                        opt.selected = true;
                    }
                    selectEl.appendChild(opt);
                });
                selectEl.disabled = codes.length === 0;
                applyMaxLength(selectEl.value);
            })
            .catch(function () {
                selectEl.disabled = true;
            });
    })();
</script>

<!-- @maulik@25102024 ## password masking -->
<script type="text/javascript">
    $(document).ready(function() {
        // Initialize toggle functionality for all elements with the 'toggle-password' class
        $(".toggle-password a").on('click', function(event) {
            event.preventDefault();
            var input = $(this).closest('.toggle-password').find('input');
            var icon = $(this).find('i');
            
            if (input.attr("type") == "password") {
                input.attr('type', 'text');
                icon.removeClass("fa-eye-slash").addClass("fa-eye");
            } else {
                input.attr('type', 'password');
                icon.removeClass("fa-eye").addClass("fa-eye-slash");
            }
        });
    });
</script>
<!-- end -->

<!-- @maulik@13122024 ##add designation,role type and date of joining -->
<script type="text/javascript">
    $("#role_type").select2({
        placeholder: "Select Role",
        //dropdownParent: $('#userAddEditView'),
    });
    //@Nilesh@15102026## - Picker uses DD/MM/YYYY and still blocks future dates
    $(".date_of_joining").datepicker({
        format: "dd/mm/yyyy",
        dateFormat: "dd/mm/yy",
        endDate: "0d",
        maxDate: 0
    });
    //@Nilesh@15102026## - Block letters and symbols; a date is chosen from the picker
    $("#date_of_joining").on("input", function() {
        var cleaned = this.value.replace(/[^0-9/]/g, "");
        if (this.value !== cleaned) {
            this.value = cleaned;
        }
    });
</script>
<!-- end -->
<script>
    //@kiran@10122025 - Improvement - Select All functionality for user modules multi select
    var initiallySelectedModules = <?=isset($selected_modules) && !empty($selected_modules) ? json_encode($selected_modules) : '[]'; ?>;
    $("#checkAllModules_create").click(function() {
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            // Select real modules only. Skip the empty placeholder option.
            $("#user_modules_create > option").each(function() {
                $(this).prop("selected", $(this).val() !== "");
            });
        } else {
            if (initiallySelectedModules.length === 0) {
                // If initiallySelectedModules is empty, unselect everything
                $("#user_modules_create > option").prop("selected", false);
            } else {
                // Restore only initially selected modules
                $("#user_modules_create").val(initiallySelectedModules);
            }
        }
        $("#user_modules_create").trigger("change");
    });
    //end@kiran@10122025
</script>