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

		@media (min-width: 768px) {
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

		@media (min-width: 768px) {
			.login-page-grid {
				display: grid;
				grid-template-columns: 1fr 1fr;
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
		}

		.login-brand-logo img {
			height: 48px;
			width: auto;
			max-width: 200px;
			display: block;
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

		@media (min-width: 768px) {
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
				height: 56px;
				max-width: 230px;
			}

			.login-brand-content {
				margin-top: 6.5rem;
			}

			.login-brand-headline {
				font-size: 2.625rem;
				max-width: 440px;
				margin-bottom: 0.875rem;
			}

			.login-brand-accent-line {
				width: 64px;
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

		@media (min-width: 768px) {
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

		@media (max-width: 767px) {
			.login-brand-panel {
				padding: 1.5rem 1.25rem 1.25rem;
			}

			.login-brand-logo img {
				height: 44px;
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

			.login-stats-bar {
				margin-top: 1.25rem;
				padding: 0.875rem 0.625rem;
				border-radius: 12px;
			}

			.login-stat-item {
				padding: 0.2rem 0.35rem;
				gap: 0.5rem;
				justify-content: flex-start;
			}

			.login-stat-icon-wrap,
			.login-stat-icon {
				width: 45px;
				height: 45px;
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
				padding: 1.5rem 1.25rem 2rem;
			}
		}

		@media (min-width: 768px) and (max-width: 1024px) {
			.login-brand-panel {
				padding: 2.5rem 2.5rem 2rem;
			}

			.login-brand-logo img {
				height: 52px;
			}

			.login-brand-content {
				margin-top: 5.5rem;
			}

			.login-brand-headline {
				font-size: 2.375rem;
			}

			.login-stat-label {
				font-size: 0.625rem;
				white-space: normal;
			}
		}

		@media (min-width: 768px) and (max-height: 900px) {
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

		@media (min-width: 768px) and (max-height: 760px) {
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
		}
