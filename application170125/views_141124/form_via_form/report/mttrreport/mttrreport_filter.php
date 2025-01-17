<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>
				Sr.No
			</th>
			<th>
				Machine
			</th>
			<th>
				Avg MTTR
			</th>
		</tr>
	</thead>
	<tbody>
	<?php
		foreach ($machines as $key => $value) {

			$array_arg = array("resource_id"=>$value->machine_id,"module_id"=>$module_id,"filterMonth"=>$filterMonth,"filterYear"=>$filterYear);
			$mttr = $this->FormViaFormReportModel->mttrReportFindMTTR($array_arg);
	?>
		<tr>
			<td><?=$value->machine_id;?></td>
			<td><?=$value->machine_name;?></td>
			<td><?=round($mttr)." minutes";?></td>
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
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>