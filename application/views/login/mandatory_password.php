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
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		<?php $this->load->view('login/partials/login_shared_styles'); ?>
		<?php $this->load->view('login/partials/login_form_styles'); ?>

		.error {
			color: red;
			width: 100%;
			text-align: left;
		}

		@media (min-width: 1025px) {
			.login-form-panel .login-form-inner {
				max-width: 420px;
			}
		}

		.login-input-wrap .togglePassword {
			position: absolute;
			top: 50%;
			right: 0.875rem;
			transform: translateY(-50%);
			width: 1.25rem;
			height: 1.25rem;
			cursor: pointer;
			border: none;
			background: none;
			padding: 0;
			z-index: 2;
		}

		#old_password-error-container label.error,
		#old_password-error-container div.error,
		#password-error-container label.error,
		#password-error-container div.error,
		#confirm_password-error-container label.error,
		#confirm_password-error-container div.error {
			color: #dc2626 !important;
			font-size: 0.8125rem !important;
			margin-top: 0.35rem;
			display: block;
			text-align: left;
			width: 100%;
		}
	</style>
</head>
<!-- end::Head -->

<body class="login-page-body">
	<div class="login-page-grid">
		<?php $this->load->view('login/partials/brand_panel'); ?>

		<div class="login-form-panel">
			<div class="login-form-inner">
				<h2 class="login-welcome-title">Reset Password</h2>
				<p class="login-welcome-subtitle">You need to update your password because this is the first time you're signing in, or because your password has expired.</p>

				<div class="login-flash-wrap">
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>

				<form class="m-login__form m-form" action="<?= site_url(); ?>user/reset/mandatorypassword_store" method="post" id="resetPassform">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<?php if (!empty($reset_token)): ?>
					<input type="hidden" name="reset_token" value="<?= htmlspecialchars($reset_token, ENT_QUOTES, 'UTF-8'); ?>">
					<?php elseif (!empty($user_id)): ?>
					<input type="hidden" name="user_id" value="<?= htmlspecialchars($user_id, ENT_QUOTES, 'UTF-8'); ?>">
					<?php endif; ?>

					<div class="login-field-group">
						<label class="login-field-label" for="old_password">Current Password</label>
						<div class="login-input-wrap">
							<input
								type="password"
								name="old_password"
								id="old_password"
								value=""
								placeholder="Current Password"
								required />
							<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'lock']); ?>
							<img
								src="<?= site_url(); ?>assets/login/media/show_password.svg"
								alt="Show Password Icon"
								data-name="old_password"
								class="togglePassword" />
						</div>
						<div id="old_password-error-container"></div>
						<div class="error"><?= form_error('old_password'); ?></div>
					</div>

					<div class="login-field-group">
						<label class="login-field-label" for="password">New Password</label>
						<div class="login-input-wrap">
							<input
								type="password"
								name="password"
								id="password"
								autocomplete="off"
								placeholder="New Password" />
							<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'lock']); ?>
							<img
								src="<?= site_url(); ?>assets/login/media/show_password.svg"
								alt="Show Password Icon"
								data-name="password"
								class="togglePassword" />
						</div>
						<div id="password-error-container"></div>
						<div class="error"><?= form_error('new_password'); ?></div>
					</div>

					<div class="login-field-group">
						<label class="login-field-label" for="confirm_password">Confirm Password</label>
						<div class="login-input-wrap">
							<input
								type="password"
								name="confirm_password"
								id="confirm_password"
								autocomplete="off"
								placeholder="Confirm Password" />
							<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'lock']); ?>
							<img
								src="<?= site_url(); ?>assets/login/media/show_password.svg"
								alt="Show Password Icon"
								data-name="confirm_password"
								class="togglePassword" />
						</div>
						<div id="confirm_password-error-container"></div>
						<div class="error"><?= form_error('confirm_password'); ?></div>
					</div>

					<button type="submit" class="login-submit-btn">Reset</button>
				</form>

				<p class="login-footer-signup">
					<a href="<?= site_url(); ?>logout"><span>Login Another Account ?</span></a>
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
	$('.alert-success').delay(5000).fadeOut(500);
	$('.alert-danger').delay(5000).fadeOut(500);
</script>
<!-- end -->
