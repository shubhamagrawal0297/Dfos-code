<?php
$array_logo = array("login_logo" => "yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$login_logo = $logo_data['login_logo'];
?>
<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->

<head>
	<meta charset="utf-8" />
	<title>
		<?= APP_TITLE; ?> | Reset Password
	</title>
	<?php $this->load->view('login/ui_head.php', ['login_logo' => $login_logo]) ?>
	<style>
		.error {
			color: red;
			width: 100%;
			text-align: left;
		}

		.alert-success {
			color: #03c503;
		}

		.alert-danger {
			color: #f59595;
		}
		#confirmpassword-error
		{
			color:white!important;
		}
	</style>
</head>
<!-- end::Head -->

<body class="font-poppins md:overflow-hidden bg-[#1e3e9e] md:bg-white">
	<div class="block md:grid md:grid-cols-2 gap-4">
		<div class="hidden md:flex flex-col items-center justify-center min-h-screen bg-white text-center pt-[40px]">
			<div class="flex justify-center">
				<img src="<?= getPageLogo(); ?>" alt="" class="w-[60%]" />
			</div>
			<!-- <div class="flex justify-center text-[14px] lg:text-[20px] 2xl:text-[20px] text-[#1e3e9e] font-medium mt-[31px]">
				<p class="w-[100%] text-center">
					<?= LOGIN_PAGE_TEXT ?>
				</p>
			</div> -->
			<div class="mt-[20px] flex justify-center">
				<img
					src="<?= site_url(); ?>assets/login/media/ForgotImg.svg"
					alt=""
					class="w-[75%]" />
			</div>
		</div>
		<div class="bg-[#1e3e9e] min-h-screen flex items-center justify-center">
			<div class="w-full md:w-full max-w-[500px] mx-auto">
				<div class="flex justify-center md:hidden pt-[20px] pb-[30px]">
					<img
						src="<?= getPageLogo(); ?>"
						alt=""
						class="h-[70px]" />
				</div>
				<div class="text-white text-center pt-[0px] md:pt-[30px]">
					<p
						class="font-ubuntu text-[30px] lg:text-[40px] 2xl:text-[50px] font-medium">
						Reset Password
					</p>
					<p class="font-medium text-[14px] mt-[10px] md:mt-[20px] lg:text-[18px] 2xl:text-[24px]">
						Enter new password to reset it
					</p>
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>
				
				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/resetpassword_action" method="post" id="resetPassform">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="user_id" value="<?= $user_id; ?>">

					<input type="hidden" name="token" value="<?= $token; ?>">

					<div class="md:px-[20px] px-[10px] pt-[20px] md:pt-[40px]">
						<div
							class="relative mx-auto">
							<input
								type="password"
								name="password"
								id="password"
								autocomplete="off"
								class="w-full h-[50px] rounded-[10px] text-[14px] lg:text-[16px] 2xl:text-[18px] placeholder-[#A7BBEC] pl-[50px] focus:outline-none"
								placeholder="Enter New Password"
								required />
							<img
								src="<?= site_url(); ?>assets/login/media/password.svg"
								alt="Password Icon"
								class="absolute top-1/2 transform -translate-y-1/2 left-[10px] lg:left-[15px] w-[20px] h-[20px] md:w-[26px] md:h-[26px]" />
							<img
								src="<?= site_url(); ?>assets/login/media/show_password.svg"
								alt="Show Password Icon"
								id="togglePassword"
								class="absolute top-1/2 transform -translate-y-1/2 right-[10px] lg:right-[10px] xl:right-[20px] cursor-pointer w-[25px] h-[20px] md:w-[25px] md:h-[25px]" />
						</div>
						<div id="password-error-container"></div>
					</div>

					<div class="md:px-[20px] px-[10px] pt-[20px] md:pt-[40px]">
						<div
							class="relative mx-auto">
							<input
								type="password"
								name="confirmpassword"
								id="confirmpassword"
								autocomplete="off"
								class="w-full h-[50px] rounded-[10px] text-[14px] lg:text-[16px] 2xl:text-[18px] placeholder-[#A7BBEC] pl-[50px] focus:outline-none"
								placeholder="Confirm Password"
								oninput="validatePassword()"
								required />
							<img
								src="<?= site_url(); ?>assets/login/media/password.svg"
								alt="Password Icon"
								class="absolute top-1/2 transform -translate-y-1/2 left-[10px] lg:left-[15px] w-[20px] h-[20px] md:w-[26px] md:h-[26px]" />
							<img
								src="<?= site_url(); ?>assets/login/media/show_password.svg"
								alt="Show Password Icon"
								id="toggleConfirmPassword"
								class="absolute top-1/2 transform -translate-y-1/2 right-[10px] lg:right-[10px] xl:right-[20px] cursor-pointer w-[25px] h-[20px] md:w-[25px] md:h-[25px]" />
						</div>
						<div id="confirm_password-error-container"></div>
					</div>

					<div
						class="flex justify-between items-center mt-[30px] text-white w-full  mx-auto md:px-[20px] px-[10px]">
						<button
							type="submit"
							class="btn btn-light w-[50%] h-[40px] font-semibold !text-[#0459BE] text-[14px] lg:text-[16px] 2xl:text-[18px] uppercase tracking-wide">
							Reset
						</button>
						<a
							href="<?= site_url() ?>login"
							class="btn w-[50%] h-[40px] border-[3px] border-solid border-white font-semibold !text-white text-[14px] lg:text-[16px] 2xl:text-[18px] uppercase ml-[40px] tracking-wide">
							Cancel
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
	<script src="<?= site_url(); ?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
	<script src="<?= site_url(); ?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
	<script src="<?= site_url(); ?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
	<script src="<?= site_url(); ?>assets/js/validator/validation.js" type="text/javascript"></script>
</body>
<!-- end::Body -->

</html>
<!-- @kiran@22082024 - Feature: Prevent DFOS from running on the Internet Explorer browser. -->
<script type="text/javascript">
	var site_url = '<?= site_url(); ?>';
</script>

<script>
	$(document).ready(function() {
		$('#togglePassword').click(function() {
			const passwordField = $('#password');
			const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
			passwordField.attr('type', type);
			if (type == "text") {
				$(this).attr('src', '<?= site_url(); ?>assets/login/media/hide_password.svg');
			} else {
				$(this).attr('src', '<?= site_url(); ?>assets/login/media/show_password.svg');
			}
			// Toggle the eye icon
			//$(this).toggleClass('fa-eye fa-eye-slash');
		});
	});

	$(document).ready(function() {
		$('#toggleConfirmPassword').click(function() {
			const passwordField = $('#confirmpassword');
			const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
			passwordField.attr('type', type);
			// Toggle the eye icon
			//$(this).toggleClass('fa-eye fa-eye-slash');
		});
	});

	function validatePassword() { 
    var newPassword = $('#password').val(); // Get the value of new password
    var confirmPassword = $('#confirmpassword').val(); // Get the value of confirm password
    var passwordError = $('#confirm_password-error-container');
    var submitButton = $('button[type="Submit"]');

    if (confirmPassword !== newPassword) {
        passwordError.text("Password and confirm password do not match").css("color", "white").show(); // Show the error message
        submitButton.prop('disabled', true); // Disable submit button
    } else {
        passwordError.hide(); // Hide the error message
        submitButton.prop('disabled', false); // Enable submit button
        passwordError.text("Passwords match!").css("color", "white").show(); // Show success message
    }
}
</script>
<script type="text/javascript">
	function checkIEbrowser() {
		const ua = window.navigator.userAgent;
		const msie = ua.indexOf('MSIE ');
		const trident = ua.indexOf('Trident/');
		if (msie > 0 || trident > 0) {
			//Internet - Explorer
			return true;
		} else if (ua.indexOf('Edge/') > 0) {
			//Edge
			return false;
		} else {
			//Crome
			return false;
		}
	}
	let isIE = checkIEbrowser();
	if (isIE) {
		alert("Sorry, this website does not support Internet Explorer. Please use a modern browser like Google Chrome, Mozilla Firefox, or Microsoft Edge.");
		window.location.href = "https://www.google.com/chrome/"; // redirect to Chrome download page
	}
</script>
<!-- End -->

<!-- @kiran@23092024#usersessionlogout -->
<script type="text/javascript">
	$('.alert-success').delay(5000).fadeOut(500);
	$('.alert-danger').delay(5000).fadeOut(500);
</script>
<!-- end -->