<script>
//@mitesh@20072026#TTM_Search - TTM quick search JS: sync URL, Search/Clear, live value for AJAX (no URL fallback after clear)
(function() {
	function syncActivityQuickSearchActions() {
		var $wrap = $('.activity-quick-search-wrap');
		var $input = $('#activityQuickSearch');
		if (!$wrap.length || !$input.length) {
			return;
		}
		var hasVal = $.trim($input.val()) !== '';
		var urlGs = '';
		try {
			urlGs = $.trim(new URLSearchParams(window.location.search).get('general_search') || '');
		} catch (e) {}
		$wrap.toggleClass('has-value', hasVal);
		$wrap.toggleClass('is-searched', hasVal && urlGs !== '');
	}

	//@mitesh@20072026#TTM_Search - Live input only (not URL) so Clear empties request correctly
	function getTtmGeneralSearchForRequest() {
		/* Always use the live input value. Never fall back to the URL here —
		   that re-applied the old term after Clear and made AJAX look like a no-op. */
		if (typeof getActivityGeneralSearchValue === 'function') {
			return getActivityGeneralSearchValue();
		}
		if (!$('#activityQuickSearch').length) {
			return '';
		}
		return $.trim($('#activityQuickSearch').val());
	}

	function appendGeneralSearchToUrl(queryString, generalSearch) {
		if (generalSearch) {
			queryString += (queryString ? '&' : '') + 'general_search=' + encodeURIComponent(generalSearch);
		}
		return queryString;
	}

	$(function() {
		/* One-time hydrate from URL on first paint only */
		var gs = '';
		try {
			gs = $.trim(new URLSearchParams(window.location.search).get('general_search') || '');
		} catch (e) {}
		if (gs && $('#activityQuickSearch').length) {
			$('#activityQuickSearch').val(gs);
		}
		syncActivityQuickSearchActions();
	});

	$(document).on('click', '#activityQuickSearchClear', function(e) {
		e.preventDefault();
		e.stopPropagation();
		$('#activityQuickSearch').val('').data('prevQuickSearch', '');
		syncActivityQuickSearchActions();
		$('.loadMore').attr('rel', 0);
		if (typeof applyActivityQuickSearch === 'function') {
			applyActivityQuickSearch();
		} else if (typeof searchFilter === 'function') {
			searchFilter();
		}
	});

	$(document).on('click', '#activityQuickSearchSubmit', function(e) {
		e.preventDefault();
		if (typeof applyActivityQuickSearch === 'function') {
			applyActivityQuickSearch();
		}
	});

	$(document).on('keydown', '#activityQuickSearch', function(e) {
		if (e.key === 'Enter' || e.keyCode === 13) {
			e.preventDefault();
			if (typeof applyActivityQuickSearch === 'function') {
				applyActivityQuickSearch();
			}
		}
	});

	window.syncActivityQuickSearchActions = syncActivityQuickSearchActions;
	window.getTtmGeneralSearchForRequest = getTtmGeneralSearchForRequest;
	window.appendGeneralSearchToUrl = appendGeneralSearchToUrl;
})();
</script>
