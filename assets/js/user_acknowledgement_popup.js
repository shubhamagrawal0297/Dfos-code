(function () {
    if (!window.jQuery || typeof site_url === 'undefined') {
        return;
    }

    var cfg = window.DFOS_ACK || {};
    var acknowledgementId = 0;
    var isSubmitting = false;
    var $overlay = $('#ackPopupOverlay');
    var $title = $('#ackPopupTitle');
    var $desc = $('#ackPopupDesc');
    var $checkbox = $('#ackPopupCheckbox');
    var $checkboxLabel = $('#ackPopupCheckboxLabel');
    var $submit = $('#ackPopupSubmit');

    if (!cfg.userId || !cfg.token || !$overlay.length) {
        return;
    }

    function ackDisplayText(value) {
        if (value === null || typeof value === 'undefined') {
            return '';
        }
        return String(value);
    }

    function ackHeaders() {
        return {
            Authorization: cfg.token
        };
    }

    function extractJsonObject(raw) {
        if (typeof raw !== 'string') {
            return null;
        }
        raw = raw.replace(/^\uFEFF/, '').trim();
        if (raw === '') {
            return null;
        }
        try {
            return JSON.parse(raw);
        } catch (e) {
            var start = raw.indexOf('{');
            var end = raw.lastIndexOf('}');
            if (start === -1 || end <= start) {
                return null;
            }
            try {
                return JSON.parse(raw.substring(start, end + 1));
            } catch (e2) {
                return null;
            }
        }
    }

    function parseAckPayload(payload, jqXhr) {
        if (payload && typeof payload === 'object' && !$.isArray(payload) && typeof payload.status !== 'undefined') {
            return payload;
        }
        if (jqXhr && jqXhr.responseJSON && typeof jqXhr.responseJSON === 'object') {
            return jqXhr.responseJSON;
        }
        return extractJsonObject((jqXhr && jqXhr.responseText) ? jqXhr.responseText : payload);
    }

    function isAckSuccess(payload) {
        if (!payload) {
            return false;
        }
        if (payload.is_acknowledged === true || Number(payload.is_acknowledged) === 1) {
            return true;
        }
        var status = payload.status;
        return status === 'success' || status === true || Number(status) === 1;
    }

    function shouldRetryRequest(payload, jqXhr) {
        if (isAckSuccess(payload)) {
            return false;
        }
        var httpStatus = jqXhr ? jqXhr.status : 0;
        if (httpStatus === 200 && !payload) {
            return true;
        }
        return httpStatus === 0 || httpStatus === 403 || httpStatus === 419 || httpStatus === 429;
    }

    function getAckRow(root) {
        if (!root) {
            return null;
        }
        if (root.id) {
            return root;
        }
        if ($.isArray(root) && root[0] && root[0].id) {
            return root[0];
        }
        return null;
    }

    function syncSubmitButton() {
        var isBlocked = !$checkbox.is(':checked') || isSubmitting;
        $submit.toggleClass('is-disabled', isBlocked);
        $submit.attr('aria-disabled', isBlocked ? 'true' : 'false');
    }

    function openPopup(row) {
        acknowledgementId = parseInt(row.id, 10) || 0;
        if (acknowledgementId < 1) {
            return;
        }

        $title.text(ackDisplayText(row.acknowlegment_title));
        $desc.text(ackDisplayText(row.acknowlegment_description));
        $checkboxLabel.text(ackDisplayText(row.acknowlegment_checkbox_title) || 'I acknowledge that I have read this notice.');
        $submit.text(ackDisplayText(row.acknowlegment_button_title) || 'Continue');
        $checkbox.prop('checked', false);
        isSubmitting = false;
        syncSubmitButton();
        $overlay.addClass('is-open').attr('aria-hidden', 'false');
        $('body').addClass('ack-popup-open');
    }

    function closePopup() {
        isSubmitting = false;
        $overlay.removeClass('is-open').attr('aria-hidden', 'true');
        $('body').removeClass('ack-popup-open');
    }

    function unlockSubmit() {
        isSubmitting = false;
        syncSubmitButton();
    }

    function finishSubmit(payload, jqXhr) {
        if (isAckSuccess(parseAckPayload(payload, jqXhr))) {
            closePopup();
            return true;
        }
        return false;
    }

    function checkStatus() {
        $.ajax({
            url: site_url + 'api/v4/user/acknowledgement/status/check',
            type: 'POST',
            dataType: 'text',
            headers: ackHeaders(),
            data: {
                user_id: cfg.userId
            },
            success: function (raw, _status, jqXhr) {
                var response = parseAckPayload(raw, jqXhr);
                var row = response ? getAckRow(response.Root) : null;
                if (!response || response.is_acknowledged !== false || !row) {
                    return;
                }
                openPopup(row);
            }
        });
    }

    function postUpdate() {
        return $.ajax({
            url: site_url + 'api/v4/user/acknowledgement/update',
            type: 'POST',
            dataType: 'text',
            headers: ackHeaders(),
            data: {
                user_id: cfg.userId,
                acknowledgement_id: acknowledgementId,
                activity_status: 1
            }
        });
    }

    function handleUpdateResponse(raw, jqXhr, isRetry) {
        if (finishSubmit(raw, jqXhr)) {
            return;
        }
        if (!isRetry && shouldRetryRequest(parseAckPayload(raw, jqXhr), jqXhr)) {
            sendUpdate(true);
            return;
        }
        unlockSubmit();
    }

    function sendUpdate(isRetry) {
        postUpdate()
            .done(function (raw, _status, jqXhr) {
                handleUpdateResponse(raw, jqXhr, isRetry);
            })
            .fail(function (jqXhr) {
                handleUpdateResponse(null, jqXhr, isRetry);
            });
    }

    function submitAcknowledgement(event) {
        if (event) {
            event.preventDefault();
        }
        if (isSubmitting || acknowledgementId < 1 || !$checkbox.is(':checked')) {
            return;
        }

        isSubmitting = true;
        syncSubmitButton();
        sendUpdate(false);
    }

    $checkbox.on('change input click', syncSubmitButton);
    $submit.on('click', submitAcknowledgement);

    document.addEventListener('keydown', function (event) {
        if (!$overlay.hasClass('is-open')) {
            return;
        }
        if (event.key !== 'Escape' && event.which !== 27) {
            return;
        }
        event.preventDefault();
        event.stopPropagation();
    }, true);

    checkStatus();
})();
