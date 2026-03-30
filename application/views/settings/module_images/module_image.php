<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_plant_asset = $this->session->userdata("is_user_logged_in")['is_plant_asset'];

?>
<?php $this->load->view("layout/header");?>

<style>
	div.m-content{
		min-height: 200px !important;
	}
    .table-responsive {
        width: 100% !important;
        display: inline-table !important;
        overflow-x: auto;
    }
    /* @maulik@27092024 */
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }

</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Upload Module Image
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/module-images/store" method="post" enctype="multipart/form-data" id=ModuleImageForm>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <?php
                            $companyList = $this->Sitefunction->getTableData("companies");
                            ?>
                            <div class="col-md-5">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Select Image <span style="color:red;">*</span>
                                    </label>
                                    <input type="file" name="module_images[]" accept="image/png, image/gif, image/jpeg, image/jpg" multiple class="form-control" id="imgInp" required> <!-- @maulik@30102024 - ## allow multiple image upload -->
                                </div>
                            </div>
                            <!-- @maulik@07012025 company id selection added -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Select Company <span style="color:red;">*</span> </label>
                                    <select id="company_id" name="company_id" class="form-control" required="">
                                        <option value=""></option>
                                        <?php
                                        foreach ($companyList as $key => $value) {
                                        ?>
                                            <option value="<?= $value->company_id; ?>"><?= $value->company_id; ?> - <?= $value->company_name; ?></option>
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- end@maulik -->
                        </div>
                        <div class="row col-md-12">
                            <div class="col-md-4 mt-4" style="margin-left: 15px;">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
                                Module Images
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="m-portlet__body">
                    <!-- @maulik@07012025 company id selection added -->
                    <div class="col-md-4" style="margin-left: -16px;">
                        <div class="form-group">
                            <label>Select Company <span style="color:red;">*</span> </label>
                            <input type="hidden" name="company_id" value="<?= $company_id ?>">
                            <select id="company" name="company" class="form-control" required="" onchange="filterImages()">
                                <option value=""></option>
                                <?php
                                foreach ($companyList as $key => $value) {
                                ?>
                                    <option <?= $company_id == $value->company_id ? "selected" : ""; ?> value="<?= $value->company_id; ?>"><?= $value->company_id; ?> - <?= $value->company_name; ?></option>
                                <?php
                                }
                                ?>
                                <?php
                                ?>
                            </select>
                        </div>
                    </div>
                    <!-- end@maulik -->
                    <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Images</th>
                                <th>File Name</th>
                                <th>Company</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $base_upload_path = IMAGES_UPLOAD_DISPLAY_PATH; // Base directory where company folders are stored

                            // Check if the base directory exists
                            if (is_dir($base_upload_path)) {
                                // Get all directories in the base path
                                $company_dirs = glob($base_upload_path . "/*", GLOB_ONLYDIR);

                                if (!empty($company_dirs)) {
                                    $id = 1; // Initialize ID for the rows

                                    // Loop through each directory
                                    foreach ($company_dirs as $company_dir) {
                                        $module_logos_path = $company_dir . "/module_logos/";

                                        // Only process directories that contain the "module_logos" subdirectory
                                        if (is_dir($module_logos_path)) {
                                            // Get all image files from the module_logos directory
                                            $image_files = glob($module_logos_path . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);

                                            if (!empty($image_files)) {
                                                // Sort images by last modified time (newest first)
                                                usort($image_files, function ($a, $b) {
                                                    return filemtime($b) - filemtime($a); // newest first
                                                });

                                                // Display images
                                                foreach ($image_files as $image) {
                                                    $filename = basename($image); // Get the file name
                                                    $file_url = base_url() . "/" . $image; // Generate file URL
                                                    $company_id = basename($company_dir); // Extract the company ID
                                                    $company_data = $this->Sitefunction->fetchData("companies", array('company_id' => $company_id, 'deleted_at' => '0000-00-00 00:00:00'), "company_id,company_name")[0] ?? '';
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $id; ?></td>
                                                        <td><img src="<?php echo $file_url; ?>" alt="<?php echo $filename; ?>" style="width:100px; height:auto;"></td>
                                                        <td><?php echo $filename; ?></td>
                                                        <td><?php echo $company_data->company_name; ?></td>
                                                        <td>
                                                            <a class="btn btn-primary" href="<?php echo $file_url; ?>" target="_blank">View</a>
                                                            <button class="btn btn-danger delete-image" data-filename="<?php echo $filename; ?>" data-company-id="<?php echo $company_id; ?>">Delete</button>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    $id++;
                                                }
                                            }
                                        }
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="5">No company directories with module logos found.</td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="5">Base directory does not exist.</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $('#sample_1').DataTable();
    $("#company_id").select2({
        placeholder: "Select Company"
    });
    $("#company").select2({
        placeholder: "Select Company"
    });
</script>
<script>
$(document).on('click', '.delete-image', function () {
    var filename = $(this).data('filename'); // Get the filename from the button's data attribute
    var company_id = $(this).data('company-id'); // Get the filename from the button's data attribute
    
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to delete this image??",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Perform AJAX request to delete the file
            $.ajax({
                url: site_url + 'admin/settings/ModuleImageController/deleteModuleLogo',
                type: 'POST',
                data: { 
                    filename: filename,
                    company_id: company_id 
                },
                dataType: 'json', // Ensure the response is parsed as JSON
                success: function (response) {
                    console.log('Response:', response); // Debug the response
                    if (response && response.success) {
                        Swal.fire(
                            'Deleted!',
                            response.message || 'The image has been deleted.',
                            'success'
                        ).then(() => {
                            location.reload(); // Reload the table to update the UI
                        });
                    } else {
                        Swal.fire(
                            'Error!',
                            response.message || 'Failed to delete the image.',
                            'error'
                        );
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', status, error); // Debug the error
                    Swal.fire(
                        'Error!',
                        'An error occurred while deleting the image.',
                        'error'
                    );
                }
            });
        }
    });
});
</script>

<script type="text/javascript">
    $(document).ready(function(){
        const urlParams = new URLSearchParams(window.location.search); // Parse URL parameters
        const companyIdFromUrl = urlParams.get('company_id'); // Get 'company_id' from URL
        // console.log('companyIdFromUrl',companyIdFromUrl)
        if (companyIdFromUrl) {
            $('#company').val(companyIdFromUrl); // Set the dropdown to the value from the URL
            filterImages(); // Trigger filtering with the URL-provided company ID
        }

        // Attach change event to the dropdown to filter images
        $('#company').change(function () {
            filterImages(); // Filter images when the company is changed
        });
    });

    function filterImages() 
    {
        const companyId = $('#company').val(); // Get selected company ID
        if (companyId) {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('company_id', companyId); // Update query parameter
            window.history.pushState({}, '', currentUrl); // Update URL without reloading

            $.ajax({
                url: site_url + 'admin/settings/ModuleImageController/fetchImages', // Replace with your server-side PHP script URL
                type: 'POST',
                data: { company_id: companyId },
                success: function (response) {
                    console.log('response:', response);
                    // console.log('length',$('#sample_1 tbody tr').length)
                    // Destroy DataTable if already initialized
                    if ($.fn.DataTable.isDataTable('#sample_1')) {
                        $('#sample_1').DataTable().clear().destroy();
                    }
                    
                    // Update table body
                    $('#sample_1 tbody').html(response);
                    
                    // Reinitialize DataTable if there are rows
                    $('#sample_1').DataTable({
                        paging: true,
                        searching: false,
                        info: true
                    });
                },
                error: function () {
                    console.log('Error fetching images');
                    alert('Failed to fetch images. Please try again.');
                }
            });
        } else {
            $('#sample_1 tbody').html('<tr><td colspan="5">Please select a company to view images.</td></tr>');
        }
    }
</script>