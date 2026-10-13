<?php 
//$user_role = $this->input->get('user_role');
//$company_id = $this->input->get('company_id'); 
$user_role = $userole;
$company_id = $companyId; 
$user_id = $userId; 

$module_id = $moduleId;
$fvf_main_field_id_is_dir = "";
?>
<?php $this->load->view("layout/header_open_url");?>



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
	.closeiconimage{
	    position: absolute;
	    font-size: 20px;
	    cursor: pointer;
	}
	.slider{
		width: 100% !important;
	}
	.repeatSecBorder{
		border: 1px solid lightgrey;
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
    .img-delete-icon{
    	border: 1px solid grey;
	    vertical-align: top;
	    padding: 4px;
	    cursor: pointer;
    }
    .question-info-critical > li{
    	color: red;
    }
    .repeatCount{
    	background: red;
	    padding: 5px 10px;
	    border-radius: 50%;
    }
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;"><?=$other_data->fvf_main_form_name;?></strong>
			</div>

			<div class="mb-3">
				<?php
				  	$percentage = (($other_data->count_questions_audited / $other_data->count_questions_total) * 100);
				?>
				<div class="progress" style="height: 2rem;">
					<div class="progress-bar m--bg-success progress-bar-striped" role="progressbar" style="width: <?=$percentage > 0 ? $percentage : 10;?>%;font-size: 14px;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"><?=$other_data->count_questions_audited;?> Out of <?=$other_data->count_questions_total;?></div>
				</div>
			</div>

			<!-- <div class="m-portlet m-portlet--tab">
				<?php $this->load->view("layout/flash_messages"); ?>
	        	<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/web/formviaform/main/audit/insert_excel"  enctype="multipart/form-data">
	                <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
	                <div class="m-portlet__body">
	                    <div class="col-12 row">
	                        <div class="form-group m-form__group col-md-4" style="padding-bottom: 0">
	                            <input type="file" name="audit_excel_file" class="form-control" accept=".xlsx, .xls">
	                        </div>
	                        <div class="col-4">
	                            <button type="Submit" class="btn btn-success">
	                                Conduct Audit Through Excel
	                            </button>
	                        </div>
	                    </div>
	                </div>
	            </form>
	        </div> -->

	        <?php $this->load->view("layout/flash_messages"); ?>
	        
			<div class="m-portlet m-portlet--tab">

				<form class="m-form m-form--fit m-form--label-align-right" method="post" id="fvfAuditForm" action="<?=site_url();?>admin/web/formviaform/main/openurl/store">

					<input type="hidden" id="csrf_token_id" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?=$this->security->get_csrf_hash();?>" />
					
					<input type="hidden" id="company_id" name="company_id" value="<?=$company_id;?>" />
                    <input type="hidden" id="user_id" name="user_id" value="<?=$user_id;?>" />
                     <input type="hidden" id="module_id" name="module_id" value="<?=$module_id;?>" />
					<input type="hidden" name="fvf_main_form_id" value="<?=$other_data->fvf_main_form_id;?>">
					<input type="hidden" name="fvf_section_id_audit" value="<?=$fvf_section_id_audit;?>">
					<input type="hidden" name="fvf_main_audit_id" value="<?=$fvf_main_audit_id;?>">
					<input type="hidden" name="fvf_schedule_id" value="<?=$fvf_schedule_id;?>">

					<!-- Alarm Closure -->
					<input type="hidden" name="alarm_notification_id" value="<?=$alarm_notification_id;?>">
					<input type="hidden" name="alarm_type" value="<?=$alarm_type;?>">
					<input type="hidden" name="closure_module_id" value="<?=$closure_module_id;?>">
					<!-- end -->

					<!--  NC form -->
					<input type="hidden" name="nc_id" value="<?=$nc_id;?>">
					<!--  end  -->

					<input type="hidden" name="audit_duration" value="<?=time();?>">

					<input type="hidden" name="form_unique_number" value="<?=$form_unique_number;?>">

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
												<option value="<?=$value->site_id;?>" <?=$sitecount == 1 ? "selected" : "";?>><?=$value->site_name;?></option>
											<?php }?>
										</select>
									</div>
								<?php endif;?>
								<?php if($other_data->is_fvf_main_plant):?>
									<div class="form-group col-md-4 mt-3">
										<label><?=$other_data->infra_label->plant;?></label>
										<select class="form-control DynamicSelect" name="plant_id" id="infra_plantid" required>
											<?php foreach ($plantlist as $key => $value) { ?>
												<option value="<?=$value->plant_id;?>"><?=$value->plant_name;?></option>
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
												<option value="<?=$value->department_id;?>"><?=$value->department_name;?></option>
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
												<option value="<?=$value->resource_id;?>" <?=(!empty($location_id) && $location_id == $value->resource_id ? 'selected' : '');?> ><?=$value->resource_name;?></option>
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
												<option value="<?=$value->subresource_id;?>"><?=$value->subresource_name;?></option>
											<?php }?>

										</select>
									</div>
								<?php endif;?>
								<?php if($other_data->is_fvf_main_proxydate):?>
									<div class="form-group col-md-4 mt-3">
										<input type="hidden" name="proxydate_question" value="<?=$other_data->fvf_main_proxydate_question;?>">
										<label><?=$other_data->fvf_main_proxydate_question ? $other_data->fvf_main_proxydate_question : 'Date';?></label>
										<input type="date" name="proxy_date" class="form-control" value="">
									</div>
								<?php endif;?>
							</div>
						</div>

						<div class="totalscorediv col-md-12 mt-2" style="text-align:right;">
							<strong style="font-size: 17px;">Total Score : <span id="totalscorevalue"></span></strong>
						</div>

						<div class="col-md-12" style="margin-top: 1%;">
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
										if($value_sec->is_repeat_section):
										$repeat_label = !empty($value_sec->is_repeat_label)?$value_sec->is_repeat_label:'Repeat Section';
									?>
										<span class="mb-1"><?=$repeat_label;?> : <span class="repeatCountNumber<?=$value_sec->fvf_section_id;?> repeatCount">1</span></span>
									<?php endif;?>

									<?php
										foreach ($value_sec->question_data as $key => $value) {
											$numberid = $key+1;
											if($value->is_rpn_question){
												$rpn_qtn[] = $value->fvf_main_field_id;
											}
									?>
										<input type="hidden" name="fvf_section_name[<?=$value_sec->fvf_section_id;?>]" value="<?=$value_sec->fvf_section_name;?>">
										<input type="hidden" name="fvf_section_id[<?=$value_sec->fvf_section_id;?>]" class="fvf_section_id_class" value="<?=$value_sec->fvf_section_id;?>">
										<input type="hidden" name="fvf_main_field_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="fvf_main_field_id_class" value="<?=$value->fvf_main_field_id;?>">
										<input type="hidden" name="fvf_main_field_name[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value->fvf_main_field_name;?>">
										<input type="hidden" name="fvf_main_field_type[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value->fvf_main_field_type;?>"> 

										<div class="<?=$columnstyle;?> audit-question-div mt-1">
											<div class="form-group m-form__group row">
												<div class="question-div">
													<div class="question-name">
														<label class="form-label" style="width: 100%;text-align: left;">
															<strong><?=$numberid;?>:&nbsp;<?=$value->fvf_main_field_name;?></strong>
															<?php if($value->is_info_icon):?>
																<i class="fa fa-info-circle infoIcon" data-rel="<?=$value->is_critical_point_mapping;?>" rel="<?=$value->fvf_main_field_id;?>"></i>
															<?php endif;?>
														</label>

														<?php if($value->is_info_display_view):?>
															<div class="info-div ml-3">
																<ul class="question-info <?=$value->is_critical_point_mapping ? 'question-info-critical' : '';?>">
																	<?php if($value->fvf_main_field_info):?>
																	<li><?=$value->fvf_main_field_info;?></li>
																	<?php endif;?>
																	<?php if($value->fvf_main_field_info2):?>
																	<li><?=$value->fvf_main_field_info2;?></li>
																	<?php endif;?>
																	<?php if($value->fvf_main_field_info3):?>
																	<li><?=$value->fvf_main_field_info3;?></li>
																	<?php endif;?>
																	<?php if($value->fvf_main_field_info4):?>
																	<li><?=$value->fvf_main_field_info4;?></li>
																	<?php endif;?>
																	<?php if($value->fvf_main_field_info5):?>
																	<li><?=$value->fvf_main_field_info5;?></li>
																	<?php endif;?>
																</ul>
															</div>
														<?php endif;?>
														<?php if($value->planned_value):?>
															<label class="col-md-12">Planned Value : <?=$value->planned_value;?></label>
														<?php endif;?>
													</div>

													<div class="question-ans-options ml-3">

														<?php if($value->fvf_main_field_type == "Textbox") { ?>
															<input type="text" id = "Textbox<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="" class="form-control" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Email") { ?>
															<input type="email" id="emailId<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="" class="form-control" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "QrBarCode") { ?>
															<input type="text" id="QrBarCodeid<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="" class="form-control" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Number") { ?>

															  <?php if($value->planned_value) { ?>
															  
															  <input type="number" id="numberidv<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="" class="form-control" onkeyup="return checkNumberRangedata(this,{is_number_range:<?=$value->is_number_range;?>,number_min_range:<?=$value->plan_minimim;?>,number_max_range:<?=$value->plan_maximum;?>,question_id:<?=$value->fvf_main_field_id;?>,is_nc_flag:<?=$value->is_nc_flag;?>, planned_value:<?= $value->planned_value; ?>, displayIngreaterEqual:<?= $value->displayIngreaterEqual; ?>,displayInlesserEqual:<?= $value->displayInlesserEqual; ?>})" required>
														      
														      <?php } else { ?>

														      <input type="number" id="numberidv<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="" class="form-control" onkeyup="return checkNumberRange(this,{is_number_range:<?=$value->is_number_range;?>,number_min_range:<?=$value->number_min_range;?>,number_max_range:<?=$value->number_max_range;?>,question_id:<?=$value->fvf_main_field_id;?>,is_nc_flag:<?=$value->is_nc_flag;?>})" required>

														      <?php } ?>

														<?php } ?> 

														<?php if($value->fvf_main_field_type == "Date") { ?>
															<input type="date" id="dateId<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="" class="form-control" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "DateTime") { ?>
															<input type="text" id="dateTimeId<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="" class="form-control m_datetimepicker_datetime" required>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Dropdown") { ?>
															<select class="form-control select2removed" id="dropdownAnswertype<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" onchange="return drpdownOptionSelected(this,'<?=$value->fvf_main_field_id;?>')" required>
																<option value="">--- Select Form ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" idname="<?=$value_op->fvf_main_field_option_id;?>" jsonobject='<?=json_encode($value_op);?>'><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Resource") { ?>
															<select class="form-control select2removed" id="resourceAnswertype<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" required>
																<option value="">--- Select Resource ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>"><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "User") { ?>
															<select class="form-control select2removed" id="userAnswertype<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" required>
																<option value="">--- Select Resource ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>"><?=$value_op->fvf_main_field_option_name;?></option>
																<?php
																	}
																?>
															</select>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Material") { ?>
															<select class="form-control select2removed" id="materialAnswertype<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="materialAnswerTypeMain<?=$value->fvf_main_field_id;?>" onchange="materialSelected(this,'Main','<?=$value->fvf_main_field_id;?>')" required>
																<option value="">--- Select Resource ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" data-id="<?=$value_op->fvf_main_field_option_id;?>"><?=$value_op->fvf_main_field_option_name;?></option>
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
																	<input type="text" name="is_value[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" placeholder="Material Value" value="" class="form-control" required>
																</div>
															<?php endif; ?>

														<?php } ?>

														<?php if($value->fvf_main_field_type == "Api") { ?>
															<select class="form-control select2removed" id="apiAnswertype<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" onchange="return apiDropdownChange(this,'<?=$value->fvf_main_field_id;?>')" required>
																<option value="">--- Select Value ---</option>
																<?php
																	foreach ($value->field_options as $key_op => $value_op) {
																?>
																	<option value="<?=$value_op->fvf_main_field_option_name;?>" api_parameters_object='<?=json_encode($value_op->api_parameters_object);?>'><?=$value_op->fvf_main_field_option_name;?></option>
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
																  border: 2px solid black;
																}
																/* CHECKED STYLES */
																.radi_ans > [type=radio]:checked + img {
																  outline: 2px solid #f00;
																  padding: 2px;
																}
															</style>

															<div class="col-md-12 row">

																<?php if($value->radio_viewtype == 1):?>
																<style type="text/css">
																	.radio-view-button > input[type="radio"] {
																	  display: none !important; /* Hide the default radio button */
																	}
																	.radio-view-button {
																	  display: inline-block;
																	  padding: 10px 20px;
																	  background-color: #eee;
																	  border: 1px solid #ccc;
																	  cursor: pointer;
																	  width: 100%;
																	  text-align: center;
																	}
																	.radio-view-button > input[type="radio"]:checked + label {
																	  background-color: #ccc;
																	}
																</style>
															<?php endif;?>
															<?php
																foreach ($value->field_options as $key_op => $value_op) {
															?>
																<div class="col-md-2 col-sm-12 radio-img-div  <?=$value->radio_viewtype == 1 ? 'col-md-12' : '';?>">
																	<?php if($value_op->fvf_main_field_option_image):?>
																		<label class="radi_ans">
																		  <input class="img-radio" type="radio" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value_op->fvf_main_field_option_name;?>" rel="<?=$value_op->is_notok_flag;?>" data-rel="<?=$value->workflow_type;?>" class="img-radio">
																		  <?php 
                                                                                  $a = str_replace('#', '', $value_op->is_color_flag);
                                                                                  
                                                                             ?>
																		  <img id="<?php echo 'color_code_'.$value->fvf_main_field_id.'_'.$value_op->enable_color_code_flag.'_'.$a; ?>"  onclick="imgRadioClicked(this,<?=$value->fvf_main_field_id;?>,'<?=$value_op->enable_color_code_flag;?>','<?=$value_op->is_color_flag;?>', '<?= $a ?>' )" width="100" height="100" src="<?=$value_op->fvf_main_field_option_image;?>" alt="<?=$value_op->fvf_main_field_option_name;?>">
																		</label>
																	<?php else:?>

																		<?php
																			if(in_array($value_op->fvf_main_field_option_name,["OK","Ok"])):
																				$accessKey = 'z';
																			elseif(in_array($value_op->fvf_main_field_option_name,["NOTOK","NOT OK","NotOk"])):
																				$accessKey = 'x';
																			else:
																				$accessKey = 'c';
																			endif;
																			$onselect_submit = "";
																			if($value->is_submit_onselect):
																				$onselect_submit = 'onchange="this.form.submit()"';
																			endif;
																		?>

																		<label class="radi_ans <?=$value->radio_viewtype == 1 ? 'radio-view-button' : '';?>">
																			<?php 
                                                                                  $a = str_replace('#', '', $value_op->is_color_flag);
                                                                                  
                                                                             ?>  
																			<input <?=$onselect_submit;?> class="radioId<?=$value->fvf_main_field_id;?>" accesskey="<?=$accessKey;?>" type="radio" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="<?=$value_op->fvf_main_field_option_name;?>" rel="<?=$value_op->is_notok_flag;?>" data-rel="<?=$value->workflow_type;?>" onchange="return radioOptionSelected(this,'<?=$value->fvf_main_field_id;?>','<?=$value_op->enable_color_code_flag;?>','<?=$value_op->is_color_flag;?>', '<?= $a ?>')" remarkcheck="<?=$value_op->is_option_remark_required;?>" style="width: 15px;height: 15px;" required>
																			
																			<span id="<?php echo 'color_code_'.$value->fvf_main_field_id.'_'.$value_op->enable_color_code_flag.'_'.$a; ?>"><?=$value_op->fvf_main_field_option_name;?></span>
																		</label>
																	<?php endif;?>
																</div>
															<?php
																}
															?>
															</div>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Checkbox") { ?>
															<input type="hidden" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="checkboxquestionvalue<?=$value->fvf_main_field_id;?>" value="">
															<?php
																foreach ($value->field_options as $key_op => $value_op) {
															?>
																<div class="" style="display: block;width: 100%;">
																	<input type="checkbox"  value="<?=$value_op->fvf_main_field_option_name;?>" style="width: 20px; height: 20px;" class="checkboxquestion<?=$value->fvf_main_field_id;?>" onclick="checkboxchecked(this,<?=$value->fvf_main_field_id;?>)">&nbsp;&nbsp;&nbsp;<strong ><font><?=$value_op->fvf_main_field_option_name;?></font></strong>
																</div>
															<?php
																}
															?>
														<?php } ?>

														<?php
															if($value->fvf_main_field_type =='Scoring') {
																//check if question of range exist in form #vipin@09May2023
																$is_range = 1;
																$range_que[] = $value->fvf_main_field_id;
														?>
														<div class="mt-3">
															<div class="border-top-0">
																<div class="range_sliderdiv">
																	<input class="ex5" id="vrange_slider<?=$value->fvf_main_field_id;?>" type="text" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" data-slider-min="<?=$value->scoring_min_range;?>" data-slider-max="<?=$value->scoring_max_range;?>" data-slider-step="<?=$value->scoring_step_range;?>" data-slider-value="0" onchange="return rangeslidervalue(this)"/>
																	<div id="slider-error<?=$value->fvf_main_field_id;?>" style="display: none; color: red;">Please select a value</div>
																</div>
															</div>
														</div>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Attachment") { ?>
														<div class="mt-3 ml-3">
															<input type="hidden" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" value="" id="audit_temp_file_id<?=$value->fvf_main_field_id;?>">
															<input type="file" name="answer_attachment[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="answer_attachment_file<?=$value->fvf_main_field_id;?>" class="form-control" onchange="readFileUploadQues(this,'<?=$value->fvf_main_field_id;?>');">
														</div>
														<?php } ?>

														<?php if($value->fvf_main_field_type == "Linked") { ?>
															<select class="form-control select2removed" id="linkedAnswertype<?=$value->fvf_main_field_id;?>" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" required>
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

														<?php if($value->fvf_main_field_type == "MultipleImage") { ?>
														<div class="mt-3 ml-3 ">
															<label class="form-label" style="width:100%;">Answer</label>
															<div class="multiImageClone<?=$value->fvf_main_field_id;?>">
																<div class="MultipleImageDiv<?=$value->fvf_main_field_id;?> mb-4">
																	<input type="hidden" name="answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][]" value="" id="audit_temp_image_id<?=$value->fvf_main_field_id;?>">
																	<input type="file" name="answer_multi_image[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="answer_file<?=$value->fvf_main_field_id;?>" class="form-control" onchange="readImageUploadQues(this,'<?=$value->fvf_main_field_id;?>');" style="width: 90%;float: left;">  
																	<i class="fa fa-camera ml-2" onclick="fnStartCamera(this,'<?=$value->fvf_main_field_id;?>')" style="font-size:30px;"></i>
																	<div class="imagepreviewdiv<?=$value->fvf_main_field_id;?>"></div>
																</div>
																<!-- Camera -->
																<div class="cameraDiv<?=$value->fvf_main_field_id;?> col-md-12 p-0" style="display:none;">
																	<div class="cameraView col-md-4 pl-0">
																		<video id="video<?=$value->fvf_main_field_id;?>" width="320" height="240" style="border:2px solid lightgrey;padding: 5px;" autoplay></video>
																		<button type="button" class="btn btn-default" onclick="fnCapureImage(this,'<?=$value->fvf_main_field_id;?>')" accesskey="a">Capture</button>
																		<!-- <button type="button" class="btn btn-primary" onclick="fnUploadCapturedImages(this,'<?=$value->fvf_main_field_id;?>')">Upload All</button> -->
																	</div>
																	<div class="canvasView col-md-8">
																		<canvas id="capture<?=$value->fvf_main_field_id;?>" width="500" height="300" style="display: none;"></canvas>
																		<div class="cameraImagePreview<?=$value->fvf_main_field_id;?>" style="flex-wrap: wrap;display: inline-flex;"></div>
																	</div>
																</div>
																<!-- End -->
															</div>
														</div>
														<?php } ?>

														<!-- External icons -->
														<!-- External icons -->
														<?php if($value->show_external_view_flag || $value->workflow_type) { ?>
														<div class="answer-extra-options">
										                    <input id="is_nc_marked_id<?=$value->fvf_main_field_id;?>" name="is_nc_marked[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="0">
										                    <input id="is_rnc_id<?=$value->fvf_main_field_id;?>" name="is_rnc[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="0">
										                    <input id="is_improvement_id<?=$value->fvf_main_field_id;?>" name="is_improvement[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="0">
										                    <input id="is_nc_hold<?=$value->fvf_main_field_id;?>" name="is_nc_hold[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="0">
										                    <input id="workflow_userids<?=$value->fvf_main_field_id;?>" name="workflow_userids[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="">
										                    <input id="workflow_type<?=$value->fvf_main_field_id;?>" name="workflow_type[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="">
										                    <input id="workflow_target_date<?=$value->fvf_main_field_id;?>" name="workflow_target_date[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="">
										                    <input id="workflow_ncform_id<?=$value->fvf_main_field_id;?>" name="workflow_ncform_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="">
										                    <input id="is_na_id<?=$value->fvf_main_field_id;?>" name="is_na[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" type="hidden" value="0">
										                    <!-- Added Condition on is_answer_remark_required #vipin@26Apr2023 -->
										                    <div class="question-flags-icons">
										                    	<?php if($value->is_answer_remark): ?>
																	<i class="fa fa-pencil icon-flag AnswerRemarkAdd<?=$value->fvf_main_field_id;?>" onclick="return answerRemarkClicked(this,'<?=$value->fvf_main_field_id;?>',<?=($value->field_options[0]->is_option_remark_required || $value->is_answer_remark_required) ? 'false' : 'true';?>)"></i>
																<?php endif;?> 
																<?php if($value->is_nc_flag): 
																	$single_nc_fieldid = $other_data->is_single_nc ? $value->fvf_main_field_id : "";
																?>
																	<span class="icon-flag NCMarked<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNCchecked(this,'<?=$value->fvf_main_field_id;?>')"><?=$value->fvf_main_field_nc_name;?></span>
																<?php endif;?>
																<?php if($value->is_improvement): ?>
																	<span class="icon-flag IMarked<?=$value->fvf_main_field_id;?>" onclick="return markedAsImprovement(this,'<?=$value->fvf_main_field_id;?>')">I</span>
																<?php endif; ?>
																<?php if($value->is_rnc): ?>
																	<span class="icon-flag RNCMarked<?=$value->fvf_main_field_id;?>" onclick="return isRNCMarked(this,'<?=$value->fvf_main_field_id;?>')">RNC</span>
																<?php endif; ?>
																<?php if($value->is_na): ?>
																	<span class="icon-flag NAMarked<?=$value->fvf_main_field_id;?>" onclick="return isNAMarked(this,'<?=$value->fvf_main_field_id;?>')">NA</span>
																<?php endif; ?>
															</div>
															<div id="AnswerNumberDiv<?=$value->fvf_main_field_id;?>" class="mt-3 ml-3" style="display: <?=$value->is_number_value ? 'block' : 'none';?>;">
																<label class="form-label">Number Value</label>
																<div id="AnswerNumberFieldDiv<?=$value->fvf_main_field_id;?>">
																	<input type="number" name="answer_number_value[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][]" class="form-control answer_number_field_<?=$value->fvf_main_field_id;?> mb-2" />
																</div>
																<button type="button" class="btn btn-primary mt-2" onclick="cloneNumberValue(<?=$value->fvf_main_field_id;?>)">Add new</button>
															</div>
															
															<div id="AnswerRemarkDiv<?=$value->fvf_main_field_id;?>" class="mt-3 ml-3" style="display: <?=($value->field_options[0]->is_option_remark_required || $value->is_answer_remark_required) ? '' : 'none';?>;">
																<!-- <textarea name="answer_remark[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control" <?=$value->is_answer_remark_required ? 'required' : '';?>></textarea> -->

																<label class="form-label">Remark</label>
																<textarea id="answer_remark<?=$value->fvf_main_field_id;?>" name="answer_remark[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control" <?=($value->field_options[0]->is_option_remark_required || $value->is_answer_remark_required) ? 'required' : '';?>></textarea>
																<input type="button" name="Clear" class="btn btn-alert mt-2" value="Clear" onclick="return isRemarkClear(this,'<?=$value->fvf_main_field_id;?>')">
																<!-- <span  onclick="return isRemarkClear(this,'<?=$value->fvf_main_field_id;?>')">Clear</span> -->
															</div>
															<!--//commented:@kiran@11082023 <div id="NCmarkedDiv<?=$value->fvf_main_field_id;?>" class="mt-3 ml-3" style="display: none;">
																<div id="task_res_divworkflow<?=$value->fvf_main_field_id;?>" class="mb-2" style="display: none;">
																	<strong>Responsibility Name</strong> : <span class="responsibilityname_span"><?=$value->task_responsibility_name_workflow;?></span>
																</div>																
                                                                <?php if( ($value->is_nc_label_first == true) || ($value->is_nc_label_second == true) || ($value->is_nc_label_third == true)  || ($value->is_nc_label_fourth == true) ) : ?>
																<div id="target_date_divworkflow<?=$value->fvf_main_field_id;?>" class="mb-2" style="display: block;">
																	 <strong>Select Nc Type</strong>                       
																	 <div class="question-flags-icons">
																	 	  <input type="hidden" name="marked_nc_type[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="marked_nc_type<?=$value->fvf_main_field_id;?>" value="0">
																	 	  <?php if($value->is_nc_label_first == 1): ?>
										                    	          <span class="icon-flag-new markAsNcTypeFirst<?=$value->fvf_main_field_id;?>" id="markAsNcTypeFirst<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNcType(this,'<?=$value->fvf_main_field_id;?>', 1)"> <span style="color: #575962;"> <?= $value->is_nc_label_first == 1 && $value->is_nc_label_name_type1 != '' ? $value->is_nc_label_name_type1 : 'Nc Label Type 1';?> </span></span>
										                    	          <?php endif;?>
										                    	          <?php if($value->is_nc_label_second == 1): ?>
										                    	          <span class="icon-flag-new markAsNcTypeSecond<?=$value->fvf_main_field_id;?>" id="markAsNcTypeSecond<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNcType(this,'<?=$value->fvf_main_field_id;?>', 2)"> <span style="color: #575962;"> <?= $value->is_nc_label_second == 1 && $value->is_nc_label_name_type2 != '' ? $value->is_nc_label_name_type2 : 'Nc Label Type 2';?> </span> </span>
										                    	          <?php endif;?>
										                    	          <?php if($value->is_nc_label_third == 1): ?>
										                    	          <span class="icon-flag-new markAsNcTypeThird<?=$value->fvf_main_field_id;?>" id="markAsNcTypeThird<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNcType(this,'<?=$value->fvf_main_field_id;?>', 3)"> <span style="color: #575962;"> <?= $value->is_nc_label_third == 1 && $value->is_nc_label_name_type3 != '' ? $value->is_nc_label_name_type3 : 'Nc Label Type 3';?></span> </span>
										                    	          <?php endif;?>
										                    	          <?php if($value->is_nc_label_fourth == 1): ?>
										                    	          <span class="icon-flag-new markAsNcTypeFourth<?=$value->fvf_main_field_id;?>" id="markAsNcTypeFourth<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNcType(this,'<?=$value->fvf_main_field_id;?>', 4)"> <span style="color: #575962;"> <?= $value->is_nc_label_fourth == 1 && $value->is_nc_label_name_type4 != '' ? $value->is_nc_label_name_type4 : 'Nc Label Type 4';?></span> </span>
										                    	          <?php endif;?>
										                             </div>
																</div>  <br> 
                                                     
                                                                 <?php  endif; ?>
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

																<div class="targetdate-div mb-3" id="target_date_div<?=$value->fvf_main_field_id;?>" style="display: none;">
																	<label class="form-label">Target Date</label>
																	<input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]">
																</div>
																<div class="taskreponsibility-div mb-3" id="task_res_div<?=$value->fvf_main_field_id;?>" style="display: none;">
																	<label class="form-label">Task Responsibility</label>
																	<select name="task_responsibility_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control select2removed ncusers_cls" id="select-task_responsibility_id<?=$value->fvf_main_field_id;?>" style="width: 100%;" required>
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
																<div class="nc-remark-div" style="display: <?=$value->is_countermeasure_required ? 'block' : 'none';?>">
																	<label class="form-label">Suggested Counter Measure</label>
																	<textarea name="nc_remark[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control"></textarea>
																</div>
																<div class="mt-2" style="display: <?=$value->is_nc_hold ? 'block' : 'none';?>">
																	<span class="icon-flag NCHoldMarked<?=$value->fvf_main_field_id;?>" onclick="return markedASNcHold(this,'<?=$value->fvf_main_field_id;?>')">NC HOLD</span>
																</div>
															</div> -->
															<div id="NCmarkedDiv<?=$value->fvf_main_field_id;?>" class="mt-3 ml-3" style="display: none;">
																<div class="action-workflow-div hide">
																	<div id="workflow_usernames_div" class="mb-2" style="display: none;">
																		<strong>Responsibility Name</strong> : <span></span>
																	</div>
																	<div id="workflow_targetdate_div" class="mb-2" style="display: none;">
																		<strong>Target Date</strong> : <span></span>
																	</div>
																	<div id="workflow_userselection_div" class="mb-2">
																		<label class="form-label">Task Responsibility</label>
																		<select name="workflow_manual_user_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control DynamicSelect" style="width: 100%;">
																			<option value=""></option>
																		</select>
																	</div>
																	<div id="workflow_targetselection_div" class="mb-2">
																		<label class="form-label">Target Date</label>
																		<input type="text" class="form-control m_datepicker_date_targetdate" name="workflow_manual_targetdate[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]">
																	</div>
																</div>
																<?php if( ($value->is_nc_label_first == true) || ($value->is_nc_label_second == true) || ($value->is_nc_label_third == true)  || ($value->is_nc_label_fourth == true) ) : ?>
																<div class="nctypediv">
																	<strong>Select Nc Type</strong>                       
																	 <div class="question-flags-icons">
																	 	  <input type="hidden" name="marked_nc_type[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="marked_nc_type<?=$value->fvf_main_field_id;?>" value="0">
																	 	  <?php if($value->is_nc_label_first == 1): ?>
																	      <span class="icon-flag-new markAsNcTypeFirst<?=$value->fvf_main_field_id;?>" id="markAsNcTypeFirst<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNcType(this,'<?=$value->fvf_main_field_id;?>', 1)"> <span style="color: #575962;"> <?= $value->is_nc_label_first == 1 && $value->is_nc_label_name_type1 != '' ? $value->is_nc_label_name_type1 : 'Nc Label Type 1';?> </span></span>
																	      <?php endif;?>
																	      <?php if($value->is_nc_label_second == 1): ?>
																	      <span class="icon-flag-new markAsNcTypeSecond<?=$value->fvf_main_field_id;?>" id="markAsNcTypeSecond<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNcType(this,'<?=$value->fvf_main_field_id;?>', 2)"> <span style="color: #575962;"> <?= $value->is_nc_label_second == 1 && $value->is_nc_label_name_type2 != '' ? $value->is_nc_label_name_type2 : 'Nc Label Type 2';?> </span> </span>
																	      <?php endif;?>
																	      <?php if($value->is_nc_label_third == 1): ?>
																	      <span class="icon-flag-new markAsNcTypeThird<?=$value->fvf_main_field_id;?>" id="markAsNcTypeThird<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNcType(this,'<?=$value->fvf_main_field_id;?>', 3)"> <span style="color: #575962;"> <?= $value->is_nc_label_third == 1 && $value->is_nc_label_name_type3 != '' ? $value->is_nc_label_name_type3 : 'Nc Label Type 3';?></span> </span>
																	      <?php endif;?>
																	      <?php if($value->is_nc_label_fourth == 1): ?>
																	      <span class="icon-flag-new markAsNcTypeFourth<?=$value->fvf_main_field_id;?>" id="markAsNcTypeFourth<?=$value->fvf_main_field_id;?>" rel="<?=$value->workflow_type;?>" checktarget="<?=$value->is_targetdate_required;?>" onclick="return markAsNcType(this,'<?=$value->fvf_main_field_id;?>', 4)"> <span style="color: #575962;"> <?= $value->is_nc_label_fourth == 1 && $value->is_nc_label_name_type4 != '' ? $value->is_nc_label_name_type4 : 'Nc Label Type 4';?></span> </span>
																	      <?php endif;?>
																	 </div>
																</div>
																<?php endif;?>
																<!-- Workflow Data -->
																<div class="action-div-normal">
																	<div class="targetdate-div mb-3" id="target_date_div<?=$value->fvf_main_field_id;?>">
																		<label class="form-label">Target Date</label>
																		<input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]">
																	</div>
																	<div class="taskreponsibility-div mb-3" id="task_res_div<?=$value->fvf_main_field_id;?>">
																		<label class="form-label">Task Responsibility</label>
																		<select name="task_responsibility_id[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control select2removed ncusers_cls" id="select-task_responsibility_id<?=$value->fvf_main_field_id;?>" style="width: 100%;" required>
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
																</div>
																<div class="action-div-forall">
																	<div class="nc-remark-div" style="display: <?=$value->is_countermeasure_required ? 'block' : 'none';?>">
																		<label class="form-label">Suggested Counter Measure</label>
																		<textarea name="nc_remark[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" class="form-control"></textarea>
																	</div>
																	<div class="mt-2" style="display: <?=$value->is_nc_hold ? 'block' : 'none';?>">
																		<span class="icon-flag NCHoldMarked<?=$value->fvf_main_field_id;?>" onclick="return markedASNcHold(this,'<?=$value->fvf_main_field_id;?>')">NC HOLD</span>
																	</div>
																</div>
															</div>
														</div>
														<?php } ?>

														<?php if($value->image_attachment): ?>
															<div class="mt-3 ml-3">
															<?php if($value->is_local_directory && $value->local_directory_path):?>
																<?php $fvf_main_field_id_is_dir = $value->fvf_main_field_id;?>
																<input type="hidden" id="local_directory_path<?=$value->fvf_main_field_id;?>" value="<?=$value->local_directory_path;?>">
																<div class="directoryImagesDiv<?=$value->fvf_main_field_id;?>">
																	<input type="hidden" name="is_local_directory[<?=$fvf_section_id;?>][0-0][<?=$fvf_main_field_id;?>]" value="<?=$value->is_local_directory;?>">
																	<div class="load-directory-images<?=$value->fvf_main_field_id;?> row col-md-12">
																		<!-- Ajax content -->
																	</div>
																</div>
															<?php else: ?>
																<div class="answerImageClone<?=$value->fvf_main_field_id;?>">
																	<div class="AnswerImageDiv<?=$value->fvf_main_field_id;?> mb-4">
																		<input type="hidden" name="audit_temp_image[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][]" value="" class="audit_temp_image_cls" id="audit_temp_image_id<?=$value->fvf_main_field_id;?>">
																		<input type="file" name="answer_image[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>]" id="answer_file<?=$value->fvf_main_field_id;?>" class="form-control" onchange="readImageUploadQues(this,'<?=$value->fvf_main_field_id;?>');" <?=$value->image_attachment_mandatory ? "required" : "";?> style="width: 90%;float: left;">  
																		<i class="fa fa-camera ml-2" onclick="fnStartCamera(this,'<?=$value->fvf_main_field_id;?>')" style="font-size:30px;"></i>
																		<div class="imagepreviewdiv<?=$value->fvf_main_field_id;?>"></div>
																	</div>
																	<!-- Camera -->
																	<div class="cameraDiv<?=$value->fvf_main_field_id;?> col-md-12 p-0" style="display:none;">
																		<div class="cameraView col-md-4 pl-0">
																			<video id="video<?=$value->fvf_main_field_id;?>" width="320" height="240" style="border:2px solid lightgrey;padding: 5px;" autoplay></video>
																			<button type="button" class="btn btn-default" onclick="fnCapureImage(this,'<?=$value->fvf_main_field_id;?>')" accesskey="a">Capture</button>
																			<!-- <button type="button" class="btn btn-primary" onclick="fnUploadCapturedImages(this,'<?=$value->fvf_main_field_id;?>')">Upload All</button> -->
																		</div>
																		<div class="canvasView col-md-8">
																			<canvas id="capture<?=$value->fvf_main_field_id;?>" width="500" height="300" style="display: none;"></canvas>
																			<div class="cameraImagePreview<?=$value->fvf_main_field_id;?>" style="flex-wrap: wrap;display: inline-flex;"></div>
																		</div>
																	</div>
																	<!-- End -->
																</div>
															<?php endif;?>
															</div>
														<?php endif; ?>

														<!-- End external icons -->

														<!-- Hide Question Functionlity -->
														<?php
															if($value->fvf_main_field_type == "Dropdown"):
															foreach ($value->field_options as $key_op => $value_op) :
															if($value_op->option_questions):
														?>
															<div class="hide-questions-div<?=$value->fvf_main_field_id;?> hide-questions-div-section<?=$value_sec->fvf_section_id;?> mt-3 ml-3" id="hidequestiondiv<?=$value_op->fvf_main_field_option_id;?>" style="display: none;">
																<hr>
																<?php foreach ($value_op->option_questions as $key_oqqn => $value_opqn_qn) : $numberidqop = $key_oqqn+1; ?>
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
																				<input type="text" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="" class="form-control hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" required>
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "Number") { ?>
																				<input type="number" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="" class="form-control hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" required>
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "Date") { ?>
																				<input type="text" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="" class="form-control m_datetimepicker_date hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" required>
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "DateTime") { ?>
																				<input type="text" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="" class="form-control m_datetimepicker_datetime hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" required>
																			<?php } ?>
																			<?php if($value_opqn_qn->answer_type == "Dropdown") { ?>
																				<select class="form-control select2removed hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" style="width: 100%;" required>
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
																							<input type="radio" class="hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="<?=$value_oqqnop->ans_opt_question_name;?>" required>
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
																					foreach ($value_opqn_qn->option_question_options as $key_oqqnop => $value_oqqnop) {
																				?>
																					<div class="" style="display: block;width: 100%;">
																						<input type="checkbox"  value="<?=$value_oqqnop->ans_opt_question_name;?>" style="width: 20px; height: 20px;" class="checkboxquestionopquestion<?=$value_opqn_qn->opt_question_id;?> hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" onclick="checkboxcheckedoptionquestion(this,<?=$value_opqn_qn->opt_question_id;?>)">&nbsp;&nbsp;&nbsp;<strong ><font><?=$value_oqqnop->ans_opt_question_name;?></font></strong>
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
																						<input class="ex5 hideanswer<?=$value_opqn_qn->question_id;?>-<?=$value_opqn_qn->opt_question_id;?>" type="text" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" data-slider-min="<?=$value_opqn_qn->scoring_min_range;?>" data-slider-max="<?=$value_opqn_qn->scoring_max_range;?>" data-slider-step="<?=$value_opqn_qn->scoring_step_range;?>" data-slider-value="0"/>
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
																						<option value="<?=$value_oqqnop->ans_opt_question_name;?>" data-id="<?=$value_oqqnop->ans_opt_question_id;?>"><?=$value_oqqnop->ans_opt_question_name;?></option>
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
																						<input type="text" name="is_value_hideq[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" placeholder="Material Value" value="" class="form-control" required>
																					</div>
																				<?php endif; ?>
																				
																			<?php } ?>

																			<?php if($value_opqn_qn->answer_type == "Image") { ?>
																				<div class="mt-3 ml-3">
																					<input type="hidden" name="option_question_answer[<?=$value_sec->fvf_section_id;?>][0-0][<?=$value->fvf_main_field_id;?>][<?=$value_opqn_qn->opt_question_id;?>]" value="" class="audit_temp_image_cls" id="audit_temp_image_id<?=$value->fvf_main_field_id;?>_<?=$value_opqn_qn->opt_question_id;?>">
																					<input type="file" id="answer_file<?=$value->fvf_main_field_id;?>_<?=$value_opqn_qn->opt_question_id;?>" class="form-control" onchange="readImageUploadQues(this,'<?=$value->fvf_main_field_id;?>_<?=$value_opqn_qn->opt_question_id;?>');" <?=$value_opqn_qn->image_attachment_mandatory ? "required" : "";?>>
																					<img id="imagepreview<?=$value->fvf_main_field_id;?>_<?=$value_opqn_qn->opt_question_id;?>" src="" alt="" />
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
													
													<?php if($value->fvf_main_field_image):?>
													<div class="ques-img mt-2" style="text-align:center;">
														<img src="<?=$value->fvf_main_field_image;?>" class="mb-3" style="max-width: 100%;height: auto;">
													</div>
													<?php endif;?>

													<?php // add video reference #vipin@23May2023
													 if($value->fvf_main_field_video):?>
													<div class="ques-img" style="text-align:center;"	>
														<video src="<?=$value->fvf_main_field_video;?>" controls style="width: 80%;" ></video>
													</div> 
													<?php endif;?>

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

						<?php if(!$other_data->is_hide_submit_btn):?>
						<div class="m-portlet__foot m-portlet__foot--fit" style="margin-top: 2%;">
							<div class="m-form__actions">
								<div class="row">
									<div class="col-md-10 col-sm-12">
										<button type="Submit" class="btn m-btn--pill btn-primary btn-lg m-btn m-btn--custom" id="submitBtn" onclick="fnCheckRpnValue(event)">
											Submit
										</button>
										<a href="<?=site_url();?>admin/web/formviaform/main/formlist" class="btn m-btn--pill btn-secondary btn-lg m-btn m-btn--custom m-btn--label-accent">
											Cancel
										</a>
									</div>
								</div>
							</div>
						</div>
						<?php endif;?>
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
                    <ul class="question-info">
	                    <li><span class="infoText"></span></li>
	                    <li><span class="infoText2"></span></li>
	                    <li><span class="infoText3"></span></li>
	                    <li><span class="infoText4"></span></li>
	                    <li><span class="infoText5"></span></li>
                    </ul>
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
	$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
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
	    data.append('store_id', $("#user_id").val());
    	uploadImageAjax(thisa,data,id);
    }
    
    function uploadImageAjax(thisa,data,id){
    	$.ajax({
		    url: site_url+"admin/web/formviaform/open/image/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		      var data = JSON.parse(res);
		      $("#csrf_token_id").val(data.csrf_token);
		      $(thisa).closest('div').find("#audit_temp_image_id"+id).val(data.audit_temp_image);
		      $(thisa).closest('div').find("#answer_file"+id).prop('required',false);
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
	    data.append('store_id', $("#user_id").val());
    	$.ajax({
		    url: site_url+"admin/web/formviaform/open/file/upload",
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

		/* Option remark check */
		var option_data_json = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr('jsonobject');
		if(option_data_json == undefined){
			option_data_json = '{}';	
		}
		var option_data_json = JSON.parse(option_data_json);
		var select_element = $(thiselement).closest(".question-ans-options");
		var remarkcheck = option_data_json.is_option_remark_required;
		var remarkdiv = select_element.find('#AnswerRemarkDiv'+question_id).find('textarea');
		if(remarkcheck == 1){
			remarkdiv.attr('required',true);
		}else{
			remarkdiv.removeAttr('required');
		}
		/* end */

		var workflow_type = $(thiselement).find("#dropdownAnswertype"+question_id).attr("rel");
		if(workflow_type == 4){
			workflowTypeOptionLevel(thiselement,question_id);
		}
	}

	/*function markAsNCchecked(thiselement,question_id){
		
		var select_element = $(thiselement).parent().parent();

		var nc_value = select_element.find('#is_nc_marked_id'+question_id).val();
		var workflow_type = $(thiselement).attr("rel");

		var is_target_date = $(thiselement).attr('checktarget');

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
			if(is_target_date == 1){
				select_element.find("#target_date_div"+question_id).show();
			}else{
				select_element.find("#target_date_div"+question_id).hide();
			}
			select_element.find("#task_res_div"+question_id).show();
			return;
		}

		//Workflow Logic

		if(workflow_type == 1){//Checksheet (Form) Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_res_divworkflow"+question_id).show();
			//select_element.find("#target_date_div"+question_id).show();
			if(is_target_date == 1){
				select_element.find("#target_date_div"+question_id).show();
			}else{
				select_element.find("#target_date_div"+question_id).hide();
			}
			return;
		}

		if(workflow_type == 2){//Question Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_res_divworkflow"+question_id).show();
			if(is_target_date == 1){
				select_element.find("#target_date_divworkflow"+question_id).show();
			}else{
				select_element.find("#target_date_divworkflow"+question_id).hide();
			}
			return;
		}

		if(workflow_type == 3){//Question volunteer Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_responsiblitylist_divworkflow"+question_id).show();
			if(is_target_date == 1){
				select_element.find("#target_date_divworkflow"+question_id).show();
			}else{
				select_element.find("#target_date_divworkflow"+question_id).hide();
			}
			return;
		}

		if(workflow_type == 4){	//Option level Level Workflow 
			workflowTypeOptionLevel(thiselement,question_id);
			return;
		}
	}*/

	/*@kiran@11082023 - NEW-action-node-workflow */
	function markAsNCchecked(thiselement,question_id){
		
		let qndiv = $(thiselement).closest('.question-ans-options');
		let ansopdiv = $(thiselement).closest('.answer-extra-options');
		let ncmarkedDiv = $(ansopdiv).find('#NCmarkedDiv'+question_id);
				
		let fvf_main_field_id = question_id;
		let fvf_main_form_id = form_id;
		let fvf_main_field_option_id = "";
		let answer = getAnswerValue(qndiv);

		//Set-color and nc-marked
		$(ansopdiv).find('.NCMarked'+question_id).toggleClass('active-icon');
		let ncmarked_input = $(ansopdiv).find('#is_nc_marked_id'+question_id);
		let ncmarked_value = ncmarked_input.val();
		if ($(ansopdiv).find('.NCMarked'+question_id).hasClass('active-icon')) {
		    ncmarked_value = 1;
		} else {
		    ncmarked_value = 0;
		}
		ncmarked_input.val(ncmarked_value);
		ncmarkedDiv.show();
		if(ncmarked_value === 0){//Not-marked
			$(ansopdiv).find('#workflow_userids'+question_id).val('');
        	$(ansopdiv).find('#workflow_type'+question_id).val('');
        	$(ansopdiv).find('#workflow_target_date'+question_id).val('');
        	$(ansopdiv).find("#workflow_ncform_id"+question_id).val('');
			ncmarkedDiv.hide();
			return false;
		}
		
		let firstSelect = qndiv.find('select:first');
		let selectedOption = firstSelect.find(":selected");
		if (selectedOption.attr('idname') !== undefined) {
		    let option_id = selectedOption.attr('idname');
		    fvf_main_field_option_id = option_id ? fvf_main_field_option_id : 0;
		}
		let requestData = {
		    fvf_main_field_id: fvf_main_field_id,
		    fvf_main_form_id: fvf_main_form_id,
		    fvf_main_field_option_id: fvf_main_field_option_id,
		    answer: answer
		};

		$(ncmarkedDiv).find('.action-workflow-div').hide();
		$(ncmarkedDiv).find('.action-div-normal').hide();

		$.ajax({
		    url: site_url+'admin/form_via_form/webaudit/FormViaFormWebOpenUrlNewController/workflowCheckApi',
		    type: 'POST',
		    data: requestData,
		    dataType: 'json',
		    success: function(response) {

		        if(response){
		        	
		        	$(ncmarkedDiv).find('.action-workflow-div').show();
		        	$(ncmarkedDiv).find('.action-div-normal').hide();
		        	
		        	$(ansopdiv).find('#workflow_userids'+question_id).val(response.workflow_userids);
		        	$(ansopdiv).find('#workflow_type'+question_id).val(response.workflow_type);
		        	$(ansopdiv).find('#workflow_target_date'+question_id).val(response.workflow_target_date);
		        	$(ansopdiv).find("#workflow_ncform_id"+question_id).val(response.workflow_ncform_id);

		        	$(ncmarkedDiv).find('#workflow_userselection_div').hide();
		        	$(ncmarkedDiv).find('#workflow_targetselection_div').hide();
		        	$(ncmarkedDiv).find('#workflow_usernames_div').show();
		        	$(ncmarkedDiv).find('#workflow_targetdate_div').show();

		        	$(ncmarkedDiv).find('#workflow_usernames_div > span').html(response.workflow_user_names);
		        	$(ncmarkedDiv).find('#workflow_targetdate_div > span').html(response.workflow_target_date);
		        	
		        	if(response.is_user_dropdown == 1){
		        		$(ncmarkedDiv).find('#workflow_usernames_div').hide();
		        		$(ncmarkedDiv).find('#workflow_userselection_div').show();
		        		$('#workflow_userselection_div > select').find('option').remove();
		                $('#workflow_userselection_div > select').append($("<option></option>").attr("value", '').text("---Select Option---"));
		                if (response.workflow_user_array) {
		                    $.each(response.workflow_user_array, function(key, value) {
		                        $('#workflow_userselection_div > select').append($("<option></option>").attr("value", value.user_id).text(value.name));
		                    });
		                }
		        	}
		        	if(!response.workflow_target_date){
		        		$(ansopdiv).find('#workflow_target_date'+question_id).val('');
						$(ncmarkedDiv).find('#workflow_targetdate_div').hide();			        		
		        		$(ncmarkedDiv).find('#workflow_targetselection_div').show();
		        	}
		        }else{
		        	$(ncmarkedDiv).find('.action-workflow-div').hide();
		        	$(ncmarkedDiv).find('.action-div-normal').show();
		        	$(ansopdiv).find('#workflow_userids'+question_id).val('');
		        	$(ansopdiv).find('#workflow_type'+question_id).val('');
		        	$(ansopdiv).find('#workflow_target_date'+question_id).val('');
		        	$(ansopdiv).find("#workflow_ncform_id"+question_id).val('');
		        }
		    }
		});
	}
	function getAnswerValue(qndiv){
		let answerInputs = qndiv.find('[name]');
		let matchingAnswerInputs = answerInputs.filter(function() {
		    return $(this).attr('name').indexOf('answer') !== -1;
		});
		let answerValue;
		if (matchingAnswerInputs.length > 0) {
		    let firstInput = matchingAnswerInputs.eq(0);
		    if (firstInput.is(':checkbox')) {
		        answerValue = firstInput.filter(':checked').map(function() {
		            return this.value;
		        }).get().join(', ');
		    } else if (firstInput.is(':radio')) {
		        answerValue = firstInput.filter(':checked').val();
		    } else {
		        answerValue = firstInput.val();
		    }
		}
		return answerValue;
	}
	/*end@kiran@11082023*/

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
	var range_que = <?php echo json_encode($range_que); ?>;
	function isNAMarked(thiselement,question_id){
		var select_element = $(thiselement).parent().parent();
		var na_value = select_element.find('#is_na_id'+question_id).val();
		if(na_value !=0){
			select_element.find('#is_na_id'+question_id).val(0);
			select_element.find(".NAMarked"+question_id).removeClass("active-icon");
			
			/*Disable all other options */
			$(thiselement).parents().eq(3).css( "background", "none" );
			$(thiselement).parents().eq(3).css( "pointer-events", "all" );
			$(thiselement).parents().eq(3).find("[data-custom-validation1]").each(function() {
 				$(this).removeAttr("data-custom-validation1"); // remove the  custom validation attribute
  				$(this).attr("required", "true"); // add 'required' attribute
			});
			// $(thiselement).parents().eq(3).find("input").prop('required',true);
			$(thiselement).parents().eq(3).find("select").prop('required',true);
			/* end */

		}else{
			select_element.find('#is_na_id'+question_id).val(1);

			$(thiselement).parents().eq(3).find('#numberidv'+question_id).val('');
			$(thiselement).parents().eq(3).find('#Textbox'+question_id).val('');
			$(thiselement).parents().eq(3).find('#emailId'+question_id).val('');
			$(thiselement).parents().eq(3).find('#dateId'+question_id).val('');
			$(thiselement).parents().eq(3).find('#dateTimeId'+question_id).val('');
			$(thiselement).parents().eq(3).find('#QrBarCodeid'+question_id).val('');
			$(thiselement).parents().eq(3).find('.radioId'+question_id).prop("checked", false);
			$(thiselement).parents().eq(3).find('#answer_remark'+question_id).val('');
			$(thiselement).parents().eq(3).find('#audit_temp_image_id'+question_id).val('');
			$(thiselement).parents().eq(3).find('#audit_temp_image_file_id'+question_id).val('');
			$(thiselement).parents().eq(3).find('#answer_attachment_file'+question_id).val('');
			$(thiselement).parents().eq(3).find('#audit_temp_file_id'+question_id).val('');
			$(thiselement).parents().eq(3).find('#answer_file'+question_id).val('');
			$(thiselement).parents().eq(3).find('.cameraImagePreview'+question_id).html('');
			$(thiselement).parents().eq(3).find('#numberidv'+question_id).attr('style', 'border-color:lightgray !important');
			$(thiselement).parents().eq(3).find('#numberidv'+question_id+'-error').attr('style', 'display: none');

			$(thiselement).parents().eq(3).find('.checkboxquestion'+question_id).prop("checked", false);

			$(thiselement).parents().eq(3).find('#dropdownAnswertype'+question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#resourceAnswertype'+question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#userAnswertype'+question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#materialAnswertype'+question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#apiAnswertype'+question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#linkedAnswertype'+question_id).val('').trigger('change');
			select_element.find(".NAMarked"+question_id).addClass("active-icon");
			<?php if($is_range == '1'){ ?>
				if(range_que.includes(question_id)){
					var minval = $('#vrange_slider'+question_id).data('slider').min;
					$('#vrange_slider'+question_id).slider('setValue', minval);
					$('#vrange_slider'+question_id).removeClass('slide_changed');
					$('#vrange_slider'+question_id).trigger('slideStart');
					rangeslidervalue();
				}
			<?php } ?>


			// select_element.find(".NAMarked"+question_id).addClass("active-icon");

			/*Disable all other options */
			$(thiselement).parents().eq(3).css( "background", "whitesmoke" );
			$(thiselement).parents().eq(3).css( "pointer-events", "none" );
			// $(thiselement).parents().eq(3).find("input").prop('required',false);
			$(thiselement).parents().eq(3).find("[required]").each(function() {
 				$(this).removeAttr("required"); // remove the 'required' attribute
  				$(this).attr("data-custom-validation1", "true"); // add a custom validation attribute
			});
			var clone = $(".answer_number_field_"+question_id).first().clone().val('');
			$('#AnswerNumberFieldDiv'+question_id).html(clone);
			$(thiselement).parents().eq(3).find("select").prop('required',false);
			$(thiselement).css('pointer-events','all');
			/* end */

			//@kiran@18102023
			$(thiselement).parents().eq(5).find('.radio-view-button').removeAttr('style');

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
	
	function radioOptionSelected(thiselement,question_id,enable_color_code_flag,is_color_flag, a) {
       
        let resultdata = a;
        /*
        //@kiran@31-5-23 commented code because radio as button not working
        var spanid = '#color_code_'+question_id+'_'+enable_color_code_flag+'_'+resultdata;
        var colordata = 'color:'+is_color_flag+' !important';
		if(($(thiselement).is(':checked')) && enable_color_code_flag == '1') { 
	        $(spanid).attr('style', colordata);
           //$(colorId).css("color",is_color_flag);
		}else{
			 $(spanid).attr('style', 'color:black !important');
		    //$(colorId).css("color","#6a5454");
		}*/
        /*@kiran@31-5-23 radio as button color change on select*/
		$(thiselement).parents('.question-ans-options').find('.radio-view-button').css('background-color','#eee');
		$(thiselement).parents('.question-ans-options').find('.radio-view-button').css('color','#000');
		$(thiselement).closest('.radio-view-button').css('color','#fff');
		if(enable_color_code_flag == '1' && is_color_flag !=''){
			$(thiselement).closest('.radio-view-button').css('background-color',is_color_flag);
		}else{
			$(thiselement).closest('.radio-view-button').css('background-color','#000');
		}
		/*end */

		var is_notok_flag = $(thiselement).attr("rel");
		var workflow_type = $(thiselement).attr("data-rel");
		var select_element = $(thiselement).closest(".question-ans-options");
		
		if(is_notok_flag && is_notok_flag !=0){
			select_element.find('#is_nc_marked_id'+question_id).val(1);
			select_element.find(".NCMarked"+question_id).addClass("active-icon");
			if(workflow_type !=1){
				select_element.find("#NCmarkedDiv"+question_id).show();
			}
			select_element.find("#target_date_div"+question_id).show();
			select_element.find("#task_res_div"+question_id).show();
			return;
		}

		var remarkcheck = $(thiselement).attr("remarkcheck");
		var remarkdiv = select_element.find('#AnswerRemarkDiv'+question_id).find('textarea');
		if(remarkcheck == 1){
			remarkdiv.attr('required',true);
		}else{
			remarkdiv.removeAttr('required');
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
			var alert_message = "You have not assigned a task for this audit. Please raise an NC to proceed with this submission";
		    var workflow_type_nc = $("#workflow_type" + single_nc_fieldid).val();
		    var is_nc_marked_id_nc = $("#is_nc_marked_id" + single_nc_fieldid).val();
		    var task_responsibility_id_nc = $('#select-task_responsibility_id' + single_nc_fieldid).find(":selected").val();
		    if ((workflow_type_nc > 0)) {
		    	let isHidden = $("#NCmarkedDiv" + single_nc_fieldid).find("#workflow_userselection_div").is(":hidden");
				let workflow_drp_value = $("#NCmarkedDiv" + single_nc_fieldid).find("#workflow_userselection_div").find(':selected').val();
				let is_drp_workflow = 0;
				if (is_nc_marked_id_nc == 0 || (!isHidden && !workflow_drp_value)) {
				  alert(alert_message);
				  $("#submitBtn").removeAttr('disabled');
				  e.preventDefault();
				}
		    } else if (!task_responsibility_id_nc && task_responsibility_id_nc !== 'undefined') {
		      alert(alert_message);
		      $("#submitBtn").removeAttr('disabled');
		      e.preventDefault();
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

	if(is_fvf_main_plant !=0){
		var trigger = sitecount == 1 ? "change" : "none";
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
                data : {site_id:site_id,form_id:form_id,fvf_schedule_id:fvf_schedule_id},
                dataType: "json",
                success: function (data){
                    var plants_dp = $("#infra_plantid");
                    plants_dp.empty();
                    
                    var plantcount = data.length;
                    if(plantcount != 1){
                    	plants_dp.append("<option value=\"\"></option>");
                    }

                    $.each(data, function(key, value) {
                        plants_dp.append("<option value=\"" + value.plant_id + "\">" + value.plant_name + "</option>");
                    });
                    
                    if(is_fvf_main_area !=0 && plantcount == 1){
                    	arealistInfra(data[0].plant_id);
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
                        area_dp.append("<option value=\"" + value.department_id + "\">" + value.department_name + "</option>");
                    });

                    if(is_fvf_main_resource !=0 && typeof areacount !='undefined' && areacount == 1){
                    	resourcelistInfra(data[0].department_id);
                    }
                }
            });
		}
	}

	/* Area wise responsiblity change */
	$("#infra_areaid").on("change",function(e){
		var area_id = $(this).val();
		areaNcUsers(area_id);
	});
	function areaNcUsers(area_id){
		$.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/webaudit/FormViaFormWebController/areaNcUsers",
            data : {area_id:area_id,form_id:form_id},
            dataType: "json",
            success: function (data){
            	var ncdrp = $(".ncusers_cls");
                ncdrp.empty();
                var areacount = data.length;
                if(typeof areacount !='undefined' && areacount != 1){
                	ncdrp.append("<option value=\"\"></option>");
                }
                $.each(data, function(key, value) {
                    ncdrp.append("<option value=\"" + value.user_id + "\">" + value.name + "</option>");
                });
            }
        });
	}
	/* end */
	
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
                        resource_dp.append("<option value=\"" + value.resource_id + "\">" + value.resource_name + "</option>");
                    });

                    if(is_fvf_main_subresource !=0 && typeof resourcecount !='undefined' && resourcecount == 1){
                    	subResourcelistInfra(data[0].resource_id);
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
                data : {resource_id:resource_id,form_id:form_id,fvf_schedule_id:fvf_schedule_id},
                dataType: "json",
                success: function (data){
                    var subresource_dp = $("#infra_subresourceid");
                    subresource_dp.empty();
                    var subresourcecount = data.length;
                    if(subresource_dp != 1){
                    	subresource_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                        subresource_dp.append("<option value=\"" + value.subresource_id + "\">" + value.subresource_name + "</option>");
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

		//@kiran@10092023
		let repeatCount = $(`.repeatCountNumber${section_id}`).length;
		clone.find(`.repeatCountNumber${section_id}`).html(++repeatCount);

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

	 	/*@kiran@29092023 - reset scoring on repeat*/
	    clone.find('.range_sliderdiv').find('.slider-horizontal').remove();
	    clone.find(".ex5").each(function() {
	        var slider = $(this);
	        sliderInput = clone.find(".range_sliderdiv").find('input');
	        var min = parseFloat(sliderInput.attr("data-slider-min"));
	        var max = parseFloat(sliderInput.attr("data-slider-max"));
	        var step = parseFloat(sliderInput.attr("data-slider-step"));
	        slider.slider({
	            min: min,
	            max: max,
	            step:step,
	            value: 0
	        });
	        clone.find(".range_sliderdiv").find('input').prop("required", true);
	    });
	    clone.find('.radio-view-button').removeAttr('style');
	    clone.find("input[type='date']").val("");
	    clone.find("input[type='email']").val("");
	    clone.find("input[type='number']").val("");
	    clone.find("input[type='number']").removeAttr('style');
	    clone.find("[class^='checkboxquestionvalue']").val("");
	 	/*end*/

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
			// var submitBtn = $('#submitBtn');
			// // var duration = 10; // Duration in seconds

			// submitBtn.prop('disabled', true);

			
		}
	}
</script>

<script type="text/javascript">
	$(document).on('click', '.infoIcon', function(e){
		var question_id = $(this).attr("rel");
		var is_critical = $(this).attr("data-rel");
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

	            	$(".infoModelData > div > .question-info").removeClass('question-info-critical');
	            	if(is_critical == 1){
	            		$(".infoModelData > div > .question-info").addClass('question-info-critical');
	            	}

					if(data.fvf_main_field_info2){
						$(".infoText").html(data.fvf_main_field_info2);
					}else{ $('.infoText').closest('li').hide(); }

					if(data.fvf_main_field_info3){
						$(".infoText2").html(data.fvf_main_field_info3);
					}else{ $('.infoText2').closest('li').hide(); }
					
					if(data.fvf_main_field_info){
						$(".infoText3").html(data.fvf_main_field_info);
					}else{ $('.infoText3').closest('li').hide(); }

					if(data.fvf_main_field_info4){
						$(".infoText4").html(data.fvf_main_field_info4);
					}else{ $('.infoText4').closest('li').hide(); }
					
					if(data.fvf_main_field_info5){
						$(".infoText5").html(data.fvf_main_field_info5);
					}else{ $('.infoText5').closest('li').hide(); }
					
					$(".infoQuestion").html(data.fvf_main_field_name);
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
		clone.find("input").val("");
		clone.appendTo('#AnswerNumberFieldDiv'+question_id);
	}
	function checkNumberRange(thisa,range_object){
		var current_val = $(thisa).val();
		$(thisa).attr('style', 'border-color:lightgray !important');

		//NC trigger if out of range
		var thisnc = $(thisa).parent().find('.NCMarked'+range_object.question_id);
		var select_element = $(thisnc).parent().parent();
		var nc_value = select_element.find('#is_nc_marked_id'+range_object.question_id).val();
		if(nc_value == 1){
			markAsNCchecked(thisnc,range_object.question_id);
		}

		if(range_object.is_number_range && (current_val < range_object.number_min_range || current_val > range_object.number_max_range) ){
			$(thisa).attr('style', 'border-color:red !important');
			if(range_object.is_nc_flag){
				markAsNCchecked(thisnc,range_object.question_id);//NC trigger if out range
			}
		}
	}






   

   function checkNumberRangedata(thisa,range_object){
		var current_val = $(thisa).val();
		if(current_val == "" || current_val == null){
           $(thisa).attr('style','style="border-color:lightgray !important;background-color: #fff;');
           return true;
		}
		

		//NC trigger if out of range
		var thisnc = $(thisa).parent().find('.NCMarked'+range_object.question_id);
		var select_element = $(thisnc).parent().parent();
		var nc_value = select_element.find('#is_nc_marked_id'+range_object.question_id).val();
		if(nc_value == 1){
			markAsNCchecked(thisnc,range_object.question_id);
		}

		if(current_val > range_object.number_max_range){
			$(thisa).attr('style', 'border-color:lightgray !important;background-color: #ff4242');
			if(range_object.is_nc_flag){
				markAsNCchecked(thisnc,range_object.question_id);//NC trigger if out range
			}
		}
		else{
		   $(thisa).attr('style', 'border-color:lightgray !important;background-color: #25e525');
		}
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
	var is_hide_submit_btn = '<?=$other_data->is_hide_submit_btn;?>';
	function imgRadioClicked(thisa,id,enable_color_code_flag,is_color_flag, a)
	{
		var spanid = '#color_code_'+id+'_'+enable_color_code_flag+'_'+a;
        var colordata = 'outline: 2px solid '+ is_color_flag + ' !important';
        if((enable_color_code_flag == '1') && ($(thisa).is(':checked'))) {
        	console.log('hii');
            $(spanid).attr('style', 'outline: 2px solid black !important');
            return 1;
        }
        else{
        	$(spanid).attr('style', colordata);
            return 1;
        }
      

       
		$(thisa).prev().attr('checked',true);
		var thisb = $(thisa).prev();
		radioOptionSelected(thisb,id,enable_color_code_flag,is_color_flag, a);
		if(is_hide_submit_btn == 1){
			submitAudit();
		}
	}
	function submitAudit(){
		$("#fvfAuditForm").submit();
	}
</script>

<script type="text/javascript">
	var fvf_main_field_id_is_dir = "<?=$fvf_main_field_id_is_dir;?>";
	$(document).ready(function(){
		if(fvf_main_field_id_is_dir > 0){
			//checkDirectoryImages();
			//setInterval(function(){checkDirectoryImages()}, 10000);
		}
	});
	function checkDirectoryImages(){
		var fvf_main_field_id = $(".fvf_main_field_id_class").val();
		var fvf_section_id = $(".fvf_section_id_class").val();
		var local_directory_path = $("#local_directory_path"+fvf_main_field_id).val();
		$.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/webaudit/FormViaFormWebController/fnCheckDirectoryImages",
            data : {local_directory_path:local_directory_path},
            dataType: "json",
            success: function (data){
            	var html_dir = "";
            	data.forEach(function(img,index) {
            		var index_new = index + 1;
				    html_dir += `
				    <div class="col-md-3 mt-3" id="img-auto-div${index_new}${fvf_main_field_id}">
						<input type="hidden" id="answer_image_local${index_new}${fvf_main_field_id}" name="answer_image_local[${fvf_section_id}][0-0][${fvf_main_field_id}][]" value="${img.image_name}">
						<img src="${img.image_url}" width="200" height="200" style="border:2px solid grey;padding:5px;">
					</div>`;
					/*<i class="fa fa-trash-o img-delete-icon" 
						onclick="deleteImgName(${index_new}${fvf_main_field_id})">
						</i>*/
				});
				$(".load-directory-images"+fvf_main_field_id).html(html_dir);
            }
	    });
	}
	function deleteImgName(id){
		$("#img-auto-div"+id).remove();
	}
</script>

<script type="text/javascript">
	var video_data;
	var canvas;
	var answer_type_img;
	var image_question_id = '<?=$image_question_data->fvf_main_field_id;?>';
	if(image_question_id){
		fnStartCamera(this,image_question_id);
	}
	function fnStartCamera(thisa,question_id){
		$(".cameraDiv"+question_id).css("display",'flex');
		answer_type_img = $(thisa).attr("data-rel");
		video = document.querySelector("#video"+question_id);
		var mediaDevices = navigator.mediaDevices.getUserMedia({
			video: true,
			audio: false,
		}).then((stream) => {
			video.srcObject = stream;
			video.addEventListener("loadedmetadata", () => {
				video.play();
			});
			video_data = video;
		}).catch(alert);
		webcamthis = thisa;
	}
	function fnCapureImage(thisa,question_id){
		var photocanvas = document.getElementById("photocanvas");
		canvas = document.querySelector("#capture"+question_id);
		var context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        var data_base64 = canvas.toDataURL('image/png');
    	/*Upload image direct*/
    	var image_asfile = convertBase64File(data_base64);
    	var this_preview = $(thisa).parent('div').parent('div').find(".cameraImagePreview"+question_id);
    	var image_name_div = $('.cameraDiv'+question_id).parent('div').find("#audit_temp_image_id"+question_id);
    	uploadFileCamera(image_asfile).done(function(value) {
    		var data_return = JSON.parse(value);
    		var old_names = image_name_div.val();
            var new_names = old_names !='' ? old_names+","+data_return.audit_temp_image : data_return.audit_temp_image;
            image_name_div.val(new_names);
    		var image_html = `<div>
    		<i class="fa fa-close closeiconimage" 
	    	onclick='deleteCaptureImage(this,${question_id})' 
	    	rel="${data_return.audit_temp_image}"></i>
	    	<img src="${data_base64}" rel="${data_return.audit_temp_image}"
	    	style="margin-right:2px;border:1px solid grey;padding:3px;width:150px;">
    		</div>`;
	    	this_preview.append(image_html);
    	});
  		/*end*/
	}
	function deleteCaptureImage(thisa,question_id){
		$(thisa).parent('div').remove();
		var image_name = $(thisa).attr('rel');
		var image_name_div = $('.cameraDiv'+question_id).parent('div').find("#audit_temp_image_id"+question_id);
		var old_names = image_name_div.val();
		var string_ar = old_names.split(',');
		var filteredArray = string_ar.filter(function(e) { return e !== image_name })
		image_name_div.val(filteredArray.join(','));
	}
	function uploadImageAjaxWebcam(data){
		return $.ajax({
		    url: site_url+"admin/web/formviaform/open/image/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false
		});
    }
    function convertBase64File(str) {
	  var pos = str.indexOf(';base64,');
	  var type = str.substring(5, pos);
	  var b64 = str.substr(pos + 8);
	  var imageContent = atob(b64);
	  var buffer = new ArrayBuffer(imageContent.length);
	  var view = new Uint8Array(buffer);
	  for(var n = 0; n < imageContent.length; n++) {
	    view[n] = imageContent.charCodeAt(n);
	  }
	  return new File([buffer], 'camera.png', {type:type});
	}
	function uploadFileCamera(image_asfile,question_id){
		var data = new FormData();
	    data.append('answer_image', image_asfile);
	    data.append('csrf_token', $("#csrf_token_id").val()); 
	    data.append('store_id', $("#user_id").val());
		return uploadImageAjaxWebcam(data).done(function(value) {
        });
	}
	function closeCamera(){
		myImages = [];
        video_data.srcObject.getTracks().forEach(function(track) {
		  track.stop();
		});
	}
</script>
<script type="text/javascript">
	var is_submit_onselect = `<?=isset($image_question_data->is_submit_onselect) ? $image_question_data->is_submit_onselect : NULL;?>`;
	if(is_submit_onselect){
		$(function(){
		    $('body').keydown(function(e){
		        e.preventDefault();
		        if(e.altKey && e.keyCode == 78){//alt + f
		         	$("form#fvfAuditForm").submit();
		        }
		    });
		});
	}
</script>

<script type="text/javascript">
	<?php if($is_range == '1'){ ?>
		rangeslidervalue();
	<?php } ?>
	function rangeslidervalue(thisa){
		$(thisa).addClass('slide_changed');
		let qid = $(thisa).parents().find('.fvf_main_field_id_class').val();
		var scoresar= $(".slide_changed").map(function() {
		   return parseInt($(this).val());
		}).get();
		totalScoreGivenAr[qid] = scoresar.reduce((partialSum, a) => partialSum + a, 0);

		var totalar= $(".slide_changed").map(function() {
		   return parseInt($(this).attr('data-slider-max'));
		}).get();
		totalScoreAr[qid] = totalar.reduce((partialSum, a) => partialSum + a, 0);
		calculateTotalScoreValue();
	}

	//@kiran@14-6-2023 Dynamic caluculation of Scoring and Radio type
	function calculateTotalScoreValue(){
		let totalScoreSum = totalScoreAr.reduce((sum, current) => sum + current, 0);
		let totalScoreGivenSum =  totalScoreGivenAr.reduce((sum, current) => sum + current, 0);
		let totalPerc = totalScoreSum != 0 ? ((totalScoreGivenSum/totalScoreSum)*100).toFixed(2) : '0';
		let totalScore = totalScoreGivenSum+'/'+totalScoreSum+'('+totalPerc+'%)';
		$("#totalscorevalue").text(totalScore);
	}

	$("#fvfAuditForm").on("submit", function(event) {
		// debugger; 
	    // var allSlidersInteracted = true;
	    // for (var sliderId in sliderInteracted) {
	    //   	var id_v = sliderId.replace(/vrange_slider/g, '');
	    //   	if (!sliderInteracted.hasOwnProperty(sliderId)){
	    //   		continue;
	    //   	} 
	    //   	if (!sliderInteracted[sliderId]) {
	    //   		$("#slider-error"+id_v).show();
	    //     	allSlidersInteracted = false;
	    //     	// break;
	    //   	}
	    //   	else
	    //   	{
	    //   		$("#slider-error"+id_v).hide();

	    //   	}
	    // }

	    // if (!allSlidersInteracted) {
	    //   	event.preventDefault();
	    //   	// alert('Please Fill all Questions')
	    //   	// Show error message or perform required action
	    //   	console.log("Please interact with all sliders");
	    //   	return false;
	    // }
	    // else
	    // {
	    	if($("#fvfAuditForm").valid()){
				// Disable the submit button
				var submitBtn = $('#submitBtn');
				// var duration = 10; // Duration in seconds

				submitBtn.prop('disabled', true);
				// startTimer(duration, submitBtn);
	    	}
	    // }
  	});
</script>

<!-- select2removed to select2 DynamicSelect -->