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
		<?= APP_TITLE; ?> | Sign Up
	</title>
	<?php $this->load->view('login/ui_head.php', ['login_logo' => $login_logo]) ?>
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		<?php $this->load->view('login/partials/login_shared_styles'); ?>
		<?php $this->load->view('login/partials/login_form_styles'); ?>

		@media (min-width: 1025px) {
			.login-form-panel .login-form-inner {
				max-width: 460px;
			}
		}
	</style>
</head>
<!-- end::Head -->

<body class="login-page-body">
	<div class="login-page-grid">
		<?php $this->load->view('login/partials/brand_panel'); ?>

		<div class="login-form-panel">
			<div class="login-form-inner">
				<h2 class="login-welcome-title">Sign up</h2>
				<p class="login-welcome-subtitle">Create your Df-OS workspace account.</p>
				<div class="login-flash-wrap">
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>
				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/user/register" method="post" id="registerForm" novalidate>
					<input type="hidden" name="csrf_token" value="<?= $csrf; ?>" />
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="login-field-group">
						<label class="login-field-label" for="company_name">Company Name</label>
						<input
							type="text"
							name="company_name"
							id="company_name"
							value="<?= set_value('company_name'); ?>"
							class="login-field-input"
							placeholder="Company Name"
							autocomplete="organization"
							required />
						<div class="register-field-error"><?= form_error('company_name'); ?></div>
					</div>

					<div class="login-two-col">
						<div class="login-field-group">
							<label class="login-field-label" for="firstname">First name</label>
							<input
								type="text"
								name="firstname"
								id="firstname"
								value="<?= set_value('firstname'); ?>"
								class="login-field-input"
								placeholder="First name"
								autocomplete="given-name"
								required />
							<div class="register-field-error"><?= form_error('firstname'); ?></div>
						</div>

						<div class="login-field-group">
							<label class="login-field-label" for="lastname">Last name</label>
							<input
								type="text"
								name="lastname"
								id="lastname"
								value="<?= set_value('lastname'); ?>"
								class="login-field-input"
								placeholder="Last name"
								autocomplete="family-name"
								required />
							<div class="register-field-error"><?= form_error('lastname'); ?></div>
						</div>
					</div>

					<div class="login-field-group" id="emailContainer">
						<label class="login-field-label" for="email">Email</label>
						<input
							type="email"
							name="email"
							id="email"
							value="<?= set_value('email'); ?>"
							class="login-field-input"
							autocomplete="email"
							placeholder="Email"
							required />
						<div class="register-field-error"><?= form_error('email'); ?></div>
					</div>

					<div class="login-two-col">
						<div class="login-field-group">
							<label class="login-field-label" for="password">Password</label>
							<input
								type="password"
								name="password"
								id="password"
								class="login-field-input"
								autocomplete="new-password"
								placeholder="Password" />
							<div class="register-field-error"><?= form_error('password'); ?></div>
						</div>

						<div class="login-field-group">
							<label class="login-field-label" for="rpassword">Confirm Password</label>
							<input
								type="password"
								name="rpassword"
								id="rpassword"
								class="login-field-input"
								autocomplete="new-password"
								placeholder="Confirm Password" />
							<div class="register-field-error"><?= form_error('rpassword'); ?></div>
						</div>
					</div>

					<button type="submit" class="login-submit-btn">Sign up</button>
				</form>

				<p class="login-footer-signup">
					Already have an account?
					<a href="<?= site_url(); ?>login">Sign in</a>
				</p>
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
<script type="text/javascript">
	var site_url = '<?= site_url(); ?>';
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
<script type="text/javascript">
	$('.alert-success').delay(5000).fadeOut(500);
	$('.alert-danger').delay(5000).fadeOut(500);
</script>
