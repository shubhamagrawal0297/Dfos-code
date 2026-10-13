<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>

<div class="m-content">

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <!--begin: Search Form -->
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/material_quantity/store">

            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            Material
                        </th>
                        <th>
                            SKU
                        </th>
                        <th>
                            Material Tag
                        </th>
                        <th title="Field #2">
                            Total Inward Quantity
                        </th>
                        <th>
                            Consumed Quantity
                        </th>
                        <th>
                            Available Quantity
                        </th>
                        <th>
                            Quantity
                        </th>
                        <th>
                            Action
                        </th>
                     </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($material_list) && $material_list !=''){
                            foreach ($material_list as $key => $value) {
                              $location_name = '';
                              $location_id = '';
                              $material_id = $value->material_id;
                              $materialtype_id = $value->materialtype_id;  
                               if($material_id != '0')
                                  {   
                                     $material_data = $this->Sitefunction->getIdWiseData("material_maps","material_id",$material_id);
                                     if($material_data)
                                     { 
                                       $location_id = $material_data->location_id;
                                     }
                                  } 
                               if($location_id && $location_id != '')
                                  {  
                                    $location = $this->LocationModel->getSelectedlocation($location_id); 
                                     $location_name = $location->location_name;
                                  } 
                                  
                                 if($material_id != '')
                                  {  

                                    $materials_data = $this->Sitefunction->getIdWiseData("materials_new","material_id",$material_id); 
                                        $initial_quantity = $materials_data->initial_quantity;

                                    $materialtype_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$materials_data->materialtype_id); 
                                     } ?>
                    <tr>
                        <td>
                            <?=$value->material_name;?>
                        </td>
                        <td>
                          <?php if($materialtype_data) 
                          { ?>
                            <?=$materialtype_data->material_type;?>
                        <?php } ?>
                        </td>
                        <td>
                          <?php if($materialtype_data) 
                          { ?>
                            <?=$materialtype_data->material_type;?>
                        <?php } ?>
                        </td>
                        <td>
                           <?php $totalqty = $this->MaterialModel->totalquantity($material_id); 
                                $total_quantity = $totalqty + $initial_quantity;
                                echo $initial_quantity;
                           ?>
                        </td>
                        <td>
                            <?php $totalconsumeqty = $this->MaterialModel->totalconsumequantity($material_id);
                            echo $totalconsumeqty; ?>
                        </td>
                        <td>
                           <?php echo $total_available_quantity = $total_quantity - $totalconsumeqty; ?>
                        </td>
                        <td><input type="text" name="quantity[<?=$value->material_id;?>]" class="form-control"></td>
                        <td>
                            <button type="submit" name="add_quantity" class="btn btn-primary" title="Add Quantity"><i class="fa fa-plus" aria-hidden="true"></i></button>
                            <button type="submit" name="consume_quantity" class="btn btn-danger" title="Consumed Quantity"><i class="fa fa-minus" aria-hidden="true"></i></button>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            <div class="row col-md-12">
                <div class="col-md-8 col-sm-12"></div>
                    <div class="col-md-4 col-sm-12">
                        <button type="submit" name="add_quantity" class="btn btn-primary">Add Quantity</button>
                        <button type="submit" name="consume_quantity" class="btn btn-danger">Consume Quantity</button>
                    </div>
            </div>
            <!--end: Datatable -->
         </form>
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

<?php if(isset($material_id) && $material_id !=''){ ?>
<script type="text/javascript">
    // var department_id_edit = "<?=$edit_data->department_id;?>";
    // var location_id = "<?=$edit_data->location_id;?>";
    var materialtype_id = "<?=$edit_data->materialtype_id;?>";
    // var subresource_id_edit = "<?=$edit_data->subresource_id;?>";
</script>
<?php } ?>

<script type="text/javascript">

    $('#materialTypeId').select2({
        placeholder:"Select Material Type"
    });
    $('#unit_sect').select2({
        placeholder:"Select Unit"
    });

</script> 