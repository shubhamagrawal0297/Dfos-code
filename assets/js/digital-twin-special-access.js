(function () {
    var modal = document.getElementById('dtSpecialAccessModal');
    if (!modal || typeof jQuery === 'undefined') {
        return;
    }

    var $ = jQuery;
    var saveUrl = modal.getAttribute('data-save-url') || '';
    var countNode = document.getElementById('dtSpecialAccessCount');
    var meter = document.getElementById('dtSpecialAccessMeter');
    var meterValue = document.getElementById('dtSpecialAccessMeterValue');
    var toggleAll = document.getElementById('dtSpecialAccessToggleAll');
    var saveButton = document.getElementById('dtSpecialAccessSave');

    function accessBoxes() {
        return modal.querySelectorAll('[data-sa-key]');
    }

    function readStoredAccess(detail) {
        var raw = detail ? detail.special_access : null;
        if (!raw) {
            return {};
        }
        if (typeof raw === 'object') {
            return raw;
        }
        try {
            var parsed = JSON.parse(raw);
            if (parsed && typeof parsed === 'object') {
                return parsed;
            }
        } catch (error) {
            return {};
        }
        return {};
    }

    function isAccessOn(access, key) {
        return !!access && String(access[key]) === '1';
    }

    function paintMeter(on, total) {
        if (countNode) {
            countNode.textContent = on + ' of ' + total + ' enabled';
        }
        if (meter) {
            meter.style.setProperty('--sa-on', String(on));
        }
        if (meterValue) {
            meterValue.textContent = String(on);
        }
        if (toggleAll) {
            toggleAll.textContent = total > 0 && on === total ? 'Clear all' : 'Enable all';
        }
    }

    function paintAccess(access) {
        var boxes = accessBoxes();
        var on = 0;
        Array.prototype.forEach.call(boxes, function (box) {
            var enabled = isAccessOn(access, box.getAttribute('data-sa-key'));
            box.checked = enabled;
            if (enabled) {
                on += 1;
            }
        });
        paintMeter(on, boxes.length);
    }

    function enabledCount() {
        return modal.querySelectorAll('[data-sa-key]:checked').length;
    }

    // The action menu is moved to the page body before it opens, so the link is no longer inside the user row.
    function findItAdminRow(userId) {
        var detail = null;
        $('#sample_1').DataTable().rows().every(function () {
            var row = this.data();
            if (!detail && row && parseInt(row.user_id, 10) === userId && parseInt(row.user_role, 10) === 7) {
                detail = row;
            }
        });
        return detail;
    }

    $(document).on('click', '.dt-special-access', function (event) {
        event.preventDefault();
        var userId = parseInt(this.getAttribute('data-user-id'), 10);
        if (!userId || !$.fn.DataTable || !$.fn.DataTable.isDataTable('#sample_1')) {
            return;
        }

        var detail = findItAdminRow(userId);
        if (!detail) {
            return;
        }

        var name = String(detail.name || '').trim();
        var email = String(detail.email || '').trim();
        var initial = name !== '' ? name.charAt(0).toUpperCase() : 'I';
        document.getElementById('dtSpecialAccessUserId').value = String(userId);
        document.getElementById('dtSpecialAccessUser').textContent = name !== '' ? name : 'IT Admin';
        document.getElementById('dtSpecialAccessEmail').textContent = email;
        document.getElementById('dtSpecialAccessAvatar').textContent = initial;
        paintAccess(readStoredAccess(detail));
        if (saveButton) {
            saveButton.disabled = false;
            saveButton.textContent = 'Update';
        }
        $('#dtSpecialAccessModal').modal('show');
    });

    $(document).on('change', '#dtSpecialAccessForm [data-sa-key]', function () {
        paintMeter(enabledCount(), accessBoxes().length);
    });

    $(document).on('click', '#dtSpecialAccessToggleAll', function () {
        var boxes = accessBoxes();
        var enable = enabledCount() !== boxes.length;
        Array.prototype.forEach.call(boxes, function (box) {
            box.checked = enable;
        });
        paintMeter(enable ? boxes.length : 0, boxes.length);
    });

    $(document).on('submit', '#dtSpecialAccessForm', function (event) {
        event.preventDefault();
        var form = this;
        if (typeof showDtConfirmSwal !== 'function') {
            return;
        }

        showDtConfirmSwal(
            'Special Access',
            'Do you want to update special access for this IT Admin?',
            'Yes, update'
        ).then(function (result) {
            if (!(result && (result.isConfirmed || result.value))) {
                return;
            }
            if (saveButton) {
                saveButton.disabled = true;
                saveButton.textContent = 'Updating...';
            }
            $.ajax({
                type: 'POST',
                url: saveUrl,
                dataType: 'json',
                data: $(form).serialize(),
                success: function (response) {
                    if (saveButton) {
                        saveButton.disabled = false;
                        saveButton.textContent = 'Update';
                    }
                    if (response && response.success) {
                        $('#dtSpecialAccessModal').modal('hide');
                        if ($.fn.DataTable.isDataTable('#sample_1')) {
                            $('#sample_1').DataTable().ajax.reload(null, false);
                        }
                        if (typeof showDtResultSwal === 'function') {
                            showDtResultSwal(
                                'Special Access',
                                'Updated!',
                                response.message || 'Special access updated successfully.'
                            );
                        }
                        return;
                    }
                    var message = response && response.error ? response.error : 'Unable to update special access.';
                    if (typeof showDtNoticeSwal === 'function') {
                        showDtNoticeSwal('Special Access', 'Unable to update', message);
                    }
                },
                error: function () {
                    if (saveButton) {
                        saveButton.disabled = false;
                        saveButton.textContent = 'Update';
                    }
                    if (typeof showDtNoticeSwal === 'function') {
                        showDtNoticeSwal('Special Access', 'Unable to update', 'Unable to update special access.');
                    }
                }
            });
        });
    });
})();
