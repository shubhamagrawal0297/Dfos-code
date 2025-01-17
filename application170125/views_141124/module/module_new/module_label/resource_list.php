<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];
$this->load->view("layout/header");
$this->load->view("dashboard/dashboardmodule.css");
$company_id = $this->session->userdata('company_data')['company_id'];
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

    .m-form .m-form__group {
        padding-top: 5px !important;
        padding-bottom: 5px !important;
    }
</style>


<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<link href="<?= site_url(); ?>assets/vendors/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
<div class="m-content" style="padding: 15px 15px;">
    <?php $this->load->view("layout/flash_messages"); ?>
    <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-secondary mb-2 ml-0">Back</a>
    <div class="row">
        <div class="tabDiv mt-0">
            <div class="filter_data">
                <div class="tabs tabs-style-bar">
                    <div class="text-left wec-text">
                        <strong><?= (!empty($moduleData) ? $moduleData->module_name : ''); ?></strong>
                    </div>
                    <div class="content-wrap">
                        <div class="col-md-12 row" style="margin-top: 2%;">
                            <?php
                            $color_array = array("#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73");
                            $random_keys = array_rand($color_array, 1);
                            foreach ($resource_list as $key => $value) {
                                $checkResourceMap = $this->ModuleModel->checkModuleMap($module_id, $value->location_id);
                                if (!empty($checkResourceMap) && $checkResourceMap != false) {
                                    $url = site_url() . "admin/module/dashboard/label/resource/wise/edit?module_id=" . $module_id . "&resource_id=" . $value->location_id;
                                    $image_url = site_url('assets/image_used/module_icons/meeting-room-1.png');

                            ?>
                                    <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
                                        <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                                            <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $url; ?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $color_array[$key]; ?>">

                                                <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                                                    <div>
                                                        <img src="<?= $image_url; ?>" style="width: 50px;">
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select" style="height: 4.5em;font-size: 14px;margin-top: 10px; "><?= $value->location_name; ?>
                                        </div>
                                    </div>
                            <?php }
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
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

<script src="<?= site_url(); ?>assets/vendors/custom/fullcalendar/fullcalendar.bundle.js" type="text/javascript"></script>