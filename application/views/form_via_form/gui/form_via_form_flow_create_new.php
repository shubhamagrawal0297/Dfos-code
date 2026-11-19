<?php $this->load->view("layout/header_flow"); ?>

<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>

<!-- <link href='<?=site_url();?>assets/flowy-master/demo/styles.css' rel='stylesheet' type='text/css'>
<link href='<?=site_url();?>assets/flowy-master/demo/flowy.min.css' rel='stylesheet' type='text/css'> -->
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

<script src="<?=site_url();?>assets/js/drawflow.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/gui-flow/all.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/drawflow.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/beautiful.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/flowy_screen_ui.css?v=20261119c" />
<script src="<?=site_url();?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script>
<script src="<?=site_url();?>assets/externaljscss/gui-flow/micromodal.min.js"></script>

<style type="text/css">
    /* @mitesh@25052026#FlowyChanges */
    .swal-connection-options-popup.swal2-popup {
        width: 680px;
        max-width: 95%;
    }
    .swal-connection-options-text {
        text-align: left;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 4px;
    }
    .swal-connection-options {
        display: flex;
        flex-direction: row;
        align-items: stretch;
        gap: 10px;
        width: 100%;
        margin-top: 16px;
    }
    .swal-connection-options .sf-opt-btn {
        flex: 1 1 0;
        min-width: 0;
        margin: 0 !important;
        padding: 11px 8px !important;
        font-size: 13px !important;
        font-weight: 600;
        line-height: 1.35;
        white-space: normal;
        word-break: break-word;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        box-sizing: border-box;
        box-shadow: none;
    }
    .swal-connection-options .sf-opt-btn-insert {
        background-color: #3085d6;
        color: #fff;
    }
    .swal-connection-options .sf-opt-btn-insert:hover {
        background-color: #2874bd;
    }
    .swal-connection-options .sf-opt-btn-remove {
        background-color: #d33;
        color: #fff;
    }
    .swal-connection-options .sf-opt-btn-remove:hover {
        background-color: #bd2c2c;
    }
    .swal-connection-options .sf-opt-btn-cancel {
        background-color: #6c757d;
        color: #fff;
    }
    .swal-connection-options .sf-opt-btn-cancel:hover {
        background-color: #5a6268;
    }
    .flowy-alert-popup.swal2-popup {
        width: 420px;
        max-width: 92%;
        padding: 28px 28px 22px;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
    }
    .flowy-alert-popup .swal2-header {
        display: none;
    }
    .flowy-alert-popup .swal2-content {
        margin: 0;
        padding: 0;
    }
    .flowy-alert-popup .swal2-actions {
        margin: 22px 0 0;
        gap: 12px;
    }
    .flowy-alert {
        text-align: center;
    }
    .flowy-alert__icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 14px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff4d6;
        color: #d89b12;
        font-size: 30px;
        line-height: 1;
    }
    .flowy-alert__badge {
        display: inline-block;
        margin-bottom: 12px;
        padding: 4px 12px;
        border-radius: 999px;
        background: #fff6dd;
        color: #c48a12;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .flowy-alert__title {
        margin: 0 0 8px;
        color: #1f2937;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.35;
    }
    .flowy-alert__text {
        margin: 0;
        color: #8b95a7;
        font-size: 14px;
        line-height: 1.5;
    }
    .flowy-alert-btn {
        min-width: 120px;
        margin: 0;
        padding: 10px 22px;
        border: none;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .flowy-alert-btn--ok {
        background: #3b82f6 !important;
        color: #fff !important;
        border-radius: 999px !important;
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.28) !important;
    }
    .flowy-alert-btn--danger {
        background: #f35b5b !important;
        color: #fff !important;
        border-radius: 999px !important;
        box-shadow: 0 8px 16px rgba(243, 91, 91, 0.28) !important;
    }
    .flowy-alert-btn--cancel {
        background: #f3f4f6 !important;
        color: #6b7280 !important;
        border-radius: 999px !important;
        box-shadow: none !important;
    }
    /* end@mitesh@25052026#FlowyChanges */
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

    .checksheetShow, .usersShow, .approversShow, .subForm, .MonitorUserPopup, .machineShow, .materialShow, .methodShow, .terminateShow, .categorisationShow, .scheduleShow, .sapShow, .alarmShow, .bulkShow, .botShow, .notifyShow, .secondaryForm, .informationForm, .scheduleShowText, .seqApprovalShow{
        cursor: pointer;
        white-space: nowrap;
        text-overflow: ellipsis;
        display: -webkit-inline-box;
/*        width: 135px;*/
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
    .checksheet_model, .secondary_form_model {
        z-index: 1000;
    }
    .checksheet_model, .information_form_model {
        z-index: 1000;
    }
    .form-control {
        display: block;
        width: 100% !important;
        /* height: calc(1.5em + .75rem + 2px); */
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
    /* @kiran@06082026 - Red status dot for invalid / incomplete bot node */
    color.redColor {
        background-color: #d33;
        width: 10px;
        height: 10px;
        border-radius: 15px;
        display: inline-block;
        position: absolute;
        left: 185px;
        top: 4px;
    }
    color.grayColor,
    color.greenColor,
    color.redColor {
        z-index: 2;
        cursor: help;
    }
    /* @kiran@06082026 - Reddish shadow only for invalid bot (red dot) */
    .drawflow-node.bot.bot-url-invalid {
        border: none !important;
        box-shadow: 0 0 10px 3px rgba(211, 51, 51, 0.55), 0 0 4px 1px rgba(211, 51, 51, 0.35);
    }
    .bot-url-stored-info {
        display: block;
        color: #a94442;
        background: #f8d7da;
        border: 1px solid #f5c6cb;
        border-radius: 4px;
        padding: 8px 10px;
        margin-top: 6px;
        font-size: 12px;
        word-break: break-all;
        white-space: pre-wrap;
    }
    .drawflow-node.action img{ cursor: pointer; }
    img { cursor: pointer; }

    .seq_approval_btn{
        width: 32px;
        height: 32px;
        margin-top: 31px;
        border: 0;
        background-repeat: no-repeat;
    }

    .seq_add_button{
        background-image: url('<?=site_url()?>assets/flowy-master/demo/assets/add_button.svg');
    }
    .seq_remove_button{
        background-image: url('<?=site_url()?>assets/flowy-master/demo/assets/remove_button.svg');
    }
    .common_error_msg{
        color:red;font-size:14px;font-weight: 400;
    }
    .seq_approval_btn:focus{
        outline:none !important;
    }
    .drawflow_content_node{
        z-index: 9;
    }
    .gray-bg{
        background: #dfdfdf !important;
    }

    /* @mitesh@26082025#FlowyUserNodeFilter */
    li[aria-disabled=true] {
        display: none !important; /* Hide disabled options */
    }

    /* Make the selected option text fully visible @mitesh@03092025*/
	.select2-container .select2-selection--multiple .select2-selection__rendered {
		display: flex !important;
		flex-wrap: wrap !important;     /* allows wrapping to new lines */
		max-height: none !important;    /* remove height restriction */
		overflow: visible !important;   /* prevent cutting off */
		white-space: normal !important; /* allow wrapping text */
	}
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
  .main_form .drawflow-delete { display: none!important; }

  /* @kiran@05022026 - hide delete or remove node from flolwy */
  /*.secondary_form .drawflow-delete { display: none!important; }
  .deviation .drawflow-delete { display: none!important; }
  .users .drawflow-delete { display: none!important; }
  .schedule .drawflow-delete { display: none!important; }
  .information_form .drawflow-delete { display: none!important; }
  .drawflow-delete { display: none !important; }*/
  /* end */

  .select2-results__group
{
  cursor:pointer !important;
}

.fm_select_all_user{margin-top:-29px;margin-left: 57px;}
.checked_user{position: absolute;
    transform: scale(1.2, 1.2);
    margin-top: 0px;}

/* @maulik@25102024 ## password masking */
.input-group-addon a, a:hover{color:#565252;}
.input-group .input-group-addon{background-color: #d5d6d9;}
/* end */

.col-right { position: relative; }
.flow-canvas-flash {
    position: absolute;
    top: 16px;
    left: 0;
    right: 0;
    z-index: 20;
    display: flex;
    justify-content: center;
    pointer-events: none;
}
.flow-canvas-flash .sf-flash-banner {
    width: auto;
    max-width: 480px;
    margin: 0;
    pointer-events: auto;
}
</style>

    <?php
        $flowy_ui = site_url().'assets/flowy-master/demo/assets/flowy-ui/';
        $flowyTitle = (!empty($edit_data) && !empty($edit_data->fvf_main_form_name)) ? $edit_data->fvf_main_form_name : 'New Workflow';
        $flowyStatus = !empty($edit_data) ? 'Saved' : 'Draft';
    ?>
    <div class="wrapper flowy-screen-new">
        <div class="flowy-toolbar">
            <?php
                // Get the screen parameter to determine the back URL
                $screen = isset($_GET['screen']) ? $_GET['screen'] : '';
                $backURL = site_url() . "admin/formviaform/gui/flow?fvfflowview=1";
                
                // Check the value of $screen and generate the appropriate back button
                if ($screen == "section_list") {
                    $backURL = site_url() . "admin/formviaform/main/field/sections/" . $fvf_main_form_id;
                } elseif ($screen == "workflow_list") {
                    $backURL = site_url() . "admin/formviaform/gui/flow?fvfflowview=1";
                } else if ($screen == "schedule_list") {
                    $backURL = site_url('admin/formviaform/gui/flow');
                    // $backURL = site_url() . "admin/formviaform/schedule/list/" . $fvf_main_form_id;
                }
            ?>
            <div class="flowy-toolbar__left">
                <a href="<?= $backURL; ?>" id="flowBuilderBack" class="btn flowy-btn-back" title="Back" aria-label="Back">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <form id="createFlow" action="<?= site_url()?>admin/form_via_form/FormViaFormGuiController/formViaFormMainStoreNew" method="post" />

                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="csrf_time" value="<?= $csrfTime; ?>" />
                  
                    <input type="hidden" name="workflow_thumb" id="workflow_thumb" value="">
                    <input type="hidden" name="flowdata" id="flowdata" value="">

                    <!-- @kiran@19-4-23 form shifting from other module issue  -->
                    <input type="hidden" name="module_id" id="module_id" value="<?=$module_id;?>">
                    <!-- @maulik@02092024 - ##userpersona-  add backurl so that if i open flowy from workflow listing then backurl is workflow listing page and if i open flowy page form section listing then backurl is section listing page -->
                    <input type="hidden" name="backScreen" value="<?=htmlspecialchars((string) $screen, ENT_QUOTES, 'UTF-8');?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?=!empty($edit_data) ? $fvf_main_form_id : '';?>">
                    <button type="submit" class="btn-export btn btn-primary">Commit</button>
                </form>
                <?php if(!$edit_data):?>
                    <a href="" class="btn btn-default" id="removeblockid">Reset</a>
                <?php endif;?>
            </div>
            <div class="flowy-toolbar-title">
                <h1 title="<?=htmlspecialchars($flowyTitle, ENT_QUOTES, 'UTF-8');?>"><?=htmlspecialchars($flowyTitle, ENT_QUOTES, 'UTF-8');?></h1>
                <span class="flowy-status-badge"><?=$flowyStatus;?></span>
            </div>
            <div class="flowy-toolbar__right"></div>
        </div>
        <div class="flowy-workspace">
        <div class="col" style="padding: 0;">
          <div class="TabDiv">
              <ul>
                <li class="clickmeTab TabActive"><a href="javascript:void(0);" class="TabName" data-tag="one">
                    <span>Activity</span>
                  </a>
                </li>
                <li class="clickmeTab"><a href="javascript:void(0);" class="TabName" data-tag="two">
                    <span>4M</span>
                  </a>
                </li>
                <li class="clickmeTab"><a href="javascript:void(0);" class="TabName" data-tag="three">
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
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>dice.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>DICE</span><small>Data capture and entry</small></div>
                </div>
            </div>
            <div class="drag-drawflow secondary_form" draggable="true" ondragstart="drag(event)" data-node="secondary_form">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>secondary-form.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Secondary Form</span><small>Additional form step</small></div>
                </div>
            </div>
            <!-- //@kiran@23052024#informationForm -->
            <div class="drag-drawflow" draggable="true" ondragstart="drag(event)" data-node="information_form">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>information.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Information</span><small>Display information</small></div>
                </div>
            </div>
            <!-- End -->
            <div class="drag-drawflow sub_form" draggable="false" ondragstart="drag(event)" data-node="sub_form">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>sub-form.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Sub Form</span><small>Nested form section</small></div>
                </div>
            </div>
            <div class="drag-drawflow action" draggable="true" ondragstart="drag(event)" data-node="action">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>action.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Action</span><small>User or system action</small></div>
                </div>
            </div>
            <div class="drag-drawflow schedule" draggable="true" ondragstart="drag(event)" data-node="schedule">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>schedule.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Schedule</span><small>Time-based activity</small></div>
                </div>
            </div>
            <div class="drag-drawflow" draggable="true" ondragstart="drag(event)" data-node="non-conformity">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>terminate.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Process Terminate</span><small>End the process</small></div>
                </div>
            </div>
            <div class="drag-drawflow" draggable="true" ondragstart="drag(event)" data-node="withdraw">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>categorisation.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Process Categorisation</span><small>Categorise the process</small></div>
                </div>
            </div>
            <div class="drag-drawflow" draggable="true" ondragstart="drag(event)" data-node="deviation">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>if-block.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>If Block</span><small>Conditional branching</small></div>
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
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>users.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Users</span><small>Assign users</small></div>
                </div>
            </div>
            <div class="drag-drawflow approvers" draggable="true" ondragstart="drag(event)" data-node="approvers">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>approvers.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Approvers</span><small>Approval step</small></div>
                </div>
            </div>
            <div class="drag-drawflow monitorUsers" draggable="true" ondragstart="drag(event)" data-node="monitorUsers">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>monitor.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Monitor Users</span><small>Monitor activity</small></div>
                </div>
            </div>
            <!-- <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="man">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/users.png" width="35px"><span> Man</span>
                </div>
            </div> -->
            <div class="drag-drawflow machine" draggable="true" ondragstart="drag(event)" data-node="machine">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>machine.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Machine</span><small>Machine resource</small></div>
                </div>
            </div>
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="material">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>material.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Material</span><small>Material resource</small></div>
                </div>
            </div>
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="method">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>method.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Method</span><small>Method resource</small></div>
                </div>
            </div>
            <?php
            if(true)
            {
            ?>
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="squentialApprover">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>seq-approver.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Sequential Approver</span><small>Sequential approval</small></div>
                </div>
            </div>
            <?php
            }
            ?>
            <!-- <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="tool">
                <div class="title-box">
                    <img src="<?=site_url();?>assets/flowy-master/demo/assets/Tool.png" width="35px"><span> Tool</span>
                </div>
            </div> -->
          </div>
          <div class="ListIcons hideTab" id="three" style="padding-left: 10px;padding-right: 10px;">
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="notify">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>notify.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Notification</span><small>Send notification</small></div>
                </div>
            </div>
            <div class="drag-drawflow dntfy" draggable="true" ondragstart="drag(event)" data-node="delayNotify">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>delay-notify.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Delay Notification</span><small>Delayed notification</small></div>
                </div>
            </div>
            <div class="drag-drawflow bulk_uplod" draggable="true" ondragstart="drag(event)" data-node="bulk_uplod">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>bulk.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Bulk Upload</span><small>Bulk data upload</small></div>
                </div>
            </div>
                       
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="sap">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>sap.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>SAP</span><small>SAP integration</small></div>
                </div>
            </div>
            <div class="drag-drawflow sap" draggable="true" ondragstart="drag(event)" data-node="bot">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>bot.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>Bot</span><small>Automation bot</small></div>
                </div>
            </div>
            <div class="drag-drawflow alarm" draggable="true" ondragstart="drag(event)" data-node="alarm">
                <div class="title-box flowy-lib-card">
                    <div class="flowy-lib-icon"><img src="<?=$flowy_ui?>alarm.svg" width="35px" alt=""></div>
                    <div class="flowy-lib-text"><span>IOT alarms</span><small>IoT alarm trigger</small></div>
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
            <div class="flow-canvas-flash">
                <?php $this->load->view("layout/flash_messages"); ?>
            </div>
            <div class="flowy-zoom-bar">
                <button type="button" title="Zoom out" onclick="editor.zoom_out(); if(window.flowyUpdateZoomLabel){flowyUpdateZoomLabel();}">−</button>
                <span class="flowy-zoom-value" id="flowy-zoom-value">100%</span>
                <button type="button" title="Zoom in" onclick="editor.zoom_in(); if(window.flowyUpdateZoomLabel){flowyUpdateZoomLabel();}">+</button>
                <button type="button" class="flowy-zoom-text-btn" title="Reset zoom" onclick="editor.zoom_reset(); if(window.flowyUpdateZoomLabel){flowyUpdateZoomLabel();}">Reset Zoom</button>
                <button type="button" id="flowy-fullscreen-btn" title="Full Screen" aria-label="Full Screen">
                    <svg class="flowy-fs-enter" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 3H5a2 2 0 0 0-2 2v3"></path>
                        <path d="M21 8V5a2 2 0 0 0-2-2h-3"></path>
                        <path d="M3 16v3a2 2 0 0 0 2 2h3"></path>
                        <path d="M16 21h3a2 2 0 0 0 2-2v-3"></path>
                    </svg>
                    <svg class="flowy-fs-exit" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 3v3a2 2 0 0 1-2 2H3"></path>
                        <path d="M21 8h-3a2 2 0 0 1-2-2V3"></path>
                        <path d="M3 16h3a2 2 0 0 1 2 2v3"></path>
                        <path d="M16 21v-3a2 2 0 0 1 2-2h3"></path>
                    </svg>
                </button>
            </div>
            <div id="drawflow" ondrop="drop(event)" ondragover="allowDrop(event)">
            </div>
            <div class="flowy-legend">
                <span><i class="lg-user"></i> User Task</span>
                <span><i class="lg-form"></i> Form</span>
                <span><i class="lg-info"></i> Information</span>
                <span><i class="lg-action"></i> Action</span>
                <span><i class="lg-if"></i> If Block</span>
                <span><i class="lg-line"></i> Connector</span>
            </div>
        </div>
        <aside id="flowy-right-panel" aria-hidden="true">
            <div class="flowy-panel-head">
                <div>
                    <p class="flowy-panel-kicker">Selected Node</p>
                    <h2 class="flowy-panel-title" id="flowy-panel-title-text">Selected Node</h2>
                </div>
                <button type="button" class="flowy-panel-close" id="flowy-right-panel-close" title="Close">&times;</button>
            </div>
            <div id="flowy-right-panel-body"></div>
        </aside>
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
            <div class="modal-content" style="width: 862px !important;margin-left: 28%;margin-top: 7%;">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="row">
                        <div class="form-group m-form__group col-md-3">
                            <label>User Group</label>
                                <input type="text" style="display:none"> <!-- @maulik@18092024 ##disableautofill -->
                                <input type="password" style="display:none"> <!-- @maulik@18092024 ##disableautofill -->
                            <input type="text" name="user_group[]" id="user_group" value="" class="form-control" />
                        </div>
                        <!-- //start@mitesh@26082025#FlowyUserNodeFilter -->
                        <div class="form-group m-form__group col-md-3">
                            <label>Designation</label>
                            <select name="user_designation[]" id="user_designation" class="form-control" multiple style="width: 100%;">
                                <?php
                                foreach ($user_designation as $key => $value) 
                                {
                                ?>
                                <option value="<?=$value->user_designation;?>"><?=$value->user_designation;?></option>
                                <?php 
                                } 
                                ?>
                            </select>
                        </div>
                        <div class="form-group m-form__group col-md-3">
                            <label>Department</label>
                            <select name="user_department[]" id="user_department" class="form-control" multiple style="width: 100%;">
                                <?php
                                foreach ($user_department as $key => $value) 
                                {
                                ?>
                                <option value="<?=$value->department;?>"><?=$value->department;?></option>
                                <?php 
                                } 
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group m-form__group col-md-3">
                            <button type="button" class="btn btn-primary filter_user" style="margin-top:16%" title="Search" aria-label="Search">Apply Filter</button>
                        </div>
                        
                        <div class="form-group m-form__group col-md-12">
                            <span><b>Note:</b> The designation and department are only used to filter the user list. They won’t stay selected after you commit.</span>
                        </div>
                        <!-- //end@mitesh@26082025#FlowyUserNodeFilter -->
                        
                    </div>
                    <span>
                        <p id="usercodename" style="color:red;display:none;">Please enter user group name</p>
                    </span>
                    <!-- @pravesh@13062024 - Select all functionality  -->
                    <div class="form-group m-form__group">
                        <div class="" style="margin-top:1%;"><input type="checkbox" class="checked_user"><span style="position: absolute;margin-top:-4px;margin-left: 16px;">Select All User</span></div>

                        <select class="form-control all_checked_user" id="selected_user_id" name="selected_user_id[]" multiple multiselect-select-all="true" data-value="" style="width: 100%;" >
                            
                            <?php
                                foreach ($user_list as $key => $value) {
                                    if (trim((string) $value->name) === '' || trim((string) $value->user_id) === '') {
                                        continue;
                                    }
                                    if(!empty($edit_data) && $edit_data->selected_user_id && in_array($value->user_id, explode(',', $edit_data->selected_user_id))) {
                                        $selected = "selected";
                                    }else{
                                        $selected = "";
                                    }
                            ?>
                            <option 
                            value="<?=$value->user_id;?>" 
                            data-designation="<?=$value->user_designation?>" 
                            data-department="<?=$value->department?>" 
                            <?=$selected;?>
                            ><?=$value->name;?>
                        </option>
                            <?php } ?>
                           
                        </select>
                    </div>
                    <p class="user_select_error" style="color:red;display:none;">Please select user</p>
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
                                if($value->user_type == 'Approver'){
                                if(!empty($edit_data) && $edit_data->checksheet_approvers && in_array($value->user_id, explode(',', $edit_data->checksheet_approvers))) {
                                    $selected = "selected";
                                }else{
                                    $selected = "";
                                }
                        ?>
                        <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                        <?php 
                            } }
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
                    <input type="text" style="display:none"><!-- @maulik@18092024 ##disableautofill-->
                    <input type="password" style="display:none"><!-- @maulik@18092024 ##disableautofill-->
                    <input type="text" name="main_form_name[]" id="main_form_name_1" value="" class="form-control" data-value=""/> 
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
                    <label>Control Number</label>
                    <input type="text" style="display:none"><!-- @maulik@18092024 ##disableautofill-->
                    <input type="password" style="display:none"><!-- @maulik@18092024 ##disableautofill-->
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

                <input type="button" name="btn" value="Save" class="btn btn-primary addChecksheet" style="margin-top: 15px;" />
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
        <div id="secondary_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="model-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                        <label>Form Name</label>
                        <input type="text" name="secondary_form_name[]" id="secondary_form_name" value="" class="form-control" data-value="" />
                    </div>
                    <span>
                        <p id="datacodenw" style="color:red;display:none;">Please enter form name</p>
                    </span>
                    <input type="button" name="btn" value="Save" class="btn btn-primary addSecondaryForm" style="margin-top: 15px;" />
                </div>
            </div>
        </div>
        
        <!-- //@kiran@23052024#informationForm -->
        <div id="information_model" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="model-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group">
                        <label>Information Form Name</label>
                        <input type="text" name="information_form_name[]" id="information_form_name" value="" class="form-control" data-value="" />
                    </div>
                    <span>
                        <p id="datacodenw" style="color:red;display:none;">Please enter form name</p>
                    </span>
                    <input type="button" name="btn" value="Add" class="btn btn-primary addInformationForm" style="margin-top: 15px;" />
                </div>
            </div>
        </div>
        <!-- end -->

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
                    <a href="<?=site_url('admin/sap/list')?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="margin-top: 15px;">SAP List</a>
                </div>
            </div>
        </div>

        <div class="modal" id="bot_model">
            <div class="modal-content" style="margin:2% auto;width: 900px !important;">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <!-- @kiran@01072024#botApiImplementation -->
                    <div class="col-md-12 row">
                        <span class="col-md-12 botvalidate" style="color:red"></span>
                        <div class="col-md-12 form-group m-form__group">
                            <label>Enter BOT Name<span style="color:red">*</span></label>
                            <input type="text" name="bot[]" id="bot" value="" class="form-control" />
                            <span class="error"></span>
                        </div>
                        <div class="col-md-12 form-group m-form__group">
                            <label>Enter BOT URL <span style="color:red">*</span></label>
                            <!-- @kiran@06082026 - textarea for long bot URLs -->
                            <textarea name="bot_url[]" id="boturl" class="form-control bot-url-input" rows="3"></textarea>
                            <span class="error"></span>
                        </div>
                        <div class="col-md-6 form-group m-form__group">
                            <label>BOT Conf</label>
                            <!-- @kiran@07082026 - textarea same as BOT Note -->
                            <textarea name="bot_conf[]" id="botconf" class="form-control" rows="3" cols="50"></textarea>
                        </div>
                        <div class="col-md-6 form-group m-form__group">
                            <label>BOT Note</label>
                            <!-- <input type="text" name="bot_note[]" id="botnote" value="" class="form-control" /> -->
                            <textarea name="bot_note[]" id="botnote" class="form-control" rows="3" cols="50"></textarea>
                        </div>
                        <!-- @maulik@31012025 ## bot_credentials ## remove bot username and password field -->
                        <!-- <div class="col-md-6 form-group m-form__group">
                            <label>BOT API Username</label>
                            <input type="text" name="bot_user[]" id="botuser" value="" class="form-control" />
                        </div> -->
                        <!-- <div class="col-md-6 form-group m-form__group">
                            <label>BOT API Password</label>
                            @maulik@25102024 ## password masking
                            <div id="show_hide_password">
                                <div class="relative w-full mx-auto mt-[20px] md:mt-[40px]" style="display:flex;">
                                    <input type="password" name="bot_pass[]" id="botpass" value="" class="form-control" />
                                    <img
                                        src="<?= site_url(); ?>assets/login/media/show_password.svg"
                                        alt="Show Password Icon"
                                        id="togglePassword"
                                        class="absolute top-1/2 transform -translate-y-1/2 right-[10px] lg:right-[10px] xl:right-[20px] cursor-pointer w-[25px] h-[20px] md:w-[25px] md:h-[25px]"
                                        style="height:25px;position:relative;left:5px;"
                                        />
						        </div>
                            </div>
                            end
                        </div> -->
                        <div class="col-md-6">
                            <input type="button" name="btn" value="Add Bot" class="btn btn-primary addBot" style="margin-top: 15px;" />
                            <!-- //@kiran@13012026#viewbotbuttonflowy -->
                            <a type="button" name="btn" value="Add Bot" class="btn btn-dark view-bot-button" style="margin-top: 15px;"  href="<?= site_url('admin/bot_external_api?redirect=' . urlencode(uri_string() . '?' . $_SERVER['QUERY_STRING'])) ?>" target="_blank" rel="noopener noreferrer">View Bot</a>
                            <!-- end@kiran -->
                        </div>
                    </div>
                    <!-- End@kiran@01072024#botApiImplementation -->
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
                        <span><p id="codedata" style="color:red;display:none;">Please fill out this field.</p></span>
                    </div>
                    <div class="form-group m-form__group">
                        <label class="form-label">Assigned Users</label>
                        <select class="form-control m-select2" id="notify_user_list" name="notify_user_list[]" multiple style="width: 100%;" >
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
                    
                    <div class="form-group m-form__group notifyQuestionList">
                        <!-- <label class="form-label">Question</label>
                        <select class="form-control m-select2" id="notify_question_list" name="notify_question_list[]" multiple style="width: 100%;" >
                            <option value="">---Select Question---</option>
                        </select> -->
                    </div>
                    
                    <input type="button" name="btn" value="Add" class="btn btn-primary addNotify" style="margin-top: 15px;" />
                </div>
            </div>
        </div>
        <div class="modal" id="dNotifyModel">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-body" style="padding: 0px !important;">
                    <div class="form-group m-form__group delayTiming">
                        <label>Delay Timing (Hour)</label>
                        <input type="number" name="delayTiming[]" id="delayTiming" value="" class="form-control" />
                    </div>
                    <div class="form-group m-form__group">
                        <label class="form-label">Delay Notify Users</label>
                        <select class="form-control m-select2" id="dnotify_user_list" name="dnotify_user_list[]" multiple style="width: 100%;" >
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
                        <label>Delay Notify Message</label>
                        <input type="text" name="dnotify[]" id="dnotify" value="" class="form-control" />
                    </div>

                    <div class="form-group m-form__group delayFrequency">
                        <label>Delay Frequency (Hour)</label>
                        <input type="number" name="delayFrequency[]" id="delayFrequency" value="" class="form-control" />
                    </div>
                    
                    <!-- <div class="form-group m-form__group dnotifyQuestionList">
                        
                    </div> -->
                    
                    <span><p id="codedata" style="color:red;display:none;">Please fill out this field.</p></span>
                    <input type="button" name="btn" value="Add" class="btn btn-primary addDelayNotify" style="margin-top: 15px;" />
                </div>
            </div>
        </div>
        <div class="modal" id="squentialApproverModel">
            <div class="modal-content">
                <div class="modal-header" style="padding:0px 0px 15px 0px">
                    <h5 class="modal-title">Sequential Approver</h5>
                    <span class="close" style="padding:25px">&times;</span>
                </div>
                <!-- <hr/> -->
                <div class="model-body" style="padding-top: 12px !important;">
                    <div class="seq_approver_modal_body">
                        <!-- Row HTML It will bind from JS function : bindSeqAddData(NODE_ID)-->
                    </div>
                    <input type="button" name="btn" value="Submit" class="btn btn-primary addSeqApprover" style="margin-top: 15px;" />
                </div>
            </div>
        </div>
        
        <!-- if__block if block title modal -->
        <div class="modal" id="ifbModel" style="z-index: 9999;">
            <div class="modal-content">
                <div class="modal-header" style="padding:0px 0px 15px 0px">
                    <h5 class="modal-title">If Block Name</h5>
                    <span class="close" style="padding:25px">&times;</span>
                </div>
                <!-- <hr/> -->
                <div class="model-body" style="padding-top: 12px !important;">
                    <div class="ifb_modal_body">
                        <input type="text" name="ifb_block_name[]" value="" class="form-control">
                    </div>
                    <span>
                        <p id="ifb_name_error" style="color:red;display:none;">Please enter if block name</p>
                    </span>
                    <input type="button" name="btn" value="Add Name" class="btn btn-primary add_ifb_name" style="margin-top: 15px;" />
                    <a href="javascript:void(0)" class="btn btn-success add_condition" title="Add Condition" style="margin-top: 15px;" >Add Condition</a>
                </div>
            </div>
        </div>
        <!--// if block title modal -->
    </div>
</div>

<div class="addMoreSeqApprover" style="display:none">
    <div class="row">
        <div class="col-md-11">
            <div class="form-group m-form__group">
                <label class="form-label seq_approver_label">Approver 1</label>
                <select class="form-control seq_approver" name="seq_approver[]" style="width: 100%;" required="">
                <option value="" selected disabled>Select Approver</option>
                <?php
                    foreach ($user_list as $key => $value) {
                        if($value->user_type == 'Approver')
                        {
                            if(!empty($edit_data) && $edit_data->seq_approvers && in_array($value->user_id, explode(',', $edit_data->seq_approvers))) 
                            {
                                $selected = "selected";
                            }
                            else{
                                $selected = "";
                            }
                            ?>
                                <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                            <?php 
                        } 
                    }
                ?>
                </select>
                <span>
                    <p class="select_seq_approver common_error_msg"></p>
                </span>
            </div>
        </div>
        <div class="">
            <div class="addbtn">
                <button type="button" class="seq_approval_btn seq_add_button"></button>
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
    var botWhitelistedURLs = <?= json_encode($this->BotModel->botWhitelistedURLs()); ?>;

    function isValidWhitelistedBotUrl(botUrl) {
        if (!botUrl || !String(botUrl).trim()) {
            return { valid: false, message: 'Please fill all required fields' };
        }

        //@kiran@07082026 - block multiline / multiple URLs / spaces
        if (/[\r\n]/.test(botUrl)) {
            return { valid: false, message: 'BOT URL cannot contain line breaks. Enter a single URL only (no Enter / no multiple URLs).' };
        }

        var trimmedUrl = String(botUrl).trim();
        if (/\s/.test(trimmedUrl)) {
            return { valid: false, message: 'BOT URL cannot contain spaces. Enter a single valid URL.' };
        }

        //@kiran@07082026 - reject concatenated multiple URLs (e.g. .../dagRunshttps://...)
        var schemeMatches = trimmedUrl.match(/https?:\/\//gi);
        if (schemeMatches && schemeMatches.length > 1) {
            return { valid: false, message: 'BOT URL looks like multiple URLs joined together. Enter only one URL.' };
        }

        try {
            var parsedUrl = new URL(trimmedUrl);
            if (parsedUrl.protocol !== 'http:' && parsedUrl.protocol !== 'https:') {
                return { valid: false, message: 'Please enter a valid BOT URL (http/https only)' };
            }

            var isWhitelisted = botWhitelistedURLs.includes(parsedUrl.hostname) || botWhitelistedURLs.includes(parsedUrl.host);
            if (!isWhitelisted) {
                return { valid: false, message: 'BOT URL host is not whitelisted. Allowed: ' + botWhitelistedURLs.join(', ') };
            }

            return { valid: true, normalizedUrl: trimmedUrl };
        } catch (error) {
            return { valid: false, message: 'Please enter a valid BOT URL. Example: https://qabot.dfos.co:8080/api/v1/dags/your_dag/dagRuns' };
        }
    }

    //@kiran@06082026 @kiran@07082026 - Green for valid URL; red + shadow otherwise
    function setBotNodeStatus(nodeId, isConfigured) {
        var $node = $('#node-' + nodeId);
        var $dot = $node.find('color');
        if ($dot.length === 0) {
            $node.find('.botShowText, .title-box > span').first().append('<color class="redColor"></color>');
            $dot = $node.find('color');
        }
        if (isConfigured) {
            $dot.removeClass('grayColor redColor').addClass('greenColor');
            $node.removeClass('bot-url-invalid bot-url-valid');
        } else {
            $dot.removeClass('grayColor greenColor').addClass('redColor');
            $node.removeClass('bot-url-valid').addClass('bot-url-invalid');
        }
        applyStatusDotTitle($dot);
    }

    function statusDotTitle($dot) {
        if ($dot.hasClass('redColor')) {
            return 'Bot is not ready: name or URL is missing or not whitelisted';
        }
        if ($dot.hasClass('greenColor') && $dot.closest('.drawflow-node').hasClass('bot')) {
            return 'Bot is ready: name and URL are valid';
        }
        if ($dot.hasClass('greenColor')) {
            return 'Required details are filled';
        }
        if ($dot.hasClass('grayColor')) {
            return 'Required details are missing';
        }
        return '';
    }

    function applyStatusDotTitle($dots) {
        $dots.each(function() {
            var title = statusDotTitle($(this));
            if (title !== '') {
                $(this).attr('title', title);
            }
        });
    }

    function applyStatusDotMutation(mutation) {
        if (mutation.type === 'attributes' && mutation.target.tagName === 'COLOR') {
            applyStatusDotTitle($(mutation.target));
            return;
        }
        if (mutation.type !== 'childList') {
            return;
        }
        $(mutation.addedNodes).each(function() {
            if (this.nodeType !== 1) {
                return;
            }
            var $el = $(this);
            if ($el.is('color')) {
                applyStatusDotTitle($el);
            }
            applyStatusDotTitle($el.find('color'));
        });
    }

    function watchStatusDots() {
        var canvas = document.getElementById('drawflow');
        if (!canvas || canvas.getAttribute('data-status-dot-watch') === '1') {
            return;
        }
        canvas.setAttribute('data-status-dot-watch', '1');
        applyStatusDotTitle($(canvas).find('color'));
        var observer = new MutationObserver(function(mutations) {
            mutations.forEach(applyStatusDotMutation);
        });
        observer.observe(canvas, {
            subtree: true,
            childList: true,
            attributes: true,
            attributeFilter: ['class']
        });
    }

    watchStatusDots();

    function showBotUrlStoredInfo($botModal, message, storedUrl) {
        var $info = $botModal.find('.bot-url-stored-info');
        if (!$info.length) {
            return;
        }
        var displayUrl = storedUrl ? String(storedUrl).replace(/\r/g, '\\r').replace(/\n/g, '\\n') : '';
        $info.html(
            '<b>Invalid stored BOT URL</b><br>' +
            message +
            (displayUrl ? '<br><br><b>Stored value:</b><br>' + $('<div/>').text(displayUrl).html() : '')
        ).show();
    }

    function clearBotUrlStoredInfo($botModal) {
        $botModal.find('.bot-url-stored-info').hide().empty();
    }

    // Block Enter in BOT URL field so multiline URLs cannot be typed
    $(document).on('keydown', '.bot-url-input, [name="bot_url[]"]', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            return false;
        }
    });
</script>


<!-- <script src="<?=site_url();?>assets/flowy-master/demo/flowy.min.js"></script> -->
<?php $this->load->view("form_via_form/gui/form_via_form_flow_js_new",array("module_flow"=>$module_flow,'user_list'=>$user_list,'edit_sub_form'=>$edit_sub_form,'edit_data'=>$edit_data,'fvf_main_form_id'=>$fvf_main_form_id ? $fvf_main_form_id: '')); ?>
<script src="<?=site_url();?>assets/js/flowy_screen_ui.js?v=20261119b"></script>


<script type="text/javascript">
    function flowModalNodeParts($button, $modal) {
        var modelNode = $button.parents('.drawflow-node').attr('id');
        var modelCnt = modelNode ? modelNode.split('-') : [];
        if (modelCnt[1]) {
            return modelCnt;
        }
        var nodeRel = $modal.attr('data-rel') || '';
        if (!nodeRel) {
            var modalId = $modal.attr('id') || '';
            var modalMatch = modalId.match(/_(\d+)$/);
            nodeRel = modalMatch ? modalMatch[1] : '';
        }
        return ['node', nodeRel];
    }

    var approverUserList = document.getElementById("approver_model").innerHTML;
    var userList = document.getElementById("userModel").innerHTML;
    var mointorUserList = document.getElementById("monitor_users_model").innerHTML;

    $('#drawflow').find('.approvers').find('.approver_model').html(approverUserList);
    $('#drawflow').find('.users').find('.user_model').html(userList);
    $('#drawflow').find('.monitorUsers').find('.monitor_model').html(mointorUserList);

    // @pravesh @05062024 - Select All Option
    // $(document).on("keyup", "#selected_user_id", function(){
    //     $("#selectAll").show();
    // });


    $(document).on("click",'.drawflow-node',function(){
      $( ".parent-node" ).css( "z-index", "0" );
      $( ".selected" ).parent().css( "z-index", "2" );
    });
    
    $(document).on('click', '.checksheetShow', function(){
        var id = $(this).attr('data-rel');
        var $diceModal = $(this).closest('.drawflow-node').find('.checksheet_model').first();
        if (!$diceModal.length) {
            $diceModal = $('#model_checksheet_' + id);
        }
        $diceModal.find('#fvf_main_type').select2();
        $diceModal.show();

        var is_ncclose_mandatory = '<?=$edit_data->is_ncclose_mandatory;?>';
        var selected_ncmandatory = '';
        if(is_ncclose_mandatory == 1){ selected_ncmandatory = 'checked'; }
        $diceModal.find('.ncclose_mandatory').remove();
        $diceModal.find("#is_section_wise_audit").parents(".form-group").append('<div class="ncclose_mandatory"><input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_ncclose_mandatory" id="is_ncclose_mandatory" value="1" '+selected_ncmandatory+'>Enable Mandatory NC Close</div>');

        $('[name="nc_types"]').parents('.form-group').remove();
    });
    $(document).on('click','.usersShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        // alert(modelNode);
        //var id = $(this).data('rel');
        $("#model_user_"+modelCnt[1]).find('#selected_user_id').select2();
        $("#model_user_"+modelCnt[1]).find('#user_designation').select2({
            "placeholder":"Designation"
        });
        $("#model_user_"+modelCnt[1]).find('#user_department').select2({
            "placeholder":"Department"
        });

        $("#model_user_"+modelCnt[1]).find('.filter_user').attr("id","filter_user_"+modelCnt[1]).attr("data-id",modelCnt[1]);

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
            //window.location.href = "<?=site_url();?>admin/formviaform/workflow/list/"+fvf_main_form_id+"?iconclick=action";
            //@kiran@11082023-new action view
            var left_id = $(this).parents('.drawflow-node').attr('left_node_id');
            window.location.href = `${site_url}admin/formviaform/workflow/action-node-form/${fvf_main_form_id}?left_form_id=${left_id}`;
        }
    });
    $(document).on('click','.processTermiDirect img',function(){
        var left_id = $(this).parents('.drawflow-node').attr('left_node_id');
        if(fvf_main_form_id){
            window.location.href = "<?=site_url();?>admin/formviaform/process-categorization/question-level/"+fvf_main_form_id+"?left_form_id="+left_id+"&process_type=2";
        }
    });
    $(document).on('click','.IfBlockRedirect img',function(){
        //Click event of if__block
        //alert("if block clicked");
        var deviation_id = $(this).parents('.drawflow-node').attr('deviation_id');
        var next_id = $(this).parents('.drawflow-node').attr('next_connector_id');
        var next_block = $(this).parents('.drawflow-node').attr('deviation_type');
        //var modelCnt = modelNode.split('-');
        var next_connector_id = '';
        if(next_id){
          next_connector_id = '&next_connector_id='+next_id;  
        }

        var openUrl = "<?=site_url();?>admin/formviaform/workflow/";
        if(next_block && (next_block == 'secondary_form' || next_block == 'notify' )) {
            openUrl = openUrl + "ifblock/list/"+fvf_main_form_id+"?iconclick=ifblock&connector_id="+deviation_id+next_connector_id;
        } else {
            openUrl = openUrl + "new/list/"+fvf_main_form_id+"?iconclick=ifblock&connector_id="+deviation_id+next_connector_id;
        }
        
        var selectedNode = $(this).closest('.drawflow-node').attr('id') || '';
        var modelCnt = selectedNode.split('-');
        var modelNode = modelCnt[1] || '';
        var $ifbModal = $('#ifb_model_' + modelNode);
        var $addCondition = $ifbModal.find('.add_condition');
        if(!deviation_id)
        {
            $addCondition.hide();
        }
        else{
            $addCondition.show();
        }

        //alert(modelNode);
        var currentIfbName = $("#node-"+modelNode+" .if_block_name").text();
        $ifbModal.find('[name="ifb_block_name[]"]').val(currentIfbName);
        if(fvf_main_form_id){
            // Same destination as before. Set it before show(), which docks the dialog in the right panel.
            $addCondition.attr("href", openUrl);
        }
        $ifbModal.show();
    });

    $(document).on('click','.processCategoriRedirect img',function(){
        var left_id = $(this).parents('.drawflow-node').attr('left_node_id');
        if(fvf_main_form_id && left_id){ 
            window.location.href = "<?=site_url();?>admin/formviaform/process-categorization/question-level/"+fvf_main_form_id+"?left_form_id="+left_id;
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
    $(document).on('click','.seqApprovalShow',function(){
        //To be called when user click on sequential Approver icon after dragged into canvas
        var selectedNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = selectedNode.split('-');        
        var modelNode = modelCnt[1];
        var modelId = "sa_model_"+modelNode;
        $('#node-'+modelNode).find(".modal").show();

        //Assign error message class to each "Select Approver > span"
        $(".sa_model#"+modelId+" .seq_approver_modal_body .select_seq_approver").each(function(index){
            $(this).removeClass().addClass("select_seq_approver common_error_msg sa_node_message_"+modelNode+" select_seq_approver_"+(index+1));
        });

        //Remove select2 if already bind
        if($(".sa_model#"+modelId+" .seq_approver").data('select2'))
        {
            $(".sa_model#"+modelId+" .seq_approver").select2('destroy');
        }

        //bind select2 to each select 
        $(".sa_model#"+modelId+" .seq_approver").select2({
            placeholder:"Select Approver"
        });
    });

    function bindSeqApproverDDChangeEvent(modelId,selectedValue)
    {
        //used to prevent duplicate values to be select in same modal
        // $(".sa_model#" + modelId + " .seq_approver").each(function(){
        //     $(this).find("option[value="+selectedValue+"]").prop("disabled",true).trigger("change");
        // });
        //alert(selectedValue);
        //$(".sa_model#" + modelId + " .seq_approver").find("option[value="+selectedValue+"]").prop("disabled",true).trigger("change");     
    
    }

    var limitSequentialApprover = 5;//No of sequentital approver admin can add at a time uponc clicking on + icon

    $(document).on('click','.seq_add_button',function(){
        //to be called when user click on Add (+) button to add sequential approver to modal
        var modelNode = $(this).closest('div.sa_model').data('rel');
        bindSeqAddData(modelNode);
    });

    function bindSeqAddData(modelNode,defaultValue=false)
    {
        var modelId = "sa_model_"+modelNode;
        $(".sa_model#"+modelId+" .seq_approver_modal_body .seq_add_button").addClass("seq_remove_button").removeClass("seq_add_button");//Add remove icon to all added s.approver
        $(".sa_model#"+modelId+" .seq_approver_modal_body").append($(".addMoreSeqApprover").html());//get html which is already declared outside of form and append it to selecte modal
        $(".sa_model#"+modelId+" .seq_approver_modal_body .seq_approver_label").each(function(index){ //Change the label/title of each s.approver option
            $(this).text("Approver "+(index+1));
        });

        $(".sa_model#"+modelId+" .seq_approver_modal_body .select_seq_approver").each(function(index){ //Bind some dynamic class to manage error message
            $(this).removeClass().addClass("select_seq_approver common_error_msg sa_node_message_"+modelNode+" select_seq_approver_"+(index+1));
        });

        $(".sa_model#"+modelId+" .seq_approver_modal_body .seq_approver").last().select2({ //bind select2 to last added option to modal
            placeholder:"Select Approver"
        });
        
        if(defaultValue){
            //To be used when s.approver is already selected and onload time (Edit time) bind the values to modal
            $(".sa_model#"+modelId+" .seq_approver_modal_body .seq_approver").last().val(defaultValue).trigger('change');
        }

        if($(".sa_model#"+modelId+" .seq_approver_modal_body .seq_approver_label").length == limitSequentialApprover)
        {
            //if add more limit is reached then show (x) button instead of (+) button
            $(".sa_model#"+modelId+" .seq_approver_modal_body .seq_approval_btn").addClass("seq_remove_button").removeClass("seq_add_button");
        }
    }
    
    $(document).on('click','.seq_remove_button',function(){
        //to be called when user click on Delete (x) button to remove added sequential approver from modal
        var modelNode = $(this).closest('div.sa_model').data('rel');
        var modelId = "sa_model_"+modelNode;

        $(this).closest("div.row").remove();//Remove clicked (x) button Div (Select Option)

        //Renaming Approver Title, i.e. Approver 1, Approver 2 etc.
        $(".sa_model#"+modelId+" .seq_approver_modal_body .seq_approver_label").each(function(index){
            $(this).text("Approver "+(index+1));
        });

        //Add and remove class or error message div
        $(".sa_model#"+modelId+" .seq_approver_modal_body .select_seq_approver").each(function(index){
            $(this).removeClass().addClass("select_seq_approver common_error_msg sa_node_message_"+modelNode+" select_seq_approver_"+(index+1));
            if($(this).html())
            {
                //if no value is selected then this message will be shown
                $(this).html("Please select Approver "+(index+1));
            }
        });

        if($(".sa_model#"+modelId+" .seq_approver_modal_body .seq_approver_label").length < limitSequentialApprover)
        {
            //if limit of adding more sequential approver reached then show only (x) button beside all select option
            $(".sa_model#"+modelId+" .seq_approver_modal_body .seq_approval_btn").last().addClass("seq_add_button").removeClass("seq_remove_button");
        }
    });

    // $(document).on('click','.terminateShow',function(){
    //     var modelNode = $(this).parents('.drawflow-node').attr('id');
    //     var modelCnt = modelNode.split('-');
    //     $('#node-'+modelCnt[1]).find(".modal").show();
    // });
    $(document).on('click','.categorisationShowText',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        //$('#node-'+modelCnt[1]).find(".modal").show();
    });
    $(document).on('click','.scheduleShowText',function(){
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
        var $notifyUsers = $("#model_notify_"+modelCnt[1]).find('#notify_user_list');
        $notifyUsers.find('option[value=""]').remove();
        $notifyUsers.select2({ placeholder: "Select User" });
    });
    $(document).on('click','.dnotifyShow',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
        var $delayNotifyUsers = $("#model_dnotify_"+modelCnt[1]).find('#dnotify_user_list');
        $delayNotifyUsers.find('option[value=""]').remove();
        $delayNotifyUsers.select2({ placeholder: "Select User" });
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
        $('.sa_model').hide();
        $('.ifb_model').hide();
        $('.terminate_model').hide();
        $('.categorisation_model').hide();
        $('.schedule_model').hide();
        $('.sap_model').hide();
        $('.alarm_model').hide();
        $('.bulk_model').hide();
        $('.bot_model').hide();
        $('.notify_model').hide();
        $('.dnotify_model').hide();
        $('.secondary_form_model').hide();
        $('.information_form_model').hide();//@kiran@23052024#informationForm
    });

    $(document).on('keydown', function(e) {
        if (e.key !== 'Escape' || $('.select2-container--open').length) {
            return;
        }
        if ($('#flowy-right-panel').hasClass('is-open')) {
            $('#flowy-right-panel-close').trigger('click');
        }
    });

    function diceNameError($modal) {
        var $error = $modal.find('[id="codenwdatanw"]');
        if ($error.length === 0) {
            $error = $('<p id="codenwdatanw" style="color:red;display:none;">Please enter form name</p>');
            $modal.find('[name="main_form_name[]"]').first().after($error);
        }
        return $error;
    }

    function applyDiceChecksheetSave($button) {
        var $modal = $button.parents('.checksheet_model');
        var modelCnt = $modal.attr('data-rel');
        var $formName = $modal.find('[name="main_form_name[]"]');
        var checksheet_name = $.trim($formName.val());
        $('#createFlow').find('#main_form_name_'+modelCnt).attr('value',checksheet_name).val(checksheet_name);
        $formName.attr('data-value',checksheet_name);

        var is_sequence_wise_audit = $modal.find('[name="is_sequence_wise_audit[]"]').val();
        if ($modal.find('[name="is_sequence_wise_audit[]"]').is(":checked")){
            $('#createFlow').find('#is_sequence_wise_audit_'+modelCnt).attr('value','1');
            $modal.find('[name="is_sequence_wise_audit[]"]').attr('data-value',1);
        }else{
            $('#createFlow').find('#is_sequence_wise_audit_'+modelCnt).attr('value','0');
            $modal.find('[name="is_sequence_wise_audit[]"]').attr('data-value',0);
        }

        var control_number = $modal.find('[name="control_number"]').val();
        $('#createFlow').find('#control_number1').attr('value',control_number);
        var is_signature = $modal.find('[name="is_signature"]').val();
        if ($modal.find('[name="is_signature"]').is(":checked")){
            $('#createFlow').find('#is_signature1').attr('value','1');
        }else{
            $('#createFlow').find('#is_signature1').attr('value','0');
        }

        var is_section_wise_audit = $modal.find('[name="is_section_wise_audit"]').val();
        if ($modal.find('[name="is_section_wise_audit"]').is(":checked")){
          $('#createFlow').find('#is_section_wise_audit1').attr('value','1');
        }else{
          $('#createFlow').find('#is_section_wise_audit1').attr('value','0');
        }

        var is_ncclose_mandatory = $modal.find('[name="is_ncclose_mandatory"]').val();
        if ($modal.find('[name="is_ncclose_mandatory"]').is(":checked")){
          $('#createFlow').find('#is_ncclose_mandatory1').attr('value','1');
        }else{
          $('#createFlow').find('#is_ncclose_mandatory1').attr('value','0');
        }

        var is_hira_checksheet = $modal.find('[name="is_hira_checksheet"]').val();
        if ($modal.find('[name="is_hira_checksheet"]').is(":checked")){
          $('#createFlow').find('#is_hira_checksheet1').attr('value','1');
        }else{
          $('#createFlow').find('#is_hira_checksheet1').attr('value','0');
        }

        var fvf_main_type = $modal.find('[name="fvf_main_type"]').val();
        $('#createFlow').find('#fvf_main_type1').attr('value',fvf_main_type);

        if(checksheet_name != '' && fvf_main_type != ''){
            $('#node-'+modelCnt).find('color').removeClass('grayColor');
            $('#node-'+modelCnt).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt).find('color').addClass('grayColor');
            $('#node-'+modelCnt).find('color').removeClass('greenColor');
        }
        //alert(modelCnt);

        var ncTypeValue = $modal.find("input[name='nc_types']:checked").val();
        $('#createFlow').find('#nc_types').attr('value',ncTypeValue);

        $(".checksheet_model").hide();
    }

    $(document).on('click', '.addChecksheet', function(){
        var $button = $(this);
        var $modal = $button.parents('.checksheet_model');
        var $formName = $modal.find('[name="main_form_name[]"]');
        var checksheet_name = $.trim($formName.val());
        var $nameError = diceNameError($modal);
        $formName.val(checksheet_name);

        if (checksheet_name === '') {
            $nameError.text('Please enter form name').css('display', 'block');
            return false;
        }
        $nameError.css('display', 'none');
        $button.prop('disabled', true);

        $.ajax({
            type: 'post',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/checkDiceMainFormName',
            data: {
                form_name: checksheet_name,
                fvf_main_form_id: $('#createFlow').find('input[name="fvf_main_form_id"]').val() || '',
                csrf_token: (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : $('#createFlow').find('input[name="csrf_token"]').val()
            },
            success: function(data) {
                $button.prop('disabled', false);
                if ($.trim($formName.val()) !== checksheet_name) {
                    return;
                }
                var response = $.trim(data);
                if (response === 'save_error_alreadyname' || response.slice(-22) === 'save_error_alreadyname') {
                    $nameError.text('The workflow name already exists in the current module.').css('display', 'block');
                    return;
                }
                if (response !== 'ok') {
                    $nameError.text('Unable to check the form name. Please try again.').css('display', 'block');
                    return;
                }
                applyDiceChecksheetSave($button);
            },
            error: function() {
                $button.prop('disabled', false);
                if ($.trim($formName.val()) !== checksheet_name) {
                    return;
                }
                $nameError.text('Unable to check the form name. Please try again.').css('display', 'block');
            }
        });
        return false;
    });

    $(document).on('click','.addUsers',function(){
        var $userModal = $(this).closest('.user_model');
        var modelCnt = flowModalNodeParts($(this), $userModal);
        if (!modelCnt[1]) {
            return false;
        }
        var checksheet_name = $userModal.find('[name="selected_user_id[]"]').val();
        var userGroup = $userModal.find('[name="user_group[]"]').val() || '';
        var $userError = $userModal.find('.user_select_error');
        if (!$userError.length) {
            $userError = $('<p class="user_select_error" style="color:red;display:none;">Please select user</p>');
            $userModal.find('.addUsers').before($userError);
        }
        if (!checksheet_name || !checksheet_name.length) {
            $userError.css('display', 'block');
            return false;
        }
        $userError.css('display', 'none');

        var x = document.getElementById("usercodename");
        var str = !userGroup.trim().length;
        if(str){
           //x.style.display = "block"; //@kiran@12012026 - Line commeneted to remove  mandatory requirement to put user group in flowly
           //return true; //@kiran@12012026 - Line commeneted to remove  mandatory requirement to put user group in flowly
        }
        else {
          x.style.display = "none";
        }
        
        if(userGroup !== '' || str === false)
        {    
           x.style.display = "none";
        }
        else if(str === true)
        {
           //x.style.display = "block"; //@kiran@12012026 - Line commeneted to remove  mandatory requirement to put user group in flowly
           //return true; //@kiran@12012026 - Line commeneted to remove  mandatory requirement to put user group in flowly
        }

        if($('#selected_user_id_'+modelCnt[1]).length == 0) {
            $('form#createFlow').append('<input type="hidden" name="selected_user_id['+modelCnt[1]+']" id="selected_user_id_'+modelCnt[1]+'" value="'+checksheet_name+'">');
            $('form#createFlow').append('<input type="hidden" name="user_group['+modelCnt[1]+']" id="user_group_'+modelCnt[1]+'" value="'+userGroup+'">');
        } else {
            $('#createFlow').find('[name="selected_user_id['+modelCnt[1]+']"]').attr('value',checksheet_name);
            $('#createFlow').find('[name="user_group['+modelCnt[1]+']"]').attr('value',userGroup);    
        }
        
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
        var $approverModal = $(this).closest('.approver_model');
        var modelCnt = flowModalNodeParts($(this), $approverModal);
        if (!modelCnt[1]) {
            return false;
        }

        var approver_ids = $approverModal.find('[name="checksheet_approvers[]"]').val();
        var approverGroup = $(this).parents('.approver_model').find('[name="approver_group[]"]').val();
        
        var x = document.getElementById("acode");
        var str = !approverGroup.trim().length;
        if(str){
           x.style.display = "block";
           return true;
        }
        else {
          x.style.display = "none";
        }
        
        if(approverGroup !== '' || str === false)
        {    
           x.style.display = "none";
        }
        else if(str === true)
        {
           x.style.display = "block";
           return true;
        }

        $('#createFlow').find('[name="selected_approver_id['+modelCnt[1]+']"]').attr('value',approver_ids);
        $('#createFlow').find('[name="approver_group['+modelCnt[1]+']"]').attr('value',approverGroup);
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
        var str = !machine_name.trim().length;
        if(str){
           x.style.display = "block";
           return true;
        }
        else {
          x.style.display = "none";
        }
        
        if(machine_name !== '' || str === false)
        {    
           x.style.display = "none";
        }
        else if(str === true)
        {
           x.style.display = "block";
           return true;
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
        var str = !material_name.trim().length;
        if(str){
           x.style.display = "block";
           return true;
        }
        else {
          x.style.display = "none";
        }
        
        if(material_name !== '' || str === false)
        {    
           x.style.display = "none";
        }
        else if(str === true)
        {
           x.style.display = "block";
           return true;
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
        var str = !method.trim().length;
        if(str){
           x.style.display = "block";
           return true;
        }
        else {
          x.style.display = "none";
        }
        
        if(method !== '' || str === false)
        {    
           x.style.display = "none";
        }
        else if(str === true)
        {
           x.style.display = "block";
           return true;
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
        
        var str = !sap.trim().length;
        if(str){
           x.style.display = "block";
           return true;
        }
        else {
          x.style.display = "none";
        }
        
        if(sap !== '' || str === false)
        {    
           x.style.display = "none";
        }
        else if(str === true)
        {
           x.style.display = "block";
           return true;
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
        var notifyUser = $(this).parents('.notify_model').find('[name="notify_user_list[]"]').val();
        var notifyQues = $(this).parents('.notify_model').find('[name="notify_question_list[]"]').val();
        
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
        $('#createFlow').find('#notify_user_group_'+modelCnt[1]).attr('value',notifyUser);
        $('#createFlow').find('#notify_ques_'+modelCnt[1]).attr('value',notifyQues);

        if(notify != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.notify_model').hide();
    });

    $(document).on('click', '.addDelayNotify',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var notify = $(this).parents('.dnotify_model').find('[name="dnotify[]"]').val();
        var notifyUser = $(this).parents('.dnotify_model').find('[name="dnotify_user_list[]"]').val();
        var notifyQues = $(this).parents('.dnotify_model').find('[name="dnotify_question_list[]"]').val();
        var notifyTiming = $(this).parents('.dnotify_model').find('[name="delayTiming[]"]').val();
        var notifyFrequency = $(this).parents('.dnotify_model').find('[name="delayFrequency[]"]').val();
        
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


        $('#createFlow').find('#dnotify_'+modelCnt[1]).attr('value',notify);
        $('#createFlow').find('#dnotify_user_group_'+modelCnt[1]).attr('value',notifyUser);
        //$('#createFlow').find('#dnotify_ques_'+modelCnt[1]).attr('value',notifyQues);
        $('#createFlow').find('#delayTiming_'+modelCnt[1]).attr('value',notifyTiming);
        $('#createFlow').find('#delayFrequency_'+modelCnt[1]).attr('value',notifyFrequency);

        if(notify != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }

        $('.dnotify_model').hide();
    });

    $(document).on('click', '.addAlarm',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var alarm = $(this).parents('.alarm_model').find('[name="alarm[]"]').val();
        
        var x = document.getElementById("alarmcode");
        var str = !alarm.trim().length;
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
        
        //@kiran@01072024#botApiImplementation
        var $botModal = $(this).closest('.bot_model');
        var modelCnt = flowModalNodeParts($(this), $botModal);
        if (!modelCnt[1]) {
            return false;
        }
        var bot = $botModal.find('[name="bot[]"]').val();
        var botURL = $botModal.find('[name="bot_url[]"]').val();
        var botConf = $botModal.find('[name="bot_conf[]"]').val();
        var botNote = $botModal.find('[name="bot_note[]"]').val();
        var botUser = $botModal.find('[name="bot_user[]"]').val();
        var botPass = $botModal.find('[name="bot_pass[]"]').val();
        var botUrlValidation = isValidWhitelistedBotUrl(botURL);

        $botModal.find('.botvalidate').text("");
        clearBotUrlStoredInfo($botModal);
        $('#createFlow').find('#bot_'+modelCnt[1]).attr('value',bot);
        $('#createFlow').find('#botconf_'+modelCnt[1]).val(botConf);
        $('#createFlow').find('#botnote_'+modelCnt[1]).attr('value',botNote);
        $('#createFlow').find('#botuser_'+modelCnt[1]).attr('value',botUser);
        $('#createFlow').find('#botpass_'+modelCnt[1]).attr('value',botPass);

        if(!bot || !botURL){
            $botModal.find('.botvalidate').text('Please fill all required fields');
            setBotNodeStatus(modelCnt[1], false); //@kiran@06082026
            return false;
        }

        if(!botUrlValidation.valid){
            $botModal.find('.botvalidate').text(botUrlValidation.message);
            setBotNodeStatus(modelCnt[1], false); //@kiran@06082026 - red for invalid / non-whitelisted URL
            return false;
        }

        botURL = botUrlValidation.normalizedUrl;
        $botModal.find('[name="bot_url[]"]').val(botURL);
        $('#createFlow').find('#boturl_'+modelCnt[1]).attr('value',botURL);

        //@kiran@28072026 @kiran@06082026 - Green only when name + valid whitelisted URL
        setBotNodeStatus(modelCnt[1], true);
        //End @kiran@01072024#botApiImplementation

        $('.bot_model').hide();
    });

    $(document).on('click', '.addBulkUpload',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        var bulkUpload = $(this).parents('.bulk_model').find('[name="bulk_upload[]"]').val();

        var x = document.getElementById("excelcode");
        var str = !bulkUpload.trim().length;
        if(str){
           x.style.display = "block";
           return true;
        }
        else {
          x.style.display = "none";
        }
        
        if(bulkUpload !== '' || str === false)
        {    
           x.style.display = "none";
        }
        else if(str === true)
        {
           x.style.display = "block";
           return true;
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
        var $terminateModal = $(this).closest('.terminate_model');
        var modelCnt = flowModalNodeParts($(this), $terminateModal);
        if (!modelCnt[1]) {
            return false;
        }
        var processTerminate = $terminateModal.find('[name="process_terminate[]"]').val();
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
        var $categorisationModal = $(this).closest('.categorisation_model');
        var modelCnt = flowModalNodeParts($(this), $categorisationModal);
        if (!modelCnt[1]) {
            return false;
        }
        var processCategorisation = $categorisationModal.find('[name="process_cateorisation[]"]').val();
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
        var $scheduleModal = $(this).closest('.schedule_model');
        var modelCnt = flowModalNodeParts($(this), $scheduleModal);
        if (!modelCnt[1]) {
            return false;
        }
        var schedule = $scheduleModal.find('[name="schedule[]"]').val();
        var x = document.getElementById("codeschedue");
        
        if(schedule !== '' )
        {    
             x.style.display = "none";
        }
        else
        {  x.style.display = "block";
           return false; 
        }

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

    //Secondary form modal
    $(document).on('click','.secondaryForm',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');    //Get node number
        //var id = $(this).data('rel');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });

    //@kiran@23052024#informationForm
    $(document).on('click','.informationForm',function(){
        var modelNode = $(this).parents('.drawflow-node').attr('id');
        var modelCnt = modelNode.split('-');
        $('#node-'+modelCnt[1]).find(".modal").show();
    });

    //Save Secondary Form name into canvas
    $(document).on('click', '.addSecondaryForm', function(){
        var $secondaryModal = $(this).closest('.secondary_form_model');
        var modelCnt = flowModalNodeParts($(this), $secondaryModal);
        if (!modelCnt[1]) {
            return false;
        }
        var $secondaryName = $secondaryModal.find('[name="secondary_form_name[]"]');
        var secondary_name = $.trim($secondaryName.val() || '');
        $secondaryName.val(secondary_name);

        var $secondaryError = $secondaryModal.find('[id="datacodenw"]');
        if(secondary_name === '')
        {
            $secondaryError.css('display', 'block');
            return false;
        }
        $secondaryError.css('display', 'none');

        $('#createFlow').find('[name="secondary_form_name['+modelCnt[1]+']"]').attr('value',secondary_name);
        $secondaryName.attr('data-value',secondary_name);
        //highlighting the box with gray or green color dot, indicating filled or not
        if(secondary_name != ''){
            //@mitesh@25052026#FlowyChanges
            $('#node-'+modelCnt[1]).find('.title-box > span').first().text(secondary_name);
            if ($('#node-'+modelCnt[1]).find('.title-box > span color').length === 0) {
                $('#node-'+modelCnt[1]).find('.title-box > span').first().append('<color class="greenColor"></color>');
            }
            //end@mitesh@25052026#FlowyChanges
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }
        //closing modal
        $(".secondary_form_model").hide();
    });

    ////@kiran@23052024#informationForm - Save Information node Form name into canvas
    $(document).on('click', '.addInformationForm', function(){
        var $informationModal = $(this).closest('.information_form_model');
        var modelCnt = flowModalNodeParts($(this), $informationModal);
        if (!modelCnt[1]) {
            return false;
        }
        var information_name = $informationModal.find('[name="information_form_name[]"]').val();
        //Storing name into form section for final submission
        $('#createFlow').find('[name="information_form_name['+modelCnt[1]+']"]').attr('value',information_name);
        $(this).parents('.information_form_model').find('[name="information_form_name[]"]').attr('data-value',information_name);        
        
        //validation if name is filled
        var x = document.getElementById("datacodenw");
        //var reg = /^[0-9a-zA-Z]+$/;
        if(information_name !== '')
        {    
            x.style.display = "none";
        }
        else
        {
            x.style.display = "block";
            return false;
        }
        //highlighting the box with gray or green color dot, indicating filled or not
        if(information_name != ''){
            $('#node-'+modelCnt[1]).find('color').removeClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelCnt[1]).find('color').addClass('grayColor');
            $('#node-'+modelCnt[1]).find('color').removeClass('greenColor');
        }
        //closing modal
        $(".information_form_model").hide();
    });

    //Save if__block Form name into canvas
    $(document).on('click', '.add_ifb_name', function(){
        var modelNode = $(this).closest('.ifb_model').data('rel');
        //Fetching the name of secondary form
        var $ifbInput = $(this).parents('.ifb_model').find('[name="ifb_block_name[]"]');
        var ifbName = plainWorkflowText($ifbInput.val());
        $ifbInput.val(ifbName);
        //alert(ifbName);
        //Storing name into form section for final submission
        //$(this).parents('.ifb_model').find('[name="ifb_block_name[]"]').attr('data-value',ifbName);        
        //$('form#createFlow').append('<input type="hidden" name="ifb_block_name['+modelNode+']" id="ifb_block_name_'+modelNode+'" value="'+ifbName+'">');

        //validation if name is filled — message lives in each node modal, not the hidden template
        var $ifbError = $(this).closest('.ifb_model').find('[id="ifb_name_error"]');
        if(ifbName !== '')
        {    
            $ifbError.css('display', 'none');
        }
        else
        {
            $ifbError.css('display', 'block');
            return false;
        }
        //highlighting the box with gray or green color dot, indicating filled or not
        if(ifbName != ''){
            $('#node-'+modelNode).find('color').removeClass('grayColor');
            $('#node-'+modelNode).find('color').addClass('greenColor');

            bindIfbName(modelNode,ifbName)

        }else{
            $('#node-'+modelNode).find('color').addClass('grayColor');
            $('#node-'+modelNode).find('color').removeClass('greenColor');
        }
        //closing modal
        $(".ifb_model").hide();
    });

    function bindIfbName(modelNode,ifbName,bindModal=true)
    {
        ifbName = plainWorkflowText(ifbName);

        var $redirect = $('#node-'+modelNode).find('.IfBlockRedirect');
        var $img = $redirect.find('img').first().detach();
        $redirect.empty();
        if ($img.length) {
            $redirect.append($img);
        }
        $('<span>', { 'class': 'if_block_name' }).text(ifbName === '' ? '' : (' ' + ifbName)).appendTo($redirect);

        var $hidden = $('form#createFlow #ifb_block_name_'+modelNode);
        if ($hidden.length) {
            $hidden.val(ifbName);
        } else {
            $('<input>', {
                type: 'hidden',
                name: 'ifb_block_name['+modelNode+']',
                id: 'ifb_block_name_'+modelNode,
                value: ifbName
            }).appendTo('form#createFlow');
        }

        if(!$redirect.find('.ifb_model').length && bindModal)
        {
            var ifbMV = document.getElementById("ifbModel").innerHTML;
            $('<div>', {
                'class': 'ifb_model modal',
                id: 'ifb_model_' + modelNode,
                'data-rel': modelNode
            }).html(ifbMV).appendTo($redirect);
        }
    }

    $(document).on('click','.addSeqApprover',function(){
        //To be called when user click on submit button of Select sequential approver modal
        var modelNode = $(this).closest('div.sa_model').data('rel');
        bindSequentialApprovalValueToForm(modelNode,$(this));
    });

    function bindSequentialApprovalValueToForm(modelNode,submitBtnSelector)
    {
        var modelId = "sa_model_"+modelNode;
        var selectedSeqUsers = [];
        var errorMessage = "";
        submitBtnSelector.parents('.sa_model#'+modelId).find('[name="seq_approver[]"]').each(function(index){
            $(".sa_node_message_"+modelNode+".select_seq_approver"+"_"+(index+1)).html("");

            if (selectedSeqUsers.indexOf($(this).val()) === -1) {
                selectedSeqUsers.push($(this).val());
            }else{
                $(".sa_node_message_"+modelNode+".select_seq_approver"+"_"+(index+1)).html("This approver is already selected! Please select another");
                errorMessage=true;
            }
            
            if(!$(this).val()){
                $(".sa_node_message_"+modelNode+".select_seq_approver"+"_"+(index+1)).html("Please select Approver "+(index+1));
                errorMessage=true;
            }
        });

        selectedSeqUsers = selectedSeqUsers.join(',');

        //Below if else is to show green/gray dot color beside node - Green=All Ok, Gray=Something missing to be fill in modal
        if(!errorMessage){
            $('#node-'+modelNode).find('color').removeClass('grayColor');
            $('#node-'+modelNode).find('color').addClass('greenColor');
        }else{
            $('#node-'+modelNode).find('color').addClass('grayColor');
            $('#node-'+modelNode).find('color').removeClass('greenColor');
        }

        if(errorMessage){
            return true;
        }
        else {
          $(".sa_node_message_"+modelNode+".select_seq_approver").html("");
        }
                
        if(selectedSeqUsers !== '' || !errorMessage){    
            $(".sa_node_message_"+modelNode+".select_seq_approver").html("");
        }
        else if(errorMessage){
            return true;
        }
        
        //Bind selected sequential approver values to form
        if($('#squential_approver_'+modelNode).length == 0) {
            $('form#createFlow').append('<input type="hidden" name="squential_approver['+modelNode+']" id="squential_approver_'+modelNode+'" value="'+selectedSeqUsers+'">');
        } else {
            $('#createFlow').find('[name="squential_approver['+modelNode+']"]').attr('value',selectedSeqUsers);
        }
        
        $(this).parents('.sa_model#'+modelId).find('[name="squential_approver[]"]').attr('data-value',selectedSeqUsers);
        $(".sa_model#"+modelId).hide();
    }

</script>

<script type="text/javascript">
    function diceNodeName(node) {
        var nodeId = (node.id || '').replace('node-', '');
        var $savedName = $('#createFlow').find('[name="main_form_name[' + nodeId + ']"]');
        return $.trim($savedName.val() || '');
    }

    function everyDiceHasName() {
        var nodes = document.querySelectorAll('#drawflow .drawflow-node.main_form');
        for (var i = 0; i < nodes.length; i++) {
            if (diceNodeName(nodes[i]) === '') {
                return false;
            }
        }
        return true;
    }

    function secondaryFormNodeName(node) {
        var nodeId = (node.id || '').replace('node-', '');
        var $savedName = $('#secondary_form_name_' + nodeId);
        var savedName = $.trim($savedName.val() || '');
        var typedName = $.trim($(node).find('[name="secondary_form_name[]"]').val() || '');
        if (savedName === '' && typedName !== '') {
            $savedName.val(typedName);
            savedName = typedName;
        }
        return savedName;
    }

    function isExistingSecondaryForm(node) {
        var nodeId = (node.id || '').replace('node-', '');
        var savedFormId = $.trim($(node).attr('data-secondary-form-id') || '');
        if (savedFormId !== '' && savedFormId !== '0') {
            return true;
        }
        var postedFormId = $.trim($('#createFlow').find('[name="secondary_form_typeid[' + nodeId + ']"]').val() || '');
        return postedFormId !== '' && postedFormId !== '0';
    }

    function everySecondaryFormHasName() {
        var nodes = document.querySelectorAll('#drawflow .drawflow-node.secondary_form');
        for (var i = 0; i < nodes.length; i++) {
            if (isExistingSecondaryForm(nodes[i])) {
                continue;
            }
            if (secondaryFormNodeName(nodes[i]) === '') {
                return false;
            }
        }
        return true;
    }

    function workflowNodes() {
        if (typeof editor === 'undefined' || !editor.drawflow || !editor.drawflow.drawflow) {
            return null;
        }
        var moduleData = editor.drawflow.drawflow[editor.module];
        return moduleData && moduleData.data ? moduleData.data : {};
    }

    function sideHasConnection(ports) {
        if (!ports) {
            return false;
        }
        var portNames = Object.keys(ports);
        for (var i = 0; i < portNames.length; i++) {
            var connections = ports[portNames[i]].connections || [];
            if (connections.length > 0) {
                return true;
            }
        }
        return false;
    }

    function nodeSideSetup(node) {
        var nodeClass = node.class || node.name || '';
        if (nodeClass === 'main_form') {
            return { left: false, right: true };
        }
        if (nodeClass === 'secondary_form' || nodeClass === 'alarm' || nodeClass === 'deviation') {
            return { left: true, right: true };
        }
        return { left: true, right: false };
    }

    function nodeSidesAreConnected(node) {
        var setup = nodeSideSetup(node);
        if (setup.left && !sideHasConnection(node.inputs)) {
            return false;
        }
        if (setup.right && !sideHasConnection(node.outputs)) {
            return false;
        }
        return true;
    }

    function everyNodeIsConnected() {
        var nodes = workflowNodes();
        if (!nodes) {
            return true;
        }
        var nodeIds = Object.keys(nodes);
        if (nodeIds.length < 2) {
            return true;
        }
        for (var i = 0; i < nodeIds.length; i++) {
            if (!nodeSidesAreConnected(nodes[nodeIds[i]])) {
                return false;
            }
        }
        return true;
    }

    function botModalForNode(nodeId) {
        var $modal = $('#node-' + nodeId).find('.bot_model').first();
        if ($modal.length > 0) {
            return $modal;
        }
        $modal = $('#model_bot_' + nodeId);
        if ($modal.length > 0) {
            return $modal;
        }
        return $('.bot_model').filter(function() {
            return String($(this).attr('data-rel') || '') === String(nodeId);
        }).first();
    }

    function syncBotConfFields() {
        $('#createFlow').find('input[name^="bot_conf["]').each(function() {
            var $hidden = $(this);
            var match = ($hidden.attr('name') || '').match(/^bot_conf\[(\d+)\]$/);
            if (!match) {
                return;
            }
            var $modal = botModalForNode(match[1]);
            if ($modal.length === 0) {
                return;
            }
            var $conf = $modal.find('[name="bot_conf[]"]').first();
            if ($conf.length === 0) {
                return;
            }
            $hidden.val($conf.val());
        });
    }

    $("#createFlow").on('submit', function(e) {
        e.preventDefault(); // prevent form submission
        if (typeof flowyRestoreDockedModals === 'function') {
            flowyRestoreDockedModals();
        }

        if (!everyDiceHasName()) {
            showFlowyAlert('Please enter a name for the DICE form before committing.');
            return;
        }

        if (!everySecondaryFormHasName()) {
            showFlowyAlert('Please enter a name for every Secondary Form before committing.');
            return;
        }

        if (!everyNodeIsConnected()) {
            showFlowyAlert('Connect every open side before committing.');
            return;
        }
        
        $("#error_messages").text("");
         var flowdata = JSON.stringify(editor.export(), null,4);
         $('#flowdata').val(flowdata);
         if (typeof window.getCsrfHash === 'function') {
            $(this).find('input[name="csrf_token"]').val(window.getCsrfHash());
         }
         syncBotConfFields();
         var formdata = $('#createFlow').serialize();
         var url = $("#createFlow").attr("action");

         //var csrf_token = '<?=$this->security->get_csrf_hash();?>';
         //formdata += '&csrf_token='+csrf_token;

         $.ajax({
             type : 'post',
             url  :   url,
             data : formdata,
             success : function(data){
                var response = $.trim(data);

                if (response === 'users' || response.slice(-5) === 'users') {
                  showFlowyAlert('Please assign users to sub form!');
                } else if (response === 'conflicts' || response.slice(-9) === 'conflicts') {
                    showFlowyAlert('You cannot use sub form and secondary form together, either remove anyone!');
                }
                
                //@kiran@03072024 - Bug :- Checksheet data is getting transferred to the different module or server if multiple tabs are open. 
                else if (response === 'save_error' || (response.indexOf('save_error') !== -1 && response.indexOf('save_error_alreadyname') === -1 && response.indexOf('flowy_error::') !== 0)) {
                    showFlowyAlert('Something went wrong. Please select a valid workflow to update for the current module.');
                } 
                //End@kiran

                //@kiran@19022025 - BUG - On editing and removing users for existing forms in user node, after committing the form it does not updates the users in user node
                else if (response === 'save_error_alreadyname' || response.slice(-22) === 'save_error_alreadyname') {
                    showFlowyAlert('The workflow name already exists in the current module.');
                }
                //End@kiran

                else if (response.indexOf('flowy_error::') === 0) {
                    showFlowyAlert(response.substring(13));
                }
                else if (/^https?:\/\/[^\s<>"']+$/i.test(response)) {
                    window.location.href = response;
                }
                else {
                    showFlowyAlert('Unable to save the workflow. Please fill the required fields and try again.');
                }
             },
             error: function(xhr, status, error) { //@mitesh@25102024
                if (xhr.status === 403) {
                    showFlowyAlert('Access forbidden: You do not have permission to perform this action. Please reload the page and try again');
                } else {
                    showFlowyAlert('An unexpected error occurred: ' + error);
                }
            }
         });
    });
</script>

<script type="text/javascript">
  var flowBuilderSavedSnapshot = '';

  function readFlowBuilderControlValue($el) {
    if ($el.is(':checkbox') || $el.is(':radio')) {
      return $el.is(':checked') ? String($el.val()) : '';
    }
    var value = $el.val();
    if (Array.isArray(value)) {
      return value.join(',');
    }
    return value == null ? '' : String(value);
  }

  function flowBuilderSnapshot() {
    var fieldState = [];
    $('#drawflow').find('input[name], select[name], textarea[name]').each(function() {
      var $el = $(this);
      fieldState.push($el.attr('name') + '=' + readFlowBuilderControlValue($el));
    });
    var formState = $('#createFlow').serializeArray().filter(function(item) {
      return item.name !== 'csrf_token' && item.name !== 'csrf_time';
    });
    return JSON.stringify(editor.export()) + '\n' + fieldState.join('&') + '\n' + JSON.stringify(formState);
  }

  function captureFlowBuilderSnapshot() {
    if (typeof editor === 'undefined' || typeof editor.export !== 'function') {
      return;
    }
    flowBuilderSavedSnapshot = flowBuilderSnapshot();
  }

  function flowBuilderHasUnsavedChanges() {
    if (flowBuilderSavedSnapshot === '') {
      return false;
    }
    return flowBuilderSnapshot() !== flowBuilderSavedSnapshot;
  }

  function confirmLeaveFlowBuilder(leaveUrl) {
    showFlowyConfirm({
      badge: 'Leave',
      html: 'Leave without saving? Your current changes will be lost.',
      confirmButtonText: 'Leave',
      cancelButtonText: 'Stay'
    }).then(function(result) {
      if (result.value) {
        window.location.href = leaveUrl;
      }
    });
  }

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

        $main_user_node_arr = explode('_', (string) ($edit_data->user_node ?? ''));
        $main_approver_node_arr = explode('_', (string) ($edit_data->approver_node ?? ''));

        $main_form_node_number = '';
        if (!empty($edit_data->flowdata)) {
            $flowArr = json_decode($edit_data->flowdata, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $flowArr = json_decode(stripslashes($edit_data->flowdata), true);
            }
            if (is_array($flowArr) && !empty($flowArr['drawflow'])) {
                foreach ($flowArr['drawflow'] as $moduleData) {
                    if (empty($moduleData['data']) || !is_array($moduleData['data'])) {
                        continue;
                    }
                    foreach ($moduleData['data'] as $nodeId => $node) {
                        if (($node['class'] ?? '') === 'main_form') {
                            $main_form_node_number = (string) $nodeId;
                            break 2;
                        }
                    }
                }
            }
        }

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

        var main_form_node_no = $('.drawflow-node.main_form').first().attr('id');
        if (!main_form_node_no) {
            main_form_node_no = $('[name="main_form_name[]"]').closest('.drawflow-node').attr('id');
        }
        if (!main_form_node_no && '<?= $main_form_node_number ?>') {
            main_form_node_no = 'node-<?= $main_form_node_number ?>';
        }
        var node_number_main = main_form_node_no ? main_form_node_no.split('-') : [];
        if (node_number_main[1]) {

        $('[name="main_form_name[]"]').attr('value','<?= $checksheetTitle;?>');
        $('[name="main_form_name[]"]').attr('autocomplete','one-time-code'); /* @maulik@18092024 ##disableautofill */
        //Set icon click event dynamically for main form
        //var mnv = $('.main_form').find('span.checksheetShow').attr('data-rel');
        $('.main_form').find('span.checksheetShow').removeClass('checksheetShow');
        $('.main_form').find('.title-box > span.ml-2').addClass('checksheetShowText');
        $('.main_form').find('.title-box > img').attr('data-rel', node_number_main[1]);
        $('.main_form').find('.title-box > img').addClass('checksheetShow');
        //End Set icon click event dynamically for main form

        var mainUserValue = '<?=$edit_data->assigned_users?>';
        var mainUserNode = '<?= ($edit_data->user_node) ? $main_user_node_arr[1] : "";?>';
        var mainApproverValue = '<?=$edit_data->approver_users?>';
        var mainApproverNode = '<?= ($edit_data->approver_node) ? $main_approver_node_arr[1] : ""?>';
        
        $('#node-'+node_number_main[1]).find('.checksheetShowText').text('<?= $checksheetTitle;?> <?=$control_number?' / '.$control_number:'';?>');
        
        //Bind data-title attr to modal so it can be used when Sequential Modal bind 
        $('#node-'+node_number_main[1]).attr('data-title','<?= $checksheetTitle;?> / <?=$control_number;?>');
        $('#node-'+node_number_main[1]).find('.checksheetShowText').append('<color class="grayColor"></color>');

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
              var mainOptionVal = mainSelectedOptions[i];
              $('#model_user_<?=$main_user_node_arr[1]?>').find("select").find("option[value="+mainOptionVal+"]").prop("selected", "selected");
          }

          $('#model_user_<?=$main_user_node_arr[1]?>').find('[name="user_group[]"]').val("<?=$edit_data->user_group?>");
          $('#node-<?=$main_user_node_arr[1]?>').find('color').removeClass('grayColor');
          $('#node-<?=$main_user_node_arr[1]?>').find('color').addClass('greenColor');
          //Node Label and click event arrangment
          $('#node-<?=$main_user_node_arr[1]?>').find('.title-box > img').attr('data-rel', '<?=$main_user_node_arr[1]?>');
          $('#node-<?=$main_user_node_arr[1]?>').find('.title-box > img').addClass('usersShow');
          $('#node-<?=$main_user_node_arr[1]?>').find('.title-box').find('span.usersShow').removeClass('usersShow');
          //End Node Label and click event arrangment
        }

        if(mainUserNode) {
          $('form#createFlow').append('<input type="hidden" name="selected_user_id[<?=$main_user_node_arr[1]?>]" id="selected_user_id_<?=$main_user_node_arr[1]?>" value="<?=$edit_data->assigned_users?>">');
          $('form#createFlow').append('<input type="hidden" name="user_group[<?=$main_user_node_arr[1]?>]" id="user_group_<?=$main_user_node_arr[1]?>" value="<?=$edit_data->user_group?>">');
          $('form#createFlow').append('<input type="hidden" name="node[<?=$main_user_node_arr[1]?>]" value="users">');
        }
        
        if(mainApproverValue){
          var mainApproverSelectedOptions = mainApproverValue.split(",");
          for(var i in mainApproverSelectedOptions) {
              var mainApproverOptionVal = mainApproverSelectedOptions[i];
              $('#model_approver_<?=$main_approver_node_arr[1]?>').find("select").find("option[value="+mainApproverOptionVal+"]").prop("selected", "selected");
          }  

          $('#model_approver_<?=$main_approver_node_arr[1]?>').find('[name="approver_group[]"]').val("<?=$edit_data->approver_group?>");
          $('#node-<?=$main_approver_node_arr[1]?>').find('color').removeClass('grayColor');
          $('#node-<?=$main_approver_node_arr[1]?>').find('color').addClass('greenColor');
          //Node Label and click event arrangment
          $('#node-<?=$main_approver_node_arr[1]?>').find('.title-box > img').attr('data-rel', '<?=$main_approver_node_arr[1]?>');
          $('#node-<?=$main_approver_node_arr[1]?>').find('.title-box > img').addClass('approversShow');
          $('#node-<?=$main_approver_node_arr[1]?>').find('.title-box').find('span.approversShow').removeClass('approversShow');
          //End Node Label and click event arrangment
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
        $('[name="control_number"]').attr('autocomplete','one-time-code'); /* @maulik@18092024 ##disableautofill */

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
        var questionAddHTML = '<a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$edit_data->fvf_main_form_id;?>" class="btn btn-success" title="Add Question" style="margin-top: 15px;" >Add Main Form Questions</a>';
          $('#node-'+node_number_main[1]).find('.model-body').append(questionAddHTML);
        }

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

        //Set icon click event dynamically for main form
            $('#node-<?=$user_node_arr[0]?>').find('.title-box').find('span.subForm').removeClass('subForm');
            $('#node-<?=$user_node_arr[0]?>').find('.title-box > span').addClass('subFormText');
            $('#node-<?=$user_node_arr[0]?>').find('.title-box > img').attr('data-rel', '<?=$user_node_arr[0]?>');
            $('#node-<?=$user_node_arr[0]?>').find('.title-box > img').addClass('subForm');
        //End Set icon click event dynamically for main form

          var userValue = '<?=$value->assigned_users?>';
          var approverValue = '<?=$value->approver_users?>';

          $('#node-<?=$user_node_arr[0]?>').find('[name="sub_form_name[]"]').val('<?=$value->fvf_sub_form_name?>');
          $('#node-<?=$user_node_arr[0]?>').find('.subFormText').text('<?=$form_name_controlno;?>');
          $('#node-<?=$user_node_arr[0]?>').find('.subFormText').append('<color class="grayColor"></color>');
          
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
                  var optionVal = selectedOptions[i];
                  $('#model_user_<?=$user_node_arr[1]?>').find("select").find("option[value="+optionVal+"]").prop("selected", "selected");
              }
              //Node Label and click event arrangment
              $('#node-<?=$user_node_arr[1]?>').find('.title-box > img').attr('data-rel', '<?=$user_node_arr[1]?>');
              $('#node-<?=$user_node_arr[1]?>').find('.title-box > img').addClass('usersShow');
              $('#node-<?=$user_node_arr[1]?>').find('.title-box').find('span.usersShow').removeClass('usersShow');
              //End Node Label and click event arrangment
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
                  var approverOptionVal = approverSelectedOptions[i];
                  $('#model_approver_<?=$approver_node_arr[1]?>').find("select").find("option[value="+approverOptionVal+"]").prop("selected", "selected");
              }
              //Node Label and click event arrangment
              $('#node-<?=$approver_node_arr[1]?>').find('.title-box > img').attr('data-rel', '<?=$approver_node_arr[1]?>');
              $('#node-<?=$approver_node_arr[1]?>').find('.title-box > img').addClass('approversShow');
              $('#node-<?=$approver_node_arr[1]?>').find('.title-box').find('span.approversShow').removeClass('approversShow');
              //End Node Label and click event arrangment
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
        // echo '<pre>';
        // print_r($node_connectors);
        // exit;

        if(isset($node_connectors)):
            //@mitesh@25052026#FlowyChanges
            $processedSecondaryNode2 = array();
            foreach ($node_connectors as $nkey => $nvalue) {
                if($nvalue->nodeName == 'machine'){?>
                    $('form#createFlow').append('<input type="hidden" name="location_id[<?=$nvalue->node2?>]" id="location_id_<?=$nvalue->node2?>" value="<?=$nvalue->typeID?>">');
                    $('form#createFlow').append('<input type="hidden" name="machine_name[<?=$nvalue->node2?>]" id="machine_name_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');

                    //Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('span.machineShow').removeClass('machineShow');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('machineShowText');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('machineShow');
                    //End Node Label and click event arrangment

                    $('#node-<?=$nvalue->node2?>').find('.machineShowText').text('<?=$nvalue->typeName?>');
                    <?php 
                      if($nvalue->typeName != '' && $nvalue->typeID != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.machineShowText').append('<color class="greenColor"></color>');
                        <?php 
                      }else{?>
                          $('#node-<?=$nvalue->node2?>').find('.machineShowText').append('<color class="grayColor"></color>');
                      <?php }?>
                    $('#model_machine_<?=$nvalue->node2?>').find('[name="machine_name[]"]').attr('value',"<?=$nvalue->typeName?>");
                    $('#model_machine_<?=$nvalue->node2?>').find("select").find('option[value="<?=$nvalue->typeID?>"]').prop("selected", "selected");
                    <?php
                }
                if($nvalue->nodeName == 'material'){?>
                    $('form#createFlow').append('<input type="hidden" name="material_id[<?=$nvalue->node2?>]" id="material_id_<?=$nvalue->node2?>" value="<?=$nvalue->typeID?>">');
                    $('form#createFlow').append('<input type="hidden" name="material_name[<?=$nvalue->node2?>]" id="material_name_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');

                    //Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('span.materialShow').removeClass('materialShow');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('materialShowText');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('materialShow');
                    //End Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('.materialShowText').text('<?=$nvalue->typeName?>');
                        <?php 
                          if($nvalue->typeName != '' && $nvalue->typeID != ''){?>
                              $('#node-<?=$nvalue->node2?>').find('.materialShowText').append('<color class="greenColor"></color>');
                            <?php 
                          }else{?>
                              $('#node-<?=$nvalue->node2?>').find('.materialShowText').append('<color class="grayColor"></color>');
                          <?php }?>
                    $('#model_material_<?=$nvalue->node2?>').find('[name="material_name[]"]').attr('value',"<?=$nvalue->typeName?>");
                    $('#model_material_<?=$nvalue->node2?>').find("select").find('option[value="<?=$nvalue->typeID?>"]').prop("selected", "selected");
                    <?php
                }
                if($nvalue->nodeName == 'method'){?>
                  $('form#createFlow').append('<input type="hidden" name="method[<?=$nvalue->node2?>]" id="method_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    //Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('span.methodShow').removeClass('methodShow');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('methodShowText');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('methodShow');
                    //End Node Label and click event arrangment
                      <?php 
                      if($nvalue->typeName != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.methodShowText').text('<?=$nvalue->typeName?>');
                          $('#node-<?=$nvalue->node2?>').find('.methodShowText').append('<color class="greenColor"></color>');
                        <?php 
                      }?>
                  $('#model_method_<?=$nvalue->node2?>').find('[name="method[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'notify'){?>
                    $('#node-<?=$nvalue->node2?>').find('.notify_model').attr('data-rel','<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.notify_model').attr('id','model_notify_<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.notifyShowText').attr('data-rel','<?=$nvalue->node2?>');
                    $('form#createFlow').append('<input type="hidden" name="notify[<?=$nvalue->node2?>]" id="notify_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                        //Node Label and click event arrangment
                        $('#node-<?=$nvalue->node2?>').find('span.notifyShow').removeClass('notifyShow');
                        $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('notifyShowText');
                        $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                        $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('notifyShow');
                        //End Node Label and click event arrangment
                        <?php 
                        if($nvalue->typeName != ''){?>
                            $('#node-<?=$nvalue->node2?>').find('.notifyShowText').text('<?=$nvalue->typeName?>');
                            $('#node-<?=$nvalue->node2?>').find('.notifyShowText').append('<color class="greenColor"></color>');
                          <?php 
                        }?>
                    $('#model_notify_<?=$nvalue->node2?>').find('[name="notify[]"]').attr('value',"<?=$nvalue->typeName?>");
                    // $('#createFlow').find('#notify_user_group_'+modelCnt[1]).attr('value',notifyUser);
                    
                    $('form#createFlow').append('<input type="hidden" name="notify_user_group[<?=$nvalue->node2?>]" id="notify_user_group_<?=$nvalue->node2?>" value="<?=$nvalue->notification_user?>">');
                    <?php 
                    if($nvalue->notification_user){  
                        //get the node number
                        $secuser_node_arr = $getSecondaryFormData->user_node ? explode('_', $getSecondaryFormData->user_node) : '';?>
                        var secAssigValue = '<?=$nvalue->notification_user?>';
                        if(secAssigValue){
                            var secAssignSelectedOptions = secAssigValue.split(",");
                            //make the user selected for user model
                            for(var i in secAssignSelectedOptions) {
                                var secondaryUserOptionVal = secAssignSelectedOptions[i];
                                $('#model_notify_<?=$nvalue->node2?>').find(".modal-body > div:nth-child(2)").find('select').find("option[value="+secondaryUserOptionVal+"]").prop("selected", "selected");
                            }
                        } 
                        <?php 
                    }?>

                    if ($('#model_notify_<?=$nvalue->node2?>').find('.notifyQuestionList').length == 0) {
                        //do something
                        $("#model_notify_<?=$nvalue->node2?>").find(".modal-body > div:nth-child(2)").after('<div class="form-group m-form__group notifyQuestionList"><label class="form-label">Question</label>\
                        <select class="form-control m-select2" id="notify_question_list" name="notify_question_list[]" multiple style="width: 100%;" >\
                            <option value="">---Select Question---</option>\
                        </select></div>');
                    } else {
                        $('#model_notify_<?=$nvalue->node2?>').find('.notifyQuestionList').append('<label class="form-label">Question</label>\
                        <select class="form-control m-select2 notify_question_list" id="notify_question_list_<?=$nvalue->node2?>" name="notify_question_list[]" multiple style="width: 100%;" >\
                            <option value="">---Select Question---</option>\
                        </select>');    
                    }
                    $('form#createFlow').append('<input type="hidden" name="notify_ques[<?=$nvalue->node2?>]" id="notify_ques_<?=$nvalue->node2?>" value="<?=$nvalue->notification_question?>">');

                    var tblName = '';
                    var tblCl = '';
                    var tblFld = '';
                    var selectedID = '<?=$nvalue->notification_question ?? '';?>';
                    if('<?=$nvalue->left_node_type?>' == 'main_form'){
                        tblName = 'form_via_form_main_fields';
                        tblCl = 'fvf_main_form_id';
                        tblFld = 'fvf_main_field_id, fvf_main_field_name';
                    }
                    if('<?=$nvalue->left_node_type?>' == 'secondary_form'){
                        tblName = 'form_via_form_main_fields';
                        tblCl = 'fvf_main_form_id';
                        tblFld = 'fvf_main_field_id, fvf_main_field_name';
                    }
                    //@kiran@23052024#informationForm
                    if('<?=$nvalue->left_node_type?>' == 'information_form'){
                        tblName = 'form_via_form_main_fields';
                        tblCl = 'fvf_main_form_id';
                        tblFld = 'fvf_main_field_id, fvf_main_field_name';
                    }
                    if('<?=$nvalue->left_node_type?>' == 'sub_form'){
                        tblName = 'form_via_form_sub_fields';
                        tblCl = 'fvf_sub_form_id';
                        tblFld = 'fvf_sub_field_id, fvf_sub_field_name';
                    }

                    var questionListData = getTableQuestionList(tblName, tblCl, '<?=$nvalue->left_node_id?>', tblFld,selectedID, "notify_question_list_<?=$nvalue->node2?>");

                    $('.notify_question_list').select2();
                <?php 
                }
                if($nvalue->nodeName == 'delayNotify'){?>

                    //mitesh@13032025-Show All New Users even when editing the node
                    var selectedUserElement = $('#model_dnotify_<?=$nvalue->node2?>').find('[name="dnotify_user_list[]"]');
                    var currentSelectedUsers = selectedUserElement.val();
                    selectedUserElement.empty(); // Remove all existing options
                    <?php foreach ($user_list as $user) : ?>
                        var delayUserId = "<?= $user->user_id ?>";
                        var delayUserName = "<?= $user->name ?>";
                        selectedUserElement.append(new Option(delayUserName, delayUserId, false, currentSelectedUsers.includes(delayUserId)));
                    <?php endforeach; ?>
                    selectedUserElement.trigger('change');
                    //EndOcCode#mitesh@13032025#

                    $('#node-<?=$nvalue->node2?>').find('.dnotify_model').attr('data-rel','<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.dnotify_model').attr('id','model_dnotify_<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.dnotifyShowText').attr('data-rel','<?=$nvalue->node2?>');
                    $('form#createFlow').append('<input type="hidden" name="dnotify[<?=$nvalue->node2?>]" id="dnotify_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                        //Node Label and click event arrangment
                        $('#node-<?=$nvalue->node2?>').find('span.dnotifyShow').removeClass('dnotifyShow');
                        $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('dnotifyShowText');
                        $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                        $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('dnotifyShow');
                        //End Node Label and click event arrangment
                        <?php 
                        if($nvalue->typeName != ''){?>
                            /*Show Notify message in delay-icon @kiran@11102023 - removed*/
                            //$('#node-<?=$nvalue->node2?>').find('.dnotifyShowText').text('<?=$nvalue->typeName?>');
                            //$('#node-<?=$nvalue->node2?>').find('.dnotifyShowText').append('<color class="greenColor"></color>');
                          <?php 
                        }?>
                    $('#model_dnotify_<?=$nvalue->node2?>').find('[name="dnotify[]"]').attr('value',"<?=$nvalue->typeName?>");
                    // $('#createFlow').find('#notify_user_group_'+modelCnt[1]).attr('value',notifyUser);
                    
                    $('form#createFlow').append('<input type="hidden" name="dnotify_user_group[<?=$nvalue->node2?>]" id="dnotify_user_group_<?=$nvalue->node2?>" value="<?=$nvalue->notification_user?>">');
                    <?php 
                    if($nvalue->notification_user){  
                        //get the node number
                        $secuser_node_arr = $getSecondaryFormData->user_node ? explode('_', $getSecondaryFormData->user_node) : '';?>
                        var secAssigValue = '<?=$nvalue->notification_user?>';
                        if(secAssigValue){
                            var secAssignSelectedOptions = secAssigValue.split(",");
                            //make the user selected for user model
                            for(var i in secAssignSelectedOptions) {
                                var secondaryUserOptionVal = secAssignSelectedOptions[i];
                                $('#model_dnotify_<?=$nvalue->node2?>').find(".modal-body > div:nth-child(2)").find('select').find("option[value="+secondaryUserOptionVal+"]").prop("selected", "selected");
                            }
                        } 
                        <?php 
                    }?>

                    if ($('#model_dnotify_<?=$nvalue->node2?>').find('.dnotifyQuestionList').length == 0) {
                        //do something
                        /*$("#model_dnotify_<?=$nvalue->node2?>").find(".modal-body > div:nth-child(2)").after('<div class="form-group m-form__group dnotifyQuestionList"><label class="form-label">Question</label>\
                        <select class="form-control m-select2" id="dnotify_question_list" name="dnotify_question_list[]" multiple style="width: 100%;" >\
                            <option value="">---Select Question---</option>\
                        </select></div>');*/
                    } else {
                        /*$('#model_dnotify_<?=$nvalue->node2?>').find('.dnotifyQuestionList').append('<label class="form-label">Question</label>\
                        <select class="form-control m-select2 dnotify_question_list" id="dnotify_question_list_<?=$nvalue->node2?>" name="dnotify_question_list[]" multiple style="width: 100%;" >\
                            <option value="">---Select Question---</option>\
                        </select>'); */   
                    }
                    //$('form#createFlow').append('<input type="hidden" name="dnotify_ques[<?=$nvalue->node2?>]" id="dnotify_ques_<?=$nvalue->node2?>" value="<?=$nvalue->notification_question?>">');
                    $('form#createFlow').append('<input type="hidden" name="delayTiming[<?=$nvalue->node2?>]" id="delayTiming_<?=$nvalue->node2?>" value="<?=$nvalue->notification_timing?>">');
                    $('form#createFlow').append('<input type="hidden" name="delayFrequency[<?=$nvalue->node2?>]" id="delayFrequency_<?=$nvalue->node2?>" value="<?=$nvalue->notification_frequency?>">');
                    $('#model_dnotify_<?=$nvalue->node2?>').find('[name="delayTiming[]"]').attr('value',"<?=$nvalue->notification_timing?>");
                    $('#model_dnotify_<?=$nvalue->node2?>').find('[name="delayFrequency[]"]').attr('value',"<?=$nvalue->notification_frequency?>");
                    var tblName = '';
                    var tblCl = '';
                    var tblFld = '';
                    var selectedID = '<?=$nvalue->notification_question ?? '';?>';
                    if('<?=$nvalue->left_node_type?>' == 'main_form'){
                        tblName = 'form_via_form_main_fields';
                        tblCl = 'fvf_main_form_id';
                        tblFld = 'fvf_main_field_id, fvf_main_field_name';
                    }
                    if('<?=$nvalue->left_node_type?>' == 'secondary_form'){
                        tblName = 'form_via_form_main_fields';
                        tblCl = 'fvf_main_form_id';
                        tblFld = 'fvf_main_field_id, fvf_main_field_name';
                    }
                    if('<?=$nvalue->left_node_type?>' == 'information_form'){
                        tblName = 'form_via_form_main_fields';
                        tblCl = 'fvf_main_form_id';
                        tblFld = 'fvf_main_field_id, fvf_main_field_name';
                    }
                    if('<?=$nvalue->left_node_type?>' == 'sub_form'){
                        tblName = 'form_via_form_sub_fields';
                        tblCl = 'fvf_sub_form_id';
                        tblFld = 'fvf_sub_field_id, fvf_sub_field_name';
                    }

                    //var questionListData = getTableQuestionList(tblName, tblCl, '<?=$nvalue->left_node_id?>', tblFld,selectedID, "dnotify_question_list_<?=$nvalue->node2?>");

                    //$('.dnotify_question_list').select2();
                <?php 
                }
                if($nvalue->nodeName == 'alarm'){?>
                  $('form#createFlow').append('<input type="hidden" name="alarm[<?=$nvalue->node2?>]" id="alarm_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                        <?php 
                        if($nvalue->typeName != ''){?>
                            $('#node-<?=$nvalue->node2?>').find('.alarmShowText').text('<?=$nvalue->typeName?>');
                            $('#node-<?=$nvalue->node2?>').find('.alarmShowText').append('<color class="greenColor"></color>');
                          <?php 
                        }?>
                  $('#model_alarm_<?=$nvalue->node2?>').find('[name="alarm[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'bulk_uplod'){?>
                    $('form#createFlow').append('<input type="hidden" name="bulk_upload[<?=$nvalue->node2?>]" id="bulk_upload_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    //Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('span.bulkShow').removeClass('bulkShow');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('bulkShowText');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('bulkShow');
                    //End Node Label and click event arrangment
                      <?php 
                      if($nvalue->typeName != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.bulkShowText').text('<?=$nvalue->typeName?>');
                          $('#node-<?=$nvalue->node2?>').find('.bulkShowText').append('<color class="greenColor"></color>');
                        <?php 
                      }?>
                    $('#model_bulk_<?=$nvalue->node2?>').find('[name="bulk_upload[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'sap'){?>
                  $('form#createFlow').append('<input type="hidden" name="sap[<?=$nvalue->node2?>]" id="sap_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    //Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('span.sapShow').removeClass('sapShow');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('sapShowText');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('sapShow');
                    //End Node Label and click event arrangment
                      <?php 
                      if($nvalue->typeName != ''){?>
                          $('#node-<?=$nvalue->node2?>').find('.sapShowText').text('<?=$nvalue->typeName?>');
                          $('#node-<?=$nvalue->node2?>').find('.sapShowText').append('<color class="greenColor"></color>');
                        <?php 
                      }?>
                  $('#model_sap_<?=$nvalue->node2?>').find('[name="sap[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'bot')
                {
                    //@kiran@01072024#botApiImplementation
                    $botExitsData = $this->Sitefunction->fetchData("bot_configurations",array("form_id"=>$nvalue->left_node_id,"modules_url_id"=>null,"deleted_at"=>null))[0] ?? false;
                    $botNameSafe = ($botExitsData && isset($botExitsData->bot_name)) ? $botExitsData->bot_name : '';
                    $botUrlSafe = ($botExitsData && isset($botExitsData->bot_url)) ? $botExitsData->bot_url : '';
                    $botConfSafe = ($botExitsData && isset($botExitsData->bot_conf)) ? $botExitsData->bot_conf : '';
                    $botNoteSafe = ($botExitsData && isset($botExitsData->bot_note)) ? $botExitsData->bot_note : '';
                    $botUserSafe = ($botExitsData && isset($botExitsData->bot_user)) ? $botExitsData->bot_user : '';
                    $botPassSafe = ($botExitsData && isset($botExitsData->bot_pass)) ? $botExitsData->bot_pass : '';
                    //@kiran@07082026 - validate stored URL (multiline etc.) and force red + info when invalid
                    $botUrlErrorMsg = $this->BotModel->getBotUrlValidationError($botUrlSafe);
                    $botFormId = $nvalue->left_node_id;
                    $botNodeExists = false;
                    if($botFormId){
                        $botNodeExists = $this->db->query("SELECT fvf_node_connector_id FROM form_via_form_node_connector WHERE left_node_id = {$botFormId} AND nodeName = 'bot'")->row();
                    }
                    $isBotConfigured = ($botNodeExists && !empty($botNameSafe) && $botUrlErrorMsg === null);
                    //End
                ?>
                    // @kiran@06082026 @kiran@07082026 - safe bot load (json_encode prevents multiline URL from breaking JS)
                    $('#node-<?=$nvalue->node2?>').find('.bot_model').html($('#bot_model').html());
                    (function(){
                        var botNodeId = '<?=$nvalue->node2?>';
                        var botNameVal = <?= json_encode($botNameSafe) ?>;
                        var botUrlVal = <?= json_encode($botUrlSafe) ?>;
                        var botConfVal = <?= json_encode($botConfSafe) ?>;
                        var botNoteVal = <?= json_encode($botNoteSafe) ?>;
                        var botUserVal = <?= json_encode($botUserSafe) ?>;
                        var botPassVal = <?= json_encode($botPassSafe) ?>;
                        var botUrlError = <?= json_encode($botUrlErrorMsg) ?>;
                        var isBotConfigured = <?= $isBotConfigured ? 'true' : 'false' ?>;

                        $('form#createFlow').find('#bot_'+botNodeId+', #boturl_'+botNodeId+', #botconf_'+botNodeId+', #botnote_'+botNodeId+', #botuser_'+botNodeId+', #botpass_'+botNodeId).remove();
                        $('<input>').attr({type:'hidden', name:'bot['+botNodeId+']', id:'bot_'+botNodeId, value: botNameVal}).appendTo('form#createFlow');
                        $('<input>').attr({type:'hidden', name:'bot_url['+botNodeId+']', id:'boturl_'+botNodeId, value: botUrlVal}).appendTo('form#createFlow');
                        $('<input>', {type:'hidden', name:'bot_conf['+botNodeId+']', id:'botconf_'+botNodeId}).val(botConfVal).appendTo('form#createFlow');
                        $('<input>').attr({type:'hidden', name:'bot_note['+botNodeId+']', id:'botnote_'+botNodeId, value: botNoteVal}).appendTo('form#createFlow');
                        $('<input>').attr({type:'hidden', name:'bot_user['+botNodeId+']', id:'botuser_'+botNodeId, value: botUserVal}).appendTo('form#createFlow');
                        $('<input>').attr({type:'hidden', name:'bot_pass['+botNodeId+']', id:'botpass_'+botNodeId, value: botPassVal}).appendTo('form#createFlow');

                        var $botNode = $('#node-'+botNodeId);
                        var $botModal = $botNode.find('.bot_model').first();
                        $botModal.attr('id', 'model_bot_' + botNodeId).attr('data-rel', botNodeId);
                        $botNode.find('[name="bot[]"]').val(botNameVal);
                        $botNode.find('[name="bot_url[]"]').val(botUrlVal);
                        $botNode.find('[name="bot_conf[]"]').val(botConfVal);
                        $botNode.find('[name="bot_note[]"]').val(botNoteVal);
                        $botNode.find('[name="bot_user[]"]').val(botUserVal);
                        $botNode.find('[name="bot_pass[]"]').val(botPassVal).attr('type','password');

                        $botNode.find('span.botShow').removeClass('botShow');
                        $botNode.find('.title-box > span').addClass('botShowText');
                        $botNode.find('.title-box > img').attr('data-rel', botNodeId).addClass('botShow');

                        if(botNameVal){
                            $botNode.find('.botShowText').text(botNameVal);
                        }
                        setBotNodeStatus(botNodeId, isBotConfigured);

                        if(botUrlError){
                            $botModal.find('.botvalidate').text(botUrlError);
                        } else {
                            $botModal.find('.botvalidate').text('');
                            clearBotUrlStoredInfo($botModal);
                        }

                        <?php if($user_role == 2 || $user_role == 7) : ?>
                        //@kiran@07082026 - View log only for a clean single-line valid URL
                        if(isBotConfigured && botUrlVal){
                            try {
                                var match = botUrlVal.match(/\/dags\/([^/]+)\/dagRuns/);
                                var dagName = match ? match[1] : '';
                                if (dagName) {
                                    var domain = new URL(botUrlVal).host;
                                    var viewLogBtn = `<a class="btn btn-blueButton view-log-btn" href="https://${domain}/dags/${dagName}/grid" target="_blank" rel="noopener noreferrer" style="margin-top: 15px; margin-left:10px;">View log</a>`;
                                    $botNode.find(".addBot").after(viewLogBtn);
                                    $botNode.find(".view-bot-button").remove();
                                    let viewBotUrl = "<?= site_url('admin/bot_external_api?redirect=' .  urlencode(uri_string() . '?' . $_SERVER['QUERY_STRING']))?>";
                                    $botNode.find(".view-log-btn").after('<a type="button" name="btn" value="Add Bot" class="btn btn-dark view-bot-button ml-2" style="margin-top: 15px;" href="' + viewBotUrl + '" target="_blank" rel="noopener noreferrer">View Bot</a>');
                                    let existingViewBtnUrl = viewBotUrl;
                                    if(existingViewBtnUrl){
                                        if(!dagName.includes('.txt')){
                                            dagName = dagName + '.txt';
                                        }
                                        let separator = existingViewBtnUrl.includes('?') ? '&' : '?';
                                        existingViewBtnUrl += separator + "file=" + encodeURIComponent(dagName);
                                        $botNode.find(".view-bot-button").attr('href', existingViewBtnUrl);
                                    }
                                }
                            } catch (e) {}
                        }
                        <?php endif; ?>
                    })();
                  <?php 
                }
                if($nvalue->nodeName == 'schedule'){?>
                    $('form#createFlow').append('<input type="hidden" name="schedule[<?=$nvalue->node2?>]" id="schedule_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    //Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('span.scheduleShow').removeClass('scheduleShow');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('scheduleShowText');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('scheduleShow');
                    //End Node Label and click event arrangment
                    <?php 
                    if($nvalue->typeName != ''){?>
                        $('#node-<?=$nvalue->node2?>').find('.scheduleShowText').text('<?=$nvalue->typeName?>');
                        $('#node-<?=$nvalue->node2?>').find('.scheduleShowText').append('<color class="greenColor"></color>');
                      <?php 
                    }?>
                  $('#model_schedule_<?=$nvalue->node2?>').find('[name="schedule[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                //@kiran@11082023- action-node-redirect-url-change
                if($nvalue->nodeName == 'action'){?>
                    <?php if($nvalue->left_node_id){?>
                        $('#node-<?=$nvalue->node2?>').attr('left_node_id','<?=$nvalue->left_node_id?>'); 
                    <?php } ?>
                <?php }
                if($nvalue->nodeName == 'non-conformity'){?>
                  $('form#createFlow').append('<input type="hidden" name="process_terminate[<?=$nvalue->node2?>]" id="process_terminate_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    //Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('span.terminateShow').removeClass('terminateShow');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('terminateShowText');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('terminateShow');
                    //End Node Label and click event arrangment
                    <?php 
                    if($nvalue->typeName != ''){?>
                        $('#node-<?=$nvalue->node2?>').find('.terminateShowText').text('<?=$nvalue->typeName?>');
                        $('#node-<?=$nvalue->node2?>').find('.terminateShowText').append('<color class="greenColor"></color>');
                      <?php 
                    }
                    if($nvalue->left_node_id){?>
                        $('#node-<?=$nvalue->node2?>').attr('left_node_id','<?=$nvalue->left_node_id?>'); <?php
                    } ?>
                    $('#model_terminate_<?=$nvalue->node2?>').find('[name="process_terminate[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'withdraw'){?>
                    $('form#createFlow').append('<input type="hidden" name="process_cateorisation[<?=$nvalue->node2?>]" id="process_cateorisation_<?=$nvalue->node2?>" value="<?=$nvalue->typeName?>">');
                    //Node Label and click event arrangment
                    $('#node-<?=$nvalue->node2?>').find('span.categorisationShow').removeClass('categorisationShow');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').addClass('categorisationShowText');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > img').addClass('categorisationShow');
                    //End Node Label and click event arrangment
                    <?php 
                    if($nvalue->typeName != ''){?>
                        $('#node-<?=$nvalue->node2?>').find('.categorisationShowText').text('<?=$nvalue->typeName?>');
                        $('#node-<?=$nvalue->node2?>').find('.categorisationShowText').append('<color class="greenColor"></color>');
                      <?php 
                    }
                    if($nvalue->left_node_id){?>
                        $('#node-<?=$nvalue->node2?>').attr('left_node_id','<?=$nvalue->left_node_id?>'); <?php
                    } ?>
                    $('#model_categorisation_<?=$nvalue->node2?>').find('[name="process_cateorisation[]"]').attr('value',"<?=$nvalue->typeName?>");
                  <?php 
                }
                if($nvalue->nodeName == 'deviation'){?>
                    $('#node-<?=$nvalue->node2?>').attr('deviation_id','<?=$nvalue->fvf_node_connector_id?>');
                    $('#node-<?=$nvalue->node2?>').attr('deviation_type','<?=$nvalue->right_node_type?>');
                    <?php
                    if($nvalue->next_connector_id){?>
                        $('#node-<?=$nvalue->node2?>').attr('next_connector_id','<?=$nvalue->next_connector_id?>');
                      <?php
                    }

                    if($nvalue->typeName != ''){?>
                        // Assign if__block name
                        bindIfbName(<?= (int) $nvalue->node2 ?>, <?= json_encode((string) $nvalue->typeName, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>, false);
                    <?php 
                    }
                    ?>
                    //For old if blocks -- bind ifb_modal
                    var ifbMV = document.getElementById("ifbModel").innerHTML;
                    var ifbModalHtml = `<div class="ifb_model modal" id="ifb_model_<?=$nvalue->node2?>" data-rel="<?=$nvalue->node2?>" >${ifbMV}</div>`
                    $('#node-<?=$nvalue->node2?>').find('.IfBlockRedirect').append(ifbModalHtml);

                    <?php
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

                      //Node Label and click event arrangment
                      $('#node-'+modelCnt[1]).find('.title-box > img').attr('data-rel', modelCnt[1]);
                      $('#node-'+modelCnt[1]).find('.title-box > img').addClass('MonitorUserPopup');
                      $('#node-'+modelCnt[1]).find('.title-box').find('span.MonitorUserPopup').removeClass('MonitorUserPopup');
                      //End Node Label and click event arrangment

                    } <?php 
                  }
                }
                //Secondary form node connectors 
                if($nvalue->nodeName == 'secondary_form' && !empty($nvalue->typeID) && !isset($processedSecondaryNode2[$nvalue->node2])){
                    $processedSecondaryNode2[$nvalue->node2] = true;
                    //from connector get the secondary form detail
                    $getSecondaryFormData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms",array("fvf_main_form_id"=>$nvalue->typeID));
                    if(!$getSecondaryFormData) {
                        continue;
                    }
                    //is user is assigned to secondary
                    if($getSecondaryFormData->assigned_users){  
                        //get the node number
                        $secuser_node_arr = $getSecondaryFormData->user_node ? explode('_', $getSecondaryFormData->user_node) : '';?>
                        var secAssigValue = '<?=$getSecondaryFormData->assigned_users?>';
                        $('#node-<?=$secuser_node_arr[1]?>').find('.user_model').attr('id', 'model_user_<?=$secuser_node_arr[1]?>');
                        $('#node-<?=$secuser_node_arr[1]?>').find('.user_model').attr('data-rel', '<?=$secuser_node_arr[1]?>');
                        $('#node-<?=$secuser_node_arr[1]?>').find('.title-box > span.ml-2').attr('data-rel', '<?=$secuser_node_arr[1]?>');
                        if(secAssigValue){
                            var secAssignSelectedOptions = secAssigValue.split(",");
                            //make the user selected for user model
                            for(var i in secAssignSelectedOptions) {
                                var secondaryUserOptionVal = secAssignSelectedOptions[i];
                                $('#model_user_<?=$secuser_node_arr[1]?>').find("select").find("option[value="+secondaryUserOptionVal+"]").prop("selected", "selected");
                            }
                            //basic values assigning inside form
                            $('#model_user_<?=$secuser_node_arr[1]?>').find('[name="user_group[]"]').val("<?=$getSecondaryFormData->user_group?>");

                            $('#node-<?=$secuser_node_arr[1]?>').find('color').removeClass('grayColor');
                            $('#node-<?=$secuser_node_arr[1]?>').find('color').addClass('greenColor');

                            $('form#createFlow').append('<input type="hidden" name="selected_user_id[<?=$secuser_node_arr[1]?>]" id="selected_user_id_<?=$secuser_node_arr[1]?>" value="<?=$getSecondaryFormData->assigned_users?>">');
                            $('form#createFlow').append('<input type="hidden" name="user_group[<?=$secuser_node_arr[1]?>]" id="user_group_<?=$secuser_node_arr[1]?>" value="<?=$getSecondaryFormData->user_group?>">');
                        } 
                        <?php 
                    }
                    //if approver is assigned to secondary form
                    if($getSecondaryFormData->approver_users){ 
                        //get the node number 
                        $secapprover_node_arr = $getSecondaryFormData->approver_node ? explode('_', $getSecondaryFormData->approver_node) : '';?>
                        $('#node-<?=$secapprover_node_arr[1]?>').find('.approver_model').attr('id', 'model_approver_<?=$secapprover_node_arr[1]?>');
                        $('#node-<?=$secapprover_node_arr[1]?>').find('.approver_model').attr('data-rel', '<?=$secapprover_node_arr[1]?>');
                        $('#node-<?=$secapprover_node_arr[1]?>').find('.title-box > span.ml-2').attr('data-rel', '<?=$secapprover_node_arr[1]?>');
                        var secAssigAppValue = '<?=$getSecondaryFormData->approver_users?>';
                        if(secAssigAppValue){
                            var secAssignAppSelectedOptions = secAssigAppValue.split(",");
                            //make the user selected for approver model
                            for(var i in secAssignAppSelectedOptions) {
                                var secondaryAppOptionVal = secAssignAppSelectedOptions[i];
                                $('#model_approver_<?=$secapprover_node_arr[1]?>').find("select").find("option[value="+secondaryAppOptionVal+"]").prop("selected", "selected");
                            }
                            //basic values assigning inside form
                            $('#model_approver_<?=$secapprover_node_arr[1]?>').find('[name="approver_group[]"]').val("<?=$getSecondaryFormData->approver_group?>");
                            //Enable or disable the dot highlighter
                            $('#node-<?=$secapprover_node_arr[1]?>').find('color').removeClass('grayColor');
                            $('#node-<?=$secapprover_node_arr[1]?>').find('color').addClass('greenColor');

                            $('form#createFlow').append('<input type="hidden" name="selected_approver_id[<?=$secapprover_node_arr[1]?>]" id="selected_approver_id_<?=$secapprover_node_arr[1]?>" value="<?=$getSecondaryFormData->approver_users?>">');
                            $('form#createFlow').append('<input type="hidden" name="approver_group[<?=$secapprover_node_arr[1]?>]" id="approver_group_<?=$secapprover_node_arr[1]?>" value="<?=$getSecondaryFormData->approver_group?>">');
                        } 
                        <?php 
                    }
                    ?>
                    //basic values assigning for secondary form model
                    $('form#createFlow').append('<input type="hidden" name="secondary_form[<?=$nvalue->node2?>][]" value="<?=$nvalue->nodeName?>" />');
                    $('form#createFlow').append('<input type="hidden" name="secondary_form_name[<?=$nvalue->node2?>]" id="secondary_form_name_<?=$nvalue->node2?>" value="<?=$getSecondaryFormData->fvf_main_form_name?>">');
                    $('form#createFlow').append('<input type="hidden" name="secondary_form_typeid[<?=$nvalue->node2?>]" value="<?=$nvalue->typeID?>">');
                    $('#node-<?=$nvalue->node2?>').attr('data-secondary-form-id', '<?=$nvalue->typeID?>');
                    $('#node-<?=$nvalue->node2?>').find('.secondary_form_model').attr('id', 'model_secondary_form_<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.secondary_form_model').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.secondary_form_model').find('[name="secondary_form_name[]"]').attr('value',"<?=$getSecondaryFormData->fvf_main_form_name?>");
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').text('<?=$getSecondaryFormData->fvf_main_form_name?>');
                    //Bind data-title attr to modal so it can be used when Sequential Modal bind 
                    $('#node-<?=$nvalue->node2?>').attr('data-title','<?=$getSecondaryFormData->fvf_main_form_name?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').append('<color class="grayColor"></color>');
                    //Enable or disable the dot highlighter
                    $('#node-<?=$nvalue->node2?>').find('color').removeClass('grayColor');
                    $('#node-<?=$nvalue->node2?>').find('color').addClass('greenColor');

                    //Add question button
                    // var questionAddHTMLSecondary = '<a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$nvalue->typeID;?>" class="btn btn-success" title="Add Question" style="margin-top: 15px;" >Add Secondary Form Questions</a>';
                    // $('#node-<?=$nvalue->node2?>').find('.model-body').append(questionAddHTMLSecondary);

                    //@kiran@05032026#multiplenodesecondaryform - Validate is form already exists form same node2 connector
                    var questionAddHTMLSecondary = '<a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$nvalue->typeID;?>" class="btn btn-success secondaryformid<?=$nvalue->typeID;?>" title="Add Question" style="margin-top: 15px;" >Add Secondary Form Questions</a>';
                    var nodeSelector = '#node-<?=$nvalue->node2?>';
                    if($(nodeSelector).find('.secondaryformid<?=$nvalue->typeID;?>').length === 0){
                        $(nodeSelector).find('.model-body').append(questionAddHTMLSecondary);
                    }
                    //end@kiran@05032026

                    <?php 
                }

                //@kiran@23052024#informationForm - Information form node connectors 
                if($nvalue->nodeName == 'information_form'){
                    //from connector get the secondary form detail
                    $getSecondaryFormData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms",array("fvf_main_form_id"=>$nvalue->typeID));
                    ?>
                    //basic values assigning for secondary form model
                    $('form#createFlow').append('<input type="hidden" name="information_form[<?=$nvalue->node2?>][]" value="<?=$nvalue->nodeName?>" />');
                    $('form#createFlow').append('<input type="hidden" name="information_form_name[<?=$nvalue->node2?>]" id="information_form_name_<?=$nvalue->node2?>" value="<?=$getSecondaryFormData->fvf_main_form_name?>">');
                    $('#node-<?=$nvalue->node2?>').find('.information_form_model').attr('id', 'model_information_form_<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.information_form_model').attr('data-rel', '<?=$nvalue->node2?>');
                    $('#node-<?=$nvalue->node2?>').find('.information_form_model').find('[name="information_form_name[]"]').attr('value',"<?=$getSecondaryFormData->fvf_main_form_name?>");
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').text('<?=$getSecondaryFormData->fvf_main_form_name?>');
                    //Bind data-title attr to modal so it can be used when Sequential Modal bind 
                    $('#node-<?=$nvalue->node2?>').attr('data-title','<?=$getSecondaryFormData->fvf_main_form_name?>');
                    $('#node-<?=$nvalue->node2?>').find('.title-box > span').append('<color class="grayColor"></color>');
                    //Enable or disable the dot highlighter
                    $('#node-<?=$nvalue->node2?>').find('color').removeClass('grayColor');
                    $('#node-<?=$nvalue->node2?>').find('color').addClass('greenColor');

                    //Add question button
                    var questionAddHTMLSecondary = '<a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$nvalue->typeID;?>" class="btn btn-success" title="Add Question" style="margin-top: 15px;" >Add Information Form Questions</a>';
                    $('#node-<?=$nvalue->node2?>').find('.model-body').append(questionAddHTMLSecondary);
                    <?php 
                }

                if($nvalue->nodeName == 'squentialApprover'){
                    #Get form title
                    $modalTitleData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms",array("fvf_main_form_id"=>$nvalue->left_node_id),'fvf_main_form_name,control_number');
                    $modalTitle = "Sequential Approver";#Default value in case form title not available or any issue
                    if($modalTitleData)
                    {
                        $modalTitle = $modalTitleData->fvf_main_form_name;
                        if($modalTitleData->control_number)
                        {
                            $modalTitle.=" / ".$modalTitleData->control_number;#Bind control number if any to modal title
                        }
                    }

                    #Get selected approver's list
                    $approverList = $this->Sitefunction->fetchData("form_via_form_main_approvers",array(
                            #Where condition
                            "form_id"=>$nvalue->left_node_id,
                            "deleted_at"=>'0000-00-00 00:00:00'
                        ),
                        'id,form_id,approver_id,seq_no',#values to be fetch
                        'seq_no',#sort by column
                        'asc' #sort by value
                    );
                    ?>
                    //alert('SA_MODAL=>');
                    $('#node-<?=$nvalue->node2?>').find(".modal").attr('id',"sa_model_<?=$nvalue->node2?>").attr('data-rel','<?=$nvalue->node2?>');
                    $("#node-<?=$nvalue->node2?> .modal-title").text('<?=$modalTitle;?>');
                    <?php
                    foreach($approverList as $saList){
                        ?>
                        //Bind selected sequential approver and its value to appropriate modal
                        bindSeqAddData('<?=$nvalue->node2?>',<?=$saList->approver_id?>);
                        <?php
                    }
                    ?>
                    //Bind modal - select value to form during edit time
                    var modalSubmitBtnSelector = $('.sa_model#sa_model_<?=$nvalue->node2?> input[name=btn]');
                    //call function to bind default selected approver's value to form
                    bindSequentialApprovalValueToForm('<?=$nvalue->node2?>',modalSubmitBtnSelector);
                    <?php
                }

                //Additional check if approver is not assigned or its class are not generated than we are generating it
                if($nvalue->nodeName == 'approvers') {?>
                    if($('#selected_approver_id_<?=$nvalue->node2?>').length) {

                    } else {
                        $('form#createFlow').append('<input type="hidden" name="selected_approver_id[<?=$nvalue->node2?>]" id="selected_approver_id_<?=$nvalue->node2?>" value="">');
                        $('form#createFlow').append('<input type="hidden" name="approver_group[<?=$nvalue->node2?>]" id="approver_group_<?=$nvalue->node2?>" value="">');
                    }
                    <?php 
                }
                // @pravesh@13062024 - Select all functionality
                if($nvalue->nodeName == 'users') {?>
                    $('#node-'+'<?=$nvalue->node2?>').find('.checked_user').attr('data-id', '<?=$nvalue->node2?>');
                    $('#node-'+'<?=$nvalue->node2?>').find('#selected_user_id').addClass('checked_specific_user'+'<?=$nvalue->node2?>');
                    <?php 
                }
            ?>
                //making a connector attributes for storing purpose
                var connVal = '<?=$nvalue->node1.'_'.$nvalue->node2?>';
                if ($('form#createFlow').find('[name="connector[]"][value="'+connVal+'"]').length === 0) {
                    $('form#createFlow').append('<input type="hidden" name="connector[]" value="'+connVal+'">');
                }
                if ($('form#createFlow').find('[name="node[<?=$nvalue->node2?>]"]').length === 0) {
                    $('form#createFlow').append('<input type="hidden" name="node[<?=$nvalue->node2?>]" value="<?=$nvalue->nodeName?>">');
                }
             <?php
          }
            //end@mitesh@25052026#FlowyChanges
        endif;?>


    <?php endif;?>

        if (typeof applyFlowyExistingNodesUI === 'function') {
            applyFlowyExistingNodesUI();
        }
  });
</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
  $('#checksheet_approvers').select2({
    placeholder:"Select Approver"
  }); 

  $('#selected_user_id').select2({
      placeholder:"Select User"
  }); 

  $('#user_designation').select2({
      placeholder:"Select Designation"
  }); 

  $('#fvf_monitor_users').select2({
      placeholder:"Select User"
  });
  $('#fvf_main_type').select2({
      placeholder:"Form Type"
  });
  $('#notify_user_list').find('option[value=""]').remove();
  $('#notify_user_list').select2({
      placeholder:"Select User"
  });
  $('.notify_question_list').select2({
      placeholder:"Select Question"
  });
  $('#dnotify_user_list').find('option[value=""]').remove();
  $('#dnotify_user_list').select2({
      placeholder:"Select User"
  });
  $('.dnotify_question_list').select2({
      placeholder:"Select Question"
  }); 

// @pravesh@13062024 - Select all functionality  
$(document).on('click','.checked_user', function(){ 
    var nodeId = $(this).data('id');
    var $options = $('.checked_specific_user'+nodeId+' option');
    if($(this).prop('checked') === true){ 
        $options.each(function() {
            var $option = $(this);
            var hasUser = $.trim($option.val()) !== '' && $.trim($option.text()) !== '' && !$option.is(':disabled');
            $option.prop('selected', hasUser);
        });
        $options.trigger('change');
    }else{
        $options.prop('selected', false);
        $options.trigger('change');
    } 
});
$(document).on('click','.select2-selection__choice__remove', function(){ 
    $('.checked_user').prop('checked',false);
}); 

// @maulik@14082024#SpecialChar - prevent special characters in user_group and main_form_name textboxes, but allow letters, numbers, spaces and dash(-)
// @maulik@04112024#SpecialChar - prevent special characters in secondary form name textboxes, but allow letters, numbers, spaces and dash(-)
$(document).on('keypress', '[name="user_group[]"], [name="main_form_name[]"], [name="secondary_form_name[]"]', function(e) {
    //var regex = new RegExp("^[a-zA-Z0-9- ]+$");//@kiran@17032025-line commented
    var regex = new RegExp("^[a-zA-Z0-9- ,.!?();:#@^&*$]+$");//@kiran@17032025-Improvement - Full Stop ,Invert comma and other punctuation marks are not updated
    var key = String.fromCharCode(e.which);

    if (!regex.test(key)) {
        e.preventDefault(); // Prevent input if it doesn't match the allowed characters
    }
});
// @end@maulik
</script>

<!-- @maulik@25102024 ## password masking -->
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click','#togglePassword', function(){
            const passwordField = $('#botpass');
            const currentType = passwordField.attr('type');

            // Toggle password field type
            const newType = currentType === 'password' ? 'text' : 'password';
            passwordField.attr('type', newType);

            // Change the image source based on the field type
            if (newType === 'text') {
                $(this).attr('src', '<?= site_url(); ?>assets/login/media/hide_password.svg');
            } else {
                $(this).attr('src', '<?= site_url(); ?>assets/login/media/show_password.svg');
            }
        });

        //@mitesh@26082025#FlowyUserNodeFilter
        $(document).on('click', '.filter_user', function() {
            var dataId = $(this).attr("data-id");
            var $userModel = $("#model_user_" + dataId);
            var $selectedUserId = $userModel.find('#selected_user_id');
            var selectedDepartments = $userModel.find('#user_department').val() || [];
            var selectedDesignations = $userModel.find('#user_designation').val() || [];

            var validSelected = [];

            // Show all options by default
            $selectedUserId.find('option').each(function() {
                var $option = $(this);
                var department = $option.data('department');
                var designation = $option.data('designation');

                // Check if any department/designation is selected
                var shouldShow = 
                    (selectedDepartments.length === 0 || selectedDepartments.includes(department)) && 
                    (selectedDesignations.length === 0 || selectedDesignations.includes(designation));
                
                if (shouldShow && $option.is(':selected')) {
                    validSelected.push($option.val()); // keep it selected
                }

                $option.toggle(shouldShow).prop('disabled', !shouldShow);
            });

            $selectedUserId.val(validSelected);

            // Reinitialize Select2 after updating options
            $selectedUserId.select2('destroy').select2({
                placeholder: "Select User"
            });

            var $popup = $userModel.find('.modal-content');
            var $loading = $popup.children('.flowy-user-filter-loading');
            if ($loading.length === 0) {
                $loading = $('<div class="flowy-user-filter-loading" role="status" aria-label="Loading"><span></span></div>');
                $popup.append($loading);
            }
            var hideTimer = $loading.data('hideTimer');
            if (hideTimer) {
                window.clearTimeout(hideTimer);
            }
            $loading.addClass('is-visible');
            $loading.data('hideTimer', window.setTimeout(function() {
                $loading.removeClass('is-visible');
            }, 200));
        });

        captureFlowBuilderSnapshot();
        $('#flowBuilderBack').on('click', function(e) {
            if (!flowBuilderHasUnsavedChanges()) {
                return;
            }
            e.preventDefault();
            confirmLeaveFlowBuilder($(this).attr('href'));
        });
    });

</script>