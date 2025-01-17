<style type="text/css">
	.scoreGreen{
		background: green;
		color: white;
	}
	.scoreRed{
		background: red;
	}
</style>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>
				Area Name
			</th>
			<th>
				Actual Score
			</th>
			<th>
				Total Score
			</th>
			<th>
				Scoring Percentage
			</th>
		</tr>
	</thead>
	<tbody>
	<?php
		foreach ($areas as $key => $value) { 
			$array_arg = array("module_id"=>$module_id,"area_id"=>$value->area_id,"fromdate"=>$fromdate,"todate"=>$todate);
			$score_data = $this->FormViaFormReportModel->scoringReportTotalScore($array_arg);
			$score_percentage = 0;
			if($score_data && $score_data->total_score){
				$score_percentage = ($score_data->actual_score * 100) / $score_data->total_score;
				$score_percentage = number_format($score_percentage, 2);
				$scorecolor = $score_percentage > 80 ? "scoreGreen" : "scoreRed";
			}
	?>
		<tr>
			<td><?=$value->area_name;?></td>
			<td><?=$score_data->actual_score;?></td>
			<td><?=$score_data->total_score;?></td>
			<td class="<?=$scorecolor;?>"><?=$score_percentage;?></td>
		</tr>
	<?php
		}
	?>
	</tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>