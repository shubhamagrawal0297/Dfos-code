<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];
$company_id = $this->session->userdata('company_data')['company_id'];
$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
$array_arg = array("company_id" => $this->company_id, "user_type" => $user_data->user_type, "user_modules" => $user_data->user_modules, 'search_data' => $search_data);
$color_array = array("#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73");

?>
<style>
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
        background-color: hsl(0deg 100% 50%) !important;
    }

    .orange-background {
        background-color: hsl(25.18deg 100% 50%) !important;
    }

    /* end */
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
    /* #showLoader@Maulik@09072024 - show loader in module screen */
    #loading_ajax{
        display: block;
    }
    /* end@maulik */
</style>

<?php if (!empty($moduletype_list)) : ?>
    <?php foreach ($moduletype_list as $mkey => $mrow) :?>
        <div class="tabs tabs-style-bar" id="uniquefilterids_<?= $mkey; ?>">
            <div class="text-left wec-text">
                <strong><?= $mrow->display_module_name; ?></strong>
            </div>
            <div class="content-wrap">
                <div class="col-md-12 row" style="margin-top: 2%;">
                    <?php
                    $random_keys = array_rand($color_array, 1);
                    $array_arg['module_type'] = $mrow->module_name;
                    $module_list = $this->ModuleModel->getAssignedModule($array_arg);
                    // echo "<pre>";print_r($module_list);
                    if (!empty($module_list) && $module_list != false) {
                        foreach ($module_list as $key => $value) {
                            $url = site_url() . "admin/module/dashboard/selection?module_id=" . $value->module_id;
                            $image_url = $value->module_image;
                            $module_list = $this->ModuleModel->getAssignedModule($array_arg);
                            $module_document = $value->module_document;
                            // #Maulik-28-03-2024 module status label
                            $expiryStatus = $this->ModuleModel->checkModuleExpiry($value->expiry_date);
                            // end

                            if ($user_role == 5){
                                $pend_arg = (object) array("module_id"=>$value->module_id,"user_id"=>$this->user_id,"filter_status"=>1);
                                $pend_arg->is_totaltask = 1;
                                $totalCount = $this->Sitefunction->getPendingTasksCount($pend_arg);
                            }
                    ?>
                            <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
                                <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                                    <?php
                                    $moduleDocPath = MAIN_UPLOAD_PATH . $module_document;
                                    if ($module_document && file_exists($moduleDocPath)) : ?>
                                        <div style="position: relative;">
                                            <!-- <a href="<?= site_url() . $moduleDocPath ?>" target="_blank"><i class="fa fa-info-circle info-icon" id="info-icon-<?php echo $value->module_id ?>" module-id="<?php echo $value->module_id ?>"></i></a> -->
                                            <a href="<?= site_url() . $moduleDocPath ?>" target="_blank"><img src="<?= site_url() . MAIN_UPLOAD_PATH ?>assets/image_used/module_edit_info_icon.svg" class="fa fa-info-circle info-icon" id="info-icon-<?php echo $value->module_id ?>" module-id="<?php echo $value->module_id ?>"></a>
                                        </div>
                                    <?php endif; ?>
                                    <!-- @Maulik 09-05-2024 show pending task counts -->
                                    <?php if($user_role == 5) :?>
                                        <div style="position: relative;">
                                            <span class="badge text-bg-secondary pendingCount"><?= ($totalCount > 0) ? $totalCount : '' ?></span>
                                        </div>
                                    <?php endif;?>
                                    <!-- end -->
                                    <?php if ($value->module_type == 'link') {
                                        $bgColor = $expiryStatus['status_label'] === 'Deactivated' ? '#809AB3' : $color_array[$key % 78];
                                    ?>
                                        <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $value->url; ?>" target="_blank" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $bgColor; ?>; position:relative;"> -->
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $value->url; ?>" target="_blank" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?php if($value->module_bgcolor!=''){ echo $value->module_bgcolor;} else { echo $bgColor; } ?>; position:relative;">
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
                                                        <!-- <?= $expiryStatus['status_label'] === 'Deactivated' || $expiryStatus['status_label'] === 'Expired' ? $expiryStatus['status_label'] : $expiryStatus['status_label'] . ' Days <br>Left'; ?> -->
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
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" onclick="return showExpiryPopup('<?= $expiryStatus['is_module_expire'] ?>','<?= $expiryStatus['module_expire_msg'] ?>')" href="<?= $url; ?>" style="width: 82px;height: 82px;font-size: 48px;border-radius: 12px;background-color: <?php if($value->module_bgcolor!=''){ echo $value->module_bgcolor;} else { echo $bgColor; } ?>; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7); position:relative;">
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
                                                        <!-- <?= $expiryStatus['status_label'] === 'Deactivated' || $expiryStatus['status_label'] === 'Expired' ? $expiryStatus['status_label'] : $expiryStatus['status_label'] . ' Days <br>Left'; ?> -->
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
                                    <?php } else {
                                        $bgColor = $expiryStatus['status_label'] === 'Deactivated' ? '#809AB3' : $color_array[$key % 78];
                                    ?>
                                        <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $url; ?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $bgColor; ?>; position:relative;"> -->
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?= $url; ?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?php if($value->module_bgcolor!=''){ echo $value->module_bgcolor;} else { echo $bgColor; } ?>; position:relative;">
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
                                                        <!-- <?= $expiryStatus['status_label'] === 'Deactivated' || $expiryStatus['status_label'] === 'Expired' ? $expiryStatus['status_label'] : $expiryStatus['status_label'] . ' Days <br>Left'; ?> -->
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
                        <?php
                        }
                    } else {
                        if ($user_role != 2) {
                        ?>
                            <style type="text/css">
                                div#uniquefilterids_<?= $mkey; ?> {
                                    display: none !important;
                                }
                            </style>
                    <?php }
                    } ?>
                    <?php if ($user_role == 2) : ?>
                        <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
                            <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                                <!-- <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" style="width: 82px;height: 82px; cursor: pointer; border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?= $color_array[2]; ?>"> -->
                                <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" style="width: 82px;height: 82px; cursor: pointer; border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?php if($value->module_bgcolor!=''){ echo $value->module_bgcolor;} else { echo $color_array[2]; } ?>">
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
                                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/dashboard/module_add" enctype="multipart/form-data">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                        <input type="hidden" name="company_id" value="<?= $company_id; ?>">

                                        <div class="m-portlet__body">
                                            <!-- <div class="form-group m-form__group row"> -->
                                            <input type="hidden" name="module_type" value="<?= $mrow->module_name; ?>">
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
                                                <input class="form-control m-input" type="hidden" value="" name="module_image" value="" id="moduleImage_<?= $mrow->module_name; ?>">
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
                                                            <a class="moduleImage_<?= $mrow->module_name; ?>" onclick="functionchangeImag('<?= $mrow->module_name; ?>','<?= $value; ?>');" data-rel="<?= $value; ?>">
                                                                <img src="<?= site_url(); ?>assets/image_used/module_icons/<?= $value; ?>" width="20" height="15">
                                                            </a>
                                                        <?php
                                                        endforeach;
                                                        ?>
                                                    </div>

                                                    <img src="" class="module_image_preview" id="module_image_preview_<?= $mrow->module_name; ?>" onerror="this.style.display = 'none';" alt="" />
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
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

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