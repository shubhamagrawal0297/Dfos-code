<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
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
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
           <!--  <div>
                <a href="<?=site_url();?>admin/formviaform/sub/list?fvf_main_form_id=<?=$fvf_main_form_id;?>" class="btn btn-secondary" style="float: right;">Back</a>
            </div> -->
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
                            <?php if($iconclick == "action"){?>
                            <li id="formlevel_flow_li">
                                <a href="#section-bar-4" class="icon icon-display"><span>Form workflow</span></a>
                            </li>
                            <li id="questionlevel_flow_li">
                                <a href="#section-bar-5" class="icon icon-display"><span>Question workflow</span></a>
                            </li>
                            <li id="optionlevel_flow_li">
                                <a href="#section-bar-6" class="icon icon-display"><span>Option workflow</span></a>
                            </li>
                            <li id="optionlevel_nc_flow_li">
                                <a href="#section-bar-8" class="icon icon-display"><span>Option workflow NC User</span></a>
                            </li>
                            <?php } ?>
                            
                            <?php if($iconclick == "processterminate"){?>
                            <li id="processterm_flow_li">
                                <a href="#section-bar-2" class="icon icon-display"><span>Process Termination Flow</span></a>
                            </li>
                            <?php } ?>

                            <?php if($iconclick == "processcategori"){?>
                            <li id="optioncolor_flow_li">
                                <a href="#section-bar-3" class="icon icon-display"><span>Option Color Flow</span></a>
                            </li>
                            <li id="subformcolor_flow_li">
                                <a href="#section-bar-7" class="icon icon-display"><span>Subform Color Flow</span></a>
                            </li>
                            <?php } ?>

                            <?php if($iconclick == "ifblock"){?>
                            <li id="normal_worflow_li">
                                <a href="#section-bar-1" class="icon icon-box"><span>Normal workflow</span></a>
                            </li>
                            <?php } ?>
                        </ul>
                    </nav>
                    <div class="content-wrap">
                        <?php if($iconclick == "processterminate"){?>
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
                                                    <h3 class="m-portlet__head-text">
                                                        Create Process Termination Flow
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/terminationflow/store">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="id" value="<?=isset($id) ? $id : '';?>">
                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">
                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">
                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="questionId_tflow" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questionlist as $key => $value) {
                                                                    // if($value->form_type == "sub"){
                                                            ?>
                                                                <option value="<?=$value->question_id;?>####<?=$value->form_type;?>####<?=$value->form_id;?>" <?=isset($edit_data) && $edit_data->question_id == $value->question_id ? "selected" : "";?>><?=$value->question_name;?> (<?=$value->form_name;?>)</option>
                                                            <?php
                                                                // }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="questionOptions_tflow" name="option_id" required style="width: 100%;">
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Question Name</th>
                                                <th>Option Name</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($terflow_list as $key => $value) {
                                            ?>
                                            <tr>
                                                <td><?=$value->question_name;?> - (<?=$value->question_form_name;?>)</td>
                                                <td><?=$value->option_name;?></td>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/terminationflow/delete/<?=$value->form_type;?>/<?=$value->field_option_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                        </section>
                        <?php } ?>
                        <?php if($iconclick == "processcategori"){?>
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
                                                    <h3 class="m-portlet__head-text">
                                                        Option Color
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/optioncolor/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="id" value="<?=isset($id) ? $id : '';?>">
                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">
                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">
                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="questionId_optioncolorflow" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questionlist as $key => $value) {
                                                                    if($value->form_type == "main"){
                                                            ?>
                                                                <option value="<?=$value->question_id;?>####<?=$value->form_type;?>####<?=$value->form_id;?>" <?=isset($edit_data) && $edit_data->question_id == $value->question_id ? "selected" : "";?>><?=$value->question_name;?> (<?=$value->form_name;?>)</option>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="questionOptions_optioncolorflow" name="option_id" required style="width: 100%;">
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Color</label>
                                                        <input type="color" id="favcolor" name="fvf_main_field_option_color" value="#ff0000">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_3" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Question Name</th>
                                                <th>Option Name</th>
                                                <th>Color</th>
                                                <th style="width: 20%;">Controls</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($optcolorflow_list as $key => $value) {
                                            ?>
                                            <tr>
                                                <td><?=$value->question_name;?> - (<?=$value->question_form_name;?>)</td>
                                                <td><?=$value->option_name;?></td>
                                                <td><?=$value->fvf_main_field_option_color;?></td>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/workflow/optioncolor/delete/<?=$value->fvf_main_field_option_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                        </section>
                        <section id="section-bar-7">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <span class="m-portlet__head-icon m--hide">
                                                        <i class="la la-gear"></i>
                                                    </span>
                                                    <h3 class="m-portlet__head-text">
                                                        Subform Color
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/subformcolor/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="id" value="<?=isset($id) ? $id : '';?>">
                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">
                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">
                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Sub Forms</label>
                                                        <select class="form-control m-select2" id="subforms_optioncolor" name="fvf_sub_form_id" required style="width: 100%;">
                                                            <option value="">---Select subforms---</option>
                                                            <?php foreach ($subforms as $keySubfm => $vl_subform): ?>
                                                                <option value="<?=$vl_subform->fvf_sub_form_id;?>"><?=$vl_subform->fvf_sub_form_name;?></option>
                                                            <?php endforeach;?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Color</label>
                                                        <input type="color" id="favcolor" name="fvf_sub_auditcolor" value="#ff0000">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_7" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Form Name</th>
                                                <th>Color</th>
                                                <th style="width: 20%;">Controls</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($subforms as $subCl => $value_subcolor) {

                                                    if($value_subcolor->fvf_sub_auditcolor):
                                            ?>
                                            <tr>
                                                <td><?=$value_subcolor->fvf_sub_form_name;?></td>
                                                <td><?=$value_subcolor->fvf_sub_auditcolor;?></td>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/workflow/subformcolor/delete/<?=$value_subcolor->fvf_sub_form_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                            </tr>
                                            <?php
                                                    endif;
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                        </section>
                        <?php } ?>
                        <?php if($iconclick == "action"){?>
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
                                                    <h3 class="m-portlet__head-text">
                                                        Form worklow
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/formlevel/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="id" value="<?=isset($id) ? $id : '';?>">
                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">
                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">

                                            <div class="m-portlet__body">
                                                <div class="form-group m-form__group row pb-0">
                                                    <label class="form-label"><strong>Form Name</strong> : <?=$mainformdata->fvf_main_form_name;?></label>
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label class="form-label">Users</label>
                                                    <select class="form-control m-select2" id="formlevel_users" name="fvfmain_workflow_users[]" style="width: 100%;" multiple>
                                                        <option value="">Select User</option>
                                                        <?php 
                                                            foreach ($userlist as $keyU => $value_u) {
                                                        ?>
                                                        <option value="<?=$value_u->user_id;?>" <?=isset($mainformdata) && is_array($mainformdata->fvfmain_workflow_users) && in_array($value_u->user_id,$mainformdata->fvfmain_workflow_users) ? "selected" : "";?>><?=$value_u->name;?></option>
                                                        <?php }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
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
                                                        Question workflow Add
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        <div class="ml-4 mt-3">
                                            <label class="form-label"><strong>Form Name</strong> : <?=$mainformdata->fvf_main_form_name;?></label>
                                        </div>
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/questionlevel/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">
                                            
                                            <div class="m-portlet__body">
                                                <div class="form-group m-form__group row">
                                                    <style type="text/css">
                                                        #workflowtable th{
                                                            font-weight: bold;
                                                        }
                                                    </style>
                                                    <div class="TableDiv" style="width: 100%;">
                                                        <table id="sample_4" class="table-bordered display nowrap" style="width:100%">
                                                            <thead>
                                                                <tr>
                                                                    <th width="500">Question</th>
                                                                    <th>Is volunteer</th>
                                                                    <th width="300">User</th>
                                                                    <th width="200">Date</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    foreach ($questionlist as $key => $value) {
                                                                        if($value->form_type == "main"){
                                                                ?>
                                                                <tr>
                                                                    <input type="hidden" name="question_id[]" value="<?=$value->question_id;?>">
                                                                    <td><b><?=$value->question_name;?></b></td>
                                                                    <td><input type="checkbox" name="fvf_main_field_workflow_is_volunteer[<?=$value->question_id;?>]" value="1" style="width: 20px;height: 20px;" <?=$value->fvf_main_field_workflow_is_volunteer == 1 ? "checked" : "";?>></td>
                                                                    <td>
                                                                        <select class="form-control m-select2 DynamicSelect" name="fvf_main_field_workflow_users[<?=$value->question_id;?>][]" style="width: 100%;" multiple>
                                                                            <option value="">Select User</option>
                                                                            <?php
                                                                                $fvf_main_field_workflow_users = $value->fvf_main_field_workflow_users ? explode(',', $value->fvf_main_field_workflow_users) : array();
                                                                                foreach ($userlist as $keyU => $value_u) {
                                                                            ?>
                                                                            <option value="<?=$value_u->user_id;?>" <?=in_array($value_u->user_id, $fvf_main_field_workflow_users) ? 'selected' : '';?> ><?=$value_u->name;?></option>
                                                                            <?php }
                                                                            ?>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="fvf_main_field_workflow_targetdate[<?=$value->question_id;?>]" class="form-control" value="<?=$value->fvf_main_field_workflow_targetdate;?>">
                                                                    </td>
                                                                </tr>
                                                                <?php
                                                                        }
                                                                    }
                                                                ?>
                                                            </tbody>
                                                        </table>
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
                        <section id="section-bar-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <span class="m-portlet__head-icon m--hide">
                                                        <i class="la la-gear"></i>
                                                    </span>
                                                    <h3 class="m-portlet__head-text">
                                                        Option Workflow
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/optionlevel/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            
                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">
                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">
                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="questionId_optionlevelflow" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questionlist as $key => $value) {
                                                                    if($value->form_type == "main"){
                                                            ?>
                                                                <option value="<?=$value->question_id;?>####<?=$value->form_type;?>####<?=$value->form_id;?>"><?=$value->question_name;?> (<?=$value->form_name;?>)</option>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="questionOptions_optionlevelflow" name="option_id" required style="width: 100%;">
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Users</label>
                                                        <select class="form-control m-select2" id="optionlevel_users" name="fvfmain_optionworkflow_users[]" style="width: 100%;" multiple>
                                                            <option value="">Select User</option>
                                                            <?php 
                                                                foreach ($userlist as $keyU => $value_u) {
                                                            ?>
                                                            <option value="<?=$value_u->user_id;?>"><?=$value_u->name;?></option>
                                                            <?php }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_5" class="table-bordered display nowrap" style="width:100%">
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
                                                foreach ($optlevelworkflow_list as $key => $value) {
                                                    $usersname = "";
                                                    if($value->fvfmain_optionworkflow_users){
                                                        $usersname = $this->User->getUsernamesFromIds($value->fvfmain_optionworkflow_users);
                                                    }
                                            ?>
                                            <tr>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/workflow/optionlevel/delete/<?=$value->fvf_main_field_option_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                                <td><?=$value->question_name;?> - (<?=$value->question_form_name;?>)</td>
                                                <td><?=$value->option_name;?></td>
                                                <td><?=$usersname;?></td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                        </section>
                        <!-- add nc user for option workflow #vipin@04apr2023 -->
                        <section id="section-bar-8">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <span class="m-portlet__head-icon m--hide">
                                                        <i class="la la-gear"></i>
                                                    </span>
                                                    <h3 class="m-portlet__head-text">
                                                        Option Workflow NC User
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/optionlevel/ncuser/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            
                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">
                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">
                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="questionId_optionlevelflowncuser" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($ncquestionlist as $key => $value) {
                                                                    // if($value->form_type == "main"){
                                                            ?>
                                                                <option value="<?=$value->question_id;?>####<?=$value->form_type;?>####<?=$value->form_id;?>"><?=$value->question_name;?> (<?=$value->form_name;?>)</option>
                                                            <?php
                                                                // }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Users</label>
                                                        <select class="form-control m-select2" id="optionlevel_nc_users" name="fvfmain_optionworkflow_nc_users[]" style="width: 100%;" multiple>
                                                            <option value="">Select User</option>
                                                            <?php 
                                                                foreach ($userlist as $keyU => $value_u) {
                                                            ?>
                                                            <option value="<?=$value_u->user_id;?>"><?=$value_u->name;?></option>
                                                            <?php }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_5" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th style="width: 20%;">Controls</th>
                                                <th>Question Name</th>
                                                <th>Users</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($optlevelworkflow_ncuser_list as $key => $value) {
                                                    $usersname = "";
                                                    if($value->fvfmain_optionworkflow_ncusers){
                                                        $usersname = $this->User->getUsernamesFromIds($value->fvfmain_optionworkflow_ncusers);
                                                    }
                                            ?>
                                            <tr>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/workflow/optionlevel/ncuser/delete/<?=$value->fvf_main_field_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                                <td><?=$value->fvf_main_field_name;?> - (<?=$value->question_form_name;?>)</td>
                                                <td><?=$usersname;?></td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                        </section>
                        <!--end of add nc user for option workflow -->
                        <?php } ?>
                        <?php if($iconclick == "ifblock"){?>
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
                                                    <h3 class="m-portlet__head-text">
                                                        Create Form Work Flow
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="id" value="<?=isset($id) ? $id : '';?>">
                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">

                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">

                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="questionId" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questionlist as $key => $value) {
                                                            ?>
                                                                <option value="<?=$value->question_id;?>####<?=$value->form_type;?>####<?=$value->form_id;?>" <?=isset($edit_data) && $edit_data->question_id == $value->question_id ? "selected" : "";?>><?=$value->question_name;?> (<?=$value->form_name;?>)</option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="questionOptions" name="option_id" required  style="width: 100%;">
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Sub form</label>
                                                        <select class="form-control m-select2" id="subform_id" name="subform_id"  required  style="width: 100%;">
                                                            <option value="">---Select Sub forms---</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Question Name</th>
                                                <th>Option Name</th>
                                                <th>Sub form</th>
                                                <th>Form type</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($listdata as $key => $value) {
                                            ?>
                                            <tr>
                                                <td><?=$value->question_name;?> - (<?=$value->question_form_name;?>)</td>
                                                <td><?=$value->option_name;?></td>
                                                <td><?=$value->subform_name;?></td>
                                                <td><?=ucfirst($value->form_type);?></td>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/workflow/delete/<?=$value->fvf_workflow_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                        </section>
                        <?php } ?>
                    </div>
                </div>
            </div>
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
    $("#normal_worflow_li").removeClass("tab-current");
    $("#section-bar-1").removeClass("content-current");
    //changes by #vipin@11Apr2023
    if(selected_tab == 'processterm_flow'){
        // $("#processterm_flow_li").addClass("tab-current");
        // $("#processterm_flow_li").addClass("tab-current");
        // $("#section-bar-2").addClass("content-current");
    }else if(selected_tab == 'optioncolor_flow_li'){
        // $("#subformcolor_flow_li").removeClass("tab-current");
        // $("#section-bar-7").removeClass("content-current");
        $("#optioncolor_flow_li").trigger('click');
        // $("#optioncolor_flow_li").addClass("tab-current");
        // $("#section-bar-3").addClass("content-current");
    }else if(selected_tab == 'formlevel_flow_li'){
        $("#formlevel_flow_li").trigger('click');
        // $("#formlevel_flow_li").addClass("tab-current");
        // $("#section-bar-4").addClass("content-current");
    }else if(selected_tab == 'questionlevel_flow_li'){
        $("#questionlevel_flow_li").trigger('click');
        // $("#questionlevel_flow_li").addClass("tab-current");
        // $("#section-bar-5").addClass("content-current");
    }else if(selected_tab == 'optionlevel_flow_li'){
        $("#optionlevel_flow_li").trigger('click');
        // $("#optionlevel_flow_li").addClass("tab-current");
        // $("#section-bar-6").addClass("content-current");
    }else if(selected_tab == 'optionlevel_nc_flow_li'){

        // $("#optionlevel_nc_flow_li").addClass("tab-current");
        $("#optionlevel_nc_flow_li").trigger('click');
        // $("#section-bar-8").addClass("content-current");
    }else if(selected_tab == 'subformcolor_flow_li'){
        // $("#optioncolor_flow_li").removeClass("tab-current");
        // $("#section-bar-3").removeClass("content-current");
        $("#subformcolor_flow_li").trigger('click');
        // $("#subformcolor_flow_li").addClass("tab-current");
        // $("#section-bar-7").addClass("content-current");
    }else{
        // $("#normal_worflow_li").trigger('click');
        // $("#normal_worflow_li").addClass("tab-current");
        // $("#section-bar-1").addClass("content-current");
    }
</script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_2').dataTable({
        order: [],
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
    $('#sample_5').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_7').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>

<?php if(isset($edit_data)) { ?>
<script type="text/javascript">
    var question_id = "<?=$edit_data->question_id;?>####<?=$edit_data->form_type;?>";
    var option_id = "<?=$edit_data->option_id;?>";
    var subform_id = "<?=$edit_data->subform_id;?>";
</script>
<?php } ?>

<script type="text/javascript">
    $('#questionId').select2({
        placeholder:"Select Question"
    });
    $('#questionId_tflow').select2({
        placeholder:"Select Question"
    });
    $('#questionOptions').select2({
        placeholder:"Select option"
    });
    $('#questionOptions_tflow').select2({
        placeholder:"Select option"
    });
    $('#subform_id').select2({
        placeholder:"Select Sub form"
    });
    $('#questionId_optioncolorflow').select2({
        placeholder:"Select Question"
    });
    $('#questionOptions_optioncolorflow').select2({
        placeholder:"Select option"
    });
    $('#formlevel_users').select2({
        placeholder:"Select User"
    });
    $('.DynamicSelect').select2({
        placeholder:"--- Select User ---"
    });
    $('#questionId_optionlevelflow').select2({
        placeholder:"Select Question"
    });
    $('#questionId_optionlevelflowncuser').select2({
        placeholder:"Select Question"
    });
    $('#questionOptions_optionlevelflow').select2({
        placeholder:"Select option"
    });
    $('#optionlevel_users').select2({
        placeholder:"Select User"
    });
     $('#optionlevel_nc_users').select2({
        placeholder:"Select User"
    });
    $('#subforms_optioncolor').select2({
        placeholder:"Select Subform"
    });
</script>

<script type="text/javascript">

    if(typeof question_id !='undefined'){
        getQuestionOptions(question_id);
    }

    $('#questionId').on('change', function(e) {
        e.preventDefault();
        var question_id = $(this).val();
        getQuestionOptions(question_id,"questionOptions");
    });
    $('#questionId_tflow').on('change', function(e) {
        e.preventDefault();
        var question_id = $(this).val();
        getQuestionOptions(question_id,"questionOptions_tflow");
    });
    $('#questionId_optioncolorflow').on('change', function(e) {
        e.preventDefault();
        var question_id = $(this).val();
        getQuestionOptions(question_id,"questionOptions_optioncolorflow");
    });
    $('#questionId_optionlevelflow').on('change', function(e) {
        e.preventDefault();
        var question_id = $(this).val();
        getQuestionOptions(question_id,"questionOptions_optionlevelflow");
    });

    function getQuestionOptions(question_id,htmlid){
        $.ajax({
            url : site_url+"admin/form_via_form/FormViaFormWorkFlowController/QuestionOptionListAjax",
            type : 'GET',
            data : {question_id:question_id,fvf_main_form_id:"<?=$fvf_main_form_id;?>"},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                
                $('#'+htmlid).find('option').remove();
                $('#'+htmlid).append($("<option></option>").attr("value",'').text("---Select Option---"));      

                $('#subform_id').find('option').remove();
                $('#subform_id').append($("<option></option>").attr("value",'').text("---Select Sub Form---"));              

                if(data && data !='' && data !='false'){

                    var data = JSON.parse(data);

                    var question = data.questions;
                    $.each(question, function(key, value) {   
                        $('#'+htmlid).append($("<option></option>").attr("value",value.option_id).text(value.option_name)); 
                    });

                    var sub_forms = data.sub_forms;
                    $.each(sub_forms, function(key, value) {   
                        $('#subform_id').append($("<option></option>").attr("value",value.fvf_sub_form_id).text(value.fvf_sub_form_name));
                    });

                    /* edit code */
                    if(typeof option_id !='undefined'){
                        $('#'+htmlid+' option[value="'+option_id+'"]').attr("selected","selected");
                    }
                    if(typeof subform_id !='undefined'){
                        $('#subform_id option[value="'+subform_id+'"]').attr("selected","selected");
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