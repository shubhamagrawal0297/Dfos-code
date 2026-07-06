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
			margin: 0 0 1.5rem;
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
			margin-bottom: 1.125rem;
		}

		.login-field-label {
			display: block;
			font-size: 0.875rem;
			font-weight: 500;
			color: var(--login-muted);
			margin-bottom: 0.5rem;
		}

		.login-input-wrap {
			position: relative;
			width: 100%;
		}

		.login-input-wrap input {
			width: 100%;
			height: 46px;
			border: 1px solid var(--login-border);
			border-radius: 10px;
			background: var(--login-input-bg);
			font-size: 0.9375rem;
			color: var(--login-text);
			padding: 0 2.75rem 0 2.75rem;
			box-sizing: border-box;
			transition: border-color 0.2s ease, box-shadow 0.2s ease;
		}

		.login-input-wrap input::placeholder {
			color: #9ca3af;
		}

		.login-input-wrap input:focus {
			outline: none;
			border-color: #3b82f6;
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
		}

		.login-input-wrap input:disabled {
			background: #f3f4f6;
			color: #9ca3af;
		}

		.login-input-icon {
			position: absolute;
			top: 50%;
			left: 14px;
			transform: translateY(-50%);
			width: 18px;
			height: 18px;
			pointer-events: none;
			opacity: 0.5;
		}

		.forgot-radio-group {
			display: flex;
			flex-wrap: wrap;
			gap: 1rem 1.5rem;
			margin: 0.25rem 0 1.25rem;
		}

		.forgot-radio-wrap {
			display: flex;
			align-items: center;
			gap: 0.5rem;
			cursor: pointer;
			font-size: 0.875rem;
			color: var(--login-text);
		}

		.forgot-radio-wrap input[type="radio"] {
			width: 18px;
			height: 18px;
			margin: 0;
			accent-color: var(--login-accent);
			cursor: pointer;
		}

		.forgot-actions-row {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 0.875rem;
			margin-top: 0.25rem;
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
		}

		.login-submit-btn:hover {
			background: #042a5c;
		}

		.login-outline-btn {
			display: flex;
			align-items: center;
			justify-content: center;
			width: 100%;
			height: 46px;
			background: #ffffff;
			border: 1px solid var(--login-border);
			border-radius: 10px;
			color: var(--login-text);
			font-size: 0.9375rem;
			font-weight: 600;
			text-decoration: none;
			text-transform: none;
			letter-spacing: normal;
			box-sizing: border-box;
			transition: border-color 0.2s ease, background 0.2s ease;
		}

		.login-outline-btn:hover {
			border-color: #cbd5e1;
			background: #f8fafc;
			color: var(--login-text);
			text-decoration: none;
		}

		.login-footer-signup {
			margin: 1.25rem 0 0;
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

		#email-error-container label.error,
		#email-error-container div.error,
		#description-error-container label.error,
		#description-error-container div.error {
			color: #dc2626 !important;
			font-size: 0.8125rem;
			margin-top: 0.35rem;
			display: block;
		}

		@media (min-width: 768px) {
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

			.login-input-wrap input,
			.login-submit-btn,
			.login-outline-btn {
				height: 46px;
				font-size: 0.875rem;
			}

			.forgot-radio-wrap {
				font-size: 0.8125rem;
			}

			.forgot-radio-group {
				margin-bottom: 1rem;
			}

			.login-footer-signup {
				font-size: 0.8125rem;
				margin-top: 1rem;
			}
		}

		@media (min-width: 768px) and (max-height: 920px) {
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

			.login-input-wrap input,
			.login-submit-btn,
			.login-outline-btn {
				height: 42px;
			}

			.forgot-radio-group {
				margin-bottom: 0.75rem;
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
				<h2 class="login-welcome-title">Forgot password?</h2>
				<p class="login-welcome-subtitle">Enter your email to reset the password</p>

				<div class="login-flash-wrap">
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>

				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/forgetPassword" id="forgotpassForm" method="post">
					<input type="hidden" name="csrf_token" value="<?= $csrf; ?>" />

					<div class="login-field-group">
						<label class="login-field-label" for="m_email">Work email</label>
						<div class="login-input-wrap">
							<input
								type="email"
								name="email"
								id="m_email"
								placeholder="Enter your email"
								autocomplete="email"
								required />
							<img
								src="<?= site_url(); ?>assets/login/media/email.svg"
								alt=""
								class="login-input-icon" />
						</div>
						<div id="email-error-container"></div>
					</div>

					<div class="forgot-radio-group">
						<label class="forgot-radio-wrap">
							<input type="radio" name="type" value="send_reset_link" checked />
							<span>Send Reset Link</span>
						</label>
						<label class="forgot-radio-wrap">
							<input type="radio" name="type" value="contact_admin" />
							<span>Contact Admin</span>
						</label>
					</div>

					<div class="login-field-group desc-div" style="display: none;">
						<label class="login-field-label" for="m_description">Description</label>
						<div class="login-input-wrap">
							<input
								disabled
								type="text"
								name="description"
								id="m_description"
								placeholder="Enter description"
								style="padding-left: 1rem;" />
						</div>
						<div id="description-error-container"></div>
					</div>

					<div class="forgot-actions-row">
						<button type="submit" class="login-submit-btn">Request</button>
						<a href="<?= site_url() ?>login" class="login-outline-btn">Cancel</a>
					</div>
				</form>

				<p class="login-footer-signup">
					Don&rsquo;t have an account yet?
					<a href="<?= site_url(); ?>user/signup">Sign up</a>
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

	$(document).ready(function() {
		$('input[name="type"]').change(function() {
			if ($(this).val() === 'contact_admin') {
				$('.desc-div').show();
				$('input[name="description"]').prop('disabled', false);
			} else {
				$('.desc-div').hide();
				$('input[name="description"]').prop('disabled', true);
			}
		});
	});
</script>
