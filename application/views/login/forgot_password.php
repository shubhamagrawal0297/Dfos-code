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
		<?= APP_TITLE; ?> | Forgot Password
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
						src="<?= getMobilePageLogo(); ?>"
						alt=""
						class="h-[70px]" />
				</div>
				<div class="text-white text-center pt-[0px] md:pt-[30px]">
					<p
						class="font-ubuntu text-[30px] lg:text-[40px] 2xl:text-[50px] font-medium">
						Forgot password?
					</p>
					<p class="font-medium text-[14px] mt-[10px] md:mt-[20px] lg:text-[18px] 2xl:text-[24px]">
						Enter your email to reset the password
					</p>
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>

				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/forgetPassword" id="forgotpassForm" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="md:px-[20px] px-[10px] pt-[20px] md:pt-[40px]">
						<div class="relative mx-auto">
							<input
								type="email"
								name="email"
								id="m_email"
								class="w-full h-[50px] rounded-[10px] text-[14px] lg:text-[16px] 2xl:text-[18px] placeholder-[#A7BBEC] pl-[50px] focus:outline-none"
								placeholder="Enter your email"
								required />
							<!-- <p class="text-[16px] text-red-500 text-left">Error</p> -->
							<img
								src="<?= site_url(); ?>assets/login/media/email.svg"
								alt="Email Icon"
								class="absolute top-1/2 transform -translate-y-1/2 left-[10px] lg:left-[15px] w-[20px] h-[20px] md:w-[26px] md:h-[26px]" />
						</div>
						<div id="email-error-container"></div>
					</div>
					<!-- //@mitesh@170320255#ResetPasswordChanges -->
					<div class="flex items-center mt-8 text-white w-full mx-auto px-4 md:px-5">
						<label class="flex items-center">
							<input type="radio" name="type" value="send_reset_link" checked class="w-6 h-6 border-2 border-[#0459BE] rounded-full text-[#0459BE] focus:ring-0">
							<span class="ml-2">Send Reset Link</span>
						</label>
						<label class="flex items-center ml-5">
							<input type="radio" name="type" value="contact_admin" class="w-6 h-6 border-2 border-[#0459BE] rounded-full text-[#0459BE] focus:ring-0">
							<span class="ml-2">Contact Admin</span>
						</label>
					</div>
					<div class="md:px-[20px] px-[10px] pt-[20px] md:pt-[26px] desc-div" style="display: none;">
						<div class="relative mx-auto">
							<input
								disabled
								type="text"
								name="description"
								id="m_description"
								class="w-full h-[50px] rounded-[10px] text-[14px] lg:text-[16px] 2xl:text-[18px] placeholder-[#A7BBEC] pl-[20px] focus:outline-none"
								placeholder="Enter description"
								required />
						</div>
						<div id="description-error-container"></div>
					</div>
					<!-- End//@mitesh@170320255#ResetPasswordChanges -->
					<div
						class="flex justify-between items-center mt-[30px] text-white w-full  mx-auto md:px-[20px] px-[10px]">
						<button
							type="submit"
							class="btn btn-light w-[50%] h-[40px] font-semibold !text-[#0459BE] text-[14px] lg:text-[16px] 2xl:text-[18px] uppercase tracking-wide">
							Request
						</button>
						<a
							href="<?= site_url() ?>login"
							class="btn w-[50%] h-[40px] border-[3px] border-solid border-white font-semibold !text-white text-[14px] lg:text-[16px] 2xl:text-[18px] uppercase ml-[40px] tracking-wide">
							Cancel
						</a>
					</div>
				</form>
				<p class="text-center text-[#E0E0E0] my-[20px]">Don’t have an account yet ? <a href="<?= site_url(); ?>user/signup"><span class="font-semibold ml-[10px] cursor-pointer">Sign Up</span></a></p>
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

	$(document).ready(function() { //@mitesh@170320255#ResetPasswordChanges
		// When the radio button selection changes
		$('input[name="type"]').change(function() {
			if ($(this).val() === 'contact_admin') {
				// Show .desc-div and enable the input
				$('.desc-div').show();
				$('input[name="description"]').prop('disabled', false);
			} else {
				// Hide .desc-div and disable the input
				$('.desc-div').hide();
				$('input[name="description"]').prop('disabled', true);
			}
		});
	});
</script>
<!-- end -->