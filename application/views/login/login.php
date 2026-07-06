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
		:root {
			--login-navy: #051937;
			--login-navy-deep: #04122c;
			--login-accent: #3b82f6;
			--login-link: #2563eb;
			--login-orange: #f97316;
			--login-text: #111827;
			--login-muted: #4b5563;
			--login-border: #d1d5db;
			--login-input-bg: #ffffff;
			--login-divider: #e5e7eb;
		}

		html,
		body.login-page-body {
			font-family: 'Inter', 'Poppins', system-ui, -apple-system, sans-serif;
			margin: 0;
			padding: 0;
			min-height: 100%;
			overflow-x: hidden;
			background: #ffffff;
		}

		@media (min-width: 768px) {
			html {
				height: 100%;
			}

			html,
			body.login-page-body {
				position: fixed;
				inset: 0;
				width: 100%;
				height: 100dvh;
				max-height: 100dvh;
				overflow: hidden;
				overscroll-behavior: none;
			}

			body.login-page-body {
				display: flex;
				flex-direction: column;
			}

			body.login-page-body .login-page-grid {
				flex: 1 1 auto;
				min-height: 0;
			}
		}

		.login-page-grid {
			display: flex;
			flex-direction: column;
			min-height: 100vh;
			min-height: 100dvh;
			width: 100%;
		}

		@media (min-width: 768px) {
			.login-page-grid {
				display: grid;
				grid-template-columns: 1fr 1fr;
				width: 100%;
				height: 100%;
				min-height: 100dvh;
				overflow: hidden;
				align-items: stretch;
			}

			.login-brand-panel,
			.login-form-panel {
				min-height: 100%;
				height: 100%;
			}
		}

		/* Left branding panel */
		.login-brand-panel {
			display: flex;
			background: var(--login-navy);
			color: #ffffff;
			padding: 1.5rem 1.25rem 1.25rem;
			flex-direction: column;
			justify-content: flex-start;
			position: relative;
			overflow: hidden;
			flex-shrink: 0;
			box-sizing: border-box;
			isolation: isolate;
		}

		.login-brand-panel > * {
			position: relative;
			z-index: 1;
		}

		@media (min-width: 768px) {
			.login-brand-panel::before {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 6.5rem;
				height: min(42vh, 300px);
				background-image: url('<?= site_url(); ?>assets/login/media/login_factory_illustration.svg');
				background-repeat: no-repeat;
				background-position: bottom center;
				background-size: 92% auto;
				pointer-events: none;
				z-index: 0;
			}
		}

		@media (min-width: 768px) {
			.login-brand-panel {
				padding: 2.25rem 2.75rem 2rem;
				justify-content: flex-start;
				height: 100%;
				min-height: 0;
				max-height: 100dvh;
			}

			.login-brand-content {
				flex: 1 1 auto;
				justify-content: flex-start;
				margin-top: 7rem;
				padding: 0 0 1rem;
			}

			.login-stats-bar {
				margin-top: auto;
			}
		}

		.login-brand-logo {
			flex-shrink: 0;
			margin: 0;
		}

		.login-brand-logo img {
			height: 58px;
			width: auto;
			max-width: 240px;
			display: block;
		}

		.login-brand-content {
			flex: 1 1 auto;
			display: flex;
			flex-direction: column;
			justify-content: flex-start;
			margin-top: 2.5rem;
			padding: 0 0 1rem;
			min-height: 0;
			overflow: hidden;
		}

		.login-brand-headline {
			font-size: clamp(1.75rem, 2.6vw, 2.65rem);
			font-weight: 700;
			line-height: 1.18;
			margin: 0 0 1rem;
			color: #ffffff;
			max-width: 430px;
			flex-shrink: 0;
			letter-spacing: -0.02em;
		}

		.login-brand-headline .accent {
			color: var(--login-accent);
			display: block;
			margin-top: 0.125rem;
		}

		.login-brand-accent-line {
			width: 56px;
			height: 4px;
			background: var(--login-orange);
			border-radius: 2px;
			margin-bottom: 1.75rem;
			flex-shrink: 0;
		}

		.login-stats-bar {
			display: flex;
			align-items: stretch;
			background: rgba(12, 42, 82, 0.72);
			border: 1px solid rgba(255, 255, 255, 0.1);
			border-radius: 16px;
			padding: 1rem 0.5rem;
			flex-shrink: 0;
		}

		.login-stat-item {
			flex: 1;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 0.625rem;
			padding: 0.25rem 0.875rem;
			position: relative;
			min-width: 0;
		}

		.login-stat-item:not(:last-child)::after {
			content: "";
			position: absolute;
			top: 50%;
			right: 0;
			transform: translateY(-50%);
			width: 1px;
			height: 70%;
			background: rgba(255, 255, 255, 0.12);
		}

		.login-stat-icon-wrap {
			flex-shrink: 0;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		.login-stat-icon {
			width: 30px;
			height: 30px;
			display: block;
		}

		.login-stat-icon--factory {
			color: #3b82f6;
		}

		.login-stat-icon--shield {
			color: #3b82f6;
		}

		.login-stat-icon--users {
			color: #3b82f6;
		}

		.login-stat-text {
			min-width: 0;
			text-align: left;
		}

		.login-stat-value {
			font-size: 1.25rem;
			font-weight: 700;
			color: #ffffff;
			line-height: 1.15;
			margin: 0;
			white-space: nowrap;
		}

		.login-stat-label {
			font-size: 0.6875rem;
			font-weight: 400;
			color: rgba(191, 219, 254, 0.72);
			margin: 0.2rem 0 0;
			line-height: 1.25;
			white-space: nowrap;
		}

		/* Right form panel */
		.login-form-panel {
			background: #ffffff;
			flex: 1;
			display: flex;
			align-items: flex-start;
			justify-content: center;
			padding: 1.25rem 1.25rem 2rem;
			box-sizing: border-box;
		}

		.login-form-inner {
			width: 100%;
			max-width: 400px;
			margin: 0;
			padding: 0.5rem 0;
			flex-shrink: 0;
		}

		@media (min-width: 768px) {
			.login-form-panel {
				height: 100%;
				min-height: 0;
				max-height: 100dvh;
				padding: 2rem 2.5rem;
				flex-direction: column;
				justify-content: center;
				align-items: center;
				overflow: hidden;
			}

			.login-form-inner {
				margin: 0;
				max-height: none;
				overflow: visible;
			}
		}

		@supports not (zoom: 1) {
			@media (min-width: 768px) {
				.login-form-inner {
					transform: scale(min(1, calc(100dvh / 46rem)));
					transform-origin: center center;
				}
			}

			@media (min-width: 768px) and (max-height: 920px) {
				.login-form-inner {
					transform: scale(min(1, calc(100dvh / 42rem)));
				}
			}
		}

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
			transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
		}

		.login-input-wrap input::placeholder {
			color: #9ca3af;
		}

		.login-input-wrap input:focus {
			outline: none;
			border-color: #3b82f6;
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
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

		.login-toggle-password {
			position: absolute;
			top: 50%;
			right: 14px;
			transform: translateY(-50%);
			width: 20px;
			height: 20px;
			cursor: pointer;
			opacity: 0.5;
		}

		.login-toggle-password:hover {
			opacity: 0.8;
		}

		.login-options-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin: 0.25rem 0 1.25rem;
		}

		.login-remember-wrap {
			display: flex;
			align-items: center;
			gap: 0.5rem;
			cursor: pointer;
		}

		.login-remember-wrap .checkbox-custom {
			border-color: #cbd5e1 !important;
			background-color: #ffffff;
			border-radius: 4px !important;
		}

		.login-remember-text {
			font-size: 0.875rem;
			color: var(--login-muted);
		}

		.login-forgot-link {
			font-size: 0.875rem;
			color: var(--login-link);
			text-decoration: none;
			font-weight: 500;
		}

		.login-forgot-link:hover {
			color: #1d4ed8;
			text-decoration: underline;
		}

		.login-submit-btn {
			width: 100%;
			height: 46px;
			background: var(--login-navy);
			color: #ffffff;
			border: none;
			border-radius: 10px;
			font-size: 1rem;
			font-weight: 600;
			cursor: pointer;
			transition: background 0.2s ease;
		}

		.login-submit-btn:hover {
			background: #042a5c;
		}

		.login-or-divider {
			display: flex;
			align-items: center;
			width: 100%;
			gap: 0.875rem;
			margin: 1.25rem 0;
		}

		.login-divider-line {
			flex: 1 1 0;
			height: 1px;
			min-width: 0;
			background-color: var(--login-divider);
			display: block;
		}

		.login-or-divider-text {
			flex: 0 0 auto;
			color: #6b7280;
			font-size: 0.8125rem;
			white-space: nowrap;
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

		.login-social-btn {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 0.5rem;
			width: 100%;
			height: 44px;
			background: #ffffff;
			border: 1px solid var(--login-border) !important;
			border-radius: 10px;
			color: var(--login-text) !important;
			font-size: 0.875rem;
			font-weight: 500;
			text-decoration: none;
			text-transform: none !important;
			letter-spacing: normal !important;
			transition: border-color 0.2s ease, background 0.2s ease;
			box-sizing: border-box;
		}

		.login-social-btn:hover {
			border-color: #cbd5e1 !important;
			background: #f8fafc;
			color: var(--login-text) !important;
		}

		.login-social-btn img {
			width: 18px;
			height: 18px;
			flex-shrink: 0;
		}

		.login-footer-stack {
			display: flex;
			flex-direction: column;
			align-items: center;
			width: 100%;
			margin-top: 1.25rem;
			text-align: center;
		}

		.login-footer-signup {
			margin: 0;
			font-size: 0.875rem;
			color: var(--login-muted);
		}

		.login-footer-signup a {
			color: var(--login-link);
			font-weight: 600;
			text-decoration: underline;
			text-decoration-color: rgba(37, 99, 235, 0.35);
		}

		.login-footer-signup a:hover {
			text-decoration: underline;
		}

		.login-footer-divider {
			width: 100%;
			height: 1px;
			background-color: var(--login-divider);
			border: none;
			margin: 1rem 0 0.875rem;
			display: block;
		}

		.login-footer-legal {
			margin: 0.75rem 0 0;
			font-size: 0.75rem;
			color: var(--login-muted);
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 0.35rem;
			flex-wrap: wrap;
		}

		.login-footer-legal a {
			color: var(--login-link);
			font-weight: 500;
			text-decoration: underline;
			text-decoration-color: rgba(37, 99, 235, 0.35);
		}

		.login-footer-legal a:hover {
			text-decoration: underline;
		}

		.login-shield-icon {
			width: 14px;
			height: 14px;
			color: var(--login-link);
			flex-shrink: 0;
		}

		#email-error-container label.error,
		#password-error-container label.error,
		#email-error-container div.error,
		#password-error-container div.error {
			color: #dc2626 !important;
			font-size: 0.8125rem;
			margin-top: 0.35rem;
			display: block;
		}

		/* Desktop density: match mockup at 100% browser zoom */
		@media (min-width: 768px) {
			html {
				font-size: 112.5%;
			}

			.login-brand-panel {
				padding: 2rem 2.75rem 1.75rem;
			}

			.login-brand-logo img {
				height: 64px;
				max-width: 280px;
			}

			.login-brand-content {
				margin-top: 7rem;
				padding: 0 0 1rem;
			}

			.login-brand-headline {
				font-size: 2.35rem;
				max-width: 520px;
				margin-bottom: 0.875rem;
			}

			.login-brand-accent-line {
				width: 64px;
				height: 4px;
				margin-bottom: 1.25rem;
			}

			.login-brand-panel::before {
				bottom: 6.5rem;
				height: min(36vh, 240px);
				background-size: 94% auto;
			}

			.login-stats-bar {
				padding: 0.875rem 0.5rem;
				border-radius: 16px;
			}

			.login-stat-icon {
				width: 32px;
				height: 32px;
			}

			.login-stat-value {
				font-size: 1.125rem;
			}

			.login-stat-label {
				font-size: 0.625rem;
			}

			.login-form-panel {
				padding: 1.25rem 2rem;
			}

			.login-form-inner {
				max-width: 460px;
				padding: 0;
				zoom: min(1, calc(100dvh / 46rem));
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

			.login-options-row {
				margin-bottom: 0.875rem;
			}

			.login-input-wrap input {
				height: 46px;
				font-size: 0.875rem;
				border-radius: 10px;
				padding: 0 2.75rem;
			}

			.login-input-icon {
				width: 20px;
				height: 20px;
				left: 14px;
			}

			.login-toggle-password {
				width: 22px;
				height: 22px;
				right: 14px;
			}

			.login-remember-text,
			.login-forgot-link {
				font-size: 0.8125rem;
			}

			.login-submit-btn {
				height: 46px;
				font-size: 0.9375rem;
				border-radius: 10px;
			}

			.login-or-divider {
				margin: 0.875rem 0;
			}

			.login-or-divider-text {
				font-size: 0.75rem;
			}

			.login-social-btn {
				height: 44px;
				font-size: 0.8125rem;
				border-radius: 10px;
			}

			.login-social-btn img {
				width: 18px;
				height: 18px;
			}

			.login-footer-stack {
				margin-top: 0.875rem;
			}

			.login-footer-signup {
				font-size: 0.8125rem;
			}

			.login-footer-divider {
				margin: 0.75rem 0 0.625rem;
			}

			.login-footer-legal {
				font-size: 0.6875rem;
			}

			.login-shield-icon {
				width: 14px;
				height: 14px;
			}
		}

		@media (max-width: 767px) {
			.login-brand-panel {
				padding: 1.25rem 1rem 1rem;
			}

			.login-brand-logo img {
				height: 44px;
			}

			.login-brand-content {
				flex: none;
				margin-top: 1.25rem;
				padding: 0;
			}

			.login-brand-headline {
				font-size: 1.35rem;
				margin-bottom: 0.75rem;
			}

			.login-brand-accent-line {
				margin-bottom: 0;
			}

			.login-stats-bar {
				display: flex;
				margin-top: 1rem;
				padding: 0.875rem 0.25rem;
				border-radius: 12px;
			}

			.login-stat-item {
				padding: 0.2rem 0.35rem;
				gap: 0.35rem;
				justify-content: flex-start;
			}

			.login-stat-icon {
				width: 22px;
				height: 22px;
			}

			.login-stat-value {
				font-size: 0.9375rem;
			}

			.login-stat-label {
				font-size: 0.5625rem;
				white-space: normal;
				line-height: 1.2;
			}

			.login-form-panel {
				align-items: flex-start;
				padding: 1.25rem 1.25rem 2rem;
			}

			.login-welcome-title {
				font-size: 1.5rem;
			}

			.login-welcome-subtitle {
				margin-bottom: 1.125rem;
			}

			.login-two-col {
				grid-template-columns: 1fr;
				row-gap: 0.75rem;
			}

			.login-footer-legal {
				font-size: 0.6875rem;
			}
		}

		@media (min-width: 768px) and (max-width: 1024px) {
			.login-brand-panel {
				padding: 2rem 2rem 1.75rem;
			}

			.login-brand-logo img {
				height: 60px;
			}

			.login-brand-headline {
				font-size: 2rem;
			}

			.login-form-panel {
				padding: 2rem 2rem;
			}

			.login-stat-value {
				font-size: 1.25rem;
			}

			.login-stat-label {
				font-size: 0.75rem;
				white-space: normal;
			}

			.login-stat-item {
				padding: 0.25rem 0.5rem;
				gap: 0.5rem;
			}

			.login-stat-icon {
				width: 30px;
				height: 30px;
			}
		}

		@media (min-width: 768px) and (max-height: 920px) {
			html {
				font-size: 106.25%;
			}

			.login-form-inner {
				zoom: min(1, calc(100dvh / 42rem));
			}

			.login-brand-panel {
				padding: 1.5rem 2.25rem 1.375rem;
			}

			.login-brand-logo img {
				height: 56px;
			}

			.login-brand-headline {
				font-size: 2rem;
				margin-bottom: 0.625rem;
			}

			.login-brand-accent-line {
				margin-bottom: 0.875rem;
			}

			.login-brand-panel::before {
				bottom: 5.5rem;
				height: min(30vh, 190px);
			}

			.login-brand-content {
				margin-top: 4.5rem;
				padding: 0 0 0.5rem;
			}

			.login-stats-bar {
				padding: 0.75rem 0.375rem;
			}

			.login-stat-icon {
				width: 28px;
				height: 28px;
			}

			.login-stat-value {
				font-size: 1rem;
			}

			.login-stat-label {
				font-size: 0.5625rem;
			}

			.login-form-panel {
				padding: 1rem 1.75rem;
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

			.login-options-row {
				margin-bottom: 0.75rem;
			}

			.login-input-wrap input,
			.login-submit-btn {
				height: 42px;
				font-size: 0.8125rem;
			}

			.login-social-btn {
				height: 40px;
				font-size: 0.75rem;
			}

			.login-or-divider {
				margin: 0.75rem 0;
			}

			.login-footer-stack {
				margin-top: 0.75rem;
			}

			.login-footer-divider {
				margin: 0.625rem 0 0.5rem;
			}

			.login-footer-legal {
				font-size: 0.625rem;
			}
		}

		@media (min-width: 768px) and (max-height: 780px) {
			.login-brand-panel {
				padding: 1.75rem 2.25rem 1.5rem;
			}

			.login-brand-logo img {
				height: 58px;
			}

			.login-brand-content {
				margin-top: 3.5rem;
			}

			.login-brand-headline {
				font-size: 1.75rem;
				margin-bottom: 0.75rem;
			}

			.login-brand-accent-line {
				margin-bottom: 1.25rem;
			}

			.login-stats-bar {
				padding: 0.875rem 0.375rem;
			}

			.login-stat-item {
				padding: 0.25rem 0.5rem;
				gap: 0.5rem;
			}

			.login-stat-icon {
				width: 30px;
				height: 30px;
			}

			.login-stat-value {
				font-size: 1.25rem;
			}

			.login-stat-label {
				font-size: 0.75rem;
			}

			.login-welcome-title {
				font-size: 1.875rem;
			}

			.login-welcome-subtitle {
				margin-bottom: 1.25rem;
			}

			.login-field-group {
				margin-bottom: 0.875rem;
			}

			.login-input-wrap input,
			.login-submit-btn {
				height: 46px;
			}

			.login-social-btn {
				height: 44px;
			}

			.login-or-divider {
				margin: 1.125rem 0;
			}

			.login-footer-stack {
				margin-top: 1rem;
			}
		}
	</style>
</head>
<!-- end::Head -->

<body class="login-page-body">
	<div class="login-page-grid">
		<?php $this->load->view('login/partials/brand_panel'); ?>

		<!-- Right: Login form panel -->
		<div class="login-form-panel">
			<div class="login-form-inner">
				<h2 class="login-welcome-title">Welcome back</h2>
				<p class="login-welcome-subtitle">Sign in to your Df-OS workspace.</p>

				<div class="login-flash-wrap">
					<?php $this->load->view("layout/flash_messages"); ?>
				</div>

				<form class="m-login__form m-form" action="<?= site_url(); ?>admin/loginAction" method="post" id="loginForm" novalidate>
					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

					<div class="login-field-group">
						<label class="login-field-label" for="login-email">Work email</label>
						<div class="login-input-wrap">
							<input
								type="text"
								name="email"
								id="login-email"
								value="<?= $this->session->flashdata('email') ? htmlspecialchars($this->session->flashdata('email')) : ''; ?>"
								autocomplete="username"
								placeholder="Enter your work email"
								required />
							<img
								src="<?= site_url(); ?>assets/login/media/email.svg"
								alt=""
								class="login-input-icon" />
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
							<img
								src="<?= site_url(); ?>assets/login/media/password.svg"
								alt=""
								class="login-input-icon" />
							<img
								src="<?= site_url(); ?>assets/login/media/show_password.svg"
								alt="Show password"
								id="togglePassword"
								class="login-toggle-password" />
						</div>
						<div id="password-error-container"></div>
					</div>

					<div class="login-options-row">
						<label class="login-remember-wrap">
							<input type="checkbox" class="checkbox hidden" name="remember" />
							<span class="checkbox-custom w-[18px] h-[18px] border border-gray-300 rounded-[5px] transition duration-300"></span>
							<span class="login-remember-text">Remember me</span>
						</label>
						<a href="<?= site_url('forgot-password') ?>" class="login-forgot-link">Forgot password?</a>
					</div>

					<button type="submit" class="login-submit-btn">Sign in</button>
				</form>

				<div class="login-or-divider" aria-hidden="true">
					<span class="login-divider-line"></span>
					<span class="login-or-divider-text">or continue with</span>
					<span class="login-divider-line"></span>
				</div>

				<div class="login-two-col">
					<a href="<?= site_url() ?>signin/google" class="login-social-btn">
						<img src="<?= site_url(); ?>assets/login/media/google.svg" alt="" />
						<span>Google</span>
					</a>
					<a href="<?= site_url() ?>signin/outlook" class="login-social-btn">
						<img src="<?= site_url(); ?>assets/login/media/outlook.svg" alt="" />
						<span>Outlook</span>
					</a>
				</div>

				<div class="login-footer-stack">
					<p class="login-footer-signup">
						Don&rsquo;t have an account?
						<a href="<?= site_url(); ?>user/signup">Sign up</a>
					</p>
					<span class="login-footer-divider" aria-hidden="true"></span>
					<p class="login-footer-legal">
						<svg class="login-shield-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
							<path d="M12 3l7 4v5c0 4.418-3.134 8.084-7 9-3.866-.916-7-4.582-7-9V7l7-4z" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
						<span>By signing in, you agree to the <a href="https://www.dfos.ai/privacy-policy" target="_blank" rel="noopener noreferrer">Privacy policy</a></span>
					</p>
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
			if (type == "text") {
				$(this).attr('src', '<?= site_url(); ?>assets/login/media/hide_password.svg');
			} else {
				$(this).attr('src', '<?= site_url(); ?>assets/login/media/show_password.svg');
			}
		});
	});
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
