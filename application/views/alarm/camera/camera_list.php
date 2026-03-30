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
                                Camera Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/camera/store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php if(isset($material_id)) { ?>
                        <input type="hidden" name="id" value="<?=$id;?>">

                    <?php }?>
                    <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                    <div class="m-portlet__body">
                        
                        <div class="row col-md-12">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        <?=$dylabels->area_label;?> <span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="department_id_id" name="department_id" required>
                                        <option value="">---Select <?=$dylabels->area_label;?>---</option>
                                        <?php
                                        foreach ($department_list as $key => $value) {
                                        ?>
                                            <option value="<?=$value->department_id;?>" <?=isset($material_id) && $value->department_id == $edit_data->department_id ? 'selected' : '';?>><?=$value->department_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        <?=$dylabels->resource_label;?> <span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="locationList" name="location_id" required>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Name <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->initial_quantity : '';?>" name="camera_name" required>
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12" style="margin-top: 15px;">
                            
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Camera Id 
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->camera_id : '';?>"  name="camera_id">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Camera Port
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->camera_port : '';?>" name="camera_port">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Camera IP
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->camera_ip : '';?>" name="camera_ip">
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
                                    <a href="<?=site_url();?>admin/camera/list" class="btn btn-secondary"> Cancel</a>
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
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>
                            Action
                        </th>
                        <th title="Field #2">
                            Name
                        </th>
                        <th title="Field #2">
                            Camera Id
                        </th>
                        <th title="Field #2">
                            Camera IP
                        </th>
                        <th title="Field #2">
                            Camera Port
                        </th>
                        <th title="Field #4">
                           <?=$dylabels->area_label;?>
                        </th>
                        <th title="Field #4">
                            <?=$dylabels->resource_label;?> Name
                        </th>             
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($camera_list) && $camera_list !=''){
                            foreach ($camera_list as $key => $value) {
                              
                        $location_id = $value->location_id;
                         $location = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
                    ?>
                    <tr>
                        <td>
                            <a href="<?=site_url();?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                        <td>
                            <?=$value->camera_name;?>
                        </td>
                        <td>
                            <?=$value->camera_id;?>
                        </td>
                        <td>
                            <?=$value->camera_ip;?>
                        </td>
                        <td>
                            <?=$value->camera_port;?>
                        </td>
                        <td>
                        <?php 
                         $department_id = $value->department_id;
                         $department = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id); ?>
                          <?=$department !='' ? $department->department_name : "";?>
                   
                        </td>
                        <td>
                            <?=$location !='' ? $location->location_name : "";?>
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
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });

    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ 0 ]
                }
            ]
        });
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<?php if(isset($material_id) && $material_id !=''){ ?>
<script type="text/javascript">
    var department_id_edit = "<?=$edit_data->department_id;?>";
    var location_id = "<?=$edit_data->location_id;?>";
</script>
<?php } ?>

<script type="text/javascript">
    
    var area_label = "<?=$dylabels->area_label;?>";
    var resource_label = "<?=$dylabels->resource_label;?>";

    $('#department_id_id').select2({
        placeholder:"Select "+area_label
    });

   $('#locationList').select2({
        placeholder:"Select "+resource_label
    }); 

    function getLocation(department_id){ 
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartmentwise",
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
                     $('#locationList').append($("<option></option>")
                                    .attr("value",value.location_id)
                                    .text(value.location_name)); 
                    }); 

                    if(typeof location_id !='undefined'){
                    $('#locationList option[value="'+location_id+'"]').attr("selected","selected");
                    getsubresource(location_id);
                   }              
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
    $("#department_id_id").on("change",function(){
        var department_id = $(this).val();
        getLocation(department_id);
    });

    if(typeof department_id_edit !='undefined'){
        getLocation(department_id_edit);
    }
 </script> 
