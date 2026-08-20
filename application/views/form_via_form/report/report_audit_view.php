<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_screen = $this->input->get("is_screen");
?>
<?php $this->load->view("layout/header"); ?>

<?php
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
if ($is_screen === 'audit') {
	$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id" => $this->module_id, "report_type" => "audit_report"));
} else {
	$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id" => $this->module_id, "report_type" => "submission_report"));
}
$question = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "question");
$info_1 = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "info_1");
$info_2 = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "info_2");
$info_3 = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "info_3");
$answer = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "answer");
$answer_number = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "answer_number");
$answer_image = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "answer_image");
//@kiran@20082025 - Improvement - Show answer attachment in audit detail report
$answer_attachment = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "answer_attachment");
//end@kiran
$remark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "remark_detail");
?>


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

	.audit-img {
		border: 1px solid #000;
		padding: 2px;
		margin-bottom: 5px;
		width: 100px;
		height: 75px;
	}

	#sample_1 tbody td {
		word-wrap: break-word;
	}

	.single-line-link {
		/* white-space: nowrap; */
		overflow: hidden;
		text-overflow: ellipsis;
		display: inline-block;
		max-width: 100%;
	}

	#sample_1 > thead{
		color: #2C2D33 !important;
		border-bottom: 1px solid #E1E2E9 !important;
		background-color: #fff !important;
	}
</style>

<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Audit Report View</strong>
				<a href="<?= $_SERVER['HTTP_REFERER'] ?>" style="float: right;margin-top: -7px;" class="btn btn-secondary mb-2 ml-0">BACK</a>
			</div>
			<div class="AuditView">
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
						</style>
						<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
							<thead>
								<tr>
									<?php if ($question->is_display == 1) : ?>
										<th class="borderremove"><?= $main_audit->fvf_main_form_name; ?></th>
									<?php endif; ?>
									<?php if ($info_1->is_display == 1) : ?>
										<th class="borderremove"></th>
									<?php endif; ?>
									<?php if ($info_2->is_display == 1) : ?>
										<th class="borderremove"></th>
									<?php endif; ?>
									<?php if ($info_3->is_display == 1) : ?>
										<th class="borderremove"></th>
									<?php endif; ?>
									<?php if ($answer->is_display == 1) : ?>
										<th>Area : <?= $area_name; ?></th>
									<?php endif; ?>
									<?php if ($answer_number->is_display == 1) : ?>
										<th class="borderremove"></th>
									<?php endif; ?>
									<?php if ($answer_image->is_display == 1) : ?>
										<th>Audited By : <?= $main_audit->audited_by; ?></th>
									<?php endif; ?>
									<!-- //@kiran@20082025 - Improvement - Show answer attachment in audit detail report -->
									<?php if ($answer_number->is_display == 1) : ?>
										<th class="borderremove"></th>
									<?php endif; ?>
									<!-- end@kiran -->
									<?php if ($remark->is_display == 1) : ?>
										<th><?= date("d/m/Y h:i A", strtotime($main_audit->created_at)); ?></th>
									<?php endif; ?>
								</tr>
							</thead>
							<tbody>
								<tr>
									<?php if ($question->is_display == 1) : ?>
										<th class="questiontd"><?= $question->columnName; ?></th>
									<?php endif; ?>
									<?php if ($info_1->is_display == 1) : ?>
										<th class="questiontd"><?= $info_1->columnName; ?></th>
									<?php endif; ?>
									<?php if ($info_2->is_display == 1) : ?>
										<th class="questiontd"><?= $info_2->columnName; ?></th>
									<?php endif; ?>
									<?php if ($info_3->is_display == 1) : ?>
										<th class="questiontd"><?= $info_3->columnName; ?></th>
									<?php endif; ?>
									<?php if ($answer->is_display == 1) : ?>
										<th class="questiontd"><?= $answer->columnName; ?></th>
									<?php endif; ?>
									<?php if ($answer_number->is_display == 1) : ?>
										<th class="questiontd"><?= $answer_number->columnName; ?></th>
									<?php endif; ?>
									<?php if ($answer_image->is_display == 1) : ?>
										<th class="questiontd"><?= $answer_image->columnName; ?></th>
									<?php endif; ?>
									<!-- //@kiran@20082025 - Improvement - Show answer attachment in audit detail report -->
									<?php if ($answer_attachment->is_display == 1) : ?>
										<th class="questiontd"><?= $answer_attachment->columnName; ?></th>
									<?php endif; ?>
									<!-- end@kiran -->
									<?php if ($remark->is_display == 1) : ?>
										<th class="questiontd"><?= $remark->columnName; ?></th>
									<?php endif; ?>
								</tr>
								<?php
								foreach ($sectiondata as $key => $value) :
								?>
									<tr>
										<?php if ($question->is_display == 1) : ?>
											<td class="borderremove"></td>
										<?php endif; ?>
										<?php if ($info_1->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($info_2->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($info_3->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($answer->is_display == 1) : ?>
											<td class="borderremove"><strong><?= $value->fvf_section_name; ?></strong></td>
										<?php endif; ?>
										<?php if ($answer_number->is_display == 1) : ?>
											<td class="borderremove"></td>
										<?php endif; ?>
										<?php if ($answer_image->is_display == 1) : ?>
											<td class="borderremove"></td>
										<?php endif; ?>
										<!-- //@kiran@20082025 - Improvement - Show answer attachment in audit detail report -->
										<?php if ($answer_attachment->is_display == 1) : ?>
											<td class="borderremove"></td>
										<?php endif; ?>
										<!-- end@kiran -->
										<?php if ($remark->is_display == 1) : ?>
											<td class="borderremove"></td>
										<?php endif; ?>
									</tr>
									<?php

									$array_sect = array("fvf_main_audit_id" => $fvf_main_audit_id, "fvf_section_id" => $value->fvf_section_id);
									$questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswers($array_sect);
									foreach ($questions_answer as $keyQ => $value_q) :
										// answer image in audit report #maulik@10Jan2024
										$question_answer_image = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits", array("fvf_main_ans_id" => $value_q->fvf_main_ans_id, "answer_type" => "Image", "fvf_main_op_quest_answer !=" => ''));
										$question_data = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $value_q->fvf_main_field_id), "fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3")[0] ?? "";
										//for image path #vipin@12Apr2023
										if ($value_q->fvf_main_field_type == 'Attachment' && $value_q->answer) {
											$attach_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/answertype_attachment/" . $value_q->answer;
											$value_q->answer = file_exists($attach_url) ?  site_url() . $attach_url : "";
										}
										if ($value_q->fvf_main_field_type == 'MultipleImage') {
											$images = $value_q->answer && is_string($value_q->answer) ? array_filter(explode(',', $value_q->answer)) : [];
											foreach ($images as $value_v) {
												$a_url = $this->ImageUpload->getAnswerImageUrl($value_v, $main_audit->created_at);
												if (!empty($a_url)) {
													$attach_urls[] = $a_url;
												}
											}
											$value_q->answer = implode(',', $attach_urls);
										}

										$answer_imgar = array();
										if ($value_q->answer_image) :
											$images_ans = $value_q->answer_image && is_string($value_q->answer_image) ? explode(',', $value_q->answer_image) : [];
											foreach ($images_ans as $valueans_img) {
												$a_url = $this->ImageUpload->getAnswerImageUrl($valueans_img, $main_audit->created_at);
												if (!empty($a_url)) {
													$answer_imgar[] = $a_url;
												}
											}
										endif;

										//@kiran@20082025 - Improvement - Show answer attachment in audit detail report
										$answer_attachmentar = array();
										if ($value_q->answer_attachment) :
											$images_ans_attch = $value_q->answer_attachment && is_string($value_q->answer_attachment) ? explode(',', $value_q->answer_attachment) : [];
											foreach ($images_ans_attch as $valueans_attch) {
												$a_url = $this->ImageUpload->getAnswerImageUrl($valueans_attch, $main_audit->created_at);
												if (!empty($a_url)) {
													$answer_attachmentar[] = $a_url;
												}
											}
										endif;
										//end@kiran
									?>
										<tr>
											<?php if ($question->is_display == 1) : ?>
												<td><strong><?= $value_q->fvf_main_field_name; ?></strong></td>
											<?php endif; ?>
											<?php if ($info_1->is_display == 1) : ?>
												<td><?= $question_data->fvf_main_field_info ?? ''; ?></td>
											<?php endif; ?>
											<?php if ($info_2->is_display == 1) : ?>
												<td><?= $question_data->fvf_main_field_info2 ?? ''; ?></td>
											<?php endif; ?>
											<?php if ($info_3->is_display == 1) : ?>
												<td><?= $question_data->fvf_main_field_info3 ?? ''; ?></td>
											<?php endif; ?>
											<?php if ($answer->is_display == 1) : ?>
												<td>	
													<?php if (in_array($value_q->fvf_main_field_type, ['MultipleImage']) && $value_q->answer) :
														$urls = $value_q->answer && is_string($value_q->answer) ? explode(',', $value_q->answer) : [];
														// @Maulik @23-05-2024 show all uploaded images in single td
														foreach ($urls as $imgurl) {
															echo "<div><img src='$imgurl' class='audit-img'><br>
															<a href='$imgurl' target='_blank' rel='noopener noreferrer' style='word-break: break-all;'>$imgurl</a></div><br>";
														}
														// end
														// foreach ($urls as $imgurl) :
														// 	echo "<td><img src=" . $imgurl . " class='audit-img'>
														// 		<a href=" . $imgurl . " target='_blank' rel='noopener noreferrer'>" . $imgurl . "</a></td>
														// 	";
														// 	// echo "<td>
														// 	// <img src=" . $imgurl . " class='audit-img'>
														// 	// <a href=" . $imgurl . " target='_blank' rel='noopener noreferrer'>" . $imgurl . "</a>
														// 	// </td>";
														// endforeach;
													?>
													<?php else : ?>
														<!-- <td> -->
															<?= $value_q->answer; ?><br>
															<!-- answer image in audit report #maulik@10Jan2024 -->
															<?php
															foreach ($question_answer_image as $key_ai => $value_ai) :
																if ($value_ai->answer_type == "Image" && $value_ai->fvf_main_op_quest_answer) :
																	$hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($value_ai->fvf_main_op_quest_answer, $value_ai->created_at);
																	if ($hideq_imgurl) :
															?>
																		<hr>
																		<strong><?= $value_ai->opt_question_name; ?></strong> :<br>
																		<img src="<?= $hideq_imgurl; ?>" class="audit-img" width="50">
																		<strong style="word-break: break-word;">
																			<a href="<?= $hideq_imgurl; ?>" target="_blank" rel="noopener noreferrer"><?= $hideq_imgurl; ?></a>
																		</strong>
																<?php endif;
																endif;
															endforeach; ?>
															<!-- end -->
														<!-- </td> -->
													<?php endif; ?>
												</td>
											<?php endif; ?>
											<?php if ($answer_number->is_display == 1) : ?>
												<td><?= $value_q->answer_number_value; ?></td>
											<?php endif; ?>
											<?php if ($answer_image->is_display == 1) : ?>
												<td>
													<?php if (!empty($answer_imgar)) :
														foreach ($answer_imgar as $ansimg) :
													?>
															<!-- render answer type img  (subhanshu) @kiran@16-6-23 modified -->
															<img src="<?= $ansimg; ?>" class="audit-img">
															</strong>
															<!-- #Maulik#20-03-2024  add class single-line-link -->
															<a href="<?= $ansimg; ?>" target="_blank" rel="noopener noreferrer" class="single-line-link"><?= $ansimg; ?></a>
													<?php endforeach;
													endif; ?>
												</td>
											<?php endif; ?>
											<!-- //@kiran@20082025 - Improvement - Show answer attachment in audit detail report -->
											<?php if ($answer_attachment->is_display == 1) : ?>
												<td>
													<?php if (!empty($answer_attachmentar)) :
														foreach ($answer_attachmentar as $ansattch) :
													?>
															<a href="<?= $ansattch; ?>" target="_blank" rel="noopener noreferrer" class="single-line-link"><?= $ansattch; ?></a>
													<?php endforeach;
													endif; ?>
												</td>
											<?php endif; ?>
											<!-- end@kiran -->
											<?php if ($remark->is_display == 1) : ?>
												<td><?= $value_q->answer_remark; ?></td>
											<?php endif; ?>
										</tr>
									<?php
									endforeach;
									?>
								<?php
								endforeach;
								?>
								<?php
								foreach ($sub_audits as $key => $value) {
								?>
									<tr style="background: #10ABD7 !important;color:white">
										<?php if ($question->is_display == 1) : ?>
											<th class="borderremove"><?= $value->fvf_sub_form_name; ?></th>
										<?php endif; ?>
										<?php if ($info_1->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($info_2->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($info_3->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($answer->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($answer_number->is_display == 1) : ?>
											<th><?= $value->audited_by; ?></th>
										<?php endif; ?>
										<?php if ($answer_image->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($answer_attachment->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($remark->is_display == 1) : ?>
											<th><?= date("d/m/Y h:i A", strtotime($value->created_at)); ?></th>
										<?php endif; ?>
									</tr>

									<tr>
										<?php if ($question->is_display == 1) : ?>
											<th class="questiontd"><?= $question->columnName; ?></th>
										<?php endif; ?>
										<?php if ($info_1->is_display == 1) : ?>
											<th class="questiontd"></th>
										<?php endif; ?>
										<?php if ($info_2->is_display == 1) : ?>
											<th class="questiontd"></th>
										<?php endif; ?>
										<?php if ($info_3->is_display == 1) : ?>
											<th class="questiontd"></th>
										<?php endif; ?>
										<?php if ($answer->is_display == 1) : ?>
											<th class="questiontd"><?= $answer->columnName; ?></th>
										<?php endif; ?>
										<?php if ($answer_number->is_display == 1) : ?>
											<th class="questiontd"></th>
										<?php endif; ?>
										<?php if ($answer_image->is_display == 1) : ?>
											<th class="questiontd"><?= $answer_image->columnName; ?></th>
										<?php endif; ?>
										<?php if ($answer_attachment->is_display == 1) : ?>
											<th class="questiontd"></th>
										<?php endif; ?>
										<?php if ($remark->is_display == 1) : ?>
											<th class="questiontd"><?= $remark->columnName; ?></th>
										<?php endif; ?>
									</tr>

									<?php
									$sub_formdata = $this->FormViaFormReportModel->getSubFormDataReport(array("fvf_sub_audit_id" => $value->fvf_sub_audit_id));
									foreach ($sub_formdata as $keyQ => $value_q) {
									?>
										<tr>
											<?php if ($question->is_display == 1) : ?>
												<td><strong><?= $value_q->fvf_sub_field_name; ?></strong></td>
											<?php endif; ?>
											<?php if ($info_1->is_display == 1) : ?>
												<td></td>
											<?php endif; ?>
											<?php if ($info_2->is_display == 1) : ?>
												<td></td>
											<?php endif; ?>
											<?php if ($info_3->is_display == 1) : ?>
												<td></td>
											<?php endif; ?>
											<?php if ($answer->is_display == 1) : ?>
												<td><?= $value_q->answer; ?></td>
											<?php endif; ?>
											<?php if ($answer_number->is_display == 1) : ?>
												<td></td>
											<?php endif; ?>
											<?php if ($answer_image->is_display == 1) : ?>
												<td>
													<?php if ($value_q->answer_image) {
														$a_url = $this->ImageUpload->getAnswerImageUrl($value_q->answer_image, $value->created_at);
													?>

														<!-- render answer type img  (subhanshu) -->
														<img src="<?= $a_url; ?>" class="audit-img">
														<!-- #Maulik#20-03-2024  add class single-line-link -->
														<a href="<?= $a_url; ?>" target="_blank" rel="noopener noreferrer" class="single-line-link"><?= $a_url; ?></a>
														</strong>
													<?php } ?>
												</td>
											<?php endif; ?>
											<?php if ($answer_attachment->is_display == 1) : ?>
												<td></td>
											<?php endif; ?>
											<?php if ($remark->is_display == 1) : ?>
												<td><?= $value_q->answer_remark; ?></td>
											<?php endif; ?>
										</tr>
								<?php
									}
								}
								?>

								<?php // secondary form audit data view
								foreach ($secondary_audits as $key_a => $value_a) { ?>
									<tr style="background: #6290b7 !important;color:white">
										<?php if ($question->is_display == 1) : ?>
											<th class="borderremove"><?= $value_a->fvf_main_form_name; ?></th>
										<?php endif; ?>
										<?php if ($info_1->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($info_2->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($info_3->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($answer->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($answer_number->is_display == 1) : ?>
											<th>Audited By : <?= $value_a->audited_by; ?></th>
										<?php endif; ?>
										<?php if ($answer_image->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($answer_attachment->is_display == 1) : ?>
											<th class="borderremove"></th>
										<?php endif; ?>
										<?php if ($remark->is_display == 1) : ?>
											<th><?= date("d/m/Y h:i A", strtotime($value_a->created_at)); ?></th>
										<?php endif; ?>
									</tr>
									<?php
									$attach_urls = [];
									$secondary_sectiondata = $this->FormViaFormReportModel->getMainAuditSectionsNames($value_a->fvf_main_audit_id);
									foreach ($secondary_sectiondata as $key_s => $value_s) { ?>
										<tr>
											<?php if ($question->is_display == 1) : ?>
												<td class="borderremove"></td>
											<?php endif; ?>
											<?php if ($info_1->is_display == 1) : ?>
												<th class="borderremove"></th>
											<?php endif; ?>
											<?php if ($info_2->is_display == 1) : ?>
												<th class="borderremove"></th>
											<?php endif; ?>
											<?php if ($info_3->is_display == 1) : ?>
												<th class="borderremove"></th>
											<?php endif; ?>
											<?php if ($answer->is_display == 1) : ?>
												<td class="borderremove"><strong><?= $value_s->fvf_section_name; ?></strong></td>
											<?php endif; ?>
											<?php if ($answer_number->is_display == 1) : ?>
												<td class="borderremove"></td>
											<?php endif; ?>
											<?php if ($answer_image->is_display == 1) : ?>
												<td class="borderremove"></td>
											<?php endif; ?>
											<?php if ($answer_attachment->is_display == 1) : ?>
												<td class="borderremove"></td>
											<?php endif; ?>
											<?php if ($remark->is_display == 1) : ?>
												<td class="borderremove"></td>
											<?php endif; ?>
										</tr>
										<?php
										$array_sect = array("fvf_main_audit_id" => $value_a->fvf_main_audit_id, "fvf_section_id" => $value_s->fvf_section_id);
										$questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswers($array_sect);

										foreach ($questions_answer as $keyQ => $value_q) :
											$question_data = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $value_q->fvf_main_field_id), "fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3")[0] ?? "";
											//for image path #vipin@12Apr2023
											if ($value_q->fvf_main_field_type == 'Attachment' && $value_q->answer) {
												$attach_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/answertype_attachment/" . $value_q->answer;
												$value_q->answer = file_exists($attach_url) ?  site_url() . $attach_url : "";
											}
											if ($value_q->fvf_main_field_type == 'MultipleImage') {
												$images = $value_q->answer && is_string($value_q->answer) ? explode(',', $value_q->answer) : [];
												foreach ($images as $value_v) {
													$a_url = $this->ImageUpload->getAnswerImageUrl($value_v, $main_audit->created_at);
													if (!empty($a_url)) {
														$attach_urls[] = $a_url;
													}
												}
											}
											$answer_imgar = array();
											if ($value_q->answer_image) :
												$images_ans = $value_q->answer_image && is_string($value_q->answer_image) ? explode(',', $value_q->answer_image) : [];
												foreach ($images_ans as $valueans_img) {
													$a_url = $this->ImageUpload->getAnswerImageUrl($valueans_img, $main_audit->created_at);
													if (!empty($a_url)) {
														$answer_imgar[] = $a_url;
													}
												}
											endif;

											//@kiran@20082025 - Improvement - Show answer attachment in audit detail report
											$answer_attachmentar = array();
											if ($value_q->answer_attachment) :
												$images_ans_attch = $value_q->answer_attachment && is_string($value_q->answer_attachment) ? explode(',', $value_q->answer_attachment) : [];
												foreach ($images_ans_attch as $valueans_attch) {
													$a_url = $this->ImageUpload->getAnswerImageUrl($valueans_attch, $main_audit->created_at);
													if (!empty($a_url)) {
														$answer_attachmentar[] = $a_url;
													}
												}
											endif;
											//end@kiran
										?>
											<tr>
												<?php if ($question->is_display == 1) : ?>
													<td><strong><?= $value_q->fvf_main_field_name; ?></strong></td>
												<?php endif; ?>
												<?php if ($info_1->is_display == 1) : ?>
													<td><?= $question_data->fvf_main_field_info ?? ''; ?></td>
												<?php endif; ?>
												<?php if ($info_2->is_display == 1) : ?>
													<td><?= $question_data->fvf_main_field_info2 ?? ''; ?></td>
												<?php endif; ?>
												<?php if ($info_3->is_display == 1) : ?>
													<td><?= $question_data->fvf_main_field_info3 ?? ''; ?></td>
												<?php endif; ?>
												<?php if ($answer->is_display == 1) : ?>
													<td>
														<?php if (in_array($value_q->fvf_main_field_type, ['MultipleImage'])) :
															$value_q->answer = is_array($attach_urls) ? implode(',', $attach_urls) : '';
															// $attach_urls = [];
															$urls = $value_q->answer && is_string($value_q->answer) ? explode(',', $value_q->answer) : [];
															// @Maulik @23-05-2024 show all uploaded images in single td
															foreach ($urls as $imgurl) {
																echo "<div><img src='$imgurl' class='audit-img'><br>
																<a href='$imgurl' target='_blank' rel='noopener noreferrer' style='word-break: break-all;'>$imgurl</a></div>";
															}
															// foreach ($urls as $imgurl) :
															// 	echo "<td>
															// 			<img src='" . $imgurl . "' class='audit-img'><br/>
															// 			<a href='" . $imgurl . "' target='_blank' rel='noopener noreferrer'>" . $imgurl . "</a>
															// 		</td>";
															// endforeach;
														?>
														<?php else : ?>
															<?= $value_q->answer; ?>
														<?php endif; ?>
													</td>
												<?php endif; ?>
												<?php if ($answer_number->is_display == 1) : ?>
													<td><?= $value_q->answer_number_value; ?></td>
												<?php endif; ?>
												<?php if ($answer_image->is_display == 1) : ?>
													<td>
														<?php if (!empty($answer_imgar)) :
															foreach ($answer_imgar as $ansimg) :
														?>
																<!-- render answer type img  (subhanshu) -->
																<img src="<?= $ansimg; ?>" class='audit-img'>
																</strong>
																<!-- #Maulik#20-03-2024  add class single-line-link -->
																<a href="<?= $ansimg; ?>" target="_blank" rel="noopener noreferrer" class="single-line-link"><?= $ansimg; ?></a>
														<?php endforeach;
														endif; ?>
													</td>
												<?php endif; ?>
												<!-- //@kiran@20082025 - Improvement - Show answer attachment in audit detail report -->
												<?php if ($answer_attachment->is_display == 1) : ?>
													<td>
														<?php if (!empty($answer_attachmentar)) :
															foreach ($answer_attachmentar as $ansattch) :
														?>
																<a href="<?= $ansattch; ?>" target="_blank" rel="noopener noreferrer" class="single-line-link"><?= $ansattch; ?></a>
														<?php endforeach;
														endif; ?>
													</td>
												<?php endif; ?>
												<!-- end@kiran -->
												<?php if ($remark->is_display == 1) : ?>
													<td><?= $value_q->answer_remark; ?></td>
												<?php endif; ?>
											</tr>
										<?php
										endforeach;
										?>
								<?php }
								} ?>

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
	$('#sample_1').dataTable({
		order: [],
		dom: 'Bfrtip',
		buttons: [
			{
				extend: 'excel',
				text: 'Export to Excel'
			},
			{
				extend: 'pdf',
				text: 'Export to PDF',
				// orientation: 'landscape',
				customize: function(doc) {
					doc.defaultStyle.font = 'Devanagari'
					doc.pageSize = 'A4';
				}
			}
		],
		"paging": false,
		aoColumnDefs: [{
				bSortable: false,
				aTargets: [0]
			},
			{
				bSortable: false,
				aTargets: [1]
			},
			{
				bSortable: false,
				aTargets: [2]
			},
			{
				bSortable: false,
				aTargets: [3]
			}
		]
	});
</script>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder: "--- Select Value ---"
	});
</script>