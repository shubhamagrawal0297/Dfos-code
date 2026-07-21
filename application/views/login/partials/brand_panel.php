<?php
	$host = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';
	$isDevnHost = (strpos($host, HERO_URL) !== false);
?>
<div class="login-brand-panel">
	<div class="login-brand-logo">
		<img
			src="<?= site_url(); ?>assets/login/media/DFOS_Full_White.svg"
			alt="Df-OS"
			class="login-brand-logo__img login-brand-logo__img--default"
		/>
	</div>

	<div class="login-brand-hero<?= $isDevnHost ? ' login-brand-hero--with-qr' : ''; ?>">
		<div class="login-brand-content">
			<h1 class="login-brand-headline">
				One system<br />
				running entire<br />
				<span class="accent">factory floor.</span>
			</h1>
		</div>

		<?php if ($isDevnHost): ?>
			<div class="login-app-qr">
				<div class="login-app-qr__card">
					<img src="<?= site_url(); ?>assets/login/media/DfOS-Android.png" alt="Download Df-OS on Android" class="login-app-qr__img" />
				</div>
				<div class="login-app-qr__card">
					<img src="<?= site_url(); ?>assets/login/media/DfOS-iOS.png" alt="Download Df-OS on iOS" class="login-app-qr__img" />
				</div>
			</div>
		<?php endif; ?>
	</div>

	<div class="login-brand-illustration" aria-hidden="true"></div>
</div>
