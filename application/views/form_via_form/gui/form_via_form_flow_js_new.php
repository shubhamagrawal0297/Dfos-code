<script type="text/javascript">
    function plainWorkflowText(value) {
        return String(value === null || value === undefined ? '' : value)
            .replace(/<[^>]*>/g, '')
            .replace(/javascript\s*:/gi, '')
            .trim();
    }

    function sanitizeIfBlockNodeHtml(html) {
        var cleaned = String(html || '')
            .replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, '')
            .replace(/\son\w+\s*=\s*(?:"[^"]*"|'[^']*'|[^\s>]+)/gi, '')
            .replace(/javascript\s*:/gi, '');
        return cleaned.replace(/(<span[^>]*\bif_block_name\b[^>]*>)([\s\S]*?)(<\/span>)/gi, function(fullMatch, open, inner, close) {
            if (!open || !close) {
                return fullMatch;
            }
            return open + plainWorkflowText(inner) + close;
        });
    }

    function sanitizeIfBlockNamesInDrawflow(drawflowState) {
        if (!drawflowState || !drawflowState.drawflow) {
            return;
        }
        var modules = drawflowState.drawflow;
        Object.keys(modules).forEach(function(moduleName) {
            var moduleData = modules[moduleName];
            if (!moduleData || !moduleData.data) {
                return;
            }
            Object.keys(moduleData.data).forEach(function(nodeId) {
                var node = moduleData.data[nodeId];
                if (!node || !node.html || (node.class !== 'deviation' && node.name !== 'deviation')) {
                    return;
                }
                node.html = sanitizeIfBlockNodeHtml(node.html);
            });
        });
    }

    var dataArray = {};
    var checksheetArray = {};
    var checksheet_name = [];
    var totalCut = 1;
    var nodeNumber = '';
    var site_url = "<?=site_url()?>";
        var id = document.getElementById("drawflow");
        const editor = new Drawflow(id);
        editor.reroute = true;
        editor.reroute_fix_curvature = true;
        editor.force_first_input = false;
        editor.createCurvature = function(start_pos_x, start_pos_y, end_pos_x, end_pos_y, curvature_value, type) {
            var line_x = start_pos_x;
            var line_y = start_pos_y;
            var x = end_pos_x;
            var y = end_pos_y;
            var curvature = curvature_value;
        //type openclose open close other
            switch (type) {
                case 'open':
                    if(start_pos_x >= end_pos_x) {
                        var hx1 = line_x + Math.abs(x - line_x) * curvature;
                        var hx2 = x - Math.abs(x - line_x) * (curvature*-1);
                        return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y);
                    } else {
                        var hx1 = line_x + Math.abs(x - line_x) * curvature;
                        var hx2 = x - Math.abs(x - line_x) * curvature;
                        return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y);
                    }
                    //return ' M '+ line_x +' '+ line_y +' C '+ hx1 +' '+ line_y +' '+ hx2 +' ' + y +' ' + x +'  ' + y;
                    break
                case 'close':
                    if(start_pos_x >= end_pos_x) {
                        var hx1 = line_x + Math.abs(x - line_x) * (curvature*-1);
                        var hx2 = x - Math.abs(x - line_x) * curvature;
                        return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y);
                    } else {
                        var hx1 = line_x + Math.abs(x - line_x) * curvature;
                        var hx2 = x - Math.abs(x - line_x) * curvature;
                        return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y);
                    }
                    //return ' M '+ line_x +' '+ line_y +' C '+ hx1 +' '+ line_y +' '+ hx2 +' ' + y +' ' + x +'  ' + y;
                    //return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y) ;
                    break;
                case 'other':
                    if(start_pos_x >= end_pos_x) {
                        var hx1 = line_x + Math.abs(x - line_x) * (curvature*-1);
                        var hx2 = x - Math.abs(x - line_x) * (curvature*-1);
                        return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y);
                    } else {
                        var hx1 = line_x + Math.abs(x - line_x) * curvature;
                        var hx2 = x - Math.abs(x - line_x) * curvature;
                        return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y);
                    }
                    //return ' M '+ line_x +' '+ line_y +' C '+ hx1 +' '+ line_y +' '+ hx2 +' ' + y +' ' + x +'  ' + y;
                    //return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y) ;
                    break;
                default:

                    var hx1 = line_x + Math.abs(x - line_x) * curvature;
                    var hx2 = x - Math.abs(x - line_x) * curvature;

                    //return ' M '+ line_x +' '+ line_y +' C '+ hx1 +' '+ line_y +' '+ hx2 +' ' + y +' ' + x +'  ' + y;
                    return ' M '+ line_x +' '+ line_y +' C '+ hx1 +' '+ line_y +' '+ hx2 +' ' + y +' ' + x +'  ' + y;
                    //return ' M '+ line_x +' '+ line_y + ' q ' + (x-line_x)/2 + ' ' + (y-line_y) + ' '   + (x-line_x) +' ' + (y-line_y) ;
            }
        }
        <?php
        $flowdataLoaded = false;
        if (!empty($edit_data) && !empty($edit_data->flowdata)) :
            $flowdataRaw = $edit_data->flowdata;
            $flowdataDecoded = json_decode($flowdataRaw);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $flowdataDecoded = json_decode(stripslashes($flowdataRaw));
            }
            if (json_last_error() !== JSON_ERROR_NONE) {
                $flowdataDecoded = json_decode(html_entity_decode($flowdataRaw, ENT_QUOTES, 'UTF-8'));
            }
            if (json_last_error() === JSON_ERROR_NONE && $flowdataDecoded !== null) :
                $flowdataLoaded = true;
            ?>
            editor.drawflow = <?= json_encode($flowdataDecoded, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); ?>;
        <?php endif;
        endif; ?>
       
        //Rules for editor -- defined by Mitesh
        var editorRules = <?=json_encode($editorRules)?>;
        //@mitesh@25052026#FlowyChanges
        var suppressConnectionRemovedDialog = false;
        var isSecondaryFormConnectionDialogOpen = false;
        var pendingSecondaryFormConnection = null;
        var secondaryFormConnectionDialogTimer = null;

        function getSwalDialogDefaults() {
            return {
                allowOutsideClick: false,
                allowEscapeKey: false
            };
        }

        function flowyAlertMarkup(badge, title, message, messageIsHtml) {
            var safeBadge = $('<div>').text(badge).html();
            var safeTitle = $('<div>').text(title).html();
            var messageHtml = '';
            if (message) {
                var safeMessage = messageIsHtml ? message : $('<div>').text(message).html();
                messageHtml = '<p class="flowy-alert__text">' + safeMessage + '</p>';
            }
            return '<div class="flowy-alert">'
                + '<div class="flowy-alert__icon" aria-hidden="true">&#9888;</div>'
                + '<span class="flowy-alert__badge">' + safeBadge + '</span>'
                + '<h3 class="flowy-alert__title">' + safeTitle + '</h3>'
                + messageHtml
                + '</div>';
        }

        function showFlowyAlert(message, detail) {
            var title = detail ? message : 'Alert';
            var body = detail || message;
            return Swal.fire(Object.assign({
                html: flowyAlertMarkup('Alert', title, body, false),
                confirmButtonText: 'OK',
                buttonsStyling: false,
                customClass: {
                    popup: 'flowy-alert-popup',
                    confirmButton: 'flowy-alert-btn flowy-alert-btn--ok'
                }
            }, getSwalDialogDefaults()));
        }

        function showFlowyConfirm(options) {
            return Swal.fire(Object.assign({
                html: flowyAlertMarkup(options.badge || 'Delete', 'Are you sure?', options.html || '', true),
                showCancelButton: true,
                confirmButtonText: options.confirmButtonText,
                cancelButtonText: options.cancelButtonText,
                buttonsStyling: false,
                customClass: {
                    popup: 'flowy-alert-popup',
                    confirmButton: 'flowy-alert-btn flowy-alert-btn--danger',
                    cancelButton: 'flowy-alert-btn flowy-alert-btn--cancel'
                },
                onClose: options.onClose
            }, getSwalDialogDefaults()));
        }

        function getSelectedNodeId() {
            if (editor.node_selected && editor.node_selected.id) {
                return editor.node_selected.id.replace('node-', '');
            }
            return null;
        }

        function findInboundConnection(nodeId) {
            var moduleData = editor.drawflow.drawflow[editor.module].data;
            for (var sourceNodeId in moduleData) {
                if (!moduleData.hasOwnProperty(sourceNodeId)) continue;
                var node = moduleData[sourceNodeId];
                if (!node.outputs) continue;

                for (var outputClass in node.outputs) {
                    if (!node.outputs.hasOwnProperty(outputClass)) continue;
                    var connections = node.outputs[outputClass].connections || [];
                    for (var i = 0; i < connections.length; i++) {
                        if (String(connections[i].node) === String(nodeId)) {
                            return {
                                output_id: sourceNodeId,
                                input_id: nodeId,
                                output_class: outputClass,
                                input_class: connections[i].output || 'input_1'
                            };
                        }
                    }
                }
            }
            return null;
        }

        function isOutboundFromSecondaryForm(connection) {
            return getNodeClassName(connection.output_id) === 'secondary_form';
        }

        function isSecondaryFormConnectionTarget(connection) {
            var inputNodeDetails = editor.getNodeFromId(connection.input_id);
            if (!inputNodeDetails) {
                return false;
            }
            var inputNodeName = inputNodeDetails.data && inputNodeDetails.data['name']
                ? inputNodeDetails.data['name']
                : inputNodeDetails.name;
            return inputNodeName === 'Secondary Form' || inputNodeName === 'secondary_form';
        }

        function getSelectedConnectionDetails() {
            if (!editor.connection_selected || !editor.connection_selected.classList) {
                return null;
            }

            var classes = Array.from(editor.connection_selected.classList);
            var output_id = null;
            var input_id = null;
            var extraClasses = [];

            classes.forEach(function(cls) {
                if (cls.indexOf('node_out_node-') === 0) {
                    output_id = cls.slice(14);
                } else if (cls.indexOf('node_in_node-') === 0) {
                    input_id = cls.slice(13);
                } else if (cls !== 'connection') {
                    extraClasses.push(cls);
                }
            });

            if (!output_id || !input_id) {
                return null;
            }

            return {
                output_id: output_id,
                input_id: input_id,
                output_class: extraClasses[0] || 'output_1',
                input_class: extraClasses[1] || 'input_1'
            };
        }

        function showSecondaryFormDeleteOptions(connection, connectionAlreadyRemoved) {
            if (canInsertSecondaryFormBetween(connection.output_id, connection.input_id)) {
                showSecondaryFormConnectionOptions(connection, connectionAlreadyRemoved);
            } else {
                confirmRemoveSecondaryForm(connection, connectionAlreadyRemoved);
            }
        }

        // FIXED: suppress the connectionRemoved dialog for programmatic removals
        // (rule violations, cleanup) — the dialog must only show for user-initiated deletions
        function removeConnection(editorData,connectionData)
        {
            suppressConnectionRemovedDialog = true;
            editorData.removeSingleConnection(connectionData.output_id,connectionData.input_id,connectionData.output_class,connectionData.input_class);
            suppressConnectionRemovedDialog = false;
        }

        function getNodeClassName(nodeId) {
            var nodeEl = $("#node-" + nodeId);
            if (!nodeEl.length) return '';
            return nodeEl.attr('class').split(' ')[1] || '';
        }

        function canInsertSecondaryFormBetween(outputId, inputId) {
            var outputClass = getNodeClassName(outputId);
            var inputClass = getNodeClassName(inputId);
            return (outputClass === 'main_form' || outputClass === 'secondary_form') && inputClass === 'secondary_form';
        }

        function restoreConnection(connection) {
            editor.addConnection(
                connection.output_id,
                connection.input_id,
                connection.output_class,
                connection.input_class
            );
            var connectorVal = connection.output_id + '_' + connection.input_id;
            if ($('#createFlow').find('[name="connector[]"][value="'+connectorVal+'"]').length === 0) {
                $('#createFlow').append('<input type="hidden" name="connector[]" value="'+connectorVal+'" />');
            }
        }

        function applySecondaryFormNodeUI(nodeId, formName, formId) {
            if (!nodeId || !formName) return;
            var $node = $('#node-' + nodeId);
            if (!$node.length) return;

            if (formId) {
                $node.attr('data-secondary-form-id', formId);
            }
            $node.attr('data-title', formName);
            $node.find('.title-box > span').first().text(formName);
            if ($node.find('.title-box > span color').length === 0) {
                $node.find('.title-box > span').first().append('<color class="greenColor"></color>');
            } else {
                $node.find('color').removeClass('grayColor').addClass('greenColor');
            }

            if ($('#createFlow').find('[name="secondary_form_name['+nodeId+']"]').length === 0) {
                $('form#createFlow').append('<input type="hidden" name="secondary_form_name['+nodeId+']" id="secondary_form_name_'+nodeId+'" value="">');
            }
            $('#createFlow').find('[name="secondary_form_name['+nodeId+']"]').val(formName).attr('value', formName);
            $node.find('.secondary_form_model').find('[name="secondary_form_name[]"]').val(formName);

            if (formId) {
                if ($('#createFlow').find('[name="secondary_form_typeid['+nodeId+']"]').length === 0) {
                    $('form#createFlow').append('<input type="hidden" name="secondary_form_typeid['+nodeId+']" value="'+formId+'">');
                } else {
                    $('#createFlow').find('[name="secondary_form_typeid['+nodeId+']"]').val(formId);
                }

                var questionBtnClass = 'secondaryformid' + formId;
                if ($node.find('.' + questionBtnClass).length === 0) {
                    var questionAddHTML = '<a href="'+site_url+'admin/formviaform/main/field/sections/'+formId+'" class="btn btn-success '+questionBtnClass+'" title="Add Question" style="margin-top: 15px;">Add Secondary Form Questions</a>';
                    $node.find('.model-body').append(questionAddHTML);
                }
            }
        }

        function createSecondaryFormNode(pos_x, pos_y) {
            var secFormCnt = $('[name="secondary_form_name[]"]').length;
            var secFormMV = $("#secondary_model").clone();
            secFormMV.find(':text').attr('id', 'secondary_form_name'+secFormCnt);
            secFormMV.find(':text').attr('data-value', secFormCnt);
            var secHtml = secFormMV.wrap("<div />").html();
            var secondary_form = '<div>\
                        <div class="title-box"><img class="secondaryForm" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/secondary-form.svg" width="35px">\
                            <div class="secondary_form_model modal" id="model_secondary_form_'+secFormCnt+'" data-rel="'+secFormCnt+'" >'+secHtml+'</div>\
                        <span class="" data-rel='+secFormCnt+'>Secondary Form <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
            var newNodeId = editor.addNode('secondary_form', 1, 1, pos_x, pos_y, 'secondary_form', {'name':'Secondary Form'}, secondary_form);
            nodeNumber = newNodeId;
            return newNodeId;
        }

        function insertSecondaryFormBetween(connection) {
            var outputNode = editor.getNodeFromId(connection.output_id);
            var inputNode = editor.getNodeFromId(connection.input_id);
            if (!outputNode || !inputNode) return;

            var pos_x = (parseFloat(outputNode.pos_x) + parseFloat(inputNode.pos_x)) / 2;
            var pos_y = (parseFloat(outputNode.pos_y) + parseFloat(inputNode.pos_y)) / 2;
            var newNodeId = createSecondaryFormNode(pos_x, pos_y);

            var outputClass = connection.output_class || 'output_1';
            var inputClass = connection.input_class || 'input_1';

            editor.addConnection(connection.output_id, newNodeId, outputClass, 'input_1');
            editor.addConnection(newNodeId, connection.input_id, 'output_1', inputClass);

            var existingSfNodeId = connection.input_id;
            var existingSfName = $('#createFlow').find('[name="secondary_form_name['+existingSfNodeId+']"]').val()
                || $('#node-'+existingSfNodeId).attr('data-title')
                || $('#node-'+existingSfNodeId).find('.secondary_form_model [name="secondary_form_name[]"]').val();
            var existingSfFormId = $('#node-'+existingSfNodeId).attr('data-secondary-form-id') || '';
            if (existingSfName) {
                applySecondaryFormNodeUI(existingSfNodeId, existingSfName, existingSfFormId);
            }

            setTimeout(function() {
                $('#node-'+newNodeId).find('.secondary_form_model').show();
            }, 150);
        }

        function removeConnectionOnly(output_id, input_id) {
            var fvfMainFormId = '<?= !empty($fvf_main_form_id) ? $fvf_main_form_id : '' ?>';
            if (!fvfMainFormId) return;

            var csrf_token = $('[name="csrf_token"]').val();
            $.ajax({
                type : 'post',
                url  : '<?= site_url()?>admin/form_via_form/FormViaFormGuiController/formViaFormMainRemoveNode',
                data : {
                    node1: output_id,
                    node2: input_id,
                    fvf_main_form_id: fvfMainFormId,
                    disconnect_only: 1,
                    csrf_token: csrf_token
                }
            });
        }

        function removeConnectorHiddenInputsForNode(nodeId) {
            $('form#createFlow').find('[name="connector[]"]').filter(function() {
                var parts = $(this).val().split('_');
                return parts[0] == nodeId || parts[1] == nodeId;
            }).remove();
        }

        function removeSecondaryFormHiddenInputsForNode(nodeId) {
            removeConnectorHiddenInputsForNode(nodeId);
            $('form#createFlow').find('[name="secondary_form['+nodeId+'][]"]').remove();
            $('form#createFlow').find('[name="secondary_form_name['+nodeId+']"]').remove();
            $('form#createFlow').find('[name="secondary_form_typeid['+nodeId+']"]').remove();
        }

        function getOutboundConnections(nodeId) {
            var outbound = [];
            var nodeData = editor.getNodeFromId(nodeId);
            if (!nodeData || !nodeData.outputs) {
                return outbound;
            }

            Object.keys(nodeData.outputs).forEach(function(outputClass) {
                var output = nodeData.outputs[outputClass];
                if (!output.connections || !output.connections.length) {
                    return;
                }
                output.connections.forEach(function(conn) {
                    outbound.push({
                        output_id: nodeId,
                        input_id: conn.node,
                        output_class: outputClass,
                        input_class: conn.output || 'input_1'
                    });
                });
            });

            return outbound;
        }

        function getInboundConnections(nodeId) {
            var inbound = [];
            var moduleData = editor.drawflow.drawflow[editor.module].data;
            Object.keys(moduleData).forEach(function(sourceNodeId) {
                var node = moduleData[sourceNodeId];
                if (!node.outputs) {
                    return;
                }
                Object.keys(node.outputs).forEach(function(outputClass) {
                    var connections = node.outputs[outputClass].connections || [];
                    connections.forEach(function(conn) {
                        if (String(conn.node) !== String(nodeId)) {
                            return;
                        }
                        inbound.push({
                            output_id: sourceNodeId,
                            input_id: nodeId,
                            output_class: outputClass,
                            input_class: conn.output || 'input_1'
                        });
                    });
                });
            });
            return inbound;
        }

        function canvasNodeLabel(nodeId) {
            var text = $.trim($('#node-' + nodeId).find('.title-box > span').first().text() || '');
            return text || 'this node';
        }

        var canvasNodeDeleteConfirmOpen = false;

        function confirmRemoveCanvasNode(nodeId) {
            if (canvasNodeDeleteConfirmOpen || !nodeId || !$('#node-' + nodeId).length) {
                return;
            }
            canvasNodeDeleteConfirmOpen = true;
            var safeLabel = $('<div>').text(canvasNodeLabel(nodeId)).html();
            showFlowyConfirm({
                badge: 'Delete',
                html: 'This will remove <b>' + safeLabel + '</b> from the workflow.',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                canvasNodeDeleteConfirmOpen = false;
                if (result.value) {
                    removeCanvasNodeCompletely(nodeId);
                }
            });
        }

        function removeCanvasNodeCompletely(nodeId) {
            if (!$('#node-' + nodeId).length) {
                return;
            }
            getInboundConnections(nodeId).concat(getOutboundConnections(nodeId)).forEach(function(conn) {
                removeNode(conn.output_id, conn.input_id);
            });
            removeConnectorHiddenInputsForNode(nodeId);
            suppressConnectionRemovedDialog = true;
            editor.removeNodeId('node-' + nodeId);
            suppressConnectionRemovedDialog = false;
        }

        function requestCanvasNodeDelete(nodeId) {
            if (!nodeId) {
                return;
            }
            var selectedNodeClass = getNodeClassName(nodeId);
            if (selectedNodeClass === 'bot') {
                confirmRemoveBotNode(nodeId);
                return;
            }
            if (selectedNodeClass === 'secondary_form') {
                var inboundConn = findInboundConnection(nodeId);
                if (inboundConn) {
                    confirmRemoveSecondaryForm(inboundConn, false);
                    return;
                }
            }
            confirmRemoveCanvasNode(nodeId);
        }

        function confirmRemoveSecondaryForm(connection, connectionAlreadyRemoved) {
            isSecondaryFormConnectionDialogOpen = true;
            showFlowyConfirm({
                badge: 'Delete',
                html: 'This will delete the Secondary Form, all its questions, and remove it from the workflow.<br><br>You can reconnect the remaining nodes afterward.',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                onClose: function() {
                    isSecondaryFormConnectionDialogOpen = false;
                }
            }).then(function(result) {
                isSecondaryFormConnectionDialogOpen = false;
                if (result.value) {
                    if (!connectionAlreadyRemoved) {
                        suppressConnectionRemovedDialog = true;
                        editor.removeSingleConnection(
                            connection.output_id,
                            connection.input_id,
                            connection.output_class,
                            connection.input_class
                        );
                        $('form#createFlow').find('[value="'+connection.output_id+'_'+connection.input_id+'"]').remove();
                        suppressConnectionRemovedDialog = false;
                    }
                    removeSecondaryFormCompletely(connection);
                } else if (connectionAlreadyRemoved) {
                    restoreConnection(connection);
                }
            });
        }

        /**
         * Confirms removing just the connection wire between two nodes.
         * Both nodes remain on the canvas — only the link is removed.
         * Used when the user deletes the connector line on the canvas.
         */
        function confirmRemoveConnectionOnly(connection, connectionAlreadyRemoved) {
            isSecondaryFormConnectionDialogOpen = true;
            showFlowyConfirm({
                badge: 'Delete',
                html: 'This will disconnect the two nodes. Both nodes will remain on the canvas and can be reconnected.',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                onClose: function() {
                    isSecondaryFormConnectionDialogOpen = false;
                }
            }).then(function(result) {
                isSecondaryFormConnectionDialogOpen = false;
                if (result.value) {
                    if (!connectionAlreadyRemoved) {
                        suppressConnectionRemovedDialog = true;
                        editor.removeSingleConnection(
                            connection.output_id,
                            connection.input_id,
                            connection.output_class,
                            connection.input_class
                        );
                        $('form#createFlow').find('[value="'+connection.output_id+'_'+connection.input_id+'"]').remove();
                        suppressConnectionRemovedDialog = false;
                    }
                    // Just disconnect from DB — do NOT delete either node
                    removeConnectionOnly(connection.output_id, connection.input_id);
                } else if (connectionAlreadyRemoved) {
                    restoreConnection(connection);
                }
            });
        }

        function openSecondaryFormConnectionOptionsDialog(connection, connectionAlreadyRemoved) {
            if (isSecondaryFormConnectionDialogOpen) {
                return;
            }
            isSecondaryFormConnectionDialogOpen = true;

            Swal.fire(Object.assign({
                title: 'Connection Options',
                width: 680,
                customClass: {
                    popup: 'swal-connection-options-popup'
                },
                html: '<div class="swal-connection-options-text">' +
                      'Choose what to do with this Secondary Form connection:<br><br>' +
                      '<b>Insert Secondary Form</b> — add a new form between these nodes (existing form is kept).<br>' +
                      '<b>Remove Secondary Form</b> — delete this Secondary Form and all its questions.' +
                      '</div>' +
                      '<div class="swal-connection-options">' +
                      '<button type="button" class="sf-opt-btn sf-opt-btn-insert" id="sf-opt-insert">Insert Secondary Form</button>' +
                      '<button type="button" class="sf-opt-btn sf-opt-btn-remove" id="sf-opt-remove">Remove Secondary Form</button>' +
                      '<button type="button" class="sf-opt-btn sf-opt-btn-cancel" id="sf-opt-cancel">Cancel</button>' +
                      '</div>',
                showConfirmButton: false,
                showCancelButton: false,
                onOpen: function() {
                    document.getElementById('sf-opt-insert').onclick = function() {
                        Swal.close();
                        if (!connectionAlreadyRemoved) {
                            suppressConnectionRemovedDialog = true;
                            editor.removeSingleConnection(
                                connection.output_id,
                                connection.input_id,
                                connection.output_class,
                                connection.input_class
                            );
                            $('form#createFlow').find('[value="'+connection.output_id+'_'+connection.input_id+'"]').remove();
                            suppressConnectionRemovedDialog = false;
                        }
                        insertSecondaryFormBetween(connection);
                        removeConnectionOnly(connection.output_id, connection.input_id);
                    };
                    document.getElementById('sf-opt-remove').onclick = function() {
                        Swal.close();
                        setTimeout(function() {
                            confirmRemoveSecondaryForm(connection, connectionAlreadyRemoved);
                        }, 100);
                    };
                    document.getElementById('sf-opt-cancel').onclick = function() {
                        Swal.close();
                        if (connectionAlreadyRemoved) {
                            restoreConnection(connection);
                        }
                    };
                },
                onClose: function() {
                    isSecondaryFormConnectionDialogOpen = false;
                }
            }, getSwalDialogDefaults()));
        }

        function showSecondaryFormConnectionOptions(connection, connectionAlreadyRemoved) {
            pendingSecondaryFormConnection = {
                connection: connection,
                connectionAlreadyRemoved: connectionAlreadyRemoved !== false
            };
            clearTimeout(secondaryFormConnectionDialogTimer);
            secondaryFormConnectionDialogTimer = setTimeout(function() {
                var pending = pendingSecondaryFormConnection;
                pendingSecondaryFormConnection = null;
                if (!pending) return;
                openSecondaryFormConnectionOptionsDialog(
                    pending.connection,
                    pending.connectionAlreadyRemoved
                );
            }, 150);
        }

        function isSelectedDiceNode() {
            var nodeId = getSelectedNodeId();
            if (!nodeId) {
                return false;
            }
            var nodeEl = document.getElementById('node-' + nodeId);
            return !!(nodeEl && nodeEl.classList.contains('main_form'));
        }

        //@kiran@15102026 - block keyboard Delete on the DICE node so the connection popup does not open
        function bindDiceNodeDeleteGuard() {
            var drawflowEl = document.getElementById('drawflow');
            if (!drawflowEl || drawflowEl.getAttribute('data-dice-delete-bound') === '1') {
                return;
            }
            drawflowEl.setAttribute('data-dice-delete-bound', '1');

            drawflowEl.addEventListener('keydown', function(event) {
                var isDeleteKey = event.key === 'Delete' || (event.key === 'Backspace' && event.metaKey);
                var target = event.target;
                var isTyping = target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA' || target.tagName === 'SELECT' || target.isContentEditable === true);
                if (!isDeleteKey || isTyping || !isSelectedDiceNode()) {
                    return;
                }
                event.preventDefault();
                event.stopImmediatePropagation();
            }, true);
        }

        function bindSecondaryFormNodeDeleteHandler() {
            var drawflowEl = document.getElementById('drawflow');
            if (!drawflowEl || drawflowEl.getAttribute('data-sf-delete-bound') === '1') {
                return;
            }
            drawflowEl.setAttribute('data-sf-delete-bound', '1');

            function handleSecondaryFormDelete(e) {
                var deleteEl = e.target.closest ? e.target.closest('.drawflow-delete') : null;
                if (!deleteEl) {
                    return;
                }

                // Connection-line delete (cross on connector, not inside a node box)
                if (!deleteEl.closest('.drawflow-node')) {
                    if (!editor.connection_selected) {
                        return;
                    }

                    var selectedConnection = getSelectedConnectionDetails();
                    if (!selectedConnection || !isSecondaryFormConnectionTarget(selectedConnection)) {
                        return;
                    }

                    e.stopImmediatePropagation();
                    e.preventDefault();
                    // On connection-line delete always just "remove connection", never show insert dialog
                    confirmRemoveConnectionOnly(selectedConnection, false);
                    return;
                }

                // Node delete (cross on a node). Confirm first so Cancel leaves it on the canvas.
                var nodeEl = deleteEl.closest('.drawflow-node');
                var selectedNodeId = nodeEl && nodeEl.id ? nodeEl.id.replace('node-', '') : getSelectedNodeId();
                if (!selectedNodeId) {
                    return;
                }

                e.stopImmediatePropagation();
                e.preventDefault();
                requestCanvasNodeDelete(selectedNodeId);
            }

            function handleCanvasNodeDeleteKey(event) {
                var isDeleteKey = event.key === 'Delete' || (event.key === 'Backspace' && event.metaKey);
                var target = event.target;
                var isTyping = target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA' || target.tagName === 'SELECT' || target.isContentEditable === true);
                if (!isDeleteKey || isTyping) {
                    return;
                }
                var selectedNodeId = getSelectedNodeId();
                if (!selectedNodeId) {
                    return;
                }
                event.preventDefault();
                event.stopImmediatePropagation();
                if (isSelectedDiceNode()) {
                    return;
                }
                requestCanvasNodeDelete(selectedNodeId);
            }

            // Drawflow deletes on mousedown/touchstart, not click — must intercept before that handler runs.
            drawflowEl.addEventListener('mousedown', handleSecondaryFormDelete, true);
            drawflowEl.addEventListener('touchstart', handleSecondaryFormDelete, { capture: true, passive: false });
            document.addEventListener('keydown', handleCanvasNodeDeleteKey, true);
        }

        //@kiran@07082026 - Bot node delete: confirm first; Cancel = keep on canvas + no API
        function confirmRemoveBotNode(botNodeId) {
            showFlowyConfirm({
                badge: 'Delete',
                html: 'This will remove the Bot node from the workflow and delete its configuration.',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.value) {
                    removeBotNodeCompletely(botNodeId);
                }
                // Cancel: do nothing — node stays on canvas, delete API not called
            });
        }

        function removeBotHiddenInputsForNode(nodeId) {
            removeConnectorHiddenInputsForNode(nodeId);
            $('form#createFlow').find('[name="bot['+nodeId+']"]').remove();
            $('form#createFlow').find('[name="bot_url['+nodeId+']"]').remove();
            $('form#createFlow').find('[name="bot_conf['+nodeId+']"]').remove();
            $('form#createFlow').find('[name="bot_note['+nodeId+']"]').remove();
            $('form#createFlow').find('[name="bot_user['+nodeId+']"]').remove();
            $('form#createFlow').find('[name="bot_pass['+nodeId+']"]').remove();
            $('form#createFlow').find('[name="node['+nodeId+']"]').remove();
        }

        function removeBotNodeCompletely(botNodeId) {
            var inboundConn = findInboundConnection(botNodeId);

            removeBotHiddenInputsForNode(botNodeId);

            // Call delete API only when a saved connection exists
            if (inboundConn) {
                removeNode(inboundConn.output_id, inboundConn.input_id);
            }

            suppressConnectionRemovedDialog = true;
            editor.removeNodeId('node-' + botNodeId);
            suppressConnectionRemovedDialog = false;
        }

        function removeSecondaryFormCompletely(connection) {
            var secondaryNodeId = connection.input_id;
            var outboundConnections = getOutboundConnections(secondaryNodeId);

            removeSecondaryFormHiddenInputsForNode(secondaryNodeId);
            removeNode(connection.output_id, connection.input_id);

            outboundConnections.forEach(function(outConn) {
                removeConnectionOnly(outConn.output_id, outConn.input_id);
            });

            suppressConnectionRemovedDialog = true;
            editor.removeNodeId('node-' + secondaryNodeId);
            suppressConnectionRemovedDialog = false;
        }

        sanitizeIfBlockNamesInDrawflow(editor.drawflow);
        editor.start();
        bindDiceNodeDeleteGuard();
        bindSecondaryFormNodeDeleteHandler();
        //end@mitesh@25052026#FlowyChanges

        // Events!
        editor.on('nodeCreated', function(id) {
            nodeNumber = id;
            var class_name = $("#node-"+id).attr('class').split(' ')[1];
            if(class_name == "main_form"){
               // totalCut = totalCut + 1;
               //var appendHTML = '<input type="hidden" name="main_node['+id+']" value="'+class_name+'" />';
               $('form#createFlow').append('<input type="hidden" name="main_node['+id+']" value="'+class_name+'" />');
            }
            else if(class_name == "sub_form"){
               // totalCut = totalCut + 1;
               //var appendHTML = '<input type="hidden" name="sub_form['+id+'][]" value="'+class_name+'" />';
               $('form#createFlow').append('<input type="hidden" name="sub_form['+id+'][]" value="'+class_name+'" />');
               $('form#createFlow').append('<input type="hidden" name="sub_form_name['+id+']" id="sub_form_name_'+id+'" value="">');

               $('form#createFlow').append('<input type="hidden" name="control_number_subform['+id+']" id="control_number_subform'+id+'" value="">');

                $('#node-'+id).find('.sub_form_model').attr('id', 'model_sub_form_'+id);
                $('#node-'+id).find('.sub_form_model').attr('data-rel', id);
            }
            else if(class_name == "secondary_form"){
               // totalCut = totalCut + 1;
               //var appendHTML = '<input type="hidden" name="sub_form['+id+'][]" value="'+class_name+'" />';
               $('form#createFlow').append('<input type="hidden" name="secondary_form['+id+'][]" value="'+class_name+'" />');
               $('form#createFlow').append('<input type="hidden" name="secondary_form_name['+id+']" id="secondary_form_name_'+id+'" value="">');

                $('#node-'+id).find('.secondary_form_model').attr('id', 'model_secondary_form_'+id);
                $('#node-'+id).find('.secondary_form_model').attr('data-rel', id);
            }
            //@kiran@23052024#informationForm
            else if(class_name == "information_form"){
                
                //@kiran@27052024 - Allow only single information node
                let infoNodeCount = $('.title-box').has('img.informationForm').length;
                if (infoNodeCount > 1) {
                    showFlowyAlert("You can add only one information node in workflow.");
                    let NodeID = 'node-'+id;
                    editor.removeNodeId(NodeID);
                    return false;
                }

                $('form#createFlow').append('<input type="hidden" name="information_form['+id+'][]" value="'+class_name+'" />');
                $('form#createFlow').append('<input type="hidden" name="information_form_name['+id+']" id="information_form_name_'+id+'" value="">');
                $('#node-'+id).find('.information_form_model').attr('id', 'model_information_form_'+id);
                $('#node-'+id).find('.information_form_model').attr('data-rel', id);
            }
            else{
                //var appendHTML = '<input type="hidden" name="node['+id+']" value="'+class_name+'" />';
            }
            var appendHTML = '<input type="hidden" name="node['+id+']" value="'+class_name+'" />';


            if(class_name == "users"){
                $('form#createFlow').append('<input type="hidden" name="selected_user_id['+id+']" id="selected_user_id_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="user_group['+id+']" id="user_group_'+id+'" value="">');
                $('#node-'+id).find('.user_model').attr('id', 'model_user_'+id);
                $('#node-'+id).find('.user_model').attr('data-rel', id);
                $('#node-'+id).find('.checked_user').attr('data-id', id); // @pravesh@13062024 - Select all functionality
                $('#node-'+id).find('#selected_user_id').addClass('checked_specific_user'+id); // @pravesh@13062024 - Select all functionality
            }

            if(class_name == "approvers"){
                $('form#createFlow').append('<input type="hidden" name="selected_approver_id['+id+']" id="selected_approver_id_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="approver_group['+id+']" id="approver_group_'+id+'" value="">');
                $('#node-'+id).find('.approver_model').attr('id', 'model_approver_'+id);
                $('#node-'+id).find('.approver_model').attr('data-rel', id);
            }

            if(class_name == "monitorUsers"){
                $('form#createFlow').append('<input type="hidden" name="selected_monitor_id['+id+']" id="selected_monitor_id_'+id+'" value="">');
                $('#node-'+id).find('.monitor_model').attr('id', 'model_monitor_'+id);
                $('#node-'+id).find('.monitor_model').attr('data-rel', id);
            }

            if(class_name == "machine"){
                $('form#createFlow').append('<input type="hidden" name="location_id['+id+']" id="location_id_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="machine_name['+id+']" id="machine_name_'+id+'" value="">');
                $('#node-'+id).find('.machine_model').attr('id', 'machine_model_'+id);
                $('#node-'+id).find('.machine_model').attr('data-rel', id);
            }
            if(class_name == "material"){
                $('form#createFlow').append('<input type="hidden" name="material_id['+id+']" id="material_id_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="material_name['+id+']" id="material_name_'+id+'" value="">');
                $('#node-'+id).find('.material_model').attr('id', 'model_material_'+id);
                $('#node-'+id).find('.material_model').attr('data-rel', id);
            }
            if(class_name == "method"){
                $('form#createFlow').append('<input type="hidden" name="method['+id+']" id="method_'+id+'" value="">');
                $('#node-'+id).find('.method_model').attr('id', 'model_method_'+id);
                $('#node-'+id).find('.method_model').attr('data-rel', id);
            }
            if(class_name == "deviation"){
                $('form#createFlow').append('<input type="hidden" name="ifb_block_name['+id+']" id="ifb_block_name_'+id+'" value="">');
                $('#node-'+id).find('.ifb_model').attr('id', 'ifb_model_'+id);
                $('#node-'+id).find('.ifb_model').attr('data-rel', id);
            }
            if(class_name == "squentialApprover"){
                $('form#createFlow').append('<input type="hidden" name="squential_approver['+id+']" id="squential_approver_'+id+'" value="">');
                $('#node-'+id).find('.sa_model').attr('id', 'sa_model_'+id);
                $('#node-'+id).find('.sa_model').attr('data-rel', id);
                bindSeqAddData(id);
            }
            if(class_name == "schedule"){
                $('form#createFlow').append('<input type="hidden" name="schedule['+id+']" id="schedule_'+id+'" value="">');
                $('#node-'+id).find('.schedule_model').attr('id', 'model_schedule_'+id);
                $('#node-'+id).find('.schedule_model').attr('data-rel', id);
            }
            if(class_name == "non-conformity"){
                $('form#createFlow').append('<input type="hidden" name="process_terminate['+id+']" id="process_terminate_'+id+'" value="">');
                $('#node-'+id).find('.terminate_model').attr('id', 'model_terminate_'+id);
                $('#node-'+id).find('.terminate_model').attr('data-rel', id);
            }
            if(class_name == "withdraw"){
                $('form#createFlow').append('<input type="hidden" name="process_cateorisation['+id+']" id="process_cateorisation_'+id+'" value="">');
                $('#node-'+id).find('.categorisation_model').attr('id', 'model_categorisation_'+id);
                $('#node-'+id).find('.categorisation_model').attr('data-rel', id);
            }
            if(class_name == "notify"){
                $('form#createFlow').append('<input type="hidden" name="notify['+id+']" id="notify_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="notify_user_group['+id+']" id="notify_user_group_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="notify_ques['+id+']" id="notify_ques_'+id+'" value="">');
                $('#node-'+id).find('.notify_model').attr('id', 'model_notify_'+id);
                $('#node-'+id).find('.notify_model').attr('data-rel', id);
            }
            if(class_name == "delayNotify"){
                $('form#createFlow').append('<input type="hidden" name="dnotify['+id+']" id="dnotify_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="dnotify_user_group['+id+']" id="dnotify_user_group_'+id+'" value="">');
                /*$('form#createFlow').append('<input type="hidden" name="dnotify_ques['+id+']" id="dnotify_ques_'+id+'" value="">');*/
                $('form#createFlow').append('<input type="hidden" name="delayTiming['+id+']" id="delayTiming_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="delayFrequency['+id+']" id="delayFrequency_'+id+'" value="">');
                $('#node-'+id).find('.dnotify_model').attr('id', 'model_dnotify_'+id);
                $('#node-'+id).find('.dnotify_model').attr('data-rel', id);
                $('#node-'+id).find('.dnotifyShowText').attr('data-rel', id);
            }
            if(class_name == "bulk_uplod"){
                $('form#createFlow').append('<input type="hidden" name="bulk_upload['+id+']" id="bulk_upload_'+id+'" value="">');
                $('#node-'+id).find('.bulk_model').attr('id', 'model_bulk_'+id);
                $('#node-'+id).find('.bulk_model').attr('data-rel', id);
            }
            if(class_name == "sap"){
                $('form#createFlow').append('<input type="hidden" name="sap['+id+']" id="sap_'+id+'" value="">');
                $('#node-'+id).find('.sap_model').attr('id', 'model_sap_'+id);
                $('#node-'+id).find('.sap_model').attr('data-rel', id);
            }
            if(class_name == "bot"){
                //@kiran@01072024#botApiImplementation
                $('form#createFlow').append('<input type="hidden" name="bot['+id+']" id="bot_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="bot_url['+id+']" id="boturl_'+id+'" value="">');
                $('form#createFlow').append(`<input type="hidden" name="bot_conf[${id}]" id="botconf_${id}" value=''>`);
                $('form#createFlow').append('<input type="hidden" name="bot_note['+id+']" id="botnote_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="bot_user['+id+']" id="botuser_'+id+'" value="">');
                $('form#createFlow').append('<input type="hidden" name="bot_pass['+id+']" id="botpass_'+id+'" value="">');
                //End@kiran@01072024#botApiImplementation
                $('#node-'+id).find('.bot_model').attr('id', 'model_bot_'+id);
                $('#node-'+id).find('.bot_model').attr('data-rel', id);
            }
            if(class_name == "alarm"){
                $('form#createFlow').append('<input type="hidden" name="alarm['+id+']" id="alarm_'+id+'" value="">');
                $('#node-'+id).find('.alarm_model').attr('id', 'model_alarm_'+id);
                $('#node-'+id).find('.alarm_model').attr('data-rel', id);
            }


            
            $('#createFlow').append(appendHTML);

            // if(class_name == "checksheet"){
            //     $(".checksheet").attr("draggable", "False");
            // }else if(class_name == "users"){
            //     $(".users").attr("draggable", "False");
            // }else if(class_name == "action"){
            //     $(".action").attr("draggable", "False");
            // }else if(class_name == "approvers"){
            //     $(".approvers").attr("draggable", "False");
            // }else if(class_name == "bulk_uplod"){
            //     $(".bulk_uplod").attr("draggable", "False");
            // }else if(class_name == "schedule"){
            //     $(".schedule").attr("draggable", "False");
            // }
            dataArray[id] = class_name;
            if (typeof applyFlowyNodeUI === 'function') {
                applyFlowyNodeUI(id);
            }
            // $(".schedule").removeAttr("ondragstart");
            // $(this).attr("draggable", "False");
            // $(this).removeAttr("ondragstart");
        })

        editor.on('nodeRemoved', function(id) {
            $('form#createFlow').find('[name="main_node['+id+']"]').remove();
            $('form#createFlow').find('[name="sub_form['+id+'][]"]').remove();
            $('form#createFlow').find('[name="sub_form_name['+id+']"]').remove();
            $('form#createFlow').find('[name="control_number_subform['+id+']"]').remove();
            $('form#createFlow').find('[name="secondary_form['+id+'][]"]').remove();
            $('form#createFlow').find('[name="secondary_form_name['+id+']"]').remove();
            //@mitesh@25052026#FlowyChanges
            $('form#createFlow').find('[name="secondary_form_typeid['+id+']"]').remove();
            //end@mitesh@25052026#FlowyChanges

            //@kiran@23052024#informationForm
            $('form#createFlow').find('[name="information_form['+id+'][]"]').remove();
            $('form#createFlow').find('[name="information_form_name['+id+']"]').remove();

            $('form#createFlow').find('[name="node['+id+']"]').remove();
            $('form#createFlow').find('[name="selected_user_id['+id+']"]').remove();
            $('form#createFlow').find('[name="user_group['+id+']"]').remove();
            $('form#createFlow').find('[name="selected_approver_id['+id+']"]').remove();
            $('form#createFlow').find('[name="approver_group['+id+']"]').remove();
            $('form#createFlow').find('[name="selected_monitor_id['+id+']"]').remove();
            $('form#createFlow').find('[name="location_id['+id+']"]').remove();
            $('form#createFlow').find('[name="machine_name['+id+']"]').remove();
            $('form#createFlow').find('[name="material_id['+id+']"]').remove();
            $('form#createFlow').find('[name="material_name['+id+']"]').remove();
            $('form#createFlow').find('[name="method['+id+']"]').remove();
            $('form#createFlow').find('[name="schedule['+id+']"]').remove();
            $('form#createFlow').find('[name="process_terminate['+id+']"]').remove();
            $('form#createFlow').find('[name="process_cateorisation['+id+']"]').remove();
            $('form#createFlow').find('[name="notify['+id+']"]').remove();
            $('form#createFlow').find('[name="dnotify['+id+']"]').remove();
            $('form#createFlow').find('[name="bulk_upload['+id+']"]').remove();
            $('form#createFlow').find('[name="sap['+id+']"]').remove();

            //@kiran@01072024#botApiImplementation
            $('form#createFlow').find('[name="bot['+id+']"]').remove();
            $('form#createFlow').find('[name="bot_url['+id+']"]').remove();
            $('form#createFlow').find('[name="bot_conf['+id+']"]').remove();
            $('form#createFlow').find('[name="bot_note['+id+']"]').remove();
            $('form#createFlow').find('[name="bot_user['+id+']"]').remove();
            $('form#createFlow').find('[name="bot_pass['+id+']"]').remove();
            //End@kiran@01072024#botApiImplementation

            $('form#createFlow').find('[name="alarm['+id+']"]').remove();
        })

        editor.on('connectionCreated', function(connection) {
            /*
            * Rules check for connection
            */
            let inputNodeDetails = editor.getNodeFromId(connection.input_id);
            let outputNodeDetails = editor.getNodeFromId(connection.output_id);
            let outputNodeName = '"' + ((outputNodeDetails.data['name']?outputNodeDetails.data['name']:outputNodeDetails.name).replace(/_/g, ' ').toUpperCase()) + '"';
            let inputNodeName = '"' + ((inputNodeDetails.data['name']?inputNodeDetails.data['name']:inputNodeDetails.name).replace(/_/g, ' ').toUpperCase()) +'"';
            //@kiran@07082026 - stop connector save / remove invalid bot node when rule fails
            let connectionRejected = false;
            let removeRejectedBotNode = false;
            
            if (editorRules.hasOwnProperty(inputNodeDetails.name)) //Right side node check
            {
                /*
                * Rule 1 :: Check if output node can connect with input node or not
                */
                if(editorRules[inputNodeDetails.name].inputFrom && !editorRules[inputNodeDetails.name].inputFrom.includes(outputNodeDetails.name))
                {
                    showFlowyAlert(outputNodeName+" cannot connect with "+inputNodeName);
                    connectionRejected = true;
                }

                /*
                * Rule 2 :: Check if output node can connect with how many input nodes
                */
                let maxNoOfConnections = editorRules[inputNodeDetails.name].maxNoOfConnections;
                if(!connectionRejected && maxNoOfConnections && maxNoOfConnections> 0 && (editor.getNodeFromId(connection.input_id).inputs[connection.input_class].connections.length > maxNoOfConnections))
                {
                    showFlowyAlert(inputNodeName+" can connect with only "+maxNoOfConnections+" node");
                    connectionRejected = true;
                }

                /*
                * Rule 3 :: Check if input node of same type can connect how much time with same parent
                */
                let maxNoOfParentConnections = editorRules[inputNodeDetails.name].maxNoOfParentConnections;                
                if(!connectionRejected && maxNoOfParentConnections && maxNoOfParentConnections>0)
                {
                    let countParentNodeConnection = 0;
                    $.each(outputNodeDetails.outputs[connection.output_class].connections, function(index, value){
                        if(editor.getNodeFromId(value.node).name == inputNodeDetails.name)
                        {
                            countParentNodeConnection++;
                        }
                    });
                    if(countParentNodeConnection>maxNoOfParentConnections)
                    {
                        showFlowyAlert(outputNodeName+" can connect with only "+maxNoOfParentConnections+" "+inputNodeName);
                        connectionRejected = true;
                        //@kiran@07082026 - second bot on same form: remove the rejected bot from canvas
                        if(inputNodeDetails.name === 'bot'){
                            removeRejectedBotNode = true;
                        }
                    }
                }
            }

            if(!connectionRejected && editorRules.hasOwnProperty(outputNodeDetails.name)) //Left side node check
            {
                /*
                * Rule 4 :: Can create connection with
                */
                if(editorRules[outputNodeDetails.name].outputTo && !editorRules[outputNodeDetails.name].outputTo.includes(inputNodeDetails.name))
                {
                    showFlowyAlert(outputNodeName+" cannot connect with "+inputNodeName);
                    connectionRejected = true;
                }
            }

            if(connectionRejected){
                removeConnection(editor,connection);
                if(removeRejectedBotNode){
                    removeBotHiddenInputsForNode(connection.input_id);
                    suppressConnectionRemovedDialog = true;
                    editor.removeNodeId('node-' + connection.input_id);
                    suppressConnectionRemovedDialog = false;
                }
                return; // do not append connector[] / do not continue
            }
            /*
            * End :: Rules check for connection
            */

            var data_txt = [];
            var output_id = connection.output_id;
            var input_id = connection.input_id;
            if(checksheetArray.output_id == undefined){
            }else{
                data_txt.push(checksheetArray.output_id);
            }
            var output_class = $("#node-"+connection.output_id).attr('class').split(' ')[1];
            var input_class = $("#node-"+connection.input_id).attr('class').split(' ')[1];

            if(input_class == 'squentialApprover')
            {   
                //Change Sequential Approver Modal Title
                let nodeTitle = $("#node-"+connection.output_id).data('title');
                $("#node-"+connection.input_id +" .modal-title").text(nodeTitle);
            }

            //@mitesh@25052026#FlowyChanges
            var connectorVal = connection.output_id + '_' + connection.input_id;
            if ($('#createFlow').find('[name="connector[]"][value="'+connectorVal+'"]').length === 0) {
                $('#createFlow').append('<input type="hidden" name="connector[]" value="'+connectorVal+'" />');
            }
            //end@mitesh@25052026#FlowyChanges

            if(output_class == 'sub_form'){
                var subFormIndex = $('#node-'+connection.output_id).find('[name="sub_form_name[]"]').attr('data-value');
                if(input_class == 'users'){
                    $('#node-'+connection.input_id).find('[name="selected_user_id[]"]').attr('data-value', subFormIndex+'1');    
                }

                if(input_class == 'approvers'){
                    $('#node-'+connection.input_id).find('[name="checksheet_approvers[]"]').attr('data-value', subFormIndex+'1');    
                }
            }

            if(input_class == 'notify'){
                if(output_class == 'main_form'){}
                else if(output_class == 'sub_form'){}
                else if(output_class == 'secondary_form'){}
                else{}
            }

            // data_txt.push(input_class);
            // data_txt[output_class] = input_class;
            checksheetArray.output_id = data_txt;

            // data_txt = checksheetArray[connection.output_id];
            // data_txt[connection.output_id] = connection.output_id 

            // checksheetArray[connection.input_id] = 

        })

        editor.on('connectionRemoved', function(connection) { 
            //@mitesh@25052026#FlowyChanges
            if (suppressConnectionRemovedDialog) {
                return;
            }

            $('form#createFlow').find('[value="'+connection.output_id+'_'+connection.input_id+'"]').remove();

            if (isOutboundFromSecondaryForm(connection) && !isSecondaryFormConnectionTarget(connection)) {
                return;
            }

            if (isSecondaryFormConnectionDialogOpen || pendingSecondaryFormConnection) {
                return;
            }

            let inputNodeDetails = editor.getNodeFromId(connection.input_id);
            if (!inputNodeDetails) return;
            let inputNodeName = (inputNodeDetails.data['name']?inputNodeDetails.data['name']:inputNodeDetails.name);
            
            //@kiran@05022026 - hide delete or remove node from flolwy
            /*if(inputNodeName == 'Secondary Form' || inputNodeName == 'secondary_form' || inputNodeName == 'deviation' || inputNodeName == 'Users'){
                Swal.fire({
                    title: 'You cannot delete this node from flow',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.reload();
                    }
                });
                return false;
            }*/ //Delete option enabled for flowy
            //end@kiran

            if(inputNodeName == 'Secondary Form' || inputNodeName == 'secondary_form')
            {
                // When a connection line is removed, always just confirm disconnecting.
                // Never show "Insert Secondary Form" on a connection removal — insert is
                // only offered when the user actively draws a NEW connection onto an existing SF node.
                confirmRemoveConnectionOnly(connection, true);
            }
            else
            {
                if (isSecondaryFormConnectionDialogOpen || pendingSecondaryFormConnection) {
                    return;
                }
                //removeNode(connection.output_id, connection.input_id);//@kiran@12062025 - line commented to avoid removing node from flowy
                //@kiran@12062025 - Added confirmation before removing connection
                showFlowyConfirm({
                    badge: 'Delete',
                    html: 'Are you sure want to delete?',
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.value) {
                        removeNode(connection.output_id, connection.input_id);
                    }
                    else
                    {
                        restoreConnection(connection);
                    }
                });
            }
            //end@mitesh@25052026#FlowyChanges
        })
 
        editor.on('translate', function(position) {
           $('.modal').each(function() {
               if ($(this).closest('#flowy-right-panel').length) {
                   return;
               }
               $(this).css('left', -(position.x) + 'px');
               $(this).css('top', -(position.y) + 'px');
           });
        })
        /* DRAG EVENT */

        /* Mouse and Touch Actions */

        var elements = document.getElementsByClassName('drag-drawflow');
        for (var i = 0; i < elements.length; i++) {
            elements[i].addEventListener('touchend', drop, false);
            elements[i].addEventListener('touchmove', positionMobile, false);
            elements[i].addEventListener('touchstart', drag, false );
        }

        var mobile_item_selec = '';
        var mobile_last_move = null;
        function positionMobile(ev) {
            mobile_last_move = ev;
        }

        function allowDrop(ev) {
            ev.preventDefault();
        }

        function draggedNodeName(ev) {
            var source = ev.target && ev.target.closest ? ev.target.closest('.drag-drawflow') : ev.target;
            return source ? source.getAttribute('data-node') : '';
        }

        function workflowHasDiceNode() {
            var moduleData = {};
            if (editor && editor.drawflow && editor.drawflow.drawflow && editor.drawflow.drawflow[editor.module]) {
                moduleData = editor.drawflow.drawflow[editor.module].data || {};
            }
            for (var nodeId in moduleData) {
                if (moduleData.hasOwnProperty(nodeId) && moduleData[nodeId].class === 'main_form') {
                    return true;
                }
            }
            return document.querySelectorAll('#drawflow .drawflow-node.main_form').length > 0;
        }

        function lockDicePalette() {
            var items = document.querySelectorAll('.drag-drawflow.main_form');
            for (var i = 0; i < items.length; i++) {
                items[i].setAttribute('draggable', 'false');
            }
        }

        function lockSubFormPalette() {
            var items = document.querySelectorAll('.drag-drawflow.sub_form');
            for (var i = 0; i < items.length; i++) {
                items[i].setAttribute('draggable', 'false');
                if (items[i].getAttribute('data-subform-locked') === '1') {
                    continue;
                }
                items[i].setAttribute('data-subform-locked', '1');
                items[i].addEventListener('click', function (event) {
                    event.preventDefault();
                    if (typeof Swal !== 'undefined') {
                        showFlowyAlert('You cannot add a new Sub Form.');
                    }
                });
            }
        }

        function drag(ev) {
            var nodeName = draggedNodeName(ev);
            if (nodeName === 'sub_form') {
                if (ev.type === 'touchstart') {
                    mobile_item_selec = '';
                } else if (ev.preventDefault) {
                    ev.preventDefault();
                }
                return;
            }
            if (nodeName === 'main_form' && workflowHasDiceNode()) {
                if (ev.type === 'touchstart') {
                    mobile_item_selec = '';
                } else if (ev.preventDefault) {
                    ev.preventDefault();
                }
                return;
            }
            if (ev.type === "touchstart") {
                mobile_item_selec = ev.target.closest(".drag-drawflow").getAttribute('data-node');
            } else {
                ev.dataTransfer.setData("node", nodeName);
            }
        }

    function drop(ev) {
        if (ev.type === "touchend") {
            var parentdrawflow = document.elementFromPoint( mobile_last_move.touches[0].clientX, mobile_last_move.touches[0].clientY).closest("#drawflow");
            if(parentdrawflow != null) {
                addNodeToDrawFlow(mobile_item_selec, mobile_last_move.touches[0].clientX, mobile_last_move.touches[0].clientY);
            }
            mobile_item_selec = '';
        } else {
            ev.preventDefault();
            var data = ev.dataTransfer.getData("node");
            addNodeToDrawFlow(data, ev.clientX, ev.clientY);
        }

    }

    function addNodeToDrawFlow(name, pos_x, pos_y) {
        if(nodeNumber){
            nodeNumber = nodeNumber;
        }else{
            nodeNumber = 0;
        }
        var n = parseInt(nodeNumber)+1;

        if(editor.editor_mode === 'fixed') {
        return false;
        }
        pos_x = pos_x * ( editor.precanvas.clientWidth / (editor.precanvas.clientWidth * editor.zoom)) - (editor.precanvas.getBoundingClientRect().x * ( editor.precanvas.clientWidth / (editor.precanvas.clientWidth * editor.zoom)));
        pos_y = pos_y * ( editor.precanvas.clientHeight / (editor.precanvas.clientHeight * editor.zoom)) - (editor.precanvas.getBoundingClientRect().y * ( editor.precanvas.clientHeight / (editor.precanvas.clientHeight * editor.zoom)));

        switch (name) {
            case 'main_form':
                if (workflowHasDiceNode()) {
                    if (typeof Swal !== 'undefined') {
                        showFlowyAlert('You can add only one DICE in a workflow.');
                    }
                    return false;
                }
                // var ChecksheetFormCnt = $('.checksheet_name').length;
                // alert(ChecksheetFormCnt);
                // var currentLen = ChecksheetFormCnt - 1;
                var currentLen = totalCut - 1;
                var checksheetFormMV = document.getElementById("newForm_model").innerHTML;
                //var main_form = '<div class="main_form" id="check_sheet"><div class="title-box"><img src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/dice.svg" width="35px"><span class="checksheetShow ml-2" data-rel='+n+'>Checksheet</span> </div><div class="box"><input type="text" df-name></div></div>';

                var main_form = '<div class="main_form" id="check_sheet"><div class="title-box"><img src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/dice.svg" width="35px" class="checksheetShow" data-rel='+n+'><div class="checksheet_model modal" id="model_checksheet_'+n+'" data-rel='+n+' >'+checksheetFormMV+'</div><span class="checksheetShowText ml-2" data-rel='+n+'>DICE<color class="grayColor"></color></span> </div></div>';
                    $('form#createFlow').append('<input type="hidden" name="main_form_name['+n+']" id="main_form_name_'+n+'" value="">');
                    $('form#createFlow').append('<input type="hidden" name="is_sequence_wise_audit['+n+']" id="is_sequence_wise_audit_'+n+'" value="">');
                    $('form#createFlow').append('<input type="hidden" name="control_number" id="control_number1" value="">');
                    $('form#createFlow').append('<input type="hidden" name="fvf_main_type" id="fvf_main_type1" value="">');
                    $('form#createFlow').append('<input type="hidden" name="is_signature" id="is_signature1" value="">');
                    $('form#createFlow').append('<input type="hidden" name="is_section_wise_audit" id="is_section_wise_audit1" value="">');
                    $('form#createFlow').append('<input type="hidden" name="is_ncclose_mandatory" id="is_ncclose_mandatory1" value="">');
                    $('form#createFlow').append('<input type="hidden" name="is_hira_checksheet" id="is_hira_checksheet1" value="">');
                    $('form#createFlow').append('<input type="hidden" name="is_schedule_audit_form" id="is_schedule_audit_form1" value="">');
                    $('form#createFlow').append('<input type="hidden" name="nc_types" id="nc_types" value="1">');
                    editor.addNode('main_form', 0,  1, pos_x, pos_y, 'main_form', {'name':'Main Form'}, main_form );
                    lockDicePalette();
            break;
            case 'users':
                var userFormMV = document.getElementById("userModel").innerHTML;
                var users = '<div>\
                                <div class="title-box"><img class="usersShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/users.svg" width="35px">\
                                    <div class="user_model modal" id="model_user_'+n+'" data-rel="'+n+'" >'+userFormMV+'</div>\
                                <span class="ml-2" data-rel='+n+'>Users <color class="grayColor"></color></span>\
                                </div>\
                            </div>\
                            '; 
                /*var users = '<div>\
                                <div class="title-box"><img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px">\
                                    <span class="usersShow ml-2" data-rel='+n+'>Users</span>\
                                    <div class="box">\
                                    <select df=users class="form-control" id="selected_user_id" name="selected_user_id[]" multiple data-value="" style="width: 100%;" >\
                                        <?php
                                            foreach ($user_list as $key => $value) {
                                                if(!empty($edit_data) && $edit_data->selected_user_id && in_array($value->user_id, explode(',', $edit_data->selected_user_id))) {
                                                    $selected = "selected";
                                                }else{
                                                    $selected = "";
                                                }
                                        ?>
                                        <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>\
                                        <?php } ?>
                                    </select><div>\
                                </div>\
                            </div>\
                            ';*/
                    
                    //$('form#createFlow').append('<input type="hidden" name="selected_user_id['+n+']" id="selected_user_id_'+n+'" value="">');
                    //$('#selected_user_id').select2();
                editor.addNode('users', 1, 0, pos_x, pos_y, 'users', {'name':'Users'}, users );
            break;
            case 'action':
                var action = `
                    <div>
                        <div class="title-box"><img class="actionShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/action.svg" width="35px">
                        <span class="ml-2">Action</span>
                        </div>
                    </div>
                `;
                editor.addNode('action', 1, 0, pos_x, pos_y, 'action', { "action": 'Action','name':'Action'}, action );
            break;
            case 'approvers':
                var approverFormMV = document.getElementById("approver_model").innerHTML;
                var approvers = '<div>\
                            <div class="title-box"><img class="approversShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/approvers.svg" width="35px">\
                                <div class="approver_model modal" id="model_approver_'+n+'" data-rel="'+n+'" >'+approverFormMV+'</div>\
                                <span class="ml-2" data-rel='+n+'>Approvers <color class="grayColor"></color></span>\
                            </div>\
                        </div>\
                        ';
                //$('form#createFlow').append('<input type="hidden" name="selected_approver_id['+n+']" id="selected_approver_id_'+n+'" value="">');

                editor.addNode('approvers', 1, 0, pos_x, pos_y, 'approvers', {'name':'Approvers'}, approvers );
            break;
            case 'monitorUsers':
                var alarmMV = document.getElementById("monitor_users_model").innerHTML;
                var monitorUsers = '\
                    <div>\
                        <div class="title-box"> <img class="MonitorUserPopup" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/monitor.svg" width="35px">\
                        <div class="monitor_model modal" id="model_monitor_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                        <span class="ml-2" data-rel='+n+'>Monitor Users <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('monitorUsers', 1, 0, pos_x, pos_y, 'monitorUsers', {'name':'Monitor Users'}, monitorUsers );
                $('#blocklist').find('.monitorUsers').attr('draggable', false);
            break;
            case 'bulk_uplod':
                var bulkMV = document.getElementById("bulkUploadModel").innerHTML;
                var bulk_uplod = '\
                    <div>\
                        <div class="title-box"><img class="bulkShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/bulk.svg" width="35px">\
                            <div class="bulk_model modal" id="model_bulk_'+n+'" data-rel="'+n+'" >'+bulkMV+'</div>\
                            <span class="bulkShowText ml-2" data-rel='+n+'>Bulk Upload <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('bulk_uplod', 1, 0, pos_x, pos_y, 'bulk_uplod', { "channel": 'channel_3','name':'Bulk Upload'}, bulk_uplod );
            break;
            case 'schedule':
                var scheduleMV = document.getElementById("scheduleModel").innerHTML;
                var schedule = '\
                    <div>\
                        <div class="title-box scheduleDirect"> <img class="scheduleShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/schedule.svg" width="35px">\
                            <div class="schedule_model modal" id="model_schedule_'+n+'" data-rel="'+n+'" >'+scheduleMV+'</div>\
                            <span class="scheduleShowText ml-2" data-rel='+n+'>Schedule <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('schedule', 1, 0, pos_x, pos_y, 'schedule', { "channel": 'channel_3','name':'Schedule'}, schedule );
            break;
            case 'sub_form':
                if (typeof Swal !== 'undefined') {
                    showFlowyAlert('You cannot add a new Sub Form.');
                }
            break;
            case 'secondary_form':
                var secFormCnt = $('[name="secondary_form_name[]"]').length;
                var secFormMV = $("#secondary_model").clone();  //document.getElementById("secondary_model").innerHTML;
                secFormMV.find(':text').attr('id', 'secondary_form_name'+secFormCnt);
                secFormMV.find(':text').attr('data-value', secFormCnt);
                var secHtml = secFormMV.wrap("<div />").html();
                var secondary_form = '<div>\
                            <div class="title-box"><img class="secondaryForm" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/secondary-form.svg" width="35px">\
                                <div class="secondary_form_model modal" id="model_secondary_form_'+n+'" data-rel="'+n+'" >'+secHtml+'</div>\
                            <span class="" data-rel='+n+'>Secondary Form <color class="grayColor"></color></span>\
                            </div>\
                        </div>\
                        ';
                editor.addNode('secondary_form', 1, 1, pos_x, pos_y, 'secondary_form', {'name':'Secondary Form'}, secondary_form );
            break;
            case 'information_form'://@kiran@23052024#informationForm
                var secFormCnt = $('[name="information_form_name[]"]').length;
                var secFormMV = $("#information_model").clone();
                secFormMV.find(':text').attr('id', 'information_form_name'+secFormCnt);
                secFormMV.find(':text').attr('data-value', secFormCnt);
                var secHtml = secFormMV.wrap("<div />").html();
                var information_form = '<div>\
                    <div class="title-box"><img class="informationForm" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/information.svg" width="35px">\
                            <div class="information_form_model modal" id="model_information_form_'+n+'" data-rel="'+n+'" >'+secHtml+'</div>\
                        <span class="" data-rel='+n+'>Information Form <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
                editor.addNode('information_form', 1, 0, pos_x, pos_y, 'information_form', {'name':'Information Form'}, information_form );
            break;
            case 'sap':
                var sapMV = document.getElementById("sapModel").innerHTML;
                var sap = '\
                    <div>\
                        <div class="title-box"> <img class="sapShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/sap.svg" width="35px">\
                            <div class="sap_model modal" id="model_sap_'+n+'" data-rel="'+n+'" >'+sapMV+'</div>\
                            <span class="sapShowText ml-2" data-rel='+n+'>SAP <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('sap', 1, 0, pos_x, pos_y, 'sap', { "channel": 'channel_3','name':'SAP'}, sap );
            break;
            case 'alarm':
                var alarmMV = document.getElementById("alarmModel").innerHTML;
                var alarm = '\
                    <div>\
                        <div class="title-box"> <img class="alarmShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/alarm.svg" width="35px">\
                            <div class="alarm_model modal" id="model_alarm_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                            <span class="alarmShowText ml-2" data-rel='+n+'>Alarm <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('alarm', 1, 1, pos_x, pos_y, 'alarm', { "channel": 'channel_3','name':'Alarm'}, alarm );
            break;
            case 'machine':
                var machineMV = document.getElementById("machineModel").innerHTML;
                var machine = '\
                    <div>\
                        <div class="title-box"> <img class="machineShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/machine.svg" width="35px">\
                            <div class="machine_model modal" id="model_machine_'+n+'" data-rel="'+n+'" >'+machineMV+'</div>\
                            <span class="machineShowText ml-2" data-rel='+n+'>Machine <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('machine', 1, 0, pos_x, pos_y, 'machine', { "channel": 'channel_3','name':'Machine'}, machine );
            break;
            case 'withdraw'://Process-categorization
                var withdrawMV = document.getElementById("procesCategorisationModel").innerHTML;
                var withdraw = '\
                    <div>\
                        <div class="title-box processCategoriRedirect"> <img class="categorisationShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/categorisation.svg" width="35px">\
                            <div class="categorisation_model modal" id="model_categorisation_'+n+'" data-rel="'+n+'" >'+withdrawMV+'</div>\
                            <span class="categorisationShowText ml-2" data-rel='+n+'>Process Categorisation <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('withdraw', 1, 0, pos_x, pos_y, 'withdraw', { "channel": 'channel_3','name':'Process Categorisation'}, withdraw );
            break;
            case 'non-conformity'://Termination
                var nonConfirmativeMV = document.getElementById("processTerminateModel").innerHTML;
                var non_conformity = '\
                    <div>\
                        <div class="title-box processTermiDirect"> <img class="terminateShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/terminate.svg" width="35px">\
                            <div class="terminate_model modal" id="model_terminate_'+n+'" data-rel="'+n+'" >'+nonConfirmativeMV+'</div>\
                            <span class="terminateShowText ml-2" data-rel='+n+'>Process Terminate <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('non-conformity', 1, 0, pos_x, pos_y, 'non-conformity', { "channel": 'channel_3','name':'Process Terminate'}, non_conformity );
            break;
            case 'deviation'://If-block
                var ifbMV = document.getElementById("ifbModel").innerHTML;
                var deviation = `
                    <div>
                        <div class="title-box IfBlockRedirect">
                            <img src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/if-block.svg" width="35px"> If block
                        </div>
                        <div class="ifb_model modal" id="ifb_model_${n}" data-rel="${n}" >${ifbMV}</div>
                    </div>
                `;
                editor.addNode('deviation', 1, 1, pos_x, pos_y, 'deviation', { "channel": 'channel_3','name':'If Block'}, deviation );
            break;
            case 'man':
                var man = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px">Man
                        </div>
                    </div>
                `;
                editor.addNode('man', 1, 0, pos_x, pos_y, 'man', { "channel": 'channel_3','name':'Man'}, man );
            break;
            case 'material':
                var materialMV = document.getElementById("materialModel").innerHTML;
                var material = '\
                    <div>\
                        <div class="title-box"> <img class="materialShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/material.svg" width="35px">\
                            <div class="material_model modal" id="model_material_'+n+'" data-rel="'+n+'" >'+materialMV+'</div>\
                            <span class="materialShowText ml-2" data-rel='+n+'>Material <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('material', 1, 0, pos_x, pos_y, 'material', { "channel": 'channel_3','name':'Material'}, material );
            break;
            case 'method':
                var methodMV = document.getElementById("methodModel").innerHTML;
                var method = '\
                    <div>\
                        <div class="title-box"> <img class="methodShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/method.svg" width="35px">\
                            <div class="method_model modal" id="model_method_'+n+'" data-rel="'+n+'" >'+methodMV+'</div>\
                            <span class="methodShowText ml-2" data-rel='+n+'>Method <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('method', 1, 0, pos_x, pos_y, 'method', { "channel": 'channel_3','name':'Method'}, method );
            break;
            case 'squentialApprover':
                var squentialApproverMV = document.getElementById("squentialApproverModel").innerHTML;
                var squentialApprover = '\
                    <div>\
                        <div class="title-box"> <img class="seqApprovalShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/seq-approver.svg" width="35px">\
                            <div class="sa_model modal" id="sa_model_'+n+'" data-rel="'+n+'" >'+squentialApproverMV+'</div>\
                            <span class="seqApprovalShowText ml-2" data-rel='+n+'>Squential Approver <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('squentialApprover', 1, 0, pos_x, pos_y, 'squentialApprover', { "channel": 'channel_3','name':'Sequential Approver'}, squentialApprover );
            break;
            case 'tool':
                var tool = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/Tool.png" width="35px">Tool
                        </div>
                    </div>
                `;
                editor.addNode('tool', 1, 0, pos_x, pos_y, 'tool', { "channel": 'channel_3','name':'Tool'}, tool );
            break;
            case 'bot':
                var botMV = document.getElementById("bot_model").innerHTML;
                var bot = '\
                    <div>\
                        <div class="title-box"> <img class="botShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/bot.svg" width="35px">\
                            <div class="bot_model modal" id="model_bot_'+n+'" data-rel="'+n+'" >'+botMV+'</div>\
                            <span class="botShowText ml-2" data-rel='+n+'>Bot <color class="redColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('bot', 1, 0, pos_x, pos_y, 'bot', { "channel": 'channel_3','name':'Bot'}, bot );
            break;
            case 'termination':
                var termination = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/Terminate.png" width="35px">Termination
                        </div>
                    </div>
                `;
                editor.addNode('termination', 1, 0, pos_x, pos_y, 'termination', { "channel": 'channel_3','name':'Termination'}, termination );
            break;
            case 'notify':
                var notifyMV = document.getElementById("notifyModel").innerHTML;
                var notify = '\
                    <div>\
                        <div class="title-box"> <img class="notifyShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/notify.svg" width="35px">\
                            <div class="notify_model modal" id="model_notify_'+n+'" data-rel="'+n+'" >'+notifyMV+'</div>\
                            <span class="notifyShowText ml-2" data-rel='+n+'>Notify <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('notify', 1, 0, pos_x, pos_y, 'notify', { "channel": 'channel_3','name':'Notify'}, notify );
            break;
            case 'delayNotify':
                var dnotifyMV = document.getElementById("dNotifyModel").innerHTML;
                var dnotify = '\
                    <div>\
                        <div class="title-box"> <img class="dnotifyShow" src="<?=site_url()?>assets/flowy-master/demo/assets/flowy-ui/delay-notify.svg" width="35px">\
                            <div class="dnotify_model modal" id="model_dnotify_'+n+'" data-rel="'+n+'" >'+dnotifyMV+'</div>\
                            <span class="dnotifyShowText ml-2" data-rel='+n+'>Delay Notify <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                ';
                editor.addNode('delayNotify', 1, 0, pos_x, pos_y, 'delayNotify', { "channel": 'channel_3','name':'Delay Notify'}, dnotify );
            break;
            case 'escalation':
                var escalation = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/Escalation.png" width="35px">Escalation
                        </div>
                    </div>
                `;
                editor.addNode('escalation', 1, 0, pos_x, pos_y, 'escalation', { "channel": 'channel_3','name':'Escalation'}, escalation );
            break;
            default:
        }
    }

    function changeModule(event) {
      var all = document.querySelectorAll(".menu ul li");
        for (var i = 0; i < all.length; i++) {
          all[i].classList.remove('selected');
        }
      event.target.classList.add('selected');
    }

    function changeMode(option) {
      if(option == 'lock') {
        lock.style.display = 'none';
        unlock.style.display = 'block';
      } else {
        lock.style.display = 'block';
        unlock.style.display = 'none';
      }
    }

    function removeNode(output_id, input_id) {
        var csrf_token = $('[name="csrf_token"]').val();

        $.ajax({
            type : 'post',
            url  :   '<?= site_url()?>admin/form_via_form/FormViaFormGuiController/formViaFormMainRemoveNode',
            data : {node1:output_id,node2:input_id,fvf_main_form_id:'<?=$fvf_main_form_id?>',csrf_token:csrf_token},
            success : function(data){
                //$('[name="csrf_token"]').val(data);//Commented by @mitesh@21112024 as we already have csrf token so no need to update it
            }
        });
    }

    function getTableQuestionList(table, table_column, table_id, fields=null, selected_id=null, append_id=null) {
        var csrf_token = $('[name="csrf_token"]').val();

        $.ajax({
            type : 'post',
            url  :   '<?= site_url()?>admin/form_via_form/FormViaFormGuiController/getTableQuestion',
            data : {table:table,table_column:table_column,table_id:table_id,fields:fields,csrf_token:csrf_token},
            success : function(data){
                quesData = JSON.parse(data);
                var $select_line = '';
                if(quesData.length > 0) {
                    $.each(quesData, function(index, item) {
                        var f = '';
                        var selected = "";
                        var qname = '';
                        var ques_select2 = selected_id.split(",");
                        if(table == 'form_via_form_main_fields'){
                            f = item.fvf_main_field_id;
                            qname = item.fvf_main_field_name;
                            if(ques_select2.indexOf(item.fvf_main_field_id) !== -1){
                                selected = "selected";
                            }
                        }
                        if(table == 'form_via_form_sub_fields'){
                            f = item.fvf_sub_field_id;
                            qname = item.fvf_sub_field_name;
                            if(ques_select2.indexOf(item.fvf_sub_field_id) !== -1){
                                selected = "selected";
                            }
                        }
                        //now you can access properties using dot notation
                        $select_line += "<option value=\"" + f + "\" "+selected+">" + qname + "</option>";
                    });    
                }
                //return $select_line;
                if(append_id) {
                    $('#'+append_id).html($select_line);    
                }
                
            }
        });   
    }

    <?php if (!empty($edit_data)) : ?>
    (function recoverMissingWorkflowCanvas() {
        var moduleData = editor.drawflow.drawflow[editor.module].data || {};
        var hasMainForm = false;

        for (var nodeId in moduleData) {
            if (moduleData.hasOwnProperty(nodeId) && moduleData[nodeId].class === 'main_form') {
                hasMainForm = true;
                break;
            }
        }

        if (!hasMainForm) {
            var parentNodeNo = <?= !empty($edit_data->parent_node_no) ? (int) $edit_data->parent_node_no : 1 ?>;
            nodeNumber = parentNodeNo > 0 ? parentNodeNo - 1 : 0;
            totalCut = parentNodeNo > 0 ? parentNodeNo : 1;

            var drawflowEl = document.getElementById('drawflow');
            if (drawflowEl) {
                var rect = drawflowEl.getBoundingClientRect();
                addNodeToDrawFlow('main_form', rect.left + (rect.width / 2), rect.top + 120);
                if (typeof Swal !== 'undefined') {
                    showFlowyAlert('Workflow restored', 'Saved workflow data was invalid. A main form node was recreated — please review your workflow and click Commit to save.');
                }
            }
        }
    })();
    <?php endif; ?>
    if (workflowHasDiceNode()) {
        lockDicePalette();
    }
    lockSubFormPalette();
</script>