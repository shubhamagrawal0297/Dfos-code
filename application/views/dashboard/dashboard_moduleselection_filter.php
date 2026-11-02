<?php if (!empty($module_list)) : ?>
    <?php
    $thumbnailImage = base_url(THUMB_IMAGE);//@mitesh@10072025#ModuleThumbImage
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
    <?php foreach ($module_list as $mkey => $mrow) : ?>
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
        ?>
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
                                                    <img src="<?= $image_url; ?>" onerror="this.onerror=null; this.src='<?=$thumbnailImage?>';" style="width: 50px;">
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
                                        <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer show-loader" onclick="return showExpiryPopup('<?= $expiryStatus['is_module_expire'] ?>','<?= $expiryStatus['module_expire_msg'] ?>')" href="<?= $url; ?>" style="width: 82px;height: 82px;font-size: 48px;border-radius: 12px;background-color: <?= $divBgColor; ?>; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7); position:relative;"> -->
                                        
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer 
                                                <?= $value->show_expiry_alert_on_click != 1 ? 'show-loader' : ''; ?>"
                                        module-name-attr="<?= htmlspecialchars($value->module_name, ENT_QUOTES, 'UTF-8'); ?>"
                                        onclick="return handleModuleExpiry(
                                            <?= $value->show_expiry_alert_on_click ?>, 
                                            '<?= addslashes($value->show_expiry_alert_on_click_message) ?>'
                                        )" href="<?= $url; ?>" style="width: 82px; 
                                                height: 82px; 
                                                font-size: 48px; 
                                                border-radius: 12px; 
                                                background-color: <?= $divBgColor; ?>; 
                                                box-shadow: 0 6px 6px rgba(0, 0, 0, 0.7); 
                                                position: relative;">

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
                                                    <img src="<?= $image_url; ?>" onerror="this.onerror=null; this.src='<?=$thumbnailImage?>';" style="width: 50px;">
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
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer <?= $value->show_expiry_alert_on_click != 1 ? 'show-loader' : ''; ?>" href="<?= $url; ?>" module-name-attr="<?= htmlspecialchars($value->module_name, ENT_QUOTES, 'UTF-8'); ?>" onclick="return handleModuleExpiry(
                                            <?= $value->show_expiry_alert_on_click ?>, 
                                            '<?= addslashes($value->show_expiry_alert_on_click_message) ?>'
                                        )" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $divBgColor; ?>; position:relative;">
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
                                                    <img src="<?= $image_url; ?>" onerror="this.onerror=null; this.src='<?=$thumbnailImage?>';" style="width: 50px;">
                                                </div>
                                            </div>
                                        </a>
                                    <?php } ?>
                                </div>
                                <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select text-black" style="height: 4.5em;font-size: 14px;margin-top: 10px; width:100%;">
                                    <?= $value->module_name; ?>
                                    <!-- //@kiran@10102025 - 396353 - License expiring message flashing on Module and correction of date format for Project Detail -->
                                    <?php
                                        if($value->expiring_soon == 1):
                                    ?>
                                    <style>
                                        .expiring-soon-cls{
                                            width: auto !important;
                                            color: red !important;
                                            background: none;
                                            width: 100% !important;
                                        }
                                    </style>
                                    <?php 
                                        // @Nilesh@01042025##-external reports dyanmic laber fetch
                                        $expirySoonDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
                                            array(
                                                'labelKey' => 'module_expiring_soon',
                                                'company_id' => $company_id
                                            )
                                        );
                                    ?>
                                    <button class="btn btn-active expiring-soon-cls mt-0 float-right mr-0 p-0 pt-1" style="background:#f6cfd3 !important;color:#a64d50 !important;font-weight:bold;">
                                        <marquee scrollamount="5"><?= isset($expirySoonDynamicName->label_name) ? $expirySoonDynamicName->label_name : 'Expiring Soon';  ?></marquee> <!-- @kiran@21112025 - Marquee effect added for expire message -->
                                    </button>
                                    <?php endif;?>
                                    <!-- end -->
                                </div>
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
                            <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select text-black" style="height: 4.5em;font-size: 14px;margin-top: 10px; width:100%;">Add Module</div>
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
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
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
                                                    <select class="form-control m-input DynamicSelect"  required="" name="module_type" style="width: 100%;height: 5%;">
                                                        <option selected disabled> Select Module Type</option>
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
    <?php endforeach; ?>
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