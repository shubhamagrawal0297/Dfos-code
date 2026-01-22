<?php
$this->load->view("layout/header");
$this->load->view("dashboard/dashboardmodule.css");
?>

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
</style>
<div class="m-content" style="padding: 15px 15px;">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="row">
        <div class="tabDiv mt-0">
            <div class="filter_data">
                <?php $this->load->view("dashboard/dashboard_moduleselection_filter"); ?>
            </div>
        </div>
    </div>
</div>

<!-- @gunjan@17122024 - Image Preview popup -->
<div id="exampleModal" class="modal">

            <!-- Modal content -->
            <div class="modal-content">
                <div class="modal-header" style="padding-top:0;">
                    <h5 class="modal-title" id="exampleModalLabel"><?= $mrow->display_module_name; ?></h5>
                    <span class="close" style="margin-top: 0;" data-dismiss="modal" aria-label="Close">&times;</span>
                </div>

                <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;margin-top: 15px;">
                                                                                    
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
<style>
    @media (max-width: 767px) {
        .module-temp-img-model{
            width: 350px !important;
        }
    }
</style>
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

<script type="text/javascript">
    // On form submit
    $(document).on("submit", "#datanew", function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        $.ajax({
            url: form.attr("action"),
            type: "POST",
            data: formData,
            dataType: "json",

            beforeSend: function () {
                $("#datanew .btn-success").prop("disabled", true).text("Processing...");
            },

            success: function (res) {
                if (res.status === true) {
                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: res.message,
                        timer: 1800
                    }).then(()=>{
                        location.reload();  // reload page OR close modal
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: res.message,
                        timer: 2500
                    });
                }
            },

            error: function () {
                Swal.fire("Error", "Unable to submit form", "error");
            },

            complete: function () {
                $("#datanew .btn-success").prop("disabled", false).text("Submit");
            }
        });
    });
</script>

<script type="text/javascript">
    $(document).on("keyup", ".search_txt", function() {
        var search_data = $("#search_txt").val();
        $.ajax({
            type: 'POST',
            beforeSend: function() {
                $('#loading_ajax').show();
            },
            url: site_url + "admin/DashboardController/dashboardModule",
            data: {
                filter: true,
                search_data: search_data,
                module_list_api_result: '<?= htmlspecialchars(json_encode($module_list_api_result), ENT_QUOTES) ?>',
            },
            global: false,
            success: function(response) {
                $(".filter_data").html(response);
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