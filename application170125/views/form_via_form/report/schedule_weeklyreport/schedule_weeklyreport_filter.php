<style type="text/css">
	.borderremove {
		border-left: 0 !important;
		border-right: 0  !important;
	}
	#sample_1 tbody td {
	    max-width: 500px;
	    white-space: normal;
	    font-weight: bold;
	}
</style>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr style="background: #63CCCD !important;">
			<th>Wk No</th>
			<th>Wk Start</th>
			<th>Wk End</th>
			<th>Equipment Description</th>
			<th>GMP Freq(In Days)</th>
			<th>Previous C&D</th>
			<th>Due Date</th>
			<th>Latest C&D</th>
			<th>Remark</th>
			<th>Audited By</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($schedulelist as $key => $value) :?>
			<tr>
				<?php if($key == 0):?>
					<td><strong><?=$current_week;?></strong></td>
					<td><strong><?=date("d M Y",strtotime($weekdates['week_start']));?></strong></td>
					<td><strong><?=date("d M Y",strtotime($weekdates['week_end']));?></strong></td>
				<?php else: ?>
					<td></td><td></td><td></td>
				<?php endif;?>

				<td><?=$value->fvf_main_form_name;?></td>
				<td><?=$value->gmp_frequency;?></td>
				<td><?=$value->previous_cd ? date("d M Y",strtotime($value->previous_cd)) : "";?></td>
				<td style="background: <?=$value->font_color;?>;color:#000" ><?=date("d M Y",strtotime($value->due_date));?></td>
				<td><?=$value->latest_cd ? date("d M Y",strtotime($value->latest_cd)) : "";?></td>
				<td style="background: <?=$value->font_color;?>;color:#000"><?=$value->remark;?></td>
				<td><?=$value->audited_by;?></td>
			</tr>
		<?php endforeach;?>
	</tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "ordering": false,
        "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>