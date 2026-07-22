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

		/* Left branding panel — match reference mock */
		.login-brand-panel {
			--brand-inset: 2rem;
			display: flex;
			flex-direction: column;
			justify-content: flex-start;
			align-items: flex-start;
			background: var(--login-navy);
			color: #ffffff;
			padding: var(--brand-inset);
			padding-bottom: 1.5rem;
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

		.login-brand-panel--hero > .login-brand-illustration {
			position: absolute;
			z-index: 0;
		}

		.login-brand-illustration {
			display: none;
		}

		.login-stats-bar {
			display: none;
			align-items: stretch;
			width: 100%;
			background: var(--login-stats-bg);
			border: 1px solid rgba(96, 165, 250, 0.12);
			border-radius: 14px;
			padding: 1rem 0.875rem;
			flex-shrink: 0;
			margin-top: auto;
			box-sizing: border-box;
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

		.login-brand-logo {
			flex-shrink: 0;
			margin: 0;
			display: flex;
			align-items: center;
		}

		.login-brand-logo__img,
		.login-brand-logo img {
			display: block;
			object-fit: contain;
		}

		.login-brand-logo__img--default,
		.login-brand-logo img.login-brand-logo__img--default {
			height: 48px;
			width: auto;
			max-width: 220px;
		}

		.login-brand-hero {
			display: flex;
			flex-direction: column;
			align-items: flex-start;
			width: 100%;
			flex-shrink: 0;
			margin-top: 2.75rem;
			gap: 2.5rem;
		}

		.login-brand-content {
			display: flex;
			flex-direction: column;
			align-items: flex-start;
			margin: 0;
			padding: 0;
			flex-shrink: 0;
		}

		.login-brand-headline {
			font-size: clamp(1.75rem, 2.35vw, 2.5rem);
			font-weight: 700;
			line-height: 1.2;
			margin: 0;
			color: #ffffff;
			max-width: 14ch;
			letter-spacing: -0.025em;
		}

		.login-brand-headline .accent {
			color: var(--login-accent);
			display: inline-block;
			position: relative;
			padding-bottom: 0.55rem;
		}

		.login-brand-headline .accent::after {
			content: "";
			display: block;
			position: absolute;
			left: 0;
			bottom: 0;
			width: 3.25rem;
			height: 4px;
			background: var(--login-orange);
			border-radius: 2px;
		}

		.login-app-qr {
			display: flex;
			align-items: flex-start;
			justify-content: flex-start;
			gap: 1.75rem;
			margin: 0;
			padding: 0;
			width: auto;
			flex-shrink: 0;
		}

		.login-app-qr__card {
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 0;
			margin: 0;
			background: transparent;
			border: none;
			flex-shrink: 0;
			cursor: pointer;
			text-decoration: none;
			line-height: 0;
		}

		.login-app-qr__card:hover .login-app-qr__img {
			opacity: 0.92;
		}

		.login-app-qr__img {
			width: 128px;
			height: 128px;
			object-fit: contain;
			display: block;
			background: #ffffff;
			border-radius: 2px;
		}

		@media (max-width: 767px) {
			.login-app-qr {
				display: none !important;
			}
		}

		@media (min-width: 768px) {
			.login-brand-hero--with-qr {
				flex-direction: column;
				align-items: flex-start;
			}

			.login-brand-hero--with-qr .login-app-qr {
				align-self: flex-start;
				margin: 0;
			}
		}

		@media (min-width: 1025px) {
			.login-brand-panel {
				--brand-inset: 3.25rem;
				padding: var(--brand-inset);
				height: 100%;
				min-height: 0;
				max-height: 100dvh;
			}

			.login-brand-panel--hero {
				padding-bottom: 0;
			}

			.login-brand-panel--default {
				padding-bottom: 2.5rem;
			}

			.login-brand-illustration {
				display: block;
				width: 100%;
				margin: 0;
				padding: 0;
				background-image: url('<?= site_url(); ?>assets/login/media/dfos_login_brand_factory_skyline.svg');
				background-repeat: no-repeat;
				background-position: center bottom;
				background-size: 100% auto;
				pointer-events: none;
			}

			/* Hero: factory absolute near bottom, QR layout */
			.login-brand-panel--hero .login-brand-illustration {
				position: absolute;
				left: auto;
				right: 22px;
				bottom: 10px;
				width: 95%;
				height: min(28vh, 240px);
				min-height: 11rem;
				background-size: 100% auto;
				background-position: center bottom;
			}

			/* Default: factory above stats bar */
			.login-brand-panel--default .login-brand-illustration {
				position: relative;
				flex: 1 1 auto;
				min-height: 10rem;
				height: auto;
				margin-top: 2rem;
				margin-bottom: 1rem;
			}

			.login-brand-panel--default .login-stats-bar {
				display: flex;
			}

			.login-brand-logo__img--default,
			.login-brand-logo img.login-brand-logo__img--default {
				height: 56px;
				max-width: 260px;
			}

			.login-brand-hero {
				margin-top: 3.25rem;
				gap: 3.5rem;
				padding-bottom: 0;
			}

			.login-brand-headline {
				font-size: 2.5rem;
				line-height: 1.2;
				max-width: 14ch;
			}

			.login-brand-headline .accent {
				padding-bottom: 0.65rem;
			}

			.login-brand-headline .accent::after {
				width: 3.5rem;
				height: 4px;
			}

			.login-app-qr {
				gap: 2.25rem;
			}

			.login-app-qr__img {
				width: 148px;
				height: 148px;
			}

			.login-stat-icon-wrap,
			.login-stat-icon {
				width: 45px;
				height: 45px;
			}

			.login-stat-value {
				font-size: 1.25rem;
			}
		}

		/* Right form panel */
		.login-form-panel {
			background: #ffffff;
			flex: 1;
			display: flex;
			align-items: flex-start;
			justify-content: center;
			padding: 2rem 2.5rem;
			box-sizing: border-box;
		}

		.login-form-inner {
			width: 100%;
			max-width: 420px;
			margin: 0;
			padding: 0;
			flex-shrink: 0;
		}

		@media (min-width: 1025px) {
			.login-form-panel {
				height: 100%;
				min-height: 0;
				max-height: 100vh;
				max-height: 100dvh;
				flex-direction: column;
				justify-content: center;
				align-items: center;
				padding: 2rem 3rem;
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
				--brand-inset: 1.25rem;
				padding: 1.5rem 1.25rem 1.25rem;
			}

			.login-brand-logo__img--default,
			.login-brand-logo img.login-brand-logo__img--default {
				height: 44px;
			}

			.login-brand-hero {
				margin-top: 3rem;
				gap: 1.75rem;
			}

			.login-brand-headline {
				font-size: 1.5rem;
				max-width: 100%;
			}

			.login-brand-illustration,
			.login-stats-bar {
				display: none;
			}

			.login-form-panel {
				align-items: flex-start;
				padding: 1.5rem 1.25rem 2rem;
			}
		}

		@media (min-width: 768px) and (max-width: 1024px) {
			.login-brand-panel {
				--brand-inset: 2rem;
				padding: 2rem;
			}

			.login-brand-hero {
				margin-top: 2.5rem;
				gap: 2.25rem;
			}

			.login-app-qr {
				gap: 1.75rem;
			}

			.login-app-qr__img {
				width: 120px;
				height: 120px;
			}
		}

		@media (min-width: 1025px) and (max-height: 900px) {
			.login-brand-panel {
				--brand-inset: 2.75rem;
				padding: 2.75rem;
			}

			.login-brand-panel--hero {
				padding-bottom: 0;
			}

			.login-brand-panel--default {
				padding-bottom: 2rem;
			}

			.login-brand-panel--hero .login-brand-illustration {
				height: min(24vh, 200px);
				min-height: 9rem;
			}

			.login-brand-panel--default .login-brand-illustration {
				min-height: 8rem;
			}

			.login-brand-hero {
				margin-top: 2.5rem;
				gap: 2.75rem;
			}

			.login-brand-headline {
				font-size: 2.25rem;
			}

			.login-app-qr {
				gap: 1.75rem;
			}

			.login-app-qr__img {
				width: 132px;
				height: 132px;
			}
		}

		@media (min-width: 1025px) and (max-height: 760px) {
			.login-brand-panel {
				--brand-inset: 2.25rem;
				padding: 2.25rem;
			}

			.login-brand-panel--hero {
				padding-bottom: 0;
			}

			.login-brand-panel--default {
				padding-bottom: 1.5rem;
			}

			.login-brand-hero {
				margin-top: 3rem;
				gap: 2rem;
			}

			.login-brand-headline {
				font-size: 2rem;
			}

			.login-brand-panel--hero .login-brand-illustration {
				height: min(20vh, 170px);
				min-height: 13.5rem;
			}

			.login-brand-panel--default .login-brand-illustration {
				min-height: 6rem;
			}

			.login-app-qr {
				gap: 1.5rem;
			}

			.login-app-qr__img {
				width: 140px;
				height: 140px;
			}
		}
