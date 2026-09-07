<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
// $showAdminColumns = $user_role != 5 ? 'true' : 'false';
?>
<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    .action_btn {
        margin-right: 5px;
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

    .dropdown:hover .dropdown-content {
        /*display: block; */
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

    a#linkedit:hover {
        text-decoration: none;
    }
</style>
<style type="text/css">
    .select2-dropdown {
        z-index: 1050 !important;
    }

    .select2-container {
        text-align: left;
    }

    .select2-search__field {
        width: 100% !important;
    }

    td img {
        filter: invert(1);
    }

    td:nth-child(3) {
        text-align: center;
    }

    #sample_2>thead {
        border: 0;
        background: rgb(17, 28, 49) !important;
        color: white;
        vertical-align: middle;
    }

    #sample_2 thead>tr {
        background: rgb(17, 28, 49) !important;
    }

    #sample_1 thead th {
        max-width: 1050px !important;
        min-width: 100px !important;
        white-space: normal;
    }

    #sample_1 thead th#md_dashboard {
        max-width: 750px !important;
        min-width: 200px !important;
        white-space: normal;
    }

    #sample_1 tbody td {
        max-width: 1050px !important;
        min-width: 100px !important;
        white-space: normal;
    }

    #sample_1 tbody td#md_dashboard {
        max-width: 750px !important;
        min-width: 200px !important;
        white-space: normal;
    }

    .back-btn {
        float: right;
        margin-top: -48px;
    }
</style>
<div class="m-content">
    <div class="mb-4" style="text-align: right;">
        <a href="<?= site_url(); ?>admin/module/list/new" class="btn btn-secondary mr-3">Switch To New</a>
    </div>
    <?php if (!empty($edit_data)) { ?>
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
                                    Module Edit

                                </h3>

                            </div>
                            <span>
                                <a href="<?= $_SERVER['HTTP_REFERER']; ?>" class="btn btn-dark back-btn">
                                    Back
                                </a>
                            </span>
                        </div>
                    </div>
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/module/new/update" enctype="multipart/form-data">

                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <input type="hidden" name="company_id" value="<?= $company_id; ?>">
                        <input type="hidden" name="module_id" value="<?= $module_id; ?>">

                        <div class="m-portlet__body">
                            <?php if ($user_role != 5) : ?>
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Module Type
                                    </label>
                                    <select class="form-control" name="module_type" id="module_id_id" required>
                                        <?php
                                        foreach ($moduletype_list as $key => $value) {
                                        ?>
                                            <option value="<?= $value->module_name; ?>" <?= $edit_data && $value->module_name == $edit_data->module_type ? "selected" : ""; ?>><?= $value->module_name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>

                                    <div class="mt-3 ml-3 iotTabDiv" style="display:<?= $edit_data && $edit_data->module_type == "audit" ? 'block' : 'none' ?>">
                                        <input type="checkbox" name="is_iot_tab" value="1" <?= ($edit_data && $edit_data->is_iot_tab == 1) ? "checked" : ''; ?> style="height:17px;width:17px;">&nbsp; Enable IOT Tab&nbsp;&nbsp;&nbsp;
                                    </div>

                                    <div class="mt-3 ml-3 aggregateTabDiv" style="display:<?= $edit_data && $edit_data->module_type == "form_via_form" ? 'block' : 'none' ?>">
                                        <input type="checkbox" name="is_aggregator" value="1" <?= ($edit_data && $edit_data->is_aggregator == 1) ? "checked" : ''; ?> style="height:17px;width:17px;">&nbsp; Is Aggregator Module&nbsp;&nbsp;&nbsp;
                                    </div>

                                    <div class="mt-3 ml-3" style="display:<?= $edit_data && $edit_data->module_type == "form_via_form" ? 'block' : 'none' ?>">
                                        <input type="checkbox" name="is_hierarchical_approval" value="1" <?= ($edit_data && $edit_data->is_hierarchical_approval == 1) ? "checked" : ''; ?> style="height:17px;width:17px;">&nbsp; Is Hierarchical Approval&nbsp;&nbsp;&nbsp;
                                    </div>

                                </div>
                            <?php endif; ?>

                            <?php if ($user_role == 5) : ?>
                                <input type="hidden" name="module_type" value="<?= $edit_data->module_type ?>">
                            <?php endif; ?>

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Module Name
                                </label>
                                <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->module_name : ''; ?>" name="module_name" required="">
                            </div>

                            <!-- <div class="form-group m-form__group row">
                          <label for="example-email-input" class="form-label">
                              Dashboard URL
                          </label>
                          <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->url : ''; ?>" name="url">
                      </div> -->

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

                                    <div class="dropdown-content">
                                        <?php
                                        $map = directory_map('./assets/image_used/module_icons/');
                                        foreach ($map as $key => $value) :
                                        ?>
                                            <a class="moduleImage" data-rel="<?= $value; ?>"><img src="<?= site_url(); ?>assets/image_used/module_icons/<?= $value; ?>" width="20" height="15"> </a>
                                        <?php
                                        endforeach;
                                        ?>
                                    </div>

                                    <img src="" class="module_image_preview" onerror="this.style.display = 'none';" alt="" />
                                </div>

                                <?php if ($edit_data && $edit_data->module_image) {
                                    $image_url = $edit_data->module_image;
                                    if ($image_url) {
                                        $image_url = site_url() . "uploads/module_image/" . $image_url;
                                    }
                                    $exp_img = explode('uploads/module_image/', $image_url);
                                    if ($exp_img) {
                                        $path = "uploads/module_image/" . $exp_img[1];
                                        if (!file_exists($path)) {
                                            $image_url = site_url() . "assets/image_used/module_icons/" . $exp_img[1];
                                        }
                                    }

                                ?>
                                    <img src="<?= $image_url; ?>" width="70" style="border: 1px solid black;background: grey;margin-top: 10px;">
                                <?php } ?>
                            </div>

                            <div class="form-group m-form__group row">
                                <?php
                                $tab_ar = array(
                                    "1" => "Activity",
                                    "2" => "Insights",
                                    "3" => "Forms",
                                    "4" => "Task to me",
                                    "5" => "Calendar"
                                );
                                ?>
                                <label class="form-label">Selected Tab App</label>
                                <select class="form-control selected_tab_id_id" name="selected_tab_id">
                                    <option value=""></option>
                                    <?php foreach ($tab_ar as $keyTab => $tab) : ?>
                                        <option value="<?= $keyTab; ?>" <?= $edit_data->selected_tab_id == $keyTab ? 'selected' : ''; ?>><?= $tab; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group m-form__group row">
                                <?php
                                $tab_webar = array(
                                    "1" => "Activity",
                                    "2" => "Dashboard",
                                    "3" => "Forms",
                                    "4" => "Task to me",
                                    "5" => "Calendar",
                                    "6" => "Scan Number",
                                    "7" => "Report"
                                );
                                ?>
                                <label class="form-label">Selected Tab Web</label>
                                <select class="form-control selected_tabweb_id_id" name="selected_tabweb_id">
                                    <option value=""></option>
                                    <?php foreach ($tab_webar as $keyTab => $tab) : ?>
                                        <option value="<?= $keyTab; ?>" <?= $edit_data->selected_tabweb_id == $keyTab ? 'selected' : ''; ?>><?= $tab; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group m-form__group row pt-0">
                                <?php
                                $page_ar = array(
                                    "0" => "No Page",
                                    "1" => "Scan Number"
                                );
                                ?>
                                <label class="form-label">Selected Page App</label>
                                <select class="form-control selected_page_id_id" name="selected_page_id">
                                    <option value=""></option>
                                    <?php foreach ($page_ar as $keyTab => $page) : ?>
                                        <option value="<?= $keyTab; ?>" <?= $edit_data->selected_page_id == $keyTab ? 'selected' : ''; ?>><?= $page; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group m-form__group row pt-0">
                                <label class="form-label">Selected Module Department</label>
                                <select class="form-control selected_page_id_id" name="module_department">
                                    <option value="0">Select Module Department</option>
                                    <?php foreach ($moduledepartment_list as $keyd => $moduledepartment) : ?>
                                        <option value="<?= $moduledepartment->id; ?>" <?= $edit_data->module_department == $moduledepartment->id ? 'selected' : ''; ?>><?= $moduledepartment->master_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group m-form__group row pt-0 mail_subject" style="display:<?= $edit_data && $edit_data->module_type == "facility_reservations" ? 'block' : 'none' ?>">
                                <label for="example-email-input" class="form-label">
                                    Mail Subject
                                </label>
                                <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->mail_subject : ''; ?>" name="mail_subject">
                            </div>

                        </div>

                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-10">
                                        <button type="Submit" class="btn btn-success">
                                            Submit
                                        </button>
                                        <a href="<?= site_url(); ?>admin/module/new/list" class="btn btn-secondary">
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
    <?php } ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">

                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <div class="table-responsive">
                    <table id="sample_1" class="table table-bordered display nowrap" style="width:100%;">
                        <thead>
                            <tr>
                                <th title="Field #2">
                                    Module Name
                                </th>
                                <th>
                                    Module Type
                                </th>
                                <th>
                                    Module Image
                                </th>
                                <th>
                                    Module Type
                                </th>
                                <!-- <th>
                                    Url
                                </th> -->
                                <?php if ($user_role != 5) : ?>
                                    <th>
                                        IOT Tab
                                    </th>
                                <?php endif; ?>

                                <?php if ($user_role != 5) : ?>
                                    <th>
                                        Module Status
                                    </th>
                                    <td id="md_dashboard">Module Dashboard Status</td>
                                <?php endif; ?>
                                <th>Email notification</th>
                                <th title="Field #4">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // echo "<pre>";print_r($module_list);
                            foreach ($module_list as $key => $value) {
                                $image_url = $value->module_image;
                                if ($image_url) {
                                    $image_url = site_url() . "uploads/module_image/" . $image_url;
                                }
                                $exp_img = explode('uploads/module_image/', $image_url);
                                if ($exp_img) {
                                    $path = "uploads/module_image/" . $exp_img[1];
                                    if (!file_exists($path)) {
                                        $image_url = site_url() . "assets/image_used/module_icons/" . $exp_img[1];
                                    }
                                }
                                $module_type_name = $this->SitefunctionIot->get_data_by_id("module_static", "module_name", $value->module_type, "display_module_name", array("deleted_at" => "0000-00-00 00:00:00"), "ms_id", "DESC")[0]->display_module_name ?? "";
                                $module_department_name = '';
                                if ($value->module_department) {
                                    $module_department_name = $this->SitefunctionIot->get_data_by_id("tbl_department_master", "id", $value->module_department, "master_name", array("deleted_at" => "0000-00-00 00:00:00"), "id", "DESC")[0]->master_name ?? "";
                                }
                            ?>
                                <tr>
                                    <td>
                                        <?= $value->module_name; ?>
                                    </td>
                                    <td>
                                        <?= ucfirst($value->module_type); ?>
                                        <?= ($module_type_name != '' ? '(' . $module_type_name . ')' : ""); ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($value->module_image) {
                                        ?>
                                            <img src="<?= $image_url; ?>" width="50" height="50">
                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?= $module_department_name; ?>
                                    </td>
                                    <!-- <td>
                                    <?= $value->url; ?>
                                </td> -->
                                    <?php if ($user_role != 5) : ?>
                                        <td>
                                            <?= $value->is_iot_tab == 1 ? "Yes" : ""; ?>
                                        </td>
                                    <?php endif; ?>

                                    <?php if ($user_role != 5) : ?>
                                        <td>
                                            <!-- <input data-switch="true" class="moduleassign_status_change make-switch" rel="<?= $value->module_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($value->module_status) && $value->module_status == 0) { ?> checked="checked"  <?php } ?>  data-on-color="brand" > -->

                                            <input type="checkbox" value="<?php echo $value->module_status; ?>" <?php if (isset($value->module_status) && $value->module_status == 0) { ?> checked="checked" <?php } ?> onclick="moduleassign_status_change(this);" id="moduleassign_status_change" style="width:18px;height:18px;" rel="<?= $value->module_id; ?>" name="moduleassign_status_change">
                                        </td>
                                        <td id="md_dashboard">
                                            <!--  <input data-switch="true" class="moduledashboard_status_change make-switch" rel="<?= $value->module_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($value->module_dashboard_status) && $value->module_dashboard_status == 0) { ?> checked="checked"  <?php } ?>  data-on-color="brand" > -->
                                            <?php //echo $value->module_dashboard_status; 
                                            ?>
                                            <input type="checkbox" value="<?php echo $value->module_dashboard_status; ?>" <?php if (isset($value->module_dashboard_status) && $value->module_dashboard_status == 0) { ?> checked="checked" <?php } ?> onclick="moduledashboard_status_change(this);" id="moduledashboard_status_change" style="width:18px;height:18px;" rel="<?= $value->module_id; ?>" name="moduledashboard_status_change">

                                            <?php if (isset($value->module_dashboard_status) && $value->module_dashboard_status == 0 && $value->module_type == 'form_via_form') : ?>
                                                &nbsp;&nbsp;
                                                <a href="<?= site_url('admin/module/edit/dashboard/label'); ?>/<?= $value->module_id; ?>" id="linkedit" title="Dashboard Configuration"><i class="flaticon-settings-1"></i></a>
                                            <?php endif; ?>
                                            <?php if (isset($value->module_dashboard_status) && $value->module_dashboard_status == 0 && $value->module_type == 'audit') : ?>
                                                &nbsp;
                                                <a href="<?= site_url('admin/module/dashboard/label/edit'); ?>/<?= $value->module_id; ?>" id="linkedit" title="Dashboard Configuration"><i class="flaticon-settings-1"></i></a>
                                                <?php if ($value->weld_insight_status == "1") : ?>
                                                    &nbsp;&nbsp;
                                                    <a href="<?= site_url('admin/weld/dashboard/label/config'); ?>/<?= $value->module_id; ?>" id="linkedit" title="Weld Insight Dashboard Settings"><i class="fa fa-wpforms" style="font-size: 16px;"></i></a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <?php if (isset($value->module_dashboard_status) && $value->module_dashboard_status == 0 && $value->module_type == 'things_connect_performance') : ?>
                                                &nbsp;&nbsp;
                                                <a href="<?= site_url('admin/module/dashboard/label/resource/wise/add'); ?>/<?= $value->module_id; ?>" id="linkedit" title="Dashboard Configuration"><i class="flaticon-settings-1"></i></a>
                                            <?php endif; ?>
                                            <?php if (isset($value->module_dashboard_status) && $value->module_dashboard_status == 0 && $value->module_type == 'mom') : ?>
                                                &nbsp;&nbsp;
                                                <a href="<?= site_url('admin/module/dashboard/mom/setting'); ?>/<?= $value->module_id; ?>" id="linkedit" title="Dashboard Configuration"><i class="flaticon-settings-1"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                    <td>

                                        <input type="checkbox" value="<?php echo $value->notification_status; ?>" <?php if (isset($value->notification_status) && $value->notification_status == '1') { ?> checked="checked" <?php } ?> onchange="notification_switch(this);" id="notification_switch" style="width:18px;height:18px;" rel="<?= $value->module_id; ?>" name="notification_switch">

                                        <!-- <input data-switch="true" class="notification_switch make-switch" rel="<?= $value->module_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($value->notification_status) && $value->notification_status == '1') { ?> checked="checked"  <?php } ?>  data-on-color="brand" > -->
                                    </td>
                                    <td style="display: inline-flex;margin-left: 5px; ">

                                        <a class="btn action_btn" title="Edit" href="<?= site_url(); ?>admin/module/edit/<?= $value->module_id; ?>"><i class="flaticon-edit-1"></i></a>
                                        <?php if ($user_role != 5 ) : ?>

                                            <?php if ($value->module_type == 'form_via_form') : ?>
                                                <a class="btn action_btn" data-toggle="modal" data-target="#modulesettingmodel<?= $value->module_id; ?>"><i class="fa flaticon-settings-1" title="Module Settings" style="font-size:20px;"></i></a>
                                            <?php endif; ?>

                                            <form action="<?= site_url('admin/module/new/delete'); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete?');">
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                                <input type="hidden" name="module_id" value="<?= $this->Sitefunction->encrypt($value->module_id) ?>">

                                                <button type="submit" class="btn action_btn" title="Delete" style="background: none; border: none; cursor: pointer;">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>
                                            </form>

                                            <a class="btn action_btn" href="<?= site_url(); ?>admin/module/url?module_id=<?= $value->module_id; ?>" title="Link External Dashboards"><i class="fa fa-sitemap mapUser"></i></a>

                                            <a class="btn action_btn" title="Users" data-toggle="modal" data-target="#userassignmodel<?= $value->module_id; ?>"><i class="fa fa-users"></i></a>
                                            <a class="btn action_btn" title="Module Labels" href="<?= site_url(); ?>admin/setting/module/label/column/<?= $value->module_id; ?>"><i class="fa fa-mobile" style="font-size:20px;"></i></a>
                                            <?php if ($value->module_type == 'things_connect_performance' || $value->module_type == 'audit') : ?>
                                                <a class="btn action_btn dashboard_config" title="Dashboard Configuration" rel="<?= $value->module_id; ?>" title="Dashboard Settings"><i class="fa fa-bars"></i></a>
                                                <a class="btn action_btn things_report" rel="<?= $value->module_id; ?>" title="Things connect IOT Reports"><i class="fa fa-tachometer"></i></a>
                                            <?php endif; ?>

                                            <?php if ($value->module_type == 'audit') : ?>
                                                <a class="btn action_btn consumption_btn" rel="<?= $value->module_id; ?>" title="Consumption Report Setting"><i class="flaticon-cogwheel-2"></i></a>
                                            <?php endif; ?>

                                            <?php if ($value->module_type != 'audit') : ?>
                                                <!-- 09/06/2022 -->
                                                <!-- <a class="btn action_btn" data-toggle="modal" data-target="#materialassignmodel<?= $value->module_id; ?>" title="Material Maping"><i class="fa fa-industry"></i></a> -->
                                            <?php endif; ?>



                                            <?php if ($value->module_type == 'audit') { ?>
                                                <!-- <a class="btn action_btn" data-toggle="modal" data-target="#iotreportsmodel<?= $value->module_id; ?>" title="IOT Reports"><i class="fa fa-tachometer"></i></a> -->
                                                <a class="btn action_btn" data-toggle="modal" data-target="#dashboarModel<?= $value->module_id; ?>" title="Dashboard Style"><i class="fa fa-bars"></i></a>
                                                <a class="btn action_btn" href="<?= site_url(); ?>admin/module/custom/report/add/<?= $value->module_id; ?>" title="Custom Report"><i class="fa fa-file"></i></a>
                                            <?php } else { ?>
                                                <?php if ($value->module_type == 'form_via_form') : ?>
                                                    <a class="btn action_btn" data-toggle="modal" data-target="#dashboarModel<?= $value->module_id; ?>" title="Dashboard Style"><i class="fa fa-bars"></i></a>

                                                    <a class="btn action_btn form_reports" rel="<?= $value->module_id; ?>" title="Form Reports"><i class="fa fa-tachometer"></i></a>
                                                    <a class="btn action_btn" href="<?= site_url('admin/module/shift/') ?><?= $value->module_id; ?>"><i class="flaticon-stopwatch" title="Module Shift"></i></a>
                                                    <!-- data-toggle="modal" data-target="#formreportsmodel<?= $value->module_id; ?>" -->
                                                <?php endif; ?>

                                            <?php } ?>


                                            <?php if ($value->module_type == 'things_connect_performance') : ?>

                                                <a class="btn action_btn" href="<?= site_url(); ?>admin/module/things_connect/mail/report/send/setting/<?= $value->module_id; ?>" title="Auto Mailer Report"><i class="fa fa-envelope" aria-hidden="true"></i></a>
                                            <?php endif; ?>
                                            <?php if ($value->module_type == 'material_management') : ?>
                                                <a class="btn action_btn material_report" rel="<?= $value->module_id; ?>" title="Material Reports"><i class="fa fa-tachometer"></i></a>
                                                <a class="btn action_btn dashboard_config" title="Dashboard Configuration" rel="<?= $value->module_id; ?>" title="Dashboard Settings"><i class="fa fa-bars"></i></a>
                                            <?php endif; ?>
                                            <?php if ($value->module_type != 'audit') : ?>
                                                <!-- 09/06/2022 -->
                                                <!--   <a class="btn action_btn" data-toggle="modal" data-target="#formreportsusersmodel<?= $value->module_id; ?>" title="Form Reports users"><i class="fa fa-address-card"></i></a> -->
                                            <?php endif; ?>
                                            <?php if ($value->module_type != 'form_via_form') : ?>
                                                <a class="btn action_btn" data-toggle="modal" data-target="#locationModel<?= $value->module_id; ?>" title="Resource Settings"><i class="fa fa-industry"></i></a>
                                                <!-- <i class="fa fa-industry"></i> -->
                                            <?php endif; ?>
                                            <?php if ($value->module_type != 'audit') : ?>
                                                <a class="btn action_btn" href="<?= site_url(); ?>admin/settings/reportcolumndynamic/<?= $value->module_id; ?>" title="Column Rename"><i class="fa fa-columns"></i></a>
                                            <?php endif; ?>

                                            <a class="btn action_btn" href="<?= site_url(); ?>admin/settings/dynamiclabel/<?= $value->module_id; ?>" title="Dynamic Label"><i class="fa fa-tag"></i></a>
                                            <a class="btn action_btn" href="<?= site_url(); ?>admin/module/moduleController/moduleSettingDownload/<?= $value->module_id; ?>" title="Download Setting"><i class="fa fa-download"></i></a>

                                            <a class="btn action_btn" href="<?= site_url(); ?>admin/module/barcode-conditions/add/<?= $value->module_id; ?>">Barcode Conditions</a>

                                            <?php if ($value->module_type == 'form_via_form') : ?>
                                                <a class="btn action_btn" href="<?= site_url(); ?>admin/formviaform/notification/template/<?= $value->module_id; ?>" target="_blank" rel="noopener noreferrer">Notify Templates</a>
                                            <?php endif; ?>

                                            <?php if (isset($value->module_dashboard_status) && $value->module_dashboard_status == 0 && $value->module_type == 'audit') :  ?>
                                                <a class="btn action_btn" href="<?= site_url(); ?>admin/settings/group/add/<?= $value->module_id; ?>" title="Add Module Group"><i class="fa fa-object-group"></i></a>
                                                <a class="btn action_btn" href="<?= site_url(); ?>admin/module/auto/mailer/report/send/<?= $value->module_id; ?>" title="Auto Mailer Report"><i class="fa fa-envelope" aria-hidden="true"></i></a>
                                                <!-- <a href="javascript:void(0);" class="btn action_btn modal_action_btn" title="Weld Insight Dashboard & Report Configuration." rel="<?= $value->module_id; ?>"  ><i class="fa fa-calendar-plus-o"></i></a> -->
                                                <a href="<?= site_url('admin/module/weld/insight/graph/list') ?>/<?= $value->module_id; ?>" class="btn action_btn show_modal" title="Weld Insight"><i class="fa fa-first-order"></i></a>
                                            <?php endif; ?>


                                            <?php if ($value->module_type == 'form_via_form') : ?>
                                                <!-- <a class="btn action_btn" href="<?= site_url(); ?>admin/module/settings/audit-form-style-add/<?= $value->module_id; ?>" title="Form Listing Style"><i class="fa fa-wpforms"></i></a> -->
                                            <?php endif; ?>

                                            <?php if ($value->module_type == 'audit') : ?>
                                                <a class="btn action_btn" href="<?= site_url(); ?>admin/module/performance/report/setting/<?= $value->module_id; ?>" title="Performance Report Setting"><i class="fa fa-wpforms"></i></a>
                                            <?php endif; ?>



                                            <div class="modal fade" id="userassignmodel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Users
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">
                                                                    &times;
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= site_url(); ?>admin/module/new/assignuser" method="post">
                                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group m-form__group">
                                                                            <label class="form-label">Users</label>
                                                                            <select class="form-control m-select2 DynamicSelect" placeholder="Modules" name="user_ids[]" style="width: 100%;" multiple>
                                                                                <?php
                                                                                $module_users = array();
                                                                                foreach ($userlist as $keyU => $value_ur) {
                                                                                    $user_modules = explode(',', $value_ur->user_modules);
                                                                                    $selected = "";
                                                                                    if ($user_modules && in_array($value->module_id, $user_modules)) {
                                                                                        $selected = "selected";
                                                                                        $module_users[] = $value_ur->user_id;
                                                                                    }
                                                                                ?>
                                                                                    <option value="<?= $value_ur->user_id; ?>" <?= $selected; ?>><?= $value_ur->name; ?></option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" name="module_users" value="<?= implode(',', $module_users); ?>">
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <button type="Submit" class="btn btn-success">
                                                                            Submit
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal fade" id="materialassignmodel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Materials
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">
                                                                    &times;
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= site_url(); ?>admin/module/new/assignmaterial" method="post">
                                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group m-form__group">
                                                                            <label class="form-label">Materials</label>
                                                                            <select class="form-control m-select2 DynamicSelect" placeholder="Modules" name="materials_ids[]" style="width: 100%;" multiple>
                                                                                <?php
                                                                                $assigned_materialdata = $this->MaterialModel->getAssignedMaterialsForModule($value->module_id);
                                                                                $material_assigned = $assigned_materialdata ? explode(',', $assigned_materialdata->material_assigned) : array();
                                                                                foreach ($material_list as $keyU => $value_ur) :
                                                                                    $selected_material = "";
                                                                                    if (in_array($value_ur->material_id, $material_assigned)) {
                                                                                        $selected_material = "selected";
                                                                                    }
                                                                                ?>
                                                                                    <option value="<?= $value_ur->material_id; ?>" <?= $selected_material; ?>><?= $value_ur->material_name; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <button type="Submit" class="btn btn-success">
                                                                            Submit
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- IOT Report Model -->
                                            <div class="modal fade" id="iotreportsmodel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                IOT Reports
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">
                                                                    &times;
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= site_url('admin/module/ModuleController/addIOTReport'); ?>" method="post">
                                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                <div class="row">
                                                                    <div class="col-md-12" style="overflow-x: auto;">
                                                                        <table class="table table-bordered table-striped" id="dynamicTable_<?= $value->module_id; ?>">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th style="width:40%;" width="40%">Reports</th>
                                                                                    <th style="width:40%;" width="40%">Display Name</th>
                                                                                    <th style="width:20%;" width="20%">Action</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php
                                                                                $iot_list = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_label", "module_id", $value->module_id, "", array("report_type" => "audit", "deleted_at" => "0000-00-00 00:00:00"));
                                                                                // $iot_list = $this->Sitefunction->getIdWiseDataAllData("tbl_iot_report_label","module_id",$value->module_id);
                                                                                if (!empty($iot_list)) {
                                                                                    foreach ($iot_list as $itkey => $itval) {

                                                                                ?>
                                                                                        <tr>
                                                                                            <td style="width:40%;" width="40%">
                                                                                                <input type="hidden" name="id[<?= $itkey; ?>]" value="<?= $itval->id; ?>">
                                                                                                <select class="form-control m-select2 DynamicSelect" name="report_id[<?= $itkey; ?>]" style="width: 100%;">
                                                                                                    <option value="">Select Report</option>
                                                                                                    <?php if (!empty($iot_report)) : ?>
                                                                                                        <?php foreach ($iot_report as $ikey => $rval) : ?>
                                                                                                            <option value="<?= $rval->id; ?>" <?= ($itval->report_id == $rval->id ? 'selected' : ''); ?>><?= $rval->report_name; ?></option>
                                                                                                        <?php endforeach; ?>
                                                                                                    <?php endif; ?>
                                                                                                </select>
                                                                                            </td>
                                                                                            <td style="width:40%;" width="40%">
                                                                                                <input type="text" class="form-control m-input" name="report_name[<?= $itkey; ?>]" value="<?= (!empty($itval->report_name) ? $itval->report_name : ''); ?>" style="width:100%;">
                                                                                            </td>
                                                                                            <td style="width:20%;" width="20%">
                                                                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-rel="checkboxOptionTable" onclick="removeRow(<?= $value->module_id; ?>,this,<?= $itval->id; ?>)"></i>
                                                                                            </td>
                                                                                        </tr>
                                                                                    <?php  }
                                                                                } else { ?>
                                                                                    <tr>
                                                                                        <td style="width:40%;" width="40%">
                                                                                            <select class="form-control m-select2 DynamicSelect" placeholder="Select Report" name="report_id[]" style="width: 100%;">
                                                                                                <option value="">Select Report</option>
                                                                                                <?php if (!empty($iot_report)) : ?>
                                                                                                    <?php foreach ($iot_report as $ikey => $rval) : ?>
                                                                                                        <option value="<?= $rval->id; ?>"><?= $rval->report_name; ?></option>
                                                                                                    <?php endforeach; ?>
                                                                                                <?php endif; ?>
                                                                                            </select>
                                                                                        </td>
                                                                                        <td style="width:40%;" width="40%">
                                                                                            <input type="text" class="form-control m-input" name="report_name[]" value="" style="width:100%;">
                                                                                        </td>
                                                                                        <td style="width:20%;" width="20%">
                                                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-rel="checkboxOptionTable" onclick="removeRow(<?= $value->module_id; ?>,this)"></i>
                                                                                        </td>
                                                                                    </tr>
                                                                                <?php } ?>
                                                                            </tbody>
                                                                        </table>
                                                                        <div class="text-right">
                                                                            <strong style="text-decoration: underline;cursor: pointer;" class="addNewKpiRow" onclick="functionAddDynamicRow(<?= $value->module_id; ?>)" data-rel="checkboxOptionTable">Add New Value</strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <button type="Submit" class="btn btn-success">
                                                                            Submit
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="formreportsmodel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Reports
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">
                                                                    &times;
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= site_url(); ?>admin/module/new/assignreport" method="post">
                                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group m-form__group">
                                                                            <label class="form-label">Reports</label>
                                                                            <?php
                                                                            $form_reports_array = array(
                                                                                "audit_report" => "Audit Report",
                                                                                "supplier_audit_report" => "Supplier Audit Report",
                                                                                "form_report" => "Form Report",
                                                                                "machine_audit_report" => "Machine Audit Report",
                                                                                "checksheet_audit_report" => "Checksheet Audit Report",
                                                                                "combine_checksheet_audit_report" => "Combine Checksheet Audit Report",
                                                                                "nc_report" => "NC Report",
                                                                                //"machine_history_report"=>"Machine History Report",
                                                                                "scheduling_report" => "Scheduling Report",
                                                                                "task_open_report" => "Task Open Report",
                                                                                "task_closed_report" => "Task Closed Report",
                                                                                "mtbf_report" => "MTBF Report",
                                                                                "nc_open_report" => "NC Open Report",
                                                                                "nc_closed_report" => "NC Closed Report",
                                                                                "mttr_report" => "MTTR Report",
                                                                                "section_performance_report" => "Section Performance Report",
                                                                                "summary_report" => "Summary Report",
                                                                                "scoring_report" => "Scoring Report",
                                                                                "schedulingStatus_report" => "Scheduling Status Report",
                                                                                "closuretimeform_report" => "Closure Time Report Form",
                                                                                "closuretimetask_report" => "Closure Time Report Task",
                                                                                "mtbf_advanced_report" => "MTBF Advanced",
                                                                                "maintenance_schedule_report" => "Maitenance Schedule Report",
                                                                                "schedule_weekly_report" => "Cleaning & Disinfection Report",
                                                                                "esg_monitoring_report" => "ESG Monitoring Report",
                                                                                "esg_complied_report" => "ESG Complied Report",
                                                                                "esg_aggregate_report" => "ESG Aggregate Report",
                                                                                "pm_schedule_report" => "PM Schedule Report",
                                                                                "material_process_report" => "Material Process Report",
                                                                                "material_rework_report" => "Material Rework Report",
                                                                                "energy_consumption_report" => "Energy Consumption Report",
                                                                                "q_a_report" => "Q&A Report",
                                                                                "pm_report" => "PM Compliance Scheduled Report",
                                                                                "daily_audit_report" => "Daily Audit Report",
                                                                                "mpcp_audit_report" => "MP CP Report",
                                                                                "material_rework_total_report" => "Material Rework Total Report"
                                                                            );
                                                                            $module_form_reports = $value->module_form_reports ? explode(',', $value->module_form_reports) : array();
                                                                            ?>
                                                                            <select class="form-control m-select2 DynamicSelect" placeholder="Reports" name="module_form_reports[]" style="width: 100%;" multiple>
                                                                                <?php foreach ($form_reports_array as $key_rpt => $value_report) : ?>
                                                                                    <option value="<?= $key_rpt; ?>" <?php if (in_array($key_rpt, $module_form_reports)) : echo "selected";
                                                                                                                        endif; ?>><?= $value_report; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <button type="Submit" class="btn btn-success">
                                                                            Submit
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="modulesettingmodel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Module Settings : <?= $value->module_name; ?>
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">
                                                                    &times;
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= site_url(); ?>admin/module/new/settings" method="post">
                                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group m-form__group">
                                                                            Is Only NC Detail &nbsp;&nbsp;<input type="checkbox" name="is_onlyNcDetail" value="1" style="width: 17px;height: 17px;" <?= $value->is_onlyNcDetail == 1 ? 'checked' : ''; ?>>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group m-form__group">
                                                                            Is SMS alert &nbsp;&nbsp;<input type="checkbox" name="is_message_alert" value="1" style="width: 17px;height: 17px;" <?= $value->is_message_alert == 1 ? 'checked' : ''; ?>>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php //echo "<pre>"; print_r($value); 
                                                                ?>
                                                                <div class="row" style="padding-top: 18px;">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group m-form__group">
                                                                            Set Workflow Limit &nbsp;&nbsp;<input type="number" placeholder="0" name="set_workflow_limit" value="<?= $value->workflow_limit_flag; ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <button type="Submit" class="btn btn-success">
                                                                            Submit
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="formreportsusersmodel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Form Reports Users
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">
                                                                    &times;
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= site_url('admin/module/ModuleController/addModuleReportUsers'); ?>" method="post">
                                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <table class="table table-bordered display nowrap" style="width:100%" id="sample_2">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>#</th>
                                                                                    <th>Report</th>
                                                                                    <th>Users</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php $module_form_reports = $value->module_form_reports ? explode(',', $value->module_form_reports) : array();
                                                                                if (!empty($module_form_reports)) {
                                                                                    $k_counter = 0;
                                                                                    foreach ($module_form_reports as $key => $rrow) {
                                                                                        $k_counter++;
                                                                                        $userreportlist = $this->ModuleModel->getModuleUserList($value->module_id, $rrow);
                                                                                ?>

                                                                                        <tr>
                                                                                            <td><?= $k_counter; ?></td>
                                                                                            <td>
                                                                                                <?= $rrow; ?>
                                                                                                <input type="hidden" name="id[<?= $k_counter; ?>]" value="<?= (!empty($userreportlist) ? $userreportlist->id : ''); ?>">
                                                                                                <input type="hidden" name="report_name[<?= $k_counter ?>]" value="<?= $rrow; ?>">
                                                                                            </td>
                                                                                            <td>
                                                                                                <select class="form-control m-select2 DynamicSelect" placeholder="Select users" name="userids[<?= $k_counter ?>][]" style="width: 100%;" multiple>
                                                                                                    <?php
                                                                                                    // $module_users = array();
                                                                                                    foreach ($userlist as $keyU => $value_ur) {
                                                                                                        $user_modules = explode(',', $value_ur->user_modules);
                                                                                                        $selected = "";
                                                                                                        if ($user_modules && in_array($value->module_id, $user_modules)) {
                                                                                                            if (!empty($userreportlist) && $userreportlist->users_ids != '') {
                                                                                                                $userids = explode(',', $userreportlist->users_ids);
                                                                                                                if ($userids && in_array($value_ur->user_id, $userids)) {
                                                                                                                    $selected = "selected";
                                                                                                                }
                                                                                                            }
                                                                                                            // $selected = "selected";
                                                                                                            // $module_users[] = $value_ur->user_id;

                                                                                                    ?>
                                                                                                            <option value="<?= $value_ur->user_id; ?>" <?= $selected; ?>><?= $value_ur->name; ?></option>
                                                                                                    <?php }
                                                                                                    } ?>

                                                                                                </select>
                                                                                            </td>
                                                                                        </tr>
                                                                                <?php }
                                                                                }
                                                                                ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <button type="Submit" class="btn btn-success">
                                                                            Submit
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if ($value->module_type == 'form_via_form') : ?>
                                                <div class="modal fade" id="dashboarModel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">
                                                                    Dashboard Style
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">
                                                                        &times;
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="<?= site_url(); ?>admin/module/ModuleController/updateDashboarStyle" method="post">
                                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                    <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">Checksheet Style :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="style_setting" id="style_1" value="1" <?= (!empty($value->dashboard_style) && $value->dashboard_style == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_1">Style-1</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="style_setting" id="style_2" value="2" <?= (isset($value->dashboard_style) && $value->dashboard_style == '2' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_2">Style-2</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="style_setting" id="style_3" value="3" <?= (isset($value->dashboard_style) && $value->dashboard_style == '3' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_3">Style-3</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">HIRA KPI :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="hira_module_status" id="style_k1" value="1" <?= (!empty($value->hira_module_status) && $value->hira_module_status == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_k1">Enable</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="hira_module_status" id="style_k2" value="0" <?= (isset($value->hira_module_status) && $value->hira_module_status == '0' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_k2">Disable</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">HIRA Graph :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="hira_graph_status" id="style_h1" value="1" <?= (!empty($value->hira_graph_status) && $value->hira_graph_status == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_h1">Enable</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="hira_graph_status" id="style_h2" value="0" <?= (isset($value->hira_graph_status) && $value->hira_graph_status == '0' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_h2">Disable</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">PM Dashboard :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="pm_dashboard_status" id="stylepm" value="1" <?= (!empty($value->pm_dashboard_status) && $value->pm_dashboard_status == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="stylepm">Enable</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="pm_dashboard_status" id="stylepm1" value="0" <?= (isset($value->pm_dashboard_status) && $value->pm_dashboard_status == '0' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="stylepm1">Disable</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">PM Machine Dashboard :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="pm_machine_dashboard_status" id="pmdash1" value="1" <?= (!empty($value->pm_machine_dashboard_status) && $value->pm_machine_dashboard_status == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="pmdash1">Enable</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="pm_machine_dashboard_status" id="pmdash2" value="0" <?= (isset($value->pm_machine_dashboard_status) && $value->pm_machine_dashboard_status == '0' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="pmdash2">Disable</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <button type="Submit" class="btn btn-success">
                                                                                Submit
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                    Close
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($value->module_type == 'audit') : ?>
                                                <div class="modal fade" id="dashboarModel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">
                                                                    Update Dashboard
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">
                                                                        &times;
                                                                    </span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="<?= site_url(); ?>admin/module/ModuleController/updateDashboarName" method="post">
                                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                    <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label">Dashboard Name</label>
                                                                                <input class="form-control m-input" type="text" name="dashboard_name" value="<?= $value->dashboard_name; ?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label">Button Background Color : </label>
                                                                                <input class="" type="color" name="dashboard_color" value="<?= $value->dashboard_color; ?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label">Dashboard Background Color : </label>
                                                                                <input class="" type="color" name="dashboard_bc" value="<?= $value->dashboard_background_color; ?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">Predictive InSights Display :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="future_dashboard_status" id="inlineRadio1" value="1" <?= (!empty($value->future_dashboard_status) && $value->future_dashboard_status == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="inlineRadio1">Yes</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="future_dashboard_status" id="inlineRadio2" value="0" <?= (isset($value->future_dashboard_status) && $value->future_dashboard_status == '0' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="inlineRadio2">No</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">Display SPC Dashboard :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="spc_dashboard_status" id="inlineRadio1" value="1" <?= (!empty($value->spc_dashboard_status) && $value->spc_dashboard_status == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="inlineRadio1">Yes</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="spc_dashboard_status" id="inlineRadio2" value="0" <?= (isset($value->spc_dashboard_status) && $value->spc_dashboard_status == '0' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="inlineRadio2">No</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">Dashboard Style :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="style_setting" id="style_1" value="1" <?= (!empty($value->dashboard_style) && $value->dashboard_style == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_1">Style-1</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="style_setting" id="style_2" value="2" <?= (isset($value->dashboard_style) && $value->dashboard_style == '2' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_2">Style-2</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="style_setting" id="style_3" value="3" <?= (isset($value->dashboard_style) && $value->dashboard_style == '3' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_3">Style-3</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">Display Resource Dropdown :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="resource_setting" id="r_yes" value="1" <?= (!empty($value->resource_list) && $value->resource_list == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="r_yes">Yes</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="resource_setting" id="r_no" value="0" <?= (isset($value->resource_list) && $value->resource_list == '0' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="r_no">No</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group m-form__group">
                                                                                <label class="form-label" style="margin-right:15px;">Raw data table for reporting :</label>
                                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                                    <input class="form-check-input" type="radio" name="row_table_reporting" id="rowTable" value="0" <?= (isset($value->row_table_reporting) && $value->row_table_reporting == '0' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="rowTable">Raw Table</label>
                                                                                </div>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="row_table_reporting" id="processedTable" value="1" <?= (isset($value->row_table_reporting) && $value->row_table_reporting == '1' ? 'checked' : ''); ?>>
                                                                                    <label class="form-check-label" style="padding-left: 0;" for="processedTable">Processed Table</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- 
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group m-form__group">
                                                                    <label class="form-label" style="margin-right:15px;">Weld Insight Dashboard :</label>
                                                                    <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                        <input class="form-check-input" type="radio" name="weld_insight_status" id="weld_enb"  value="1" <?= (isset($value->weld_insight_status) && $value->weld_insight_status == '1' ? 'checked' : ''); ?> >
                                                                        <label class="form-check-label" style="padding-left: 0;" for="weld_enb">Enable</label>
                                                                    </div>
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio" name="weld_insight_status" id="dis_weld" value="0" <?= (isset($value->weld_insight_status) && $value->weld_insight_status == '0' ? 'checked' : ''); ?>  >
                                                                        <label class="form-check-label" style="padding-left: 0;" for="dis_weld">Disable</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <button type="Submit" class="btn btn-success">
                                                                                Submit
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                    Close
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <div class="modal fade" id="locationModel<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Update Module Resource Settings
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">
                                                                    &times;
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= site_url(); ?>admin/module/ModuleController/UpdateResourceOrder" method="post">
                                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <input type="hidden" name="module_id" value="<?= $value->module_id; ?>">
                                                                <?php $moduleResourceList = $this->SitefunctionIot->getModuleResourceList($value->module_id, "", true);
                                                                // echo "<pre>";print_r($moduleResourceList);
                                                                if (!empty($moduleResourceList)) { ?>
                                                                    <div class="row mt-2">
                                                                        <div class="col-md-6"><strong>Resource Name</strong></div>
                                                                        <div class="col-md-3"><strong>Order</strong></div>
                                                                        <!-- <div class="col-md-3 text-center"><strong>Enable Form</strong></div> -->
                                                                        <!-- <div class="col-md-4"><strong>Form Id</strong></div> -->
                                                                    </div>
                                                                    <hr class="mt-2 mb-2">
                                                                    <?php
                                                                    foreach ($moduleResourceList as $mr_key => $mr_value) { ?>
                                                                        <div class="row mt-2">
                                                                            <div class="col-md-6">
                                                                                <input type="hidden" name="machine_map_id[<?= $mr_key; ?>]" value="<?= $mr_value->machine_map_id; ?>">
                                                                                <input type="text" class="form-control m-input" name="resource_naem[<?= $mr_key; ?>]" value="<?= $mr_value->location_name; ?>" readonly="readonly">
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <input type="number" min="0" class="form-control m-input" name="resource_order[<?= $mr_key; ?>]" value="<?= $mr_value->machine_order; ?>">
                                                                            </div>
                                                                            <!--   <div class="col-md-4">
                                                                <input type="number" min="0" class="form-control m-input" name="form_id[<?= $mr_key; ?>]" value="<?= !empty($mr_value->form_id) ? $mr_value->form_id : 0; ?>">
                                                            </div> -->
                                                                            <!--  <div class="col-md-3 text-center">
                                                                <label class="m-checkbox m-checkbox--solid m-checkbox--state-brand"><input type="checkbox" name="form_status[<?= $mr_key; ?>]" <?= $mr_value->form_status == 1 ? 'checked' : ''; ?> value="1" >&nbsp;<span></span></label>
                                                            </div> -->
                                                                        </div>
                                                                        <hr class="mt-2 mb-2">
                                                                <?php }
                                                                } ?>
                                                                <div class="row mt-2">
                                                                    <div class="col-12" style="text-align:right;">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                        <button type="Submit" class="btn btn-success">Submit</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <!-- <div class="modal-footer"></div> -->
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
</div>
<div class="modal fade" id="module_reports_list" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Things Connect IOT(Performance) Reports
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="report_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="material_reports_list" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Material Reports
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="material_report_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="fvf_report-model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Form Via Form Reports
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="fvf-report-div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="module_dashboard_list" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Things Connect Performance Dashboard
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="dashboard_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="weld_insight_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Weld Insight Dashboard & Report Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="weld_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="consumption_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width:1100px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Consumption Report Setting
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="consumption_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
    $("#sample_2").dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        "columns": [{
                "bSearchable": true,
            },
            {
                "bSearchable": true,
            },
            {
                "bSearchable": false,
            },
            {
                "bSearchable": false,
            },
            {
                "bSearchable": false,
            },
            {
                "bSearchable": false,
            },
            {
                "bSearchable": false,
            },
            {
                "bSearchable": false,
            },
            {
                "bSearchable": false,
            },
            // Include configurations for other columns as needed
        ],
        order: [],
        buttons: [{
                extend: 'excel',
                text: 'Export to Excel'
            } //'excel'
        ],
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }],
        "drawCallback": function(settings) {
            //$(".moduleassign_status_change").bootstrapSwitch();
            //$(".notification_switch").bootstrapSwitch();
            //$(".moduledashboard_status_change").bootstrapSwitch();
            $('.DynamicSelect').select2();
        },
    });

    $(document).on('click', '.resetFilter', function() {
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [{
                    extend: 'excel',
                    text: 'Export to Excel'
                } //'excel'
            ],
            aoColumnDefs: [{
                bSortable: false,
                aTargets: [-1]
            }]
        });
    });


    function notification_switch(thisStatus) {
        var $this = $(thisStatus);
        var status;
        if ($this.is(":checked")) {
            status = 'Enable';
        } else {
            status = 'Disable';
        }
        //var status = document.getElementById("notification_switch").checked;  alert(status); return 1;
        var module_id = $(thisStatus).attr("rel");

        //status = status == true ? 'Enable' : 'Disable';

        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/module/ModuleController/moduleNotificationStatus',
            data: {
                status: status,
                module_id: module_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    }


    /*$('#sample_1').on('switchChange.bootstrapSwitch', '.moduleassign_status_change', function(e, state) {*/

    function moduleassign_status_change(thisStatus) {

        var $this = $(thisStatus);
        var assign_status;
        if ($this.is(":checked")) {
            assign_status = 'Enable';
        } else {
            assign_status = 'Disable';
        }

        //var status = document.getElementById("moduleassign_status_change").checked;     
        var module_id = $(thisStatus).attr("rel");

        //status = status == true ? 'Enable' : 'Disable';

        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/module/ModuleController/moduleStatusChange',
            data: {
                status: assign_status,
                module_id: module_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    };
    /*$('#sample_1').on('switchChange.bootstrapSwitch', '.notification_switch', function(e, state) {*/



    /* $('#sample_1').on('switchChange.bootstrapSwitch', '.moduledashboard_status_change', function(e, state) {*/
    function moduledashboard_status_change(thisStatus) {
        //var status = document.getElementById("moduledashboard_status_change").checked;      
        var module_id = $(thisStatus).attr("rel");

        //status1 = status == true ? 'Enable' : 'Disable'; 
        var $this = $(thisStatus);
        var dashboard_status;
        if ($this.is(":checked")) {
            dashboard_status = 'Enable';
        } else {
            dashboard_status = 'Disable';
        }
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/module/ModuleController/moduleDashboardStatusChange',
            data: {
                status: dashboard_status,
                module_id: module_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    };
</script>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('.DynamicSelect').select2({});
</script>
<script type="text/javascript">
    function functionAddDynamicRow(index_id = 0) {
        var tableIds = "#dynamicTable_" + index_id;
        var row_html = '<tr><td style="width:40%;" width="40%"><select class="form-control m-select2 DynamicSelect" placeholder="Select Report" name="report_id[]" style="width: 100%;"><option value="">Select Report</option><?php if (!empty($iot_report)) : ?><?php foreach ($iot_report as $ikey => $rval) : ?><option value="<?= $rval->id; ?>"><?= $rval->report_name; ?></option><?php endforeach; ?><?php endif; ?></select></td><td style="width:40%;" width="40%"><input type="text" class="form-control m-input" name="report_name[]" value="" style="width:100%;" ></td><td style="width:20%;" width="20%"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" onclick="removeRow(' + index_id + ',this)" data-rel="checkboxOptionTable"></i></td></tr>';
        $(tableIds).append(row_html);
        $(".DynamicSelect").select2();
    }

    function removeRow(index_id = 0, data, report_id = 0) {
        // var tableIds = "#dynamicTable_"+index_id;
        if (report_id > 0) {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(data).parent().parent().remove();
                $.ajax({
                    type: 'get',
                    url: site_url + "admin/module/ModuleController/deleteIOT",
                    data: {
                        id: report_id
                    },
                    success: function(data) {

                    }
                });
            }
        } else {
            $(data).parent().parent().remove();
        }
    }
</script>

<script type="text/javascript">
    $("#sample_1").on("click", ".things_report", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/getModuleReport',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".report_div").html(response);
                    $('#module_reports_list').modal('toggle');
                }
            });
        }
    });
    $("#sample_1").on("click", ".material_report", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/getMaterialReport',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".material_report_div").html(response);
                    $('#material_reports_list').modal('toggle');
                }
            });
        }
    });
    $("#sample_1").on("click", ".form_reports", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/getFormReport',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".fvf-report-div").html(response);
                    $('#fvf_report-model').modal('toggle');
                }
            });
        }
    });
    $("#sample_1").on("click", ".consumption_btn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/get_consumption_setting',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".consumption_div").html(response);
                    $('#consumption_model').modal('toggle');
                }
            });
        }
    });
    $("#sample_1").on("click", ".dashboard_config", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/getModuleDashboard',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".dashboard_div").html(response);
                    $('#module_dashboard_list').modal('toggle');
                }
            });
        }
    });

    $("#sample_1").on("click", ".modal_action_btn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/weldModuleConfig',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".weld_div").html(response);
                    $('#weld_insight_modal').modal('toggle');
                }
            });
        }
    });
    // $("#sample_1").on("click",".show_modal", function(){
    //     var module_id = $(this).attr("rel");
    //     if(module_id){
    //         $.ajax({
    //             type:'get',
    //             url: site_url+'admin/module/ModuleController/enableWeldInsightGraph',
    //             data: { module_id:module_id },
    //             success:function(response){
    //                 $(".weld_div").html(response);
    //                 $('#weld_insight_modal').modal('toggle');
    //             }
    //         });
    //     }
    // });
</script>