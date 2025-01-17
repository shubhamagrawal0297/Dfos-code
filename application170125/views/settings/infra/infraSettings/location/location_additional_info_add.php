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
                            <div style="text-align: left;margin: 10px;">
                                <a class="btn btn-dark" href="<?=site_url();?>admin/digital-twin-new/machines">Back</a>
                            </div>
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text" style="text-align: center;">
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

                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                    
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
                                        <a href="<?=site_url();?>uploads/resource/resource_photo/<?=$location_data->resource_photo;?>" target="_blank"><?=$location_data->resource_photo;?></a>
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
                                        PO Number
                                    </label>
                                    <input type="text" name="po_number" class="form-control" value="<?=$location_data->po_number;?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Calibration due date
                                    </label>
                                    <input type="text" name="calibration_duedate" class="form-control" data-date-format='dd/mm/yyyy' id="calibration_duedate" value="<?=$location_data->calibration_duedate ? date("d/m/Y",strtotime($location_data->calibration_duedate)) : '';?>">
                                </div>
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

                        <div class="col-md-6 mt-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Asset Specification
                                    </label>
                                    <input type="text" name="asset_specification" class="form-control" value="<?=$location_data->asset_specification ? $location_data->asset_specification : '';?>">
                                </div>
                            </div>

                         <div class="col-md-6 mt-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Data Sheet
                                    </label>
                                    <input type="file" name="attached_data_file" class="form-control" value="">
                                    <?php if($location_data->attached_data_file) { ?>
                                        <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_data_file;?>" target="_blank"><?=$location_data->attached_data_file;?></a>
                                    <?php } ?>
                                </div>
                            </div>


                        <div class="col-md-6 mt-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Calibration Certificate
                                    </label>
                                    <input type="file" name="attached_calibration_certificate_file" class="form-control" value="">
                                    <?php if($location_data->attached_calibration_certificate_file) { ?>
                                        <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_calibration_certificate_file;?>" target="_blank"><?=$location_data->attached_calibration_certificate_file;?></a>
                                    <?php } ?>
                                </div>
                            </div>




                        <div class="col-md-6 mt-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                         Asset Image
                                    </label>
                                    <input type="file" name="attached_asset_img" class="form-control" value="">
                                    <?php if($location_data->attached_asset_img) { ?>
                                        <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_asset_img;?>" target="_blank"><?=$location_data->attached_asset_img;?></a>
                                    <?php } ?>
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
                                                <!-- <th><strong>Sub Resource Images</strong></th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($subresource_list as $value){ 
                                                $subresource_image = $value->subresource_image;
                                            ?>
                                            <tr>
                                                <td><?=$value->subresource_name;?></td>
                                                <!-- <td>
                                                <?php
                                                    $subresource_namePath = MAIN_UPLOAD_PATH . $subresource_image;
                                                    if ($subresource_image && file_exists($subresource_namePath)) : ?>
                                                        <div style="position: relative;">
                                                            <a href="<?= site_url() . $subresource_namePath ?>" target="_blank"><img style="height:5rem; width:9rem; border:1px solid grey;" src="<?= site_url() . MAIN_UPLOAD_PATH . $value->subresource_image ?>"></a>
                                                        </div>
                                                <?php endif; ?>
                                                </td> -->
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
                                        <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_invoice;?>" target="_blank"><?=$location_data->attached_invoice;?></a>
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

                        <div class="m-form__seperator m-form__seperator--dashed" style="margin: 20px 20px;"></div>
                        <div class="m-form__heading">
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                                Form Info
                            </h3>
                        </div>

                        <!-- Make multiselect for module and form #vipin@28032023 -->
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Modules</label>
                                    <select class="form-control" name="form_module_id[]" id="form_module_id" multiple>
                                        <option value="0">No module</option>
                                        <?php 
                                            $form_module_id = explode(',', $location_data->module_id_list);

                                        foreach($modules as $module):?>
                                            <option value="<?=$module->module_id.'####'.$module->module_type;?>" <?=in_array($module->module_id, $form_module_id) ? 'selected' : '';?>><?=$module->module_name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Forms</label>
                                    <select class="form-control" name="form_id[]" id="form_id_id" multiple>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- end of Make multiselect for module and form -->
                        <!-- @Nilesh@13052024  -->
                        <div class="m-form__seperator m-form__seperator--dashed" style="margin: 20px 20px;"></div>
                        <div class="m-form__heading">
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                                X-Konnect Info
                            </h3>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Gateway - ID (AiKAAN)</label>
                                    <input type="text" name="gateway_id" class="form-control" value="<?=$location_data->gateway_id ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Gateway - MacID</label>
                                    <input type="text" name="gateway_mac_id" class="form-control" value="<?=$location_data->gateway_mac_id ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Gateway - IP</label>
                                    <input type="text" name="gateway_ip" class="form-control" id="gateway_ip" value="<?=$location_data->gateway_ip ?? '';?>">
                                    <div id="ipError" style="color: red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Data Source</label>
                                    <input type="text" name="data_source" class="form-control" value="<?=$location_data->data_source ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Data Source Communication details(Ip/Port)</label>
                                    <input type="text" name="data_source_communication_details" class="form-control" value="<?=$location_data->data_source_communication_details ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Authentication Detail</label>
                                    <input type="text" name="authentication_detail" class="form-control" id="authentication_detail" value="<?=$location_data->authentication_detail ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Data Soruce Tag Address</label>
                                    <input type="text" name="data_source_tag_address" class="form-control" id="data_source_tag_address" value="<?=$location_data->data_source_tag_address ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Data push to DFOS Raw Table </label>
                                    <select class="form-control m-input" name="data_push_row_table" >
                                        <option value="">Select Data Push Option</option>
                                        <option value="done" <?=!empty($location_data) && $location_data->data_push_row_table == 'done' ? 'selected' : '';?> >Done</option>
                                        <option value="not done" <?=!empty($location_data) && $location_data->data_push_row_table == 'not done' ? 'selected' : '';?> >Not Done</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Gateway Flow Name</label>
                                    <input type="text" name="flow_name" class="form-control" value="<?=$location_data->flow_name ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">Gateway Flow File (Json File)</label>
                                    <input type="file" name="flow_file" class="form-control" value="" accept=".json" >
                                    <?php if($location_data->flow_file) { ?>
                                        <a href="<?=site_url();?>uploads/resource/flowFile/<?=$location_data->flow_file;?>" target="_blank"><?=$location_data->flow_file;?></a>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">IVM Flow URL</label>
                                    <input type="text" name="ivm_flow_url" class="form-control" value="<?=$location_data->ivm_flow_url ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">IVM Flow Name</label>
                                    <input type="text" name="ivm_flow_name" class="form-control" value="<?=$location_data->ivm_flow_name ?? '';?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label">IVM Flow File(Json File)</label>
                                    <input type="file" name="ivm_flow_file" class="form-control" value="" accept=".json" >
                                    <?php if($location_data->ivm_flow_file) { ?>
                                        <a href="<?=site_url();?>uploads/resource/flowFile/<?=$location_data->ivm_flow_file;?>" target="_blank"><?=$location_data->ivm_flow_file;?></a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <!-- @Nilesh@end -->

                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a  href="javascript:void(0);" type="reset" class="btn btn-secondary">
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
<script>
    // Function to validate IP address
    function validateIP(ip) {
        // Regular expression for IPv4 address
        var ipRegex = /^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;

        return ipRegex.test(ip);
    }

    // Function to handle input change event
    document.getElementById('gateway_ip').addEventListener('input', function() {
        var inputValue = this.value;
        var ipError = document.getElementById('ipError');

        if (!validateIP(inputValue)) {
            ipError.textContent = 'Please enter a valid IP address';
        } else {
            ipError.textContent = '';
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
    $("#form_module_id").select2({
        placeholder:"Select Module"
    });
    $("#form_id_id").select2({
        placeholder:"Select Form"
    });
    $("#form_module_id").change(function(e){
        var module_id = $(this).val();
        // var module_type = $("#form_module_id option:selected").attr('rel');
        var module_type = 'form_via_form';
        var form_id_select = <?=json_encode(explode(',',$location_data->form_id_list)) ;?>;
        $.ajax({
            type: 'GET',
            url: site_url+"admin/settings/infra/infraSettings/LocationController/moduleForms",
            data : {module_id:module_id,module_type:module_type},
            dataType: "json",
            success: function (data){
                var formdrp = $("#form_id_id");
                formdrp.empty();
                var formcount = data.length;
                if(typeof formcount !='undefined' && formcount != 1){
                    formdrp.append("<option value=\"\"></option>");
                }
                $.each(data, function(key, value) {
                    var selected = "";
                    //vipin@28mar2023
                    // if(form_id_select == value.form_id){
                    //     selected = "selected";
                    // }

                    if(form_id_select.includes(value.form_id)){
                        selected = "selected";
                    }
                    //end
                    formdrp.append("<option value=\"" + value.module_id + "-" + value.form_id + "\" "+selected+">" + value.form_name + "</option>");
                });
            }
        });
    }).trigger('change');
</script>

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