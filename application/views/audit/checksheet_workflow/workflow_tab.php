<?php $this->load->view("layout/header");
    $last_ids = $this->input->get('checksheet_id');
?>
<style type="text/css">
    .tabs-style-bar nav{
        background: none !important;
    }
    .tabs-style-bar nav ul li a {
        margin: 0 2px;
        padding-left: 10px;
        padding-right: 10px;
        line-height: 30px;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #ccc;
    }
    .tabs nav ul li{
        margin-top: 8px !important;
        flex: 0 !important;
        min-width: 25%;
    }
    .tabs nav ul{
        justify-content: inherit !important;
    }
    .tabs-style-bar nav ul li a span{
        font-weight: 400;
    }
    .tabs-style-bar nav ul li a{
        text-decoration: none;
    }

    /****  RIBBON DESIGN CSS  ****/
    .ribbon {
        width: 90px;
        height: 90px;
        overflow: hidden;
        position: absolute;
    }
    .ribbon::before, .ribbon::after {
        position: absolute;
        content: '';
        display: block;
        border: 5px solid #2980b9;
    }
    .ribbon span {
        position: absolute;
        display: block;
        width: 140px;
        padding: 5px 0;
        background-color: #3498db;
        color: #fff;
        font: 700 15px/1 sans-serif;
        text-shadow: 0 1px 1px rgba(0,0,0,.2);
        text-transform: capitalize;
        text-align: center;
    }

    /* top right*/
    .ribbon-top-right {
        top: -10px;
    }
    .ribbon-top-right::before, .ribbon-top-right::after {
        border-top-color: transparent;
        border-right-color: transparent;
    }
    .ribbon-top-right::before {
        top: 0;
        left: 10px;
    }
    .ribbon-top-right::after {
        bottom: 10px;
        right: -2px;
    }
    .ribbon-top-right span {
        left: -10px;
        top: 20px;
        transform: rotate(45deg);
    }
    div.wec-text{
        border: 1px solid #f7f7f7;
        border-radius: 10px;
        background-color: #f7f7f7;
        padding: 10px;
        margin-left: auto;
        margin-right: auto;
    }

    /*** END RIBBON DESIGN CSS ***/
    .section-data{
        padding-left: 10px;
        padding-right: 10px;
        text-align: center;
    }

    .fc-time-grid-container, thead.fc-head, td.fc-axis {
        display: none; 
    }
    .fc-toolbar.fc-header-toolbar{ 
        display: none; 
    }
    .fc-unthemed td.fc-today, .fc-unthemed td.fc-today, .fc-unthemed .fc-divider, .fc-unthemed .fc-row, .fc-unthemed td{ 
        background-color: transparent !important; 
        border: none; 
        border-color: transparent !important; 
    }

    .taskList ul{
        text-align: left; 
        padding: 0 15px; 
    }
    .taskList ul li{ 
        list-style: none; 
        display: inline-block; 
        width: 100%; 
    }
    .taskDetail{ 
        float: left; 
    }
    .taskDetail p{ 
        text-align: left; 
        padding: 0; 
    }
    .taskStatus{ 
        float: right; 
        width: 70px; 
        text-align: center; 
        padding: 2px 5px; 
        border-radius: 4px; 
        color: #fff; 
    }
    .fc-unthemed .fc-event .fc-content{ 
        padding: 5px 25px; 
        line-height: 20px; 
    }

    .content-wrap section{ 
        max-width: 100% !important; 
        background-color: #fff; 
        padding: 0 !important;
        text-align: left !important;
    }
    .m-portlet.m-portlet--mobile {
        box-shadow: none;
    }
    .resetFilter{ 
        float: left; 
        margin-bottom: 10px; 
    }

    #sample_1 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_1 > thead{
        font-size: 13px;
    }
    #sample_2 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_2 > thead{
        font-size: 13px;
    }
    #sample_3 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_3 > thead{
        font-size: 13px;
    }
    #sample_4 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_4 > thead{
        font-size: 13px;
    }
    #sample_5 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_5 > thead{
        font-size: 13px;
    }
    .m-portlet{
        box-shadow: none;
    }
    .select2-selection__rendered{
        font-size: 13px;
    }
</style>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<div class="m-content" style="padding: 15px 15px;">
    <div class="row">
        <div class="col-md-12">
            <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                <div class="tabs tabs-style-bar">
                    <nav>
                        <style type="text/css">
                            .tabs nav ul{
                                width:100%;
                                margin: 0;
                            }
                            .tabs nav ul li{
                                flex: 0 !important;
                                min-width: 25%;
                            }
                        </style>
                        <ul>
                            <li id="checksheet_workflow_li">
                                <a href="#section-bar-1" class="icon icon-box"><span>Checksheet workflow</span></a>
                            </li>
                            <li id="question_workflow_li">
                                <a href="#section-bar-2" class="icon icon-display"><span>Question workflow</span></a>
                            </li>
                            <li id="report_workflow_li">
                                <a href="#section-bar-3" class="icon icon-display"><span>Assign Report Flow</span></a>
                            </li>
                            <li id="option_workflow_li">
                                <a href="#section-bar-4" class="icon icon-display"><span>Option workflow</span></a>
                            </li>
                            <li id="option_color_li">
                                <a href="#section-bar-5" class="icon icon-display"><span>Option Color</span></a>
                            </li>
                        </ul>
                    </nav>
                    <div class="content-wrap">
                        <section id="section-bar-1">
                           <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <span class="m-portlet__head-icon m--hide">
                                                        <i class="la la-gear"></i>
                                                    </span>
                                                    <h3 class="m-portlet__head-text" style="width: 100%;">
                                                        Checksheet workflow Add
                                                    </h3>
                                                    <a href="<?=site_url()?>admin/process/flow/create/new?checksheet_id=<?=(!empty($last_ids) ? $last_ids : '');?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/checksheet/workflow/checksheetlevel/insert">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">

                                            <div class="m-portlet__body">
                                                <div class="form-group m-form__group row">
                                                    <label class="form-label"><strong>Checksheet Name</strong> : <?=$edit_data->checksheet_name;?></label>
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label class="form-label">Users</label>
                                                    <select class="form-control m-select2 DynamicSelect" name="user_id[]" style="width: 100%;" multiple>
                                                        <option value="">Select User</option>
                                                        <?php 
                                                            foreach ($userlist as $keyU => $value_u) {
                                                        ?>
                                                        <option value="<?=$value_u->user_id;?>" <?=isset($edit_data) && is_array($edit_data->checksheet_workflow_users) && in_array($value_u->user_id,$edit_data->checksheet_workflow_users) ? "selected" : "";?>><?=$value_u->name;?></option>
                                                        <?php }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                            <a  href="<?=site_url();?>admin/checksheet/workflow/checksheetlevel/add" type="reset" class="btn btn-secondary">
                                                                Cancel
                                                            </a>
                                                            <button type="button"  style="float: right;" class="btn btn-blueButton viewWorkFlow">View all Workflow</button>
                                                        </div>
                                                        <div class="col-12">
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                            <div style="background-color: #F2F3F8;"><br></div>
                            <div class="m-portlet m-portlet--mobile" id="workflowList" style="display: none;">
                                <div class="m-portlet__body">
                                    <div class="form-group">
                                        <span class="btn btn-blueButton resetFilter">Reset</span>
                                    </div>
                                    <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th style="width: 20%;">Controls</th>
                                                <th>Checksheet Name</th>
                                                <th>Users</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($checksheet_workflows as $key => $value) {
                                                    $user_name = "";
                                                    if($value->checksheet_workflow_users){
                                                        $user_name = $this->User->getUsernamesFromIds($value->checksheet_workflow_users); 
                                                    }
                                            ?>
                                                <tr>
                                                    <td>
                                                        <a href="<?=site_url();?>admin/checksheet/workflow/checksheetlevel/delete/<?=$value->checksheet_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>&nbsp;
                                                        <a class="btn action_btn" href="<?=site_url();?>admin/checksheet/workflow/tab?checksheet_id=<?=$value->checksheet_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
                                                    </td>
                                                    <td>
                                                        <?=$value->checksheet_name;?>
                                                    </td>
                                                    <td>
                                                        <?=$user_name;?>
                                                    </td>
                                                    <td>
                                                        <input data-switch="true" class="checksheet_workflow_status make-switch" rel="<?=$value->checksheet_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if($value->is_checksheet_flow == 1){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
                                                    </td>
                                                </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                        <section id="section-bar-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <span class="m-portlet__head-icon m--hide">
                                                        <i class="la la-gear"></i>
                                                    </span>
                                                    <h3 class="m-portlet__head-text" style="width: 100%;">
                                                        Question workflow Add
                                                    </h3>
                                                    <a href="<?=site_url()?>admin/process/flow/create?checksheet_id=<?=(!empty($flow_id) ? $flow_id : '');?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        <!--begin::Form-->

                                        <div class="ml-4 mt-3">
                                            <label class="form-label"><strong>Checksheet Name</strong> : <?=$edit_data->checksheet_name;?></label>
                                        </div>
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/checksheet/workflow/insert">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">
                                            
                                            <div class="m-portlet__body">
                                                <div class="form-group m-form__group row">
                                                    <style type="text/css">
                                                        #workflowtable th{
                                                            font-weight: bold;
                                                        }
                                                    </style>
                                                    <div class="TableDiv" style="width: 100%;">
                                                        <?php
                                                        $data_new = array("questionlist"=>$questionlist,"userlist"=>$userlist);
                                                        $this->load->view("checksheet_workflow/workflow_add_filter",$data_new);
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                            <a  href="<?=site_url();?>admin/location/list" type="reset" class="btn btn-secondary">
                                                                Cancel
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section id="section-bar-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <span class="m-portlet__head-icon m--hide">
                                                        <i class="la la-gear"></i>
                                                    </span>
                                                    <h3 class="m-portlet__head-text" style="width: 100%;">
                                                        Assign Report Flow
                                                    </h3>
                                                    <a href="<?=site_url()?>admin/process/flow/create?checksheet_id=<?=$checksheet_id;?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/checksheet/reportflow/insert">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">
                                            <div class="m-portlet__body">
                                                <div class="form-group m-form__group row">
                                                    <label class="form-label"><strong>Checksheet Name</strong> : <?=$edit_data->checksheet_name;?></label>
                                                </div>
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="question_id" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questionlist as $key => $value) {
                                                                    if($value->answer_type == "Dropdown"){
                                                            ?>
                                                                <option value="<?=$value->question_id;?>" <?=isset($edit_data) && $edit_data->question_id == $value->question_id ? "selected" : "";?>><?=$value->question_name;?></option>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="ans_option_id" name="ans_option_id" required style="width: 100%;">
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Users</label>
                                                        <select class="form-control m-select2" id="report_send_usersids" name="report_usersids[]" multiple="" required style="width: 100%;">
                                                            <option value="">---Select User---</option>
                                                            <?php
                                                                foreach ($userlist as $key => $value) {
                                                                    $usersassigned = isset($edit_data) ? explode(',',$edit_data->report_usersids) : array();
                                                            ?>
                                                                <option value="<?=$value->user_id;?>" <?=in_array($value->user_id,$usersassigned) ? "selected" : "";?>><?=$value->name;?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                            <a  href="" type="reset" class="btn btn-secondary">
                                                                Cancel
                                                            </a>
                                                        </div>
                                                        <div class="col-12">
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                            <div style="background-color: #F2F3F8;"><br></div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_3" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th style="width: 20%;">Controls</th>
                                                <th>Question Name</th>
                                                <th>Option Name</th>
                                                <th>Users</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($reportflowlist as $key => $value) {
                                                    $usersname = "";
                                                    if($value->report_usersids){
                                                        $usersname = $this->User->getUsernamesFromIds($value->report_usersids);
                                                    }
                                            ?>
                                                <tr>
                                                    <td>
                                                        <a href="<?=site_url();?>admin/checksheet/reportflow/delete/<?=$value->ans_option_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                    </td>
                                                    <td><?=$value->question_name;?></td>
                                                    <td><?=$value->ans_option_name;?></td>
                                                    <td><?=$usersname;?></td>
                                                </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                        <section id="section-bar-4">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <span class="m-portlet__head-icon m--hide">
                                                        <i class="la la-gear"></i>
                                                    </span>
                                                    <h3 class="m-portlet__head-text" style="width: 100%;">
                                                        Option workflow
                                                    </h3>
                                                    <a href="<?=site_url()?>admin/process/flow/create?checksheet_id=<?=$checksheet_id;?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/checksheet/optionworkflow/insert">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">
                                            <div class="m-portlet__body">
                                                <div class="form-group m-form__group row">
                                                    <label class="form-label"><strong>Checksheet Name</strong> : <?=$edit_data->checksheet_name;?></label>
                                                </div>
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="question_id_opwork" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questionlist as $key => $value) {
                                                                    if($value->answer_type == "Dropdown"){
                                                            ?>
                                                                <option value="<?=$value->question_id;?>" <?=isset($edit_data) && $edit_data->question_id == $value->question_id ? "selected" : "";?>><?=$value->question_name;?></option>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="ans_option_id_opwork" name="ans_option_id" required style="width: 100%;">
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Users</label>
                                                        <select class="form-control m-select2" id="workflow_usersids" name="workflow_usersids[]" multiple="" required style="width: 100%;">
                                                            <option value="">---Select User---</option>
                                                            <?php
                                                                foreach ($userlist as $key => $value) {
                                                                    $usersassigned = isset($edit_data) ? explode(',',$edit_data->workflow_usersids) : array();
                                                            ?>
                                                                <option value="<?=$value->user_id;?>" <?=in_array($value->user_id,$usersassigned) ? "selected" : "";?>><?=$value->name;?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                            <a  href="" type="reset" class="btn btn-secondary">
                                                                Cancel
                                                            </a>
                                                        </div>
                                                        <div class="col-12">
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                            <div style="background-color: #F2F3F8;"><br></div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_4" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th style="width: 20%;">Controls</th>
                                                <th>Question Name</th>
                                                <th>Option Name</th>
                                                <th>Users</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($optioworkflowlist as $key => $value) {
                                                    $usersname = "";
                                                    if($value->workflow_usersids){
                                                        $usersname = $this->User->getUsernamesFromIds($value->workflow_usersids);
                                                    }
                                            ?>
                                                <tr>
                                                    <td>
                                                        <a href="<?=site_url();?>admin/checksheet/optionworkflow/delete/<?=$value->ans_option_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                    </td>
                                                    <td><?=$value->question_name;?></td>
                                                    <td><?=$value->ans_option_name;?></td>
                                                    <td><?=$usersname;?></td>
                                                </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                        <section id="section-bar-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <span class="m-portlet__head-icon m--hide">
                                                        <i class="la la-gear"></i>
                                                    </span>
                                                    <h3 class="m-portlet__head-text" style="width: 100%;">
                                                        Option Color
                                                    </h3>
                                                    <a href="<?=site_url()?>admin/process/flow/create?checksheet_id=<?=$checksheet_id;?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/checksheet/option/color/insert">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">
                                            <div class="m-portlet__body">
                                                <div class="form-group m-form__group row">
                                                    <label class="form-label"><strong>Checksheet Name</strong> : <?=$edit_data->checksheet_name;?></label>
                                                </div>
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="question_id_opcolor" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questionlist as $key => $value) {
                                                                    if($value->answer_type == "Dropdown"){
                                                            ?>
                                                                <option value="<?=$value->question_id;?>" <?=isset($edit_data) && $edit_data->question_id == $value->question_id ? "selected" : "";?>><?=$value->question_name;?></option>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="ans_option_id_opcolor" name="ans_option_id" required style="width: 100%;">
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Color</label>
                                                        <input type="color" id="favcolor" name="ans_option_color" value="#ff0000">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                            <a  href="" type="reset" class="btn btn-secondary">
                                                                Cancel
                                                            </a>
                                                        </div>
                                                        <div class="col-12">
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                            <div style="background-color: #F2F3F8;"><br></div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_5" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th style="width: 20%;">Controls</th>
                                                <th>Question Name</th>
                                                <th>Option Name</th>
                                                <th>Color</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($optioncolorlist as $key => $value) {
                                            ?>
                                                <tr>
                                                    <td>
                                                        <a href="<?=site_url();?>admin/checksheet/option/color/delete/<?=$value->ans_option_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                    </td>
                                                    <td><?=$value->question_name;?></td>
                                                    <td><?=$value->ans_option_name;?></td>
                                                    <td><?=$value->ans_option_color;?></td>
                                                </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
            <!--  -->
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script>
  (function() {
    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });
  })();

    var selected_tab = "<?=$selected_tab;?>";
    $("#checksheet_workflow_li").removeClass("tab-current");
    $("#section-bar-1").removeClass("content-current");
    if(selected_tab == 'report_workflow_li'){
        $("#report_workflow_li").addClass("tab-current");
        $("#section-bar-3").addClass("content-current");
    }else if(selected_tab == 'question_workflow_li'){
        $("#question_workflow_li").addClass("tab-current");
        $("#section-bar-2").addClass("content-current");
    }else if(selected_tab == 'option_workflow_li'){
        $("#option_workflow_li").addClass("tab-current");
        $("#section-bar-4").addClass("content-current");
    }else if(selected_tab == 'option_color_li'){
        $("#option_color_li").addClass("tab-current");
        $("#section-bar-5").addClass("content-current");
    }else{
        $("#checksheet_workflow_li").addClass("tab-current");
        $("#section-bar-1").addClass("content-current");
    }
</script>
<script type="text/javascript">
    
</script>
<style type="text/css">
  #sample_1 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
  #sample_2 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
  #sample_3 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
  #sample_4 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
  #sample_5 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
</style>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        "drawCallback": function( settings ) {
            $('.DynamicSelect').select2({
                placeholder:"--- Select User ---"
            });
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_2').dataTable({
        order: [],
        "drawCallback": function( settings ) {
            $('.DynamicSelect').select2({
                placeholder:"--- Select User ---"
            });
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_3').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_4').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_5').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>
<script type="text/javascript">
    $('.DynamicSelect').select2({
        placeholder:"--- Select User ---"
    }); 
    $('#question_id').select2({
        placeholder:"--- Select Question"
    });
    $('#ans_option_id').select2({
        placeholder:"--- Select Option"
    }); 
    $('#report_send_usersids').select2({
        placeholder:"--- Select User"
    });
    $('#workflow_usersids').select2({
        placeholder:"--- Select User"
    });
    $('#question_id_opwork').select2({
        placeholder:"--- Select Question"
    });
    $('#ans_option_id_opwork').select2({
        placeholder:"--- Select Option"
    }); 

    $('#option_colors').select2({
        placeholder:"--- Select Color"
    });
    $('#question_id_opcolor').select2({
        placeholder:"--- Select Question"
    });
    $('#ans_option_id_opcolor').select2({
        placeholder:"--- Select Option"
    });

</script>

<!-- <script type="text/javascript">
    $("#checksheet_id").on("change",function(e){
        var checksheet_id = $(this).val();
        getWorkflowQuestions(checksheet_id);
    });
    function getWorkflowQuestions(checksheet_id) {
        $.ajax({
            url : site_url+"admin/audit/ChecksheetWorkflowController/getWorkflowQuestionsFilter",
            type : 'POST',
            timeout: 20000,
            cache: false,
            data : {checksheet_id:checksheet_id},
            success : function(data) { 
                $(".TableDiv").html(data);
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
</script> -->

<script type="text/javascript">
    $(document).on("click",".viewWorkFlow",function(){
        $("#workflowList").fadeIn();
    });
</script>
<script type="text/javascript">
    $(document).on("change","#question_id",function(e){
        e.preventDefault();
        var question_id = $(this).val();
        getQuestionOptions(question_id,"ans_option_id");
    });
    $(document).on("change","#question_id_opwork",function(e){
        e.preventDefault();
        var question_id = $(this).val();
        getQuestionOptions(question_id,"ans_option_id_opwork");
    });
    $(document).on("change","#question_id_opcolor",function(e){
        e.preventDefault();
        var question_id = $(this).val();
        getQuestionOptions(question_id,"ans_option_id_opcolor");
    });
    function getQuestionOptions(question_id,htmlid){
        $.ajax({
            url : site_url+"admin/audit/ChecksheetWorkflowController/QuestionOptionListAjax",
            type : 'GET',
            data : {question_id:question_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#'+htmlid).find('option').remove();
                $('#'+htmlid).append($("<option></option>").attr("value",'').text("---Select Option---"));   
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $('#'+htmlid).append($("<option></option>").attr("value",value.ans_option_id).text(value.ans_option_name)); 
                    });
                    /* edit code */
                    if(typeof ans_option_id !='undefined'){
                        $('#'+htmlid+' option[value="'+ans_option_id+'"]').attr("selected","selected");
                    }
                    /* end */
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });

        return false;
    }
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_2').on('switchChange.bootstrapSwitch', '.checksheet_workflow_status', function(e, state) {
        var status = e.target.checked;
        var checksheet_id = $(this).attr("rel");
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/audit/ChecksheetWorkflowController/checksheetWorkflowStatus',
            data:{status:status,id:checksheet_id,csrf_token:csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    }); 
</script>