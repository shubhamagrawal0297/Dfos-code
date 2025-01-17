<table id="table_shift" class="table-bordered display nowrap" style="width:100%">
	<thead id="tblHead">
		<tr>
			<th rowspan="2">Machine No</th>
			<th rowspan="2">Running SKU</th>
			<th colspan="2" style="text-align: center;" >A-Shift(Kg)</th>
			<th colspan="2" style="text-align: center;" >B-Shift(Kg)</th>
			<th colspan="2" style="text-align: center;" >Day'sTotal</th>
		</tr>
		<tr>
			<th>Target</th>
			<th>Actual</th>
			<th>Target</th>
			<th>Actual</th>
			<th>Day's Target</th>
			<th>Day's Actual</th>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($datalist)) {
			$sr_no = 0;
			foreach ($datalist as $key => $row) { 
				$sr_no++;
				?>
				<tr>
					<?php if(!empty($formquestions)) {
						foreach ($formquestions as $qkey => $qval) {?>
							<?php if($qval->fvf_main_field_id == '28523' || $qval->fvf_main_field_id == '28524') : ?>
								<td><?=$row[$qval->fvf_main_field_id];?></td>
							<?php endif; ?>
						<?php }
					}?>
					<td><?=$row['product_kg_shifta'];?></td>
					<td><?=$row['actual_productionA'];?></td>
					<td><?=$row['product_kg_shiftb'];?></td>
					<td><?=$row['actual_productionB'];?></td>
					<td><?=$row['product_wise_output'];?></td>
					<td><?=$row['actual_production'];?></td>
				</tr>
		<?php 
			$loomtotal = $loomtotal + $row['product_wise_output'];
			$kgtotal = $kgtotal + $row['actual_production'];

			$shifta_total = $shifta_total + $row['product_kg_shifta'];
			$shifta_kg = $shifta_kg + $row['actual_productionA'];

			$shiftb_total = $shiftb_total + $row['product_kg_shiftb'];
			$shiftb_kg = $shiftb_kg + $row['actual_productionB'];
			} ?>

			<tr>
				<td colspan="2" align="center" ><strong>Total</strong></td>
				<td><strong><?=$shifta_total;?></strong></td>
				<td><strong><?=$shifta_kg;?></strong></td>
				<td><strong><?=$shiftb_total;?></strong></td>
				<td><strong><?=$shiftb_kg;?></strong></td>
				<td><strong><?=$loomtotal;?></strong></td>
				<td><strong><?=$kgtotal;?></strong></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
<script type="text/javascript">
	$("#loomtotal").text(<?=!empty($kgtotal) ? $kgtotal : 0;?>);
    $("#shifta_total").text(<?=!empty($shifta_kg) ? $shifta_kg : 0;?>);
    $("#shiftb_total").text(<?=!empty($shiftb_kg) ? $shiftb_kg : 0;?>);

    
    $('#table_shift').dataTable({
    	"paging":   false,
        // "ordering": false,
        "info":     false,
        // "searching": false,
        order: [],
        // dom: 'Bfrtip',
        // buttons: [
        //     {extend: 'excel', text: 'Export to Excel'}	//'excel'
        // ],
    });
</script>