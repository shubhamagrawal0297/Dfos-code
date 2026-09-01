(function () {
    if (!window.jQuery || typeof site_url === 'undefined') {
        return;
    }

    var queue = [];
    var overlay = null;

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

    function markViewed(id, action) {
        $.ajax({
            type: 'POST',
            url: site_url + 'api/announcement/mark-viewed',
            dataType: 'json',
            data: {
                announcement_id: id,
                action: action
            }
        });
    }

    function closeOverlay() {
        if (overlay) {
            overlay.remove();
            overlay = null;
        }
        document.body.classList.remove('ann-popup-open');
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
            showNext();
        });
        overlay.on('click', '.ann-popup__cta', function () {
            markViewed(item.id, 'clicked_cta');
        });

        $('body').append(overlay);
        document.body.classList.add('ann-popup-open');
    }

    $(function () {
        $.ajax({
            type: 'GET',
            url: site_url + 'api/announcement/pending',
            dataType: 'json',
            success: function (data) {
                if (!$.isArray(data) || !data.length) {
                    return;
                }
                queue = data;
                showNext();
            }
        });
    });
})();
