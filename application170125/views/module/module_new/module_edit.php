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

</style>
<div class="m-content">
    <?php if (!empty($edit_data)) { ?>
        <div class="row">
            <div class="col-md-12">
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
                                <a href="<?= site_url(); ?>admin/module/details/<?= $module_id ?>" class="btn btn-info back-btn" style="margin-right: 77px;"><img src="<?= site_url() ?>assets/image_used/module_details_icon.svg" style="height:16px;" /> Module Details</a>
                            </div>
                            <!-- <span>
                                <a href="<?= site_url('admin/module/list/new'); ?>" class="btn btn-dark back-btn">Back</a>
                            </span> -->
                            <div>
                                <a href="<?= site_url('admin/module/list/new'); ?>" class="btn btn-dark back-btn">Back</a>
                            </div>
                        </div>
                    </div>
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/module/new/update" enctype="multipart/form-data">

                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

                        <input type="hidden" name="company_id" value="<?= $company_id; ?>">
                        <input type="hidden" name="module_id" value="<?= $module_id; ?>">

                        <div class="m-portlet__body">
                            <?php if ($user_role != 5) : ?>
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Module Type
                                    </label>
                                    <select class="form-control" name="module_type" id="module_id_id" required>
                                        <?php
                                        foreach ($moduletype_list as $key => $value) {
                                            if($value->module_name != 'audit'){
                                        ?>
                                            <option value="<?= $value->module_name; ?>" <?= $edit_data && $value->module_name == $edit_data->module_type ? "selected" : ""; ?>><?= $value->module_name; ?></option>
                                        <?php 
                                            }
                                        }
                                        ?>
                                    </select>

                                    <div class="mt-3 ml-3 iotTabDiv" style="display:<?= $edit_data && $edit_data->module_type == "audit" ? 'block' : 'none' ?>">
                                        <input type="checkbox" name="is_iot_tab" value="1" <?= ($edit_data && $edit_data->is_iot_tab == 1) ? "checked" : ''; ?> style="height:17px;width:17px;">&nbsp; Enable IOT Tab&nbsp;&nbsp;&nbsp;
                                    </div>

                                    <div class="mt-3 ml-3 aggregateTabDiv" style="display:<?= $edit_data && $edit_data->module_type == "form_via_form" ? 'block' : 'none' ?>">
                                        <input type="checkbox" name="is_aggregator" value="1" <?= ($edit_data && $edit_data->is_aggregator == 1) ? "checked" : ''; ?> style="height:17px;width:17px;">&nbsp; Is Aggregator Module&nbsp;&nbsp;&nbsp;
                                    </div>

                                    <div class="mt-3 ml-3" style="display:<?= $edit_data && $edit_data->module_type == "form_via_form" ? 'block' : 'none' ?>">
                                        <input type="checkbox" name="is_hierarchical_approval" value="1" <?= ($edit_data && $edit_data->is_hierarchical_approval == 1) ? "checked" : ''; ?> style="height:17px;width:17px;">&nbsp; Is Hierarchical Approval&nbsp;&nbsp;&nbsp;
                                    </div>

                                </div>
                            <?php endif; ?>

                            <?php if ($user_role == 5) : ?>
                                <input type="hidden" name="module_type" value="<?= $edit_data->module_type ?>">
                            <?php endif; ?>

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Module Name
                                </label>
                                <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->module_name : ''; ?>" name="module_name" required="">
                            </div>

                            <!-- <div class="form-group m-form__group row">
                          <label for="example-email-input" class="form-label">
                              Dashboard URL
                          </label>
                          <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->url : ''; ?>" name="url">
                      </div> -->

                            <div class="form-group m-form__group row">
                                <input class="form-control m-input" type="hidden" name="oldmodule_image" value="<?= $edit_data->module_image ?>" id="oldmodule_image">
                                <label for="example-text-input" class="form-label">
                                    Module Image
                                </label>
                                <input class="form-control m-input" type="file" value="" name="module_image" id="imgInput" accept="image/png, image/jpeg, image/jpg, image/svg+xml">
                                <!-- <div class="dropdown">
                                    <div class="dropbtn">
                                        Module Image
                                        <i class="fa fa-angle-down" style="font-weight: bold; right: 10px; position: absolute;"></i>
                                    </div>

                                    <div class="dropdown-content">
                                        <?php 
                                        $map = directory_map('./assets/image_used/module_icons/');
                                        foreach ($map as $key => $value) :
                                        ?>
                                            <a class="moduleImage" data-rel="<?= $value; ?>"><img src="<?= site_url(); ?>assets/image_used/module_icons/<?= $value; ?>" width="20" height="15"> </a>
                                        <?php
                                        endforeach;
                                        ?>
                                    </div>

                                    <img src="" class="module_image_preview" onerror="this.style.display = 'none';" alt="" />
                                </div>

                                <?php if ($edit_data && $edit_data->module_image) {
                                    $image_url = $edit_data->module_image;
                                    if ($image_url) {
                                        $image_url = site_url() . "uploads/module_image/" . $image_url;
                                    }
                                    $exp_img = explode('uploads/module_image/', $image_url);
                                    if ($exp_img) {
                                        $path = "uploads/module_image/" . $exp_img[1];
                                        if (!file_exists($path)) {
                                            $image_url = site_url() . "assets/image_used/module_icons/" . $exp_img[1];
                                        }
                                    }

                                ?>
                                    <img src="<?= $image_url; ?>" width="70" style="border: 1px solid black;background: grey;margin-top: 10px;">
                                <?php } ?> -->
                                <!--@gunjan@11062024-view Module image-->
                                <?php $path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id  . '/module-images/'.$edit_data->module_image;//die;
                                if (!file_exists($path)) {
                                    $module_image = site_url()."assets/image_used/module_icons/".$edit_data->module_image;
                                }
                                else{
                                    $module_image = site_url().IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/'.$edit_data->module_image;
                                }
                                ?> 
                                <img src="<?= $module_image ?>" width="70" style="border: 1px solid black;background: grey;margin-top: 10px;">
                            </div>
                            <input type="hidden" id="imageValue"  value="<?php echo $module_image; ?>">
                            <!--@gunjan@11062024-Update color for module section with preview-->
                            <div class="form-group m-form__group row">
                                <label class="form-label">Select color</label>
                                <input style="margin-left:10px;" class="" type="color" id="module_bgcolor" name="module_bgcolor" value="<?= $edit_data ? $edit_data->module_bgcolor : ''; ?>">
                                <button type="button" class="btn btn-info back-btn preview" style="margin: 0px 0px 0px 24px;display:none;" data-toggle="modal" data-target="#exampleModal" >
                                        Preview
                                    </button>
                                   
                            </div>
                            <!--@end-->

                            <div id="exampleModal" class="modal">

                                <!-- Modal content -->
                                <div class="modal-content">
                                    <div class="modal-header" style="padding-top:0;">
                                        <h5 class="modal-title" id="exampleModalLabel"><?= $mrow->display_module_name; ?></h5>
                                        <span class="close" style="margin-top: 0;" data-dismiss="modal" aria-label="Close">&times;</span>
                                    </div>

                                    <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;margin-top: 15px;">
                                                                                                        
                                        <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="javascript:void(0)" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow:0 6px 6px rgba(0, 0, 0, 0.7); position:relative;">
                                            
                                            <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;background-color: <?= $edit_data->module_bgcolor?>;padding-left: 16px;width: 82px;height: 82px;border-radius: 12px;font-size: 48px;box-shadow:0 6px 6px rgba(0, 0, 0, 0.7);" id="previewBackground">
                                                <div>
                                                    <img src="" id="imgPreview" style="width: 50px;">
                                                </div>
                                            </div>
                                        </a>
                                            </div>
                                </div>
                            </div>

                            <div class="form-group m-form__group row">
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

                            <div class="form-group m-form__group row">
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

                            <div class="form-group m-form__group row pt-0">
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

                            <div class="form-group m-form__group row pt-0">
                                <label class="form-label">Selected Module Department</label>
                                <select class="form-control selected_page_id_id" name="module_department">
                                    <option value="0">Select Module Department</option>
                                    <?php foreach ($moduledepartment_list as $keyd => $moduledepartment) : ?>
                                        <option value="<?= $moduledepartment->id; ?>" <?= $edit_data->module_department == $moduledepartment->id ? 'selected' : ''; ?>><?= $moduledepartment->master_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group m-form__group row pt-0 mail_subject" style="display:<?= $edit_data && $edit_data->module_type == "facility_reservations" ? 'block' : 'none' ?>">
                                <label for="example-email-input" class="form-label">
                                    Mail Subject
                                </label>
                                <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->mail_subject : ''; ?>" name="mail_subject">
                            </div>
                            <div class="form-group m-form__group row pt-0">
                                <label class="form-label">Module Description</label>
                                <input type="file" name="moduleDocument" accept="image/*, .pdf, .doc, .docx, .xls, .xlsx" class="form-control" id="moduleDocument">
                            </div>
                            <?php if ($edit_data->module_document && file_exists(MAIN_UPLOAD_PATH . $edit_data->module_document)) : ?>
                                <div class="form-group m-form__group row pt-0">
                                    <a href="<?= site_url() . MAIN_UPLOAD_PATH . $edit_data->module_document ?>" target="_blank">View Document</a>
                                </div>
                            <?php endif; ?>
                        </div>

                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-10">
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
    $("#imgInput").change(function(){
            $(".preview").show();
            var bgColor = $("#module_bgcolor").val(); 
            
			if (this.files && this.files[0]) {

				var reader = new FileReader();

				reader.onload = function (e) {
					$('#imgPreview').attr('src', e.target.result);
				}
                reader.readAsDataURL(this.files[0]);
                $("#previewBackground")
                    .css("background", this.value); 
			}
		});

        $("#module_bgcolor").change(function(){ 
            $(".preview").show();
            var previewImage = $("#imgInput").val(); 
			$("#previewBackground")
                    .css("background", this.value); 
            if(previewImage=='')
            {
                // var previewImage = $("#oldmodule_image").val(); 
                // var path = '<?= site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id ?>'+'/module-images/' +previewImage; 
                var path = $("#imageValue").val(); 
                $('#imgPreview').attr('src', path);
            }
        });
        
</script>

