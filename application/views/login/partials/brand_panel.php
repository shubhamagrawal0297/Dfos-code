<?php
	$host = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';
	$isHeroHost = (strpos($host, HERO_URL) !== false);
?>
<div class="login-brand-panel<?= $isHeroHost ? ' login-brand-panel--hero' : ' login-brand-panel--default'; ?>">
	<div class="login-brand-logo">
		<img
			src="<?= site_url(); ?>assets/login/media/DFOS_Full_White.svg"
			alt="Df-OS"
			class="login-brand-logo__img login-brand-logo__img--default"
		/>
	</div>

	<div class="login-brand-hero<?= $isHeroHost ? ' login-brand-hero--with-qr' : ''; ?>">
		<div class="login-brand-content">
			<h1 class="login-brand-headline">
				One system<br />
				running entire<br />
				<span class="accent">factory floor.</span>
			</h1>
			<!-- @Nilesh@22072026 - same accent line for hero + non-hero -->
			<div class="login-brand-accent-line" aria-hidden="true"></div>
		</div>

		<?php if ($isHeroHost): ?>
			<div class="login-app-qr">
				<a
					href="https://play.google.com/store/apps/details?id=com.designx.techfiles&hl=en_IN"
					target="_blank" rel="noopener noreferrer"
					rel="noopener noreferrer"
					class="login-app-qr__card"
					aria-label="Download Df-OS on Android"
				>
					<img src="<?= site_url(); ?>assets/login/media/DfOS-Android.png" alt="Download Df-OS on Android" class="login-app-qr__img" />
				</a>
				<a
					href="https://apps.apple.com/in/app/df-os/id1458479861"
					target="_blank" rel="noopener noreferrer"
					rel="noopener noreferrer"
					class="login-app-qr__card"
					aria-label="Download Df-OS on iOS"
				>
					<img src="<?= site_url(); ?>assets/login/media/DfOS-iOS.png" alt="Download Df-OS on iOS" class="login-app-qr__img" />
				</a>
			</div>
		<?php endif; ?>
	</div>

	<div class="login-brand-illustration" aria-hidden="true"></div>

	<?php if (!$isHeroHost): ?>
		<!-- @Nilesh@22072026 - stats bar from login-page-new-ui (non-hero only) -->
		<div class="login-stats-bar">
			<div class="login-stat-item">
				<div class="login-stat-icon-wrap">
					<svg class="login-stat-icon login-stat-icon--factory" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M2 21h20"/>
						<path d="M4 21V14"/>
						<path d="M4 14l3.5-2.5"/>
						<path d="M7.5 11.5V21"/>
						<path d="M9.5 21V8"/>
						<path d="M9.5 8l3.5-3"/>
						<path d="M13 5V21"/>
						<path d="M15 21V17"/>
						<path d="M15 17l3-2"/>
						<path d="M18 15V21"/>
					</svg>
				</div>
				<div class="login-stat-text">
					<p class="login-stat-value">650+</p>
					<p class="login-stat-label">Factories connected</p>
				</div>
			</div>
			<div class="login-stat-item">
				<div class="login-stat-icon-wrap">
					<svg class="login-stat-icon login-stat-icon--shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M12 3l7 4v5c0 4.418-3.134 8.084-7 9-3.866-.916-7-4.582-7-9V7l7-4z"/>
						<path d="M9 12l2 2 4-4"/>
					</svg>
				</div>
				<div class="login-stat-text">
					<p class="login-stat-value">99.97%</p>
					<p class="login-stat-label">Network Uptime</p>
				</div>
			</div>
			<div class="login-stat-item">
				<div class="login-stat-icon-wrap">
					<svg class="login-stat-icon login-stat-icon--users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
						<circle cx="9" cy="7" r="4"/>
						<path d="M22 21v-2a4 4 0 00-3-3.87"/>
						<path d="M16 3.13a4 4 0 010 7.75"/>
					</svg>
				</div>
				<div class="login-stat-text">
					<p class="login-stat-value">20k+</p>
					<p class="login-stat-label">Active Users</p>
				</div>
			</div>
		</div>
	<?php endif; ?>
</div>
