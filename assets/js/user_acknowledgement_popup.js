(function () {
    if (!window.jQuery || typeof site_url === 'undefined') {
        return;
    }

    var cfg = window.DFOS_ACK || {};
    var acknowledgementId = 0;
    var $overlay = $('#ackPopupOverlay');
    var $title = $('#ackPopupTitle');
    var $desc = $('#ackPopupDesc');
    var $checkbox = $('#ackPopupCheckbox');
    var $checkboxLabel = $('#ackPopupCheckboxLabel');
    var $submit = $('#ackPopupSubmit');

    if (!cfg.userId || !cfg.token || !$overlay.length) {
        return;
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function ackHeaders() {
        return {
            Authorization: cfg.token
        };
    }

    function openPopup(row) {
        acknowledgementId = parseInt(row.id, 10) || 0;
        if (acknowledgementId < 1) {
            return;
        }

        $title.html(escapeHtml(row.acknowlegment_title));
        $desc.html(escapeHtml(row.acknowlegment_description));
        $checkboxLabel.html(escapeHtml(row.acknowlegment_checkbox_title || 'I acknowledge that I have read this notice.'));
        $submit.text(row.acknowlegment_button_title ? String(row.acknowlegment_button_title) : 'Continue');
        $checkbox.prop('checked', false);
        $submit.prop('disabled', true);
        $overlay.addClass('is-open').attr('aria-hidden', 'false');
        $('body').addClass('ack-popup-open');
    }

    function closePopup() {
        $overlay.removeClass('is-open').attr('aria-hidden', 'true');
        $('body').removeClass('ack-popup-open');
    }

    function checkStatus() {
        $.ajax({
            url: site_url + 'api/v4/user/acknowledgement/status/check',
            type: 'POST',
            dataType: 'json',
            headers: ackHeaders(),
            data: {
                user_id: cfg.userId
            },
            success: function (response) {
                if (!response || response.is_acknowledged !== false || !response.Root) {
                    return;
                }
                openPopup(response.Root);
            }
        });
    }

    function submitAcknowledgement() {
        if (acknowledgementId < 1 || !$checkbox.is(':checked')) {
            return;
        }

        $submit.prop('disabled', true);
        $.ajax({
            url: site_url + 'api/v4/user/acknowledgement/update',
            type: 'POST',
            dataType: 'json',
            headers: ackHeaders(),
            data: {
                user_id: cfg.userId,
                acknowledgement_id: acknowledgementId,
                activity_status: 1
            },
            success: function (response) {
                if (response && response.status === 'success') {
                    closePopup();
                    return;
                }
                $submit.prop('disabled', false);
            },
            error: function () {
                $submit.prop('disabled', false);
            }
        });
    }

    $checkbox.on('change', function () {
        $submit.prop('disabled', !$checkbox.is(':checked'));
    });
    $submit.on('click', submitAcknowledgement);

    checkStatus();
})();
