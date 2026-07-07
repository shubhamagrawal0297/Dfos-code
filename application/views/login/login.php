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
		<div class="login-form-panel">
			<div class="login-form-inner">
				<h2 class="login-welcome-title">Welcome back</h2>
				<p class="login-welcome-subtitle">Sign in to your Df-OS Account.</p>

				<div class="login-flash-wrap">
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>

				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/loginAction" method="post" id="loginForm" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />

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

					<div class="login-options-row">
						<label class="login-remember-wrap">
							<input type="checkbox" class="checkbox hidden" name="remember" />
							<span class="checkbox-custom w-[18px] h-[18px] border border-gray-300 rounded-[5px] transition duration-300"></span>
							<span class="login-remember-text">Remember me</span>
						</label>
						<a href="<?= site_url('forgot-password') ?>" class="login-forgot-link">Forgot password?</a>
					</div>

					<button type="submit" class="login-submit-btn">Sign in</button>
				</form>

				<div class="login-or-divider" aria-hidden="true">
					<span class="login-divider-line"></span>
					<span class="login-or-divider-text">or continue with</span>
					<span class="login-divider-line"></span>
				</div>

				<div class="login-two-col login-social-row">
					<a href="<?= site_url() ?>signin/google" class="login-social-btn">
						<img src="<?= site_url(); ?>assets/login/media/google.svg" alt="" width="18" height="18" />
						<span>Google</span>
					</a>
					<a href="<?= site_url() ?>signin/outlook" class="login-social-btn">
						<img src="<?= site_url(); ?>assets/login/media/microsoft.svg" alt="" width="18" height="18" />
						<span>Microsoft</span>
					</a>
				</div>

				<div class="login-footer-stack">
					<p class="login-footer-signup">
						Don&rsquo;t have an account?
						<a href="<?= site_url(); ?>user/signup">Sign up</a>
					</p>
					<span class="login-footer-divider" aria-hidden="true"></span>
					<p class="login-footer-legal">
						<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'shield-privacy']); ?>
						<span>By signing in, you agree to the <a href="https://www.dfos.ai/privacy-policy" target="_blank" rel="noopener noreferrer">Privacy policy</a></span>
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
