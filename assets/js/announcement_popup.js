(function () {
    if (!window.jQuery || typeof site_url === 'undefined') {
        return;
    }

    var queue = [];
    var overlay = null;
    var listById = {};
    var dropdown = null;
    var cfg = window.DFOS_ANN || {};

    function popupSizeClass(size) {
        if (size === 'small' || size === 'large' || size === 'fullscreen') {
            return 'ann-popup--' + size;
        }
        return 'ann-popup--medium';
    }

    function youtubeId(url) {
        var str = String(url || '');
        var patterns = [
            /youtu\.be\/([A-Za-z0-9_-]{6,})/,
            /youtube\.com\/embed\/([A-Za-z0-9_-]{6,})/,
            /youtube\.com\/shorts\/([A-Za-z0-9_-]{6,})/,
            /youtube\.com\/live\/([A-Za-z0-9_-]{6,})/,
            /youtube\.com\/v\/([A-Za-z0-9_-]{6,})/,
            /[?&]v=([A-Za-z0-9_-]{6,})/
        ];
        var i;
        for (i = 0; i < patterns.length; i++) {
            var match = str.match(patterns[i]);
            if (match) {
                return match[1];
            }
        }
        return '';
    }

    function vimeoId(url) {
        var match = String(url || '').match(/vimeo\.com\/(?:video\/)?(\d+)/);
        return match ? match[1] : '';
    }

    function shouldAutoplay(item) {
        return Number(item.autoplay) === 1;
    }

    function mediaHtml(item) {
        var types = item.content_type_arr || [];
        var html = '';
        var autoplay = shouldAutoplay(item);
        if (types.indexOf('image') !== -1 && item.image_url) {
            html += '<img class="ann-popup__image" src="' + item.image_url + '" alt="">';
        }
        if (types.indexOf('video') !== -1 && item.video_url) {
            var yt = youtubeId(item.video_url);
            if (item.video_type === 'youtube' || yt) {
                if (yt) {
                    html += '<div class="ann-popup__video" data-youtube-id="' + yt + '" data-autoplay="' + (autoplay ? '1' : '0') + '"></div>';
                }
            } else if (item.video_type === 'vimeo') {
                var vim = vimeoId(item.video_url);
                if (vim) {
                    html += '<div class="ann-popup__video"><iframe src="https://player.vimeo.com/video/' + vim + (autoplay ? '?autoplay=1&muted=1' : '') + '" allowfullscreen></iframe></div>';
                }
            } else {
                html += '<video class="ann-popup__video-el" src="' + item.video_url + '" controls' + (autoplay ? ' autoplay muted playsinline' : '') + '></video>';
            }
        }
        if (types.indexOf('pdf') !== -1 && item.pdf_url) {
            html += '<div class="ann-popup__pdf"><iframe src="' + item.pdf_url + '" title="PDF"></iframe></div>';
            html += '<a class="ann-popup__pdf-link" href="' + item.pdf_url + '" target="_blank" rel="noopener">Open PDF</a>';
        }
        return html;
    }

    function mountYoutubeFrames(root) {
        root.find('[data-youtube-id]').each(function () {
            var videoId = $(this).attr('data-youtube-id');
            if (!videoId) {
                return;
            }
            var autoplay = $(this).attr('data-autoplay') === '1';
            var iframe = document.createElement('iframe');
            iframe.src = 'https://www.youtube.com/embed/' + videoId + '?rel=0&modestbranding=1&playsinline=1' + (autoplay ? '&autoplay=1&mute=1' : '');
            iframe.title = 'YouTube video';
            iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
            iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
            iframe.setAttribute('allowfullscreen', '');
            this.appendChild(iframe);
        });
    }

    function postAnnouncement(path, data) {
        $.ajax({
            type: 'POST',
            url: site_url + path,
            dataType: 'json',
            data: data
        });
    }

    function markViewed(id, action) {
        postAnnouncement('api/announcement/mark-viewed', {
            announcement_id: id,
            action: action
        });
    }

    function rememberShown(id) {
        postAnnouncement('api/announcement/remember', {
            announcement_id: id
        });
    }

    function closeOverlay() {
        if (overlay) {
            overlay.remove();
            overlay = null;
        }
        document.body.classList.remove('ann-popup-open');
    }

    function removeFromHeaderIfOnce(item) {
        if (!item || item.show_frequency !== 'once') {
            return;
        }
        delete listById[String(item.id)];
        var items = [];
        Object.keys(listById).forEach(function (id) {
            items.push(listById[id]);
        });
        renderHeaderList(items);
    }

    function showNext() {
        closeOverlay();
        if (!queue.length) {
            return;
        }
        renderPopup(queue.shift());
    }

    function renderPopup(item) {
        var types = item.content_type_arr || [];
        var description = types.indexOf('text') !== -1 ? (item.description || '') : '';
        var cta = item.cta_label && item.cta_url
            ? '<a class="ann-popup__cta" href="' + item.cta_url + '" target="_blank" rel="noopener">' + $('<div>').text(item.cta_label).html() + '</a>'
            : '';
        var closeLabel = item.button_label || 'Got it';

        rememberShown(item.id);
        overlay = $('<div class="ann-popup-overlay"></div>');
        overlay.html(
            '<div class="ann-popup ' + popupSizeClass(item.popup_size) + '">' +
                '<div class="ann-popup__inner">' +
                    mediaHtml(item) +
                    '<h3 class="ann-popup__title"></h3>' +
                    (description ? '<p class="ann-popup__desc"></p>' : '') +
                    '<div class="ann-popup__actions">' + cta +
                        '<button type="button" class="ann-popup__close-btn"></button>' +
                    '</div>' +
                '</div>' +
            '</div>'
        );
        overlay.find('.ann-popup__title').text(item.title || '');
        overlay.find('.ann-popup__desc').text(description);
        overlay.find('.ann-popup__close-btn').text(closeLabel);
        mountYoutubeFrames(overlay);

        overlay.on('click', '.ann-popup__close-btn', function () {
            markViewed(item.id, 'seen');
            removeFromHeaderIfOnce(item);
            showNext();
        });
        overlay.on('click', '.ann-popup__cta', function () {
            markViewed(item.id, 'clicked_cta');
        });

        $('body').append(overlay);
        document.body.classList.add('ann-popup-open');
    }

    function showInstant(item) {
        if (!item) {
            return;
        }
        queue = queue.filter(function (queued) {
            return Number(queued.id) !== Number(item.id);
        });
        closeOverlay();
        renderPopup(item);
    }

    function currentModuleId() {
        try {
            var params = new URLSearchParams(window.location.search);
            return params.get('module_id') || '';
        } catch (e) {
            return '';
        }
    }

    function isHomeDashboard() {
        var path = (window.location.pathname || '').replace(/\/+/g, '/');
        return /\/admin\/dashboard(\/new)?\/?$/.test(path);
    }

    function selectedModuleId() {
        var fromUrl = currentModuleId();
        if (fromUrl && Number(fromUrl) > 0) {
            return fromUrl;
        }
        if (cfg.modulePopupId && Number(cfg.modulePopupId) > 0) {
            return String(cfg.modulePopupId);
        }
        if (cfg.sessionModuleId && Number(cfg.sessionModuleId) > 0) {
            return String(cfg.sessionModuleId);
        }
        return '';
    }

    function contextQuery() {
        if (isHomeDashboard()) {
            return 'scope=home';
        }
        var moduleId = selectedModuleId();
        if (moduleId) {
            return 'scope=current&module_id=' + encodeURIComponent(moduleId);
        }
        return 'scope=home';
    }

    function pendingQuery() {
        if (isHomeDashboard()) {
            return 'scope=home';
        }
        var moduleId = selectedModuleId();
        if (moduleId) {
            return 'scope=current&module_id=' + encodeURIComponent(moduleId);
        }
        return '';
    }

    function ensureDropdown() {
        if (dropdown && dropdown.length) {
            return dropdown;
        }
        dropdown = $('<div class="ann-header-dropdown" id="annHeaderDropdown"></div>');
        $('body').append(dropdown);
        return dropdown;
    }

    function positionDropdown() {
        var $btn = $('#annHeaderToggle');
        var $dd = ensureDropdown();
        if (!$btn.length || !$dd.length) {
            return;
        }
        var offset = $btn.offset() || { top: 0, left: 0 };
        var top = offset.top + $btn.outerHeight() + 10;
        var left = offset.left + $btn.outerWidth() - $dd.outerWidth();
        if (left < 12) {
            left = 12;
        }
        $dd.css({
            position: 'absolute',
            top: top + 'px',
            left: left + 'px',
            right: 'auto'
        });
    }

    function renderHeaderList(items) {
        var $item = $('#annHeaderItem');
        var $dd = ensureDropdown();
        if (!$item.length) {
            return;
        }
        $item.show();
        $dd.empty();
        $dd.append('<div class="ann-header-dropdown__title">Announcements</div>');
        if (!items.length) {
            $dd.append(
                '<div class="ann-header-dropdown__empty">' +
                    '<span class="ann-header-dropdown__empty-title">No Announcement</span>' +
                    '<span class="ann-header-dropdown__empty-text">There are no announcements for you right now.</span>' +
                '</div>'
            );
            return;
        }
        items.forEach(function (ann) {
            var $btn = $('<button type="button" class="ann-header-dropdown__item"></button>');
            $btn.attr('data-id', ann.id);
            $btn.append($('<span class="ann-header-dropdown__name"></span>').text(ann.title || 'Announcement'));
            $btn.append($('<span class="ann-header-dropdown__meta"></span>').text(ann.is_module ? 'Module announcement' : 'Home announcement'));
            $dd.append($btn);
        });
    }

    function closeDropdown() {
        if (dropdown) {
            dropdown.removeClass('is-open');
        }
    }

    function fetchList() {
        $.ajax({
            type: 'GET',
            url: site_url + 'api/announcement/list?' + contextQuery(),
            dataType: 'json',
            success: function (data) {
                var items = $.isArray(data) ? data : [];
                listById = {};
                items.forEach(function (ann) {
                    listById[String(ann.id)] = ann;
                });
                renderHeaderList(items);
            },
            error: function () {
                listById = {};
                renderHeaderList([]);
            }
        });
    }

    function fetchPending() {
        if (cfg.autoPopup === false) {
            return;
        }
        var query = pendingQuery();
        if (!query) {
            return;
        }
        $.ajax({
            type: 'GET',
            url: site_url + 'api/announcement/pending?' + query,
            dataType: 'json',
            success: function (data) {
                if (!$.isArray(data) || !data.length) {
                    return;
                }
                queue = data;
                if (!overlay) {
                    showNext();
                }
            }
        });
    }

    $(function () {
        renderHeaderList([]);
        fetchList();
        fetchPending();

        $(document).on('click', '#annHeaderToggle', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var $dd = ensureDropdown();
            $dd.toggleClass('is-open');
            if ($dd.hasClass('is-open')) {
                positionDropdown();
            }
        });
        $(document).on('click', '#annHeaderDropdown .ann-header-dropdown__item', function (e) {
            e.preventDefault();
            e.stopPropagation();
            closeDropdown();
            showInstant(listById[String($(this).attr('data-id'))]);
        });
        $(document).on('click', function (e) {
            if ($(e.target).closest('#annHeaderItem, #annHeaderDropdown').length) {
                return;
            }
            closeDropdown();
        });
    });
})();
