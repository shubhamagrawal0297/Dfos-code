<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Scheduling Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>
							Form Name
						</th>
						<th>
							Frequency
						</th>
						<th>
							Frequency days
						</th>
						<th>
							Start Date
						</th>
						<!-- <th>
							End Date
						</th> -->
						<th>
							Total schedule
						</th>
						<th>
							Total Submissions
						</th>
					</tr>
				</thead>
				<tbody>
				<?php
					foreach ($schedulinglist as $key => $value) {
						$end_date_static = date("Y-m-d");
						$array_sd = array("start_date"=>$value->fvf_schedule_startdate,"end_date"=>$end_date_static,"frequency"=>$value->fvf_schedule_frequency,"frequency_days"=>$value->fvf_schedule_frequency_days);
						$total_schedule = $this->FormViaFormReportModel->totalScheduleBetweenDate($array_sd);
						$total_audited = $this->FormViaFormReportModel->totalAuditedSchedule($value->fvf_schedule_id);
				?>
					<tr>
						<td><?=$value->fvf_main_form_name;?></td>
						<td><?=$value->fvf_schedule_frequency;?></td>
						<td><?= htmlspecialchars((string)$value->fvf_schedule_frequency_days, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?=date("d/m/Y",strtotime($value->fvf_schedule_startdate));?></td>
						<!-- <td><?=date("d/m/Y",strtotime($value->fvf_schedule_enddate));?></td> -->
						<td><?=$total_schedule;?></td>
						<td><?=$total_audited > $total_schedule ? $total_schedule : $total_audited ;?></td>
					</tr>
				<?php
					}
				?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>