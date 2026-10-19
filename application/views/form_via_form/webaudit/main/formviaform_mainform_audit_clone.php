<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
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
	.m-select2{
		width: 100%;
	}
	.infoIcon{
		font-size: 18px;
	    float: right;
	    cursor: pointer;
	}
</style>
<style type="text/css">
	.question-div {	
	    width: 100%;	
	    box-shadow: 1px 1px 4px 0px;	
	    padding: 15px;	
	    border-radius: 6px;	
	    margin-bottom: 15px;
	}	
	.section-div{	
		box-shadow: 1px 0px 2px 1px black;	
    	padding-bottom: 10px;	
    	margin-bottom: 10px;	
	}
	.sectionQuestions{
		/*border:1px solid lightgrey;*/
		margin: 10px;
		padding: 5px;
		border-radius: 5px;
		padding-top: 15px;
	}
	.section-name{
		/*background: lightgrey;*/
		color: #FFFFFF;
		background: rgb(56 97 176);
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
	.m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 250px;
        border: 2px solid #CCCCCC;
    }
    .material-qtylabel{
    	font-weight: bold;
	    margin-bottom: -5px;
	    font-size: 14px;
    }
    .DynamicSelect{	
    	width: 100%;	
    }
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			
			<button class="btn btn-secondary mb-2" onclick="history.go(-1)">Back</button>
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;"><?=$other_data->fvf_main_form_name;?></strong>
			</div>

	        <?php $this->load->view("layout/flash_messages"); ?>
	        
			<div class="m-portlet m-portlet--tab">

				<form class="m-form m-form--fit m-form--label-align-right" method="post" id="fvfAuditForm" action="<?=site_url();?>admin/web/formviaform/main/formaudit/store">

					<input type="hidden" id="csrf_token_id" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?=$this->security->get_csrf_hash();?>" />
					
					<input type="hidden" name="fvf_main_form_id" value="<?=$other_data->fvf_main_form_id;?>">
					<input type="hidden" name="fvf_section_id_audit" value="<?=$fvf_section_id_audit;?>">
					<input type="hidden" name="fvf_main_audit_id" value="<?=$fvf_main_audit_id;?>">
					<input type="hidden" name="fvf_schedule_id" value="<?=$fvf_schedule_id;?>">

					<!-- Alarm Closure -->
					<input type="hidden" name="alarm_notification_id" value="<?=$alarm_notification_id;?>">
					<input type="hidden" name="alarm_type" value="<?=$alarm_type;?>">
					<input type="hidden" name="closure_module_id" value="<?=$closure_module_id;?>">
					<!-- end -->

					<input type="hidden" name="audit_duration" value="<?=time();?>">

					<div class="m-portlet__body pt-0">

						<div class="col-md-12">
							<div class="infraselection row">
								<?php if($other_data->is_fvf_main_site):?>
									<div class="form-group col-md-4 mt-3">
										<label><?=$other_data->infra_label->site;?></label>
										<select class="form-control DynamicSelect" name="site_id" id="infra_siteid" required>
											<option value=""></option>
											<?php 
											$sitecount = count($sitelist);
											foreach ($sitelist as $key => $value) { ?>
												<option value="<?=$value->site_id;?>" <?=$sitecount == 1 ? "selected" : "";?> <?=$audit_data->site_id == $value->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
											<?php }?>
										</select>
									</div>
								<?php endif;?>
								<?php if($other_data->is_fvf_main_plant):?>
									<div class="form-group col-md-4 mt-3">
										<label><?=$other_data->infra_label->plant;?></label>
										<select class="form-control DynamicSelect" name="plant_id" id="infra_plantid" required>
											<?php foreach ($plantlist as $key => $value) { ?>
												<option value="<?=$value->plant_id;?>" <?=$audit_data->plant_id == $value->plant_id ? 'selected' : '';?>><?=$value->plant_name;?></option>
											<?php }?>
										</select>
									</div>
								<?php endif;?>
								<?php if($other_data->is_fvf_main_area):?>
									<div class="form-group col-md-4 mt-3">
										<label><?=$other_data->infra_label->area;?></label>
										<select class="form-control DynamicSelect" name="area_id" id="infra_areaid" required>
											
											<?php if(count($arealist) !=1) : ?>
												<option value=""></option>
											<?php endif;?>

											<?php foreach ($arealist as $key => $value) { ?>
												<option value="<?=$value->department_id;?>" <?=$audit_data->area_id == $value->department_id ? 'selected' : '';?>><?=$value->department_name;?></option>
											<?php }?>
										</select>
									</div>
								<?php endif;?>
								<?php if($other_data->is_fvf_main_resource):?>
									<div class="form-group col-md-4 mt-3">
										<input type="hidden" name="resource_question" value="<?=$other_data->fvf_main_resource_question;?>">
										<label><?=$other_data->fvf_main_resource_question ? $other_data->fvf_main_resource_question : 'Resource';?></label>
										<select class="form-control DynamicSelect" name="resource_id" id="infra_resourceid" required>
											<?php if(!$resourcelist || count($resourcelist) !=1) : ?>
												<option value="">Select <?=$other_data->infra_label->resource;?></option>
											<?php endif;?>

											<?php foreach ($resourcelist as $key => $value) { ?>
												<option value="<?=$value->resource_id;?>" <?=$audit_data->resource_id == $value->resource_id ? 'selected' : '';?>><?=$value->resource_name;?></option>
											<?php }?>
										</select>
									</div>
								<?php endif;?>

								<?php if($other_data->is_fvf_main_subresource):?>
									<div class="form-group col-md-4 mt-3">
										<input type="hidden" name="subresource_question" value="<?=$other_data->fvf_main_subresource_question;?>">
										<label><?=$other_data->fvf_main_subresource_question ? $other_data->fvf_main_subresource_question : 'Sub Resource';?></label>
										<select class="form-control DynamicSelect" name="subresource_id" id="infra_subresourceid" required>
											
											<?php if(!$subresourcelist || count($subresourcelist) !=1) : ?>
												<option value="">Select <?=$other_data->infra_label->subresource;?></option>
											<?php endif;?>

											<?php foreach ($subresourcelist as $key => $value) { ?>
												<option value="<?=$value->subresource_id;?>" <?=$audit_data->subresource_id == $value->subresource_id ? 'selected' : '';?>><?=$value->subresource_name;?></option>
											<?php }?>

										</select>
									</div>
								<?php endif;?>
								<?php if($other_data->is_fvf_main_proxydate):?>
									<div class="form-group col-md-4 mt-3">
										<input type="hidden" name="proxydate_question" value="<?=$other_data->fvf_main_proxydate_question;?>">
										<label><?=$other_data->fvf_main_proxydate_question ? $other_data->fvf_main_proxydate_question : 'Date';?></label>
										<input type="date" name="proxy_date" class="form-control" value="<?=$audit_data->proxy_date ? date('Y-m-d',strtotime($audit_data->proxy_date)) : '';?>">
									</div>
								<?php endif;?>
							</div>
						</div>

						<div class="col-md-12" style="margin-top: 2%;">
							<?php
								$rpn_qtn = array();
								foreach ($sectionlist as $keyS => $value_sec) {
							?>
							<div class="section-div">
								<div class="section-name">
									<label class="form-label">
										<strong><i class="fa fa-circle"></i>&nbsp;&nbsp;<?=$value_sec->fvf_section_name;?></strong>
									</label>
								</div>
								<div class="sectionQuestions row" id="sectionQuestionId<?=$value_sec->fvf_section_id;?>">
									<?php
										foreach ($value_sec->question_data as $key => $value) {
											$numberid = $key+1;
											if($value->is_rpn_question){
												$rpn_qtn[] = $value->fvf_main_field_id;
											}

											$answer_object = $value->answer_object;
											$clone_answer = $answer_object->answer;
									?>
										<input type="hidden" name="fvf_section_name[<?=$value_sec->fvf_section_id;?>]" value="<?=$value_sec->fvf_section_name;?>">
										<input type="hidden" name="fvf_section_id[<?=$value_sec->fvf_section_id;?>]" value="<?=$value_sec->fvf_section_id;?>">
										<input type="hidden" name="fvf_main_field_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value->fvf_main_field_id;?>">
										<input type="hidden" name="fvf_main_field_name[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value->fvf_main_field_name;?>">
										<input type="hidden" name="fvf_main_field_type[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value->fvf_main_field_type;?>">

										<div class="<?=$columnstyle;?> audit-question-div">
											<div class="form-group m-form__group row">
												<div class="question-div">
													<div class="question-name">
														<label class="form-label" style="width: 100%;text-align: left;">
															<strong><?=$numberid;?>:&nbsp;<?=$value->fvf_main_field_name;?></strong>
															<?php if($value->is_info_icon):?>
																<i class="fa fa-info-circle infoIcon" rel="<?=$value->fvf_main_field_id;?>"></i>
															<?php endif;?>
														</label>

														<?php if($value->is_info_display_view):?>
															<div class="info-div ml-3">
																<?php if($value->fvf_main_field_info):?>
																<p> <strong>-</strong> <?=$value->fvf_main_field_info;?></p>
																<?php endif;?>
																<?php if($value->fvf_main_field_info2):?>
																<p> <strong>-</strong> <?=$value->fvf_main_field_info2;?></p>
																<?php endif;?>
																<?php if($value->fvf_main_field_info3):?>
																<p><strong>-</strong> <?=$value->fvf_main_field_info3;?></p>
																<?php endif;?>
															</div>
														<?php endif;?>
														<?php if($value->planned_value):?>
															<label class="col-md-12">Planned Value : <?=$value->planned_value;?></label>
														<?php endif;?>
														<?php if($value->fvf_main_field_image):?>
														<div class="ques-img">
															<img src="<?=$value->fvf_main_field_image;?>" class="mb-3" width="100" height="100">
														</div>
														<?php endif;?>
													</div>

													<div class="question-ans-options ml-3">

														<?php if($value->fvf_main_field_type == "Textbox") { ?>
															<input type="text" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$clone_answer;?>" class="form-control" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "QrBarCode") { ?>
															<input type="text" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$clone_answer;?>" class="form-control" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Number") { ?>
															<?php
															$check_range = $value->is_number_range && ($clone_answer < $value->number_min_range || $clone_answer > $value->number_max_range) ? 'border-color:red !important' : '';
															?>
															<input type="number" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$clone_answer;?>" class="form-control" style="<?=$check_range;?>" onkeyup="return checkNumberRange(this,{is_number_range:<?=$value->is_number_range;?>,number_min_range:<?=$value->number_min_range;?>,number_max_range:<?=$value->number_max_range;?>})" <?=$clone_answer ;?>required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Date") { ?>
															<input type="date" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$clone_answer;?>" class="form-control" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "DateTime") { ?>
															<input type="text" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$clone_answer;?>" class="form-control m_datetimepicker_datetime" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Dropdown") { ?>
															<select class="form-control select2removed" id="dropdownAnswertype<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" onchange="return drpdownOptionSelected(this,'<?=$value->fvf_main_field_id;?>')" required>
																<option value="">--- Select Form ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" idname="<?=$value_op->fvf_main_field_option_id;?>" jsonobject='<?=json_encode($value_op);?>' <?=$value_op->fvf_main_field_option_name == $clone_answer ? 'selected' : '';?>><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Resource") { ?>
															<select class="form-control select2removed" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" required>
																<option value="">--- Select Resource ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" <?=$value_op->fvf_main_field_option_name == $clone_answer ? 'selected' : '';?>><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "User") { ?>
															<select class="form-control select2removed" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" required>
																<option value="">--- Select Resource ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" <?=$value_op->fvf_main_field_option_name == $clone_answer ? 'selected' : '';?>><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Material") { ?>
															<select class="form-control select2removed" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="materialAnswerTypeMain<?=$value->fvf_main_field_id;?>" onchange="materialSelected(this,'Main','<?=$value->fvf_main_field_id;?>')" required>
																<option value="">--- Select Resource ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" data-id="<?=$value_op->fvf_main_field_option_id;?>" <?=$value_op->fvf_main_field_option_name == $clone_answer ? 'selected' : '';?>><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
															<?php if($value->is_fetchqty_btn):?>
															<div class="materialqtydiv mt-3" id="materialqtyDivMain<?=$value->fvf_main_field_id;?>" style="display: none;">
																<button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'Main','<?=$value->fvf_main_field_id;?>')">Fetch Quantity</button>
																<p class="material-qtylabel" id="materialQtyLabelMain<?=$value->fvf_main_field_id;?>"></p>
															</div>
															<?php endif;?>
															<?php if($value->is_value) : ?>
																<div class="mt-2">
																	<input type="text" name="is_value[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" placeholder="Material Value" value="<?=$answer_object->is_value;?>" class="form-control" required>
																</div>
															<?php endif; ?>

														<?php } ?>

														<?php if($value->fvf_main_field_type == "Api") { ?>
															<select class="form-control select2removed" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" onchange="return apiDropdownChange(this,'<?=$value->fvf_main_field_id;?>')" required>
																<option value="">--- Select Value ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" api_parameters_object='<?=json_encode($value_op->api_parameters_object);?>' <?=$value_op->fvf_main_field_option_name == $clone_answer ? 'selected' : '';?>><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
															<div class="mt-3 apitype_labeldata<?=$value->fvf_main_field_id;?>">
																
															</div>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Radio") { ?>
															<style type="text/css">
																/* HIDE RADIO */
																.img-radio{ 
																  position: absolute;
																  opacity: 0;
																  width: 0;
																  height: 0;
																}
																/* IMAGE STYLES */
																.radi_ans > [type=radio] + img {
																  cursor: pointer;
																}
																/* CHECKED STYLES */
																.radi_ans > [type=radio]:checked + img {
																  outline: 2px solid #f00;
																  padding: 2px;
																}
															</style>

															<div class="col-md-12 row">
															<?php
																foreach ($value->field_options as $key_op => $value_op) {
															?>
																<div class="col-md-2 col-sm-12 radio-img-div">
																	<?php if($value_op->fvf_main_field_option_image):?>
																		<label class="radi_ans">
																		  <input class="img-radio" type="radio" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value_op->fvf_main_field_option_name;?>" rel="<?=$value_op->is_notok_flag;?>" <?=$value_op->fvf_main_field_option_name == $clone_answer ? 'checked' : '';?> class="img-radio">
																		  <img onclick="imgRadioClicked(this,<?=$value->fvf_main_field_id;?>)" width="100" height="100" src="<?=$value_op->fvf_main_field_option_image;?>" alt="<?=$value_op->fvf_main_field_option_name;?>">
																		</label>
																	<?php else:?>
																		<label class="radi_ans">
																			<input type="radio" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value_op->fvf_main_field_option_name;?>" rel="<?=$value_op->is_notok_flag;?>" <?=$value_op->fvf_main_field_option_name == $clone_answer ? 'checked' : '';?> onchange="return radioOptionSelected(this,'<?=$value->fvf_main_field_id;?>')" style="width: 15px;height: 15px;" required>
																			<span><?=$value_op->fvf_main_field_option_name;?></span>
																		</label>
																	<?php endif;?>
																</div>
															<?php
																}
															?>
															</div>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Checkbox") { ?>
															<input type="hidden" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="checkboxquestionvalue<?=$value->fvf_main_field_id;?>" value="<?=$clone_answer;?>">
															<?php
																$clone_answer_checkbox = explode(',',$clone_answer);
																foreach ($value->field_options as $key_op => $value_op) {
															?>
																<div class="" style="display: block;width: 100%;">
																	<input type="checkbox"  value="<?=$value_op->fvf_main_field_option_name;?>" style="width: 20px; height: 20px;" class="checkboxquestion<?=$value->fvf_main_field_id;?>" onclick="checkboxchecked(this,<?=$value->fvf_main_field_id;?>)" <?=in_array($value_op->fvf_main_field_option_name,$clone_answer_checkbox) ? 'checked' : '';?>>&nbsp;&nbsp;&nbsp;<strong ><font><?=$value_op->fvf_main_field_option_name;?></font></strong>
																</div>
															<?php
																}
															?>
														<?php } ?>

														<?php
															if($value->fvf_main_field_type =='Scoring') {
														?>
														<div class="mt-3">
															<div class="border-top-0">
																<div class="range_sliderdiv">
																	<input class="ex5" type="text" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" data-slider-min="<?=$value->scoring_min_range;?>" data-slider-max="<?=$value->scoring_max_range;?>" data-slider-step="<?=$value->scoring_step_range;?>" data-slider-value="<?=$clone_answer;?>"/>
																</div>
															</div>
														</div>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Attachment") { ?>
														<div class="mt-3 ml-3">
															<input type="hidden" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$clone_answer;?>" id="audit_temp_file_id<?=$value->fvf_main_field_id;?>">
															<input type="file" name="answer_attachment[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="answer_attachment_file<?=$value->fvf_main_field_id;?>" class="form-control" onchange="readFileUploadQues(this,'<?=$value->fvf_main_field_id;?>');">
															<?php if($answer_object->answer_attachment_url):?>
																<br><a href="<?=$answer_object->answer_attachment_url;?>" target="_blank" rel="noopener">View File</a>
															<?php endif;?>
														</div>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Linked") { ?>
															<select class="form-control select2removed" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" required>
																<option value="">--- Select Value ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" <?=$value_op->fvf_main_field_option_name == $clone_answer ? 'selected' : '';?>><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
														<?php } ?>


														<?php if($value->fvf_main_field_type == "MultipleImage") { ?>
														<div class="mt-3 ml-3 ">
															<label class="form-label" style="width:100%;">Answer</label>
															<div class="multiImageClone<?=$value->fvf_main_field_id;?>">
																<div class="MultipleImageDiv<?=$value->fvf_main_field_id;?> mb-4">
																	<input type="hidden" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][]" value="<?=$clone_answer;?>" id="audit_temp_image_id<?=$value->fvf_main_field_id;?>">
																	<input type="file" name="answer_multi_image[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="answer_file<?=$value->fvf_main_field_id;?>" class="form-control" onchange="readImageUploadQues(this,'<?=$value->fvf_main_field_id;?>');" style="width: 90%;float: left;">  
																	<i class="fa fa-camera openWebCam ml-2" id="openWebCamId<?=$value->fvf_main_field_id;?>" style="font-size:30px;;" rel="<?=$value->fvf_main_field_id;?>" data-rel="multiple_image"></i>
																	<div class="imagepreviewdiv<?=$value->fvf_main_field_id;?>"></div>
																	<?php
																		$multi_ans = explode(',',$answer_object->answer_multiple_image_url);
																		foreach($multi_ans as $img_url):
																	?>
																		<img src="<?=$img_url;?>" width="100">
																	<?php
																		endforeach;
																	?>
																</div>
															</div>
														</div>
														<?php } ?>

														<!-- External icons -->
														<?php if($value->show_external_view_flag) { ?>
														<div class="answer-extra-options">
										                    <input id="is_nc_marked_id<?=$value->fvf_main_field_id;?>" name="is_nc_marked[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="<?=$answer_object->is_nc_marked;?>">
										                    <input id="is_rnc_id<?=$value->fvf_main_field_id;?>" name="is_rnc[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="<?=$answer_object->is_rnc;?>">
										                    <input id="is_improvement_id<?=$value->fvf_main_field_id;?>" name="is_improvement[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="<?=$answer_object->is_improvement;?>">
										                    <input id="is_nc_hold<?=$value->fvf_main_field_id;?>" name="is_nc_hold[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="<?=$answer_object->is_nc_hold;?>">
										                    <input id="workflow_userids<?=$value->fvf_main_field_id;?>" name="workflow_userids[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="<?=$value->workflow_userids;?>">
										                    <input id="workflow_type<?=$value->fvf_main_field_id;?>" name="workflow_type[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="<?=$value->workflow_type;?>">
										                    <input id="workflow_target_date<?=$value->fvf_main_field_id;?>" name="workflow_target_date[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="<?=$value->task_target_date_workflow;?>">

										                    <div class="question-flags-icons">
										                    	<?php if($value->is_answer_remark): ?>
																	<i class="fa fa-pencil icon-flag AnswerRemarkAdd<?=$value->fvf_main_field_id;?> <?=$answer_object->answer_remark ? 'active-icon' : '';?> " onclick="return answerRemarkClicked(this,'<?=$value->fvf_main_field_id;?>')"></i>
																<?php endif;?>
																<?php if($value->is_nc_flag): 
																	$single_nc_fieldid = $other_data->is_single_nc ? $value->fvf_main_field_id : "";
																?>
																	<span class="icon-flag NCMarked<?=$value->fvf_main_field_id;?> <?=$answer_object->is_nc_marked ? 'active-icon' : '';?>" rel="<?=$value->workflow_type;?>" onclick="return markAsNCchecked(this,'<?=$value->fvf_main_field_id;?>')"><?=$value->fvf_main_field_nc_name;?></span>
																<?php endif;?>
																<?php if($value->is_improvement): ?>
																	<span class="icon-flag IMarked<?=$value->fvf_main_field_id;?> <?=$answer_object->is_improvement ? 'active-icon' : '';?>" onclick="return markedAsImprovement(this,'<?=$value->fvf_main_field_id;?>')">I</span>
																<?php endif; ?>

																<?php if($value->is_rnc): ?>
																	<span class="icon-flag RNCMarked<?=$value->fvf_main_field_id;?> <?=$answer_object->is_rnc ? 'active-icon' : '';?>" onclick="return isRNCMarked(this,'<?=$value->fvf_main_field_id;?>')">RNC</span>
																<?php endif; ?>
															</div>
															<div id="AnswerNumberDiv<?=$value->fvf_main_field_id;?>" class="mt-3 ml-3" style="display: <?=$value->is_number_value ? 'block' : 'none';?>;">
																<label class="form-label">Number Value</label>
																<div id="AnswerNumberFieldDiv<?=$value->fvf_main_field_id;?>">

																	<?php
																	if($answer_object->answer_number_value && is_string($answer_object->answer_number_value)){
																		$answer_number_value_ex = array_filter(explode(',',$answer_object->answer_number_value));
																		foreach($answer_number_value_ex as $ans_num):
																	?>
																		<input type="number" name="answer_number_value[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][]" class="form-control answer_number_field_<?=$value->fvf_main_field_id;?> mb-2" value="<?=$ans_num;?>" />
																	<?php
																		endforeach;
																	}
																	?>

																	<input type="number" name="answer_number_value[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][]" class="form-control answer_number_field_<?=$value->fvf_main_field_id;?> mb-2" value="<?=$answer_object->answer_number_value;?>" />
																</div>
																<button type="button" class="btn btn-primary mt-2" onclick="cloneNumberValue(<?=$value->fvf_main_field_id;?>)">Add new</button>
															</div>
															<div id="AnswerRemarkDiv<?=$value->fvf_main_field_id;?>" class="mt-3 ml-3" style="display: <?=$answer_object->answer_remark ? '' : 'none';?>">
																<label class="form-label">Remark</label>
																<textarea name="answer_remark[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control"><?=$answer_object->answer_remark;?></textarea>
															</div>
															<div id="NCmarkedDiv<?=$value->fvf_main_field_id;?>" class="mt-3 ml-3" style="display: <?=$answer_object->task_responsibility_id ? '' : 'none';?>">
																<!-- Workflow Data -->
																<div id="task_res_divworkflow<?=$value->fvf_main_field_id;?>" class="mb-2" style="display: none;">
																	<strong>Responsibility Name</strong> : <span class="responsibilityname_span"><?=$value->task_responsibility_name_workflow;?></span>
																</div>
																<div id="target_date_divworkflow<?=$value->fvf_main_field_id;?>" class="mb-2" style="display: none;">
																	<strong>Target Date</strong> : <span class="targetdate_span"><?=$value->task_target_date_workflow;?></span>
																</div>
																<div id="task_responsiblitylist_divworkflow<?=$value->fvf_main_field_id;?>" class="mb-2" style="display: none;">
																	<label class="form-label">Task Responsibility</label>
																	<select name="task_responsibility_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control" id="task_responsibility_id<?=$value->fvf_main_field_id;?>" style="width: 100%;">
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
																<div class="targetdate-div mb-3" id="target_date_div<?=$value->fvf_main_field_id;?>" style="display: <?=$answer_object->task_target_date ? '' : 'none';?>">
																	<label class="form-label">Target Date</label>
																	<input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$answer_object->task_target_date;?>">
																</div>
																<div class="taskreponsibility-div mb-3" id="task_res_div<?=$value->fvf_main_field_id;?>" style="display: <?=$answer_object->task_responsibility_id ? '' : 'none';?>">
																	<label class="form-label">Task Responsibility</label>
																	<select name="task_responsibility_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control select2removed" id="select-task_responsibility_id<?=$value->fvf_main_field_id;?>" style="width: 100%;">
																		<option value=""></option>
																		<?php
																			foreach ($responsibility_list as $keyRes => $value_res) {
																		?>
																		<option value="<?=$value_res->user_id;?>" <?=$value_res->user_id == $answer_object->task_responsibility_id ? 'selected' : '';?>><?=$value_res->name;?></option>
																		<?php
																			}
																		?>
																	</select>
																</div>
																<div class="nc-remark-div">
																	<label class="form-label">Suggested Counter Measure</label>
																	<textarea name="nc_remark[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control"><?=$answer_object->nc_remark;?></textarea>
																</div>

																<div class="mt-2">
																	<span class="icon-flag NCHoldMarked<?=$value->fvf_main_field_id;?> <?=$answer_object->is_nc_hold ? 'active-icon' : '';?>" onclick="return markedASNcHold(this,'<?=$value->fvf_main_field_id;?>')">NC HOLD</span>
																</div>

															</div>
														</div>
														<?php } ?>

														<?php if($value->image_attachment): ?>
															<div class="mt-3 ml-3">
																<div class="answerImageClone<?=$value->fvf_main_field_id;?>">
																	<div class="AnswerImageDiv<?=$value->fvf_main_field_id;?> mb-4">
																		<input type="hidden" name="audit_temp_image[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][]" value="<?=$answer_object->answer_image;?>" class="audit_temp_image_cls" id="audit_temp_image_id<?=$value->fvf_main_field_id;?>">
																		<input type="file" name="answer_image[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="answer_file<?=$value->fvf_main_field_id;?>" class="form-control" onchange="readImageUploadQues(this,'<?=$value->fvf_main_field_id;?>');" <?=$value->image_attachment_mandatory ? "required" : "";?> style="width: 90%;float: left;">  
																		<i class="fa fa-camera openWebCam ml-2" id="openWebCamId<?=$value->fvf_main_field_id;?>" style="font-size:30px;;" rel="<?=$value->fvf_main_field_id;?>" data-rel="answer_image"></i>
																		<div class="imagepreviewdiv<?=$value->fvf_main_field_id;?>"></div>
																		<?php
																			$multi_ans = explode(',',$answer_object->answer_image_url);
																			foreach($multi_ans as $img_url):
																		?>
																			<img src="<?=$img_url;?>" width="100">
																		<?php
																			endforeach;
																		?>
																	</div>
																</div>
															</div>
														<?php endif; ?>

														<!-- End external icons -->

														<!-- Hide Question Functionlity -->
														<?php
															if($value->fvf_main_field_type == "Dropdown"):

															foreach ($value->field_options as $key_op => $value_op) :

															if($value_op->option_questions):
														?>
															<div class="hide-questions-div<?=$value->fvf_main_field_id;?> hide-questions-div-section<?=$value_sec->fvf_section_id;?> mt-3 ml-3" id="hidequestiondiv<?=$value_op->fvf_main_field_option_id;?>" style="display: <?=$value_op->fvf_main_field_option_name == $clone_answer ? '' : 'none';?>">
																<hr>
																<?php 
																	foreach ($value_op->option_questions as $key_oqqn => $value_opqn_qn) : $numberidqop = $key_oqqn+1; 
																		$clone_answer_hide = $value_opqn_qn->answer_object_hide->answer;
																?>
																	<div class="question-div">

																		<input type="hidden" name="opt_question_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="<?=$value_opqn_qn->opt_question_id;?>">
																		<input type="hidden" name="opt_question_name[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="<?=$value_opqn_qn->opt_question_name;?>">
																		<input type="hidden" name="answer_type[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="<?=$value_opqn_qn->answer_type;?>">

																		<div class="question-name">
																			<label class="form-label" style="width: 100%;text-align: left;">
																				<strong><?=$numberidqop;?>:&nbsp;<?=$value_opqn_qn->opt_question_name;?></strong>
																			</label>
																		</div>
																		<div class="question-ans-options ml-3">

																			<?php if($value_opqn_qn->answer_type == "Textbox") { ?>
																				<input type="text" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" class="form-control hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" value="<?=$clone_answer_hide;?>" required>
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "Number") { ?>
																				<input type="number" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" class="form-control hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" value="<?=$clone_answer_hide;?>" required>
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "Date") { ?>
																				<input type="text" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" class="form-control m_datetimepicker_date hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" value="<?=$clone_answer_hide;?>" required>
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "DateTime") { ?>
																				<input type="text" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" class="form-control m_datetimepicker_datetime hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" value="<?=$clone_answer_hide;?>" required>
																			<?php } ?>
																			<?php if($value_opqn_qn->answer_type == "Dropdown") { ?>
																				<select class="form-control select2removed hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" style="width: 100%;" required>
																					<option value="">--- Select Form ---</option>
																					<?php
																						foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																					?>
																						<option value="<?=$value_oqqnop->ans_opt_question_name;?>" <?=$value_oqqnop->ans_opt_question_name == $clone_answer_hide ? 'selected' : '';?>><?=$value_oqqnop->ans_opt_question_name;?></option>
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
																							<input type="radio" class="hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="<?=$value_oqqnop->ans_opt_question_name;?>" <?=$value_oqqnop->ans_opt_question_name == $clone_answer_hide ? 'checked' : '';?> required>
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
																				<input type="hidden" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" class="checkboxquestionvalueopqn<?=$value_opqn_qn->opt_question_id;?> hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" value="">
																				<?php
																					$clone_answer_hide_checkbox = explode(',',$clone_answer_hide);
																					foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																				?>
																					<div class="" style="display: block;width: 100%;">
																						<input type="checkbox"  value="<?=$value_oqqnop->ans_opt_question_name;?>" style="width: 20px; height: 20px;" class="checkboxquestionopquestion<?=$value_opqn_qn->opt_question_id;?> hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" onclick="checkboxcheckedoptionquestion(this,<?=$value_opqn_qn->opt_question_id;?>)" <?=in_array($value_opqn_qn->ans_opt_question_name,$clone_answer_hide_checkbox) ? 'checked' : '';?>>&nbsp;&nbsp;&nbsp;<strong ><font><?=$value_oqqnop->ans_opt_question_name;?></font></strong>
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
																						<input class="ex5 hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" type="text" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" data-slider-min="<?=$value_opqn_qn->scoring_min_range;?>" data-slider-max="<?=$value_opqn_qn->scoring_max_range;?>" data-slider-step="<?=$value_opqn_qn->scoring_step_range;?>" data-slider-value="<?=$clone_answer_hide;?>"/>
																					</div>
																				</div>
																			</div>
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "Material") { ?>
																				<select class="form-control select2removed hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" id="materialAnswerTypeMainHide<?=$value_opqn_qn->opt_question_id;?>" onchange="materialSelected(this,'MainHide','<?=$value_opqn_qn->opt_question_id;?>')" style="width: 100%;" required>
																					<option value="">--- Select Form ---</option>
																					<?php
																						foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																					?>
																						<option value="<?=$value_oqqnop->ans_opt_question_name;?>" data-id="<?=$value_oqqnop->ans_opt_question_id;?>" <?=$value_oqqnop->ans_opt_question_name == $clone_answer_hide ? 'selected' : '';?>><?=$value_oqqnop->ans_opt_question_name;?></option>
																					<?php
																						}
																					?>
																				</select>
																				<div class="materialqtydiv mt-3" id="materialqtyDivMainHide<?=$value_opqn_qn->opt_question_id;?>" style="display: none;">
																					<button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'MainHide','<?=$value_opqn_qn->opt_question_id;?>')">Fetch Quantity</button>
																					<p class="material-qtylabel" id="materialQtyLabelMainHide<?=$value_opqn_qn->opt_question_id;?>"></p>
																				</div>
																				<?php if($value_opqn_qn->is_value) : ?>
																					<div class="mt-2">
																						<input type="text" name="is_value_hideq[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" placeholder="Material Value" value="<?=$value_opqn_qn->answer_object->is_value;?>" class="form-control" required>
																					</div>
																				<?php endif; ?>
																				
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "Image") { ?>
																				<div class="mt-3 ml-3">
																					<input type="hidden" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="<?=$clone_answer_hide;?>" class="audit_temp_image_cls" id="audit_temp_image_id<?=$value->fvf_main_field_id;?>_<?=$value_opqn_qn->opt_question_id;?>">
																					<input type="file" id="answer_file<?=$value->fvf_main_field_id;?>_<?=$value_opqn_qn->opt_question_id;?>" class="form-control" onchange="readImageUploadQues(this,'<?=$value->fvf_main_field_id;?>_<?=$value_opqn_qn->opt_question_id;?>');" <?=($value_opqn_qn->image_attachment_mandatory && empty($clone_answer_hide)) ? "required" : "";?>>
																					<img id="imagepreview<?=$value->fvf_main_field_id;?>_<?=$value_opqn_qn->opt_question_id;?>" src="<?=$value_opqn_qn->answer_object_hide->answer_type_image_url;?>" width="100" alt="" />
																				</div>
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

													
												</div>
											</div>
										</div>
									<?php
										}
									?>
								</div>

								<div id="cloneAppendDiv<?=$value_sec->fvf_section_id;?>" style="width: 100%;"></div>
								<!-- Repeat Question -->
								<?php if($value_sec->is_repeat_section):?>
									<div class="row col-md-12 ml-0">
										<button type="button" class="btn default" onclick="return repeatSection(this,<?=$value_sec->fvf_section_id;?>)"><i class="fa fa-plus mr-2"></i>Repeat Section</button>
									</div>
							   	<?php endif; ?>
								<!-- End -->

							</div>

							<?php
								}
							?>

							<?php if($is_signature == 1 && !$fvf_main_audit_id): ?>
							<div class="col-md-8 row">
								<label class="col-form-label">Auditor Signature</label>
								<div class="m-signature-pad">
					                <div class="m-signature-pad--body">
					                    <canvas id="signature-pad" class="signature-pad" width="700" height="250"></canvas>
					                    <input type="hidden" name="auditor_signature" id="auditor_signature" value="">
					                </div>
					                <button type="button" class="btn" id="clear_signature" style="float: right;">Clear</button>
					            </div>
							</div>
							<?php endif; ?>

						</div>

						<div class="m-portlet__foot m-portlet__foot--fit" style="margin-top: 2%;">
							<div class="m-form__actions">
								<div class="row">
									<div class="col-md-10 col-sm-12">
										<button type="Submit" class="btn m-btn--pill btn-primary btn-lg m-btn m-btn--custom" onclick="fnCheckRpnValue(event)">
											Clone Submit
										</button>
										<button type="button" class="btn m-btn--pill btn-secondary btn-lg m-btn m-btn--custom m-btn--label-accent" onclick="history.go(-1)">
											Cancel
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Question info view model -->
<div class="modal fade" id="infoModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding:10px;">
        <h5 class="modal-title">
          Question Info
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-scheduleview">
            <div class="infoModelData">
                <div class="mb-3">
                    <p><strong>Question : </strong><span class="infoQuestion"></span></p>
                    <p><strong>Info : </strong><span class="infoText"></span></p>
                    <p><strong>Info 2: </strong><span class="infoText2"></span></p>
                    <p><strong>Info 3: </strong><span class="infoText3"></span></p>
                </div>
                <div class="last_audit_data">
                </div>
            </div>
      	</div>
      </div>
    </div>
  </div>
</div>
<!-- End info model -->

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
    $(document).on('focus', '.m_datetimepicker_date',function(){
        $(this).datepicker({
            todayHighlight:true,
            autoclose:true
        })
    });
</script>

<script type="text/javascript">
	function checkboxchecked(thisa,id) {
		var id1 = ".checkboxquestion"+id;
		var data = $(thisa).parents('.question-ans-options').find(id1+':checked').map(function() {
			return this.value;
		}).get().join(',');
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalue"+id).val("");
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalue"+id).val(data);
	}
	function checkboxcheckedoptionquestion(thisa,id) {
		var id1 = ".checkboxquestionopquestion"+id;
		var data = $(thisa).parents('.question-ans-options').find(id1+':checked').map(function() {
			return this.value;
		}).get().join(',');
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn"+id).val("");
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn"+id).val(data);
	}
</script>
<script type="text/javascript">
    function readImageUploadQues(input,id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $(input).closest('div').find('#imagepreview'+id)
                    .attr('src', e.target.result)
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
    	uploadImageAjax(thisa,data,id);
    }

    function uploadImageAjax(thisa,data,id){
    	$.ajax({
		    url: site_url+"admin/web/formviaform/tempimage/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		      var data = JSON.parse(res);
		      $("#csrf_token_id").val(data.csrf_token);
		      $(thisa).closest('div').find("#audit_temp_image_id"+id).val(data.audit_temp_image);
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

	function drpdownOptionSelected(thiselement,question_id){

		fetchApiDataHideQuestion(thiselement,question_id); // auto fill answer
		
		/* Hide question*/
		var selected_option_id = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr("idname");
		if(selected_option_id){
			$(thiselement).parent().parent().find(".hide-questions-div"+question_id).hide();
			$(thiselement).parent().parent().find('.hide-questions-div'+question_id+' *').prop('disabled', true);
			$(thiselement).parent().parent().find("#hidequestiondiv"+selected_option_id).show();
			$(thiselement).parent().parent().find('#hidequestiondiv'+selected_option_id+' *').prop('disabled', false);
		}
		/* end hide question*/

		var workflow_type = $(thiselement).find("#dropdownAnswertype"+question_id).attr("rel");
		if(workflow_type == 4){
			workflowTypeOptionLevel(thiselement,question_id);
		}
	}

	function markAsNCchecked(thiselement,question_id){
		
		var select_element = $(thiselement).parent().parent();

		var nc_value = select_element.find('#is_nc_marked_id'+question_id).val();
		var workflow_type = $(thiselement).attr("rel");

		if(nc_value !=0){
			select_element.find("#NCmarkedDiv"+question_id).hide();
			select_element.find('#is_nc_marked_id'+question_id).val(0);
			select_element.find(".NCMarked"+question_id).removeClass("active-icon");
			return;
		}

		select_element.find('#is_nc_marked_id'+question_id).val(1);
		select_element.find(".NCMarked"+question_id).addClass("active-icon");

		if(!workflow_type || workflow_type==0){
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#target_date_div"+question_id).show();
			select_element.find("#task_res_div"+question_id).show();
			return;
		}

		//Workflow Logic

		if(workflow_type == 1){//Checksheet (Form) Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_res_divworkflow"+question_id).show();
			select_element.find("#target_date_div"+question_id).show();
			return;
		}

		if(workflow_type == 2){//Question Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_res_divworkflow"+question_id).show();
			select_element.find("#target_date_divworkflow"+question_id).show();
			return;
		}

		if(workflow_type == 3){//Question volunteer Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_responsiblitylist_divworkflow"+question_id).show();
			select_element.find("#target_date_divworkflow"+question_id).show();
			return;
		}

		if(workflow_type == 4){	//Option level Level Workflow 
			workflowTypeOptionLevel(thiselement,question_id);
			return;
		}
	}

	function workflowTypeOptionLevel(thiselement,question_id){
		var select_element = $(thiselement).parent().parent();
		var option_data_json = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr('jsonobject');
		var nc_value = select_element.find('#is_nc_marked_id'+question_id).val();
		if(option_data_json && nc_value !=0){
			var option_data = JSON.parse(option_data_json);
			var task_responsibility_name_workflow = option_data['task_responsibility_name_workflow'];
			var workflow_userids = option_data.workflow_userids;
			if(task_responsibility_name_workflow && workflow_userids){
				select_element.find("#task_res_divworkflow"+question_id).find('.responsibilityname_span').text(task_responsibility_name_workflow);
				select_element.find("#workflow_userids"+question_id).val(workflow_userids);
				select_element.find("#NCmarkedDiv"+question_id).show();
				select_element.find("#task_res_divworkflow"+question_id).show();
				select_element.find("#target_date_div"+question_id).show();
				select_element.find("#target_date_divworkflow"+question_id).hide();
				select_element.find("#task_res_div"+question_id).hide();
				return;
			}
			select_element.find("#workflow_userids"+question_id).val("");
			select_element.find("#workflow_type"+question_id).val("");
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#target_date_div"+question_id).show();
			select_element.find("#task_res_div"+question_id).show();
			select_element.find("#task_res_divworkflow"+question_id).hide();
			return;
		}
		return;
	}

	function answerRemarkClicked(thiselement,question_id){
		$(thiselement).parent().parent().find("#AnswerRemarkDiv"+question_id).toggle();
		$(thiselement).parent().parent().find(".AnswerRemarkAdd"+question_id).toggleClass("active-icon");
	}
	function isRNCMarked(thiselement,question_id){
		var select_element = $(thiselement).parent().parent();
		var rnc_value = select_element.find('#is_rnc_id'+question_id).val();
		if(rnc_value !=0){
			select_element.find('#is_rnc_id'+question_id).val(0);
			select_element.find(".RNCMarked"+question_id).removeClass("active-icon");
		}else{
			select_element.find('#is_rnc_id'+question_id).val(1);
			select_element.find(".RNCMarked"+question_id).addClass("active-icon");
		}
	}
	function markedAsImprovement(thiselement,question_id){
		var select_element = $(thiselement).parent().parent();
		var imp_value = select_element.find('#is_improvement_id'+question_id).val();
		if(imp_value !=0){
			select_element.find('#is_improvement_id'+question_id).val(0);
			select_element.find(".IMarked"+question_id).removeClass("active-icon");
		}else{
			select_element.find('#is_improvement_id'+question_id).val(1);
			select_element.find(".IMarked"+question_id).addClass("active-icon");
		}
	}

	function markedASNcHold(thiselement,question_id){
		var select_element = $(thiselement).parent().parent().parent();
		var nchold_value = select_element.find('#is_nc_hold'+question_id).val();
		if(nchold_value !=0){
			select_element.find('#is_nc_hold'+question_id).val(0);
			select_element.find(".NCHoldMarked"+question_id).removeClass("active-icon");
		}else{
			select_element.find('#is_nc_hold'+question_id).val(1);
			select_element.find(".NCHoldMarked"+question_id).addClass("active-icon");
		}
	}
	
	/*function imageIconClicked(thiselement,question_id){
		$("#imageAttacheDiv"+question_id).toggle();
		$(".ImageAddShow"+question_id).toggleClass("active-icon");
	}*/

	function apiDropdownChange(thiselement,question_id){
		var apioption_json = $('option:selected', thiselement).attr('api_parameters_object');
		if(apioption_json){
			var apidata = JSON.parse(apioption_json);
			var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
			for (var i = 0; i < apidata.length; i++) {
				htmlappend += "<p><strong>" + apidata[i].key + "</strong> : " + apidata[i].value + "</p>";
			}
			htmlappend +="</div>";
			$(thiselement).parent().parent().find(".apitype_labeldata"+question_id).html(htmlappend);
		}
	}

	function radioOptionSelected(thiselement,question_id) {
		var is_notok_flag = $(thiselement).attr("rel");
		var select_element = $(thiselement).closest(".question-ans-options");
		if(is_notok_flag && is_notok_flag !=0){
			select_element.find('#is_nc_marked_id'+question_id).val(1);
			select_element.find(".NCMarked"+question_id).addClass("active-icon");
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#target_date_div"+question_id).show();
			select_element.find("#task_res_div"+question_id).show();
			return;
		}
		select_element.find("#NCmarkedDiv"+question_id).hide();
		select_element.find('#is_nc_marked_id'+question_id).val(0);
		select_element.find(".NCMarked"+question_id).removeClass("active-icon");
		return;
	}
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

<!-- Material qty api -->
<script type="text/javascript">
	function materialSelected(thiselement,type,id){
		$(thiselement).parent().find("#materialqtyDiv"+type+id).show();
		$(thiselement).parent().find("#materialQtyLabel"+type+id).text("");
	}
	function fetchMaterialQty(thiselement,type,id){
		var material_id = $(thiselement).parent().parent().find("#materialAnswerType"+type+id).find(":selected").attr("data-id");
		if(material_id){
			$.ajax({
			    url: site_url+"admin/web/formviaform/findmaterialqty",
			    type: "GET",
			    data: {material_id:material_id},
			    success: function (res) {
			      	$(thiselement).parent().find("#materialQtyLabel"+type+id).text(res);
			    }
			});
		}
	}
</script>
<!-- End -->

<!-- Check is nc assigned -->
<script type="text/javascript">
	var is_single_nc = "<?=$other_data->is_single_nc;?>";
	var single_nc_fieldid = '<?=$single_nc_fieldid;?>';
	if(is_single_nc==1){
		$(document).on('submit',function(e){
		   
		   var alert_message = "You have not assign task for this audit.Please raise NC to perform this submission";
		   var workflow_type_nc = $("#workflow_type"+single_nc_fieldid).val();
		   var is_nc_marked_id_nc = $("#is_nc_marked_id"+single_nc_fieldid).val();

		   //var task_responsibility_id_nc = $("#select2-task_responsibility_id"+single_nc_fieldid+"-container").attr("title");
		   var task_responsibility_id_nc = $('#select-task_responsibility_id'+single_nc_fieldid).find(":selected").val();

		   if(workflow_type_nc == 1 || workflow_type_nc == 2 || workflow_type_nc == 4){
		   		if(is_nc_marked_id_nc ==0){
		   			alert(alert_message);
		   			e.preventDefault();
		   		}
		   }else{
		   		if(!task_responsibility_id_nc && task_responsibility_id_nc !='undefined'){
		   			alert(alert_message);
		   			e.preventDefault();
		   		}
		   }
		});
	}
</script>
<!-- End -->

<script type="text/javascript">
	var is_fvf_main_plant = "<?=$other_data->is_fvf_main_plant;?>";
	var is_fvf_main_area = "<?=$other_data->is_fvf_main_area;?>";
	var is_fvf_main_resource = "<?=$other_data->is_fvf_main_resource;?>";
	var is_fvf_main_subresource = "<?=$other_data->is_fvf_main_subresource;?>";
	var fvf_schedule_id = "<?=$fvf_schedule_id;?>";
	var form_id = "<?=$fvf_main_form_id;?>";
	var sitecount = "<?=$sitecount;?>";
	var plantlist = "<?=count($plantlist);?>";
	var selected_plant_id = '<?=$audit_data->plant_id;?>';
	var selected_area_id = '<?=$audit_data->area_id;?>';
	var selected_resource_id = '<?=$audit_data->resource_id;?>';
	var selected_subresource_id = '<?=$audit_data->subresource_id;?>';

	if(is_fvf_main_plant !=0){
		var trigger = "change";
		$("#infra_siteid").on("change",function(e){
			var site_id = $(this).val();
			$("#infra_plantid").empty();
			$("#infra_areaid").empty();
			plantlistInfra(site_id);
		}).trigger(trigger);

		function plantlistInfra(site_id){
			$.ajax({
                type: 'GET',
                url: site_url+"admin/web/formviaform/infra/plantlist",
                data : {site_id:site_id,form_id:form_id},
                dataType: "json",
                success: function (data){
                    var plants_dp = $("#infra_plantid");
                    plants_dp.empty();
                    
                    var plantcount = data.length;
                    if(plantcount != 1){
                    	plants_dp.append("<option value=\"\"></option>");
                    }

                    $.each(data, function(key, value) {
                    	var selected = "";
                    	if(selected_plant_id == value.plant_id){
                    		selected = "selected";
                    	}
                        plants_dp.append("<option value=\"" + value.plant_id + "\" "+selected+">" + value.plant_name + "</option>");
                    });
                    
                    if(is_fvf_main_area !=0 && (plantcount == 1 || selected_plant_id) ) {
                    	arealistInfra(selected_plant_id ?? data[0].plant_id);
                    }
                }
            });
		}
	}
	if(is_fvf_main_area !=0){
		var trigger = plantlist == 1 ? "change" : "none";
		$("#infra_plantid").on("change",function(e){
			var plant_id = $(this).val();
			$("#infra_areaid").empty();
			arealistInfra(plant_id);
		}).trigger(trigger);
		function arealistInfra(plant_id){
			$.ajax({
                type: 'GET',
                url: site_url+"admin/web/formviaform/infra/arealist",
                data : {plant_id:plant_id,form_id:form_id,fvf_schedule_id:fvf_schedule_id},
                dataType: "json",
                success: function (data){
                    var area_dp = $("#infra_areaid");
                    area_dp.empty();

                    var areacount = data.length;
                    if(typeof areacount !='undefined' && areacount != 1){
                    	area_dp.append("<option value=\"\"></option>");
                    }

                    $.each(data, function(key, value) {
                    	var selected = "";
                    	if(selected_area_id == value.department_id){
                    		selected = "selected";
                    	}
                        area_dp.append("<option value=\"" + value.department_id + "\" "+selected+">" + value.department_name + "</option>");
                    });

                    if(is_fvf_main_resource !=0 && typeof areacount !='undefined' && (areacount == 1 || selected_area_id) ){
                    	resourcelistInfra(selected_area_id ?? data[0].department_id);
                    }
                }
            });
		}
	}

	if(is_fvf_main_resource !=0){

		$("#infra_areaid").on("change",function(e){
			var area_id = $(this).val();
			$("#infra_resourceid").empty();
			resourcelistInfra(area_id);
		}).trigger("change");
		function resourcelistInfra(area_id){
			$.ajax({
                type: 'GET',
                url: site_url+"admin/web/formviaform/infra/resourcelist",
                data : {area_id:area_id,form_id:form_id,fvf_schedule_id:fvf_schedule_id},
                dataType: "json",
                success: function (data){
                    var resource_dp = $("#infra_resourceid");
                    resource_dp.empty();
                    var resourcecount = data.length;
                    if(resourcecount != 1){
                    	resource_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                    	var selected = "";
                    	if(selected_resource_id == value.resource_id){
                    		selected = "selected";
                    	}
                        resource_dp.append("<option value=\"" + value.resource_id + "\" "+selected+">" + value.resource_name + "</option>");
                    });

                    if(is_fvf_main_subresource !=0 && typeof resourcecount !='undefined' && ( resourcecount == 1 || selected_resource_id) ){
                    	subResourcelistInfra(selected_resource_id ?? data[0].resource_id);
                    }
                }
            });
		}

	}

	if(is_fvf_main_subresource !=0){

		$("#infra_resourceid").on("change",function(e){
			var resource_id = $(this).val();
			$("#infra_subresourceid").empty();
			subResourcelistInfra(resource_id);
		}).trigger("change");
		function subResourcelistInfra(resource_id){
			$.ajax({
                type: 'GET',
                url: site_url+"admin/web/formviaform/infra/subresourcelist",
                data : {resource_id:resource_id,form_id:form_id},
                dataType: "json",
                success: function (data){
                    var subresource_dp = $("#infra_subresourceid");
                    subresource_dp.empty();
                    var subresourcecount = data.length;
                    if(subresource_dp != 1){
                    	subresource_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                    	var selected = "";
                    	if(selected_subresource_id == value.subresource_id){
                    		selected = "selected";
                    	}
                        subresource_dp.append("<option value=\"" + value.subresource_id + "\" "+selected+">" + value.subresource_name + "</option>");
                    });
                }
            });
		}

	}

</script>

<script type="text/javascript">
	var cloneId = 1;
	function repeatSection(thisa,section_id){
		var clone = $("#sectionQuestionId"+section_id).clone();
		clone.find("input:text").val("");
		clone.find("input:file").val("");
		clone.find("input:checkbox").prop("checked","");
		clone.find("input:radio").prop("checked","");
		clone.find(".question-ans-options > div > img").removeAttr("src");
		clone.find(".audit_temp_image_cls").val("");
		var names = clone.find('[name*="["]');
		$(clone).find(".hide-questions-div-section"+section_id).hide();
	 	clone.find('[name*="["]').attr('name', function (index, attr) {
 			if(attr){
 				var split = attr.split("-");
 				if(typeof split[1] !='undefined'){
		 			var split2 = split[1].substring(1);
		 			return form_value = split[0]+"-"+cloneId+split2;
 				}
 			}
		});
		/*var name_radio = clone.find('input[type=radio]').attr("name");
	 	if(name_radio){
		 	name_radio_ex = name_radio.split('[');
			strFile = name_radio_ex[name_radio_ex.length-1];
			name_radio_ex[name_radio_ex.length-1] = cloneId+']';
			var name_radio_new = name_radio_ex.join('[');
		 	clone.find('input[type=radio]').attr('name',name_radio_new);
	 	}*/
	 	cloneId++;
		clone.appendTo('#cloneAppendDiv'+section_id);
	}
</script>

<script type="text/javascript">
	
	function fetchApiDataHideQuestion(thiselement,question_id){
		
		var ingredientQn = 15587;
		if(ingredientQn != question_id){
			return;
		}

		var drpAnswer = $(thiselement).val();
		var drpAnswerId = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr("idname");

		$.ajax({
            type: 'GET',
            url: site_url+"admin/web/formviaform/auto-answer/hide-question",
            data : {question_id:question_id,drpAnswer:drpAnswer,drpAnswerId:drpAnswerId},
            dataType: "json",
            success: function (data){
                var batchNumberQn = data.batchNoId;
                var expiryDateQn = data.expDateId;
                var weightId = data.weightId;
                var temperatureId = data.temperatureId;
                $(thiselement).parent().find(".hideanswer"+ingredientQn+'-'+batchNumberQn).val(data.batch_no);
                $(thiselement).parent().find(".hideanswer"+ingredientQn+'-'+expiryDateQn).val(data.expiry_date);
                $(thiselement).parent().find(".hideanswer"+ingredientQn+'-'+weightId).val(data.weight);
                $(thiselement).parent().find(".hideanswer"+ingredientQn+'-'+temperatureId).val(data.temprature);
            }
        });
	}
</script>

<script type="text/javascript">
	function fnCheckRpnValue(event){
		if($("#fvfAuditForm").valid()){
			var is_hira_checksheet = "<?=$other_data->is_hira_checksheet;?>";
			if(is_hira_checksheet == 1){
				var rpn_qtn = '<?=json_encode($rpn_qtn);?>';
				var rpn_qtn_ar = JSON.parse(rpn_qtn);
				var rpn_value = 1;
				rpn_qtn_ar.forEach(function(element,index){
					var answer_drp = $("#dropdownAnswertype"+element+" option:selected").val();
					if(answer_drp){
						rpn_value = parseInt(answer_drp) * parseInt(rpn_value);
					}
				});
				var rpn_confirm = confirm("Your RPN value is "+rpn_value+". Do you wish to continue? (Fill decision matrix if value is >= 12)");
				if (!rpn_confirm) {
					event.preventDefault();
				}
			}
		}
	}
</script>

<script type="text/javascript">
	$(document).on('click', '.infoIcon', function(e){
		var question_id = $(this).attr("rel");
		if(question_id){
			$.ajax({
	            type: 'GET',
	            url: site_url+"admin/web/formviaform/webaudit/mainform/question-info",
	            data : {question_id:question_id},
	            dataType: "json",
	            success: function (data){
	            	if(!data){
	            		return false;
	            	}
	            	var audit_data_ex = data.last_audits;
	            	if(audit_data_ex){
	            		var audit_html = "";
		                audit_html +=`
							<p><strong>Last Audits</strong></p>
							<table class="table table-bordered table-responsive">
							<tr>
								<th>Date</th>
								<th>Answer</th>
							</tr>`;
						audit_data_ex.forEach(function(element,index){
							audit_html += `<tr>
								<td>${element.created_at}</td>
								<td style='word-break: break-all;'>${element.answer}</td>
								</tr>`;
						});
						audit_html += `</table>`;
						$(".last_audit_data").html(audit_html);
	            	}

					$(".infoText").html(data.fvf_main_field_info);
					$(".infoText2").html(data.fvf_main_field_info2);
					$(".infoText3").html(data.fvf_main_field_info3);
					$(".infoQuestion").html(data.fvf_main_field_name);
			        $('#infoModel').modal('toggle');
	            }
	        });
		}
	});
</script>

<script type="text/javascript">
	function cloneNumberValue(question_id){
		var clone = $(".answer_number_field_"+question_id).first().clone();
		clone.find("input:number").val("");
		clone.appendTo('#AnswerNumberFieldDiv'+question_id);
	}
	function checkNumberRange(thisa,range_object){
		var current_val = $(thisa).val();
		$(thisa).attr('style', 'border-color:lightgray !important');
		if(range_object.is_number_range && (current_val < range_object.number_min_range || current_val > range_object.number_max_range) ){
			$(thisa).attr('style', 'border-color:red !important');
		}
	}
</script>

<script type="text/javascript">
	
	var cam_stream;
	var question_id_webcam;
	var webcam_type;
	var thiswebcam;

	$('document').ready(function() {
		
		$(document).on('click','.openWebCam',function(e){

			$('#livestream_scanner').modal('show');
			question_id_webcam = $(this).attr("rel");
			webcam_type = $(this).attr('data-rel');
			thiswebcam = this;

			/* Webcamera start code */
			var video = document.getElementById("videoElement");
			var mediaDevices = navigator.mediaDevices;
			video.muted = true;
			mediaDevices.getUserMedia({
				video: true,
				audio: true,
			})
			.then((stream) => {
				video.srcObject = stream;
				video.addEventListener("loadedmetadata", () => {
					video.play();
				});
				cam_stream = video;
			})
			.catch(alert);
			/* End webcam*/

		});

		var base64_image;
		var snap_image;
		$("#btn-capture").on("click",function(){
			var canvas = document.getElementById("canvas");
			var ctx = capture.getContext( '2d' );
			var img = new Image();
			ctx.drawImage( cam_stream, 0, 0, capture.width, capture.height );
			img.src		= capture.toDataURL( "image/png" );
			img.width	= 250;
			base64_image = img.src;
			snap_image = img;
			var image_asfile = base64ImageToBlob(base64_image);
	  		var data = new FormData();
		    data.append('answer_image', image_asfile);
		    data.append('csrf_token', $("#csrf_token_id").val());
	    	uploadImageAjax(thiswebcam,data,question_id_webcam);
	    	$(thiswebcam).closest('div').find("#answer_file"+question_id_webcam).prop('required',false);
	    	
	    	var preview_img = $('<img>',{
	    		src:snap_image.src,
	    		style:'margin-right:2px;width:150px'
	    	});
	    	$(thiswebcam).closest('div').find(".imagepreviewdiv"+question_id_webcam).prepend(preview_img);

	    	if(webcam_type == 'multiple_image'){
	    		cloneMultiImageDiv(question_id_webcam);
	    	}else{
	    		cloneAnswerImageDiv(question_id_webcam);
	    	}
	    	closeWebCamera();
		});

	  	/*$("#btn-capture").on("click",function(){
			var ctx = capture.getContext( '2d' );
			var img = new Image();
			ctx.drawImage( cam_stream, 0, 0, capture.width, capture.height );
			img.src		= capture.toDataURL( "image/png" );
			img.width	= 240;
			base64_image = img.src;
			snap_image = img;
		});*/
	  	
	  	$(".upload_webcam_image").click(function(e){
	  		var image_asfile = base64ImageToBlob(base64_image);
	  		var data = new FormData();
		    data.append('answer_image', image_asfile);
		    data.append('csrf_token', $("#csrf_token_id").val());
	    	uploadImageAjax(thiswebcam,data,question_id_webcam);
	    	$(thiswebcam).closest('div').find("#imagepreview"+question_id_webcam).attr('src', snap_image.src).width(100).height(100);
	    	closeWebCamera();
	  	});

		$(".close_webcam").on("click",function(){
			closeWebCamera();
		});

		function closeWebCamera(){
			cam_stream.srcObject.getTracks().forEach(function(track) {
			  track.stop();
			});
			$("#livestream_scanner").modal('hide');
		}

	});

	function base64ImageToBlob(str) {
	  var pos = str.indexOf(';base64,');
	  var type = str.substring(5, pos);
	  var b64 = str.substr(pos + 8);
	  var imageContent = atob(b64);
	  var buffer = new ArrayBuffer(imageContent.length);
	  var view = new Uint8Array(buffer);
	  for(var n = 0; n < imageContent.length; n++) {
	    view[n] = imageContent.charCodeAt(n);
	  }
	  //return new Blob([buffer], { type: type });
	  return new File([buffer], 'camera.png', {type:type});
	}

</script>

<script type="text/javascript">
	var cloneIdM = 0;
	function cloneMultiImageDiv(question_id) {
		var clone = $(".MultipleImageDiv"+question_id).last().clone();
		clone.find("input").val("");
		clone.find("img").attr("src","");
		clone.appendTo('.multiImageClone'+question_id);
	}
	function cloneAnswerImageDiv(question_id){
		var clone = $(".AnswerImageDiv"+question_id).last().clone();
		clone.find("input").val("");
		clone.find("img").attr("src","");
		clone.appendTo('.answerImageClone'+question_id);
	}
</script>
<script type="text/javascript">
	function imgRadioClicked(thisa,id){
		$(thisa).prev().attr('checked',true);
		var thisb = $(thisa).prev();
		radioOptionSelected(thisb,id);
	}
</script>
<!-- select2removed to select2 DynamicSelect -->

