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
</style>
<div class="m-content" style="padding: 20px;">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="row">
        <div class="mt-0"> <!-- tabDiv -->

            <div>
                <p class="homeTitle">Digital Factory Operating System</p>
                <img src="<?= site_url()?>/assets/css/images/Frame 1618873001.jpg" alt="" class="w-full" />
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
                                    <?=($dashboard_data->connected_user ?? 0);?>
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
                                    <?=($dashboard_data->connected_location ?? 0);?>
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
                                    <?=($dashboard_data->connected_process ?? 0);?>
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
                                    <?=($dashboard_data->connected_material ?? 0);?>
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
                            <div class="col-4 pl-0 float-right mb-[0px] pr-[0px]">
                                <div class="form-group float-right col-md-8 pl-0 pr-0 mb-0 moduleSelect">
                                    <!-- <label>Module</label> -->
                                    <select class="name form-control" name="module" id="moduleSelect" style="width: 100%;">
                                        <option></option>
                                        <?php foreach ($moduleList as $module) : ?>
                                            <option value="<?= $module->module_name; ?>"><?= $module->module_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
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
    <div class="modal-body" id="modal-body" style="height: 450px; overflow-y:auto;width: 650px;">
        <div style="display: flex; flex-wrap: wrap; gap: 10px;" id="image-gallery">
            <?php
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

<script type="text/javascript">
    /*document.addEventListener('DOMContentLoaded', function() {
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
        newTabBtn.addEventListener('click', function() {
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
        });
        
        // Initialize tab click handlers
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                switchTab(this);
            });
            
            tab.querySelector('.tab-close').addEventListener('click', function(e) {
                e.stopPropagation();
                const tabId = tab.getAttribute('data-tab');
                const content = document.getElementById(tabId);
                if (content) content.remove();
                tab.remove();
                adjustTabWidths();
                
                if (tab.classList.contains('active') && tabBar.children.length > 0) {
                    switchTab(tabBar.children[0]);
                }
            });
        });
        

        // Use event delegation for tab clicks
        document.querySelector('.tab-bar').addEventListener('click', function(e) {
            // Find the clicked tab element
            const tabElement = e.target.closest('.tab');
            if (tabElement) {
                switchTab(tabElement);
            }
        });
        
        // Adjust tabs on resize
        window.addEventListener('resize', adjustTabWidths);
        
        // Initial adjustment
        adjustTabWidths();
    });*/

    function initializeTabs() {
        // Function to adjust tab widths
        function adjustTabWidths() {
            const tabs = document.querySelectorAll('.tab');
            const tabCount = tabs.length;
            const tabBar = document.querySelector('.tab-bar');
            const tabBarWidth = tabBar ? tabBar.clientWidth : 0;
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
</script>