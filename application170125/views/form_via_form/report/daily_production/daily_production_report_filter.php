<!-- spc_report_multiple_filter -->
<div class="table-responsive">
<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
	<thead>
		<tr>
			<th id="locationName">Location Name</th>
			<?php for ($i=0; $i < $last_day; $i++) { ?>
				<th><?=(date('d, F Y',strtotime($start_date.' + '.$i.' days')));?></th>
			<?php }
			?>
			<th>Total</th>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($location_list)){
			foreach ($location_list as $l_key => $l_row) { 
				$total_data = 0;
				if(!$l_row->tag_id){
					continue;
				}
				$tableName = "plc_floattable_".$l_row->location_id."_countbool";
				?>
				<tr>
					<td id="locationName"><?=$l_row->location_id;?> - <?=$l_row->location_name;?></td>
					<?php $hours = 24;
					for ($i=0; $i < $hours; $i++) { 
						$sql = "SELECT sum(tag".$l_row->tag_id.") as total_sum FROM ".$tableName." where date(created_at) = '".$todate."' and hour(created_at) = '".$i."';";
						$dataResult = $this->db->query($sql)->row();
						$tag_result = !empty($dataResult) ? $dataResult->total_sum : 0;
						?>
						<td><?=$tag_result;?></td>
					<?php 
						$total_data += $tag_result;
					}
					?>
					<td><?=$total_data;?></td>
				</tr>
			<?php  }
		} ?>
	</tbody>
</table>
</div>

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