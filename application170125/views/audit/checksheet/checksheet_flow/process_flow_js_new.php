<script type="text/javascript">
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
        <?php /*if(!empty($edit_data)) : ?>
            editor.drawflow = <?=($edit_data->flowdata);?>
        <?php endif;*/?>

        <?php if(!empty($edit_data)){?>
            editor.drawflow = <?=$edit_data->flowdata;?>
        <?php }?>

        <?php if(!empty($alarmdata)){?>
            editor.drawflow = <?=$alarmdata->flowdata;?>
        <?php }?>
       
        editor.start();


        // Events!
        editor.on('nodeCreated', function(id) {
            nodeNumber = id;
            console.log("Node created " + id);
            var class_name = $("#node-"+id).attr('class').split(' ')[1];
            console.log(class_name);
            if(class_name == "main_form"){
               // totalCut = totalCut + 1;
               var appendHTML = '<input type="hidden" name="main_node['+id+']" value="'+class_name+'" />';
            }
            else if(class_name == "sub_form"){
               // totalCut = totalCut + 1;
               var appendHTML = '<input type="hidden" name="sub_form['+id+'][]" value="'+class_name+'" />';
               $('form#createFlow').append('<input type="hidden" name="sub_form_name['+id+']" id="sub_form_name_'+id+'" value="">');
            }
            else{
                var appendHTML = '<input type="hidden" name="node['+id+']" value="'+class_name+'" />';
            }


            if(class_name == "users"){
                $('form#createFlow').append('<input type="hidden" name="selected_user_id['+id+']" id="selected_user_id_'+id+'" value="">');
            }

            if(class_name == "approvers"){
                $('form#createFlow').append('<input type="hidden" name="selected_approver_id['+id+']" id="selected_approver_id_'+id+'" value="">');
            }

            
            $('#createFlow').append(appendHTML);

            dataArray[id] = class_name;
        })

        editor.on('nodeRemoved', function(id) {
            console.log("Node removed " + id);
        })

        editor.on('nodeSelected', function(id) {
            console.log("Node selected " + id);
        })

        editor.on('moduleCreated', function(name) {
            console.log("Module Created " + name);
        })

        editor.on('moduleChanged', function(name) {
            console.log("Module Changed " + name);
        })

        editor.on('connectionCreated', function(connection) {
            //alert('connection made output : '+connection.output_id+ ' input: '+connection.input_id);
            var data_txt = [];
            var output_id = connection.output_id;
            var input_id = connection.input_id;
            if(checksheetArray.output_id == undefined){
            }else{
                data_txt.push(checksheetArray.output_id);
            }
            var output_class = $("#node-"+connection.output_id).attr('class').split(' ')[1];
            var input_class = $("#node-"+connection.input_id).attr('class').split(' ')[1];
            console.log(output_class+"_"+connection.output_id);
            console.log(input_class+"_"+connection.input_id);


            var appendHTML = '<input type="hidden" name="connector[]" value="'+connection.output_id+'_'+connection.input_id+'" />';
            $('#createFlow').append(appendHTML);

            if(output_class == 'sub_form'){
                var subFormIndex = $('#node-'+connection.output_id).find('[name="sub_form_name[]"]').attr('data-value');
                if(input_class == 'users'){
                    $('#node-'+connection.input_id).find('[name="selected_user_id[]"]').attr('data-value', subFormIndex+'1');    
                }

                if(input_class == 'approvers'){
                    $('#node-'+connection.input_id).find('[name="checksheet_approvers[]"]').attr('data-value', subFormIndex+'1');    
                }
                
            }

            // data_txt.push(input_class);

            // data_txt[output_class] = input_class;
            checksheetArray.output_id = data_txt;
            // console.log(checksheetArray.output_id);

            // data_txt = checksheetArray[connection.output_id];
            // data_txt[connection.output_id] = connection.output_id 

            // checksheetArray[connection.input_id] = 
            // console.log('Connection created');
            // console.log(connection);

            // console.log(dataArray);
            // console.log(connection.input_id);
            // console.log(connection.output_id);
        })

        editor.on('connectionRemoved', function(connection) {
          // console.log('Connection removed');
            console.log(connection);
        })
 
        editor.on('nodeMoved', function(id) {
          // console.log("Node moved " + id);
        })

        editor.on('zoom', function(zoom) {
          // console.log('Zoom level ' + zoom);
        })

        editor.on('translate', function(position) {
          // console.log('Translate x:' + position.x + ' y:'+ position.y);
        })

        editor.on('addReroute', function(id) {
          // console.log("Reroute added " + id);
        })

        editor.on('removeReroute', function(id) {
          // console.log("Reroute removed " + id);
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

        function drag(ev) {
            console.log(ev);
            if (ev.type === "touchstart") {
                mobile_item_selec = ev.target.closest(".drag-drawflow").getAttribute('data-node');
            } else {
                ev.dataTransfer.setData("node", ev.target.getAttribute('data-node'));
            }
        }

    function drop(ev) {
        console.log(id);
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
                    console.log('node no:'+ n);

                    var currentLen = totalCut - 1;
                    var checksheetFormMV = document.getElementById("checksheet_model").innerHTML;
                    
                    var main_form = '<div class="main_form" id="check_sheet"><div class="title-box"><img src="<?=site_url()?>assets/flowy-master/demo/assets/checksheet.png" width="35px"><div class="checksheet_model modal" id="model_checksheet_'+n+'" data-rel='+n+' >'+checksheetFormMV+'</div><span class="checksheetShow ml-2" data-rel='+n+'>New Checksheet <color class="grayColor"></color></span> </div></div>';
                        
                        $('form#createFlow').append('<input type="hidden" name="main_form_name['+n+']" id="main_form_name_'+n+'" value="">');
                        $('form#createFlow').append('<input type="hidden" name="is_sequence_wise_audit['+n+']" id="is_sequence_wise_audit_'+n+'" value="">');
                        //{"name":''}
                    editor.addNode('main_form', 1,  0, pos_x, pos_y, 'main_form', {}, main_form );

                    $('#blocklist').find('.main_form').attr('draggable', false);
                break;
            case 'users':
                    console.log('node no:'+ n);
                    var userFormMV = document.getElementById("userModel").innerHTML;
                    
                    var users = '<div>\
                                    <div class="title-box"><img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px">\
                                        <div class="user_model modal" id="model_user_'+n+'" data-rel="'+n+'" >'+userFormMV+'</div>\
                                    <span class="usersShow ml-2" data-rel='+n+'>Users <color class="grayColor"></color></span>\
                                    </div>\
                                </div>\
                                '; 

                    editor.addNode('users', 1, 0, pos_x, pos_y, 'users', {}, users );
                break;
            case 'action':
                    var action = `
                    <div>
                        <div class="title-box"><img src="<?=site_url()?>assets/flowy-master/demo/assets/action.png" width="35px">
                        <span class="actionShow ml-2">Action</span>
                        </div>
                    </div>
                    `;
                    editor.addNode('action', 1, 1, pos_x, pos_y, 'action', { "action": 'Action'}, action );

                    $('#blocklist').find('.action').attr('draggable', false);
                break;
            case 'approvers':
                    var approverFormMV = document.getElementById("approver_model").innerHTML;
                    var approvers = '<div>\
                                <div class="title-box"><img src="<?=site_url()?>assets/flowy-master/demo/assets/approvers.png" width="35px">\
                                    <div class="approver_model modal" id="model_approver_'+n+'" data-rel="'+n+'" >'+approverFormMV+'</div>\
                                <span class="approversShow ml-2" data-rel='+n+'>Approvers <color class="grayColor"></color></span>\
                                </div>\
                            </div>\
                            ';

                    editor.addNode('approvers', 1, 1, pos_x, pos_y, 'approvers', {}, approvers );

                    $('#blocklist').find('.approvers').attr('draggable', false);
                break;
            case 'bulk_uplod':
                    var bulk_uplod = `
                    <div>
                        <div class="title-box"><img src="<?=site_url()?>assets/flowy-master/demo/assets/bulk_uplod.png" width="35px">Bulk Upload
                        </div>
                    </div>
                    `;
                    editor.addNode('bulk_uplod', 1, 0, pos_x, pos_y, 'bulk_uplod', { "channel": 'channel_3'}, bulk_uplod );

                    $('#blocklist').find('.bulk_uplod').attr('draggable', false);
                break;
            case 'schedule':
                    var schedule = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">
                            <span class="ScheduleDiv ml-2">Schedule</span>
                        </div>
                    </div>
                    `;
                    editor.addNode('schedule', 1, 0, pos_x, pos_y, 'schedule', { "channel": 'channel_3'}, schedule );

                    $('#blocklist').find('.schedule').attr('draggable', false);
                break;
            case 'checksheetUsers':
                    var alarmMV = document.getElementById("checksheet_users_model").innerHTML;
                    var checksheetUsers = '\
                    <div>\
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px">\
                            <div class="checksheet_user_model modal" id="model_checksheet_user_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                                <span class="ChecksheetUserPopup ml-2" data-rel='+n+'>Users <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
                    editor.addNode('checksheetUsers', 1, 0, pos_x, pos_y, 'checksheetUsers', {}, checksheetUsers );

                    $('#blocklist').find('.checksheetUsers').attr('draggable', false);
                break;
            case 'monitorUsers':
                    var alarmMV = document.getElementById("users_model").innerHTML;
                    var monitorUsers = '\
                    <div>\
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px">\
                            <div class="monitor_model modal" id="model_monitor_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                                <span class="MonitorUserPopup ml-2" data-rel='+n+'>Monitor Users <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
                    editor.addNode('monitorUsers', 1, 0, pos_x, pos_y, 'monitorUsers', {}, monitorUsers );

                    $('#blocklist').find('.monitorUsers').attr('draggable', false);
                break;
            case 'sub_form':
                    console.log('node no:'+ n);
                    var subFormCnt = $('[name="sub_form_name[]"]').length;
                    var subFormMV = $("#subForm_model").clone();  //document.getElementById("subForm_model").innerHTML;
                    subFormMV.find(':text').attr('id', 'sub_form_name_'+subFormCnt);
                    subFormMV.find(':text').attr('data-value', subFormCnt);
                    var subHtml = subFormMV.wrap("<div />").html();
                    var sub_form = '<div>\
                                <div class="title-box"><img src="<?=site_url()?>assets/image_used/sub_form.png" width="35px">\
                                    <div class="sub_form_model modal" id="model_sub_form_'+n+'" data-rel="'+n+'" >'+subHtml+'</div>\
                                <span class="subForm" data-rel='+n+'>Sub Form <color class="grayColor"></color></span>\
                                </div>\
                            </div>\
                            ';

                    //$('form#createFlow').append('<input type="hidden" name="sub_form_name['+n+']" id="sub_form_name_'+n+'" value="">');
                    editor.addNode('sub_form', 1, 1, pos_x, pos_y, 'sub_form', {}, sub_form );
                break;
            case 'sap':
                    var sap = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/sap.png" width="35px">SAP
                        </div>
                    </div>
                    `;
                    editor.addNode('sap', 1, 0, pos_x, pos_y, 'sap', { "channel": 'channel_3'}, sap );
                break;
            case 'alarm':
                    var alarmMV = document.getElementById("alarmModel").innerHTML;
                    var alarm = '\
                    <div>\
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/alarm.png" width="35px">\
                            <div class="alarm_model modal" id="model_alarm_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                                <span class="AlarmPopup ml-2" data-rel='+n+'>New Alarm <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
                    editor.addNode('alarm', 1, 1, pos_x, pos_y, 'alarm', { "channel": 'channel_3'}, alarm );

                    $('#blocklistAlaram').find('.alarm').attr('draggable', false);
                break;
            case 'alarmUsers':
                    var alarmMV = document.getElementById("users_model").innerHTML;
                    var alarmUsers = '\
                    <div>\
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/action.png" width="35px">\
                            <div class="alarm_model modal" id="model_alarm_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                                <span class="AlarmUserPopup ml-2" data-rel='+n+'>Action <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
                    editor.addNode('alarmUsers', 1, 1, pos_x, pos_y, 'alarmUsers', {}, alarmUsers );

                    $('#blocklistAlaram').find('.alarmUsers').attr('draggable', false);
                break;
            case 'alarmResources':
                    var alarmMV = document.getElementById("alarm_resource_model").innerHTML;
                    var alarmResources = '\
                    <div>\
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/resource.png" width="35px">\
                            <div class="alarm_resource_model modal" id="model_alarm_resource_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                                <span class="AlarmResourcePopup ml-2" data-rel='+n+'>Resources <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
                    editor.addNode('alarmResources', 1, 1, pos_x, pos_y, 'alarmResources', {}, alarmResources );

                    $('#blocklistAlaram').find('.alarmResources').attr('draggable', false);
                break;
            case 'alarmResourcesNew':
                    var alarmMV = document.getElementById("alarm_resource_model_new").innerHTML;
                    var alarmResources = '\
                    <div>\
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/resource.png" width="35px">\
                            <div class="alarm_resource_model_new modal" id="model_alarm_resource_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                                <span class="AlarmResourcePopupNew ml-2" data-rel='+n+'>Resources <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
                    editor.addNode('alarmResources', 1, 1, pos_x, pos_y, 'alarmResources', {}, alarmResources );

                    $('#blocklistAlaram').find('.alarmResources').attr('draggable', false);
                break;
            case 'alarmApprovers':
                    var alarmMV = document.getElementById("alarm_approver_model").innerHTML;
                    var alarmApprovers = '\
                    <div>\
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/approvers.png" width="35px">\
                            <div class="alarm_approver_model modal" id="model_alarm_approvers_'+n+'" data-rel="'+n+'" >'+alarmMV+'</div>\
                                <span class="AlarmApproverPopup ml-2" data-rel='+n+'>Approvers <color class="grayColor"></color></span>\
                        </div>\
                    </div>\
                    ';
                    editor.addNode('alarmApprovers', 1, 1, pos_x, pos_y, 'alarmApprovers', {}, alarmApprovers );

                    $('#blocklistAlaram').find('.alarmApprovers').attr('draggable', false);
                break;
            case 'machine':
                    var machine = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/resource.png" width="35px">Machine
                        </div>
                    </div>
                    `;
                    editor.addNode('machine', 1, 1, pos_x, pos_y, 'machine', { "channel": 'channel_3'}, machine );
                break;
            case 'withdraw':
                    var withdraw = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Withdraw
                        </div>
                    </div>
                    `;
                    editor.addNode('withdraw', 1, 0, pos_x, pos_y, 'withdraw', { "channel": 'channel_3'}, withdraw );
                break;
            case 'non-conformity':
                    var non_conformity = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Non-conformity
                        </div>
                    </div>
                    `;
                    editor.addNode('non-conformity', 1, 0, pos_x, pos_y, 'non-conformity', { "channel": 'channel_3'}, non_conformity );
                break;
            case 'deviation':
                    var deviation = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Deviation
                        </div>
                    </div>
                    `;
                    editor.addNode('deviation', 1, 0, pos_x, pos_y, 'deviation', { "channel": 'channel_3'}, deviation );
                break;
            case 'man':
                    var man = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Man
                        </div>
                    </div>
                    `;
                    editor.addNode('man', 1, 0, pos_x, pos_y, 'man', { "channel": 'channel_3'}, man );
                break;
            case 'material':
                    var material = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Material
                        </div>
                    </div>
                    `;
                    editor.addNode('material', 1, 0, pos_x, pos_y, 'material', { "channel": 'channel_3'}, material );
                break;
            case 'method':
                    var method = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Method
                        </div>
                    </div>
                    `;
                    editor.addNode('method', 1, 0, pos_x, pos_y, 'method', { "channel": 'channel_3'}, method );
                break;
            case 'tool':
                    var tool = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Tool
                        </div>
                    </div>
                    `;
                    editor.addNode('tool', 1, 0, pos_x, pos_y, 'tool', { "channel": 'channel_3'}, tool );
                break;
            case 'bot':
                    var bot = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Bot
                        </div>
                    </div>
                    `;
                    editor.addNode('bot', 1, 0, pos_x, pos_y, 'bot', { "channel": 'channel_3'}, bot );
                break;
            case 'termination':
                    var termination = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Termination
                        </div>
                    </div>
                    `;
                    editor.addNode('termination', 1, 0, pos_x, pos_y, 'termination', { "channel": 'channel_3'}, termination );
                break;
            case 'notify':
                    var notify = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Notify
                        </div>
                    </div>
                    `;
                    editor.addNode('notify', 1, 0, pos_x, pos_y, 'notify', { "channel": 'channel_3'}, notify );
                break;
            case 'escalation':
                    var escalation = `
                    <div>
                        <div class="title-box"> <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px">Escalation
                        </div>
                    </div>
                    `;
                    editor.addNode('escalation', 1, 0, pos_x, pos_y, 'escalation', { "channel": 'channel_3'}, escalation );
                break;
            default:
        }

      //$('#selected_user_id').select2();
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
</script>



<!-- <script type="text/javascript">
    $(document).ready(function(){
        <?php if(!empty($alarmdata) && !empty($alarmdata->alarm_name)) { ?>
            $("#newalarm").text("<?=$alarmdata->alarm_name;?>");

            $("#5-icon").css("pointer-events","none");
            $("#6-icon").css("pointer-events","none");
            $("#7-icon").css("pointer-events","none");
            $("#8-icon").css("pointer-events","none");
        <?php }?>
        <?php if(!empty($edit_data) && !empty($edit_data->checksheet_name)) { ?>
            $("#newchecksheetId").text("<?=$edit_data->checksheet_name;?>");

            $("#1-icon").css("pointer-events","none");
            $("#2-icon").css("pointer-events","none");
            $("#3-icon").css("pointer-events","none");
            $("#4-icon").css("pointer-events","none");
        <?php }?>
    });
    document.addEventListener("DOMContentLoaded", function(){
        var rightcard = false;
        var tempblock;
        var tempblock2;
        flowy(document.getElementById("canvas"), drag, release, snapping);
        function addEventListenerMulti(type, listener, capture, selector) {
            var nodes = document.querySelectorAll(selector);
            for (var i = 0; i < nodes.length; i++) {
                nodes[i].addEventListener(type, listener, capture);
            }
        }
        
        if(checksheet_id){
          flowy.import(<?=$edit_data ? $edit_data->flowdata : "";?>);
        }

        if(alarm_id){
          flowy.import(<?=$alarmdata ? $alarmdata->flowdata : "";?>);
        }

        function snapping(drag, first) {
            var grab = drag.querySelector(".grabme");
            grab.parentNode.removeChild(grab);
            var blockin = drag.querySelector(".blockin");
            blockin.parentNode.removeChild(blockin);
            
            if (drag.querySelector(".blockelemtype").value == "1") {
                
                drag.innerHTML += "<div class='ChecksheetPopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/checksheet.png' class='icon-drag'><p class='blockyname' id='newchecksheetId'>New Checksheet</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Create checksheet to audit.</div></div>";

                $("#1-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "2") {
                
                drag.innerHTML += "<div class='ResourcePopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/resource.png' class='icon-drag'><p class='blockyname'>Resources</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Assign Resource.</div></div>";

                $("#2-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "3") {
                
                drag.innerHTML += "<div class='ActionPopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/action.png' class='icon-drag'><p class='blockyname'>Action</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Assign Action.</div></div>";

                $("#3-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "4") {
                
                drag.innerHTML += "<div class='ApproverPopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/approvers.png' class='icon-drag'><p class='blockyname'>Approvers</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Assign Approvers.</div></div>";

                $("#4-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "9") {
                
                drag.innerHTML += "<div class=''><div class='blockyleft'><img src='"+imageicon_url+"assets/bulk_uplod.png' class='icon-drag'><p class='blockyname'>Bulk Upload</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Upload your checksheet.</div></div>";

                $("#9-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "10") {
                
                drag.innerHTML += "<div class='ScheduleDiv'><div class='blockyleft'><img src='"+imageicon_url+"assets/event.png' class='icon-drag'><p class='blockyname'>Schedule</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Create checksheet schedule.</div></div>";

                $("#10-icon").css("pointer-events","none");

            }

            if (drag.querySelector(".blockelemtype").value == "5") {
                
                drag.innerHTML += "<div class='AlarmPopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/alarm.png' class='icon-drag'><p class='blockyname' id='newalarm'>New Alarm</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Create alarm to notify user.</div></div>";

                $("#5-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "6") {
                
                drag.innerHTML += "<div class='AlarmUserPopup'><div class='blockyleft'><img src='"+site_url+"assets/flowy-master/demo/assets/action.png' class='icon-drag'><p class='blockyname'>Action</p></div><div class='blockydiv'></div><div class='blockyinfo'>Assign user.</div></div>";

                $("#6-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "7") {
                
                drag.innerHTML += "<div class='AlarmResourcePopup'><div class='blockyleft'><img src='"+imageicon_url+"assets/resource.png' class='icon-drag'><p class='blockyname'>Resources</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Assign Resource.</div></div>";

                $("#7-icon").css("pointer-events","none");

            } else if (drag.querySelector(".blockelemtype").value == "8") {
                
                drag.innerHTML += "<div class='AlarmApproverPopup'><div class='blockyleft'><img src='"+site_url+"assets/image_used/validation.png' class='icon-drag'><p class='blockyname'>Approvers</p></div></div><div class='blockydiv'></div><div class='blockyinfo'>Assign Approvers.</div></div>";

                $("#8-icon").css("pointer-events","none");

            }

            return true;
        }
        function drag(block) {
            block.classList.add("blockdisabled");
            tempblock2 = block;
        }
        function release() {
            if (tempblock2) {
                tempblock2.classList.remove("blockdisabled");
            }
        }
        
        document.getElementById("removeblockid").addEventListener("click", function(){
            flowy.deleteBlocks();
            $("#1-icon").css("pointer-events","visible");
            $("#2-icon").css("pointer-events","visible");
            $("#3-icon").css("pointer-events","visible");
            $("#4-icon").css("pointer-events","visible");

            
            //document.getElementById("createFlow").reset();
            //$('#createFlow').find("input[type=hidden],input[type=text],select,textarea").val("");
        });

        var aclick = false;
        var noinfo = false;
        var beginTouch = function (event) {
            aclick = true;
            noinfo = false;
            if (event.target.closest(".create-flowy")) {
                noinfo = true;
            }
        }
        var checkTouch = function (event) {
            aclick = false;
        }
        var doneTouch = function (event) {
            if (event.type === "mouseup" && aclick && !noinfo) {
              if (!rightcard && event.target.closest(".block") && !event.target.closest(".block").classList.contains("dragging")) {
                    tempblock = event.target.closest(".block");
                    rightcard = true;
                    //document.getElementById("properties").classList.add("expanded");
                    //document.getElementById("propwrap").classList.add("itson");
                    tempblock.classList.add("selectedblock");
               }
            }
        }

        addEventListener("mousedown", beginTouch, false);
        addEventListener("mousemove", checkTouch, false);
        addEventListener("mouseup", doneTouch, false);
        addEventListenerMulti("touchstart", beginTouch, false, ".block");
    });
</script> -->