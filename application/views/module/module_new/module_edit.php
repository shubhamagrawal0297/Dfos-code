<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
?>
<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    .action_btn {
        margin-right: 5px;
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

    a#linkedit:hover {
        text-decoration: none;
    }

    .select2-dropdown {
        z-index: 1050 !important;
    }

    .select2-container {
        text-align: left;
    }

    .select2-search__field {
        width: 100% !important;
    }

    .back-btn {
        float: right;
        margin-top: -48px;
    }

    .module-details {
        background-color: #3699FF;
        margin-right: 77px;
        color: #FFFFFF;
    }

    .module-details:hover {
        color: #FFFFFF;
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

    /* @maulik@01012025 */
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

    /* @maulik@07012024 */
    .error_text {
        font-weight: 600;
        font-size: 18px;
    }

    /* end */
</style>
<div class="m-content">

    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <?php if (!empty($edit_data)) { ?>
        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">

            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Module Edit
                            </h3>
                        </div>
                        <div>
                            <!-- <a href="<?= site_url(); ?>admin/module/info/<?= $module_id ?>" class="btn btn-info back-btn" style="margin-right: 234px;"><img src="<?= site_url() ?>assets/image_used/module_details_icon.svg" style="height:16px;" /> Module Info</a> -->
                            <!-- <a href="<?= site_url(); ?>admin/module/details/<?= $module_id ?>" class="btn btn-info back-btn" style="margin-right: 77px;"><img src="<?= site_url() ?>assets/image_used/module_details_icon.svg" style="height:16px;" /> Module Details</a> -->
                        </div>
                        <!-- <span>
                                <a href="<?= site_url('admin/module/list/new'); ?>" class="btn btn-dark back-btn">Back</a>
                            </span> -->
                        <div>
                            <!-- <a href="<?= site_url('admin/module/list/new'); ?>" class="btn btn-dark back-btn">Back</a> -->
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <div class="m-portlet__body">
                    <form id="module-edit-form" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/module/new/update" enctype="multipart/form-data">

                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <input type="hidden" name="company_id" value="<?= $company_id; ?>">
                        <input type="hidden" name="module_id" value="<?= $module_id; ?>">

                        <div class="m-portlet__body">
                            <div class="row">
                                <?php if ($user_role != 5) : ?>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-label">
                                                Module Type
                                            </label>
                                            <select class="form-control" name="module_type" id="module_id_id" required>
                                                <?php
                                                foreach ($moduletype_list as $key => $value) {
                                                    if ($value->module_name != 'audit') {
                                                ?>
                                                        <option value="<?= $value->module_name; ?>" <?= $edit_data && $value->module_name == $edit_data->module_type ? "selected" : ""; ?>><?= $value->display_module_name; ?></option>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="example-email-input" class="form-label">
                                                Module Name
                                            </label>
                                            <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->module_name : ''; ?>" id="module_name" name="module_name" required="">
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($user_role == 5) : ?>
                                    <input type="hidden" name="module_type" value="<?= $edit_data->module_type ?>">
                                <?php endif; ?>
                                <div class="col-md-6">
                                    <div class="form-group d-flex align-items-center flex-wrap mt-3" style="gap: 30px;">
                                        <!-- IOT Tab Checkbox -->
                                        <?php if ($edit_data && $edit_data->module_type == "audit") : ?>
                                            <div class="m-checkbox-inline mt-1">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="is_iot_tab" value="1" <?= ($edit_data->is_iot_tab == 1) ? "checked" : ''; ?>>
                                                    Enable IOT Tab
                                                    <span></span>
                                                </label>
                                            </div>

                                        <?php endif; ?>

                                        <!-- Aggregator Module Checkbox -->
                                        <?php if ($edit_data && $edit_data->module_type == "form_via_form") : ?>
                                            <div class="m-checkbox-inline mt-1 aggregateTabDiv">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="is_aggregator" value="1" <?= ($edit_data && $edit_data->is_aggregator == 1) ? "checked" : ''; ?> >
                                                    Is Aggregator Module
                                                    <span></span>
                                                </label>
                                                <!-- <input type="checkbox" name="is_aggregator" value="1" <?= ($edit_data && $edit_data->is_aggregator == 1) ? "checked" : ''; ?> style="height:17px;width:17px;">&nbsp; Is Aggregator Module&nbsp;&nbsp;&nbsp; -->
                                            </div>

                                            <!-- Hierarchical Approval Checkbox -->
                                            <div class="m-checkbox-inline mt-1">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="is_hierarchical_approval" value="1" <?= ($edit_data->is_hierarchical_approval == 1) ? "checked" : ''; ?>>
                                                    Is Hierarchical Approval
                                                    <span></span>
                                                </label>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- @maulik@01012025 ## new ui for select module images -->
                                <div class="col-md-3">
                                    <div class="form-group d-flex align-items-center justify-content-end" style="gap: 20px; margin-top: 10px;">
                                        <!-- <div>
                                            <img src="<?= base_url('uploads/module_icons/' . $edit_data->module_image); ?>"     id="selected-image-preview"
                                                style="width: 60px; height: 60px; border-radius: 12px; background-color: #2B47FC; padding: 10px;" />
                                        </div> -->

                                        <div>
                                            <label for="select-image-btn" class="form-label mb-1">Select Module Image</label><br>
                                            <input type="hidden" name="module_image" id="module_image" value="<?= $edit_data->module_image ?>">
                                            <button type="button" id="select-image-btn" class="btn btn-primary">Select Image</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- @maulik@01012025 - ## select and upload images from image gallary -->
                                <!-- Modal for Image Gallery -->
                                <div id="image-gallery-modal" style="display: none; position: fixed; top: 10%; left: 50%; transform: translate(-50%, 0); background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); z-index: 1000;">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Select Image</h5>
                                        <button id="close-btn" type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body module-img-model-div" id="modal-body" style="height: 450px; overflow-y:auto;width: 650px;">
                                        <div style="display: flex; flex-wrap: wrap; gap: 10px;" id="image-gallery">
                                            <?php
                                            //@kiran@08122025 - Import new icons in static icons directory
                                            $static_icons = $this->ModuleModel->getModuleStaticIcons();
                                            if(!empty($static_icons)) {
                                                foreach ($static_icons as $icon) {
                                                    echo '<img src="' . site_url() . $icon['path'] . '" alt="' . $icon['filename'] . '" class="gallery-image" data-filename="' . $icon['filename'] . '" />';
                                                }
                                            }
                                            //end
                                            ?>
                                            <?php
                                            $current_company_id = $company_id;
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
                                                // foreach ($images as $image) {
                                                //     // echo '<img src="' . site_url() . 'uploads/module_logos/' . $image . '" alt="' . $image . '" class="gallery-image" />';
                                                //     echo '<img src="' . site_url() . 'uploads/' . $current_company_id . '/module_logos/' . $image . '" alt="' . $image . '" class="gallery-image" />';
                                                // }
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


                                <?php $path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id  . '/module-images/' . $edit_data->module_image; //die;
                                if (!file_exists($path)) {
                                    $module_image = site_url() . "assets/image_used/module_icons/" . $edit_data->module_image . '?v=1';
                                } else {
                                    $module_image = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/' . $edit_data->module_image . '?v=1';
                                }

                                $thumbnailImage = site_url('assets/image_used/module_control/Frame.png'); //@mitesh@10072025#ModuleThumbImage
                                ?>

                                <img id="edit-module-image" src="<?= $module_image ?>" onerror="this.onerror=null; this.src='<?= $thumbnailImage ?>';" width="90" style="border: 1px solid black;background: grey;margin-top: 10px; margin-left:17px; width: 67px; height: 67px;">

                                <input type="hidden" id="imageValue" value="<?php echo $module_image; ?>">
                                <!--@gunjan@11062024-Update color for module section with preview-->
                                <div class="col-md-12">

                                    <div class="form-group m-form__group row">
                                        <label class="form-label">Select color</label>
                                        <input style="margin-left:10px;" class="" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">
                                        <button type="button" class="btn btn-info back-btn preview" style="margin: 0px 0px 0px 24px;display:none;" data-toggle="modal" data-target="#exampleModal">
                                            Preview
                                        </button>

                                    </div>
                                </div>



                                <div id="exampleModal" class="modal">

                                    <!-- Modal content -->
                                    <div class="modal-content">
                                        <div class="modal-header" style="padding-top:0;">
                                            <h5 class="modal-title" id="exampleModalLabel"><?= $mrow->display_module_name; ?></h5>
                                            <span class="close" style="margin-top: 0;" data-dismiss="modal" aria-label="Close">&times;</span>
                                        </div>

                                        <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;margin-top: 15px;">

                                            <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="javascript:void(0)" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7); position:relative;">

                                                <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;background-color: <?= $edit_data->module_bgcolor ?>;padding-left: 16px;width: 82px;height: 82px;border-radius: 12px;font-size: 48px;box-shadow:0 6px 6px rgba(0, 0, 0, 0.7);" id="previewBackground">
                                                    <div>
                                                        <img src="" id="imgPreview" style="width: 50px;">
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <?php
                                        $tab_ar = array(
                                            "1" => "Activity",
                                            "2" => "Insights",
                                            "3" => "Forms",
                                            "4" => "Task to me",
                                            "5" => "Calendar"
                                        );
                                        ?>
                                        <label class="form-label">Selected Tab App <span style="font-size:11px;">(Note: The selected tab will be opened after clicking on the module in the app.)</span></label>
                                        <select class="form-control selected_tab_id_id" name="selected_tab_id">
                                            <option value=""></option>
                                            <?php foreach ($tab_ar as $keyTab => $tab) : ?>
                                                <option value="<?= $keyTab; ?>" <?= $edit_data->selected_tab_id == $keyTab ? 'selected' : ''; ?>><?= $tab; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group ">
                                        <?php
                                        $tab_webar = array(
                                            "1" => "Activity",
                                            "2" => "Dashboard",
                                            "3" => "Forms",
                                            "4" => "Task to me",
                                            "5" => "Calendar",
                                            "6" => "Scan Number",
                                            "7" => "Report"
                                        );
                                        ?>
                                        <label class="form-label">Selected Tab Web <span style="font-size:11px;">(Note: The selected tab will be opened after clicking on the module in the Web.)</span></label>
                                        <select class="form-control selected_tabweb_id_id" name="selected_tabweb_id">
                                            <option value=""></option>
                                            <?php foreach ($tab_webar as $keyTab => $tab) : ?>
                                                <option value="<?= $keyTab; ?>" <?= $edit_data->selected_tabweb_id == $keyTab ? 'selected' : ''; ?>><?= $tab; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <?php
                                        $page_ar = array(
                                            "0" => "No Page",
                                            "1" => "Scan Number"
                                        );
                                        ?>
                                        <label class="form-label">Selected Page App <span style="font-size:11px;">(Note: The selected page will be opened after clicking on the module in the app if you have chosen the "Forms" tab in the Selected Tab app dropdown.)</span></label>
                                        <select class="form-control selected_page_id_id" name="selected_page_id">
                                            <option value=""></option>
                                            <?php foreach ($page_ar as $keyTab => $page) : ?>
                                                <option value="<?= $keyTab; ?>" <?= $edit_data->selected_page_id == $keyTab ? 'selected' : ''; ?>><?= $page; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group ">
                                        <label class="form-label">Selected Module Department</label>
                                        <select class="form-control selected_page_id_id" name="module_department">
                                            <option value="0">Select Module Department</option>
                                            <?php foreach ($moduledepartment_list as $keyd => $moduledepartment) : ?>
                                                <option value="<?= $moduledepartment->id; ?>" <?= $edit_data->module_department == $moduledepartment->id ? 'selected' : ''; ?>><?= $moduledepartment->master_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mail_subject" style="display:<?= $edit_data && $edit_data->module_type == "facility_reservations" ? 'block' : 'none' ?>">
                                        <label for="example-email-input" class="form-label">
                                            Mail Subject
                                        </label>
                                        <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->mail_subject : ''; ?>" name="mail_subject">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <?php //@Nilesh@15102026## - File field stores module_document, so the label matches Module Document ?>
                                        <label class="form-label" for="moduleDocument">Module Document</label>
                                        <input type="file" name="moduleDocument" accept="image/*, .pdf, .doc, .docx, .xls, .xlsx" class="form-control" id="moduleDocument">
                                    </div>
                                </div>

                                <?php if ($edit_data->module_document && file_exists(MAIN_UPLOAD_PATH . $edit_data->module_document)) : ?>
                                    <div class="col-md-12">
                                        <div class="form-group m-form__group row pt-0">
                                            <a href="<?= site_url() . MAIN_UPLOAD_PATH . $edit_data->module_document ?>" target="_blank" rel="noopener">View Document</a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" class="btn btn-success">
                                            Submit
                                        </button>
                                        <a href="<?= site_url(); ?>admin/module/list/new" class="btn btn-secondary">
                                            Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    <?php } ?>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

module-img-model-div
<style>
    @media (max-width: 767px) {
        div.module-img-model-div{
            width: 360px !important;
        }
    }
</style>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).on('click', '.dropbtn', function() {
        if ($(".dropdown-content").is(":visible")) {
            $('.dropdown-content').hide();
        } else {
            $('.dropdown-content').show();
        }
    });
    $(".selected_tab_id_id").select2({
        placeholder: "Select Tab",
    });
    $(".selected_page_id_id").select2({
        placeholder: "Select Page",
    });
    $(".selected_tabweb_id_id").select2({
        placeholder: "Select Tab",
    });
    $("#module_id_id").select2({
        placeholder: "Select Module",
    }); //@kiran@03022026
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
    $(document).on('change', '#module_id_id', function() {
        var module_type = $(this).val();
        if (module_type == "audit") {
            $(".iotTabDiv").css("display", "block");
        } else {
            $(".iotTabDiv").css("display", "none");
        }
        if (module_type == "facility_reservations") {
            $(".mail_subject").css("display", "block");
        } else {
            $(".mail_subject").css("display", "none");
        }
    });

    //@gunjan@11062024@ code added to preview background color and module image while updating
    $("#imgInput").change(function() {
        $(".preview").show();
        var bgColor = $("#module_bgcolor").val();

        if (this.files && this.files[0]) {

            var reader = new FileReader();

            reader.onload = function(e) {
                $('#imgPreview').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
            $("#previewBackground")
                .css("background", this.value);
        }
    });

    $("#module_bgcolor").change(function() {
        $(".preview").show();
        var previewImage = $("#imgInput").val();
        $("#previewBackground").css("background", this.value);
        if (previewImage == '' || previewImage == undefined) {
            // var path = $("#edit-module-image").attr("src");
            var path = $("#selected-image-preview").attr("src");
            if (path == '') {
                path = $("#edit-module-image").attr("src");
            }
            $('#imgPreview').attr('src', path);
        }
    });
</script>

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
                // document.getElementById('selected-image-preview').src = this.src;
                document.getElementById('edit-module-image').src = this.src;
                // document.getElementById('selected-image-preview').style.display = 'block';

                // Close the modal
                document.getElementById('image-gallery-modal').style.display = 'none';
                document.getElementById('overlay').style.display = 'none';
                // var imagePath = $('#selected-image-preview').attr('src');
                var imagePath = $('#edit-module-image').attr('src');
                // $('#selected-image-preview').show();
                $('#imgPreview').attr('src', imagePath);
                $(".preview").show();
            });
        });
    });

    document.getElementById('close-btn').addEventListener('click', function() {
        document.getElementById('image-gallery-modal').style.display = 'none';
        document.getElementById('overlay').style.display = 'none';
    });
</script>
<style>
    #module-edit-form .module-name-error {
        display: block;
        margin-top: 6px;
        color: #EF4444;
        font-size: 13px;
        font-weight: 500;
    }
    #module-edit-form #module_name.is-invalid {
        border-color: #EF4444 !important;
    }
</style>
<script type="text/javascript">
    // @Nilesh@13102026 - reject a module name that is empty or only spaces
    $(function () {
        var $form = $('#module-edit-form');
        var $moduleName = $form.find('#module_name');
        if (!$form.length || !$moduleName.length || typeof $.fn.validate !== 'function') {
            return;
        }

        $form.validate({
            rules: {
                module_name: {
                    required: true,
                    normalizer: function (value) {
                        return $.trim(value);
                    }
                }
            },
            messages: {
                module_name: {
                    required: 'Module Name is required.'
                }
            },
            errorClass: 'module-name-error',
            errorElement: 'p',
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element);
            },
            submitHandler: function (form) {
                $moduleName.val($.trim($moduleName.val()));
                form.submit();
            }
        });
    });
</script>
<!-- end@maulik -->