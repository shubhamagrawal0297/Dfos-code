<table id="sample_2" class="table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<td>Machine name</td>
			<td>MTBF</td>
		</tr>
	</thead>
	<tbody>
		<?php 
		function date_sort($a, $b) {
		    return strtotime($a) - strtotime($b);
		}
		foreach ($machinedata as $key => $value) :
			$dates = explode(',', $value->created_at_audit);
			usort($dates, "date_sort");
			$seconds = 0;
			$previous_date = "";
			foreach ($dates as $keyD => $value_date) {
				if(!$previous_date){
					$previous_date = $value_date;
				}
				if($previous_date){
					$seconds += strtotime($value_date) - strtotime($previous_date);
					$previous_date = $value_date;
				}
			}
			$mtbf_diff = 0;
			if($seconds){
				$seconds = $seconds / count($dates);
		        /*$array_format = array("seconds"=>$seconds);
				$mtbf_diff = $this->Sitefunction->convertSecondsToFormats($array_format);*/
				$mtbf_diff = round($seconds / ( 60 * 60 ))." hours";
			}
		?>
			<tr>
				<td><?=$value->machine_name;?></td>
				<td><?=$mtbf_diff;?></td>
			</tr>
		<?php endforeach;?>
	</tbody>
</table>

<script type="text/javascript">
    $('#sample_2').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "paging": false,
        aoColumnDefs: [
        	{
                bSortable: false,
                aTargets: [ 0 ]
            },
            {
                bSortable: false,
                aTargets: [ 1 ]
            }
        ]
    });
</script>
