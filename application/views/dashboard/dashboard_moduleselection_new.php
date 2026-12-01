<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];

$company_id = $this->session->userdata('company_data')['company_id'];
$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
$array_arg = array("company_id" => $this->company_id, "user_type" => $user_data->user_type, "user_modules" => $user_data->user_modules);

$color_array = array("#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73");

$this->load->view("layout/header");
$this->load->view("dashboard/dashboardmodule.css");
?>

<style type="text/css">
  .tabs-style-bar nav {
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

  .tabs nav ul li {
    margin-top: 8px !important;
    flex: 0 !important;
    min-width: 25%;
  }

  .tabs nav ul {
    justify-content: inherit !important;
  }

  .tabs-style-bar nav ul li a span {
    font-weight: 400;
  }

  .tabs-style-bar nav ul li a {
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
    text-shadow: 0 1px 1px rgba(0, 0, 0, .2);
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

  div.wec-text {
    border: 1px solid #f7f7f7;
    border-radius: 10px;
    background-color: #f7f7f7;
    padding: 10px;
    /*max-width: 1200px !important;*/
    margin-left: auto;
    margin-right: auto;
  }

  /*** END RIBBON DESIGN CSS ***/

  .section-data {
    padding-left: 10px;
    padding-right: 10px;
    text-align: center;
  }

  .fc-time-grid-container,
  thead.fc-head,
  td.fc-axis {
    display: none;
  }

  .fc-toolbar.fc-header-toolbar {
    display: none;
  }

  .fc-unthemed td.fc-today,
  .fc-unthemed td.fc-today,
  .fc-unthemed .fc-divider,
  .fc-unthemed .fc-row,
  .fc-unthemed td {
    background-color: transparent !important;
    border: none;
    border-color: transparent !important;
  }

  .taskList ul {
    text-align: left;
    padding: 0 15px;
  }

  .taskList ul li {
    list-style: none;
    display: inline-block;
    width: 100%;
  }

  .taskDetail {
    float: left;
  }

  .taskDetail p {
    text-align: left;
    padding: 0;
  }

  .taskStatus {
    float: right;
    width: 70px;
    text-align: center;
    padding: 2px 5px;
    border-radius: 4px;
    color: #fff;
  }

  .fc-unthemed .fc-event .fc-content {
    padding: 5px 25px;
    line-height: 20px;
  }

  /* The Modal (background) */
  .modal {
    display: none;
    /* Hidden by default */
    position: fixed;
    /* Stay in place */
    z-index: 1;
    /* Sit on top */
    left: 0;
    top: 0;
    width: 100%;
    /* Full width */
    height: 100%;
    /* Full height */
    overflow: auto;
    /* Enable scroll if needed */
    background-color: rgb(0, 0, 0);
    /* Fallback color */
    background-color: rgba(0, 0, 0, 0.4);
    /* Black w/ opacity */
  }

  /* Modal Content/Box */
  .modal-content {
    background-color: #fefefe;
    margin: 8% auto;
    /* 15% from the top and centered */
    padding: 20px;
    border: 1px solid #888;
    width: 30%;
    /* Could be more or less, depending on screen size */
    margin-left: 40%;
  }

  /* The Close Button */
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


  .dropbtn {
    background-color: #fff;
    padding: 16px;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    width: 100%;
    text-align: left;
    cursor: pointer;
  }

  .dropdown {
    position: relative;
    display: inline-block;
    width: 100%;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
    z-index: 1;
    overflow-y: auto;
    height: 340px;
  }

  .dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
  }

  .dropdown-content a:hover {
    background-color: #f1f1f1
  }

  .dropdown:hover .dropbtn {
    background-color: lightgrey;
    color: #000;
  }

  .dropdown-content img {
    background-color: lightgrey;
    border: 1px solid;
    border-color: black;
    width: 40px;
    height: 40px;
  }

  a.moduleImage.active {
    background-color: darkgrey;
  }

  .module_image_preview {
    background-color: lightgrey;
    width: 40px;
    height: 40px;
    margin-top: 10px;
    border: 1px solid;
  }

  .m-form .m-form__group {
    padding-top: 5px !important;
    padding-bottom: 5px !important;
  }

  .taskList {
    overflow-y: auto;
    height: 280px;
  }

  .modal-backdrop.show {
    opacity: 0;
  }

  .modal-backdrop {
    z-index: 0;
  }

  .pendingCount {
    background-color: red;
    color: white;
    border-radius: 50%;
    padding: 10px;
    font-size: 10px;
    position: absolute;
    left: -15px;
    top: -15px;
    z-index: 1;
  }

  .info-icon {
    display: inline-block;
    padding: 5px;
    border-radius: 50%;
    color: #2b2b8c;
    z-index: 1;
    position: absolute;
    right: -20px;
    top: -22px;
  }

  /* #showLoader@Maulik@09072024 - show loader in module screen */
  #loading_ajax {
    display: block;
  }

  /* end@maulik */
</style>


<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabstyles.css" />

<div class="m-content" style="padding: 15px 15px;">
  <?php $this->load->view("layout/flash_messages"); ?>
  <div class="row">
    <div class="tabDiv mt-0">
      <div class="filter_data">
        <?php if (!empty($moduledepartment_list)) : ?>
          <?php foreach ($moduledepartment_list as $mkey => $mrow) : ?>
            <div class="tabs tabs-style-bar" id="unique_ids_<?= $mkey; ?>">
              <div class="text-left wec-text">
                <strong><?= $mrow->master_name; ?></strong>
              </div>
              <div class="content-wrap">
                <div class="col-md-12 row" style="margin-top: 2%;">
                  <?php
                  $random_keys = array_rand($color_array, 1);
                  $array_arg['module_department'] = $mrow->id;
                  $module_list = $this->ModuleModel->getAssignedModuleDepartmentWise($array_arg);
                  // echo "<pre>";print_r($module_list);

                  if (!empty($module_list) && $module_list != false) {
                    foreach ($module_list as $key => $value) {
                      $url = site_url() . "admin/module/dashboard/selection?module_id=" . $value->module_id;
                      $image_url = $value->module_image;
                      $module_document = $value->module_document;
                      // #Maulik-09-04-2024 pending task count
                      if ($user_role == 5) {
                        $pend_arg = (object) array("module_id" => $value->module_id, "user_id" => $this->user_id, "filter_status" => 1, "is_totaltask" => 1);
                        $totalCount = $this->Sitefunction->getPendingTasksCount($pend_arg);
                      }
                  ?>
                      <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
                        <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                          <?php
                          // @Maulik show module document icon
                          $moduleDocPath = MAIN_UPLOAD_PATH . $module_document;
                          if ($module_document && file_exists($moduleDocPath)) : ?>
                            <div style="position: relative;">
                              <!-- <a href="<?= site_url() . $moduleDocPath ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-info-circle info-icon" id="info-icon-<?php echo $value->module_id ?>" module-id="<?php echo $value->module_id ?>"></i></a> -->
                              <a href="<?= site_url() . $moduleDocPath ?>" target="_blank" rel="noopener noreferrer"><img src="<?= site_url() . MAIN_UPLOAD_PATH ?>assets/image_used/module_edit_info_icon.svg" class="fa fa-info-circle info-icon" id="info-icon-<?php echo $value->module_id ?>" module-id="<?php echo $value->module_id ?>"></a>
                            </div>
                          <?php endif; ?>
                          <!-- end -->
                          <!-- @Maulik 09-05-2024 show pending task counts -->
                          <?php if ($user_role == 5) : ?>
                            <div style="position: relative;">
                              <span class="badge text-bg-secondary pendingCount"><?= ($totalCount > 0) ? $totalCount : '' ?></span>
                            </div>
                          <?php endif; ?>
                          <!-- end -->
                          <?php if ($value->module_type == 'link') { ?>
                            <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $value->url; ?>" target="_blank" rel="noopener noreferrer" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $color_array[$key % 78]; ?>"> -->
                            <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" href="<?= $value->url; ?>" target="_blank" rel="noopener noreferrer" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?php if ($value->module_bgcolor != '') {
                                                                                                                                                                                                                                                                                                                  echo $value->module_bgcolor;
                                                                                                                                                                                                                                                                                                                } else {
                                                                                                                                                                                                                                                                                                                  echo $color_array[$key % 78];
                                                                                                                                                                                                                                                                                                                } ?>">
                              <!-- RIBBON -->
                              <?php if ($value->module_tagline) : ?>
                                <div class="ribbon ribbon-top-right"><span><?= $value->module_tagline; ?></span></div>
                              <?php endif; ?>

                              <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                                <div>
                                  <!-- <i class="icon fa fa-home" style="font-size: 48px;"></i> -->
                                  <img src="<?= $image_url; ?>" style="width: 50px;">
                                </div>
                              </div>
                            </a>
                          <?php } else if ($value->module_type == 'form_via_form') { ?>
                            <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $url; ?>" onclick="return CheckModuleExpiry('<?= $value->is_module_expire ?>','<?= $value->module_expire_msg ?>')" style="width: 82px;height: 82px;font-size: 48px;border-radius: 12px;background-color: <?= $color_array[$key % 78]; ?>; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7)"> -->
                            <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" href="<?= $url; ?>" onclick="return CheckModuleExpiry('<?= $value->is_module_expire ?>','<?= $value->module_expire_msg ?>')" style="width: 82px;height: 82px;font-size: 48px;border-radius: 12px;background-color: <?php if ($value->module_bgcolor != '') {
                                                                                                                                                                                                                                                                                                                                                  echo $value->module_bgcolor;
                                                                                                                                                                                                                                                                                                                                                } else {
                                                                                                                                                                                                                                                                                                                                                  echo $color_array[$key % 78];
                                                                                                                                                                                                                                                                                                                                                } ?>; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7)">
                              <!--  box-shadow: 1.3px 0 1.3px 0.3px <?= $color_array[$key]; ?>, inset -30px 0 50px 10px <?= $color_array[$key]; ?>,inset -100px 0 100px 10px #ffffff80; -->
                              <!-- RIBBON -->
                              <?php if ($value->module_tagline) : ?>
                                <div class="ribbon ribbon-top-right"><span style="text-shadow: 2px 2px 5px red;"><?= $value->module_tagline; ?></span></div>
                              <?php endif; ?>
                              <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                                <div>
                                  <!-- <i class="icon fa fa-home" style="font-size: 48px;"></i> -->
                                  <img src="<?= $image_url; ?>" style="width: 50px;">
                                </div>
                              </div>
                            </a>
                          <?php } else { ?>
                            <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $url; ?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $color_array[$key % 78]; ?>"> -->
                            <!--@gunjan@17062024- To display module background color-->
                            <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" href="<?= $url; ?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?php if ($value->module_bgcolor != '') {
                                                                                                                                                                                                                                                                                          echo $value->module_bgcolor;
                                                                                                                                                                                                                                                                                        } else {
                                                                                                                                                                                                                                                                                          echo $color_array[$key % 78];
                                                                                                                                                                                                                                                                                        } ?>">
                              <!-- RIBBON -->
                              <?php if ($value->module_tagline) : ?>
                                <div class="ribbon ribbon-top-right"><span><?= $value->module_tagline; ?></span></div>
                              <?php endif; ?>

                              <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                                <div>
                                  <!-- <i class="icon fa fa-home" style="font-size: 48px;"></i> -->
                                  <img src="<?= $image_url; ?>" style="width: 50px;">
                                </div>
                              </div>
                            </a>
                          <?php } ?>
                        </div>
                        <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select" style="height: 4.5em;font-size: 14px;margin-top: 10px; "><?= $value->module_name; ?></div>
                      </div>
                    <?php
                    }
                  } else {
                    if ($user_role != 2) {
                    ?>
                      <style type="text/css">
                        div#unique_ids_<?= $mkey; ?> {
                          display: none !important;
                        }
                      </style>
                  <?php }
                  }  ?>
                  
                  <?php if ($user_role == 2) : ?>
                    <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
                      <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" style="width: 82px;height: 82px; cursor: pointer; border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $color_array[2]; ?>">
                          <span class="fa fa-plus modulePopup " data-toggle="modal" data-target="#exampleModal_<?= $mrow->module_name; ?>" style="font-size: 40px; line-height: 80px; margin-left: 25px;"></span>
                        </a>
                      </div>
                      <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select" style="height: 4.5em;font-size: 14px;margin-top: 10px; ">Add Module</div>
                    </div>
                    <div id="exampleModal_<?= $mrow->module_name; ?>" class="modal">

                      <!-- Modal content -->
                      <div class="modal-content">
                        <div class="modal-header" style="padding-top:0;">
                          <h5 class="modal-title" id="exampleModalLabel"><?= $mrow->display_module_name; ?></h5>
                          <span class="close" style="margin-top: 0;" data-dismiss="modal" aria-label="Close">&times;</span>
                        </div>
                        <hr />
                        <div class="">
                          <!-- <?= site_url(); ?>admin/dashboard/module_add -->
                          <form class="m-form m-form--fit m-form--label-align-right" id="datanew" method="post" action="<?= site_url(); ?>admin/dashboard/module_add" enctype="multipart/form-data">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="company_id" value="<?= $company_id; ?>">
                            <div class="m-portlet__body">
                              <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                  Module Name
                                </label>
                                <input class="form-control m-input" type="text" value="" name="module_name" required="">
                              </div>

                              <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                  Module Type
                                </label>
                                <select class="form-control m-input" name="module_type">
                                  <?php foreach ($moduletype_list  as $key => $value) { ?>
                                    <option value="<?= $value->module_name ?>"><?= $value->display_module_name ?></option>

                                  <?php } ?>
                                </select>
                              </div>

                              <?php if ($mrow->module_name == "form_via_form") : ?>
                                <div class="form-group m-form__group row">
                                  <input type="checkbox" name="is_aggregator" style="width:17px;height:17px;" value="1">&nbsp;Is Aggregator Module
                                </div>
                              <?php endif; ?>

                              <div class="form-group m-form__group row">
                                <input class="form-control m-input" type="hidden" value="" name="module_image" value="" id="moduleImage_<?= $mrow->module_name; ?>">
                                <label for="example-text-input" class="form-label">
                                  Module Image
                                </label>
                                <!--@gunjan@17062024-Dynamic module images-->
                                <input class="form-control m-input" type="file" value="" name="module_image" required="" accept="image/png, image/jpeg, image/jpg, image/svg+xml">
                                
                              </div>
                              <!--@gunjan@17062024-add background color for module section -->
                              <div class="form-group m-form__group row">
                                <label class="form-label" style="margin-right:10px;">Select color</label>
                                <input class="" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">
                              </div>
                              <!--@end-->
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
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content">
    <span class="close">&times;</span>
    <hr />
    <div class="">
      <!-- <?= site_url(); ?>admin/dashboard/module_add -->
      <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/dashboard/module_add" enctype="multipart/form-data">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <input type="hidden" name="company_id" value="<?= $company_id; ?>">

        <div class="m-portlet__body">
          <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
              Module Type
            </label>
            <select class="form-control" name="module_type" id="module_id_id" required>
              <?php
              foreach ($moduletype_list as $key => $value) {
                $mod_name = $value->module_name;
                if ($value->module_name == 'audit') {
                  $mod_name = 'Digital Compliance';
                }

                if ($value->module_name == 'form_via_form') {
                  $mod_name = 'Digital Process';
                }

                if ($value->module_name == 'mom') {
                  $mod_name = 'Minutes of Meeting';
                }
                if ($value->module_name == 'material_management') {
                  $mod_name = 'Material Management';
                }

                if ($value->module_name == 'man_power_management') {
                  $mod_name = 'Man Power Management';
                }

              ?>
                <option value="<?= $value->module_name; ?>"><?= $mod_name; ?></option>
              <?php
              }
              ?>
            </select>
          </div>

          <div class="form-group m-form__group row">
            <label for="example-email-input" class="form-label">
              Module Name
            </label>
            <input class="form-control m-input" type="text" value="" name="module_name" required="">
          </div>

          <div class="form-group m-form__group row">
            <input class="form-control m-input" type="hidden" value="" name="module_image" value="" id="moduleImage">
            <label for="example-text-input" class="form-label">
              Module Image
            </label>
            <div class="dropdown">
              <div class="dropbtn">
                Module Image
                <i class="fa fa-angle-down" style="font-weight: bold; right: 10px; position: absolute;"></i>
              </div>

              <div class="dropdown-content" id="dropdown-content" onchange="closing()" style="display:none;">
                <input type="hidden" id="codedata" value="0">
                <span id="datacode" style="display:block;">
                  <?php
                  $map = directory_map('./assets/image_used/module_icons/');
                  foreach ($map as $key => $value) :
                  ?>
                    <a class="moduleImage" data-rel="<?= $value; ?>">
                      <img src="<?= site_url(); ?>assets/image_used/module_icons/<?= $value; ?>" width="20" height="15">
                    </a>
                  <?php
                  endforeach;
                  ?>
                </span>
              </div>

              <img src="" class="module_image_preview" onerror="this.style.display = 'none';" alt="" />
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
<?php $this->load->view("layout/footer"); ?>

<script src="<?= site_url(); ?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?= site_url(); ?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script>
  (function() {

    [].slice.call(document.querySelectorAll('.tabs')).forEach(function(el) {
      new CBPFWTabs(el);
    });

  })();
</script>

<script type="text/javascript">
  
  $(document).on('click', '.close', function() {
    //alert('pop up');
    $('#myModal').hide();
  });

  function functionchangeImag(type_img, img) {
    // alert("change....");
    var imagePath = '<?= site_url() ?>assets/image_used/module_icons/';
    $('.moduleImage_' + type_img).removeClass('active');
    // var img = $(this).attr('data-rel');
    $('#moduleImage_' + type_img).val(img);
    $(this).addClass('active');
    $('#module_image_preview_' + type_img).attr('src', imagePath + img);
    $('.dropdown-content').hide();
    $('#module_image_preview_' + type_img).show();
  }
  $(document).on('click', '.moduleImage', function() {
    var imagePath = '<?= site_url() ?>assets/image_used/module_icons/';
    $('.moduleImage').removeClass('active');
    var img = $(this).attr('data-rel');
    $('#moduleImage').val(img);
    $(this).addClass('active');
    $('.module_image_preview').attr('src', imagePath + img);
    $('.dropdown-content').hide();
    $('.module_image_preview').show();
  });

  $(document).on('click', '.dropbtn', function() {
    if ($(".dropdown-content").is(":visible")) {
      $('.dropdown-content').hide();
    } else {
      $('.dropdown-content').show();
    }
  });

</script>
<script type="text/javascript">
  $(document).on("keyup", ".search_txt", function() {
    var search_data = $("#search_txt").val();
    $.ajax({
      type: 'GET',
      url: site_url + "admin/DashboardController/dashboardModuleFilter",
      data: {
        search_data: search_data
      },
      global: false,
      success: function(response) {
        $(".filter_data").html(response);
      }
    });

  });
</script>

<script type="text/javascript">
  $(document).on("click", function(event) {

    console.log("ready!");

    var x = document.getElementById("dropdown-content");
    var el = document.getElementById("codedata").value;
    var id = document.getElementById("datacode");
    
    if (x.style.display === "block") {

      if (el == '0') {
        document.getElementById("codedata").value = '1';
      }
      if (el == '1') {

        document.getElementById("codedata").value = '0';
        x.style.display = "none";
      }
    }
  });
</script>

<script type="text/javascript">
  function CheckModuleExpiry(is_expire, expire_msg) {
    if (is_expire == '1') {
      alert(expire_msg);
      return false;
    }
    return true;
  }
</script>

<!-- #showLoader@Maulik@09072024 - show loader in module screen -->
<script type="text/javascript">
  $(window).on('load', function() {
    $('#loading_ajax').hide();
  });
  $(".show-loader").click(function() {
    $('#loading_ajax').show();
  });
</script>
<!-- end@maulik -->