<?php
$this->load->view("layout/header");
//$this->load->view("dashboard/dashboardmodule.css");
?>
<link rel="stylesheet" href="<?= site_url(); ?>assets/login/css/bootstrap.min.css" />
<script src="<?= site_url(); ?>assets/login/js/bootstrap.bundle.min.js"></script>
<script src="<?= site_url(); ?>assets/login/js/tailwindcss_cdn.js"></script>

<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<style>
    #image-gallery img {
        width: 100px;
        height: 100px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: border-color 0.3s;
        box-shadow: 2px 2px 5px 0px;
    }

    #image-gallery img:hover {
        border-color: blue;
    }

    #image-gallery img.selected {
        border-color: green;
    }

    .error_text {
        font-weight: 600;
        font-size: 18px;
    }

    .required_field{
        color: red;
        font-weight: 500;
        vertical-align: middle;
    }

    p {
        margin-bottom: 0 !important;
        text-align: left;
        padding: 0;
    }

    .select2-selection__clear {
        color: red !important;
        top: 40% !important;
    }

    .btn.preview:hover {
        background-color: #F8FAFC !important;
    }

    .btn-primary,
    .btn-primary:hover,
    .btn-primary:focus,
    .btn-primary:active,
    .btn-primary:visited {
        color: #fff !important;
    }

    .highlight-card img {
        display: block;
        width: 100%;
        height: auto;
    }

    .dashboard-highlights-section {
        margin-bottom: 12px;
    }

    .dashboard-insights-section {
        margin-top: 0;
    }

    /* Disabled-insights toolbar: match enabled module dropdown look */
    .dashboard-module-toolbar .btn-success {
        min-height: 38px;
        min-width: 120px;
        white-space: nowrap;
    }
    .dashboard-module-toolbar > .form-group {
        min-width: 0;
        max-width: 33.333%;
        flex: 0 1 33.333%;
    }
    .dashboard-module-toolbar .select2-container {
        width: 100% !important;
        max-width: 100%;
    }
    .dashboard-module-toolbar .select2-container .select2-selection--single {
        height: auto;
        display: block;
        overflow: hidden;
    }
    .dashboard-module-toolbar .select2-container .select2-selection--single .select2-selection__rendered {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        line-height: 1.25;
        padding: 0.65rem 3.2rem 0.65rem 1.25rem;
        position: relative;
    }
    .dashboard-module-toolbar .select2-container .select2-selection--single .select2-selection__arrow {
        height: auto;
        top: 50%;
    }
    /* @Nilesh@24082026 - Match insights-enabled module search clear (×) icon */
    .dashboard-module-toolbar .select2-container--default .select2-selection--single .select2-selection__rendered .select2-selection__clear {
        position: absolute;
        left: auto;
        right: 2.1rem;
        margin-right: 0.4rem;
        margin-top: -0.7rem;
        float: none;
        border: 0;
        font-family: "LineAwesome";
        font-size: 1.4rem;
        line-height: 1.25;
        display: inline-block;
        z-index: 2;
    }

    /* @Nilesh@22072026 - DFOS home banner full-width background + heading overlay */
    .dfos-home-banner-wrap {
        position: relative;
        width: 100%;
        display: block;
        overflow: hidden;
        border-radius: 12px;
        min-height: 100px;
        height: clamp(88px, 8vw, 140px);
        box-shadow: 0 4px 14px rgba(30, 77, 183, 0.18);
        background-color: #1E4DB7;
        background-image: url('<?= site_url(); ?>assets/image_used/dashboard/dfos-home-banner-full.png?v=5');
        background-repeat: no-repeat;
        background-size: 100% 100%;
        background-position: center center;
    }
    .dfos-home-banner-wrap .homeBannerText {
        position: absolute;
        left: 24px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 2;
        margin: 0;
        pointer-events: none;
        max-width: calc(100% - 48px);
        font-family: 'Montserrat', 'Roboto', sans-serif;
    }
    .dfos-home-banner-wrap .homeTitle {
        position: static;
        left: auto;
        top: auto;
        transform: none;
        margin: 0 !important;
        font-family: 'Montserrat', 'Roboto', sans-serif !important;
        font-size: 22px;
        line-height: 1.25;
        color: #FFFFFF;
        font-weight: 600;
        letter-spacing: -0.2px;
        text-shadow: none;
        white-space: nowrap;
    }
    .dfos-home-banner-wrap .homeSubtitle {
        margin: 6px 0 0 !important;
        font-family: 'Montserrat', 'Roboto', sans-serif !important;
        font-size: 13px;
        line-height: 1.4;
        color: rgba(255, 255, 255, 0.88);
        font-weight: 400;
        letter-spacing: 0;
        text-shadow: none;
        white-space: nowrap;
    }
    .dfos-home-banner {
        display: none;
    }
    @media (max-width: 640px) {
        .dfos-home-banner-wrap {
            min-height: 80px;
            height: 80px;
        }
        .dfos-home-banner-wrap .homeBannerText {
            left: 14px;
            max-width: calc(100% - 28px);
        }
        .dfos-home-banner-wrap .homeTitle {
            font-size: 15px;
            font-weight: 600;
            white-space: normal;
        }
        .dfos-home-banner-wrap .homeSubtitle {
            font-size: 11px;
            font-weight: 400;
            white-space: normal;
            max-width: 95%;
        }
    }

    @media (min-width: 1024px) {
        .dashboard-highlights-section {
            margin-bottom: 20px;
        }
    }


    /*@Nilesh@18032026## hide insight tab Typically, 768px is the cutoff for tablets/phones */
    @media (max-width: 768px) {
        .hide-on-mobile {
            display: none !important;
        }
    }
    /* Search and Add Module stay fully visible on a phone-width toolbar */
    @media (max-width: 767px) {
        .dashboard-insights-section .moduleSelectDiv,
        .dashboard-module-toolbar.moduleSelectDiv {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 8px;
            padding: 0 8px;
        }
        .dashboard-insights-section .moduleSelectDiv > .form-group,
        .dashboard-module-toolbar > .form-group {
            flex: 1 1 140px !important;
            width: auto !important;
            max-width: 100% !important;
            min-width: 140px !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .dashboard-insights-section .moduleSelectDiv .select2-container,
        .dashboard-module-toolbar .select2-container {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }
        .dashboard-module-toolbar > .d-flex {
            flex: 0 0 auto;
            min-width: 0;
            padding-right: 0 !important;
        }
        .dashboard-module-toolbar .btn-success,
        .dashboard-insights-section .moduleSelectDiv > a.btn.btn-success,
        .dashboard-module-toolbar .d-flex > a.btn.btn-success {
            min-width: 0 !important;
            flex: 0 0 auto;
            max-width: 100%;
            padding: 0 12px !important;
        }
    }

    /* Dashboard column fills the screen on every width. The row has no columns,
       so it was shrink-wrapping and leaving an empty gap beside the modules. */
    .m-content > .row {
        width: 100%;
        max-width: 100%;
        margin-left: 0;
        margin-right: 0;
    }
    .m-content > .row > .mt-0,
    .filter_data,
    .browser-window,
    .dashboard-insights-section,
    .dashboard-highlights-section {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        flex: 1 1 100%;
        box-sizing: border-box;
    }
    .module-content,
    .module-content .grid {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }
    .module-content .grid {
        grid-template-columns: minmax(0, 1fr);
    }
    .module-content .grid > a,
    .module-content .rounded-shadow,
    .module-content .module-section {
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }
    .module-content .module-section > div {
        min-width: 0;
        max-width: calc(100% - 80px);
        box-sizing: border-box;
    }
    .module-content .module-section p {
        width: auto !important;
        max-width: 100% !important;
    }
    @media (min-width: 768px) and (max-width: 1023px) {
        .module-content .grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .module-content .grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    @media (max-width: 992px) {
        .m-body {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            box-sizing: border-box !important;
        }
        .m-body > .m-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            float: none !important;
            box-sizing: border-box !important;
        }
        .m-body .m-content,
        .m-body .m-content > .row,
        .m-body .m-content > .row > .mt-0,
        .dfos-home-banner-wrap,
        .dashboard-insights-section,
        .filter_data,
        .browser-window,
        .module-content,
        .category-title,
        .category-title .bg-white {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }
        .dashboard-insights-section {
            margin-bottom: 12px !important;
            overflow: visible !important;
        }
    }
    @media (max-width: 767px) {
        body .m-body .m-content {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }
        .category-label {
            padding: 10px 12px;
        }
        .module-content .grid {
            padding: 12px !important;
        }
        .dashboard-highlights-section .grid {
            grid-template-columns: minmax(0, 1fr) !important;
        }
        .filter_data {
            margin-top: 16px !important;
            clear: both;
        }
    }
    @media (max-width: 767px) {
        /* newDesignJsCss sets .moduleSelectDiv to position:absolute below 640px.
           That collapses this section and paints the buttons over the first card. */
        .dashboard-insights-section .moduleSelectDiv,
        .dashboard-module-toolbar.moduleSelectDiv {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            right: auto !important;
            float: none !important;
            width: 100% !important;
            max-width: 100% !important;
            margin-top: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            visibility: visible !important;
        }
        .dashboard-insights-section {
            height: auto !important;
            overflow: visible !important;
        }
        .dashboard-insights-section .moduleSelectDiv,
        .dashboard-module-toolbar.moduleSelectDiv,
        .dashboard-module-toolbar > .d-flex {
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .dashboard-insights-section .moduleSelectDiv > .form-group,
        .dashboard-module-toolbar > .form-group,
        .dashboard-insights-section .moduleSelectDiv > a.btn,
        .dashboard-module-toolbar .d-flex > a.btn {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            flex: 1 1 auto !important;
            white-space: nowrap !important;
            justify-content: center;
            box-sizing: border-box !important;
        }
    }
    /* end */

</style>
<div class="m-content" style="padding: 0px 20px 20px 20px;">
    <div class="row">
        <div class="mt-0"> <!-- tabDiv -->
            <?php
            $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
            $user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];
            $company_id = $this->session->userdata('company_data')['company_id'];
            $color_array = array("#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73");
            // @maulik @09012025 ##userpersona
            $group_id = $this->session->userdata("is_user_logged_in")['group_id'];
            $isAddModuleAvailable = $this->UserPersona->getAccessLevelData(array(
                "group_id" => $group_id,
                "screen_slug" => 'admin_controls',
                "access_level_slug" => 'admin_controls_add_module'
            ));
            //end
            ?>
            <div class="py-[7px] lg:py-[15px] w-full">
                <div class="dfos-home-banner-wrap">
                    <!-- @Nilesh@22072026 - heading + subtitle over full-width background image -->
                    <div class="homeBannerText">
                        <p class="homeTitle">Digital Factory Operating System</p>
                        <p class="homeSubtitle">Real-time visibility. Smarter decisions. Better outcomes.</p>
                    </div>
                </div>
            </div>
            <?php
            #@mitesh@11122025#DashboardHighlights
            if($highlights)
            {
            ?>
            <div class="dashboard-highlights-section">
                <?php $count = count($highlights); 
                ?>
                <div class="grid gap-4 <?= $count == 1 ? 'grid-cols-1' : ($count == 2 ? 'grid-cols-2' : 'grid-cols-1 lg:grid-cols-3 xl:grid-cols-3') ?>">
                    <?php foreach($highlights as $item): ?>
                        <?php
                        $backgroundImage = site_url(IMAGES_UPLOAD_DISPLAY_PATH."dashboard_highlights/".$item->background_image);  
                        $buttonEnabled = $item->button_status;
                        $buttonText = $item->button_title;  
                        $buttonUrl = $item->button_url; 
                        $textColor = $item->text_color; 
                        ?>
                        <div class="relative overflow-hidden rounded shadow highlight-card">
                            <img src="<?= $backgroundImage ?>" alt="<?= htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8') ?>">
                            <div class="absolute inset-0 flex flex-col justify-between p-4">
                                <h3 class="font-extrabold" style="color:<?= $textColor ?> !important"><?= $item->title ?></h3>
                                <p style="color:<?= $textColor ?> !important"><?= $item->description ?></p>
                                <?php
                                if($buttonEnabled)
                                {
                                    ?>
                                    <a target="_blank" class="btn btn-primary mt-3" style="width: fit-content;border-radius:17px" href="<?= $buttonUrl ?>"><?=$buttonText?></a>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php
            }
            ?>
            <!-- @Nilesh@20082026 - Show insights section only if dashboard insight status is active -->
            <?php if($dashboard_insight_status == 1){ ?>
            <!-- Factory Insights -->
            <div class="bg-white w-full rounded-[5px] dashboard-insights-section <?= empty($highlights) ? 'mt-[10px] lg:mt-[5px]' : '' ?> py-[7px] lg:py-[15px]">
                <div class="">
                    <div class="flex items-center justify-between w-full ">
                        <!-- LEFT: Insights -->
                        <span class="font-semibold text-[#45464E] text-[12px] md:text-[14px] xl:text-[16px] mx-[5px] lg:mx-[10px] lg:mx-[15px] hide-on-mobile ">Insights</span>

                        <!-- RIGHT: Add Module button + Module Select dropdown -->
                        <div class="col-4 float-right mb-[0px] pr-[0px] d-flex gap-3 moduleSelectDiv">
                            <?php
                            $showAddModuleButton = false;
                            $selectModuleClass = "col-md-12";
                            $parentDivClass = "col-2";
                            if ($user_role == 2 || ($group_id && $isAddModuleAvailable && $user_role == 7)) {
                                $showAddModuleButton = true;
                                $selectModuleClass = "col-md-8";
                                $parentDivClass = "col-4";
                            }
                            if ($showAddModuleButton) : ?>
                                <a href="javascript:void(0)"
                                    class="btn btn-success d-flex items-center"
                                    data-toggle="modal" data-target="#newModule"
                                    style="color:#fff; min-width:120px;">
                                    <img src="<?= site_url(); ?>assets/image_used/addiconwhite.svg"
                                        style="width:14px; height:20px; margin-right:8px;">
                                    Add Module
                                </a>

                                <div class="modal fade" id="newModule" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document" style="max-width:500px;">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"> Add Module </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times; </span> </button>
                                            </div>
                                            <!-- Modal content -->
                                            <div class="modal-body">
                                                <form class="m-form m-form--fit m-form--label-align-right module-add-form" id="datanew" method="post" action="<?= site_url(); ?>admin/dashboard/module_add" enctype="multipart/form-data">
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                    <input type="hidden" name="company_id" value="<?= $company_id; ?>">

                                                    <div class="m-portlet__body">
                                                        <!-- <input type="hidden" name="module_type" id="module_name" value="<?= $value->module_type; ?>"> -->
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="example-email-input" class="form-label">
                                                                        Module Name <span class="required_field">*</span> <!-- @maulik@20092024 - add * to show required field -->
                                                                    </label>
                                                                    <input placeholder="Enter Module Name" class="form-control m-input" type="text" value="" name="module_name" required="" autocomplete="off">
                                                                    <p class="module-add-error" role="alert" aria-live="polite"></p>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <?php
                                                                    if ($value->module_department) {
                                                                    ?>
                                                                        <input type="hidden" name="module_department" value="<?= $value->module_department; ?>">
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                    <label for="example-email-input" class="form-label">
                                                                        Module Type <span class="required_field">*</span>
                                                                    </label>
                                                                    <select placeholder="Select Module Type" class="form-control m-input DynamicSelect" name="module_type" style="width: 100%;" required>
                                                                        <option value="" selected disabled>Select Module Type</option>
                                                                        <?php foreach ($moduletype_list  as $key => $value) { ?>
                                                                            <option value="<?= $value->module_name ?>"><?= $value->display_module_name ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- //@mitesh@08122025#AddModule-ShowModuleDepartmentInPopup -->
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="example-email-input" class="form-label">
                                                                        Module Department <span class="required_field">*</span>
                                                                    </label>
                                                                    <select placeholder="Select Module Department" class="form-control m-input DynamicSelect" name="module_department" style="width: 100%;" required>
                                                                        <option value="" selected disabled>Select Module Department</option>
                                                                        <?php foreach ($departments  as $key => $value) { ?>
                                                                            <option value="<?= $value->id ?>"><?= $value->master_name ?></option>
                                                                        <?php } ?>
                                                                        <option value="0">Others</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <?php if ($value->module_type == "form_via_form") : ?>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-list">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="is_aggregator">Is Aggregator Module
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                        <!-- @maulik@01012025 ## new ui for module image selection -->
                                                        <div class="row mt-2">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="example-text-input" class="form-label">
                                                                        Module Image <span class="required_field">*</span>
                                                                    </label>
                                                                    <input type="hidden" name="module_image" class="module_image" value="">
                                                                    <div>
                                                                        <button type="button" class="btn btn-success select-image-btn">Select Image</button>
                                                                    </div>
                                                                    <div class="image-preview-container" style="margin-top: 10px;">
                                                                        <img src="" class="selected-image-preview" style="max-width: 85px; display:none;" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="form-label">Select color</label>
                                                                    <input class="form-control m-input module_bgcolor col-md-6 p-0" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--@end-->
                                                    </div>
                                                    <div class="m-portlet__foot m-portlet__foot--fit">
                                                        <div class="m-form__actions">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <button type="button" title="Preview Image" style="width: 145px; color:#6C7D91; display:none;" class="btn btn-add preview" data-toggle="modal" data-target="#exampleModal">Preview Image</button>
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
                                </div>
                            <?php endif; ?>

                            <div class="form-group mb-0" style="width: 100%;padding-right: 9px;">
                                <select class="name form-control" id="moduleSelect" style="width: 100%;">
                                    <option></option>
                                    <?php foreach ($all_data->modules as $categoryId => $modules) : ?>
                                        <?php foreach ($modules->category_modules as $module) : ?>
                                            <option data-category-id="<?= $modules->module_category_id ?>" value="<?= $module->module_id; ?>">
                                                <?= $module->module_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full mt-[7px] lg:mt-[0px] mb-[10px] lg:mb-[0px] px-[5px] lg:px-[10px] hrLine">
                    <hr class="border-[1px] border-solid border-[#E2E6EB]" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mx-[10px] hide-on-mobile">
                    <div class="border-[1px] border-solid border-[#DFE4F0] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[5px]">
                        <img src="<?= site_url() ?>/assets/css/images/User.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p
                                    class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?= ($dashboard_data->connected_user ?? 0); ?>
                                </p>
                                <p
                                    class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                                    <!-- <span class="text-[#06B43E]">^ 5.39% </span>period of change -->
                                </p>
                            </div>
                            <p
                                class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                                Connected Users
                            </p>
                        </div>
                    </div>
                    <div class="border-[1px] border-solid border-[#DFE4F0] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                        <img src="<?= site_url() ?>/assets/css/images/machines.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p
                                    class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?= ($dashboard_data->connected_location ?? 0); ?>
                                </p>
                                <p
                                    class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                                    <!-- <span class="text-[#06B43E]">^ 5.39% </span>period of change -->
                                </p>
                            </div>
                            <p
                                class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                                Connected Machine<?= ($dashboard_data->connected_location > 1 ? 's' : ''); ?>
                            </p>
                        </div>
                    </div>
                    <div class="border-[1px] border-solid border-[#DFE4F0] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                        <img src="<?= site_url() ?>/assets/css/images/material.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p
                                    class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?= ($dashboard_data->connected_material ?? 0); ?>
                                </p>
                                <p
                                    class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                                </p>
                            </div>
                            <p
                                class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                                Connected Material<?= ($dashboard_data->connected_material > 1 ? 's' : ''); ?>
                            </p>
                        </div>
                    </div>
                    <div class="border-[1px] border-solid border-[#DFE4F0] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                        <img src="<?= site_url() ?>/assets/css/images/process.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p
                                    class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?= ($dashboard_data->connected_process ?? 0); ?>
                                </p>
                                <p
                                    class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                                    <!-- <span class="text-[#06B43E]">^ 5.39% </span>period of change -->
                                </p>
                            </div>
                            <p
                                class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                                Connected Process<?= ($dashboard_data->connected_process > 1 ? 'es' : ''); ?>
                            </p>
                        </div>
                    </div>
                    <!-- <div class="border-[1px] border-solid border-[#DFE4F0] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                        <img src="<?= site_url() ?>assets/css/images/material.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?= ($dashboard_data->live_app_count ?? 0); ?>
                                </p>
                                <p class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]"></p>
                            </div>
                            <p class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                                Live App<?= ($dashboard_data->live_app_count > 1 ? 's' : ''); ?>
                            </p>
                        </div>
                    </div> -->
                </div>
            </div>
            <?php }else{ ?>
            <div class="bg-white w-full rounded-[5px] dashboard-insights-section <?= empty($highlights) ? 'mt-[10px] lg:mt-[5px]' : '' ?> py-[7px] lg:py-[15px]">
                <div class="">
                    <div class="flex items-center justify-between w-full dashboard-module-toolbar moduleSelectDiv">
                        <!-- LEFT: Search Module -->
                        <div class="form-group mb-0" style="width: 33.333%; padding-left: 9px; padding-right: 9px;">
                            <select class="name form-control" id="moduleSelect" style="width: 100%;">
                                <option></option>
                                <?php foreach ($all_data->modules as $categoryId => $modules) : ?>
                                    <?php foreach ($modules->category_modules as $module) : ?>
                                        <option data-category-id="<?= $modules->module_category_id ?>" value="<?= $module->module_id; ?>">
                                            <?= $module->module_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- RIGHT: Add Module button -->
                        <div class="d-flex align-items-center pr-[9px]">
                            <?php
                            $showAddModuleButton = false;
                            $selectModuleClass = "col-md-12";
                            $parentDivClass = "col-2";
                            if ($user_role == 2 || ($group_id && $isAddModuleAvailable && $user_role == 7)) {
                                $showAddModuleButton = true;
                                $selectModuleClass = "col-md-8";
                                $parentDivClass = "col-4";
                            }
                            if ($showAddModuleButton) : ?>
                                <a href="javascript:void(0)"
                                    class="btn btn-success d-flex items-center"
                                    data-toggle="modal" data-target="#newModule"
                                    style="color:#fff; min-width:120px;">
                                    <img src="<?= site_url(); ?>assets/image_used/addiconwhite.svg"
                                        style="width:14px; height:20px; margin-right:8px;">
                                    Add Module
                                </a>

                                <div class="modal fade" id="newModule" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document" style="max-width:500px;">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"> Add Module </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times; </span> </button>
                                            </div>
                                            <!-- Modal content -->
                                            <div class="modal-body">
                                                <form class="m-form m-form--fit m-form--label-align-right module-add-form" id="datanew" method="post" action="<?= site_url(); ?>admin/dashboard/module_add" enctype="multipart/form-data">
                                                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                                    <input type="hidden" name="company_id" value="<?= $company_id; ?>">

                                                    <div class="m-portlet__body">
                                                        <!-- <input type="hidden" name="module_type" id="module_name" value="<?= $value->module_type; ?>"> -->
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="example-email-input" class="form-label">
                                                                        Module Name <span class="required_field">*</span> <!-- @maulik@20092024 - add * to show required field -->
                                                                    </label>
                                                                    <input placeholder="Enter Module Name" class="form-control m-input" type="text" value="" name="module_name" required="" autocomplete="off">
                                                                    <p class="module-add-error" role="alert" aria-live="polite"></p>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <?php
                                                                    if ($value->module_department) {
                                                                    ?>
                                                                        <input type="hidden" name="module_department" value="<?= $value->module_department; ?>">
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                    <label for="example-email-input" class="form-label">
                                                                        Module Type <span class="required_field">*</span>
                                                                    </label>
                                                                    <select placeholder="Select Module Type" class="form-control m-input DynamicSelect" name="module_type" style="width: 100%;" required>
                                                                        <option value="" selected disabled>Select Module Type</option>
                                                                        <?php foreach ($moduletype_list  as $key => $value) { ?>
                                                                            <option value="<?= $value->module_name ?>"><?= $value->display_module_name ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- //@mitesh@08122025#AddModule-ShowModuleDepartmentInPopup -->
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="example-email-input" class="form-label">
                                                                        Module Department <span class="required_field">*</span>
                                                                    </label>
                                                                    <select placeholder="Select Module Department" class="form-control m-input DynamicSelect" name="module_department" style="width: 100%;" required>
                                                                        <option value="" selected disabled>Select Module Department</option>
                                                                        <?php foreach ($departments  as $key => $value) { ?>
                                                                            <option value="<?= $value->id ?>"><?= $value->master_name ?></option>
                                                                        <?php } ?>
                                                                        <option value="0">Others</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <?php if ($value->module_type == "form_via_form") : ?>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-list">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="is_aggregator">Is Aggregator Module
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                        <!-- @maulik@01012025 ## new ui for module image selection -->
                                                        <div class="row mt-2">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="example-text-input" class="form-label">
                                                                        Module Image <span class="required_field">*</span>
                                                                    </label>
                                                                    <input type="hidden" name="module_image" class="module_image" value="">
                                                                    <div>
                                                                        <button type="button" class="btn btn-success select-image-btn">Select Image</button>
                                                                    </div>
                                                                    <div class="image-preview-container" style="margin-top: 10px;">
                                                                        <img src="" class="selected-image-preview" style="max-width: 85px; display:none;" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="form-label">Select color</label>
                                                                    <input class="form-control m-input module_bgcolor col-md-6 p-0" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--@end-->
                                                    </div>
                                                    <div class="m-portlet__foot m-portlet__foot--fit">
                                                        <div class="m-form__actions">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <button type="button" title="Preview Image" style="width: 145px; color:#6C7D91; display:none;" class="btn btn-add preview" data-toggle="modal" data-target="#exampleModal">Preview Image</button>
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
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
            <!-- end@Nilesh@20082026 -->
            <div class="filter_data">
                <?php $this->load->view("dashboard/2025/dashboard_moduleselection_filter"); ?>
            </div>
        </div>
    </div>
</div>

<!-- @gunjan@17122024 - Image Preview popup -->
<div id="exampleModal" class="modal">
    <div class="modal-dialog" style="max-width: 400px;">
        <!-- Modal content -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= $mrow->display_module_name; ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="relative mb1 mx-auto" style="width: 82px; height: 120px;margin-top: 15px;">
                    <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="javascript:void(0)" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7); position:relative;">
                        <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;background-color: <?= isset($edit_data->module_bgcolor) ? $edit_data->module_bgcolor : '#000000' ?>;padding-left: 16px;width: 82px;height: 82px;border-radius: 12px;font-size: 48px;box-shadow:0 6px 6px rgba(0, 0, 0, 0.7);" id="previewBackground">
                            <div>
                                <img src="" id="imgPreview" style="width: 50px;margin-right: 18px;">
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- @end -->


<!-- @maulik@07012025 - new change regarding company selection -->
<!-- Modal for Image Gallery -->
<div id="image-gallery-modal" style="display: none; position: fixed; top: 10%; left: 50%; transform: translate(-50%, 0); background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); z-index: 1000001;">
    <div class="modal-header">
        <h5 class="modal-title">Select Image</h5>
        <button id="close-btn" type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body module-temp-img-model" id="modal-body" style="height: 450px; overflow-y:auto;width: 650px;">
        <div style="display: flex; flex-wrap: wrap; gap: 10px;" id="image-gallery">
            <?php

            //@kiran@15072025 - 391176 - Improvement - Default module image to be shown in select image while module creation // Always show default images first
            // $default_images = array(
            //     "assets/image_used/module_icons/static_icon_checklist.png",
            //     "assets/image_used/module_icons/static_icon_file.png"
            // );
            // foreach ($default_images as $default_image) {
            //     echo '<img src="' . site_url() . $default_image . '" alt="' . basename($default_image) . '" class="gallery-image" />';
            // }
            //end@kiran@15072025
            
            //@kiran@08122025 - Import new icons in static icons directory
            if(!empty($static_icons)) {
                foreach ($static_icons as $icon) {
                    echo '<img src="' . site_url() . $icon['path'] . '" alt="' . $icon['filename'] . '" class="gallery-image" data-filename="' . $icon['filename'] . '" />';
                }
            }
            //end

            $current_company_id = $company_id;
            // echo '<pre>';print_r($current_company_id);
            // $directory = './uploads/module_logos/';
            $directory = './uploads/' . $current_company_id . '/module_logos/';
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'svg'];
            if (is_dir($directory)) {
                $images = array_filter(scandir($directory), function ($file) use ($directory, $allowedExtensions) {
                    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    return in_array($extension, $allowedExtensions) && is_file($directory . $file);
                });
                if ($images) {
                    foreach ($images as $image) {
                        // echo '<img src="' . site_url() . 'uploads/module_logos/' . $image . '" alt="' . $image . '" class="gallery-image" />';
                        echo '<img src="' . site_url() . 'uploads/' . $current_company_id . '/module_logos/' . $image . '" alt="' . $image . '" class="gallery-image" />';
                    }
                } else {
                    echo '<div>
                            <h5 class="error_text">No image found. Kindly connect with account / company administrator to get the images in list.</h5>
                        </div>';
                }
            }
            ?>
        </div>
    </div>
    <!-- <div class="modal-footer">
        <button type="button" id="close-modal-btn" style="margin-top: 10px;" class="btn btn-secondary">Close</button>
    </div> -->
</div>
<div id="overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 999;"></div>
<!-- end@maulik -->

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
<?php $this->load->view("layout/newDesignJsCss"); ?>
<style>
    .btn:hover {
        background-color: none !important;
    }

    @media (max-width: 767px) {
        .module-temp-img-model{
            width: 350px !important;
        }
    }
</style>

<script type="text/javascript">
    //$(document).on("keyup", ".search_txt", function() {
    $(document).on("change", "#moduleSelect", function() {
        var search_data = $("#moduleSelect").val();
        $.ajax({
            type: 'POST',
            beforeSend: function() {
                $('#loading_ajax').show();
            },
            url: site_url + "admin/DashboardController/dashboardModuleNewDesign",
            data: {
                filter: true,
                search_data: search_data
            },
            global: false,
            success: function(response) {
                $(".filter_data").html(response);

                // After AJAX completes:
                //initializeTabs();
                //bindTabClick();
                hideShowModules();

                $('#loading_ajax').hide();
            },
            complete: function() {
                $('#loading_ajax').hide();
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
</script>
<script type="text/javascript">
    $(document).on("click", function(event) {
        //console.log("ready!");
        var x = document.getElementById("dropdown-content");
        var el = document.getElementById("codedata") ? document.getElementById("codedata").value : '';
        var id = document.getElementById("datacode");

        if (x && x.style.display === "block") {
            if (el == '0') {
                document.getElementById("codedata").value = '1';
            } else if (el == '1') {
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
    $(".show-loader").click(function() {
        $('#loading_ajax').show();
    });
    $("#moduleSelect").select2({
        placeholder: "Search Module", // Placeholder text
        allowClear: true // Enables clear option
    });
</script>
<!-- end@maulik -->

<script>
    // Show preview when image is selected
    $(document).on("change", "#imgInput", function() {
        $(".preview").show();
        var bgColor = $("#module_bgcolor").val();

        if (this.files && this.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#imgPreview').attr('src', e.target.result);
            };

            reader.readAsDataURL(this.files[0]);
            $("#previewBackground").css("background", bgColor);
        }
    });

    // Show preview when background color changes
    $(".module_bgcolor").change(function() {
        // $(".preview").show();
        $(".preview").show();
        var bgColor = $(this).val();
        var previewImage = $("#imgInput").val();

        $("#previewBackground").css("background", this.value);

        if (previewImage == '' && previewImage == undefined) {
            var path = $(".selected-image-preview").attr("src");
            $('#imgPreview').attr('src', path);
        }
    });

    // Hide preview and reset on modal close
    $('.modal').on('hidden.bs.modal', function() {
        // $(".preview").hide();
        $('#imgInput').val(''); // Reset file input
        // $('#imgPreview').attr('src', ''); // Clear preview
        // $("#previewBackground").css("background", ''); // Reset background color
    });
</script>


<!-- @maulik@01012025 - ## select and upload images from image gallary -->
<script type="text/javascript">
    document.addEventListener('click', function(event) {
        // Check if a select-image-btn was clicked
        if (event.target.classList.contains('select-image-btn')) {
            // Get the parent form group to scope the operation
            const parentGroup = event.target.closest('.form-group');
            const hiddenInput = parentGroup.querySelector('.module_image');
            const previewImage = parentGroup.querySelector('.selected-image-preview');

            // Open the modal
            document.getElementById('image-gallery-modal').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';

            // Set height=auto if no image is available
            if (document.querySelectorAll('.gallery-image').length === 0) {
                document.getElementById('modal-body').style.height = 'auto';
            }

            // Attach click events to gallery images
            const imageElements = document.querySelectorAll('.gallery-image');
            imageElements.forEach(img => {
                img.addEventListener('click', function() {
                    // console.log('Image selected!',img);

                    // Highlight the selected image
                    document.querySelectorAll('.gallery-image').forEach(i => i.classList.remove('selected'));
                    this.classList.add('selected');

                    // Update the hidden input value and preview for the current module group
                    const selectedImage = this.getAttribute('alt');
                    hiddenInput.value = selectedImage;
                    previewImage.src = this.src;
                    previewImage.style.display = 'block';

                    // Close the modal
                    document.getElementById('image-gallery-modal').style.display = 'none';
                    document.getElementById('overlay').style.display = 'none';

                    // Optional additional logic
                    $('.selected-image-preview').show();
                    var imagePath = img.src;
                    // console.log('imagePath',imagePath)
                    $('#imgPreview').attr('src', imagePath);

                    // var bgColor = $(".module_bgcolor").val();
                    // $("#previewBackground").css("background", bgColor);
                    $(".preview").show();
                });
            });
        }
    });

    document.getElementById('close-btn').addEventListener('click', function() {
        document.getElementById('image-gallery-modal').style.display = 'none';
        document.getElementById('overlay').style.display = 'none';
    });
</script>
<!-- end@maulik -->


<style>
    .module-add-error {
        display: none;
        margin: 6px 0 0;
        color: #EF4444;
        font-size: 13px;
        font-weight: 500;
    }
    .module-add-form .form-control.is-invalid {
        border-color: #EF4444 !important;
    }
</style>
<script type="text/javascript">
    // On form submit
    function showModuleAddError(form, message) {
        form.find('.module-add-error').text(message).show();
        form.find('[name="module_name"]').addClass('is-invalid');
    }

    function clearModuleAddError(form) {
        form.find('.module-add-error').hide().text('');
        form.find('[name="module_name"]').removeClass('is-invalid');
    }

    $(document).on('input', '#datanew [name="module_name"]', function () {
        clearModuleAddError($(this).closest('form'));
    });

    $(document).on("submit", "#datanew", function (e) {
        e.preventDefault();

        var form = $(this);
        var submitButton = form.find('button.btn-success').not('.select-image-btn');
        var moduleName = $.trim(form.find('[name="module_name"]').val());

        if (moduleName === '') {
            showModuleAddError(form, 'Module Name is required.');
            return;
        }
        clearModuleAddError(form);

        $.ajax({
            url: form.attr("action"),
            type: "POST",
            data: form.serialize(),
            dataType: "json",

            beforeSend: function () {
                submitButton.prop("disabled", true).text("Processing...");
            },

            success: function (res) {
                if (res.status === true) {
                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: res.message,
                        timer: 1800
                    }).then(function () {
                        location.reload();
                    });
                    return;
                }
                showModuleAddError(form, res.message || 'Unable to save module.');
            },

            error: function () {
                showModuleAddError(form, 'Unable to submit form.');
            },

            complete: function () {
                submitButton.prop("disabled", false).text("Submit");
            }
        });
    });

    $(document).ready(function() {
        // $('.module-add-form').on('submit', function(e) {
        //     // Find the image with a non-empty src attribute
        //     var imageSrc = $('#imgPreview').attr('src');
        //     // Check if an image is selected
        //     if (!imageSrc) {
        //         // Prevent form submission
        //         Swal.fire({
        //             title: 'Error!',
        //             text: 'Please select module image',
        //             icon: 'error',
        //         });
        //         e.preventDefault(); // Stop the form from submitting
        //     }
        // });
        bindTabClick();
    });

    function bindTabClick() {
        $('.tab').on('click', function() {
            let target = $(this).data('target');
            let offset = -145; // adjust this value (negative = scroll up)

            if ($(target).length) {
                $('html, body').animate({
                    scrollTop: $(target).offset().top + offset
                }, 400);
            }
            toggleScrollButtons();
        });
    }
</script>

<script type="text/javascript">
    function initializeTabs() {
        const tabContainer = document.querySelector('.tab-container');
        const tabBarWrapper = document.querySelector('.tab-bar-wrapper');
        const tabBar = document.querySelector('.tab-bar');
        const scrollLeftBtn = document.querySelector('.scroll-left');
        const scrollRightBtn = document.querySelector('.scroll-right');

        if (!tabBarWrapper || !tabBar || !scrollLeftBtn || !scrollRightBtn) {
            return;
        }

        // Configuration
        const MIN_TAB_WIDTH = 120; // Minimum width for inactive tabs
        const ACTIVE_TAB_PADDING = 10; // Extra padding for active tab

        // Initialize tabs
        function setupTabs() {
            const tabs = document.querySelectorAll('.tab');
            let activeTab = document.querySelector('.tab.active');

            // Set initial widths
            updateTabWidths();

            // Set up click handlers
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // If the clicked tab is already active, do nothing
                    if (this.classList.contains('active')) {
                        return; // Don't do anything if clicking active tab
                    }

                    // Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));

                    // Add active class to clicked tab
                    this.classList.add('active');
                    activeTab = this;

                    // Update tab widths
                    updateTabWidths();

                    // Ensure active tab is visible
                    scrollToActiveTab();
                });
            });

            // Set up scroll buttons
            scrollLeftBtn.addEventListener('click', scrollLeft);
            scrollRightBtn.addEventListener('click', scrollRight);

            // Handle window resize
            window.addEventListener('resize', function() {
                updateTabWidths();
                checkScrollButtons();
            });

            // Initial check for scroll buttons
            checkScrollButtons();
        }

        // Update tab widths based on active state
        function updateTabWidths() {
            const tabs = document.querySelectorAll('.tab');
            const activeTab = document.querySelector('.tab.active');
            //console.log('Active Tab:', activeTab);
            //console.log('Active Tab Width:', activeTab ? activeTab.offsetWidth : 'N/A');

            // Calculate total width needed for all tabs at natural width
            let totalWidthNeeded = 0;

            // First pass to get the natural width of the active tab
            tabs.forEach(tab => {
                tab.style.width = '';
                tab.style.flexShrink = '0';
                //console.log('InActive Tab Width:', tab.offsetWidth);
                // Measure width
                const tabWidth = tab.offsetWidth;
                totalWidthNeeded += tabWidth;

            });

            //console.log('Total Width Needed:', totalWidthNeeded);
            // Check if all tabs fit in the container
            const containerWidth = tabBarWrapper.clientWidth;
            //console.log('Container Width:', containerWidth);

            const activeTabWidth = activeTab.offsetWidth + ACTIVE_TAB_PADDING;

            // Second pass to set widths
            tabs.forEach(tab => {
                if (tab === activeTab) {
                    tab.style.width = `${activeTabWidth}px`;
                    tab.style.minWidth = `${activeTabWidth}px`;
                } else {
                    tab.style.width = totalWidthNeeded > containerWidth ? `${MIN_TAB_WIDTH}px` : 'auto';
                    tab.style.minWidth = `${MIN_TAB_WIDTH}px`;
                }
                tab.style.flexShrink = '1';
            });
        }

        // Scroll to make active tab visible
        function scrollToActiveTab() {
            const activeTab = document.querySelector('.tab.active');
            if (!activeTab) return;

            const tabBarRect = tabBar.getBoundingClientRect();
            const tabRect = activeTab.getBoundingClientRect();

            // Check if tab is not fully visible
            if (tabRect.left < tabBarRect.left) {
                // Tab is off-screen to the left
                tabBar.scrollLeft -= (tabBarRect.left - tabRect.left);
            } else if (tabRect.right > tabBarRect.right) {
                // Tab is off-screen to the right
                tabBar.scrollLeft += (tabRect.right - tabBarRect.right);
            }

            checkScrollButtons();
        }

        // Scroll left
        function scrollLeft() {
            tabBar.scrollBy({
                left: -200,
                behavior: 'smooth'
            });
            setTimeout(checkScrollButtons, 300);
        }

        // Scroll right
        function scrollRight() {
            tabBar.scrollBy({
                left: 200,
                behavior: 'smooth'
            });
            setTimeout(checkScrollButtons, 300);
        }

        // Check if scroll buttons should be enabled/disabled
        function checkScrollButtons() {
            const scrollLeft = tabBar.scrollLeft;
            const scrollWidth = tabBar.scrollWidth;
            const clientWidth = tabBar.clientWidth;

            scrollLeftBtn.disabled = scrollLeft <= 0;
            scrollRightBtn.disabled = scrollLeft >= (scrollWidth - clientWidth);
        }

        // Function to switch tabs
        function switchTab(tabElement) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });

            // Deactivate all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });

            // Activate selected tab
            tabElement.classList.add('active');

            // Show corresponding content
            const tabId = tabElement.getAttribute('data-tab');
            const content = document.getElementById(tabId);
            if (content) {
                content.classList.add('active');
            }

            updateTabWidths();
        }

        // Initialize tab click handlers
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                switchTab(this);
            });
        });

        // Initialize everything
        setupTabs();
    }
    // Initial load
    document.addEventListener('DOMContentLoaded', initializeTabs);
</script>

<script>
    $(document).ready(function() {
        //hideShowModules();
    });

    function hideShowModules() {
        let maxModuleTobeShown = 12;
        $('.category-label .btn-show-more').click(function () {

            let categoryDiv = $(this).closest('.category-label').next('div');
            let modules = categoryDiv.find('a[module-name-attr]'); // full module card

            if (!$(this).data('expanded')) {

                // *** SHOW ALL ***
                modules.show();

                $(this).html(`
                    Show Less <span class="arrow-icon transition-transform duration-300" style="transform: rotate(180deg)">▼</span>
                `);
                $(this).data('expanded', true);

            } else {

                // *** SHOW FIRST 12 & HIDE OTHERS ***
                modules.slice(maxModuleTobeShown).hide();

                $(this).html(`
                    Show More <span class="arrow-icon transition-transform duration-300">▼</span>
                `);
                $(this).data('expanded', false);
            }
        });

        // On page load -> hide all after 12
        $('.bg-white').each(function() {
            $(this).find('a[module-name-attr]').slice(maxModuleTobeShown).hide(); // hide full module box
        });
    }
</script>