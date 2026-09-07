<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];

$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$dylabels = $this->Sitefunction->getDynamicLables();
$this->load->view("layout/header");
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
    min-width: 14%;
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
  .ribbon::before,
  .ribbon::after {
    position: absolute;
    /*z-index: -1;*/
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
    /*box-shadow: 0 5px 10px rgba(0,0,0,.1);*/
    color: #fff;
    font: 700 15px/1 sans-serif;
    text-shadow: 0 1px 1px rgba(0,0,0,.2);
    text-transform: capitalize;
    text-align: center;
  }

  /* top right*/
  .ribbon-top-right {
    top: -10px;
    /*right: -10px;*/
  }
  .ribbon-top-right::before,
  .ribbon-top-right::after {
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
    /*max-width: 1200px !important;*/
    margin-left: auto;
    margin-right: auto;
  }

  /*** END RIBBON DESIGN CSS ***/

  .section-data{
    padding-left: 10px;padding-right: 10px;text-align: center;
  }

  .fc-time-grid-container, thead.fc-head, td.fc-axis { display: none; }
  .fc-toolbar.fc-header-toolbar{ display: none; }
  .fc-unthemed td.fc-today, .fc-unthemed td.fc-today, .fc-unthemed .fc-divider, .fc-unthemed .fc-row, .fc-unthemed td{ background-color: transparent !important; border: none; border-color: transparent !important; }

  .taskList ul{ text-align: left; padding: 0 15px; }
  .taskList ul li{ list-style: none; display: inline-block; width: 100%; }
  .taskDetail{ float: left; }
  .taskDetail p{ text-align: left; padding: 0; }
  .taskStatus{ float: right; width: 70px; text-align: center; padding: 2px 5px; border-radius: 4px; color: #fff; }
  .fc-unthemed .fc-event .fc-content{ padding: 5px 25px; line-height: 20px; }

  .content-wrap section{ max-width: 100% !important; background-color: #fff; padding: 0 !important }
  .m-portlet.m-portlet--mobile {
      box-shadow: none;
  }
  .resetFilter{ float: left; margin-bottom: 10px; }

  .select2-container--open {
      z-index: 9999999
  }
</style>

<!-- Location -->
<style type="text/css">
    .editIcon, .deleteIcon{
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .action_btn{
        display: initial !important;
        background: rgba(239,239,239) !important;
    }
    .action_btn:hover{
        text-decoration: none;
    }
    #sample_1 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_1 > thead{
      font-size: 13px;
    }
    .form-control {
        border-radius: 20px;
    }
    .addLocations, .addMaterial{
        border: 1px solid;
        text-align: center;
        width: 30px;
        height: 30px;
        line-height: 30px;
        border-radius: 20px;
        background-color: darkgray;
        color: #fff;
        cursor: pointer;
        margin-top: 2px;
        margin-left: 10px;
    }
    .multiLoc.col-md-4{ margin-bottom: 10px; }
    .removeLoc,.removeMat{ font-size: 20px; margin-top: 5px;cursor: pointer; }
    .add_btn{
      color: #fff;
      background-color: #66D4C2;
      border-color: #66D4C2;
    }
    #portlet_ids{
      padding-left: 16px;
    }
    .locCreate{
      padding-right: 0px !important;
    }
    #sample_2 tbody td{
      text-align: left !important;
      font-size: 13px;
    }
    #sample_2 > thead{
      font-size: 13px;
    }
    #sample_3 tbody td{
      text-align: left !important;
      font-size: 13px;
    }
    #sample_3 > thead{
      font-size: 13px;
    }
     #sample_4 tbody td{
      text-align: left !important;
      font-size: 13px;
    }
    #sample_4 > thead{
      font-size: 13px;
    }
     #sample_5 tbody td{
      text-align: left !important;
      font-size: 13px;
    }
    #sample_5 > thead{
      font-size: 13px;
    }
     #sample_6 tbody td{
      text-align: left !important;
      font-size: 13px;
    }
    #sample_6 > thead{
      text-align: left;
      font-size: 13px;
    }
    .select2-container{ width: 100% !important; border-radius: 20px;}
  .select2-selection{ border-radius: 20px !important; }
  .form-control{ border-radius: 20px; }
  .m-form.m-form--fit .m-form__content, .m-form.m-form--fit .m-form__heading, .m-form.m-form--fit .m-form__group{
    padding-left: 20px; padding-right: 0px;
  }
  .addUsers{
      border: 1px solid;
      text-align: center;
      width: 30px;
      height: 30px;
      line-height: 30px;
      border-radius: 20px;
      background-color: darkgray;
      color: #fff;
      cursor: pointer;
      /*margin-top: 10px;*/
      /*margin-left: 10px;*/
  }
  .newCreate .col-md-2{ margin-top: 10px; }
  .removeMat{margin-left: 18px;}


    .action-switch{
        float: right;
        margin-top: -50px;
    }
  #sample_7 > thead {
    border: 0;
    /* background: #10ABD7 !important; */
    /* background: #1f73bc !important; */
    background: rgb(30,62,158) !important;
    color: white;
    vertical-align: middle;
  }
  table.dynmicTable > thead{
    background: rgb(30,62,158) !important;
    color: white;
    vertical-align: middle;
  }
  table.dynmicTable  thead > tr{
    background: rgb(30,62,158) !important;
    color: white;
    vertical-align: middle;
  }
</style>
<!-- End -->

<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />

<div class="m-content" style="padding: 15px 15px;">
  <div class="row col-md-12">
    <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
      <div class="tabs tabs-style-bar">
        <!-- <div class="text-left wec-text">
          <strong>Welcome <?=ucfirst($user_name);?></strong>
        </div> -->
        <nav>
          
            <style type="text/css">
              .tabs nav ul{
                width:100%;
                margin: 0;
              }
              .tabs nav ul li{
                flex: 0 !important;
                min-width: 14%;
              }
            </style>
          
          <ul>
      
      <!--- IN li id add by ankit ------>
          <?php if($user_role != 3) { ?>
            <li id="ank_man"><a href="#section-bar-1" class="icon icon-box">
                <!-- <span>User Creation</span> -->
                <span>Man</span>
              </a>
            </li>
          <?php } ?>
            <li id="ank_machine"><a href="#section-bar-2" class="icon icon-display">
                <span>Machine</span>
                <!-- <span>Resource Creation</span> -->
              </a>
            </li>
            <li id="ank_material"><a href="#section-bar-3" class="icon icon-tools">
                <!-- <span>Material</span> -->
                <span>Material</span>
              </a>
            </li>
            <li id="ank_area">
              <a href="#section-bar-6" class="icon icon-tools">
                <span>Area</span>
              </a>
            </li>
            <li id="ank_sap"><a href="#section-bar-4" class="icon icon-display">
                <span>SAP</span>
              </a>
            </li>
            <li id="ank_bot"><a href="#section-bar-5" class="icon icon-box">
                <span>BOT</span>
              </a>
            </li>
            <li id="shift_dashboard">
              <a href="#section-bar-7" class="icon icon-box" >
                <span>Shift</span>
              </a>
            </li>
          </ul>
        </nav>
        <div class="content-wrap">
            <section id="section-bar-1">
              <div class="row">
                <div class="col-md-12">
                <?php if($user_role !=5){ ?>
                <?php } ?>
                <div class="m-portlet m-portlet--mobile">
                  <div class="m-portlet__head">
                      <div class="m-portlet__head-caption">
                          <div class="m-portlet__head-title">
                              <span class="m-portlet__head-icon m--hide">
                                  <i class="la la-gear"></i>
                              </span>
                              <h3 class="m-portlet__head-text" >
                                  User Add
                              </h3>
                               <a href="<?=site_url();?>admin/user/csv_upload" class="btn" style="margin-top: 15px;">
                      <b>
                        <img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px"> Bulk Upload</b></a>
                          </div>
                      </div>
                  </div>
                  <?php $this->load->view("layout/flash_messages"); ?>
                  <!--begin::Form-->
                  <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/user/insert" id="userInsert" novalidate>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($user_id)) { ?>
                      <input type="hidden" name="user_id" id="user_id_id" value="<?=$user_id;?>">
                    <?php } ?>
                    <input type="hidden" name="user_qrcode" value="<?= isset($edit_data) && $edit_data->user_qrcode != NULL ? $edit_data->user_qrcode : '';?>">

                    <div class="m-portlet__body">
                      <div class="row col-md-12 userCreate">
                        
                        <?php if($edit_data): ?>
                        <div class="col-md-2 mb-3">
                          <div class="form-group m-form__group row">
                            <label class="form-label">User Role <span id="alert">*</span></label>
                            <select name="user_role" class="form-control m-select2" required id="userroleList" required="">
                              <option value="">--Select Role----</option>
                              <?php
                                $user_role_list = $this->CommonConnectionModel->getRoleList("user_role");
                                foreach ($user_role_list as $key => $value) {
                              ?>
                                <option value="<?=$value->role_id;?>" <?=isset($edit_data) && $edit_data->user_role == $value->role_id ? 'selected' : (!empty(set_value('user_role')) && set_value('user_role') == $value->role_id  ? 'selected' : '');?>><?=$value->role_name;?></option>
                              <?php
                                } 
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-2 mb-3">
                          <div class="form-group m-form__group row">
                            <label class="form-label">User Type <span id="alert">*</span></label>
                            <select class="form-control m-select2" id="userTypeList" name="user_type" required>
                              <option value="Normal" <?=isset($user_id) && $edit_data->user_type =='Normal' ? 'selected' : (!empty(set_value('user_type')) && set_value('user_type') == 'Normal' ? 'selected' : '');?>>Normal</option>
                              <option value="Approver" <?=isset($user_id) && $edit_data->user_type =='Approver' ? 'selected' :  (!empty(set_value('user_type')) && set_value('user_type') == 'Approver' ? 'selected' : '');?>>Approver</option>

                              <?php if(isset($user_id) && $edit_data->user_role == 3) { ?>
                              <option value="Operator" <?=isset($user_id) && $edit_data->user_type =='Operator' ? 'selected' : (!empty(set_value('user_type')) && set_value('user_type') == 'Operator' ? 'selected' : '');?>>Operator</option>
                              <?php } ?>
                            </select>
                          </div>
                        </div>
                        <?php else:?>
                          <input type="hidden" name="user_type" value="Normal">
                          <input type="hidden" name="user_role" value="3">
                        <?php endif;?>

                        <div class="col-md-2">
                          <div class="form-group m-form__group row">
                            <?php if($edit_data): ?>
                            <label class="form-label">
                              First Name <span id="alert">*</span>
                            </label>
                            <?php endif;?>
                            <input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->firstname : (!empty(set_value('firstname')) ? set_value('firstname') : '');?>" name="firstname[]" required="" placeholder="First Name *">
                          </div>
                        </div>
                        <div class="col-md-2">
                          <div class="form-group m-form__group row">
                            <?php if($edit_data): ?><label class="form-label">Last Name</label><?php endif;?>
                            <input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->lastname : (!empty(set_value('lastname')) ? set_value('lastname') : '');?>" name="lastname[]" placeholder="Last Name *">
                          </div>
                        </div>

                        <div class="col-md-2">
                          <div class="form-group m-form__group row">
                            <?php if($edit_data): ?><label class="form-label">Email <span id="alert">*</span></label><?php endif;?>
                            <input class="form-control m-input" type="email" value="<?=isset($user_id) ? $edit_data->email : (!empty(set_value('email')) ? set_value('email') : '');?>"  name="email[]" required="" readonly onfocus="this.removeAttribute('readonly');" placeholder="Email *">
                          </div>
                        </div>
                        <div class="col-md-2">
                          <div class="form-group m-form__group row">
                            <?php if($edit_data): ?><label class="form-label">Employee ID </label><?php endif;?>
                            <input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->employee_id : (!empty(set_value('employee_id')) ? set_value('employee_id') : '');?>"  name="employee_id[]"  placeholder=" Employee Id">
                          </div>
                        </div>
                        <div class="col-md-2">
                          <?php if(isset($user_id) && $user_id !=''){
                            $password_de = $this->Sitefunction->decrypt($edit_data->password);
                          }?>
                          <div class="form-group m-form__group row">
                            <?php if($edit_data): ?>
                              <label class="form-label">Password <span id="alert">*</span></label>
                              <i class="fa fa-eye" onclick="showPassword()" style="cursor: pointer; right: 15px; top: 40px; position: absolute;"></i>
                            <?php else:?>
                              <i class="fa fa-eye" onclick="showPassword()" style="cursor: pointer; right: 15px; top: 12px; position: absolute;"></i>
                            <?php endif;?>
                            
                            <input class="form-control m-input" type="password" value="<?=isset($user_id) ? $password_de : (!empty(set_value('password')) ? set_value('password') : '');?>" name="password[]" id="showPassword"  required="" placeholder="Password *">
                          </div>
                        </div>

                       <!--  <div class="col-md-2">
                          <div class="form-group m-form__group row">
                            <?php if($edit_data): ?><label class="form-label">Gender</label><?php endif;?>
                            <select class="form-control" id="gender" name="gender[]" placeholder="Gender">
                              <option value="male" <?=isset($user_id) && $edit_data->gender =='male' ? 'selected' : (!empty(set_value('gender')) && set_value('gender') == 'male' ? 'selected' : '');?>>Male</option>
                              <option value="female" <?=isset($user_id) && $edit_data->gender =='female' ? 'selected' : (!empty(set_value('gender')) && set_value('gender') == 'female' ? 'selected' : '');?>>Female</option>
                            </select>
                          </div>
                        </div> -->
                        <?php if(!isset($user_id)){?>
                        <div class="col-md-2 text-left">
                          <div class="fa fa-plus addUsers"></div> 
                        </div>
                         <?php }?>
                      </div>
                      <?php if(!isset($user_id)){?>
                     <!--  <div class="col-md-12 text-left">
                        <div class="fa fa-plus addUsers"></div> 
                      </div> -->
                      <?php }?>
                    </div>
                      <div class="newCreate"></div>

                    <div class="m-portlet__foot m-portlet__foot--fit">
                      <div class="m-form__actions">
                        <div class="row">
                          <div class="col-12 text-left">
                            <button type="Submit" class="btn btn-success">
                              Submit
                            </button>
                            <a href="<?=site_url();?>admin/users" type="reset" class="btn btn-secondary">
                              Cancel
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                  <div style="background-color: #F2F3F8;"><br></div>
                  <div class="m-portlet__body" id="portlet_ids">
                    <div id="divFilter">
                        <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                          <thead>
                            <tr>
                              <th width="25%">Action</th>
                              <th width="25%">Status</th>
                              <th>Name</th>
                              <th width="25%">Email</th>
                              <!-- <th>Gender</th> -->
                              <th>Modules</th>
                              <th>User Role</th>
                              <th>Profile</th>
                              <th>Email Notification</th>
                              <th>Push Notification</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                              if($user_list !=''){
                                foreach ($user_list as $key => $value) {

                                  $role_data = $this->CommonConnectionModel->getIdWiseData("user_role","role_id",$value->user_role);

                                  $department_name = "";
                                  $location_name = "";
                                  if($value->user_role !=4){
                                    $department_name = $this->User->getUserSelectedDepartmentName($value->user_id);
                                    $location_name = $this->User->getUserSelectedLocationName($value->user_id);
                                  }

                                  $modulesname = "";
                                  if($value->user_modules){
                                    $modulesname = $this->User->getUserGroupsAndModules($value->user_modules);
                                  }

                                  $site_data = $this->Sitefunction->getIdWiseData("sites","site_id",$value->site_id);
                                  $site_name = $site_data ? $site_data->site_name : "";
                                  $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$value->plant_id);
                                  $plant_name = $plant_data ? $plant_data->plant_name : "";

                                  $department_data = $this->Sitefunction->getIdWiseData("departments","department_id",$value->department_id);
                                  $department_name = $department_data->department_name ?? "";
                            ?>
                            <tr>
                              
                              <td>
                                <a href="<?=site_url();?>admin/user/add?user_id=<?=$value->user_id;?>&type=man"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
                                <?php if($user_role !=5){ ?>
                                <a href="<?=site_url();?>admin/user/delete/<?=$value->user_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
                                <?php } ?>

                                <i class="fa fa-sitemap mapUser control_icons ml-2" rel="<?=$value->user_id;?>" style="font-size: 20px;cursor: pointer;color: black;"></i>
                                
                                <?php if($value->user_qrcode !='') { ?>
                                              &nbsp;&nbsp;<a href="<?=site_url().QR_CODE_PATH."users/".$value->user_qrcode;?>" class="control_icons" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 10px;"><img src="<?=site_url().QR_CODE_PATH."users/".$value->user_qrcode;?>" width="30"></a>
                                              <?php } ?>

                                <button class="btn btn-secondary ml-2 mapAreabtn" rel="<?=$value->user_id;?>">Assign Area</button>

                              </td>
                              <td>
                                <input data-switch="true" class="user_status_change make-switch" rel="<?=$value->user_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->user_status) && $value->user_status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                              </td>
                              

                              <td><?=$value->firstname." ".$value->lastname;?></td>
                              <td><?=$value->email;?></td>
                              <!-- <td><?=$value->gender;?></td> -->
                              <td>
                                <?=$modulesname ? substr($modulesname->module_name,0,30) : "";?>
                              </td>
                              <td><?=$role_data->role_name;?></td>
                              <td>
                                <button type="button" class="btn btn-blueButton" data-toggle="modal" data-target="#viewmoremodel<?=$value->user_id;?>" >View Profile</button>
                                <!-- <a data-toggle="modal" data-target="#viewmoremodel<?=$value->user_id;?>" calss="btn btn-primary" style="text-decoration: underline;cursor: pointer;color:blue;">View Profile</a> -->
                                <div class="modal fade" id="viewmoremodel<?=$value->user_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
                                  <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title">
                                          User Profile
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">
                                            &times;
                                          </span>
                                        </button>
                                      </div>
                                      <div class="modal-body">
                                        <style type="text/css">
                                          .table th{
                                            font-weight: bold;
                                          }
                                        </style>
                                        <table class="table table-bordered">
                                          <tr>
                                            <th>Name</th>
                                            <td><?=$value->firstname." ".$value->lastname;?></td>
                                          </tr>
                                          <tr>
                                            <th>Employee Id</th>
                                            <td><?=$value->employee_id;?></td>
                                          </tr>
                                          <tr>
                                            <th>Site</th>
                                            <td><?=$site_name;?></td>
                                          </tr>
                                          <tr>
                                            <th>Plant</th>
                                            <td><?=$plant_name;?></td>
                                          </tr>
                                          <tr>
                                            <th>Area</th>
                                            <td><?=$department_name;?></td>
                                          </tr>
                                          <tr>
                                            <th>User type</th>
                                            <td><?=$value->user_type;?></td>
                                          </tr>
                                          <tr>
                                            <th>User role</th>
                                            <td><?=$role_data->role_name;?></td>
                                          </tr>
                                          <tr>
                                            <th>Modules</th>
                                            <td>
                                              <?php
                                                $user_modules = array_filter(explode(',', $modulesname->module_name));
                                                foreach ($user_modules as $keyM => $value_md) :
                                              ?>
                                                <div class="mb-3" style="display: flex;"><strong>(<?=$keyM+1;?>)&nbsp;<?=$value_md;?></strong>&nbsp;&nbsp;</div>
                                              <?php endforeach; ?>
                                            </td>
                                          </tr>
                                        </table>
                                        
                                        
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </td>
                              <td>
                                <input data-switch="true" class="user_notification_email make-switch" rel="<?=$value->user_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if($value->is_email_notification == 1){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
                              </td>
                              <td>
                                <input data-switch="true" class="user_notification_push make-switch" rel="<?=$value->user_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if($value->is_push_notification == 1){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
                              </td>
                            </tr>
                            <?php
                                }
                              }
                            ?>
                          </tbody>
                        </table>
                    </div>
                    <div class="form-group text-left">
                        <span class="btn btn-blueButton resetFilter">Reset</span>&nbsp;
                        <a href="javascript:void(0)" class="btn btn-success btn_filter">Load More</a>
                    </div>
                    <!--end: Datatable -->

                    <!-- Model -->
                      <div class="modal fade" id="map-usermodel" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header">
                              <h5 class="modal-title">
                                Map User
                              </h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                  &times;
                                </span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <div class="user-mapassigndiv">
                                
                              </div>
                            </div>
                              </div>
                          </div>
                      </div>
                    <!-- end  -->
                  </div>
                </div>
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
                                        <h3 class="m-portlet__head-text" >
                                            <?=$dylabels->resource_label;?> Add
                                        </h3>
                                         <a href="<?=site_url('admin/location/csv/add');?>" class="btn" style="margin-top: 15px;">
                                          <b>
                                            <img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px"> Bulk Upload
                                          </b>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php $this->load->view("layout/flash_messages"); ?>
                            <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url();?>admin/location/insert">

                              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                <?php if(isset($location_id)) { ?>
                                    <input type="hidden" name="location_id" value="<?=$location_id;?>">
                                <?php } ?>                      
                                <div class="m-portlet__body">
                                    <div class="row col-md-12">
                                        <div class="form-group m-form__group row col-md-4 locCreate" >
                                            <!-- <label for="example-email-input" class="form-label">
                                                Name <span class="required-star">*</span>
                                            </label> -->
                                            <input class="form-control m-input" type="text" value="<?=isset($location_id) ? $edit_data->location_name : '';?>" name="location_name[]" required="" placeholder="Resource Name *">

                                        </div>
                                        <?php if(!isset($location_id)) { ?>
                                        <div class="col-md-4 text-left">
                                            <div class="fa fa-plus addLocations"></div> 
                                        </div> 
                                        <?php } ?>   
                                    </div>
                                    <div class="newCreateResource"></div>
                                </div>
                                <div class="m-portlet__foot m-portlet__foot--fit">
                                    <div class="m-form__actions text-left">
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
                            <div style="background-color: #F2F3F8;"><br></div>
                        </div>
                    </div>
                </div>
                
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__body table-responsive">
                        <?php if($company_id == 78) { ?>
                          <div style="text-align: left;margin-bottom: 10px;">
                            <a href="<?=site_url();?>admin/formviaform/report/machinehistory/list" class="btn btn-primary" style="color: white;">Machine History Card</a>
                          </div>
                        <?php } ?>
                        <div id="location_list_div">
                            <table id="sample_2" class=" table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>Controls</th>
                                        <th>Resource Id</th>
                                        <th><?=$dylabels->resource_label;?> Name</th>
                                        <th><?=$dylabels->resource_label;?> Qrcode</th>
                                        <th>Status</th>
                                        <th>IOT Compatibility</th>
                                        <th>Addition info</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if($location_list){
                                            foreach ($location_list as $key => $value) {
                                              $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift_dashboard_setting","resource_id",$value->location_id);
                                    ?>
                                    <tr>
                                        <td>
                                            <?php $update_plant_id = isset($location_list_menu) ? "" : $value->plant_id; ?>
                                            <a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/location/list/<?=$update_plant_id;?>?location_id=<?=$value->location_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                            <?php if($user_role !=5){ ?>
                                            <a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/location/delete/<?=$value->location_id;?>?machine=2" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                            <?php } ?>
                                            <i class="fa fa-sitemap mapMachine control_icons ml-2" rel="<?=$value->location_id;?>" style="font-size: 20px;cursor: pointer;color: black;"></i>

                                            <!-- Add By Ankit -->
                                            <?php 
                                              if($value->compatibility_status == 0){
                                                  $style = "style='display: none !important;'"; 
                                              }else{
                                                  $style = ""; 
                                              } 
                                            ?>
                                            <!-- End Add By Ankit -->

                                            <!--<a class="btn action_btn" title="Resource Allocation" href="<?=site_url();?>admin/resource_allocation/list_map/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to Map Resource Allocation ?')"><i class="fa fa-tree" style="color: #000;"></i></a>-->
              
                                            <!-- <a class="btn action_btn" href="<?=site_url();?>admin/shift/create/list/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to create Shift ?')" title="Shift"><i class="fa fa-clock-o" style="color: #000;"></i></a> -->
                                            <a <?php echo $style; ?> class="btn action_btn" href="javascript:void(0)" data-toggle="modal" data-target="#setting_modal_<?=$value->location_id;?>" title="Shift Dashboard Setting"><i class="fa fa-clock-o" style="color: #000;"></i></a>

                      

                                            <a <?php echo $style; ?> class="btn action_btn" title="Parameter" href="<?=site_url();?>admin/resource_allocation/lists/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to create parameter to resource ?')"><i class="fa fa-tag" style="color: #000;"></i></a>

                                            <a class="btn action_btn" href="javascript:void(0)" data-toggle="modal" data-target="#dataTable_modal_<?=$value->location_id;?>" title="Meta data"><i class="fa fa-eye" style="color: #000;"></i></a>

                                            <div class="modal fade" id="dataTable_modal_<?=$value->location_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
                                              <div class="modal-dialog modal-lg" style="max-width: 1200px !important;">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title">
                                                     <?=$value->location_name;?> / Meta data
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                      <span aria-hidden="true">
                                                        &times;
                                                      </span>
                                                    </button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <table class="table dynmicTable table-responsive table-striped no-footer table-bordered" >
                                                      <thead>
                                                        <tr>
                                                          <th>Id</th>
                                                          <th>Name</th>
                                                          <th>Table Structure</th>
                                                          <th>Select Query</th>
                                                          <th>Get Data</th>
                                                          <th>Insert Query</th>
                                                        </tr>
                                                      </thead>
                                                      <tbody>
                                                        <?php 
                                                        $i_row_count = 0;
                                                        $row_table = "plc_floattable_".$value->location_id;
                                                        $dashboard_table = "plc_floattable_".$value->location_id."_dashboard";
                                                        $boolean_dashboard_table = "plc_floattable_".$value->location_id."_boolean_dashboard";
                                                        $countbool_table = "plc_floattable_".$value->location_id."_countbool";
                                                        if($this->db->table_exists($row_table)){
                                                          $i_row_count++;
                                                          $create_log = $this->db->query('SHOW CREATE TABLE '.$row_table)->row_array();
                                                          $tableField = $this->SitefunctionIot->tableFieldList($row_table);
                                                          $selquery = "SELECT id, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') as created_at";
                                                          $getdata_query = "";
                                                          $insert_query = "INSERT INTO ".$row_table." (";
                                                          $insert_value = "VALUE (";
                                                         
                                                          $u_count = 1;
                                                          foreach ($tableField as $fkey => $frow) {
                                                            if($u_count < count($tableField)){
                                                              $insert_query .= $frow.', ';
                                                              $getdata_query .= $frow.' : items.'.$frow.', <br />';
                                                              $insert_value .= '\'"+msg.payload.'.$frow.'+"\', ';
                                                            }else{
                                                              $insert_query .= $frow.')';
                                                              $getdata_query .= $frow.' : items.'.$frow;
                                                              $insert_value .= '\'"+msg.payload.'.$frow.'+"\')';
                                                            }
                                                            if($frow != 'id' && $frow != 'created_at'){
                                                              $selquery .= ", ".$frow;
                                                            }
                                                            $u_count++;
                                                          }
                                                          // $insert_query .= $insert_value;
                                                          $insert_data = (string) $insert_query.$insert_value;
                                                          $selquery .= " FROM ".$row_table;
                                                          ?>
                                                          <tr>
                                                            <td><?=$i_row_count;?></td>
                                                            <td style="white-space: normal !important;"><?=$row_table;?></td>
                                                            <td style="white-space: normal !important;">

                                                              <button class="btn action_btn" onclick="functionToCopyText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_text')" title="Copy to clipboard" style="padding:0;border: none;"><i class="fa fa-copy"></i></button>&nbsp;
                                                              <input type="checkbox" id="copy_text_new_<?=$value->location_id;?>_<?=$i_row_count;?>" name="copy_text_new_<?=$value->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_text')" value="1">
                                                              <label for="copy_text_new_<?=$value->location_id;?>_<?=$i_row_count;?>">Show Query</label>
                                                              &nbsp;<br/>
                                                              <span style="display:none;" id="copy_text_<?=$value->location_id;?>_<?=$i_row_count;?>"><?=$create_log['Create Table'];?></span>
                                                            </td>
                                                            <td style="white-space: normal !important;">
                                                              <button class="btn action_btn" onclick="functionToCopyText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_select')" title="Copy to clipboard" style="padding:0;border: none;"><i class="fa fa-copy"></i></button>
                                                              <input type="checkbox" id="copy_select_new_<?=$value->location_id;?>_<?=$i_row_count;?>" name="copy_select_new_<?=$value->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_select')" value="1">
                                                              <label for="copy_select_new_<?=$value->location_id;?>_<?=$i_row_count;?>">Show Query</label>
                                                              &nbsp;<br/>
                                                              <span style="display:none;" id="copy_select_<?=$value->location_id;?>_<?=$i_row_count;?>"><?=$selquery;?></span>
                                                              
                                                            </td>
                                                            <td style="white-space: normal !important;">
                                                              <button class="btn action_btn" onclick="functionToCopyText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_getdata')" title="Copy to clipboard" style="padding:0;border: none;"><i class="fa fa-copy"></i></button>
                                                              <input type="checkbox" id="copy_getdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>" name="copy_getdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_getdata')" value="1">
                                                              <label for="copy_getdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>">Show Query</label>
                                                              &nbsp;<br/>
                                                              <span style="display:none;" id="copy_getdata_<?=$value->location_id;?>_<?=$i_row_count;?>"><?=$getdata_query;?></span>
                                                            </td>
                                                            <td style="white-space: normal !important;">
                                                              <button class="btn action_btn" onclick="functionToCopyText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_insertdata')" title="Copy to clipboard" style="padding:0;border: none;"><i class="fa fa-copy"></i></button>
                                                              <input type="checkbox" id="copy_insertdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>" name="copy_insertdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>" onclick="functionToShowText(this,<?=$value->location_id;?>,<?=$i_row_count;?>,'copy_insertdata')" value="1">
                                                              <label for="copy_insertdata_new_<?=$value->location_id;?>_<?=$i_row_count;?>">Show Query</label>
                                                              &nbsp;<br/>
                                                              <span style="display:none;" id="copy_insertdata_<?=$value->location_id;?>_<?=$i_row_count;?>"><?=$insert_data;?></span>
                                                              </td>
                                                          </tr>
                                                        <?php }
                                                          if($this->db->table_exists($dashboard_table)){
                                                            $i_row_count++;
                                                            // $create_log = $this->db->query('SHOW CREATE TABLE '.$dashboard_table)->row_array();
                                                             ?>
                                                            <tr>
                                                              <td><?=$i_row_count;?></td>
                                                              <td style="white-space: normal !important;"><?=$dashboard_table;?></td>
                                                              <td style="white-space: normal !important;">
                                                              </td>
                                                              <td style="white-space: normal !important;"></td>
                                                              <td style="white-space: normal !important;"></td>
                                                              <td style="white-space: normal !important;"></td>
                                                            </tr>
                                                          <?php }
                                                          if($this->db->table_exists($boolean_dashboard_table)){
                                                            $i_row_count++; 
                                                            // $create_log = $this->db->query('SHOW CREATE TABLE '.$boolean_dashboard_table)->row_array();
                                                            ?>
                                                            <tr>
                                                              <td><?=$i_row_count;?></td>
                                                              <td style="white-space: normal !important;"><?=$boolean_dashboard_table;?></td>
                                                              <td style="white-space: normal !important;">
                                                              </td>
                                                              <td style="white-space: normal !important;"></td>
                                                              <td style="white-space: normal !important;"></td>
                                                              <td style="white-space: normal !important;"></td>
                                                            </tr>
                                                          <?php }
                                                          if($this->db->table_exists($countbool_table)){
                                                            $i_row_count++; 
                                                            // $create_log = $this->db->query('SHOW CREATE TABLE '.$countbool_table)->row_array();
                                                            ?>
                                                            <tr>
                                                              <td><?=$i_row_count;?></td>
                                                              <td style="white-space: normal !important;"><?=$countbool_table;?></td>
                                                              <td style="white-space: normal !important;">
                                                              </td>
                                                              <td style="white-space: normal !important;"></td>
                                                              <td style="white-space: normal !important;"></td>
                                                              <td style="white-space: normal !important;"></td>
                                                            </tr>
                                                          <?php }
                                                        ?>
                                                      </tbody>
                                                    </table>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>     
                      
                                            <div class="modal fade" id="setting_modal_<?=$value->location_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
                                              <div class="modal-dialog">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title">
                                                     <?=$value->location_name;?> / Shift Dashboard Setting
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                      <span aria-hidden="true">
                                                        &times;
                                                      </span>
                                                    </button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <form action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/shiftDashboardSettingAdd');?>" method="post" >
                                                       <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                       <input type="hidden" name="id" value="<?=(!empty($shift_data) ? $shift_data->id : '');?>">
                                                      <input type="hidden" name="resource_id" value="<?=$value->location_id;?>">
                                                      <div class="form-group">
                                                        <label>Key Tag</label>
                                                        <select class="form-control m-input"  name="boolean_tag" style="border-radius: 0;" required >
                                                          <option value="">Select Key Tag</option>
                                                          <?php 
                                                          $booleanTagList = $this->DigitalTwinModel->getResourceWiseTagList($value->location_id);
                                                          if(!empty($booleanTagList)){
                                                            foreach ($booleanTagList as $bk => $bv) {?>
                                                              <option value="<?=$bv->tag_id;?>" <?=(!empty($shift_data) && $shift_data->key_tag == $bv->tag_id ? 'selected' : '');?> ><?=$bv->tag_type;?></option>
                                                            <?php }
                                                          }
                                                          ?>
                                                        </select>
                                                      </div>
                                                      <div class="form-group">
                                                        <label>Value Tag</label>
                                                        <select class="form-control m-input" name="value_tag" style="border-radius: 0;" required >
                                                          <option value="">Select Value Tag</option>
                                                          <?php 
                                                          $counterTagList = $this->DigitalTwinModel->getResourceWiseTagList($value->location_id,"counter");
                                                          if(!empty($counterTagList)){
                                                            foreach ($counterTagList as $ck => $cv) {?>
                                                              <option value="<?=$cv->tag_id;?>" <?=(!empty($shift_data) && $shift_data->value_tag == $cv->tag_id ? 'selected' : '');?> ><?=$cv->tag_type;?></option>
                                                            <?php }
                                                          }
                                                          ?>
                                                        </select>
                                                      </div>
                                                      <div class="form-group">
                                                        <input type="submit" name="Submit" value="<?=(!empty($shift_data) ? 'Update' : 'Add');?>" class="btn btn-success" >
                                                      </div>
                                                    </form>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>                           
                                        </td>
                                        <td><?=$value->location_id;?></td>
                                        <td><?=$value->location_name;?></td>
                                        <td>
                                            <?php if($value->resource_qrcode) { ?>
                                            <a href="<?=site_url().QR_CODE_PATH."resources/".$value->resource_qrcode;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url().QR_CODE_PATH."resources/".$value->resource_qrcode;?>" width="30"></a>
                                            <?php } ?>
                                        </td>
                                        <td>
                                          <input data-switch="true" class="resource_status make-switch" rel="<?=$value->location_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?=$value->location_status ? "checked" : "";?> data-on-color="brand" >
                                        </td>
                                        <td>
                                          <div style="display:inline-flex;">
                                          <input data-switch="true" class="location_compatibility make-switch" rel="<?=$value->location_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->compatibility_status) && $value->compatibility_status == 1){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                                          <br>
                                          <?php 
                                            if($value->compatibility_status == 0){
                                                // echo $table_name = ''; 
                                            }else if($value->compatibility_status == 1){
                                                // echo $table_name = $value->plc_table_name; 
                                            ?>
                                            &nbsp;&nbsp;&nbsp;&nbsp;
                                            <a href="<?=site_url('admin/resource/iot/matrix/setting');?>/<?=$value->location_id;?>" class="btn btn-blueButton" target="_blank" rel="noopener noreferrer" style="margin-bottom: 4px;" >Add Matrix</a>
                                           <?php  } ?> 
                                           </div>
                                        </td>
                                        <td>
                                            <a class="btn btn-success" href="<?=site_url();?>admin/location/additionalinfo/add?location_id=<?=$value->location_id;?>" style="text-decoration: none;color: white;">Add/Edit Info</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                            }
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="form-group text-left">
                            <span class="btn btn-blueButton resetFilter">Reset</span>&nbsp;
                            <a href="javascript:void(0)" class="btn btn-success btn_location_filter">Load More</a>
                        </div>
                    </div>
                       <!-- Model -->
                      <div class="modal fade" id="map-machinemodel" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header">
                              <h5 class="modal-title">
                                Map Machine
                              </h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                  &times;
                                </span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <div class="machine-mapassigndiv">
                                
                              </div>
                            </div>
                              </div>
                          </div>
                      </div>
                    <!-- end  -->
                </div>

                <!-- End Location -->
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
                                        <h3 class="m-portlet__head-text" >
                                            Material Add
                                        </h3>
                                        <a href="<?=site_url('admin/material/csv/add');?>" class="btn" style="margin-top: 15px;">
                                          <b>
                                            <img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px"> Bulk Upload
                                          </b>
                                        </a>
                                    </div>
                                    <div class="action-switch">
                                      <a href="<?=site_url();?>admin/material/type" class="btn btn-success">Add Material Type</a>
                                      
                                    </div>
                                </div>
                            </div>
                            <?php $this->load->view("layout/flash_messages"); ?>
                            <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url('admin/material/insert');?>">

                              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                <div class="m-portlet__body">
                                    <div class="row col-md-12 ml-3">
                                        <div class="form-group m-form__group row col-md-4 matCreate" >
                                            <input class="form-control m-input" type="text" value="" name="material_name[]" required="" placeholder="Material Name *">
                                        </div>
                                        <div class="col-md-4 text-left">
                                            <div class="fa fa-plus addMaterial"></div> 
                                        </div>    
                                    </div>
                                    <div class="newCreateResource ml-3"></div>
                                </div>
                                <div class="m-portlet__foot m-portlet__foot--fit">
                                    <div class="m-form__actions text-left">
                                        <div class="row">
                                            <div class="col-12">
                                                <button type="Submit" class="btn btn-success">
                                                    Submit
                                                </button>
                                                <a  href="<?=site_url('admin/digital/twin');?>" type="reset" class="btn btn-secondary">
                                                    Cancel
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div style="background-color: #F2F3F8;"><br></div>
                        </div>
                    </div>
                </div>
              <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__body">
                    <div class="form-group text-left" style="display: none;">
                        <span class="btn btn-blueButton resetFilterMaterial">Reset</span>
                        <a href="<?=site_url()?>admin/material?type=material" class="float-right"><button class="btn btn-blueButton">Add Material</button></a> 
                    </div>
                    <div class="material_list_div">
                    <table id="sample_3" class="table-responsive table-bordered display nowrap" style="width:100%;">
                        <thead>
                            <tr>
                                <th>
                                    Action
                                </th>
                                <th title="Field #2">
                                    Material
                                </th>
                
                <th title="Field #2">
                  Material Qrcode
                </th>
                
                                <th title="Field #2">
                                    Material Type
                                </th>
                                <th title="Field #2">
                                    Material Code
                                </th>
                               <!--  <th title="Field #4">
                                    Plant Name
                                </th> -->
                                <th>
                                    Unit
                                </th>
                                <th>
                                    Initial Quantity
                                </th>
                                <th>
                                    Min Quantity
                                </th>
                                <th>
                                    Max Quantity
                                </th>
                                <th>
                                    Consumption
                                </th>
                                <th>
                                    Avg Consumption
                                </th>
                
                <th>
                                    Status
                                </th>
                
                <th>
                                    Addition info
                                </th>
                             </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(isset($material_list) && $material_list !=''){
                                    foreach ($material_list as $key => $value) {
                                        
                                        $material_id = $value->material_id;           
                            ?>
                            <tr>
                                <td>
                                    <a href="<?=site_url();?>admin/material/edit?material_id=<?=$value->material_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
                                    <?php if($user_role !=5){ ?>
                                    <a href="<?=site_url();?>admin/material/MaterialController/deleteMaterial/<?=$value->material_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
                                    <?php } ?>
                                    <i class="fa fa-sitemap mapMaterial control_icons ml-2" rel="<?=$value->material_id;?>" style="font-size: 20px;cursor: pointer;color: black;"></i>
                                </td>
                                <td>
                                    <?=$value->material_name;?>
                                </td>
                
                <td>
                  <?php if($value->material_qrcode) { ?>
                  <a href="<?=site_url().QR_CODE_PATH."material/".$value->material_qrcode;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url().QR_CODE_PATH."material/".$value->material_qrcode;?>" width="30"></a>
                  <?php } ?>
                </td>
                
                              <td>
                                  <?php 
                                  if($value->materialtype_id)
                                  { 
                                     $material_type_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$value->materialtype_id);

                                    echo $material_type_data->material_type;
                                  } ?>
                                </td>
                                <td>
                                    <?=$value->material_code;?>
                                </td>
                               <!--  <td>
                                    <?=$value->plant_name;?>
                                </td> -->
                    
                                <td>
                                    <?=$value->unit;?>
                                </td>
                                <td>
                                  <?=$value->initial_quantity;?>
                                </td>
                                <td>
                                    <?=$value->minimum_quantity;?>
                                </td>
                                <td>
                                    <?=$value->maximum_quantity;?>
                                </td>
                                <td>
                                    <?=$value->consumption;?>
                                </td>
                                <td>
                                    <?=$value->avg_consumption;?>
                                </td>
                
                <td>
                  <input data-switch="true" class="material_compatibility make-switch" rel="<?=$value->material_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->material_status) && $value->material_status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                                </td>
                
                <td>
                  <a class="btn btn-success" href="<?=site_url();?>admin/material/edit?material_id=<?=$value->material_id;?>" style="text-decoration: none;color: white;">Add/Edit Info</a>
                </td>
                
                                
                            </tr>
                            <?php
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                    </div>
                    <div class="form-group text-left">
                      <span class="btn btn-blueButton resetFilterMaterial">Reset</span>&nbsp;
                      <a href="javascript:void(0)" class="btn btn-success btn_material_filter">Load More</a>
                  </div>
                    <!--end: Datatable -->
                     <!-- Model -->
                      <div class="modal fade" id="map-materialmodel" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header">
                              <h5 class="modal-title">
                                Map Material
                              </h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">
                                  &times;
                                </span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <div class="material-mapassigndiv">
                                
                              </div>
                            </div>
                              </div>
                          </div>
                      </div>
                    <!-- end  -->
                </div>
                
              </div>
            </section>
            <section id="section-bar-6">
              <div class="m-portlet m-portlet--mobile">
                  <div class="m-portlet__body">
                      <table id="sample_6" class="table-bordered display nowrap" style="width:100%">
                          <thead>
                              <tr>
                                  <th>Action</th>
                                  <th>Area Name</th>
                                  <th>Plant Name</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php
                                  foreach ($area_list as $key => $value) {

                                    $array_arg = array("department_id"=>$value->department_id);
                                    $area_resources = $this->DigitalTwinModel->digitaltwinAreaResources($array_arg);

                              ?>
                              <tr>
                                  <td>
                                    <i class="fa fa-sitemap control_icons ml-2"  style="font-size: 20px;cursor: pointer;color: black;" data-toggle="modal" data-target="#areamapview<?=$value->department_id;?>"></i>
                                    <div class="modal fade" id="areamapview<?=$value->department_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">
                                              Area mapping : <?=$value->department_name;?>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">
                                                &times;
                                              </span>
                                            </button>
                                          </div>
                                          <form method="post" action="<?=site_url();?>admin/digitaltwin/areamapping/store" enctype="multipart/form-data">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="area_id" value="<?=$value->department_id;?>">
                                            <div class="modal-body">
                                                <div class="row col-md-12">
                                                  <div class="form-group" style="width: 100%;">
                                                    <label>Area modules</label><br>
                                                    <select class="form-control areamodules m-select2" name="area_modules[]" multiple="" style="width: 100%;">
                                                      <?php
                                                        $area_modules = $value->area_modules ? explode(',',$value->area_modules) : array();
                                                        foreach ($module_list as $key => $value_d) {
                                                      ?>
                                                        <option value="<?=$value_d->module_id;?>" <?=in_array($value_d->module_id, $area_modules) ? "selected" : "";?>><?=$value_d->module_name;?></option>
                                                      <?php
                                                        }
                                                      ?>
                                                    </select>
                                                  </div>
                                                  <div class="form-group" style="width: 100%;">
                                                    <label>Area Resources</label><br>
                                                    <select class="form-control arearesources m-select2" name="area_resources[]" multiple="" style="width: 100%;">
                                                      
                                                      <?php foreach ($area_resources as $value_d):?>
                                                        <option value="<?=$value_d->location_id;?>" selected><?=$value_d->location_name;?></option>
                                                      <?php endforeach;?>

                                                      <?php foreach ($resource_list as $value_d):?>
                                                        <option value="<?=$value_d->location_id;?>"><?=$value_d->location_name;?></option>
                                                      <?php endforeach;?>

                                                    </select>
                                                  </div>
                                                  
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="Submit" class="btn btn-success">Submit</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                          </form>
                                        </div>
                                      </div>
                                    </div>
                                  </td>
                                  <td><?=$value->department_name;?></td>
                                  <td><?=$value->plant_name;?></td>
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
                                        <h3 class="m-portlet__head-text" >
                                           SAP Add
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <?php $this->load->view("layout/flash_messages"); ?>
                            <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url('admin/alarms/sap/SAPController/addSAP');?>">

                              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                <?php if(isset($sap_id)) { ?>
                                    <input type="hidden" name="sap_id" value="<?=$sap_id;?>">
                                <?php } ?>                      
                                <div class="m-portlet__body">
                                    <div class="row col-md-12">
                                        <div class="form-group m-form__group col-md-4" style=" text-align: left;">
                                            <label for="example-email-input" class="form-label">
                                                API Name <span class="required-star">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value="<?=isset($sap_id) ? $sap_edit_data->sap_name : '';?>" name="sap_name" required="" placeholder="Api Name*">
                                        </div>
                                        <div class="form-group m-form__group col-md-4" style="padding-top: 0; text-align: left;">
                                          <label for="example-email-input" class="form-label">
                                                API URL <span class="required-star">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value="<?=isset($sap_id) ? $sap_edit_data->sap_url : '';?>" name="sap_url" required="" placeholder="API URL*">
                                        </div>
                                    </div>
                                    <div class="newCreateResource"></div>
                                </div>
                                <div class="m-portlet__foot m-portlet__foot--fit">
                                    <div class="m-form__actions text-left">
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
                            <div style="background-color: #F2F3F8;"><br></div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__body table-responsive">
                        <div id="location_list_div">
                            <table id="sample_4" class=" table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>Controls</th>
                                        <th>API Name</th>
                                        <th>API URL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if($sap_list){
                                            foreach ($sap_list as $sap_key => $sap_row) {
                                    ?>
                                    <tr>
                                        <td>
                                            <a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/digital/twin?sap_id=<?=$sap_row->sap_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                            <a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/alarms/sap/SAPController/deleteSAP/<?=$sap_row->sap_id ;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                            
                                        </td>
                                        <td><?=$sap_row->sap_name;?></td>
                                        <td><?=$sap_row->sap_url;?></td>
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
                                        <h3 class="m-portlet__head-text" >
                                            BOT Add
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <?php $this->load->view("layout/flash_messages"); ?>
                             <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url('admin/alarms/bot/BOTController/addBOT');?>">

                              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                <?php if(isset($bot_id)) { ?>
                                    <input type="hidden" name="bot_id" value="<?=$bot_id;?>">
                                <?php } ?>                      
                                <div class="m-portlet__body">
                                    <div class="row col-md-12">
                                        <div class="form-group m-form__group col-md-4" style=" text-align: left;">
                                            <label for="example-email-input" class="form-label">
                                                BOT Name <span class="required-star">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value="<?=isset($bot_id) ? $bot_edit_data->bot_name : '';?>" name="bot_name" required="" placeholder="BOT Name*">
                                        </div>
                                        <div class="form-group m-form__group col-md-4" style="padding-top: 0; text-align: left;">
                                          <label for="example-email-input" class="form-label">
                                                BOT URL <span class="required-star">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value="<?=isset($bot_id) ? $bot_edit_data->bot_url : '';?>" name="bot_url" required="" placeholder="BOT URL*">
                                        </div>
                                    </div>
                                    <div class="newCreateResource"></div>
                                </div>
                                <div class="m-portlet__foot m-portlet__foot--fit">
                                    <div class="m-form__actions text-left">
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
                            <div style="background-color: #F2F3F8;"><br></div>
                        </div>
                    </div>
                </div>
                  <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__body table-responsive">
                        <div id="location_list_div">
                            <table id="sample_5" class=" table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>Controls</th>
                                        <th>BOT Name</th>
                                        <th>BOT URL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if($bot_list){
                                            foreach ($bot_list as $bot_key => $bot_row) {
                                    ?>
                                    <tr>
                                        <td>
                                            <a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/digital/twin?bot_id=<?=$bot_row->bot_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                            <a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/alarms/bot/BOTController/deleteBOT/<?=$bot_row->bot_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                            
                                        </td>
                                        <td><?=$bot_row->bot_name;?></td>
                                        <td><?=$bot_row->bot_url;?></td>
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
                                      <h3 class="m-portlet__head-text" >
                                          Shift Add
                                      </h3>
                                  </div>
                              </div>
                          </div>
                          <?php $this->load->view("layout/flash_messages"); ?>
                           <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/addShift');?>">

                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                              <?php if(isset($shift_id)) { ?>
                                  <input type="hidden" name="shift_id" value="<?=$shift_id;?>">
                              <?php } ?>                      
                              <div class="m-portlet__body">
                                  <div class="row col-md-12">
                                      <div class="form-group m-form__group col-md-4" style=" text-align: left;">
                                          <label for="example-email-input" class="form-label">
                                              Shift Name <span class="required-star">*</span>
                                          </label>
                                          <input class="form-control m-input" type="text" value="<?=(!empty($shift_edit) ? $shift_edit->shift_name : '');?>" name="shift_name" required="" placeholder="Shift Name*">
                                      </div>
                                      <div class="form-group m-form__group col-md-4" style="padding-top: 0; text-align: left;">
                                        <label for="example-email-input" class="form-label">
                                              Start Time <span class="required-star">*</span>
                                          </label>
                                          <input class="form-control m-input" id="start_time" type="text" value="<?=(!empty($shift_edit) ? $shift_edit->start_time : '');?>" name="start_time" required="" placeholder="00:00:00" readonly >
                                      </div>
                                      <div class="form-group m-form__group col-md-4" style="padding-top: 0; text-align: left;">
                                        <label for="example-email-input" class="form-label">
                                              End Time <span class="required-star">*</span>
                                          </label>
                                          <input class="form-control m-input" id="end_time" type="text" value="<?=(!empty($shift_edit) ? $shift_edit->end_time : '');?>" name="end_time" required="" placeholder="00:00:00" readonly >
                                      </div>
                                  </div>
                              </div>
                              <div class="m-portlet__foot m-portlet__foot--fit">
                                  <div class="m-form__actions text-left">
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
                          <div style="background-color: #F2F3F8;"><br></div>
                      </div>
                  </div>
              </div>
              <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__body table-responsive">
                    <div id="location_list_div">
                        <table id="sample_7" class=" table-bordered display nowrap" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>Controls</th>
                                    <th>Shift Name</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    if($shift_list){
                                        foreach ($shift_list as $skey => $srow) {
                                ?>
                                <tr>
                                    <td>
                                        <a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/digital/twin?shift_id=<?=$srow->shift_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                        <!-- <a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/alarms/bot/BOTController/deleteBOT/<?=$bot_row->bot_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a> -->
                                        
                                    </td>
                                    <td><?=$srow->shift_name;?></td>
                                    <td><?=$srow->start_time;?></td>
                                    <td><?=$srow->end_time;?></td>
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
            </section>
          
        </div><!-- /content -->
      </div><!-- /tabs -->
      <!-- <div style="width:200px;margin: auto;"><hr><br><br></div> -->
      

    </div>
  </div>
</div>

<!-- Area Map model -->
<div class="modal fade" id="maparea" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Area Map
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-area"></div>
      </div>
    </div>
  </div>
</div>
<!-- Area End map model -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script>
  (function() {

    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });

  })();
</script>
<script type="text/javascript">
  var BootstrapTimepicker = function () {
    //== Private functions
    var demos = function () {
        // minimum setup
        $('#start_time').timepicker();
        $('#end_time').timepicker();
    }

    return {
        // public functions
        init: function() {
            demos(); 
        }
    };
}();

jQuery(document).ready(function() {    
    BootstrapTimepicker.init();
});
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
      /*white-space: normal;*/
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
  #sample_4 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
  #sample_6 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
  #sample_7 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
  #sample_7 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
      font-size: 13px;
  }
  #sample_7 > thead {
    font-size: 13px;
}
</style>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<!-- Add javaScript By Ankit -->

<script type="text/javascript">
 $(document ).ready(function(){
  var url_machine = '<?php echo $_GET["machine"] ?>';
  if(url_machine != ''){
    if(url_machine==2)
    {
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-2').addClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
      $('#section-bar-7').removeClass("content-current");
      
      $('#ank_material').removeClass("tab-current");
      $('#ank_man').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
      $('#shift_dashboard').removeClass("tab-current");
      $('#ank_machine').addClass("tab-current");
      
    }else if(url_machine==1){
      
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-1').addClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
      $('#section-bar-7').removeClass("content-current");
      
      $('#ank_material').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
      $('#shift_dashboard').removeClass("tab-current");
      $('#ank_man').addClass("tab-current");
      
    }else if(url_machine==3){
      
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').addClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
      $('#section-bar-7').removeClass("content-current");
      
      $('#ank_man').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
      $('#shift_dashboard').removeClass("tab-current");
      $('#ank_material').addClass("tab-current");
      
    }
    else if(url_machine==4){
      
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-4').addClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-7').removeClass("content-current");
      
      $('#ank_man').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_material').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#shift_dashboard').removeClass("tab-current");
      $('#ank_sap').addClass("tab-current");
      
    }
    else if(url_machine==5){
      
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
      $('#section-bar-7').removeClass("content-current");
      $('#section-bar-5').addClass("content-current");
      
      $('#ank_man').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_material').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
      $('#shift_dashboard').removeClass("tab-current");
      $('#ank_bot').addClass("tab-current");
      
    }
    else if(url_machine==6){
      
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-7').removeClass("content-current");
      $('#section-bar-6').addClass("content-current");
      
      $('#ank_man').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_material').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
      $('#shift_dashboard').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_area').addClass("tab-current");
      
    }
    else if(url_machine==7){
      
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-6').removeClass("content-current");
      $('#section-bar-7').addClass("content-current");
      
      $('#ank_man').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_material').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_area').removeClass("tab-current");
      $('#shift_dashboard').addClass("tab-current");
      
    }
    // shift_dashboard
  }
  
});

$(document).on('click', '#ank_sap', function(){
  $('#section-bar-1').removeClass("content-current");
  $('#section-bar-2').removeClass("content-current");
  $('#section-bar-3').removeClass("content-current");
  $('#section-bar-4').addClass("content-current");
  $('#section-bar-5').removeClass("content-current");
  $('#section-bar-7').removeClass("content-current");
  
  $('#ank_man').removeClass("tab-current");
  $('#ank_machine').removeClass("tab-current");
  $('#ank_material').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#shift_dashboard').removeClass("tab-current");
  $('#ank_sap').addClass("tab-current");
});
$(document).on('click', '#ank_bot', function(){
  $('#section-bar-1').removeClass("content-current");
  $('#section-bar-2').removeClass("content-current");
  $('#section-bar-3').removeClass("content-current");
  $('#section-bar-4').removeClass("content-current");
  $('#shift_dashboard').removeClass("tab-current");
  $('#section-bar-5').addClass("content-current");
  $('#section-bar-7').removeClass("content-current");
  
  $('#ank_man').removeClass("tab-current");
  $('#ank_machine').removeClass("tab-current");
  $('#ank_material').removeClass("tab-current");
  $('#ank_sap').removeClass("tab-current");
  $('#ank_bot').addClass("tab-current");
});

$(document).on('click', '#ank_man', function(){
  
  $('#section-bar-2').removeClass("content-current");
  $('#section-bar-3').removeClass("content-current");
  $('#section-bar-1').addClass("content-current");
  $('#section-bar-5').removeClass("content-current");
  $('#section-bar-4').removeClass("content-current");
  $('#section-bar-7').removeClass("content-current");
  
  $('#ank_material').removeClass("tab-current");
  $('#ank_machine').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#ank_sap').removeClass("tab-current");
  $('#shift_dashboard').removeClass("tab-current");
  $('#ank_man').addClass("tab-current");
});

$(document).on('click', '#ank_material', function(){
  
  $('#section-bar-1').removeClass("content-current");
  $('#section-bar-2').removeClass("content-current");
  $('#section-bar-3').addClass("content-current");
  $('#section-bar-5').removeClass("content-current");
  $('#section-bar-4').removeClass("content-current");
  $('#section-bar-7').removeClass("content-current");
  
  $('#ank_man').removeClass("tab-current");
  $('#ank_machine').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#ank_sap').removeClass("tab-current");
  $('#shift_dashboard').removeClass("tab-current");
  $('#ank_material').addClass("tab-current");
});

$(document).on('click', '#ank_machine', function(){
  
  $('#section-bar-1').removeClass("content-current");
  $('#section-bar-3').removeClass("content-current");
  $('#section-bar-2').addClass("content-current");  
  $('#section-bar-5').removeClass("content-current");
  $('#section-bar-4').removeClass("content-current");
  $('#section-bar-7').removeClass("content-current");
  
  $('#ank_material').removeClass("tab-current");
  $('#ank_man').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#ank_sap').removeClass("tab-current");
  $('#shift_dashboard').removeClass("tab-current");
  $('#ank_machine').addClass("tab-current");
});

$(document).on('click', '#shift_dashboard', function(){  
  $('#section-bar-1').removeClass("content-current");
  $('#section-bar-3').removeClass("content-current");
  $('#section-bar-2').removeClass("content-current");  
  $('#section-bar-5').removeClass("content-current");
  $('#section-bar-4').removeClass("content-current");
  $('#section-bar-7').addClass("content-current");
  
  $('#ank_material').removeClass("tab-current");
  $('#ank_man').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#ank_sap').removeClass("tab-current");
  $('#ank_machine').removeClass("tab-current");
  $('#shift_dashboard').addClass("tab-current");
});

</script>

<script type="text/javascript">
  function functionToCopyText(current,rc_id,id_id,query_type = "") {

    var copytextId = "#"+query_type+"_"+rc_id+"_"+id_id;
    var copy_value = $(copytextId).text();
    // console.log(copy_value);

    var $temp = $('<input id="test">');
    $("body").append($temp);
    const input = document.getElementById('test');
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copy_value);
    $temp.remove();
    swal("Copy to clipboard!", "", "success");

  }
  function functionToShowText(checkboxOjb,rc_id,id_curr,id_type = ''){
    var copytextId = "#"+id_type+"_"+rc_id+"_"+id_curr;
    if(checkboxOjb.checked) {
      $(copytextId).show();
    }else{
      $(copytextId).hide();
    }
  }
  $('#sample_3').on('switchChange.bootstrapSwitch', '.material_compatibility', function(e, state) {
        
        var status = e.target.checked;
        var material_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/material/MaterialController/materialStatusChange',
            data:{status:status,material_id:material_id,'csrf_token':csrf_token},   
            success:function(data){
        //console.log(data);
                location.reload();
            }
        });
    });
</script>

<!-- End Add javaScript By Ankit -->

<script type="text/javascript">
  $('#sample_1').on('switchChange.bootstrapSwitch', '.user_status_change', function(e, state) {
        
        var status = e.target.checked;
        var user_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        // alert(csrf_token);
        $.ajax({
            type: 'POST',
            url: site_url+'admin/user/UserController/userStatusChange',
            data:{status:status,user_id:user_id,'csrf_token':csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    });
</script>
<script type="text/javascript">
  $("#sample_7").DataTable({
    dom: 'Bfrtip',
    order: [],
    buttons: [
      {extend: 'excel', text: 'Export to Excel'}  //'excel'
    ],
      aoColumnDefs: [
      {
        bSortable: false,
        aTargets: [ -1 ]
      },
      {
        bSortable: false,
        aTargets: [ -2 ]
      }
    ]
  });
  $('#sample_1').dataTable({
    dom: 'Bfrtip',
    order: [],
    "drawCallback": function( settings ) {
          $(".user_status_change").bootstrapSwitch();
          $(".user_notification_email").bootstrapSwitch();
          $(".user_notification_push").bootstrapSwitch();
      },
    buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
      {
        bSortable: false,
        aTargets: [ -1 ]
      },
      {
        bSortable: false,
        aTargets: [ -2 ]
      }
    ]
  });
  $(document).on('click', '.resetFilter', function(){
      $('#sample_1').DataTable().destroy();
      $('.dt-buttons').hide();
      $('#sample_1_filter').hide();
      $('#sample_1_info').hide();
      // $('#sample_1_paginate').hide();
      $("#sample_1").DataTable({
          dom: 'Bfrtip',
      order: [],
      "drawCallback": function( settings ) {
            $(".user_status_change").bootstrapSwitch();
            $(".user_notification_email").bootstrapSwitch();
            $(".user_notification_push").bootstrapSwitch();
        },
      buttons: [
              {extend: 'excel', text: 'Export to Excel'}  //'excel'
          ],
          aoColumnDefs: [
        {
          bSortable: false,
          aTargets: [ -1 ]
        },
        {
          bSortable: false,
          aTargets: [ -2 ]
        }
      ]
      });
    });

  $('#sample_6').dataTable({
    dom: 'Bfrtip',
    order: [],
    "drawCallback": function( settings ) {
        $(".areamodules").select2({placeholder:"Select Module"});
        $(".arearesources").select2({placeholder:"Select Resource"});
    },
    buttons: [
        {extend: 'excel', text: 'Export to Excel'}  //'excel'
    ],
    aoColumnDefs: [
      {
        bSortable: false,
        aTargets: [ -1 ]
      }
    ]
  });
</script>
<script type="text/javascript">
  $("#sample_1").on("click", ".mapUser", function(){
    var user_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/user/UserController/userMapView',
        data:{user_id:user_id},   
        success:function(data){
          $(".user-mapassigndiv").html(data);
            $('#map-usermodel').modal('toggle');
        }
    });
  });
</script>

<script type="text/javascript">
  $("#sample_2").on("click", ".mapMachine", function(){
    var machine_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/settings/infra/infraSettings/LocationController/machineMapView',
        data:{machine_id:machine_id},   
        success:function(data){
          $(".machine-mapassigndiv").html(data);
            $('#map-machinemodel').modal('toggle');
        }
    });
  });
</script>

<script type="text/javascript">
  $("#sample_3").on("click", ".mapMaterial", function(){
    var material_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/material/MaterialController/materialMapView',
        data:{material_id:material_id},   
        success:function(data){
          $(".material-mapassigndiv").html(data);
            $('#map-materialmodel').modal('toggle');
        }
    });
  });
</script>

<!-- Location -->

<script type="text/javascript">
    $('#sample_2').on('switchChange.bootstrapSwitch', '.location_compatibility', function(e, state) {
        
        var status = e.target.checked;
        var location_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/settings/infra/infraSettings/LocationController/locationCompatibilityChange',
            data:{status:status,location_id:location_id,'csrf_token':csrf_token},   
            success:function(data){
              console.log(data);

        window.location.href = site_url+'admin/digital/twin?machine=2';
            }
        });
    });
    $('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        "drawCallback": function( settings ) {
            $(".location_compatibility").bootstrapSwitch();
            $(".resource_status").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            },
            {
                bSortable: false,
                aTargets: [ -2 ]
            },
            {
                bSortable: false,
                aTargets: [ -3 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_2').DataTable().destroy();
            $('.dt-buttons').hide();
            $('#sample_2_filter').hide();
            $('#sample_2_info').hide();
            $("#sample_2").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                },
                {
                    bSortable: false,
                    aTargets: [ -2 ]
                },
                {
                    bSortable: false,
                    aTargets: [ -3 ]
                }
            ]
        });
    });

    $(document).on('click', '.addLocations', function(){
        $('.newCreateResource').append('<div class="locDiv row col-md-12"><div class="multiLoc col-md-4 ">'+$('.locCreate').html()+'</div></div>');

        //var length = $('.multiUser').length;

        $('.multiLoc').find(':input').addClass('col-md-11');

        $('.locDiv').last().append('<div class=""><span class="removeLoc fa fa-trash-o"></span></div>');
        
    });
    $(document).on('click', '.addMaterial', function(){
        $('.newCreateResource').append('<div class="locDiv mb-3 col-md-12"><div class="form-group m-form__group row col-md-4">'+$('.matCreate').html()+'</div></div>');

        //var length = $('.multiUser').length;

        $('.multiLoc').find(':input').addClass('col-md-11');

        $('.locDiv').last().append('<div class="col-md-4 text-left"><span class="removeMat fa fa-trash-o"></span></div>');
        
    });

    $(document).on('click', '.removeLoc', function(){
        $(this).parent().parent().remove();
    })
    $(document).on('click', '.removeMat', function(){
        $(this).parent().parent().remove();
    })
</script>
<script type="text/javascript">
  $('#sample_3').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
    $(document).on('click', '.resetFilterMaterial', function(){
        $('#sample_3').DataTable().destroy();

        $("#sample_3").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ 0 ]
                }
            ]
        });
    });
</script>
<script type="text/javascript">
  $('#sample_4').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
  $('#sample_5').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
</script>
<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
  var site_id = "<?=$edit_data->site_id;?>";
  var plant_id = "<?=$edit_data->plant_id;?>";
</script> 
<?php } ?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

  $('#userroleList').select2({
    placeholder:"Select User Role"
    });   
    $('#userTypeList').select2({
    placeholder:"Select User Type"
    });
    $('#user_modules').select2({
    placeholder:"Select Modules"
    });

    $('.areamodules').select2({
      placeholder:"Select Module"
    });
    $('.arearesources').select2({
      placeholder:"Select Resource"
    });
</script>

<script type="text/javascript">
$('#userroleList').on('change',function (){
  var user_role = $(this).val();
  if(user_role ==4){
    $("#plantListDiv").css("display","none");
  }else{
    $("#plantListDiv").css("display","block");
  }

  if(user_role ==3 || user_role ==5 || user_role == 6){
    $("#DepartmentLocationDiv").css("display","inline-flex");
  }else{
    $("#DepartmentLocationDiv").css("display","none");
  }

  if(user_role == 3){
    var optionExists = ($('#userTypeList option[value="Operator"]').length > 0);
    if(!optionExists){
      var o = new Option("Operator", "Operator");
      $(o).html("Operator");
      $("#userTypeList").append(o);
    }
  }else{
    $("#userTypeList option[value='Operator']").remove();
  }

}).trigger('change');

</script>

<?php if($user_role == 4) { ?>
<script type="text/javascript">
  var site_id = "<?=$SITE_ID;?>";
  getPlantList_user(site_id);
</script>
<?php } ?>

<script type="text/javascript">
  
  $('#locationListSelect2').on('select2:select', function(e) {
    var location_id= $(this).val();
    getApproverListLocationWise(location_id);
  });
  $('#locationListSelect2').on('select2:unselect', function(e) {
    var location_id= $(this).val();
    getApproverListLocationWise(location_id);
  });
  $('#departmentListSelect2').on('select2:unselect', function(e) {
    var location_id= $("#locationListSelect2").val();
    getApproverListLocationWise(location_id);
  });
  $(document).on('click', '.addUsers', function(){
    $('.newCreate').append('<div class="multiUser row col-md-12 ">'+$('.userCreate').html()+'</div>');

    $('.newCreate').find('input[name="user_type"]').remove();
    $('.newCreate').find('input[name="user_role"]').remove();

    var length = $('.multiUser').length;//alert(length);
    //$('#user_modules').addClass('user_modules');

    //$('.multiUser').last().addClass('.user_modules');

    $('#user_modules').select2({
      placeholder:"Select Modules"
      });
  })
  
  function getApproverListLocationWise(location_id)
  { 
    var department_id = $("#departmentListSelect2").val();
    
    $.ajax({
        url : site_url+"admin/audit/ChecksheetController/ApproverListLocationWise",
        type : 'GET',
        data : {location_id:location_id,department_id:department_id},
        timeout: 10000,
        dataType: "json",
        success : function(data) { 
        var $select_line = $('#subResourceList');
        var options = $select_line.data('select2').options.options;
        $select_line.empty();
        $.each(data.subresource_list, function(key, value) {
          $select_line.append("<option value=\"" + value.subresource_id + "\">" + value.subresource_name + "</option>");
        });
        },
        error : function(request,error)
        {
            alert("Request: "+JSON.stringify(request));
        }
    });
  }

  function showPassword() {
    /*var x = document.getElementById("showPassword");
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }*/
  }

  $(document).on('click', '.fa-eye', function(){
    var y = $(this).parent().find(':input');
    if(y.attr('type') === "password"){
      y.attr('type','text');
    } else {
      y.attr('type','password');;
    }
    //alert(y); 
  });
</script>
<script type="text/javascript">
    $(document).on('click', '.btn_filter',function(){
        $.ajax({
            url : site_url+"admin/settings/digital_twin/DigitaltwinController/dashboardDigitalTwinFilter",
            type : 'GET',
            success : function(data) { 
                $('#divFilter').html(data);
                $('.btn_filter').hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(document).on('click', '.btn_location_filter',function(){
        $.ajax({
            url : site_url+"admin/settings/digital_twin/DigitaltwinController/dashboardDigitalTwinLocationFilter",
            type : 'GET',
            success : function(data) { 
                $('#location_list_div').html(data);
                $('.btn_location_filter').hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(document).on('click', '.btn_material_filter',function(){
        $.ajax({
            url : site_url+"admin/settings/digital_twin/DigitaltwinController/dashboardDigitalTwinMaterialFilter",
            type : 'GET',
            success : function(data) { 
                $('.material_list_div').html(data);
                $('.btn_material_filter').hide();
            }
        });
    });
</script>

<!-- End -->

<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_email', function(e, state) {
        var status = e.target.checked;
        var user_id = $(this).attr("rel");
        var type = "email";
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/user/UserController/userNotificationStatusChange',
            data:{status:status,id:user_id,type:type,'csrf_token':csrf_token},   
            success:function(data){
              location.reload();
            }
        });
    }); 
</script>
<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_push', function(e, state) {
        var status = e.target.checked;
        var user_id = $(this).attr("rel");
        var type = "push";
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/user/UserController/userNotificationStatusChange',
            data:{status:status,id:user_id,type:type,'csrf_token':csrf_token},   
            success:function(data){
              location.reload();
            }
        });
    }); 
</script>
<script type="text/javascript">
    $('#sample_2').on('switchChange.bootstrapSwitch', '.resource_status', function(e, state) {
        var status = e.target.checked;
        var location_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/settings/infra/infraSettings/LocationController/locationStatusChange',
            data:{status:status,id:location_id,'csrf_token':csrf_token},   
            success:function(data){
              // location.reload();
              window.location.href = site_url+'admin/digital/twin?machine=2';
            }
        });
    }); 
</script>

<script type="text/javascript">
  $(document).on('click', '.mapAreabtn',function(e){
    e.preventDefault();
    var user_id = $(this).attr("rel");
    $.ajax({
      type: 'get',
      url: site_url+"/admin/user/UserController/mapAreaView",
      data:{user_id},   
      success:function(data){
        $(".map-area").html(data);
        $('#maparea').modal('toggle');
      }
    });
  });
</script>