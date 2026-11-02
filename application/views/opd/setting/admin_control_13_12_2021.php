<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];

$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$dylabels = $this->Sitefunction->getDynamicLables();
if(!empty($active_tab) && $active_tab != ''){
  $tab_type = $active_tab;
}else{
  $tab_type = isset($_GET['active_tab']) ? $_GET['active_tab'] : '';
}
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
      background: rgb(30,62,158) !important;
      color: white;
      vertical-align: middle;
      border: 0;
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
            <li id="ank_man"><a href="#section-bar-1" class="icon icon-box">
                <!-- <span>User Creation</span> -->
                <span>Area</span>
              </a>
            </li>
            <li id="ank_machine"><a href="#section-bar-2" class="icon icon-display">
                <span>Employee</span>
              </a>
            </li>
            <li id="ank_material"><a href="#section-bar-3" class="icon icon-tools">
                <!-- <span>Material</span> -->
                <span>Medicine</span>
              </a>
            </li>
            <li id="ank_area">
              <a href="#section-bar-6" class="icon icon-tools">
                <span>Prescribed By</span>
              </a>
            </li>
            <li id="ank_sap"><a href="#section-bar-4" class="icon icon-display">
                <span>Sickness tag</span>
              </a>
            </li>
          </ul>
        </nav>
        <div class="content-wrap">
            <section id="section-bar-1">
              <div class="row">
                <div class="col-md-12">
                <div class="m-portlet m-portlet--mobile">
                  <!-- <div class="m-portlet__head">
                      <div class="m-portlet__head-caption">
                          <div class="m-portlet__head-title">
                              <span class="m-portlet__head-icon m--hide">
                                  <i class="la la-gear"></i>
                              </span>
                              <h3 class="m-portlet__head-text" >
                                  Area Add
                              </h3>
                          </div>
                      </div>
                  </div>
                  <?php $this->load->view("layout/flash_messages"); ?>
                  <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/opd/OPDDashboardController/areaAdd" id="userInsert" novalidate>
                    <input type="hidden" name="module_id" value="<?=$module_id;?>">
                    <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                    <div class="m-portlet__body">
                      <div class="row col-md-12 userCreate">
                        <div class="col-md-4 mb-3">
                          <div class="form-group m-form__group row">
                            <label class="form-label">Area Name <span id="alert">*</span></label>
                            <input type="text" class="form-control m-input" name="area_name" value="">
                          </div>
                        </div>
                      </div>
                    </div>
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
                  </form> -->
                  <div style="background-color: #F2F3F8;"><br></div>
                  <div class="m-portlet__head">
                      <div class="m-portlet__head-caption">
                          <div class="m-portlet__head-title">
                              <span class="m-portlet__head-icon m--hide">
                                  <i class="la la-gear"></i>
                              </span>
                              <h3 class="m-portlet__head-text" >
                                  Area List
                              </h3>
                          </div>
                      </div>
                  </div>
                  <?php $this->load->view("layout/flash_messages"); ?>
                  <div class="m-portlet__body" id="portlet_ids">
                    <div class="table-responsive" id="divFilter">
                        <table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
                          <thead>
                            <tr>
                              <th>Action</th>
                              <th>Area</th>
                              <th>Plant</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php if(!empty($department_list)) : $d_counter = 0; ?>
                              <?php foreach ($department_list as $dkey => $drow) : ?>
                                <?php $d_counter++;
                                    $array_arg = array("department_id"=>$drow->department_id);
                                    $area_resources = $this->DigitalTwinModel->digitaltwinAreaResources($array_arg);
                                ?>
                                <tr>
                                  <!-- <td><?=$d_counter;?></td> -->
                                  <td>
                                    <i class="fa fa-sitemap control_icons ml-2"  style="font-size: 20px;cursor: pointer;color: black;" data-toggle="modal" data-target="#areamapview<?=$drow->department_id;?>"></i>
                                    <div class="modal fade" id="areamapview<?=$drow->department_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">
                                              Area mapping : <?=$drow->department_name;?>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">
                                                &times;
                                              </span>
                                            </button>
                                          </div>
                                          <form method="post" action="<?=site_url();?>/admin/opd/OPDDashboardController/areaMappingStore" enctype="multipart/form-data">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="area_id" value="<?=$drow->department_id;?>">
                                            <div class="modal-body">
                                                <div class="row col-md-12">
                                                  <div class="form-group" style="width: 100%;">
                                                    <label>Area modules</label><br>
                                                    <select class="form-control areamodules m-select2" name="area_modules[]" multiple="" style="width: 100%;">
                                                      <?php
                                                        $area_modules = $drow->area_modules ? explode(',',$drow->area_modules) : array();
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
                                  <td><?=$drow->department_name;?></td>
                                  <td><?=$drow->plant_name;?></td>
                                </tr>
                              <?php endforeach; ?>
                            <?php endif; ?>
                          </tbody>
                        </table>
                    </div>
                    <!--end: Datatable -->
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
                                            Employee Add
                                        </h3>
                                        <a href="<?=site_url('admin/opd/employee/bulk/upload');?>" class="btn" style="margin-top: 15px;"><b><img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px"> Bulk Upload</b></a>
                                    </div>
                                </div>
                            </div>
                            <?php $this->load->view("layout/flash_messages"); ?>
                            <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url('admin/opd/OPDDashboardController/addEmployee')?>" enctype="multipart/form-data" >  
                              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                              <input type="hidden" name="module_id" value="<?=$module_id;?>">       
                              <input type="hidden" name="emp_id" value="<?=(!empty($emp_edit) ? $emp_edit->emp_id : '');?>">           
                                <div class="m-portlet__body">
                                    <div class="row col-md-12">
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label for="example-email-input" class="form-label"> First Name <span class="validate">*</span> </label>
                                          <input class="form-control m-input" type="text" value="<?=(!empty($emp_edit) ? $emp_edit->firstname : '');?>" name="firstname" required="required" />
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label for="example-email-input" class="form-label"> Last Name </label>
                                          <input class="form-control m-input" type="text" value="<?=(!empty($emp_edit) ? $emp_edit->lastname : '');?>" name="lastname" />
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                        <label class="form-label"> Father's Name </label>
                                        <input class="form-control m-input" type="father_name" value="<?=(!empty($emp_edit) ? $emp_edit->father_name : '');?>" name="father_name" />
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Email
                                          </label>
                                          <input class="form-control m-input" type="email"  value="<?=(!empty($emp_edit) ? $emp_edit->employee_email : '');?>" name="employee_email"/>
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Mobile No.
                                          </label>
                                          <input class="form-control m-input" type="text"  maxlength="10"  value="<?=(!empty($emp_edit) ? $emp_edit->mobile : '');?>" name="mobile" />
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label for="example-text-input" class="form-label">
                                            Blood Group
                                          </label>
                                          <select class="form-control" id="blood_group" name="blood_group">
                                            <option value="">---Select---</option>
                                            <option value="O-" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'O-'){ ?> selected="selected"<?php }} ?>>O-</option>
                                            <option value="O+" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'O+'){ ?> selected="selected"<?php }} ?>>O+</option>
                                            <option value="A-" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'A-'){ ?> selected="selected"<?php }} ?> >A-</option>
                                            <option value="A+" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'A+'){ ?> selected="selected"<?php }} ?>>A+</option>
                                            <option value="B-" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'B-'){ ?> selected="selected"<?php }} ?>>B-</option>
                                            <option value="B+" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'B+'){ ?> selected="selected"<?php }} ?>>B+</option>
                                            <option value="AB-" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'AB-'){ ?> selected="selected"<?php }} ?>>AB-</option>
                                            <option value="AB+" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'AB+'){ ?> selected="selected"<?php }} ?>>AB+</option>
                                          </select>
                                        </div>
                                      </div>
                                    </div>
                                    <br>
                                    <div class="row col-md-12">
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row" id="plantListDiv">
                                          <label for="example-text-input" class="form-label">
                                            Gender <span class="validate">*</span>
                                          </label>
                                          <select class="form-control" id="genderList" name="gender" required>
                                          <option value="">---Select---</option>
                                            <option value="Male" <?php if(isset($emp_edit)){if($emp_edit->gender == 'Male'){ ?> selected="selected"<?php }} ?>>Male</option>
                                            <option value="Female" <?php if(isset($emp_edit)){if($emp_edit->gender == 'Female'){ ?> selected="selected"<?php }} ?>>Female</option>              
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            DOB <span class="validate">*</span>
                                          </label>
                                          <input class="form-control m-input" autocomplete="off" type="date" value="<?=isset($emp_edit) ? $emp_edit->emp_dob : '';?>" id="dob" name="dob" onchange="getAge()" required="required">
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Age In Year
                                          </label>
                                          <input class="form-control m-input" autocomplete="off" type="number" value="<?=isset($emp_edit) ? $emp_edit->age : '';?>" id="age" name="age" readonly style="background: #eee;">
                                        </div>
                                      </div>
                                      <div class="col-md-3">
                                        <div class="form-group m-form__group row">
                                          <label for="example-text-input" class="form-label">
                                            Department <span class="validate">*</span>
                                          </label>
                                          <select class="form-control" id="departmentList" name="department_id" required>
                                            <option value="">---Select Department---</option>
                                            <?php
                                              foreach ($department_list as $key => $value) { ?>
                                              <option value="<?=$value->department_id;?>" <?php if(isset($emp_edit)){if($emp_edit->department_id == $value->department_id){ ?> selected="selected"<?php }} ?>><?=$value->department_name;?></option>
                                              <?php } ?>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-3">
                                        <div class="form-group m-form__group row">
                                        <label for="example-text-input" class="form-label">
                                            Employee Photo
                                          </label>
                                          <input type="file" onchange="ValidateSingleInput(this);" class="form-control m-input" id="employeePhoto" name="employeePhoto">
                                          <?php if(!empty($emp_edit) && $emp_edit->profile_picture != '') : ?>
                                          <img src="<?=site_url()?>/uploads/employee_image/<?=$emp_edit->profile_picture;?>"style="width: 100px;"  >
                                          <?php endif;?>
                                        </div>
                                      </div>

                                    </div>
                                    <br>
                                    <div class="row col-md-12">
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Employee ID <span class="validate">*</span>
                                          </label>
                                          <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->employee_id_no : '';?>" name="employee_id_no" required >
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Grade
                                          </label>
                                          <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->emp_grade : '';?>" name="emp_grade">
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Level
                                          </label>
                                          <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->emp_lvl : '';?>" name="emp_lvl">
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Type Of Employment
                                          </label>
                                          <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->contract_type : '';?>" name="contract_type">
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Designation
                                          </label>
                                          <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->designation : '';?>" name="designation">
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Height
                                          </label>
                                          <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->height : '';?>" name="height">
                                        </div>
                                      </div>
                                    </div>
                                    <div class="row col-md-12">
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Weight In (KG.)
                                          </label>
                                          <input class="form-control m-input" autocomplete="off" type="number" value="<?=isset($emp_edit) ? $emp_edit->weight : '';?>" min="0" name="weight">
                                        </div>
                                      </div>
                                      <div class="col-md-2">
                                        <div class="form-group m-form__group row">
                                          <label class="form-label">
                                            Contractor Name
                                          </label>
                                          <input class="form-control m-input" autocomplete="off" type="text" value="<?=isset($emp_edit) ? $emp_edit->contractor_name : '';?>" name="contractor_name" id="contractor_name">
                                        </div>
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
                            <table id="sample_2" class=" table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>Controls</th>
                                        <th>Employee Name</th>
                                        <th>Email</th>
                                        <th>Gender</th>
                                        <th>Mobile No.</th>
                                        <th>DOB</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                      if(!empty($users)){
                                            foreach ($users as $key => $value) {
                                    ?>
                                    <tr>
                                        <td>
                                            <a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/opd/setting?employee_id=<?=$value->emp_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                            <a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/opd/OPDDashboardController/deleteEmployee/<?=$value->emp_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                            <a class="btn action_btn" title="View" href="<?=site_url();?>admin/opd/employee/visit/<?=$value->emp_id;?>"><i class="fa fa-eye deleteIcon"></i></a>
                                        </td>
                                        <td><?=$value->firstname;?> <?=$value->lastname;?></td>
                                        <td>
                                            <?=$value->employee_email;?>
                                        </td>
                                        <td><?=$value->gender;?></td>
                                        <td><?=$value->mobile;?></td>
                                        <td><?=$value->emp_dob;?></td>
                                        <td>
                                          <input data-switch="true" class="user_status_update make-switch" rel="<?=$value->emp_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?=$value->status ? "checked" : "";?> data-on-color="brand" >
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
                                        Medicine Add
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url();?>/admin/opd/OPDDashboardController/addMadicine">
                          <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="module_id" value="<?=$module_id;?>">
                            <input type="hidden" name="medicine_id" value="<?=(!empty($medicines_edit) ? $medicines_edit->medicine_id : '');?>">
                            <div class="m-portlet__body">
                                <div class="col-md-12 row"> 
                                  <div class="col-md-3">
                                      <div class="form-group m-form__group row">
                                          <label for="example-email-input" class="form-label">
                                              Medicine Name
                                          </label>
                                          <input class="form-control m-input" type="text" value="<?=(!empty($medicines_edit) ? $medicines_edit->medicine_name : '');?>" id="example-email-input" name="medicine_name" required="">
                                      </div>
                                  </div>
                                  <div class="col-md-2">
                                    <div class="form-group m-form__group row">
                                      <label for="example-email-input" class="form-label">
                                          Unit (Nos.)
                                      </label>
                                      <input class="form-control m-input" type="text" value="<?=(!empty($medicines_edit) ? $medicines_edit->medicine_unique_id : '');?>" name="medicine_unique_id">
                                    </div>
                                  </div>
                                  <?php if(isset($edit_data)){ $style="style='display: none;'"; }else{ $style ="";}?> 
                                  <div class="col-md-2" <?php echo $style; ?>>
                                    <div class="form-group m-form__group row">
                                        <label for="example-email-input" class="form-label">
                                            Initial Quantity
                                        </label>
                                        <input class="form-control m-input" type="number" value="<?=(!empty($medicines_edit) ? $medicines_edit->medicine_qty : '');?>" id="medicine_qty" min="1" name="medicine_qty" required="">
                                    </div>
                                  </div>
                                  <div class="col-md-3">
                                    <div class="form-group m-form__group row">
                                        <label for="example-email-input" class="form-label">
                                            Expiry Date
                                        </label>
                                        <input class="form-control m-input" type="date" value="<?=(!empty($medicines_edit) ? $medicines_edit->expiry_date : '');?>" id="expiry_date" min="1" name="expiry_date" required="">
                                    </div>
                                  </div>
                                  <div class="col-md-2">
                                    <div class="form-group m-form__group row">
                                        <label for="example-email-input" class="form-label">
                                            Minimum Quantity
                                        </label>
                                        <input class="form-control m-input" type="text" value="<?=(!empty($medicines_edit) ? $medicines_edit->lower_limit : '');?>" id="lower_limit" name="lower_limit">
                                    </div>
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
                    <div class="table-responsive">
                    <table id="sample_3" class="table-bordered display nowrap" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Medicine Name</th>
                                <th>Unit (Nos.)</th>
                                <th>Available  Quantity</th>
                                <th>Total Consumption</th>
                                <th>Expiry Date</th>
                                <th>Minimum Quantity</th>
                             </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(!empty($medicines)){
                                    foreach ($medicines as $mkey => $value) { 
                                      $dataSum = $this->OPDModel->getTotalSumQty("qty","medicine_id",$value->medicine_id,"opd_medicine_stock","stock_flag","1");
                                      $dataSum1 = $this->OPDModel->getTotalSumQty("qty","medicine_id",$value->medicine_id,"opd_medicine_stock","stock_flag","2");
                                      $dataSum2 = $this->OPDModel->getTotalSumQty("qty","medicine_id",$value->medicine_id,"opd_medicine_stock","stock_flag","3");
                                      $totalQtys = ($dataSum[0]->qty + $value->medicine_qty);
                                      $totalQty = $totalQtys - $dataSum1[0]->qty - $dataSum2[0]->qty;

                                      $total_consumed = $this->OPDModel->getTotalQuntityConsumed($value->medicine_id);
                                     ?>
                            <tr>
                                <td>
                                    <a href="<?=site_url();?>admin/opd/setting?medicine_id=<?=$value->medicine_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
                                    
                                    <a href="<?=site_url();?>admin/opd/OPDDashboardController/deleteMedicine/<?=$value->medicine_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>

                                    <a href="javascript:void(0);" data-toggle="modal" data-target="#add_stock_<?=$mkey;?>"  ><i class="fa fa-plus editIcon control_icons" aria-hidden="true"></i></a>

                                    <a href="javascript:void(0);" data-toggle="modal" data-target="#add_minus_<?=$mkey;?>" ><i class="fa fa-minus editIcon control_icons" aria-hidden="true"></i></a>

                                    <div class="modal fade" id="add_minus_<?=$mkey;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <form action="<?=site_url('admin/opd/OPDDashboardController/stockUpdate')?>" method="post" >
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="stock_type" value="minus" >
                                            <input type="hidden" name="medicine_id" value="<?=$value->medicine_id;?>" >
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel"><?=$value->medicine_name;?> / Remove Stock</h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                  <label for="recipient-name" class="col-form-label">Quantity:</label>
                                                  <input type="number" class="form-control" id="stock_qty" name="stock_qty" >
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <button type="submit" class="btn btn-primary">Update Stock</button>
                                            </div>
                                           </form>
                                        </div>
                                      </div>
                                    </div>

                                    <div class="modal fade" id="add_stock_<?=$mkey;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <form action="<?=site_url('admin/opd/OPDDashboardController/stockUpdate')?>" method="post" >
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="stock_type" value="add" >
                                            <input type="hidden" name="medicine_id" value="<?=$value->medicine_id;?>" >
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel"><?=$value->medicine_name;?> / Add Stock</h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                  <label for="recipient-name" class="col-form-label">Quantity:</label>
                                                  <input type="number" class="form-control" id="stock_qty" name="stock_qty" >
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <button type="submit" class="btn btn-primary">Update Stock</button>
                                            </div>
                                           </form>
                                        </div>
                                      </div>
                                    </div>
                                </td>
                                <td><?=$value->medicine_name;?></td>
                                <td><?=$value->medicine_unique_id;?></td>
                                <td><?=$totalQty;?></td>
                                <!-- <?=$value->medicine_qty;?> <?=$total_consumed;?> -->
                                <td><?=$dataSum1[0]->qty;?></td>
                                <td><?=$value->expiry_date;?></td>
                                <td><?=$value->lower_limit;?></td>
                								<!--  -->
                            </tr>
                            <?php } } ?>
                        </tbody>
                    </table>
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
                                    <h3 class="m-portlet__head-text" >
                                        Doctor Add
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url();?>/admin/opd/OPDDashboardController/addDoctor">
                          <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="module_id" value="<?=$module_id;?>">
                            <input type="hidden" name="doctor_id" value="<?=(!empty($doctor_edit) ? $doctor_edit->doctor_id : '');?>" >
                            <div class="m-portlet__body">
                                <div class="col-md-12 row"> 
                                  <div class="col-md-4">
                                    <div class="form-group m-form__group row">
                                        <label for="example-email-input" class="form-label">
                                            Doctor Name
                                        </label>
                                        <input class="form-control m-input" type="text" value="<?=(!empty($doctor_edit) ? $doctor_edit->doctor_name : '');?>" id="doctor_name" name="doctor_name" required>
                                    </div>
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
                      <table id="sample_6" class="table-bordered display nowrap" style="width:100%">
                          <thead>
                              <tr>
                                  <th>Action</th>
                                  <th>Doctor Name</th>
                                  <th>Status</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php
                                if(!empty($doctor)) {
                                  foreach ($doctor as $dkey => $value) {
                                
                              ?>
                              <tr>
                                  <td>
                                    <a href="<?=site_url();?>admin/opd/setting?doctor_id=<?=$value->doctor_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
                                    <a href="<?=site_url();?>admin/opd/OPDDashboardController/deleteDoctor/<?=$value->doctor_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
                                  </td>
                                  <td><?=$value->doctor_name;?></td>
                                  <td>
                                    <input data-switch="true" class="doctor_status make-switch" rel="<?=$value->doctor_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->doctor_status) && $value->doctor_status == 1){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                                  </td>
                              </tr>
                              <?php
                                  } }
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
                                          Sickness Tag Add
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <?php $this->load->view("layout/flash_messages"); ?>
                            <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url('admin/opd/OPDDashboardController/addSicknessTag')?>"> 
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">      
                            <input type="hidden" name="module_id" value="<?=$module_id;?>">
                            <input type="hidden" name="tag_id" value="<?=(!empty($tag_edit) ? $tag_edit->tag_id : '');?>" >        
                                <div class="m-portlet__body">
                                    <div class="row col-md-12">
                                        <div class="form-group m-form__group col-md-4" style=" text-align: left;">
                                            <label for="example-email-input" class="form-label">
                                                Sickness Tag <span class="required-star">*</span>
                                            </label>
                                            <input class="form-control m-input" type="text" value="<?=!empty($tag_edit) ? $tag_edit->tag_name : '';?>" name="tag_name" required="" placeholder="Sickness Tag">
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
                                        <th>#</th>
                                        <th>Tag Name</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if($tags){
                                          $t_counter = 0;
                                            foreach ($tags as $tkey => $trow) {
                                              $t_counter++;
                                    ?>
                                    <tr>
                                        <td><?=$t_counter;?></td>
                                        <td><?=$trow->tag_name;?></td>
                                        <td>
                                          <input data-switch="true" class="tag_status make-switch" rel="<?=$trow->tag_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($trow->tag_status) && $trow->tag_status == 1){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                                          </td>
                                        <td>
                                            <a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/opd/setting?tag_id=<?=$trow->tag_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                            <a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/opd/OPDDashboardController/deleteTag/<?=$trow->tag_id ;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                            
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
          
        </div><!-- /content -->
      </div><!-- /tabs -->
      <!-- <div style="width:200px;margin: auto;"><hr><br><br></div> -->
      

    </div>
  </div>
</div>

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
</style>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<!-- employee add script  -->
<script type="text/javascript">
  function getAge() {
    var dateString = $("#dob").val();
      //alert(dateString);
    var today = new Date();
      var birthDate = new Date(dateString);
      var age = today.getFullYear() - birthDate.getFullYear();
      var m = today.getMonth() - birthDate.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
          age--;
      }
    $("#age").val(age);
      //return age;
  }
</script>

<script type="text/javascript">
  $('.areamodules').select2({
    placeholder:"Select Module"
  });
  $('.arearesources').select2({
    placeholder:"Select Resource"
  });
  $('#sample_1').dataTable({
    dom: 'Bfrtip',
    order: [],
    "drawCallback": function( settings ) {
          // $(".user_status_change").bootstrapSwitch();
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
  $('#sample_1').on('switchChange.bootstrapSwitch', '.user_status_change', function(e, state) {
        
        var status = e.target.checked;
        var user_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/user/UserController/userStatusChange',
            data:{status:status,user_id:user_id,csrf_token:csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    });

  $('#sample_2').on('switchChange.bootstrapSwitch', '.user_status_update', function(e, state) {
        
        var status = e.target.checked;
        var emp_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        $.ajax({
            type: 'get',
            url: site_url+'admin/opd/OPDDashboardController/updateEmployeeStatus',
            data:{status:status,emp_id:emp_id},   
            success:function(data){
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
            $(".user_status_update").bootstrapSwitch();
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
  

  $('#sample_6').dataTable({
    dom: 'Bfrtip',
    order: [],
    "drawCallback": function( settings ) {
        $(".doctor_status").bootstrapSwitch();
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

  $('#sample_6').on('switchChange.bootstrapSwitch', '.doctor_status', function(e, state) {
        
        var status = e.target.checked;
        var doctor_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        $.ajax({
            type: 'get',
            url: site_url+'admin/opd/OPDDashboardController/changeDoctorStatus',
            data:{status:status,doctor_id:doctor_id},   
            success:function(data){
        //console.log(data);
                //location.reload();
            }
        });
    });
</script>
<script type="text/javascript">
  $('#sample_4').dataTable({
        dom: 'Bfrtip',
        order: [],
        "drawCallback": function( settings ) {
            $(".tag_status").bootstrapSwitch();
        },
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
  $('#sample_4').on('switchChange.bootstrapSwitch', '.tag_status', function(e, state) {
        
        var status = e.target.checked;
        var tag_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        $.ajax({
            type: 'get',
            url: site_url+'admin/opd/OPDDashboardController/changeTagStatus',
            data:{status:status,tag_id:tag_id},   
            success:function(data){
        //console.log(data);
                //location.reload();
            }
        });
    });
</script>
<!-- end employee add script -->


<!-- Add javaScript By Ankit -->

<script type="text/javascript">

 $(document ).ready(function(){

	var url_machine = '<?=$tab_type;?>';
	if(url_machine != ''){
		if(url_machine=='employee')
		{
			$('#section-bar-1').removeClass("content-current");
			$('#section-bar-3').removeClass("content-current");
			$('#section-bar-2').addClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
			
			$('#ank_material').removeClass("tab-current");
			$('#ank_man').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
			$('#ank_machine').addClass("tab-current");
			
		}else if(url_machine==1){
			
			$('#section-bar-2').removeClass("content-current");
			$('#section-bar-3').removeClass("content-current");
			$('#section-bar-1').addClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
			
			$('#ank_material').removeClass("tab-current");
			$('#ank_machine').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
			$('#ank_man').addClass("tab-current");
			
		}else if(url_machine=="medicine"){
			
			$('#section-bar-1').removeClass("content-current");
			$('#section-bar-2').removeClass("content-current");
			$('#section-bar-3').addClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
			
			$('#ank_man').removeClass("tab-current");
			$('#ank_machine').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
			$('#ank_material').addClass("tab-current");
			
		}
    else if(url_machine=='tag'){
      
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-4').addClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      
      $('#ank_man').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_material').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_sap').addClass("tab-current");
      
    }
    else if(url_machine==5){
      
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
      $('#section-bar-5').addClass("content-current");
      
      $('#ank_man').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_material').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
      $('#ank_bot').addClass("tab-current");
      
    }
    else if(url_machine=="doctor"){
      
      $('#section-bar-1').removeClass("content-current");
      $('#section-bar-2').removeClass("content-current");
      $('#section-bar-3').removeClass("content-current");
      $('#section-bar-4').removeClass("content-current");
      $('#section-bar-5').removeClass("content-current");
      $('#section-bar-6').addClass("content-current");
      
      $('#ank_man').removeClass("tab-current");
      $('#ank_machine').removeClass("tab-current");
      $('#ank_material').removeClass("tab-current");
      $('#ank_sap').removeClass("tab-current");
      $('#ank_bot').removeClass("tab-current");
      $('#ank_area').addClass("tab-current");
      
    }
		
	}
	
});

$(document).on('click', '#ank_sap', function(){
  $('#section-bar-1').removeClass("content-current");
  $('#section-bar-2').removeClass("content-current");
  $('#section-bar-3').removeClass("content-current");
  $('#section-bar-4').addClass("content-current");
  $('#section-bar-5').removeClass("content-current");
  
  $('#ank_man').removeClass("tab-current");
  $('#ank_machine').removeClass("tab-current");
  $('#ank_material').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#ank_sap').addClass("tab-current");
});
$(document).on('click', '#ank_bot', function(){
  $('#section-bar-1').removeClass("content-current");
  $('#section-bar-2').removeClass("content-current");
  $('#section-bar-3').removeClass("content-current");
  $('#section-bar-4').removeClass("content-current");
  $('#section-bar-5').addClass("content-current");
  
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
	
	$('#ank_material').removeClass("tab-current");
	$('#ank_machine').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#ank_sap').removeClass("tab-current");
	$('#ank_man').addClass("tab-current");
});

$(document).on('click', '#ank_material', function(){
	
	$('#section-bar-1').removeClass("content-current");
	$('#section-bar-2').removeClass("content-current");
	$('#section-bar-3').addClass("content-current");
  $('#section-bar-5').removeClass("content-current");
  $('#section-bar-4').removeClass("content-current");
	
	$('#ank_man').removeClass("tab-current");
	$('#ank_machine').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#ank_sap').removeClass("tab-current");
	$('#ank_material').addClass("tab-current");
});

$(document).on('click', '#ank_machine', function(){
	
	$('#section-bar-1').removeClass("content-current");
	$('#section-bar-3').removeClass("content-current");
	$('#section-bar-2').addClass("content-current");	
  $('#section-bar-5').removeClass("content-current");
  $('#section-bar-4').removeClass("content-current");
	
	$('#ank_material').removeClass("tab-current");
	$('#ank_man').removeClass("tab-current");
  $('#ank_bot').removeClass("tab-current");
  $('#ank_sap').removeClass("tab-current");
	$('#ank_machine').addClass("tab-current");
});

</script>



<!-- End Add javaScript By Ankit -->






<!-- Location -->

<script type="text/javascript">
    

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
            data:{status:status,id:user_id,type:type,csrf_token:csrf_token},   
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
            data:{status:status,id:user_id,type:type,csrf_token:csrf_token},   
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
            data:{status:status,id:location_id,csrf_token:csrf_token},   
            success:function(data){
              location.reload();
            }
        });
    }); 
</script>