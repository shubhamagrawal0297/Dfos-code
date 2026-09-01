<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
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
	.lableName{
		font-size: 14px;
    	color: #1589C2;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Audit Detail</strong>
			</div>
			<div class="AuditView">
				<div class="AuditData row">
					<style type="text/css">
						.tasktable th{
							font-weight: bold;
						}
						.subFormBtn{
							width: 80%;
							margin: 15px 0px 5px;
							text-align: center;
							text-decoration: none;
							border:0;
							padding: 15px;
							color: black;
						}
					</style>
					<div class="col-md-8">
						<p><strong class="lableName">Audit Data</strong></p>
						<table class="table tasktable">
							<tbody>
								<tr>
									<th>Main Form Name</th>
									<td><?=$auditordata->fvf_main_form_name;?></td>
								</tr>
								<tr>
									<th>Audited By</th>
									<td><?=$auditordata->audited_by;?></td>
								</tr>
							</tbody>
						</table>
						<p><strong class="lableName">Answers</strong></p>
						<table class="table tasktable">
							<thead>
								<tr>
									<th>Question</th>
									<th>Answer</th>
									<th>Answer Image</th>
									<th>Is NC</th>
									<th>NC Remark</th>
								</tr>
							</thead>
							<tbody>
								<?php
									foreach ($audit_data as $key => $value) {
								?>
									<tr>
										<th><?=$value->fvf_main_field_name;?></th>
										<td><?=$value->answer;?></td>
										<td>
											<?php if($value->answer_image){ ?>
												<img src="<?=$value->answer_image;?>" width="100">
											<?php } ?>
										</td>
										<td><?=$value->is_nc_marked == 1  ? "Yes" : "";?></td>
										<td><?=$value->nc_remark;?></td>
									</tr>
								<?php
									}
								?>
							</tbody>
						</table>
					</div>

					<div class="col-md-12 mt-3">
						<hr>
						<p><strong class="lableName">Approve Form</strong></p>

						<div class="col-12">
							<p><strong>Approve Status : </strong> <?=$auditordata->approve_status_name;?></p>
							<p><strong>Approve Remark : </strong> <?=$auditordata->approver_remark;?></p>
						</div>
						
						<?php if($auditordata->approve_status == 0) { ?>
						<div>
							<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/web/formviaform/main/auditedform/approval/store">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
								<input type="hidden" name="fvf_main_audit_id" value="<?=$fvf_main_audit_id;?>">
								<?php if($approve_status==0) { ?>
								<div class="col-12" style="margin-top: 20px;">
									<div>
										<textarea class="form-control" name="approver_remark" placeholder="Remark"></textarea>
									</div>
					                <div class="mt-3">
						                <button type="Submit" name="btn_approve" value="btn_approve" class="btn btn-success buttons_apporval" style="background: green;">
						                    Approve
						                </button>
						                <button type="Submit" name="btn_reject" value="btn_reject" class="btn btn-danger buttons_apporval" style="background: red;">
						                    Reject
						                </button>
					                </div>
					            </div>
				        		<?php } ?>
				        	</form>
						</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
    });
</script>