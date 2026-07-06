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

		.login-stat-icon--factory,
		.login-stat-icon--shield,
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
		}
