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
		<?= APP_TITLE; ?> | Login
	</title>
	<?php $this->load->view('login/ui_head.php', ['login_logo' => $login_logo]) ?>
	<style>
		.alert-danger {
			font-size: 14px !important;
			color: red !important;
			margin: 2%;
			background: white;
		}

		.login-two-col {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			column-gap: 1.25rem;
			align-items: start;
			width: 100%;
			box-sizing: border-box;
		}

		.login-two-col > * {
			min-width: 0;
			max-width: 100%;
			box-sizing: border-box;
		}

		@media (min-width: 1024px) {
			.login-two-col {
				column-gap: 2.5rem;
			}
		}

		.login-or-divider {
			display: flex;
			align-items: center;
			width: 100%;
			gap: 0.75rem;
			margin: 1rem 0;
		}

		.login-or-divider hr {
			flex: 1 1 0;
			border: none;
			border-top: 2px solid #E0E0E0;
			margin: 0;
			min-width: 0;
		}

		.login-or-divider span {
			flex: 0 0 auto;
			color: #E0E0E0;
			font-size: 0.75rem;
		}

		.login-footer-stack {
			display: flex;
			flex-direction: column;
			align-items: center;
			width: 100%;
			margin-top: 1rem;
			margin-bottom: 0.5rem;
			text-align: center;
		}

		.login-footer-signup {
			margin: 0;
			padding: 0;
			width: 100%;
			font-size: 0.6875rem;
			line-height: 1.4;
			text-align: center;
			color: #E0E0E0;
		}

		.login-footer-signup a {
			color: #E0E0E0;
			font-weight: 600;
			text-decoration: none;
		}

		.login-footer-signup a:hover {
			color: #ffffff;
		}

		.login-footer-divider {
			width: 100%;
			border: none;
			border-top: 2px solid #4e66ae;
			margin: 1rem 0 0.75rem;
			opacity: 1;
		}

		.login-footer-legal {
			margin: 0;
			padding: 0 0 0.25rem;
			width: 100%;
			max-width: 100%;
			font-size: 0.625rem;
			line-height: 1.5;
			text-align: center;
			color: #E0E0E0;
			overflow-wrap: anywhere;
			word-wrap: break-word;
		}

		.login-footer-legal b,
		.login-footer-legal a {
			font-weight: 600;
		}

		.login-footer-legal a {
			color: #E0E0E0;
			text-decoration: none;
		}

		.login-footer-legal a:hover {
			color: #ffffff;
		}

		.login-social-btn {
			box-sizing: border-box;
			max-width: 100%;
		}

		.login-signin-heading {
			padding-top: 12px !important;
		}

		#loginForm .login-signin-btn-wrap {
			margin-top: 30px !important;
		}

		@media (min-width: 768px) {
			.login-footer-signup {
				font-size: 0.75rem;
			}

			.login-footer-legal {
				font-size: 0.6875rem;
			}
		}

		@media (min-width: 1024px) {
			.login-footer-signup {
				font-size: 0.8125rem;
			}

			.login-footer-legal {
				font-size: 0.75rem;
			}

			.login-or-divider span {
				font-size: 0.875rem;
			}
		}

		@media (min-width: 768px) {
			.login-page-grid {
				min-height: 100vh;
				min-height: 100svh;
				min-height: -webkit-fill-available;
				align-items: stretch;
			}

			.login-page-right {
				display: flex;
				align-items: center;
				justify-content: center;
				min-height: 100%;
				height: 100%;
				overflow: hidden;
				padding-top: 1.5rem !important;
				padding-bottom: 1.5rem !important;
				box-sizing: border-box;
			}

			.login-page-inner {
				width: 100%;
				max-width: 500px;
				margin: 0 auto;
				padding-bottom: 0;
				flex-shrink: 0;
			}

			.login-signin-heading {
				padding-top: 0 !important;
			}
		}

		@media (min-width: 1024px) {
			.login-page-right {
				padding-top: 2rem !important;
				padding-bottom: 2rem !important;
			}
		}
	</style>
</head>
<!-- end::Head -->

<body class="font-poppins md:overflow-hidden bg-[#1e3e9e] md:bg-white">
	<div class="login-page-grid block md:grid md:grid-cols-2 gap-4 min-h-screen">
		<div class="hidden md:flex flex-col items-center justify-center min-h-screen md:min-h-0 md:h-full bg-white text-center">
			<div class="flex justify-center mt-[<?=($_SERVER['HTTP_HOST'] == HERO_URL)?'30px':'50px'?>]">
				<img src="<?= getPageLogo(); ?>" alt="" class="w-[<?=($_SERVER['HTTP_HOST'] == HERO_URL)?68:68?>%]" />
			</div>
			<div class="mt-[35px] flex justify-center">
				<img
					src="<?= site_url(); ?>assets/login/media/DFOS_Login_Left_Optimized.svg"
					alt=""
					class="w-[100%]" style="width: 100%;height:84vh;" />
			</div>
		</div>
		<div class="login-page-right bg-[#1e3e9e] min-h-screen flex items-center justify-center pt-6 pb-8 md:pt-0 md:min-h-0">
			<div class="login-page-inner w-full md:w-full max-w-[500px] mx-auto">
				<div class="flex justify-center md:hidden pt-[20px] pb-[30px]">
					<img
						src="<?= getMobilePageLogo(); ?>"
						alt=""
						class="h-[70px]" />
				</div>
				<div class="login-signin-heading text-white text-center">
					<p class="font-ubuntu text-[30px] lg:text-[40px] 2xl:text-[50px] font-medium leading-tight m-0">
						Sign In
					</p>
					<!-- <p class="font-medium text-[14px] lg:text-[18px] 2xl:text-[24px]">
						Sign In to Df-OS
					</p> -->
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>

				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/loginAction" method="post" id="loginForm" novalidate>
					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="md:px-[20px] px-[10px] pt-[20px] md:pt-[16px]">
						<div class="relative w-full  mx-auto margtp-20">
							<input
								type="text"
								name="email"
								id=""
								value="<?= $this->session->flashdata('email') ? htmlspecialchars($this->session->flashdata('email')) : ''; ?>"
								autocomplete="off"
								class="w-full h-[50px] rounded-[10px] text-[14px] lg:text-[16px] 2xl:text-[18px] placeholder-[#A7BBEC] pl-[50px] focus:outline-none"
								placeholder="Enter your email" required />
							<img
								src="<?= site_url(); ?>assets/login/media/email.svg"
								alt="Email Icon"
								class="absolute top-1/2 transform -translate-y-1/2 left-[10px] lg:left-[15px] w-[20px] h-[20px] md:w-[26px] md:h-[26px]" />
						</div>
						<div id="email-error-container"></div>

						<div
							class="relative w-full mx-auto mt-[20px] md:mt-[20px]">
							<input
								type="password"
								name="password"
								id="password"
								class="w-full h-[50px] rounded-[10px] text-[14px] lg:text-[16px] 2xl:text-[18px] placeholder-[#A7BBEC] pl-[50px] focus:outline-none"
								placeholder="Enter your Password"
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

					<div
						class="flex justify-between items-center mt-[20px] text-white w-full mx-auto md:px-[20px] px-[10px]">
						<div class="flex items-center">
							<label class="flex items-center">
								<input type="checkbox" class="checkbox hidden" name="remember" />
								<span
									class="checkbox-custom w-[18px] h-[18px] lg:w-[20px] lg:h-[20px] border border-gray-300 rounded-[5px] transition duration-300"></span>
							</label>
							<label
								for=""
								class="ml-[10px] text-[10px] md:text-[12px] lg:text-[14px] tracking-wide">
								Remember me
							</label>
						</div>
						<div class="cursor-pointer text-[10px] md:text-[12px] lg:text-[14px] tracking-wide">
							<a href="<?= site_url('forgot-password') ?>">Forgot password?</a>
						</div>
					</div>

					<div
						class="login-signin-btn-wrap flex justify-between items-center mt-[30px] text-white w-full mx-auto md:px-[20px] px-[10px]">
						<button
							type="submit"
							class="btn btn-light w-full h-[40px] font-semibold !text-[#0459BE] text-[14px] lg:text-[16px] 2xl:text-[18px]">
							Sign In
						</button>
					</div>
				</form>

				<div class="login-or-divider md:px-[20px] px-[10px]" aria-hidden="true">
					<hr />
					<span>or</span>
					<hr />
				</div>
				<div class="login-two-col mt-[20px] text-white md:px-[20px] px-[10px]">
					<a href="<?= site_url() ?>signin/google"
						class="login-social-btn btn w-full min-w-0 h-[40px] xl:h-[50px] font-medium border-[1px] border-solid border-white !text-white text-[12px] lg:text-[14px] uppercase tracking-wide flex justify-center items-center">
						<img
							src="<?= site_url(); ?>assets/login/media/google.svg"
							alt=""
							class="w-[18px] lg:w-[25px] h-[18px] lg:h-[25px] shrink-0" />
						<span class="ml-[10px]">Google</span>
					</a>
					<a href="<?= site_url() ?>signin/outlook"
						class="login-social-btn btn w-full min-w-0 h-[40px] xl:h-[50px] border-[1px] border-solid border-white font-medium !text-white text-[12px] lg:text-[14px] uppercase tracking-wide flex justify-center items-center">
						<img
							src="<?= site_url(); ?>assets/login/media/outlook.svg"
							alt=""
							class="w-[18px] lg:w-[25px] h-[18px] lg:h-[25px] shrink-0" />
						<span class="ml-[10px]">Outlook</span>
					</a>
				</div>
				<div class="login-footer-stack md:px-[20px] px-[10px]">
					<p class="login-footer-signup">
						Don&rsquo;t have an account?
						<a href="<?= site_url(); ?>user/signup" class="ml-[3px]">Sign Up</a>
					</p>
					<hr class="login-footer-divider" aria-hidden="true" />
					<p class="login-footer-legal">
						By signing in, you agree to our
						<a href="https://www.dfos.ai/privacy-policy" target="_blank" rel="noopener noreferrer"><b>Privacy Policy</b></a>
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
	$('.alert-success').delay(5000).fadeOut(700);
	$('.alert-danger').delay(5000).fadeOut(700);
</script>
<!-- end -->