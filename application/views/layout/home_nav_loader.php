<?php
$home_loader_image = site_url('assets/css/loading.svg');
?>
<style>
	#home_nav_loader {
		display: none;
		width: 100%;
		height: 100%;
		position: fixed;
		top: 0;
		left: 0;
		background: rgba(0, 0, 0, .5) url('<?= htmlspecialchars($home_loader_image, ENT_QUOTES, 'UTF-8'); ?>') no-repeat center center;
		z-index: 100000;
	}
</style>
<div id="home_nav_loader" role="status" aria-label="Loading" aria-hidden="true"></div>
<script>
	(function () {
		var storageKey = 'dfosHomeLoading';
		var loader = document.getElementById('home_nav_loader');

		function canUseSessionStorage() {
			try {
				return !!window.sessionStorage;
			} catch (error) {
				void error;
				return false;
			}
		}

		function isHomeLoading() {
			if (!canUseSessionStorage()) {
				return false;
			}
			return sessionStorage.getItem(storageKey) === '1';
		}

		function setHomeLoading() {
			if (!canUseSessionStorage()) {
				return;
			}
			sessionStorage.setItem(storageKey, '1');
		}

		function clearHomeLoading() {
			if (!canUseSessionStorage()) {
				return;
			}
			sessionStorage.removeItem(storageKey);
		}

		function showHomeLoader() {
			if (!loader) {
				return;
			}
			loader.style.display = 'block';
			loader.setAttribute('aria-hidden', 'false');
		}

		function hideHomeLoader() {
			if (!loader) {
				return;
			}
			loader.style.display = 'none';
			loader.setAttribute('aria-hidden', 'true');
		}

		function homeLinkFromEvent(event) {
			var target = event.target;
			if (!target) {
				return null;
			}
			if (target.nodeType !== 1) {
				target = target.parentElement;
			}
			if (!target || typeof target.closest !== 'function') {
				return null;
			}
			return target.closest('a.header-home-btn');
		}

		if (isHomeLoading()) {
			showHomeLoader();
		}

		window.addEventListener('load', function () {
			if (!isHomeLoading()) {
				return;
			}
			clearHomeLoading();
			hideHomeLoader();
		});

		window.addEventListener('pageshow', function (event) {
			if (!event.persisted) {
				return;
			}
			clearHomeLoading();
			hideHomeLoader();
		});

		document.addEventListener('click', function (event) {
			var link = homeLinkFromEvent(event);
			if (!link || event.defaultPrevented) {
				return;
			}
			if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
				return;
			}
			setHomeLoading();
			showHomeLoader();
		});
	})();
</script>
