<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<td>Report</td>
			<?php foreach($months as $mkey => $month):?>
				<td><?=$month;?></td>
			<?php endforeach;?>
			<td>Total</td>
		</tr>
	</thead>
	<tbody>
		<?php foreach($audits as $audit):?>
			<tr>
				<td class="<?=$audit->is_hide_question ? 'yellowbg' : 'blackbg';?>"><?=$audit->global_tag_name;?></td>
				<?php
					$total_value = array();
					foreach($audit->ans_object as $mkey => $ans_data):
						$total_value[] = $ans_data->answer;
				?>
					<td><?=$ans_data->answer;?></td>
				<?php endforeach;?>
				<td><?=is_array($total_value) ? array_sum($total_value) : 0;?></td>
			</tr>
		<?php endforeach;?>
	</tbody>
</table>

<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        sort:false,
        paginate:false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel',header: true,filename: "ESG_monitoring_report.xls"}	//'excel'
        ],
    });
</script>