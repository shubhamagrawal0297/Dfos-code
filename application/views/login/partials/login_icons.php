<?php
/**
 * Shared login page SVG icons — keep visuals identical across auth pages.
 */
?>
<?php if (!isset($login_icon_only) || $login_icon_only === 'user'): ?>
<svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
	<path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
	<circle cx="12" cy="8" r="4"/>
</svg>
<?php endif; ?>

<?php if (!isset($login_icon_only) || $login_icon_only === 'lock'): ?>
<svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
	<rect x="5" y="11" width="14" height="10" rx="2"/>
	<path d="M8 11V8a4 4 0 118 0v3"/>
</svg>
<?php endif; ?>

<?php if (!isset($login_icon_only) || $login_icon_only === 'eye-show'): ?>
<svg class="login-eye-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
	<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
	<circle cx="12" cy="12" r="3"/>
	<path d="M3 3l18 18"/>
</svg>
<?php endif; ?>

<?php if (!isset($login_icon_only) || $login_icon_only === 'eye-hide'): ?>
<svg class="login-eye-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
	<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
	<circle cx="12" cy="12" r="3"/>
</svg>
<?php endif; ?>

<?php if (!isset($login_icon_only) || $login_icon_only === 'shield-privacy'): ?>
<span class="login-shield-icon-wrap" aria-hidden="true">
	<svg class="login-shield-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
		<path d="M12 3l7 4v5c0 4.418-3.134 8.084-7 9-3.866-.916-7-4.582-7-9V7l7-4z"/>
		<path d="M9 12l2 2 4-4"/>
	</svg>
</span>
<?php endif; ?>

<?php if (!isset($login_icon_only) || $login_icon_only === 'mail'): ?>
<svg class="login-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
	<rect x="3" y="5" width="18" height="14" rx="2"/>
	<path d="M3 7l9 7 9-7"/>
</svg>
<?php endif; ?>

<?php if (!isset($login_icon_only) || $login_icon_only === 'phone'): ?>
<svg class="login-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
	<path d="M7 3h4l1.5 4-2 1.5a12 12 0 006 6L18 12.5 22 14v4a2 2 0 01-2.2 2A17 17 0 015 7.2 2 2 0 017 3z"/>
</svg>
<?php endif; ?>
