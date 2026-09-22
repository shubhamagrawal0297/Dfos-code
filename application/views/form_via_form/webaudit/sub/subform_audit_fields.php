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
	.{
		width: 100%;
	}
</style>
<style type="text/css">
	.question-div {
	    width: 100%;
	    border: 1px solid lightgray;
	    padding: 15px;
	    border-radius: 6px;
	    margin-bottom: 10px;
	}
	.section-div{
		box-shadow: 1px 0px 2px 1px black;
    	padding-bottom: 20px;
    	margin-bottom: 10px;
	}
	.section-name{
		background: lightgrey;
	    margin-bottom: 10px;
	    padding: 5px;
	    padding-top: 8px;
	}
	.RadioDiv{
		width: 100%;
	}
	.RadioDiv > div > label{
		float: left;font-size: 15px;
	}
	.RadioDiv > div > input{
		height: 20px;width: 20px;margin-left: 4px;
	}
	.icon-flag{
		background: lightgrey;
	    padding: 0 10px;
	    border: 1px solid lightgrey;
	    font-size: 14px;
	    border-radius: 5px;
	    cursor: pointer;
	    margin-left: 5px;
	    line-height: 30px;
	    padding-top: 5px;
	}
	.question-flags-icons{
		margin-top: 10px;
    	margin-left: 10px;
    	display: inline-flex;
    	width: 100%;
	}
	.active-icon{
		background: #f00a1d;
		border: 1px solid #f00a1d;
		color:#fff;	
	}
	.range_sliderdiv {
	    min-height: 20px;
	    padding: 19px;
	    margin-bottom: 20px;
	    background-color: #f5f5f5;
	    border: 1px solid #e3e3e3;
	    border-radius: 4px;
	    -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
	    box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
	}
	.slider.slider-horizontal{
		width: 100%;
	}
	.tooltip{
		opacity: 1;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;"><?=$other_data->fvf_sub_form_name;?></strong>
			</div>
			<div class="m-portlet m-portlet--tab">

				<form class="m-form m-form--fit m-form--label-align-right" method="post" id="fvfAuditForm" action="<?=site_url();?>admin/web/formviaform/sub/audits/formaudit/store">
					<input type="hidden" id="csrf_token_id" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?=$this->security->get_csrf_hash();?>" />
					<input type="hidden" name="fvf_sub_form_id" value="<?=$other_data->fvf_sub_form_id;?>">
					<input type="hidden" name="fvf_main_form_id" value="<?=$other_data->fvf_main_form_id;?>">
					<input type="hidden" name="fvf_main_audit_id" value="<?=$other_data->fvf_main_audit_id;?>">
                    <input type="hidden" name="question_id" value="<?=$question_id; ?>">
					<div class="m-portlet__body">
						<div class="col-md-12" style="margin-top: 2%;">
							<?php
								foreach ($question_data as $key => $value) {
									$numberid = $key+1;
							?>
								<div class="<?=$columnstyle;?>">
									<div class="form-group m-form__group row">
										<div class="question-div" id="questionDivId<?=$value->fvf_sub_field_id;?>">

											<input type="hidden" name="fvf_sub_field_id[<?=$value->fvf_sub_field_id;?>][]" value="<?=$value->fvf_sub_field_id;?>">
											<input type="hidden" name="fvf_sub_field_name[<?=$value->fvf_sub_field_id;?>][]" value="<?=$value->fvf_sub_field_name;?>">
											<input type="hidden" name="fvf_sub_field_type[<?=$value->fvf_sub_field_id;?>][]" value="<?=$value->fvf_sub_field_type;?>">
                                            
											<div class="question-name">
												<label class="form-label" style="width: 100%;text-align: left;">
													<strong><?=$numberid;?>:&nbsp;<?=$value->fvf_sub_field_name;?></strong>
												</label>
												<?php if($value->fvf_sub_field_image):?>
												<div class="ques-img">
													<img src="<?=$value->fvf_sub_field_image;?>" class="mb-3" width="100" height="100">
												</div>
												<?php endif;?>
											</div>

											<div class="question-ans-options ml-3">

												<?php if($value->fvf_sub_field_type == "Textbox") { ?>
													<input type="text" name="answer[<?=$value->fvf_sub_field_id;?>][]" value="" class="form-control" required>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "QrBarCode") { ?>
													<input type="text" name="answer[<?=$value->fvf_sub_field_id;?>][]" value="" class="form-control" required>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Number") { ?>
													<input type="number" name="answer[<?=$value->fvf_sub_field_id;?>][]" value="" class="form-control" required>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Date") { ?>
													<input type="date" name="answer[<?=$value->fvf_sub_field_id;?>][]" value="" class="form-control" required>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "DateTime") { ?>
													<input type="text" name="answer[<?=$value->fvf_sub_field_id;?>][]" value="" class="form-control m_datetimepicker_datetime" required>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Dropdown") { ?>
													<select class="form-control  DynamicSelect" id="dropdownAnswertype<?=$value->fvf_sub_field_id;?>" name="answer[<?=$value->fvf_sub_field_id;?>][]" onchange="return drpdownOptionSelected(this,'<?=$value->fvf_sub_field_id;?>')" required>
														<option value="">--- Select Form ---</option>
														<?php
															foreach ($value->field_options as $key_op => $value_op) {
														?>
															<option value="<?=$value_op->fvf_sub_field_option_name;?>" idname="<?=$value_op->fvf_sub_field_option_id;?>"><?=$value_op->fvf_sub_field_option_name;?></option>
														<?php
															}
														?>
													</select>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Resource") { ?>
													<select class="form-control  DynamicSelect" name="answer[<?=$value->fvf_sub_field_id;?>][]" required>
														<option value="">--- Select Resource ---</option>
														<?php
															foreach ($value->field_options as $key_op => $value_op) {
														?>
															<option value="<?=$value_op->fvf_sub_field_option_name;?>"><?=$value_op->fvf_sub_field_option_name;?></option>
														<?php
															}
														?>
													</select>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "User") { ?>
													<select class="form-control  DynamicSelect" name="answer[<?=$value->fvf_sub_field_id;?>][]" required>
														<option value="">--- Select Resource ---</option>
														<?php
															foreach ($value->field_options as $key_op => $value_op) {
														?>
															<option value="<?=$value_op->fvf_sub_field_option_name;?>"><?=$value_op->fvf_sub_field_option_name;?></option>
														<?php
															}
														?>
													</select>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Material") { ?>
													<select class="form-control  DynamicSelect" name="answer[<?=$value->fvf_sub_field_id;?>][]" id="materialAnswerTypeSub<?=$value->fvf_sub_field_id;?>" onchange="materialSelected(this,'Sub','<?=$value->fvf_sub_field_id;?>')" required>
														<option value="">--- Select Resource ---</option>
														<?php
															foreach ($value->field_options as $key_op => $value_op) {
														?>
															<option value="<?=$value_op->fvf_sub_field_option_name;?>" data-id="<?=$value_op->fvf_sub_field_option_id;?>"><?=$value_op->fvf_sub_field_option_name;?></option>
														<?php
															}
														?>
													</select>
													<?php if($value->is_value) : ?>
														<div class="materialqtydiv mt-3" id="materialqtyDivSub<?=$value->fvf_sub_field_id;?>" style="display: none;">
															<button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'Sub','<?=$value->fvf_sub_field_id;?>')">Fetch Quantity</button>
															<p class="material-qtylabel" id="materialQtyLabelSub<?=$value->fvf_sub_field_id;?>"></p>
														</div>
														<div class="mt-2">
															<input type="text" name="is_value[<?=$value->fvf_sub_field_id;?>][]" placeholder="Material Value" value="" class="form-control" required>
														</div>
													<?php endif; ?>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Api") { ?>
													<select class="form-control  DynamicSelect" name="answer[<?=$value->fvf_sub_field_id;?>][]" required>
														<option value="">--- Select Value ---</option>
														<?php
															foreach ($value->field_options as $key_op => $value_op) {
														?>
															<option value="<?=$value_op->fvf_sub_field_option_name;?>"><?=$value_op->fvf_sub_field_option_name;?></option>
														<?php
															}
														?>
													</select>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Radio") { ?>
													<?php
														foreach ($value->field_options as $key_op => $value_op) {
													?>
														<div class="RadioDiv row">
															<div class="col-1">
																<input type="radio" name="answer[<?=$value->fvf_sub_field_id;?>][]" value="<?=$value_op->fvf_sub_field_option_name;?>" required>
															</div>
															<div class="col-10">
																<label class="" style=""><?=$value_op->fvf_sub_field_option_name;?></label>
															</div>
														</div>
													<?php
														}
													?>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Checkbox") { ?>
													<input type="hidden" name="answer[<?=$value->fvf_sub_field_id;?>][]" class="checkboxquestionvalue<?=$value->fvf_sub_field_id;?>" value="">
													<?php
														foreach ($value->field_options as $key_op => $value_op) {
													?>
														<div class="" style="display: block;width: 100%;">
															<input type="checkbox"  value="<?=$value_op->fvf_sub_field_option_name;?>" style="width: 20px; height: 20px;" class="checkboxquestion<?=$value->fvf_sub_field_id;?>" onclick="checkboxchecked(this,<?=$value->fvf_sub_field_id;?>)">&nbsp;&nbsp;&nbsp;<strong ><font><?=$value_op->fvf_sub_field_option_name;?></font></strong>
														</div>
													<?php
														}
													?>
												<?php } ?>

												<?php
													if($value->fvf_sub_field_type =='Scoring') {
												?>
												<div class="mt-3">
													<div class="border-top-0">
														<div class="range_sliderdiv">
															<input class="ex5" type="text" name="answer[<?=$value->fvf_sub_field_id;?>][]" data-slider-min="<?=$value->scoring_min_range;?>" data-slider-max="<?=$value->scoring_max_range;?>" data-slider-step="<?=$value->scoring_step_range;?>" data-slider-value="0"/>
														</div>
													</div>
												</div>
												<?php } ?>

												<?php if($value->fvf_sub_field_type == "Attachment") { ?>
												<div class="mt-3 ml-3">
													<input type="hidden" name="answer[<?=$value->fvf_sub_field_id;?>]" value="" id="audit_temp_file_id<?=$value->fvf_sub_field_id;?>">
													<input type="file" name="answer_attachment[<?=$value->fvf_sub_field_id;?>]" id="answer_attachment_file<?=$value->fvf_sub_field_id;?>" class="form-control" onchange="readFileUploadQues(this,'<?=$value->fvf_sub_field_id;?>');">
												</div>
												<?php } ?>



												<?php if($value->fvf_sub_field_type == "Linked") { ?>
															<select class="form-control select2removed" name="answer[<?=$value->fvf_sub_field_id;?>][0]" required>
																<option value="">--- Select Value ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>"><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
														<?php } ?>

											</div>

											<?php if($value->show_external_view_flag) { ?>
											<div class="answer-extra-options">
							                    <input id="is_nc_marked_id<?=$value->fvf_sub_field_id;?>" name="is_nc_marked[<?=$value->fvf_sub_field_id;?>][]" type="hidden" value="0">
							                    <input id="is_rnc_id<?=$value->fvf_sub_field_id;?>" name="is_rnc[<?=$value->fvf_sub_field_id;?>][]" type="hidden" value="0">
							                    <input id="is_improvement_id<?=$value->fvf_sub_field_id;?>" name="is_improvement[<?=$value->fvf_sub_field_id;?>][]" type="hidden" value="0">
							                    <input id="workflow_userids<?=$value->fvf_sub_field_id;?>" name="workflow_userids[<?=$value->fvf_sub_field_id;?>][]" type="hidden" value="<?=$value->workflow_userids;?>">
							                    <input id="workflow_type<?=$value->fvf_sub_field_id;?>" name="workflow_type[<?=$value->fvf_sub_field_id;?>][]" type="hidden" value="<?=$value->workflow_type;?>">
							                    <input id="workflow_target_date<?=$value->fvf_sub_field_id;?>" name="workflow_target_date[<?=$value->fvf_sub_field_id;?>][]" type="hidden" value="<?=$value->task_target_date_workflow;?>">

							                    <div class="question-flags-icons">
							                    	<?php if($value->is_answer_remark): ?>
														<i class="fa fa-pencil icon-flag AnswerRemarkAdd<?=$value->fvf_sub_field_id;?>" onclick="return answerRemarkClicked(this,'<?=$value->fvf_sub_field_id;?>')"></i>
													<?php endif;?>
													<?php if($value->is_nc_flag): ?>
														<span class="icon-flag NCMarked<?=$value->fvf_sub_field_id;?>" onclick="return markAsNCchecked(this,'<?=$value->fvf_sub_field_id;?>')"><?=$value->fvf_sub_field_nc_name;?></span>
													<?php endif;?>
													<?php if($value->is_improvement): ?>
														<span class="icon-flag IMarked<?=$value->fvf_sub_field_id;?>" onclick="return markedAsImprovement(this,'<?=$value->fvf_sub_field_id;?>')">I</span>
													<?php endif; ?>
													<?php if($value->is_rnc): ?>
														<span class="icon-flag RNCMarked<?=$value->fvf_sub_field_id;?>" onclick="return isRNCMarked(this,'<?=$value->fvf_sub_field_id;?>')">RNC</span>
													<?php endif; ?>
												</div>
												<div id="AnswerRemarkDiv<?=$value->fvf_sub_field_id;?>" class="mt-3 ml-3" style="display: none;">
													<label class="form-label">Remark</label>
													<textarea name="answer_remark[<?=$value->fvf_sub_field_id;?>][]" class="form-control"></textarea>
												</div>
												<div id="NCmarkedDiv<?=$value->fvf_sub_field_id;?>" class="mt-3 ml-3" style="display: none;">
													<!-- Workflow Data -->
													<div id="task_res_divworkflow<?=$value->fvf_sub_field_id;?>" class="mb-2" style="display: none;">
														<strong>Responsibility Name</strong> : <span class="responsibilityname_span"><?=$value->task_responsibility_name_workflow;?></span>
													</div>
													<div id="target_date_divworkflow<?=$value->fvf_sub_field_id;?>" class="mb-2" style="display: none;">
														<strong>Target Date</strong> : <span class="targetdate_span"><?=$value->task_target_date_workflow;?></span>
													</div>
													<div id="task_responsiblitylist_divworkflow<?=$value->fvf_sub_field_id;?>" class="mb-2" style="display: none;">
														<label class="form-label">Task Responsibility</label>
														<select name="task_responsibility_id[<?=$value->fvf_sub_field_id;?>][]" class="form-control" id="task_responsibility_id<?=$value->fvf_sub_field_id;?>" style="width: 100%;">
															<option value=""></option>
															<?php
																foreach ($value->workflow_users as $keyRes => $value_res) {
															?>
															<option value="<?=$value_res->user_id;?>"><?=$value_res->name;?></option>
															<?php
																}
															?>
														</select>
													</div>
													<!-- Workflow end -->
													<div class="targetdate-div mb-3" id="target_date_div<?=$value->fvf_sub_field_id;?>" style="display: none;">
														<label class="form-label">Target Date</label>
														<input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[<?=$value->fvf_sub_field_id;?>][]">
													</div>
													<div class="taskreponsibility-div mb-3" id="task_res_div<?=$value->fvf_sub_field_id;?>" style="display: none;">
														<label class="form-label">Task Responsibility</label>
														<select name="task_responsibility_id[<?=$value->fvf_sub_field_id;?>][]" class="form-control DynamicSelect" id="task_responsibility_id<?=$value->fvf_sub_field_id;?>" style="width: 100%;">
															<option value=""></option>
															<?php
																foreach ($responsibility_list as $keyRes => $value_res) {
															?>
															<option value="<?=$value_res->user_id;?>"><?=$value_res->name;?></option>
															<?php
																}
															?>
														</select>
													</div>
													<div class="nc-remark-div">
														<label class="form-label">Suggested Counter Measure</label>
														<textarea name="nc_remark[<?=$value->fvf_sub_field_id;?>][]" class="form-control"></textarea>
													</div>
												</div>
											</div>
											<?php } ?>
											<?php if($value->image_attachment): ?>
												<div class="mt-3 ml-3">
													<label class="form-label">Answer Image</label>
													<input type="hidden" name="audit_temp_image[<?=$value->fvf_sub_field_id;?>][]" value="" class="audit_temp_image_id<?=$value->fvf_sub_field_id;?>">
													<input type="file" name="answer_image[<?=$value->fvf_sub_field_id;?>][]" id="answer_file<?=$value->fvf_sub_field_id;?>" class="form-control" onchange="readImageUploadQues(this,'<?=$value->fvf_sub_field_id;?>');" <?=$value->image_attachment_mandatory ? "required" : "";?>>
													<img id="imagepreview<?=$value->fvf_sub_field_id;?>" src="" alt="" />
												</div>
											<?php endif; ?>
											
											<!-- End Extra icons  -->
											<!-- Hide Question Functionlity -->
											<?php
												if($value->fvf_sub_field_type == "Dropdown"):
												foreach ($value->field_options as $key_op => $value_op) :
												if($value_op->option_questions):
											?>
												<div class="hide-questions-div<?=$value->fvf_sub_field_id;?> mt-3 ml-3" id="hidequestiondiv<?=$value_op->fvf_sub_field_option_id;?>" style="display: none;">
													<hr>
													<?php foreach ($value_op->option_questions as $key_oqqn => $value_opqn_qn) : $numberidqop = $key_oqqn+1; ?>
														<div class="question-div">

															<input type="hidden" name="opt_question_id[<?=$value->fvf_sub_field_id;?>][][]" value="<?=$value_opqn_qn->opt_question_id;?>">
															<input type="hidden" name="opt_question_name[<?=$value->fvf_sub_field_id;?>][][]" value="<?=$value_opqn_qn->opt_question_name;?>">
															<input type="hidden" name="answer_type[<?=$value->fvf_sub_field_id;?>][][]" value="<?=$value_opqn_qn->answer_type;?>">

															<div class="question-name">
																<label class="form-label" style="width: 100%;text-align: left;">
																	<strong><?=$numberidqop;?>:&nbsp;<?=$value_opqn_qn->opt_question_name;?></strong>
																</label>
															</div>
															<div class="question-ans-options ml-3">

																<?php if($value_opqn_qn->answer_type == "Textbox") { ?>
																	<input type="text" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" value="" class="form-control" required>
																<?php } ?>

																<?php if($value_opqn_qn->answer_type == "Number") { ?>
																	<input type="number" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" value="" class="form-control" required>
																<?php } ?>

																<?php if($value_opqn_qn->answer_type == "Date") { ?>
																	<input type="date" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" value="" class="form-control" required>
																<?php } ?>

																<?php if($value_opqn_qn->answer_type == "DateTime") { ?>
																	<input type="text" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" value="" class="form-control m_datetimepicker_datetime" required>
																<?php } ?>
																<?php if($value_opqn_qn->answer_type == "Dropdown") { ?>
																	<select class="form-control  DynamicSelect" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" style="width: 100%;" required>
																		<option value="">--- Select Form ---</option>
																		<?php
																			foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																		?>
																			<option value="<?=$value_oqqnop->ans_opt_question_name;?>"><?=$value_oqqnop->ans_opt_question_name;?></option>
																		<?php
																			}
																		?>
																	</select>
																<?php } ?>
																<?php if($value_opqn_qn->answer_type == "Radio") { ?>
																	<?php
																		foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																	?>
																		<div class="RadioDiv row">
																			<div class="col-1">
																				<input type="radio" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" value="<?=$value_oqqnop->ans_opt_question_name;?>" required>
																			</div>
																			<div class="col-10">
																				<label class="" style=""><?=$value_oqqnop->ans_opt_question_name;?></label>
																			</div>
																		</div>
																	<?php
																		}
																	?>
																<?php } ?>

																<?php if($value_opqn_qn->answer_type == "Checkbox") { ?>
																	<input type="hidden" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" class="checkboxquestionvalueopqn<?=$value_opqn_qn->opt_question_id;?>" value="">
																	<?php
																		foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																	?>
																		<div class="" style="display: block;width: 100%;">
																			<input type="checkbox"  value="<?=$value_oqqnop->ans_opt_question_name;?>" style="width: 20px; height: 20px;" class="checkboxquestionopquestion<?=$value_opqn_qn->opt_question_id;?>" onclick="checkboxcheckedoptionquestion(<?=$value_opqn_qn->opt_question_id;?>)">&nbsp;&nbsp;&nbsp;<strong ><font><?=$value_oqqnop->ans_opt_question_name;?></font></strong>
																		</div>
																	<?php
																		}
																	?>
																<?php } ?>

																<?php
																	if($value_opqn_qn->answer_type =='Scoring') {
																?>
																<div class="mt-3">
																	<div class="border-top-0">
																		<div class="range_sliderdiv">
																			<input class="ex5" type="text" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" data-slider-min="<?=$value_opqn_qn->scoring_min_range;?>" data-slider-max="<?=$value_opqn_qn->scoring_max_range;?>" data-slider-step="<?=$value_opqn_qn->scoring_step_range;?>" data-slider-value="0"/>
																		</div>
																	</div>
																</div>
																<?php } ?>

																<?php if($value_opqn_qn->answer_type == "Material") { ?>
																	<select class="form-control  DynamicSelect" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" id="materialAnswerTypeSubHide<?=$value_opqn_qn->opt_question_id;?>" onchange="materialSelected(this,'SubHide','<?=$value_opqn_qn->opt_question_id;?>')" style="width: 100%;" required>
																		<option value="">--- Select Form ---</option>
																		<?php
																			foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																		?>
																			<option value="<?=$value_oqqnop->ans_opt_question_name;?>" data-id="<?=$value_oqqnop->ans_opt_question_id;?>"><?=$value_oqqnop->ans_opt_question_name;?></option>
																		<?php
																			}
																		?>
																	</select>
																	<?php if($value_opqn_qn->is_value) : ?>
																		<div class="materialqtydiv mt-3" id="materialqtyDivSubHide<?=$value_opqn_qn->opt_question_id;?>" style="display: none;">
																			<button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'SubHide','<?=$value_opqn_qn->opt_question_id;?>')">Fetch Quantity</button>
																			<p class="material-qtylabel" id="materialQtyLabelSubHide<?=$value_opqn_qn->opt_question_id;?>"></p>
																		</div>
																		<div class="mt-2">
																			<input type="text" name="is_value_hideq[<?=$value->fvf_sub_field_id;?>][][]" placeholder="Material Value" value="" class="form-control" required>
																		</div>
																	<?php endif; ?>
																<?php } ?>

																<?php if($value_opqn_qn->answer_type == "Subresource") { ?>
																	<select class="form-control  DynamicSelect" name="option_question_answer[<?=$value->fvf_sub_field_id;?>][][]" style="width: 100%;" required>
																		<option value="">--- Select Form ---</option>
																		<?php
																			foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																		?>
																			<option value="<?=$value_oqqnop->ans_opt_question_name;?>"><?=$value_oqqnop->ans_opt_question_name;?></option>
																		<?php
																			}
																		?>
																	</select>
																<?php } ?>
																
															</div>
														</div>
													<?php endforeach; ?>
												</div>
											<?php
												endif;
												endforeach;
												endif;
											?>
											<!-- Hide question end -->
										</div>
										<div id="cloneAppendDiv<?=$value->fvf_sub_field_id;?>" style="width: 100%;"></div>
										<!-- Repeat Question -->
										<?php if($value->is_repeat_question):?>
											<div class="row col-md-12 mb-4">
												<button type="button" class="btn default" onclick="return repeatQuestion(this,<?=$value->fvf_sub_field_id;?>)"><i class="fa fa-plus mr-2"></i>Repeat Question</button>
											</div>
									   	<?php endif; ?>
										<!-- End -->
									</div>
								</div>
							<?php
								}
							?>
						</div>

						<div class="m-portlet__foot m-portlet__foot--fit" style="margin-top: 2%;">
							<div class="m-form__actions">
								<div class="col-10">
									<button type="Submit" class="btn m-btn--pill btn-primary btn-lg m-btn m-btn--custom">
										Submit
									</button>
									<a href="<?=site_url();?>admin/web/formviaform/main/auditedform/detail/<?=$other_data->fvf_main_audit_id;?>" class="btn m-btn--pill btn-secondary btn-lg m-btn m-btn--custom m-btn--label-accent">
										Cancel
									</a>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>

<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/externaljscss/jquery/bootstrap-slider.css">
<script type="text/javascript" src="<?=site_url();?>assets/externaljscss/jquery/bootstrap-slider.js"></script>

<script type="text/javascript">
	/*$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
    });*/
    $(document).on('focus', '.m_datepicker_date_targetdate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
    $(".ex5").slider({
		tooltip: 'always'
	});
	$(document).on('focus', '.m_datetimepicker_datetime',function(){
        $(this).datetimepicker({
            todayHighlight:true,
            autoclose:true
        })
    });
</script>

<script type="text/javascript">
	function checkboxchecked(thisa,id) {
		/*var id1 = ".checkboxquestion"+id;
		var data = $(id1+':checked').map(function() {
			return this.value;
		}).get().join(',')
		$(".checkboxquestionvalue"+id).val("");
		$(".checkboxquestionvalue"+id).val(data);*/
		var id1 = ".checkboxquestion"+id;
		var data = $(thisa).parents('.question-ans-options').find(id1+':checked').map(function() {
			return this.value;
		}).get().join(',');
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalue"+id).val("");
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalue"+id).val(data);
	}
</script>
<script type="text/javascript">
    function readImageUploadQues(input,id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $(input).closest('div').find('#imagepreview'+id).attr('src', e.target.result)
                    .width(100)
                    .height(100);
            };
            reader.readAsDataURL(input.files[0]);
            uploadAnswerImage(input,input.files[0],id);
        }
    }
    
    function uploadAnswerImage(thisa,file,id)
    {
        var data = new FormData();
	    data.append('answer_image', $(thisa).closest('div').find("#answer_file"+id).get(0).files[0]);
	    data.append('csrf_token', $("#csrf_token_id").val());
    	$.ajax({
		    url: site_url+"admin/web/formviaform/tempimage/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		      var data = JSON.parse(res);
		      $("#csrf_token_id").val(data.csrf_token);
		      $(thisa).closest('div').find(".audit_temp_image_id"+id).val(data.audit_temp_image);
		    }
		});
    }

    function readFileUploadQues(input,id) {
        if (input.files && input.files[0]) {
            uploadAnswerAttachment(input,input.files[0],id);
        }
    }
    function uploadAnswerAttachment(thisa,file,id){
        var data = new FormData();
	    data.append('answer_attachment', $(thisa).closest('div').find("#answer_attachment_file"+id).get(0).files[0]);
	    data.append('csrf_token', $("#csrf_token_id").val());
    	$.ajax({
		    url: site_url+"admin/web/formviaform/tempfile/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		      var data = JSON.parse(res);
		      $("#csrf_token_id").val(data.csrf_token);
		      $(thisa).closest('div').find("#audit_temp_file_id"+id).val(data.audit_temp_file);
		    }
		});
    }
    
</script>

<script type="text/javascript">
	function markAsNCchecked(thiselement,question_id){
		var nc_value = $(thiselement).parent().parent().find('#is_nc_marked_id'+question_id).val();
		if(nc_value !=0){
			$(thiselement).parent().parent().find("#NCmarkedDiv"+question_id).hide();
			$(thiselement).parent().parent().find('#is_nc_marked_id'+question_id).val(0);
			$(thiselement).parent().parent().find(".NCMarked"+question_id).removeClass("active-icon");
			return;
		}
		
		$(thiselement).parent().parent().find('#is_nc_marked_id'+question_id).val(1);
		$(thiselement).parent().parent().find(".NCMarked"+question_id).addClass("active-icon");

		$(thiselement).parent().parent().find("#NCmarkedDiv"+question_id).show();
		$(thiselement).parent().parent().find("#target_date_div"+question_id).show();
		$(thiselement).parent().parent().find("#task_res_div"+question_id).show();
		return;
	}

	function answerRemarkClicked(thiselement,question_id){
		$(thiselement).parent().parent().find("#AnswerRemarkDiv"+question_id).toggle();
		$(thiselement).parent().parent().find(".AnswerRemarkAdd"+question_id).toggleClass("active-icon");
	}
	function isRNCMarked(thiselement,question_id){
		var rnc_value = $(thiselement).parent().parent().find('#is_rnc_id'+question_id).val();
		if(rnc_value !=0){
			$(thiselement).parent().parent().find('#is_rnc_id'+question_id).val(0);
			$(thiselement).parent().parent().find(".RNCMarked"+question_id).removeClass("active-icon");
		}else{
			$(thiselement).parent().parent().find('#is_rnc_id'+question_id).val(1);
			$(thiselement).parent().parent().find(".RNCMarked"+question_id).addClass("active-icon");
		}
	}
	function markedAsImprovement(thiselement,question_id){
		var imp_value = $(thiselement).parent().parent().find('#is_improvement_id'+question_id).val();
		if(imp_value !=0){
			$(thiselement).parent().parent().find('#is_improvement_id'+question_id).val(0);
			$(thiselement).parent().parent().find(".IMarked"+question_id).removeClass("active-icon");
		}else{
			$(thiselement).parent().parent().find('#is_improvement_id'+question_id).val(1);
			$(thiselement).parent().parent().find(".IMarked"+question_id).addClass("active-icon");
		}
	}
	/*function imageIconClicked(thiselement,question_id){
		$("#imageAttacheDiv"+question_id).toggle();
		$(".ImageAddShow"+question_id).toggleClass("active-icon");
	}*/
</script>
<script type="text/javascript">
	function drpdownOptionSelected(thiselement,question_id){
		/* Hide question*/
		var selected_option_id = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr("idname");
		if(selected_option_id){
			$(thiselement).parent().parent().find(".hide-questions-div"+question_id).hide();
			$(thiselement).parent().parent().find('.hide-questions-div'+question_id+' *').prop('disabled', true);
			$(thiselement).parent().parent().find("#hidequestiondiv"+selected_option_id).show();
			$(thiselement).parent().parent().find('#hidequestiondiv'+selected_option_id+' *').prop('disabled', false);
		}
		/* end hide question*/
	}
</script>

<!-- Material qty api -->
<script type="text/javascript">
	function materialSelected(thisa,type,id){
		$(thisa).parent().find("#materialqtyDiv"+type+id).show();
		$(thisa).parent().find("#materialQtyLabel"+type+id).text("");
	}
	function fetchMaterialQty(thisa,type,id){
		var material_id = $(thisa).parent().parent().find("#materialAnswerType"+type+id).find(":selected").attr("data-id");
		if(material_id){
			$.ajax({
			    url: site_url+"admin/web/formviaform/findmaterialqty",
			    type: "GET",
			    data: {material_id:material_id},
			    success: function (res) {
			      	$(thisa).parent().find("#materialQtyLabel"+type+id).text(res);
			    }
			});
		}
	}
</script>
<!-- End -->
<script type="text/javascript">
	var cloneId = 1;
	function repeatQuestion(thisa,question_id){
		var clone = $("#questionDivId"+question_id).clone();
		clone.find("input:text").val("");
		clone.find("input:file").val("");
		clone.find("input:checkbox").prop("checked","");
		clone.find("input:radio").prop("checked","");
		clone.find("#imagepreview"+question_id).removeAttr("src");
		clone.find(".audit_temp_image_id"+question_id).val("");
		
		var name = clone.find('input[type=radio]').attr("name");
	 	if(name){
		 	var name_f = "answer["+question_id+"]["+cloneId+"]";
		 	clone.find('input[type=radio]').attr('name',name_f);
	 	}
	 	cloneId++;

	 	clone.find("#is_nc_marked_id"+question_id).val(0);
	 	clone.find("#NCMarked"+question_id).removeClass("active-icon");
	 	clone.find("#NCmarkedDiv"+question_id).css('display','none');

		clone.appendTo('#cloneAppendDiv'+question_id);
	}
</script>