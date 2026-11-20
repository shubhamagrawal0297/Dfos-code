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
                        X-Konnect Info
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
                                <label class="form-label">Gateway - ID (AiKAAN)</label>
                                <input type="text" name="gateway_id" class="form-control" value="<?=$location_data->gateway_id ?? '';?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Gateway - MacID</label>
                                <input type="text" name="gateway_mac_id" class="form-control" value="<?=$location_data->gateway_mac_id ?? '';?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Gateway - IP</label>
                                <input type="text" name="gateway_ip" class="form-control" id="gateway_ip" value="<?=$location_data->gateway_ip ?? '';?>">
                                <div id="ipError" style="color: red;"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Data Source</label>
                                <input type="text" name="data_source" class="form-control" value="<?=$location_data->data_source ?? '';?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Data Source (Ip/Port)</label>
                                <input type="text" name="data_source_communication_details" class="form-control" value="<?=$location_data->data_source_communication_details ?? '';?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Authentication Detail</label>
                                <input type="text" name="authentication_detail" class="form-control" id="authentication_detail" value="<?=$location_data->authentication_detail ?? '';?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Data Soruce Tag Address</label>
                                <input type="text" name="data_source_tag_address" class="form-control" id="data_source_tag_address" value="<?=$location_data->data_source_tag_address ?? '';?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Data push to DFOS Raw Table </label>
                                <select class="form-control m-input" name="data_push_row_table" >
                                    <option value="">Select Data Push Option</option>
                                    <option value="done" <?=!empty($location_data) && $location_data->data_push_row_table == 'done' ? 'selected' : '';?> >Done</option>
                                    <option value="not done" <?=!empty($location_data) && $location_data->data_push_row_table == 'not done' ? 'selected' : '';?> >Not Done</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Gateway Flow Name</label>
                                <input type="text" name="flow_name" class="form-control" value="<?=$location_data->flow_name ?? '';?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Gateway Flow File (Json File)</label>
                                <input type="file" name="flow_file" class="form-control" value="" accept=".json" >
                                <?php if($location_data->flow_file) { ?>
                                    <a href="<?=site_url();?>uploads/resource/flowFile/<?=$location_data->flow_file;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->flow_file;?></a>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">IVM Flow File(Json File)</label>
                                <input type="file" name="ivm_flow_file" class="form-control" value="" accept=".json" >
                                <?php if($location_data->ivm_flow_file) { ?>
                                    <a href="<?=site_url();?>uploads/resource/flowFile/<?=$location_data->ivm_flow_file;?>" target="_blank" rel="noopener noreferrer"><?=$location_data->ivm_flow_file;?></a>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">IVM Flow URL</label>
                                <input type="text" name="ivm_flow_url" class="form-control" value="<?=$location_data->ivm_flow_url ?? '';?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">IVM Flow Name</label>
                                <input type="text" name="ivm_flow_name" class="form-control" value="<?=$location_data->ivm_flow_name ?? '';?>">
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