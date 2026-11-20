<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$base_url = site_url();
// $showAdminColumns = $user_role != 5 ? 'true' : 'false';
$this->load->view("layout/header");
?>
<style type="text/css">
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

    td img {
        filter: invert(1);
    }

    td:nth-child(3) {
        text-align: center;
    }

    #sample_1 thead th {
        max-width: 1050px !important;
        min-width: 100px !important;
        white-space: normal;
    }

    #sample_1 thead th#md_dashboard {
        max-width: 1500px !important;
        min-width: 1050px !important;
        white-space: normal;
    }

    #sample_1 tbody td {
        max-width: 1050px !important;
        min-width: 100px !important;
        white-space: normal;
    }

    #sample_1 tbody td#md_dashboard {
        max-width: 1500px !important;
        min-width: 1050px !important;
        white-space: normal;
    }

    #sample_1>thead {
        background: rgb(17, 28, 49) !important;
        color: white !important;
        vertical-align: middle !important;
        border: 0 !important;
    }

    div.dataTables_scrollBody {
        max-height: 80vh !important;
    }

    .select2-container--default .select2-dropdown {
        z-index: 10000 !important;
    }
    .controls_btn a i,
    .controls_btn a img {
        /* scale: 1.3; */
        height: 40px;
        width: 40px;
        color: #74777b !important;
    }
    .controls_btn {
        background-color: white;
        border: 2px solid #f3efef;
        padding: 12px;
        text-align: center !important;
    }
    .controls_btn a {
        color: black !important;
    }
    .controls_btn h5,
    .controls_btn a h5 {
        font-size: 13px;
        margin-top: 5px;
        margin-bottom: 0px;
    }
    .controls_btn a.btn-primary {
        color: white !important;
        margin-top: 20px;
    }
    .controls_btn input {
        margin-top: 10px;
    }
    #loading_ajax {
        display: block;
    }
    /* @maulik@14112024 */
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }
    .controls_btn .btn {
        padding: 16px 0px 0px;
    }
    .license-key-tile .license-key-icon {
        display: inline-block;
        padding-top: 16px;
        line-height: 0;
    }
    .license-key-tile .license-key-icon svg {
        width: 40px;
        height: 40px;
        display: inline-block;
    }
    .license-key-tile .license-key-mask {
        margin: 6px 0 0;
        color: #74777b;
        font-size: 11px;
        line-height: 1.3;
        letter-spacing: 0.2px;
        word-break: break-all;
    }
    .license-key-tile .license-key-view-more,
    .license-key-tile .license-key-view-more:hover,
    .license-key-tile .license-key-view-more:focus,
    .license-key-tile .license-key-view-more:active {
        appearance: none;
        -webkit-appearance: none;
        background: transparent !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        padding: 4px 0 0;
        margin-top: 2px;
        color: #5867dd !important;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        cursor: pointer;
        text-decoration: none;
    }
    .license-key-tile .license-key-view-more:hover {
        text-decoration: underline;
    }
    .image-compression-tile .image-compression-icon {
        display: inline-block;
        line-height: 0;
    }
    .image-compression-tile .image-compression-icon svg {
        width: 40px;
        height: 40px;
        display: inline-block;
    }
    .image-compression-tile .image-compression-mode {
        margin: 4px 0 0;
        color: #74777b;
        font-size: 12px;
        line-height: 1.3;
    }
    #licenseKeyViewModal .modal-dialog {
        width: 480px !important;
        min-width: 480px !important;
        max-width: 480px !important;
        margin: 1.75rem auto;
    }
    #licenseKeyViewModal .modal-content {
        width: 480px !important;
        min-width: 480px !important;
        max-width: 480px !important;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
    }
    #licenseKeyViewModal .modal-header {
        align-items: center;
        border-bottom: 1px solid #f0f0f0;
        padding: 16px 20px;
    }
    #licenseKeyViewModal .modal-title {
        font-size: 16px;
        font-weight: 600;
        color: #2f3036;
    }
    #licenseKeyViewModal .modal-body {
        padding: 20px;
    }
    #licenseKeyViewModal .license-key-copy-row {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    #licenseKeyViewModal .license-key-full {
        flex: 1;
        margin: 0;
        padding: 14px 16px;
        background: #f6f7fb;
        border: 1px solid #e6e8f0;
        border-radius: 8px;
        color: #2f3036;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: 0.4px;
        text-align: center;
        word-break: break-all;
    }
    #licenseKeyViewModal .license-key-copy-btn {
        flex: 0 0 auto;
        width: 42px;
        height: 42px;
        padding: 0;
        border: 1px solid #e6e8f0;
        border-radius: 8px;
        background: #fff;
        color: #5867dd;
        cursor: pointer;
        line-height: 0;
    }
    #licenseKeyViewModal .license-key-copy-btn:hover {
        background: #f6f7fb;
    }
    #licenseKeyViewModal .license-key-copy-btn.is-copied {
        color: #0abb87;
        border-color: #b7ebc6;
        background: #f3fbf6;
    }
    .controls_btn span.m-switch {
        padding-top: 20px;
    }
    .controls_btn span.m-switch span { margin-right: 10px}
    .m-switch input:checked ~ span:before { box-shadow: none;}

    .modal-dialog {
        max-width: 95%;
        margin-left: auto;
        margin-right: auto;
    }
</style>
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <div class="m-content pl-0 pr-0 pt-0">
        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">


            <?php $this->load->view("layout/flash_messages"); ?>
            <div style="padding: 19px 0px 19px 19px; border-bottom: 1px solid #ccc;">
                <h4 style="margin: 0; white-space: normal; word-break: break-word; width:80%"><b>Module Controls</b> : <?= $module_data->module_name ?></h4>
            </div>
            <div class="m-content" style="min-height: auto !important;">
                <div class="m-portlet m-portlet--mobile bg-white mb-0 ">
                    <!-- /  <a href="<?= site_url(); ?>admin/module/list/new" class="btn btn-secondary mb-3 ml-0">Back</a> -->


                    <div class="container-fluid module_controls">
                        <div class="row">
                            <!-- checkbox -->
                            <?php if ($user_role != 5) : ?>
                                <!-- module status -->
                                <div class="col-md-2 controls_btn">
                                    <span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input
                                                type="checkbox"
                                                class="moduleassign_status_change"
                                                name="moduleassign_status_change"
                                                id="moduleassign_status_change"
                                                rel="<?= $module_id ?>"
                                                onclick="moduleassign_status_change(this);"
                                                <?= isset($module_data->module_status) && $module_data->module_status == 0 ? 'checked' : '' ?>>
                                            <span></span>
                                             &nbsp;
                                           
                                            <?= isset($module_data->module_status) && $module_data->module_status == 0 ? 'Active' : 'Disabled' ?>

                                        </label>
                                    </span>
                                    <span style="vertical-align:super;">
                                    </span>
                                    <h5 class="pt-3">Module Status</h5>

                                </div>


                                <!-- module dashboard status -->
                                <div class="col-md-2 controls_btn">
                                    <span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input
                                                type="checkbox"
                                                class="moduledashboard_status_change"
                                                name="moduledashboard_status_change"
                                                id="moduledashboard_status_change"
                                                rel="<?= $module_id ?>"
                                                onclick="moduledashboard_status_change(this);"
                                                <?= isset($module_data->module_dashboard_status) && $module_data->module_dashboard_status == 0 ? 'checked' : '' ?>>
                                            <span></span>
                                              &nbsp;
                                           
                                            <?= isset($module_data->module_dashboard_status) && $module_data->module_dashboard_status == 0 ? 'Active' : 'Disabled' ?>

                                        </label>
                                    </span>

                                    <span style="vertical-align: super;">
                                    </span>

                                    <?php if ($module_data->module_dashboard_status == 0 && $module_data->module_type == 'form_via_form') : ?>
                                        &nbsp;<a href="<?= $base_url ?>admin/module/edit/dashboard/label/<?= $module_id ?>" id="linkedit" title="Dashboard Configuration">
                                            <i class="flaticon-settings-1"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($module_data->module_dashboard_status == 0 && $module_data->module_type == 'audit') : ?>
                                        &nbsp;<a href="<?= $base_url ?>admin/module/dashboard/label/edit/<?= $module_id ?>" id="linkedit" title="Dashboard Configuration">
                                            <i class="flaticon-settings-1"></i>
                                        </a>
                                        <?php if ($module_data->weld_insight_status == "1") : ?>
                                            &nbsp;<a href="<?= $base_url ?>admin/weld/dashboard/label/config/<?= $module_id ?>" id="linkedit" title="Weld Insight Dashboard Settings">
                                                <i class="fa fa-wpforms" style="font-size: 16px;"></i>
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <?php if ($module_data->module_dashboard_status == 0 && $module_data->module_type == 'things_connect_performance') : ?>
                                        &nbsp;<a href="<?= $base_url ?>admin/module/dashboard/label/resource/wise/add/<?= $module_id ?>" id="linkedit" title="Dashboard Configuration">
                                            <i class="flaticon-settings-1"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($module_data->module_dashboard_status == 0 && $module_data->module_type == 'mom') : ?>
                                        &nbsp;<a href="<?= $base_url ?>admin/module/dashboard/mom/setting/<?= $module_id ?>" id="linkedit" title="Dashboard Configuration">
                                            <i class="flaticon-settings-1"></i>
                                        </a>
                                    <?php endif; ?>

                                    <h5 class="pt-3">Module Dashboard Status</h5>

                                </div>
                            <?php endif; ?>
                            <!-- module email notification -->
                            <div class="col-md-2 controls_btn">
                                <span class="m-switch m-switch--outline m-switch--warning">
                                    <label >
                                        <input
                                            type="checkbox"
                                            class="notification_switch"
                                            name="notification_switch"
                                            id="notification_switch"
                                            rel="<?= $module_id ?>"
                                            onchange="notification_switch(this);"
                                            <?= isset($module_data->notification_status) && $module_data->notification_status == 1 ? 'checked' : '' ?>>
                                        <span ></span>
                                          &nbsp;
                                           
                                        <?= isset($module_data->notification_status) && $module_data->notification_status == 1 ? 'Active' : 'Disabled' ?>

                                    </label>
                                </span>

                                <!-- <span style="vertical-align: super;">
                                    <?= isset($module_data->notification_status) && $module_data->notification_status == 1 ? 'Active' : 'Disabled' ?>
                                </span> -->

                                <h5 class="pt-3">Email Notification</h5>

                            </div>
                            <!-- module department -->
                            <?php if (isset($module_department_name)) : ?>
                                <div class="col-md-2 controls_btn">

                                    <h5 class="mt-4">Department Name -<?= $module_department_name ?></h5>
                                </div>
                            <?php endif; ?>
                            <!-- is iot tab -->
                            <?php if ($user_role != 5) : ?>
                                <?php if ($module_data->is_iot_tab == 1 && $user_role != 5) : ?>
                                    <div class="col-md-2 controls_btn">
                                        <h3><?= $module_data->is_iot_tab == 1 ? "Yes" : "" ?></h3>
                                        <h5>IOT Tab</h5>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-2 controls_btn">
                                    <!-- 'delete' -->
                                    <form action="<?= $base_url ?>admin/module/new/delete" method="post" style="display: inline;" id="moduleControlDeleteForm">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <input type="hidden" name="module_id" value="<?= $this->Sitefunction->encrypt($module_id) ?>">
                                        <button type="submit" class="btn" title="Delete" style="background: none; border: none; cursor: pointer;">
                                            <img src="<?= $base_url ?>assets/image_used/module_control/trash.png" style="height: 40px; width: 40px;" alt="Delete Icon" />
                                            <h5 class="pt-3">Delete</h5>
                                        </button>
                                    </form>
                                </div>
                                <!-- External Dashboard -->
                                <div class="col-md-2 controls_btn">
                                    <a class="btn" href="<?= $base_url ?>admin/module/url?module_id=<?= $module_id ?>" title="Link External Dashboards"><img src="<?= $base_url ?>assets/image_used/link_external_dashboard.svg" alt="no img" />
                                        <h5 class="pt-3">External Dashboard</h5>
                                    </a>
                                </div>
                                <!-- Module Users -->
                                <div class="col-md-2 controls_btn">
                                    <a class="btn moduleusersshow" rel="<?= $module_id ?>" title="Module Users"><img src="<?= $base_url ?>assets/image_used/module_control/frame.png"  style="height: 40px; width: 40px;"alt="no img" />
                                        <h5 class="pt-2">Module Users</h5>
                                    </a>
                                </div>
                                <!-- Module Labels -->
                                <!-- @maulik@24-12-2024 ## commented -->
                                <!-- <div class="col-2 controls_btn">
                                    <a class="btn" title="Module Labels" href="<?= $base_url ?>admin/setting/module/label/column/<?= $module_id ?>"><img src="<?= $base_url ?>assets/image_used/module_labels.svg" alt="no img" />
                                        <h5>Module Labels</h5>
                                    </a>
                                </div> -->
                                <!-- 'form_via_form' -->
                                <?php if ($module_data->module_type === 'form_via_form') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn form_via_form_dashboard_setting" rel="<?= $module_id ?>" title="Module Settings"><img src="<?= $base_url ?>assets/image_used/module_control/element-2.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Module Settings</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn formviaformdashboardstylebtn" rel="<?= $module_id ?>" title="Dashboard Style"><img src="<?= $base_url ?>assets/image_used/module_control/graph.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Dashboard Style</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn form_reports" rel="<?= $module_id ?>" title="Form Reports"><img src="<?= $base_url ?>assets/image_used/module_control/note.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Form Report</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" href="<?= $base_url ?>admin/module/shift/<?= $module_id ?>" title="Module Shift"><img src="<?= $base_url ?>assets/image_used/module_control/video-time.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Module Shift</h5>
                                        </a>
                                    </div>

                                    <?php
                                    $controlNotificationEngines = [
                                        "name" => "Notification Engines",
                                        "icon" => $base_url . "assets/image_used/module_control/notification-bing.png",
                                        "url" => $base_url . "admin/formviaform/notification/template/$module_id",
                                        "target" => "_self",
                                        "class" => "controls_btn"
                                    ];
                                    ?>
                                    <div class="col-md-2 <?= $controlNotificationEngines['class']; ?>">
                                        <a class="btn" title="<?= $controlNotificationEngines['name']; ?>" href="<?= $controlNotificationEngines['url']; ?>" target="<?= $controlNotificationEngines['target']; ?>">
                                            <img src="<?= $controlNotificationEngines['icon']; ?>" alt="<?= $controlNotificationEngines['name']; ?>" style="height: 40px; width: 40px;" />
                                            <h5 class="pt-2"><?= $controlNotificationEngines['name']; ?></h5>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <!-- 'things_connect_performance' OR 'audit' -->
                                <?php if ($module_data->module_type === 'things_connect_performance' || $module_data->module_type === 'audit') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn dashboard_config" title="Dashboard Configuration" rel="<?= $module_id ?>"><img src="<?= $base_url ?>assets/image_used/dashboard_configuration.svg" alt="no img" />
                                            <h5 class="pt-2">Dashboard Configuration</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn things_report" rel="<?= $module_id ?>" title="Things connect IOT Reports"><img src="<?= $base_url ?>assets/image_used/module_control/note.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">IOT Reports</h5>
                                        </a>
                                    </div>

                                    <?php if ($module_data->module_type !== 'things_connect_performance') : ?>
                                        <div class="col-md-2 controls_btn">
                                            <a class="btn" href="<?= $base_url ?>admin/module/things_connect/mail/report/send/setting/<?= $module_id ?>" title="Auto Mailer Setting"><img src="<?= $base_url ?>assets/image_used/auto_mailer_report.svg" alt="no img" />
                                                <h5 class="pt-2">Auto Mailer Setting</h5>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn iotdashboardstylebtn" rel="<?= $module_id ?>" title="Dashboard Style"><img src="<?= $base_url ?>assets/image_used/dashboard_style.svg" alt="no img" />
                                            <h5 class="pt-2">Dashboard Style</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <!-- audit -->
                                <?php if ($module_data->module_type === 'audit') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn consumption_btn" rel="<?= $module_id ?>" title="Consumption Report Setting"><img src="<?= $base_url ?>assets/image_used/custom_report_setting.svg" alt="no img" />
                                            <h5 class="pt-2">Consumption Report</h5>
                                        </a>
                                    </div>

                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" href="<?= $base_url ?>admin/module/custom/report/add/<?= $module_id ?>" title="Custom Report"><img src="<?= $base_url ?>assets/image_used/custom_report.svg" alt="no img" />
                                            <h5 class="pt-2">Custom Report</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" href="<?= $base_url ?>admin/module/performance/report/setting/<?= $module_id ?>" title="Performance Report Setting"><img src="<?= $base_url ?>assets/image_used/perf_report_setting.svg" alt="no img" />
                                            <h5 class="pt-2">Performance Report</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <!-- material_management -->
                                <?php if ($module_data->module_type === 'material_management') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn material_report" rel="<?= $module_id ?>" title="Material Reports"><img src="<?= $base_url ?>assets/image_used/form_report.svg" alt="no img" />
                                            <h5 class="pt-2">Material Reports</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn dashboard_config" title="Dashboard Configuration" rel="<?= $module_id ?>" title="Dashboard Settings"><img src="<?= $base_url ?>assets/image_used/setting_icon.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Dashboard Configuration</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <!-- not form_via_form -->
                                <?php if ($module_data->module_type !== 'form_via_form') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <!-- class "modulelocationbtn" @Nilesh@13032026 hidden popup model -->
                                        <a class="btn " href="<?=site_url();?>admin/module/resource/order/preview/<?= $module_id ?>" rel="<?= $module_id ?>" title="Resource Settings"><img src="<?= $base_url ?>assets/image_used/module_control/setting.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Resource Order Preview</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <!-- not audit -->
                                <?php if ($module_data->module_type !== 'audit') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" href="<?= $base_url ?>admin/settings/reportcolumndynamic/<?= $module_id ?>" title="Column Rename"><img src="<?= $base_url ?>assets/image_used/module_control/element-2.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Column Rename</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php if ($module_data->module_type !== 'things_connect_performance') : ?>
                                    <!-- Dynamic label -->
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" title="Dynamic Labels" href="<?= $base_url ?>admin/settings/dynamiclabel/<?= $module_id ?>"><img src="<?= $base_url ?>assets/image_used/dynamic_label.svg" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Dynamic Label</h5>
                                        </a>
                                    </div>

                                    <!-- Download Setting -->
                                    <!-- @maulik@24-12-2024 ## commented -->
                                    <!-- <div class="col-2 controls_btn">
                                            <a class="btn" title="Download Setting" href="<?= $base_url ?>admin/module/moduleController/moduleSettingDownload/<?= $module_id ?>"><img src="<?= $base_url ?>assets/image_used/download_setting.svg" alt="no img" />
                                                <h5>Download Setting</h5>
                                            </a>
                                        </div> -->
                                    <!-- Barcode condition -->

                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" href="<?= $base_url ?>admin/module/barcode-conditions/add/<?= $module_id ?>" title="Barcode Conditions"><img src="<?= $base_url ?>assets/image_used/module_control/scan-barcode.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Barcode Conditions</h5>
                                        </a>

                                        <!-- <img src="<?= $base_url ?>assets/image_used/module_controlscan-barcode.png" alt="no img" />
                                        <a class="btn btn-primary mb-2 btn-md" href="<?= $base_url ?>admin/module/barcode-conditions/add/<?= $module_id ?>">Barcode Conditions</a> -->
                                    </div>
                                <?php endif; ?>
                                <!-- Module Subscription added by @maulik@11-03-2024 -->
                                <div class="col-md-2 controls_btn">
                                    <a class="btn module_subscription" href="<?= site_url(); ?>admin/module/module-subscription/<?= $module_id ?>" rel=" <?= $fvf_main_form_id; ?>" title="Module Subscription"><img src="<?= $base_url ?>assets/image_used/card-add.svg" style="height: 40px; width: 40px;" alt="no img" />
                                        <h5 class="pt-2">Module Subscription</h5>
                                    </a>
                                </div>
                                <?php if ($module_data->module_type !== 'things_connect_performance' && false) : ?>
                                    <!-- Module Flag added by @maulik@13-03-2024 for dynamic labeling-->
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn module_subscription" href="<?= site_url(); ?>admin/module/module-flag/<?= $module_id ?>" rel=" <?= $fvf_main_form_id; ?>" title="Module Subscription"><img src="<?= site_url() . MAIN_UPLOAD_PATH; ?>assets/image_used/module_flag.svg" alt="no img" />
                                            <h5 class="pt-2">Module Flag</h5>
                                        </a>
                                    </div>
                                    <!-- End -->
                                <?php endif; ?>
                                <?php if ($module_data->module_dashboard_status == 0 && $module_data->module_type == 'audit') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" href="<?= $base_url ?>admin/settings/group/add/<?= $module_id ?>" title="Add Module Group"><img src="<?= $base_url ?>assets/image_used/module_group.svg" alt="no img" />
                                            <h5 class="pt-2">Add Module Group</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" href="<?= $base_url ?>admin/module/auto/mailer/report/send/<?= $module_id ?>" title="Auto Mailer Report"><img src="<?= $base_url ?>assets/image_used/auto_mailer_report_send.svg" alt="no img" />
                                            <h5 class="pt-2">Auto Mailer Report</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn show_modal" href="<?= $base_url ?>admin/module/weld/insight/graph/list/<?= $module_id ?>" title="Weld Insight"><img src="<?= $base_url ?>assets/image_used/weld_insights.svg" alt="no img" />
                                            <h5 class="pt-2">Weld Insight</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php if ($module_data->module_type === 'things_connect_performance') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <a class="btn" href="<?= $base_url ?>admin/module/shift/<?= $module_id ?>" title="Module Shift"><img src="<?= $base_url ?>assets/image_used/module_shift.svg" alt="no img" />
                                            <h5 class="pt-2">Module Shift</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a href="<?= site_url('admin/module/offline/machine/alert/') ?><?= $module_id ?>" class="btn " rel="<?= $module_id ?>" title="Offline Machine Alert"><img src="<?= $base_url ?>assets/image_used/module_control/monitor.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Offline Machine Alert</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a href="<?= site_url('admin/module/plan/expiry/alert/') ?><?= $module_id ?>" class="btn " rel="<?= $module_id ?>" title="Plan Expiry Alert"><img src="<?= $base_url ?>assets/image_used/module_control/notification-status.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Plan Expiry Alert</h5>
                                        </a>
                                    </div>
                                    <div class="col-md-2 controls_btn">
                                        <a href="javascript:void(0)" class="btn linkExternalFrom" rel="<?= $module_id ?>" title="Link IOT External Forms"><img src="<?= $base_url ?>assets/image_used/module_control/link.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Link IOT External Forms</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <?php if ($module_data->module_type === 'things_connect_performance'): ?>
                                    <div class="col-md-2 controls_btn">
                                        <a href="<?= site_url('admin/module/data/download/') ?><?= $module_id ?>" class="btn" title="Download Configuration Sheet"><img src="<?= $base_url ?>assets/image_used/module_control/document-download.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Download Configuration</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php if ($module_data->module_dashboard_status == 0 && $module_data->module_type == 'form_via_form') : ?>
                                    <div class="col-md-2 controls_btn">
                                        <a href="<?= $base_url ?>admin/module/edit/dashboard/label/<?= $module_id ?>" class="btn" title="Download Configuration Sheet"><img src="<?= $base_url ?>assets/image_used/module_control/chart-2.png" style="height: 40px; width: 40px;" alt="no img" />
                                            <h5 class="pt-2">Dashboard Config</h5>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- @bhavesh@15122025 Module Machine mapping -->
                                <div class="col-md-2 controls_btn">
                                    <a class="btn moduleuMachineMap" rel="<?= $module_id ?>" title="Module Machine"><img src="<?= $base_url ?>assets/image_used/cpu.svg"  style="height: 40px; width: 40px;"alt="no img" />
                                        <h5 class="pt-2">Module Machine</h5>
                                    </a>
                                </div>
                                <!-- @bhavesh@15122025 Module Machine mapping -->
                            <?php
                            endif; ?>
                            <div class="col-md-2 controls_btn">
                                <a href="<?= site_url('admin/module/cr/view/') ?><?= $module_id ?>" class="btn" title="Module CR"><img src="<?= $base_url ?>assets/image_used/plane-tickets.png" style="height: 40px; width: 40px;" alt="no img" />
                                    <h5 class="pt-2">Module CR</h5>
                                </a>
                            </div>

                            <?php if($user_role == 2) : //@kiran@27112025 - Show this two flag only for company admin ?>
                            <!-- //@kiran@10102025 - 396353 - License expiring message flashing on Module and correction of date format for Project Detail -->
                            <div class="col-md-2 controls_btn">
                                <span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input
                                            type="checkbox"
                                            class="expiring_soon"
                                            name="expiring_soon"
                                            id="expiring_soon"
                                            rel="<?= $module_id ?>"
                                            onclick="expiring_soon_change(this);"
                                            <?= isset($module_data->expiring_soon) && $module_data->expiring_soon == 1 ? 'checked' : '' ?>>
                                            <span></span>
                                            &nbsp;
                                            <?= isset($module_data->expiring_soon) && $module_data->expiring_soon == 1 ? 'Active' : 'Disabled' ?>
                                    </label>
                                </span>
                                <span style="vertical-align:super;">
                                </span>
                                <?php 
                                    // @Nilesh@01042025##-external reports dyanmic laber fetch
                                    $expirySoonDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
                                        array(
                                            'labelKey' => 'module_expiring_soon',
                                            'company_id' => $company_id
                                        )
                                    );
                                ?>
                                <h5 class="pt-3"><?= isset($expirySoonDynamicName->label_name) ? $expirySoonDynamicName->label_name : 'Expiring Soon';  ?></h5>
                            </div>
                            <!-- end@kiran -->
                            <!-- @kiran@27112025#showExpireOnModuleclick - Show dynamic label for show expiry alert on module click -->
                            <div class="col-md-2 controls_btn">
                                <span class="m-switch m-switch--outline m-switch--warning">
                                    <label >
                                        <input
                                            type="checkbox"
                                            class="module_show_expire_alert_switch"
                                            name="module_show_expire_alert_switch"
                                            id="module_show_expire_alert_switch"
                                            rel="<?= $module_id ?>"
                                            onchange="module_show_expire_alert_switch(this);"
                                            <?= isset($module_data->show_expiry_alert_on_click) && $module_data->show_expiry_alert_on_click == 1 ? 'checked' : '' ?>>
                                        <span ></span>
                                          &nbsp;
                                    </label>
                                </span>
                                <?= isset($module_data->show_expiry_alert_on_click) && $module_data->show_expiry_alert_on_click == 1 ? 'Active' : 'Disabled' ?>
                                <h5 class="pt-3">Show Expiry Alert On Module click</h5>
                            </div>
                            <!-- @kiran@27112025#showExpireOnModuleclick -->
                            <?php endif; ?>
                            
                            <?php if ($module_data->module_type == 'facility_reservations' && $user_role == 2) : ?>
                                <div class="col-md-2 controls_btn">
                                    <a class="btn calender_tab" rel="<?= $module_id ?>" title="Calender Settings"><img src="<?= $base_url ?>assets/image_used/setting_icon.png" style="height: 40px; width: 40px;" alt="no img" />
                                        <h5 class="pt-2">Settings</h5>
                                    </a>
                                </div>
                            <?php endif; ?>
                             <div class="col-md-2 controls_btn">
                                <a class="btn module_status_type" rel="<?= $module_id ?>" title="Module Status Type Settings"><img src="<?= $base_url ?>assets/image_used/story.svg" style="height: 40px; width: 40px;" alt="no img" />
                                    <h5 class="pt-2">App State(<?= isset($module_data->module_status_type) ? $module_data->module_status_type : '' ?>)</h5>
                                </a>
                            </div>
                            <?php
                            $LKey = $module_data->license_key ?? '';
                            if($LKey != ''){
                                $LKeyParts = explode('-', (string) $LKey);
                                
                                $LKeyLastPart = array_pop($LKeyParts);
                                $LKeyMaskedParts = array();
                                foreach ($LKeyParts as $LKeyPart) {
                                    $LKeyMaskedParts[] = '****';
                                }
                                if ($LKeyLastPart !== null && $LKeyLastPart !== '') {
                                    $LKeyMaskedParts[] = $LKeyLastPart;
                                }
                                $LKeyMasked = implode('-', $LKeyMaskedParts);
                            }else{
                                $LKeyMasked = 'No License Key Found';
                            }
                            //@mitesh@18112026#ImageCompression - tile immediately before License Key
                            $imageCompressionQuality = (isset($module_data->image_compression_quality) && $module_data->image_compression_quality === 'compressed') ? 'compressed' : 'original';
                            $imageCompressionLabel = $imageCompressionQuality === 'compressed' ? 'Compressed Quality' : 'Original Quality';
                            ?>
                            <div class="col-md-2 controls_btn image-compression-tile">
                                <a href="javascript:void(0)" class="btn image_compression_setting" rel="<?= (int) $module_id ?>" title="Image compression">
                                    <span class="image-compression-icon" aria-hidden="true">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="3.75" y="5.25" width="16.5" height="13.5" rx="2" stroke="#45464E" stroke-width="1.5"/>
                                            <circle cx="8.5" cy="9.5" r="1.4" stroke="#45464E" stroke-width="1.5"/>
                                            <path d="M4.5 16.25 9 12.25 12.25 15.25 15.25 12.75 19.5 16.5" stroke="#45464E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <h5 class="pt-2">Image compression</h5>
                                    <p class="image-compression-mode"><?= htmlspecialchars($imageCompressionLabel, ENT_QUOTES, 'UTF-8') ?></p>
                                </a>
                            </div>
                            <div class="col-md-2 controls_btn license-key-tile">
                                <span class="license-key-icon" title="License Key">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" stroke="#45464E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <h5 class="pt-2"> License Key</h5>
                                <p class="license-key-mask"><?= htmlspecialchars($LKeyMasked, ENT_QUOTES, 'UTF-8') ?></p>
                                <?php if ($LKey !== '') : ?>
                                    <button type="button" class="license-key-view-more" data-toggle="modal" data-target="#licenseKeyViewModal">View More</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- form via form module settings  -->
<div class="modal fade" id="modulesettingmodel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Module Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modulesetting_div">

                </div>
            </div>
            <!-- <div class="modal-footer">
                
            </div> -->
        </div>
    </div>
</div>
<!-- end -->
<!-- user assign module  -->
<div class="modal fade" id="userassignmodel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                <div class="moduleuser_div"></div>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>
<!-- end  -->
<!-- iot dashboard config  -->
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
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>
<!-- end -->
<!-- things connect report config  -->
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
<!-- end -->

<!-- consumption report setting  -->
<div class="modal fade" id="consumption_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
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
<!-- end  -->
<!-- Iot Dashboard style  -->
<div class="modal fade" id="iotdashboardstyle" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                <div class="iotdashboardstyle_div"></div>
            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>
<!-- end  -->

<!-- form report shwo model  -->
<div class="modal fade" id="fvf_report-model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg fvf-report-dialog" role="document">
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
            <!-- <div class="modal-footer">
                
            </div> -->
        </div>
    </div>
</div>
<!-- end -->

<!-- form via form dashbaord style  -->
<div class="modal fade" id="formviaformdashbaordstylemodel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                <div class="formviaformdashbaordstyle_div"></div>
            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>
<!-- end -->

<!-- material report config model  -->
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
<!-- end -->

<!-- location config model  -->
<div class="modal fade" id="modulelocationModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                <div class="modulelocation_div"></div>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- setting model  -->
<div class="modal fade" id="moduleCalenderModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modulesettings_div"></div>
            </div>
        </div>
    </div>
</div>
<!-- end -->
<!-- things connect report config  -->
<div class="modal fade" id="machineOfflineModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Offline Machine Alert Setting
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="offline-div">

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
<!-- end -->
<!-- things connect report external rejection form linked  -->
<div class="modal fade" id="externalformLinked" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Link IOT External Forms
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="rejectionFormDiv">
                </div>
            </div>
            <!-- <div class="modal-footer">
                
            </div> -->
        </div>
    </div>
</div>
<!-- end -->
<!-- Machine assign module  -->
<div class="modal fade" id="moduleuMachineMap" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Machine Mapping
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="moduleMachine_div"></div>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>
<!-- end  -->
<!-- Machine assign module  -->
<div class="modal fade" id="imageCompressionModel" tabindex="-1" role="dialog" aria-labelledby="imageCompressionModelLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageCompressionModelLabel">Image compression</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="imageCompression_div"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modulestatustypeModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Module Status Type
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="moduleStatusType_div"></div>
            </div>
        </div>
    </div>
</div>
<!-- end  -->
<div class="modal fade" id="licenseKeyViewModal" tabindex="-1" role="dialog" aria-labelledby="licenseKeyViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="licenseKeyViewModalLabel">License Key</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="license-key-copy-row">
                    <p class="license-key-full" id="licenseKeyFullText"><?= htmlspecialchars(isset($LKey) ? $LKey : '', ENT_QUOTES, 'UTF-8') ?></p>
                    <button type="button" class="license-key-copy-btn" id="licenseKeyCopyBtn" title="Copy license key">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
<style type="text/css">
    .modal.show,
    .modal.fade {
        position: fixed !important;
        top: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    .modal.show .modal-dialog,
    .modal.fade .modal-dialog {
        width: 920px !important;
        max-width: calc(100vw - 32px) !important;
        margin-top: 7% !important;
        margin-right: auto !important;
        margin-bottom: 1.75rem !important;
        margin-left: auto !important;
        min-height: 0 !important;
        height: auto !important;
        display: block !important;
        float: none !important;
        position: relative !important;
        transform: none !important;
        left: auto !important;
        right: auto !important;
    }
    .modal.show .modal-dialog::before,
    .modal.fade .modal-dialog::before {
        display: none !important;
        content: none !important;
        height: 0 !important;
    }
    .modal.show .modal-content,
    .modal.fade .modal-content {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
    }
    #fvf_report-model.show .fvf-report-dialog,
    #fvf_report-model.fade .fvf-report-dialog {
        width: auto;
        max-width: 920px !important;
    }
    #imageCompressionModel.modal .modal-dialog,
    #imageCompressionModel.modal.show .modal-dialog,
    #imageCompressionModel.modal.fade .modal-dialog {
        width: 520px !important;
        min-width: 0 !important;
        max-width: calc(100vw - 32px) !important;
        display: block !important;
        float: none !important;
        position: relative !important;
        left: auto !important;
        right: auto !important;
        margin-top: 7% !important;
        margin-right: auto !important;
        margin-bottom: 1.75rem !important;
        margin-left: auto !important;
        transform: none !important;
    }
    #imageCompressionModel.modal .modal-content,
    #imageCompressionModel.modal.show .modal-content,
    #imageCompressionModel.modal.fade .modal-content {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        margin: 0 !important;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 12px 40px rgba(17, 24, 39, 0.18);
        overflow: hidden;
    }
    #imageCompressionModel .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        border-bottom: 1px solid #E1E2E9;
    }
    #imageCompressionModel .modal-title {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        line-height: 1.3;
        color: #2f3036;
    }
    #imageCompressionModel .modal-header .close {
        margin: 0;
        padding: 0;
        font-size: 24px;
        line-height: 1;
        color: #6C7D91;
        opacity: 1;
    }
    #imageCompressionModel .modal-body {
        padding: 0 !important;
    }
    #imageCompressionModel .image-compression-body {
        padding: 20px 24px;
    }
    #imageCompressionModel .image-compression-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0 0 12px;
        padding: 14px 16px;
        border: 1px solid #E1E2E9;
        border-radius: 8px;
        background: #fff;
        cursor: pointer;
    }
    #imageCompressionModel .image-compression-option:last-child {
        margin-bottom: 0;
    }
    #imageCompressionModel .image-compression-option input {
        position: absolute;
        width: 1px;
        height: 1px;
        margin: 0;
        padding: 0;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        border: 0;
    }
    #imageCompressionModel .image-compression-radio {
        position: relative;
        flex: 0 0 18px;
        width: 18px;
        height: 18px;
        margin-top: 2px;
        border: 2px solid #C5CAD3;
        border-radius: 50%;
        background: #fff;
        box-sizing: border-box;
    }
    #imageCompressionModel .image-compression-option input:checked ~ .image-compression-radio {
        border-color: #5570F1;
    }
    #imageCompressionModel .image-compression-option input:checked ~ .image-compression-radio:after {
        content: "";
        position: absolute;
        top: 3px;
        left: 3px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #5570F1;
    }
    #imageCompressionModel .image-compression-option:has(input:checked) {
        border-color: #5570F1;
        background: #F4F6FF;
    }
    #imageCompressionModel .image-compression-copy {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }
    #imageCompressionModel .image-compression-title {
        color: #2f3036;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
    }
    #imageCompressionModel .image-compression-hint {
        color: #6C7D91;
        font-size: 13px;
        font-weight: 400;
        line-height: 1.45;
    }
    #imageCompressionModel .image-compression-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding: 16px 24px;
        border-top: 1px solid #E1E2E9;
        background: #fff;
    }
    #imageCompressionModel .image-compression-actions .btn {
        float: none !important;
        width: auto !important;
        min-width: 96px;
        height: 40px;
        margin: 0 !important;
        padding: 0 18px !important;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        line-height: 38px;
    }
    #imageCompressionModel .image-compression-actions .btn-secondary {
        background: #fff !important;
        color: #3f4254 !important;
        border: 1px solid #E1E2E9 !important;
    }
    #imageCompressionModel .image-compression-actions .btn-success {
        background: #5570F1 !important;
        color: #fff !important;
        border: 1px solid #5570F1 !important;
    }
    #licenseKeyViewModal.modal .modal-dialog,
    #licenseKeyViewModal.modal.show .modal-dialog,
    #licenseKeyViewModal.modal.fade .modal-dialog {
        width: 480px !important;
        min-width: 480px !important;
        max-width: 480px !important;
        display: block !important;
        float: none !important;
        position: relative !important;
        left: auto !important;
        right: auto !important;
        margin-top: 7% !important;
        margin-right: auto !important;
        margin-bottom: 1.75rem !important;
        margin-left: auto !important;
        transform: none !important;
    }
    #licenseKeyViewModal.modal .modal-dialog::before {
        display: none !important;
        content: none !important;
        height: 0 !important;
    }
    #licenseKeyViewModal.modal .modal-content,
    #licenseKeyViewModal.modal.show .modal-content,
    #licenseKeyViewModal.modal.fade .modal-content {
        width: 480px !important;
        min-width: 480px !important;
        max-width: 480px !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
</style>
<script type="text/javascript">
    function placeModuleModalOnBody(modal) {
        if (modal && modal.parentNode !== document.body) {
            document.body.appendChild(modal);
        }
    }
    $('.modal').each(function () {
        placeModuleModalOnBody(this);
    });
    $(document).on('show.bs.modal', '.modal', function () {
        placeModuleModalOnBody(this);
    });
</script>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    document.querySelectorAll('.modal').forEach(function (modal) {
        if (modal.parentNode !== document.body) {
            document.body.appendChild(modal);
        }
    });

    function copyLicenseKeyToClipboard(licenseKey) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(licenseKey);
        }
        return new Promise(function(resolve, reject) {
            var helper = document.createElement('textarea');
            helper.value = licenseKey;
            helper.setAttribute('readonly', 'readonly');
            helper.style.position = 'fixed';
            helper.style.left = '-9999px';
            document.body.appendChild(helper);
            helper.select();
            var copied = document.execCommand('copy');
            document.body.removeChild(helper);
            if (copied) {
                resolve();
                return;
            }
            reject();
        });
    }

    function markLicenseKeyCopied(button) {
        button.addClass('is-copied').attr('title', 'Copied');
        window.setTimeout(function() {
            button.removeClass('is-copied').attr('title', 'Copy license key');
        }, 1500);
    }

    $('#licenseKeyCopyBtn').on('click', function() {
        var button = $(this);
        var licenseKey = $.trim($('#licenseKeyFullText').text());
        if (licenseKey === '') {
            return;
        }
        copyLicenseKeyToClipboard(licenseKey).then(function() {
            markLicenseKeyCopied(button);
        }).catch(function() {
            button.attr('title', 'Copy failed');
        });
    });

    $('#licenseKeyViewModal').on('hidden.bs.modal', function() {
        $('#licenseKeyCopyBtn').removeClass('is-copied').attr('title', 'Copy license key');
    });

    // @Nilesh@09072024##Linked rejection form model 
    $(".module_controls").on("click", ".linkExternalFrom", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/rejectionFormLink',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".rejectionFormDiv").html(response);
                    $('#externalformLinked').modal('toggle');
                }
            });
        }
    });

    // $(document).ready(function() {
    //     $('.DynamicSelect').select2({});
    // });
    // module setting module open
    $(".module_controls").on("click", ".form_via_form_dashboard_setting", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/formDashboardSetting',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".modulesetting_div").html(response);
                    $('#modulesettingmodel').modal('toggle');
                }
            });
        }
    });

    /*module user model view */
    $(".module_controls").on("click", ".moduleusersshow", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/moduleUserModel',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".moduleuser_div").html(response);
                    $('#userassignmodel').modal('toggle');
                }
            });
        }
    });

    // iot dashboard config 
    $(".module_controls").on("click", ".dashboard_config", function() {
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
    // thing connect report config 
    $(".module_controls").on("click", ".things_report", function() {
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
    //offline machine alert model show/hide
    $(".module_controls").on("click", ".offline_machine_alert", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/machineOfflineDataShow',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".offline-div").html(response);
                    $('#machineOfflineModel').modal('toggle');
                }
            });
        }
    });
    /*consumtion report setting */
    $(".module_controls").on("click", ".consumption_btn", function() {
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

    /*consumtion report setting */
    $(".module_controls").on("click", ".iotdashboardstylebtn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/iotModuleDsahboardStyle',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".iotdashboardstyle_div").html(response);
                    $('#iotdashboardstyle').modal('toggle');
                }
            });
        }
    });

    /*consumtion report setting */
    $(".module_controls").on("click", ".formviaformdashboardstylebtn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/formviaformModuleDsahboardStyle',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".formviaformdashbaordstyle_div").html(response);
                    $('#formviaformdashbaordstylemodel').modal('toggle');
                }
            });
        }
    });

    /*form report model show */
    $(".module_controls").on("click", ".form_reports", function() {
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
                    //@mitesh@05082025
                    // $(".fvf-report-div select").select2({
                    //     placeholder: "Select Report",
                    //     allowClear: true,
                    //     width: '100%',
                    //     dropdownParent: $('#fvf_report-model')
                    // });
                    var reportModal = document.getElementById('fvf_report-model');
                    if (reportModal && reportModal.parentNode !== document.body) {
                        document.body.appendChild(reportModal);
                    }
                    $('#fvf_report-model').modal('toggle');
                    $('.user_ids').select2({
                        placeholder: "Select Users",
                        width: '100%', // Forces it to take the full cell width
                        dropdownParent: $('#fvf_report-model') // Fixes the z-index/visibility issue
                    });
                }
            });
        }
    });

    // material model report config model show 
    $(".module_controls").on("click", ".material_report", function() {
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
    // module locaiton config model 
    $(".module_controls").on("click", ".modulelocationbtn", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/moduleLocationModel',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".modulelocation_div").html(response);
                    $('#modulelocationModel').modal('toggle');
                }
            });
        }
    });

    // module status update 
    function moduleassign_status_change(thisStatus) {
        var $this = $(thisStatus);
        var assign_status;
        if ($this.is(":checked")) {
            assign_status = 'Enable';
        } else {
            assign_status = 'Disable';
        }
        var module_id = $(thisStatus).attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        // @maulik@14112024 ## add confirmation popup
        showDtConfirmSwal('Status', 'Do you really want to change module status?', 'Yes').then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/module/ModuleController/moduleStatusChange',
                    data: {
                        status: assign_status,
                        module_id: module_id,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        showDtResultSwal('Status', 'Success!', 'Module status has been updated.').then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !$this.is(":checked"));
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the push notification status.',
                            'error'
                        );
                    }
                });
            } else {
                $this.prop("checked", !$this.is(":checked"));
            }
        });
    }

    // module datashboard status 
    function moduledashboard_status_change(thisStatus) {
        var module_id = $(thisStatus).attr("rel");
        var $this = $(thisStatus);
        var dashboard_status;
        if ($this.is(":checked")) {
            dashboard_status = 'Enable';
        } else {
            dashboard_status = 'Disable';
        }
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        // @maulik@14112024 ## add confirmation popup
        showDtConfirmSwal('Dashboard', 'Do you really want to change module dashboard status?', 'Yes').then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/module/ModuleController/moduleDashboardStatusChange',
                    data: {
                        status: dashboard_status,
                        module_id: module_id,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        showDtResultSwal('Dashboard', 'Success!', 'module dashboard status has been updated.').then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !$this.is(":checked"));
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the push notification status.',
                            'error'
                        );
                    }
                });
            } else {
                $this.prop("checked", !$this.is(":checked"));
            }
        })
    }

    // notification switch
    function notification_switch(thisStatus) {
        var $this = $(thisStatus);
        var status;
        if ($this.is(":checked")) {
            status = 'Enable';
        } else {
            status = 'Disable';
        }
        var module_id = $(thisStatus).attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        // @maulik@14112024 ## add confirmation popup
        showDtConfirmSwal('Email', 'Do you really want to change the email notification status?', 'Yes').then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/module/ModuleController/moduleNotificationStatus',
                    data: {
                        status: status,
                        module_id: module_id,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        showDtResultSwal('Email', 'Success!', 'Email notification status has been updated.').then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !$this.is(":checked"));
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the push notification status.',
                            'error'
                        );
                    }
                });
            } else {
                $this.prop("checked", !$this.is(":checked"));
            }
        });
    }

    // calender tab 
    $(".module_controls").on("click", ".calender_tab", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/moduleSettingsModel',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".modulesettings_div").html(response);
                    $('#moduleCalenderModel').modal('toggle');
                }
            });
        }
    });

    $(window).on('load', function() {
        var loader = $('#loading_ajax');
        loader.hide();
    });

    //@kiran@10102025 - 396353 - License expiring message flashing on Module and correction of date format for Project Detail
    function expiring_soon_change(thisStatus) {
        var $this = $(thisStatus);
        var status;
        if ($this.is(":checked")) {
            status = 'Enable';
        } else {
            status = 'Disable';
        }
        var module_id = $(thisStatus).attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        showDtConfirmSwal('Expiring', 'Do you really want to change the expiring soon status?', 'Yes').then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/module/ModuleController/moduleExpiringSoonStatus',
                    data: {
                        status: status,
                        module_id: module_id,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        showDtResultSwal('Expiring', 'Success!', 'Expiring soon status has been updated.').then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !$this.is(":checked"));
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the push notification status.',
                            'error'
                        );
                    }
                });
            } else {
                $this.prop("checked", !$this.is(":checked"));
            }
        });
    }
    //end@kiran

    //@kiran@27112025#showExpireOnModuleclick
    function module_show_expire_alert_switch(thisStatus){
        var $this = $(thisStatus);
        var status;
        if ($this.is(":checked")) {
            status = 'Enable';
        } else {
            status = 'Disable';
        }
        var module_id = $(thisStatus).attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        showDtConfirmSwal('Alert', 'Do you really want to change the show expire alert on click status?', 'Yes').then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/module/ModuleController/moduleShowExpireyAlertOnClickStatus',
                    data: {
                        status: status,
                        module_id: module_id,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        showDtResultSwal('Alert', 'Success!', 'Show module expire alert on click status has been updated.').then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !$this.is(":checked"));
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the push notification status.',
                            'error'
                        );
                    }
                });
            } else {
                $this.prop("checked", !$this.is(":checked"));
            }
        });
    }
    //end@kiran

    /*module user model view */
    $(".module_controls").on("click", ".moduleuMachineMap", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/moduleMachineModel',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".moduleMachine_div").html(response);
                    $('#moduleuMachineMap').modal('toggle');
                }
            });
        }
    });

    $(".module_controls").on("click", ".image_compression_setting", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/imageCompressionModel',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".imageCompression_div").html(response);
                    $('#imageCompressionModel').modal('toggle');
                }
            });
        }
    });

     /*module user model view */
    $(".module_controls").on("click", ".module_status_type", function() {
        var module_id = $(this).attr("rel");
        if (module_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/module/ModuleController/moduleStatusTypeModel',
                data: {
                    module_id: module_id
                },
                success: function(response) {
                    $(".moduleStatusType_div").html(response);
                    $('#modulestatustypeModel').modal('toggle');
                }
            });
        }
    });

    //@Nilesh@05112026##-Delete confirm on this page uses the Digital Twin popup
    //@mitesh@04112026 - POST the CSRF form once; native submit skips this handler
    $(document).on('submit', '#moduleControlDeleteForm', function (event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        var form = this;
        showDtConfirmSwal('Delete', "You won't be able to revert this action!", 'Yes, delete it!').then(function(result) {
            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }
        });
    });

</script>