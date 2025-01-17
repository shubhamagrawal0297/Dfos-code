<?php 
	$total1892 = 0;
	$total1893 = 0;
	$total1992 = 0;
	$total1993 = 0;
	$grand_total = 0; 
	?>
<div class="table-responsive">
<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='30' >
	<thead>
		<tr>
			<th>&nbsp;&nbsp;&nbsp;&nbsp;Date&nbsp;&nbsp;&nbsp;&nbsp;</th>
			<th>&nbsp;&nbsp;&nbsp;&nbsp;Hour&nbsp;&nbsp;&nbsp;&nbsp;</th>
			<th>&nbsp;&nbsp;&nbsp;&nbsp;Shift&nbsp;&nbsp;&nbsp;&nbsp;</th>
			<th>HW_Consumption (kl)</th>
			<th>CIP Consumption (kl)</th>
			<th>GEE Consumption (kl)</th>
			<th>Nishotech Consumption (kl)</th>
			<th>Total Consumption (kl)</th>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($result)) : ?>
			<?php 
				$k_count = 0;
				$total_record = count($result);
				$icounter = 0;
				$tag1892_total = 0;
				$tag1893_total = 0;
				$tag1992_total = 0;
				$tag1993_total = 0;
				$consum_total = 0; 
			?>
			<?php foreach ($result as $key => $row) : $icounter++; ?>
				<?php 

					$row->tag1893 = !empty($row->tag1893) ? round($row->tag1893 / 1000 , 2) : 0;
					$row->tag1992 = !empty($row->tag1992) ? round($row->tag1992 / 1000 , 2) : 0;
					$row->tag1993 = !empty($row->tag1993) ? round($row->tag1993 / 1000 , 2) : 0;

					$shift_start_time = !empty($row->start_time) ? $row->start_time : '';
					$shift_end_time = !empty($row->end_time) ? $row->end_time : '';

					$hw_consumption = $this->IOTModel->getHWConsumption($shift_start_time,$shift_end_time);

					if(empty($row->shift_name) || $row->shift_name == 'Shift-C'){
						$shift_date = date('Y-m-d',strtotime('-1 day',strtotime($row->end_time)));
					}else{
						$shift_date = date('Y-m-d',strtotime($row->start_time));
					}
					$shift_name_new = !empty($row->shift_name) ? $row->shift_name : 'Shift-C';
					// $total_cosumption =  $row->tag1892 + $row->tag1893 + $row->tag1992 + $row->tag1993; 
					$total_cosumption =  $hw_consumption + $row->tag1893 + $row->tag1992 + $row->tag1993; 
					$current_time = date('H:i:s',strtotime($row->start_time));

					$grand_total = $grand_total + $total_cosumption;
					$total1892 = $total1892 + $hw_consumption;
					// $total1892 = $total1892 + $row->tag1892;
					$total1893 = $total1893 + $row->tag1893;
					$total1992 = $total1992 + $row->tag1992;
					$total1993 = $total1993 + $row->tag1993;

					if($row->shift_name == "Shift-B" && $k_count == 0){ ?>
						<?php $k_count = $k_count + 1; ?>
						<tr>
							<td style="display: none"></td>
							<td style="display: none"></td>
							<td colspan="3" align="center" ><strong>Total Shift-A Consumption</strong></td>
							<td align="right"><strong><?=$tag1892_total;?></strong></td>
							<td align="right"><strong><?=$tag1893_total;?></strong></td>
							<td align="right"><strong><?=$tag1992_total;?></strong></td>
							<td align="right"><strong><?=$tag1993_total;?></strong></td>
							<td align="right"><strong><?=$consum_total;?></strong></td>
						</tr>
						<?php 
						$tag1892_total = 0;
						$tag1893_total = 0;
						$tag1992_total = 0;
						$tag1993_total = 0;
						$consum_total = 0; 
						?>
					<?php }else if($row->shift_name == "Shift-C" || $row->shift_name == '' && $k_count == 1){ ?> 
						<?php $k_count = $k_count + 1; ?>
						<tr>
							<td style="display: none"></td>
							<td style="display: none"></td>
							<td colspan="3" align="center" ><strong>Total Shift-B Consumption</strong></td>
							<td align="right"><strong><?=$tag1892_total;?></strong></td>
							<td align="right"><strong><?=$tag1893_total;?></strong></td>
							<td align="right"><strong><?=$tag1992_total;?></strong></td>
							<td align="right"><strong><?=$tag1993_total;?></strong></td>
							<td align="right"><strong><?=$consum_total;?></strong></td>
						</tr>
						<?php $tag1892_total = 0;$tag1893_total = 0;$tag1992_total = 0;$tag1993_total = 0;$consum_total = 0; ?>
					<?php }else if($row->shift_name == "Shift-A" && $k_count == 2){ ?>
						<?php $k_count = 0; ?>
						<tr>
							<td style="display: none"></td>
							<td style="display: none"></td>
							<td colspan="3" align="center" ><strong>Total Shift-C Consumption</strong></td>
							<td align="right"><strong><?=$tag1892_total;?></strong></td>
							<td align="right"><strong><?=$tag1893_total;?></strong></td>
							<td align="right"><strong><?=$tag1992_total;?></strong></td>
							<td align="right"><strong><?=$tag1993_total;?></strong></td>
							<td align="right"><strong><?=$consum_total;?></strong></td>
						</tr>
						<?php $tag1892_total = 0;$tag1893_total = 0;$tag1992_total = 0;$tag1993_total = 0;$consum_total = 0; ?>
					<?php } ?>
				<tr>
					<td><?=$shift_date;?></td>
					<td>
						<?php 
							$fromTime = date("H:i", strtotime($row->start_time));
							$toTime = date("H:i", strtotime($row->end_time));
							echo $fromTime.' - '.$toTime; 
						?>
					</td>
					<td align="right"><?=$shift_name_new;?></td>
					<td align="right"><?=$hw_consumption;?></td>
					<td align="right"><?=$row->tag1893;?></td>
					<td align="right"><?=$row->tag1992;?></td>
					<td align="right"><?=$row->tag1993;?></td>
					<td align="right"><?=$total_cosumption;?></td>

				</tr>
				<?php 
					
					$consum_total = $consum_total + $total_cosumption;
					$tag1892_total = $tag1892_total + $hw_consumption;
					$tag1893_total = $tag1893_total + $row->tag1893;
					$tag1992_total = $tag1992_total + $row->tag1992;
					$tag1993_total = $tag1993_total + $row->tag1993;
				 ?>
				<?php if($total_record == $icounter) : ?>
				<tr>
					<td style="display: none"></td>
					<td style="display: none"></td>
					<td colspan="3" align="center" ><strong>Total <?=$shift_name_new;?> Consumption </strong></td>
					<td align="right"><strong><?=$tag1892_total;?></strong></td>
					<td align="right"><strong><?=$tag1893_total;?></strong></td>
					<td align="right"><strong><?=$tag1992_total;?></strong></td>
					<td align="right"><strong><?=$tag1993_total;?></strong></td>
					<td align="right"><strong><?=$consum_total;?></strong></td>
				</tr>
				<?php endif; ?>
				
			<?php endforeach; ?>
			<tr>
				<td style="display: none"></td>
				<td style="display: none"></td>
				<td colspan="3" align="center" ><strong>Grand Total Consumption </strong></td>
				<td align="right"><strong><?=$total1892;?></strong></td>
				<td align="right"><strong><?=$total1893;?></strong></td>
				<td align="right"><strong><?=$total1992;?></strong></td>
				<td align="right"><strong><?=$total1993;?></strong></td>
				<td align="right"><strong><?=$grand_total;?></strong></td>
			</tr>
		<?php endif; ?>
	</tbody>
</table>
</div>

<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
</script>