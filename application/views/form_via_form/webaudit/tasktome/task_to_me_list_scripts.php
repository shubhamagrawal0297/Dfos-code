<script>
(function() {
    var listRowSelector = '.<?= htmlspecialchars($list_row_class ?? 'nc_list', ENT_QUOTES, 'UTF-8') ?>';
    var filterAjaxUrl = '<?= site_url($filter_ajax_path ?? '') ?>';
    var ajaxExtraData = <?= json_encode(isset($ajax_extra_data) && is_array($ajax_extra_data) ? $ajax_extra_data : []) ?>;

    $(function() {
        if (typeof syncTtmFilterStatusFromActiveChip === 'function') {
            syncTtmFilterStatusFromActiveChip();
        }
        <?php if (isset($_GET['clearfilter']) && $_GET['clearfilter'] == 1) { ?>
        if (typeof showClearFilterButton === 'function') {
            showClearFilterButton();
        } else {
            $('#clear_filter').css('display', 'inline-flex');
        }
        <?php } ?>
        var formDataArray = $('#filter').serializeArray();
        if (typeof hideClearButton === 'function') {
            hideClearButton(formDataArray);
        }
        scheduleCardTitleMarqueeRefresh(document.querySelector(listRowSelector));
        refreshCardDynamicAnswersCollapse(document.querySelector(listRowSelector));
    });

    $(document).on('click', '.status-filter-btn', function() {
        $('.status-filter-btn').removeClass('active');
        $(this).addClass('active');
    });

    function searchFilter() {
        var filter_search = $('.search_filter').val();
        if (filter_search !== undefined || filter_search !== '') {
            $('.loadMore').attr('rel', 0);
        }
        formList();
    }

    var isLoading = false;
    var hasMoreData = <?= json_encode(!empty($is_more_data)) ?>;
    var xhr;

    function _shimmerLoadingMessageHTML(message) {
        return '<div class="col-12 shimmer-loading-message-col">'
            + '<div class="shimmer-loading-message" role="status" aria-live="polite">'
            +   '<span class="shimmer-loading-message__text">' + message + '</span>'
            +   '<span class="shimmer-loading-message__dots" aria-hidden="true"><span></span><span></span><span></span></span>'
            + '</div></div>';
    }

    function _shimmerCardHTML() {
        return '<div class="col-md-6 shimmer-card-col">'
            + '<div class="shimmer-card">'
            +   '<div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">'
            +     '<div class="sh sh-icon"></div>'
            +     '<div class="sh sh-title" style="flex:1;height:16px;"></div>'
            +     '<div class="sh sh-badge"></div>'
            +   '</div>'
            +   '<div class="sh sh-ticket"></div>'
            +   '<div class="sh-divider"></div>'
            +   '<div style="display:flex;gap:14px;">'
            +     '<div style="flex:1;display:flex;flex-direction:column;gap:14px;">'
            +       '<div class="sh sh-meta"></div>'
            +       '<div class="sh sh-meta"></div>'
            +       '<div class="sh sh-meta"></div>'
            +     '</div>'
            +   '</div>'
            +   '<div style="display:flex;justify-content:flex-end;margin-top:14px;padding-top:14px;border-top:1px solid #E5E7EB;">'
            +     '<div class="sh" style="width:90px;height:14px;border-radius:4px;"></div>'
            +   '</div>'
            + '</div></div>';
    }

    function showShimmer(count, message) {
        var html = '';
        if (message) {
            html += _shimmerLoadingMessageHTML(message);
        }
        for (var i = 0; i < count; i++) { html += _shimmerCardHTML(); }
        document.querySelector(listRowSelector).insertAdjacentHTML('beforeend', html);
    }

    function removeShimmers() {
        document.querySelectorAll('.shimmer-card-col, .shimmer-loading-message-col').forEach(function(el) { el.remove(); });
    }

    function formList() {
        if (isLoading) return;
        if (xhr && xhr.readyState !== 4) {
            xhr.abort();
        }

        var offset = $('.loadMore').attr('rel');
        if (offset == 0) {
            document.querySelector(listRowSelector).innerHTML = '';
        }

        isLoading = true;
        showShimmer(
            offset == 0 ? 4 : 2,
            offset == 0 ? 'Loading records' : 'Loading more records'
        );

        var formDataArray = $('#filter').serializeArray();
        var formDataObject = {};
        $.each(formDataArray, function(index, item) {
            if (item.name === 'clearfilter') {
                return;
            }
            formDataObject[item.name] = item.value;
        });

        //@mitesh@20072026#TTM_Search - Include listing quick search in AJAX list reload (independent of modal filter)
        var generalSearch = typeof getTtmGeneralSearchForRequest === 'function'
            ? getTtmGeneralSearchForRequest()
            : (typeof getActivityGeneralSearchValue === 'function' ? getActivityGeneralSearchValue() : '');

        var queryString = $.param(formDataObject);
        if (typeof appendGeneralSearchToUrl === 'function') {
            queryString = appendGeneralSearchToUrl(queryString, generalSearch);
        } else if (generalSearch) {
            //@mitesh@20072026#TTM_Search - Persist general_search in URL separately from modal filter params
            queryString += (queryString ? '&' : '') + 'general_search=' + encodeURIComponent(generalSearch);
        }
        // Keep clearfilter=1 in URL only when modal filters are active (so Clear Filter stays visible on reload)
        var hasModalFilter = false;
        if (typeof hasActivityModalFilterFields === 'function' && typeof getActivityFilledFilterFields === 'function') {
            hasModalFilter = hasActivityModalFilterFields(getActivityFilledFilterFields(formDataArray));
        } else {
            ['checksheet_name','ticket_no','main_answer','auditor_name','resource_name','unique_no','area','line','audit_from_date','audit_to_date'].forEach(function(k) {
                if (formDataObject[k]) hasModalFilter = true;
            });
        }
        if (hasModalFilter) {
            queryString += (queryString ? '&' : '') + 'clearfilter=1';
        }
        var newUrl = window.location.origin + window.location.pathname + (queryString ? '?' + queryString : '');
        window.history.pushState({ path: newUrl }, '', newUrl);

        if (typeof syncActivityQuickSearchActions === 'function') {
            syncActivityQuickSearchActions();
        }

        var postData = $.extend({ offset: offset, filter: formDataObject, general_search: generalSearch, newUrl: newUrl }, ajaxExtraData);
        if (typeof withTtmCsrfToken === 'function') {
            postData = withTtmCsrfToken(postData);
        }

        xhr = $.ajax({
            type: 'POST',
            global: false,
            url: filterAjaxUrl,
            data: postData, //@mitesh@20072026#TTM_Search - Send general_search with list AJAX (separate from modal filter)
            success: function(data) {
                $("#loading_ajax").hide();
                if (typeof makeFilterBtnActive === 'function') {
                    makeFilterBtnActive();
                }
                data = JSON.parse(data);
                removeShimmers();
                document.querySelector(listRowSelector).insertAdjacentHTML('beforeend', data.view);
                var listRoot = document.querySelector(listRowSelector);
                if (typeof scheduleCardTitleMarqueeRefresh === 'function') {
                    scheduleCardTitleMarqueeRefresh(listRoot);
                }
                if (typeof refreshCardDynamicAnswersCollapse === 'function') {
                    refreshCardDynamicAnswersCollapse(listRoot);
                }

                $('.loadMore').attr('rel', data.offset);
                if (!data.is_more_data) {
                    $('.loadMore').hide();
                    hasMoreData = false;
                } else {
                    $('.loadMore').show();
                    hasMoreData = true;
                }
                isLoading = false;
                $('#exampleModal').modal('hide');
                if (formDataObject) {
                    if (typeof showClearFilterButton === 'function') {
                        showClearFilterButton();
                    } else {
                        $('#clear_filter').css('display', 'inline-flex');
                    }
                }
                if (typeof hideClearButton === 'function') {
                    hideClearButton(formDataArray);
                }
            },
            error: function() {
                $("#loading_ajax").hide();
                removeShimmers();
                isLoading = false;
            }
        });
    }

    window.searchFilter = searchFilter;
    window.formList = formList;

    $(function() {
        var sentinel = document.getElementById('scrollSentinel');
        if (!sentinel || !window.IntersectionObserver) return;
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting && hasMoreData && !isLoading) {
                    formList();
                }
            });
        }, { rootMargin: '300px 0px' });
        observer.observe(sentinel);
    });

    window.addEventListener('pageshow', function(event) {
        if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
            var filter_status = $('.search_filter').val();
            if (filter_status == 2) {
                searchFilter();
                $('.search_filter').val(filter_status).trigger('change');
            }
        }
    });

    var cardTitleMarqueeResizeTimer;
    $(window).on('resize', function() {
        clearTimeout(cardTitleMarqueeResizeTimer);
        cardTitleMarqueeResizeTimer = setTimeout(function() {
            if (typeof scheduleCardTitleMarqueeRefresh === 'function') {
                scheduleCardTitleMarqueeRefresh();
            }
            if (typeof refreshCardDynamicAnswersCollapse === 'function') {
                refreshCardDynamicAnswersCollapse();
            }
        }, 150);
    });

    function refreshCardTitleMarquee(scope) {
        var root = scope || document;
        root.querySelectorAll('.card-title-marquee').forEach(function(wrap) {
            var text = wrap.querySelector('.card-title-text');
            if (!text) return;
            wrap.classList.remove('is-overflow');
            text.style.removeProperty('--marquee-distance');
            text.style.removeProperty('animation-duration');
            text.style.transform = '';
            var overflowPx = text.scrollWidth - wrap.clientWidth;
            if (overflowPx > 2) {
                var distance = Math.ceil(overflowPx) + 8;
                wrap.classList.add('is-overflow');
                text.style.setProperty('--marquee-distance', '-' + distance + 'px');
                text.style.setProperty('animation-duration', Math.max(8, Math.min(18, distance / 28 + 6)) + 's');
            }
        });
    }

    function scheduleCardTitleMarqueeRefresh(scope) {
        refreshCardTitleMarquee(scope);
        requestAnimationFrame(function() {
            refreshCardTitleMarquee(scope);
        });
    }

    var CARD_ANSWER_VISIBLE_COUNT = 4;
    function refreshCardDynamicAnswersCollapse(scope) {
        var root = scope || document;
        root.querySelectorAll('.card-dynamic-answers-wrap').forEach(function(wrap) {
            var panel = wrap.querySelector('.card-dynamic-answers-panel');
            var btn = wrap.querySelector('.card-view-more-btn');
            if (!panel || !btn) return;
            panel.classList.remove('is-collapsible', 'is-collapsed', 'is-expanded');
            wrap.classList.remove('is-collapsible', 'is-expanded');
            btn.hidden = true;
            btn.textContent = 'View more';
            var fields = panel.querySelectorAll(':scope > .card-stack-field');
            if (fields.length > CARD_ANSWER_VISIBLE_COUNT) {
                wrap.classList.add('is-collapsible');
                panel.classList.add('is-collapsible', 'is-collapsed');
                btn.hidden = false;
            }
        });
    }

    function toggleCardDynamicAnswers(btn, e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        var wrap = btn.closest('.card-dynamic-answers-wrap');
        if (!wrap || !wrap.classList.contains('is-collapsible')) return false;
        var panel = wrap.querySelector('.card-dynamic-answers-panel');
        if (!panel) return false;
        var isCollapsed = panel.classList.contains('is-collapsed');
        if (isCollapsed) {
            panel.classList.remove('is-collapsed');
            panel.classList.add('is-expanded');
            wrap.classList.add('is-expanded');
            btn.textContent = 'View less';
        } else {
            panel.classList.add('is-collapsed');
            panel.classList.remove('is-expanded');
            wrap.classList.remove('is-expanded');
            btn.textContent = 'View more';
        }
        return false;
    }

    function copyAuditId(btn) {
        var value = btn.getAttribute('data-copy-value');
        var tooltip = btn.querySelector('.copy-tooltip');
        navigator.clipboard.writeText(value).then(function() {
            btn.classList.add('copied');
            if (tooltip) tooltip.textContent = 'Copied!';
            setTimeout(function() {
                btn.classList.remove('copied');
                if (tooltip) tooltip.textContent = 'Copy';
            }, 2000);
        }).catch(function() {
            var ta = document.createElement('textarea');
            ta.value = value;
            ta.style.cssText = 'position:fixed;opacity:0;pointer-events:none;';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        });
    }

    window.scheduleCardTitleMarqueeRefresh = scheduleCardTitleMarqueeRefresh;
    window.refreshCardDynamicAnswersCollapse = refreshCardDynamicAnswersCollapse;
    window.toggleCardDynamicAnswers = toggleCardDynamicAnswers;
    window.copyAuditId = copyAuditId;
})();
</script>
