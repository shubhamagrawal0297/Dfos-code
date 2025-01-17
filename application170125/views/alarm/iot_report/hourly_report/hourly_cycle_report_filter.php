<!-- spc_report_multiple_filter -->
<div class="table-responsive">
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>Date</th>
			<th>HOUR</th>
			<th>Avg Pre-heating Time (Min)</th>
			<th>Avg Heating Time (Min)</th>
			<th>Avg Curing Time (Min)</th>
			<th>Avg Pre-Cooling Time (Min)</th>
			<th>Avg Cooling Time (Min)</th>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($dataList))  : ?>
			<?php foreach ($dataList as $key => $row) : ?>
				<tr>
					<td><?=$row->created_at;?></td>
					<td><?=$row->taghour;?></td>
					<td><?=$row->avg_pre_heating;?></td>
					<td><?=$row->avg_heating_time;?></td>
					<td><?=$row->avg_curing_time;?></td>
					<td><?=$row->avg_pre_cooling_time;?></td>
					<td><?=$row->avg_cooling_time;?></td>
				</tr>
			<?php endforeach; ?>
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