<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>
				Sr.No
			</th>
			<th>
				Checksheet Name/Zone
			</th>
			<th>
				Audit Planned
			</th>
			<th>
				Audit Due
			</th>
			<th>
				Status
			</th>
		</tr>
	</thead>
	<tbody>
	<?php
		$i = 1;
		foreach ($schedulinglist as $keyF => $value_form) {
			$count_row = count($value_form);
			$value_form = array_values($value_form);
	?>
		<tr>
			<td rowspan="<?=$count_row;?>"><?=$i;?></td>
			<td rowspan="<?=$count_row;?>"><a href="<?=site_url();?>admin/formviaform/report/schedulingstatusreport/view/<?=$value_form[0]->fvf_main_form_id;?>"><?=$value_form[0]->fvf_main_form_name;?>
				View</a>
			</td>
	<?php
		foreach ($value_form as $key => $value) {

			$array_sd = array("start_date"=>$value->fvf_schedule_startdate,"end_date"=>$value->fvf_schedule_enddate,"frequency"=>$value->fvf_schedule_frequency,"frequency_days"=>$value->fvf_schedule_frequency_days);
			$total_schedule = $this->FormViaFormReportModel->totalScheduleBetweenDate($array_sd);
			
			$total_audited = $this->FormViaFormReportModel->totalAuditedSchedule($value->fvf_schedule_id);

			$scheduleAuditStatus = $total_audited >= $total_schedule ? "OK" : "Pending";
			$colorbackground = $scheduleAuditStatus == "OK" ? "background:green;color:white;font-weight:bold;" : "background:yellow;color:black;font-weight:bold;";
	?>
		<?=$key !=0 ? "<tr>" : "";?>
			<td><?=date("d/m/Y",strtotime($value->fvf_schedule_startdate));?></td>
			<td><?=date("d/m/Y",strtotime($value->fvf_schedule_enddate));?></td>
			<td style="<?=$colorbackground;?>"><?=$scheduleAuditStatus;?></td>
		<?=$key !=0 ? "</tr>" : "";?>
	<?php

		}
	?>
		</tr>
	<?php
			$i++;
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