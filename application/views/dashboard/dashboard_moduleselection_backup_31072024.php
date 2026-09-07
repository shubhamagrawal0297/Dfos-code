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
        z-index: 1050;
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

    .info-icon:hover {
        cursor: pointer;
    }

    /* Maulik#28-03-2024 */
    .status_label {
        width: 90px;
        height: 90px;
        overflow: hidden;
        position: absolute;
        bottom: 0;
        right: 0;
    }

    .status_label span {
        position: absolute;
        display: block;
        width: 135px;
        padding: 5px 0;
        color: #fff;
        font: 700 12px / 1 sans-serif;
        text-shadow: 0 1px 1px rgba(0, 0, 0, .2);
        text-transform: capitalize;
        text-align: center;
    }

    .ribbon-bottom-right {
        top: -8px;
    }


    .ribbon-bottom-right span {
        left: 4px;
        transform: rotate(-45deg);
        top: 42px;
        height: 50px;
    }

    .red-background {
        /* background-color: hsl(0deg 100% 50%) !important; */
        background-color: #FF0000;
    }

    .orange-background {
        /* background-color: hsl(25.18deg 100% 50%) !important; */
        background-color: #f2890a;
    }

    /* .modal-content {
        width: 100% !important;
        position: absolute;
    } */

    .modal-div {
        background-color: #fefefe;
        margin: 25% auto;
        padding: 15px;
        border: 1px solid #888;
        width: 100%;
        margin-left: 0%;
        position: relative;
        display: flex;
        flex-direction: column;
        pointer-events: auto;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.2);
        border-radius: 0.3rem;
        outline: 0;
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

    /* end */
    /* #showLoader@Maulik@09072024 - show loader in module screen */
    #loading_ajax{
        display: block;
    }
    /* end@maulik */
</style>


<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<link href="<?= site_url(); ?>assets/vendors/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />

<div class="m-content" style="padding: 15px 15px;">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="row">
        <div class="tabDiv mt-0">
            <div class="filter_data">
                <?php if (!empty($moduletype_list)) : ?>
                    <?php foreach ($moduletype_list as $mkey => $mrow) : ?>
                        <div class="tabs tabs-style-bar" id="unique_ids_<?= $mkey; ?>">
                            <div class="text-left wec-text">
                                <strong><?= $mrow->display_module_name; ?></strong>
                            </div>
                            <div class="content-wrap">
                                <div class="col-md-12 row" style="margin-top: 2%;">
                                    <?php
                                    $random_keys = array_rand($color_array, 1);
                                    $array_arg['module_type'] = $mrow->module_name;
                                    $module_list = $this->ModuleModel->getAssignedModule($array_arg);

                                    if (!empty($module_list) && $module_list != false) {
                                        foreach ($module_list as $key => $value) {
                                            $url = site_url() . "admin/module/dashboard/selection?module_id=" . $value->module_id;
                                            $image_url = $value->module_image;
                                            $module_document = $value->module_document;
                                            // #Maulik-28-03-2024 module status label
                                            $expiryStatus = $this->ModuleModel->checkModuleExpiry($value->expiry_date);
                                            // end

                                            // #Maulik-09-04-2024 pending task count
                                            if ($user_role == 5){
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
                                                    <?php if ($value->module_type == 'link') {
                                                        $bgColor = $expiryStatus['status_label'] === 'Deactivated' ? '#809AB3' : $color_array[$key % 78];
                                                    ?>
                                                        <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $value->url; ?>" target="_blank" rel="noopener noreferrer" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $bgColor; ?>; position:relative;"> -->
                                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" href="<?= $value->url; ?>" target="_blank" rel="noopener noreferrer" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?php if($value->module_bgcolor!=''){ echo $value->module_bgcolor;} else { echo $bgColor; } ?>; position:relative;">
                                                            <!-- RIBBON -->
                                                            <?php if ($value->module_tagline) : ?>
                                                                <div class="ribbon ribbon-top-right"><span><?= $value->module_tagline; ?></span></div>
                                                            <?php endif; ?>

                                                            <!-- Maulik#28-03-2024 -->
                                                            <!-- module status label -->
                                                            <?php if ($expiryStatus['status_label']) : ?>
                                                                <div class="status_label ribbon-bottom-right">
                                                                    <span class="<?= $expiryStatus['status_label'] === 'Deactivated' ? 'red-background' : ($expiryStatus['status_label'] === 'Expired' ? 'red-background' : 'orange-background'); ?>">
                                                                        <?= $expiryStatus['status_label']; ?>
                                                                    </span>
                                                                </div>
                                                            <?php endif; ?>
                                                            <!-- end -->
                                                            <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                                                                <div>
                                                                    <!-- <i class="icon fa fa-home" style="font-size: 48px;"></i> -->
                                                                    <img src="<?= $image_url; ?>" style="width: 50px;">
                                                                </div>
                                                            </div>
                                                        </a>
                                                    <?php } else if ($value->module_type == 'form_via_form') {
                                                        $bgColor = $expiryStatus['status_label'] === 'Deactivated' ? '#809AB3' : $color_array[$key % 78];
                                                    ?>
                                                        <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" onclick="return showExpiryPopup('<?= $expiryStatus['is_module_expire'] ?>','<?= $expiryStatus['module_expire_msg'] ?>')" href="<?= $url; ?>" style="width: 82px;height: 82px;font-size: 48px;border-radius: 12px;background-color: <?= $bgColor; ?>; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7); position:relative;"> -->
                                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" onclick="return showExpiryPopup('<?= $expiryStatus['is_module_expire'] ?>','<?= $expiryStatus['module_expire_msg'] ?>')" href="<?= $url; ?>" style="width: 82px;height: 82px;font-size: 48px;border-radius: 12px;background-color: <?php if($value->module_bgcolor!=''){ echo $value->module_bgcolor;} else { echo $bgColor; } ?>; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7); position:relative;">
                                                        
                                                            <!--  box-shadow: 1.3px 0 1.3px 0.3px <?= $color_array[$key]; ?>, inset -30px 0 50px 10px <?= $color_array[$key]; ?>,inset -100px 0 100px 10px #ffffff80; -->
                                                            <!-- RIBBON -->
                                                            <?php if ($value->module_tagline) : ?>
                                                                <div class="ribbon ribbon-top-right"><span style="text-shadow: 2px 2px 5px red;"><?= $value->module_tagline; ?></span></div>
                                                            <?php endif; ?>

                                                            <!-- Maulik#28-03-2024 -->
                                                            <!-- module status label -->
                                                            <?php if ($expiryStatus['status_label']) : ?>
                                                                <div class="status_label ribbon-bottom-right">
                                                                    <span class="<?= $expiryStatus['status_label'] === 'Deactivated' ? 'red-background' : ($expiryStatus['status_label'] === 'Expired' ? 'red-background' : 'orange-background'); ?>">
                                                                        <?= $expiryStatus['status_label']; ?>
                                                                    </span>
                                                                </div>
                                                            <?php endif; ?>
                                                            <!-- end -->
                                                            <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                                                                <div>
                                                                    <!-- <i class="icon fa fa-home" style="font-size: 48px;"></i> -->
                                                                    
                                                                    <img src="<?= $image_url; ?>" style="width: 50px;">
                                                                    <!-- <img src="<?php if($value->module_image!=''){ echo site_url() . MAIN_UPLOAD_PATH. $value->module_image;} else { echo $image_url; } ?>" style="width: 50px;"> -->
                                                                </div>
                                                            </div>
                                                        </a>
                                                    <?php } else {
                                                        $bgColor = $expiryStatus['status_label'] === 'Deactivated' ? '#809AB3' : $color_array[$key % 78];
                                                    ?>
                                                        <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $url; ?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $bgColor; ?>; position:relative;"> -->
                                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" href="<?= $url; ?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?php if($value->module_bgcolor!=''){ echo $value->module_bgcolor;} else { echo $bgColor; } ?>; position:relative;">
                                                            <!-- RIBBON -->
                                                            <?php if ($value->module_tagline) : ?>
                                                                <div class="ribbon ribbon-top-right"><span><?= $value->module_tagline; ?></span></div>
                                                            <?php endif; ?>

                                                            <!-- Maulik#28-03-2024 -->
                                                            <!-- module status label -->
                                                            <?php if ($expiryStatus['status_label']) : ?>
                                                                <div class="status_label ribbon-bottom-right">
                                                                    <span class="<?= $expiryStatus['status_label'] === 'Deactivated' ? 'red-background' : ($expiryStatus['status_label'] === 'Expired' ? 'red-background' : 'orange-background'); ?>">
                                                                        <?= $expiryStatus['status_label']; ?>
                                                                    </span>
                                                                </div>
                                                            <?php endif; ?>
                                                            <!-- end -->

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
                                            <!-- <?= ($seperate_counts > 0) ? $seperate_counts : '' ?> -->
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
                                    <!-- <?php if ($mrow->module_name == 'form_via_form' && $user_data->user_aggregator_status == '1') { ?>
                  <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
                    <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= site_url('admin/module/dashboard/aggregator'); ?>" style="width: 82px;height: 82px;font-size: 48px;border-radius: 12px;background-color: #33526F; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7)">
                        <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                          <div>
                            <img src="<?= site_url('assets/image_used/module_icons/checklist-2.png"'); ?>" style="width: 50px;">
                          </div>
                        </div>
                      </a>
                    </div>
                    <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select" style="height: 4.5em;font-size: 14px;margin-top: 10px; ">Aggregator Module</div>
                  </div>
                <?php } ?> -->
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
                                                            <!-- <div class="form-group m-form__group row"> -->
                                                            <input type="hidden" name="module_type" id="module_name" value="<?= $mrow->module_name; ?>">
                                                            <!--  <label for="example-text-input" class="form-label">
                              Module Type
                          </label>
                          <p><?= $mrow->module_name; ?></p> -->
                                                            <!--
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
                          </select> -->
                                                            <!-- </div> -->

                                                            <div class="form-group m-form__group row">
                                                                <label for="example-email-input" class="form-label">
                                                                    Module Name
                                                                </label>
                                                                <input class="form-control m-input" type="text" value="" name="module_name" required="">
                                                            </div>

                                                            <?php if ($mrow->module_name == "form_via_form") : ?>
                                                                <div class="form-group m-form__group row">
                                                                    <input type="checkbox" name="is_aggregator" style="width:17px;height:17px;" value="1">&nbsp;Is Aggregator Module
                                                                </div>
                                                            <?php endif; ?>

                                                            <!-- <div class="form-group m-form__group row">
                          <label for="example-email-input" class="form-label">
                              Dashboard URL
                          </label>
                          <input class="form-control m-input" type="text" value="" name="url">
                      </div> -->

                                                            <div class="form-group m-form__group row">
                                                                <!-- <input class="form-control m-input" type="hidden" value="" name="module_image" value="" id="moduleImage_<?= $mrow->module_name; ?>"> -->
                                                                <label for="example-text-input" class="form-label">
                                                                    Module Image
                                                                </label>
                                                                <!--@gunjan@11062024-Dynamic module images-->
                                                                <input class="form-control m-input" type="file" value="" name="module_image" required="">
                                                                <!-- <div class="dropdown">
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

                                                                                <a class="moduleImage_<?= $mrow->module_name; ?>" onclick="functionchangeImag('<?= $mrow->module_name; ?>','<?= $value; ?>');" data-rel="<?= $value; ?>">
                                                                                    <img src="<?= site_url(); ?>assets/image_used/module_icons/<?= $value; ?>" width="20" height="15">
                                                                                </a>

                                                                            <?php
                                                                            endforeach;

                                                                            ?>
                                                                        </span>
                                                                    </div>

                                                                    <img src="" class="module_image_preview" id="module_image_preview_<?= $mrow->module_name; ?>" onerror="this.style.display = 'none';" alt="" />
                                                                </div> -->
                                                            </div>

                                                        </div>
                                                        <!--@gunjan@11062024-add background color for module section -->
                                                        <div class="form-group m-form__group row">
                                                            <label class="form-label" style="margin-right:10px;">Select color</label>
                                                            <input class="" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">
                                                        </div>
                                                        <!--@end-->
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

            <!-- /tabs -->
            <!-- <div style="width:200px;margin: auto;"><hr><br><br></div> -->
            <!--<div style="width: 100%;">
        <iframe frameborder=0 width="100%" height="2000" style="overflow:hidden;" src="https://analytics.techfiles.ai/open-view/2053357000000112623/a42ae16f04b9ad740726513f08eb91e7" style="width: 100%;"></iframe>
      </div>-->

            <!--   <div class="row">
        <div class="col-xl-8">
          <div class="m-portlet m-portlet--bordered-semi m-portlet--full-height" style="background-color: #F3F6F9;border-radius: 10px;box-shadow: none;">
            <div class="m-portlet__head">
              <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                  <h3 class="m-portlet__head-text">
                    <i class="fa fa-calendar" style="font-size: 16px;"></i>&nbsp;&nbsp;My Today's Schedule
                  </h3>
                </div>
              </div>
            </div>
            <div class="m-portlet__body">
              <div class="m-widget4">
                <div class="m-portlet-fit--sides m--margin-top-10 m--margin-top-20" style="height:260px;">
                  <div class="section-data">
                    <div id="schedule_calendar"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="m-portlet m-portlet--bordered-semi m-portlet--full-height" style="background-color: #C9F8F5;border-radius: 10px;">
            <div class="m-portlet__head">
              <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                  <h3 class="m-portlet__head-text">
                    <i class="fa fa-bell-o" style="font-size: 16px;"></i>&nbsp;&nbsp;Recent Task
                  </h3>
                </div>
              </div>
            </div>
            <div class="m-portlet__body">
              <div class="m-widget4">
                <div class="m-portlet-fit--sides m--margin-top-10 m--margin-top-20" style="height:260px;">
                  <div class="section-data">
                    
                    <div class="taskList">
                      <ul>
                        <?php
                        if ($task_list) {

                            foreach ($task_list as $tkey => $tvalue) {
                                $status = 'Pending';
                                $statusBtn = 'btn-warning';

                                if ($tvalue->task_status == 2) {
                                    $status = 'Completed';
                                    $statusBtn = 'btn-success';
                                }

                        ?>
                              <li><a href="<?= site_url(); ?>admin/web/formviaform/main/auditedform/detail/<?= $tvalue->fvf_main_audit_id; ?>"><div class="taskDetail"><strong><?= $tvalue->fvf_main_form_name; ?></strong><br/><p><?= date("d M, Y, h:i A", strtotime($tvalue->created_at)); ?></p></div><div class="taskStatus <?= $statusBtn; ?>"><?= $status; ?></div></a></li>
                              
                              <?php
                            }
                        } else { ?>
                          <li><h5 class="m-portlet__head-text">No Recent Task</h5></li>
                          <?php
                        } ?>
                      </ul>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> -->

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

                    <!-- <div class="form-group m-form__group row">
                  <label for="example-email-input" class="form-label">
                      Dashboard URL
                  </label>
                  <input class="form-control m-input" type="text" value="" name="url">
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

<!-- Modal HTML -->
<!-- module expiry popup #maulik@29-03-2024  -->
<div class="modal fade" id="moduleExpiryModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-div">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Module Expiry
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="moduleExpiry_div">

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

<!-- <script src="<?= site_url(); ?>assets/demo/demo3/custom/components/calendar/basic.js" type="text/javascript"></script>
 -->
<script type="text/javascript">
    // $(document).on('click', '.modulePopup', function(){
    //   $('#myModal').show();
    // });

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

    var current_date = "<?= date('Y-m-d'); ?>";

    function scheduleCalendarView(jsondata) {
        var todayDate = moment().startOf('day');
        var YM = todayDate.format('YYYY-MM');
        var YESTERDAY = todayDate.clone().subtract(1, 'day').format('YYYY-MM-DD');
        var TODAY = todayDate.format('YYYY-MM-DD');
        var TOMORROW = todayDate.clone().add(1, 'day').format('YYYY-MM-DD');

        $('#schedule_calendar').fullCalendar({
            header: {
                left: '',
                center: '',
                right: ''
            },
            defaultView: 'agendaDay',
            editable: true,
            eventLimit: 8, // allow "more" link when too many events
            navLinks: true,
            events: CalendarEvents(jsondata),
            eventRender: function(event, element) {

                /*if (element.hasClass('fc-day-grid-event')) {
                    element.data('content', event.description);
                    element.data('placement', 'top');
                    mApp.initPopover(element);
                } else if (element.hasClass('fc-time-grid-event')) {
                    element.find('.fc-title').append('<div class="fc-description">' + event.description + '</div>'); 
                } else if (element.find('.fc-list-item-title').lenght !== 0) {
                    element.find('.fc-list-item-title').append('<div class="fc-description">' + event.description + '</div>'); 
                }

                //display description in month view
                element.find('.fc-title').append('<div class="fc-description" style="color:black;">' + event.description + '</div><div><strong>' + event.additionalText + '</strong></div>'); */

                /*if (element.hasClass('fc-day-grid-event')) {
                    element.data('content', event.title);
                    element.data('placement', 'top');
                    mApp.initPopover(element);
                } else if (element.hasClass('fc-time-grid-event')) {
                    element.find('.fc-title').append('<div class="fc-description">' + event.title + '</div>'); 
                } else if (element.find('.fc-list-item-title').lenght !== 0) {
                    element.find('.fc-list-item-title').append('<div class="fc-description">' + event.title + '</div>'); 
                }*/

                //display description in month view
                //element.find('.fc-title').append('<div class="fc-description" style="color:black;">' + event.title + '</div>');
            },
            /*viewRender: function(view, element) {
              var b = $('#schedule_calendar').fullCalendar('getDate');
              var date = b.format('L');
              //first date of selected month
            },*/
        });
    }

    jQuery(document).ready(function() {
        var schedule_data = '<?= json_encode($schedule_list); ?>';
        var jsondata = JSON.parse(schedule_data); //console.log(jsondata);
        scheduleCalendarView(jsondata);
    });

    /*function CalendarEvents(jsondata)
    {
        var todayDate = moment().startOf('day');
        var YM = todayDate.format('YYYY-MM');
        var YESTERDAY = todayDate.clone().subtract(1, 'day').format('YYYY-MM-DD');
        var TODAY = todayDate.format('YYYY-MM-DD');
        var TOMORROW = todayDate.clone().add(1, 'day').format('YYYY-MM-DD');
        var data = [];
        for (var i = 0; i < jsondata.length; i++) 
        {
            var className = "";
            var url = "";
            var rescheduleText = "";

            if(jsondata[i].schedule_audit_status == "Pending"){
                className = "m-fc-event--solid-warning";
                if(jsondata[i].schedule_date <= current_date){
                    url = "<?= site_url(); ?>admin/module/schedule/selection?schedule_id="+jsondata[i].schedule_id+"&checksheet_id="+jsondata[i].checksheet_id+"&schedule_date="+jsondata[i].schedule_date+"&module_id="+jsondata[i].module_id;
                }
            }else if(jsondata[i].schedule_audit_status == "Completed"){
                className = "m-fc-event--solid-success";
                //m-fc-event--success 
            }else if(jsondata[i].schedule_audit_status == "Scheduled Skip"){
                className = "m-fc-event--solid-reschedule";
                rescheduleText = "Rescheduled";
                //m-fc-event--success 
            }
            else if(jsondata[i].schedule_audit_status == "Rescheduled"){
                className = "m-fc-event--solid-reschedule";
                if(jsondata[i].schedule_date == current_date){
                    url = "<?= site_url(); ?>admin/module/schedule/selection?schedule_id="+jsondata[i].schedule_id+"&checksheet_id="+jsondata[i].checksheet_id+"&schedule_date="+jsondata[i].schedule_date+"&module_id="+jsondata[i].module_id;
                }
            }else{
                className = "m-fc-event--solid-danger";
            }

            if(jsondata[i].frequency == "Daily"){
                className += " border-daily";
            }else if(jsondata[i].frequency == "Weekly"){
                className += " border-weekly";
            }else if(jsondata[i].frequency == "Monthly"){
                className += " border-monthly";
            }else if(jsondata[i].frequency == "Custom"){
                className += " border-custom";
            }
            
            var object_push = {
                id:jsondata[i].schedule_id,
                title: jsondata[i].checksheet_name,
                //start: YM + '-01',
                url: url,
                start:jsondata[i].schedule_date,
                description: '',  //jsondata[i].location_name,
                className: className,
                additionalText: rescheduleText 
            };
            data.push(object_push);           
        }
        
        return data;
    }*/


    function CalendarEvents(jsondata) {
        var todayDate = moment().startOf('day');
        var YM = todayDate.format('YYYY-MM');
        var YESTERDAY = todayDate.clone().subtract(1, 'day').format('YYYY-MM-DD');
        var TODAY = todayDate.format('YYYY-MM-DD');
        var TOMORROW = todayDate.clone().add(1, 'day').format('YYYY-MM-DD');
        var data = [];
        var j = 0;
        for (var i = 0; i < jsondata.length; i++) {
            var className = "";
            var url = "";
            if (jsondata[i].schedule_audit_status == "Pending") {
                className = "m-fc-event--solid-warning";
                if (jsondata[i].schedule_date <= current_date) {
                    url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + jsondata[i].fvf_main_form_id + "?fvf_schedule_id=" + jsondata[i].fvf_schedule_id;
                }
            } else if (jsondata[i].schedule_audit_status == "Completed") {
                className = "m-fc-event--solid-success";
            } else if (jsondata[i].schedule_audit_status == "Skip") {
                className = "m-fc-event--solid-danger";
            } else {
                className = "m-fc-event--solid-warning";
            }
            if (jsondata[i].frequency == "Daily") {
                className += " border-daily";
            } else if (jsondata[i].frequency == "Weekly") {
                className += " border-weekly";
            } else if (jsondata[i].frequency == "Monthly") {
                className += " border-monthly";
            } else if (jsondata[i].frequency == "Custom") {
                className += " border-custom";
            }

            if (jsondata[i].schedule_audit_status == "Pending") {
                //if( j <= 5){
                var object_push = {
                    id: jsondata[i].fvf_schedule_id,
                    title: jsondata[i].form_name,
                    url: url,
                    start: jsondata[i].schedule_date,
                    className: className,
                    j: j
                };

                data.push(object_push);
                //}


                j++;
            }

        }
        return data;
    }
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
    function showExpiryPopup(is_expire, expire_msg) {
        if (is_expire == '1') {
            $('#moduleExpiryModel').modal('toggle');
            $('.moduleExpiry_div').html(expire_msg);
            return false; // Prevent default action
        }
        return true;
    }
    // function CheckModuleExpiryPopup(is_expire, expire_msg) {
    //     if (is_expire == '1') {
    //         alert(expire_msg);
    //         return false;
    //     }
    //     return true;
    // }
</script>
<script type="text/javascript">
    $(document).on("click", function(event) {

        console.log("ready!");

        var x = document.getElementById("dropdown-content");
        var el = document.getElementById("codedata").value;
        var id = document.getElementById("datacode");
        if (x.style.display === "none") {

            if (el == '0') {

            }
        }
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
<!-- #showLoader@Maulik@09072024 - show loader in module screen -->
<script type="text/javascript">
    $(window).on('load', function() {
        $('#loading_ajax').hide();
    });
    $(".show-loader").click(function(){
        $('#loading_ajax').show();
    });
</script>
<!-- end@maulik -->