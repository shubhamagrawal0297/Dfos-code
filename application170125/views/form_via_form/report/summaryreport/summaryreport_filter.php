<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>
				Sr.No
			</th>
			<th>
				Form name
			</th>
			<th>
				Total NCs
			</th>
			<th>
				Pending
			</th>
			<th>
				Closed
			</th>
			<th>
				Total Submission
			</th>
		</tr>
	</thead>
	<tbody>
	<?php
		$overall_nc = 0;
		$overall_nc_pending = 0;
		$overall_nc_closed = 0;
		$overall_audits = 0;
		foreach ($forms as $key => $value) {
			
			$array_arg = array("fvf_main_form_id"=>$value->fvf_main_form_id,"fromdate"=>$fromdate,"todate"=>$todate);
			$total_audits = $this->FormViaFormReportModel->fvfTotalAudits($array_arg);
			$total_ncs = $this->FormViaFormReportModel->fvfTotalNC($array_arg);
			$total_nc_pending = $this->FormViaFormReportModel->fvfTotalNcPending($array_arg);
			$total_nc_closed = $this->FormViaFormReportModel->fvfTotalNcClosed($array_arg);

			$overall_nc += $total_ncs;
			$overall_nc_pending += $total_nc_pending;
			$overall_nc_closed += $total_nc_closed;
			$overall_audits += $total_audits;

	?>
		<tr>
			<td><?=$key+1;?></td>
			<td><?=$value->fvf_main_form_name;?></td>
			<td><?=$total_ncs;?></td>
			<td><?=$total_nc_pending;?></td>
			<td><?=$total_nc_closed;?></td>
			<td><?=$total_audits;?></td>
		</tr>
	<?php
		}
	?>
	<?php if($forms):?>
		<tr>
			<th></th>
			<th>Total</th>
			<th><?=$overall_nc;?></th>
			<th><?=$overall_nc_pending;?></th>
			<th><?=$overall_nc_closed;?></th>
			<th><?=$overall_audits;?></th>
		</tr>
	<?php endif;?>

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