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

    function removeCheckedUserSpacer($root) {
        $root.find('.checked_user').each(function() {
            var next = this.nextSibling;
            if (next && next.nodeType === 3 && /^\s*$/.test(next.nodeValue)) {
                next.parentNode.removeChild(next);
            }
        });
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
        $root.find('.filter_user').attr('title', 'Search').attr('aria-label', 'Search');
        $root.find('.addSecondaryForm, .addChecksheet').each(function() {
            this.value = 'Save';
        });
        removeCheckedUserSpacer($root);
    }

    function isMainOrSecondaryQuestionLink(el) {
        if (!el || !el.classList || !el.classList.contains('btn-success')) {
            return false;
        }
        return origClosest.call($(el), '.secondary_form_model, .checksheet_model, .information_form_model').length > 0;
    }

    function keepQuestionLinkInCurrentTab(el) {
        el.removeAttribute('target');
        el.removeAttribute('rel');
        if (el.getAttribute('title') === 'Add Question (opens in a new window)') {
            el.setAttribute('title', 'Add Question');
        }
    }

    function decorateFlowyPageLinks($root) {
        var $scope = $root && $root.length ? $root : $('.flowy-screen-new');
        $scope.find('a[href]').each(function() {
            var href = String(this.getAttribute('href') || '').trim();
            if (!href || href === '#' || href.indexOf('javascript:') === 0) return;
            if (this.id === 'removeblockid' || this.classList.contains('flowy-btn-back')) return;
            if (this.closest('.TabDiv')) return;
            if (isMainOrSecondaryQuestionLink(this)) {
                keepQuestionLinkInCurrentTab(this);
                return;
            }
            this.setAttribute('target', '_blank');
            this.setAttribute('rel', 'noopener noreferrer');
            if (this.classList.contains('add_condition')) {
                this.setAttribute('title', 'Add Condition (opens in a new window)');
            } else if (this.classList.contains('view-bot-button')) {
                this.setAttribute('title', 'View Bot (opens in a new window)');
            } else if (this.classList.contains('view-log-btn')) {
                this.setAttribute('title', 'View log (opens in a new window)');
            }
        });
    }

    function syncDiceLibrary() {
        var hasDice = $('#drawflow .drawflow-node.main_form').length > 0;
        $('.drag-drawflow[data-node="main_form"]').each(function() {
            this.setAttribute('draggable', hasDice ? 'false' : 'true');
            this.classList.toggle('flowy-drag-disabled', hasDice);
            if (hasDice) {
                this.setAttribute('title', 'Only one DICE node is allowed');
            } else {
                this.removeAttribute('title');
            }
        });
    }

    function portsHaveConnection(ports) {
        if (!ports) {
            return false;
        }
        var key;
        var conns;
        for (key in ports) {
            if (!Object.prototype.hasOwnProperty.call(ports, key)) {
                continue;
            }
            conns = ports[key] && ports[key].connections;
            if (conns && conns.length > 0) {
                return true;
            }
        }
        return false;
    }

    function nodeHasConnector(nodeId) {
        if (typeof editor === 'undefined' || !editor || typeof editor.getNodeFromId !== 'function') {
            return false;
        }
        var node = null;
        try {
            node = editor.getNodeFromId(nodeId);
        } catch (err) {
            node = null;
        }
        if (!node) {
            return false;
        }
        return portsHaveConnection(node.inputs) || portsHaveConnection(node.outputs);
    }

    function hasNonEmptyValue(val) {
        if (Array.isArray(val)) {
            return val.filter(Boolean).length > 0;
        }
        return !!(val && String(val).trim() !== '');
    }

    function readNamedField($root, name) {
        var $el = $root.find('[name="' + name + '"]');
        if (!$el.length) {
            return '';
        }
        if (hasNonEmptyValue($el.val())) {
            return $el.val();
        }
        if (hasNonEmptyValue($el.attr('value'))) {
            return $el.attr('value');
        }
        if (hasNonEmptyValue($el.attr('data-value'))) {
            return $el.attr('data-value');
        }
        return '';
    }

    function setStatusDot($node, isReady) {
        if (!$node || !$node.length) {
            return;
        }
        var $dot = $node.find('color').first();
        if (!$dot.length) {
            $node.find('.title-box > span').first().append('<color class="redColor"></color>');
            $dot = $node.find('color').first();
        }
        if (isReady) {
            $dot.removeClass('grayColor redColor').addClass('greenColor');
            return;
        }
        $dot.removeClass('greenColor grayColor').addClass('redColor');
    }

    function userNodeHasSelectedUser(nodeId) {
        var $node = $('#node-' + nodeId);
        if (hasNonEmptyValue(readNamedField($node, 'selected_user_id[]'))) {
            return true;
        }
        return hasNonEmptyValue($('#selected_user_id_' + nodeId).val());
    }

    function setUserNodeStatusDot(nodeId) {
        var $node = $('#node-' + nodeId);
        if (!$node.length || !$node.hasClass('users')) {
            return;
        }
        setStatusDot($node, nodeHasConnector(nodeId) && userNodeHasSelectedUser(nodeId));
    }

    function refreshUserNodeStatusDots() {
        $('#drawflow .drawflow-node.users').each(function() {
            var id = String(this.id || '').replace('node-', '');
            if (id) {
                setUserNodeStatusDot(id);
            }
        });
    }

    function secondaryFormNameInput(nodeId) {
        var $input = $('#node-' + nodeId).find('[name="secondary_form_name[]"]').first();
        if ($input.length) {
            return $input;
        }
        return $('.secondary_form_model[data-rel="' + nodeId + '"]').find('[name="secondary_form_name[]"]').first();
    }

    function secondaryFormNodeHasName(nodeId) {
        return hasNonEmptyValue(secondaryFormNameInput(nodeId).val());
    }

    function setSecondaryFormNodeStatusDot(nodeId) {
        var $node = $('#node-' + nodeId);
        if (!$node.length || !$node.hasClass('secondary_form')) {
            return;
        }
        setStatusDot($node, nodeHasConnector(nodeId) && secondaryFormNodeHasName(nodeId));
    }

    function refreshSecondaryFormStatusDots() {
        $('#drawflow .drawflow-node.secondary_form').each(function() {
            var id = String(this.id || '').replace('node-', '');
            if (id) {
                setSecondaryFormNodeStatusDot(id);
            }
        });
    }

    function refreshStatusDots() {
        refreshUserNodeStatusDots();
        refreshSecondaryFormStatusDots();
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

    function restoreUnsavedDiceName($modal) {
        if (!$modal.hasClass('checksheet_model')) {
            return;
        }
        var nodeId = $modal.attr('data-rel') || '';
        if (nodeId === '') {
            return;
        }
        var hidden = document.getElementById('main_form_name_' + nodeId);
        var saved = hidden ? String(hidden.value || '').replace(/^\s+|\s+$/g, '') : '';
        var $input = $modal.find('[name="main_form_name[]"]');
        if (!$input.length) {
            return;
        }
        $input.val(saved).attr('value', saved);
        $modal.find('[id="codenwdatanw"]').css('display', 'none').text('Please enter form name');
    }

    function restoreModal($modal) {
        if (!$modal || !$modal.length) return;
        restoreUnsavedDiceName($modal);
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
        decorateFlowyPageLinks($modal);
        setTimeout(function() {
            decoratePanelFields($modal);
            decorateFlowyPageLinks($modal);
        }, 0);
        $('#flowy-right-panel').addClass('is-open');
        $('body').addClass('flowy-panel-open');
        setTimeout(refreshDrawflowConnections, 200);
        setTimeout(refreshStatusDots, 0);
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
        syncDiceLibrary();
    };

    window.applyFlowyExistingNodesUI = function() {
        applyAllNodeChrome();
        syncDiceLibrary();
        refreshStatusDots();
    };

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

    $(document).on('click', '#drawflow', function(e) {
        var $t = $(e.target);
        if ($t.closest('.drawflow-node, .input, .output, .connection, .main-path').length) return;
        if ($('#flowy-right-panel').hasClass('is-open') && typeof window.flowyRestoreDockedModals === 'function') {
            window.flowyRestoreDockedModals();
        }
    });

    $(document).on('dragstart', '.drag-drawflow[data-node="main_form"]', function(e) {
        if ($('#drawflow .drawflow-node.main_form').length) {
            e.preventDefault();
            return false;
        }
    });

    $(document).on('click', '.flowy-screen-new a[href]', function() {
        var href = String(this.getAttribute('href') || '').trim();
        if (!href || href === '#' || href.indexOf('javascript:') === 0) return;
        if (this.id === 'removeblockid' || this.classList.contains('flowy-btn-back')) return;
        if (this.closest('.TabDiv')) return;
        if (isMainOrSecondaryQuestionLink(this)) {
            keepQuestionLinkInCurrentTab(this);
            return;
        }
        this.setAttribute('target', '_blank');
        this.setAttribute('rel', 'noopener noreferrer');
    });

    $(document).on('click', '.addUsers', function() {
        setTimeout(refreshStatusDots, 0);
    });

    $(document).on('click', '.addSecondaryForm, .addChecksheet', function() {
        var $modal = origClosest.call($(this), '.modal');
        setTimeout(function() {
            refreshStatusDots();
            decorateFlowyPageLinks($modal);
        }, 0);
    });

    $(document).on('input change', '[name="secondary_form_name[]"]', function() {
        setTimeout(refreshSecondaryFormStatusDots, 0);
    });

    $(function() {
        applyAllNodeChrome();
        syncDiceLibrary();
        decorateFlowyPageLinks();
        if (typeof editor !== 'undefined' && editor && typeof editor.on === 'function') {
            editor.on('zoom', function() {
                window.flowyUpdateZoomLabel();
            });
            editor.on('nodeCreated', function() {
                syncDiceLibrary();
                setTimeout(refreshStatusDots, 0);
            });
            editor.on('nodeRemoved', function() {
                syncDiceLibrary();
                setTimeout(refreshStatusDots, 0);
            });
            editor.on('connectionCreated', function() {
                setTimeout(refreshStatusDots, 0);
            });
            editor.on('connectionRemoved', function() {
                setTimeout(refreshStatusDots, 0);
            });
        }
        window.flowyUpdateZoomLabel();
        setTimeout(refreshStatusDots, 0);
    });
})(window, window.jQuery);
