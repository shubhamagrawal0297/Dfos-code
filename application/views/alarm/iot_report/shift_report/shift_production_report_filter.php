<?php 
$total_sum_count = array();
$select = "(SELECT "; 
$sum_s = "SELECT "; 
?>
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
							$sum_s .= "SUM(q.tag".$Hvalue->tag_id.") AS tag".$Hvalue->tag_id.",";
						}else{
							$select .= "AVG(tag".$Hvalue->tag_id.") AS tag".$Hvalue->tag_id." FROM ".$table_name;
							$sum_s .= "SUM(q.tag".$Hvalue->tag_id.") AS tag".$Hvalue->tag_id." FROM ";
						}
					 ?>
					<th><?=ucfirst($Hvalue->tag_type ?? '');?></th>
				<?php endforeach ?>
			<?php endif; ?>
		</tr>
	</thead>
	<tbody>
		<?php    
			$startTime = strtotime($fromdate);
			$endTime = strtotime($todate);
			// echo "<pre>";
			for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) { 
				$shift_date = date('Y-m-d', $i); 
				$shift_list = $this->SitefunctionIot->get_shift_date($shift_date,$shift_id);
				$d_count = 0;
				foreach ($shift_list as $key => $shfit) :
					$formdate = $shfit->startdate;
					$todate = $shfit->enddate;
					$where = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."' GROUP BY HOUR(created_at)) AS q";
				?>
					<tr>
						<td><?=DATE('d-m-Y',strtotime($shift_date));?></td>
						<td><?=$shfit->shift_name;?></td>
	                	<td><?=$shfit->start_time;?> - <?=$shfit->end_time;?></td>
	                	<td><?=$resource->location_name;?></td>
	                	<?php if(!empty($tag_list) && count($tag_list) > 0) :
	                	$sql = $this->db->query($sum_s.$select.$where);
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