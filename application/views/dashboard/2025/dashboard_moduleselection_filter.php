<?php if (!empty($all_data->modules)): ?>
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

    $maxModuleTobeShown = 12;
    ?>

    <style>
        .category-title {
            margin-top: 10px;
            border-radius: 8px;
            padding: 2px;
        }

        .category-label {
            padding: 12px 20px 12px 20px;
            background: white;
            color: #33343A;
            border-bottom: 2px solid #f2f3f8;
        }

        .module-section {
            width: 100%;
            border-radius: 8px;
            background: #f0f2f4;
        }

        .module-content{
            background:white;
        }

        .select2-selection.select2-selection--single .select2-selection__rendered {
            white-space: normal !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        .btn-show-more {
            color: #6C7D91 !important;
            border-radius: 8px;
        }

        .rounded-shadow {
            border-radius: 10px;
            overflow: hidden;   /* FIXES SHARP EDGES */
        }
    </style>

    <div class="browser-window mt-[5px]">
        <?php
        if (false) {
        ?>
            <div class="tab-container" style="align-items: center;">
                <button class="scroll-btn scroll-left" disabled>
                    <img src="<?= site_url() ?>assets/image_used/arrow-left.svg" />
                </button>
                <div class="tab-bar-wrapper">
                    <div class="tab-bar">
                        <?php
                        $i = 0;
                        foreach ($all_data->categories as $mkey => $mrow): ?>
                            <?php

                            $moduleCategoryName = $mrow->module_category;
                            if (!$moduleCategoryName) {
                                continue;
                            }

                            $i++;
                            ?>
                            <div class="tab <?= $i == 1 ? 'active' : ''; ?>"
                                data-tab="tab-<?= htmlspecialchars($mrow->module_category_id) ?>"
                                data-target="#div-<?= htmlspecialchars($mrow->module_category_id) ?>"
                                title="<?= htmlspecialchars($moduleCategoryName) ?>">
                                <span class="tab-title">
                                    <img class="inactiveTabImg" src="<?= site_url() ?>assets/image_used/Favicon - Tab 1.svg" />
                                    <img class="activeTabImg" src="<?= site_url() ?>assets/image_used/WOOHOO - Sign.svg" />
                                    <?= htmlspecialchars($moduleCategoryName) ?>
                                </span>
                                <!-- <span class="tab-close">×</span> -->
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button class="scroll-btn scroll-right">
                    <img class="inactiveTabImg" src="<?= site_url() ?>assets/image_used/arrow-right.svg" />
                </button>
            </div>
        <?php
        }
        ?>

        <div style="margin-top:20px">
            <?php
            $j = 0;
            foreach ($all_data->modules as $categoryData):
                $categoryModules = $categoryData->category_modules;
            ?>
                <div class="category-title">
                    <div class="text-[15px] category-label">
                        <b><?= $categoryData->module_category; ?></b>
                        <?php
                        if (false && count($categoryModules) > $maxModuleTobeShown) {
                        ?>
                            <button class="btn-show-more flex items-center gap-2 bg-[#e5f2ffeb] hover:bg-[#32936F29] text-gray-700 text-sm font-semibold py-1 px-3 transition duration-200 float-right">
                                Show More
                                <span class="arrow-icon transition-transform duration-300">▼</span>
                            </button>

                        <?php
                        }
                        ?>
                    </div>
                    <div class="bg-white" id="div-<?= htmlspecialchars($categoryData->module_category_id) ?>">
                        <div class="bg-[#F8FAFC] border-[1px] border-solid border-[#F1F3F9] pt-[0px] pb-[0px]">
                            <div class="justify-between">
                                <div class="module-content">
                                    <div class="grid grid-cols-1 lg:grid-cols-3 xl:grid-cols-3 gap-4 p-[18px]">
                                        <?php

                                        foreach ($categoryModules as $key => $value): ?>
                                            <?php
                                            $moduleCategoryName = $value->module_category;
                                            if (!$moduleCategoryName) {
                                                continue;
                                            }
                                            //@bhavesh@19032025 - Not to show empty module list
                                            $moduleName = $value->module_name;
                                            if (!$moduleName) {
                                                continue;
                                            }
                                            $j++;
                                            ?>

                                            <?php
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
                                                <a <?php if ($target == 1)
                                                        echo 'target="_blank" rel="noopener noreferrer"'; ?>
                                                    class="shadow rounded-shadow flex text-decoration-none animate appIcon flat-shadow text-white pointer 
                                                        <?= $value->show_expiry_alert_on_click != 1 ? 'show-loader' : '' ?>"
                                                    module-name-attr="<?= htmlspecialchars($value->module_name, ENT_QUOTES, 'UTF-8'); ?>"
                                                    onclick="return handleModuleExpiry(
                                                            <?= $value->show_expiry_alert_on_click ?>, 
                                                            '<?= addslashes($value->show_expiry_alert_on_click_message) ?>'
                                                        )" href="<?= $url ?>">

                                                    <div class="py-[10px] px-[10px] module-section">
                                                        <img src="<?= $image_url; ?>?v=1" alt=""
                                                            style="float: left; width: 67px; height: 67px; object-fit: cover; border-radius:6.7px" />
                                                        <div class="ml-[80px]">
                                                            <p class="text-[10px] lg:text-[14px] text-[#33343A] font-semibold w-[240px]"
                                                                style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                                <?= $value->module_name; ?>
                                                            </p>

                                                            <p class="text-[10px] lg:text-[12px] text-[#45464E] mt-[6px]">
                                                                <!-- Expiring on 31 August 2026 //commented by @kiran@16072025 -->
                                                                <?php
                                                                //@kiran@16072024 - Display Module mapped user count in new module list
                                                                if (isset($value->user_count)) {
                                                                    if ($value->user_count == 0 || $value->user_count == 1) {
                                                                        echo "<b>" . $value->user_count . "</b> &nbsp;&nbsp;Connected User";
                                                                    } else {
                                                                        echo "<b>" . $value->user_count . "</b>&nbsp;&nbsp;Connected Users";
                                                                    }
                                                                }
                                                                //end@kiran@16072025
                                                                ?>
                                                            </p>

                                                            <!-- //@kiran@10102025 - 396353 - License expiring message flashing on Module and correction of date format for Project Detail -->
                                                            <?php
                                                            // @Nilesh@01042025##-external reports dyanmic laber fetch
                                                            $expirySoonDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
                                                                array(
                                                                    'labelKey' => 'module_expiring_soon',
                                                                    'company_id' => $company_id
                                                                )
                                                            );
                                                            // end
                                                            $licenseExpiringMsg = $value->expiring_soon == 1 ?
                                                                [
                                                                    "label" => isset($expirySoonDynamicName->label_name) ? $expirySoonDynamicName->label_name : 'Expiring Soon',
                                                                    "class" => "expiring-soon-cls btn-active"
                                                                ] :
                                                                [
                                                                    "label" => 'Active',
                                                                    "class" => "btn-active"
                                                                ];
                                                            ?>
                                                            <style>
                                                                .expiring-soon-cls {
                                                                    width: auto !important;
                                                                    color: #a64d50 !important;
                                                                    background: #f6cfd3 !important;
                                                                    font-weight: bold;
                                                                    padding-left: 15px;
                                                                    padding-right: 15px;
                                                                }

                                                                button.btn-active.expiring-soon-cls:hover {
                                                                    width: auto !important;
                                                                    color: #a64d50 !important;
                                                                    background: #f6cfd3 !important;
                                                                    font-weight: bold;
                                                                }
                                                            </style>
                                                            <button class="btn <?= $licenseExpiringMsg['class']; ?> mt-0 float-right mr-0"
                                                                style="line-height:12px;height:25px;">
                                                                <?php if ($licenseExpiringMsg['label'] != 'Active'): ?>
                                                                    <marquee scrollamount="5"><?= $licenseExpiringMsg['label']; ?></marquee>
                                                                    <!-- @kiran@21112025 - Marquee effect added for expire message -->
                                                                <?php else: ?>
                                                                    <?= $licenseExpiringMsg['label']; ?>
                                                                <?php endif; ?>
                                                            </button>
                                                            <!-- end -->

                                                        </div>
                                                    </div>
                                                </a>


                                            <?php
                                            }
                                            ?>
                                            <!-- @maulik@09012025 ## if Add module checkbox is checked in user persona then Add module icon is only show to IT admin only -->
                                        <?php endforeach; ?>
                                        <?php if (($user_role == 2 || ($group_id && $isAddModuleAvailable && $user_role == 7)) && false): ?>
                                            <div
                                                class="col-md-3 bg-[#F8FAFC] border-[1px] border-solid border-[#F1F3F9] pt-[5px] pb-[5px] pl-[0] pr-[0]">
                                                <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                                                    <a data-toggle="modal" data-target="#exampleModal_<?= $value->module_id; ?>"
                                                        class="text-decoration-none animate appIcon flat-shadow text-white pointer mt-[2px]"
                                                        style="width: 82px;height: 82px; cursor: pointer; border-radius: 12px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: #5670F1; display: inline-block">
                                                        <!-- <span class="fa fa-plus modulePopup " data-toggle="modal" data-target="#exampleModal_<?= $value->module_id; ?>" style="font-size: 40px; line-height: 80px; margin-left: 25px;"></span> -->
                                                        <img src="<?= site_url(); ?>assets/image_used/add_icon.svg"
                                                            style="margin-top: 24px; width: 26px; margin-left: 28px;">
                                                        <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select text-black"
                                                            style="font-size: 10px;margin-top: 10px; text-align: center; color: #fff !important; ">
                                                            Add Module</div>
                                                    </a>
                                                </div>

                                            </div>
                                            <!-- <div id="exampleModal_<?= $value->module_id; ?>" class="modal"> -->
                                            <div class="modal fade" id="exampleModal_<?= $value->module_id; ?>" tabindex="-1" role="dialog"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document" style="max-width:500px;">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"> <?= $moduleCategoryName; ?> </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span
                                                                    aria-hidden="true"> &times; </span> </button>
                                                        </div>
                                                        <!-- Modal content -->
                                                        <div class="modal-body">
                                                            <form class="m-form m-form--fit m-form--label-align-right module-add-form"
                                                                id="datanew" method="post" action="<?= site_url(); ?>admin/dashboard/module_add"
                                                                enctype="multipart/form-data">
                                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <input type="hidden" name="company_id" value="<?= $company_id; ?>">

                                                                <div class="m-portlet__body">
                                                                    <input type="hidden" name="module_type" id="module_name"
                                                                        value="<?= $value->module_type; ?>">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Module Name <span
                                                                                        style="color: red; font-weight:700;">*</span>
                                                                                    <!-- @maulik@20092024 - add * to show required field -->
                                                                                </label>
                                                                                <input placeholder="Enter Module Name"
                                                                                    class="form-control m-input" type="text" value=""
                                                                                    name="module_name" required="" autocomplete="off">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <?php
                                                                    if (is_numeric($value->module_category_id)) { //Provide a module selection if no module department assinged
                                                                    ?>
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="form-group">
                                                                                    <?php
                                                                                    if ($value->module_department) {
                                                                                    ?>
                                                                                        <input type="hidden" name="module_department"
                                                                                            value="<?= $value->module_department; ?>">
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                    <label for="example-email-input" class="form-label">
                                                                                        Module Type
                                                                                    </label>
                                                                                    <select placeholder="Module Type"
                                                                                        class="form-control m-input DynamicSelect"
                                                                                        name="module_type" style="width: 100%;">
                                                                                        <?php foreach ($moduletype_list as $key => $value) { ?>
                                                                                            <option value="<?= $value->module_name ?>">
                                                                                                <?= $value->display_module_name ?></option>
                                                                                        <?php } ?>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php
                                                                    }
                                                                    ?>

                                                                    <?php if ($value->module_type == "form_via_form"): ?>
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="form-group">
                                                                                    <div class="m-checkbox-list">
                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                            <input type="checkbox" value="1" name="is_aggregator">Is
                                                                                            Aggregator Module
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
                                                                                    Module Image <span
                                                                                        style="color: red; font-weight:700;">*</span>
                                                                                </label>
                                                                                <input type="hidden" name="module_image" class="module_image"
                                                                                    value="">
                                                                                <div>
                                                                                    <button type="button"
                                                                                        class="btn btn-success select-image-btn">Select
                                                                                        Image</button>
                                                                                </div>
                                                                                <div class="image-preview-container" style="margin-top: 10px;">
                                                                                    <img src="" class="selected-image-preview"
                                                                                        style="max-width: 85px; display:none;" />
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <label class="form-label">Select color</label>
                                                                                <input class="form-control m-input module_bgcolor col-md-1 p-0"
                                                                                    type="color" id="module_bgcolor" name="module_bgcolor"
                                                                                    value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!--@end-->
                                                                </div>
                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                    <div class="m-form__actions">
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <button type="button" title="Preview Image"
                                                                                    style="width: 145px; color:#6C7D91; display:none;"
                                                                                    class="btn btn-add preview" data-toggle="modal"
                                                                                    data-target="#exampleModal">Preview Image</button>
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
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <div class="p-0">
        <p class="dashboard-no-result">Search result not found</p>
    </div>
<?php endif; ?>

<!-- @maulik@01012025 - ## select and upload images from image gallary -->
<script type="text/javascript">
    var selectImageBtn = document.getElementById('select-image-btn');
    if (selectImageBtn) {
    selectImageBtn.addEventListener('click', function() {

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
    }

    var galleryCloseBtn = document.getElementById('close-btn');
    if (galleryCloseBtn) {
        galleryCloseBtn.addEventListener('click', function() {
            document.getElementById('image-gallery-modal').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        });
    }
</script>

<script type="text/javascript">
    function bindModuleAddFormImageCheck() {
        if (typeof jQuery === 'undefined') {
            return;
        }
        jQuery(document).ready(function() {
            jQuery('.module-add-form').on('submit', function(e) {
                var imageSrc = jQuery('#imgPreview').attr('src');
                if (!imageSrc) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Module image is required.',
                        icon: 'error',
                    });
                    e.preventDefault();
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindModuleAddFormImageCheck);
    } else {
        bindModuleAddFormImageCheck();
    }
</script>
<!-- @kiran@21112025 -->
<script>
    // Simple marquee restart for tab changes
    function restartMarquees() {
        const marquees = document.querySelectorAll('marquee');
        marquees.forEach(marquee => {
            // Stop and restart the marquee
            marquee.stop();
            setTimeout(() => {
                marquee.start();
            }, 10);
        });
    }

    // Restart marquees when tabs are clicked
    document.addEventListener('click', function(e) {
        if (e.target.closest('.tab')) {
            setTimeout(restartMarquees, 100);
        }
    });

    // Also restart when browser tab becomes visible
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            setTimeout(restartMarquees, 100);
        }
    });

    //@kiran@27112025#showExpireOnModuleclick
    function handleModuleExpiry(is_expired, message) {
        // Convert to number and check
        if (parseInt(is_expired) === 1) {
            let module_name_attr = event.currentTarget.getAttribute('module-name-attr') || 'This module';
            Swal.fire({
                title: 'Module Expired - ' + module_name_attr,
                text: message || 'This module has expired and is no longer accessible.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return false; // Prevent default action
        }
        return true; // Allow default action
    }
    //end@kiran@27112025
</script>
<!-- end -->