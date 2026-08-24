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
	</style>
</head>
<!-- end::Head -->

<body class="login-page-body">
	<div class="login-page-grid">
		<?php $this->load->view('login/partials/brand_panel'); ?>

		<div class="login-form-panel">
			<div class="login-form-inner">
				<h2 class="login-welcome-title">Forgot password?</h2>
				<p class="login-welcome-subtitle">Enter your Email to reset the password</p>

				<div class="login-flash-wrap">
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>

				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/forgetPassword" id="forgotpassForm" method="post">
					<input type="hidden" name="csrf_token"
                                                        value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="login-field-group">
						<label class="login-field-label" for="m_email">Email</label>
						<div class="login-input-wrap">
							<input
								type="email"
								name="email"
								id="m_email"
								placeholder="Enter your email"
								autocomplete="email"
								required />
							<?php $this->load->view('login/partials/login_icons', ['login_icon_only' => 'user']); ?>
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

				<?php
					$host = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';
					$isHeroHost = (strpos($host, HERO_URL) !== false);
				?>
				<?php if (!$isHeroHost): ?>
					<p class="login-footer-signup">
						Don&rsquo;t have an account yet?
						<a href="<?= site_url(); ?>user/signup">Sign up</a>
					</p>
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
