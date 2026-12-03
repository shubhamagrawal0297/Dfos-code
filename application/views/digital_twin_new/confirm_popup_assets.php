<style type="text/css">
    /* @Nilesh@16102026## - Same confirm popup shell as the workflow delete alert */
    .sf-status-swal.swal2-popup {
        width: 420px;
        padding: 28px 28px 22px;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
    }
    .sf-status-swal-confirm .swal2-title {
        display: none;
    }
    .sf-status-swal-confirm .swal2-header {
        padding: 0;
    }
    .sf-status-swal .swal2-content {
        margin: 0;
        padding: 0;
    }
    .sf-status-swal .swal2-actions {
        margin: 22px 0 0;
        gap: 10px;
    }
    .sf-status-swal .swal2-styled {
        min-width: 110px;
        padding: 10px 22px;
        border-radius: 999px !important;
        font-size: 14px;
        font-weight: 600;
        box-shadow: none !important;
    }
    .sf-status-swal .swal2-confirm {
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28) !important;
    }
    .sf-status-swal .swal2-cancel {
        background: #f1f5f9 !important;
        color: #475569 !important;
    }
    .sf-status-swal .swal2-cancel:hover {
        background: #e2e8f0 !important;
    }
    .sf-status-popup {
        text-align: center;
    }
    .sf-status-popup__icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
    }
    .sf-status-popup__icon.is-enable {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #047857;
    }
    .sf-status-popup__icon.is-disable {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #b45309;
    }
    .sf-status-popup__badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .sf-status-popup__badge.is-enable {
        background: #ecfdf5;
        color: #047857;
    }
    .sf-status-popup__badge.is-disable {
        background: #fffbeb;
        color: #b45309;
    }
    .sf-status-swal-result .swal2-confirm {
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28) !important;
    }
    .sf-status-popup__title {
        margin: 0 0 8px;
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.3;
        text-align: center;
    }
    .sf-status-popup__text {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #64748b;
        text-align: center;
    }
    /* @Nilesh@16102026##-Keep the fixed header in place when the popup hides the page scrollbar */
    body.swal2-shown .m-header {
        padding-right: var(--dt-scrollbar-gap, 0px);
    }
    /* @Nilesh@19102026##-Keep the action menu hidden while a confirm popup is open */
    body.swal2-shown .dropdown-menu {
        display: none !important;
    }
    .dataTables_scrollBody {
        overflow-anchor: none;
    }
</style>
<script type="text/javascript">
    //@Nilesh@16102026##-Save the scrollbar width before the popup removes it
    function dtRememberScrollbarGap() {
        var gap = window.innerWidth - document.documentElement.clientWidth;
        if (gap < 0) {
            gap = 0;
        }
        document.documentElement.style.setProperty('--dt-scrollbar-gap', gap + 'px');
    }

    //@Nilesh@16102026##-Remember the table scroll position before a switch or popup moves focus
    function dtReadTableScroll() {
        var nodes = document.querySelectorAll('.dataTables_scrollBody');
        var saved = [];
        var index;
        var node;
        var savedLeft;

        for (index = 0; index < nodes.length; index++) {
            node = nodes[index];
            savedLeft = node.hasAttribute('data-dt-scroll-left')
                ? parseInt(node.getAttribute('data-dt-scroll-left'), 10)
                : node.scrollLeft;
            saved.push({
                node: node,
                left: isNaN(savedLeft) ? node.scrollLeft : savedLeft,
                top: node.scrollTop
            });
        }
        return saved;
    }

    //@Nilesh@16102026##-Put the DataTable back to the same horizontal position
    function dtWriteTableScroll(saved) {
        var index;
        var item;
        var head;

        for (index = 0; index < saved.length; index++) {
            item = saved[index];
            if (!item.node) {
                continue;
            }
            if (item.node.scrollLeft !== item.left) {
                item.node.scrollLeft = item.left;
            }
            if (item.node.scrollTop !== item.top) {
                item.node.scrollTop = item.top;
            }
            head = item.node.parentNode ? item.node.parentNode.querySelector('.dataTables_scrollHead') : null;
            if (head && head.scrollLeft !== item.left) {
                head.scrollLeft = item.left;
            }
        }
    }

    //@Nilesh@16102026##-Restore scroll after SweetAlert and DataTables finish their layout
    function dtHoldTableScroll(saved) {
        dtWriteTableScroll(saved);
        window.requestAnimationFrame(function() {
            dtWriteTableScroll(saved);
        });
    }

    //@Nilesh@16102026##-Closing the popup must not scroll the table to reveal the switch
    function dtArmTableFocusLock() {
        window.clearTimeout(window.dtTableFocusLockTimer);
        if (window.dtTableFocusLock === true) {
            return;
        }
        window.dtTableFocusLock = true;
        window.dtOriginalElementFocus = HTMLElement.prototype.focus;
        HTMLElement.prototype.focus = function(options) {
            if (typeof this.closest === 'function' && this.closest('.dataTables_scrollBody')) {
                return window.dtOriginalElementFocus.call(this, { preventScroll: true });
            }
            if (options && typeof options === 'object') {
                return window.dtOriginalElementFocus.call(this, options);
            }
            return window.dtOriginalElementFocus.call(this);
        };
    }

    function dtScheduleTableFocusUnlock() {
        window.clearTimeout(window.dtTableFocusLockTimer);
        window.dtTableFocusLockTimer = window.setTimeout(function() {
            if (typeof window.dtOriginalElementFocus === 'function') {
                HTMLElement.prototype.focus = window.dtOriginalElementFocus;
            }
            window.dtTableFocusLock = false;
        }, 500);
    }

    //@Nilesh@16102026##-Cancel a close-time table scroll in the same event, before it is painted
    function dtPinTableScroll(saved) {
        window.clearTimeout(window.dtScrollPinTimer);
        if (window.dtScrollPinHandler) {
            document.removeEventListener('scroll', window.dtScrollPinHandler, true);
        }
        window.dtScrollPinHandler = function() {
            dtWriteTableScroll(saved);
        };
        document.addEventListener('scroll', window.dtScrollPinHandler, true);
        dtWriteTableScroll(saved);
        window.dtScrollPinTimer = window.setTimeout(function() {
            if (window.dtScrollPinHandler) {
                document.removeEventListener('scroll', window.dtScrollPinHandler, true);
                window.dtScrollPinHandler = null;
            }
        }, 500);
    }

    if (window.dtTableScrollGuard !== true) {
        window.dtTableScrollGuard = true;
        $(document).on('mousedown touchstart', '.dataTables_scrollBody', function(e) {
            var target = e.target;
            if (!target || typeof target.closest !== 'function') {
                return;
            }
            if (!target.closest('input, select, textarea, button, label, a')) {
                return;
            }
            this.setAttribute('data-dt-scroll-left', String(this.scrollLeft));
            this.setAttribute('data-dt-scroll-top', String(this.scrollTop));
        });
        $(document).on('focusin', '.dataTables_scrollBody :input', function() {
            dtHoldTableScroll(dtReadTableScroll());
        });
    }

    //@Nilesh@19102026##-Close the open action menu before a confirm popup is shown
    function dtCloseActionMenus() {
        $('.dropdown-menu.show').removeClass('show');
        $('.dropdown.show, .btn-group.show').removeClass('show');
        $('.dropdown.open, .btn-group.open').removeClass('open');
        $('[data-toggle="dropdown"][aria-expanded="true"]').attr('aria-expanded', 'false');
    }

    //@Nilesh@16102026## - Confirm alerts use the workflow delete popup layout
    function showDtConfirmSwal(badge, message, confirmText) {
        dtCloseActionMenus();
        var safeBadge = $('<div>').text(badge).html();
        var safeMessage = $('<div>').text(message).html();
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon is-disable">&#9888;</div>'
            + '  <span class="sf-status-popup__badge is-disable">' + safeBadge + '</span>'
            + '  <h3 class="sf-status-popup__title">Are you sure?</h3>'
            + '  <p class="sf-status-popup__text">' + safeMessage + '</p>'
            + '</div>';

        //@Nilesh@16102026##-Keep the current table position while this confirm popup is open
        var savedTableScroll = dtReadTableScroll();
        return Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: confirmText || 'Yes',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            heightAuto: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            },
            onOpen: function() {
                dtHoldTableScroll(savedTableScroll);
            },
            onAfterClose: function() {
                dtHoldTableScroll(savedTableScroll);
            }
        });
    }

    //@Nilesh@16102026##-MFA validation alert uses the same popup shell as the switch confirms
    function showDtNoticeSwal(badge, title, message) {
        var safeBadge = $('<div>').text(badge).html();
        var safeTitle = $('<div>').text(title).html();
        var safeMessage = $('<div>').text(message).html();
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon is-disable">&#9888;</div>'
            + '  <span class="sf-status-popup__badge is-disable">' + safeBadge + '</span>'
            + '  <h3 class="sf-status-popup__title">' + safeTitle + '</h3>'
            + '  <p class="sf-status-popup__text">' + safeMessage + '</p>'
            + '</div>';

        return Swal.fire({
            html: popupHtml,
            showCancelButton: false,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ef4444',
            allowOutsideClick: false,
            focusConfirm: false,
            heightAuto: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        });
    }

    //@Nilesh@19102026##-Success alerts use the same popup shell with a green check
    function showDtResultSwal(badge, title, message, timer) {
        var safeBadge = $('<div>').text(badge).html();
        var safeTitle = $('<div>').text(title).html();
        var safeMessage = $('<div>').text(message).html();
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon is-enable">&#10003;</div>'
            + '  <span class="sf-status-popup__badge is-enable">' + safeBadge + '</span>'
            + '  <h3 class="sf-status-popup__title">' + safeTitle + '</h3>'
            + '  <p class="sf-status-popup__text">' + safeMessage + '</p>'
            + '</div>';

        return Swal.fire({
            html: popupHtml,
            showCancelButton: false,
            confirmButtonText: 'OK',
            confirmButtonColor: '#10b981',
            allowOutsideClick: false,
            focusConfirm: false,
            heightAuto: false,
            timer: timer || undefined,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm sf-status-swal-result'
            }
        });
    }

    //@Nilesh@16102026##-Success and error alerts keep the same table scroll position
    if (window.Swal && window.dtSwalScrollPatch !== true) {
        window.dtSwalScrollPatch = true;
        var dtOriginalSwalFire = Swal.fire;
        Swal.fire = function() {
            var savedScroll = dtReadTableScroll();
            var args = Array.prototype.slice.call(arguments);
            var params = args[0];
            var isConfig = params && typeof params === 'object' && !params.jquery && !(typeof Element !== 'undefined' && params instanceof Element);
            var previousOnOpen;
            var previousOnClose;
            var previousOnAfterClose;
            var popupPromise;

            if (!isConfig) {
                params = {
                    title: args[0],
                    html: args[1],
                    icon: args[2]
                };
                args = [params];
            }
            params.heightAuto = false;
            //@Nilesh@16102026##-Reserve the scrollbar width so header, tabs and buttons do not shift
            dtRememberScrollbarGap();
            //@Nilesh@16102026##-Keep the table still when the popup returns focus to the switch
            dtArmTableFocusLock();
            previousOnOpen = params.onOpen;
            params.onOpen = function(popup) {
                dtCloseActionMenus();
                dtHoldTableScroll(savedScroll);
                if (typeof previousOnOpen === 'function') {
                    previousOnOpen(popup);
                }
            };
            previousOnClose = params.onClose;
            params.onClose = function(popup) {
                dtPinTableScroll(savedScroll);
                if (typeof previousOnClose === 'function') {
                    previousOnClose(popup);
                }
            };
            previousOnAfterClose = params.onAfterClose;
            params.onAfterClose = function() {
                dtPinTableScroll(savedScroll);
                dtScheduleTableFocusUnlock();
                if (typeof previousOnAfterClose === 'function') {
                    previousOnAfterClose();
                }
            };
            popupPromise = dtOriginalSwalFire.apply(Swal, args);
            dtWriteTableScroll(savedScroll);
            return popupPromise;
        };
    }

    if (window.dtConfirmNavBound !== true) {
        window.dtConfirmNavBound = true;
        //@Nilesh@16102026##-Links with a confirm message use the shared Digital Twin popup
        $(document).on('click', 'a.dt-confirm-nav, a[data-confirm-message]', function(e) {
            e.preventDefault();
            dtCloseActionMenus();
            var link = this;
            showDtConfirmSwal(
                link.getAttribute('data-confirm-badge') || 'Delete',
                link.getAttribute('data-confirm-message') || 'Are you sure want to delete?',
                link.getAttribute('data-confirm-button') || 'Yes, Delete'
            ).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = link.href;
                }
            });
        });
    }
</script>
