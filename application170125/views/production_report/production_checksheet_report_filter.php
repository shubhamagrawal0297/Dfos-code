<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
	<thead id="tblHead">
		<tr>
			<th>Sr.No</th>
			<?php foreach ($formquestions as $key => $value) : ?>
				<?php if($value->fvf_main_field_id != '28525' && $value->fvf_main_field_id != '28526') : ?>
					<th><?=$value->fvf_main_field_mask_name ? $value->fvf_main_field_mask_name : $value->fvf_main_field_name;?></th>
				<?php endif; ?>
			<?php endforeach;?>
			<th>Product Wise Output Per <?=$shift_id == 10 ? 'Shift' : ($shift_id == 11 ? 'Shift' : 'Day'); ?> (Kg)</th>
			<th>Actual Production</th>
			<th>Actual Runtime</th>
			<th>Target Run Time</th>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($datalist)) {
			$sr_no = 0;
			foreach ($datalist as $key => $row) { 
				$sr_no++;
				?>
				<tr>
					<td><?=$sr_no;?></td>
					<?php if(!empty($formquestions)) {
						foreach ($formquestions as $qkey => $qval) {?>
							<?php if($qval->fvf_main_field_id != '28525' && $qval->fvf_main_field_id != '28526') : ?>
								<td><?=$row[$qval->fvf_main_field_id];?></td>
							<?php endif; ?>
						<?php }
					}?>
					<td><?=$row['product_wise_output'];?></td>
					<td><?=$row['actual_production'];?></td>
					<td><?=$row['actual_runtime'];?></td>
					<td><?=$row['target_runtime'];?></td>
				</tr>
		<?php }
		}?>
	</tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable({
    	"paging":   false,
        // "ordering": false,
        "info":     false,
        // "searching": false,
        order: [[1, 'asc']],
        // [1, 'asc']
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>