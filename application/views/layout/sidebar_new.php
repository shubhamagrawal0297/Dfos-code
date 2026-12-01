<?php
// Retrieve session data once
$user_data = $this->session->userdata("is_user_logged_in");
$company_data = $this->session->userdata("company_data");
$selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1; // @bhavesh@15072025 - Default to old theme if not set
$selected_theme = 1;
if (is_url_in_patterns()){
	$selected_theme = 2; // @bhavesh@15072025 - If URL matches pattern, set to new theme
}

// Extract individual fields
$user_role = $user_data['USER_ROLE'];
$user_type = $user_data['user_type'];
$selected_module = isset($user_data['selected_module']) && $user_data['module_id'] ? strtolower($user_data['selected_module']) : "";
$user_id = $user_data['USER_ID'];
$module_type = $selected_module;
$module_id = $user_data['module_id'];
$module_weld_dashboard = $user_data['module_weld_dashboard'];
$company_id = $company_data['company_id'];
$super_dashboard_status = $company_data['super_dashboard_status'];

// Get view type and report list
//$view_type = $this->input->get("view_type");//commented by @mitesh@15112024 - As this variable is not in use on sidebar.php page
//$report_list = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_list", "module_id", $module_id);//commented by @mitesh@15112024 - As this variable is not in use on sidebar.php page

$query_string_status = false;
$this->db->where("deleted_at", "0000-00-00 00:00:00"); //@mitesh@01092026#HideSoftDeletedExternalReports
if (empty($module_id)) {
    $query_string_status = true;
    $this->db->where("company_id", $company_id);
    $this->db->where("module_id", 0);
    $res = $this->db->get("tbl_external_reports");
    $external_report = $res->result();
} else {
    $this->db->where("company_id", $company_id);
    $this->db->where("module_id !=", 0);
    $this->db->where("module_id", $module_id);
    $res = $this->db->get("tbl_external_reports");
    $external_report = $res->result();
}

//$iot_report = $this->Sitefunction->getIOTReportList($module_id);//commented by @mitesh@15112024 - As this variable is not in use on sidebar.php page
// $material_report = $this->Sitefunction->getIOTReportList($module_id, 'material_management');//commented by @mitesh@15112024 - As this variable is not in use on sidebar.php page
// $audit_reports = $this->SitefunctionIot->get_audit_reports($module_id, array(13, 14));//commented by @mitesh@15112024 - As this variable is not in use on sidebar.php page
// echo "<pre>";print_r($audit_reports);exit();
$is_aggregator = $user_data['is_aggregator'];

// @Nilesh@01042025##-external reports dyanmic laber fetch
$externalReportDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
    array(
        'labelKey' => 'tab_external_report',
        'company_id' => $company_id
    )
);

// @Nilesh@06102025## fetch dynamic label for data model 
if($module_id){
    $data_model_label_data = $this->Sitefunction->dynamicLabelWithDisplay(
        array(
            'labelKey' => 'data_model',
            'module_id' => $module_id
        )
    );

    $my_form_label_data = $this->Sitefunction->dynamicLabelWithDisplay(
        array(
            'labelKey' => 'my_forms',
            'module_id' => $module_id,
            'company_id' => $company_id,
        )
    );
}
// end

?>
<style type="text/css">
    .notification-badge {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-left: 6px;
        flex-shrink: 0;
        vertical-align: middle;
        align-self: center;
    }

    /* Keep TTM badge vertically centered with "Task To Me" label */
    .fvftasktome-menu > .m-menu__link {
        display: flex !important;
        align-items: center !important;
    }

    .fvftasktome-menu > .m-menu__link > .m-menu__link-text {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        line-height: 22px !important;
        display: inline-flex !important;
        align-items: center !important;
        vertical-align: middle !important;
    }

    .fvftasktome-menu > .m-menu__link > img.m-menu__link-icon-img {
        align-self: center;
    }

    .fvftasktome-menu .notification-badge {
        position: static !important;
        order: 3; /* after label text */
        margin-left: 8px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        height: 22px;
        align-self: center !important;
    }

    .fvftasktome-menu .notification-badge .fa-bell1 {
        display: none !important; /* empty icon was throwing off alignment */
    }

    .fvftasktome-menu .badge1 {
        position: static !important;
        top: auto !important;
        right: auto !important;
        margin: 0 !important;
    }

    .badge1 {
        background-color: #9b2929;
        color: #f8f8f8;
        border: 1.5px solid #00047ca6;
        border-radius: 999px;
        padding: 0 6px;
        position: absolute;
        top: 7% !important;
        right: 160%;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        min-width: 22px;
        width: auto !important;
        height: 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
        white-space: nowrap;
        letter-spacing: 0.01em;
    }

    /* Loader inside TTM badge — same colors as number (#f8f8f8) and badge (#9b2929) */
    .notification-count .badge1 .loader {
        width: 10px;
        height: 10px;
        margin: 0 !important;
        border: 2px solid rgba(155, 41, 41, 0.35);
        border-top-color: #f8f8f8;
        border-radius: 50%;
        display: inline-block;
        vertical-align: middle;
        animation: spin 0.8s linear infinite;
    }

    .badge2 {
        background-color: red;
        color: white;
        border-radius: 50%;
        padding: 0px 5px;
        position: absolute;
        top: -17px;
        /*	    right: 27%;*/
        font-size: 110%;
        font-weight: 600;
    }

    @media (min-width: 993px) {
        .m-aside-menu.m-aside-menu--dropdown .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover>.m-menu__submenu {
            width: 260px !important;
        }

        .m-aside-left--minimize .m-aside-menu .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover>.m-menu__submenu.m-menu__submenu--up,
        .m-aside-menu.m-aside-menu--dropdown .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover>.m-menu__submenu.m-menu__submenu--up {
            top: 0 !important;
            bottom: -10px;
        }

        /* @kiran@18042025 */
        .process-cls-reports{
            width: 530px !important;
            display: inline-block !important;
            position: absolute;
            bottom: 10px;
            min-height: 180px !important;
            height: 180px !important;
        }
        /* end@kiran */
    }

    .fvfreport_subm {
        width: 50%;
        float: left !important;
    }

    .m-menu__subnav {
        width: 600px;
        min-height: 190px;
        height: 190px;
        overflow-y: auto;
        display: inline-block;
    }
    /* System Reports flyout follows its items instead of a fixed empty panel */
    .system-reports-flyout > .m-menu__subnav {
        width: max-content !important;
        max-width: 530px;
        height: auto !important;
        min-height: 0 !important;
        max-height: calc(100vh - 140px);
        display: flex !important;
        flex-wrap: wrap;
        align-content: flex-start;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        box-sizing: border-box;
    }
    .system-reports-flyout .fvfreport_subm {
        width: 250px !important;
        max-width: 100%;
        float: none !important;
        flex: 0 0 250px;
        box-sizing: border-box;
    }
    .system-reports-flyout > .polygonImg {
        top: 30px;
        margin-top: 0;
        transform: translateY(-50%);
    }
    @media (min-width: 993px) {
        .m-aside-menu.m-aside-menu--dropdown .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover > .m-menu__submenu.system-reports-flyout,
        .m-aside-menu.m-aside-menu--dropdown .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--open > .m-menu__submenu.system-reports-flyout {
            width: auto !important;
            height: auto !important;
            top: 0 !important;
            bottom: auto;
        }
    }
    <?php //if ((isset($design_option) && $design_option) || $selected_theme == 2) : ?>
    .polygonImg { position: absolute; margin-top: 20px;}
    @media (max-width: 992px) {
        .polygonImg {
            display: none !important;
        }
    }
    .setting-menu .fvfreport_subm {
        border: 1px solid #E2E6EB;
        padding: 10px !important;
        border-left: none;
    }
    .setting-menu .fvfreport_subm span.m-menu__link-text {
        padding-left: 12px !important;
        color: #53545C !important;
        font-size: 15px !important;
    }
    .setting-menu .fvfreport_subm a{ padding: 0px !important; }
    .setting-menu .fvfreport_subm img{ width: 24px;;}
    .setting-menu .fvfreport_subm:nth-child(2n + 1) {
        border-right: none;
        padding-left: 10px !important;
    }
    /* Settings flyout: scroll the option list only when it cannot fit in the viewport */
    .setting-menu.setting-menu--scroll > .m-menu__subnav {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        box-sizing: border-box;
    }
    <?php //endif; ?>
</style>
<div id="m_ver_menu" class="m-aside-menu  m-aside-menu--skin-dark m-aside-menu--submenu-skin-dark m-aside-menu--dropdown " data-menu-vertical="true" data-menu-dropdown="true" data-menu-scrollable="true" data-menu-dropdown-timeout="500">
    <ul class="m-menu__nav  m-menu__nav--dropdown-submenu-arrow ">

        <?php if (!$selected_module) : ?>
            <?php
            $dynamicLabelsData = $this->Sitefunction->multipleDynamicLabelWithDisplay( #used for !$selected_module
                array(
                    'labelKey' => ['digital_twin', 'setup_infra', 'settings'],
                    'company_id' => $company_id
                )
            );
            //@mitesh@24082026#hideFromSidebar
            $hideSetupInfraSidebar = $this->UserPersona->isSidebarItemHidden('setup_infra', 'setup_infra_hide_from_sidebar');
            $hideDigitalTwinSidebar = $this->UserPersona->isSidebarItemHidden('man_digital_twin', 'man_digital_twin_hide_from_sidebar');
            $hideSettingsSidebar = $this->UserPersona->isSidebarItemHidden('settings', 'settings_hide_from_sidebar');
            ?>
            <?php if (in_array($user_role, array(2,3,4,5,6,7,8))) : ?>
                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" style="display: flex; align-items: center;">
                    <a href="<?= site_url(); ?>admin/dashboard<?= (isset($user_data['selected_theme']) && $user_data['selected_theme'] == 2) ? '/new' : ''?>" class="m-menu__link" style="display: flex; align-items: center; width: 100%;">
                        <span style="display: flex; align-items: center; justify-content: center; min-width: 40px;">
                            <i class="m-menu__link-icon la la-home" style="font-size: 22px;"></i>
                        </span>
                        <span class="m-menu__link-text" style="flex: 1; text-align: center;">
                            dFOS
                        </span>
                    </a>
                </li> -->
                <!-- @kiran@12082025#sidebardesign -->
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/dashboard<?= (isset($user_data['selected_theme']) && $user_data['selected_theme'] == 2) ? '/new' : ''?>?clear=1" class="m-menu__link">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/home.svg" alt="Home" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Df-OS
                        </span>
                    </a>
                </li>
                <!-- end@kiran -->
            <?php endif; ?>
            <?php if (in_array($user_role, array(5, 7)) && !$hideSetupInfraSidebar) : ?>
                <!-- @Maulik@24122024 - ## change setup infra icon -->
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/infra/view/new" class="m-menu__link">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/setup-infra.svg" alt="<?= isset($dynamicLabelsData['setup_infra']) ? $dynamicLabelsData['setup_infra'] : 'Setup Infra' ?>" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            <?= isset($dynamicLabelsData['setup_infra']) ? $dynamicLabelsData['setup_infra'] : 'Setup Infra' ?>
                        </span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if (in_array($user_role, array(2, 5, 7))) : ?>
                <?php if (!$hideDigitalTwinSidebar) : ?>
                <li class="m-menu__item dashboardMenu js-digital-twin-menu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/digital-twin-new/users" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/digital-twin.svg" alt="<?= isset($dynamicLabelsData['digital_twin']) ? $dynamicLabelsData['digital_twin'] : 'Digital Twin' ?>" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            <?= isset($dynamicLabelsData['digital_twin']) ? $dynamicLabelsData['digital_twin'] : 'Digital Twin' ?>
                        </span>
                    </a>
                </li>
                <?php endif; ?>
                <?php if (in_array($user_role, array(2)) && !$hideSetupInfraSidebar) : ?>
                    <!-- @Maulik@21082024 - setup infra new ui changes -->
                    <!-- @Maulik@24122024 - ## change setup infra icon -->
                    <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                        <a href="<?= site_url(); ?>admin/infra/view/new" class="m-menu__link">
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/setup-infra.svg" alt="<?= isset($dynamicLabelsData['setup_infra']) ? $dynamicLabelsData['setup_infra'] : 'Setup Infra' ?>" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">
                                <?= isset($dynamicLabelsData['setup_infra']) ? $dynamicLabelsData['setup_infra'] : 'Setup Infra' ?>
                            </span>
                        </a>
                    </li>
                    <!-- end@Maulik -->
                <?php endif; ?>
                <?php
                //@mitesh@02092026#UserTaskActivityTransfer
                //@mitesh@25112026#TaskTransferItAdminAccess - Company Admin always; IT Admin only with Digital Twin special access
                $can_access_task_transfer_menu = ((int) $user_role === 2 && !$hideSetupInfraSidebar)
                    || ((int) $user_role === 7 && $this->UrlAccessModel->hasTaskTransferAccess());
                ?>
                <?php if ($can_access_task_transfer_menu) : ?>
                    <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                        <a href="<?= site_url(); ?>admin/formviaform/task-transfer" class="m-menu__link">
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/user-persona.svg?v=3" alt="Task Transfer" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">Task Transfer</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (!$hideSettingsSidebar) : ?>
                <li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1 js-settings-flyout" aria-haspopup="true" data-menu-submenu-toggle="hover">
                    <a href="#" class="m-menu__link m-menu__toggle">
                        <span class="m-menu__item-here"></span>
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/settings.svg" alt="<?= isset($dynamicLabelsData['settings']) ? $dynamicLabelsData['settings'] : 'Settings' ?>" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            <!-- Settings -->
                            <?= isset($dynamicLabelsData['settings']) ? $dynamicLabelsData['settings'] : 'Settings' ?>
                        </span>
                        <i class="m-menu__ver-arrow la la-angle-right"></i>
                    </a>
                    <?php //if ((isset($design_option) && $design_option) || $selected_theme == 2) : ?>
                    <div class="m-menu__submenu m-menu__submenu--up setting-menu">
                        <!-- <span class="m-menu__arrow"></span> -->
                        <img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
                        <ul class="m-menu__subnav" style="width: 530px;display: table; margin-left: 30px; padding:0 10px">
                            <li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
                                <span class="m-menu__link">`
                                    <span class="m-menu__item-here"></span>
                                    <span class="m-menu__link-text">
                                        Setting
                                    </span>
                                </span>
                            </li>
                            <?php if (in_array($user_role, array(2, 7))) : ?>
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/module/list/new" class="m-menu__link ">
                                        <!-- <i class="m-menu__link-bullet m-menu__link-bullet--dot"> -->
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/cpu.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Module Setting
                                        </span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <!-- @maulik-18072024 - add settings icon to IT admin also -->
                            <?php if (in_array($user_role, array(2, 5, 7))) : ?>
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/reason/master" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/chart.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Master
                                        </span>
                                    </a>
                                </li>

                                <!-- @maulik@15102024 - ## commented and move to header.php file -->
                                <!-- @udit@29012025 - ## Raise Ticket remove from header -->

                                <!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/raise/ticket" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Raise Ticket
                                        </span>
                                    </a>
                                </li> -->
                            <?php endif; ?>
                            <?php if (in_array($user_role, array(2, 7))) : ?>
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/iot_data_upload_list" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/story.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            IOT Sample Data
                                        </span>
                                    </a>
                                </li>
                                
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/global/question/tag/list" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/archive-minus.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Question tags
                                        </span>
                                    </a>
                                </li>

                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/dynamiclabel/new" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/triangle.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Dynamic Labels <!-- @maulik@02092024 rename labels -->
                                        </span>
                                    </a>
                                </li>

                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/module/url'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/monitor.svg" />    
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">Link Dashboard & Reports</span>
                                    </a>
                                </li>

                                <!-- @maulik@11092024 - ##botapinewmenu -->
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/bot-api/add'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/status.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">BOT Configuration</span>
                                    </a>
                                </li>
                                <!-- end@maulik -->

                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/raise/ticket'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/tag.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">Raise Tickets</span>
                                    </a>
                                </li>

                                <!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/dynamiclabelnew" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Dynamic Module Labels @maulik@02092024 rename labels
                                        </span>
                                    </a>
                                </li> -->
                                <!-- @maulik@11122024 ## removed support from list -->
                                <!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/service/tickets" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o
									"><span></span></i>
                                        <span class="m-menu__link-text">Support</span>
                                    </a>
                                </li> -->
                            <?php endif; ?>
                            <?php 
                            $can_access_manage_supervisor_jobs = false;
                            $can_access_bulk_assignment = false;
                            if($_SERVER['HTTP_HOST'] == 'devn.dfos.co' || $_SERVER['HTTP_HOST'] == 'qa.dfos.co'){
                                $userRole = array(2,7);
                            } else{
                                $userRole = array(2,7);
                            }?>
                            <?php if (in_array($user_role, $userRole)) : 
                               
                               $can_access_data_api = true;
                               $can_access_external_bot_api = true;
                               $can_access_highlights = false;
                               $can_access_dfos_chat_ai = false;
                               $can_access_manage_supervisor_jobs = false;
                               $can_access_bulk_assignment = false;

                               if($user_role == 7)
                               {
                                    $can_access_data_api = false;
                                    $can_access_external_bot_api = false;

                                    $specialAccessData = $this->db->query("SELECT special_access FROM users WHERE user_id = ".$user_id)->row();
                                    if($specialAccessData && isset($specialAccessData->special_access) && $specialAccessData->special_access)
                                    {
                                        $specialAccessData = json_decode($specialAccessData->special_access);
                                        if(isset($specialAccessData->can_access_data_api) && $specialAccessData->can_access_data_api == 1)
                                        {
                                            $can_access_data_api = true;
                                        }
                                        if(isset($specialAccessData->can_access_external_bot_api) && $specialAccessData->can_access_external_bot_api == 1)
                                        {
                                            $can_access_external_bot_api = true;
                                        }
                                        if(isset($specialAccessData->can_access_dfos_chat_ai) && $specialAccessData->can_access_dfos_chat_ai == 1)
                                        {
                                            $can_access_dfos_chat_ai = true;
                                        }
                                        if(isset($specialAccessData->can_access_manage_supervisor_jobs) && $specialAccessData->can_access_manage_supervisor_jobs == 1)
                                        {
                                            $can_access_manage_supervisor_jobs = true;
                                        }
                                        if(isset($specialAccessData->can_access_bulk_assignment) && $specialAccessData->can_access_bulk_assignment == 1)
                                        {
                                            $can_access_bulk_assignment = true;
                                        }
                                    }
                                }
                                else if($user_role == 2)
                                {
                                    $can_access_highlights = true;
                                    $can_access_dfos_chat_ai = true;
                                }
                                
                                ?>

                                <?php
                                if($can_access_data_api)
                                {
                                ?>
                                <!-- @bhavesh22092025 - data api and external bot api -->
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/data_api_builder'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/more-square.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">Data API Builder</span>
                                    </a>
                                </li>
                                <?php
                                }
                                if($can_access_external_bot_api)
                                {
                                ?>
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/bot_api_builder'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/sound.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">BOT API Builder</span>
                                    </a>
                                </li>
                                <!-- @bhavesh22092025 End  -->
                                <?php
                                }
                                ?>
                            <?php endif; ?>
                            <?php if (in_array($user_role, array(2, 7))) : ?>
                                <!-- @bhavesh11012026 - Query Builder -->
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/builder'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/keyboard-open.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">Query Builder</span>
                                    </a>
                                </li>
                                <!-- @bhavesh11012026 End  -->
                            <?php endif; ?>

                            <?php if ($user_role == 7 && !empty($can_access_manage_supervisor_jobs)) : ?>
                                <!-- @mitesh@22092026#ManageFvfCombinedJobs -->
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/settings/manage-fvf-combined'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/task-square-active.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">Manage Supervisor Jobs</span>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php if ($user_role == 7 && !empty($can_access_bulk_assignment)) : ?>
                                <!-- @mitesh@26102026#BulkAssignment -->
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/settings/bulk-assignment'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img class="" src="<?= site_url()?>assets/image_used/people.svg" />
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">Bulk Assignment</span>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php if ($user_role == 2) : ?>
                            <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                <a href="<?= site_url('admin/settings/announcements'); ?>" class="m-menu__link ">
                                    <i class="m-menu__link-bullet">
                                        <img class="" src="<?= site_url()?>assets/image_used/announcement.svg" />
                                        <span></span>
                                    </i>
                                    <span class="m-menu__link-text">Announcement</span>
                                </a>
                            </li>
                            <?php endif; ?>

                            <?php if ($user_role == 7 && $_SERVER['HTTP_HOST'] == HERO_URL) : ?>
                            <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                <a href="<?= site_url('admin/pqcs/vendor-material/list'); ?>" class="m-menu__link ">
                                    <i class="m-menu__link-bullet">
                                        <img class="" src="<?= site_url()?>assets/image_used/document-text-active.svg" />
                                        <span></span>
                                    </i>
                                    <span class="m-menu__link-text">
                                        PQCS Vendor Material Management
                                    </span>
                                </a>
                            </li>
                            <?php endif; ?>

                            <?php
                            if (!isset($can_access_highlights)) {
                                $can_access_highlights = false;
                            }
                            if($can_access_highlights)
                            {
                            ?>
                            <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                <a href="<?= site_url('admin/settings/manage_highlights'); ?>" class="m-menu__link ">
                                    <i class="m-menu__link-bullet">
                                        <img class="" src="<?= site_url()?>assets/image_used/story.svg" />
                                        <span></span>
                                    </i>
                                    <span class="m-menu__link-text">Manage Highlights</span>
                                </a>
                            </li>
                            <?php
                            }
                            ?>
                        </ul>
                    </div>
                    <?php /*else : ?>
                    <div class="m-menu__submenu m-menu__submenu--up">
                        <span class="m-menu__arrow"></span>
                        <ul class="m-menu__subnav" style="width: 530px;display: table;">
                            <li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
                                <span class="m-menu__link">
                                    <span class="m-menu__item-here"></span>
                                    <span class="m-menu__link-text">
                                        Setting
                                    </span>
                                </span>
                            </li>
                            <?php if (in_array($user_role, array(2, 7))) : ?>
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/module/list/new" class="m-menu__link ">
                                        <!-- <i class="m-menu__link-bullet m-menu__link-bullet--dot"> -->
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Module Edit
                                        </span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <!-- @maulik-18072024 - add settings icon to IT admin also -->
                            <?php if (in_array($user_role, array(2, 5, 7))) : ?>
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/reason/master" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Master
                                        </span>
                                    </a>
                                </li>

                                <!-- @maulik@15102024 - ## commented and move to header.php file -->
                                <!-- @udit@29012025 - ## Raise Ticket remove from header -->

                                <!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/raise/ticket" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Raise Ticket
                                        </span>
                                    </a>
                                </li> -->
                            <?php endif; ?>
                            <?php if (in_array($user_role, array(2, 7))) : ?>
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/iot_data_upload_list" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            IOT Sample Data
                                        </span>
                                    </a>
                                </li>

                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/global/question/tag/list" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Question tags
                                        </span>
                                    </a>
                                </li>

                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/dynamiclabel/new" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Dynamic Infra Labels <!-- @maulik@02092024 rename labels -->
                                        </span>
                                    </a>
                                </li>

                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/dynamiclabelnew" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            Dynamic Module Labels <!-- @maulik@02092024 rename labels -->
                                        </span>
                                    </a>
                                </li>
                                <!-- @maulik@11122024 ## removed support from list -->
                                <!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url(); ?>admin/service/tickets" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o
                                    "><span></span></i>
                                        <span class="m-menu__link-text">Support</span>
                                    </a>
                                </li> -->
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/external/report/add'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o
                                    "><span></span></i>
                                        <span class="m-menu__link-text">Link External Reports</span>
                                    </a>
                                </li>
                                <!-- @maulik@11092024 - ##botapinewmenu -->
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/bot-api/add'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o
                                    "><span></span></i>
                                        <span class="m-menu__link-text">BOT API</span>
                                    </a>
                                </li>
                                <!-- end@maulik -->
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                    <a href="<?= site_url('admin/raise/ticket'); ?>" class="m-menu__link ">
                                        <i class="m-menu__link-bullet fa fa-folder-open-o
                                    "><span></span></i>
                                        <span class="m-menu__link-text">Raise Tickets</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php endif; */?>
                </li>
                <?php endif; ?>
                <!-- @bhavesh01122025 - Chat bot -->
                <?php if (in_array($user_role, array(2))) : ?>
                <li class="m-menu__item dashboardMenu" aria-haspopup="true" style="display: none;">
                    <a href="javascript:void(0)" class="m-menu__link" id="redirectPredcoUrl">
                        <img src="<?= site_url(); ?>assets/image_used/story.svg" alt="Chat Bot" class="m-menu__link-icon m-menu__link-icon-img">
                        <!-- <i class="m-menu__link-bullet">
                            <img class="" src="<?= site_url()?>assets/image_used/story.svg" />
                            <span></span>
                        </i> -->
                        <span class="m-menu__link-text">Chat Bot</span>
                    </a>
                </li>
                <form id="clientRedirectPredcoForm" method="POST" target="_blank" rel="noopener noreferrer" action="https://app.predco.ai/reasoning/context-ai" style="display: none;">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="auth_token" id="authToken" value="<?= $user_data['token'] ?>" />
                    <input type="hidden" name="url" id="url" value="<?= site_url() ?>" />
                </form>
                <?php endif; ?>
                <!-- @bhavesh - end -->
                <!-- @bhavesh01012026 - DFOS Chat AI -->
                <?php if($can_access_dfos_chat_ai) : 
                if($_SERVER['HTTP_HOST'] == 'devn.dfos.co' || $_SERVER['HTTP_HOST'] == 'qa.dfos.co'){
                    // API endpoint
                    $chatUrl = "https://chat.dfos.co/manufacturing_agentic_intelligence_dev/auth_verify_dfos";
                } else {
                    // API endpoint
                    $chatUrl = "https://chat.dfos.co/manufacturing_agentic_intelligence/login";
                } ?>
                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="javascript:void(0)" class="m-menu__link" id="redirectDfosChatAiUrl">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/ai-technology.png" alt="DFOS Chat AI" class="m-menu__link-icon m-menu__link-icon-img" style="width: 30px;">
                        <span class="m-menu__link-text" style="margin-top: 6px">Df-OS Chat AI</span>
                    </a>
                </li>-->
                <form id="clientRedirectDfosChat" method="get" target="_blank" rel="noopener noreferrer" action="<?=$chatUrl;?>" style="display: none;">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="auth_token" id="authToken" value="<?= $user_data['token'] ?>" />
                    <input type="hidden" name="url" id="url" value="<?= site_url() ?>" />
                </form>
                <?php endif; ?>
                <!-- @bhavesh - end -->
                <!-- #userperson@maulik@16082024 -->
                <?php if (in_array($user_role, array(2))) : ?>
                    <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                        <a href="<?= site_url(); ?>admin/user-persona/manage-controls" class="m-menu__link ">
                            <!-- <i class="m-menu__link-icon flaticon-user-settings"></i> -->
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/user-persona.svg" alt="User Persona" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">
                                User Persona
                            </span>
                        </a>
                    </li>
                <?php endif; ?>
                <!-- end#userperson -->

            <?php endif; ?>
            <?php if (!empty($super_dashboard_status) && $super_dashboard_status == "1") : ?>
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url('admin/iot/shift/dashboard'); ?>" class="m-menu__link ">
                        <i class="m-menu__link-icon flaticon-line-graph"></i>
                        <span class="m-menu__link-text">
                            Super Dashboard
                        </span>
                    </a>
                </li>
            <?php endif; ?>
            <?php if (!empty($this->company_id) && $this->company_id == 103) : ?>
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url('admin/iot/shift/production/report'); ?>" class="m-menu__link ">
                        <i class="m-menu__link-icon flaticon-line-graph"></i>
                        <span class="m-menu__link-text">
                            Super Dashboard
                        </span>
                    </a>
                </li>
            <?php endif; ?>
            <!-- <?php if (in_array($user_role, array(3, 8))) : ?>
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/home.svg" alt="Home" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Home
                        </span>
                    </a>
                </li>
            <?php endif; ?> -->

            <?php if (in_array($user_role, array(1))) : ?>
                <?php
                // @shiv-shankar - UI change keeping the Companies sidebar item active on the list, add-company, and resource pages
                $companyMenuPath = rtrim((string) uri_string(), '/');
                $isCompanyMenuActive = in_array($companyMenuPath, array('admin/company/list', 'admin/company/add-company'), true)
                    || strpos($companyMenuPath, 'admin/company/resource/') === 0;
                ?>
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/company/list" class="m-menu__link<?= $isCompanyMenuActive ? ' m-menu__item--active' : ''; ?>">
                        <img src="<?= site_url(); ?>assets/image_used/menu/<?= $isCompanyMenuActive ? 'new_white' : 'new'; ?>/superad_managecomp.svg" alt="Manage Companies" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Companies
                            <!-- Manage Companies -->
                        </span>
                    </a>
                </li>

                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url('admin/company/user/list'); ?>" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_users.svg" alt="Users" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Users
                        </span>
                    </a>
                </li>

                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/company/cron/job/list" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_cronjobs.svg" alt="Cron JOBs" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Cron JOBs
                        </span>
                    </a>
                </li> -->
                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/company/cron/job/log" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_jobslog.svg" alt="JOBs Log" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            JOBs Log
                        </span>
                    </a>
                </li> -->
                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url('admin/company/email/log'); ?>" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_emaillogs.svg" alt="Email Log" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Email Log
                        </span>
                    </a>
                </li> -->
                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url('admin/app-version/view'); ?>" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_appver.svg" alt="App Version" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            App Version
                        </span>
                    </a>
                </li> -->

                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url('admin/company/app/user/list'); ?>" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_appusers.svg" alt="App Users" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            App Users
                        </span>
                    </a>
                </li>
                <!-- @Nilesh@11092026## - user acknowledgement, super admin sidebar only -->
                <?php $isAckMenuActive = strpos((string) uri_string(), 'admin/user/acknowledgement') !== false; ?>
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url('admin/user/acknowledgement/list'); ?>" class="m-menu__link<?= $isAckMenuActive ? ' m-menu__item--active' : ''; ?>">
                        <img src="<?= site_url(); ?>assets/image_used/menu/<?= $isAckMenuActive ? 'new_white' : 'new'; ?>/superad_userack.svg" alt="User Acknowledgement" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                        User Consent
                        </span>
                    </a>
                </li>
                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/company/list/in-active" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_inactivecmp.svg" alt="Inactive Companies" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Inactive Companies
                        </span>
                    </a>
                </li> -->
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/industry/list" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_industry.svg" alt="Industry" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Industry
                        </span>
                    </a>
                </li>
                <?php $isGrafanaClientMenu = strpos((string) uri_string(), 'admin/grafana/clients') !== false; ?>
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url('admin/grafana/clients'); ?>" class="m-menu__link<?= $isGrafanaClientMenu ? ' m-menu__item--active' : ''; ?>">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_serverdomain.svg" alt="Grafana Clients" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Grafana Clients
                        </span>
                    </a>
                </li>
                <!-- @maulik@02082024 - add option in sidebar to add domains -->
                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/server-domain/list" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_serverdomain.svg" alt="Server Domain" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Server Domain
                        </span>
                    </a>
                </li> -->
                <!-- end@maulik -->
                <!-- @mitesh@19122024 - Download Image Zip -->
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/image-repository" class="m-menu__link ">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_imagerepo.svg" alt="Image Repository" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Image Repo
                        </span>
                    </a>
                </li>
                <!-- end@@mitesh@19122024 -->

                <!-- @maulik@24-12-2024 - ## add option in sidebar to upload module images -->
                <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/module-images/upload" class="m-menu__link">
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/superad_moduleimage.svg" alt="Module Images Upload" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            Module Image
                        </span>
                    </a>
                </li>
                <!-- end@maulik -->
            <?php endif; ?>

            <?php //add raise ticket for normal user #vipin@18Jan2024
            if (in_array($user_role, array(3)) && false) : #False added by Mitesh@28022025 - Confirmed with kiran?>
                <li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
                    <a href="#" class="m-menu__link m-menu__toggle">
                        <span class="m-menu__item-here"></span>
                        <i class="m-menu__link-icon flaticon-settings-1"></i>
                        <span class="m-menu__link-text">
                            Settings
                        </span>
                        <i class="m-menu__ver-arrow la la-angle-right"></i>
                    </a>
                    <div class="m-menu__submenu m-menu__submenu--up">
                        <span class="m-menu__arrow"></span>
                        <ul class="m-menu__subnav">
                            <li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
                                <span class="m-menu__link">
                                    <span class="m-menu__item-here"></span>
                                    <span class="m-menu__link-text">
                                        Setting
                                    </span>
                                </span>
                            </li>
                            <li class="m-menu__item " aria-haspopup="true">
                                <a href="<?= site_url(); ?>admin/raise/ticket" class="m-menu__link ">
                                    <i class="m-menu__link-bullet m-menu__link-bullet--dot">
                                        <span></span>
                                    </i>
                                    <span class="m-menu__link-text">
                                        Raise Tickets
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>
            <?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == true) && !in_array((int) $user_role, array(1), true)) : ?>
                <!--  && !in_array($user_role, array(8)) -->
                <li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
                    <a href="#" class="m-menu__link m-menu__toggle">
                        <span class="m-menu__item-here"></span>
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg" alt="<?= isset($externalReportDynamicName->label_name) ? $externalReportDynamicName->label_name : 'External Reports';  ?>" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            <?= isset($externalReportDynamicName->label_name) ? $externalReportDynamicName->label_name : 'External Reports';  ?>
                        </span>
                        <i class="m-menu__ver-arrow la la-angle-right"></i>
                    </a>
                    <div class="m-menu__submenu m-menu__submenu--up setting-menu">
                        <img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
                        <ul class="m-menu__subnav" style="width: 530px;display: block; margin-left: 30px; padding:0 10px">
                            <li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
                                <span class="m-menu__link">
                                    <span class="m-menu__item-here"></span>
                                    <span class="m-menu__link-text">
                                    <?= isset($externalReportDynamicName->label_name) ? $externalReportDynamicName->label_name : 'External Reports';  ?>
                                    </span>
                                </span>
                            </li>
                            <?php foreach ($external_report as $ekey => $e_row) : ?>
                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                <?php
                                    $target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';
                                    //@kiran@24032025#boldreportindfos
                                    $boldReportViewURL = $e_row->report_url;
                                    if ($e_row->is_display_in_new_tab == 2):
                                        $boldReportViewURL = bold_report_view_url($e_row->report_url);
                                        $target = "target='_blank' rel='noopener noreferrer'";
                                    endif;
                                    //end
                                ?>
                                <a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
                                        <i class="m-menu__link-bullet">
                                            <img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg" alt="External Reports">
                                            <span></span>
                                        </i>
                                        <span class="m-menu__link-text">
                                            <?= $e_row->report_title; ?>
                                        </span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>
        <?php elseif ($selected_module == "form_via_form") : ?>
            <?php
            //@kiran@20062024#userAdminModule
            $isModuleAdmin = $this->User->checkModuleAdmin(); #used for form_via_form
            //End

            // @Maulik-14-03-2024 add Reports Dynamic label
            $DIYReportsDynamicName = $this->Sitefunction->dynamicLabelAdmin(  #used for form_via_form
                array(
                    'labelKey' => 'diy_report_menu',
                    'module_id' => $module_id,
                    'company_id' => $company_id,
                )
            );
            $DIYReportsDynamicName = $DIYReportsDynamicName ? $DIYReportsDynamicName : "Reports"; #used for form_via_form

            $workflowDynamicName = $this->Sitefunction->dynamicLabelWithDisplay( #used for form_via_form
                array(
                    'labelKey' => 'workflow',
                    'module_id' => $module_id,
                    'company_id' => $company_id
                )
            );

            $reportDynamicName = $this->Sitefunction->dynamicLabelWithDisplay( #used for form_via_form
                array(
                    'labelKey' => 'report',
                    'module_id' => $module_id,
                    'company_id' => $company_id
                )
            );

            if (!in_array($user_role, array(2, 4)) && !$is_aggregator && !empty($module_id) && $module_type == 'form_via_form') {
                /*
                * * Code commented by @mitesh@05092024 - To bind new api for TTM count
                //@gunjan@10072024 - Add authorization function for worflow screen.
                if (!$this->Authorization) {
                    $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
                }
                //@end
                $count_url  = site_url() . "api/v2/module/pendingtask/count/data?user_id=" . $user_id . "&module_id=" . $module_id . "&module_type=" . $module_type;
                $count_data = $this->Sitefunction->callAPI("GET", $count_url, "", $this->Authorization);
                * * Code commented by @mitesh@05092024 till here
                */

                $count_data = 0;
                //Below two line commented by @mitesh@15112024 - As it takes more time to respond, so alternatively we'll implement ajax call to get the count
                //$count_url  = site_url() . "api/v3/formviaform/task-count?user_id=" . $user_id . "&module_id=" . $module_id . "&count_type=task_count";
                //$count_data = $this->Sitefunction->callAPI("GET", $count_url, "", $this->Authorization);
            }

            if (!in_array($user_role, array(9))) : //replace 3 to 8 25-04-2022  //@kiran@3072025 - replaced 8(machine manager) with 9 and 9 is not a user role it is added for conditional purpose
            ?>

                <?php
                $url_dash = "admin/dashboard/" . $module_type . "?module_id=" . $module_id;
                if ($is_aggregator) {
                    $url_dash = "admin/module/dashboard/aggregator?module_id=" . $module_id;
                }
                ?>

                <?php
                //@kiran@05092024 - Feature : Default Dashboard Icon to be hidden if the dashboard URL is not Entered in config//@kiran@17092024 - Hero condition added
                $isHero = parse_url(base_url(), PHP_URL_HOST);
                // if ($isHero == 'dfos.azurewebsites.net'):
                if ($isHero == HERO_URL):
                    $checkDasURLQ = $this->db->query("SELECT modules_url_id FROM modules_url WHERE (button_url_type = '0') AND url_status = '1' AND module_id = {$module_id}");
                else:
                    $checkDasURLQ = $this->db->query("SELECT modules_url_id FROM modules_url WHERE (button_url_type = '0' || button_url_type = '1') AND url_status = '1' AND module_id = {$module_id}");
                endif;
                if ($checkDasURLQ->num_rows() > 0) {
                ?>
                    <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                        <a href="<?= site_url() . $url_dash; ?>" class="m-menu__link ">
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg?v=3" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">
                                Dashboard
                            </span>
                        </a>
                    </li>
                <?php } ?>

                <?php
                //@kiran@20062024#userAdminModule //if (!in_array($user_role, array(3)) && !$is_aggregator)
                if ($isModuleAdmin && !$is_aggregator):
                ?>
                    <li class="m-menu__item fvfworkflow-menu" aria-haspopup="true" data-redirect="true">
                        <!-- <a href="<?= site_url('admin/formviaform/gui/flow'); ?>" class="m-menu__link "> --> <!-- //@gunjan@18052025 - code commented by gunjan-->
                        <a href="<?php echo ($checkDasURLQ <= 0 || $checkDasURLQ != '') ? site_url('admin/formviaform/gui/flow') : '#'; ?>" class="m-menu__link"> <!-- //@gunjan@18052025 - Resolved bug for dashboard url -->
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/workflows.svg?v=3" alt="<?= isset($workflowDynamicName->label_name) ? $workflowDynamicName->label_name : 'Workflow' ?>" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">
                                <?= isset($workflowDynamicName->label_name) ? $workflowDynamicName->label_name : 'Workflow' ?>
                            </span>
                        </a>
                    </li>
                <?php endif; ?>

            <?php endif; ?>
            <!-- @maulik@18072024 - add condition of user role 7 to show all menu after module selection same like normal admin -->
            <?php if (in_array($user_role, array(3, 4, 5, 7, 8)) && !$is_aggregator) : ?>
                <li class="m-menu__item m-menu__item--bottom-1 fvfmyform-menu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/web/formviaform/main/formlist" class="m-menu__link">
                        <span class="m-menu__item-here"></span>
                        <img src="<?= site_url(); ?>assets/image_used/menu/new/myforms.svg?v=3" alt="My Forms" class="m-menu__link-icon m-menu__link-icon-img">
                        <span class="m-menu__link-text">
                            <?=$my_form_label_data->label_name;?>
                        </span>
                    </a>
                </li>

                <?php

                $ScheduleDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(  #used for form_via_form
                    array(
                        'labelKey' => 'tab_schedule',
                        'module_id' => $module_id,
                        'company_id' => $company_id,
                    )
                );

                $activityDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(  #used for form_via_form
                    array(
                        'labelKey' => 'tab_activity',
                        'module_id' => $module_id,
                        'company_id' => $company_id,
                    )
                );
                $taskToMeDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(  #used for form_via_form
                    array(
                        'labelKey' => 'tab_tasktome',
                        'module_id' => $module_id,
                        'company_id' => $company_id,
                    )
                );
                ?>
                <?php if ($ScheduleDynamicName->is_display) { ?>

                    <li class="m-menu__item m-menu__item--bottom-1 fvfschedule-menu" aria-haspopup="true">
                        <a href="<?= site_url(); ?>admin/web/formviaform/schedule" class="m-menu__link">
                            <span class="m-menu__item-here"></span>
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/schedule.svg?v=3" alt="<?= isset($ScheduleDynamicName->label_name) ? $ScheduleDynamicName->label_name : 'Schedule';  ?>" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">
                                <?= isset($ScheduleDynamicName->label_name) ? $ScheduleDynamicName->label_name : 'Schedule';  ?>
                            </span>
                        </a>
                    </li>
                <?php  }
                ?>

                <?php if ($activityDynamicName->is_display) { ?>
                    <li class="m-menu__item m-menu__item--bottom-1 fvfactivity-menu" aria-haspopup="true">
                        <?php
                        //@kiran@11022026#tableviewuisession - added activity view type check
                        $activity_view_type = $this->session->userdata('activity_view_type');
                        $activity_url = site_url()."admin/web/formviaform/main/auditedforms";
                        if($activity_view_type && $activity_view_type == 'table_view'){
                            $activity_url = site_url()."admin/web/formviaform/main/auditedforms-table-view";
                        }
                        //end@kiran@11022026
                        ?>
                        <a href="<?= $activity_url; ?>" class="m-menu__link">

                            <span class="m-menu__item-here"></span>
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/activity.svg?v=3" alt="<?= isset($activityDynamicName->label_name) ? $activityDynamicName->label_name : 'Activity';  ?>" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">
                                <?= isset($activityDynamicName->label_name) ? $activityDynamicName->label_name : 'Activity';  ?>
                            </span>
                        </a>
                    </li>
                    <?php
                    $draftDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
                        array(
                            'labelKey' => 'tab_mydraft',
                            'module_id' => $module_id,
                            'company_id' => $company_id,
                        )
                    );
                    $draftMenuLabel = 'My Draft';
                    if (is_object($draftDynamicName) && isset($draftDynamicName->label_name) && $draftDynamicName->label_name !== '') {
                        $draftMenuLabel = $draftDynamicName->label_name;
                    }
                    $showDraftMenu = !is_object($draftDynamicName) || !isset($draftDynamicName->is_display) || (string) $draftDynamicName->is_display !== '0';
                    $draft_view_type = $this->session->userdata('draft_view_type');
                    $draft_url = site_url()."admin/web/formviaform/main/auditedforms?is_draft=1";
                    if ($draft_view_type && $draft_view_type == 'table_view') {
                        $draft_url = site_url()."admin/web/formviaform/main/auditedforms-table-view?is_draft=1";
                    }
                    if ($showDraftMenu) {
                    ?>
                    <li class="m-menu__item m-menu__item--bottom-1 fvfdraft-menu" aria-haspopup="true">
                        <a href="<?= $draft_url; ?>" class="m-menu__link">
                            <span class="m-menu__item-here"></span>
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/draft.svg?v=3" alt="<?= htmlspecialchars($draftMenuLabel, ENT_QUOTES, 'UTF-8'); ?>" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">
                                <?= htmlspecialchars($draftMenuLabel, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </a>
                    </li>
                    <?php } ?>

                <?php  }
                ?>

                <?php if ($taskToMeDynamicName->is_display) {
                ?>
                    <li class="m-menu__item m-menu__item--bottom-1 fvftasktome-menu" aria-haspopup="true">
                        <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-list" class="m-menu__link">
                            <span class="m-menu__item-here"></span>
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/tasktome.svg?v=3" alt="<?= isset($taskToMeDynamicName->label_name) ? $taskToMeDynamicName->label_name : 'Task To Me';  ?>" class="m-menu__link-icon m-menu__link-icon-img">
                            <?php if (!empty($count_data)) { ?>
                                <div class="notification-badge notification-count">
                                    <!-- Your notification content -->
                                    <i class="fa fa-bell1"></i>
                                    <span class="badge1">
                                        <?php if ($count_data->pending_task > 99) {
                                            echo "99+";
                                        } else {
                                            echo $count_data->pending_task;
                                        } ?>
                                    </span> <!-- Replace 5 with your notification count -->
                                </div>
                            <?php } ?>
                            <span class="m-menu__link-text">
                                <?= isset($taskToMeDynamicName->label_name) ? $taskToMeDynamicName->label_name : 'Task To Me';  ?>
                            </span>
                            <div class="notification-badge notification-count" style="display: none;">
                                <i class="fa fa-bell1"></i>
                                <span class="badge1"></span>
                            </div>
                        </a>
                    </li>
            <?php
                }
            endif; ?>

            <?php if (!in_array($user_role, array(4))) : ?>

                <?php
                $form_report_list = $this->Sitefunction->getIOTReportListNew($module_id, "form_via_form");

                // echo $this->db->last_query();
                // echo "<pre>";print_r($form_report_list);

                $module_data = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
                $module_form_reports = $module_data && $module_data->module_form_reports ? explode(',', $module_data->module_form_reports) : array();

                $mainFormList = $this->Sitefunction->getIdWiseDataAllData("form_via_form_main_forms", "module_id", $module_id);
                if (!empty($mainFormList) && count($mainFormList) == 1) {
                    $fvf_main_form_id = $mainFormList[0]->fvf_main_form_id;
                    $url_link = site_url('admin/dashboard/form_via_form/form/audit/') . '/' . $fvf_main_form_id;
                    $mtbf_link = site_url('admin/formviaform/report/detailed/mtbfreport') . '/' . $fvf_main_form_id;
                } else if (!empty($mainFormList) && count($mainFormList) > 1) {
                    $url_link = site_url('admin/dashboard/form_via_form/form/list');
                    $mtbf_link = site_url('admin/dashboard/form_via_form/form/list') . '?type=mtbf';
                } else {
                    $url_link = "";
                    $mtbf_link = "";
                }
                if (!empty($form_report_list) && $form_report_list != false) {
                ?>
                    <!-- @Maulik@17062024 add condition for display report section if value is 1 -->
                    <!-- @Maulik@12082024 add condition for display report section only company admin and IT admin -->
                    <!-- @kiran@30082024 - Improvement : Reports tab to be shown to All (user,Normal Admin , IT admin , Aprrover & comapny admin  -->
                    <?php if (in_array($user_role, array(2, 7, 3, 5))) : ?>
                        <?php if ($reportDynamicName->is_display) : ?>
                            <li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
                                <a href="#" class="m-menu__link m-menu__toggle">
                                    <span class="m-menu__item-here"></span>
                                    <img src="<?= site_url(); ?>assets/image_used/menu/new/reports-chart.svg?v=4" alt="<?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>" class="m-menu__link-icon m-menu__link-icon-img">
                                    <span class="m-menu__link-text">
                                        <?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>
                                    </span>
                                    <i class="m-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="m-menu__submenu m-menu__submenu--up setting-menu system-reports-flyout">
                                    <!-- <span class="m-menu__arrow"></span> -->
                                    <img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
                                    <ul class="m-menu__subnav" style="width: 530px;display: block; margin-left: 30px; padding:0 10px">
                                        <style type="text/css">
                                            .fvfreport_subm {
                                                width: 50%;
                                                float: left !important;
                                            }
                                        </style>
                                        <?php foreach ($form_report_list as $rk => $rv) : 
                                            // @Nilesh@03032026##report access on selected users only if any user assign then
                                            $report_users = array();
                                            if($user_role != 2){
                                                $report_users = !empty($rv->user_ids) ? explode(",",$rv->user_ids) : array();
                                            }
                                            if(empty($report_users) || in_array($user_id,$report_users)) { ?>
                                            <?php if ($rv->report_type == 'task_open_report' || $rv->report_type == 'task_closed_report' || $rv->report_type == 'mtbf_report' || $rv->report_type == 'checksheet_audit_report' || $rv->report_type == 'nc_open_report' || $rv->report_type == 'nc_closed_report' || $rv->report_type == 'q_a_report') { ?>
                                                <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                                    <a href="<?= site_url(); ?><?= $rv->report_url; ?>&rid=<?= $rv->id; ?>" class="m-menu__link ">
                                                        <i class="m-menu__link-bullet">
                                                            <img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
                                                            <span></span>
                                                        </i>
                                                        <span class="m-menu__link-text">
                                                            <?= $rv->report_name; ?>
                                                        </span>
                                                    </a>
                                                </li>
                                                <?php } else {
                                                if ($rv->report_version == 1) {
                                                    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                                                    $domainName = $_SERVER['HTTP_HOST'] . '/';
                                                    $report_urlN = $protocol . $domainName . $rv->report_url . "?module_id=" . $module_id . "&user_id=" . $user_id;
                                                ?>
                                                    <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                                        <a href="<?= $report_urlN; ?>" class="m-menu__link ">
                                                            <i class="m-menu__link-bullet">
                                                                <img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
                                                                <span></span>
                                                            </i>
                                                            <span class="m-menu__link-text">
                                                                <?= $rv->report_name; ?>
                                                            </span>
                                                        </a>
                                                    </li>
                                                <?php } else {
                                                    $parameters_url = "";
                                                    if ($rv->report_type == 'parameter_report') {
                                                        $parameters_url = "";
                                                    } else {
                                                        $parameters_url = "?rid=" . $rv->id;
                                                    }
                                                ?>
                                                    <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                                        <a href="<?= site_url(); ?><?= $rv->report_url; ?><?= $parameters_url; ?>" class="m-menu__link " target="_blank" rel="noopener noreferrer">
                                                            <i class="m-menu__link-bullet">
                                                                <img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
                                                                <span></span>
                                                            </i>
                                                            <span class="m-menu__link-text">
                                                                <?= $rv->report_name; ?>
                                                            </span>
                                                        </a>
                                                    </li>
                                            <?php }
                                            } ?>
                                        <?php } ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                    <!-- end -->
                <?php } else { ?>

                    <?php if ($module_form_reports) { //@kiran@20062024 
                    ?>
                        <li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
                            <a href="#" class="m-menu__link m-menu__toggle">
                                <span class="m-menu__item-here"></span>
                                <img src="<?= site_url(); ?>assets/image_used/menu/new/reports-chart.svg?v=4" alt="Reports" class="m-menu__link-icon m-menu__link-icon-img">
                                <span class="m-menu__link-text">
                                    Report
                                </span>
                                <i class="m-menu__ver-arrow la la-angle-right"></i>
                            </a>
                            <div class="m-menu__submenu m-menu__submenu--up">
                                <span class="m-menu__arrow"></span>
                                <ul class="m-menu__subnav" style="width: 600px;">
                                    <style type="text/css">
                                        .fvfreport_subm {
                                            width: 50%;
                                            float: left !important;
                                        }
                                    </style>

                                    <?php if (in_array("mpcp_audit_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/mpcp/report/view" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    MP CP Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("audit_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/list" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Submission Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("daily_audit_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/datewise/list" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Daily Submission Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("supplier_audit_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/supplier/audit/list" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Supplier Submission Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("form_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/detailed/forms" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Form Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (!empty($url_link) && $url_link != "") : ?>

                                        <?php if (in_array("task_open_report", $module_form_reports)) : ?>


                                            <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                                <a href="<?= $url_link; ?>?type=open_nc" class="m-menu__link ">
                                                    <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                    <span class="m-menu__link-text">
                                                        Task Open Report
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php if (in_array("task_closed_report", $module_form_reports)) : ?>
                                            <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                                <a href="<?= $url_link; ?>?type=close_nc" class="m-menu__link ">
                                                    <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                    <span class="m-menu__link-text">
                                                        Task Closed Report
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php if (in_array("mtbf_report", $module_form_reports)) : ?>
                                            <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                                <a href="<?= $mtbf_link; ?>" class="m-menu__link ">
                                                    <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                    <span class="m-menu__link-text">
                                                        MTBF Report
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                    <?php endif; ?>


                                    <?php if (in_array("machine_audit_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/machineaudit/list" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Machine Submission Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("checksheet_audit_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/checksheet-audit/forms?type=checksheetaudit" class="m-menu__link">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Checksheet Submission Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("combine_checksheet_audit_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/combineChecksheetaudit/list" class="m-menu__link">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Combine Checksheet Submission Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("nc_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/ncreport/list" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    NC Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("nc_open_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url('admin/formviaform/report/ncreport/list') ?>?type=nc_open" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    NC Open Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("nc_closed_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url('admin/formviaform/report/ncreport/list') ?>?type=nc_close" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    NC Closed Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("scheduling_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/schedulingreport" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Scheduling Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("mttr_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/mttr" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    MTTR Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("section_performance_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/sectionperformance" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Section Performance Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("summary_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/summaryreport" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Summary Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("scoring_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/scoringreport" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Scoring Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("schedulingStatus_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/schedulingstatusreport" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Scheduling Status Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("closuretimeform_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/closuretime-formreport" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Closure Time Report Form
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("closuretimetask_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/closuretime-taskreport" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Closure Time Report Task
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("mtbf_advanced_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/mtbfadvanced" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Advance MTBF Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("maintenance_schedule_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/schedulemaitenance" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Maintenance Schedule Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("schedule_weekly_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/scheduleweekly" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Cleaning & Disinfection Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if ($this->module_id == 512) : ?>
                                        <li class="m-menu__item " aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url('admin/formviaform/cld/detailed/report'); ?>" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    CLD Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if ($this->module_id == 711) : ?>
                                        <li class="m-menu__item " aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url('admin/formviaform/mis/detailed/report'); ?>" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    MIS Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("esg_monitoring_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/esg-custom" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    ESG Monitoring Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("esg_complied_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/esg-complied" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    ESG Complied Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("esg_aggregate_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/esg-aggregate" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    ESG Aggregate Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("pm_schedule_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/pm-schedule" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Schedule Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array("pm_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/pm-compliance" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Scheduled Compliance Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("material_process_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/process-report" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Material Process Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("material_rework_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/material-rework-report" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Material Rework Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("material_rework_total_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/material-rework-total-report" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Material Rework Total Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array("energy_consumption_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/report/energy-consumption-report" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Energy Consumption Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array("q_a_report", $module_form_reports)) : ?>
                                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
                                            <a href="<?= site_url(); ?>admin/formviaform/checksheet/qa/report?type=qa_report" class="m-menu__link ">
                                                <i class="m-menu__link-icon fa fa-file-text-o"></i>
                                                <span class="m-menu__link-text">
                                                    Q&A Report
                                                </span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </li>
                    <?php } ?>

                <?php } ?>
                <?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
                    <li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
                        <a href="#" class="m-menu__link m-menu__toggle">
                            <span class="m-menu__item-here"></span>
                            <img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg?v=4" alt="<?= $DIYReportsDynamicName ?>" class="m-menu__link-icon m-menu__link-icon-img">
                            <span class="m-menu__link-text">
                                <?= $DIYReportsDynamicName ?> 
                            </span>
                            <i class="m-menu__ver-arrow la la-angle-right"></i>
                        </a>
                        <div class="m-menu__submenu m-menu__submenu--up setting-menu">
                            <img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
                            <ul class="m-menu__subnav" style="width: 530px;display: block; margin-left: 30px; padding:0 10px">
                                <li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
                                    <span class="m-menu__link">
                                        <span class="m-menu__item-here"></span>
                                        <span class="m-menu__link-text ">
                                            <?= $DIYReportsDynamicName ?>
                                        </span>
                                    </span>
                                </li>
                                <?php foreach ($external_report as $ekey => $e_row) : ?>
                                    <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
                                        <!-- #Maulik#26-March-2024 display linked external report in new tab -->
                                        <?php
                                        $target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

                                        //@kiran@24092024#boldreportindfos
                                        $boldReportViewURL = $e_row->report_url;
                                        if ($e_row->is_display_in_new_tab == 2):
                                            $boldReportViewURL = bold_report_view_url($e_row->report_url); //code commented @kiran@05082024
                                            $target = "target='_blank' rel='noopener noreferrer'";
                                        endif;
                                        //end

                                        ?>
                                        <a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
                                            <i class="m-menu__link-bullet">
                                                <img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg" alt="External Reports">
                                                <span></span>
                                            </i>
                                            <span class="m-menu__link-text diy-chg">
                                                <?= $e_row->report_title; ?>
                                            </span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>
                <!-- 13/03/2023 -->
            <?php endif; ?>
        <?php endif; ?>

        <?php if (in_array($user_role, array(2, 7))) : ?>
                <!-- @Maulik@24122024 - ## change setup infra icon -->
                <!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
                    <a href="<?= site_url(); ?>admin/Dcode" class="m-menu__link">
                        <img src="<?= site_url(); ?>assets/image_used/setup-infra.png" alt="Dcode" class="m-menu__link-icon" style="width: 30px; height: 30px;">
                        <span class="m-menu__link-text">
                            Dcode
                        </span>
                    </a>
                </li> -->
            <?php endif; ?>
        <!-- @Nilesh@06102025#- show data model if enable -->
        <?php if(isset($data_model_label_data) && $data_model_label_data->is_column_display == 1) : ?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true">
				<a href="<?= site_url('admin/data/model/view'); ?>" class="m-menu__link ">
					<!-- @Nilesh@17072026 - Data Model icon (new → new_white on hover/active) -->
					<img src="<?= site_url(); ?>assets/image_used/menu/new/data-model.svg?v=3" class="m-menu__link-icon m-menu__link-icon-img" alt="Data Model">
					<span class="m-menu__link-text">
						<?=$data_model_label_data->label_name;?>
					</span>
				</a>
			</li>
		<?php endif; ?>
        <!-- end -->
    </ul>
</div>
<!-- END: Aside Menu -->
<?php if (!$selected_module && $user_role != 1) : ?>
<!-- @Nilesh@22072026 - Sidebar support CTA card (company dashboard only) -->
<!-- @Nilesh@24072026 - Hide Contact Support for Super Admin (role 1) -->
<div class="sidebar-support-section">
	<div class="sidebar-support-card">
		<div class="sidebar-support-card__top">
			<img src="<?= site_url(); ?>assets/image_used/menu/new/support-help.svg?v=4" alt="Support" class="sidebar-support-card__icon">
			<div class="sidebar-support-card__text">
				<div class="sidebar-support-card__title">Need Help?</div>
				<div class="sidebar-support-card__desc">Talk to our support team</div>
			</div>
		</div>
		<a href="<?= site_url('admin/raise/ticket'); ?>" class="btn sidebar-support-card__btn">Contact Support</a>
	</div>
</div>
<!-- end@Nilesh -->
<?php endif; ?>
</div>
<script type="text/javascript">
    (function () {
        var VIEWPORT_MARGIN = 16;

        function resetSettingsMenu(item) {
            var menu = item.querySelector(':scope > .setting-menu');
            var list = menu ? menu.querySelector(':scope > .m-menu__subnav') : null;
            if (!menu) {
                return;
            }
            menu.style.removeProperty('top');
            menu.style.removeProperty('bottom');
            menu.classList.remove('setting-menu--scroll');
            if (list) {
                list.style.removeProperty('max-height');
            }
        }

        function fitSettingsMenu(item) {
            var menu = item.querySelector(':scope > .setting-menu');
            var list = menu ? menu.querySelector(':scope > .m-menu__subnav') : null;
            if (!menu || !list || window.getComputedStyle(menu).display === 'none') {
                return;
            }

            menu.style.setProperty('top', '0px', 'important');
            menu.style.setProperty('bottom', 'auto', 'important');
            menu.classList.remove('setting-menu--scroll');
            list.style.removeProperty('max-height');

            var menuRect = menu.getBoundingClientRect();
            var overflow = menuRect.bottom - (window.innerHeight - VIEWPORT_MARGIN);
            if (overflow <= 0) {
                return;
            }

            var shift = Math.min(overflow, Math.max(0, menuRect.top - VIEWPORT_MARGIN));
            if (shift > 0) {
                menu.style.setProperty('top', (-shift) + 'px', 'important');
            }

            var listRect = list.getBoundingClientRect();
            var listOverflow = listRect.bottom - (window.innerHeight - VIEWPORT_MARGIN);
            if (listOverflow <= 1) {
                return;
            }

            menu.classList.add('setting-menu--scroll');
            list.style.setProperty('max-height', Math.max(120, listRect.height - listOverflow) + 'px', 'important');
        }

        function watchSettingsItem(item) {
            var timer = null;

            function scheduleFit() {
                var tries = 0;
                window.clearInterval(timer);
                timer = window.setInterval(function () {
                    tries += 1;
                    var menu = item.querySelector(':scope > .setting-menu');
                    var isOpen = menu && window.getComputedStyle(menu).display !== 'none';
                    if (isOpen) {
                        window.clearInterval(timer);
                        fitSettingsMenu(item);
                    } else if (tries > 20) {
                        window.clearInterval(timer);
                    }
                }, 50);
            }

            item.addEventListener('mouseenter', scheduleFit);
            item.addEventListener('mouseleave', function () {
                window.clearInterval(timer);
                resetSettingsMenu(item);
            });
            window.addEventListener('resize', function () {
                if (item.classList.contains('m-menu__item--hover')) {
                    fitSettingsMenu(item);
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            var items = document.querySelectorAll('.js-settings-flyout');
            Array.prototype.forEach.call(items, watchSettingsItem);
        });
    })();
</script>
<div class="m-grid__item m-grid__item--fluid m-wrapper">