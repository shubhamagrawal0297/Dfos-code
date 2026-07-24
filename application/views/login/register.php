<?php
$array_logo = array("login_logo" => "yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$login_logo = $logo_data['login_logo'];
//@kiran@24072026#mobileOtpLogin - Field errors survive PRG redirect via flashdata
$signup_field_errors = isset($signup_field_errors) && is_array($signup_field_errors) ? $signup_field_errors : [];
$signupFieldError = function ($field) use ($signup_field_errors) {
	$fromValidation = form_error($field);
	if ($fromValidation) {
		return $fromValidation;
	}
	return !empty($signup_field_errors[$field]) ? $signup_field_errors[$field] : '';
};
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
		<?php $this->load->view('login/partials/login_mobile_otp_styles'); ?>

		@media (min-width: 1025px) {
			.login-form-panel .login-form-inner {
				max-width: 460px;
			}
		}

		/* Signup always shows the mobile row (not toggled like login). */
		.login-page-body .login-mobile-fields {
			display: block;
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
				<form class="m-login__form m-form" action="<?= site_url('admin/user/register'); ?>" method="post" id="registerForm" novalidate>
					<input type="hidden" name="csrf_token" value="<?= $csrf; ?>" />
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />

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
							<div class="register-field-error"><?= $signupFieldError('firstname'); ?></div>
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
							<div class="register-field-error"><?= $signupFieldError('lastname'); ?></div>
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
						<div class="register-field-error"><?= $signupFieldError('email'); ?></div>
					</div>

					<div class="login-mobile-fields" id="signupMobileFields">
						<div class="login-field-group">
							<label class="login-field-label" for="signup-mobile-number">Mobile number</label>
							<div class="login-mobile-input-row">
								<select class="login-country-code-select" id="signup-country-code" name="country_code" aria-label="Country code" required>
									<option value="+91" <?= set_select('country_code', '+91', true); ?>>+91</option>
								</select>
								<input
									type="tel"
									name="mobile_number"
									id="signup-mobile-number"
									value="<?= set_value('mobile_number'); ?>"
									placeholder="10-digit mobile number"
									inputmode="numeric"
									autocomplete="tel-national"
									maxlength="15"
									required />
							</div>
							<div class="register-field-error"><?= $signupFieldError('country_code'); ?><?= $signupFieldError('mobile_number'); ?></div>
						</div>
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
								placeholder="Password"
								required />
							<div class="register-field-error"><?= $signupFieldError('password'); ?></div>
						</div>

						<div class="login-field-group">
							<label class="login-field-label" for="rpassword">Confirm Password</label>
							<input
								type="password"
								name="rpassword"
								id="rpassword"
								class="login-field-input"
								autocomplete="new-password"
								placeholder="Confirm Password"
								required />
							<div class="register-field-error"><?= $signupFieldError('rpassword'); ?></div>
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
	<!-- //@kiran@24072026#mobileOtpLogin - Skip jquery.validate / validation.js on web signup.
	     Email existence and other checks are handled by SignUpWebController + api/v1/signup. -->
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

	//@kiran@24072026#mobileOtpLogin - Load country codes from OtpAuthController API
	(function () {
		var selectEl = document.getElementById('signup-country-code');
		var mobileInput = document.getElementById('signup-mobile-number');
		if (!selectEl) {
			return;
		}

		var selectedValue = <?= json_encode((string) set_value('country_code', '+91')); ?>;

		function applyMaxLength(code) {
			if (!mobileInput) {
				return;
			}
			mobileInput.maxLength = (code === '+91') ? 10 : 15;
			if (code === '+91') {
				mobileInput.placeholder = '10-digit mobile number';
			} else {
				mobileInput.placeholder = 'Mobile number';
			}
		}

		applyMaxLength(selectedValue || '+91');

		selectEl.addEventListener('change', function () {
			applyMaxLength(selectEl.value);
		});

		if (mobileInput) {
			mobileInput.addEventListener('input', function () {
				mobileInput.value = mobileInput.value.replace(/\D/g, '');
			});
		}

		fetch(site_url + 'api/v1/auth/otp/country-codes', {
			method: 'GET',
			headers: { 'Accept': 'application/json' }
		})
			.then(function (res) { return res.json(); })
			.then(function (payload) {
				if (!payload || payload.status !== 'success' || !payload.Root || !payload.Root.country_codes) {
					return;
				}
				var codes = payload.Root.country_codes;
				var defaultCode = payload.Root.default || '+91';
				var keep = selectedValue || defaultCode;
				selectEl.innerHTML = '';
				codes.forEach(function (item) {
					var opt = document.createElement('option');
					opt.value = item.code;
					opt.textContent = item.label || item.code;
					if (item.code === keep) {
						opt.selected = true;
					}
					selectEl.appendChild(opt);
				});
				applyMaxLength(selectEl.value);
			})
			.catch(function () {
				// Keep the fallback +91 option already rendered in the markup.
			});
	})();
</script>
