<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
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
                                Material Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/materialmap/store">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($material_map_id)) { ?>
                        <input type="hidden" name="material_map_id" value="<?=$material_map_id;?>">
                    <?php }?>
                    <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                    <div class="m-portlet__body">
                        
                        <div class="row col-md-12">
                            <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Area <span id="alert">*</span>
                                    </label>
                                    <!-- <?php print_r($edit_data); ?> -->
                                    <select class="form-control m-select2" id="department_id_id" name="department_id" required>
                                        <option value="">---Select Area---</option>
                                        <?php
                                        foreach ($department_list as $key => $value) {
                                        ?>
                                            <option value="<?=$value->department_id;?>" <?=isset($material_map_id) && $value->department_id == $edit_data->department_id ? 'selected' : '';?>><?=$value->department_name;?></option>

                                        <?php
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Resource <span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="locationList" name="location_id" required>
                                    </select>
                                </div>
                            </div>
                                                                            
                            <!-- <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Sub Resource
                                    </label>
                                    <select class="form-control m-select2" id="subresourceList" name="subresource_id[]" multiple>
                                        <option value="">---Select Sub Resourse---</option>
                                        
                                    </select>
                                </div>
                            </div> -->
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Material <span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="materialTypeId" name="material_id" required>
                                        <option value="">---Select Material---</option>
                                         <?php
                                            foreach($material_list as $key => $val)
                                            {
                                              $totalqty = $this->MaterialModel->totalquantity($val->material_id); 
                                              $totalconsumeqty = $this->MaterialModel->totallastavailablequantity($val->material_id);
                                                
                                               if(!$totalqty )
                                               {
                                                $totalqty = '0';
                                               } 
                                               if(!$totalconsumeqty )
                                               {
                                                $totalconsumeqty = '0';
                                               } ?>
                                                <option value="<?=$val->material_id;?>" <?=isset($material_map_id) && $val->material_id == $edit_data->material_id ? 'selected' : '';?>><?=$val->material_name;?> <span style="color:blue;font-weight:bold">Available Qty(<?php  
                                                echo $total_quantity = $totalqty - $totalconsumeqty;
                                                 ?>)]</span></option>
                                                <?php 
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                       Allocate Quantity 
                                    </label>
                                    <input class="form-control m-input" type="number" value="<?=isset($material_map_id) ? $edit_data->allocated_quantity: '';?>"  name="allocated_quantity" >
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
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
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
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/location/material_quantity/store">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                
            <!--begin: Datatable -->
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            Material
                        </th>
                        <th title="Field #2">
                            Allocated Quantity
                        </th>
                        <th title="Field #4">
                            Area Name
                        </th>
                        <th title="Field #4">
                            Resource Name
                        </th>
                        <th>Quantity</th>
                        <th>
                            Action
                        </th>
                     </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($material_map_list) && $material_map_list !=''){
                            foreach ($material_map_list as $key => $value) {

                                if($value->location_id != '0')
                                  {  
                                     $location = $this->LocationModel->getSelectedlocation($value->location_id); 
                                     $location_name = $location->location_name;
                                  } 
                    ?>
                    <tr>
                        <!-- <td>
                            <a href="<?=site_url();?>admin/material/map?material_map_id=<?=$value->material_map_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/materialmap/delete/<?=$value->material_map_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td> -->
                        <td>
                            <?php if($value->material_id != '0')
                      {  $material_id = $value->material_id;
                         $material_map_id = $value->material_map_id;
                         $material = $this->Sitefunction->getIdWiseData("materials","material_id",$material_id); ?>
                          <?=$material !='' ? $material->material_name : "";?>
                   <?php } ?>
                        </td>
                        <td><?php $available_stock_data = $this->MaterialModel->getAvailableStockMaterialMapWise($material_map_id);
                        echo $available_stock = $available_stock_data->available_stock; ?></td>
                        <td>
                            <?php if($value->department_id != '0')
                      {  $department_id = $value->department_id;
                         $department = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id); ?>
                          <?=$department !='' ? $department->department_name : "";?>
                   <?php } ?>
                        </td>
                        <td>
                            <?=$location_name;?>
                        </td>
                        <td>
                            <input type="text" name="quantity[<?=$value->material_map_id;?>]" class="form-control">
                            <input type="hidden" name="material_id[<?=$value->material_map_id;?>]" value="<?=$value->material_id;?>" class="form-control">
                        </td>
                        <td>
                            <button type="submit" name="add_quantity" class="btn btn-primary" title="Add Quantity"><i class="fa fa-plus" aria-hidden="true"></i></button>
                        </td>                          
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
           </form>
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
                aTargets: [ -1 ]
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
                    aTargets: [ -1 ]
                }
            ]
        });
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<?php if(isset($material_map_id) && $material_map_id !=''){ ?>
<script type="text/javascript">
    var department_id_edit = "<?=$edit_data->department_id;?>";
    var location_id = "<?=$edit_data->location_id;?>";
</script>
<?php } ?>

<script type="text/javascript">
    
    $('#department_id_id').select2({
        placeholder:"Select Area"
    });

   $('#locationList').select2({
        placeholder:"Select Resource"
    });

    $('#materialTypeId').select2({
        placeholder:"Select Material"
    }); 

   
     if(typeof department_id_edit !='undefined'){
                    $('#department_id_id option[value="'+department_id_edit+'"]').attr("selected","selected");
                    getLocation(department_id_edit);
                   }    
   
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
                     $('#locationList').append($("<option></option>")
                                    .attr("value",value.location_id)
                                    .text(value.location_name)); 
                    }); 

                        if(typeof location_id !='undefined'){
                    $('#locationList option[value="'+location_id+'"]').attr("selected","selected");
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
</script>