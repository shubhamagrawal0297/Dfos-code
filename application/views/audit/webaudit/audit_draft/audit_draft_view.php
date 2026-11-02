<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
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
</style>
<div class="m-content">
	
	<div class="auditError"></div>
	
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--mobile" style="padding:15px;">
				<div class="m-content">
					<?php $this->load->view("layout/flash_messages"); ?>
					<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/audit/insert" id="auditInsert" novalidate>
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">
						<input type="hidden" name="department_id" value="<?=$department_id;?>">
						<input type="hidden" name="location_id" value="<?=$location_id;?>">
						<input type="hidden" name="schedule_id" value="<?=$schedule_id;?>">
						<input type="hidden" name="schedule_date" value="<?=$schedule_date;?>">
						<input type="hidden" name="audit_unique_id" value="<?=$audit_unique_id;?>">
						<input type="hidden" name="total_score" id="scoringtotal" value="">

						<input type="hidden" name="is_section_wise_audit" id="is_section_wise_audit" value="<?=isset($is_section_wise_audit) ? $is_section_wise_audit : 0;?>">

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
																<td scope="row">

																	<input type="hidden" name="section_name[]" value="<?=$section_name;?>">
																	<input type="hidden" name="section_id[]" value="<?=$section_id;?>">
																	<input type="hidden" name="question_id[]" value="<?=$value_q->question_id;?>">
																	<input type="hidden" name="question_name[]" value="<?=$value_q->question_name;?>">
																	<input type="hidden" name="answer_type[<?=$value_q->question_id;?>]" value="<?=$value_q->answer_type;?>">
																	
																	<b>Question <?=$keyQ+1;?></b>: <?=$value_q->question_name;?>

																	<div style="float: right;">
																		<i class="fa fa-info-circle" style="font-size: 20px;cursor: pointer;
																		" title="<?=$value_q->question_info;?>"></i>
																	</div>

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
																<td>
																	<label>Answer</label>
																	<input type="text" class="form-control" name="answer[<?=$value_q->question_id;?>]" value="<?=$value_q->answer;?>" required>
																</td>
															</tr>
															<?php } ?>
															<?php
																if($value_q->answer_type =='Textarea') {
															?>
															<tr>
																<td>
																	<label>Answer</label>
																	<textarea placeholder="Enter Answer"  name="answer[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-12"><?=$value_q->answer;?></textarea>
																</td>
															</tr>
															<?php } ?>
															<?php
																if($value_q->answer_type =='Number') {
															?>

															<tr>
																<td>
																	<label>Answer</label>
																	<input type="number" class="form-control" name="answer[<?=$value_q->question_id;?>]" value="<?=$value_q->answer;?>" required>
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

																		<?php if($value_a->ans_option_name == $value_q->answer) { ?>
																		<script type="text/javascript">
																			window.addEventListener('load', function () {
																			  return CheckAnswervalue('<?=$value_q->question_id;?><?='$$'.$value_a->ans_option_note;?>');
																			});
																		</script>
																		<?php } ?>

																		<label class="container_radio_btn"><?=$value_a->ans_option_name;?>
																		  <input type="radio" onclick="return CheckAnswervalue('<?=$value_q->question_id;?><?='$$'.$value_a->ans_option_note;?>')" name="answer[<?=$value_q->question_id;?>]"
																			value="<?=$value_a->ans_option_name;?>####<?=$value_a->ans_option_note;?>" <?=$value_q->answer !='' && $value_a->ans_option_name == $value_q->answer ? 'checked' : '';?> required>
																		  <span class="checkmark_radio_button"></span>
																		</label>
																		<?php
																			}
																		?>

																	</td>
																</tr>
																<tr>
																	<td>
																		<div id="answer_remark<?=$value_q->question_id;?>" style="display: none;">
																			<label>Remark</label>
																			<textarea placeholder="Enter Remark"  name="answer_remark[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-6"><?=$value_q->answer_remark;?></textarea>
																		</div>
																	</td>
																</tr>
																<?php if($value_q->is_value == 1) 
																	{ 
																?>
																<tr>
																	<td>
																		<label>Answer Value</label>
																		<input placeholder="Enter Value" type="text"
																		class="form-control col-lg-6" name="is_value_comment<?=$value_q->question_id;?>" value="<?=$value_q->is_value_comment;?>">
																	</td>
																</tr>
																<?php } ?>

																<?php if(isset($value_q->is_scoring_value) && $value_q->is_scoring_value == 1) 
																	{ 
																?>
																<tr>
																	<td>
																		<label>Score Value</label>
																		<input placeholder="Enter Score Value" type="text"
																		class="form-control col-lg-12 scoringRadiovalue" name="is_scoring_value_comment<?=$value_q->question_id;?>" value="<?=$value_q->is_scoring_value_comment;?>">
																	</td>
																</tr>
																<?php } ?>

																<?php if($value_q->is_description == 1) 
																	{ 
																?>
																<tr>
																	<td>
																		<label>Description</label>
																		<textarea placeholder="Enter Description" name="answer_description[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-6"><?=$value_q->answer_description;?></textarea>
																	</td>
																</tr>
																<?php } ?>

															<?php } ?>

															<?php
																if($value_q->answer_type =='Date') {
															?>
															<tr>
																<td>
																	<label>Answer</label>
																	<input type="text" class="form-control m_datepicker_dateanswer" name="answer[<?=$value_q->question_id;?>]" value="<?=$value_q->answer;?>" required>
																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='Scoring') {
															?>
															<tr>
																<td>
																	<div class="range_sliderdiv">
																		<input class="ex5" type="text" name="answer[<?=$value_q->question_id;?>]" data-slider-min="<?=$value_q->scoring_min_range;?>" data-slider-max="<?=$value_q->scoring_max_range;?>" data-slider-step="<?=$value_q->scoring_step_range;?>" data-slider-value="<?=$value_q->answer !="" ? $value_q->answer : 0;?>" value="<?=$value_q->answer;?>"/>
																	</div>
																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='Dropdown') {
															?>
															<tr>
																<td>
																	<select name="answer[<?=$value_q->question_id;?>]" class="form-control" required>
																		<option value="">------ Select Answer ------</option>
																	<?php
																		if(!empty($value_q->answer_option))	{

																			foreach ($value_q->answer_option as $key => $value_op) {
																	?>
																		<option value="<?=$value_op->ans_option_name;?>" <?=$value_q->answer !='' && $value_q->answer == $value_op->ans_option_name ? 'selected' : '';?>><?=$value_op->ans_option_name;?></option>
																	<?php
																			}
																		}
																	?>
																	</select>
																</td>
															</tr>
															<?php } ?>

															<?php
																if($value_q->answer_type =='IOT') {
															?>
															<tr>
																<td>
																	<input type="text" class="form-control" name="answer[<?=$value_q->question_id;?>]" value="<?=$value_q->answer;?>" required>
																</td>
															</tr>
															<tr>
																<td>
																	<button class="btn btn-primary fetchdataButton" type="button" data-rel="<?=$value_q->map_assets_id;?>" rel="<?=$value_q->question_id;?>">Fetch Data</button>
																</td>
															</tr>
															<?php } ?>

															<?php 
																if($value_q->show_external_view_flag == 1){
															?>

															<tr>
																<td>
																	<div class="checkbox">
												                        <input id="is_improvement_point[<?=$value_q->question_id;?>]" name="is_improvement_point[<?=$value_q->question_id;?>]" <?=$value_q->is_improvement_point == 1 ? 'checked' : '';?> type="checkbox" value="1" style="width: 17px;height: 17px;">
												                        <label for="checkbox1">
												                            <strong style="font-size: 13px;vertical-align: text-bottom;font-weight: 500;">Mark as Improvement</strong>
												                        </label>
												                    </div>
											                    </td>
											               	</tr>
											               	<tr>
											                    <td>
																	<div class="checkbox">
												                        <input id="is_repeated_nc[<?=$value_q->question_id;?>]" name="is_repeated_nc[<?=$value_q->question_id;?>]" <?=$value_q->is_repeated_nc == 1 ? 'checked' : '';?> type="checkbox" value="1" style="width: 17px;height: 17px;">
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
																<?php
																	if($value_q->answer_type =='Scoring') {
																?>
																<tr>
																	<td>
																		<label>Answer Remark</label>
																		<textarea placeholder="Enter Notes" name="answer_remark[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-12"><?=$value_q->answer_remark;?></textarea>
												                    </td>
																</tr>
																<?php 
																	}
																?>

																<?php 
																	if($value_q->show_external_view_flag == 1){
																?>

																<tr>
																	<td>
																		<div class="checkbox">
													                        <input id="answer_deviation[<?=$value_q->question_id;?>]" name="answer_deviation[<?=$value_q->question_id;?>]" type="checkbox" value="1" onchange="return deviationCheckbox(this,'<?=$value_q->question_id;?>')" <?=$value_q->ans_deviation == 'NotOk' ? 'checked' : '';?> style="width: 17px;height: 17px;">
													                        <label for="checkbox1">
													                            <strong style="font-size: 13px;vertical-align: text-bottom;font-weight: 500;">Mark as Deviation</strong>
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

															<tr id="deviationTaskAssignDiv<?=$value_q->question_id;?>" <?=$value_q->ans_deviation == 'NotOk' ? 'style="display:table-row"' : '';?> style="display: none;">
																<td>
																	<div id="answer_image">
																		<label>Answer Image</label>
																		<input type="file" name="answer_image[<?=$value_q->question_id;?>]" id="answer_file<?=$value_q->question_id;?>" class="form-control col-lg-12" onchange="readImageUploadQues(this,'<?=$value_q->question_id;?>');">
																		<img id="imagepreview<?=$value_q->question_id;?>" src="" alt="" />
																		<?php if($value_q->answer_image !='') { ?>
																			<img src="<?=$value_q->answer_image;?>" alt="" width="100" height="100" />
																		<?php } ?>

																		<input type="hidden" name="answer_image_name[<?=$value_q->question_id;?>]" value="<?=$value_q->answer_image_name;?>" class="form-control col-lg-12">

																	</div>
																	<div class="TasktargetDateDiv" style="margin-bottom: 15px;">
																		<label>Task Target Date</label>
																		<input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[<?=$value_q->question_id;?>]" value="<?=$value_q->task_target_date;?>">
																	</div>
																	<div class="taskReponsibilityId" style="margin-bottom: 15px;">
																		<label>Task Responsibility</label>
																		<select name="task_responsibility_id[<?=$value_q->question_id;?>]" class="form-control">
																			<option value=""></option>
																			<?php
																				foreach ($responsibility_list as $key => $value) {
																			?>
																			<option value="<?=$value->user_id;?>" <?=$value_q->task_responsibility_id == $value->user_id ? 'selected' : '';?>><?=$value->name;?></option>
																			<?php
																				}
																			?>
																		</select>
																	</div>
																	<div class="TaskCounterMeasure" style="margin-bottom: 15px;">
																		<label>Task Counter Measure</label>
																		<textarea placeholder="Enter Counter Measure" id="task_counter_measure<?=$value_q->question_id;?>" name="task_counter_measure[<?=$value_q->question_id;?>]" type="text" class="form-control col-lg-12"><?=$value_q->task_counter_measure;?></textarea>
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
								</div>
							</div>
						</div>
						<?php
							}
						?>

						<div class="col-md-12">
							<div class="m-portlet__foot m-portlet__no-border m-portlet__foot--fit">
								<div class="m-form__actions">
									<button type="submit" name="submit" class="btn btn-primary">
										Submit
									</button>
									<a type="button" href="<?=site_url();?>admin/audit/checksheet/list?location_id=<?=$location_id;?>&department_id=<?=$department_id;?>" class="btn btn-default">
										Cancel
									</a>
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
					Your audit has been successfully submitted.Would you like to assign task for your deviations right now?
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
	$(".myDraftAudits").addClass("m-menu__item--active");
</script>

<script type="text/javascript">
	
	function CheckAnswervalue(value)
	{
		var selectedvalue = value.split("$$");
		if(selectedvalue[1] !='' && selectedvalue[1] == 'NotOk'){

			$("#answer_remark"+selectedvalue[0]).css("display","block");
			$("#answer_remark"+selectedvalue[0]).attr("required","");

			//$("#answer_image"+selectedvalue[0]).css("display","block");
			$("#deviationTaskAssignDiv"+selectedvalue[0]).css("display","table-row");

			//$("#task_target_date"+selectedvalue[0]).attr("required","");
			//$("#task_responsibility_id"+selectedvalue[0]).attr("required","");
			//$("#task_counter_measure"+selectedvalue[0]).attr("required","");

		}else{

			$("#answer_remark"+selectedvalue[0]).css("display","none");
			$("#answer_remark"+selectedvalue[0]).removeAttr("required");

			//$("#answer_image"+selectedvalue[0]).css("display","block");
			$("#deviationTaskAssignDiv"+selectedvalue[0]).css("display","none");

			//$("#task_target_date"+selectedvalue[0]).removeAttr("required");
			//$("#task_responsibility_id"+selectedvalue[0]).removeAttr("required");
			//$("#task_counter_measure"+selectedvalue[0]).removeAttr("required");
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
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
	    data.append('answer_image', $("#answer_file"+id).get(0).files[0]);
        data.append("question_id", id );
        data.append("checksheet_id", '<?=$checksheet_id;?>' );
        data.append("csrf_token", csrf_token );
        
    	$.ajax({
		    url: site_url+"admin/audit/webaudit/AuditDashModuleController/answerImageUpload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		    	location.reload();
		      //document.getElementById("response").innerHTML = res; 
		    }
		});
    }
</script>
<script type="text/javascript">
	function deviationCheckbox(checkboxElem,question_id){
		var question_id = question_id.split("$$");
		if(checkboxElem.checked){
			//$("#answer_image"+question_id[0]).css("display","block");
			$("#deviationTaskAssignDiv"+question_id[0]).css("display","table-row");

			//$("#task_target_date"+question_id[0]).attr("required","");
			//$("#task_responsibility_id"+question_id[0]).attr("required","");
			//$("#task_counter_measure"+question_id[0]).attr("required","");

		}else{
			//$("#answer_image"+question_id[0]).css("display","none");
			$("#deviationTaskAssignDiv"+question_id[0]).css("display","none");
			
			//$("#task_target_date"+question_id[0]).removeAttr("required");
			//$("#task_responsibility_id"+question_id[0]).removeAttr("required");
			//$("#task_counter_measure"+question_id[0]).removeAttr("required");
		}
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

</script>