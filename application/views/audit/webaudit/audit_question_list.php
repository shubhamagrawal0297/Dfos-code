<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$is_signature = $this->input->get("is_signature");

?>
<?php $this->load->view("layout/header");?>

<link rel="stylesheet" type="text/css" href="https://seiyria.com/bootstrap-slider/css/bootstrap-slider.css">

<style type="text/css">

	.container_radio_btn {
	  display: block;
	  position: relative;
	  padding-left: 35px;
	  margin-bottom: 12px;
	  cursor: pointer;
	  font-size: 13px;
	  -webkit-user-select: none;
	  -moz-user-select: none;
	  -ms-user-select: none;
	  user-select: none;
	}

	/* Hide the browser's default radio button */
	.container_radio_btn input {
	  position: absolute;
	  opacity: 0;
	  cursor: pointer;
	}

	/* Create a custom radio button */
	.checkmark_radio_button {
	  position: absolute;
	  top: 0;
	  left: 0;
	  height: 18px;
	  width: 18px;
	  background-color: #eee;
	  border-radius: 50%;
	}

	/* On mouse-over, add a grey background color */
	.container_radio_btn:hover input ~ .checkmark_radio_button {
	  background-color: #ccc;
	}

	/* When the radio button is checked, add a blue background */
	.container_radio_btn input:checked ~ .checkmark_radio_button {
	  background-color: #2196F3;
	}

	/* Create the indicator (the dot/circle - hidden when not checked) */
	.checkmark_radio_button:after {
	  content: "";
	  position: absolute;
	  display: none;
	}

	/* Show the indicator (dot/circle) when checked */
	.container_radio_btn input:checked ~ .checkmark_radio_button:after {
	  display: block;
	}

	/* Style the indicator (dot/circle) */
	.container_radio_btn .checkmark_radio_button:after {
	 	top: 6px;
		left: 6px;
		width: 6px;
		height: 6px;
		border-radius: 50%;
		background: white;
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
	.taskReponsibilityId > .select2-container{min-width: 100%;}
	.select2-container{min-width: 100%;}

	.m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 250px;
        border: 1px solid #CCCCCC;
    }
	
</style>
<style type="text/css">
	.option_questions_div{
		border: 1px solid lightgrey;
	    padding: 15px;
	    margin-top: 10px;
	    border-radius: 4px;
	}
</style>
<div class="m-content">
	
	<div class="auditError"></div>
	
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--mobile" style="padding:15px;">
				<div class="m-content">
					<?php $this->load->view("layout/flash_messages"); ?>
					<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/audit/insert" id="auditInsert" enctype="multipart/form-data" novalidate>
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">
						<input type="hidden" name="department_id" value="<?=$department_id;?>">
						<input type="hidden" name="location_id" value="<?=$location_id;?>">
						<input type="hidden" name="schedule_id" value="<?=$schedule_id;?>">
						<input type="hidden" name="schedule_date" value="<?=$schedule_date;?>">
						<input type="hidden" name="total_score" id="scoringtotal" value="">

						
						<input type="hidden" name="is_section_wise_audit" id="is_section_wise_audit" value="<?=isset($is_section_wise_audit) ? $is_section_wise_audit : 0;?>">

						<input type="hidden" name="audit_start_time" value="<?=time();?>">

					<?php
						if(count($question_list) >0){
					?>
					<div class="row">
						<?php
							foreach ($question_list as $key => $value) {
						?>
						<div class="col-md-12">
							<div class="m-portlet m-portlet--full-height">
								<div class="">
									<div class="m-accordion m-accordion--default" id="m_accordion_<?=$key+1;?>" role="tablist">
										<div class="m-accordion__item">
											<!-- section name header -->
											<div class="m-accordion__item-head collapsed" role="tab"
												id="m_accordion_<?=$key+1;?>_item_<?=$key+1;?>_head" data-toggle="collapse" href="#m_accordion_<?=$key+1;?>_item_<?=$key+1;?>_body" aria-expanded="false">
												<span class="m-accordion__item-icon">
													<i class="fa  flaticon-alert-2"></i>
												</span>
												<span class="m-accordion__item-title">
													<?=$value->section_name;?>
												</span>
												<span class="m-accordion__item-mode">
													<i class="la la-plus"></i>
												</span>
												
											</div>
											<!-- end -->

											<!-- Question start -->

											<div class="m-accordion__item-body collapse" id="m_accordion_<?=$key+1;?>_item_<?=$key+1;?>_body"
												class="collapse" role="tabpanel" aria-labelledby="m_accordion_<?=$key+1;?>_item_<?=$key+1;?>_head" data-parent="#m_accordion_<?=$key+1;?>">

												<div class="m-section__content" style="overflow-x:auto;">
													<?php

														$section_name = $value->section_name;
														$section_id = $value->section_id;


														foreach ($value->question_list as $keyQ => $value_q) {
													?>
													<table class="table m-table m-table--head-bg-success" style="overflow-x:auto;">
														<tbody>
															<tr>
																<td scope="row" style="background: lightgrey;">

																	<input type="hidden" name="section_name[]" value="<?=$section_name;?>">
																	<input type="hidden" name="section_id[]" value="<?=$section_id;?>">
																	<input type="hidden" name="question_id[]" value="<?=$value_q->question_id;?>">
																	<input type="hidden" name="question_name[]" value="<?=$value_q->question_name;?>">
																	<input type="hidden" name="answer_type[<?=$value_q->question_id;?>]" value="<?=$value_q->answer_type;?>">
																	
																	<b>Question <?=$keyQ+1;?></b>: <?=$value_q->question_name;?>

																	<?php if($value_q->question_info) { ?>
																	<div style="float: right;">
																		<i class="fa fa-info-circle" style="font-size: 20px;cursor: pointer;
																		" title="<?=$value_q->question_info;?>"></i>
																	</div>
																	<?php } ?>

																	<?php if($value_q->question_image !=''){ ?>
																	<div>
																		<img src="<?=$value_q->question_image;?>" width="100">
																	</div>
																	<?php } ?>
																</td>
															</tr>
															<?php
																if($value_q->answer_type =='Textbox') {
															?>
															<tr>
																<td class="border-top-0">
																	<label>Answer<span id="alert">*</span></label>
																	<input type="text" class="form-control" name="answer[<?=$value_q->question_id;?>]" required>
																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='Textarea') {
															?>
															<tr>
																<td class="border-top-0">
																	<label>Answer</label>
																	<textarea placeholder="Enter Answer"  name="answer[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-12"></textarea>
																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='Number') {
															?>

															<tr>
																<td class="border-top-0">
																	<label>Answer<span id="alert">*</span></label>
																	<input type="number" class="form-control" name="answer[<?=$value_q->question_id;?>]" required>
																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='Radio') 
																{
															?>
																<tr>
																	<td>
																		<?php
																			foreach ($value_q->answer_option as $keyA => $value_a) {
																		?>
																		<label class="container_radio_btn"><?=$value_a->ans_option_name;?>
																		  <input type="radio" onclick="return CheckAnswervalue('<?=$value_q->question_id;?><?='$$'.$value_a->ans_option_note;?><?='$$'.$value_q->checksheet_workflow;?><?='$$'.$value_q->is_nc_form;?>')" name="answer[<?=$value_q->question_id;?>]"
																			value="<?=$value_a->ans_option_name;?>####<?=$value_a->ans_option_note;?>" required>
																		  <span class="checkmark_radio_button"></span>
																		</label>
																		<?php
																			}
																		?>

																	</td>
																</tr>
																
																<?php if($value_q->is_value == 1) 
																	{ 
																?>
																<tr>
																	<td class="border-top-0">
																		<label>Answer Value</label>
																		<input placeholder="Enter Value" type="text"
																		class="form-control col-lg-6" name="is_value_comment<?=$value_q->question_id;?>">
																	</td>
																</tr>
																<?php } ?>

																<?php if(isset($value_q->is_scoring_value) && $value_q->is_scoring_value == 1) 
																	{ 
																?>
																<tr>
																	<td class="border-top-0">
																		<label>Score Value</label>
																		<input placeholder="Enter Score Value" type="text"
																		class="form-control col-lg-12 scoringRadiovalue" name="is_scoring_value_comment<?=$value_q->question_id;?>">
																	</td>
																</tr>
																<?php } ?>

																<?php if($value_q->is_description == 1) 
																	{ 
																?>
																<tr>
																	<td class="border-top-0">
																		<label>Description</label>
																		<textarea placeholder="Enter Description" name="answer_description[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-6"></textarea>
																	</td>
																</tr>
																<?php } ?>

															<?php } ?>

															<?php
																if($value_q->answer_type =='Date') {
															?>
															<tr>
																<td class="border-top-0">
																	<label>Answer<span id="alert">*</span></label>
																	<input type="text" class="form-control m_datepicker_dateanswer" name="answer[<?=$value_q->question_id;?>]" required>
																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='Scoring') {
															?>
															<tr>
																<td class="border-top-0">
																	<div class="range_sliderdiv">
																		<input class="ex5" type="text" name="answer[<?=$value_q->question_id;?>]" data-slider-min="<?=$value_q->scoring_min_range;?>" data-slider-max="<?=$value_q->scoring_max_range;?>" data-slider-step="<?=$value_q->scoring_step_range;?>" data-slider-value="0"/>
																	</div>
																</td>
															</tr>
															<?php } ?>

															<!-- Answer type resource -->
															<?php
																if($value_q->answer_type =='Resource') {
															?>
															<tr>
																<td>
																	<select name="answer[<?=$value_q->question_id;?>]" class="form-control m-select2 DynamicSelect" required>
																		<option value="">------ Select Resouce ------</option>
																	<?php
																		if(!empty($value_q->answer_option))	{

																			foreach ($value_q->answer_option as $key => $value_op) {
																	?>
																		<option value="<?=$value_op->ans_option_name;?>" ans_opt_sect_id="<?=$value_op->ans_option_id;?>"><?=$value_op->ans_option_name;?></option>
																	<?php
																			}
																		}
																	?>
																	</select>
																</td>
															</tr>
															<?php } ?>
															<!-- end -->

															<?php
																if($value_q->answer_type =='Dropdown') {
															?>
															<tr>
																<td>
																	<select name="answer[<?=$value_q->question_id;?>]" onchange="return dropdownSelected(this,<?=$value_q->question_id;?>)" class="form-control m-select2 DynamicSelect" required>
																		<option value="">------ Select Answer ------</option>
																	<?php
																		if(!empty($value_q->answer_option))	{

																			foreach ($value_q->answer_option as $key => $value_op) {
																	?>
																		<option value="<?=$value_op->ans_option_name;?>" ans_opt_sect_id="<?=$value_op->ans_option_id;?>"><?=$value_op->ans_option_name;?></option>
																	<?php
																			}
																		}
																	?>
																	</select>

																	<!-- Option questions -->
																		<?php
																			foreach ($value_q->answer_option as $keyol => $value_ol) {
																				$opt_questions = $value_ol->option_questions;
																				if($opt_questions){
																		?>
																		<div class="option_questions_div option_questions_div_check<?=$value_q->question_id;?>" id="optionquestions<?=$value_ol->ans_option_id;?>" style="display: none;">
																		<?php
																			foreach ($opt_questions as $keyoq => $value_opq) {
																		?>
																			<input type="hidden" name="opt_question_id[<?=$value_q->question_id;?>][]" value="<?=$value_opq->opt_question_id;?>">
																			<input type="hidden" name="opt_question_name[<?=$value_q->question_id;?>][]" value="<?=$value_opq->opt_question_name;?>">
																			<input type="hidden" name="opt_answer_type[<?=$value_q->question_id;?>][]" value="<?=$value_opq->answer_type;?>">

																			<div id="op_question">
																				<div class="op_quest_name">
																					<strong><?=$keyoq+1;?>) <?=$value_opq->opt_question_name;?></strong>
																				</div>
																				<div class="op_quest_field mb-3">
																					<?php
																						if($value_opq->answer_type =='Textbox') {
																					?>
																					<div class="mt-2">
																						<div class="border-top-0">
																							<input type="text" class="form-control" name="opt_quest_answer[<?=$value_q->question_id;?>][]" required>
																						</div>
																					</div>
																					<?php } ?>

																					<?php
																						if($value_opq->answer_type =='Textarea') {
																					?>
																					<div class="mt-2">
																						<div class="border-top-0">
																							<textarea placeholder="Enter Answer"  name="opt_quest_answer[<?=$value_q->question_id;?>][]" type="text" class="form-control col-lg-12"></textarea>
																						</div>
																					</div>
																					<?php } ?>

																					<?php
																						if($value_opq->answer_type =='Number') {
																					?>

																					<div class="mt-2">
																						<div class="border-top-0">
																							<input type="number" class="form-control" name="opt_quest_answer[<?=$value_q->question_id;?>][]" required>
																						</div>
																					</div>
																					<?php } ?>

																					<?php
																						if($value_opq->answer_type =='Date') {
																					?>
																					<div class="mt-3">
																						<div class="border-top-0">
																							<input type="date" class="form-control" name="opt_quest_answer[<?=$value_q->question_id;?>][]" required>
																						</div>
																					</div>
																					<?php } ?>

																					<?php
																						if($value_opq->answer_type =='Radio') 
																						{
																					?>
																						<div class="mt-2">
																							<div>
																								<?php
																									foreach ($value_opq->option_question_options as $keyoqop => $value_oQp) {
																								?>
																								<label class="container_radio_btn"><?=$value_oQp->ans_opt_question_name;?>
																								  <input type="radio" name="opt_quest_answer[<?=$value_q->question_id;?>][]"
																									value="<?=$value_oQp->ans_opt_question_name;?>" required>
																								  <span class="checkmark_radio_button"></span>
																								</label>
																								<?php
																									}
																								?>
																							</div>
																						</div>
																					<?php
																						}
																					?>
																					<?php
																						if($value_opq->answer_type =='Dropdown') {
																					?>
																						<div class="mt-3">
																							<div>
																								<select name="opt_quest_answer[<?=$value_q->question_id;?>][]" class="form-control m-select2 DynamicSelect" required>
																									<option value="">------ Select Answer ------</option>
																								<?php
																									foreach ($value_opq->option_question_options as $key => $value_oQp) {
																								?>
																									<option value="<?=$value_oQp->ans_opt_question_name;?>"><?=$value_oQp->ans_opt_question_name;?></option>
																								<?php
																									}
																								?>
																								</select>
																							</div>
																						</div>
																					<?php
																						}
																					?>
																					<?php
																						if($value_opq->answer_type =='Scoring') {
																					?>
																					<div class="mt-3">
																						<div class="border-top-0">
																							<div class="range_sliderdiv">
																								<input class="ex5" type="text" name="opt_quest_answer[<?=$value_q->question_id;?>][]" data-slider-min="<?=$value_opq->scoring_min_range;?>" data-slider-max="<?=$value_opq->scoring_max_range;?>" data-slider-step="<?=$value_opq->scoring_step_range;?>" data-slider-value="0"/>
																							</div>
																						</div>
																					</div>
																					<?php } ?>
																					
																					<?php
																						if($value_opq->answer_type =='Checkbox') {
																					?>
																					<div class="mt-3">
																						<div>
																							
																							<input type="hidden" name="opt_quest_answer[<?=$value_q->question_id;?>][]" class="checkboxopquestionvalue<?=$value_q->question_id;?>" value="">

																							<?php
																								foreach ($value_opq->option_question_options as $key => $value_oQp) {
																							?>
																							<div style="display: block;width: 100%;">
																								<input type="checkbox" value="<?=$value_oQp->ans_opt_question_name;?>" class="checkboxopquestion<?=$value_q->question_id;?>" onclick="checkbox_opquest_checked(<?=$value_q->question_id;?>)" style="width: 20px; height: 20px;">&nbsp;&nbsp;&nbsp;<strong ><font><?=$value_oQp->ans_opt_question_name;?></font></strong>
																							</div>
																							<?php
																								}
																							?>
																						</div>
																					</div>
																					<?php } ?>
																				</div>
																			</div>
																		<?php
																			}
																		?>
																		</div>
																		<?php
																				}
																			}
																		?>
																	<!-- end -->

																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='Checkbox') {
															?>
															<tr>
																<td>
																	<?php
																		foreach ($value_q->answer_option as $key => $value_op) {
																	?>
																	<div style="display: block;width: 100%;">
																		<input type="checkbox" name="answer[<?=$value_q->question_id;?>][]" value="<?=$value_op->ans_option_name;?>" style="width: 20px; height: 20px;">&nbsp;&nbsp;&nbsp;<strong ><font><?=$value_op->ans_option_name;?></font></strong>
																	</div>
																	<?php
																		}
																	?>
																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='IOT') {
															?>
															<tr>
																<td>
																	<input type="text" class="form-control" name="answer[<?=$value_q->question_id;?>]" value="" required>
																</td>
															</tr>
															<tr>
																<td>
																	<button class="btn btn-primary fetchdataButton" type="button" data-rel="<?=$value_q->map_assets_id;?>" rel="<?=$value_q->question_id;?>">Fetch Data</button>
																</td>
															</tr>
															<?php } ?>

															<tr>
																<td class="border-top-0">
																	<div id="answer_image_div<?=$value_q->question_id;?>">
																		<label>Answer Image</label>
																		<input type="hidden" name="audit_temp_image[<?=$value_q->question_id;?>]" value="" id="audit_temp_image_id<?=$value_q->question_id;?>">
																		<input type="file" name="answer_image[<?=$value_q->question_id;?>]" id="answer_file<?=$value_q->question_id;?>" class="form-control col-lg-12" onchange="readImageUploadQues(this,'<?=$value_q->question_id;?>');">
																		<img id="imagepreview<?=$value_q->question_id;?>" src="" alt="" />
																	</div>
																</td>
															</tr>

															<?php 
																if($value_q->show_external_view_flag == 1){
															?>
															<tr>
																<td class="border-top-0">
																	<div id="answer_remark<?=$value_q->question_id;?>">
																		<label>Remark</label>
																		<textarea placeholder="Enter Remark"  name="answer_remark[<?=$value_q->question_id;?>]" id="answer_remark_field<?=$value_q->question_id;?>" type="text" class="form-control col-lg-12"></textarea>
																	</div>
																</td>
															</tr>
															
															<tr>
																<td class="border-top-0">
																	<div class="checkbox">
												                        <input id="is_improvement_point[<?=$value_q->question_id;?>]" name="is_improvement_point[<?=$value_q->question_id;?>]" type="checkbox" value="1" style="width: 17px;height: 17px;">
												                        <label for="checkbox1">
												                            <strong style="font-size: 13px;vertical-align: text-bottom;font-weight: 500;">Mark as Improvement</strong>
												                        </label>
												                    </div>
											                    </td>
											               	</tr>
											               	<tr>
											                    <td class="border-top-0">
																	<div class="checkbox">
												                        <input id="is_repeated_nc[<?=$value_q->question_id;?>]" name="is_repeated_nc[<?=$value_q->question_id;?>]" type="checkbox" value="1" style="width: 17px;height: 17px;">
												                        <label for="checkbox1">
												                            <strong style="font-size: 13px;vertical-align: text-bottom;font-weight: 500;">Is repeated NC</strong>
												                        </label>
												                    </div>
											                    </td>
											                </tr>	
											                <?php
											                	}
											                ?>										               

															<?php
																if($value_q->answer_type !='Radio') {
															?>
																<!-- <?php
																	if($value_q->answer_type =='Scoring') {
																?>
																<tr>
																	<td class="border-top-0">
																		<label>Answer Remark</label>
																		<textarea placeholder="Enter Notes" id="answer_remark<?=$value_q->question_id;?>"  name="answer_remark[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-12"></textarea>
												                    </td>
																</tr>
																<?php 
																	}
																?> -->

																<?php 
																	if($value_q->show_external_view_flag == 1){
																?>
																<tr>
																	<td class="border-top-0">
																		<div class="checkbox">
													                        <input id="answer_deviation[<?=$value_q->question_id;?>]" name="answer_deviation[<?=$value_q->question_id;?>]" type="checkbox" value="1" onchange="return deviationCheckbox(this,'<?=$value_q->question_id;?>$$<?=$value_q->checksheet_workflow;?>')"  style="width: 17px;height: 17px;">
													                        <label for="checkbox1">
													                            <strong style="font-size: 13px;vertical-align: text-bottom;font-weight: 500;">Mark as NCs</strong>
													                        </label>
													                    </div>
												                    </td>
																</tr>
																<?php
												                	}
												                ?>	
															<?php
																}
															?>

															<tr id="deviationTaskAssignDiv<?=$value_q->question_id;?>" style="display: none;">
																<td class="border-top-0">
																	<div class="TasktargetDateDiv" style="margin-bottom: 15px;" id="target_date_div<?=$value_q->question_id;?>">
																		<label>Task Target Date</label>
																		<input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[<?=$value_q->question_id;?>]">
																	</div>
																	<div class="taskReponsibilityId" style="margin-bottom: 15px;" id="task_res_div<?=$value_q->question_id;?>">
																		<label>Task Responsibility</label>
																		<select name="task_responsibility_id[<?=$value_q->question_id;?>]" class="form-control m-select2" id="task_responsibility_id_<?=$value_q->question_id;?>">
																			<option value=""></option>
																			<?php
																				foreach ($responsibility_list as $key => $value) {
																			?>
																			<option value="<?=$value->user_id;?>"><?=$value->name;?></option>
																			<?php
																				}
																			?>
																		</select>
																	</div>
																	<div id="task_workflowdiv<?=$value_q->question_id;?>" style="display: none;">
																		<p><strong>Task Responsiblity : </strong> <?=$value_q->task_responsibility_name_workflow;?> </p>
																		<p><strong>Task Target Date :  </strong><?=$value_q->task_target_date_workflow;?></p>
																	</div>
																	<div class="TaskCounterMeasure" style="margin-bottom: 15px;" id="task_counter_div<?=$value_q->question_id;?>">
																		<label>Task Counter Measure</label>
																		<textarea placeholder="Enter Counter Measure" id="task_counter_measure<?=$value_q->question_id;?>" name="task_counter_measure[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-12"></textarea>
																	</div>
																</td>
															</tr>
														</tbody>
													</table>
													<?php
														}
													?>
												</div>

											</div>
										</div>
									</div>
									<?php if($module_id == 5) { ?>
									<div class="form-group m-form__group row">
			                            <label for="example-email-input" class="form-label">
			                                Audit Image
			                            </label>
			                            <input class="form-control m-input" type="file" value="" id="example-email-input" name="audit_image" onchange="readImageUpload(this);">
			                            <img id="imagepreview" src="" alt="" />
			                        </div><br>
			                        <?php } ?>
								</div>
							</div>
						</div>
						<?php
							}
						?>

						<?php if($is_signature == 1){ ?>
						<div class="col-md-8">
							<label class="col-form-label">Auditor Signature</label>
							<div class="m-signature-pad">
				                <div class="m-signature-pad--body">
				                    <canvas id="signature-pad" class="signature-pad" width="700" height="250"></canvas>
				                    <input type="hidden" name="auditor_signature" id="auditor_signature" value="">
				                </div>
				                <button type="button" class="btn" id="clear_signature" style="float: right;">Clear</button>
				            </div>
						</div>
						<?php } ?>

						<div class="col-md-12">
							<div class="m-portlet__foot m-portlet__no-border m-portlet__foot--fit">
								<div class="m-form__actions">
									<button type="submit" name="submit" class="btn btn-primary">
										Submit
									</button>
									<a type="button" href="<?=site_url();?>audit/mychecksheet" class="btn btn-default">
										Cancel
									</a>
									<?php 
									$schedule_date = $schedule_data->schedule_date;
			                    	$sql = "SELECT DATEDIFF('".date('Y-m-d', strtotime("+1 day"))."', '".$schedule_date."') as days";
			                        $res = $this->db->query($sql);
			                        $days = $res->row()->days;

									if($schedule_data->frequency == 'Custom'):
										$frequency_days = $schedule_data->frequency_days;
				                        if(($days % $frequency_days != 0) ) {?>
				                    		<a type="button" id="reschedule" class="btn btn-default">
												Reschedule to Tomorrow
											</a><?php
				                        }
				                    endif;

				                    if($schedule_data->frequency == 'Monthly'):
				                    	if(($days % 30 != 0) ) {?>
				                    	<a type="button" id="reschedule" class="btn btn-default">
											Reschedule to Tomorrow
										</a><?php
										}
									endif;

				                    if($schedule_data->frequency == 'Weekly'):
				                        if(($days % 7 != 0) ) {?>
				                    	<a type="button" id="reschedule" class="btn btn-default">
											Reschedule to Tomorrow
										</a><?php
										} 
									endif;?>
									<button formnovalidate="formnovalidate" type="submit" name="save_draft" class="btn btn-success" style="float: right;" value="save_draft">
										Save To Draft
									</button>
								</div>
							</div>
						</div>
					</div>
					<?php 
						}
					?>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="taskAssignMsgPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">
					TechFiles
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="font-size: 16px;">
					Your audit has been successfully submitted.Would you like to assign task for your NCs right now?
				</p>
			</div>
			<div class="modal-footer">
				<a href="<?=site_url();?>admin/audit/myaudit/list" type="button" class="btn btn-secondary">
					LATER
				</a>
				<?php
					$cookieTaskassignViewDisplay = get_cookie("taskassign_view_display");
					delete_cookie("taskassign_view_display");
					$url_yes_please = $cookieTaskassignViewDisplay !='' ? site_url()."admin/audit/taskbyme/view/".$cookieTaskassignViewDisplay : site_url()."admin/audit/myaudit/list";
				?>
				<a href="<?=$url_yes_please;?>" type="button" class="btn btn-primary">
					YES,PLEASE
				</a>
			</div>
		</div>
	</div>
</div>


<?php $this->load->view("layout/footer");?>

<script type="text/javascript" src="https://seiyria.com/bootstrap-slider/js/bootstrap-slider.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<?php
	$cookieTaskassignViewDisplay = get_cookie("taskassign_view_display");
	if($cookieTaskassignViewDisplay !=''){
?>
	<script type="text/javascript">
		  $('#taskAssignMsgPopup').modal('show');
	</script>
<?php
	}
?>

<script type="text/javascript">
	/*$('#question_id').select2({
		placeholder:"Select Answer"
    }); */ 
	$('[id^="task_responsibility_id"]').select2({
		placeholder:"Select Task"
    });
    $('.DynamicSelect').select2({
		placeholder:"Select Answer"
    });
	$(".myChecksheetAudit").addClass("m-menu__item--active");
</script>

<script type="text/javascript">

	function deviationCheckbox(checkboxElem,question_id){
		var split_value = question_id.split("$$");
		var question_id = split_value[0];
		var checksheet_workflow = split_value[1];
		if(checkboxElem.checked){
			$("#deviationTaskAssignDiv"+question_id).show();
			if(checksheet_workflow == "yes"){
				$("#target_date_div"+question_id).hide();
				$("#task_res_div"+question_id).hide();
				$("#task_workflowdiv"+question_id).show();
			}else{
				$("#target_date_div"+question_id).show();
				$("#task_res_div"+question_id).show();
				$("#task_workflowdiv"+question_id).hide();
			}
		}else{
			$("#deviationTaskAssignDiv"+question_id).hide();
		}
	}
	
</script>

<script type="text/javascript">
function CheckAnswervalue(value){
	var selectedvalue = value.split("$$");
	var question_id = selectedvalue[0];
	var ans_option_note = selectedvalue[1];
	var checksheet_workflow = selectedvalue[2];
	var is_nc_form = selectedvalue[3];
	if(ans_option_note == 'NotOk' && is_nc_form == 1){
		$("#answer_remark_field"+question_id).attr("required","");
		$("#deviationTaskAssignDiv"+question_id).show();
		if(checksheet_workflow == "yes"){
			$("#target_date_div"+question_id).hide();
			$("#task_res_div"+question_id).hide();
			$("#task_workflowdiv"+question_id).show();
		}else{
			$("#target_date_div"+question_id).show();
			$("#task_res_div"+question_id).show();
			$("#task_workflowdiv"+question_id).hide();
		}
	}else{
		$("#answer_remark_field"+question_id).removeAttr("required");
		$("#deviationTaskAssignDiv"+question_id).hide();
	}
}
</script>

<script type="text/javascript">

	$(document).on('focus', '.m_datepicker_dateanswer',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });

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

</script>
<script type="text/javascript">
    function readImageUploadQues(input,id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#imagepreview'+id)
                    .attr('src', e.target.result)
                    .width(100)
                    .height(100);
            };
            reader.readAsDataURL(input.files[0]);
            uploadAnswerImage(input.files[0],id);
        }
    }
    
    function uploadAnswerImage(file,id)
    {
        var data = new FormData();
	    data.append('answer_image', $("#answer_file"+id).get(0).files[0]);
        data.append("question_id", id );
        data.append("checksheet_id", '<?=$checksheet_id;?>' );
        
    	$.ajax({
		    url: site_url+"admin/audit/webaudit/AuditDashModuleController/answerImageUpload",
		    type: "GET",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		      var data = JSON.parse(res);
		      $("#audit_temp_image_id"+id).val(data.audit_temp_image);
		    }
		});
    }
</script>

<script type="text/javascript">

	$('.fetchdataButton').on('click', function() {

        var map_assets_id = $(this).data("rel");
        var question_id = $(this).attr("rel");
        
        $.ajax({
            type: 'get',
            url: site_url+"admin/audit/webaudit/AuditDashModuleController/fetchDataApiCall",
            data: {question_id:question_id,map_assets_id:map_assets_id},
            success: function (data) {
            	if(data !=''){
            		$("input[name='answer["+question_id+"]'").val(data);
            	}else{
            		alert("There is an issue with fetch data of machine");
            	}
            }
        });
    });

    $('#reschedule').on('click', function(){
    	var schedule_id = '<?=$schedule_id;?>';
    	var schedule_date = '<?=$schedule_date;?>';
    	var user_id = '<?=$user_id;?>';
    	var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    	$.ajax({
            type: 'post',
            url: site_url+"admin/audit/webaudit/AuditDashModuleController/reschedule",
            data: {schedule_id:schedule_id,schedule_date:schedule_date,user_id:user_id,csrf_token:csrf_token},
            success: function (data) {
            	window.location.href = site_url+'admin/audit/schedule/v2/list';
            }
        });
    });

</script>

<!-- Signature -->
<script type="text/javascript" src="<?=site_url();?>assets/js/signaturepad/signature_pad.min.js"></script>
<script type="text/javascript">
	var signaturePad = new SignaturePad(document.getElementById('signature-pad'));
	var saveButton = document.getElementById('save_signature');
	var cancelButton = document.getElementById('clear_signature');
	cancelButton.addEventListener('click', function (event) {
	  signaturePad.clear();
	  document.getElementById('auditor_signature').value = "";
	});
	$('form').submit(function(e) {
		if (signaturePad.isEmpty()) {
			document.getElementById('auditor_signature').value = "";
		}else{
			var data = signaturePad.toDataURL('image/png');
			if(data){
		  		document.getElementById('auditor_signature').value = data;
			}
		}
	});
</script>
<!-- end signature -->

<script type="text/javascript">
	function checkbox_opquest_checked(id) {
		var id1 = ".checkboxopquestion"+id;
		var data = $(id1+':checked').map(function() {
			return this.value;
		}).get().join(',')
		$(".checkboxopquestionvalue"+id).val("");
		$(".checkboxopquestionvalue"+id).val(data);
	}
</script>
<script type="text/javascript">
	function dropdownSelected(thisv,question_id){
		var option_id = $('option:selected', thisv).attr('ans_opt_sect_id');
		if(option_id){
			$(".option_questions_div_check"+question_id).hide();
			$('.option_questions_div_check'+question_id+' *').prop('disabled', true);
			$("#optionquestions"+option_id).show();
			$('#optionquestions'+option_id+' *').prop('disabled', false);
		}
	}
</script>