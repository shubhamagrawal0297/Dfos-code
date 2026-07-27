		/* Shared form panel styles — match Df-OS login mockup */
		.login-welcome-title,
		.login-welcome-subtitle,
		.login-field-label,
		.login-input-wrap input,
		.login-field-input,
		.login-submit-btn,
		.login-outline-btn,
		.login-social-btn,
		.login-remember-text,
		.login-forgot-link,
		.login-footer-signup,
		.login-footer-legal {
			font-family: inherit;
		}

		.login-form-hero-logo {
			display: flex;
			align-items: center;
			margin: 0 0 1.5rem;
		}

		.login-form-hero-logo__img {
			display: block;
			height: 50px;
			width: auto;
			max-width: 180px;
			object-fit: contain;
		}

		.login-welcome-title {
			font-size: 2rem;
			font-weight: 700;
			color: var(--login-navy);
			margin: 0 0 0.5rem;
			line-height: 1.2;
			letter-spacing: -0.02em;
		}

		.login-welcome-subtitle {
			font-size: 0.875rem;
			color: var(--login-muted);
			margin: 0 0 2rem;
			line-height: 1.5;
		}

		.login-flash-wrap {
			margin-bottom: 1.25rem;
		}

		.login-flash-wrap .alert-danger:not(.sf-flash-banner) {
			font-size: 0.875rem !important;
			color: #dc2626 !important;
			margin: 0 !important;
			background: #fef2f2;
			border: 1px solid #fecaca;
			border-radius: var(--login-radius);
			padding: 0.75rem 1rem;
		}

		.login-flash-wrap .alert-success:not(.sf-flash-banner) {
			font-size: 0.875rem !important;
			color: #16a34a !important;
			margin: 0 !important;
			background: #f0fdf4;
			border: 1px solid #bbf7d0;
			border-radius: var(--login-radius);
			padding: 0.75rem 1rem;
		}

		.login-flash-wrap .sf-flash-banner {
			margin: 0 0 1.25rem;
		}

		.login-field-group {
			margin-bottom: 1.25rem;
		}

		.login-field-label {
			display: block;
			font-size: 0.875rem;
			font-weight: 500;
			color: var(--login-muted);
			margin-bottom: 0.375rem;
		}

		.login-input-wrap {
			position: relative;
			width: 100%;
		}

		.login-input-wrap input,
		.login-field-input {
			width: 100%;
			height: 48px;
			border: 1px solid var(--login-border);
			border-radius: var(--login-radius);
			background: var(--login-input-bg);
			font-size: 0.875rem;
			color: var(--login-text);
			padding: 0 2.75rem 0 2.75rem;
			box-sizing: border-box;
			transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
		}

		.login-field-input {
			padding: 0 1rem;
		}

		.login-input-wrap input::placeholder,
		.login-field-input::placeholder {
			color: #9ca3af;
		}

		.login-input-wrap input:focus,
		.login-field-input:focus {
			outline: none;
			border-color: var(--login-accent);
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
		}

		.login-input-wrap input:disabled {
			background: #f3f4f6;
			color: #9ca3af;
		}

		.login-input-wrap input:-webkit-autofill,
		.login-input-wrap input:-webkit-autofill:hover,
		.login-input-wrap input:-webkit-autofill:focus,
		.login-field-input:-webkit-autofill,
		.login-field-input:-webkit-autofill:hover,
		.login-field-input:-webkit-autofill:focus {
			-webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
			-webkit-text-fill-color: var(--login-text) !important;
			caret-color: var(--login-text);
			transition: background-color 99999s ease-out 0s;
		}

		.login-input-icon {
			position: absolute;
			top: 50%;
			left: 14px;
			transform: translateY(-50%);
			width: 18px;
			height: 18px;
			color: #64748b;
			pointer-events: none;
			flex-shrink: 0;
			display: block;
		}

		.login-toggle-password {
			position: absolute;
			top: 50%;
			right: 14px;
			transform: translateY(-50%);
			display: flex;
			align-items: center;
			justify-content: center;
			width: 18px;
			height: 18px;
			padding: 0;
			border: none;
			background: transparent;
			color: #64748b;
			cursor: pointer;
		}

		.login-toggle-password svg {
			width: 18px;
			height: 18px;
			display: block;
		}

		.login-toggle-password .login-eye-hide {
			display: none;
		}

		.login-toggle-password.is-visible .login-eye-show {
			display: none;
		}

		.login-toggle-password.is-visible .login-eye-hide {
			display: block;
		}

		.login-toggle-password:hover {
			color: #4b5563;
		}

		.login-options-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin: 0 0 1.5rem;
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
			height: 48px;
			background: var(--login-navy);
			color: #ffffff;
			border: none;
			border-radius: var(--login-radius);
			font-size: 1rem;
			font-weight: 600;
			cursor: pointer;
			transition: background 0.2s ease;
			text-transform: none;
			letter-spacing: normal;
		}

		.login-submit-btn:hover {
			background: #001a3d;
		}

		.login-outline-btn {
			display: flex;
			align-items: center;
			justify-content: center;
			width: 100%;
			height: 48px;
			background: #ffffff;
			border: 1px solid var(--login-border);
			border-radius: var(--login-radius);
			color: var(--login-text);
			font-size: 0.875rem;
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

		.login-or-divider {
			display: flex;
			align-items: center;
			width: 100%;
			gap: 0.875rem;
			margin: 1.5rem 0;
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
			color: var(--login-muted);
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
			height: 46px;
			background: #ffffff;
			border: 1px solid var(--login-border) !important;
			border-radius: var(--login-radius);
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

		.login-social-btn img,
		.login-social-btn svg {
			width: 18px;
			height: 18px;
			flex-shrink: 0;
			display: block;
		}

		.login-footer-stack {
			display: flex;
			flex-direction: column;
			align-items: center;
			width: 100%;
			margin-top: 1.5rem;
			text-align: center;
		}

		.login-footer-signup {
			margin: 1.5rem 0 0;
			font-size: 0.875rem;
			color: var(--login-muted);
			text-align: center;
		}

		.login-footer-stack .login-footer-signup {
			margin: 0;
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
			margin: 1.25rem 0 1rem;
			display: block;
		}

		.login-footer-legal {
			margin: 0;
			font-size: 0.75rem;
			color: var(--login-muted);
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 0.375rem;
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

		.login-shield-icon-wrap {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 22px;
			height: 22px;
			border-radius: 50%;
			background: #dbeafe;
			flex-shrink: 0;
		}

		.login-shield-icon {
			width: 18px;
			height: 18px;
			color: #2563eb;
			flex-shrink: 0;
			display: block;
		}

		.forgot-radio-group {
			display: flex;
			flex-wrap: wrap;
			gap: 1rem 1.5rem;
			margin: 0 0 1.5rem;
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
			margin-top: 0;
		}

		#email-error-container label.error,
		#password-error-container label.error,
		#email-error-container div.error,
		#password-error-container div.error,
		#description-error-container label.error,
		#description-error-container div.error,
		#registerForm label.error,
		#registerForm div.error,
		.register-field-error {
			color: #dc2626 !important;
			font-size: 0.8125rem !important;
			margin-top: 0.35rem;
			display: block;
			text-align: left;
			width: 100%;
		}

		@media (min-width: 1025px) {
			.login-form-inner {
				max-width: 420px;
			}
		}

		@media (max-width: 1024px) {
			.login-social-row {
				grid-template-columns: 1fr;
				row-gap: 0.875rem;
			}

			.login-welcome-title {
				font-size: 1.75rem;
			}

			.login-welcome-subtitle {
				margin-bottom: 1.5rem;
			}

			.login-two-col {
				grid-template-columns: 1fr;
				row-gap: 0.875rem;
			}

			.login-form-inner,
			.login-form-panel .login-form-inner {
				max-width: 100%;
			}
		}

		@media (min-width: 1025px) and (max-height: 900px) {
			.login-welcome-subtitle {
				margin-bottom: 1.5rem;
			}

			.login-field-group {
				margin-bottom: 1rem;
			}

			.login-options-row {
				margin-bottom: 1.25rem;
			}

			.login-input-wrap input,
			.login-field-input,
			.login-submit-btn,
			.login-outline-btn {
				height: 44px;
			}

			.login-social-btn {
				height: 42px;
			}

			.login-or-divider {
				margin: 1.25rem 0;
			}

			.login-footer-stack {
				margin-top: 1.25rem;
			}
		}

		/* @kiran@23072026 - Fix "Welcome back" heading getting clipped on short viewports
		   (e.g. 1265x585). Vertical centering pushes overflowing content above the fold with
		   no way to scroll back up to it, so on short screens we top-align instead and shrink
		   spacing so the form fits (or scrolls cleanly downward only). */
		@media (min-width: 1025px) and (max-height: 700px) {
			.login-form-panel {
				justify-content: flex-start;
				padding-top: 1.25rem;
				padding-bottom: 1.25rem;
			}

			.login-welcome-title {
				font-size: 1.5rem;
				margin-bottom: 0.25rem;
			}

			.login-welcome-subtitle {
				margin-bottom: 0.75rem;
			}

			.login-flash-wrap {
				margin-bottom: 0.5rem;
			}

			.login-field-group {
				margin-bottom: 0.625rem;
			}

			.login-field-label {
				margin-bottom: 0.25rem;
			}

			.login-options-row {
				margin: 0 0 0.875rem;
			}

			.login-input-wrap input,
			.login-field-input,
			.login-submit-btn,
			.login-outline-btn {
				height: 42px;
			}

			.login-social-btn {
				height: 38px;
			}

			.login-or-divider {
				margin: 0.75rem 0;
			}

			.login-footer-stack {
				margin-top: 0.75rem;
			}

			.login-footer-divider {
				margin: 0.75rem 0 0.625rem;
			}
		}
