<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @bhavesh -->
    <?php $this->load->view('digital_twin_new/materials/digital_twin_material_submenu'); ?>
    <!-- End Sub header @bhavesh -->
    
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Material Add</h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/material/MaterialController/addEditMaterial');?>" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                <?php if(isset($material_id)) { ?>
                    <input type="hidden" name="material_id" value="<?=$material_id;?>">
                <?php }?>
                <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">SKU<span id="alert">*</span></label>
                                <select class="form-control m-select2" name="material_type" id="material_type_id" required onchange="getSkuCode(this.value)" >
                                    <option value="">---Select SKU---</option>
                                    <?php
                                        foreach($material_type_list as $key => $value)
                                        {
                                    ?>
                                    <option value="<?=$value->materialtype_id;?>" <?=isset($material_id) && $value->materialtype_id == $edit_data->materialtype_id ? "selected" : "";?> ><?=$value->material_type;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">SKU Code <span id="alert">*</span></label>
                                <input placeholder="Enter SKU Code" disabled class="form-control m-input" type="text" id="sku_code">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">SKU Qty <span id="alert">*</span></label>
                                <input placeholder="Enter SKU Qty" class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->initial_quantity : '';?>" min="0" name="initial_quantity" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">SKU Unit <span id="alert">*</span></label>
                                <select class="form-control m-select2" name="unit" id="unit_sect" required disabled>
                                    <option value="">---Select Unit---</option>
                                    <?php
                                        foreach($material_units as $key => $value)
                                        {
                                    ?>
                                        <option value="<?=$value->name;?>" <?=isset($material_id) && $value->name == $edit_data->material_unit ? "selected" : "";?>><?=$value->name;?></option>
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
                                <label class="form-label">Sub SKU <span id="alert">*</span></label>
                                <input placeholder="Enter SUB SKU" class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->material_sub_sku : '';?>"  name="material_name" required="" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Sub SKU Code <span id="alert">*</span></label>
                                <input placeholder="Enter SUB SKU Code" class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->material_sub_sku_code : '';?>" name="material_code" required="" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Sub SKU Qty <span id="alert">*</span></label>
                                <input placeholder="Enter SUB SKU Qty" class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->sub_sku_qty : '';?>" min="0" name="sku_new">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Sub SKU Unit <span id="alert">*</span></label>
                                <select class="form-control m-select2" name="unit_in_sect" id="unit_in_sect" required disabled>
                                    <option value="">---Select Unit---</option>
                                    <?php
                                        foreach($material_units as $key => $value)
                                        {
                                    ?>
                                        <option value="<?=$value->name;?>" <?=isset($material_id) && $value->name == $edit_data->material_sub_sku_unit ? "selected" : "";?>><?=$value->name;?></option>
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
                                <label class="form-label">Material Type <span class="required-star">*</span></label>
                                <select class="form-control m-select2" name="material_type_data" id="material_data_id" required="" disabled>
                                    <option >Select Type</option> 
                                    <option value="1" <?=($edit_data->material_sub_sku_type == '1')?'selected':''; ?>>RM</option>
                                    <option value="2" <?=($edit_data->material_sub_sku_type == '2')?'selected':''; ?>>PM</option>
                                </select>
                            </div>
                        </div> 
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Minimum Qty <span id="alert">*</span></label>
                                <input placeholder="Enter Minimum Qty" class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->minimum_quantity : '';?>" min="0" name="minimum_quantity" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Maximum Qty <span id="alert">*</span></label>
                                <input placeholder="Enter Maximum Qty" class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->maximum_quantity : '';?>" min="0" name="maximum_quantity" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Lead Time</label>
                                <!-- type text to time #vipin@15may2023 -->
                                <input placeholder="Enter Lead Time" class="form-control m-input" type="time" value="<?=isset($material_id) ? $edit_data->lead_time : '00:00';?>"  name="lead_time">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">Contact No.</label>
                            <!-- type text to number #vipin@15may2023 -->
                            <input placeholder="Enter Contact No." class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->contact_no : '';?>"  name="contact_no">
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Contact Person</label>
                                <!-- add onkeypress #vipin@15may2023 -->
                                <input placeholder="Enter Contact Person" onkeypress='return ((event.charCode >= 65 && event.charCode <= 90) || (event.charCode >= 97 && event.charCode <= 122) || (event.charCode == 32))' class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->contact_person : '';?>"  name="contact_person">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Target Consumption <span style="font-size: 11px; color: #2484c5;">(Per Unit Prod.)</span></label>
                                <input placeholder="Enter Target Consumption" class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->consumption : '';?>"  name="consumption" min="0">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Target Avg Monthly Consumption</label>
                                <input placeholder="Enter Target Avg Monthly Consumption" class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->avg_consumption : '';?>"  name="avg_consumption" min="0">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Material Image</label>
                                <input class="form-control m-input" type="file" accept="image/*" value="" name="material_image">
                                <?php
                                    if(isset($material_id) && $edit_data->material_image){
                                ?>
                                    <img src="<?=site_url();?>uploads/material_images/<?=$edit_data->material_image;?>" width="100" height="100">
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Material Cost</label>
                                <input placeholder="Enter Material Cost" class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->material_cost : '';?>" name="material_cost">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Material Formula <strong>(ex : ( ( {material_id} * 0.5 ) +  ( {material_id} * 0.5 ) ) ) </strong></label>
                                <input placeholder="Enter Material Formula" class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->material_formula : '';?>" name="material_formula">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success"> Submit </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/digital-twin-new/materials');?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

    function getSkuCode(id){
        var sku_data = <?php echo json_encode($material_type_list); ?>;
        var result = sku_data.filter(function(v,i) {
            return v['materialtype_id'] === id;
        });
        var sku_code = result[0]['material_sku_code'];
        document.getElementById("sku_code").value = sku_code;
    }
    var skuid = '<?=$edit_data->materialtype_id;?>';
    if(skuid != '0' && skuid != ''){
        getSkuCode(skuid);
    }

    $('#unit_sect').select2({
        placeholder:"Select Unit"
    });
    $('#unit_in_sect').select2({
        placeholder:"Select Unit"
    });       
     $('#unit_sectc').select2({
        placeholder:"Select Unit"
    });   
     $('#material_type_id').select2({
        placeholder:"Select SKU"
    }); 
     $('#material_tag_id').select2({
        placeholder:"Select Tag"      
    
    }); 
    
    $('#material_data_id').select2({
        placeholder:"Select Type"      
    });
     
</script> 