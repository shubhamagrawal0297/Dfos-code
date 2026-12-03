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
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		<?php $this->load->view('login/partials/login_shared_styles'); ?>
		<?php $this->load->view('login/partials/login_form_styles'); ?>
		<?php $this->load->view('login/partials/login_mobile_otp_styles'); ?>

		.forgot-mobile-wrap {
			display: none;
		}

		.forgot-email-wrap {
			display: block;
		}

		.forgot-otp-step {
			display: none;
		}

		#forgot-otp-step .otp-input-container {
			display: flex;
			justify-content: center;
			gap: 10px;
			margin-top: 0.25rem;
		}

		#forgot-otp-step .otp-input-container .otp {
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

		#forgot-otp-step .otp-input-container .otp:focus {
			outline: none;
			border-color: var(--login-accent);
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
		}

		@media (min-width: 768px) {
			#forgot-otp-step .otp-input-container .otp {
				width: 50px;
				height: 50px;
			}
		}

		@media (min-width: 1024px) {
			#forgot-otp-step .otp-input-container .otp {
				width: 100%;
				height: 55px;
			}
		}

		#forgot-otp-step .otp-actions-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			gap: 1rem;
			margin-top: 1.25rem;
			width: 100%;
		}

		#forgot-otp-step .otp-actions-row .login-submit-btn,
		#forgot-otp-step .otp-actions-row .login-outline-btn {
			margin: 0;
			width: 50%;
			text-transform: uppercase;
		}

		#forgot-otp-step .error-msg {
			min-height: 1.25rem;
			margin-top: 0.5rem;
			font-size: 0.875rem;
			color: #dc2626;
			text-align: center;
		}

		#forgot-otp-step .login-flash-wrap .sf-flash-banner,
		#forgotOtpResponseDiv.sf-flash-banner {
			margin: 0 0 1.25rem;
		}

		#forgotOtpResponseDiv {
			display: none;
		}

		#forgot-otp-step .sf-flash-banner {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 12px 16px 12px 18px;
			border-radius: 14px;
			border: 1px solid transparent;
			box-sizing: border-box;
			width: 100%;
		}

		#forgot-otp-step .sf-flash-banner__body {
			display: flex;
			align-items: center;
			gap: 12px;
			flex: 1;
			min-width: 0;
		}

		#forgot-otp-step .sf-flash-banner__icon {
			flex-shrink: 0;
			width: 36px;
			height: 36px;
			border-radius: 50%;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}

		#forgot-otp-step .sf-flash-banner__icon svg {
			width: 16px;
			height: 16px;
			display: block;
		}

		#forgot-otp-step .sf-flash-banner__message {
			margin: 0;
			font-size: 14px;
			font-weight: 600;
			line-height: 1.4;
			word-break: break-word;
		}

		#forgot-otp-step .sf-flash-banner__close {
			flex-shrink: 0;
			width: 28px;
			height: 28px;
			border: none;
			border-radius: 8px;
			background: transparent;
			font-size: 20px;
			line-height: 1;
			cursor: pointer;
			opacity: 0.55;
		}

		#forgot-otp-step .sf-flash-banner--success {
			background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
			border-color: #a7f3d0;
		}

		#forgot-otp-step .sf-flash-banner--success .sf-flash-banner__icon {
			background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
			color: #047857;
		}

		#forgot-otp-step .sf-flash-banner--success .sf-flash-banner__message {
			color: #047857;
		}

		#forgot-otp-step .sf-flash-banner--error {
			background: linear-gradient(135deg, #fef2f2 0%, #fff1f2 100%);
			border-color: #fecaca;
		}

		#forgot-otp-step .sf-flash-banner--error .sf-flash-banner__icon {
			background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
			color: #b91c1c;
		}

		#forgot-otp-step .sf-flash-banner--error .sf-flash-banner__message {
			color: #b91c1c;
		}

		#forgot-otp-step .otp-back-row {
			margin-top: 1.25rem;
			text-align: center;
		}

		#forgot-otp-step .otp-back-link {
			display: inline-flex;
			align-items: center;
			gap: 0.35rem;
			font-size: 0.875rem;
			color: var(--login-link);
			text-decoration: none;
			font-weight: 500;
			background: none;
			border: none;
			padding: 0;
			cursor: pointer;
			font-family: inherit;
		}

		#forgot-otp-step .otp-back-link:hover {
			color: #1d4ed8;
			text-decoration: underline;
		}

		#forgot-otp-step .otp-back-link svg {
			width: 1rem;
			height: 1rem;
			flex-shrink: 0;
		}

		#forgotResponseDiv {
			display: none;
		}
	</style>
</head>
<!-- end::Head -->

<body class="login-page-body">
	<div class="login-page-grid">
		<?php $this->load->view('login/partials/brand_panel'); ?>

		<div class="login-form-panel">
			<div class="login-form-inner">
				<div id="forgot-request-step">
					<h2 class="login-welcome-title">Forgot password?</h2>
					<p class="login-welcome-subtitle" id="forgotSubtitle">Enter your email to reset the password</p>

					<div class="login-flash-wrap">
						<?php $this->load->view("layout/flash_messages"); ?>
						<div id="forgotResponseDiv"></div>
					</div>

					<form class="m-login__form m-form" action="<?= site_url(); ?>admin/forgetPassword" id="forgotpassForm" method="post">
						<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

						<div class="forgot-radio-group">
							<label class="forgot-radio-wrap">
								<input type="radio" name="recovery_method" value="recover_mail" checked />
								<span>Email</span>
							</label>
							<label class="forgot-radio-wrap">
								<input type="radio" name="recovery_method" value="recover_phone" />
								<span>Mobile number</span>
							</label>
						</div>

						<div class="forgot-email-wrap" id="forgotEmailWrap">
							<div class="login-field-group">
								<label class="login-field-label" for="m_email" id="forgotFieldLabel">Email</label>
								<div class="login-input-wrap">
									<input
										type="email"
										name="email"
										id="m_email"
										placeholder="Enter your email"
										autocomplete="email" />
									<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'user']); ?>
								</div>
								<div id="email-error-container"></div>
							</div>
						</div>

						<div class="forgot-mobile-wrap" id="forgotMobileWrap">
							<div class="login-field-group">
								<label class="login-field-label" for="forgot-mobile-number">Mobile number</label>
								<div class="login-mobile-input-row">
									<div class="country-code-picker" id="forgot-country-picker">
										<input type="hidden" name="country_code" id="forgot-country-code" value="" />
										<button type="button" class="country-code-trigger" aria-label="Country code" aria-haspopup="listbox" aria-expanded="false" disabled>
											<img
												class="country-flag-img"
												id="forgot-country-flag"
												alt=""
												width="22"
												height="16"
												style="visibility:hidden" />
											<span class="country-code-text"></span>
											<span class="country-code-chevron" aria-hidden="true"></span>
										</button>
										<ul class="country-code-menu" role="listbox" hidden></ul>
									</div>
									<input
										type="tel"
										name="mobile_number"
										id="forgot-mobile-number"
										placeholder="10-digit mobile number"
										inputmode="numeric"
										autocomplete="tel-national"
										maxlength="15" />
								</div>
								<div id="mobile-error-container"></div>
							</div>
						</div>

						<div class="forgot-actions-row">
							<button type="submit" class="login-submit-btn" id="forgotRequestBtn">Request</button>
							<a href="<?= site_url() ?>login" class="login-outline-btn">Cancel</a>
						</div>
					</form>
				</div>

				<div id="forgot-otp-step" class="forgot-otp-step">
					<h2 class="login-welcome-title">Enter the One-Time Password (OTP)</h2>
					<p class="login-welcome-subtitle">
						We have sent an OTP to your registered mobile number
						<strong id="forgotMaskedMobile"></strong>.
					</p>

					<div class="login-flash-wrap">
						<div id="forgotOtpResponseDiv" style="display: none;"></div>
					</div>

					<form class="m-login__form m-form" action="#" method="post" id="forgot-otp-form" novalidate>
						<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
						<input type="hidden" id="forgotOtpSessionToken" value="" />

						<div class="otp-input-container">
							<input class="text-center form-control otp m-input" type="text" id="forgot-digit-1" name="digit-1" data-next="forgot-digit-2" maxlength="1" autocomplete="off" />
							<input class="text-center form-control otp m-input" type="text" id="forgot-digit-2" name="digit-2" data-next="forgot-digit-3" data-previous="forgot-digit-1" maxlength="1" autocomplete="off" />
							<input class="text-center form-control otp m-input" type="text" id="forgot-digit-3" name="digit-3" data-next="forgot-digit-4" data-previous="forgot-digit-2" maxlength="1" autocomplete="off" />
							<input class="text-center form-control otp m-input" type="text" id="forgot-digit-4" name="digit-4" data-next="forgot-digit-5" data-previous="forgot-digit-3" maxlength="1" autocomplete="off" />
							<input class="text-center form-control otp m-input" type="text" id="forgot-digit-5" name="digit-5" data-next="forgot-digit-6" data-previous="forgot-digit-4" maxlength="1" autocomplete="off" />
							<input class="text-center form-control otp m-input" type="text" id="forgot-digit-6" name="digit-6" data-previous="forgot-digit-5" maxlength="1" autocomplete="off" />
						</div>

						<div class="error-msg"></div>

						<div class="otp-actions-row">
							<button type="submit" class="login-submit-btn">VERIFY OTP</button>
							<button type="button" class="login-outline-btn" id="forgotResendOtp">RESEND OTP</button>
						</div>
					</form>

					<div class="otp-back-row">
						<button type="button" class="otp-back-link" id="forgotOtpBackBtn">
							<svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
								<path d="M10 3L5 8L10 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							Back
						</button>
					</div>
				</div>

				<?php
					$host = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';
					$isHeroHost = (strpos($host, HERO_URL) !== false);
				?>
				<?php if (!$isHeroHost): ?>
					<!-- <p class="login-footer-signup" id="forgotSignupFooter">
						Don&rsquo;t have an account yet?
						<a href="<?= site_url(); ?>user/signup">Sign up</a>
					</p> -->
				<?php endif; ?>
			</div>
		</div>
	</div>

	<script src="<?= site_url(); ?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
	<script src="<?= site_url(); ?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
</body>
<!-- end::Body -->

</html>
<script type="text/javascript">
	var site_url = '<?= site_url(); ?>';
</script>
<?php $this->load->view('login/partials/country_code_picker_script'); ?>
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

	(function () {
		var RESEND_COOLDOWN_SECONDS = 60;
		var resendTimer = null;
		var $resendBtn = $('#forgotResendOtp');
		var resendLabel = $resendBtn.text();

		function getRecoveryMethod() {
			return $('input[name="recovery_method"]:checked').val() || 'recover_mail';
		}

		function updateRecoveryMethodUi() {
			var method = getRecoveryMethod();
			var isEmail = method === 'recover_mail';

			$('#forgotEmailWrap').toggle(isEmail);
			$('#forgotMobileWrap').toggle(!isEmail);
			$('#forgotSubtitle').text(
				isEmail
					? 'Enter your email to reset the password'
					: 'Enter your mobile number to reset the password'
			);
			$('#m_email').prop('required', isEmail);
			$('#forgot-mobile-number').prop('required', !isEmail);

			if (isEmail) {
				$('#m_email').attr('type', 'email').attr('placeholder', 'Enter your email');
				$('#forgotFieldLabel').text('Email');
			}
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
			$('#forgot-otp-step .error-msg').text('');
			showOtpBanner('error', msg);
		}

		function showOtpBanner(type, message) {
			var isSuccess = type === 'success';
			var typeClass = isSuccess ? 'sf-flash-banner--success alert-success' : 'sf-flash-banner--error alert-danger';
			var iconSvg = isSuccess
				? '<path d="M3.5 8.5L6.5 11.5L12.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
				: '<path d="M8 5.5V8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="8" cy="11" r="0.75" fill="currentColor"/><path d="M8 1.5L14.5 13.5H1.5L8 1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';

			var $banner = $('#forgotOtpResponseDiv');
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

		function clearOtpInputs() {
			$('#forgot-otp-step .otp-input-container .otp').val('');
		}

		function showOtpStep(sessionToken, maskedMobile) {
			$('#forgotOtpSessionToken').val(sessionToken);
			$('#forgotMaskedMobile').text(maskedMobile ? (' ' + maskedMobile) : '');
			$('#forgot-request-step').hide();
			$('#forgotSignupFooter').hide();
			$('#forgot-otp-step').show();
			clearOtpInputs();
			$('#forgot-otp-step .error-msg').text('');
			$('#forgotOtpResponseDiv').hide();
			startResendCooldown(RESEND_COOLDOWN_SECONDS);
			$('#forgot-digit-1').focus();
		}

		function showRequestStep() {
			$('#forgot-otp-step').hide();
			$('#forgot-request-step').show();
			$('#forgotSignupFooter').show();
			$('#forgotOtpSessionToken').val('');
			$('#forgot-otp-step .error-msg').text('');
			$('#forgotOtpResponseDiv').hide();
			if (resendTimer) {
				clearInterval(resendTimer);
				resendTimer = null;
			}
			$resendBtn.prop('disabled', false).css('opacity', '').text(resendLabel);
		}

		function showForgotError(message) {
			$('#forgotResponseDiv')
				.attr('class', 'alert alert-danger')
				.text(message)
				.show();
		}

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

		function getOtpValue() {
			var otp = '';
			$('#forgot-otp-step .otp-input-container .otp').each(function () {
				otp += ($(this).val() || '').trim();
			});
			return otp;
		}

		function bindOtpInputs() {
			var inputs = document.querySelectorAll('#forgot-otp-step .otp-input-container .otp');

			inputs.forEach(function (input) {
				input.addEventListener('keyup', function () {
					if (!/^\d*$/.test(input.value)) {
						input.value = '';
					}

					var nextInput = input.getAttribute('data-next');
					if (nextInput && input.value.length === 1) {
						document.getElementById(nextInput).focus();
					}
				});

				input.addEventListener('keydown', function (e) {
					if (e.key === 'Backspace' && input.value.length === 0) {
						var prevInput = input.getAttribute('data-previous');
						if (prevInput) {
							document.getElementById(prevInput).focus();
						}
					}
				});
			});
		}

		function sendMobileOtp() {
			var countryCode = $('#forgot-country-code').val();
			var mobileNumber = $('#forgot-mobile-number').val().replace(/\D/g, '');

			if (!countryCode || !mobileNumber) {
				showForgotError('Please enter your mobile number.');
				return;
			}

			$('#forgotRequestBtn').prop('disabled', true);

			$.ajax({
				type: 'POST',
				url: site_url + 'api/v1/auth/otp/send',
				dataType: 'json',
				data: {
					country_code: countryCode,
					mobile_number: mobileNumber,
					purpose: 'password_reset',
					device_type: 'web'
				},
				success: function (response) {
					if (response.status === 'success' && response.Root && response.Root.otp_session_token) {
						showOtpStep(response.Root.otp_session_token, response.Root.masked_mobile || '');
						return;
					}
					showForgotError(response.message || 'Unable to send OTP. Please try again.');
				},
				error: function (xhr) {
					var response = xhr.responseJSON || {};
					showForgotError(response.message || 'Unable to send OTP. Please try again.');
				},
				complete: function () {
					$('#forgotRequestBtn').prop('disabled', false);
				}
			});
		}

		function verifyMobileOtp() {
			var otp = getOtpValue();
			var sessionToken = $('#forgotOtpSessionToken').val();

			if (!otp || !sessionToken) {
				$('#forgot-otp-step .error-msg').text('Please enter OTP');
				setTimeout(function () {
					$('#forgot-otp-step .error-msg').text('');
				}, 3000);
				return;
			}

			$.ajax({
				type: 'POST',
				url: site_url + 'api/v1/auth/otp/verify',
				dataType: 'json',
				data: {
					otp_session_token: sessionToken,
					otp: otp,
					device_type: 'web'
				},
				success: function (response) {
					var redirectUrl = (response.Root && response.Root.redirect_url) || response.redirect_url;

					if (response.status === 'error') {
						showVerifyError(response.message);
						clearOtpInputs();
						return;
					}
					if (redirectUrl) {
						window.location.href = redirectUrl;
						return;
					}
					showVerifyError('Unable to continue. Please try again.');
				},
				error: function (xhr) {
					showVerifyError(parseAjaxMessage(xhr) || 'An error occurred while verifying the OTP. Please try again.');
					clearOtpInputs();
				}
			});
		}

		function resendMobileOtp() {
			if ($resendBtn.prop('disabled')) {
				return;
			}

			var sessionToken = $('#forgotOtpSessionToken').val();
			if (!sessionToken) {
				return;
			}

			$.ajax({
				type: 'POST',
				url: site_url + 'api/v1/auth/otp/resend',
				dataType: 'json',
				data: {
					otp_session_token: sessionToken,
					device_type: 'web'
				},
				success: function (response) {
					if (response.status === 'error') {
						showOtpBanner('error', response.message);
						var retryAfter = (response.Root && response.Root.retry_after) || response.retry_after;
						if (retryAfter) {
							startResendCooldown(retryAfter);
						}
						return;
					}

					clearOtpInputs();
					showOtpBanner('success', response.message);
					startResendCooldown(RESEND_COOLDOWN_SECONDS);
				},
				error: function (xhr) {
					var response = xhr.responseJSON || {};
					showOtpBanner('error', response.message || 'An error occurred while resending the OTP. Please try again.');
				}
			});
		}

		$(document).ready(function () {
			updateRecoveryMethodUi();

			$('input[name="recovery_method"]').on('change', function () {
				updateRecoveryMethodUi();
				$('#forgotResponseDiv').hide().text('');
			});

			$('#forgotpassForm').on('submit', function (e) {
				if (getRecoveryMethod() === 'recover_phone') {
					e.preventDefault();
					sendMobileOtp();
				}
			});

			$('#forgot-otp-form').on('submit', function (e) {
				e.preventDefault();
				verifyMobileOtp();
			});

			$('#forgotResendOtp').on('click', resendMobileOtp);
			$('#forgotOtpBackBtn').on('click', showRequestStep);

			$(document).on('click', '#forgotOtpResponseDiv .sf-flash-banner__close', function () {
				$('#forgotOtpResponseDiv').hide();
			});

			bindOtpInputs();

			var mobileInput = document.getElementById('forgot-mobile-number');
			if (mobileInput) {
				mobileInput.addEventListener('input', function () {
					mobileInput.value = mobileInput.value.replace(/\D/g, '');
				});
			}

			if (window.DfosCountryCodePicker) {
				window.DfosCountryCodePicker.init({
					root: '#forgot-country-picker',
					apiUrl: site_url + 'api/v1/auth/otp/country-codes',
					onChange: function (code) {
						if (!mobileInput) {
							return;
						}
						mobileInput.maxLength = (code === '+91') ? 10 : 15;
						mobileInput.placeholder = (code === '+91')
							? '10-digit mobile number'
							: 'Mobile number';
					}
				});
			}
		});
	})();
</script>
