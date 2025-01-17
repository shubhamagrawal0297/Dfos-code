<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_plant_asset = $this->session->userdata("is_user_logged_in")['is_plant_asset'];
$dylabels = $this->Sitefunction->getDynamicLables();
$email = isset($this->session->userdata("is_user_logged_in")['USER_EMAIL']) ? $this->session->userdata("is_user_logged_in")['USER_EMAIL'] : ''; 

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
                                Raise Ticket
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/TicketController/add" method="post" enctype="multipart/form-data">

                    <div class="m-portlet__body">
                        <div class="m-form__heading">
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                               Raise Ticket
                            </h3>
                        </div>
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Name*
                                    </label>
                                    <input required type="text" name="name" class="form-control">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Contact Number*
                                    </label>
                                    <input type="Number" name="contact_number" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Email ID
                                    </label>
                                    <input type="email" name="email_id" value="<?=$email;?>" class="form-control" readonly="readonly" style="background-color: #eeeeee;" >
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Image
                                    </label>
                                    <input type="file" name="imageFile" accept="image/png, image/gif, image/jpeg"  class="form-control" id="imgInp" >
                                    <img id="blah" src="#" width="100PX" alt="" />
                                </div>
                            </div>
                        </div>

                        <div class="row col-md-12">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Description*
                                    </label>
                                    <textarea name="description" rows="5" class="form-control" required></textarea>
                                </div>
                            </div>
                            
                            
                        </div>

                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-4"></div>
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
    imgInp.onchange = evt => {
        const [file] = imgInp.files
        if (file) {
            blah.src = URL.createObjectURL(file)
        }
    }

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
        var module_type = $("#form_module_id option:selected").attr('rel');
        var form_id_select = "<?=$location_data->form_id;?>";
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
                    if(form_id_select == value.form_id){
                        selected = "selected";
                    }
                    formdrp.append("<option value=\"" + value.form_id + "\" "+selected+">" + value.form_name + "</option>");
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
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDptdO25LRvigIGsDdPqRsfYziC_PfFK2k&libraries=places&callback=initMap" async defer></script>