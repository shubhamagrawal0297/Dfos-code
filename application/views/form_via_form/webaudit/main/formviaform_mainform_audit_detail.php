<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header"); ?>
<style>
	.tab_btncolor_green {
		background: green !important;
		border: 2px solid green;
		color: white !important;
		font-size: 15px;
	}

	.nav-item>.active {
		border: 2px solid black;
		background: none;
	}

	.tab_btncolor_yellow {
		background: yellow !important;
		border: 2px solid yellow;
		color: black !important;
		font-size: 15px;
	}

	.tab_btncolor_red {
		background: red !important;
		border: 2px solid red;
		color: black !important;
		font-size: 15px;
	}

	.detailblock {
		padding: 10px;
		box-shadow: 0px 1px 7px -1px black;
		margin-bottom: 15px;
	}

	.detailblocki {
		padding: 10px;
		border: 4px solid red !important;
		margin-bottom: 15px;
	}

	.detailc {
		padding: 10px;
		border: 4px solid #FBD760 !important;
		margin-bottom: 15px;
	}

	.detailblock>p {
		margin-bottom: 0.5rem;
		font-size: 15px;
	}

	.subFormBtn {
		border: 0;
		padding: 15px;
		margin-bottom: 10px;
		font-size: 15px;
		text-align: left;
	}

	.edit_icon {
		float: right;
		cursor: pointer;
		font-size: 20px;
	}

	#secondary_loader {
		display: none;
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 30px;
		background: rgba(0, 0, 0, 0) url(<?= site_url(); ?>assets/css/loading.gif) no-repeat center center;
		z-index: 9999;
		font-size: 15px;
		font-weight: bold;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<?php if(!empty($alarm_id) && $alarm_id > 0) { ?>
							<a href="<?=site_url('admin/alarmMail/details/')?><?=$alarm_id;?>" class="btn btn-secondary" style="background: #ccc">BACK</a>&nbsp; &nbsp;&nbsp; &nbsp;
						<?php }else{ ?>
						<?php if ($screentype == 'activity') : ?>
							<a href="<?= $refrrer_url ?>" class="btn btn-secondary" style="background: #ccc">BACK</a>&nbsp; &nbsp;&nbsp; &nbsp;
						<?php elseif ($screentype == 'approval'): #kiran@06032024#sequenceapproval ?>
							<a href="<?= $_SERVER['HTTP_REFERER'] ?>" class="btn btn-secondary" style="background: #ccc">BACK</a>&nbsp; &nbsp;&nbsp; &nbsp;
						<?php else : ?>
							<a href="<?= site_url() ?>admin/web/formviaform/main/task/list/new" class="btn btn-secondary" style="background: #ccc">BACK</a>&nbsp; &nbsp;&nbsp; &nbsp;
						<?php endif ?>
						<?php } ?>
						<strong>Submitted By</strong> : <?= $other_data->audited_by; ?> &nbsp; | &nbsp;
						<strong>Date</strong> : <?= date("d M, Y h:i A", strtotime($other_data->audited_date)); ?>&nbsp; | &nbsp;
						<strong>Submission Duration</strong> : <?= $other_data->audit_duration; ?>
						&nbsp; | &nbsp;
						<strong>Score</strong> : <?= $other_data->actual_max_score; ?>
					</h3>

				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<ul class="nav nav-pills nav-fill" role="tablist">
				<?php if (!$other_data->is_onlyNcDetail) : ?>
					<li class="nav-item">
						<a class="nav-link <?= $is_action_tab_selected ? '' : 'active'; ?> <?= $other_data->audit_status_name == 'Submitted' ? 'tab_btncolor_green' : ''; ?>" data-toggle="tab" href="#audit_detailtab">
							Submission Details
						</a>
					</li>
				<?php endif; ?>

				<?php if ($other_data->is_action_tab) : ?>
					<li class="nav-item">
						<a class="nav-link <?= $is_action_tab_selected ? 'active' : ''; ?> <?= $other_data->task_status_name == 'Completed' ? 'tab_btncolor_green' : 'tab_btncolor_yellow'; ?>" data-toggle="tab" href="#audit_taskdetailtab">
							Action Details
						</a>
					</li>
				<?php endif; ?>
				<?php if ($other_data->is_approve_tab) : ?>
					<li class="nav-item">
						<a class="nav-link <?= $is_approve_tab_selected ? 'active' : ''; ?> <?= $audit_data->approve_detail->approve_status == 'Approved' ? 'tab_btncolor_green' : ($audit_data->approve_detail->approve_status == 'Rejected' ? 'tab_btncolor_red' : 'tab_btncolor_yellow'); ?>" data-toggle="tab" href="#audit_approvaldetailtab">
							Approval Details
						</a>
					</li>
				<?php endif; ?>

			</ul>

			<div class="tab-content">
				<div class="tab-pane <?= $is_action_tab_selected ? '' : 'active'; ?>" id="audit_detailtab" role="tabpanel">
					<div class="auditdata">

						<?php if (!$other_data->is_onlyNcDetail) : ?>
							<div class="detailblock">
								<label><strong>Infra Data</strong></label>
								<?php if ($audit_data->infra_data->site_name) : ?>
									<p><strong><?= $audit_data->infra_data->site_label; ?> : </strong> <?= $audit_data->infra_data->site_name; ?></p>
								<?php endif; ?>
								<?php if ($audit_data->infra_data->plant_name) : ?>
									<p><strong><?= $audit_data->infra_data->plant_label; ?> : </strong> <?= $audit_data->infra_data->plant_name; ?></p>
								<?php endif; ?>
								<?php if ($audit_data->infra_data->area_name) : ?>
									<p><strong><?= $audit_data->infra_data->area_label; ?> : </strong> <?= $audit_data->infra_data->area_name; ?></p>
								<?php endif; ?>
								<?php if ($audit_data->infra_data->line_name) : ?>
									<p><strong>Line : </strong> <?= $audit_data->infra_data->line_name; ?></p>
								<?php endif; ?>
								<?php if ($audit_data->infra_data->resource_name) : ?>
									<p><strong><?= $audit_data->infra_data->resource_question; ?> : </strong> <?= $audit_data->infra_data->resource_name; ?></p>
								<?php endif; ?>
								<?php if ($audit_data->infra_data->subresource_name) : ?>
									<p><strong><?= $audit_data->infra_data->subresource_question; ?> : </strong> <?= $audit_data->infra_data->subresource_name; ?></p>
								<?php endif; ?>
								<?php if ($audit_data->infra_data->proxy_date) : ?>
									<p><strong><?= $audit_data->infra_data->proxydate_question; ?> : </strong> <?= $audit_data->infra_data->proxy_date; ?></p>
								<?php endif; ?>
								<?php if ($audit_data->infra_data->sku_name) : ?>
									<p><strong><?= $audit_data->infra_data->sku_question; ?> : </strong> <?= $audit_data->infra_data->sku_name; ?></p>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						<?php foreach ($audit_data->audit_detail as $key => $value) : ?>
							<?php $url  = site_url() . "api/v2/formviaform/mainform/answer-data-view?user_id=" . $this->user_id . "&fvf_main_ans_id=" . $value->fvf_main_ans_id;
							$audit = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
							?>
							<div <?php if ($audit->is_nc_marked == '1') {
										echo 'class="detailblocki"';
									} else {
										echo 'class="detailblock"';
									} ?>>
								<p>
									<strong>Section : </strong><?= $value->fvf_section_name; ?>

									<?php
									//if($audit_data->approval_history[0]->approve_status == 1 ) { }else { 
									?>
									<!-- <i class="edit_icon audit_edit_btn fa fa-edit" rel="<?= $value->fvf_main_ans_id; ?>"></i></button> -->
									<?php //}
									?>

									<?php if ($value->is_edit_icon) : ?>
										<i class="edit_icon audit_edit_btn fa fa-edit" rel="<?= $value->fvf_main_ans_id; ?>"></i></button>
									<?php endif; ?>

								</p>

								<p><strong>Question : </strong><?= $value->fvf_main_field_name; ?></p>
								<?php if ($value->fvf_main_field_type == "Attachment") : ?>
									<p><strong>Ans : </strong><a href="<?= $value->answer; ?>" target="_blank" rel="noopener noreferrer"><?= $value->answer; ?></a></p>
								<?php elseif ($value->fvf_main_field_type == 'MultipleImage' && $value->answer) : ?>
									<?php
									$multi_ans = explode(',', $value->answer);
									foreach ($multi_ans as $img_url) :
									?>
										<a href="javascript:void(0)" ><img src="<?= $img_url; ?>" onclick="showDetails('<?= $img_url ?>')" width="100"></a>
									<?php
									endforeach;
									?>
								<?php else : ?>
									<p><strong>Ans : </strong><span style="color:<?= $value->is_answer_color; ?>"><?= $value->answer; ?></span></p>
								<?php endif; ?>
								<p><strong>Remark : </strong><?= $value->answer_remark; ?></p>

								<?php if ($value->answer_number_value) : ?>
									<p><strong>Number Value : </strong><?= $value->answer_number_value; ?></p>
								<?php endif; ?>

								<!-- @Maulik@24-06-2024 - show attachment -->
								<?php if ($value->answer_attachment) : ?>
									<?php //@Nilesh@31072026#DynamicRenamingAttachmentLabel
									$activityAttachmentLabel = !empty($value->attachment_label) ? $value->attachment_label : 'Attachment';
									?>
									<p><strong><?= $activityAttachmentLabel ?> : </strong>
										<a href="<?= $value->answer_attachment_fileurl; ?>" target="_blank" rel="noopener noreferrer">View Attachment</a>
									</p>
								<?php endif; ?>
								<!-- end -->

								<?php if ($value->fvf_main_field_type == 'Material') : ?>
									<p><strong> Qty : </strong><?= $value->is_value; ?></p>
								<?php endif; ?>

								<?php if ($value->answer_image) : ?>
									<p>
										<strong>Answer Image : </strong><br>
										<?php
										$multi_ans = explode(',', $value->answer_image);
										foreach ($multi_ans as $img_url) :
										?>
											<img src="<?= $img_url; ?>" onclick="showDetails('<?= $img_url ?>')" width="100">
										<?php
										endforeach;
										?>
									</p>
								<?php endif; ?>

								<?php if ($value->option_audit) : ?>
									<button class="btn btn-primary" onclick="return viewoptionaudit(this,'<?= $value->fvf_main_ans_id; ?>')">View</button>
									<div id="optionaudit<?= $value->fvf_main_ans_id; ?>" style="display: none;">
										<?php
										foreach ($value->option_audit as $key_opa => $value_opa) :
										?>
											<div class="detailblock mt-3">
												<p>
													<strong>Question : </strong><?= $value_opa->opt_question_name; ?>

													<?php if ($value_opa->is_edit_icon_hideqn) : ?>
														<i class="edit_icon audit_hide_edit_btn fa fa-edit" rel="<?= $value_opa->fvf_main_op_quest_audit_id; ?>" data-rel="<?= $other_data->fvf_main_audit_id; ?>"></i></button>
													<?php endif; ?>
												</p>
												<?php if ($value_opa->answer_type == "Image") : ?>
													<p><strong>Ans : </strong><img src="<?= $value_opa->fvf_main_op_quest_answer; ?>" width="100"></p>
												<?php else : ?>
													<p><strong>Ans : </strong><?= $value_opa->fvf_main_op_quest_answer; ?></p>
												<?php endif; ?>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>

								<?php if ($value->is_qty_apr_btn) : ?>
									<form method="post" action="<?= site_url(); ?>admin/web/formviaform/material-qty-approve-store" enctype="multipart/form-data">
										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
										<input type="hidden" name="fvf_main_ans_id" value="<?= $value->fvf_main_ans_id; ?>">
										<div class="col-md-12 row">
											<div class="col-md-6 mb-4 mt-4">
												<button type="Submit" name="is_approved" class="btn btn-success" style="width:100%;" value="1">Qty Approve</button>
											</div>
											<div class="col-md-6 mb-4 mt-4">
												<button type="Submit" name="is_approved" class="btn btn-danger" style="width:100%;" value="2">Qty Reject</button>
											</div>
										</div>
									</form>
								<?php endif; ?>

							</div>
						<?php endforeach; ?>
					</div>
				</div>




				<?php
				//$url  = site_url()."api/v2/formviaform/mainform/answer-data-view?user_id=".$this->user_id."&fvf_main_ans_id=".$fvf_main_ans_id;
				//$data['audit_data'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

				?>
				<?php if ($other_data->is_action_tab) : ?>
					<div class="tab-pane <?= $is_action_tab_selected ? 'active' : ''; ?>" id="audit_taskdetailtab" role="tabpanel">
						<div class="taskdata">
							<?php foreach ($audit_data->task_detail as $key => $value) : ?>




								<div class="detailblock">
									<?php // #tasktomeViewButton #vipin@04Apr2024 
									if($screentype == 'tasktome'){ ?>
										<!-- <a class="btn btn-info float-right" href="<?=site_url();?>admin/web/formviaform/main/auditedform/detail/new/<?= $fvf_main_audit_id; ?>?screentype=tasktome">View Details</a> -->
										<?php
										//@kiran@05042024
										$audit_id = $other_data->linked_mainaudit_id ? $other_data->linked_mainaudit_id : $fvf_main_audit_id; 
										?>
										<a class="btn btn-info float-right" href="<?=site_url();?>admin/formviaform/report/view/<?=$audit_id;?>is_screen=audit">View Details</a>
									<?php } ?>
									<p><strong>Question : </strong><?= $value->question_name; ?></p>
									<p><strong>Ans : </strong><?= $value->answer; ?></p>
									<?php if ($value->answer_remark) : ?>
										<p><strong>Remark : </strong><?= $value->answer_remark; ?></p>
									<?php endif; ?>
									<p><strong>Task Status : </strong><?= $value->task_status_name; ?></p>
									<p><strong>Task Responsibility : </strong><?= $value->task_responsibility_name; ?></p>
									<p><strong>Task Assigned By : </strong><?= $value->task_assigned_by; ?></p>
									<p><strong>Task Target Date : </strong><?= $value->task_target_date; ?></p>

									<?php if ($value->answer_image) : ?>
										<p>
											<strong>Answer Image : </strong><br>
											<?php
											$multi_ans = explode(',', $value->answer_image);
											foreach ($multi_ans as $img_url) :
											?>
												<img src="<?= $img_url; ?>" onclick="showDetails('<?= $img_url ?>')" width="100">
											<?php
											endforeach;
											?>
										</p>
									<?php endif; ?>

									<?php if ($value->task_status == 2) : ?>
										<p><strong>Task Completion Date : </strong><?= $value->task_completion_date; ?></p>
										<?php if ($value->task_completion_image) : ?>
											<img style="border: 1px solid black;" src="<?= $value->task_completion_image; ?>" width="100" height="100">
										<?php endif; ?>
									<?php endif; ?>

									<?php if ($value->ncform_obj->is_nc_detail_btn) : ?>
										<?php if ($value->ncform_obj->is_allow_multiple_audit) : 
											set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
											?>
											<div class="col-md-12">
												<a href="<?= site_url(); ?>admin/web/formviaform/nc/auditedforms/<?= $value->ncform_obj->nc_id; ?>" class="btn btn-success col-md-7 mt-2" style="display: inline-grid;text-align: left;">
													<span><?= $value->ncform_obj->nc_form_name; ?></span>
													<span class="mt-2">Total Submission: <?= $value->ncform_obj->total_audit; ?></span>
												</a>
												<a href="<?= site_url(); ?>admin/web/formviaform/main/formfields/<?= $value->ncform_obj->nc_form_id; ?>?nc_id=<?= $value->ncform_obj->nc_id; ?>&backbtn=<?=base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING'])?>" class="col-md-1"><i class="fa fa-plus-circle" style="font-size: 37px;color: black;"></i></a>
											</div>
										<?php else : ?>
											<a href="<?= site_url(); ?>admin/web/formviaform/main/auditedform/detail/<?= $value->ncform_obj->nc_audit_id; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">NC Submission Detail</a>

										<?php endif; ?>
									<?php endif; ?>

									<?php if ($value->nc_approve_data) : ?>
										<p class="mt-2"><strong>NC approve status : </strong><?= $value->nc_approve_data->nc_approve_status_name; ?></p>
										<p><strong>NC approval remark : </strong><?= $value->nc_approve_data->nc_approver_remark; ?></p>
										<p><strong>NC approved by : </strong><?= $value->nc_approve_data->nc_approved_by; ?></p>
									<?php endif; ?>

									<?php if ($value->is_task_release_btn) : ?>
										<form method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/release">
											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
											<input type="hidden" name="id" value="<?= $value->fvf_main_ans_id; ?>">
											<div class="col-md-12 mb-4 mt-4">
												<button type="Submit" name="btn_release" class="btn btn-primary col-md-4">NC Release</button>
											</div>
										</form>
									<?php endif; ?>

									<?php if ($value->is_task_accept_btn) : ?>
										<form method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/accept" enctype="multipart/form-data">

											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

											<input type="hidden" name="id" value="<?= $value->fvf_main_ans_id; ?>">
											<input type="hidden" name="audit_id" value="<?= $other_data->fvf_main_audit_id; ?>">
											<input type="hidden" name="form_type" value="main_form">
											<div class="col-md-12 mb-4 mt-4">
												<button type="Submit" name="btn_accept" class="btn btn-primary col-md-7">Accept</button>
											</div>
										</form>
									<?php endif; ?>

									<?php if ($value->is_task_submit) : ?>
										<hr>
										<form method="post" action="<?= site_url(); ?>admin/web/formviaform/task/insert" enctype="multipart/form-data">

											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

											<input type="hidden" name="id" value="<?= $value->fvf_main_ans_id; ?>">
											<input type="hidden" name="audit_id" value="<?= $other_data->fvf_main_audit_id; ?>">
											<input type="hidden" name="form_type" value="main_form">
											<div class="col-md-12">
												<div class="form-group m-form__group row">
													<label>Task Completion Image</label>
													<input type="file" accept="image/*" name="task_completion_image" class="form-control" onchange="readImageUpload(this);" <?= $value->is_task_completion_image_required ? "required" : ""; ?>>
													<img id="imagepreview" src="" alt="" />
												</div>
												<div class="form-group m-form__group row">
													<label>Task Remark</label>
													<input type="text" name="task_remark" class="form-control" <?= $value->is_countermeasure_required ? "required" : ""; ?>>
												</div>
												<div class="form-group m-form__group row">
													<label>Task Completion Date</label>
													<input type="text" class="form-control m_datepicker_completiondate" name="task_completion_date" required="" <?= $value->is_dynamic_completion_date ? "value='" . date('Y-m-d') . "'" : ''; ?>>
												</div>
												<button type="Submit" class="btn btn-success">
													Submit
												</button>
											</div>
										</form>
									<?php endif; ?>

									<?php if ($value->is_nc_apr_btn) : ?>
										<hr>
										<form method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/nc-approve">
											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
											<input type="hidden" name="fvf_main_ans_id" value="<?= $value->fvf_main_ans_id; ?>">
											<div class="row">
												<div class="col-md-12">
													<label>NC Approval Remark</label>
													<textarea class="form-control" name="nc_approver_remark"></textarea>
												</div>
												<div class="col-md-4 mb-4 mt-4">
													<button type="Submit" name="nc_approve_status" class="btn btn-success" style="width:100%;" value="1">NC Approve</button>
												</div>
												<div class="col-md-4 mb-4 mt-4">
													<button type="Submit" name="nc_approve_status" class="btn btn-danger" style="width:100%;" value="2">NC Reject</button>
												</div>
												<div class="col-md-4 mb-4 mt-4">
													<button type="Submit" name="nc_approve_status" class="btn btn-warning" style="width:100%;" value="3">NC Return</button>
												</div>
											</div>
										</form>
									<?php endif; ?>

									<?php if ($value->ncform_obj->is_nc_form_btn) : 
										set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
										?>
										<hr>
										<div class="col-md-12 mb-4 mt-4">
											<a href="<?= site_url(); ?>admin/web/formviaform/main/formfields/<?= $value->ncform_obj->nc_form_id; ?>?nc_id=<?= $value->ncform_obj->nc_id; ?>&backbtn=<?=base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING'])?>" class="btn btn-primary col-md-7"><?= $value->ncform_obj->nc_form_name; ?></a>
										</div>
									<?php endif; ?>

								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
				<?php if ($other_data->is_approve_tab) : ?>
					<div class="tab-pane <?= $is_approve_tab_selected ? 'active' : ''; ?>" id="audit_approvaldetailtab" role="tabpanel">
						<div class="approvaldata">
							<?php
							if ($audit_data->approval_history) :
								foreach ($audit_data->approval_history as $apr_detail) :
							?>
									<div class="detailblock">
										<p><strong>Status : </strong><?= $apr_detail->approve_status_name; ?></p>
										<p><strong>Approval Date : </strong><?= $apr_detail->approve_date != '0000-00-00 00:00:00' ? $apr_detail->approve_date : ""; ?></p>
										<p><strong>Approver Name : </strong><?= $apr_detail->approver_name; ?></p>
										<p><strong>Approver Remark : </strong><?= $apr_detail->approver_remark; ?></p>
									</div>
								<?php
								endforeach;
							else :
								?>
								<div class="detailblock">
									<p><strong>Approval Status : </strong><?= $audit_data->approve_detail->approve_status; ?></p>
									<?php if($audit_data->approve_detail->approve_date != '0000-00-00 00:00:00' && $audit_data->approve_detail->approve_date !=''):?>
										<p><strong>Approval Date : </strong><?= $audit_data->approve_detail->approve_date; ?></p>
									<?php endif;?>
									<?php if($audit_data->approve_detail->approver_name):?>
										<p><strong>Approver Name : </strong><?= $audit_data->approve_detail->approver_name; ?></p>
									<?php endif;?>
									<?php if($audit_data->approve_detail->approver_remark):?>
										<p><strong>Approver Remark : </strong><?= $audit_data->approve_detail->approver_remark; ?></p>
									<?php endif;?>
									<?php
										//@kiran@07032024#sequenceapproval-Sequence approval history 
										if($audit_data->approve_detail->is_approval_history==1):
									?>
										<p><button class="btn btn-primary" data-toggle="modal" data-target="#approvalhistorymodel">Approval history</button></p>
										<div class="modal fade" id="approvalhistorymodel" tabindex="-1" role="dialog" aria-hidden="true">
											<div class="modal-dialog" role="document">
												<div class="modal-content">
													<div class="modal-header">
														<h5 class="modal-title">Approval History</h5>
														<button type="button" class="close" data-dismiss="modal" aria-label="Close">
															<span aria-hidden="true">&times;</span>
														</button>
													</div>
													<div class="modal-body" style="max-height: 300px; overflow-y: auto;">
														<div class="ahistory col-md-12">
															<?php foreach($approvalhistory as $avalue):?>
																<div class="ahistory-section col-md-12" style="margin-top: 10px;box-shadow: 1px 1px 4px 1px;padding: 8px;">
																	<p><strong>Approval Status</strong> : <?=$avalue->approve_status_name;?></p>
																	<p><strong>Approved By</strong> : <?=$avalue->approved_by;?></p>
																	<p><strong>Approval Remark</strong> : <?=$avalue->approver_remark;?></p>
																	<p><strong>Approval Date</strong> : <?=$avalue->approval_date;?></p>
																</div>
															<?php endforeach;?>
														</div>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-dismiss="modal">
															Close
														</button>
													</div>
												</div>
											</div>
										</div>

									<?php endif;?>
								</div>
							<?php endif; ?>

							<?php if ($audit_data->approve_detail->is_apr_rjc_btn) : ?>
								<!-- @kiran@20032024 - Approval option removed from activity detail -->
								<!-- <div class="detailblock">
									<div>
										<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/web/formviaform/main/auditedform/approval/store">

											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

											<input type="hidden" name="fvf_main_audit_id" value="<?= $fvf_main_audit_id; ?>">

											<div class="col-md-12" style="margin-top: 20px;">
												<label>Remark</label>
												<textarea class="form-control" name="approver_remark"></textarea>
											</div>

											<div class="col-12">
												<div class="mt-3">
													<button type="Submit" name="btn_approve" value="btn_approve" class="btn btn-success buttons_apporval" style="background: green;">
														Approve
													</button>
													<button type="Submit" name="btn_reject" value="btn_reject" class="btn btn-danger buttons_apporval" style="background: red;">
														Reject
													</button>
												</div>
											</div>
										</form>
									</div>
								</div> -->
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>


			<?php if (!$other_data->is_onlyNcDetail) : ?>
				<div class="subformdata">
					<hr>
					<h4 style="color:blue;">External Forms :
						<?php if (empty($subformlist)) : ?>
							<a onclick="refreshForms();" style="float:right;cursor: pointer;"><i class="fa fa-refresh" style="font-size:20px;color: black;"></i></a>
						<?php endif; ?>
					</h4>
					<div class="SubForms col-md-12">
						<?php
						foreach ($subformlist as $key => $value) {
						?>
							<?php if (!$value->is_auditable_form && $value->audit_status == 'Pending') : ?>
								<a class="btn btn-primary col-md-7 subFormBtn" style="background: grey !important;pointer-events:none;color:white;"><?= $value->fvf_sub_form_name; ?></a>
							<?php endif; ?>
							<?php if ($value->audit_status == 'Completed') :
								//$url_completed = site_url()."admin/web/formviaform/sub/auditedform/detail/".$fvf_main_audit_id."?fvf_sub_form_id=".$value->fvf_sub_form_id;
								$url_completed = site_url() . "admin/web/formviaform/subform/audits/" . $fvf_main_audit_id . "/" . $value->fvf_sub_form_id;
							?>


								<a href="<?= $url_completed; ?>" class="<?php if ($value->is_subform_nc_marked == 1) {
																			echo "btn btn-primary col-md-7 subFormBtn detailc";
																		} else {
																			echo "btn btn-primary col-md-7 subFormBtn";
																		} ?>" style="background: green !important;color:white;">
									<p><strong><?= $value->fvf_sub_form_name; ?></strong></p>
									<p><strong>Last Submitted By : </strong> <?= $value->audited_by; ?></p>
									<p><strong>Last Submitted Date : </strong> <?= date("d M, Y h:i A", strtotime($value->audit_date_time)); ?></p>
								</a>
							<?php endif; ?>

							<?php
							$url_pending = site_url() . "admin/web/formviaform/sub/formfields/" . $value->fvf_sub_form_id . "?fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_main_form_id=" . $other_data->fvf_main_form_id;
							if ($value->is_auditable_form && $value->audit_status == "Pending") :
							?>
								<a href="<?= $url_pending; ?>" class="btn btn-primary col-md-7 subFormBtn" style="background: yellow !important;color:black;"><?= $value->fvf_sub_form_name; ?></a>
							<?php endif; ?>

							<?php if ($value->is_allow_multiple_audit_new) : ?>
								<a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="font-size: 40px;margin: 15px;color: black;"></i>
								<?php endif; ?>

							<?php } ?>
					</div>
				</div>

				<div class="secondary-form-listdiv mb-3" style="position: relative;">
					<div id="secondary_loader">Loading....</div>
				</div>

			<?php endif; ?>
		</div>
	</div>
</div>
</div>

<!-- Audit edit model -->
<div class="modal fade" id="auditEditModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding:10px;">
				<h5 class="modal-title">
					Submission Edit
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="audit_edit_view">
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="auditHideEditModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding:10px;">
				<h5 class="modal-title">
					Submission Edit
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="audit_hide_edit_view">
				</div>
			</div>
		</div>
	</div>
</div>
<!-- Audit edit model -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/image_preview"); ?>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder: "--- Select Value ---"
	});
	$(document).on('focus', '.m_datepicker_completiondate', function() {
		$(this).datepicker({
			todayHighlight: true,
			format: 'yyyy-mm-dd',
			autoclose: true
		})
	});
</script>
<script type="text/javascript">
	$('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
		/*$('#sample_1').dataTable({
	        order: [],
	    });
	    $('#sample_2').dataTable({
	        order: [],
	    });*/
	});
</script>
<script type="text/javascript">
	function viewoptionaudit(thiselement, id) {
		$("#optionaudit" + id).toggle();
	}
</script>

<script type="text/javascript">
	$(document).on('click', '.audit_edit_btn', function(e) {
		var fvf_main_ans_id = $(this).attr("rel");
		$.ajax({
			type: 'GET',
			url: site_url + "admin/web/formviaform/webaudit/mainform/audit-edit-view",
			data: {
				fvf_main_ans_id: fvf_main_ans_id
			},
			success: function(data) {
				$(".audit_edit_view").html(data);
				$('#auditEditModel').modal('toggle');
			}
		});
	});
	$(document).on('click', '.audit_hide_edit_btn', function(e) {
		var fvf_main_op_quest_audit_id = $(this).attr("rel");
		var fvf_main_audit_id = $(this).attr("data-rel");
		// $(".audit_hide_edit_view").html('');
		// $(".audit_edit_view").removeAttr(style);
		$.ajax({
			type: 'GET',
			url: site_url + "admin/web/formviaform/webaudit/mainform/audit-hide-edit-view",
			data: {
				fvf_main_op_quest_audit_id: fvf_main_op_quest_audit_id,
				fvf_main_audit_id: fvf_main_audit_id
			},
			success: function(data) {
				$(".audit_hide_edit_view").html(data);
				$('#auditHideEditModel').modal('toggle');
			}
		});
	});

	//@kiran@02082023 - show loader for secondary-forms
	const is_loader = `<?= $other_data->is_secondary_loader; ?>`;
	const screentype = `<?= $screentype; ?>`;
	const loaderElement = document.getElementById('secondary_loader');
	const loader_time_ml = parseInt(`<?= $other_data->is_secondary_loader_time ? $other_data->is_secondary_loader_time : 1; ?>`) * 60 * 1000;
	/*//code-commented @kiran@05092023
	if(is_loader == 1){
		loaderElement.style.display = 'block';
		setTimeout(() => {
		   secondaryFormsApi();
		}, loader_time_ml);
	}else{
		secondaryFormsApi();
	}*/

	if (screentype == 'activity') {
		secondaryFormsApi();
	}

	function secondaryFormsApi() {
		const audit_id = `<?= $other_data->fvf_main_audit_id; ?>`;
		const form_id = `<?= $other_data->fvf_main_form_id; ?>`;
		$.ajax({
			type: 'get',
			url: `${site_url}admin/web/formviaform/main/secondary-forms?fvf_main_audit_id=${audit_id}&fvf_main_form_id=${form_id}`,
			beforeSend: function() {
				$(document).off('ajaxStart');
			},
			success: function(data) {
				if (loaderElement) {
					loaderElement.style.display = 'none';
				}
				$(".secondary-form-listdiv").html(data);
			}
		});
	}

	function refreshForms() {
		$("#loading_ajax").show();
		secondaryFormsApi();
	}
</script>
<?php $this->load->view('form_via_form/webaudit/main/formviaform_ifblock_status_apicall'); ?>