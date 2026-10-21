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
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		<?php $this->load->view('login/partials/login_shared_styles'); ?>
		<?php $this->load->view('login/partials/login_form_styles'); ?>
	</style>
</head>
<!-- end::Head -->

<body class="login-page-body">
	<div class="login-page-grid">
		<?php $this->load->view('login/partials/brand_panel'); ?>

		<!-- Right: Login form panel -->
		<?php
			$host = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';
			$isHeroHost = (strpos($host, HERO_URL) !== false);
		?>
		<div class="login-form-panel">
			<div class="login-form-inner">
				<?php if ($isHeroHost): ?>
					<div class="login-form-hero-logo">
						<img
							src="<?= site_url(); ?>assets/login/media/Hero_MotoCorp_Logo.svg"
							alt="Hero MotoCorp"
							class="login-form-hero-logo__img"
						/>
					</div>
				<?php endif; ?>
				<div class="login-signin-view" id="signinView">
					<h2 class="login-welcome-title">Welcome back</h2>
					<p class="login-welcome-subtitle">Sign in to your Df-OS account.</p>

					<div class="login-flash-wrap">
						<?php $this->load->view("layout/flash_messages"); ?>
					</div>

					<form class="m-login__form m-form" action="<?= site_url(); ?>admin/loginAction" method="post" id="loginForm" novalidate>
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />

						<div class="login-email-fields" id="emailFields">
							<div class="login-field-group">
								<label class="login-field-label" for="login-email">Email</label>
								<div class="login-input-wrap">
									<input
										type="text"
										name="email"
										id="login-email"
										value="<?= $this->session->flashdata('email') ? htmlspecialchars($this->session->flashdata('email')) : ''; ?>"
										autocomplete="username"
										placeholder="Enter your Email"
										required />
									<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'user']); ?>
								</div>
								<div id="email-error-container"></div>
							</div>

							<div class="login-field-group">
								<label class="login-field-label" for="password">Password</label>
								<div class="login-input-wrap">
									<input
										type="password"
										name="password"
										id="password"
										placeholder="Enter your password"
										autocomplete="current-password"
										required />
									<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'lock']); ?>
									<button type="button" id="togglePassword" class="login-toggle-password" aria-label="Toggle password visibility">
										<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'eye-show']); ?>
										<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'eye-hide']); ?>
									</button>
								</div>
								<div id="password-error-container"></div>
							</div>

							<div class="login-options-row" id="loginOptionsRow">
								<label class="login-remember-wrap">
									<input type="checkbox" class="checkbox hidden" name="remember" />
									<span class="checkbox-custom w-[18px] h-[18px] border border-gray-300 rounded-[5px] transition duration-300"></span>
									<span class="login-remember-text">Remember me</span>
								</label>
								<a href="<?= site_url('forgot-password') ?>" class="login-forgot-link">Forgot password?</a>
							</div>
						</div>

						<button type="submit" class="login-submit-btn" id="loginSubmitBtn">Sign in</button>
					</form>

					<div class="login-or-divider" aria-hidden="true" id="loginOrDivider">
						<span class="login-divider-line"></span>
						<span class="login-or-divider-text">or continue with</span>
						<span class="login-divider-line"></span>
					</div>

					<div class="login-two-col login-social-row" id="loginSocialRow">
						<a href="<?= site_url() ?>signin/google" class="login-social-btn">
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
								<path d="M17.64 9.2045C17.64 8.5665 17.5827 7.952 17.4764 7.3635H9V10.845H13.8436C13.635 11.97 13.0009 12.923 12.0477 13.561V15.8195H14.9564C16.6582 14.2525 17.64 11.9455 17.64 9.2045Z" fill="#4285F4"/>
								<path d="M9 18C11.43 18 13.467 17.1945 14.9564 15.8195L12.0477 13.561C11.2418 14.1015 10.2109 14.4205 9 14.4205C6.65591 14.4205 4.67182 12.8373 3.96409 10.71H0.957275V13.0418C2.43818 15.9832 5.48182 18 9 18Z" fill="#34A853"/>
								<path d="M3.96409 10.71C3.78409 10.17 3.68182 9.593 3.68182 9C3.68182 8.407 3.78409 7.83 3.96409 7.29V4.95825H0.957275C0.347727 6.17325 0 7.54775 0 9C0 10.4523 0.347727 11.8268 0.957275 13.0418L3.96409 10.71Z" fill="#FBBC05"/>
								<path d="M9 3.5795C10.3214 3.5795 11.5077 4.03375 12.4405 4.92525L15.0218 2.344C13.4632 0.8915 11.4259 0 9 0C5.48182 0 2.43818 2.01675 0.957275 4.95825L3.96409 7.29C4.67182 5.16275 6.65591 3.5795 9 3.5795Z" fill="#EA4335"/>
							</svg>
							<span>Google</span>
						</a>
						<a href="<?= site_url() ?>signin/outlook" class="login-social-btn">
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
								<rect x="1" y="1" width="7.5" height="7.5" fill="#F25022"/>
								<rect x="9.5" y="1" width="7.5" height="7.5" fill="#7FBA00"/>
								<rect x="1" y="9.5" width="7.5" height="7.5" fill="#00A4EF"/>
								<rect x="9.5" y="9.5" width="7.5" height="7.5" fill="#FFB900"/>
							</svg>
							<span>Microsoft</span>
						</a>
					</div>

					<div class="login-footer-stack" id="loginFooterStack">
						<?php if (!$isHeroHost): ?>
							<!-- <p class="login-footer-signup">
								Don&rsquo;t have an account?
								<a href="<?= site_url(); ?>user/signup">Sign up</a>
							</p> -->
							<span class="login-footer-divider" aria-hidden="true"></span>
						<?php endif; ?>
						<p class="login-footer-legal">
							<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'shield-privacy']); ?>
							<span>By signing in, you agree to the <a href="https://www.dfos.ai/privacy-policy" target="_blank" rel="noopener noreferrer">Privacy policy</a></span>
						</p>
					</div>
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
			const isPassword = passwordField.attr('type') === 'password';
			passwordField.attr('type', isPassword ? 'text' : 'password');
			$(this).toggleClass('is-visible', isPassword);
		});
	});
</script>
<script type="text/javascript">
	function checkIEbrowser() {
		const ua = window.navigator.userAgent;
		const msie = ua.indexOf('MSIE ');
		const trident = ua.indexOf('Trident/');
		if (msie > 0 || trident > 0) {
			return true;
		} else if (ua.indexOf('Edge/') > 0) {
			return false;
		} else {
			return false;
		}
	}
	let isIE = checkIEbrowser();
	if (isIE) {
		alert("Sorry, this website does not support Internet Explorer. Please use a modern browser like Google Chrome, Mozilla Firefox, or Microsoft Edge.");
		window.location.href = "https://www.google.com/chrome/";
	}
</script>
<!-- End -->

<!-- @kiran@23092024#usersessionlogout -->
<script type="text/javascript">
	$('.alert-success').delay(5000).fadeOut(700);
	$('.alert-danger').delay(5000).fadeOut(700);
</script>
<!-- end -->
<?php if (isset($_GET['clear']) && (string) $_GET['clear'] === '1') : ?>
<script type="text/javascript">
	//@bhavesh@21102026 - drop the manual XLOT login flag when Df-OS logs out
	(function () {
		var prefix = 'xplotManualLogin:';
		var keys = [];
		var index;
		try {
			for (index = 0; index < localStorage.length; index++) {
				var key = localStorage.key(index);
				if (key && key.indexOf(prefix) === 0) {
					keys.push(key);
				}
			}
			keys.forEach(function (key) {
				localStorage.removeItem(key);
			});
		} catch (e) {
			return;
		}
	}());
</script>
<?php endif; ?>
