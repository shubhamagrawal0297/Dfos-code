<style type="text/css">
	div.m-content {
		min-height: 587px !important;
	}

	/* Cosmetic footer styles only — no custom left/right/bottom spacing */
	footer.m-footer,
	footer.m-footer.m-grid__item,
	body .m-page footer.m-footer,
	body.m-footer--push footer.m-footer {
		background: #ffffff !important;
		background-color: #ffffff !important;
		box-shadow: none !important;
		-webkit-box-shadow: none !important;
		-moz-box-shadow: none !important;
	}

	footer.m-footer .m-container,
	footer.m-footer .m-page__container,
	footer.m-footer .m-stack,
	footer.m-footer .m-stack__item {
		background: transparent !important;
		background-color: transparent !important;
	}

	footer.m-footer .m-stack__item {
		text-align: center !important;
	}

	footer.m-footer .m-footer__copyright {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-wrap: wrap;
		gap: 6px 10px;
		font-size: 13px;
		font-weight: 400;
		letter-spacing: 0.01em;
		line-height: 1.5;
		color: #6b7280;
	}

	footer.m-footer .m-footer__copyright .footer-sep {
		display: inline-block;
		width: 3px;
		height: 3px;
		border-radius: 50%;
		background: #c4c9d2;
		vertical-align: middle;
		margin: 0 2px;
	}

	footer.m-footer .m-footer__copyright .footer-brand,
	footer.m-footer .m-footer__copyright .footer-brand a,
	footer.m-footer .m-footer__copyright .footer-brand a:link,
	footer.m-footer .m-footer__copyright .footer-brand a:hover,
	footer.m-footer .m-footer__copyright .footer-brand a:focus,
	footer.m-footer .m-footer__copyright .footer-brand a:visited,
	footer.m-footer .m-footer__copyright .footer-brand a:active {
		color: #374151 !important;
		font-weight: 600;
		text-decoration: none !important;
	}

	/* @maulik@09102024 - ## scrollToTop and scrollToBottom icon (redesigned) */
	#scrollToTopBtn,
	#scrollToBottomBtn {
		display: none;
		position: fixed;
		right: 28px;
		z-index: 99;
		color: white;
		padding: 0;
		cursor: pointer;
		width: 42px;
		height: 42px;
		border-radius: 50%;
		text-align: center;
		line-height: 42px;
		background: #ffffff;
		box-shadow: 0 2px 10px rgba(55, 65, 81, 0.14), 0 1px 3px rgba(55, 65, 81, 0.08);
		border: 1px solid #e5e7eb;
		transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease, border-color 0.25s ease;
		transform: scale(1);
		opacity: 1;
	}

	#scrollToTopBtn {
		bottom: 78px;
	}

	#scrollToBottomBtn {
		bottom: 28px;
	}

	#scrollToTopBtn:hover,
	#scrollToBottomBtn:hover {
		transform: translateY(-2px) scale(1.05);
		box-shadow: 0 6px 16px rgba(55, 65, 81, 0.12), 0 2px 6px rgba(55, 65, 81, 0.08);
		border-color: #d1d5db;
		background: #f9fafb;
	}

	#scrollToTopBtn:active,
	#scrollToBottomBtn:active {
		transform: translateY(0) scale(0.98);
	}

	#scrollToTopBtn img,
	#scrollToBottomBtn img {
		width: 18px;
		height: 18px;
		display: inline-block;
		vertical-align: middle;
		opacity: 0.75;
		transition: opacity 0.2s ease;
	}

	#scrollToTopBtn:hover img,
	#scrollToBottomBtn:hover img {
		opacity: 1;
	}

	#scrollToTopBtn:focus,
	#scrollToBottomBtn:focus {
		outline: none;
	}

	/* @mitesh@04122024 - To prevent dropdown overlapping on header */
	.select2-dropdown{
		z-index: 99;
	}

	@media (max-width: 768px) {
		#scrollToTopBtn,
		#scrollToBottomBtn {
			right: 16px;
			width: 38px;
			height: 38px;
			line-height: 38px;
		}

		#scrollToTopBtn {
			bottom: 70px;
		}

		#scrollToBottomBtn {
			bottom: 22px;
		}
	}
</style>
</div>
</div>
<!-- end:: Body -->
<!-- begin::Footer -->
<footer class="" style=""><!-- style="display: none;" -->
	<!-- <div class="m-container m-container--fluid m-container--full-height m-page__container">
		<div class="m-stack m-stack--flex-tablet-and-mobile m-stack--ver m-stack--desktop">
			<div class="m-stack__item m-stack__item--left m-stack__item--middle m-stack__item--last" style="text-align:center;">
				<span class="m-footer__copyright">
					<span>Copyright &copy; <?= date('Y'); ?> All Rights Reserved</span>
					<span class="footer-sep" aria-hidden="true"></span>
					<span>Designed &amp; Developed by <span class="footer-brand"><a href="https://dfos.ai" target="_blank" rel="noopener noreferrer">Df-OS</a></span></span>
				</span>
			</div>

		</div>
	</div> -->
	<!-- @maulik@09102024 - ## scrollToTop and scrollToBottom icon -->
	<button id="scrollToTopBtn" onclick="scrollToTop()" type="button" title="Scroll to top" aria-label="Scroll to top">
		<!-- <i class="fa fa-long-arrow-up"></i> -->
		<img src="<?= site_url(); ?>/assets/image_used/up_arrow.png" alt="">
	</button>

	<button id="scrollToBottomBtn" onclick="scrollToBottom()" type="button" title="Scroll to bottom" aria-label="Scroll to bottom">
		<!-- <i class="fa fa-long-arrow-down"></i> -->
		<img src="<?= site_url(); ?>/assets/image_used/down_arrow.png" alt="">
	</button>
</footer>
<!-- end::Footer -->
<style type="text/css">
	/* Reinforce footer bg after Metronic bundle */
	footer.m-footer {
		background: #ffffff !important;
		background-color: #ffffff !important;
		box-shadow: none !important;
	}
</style>
</div>
<!-- end:: Page -->

<div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
				<img src="" class="imageviewmodelclass" style="width: 100%;height: 300px;">
			</div>
		</div>
	</div>
</div>

<!-- begin::Quick Nav -->

<script type="text/javascript">
	var site_url = "<?= site_url(); ?>";

	//@bhavesh@19032026#newvapt2026 - CSRF token for ajax requests
	// Robust Universal CSRF Token Injection
	(function() {
		// var csrfName = '<?= $this->security->get_csrf_token_name(); ?>';
		// var csrfCookieName = '<?= $this->config->item("csrf_cookie_name"); ?>';

		var csrfName = '<?= $this->config->item("csrf_token_name"); ?>';
		var csrfCookieName = '<?= $this->config->item("csrf_cookie_name"); ?>';
		
		function getCsrfHash() {
			var match = document.cookie.match(new RegExp('(^|;\\s*)' + csrfCookieName + '=([^;]+)'));
			if (match) {
				return decodeURIComponent(match[2]);
			}
			var meta = document.querySelector('meta[name="csrf-token"]');
			if (meta && meta.getAttribute('content')) {
				return meta.getAttribute('content');
			}
			return '<?= $this->security->get_csrf_hash(); ?>';
		}

		function applyCsrfToPostData(data, hash) {
			if (typeof FormData !== 'undefined' && data instanceof FormData) {
				if (typeof data.delete === 'function') {
					data.delete(csrfName);
				}
				data.append(csrfName, hash);
				return data;
			}

			if (Array.isArray(data)) {
				data = data.filter(function(item) {
					return item.name !== csrfName;
				});
				data.push({name: csrfName, value: hash});
				return data;
			}

			if (typeof data === 'string') {
				var parts = data ? data.split('&') : [];
				var encodedName = encodeURIComponent(csrfName) + '=';
				parts = parts.filter(function(part) {
					return part.indexOf(csrfName + '=') !== 0 && part.indexOf(encodedName) !== 0;
				});
				parts.push(encodeURIComponent(csrfName) + '=' + encodeURIComponent(hash));
				return parts.join('&');
			}

			if (typeof data === 'object' && data !== null) {
				data[csrfName] = hash;
			}

			return data;
		}

		window.getCsrfHash = getCsrfHash;
		window.applyCsrfToPostData = applyCsrfToPostData;

		console.log("[CSRF] Protector Loaded at: " + new Date().toLocaleTimeString());

		// Hook Fetch API (Catches native modern calls)
		var originalFetch = window.fetch;
		window.fetch = function() {
			var args = Array.from(arguments);
			var init = args[1];
			if (init && init.method && init.method.toUpperCase() === 'POST') {
				var hash = getCsrfHash();
				if (init.body instanceof FormData) {
					init.body = applyCsrfToPostData(init.body, hash);
				} else if (typeof init.body === 'string') {
					try {
						var obj = JSON.parse(init.body);
						obj[csrfName] = hash;
						init.body = JSON.stringify(obj);
					} catch (e) {
						init.body = applyCsrfToPostData(init.body, hash);
					}
				}
			}
			return originalFetch.apply(this, args);
		};

		// 3. Hook XMLHttpRequest (Direct XHR)
		var originalSend = XMLHttpRequest.prototype.send;
		XMLHttpRequest.prototype.send = function(body) {
			// This is just a placeholder to ensure XHR starts being tracked
			return originalSend.apply(this, arguments);
		};
	})();
	//@bhavesh@19032026#newvapt2026 - End
</script>

<!--begin::Base Scripts -->
<script src="<?= site_url(); ?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<!--end::Base Scripts -->
<script type="text/javascript">
	// Hook jQuery AJAX after vendors.bundle.js loads jQuery
	if (typeof jQuery !== 'undefined' && typeof window.applyCsrfToPostData === 'function' && typeof window.getCsrfHash === 'function') {
		var csrfName = '<?= $this->config->item("csrf_token_name"); ?>';
		jQuery.ajaxPrefilter(function (options, originalOptions, jqXHR) {
			var method = (options.type || options.method || '').toLowerCase();
			if (method === 'post' && typeof options.data !== 'function') {
				var hash = window.getCsrfHash();
				if (options.data === undefined || options.data === null) {
					options.data = encodeURIComponent(csrfName) + '=' + encodeURIComponent(hash);
				} else {
					options.data = window.applyCsrfToPostData(options.data, hash);
				}
			}
		});
		jQuery(document).on('submit', 'form', function () {
			var $form = jQuery(this);
			var method = ($form.attr('method') || 'get').toLowerCase();
			if (method !== 'post' || typeof window.getCsrfHash !== 'function') {
				return;
			}
			var hash = window.getCsrfHash();
			var $existing = $form.find('input[name="' + csrfName + '"]');
			if ($existing.length) {
				$existing.val(hash);
				return;
			}
			jQuery('<input>', {
				type: 'hidden',
				name: csrfName,
				value: hash
			}).appendTo($form);
		});
	}
</script>
<!--begin::Page Snippets -->
<script src="<?= site_url(); ?>assets/app/js/dashboard.js" type="text/javascript"></script>
<!--end::Page Snippets -->

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script src="<?= site_url(); ?>assets/js/validator/validation.js?<?= time(); ?>" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script src="<?= site_url(); ?>assets/js/serverJS/serverAjaxCall.js?<?= time(); ?>" type="text/javascript"></script>
<!-- @mitesh@08082024 - Downloaded the sweetalert js and load it -->
<!-- <script src="<?= site_url(); ?>assets/js/sweetalert.min.js"></script> -->
<script src="<?= site_url(); ?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script>
</body>
<!-- end::Body -->

</html>
<style>
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav>.m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active>.m-menu__heading .m-menu__link-text,
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav>.m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active>.m-menu__link .m-menu__link-text {
		color: #F68667 !important;
	}

	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav>.m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active>.m-menu__heading .m-menu__link-icon,
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav>.m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active>.m-menu__link .m-menu__link-icon {
		color: #F68667 !important;
	}

	/* Settings flyout: selected item is dark text only, with no highlight fill */
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .setting-menu .m-menu__item.m-menu__item--active {
		background: transparent !important;
		border-color: #E2E6EB !important;
	}
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .setting-menu .m-menu__item.m-menu__item--active > .m-menu__link {
		background: transparent !important;
		border-radius: 0 !important;
	}
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .setting-menu .m-menu__item.m-menu__item--active > .m-menu__link .m-menu__link-text {
		color: #111111 !important;
	}
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .setting-menu .m-menu__item.m-menu__item--active > .m-menu__link img {
		filter: none;
	}
	.js-settings-flyout > .m-menu__link.m-menu__item--active .m-menu__ver-arrow {
		color: #fff !important;
	}

	.loader {
		display: inline-block;
		width: 10px;
		height: 10px;
		border: 2px solid rgba(255, 255, 255, 0.6);
		border-radius: 50%;
		border-top-color: #ffffff;
		animation: spin 0.8s linear infinite;
		margin-right: 4%;
		margin-top: 12%;
	}

	/* TTM badge loader — match current badge number (#f8f8f8) and badge (#9b2929) */
	.notification-count .badge1 .loader {
		margin: 0 !important;
		border: 2px solid rgba(155, 41, 41, 0.35) !important;
		border-top-color: #f8f8f8 !important;
	}

	@keyframes spin {
		0% {
			transform: rotate(0deg);
		}

		100% {
			transform: rotate(360deg);
		}
	}
</style>
<script type="text/javascript">
	function sidebarQueryHas(search, key) {
		return new RegExp('(?:^|[?&])' + key + '=').test(search);
	}

	function markSidebarMenuActive(selector) {
		var $link = $(selector).find('a.m-menu__link').first();
		if (!$link.length || $link.hasClass('m-menu__item--active')) {
			return;
		}
		$link.addClass('m-menu__item--active');
		var img = $link.find('img');
		var src = img.attr('src');
		if (!src || src.indexOf('/new/') === -1) {
			return;
		}
		img.attr('data-original-src', src);
		img.attr('src', src.replace('/new/', '/new_white/'));
	}

	function highlightActivityDraftSidebar() {
		var path = window.location.pathname;
		var search = window.location.search || '';
		var isDraftList = /(?:^|[?&])is_draft=1(?:&|$)/.test(search) && path.indexOf('/formviaform/main/auditedforms') !== -1;
		var isDraftSection = path.indexOf('/formviaform/main/draft/section/list/') !== -1;
		var isDraftForm = path.indexOf('/formviaform/main/formfields/') !== -1 && /(?:^|[?&])is_draft_audit=1(?:&|$)/.test(search);
		if (isDraftList || isDraftSection || isDraftForm) {
			markSidebarMenuActive('.fvfdraft-menu');
			return;
		}
		if (sidebarQueryHas(search, 'is_screen') || sidebarQueryHas(search, 'redirect') || sidebarQueryHas(search, 'screentype')) {
			return;
		}
		var isActivityList = path.indexOf('/formviaform/main/auditedforms') !== -1;
		var isActivityDetail = path.indexOf('/formviaform/main/auditedform/list/detail/') !== -1
			|| path.indexOf('/formviaform/main/auditedform/detail/new/') !== -1;
		if (isActivityList || isActivityDetail) {
			markSidebarMenuActive('.fvfactivity-menu');
		}
	}

	function sidebarMenuPath(href) {
		var anchor = document.createElement('a');
		anchor.href = href || '';
		var path = anchor.pathname || '';
		if (path.length > 1 && path.charAt(path.length - 1) === '/') {
			path = path.slice(0, -1);
		}
		return path;
	}

	function sidebarPathMatches(currentPath, linkPath) {
		if (!linkPath || linkPath === '/') {
			return false;
		}
		return currentPath === linkPath || currentPath.indexOf(linkPath + '/') === 0;
	}

	function applyWhiteSidebarIcon($link) {
		var img = $link.find('img').first();
		var src = img.attr('src') || '';
		if (src.indexOf('/new/') === -1 || src.indexOf('/new_white/') !== -1) {
			return;
		}
		if (!img.attr('data-original-src')) {
			img.attr('data-original-src', src);
		}
		img.attr('src', src.replace('/new/', '/new_white/'));
	}

	function findSettingsMenuMatch($parent, currentPath) {
		var $match = $();
		var matchLength = 0;
		$parent.find('.setting-menu a.m-menu__link[href]').each(function () {
			var linkPath = sidebarMenuPath(this.href);
			if (!sidebarPathMatches(currentPath, linkPath) || linkPath.length <= matchLength) {
				return;
			}
			matchLength = linkPath.length;
			$match = $(this);
		});
		return $match;
	}

	function pathContainsAny(currentPath, segments) {
		var index;
		for (index = 0; index < segments.length; index += 1) {
			if (segments[index] && currentPath.indexOf(segments[index]) !== -1) {
				return true;
			}
		}
		return false;
	}

	function settingsSectionRules() {
		return [
			{
				suffix: '/admin/reason/master',
				paths: [
					'/admin/reason/master',
					'/admin/station/master/',
					'/admin/model/',
					'/admin/department/master/',
					'/admin/department/sorting',
					'/admin/department/save-sorting'
				]
			},
			{
				suffix: '/admin/module/list/new',
				paths: [
					'/admin/module/list/controls/',
					'/admin/module/info/',
					'/admin/module/edit/',
					'/admin/module/details/'
				]
			},
			{
				suffix: '/admin/module/url',
				paths: [
					'/admin/module/formviaform/ttm-dynamic-button',
					'/admin/module/formviaform/qrlabel-redirection',
					'/admin/module/formviaform/qrlabel/',
					'/admin/module/ttm/dynamic-button/',
					'/admin/external/report/'
				]
			},
			{
				suffix: '/admin/dynamiclabel/new',
				paths: [
					'/admin/dynamiclabelnew',
					'/admin/dynamiclabel/ui'
				]
			},
			{
				suffix: '/admin/iot_data_upload_list',
				paths: ['/admin/iot_data_upload/']
			},
			{
				suffix: '/admin/global/question/tag/list',
				paths: ['/admin/global/question/tag/']
			},
			{
				suffix: '/admin/bot-api/add',
				paths: ['/admin/bot-api/']
			},
			{
				suffix: '/admin/data_api_builder',
				paths: ['/admin/data_api/']
			},
			{
				suffix: '/admin/bot_api_builder',
				paths: ['/admin/bot_external_api/']
			},
			{
				suffix: '/admin/settings/manage_highlights',
				paths: [
					'/admin/settings/highlights/',
					'/admin/settings/save_highlights'
				]
			},
			{
				suffix: '/admin/pqcs/vendor-material/list',
				paths: ['/admin/pqcs/vendor-material/']
			},
			{
				suffix: '/admin/raise/ticket',
				paths: ['/admin/service/ticket/']
			}
		];
	}

	function findSettingsSectionLink($parent, currentPath) {
		var rules = settingsSectionRules();
		var ruleIndex;
		for (ruleIndex = 0; ruleIndex < rules.length; ruleIndex += 1) {
			if (!pathContainsAny(currentPath, rules[ruleIndex].paths)) {
				continue;
			}
			var $link = findSettingsLinkBySuffix($parent, rules[ruleIndex].suffix);
			if ($link.length) {
				return $link;
			}
		}
		return $();
	}

	function findSettingsLinkBySuffix($parent, needle) {
		var $found = $();
		$parent.find('.setting-menu a.m-menu__link[href]').each(function () {
			var linkPath = sidebarMenuPath(this.href);
			if (linkPath.length >= needle.length && linkPath.indexOf(needle) === linkPath.length - needle.length) {
				$found = $(this);
			}
		});
		return $found;
	}

	function markSettingsMenuActive($parent, $match) {
		$match.closest('li').addClass('m-menu__item--active');
		$match.addClass('m-menu__item--active');
		var $parentLink = $parent.children('a.m-menu__link').first();
		$parentLink.addClass('m-menu__item--active');
		applyWhiteSidebarIcon($parentLink);
	}

	function workflowInnerPath(path) {
		return path.indexOf('/admin/formviaform/gui/flow-new/view-controls/') !== -1
			|| path.indexOf('/admin/formviaform/main/field/sections/') !== -1
			|| path.indexOf('/admin/formviaform/main/field/sections-questions/') !== -1
			|| path.indexOf('/admin/formviaform/secondary/form/list/') !== -1
			|| path.indexOf('/admin/formviaform/schedules-all') !== -1;
	}

	function highlightWorkflowSidebar(path) {
		if (!workflowInnerPath(path)) {
			return false;
		}
		markSidebarMenuActive('.fvfworkflow-menu');
		return true;
	}

	function digitalTwinInnerPath(path) {
		if (path.indexOf('/admin/digital-twin-new/planning-machines') !== -1) {
			return false;
		}
		if (path.indexOf('/admin/digital-twin-new/') !== -1) {
			return true;
		}
		return pathContainsAny(path, [
			'/admin/user/csv_upload',
			'/admin/data/model/add',
			'/admin/data/model/tags/',
			'/admin/data/model/tag/',
			'/admin/data/model/delete/',
			'/admin/data/model/module/',
			'/admin/data/model/data/',
			'/admin/data/model/lineup/',
			'/admin/shift/holidys/',
			'/admin/settings/digital_twin/',
			'/admin/mould/',
			'/admin/material/type',
			'/admin/material/subsku',
			'/admin/material/csv/',
			'/admin/material/insert',
			'/admin/material/edit',
			'/admin/material/store/tag'
		]);
	}

	function digitalTwinTabPath(currentPath) {
		if (currentPath.indexOf('/admin/data/model') !== -1) {
			return true;
		}
		if (/\/admin\/material\/(type|subsku)(\/|$)/.test(currentPath)) {
			return true;
		}
		return /\/admin\/digital-twin-new\/(users|subusers|machines|materials|areas|area-delete|lines|line-delete|shift|sap|bot|show-log|send-mail)(\/|$|-)/.test(currentPath);
	}

	function highlightDigitalTwinSidebar(path) {
		if (digitalTwinTabPath(path)) {
			markSidebarMenuActive('.js-digital-twin-menu');
		}
		if (!digitalTwinInnerPath(path)) {
			return false;
		}
		var marked = false;
		$('.m-menu__nav > .m-menu__item > a.m-menu__link[href]').each(function () {
			var rawHref = $(this).attr('href') || '';
			if (rawHref === '#' || rawHref === '' || rawHref.indexOf('javascript:') === 0) {
				return;
			}
			var linkPath = sidebarMenuPath(rawHref);
			if (linkPath.indexOf('/admin/digital-twin-new/') === -1) {
				return;
			}
			var $link = $(this);
			if ($link.hasClass('m-menu__item--active')) {
				marked = true;
				return;
			}
			$link.addClass('m-menu__item--active');
			applyWhiteSidebarIcon($link);
			marked = true;
		});
		return marked;
	}

	function taskToMeInnerPath(path) {
		return path.indexOf('/admin/web/formviaform/tasktome/') !== -1;
	}

	function highlightTaskToMeSidebar(path) {
		if (!taskToMeInnerPath(path)) {
			return false;
		}
		markSidebarMenuActive('.fvftasktome-menu');
		return true;
	}

	function highlightScheduleSidebar(path) {
		var $link = $('.fvfschedule-menu > a.m-menu__link').first();
		if (!$link.length) {
			return false;
		}
		var linkPath = sidebarMenuPath($link.attr('href'));
		if (!sidebarPathMatches(path, linkPath)) {
			return false;
		}
		markSidebarMenuActive('.fvfschedule-menu');
		return true;
	}

	function highlightActiveSubmenuParents() {
		$('.m-menu__nav > .m-menu__item').each(function () {
			var $item = $(this);
			if (!$item.find('.m-menu__subnav a.m-menu__item--active, .m-menu__subnav > .m-menu__item.m-menu__item--active').length) {
				return;
			}
			var $parentLink = $item.children('a.m-menu__link').first();
			if (!$parentLink.length || $parentLink.hasClass('m-menu__item--active')) {
				return;
			}
			$parentLink.addClass('m-menu__item--active');
			applyWhiteSidebarIcon($parentLink);
		});
	}

	function highlightSettingsSidebar() {
		var currentPath = sidebarMenuPath(window.location.href);
		$('.js-settings-flyout').each(function () {
			var $parent = $(this);
			var $match = findSettingsMenuMatch($parent, currentPath);
			if (!$match.length) {
				$match = findSettingsSectionLink($parent, currentPath);
			}
			if (!$match.length) {
				return;
			}
			markSettingsMenuActive($parent, $match);
		});
	}

	$(function() {

		//@kiran@18082025#sidebardesign - Change the image source on hover for sidebar menu items (excluding submenus)
		$(".m-menu__link").hover(
			function() { // Mouse enter (hover in)
				var $link = $(this);
				// Skip if parent <li> has a submenu (m-menu__submenu)
				if ($link.parents("ul").hasClass("m-menu__subnav")) {
					return; // Exit hover function
				}
				var img = $link.find('img');
				var src = img.attr('src');
				if (src && src.indexOf('/new_white/') !== -1) {
					return;
				}
				img.attr('data-original-src', src); // Store original src
				img.attr('src', src.replace('/new/', '/new_white/')); // Change to white
			},
			function() { // Mouse leave (hover out)
				var $link = $(this);
				// Skip if parent <li> has a submenu
				if ($link.closest("ul").hasClass("m-menu__subnav")) {
					return;
				}
				var img = $link.find('img');
				var originalSrc = img.attr('data-original-src');
				if (originalSrc && !$link.hasClass('m-menu__item--active')) {
					img.attr('src', originalSrc); // Revert to original (if not active)
				}
			}
		);
		$("#m_aside_left_minimize_toggle").on('toggle', function() {
			$(".m-brand__tools").toggleClass("m-brand__tools--minimized");
			$(".m-menu__submenu").toggleClass("m-menu__submenu--minimized");
		});
		//end@kiran@18082025#sidebardesign

		var url = window.location.href;
		$(".m-menu__nav a").each(function() {
			if (url == (this.href)) {
				//$(this).closest("li").addClass("m-menu__item--active");//@kiran@12082025#sidebardesign - line commented
				$(this).closest("li").find('a').addClass("m-menu__item--active"); //@kiran@12082025#sidebardesign - line added sidebar new design

				//@kiran@18082025#sidebardesign - This code is used to change the image source when the sidebar is active
				var $link = $(this);
				var img = $link.find('img');
				var src = img.attr('src');
				img.attr('data-original-src', src); // Store original src
				img.attr('src', src.replace('/new/', '/new_white/')); // Change to white
				//end@kiran@18082025#sidebardesign
			}
		});
		$(".m-menu__subnav a").each(function() {
			if (url == (this.href)) {
				$(this).closest("li").addClass("m-menu__item--active");
			}
		});
		highlightActivityDraftSidebar();
		highlightSettingsSidebar();
		var sidebarPath = sidebarMenuPath(window.location.href);
		highlightWorkflowSidebar(sidebarPath);
		highlightDigitalTwinSidebar(sidebarPath);
		highlightTaskToMeSidebar(sidebarPath);
		highlightScheduleSidebar(sidebarPath);
		highlightActiveSubmenuParents();

		// Start@mitesh@22042024#scoring_in_hidden_question
		$(".number-input").keypress(function (e)
		{
			if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57))
			{
				event.preventDefault();
			}
		});

		$('.number-only-input').on('input', function() {
			$(this).val($(this).val().replace(/[^0-9]/g, ''));
		});

		$(".number-input").bind('paste', function ()
		{
			var self = this;
			setTimeout(function ()
			{
				if (!/^\d*(\.\d{1,3})+$/.test($(self).val()))
					$(self).val('');
			}, 0);
		});
		// End@mitesh@22042024#scoring_in_hidden_question

		//@mitesh@15112024#notificationCountViaAjax
		//@maulik@27112024#setTimeout
		setTimeout(function () {
			if ($(".notification-count").length) {
				$.ajax({
					url: '<?= site_url() . "admin/ttm_notification_count" ?>',
					method: 'get',
					async: true,
					beforeSend: function() {
						$("#loading_ajax").hide();
						$(".notification-count").show();
						$(".notification-count .badge1").html('<span class="loader"></span>');
					},
					success: function(response) {
						if (response) {
							$(".notification-count").show();
							$(".notification-count .badge1").text(response);
						} else {
							$(".notification-count").hide();
							$(".notification-count .badge1").text("");
						}
					},
					error: function() {
						$(".notification-count").hide();
						$(".notification-count .badge1").text("");
					}
				});
			}
		}, 1000);

		//@mitesh@04082025#deleteConfirmationwithSweetAlert
		$('.delete-form').on('submit', function(e) {
			e.preventDefault(); // Stop immediate submission

			var form = this;

			Swal.fire({
				title: 'Are you sure?',
				text: "You won't be able to revert this action!",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#d33',
				cancelButtonColor: '#3085d6',
				confirmButtonText: 'Yes, delete it!',
				cancelButtonText: 'Cancel'
			}).then((result) => {
				if (result.isConfirmed) {
					form.submit(); // Proceed only if confirmed
				}
			});
		});

	});
	$(document).ready(function () {
        //ajaxTableLoad();
        $('.hidden').css('visibility', 'visible');
    });
	
	$(document).on('change', '.design_change', function(e) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var status_state = e.target.checked;
		//@mitesh@19092026#ForceThemeType2 - theme_type must stay 2; do not write old UI (1)
		var theme = 2;
		var redirection_url = site_url + 'admin/dashboard/new';
		if(status_state != true) {
			// Keep checkbox reflecting new UI requirement
			$this.prop('checked', true);
        }

		$.ajax({
			type: 'POST',
			beforeSend: function() {
				$('#loading_ajax').show();
			},
			url: site_url + "admin/DashboardController/setTheme",
			data: {
				theme: theme,
			},
			global: false,
			success: function(response) {
				window.location = redirection_url;
			},
			complete: function() {
				$('#loading_ajax').hide();
			}
		});
    });
</script>
<script type="text/javascript">
	var timeout = 7000; // in miliseconds (3*1000)
	var timeout_ermsg = 7000;
	$('.alert-success').delay(timeout).fadeOut(300);
	$('.alert-danger').delay(timeout_ermsg).fadeOut(300);
	$('.alert_msg_ajax').delay(timeout).fadeOut(300);
</script>

<script type="text/javascript">
	function readImageUpload(input) {
		if (input.files[0] && input.files[0].type.split('/')[0] === 'image') {
			if (input.files && input.files[0]) {
				var reader = new FileReader();
				reader.onload = function(e) {
					$('#imagepreview')
						.attr('src', e.target.result)
						.width(100)
						.height(100);
				};
				reader.readAsDataURL(input.files[0]);
			}
		} else {
			alert('Please Upload a image');
			return false
		}
	}
</script>
<script type="text/javascript">
	$('.imageviewlargepopup').on('click', function(e) {
		e.preventDefault();
		$('.imageviewmodelclass').attr('src', $(this).find('img').attr('src'));
		$('#imagemodal').modal('show');
	});
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-165877172-1"></script>
<script>
	window.dataLayer = window.dataLayer || [];

	function gtag() {
		dataLayer.push(arguments);
	}
	gtag('js', new Date());

	gtag('config', 'UA-165877172-1');
</script>
<script>
	function formatJsDate(dateString) {
		return moment(dateString, 'YYYY-MM-DD HH:mm:ss').format('DD-MM-YYYY LTS');
	}

	function showSweetAlert(url) {
		Swal.fire({
			title: 'Are you sure?',
			text: "You won't be able to revert this!",
			//icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Yes, delete it!',
			cancelButtonText: 'No, cancel!',
			allowOutsideClick: false, // This prevents closing the modal on outside click
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = url;
			}
		});
	}
</script>
<script type="text/javascript">
	$(function() {
		$("a.show_loader").click(function() {
			$("#loading_ajax").show();
		});
	});
</script>

<!-- @maulik@09102024 - ## scrollToTop and scrollToBottom icon -->
<script type="text/javascript">
	// Scroll to the top of the document and hide the button after reaching the top
	function scrollToTop() {
		window.scrollTo({
			top: 0,
			behavior: 'smooth'
		});

		// Check if the scroll is completed using requestAnimationFrame
		function checkIfScrolledToTop() {
			if (window.scrollY === 0) {
				// Hide the "scroll to top" button after reaching the top
				document.getElementById("scrollToTopBtn").style.display = "none";
				toggleScrollButtons();
			} else {
				// Keep checking until the scroll is finished
				requestAnimationFrame(checkIfScrolledToTop);
			}
		}

		requestAnimationFrame(checkIfScrolledToTop);
	}

	// Scroll to the bottom of the document
	function scrollToBottom() {
		window.scrollTo({
			top: document.documentElement.scrollHeight,
			behavior: 'smooth'
		});

		function checkIfScrolledToBottom() {
			toggleScrollButtons();
			var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
			var scrollHeight = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
			var clientHeight = window.innerHeight || document.documentElement.clientHeight;
			if ((scrollTop + clientHeight) < (scrollHeight - 20)) {
				requestAnimationFrame(checkIfScrolledToBottom);
			}
		}
		requestAnimationFrame(checkIfScrolledToBottom);
	}

	// Show/hide buttons based on scroll position
	window.onscroll = function() {
		toggleScrollButtons();
	};

	function toggleScrollButtons() {
		var scrollTopBtn = document.getElementById("scrollToTopBtn");
		var scrollBottomBtn = document.getElementById("scrollToBottomBtn");
		if (!scrollTopBtn || !scrollBottomBtn) {
			return;
		}

		var scrollTop = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
		var scrollHeight = Math.max(
			document.body.scrollHeight,
			document.documentElement.scrollHeight,
			document.body.offsetHeight,
			document.documentElement.offsetHeight
		);
		var clientHeight = window.innerHeight || document.documentElement.clientHeight;
		// 20px tolerance — exact equality often fails on real pages
		var atBottom = (scrollTop + clientHeight) >= (scrollHeight - 20);

		// Up arrow after scrolling down 300px
		if (scrollTop > 300) {
			scrollTopBtn.style.display = "block";
		} else {
			scrollTopBtn.style.display = "none";
		}

		// Down arrow only when not near top and not at bottom
		if (scrollTop > 100 && !atBottom) {
			scrollBottomBtn.style.display = "block";
		} else {
			scrollBottomBtn.style.display = "none";
		}

		// When only up is visible, place it in the lower slot
		if (scrollTopBtn.style.display === "block" && scrollBottomBtn.style.display === "none") {
			scrollTopBtn.style.bottom = "28px";
		} else {
			scrollTopBtn.style.bottom = "";
		}
	}
</script>
<!-- @kiran@22082025#sidebardesign - Show tooltip on icon hover only if body has m-brand--minimize-->
<script>
	document.addEventListener('DOMContentLoaded', function() {
		// Get all menu link images
		const menuIcons = document.querySelectorAll('.m-menu__link-icon-img');
		
		// Create a tooltip element
		const tooltip = document.createElement('div');
		tooltip.className = 'alt-tooltip';
		document.body.appendChild(tooltip);
		
		// Style the tooltip with JavaScript
		Object.assign(tooltip.style, {
			position: 'absolute',
			background: '#ffffff',
			color: '#000000',
			padding: '5px',
			margin:'0px 0px 0px 15px',
			borderRadius: '4px',
			fontSize: '11px',
			pointerEvents: 'none',
			zIndex: '1000',
			opacity: '0',
			overflow:'hidden',
			transition: 'opacity 0.3s ease',
			boxShadow: '0 4px 8px rgba(0, 0, 0, 0.1)'
		});
		
		// Add event listeners to each icon
		menuIcons.forEach(icon => {
			icon.addEventListener('mouseenter', function(e) {
				// ✅ Show tooltip only if body has "m-brand--minimize"
				if (document.body.classList.contains('m-brand--minimize')) {
					const altText = this.getAttribute('alt');
					if (altText) {
						// Position and show the tooltip
						const rect = this.getBoundingClientRect();
						tooltip.textContent = altText;
						tooltip.style.top = (rect.bottom + window.scrollY + 10) + 'px';
						tooltip.style.left = (rect.left + window.scrollX + (rect.width / 2)) + 'px';
						tooltip.style.transform = 'translateX(-30%)';
						tooltip.style.opacity = '1';
					}
				}
			});
			
			icon.addEventListener('mouseleave', function() {
				// Hide the tooltip
				tooltip.style.opacity = '0';
			});
		});
	});
</script>
<!-- end -->

<!-- @bhavesh@01122025 - ## Predco redirection with quthentication token code -->
<script>
	(function() {
		var redirectPredcoBtn = document.getElementById('redirectPredcoUrl');
		if (redirectPredcoBtn) {
			redirectPredcoBtn.addEventListener('click', async function() {
				const token = document.getElementById('authToken') ? document.getElementById('authToken').value : '';
				if (!token) {
					alert('Authentication token is missing.');
					return;
				}
				var predcoForm = document.getElementById('clientRedirectPredcoForm');
				if (predcoForm) {
					predcoForm.submit();
				}
			});
		}
	})();
</script>
<!-- end -->
<!-- @bhavesh@01012026 - ## Dfos chat AI with quthentication token code -->
<script>
	(function() {
		var redirectChatBtn = document.getElementById('redirectDfosChatAiUrl');
		if (!redirectChatBtn) return;
		redirectChatBtn.addEventListener('click', async function(e) {
		e.preventDefault();

		const token = document.getElementById('authToken') ? document.getElementById('authToken').value : '';
		if (!token) {
			alert('Authentication token is missing.');
			return;
		}
		<?php
		$user_data = $this->session->userdata("is_user_logged_in");
		?>
		// Create FormData object
		const formData = new FormData();
		formData.append('userId', <?= $user_data['USER_ID']; ?>);
		formData.append('user_role', <?= $user_data['USER_ROLE']; ?>);

		// Make AJAX call to check current access status
        const response = await fetch(site_url + '/api/v1/UserController/checkDfosChatAiAccess', {
            method: 'POST',
			body: formData
        });
        
        const result = await response.json();
        console.log('Access check result:', result);
        if (!result.hasAccess) {
            alert('You no longer have access to Df-OS Chat AI. Please contact your administrator.');
            return;
        }

		var chatForm = document.getElementById('clientRedirectDfosChat');
		if (chatForm) {
			chatForm.submit();
		}
	});
	})();
</script>
<!-- end -->
<?php
//@mitesh@31082026#Announcements
$sessionUser = $this->session->userdata("is_user_logged_in");
$isLoggedIn = is_array($sessionUser) && !empty($sessionUser['USER_ID']);
$isAnnouncementAdminPage = strpos((string) uri_string(), 'admin/settings/announcements') !== false;
if ($isLoggedIn) {
    $this->load->view('layout/announcement_popup', [
        'ann_auto_popup' => !$isAnnouncementAdminPage,
        'ann_module_popup_id' => function_exists('consume_module_announcement_popup') ? consume_module_announcement_popup() : 0,
    ]);
}
//@Nilesh@11092026## - user acknowledgement popup from status/update APIs, no hook
$isAckAdminPage = strpos((string) uri_string(), 'admin/user/acknowledgement') !== false;
$isSuperAdmin = is_array($sessionUser) && (int) $sessionUser['USER_ROLE'] === 1;
if ($isLoggedIn && !$isAckAdminPage && !$isSuperAdmin) {
    $this->load->view('layout/user_acknowledgement_popup');
}
// @Nilesh@13102026## - digital twin page select2 search fix end
$digitalTwinUri = strtolower((string) uri_string());
$isDigitalTwinPage = strpos($digitalTwinUri, 'digital-twin') !== false
    || strpos($digitalTwinUri, 'digital_twin') !== false
    || strpos($digitalTwinUri, 'digitaltwin') !== false
    || strpos($digitalTwinUri, 'digital/twin') !== false;
?>
<?php if ($isDigitalTwinPage) : ?>
<style>
	/* Keep Select2 dropdowns above an open modal so the search box can be used. */
	body.modal-open > .select2-container--open {
		z-index: 10060 !important;
	}
</style>
<!-- @Nilesh@13102026## - digital twin page select2 search fix start -->
<script>
	// Modal focus trap sits outside Select2's dropdown, so search input never kept focus.
	jQuery(document).on('focusin.dtSelect2', function (event) {
		if (jQuery(event.target).closest('.select2-dropdown, .select2-container--open').length) {
			event.stopImmediatePropagation();
		}
	});

	jQuery(document).on('select2:open.dtSearch', function (e) {
		window.setTimeout(function () {
			var instance = jQuery(e.target).data('select2');
			if (!instance || !instance.$dropdown) {
				return;
			}
			var field = instance.$dropdown.find('.select2-search__field').get(0);
			if (!field) {
				return;
			}
			var searchWrap = field.closest('.select2-search');
			if (searchWrap && searchWrap.classList.contains('select2-search--hide')) {
				return;
			}
			field.focus();
		}, 0);
		});
</script>
<?php endif; ?>

<!-- @Nilesh@13102026## - digital twin page select2 search fix end -->
<script>
	// Match the browser tab to the visible screen name, and use Edit when an existing record is open.
	(function () {
		function cleanText(value) {
			return String(value || '').replace(/\s+/g, ' ').trim();
		}

		function companyName() {
			var welcome = document.querySelector('#m_header_menu span');
			var moduleName = document.getElementById('module_name_text');
			var text = welcome ? cleanText(welcome.textContent) : '';
			text = text.replace(/^Welcome\s+/i, '');
			if (moduleName) {
				text = cleanText(text.replace(moduleName.textContent, ''));
			}
			return text.replace(/^[-–]\s*/, '');
		}

		function nodeTitle(node) {
			var clone = node.cloneNode(true);
			var extra = clone.querySelectorAll('a, button, img, i, script');
			var index;
			for (index = 0; index < extra.length; index += 1) {
				extra[index].parentNode.removeChild(extra[index]);
			}
			return cleanText(clone.textContent);
		}

		function ignoredQueryKey(key) {
			var ignored = {
				module_id: true,
				plant_id: true,
				site_id: true,
				department_id: true,
				clear: true,
				type: true,
				page: true,
				offset: true,
				limit: true,
				view_type: true,
				tab: true
			};
			return !!ignored[key];
		}

		function editingRecord() {
			var params = new URLSearchParams(window.location.search);
			var editing = false;
			params.forEach(function (value, key) {
				if (editing || ignoredQueryKey(key) || value === '' || value === '0') {
					return;
				}
				if (key === 'id' || key.slice(-3) === '_id') {
					editing = true;
				}
			});
			return editing;
		}

		function withEditAction(name) {
			if (!editingRecord() || name.indexOf('Add ') !== 0) {
				return name;
			}
			return 'Edit ' + name.slice(4);
		}

		function screenTitle() {
			var main = document.querySelector('h1.main-page-title');
			var headings = document.querySelectorAll('h3.m-portlet__head-text');
			var activeTab = document.querySelector('.btn-twins.btn-success');
			var company = companyName();
			var index;
			var name;
			if (main) {
				name = nodeTitle(main);
				if (name !== '') {
					return name;
				}
			}
			for (index = 0; index < headings.length; index += 1) {
				name = nodeTitle(headings[index]);
				if (name === '' || name === company || name.length > 80) {
					continue;
				}
				return name;
			}
			if (!activeTab) {
				return '';
			}
			name = nodeTitle(activeTab);
			if (name === '' || name === company) {
				return '';
			}
			return name;
		}

		var title = withEditAction(screenTitle());
		if (title === '') {
			return;
		}
		document.title = title + ' | ' + <?= json_encode(APP_TITLE); ?>;
	})();
</script>
<script>
	// Hide the DataTables horizontal scrollbar when the columns already fit.
	(function () {
		var SLACK_LIMIT = 20;

		function scrollSlack(body, table) {
			return table.scrollWidth - body.clientWidth;
		}

		function scrollParts(body) {
			var head = body.parentNode.querySelector('.dataTables_scrollHead');
			return {
				table: body.querySelector('table'),
				headInner: head ? head.querySelector('.dataTables_scrollHeadInner') : null,
				headTable: head ? head.querySelector('table') : null
			};
		}

		function savedWidths(parts) {
			return {
				table: parts.table.style.width,
				headInner: parts.headInner ? parts.headInner.style.width : '',
				headPadding: parts.headInner ? parts.headInner.style.paddingRight : '',
				headTable: parts.headTable ? parts.headTable.style.width : ''
			};
		}

		function writeWidths(parts, width, paddingRight) {
			parts.table.style.width = width;
			if (!parts.headInner) {
				return;
			}
			parts.headInner.style.width = width;
			parts.headInner.style.paddingRight = paddingRight;
			if (parts.headTable) {
				parts.headTable.style.width = width;
			}
		}

		function restoreWidths(parts, saved) {
			parts.table.style.width = saved.table;
			if (!parts.headInner) {
				return;
			}
			parts.headInner.style.width = saved.headInner;
			parts.headInner.style.paddingRight = saved.headPadding;
			if (parts.headTable) {
				parts.headTable.style.width = saved.headTable;
			}
		}

		function setHorizontalScroll(body, hidden) {
			body.style.setProperty('overflow-x', hidden ? 'hidden' : 'auto', 'important');
		}

		function fitDataTableHorizontalScroll(wrapper) {
			var body = wrapper.querySelector('.dataTables_scrollBody');
			var parts;
			var saved;
			if (!body || !body.clientWidth) {
				return;
			}
			parts = scrollParts(body);
			if (!parts.table) {
				return;
			}
			if (scrollSlack(body, parts.table) <= 1) {
				setHorizontalScroll(body, true);
				return;
			}
			if (scrollSlack(body, parts.table) > SLACK_LIMIT) {
				setHorizontalScroll(body, false);
				return;
			}
			saved = savedWidths(parts);
			writeWidths(parts, body.clientWidth + 'px', '0px');
			if (scrollSlack(body, parts.table) > SLACK_LIMIT) {
				restoreWidths(parts, saved);
				setHorizontalScroll(body, false);
				return;
			}
			setHorizontalScroll(body, true);
		}

		function fitFromTable(table) {
			var wrapper = table && table.closest ? table.closest('.dataTables_wrapper') : null;
			if (!wrapper) {
				return;
			}
			window.requestAnimationFrame(function () {
				fitDataTableHorizontalScroll(wrapper);
			});
		}

		$(document).on('draw.dt', function (event) {
			fitFromTable(event.target);
		});

		$(window).on('resize', function () {
			$('.dataTables_scrollBody').each(function () {
				fitFromTable(this.querySelector('table'));
			});
		});
	})();
</script>
<style>
	/* // @shiv-shankar - UI change keeping list pagination compact and wrapping page buttons inside the footer */
	.sf-dt-footer {
		max-width: 100% !important;
		height: auto !important;
		min-height: 0 !important;
		box-sizing: border-box !important;
		justify-content: flex-start !important;
		align-content: flex-start !important;
	}
	.sf-dt-footer__meta,
	.sf-dt-footer .dataTables_length,
	.sf-dt-footer .dataTables_info,
	.sf-dt-footer .dataTables_paginate {
		flex: 0 0 auto !important;
		height: auto !important;
		min-height: 0 !important;
	}
	.sf-dt-footer .dataTables_paginate,
	.sf-dt-footer .dataTables_paginate > span,
	.sf-dt-footer .dataTables_paginate ul.pagination {
		display: flex !important;
		flex-wrap: wrap !important;
		align-items: center !important;
		align-content: flex-start !important;
		max-width: 100% !important;
		white-space: normal !important;
		box-sizing: border-box !important;
		row-gap: 8px !important;
		column-gap: 6px !important;
		float: none !important;
	}
	.sf-dt-footer .dataTables_paginate li.paginate_button,
	.sf-dt-footer .dataTables_paginate .paginate_button,
	.sf-dt-footer .dataTables_paginate .ellipsis {
		flex: 0 0 auto !important;
		float: none !important;
	}
	@media (max-width: 991px) {
		.sf-dt-footer {
			flex-direction: column !important;
			align-items: flex-start !important;
			justify-content: flex-start !important;
			gap: 12px !important;
		}
		.sf-dt-footer__meta {
			display: flex !important;
			flex-direction: column !important;
			align-items: flex-start !important;
			justify-content: flex-start !important;
			align-content: flex-start !important;
			gap: 8px !important;
			width: 100% !important;
			height: auto !important;
		}
		.sf-dt-footer .dataTables_info {
			padding-left: 0 !important;
			margin: 0 !important;
		}
		.sf-dt-footer .dataTables_info::before {
			display: none !important;
		}
		.sf-dt-footer .dataTables_paginate {
			width: 100% !important;
			margin: 0 !important;
			justify-content: flex-start !important;
		}
		.sf-dt-footer .dataTables_paginate > span {
			display: contents !important;
		}
	}
</style>