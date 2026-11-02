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

		.login-input-wrap #togglePassword,
		.login-input-wrap #toggleConfirmPassword {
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

		#confirm_password-error-container {
			font-size: 0.8125rem;
			margin-top: 0.35rem;
			display: block;
			text-align: left;
			width: 100%;
			line-height: 1.4;
		}

		#confirm_password-error-container.password-match-error {
			color: #dc2626 !important;
		}

		#confirm_password-error-container.password-match-success {
			color: #16a34a !important;
		}

		a.login-submit-btn {
			display: flex;
			align-items: center;
			justify-content: center;
			text-decoration: none;
			box-sizing: border-box;
			color: #ffffff;
		}

		a.login-submit-btn:hover {
			color: #ffffff;
			text-decoration: none;
		}
	</style>
</head>
<!-- end::Head -->

<body class="login-page-body">
	<div class="login-page-grid">
		<?php $this->load->view('login/partials/brand_panel'); ?>

		<div class="login-form-panel">
			<div class="login-form-inner">
				<?php
				$linkError = isset($link_error) ? (string) $link_error : '';
				$resetToken = isset($token) ? (string) $token : '';
				$isValidResetLink = ($linkError === '' && $resetToken !== '');
				?>
				<?php if (!$isValidResetLink) : ?>
					<h2 class="login-welcome-title">Reset password?</h2>
					<p class="login-welcome-subtitle"><?= htmlspecialchars($linkError !== '' ? $linkError : 'This password reset link is invalid or expired.', ENT_QUOTES, 'UTF-8') ?></p>

					<div class="forgot-actions-row">
						<a href="<?= site_url(); ?>forgot-password" class="login-submit-btn">Try again</a>
						<a href="<?= site_url(); ?>login" class="login-outline-btn">Cancel</a>
					</div>
				<?php else : ?>
					<h2 class="login-welcome-title">Reset password?</h2>
					<p class="login-welcome-subtitle">Enter a new password to reset your account</p>

					<div class="login-flash-wrap">
						<?php $this->load->view("layout/flash_messages"); ?>
						<div id="resetResponseDiv" style="display: none;"></div>
					</div>

					<form class="m-login__form m-form" action="#" method="post" id="resetPassform">
						<input type="hidden" name="token" id="resetToken" value="<?= htmlspecialchars($resetToken, ENT_QUOTES, 'UTF-8') ?>">
						<div class="login-field-group">
							<label class="login-field-label" for="password">New password</label>
							<div class="login-input-wrap">
								<input
									type="password"
									name="password"
									id="password"
									placeholder="Enter new password"
									oninput="validatePassword()"
									required />
								<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'lock']); ?>
								<img
									src="<?= site_url(); ?>assets/login/media/show_password.svg"
									alt="Show Password Icon"
									id="togglePassword" />
							</div>
							<div id="password-error-container"></div>
						</div>

						<div class="login-field-group">
							<label class="login-field-label" for="confirmpassword">Confirm password</label>
							<div class="login-input-wrap">
								<input
									type="password"
									name="confirmpassword"
									id="confirmpassword"
									placeholder="Confirm password"
									oninput="validatePassword()"
									required />
								<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'lock']); ?>
								<img
									src="<?= site_url(); ?>assets/login/media/show_password.svg"
									alt="Show Password Icon"
									id="toggleConfirmPassword" />
							</div>
							<div id="confirm_password-error-container"></div>
						</div>

						<div class="forgot-actions-row">
							<button type="submit" class="login-submit-btn" id="resetSubmitBtn">Reset</button>
							<a href="<?= site_url() ?>login" class="login-outline-btn">Cancel</a>
						</div>
					</form>
				<?php endif; ?>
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
			if (type == "text") {
				$(this).attr('src', '<?= site_url(); ?>assets/login/media/hide_password.svg');
			} else {
				$(this).attr('src', '<?= site_url(); ?>assets/login/media/show_password.svg');
			}
		});
	});

	function validatePassword() {
		var newPassword = $('#password').val();
		var confirmPassword = $('#confirmpassword').val();
		var passwordError = $('#confirm_password-error-container');
		var submitButton = $('#resetSubmitBtn');

		if (!confirmPassword) {
			passwordError.text('').removeClass('password-match-error password-match-success').hide();
			submitButton.prop('disabled', false);
			return;
		}

		if (confirmPassword !== newPassword) {
			passwordError
				.text('Password and confirm password do not match')
				.removeClass('password-match-success')
				.addClass('password-match-error')
				.show();
			submitButton.prop('disabled', true);
		} else {
			passwordError
				.text('Passwords match!')
				.removeClass('password-match-error')
				.addClass('password-match-success')
				.show();
			submitButton.prop('disabled', false);
		}
	}

	function showResetError(message) {
		var iconSvg = '<path d="M8 5.5V8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="8" cy="11" r="0.75" fill="currentColor"/><path d="M8 1.5L14.5 13.5H1.5L8 1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
		var $banner = $('#resetResponseDiv');
		$banner
			.attr('class', 'sf-flash-banner sf-flash-banner--error')
			.attr('role', 'alert')
			.html(
				'<div class="sf-flash-banner__body">' +
					'<span class="sf-flash-banner__icon" aria-hidden="true">' +
						'<svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">' + iconSvg + '</svg>' +
					'</span>' +
					'<p class="sf-flash-banner__message"></p>' +
				'</div>' +
				'<button type="button" class="sf-flash-banner__close" aria-label="Dismiss">&times;</button>'
			);
		$banner.find('.sf-flash-banner__message').text(message);
		$banner.css({ display: 'flex', opacity: '', transform: '' });
	}

	$(document).ready(function () {
		if (!$('#resetPassform').length) {
			return;
		}

		$('#resetPassform').on('submit', function (e) {
			e.preventDefault();

			var token = $('#resetToken').val();
			var password = $('#password').val();
			var confirmPassword = $('#confirmpassword').val();

			if (!token || !password || !confirmPassword) {
				showResetError('Please complete all fields.');
				return;
			}

			if (password !== confirmPassword) {
				showResetError('New password and confirm password do not match.');
				return;
			}

			$('#resetSubmitBtn').prop('disabled', true);

			$.ajax({
				type: 'POST',
				url: site_url + 'api/v1/auth/reset-password',
				dataType: 'json',
				data: {
					token: token,
					password: password,
					confirm_password: confirmPassword
				},
				success: function (response) {
					if (response.status === 'success') {
						window.location.href = site_url + 'login?successMsg=' + encodeURIComponent(response.message);
						return;
					}

					showResetError(response.message || 'Unable to reset password. Please try again.');
					$('#resetSubmitBtn').prop('disabled', false);

					if (response.message && response.message.indexOf('expired') !== -1) {
						setTimeout(function () {
							window.location.href = site_url + 'login';
						}, 2500);
					}
				},
				error: function (xhr) {
					var response = xhr.responseJSON || {};
					showResetError(response.message || 'An error occurred while resetting your password. Please try again.');
					$('#resetSubmitBtn').prop('disabled', false);
				}
			});
		});

		$(document).on('click', '#resetResponseDiv .sf-flash-banner__close', function () {
			$('#resetResponseDiv').hide();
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
