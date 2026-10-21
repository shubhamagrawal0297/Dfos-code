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
                                <?=$dylabels->resource_label;?> additional info add : <?=$location_data->location_name;?>
                            </h3>
                            <div style="text-align: right;margin: 10px;">
                                <a class="btn btn-primary" href="<?=site_url();?>admin/subresource/list/<?=$location_data->location_id;?>">Add SubResource</a>
                            </div>
                        </div>
                    </div>
                </div>

                

                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/location/additionalinfo/store" method="post" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <input type="hidden" name="location_id" value="<?=$location_data->location_id;?>">
                    
                    <input type="hidden" name="screen" value="<?=$_GET['screen'] ? $_GET['screen'] : "";?>">

                    <input type="hidden" name="resource_qrcode" value="<?=$location_data->resource_qrcode;?>">

                    <div class="m-portlet__body">
                        <div class="m-form__heading">
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                                Basic info
                            </h3>
                        </div>
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        <?=$dylabels->resource_label;?> ID
                                    </label>
                                    <input type="text" name="resource_id" class="form-control" value="<?=$location_data->resource_id;?>">
                                </div>
                            </div>
                            <?php if(!$is_plant_asset){?>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        <?=$dylabels->resource_label;?> Status
                                    </label>
                                    <select class="form-control" name="resource_status">
                                        <option value="Used" <?=$location_data->resource_status == "Used" ? "selected" : "";?>>Used</option>
                                        <option value="Available" <?=$location_data->resource_status == "Available" ? "selected" : "";?>>Available</option>
                                    </select>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row" id="prediv" style="display: <?=$location_data && $location_data->default_image_status == '2' ? 'block' : 'none';?>;" >
                                    <label for="example-text-input" class="form-label">
                                        <?=$dylabels->resource_label;?> Photo
                                    </label>
                                    <input type="file" name="resource_photo" class="form-control" value="">

                                    <?php if($location_data->resource_photo) { ?>
                                        <a href="<?=site_url();?>uploads/resource/resource_photo/<?=$location_data->resource_photo;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->resource_photo;?></a>
                                    <?php } ?>
                                </div>
                                <div class="form-group m-form__group row" style="padding-top:0px;">
                                    <!-- <div class="form-check mb-0">
                                        <input class="form-check-input ml-0" name="default_image_status" type="radio" value="1" id="flexCheckDisabled"  <?=$location_data && $location_data->default_image_status == '0' ? '' : 'checked';?> >
                                        <label class="form-check-label" for="flexCheckDisabled">Default Resource</label>
                                    </div> -->
                                    <!--  -->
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
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Asset Type
                                    </label>
                                    <select class="form-control" name="resource_asset_type_id" id="asset_types">
                                        <?php
                                            foreach ($asset_types as $key => $value) {
                                        ?>
                                            <option value="<?=$value->resource_asset_type_id;?>"><?=$value->asset_type_name;?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12">
                            <div class="col-md-12">
                                
                            </div>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Purchase Date
                                    </label>
                                    <input type="text" name="purchase_date" class="form-control" id="purchase_date_date" value="<?=$location_data->purchase_date && $location_data->purchase_date !='0000-00-00' ? date("m/d/Y",strtotime($location_data->purchase_date)) : '';?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Invoice Number
                                    </label>
                                    <input type="text" name="invoice_number" class="form-control" value="<?=$location_data->invoice_number;?>">
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Cost
                                    </label>
                                    <input type="text" name="cost" class="form-control" value="<?=$location_data->cost;?>">
                                </div>
                            </div>
                            <?php if(!$is_plant_asset){?>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Asset Current Location
                                    </label>

                                    <input type="hidden" name="asset_location_latitude" id="asset_location_latitude" value="<?=$location_data->asset_location_latitude;?>">
                                    <input type="hidden" name="asset_location_longitude" id="asset_location_longitude" value="<?=$location_data->asset_location_longitude;?>">
                                    
                                    <input type="text" name="asset_current_location" class="form-control" value="<?=$location_data->asset_current_location;?>" id="searchMapInput">
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">
                                        Primary category
                                    </label>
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
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">
                                        Secondary category
                                    </label>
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
                            <div class="col-md-6 mt-3">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Machine Planned Time</label>
                                    <input type="number" name="machine_planned_time" class="form-control" value="<?=$location_data->machine_planned_time;?>">
                                </div>
                            </div>
                        </div>
                        <div class="m-form__seperator m-form__seperator--dashed" style="margin: 20px 20px;"></div>
                        <div class="m-form__heading">
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                                Scan Matrix
                            </h3>
                        </div>
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Hourly Target
                                    </label>
                                    <input type="number" name="hourly_target" class="form-control" value="<?=$location_data->hourly_target;?>">
                                </div>
                            </div>
                        </div>
                        <div class="m-form__seperator m-form__seperator--dashed" style="margin: 20px 20px;"></div>
                        <div class="m-form__heading">
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                                Sub Resources
                            </h3>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th><strong>Sub Resource</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($subresource_list as $value){ ?>
                                            <tr>
                                                <td><?=$value->subresource_name;?></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="m-form__seperator m-form__seperator--dashed" style="margin: 20px 20px;"></div>
                        <div class="m-form__heading">
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                                Vendor info
                            </h3>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Vendor Name
                                    </label>
                                    <input type="text" name="vendor_name" class="form-control" value="<?=$location_data->vendor_name;?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Vendor Email
                                    </label>
                                    <input type="text" name="vendor_email" class="form-control" value="<?=$location_data->vendor_email;?>">
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Vendor Phone Number
                                    </label>
                                    <input type="text" name="vendor_phone_number" class="form-control" value="<?=$location_data->vendor_phone_number;?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Attached Invoice
                                    </label>
                                    <input type="file" name="attached_invoice" class="form-control" value="">
                                    <?php if($location_data->attached_invoice) { ?>
                                        <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_invoice;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->attached_invoice;?></a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Vendor ID
                                    </label>
                                    <input type="text" name="vendor_ID" class="form-control" value="<?=$location_data->vendor_ID;?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a  href="<?=site_url();?>admin/location/list" type="reset" class="btn btn-secondary">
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
</div>

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
    var site_id = "<?=$edit_data->site_id;?>";
    var plant_id = "<?=$edit_data->plant_id;?>";
    var department_id = "<?=$edit_data->department_id;?>";
</script>   
<?php } ?>  
            
<?php $this->load->view("layout/footer");?>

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
    $('#global_tag_id').select2({
        placeholder:"Select Tag"
    });
    $('#asset_types').select2({
        placeholder:"Select Tag"
    });
    $("#purchase_date_date").datepicker({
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