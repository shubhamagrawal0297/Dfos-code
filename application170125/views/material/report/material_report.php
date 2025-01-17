<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>

<div class="m-content">

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            Material
                        </th>
                        <th>
                            Material Type
                        </th>
                        <th>
                            Unit Cost
                        </th>
                        <th>
                            Min Stock
                        </th>
                        <th>
                            Max Stock
                        </th>
                        <th>
                            Current Stock
                        </th>
                        <th>
                            Total Consumption
                        </th>
                        <th>
                            Total Spare Cost
                        </th>
                        <th>
                            Last Consumed (qty)
                        </th>
                        <th>
                            Last Consumed On
                        </th>
                     </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($material_list) && $material_list !=''){
                            foreach ($material_list as $key => $value) {
                                $material_id = $value->material_id;
                                $materialtype_id = $value->materialtype_id;  
                                if($material_id != '') {  
                                    $materials_data = $this->Sitefunction->getIdWiseData("materials_new","material_id",$material_id);
                                    $initial_quantity = $materials_data->initial_quantity;
                                    $materialtype_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$materials_data->materialtype_id);
                                }

                                $totalqty = $this->MaterialModel->totalquantity($material_id); 
                                $total_quantity = $totalqty + $value->initial_quantity;
                                $totalconsumeqty = $this->MaterialModel->totalconsumequantity($material_id);
                                $total_available_quantity = $total_quantity - $totalconsumeqty;

                                $last_materials_data = $this->MaterialModel->materialLastConsumpeData($material_id);
                                ?>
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
                                <td><?=$value->material_cost;?></td>
                                <td><?=$value->minimum_quantity;?></td>
                                <td><?=$value->maximum_quantity;?></td>
                                <td><?= $total_available_quantity;?></td>
                                <td><?= $totalconsumeqty;?></td>
                                <td><?= ($value->material_cost) ? $totalconsumeqty * $value->material_cost : 0;?> </td>
                                <td><?= ($last_materials_data) ? $last_materials_data->quantity : '';?> </td>
                                <td><?= ($last_materials_data) ? date("d M, Y",strtotime($last_materials_data->created_at)) : '';?> </td>
                            </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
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
    
</script>   

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>