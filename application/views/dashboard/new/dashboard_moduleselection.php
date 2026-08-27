<?php
$this->load->view("layout/header");
//$this->load->view("dashboard/dashboardmodule.css");
?>
<link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"
></script>
<script src="https://cdn.tailwindcss.com"></script>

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
    .error_text{
        font-weight: 600;
        font-size: 18px;
    }
    p{ margin-bottom: 0 !important; text-align: left; padding: 0; }
    .select2-selection__clear { color: red !important; top: 40% !important; }
    .btn.preview:hover {
        background-color: #F8FAFC !important;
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
            <!-- Factory Insights -->
            <div class="bg-white w-full rounded-[5px] mt-[10px] lg:mt-[5px] py-[7px] lg:py-[15px]">
                <div class="">
                    <div class="flex items-center justify-between w-full">
                        <!-- LEFT: Insights -->
                        <span class="font-semibold text-[#45464E] text-[12px] md:text-[14px] xl:text-[16px] mx-[5px] lg:mx-[10px] lg:mx-[15px]">Insights</span>

                        <!-- RIGHT: Add Module button + Module Select dropdown -->
                        <div class="col-4 pl-0 float-right mb-[0px] pr-[0px] d-flex gap-3">
                            <?php 
                            $showAddModuleButton = false; 
                            $selectModuleClass = "col-md-12"; 
                            $parentDivClass = "col-2"; 
                            if ($user_role == 2 || ($group_id && $isAddModuleAvailable && $user_role == 7)) 
                            { 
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
                                                                        Module Name <span style="color: red; font-weight:700;">*</span> <!-- @maulik@20092024 - add * to show required field -->
                                                                    </label>
                                                                    <input placeholder="Enter Module Name" class="form-control m-input" type="text" value="" name="module_name" required="" autocomplete="off">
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
                                                                        Module Type
                                                                    </label>
                                                                    <select placeholder="Module Type" class="form-control m-input DynamicSelect" name="module_type" style="width: 100%;">
                                                                        <?php foreach ($moduletype_list  as $key => $value) { ?>
                                                                            <option value="<?= $value->module_name ?>"><?= $value->display_module_name ?></option>
                                                                        <?php } ?>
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
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="example-text-input" class="form-label">
                                                                        Module Image <span style="color: red; font-weight:700;">*</span>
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
                                                        </div>
                                                        <!-- end@maulik -->
                                                        <!--@gunjan@11062024-add background color for module section -->
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label class="form-label">Select color</label>
                                                                    <input class="form-control m-input module_bgcolor col-md-1 p-0" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--@end-->
                                                    </div>
                                                    <div class="m-portlet__foot m-portlet__foot--fit">
                                                        <div class="m-form__actions">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <button type="button" title="Preview Image" style="width: 145px; color:#6C7D91; display:none;" class="btn btn-add preview" data-toggle="modal" data-target="#exampleModal" >Preview Image</button>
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
                                    <?php foreach ($moduleList as $module) : ?>
                                        <option value="<?= $module->module_name; ?>">
                                            <?= $module->module_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="w-full mt-[7px] lg:mt-[0px] mb-[10px] lg:mb-[0px] px-[5px] lg:px-[10px]">
                    <hr class="border-[1px] border-solid border-[#E2E6EB]" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mx-[10px]">
                    <div class="border-[1px] border-solid border-[#F1F3F9] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[5px]">
                        <img src="<?= site_url()?>/assets/css/images/User.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p
                                    class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?=($dashboard_data->connected_user ?? 0);?>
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
                    <div class="border-[1px] border-solid border-[#F1F3F9] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                        <img src="<?= site_url()?>/assets/css/images/machines.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p
                                    class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?=($dashboard_data->connected_location ?? 0);?>
                                </p>
                                <p
                                    class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                                    <!-- <span class="text-[#06B43E]">^ 5.39% </span>period of change -->
                                </p>
                            </div>
                            <p
                                class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                                Connected Machine<?=($dashboard_data->connected_location > 1 ? 's' : '');?>
                            </p>
                        </div>
                    </div>
                    <div class="border-[1px] border-solid border-[#F1F3F9] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                        <img src="<?= site_url()?>/assets/css/images/material.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p
                                    class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?=($dashboard_data->connected_material ?? 0);?>
                                </p>
                                <p
                                    class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                                    <!-- <span class="text-[#06B43E]">^ 5.39% </span>period of change -->
                                </p>
                            </div>
                            <p
                                class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                                Connected Material<?=($dashboard_data->connected_material > 1 ? 's' : '');?>
                            </p>
                        </div>
                    </div>
                    <div class="border-[1px] border-solid border-[#F1F3F9] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                        <img src="<?= site_url()?>/assets/css/images/process.svg" alt="" />
                        <div class="">
                            <div class="flex ml-[10px]">
                                <p
                                    class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                                    <?=($dashboard_data->connected_process ?? 0);?>
                                </p>
                                <p
                                    class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                                    <!-- <span class="text-[#06B43E]">^ 5.39% </span>period of change -->
                                </p>
                            </div>
                            <p
                                class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                                Connected Process<?=($dashboard_data->connected_process > 1 ? 'es' : '');?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="filter_data">
                <?php $this->load->view("dashboard/new/dashboard_moduleselection_filter"); ?>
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
            $default_images = array(
                "assets/image_used/module_icons/static_icon_checklist.png",
                "assets/image_used/module_icons/static_icon_file.png"
            );
            foreach ($default_images as $default_image) {
                echo '<img src="' . site_url() . $default_image . '" alt="' . basename($default_image) . '" class="gallery-image" />';
            }
            //end@kiran@15072025
            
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
                if($images){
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
<?php $this->load->view("layout/newDesignJsCss");?>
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
                search_data: search_data,
                module_list_api_result: '<?= htmlspecialchars(json_encode($module_list_api_result), ENT_QUOTES) ?>',
            },
            global: false,
            success: function(response) {
                $(".filter_data").html(response);

                // After AJAX completes:
                initializeTabs();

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
        placeholder: "Select Module", // Placeholder text
        allowClear: true // Enables clear option
    });
</script>
<!-- end@maulik -->

<script>

//@gunjan@16122024@ code added to preview background color and module image while adding
    // $("#imgInput").change(function(){ alert("dd");
    //         $(".preview").show();
    //         var bgColor = $("#module_bgcolor").val(); 
            
	// 		if (this.files && this.files[0]) {

	// 			var reader = new FileReader();

	// 			reader.onload = function (e) {
	// 				$('#imgPreview').attr('src', e.target.result);
	// 			}
    //             reader.readAsDataURL(this.files[0]);
    //             $("#previewBackground")
    //                 .css("background", this.value); 
	// 		}
	// 	});

    //     $("#module_bgcolor").change(function(){ 
    //         $(".preview").show();
    //         var previewImage = $("#imgInput").val(); 
	// 		$("#previewBackground")
    //                 .css("background", this.value); 
    //         if(previewImage=='')
    //         {
    //             // var previewImage = $("#oldmodule_image").val(); 
    //             // var path = '<?= site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id ?>'+'/module-images/' +previewImage; 
    //             var path = $("#imageValue").val(); 
    //             $('#imgPreview').attr('src', path);
    //         }
    //     });

    //     // When the modal is closed, hide the preview button
    //     $('.modal').on('hidden.bs.modal', function () { 
    //         $(".preview").hide(); // Hides the preview button
    //     });

    // Show preview when image is selected
$(document).on("change", "#imgInput", function () {
    $(".preview").show();
    var bgColor = $("#module_bgcolor").val();

    if (this.files && this.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#imgPreview').attr('src', e.target.result);
        };

        reader.readAsDataURL(this.files[0]);
        $("#previewBackground").css("background", bgColor); 
    }
});

// Show preview when background color changes
$(".module_bgcolor").change(function () {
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
$('.modal').on('hidden.bs.modal', function () { 
    // $(".preview").hide();
    $('#imgInput').val(''); // Reset file input
    // $('#imgPreview').attr('src', ''); // Clear preview
    // $("#previewBackground").css("background", ''); // Reset background color
});
    </script>


<!-- @maulik@01012025 - ## select and upload images from image gallary -->
<script type="text/javascript">

    document.addEventListener('click', function (event) {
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
                img.addEventListener('click', function () {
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

    document.getElementById('close-btn').addEventListener('click', function () {
        document.getElementById('image-gallery-modal').style.display = 'none';
        document.getElementById('overlay').style.display = 'none';
    });

</script>
<!-- end@maulik -->


<script type="text/javascript">
    // On form submit
    $(document).ready(function(){
        $('.module-add-form').on('submit', function(e) {
            // Find the image with a non-empty src attribute
            var imageSrc = $('#imgPreview').attr('src');
            // Check if an image is selected
            if (!imageSrc) {
                // Prevent form submission
                Swal.fire({
                    title: 'Error!',
                    text: 'Module image is required.',
                    icon: 'error',
                });
                e.preventDefault(); // Stop the form from submitting
            }
        });
    });
</script>

<!-- @bhavesh@15072025 - Tab functionality -->
<script type="text/javascript">
    /*function initializeTabs() {
        // Function to adjust tab widths
        function adjustTabWidths() {
            const tabs = document.querySelectorAll('.tab');
            const tabCount = tabs.length;
            const tabBar = document.querySelector('.tab-bar');
            const tabBarWidth = tabBar ? tabBar.clientWidth : 0;
            const newTabBtnWidth = 10;
            
            const availableWidth = tabBarWidth - newTabBtnWidth - ((tabCount - 1) * 2);
            const maxTabWidth = Math.min(300, availableWidth / tabCount);
            
            tabs.forEach(tab => {
                tab.style.maxWidth = `${maxTabWidth}px`;
            });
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
        }
        
        // Initialize tab click handlers
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                switchTab(this);
            });
        });
        
        // Initial adjustment
        adjustTabWidths();
    }

    // Initial load
    document.addEventListener('DOMContentLoaded', initializeTabs);
    */
</script>

<script type="text/javascript">
    
    function initializeTabs() {
        const tabContainer = document.querySelector('.tab-container');
        const tabBarWrapper = document.querySelector('.tab-bar-wrapper');
        const tabBar = document.querySelector('.tab-bar');
        const scrollLeftBtn = document.querySelector('.scroll-left');
        const scrollRightBtn = document.querySelector('.scroll-right');
        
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

<script type="text/javascript">
    /*
    function initializeTabs() {
        const tabContainer = document.querySelector('.tab-container');
        const tabBarWrapper = document.querySelector('.tab-bar-wrapper');
        const tabBar = document.querySelector('.tab-bar');
        const scrollLeftBtn = document.querySelector('.scroll-left');
        const scrollRightBtn = document.querySelector('.scroll-right');
        const tabs = document.querySelectorAll('.tab');
        
        // Configuration
        const MIN_TAB_WIDTH = 80; // Minimum width for inactive tabs
        const ACTIVE_TAB_MIN_WIDTH = 120; // Minimum width for active tab
        
        // Track if slider is needed
        let sliderEnabled = false;
        
        // Initialize tabs
        function setupTabs() {
            // Set initial widths and check if slider is needed
            updateTabLayout();
            
            // Set up click handlers
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    if (this.classList.contains('active')) {
                        return; // Don't do anything if clicking active tab
                    }
                    
                    // Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Update tab layout
                    updateTabLayout();
                    
                    // Ensure active tab is visible if slider is enabled
                    if (sliderEnabled) {
                        scrollToActiveTab();
                    }
                });
            });
            
            // Set up scroll buttons
            scrollLeftBtn.addEventListener('click', scrollLeft);
            scrollRightBtn.addEventListener('click', scrollRight);
            
            // Handle window resize
            window.addEventListener('resize', function() {
                updateTabLayout();
            });
            
            // Initial check for scroll buttons
            checkScrollButtons();
        }
        
        // Update tab widths based on available space
        function updateTabLayout() {
            // First reset all styles to measure natural widths
            resetTabStyles();
            
            // Calculate total width needed for all tabs at natural width
            const activeTab = document.querySelector('.tab.active');
            let totalWidthNeeded = 0;
            
            tabs.forEach(tab => {
                // Temporarily make all tabs active to measure their full width
                const wasActive = tab.classList.contains('active');
                if (!wasActive) tab.classList.add('active');
                
                // Reset width to auto to measure natural width
                tab.style.width = 'auto';
                
                // Measure width
                const tabWidth = tab.offsetWidth;
                totalWidthNeeded += tabWidth;
                
                // Restore original active state
                if (!wasActive) tab.classList.remove('active');
            });
            
            // Check if all tabs fit in the container
            const containerWidth = tabBarWrapper.clientWidth;
            sliderEnabled = totalWidthNeeded > containerWidth;
            
            // Update tab styles based on whether slider is needed
            if (sliderEnabled) {
                setupSliderTabs();
            } else {
                setupFullWidthTabs();
            }
            
            // Update scroll buttons visibility
            updateScrollButtonsVisibility();
        }
        
        // Reset all tab styles for measurement
        function resetTabStyles() {
            tabs.forEach(tab => {
                tab.style.width = '';
                tab.style.minWidth = '';
                tab.style.flexShrink = '';
                tab.style.flexGrow = '';
            });
        }
        
        // Setup tabs when slider is needed
        function setupSliderTabs() {
            const activeTab = document.querySelector('.tab.active');
            
            // First pass - set all tabs to minimum width
            tabs.forEach(tab => {
                if (tab === activeTab) {
                    tab.style.minWidth = `${ACTIVE_TAB_MIN_WIDTH}px`;
                } else {
                    tab.style.minWidth = `${MIN_TAB_WIDTH}px`;
                }
                tab.style.flexShrink = '1';
                tab.style.flexGrow = '0';
            });
            
            // Second pass - let active tab expand to natural width if possible
            activeTab.style.width = 'auto';
            activeTab.style.flexShrink = '0';
            
            // Ensure scroll buttons are visible
            scrollLeftBtn.style.display = 'flex';
            scrollRightBtn.style.display = 'flex';
        }
        
        // Setup tabs when all fit in container
        function setupFullWidthTabs() {
            tabs.forEach(tab => {
                tab.style.width = 'auto';
                tab.style.flexGrow = '1';
                tab.style.flexShrink = '1';
                tab.style.minWidth = '';
            });
            
            // Hide scroll buttons
            scrollLeftBtn.style.display = 'none';
            scrollRightBtn.style.display = 'none';
        }
        
        // Update scroll buttons visibility based on slider state
        function updateScrollButtonsVisibility() {
            if (sliderEnabled) {
                scrollLeftBtn.style.display = 'flex';
                scrollRightBtn.style.display = 'flex';
                checkScrollButtons();
            } else {
                scrollLeftBtn.style.display = 'none';
                scrollRightBtn.style.display = 'none';
            }
        }
        
        // Scroll to make active tab visible
        function scrollToActiveTab() {
            if (!sliderEnabled) return;
            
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
            if (!sliderEnabled) return;
            
            const scrollLeft = tabBar.scrollLeft;
            const scrollWidth = tabBar.scrollWidth;
            const clientWidth = tabBar.clientWidth;
            
            scrollLeftBtn.disabled = scrollLeft <= 0;
            scrollRightBtn.disabled = scrollLeft >= (scrollWidth - clientWidth - 1); // -1 for rounding errors
        }
        
        // Initialize everything
        setupTabs();
    }

    // Initial load
    document.addEventListener('DOMContentLoaded', initializeTabs);
    */
</script>