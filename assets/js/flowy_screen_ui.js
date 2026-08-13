/**
 * Flowy screen UI helpers.
 * Docks node popups to the right panel and applies new icons to new + saved workflows.
 * Does not change workflow save/load/ajax logic.
 */
(function(window, $) {
    if (!$) return;

    var ICON_SKIP = {
        'drawflow-node': 1,
        selected: 1,
        'bot-url-invalid': 1,
        'bot-url-valid': 1
    };

    var origShow = $.fn.show;
    var origHide = $.fn.hide;
    var origParents = $.fn.parents;
    var origClosest = $.fn.closest;
    var origFind = $.fn.find;

    function iconBase() {
        return (window.site_url || '') + 'assets/flowy-master/demo/assets/flowy-ui/';
    }

    function iconMap() {
        var b = iconBase();
        return {
            main_form: b + 'dice.svg',
            secondary_form: b + 'secondary-form.svg',
            information_form: b + 'information.svg',
            sub_form: b + 'sub-form.svg',
            action: b + 'action.svg',
            schedule: b + 'schedule.svg',
            'non-conformity': b + 'terminate.svg',
            withdraw: b + 'categorisation.svg',
            deviation: b + 'if-block.svg',
            users: b + 'users.svg',
            approvers: b + 'approvers.svg',
            monitorUsers: b + 'monitor.svg',
            machine: b + 'machine.svg',
            material: b + 'material.svg',
            method: b + 'method.svg',
            squentialApprover: b + 'seq-approver.svg',
            notify: b + 'notify.svg',
            delayNotify: b + 'delay-notify.svg',
            bulk_uplod: b + 'bulk.svg',
            sap: b + 'sap.svg',
            bot: b + 'bot.svg',
            alarm: b + 'alarm.svg'
        };
    }

    function getNodeType($node) {
        var classes = ($node.attr('class') || '').split(/\s+/);
        for (var i = 0; i < classes.length; i++) {
            if (classes[i] && !ICON_SKIP[classes[i]]) {
                return classes[i];
            }
        }
        return '';
    }

    function nodeTitle($node) {
        var $span = $node.find('.title-box > span').first().clone();
        $span.find('color').remove();
        var text = $.trim($span.text());
        if (text) return text;
        var type = getNodeType($node);
        return type ? type.replace(/[-_]/g, ' ') : 'Selected Node';
    }

    function wrapFlagOption(input) {
        if (!input || input.closest('.flowy-option') || input.classList.contains('checked_user')) {
            return;
        }
        var wrap = document.createElement('label');
        wrap.className = 'flowy-option';
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);

        var node = wrap.nextSibling;
        while (node && node.nodeType === 3 && !String(node.textContent || '').trim()) {
            var blank = node;
            node = node.nextSibling;
            blank.parentNode.removeChild(blank);
        }
        if (node && node.nodeType === 3) {
            var text = document.createElement('span');
            text.className = 'flowy-option-text';
            text.textContent = String(node.textContent || '').replace(/^\s+|\s+$/g, '');
            node.parentNode.removeChild(node);
            wrap.appendChild(text);
        }

        var after = wrap.nextSibling;
        if (after && after.nodeName === 'BR') {
            after.parentNode.removeChild(after);
        }
    }

    function decoratePanelFields($root) {
        if (!$root || !$root.length) return;
        $root.find('input[type="checkbox"]').each(function() {
            var name = this.getAttribute('name') || '';
            var id = this.getAttribute('id') || '';
            if (name.indexOf('is_') === 0 || id.indexOf('is_') === 0) {
                wrapFlagOption(this);
            }
        });
    }

    function applyNodeChrome($node) {
        if (!$node || !$node.length) return;
        var id = ($node.attr('id') || '').replace('node-', '');
        if (id) {
            $node.attr('data-index', id);
        }
        var type = getNodeType($node);
        var src = iconMap()[type];
        if (src) {
            $node.find('.title-box img').first().attr('src', src);
        }
    }

    function applyAllNodeChrome() {
        $('#drawflow .drawflow-node').each(function() {
            applyNodeChrome($(this));
        });
    }

    function isNodeModal($el) {
        if (!$el || !$el.length || !$el.hasClass('modal')) return false;
        if (origClosest.call($el, '#flowy-right-panel').length) return true;
        if (origClosest.call($el, '#drawflow').length) return true;
        if ($el.data('flowy-home')) return true;
        return false;
    }

    function resolveNodeFromPanelEl($el) {
        var $modal = origClosest.call($el, '#flowy-right-panel .modal');
        if (!$modal.length) return $();
        var rel = $modal.attr('data-rel');
        if (!rel) return $();
        return $('#node-' + rel);
    }

    function fitModalContent($modal, restore) {
        $modal.find('.modal-content').each(function() {
            var $c = $(this);
            if (restore) {
                var orig = $c.data('flowy-orig-style') || {};
                this.style.width = orig.width || '';
                this.style.margin = orig.margin || '';
                this.style.marginLeft = orig.marginLeft || '';
                this.style.marginTop = orig.marginTop || '';
                return;
            }
            if (!$c.data('flowy-orig-style')) {
                $c.data('flowy-orig-style', {
                    width: this.style.width || '',
                    margin: this.style.margin || '',
                    marginLeft: this.style.marginLeft || '',
                    marginTop: this.style.marginTop || ''
                });
            }
            this.style.setProperty('width', '100%', 'important');
            this.style.setProperty('margin', '0', 'important');
            this.style.setProperty('margin-left', '0', 'important');
            this.style.setProperty('margin-top', '0', 'important');
        });
    }

    function refreshDrawflowConnections() {
        if (typeof editor === 'undefined' || !editor || typeof editor.updateConnectionNodes !== 'function') {
            return;
        }
        $('#drawflow .drawflow-node').each(function() {
            editor.updateConnectionNodes(this.id);
        });
    }

    function restoreModal($modal) {
        if (!$modal || !$modal.length) return;
        fitModalContent($modal, true);
        var $home = $modal.data('flowy-home');
        if ($home && $home.length) {
            $home.append($modal);
        }
        $modal.css({ left: '', top: '', transform: '' });
    }

    window.flowyRestoreDockedModals = function() {
        $('#flowy-right-panel-body > .modal').each(function() {
            var $m = $(this);
            restoreModal($m);
            origHide.call($m);
        });
        $('#flowy-right-panel').removeClass('is-open');
        $('body').removeClass('flowy-panel-open');
        setTimeout(refreshDrawflowConnections, 200);
    };

    function closePanelIfEmpty() {
        if (!$('#flowy-right-panel-body > .modal:visible').length) {
            $('#flowy-right-panel').removeClass('is-open');
            $('body').removeClass('flowy-panel-open');
            $('#flowy-panel-title-text').text('Selected Node');
        }
    }

    function openRightPanel($modal) {
        if (!isNodeModal($modal)) return;

        $('#flowy-right-panel-body > .modal').not($modal).each(function() {
            var $other = $(this);
            restoreModal($other);
            origHide.call($other);
        });

        var $node = $modal.closest('.drawflow-node');
        if (!$node.length) {
            $node = resolveNodeFromPanelEl($modal);
        }
        if ($node.length) {
            var nodeId = ($node.attr('id') || '').replace('node-', '');
            if (nodeId && !$modal.attr('data-rel')) {
                $modal.attr('data-rel', nodeId);
            }
            $('#flowy-panel-title-text').text(nodeTitle($node));
        }

        if (!$modal.data('flowy-home')) {
            $modal.data('flowy-home', $modal.parent());
        }

        $('#flowy-right-panel-body').append($modal);
        $modal.css({ left: '', top: '', transform: 'none' });
        fitModalContent($modal, false);
        decoratePanelFields($modal);
        setTimeout(function() {
            decoratePanelFields($modal);
        }, 0);
        $('#flowy-right-panel').addClass('is-open');
        $('body').addClass('flowy-panel-open');
        setTimeout(refreshDrawflowConnections, 200);
    }

    $.fn.show = function() {
        this.each(function() {
            var $el = $(this);
            if (isNodeModal($el)) {
                openRightPanel($el);
            }
        });
        return origShow.apply(this, arguments);
    };

    $.fn.hide = function() {
        var restored = false;
        this.each(function() {
            var $el = $(this);
            if ($el.hasClass('modal') && origClosest.call($el, '#flowy-right-panel').length) {
                restoreModal($el);
                restored = true;
            }
        });
        var result = origHide.apply(this, arguments);
        if (restored) {
            closePanelIfEmpty();
            setTimeout(refreshDrawflowConnections, 200);
        }
        return result;
    };

    $.fn.parents = function(selector) {
        if (selector === '.drawflow-node' || selector === '.deviation') {
            var $node = resolveNodeFromPanelEl(this);
            if ($node.length) {
                if (selector === '.deviation' && !$node.hasClass('deviation')) {
                    return $();
                }
                return $node;
            }
        }
        return origParents.apply(this, arguments);
    };

    $.fn.closest = function(selector) {
        if (typeof selector === 'string' && (selector === '.drawflow-node' || selector === '.deviation')) {
            var inPanel = origClosest.call(this, '#flowy-right-panel').length;
            if (inPanel) {
                var $node = resolveNodeFromPanelEl(this);
                if ($node.length) {
                    if (selector === '.deviation' && !$node.hasClass('deviation')) {
                        return $();
                    }
                    return $node;
                }
            }
        }
        return origClosest.apply(this, arguments);
    };

    $.fn.find = function(selector) {
        var result = origFind.apply(this, arguments);
        if (this.length === 1 && this.hasClass('drawflow-node') && result.length === 0) {
            var nodeId = (this.attr('id') || '').replace('node-', '');
            var $docked = $('#flowy-right-panel .modal[data-rel="' + nodeId + '"]');
            if ($docked.length) {
                if ($docked.is(selector)) return $docked;
                var inner = origFind.call($docked, selector);
                if (inner.length) return inner;
            }
        }
        return result;
    };

    window.applyFlowyNodeUI = function(id) {
        applyNodeChrome($('#node-' + id));
    };

    window.applyFlowyExistingNodesUI = applyAllNodeChrome;

    window.flowyUpdateZoomLabel = function() {
        if (typeof editor === 'undefined' || !editor) return;
        var zoom = Math.round((editor.zoom || 1) * 100);
        $('#flowy-zoom-value').text(zoom + '%');
    };

    function fullscreenElement() {
        return document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement;
    }

    function requestFlowyFullscreen(el) {
        if (el.requestFullscreen) return el.requestFullscreen();
        if (el.webkitRequestFullscreen) return el.webkitRequestFullscreen();
        if (el.mozRequestFullScreen) return el.mozRequestFullScreen();
        if (el.msRequestFullscreen) return el.msRequestFullscreen();
    }

    function exitFlowyFullscreen() {
        if (document.exitFullscreen) return document.exitFullscreen();
        if (document.webkitExitFullscreen) return document.webkitExitFullscreen();
        if (document.mozCancelFullScreen) return document.mozCancelFullScreen();
        if (document.msExitFullscreen) return document.msExitFullscreen();
    }

    function syncFlowyFullscreenButton() {
        var on = !!fullscreenElement();
        var $btn = $('#flowy-fullscreen-btn');
        $btn.attr('title', on ? 'Exit Full Screen' : 'Full Screen');
        $btn.attr('aria-label', on ? 'Exit Full Screen' : 'Full Screen');
        $('.flowy-screen-new').toggleClass('is-fullscreen', on);
        setTimeout(refreshDrawflowConnections, 200);
    }

    $(document).on('click', '#flowy-fullscreen-btn', function() {
        var wrap = document.querySelector('.flowy-screen-new');
        if (!wrap) return;
        if (fullscreenElement()) {
            exitFlowyFullscreen();
        } else {
            requestFlowyFullscreen(wrap);
        }
    });

    document.addEventListener('fullscreenchange', syncFlowyFullscreenButton);
    document.addEventListener('webkitfullscreenchange', syncFlowyFullscreenButton);
    document.addEventListener('mozfullscreenchange', syncFlowyFullscreenButton);
    document.addEventListener('MSFullscreenChange', syncFlowyFullscreenButton);

    $(document).on('click', '#flowy-right-panel-close', function() {
        var $close = $('#flowy-right-panel-body .close').first();
        if ($close.length) {
            $close.trigger('click');
            return;
        }
        $('#flowy-right-panel-body > .modal').hide();
    });

    $(function() {
        applyAllNodeChrome();
        if (typeof editor !== 'undefined' && editor && typeof editor.on === 'function') {
            editor.on('zoom', function() {
                window.flowyUpdateZoomLabel();
            });
        }
        window.flowyUpdateZoomLabel();
    });
})(window, window.jQuery);
