<?php $this->load->view("layout/header");?>

<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Form Report - Facilities : <?=$formdata->name;?>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>Sr.No</th>
						<th>Created At</th>
						<th>Reservation Date</th>
						<th>Reservation Time</th>
						<?php foreach($questions as $question):?>
							<th><?=$question->name;?></th>
						<?php endforeach;?>
						<th>Requested By</th>
						<th>Approved By</th>
						<th>Approve Status</th>
						<?php if($formdata->is_release_btn):?>
						<th>Release Btn</th>
						<?php endif;?>
					</tr>
				</thead>
				<tbody>
				<?php foreach ($bookings as $key => $value):?>
					<tr>
						<td><?=$key + 1;?></td>
						<td><?=$value->created_at;?></td>
						<td><?=$value->reservation_date;?></td>
						<td><?=$value->reservation_time;?></td>
						<?php
							foreach($questions as $question):
								$answerdata = $this->Sitefunction->fetchData("facility_reservation_answers",array("reservation_id"=>$value->id,"question_id"=>$question->id),"answer")[0] ?? "";
						?>
							<td><?=$answerdata->answer ?? "";?></td>
						<?php endforeach;?>
						<td><?=$value->requested_by;?></td>
						<td><?=$value->approved_by;?></td>
						<td><?=$value->approve_status_name;?></td>
						<?php if($formdata->is_release_btn):?>
						<td>
							<?php if($value->is_release_btn):?>
								<a href="<?=site_url();?>admin/facilities/reports/form-report/form-bookings-release/<?=$value->id;?>" class="btn btn-success">Release</a>
							<?php else:
								if($value->is_released):
							?>
								<strong>Released</strong>
							<?php endif; endif; ?>
						</td>
						<?php endif; ?>
					</tr>
				<?php endforeach; ?>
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