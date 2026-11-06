<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_screen = $this->input->get("is_screen");
// @Nilesh@260826##-Score, Total and Percentage columns follow checksheet Total Score flag
$show_score_column = (is_object($question_information) && isset($question_information->is_total_score) && $question_information->is_total_score == 1);
// @Nilesh@260826##-end
?>
<?php $this->load->view("layout/header"); ?>

<style type="text/css">
	.AuditView {
		background: white;
		padding: 16px;
		border-radius: 14px;
		margin-bottom: 15px;
	}

	.AuditView>p {
		font-size: 13px;
	}

	.lableName {
		font-size: 14px;
		color: #1589C2;
	}

	#sample_1 tbody td {
		word-wrap: break-word;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Checksheet Report View1</strong>
				<button class="btn btn-secondary mb-2" onclick="window.history.go(-1); return false;" style="float: right;line-height: 10px;">Back</button>
			</div>
			<div class="AuditView">
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="AuditData row">
					<div class="col-md-12">
						<style type="text/css">
							.borderremove {
								border-left: 0 !important;
								border-right: 0 !important;
							}

							.questiontd {
								background: green;
								color: white;
							}

							.ncarea {
								padding: 10px;
								border: 2px solid red !important;
								margin-bottom: 15px;
							}
						</style>

						<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
							<thead>
								<tr>
									<th class="borderremove"><?= $main_audit->fvf_main_form_name; ?>&nbsp;<?= $main_audit->control_number ? " (" . $main_audit->control_number . ")" : ""; ?></th>
									<?php if (empty($rp_type) && $rp_type != 'qa_report') : ?>
										<!-- @Nilesh@260826##-show score column base on checksheet control Total Score flag  -->
										<?php if ($show_score_column) : ?>
										<th class="borderremove"></th>
										<?php endif; ?>
										<!-- @Nilesh@260826##-end -->
										<td class="borderremove"></td>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<!-- @Nilesh@240926##-spacer cells for Total and Percentage, same Total Score flag as Score -->
										<?php if ($show_score_column) : ?>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<?php endif; ?>
									<?php endif; ?>
									<th>Area : <?= $area_name; ?> <?= $resource_name ? " <br> Resource : " . $resource_name : ''; ?> <?= $subresource_name ? " <br> Subresource : " . $subresource_name : ''; ?></th>
									<th><?= $main_audit->audited_by; ?></th>
									<th><?= date("d/m/Y h:i A", strtotime($main_audit->created_at)); ?></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<th class="questiontd">Question</th>
									<th class="questiontd">Section</th>
									<th class="questiontd">Answer</th>
									<th class="questiontd">Answer Image</th>

									<?php if (empty($rp_type) && $rp_type != 'qa_report') : ?>
										<!-- @Nilesh@260826##-show score column base on checksheet control Total Score flag  -->
										<?php if ($show_score_column) : ?>
										<th class="questiontd">Score</th>
										<?php endif; ?>
										<!-- @Nilesh@260826##-end -->
										<th class="questiontd">Remark</th>
										<th class="questiontd"><?= $question_information->fvf_main_question_specification_first ? $question_information->fvf_main_question_specification_first : "Specification 1" ?></th>
										<th class="questiontd"><?= $question_information->fvf_main_question_specification_second ? $question_information->fvf_main_question_specification_second : "Specification 2" ?></th>
										<th class="questiontd"><?= $question_information->fvf_main_question_specification_second ? $question_information->fvf_main_question_specification_third : "Specification 3" ?></th>
										<th class="questiontd"><?= $question_information->fvf_main_question_specification_fourth ? $question_information->fvf_main_question_specification_fourth : "Specification 4" ?></th>
										<th class="questiontd"><?= $question_information->fvf_main_question_specification_fifth ? $question_information->fvf_main_question_specification_fifth : "Specification 5" ?></th>
										<th class="questiontd">NC marked</th>
										<th class="questiontd">NC remark</th>
										<th class="questiontd">Completion Image</th>
										<!-- @Nilesh@240926##-Total and Percentage follow the same Total Score flag as Score -->
										<?php if ($show_score_column) : ?>
										<th class="questiontd">Total</th>
										<th class="questiontd">Percentage</th>
										<?php endif; ?>
									<?php endif; ?>
								</tr>
								<?php
								$total_score = 0;
								$total_number = 0;
								foreach ($sectiondata as $key => $value) :
								?>

									<!-- <tr>
										<td class="borderremove"></td>
										<td class="borderremove"><strong><?= $value->fvf_section_name; ?></strong></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
									</tr> -->

									<?php
									$array_sect = array("fvf_main_audit_id" => $fvf_main_audit_id, "fvf_section_id" => $value->fvf_section_id);
									$questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswers($array_sect);
									$sum = 0;

									foreach ($questions_answer as $keyQ => $value_q) :

										//$value_q->is_nc_marked = "Yes";

										$score = 0;
										if (is_numeric($value_q->answer)) {
											// $sum += $value_q->answer;
											$total_number = $total_number + 1;
										}

										if ($value_q->fvf_main_field_type == 'Radio') :
											$sum += $value_q->answer_option_value;
											$score = $value_q->answer_option_value;
										elseif ($value_q->fvf_main_field_type === 'Scoring' && is_numeric($value_q->answer)) :
											// @Nilesh@250926##-Scoring answer joins the same section sum as Radio
											$score = $value_q->answer;
											$sum += $score;
										elseif ($value_q->fvf_main_field_type === 'Dropdown' && !empty($value_q->fvf_main_field_option_id)) :
											$dropdown_option = $this->Sitefunction->fetchData("form_via_form_main_field_options", array("fvf_main_field_option_id" => $value_q->fvf_main_field_option_id), "fvf_main_field_option_value");
											$dropdown_option = $dropdown_option[0] ?? null;
											if (is_object($dropdown_option) && is_numeric($dropdown_option->fvf_main_field_option_value)) {
												// @Nilesh@250926##-Dropdown option value joins the same section sum as Radio
												$score = $dropdown_option->fvf_main_field_option_value;
												$sum += $score;
											}
										endif;

										//$fvf_max_question_number = $this->FormViaFormReportModel->fvfMainMaxQuestionNumberValue($value_q->fvf_main_field_id);
										$question_data = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $value_q->fvf_main_field_id), "fvf_max_question_number,fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3")[0] ?? "";
										$fvf_max_question_number = $question_data->fvf_max_question_number ?? "";
										$percentage = "";
										if ($fvf_max_question_number) {
											$percentage = ($value_q->answer * 100) / $fvf_max_question_number;
											$percentage = number_format($percentage, 2);
										}
									?>
										<tr>

											<?php if (in_array($user_role, array(2)) || in_array($user_role, array(5))) : ?>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>style="cursor: pointer;" data-toggle="modal" data-target="#auditedit<?= $value_q->fvf_main_ans_id; ?>">
													<strong><?= $value_q->fvf_main_field_name; ?></strong>
												</td>
											<?php else : ?>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><strong><?= $value_q->fvf_main_field_name; ?></strong></td>
											<?php endif; ?>

											<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $value->fvf_section_name; ?></td>

											<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>>
												<?php
												if ($value_q->fvf_main_field_type == 'MultipleImage' && $value_q->answer) :
													$images_ans = explode(',', $value_q->answer);
													foreach ($images_ans as $valueans_img) :
														$a_url = $this->ImageUpload->getAnswerImageUrl($valueans_img, $main_audit->created_at);
												?>
														<img src="<?= $a_url; ?>" width="100">
														</strong>
												<?php
													endforeach;
												else :
													echo $value_q->answer;
												endif;
												?>
											</td>
											<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>>
												<?php
												if ($value_q->answer_image) :
													$images_ans = explode(',', $value_q->answer_image);
													foreach ($images_ans as $valueans_img) :
														$a_url = $this->ImageUpload->getAnswerImageUrl($valueans_img, $main_audit->created_at);
												?>
														<img src="<?= $a_url; ?>" width="100">
														</strong>
												<?php
													endforeach;
												endif;
												?>
											</td>

											<?php if (empty($rp_type) && $rp_type != 'qa_report') : ?>
												<!-- @Nilesh@260826##-show score column base on checksheet control Total Score flag  -->
												<?php if ($show_score_column) : ?>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $score; ?></td>
												<?php endif; ?>
												<!-- @Nilesh@260826##-end -->
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $value_q->answer_remark; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $question_data->fvf_main_field_info; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $question_data->fvf_main_field_info2; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $question_data->fvf_main_field_info3; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $question_data->fvf_main_field_info4; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $question_data->fvf_main_field_info5; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $value_q->is_nc_marked ? "Yes" : ""; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $value_q->task_remark; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>>
													<?php if ($value_q->task_completion_image) { ?>
														<img src="<?= site_url(); ?>uploads/form_via_form/task_images/<?= $value_q->task_completion_image; ?>" width="100">
														</strong>
													<?php } ?>
												</td>
												<!-- @Nilesh@240926##-Total and Percentage follow the same Total Score flag as Score -->
												<?php if ($show_score_column) : ?>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $fvf_max_question_number; ?></td>
												<td <?php if ($value_q->is_nc_marked == 1) { ?> class="ncarea" <?php } else { ?> class="" <?php } ?>><?= $percentage; ?></td>
												<?php endif; ?>
											<?php endif; ?>

											<!-- Edit model -->
											<div class="modal fade" id="auditedit<?= $value_q->fvf_main_ans_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
												<div class="modal-dialog" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Audit Answer</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<form action="<?= site_url(); ?>admin/formviaform/mainaudit/edit/action" method="post">
																<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
																<input type="hidden" name="fvf_main_ans_id" value="<?= $value_q->fvf_main_ans_id; ?>">
																<div class="row">
																	<div class="col-md-12">
																		<p><strong>Question : </strong> <?= $value_q->fvf_main_field_name; ?></p>
																		<p><strong>Answer : </strong> <?= $value_q->answer; ?></p>
																		<?php if ($value_q->fvf_main_field_type == "Textbox") : ?>
																			<div class="form-group m-form__group">
																				<label class="form-label">Answer</label>
																				<input type="text" name="answer" class="form-control" value="<?= $value_q->answer; ?>" required>
																			</div>
																		<?php endif; ?>
																		<div class="form-group m-form__group">
																			<label class="form-label">Answer Remark</label>
																			<input type="text" name="answer_remark" class="form-control" value="<?= $value_q->answer_remark; ?>">
																		</div>
																	</div>
																</div>
																<div class="row">
																	<div class="col-12">
																		<button type="Submit" class="btn btn-success">Update</button>
																	</div>
																</div>
															</form>
														</div>
													</div>
												</div>
											</div>
											<!-- End edit model -->

										</tr>
									<?php
									endforeach;
									?>
									<?php if ($main_audit->view_score_form == 0 && $is_screen != 'audit' && $show_score_column) {
										$total_score += $sum;

										if ($rp_type != 'qa_report') {
									?>
											<tr>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"><strong>Total Score : </strong></td>
												<!-- @Nilesh@260826##-show score column base on checksheet control Total Score flag  -->
												<?php if ($show_score_column) : ?>
												<td class="borderremove"><strong><?= $sum; ?></strong></td>
												<?php endif; ?>
												<!-- @Nilesh@260826##-end -->
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
												<td class="borderremove"></td>
											</tr>
									<?php }
									} ?>
								<?php
								endforeach;
								?>

								<?php if ($total_score) :
									$average = $total_score / $total_number;
								?>
									<tr>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"><strong>Overall Score : </strong></strong></td>
										<!-- <td class="borderremove">Average Score : <strong><?= number_format($average, 2); ?></strong></td> -->
										 <!-- @Nilesh@260826##-show score column base on checksheet control Total Score flag  -->
										<?php if ($show_score_column) : ?>
										<td class="borderremove"><strong><?= $total_score; ?></td>
										<?php endif; ?>
										<!-- @Nilesh@260826##-end -->
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
									</tr>
								<?php endif; ?>

								<?php
								foreach ($sub_audits as $key => $value) {
								?>
									<tr style="background: #10ABD7 !important;color:white">
										<th class="borderremove"><?= $value->fvf_sub_form_name; ?></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<td class="borderremove"></td>
										<!-- @Nilesh@240926##-spacer cells for Total and Percentage, same Total Score flag as Score -->
										<?php if ($show_score_column) : ?>
										<th class="borderremove"></th>
										<th class="borderremove"></th>
										<?php endif; ?>
										<th><?= $value->audited_by; ?></th>
										<th><?= date("d/m/Y h:i A", strtotime($value->created_at)); ?></th>
									</tr>

									<tr>
										<th class="questiontd">Question</th>
										<th class="questiontd">Section</th>
										<th class="questiontd">Answer</th>
										<th class="questiontd">Answer Image</th>
										<th class="questiontd">Remark</th>
										<th class="questiontd">NC marked</th>
										<th class="questiontd">NC remark</th>
										<th class="questiontd">Completion Image</th>
										<!-- @Nilesh@240926##-Total and Percentage follow the same Total Score flag as Score -->
										<?php if ($show_score_column) : ?>
										<th class="questiontd">Total</th>
										<th class="questiontd">Percentage</th>
										<?php endif; ?>
									</tr>

									<?php
									$sub_formdata = $this->FormViaFormReportModel->getSubFormDataReport(array("fvf_sub_audit_id" => $value->fvf_sub_audit_id));
									foreach ($sub_formdata as $keyQ => $value_q) {

										$fvf_max_question_number = $this->FormViaFormReportModel->fvfSubMaxQuestionNumberValue($value_q->fvf_sub_field_id);
										$percentage = "";
										if ($fvf_max_question_number) {
											$percentage = ($value_q->answer * 100) / $fvf_max_question_number;
											$percentage = number_format($percentage, 2);
										}
									?>
										<tr>

											<?php if (in_array($user_role, array(2))  || in_array($user_role, array(5))) : ?>
												<td style="cursor: pointer;" data-toggle="modal" data-target="#auditsubedit<?= $value_q->fvf_sub_ans_id; ?>">
													<strong><?= $value_q->fvf_sub_field_name; ?></strong>
												</td>
											<?php else : ?>
												<td><strong><?= $value_q->fvf_sub_field_name; ?></strong></td>
											<?php endif; ?>
											<td></td>
											<td><?= $value_q->answer; ?></td>
											<td>
												<?php if ($value_q->answer_image) :
													$img_url = $this->ImageUpload->getAnswerImageUrl($value_q->answer_image, $value->created_at);
													if ($img_url) :
												?>
														<img src="<?= $img_url; ?>" width="100">
														<!-- &nbsp;&nbsp;<strong style="word-break: break-word;">
													<a href="<?= site_url(); ?>uploads/form_via_form/answer_images/<?= $value_q->answer_image; ?>" target="_blank" rel="noopener noreferrer"><?= site_url(); ?>uploads/form_via_form/answer_images/<?= $value_q->answer_image; ?></a> -->
														</strong>
												<?php endif;
												endif; ?>
											</td>
											<td><?= $value_q->answer_remark; ?></td>
											<td><?= $value_q->is_nc_marked ? "Yes" : ""; ?></td>
											<td><?= $value_q->task_remark; ?></td>
											<td>
												<?php if ($value_q->task_completion_image) { ?>
													<img src="<?= site_url(); ?>uploads/form_via_form/task_images/<?= $value_q->task_completion_image; ?>" width="100">
													</strong>
												<?php } ?>
											</td>
											<!-- @Nilesh@240926##-Total and Percentage follow the same Total Score flag as Score -->
											<?php if ($show_score_column) : ?>
											<td><?= $fvf_max_question_number; ?></td>
											<td><?= $percentage; ?></td>
											<?php endif; ?>

											<!-- Sub Edit model -->
											<div class="modal fade" id="auditsubedit<?= $value_q->fvf_sub_ans_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
												<div class="modal-dialog" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Audit Answer</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<form action="<?= site_url(); ?>admin/formviaform/subaudit/edit/action" method="post">
																<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
																<input type="hidden" name="fvf_sub_ans_id" value="<?= $value_q->fvf_sub_ans_id; ?>">
																<div class="row">
																	<div class="col-md-12">
																		<p><strong>Question : </strong> <?= $value_q->fvf_sub_field_name; ?></p>
																		<p><strong>Answer : </strong> <?= $value_q->answer; ?></p>
																		<?php if ($value_q->fvf_sub_field_type == "Textbox") : ?>
																			<div class="form-group m-form__group">
																				<label class="form-label">Answer</label>
																				<input type="text" name="answer" class="form-control" value="<?= $value_q->answer; ?>" required>
																			</div>
																		<?php endif; ?>
																		<div class="form-group m-form__group">
																			<label class="form-label">Answer Remark</label>
																			<input type="text" name="answer_remark" class="form-control" value="<?= $value_q->answer_remark; ?>" required>
																		</div>
																	</div>
																</div>
																<div class="row">
																	<div class="col-12">
																		<button type="Submit" class="btn btn-success">Update</button>
																	</div>
																</div>
															</form>
														</div>
													</div>
												</div>
											</div>
											<!-- End edit model -->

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
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
	jQuery(document).ready(function() {
		$('#sample_1').DataTable({
			order: [],
			dom: 'Bfrtip',
			buttons: [{
					extend: 'excel',
					text: 'Export to Excel'
				},
				{
					extend: 'pdf',
					text: 'Export to PDF',
					orientation: 'landscape',
					customize: function(doc) {
						doc.defaultStyle.font = 'Devanagari';
						doc.pageSize = 'A3';
					}
				}
			],
			paging: false,
			// scrollX: true,
			// @Nilesh@010926##-omit aTargets 15 when Score column is hidden so DataTable init (and export buttons) still run
			aoColumnDefs: [{
				bSortable: false,
				aTargets: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12<?php if ($show_score_column) : ?>, 15<?php endif; ?>]
			}]
		});
	});
</script>
<!-- <script type="text/javascript">
	$('#sample_1').dataTable({
		order: [],
		dom: 'Bfrtip',
		buttons: [{
				extend: 'excel',
				text: 'Export to Excel'
			}, //'excel'
		],
		"paging": false,
		"ordering": false,
	});
</script> -->

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder: "--- Select Value ---"
	});
</script>