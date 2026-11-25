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
                        Vendor info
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
                                <label class="form-label">
                                    Vendor Name
                                </label>
                                <input type="text" name="vendor_name" class="form-control" value="<?=$location_data->vendor_name;?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Vendor Email</label>
                                <input type="text" name="vendor_email" class="form-control" value="<?=$location_data->vendor_email;?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Vendor Phone Number</label>
                                <input type="text" name="vendor_phone_number" class="form-control" value="<?=$location_data->vendor_phone_number;?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Vendor ID</label>
                                <input type="text" name="vendor_ID" class="form-control" value="<?=$location_data->vendor_ID;?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Attached Invoice</label>
                                <input type="file" name="attached_invoice" class="form-control" value="">
                                <?php if($location_data->attached_invoice) { ?>
                                    <a href="<?=site_url();?>uploads/resource/attached_invoice/<?=$location_data->attached_invoice;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->attached_invoice;?></a>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Forms</label>
                                <select class="form-control" name="form_id[]" id="form_id_id" multiple>
                                </select>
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
</div><!-- m-content -->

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