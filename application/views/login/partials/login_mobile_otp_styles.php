		/* @kiran@20082026 - Mobile OTP screens stay top-aligned; email login stays centered */
		.login-form-panel--top::before,
		.login-form-panel--top::after {
			display: none;
		}

		.login-form-panel--top {
			justify-content: flex-start;
		}

		@media (min-width: 1025px) {
			.login-form-panel--top {
				padding-top: 3rem;
			}
		}
		.login-method-tabs {
			display: flex;
			align-items: center;
			gap: 4px;
			background: #f1f5f9;
			border-radius: 999px;
			padding: 4px;
			margin: 0 0 0.875rem;
		}

		/* @kiran@23072026 - Tighten the gap between the tabs and the flash/email field below them */
		.login-signin-view .login-flash-wrap {
			margin-bottom: 0.5rem;
		}

		.login-signin-view .login-flash-wrap:empty {
			margin-bottom: 0;
		}

		.login-method-tab {
			flex: 1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 0.4rem;
			border: none;
			background: transparent;
			padding: 0.625rem 0.875rem;
			border-radius: 999px;
			font-size: 0.875rem;
			font-weight: 600;
			color: var(--login-muted);
			cursor: pointer;
			transition: background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
			font-family: inherit;
		}

		.login-method-tab .login-tab-icon {
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			display: block;
		}

		.login-method-tab.is-active {
			background: #ffffff;
			color: var(--login-navy);
			box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
		}

		.login-method-tab:hover:not(.is-active) {
			color: var(--login-text);
		}

		.login-mobile-fields {
			display: none;
		}

		.login-mobile-input-row {
			display: flex;
			align-items: stretch;
			gap: 0.625rem;
		}

		/* @kiran@27072026#mobileOtpLogin - Custom country picker (flags in open list) */
		.country-code-control,
		.country-code-picker {
			position: relative;
			flex: 0 0 auto;
			height: 48px;
			box-sizing: border-box;
		}

		.country-code-trigger {
			display: flex;
			align-items: center;
			gap: 0.375rem;
			height: 100%;
			min-width: 96px;
			border: 1px solid var(--login-border);
			border-radius: var(--login-radius);
			background: var(--login-input-bg);
			padding: 0 0.5rem 0 0.625rem;
			box-sizing: border-box;
			cursor: pointer;
			font-size: 0.875rem;
			font-weight: 500;
			color: var(--login-text);
			font-family: inherit;
		}

		.country-flag-img {
			width: 22px;
			height: 16px;
			object-fit: cover;
			border-radius: 2px;
			flex-shrink: 0;
			display: block;
		}

		.country-code-text {
			line-height: 1;
		}

		.country-code-chevron {
			width: 0;
			height: 0;
			margin-left: 0.125rem;
			border-left: 4px solid transparent;
			border-right: 4px solid transparent;
			border-top: 5px solid #6b7280;
			flex-shrink: 0;
		}

		.country-code-menu {
			position: absolute;
			top: calc(100% + 4px);
			left: 0;
			z-index: 40;
			min-width: 100%;
			margin: 0;
			padding: 0.25rem 0;
			list-style: none;
			background: #ffffff;
			border: 1px solid var(--login-border);
			border-radius: var(--login-radius);
			box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
		}

		.country-code-option {
			display: flex;
			align-items: center;
			gap: 0.5rem;
			padding: 0.5rem 0.75rem;
			cursor: pointer;
			font-size: 0.875rem;
			font-weight: 500;
			color: var(--login-text);
			white-space: nowrap;
		}

		.country-code-option:hover,
		.country-code-option.is-selected {
			background: rgba(59, 130, 246, 0.1);
		}

		.country-code-option-label {
			line-height: 1;
		}

		.login-mobile-input-row input {
			flex: 1 1 auto;
			min-width: 0;
			width: 100%;
			height: 48px;
			border: 1px solid var(--login-border);
			border-radius: var(--login-radius);
			background: var(--login-input-bg);
			font-size: 0.875rem;
			color: var(--login-text);
			padding: 0 0.875rem;
			box-sizing: border-box;
		}

		.login-mobile-input-row input::placeholder {
			color: #9ca3af;
			opacity: 1;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}

		.country-code-trigger:focus,
		.country-code-picker.is-open .country-code-trigger,
		.login-mobile-input-row input:focus {
			outline: none;
			border-color: var(--login-accent);
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
		}

		/* OTP verification view */
		.login-otp-view {
			display: none;
		}

		.login-otp-subtitle {
			font-size: 0.875rem;
			color: var(--login-muted);
			margin: 0 0 2rem;
			line-height: 1.5;
		}

		.login-change-number-link {
			color: var(--login-orange);
			font-weight: 600;
			text-decoration: none;
			cursor: pointer;
			background: none;
			border: none;
			padding: 0;
			font-size: inherit;
			font-family: inherit;
		}

		.login-change-number-link:hover {
			text-decoration: underline;
		}

		.login-otp-box-row {
			display: flex;
			gap: 0.625rem;
			margin: 0 0 1.25rem;
		}

		.login-otp-box {
			flex: 1;
			min-width: 0;
			height: 52px;
			text-align: center;
			font-size: 1.25rem;
			font-weight: 600;
			border: 1px solid var(--login-border);
			border-radius: var(--login-radius);
			background: var(--login-input-bg);
			color: var(--login-text);
			box-sizing: border-box;
			font-family: inherit;
		}

		.login-otp-box:focus {
			outline: none;
			border-color: var(--login-orange);
			box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15);
		}

		.login-resend-row {
			margin: 0 0 1.5rem;
			font-size: 0.875rem;
			color: var(--login-muted);
		}

		.login-resend-timer {
			font-weight: 600;
			color: var(--login-text);
		}

		.login-resend-btn {
			display: none;
			background: none;
			border: none;
			padding: 0;
			color: var(--login-link);
			font-weight: 600;
			font-size: 0.875rem;
			cursor: pointer;
			font-family: inherit;
		}

		.login-resend-btn:hover {
			text-decoration: underline;
		}

		.login-security-note {
			display: flex;
			align-items: flex-start;
			gap: 0.625rem;
			margin: 0.25rem 0 0;
			padding: 0.875rem 1rem;
			background: #f8fafc;
			border: 1px solid var(--login-divider);
			border-radius: var(--login-radius);
			font-size: 0.8125rem;
			color: var(--login-muted);
			line-height: 1.45;
		}

		.login-security-note .login-shield-icon-wrap {
			margin-top: 0.0625rem;
		}

		.login-otp-error-container:empty {
			display: none;
		}

		@media (max-width: 1024px) {
			.login-otp-box {
				height: 48px;
				font-size: 1.125rem;
			}
		}

		/* @kiran@23072026 - Keep the mobile/OTP UI compact alongside the short-viewport fix in login_form_styles.php */
		@media (min-width: 1025px) and (max-height: 700px) {
			.login-method-tabs {
				margin-bottom: 0.625rem;
			}

			.country-code-picker,
			.country-code-trigger,
			.login-mobile-input-row input {
				height: 42px;
			}

			.login-otp-box {
				height: 44px;
			}

			.login-otp-box-row {
				margin-bottom: 0.875rem;
			}

			.login-resend-row {
				margin-bottom: 0.875rem;
			}

			.login-security-note {
				padding: 0.625rem 0.875rem;
			}
		}
