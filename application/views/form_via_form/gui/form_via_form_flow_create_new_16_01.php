<?php $this->load->view("layout/header_flow"); ?>

<!-- <link href='<?=site_url();?>assets/flowy-master/demo/styles.css' rel='stylesheet' type='text/css'>
<link href='<?=site_url();?>assets/flowy-master/demo/flowy.min.css' rel='stylesheet' type='text/css'> -->
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

<script src="<?=site_url();?>assets/js/drawflow.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/gui-flow/all.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/drawflow.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/beautiful.css" />
<script src="<?=site_url();?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script>
<script src="<?=site_url();?>assets/externaljscss/gui-flow/micromodal.min.js"></script>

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
   #error_messages{
      color: red;
      font-size: 16px;
      margin-bottom: 15px;
   }
   
    .modal-open .select2-dropdown {
        z-index: 10060;
    }

    .modal-open .select2-close-mask {
        z-index: 10055;
    }
    .select2-close-mask{
        z-index: 2099;
    }
    .select2-dropdown{
        z-index: 3051;
    }
    span.select2.select2-container.select2-container--default:not(:first-of-type) {
        display: none;
    }
    .subformModelView a.btn-success:not(:first-of-type){ display: none; }
    #blocklist{
      overflow-y: scroll;
      height: calc(65vh) !important;
    }

    .checksheetShow, .usersShow, .approversShow, .subForm, .actionShow,.MonitorUserPopup, .machineShow, .materialShow, .methodShow, .terminateShow, .categorisationShow, .scheduleShow, .sapShow, .alarmShow, .bulkShow, .botShow, .notifyShow{
        cursor: pointer;
        white-space: nowrap;
        text-overflow: ellipsis;
        display: -webkit-inline-box;
        width: 135px;
        overflow: hidden;
    }
    .close{
        text-align: right;
    }
    .modal-body{
        padding: 0px;
    }
    .modal-content{
      width: 450px !important;
      line-height: 25px;
    }
    .btn-clear{
        right: 100px;
    }
    /*.btn-export{
        right: 15px;
        top: 82px;
    }*/
    .checksheet_model {
        z-index: 1000;
    }
    .form-control {
        display: block;
        width: 100% !important;
        height: calc(1.5em + .75rem + 2px) !important;
        padding: .375rem .75rem;
        font-size: 1rem !important;
        font-weight: 400;
        line-height: 1.5 !important;
        color: #495057 !important;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da !important;
        border-radius: .25rem !important;
        transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
    }
    .drawflow-node{
        z-index: 0;
    }
    .drawflow-node{
        z-index: 0;
    }
    header{ padding-left: 0px; }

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
    .drawflow-node.action img{ cursor: pointer; }
    img { cursor: pointer; }
</style>

<style type="text/css">
  .TabDiv{
    width: 100%;
    background: white;
    border-bottom: 1px solid black;
    padding-bottom: 0px;
  }
  .TabDiv ul{
    padding-left: 0;
    list-style: none;
    display: inline-flex;
    width: 100%;
    margin-bottom: 0;
  }
  .TabDiv ul > li{
    padding: 0px 0px 0px 0px;
    font-size: 15px;
    width: calc(100% / 3);
    height: 48px;
    line-height: 48px;
    display: inline-block;
    text-align:center;
  }
  .TabDiv ul > li > a{
    font-family: Roboto;
    font-weight: 500;
    font-size: 14px;
    text-align: center;
    cursor: pointer;
    color: black;
  }
  .TabActive{
    border-bottom: 5px solid blue;
    text-align: center;
  }
  .activeTab{
    display: block;
  }
  .hideTab{
    display: none;
  }
</style>

    <div class="wrapper" style="margin-top: 80px;">
        <div class="col" style="padding: 0;">
          <div style="margin-top: 15px;border-bottom: 1px solid black;padding-bottom: 15px;padding-left: 10px;padding-right: 10px;">
            <div>
              <a href="<?=site_url();?>admin/formviaform/gui/flow?fvfflowview=1" class="btn btn-default mt-2" style="margin-bottom: 10px;">Back</a>
              <?php if(!$edit_data):?>
                <a href="" class="btn btn-default mb-2" id="removeblockid">Reset</a>
              <?php endif;?>
            </div>
            <?php $this->load->view("layout/flash_messages"); ?>
            <form id="createFlow" action="<?= site_url()?>admin/form_via_form/FormViaFormGuiController/formViaFormMainStoreNew" method="post" />

              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
              
                <input type="hidden" name="workflow_thumb" id="workflow_thumb" value="">
                <input type="hidden" name="flowdata" id="flowdata" value="">
                <input type="hidden" name="fvf_main_form_id" value="<?=!empty($edit_data) ? $fvf_main_form_id : '';?>">
                <button type="submit" class="btn-export btn btn-primary">Commit</button>
            </form>
          </div>
          <div class="TabDiv">
              <ul>
                <li class="clickmeTab TabActive"><a href="javascript:void();" class="TabName" data-tag="one">
                    <span>Activity</span>
                  </a>
                </li>
                <li class="clickmeTab"><a href="javascript:void();" class="TabName" data-tag="two">
                    <span>4M</span>
                  </a>
                </li>
                <li class="clickmeTab"><a href="javascript:void();" class="TabName" data-tag="three">
                    <span>Automation</span>
                  </a>
                </li>
              </ul>
          </div>
          <!--<div class="ListIcons" id="one" style="padding-left: 10px;padding-right: 10px;">
            <div class="drag-drawflow main_form" draggable="<?=!empty($edit_data) ? 'false' : 'true';?>" ondragstart="drag(event)" data-node="main_form">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/checksheet.png" width="35px"><span> Main</span>
                </div>
            </div>
            <div class="drag-drawflow sub_form" draggable="true" ondragstart="drag(event)" data-node="sub_form">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/image_used/sub_form.png" width="35px"><span> Machine</span>
                </div>
            </div>
            <div class="drag-drawflow users" draggable="true" ondragstart="drag(event)" data-node="users">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px"><span> Users</span>
                </div>
            </div>
            <div class="drag-drawflow action" draggable="true" ondragstart="drag(event)" data-node="action">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/action.png" width="35px"><span> Material</span>
                </div>
            </div>
            <div class="drag-drawflow approvers" draggable="true" ondragstart="drag(event)" data-node="approvers">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/approvers.png" width="35px"><span> Method</span>
                </div>
            </div>
            <div class="drag-drawflow bulk_uplod" draggable="true" ondragstart="drag(event)" data-node="bulk_uplod">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/bulk_uplod.png" width="35px"><span> Tool</span>
                </div>
            </div>
          </div>
          <div class="ListIcons hideTab" id="two" style="padding-left: 10px;padding-right: 10px;">
            <div class="drag-drawflow schedule" draggable="true" ondragstart="drag(event)" data-node="schedule">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px"><span> Schedule</span>
                </div>
            </div>
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="sap">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/sap.png" width="35px"><span> SAP</span>
                </div>
            </div>
          </div>
          <div class="ListIcons hideTab" id="three" style="padding-left: 10px;padding-right: 10px;">
            <div class="drag-drawflow alarm" draggable="true" ondragstart="drag(event)" data-node="alarm">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/alarm.png" width="35px"><span> Alarm</span>
                </div>
            </div>
            <div class="drag-drawflow machine" draggable="true" ondragstart="drag(event)" data-node="machine">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/resource.png" width="35px"><span> Machine</span>
                </div>
            </div>
          </div>-->
          <div class="ListIcons" id="one" style="padding-left: 10px;padding-right: 10px;">
            <div class="drag-drawflow main_form" draggable="<?=!empty($edit_data) ? 'false' : 'true';?>" ondragstart="drag(event)" data-node="main_form">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/checksheet.png" width="35px"><span> DICE</span>
                </div>
            </div>
            <div class="drag-drawflow sub_form" draggable="true" ondragstart="drag(event)" data-node="sub_form">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/image_used/sub_form.png" width="35px"><span> Sub Form</span>
                </div>
            </div>
            <div class="drag-drawflow action" draggable="true" ondragstart="drag(event)" data-node="action">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/action.png" width="35px"><span> Action</span>
                </div>
            </div>
            <div class="drag-drawflow schedule" draggable="true" ondragstart="drag(event)" data-node="schedule">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/event.png" width="35px"><span> Schedule</span>
                </div>
            </div>
            <div class="drag-drawflow" draggable="true" ondragstart="drag(event)" data-node="non-conformity">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/Non_Conformity.png" width="35px"><span> Process Terminate</span>
                </div>
            </div>
            <div class="drag-drawflow" draggable="true" ondragstart="drag(event)" data-node="withdraw">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/Withdraw.png" width="35px"><span> Process Categorisation</span>
                </div>
            </div>
            <div class="drag-drawflow" draggable="true" ondragstart="drag(event)" data-node="deviation">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/Deviation.png" width="35px"><span> If Block</span>
                </div>
            </div>
            <!-- <div class="drag-drawflow schedule" draggable="true" ondragstart="drag(event)" data-node="withdraw">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/Withdraw.png" width="35px"><span> Withdraw</span>
                </div>
            </div>
            <div class="drag-drawflow schedule" draggable="true" ondragstart="drag(event)" data-node="non-conformity">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/Non_Conformity.png" width="35px"><span> Non-conformity</span>
                </div>
            </div>
            <div class="drag-drawflow schedule" draggable="true" ondragstart="drag(event)" data-node="deviation">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/Deviation.png" width="35px"><span> Deviation</span>
                </div>
            </div> -->
          </div>
          <div class="ListIcons hideTab" id="two" style="padding-left: 10px;padding-right: 10px;">
            <div class="drag-drawflow users" draggable="true" ondragstart="drag(event)" data-node="users">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px"><span> Users</span>
                </div>
            </div>
            <div class="drag-drawflow approvers" draggable="true" ondragstart="drag(event)" data-node="approvers">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/approvers.png" width="35px"><span> Approvers</span>
                </div>
            </div>
            <div class="drag-drawflow monitorUsers" draggable="true" ondragstart="drag(event)" data-node="monitorUsers">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/users.png" width="35px"><span> Monitor Users</span>
                </div>
            </div>
            <!-- <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="man">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/users.png" width="35px"><span> Man</span>
                </div>
            </div> -->
            <div class="drag-drawflow machine" draggable="true" ondragstart="drag(event)" data-node="machine">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/resource.png" width="35px"><span> Machine</span>
                </div>
            </div>
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="material">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/Material.png" width="35px"><span> Material</span>
                </div>
            </div>
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="method">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/Method.png" width="35px"><span> Method</span>
                </div>
            </div>
            <!-- <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="tool">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/Tool.png" width="35px"><span> Tool</span>
                </div>
            </div> -->
          </div>
          <div class="ListIcons hideTab" id="three" style="padding-left: 10px;padding-right: 10px;">
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="notify">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/Notification.png" width="35px"><span> Notification</span>
                </div>
            </div>
            <div class="drag-drawflow bulk_uplod" draggable="true" ondragstart="drag(event)" data-node="bulk_uplod">
                <div class="title-box">
                    <img src="<?=site_url()?>assets/flowy-master/demo/assets/bulk_uplod.png" width="35px"><span> Bulk Upload</span>
                </div>
            </div>
                       
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="sap">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/sap.png" width="35px"><span> SAP</span>
                </div>
            </div>
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="bot">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/Bot_Powered_by_Robocorp.png" width="35px"><span> Bot</span>
                </div>
            </div>
            <div class="drag-drawflow alarm" draggable="true" ondragstart="drag(event)" data-node="alarm">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/alarm.png" width="35px"><span> IOT alarms</span>
                </div>
            </div> 
            <!-- <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="termination">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/Terminate.png" width="35px"><span> Termination</span>
                </div>
            </div>
            
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="escalation">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/Escalation.png" width="35px"><span> Escalation</span>
                </div>
            </div> -->
          </div>
        </div>
        
        <div class="col-right">
            <div id="drawflow" ondrop="drop(event)" ondragover="allowDrop(event)">
                

                <!-- <div class="btn-export" id="
                  _btn">Commit</div> -->

                <!-- <div class="btn-export" onclick="Swal.fire({ title: 'Export',html: '<pre><code>'+JSON.stringify(editor.export(), null,4)+'</code></pre>'})">Commit</div> -->
                <!-- <div class="btn-clear" onclick="editor.clearModuleSelected()">Clear</div> -->
                <!-- <div class="btn-lock">
                    <i id="lock" class="fas fa-lock" onclick="editor.editor_mode='fixed'; changeMode('lock');"></i>
                    <i id="unlock" class="fas fa-lock-open" onclick="editor.editor_mode='edit'; changeMode('unlock');" style="display:none;"></i>
                </div>
                <div class="bar-zoom">
                    <i class="fas fa-search-minus" onclick="editor.zoom_out()"></i>
                    <i class="fas fa-search" onclick="editor.zoom_reset()"></i>
                    <i class="fas fa-search-plus" onclick="editor.zoom_in()"></i>
                </div> -->
            </div>
        </div>
    </div>
        <!-- models -->
        <div id="form_viv_form_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <hr/>
                <div class="modal-body">
                  <div class="form-group m-form__group">
                    <label>Form Name</label>
                    <input type="text" name="main_form_name" id="main_form_name" value="<?=isset($fvf_main_form_id) ? $edit_data->fvf_main_form_name : '';?>" class="form-control" />

                  </div>
                  <span>
                    <p id="nwdatacode" style="color:red;display:none;">Please enter form name</p>
                  </span>
                  <div class="form-group m-form__group">
                      <label class="form-label">Assigned Users</label>
                      <select class="form-control m-select2" id="assigned_users_list" name="assigned_users_list[]" multiple style="width: 100%;" >
                          <option value="">---Select User---</option>
                          <?php
                            foreach ($user_list as $key => $value) {
                            if($edit_data && $edit_data->assigned_users && in_array($value->user_id, explode(',', $edit_data->assigned_users))) {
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
                  <div class="form-group m-form__group">
                    <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_sequence_wise_audit" id="is_sequence_wise_audit" value="1" <?=($edit_data && $edit_data->is_sequence_wise_audit == 1) ? "checked": ''; ?> >Enable sequence wise audit
                  </div>
                  <input type="button" name="btn" value="Submit" class="btn btn-primary addFormViaForm" style="margin-top: 15px;" />
                    <?php if(!empty($fvf_main_form_id)) : ?>
                      <a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$fvf_main_form_id;?>?module_flow_id=<?=$module_flow[0]->module_flow_id?>" class="btn btn-success" title="Add Question" style="margin-top: 15px;" >Add Main Form Question</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div id="ApproversModal" class="modal">
          <div class="modal-content">
            <span class="close">&times;</span>
            <hr/>
            <div class="">
                <label>Approvers</label>
                <select class="form-control m-select2" id="approver_users_list" name="approver_users_list[]" multiple required="" style="width: 100%;">
                    <option value="">---Select Approvers---</option>
                    <?php
                        foreach ($user_list as $key => $value) {
                        if($edit_data && $edit_data->approver_users && in_array($value->user_id, explode(',', $edit_data->approver_users))) {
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
                <input type="button" name="btn" value="Submit" class="btn btn-primary addFormViaFormApprover" style="margin-top: 15px;" />
            </div>
          </div>
        </div>
        <div id="SubModal" class="modal">
          <div class="modal-content">
            <span class="close">&times;</span>
            <hr/>
            <div class="modal-body">
              <!-- <input type="hidden" name="subFormModelCnt" value=""> -->
              <div class="form-group m-form__group">
                <label>Sub Form Name</label>
                <input type="text" name="sub_form_name" id="sub_form_name" value="<?=(!empty($edit_sub_form) ? $edit_sub_form->fvf_sub_form_name : '');?>" class="form-control" />
              </div>
              <div class="form-group m-form__group">
                  <label class="form-label">Assigned Users</label>
                  <select class="form-control m-select2" id="sub_user_list" name="sub_user_list[]" multiple style="width: 100%;" >
                      <option value="">---Select User---</option>
                      <?php
                        foreach ($user_list as $key => $value) {
                        if($edit_sub_form && $edit_sub_form->assigned_users && in_array($value->user_id, explode(',', $edit_sub_form->assigned_users))) {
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
                <div class="form-group m-form__group">
                  <label>Approvers</label>
                  <select class="form-control m-select2" id="sub_approver_users_list" name="sub_approver_users_list[]" multiple required="" style="width: 100%;">
                      <option value="">---Select Approvers---</option>
                      <?php
                          foreach ($user_list as $key => $value) {
                          if($edit_sub_form && $edit_sub_form->approver_users && in_array($value->user_id, explode(',', $edit_sub_form->approver_users))) {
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
                <input type="button" name="btn" value="Submit" class="btn btn-primary addSubForm" style="margin-top: 15px;" />
                <?php if(!empty($edit_sub_form) && $edit_sub_form->fvf_sub_form_id) : ?>
                      <a href="<?=site_url();?>admin/formviaform/sub/field/create/new/<?=$edit_sub_form->fvf_sub_form_id;?>?module_flow_id=<?=$module_flow[0]->module_flow_id?>" class="btn btn-success" title="Add Question" style="margin-top: 15px;" >Add Sub Form Questions</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="modal" id="userModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>User Group</label>
                      <input type="text" name="user_group[]" id="user_group" value="" class="form-control" />
                    </div>
                     <span>
                           <p id="usercodename" style="color:red;display:none;">Please enter user group name</p>
                    </span>
                    <div class="form-group m-form__group">
                        <label class="form-label">Users</label>
                        <select class="form-control" id="selected_user_id" name="selected_user_id[]" multiple data-value="" style="width: 100%;" >
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if(!empty($edit_data) && $edit_data->selected_user_id && in_array($value->user_id, explode(',', $edit_data->selected_user_id))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Add Users" class="btn btn-primary addUsers" style="margin-top: 15px;" />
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
                                if(!empty($edit_data) && $edit_data->checksheet_resources && in_array($value->location_id, explode(',', $edit_data->checksheet_resources))) {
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
                <input type="button" name="btn" value="Add" class="btn btn-primary addResource" style="margin-top: 15px;" />
              </div>
            </div>
        </div>
        <div id="approver_model" class="modal">
           <div class="modal-content">
              <span class="close">&times;</span>
              <!-- <hr/> -->
              <div class="model-body" style="padding: 0px !important;">
                <div class="form-group m-form__group">
                  <label>Approver Group</label>
                  <input type="text" name="approver_group[]" id="approver_group" value="" class="form-control" />
                </div>
                 <span>
                       <p id="acode" style="color:red;display:none;">Please enter approver group name</p>
                </span>
                <div class="form-group m-form__group">
                    <label class="form-label">Approvers</label>
                    <select class="form-control" id="checksheet_approvers" name="checksheet_approvers[]" multiple="" data-value="" style="width: 100%;" >
                        <!-- <option value="">---Select Approvers---</option> -->
                        <?php
                            foreach ($user_list as $key => $value) {
                                if(!empty($edit_data) && $edit_data->checksheet_approvers && in_array($value->user_id, explode(',', $edit_data->checksheet_approvers))) {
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
                <input type="button" name="btn" value="Add" class="btn btn-primary addApprovers" style="margin-top: 15px;" />
              </div>
           </div>
        </div>
        <div id="newForm_model" class="modal">
           <div class="modal-content">
              <span class="close">&times;</span>
              <!-- <hr/> -->
              <div class="model-body" style="padding: 0px !important;">
                <div class="form-group m-form__group">
                    <label>Form Name</label>
                    <input type="text" name="main_form_name[]" id="main_form_name_1" value="" class="form-control" data-value="" /> 
                </div>
                <span>
                    <p id="codenwdatanw" style="color:red;display:none;">Please enter form name</p>
                </span>
                <div class="form-group m-form__group">
                    <label class="form-label">Form Type</label>
                    <select class="form-control" id="fvf_main_type" name="fvf_main_type" style="width: 100%;" required="">
                      <option value="0" <?php if(isset($edit_data)){if($edit_data->fvf_main_type == 0){ ?> selected="selected"<?php }} ?>>Regular</option>
                      <option value="1" <?php if(isset($edit_data)){if($edit_data->fvf_main_type == 1){ ?> selected="selected"<?php }} ?>>Store</option>
                    </select>
                </div>
                <div class="form-group m-form__group">
                  <label class="form-label">Control Number</label>
                  <input type="text" name="control_number" value="<?=$edit_data ? $edit_data->control_number : ""?>" id="control_number" class="form-control" required="" />
                </div>
                
                <div class="form-group m-form__group">
                    <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_sequence_wise_audit[]" id="is_sequence_wise_audit_1" value="1" data-value="">Enable Sequence Wise Audit
                    <input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;margin-left: 10px;" class="" name="is_signature" id="is_signature" value="1" <?=($edit_data && $edit_data->is_signature == 1) ? "checked": ''; ?> >Enable Signature
                    <br><input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_section_wise_audit" id="is_section_wise_audit" value="1" <?=($edit_data && $edit_data->is_section_wise_audit == 1) ? "checked": ''; ?> >Enable Section Wise Audit
                    <!-- <br><input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_ncclose_mandatory" id="is_ncclose_mandatory" value="1" <?=($edit_data && $edit_data->is_ncclose_mandatory == 1) ? "checked": ''; ?> >Enable Mandatory NC Close -->

                    <input type="checkbox" name="is_hira_checksheet" id="is_hira_checksheet" value="1" style="width: 20px;height: 18px;margin-right: 8px;margin-left: 25px;" <?=($edit_data && $edit_data->is_hira_checksheet == 1) ? "checked": ''; ?>>Is Hira Checksheet

                </div>
                <!-- NC TYPES ADDING FOR NEW STRUCTURE --><?php $edit->nc_types;?>
                <div class="form-group m-form__group ncTypesDiv">
                  <input type="radio" style="width: 18px;height: 15px;margin-right: 5px;" class="" name="nc_types" value="1" <?=( isset($edit_data)) ? (($edit_data && $edit_data->nc_types == 1) ? "checked": '') : 'checked'; ?>><span>Along with NC</span>
                  <input type="radio" style="width: 18px;height: 15px;margin-right: 5px;margin-left: 10px;" class="" name="nc_types"  value="2" <?=($edit_data && $edit_data->nc_types == 2) ? "checked": ''; ?>><span>Before NC</span>
                  <input type="radio" style="width: 18px;height: 15px;margin-right: 5px; margin-left: 15px;" class="" name="nc_types" value="3" <?=($edit_data && $edit_data->nc_types == 3) ? "checked": ''; ?>><span>After NC</span>
                </div>
                <!-- END NC TYPES ADDING FOR NEW STRUCTURE -->

                <input type="button" name="btn" value="Add" class="btn btn-primary addChecksheet" style="margin-top: 15px;" />
              </div>
           </div>
        </div>
        <div id="subForm_model" class="modal">
           <div class="modal-content">
              <span class="close">&times;</span>
              <div class="model-body" style="padding: 0px !important;">
                <div class="form-group m-form__group">
                    <label>Form Name</label>
                    <input type="text" name="sub_form_name[]" id="sub_form_name" value="" class="form-control" data-value="" />
                </div>
                <span>
                    <p id="datacodenw" style="color:red;display:none;">Please enter form name</p>
                </span>
                <div class="form-group m-form__group">
                  <label class="form-label">Control Number</label>
                  <input type="text" name="control_number_subform[]" value="" id="control_number_subform" class="form-control" required="" />
                </div>
                
                <!-- <span><p id="datacodenw" style="color:red;display:none;">Please enter alphanumeric values only</p></span> -->  
                <input type="button" name="btn" value="Add" class="btn btn-primary addSubForm" style="margin-top: 15px;" />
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
                        <select class="form-control m-select2" id="fvf_monitor_users" name="fvf_monitor_users[]" multiple style="width: 100%;" >
                            <?php
                                foreach ($user_list as $key => $value) {
                                  if($edit_data && $edit_data->fvf_monitor_users && in_array($value->user_id, explode(',', $edit_data->fvf_monitor_users))) {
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

        <div class="modal" id="machineModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Machine</label>
                      <input type="text" name="machine_name[]" id="machine_name" value="" class="form-control" />
                    </div>
                    <span>
                           <p id="machinecode" style="color:red;display:none;">Please enter machine name</p>
                    </span>
                    <div class="form-group m-form__group">
                        <label class="form-label">Select Type</label>
                        <select class="form-control" id="location_id" name="location_id[]" data-value="" style="width: 100%;" >
                            <option value="">Select Machine</option>
                            <?php
                                foreach ($location_list as $key => $value) {
                                    /*if(!empty($edit_data) && $edit_data->selected_user_id && in_array($value->location_name, explode(',', $edit_data->selected_user_id))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }*/
                            ?>
                            <option value="<?=$value->location_id;?>" ><?=$value->location_name;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Add Machine" class="btn btn-primary addMachine" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div class="modal" id="materialModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Material Name</label>
                      <input type="text" name="material_name[]" id="material_name" value="" class="form-control" />
                    </div>
                    <span>
                          <p id="materialcode" style="color:red;display:none;">Please enter material name</p>
                    </span>
                    <div class="form-group m-form__group">
                        <label class="form-label">Material type</label>
                        <select class="form-control" id="material_id" name="material_id[]" data-value="" style="width: 100%;" >
                            <option value="" >Select Material</option>
                            <?php
                                foreach ($material_list as $key => $value) {
                                    /*if(!empty($edit_data) && $edit_data->selected_user_id && in_array($value->user_id, explode(',', $edit_data->selected_user_id))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }*/
                            ?>
                            <option value="<?=$value->material_id;?>" ><?=$value->material_name;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <input type="button" name="btn" value="Add Material" class="btn btn-primary addMaterial" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div class="modal" id="methodModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Method</label>
                      <input type="text" name="method[]" id="method" value="" class="form-control" />
                    </div>

                     <span>
                            <p id="methodcode" style="color:red;display:none;">Please enter method name</p>
                     </span>
                    <input type="button" name="btn" value="Add Method" class="btn btn-primary addMethod" style="margin-top: 15px;" />
                </div>
            </div>
        </div>
        <div class="modal" id="scheduleModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Schedule Name</label>
                      <input type="text" name="schedule[]" id="schedule" value="" class="form-control" />
                    </div>
                    <span><p id="codeschedue" style="color:red;display:none;">Please enter alphanumeric values only</p></span>
                    <input type="button" name="btn" value="Add Schedule" class="btn btn-primary addSchedule" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div class="modal" id="sapModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Select API Name</label>
                      <input type="text" name="sap[]" id="sap" value="" class="form-control" />
                    </div>
                    <span>
                           <p id="apicode" style="color:red;display:none;">Please enter api name</p>
                    </span>
                    <input type="button" name="btn" value="Add SAP" class="btn btn-primary addSap" style="margin-top: 15px;" />
                    <a href="<?=site_url('admin/sap/list')?>" target="_blank" rel="noopener" class="btn btn-primary" style="margin-top: 15px;">SAP List</a>
                </div>
            </div>
        </div>

        <div class="modal" id="botModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Select Bot Name</label>
                      <input type="text" name="bot[]" id="bot" value="" class="form-control" />
                    </div>
                    <span>
                           <p id="datacodenew" style="color:red;display:none;">Please enter bot name</p>
                    </span>
                    <input type="button" name="btn" value="Add Bot" class="btn btn-primary addBot" style="margin-top: 15px;" />
                    <a href="<?=site_url('admin/bot/list')?>" target="_blank" rel="noopener" class="btn btn-primary" style="margin-top: 15px;">BOT List</a>
                </div>
            </div>
        </div>

        <div class="modal" id="bulkUploadModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Select Excel Name</label>
                      <input type="text" name="bulk_upload[]" id="bulk_upload" value="" class="form-control" />
                    </div>
                     <span>
                            <p id="excelcode" style="color:red;display:none;">Please enter excel name</p>
                     </span>
                    <input type="button" name="btn" value="Add" class="btn btn-primary addBulkUpload" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div class="modal" id="trinoModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Select Trino Name</label>
                      <input type="text" name="trino[]" id="trino" value="" class="form-control" />
                    </div>
                    <input type="button" name="btn" value="Add Trino" class="btn btn-primary addTrino" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div class="modal" id="procesCategorisationModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Criteria Name</label>
                      <input type="text" name="process_cateorisation[]" id="process_categorisation" value="" class="form-control" />
                    </div>
                    <span>
                        <p id="criteria" style="color:red;display:none;">Please enter criteria name</p>
                    </span>
                    <input type="button" name="btn" value="Add" class="btn btn-primary addCategorisation" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div class="modal" id="processTerminateModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Termination criteria name</label>
                      <input type="text" name="process_terminate[]" id="process_terminate" value="" class="form-control" />
                    </div>
                    <span><p id="codenw" style="color:red;display:none;">Please enter alphanumeric values only</p></span>
                    <input type="button" name="btn" value="Add Terminate" class="btn btn-primary addTerminate" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div class="modal" id="alarmModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Alarm name</label>
                      <input type="text" name="alarm[]" id="alarm" value="" class="form-control" />
                    </div>
                     <span>
                           <p id="alarmcode" style="color:red;display:none;">Please enter alarm name</p>
                     </span>
                    <input type="button" name="btn" value="Add Alarm" class="btn btn-primary addAlarm" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

        <div class="modal" id="notifyModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                      <label>Notify</label>
                      <input type="text" name="notify[]" id="notify" value="" class="form-control" />
                    </div>
                    <span><p id="codedata" style="color:red;display:none;">Please enter alphanumeric values only</p></span>
                    <input type="button" name="btn" value="Add" class="btn btn-primary addNotify" style="margin-top: 15px;" />
                </div>
            </div>
        </div>

</div>
</div>

</body>
</html>
<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<script type="text/javascript">
  var sub_form_name_array = [];
  var sub_form_users_array = [];
</script>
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
</script>

<script type="text/javascript">
    var imageicon_url = "<?=site_url();?>assets/flowy-master/demo/";
    var site_url="<?=site_url();?>";
    var module_flow_id = "<?=$module_flow_id ? $module_flow_id : '';?>";
    var fvf_main_form_id = "<?=$fvf_main_form_id ? $fvf_main_form_id : '';?>";
</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
  $('#checksheet_approvers').select2({
    placeholder:"Select Approver"
  });
  $('#selected_user_id').select2({
    placeholder:"Select User"
  });
  $('#fvf_monitor_users').select2({
      placeholder:"Select User"
  });
  $('#fvf_main_type').select2({
      placeholder:"Form Type"
  });
</script>

<!-- <script src="<?=site_url();?>assets/flowy-master/demo/flowy.min.js"></script> -->
<?php $this->load->view("form_via_form/gui/form_via_form_flow_js_new",array("module_flow"=>$module_flow,'user_list'=>$user_list,'edit_sub_form'=>$edit_sub_form,'edit_data'=>$edit_data,'fvf_main_form_id'=>$fvf_main_form_id ? $fvf_main_form_id: '')); ?>


<script type="text/javascript">
    $(document).on("click", '.subForm', function() {
      //console.log($(this).parent().find('.drawflow-node').attr('id'));
    });

    $(document).on("click",'.drawflow-node',function(){
      $( ".parent-node" ).css( "z-index", "0" );
      $( ".selected" ).parent().css( "z-index", "2" );
    });
    
    $(document).on('click', '.checksheetShow', function(){
        var id = $(this).data('rel');
        $("#model_checksheet_"+id).find('#fvf_main_type').select2();
        $("#model_checksheet_"+id).show();

        var is_ncclose_mandatory = '<?=$edit_data->is_ncclose_mandatory;?>';
        var selected_ncmandatory = '';
        if(is_ncclose_mandatory == 1){ selected_ncmandatory = 'checked'; }
        $("#model_checksheet_"+id).find('.ncclose_mandatory').remove();
        $("#model_checksheet_"+id).find("#is_section_wise_audit").parents(".form-group").append('<div class="ncclose_mandatory"><input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_ncclose_mandatory" id="is_ncclose_mandatory" value="1" '+selected_ncmandatory+'>Enable Mandatory NC Close</div>');
        // is_sequence_wise_audit_1

        $('[name="nc_types"]').parents('.form-group').remove();
    });
    $(document).on('click','.usersShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        //var id = $(this).data('rel');
        $("#model_user_"+modelCnt[1]).find('#selected_user_id').select2();
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.subForm',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        //var id = $(this).data('rel');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.approversShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        //var id = $(this).data('rel');
        $("#model_approver_"+modelCnt[1]).find('#checksheet_approvers').select2();
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    
    
    $(document).on('click','.scheduleDirect img',function(){
      if(fvf_main_form_id){
        window.location.href = "<?=site_url();?>admin/formviaform/schedule/list/"+fvf_main_form_id;
      }
    });
    $(document).on('click','.drawflow-node.action img',function(){
        if(fvf_main_form_id){
            window.location.href = "<?=site_url();?>admin/formviaform/workflow/list/"+fvf_main_form_id+"?iconclick=action";
        }
    });
    $(document).on('click','.processTermiDirect',function(){
      if(fvf_main_form_id){
        window.location.href = "<?=site_url();?>admin/formviaform/workflow/list/"+fvf_main_form_id+"?iconclick=processterminate";
      }
    });
    $(document).on('click','.IfBlockRedirect img',function(){
        var deviation_id = $(this).parents('.drawflow-node').attr('deviation_id');
        var next_id = $(this).parents('.drawflow-node').attr('next_connector_id');
        //var modelCnt = modelNode.split('-');
        var next_connector_id = '';
        if(next_id){
          next_connector_id = '&next_connector_id='+next_id;  
        }
        
        if(fvf_main_form_id){
            window.location.href = "<?=site_url();?>admin/formviaform/workflow/new/list/"+fvf_main_form_id+"?iconclick=ifblock&connector_id="+deviation_id+next_connector_id;
        }
    });
    $(document).on('click','.processCategoriRedirect',function(){
      if(fvf_main_form_id){
        window.location.href = "<?=site_url();?>admin/formviaform/workflow/list/"+fvf_main_form_id+"?iconclick=processcategori";
      }
    });


    $(document).on('click','.MonitorUserPopup',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $("#model_monitor_"+modelCnt[1]).find('#fvf_monitor_users').select2();
        $('#node-'+modelCnt[1]).find(".modal").show();
    });

    $(document).on('click','.machineShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.materialShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.methodShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.terminateShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.categorisationShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.scheduleShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.sapShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.alarmShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.bulkShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.botShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.notifyShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });

    $(document).on('click', '.close', function(){
        $('.checksheet_model').hide();
        $('.approver_model').hide();
        $(".user_model").hide();
        $(".sub_form_model").hide();
        $('.monitor_model').hide();
        $('.machine_model').hide();
        $('.material_model').hide();
        $('.method_model').hide();
        $('.terminate_model').hide();
        $('.categorisation_model').hide();
        $('.schedule_model').hide();
        $('.sap_model').hide();
        $('.alarm_model').hide();
        $('.bulk_model').hide();
        $('.bot_model').hide();
        $('.notify_model').hide();
    });

    $(document).on('click', '.addChecksheet', function(){

        var modelCnt = $(this).parents('.checksheet_model').attr('data-rel');
        // alert(modelCnt);
        var checksheet_name = $(this).parents('.checksheet_model').find('[name="main_form_name[]"]').val();
        
        var x = document.getElementById("codenwdatanw");
        //var reg = /^[0-9a-zA-Z]+$/;
        if(checksheet_name !== '')
        {    
             x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        
        } 
        $('#createFlow').find('#main_form_name_'+modelCnt).attr('value',checksheet_name);
        $(this).parents('.checksheet_model').find('[name="main_form_name[]"]').attr('data-value',checksheet_name);

        var is_sequence_wise_audit = $(this).parents('.checksheet_model').find('[name="is_sequence_wise_audit[]"]').val();
        if ($(this).parents('.checksheet_model').find('[name="is_sequence_wise_audit[]"]').is(":checked")){
            $('#createFlow').find('#is_sequence_wise_audit_'+modelCnt).attr('value','1');
            $(this).parents('.checksheet_model').find('[name="is_sequence_wise_audit[]"]').attr('data-value',1);
        }else{
            $('#createFlow').find('#is_sequence_wise_audit_'+modelCnt).attr('value','0');
            $(this).parents('.checksheet_model').find('[name="is_sequence_wise_audit[]"]').attr('data-value',0);
        }

        var control_number = $(this).parents('.checksheet_model').find('[name="control_number"]').val();
        $('#createFlow').find('#control_number1').attr('value',control_number);
        var is_signature = $(this).parents('.checksheet_model').find('[name="is_signature"]').val();
        if ($(this).parents('.checksheet_model').find('[name="is_signature"]').is(":checked")){
            $('#createFlow').find('#is_signature1').attr('value','1');
        }else{
            $('#createFlow').find('#is_signature1').attr('value','0');
        }

        // new changes 01/03/2022
         
        var is_section_wise_audit = $(this).parents('.checksheet_model').find('[name="is_section_wise_audit"]').val();
        if ($(this).parents('.checksheet_model').find('[name="is_section_wise_audit"]').is(":checked")){
          $('#createFlow').find('#is_section_wise_audit1').attr('value','1');
        }else{
          $('#createFlow').find('#is_section_wise_audit1').attr('value','0');
        }

        var is_ncclose_mandatory = $(this).parents('.checksheet_model').find('[name="is_ncclose_mandatory"]').val();
        if ($(this).parents('.checksheet_model').find('[name="is_ncclose_mandatory"]').is(":checked")){
          $('#createFlow').find('#is_ncclose_mandatory1').attr('value','1');
        }else{
          $('#createFlow').find('#is_ncclose_mandatory1').attr('value','0');
        }

        var is_hira_checksheet = $(this).parents('.checksheet_model').find('[name="is_hira_checksheet"]').val();
        if ($(this).parents('.checksheet_model').find('[name="is_hira_checksheet"]').is(":checked")){
          $('#createFlow').find('#is_hira_checksheet1').attr('value','1');
        }else{
          $('#createFlow').find('#is_hira_checksheet1').attr('value','0');
        }

        var fvf_main_type = $(this).parents('.checksheet_model').find('[name="fvf_main_type"]').val();
        $('#createFlow').find('#fvf_main_type1').attr('value',fvf_main_type);

        if(checksheet_name != '' && fvf_main_type != ''){
            $('#node-'+modelCnt).find('color').removeClass('grayColor');
            $('#node-'+modelCnt).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt).find('color').addClass('grayColor');
            $('#node-'+modelCnt).find('color').removeClass('greenColor');
        }
        //alert(modelCnt);

        var ncTypeValue = $(this).parents('.checksheet_model').find("input[name='nc_types']:checked").val();
        $('#createFlow').find('#nc_types').attr('value',ncTypeValue);

        $(".checksheet_model").hide();

    });

    $(document).on('click','.addUsers',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        // alert(modelCnt);
        var checksheet_name = $(this).parents('.user_model').find('[name="selected_user_id[]"]').val();
        var userGroup = $(this).parents('.user_model').find('[name="user_group[]"]').val();

        var x = document.getElementById("usercodename");
        //var reg = /^[0-9a-zA-Z]+$/;
        if(userGroup !== '')
        {    
             x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        }

        
        $('#createFlow').find('#selected_user_id_'+modelCnt[1]).attr('value',checksheet_name);
        $('#createFlow').find('#user_group_'+modelCnt[1]).attr('value',userGroup);
        $(this).parents('.user_model').find('[name="selected_user_id[]"]').attr('data-value',checksheet_name);

        if(checksheet_name != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $(".user_model").hide();
    });
    $(document).on('click', '.addSubForm', function(){

        //var modelCnt = $(this).parents('.sub_form_model').attr('data-rel');
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');

        
        // alert(modelCnt);
        var checksheet_name = $(this).parents('.sub_form_model').find('[name="sub_form_name[]"]').val();
        $('#createFlow').find('[name="sub_form_name_old['+modelCnt[1]+']"]').attr('value',checksheet_name);
        $('#createFlow').find('[name="sub_form_name['+modelCnt[1]+']"]').attr('value',checksheet_name); //.find('#sub_form_name_'+modelCnt[1])
        $(this).parents('.sub_form_model').find('[name="sub_form_name[]"]').attr('data-value',checksheet_name);

        var control_number = $(this).parents('.sub_form_model').find('[name="control_number_subform[]"]').val();
        
         
        var x = document.getElementById("datacodenw");
        //var reg = /^[0-9a-zA-Z]+$/;
        if(checksheet_name !== '')
        {    
             x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        
        }
        /*var x = document.getElementById("datacodenw");
        var reg = /^[0-9a-zA-Z]+$/;
        if(control_number.match(reg))
        {    
             x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        
        } */
        $('#createFlow').find('[name="control_number_subform['+modelCnt[1]+']"]').attr('value',control_number);

        if(checksheet_name != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $(".sub_form_model").hide();

    });

    $(document).on('click', '.addResource',function(){
      var location_id = $("#checksheet_resources").val();
      $('[name="checksheet_resources[]"]').val(location_id);
      $('#resource_model').hide();
    });

    $(document).on('click', '.addApprovers',function(){
        //var modelCnt = $(this).parents('.approver_model').attr('data-rel');
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');

        var approver_ids = $(this).parents('.approver_model').find('[name="checksheet_approvers[]"]').val();
        var approverGroup = $(this).parents('.approver_model').find('[name="approver_group[]"]').val();
        
        var x = document.getElementById("acode");
        if(approverGroup !== '')
        {    
             x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           
           return false;
        }

        $('#createFlow').find('#selected_approver_id_'+modelCnt[1]).attr('value',approver_ids);
        $('#createFlow').find('#approver_group_'+modelCnt[1]).attr('value',approverGroup);
        $(this).parents('.approver_model').find('[name="checksheet_approvers[]"]').attr('data-value',approver_ids);
        
        if(approver_ids != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.approver_model').hide();
    });
    $(document).on('click', '.addUsers',function(){
      // var approver_ids = $("#checksheet_approvers").val();
      // $('[name="checksheet_approvers[]"]').val(approver_ids);
      $('#userModel').hide();
    });

    $(document).on('click', '.addMonitorUser',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var monitor_ids = $(this).parents('.monitor_model').find('[name="fvf_monitor_users[]"]').val();
        $('#createFlow').find('#selected_monitor_id_'+modelCnt[1]).attr('value',monitor_ids);

        if(monitor_ids != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.monitor_model').hide();
    });

    $(document).on('click', '.addMachine',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var machine_name = $(this).parents('.machine_model').find('[name="machine_name[]"]').val();

        
        var x = document.getElementById("machinecode");
        if(machine_name !== '')
        {    
          x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        
        }
        
        

        var machine_id = $(this).parents('.machine_model').find('[name="location_id[]"]').val();
        $('#createFlow').find('#machine_name_'+modelCnt[1]).attr('value',machine_name);
        $('#createFlow').find('#location_id_'+modelCnt[1]).attr('value',machine_id);

        if(machine_name != '' && machine_id != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.machine_model').hide();
    });
    $(document).on('click', '.addMaterial',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var material_name = $(this).parents('.material_model').find('[name="material_name[]"]').val(); 

        
        var x = document.getElementById("materialcode");
        if(material_name !== '')
        {    
            x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        }

        var material_id = $(this).parents('.material_model').find('[name="material_id[]"]').val();
        $('#createFlow').find('#material_name_'+modelCnt[1]).attr('value',material_name);
        $('#createFlow').find('#material_id_'+modelCnt[1]).attr('value',material_id);

        if(material_name != '' && material_id != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.material_model').hide();
    });
    $(document).on('click', '.addMethod',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var method = $(this).parents('.method_model').find('[name="method[]"]').val(); 

        
        var x = document.getElementById("methodcode");
        if(method !== '')
        {    
           x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        }
        

        $('#createFlow').find('#method_'+modelCnt[1]).attr('value',method);

        if(method != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.method_model').hide();
    });
    $(document).on('click', '.addSap',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var sap = $(this).parents('.sap_model').find('[name="sap[]"]').val();
        var x = document.getElementById("apicode");
        if(sap !== '')
        {    
            x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        }
        $('#createFlow').find('#sap_'+modelCnt[1]).attr('value',sap);

        if(sap != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.sap_model').hide();
    });
    $(document).on('click', '.addNotify',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var notify = $(this).parents('.notify_model').find('[name="notify[]"]').val();
        
        var x = document.getElementById("codedata");
        //var reg = /^[0-9a-zA-Z]+$/;
        if(notify !== '' )
        {    
             x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        
        } 


        $('#createFlow').find('#notify_'+modelCnt[1]).attr('value',notify);

        if(notify != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.notify_model').hide();
    });
    $(document).on('click', '.addAlarm',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var alarm = $(this).parents('.alarm_model').find('[name="alarm[]"]').val();
        var str = !alarm.trim().length; console.log(str);
        
        var x = document.getElementById("alarmcode");
        if(str){
           x.style.display = "block";
           return true;
        }
        else {
          x.style.display = "none";
        }
        
        if(alarm !== '' || str === false)
        {    
           x.style.display = "none";
        }
        else if(str === true)
        {
           x.style.display = "block";
           return true;
        }
        
        $('#createFlow').find('#alarm_'+modelCnt[1]).attr('value',alarm);

        if(alarm != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.alarm_model').hide();
    });
    $(document).on('click', '.addBot',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var bot = $(this).parents('.bot_model').find('[name="bot[]"]').val();


        var x = document.getElementById("datacodenew");
        if(bot !== '')
        {    
            x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        }
        $('#createFlow').find('#bot_'+modelCnt[1]).attr('value',bot);

        if(bot != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.bot_model').hide();
    });
    $(document).on('click', '.addBulkUpload',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var bulkUpload = $(this).parents('.bulk_model').find('[name="bulk_upload[]"]').val();


        var x = document.getElementById("excelcode");
        if(bulkUpload !== '')
        {    
            x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        }

        $('#createFlow').find('#bulk_upload_'+modelCnt[1]).attr('value',bulkUpload);

        if(bulkUpload != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.bulk_model').hide();
    });
    $(document).on('click', '.addTerminate',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var processTerminate = $(this).parents('.terminate_model').find('[name="process_terminate[]"]').val();
        var x = document.getElementById("codenw"); criteria
        //var reg = /^[0-9a-zA-Z]+$/;
        if(processTerminate !== '' )
        {    
             x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           
           return false;
        
        }
        $('#createFlow').find('#process_terminate_'+modelCnt[1]).attr('value',processTerminate);

        if(processTerminate != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.terminate_model').hide();
    });
    $(document).on('click', '.addCategorisation',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var processCategorisation = $(this).parents('.categorisation_model').find('[name="process_cateorisation[]"]').val();
        var x = document.getElementById("criteria"); 
        //ar reg = /^[0-9a-zA-Z]+$/;
        if(processCategorisation !== '')
        {    
             x.style.display = "none";
        }
        else
        {
           x.style.display = "block";
           return false;
        }
        




        $('#createFlow').find('#process_cateorisation_'+modelCnt[1]).attr('value',processCategorisation);
     
        if(processCategorisation != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.categorisation_model').hide();
    });
   

    $(document).on('click', '.addSchedule',function(){
        
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var schedule = $(this).parents('.schedule_model').find('[name="schedule[]"]').val();
        var x = document.getElementById("codeschedue");
        
        if(schedule !== '' )
        {    
             x.style.display = "none";
        }
        else
        {  x.style.display = "block";
           return false; }


        
        $('#createFlow').find('#schedule_'+modelCnt[1]).attr('value',schedule);
        
        if(schedule != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');

        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.schedule_model').hide(); 
    
    });

    
</script>

<script type="text/javascript">
    $("form").on('submit', function(e) {
        e.preventDefault(); // prevent form submission
        console.log('Submit Prevented...');
        
        $("#error_messages").text("");
         var flowdata = JSON.stringify(editor.export(), null,4);
         $('#flowdata').val(flowdata);
         var formdata = $('form').serialize();
         var url = $("#createFlow").attr("action");

         //var csrf_token = '<?=$this->security->get_csrf_hash();?>';
         //formdata += '&csrf_token='+csrf_token;

         $.ajax({
             type : 'post',
             url  :   url,
             data : formdata,
             success : function(data){
                if(data == 'users'){
                  alert('Please assign users to sub form!');
                }else{
                  window.location.href = data;  
                }
                
             }
         });
    });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('.clickmeTab a').click(function(){
        $('.clickmeTab').removeClass('TabActive');
        $(this).parent().addClass('TabActive');
        var tagid = $(this).data('tag');
        $('.ListIcons').removeClass('activeTab').addClass('hideTab');
        $('#'+tagid).addClass('activeTab').removeClass('hideTab');
    });


    <?php if(!empty($edit_data)) : 
        //echo '<pre>';
        //print_r($edit_data);
        //die();
        $checksheetTitle = $edit_data->fvf_main_form_name;
        $control_number = $edit_data->control_number;
        $is_sequence_wise_audit_value = 0;
        $is_signature_value = 0;
        $is_section_wise_audit_value = 0;
        $is_ncclose_mandatory_value = 0;
        $is_hira_checksheet_value = 0;

        $main_user_node_arr = explode('_', $edit_data->user_node);
        $main_approver_node_arr = explode('_', $edit_data->approver_node);

        if($edit_data->is_sequence_wise_audit == 1){
          $is_sequence_wise_audit_value = 1;?>
          $('[name="is_sequence_wise_audit[]"]').prop('checked', true);
          <?php
        }
        if($edit_data->is_signature == 1){
          $is_signature_value = 1;?>
          $('[name="is_signature"]').prop('checked', true);
          <?php
        }

        if($edit_data->is_section_wise_audit == 1){
          $is_section_wise_audit_value = 1;?>
          $('[name="is_section_wise_audit"]').prop('checked', true);
          <?php
        }

        if($edit_data->is_ncclose_mandatory == 1){
          $is_ncclose_mandatory_value = 1;?>
          $('[name="is_ncclose_mandatory"]').prop('checked', true);
          <?php
        }

        if($edit_data->is_hira_checksheet == 1){
          $is_hira_checksheet_value = 1;?>
          $('[name="is_hira_checksheet"]').prop('checked', true);
          <?php
        }

        ?>

        <?php /*if($edit_data->fvf_monitor_users){?>
          var mainMonitorValue = '<?=$edit_data->fvf_monitor_users?>';
          if(mainMonitorValue){
            var mainMonitorSelectedOptions = mainMonitorValue.split(",");
            for(var i in mainMonitorSelectedOptions) {
                var mainMonitorOptionVal = mainMonitorSelectedOptions[i];
                $('#model_monitor_<?=$main_user_node_arr[0]?>').find("select").find("option[value="+mainMonitorOptionVal+"]").prop("selected", "selected");
            }

            var modelNode = $("#model_monitor_<?=$main_user_node_arr[0]?>").parents('.drawflow-node').attr('id');
            var modelCnt = modelNode.split('-');

            $('form#createFlow').append('<input type="hidden" name="selected_monitor_id['+modelCnt[1]+']" id="selected_monitor_id_'+modelCnt[1]+'" value="<?=$edit_data->fvf_monitor_users?>">');
            $('form#createFlow').append('<input type="hidden" name="node['+modelCnt[1]+']" value="monitorUsers">');
            //$('form#createFlow').append('<input type="hidden" name="connector[]" value="<?=$main_user_node_arr[0]?>_'+modelCnt[1]+'">');

            $("#node-"+modelCnt[1]).find(".monitor_model").attr("id","model_monitor_"+modelCnt[1]);
            $("#node-"+modelCnt[1]).find(".monitor_model").attr("data-rel",modelCnt[1]);

          }
        <?php }*/ ?>

        $('[name="main_form_name[]"]').attr('value','<?= $checksheetTitle;?>');

        var main_form_node_no = $('[name="main_form_name[]"]').parents('.drawflow-node').attr('id');
        var node_number_main = main_form_node_no.split('-');

        var mainUserValue = '<?=$edit_data->assigned_users?>';
        var mainUserNode = '<?= ($edit_data->user_node) ? $main_user_node_arr[1] : "";?>';
        var mainApproverValue = '<?=$edit_data->approver_users?>';
        var mainApproverNode = '<?= ($edit_data->approver_node) ? $main_approver_node_arr[1] : ""?>';
        
        $('#node-'+node_number_main[1]).find('.checksheetShow').text('<?= $checksheetTitle;?> / <?=$control_number;?>');
        $('#node-'+node_number_main[1]).find('.checksheetShow').append('<color class="grayColor"></color>');

        $('#node-<?=$main_user_node_arr[1]?>').find('.user_model').attr('id', 'model_user_<?=$main_user_node_arr[1]?>');
        $('#node-<?=$main_user_node_arr[1]?>').find('.user_model').attr('data-rel', '<?=$main_user_node_arr[1]?>');
        <?php 
        if($edit_data->nc_types == 1){?>
          $('#node-'+node_number_main[1]).find('[name="nc_types"]:nth-of-type(1)').prop('checked', true);<?php
        }

        if($edit_data->nc_types == 2){?>
          $('#node-'+node_number_main[1]).find('[name="nc_types"]:nth-of-type(2)').prop('checked', true); <?php
        }

        if($edit_data->nc_types == 3){?>
          $('#node-'+node_number_main[1]).find('[name="nc_types"]:nth-of-type(3)').prop('checked', true);<?php 
        }

        if($edit_data->is_ncclose_mandatory == 1){?>
          $('#node-'+node_number_main[1]).find('[name="is_ncclose_mandatory"]').prop('checked', true);<?php
        }

        ?>
        
        if($('#node-'+node_number_main[1]).find('[name="nc_types"]').length == 0){
          var nctypesHtml = $('#newForm_model .ncTypesDiv').html();
          $('<div class="form-group m-form__group">'+nctypesHtml+'</div>').insertBefore('#node-'+node_number_main[1]+' .addChecksheet');
        }
        
        var defaultUserModelView = $('#userModel').find('.modal-body').html();
        $('#model_user_<?=$main_user_node_arr[1]?>').find('.modal-body').html(defaultUserModelView);

        $('#node-<?=$main_approver_node_arr[1]?>').find('.approver_model').attr('id', 'model_approver_<?=$main_approver_node_arr[1]?>');
        $('#node-<?=$main_approver_node_arr[1]?>').find('.approver_model').attr('data-rel', '<?=$main_approver_node_arr[1]?>');

        var defaultApproverModelView = $('#approver_model').find('.modal-body').html();
        $('#model_approver_<?=$main_approver_node_arr[1]?>').find('.modal-body').html(defaultApproverModelView);

        if(mainUserValue){
          var mainSelectedOptions = mainUserValue.split(",");
          for(var i in mainSelectedOptions) {
              var mainOptionVal = mainSelectedOptions[i];//console.log(mainOptionVal);console.log('#model_user_<?=$main_user_node_arr[1]?>');
              $('#model_user_<?=$main_user_node_arr[1]?>').find("select").find("option[value="+mainOptionVal+"]").prop("selected", "selected");
          }

          $('#model_user_<?=$main_user_node_arr[1]?>').find('[name="user_group[]"]').val("<?=$edit_data->user_group?>");
          $('#node-<?=$main_user_node_arr[1]?>').find('color').removeClass('grayColor');
          $('#node-<?=$main_user_node_arr[1]?>').find('color').addClass('greenColor');
        }

        if(mainUserNode) {
          $('form#createFlow').append('<input type="hidden" name="selected_user_id[<?=$main_user_node_arr[1]?>]" id="selected_user_id_<?=$main_user_node_arr[1]?>" value="<?=$edit_data->assigned_users?>">');
          $('form#createFlow').append('<input type="hidden" name="user_group[<?=$main_user_node_arr[1]?>]" id="user_group_<?=$main_user_node_arr[1]?>" value="<?=$edit_data->user_group?>">');
          $('form#createFlow').append('<input type="hidden" name="node[<?=$main_user_node_arr[1]?>]" value="users">');
        }
        
        if(mainApproverValue){
          var mainApproverSelectedOptions = mainApproverValue.split(",");
          for(var i in mainApproverSelectedOptions) {
              var mainApproverOptionVal = mainApproverSelectedOptions[i];//console.log(mainApproverOptionVal);console.log('#model_approver_<?=$main_approver_node_arr[1]?>');
              $('#model_approver_<?=$main_approver_node_arr[1]?>').find("select").find("option[value="+mainApproverOptionVal+"]").prop("selected", "selected");
          }  

          $('#model_approver_<?=$main_approver_node_arr[1]?>').find('[name="approver_group[]"]').val("<?=$edit_data->approver_group?>");
          $('#node-<?=$main_approver_node_arr[1]?>').find('color').removeClass('grayColor');
          $('#node-<?=$main_approver_node_arr[1]?>').find('color').addClass('greenColor');
        }

        if(mainApproverNode) {
          $('form#createFlow').append('<input type="hidden" name="selected_approver_id[<?=$main_approver_node_arr[1]?>]" id="selected_approver_id_<?=$main_approver_node_arr[1]?>" value="<?=$edit_data->approver_users?>">');
          $('form#createFlow').append('<input type="hidden" name="approver_group[<?=$main_approver_node_arr[1]?>]" id="approver_group_<?=$main_approver_node_arr[1]?>" value="<?=$edit_data->approver_group?>">');
          $('form#createFlow').append('<input type="hidden" name="node[<?=$main_approver_node_arr[1]?>]" value="approvers">');
        }
        

        $('form#createFlow').append('<input type="hidden" name="main_form_name['+node_number_main[1]+']" id="main_form_name_'+node_number_main[1]+'" value="<?=$checksheetTitle;?>">');
        $('form#createFlow').append('<input type="hidden" name="is_sequence_wise_audit['+node_number_main[1]+']" id="is_sequence_wise_audit_'+node_number_main[1]+'" value="<?=$is_sequence_wise_audit_value?>">');
        $('form#createFlow').append('<input type="hidden" name="main_node['+node_number_main[1]+']" value="main_form">');

        $('form#createFlow').append('<input type="hidden" name="is_signature" id="is_signature1" value="<?=$is_signature_value?>">');

        $('form#createFlow').append('<input type="hidden" name="is_section_wise_audit" id="is_section_wise_audit1" value="<?=$is_section_wise_audit_value?>">');

        $('form#createFlow').append('<input type="hidden" name="is_ncclose_mandatory" id="is_ncclose_mandatory1" value="<?=$is_ncclose_mandatory_value?>">');

        $('form#createFlow').append('<input type="hidden" name="is_hira_checksheet" id="is_hira_checksheet1" value="<?=$is_hira_checksheet_value?>">');
        
        $('form#createFlow').append('<input type="hidden" name="nc_types" id="nc_types" value="<?=$edit_data->nc_types?>">');
        $('form#createFlow').append('<input type="hidden" name="control_number" id="control_number1" value="<?=$control_number;?>">');
        $('[name="control_number"]').attr('value','<?= $control_number;?>');

        $('form#createFlow').append('<input type="hidden" name="fvf_main_type" id="fvf_main_type1" value="<?=$edit_data->fvf_main_type;?>">');
        $('#fvf_main_type').find("option[value=<?=$edit_data->fvf_main_type;?>]").prop("selected", "selected");

        <?php
        if($checksheetTitle != '' && $edit_data->fvf_main_type != ''){?>
            $('#node-'+node_number_main[1]).find('color').removeClass('grayColor');
            $('#node-'+node_number_main[1]).find('color').addClass('greenColor');
          <?php 
        }else{?>
            $('#node-'+node_number_main[1]).find('color').removeClass('greenColor');
            $('#node-'+node_number_main[1]).find('color').addClass('grayColor');
            <?php 
        }
        ?> 
        //console.log('testing '+node_number_main[1]);
        var questionAddHTML = '<a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$edit_data->fvf_main_form_id;?>" class="btn btn-success" title="Add Question" style="margin-top: 15px;" >Add Main Form Questions</a>';
          $('#node-'+node_number_main[1]).find('.model-body').append(questionAddHTML);

        <?php
        //echo '<pre>';
        //print_r($edit_sub_form);
        foreach ($edit_sub_form as $key => $value) {
          $index = $key+1;?>
          $('#sub_form_name_<?=$index?>').attr('value', '<?=$value->fvf_sub_form_name?>');
          $('#control_number_subform<?=$index?>').attr('value', '<?=$value->control_number_subform?>');
          <?php
          
          $user_node_arr = explode('_', $value->user_node);
          $approver_node_arr = explode('_', $value->approver_node);

          $form_name_controlno = $value->fvf_sub_form_name;
          $form_name_controlno .= $value->control_number_subform ? " / ".$value->control_number_subform : "";

          ?>

          var userValue = '<?=$value->assigned_users?>';
          var approverValue = '<?=$value->approver_users?>';

          $('#node-<?=$user_node_arr[0]?>').find('[name="sub_form_name[]"]').val('<?=$value->fvf_sub_form_name?>');
          $('#node-<?=$user_node_arr[0]?>').find('.subForm').text('<?=$form_name_controlno;?>');
          $('#node-<?=$user_node_arr[0]?>').find('.subForm').append('<color class="grayColor"></color>');
          
          $('#node-<?=$user_node_arr[0]?>').find('[name="sub_form_name[]"]').val('<?=$value->fvf_sub_form_name?>');
          $('#node-<?=$user_node_arr[0]?>').find('[name="control_number_subform[]"]').val('<?=$value->control_number_subform?>');

          $('#node-<?=$main_user_node_arr[1]?>').find('.user_model').attr('id', 'model_user_<?=$main_user_node_arr[1]?>');
          $('#node-<?=$main_user_node_arr[1]?>').find('.user_model').attr('data-rel', '<?=$main_user_node_arr[1]?>');

          var defaultSubUserModelView = $('#userModel').find('.modal-body').html();
          $('#model_user_<?=$user_node_arr[1]?>').find('.modal-body').html(defaultSubUserModelView);

          $('#node-<?=$approver_node_arr[1]?>').find('.approver_model').attr('id', 'model_approver_<?=$approver_node_arr[1]?>');
          $('#node-<?=$approver_node_arr[1]?>').find('.approver_model').attr('data-rel', '<?=$approver_node_arr[1]?>');

          var defaultSubApproverModelView = $('#approver_model').find('.modal-body').html();
          $('#model_approver_<?=$approver_node_arr[1]?>').find('.modal-body').html(defaultSubApproverModelView);

          if(userValue){
              var selectedOptions = userValue.split(",");
              for(var i in selectedOptions) {
                  var optionVal = selectedOptions[i];console.log(optionVal);console.log('#model_user_<?=$user_node_arr[1]?>');
                  $('#model_user_<?=$user_node_arr[1]?>').find("select").find("option[value="+optionVal+"]").prop("selected", "selected");
              }

              $('#model_user_<?=$user_node_arr[1]?>').find('[name="user_group[]"]').val("<?=$value->user_group?>");

              $('#node-<?=$user_node_arr[1]?>').find('color').removeClass('grayColor');
              $('#node-<?=$user_node_arr[1]?>').find('color').addClass('greenColor');
          }

          /*if($('#node-<?=$user_node_arr[1]?>').find('color').length > 0){
              $('#node-<?=$user_node_arr[1]?>').find('color').removeClass('grayColor');
              $('#node-<?=$user_node_arr[1]?>').find('color').addClass('greenColor');
          }else{
              $('#node-<?=$user_node_arr[1]?>').find('.usersShow').append('<color class="greenColor"></color>');                
          }*/
          
          if(approverValue){
              var approverSelectedOptions = approverValue.split(",");
              for(var i in approverSelectedOptions) {
                  var approverOptionVal = approverSelectedOptions[i];console.log(approverOptionVal);console.log('#model_approver_<?=$approver_node_arr[1]?>');
                  $('#model_approver_<?=$approver_node_arr[1]?>').find("select").find("option[value="+approverOptionVal+"]").prop("selected", "selected");
              }

              $('#model_approver_<?=$approver_node_arr[1]?>').find('[name="approver_group[]"]').val("<?=$value->approver_group?>");

              $('#node-<?=$approver_node_arr[1]?>').find('color').removeClass('grayColor');
              $('#node-<?=$approver_node_arr[1]?>').find('color').addClass('greenColor');
          }
          

          <?php
          if($value->fvf_sub_form_name != ''){?>
              $('#node-<?=$user_node_arr[0]?>').find('color').removeClass('grayColor');
              $('#node-<?=$user_node_arr[0]?>').find('color').addClass('greenColor');
            <?php 
          }else{?>
              $('#node-<?=$user_node_arr[0]?>').find('color').removeClass('greenColor');
              $('#node-<?=$user_node_arr[0]?>').find('color').addClass('grayColor');
              <?php 
          }
          ?>

          $('form#createFlow').append('<input type="hidden" name="sub_form_name_id_old[<?=$user_node_arr[0]?>]" value="<?=$value->fvf_sub_form_id?>">');
          $('form#createFlow').append('<input type="hidden" name="sub_form_name_old[<?=$user_node_arr[0]?>]" value="<?=$value->fvf_sub_form_name?>">');
          $('form#createFlow').append('<input type="hidden" name="sub_form[<?=$user_node_arr[0]?>][]" value="sub_form">');

          $('form#createFlow').append('<input type="hidden" name="selected_user_id[<?=$user_node_arr[1]?>]" id="selected_user_id_<?=$user_node_arr[1]?>" value="<?=$value->assigned_users?>">');
          $('form#createFlow').append('<input type="hidden" name="user_group[<?=$user_node_arr[1]?>]" id="user_group_<?=$user_node_arr[1]?>" value="<?=$value->user_group?>">');
          $('form#createFlow').append('<input type="hidden" name="node[<?=$user_node_arr[1]?>]" value="users">');
          
          $('form#createFlow').append('<input type="hidden" name="selected_approver_id[<?=$approver_node_arr[1]?>]" id="selected_approver_id_<?=$approver_node_arr[1]?>" value="<?=$value->approver_users?>">');
          $('form#createFlow').append('<input type="hidden" name="approver_group[<?=$approver_node_arr[1]?>]" id="approver_group_<?=$approver_node_arr[1]?>" value="<?=$value->approver_group?>">');
          $('form#createFlow').append('<input type="hidden" name="node[<?=$approver_node_arr[1]?>]" value="approvers">');

          $('form#createFlow').append('<input type="hidden" name="control_number_subform[<?=$user_node_arr[0]?>]" id="control_number_subform[<?=$user_node_arr[0]?>]" value="<?=$value->control_number_subform;?>">');
          $('[name="control_number_subform[<?=$user_node_arr[0]?>]"]').attr('value','<?=$value->control_number_subform;?>');

          //$('form#createFlow').append('<input type="hidden" name="connector[]" value="'+node_number_main[1]+'_<?=$user_node_arr[0]?>">');
          //$('form#createFlow').append('<input type="hidden" name="connector[]" value="<?=$value->user_node?>">');
          //$('form#createFlow').append('<input type="hidden" name="connector[]" value="<?=$value->approver_node?>">');
          
          var questionAddHTML = '<a href="<?=site_url();?>admin/formviaform/sub/field/create/new/<?=$value->fvf_sub_form_id;?>" class="btn btn-success" title="Add Question" style="margin-top: 15px;" >Add Sub Form Questions</a>';
          $('#node-<?=$user_node_arr[0]?>').find('.model-body').append(questionAddHTML);

          <?php
        }
        

        if(isset($node_connectors)): 
          foreach ($node_connectors as $nkey => $nvalue) {
              if($nvalue->nodeName == 'machine'){?>
                    $('form#createFlow').append('<input type="hidden" name="location_id[<?=$nvalue->node2?>]" id="location_id_<?=$nvalue->node2?>" value="<?=$nvalue->typeID?>">');
                    $('form#createFlow').append('<input type="hidden" name="machine_name[<?=$nvalue->node2?>]" id="machine_name_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');

                    $('#node-<?=$nvalue->node2?>').find('.machineShow').text('<?=$nvalue->typeName?>');
                    <?php 
                      if($nvalue->typeName != '' && $nvalue->typeID != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.machineShow').append('<color class="greenColor"></color>');
                        <?php 
                      }else{?>
                          $('#node-<?=$nvalue->node2?>').find('.machineShow').append('<color class="grayColor"></color>');
                      <?php }?>
                    $('#model_machine_<?=$nvalue->node2?>').find('[name="machine_name[]"]').attr('value',"<?=$nvalue->typeName?>");
                    $('#model_machine_<?=$nvalue->node2?>').find("select").find('option[value="<?=$nvalue->typeID?>"]').prop("selected", "selected");
                    <?php
                }
                if($nvalue->nodeName == 'material'){?>
                    $('form#createFlow').append('<input type="hidden" name="material_id[<?=$nvalue->node2?>]" id="material_id_<?=$nvalue->node2?>" value="<?=$nvalue->typeID?>">');
                    $('form#createFlow').append('<input type="hidden" name="material_name[<?=$nvalue->node2?>]" id="material_name_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');

                    $('#node-<?=$nvalue->node2?>').find('.materialShow').text('<?=$nvalue->typeName?>');
                        <?php 
                          if($nvalue->typeName != '' && $nvalue->typeID != ''){?>
                              $('#node-<?=$nvalue->node2?>').find('.materialShow').append('<color class="greenColor"></color>');
                            <?php 
                          }else{?>
                              $('#node-<?=$nvalue->node2?>').find('.materialShow').append('<color class="grayColor"></color>');
                          <?php }?>
                    $('#model_material_<?=$nvalue->node2?>').find('[name="material_name[]"]').attr('value',"<?=$nvalue->typeName?>");
                    $('#model_material_<?=$nvalue->node2?>').find("select").find('option[value="<?=$nvalue->typeID?>"]').prop("selected", "selected");
                    <?php
                }
                if($nvalue->nodeName == 'method'){?>
                  $('form#createFlow').append('<input type="hidden" name="method[<?=$nvalue->node2?>]" id="method_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                      <?php 
                      if($nvalue->typeName != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.methodShow').text('<?=$nvalue->typeName?>');
                          $('#node-<?=$nvalue->node2?>').find('.methodShow').append('<color class="greenColor"></color>');
                        <?php 
                      }?>
                  $('#model_method_<?=$nvalue->node2?>').find('[name="method[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'notify'){?>
                  $('form#createFlow').append('<input type="hidden" name="notify[<?=$nvalue->node2?>]" id="notify_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                      <?php 
                        if($nvalue->typeName != ''){?>
                            $('#node-<?=$nvalue->node2?>').find('.notifyShow').text('<?=$nvalue->typeName?>');
                            $('#node-<?=$nvalue->node2?>').find('.notifyShow').append('<color class="greenColor"></color>');
                          <?php 
                        }?>
                  $('#model_notify_<?=$nvalue->node2?>').find('[name="notify[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'alarm'){?>
                  $('form#createFlow').append('<input type="hidden" name="alarm[<?=$nvalue->node2?>]" id="alarm_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                        <?php 
                        if($nvalue->typeName != ''){?>
                            $('#node-<?=$nvalue->node2?>').find('.alarmShow').text('<?=$nvalue->typeName?>');
                            $('#node-<?=$nvalue->node2?>').find('.alarmShow').append('<color class="greenColor"></color>');
                          <?php 
                        }?>
                  $('#model_alarm_<?=$nvalue->node2?>').find('[name="alarm[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'bulk_uplod'){?>
                  $('form#createFlow').append('<input type="hidden" name="bulk_upload[<?=$nvalue->node2?>]" id="bulk_upload_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                      <?php 
                      if($nvalue->typeName != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.bulkShow').text('<?=$nvalue->typeName?>');
                          $('#node-<?=$nvalue->node2?>').find('.bulkShow').append('<color class="greenColor"></color>');
                        <?php 
                      }?>
                  $('#model_bulk_<?=$nvalue->node2?>').find('[name="bulk_upload[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'sap'){?>
                  $('form#createFlow').append('<input type="hidden" name="sap[<?=$nvalue->node2?>]" id="sap_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                      <?php 
                      if($nvalue->typeName != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.sapShow').text('<?=$nvalue->typeName?>');
                          $('#node-<?=$nvalue->node2?>').find('.sapShow').append('<color class="greenColor"></color>');
                        <?php 
                      }?>
                  $('#model_sap_<?=$nvalue->node2?>').find('[name="sap[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'bot'){?>
                  $('form#createFlow').append('<input type="hidden" name="bot[<?=$nvalue->node2?>]" id="bot_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                      <?php 
                      if($nvalue->typeName != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.botShow').text('<?=$nvalue->typeName?>');
                          $('#node-<?=$nvalue->node2?>').find('.botShow').append('<color class="greenColor"></color>');
                        <?php 
                      }?>
                  $('#model_bot_<?=$nvalue->node2?>').find('[name="bot[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'schedule'){?>
                  $('form#createFlow').append('<input type="hidden" name="schedule[<?=$nvalue->node2?>]" id="schedule_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    <?php 
                    if($nvalue->typeName != ''){?>
                        $('#node-<?=$nvalue->node2?>').find('.scheduleShow').text('<?=$nvalue->typeName?>');
                        $('#node-<?=$nvalue->node2?>').find('.scheduleShow').append('<color class="greenColor"></color>');
                      <?php 
                    }?>
                  $('#model_schedule_<?=$nvalue->node2?>').find('[name="schedule[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'non-conformity'){?>
                  $('form#createFlow').append('<input type="hidden" name="process_terminate[<?=$nvalue->node2?>]" id="process_terminate_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    <?php 
                    if($nvalue->typeName != ''){?>
                        $('#node-<?=$nvalue->node2?>').find('.terminateShow').text('<?=$nvalue->typeName?>');
                        $('#node-<?=$nvalue->node2?>').find('.terminateShow').append('<color class="greenColor"></color>');
                      <?php 
                    }?>
                  $('#model_terminate_<?=$nvalue->node2?>').find('[name="process_terminate[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'withdraw'){?>
                    $('form#createFlow').append('<input type="hidden" name="process_cateorisation[<?=$nvalue->node2?>]" id="process_cateorisation_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    <?php 
                    if($nvalue->typeName != ''){?>
                        $('#node-<?=$nvalue->node2?>').find('.categorisationShow').text('<?=$nvalue->typeName?>');
                        $('#node-<?=$nvalue->node2?>').find('.categorisationShow').append('<color class="greenColor"></color>');
                      <?php 
                    }?>
                    $('#model_categorisation_<?=$nvalue->node2?>').find('[name="process_cateorisation[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'deviation'){?>
                    $('#node-<?=$nvalue->node2?>').attr('deviation_id','<?=$nvalue->fvf_node_connector_id?>');
                    <?php
                    if($nvalue->next_connector_id){?>
                        $('#node-<?=$nvalue->node2?>').attr('next_connector_id','<?=$nvalue->next_connector_id?>');
                      <?php
                    }
                }

                if($nvalue->nodeName == 'monitorUsers'){
                  if($edit_data->fvf_monitor_users){?>
                    var mainMonitorValue = '<?=$edit_data->fvf_monitor_users?>';
                    if(mainMonitorValue){
                      var mainMonitorSelectedOptions = mainMonitorValue.split(",");
                      for(var i in mainMonitorSelectedOptions) {
                          var mainMonitorOptionVal = mainMonitorSelectedOptions[i];
                          $('#model_monitor_<?=$nvalue->node2?>').find("select").find("option[value="+mainMonitorOptionVal+"]").prop("selected", "selected");
                      }

                      var modelNode = $("#model_monitor_<?=$nvalue->node2?>").parents('.drawflow-node').attr('id');
                      var modelCnt = modelNode.split('-');

                      $('form#createFlow').append('<input type="hidden" name="selected_monitor_id['+modelCnt[1]+']" id="selected_monitor_id_'+modelCnt[1]+'" value="<?=$edit_data->fvf_monitor_users?>">');
                      $('form#createFlow').append('<input type="hidden" name="node['+modelCnt[1]+']" value="monitorUsers">');
                      //$('form#createFlow').append('<input type="hidden" name="connector[]" value="<?=$main_user_node_arr[0]?>_'+modelCnt[1]+'">');

                      $("#node-"+modelCnt[1]).find(".monitor_model").attr("id","model_monitor_"+modelCnt[1]);
                      $("#node-"+modelCnt[1]).find(".monitor_model").attr("data-rel",modelCnt[1]);

                    } <?php 
                  }
                }
            ?>
              $('form#createFlow').append('<input type="hidden" name="connector[]" value="<?=$nvalue->node1.'_'.$nvalue->node2?>">');
              $('form#createFlow').append('<input type="hidden" name="node[<?=$nvalue->node2?>]" value="<?=$nvalue->nodeName?>">');
             <?php
          }
        endif;?>


    <?php endif;?>


  });
</script>