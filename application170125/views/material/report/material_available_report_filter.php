<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"recipe_dashboard"));

$sno = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sno");
$sub_sku_code = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sub_sku_code");
$sub_sku = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sub_sku");
$total_requirement = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"total_requirement");
$total_stock = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"total_stock");
$available_stock = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"available_stock");
$diff1 = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"diff");
$in_quality_inc = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"in_quality_inc");
$blocked = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"blocked");
$intransit = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"intransit");
$unloading = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"unloading");
$vendor_intransit = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"vendor_intransit");
$vendor_end = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"vendor_end");
$not_schedule1 = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"not_schedule");
$action = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"action");
?>


<input type="hidden" name="sku_id" value="<?=$sku_quantity['sku_id'];?>">
<input type="hidden" name="sku_qty" value="<?=$sku_quantity['total_production_quantity'];?>">
<table id="sample_2" class="table-bordered table-responsive display nowrap" style="width:100%">
    <thead>
        <tr>

            <?php if($sno->is_display): ?>
                <th><?=$sno->columnName;?></th>
            <?php endif;?>

            <?php if($sub_sku_code->is_display): ?>
                <th><?=$sub_sku_code->columnName;?></th>
            <?php endif;?>

            <?php if($sub_sku->is_display): ?>
                <th><?=$sub_sku->columnName;?></th>
            <?php endif;?>

            <?php if($total_requirement->is_display): ?>
                <th><?=$total_requirement->columnName;?></th>
            <?php endif;?>

            <?php if($total_stock->is_display): ?>
                <th><?=$total_stock->columnName;?></th>
            <?php endif;?>


            <?php if($available_stock->is_display): ?>
                <th><?=$available_stock->columnName;?></th>
            <?php endif;?>

            <?php if($diff1->is_display): ?>
                <th><?=$diff1->columnName;?></th>
            <?php endif;?>

            <?php if($in_quality_inc->is_display): ?>
                <th><?=$in_quality_inc->columnName;?></th>
            <?php endif;?>

            <?php if($blocked->is_display): ?>
                <th><?=$blocked->columnName;?></th>
            <?php endif;?>

            <?php if($intransit->is_display): ?>
                <th><?=$intransit->columnName;?></th>
            <?php endif;?>

            <?php if($unloading->is_display): ?>
                <th><?=$unloading->columnName;?></th>
            <?php endif;?>

            <?php if($vendor_intransit->is_display): ?>
                <th><?=$vendor_intransit->columnName;?></th>
            <?php endif;?>

            <?php if($vendor_end->is_display): ?>
                <th><?=$vendor_end->columnName;?></th>
            <?php endif;?>

            <?php if($not_schedule1->is_display): ?>
                <th><?=$not_schedule1->columnName;?></th>
            <?php endif;?>

            <?php if($action->is_display): ?>
                <th><?=$action->columnName;?></th>
            <?php endif;?>
        </tr>
    </thead>
    <tbody>
    <?php
    if(isset($material_list) && $material_list !=''){
        $i = 1;
        foreach ($material_list as $key => $value) {
            $material_id = $value->material_id;
            $initial_quantity = $value->initial_quantity;
            $total_req = round($value->sub_sku_qty*($sku_quantity['total_production_quantity']/$initial_quantity),3);
            $materialtype_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$value->materialtype_id);
            
            $f_avail = $value->t_in_quality + $value->t_internal_intransit;

            $booked = $this->MaterialReportModel->getSubSkuBooked($value->material_sub_sku_code , $value->rcreated_at);
            if(empty($booked)){
                $booked->booked = 0;
            }
            $diff = $value->available_qty - $booked->booked - $total_req;
            $not_schedule = round($diff+($value->vendor_end+$value->intransit+$value->unloading+$f_avail),3);
              ?>
            <tr>
                <input type="hidden" name="m_id[]" value="<?=$value->id;?>">
                 <?php if($sno->is_display): ?>
                    <td> <?=$i; ?> </td>
                <?php endif;?>

                <?php if($sub_sku_code->is_display): ?>
                    <td> <?=$value->material_sub_sku_code; ?> </td>
                <?php endif;?>

                <?php if($sub_sku->is_display): ?>
                    <td id="material_sub_sku<?=$value->id;?>" bgcolor="<?php echo ($not_schedule < 0)?'#ff0000': '#92d050' ?>"><strong><?=$value->material_sub_sku;?></strong></td>
                <?php endif;?>

                <?php if($total_requirement->is_display): ?>
                    <td>
                    <input type="hidden" name="qty_required[<?=$value->id;?>]" value="<?=$total_req;?>">
                    <?=$total_req;?>
                </td>
                <?php endif;?>

                <?php if($total_stock->is_display): ?>
                    <td><?=$value->available_qty;?></td>
                <?php endif;?>

                <?php if($available_stock->is_display): ?>
                    <td><?=($value->available_qty -$booked->booked) ;?></td>
                <?php endif;?>

                <?php if($diff1->is_display): ?>
                    <td><?=$diff; ?></td>
                <?php endif;?>

                <?php if($in_quality_inc->is_display): ?>
                    <td><?=$value->t_in_quality;?></td>
                <?php endif;?>

                <?php if($blocked->is_display): ?>
                    <td><?=$value->t_blocked;?></td>
                <?php endif;?>

                <?php if($intransit->is_display): ?>
                    <td><?=$value->t_internal_intransit;?></td>
                <?php endif;?>

                <?php if($unloading->is_display): ?>
                    <td><input type="number" value="<?=$value->unloading;?>" id="unloading<?=$value->id;?>" onkeyup="get_not_schedule(<?=$value->id;?>,<?=$diff;?>,<?=$f_avail?>)" onchange="get_not_schedule(<?=$value->id;?>,<?=$diff;?>,<?=$f_avail?>)" name="unloading[<?=$value->id;?>]" class="form-control"></td>
                <?php endif;?>

                <?php if($vendor_intransit->is_display): ?>
                    <td><input type="number" value="<?=$value->intransit;?>" id="intransit<?=$value->id;?>" onkeyup="get_not_schedule(<?=$value->id;?>,<?=$diff;?>,<?=$f_avail?>)" onchange="get_not_schedule(<?=$value->id;?>,<?=$diff;?>,<?=$f_avail?>)" name="intransit[<?=$value->id;?>]" class="form-control"></td>
                <?php endif;?>

                <?php if($vendor_end->is_display): ?>
                    <td><input type="number" value="<?=$value->vendor_end;?>" id="vendor_end<?=$value->id;?>" onkeyup="get_not_schedule(<?=$value->id;?>,<?=$diff;?>,<?=$f_avail?>)" onchange="get_not_schedule(<?=$value->id;?>,<?=$diff;?>,<?=$f_avail?>)" name="vendor_end[<?=$value->id;?>]" class="form-control"></td>
                <?php endif;?>

                <?php if($not_schedule1->is_display): ?>
                    <td>
                    <span hidden id="updated_quanity<?=$value->id;?>">
                    <?php if($diff >= '0'){
                        echo '0';
                    } else {
                        echo $not_schedule;
                    } ?>                         
                    </span>
                    <span id="not_schedule<?=$value->id;?>">
                    <?php if($diff >= '0'){ 
                        echo '0'; 
                    } else {
                        echo $not_schedule;
                    }?>
                        
                    </span>

                </td>
                <?php endif;?>

                <?php if($action->is_display): ?>
                    <td> 
                    <button type="button" onclick="save_data(<?=$value->id;?>)" name="add_quantity" class="btn btn-primary" disabled id='update<?=$value->id;?>' title="Add Quantity">Update</button>
                </td>
                <?php endif;?>
            </tr>
            <?php $i++; } } ?>
    </tbody>
</table>


<script type="text/javascript">
    var material_ids = <?php echo json_encode($material_list); ?>;
    document.getElementById('sku_qty').value = '<?=$sku_quantity['total_production_quantity']; ?>';
        document.getElementById('booking').removeAttribute("disabled");
        // document.getElementById("unbooking").style.visibility = "hidden";
        document.getElementById("booking").removeAttribute("style");
    
    var table = $("#sample_2").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            "bPaginate": false,
            
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                }
            ]
        });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_2').DataTable().destroy();

        $("#sample_2").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            select: {
                style: 'multi'
            },
            "bPaginate": false,
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                }
            ]
        });
    });



</script>  