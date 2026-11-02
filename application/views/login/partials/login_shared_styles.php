		:root {
			--login-navy: #051139;
			--login-navy-deep: #04122c;
			--login-accent: #3b82f6;
			--login-link: #2563eb;
			--login-orange: #f97316;
			--login-text: #111827;
			--login-muted: #6b7280;
			--login-border: #d1d5db;
			--login-input-bg: #ffffff;
			--login-divider: #e5e7eb;
			--login-radius: 8px;
			--login-stats-bg: #0a1a4a;
			--login-stat-factory: #60a5fa;
			--login-stat-shield: #2dd4bf;
			--login-stat-users: #9b8afb;
		}

		html,
		body.login-page-body {
			font-family: 'Inter', 'Segoe UI', 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
			margin: 0;
			padding: 0;
			min-height: 100%;
			overflow-x: hidden;
			background: #ffffff;
			-webkit-font-smoothing: antialiased;
			-moz-osx-font-smoothing: grayscale;
			font-synthesis: none;
			text-rendering: optimizeLegibility;
			-webkit-text-size-adjust: 100%;
			text-size-adjust: 100%;
		}

		@media (min-width: 1025px) {
			html {
				height: 100%;
				scrollbar-gutter: stable;
			}

			html,
			body.login-page-body {
				height: 100%;
				min-height: 100vh;
				min-height: 100dvh;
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
				height: 100vh;
				height: 100dvh;
				max-height: 100vh;
				max-height: 100dvh;
			}
		}

		.login-page-grid {
			display: flex;
			flex-direction: column;
			min-height: 100vh;
			min-height: 100dvh;
			width: 100%;
		}

		@media (min-width: 1025px) {
			.login-page-grid {
				display: grid;
				grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
				width: 100%;
				height: 100vh;
				height: 100dvh;
				max-height: 100vh;
				max-height: 100dvh;
				overflow: hidden;
				align-items: stretch;
			}

			.login-brand-panel,
			.login-form-panel {
				min-width: 0;
				min-height: 0;
				height: 100%;
				max-height: 100vh;
				max-height: 100dvh;
				overflow-x: hidden;
				overflow-y: auto;
				-webkit-overflow-scrolling: touch;
			}
		}

		/* Left branding panel */
		.login-brand-panel {
			display: flex;
			background: var(--login-navy);
			color: #ffffff;
			padding: 2rem 2rem 1.75rem;
			flex-direction: column;
			justify-content: flex-start;
			position: relative;
			overflow-x: hidden;
			overflow-y: auto;
			flex-shrink: 0;
			box-sizing: border-box;
			isolation: isolate;
		}

		.login-brand-panel > * {
			position: relative;
			z-index: 1;
		}

		.login-brand-illustration {
			display: none;
		}

		.login-brand-logo {
			flex-shrink: 0;
			margin: 0;
			min-height: 50px;
			display: flex;
			align-items: center;
		}

		.login-brand-logo--combo {
			display: flex;
			align-items: center;
			gap: 0.875rem;
		}

		.login-brand-logo__divider {
			display: inline-block;
			width: 1px;
			height: 32px;
			background: rgba(255, 255, 255, 0.45);
			flex-shrink: 0;
		}

		.login-brand-logo__img {
			width: auto;
			display: block;
			object-fit: contain;
		}

		/* Hero asset cropped; same height as Df-OS so both look equal */
		.login-brand-logo__img--hero {
			height: 50px;
			width: auto;
			max-width: none;
		}

		.login-brand-logo__img--dfos {
			height: 50px;
			width: 50px;
			max-width: 50px;
		}

		.login-brand-logo__img--default {
			height: 50px;
			width: auto;
			max-width: 230px;
		}

		.login-brand-logo img {
			display: block;
			object-fit: contain;
		}

		.login-brand-logo img.login-brand-logo__img--hero {
			height: 50px;
			width: auto;
			max-width: none;
		}

		.login-brand-logo img.login-brand-logo__img--dfos {
			height: 50px;
			width: 50px;
			max-width: 50px;
		}

		.login-brand-logo img.login-brand-logo__img--default {
			height: 50px;
			width: auto;
			max-width: 230px;
		}

		.login-brand-content {
			flex: 0 0 auto;
			display: flex;
			flex-direction: column;
			justify-content: flex-start;
			margin-top: 1.5rem;
			padding: 0;
			min-height: 0;
			flex-shrink: 0;
		}

		.login-brand-hero {
			display: flex;
			flex-direction: column;
			align-items: flex-start;
			gap: 1.25rem;
			margin-top: 1.5rem;
			flex-shrink: 0;
			width: 100%;
		}

		.login-brand-hero .login-brand-content {
			margin-top: 0;
		}

		.login-brand-headline {
			font-size: clamp(1.625rem, 2.2vw, 2.625rem);
			font-weight: 700;
			line-height: 1.22;
			margin: 0 0 0.75rem;
			color: #ffffff;
			max-width: 400px;
			flex-shrink: 0;
			letter-spacing: -0.02em;
		}

		.login-brand-headline .accent {
			color: var(--login-accent);
		}

		.login-brand-accent-line {
			width: 56px;
			height: 4px;
			background: var(--login-orange);
			border-radius: 2px;
			margin: 0;
			flex-shrink: 0;
		}

		.login-app-qr {
			display: flex;
			align-items: center;
			justify-content: flex-start;
			gap: 0.75rem;
			margin: 0;
			padding: 0;
			background: transparent;
			border: none;
			border-radius: 0;
			width: fit-content;
			max-width: 100%;
			flex-shrink: 0;
			box-sizing: border-box;
			opacity: 1;
		}

		.login-app-qr__card {
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 0;
			background: transparent;
			border: none;
			border-radius: 0;
			box-shadow: none;
			flex-shrink: 0;
		}

		.login-app-qr__img {
			width: 72px;
			height: 72px;
			object-fit: contain;
			display: block;
			border-radius: 0;
			background: transparent;
			opacity: 1;
		}

		/* Hide QR codes on mobile */
		@media (max-width: 767px) {
			.login-app-qr {
				display: none !important;
			}
		}

		/* Tablet + Desktop: QR on right of headline */
		@media (min-width: 768px) {
			.login-brand-hero--with-qr {
				flex-direction: row;
				align-items: flex-start;
				justify-content: space-between;
				gap: 1.25rem;
			}

			.login-brand-hero--with-qr .login-brand-content {
				flex: 1 1 auto;
				min-width: 0;
			}

			/* @Nilesh@22072026 - keep headline size same as non-hero (do not shrink for QR) */
			.login-brand-hero--with-qr .login-brand-headline {
				max-width: 400px;
			}

			.login-brand-hero--with-qr .login-app-qr {
				margin: 0;
				margin-left: auto;
				align-self: flex-start;
			}
		}

		.login-stats-bar {
			display: flex;
			align-items: stretch;
			background: var(--login-stats-bg);
			border: 1px solid rgba(96, 165, 250, 0.12);
			border-radius: 14px;
			padding: 1rem 0.875rem;
			flex-shrink: 0;
			margin-top: auto;
		}

		.login-stat-item {
			flex: 1;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 0.75rem;
			padding: 0.25rem 0.625rem;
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
			height: 68%;
			background: rgba(255, 255, 255, 0.12);
		}

		.login-stat-icon-wrap {
			flex-shrink: 0;
			display: flex;
			align-items: center;
			justify-content: center;
			width: 28px;
			height: 28px;
		}

		.login-stat-icon {
			width: 45px;
			height: 45px;
			display: block;
			flex-shrink: 0;
		}

		.login-stat-icon--factory {
			color: var(--login-stat-factory);
		}

		.login-stat-icon--shield {
			color: var(--login-stat-shield);
		}

		.login-stat-icon--users {
			color: var(--login-stat-users);
		}

		.login-stat-text {
			min-width: 0;
			text-align: left;
		}

		.login-stat-value {
			font-size: 1.125rem;
			font-weight: 700;
			color: #ffffff;
			line-height: 1.2;
			margin: 0;
			white-space: nowrap;
		}

		.login-stat-label {
			font-size: 0.6875rem;
			font-weight: 400;
			color: rgba(191, 219, 254, 0.75);
			margin: 0.125rem 0 0;
			line-height: 1.3;
			white-space: nowrap;
		}

		@media (min-width: 1025px) {
			.login-brand-illustration {
				display: block;
				flex: 1 1 auto;
				min-height: 7rem;
				margin: 1.5rem 0 1rem;
				background-image: url('<?= site_url(); ?>assets/login/media/dfos_login_brand_factory_skyline.svg');
				background-repeat: no-repeat;
				background-position: center center;
				background-size: contain;
				pointer-events: none;
			}

			.login-brand-panel {
				padding: 3rem 3rem 2.5rem;
				justify-content: flex-start;
				height: 100%;
				min-height: 0;
				max-height: 100dvh;
			}

			.login-brand-logo img {
				height: 50px;
				max-width: 280px;
			}

			.login-brand-logo img.login-brand-logo__img--hero {
				height: 50px;
				width: auto;
				max-width: none;
			}

			.login-brand-logo img.login-brand-logo__img--dfos {
				height: 50px;
				width: 50px;
			}

			.login-brand-logo img.login-brand-logo__img--default {
				height: 50px;
				max-width: 230px;
			}

			.login-brand-logo__divider {
				height: 32px;
			}

			.login-brand-content {
				margin-top: 3.5rem;
			}

			.login-brand-hero {
				margin-top: 3.5rem;
			}

			.login-brand-hero .login-brand-content {
				margin-top: 0;
			}

			.login-brand-hero--with-qr .login-brand-headline {
				max-width: 440px;
			}

			.login-brand-headline {
				font-size: 2.625rem;
				max-width: 440px;
				margin-bottom: 0.875rem;
			}

			.login-brand-accent-line {
				width: 64px;
			}

			.login-app-qr {
				padding: 0;
				gap: 1.25rem;
				border-radius: 0;
				background: transparent;
				border: none;
			}

			.login-app-qr__card {
				padding: 0;
				border-radius: 0;
				background: transparent;
				border: none;
				box-shadow: none;
			}

			.login-app-qr__img {
				width: 120px;
				height: 120px;
				background: transparent;
			}

			.login-stats-bar {
				margin-top: 0;
				padding: 1.125rem 1rem;
				border-radius: 14px;
			}

			.login-stat-icon-wrap,
			.login-stat-icon {
				width: 45px;
				height: 45px;
			}

			.login-stat-value {
				font-size: 1.25rem;
			}

			.login-stat-label {
				font-size: 0.6875rem;
			}
		}

		/* Right form panel */
		.login-form-panel {
			background: #ffffff;
			flex: 1;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: flex-start;
			padding: 2rem 2.5rem;
			box-sizing: border-box;
		}

		/* @kiran@20082026 - Spacer trick: centers the form on tall screens and still
		   allows scrolling to the top on short screens (justify-content:center + overflow
		   leaves the form stuck at the top in Chrome). */
		.login-form-panel::before,
		.login-form-panel::after {
			content: "";
			flex: 1 1 0;
			min-height: 0;
			width: 100%;
			pointer-events: none;
		}

		.login-form-inner {
			width: 100%;
			max-width: 420px;
			margin: 0;
			padding: 0;
			flex: 0 0 auto;
		}

		@media (min-width: 1025px) {
			.login-form-panel {
				height: 100%;
				min-height: 0;
				max-height: 100vh;
				max-height: 100dvh;
				flex-direction: column;
				justify-content: flex-start;
				align-items: center;
				padding: 2rem 3rem;
				overflow-y: auto;
			}

			.login-form-inner {
				margin: 0;
				max-height: none;
				overflow: visible;
				width: 100%;
			}
		}

		@media (max-width: 1024px) {
			.login-brand-panel {
				padding: 1.5rem 1.25rem 1.25rem;
			}

			.login-brand-logo img {
				height: 50px;
			}

			.login-brand-logo img.login-brand-logo__img--hero {
				height: 50px;
				width: auto;
				max-width: none;
			}

			.login-brand-logo img.login-brand-logo__img--dfos {
				height: 50px;
				width: 50px;
			}

			.login-brand-logo img.login-brand-logo__img--default {
				height: 50px;
			}

			.login-brand-content {
				margin-top: 1.5rem;
			}

			.login-brand-headline {
				font-size: 1.5rem;
				margin-bottom: 0.625rem;
				max-width: 100%;
			}

			.login-brand-accent-line {
				width: 48px;
			}

			.login-brand-illustration {
				display: none;
			}

			.login-stats-bar {
				display: none;
			}

			.login-form-panel {
				align-items: center;
				padding: 1.5rem 1.25rem 2rem;
			}
		}

		/* iPad / tablet: QR on right of headline */
		@media (min-width: 768px) and (max-width: 1024px) {
			.login-brand-hero {
				margin-top: 1rem;
			}

			.login-brand-hero .login-brand-content {
				margin-top: 0;
			}

			.login-brand-hero--with-qr .login-app-qr {
				padding: 0;
				gap: 0.625rem;
				background: transparent;
				border: none;
			}

			.login-brand-hero--with-qr .login-app-qr__img {
				width: 72px;
				height: 72px;
				background: transparent;
			}
		}
		@media (min-width: 1025px) and (max-height: 900px) {
			.login-brand-panel {
				padding: 2.25rem 2.5rem 2rem;
			}

			.login-brand-illustration {
				min-height: 5rem;
				margin: 1rem 0 0.75rem;
			}

			.login-brand-logo img {
				height: 50px;
			}

			.login-brand-logo img.login-brand-logo__img--hero {
				height: 50px;
				width: auto;
				max-width: none;
			}

			.login-brand-logo img.login-brand-logo__img--dfos {
				height: 50px;
				width: 50px;
			}

			.login-brand-logo img.login-brand-logo__img--default {
				height: 50px;
			}

			.login-brand-content {
				margin-top: 4.5rem;
			}

			.login-brand-headline {
				font-size: 2.25rem;
				margin-bottom: 0.75rem;
			}

			.login-stats-bar {
				padding: 1rem 0.75rem;
			}

			.login-stat-icon-wrap,
			.login-stat-icon {
				width: 45px;
				height: 45px;
			}

			.login-stat-value {
				font-size: 1.125rem;
			}

			.login-stat-label {
				font-size: 0.625rem;
			}
		}

		@media (min-width: 1025px) and (max-height: 760px) {
			.login-brand-content {
				margin-top: 3.5rem;
			}

			.login-brand-headline {
				font-size: 2rem;
			}

			.login-brand-illustration {
				min-height: 4rem;
				margin: 0.75rem 0 0.5rem;
			}

			/* Hero short-height: only skyline + QR sizes (logo/heading stay shared) */
			.login-brand-panel--hero .login-brand-illustration {
				height: min(20vh, 170px);
				min-height: 8rem;
				margin: 0;
			}

			.login-brand-panel--hero .login-app-qr__img {
				width: 120px;
				height: 120px;
			}
		}

		/*
		 * @Nilesh@22072026
		 * Logo + heading size/spacing: shared (non-hero values) for both URLs
		 * Hero-only: QR layout + absolute skyline
		 */
		.login-brand-panel--hero > .login-brand-illustration {
			position: absolute;
			z-index: 0;
		}

		.login-brand-panel--hero .login-app-qr__card {
			cursor: pointer;
			text-decoration: none;
			line-height: 0;
		}

		.login-brand-panel--hero .login-app-qr__card:hover .login-app-qr__img {
			opacity: 0.92;
		}

		@media (min-width: 768px) {
			/* Hero: QR under headline; headline size comes from shared .login-brand-headline */
			.login-brand-panel--hero .login-brand-hero--with-qr {
				flex-direction: column;
				align-items: flex-start;
				justify-content: flex-start;
			}

			.login-brand-panel--hero .login-brand-hero--with-qr .login-app-qr {
				margin-left: 0;
				margin-top: 1.25rem;
				align-self: flex-start;
			}
		}

		@media (min-width: 1025px) {
			.login-brand-panel--hero {
				padding-bottom: 0;
			}

			.login-brand-panel--hero .login-brand-illustration {
				position: absolute;
				left: auto;
				right: 22px;
				bottom: 10px;
				display: block;
				flex: none;
				width: 95%;
				height: min(28vh, 240px);
				min-height: 11rem;
				margin: 0;
				background-image: url('<?= site_url(); ?>assets/login/media/dfos_login_brand_factory_skyline.svg');
				background-repeat: no-repeat;
				background-size: 100% auto;
				background-position: center bottom;
				pointer-events: none;
			}

			/* Match non-hero logo exactly; headline uses shared rules */
			.login-brand-panel--hero .login-brand-logo img.login-brand-logo__img--default,
			.login-brand-panel--hero .login-brand-logo__img--default {
				height: 50px !important;
				max-width: 230px !important;
			}

			.login-brand-panel--hero .login-brand-hero {
				margin-top: 3.5rem;
			}

			.login-brand-panel--hero .login-app-qr {
				gap: 1.25rem;
			}

			.login-brand-panel--hero .login-app-qr__img {
				width: 120px;
				height: 120px;
				background: #ffffff;
				border-radius: 2px;
			}
		}

		@media (min-width: 1025px) and (max-height: 900px) {
			.login-brand-panel--hero .login-brand-illustration {
				height: min(24vh, 200px);
				min-height: 9rem;
			}

			.login-brand-panel--hero .login-brand-hero {
				margin-top: 3.5rem;
			}

			.login-brand-panel--hero .login-app-qr__img {
				width: 120px;
				height: 120px;
			}
		}

