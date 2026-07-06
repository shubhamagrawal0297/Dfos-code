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

		.login-welcome-title {
			font-size: clamp(1.75rem, 2.8vw, 2.25rem);
			font-weight: 700;
			color: var(--login-navy);
			margin: 0 0 0.375rem;
			line-height: 1.15;
			letter-spacing: -0.02em;
		}

		.login-welcome-subtitle {
			font-size: 0.9375rem;
			color: var(--login-muted);
			margin: 0 0 1.25rem;
			line-height: 1.45;
		}

		.login-flash-wrap {
			margin-bottom: 0.875rem;
		}

		.login-flash-wrap .alert-danger {
			font-size: 0.875rem !important;
			color: #dc2626 !important;
			margin: 0 !important;
			background: #fef2f2;
			border: 1px solid #fecaca;
			border-radius: 8px;
			padding: 0.75rem 1rem;
		}

		.login-flash-wrap .alert-success {
			font-size: 0.875rem !important;
			color: #16a34a !important;
			margin: 0 !important;
			background: #f0fdf4;
			border: 1px solid #bbf7d0;
			border-radius: 8px;
			padding: 0.75rem 1rem;
		}

		.login-field-group {
			margin-bottom: 1rem;
		}

		.login-field-label {
			display: block;
			font-size: 0.875rem;
			font-weight: 500;
			color: var(--login-muted);
			margin-bottom: 0.5rem;
		}

		.login-input-wrap input,
		.login-field-input {
			width: 100%;
			height: 46px;
			border: 1px solid var(--login-border);
			border-radius: 10px;
			background: var(--login-input-bg);
			font-size: 0.9375rem;
			color: var(--login-text);
			padding: 0 1rem;
			box-sizing: border-box;
			transition: border-color 0.2s ease, box-shadow 0.2s ease;
		}

		.login-input-wrap input::placeholder,
		.login-field-input::placeholder {
			color: #9ca3af;
		}

		.login-input-wrap input:focus,
		.login-field-input:focus {
			outline: none;
			border-color: #3b82f6;
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
		}

		.login-two-col {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			column-gap: 0.875rem;
			align-items: start;
			width: 100%;
			box-sizing: border-box;
		}

		.login-two-col > * {
			min-width: 0;
			max-width: 100%;
			box-sizing: border-box;
		}

		.login-submit-btn {
			width: 100%;
			height: 46px;
			background: var(--login-navy);
			color: #ffffff;
			border: none;
			border-radius: 10px;
			font-size: 0.9375rem;
			font-weight: 600;
			cursor: pointer;
			transition: background 0.2s ease;
			text-transform: none;
			letter-spacing: normal;
			margin-top: 0.25rem;
		}

		.login-submit-btn:hover {
			background: #042a5c;
		}

		.login-footer-signup {
			margin: 1.125rem 0 0;
			font-size: 0.875rem;
			color: var(--login-muted);
			text-align: center;
		}

		.login-footer-signup a {
			color: var(--login-link);
			font-weight: 600;
			text-decoration: underline;
			text-decoration-color: rgba(37, 99, 235, 0.35);
		}

		#registerForm label.error,
		#registerForm div.error,
		.register-field-error {
			color: #dc2626 !important;
			font-size: 0.8125rem !important;
			margin-top: 0.35rem;
			display: block;
			text-align: left;
			width: 100%;
		}

		@media (min-width: 768px) {
			.login-form-panel .login-form-inner {
				zoom: min(1, calc(100dvh / 52rem));
			}

			.login-welcome-title {
				font-size: 2rem;
			}

			.login-welcome-subtitle {
				font-size: 0.875rem;
				margin-bottom: 1rem;
			}

			.login-field-label {
				font-size: 0.8125rem;
			}

			.login-field-group {
				margin-bottom: 0.875rem;
			}

			.login-field-input,
			.login-submit-btn {
				height: 46px;
				font-size: 0.875rem;
			}

			.login-footer-signup {
				font-size: 0.8125rem;
				margin-top: 1rem;
			}
		}

		@media (min-width: 768px) and (max-height: 920px) {
			.login-form-panel .login-form-inner {
				zoom: min(1, calc(100dvh / 48rem));
			}

			.login-welcome-title {
				font-size: 1.75rem;
			}

			.login-welcome-subtitle {
				font-size: 0.8125rem;
				margin-bottom: 0.875rem;
			}

			.login-field-group {
				margin-bottom: 0.75rem;
			}

			.login-field-input,
			.login-submit-btn {
				height: 42px;
			}
		}

		@media (max-width: 767px) {
			.login-two-col {
				grid-template-columns: 1fr;
				row-gap: 0;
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
