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
		<?php $this->load->view('login/partials/login_mobile_otp_styles'); ?>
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

					<div class="login-method-tabs" role="tablist">
						<button type="button" class="login-method-tab is-active" data-method="email" role="tab" aria-selected="true" id="emailMethodTab">
							<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'mail']); ?>
							<span>Email</span>
						</button>
						<button type="button" class="login-method-tab" data-method="mobile" role="tab" aria-selected="false" id="mobileMethodTab">
							<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'phone']); ?>
							<span>Mobile number</span>
						</button>
					</div>

					<div class="login-flash-wrap">
						<?php $this->load->view("layout/flash_messages"); ?>
					</div>

					<form class="m-login__form m-form" action="<?= site_url(); ?>admin/loginAction" method="post" id="loginForm" novalidate>
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
						<input type="hidden" name="login_method" id="loginMethod" value="email" />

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

						<div class="login-mobile-fields" id="mobileFields">
							<div class="login-field-group">
								<label class="login-field-label" for="login-mobile-number">Mobile number</label>
								<div class="login-mobile-input-row">
									<div class="country-code-picker" id="login-country-picker">
										<input type="hidden" name="country_code" id="login-country-code" value="" />
										<button type="button" class="country-code-trigger" aria-label="Country code" aria-haspopup="listbox" aria-expanded="false" disabled>
											<img
												class="country-flag-img"
												id="login-country-flag"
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
										id="login-mobile-number"
										placeholder="10-digit mobile number"
										inputmode="numeric"
										autocomplete="tel-national"
										maxlength="10" />
								</div>
								<div id="mobile-error-container"></div>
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
							<p class="login-footer-signup">
								Don&rsquo;t have an account?
								<a href="<?= site_url(); ?>user/signup">Sign up</a>
							</p>
							<span class="login-footer-divider" aria-hidden="true"></span>
						<?php endif; ?>
						<p class="login-footer-legal">
							<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'shield-privacy']); ?>
							<span>By signing in, you agree to the <a href="https://www.dfos.ai/privacy-policy" target="_blank" rel="noopener noreferrer">Privacy policy</a></span>
						</p>
					</div>
				</div>

				<div class="login-otp-view" id="otpView">
					<h2 class="login-welcome-title">Verify your number</h2>
					<p class="login-otp-subtitle">
						OTP sent to <span id="otpMaskedNumber">+91 98765 43210</span>.
						<button type="button" class="login-change-number-link" id="changeNumberLink">Change number</button>
					</p>

					<form id="otpVerifyForm" novalidate>
						<div class="login-otp-box-row">
							<input type="text" class="login-otp-box" id="otp-digit-1" inputmode="numeric" maxlength="1" autocomplete="one-time-code" />
							<input type="text" class="login-otp-box" id="otp-digit-2" inputmode="numeric" maxlength="1" autocomplete="off" />
							<input type="text" class="login-otp-box" id="otp-digit-3" inputmode="numeric" maxlength="1" autocomplete="off" />
							<input type="text" class="login-otp-box" id="otp-digit-4" inputmode="numeric" maxlength="1" autocomplete="off" />
							<input type="text" class="login-otp-box" id="otp-digit-5" inputmode="numeric" maxlength="1" autocomplete="off" />
							<input type="text" class="login-otp-box" id="otp-digit-6" inputmode="numeric" maxlength="1" autocomplete="off" />
						</div>
						<div class="login-otp-error-container" id="otp-error-container"></div>

						<div class="login-resend-row">
							<span class="login-resend-timer" id="resendTimerText">Resend OTP in 00:30</span>
							<button type="button" class="login-resend-btn" id="resendOtpBtn">Resend OTP</button>
						</div>

						<button type="submit" class="login-submit-btn" id="verifyOtpBtn">Verify and sign in</button>
					</form>

					<div class="login-security-note">
						<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'shield-privacy']); ?>
						<span>Never share this OTP with anyone.</span>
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
<?php $this->load->view('login/partials/country_code_picker_script'); ?>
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
<!-- @kiran@23072026 - Feature: Login with mobile number, wired to /api/v1/auth/otp/* -->
<script>
	(function() {
		var RESEND_SECONDS = 30;
		var otpSessionToken = null;

		var methodTabs = document.querySelectorAll('.login-method-tab');
		var emailFields = document.getElementById('emailFields');
		var mobileFields = document.getElementById('mobileFields');
		var loginOptionsRow = document.getElementById('loginOptionsRow');
		var loginMethodInput = document.getElementById('loginMethod');
		var submitBtn = document.getElementById('loginSubmitBtn');
		var loginForm = document.getElementById('loginForm');

		var emailInput = document.getElementById('login-email');
		var passwordInput = document.getElementById('password');
		var mobileInput = document.getElementById('login-mobile-number');
		var countryCodeSelect = document.getElementById('login-country-code');
		var mobileErrorContainer = document.getElementById('mobile-error-container');

		var loginOrDivider = document.getElementById('loginOrDivider');
		var loginSocialRow = document.getElementById('loginSocialRow');
		var loginFooterStack = document.getElementById('loginFooterStack');

		var signinView = document.getElementById('signinView');
		var otpView = document.getElementById('otpView');
		var otpMaskedNumber = document.getElementById('otpMaskedNumber');
		var changeNumberLink = document.getElementById('changeNumberLink');
		var otpForm = document.getElementById('otpVerifyForm');
		var verifyOtpBtn = document.getElementById('verifyOtpBtn');
		var otpInputs = Array.prototype.slice.call(document.querySelectorAll('.login-otp-box'));
		var otpErrorContainer = document.getElementById('otp-error-container');
		var resendTimerText = document.getElementById('resendTimerText');
		var resendOtpBtn = document.getElementById('resendOtpBtn');

		var loginFormPanel = document.querySelector('.login-form-panel');
		var currentMethod = 'email';
		var resendInterval = null;

		if (!methodTabs.length || !loginForm) {
			return;
		}

		//@kiran@27072026#mobileOtpLogin - Country listing only from country-codes API
		if (window.DfosCountryCodePicker) {
			window.DfosCountryCodePicker.init({
				root: '#login-country-picker',
				apiUrl: site_url + 'api/v1/auth/otp/country-codes'
			});
		}

		function showFieldError(container, message) {
			if (!container) return;
			container.innerHTML = message ? '<div class="register-field-error">' + message + '</div>' : '';
		}

		function setFormPanelAlign(isTop) {
			if (!loginFormPanel) {
				return;
			}
			loginFormPanel.classList.toggle('login-form-panel--top', !!isTop);
		}

		function setMethod(method) {
			currentMethod = method;
			loginMethodInput.value = method;

			methodTabs.forEach(function(tab) {
				var isActive = tab.getAttribute('data-method') === method;
				tab.classList.toggle('is-active', isActive);
				tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
			});

			if (method === 'mobile') {
				emailFields.style.display = 'none';
				mobileFields.style.display = 'block';
				loginOptionsRow.style.display = 'none';
				submitBtn.textContent = 'Send OTP';
				emailInput.required = false;
				passwordInput.required = false;
				// Keep HTML5 required off — empty/invalid mobile is validated in our submit handler
				// so we don't get the browser "Please fill out this field" bubble on top of our error.
				mobileInput.required = false;
				showFieldError(mobileErrorContainer, '');

				// OTP-based sign-in is a standalone flow — hide social login / signup / legal footer.
				loginOrDivider.style.display = 'none';
				loginSocialRow.style.display = 'none';
				loginFooterStack.style.display = 'none';
				setFormPanelAlign(true);
			} else {
				emailFields.style.display = 'block';
				mobileFields.style.display = 'none';
				loginOptionsRow.style.display = 'flex';
				submitBtn.textContent = 'Sign in';
				emailInput.required = true;
				passwordInput.required = true;
				mobileInput.required = false;
				showFieldError(mobileErrorContainer, '');

				loginOrDivider.style.display = 'flex';
				loginSocialRow.style.display = 'grid';
				loginFooterStack.style.display = 'flex';
				setFormPanelAlign(false);
			}
		}

		methodTabs.forEach(function(tab) {
			tab.addEventListener('click', function() {
				setMethod(tab.getAttribute('data-method'));
			});
		});

		function maskMobileForDisplay(digits) {
			if (digits.length <= 4) return digits;
			var first = digits.slice(0, 2);
			var last = digits.slice(-2);
			var masked = first + '•'.repeat(Math.max(digits.length - 4, 0)) + last;
			return masked.length > 5 ? masked.slice(0, 5) + ' ' + masked.slice(5) : masked;
		}

		function clearOtpDigits() {
			otpInputs.forEach(function(input) {
				input.value = '';
			});
		}

		function resetOtpInputs() {
			clearOtpDigits();
			showFieldError(otpErrorContainer, '');
		}

		function stopResendTimer() {
			if (resendInterval) {
				clearInterval(resendInterval);
				resendInterval = null;
			}
		}

		function formatTimer(seconds) {
			var mm = String(Math.floor(seconds / 60)).padStart(2, '0');
			var ss = String(seconds % 60).padStart(2, '0');
			return 'Resend OTP in ' + mm + ':' + ss;
		}

		function startResendTimer(seconds) {
			var remaining = seconds || RESEND_SECONDS;
			stopResendTimer();
			resendOtpBtn.style.display = 'none';
			resendTimerText.style.display = 'inline';
			resendTimerText.textContent = formatTimer(remaining);

			resendInterval = setInterval(function() {
				remaining -= 1;
				if (remaining <= 0) {
					stopResendTimer();
					resendTimerText.style.display = 'none';
					resendOtpBtn.style.display = 'inline-flex';
				} else {
					resendTimerText.textContent = formatTimer(remaining);
				}
			}, 1000);
		}

		function goToOtpView(resendAllowedIn) {
			var digits = mobileInput.value.replace(/\D/g, '');
			var countryCode = countryCodeSelect.value;
			otpMaskedNumber.textContent = countryCode + ' ' + maskMobileForDisplay(digits);
			signinView.style.display = 'none';
			otpView.style.display = 'block';
			setFormPanelAlign(true);
			resetOtpInputs();
			startResendTimer(resendAllowedIn);
			otpInputs[0].focus();
		}

		function goBackToSignin() {
			otpSessionToken = null;
			otpView.style.display = 'none';
			signinView.style.display = 'block';
			stopResendTimer();
			showFieldError(mobileErrorContainer, '');
			showFieldError(otpErrorContainer, '');
		}

		function setSubmitLoading(button, isLoading, loadingText, normalText) {
			if (!button) return;
			button.disabled = isLoading;
			button.textContent = isLoading ? loadingText : normalText;
		}

		// jQuery only routes 2xx responses through `success`; our API intentionally
		// returns meaningful non-2xx codes (400/401/410/423/429) for error cases, so
		// every call is wired through this single handler that normalizes both paths.
		function callOtpApi(url, data, onDone) {
			$.ajax({
				type: 'POST',
				url: site_url + url,
				dataType: 'json',
				data: data
			}).done(function(response, textStatus, jqXHR) {
				onDone(response, jqXHR.status);
			}).fail(function(jqXHR) {
				//@kiran@06082026#mobileOtpLogin - Parse JSON body on non-2xx so lockout messages are shown
				var response = jqXHR && jqXHR.responseJSON;
				if (!response && jqXHR && jqXHR.responseText) {
					try {
						response = JSON.parse(jqXHR.responseText);
					} catch (e) {
						response = null;
					}
				}
				onDone(response || { status: 'error', message: 'Something went wrong. Please try again.' }, jqXHR.status);
			});
		}

		function requestOtp(onSuccess) {
			var countryCode = countryCodeSelect.value;
			var digits = mobileInput.value.replace(/\D/g, '');

			setSubmitLoading(submitBtn, true, 'Sending OTP...', 'Send OTP');

			callOtpApi('api/v1/auth/otp/send', {
				country_code: countryCode,
				mobile_number: digits,
				device_type: 'web'
			}, function(response) {
				setSubmitLoading(submitBtn, false, 'Sending OTP...', 'Send OTP');

				if (response && response.status === 'success') {
					otpSessionToken = response.Root.otp_session_token;
					showFieldError(mobileErrorContainer, '');
					onSuccess(response.Root);
				} else {
					showFieldError(mobileErrorContainer, (response && response.message) || 'Unable to send OTP. Please try again.');
				}
			});
		}

		loginForm.addEventListener('submit', function(e) {
			if (currentMethod !== 'mobile') {
				return; // email/password flow submits normally to the server
			}

			// Stop the jQuery Validate handler bound to #loginForm from also
			// running, since this submission (mobile OTP) is handled via AJAX.
			e.preventDefault();
			e.stopImmediatePropagation();
			var digits = mobileInput.value.replace(/\D/g, '');

			if (!digits) {
				showFieldError(mobileErrorContainer, 'Please enter your mobile number.');
				mobileInput.focus();
				return;
			}

			if (digits.length !== 10) {
				showFieldError(mobileErrorContainer, 'Please enter a valid 10-digit mobile number.');
				mobileInput.focus();
				return;
			}

			showFieldError(mobileErrorContainer, '');

			requestOtp(function(data) {
				goToOtpView(data.resend_allowed_in);
			});
		});

		// Clear stale API errors as soon as the user edits the number.
		mobileInput.addEventListener('input', function() {
			mobileInput.value = mobileInput.value.replace(/\D/g, '').slice(0, 10);
			showFieldError(mobileErrorContainer, '');
		});

		changeNumberLink.addEventListener('click', function() {
			goBackToSignin();
		});

		otpInputs.forEach(function(input, index) {
			input.addEventListener('input', function() {
				input.value = input.value.replace(/\D/g, '').slice(0, 1);
				if (input.value && index < otpInputs.length - 1) {
					otpInputs[index + 1].focus();
				}
			});

			input.addEventListener('keydown', function(e) {
				if (e.key === 'Backspace' && !input.value && index > 0) {
					otpInputs[index - 1].focus();
				}
			});

			input.addEventListener('paste', function(e) {
				var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
				if (!pasted) return;
				e.preventDefault();
				pasted.split('').slice(0, otpInputs.length - index).forEach(function(digit, offset) {
					otpInputs[index + offset].value = digit;
				});
				var nextIndex = Math.min(index + pasted.length, otpInputs.length - 1);
				otpInputs[nextIndex].focus();
			});
		});

		resendOtpBtn.addEventListener('click', function() {
			if (!otpSessionToken) {
				goBackToSignin();
				return;
			}

			resendOtpBtn.disabled = true;

			callOtpApi('api/v1/auth/otp/resend', {
				otp_session_token: otpSessionToken
			}, function(response, statusCode) {
				resendOtpBtn.disabled = false;

				if (response && response.status === 'success') {
					otpSessionToken = response.Root.otp_session_token;
					resetOtpInputs();
					startResendTimer(response.Root.resend_allowed_in);
					otpInputs[0].focus();
				} else {
					showFieldError(otpErrorContainer, (response && response.message) || 'Unable to resend OTP. Please try again.');
					var lockoutSeconds = response && response.Root && response.Root.lockout_seconds
						? parseInt(response.Root.lockout_seconds, 10)
						: 0;
					if (statusCode === 429 && lockoutSeconds > 0) {
						startResendTimer(lockoutSeconds);
					}
					// The session is no longer usable (expired/invalid) — start over.
					if (statusCode === 401) {
						goBackToSignin();
					}
				}
			});
		});

		otpForm.addEventListener('submit', function(e) {
			e.preventDefault();
			var otp = otpInputs.map(function(input) {
				return input.value;
			}).join('');

			if (otp.length !== 6) {
				showFieldError(otpErrorContainer, 'Please enter the 6-digit OTP.');
				return;
			}

			if (!otpSessionToken) {
				showFieldError(otpErrorContainer, 'This OTP session has expired. Please request a new OTP.');
				goBackToSignin();
				return;
			}

			showFieldError(otpErrorContainer, '');
			setSubmitLoading(verifyOtpBtn, true, 'Verifying...', 'Verify and sign in');

			callOtpApi('api/v1/auth/otp/verify', {
				otp_session_token: otpSessionToken,
				otp: otp,
				device_type: 'web'
			}, function(response, statusCode) {
				if (response && response.status === 'success' && response.Root && response.Root.redirect_url) {
					window.location.href = response.Root.redirect_url;
					return; // keep the button disabled while the page navigates away
				}

				setSubmitLoading(verifyOtpBtn, false, 'Verifying...', 'Verify and sign in');

				if (response && response.status === 'success') {
					// No redirect_url came back (unexpected) — safest fallback.
					window.location.href = site_url + 'admin/dashboard';
					return;
				}

				showFieldError(otpErrorContainer, (response && response.message) || 'Invalid OTP. Please try again.');

				//@kiran@14082026#mobileOtpLogin - Clear OTP boxes on any failed verify (including invalid OTP)
				clearOtpDigits();
				otpInputs[0].focus();

				// On attempt lockout, start the resend cooldown from API lockout_seconds.
				if (statusCode === 429) {
					var lockoutSeconds = response && response.Root && response.Root.lockout_seconds
						? parseInt(response.Root.lockout_seconds, 10)
						: 0;
					if (lockoutSeconds > 0) {
						startResendTimer(lockoutSeconds);
					}
				}
			});
		});

		setMethod('email');
	})();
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
