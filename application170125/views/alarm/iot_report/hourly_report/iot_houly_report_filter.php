<?php 
$total_sum_count = array();
$select = "SELECT "; ?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>Date</th>
			<th>Shift</th>
			<th>Hour</th>
			<th>Machine Name</th>
			<?php if(!empty($tag_list)) : $i_count = 0; ?>
				<?php foreach ($tag_list as $Hkey => $Hvalue): ?>
					<?php 
					$i_count++;
						if($i_count < count($tag_list)){
							$select .= "AVG(tag".$Hvalue->tag_id.") AS tag".$Hvalue->tag_id.",";
						}else{
							$select .= "AVG(tag".$Hvalue->tag_id.") AS tag".$Hvalue->tag_id." FROM ".$table_name;
						}
					 ?>
					<th><?=ucfirst($Hvalue->tag_type ?? '');?></th>
				<?php endforeach ?>
			<?php endif; ?>
		</tr>
	</thead>
	<tbody>
		<?php  if(!empty($shift_hours)){  
			$startTime = strtotime($fromdate);
			$endTime = strtotime($todate);
			for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) { 
				$shift_date = date('Y-m-d', $i); 
				$d_count = 0;
				?>
				<?php foreach ($shift_hours as $key => $srow) : ?>
					<?php 

					$next_day = date('Y-m-d',strtotime($shift_date.'+1 day'));
		            if($d_count > 0){
		                $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
		                $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
		            }else{
		                if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
		                    if($srow->hour_end_time == '23:59:59'){
		                        $todate = date('Y-m-d H:i:s',strtotime($shift_date.' '.$srow->hour_end_time));
		                    }else{
		                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
		                    }
		                    $d_count++;
		                }else{
		                    $todate = date('Y-m-d H:i:s',strtotime($shift_date.' '.$srow->hour_end_time));
		                }
		                $formdate = date('Y-m-d H:i:s',strtotime($shift_date.' '.$srow->hour_start_time));

		                $where = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."';";
		                // echo 'SHIFT DATE : '.$shift_date.' FROM DATE : '.$formdate.' ToDATE : '.$todate.'<br>';
		            } 
		            ?>
					<tr>
						<td><?=date('d-m-Y',strtotime($shift_date));?></td>
						<td><?=$srow->shift_name;?></td>
	                	<td><?=$srow->hour_start_time;?> - <?=$srow->hour_end_time;?></td>
	                	<td><?=$resource->location_name;?></td>
	                	<?php if(!empty($tag_list) && count($tag_list) > 0) :
	                	$sql = $this->db->query($select.$where);
	                	// echo $this->db->last_query().'<br>';
	                	$res = $sql->row();
	                	foreach ($tag_list as $key => $trow) {
	                		$tagid = "tag".$trow->tag_id;
	                		$tag_res = round($res->$tagid,2) ?? 0;

	                		$columnsname = "total_tag".$trow->tag_id; 
	                		$total_sum_count[$columnsname] = ($total_sum_count[$columnsname] ?? 0) + $tag_res;
	                		?>
	                		<td align="right"><?=$tag_res;?></td>
	                	<?php } ?>
	                	<?php endif; ?>
					</tr>
				<?php endforeach; ?>
			<?php } ?>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td align="right"><strong>Total : </strong></td>
				<?php if(!empty($tag_list) && !empty($total_sum_count)) : ?>
					<?php foreach ($tag_list as $key => $trow) { 
						$tag_total = "total_tag".$trow->tag_id; ?>
						<td align="right"><strong><?=($total_sum_count[$tag_total] ?? 0);?></strong></td>
					<?php } ?>
				<?php endif; ?>
			</tr>
		<?php } ?>
	</tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": "No Data Found"
	    }
    });
</script>