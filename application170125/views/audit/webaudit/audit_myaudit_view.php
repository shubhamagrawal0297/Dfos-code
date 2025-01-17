<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.NotokPoint{
		color:red;
	}
	.OkNAPoint{
		color:green;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						My Audit
					</h3>
				</div>
			</div>
		</div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">

			<div class="mb-3" style="text-align: right;">
				<a class="btn btn-primary" href="<?=site_url();?>admin/audit/myaudit/update/view/<?=$audit_unique_id;?>">New-Audit</a>
			</div>

			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th title="Field #2">
							Question
						</th>
						<th>
							Answer
						</th>
						<th>
							Remark
						</th>
						<th>
							Description
						</th>
						<th>
							Score
						</th>
						<th>
							Answer Image
						</th>
						<th>
							Repeated NC
						</th>
						<th>
							Improvement Point
						</th>
						<th>
							Notes
						</th>
						<th>
							Target Date
						</th>
						<th>
							Responsibility
						</th>
						<th>
							Suggested Counter Measure
						</th>
						<th>
							Task Status
						</th>
						<th>
							NC Approve
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($myaudit_view) && $myaudit_view !=''){
							foreach ($myaudit_view as $key => $value) {

								$tr_color_class = $value->ans_option_note == 'NotOk' ? 'NotokPoint' : 'OkNAPoint';
					?>
					<tr>
						<td class="<?=$tr_color_class;?>">
							<?=$value->question_name;?>
						</td>
						<td>
							<?php if($value->option_audit): ?>
							<a class="" data-toggle="modal" data-target="#optionAuditModel<?=$value->audit_id;?>" style="text-decoration: underline;cursor: pointer;color:blue"><?=$value->answer;?></a>

							<div class="modal fade" id="optionAuditModel<?=$value->audit_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">
												Audit Detail
											</h5>
											<button type="button" class="close" data-dismiss="modal">
												<span aria-hidden="true">
													&times;
												</span>
											</button>
										</div>
										<div class="modal-body">
											<?php
												foreach ($value->option_audit as $keyoa => $value_oa) {
											?>
											<p><strong>Question Name </strong> : <?=$value_oa->opt_question_name;?> </p>
											<p><strong>Answer </strong> : <?=$value_oa->check_op_quest_answer;?> </p>
											<hr>
											<?php
												}
											?>
										</div>
									</div>
								</div>
							</div>
							<?php else:?>
								<?=$value->answer;?>
							<?php endif;?>
						</td>
						<td>
							<?=$value->answer_remark;?>
						</td>
						<td>
							<?=$value->answer_description;?>
						</td>
						<td>
							<?=$value->is_scoring_value_comment;?>
						</td>
						<td>
							<?php if($value->answer_image !=''){ ?>
								<img style="border: 1px solid black;" src="<?=$value->answer_image;?>" width="100" height="100">
							<?php } ?> 
						</td>
						<td><?=$value->is_repeated_nc;?></td>
						<td><?=$value->is_improvement_point;?></td>
						<td><?=$value->is_value_comment;?></td>
						<td><?=$value->task_target_date;?></td>
						<td><?=$value->task_responsibility_id;?></td>
						<td><?=$value->task_counter_measure;?></td>
						<td><?=$value->task_status;?></td>
						<td>
							<?php
								if($value->task_status == "Completed" && $value->nc_approve_status == 0){
							?>
								<a href="<?=site_url();?>admin/audit/ncapprovereject?audit_id=<?=$value->audit_id;?>&status=1" class="btn btn-success">Approve</a>
								<a href="<?=site_url();?>admin/audit/ncapprovereject?audit_id=<?=$value->audit_id;?>&status=2" class="btn btn-danger">Reject</a>
							<?php
								}else{
									echo $value->ans_option_note == "NotOk" ? $value->nc_approve_status_name : "";
								}
							?>
						</td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
			<!--end: Datatable -->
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
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
	        order: [],
	        buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ -1 ]
	            }
	        ]
        });
    });
</script>	