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
		<?= APP_TITLE; ?> | Verify OTP
	</title>
	<?php $this->load->view('login/ui_head.php', ['login_logo' => $login_logo]) ?>
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		<?php $this->load->view('login/partials/login_shared_styles'); ?>
		<?php $this->load->view('login/partials/login_form_styles'); ?>

		.otp-input-container {
			display: flex;
			justify-content: center;
			gap: 10px;
		}

		.otp-input-container .otp {
			width: 13%;
			height: 40px;
			font-size: 20px;
			text-align: center;
			font-family: inherit;
			color: var(--login-text);
			background: var(--login-input-bg);
			border: 1px solid var(--login-border);
			border-radius: var(--login-radius);
			box-sizing: border-box;
			padding: 0;
			transition: border-color 0.2s ease, box-shadow 0.2s ease;
		}

		.otp-input-container .otp:focus {
			outline: none;
			border-color: var(--login-accent);
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
		}

		@media (min-width: 768px) {
			.otp-input-container .otp {
				width: 50px;
				height: 50px;
			}
		}

		@media (min-width: 1024px) {
			.otp-input-container .otp {
				width: 100%;
				height: 55px;
			}
		}

		.otp-actions-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			gap: 1rem;
			margin-top: 1.25rem;
			width: 100%;
		}

		.otp-actions-row .login-submit-btn,
		.otp-actions-row .login-outline-btn {
			margin: 0;
			width: 50%;
			text-transform: uppercase;
		}

		.error-msg {
			min-height: 1.25rem;
			margin-top: 0.5rem;
			font-size: 0.875rem;
			color: #dc2626;
			text-align: center;
		}

		.login-flash-wrap .sf-flash-banner,
		#responseDiv.sf-flash-banner {
			margin: 0 0 1.25rem;
		}

		#responseDiv {
			display: none;
		}

		.otp-input-container {
			margin-top: 0.25rem;
		}

		.otp-back-row {
			margin-top: 1.25rem;
			text-align: center;
		}

		.otp-back-link {
			display: inline-flex;
			align-items: center;
			gap: 0.35rem;
			font-size: 0.875rem;
			color: var(--login-link);
			text-decoration: none;
			font-weight: 500;
		}

		.otp-back-link:hover {
			color: #1d4ed8;
			text-decoration: underline;
		}

		.otp-back-link svg {
			width: 1rem;
			height: 1rem;
			flex-shrink: 0;
		}
	</style>
</head>
<!-- end::Head -->

<body class="login-page-body">
	<div class="login-page-grid">
		<?php $this->load->view('login/partials/brand_panel'); ?>

		<div class="login-form-panel">
			<div class="login-form-inner">
				<h2 class="login-welcome-title">Enter the One-Time Password (OTP)</h2>
				<p class="login-welcome-subtitle">
					We have sent an OTP to your registered mobile number
					<?php if (!empty($otp_masked_mobile)): ?>
						<strong><?= htmlspecialchars($otp_masked_mobile); ?></strong>
					<?php endif; ?>.
				</p>

				<div class="login-flash-wrap">
					<?php $this->load->view("layout/flash_messages"); ?>
					<div id="responseDiv" style="display: none;"></div>
				</div>

				<form class="m-login__form m-form" action="#" method="post" id="otp-form" novalidate>
					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<input type="hidden" name="otp_session_token" id="otpSessionToken" value="<?= !empty($otp_session_token) ? htmlspecialchars($otp_session_token) : ''; ?>" />

					<div class="otp-input-container">
						<input class="text-center form-control otp m-input" type="text" id="digit-1" name="digit-1" data-next="digit-2" maxlength="1" autocomplete="off" />
						<input class="text-center form-control otp m-input" type="text" id="digit-2" name="digit-2" data-next="digit-3" data-previous="digit-1" maxlength="1" autocomplete="off" />
						<input class="text-center form-control otp m-input" type="text" id="digit-3" name="digit-3" data-next="digit-4" data-previous="digit-2" maxlength="1" autocomplete="off" />
						<input class="text-center form-control otp m-input" type="text" id="digit-4" name="digit-4" data-next="digit-5" data-previous="digit-3" maxlength="1" autocomplete="off" />
						<input class="text-center form-control otp m-input" type="text" id="digit-5" name="digit-5" data-next="digit-6" data-previous="digit-4" maxlength="1" autocomplete="off" />
						<input class="text-center form-control otp m-input" type="text" id="digit-6" name="digit-6" data-previous="digit-5" maxlength="1" />
					</div>

					<div class="error-msg"></div>

					<div class="otp-actions-row">
						<button type="submit" class="login-submit-btn">VERIFY OTP</button>
						<button type="button" class="login-outline-btn" id="resendOtp">RESEND OTP</button>
					</div>
				</form>

				<div class="otp-back-row">
					<a href="<?= site_url('user/cancelOtp'); ?>" class="otp-back-link">
						<svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M10 3L5 8L10 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
						Back to sign in
					</a>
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

<script>
	document.addEventListener("DOMContentLoaded", function() {
		const inputs = document.querySelectorAll('.otp-input-container .otp');

		if (inputs) {
			inputs.forEach((input) => {
				// Allow only numeric values
				input.addEventListener('keyup', function(e) {
					if (!/^\d*$/.test(input.value)) {
						input.value = ''; // Clear the value if it's not numeric
					}

					// Move to next field when a digit is entered
					const nextInput = input.getAttribute('data-next');
					if (nextInput && input.value.length === 1) {
						document.getElementById(nextInput).focus();
					}
				});

				input.addEventListener('keydown', function(e) {
					// Handle backspace event to move to previous field if current field is empty
					if (e.key === "Backspace" && input.value.length === 0) {
						const prevInput = input.getAttribute('data-previous');
						if (prevInput) {
							document.getElementById(prevInput).focus();
						}
					}
				});
			});
		} else {
			console.error('OTP input elements not found');
		}

		// Get OTP from all fields
		function getOtp() {
			let otp = '';
			document.querySelectorAll('.otp-input-container .otp').forEach(function(input) {
				otp += input.value;
			});
			return otp;
		}

		function parseAjaxMessage(xhr) {
			if (xhr.responseJSON && xhr.responseJSON.message) {
				return xhr.responseJSON.message;
			}

			try {
				var parsed = JSON.parse(xhr.responseText || '{}');
				return parsed.message || '';
			} catch (e) {
				return '';
			}
		}

		function showVerifyError(message) {
			var msg = message || 'An error occurred while verifying the OTP. Please try again.';
			$('.error-msg').text(msg);
			showOtpBanner('error', msg);
		}

		function showOtpBanner(type, message) {
			var isSuccess = type === 'success';
			var typeClass = isSuccess ? 'sf-flash-banner--success alert-success' : 'sf-flash-banner--error alert-danger';
			var iconSvg = isSuccess
				? '<path d="M3.5 8.5L6.5 11.5L12.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
				: '<path d="M8 5.5V8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="8" cy="11" r="0.75" fill="currentColor"/><path d="M8 1.5L14.5 13.5H1.5L8 1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';

			var $banner = $('#responseDiv');
			$banner
				.attr('class', 'sf-flash-banner ' + typeClass)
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

		// Submit OTP on form submit
		document.getElementById('otp-form').addEventListener('submit', function(e) {
			e.preventDefault();
			const otp = getOtp();
			var otpSessionToken = $('#otpSessionToken').val();

			if (!otp || !otpSessionToken) {
				$(".error-msg").text('Please enter OTP');
				setTimeout(function() {
					$(".error-msg").text('');
				}, 3000);
				return;
			}

			$.ajax({
				type: 'POST',
				url: '<?= site_url(); ?>api/v1/auth/otp/verify',
				dataType: 'json',
				data: {
					otp_session_token: otpSessionToken,
					otp: otp,
					device_type: 'web',
					csrf_token: '<?= $this->security->get_csrf_hash(); ?>'
				},
				success: function(response) {
					var redirectUrl = (response.Root && response.Root.redirect_url) || response.redirect_url;

					if (response.status == 'error') {
						showVerifyError(response.message);
						$('.otp-input-container .otp').val('');
					} else if (redirectUrl) {
						window.location.href = redirectUrl;
					} else {
						window.location.href = '<?= site_url(); ?>admin/dashboard';
					}
				},
				error: function(xhr) {
					showVerifyError(parseAjaxMessage(xhr) || 'An error occurred while verifying the OTP. Please try again.');
					$('.otp-input-container .otp').val('');
				}
			});
		});

		//@kiran@25082026#mobileMfaOtp - Cooldown enforced server-side in api/v1/auth/otp/resend.
		var RESEND_COOLDOWN_SECONDS = 60;
		var $resendBtn = $('#resendOtp');
		var resendLabel = $resendBtn.text();
		var resendTimer = null;

		function startResendCooldown(seconds) {
			var remaining = parseInt(seconds, 10);
			if (isNaN(remaining) || remaining <= 0) {
				remaining = RESEND_COOLDOWN_SECONDS;
			}

			if (resendTimer) {
				clearInterval(resendTimer);
			}

			$resendBtn.prop('disabled', true).css('opacity', 0.6);

			function tick() {
				if (remaining <= 0) {
					clearInterval(resendTimer);
					resendTimer = null;
					$resendBtn.prop('disabled', false).css('opacity', '').text(resendLabel);
					return;
				}
				$resendBtn.text(resendLabel + ' (' + remaining + 's)');
				remaining--;
			}

			tick();
			resendTimer = setInterval(tick, 1000);
		}

		// An OTP was just sent to get here, so the cooldown is already running.
		startResendCooldown(RESEND_COOLDOWN_SECONDS);

		// Resend OTP logic
		document.getElementById('resendOtp').addEventListener('click', function() {
			if ($resendBtn.prop('disabled')) {
				return;
			}

			var otpSessionToken = $('#otpSessionToken').val();

			$.ajax({
				type: 'POST',
				url: '<?= site_url(); ?>api/v1/auth/otp/resend',
				dataType: 'json',
				data: {
					otp_session_token: otpSessionToken,
					device_type: 'web',
					csrf_token: '<?= $this->security->get_csrf_hash(); ?>'
				},
				success: function(response) {
					if (response.status === 'error') {
						showOtpBanner('error', response.message);
						var retryAfter = (response.Root && response.Root.retry_after) || response.retry_after;
						if (retryAfter) {
							startResendCooldown(retryAfter);
						}
					} else {
						$(".otp-input-container .otp").val("");
						showOtpBanner('success', response.message);
						startResendCooldown(RESEND_COOLDOWN_SECONDS);
					}
				},
				error: function(xhr) {
					var response = xhr.responseJSON || {};
					showOtpBanner('error', response.message || "An error occurred while resending the OTP. Please try again.");
				}
			});
		});
	});
</script>
<?php //die;
?>
