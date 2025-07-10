<?php if (!empty($module_list)) : ?>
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
    <div>
        <img src="<?= site_url()?>/assets/css/images/Hero.svg" alt="" class="w-full" />
    </div>
    <!-- Factory Insights -->
    <div class="bg-white w-full rounded-[5px] mt-[10px] lg:mt-[20px] py-[7px] lg:py-[15px]">
        <div class="text-[#45464E] font-semibold text-[12px] md:text-[14px] xl:text-[16px] mx-[5px] lg:mx-[10px] lg:mx-[20px]">
            Factory Insights
        </div>
        <div class="w-full mt-[7px] lg:mt-[15px] mb-[10px] lg:mb-[20px] px-[5px] lg:px-[10px]">
            <hr class="border-[1px] border-solid border-[#E2E6EB]" />
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mx-[10px] xl:mx-[20px]">
            <div class="border-[1px] border-solid border-[#F1F3F9] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                <img src="<?= site_url()?>/assets/css/images/User.svg" alt="" />
                <div class="">
                    <div class="flex ml-[10px]">
                        <p
                            class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                            1897
                        </p>
                        <p
                            class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                            <span class="text-[#06B43E]">^ 5.39% </span>period of change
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
                            10
                        </p>
                        <p
                            class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                            <span class="text-[#06B43E]">^ 5.39% </span>period of change
                        </p>
                    </div>
                    <p
                        class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                        Connected Machines
                    </p>
                </div>
            </div>
            <div class="border-[1px] border-solid border-[#F1F3F9] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                <img src="<?= site_url()?>/assets/css/images/process.svg" alt="" />
                <div class="">
                    <div class="flex ml-[10px]">
                        <p
                            class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                            45
                        </p>
                        <p
                            class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                            <span class="text-[#06B43E]">^ 5.39% </span>period of change
                        </p>
                    </div>
                    <p
                        class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                        Connected Process
                    </p>
                </div>
            </div>
            <div class="border-[1px] border-solid border-[#F1F3F9] flex items-center rounded-[10px] px-[5px] lg:px-[10px] py-[7px] lg:py-[15px]">
                <img src="<?= site_url()?>/assets/css/images/material.svg" alt="" />
                <div class="">
                    <div class="flex ml-[10px]">
                        <p
                            class="text-[12px] md:text-[16px] xl:text-[20px] text-[#53545C]">
                            373
                        </p>
                        <p
                            class="text-[8px] md:text-[10px] text-[#6C7D91] ml-[8px] mt-[5px]">
                            <span class="text-[#06B43E]">^ 5.39% </span>period of change
                        </p>
                    </div>
                    <p
                        class="text-[#53545C] text-[10px] md:text-[12px] xl:text-[14px] ml-[10px]">
                        Connected Material
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile mb-[0px] mt-[20px]">
        <div class="m-portlet__body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group m-form__group col-md-2 float-right mb-[0px] pr-[0px]">
                        <div class="input-group m-input-group">
                            <span class="input-group-addon border-none bg-white" id="basic-addon1">
                                <i class="fa fa-search"></i>
                            </span>
                            <input type="text" class="form-control m-input search_txt" placeholder="Search..." id="search_txt" aria-describedby="basic-addon1" style="border: none; padding-left: 0px">
                        </div>
                    </div>
                </div>
            </div>
        </div>  
    </div>

    <style>
        .browser-window {
            border-radius: 8px;
            overflow: hidden;
        }
        .tab-content {
            display: none;
            padding: 20px;
            /* border-top: 1px solid #ccc; */
        }

        .tab-content.active {
            display: block;
        }
        .tab-container {
            display: flex;
            background: #F8FAFC;
            padding: 9px 9px 1px;
            border-radius: 8px 8px 0 0;
            border: 1px solid #F1F3F9;
        }

        .tab-bar {
            display: flex;
            flex-grow: 1;
            overflow: hidden;
        }

        .tab {
            position: relative;
            padding: 8px 30px 8px 15px;
            background: #fff;
            border-radius: 6px 6px 0 0;
            margin-right: 5px;
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
            min-width: 40px;
            flex-shrink: 1;
            height: 36px;
        }

        .tab.active {
            background: white;
            border-bottom: 1px solid white;
        }

        .tab-title {
            display: inline-block;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
            color: #6C7D91;
        }

        .tab.active .tab-title {
            color: #1F1F1F;
        }

        .tab-close {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            text-align: center;
            line-height: 16px;
            border-radius: 50%;
        }

        .tab-close:hover {
            background-color: #c1c1c1;
        }

        .new-tab-btn {
            padding: 0 12px;
            background: #e0e0e0;
            border: none;
            border-radius: 6px 6px 0 0;
            cursor: pointer;
            font-size: 18px;
        }

        .new-tab-btn:hover {
            background: #d0d0d0;
        }
        .tab-title img {margin-right: 5px; vertical-align: middle; }
        .activeTabImg {
           display: none;
        }
        .tab .inactiveTabImg {
            display: inline-block;
        }
        .tab.active .inactiveTabImg {
            display: none;
        }

        .tab.active .activeTabImg {
            display: inline-block;
        }
        .btn-active {
            height: 21px;
            text-align: center;
            line-height: 10px;
            margin-top: 60px;
            margin-right: -30px;
            background-color: #32936F29;
            font-size: 12px;
            color: #519C66;
            border: none;
            border-radius: 8px;
            width: 68px;
        }
        .btn-inactive {
            height: 21px;
            text-align: center;
            line-height: 10px;
            margin-top: 60px;
            margin-right: -30px;
            background-color: #FDEAE9;
            font-size: 12px;
            color: #E72B2B;
            border: none;
            border-radius: 8px;
            width: 68px;
        }
    </style>
    <!-- <div class="tab-container">
        <div class="tab-bar">
            <div class="tab active" title="This is a very long tab title that will be truncated">
                <span class="tab-title">This is a very long tab title that will be truncated</span>
                <span class="tab-close">×</span>
            </div>
            <div class="tab" title="Another tab">
                <span class="tab-title">Another tab</span>
                <span class="tab-close">×</span>
            </div>
        More tabs will be added dynamically
        </div>
        <button class="new-tab-btn">+</button>
    </div> -->

    <div class="browser-window mt-[12px]">
        <div class="tab-container">
            <div class="tab-bar">
                <?php 
                $i = 0;
                foreach ($module_list as $mkey => $mrow) : ?>
                    <?php
                    if (!count($mrow)) {
                        continue;
                    }

                    //Sort the array by module_id asc
                    usort($mrow, function ($a, $b) {
                        return $a->module_id <=> $b->module_id;
                    });

                    $moduleCategoryName = $mrow[0]->module_category;
                    if (!$moduleCategoryName) {
                        continue;
                    }
                    //@bhavesh@19032025 - Not to show empty module list
                    $moduleName = $mrow[0]->module_name;
                    if (!$moduleName) {
                        continue;
                    }
                    $i++;
                    ?>
                    <div class="tab <?= $i == 1 ? 'active' : '';?>" data-tab="tab-<?= htmlspecialchars($mkey) ?>" title="<?= htmlspecialchars($moduleCategoryName) ?>">
                        <span class="tab-title"><img class="inactiveTabImg" src="<?= site_url()?>assets/image_used/Favicon - Tab 1.svg" /><img class="activeTabImg" src="<?= site_url()?>assets/image_used/WOOHOO - Sign.svg" /><?= htmlspecialchars($moduleCategoryName) ?></span>
                        <!-- <span class="tab-close">×</span> -->
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- <button class="new-tab-btn">+</button> -->
        </div>
        
        <?php 
        $j = 0;
        foreach ($module_list as $mkey => $mrow) : ?>
            <?php
            if (!count($mrow)) {
                continue;
            }

            //Sort the array by module_id asc
            usort($mrow, function ($a, $b) {
                return $a->module_id <=> $b->module_id;
            });

            $moduleCategoryName = $mrow[0]->module_category;
            if (!$moduleCategoryName) {
                continue;
            }
            //@bhavesh@19032025 - Not to show empty module list
            $moduleName = $mrow[0]->module_name;
            if (!$moduleName) {
                continue;
            }
            $j++;
            ?>
            <div class="bg-white tab-content <?= $j == 1 ? 'active' : '';?>" id="tab-<?= htmlspecialchars($mkey) ?>">
                <div class="module-content">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                        <?php
                        $module_data = $mrow;
                        foreach ($module_data as $key => $value) {
                            if (!$value->company_id) {
                                continue;
                            }

                            $target = 0;
                            $url = site_url() . "admin/module/dashboard/selection?module_id=" . $value->module_id;
                            if ($value->module_type == 'link') {
                                $url = $value->url;
                                $target = 1; //new tab
                            }
                            if ($value->module_type == 'form_via_form') {
                                $target = 2; //for onclick
                            }

                            $image_url = $value->module_image;
                            $module_document = $value->module_document;
                            // #Maulik-28-03-2024 module status label
                            $expiryStatus = $this->ModuleModel->checkModuleExpiry($value->expiry_date);
                            // end

                            // #Maulik-09-04-2024 pending task count
                            if ($user_role == 5) {
                                $pend_arg = (object) array("module_id" => $value->module_id, "user_id" => $this->user_id, "filter_status" => 1, "is_totaltask" => 1);
                                $totalCount = $this->Sitefunction->getPendingTasksCount($pend_arg);
                            }
                            if ($value->module_status == 0) {
                                $moduleDocPath = MAIN_UPLOAD_PATH . $module_document;
                        ?>
                                <div class="bg-[#F8FAFC] border-[1px] border-solid border-[#F1F3F9] rounded-[10px] pt-[5px] pb-[5px]">
                                    <div class="flex justify-between">
                                        <a <?php if ($target == 1) { ?> target="_blank" <?php } ?> class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" <?php if ($target == 2) { ?> onclick="return showExpiryPopup('<?= $expiryStatus['is_module_expire'] ?>','<?= $expiryStatus['module_expire_msg'] ?>')" <?php } ?> href="<?= $url; ?>">
                                            <div class="flex py-[10px] px-[10px] w-[310px]">
                                                <img src="<?= $image_url; ?>" alt="" style="width: 67px; height: 67px; object-fit: cover; border-radius:6.7px" />
                                                <div class="ml-[13px]">
                                                    <p class="text-[10px] lg:text-[14px] text-[#33343A] font-semibold">
                                                        <?= $value->module_name; ?>
                                                    </p>
                                                    <p class="text-[10px] lg:text-[12px] text-[#6C7D91] mt-[1px]">
                                                        38 Users
                                                    </p>
                                                    <p class="text-[10px] lg:text-[12px] text-[#45464E] mt-[12px]">
                                                        Expiring on 28 June 2025
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                        <button class="btn btn-inactive">In Active</button>
                                        <img
                                            src="<?= site_url()?>/assets/css/images/Notification module.svg"
                                            alt=""
                                            class="mt-[-40px] mr-[10px] cursor-pointer" />
                                        
                                    </div>
                                    
                                </div>
                        <?php
                            }
                        }
                        ?>
                        <!-- @maulik@09012025 ## if Add module checkbox is checked in user persona then Add module icon is only show to IT admin only -->
                        <?php if ($user_role == 2 || ($group_id && $isAddModuleAvailable && $user_role == 7)) : ?>
                            <div class="col-md-3 bg-[#F8FAFC] border-[1px] border-solid border-[#F1F3F9] rounded-[10px] pt-[5px] pb-[5px] pl-[0] pr-[0]">
                                <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                                    <a data-toggle="modal" data-target="#exampleModal_<?= $value->module_id; ?>" class="text-decoration-none animate appIcon flat-shadow text-white pointer mt-[5px]" style="width: 82px;height: 82px; cursor: pointer; border-radius: 12px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: #5670F1; display: inline-block;">
                                        <!-- <span class="fa fa-plus modulePopup " data-toggle="modal" data-target="#exampleModal_<?= $value->module_id; ?>" style="font-size: 40px; line-height: 80px; margin-left: 25px;"></span> -->
                                        <img src="<?= site_url(); ?>assets/image_used/add_icon.svg" style="margin-top: 24px; width: 26px; margin-left: 28px;">
                                        <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select text-black" style="font-size: 10px;margin-top: 10px; text-align: center; color: #fff !important; ">Add Module</div>
                                    </a>
                                </div>
                                
                            </div>
                            <!-- <div id="exampleModal_<?= $value->module_id; ?>" class="modal"> -->
                            <div class="modal fade" id="exampleModal_<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document" style="max-width:500px;">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title"> <?= $moduleCategoryName; ?> </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times; </span> </button>
                                        </div>
                                        <!-- Modal content -->
                                        <div class="modal-body">
                                            <form class="m-form m-form--fit m-form--label-align-right module-add-form" id="datanew" method="post" action="<?= site_url(); ?>admin/dashboard/module_add" enctype="multipart/form-data">
                                                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                                <input type="hidden" name="company_id" value="<?= $company_id; ?>">

                                                <div class="m-portlet__body">
                                                    <input type="hidden" name="module_type" id="module_name" value="<?= $value->module_type; ?>">

                                                    <div class="form-group m-form__group p-0">
                                                        <label for="example-email-input" class="form-label">
                                                            Module Name <span style="color: red; font-weight:700;">*</span> <!-- @maulik@20092024 - add * to show required field -->
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="module_name" required="" autocomplete="off">
                                                    </div>

                                                    <?php
                                                    if (is_numeric($value->module_category_id)) { //Provide a module selection if no module department assinged
                                                    ?>
                                                        <div class="form-group m-form__group p-0">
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
                                                            <select class="form-control m-input DynamicSelect" name="module_type" style="width: 100%;">
                                                                <?php foreach ($moduletype_list  as $key => $value) { ?>
                                                                    <option value="<?= $value->module_name ?>"><?= $value->display_module_name ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    <?php
                                                    }
                                                    ?>

                                                    <?php if ($value->module_type == "form_via_form") : ?>
                                                        <div class="form-group m-form__group p-0">
                                                            <input type="checkbox" name="is_aggregator" style="width:17px;height:17px;vertical-align: text-bottom;" value="1">
                                                            <label for="example-email-input" class="form-label">Is Aggregator Module</label>
                                                        </div>
                                                    <?php endif; ?>
                                                    <!-- @maulik@01012025 ## new ui for module image selection -->
                                                    <div class="form-group m-form__group p-0">
                                                        <label for="example-text-input" class="form-label">
                                                            Module Image <span style="color: red; font-weight:700;">*</span>
                                                        </label>
                                                        <input type="hidden" name="module_image" class="module_image" value="">
                                                        <div>
                                                            <button type="button" class="btn btn-primary select-image-btn">Select Image</button>
                                                        </div>
                                                        <div class="image-preview-container" style="margin-top: 10px;">
                                                            <img src="" class="selected-image-preview" style="max-width: 85px; display:none;" />
                                                        </div>
                                                    </div>
                                                    <!-- end@maulik -->
                                                    <!-- <div class="form-group m-form__group p-0">
                                                        <label for="example-text-input" class="form-label">
                                                            Module Image <span style="color: red; font-weight:700;">*</span> 
                                                        </label>
                                                        @gunjan@11062024-Dynamic module images
                                                        <input class="form-control m-input" type="file" value="" name="module_image" id="imgInput" required="" accept="image/png, image/jpeg, image/jpg, image/svg+xml">
                                                    </div> -->
                                                    <!--@gunjan@11062024-add background color for module section -->
                                                    <div class="form-group m-form__group p-0 mb-3">
                                                        <label class="form-label" style="margin-right:10px;vertical-align: top;">Select color</label>
                                                        <input class="module_bgcolor" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">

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
                                                <!-- <div class="modal-footer p-0">
                                                    <div class="m-portlet__foot m-portlet__foot--fit">
                                                        <div class="m-form__actions p-0">
                                                            @gunjan@16122024 - Display preview button
                                                            <button type="button" class="btn btn-info back-btn preview float-left mt-3" style="margin: 0px 0px 0px 0px;padding: 8px 8px 8px 8px;display:none;flaot:left" data-toggle="modal" data-target="#exampleModal">
                                                                Preview Image
                                                            </button>
                                                            &nbsp;&nbsp;
                                                            @end
                                                            <button type="Submit" class="mt-3 btn btn-success float-right">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div> -->
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php /* foreach ($module_list as $mkey => $mrow) : ?>
        <?php
        if (!count($mrow)) {
            continue;
        }

        //Sort the array by module_id asc
        usort($mrow, function ($a, $b) {
            return $a->module_id <=> $b->module_id;
        });

        $moduleCategoryName = $mrow[0]->module_category;
        if (!$moduleCategoryName) {
            continue;
        }
        //@bhavesh@19032025 - Not to show empty module list
        $moduleName = $mrow[0]->module_name;
        if (!$moduleName) {
            continue;
        }
        ?>

        <!-- New Design Setup -->
        <div class="bg-white w-full rounded-[5px] mt-[10px] lg:mt-[20px] py-[7px] lg:py-[15px]">
            <div class="flex justify-between mx-[10px] lg:mx-[20px]">
                <div class="text-[12px] md:text-[14px] xl:text-[16px] text-[#45464E] font-semibold">
                    <?= $moduleCategoryName; ?>
                </div>
                <!-- <button class="text-[10px] lg:text-[12px] text-[#A6A8B1]">
                    Show More
                </button> -->
            </div>
            <div class="w-full mt-[7px] lg:mt-[15px] mb-[10px] lg:mb-[20px] px-[5px] lg:px-[10px]">
                <hr class="border-[1px] border-solid border-[#E2E6EB]" />
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mx-[10px] lg:mx-[20px]">
                <?php
                $module_data = $mrow;
                foreach ($module_data as $key => $value) {
                    if (!$value->company_id) {
                        continue;
                    }

                    $target = 0;
                    $url = site_url() . "admin/module/dashboard/selection?module_id=" . $value->module_id;
                    if ($value->module_type == 'link') {
                        $url = $value->url;
                        $target = 1; //new tab
                    }
                    if ($value->module_type == 'form_via_form') {
                        $target = 2; //for onclick
                    }

                    $image_url = $value->module_image;
                    $module_document = $value->module_document;
                    // #Maulik-28-03-2024 module status label
                    $expiryStatus = $this->ModuleModel->checkModuleExpiry($value->expiry_date);
                    // end

                    // #Maulik-09-04-2024 pending task count
                    if ($user_role == 5) {
                        $pend_arg = (object) array("module_id" => $value->module_id, "user_id" => $this->user_id, "filter_status" => 1, "is_totaltask" => 1);
                        $totalCount = $this->Sitefunction->getPendingTasksCount($pend_arg);
                    }
                    if ($value->module_status == 0) {
                        $moduleDocPath = MAIN_UPLOAD_PATH . $module_document;
                ?>
                        <div class="bg-[#F8FAFC] border-[1px] border-solid border-[#F1F3F9] rounded-[10px] pt-[5px] pb-[5px]">
                            <div class="flex justify-between">
                                <a <?php if ($target == 1) { ?> target="_blank" <?php } ?> class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" <?php if ($target == 2) { ?> onclick="return showExpiryPopup('<?= $expiryStatus['is_module_expire'] ?>','<?= $expiryStatus['module_expire_msg'] ?>')" <?php } ?> href="<?= $url; ?>">
                                    <div class="flex py-[10px] px-[10px]">
                                        <img src="<?= $image_url; ?>" alt="" style="width: 67px; height: 67px; object-fit: cover; border-radius:6.7px" />
                                        <div class="ml-[13px]">
                                            <p class="text-[10px] lg:text-[14px] text-[#33343A] font-semibold">
                                                <?= $value->module_name; ?>
                                            </p>
                                            <p class="text-[10px] lg:text-[12px] text-[#6C7D91] mt-[1px]">
                                                38 Users
                                            </p>
                                            <p class="text-[10px] lg:text-[12px] text-[#45464E] mt-[12px]">
                                                Expiring on 28 June 2025
                                            </p>
                                        </div>
                                    </div>
                                </a>
                                <img
                                    src="<?= site_url()?>/assets/css/images/Notification module.svg"
                                    alt=""
                                    class="mt-[-40px] mr-[10px] cursor-pointer" />
                            </div>
                            <!-- <div class="w-full mt-[10px] mb-[10px] px-[10px]">
                                <hr class="border-[1px] border-solid border-[#E2E6EB]" />
                            </div>
                            <div class="grid grid-cols-3 gap-4 mx-[10px] my-[5px]">
                                <div
                                    class="text-center border-r-[1px] border-solid border-[#E2E6EB]">
                                    <p class="text-[12px] md:text-[14px] xl:text-[16px] text-[#45464E]">
                                        250
                                    </p>
                                    <p class="text-[10px] text-[#6C7D91]">Completed</p>
                                </div>
                                <div
                                    class="text-center border-r-[1px] border-solid border-[#E2E6EB]">
                                    <p class="text-[12px] md:text-[14px] xl:text-[16px] text-[#45464E]">
                                        34
                                    </p>
                                    <p class="text-[10px] text-[#6C7D91]">Pending</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-[12px] md:text-[14px] xl:text-[16px] text-[#45464E]">
                                        23
                                    </p>
                                    <p class="text-[10px] text-[#6C7D91]">Schedule</p>
                                </div>
                            </div> -->
                        </div>
                <?php
                    }
                }
                ?>
                <!-- @maulik@09012025 ## if Add module checkbox is checked in user persona then Add module icon is only show to IT admin only -->
                <?php if ($user_role == 2 || ($group_id && $isAddModuleAvailable && $user_role == 7)) : ?>
                    <div class="col-md-3 bg-[#F8FAFC] border-[1px] border-solid border-[#F1F3F9] rounded-[10px] pt-[5px] pb-[5px] pl-[0] pr-[0]">
                        <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                            <a data-toggle="modal" data-target="#exampleModal_<?= $value->module_id; ?>" class="text-decoration-none animate appIcon flat-shadow text-white pointer mt-[5px]" style="width: 82px;height: 82px; cursor: pointer; border-radius: 12px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: #5670F1; display: inline-block;">
                                <!-- <span class="fa fa-plus modulePopup " data-toggle="modal" data-target="#exampleModal_<?= $value->module_id; ?>" style="font-size: 40px; line-height: 80px; margin-left: 25px;"></span> -->
                                <img src="<?= site_url(); ?>assets/image_used/add_icon.svg" style="margin-top: 24px; width: 26px; margin-left: 28px;">
                                <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select text-black" style="font-size: 10px;margin-top: 10px; text-align: center; color: #fff !important; ">Add Module</div>
                            </a>
                        </div>
                        
                    </div>
                    <!-- <div id="exampleModal_<?= $value->module_id; ?>" class="modal"> -->
                    <div class="modal fade" id="exampleModal_<?= $value->module_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document" style="max-width:500px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"> <?= $moduleCategoryName; ?> </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times; </span> </button>
                                </div>
                                <!-- Modal content -->
                                <div class="modal-body">
                                    <form class="m-form m-form--fit m-form--label-align-right module-add-form" id="datanew" method="post" action="<?= site_url(); ?>admin/dashboard/module_add" enctype="multipart/form-data">
                                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <input type="hidden" name="company_id" value="<?= $company_id; ?>">

                                        <div class="m-portlet__body">
                                            <input type="hidden" name="module_type" id="module_name" value="<?= $value->module_type; ?>">

                                            <div class="form-group m-form__group p-0">
                                                <label for="example-email-input" class="form-label">
                                                    Module Name <span style="color: red; font-weight:700;">*</span> <!-- @maulik@20092024 - add * to show required field -->
                                                </label>
                                                <input class="form-control m-input" type="text" value="" name="module_name" required="" autocomplete="off">
                                            </div>

                                            <?php
                                            if (is_numeric($value->module_category_id)) { //Provide a module selection if no module department assinged
                                            ?>
                                                <div class="form-group m-form__group p-0">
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
                                                    <select class="form-control m-input DynamicSelect" name="module_type" style="width: 100%;">
                                                        <?php foreach ($moduletype_list  as $key => $value) { ?>
                                                            <option value="<?= $value->module_name ?>"><?= $value->display_module_name ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            <?php
                                            }
                                            ?>

                                            <?php if ($value->module_type == "form_via_form") : ?>
                                                <div class="form-group m-form__group p-0">
                                                    <input type="checkbox" name="is_aggregator" style="width:17px;height:17px;vertical-align: text-bottom;" value="1">
                                                    <label for="example-email-input" class="form-label">Is Aggregator Module</label>
                                                </div>
                                            <?php endif; ?>
                                            <!-- @maulik@01012025 ## new ui for module image selection -->
                                            <div class="form-group m-form__group p-0">
                                                <label for="example-text-input" class="form-label">
                                                    Module Image <span style="color: red; font-weight:700;">*</span>
                                                </label>
                                                <input type="hidden" name="module_image" class="module_image" value="">
                                                <div>
                                                    <button type="button" class="btn btn-primary select-image-btn">Select Image</button>
                                                </div>
                                                <div class="image-preview-container" style="margin-top: 10px;">
                                                    <img src="" class="selected-image-preview" style="max-width: 85px; display:none;" />
                                                </div>
                                            </div>
                                            <!-- end@maulik -->
                                            <!-- <div class="form-group m-form__group p-0">
                                                <label for="example-text-input" class="form-label">
                                                    Module Image <span style="color: red; font-weight:700;">*</span> 
                                                </label>
                                                @gunjan@11062024-Dynamic module images
                                                <input class="form-control m-input" type="file" value="" name="module_image" id="imgInput" required="" accept="image/png, image/jpeg, image/jpg, image/svg+xml">
                                            </div> -->
                                            <!--@gunjan@11062024-add background color for module section -->
                                            <div class="form-group m-form__group p-0 mb-3">
                                                <label class="form-label" style="margin-right:10px;vertical-align: top;">Select color</label>
                                                <input class="module_bgcolor" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">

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
                                        <!-- <div class="modal-footer p-0">
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions p-0">
                                                    @gunjan@16122024 - Display preview button
                                                    <button type="button" class="btn btn-info back-btn preview float-left mt-3" style="margin: 0px 0px 0px 0px;padding: 8px 8px 8px 8px;display:none;flaot:left" data-toggle="modal" data-target="#exampleModal">
                                                        Preview Image
                                                    </button>
                                                    &nbsp;&nbsp;
                                                    @end
                                                    <button type="Submit" class="mt-3 btn btn-success float-right">
                                                        Submit
                                                    </button>
                                                </div>
                                            </div>
                                        </div> -->
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- End New Design Setup -->


        <!-- 
        <div class="tabs tabs-style-bar" id="unique_ids_<?= $mkey; ?>">
            <div class="text-left wec-text1">
                <strong class="text-black"><?= $moduleCategoryName; ?></strong>
            </div>
            <div class="content-wrap">
                <div class="col-md-12 row" style="margin-top: 2%;">
                    <?php
                    $module_data = $mrow;
                    foreach ($module_data as $key => $value) {
                        if (!$value->company_id) {
                            continue;
                        }

                        $url = site_url() . "admin/module/dashboard/selection?module_id=" . $value->module_id;
                        $image_url = $value->module_image;
                        $module_document = $value->module_document;
                        // #Maulik-28-03-2024 module status label
                        $expiryStatus = $this->ModuleModel->checkModuleExpiry($value->expiry_date);
                        // end

                        // #Maulik-09-04-2024 pending task count
                        if ($user_role == 5) {
                            $pend_arg = (object) array("module_id" => $value->module_id, "user_id" => $this->user_id, "filter_status" => 1, "is_totaltask" => 1);
                            $totalCount = $this->Sitefunction->getPendingTasksCount($pend_arg);
                        }
                        if ($value->module_status == 0) {
                    ?>
                            <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
                                <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                                    <?php
                                    // @Maulik show module document icon
                                    $moduleDocPath = MAIN_UPLOAD_PATH . $module_document;
                                    if ($module_document && file_exists($moduleDocPath)) : ?>
                                        <div style="position: relative;">
                                            <!-- <a href="<?= site_url() . $moduleDocPath ?>" target="_blank"><i class="fa fa-info-circle info-icon" id="info-icon-<?php echo $value->module_id ?>" module-id="<?php echo $value->module_id ?>"></i></a> -->
                                            <a href="<?= site_url() . $moduleDocPath ?>" target="_blank"><img src="<?= site_url() . MAIN_UPLOAD_PATH ?>assets/image_used/module_edit_info_icon.svg" class="fa fa-info-circle info-icon" id="info-icon-<?php echo $value->module_id ?>" module-id="<?php echo $value->module_id ?>"></a>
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
                                        $divBgColor = "";
                                        if ($value->module_bgcolor != '') {
                                            $divBgColor = $value->module_bgcolor;
                                        } else {
                                            $divBgColor =  $bgColor;
                                        }
                                    ?>
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" href="<?= $value->url; ?>" target="_blank" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $divBgColor ?>; position:relative;">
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
                                                    <img src="<?= $image_url; ?>" style="width: 50px;">
                                                </div>
                                            </div>
                                        </a>
                                    <?php } else if ($value->module_type == 'form_via_form') {
                                        $bgColor = $expiryStatus['status_label'] === 'Deactivated' ? '#809AB3' : $color_array[$key % 78];
                                        $divBgColor = "";
                                        if ($value->module_bgcolor != '') {
                                            $divBgColor = $value->module_bgcolor;
                                        } else {
                                            $divBgColor = $bgColor;
                                        }
                                    ?>
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" onclick="return showExpiryPopup('<?= $expiryStatus['is_module_expire'] ?>','<?= $expiryStatus['module_expire_msg'] ?>')" href="<?= $url; ?>" style="width: 82px;height: 82px;font-size: 48px;border-radius: 12px;background-color: <?= $divBgColor; ?>; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7); position:relative;">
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
                                                    <img src="<?= $image_url; ?>" style="width: 50px;">
                                                </div>
                                            </div>
                                        </a>
                                    <?php } else {
                                        $bgColor = $expiryStatus['status_label'] === 'Deactivated' ? '#809AB3' : $color_array[$key % 78];
                                        $divBgColor = "";
                                        if ($value->module_bgcolor != '') {
                                            $divBgColor = $value->module_bgcolor;
                                        } else {
                                            $divBgColor = $bgColor;
                                        }
                                    ?>
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" href="<?= $url; ?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $divBgColor; ?>; position:relative;">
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
                                                    <img src="<?= $image_url; ?>" style="width: 50px;">
                                                </div>
                                            </div>
                                        </a>
                                    <?php } ?>
                                </div>
                                <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select text-black" style="height: 4.5em;font-size: 14px;margin-top: 10px; "><?= $value->module_name; ?></div>
                            </div>
                    <?php }
                    }
                    ?>
                    <!-- @maulik@09012025 ## if Add module checkbox is checked in user persona then Add module icon is only show to IT admin only -->
                    <?php if ($user_role == 2 || ($group_id && $isAddModuleAvailable && $user_role == 7)) : ?>
                        <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
                            <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                                <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" style="width: 82px;height: 82px; cursor: pointer; border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $color_array[2]; ?>">
                                    <span class="fa fa-plus modulePopup " data-toggle="modal" data-target="#exampleModal_<?= $value->module_id; ?>" style="font-size: 40px; line-height: 80px; margin-left: 25px;"></span>
                                </a>
                            </div>
                            <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select text-black" style="height: 4.5em;font-size: 14px;margin-top: 10px; ">Add Module</div>
                        </div>
                        <div id="exampleModal_<?= $value->module_id; ?>" class="modal">
                            <!-- Modal content -->
                            <div class="modal-content">
                                <form class="m-form m-form--fit m-form--label-align-right module-add-form" id="datanew" method="post" action="<?= site_url(); ?>admin/dashboard/module_add" enctype="multipart/form-data">
                                    <div class="modal-header p-0" style="padding-top:0;">
                                        <h5 class="modal-title" style="padding-bottom: 15px;" id="exampleModalLabel"><?= $moduleCategoryName; ?></h5>
                                        <span class="close" style="margin-top: 0px;padding-right: 25px;padding-top: 9px;" data-dismiss="modal" aria-label="Close">&times;</span>
                                    </div>
                                    <div class="modal-body p-0">
                                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <input type="hidden" name="company_id" value="<?= $company_id; ?>">

                                        <div class="m-portlet__body">
                                            <input type="hidden" name="module_type" id="module_name" value="<?= $value->module_type; ?>">

                                            <div class="form-group m-form__group p-0">
                                                <label for="example-email-input" class="form-label">
                                                    Module Name <span style="color: red; font-weight:700;">*</span> <!-- @maulik@20092024 - add * to show required field -->
                                                </label>
                                                <input class="form-control m-input" type="text" value="" name="module_name" required="" autocomplete="off">
                                            </div>

                                            <?php
                                            if (is_numeric($value->module_category_id)) { //Provide a module selection if no module department assinged
                                            ?>
                                                <div class="form-group m-form__group p-0">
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
                                                    <select class="form-control m-input DynamicSelect" name="module_type" style="width: 100%;">
                                                        <?php foreach ($moduletype_list  as $key => $value) { ?>
                                                            <option value="<?= $value->module_name ?>"><?= $value->display_module_name ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            <?php
                                            }
                                            ?>

                                            <?php if ($value->module_type == "form_via_form") : ?>
                                                <div class="form-group m-form__group p-0">
                                                    <input type="checkbox" name="is_aggregator" style="width:17px;height:17px;vertical-align: text-bottom;" value="1">
                                                    <label for="example-email-input" class="form-label">Is Aggregator Module</label>
                                                </div>
                                            <?php endif; ?>
                                            <!-- @maulik@01012025 ## new ui for module image selection -->
                                            <div class="form-group m-form__group p-0">
                                                <label for="example-text-input" class="form-label">
                                                    Module Image <span style="color: red; font-weight:700;">*</span>
                                                </label>
                                                <input type="hidden" name="module_image" class="module_image" value="">
                                                <div>
                                                    <button type="button" class="btn btn-primary select-image-btn">Select Image</button>
                                                </div>
                                                <div class="image-preview-container" style="margin-top: 10px;">
                                                    <img src="" class="selected-image-preview" style="max-width: 85px; display:none;" />
                                                </div>
                                            </div>
                                            <!-- end@maulik -->
                                            <!-- <div class="form-group m-form__group p-0">
                                                <label for="example-text-input" class="form-label">
                                                    Module Image <span style="color: red; font-weight:700;">*</span> 
                                                </label>
                                                @gunjan@11062024-Dynamic module images
                                                <input class="form-control m-input" type="file" value="" name="module_image" id="imgInput" required="" accept="image/png, image/jpeg, image/jpg, image/svg+xml">
                                            </div> -->
                                            <!--@gunjan@11062024-add background color for module section -->
                                            <div class="form-group m-form__group p-0 mb-3">
                                                <label class="form-label" style="margin-right:10px;vertical-align: top;">Select color</label>
                                                <input class="module_bgcolor" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">

                                            </div>
                                            <!--@end-->

                                        </div>
                                    </div>
                                    <div class="modal-footer p-0">
                                        <div class="m-portlet__foot m-portlet__foot--fit">
                                            <div class="m-form__actions p-0">
                                                <!-- @gunjan@16122024 - Display preview button -->
                                                <button type="button" class="btn btn-info back-btn preview float-left mt-3" style="margin: 0px 0px 0px 0px;padding: 8px 8px 8px 8px;display:none;flaot:left" data-toggle="modal" data-target="#exampleModal">
                                                    Preview Image
                                                </button>
                                                &nbsp;&nbsp;
                                                <!--@end-->
                                                <button type="Submit" class="mt-3 btn btn-success float-right">
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        -->
    <?php endforeach; */?>
<?php else: ?>
    <div class="p-0">
        <p class="dashboard-no-result">Search result not found</p>
    </div>
<?php endif; ?>

<!-- @maulik@01012025 - ## select and upload images from image gallary -->
<script type="text/javascript">
    document.getElementById('select-image-btn').addEventListener('click', function() {

        // Open the modal
        document.getElementById('image-gallery-modal').style.display = 'block';
        document.getElementById('overlay').style.display = 'block';

        // set height=auto if not image is available
        if (document.querySelectorAll('.gallery-image').length === 0) {
            // Set the modal body height to 'auto' if no images are found
            document.getElementById('modal-body').style.height = 'auto';
        }

        // Attach click events to gallery images
        const imageElements = document.querySelectorAll('.gallery-image');
        imageElements.forEach(img => {
            img.addEventListener('click', function() {
                console.log(123)
                // Highlight the selected image
                document.querySelectorAll('.gallery-image').forEach(i => i.classList.remove('selected'));
                this.classList.add('selected');

                // Update the hidden input value and preview
                const selectedImage = this.getAttribute('alt');
                document.getElementById('module_image').value = selectedImage;
                document.getElementById('selected-image-preview').src = this.src;
                document.getElementById('selected-image-preview').style.display = 'block';

                // Close the modal
                document.getElementById('image-gallery-modal').style.display = 'none';
                document.getElementById('overlay').style.display = 'none';
                var imagePath = $('#selected-image-preview').attr('src');
                $('#selected-image-preview').show();
                $('#imgPreview').attr('src', imagePath);
                var bgColor = $("#module_bgcolor").val();
                $("#previewBackground").css("background", bgColor);
                $(".preview").show();
            });
        });
    });

    document.getElementById('close-btn').addEventListener('click', function() {
        document.getElementById('image-gallery-modal').style.display = 'none';
        document.getElementById('overlay').style.display = 'none';
    });
</script>

<script type="text/javascript">
    // On form submit
    $(document).ready(function() {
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

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const tabBar = document.querySelector('.tab-bar');
        const newTabBtn = document.querySelector('.new-tab-btn');
        
        // Function to adjust tab widths
        function adjustTabWidths() {
            const tabs = tabBar.querySelectorAll('.tab');
            const tabCount = tabs.length;
            const tabBarWidth = tabBar.clientWidth;
            const newTabBtnWidth = 40;
            
            const availableWidth = tabBarWidth - newTabBtnWidth - ((tabCount - 1) * 5);
            const maxTabWidth = Math.min(200, availableWidth / tabCount);
            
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
        
        // Add new tab
        /*newTabBtn.addEventListener('click', function() {
            const tabCount = document.querySelectorAll('.tab').length + 1;
            const tabId = 'tab' + (tabCount + 1);
            const tabTitle = `New Tab ${tabCount}`;
            
            // Create tab
            const tab = document.createElement('div');
            tab.className = 'tab';
            tab.setAttribute('data-tab', tabId);
            tab.setAttribute('title', tabTitle);
            tab.innerHTML = `
            <span class="tab-title">${tabTitle}</span>
            <span class="tab-close">×</span>
            `;
            
            // Create corresponding content
            const content = document.createElement('div');
            content.className = 'tab-content';
            content.id = tabId;
            content.innerHTML = `
            <h2>${tabTitle} Content</h2>
            <p>This is the content for ${tabTitle}.</p>
            `;
            document.querySelector('.browser-window').appendChild(content);
            
            // Add tab click handler
            tab.addEventListener('click', function() {
            switchTab(this);
            });
            
            // Add close button handler
            tab.querySelector('.tab-close').addEventListener('click', function(e) {
            e.stopPropagation();
            const contentToRemove = document.getElementById(tabId);
            if (contentToRemove) contentToRemove.remove();
            tab.remove();
            adjustTabWidths();
            
            // If we closed the active tab, activate the first remaining tab
            if (tab.classList.contains('active') && tabBar.children.length > 0) {
                switchTab(tabBar.children[0]);
            }
            });
            
            tabBar.appendChild(tab);
            adjustTabWidths();
            switchTab(tab); // Auto-switch to new tab
        });*/
        
        // Initialize tab click handlers
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                switchTab(this);
            });
            
            /*tab.querySelector('.tab-close').addEventListener('click', function(e) {
                e.stopPropagation();
                const tabId = tab.getAttribute('data-tab');
                const content = document.getElementById(tabId);
                if (content) content.remove();
                tab.remove();
                adjustTabWidths();
                
                if (tab.classList.contains('active') && tabBar.children.length > 0) {
                    switchTab(tabBar.children[0]);
                }
            });*/
        });
        
        // Adjust tabs on resize
        window.addEventListener('resize', adjustTabWidths);
        
        // Initial adjustment
        adjustTabWidths();
    });

    /*
    document.addEventListener('DOMContentLoaded', function() {
        const tabBar = document.querySelector('.tab-bar');
        //const newTabBtn = document.querySelector('.new-tab-btn');
        
        // Function to adjust tab widths
        function adjustTabWidths() {
            const tabs = tabBar.querySelectorAll('.tab');
            const tabCount = tabs.length;
            const tabBarWidth = tabBar.clientWidth;
            const newTabBtnWidth = 40; // Approximate width of new tab button
            
            // Calculate available width (subtract margins)
            //const availableWidth = tabBarWidth - newTabBtnWidth - ((tabCount - 1) * 5);
            const availableWidth = tabBarWidth - ((tabCount - 1) * 5);
            
            // Calculate max tab width (minimum of 200px or equal distribution)
            const maxTabWidth = Math.min(200, availableWidth / tabCount);
            
            // Set each tab's max-width
            tabs.forEach(tab => {
            tab.style.maxWidth = `${maxTabWidth}px`;
            });
        }
        
        // Add new tab
        newTabBtn.addEventListener('click', function() {
            const tabTitle = `New Tab ${document.querySelectorAll('.tab').length + 1}`;
            const tab = document.createElement('div');
            tab.className = 'tab';
            tab.setAttribute('title', tabTitle);
            tab.innerHTML = `
            <span class="tab-title">${tabTitle}</span>
            <span class="tab-close">×</span>
            `;
            
            // Add click handler for the new tab
            tab.addEventListener('click', function() {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            });
            
            // Add close button handler
            tab.querySelector('.tab-close').addEventListener('click', function(e) {
            e.stopPropagation();
            tab.remove();
            adjustTabWidths();
            });
            
            tabBar.appendChild(tab);
            adjustTabWidths();
        });
        
        // Initialize tab click handlers
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            });
            
            tab.querySelector('.tab-close').addEventListener('click', function(e) {
            e.stopPropagation();
            tab.remove();
            adjustTabWidths();
            });
        });
        
        // Adjust tabs on resize
        window.addEventListener('resize', adjustTabWidths);
        
        // Initial adjustment
        adjustTabWidths();
    });*/
</script>