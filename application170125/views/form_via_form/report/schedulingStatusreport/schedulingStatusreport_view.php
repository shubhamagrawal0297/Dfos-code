<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Scheduling Status View : (Form Name : <?=$form_name;?> )
						<a href="<?=site_url();?>admin/formviaform/report/schedulingstatusreport" class="btn btn-default ml-3">Back</a>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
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
							Audit Done
						</th>
						<th>
							Status
						</th>
					</tr>
				</thead>
				<tbody>
				<?php
					foreach ($schedulinglist as $key => $value_schedule) {
						foreach ($value_schedule->dates as $keyD => $value) {
							$array_status = array("start_date"=>$value->start_date,"end_date"=>$value->end_date,"fvf_main_form_id"=>$value_schedule->fvf_main_form_id,"fvf_schedule_id"=>$value_schedule->fvf_schedule_id);
							$auditdata = $this->FormViaFormReportModel->checkScheduleAuditStatus($array_status);
							$scheduleAuditStatus = $auditdata ? "Done" : "Pending";
							$colorbackground = $scheduleAuditStatus == "Done" ? "background:green;color:white;font-weight:bold;" : "background:yellow;color:black;font-weight:bold;";
				?>
					<tr>
						<td><?=$keyD+1;?></td>
						<td><?=$form_name;?></td>
						<td><?=date("d/m/Y",strtotime($value->start_date));?></td>
						<td><?=date("d/m/Y",strtotime($value->end_date));?></td>
						<td><?=$auditdata ? date("d/m/Y h:i A",strtotime($auditdata->created_at)) : "" ?></td>
						<td style="<?=$colorbackground;?>"><?=$scheduleAuditStatus;?></td>
					</tr>
				<?php
						}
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