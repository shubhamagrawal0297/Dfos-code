<?php $total_count_array = array(); ?>
<div class="table-responsive">
<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
	<thead>
		<tr>
			<?php if(!empty($headerList)) : ?>
				<?php 
				if(!empty($headerKey)){
					foreach ($headerKey as $hhkey => $hrow) {
						if($hrow != 'shift_date' && $hrow != 'shift_hour'){
							$total_count_array[$hrow] = 0;
						}
					?>
						<th><?=$headerList[$hrow];?></th>
					<?php }
				}
				?>
			<?php endif; ?>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($data_array)) {
			// echo "<pre>";print_r($total_count_array);exit();
			foreach ($data_array as $key => $row) { ?>
				<tr>
				<?php 
					if(!empty($headerKey)){
						foreach ($headerKey as $hhkey => $hrow) { 
							if($hrow == "shift_hour"){
								$fromTime = date("H:i", strtotime($row[$hrow].":00"));
								$toTime = date("H:i", strtotime(1 + $row[$hrow].":00")); ?>
								<td><?=$fromTime.' - '.$toTime?></td>
							<?php }else{ 
								if($hrow == "shift_date"){
									$text_align = "left";
								}else{
									$text_align = "right";
								}
								if(array_key_exists($hrow, $total_count_array)){
									$total_count_array[$hrow] = $total_count_array[$hrow] +  $row[$hrow];
								}
								if($hrow == "shift_date"){
							?>
								<td align="<?=$text_align;?>"><?=date('d-m-Y',strtotime($row[$hrow]));?></td>
							<?php }else{ ?>
								<td align="<?=$text_align;?>"><?=$row[$hrow];?></td>
					<?php		} 
							}
						}
					}
				?>
				</tr>
	<?php 	} ?>
		<tr>
			<?php if($filter_type == 'hourly') : ?>
			<?php endif; ?>
				<td></td>
			<td align="right"><strong>Total</strong></td>
		<?php foreach ($headerKey as $key => $value) { 
			if($value != 'shift_date' && $value != 'shift_hour'){
		 ?>
			<td align="right"><?=$total_count_array[$value];?></td>
		<?php } } ?>
		</tr>
		<?php } ?>
	</tbody>
</table>
</div>
<?php //echo "<pre>";print_r($total_count_array); ?>
<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": "No Analogue Tags Found!"
	    }
    });
</script>