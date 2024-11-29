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
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta http-equiv="Cache-Control" content="no-cache" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Fully Featured Audit based Web Application.">
	<link rel="stylesheet" href="<?= site_url(); ?>assets/login/css/style.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link
		href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap"
		rel="stylesheet" />
	<link
		href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
		rel="stylesheet"
		integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
		crossorigin="anonymous" />
	<script
		src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
		crossorigin="anonymous"></script>
	<script src="https://cdn.tailwindcss.com"></script>
	<script src="<?= site_url(); ?>assets/login/js/TailwindCss.js"></script>
	<link rel="shortcut icon" href="<?= $login_logo; ?>" type="image/x-icon" />
	<style>
		.error {
			color: red;
			width: 100%;
			text-align: left;
		}

		.top-67 {
			top: 67%;
		}
	</style>
</head>
<!-- end::Head -->

<body class="font-poppins md:overflow-hidden bg-[#002147] md:bg-white">
	<div class="block md:grid md:grid-cols-2 gap-4">
		<div class="hidden md:flex flex-col items-center justify-center min-h-screen bg-white text-center pt-[40px]">
			<div class="flex justify-center">
				<img src="<?= site_url(); ?>assets/login/media/DFOS_Full.svg" alt="" class="w-[60%]" />
			</div>
			<div class="flex justify-center text-[14px] lg:text-[20px] 2xl:text-[20px] text-[#002147] font-medium mt-[31px]">
				<p class="w-[100%] text-center">
					<?= LOGIN_PAGE_TEXT ?>
				</p>
			</div>
			<div class="mt-[40px] flex justify-center">
				<img
					src="<?= site_url(); ?>assets/login/media/side_image.svg"
					alt=""
					class="w-[75%]" />
			</div>
		</div>
		<div class="bg-[#002147] min-h-screen flex items-center justify-center">
			<div class="w-full md:w-full max-w-[500px] mx-auto">
				<div class="overflow-auto h-[95vh]">
					<div class="flex justify-center md:hidden pt-[20px]">
						<img
							src="<?= $login_logo; ?>"
							alt=""
							class="w-[70px] h-[70px]" />
					</div>
					<div class="text-white text-center pt-[0px] md:pt-[30px]">
						<p
							class="font-ubuntu text-[40px] md:text-[30px] 2xl:text-[40px] font-medium">
							Reset Password
						</p>
						<p class="font-medium text-[14px] mt-[10px] md:mt-[20px] lg:text-[18px] 2xl:text-[24px]">
						</p>
						<?php $this->load->view("layout/flash_messages"); ?>
					</div>


					<form class="m-login__form m-form" class="m-login__form m-form" action="<?= site_url(); ?>user/reset/mandatorypassword_store" method="post" id="resetPassform">
						<input type="hidden" name="csrf_token" value="<?= $csrf; ?>" />
						<input type="hidden" name="user_id" value="<?= $user_id; ?>">
						<div class="md:px-[20px] px-[10px] pt-[20px] md:pt-[30px]">
							<div class="relative w-full">
								<label for="" class="text-[#F1F1F1] mb-[5px]">Current Password</label>
								<input
									type="password"
									name="old_password"
									id="old_password"
									value=""
									class="w-[100%] h-[45px] pl-[10px] rounded-[5px] focus:outline-none"
									placeholder="Current Password" required />
								<img
									src="<?= site_url(); ?>assets/login/media/show_password.svg"
									alt="Show Password Icon"
									data-name="old_password"
									class="togglePassword top-67 absolute transform -translate-y-1/2 right-[10px] lg:right-[10px] xl:right-[20px] cursor-pointer w-[25px] h-[20px] md:w-[25px] md:h-[25px]" />
							</div>
							<div id="old_password-error-container"></div>
							<div class="text-white relative w-full mx-auto mt-[5px] text-[12px] md:text-[14px] text-left">
								<?= form_error('old_password'); ?>
							</div>

							<div class="relative w-full mt-[15px]">
								<label for="" class="text-[#F1F1F1] mb-[5px]">New Password</label>
								<input
									type="password"
									name="password"
									id="password"
									class="w-[100%] h-[45px] pl-[10px] rounded-[5px] focus:outline-none"
									autocomplete="off"
									placeholder="New Password" />
								<img
									src="<?= site_url(); ?>assets/login/media/show_password.svg"
									alt="Show Password Icon"
									data-name="password"
									class="togglePassword top-67 absolute transform -translate-y-1/2 right-[10px] lg:right-[10px] xl:right-[20px] cursor-pointer w-[25px] h-[20px] md:w-[25px] md:h-[25px]" />
							</div>
							<div id="password-error-container"></div>
							<div class="text-white relative w-full mx-auto mt-[5px] text-[12px] md:text-[14px] text-left">
								<?= form_error('new_password'); ?>
							</div>
							<div class="relative w-full mt-[15px]">
								<label for="" class="text-[#F1F1F1] mb-[5px]">Confirm Password</label>
								<input
									type="password"
									name="confirm_password"
									id="confirm_password"
									class="w-[100%] h-[45px] pl-[10px] rounded-[5px] focus:outline-none"
									autocomplete="off"
									placeholder="Confirm Password" />
								<img
									src="<?= site_url(); ?>assets/login/media/show_password.svg"
									alt="Show Password Icon"
									data-name="confirm_password"
									class="togglePassword top-67 absolute transform -translate-y-1/2 right-[10px] lg:right-[10px] xl:right-[20px] cursor-pointer w-[25px] h-[20px] md:w-[25px] md:h-[25px]" />
							</div>
							<div id="confirm_password-error-container"></div>
							<div class="text-white relative w-full mx-auto mt-[5px] text-[12px] md:text-[14px] text-left">
								<?= form_error('confirm_password'); ?>
							</div>
						</div>
						<div class="flex justify-between items-center mt-[30px] text-white w-full  mx-auto md:px-[20px] px-[10px]">
							<button
								type="submit"
								class="btn btn-light w-full h-[40px] font-semibold !text-[#0459BE] text-[14px] lg:text-[16px] 2xl:text-[18px] uppercase">
								Reset
							</button>
						</div>
					</form>
					<p class="text-center text-[#E0E0E0] my-[20px]">
						<a href="<?= site_url(); ?>logout"><span class="font-semibold ml-[10px] cursor-pointer">Login Another Account ?</span></a>
					</p>
				</div>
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
		$('.togglePassword').click(function() {
			const input_id = $(this).attr("data-name");
			const passwordField = $('#' + input_id);
			const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
			passwordField.attr('type', type);
			// Toggle the eye icon
			//$(this).toggleClass('fa-eye fa-eye-slash');
		});
	});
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