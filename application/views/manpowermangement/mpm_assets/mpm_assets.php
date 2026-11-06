<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<div class="m-content">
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
                                Assets Upload
                            </h3>
                        </div>
                    </div>
                </div>

                <?php if($this->session->flashdata('success_csv')) { ?>
                    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
                    </div> 
                <?php  } ?>

                <?php if($this->session->flashdata('error_csv')){  ?>
                    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
                    </div> 
                <?php } ?>

                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mpm/assets/csv/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <input class="form-control m-input" type="file" accept=".csv" value="" name="mpm_asset_csv_file" placeholder="Upload Assets" required="" style="margin-bottom:10px;">
                                <a  href="<?=site_url();?>sample_csv/mpm_asset_csv_samplefile.csv" download>Download sample file</a>
                            </div>
                            <div class="col-3">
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
            <div style="text-align: right;margin-bottom: 10px;">
                <a href="<?=site_url();?>admin/mpm/assets/shift/update" class="btn btn-primary">UPDATE SHIFT</a>
            </div>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Man Power Assets Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mpm/assets/store">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <?php if(isset($mpm_asset_id)) { ?>
                        <input type="hidden" name="mpm_asset_id" value="<?=$mpm_asset_id;?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        
                        <div class="row col-md-12" style="margin-top: 10px;">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Firstname<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($mpm_asset_id) ? $edit_data->firstname : '';?>"  name="firstname" required="">
                                </div>
                            </div>
                            <!--<div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Lastname
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($mpm_asset_id) ? $edit_data->lastname : '';?>"  name="lastname" required="">
                                </div>
                            </div>-->
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Employee Id<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($mpm_asset_id) ? $edit_data->employee_id : '';?>"  name="employee_id" required="">
                                </div>
                            </div>
                            <div class="col-md-4" style="margin-top: 10px;">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        <?=$dylabels->area_label;?><span id="alert">*</span>
                                    </label>
                                    <select class="form-control" id="departmetnListMpm" name="department_id" required>
                                        <option value="">---Select <?=$dylabels->area_label;?>---</option>
                                        <?php
                                        foreach ($department_list as $key => $value) {
                                        ?>
                                            <option value="<?=$value->department_id;?>" <?=isset($mpm_asset_id) && $value->department_id == $edit_data->department_id ? 'selected' : '';?>><?=$value->department_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" style="margin-top: 10px;">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        <?=$dylabels->resource_label;?><span id="alert">*</span>
                                    </label>
                                    <select class="form-control" id="locationList" name="location_id" required>
                                        <option value="">---Select <?=$dylabels->resource_label;?>---</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" style="margin-top: 10px;">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Shift<span id="alert">*</span>
                                    </label>
                                    <select class="form-control" name="mpm_asset_shift" required>
                                        <option value="">---Select Shift---</option>
                                        <option value="shift1" <?=isset($mpm_asset_id) && $edit_data->mpm_asset_shift == "shift1" ? 'selected' : '';?>>Shift 1</option>
                                        <option value="shift2" <?=isset($mpm_asset_id) && $edit_data->mpm_asset_shift == "shift2" ? 'selected' : '';?>>Shift 2</option>
                                        <option value="shift3" <?=isset($mpm_asset_id) && $edit_data->mpm_asset_shift == "shift3" ? 'selected' : '';?>>Shift 3</option>
                                    </select>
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
                                    <a href="<?=site_url();?>admin/mpm/assets/list" class="btn btn-secondary">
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
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!--begin: Search Form -->
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="form-group m-form__group row align-items-center">
                            <div class="col-md-4">
                                <div class="m-input-icon m-input-icon--left">
                                    <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="la la-search"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <table id="grid" width="100%">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Employee Id</th>
                        <th><?=$dylabels->area_label;?></th>
                        <th><?=$dylabels->resource_label;?></th>
                        <th>Shift</th>
                        <th>QR Code</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($mpm_assets_list) && $mpm_assets_list !=''){
                            foreach ($mpm_assets_list as $key => $value) {
                    ?>
                    <tr>
                        <td><?=$value->firstname." ".$value->lastname;?></td>
                        <td><?=$value->employee_id;?></td>
                        <td><?=$value->department_name;?></td>
                        <td><?=$value->location_name;?></td>
                        <td><?=$value->mpm_asset_shift;?></td>
                        <td>
                            <?php if($value->mpm_assets_qrcode !=''){ ?>
                            <a href="<?=site_url().QR_CODE_PATH."man_power/".$value->mpm_assets_qrcode;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url().QR_CODE_PATH."man_power/".$value->mpm_assets_qrcode;?>" width="30"></a>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="<?=site_url();?>admin/mpm/assets/list?mpm_asset_id=<?=$value->mpm_asset_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/mpm/assets/delete/<?=$value->mpm_asset_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/kendoui/KendoDatatableJsCss");?>
<?php $this->load->view("layout/kendoui/KendoDatatableIntialize");?>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<?php if(isset($mpm_asset_id) && $mpm_asset_id !=''){ ?>
<script type="text/javascript">
    var department_id_edit = "<?=$edit_data->department_id;?>";
    var location_id_edit = "<?=$edit_data->location_id;?>";
</script>
<?php } ?>

<script type="text/javascript">
    var area_label = "<?=$dylabels->area_label;?>";
    var resource_label = "<?=$dylabels->resource_label;?>";

    $('#departmetnListMpm').select2({
        placeholder:"Select "+area_label
    });
    $('#locationList').select2({
        placeholder:"Select "+resource_label
    });

    function getLocation(department_id){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartment",
            type : 'GET',
            data : {department_id:department_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#locationList').find('option').remove();
                $('#locationList').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) { 
                        var selected = "";
                        if(typeof location_id_edit !='undefined'){
                            var selected = "selected";
                        }  
                        $('#locationList').append($("<option "+selected+"></option>")
                                        .attr("value",value.location_id)
                                        .text(value.location_name)); 
                    });
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
    $("#departmetnListMpm").on("change",function(){
        var department_id = $(this).val();
        getLocation(department_id);
    });

    if(typeof department_id_edit !='undefined'){
        getLocation(department_id_edit);
    }
</script>
