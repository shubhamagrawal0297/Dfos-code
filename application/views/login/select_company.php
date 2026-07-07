<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?= APP_TITLE; ?> | Dashboard</title>
	<link rel="shortcut icon" href="<?= site_url() . 'assets/image_used/logo_login.png'; ?>" />
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		:root {
			--sc-navy: #051139;
			--sc-navy-text: #1e293b;
			--sc-logo: #051139;
			--sc-logout: #283593;
			--sc-logout-icon: #283593;
			--sc-username: #2563eb;
			--sc-accent: #2563eb;
			--sc-accent-light: #2563eb;
			--sc-welcome-grey: #64748b;
			--sc-text: #111827;
			--sc-muted: #6b7280;
			--sc-muted-light: #94a3b8;
			--sc-tagline: #94a3b8;
			--sc-border: #e8eef5;
			--sc-card-shadow: 0 2px 14px rgba(15, 23, 42, 0.05);
			--sc-radius: 12px;
			--sc-main-gradient: radial-gradient(
				ellipse 90% 90% at 100% 0%,
				rgba(214, 230, 252, 0.55) 0%,
				rgba(232, 242, 255, 0.28) 32%,
				rgba(255, 255, 255, 0) 68%
			);
		}

		*,
		*::before,
		*::after {
			box-sizing: border-box;
		}

		html,
		body {
			margin: 0;
			padding: 0;
			min-height: 100%;
			font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
			background: #ffffff;
			color: var(--sc-text);
			-webkit-font-smoothing: antialiased;
			-moz-osx-font-smoothing: grayscale;
		}

		.sc-page {
			min-height: 100vh;
			min-height: 100dvh;
			display: flex;
			flex-direction: column;
			position: relative;
			background: #ffffff;
			overflow: hidden;
		}

		.sc-header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 1.5rem;
			padding: 1.125rem 2.5rem;
			border-bottom: 1px solid var(--sc-border);
			background: #ffffff;
			flex-shrink: 0;
			position: relative;
			z-index: 2;
		}

		.sc-header-left {
			display: flex;
			align-items: center;
			gap: 1.75rem;
			min-width: 0;
			flex: 1 1 auto;
		}

		.sc-header-logo {
			display: flex;
			align-items: center;
			gap: 0.875rem;
			flex-shrink: 0;
		}

		.sc-header-logo-icon {
			width: 40px;
			height: 40px;
			border-radius: 8px;
			display: block;
			flex-shrink: 0;
			object-fit: contain;
		}

		.sc-header-logo-text {
			display: flex;
			flex-direction: column;
			gap: 0.2rem;
			min-width: 0;
		}

		.sc-header-logo-title {
			font-size: 1.25rem;
			font-weight: 700;
			color: var(--sc-logo);
			line-height: 1.1;
			letter-spacing: -0.02em;
		}

		.sc-header-logo-tagline {
			font-size: 0.6875rem;
			font-weight: 400;
			color: var(--sc-tagline);
			line-height: 1.25;
			white-space: nowrap;
		}

		.sc-header-divider {
			width: 1px;
			height: 44px;
			background: #d1d5db;
			flex-shrink: 0;
		}

		.sc-header-welcome {
			display: flex;
			flex-direction: column;
			gap: 0.125rem;
			min-width: 0;
		}

		.sc-header-welcome-text {
			margin: 0;
			font-size: 0.875rem;
			font-weight: 400;
			line-height: 1.3;
			color: var(--sc-welcome-grey);
		}

		.sc-header-welcome-name {
			margin: 0;
			font-size: 0.9375rem;
			font-weight: 700;
			line-height: 1.3;
			color: var(--sc-username);
		}

		.sc-logout,
		.sc-logout:visited {
			display: inline-flex;
			align-items: center;
			gap: 0.5625rem;
			color: var(--sc-logout);
			font-size: 0.875rem;
			font-weight: 500;
			text-decoration: none;
			flex-shrink: 0;
		}

		.sc-logout:hover,
		.sc-logout:visited:hover {
			color: var(--sc-logout);
			opacity: 0.88;
		}

		.sc-logout span {
			color: var(--sc-logout);
		}

		.sc-logout svg {
			width: 18px;
			height: 18px;
			flex-shrink: 0;
			stroke: var(--sc-logout-icon);
			color: var(--sc-logout-icon);
		}

		.sc-main {
			flex: 1 1 auto;
			width: 100%;
			padding: 2.25rem 2.5rem 2.5rem;
			position: relative;
			z-index: 1;
		}

		.sc-main-inner {
			width: 100%;
			/* max-width: 1240px; */
			margin: 0 auto;
			position: relative;
			z-index: 1;
		}

		.sc-hero-row {
			position: relative;
			z-index: 1;
			/* margin-bottom: 2rem; */
			min-height: 160px;
			overflow: visible;
		}

		.sc-hero-bg {
			position: absolute;
			top: -2.25rem;
			right: -2.5rem;
			bottom: 0;
			left: 36%;
			pointer-events: none;
			z-index: 0;
			overflow: hidden;
		}

		.sc-bg-gradient {
			position: absolute;
			top: 0;
			right: 0;
			width: 100%;
			height: 100%;
			background: var(--sc-main-gradient);
		}

		.sc-bg-factory {
			position: absolute;
			inset: 0;
			z-index: 1;
		}

		.sc-bg-factory img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: contain;
			object-position: top right;
			opacity: 0.38;
		}

		.sc-title-block {
			position: relative;
			z-index: 1;
			max-width: 560px;
		}

		.sc-title {
			margin: 0;
			font-size: clamp(1.875rem, 2.8vw, 2.375rem);
			font-weight: 700;
			color: var(--sc-navy);
			line-height: 1.12;
			letter-spacing: -0.02em;
		}

		.sc-title-accent {
			width: 72px;
			height: 4px;
			background: var(--sc-accent-light);
			border-radius: 2px;
			margin: 0.875rem 0 1rem;
		}

		.sc-subtitle {
			margin: 0;
			font-size: 0.9375rem;
			color: var(--sc-muted);
			line-height: 1.5;
		}

		.sc-company-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 1.25rem 1.5rem;
			width: 100%;
			position: relative;
			z-index: 1;
		}

		.company-div {
			cursor: pointer;
		}

		.sc-company-card {
			display: flex;
			align-items: center;
			gap: 1rem;
			min-height: 118px;
			padding: 1.125rem 1.25rem 1.125rem 1rem;
			background: #ffffff;
			border: 1px solid #eef2f7;
			border-radius: var(--sc-radius);
			box-shadow: var(--sc-card-shadow);
			position: relative;
			overflow: hidden;
			transition: box-shadow 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
		}

		.company-div:hover .sc-company-card {
			border-color: #dbeafe;
			box-shadow: 0 10px 28px rgba(37, 99, 235, 0.1);
			transform: translateY(-1px);
		}

		.sc-company-card::before {
			content: "";
			position: absolute;
			left: 0;
			top: 0;
			bottom: 0;
			width: 4px;
			background: var(--sc-accent-light);
		}

		.sc-company-logo-wrap {
			flex-shrink: 0;
			width: 56px;
			height: 56px;
			border-radius: 10px;
			background: #f3f4f6;
			display: flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
			margin-left: 0.35rem;
		}

		.sc-company-logo-wrap img {
			width: 44px;
			height: 44px;
			object-fit: contain;
			display: block;
		}

		.sc-company-info {
			flex: 1 1 auto;
			min-width: 0;
			display: flex;
			flex-direction: column;
			gap: 0.3rem;
		}

		.sc-company-name {
			margin: 0;
			font-size: 1rem;
			font-weight: 700;
			color: var(--sc-navy);
			line-height: 1.25;
			word-break: break-word;
		}

		.sc-company-role {
			margin: 0;
			font-size: 0.8125rem;
			color: var(--sc-muted);
			line-height: 1.3;
		}

		.sc-company-category {
			display: inline-flex;
			align-items: center;
			gap: 0.375rem;
			margin: 0.125rem 0 0;
			font-size: 0.75rem;
			font-weight: 500;
			color: #64748b;
			line-height: 1.2;
		}

		.sc-company-category svg {
			width: 14px;
			height: 14px;
			color: var(--sc-accent-light);
			flex-shrink: 0;
		}

		.sc-company-action {
			flex-shrink: 0;
			width: 38px;
			height: 38px;
			border-radius: 50%;
			background: #ffffff;
			border: 1.5px solid #dbeafe;
			color: var(--sc-navy);
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}

		.sc-company-action svg {
			width: 18px;
			height: 18px;
		}

		.sc-footer {
			flex-shrink: 0;
			width: 100%;
			background: #ffffff;
			border-top: 1px solid var(--sc-border);
			padding: 0.875rem 2.5rem 0;
			font-size: 0.75rem;
			color: var(--sc-muted);
			position: relative;
			z-index: 2;
			margin-top: auto;
		}

		.sc-footer::after {
			content: "";
			position: absolute;
			left: 0;
			right: 0;
			bottom: 0;
			height: 4px;
			background: var(--sc-accent);
		}

		.sc-footer-inner {
			display: grid;
			grid-template-columns: 1fr auto 1fr;
			align-items: center;
			gap: 1rem;
			width: 100%;
			max-width: 1240px;
			margin: 0 auto;
			padding-bottom: 0.875rem;
		}

		.sc-footer-left {
			display: inline-flex;
			align-items: center;
			gap: 0.375rem;
			color: #64748b;
			justify-self: start;
		}

		.sc-footer-shield {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 18px;
			height: 18px;
			border-radius: 50%;
			background: #dbeafe;
			color: #2563eb;
			flex-shrink: 0;
		}

		.sc-footer-shield svg {
			width: 11px;
			height: 11px;
		}

		.sc-footer-center {
			text-align: center;
			justify-self: center;
		}

		.sc-footer-right {
			text-align: right;
			justify-self: end;
		}

		@media (max-width: 767px) {
			.sc-header {
				display: grid;
				grid-template-columns: 1fr auto;
				grid-template-areas:
					"logo logout"
					"welcome welcome";
				align-items: center;
				gap: 0.75rem 1rem;
				padding: 1rem;
			}

			.sc-header-left {
				display: contents;
			}

			.sc-header-logo {
				grid-area: logo;
				min-width: 0;
			}

			.sc-header-logo-tagline {
				white-space: normal;
			}

			.sc-header-divider {
				display: none;
			}

			.sc-header-welcome {
				grid-area: welcome;
				justify-self: start;
				width: 100%;
			}

			.sc-logout {
				grid-area: logout;
				justify-self: end;
				align-self: center;
			}

			.sc-header-logo,
			.sc-header-welcome,
			.sc-logout {
				position: relative;
				z-index: 1;
			}

			.sc-main {
				padding: 1.5rem 1rem 2rem;
			}

			.sc-hero-row {
				min-height: 168px;
				margin-bottom: 1.5rem;
			}

			.sc-hero-bg {
				top: -1.5rem;
				right: -1rem;
				left: 0;
			}

			.sc-bg-factory img {
				opacity: 0.3;
			}

			.sc-title-block {
				max-width: 100%;
			}

			.sc-company-grid {
				grid-template-columns: 1fr;
			}

			.sc-footer {
				padding: 1rem 1rem 0;
			}

			.sc-footer-inner {
				grid-template-columns: 1fr;
				text-align: center;
				padding-bottom: 1rem;
			}

			.sc-footer-left,
			.sc-footer-center,
			.sc-footer-right {
				justify-self: center;
				text-align: center;
			}
		}
	</style>
</head>
<body>
	<div class="sc-page">
		<header class="sc-header">
			<div class="sc-header-left">
				<div class="sc-header-logo">
					<img class="sc-header-logo-icon" src="<?= site_url(); ?>assets/image_used/logo_login.png" alt="Df-OS" />
					<div class="sc-header-logo-text">
						<span class="sc-header-logo-title">Df-OS</span>
						<span class="sc-header-logo-tagline">Digital Factory Operating System</span>
					</div>
				</div>
				<span class="sc-header-divider" aria-hidden="true"></span>
				<div class="sc-header-welcome">
					<p class="sc-header-welcome-text">Welcome back,</p>
					<p class="sc-header-welcome-name"><?= $username; ?></p>
				</div>
			</div>
			<a href="<?= site_url('logout'); ?>" class="sc-logout">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M9 4H5.5A2.5 2.5 0 003 6.5v11A2.5 2.5 0 005.5 20H9"/>
					<path d="M14 12h7"/>
					<path d="M18 9l3 3-3 3"/>
				</svg>
				<span>Log Out</span>
			</a>
		</header>

		<main class="sc-main">
			<div class="sc-main-inner">
				<div class="sc-hero-row">
					<div class="sc-hero-bg" aria-hidden="true">
						<div class="sc-bg-gradient"></div>
						<div class="sc-bg-factory">
							<img
								src="<?= site_url(); ?>assets/login/media/select_company_hero_illustration.svg"
								alt="" />
						</div>
					</div>
					<div class="sc-title-block">
						<h1 class="sc-title">Select Company</h1>
						<div class="sc-title-accent" aria-hidden="true"></div>
						<p class="sc-subtitle">Choose the company you want to access to continue</p>
					</div>
				</div>

				<div class="sc-company-grid">
					<?php
					$category_icons = [
						'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>',
						'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 16l4-4 4 4 5-6"/></svg>',
						'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12c2-4 6-6 10-6s8 2 10 6c-2 4-6 6-10 6s-8-2-10-6z"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>',
						'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 18l6-6-6-6"/><path d="M8 6l-6 6 6 6"/></svg>',
					];

					foreach ($companies as $index => $company):
						$company_logo = site_url() . "assets/image_used/logo_login.png";
						if ($company->company_logo):
							$company_logo_url = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $company->company_logo;
							if (file_exists($company_logo_url)):
								$company_logo = site_url() . $company_logo_url;
							endif;
						endif;

						$role_label = 'Operations';
						$role_category = 'Business Operations';
						if ((int) $company->user_role === 2) {
							$role_label = 'Company Administrator';
							$role_category = 'Enterprise Operations';
						} elseif ((int) $company->user_role === 7) {
							$role_label = 'IT Administrator';
							$role_category = 'Business Operations';
						}

						$icon = $category_icons[$index % count($category_icons)];
					?>
						<div class="company-div" onclick="window.location.href = '<?= site_url(); ?>admin/user/outlook/OutlookLoginController/selectCompanyStore/<?= $company->company_id; ?>/<?= $company->user_id; ?>'">
							<div class="sc-company-card">
								<div class="sc-company-logo-wrap">
									<img src="<?= $company_logo; ?>" alt="" />
								</div>
								<div class="sc-company-info">
									<p class="sc-company-name"><?= $company->company_name; ?></p>
									<p class="sc-company-role"><?= $role_label; ?></p>
									<p class="sc-company-category">
										<?= $icon; ?>
										<span><?= $role_category; ?></span>
									</p>
								</div>
								<span class="sc-company-action" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
										<path d="M9 18l6-6-6-6"/>
									</svg>
								</span>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</main>

		<footer class="sc-footer">
			<div class="sc-footer-inner">
				<div class="sc-footer-left">
					<span class="sc-footer-shield" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
							<path d="M12 3l7 4v5c0 4.418-3.134 8.084-7 9-3.866-.916-7-4.582-7-9V7l7-4z"/>
							<path d="M9 12l2 2 4-4"/>
						</svg>
					</span>
					<span>Secure &bull; Reliable &bull; Enterprise Ready</span>
				</div>
				<div class="sc-footer-center">Copyright &copy; <?= date('Y'); ?> All Right Reserved</div>
				<div class="sc-footer-right">Designed &amp; Developed by NRV DesignX Pvt Ltd</div>
			</div>
		</footer>
	</div>
</body>
</html>
