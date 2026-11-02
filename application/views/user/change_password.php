<!-- 
	@maulik@30092024 ##changePasswordNewForm 
-->
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<style>
	.userAvatarImage{
		border-radius:40%;
		width: 100px;
		height: 100px;
		border: 1px solid black;
	}
	.removeImage{
		font-size: 10px;
	    positon: relative;
	    position: absolute;
	    top: 10px;
	    left: 53%;

	}
	/* @maulik@25102024 ## password masking */
	.input-group-addon a, a:hover{color:#565252;}
    .input-group .input-group-addon{background-color: #d5d6d9;}
    /* end */
</style>
<div class="m-content">

	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								Change Password
							</h3>
						</div>
					</div>
					<div style="float:right; margin-top:15px;">
                        <a href="<?= site_url();?>admin/user/profile" class="ml-2 btn btn-secondary" title="Change Password">Back </a>
                    </div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/user-new/change-password-store" id="changePasswordForm" novalidate enctype="multipart/form-data">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<?php if(isset($user_id_new)) { ?>
						<input type="hidden" name="user_id" id="user_id_id" value="<?=$user_id_new;?>">
					<?php } ?>
					<div class="m-portlet__body">
						<div class="row col-md-12" style="margin-top: 20px;">
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label class="form-label">
										Old Password<span id="alert">*</span>
									</label>
									<!-- @maulik@25102024 ## password masking -->
									<div class="input-group toggle-password" id="show_hide_old_password">
										<input class="form-control m-input" type="password" value="" id="old_password" name="old_password" required="">
										<div class="input-group-addon">
											<a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
										</div>
									</div>
									<!-- end -->
									<p>Note : Old login password</p>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label class="form-label">
										New Password<span id="alert">*</span>
									</label>
									<!-- @maulik@25102024 ## password masking -->
									<div class="input-group toggle-password" id="show_hide_new_password">
										<input class="form-control m-input" type="password" value="" id="new_password" name="new_password" required=""> <!-- @gnjan@03102024 - removed validatePassword function it will work only when confirm password will be entered  -->
										<div class="input-group-addon">
											<a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
										</div>
									</div>
									<!-- end -->
									<!-- <input class="form-control m-input" type="password" value="" id="new_password" name="new_password" oninput="validatePassword()" required=""> -->
									<p>Note : Once you change your current password, you will be logged out of the app.</p>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label class="form-label">
										Confirm Password<span id="alert">*</span>
									</label>
									<!-- @maulik@25102024 ## password masking -->
									<div class="input-group toggle-password" id="show_hide_confirm_password">
										<input class="form-control m-input" type="password" value="" id="confirm_password" name="confirm_password" oninput="validatePassword()" required="">
										<div class="input-group-addon">
											<a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
										</div>
									</div>
									<!-- end -->
									<div id="password-error" style="display: none;"></div>
								</div>
							</div>
						</div>

					</div>
					<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<div class="col-12">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
									<a href="<?=site_url();?>admin/user/profile" type="reset" class="btn btn-secondary">
										Cancel
									</a>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

			
<?php $this->load->view("layout/footer");?>

<script type="text/javascript">
function validatePassword() {
    var newPassword = $('#new_password').val(); // Get the value of new password
    var confirmPassword = $('#confirm_password').val(); // Get the value of confirm password
    var passwordError = $('#password-error');
    var submitButton = $('button[type="Submit"]');

    if (confirmPassword !== newPassword) {
        passwordError.text("New Password and confirm password do not match").css("color", "red").show(); // Show the error message
        submitButton.prop('disabled', true); // Disable submit button
    } else {
        passwordError.hide(); // Hide the error message
        submitButton.prop('disabled', false); // Enable submit button
        passwordError.text("Passwords match!").css("color", "green").show(); // Show success message
    }
}

// Attach the event using jQuery
$(document).ready(function () {
	var submitButton = $('button[type="Submit"]');
	var confirmPassword = $('#confirm_password').val();
	submitButton.prop('disabled', true);
    $('#confirm_password').on('input', function () {
        validatePassword(); // Call the validation function when the confirmation password is entered
    });

	if(confirmPassword){
		$('#new_password').on('input', function () {
			validatePassword(); // Call the validation function when the confirmation password is entered
		});
	}
});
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