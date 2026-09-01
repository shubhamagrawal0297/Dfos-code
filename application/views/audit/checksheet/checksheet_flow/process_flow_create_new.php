<?php 
// echo "<pre>";print_r($alarmdata->parameter_type);exit();
$this->load->view("layout/header_flow"); ?>

<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

<script src="<?=site_url();?>assets/js/drawflow.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js" integrity="sha256-KzZiKy0DWYsnwMF+X1DvQngQ2/FxF7MF3Ff72XcpuPs=" crossorigin="anonymous"></script>
<link href='<?=site_url();?>assets/flowy-master/demo/styles.css' rel='stylesheet' type='text/css'>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/drawflow.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/beautiful.css" />
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" integrity="sha256-h20CPZ0QyXlBuAw7A+KluUYx/3pK+c7lYEpqLTlxjYQ=" crossorigin="anonymous" />
<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet"> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="https://unpkg.com/micromodal/dist/micromodal.min.js"></script>

<style type="text/css">
    .modal {
       display: none; 
       position: fixed;
       z-index: 1;
       left: 0;
       top: 0;
       width: 100%;
       height: 100%;
       overflow: auto; 
       background-color: rgb(0,0,0);
       background-color: rgba(0,0,0,0.4); 
   }
   .modal-content {
       background-color: #fefefe;
       margin: 15% auto;
       padding: 20px;
       border: 1px solid #888;
       width: 30%;
       margin-left: 40%;
   }
   .close {
       color: #aaa;
       float: right;
       font-size: 28px;
       font-weight: bold;
   }
   .close:hover,
   .close:focus {
       color: black;
       text-decoration: none;
       cursor: pointer;
   }

   .icon-drag{
        width: 30px;
   }
   #error_messages{
    color: red;
    font-size: 16px;
    margin-bottom: 15px;
   }
   .blockelem:first-child {
        margin-top: 10px;
    }

    .drawflow-node{
        z-index: 0;
    }
    .drawflow-node{
        z-index: 0;
    }

    #leftcard{ position: relative; }
    .checksheetShow, .usersShow, .approversShow, .subForm, .AlarmPopup, .AlarmUserPopup, .AlarmApproverPopup, .AlarmResourcePopup, .actionShow, .ScheduleDiv, .ChecksheetUserPopup, .MonitorUserPopup{
        cursor: pointer;
        white-space: nowrap;
        text-overflow: ellipsis;
        display: -webkit-inline-box;
        width: 135px;
        overflow: hidden;
    }

    color.grayColor {
        background-color: gray;
        width: 10px;
        height: 10px;
        display: inline-block;
        border-radius: 15px;
        /*margin-left: 10px;*/
        position: absolute;
        left: 185px;
        top: 4px;
    }
    color.greenColor {
        background-color: green;
        width: 10px;
        height: 10px;
        border-radius: 15px;
        display: inline-block;
        /*margin-left: 10px;*/
        position: absolute;
        left: 185px;
        top: 4px;
    }
</style>

    <div class="wrapper" style="width: calc(100vw);height: calc(100vh);">
        <div id="leftcard">
            <div>
                <!-- <a href="<?=site_url();?>admin/process/flow/view" class="btn btn-default mt-2">Back</a> -->
                <a href="<?=site_url();?>admin/process/flow/view" class="btn btn-default mt-2">Back</a>
                <!-- ?type=<?=(!empty($process_flow_type) ? $process_flow_type : (isset($alarm_id) ? 'iot' : 'checksheet'));?> -->
                <?php if($edit_data) :?>

                <!---- In url new add by ankit ------->

                <a href="<?=site_url();?>admin/question/list/new/<?=$edit_data->checksheet_id;?>" class="btn btn-info" style="margin: 15px 25px 15px 0;" >Add Question</a>
                <?php endif; ?>
                <?php if(!$edit_data):?>
                <button class="btn btn-default mt-2" id="removeblockid">Reset</button>
                <?php endif;?>
            </div>

            <div id="error_messages"></div>
            
            <?php $this->load->view("layout/flash_messages"); 
                // $formURL = site_url().'admin/checksheet/flow/store';
                $formURL = site_url().'admin/alarm/flow/store';      
                if((!empty($process_flow_type) && $process_flow_type == 'iot') || (isset($alarm_id)) ){
                    $formURL = site_url().'admin/alarm/flow/store';      
                }
            ?>
            <!-- <form id="createFlow" action="<?= isset($alarm_id) ? site_url().'admin/alarm/flow/store' : site_url().'admin/checksheet/flow/store'?>" method="post" /> -->
            <form id="createFlow" action="<?= $formURL;?>" method="post" />
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="workflow_thumb" id="workflow_thumb" value="">
                <input type="hidden" name="flowdata" id="flowdata" value="">
                <input type="hidden" name="flow_new" id="" value="1">
                <input type="hidden" name="alarm_workflow_thumb" id="alarm_workflow_thumb" value="">
                <input type="hidden" name="checksheet_id" value="<?=$edit_data ? $edit_data->checksheet_id : '';?>">
                <input type="hidden" name="checksheet_name" id="checksheet_name_val" value="<?= $edit_data ? $edit_data->checksheet_name : "";?>">

                
                <!-------------- Add By Ankit ------------------->
                <input type="hidden" name="checksheet_type" id="checksheet_type_val">
                <input type="hidden" name="control_number" id="control_number_val">
                <!-------------- End Add By Ankit --------------->
                
                <input type="hidden" name="module_id" value="<?= $module_id?>">
                <input type="hidden" name="selected_user_id[]" id="users" value="<?=$edit_data ? $edit_data->selected_user_id : '';?>">
                <input type="hidden" name="checksheet_monitor_users[]" id="monitor_users" value="<?=$edit_data ? $edit_data->checksheet_monitor_users : '';?>">
                <input type="hidden" name="checksheet_resources[]" id="resources" value="<?=$edit_data ? $edit_data->checksheet_resources : '';?>">
                <input type="hidden" name="checksheet_approvers[]" id="approvers" value="<?=$edit_data ? $edit_data->checksheet_approvers : '';?>">
                
                <input type="hidden" name="is_allow_new_audit" id="is_allow_new_audit_id" value="<?=$edit_data ? $edit_data->is_allow_new_audit : "";?>">
                <input type="hidden" name="is_signature" id="is_signature_id" value="<?=$edit_data ? $edit_data->is_signature : "";?>">
                <input type="hidden" name="is_section_wise_audit" id="is_section_wise_audit_id" value="<?=$edit_data ? $edit_data->is_section_wise_audit : "";?>">

                <input type="hidden" name="alarm_id" value="<?=isset($alarm_id) ? $alarm_id : (isset($checksheet_id) ? $checksheet_id : '');?>">
                <input type="hidden" name="alarm_name" id="alarmName" value="<?= $alarmdata ? $alarmdata->alarm_name : "";?>"  >
                <input type="hidden" name="alarm_users[]" id="alarm_users1" value="<?=$alarmdata ? $alarmdata->alarm_users : '';?>">
                <input type="hidden" name="alarm_approvers[]" id="approvers" value="<?=$alarmdata ? $alarmdata->approver_users : '';?>">
                <input type="hidden" name="resource_id" id="location_id_input" value="<?=$alarmdata ? $alarmdata->resource_id : "";?>">
                <input type="hidden" name="parameter_id" id="parameter_id_input" value="<?=$alarmdata ? $alarmdata->parameter_id : "";?>">
                <input type="hidden" name="alarm_type" id="alarm_type" value="0" >
                <button type="submit" class="btn btn-primary">Commit</button>
            </form>
            <div id="subnav">
                <?php 
                $type_view = (!empty($process_flow_type) ? $process_flow_type : (isset($alarm_id) ? 'iot' : 'checksheet'));
                $iot_navactive = "";
                $audit_navactive = "";
                 if($type_view == 'iot'){
                    $iot_navactive = 'navactive'; 
                    $audit_navactive = '';
                }else{
                    $audit_navactive = 'navactive'; 
                    $iot_navactive = '';
                }?>

                <div id="triggers" class="<?= (!empty($process_flow_type) && $process_flow_type == 'iot') ? 'navactive side' : (isset($checksheet_id) ? '' : (isset($alarm_id) ? 'navactive' : 'side') )?>" >IOT</div>
                <!-- <div id="triggers" class="<?= (!empty($process_flow_type) && $process_flow_type == 'checksheet') ? 'navactive side' : (isset($alarm_id) ? '' : (isset($checksheet_id) ? 'navactive' : 'side') )?>">Other Things</div> -->

               <!--  <div id="triggers" class="<?= (!empty($process_flow_type) && $process_flow_type == 'checksheet') ? 'navactive side' : '' ?>">Other Things</div>
                <div id="triggers" class="<?= (!empty($process_flow_type) && $process_flow_type == 'iot') ? 'navactive side' : '' ?>" >IOT</div>
 -->
                <!-- <div id="triggers" class="navactive side" >IOT</div> -->

                
                <!-- <div id="triggers" class="<?=$audit_navactive?> side">Audit</div>
                <div id="triggers" class="<?=$iot_navactive;?> side" >IOT</div> -->
            </div>
            <!-- // <div id="blocklist" style="<?=isset($alarm_id) ? 'display: none' : 'display: block'?>"> -->
            
            <div id="blocklist" style="<?=isset($audit_navactive) && $audit_navactive == 'navactive' ? 'display: block' : 'display: none'?>">
                <div class="drag-drawflow alarm" draggable="true" ondragstart="drag(event)" data-node="alarm">
                    <div class="title-box">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/alarm.png" width="35px"><span> New Alarm</span>
                    </div>
                </div>
                <div class="drag-drawflow alarmUsers" draggable="true" ondragstart="drag(event)" data-node="alarmUsers">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/action.png" width="35px"><span> Action</span>
                    </div>
                </div>
                <div class="drag-drawflow alarmResourcesNew" draggable="true" ondragstart="drag(event)" data-node="alarmResourcesNew">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/resource.png" width="35px"><span> Resources</span>
                    </div>
                </div>
                <div class="drag-drawflow alarmApprovers" draggable="true" ondragstart="drag(event)" data-node="alarmApprovers">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/approvers.png" width="35px"><span> Approvers</span>
                    </div>
                </div>
                <!-- <div class="drag-drawflow main_form" draggable="<?=!empty($edit_data) ? 'false' : 'true';?>" ondragstart="drag(event)" data-node="main_form">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/checksheet.png" width="35px"><span> New Checksheet</span>
                    </div>
                </div>
                <div class="drag-drawflow action" draggable="true" ondragstart="drag(event)" data-node="action">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/action.png" width="35px"><span> Action</span>
                    </div>
                </div>
                <div class="drag-drawflow approvers" draggable="true" ondragstart="drag(event)" data-node="approvers">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/approvers.png" width="35px"><span> Approvers</span>
                    </div>
                </div>
                <div class="drag-drawflow bulk_uplod" draggable="true" ondragstart="drag(event)" data-node="bulk_uplod">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/bulk_uplod.png" width="35px"><span> Bulk Upload</span>
                    </div>
                </div>
                <div class="drag-drawflow schedule" draggable="true" ondragstart="drag(event)" data-node="schedule">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px"><span> Schedule</span>
                    </div>
                </div>
                <div class="drag-drawflow checksheetUsers" draggable="true" ondragstart="drag(event)" data-node="checksheetUsers">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px"><span> Users</span>
                    </div>
                </div>
                <div class="drag-drawflow monitorUsers" draggable="true" ondragstart="drag(event)" data-node="monitorUsers">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px"><span> Monitor Users</span>
                    </div>
                </div> -->
                <!-- <div class="blockelem create-flowy noselect" id="1-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="1">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/checksheet.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">New Checksheet</p>
                            <p class="blockdesc">Create checksheet to audit.</p>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="blockelem create-flowy noselect" id="3-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="3">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/action.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Action</p>
                            <p class="blockdesc">Assign Action</p>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="blockelem create-flowy noselect" id="4-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="4">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/approvers.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Approvers</p>
                            <p class="blockdesc">Assign Approvers</p>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="blockelem create-flowy noselect" id="9-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="9">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/bulk_uplod.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Bulk Upload</p>
                            <p class="blockdesc">Upload your checksheet.</p>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="blockelem create-flowy noselect" id="10-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="10">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/event.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Schedule</p>
                            <p class="blockdesc">Create checksheet schedule.</p>
                        </div>
                    </div>
                </div> -->
            </div>

            <!-- <div id="blocklistAlaram" <?=isset($alarm_id) ? 'display: block' : 'display: none'?>> -->

            <div id="blocklistAlaram" <?=isset($iot_navactive) && $iot_navactive == 'navactive' ? 'display: block' : 'display: none'?>>
                <div class="drag-drawflow alarm" draggable="true" ondragstart="drag(event)" data-node="alarm">
                    <div class="title-box">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/alarm.png" width="35px"><span> New Alarm</span>
                    </div>
                </div>
                <div class="drag-drawflow alarmUsers" draggable="true" ondragstart="drag(event)" data-node="alarmUsers">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/action.png" width="35px"><span> Action</span>
                    </div>
                </div>
                <div class="drag-drawflow alarmResources" draggable="true" ondragstart="drag(event)" data-node="alarmResources">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/resource.png" width="35px"><span> Resources</span>
                    </div>
                </div>
                <div class="drag-drawflow alarmApprovers" draggable="true" ondragstart="drag(event)" data-node="alarmApprovers">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/approvers.png" width="35px"><span> Approvers</span>
                    </div>
                </div>
                <!-- <div class="drag-drawflow main_form" draggable="<?=!empty($edit_data) ? 'false' : 'true';?>" ondragstart="drag(event)" data-node="main_form">
                    <div class="title-box">
                        <img src="<?=site_url()?>assets/flowy-master/demo/assets/checksheet.png" width="35px"><span> New Checksheet</span>
                    </div>
                </div> -->


                <!-- <div class="blockelem create-flowy noselect" id="5-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="5">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/alarm.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">New Alarm</p>
                            <p class="blockdesc">Create alarm to notify user.</p>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="blockelem create-flowy noselect" id="6-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="6">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/action.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Action</p>
                            <p class="blockdesc">Assign User</p>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="blockelem create-flowy noselect" id="7-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="7">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/flowy-master/demo/assets/resource.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Resources</p>
                            <p class="blockdesc">Assign Resource.</p>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="blockelem create-flowy noselect" id="8-icon">
                    <input type="hidden" name='blockelemtype' class="blockelemtype" value="8">
                    <div class="grabme">
                        <img src="<?=site_url();?>assets/flowy-master/demo/assets/grabme.svg">
                    </div>
                    <div class="blockin">
                        <div class="blockico">
                            <span></span>
                            <img src="<?=site_url();?>assets/image_used/validation.png" class="icon-drag">
                        </div>
                        <div class="blocktext">
                            <p class="blocktitle">Approvers</p>
                            <p class="blockdesc">Assign Approvers</p>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
        <div class="col-right">
            <div id="drawflow" ondrop="drop(event)" ondragover="allowDrop(event)"></div>
        </div>
        <!-- <div id="canvas">
        </div> -->
    </div>
    <!-- end -->

        <!-- models -->
        <div id="checksheet_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
              
                    <!-------- Add By Ankit ----------->
                  
                    <div class="form-group m-form__group">
                        <label class="form-label">Checksheet Type</label>
                        <select class="form-control" id="checksheet_type" name="checksheet_type_popup" style="width: 100%;" required="" >
                            <option value="1" <?php if(isset($edit_data)){if($edit_data->checksheet_type == '1'){ ?> selected="selected"<?php }} ?>>Regular</option>
                            <option value="2" <?php if(isset($edit_data)){if($edit_data->checksheet_type == '2'){ ?> selected="selected"<?php }} ?>>Store</option>
                        </select>
                    </div>
                  
                    <!-------- End Add By Ankit ------->
                  
                    <div class="form-group m-form__group">
                        <label class="form-label">Checksheet Name</label>
                        <input type="text" name="checksheet_name_popup" value="<?=$edit_data ? $edit_data->checksheet_name : ""?>" class="form-control" />
                    </div>
                    <!-- <div class="form-group m-form__group">
                        <label class="form-label">User</label>
                        <select class="form-control m-select2" id="selected_user_id" name="selected_user_id[]" multiple style="width: 100%;" >
                            
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if($edit_data && $edit_data->selected_user_id && in_array($value->user_id, explode(',', $edit_data->selected_user_id))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group m-form__group">
                        <label class="form-label">Monitor Users</label>
                        <select class="form-control m-select2" id="checksheet_monitor_users" name="checksheet_monitor_users[]" multiple style="width: 100%;" >
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if($edit_data && $edit_data->checksheet_monitor_users && in_array($value->user_id, explode(',', $edit_data->checksheet_monitor_users))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                            <?php } ?>
                        </select>
                    </div> -->
                    
                    <!---------- Add By Ankit --------------->
                    
                    <div class="form-group m-form__group">
                        <label class="form-label">Control Number</label>
                        <input type="text" name="control_number_popup" value="<?=$edit_data ? $edit_data->control_number : ""?>" id="control_number" class="form-control" required="" />
                    </div>
                    
                    <!---------- End Add By Ankit ----------->
                    
                    <div class="form-group m-form__group">
                        <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_section_wise_audit" id="is_section_wise_audit" value="1" <?=($edit_data && $edit_data->is_section_wise_audit == 1) ? "checked": ''; ?> >Section Wise
                        <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;margin-left: 10px;" class="" name="is_signature" id="is_signature" value="1" <?=($edit_data&& $checksheet->is_signature == 1) ? "checked": ''; ?> >Signature
                        <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;margin-left: 10px;" class="" name="is_allow_new_audit" id="is_allow_new_audit" value="1" <?=($edit_data && $checksheet->is_allow_new_audit == 1) ? "checked": ''; ?> >Allow Re-audit
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addChecksheet" style="margin-top: 15px;" />
                    
                    <?php if($edit_data) :?>
                      <a href="<?=site_url();?>admin/question/list/new/<?=$edit_data->checksheet_id;?>" class="btn btn-info" style="margin-top: 15px;" >Add Questions</a>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <div id="checksheet_users_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <div class="form-group m-form__group">
                        <label class="form-label">User</label>
                        <select class="form-control m-select2" id="selected_user_id" name="selected_user_id[]" multiple style="width: 100%;" >
                            <!-- <option value="">---Select User---</option> -->
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if($edit_data && $edit_data->selected_user_id && in_array($value->user_id, explode(',', $edit_data->selected_user_id))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addChecksheetUser" style="margin-top: 15px;" />    
                </div>
           </div>
        </div>

        <div id="monitor_users_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <div class="form-group m-form__group">
                        <label class="form-label">Monitor Users</label>
                        <select class="form-control m-select2" id="checksheet_monitor_users" name="checksheet_monitor_users[]" multiple style="width: 100%;" >
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if($edit_data && $edit_data->checksheet_monitor_users && in_array($value->user_id, explode(',', $edit_data->checksheet_monitor_users))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addMonitorUser" style="margin-top: 15px;" />    
                </div>
           </div>
        </div>

        <div id="resource_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <div class="form-group m-form__group">
                        <label class="form-label"><?=$dylabels->resource_label;?></label>
                        <select class="form-control m-select2" id="checksheet_resources" name="checksheet_resources[]" multiple required style="width: 100%;" >
                            <!-- <option value="">---Select <?=$dylabels->resource_label;?>---</option> -->
                            <?php
                            
                                foreach ($resource_list as $key => $value) {
                                    if(!empty($edit_data) && (!empty($edit_data->checksheet_resources)) && in_array($value->location_id, explode(',', $edit_data->checksheet_resources))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                             ?>
                                <option value="<?=$value->location_id;?>" <?=$selected;?>><?=$value->location_name;?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addResource" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div id="approver_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <div class="form-group m-form__group">
                        <label class="form-label">Approvers</label>
                        <select class="form-control m-select2" id="checksheet_approvers" name="checksheet_approvers[]" multiple style="width: 100%;" >
                            <!-- <option value="">---Select Approvers---</option> -->
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if($edit_data && $edit_data->checksheet_approvers && in_array($value->user_id, explode(',', $edit_data->checksheet_approvers))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                            <?php 
                                } 
                            ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addApprovers" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div id="alarmModel" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <label class="form-label">Alarm Name</label>
                    <input type="text" name="alarm_name_popup" value="<?=$alarmdata ? $alarmdata->alarm_name : ""?>"  class="form-control" />
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addAlarm" style="margin-top: 15px;" />
                    <?php if(!empty($alarmdata)) : ?>
                        <?php if($alarmdata->parameter_type == 'boolean'){ ?>
                                <a class="btn btn-success" href="<?=site_url();?>admin/booleanList/<?=$alarmdata->parameter_id;?>?alarm_id=<?=$alarmdata->alarm_id;?>" style="margin-top: 15px;" >Mapping</a>
                        <?php }else if($alarmdata->parameter_type == 'counter') { ?>
                                <a class="btn btn-success" href="<?=site_url();?>admin/counterList/<?=$alarmdata->parameter_id;?>?alarm_id=<?=$alarmdata->alarm_id;?>" style="margin-top: 15px;" >Mapping</a>
                        <?php }else if($alarmdata->parameter_type == 'analog'){ ?>
                                <a class="btn btn-success" href="<?=site_url();?>admin/temperatureList/<?=$alarmdata->parameter_id;?>?alarm_id=<?=$alarmdata->alarm_id;?>" style="margin-top: 15px;" >Mapping</a>
                        <?php } ?>
                    <?php endif;?>
                </div>
            </div>
        </div>

        <div id="users_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <div class="form-group m-form__group alarm-users-container">
                        <label class="form-label">User</label>
                        <select class="form-control m-select2 alaramusersSelect all_checked_user" id="alarm_users" name="alarm_users[]" multiple multiselect-select-all="true" data-value="" style="width: 100%;" >
                            <!-- <option value="">---Select User---</option> -->
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if($alarmdata && $alarmdata->alarm_users && in_array($value->user_id, explode(',', $alarmdata->alarm_users))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?> ><?=$value->name;?></option>
                            <?php } ?>
                        </select>
                        <label><input type="checkbox" class="checked_user" id="checkAll" name="checkAll"> Select All</label>
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addUser" style="margin-top: 15px;" />    
                </div>
            </div>
        </div>

        <div id="alarm_resource_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <div class="form-group m-form__group">
                        <label class="form-label"><?=$dylabels->resource_label;?></label>
                        <select class="form-control m-select2" id="location_id" name="resource_id" required style="width: 100%;" >
                            <!-- <option value="">---Select <?=$dylabels->resource_label;?>---</option> -->
                            <?php
                                foreach ($resource_list as $key => $value) {
                                    if($value->compatibility_status == '1' || $value->batch_compatible == '1'){
                            ?>
                                <option value="<?=$value->location_id;?>" <?=$alarmdata && $alarmdata->resource_id == $value->location_id ? "selected" : "";?>><?=$value->location_name;?></option>
                            <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group m-form__group">
                        <label class="form-label">Parameter</label>
                        <select class="form-control m-select2" id="parameter_id" name="parameter_id" required="" style="width: 100%;" >
                            <option value="">---Select Parameter---</option>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addAlarmResource" style="margin-top: 15px;" />
                </div>
            </div>
        </div>
        <div id="alarm_resource_model_new" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <div class="form-group m-form__group">
                        <label class="form-label"><?=$dylabels->resource_label;?></label>
                        <select class="form-control m-select2" id="location_id" name="resource_id" required style="width: 100%;" >
                            <!-- <option value="">---Select <?=$dylabels->resource_label;?>---</option> -->
                            <?php
                                foreach ($resource_list as $key => $value) {
                                    if($value->compatibility_status == '0' || $value->batch_compatible == '1'){
                            ?>
                                <option value="<?=$value->location_id;?>" <?=$alarmdata && $alarmdata->resource_id == $value->location_id ? "selected" : "";?>><?=$value->location_name;?></option>
                            <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addAlarmResourceNew" style="margin-top: 15px;" />
                </div>
            </div>
        </div>
        <div id="alarm_approver_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="model-body">
                    <div class="form-group m-form__group">
                        <label class="form-label">Approvers</label>
                        <select class="form-control m-select2" id="alarm_approvers" name="alarm_approvers[]" multiple style="width: 100%;" >
                            <!-- <option value="">---Select Approvers---</option> -->
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if($alarmdata && $alarmdata->approver_users && in_array($value->user_id, explode(',', $alarmdata->approver_users))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                            <?php 
                                } 
                            ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addAlarmApprovers" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

</div>
</div>

</body>
</html>

<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>

<?php $this->load->view("audit/checksheet/checksheet_flow/process_flow_js_new",array("edit_data"=>$edit_data, "alarmdata"=>$alarmdata )); ?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    var timeout = 3000; // in miliseconds (3*1000)
    $('.alert-success').delay(timeout).fadeOut(300);
    $('.alert-danger').delay(timeout).fadeOut(300);
    $('.alert_msg_ajax').delay(timeout).fadeOut(300);

    $(document).ajaxStop(function () {
        $("#loading_ajax").hide();
    });

    $(document).ajaxStart(function () {
        $("#loading_ajax").show();
    });

    $(document).on("click",'.drawflow-node',function(){
        $( ".parent-node" ).css( "z-index", "0" );
        $( ".selected" ).parent().css( "z-index", "0" );
    });

    $(document).on('click', '.side', function(){
        // editor.clear();
        //$('#removeblockid').trigger('click');
        /*flowy.deleteBlocks();
        $("#1-icon").css("pointer-events","visible");
        $("#2-icon").css("pointer-events","visible");
        $("#3-icon").css("pointer-events","visible");
        $("#4-icon").css("pointer-events","visible");

        $("#5-icon").css("pointer-events","visible");
        $("#6-icon").css("pointer-events","visible");
        $("#7-icon").css("pointer-events","visible");
        $("#8-icon").css("pointer-events","visible");*/

        $('.model-body').find("input[type=text],textarea").val("");
        $('.model-body').find("input[type=checkbox]").prop('checked',false);
        $('.model-body').find('#selected_user_id').val(null).trigger('change');
        $('.model-body').find('#checksheet_approvers').val('').trigger('change');
        $('.model-body').find('#alarm_users').val(null).trigger('change');
        $('.model-body').find('#alarm_approvers').val(null).trigger('change');
        $('.model-body').find('#location_id').val(null).trigger('change');
        $('.model-body').find('#parameter_id').val(null).trigger('change');

        //$('.model-body').find('#checksheet_approvers').select2('destroy').val('').select2();
        //$('.model-body').find('ul li.select2-selection__choice').remove();
        $('.model-body').find('#checksheet_approvers').select2('val','');
        
        $('.side').removeClass('navactive');
        if($(this).text() == 'IOT'){
            $('#blocklistAlaram').show();
            $('#blocklist').hide();
            $(this).addClass('navactive');
            var formUrl = '<?= site_url()?>admin/alarm/flow/store';
            $('#createFlow').attr('action',formUrl);
            // window.location.reload();
        }else{
            $('#blocklistAlaram').hide();
            $('#blocklist').show();

            $(this).addClass('navactive');
            // var formUrl = '<?= site_url()?>admin/checksheet/flow/store';
            var formUrl = '<?= site_url()?>admin/alarm/flow/store';
            $('#createFlow').attr('action',formUrl);
        }
        
    });



    $(document).on('click', '#removeblockid', function(){
        //$('#createFlow').find("input[type=hidden]").val("");
        window.location.reload();
    });
</script>

<script type="text/javascript">
    var site_url = "<?=site_url();?>";
    var imageicon_url = "<?=site_url();?>assets/flowy-master/demo/";
    var checksheet_id = "<?=$edit_data ? $edit_data->checksheet_id : '';?>";
    var alarm_id = "<?=$alarmdata ? $alarmdata->alarm_id : '';?>";
</script>

<!-- <script src="<?=site_url();?>assets/flowy-master/demo/flowy.min.js"></script> -->
<script type="text/javascript">

    function initializeSelect2() {
        $("#alarm_users").select2({
            placeholder: "Select User",
            width: '100%'
        });
    }


    $('#selected_user_id').select2({
        placeholder:"Select User"
    });
    $('#checksheet_approvers').select2({
        placeholder:"Select Approver"
    });
    $('#checksheet_resources').select2({
        placeholder:"Select Resource"
    });
    $('#alarm_users').select2({
        placeholder:"Select User"
    });
    $('#parameter_id').select2({
        placeholder:"Select Paramter"
    });
    $('#location_id').select2({
        placeholder:"Select Resource"
    });
    $('#alarm_approvers').select2({
        placeholder:"Select Approver"
    });
    $('#checksheet_monitor_users').select2({
        placeholder:"Select User"
    });

    // Initialize Select2 when Flowy loads
    // initializeSelect2();


    // @Nilesh@21022025##- check all user checkbox added
    $(document).on('click', '.checked_user', function () { 
        // Get the closest parent container to ensure the checkbox only affects the correct select dropdown
        let parentContainer = $(this).closest(".alarm-users-container"); 
        
        // Find the select dropdown inside the same parent container
        let selectBox = parentContainer.find(".all_checked_user"); 
        
        // Check if the checkbox is checked
        if ($(this).prop('checked')) {
            // Select all options in the dropdown
            selectBox.find("option").prop("selected", true);
        } else {
            // Deselect all options in the dropdown
            selectBox.find("option").prop("selected", false);
        }

        // Trigger change event to update UI (useful if using Select2 or similar plugins)
        selectBox.trigger("change"); 
    });
    // end


</script>

<script type="text/javascript">
    $(document).ready(function(){
        <?php if(!empty($edit_data)):?>
        $('.checksheetShow').text('<?= $edit_data->checksheet_name;?>');
        $('#drawflow').find('.checksheetShow').append('<color class="greenColor"></color>');
        //$('#drawflow').find('.grayColor').addClass('greenColor');
        //$('#drawflow').removeClass('grayColor');
            <?php if($edit_data->checksheet_approvers):?>
                $('.approversShow').find('color').removeClass('grayColor');
                $('.approversShow').find('color').addClass('greenColor');
            <?php endif;?>

            <?php if($edit_data->selected_user_id):?>
                $('.ChecksheetUserPopup').find('color').removeClass('grayColor');
                $('.ChecksheetUserPopup').find('color').addClass('greenColor');
            <?php endif;?>

            <?php if($edit_data->checksheet_monitor_users):?>
                $('.MonitorUserPopup').find('color').removeClass('grayColor');
                $('.MonitorUserPopup').find('color').addClass('greenColor');
            <?php endif;?>

        <?php endif;?>

        <?php if(!empty($alarmdata)):?>
        $('.AlarmPopup').text('<?= $alarmdata->alarm_name;?>');
        $('#drawflow').find('.AlarmPopup').append('<color class="greenColor"></color>');
        //$('#drawflow').find('.grayColor').addClass('greenColor');
        //$('#drawflow').removeClass('grayColor');

            <?php if($alarmdata->alarm_users):?>
                $('.AlarmUserPopup').find('color').removeClass('grayColor');
                $('.AlarmUserPopup').find('color').addClass('greenColor');
            <?php endif;?>

            <?php if($alarmdata->approver_users):?>
                $('.AlarmApproverPopup').find('color').removeClass('grayColor');
                $('.AlarmApproverPopup').find('color').addClass('greenColor');
            <?php endif;?>

            <?php if($alarmdata->resource_id):?>
                $('.AlarmResourcePopup').find('color').removeClass('grayColor');
                $('.AlarmResourcePopup').find('color').addClass('greenColor');
                $('.AlarmResourcePopupNew').find('color').removeClass('grayColor');
                $('.AlarmResourcePopupNew').find('color').addClass('greenColor');
                getParameterList('<?=$alarmdata->resource_id?>');
            <?php endif;?>
            
        <?php endif;?>        
    });
    $(document).on('click', '.checksheetShow', function(){
        $('#checksheet_model').show();
        $('#checksheet_model').find('#selected_user_id').select2({
            placeholder:"Select User"
        });
        $('#checksheet_model').find('#checksheet_monitor_users').select2({
            placeholder:"Select User"
        });
    });
    $(document).on('click','.ResourcePopup',function(){
        $('#resource_model').show();
    });
    $(document).on('click','.approversShow',function(){
        $('#approver_model').show();
        $('#approver_model').find('#checksheet_approvers').select2({
            placeholder:"Select Approver"
        });
    });
    $(document).on('click', '.AlarmPopup', function(){
        $('#alarmModel').show();
    });
    $(document).on('click','.AlarmUserPopup',function(){
        $('#users_model').show();
        // initializeSelect2();
        $('#users_model').find('#alarm_users').select2({
            placeholder:"Select User"
        });
       
    });
    $(document).on('click','.AlarmResourcePopup',function(){
        $('#alarm_resource_model').show();

        $('#alarm_resource_model').find('#parameter_id').select2({
            placeholder:"Select Paramter"
        });
        $('#alarm_resource_model').find('#location_id').select2({
            placeholder:"Select Resource"
        });

        //if(alarm_id){
            resource_id = $('#alarm_resource_model').find('#location_id').val();
            getParameterList(resource_id);    
        //}
        
    });
    $(document).on('click','.AlarmResourcePopupNew',function(){
        $('#alarm_resource_model_new').show();
        $('#alarm_resource_model_new').find('#location_id').select2({
            placeholder:"Select Resource"
        });

        //if(alarm_id){
            // resource_id = $('#alarm_resource_model').find('#location_id').val();
            // getParameterList(resource_id);    
        //}
        
    });
    $(document).on('click','.AlarmApproverPopup',function(){
        $("#alarm_approver_model").show();
        $("#alarm_approver_model").find('#alarm_approvers').select2({
            placeholder:"Select Approver"
        });
    });
    $(document).on('click','.actionShow',function(){
        if(checksheet_id){
            // window.location.href = "<?=site_url();?>admin/checksheet/workflow/add?checksheet_id="+checksheet_id;
            window.location.href = "<?=site_url();?>admin/checksheet/workflow/tab?checksheet_id="+checksheet_id;
        }
    });

    $(document).on('click','.ScheduleDiv',function(){
        if(checksheet_id){
            window.location.href = "<?=site_url();?>admin/schedule/list?checksheet_id_flow="+checksheet_id;
        }
    });

    $(document).on('click', '.ChecksheetUserPopup', function(){
        $('#checksheet_users_model').show();
        $("#checksheet_users_model").find('#selected_user_id').select2({
            placeholder:"Select User"
        });
    });

    $(document).on('click', '.MonitorUserPopup', function(){
        $('#monitor_users_model').show();
        $("#monitor_users_model").find('#checksheet_monitor_users').select2({
            placeholder:"Select Monitor User"
        });
    });

    $(document).on('click', '.close', function(){
        $('#checksheet_model').hide();
        $('#resource_model').hide();
        $('#approver_model').hide();
        $('#alarmModel').hide();
        $('#users_model').hide();
        $('#alarm_resource_model').hide();
        $('#alarm_resource_model_new').hide();
        $('#alarm_approver_model').hide();
        $('#checksheet_users_model').hide();
        $('#monitor_users_model').hide();
    });

    $(document).on('click', '.addChecksheet', function(){
        
        // Add By Ankit 
        
        // var checksheet_type = $(this).parents('#checksheet_model').find('[name="checksheet_type_popup"]').val();
  //       $('[name="checksheet_type"]').val(checksheet_type);
        
        // var control_number = $(this).parents('#checksheet_model').find('[name="control_number_popup"]').val();
  //       $('[name="control_number"]').val(control_number);
        
  //       var checksheet_name = $(this).parents('#checksheet_model').find('[name="checksheet_name_popup"]').val();
  //       $('[name="checksheet_name"]').val(checksheet_name);

  //       var is_section_wise_audit = $(this).parents('#checksheet_model').find('[name="is_section_wise_audit"]').val();
  //       var is_signature = $(this).parents('#checksheet_model').find('[name="is_signature"]').val();
  //       var is_allow_new_audit = $(this).parents('#checksheet_model').find('[name="is_allow_new_audit"]').val();

  //       if ($(this).parents('#checksheet_model').find('#is_section_wise_audit').is(":checked")){
  //           $('[name="is_section_wise_audit"]').val('1');
  //       }else{
  //           $('[name="is_section_wise_audit"]').val('0');
  //       }if ($(this).parents('#checksheet_model').find('#is_allow_new_audit').is(":checked")){
  //           $('[name="is_allow_new_audit"]').val('1');
  //       }else{
  //           $('[name="is_allow_new_audit"]').val('0');
  //       }
  //       if ($(this).parents('#checksheet_model').find('#is_signature').is(":checked")){
  //           $('[name="is_signature"]').val('1');
  //       }else{
  //           $('[name="is_signature"]').val('0');
  //       }
        
  //       if(checksheet_name){
  //           $('#checksheet_model').hide();
  //           $('.checksheetShow').find('color').removeClass('grayColor');
  //           $('.checksheetShow').find('color').addClass('greenColor');
  //       }else{
  //           alert("Please fill all fields");
  //           $('.checksheetShow').find('color').addClass('grayColor');
  //           $('.checksheetShow').find('color').removeClass('greenColor');
  //       }

        // Add Other things 
        $('[name="alarm_type"]').val("1");
        var alarm_name = $(this).parents('#alarmModel').find('[name="alarm_name_popup"]').val();
        $('[name="alarm_name"]').val(alarm_name);
        $('#alarmModel').hide();

        if(alarm_name){
            $('.AlarmPopup').find('color').removeClass('grayColor');
            $('.AlarmPopup').find('color').addClass('greenColor');
        }else{
            $('.AlarmPopup').find('color').addClass('grayColor');
            $('.AlarmPopup').find('color').removeClass('greenColor');
        }

    });

    $(document).on('click', '.addResource',function(){
        var location_id = $("#checksheet_resources").val();
        $('[name="checksheet_resources[]"]').val(location_id);
        $('#resource_model').hide();
    });

    $(document).on('click', '.addApprovers',function(){
        var approver_ids = $(this).parents('#approver_model').find("#checksheet_approvers").val();
        $('[name="checksheet_approvers[]"]').val(approver_ids);
        $('#approver_model').hide();

        if(approver_ids){
            $('.approversShow').find('color').removeClass('grayColor');
            $('.approversShow').find('color').addClass('greenColor');
        }else{
            $('.approversShow').find('color').addClass('grayColor');
            $('.approversShow').find('color').removeClass('greenColor');
        }
    });

    $(document).on('click', '.addAlarm', function(){
        var alarm_name = $(this).parents('#alarmModel').find('[name="alarm_name_popup"]').val();
        $('[name="alarm_name"]').val(alarm_name);
        $('#alarmModel').hide();

        if(alarm_name){
            $('.AlarmPopup').find('color').removeClass('grayColor');
            $('.AlarmPopup').find('color').addClass('greenColor');
        }else{
            $('.AlarmPopup').find('color').addClass('grayColor');
            $('.AlarmPopup').find('color').removeClass('greenColor');
        }
    });
    $(document).on('click', '.addUser',function(){
        var alarm_users = $(this).parents('#users_model').find("#alarm_users").val();
        $('[name="alarm_users[]"]').val(alarm_users);
        $('#users_model').hide();

        if(alarm_users){
            $('.AlarmUserPopup').find('color').removeClass('grayColor');
            $('.AlarmUserPopup').find('color').addClass('greenColor');
        }else{
            $('.AlarmUserPopup').find('color').addClass('grayColor');
            $('.AlarmUserPopup').find('color').removeClass('greenColor');
        }
    });
    $(document).on('click', '.addAlarmResource',function(){
        var location_id = $(this).parents('#alarm_resource_model').find("#location_id").val();
        $('[name="resource_id"]').val(location_id);

        var parameter_id = $(this).parents('#alarm_resource_model').find("#parameter_id").val();
        $('[name="parameter_id"]').val(parameter_id);

        if(location_id && parameter_id){
            $('#alarm_resource_model').hide();
            $('.AlarmResourcePopup').find('color').removeClass('grayColor');
            $('.AlarmResourcePopup').find('color').addClass('greenColor');
        }else{
            alert("Please select all fields");
            $('.AlarmResourcePopup').find('color').addClass('grayColor');
            $('.AlarmResourcePopup').find('color').removeClass('greenColor');
        }
    });
    $(document).on('click', '.addAlarmResourceNew',function(){
        var location_id = $(this).parents('#alarm_resource_model_new').find("#location_id").val();
        $('[name="resource_id"]').val(location_id);

        // var parameter_id = $(this).parents('#alarm_resource_model_new').find("#parameter_id").val();
        // $('[name="parameter_id"]').val(parameter_id);

        if(location_id){
            $('#alarm_resource_model_new').hide();
            $('.AlarmResourcePopupNew').find('color').removeClass('grayColor');
            $('.AlarmResourcePopupNew').find('color').addClass('greenColor');
        }else{
            alert("Please select all fields");
            $('.AlarmResourcePopupNew').find('color').addClass('grayColor');
            $('.AlarmResourcePopupNew').find('color').removeClass('greenColor');
        }
    });
    $(document).on('click', '.addAlarmApprovers',function(){
      var approver_ids = $(this).parents('#alarm_approver_model').find("#alarm_approvers").val();
      $('[name="alarm_approvers[]"]').val(approver_ids);
      $('#alarm_approver_model').hide();

        if(approver_ids){
            $('.AlarmApproverPopup').find('color').removeClass('grayColor');
            $('.AlarmApproverPopup').find('color').addClass('greenColor');
        }else{
            $('.AlarmApproverPopup').find('color').addClass('grayColor');
            $('.AlarmApproverPopup').find('color').removeClass('greenColor');
        }
    });

    $(document).on('click', '.addChecksheetUser',function(){
        var checksheet_users = $(this).parents('#checksheet_users_model').find("#selected_user_id").val();
        $('[name="selected_user_id[]"]').val(checksheet_users);
        
        $('#checksheet_users_model').hide();

        if(checksheet_users){
            $('.ChecksheetUserPopup').find('color').removeClass('grayColor');
            $('.ChecksheetUserPopup').find('color').addClass('greenColor');
        }else{
            $('.ChecksheetUserPopup').find('color').addClass('grayColor');
            $('.ChecksheetUserPopup').find('color').removeClass('greenColor');
        }
    });
    $(document).on('click', '.addMonitorUser',function(){
        var checksheet_monitor_users = $(this).parents('#monitor_users_model').find("#checksheet_monitor_users").val();
        $('[name="checksheet_monitor_users[]"]').val(checksheet_monitor_users);
      
        $('#monitor_users_model').hide();

        if(checksheet_monitor_users){
            $('.MonitorUserPopup').find('color').removeClass('grayColor');
            $('.MonitorUserPopup').find('color').addClass('greenColor');
        }else{
            $('.MonitorUserPopup').find('color').addClass('grayColor');
            $('.MonitorUserPopup').find('color').removeClass('greenColor');
        }
    });
    
</script>

<script type="text/javascript">
    var site_url = "<?=site_url();?>";
    var parameter_id = "<?=$alarmdata ? $alarmdata->parameter_id : '';?>";
    $(document).on("change","#location_id",function(e){
        var resource_id = $(this).val();
        if(resource_id){
            getParameterList(resource_id);
        }
    });
   
    function getParameterList(resource_id)
    { 
        if(!resource_id) {return false;}
        $.ajax({
            url : site_url+"admin/alarms/alarm/AlarmController/getParametersFromResource",
            type : 'GET',
            timeout: 20000,
            cache: false,
            data : {resource_id:resource_id, type:'Sensor'},
            success : function(data) { 
                $('#alarm_resource_model').find('#parameter_id').empty(); 
                if(data){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $('#alarm_resource_model').find('#parameter_id').append($("<option></option>").attr("value",value.tag_id).text(value.tag_type));
                    });
                    /* edit code */
                    if(typeof parameter_id !='undefined'){
                        $('#alarm_resource_model').find('#parameter_id option[value="'+parameter_id+'"]').attr("selected","selected");
                    }
                    /* end */
                }
            },
            error : function(request,error){
                $("#loading_ajax").hide();
                return;
            }
        });
     }
    
</script>

<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.js"></script> -->

<script type="text/javascript">
   $("form").on('submit', function(e) {
        e.preventDefault(); // prevent form submission
        // if($("#users").val() == ''){
        //     $("#error_messages").text("Users field is required!");
        //     e.preventDefault();
        //     return false;
        // }
        // if($("#checksheet_resources").val() == ''){
        //     $("#error_messages").text("Resource field is required!");
        //     e.preventDefault();
        //     return false;
        // }
        // do stuf, i.e.

        if($('.navactive').text() == 'Other Things'){
            $('[name="alarm_type"]').val("1");
            // alert("Checksheet Name field is required!");
          // if($("#checksheet_name_val").val() == ''){
          //   $("#error_messages").text("Checksheet Name field is required!");
          //   e.preventDefault();
          //   return false;
          // }  
                // if ($("#alarmName").val() == '') {
                //     $("#error_messages").text("Alarm Name field is required!");
                //     e.preventDefault();
                //     return false;
                // }
              if($("#alarm_users1").val() == ''){
                  $("#error_messages").text("Users field is required!");
                  e.preventDefault();
                  return false;
              }
              if($("#location_id_input").val() == ''){
                  $("#error_messages").text("Parameter field is required!");
                  e.preventDefault();
                  return false;
              }
        }else{

            // if ($("#alarmName").val() == '') {
            //     $("#error_messages").text("Alarm Name field is required!");
            //     e.preventDefault();
            //     return false;
            // }
          if($("#alarm_users1").val() == ''){
              $("#error_messages").text("Users field is required!");
              e.preventDefault();
              return false;
          }
          if($("#parameter_id_input").val() == ''){
              $("#error_messages").text("Parameter field is required!");
              e.preventDefault();
              return false;
          }
        }
        
        /*html2canvas($('#canvas'), {
           onrendered : function(canvas) {
               var img = canvas.toDataURL("image/png");
               $('#workflow_thumb').val(img);
               $('#alarm_workflow_thumb').val(img);
               $("#error_messages").text("");
               var flowdata = JSON.stringify(flowy.output());
               $('#flowdata').val(flowdata);
               var formdata = $('form').serialize();
               var url = $("#createFlow").attr("action");
               $.ajax({
                   type : 'post',
                   url  :   url,
                   data : formdata,
                   success : function(data){
                      window.location.href = data;
                   }
               });
           }
       });*/

        $("#error_messages").text("");
        var flowdata = JSON.stringify(editor.export(), null,4);
        $('#flowdata').val(flowdata);
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        var formdata = $('form').serialize();
        formdata += '&csrf_token='+csrf_token;
        var url = $("#createFlow").attr("action");
        $.ajax({
             type : 'post',
             url  :   url,
             data : formdata,
             success : function(data){
                window.location.href = data;
             }
         });


   });
</script>
