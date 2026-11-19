<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_plant_asset = $this->session->userdata("is_user_logged_in")['is_plant_asset'];
$dylabels = $this->Sitefunction->getDynamicLables();

?>
<?php $this->load->view("layout/header");?>
<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
    <div class="d-flex align-items-center">
        <div class="mr-auto">
            <h3 class="m-subheader__title m-subheader__title--separator">
                Dashboard
            </h3>
        </div>
    </div>
</div> -->

<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @bhavesh -->
    <?php $this->load->view('settings/infra/infraSettings/location/location_sub_menu'); ?>
    <!-- End Sub header @bhavesh -->

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Basic info
                        <!-- <?=$dylabels->resource_label;?> additional info add : <?=$location_data->location_name;?> -->
                    </h3>
                </div>
            </div>
        </div><!-- m-portlet__head -->
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/location/additionalinfo/store" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="location_id" value="<?=$location_data->location_id;?>">
                <input type="hidden" name="screen" value="<?= htmlspecialchars((string) ($_GET['screen'] ? $_GET['screen'] : ''), ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="resource_qrcode" value="<?=$location_data->resource_qrcode;?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    <?=$dylabels->resource_label;?> ID
                                </label>
                                <input placeholder="Enter Resource ID" type="text" name="resource_id" class="form-control" value="<?=$location_data->resource_id;?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group" id="prediv" style="display: <?=$location_data && $location_data->default_image_status == '2' ? 'block' : 'none';?>;" >
                                <label for="example-text-input" class="form-label">
                                    <?=$dylabels->resource_label;?> Photo
                                </label>
                                <input type="file" name="resource_photo" class="form-control" value="">

                                <?php if($location_data->resource_photo) { ?>
                                    <a href="<?=site_url();?>uploads/resource/resource_photo/<?=$location_data->resource_photo;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->resource_photo;?></a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" style="margin-left: 0px !important;" type="radio" name="default_image_status" <?=$location_data && $location_data->default_image_status == '1' ? 'checked' : '';?> id="inlineRadio1" value="1">
                                    <label class="form-check-label" for="inlineRadio1">Default Resource Image</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" style="margin-left: 0px !important;" type="radio" name="default_image_status" <?=$location_data && $location_data->default_image_status == '2' ? 'checked' : '';?> id="inlineRadio2" value="2">
                                    <label class="form-check-label" for="inlineRadio2">Upload Resource Image</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" style="margin-left: 0px !important;" type="radio" name="default_image_status" <?=$location_data && $location_data->default_image_status == '0' ? 'checked' : '';?> id="inlineRadio3" value="0" >
                                    <label class="form-check-label" for="inlineRadio3">No Image</label>
                                </div>
                            </div>
                        </div> 
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">PO Number</label>
                                <input placeholder="Enter PO Number" type="text" name="po_number" class="form-control" value="<?=$location_data->po_number;?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">Calibration due date</label>
                                <input placeholder="Enter date" type="text" name="calibration_duedate" class="form-control" data-date-format='dd/mm/yyyy' id="calibration_duedate" value="<?=$location_data->calibration_duedate ? date("d/m/Y",strtotime($location_data->calibration_duedate)) : '';?>">
                            </div>
                        </div>
                        <?php if(!$is_plant_asset){?>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label"><?=$dylabels->resource_label;?> Status</label>
                                <select class="form-control" name="resource_status">
                                    <option value="Used" <?=$location_data->resource_status == "Used" ? "selected" : "";?>>Used</option>
                                    <option value="Available" <?=$location_data->resource_status == "Available" ? "selected" : "";?>>Available</option>
                                </select>
                            </div>
                        </div>
                        <?php } ?>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label"> Asset Type </label>
                                <select class="form-control" name="resource_asset_type_id" id="asset_types">
                                    <?php foreach ($asset_types as $key => $value) { ?>
                                        <option value="<?=$value->resource_asset_type_id;?>"><?=$value->asset_type_name;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Cost</label>
                                <input placeholder="Enter Cost" type="text" name="cost" class="form-control" value="<?=$location_data->cost;?>">
                            </div>
                        </div>
                        <?php if(!$is_plant_asset){?>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Asset Current Location</label>
                                <input type="hidden" name="asset_location_latitude" id="asset_location_latitude" value="<?=$location_data->asset_location_latitude;?>">
                                <input type="hidden" name="asset_location_longitude" id="asset_location_longitude" value="<?=$location_data->asset_location_longitude;?>">
                                <input placeholder="Enter Location" type="text" name="asset_current_location" class="form-control" value="<?=$location_data->asset_current_location;?>" id="searchMapInput">
                            </div>
                        </div>
                        <?php } ?>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Purchase Date</label>
                                <input placeholder="Enter Purchase Date" type="text" name="purchase_date" class="form-control" id="purchase_date_date" value="<?=$location_data->purchase_date && $location_data->purchase_date !='0000-00-00' ? date("m/d/Y",strtotime($location_data->purchase_date)) : '';?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Invoice Number</label>
                                <input placeholder="Enter Invoice Number" type="text" name="invoice_number" class="form-control" value="<?=$location_data->invoice_number;?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Machine Planned Time</label>
                                <input placeholder="Enter Time" type="number" name="machine_planned_time" class="form-control" value="<?=$location_data->machine_planned_time;?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label"> Asset Specification </label>
                                <input placeholder="Enter Specification" type="text" name="asset_specification" class="form-control" value="<?=$location_data->asset_specification ? $location_data->asset_specification : '';?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Primary category</label>
                                <select class="form-control" name="primary_category">
                                    <?php
                                        $parray = array("Plant & Machinery","Building","Asset","Non Asset","Miscellaneous","IT Infrastructure");
                                        foreach ($parray as $key => $value) {
                                    ?>
                                        <option value="<?=$value;?>" <?=$location_data->primary_category == $value ? "selected" : "";?>><?=$value;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Secondary category</label>
                                <select class="form-control" name="secondary_category">
                                    <?php
                                        $sarray = array("Production","Maintenance","Quality","Safety","Finance","Environment","Vigilance","Office","Miscellaneous");
                                        foreach ($sarray as $key => $value) {
                                    ?>
                                        <option value="<?=$value;?>" <?=$location_data->secondary_category == $value ? "selected" : "";?>><?=$value;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Asset Image</label>
                                <input type="file" name="attached_asset_img" class="form-control" value="">
                                <?php if($location_data->attached_asset_img) { ?>
                                    <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_asset_img;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->attached_asset_img;?></a>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Scan Matrix Hourly Target</label>
                                <input placeholder="Enter Target" type="number" name="hourly_target" class="form-control" value="<?=$location_data->hourly_target;?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Data Sheet</label>
                                <input type="file" name="attached_data_file" class="form-control" value="">
                                <?php if($location_data->attached_data_file) { ?>
                                    <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_data_file;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->attached_data_file;?></a>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Calibration Certificate</label>
                                <input type="file" name="attached_calibration_certificate_file" class="form-control" value="">
                                <?php if($location_data->attached_calibration_certificate_file) { ?>
                                    <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_calibration_certificate_file;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->attached_calibration_certificate_file;?></a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/location/additionalinfo/add?location_id=')?><?=$location_id?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div><!-- m-portlet__body -->
    </div><!-- m-portlet m-portlet--mobile -->
</div>

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
    var site_id = "<?=$edit_data->site_id;?>";
    var plant_id = "<?=$edit_data->plant_id;?>";
    var department_id = "<?=$edit_data->department_id;?>";
</script>   
<?php } ?>  
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script type="text/javascript">
    $('input[type=radio][name=default_image_status]').change(function() {
        if (this.value == '2') {
            $("div#prediv").show();
        }else{
            $("div#prediv").hide();
        }
    });
</script>

<script type="text/javascript">
    $('#asset_types').select2({
        placeholder:"Select Tag"
    });
    $("#purchase_date_date").datepicker({
        todayHighlight: true,
        startDate: "now()"
    });
    $("#calibration_duedate").datepicker({
        todayHighlight: true,
        startDate: "now()"
    });
</script>

<?php if($user_role == 4) { ?>
<script type="text/javascript">
    var site_id = "<?=$SITE_ID;?>";
    getPlantList(site_id);
</script>
<?php } ?>

<?php if($user_role == 5 || $user_role == 6) { ?>
<script type="text/javascript">
    var plant_id = "<?=$PLANT_ID;?>";
    getDepartmentList(plant_id);
    getDepartmentList1(plant_id);
</script>
<?php } ?>

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
    var site_id = "<?=$edit_data->site_id;?>";
    getPlantList(site_id);
</script>   
<?php } ?>  

<script>
function initMap() {
    var input = document.getElementById('searchMapInput');
    var autocomplete = new google.maps.places.Autocomplete(input);
    autocomplete.addListener('place_changed', function() {
        var place = autocomplete.getPlace();
        //document.getElementById('location-snap').innerHTML = place.formatted_address;
        document.getElementById('asset_location_latitude').value = place.geometry.location.lat();
        document.getElementById('asset_location_longitude').value = place.geometry.location.lng();
    });
}
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=<?=GOOGLEMAP_API_KEY;?>&libraries=places&callback=initMap" async defer></script>