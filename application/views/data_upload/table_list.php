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
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/material/store">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <?php if(isset($material_id)) { ?>
                        <input type="hidden" name="material_id" value="<?=$material_id;?>">
                    <?php }?>
                    <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                    <div class="m-portlet__body">
                        
<!--                         <div class="row col-md-12">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Area
                                    </label>
                                    <select class="form-control m-select2" id="department_id_id" name="department_id" required>
                                        <option value="">---Select Area---</option>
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
                                        Resource
                                    </label>
                                    <select class="form-control m-select2" id="locationList" name="location_id" required>
                                    </select>
                                </div>
                            </div>
                                                                            
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Sub Resource
                                    </label>
                                    <select class="form-control m-select2" id="subresourceList" name="subresource_id[]" multiple>
                                        <option value="">---Select Sub Resourse---</option>
                                        
                                    </select>
                                </div>
                            </div>
                        </div> -->
                        <div class="row col-md-12" style="margin-top: 15px;">
                            <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Material Type <span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="materialTypeId" name="materialtype_id" required>
                                        <option value="">---Select Material Type---</option>
                                         <?php
                                            foreach($material_type_list as $key => $val)
                                            {
                                        ?>
                                            <option value="<?=$val->materialtype_id;?>" <?=isset($material_id) && $val->materialtype_id == $edit_data->materialtype_id ? 'selected' : '';?>><?=$val->material_type;?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Material <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->material_name : '';?>"  name="material_name" required="">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Material Code <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->material_code : '';?>" name="material_code" required="">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Unit <span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" name="unit" id="unit_sect" required>
                                        <option value="">---Select Unit---</option>
                                        <?php
                                            foreach($material_units as $key => $value)
                                            {
                                        ?>
                                            <option value="<?=$value->name;?>" <?=isset($material_id) && $value->name == $edit_data->unit ? "selected" : "";?>><?=$value->name;?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                             <div class="col-md-2">
                                <div class="form-group m-form__group row">                       
                                    <label for="example-email-input" class="form-label">
                                        Available Qty <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->initial_quantity : '';?>" min="0" name="available_quantity" required>
                                </div>
                            </div>
                            </div>
                            <div class="row col-md-12" style="margin-top: 15px;">
                           
                            <div class="col-md-2">
                                <div class="form-group m-form__group row">                       
                                    <label for="example-email-input" class="form-label">
                                        Minimum Qty <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->minimum_quantity : '';?>" min="0" name="minimum_quantity" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Maximum Qty <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->maximum_quantity : '';?>" min="0" name="maximum_quantity" required>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Lead Time
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->lead_time : '';?>"  name="lead_time">
                                </div>
                            </div>
                            <div class="col-md-2">
                                
                                    <label for="example-email-input" class="form-label">
                                        Contact No.
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->contact_no : '';?>"  name="contact_no">
                                
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Contact Person
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->contact_person : '';?>"  name="contact_person">
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12" style="margin-top: 15px;">
                            <div class="col-md-3">
                              <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                        Supplier
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->supplier_name : '';?>"  name="supplier_name" >
                              </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="e xample-email-input" class="form-label">
                                        Supplier Address
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?=isset($material_id) ? $edit_data->supplier_address : '';?>" name="supplier_address">
                                </div>
                            </div>
                             <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Consumption <span style="font-size: 11px; color: #2484c5;">(Per Unit Production)</span>
                                    </label>
                                    <input class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->consumption : '';?>"  name="consumption" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                  <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Average Monthly Consumption
                                    </label>
                                    <input class="form-control m-input" type="number" value="<?=isset($material_id) ? $edit_data->avg_consumption : '';?>"  name="avg_consumption" min="0">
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
            <table class="m-datatable" id="html_table" width="100%">
                <thead>
                    <tr>
                        <th>
                            Action
                        </th>
                        <th title="Field #2">
                            Material
                        </th>
                        <th title="Field #2">
                            Material Type
                        </th>
                        <th title="Field #2">
                            Material Code
                        </th>
                        <th title="Field #4">
                            Plant Name
                        </th>
                        <!-- <th title="Field #4">
                            Area Name
                        </th>
                        <th title="Field #4">
                            Resource Name
                        </th>
                        <th title="Field #4">
                            Sub Resource Name
                        </th> -->
                        <th>
                            Unit
                        </th>
                        <th>
                            Available Quantity
                        </th>
                        <th>
                            Min Quantity
                        </th>
                        <th>
                            Max Quantity
                        </th>
                        <th>
                            Consumption
                        </th>
                        <th>
                            Avg Consumption
                        </th>
                     </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($material_list) && $material_list !=''){
                            foreach ($material_list as $key => $value) {

                                $material_id = $value->material_id;
                                // if($value->subresource_id){
                                //     $subresource_data = $this->SubResourceModel->getSelectedSubResources($value->subresource_id);
                                //     $subresource_name = $subresource_data->subresource_name;
                                // } 
                    ?>
                    <tr>
                        <td>
                            <a href="<?=site_url();?>admin/material?material_id=<?=$value->material_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/material/delete/<?=$value->material_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                        <td>
                            <?=$value->material_name;?>
                        </td>
                        <td>
                            <?=$value->material_type;?>
                        </td>
                        <td>
                            <?=$value->material_code;?>
                        </td>
                        <td>
                            <?=$value->plant_name;?>
                        </td>
                        <!-- <td>
                            <?php if($value->department_id != '0')
                      {  $department_id = $value->department_id;
                         $department = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id); ?>
                          <?=$department !='' ? $department->department_name : "";?>
                   <?php } ?>
                        </td>
                        <td>
                            <?=$value->location_name;?>
                        </td>
                        <td>
                            
                                <?=$subresource_name;?>
                        </td> -->
                        <td>
                            <?=$value->unit;?>
                        </td>
                        <td>
                           <?php $totalqty = $this->MaterialModel->totalquantity($material_id); 
                                echo $total_quantity = $totalqty + $value->initial_quantity;
                           ?>
                        </td>
                        <td>
                            <?=$value->minimum_quantity;?>
                        </td>
                        <td>
                            <?=$value->maximum_quantity;?>
                        </td>
                        <td>
                            <?=$value->consumption;?>
                        </td>
                        <td>
                            <?=$value->avg_consumption;?>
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

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<?php if(isset($material_id) && $material_id !=''){ ?>
<script type="text/javascript">
    // var department_id_edit = "<?=$edit_data->department_id;?>";
    // var location_id = "<?=$edit_data->location_id;?>";
    var materialtype_id = "<?=$edit_data->materialtype_id;?>";
    // var subresource_id_edit = "<?=$edit_data->subresource_id;?>";
</script>
<?php } ?>

<script type="text/javascript">
    
    /* $('#department_id_id').select2({
        placeholder:"Select Area"
    });

   $('#locationList').select2({
        placeholder:"Select Resource"
    }); 
    $('#subresourceList').select2({
        placeholder:"Select Sub Resource"
    }); */

    $('#materialTypeId').select2({
        placeholder:"Select Material Type"
    });
    $('#unit_sect').select2({
        placeholder:"Select Unit"
    });

    // function getLocation(department_id){ 
    //     $.ajax({
    //         url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartment",
    //         type : 'GET',
    //         data : {department_id:department_id},
    //         cache: false,
    //         timeout: 20000,
    //         success : function(data) { 
    //             $('#locationList').find('option').remove();
    //             $('#locationList').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
    //             if(data && data !='' && data !='false'){
    //                 var data = JSON.parse(data);

    //                 $.each(data, function(key, value) {   
    //                  $('#locationList').append($("<option></option>")
    //                                 .attr("value",value.location_id)
    //                                 .text(value.location_name)); 
    //                 }); 

    //                     if(typeof location_id !='undefined'){
    //                 $('#locationList option[value="'+location_id+'"]').attr("selected","selected");
    //                 getsubresource(location_id);
    //                }              
    //           }
    //         },
    //         error : function(request,error)
    //         {
    //             $("#loading_ajax").hide();
    //             return;
    //         }
    //     });
    //     return false;
    // }
    // $("#department_id_id").on("change",function(){
    //     var department_id = $(this).val();
    //     getLocation(department_id);
    // });

    // if(typeof department_id_edit !='undefined'){
    //     getLocation(department_id_edit);
    // }

    //  function getsubresource(location_id){ 
    //     $.ajax({
    //         url : site_url+"admin/material/MaterialController/SubresourceListFromlocationWise",
    //         type : 'GET',
    //         data : {location_id:location_id},
    //         cache: false,
    //         timeout: 20000,
    //         success : function(data) { 
    //             $('#subresourceList').find('option').remove();
    //             $('#subresourceList').append($("<option></option>").attr("value",'').text("---Select Sub Resource---"));              
    //             if(data && data !='' && data !='false'){
    //              var data = JSON.parse(data);
    //                 $.each(data, function(key, value) { 
                         
    //                     /* edit code */
    //                     var selected = "";
    //                     if(typeof subresource_id_edit !='undefined' && subresource_id_edit){
    //                         var subresource_id_ex = subresource_id_edit.split(",");
    //                         if(subresource_id_ex.indexOf(value.subresource_id) !== -1){
    //                             var selected = "selected";
    //                         }
    //                     }
    //                     /* end */
    //                     $('#subresourceList').append($("<option "+selected+"></option>")
    //                                     .attr("value",value.subresource_id)
    //                                     .text(value.subresource_name)); 
    //                 });              
    //           }
    //         },
    //         error : function(request,error)
    //         {
    //             $("#loading_ajax").hide();
    //             return;
    //         }
    //     });
    //     return false;
    // }
    // $("#locationList").on("change",function(){
    //     var location_id = $(this).val();
    //     getsubresource(location_id);
    // });

    // if(typeof location_id_edit !='undefined'){
    //     getsubresource(location_id_edit);
    // }     
</script> 