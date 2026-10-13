<script>
	(function () {
		var storageKey = 'dfosHomeLoading';
		var loader = document.getElementById('loading_ajax');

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
		}

		function hideHomeLoader() {
			if (!loader) {
				return;
			}
			loader.style.display = 'none';
		}

		function isCompanyListPage() {
			var path = window.location.pathname || '';
			return /\/admin\/company\/list\/?$/.test(path);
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

		if (!isCompanyListPage()) {
			hideHomeLoader();
			return;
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
