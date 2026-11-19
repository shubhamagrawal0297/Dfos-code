<?php
$fvf_main_field_id_is_dir = "";
$dropdown_id = array();
$is_range = 0;
$range_que = array();
$is_secondary = $other_data->is_secondary;
?>
<?php
if ($is_open_url) {
	$this->load->view("layout/header_open_url");
} else {
	$this->load->view("layout/header");
}
?>

<style type="text/css">
	.AuditView {
		background: white;
		padding: 16px;
		border-radius: 14px;
		margin-bottom: 15px;
	}

	.disabledbutton {
		pointer-events: none;
		opacity: 0.4;
	}

	.AuditView>p {
		font-size: 13px;
	}

	.m-select2 {
		width: 100%;
	}

	.infoIcon {
		font-size: 25px;
		float: right;
		cursor: pointer;
	}

	.closeiconimage {
		position: absolute;
		font-size: 20px;
		cursor: pointer;
		padding:10px;
	}

	.slider {
		width: 100% !important;
	}

	.repeatSecBorder {
		border: 1px solid lightgrey;
	}

	.question-div {
		width: 100%;
		box-shadow: 1px 1px 4px 0px;
		padding: 15px;
		border-radius: 6px;
		margin-bottom: 15px;
	}

	.section-div {
		box-shadow: 1px 0px 2px 1px black;
		padding-bottom: 10px;
		margin-bottom: 10px;
	}

	.sectionQuestions {
		/*border:1px solid lightgrey;*/
		margin: 10px;
		padding: 5px;
		border-radius: 5px;
		padding-top: 15px;
	}

	.section-name {
		/*background: lightgrey;*/
		color: #FFFFFF;
		background: rgb(56 97 176);
		margin-bottom: 10px;
		padding: 5px;
		padding-top: 8px;
	}

	.RadioDiv {
		width: 100%;
	}

	.RadioDiv>div>label {
		float: left;
		font-size: 15px;
	}

	.RadioDiv>div>input {
		height: 20px;
		width: 20px;
		margin-left: 4px;
	}

	.icon-flag {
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

	.question-flags-icons {
		margin-top: 10px;
		margin-left: 10px;
		display: inline-flex;
		width: 100%;
	}

	.active-icon {
		background: #f00a1d;
		border: 1px solid #f00a1d;
		color: #fff;
	}

	.range_sliderdiv {
		min-height: 20px;
		padding: 19px;
		margin-bottom: 20px;
		background-color: #f5f5f5;
		border: 1px solid #e3e3e3;
		border-radius: 4px;
		-webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05);
		box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05);
	}

	.slider.slider-horizontal {
		width: 100%;
	}

	.tooltip {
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

	.material-qtylabel {
		font-weight: bold;
		margin-bottom: -5px;
		font-size: 14px;
	}

	.DynamicSelect {
		width: 100%;
	}

	.img-delete-icon {
		border: 1px solid grey;
		vertical-align: top;
		padding: 4px;
		cursor: pointer;
	}

	.question-info-critical>li {
		color: red;
	}

	.repeatCount {
		background: red;
		padding: 5px 10px;
		border-radius: 50%;
		color: white;
	}

	.repeatCountBtn {
		background: red;
		padding: 5px 10px;
		border-radius: 50%;
		color: white;
		margin-left: 10px;
	}

	/* New CSS */
	.question{
		/* background: rgb(17, 28, 49);
		color: white; */
		padding: 4px 0px 10px 0px;
		border-bottom: 1px solid black;
	}
	.scrollable-content{
		overflow: scroll;
		padding: 8px;
	}
	hr{
		margin-top: 10px !important;
    	margin-bottom: 14px !important;
	}
	.main_table{
		border: 1px solid rgb(17, 28, 49);
	}
	table tr td:last-child .scrollable-item {
    	margin-right: 10px; 
	}	
    .scrollable-item {
		background: rgb(242 243 248);
		color: black;
		padding: 0px 7px 7px 7px;
		display: inline-block;
		width: 300px;
		margin: 0px 0px 5px 10px;
		vertical-align: top; /* Align items at the top */
		overflow-wrap: break-word; /* Break words to fit within the container */
		/* word-break: break-all; */
    }
	.top_margin_0{
		margin-top:0px;
	}
	.top_margin_10{
		margin-top:10px;
	}
	.table-hr{
		color: white;
    	border: 1px solid white;
	}
	.m-12{
		margin:12px;
	}

	.main_table tr{
		border-bottom: 1px solid rgb(17, 28, 49);
	}

	.main_table td{
		padding: 6px 0px 6px 0px;
		align-content: baseline;
		background: rgb(242 243 248);;
		border: 1px solid white;
		border-bottom: 11px solid white;
		color: white;
	}

	.delete-btn {
		float: inherit;
		margin: -1px 6px;
		cursor: pointer;
		color: red;
		display: none;
		border-radius: 35px;
		font-size: 13px;
		align-content: center;
	}

	.footer_div{
		margin-top:3%;
	}

	.question-ans-options{
		margin:11px 5px 5px 5px;
	}

	@media (max-width: 768px) {
		.footer_div{
			margin-top:8%;
		} 
	}
/* 
	.select2Dropdown{
		width: 100%;
	} */
	
	video{
		width:100%;
	}
	.chkbx{
		font-weight: bold;
		vertical-align: top;
		margin-left: 2%;
	}
	.add-new-row-btn{
		background: rgb(17, 28, 49);
		color: white;
	}

	.custom-error{
		display: none; color: red;font-size:14px;
	}
	/* End of New CSS */
</style>
<style type="text/css">
	.icon-flag-new {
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
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<?php
			if(!$is_open_url)
			{ #@mitesh@03042025#Style4OpenURL - Hide back button in case of open url 
			?>
				<button class="btn btn-secondary mb-2" onclick="confirmSwal()">Back</button>
				<?php
			}
			?>
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;"><?= $other_data->fvf_main_form_name; ?></strong>
				<!-- Audit Dynamic buttons -->
				<?php $this->load->view("form_via_form/webaudit/main/v3/dynamic_buttons"); ?>
				<!-- /.Audit Dynamic buttons -->
			</div>

			<?php $this->load->view("layout/flash_messages"); ?>

			<div class="m-portlet m-portlet--tab">

				<form class="m-form m-form--fit m-form--label-align-right" method="post" id="fvfAuditForm" action="<?= site_url(); ?>admin/web/formviaform/main/auditform/store">

					<input type="hidden" id="csrf_token_id" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					
					<?php //@mitesh@15072026#LongBackUrlManagement - session fallback for hidden backbtn when query param omitted ?>
					<input type="hidden" name="backbtn" value="<?= htmlspecialchars((string) ((isset($_GET['backbtn']) && $_GET['backbtn']) ? $_GET['backbtn'] : (get_stored_audit_backbtn_encoded() ? get_stored_audit_backbtn_encoded() : '')), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="reference_answer_id" value="<?= htmlspecialchars((string) ((isset($_GET['reference_answer_id']) && $_GET['reference_answer_id']) ? $_GET['reference_answer_id'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="ref_module_id" value="<?= htmlspecialchars((string) ((isset($_GET['ref_module_id']) && $_GET['ref_module_id']) ? $_GET['ref_module_id'] : ''), ENT_QUOTES, 'UTF-8') ?>">
					
					<input type="hidden" name="fvf_main_form_id" value="<?= $other_data->fvf_main_form_id; ?>">
					<input type="hidden" name="fvf_section_id_audit" value="<?= $fvf_section_id_audit; ?>">
					<input type="hidden" name="fvf_main_audit_id" value="<?= $fvf_main_audit_id; ?>">
					<input type="hidden" name="fvf_schedule_id" value="<?= $fvf_schedule_id; ?>">
					<input type="hidden" name="fvf_schedule_interval_id" value="<?= $fvf_schedule_interval_id ?? ''; ?>">
					<input type="hidden" name="is_schedule_audit" value="<?= !empty($is_schedule_audit) ? 1 : 0; ?>">
					<input type="hidden" name="is_open_url" value="<?= $is_open_url; ?>">
					<input type="hidden" name="encode_url" value="<?= $encode_url; ?>">
					<input type="hidden" id="is_process_termination_val" name="is_process_termination_val" value="0">
					<input type="hidden" name="is_secondary_audit" value="<?= $is_secondary; ?>">
					<input type="hidden" name="linked_mainaudit_id" value="<?= $linked_mainaudit_id; ?>">
					<input type="hidden" name="previous_url" value="<?= $previous_url; ?>">

					<!-- Alarm Closure -->
					<input type="hidden" name="alarm_notification_id" value="<?= $alarm_notification_id; ?>">
					<input type="hidden" name="alarm_type" value="<?= $alarm_type; ?>">
					<input type="hidden" name="closure_module_id" value="<?= $closure_module_id; ?>">
					<!-- end -->

					<!--  NC form -->
					<input type="hidden" name="nc_id" value="<?= $nc_id; ?>">
					<!--  end  -->

					<input type="hidden" name="audit_duration" value="<?= time(); ?>">

					<input type="hidden" name="form_unique_number" value="<?= $form_unique_number; ?>">

					<div class="m-portlet__body pt-0">

						<div class="scrollable-content">
							<table class="main_table">
							</table>
						</div>
						<?php
						if(isset($other_data) && isset($other_data->is_api_validation) && $other_data->is_api_validation != 1)
						{ //@mitesh@17062025#RemoveAddNewRowButtonInCaseOfIsAPIValidation=1
						?>
						<button type="button" class="btn float-right m-12 add-new-row-btn" onclick="cloneForm()">Add New Row</button>
						<?php
						}
						?>
					</div>
					<?php if (!$other_data->is_hide_submit_btn) : ?>
						<div class="m-portlet__foot m-portlet__foot--fit footer_div">
							<div class="m-form__actions">
								<div class="row">
									<div class="col-md-10 col-sm-12">
										<button type="Submit" class="btn m-btn--pill btn-primary btn-lg m-btn m-btn--custom" id="submitBtn" onclick="fnCheckRpnValue(event)">
											Submit
										</button><span id="timer"></span>
										<?php if ($is_secondary) {
											$back_url = $previous_url;
										} else {
											$back_url = site_url() . 'admin/web/formviaform/main/formlist';
										} ?>
										<a href="<?= $back_url; ?>" class="btn m-btn--pill btn-secondary btn-lg m-btn m-btn--custom m-btn--label-accent">
											Cancel
										</a>
									</div>
								</div>
							</div>
						</div>
					<?php endif; ?>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Clone HTML -->
<div class="clone_html" style="display:none">
	<table>
		<tr>
			<td><button type="button" class="delete-btn btn btn-sm" onclick="deleteRow(this)" title="Delete Row ##clone_number_plus_one#"><i class="fa fa-trash"></i></button></td>
			<input type="hidden" name="no_of_clone[]" value="1">
			<?php
				$question_count = 0;
				$rpn_qtn = array();
				$questionNumber = 0;
				$isDefaultAnsAccept = $other_data->is_defaultans_accept; //@mitesh@09012025 #isDefaultAnsAccept
				$drillDownEnabledAnswerTypes = (isset($other_data->drilldown_enabled_answer_types) && $other_data->drilldown_enabled_answer_types)?$other_data->drilldown_enabled_answer_types:[]; //@mitesh@20052025#DrillDown-API-Json-Fields-Dynamic
				foreach ($sectionlist as $keyS => $value_sec) {
					
					foreach ($value_sec->question_data as $key => $value) {
						/*
						if($value->fvf_main_field_type == 'Attachment' || $value->fvf_main_field_type == "ExternalApi")
						{
							continue;
						}
						*/

						// echo "<pre>";
						// print_r($other_data);
						// echo "</pre>";

						$question_count++;
						$numberid = $key + 1;
						if ($value->is_rpn_question) {
							$rpn_qtn[] = $value->fvf_main_field_id;
						}

						$isAutoFillAnswer = $value->is_autofill_answer;//@mitesh@15052025#AutofillAns
						$queAnswer = ""; //Default Value
						//@mitesh@09012025 #isDefaultAnsAccept  //@mitesh@15052025#AutofillAns
						if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer) {
							if (
								$value->fvf_main_field_type == "Textbox" ||
								$value->fvf_main_field_type == "QrBarCode" ||
								$value->fvf_main_field_type == "QrCode" ||
								$value->fvf_main_field_type == "Bluetooth" ||
								$value->fvf_main_field_type == "Location" ||
								$value->fvf_main_field_type == "ocr_scan" ||
								$value->fvf_main_field_type == "SpecialBarcode" ||
								$value->fvf_main_field_type == "rfid" ||
								$value->fvf_main_field_type == "Email"

							) {
								$queAnswer = "NA";
							} else if ($value->fvf_main_field_type == "DateTime") {
								$queAnswer = date("Y-m-d H:i:s");
							} else if ($value->fvf_main_field_type == "Date") {
								$queAnswer = date("Y-m-d");
							} else if ($value->fvf_main_field_type == "Time") {
								$queAnswer = date("H:i:s");
							} else if ($value->fvf_main_field_type == "Number") {
								$queAnswer = 0;
							} else if ($value->fvf_main_field_type == "Scoring") {
								$queAnswer = $value->scoring_min_range;
							}
						}
					?>	
						<td>
							<input type="hidden" name="fvf_section_name[<?= $value_sec->fvf_section_id; ?>]" value="<?= $value_sec->fvf_section_name; ?>">
							<input type="hidden" name="fvf_section_id[<?= $value_sec->fvf_section_id; ?>]" class="fvf_section_id_class" value="<?= $value_sec->fvf_section_id; ?>">
							<input type="hidden" name="fvf_main_field_id[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>]" class="fvf_main_field_id_class" value="<?= $value->fvf_main_field_id; ?>">
							<input type="hidden" name="fvf_main_field_name[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>]" value="<?= $value->fvf_main_field_name; ?>">
							<input type="hidden" name="fvf_main_field_type[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>]" value="<?= $value->fvf_main_field_type; ?>">
							<input type="hidden" name="fvf_main_field_option_id[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id='fvf_main_field_option_id<?= $value->fvf_main_field_id; ?>_#clone_number#' value=''>
							<input type="hidden" name="fvf_main_field_option_value[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id='fvf_main_field_option_value<?= $value->fvf_main_field_id; ?>_#clone_number#' value=''>
							
							<div class="scrollable-item">
								<div class="question">
									<?=$value->fvf_main_field_name;?>									
								</div>
								<!-- Answer Div -->
								<div class="question-ans-options">

									<?php if ($value->fvf_main_field_type == "Textbox") { 
										$type_settings = $value->type_settings;
										$convertFunction = ''; // Default 1 as type
			
										switch ($type_settings) {
											case 2:
												$convertFunction = 'toUpperCase';
												break;
											case 3:
												$convertFunction = 'toLowerCase';
												break;
											case 4:
												$convertFunction = 'toTitleCase';
												break;
										}
										?>
										<textarea class="form-control" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" oninput="autoResize(this,<?=$value->fvf_main_field_id?>);convertText(this, '<?= $convertFunction; ?>')" id="Textbox<?= $value->fvf_main_field_id; ?>_#clone_number#" required><?= $queAnswer; ?></textarea>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Bluetooth") { ?>
										<input type="number" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id="bluetooth<?= $value->fvf_main_field_id; ?>" value="<?= $queAnswer; ?>" class="form-control" required>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Email") { ?>
										<input type="email" id="emailId<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="<?= $queAnswer; ?>" class="form-control" required>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "QrBarCode") { ?>
										<input type="text" id="QrBarCodeid<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="<?= $queAnswer; ?>" class="form-control" required>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Number") { ?>

										<?php //added by vipin@22Nov2023
										if ($other_data->is_validation_form == 1) {
											if ($value->is_validation == "1" && !empty($value->esg_answer_formula)) {
												$validation_fields[] = $value->validation_fields;
											}
										?>
											<input 
											data-sectionkey="#clone_number#"
											data-question-id="<?= $value->fvf_main_field_id; ?>"
											data-question-type="<?=$value->fvf_main_field_type?>"
											type="number" id="numberidv<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="<?= $queAnswer; ?>" class="form-control <?=in_array($value->fvf_main_field_type,$drillDownEnabledAnswerTypes)?'other_answer_type_drilldown_#clone_number#':''?>" oninput="return checkFormValidation(this,{is_number_range:<?= $value->is_number_range; ?>,number_min_range:<?= $value->number_min_range; ?>,number_max_range:<?= $value->number_max_range; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>})" esg_answer_formula="<?= $value->esg_answer_formula ?>" number_max_range="<?= $value->number_max_range ?>" number_min_range="<?= $value->number_min_range ?>" is_number_range="<?= $value->is_number_range ?>" required>
										<?php }
										//end
										else { ?>

											<?php if (false && $value->planned_value) { //@mitesh@02072024-false condition added as planned_value not exist in new api ?>

												<input 
												data-sectionkey="#clone_number#"
												data-question-id="<?= $value->fvf_main_field_id; ?>"
												data-question-type="<?=$value->fvf_main_field_type?>"
												type="number" id="numberidv<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="<?= $queAnswer; ?>" class="form-control <?=in_array($value->fvf_main_field_type,$drillDownEnabledAnswerTypes)?'other_answer_type_drilldown_#clone_number#':''?>" oninput="return checkNumberRangedata(this,{is_number_range:<?= $value->is_number_range; ?>,number_min_range:<?= $value->plan_minimim; ?>,number_max_range:<?= $value->plan_maximum; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>, planned_value:<?= $value->planned_value; ?>, displayIngreaterEqual:<?= $value->displayIngreaterEqual; ?>,displayInlesserEqual:<?= $value->displayInlesserEqual; ?>,is_remark_outrange:<?= $value->is_remark_outrange; ?>})" required>

											<?php } else { ?>

												<input 
												data-sectionkey="#clone_number#"
												data-question-id="<?= $value->fvf_main_field_id; ?>"
												data-question-type="<?=$value->fvf_main_field_type?>"
												type="number" id="numberidv<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="<?= $queAnswer; ?>" class="form-control <?=in_array($value->fvf_main_field_type,$drillDownEnabledAnswerTypes)?'other_answer_type_drilldown_#clone_number#':''?>" oninput="return checkNumberRange(this,{is_number_range:<?= $value->is_number_range; ?>,number_min_range:<?= $value->number_min_range; ?>,number_max_range:<?= $value->number_max_range; ?>,question_id:<?= $value->fvf_main_field_id; ?>,is_nc_flag:<?= $value->is_nc_flag; ?>,is_remark_outrange:<?= $value->is_remark_outrange; ?>,is_answer_remark:<?= $value->is_answer_remark; ?>,is_answer_remark_required:<?= $value->is_answer_remark_required; ?>})" required>

										<?php }
										} ?>

									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Date") { 
										$pastDays = $value->past_days;
										$futureDays = $value->future_days;
			
										$currentDate = date('Y-m-d');
										if ($pastDays == 0 && $futureDays == 0) {
											$minDate = "";
											$maxDate = "";
										} else if ($pastDays == 1 && $futureDays == 1) {
											$minDate = $currentDate;
											$maxDate = $currentDate;
										} else if ($pastDays == 0) {
											$minDate = "";
											$maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
										} else if ($futureDays == 0) {
											$minDate = date('Y-m-d', strtotime("-" . min($pastDays, ($pastDays - 1)) . "days"));
											$maxDate = "";
										} else {
											$minDate = date('Y-m-d', strtotime("-" . min($pastDays, ($pastDays - 1)) . "days"));
											$maxDate = date('Y-m-d', strtotime("+" . min($futureDays, ($futureDays - 1)) . "days"));
										}
										?>
										<input
										data-sectionkey="#clone_number#"
										data-question-id="<?= $value->fvf_main_field_id; ?>"
										data-question-type="<?=$value->fvf_main_field_type?>"
										type="date" 
										id="dateId<?= $value->fvf_main_field_id; ?>" 
										name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" 
										value="<?= $queAnswer; ?>" 
										class="form-control <?=in_array($value->fvf_main_field_type,$drillDownEnabledAnswerTypes)?'other_answer_type_drilldown_#clone_number#':''?>" 
										required 
										min="<?= $minDate ?>"
										max="<?= $maxDate ?>"
										>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "DateTime") { ?>
										<input 
											data-sectionkey="#clone_number#"
											data-question-id="<?= $value->fvf_main_field_id; ?>"
											data-question-type="<?=$value->fvf_main_field_type?>"
											type="text" 
											id="dateTimeId<?= $value->fvf_main_field_id; ?>" 
											name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" 
											value="<?= $queAnswer; ?>" 
											class="form-control m_datetimepicker_datetime <?=in_array($value->fvf_main_field_type,$drillDownEnabledAnswerTypes)?'other_answer_type_drilldown_#clone_number#':''?>" 
											required>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Time") { ?>
										<input type="text" id="timeId<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="<?= $queAnswer; ?>" class="form-control m_datetimepicker_time" required>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "QrCode") { ?>
										<input type="text" id="QRcodeId<?= $value->fvf_main_field_id; ?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="<?= $queAnswer; ?>" class="form-control" required>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Dropdown") {
										$dropdown_id[] = 'dropdownAnswertype' . $value->fvf_main_field_id;
									?>

										<!-- @mitesh@27042026-Added data-is-default-ans-accept -->
										<select 
											class="form-control select2Dropdown dropDownAnsType" 
											data-is-default-ans-accept="<?= $isDefaultAnsAccept || $isAutoFillAnswer ? 1 : 0; ?>" 
											data-clone-no="#clone_number#" 
											data-fvf_main_field_id="<?= $value->fvf_main_field_id; ?>" 
											id="dropdownAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" 
											name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" 
											required 
											onchange="return drpdownOptionSelectedForDrillDown(this,'<?= $value->fvf_main_field_id; ?>','#clone_number#')"
											>
											<option value="">--- Select Answer ---</option>
											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												//for remarks required option type #vipin@10Jan2023
												if ($value->is_answer_remark_required == 1) {
													$value_op->is_option_remark_required = 1;
												}

												//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
												$selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
												?>
												<option data-optionid='<?=$value_op->fvf_main_field_option_id?>' value="<?= $value_op->fvf_main_field_option_name; ?>" idname="<?= $value_op->fvf_main_field_option_id; ?>" jsonobject='<?= json_encode($value_op); ?>' <?= $selected ?>><?= $value_op->fvf_main_field_option_name; ?></option>
											<?php
											}
											?>
										</select>
										<div id="dropdown-error-dropdownAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>
									<?php } ?>

									<!-- @mitesh-12062024 -->
									 <!-- @maulik@20032025 ## use htmlspecialchars function in drilldown api url -->
									<?php if ($value->fvf_main_field_type == "DrillDown") {
										$dropdown_id[] = 'dropdownAnswertype' . $value->fvf_main_field_id;
									?>
										<select 
											data-question-type="<?=$value->fvf_main_field_type?>"
											data-isautofill='<?=$isAutoFillAnswer?>'
											class="required_input form-control select2Dropdown drillDown-select-#clone_number# <?=in_array($value->fvf_main_field_type,$drillDownEnabledAnswerTypes)?'dropdown_answer_type_drilldown_#clone_number#':''?>"
											data-sectionkey="#clone_number#"
											data-question-id="<?= $value->fvf_main_field_id; ?>"
											data-drilldown_api="<?= htmlspecialchars($value->drilldown_api, ENT_QUOTES, 'UTF-8'); ?>" 
											data-drilldownanswer="<?=$queAnswer?>" 
											data-drilldownqueid="<?= $value->drilldown_relational_qn_id; ?>" 
											id="dropdownAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" 
											name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" 
											onchange="return drpdownOptionSelectedForDrillDown(this,'<?= $value->fvf_main_field_id; ?>','#clone_number#')" 
											maxqnum="<?= $value->fvf_max_question_number; ?>" 
											required
										>
											<option value="">--- Select Answer ---</option>
										</select>
										<div id="dropdown-error-dropdownAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>
									<?php } ?>
									<!-- @mitesh-12062024 -->

									<?php if ($value->fvf_main_field_type == "Resource") { ?>
										<select class="form-control select2Dropdown" id="resourceAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname","#clone_number#")' required>
											<option value="">--- Select Resource ---</option>
											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
											?>
												<option 
													value="<?= $value_op->fvf_main_field_option_name; ?>" 
													idname="<?= $value_op->fvf_main_field_option_id; ?>" 
													<?= $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '' ?>
												>
												<?= $value_op->fvf_main_field_option_name; ?>
												</option>
											<?php
											}
											?>
										</select>
										<div id="dropdown-error-resourceAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "User") { ?>
										<select class="form-control select2Dropdown" id="userAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname","#clone_number#")' required>
											<option value="">--- Select User ---</option>
											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
												$selected =  $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
											?>
												<option 
													value="<?= $value_op->fvf_main_field_option_name; ?>" 
													idname="<?= $value_op->fvf_main_field_option_id; ?>"
													<?= $selected ?>
												>
												<?= $value_op->fvf_main_field_option_name; ?>
											</option>
											<?php
											}
											?>
										</select>
										<div id="dropdown-error-userAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Material") { ?>
										<select class="form-control select2Dropdown" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id="materialAnswerTypeMain<?= $value->fvf_main_field_id; ?>_#clone_number#" onchange="materialSelected(this,'Main','<?= $value->fvf_main_field_id; ?>','#clone_number#')" required>
											<option value="">--- Select Material ---</option>
											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
												$selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
											?>
												<option 
													value="<?= $value_op->fvf_main_field_option_name; ?>" 
													data-id="<?= $value_op->fvf_main_field_option_id; ?>"
													<?= $selected ?>
													>
													<?= $value_op->fvf_main_field_option_name; ?>
												</option>
											<?php
											}
											?>
										</select>
										<?php if ($value->is_fetchqty_btn) : ?>
											<div class="materialqtydiv mt-3" id="materialqtyDivMain<?= $value->fvf_main_field_id; ?>_#clone_number#" style="display: none;">
												<button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'Main','<?= $value->fvf_main_field_id; ?>','#clone_number#')">Fetch Quantity</button>
												<p class="material-qtylabel" id="materialQtyLabelMain<?= $value->fvf_main_field_id; ?>_#clone_number#"></p>
											</div>
										<?php endif; ?>
										<?php if ($value->is_value) : ?>
											<div class="mt-2">
												<input type="text" name="is_value[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" placeholder="Material Value" value="" class="form-control" required>
											</div>
										<?php endif; ?>
										<div id="dropdown-error-materialAnswerTypeMain<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>

									<?php } ?>

									<?php 
									//sku type answer #vipin@22Mar2024 
									if ($value->fvf_main_field_type == "sku") { ?>
										<select class="form-control select2Dropdown <?=($value->is_sku == '1')?'isSkuValidation':''?>" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id="skuAnswerTypeMain<?= $value->fvf_main_field_id; ?>_#clone_number#"  onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","data-id","#clone_number#")' required>
											<option value="">--- Select SKU ---</option>
											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
												$selected =  $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
											?>
												<option 
													value="<?= $value_op->fvf_main_field_option_name; ?>" 
													data-id="<?= $value_op->fvf_main_field_option_id; ?>" 
													jsonobject='<?= json_encode($value_op); ?>' 
													<?= $selected; ?>
													>
													<?= $value_op->fvf_main_field_option_name; ?>
												</option>
											<?php
											}
											?>
										</select>
										<?php if ($value->is_fetchqty_btn) : ?>
											<div class="materialqtydiv mt-3" id="SKU_materialqtyDivMain<?= $value->fvf_main_field_id; ?>_#clone_number#" style="display: none;">
												<button type="button" class="btn default mb-2" onclick="fetchMaterialQty(this,'Main','<?= $value->fvf_main_field_id; ?>','_#clone_number#')">Fetch Quantity</button>
												<p class="material-qtylabel" id="SKU_materialQtyLabelMain<?= $value->fvf_main_field_id; ?>_#clone_number#"></p>
											</div>
										<?php endif; ?>
										<?php if ($value->is_value) : ?>
											<div class="mt-2">
												<input type="text" name="is_value[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" placeholder="Material Value" value="" class="form-control" required>
											</div>
										<?php endif; ?>
										<div id="dropdown-error-skuAnswerTypeMain<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>

									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Api") { ?>
										<select 
										data-question-type="<?=$value->fvf_main_field_type?>"
                                		data-section-id="<?= $value_sec->fvf_section_id; ?>"
										class="api_answer_type-#clone_number# form-control select2Dropdown <?=in_array($value->fvf_main_field_type,$drillDownEnabledAnswerTypes)?'dropdown_answer_type_drilldown_#clone_number#':''?>" 
										id="apiAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" 
										name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" 
										onchange="return apiDropdownChange(this,'<?= $value->fvf_main_field_id; ?>','#clone_number#')" 
										data-sectionkey="#clone_number#"
                                		data-question-id="<?= $value->fvf_main_field_id; ?>"
										required>
											<option value="">--- Select Value ---</option>
											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
												$selected = ($queAnswer && $value_op->fvf_main_field_option_name == $queAnswer) ? 'selected' : '';
											?>
												<option 
													data-optionid='<?=$value_op->fvf_main_field_option_id?>' 
													data-optionvalue='<?=$value_op->fvf_main_field_option_id?>' 
													value="<?= $value_op->fvf_main_field_option_name; ?>" 
													api_parameters_object='<?= json_encode($value_op->api_parameters_object); ?>'
													<?= $selected; ?>
													>
													<?= $value_op->fvf_main_field_option_name; ?>
												</option>
											<?php
											}
											?>
										</select>
										<div class="mt-3 apitype_labeldata<?= $value->fvf_main_field_id; ?>_#clone_number#">
										</div>
										<div id="dropdown-error-apiAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>
									<?php } ?>

									<!-- Remove ExternalApi answertype from UI -->
									<?php
									//@kiran@08012024 - ExternalApi related changes
									if ($value->fvf_main_field_type == "ExternalApi" && false) {
									?>
										<input type="text" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id="externalApiAnswer<?= $value->fvf_main_field_id; ?>" placeholder="Answer Value" value="<?= $queAnswer ?>" class="form-control" required>
										<button type="button" class="btn default mb-2" onclick="fetchExternalApiData(this,<?= $value->fvf_main_field_id; ?>)">Fetch Data</button>
										<div class="mt-3 external_apidata<?= $value->fvf_main_field_id; ?>">
										</div>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Radio") { ?>
										<style type="text/css">
											/* HIDE RADIO */
											.img-radio {
												position: absolute;
												opacity: 0;
												width: 0;
												height: 0;
											}

											/* IMAGE STYLES */
											.radi_ans>[type=radio]+img {
												cursor: pointer;
												border: 2px solid black;
											}

											/* CHECKED STYLES */
											.radi_ans>[type=radio]:checked+img {
												outline: 2px solid #f00;
												padding: 2px;
											}
										</style>

										<div class="col-md-12 row radio-div">
											<?php if ($value->radio_viewtype == 1) : ?>
												<style type="text/css">
													.radio-view-button>input[type="radio"] {
														display: none !important;
														/* Hide the default radio button */
													}

													.radio-view-button {
														display: inline-block;
														padding: 10px 20px;
														background-color: #eee;
														border: 1px solid #ccc;
														cursor: pointer;
														width: 100%;
														text-align: center;
														color:black;
													}

													.radio-view-button>input[type="radio"]:checked+label {
														background-color: #ccc;
													}
												</style>
											<?php endif; ?>

											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												//for remarks required option type #vipin@10Jan2023
												if ($value->is_answer_remark_required == 1) {
													$value_op->is_option_remark_required = 1;
												}

												//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
											?>
												<div class="col-md-12 col-sm-12 radio-img-div <?= $value->radio_viewtype == 1 ? 'col-md-12' : ''; ?>">
													<?php if ($value_op->fvf_main_field_option_image) : ?>
														<label class="radi_ans ">
															<input 
																data-radioid="<?= $value->fvf_main_field_id; ?>_#clone_number#" 
																data-optionid='<?=$value_op->fvf_main_field_option_id?>' 
																type="radio" 
																name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][#clone_number#]" 
																value="<?= $value_op->fvf_main_field_option_name; ?>" 
																idname="<?= $value_op->fvf_main_field_option_id; ?>" 
																rel="<?= $value_op->is_notok_flag; ?>" 
																data-rel="<?= $value->workflow_type; ?>" 
																class="img-radio radioInput radioid_<?= $value->fvf_main_field_id; ?>_#clone_number#"
																<?= $value_op->fvf_main_field_option_name == $queAnswer ? 'checked' : '' ?>
																>
															<?php
															$a = str_replace('#', '', $value_op->is_color_flag);
															?>
															<img id="<?php echo 'color_code_' . $value->fvf_main_field_id . '_' . $value_op->enable_color_code_flag . '_' . $a; ?>" width="100" height="100" src="<?= $value_op->fvf_main_field_option_image; ?>" alt="<?= $value_op->fvf_main_field_option_name; ?>">
															<input type="hidden" id="colorvalchangeinfo">
														</label>
													<?php else : ?>

														<?php
														if (in_array($value_op->fvf_main_field_option_name, ["OK", "Ok"])) :
															$accessKey = 'z';
														elseif (in_array($value_op->fvf_main_field_option_name, ["NOTOK", "NOT OK", "NotOk", "Not OK", "Not Ok"])) :
															$accessKey = 'x';
														else :
															$accessKey = 'c';
														endif;
														$onselect_submit = "";
														if ($value->is_submit_onselect) :
															$onselect_submit = 'onchange="this.form.submit()"';
														endif;
														?>

														<label class="radi_ans <?= $value->radio_viewtype == 1 ? 'radio-view-button' : ''; ?>">
															<?php
															$a = str_replace('#', '', $value_op->is_color_flag);
															$isChecked = $value_op->fvf_main_field_option_name == $queAnswer;
															?>
															<input 
																data-radioid="<?= $value->fvf_main_field_id; ?>_#clone_number#" 
																<?= $onselect_submit; ?> 
																class="radioInput radioId<?= $value->fvf_main_field_id; ?> radioid_<?= $value->fvf_main_field_id; ?>_#clone_number#" 
																accesskey="<?= $accessKey; ?>" 
																type="radio" 
																name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][#clone_number#]" 
																value="<?= $value_op->fvf_main_field_option_name; ?>" 
																rel="<?= $value_op->is_notok_flag; ?>" 
																data-rel="<?= $value->workflow_type; ?>" 
																maxqnum="<?= $value->fvf_max_question_number; ?>" 
																radiovalue="<?= $value_op->fvf_main_field_option_value; ?>" 
																data-optionid='<?=$value_op->fvf_main_field_option_id?>' 
																onchange="return radioOptionSelected(this,'<?= $value->fvf_main_field_id; ?>','<?= $value_op->enable_color_code_flag; ?>','<?= $value_op->is_color_flag; ?>', '<?= $a ?>', '<?= $value_op->is_option_remark_required; ?>','#clone_number#')" 
																idname="<?= $value_op->fvf_main_field_option_id; ?>" 
																remarkcheck="<?= $value_op->is_option_remark_required; ?>" 
																style="width: 15px;height: 15px;" 
																required
																id="radio_answer_type_<?= $value->fvf_main_field_id; ?>_<?= $value_op->fvf_main_field_option_id ?>"
																<?= $isChecked ? 'checked' : '' ?>
																>

															<span id="<?php echo 'color_code_' . $value->fvf_main_field_id . '_' . $value_op->enable_color_code_flag . '_' . $a; ?>"><?= $value_op->fvf_main_field_option_name; ?></span>

															<input type="hidden" id="colorvalchangeid">
															<?php if ($isChecked) {
															?>
																<script>
																	document.addEventListener('DOMContentLoaded', function() {
																		callRadioOptionSelect('#radio_answer_type_<?= $value->fvf_main_field_id; ?>_<?= $value_op->fvf_main_field_option_id ?>', '<?= $value->fvf_main_field_id; ?>', '<?= $value_op->enable_color_code_flag; ?>', '<?= $value_op->is_color_flag; ?>', '<?= $a ?>', '<?= $value_op->is_option_remark_required; ?>', '<?= $taskResponsibleId ?>', 'onload', '<?= $uniqueSectionCount ?>', '<?= $value_op->fvf_main_field_option_id ?>');
																	});
																</script>

															<?php } ?>
														</label>
													<?php endif; ?>
												</div>
											<?php
											}
											?>
											<div id="radio-button-error<?= $value->fvf_main_field_id ?>_#clone_number#" class="custom-error">Please select a value</div>
										</div>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Checkbox") { ?>
										<input type="hidden" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" class="checkboxquestionvalue<?= $value->fvf_main_field_id; ?>" value="">
										<?php
										foreach ($value->field_options as $key_op => $value_op) {
											//for remarks required option type #vipin@10Jan2023
											if ($value->is_answer_remark_required == 1) {
												$value_op->is_option_remark_required = 1;
											}

											//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
											if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queMultipleAnswer && $key_op == 0) {
												$queMultipleAnswer = [$value_op->fvf_main_field_option_name];
											}
										?>
											<div class="" style="display: block;width: 100%;">
												<input 
													data-checkboxid="<?= $value->fvf_main_field_id; ?>_#clone_number#" 
													type="checkbox" 
													value="<?= $value_op->fvf_main_field_option_name; ?>" 
													style="width: 20px; height: 20px;" 
													class="checkboxInput checkboxquestion<?= $value->fvf_main_field_id; ?> checkboxid_<?= $value->fvf_main_field_id; ?>_#clone_number#"" 
													onclick="checkboxchecked(this,<?= $value->fvf_main_field_id; ?>,'#clone_number#')" 
													remarkcheck="<?= $value_op->is_option_remark_required; ?>" 
													idname="<?= $value_op->fvf_main_field_option_id; ?>"
													<?= in_array($value_op->fvf_main_field_option_name, $queMultipleAnswer) ? 'checked' : '' ?>
													>
												<strong class="chkbx">
													<font><?= $value_op->fvf_main_field_option_name; ?></font>
												</strong>
											</div>
										<?php
										}
										?>
										<div id="checkbox-button-error<?= $value->fvf_main_field_id ?>_#clone_number#" class="custom-error">Please select a value</div>

									<?php } ?>

									<?php
									if ($value->fvf_main_field_type == 'Scoring') {
										//check if question of range exist in form #vipin@09May2023
										$is_range = 1;
										$range_que[] = $value->fvf_main_field_id;
										//@mitesh@15052025#AutofillAns
										if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer) {
											$queAnswer = $value->scoring_min_range;
										}
									?>
										<div class="mt-3">
											<div class="border-top-0">
												<div class="range_sliderdiv range_sliderdiv_#clone_number#">
													<input 
														class="ex5 total_score" 
														id="vrange_slider<?= $value->fvf_main_field_id; ?>_#clone_number#" 
														type="text" 
														name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" 
														data-slider-min="<?= $value->scoring_min_range; ?>" 
														data-slider-max="<?= $value->scoring_max_range; ?>" 
														data-slider-step="<?= $value->scoring_step_range; ?>" 
														data-slider-value="<?= $queAnswer ? $queAnswer : 0 ?>" 
														onchange="return rangeslidervalue(this)"
													/>

													<div class="slider_error custom-error">Please select a value</div>
												</div>
											</div>
										</div>
									<?php } ?>

									<!-- Remove attachment answer type from UI -->
									<?php if ($value->fvf_main_field_type == "Attachment" && false) { ?>
										<div class="mt-3">
											<input type="hidden" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="" id="audit_temp_file_id<?= $value->fvf_main_field_id; ?>">
											<input type="file" name="answer_attachment[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id="answer_attachment_file<?= $value->fvf_main_field_id; ?>" class="form-control" onchange="readFileUploadQues(this,'<?= $value->fvf_main_field_id; ?>');">
										</div>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Linked") { ?>
										<select class="form-control select2Dropdown <?=($value->is_sku == '1')?'isSkuValidation':''?>" id="linkedAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname","#clone_number#")' required>
											<option value="">--- Select Value ---</option>
											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
												$selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
											?>
												<option 
													value="<?= $value_op->fvf_main_field_option_name; ?>" 
													idname="<?= $value_op->fvf_main_field_option_id; ?>" 
													jsonobject='<?= json_encode($value_op); ?>'
													<?= $selected ?>
													>
													<?= $value_op->fvf_main_field_option_name; ?>
												</option>
											<?php
											}
											?>
										</select>
										<div id="dropdown-error-linkedAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "Shift") { ?>
										<select class="form-control select2Dropdown" id="shiftAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" onchange='getOptionId(this,<?= $value->fvf_main_field_id; ?>,"selected","idname","#clone_number#")' required>
											<option value="">--- Select Shift ---</option>
											<?php
											foreach ($value->field_options as $key_op => $value_op) {
												//@mitesh@09012025 #isDefaultAnsAccept //@mitesh@15052025#AutofillAns
												if (($isDefaultAnsAccept || $isAutoFillAnswer) && !$queAnswer && $key_op == 0) {
													$queAnswer = $value_op->fvf_main_field_option_name;
												}
												$selected = $value_op->fvf_main_field_option_name == $queAnswer ? 'selected' : '';
											?>
												<option 
													value="<?= $value_op->fvf_main_field_option_name; ?>" 
													idname="<?= $value_op->fvf_main_field_option_id; ?>"
													<?= $selected; ?>
													>
													<?= $value_op->fvf_main_field_option_name; ?>
												</option>
											<?php
											}
											?>
										</select>
										<div id="dropdown-error-shiftAnswertype<?= $value->fvf_main_field_id; ?>_#clone_number#" class="custom-error">Please select a value</div>
									<?php } ?>

									<?php if ($value->fvf_main_field_type == "MultipleImage") { ?>
										<div class="mt-3 ">
											<!-- <label class="form-label" style="width:100%;">Answer</label> -->
											<div class="multiImageClone<?= $value->fvf_main_field_id; ?>">
												<div class="MultipleImageDiv<?= $value->fvf_main_field_id; ?> mb-4">
													<input type="hidden" name="answer[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="" id="audit_temp_image_id<?= $value->fvf_main_field_id; ?>">
													<input type="file" name="answer_multi_image[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id="answer_file<?= $value->fvf_main_field_id; ?>" class="form-control" onchange="readImageUploadQues(this,'<?= $value->fvf_main_field_id; ?>');" style="width: 83%;float: left;" required>
													<i class="fa fa-camera ml-2 mt-2" onclick="fnStartCamera(this,'<?= $value->fvf_main_field_id; ?>')" style="font-size:30px;"></i>
													<div class="imagepreviewdiv<?= $value->fvf_main_field_id; ?>"></div>
												</div>
												<!-- Camera -->
												<div class="cameraDiv<?= $value->fvf_main_field_id; ?> col-md-12 p-0" style="display:none;">
													<div class="cameraView<?= $value->fvf_main_field_id; ?> col-md-12 p-0">
														<video id="video<?= $value->fvf_main_field_id; ?>" width="320" height="240" style="border:2px solid lightgrey;padding: 5px;" autoplay></video>
														<button type="button" class="btn btn-default" onclick="fnCapureImage(this,'<?= $value->fvf_main_field_id; ?>')" accesskey="a">Capture</button>
														<button type="button" class="btn btn-default" onclick="closeCamera(this,'<?= $value->fvf_main_field_id; ?>')">Cancel</button>
														<!-- <button type="button" class="btn btn-primary" onclick="fnUploadCapturedImages(this,'<?= $value->fvf_main_field_id; ?>')">Upload All</button> -->
													</div>
													<div class="canvasView col-md-12 p-0 mt-3">
														<canvas id="capture<?= $value->fvf_main_field_id; ?>" width="500" height="300" style="display: none;"></canvas>
														<div class="cameraImagePreview<?= $value->fvf_main_field_id; ?>" style="flex-wrap: wrap;display: inline-flex;"></div>
													</div>
												</div>
												<!-- End -->
											</div>
										</div>
									<?php } ?>

									<!-- Remove Anwer image attachment option -- so that added "&& false" condition to below -->
									<?php if ($value->image_attachment && false) : ?> 
										<div class="mt-3">
											<?php if ($value->is_local_directory && $value->local_directory_path) : ?>
												<?php $fvf_main_field_id_is_dir = $value->fvf_main_field_id; ?>
												<input type="hidden" id="local_directory_path<?= $value->fvf_main_field_id; ?>" value="<?= $value->local_directory_path; ?>">
												<div class="directoryImagesDiv<?= $value->fvf_main_field_id; ?>">
													<input type="hidden" name="is_local_directory[<?= $fvf_section_id; ?>][0-0][<?= $fvf_main_field_id; ?>][]" value="<?= $value->is_local_directory; ?>">
													<div class="load-directory-images<?= $value->fvf_main_field_id; ?> row col-md-12">
														<!-- Ajax content -->
													</div>
												</div>
											<?php else : ?>
												<div class="answerImageClone<?= $value->fvf_main_field_id; ?>">
													<div class="AnswerImageDiv<?= $value->fvf_main_field_id; ?> mb-4">
														<input type="hidden" name="audit_temp_image[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" value="" class="audit_temp_image_cls" id="audit_temp_image_id<?= $value->fvf_main_field_id; ?>">
														<input type="hidden" value="" class="audit_temp_image_file_cls" id="audit_temp_image_file_id<?= $value->fvf_main_field_id; ?>">
														<input type="file" name="answer_image[<?= $value_sec->fvf_section_id; ?>][0-0][<?= $value->fvf_main_field_id; ?>][]" id="answer_file<?= $value->fvf_main_field_id; ?>" class="form-control" onchange="readImageUploadQues(this,'<?= $value->fvf_main_field_id; ?>');" <?= $value->image_attachment_mandatory ? "required" : ""; ?> style="width: 83%;float: left;">
														<i class="fa fa-camera ml-2 mt-2" onclick="fnStartCamera(this,'<?= $value->fvf_main_field_id; ?>')" style="font-size:30px;"></i>
														<div class="imagepreviewdiv<?= $value->fvf_main_field_id; ?>"></div>
													</div>
													<!-- Camera -->
													<div class="cameraDiv<?= $value->fvf_main_field_id; ?> col-md-12 p-0" style="display:none;">
														<!-- Add field id to hide only camera #vipin@12may2023 -->
														<div class="cameraView<?= $value->fvf_main_field_id; ?> col-md-12 p-0">
															<video id="video<?= $value->fvf_main_field_id; ?>" width="320" height="240" style="border:2px solid lightgrey;padding: 5px;" autoplay></video>
															<button type="button" class="btn btn-default" onclick="fnCapureImage(this,'<?= $value->fvf_main_field_id; ?>')" accesskey="a">Capture</button>
															<button type="button" class="btn btn-default" onclick="closeCamera(this,'<?= $value->fvf_main_field_id; ?>')">Cancel</button>
															<!-- <button type="button" class="btn btn-primary" onclick="fnUploadCapturedImages(this,'<?= $value->fvf_main_field_id; ?>')">Upload All</button> -->
														</div>
														<div class="canvasView col-md-12 p-0 mt-3">
															<canvas id="capture<?= $value->fvf_main_field_id; ?>" width="500" height="300" style="display: none;"></canvas>
															<div class="cameraImagePreview<?= $value->fvf_main_field_id; ?>" style="flex-wrap: wrap;display: inline-flex;"></div>
														</div>
													</div>
													<!-- End -->
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<!-- End external icons -->
								</div>
								<!-- /.Answer Div -->
							</div>
						</td>
					<?php
					$questionNumber++;		
					}
				}
			?>
		</tr>
	</table>
</div>
<!-- /.Clone HTML -->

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

<?php $this->load->view("layout/footer"); ?>

<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.css">
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.js"></script>

<!-- New JS Code -->
<script type="text/javascript">
	var addMoreLimit = 20;
	var auditFormCount = 0;
	var sliderInteracted = {};
	var sliders = []; 
	var isDefaultAnsAccept = "<?= $other_data->is_defaultans_accept == 1 ? true : false ?>";

	$(function(){
		// $("#fvfAuditForm").submit(function(e){
		// 	$(".main_table tr:last .select2Dropdown").select2("destroy");
		// 	if(!$("#fvfAuditForm").valid())
		// 	{
		// 		bindSelect2();
		// 	}
		// })
		cloneForm();
		$("form").removeAttr("novalidate");//As it create issue in checking required fields so remove it via jquery
	});

	function cloneForm()
	{
		if(auditFormCount<addMoreLimit)
		{
			let html = $(".clone_html table tr").html();
			html = html.replace(/#clone_number#/g, (auditFormCount));
			html = html.replace(/#clone_number_plus_one#/g, (auditFormCount+1));

			$(".main_table").append(`<tr>`+html+`<\tr>`);
			if(auditFormCount>0)
			{
				$(".main_table tr:last .delete-btn").show();
			}
			bindSelect2();

			// var lastrow = $(".main_table tr:last");
			// 	lastrow.find("input, select, textarea").each(function() {
			// 		$(this).rules("add", {
			// 			required: true
			// 		});
			// 	});

			bindSlider(auditFormCount);

			/* // To remove double slider
			if(auditFormCount > 0){
				$(".range_sliderdiv_"+auditFormCount).find('.slider-horizontal:first').remove();
			}
			*/

			auditFormCount++;

			$("#fvfAuditForm").validate({
				// No custom rules, so it will use the 'required' attribute for validation
				errorClass: "error",
				validClass: "valid"
			});

			checkForAutoFillAns(auditFormCount-1); //@mitesh@27042026-Pass clone number to check for auto fill answer
		}
		else
		{
			swal.fire(`You can add maximum of ${addMoreLimit} rows at a time.`);
		}		
	}

	function bindSelect2() {
		$(".main_table tr:last .select2Dropdown").select2();
	}

	function deleteNthProperty(obj, n) {
		const keys = Object.keys(obj);
		if (n < 0 || n >= keys.length) {
			console.error('Index out of range');
			return;
		}
		const keyToDelete = keys[n];
		delete obj[keyToDelete];
	}

	function bindSlider()
	{
		$(".range_sliderdiv_" + auditFormCount + " input.ex5").each(function() {
			// Get the min and max values from the input element's data attributes
			var min = $(this).data('slider-min');
			var max = $(this).data('slider-max');

			// Initialize the slider and store it in the sliders array
			var slider = $(this).slider({
				tooltip: 'always',
				ticks: [min, max],  // Ticks at min and max
				ticks_labels: [min, max],  // Labels for min and max @mitesh@11082025
			});

			// Push the initialized slider into the sliders array
			sliders.push(slider);
		});

		if(sliders.length){
			sliders.each(function(index) {
				var sliderId = $(this).attr("id");
				sliderInteracted[sliderId] = false;
	
				$(this).on("slide", function() {
					sliderInteracted[sliderId] = true;
				});
				$(this).on("slideStart", function() {
					sliderInteracted[sliderId] = true;
				});			
			});
		}
		
	}

	function deleteRow(button) {
    	// Get the parent <tr> element
		var row = button.parentNode.parentNode;
		// Check if the row is the first row
		if (row.rowIndex === 0) {
			swal.fire("You cannot delete the first row.");
		} else {
			swal.fire({
				title: 'Are you sure?',
				text: "You won't be able to revert this!",
				// icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Yes, delete it!',
				cancelButtonText: 'No, cancel!',
				allowOutsideClick: false, // This prevents closing the modal on outside click
			}).then((result) => {
				if (result.isConfirmed) {
					deleteNthProperty(sliderInteracted, row.rowIndex);//Delete releted sliderinterected object from array

					// If the user confirms, remove the row
					row.parentNode.removeChild(row);
					swal.fire("Deleted");
					auditFormCount--;
				}
			});
		}
	}
</script>
<!-- /.New JS Code -->

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder: "--- Select Value ---"
	});

	$(document).on('focus', '.m_datepicker_date_targetdate', function() {
		$(this).datepicker({
			todayHighlight: true,
			format: 'yyyy-mm-dd',
			autoclose: true
		})
	});

	var is_min_max_sku = <?= $other_data->is_min_max_sku ?>;
	var is_min_max_avg = <?= $other_data->is_min_max_avg ?>;

	// $("#fvfAuditForm").on("submit", function(event) {
	// 	allSlidersInteracted = true;
	// 	console.log(sliderInteracted);
	// 	for (var sliderId in sliderInteracted) {
	// 		if(!sliderInteracted[sliderId]){ //User not interacted with any slider
	// 			allSlidersInteracted = false;
	// 			$("#"+sliderId).siblings(".slider_error").show();
	// 		}
	// 		else
	// 		{
	// 			$("#"+sliderId).siblings(".slider_error").hide();
	// 		}
	// 	}

	// 	if (!allSlidersInteracted) {
	// 		event.preventDefault();
	// 		// swal.fire("Please interact with all sliders");
	// 		return false;
	// 	}
	// });

	$(document).on('focus', '.m_datetimepicker_time', function() {
		$(this).timepicker({
			showMeridian: false,
			minuteStep: 1,
			todayHighlight: true,
			autoclose: true
		})
	});
	$(document).on('focus', '.m_datetimepicker_datetime', function() {
		$(this).datetimepicker({
			todayHighlight: true,
			autoclose: true
		})
	});
	$(document).on('focus', '.m_datetimepicker_date', function() {
		$(this).datepicker({
			todayHighlight: true,
			autoclose: true
		})
	});
</script>

<script type="text/javascript">
	function checkboxchecked(thisa, id,clone_number) {
		var id1 = ".checkboxquestion" + id;
		var data = $(thisa).parents('.question-ans-options').find(id1 + ':checked').map(function() {
			return this.value;
		}).get().join(',');
		getOptionId(thisa, id, 'checked', 'idname',clone_number);
		//vipin@10Jan2023
		var remarkcheck = false;
		remarkcheck = $(thisa).parents('.question-ans-options').find(id1 + ':checked').toArray().some(function(checkbox) {
			return $(checkbox).attr("remarkcheck") == 1;
		});
		var remarkdiv = $(thisa).parent().find('#AnswerRemarkDiv' + id).find('textarea');
		if (remarkcheck) {
			$(thisa).parent().parent().find('.AnswerRemarkAdd' + id).addClass('active-icon');
			$(thisa).parent().parent().find('#AnswerRemarkDiv' + id).css('display', 'block');
			$(thisa).parent().parent().find('.AnswerRemarkAdd' + id).attr('onclick', "return answerRemarkClicked(this,'" + id + "',false)");
			remarkdiv.attr('required', true);
		} else {
			$(thisa).parent().parent().find('.AnswerRemarkAdd' + id).removeClass('active-icon');
			$(thisa).parent().parent().find('#AnswerRemarkDiv' + id).css('display', 'none');
			$(thisa).parent().parent().find('.AnswerRemarkAdd' + id).attr('onclick', "return answerRemarkClicked(this,'" + id + "',true)");
			remarkdiv.val('');
			remarkdiv.removeAttr('required');
		}
		//end

		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalue" + id).val("");
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalue" + id).val(data);
	}

	function checkboxcheckedoptionquestion(thisa, id) {
		var id1 = ".checkboxquestionopquestion" + id;
		var data = $(thisa).parents('.question-ans-options').find(id1 + ':checked').map(function() {
			return this.value;
		}).get().join(',');
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn" + id).val("");
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn" + id).val(data);
	}
</script>
<script type="text/javascript">
	function readImageUploadQues(input, id) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e) {
				$(input).closest('div').find('#imagepreview' + id)
					.attr('src', e.target.result)
					.width(100)
					.height(100);
			};
			reader.readAsDataURL(input.files[0]);
			uploadAnswerImage(input, input.files[0], id);
		}
	}

	function uploadAnswerImage(thisa, file, id) {
		var data = new FormData();
		data.append('answer_image', $(thisa).closest('div').find("#answer_file" + id).get(0).files[0]);
		data.append('csrf_token', $("#csrf_token_id").val());
		uploadImageAjax(thisa, data, id);
	}

	function uploadImageAjax(thisa, data, id) {
		$.ajax({
			url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
			type: "POST",
			data: data,
			processData: false,
			contentType: false,
			success: function(res) {

				var data = JSON.parse(res);
				var image_name_div = $(thisa).parent('div').parent('div').find("#audit_temp_image_id" + id);
				var image_file_name_div = $(thisa).parent('div').parent('div').find("#audit_temp_image_file_id" + id).val();
				var old_names = image_name_div.val();
				list = old_names.split(',');
				list.splice(list.indexOf(image_file_name_div), 1);
				old_names = list.join(',');
				if (data.audit_temp_image != '' && data.audit_temp_image != undefined) {
					$("#csrf_token_id").val(data.csrf_token);
					// concat image of camera uploaded. #vipin@15may2023
					var new_names = old_names != '' ? old_names + "," + data.audit_temp_image : data.audit_temp_image;
					image_name_div.val(new_names);

					$(thisa).closest('div').find("#audit_temp_image_id" + id).val(new_names);
					$(thisa).closest('div').find("#audit_temp_image_file_id" + id).val(data.audit_temp_image);
					var inputElement = document.querySelector('#answer_file' + id);
					if (inputElement && inputElement.hasAttribute('required')) {
						inputElement.setAttribute('data-custom-validation11', 'true');
						inputElement.removeAttribute('required');
					}

				} else {
					alert('Something is wrong!!!');
					// var image_file_name_div = $('.cameraDiv'+id).parent('div').find("#audit_temp_image_file_id"+id).val();
					$(thisa).closest('div').find("#audit_temp_image_file_id" + id).val('');
					$(thisa).closest('div').find("#audit_temp_image_id" + id).val(old_names);
					// $(thisa).closest('div').find("#answer_file"+id).prop('required',true);
					$(thisa).closest('div').find("#answer_file" + id).val('');
					if (old_names == undefined || old_names == '') {
						var inputElement = document.querySelector('#answer_file' + id);
						if (inputElement && inputElement.hasAttribute('data-custom-validation11')) {
							inputElement.setAttribute('required', 'true');
							inputElement.removeAttribute('data-custom-validation11');
						}
						// $(thisa).closest('div').find("#answer_file"+id).removeAttr("data-custom-validation11");
						// $(thisa).closest('div').find("#answer_file"+id).attr("required", "true");;
					}
				}
			}
		});
	}

	function readFileUploadQues(input, id) {
		if (input.files && input.files[0]) {
			uploadAnswerAttachment(input, input.files[0], id);
		}
	}

	function uploadAnswerAttachment(thisa, file, id) {
		var data = new FormData();
		data.append('answer_attachment', $(thisa).closest('div').find("#answer_attachment_file" + id).get(0).files[0]);
		data.append('csrf_token', $("#csrf_token_id").val());
		$.ajax({
			url: site_url + "admin/web/formviaform/tempfile/upload?is_open_url=<?= $is_open_url ?>",
			type: "POST",
			data: data,
			processData: false,
			contentType: false,
			success: function(res) {
				var data = JSON.parse(res);
				$("#csrf_token_id").val(data.csrf_token);
				$(thisa).closest('div').find("#audit_temp_file_id" + id).val(data.audit_temp_file);
			}
		});
	}
</script>
<script type="text/javascript">
	var totalScoreAr = [];
	var totalScoreGivenAr = [];
</script>
<script type="text/javascript">
	var numberid = <?= $question_count ?>;

	function createDrillDownOptions(data,defaultSelectFirstOption = false)
    {
        let optionHtml = "<option data-optionid='' data-optionvalue='' value='' selected>--- Select Answer ---</option>";
        data.forEach((value, key) => {
            //optionHtml+="<option data-optionid='"+value.fvf_main_field_option_id+"' data-optionvalue='" + value.fvf_main_field_option_value + "' value='"+value.fvf_main_field_option_name+"'>"+value.fvf_main_field_option_name+"</option>";

			//@mitesh@02052025#DrilldownOptionValue = Passed data-optionvalue 
            optionHtml += "<option data-optionid='" + value.fvf_main_field_option_id + "' data-optionvalue='" + value.fvf_main_field_option_value + "' value='" + value.fvf_main_field_option_name + "'";
            //@mitesh@09012025 #isDefaultAnsAccept Add `selected` attribute for the first option
            if (key === 0 && defaultSelectFirstOption) {
                optionHtml += " selected";
                // if (questionSelector) //@mitesh@29012025
                // {
                //     selected_option_id = value.fvf_main_field_option_id;
                //     $('#fvf_main_field_option_id_' + questionSelector).val(selected_option_id);
                // }
            }
            optionHtml += ">" + value.fvf_main_field_option_name + "</option>";

        });

        return optionHtml;
    }
    
    function getDrillDownSelect(question_id,question_type,clone_number,thiselement=null)
    {
		
        if($(".drillDown-select-"+clone_number).length)
        {
            $(".drillDown-select-"+clone_number).each(function() {
                var selectedDrillDown = $(this);
                var selectedValue = "";
                var selectedOptionId = "";
                if(question_type == 'dropdown')
                {
                    selectedValue = $("#dropdownAnswertype"+question_id+"_"+clone_number).val();
					selectedOptionId = $("#dropdownAnswertype"+question_id+"_"+clone_number).find("option:selected").data("optionid");
                }
                else if(question_type == 'api')
                {
                    selectedValue = $("#apiAnswertype"+question_id+"_"+clone_number).val();
                    selectedOptionId = $("#apiAnswertype"+question_id+"_"+clone_number).find("option:selected").data("optionid");
                }
				else if(question_type == 'radio' && thiselement)
                {
                    selectedValue = thiselement.value;
                    selectedOptionId = thiselement.getAttribute('data-optionid');
                }
                
                if((question_id == $(this).data('drilldownqueid')) && selectedValue)
                {
					//@mitesh@17032025#PassSelectedValuesInDrillDown
					var commaSeparatedList = false;
					var uniqueValues = {}; // Initialize the uniqueValues as an object

					$(".dropdown_answer_type_drilldown_"+clone_number).each(function() {
						var sectionKey = $(this).attr("data-sectionkey"); //Repeat Section Count Number
						var question_id = $(this).attr("data-question-id"); // Get question ID from the select tag
						var question_type = $(this).attr("data-question-type"); // Get question Type
						var selectedOption = $(this).find("option:selected");
						var answer = selectedOption.text().trim(); // Get selected option text (answer)
						var option_id = selectedOption.attr("data-optionid"); // Get option ID
						var option_value = selectedOption.is('[data-optionvalue]') ? selectedOption.attr("data-optionvalue") : ''; // Get option Value

						if (question_id && option_id && answer) {

							if (!uniqueValues[sectionKey]) {
								uniqueValues[sectionKey] = []; // Initialize an empty array for this sectionKey if it doesn't exist
							}
							var existingEntry = uniqueValues[sectionKey].find(item => item.question_id === question_id && item.answer === answer);

							// If question_id exists but with a different answer, allow a new entry
							if (!existingEntry) {
								uniqueValues[sectionKey].push({
									"question_type": question_type, //@mitesh@09052025#Drilldown_API_Additional_Param
									"question_id": question_id,
									"answer": answer,
									"option_id": option_id,
									"option_value": option_value //@mitesh@02052025#DrilldownOptionValue = Pass option value in drilldown api = selected_values
								});
							}
						}
					});

					//start@mitesh@20052025#Drilldown_API_Number_Input_Value
					$(".other_answer_type_drilldown_"+clone_number).each(function() {
						var sectionKey = $(this).attr("data-sectionkey"); //Repeat Section Count Number
						var question_id = $(this).attr("data-question-id"); // Get question ID
						var question_type = $(this).attr("data-question-type"); // Get question Type
						var answer = $(this).val();

						if (question_id && answer) {

							if (!uniqueValues[sectionKey]) {
								uniqueValues[sectionKey] = []; // Initialize an empty array for this sectionKey if it doesn't exist
							}
							var existingEntry = uniqueValues[sectionKey].find(item => item.question_id === question_id && item.answer === answer);

							// If question_id exists but with a different answer, allow a new entry
							if (!existingEntry) {
								uniqueValues[sectionKey].push({
									"question_type": question_type,
									"question_id": question_id,
									"answer": answer,
									"option_id": '',
									"option_value": ''
								});
							}
						}
					}); //end@mitesh@20052025#Drilldown_API_Number_Input_Value

					//End--@mitesh@17032025#PassSelectedValuesInDrillDown

                    $.ajax({
                        url: $(this).data("drilldown_api"),
                        type: "POST",
                        data: {
							selected_values:Object.keys(uniqueValues).length ? JSON.stringify(uniqueValues) : "", // Ensuring it's always a string,
							current_section_key:clone_number,
                            answer: selectedValue,
                            option_id: selectedOptionId,
							user_id: "<?= $this->user_id ?>",
							token: "<?= $this->Authorization ?>",
							url: "<?= site_url() ?>", //@maulik@24042025 - ## apend site_url()
							fvf_schedule_id: "<?= $fvf_schedule_id ?>",
                        },
                        success: function(res) {
                            if(res.status == 'success')
                            {
								let isAutoFillAnswer = selectedDrillDown.data('isautofill');
								let defaultSelectFirstOption = false;
								if (!selectedDrillDown.data("drilldownanswer") && (isDefaultAnsAccept || isAutoFillAnswer)) {
									defaultSelectFirstOption = true;
								}
                                var options = createDrillDownOptions(res.data.records,defaultSelectFirstOption);                            
                                selectedDrillDown.html(options);

								if(selectedDrillDown.data("drilldownanswer"))
								{
                                	selectedDrillDown.val(selectedDrillDown.data("drilldownanswer")).trigger("change");
								}
								
								if (selectedDrillDown.val() && (isDefaultAnsAccept || isAutoFillAnswer)) //@mitesh@04042025#isDefaultAnsAccept - Chain question selection, //isRepeatSectionCall == @mitesh@07042025#PreventAutoSelectionInRepeatSection
								{
									selectedDrillDown.trigger("change");
								}
                            }
                            else
                            {
                                var options = createDrillDownOptions([]);                            
                                selectedDrillDown.html(options);
                            }
                        },
                        error: function(){
                            var options = createDrillDownOptions([]);                            
                            selectedDrillDown.html(options);
                        }
                    });
                }
                else if(question_id == $(this).data('drilldownqueid') && !$("#dropdownAnswertype"+question_id).val())
                {
                    var options = createDrillDownOptions([]);                            
                    selectedDrillDown.html(options);
                }
            });
        }
    }

	function drpdownOptionSelectedForDrillDown(thiselement,question_id,clone_number)
	{
		getDrillDownSelect(question_id,'dropdown',clone_number);
		//@kiran@19062024 - Store option ID for api answer
        selected_option_id = $(thiselement).find('option:selected').attr('data-optionid');
        $(thiselement).closest('td').find('#fvf_main_field_option_id' + question_id+'_'+clone_number).val(selected_option_id);
        //End
	}

	/*@kiran@11082023 - NEW-action-node-workflow */
	function markAsNCchecked(thiselement, question_id) {

		let qndiv = $(thiselement).closest('.question-ans-options');
		let ansopdiv = $(thiselement).closest('.answer-extra-options');
		let ncmarkedDiv = $(ansopdiv).find('#NCmarkedDiv' + question_id);
		let fvf_main_field_id = question_id;
		let fvf_main_form_id = form_id;
		let fvf_main_field_option_id = "";
		let answer = getAnswerValue(qndiv);

		//Set-color and nc-marked
		$(ansopdiv).find('.NCMarked' + question_id).toggleClass('active-icon');
		let ncmarked_input = $(ansopdiv).find('#is_nc_marked_id' + question_id);
		let ncmarked_value = ncmarked_input.val();
		if ($(ansopdiv).find('.NCMarked' + question_id).hasClass('active-icon')) {
			ncmarked_value = 1;
		} else {
			ncmarked_value = 0;
		}
		ncmarked_input.val(ncmarked_value);
		ncmarkedDiv.show();
		if (ncmarked_value === 0) { //Not-marked
			$(ansopdiv).find('#workflow_userids' + question_id).val('');
			$(ansopdiv).find('#workflow_type' + question_id).val('');
			$(ansopdiv).find('#workflow_target_date' + question_id).val('');
			$(ansopdiv).find("#workflow_ncform_id" + question_id).val('');
			ncmarkedDiv.hide();
			return false;
		}

		let firstSelect = qndiv.find('select:first');
		let selectedOption = firstSelect.find(":selected");
		if (selectedOption.attr('idname') !== undefined) {
			let option_id = selectedOption.attr('idname');
			fvf_main_field_option_id = option_id ? option_id : 0;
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
			url: site_url + 'admin/form_via_form/webaudit/FormViaFormWebController/workflowCheckApi?is_open_url=<?= $is_open_url ?>',
			type: 'POST',
			data: requestData,
			dataType: 'json',
			success: function(response) {

				if (response) {

					$(ncmarkedDiv).find('.action-workflow-div').show();
					$(ncmarkedDiv).find('.action-div-normal').hide();

					$(ansopdiv).find('#workflow_userids' + question_id).val(response.workflow_userids);
					$(ansopdiv).find('#workflow_type' + question_id).val(response.workflow_type);
					$(ansopdiv).find('#workflow_target_date' + question_id).val(response.workflow_target_date);
					$(ansopdiv).find("#workflow_ncform_id" + question_id).val(response.workflow_ncform_id);

					$(ncmarkedDiv).find('#workflow_userselection_div').hide();
					$(ncmarkedDiv).find('#workflow_targetselection_div').hide();
					$(ncmarkedDiv).find('#workflow_usernames_div').show();
					$(ncmarkedDiv).find('#workflow_targetdate_div').show();

					$(ncmarkedDiv).find('#workflow_usernames_div > span').html(response.workflow_user_names);
					$(ncmarkedDiv).find('#workflow_targetdate_div > span').html(response.workflow_target_date);

					if (response.is_user_dropdown == 1) {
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
					if (!response.workflow_target_date) {
						$(ansopdiv).find('#workflow_target_date' + question_id).val('');
						$(ncmarkedDiv).find('#workflow_targetdate_div').hide();
						$(ncmarkedDiv).find('#workflow_targetselection_div').show();
					}
				} else {
					$(ncmarkedDiv).find('.action-workflow-div').hide();
					$(ncmarkedDiv).find('.action-div-normal').show();
					$(ansopdiv).find('#workflow_userids' + question_id).val('');
					$(ansopdiv).find('#workflow_type' + question_id).val('');
					$(ansopdiv).find('#workflow_target_date' + question_id).val('');
					$(ansopdiv).find("#workflow_ncform_id" + question_id).val('');

					/*for target date validation #vipin@05Feb2024*/
					var select_element = $(thiselement).parent().parent();
					var is_target_date = $(thiselement).attr('checktarget');
					if (is_target_date == 1) {
						select_element.find("#target_date_div" + question_id).show();
						select_element.find("#target_date_div" + question_id).find('.m_datepicker_date_targetdate').prop('required', true);
					} else {
						select_element.find("#target_date_div" + question_id).hide();
					}
					/*end*/
				}
			}
		});


	}

	function getAnswerValue(qndiv) {
		let answerInputs = qndiv.find('[name]');
		let matchingAnswerInputs = answerInputs.filter(function() {
			return $(this).attr('name').indexOf('answer') !== -1;
		});
		let answerValue;
		if (matchingAnswerInputs.length > 0) {
			let firstInput = matchingAnswerInputs.eq(0);
			if (firstInput.is(':checkbox')) {
				answerValue = matchingAnswerInputs.filter(':checked').map(function() {
					return this.value;
				}).get().join(', ');
			} else if (firstInput.is(':radio')) {
				answerValue = matchingAnswerInputs.filter(':checked').val();
			} else {
				answerValue = firstInput.val();
			}
		}
		return answerValue;
	}
	/*end@kiran@11082023*/

	function workflowTypeOptionLevel(thiselement, question_id) {
		var select_element = $(thiselement).parent().parent();
		var option_data_json = $(thiselement).find('option:selected', "#dropdownAnswertype" + question_id).attr('jsonobject');
		var nc_value = select_element.find('#is_nc_marked_id' + question_id).val();
		if (option_data_json && nc_value != 0) {
			var option_data = JSON.parse(option_data_json);
			var task_responsibility_name_workflow = option_data['task_responsibility_name_workflow'];
			var workflow_userids = option_data.workflow_userids;
			if (task_responsibility_name_workflow && workflow_userids) {
				select_element.find("#task_res_divworkflow" + question_id).find('.responsibilityname_span').text(task_responsibility_name_workflow);
				select_element.find("#workflow_userids" + question_id).val(workflow_userids);
				select_element.find("#NCmarkedDiv" + question_id).show();
				select_element.find("#task_res_divworkflow" + question_id).show();
				select_element.find("#target_date_div" + question_id).show();
				select_element.find("#target_date_divworkflow" + question_id).hide();
				select_element.find("#task_res_div" + question_id).hide();
				return;
			}
			select_element.find("#workflow_userids" + question_id).val("");
			select_element.find("#workflow_type" + question_id).val("");
			select_element.find("#NCmarkedDiv" + question_id).show();
			select_element.find("#target_date_div" + question_id).show();
			select_element.find("#task_res_div" + question_id).show();
			select_element.find("#task_res_divworkflow" + question_id).hide();
			return;
		}
		return;
	}

	function answerRemarkClicked(thiselement, question_id, check) {
		if (check) {

			$(thiselement).parent().parent().find("#AnswerRemarkDiv" + question_id).toggle();
			$(thiselement).parent().parent().find(".AnswerRemarkAdd" + question_id).toggleClass("active-icon");
		}
	}

	function isRNCMarked(thiselement, question_id) {
		var select_element = $(thiselement).parent().parent();
		var rnc_value = select_element.find('#is_rnc_id' + question_id).val();
		if (rnc_value != 0) {
			select_element.find('#is_rnc_id' + question_id).val(0);
			select_element.find(".RNCMarked" + question_id).removeClass("active-icon");
		} else {
			select_element.find('#is_rnc_id' + question_id).val(1);
			select_element.find(".RNCMarked" + question_id).addClass("active-icon");
		}
	}
	var range_que = <?php echo json_encode($range_que); ?>;

	function isNAMarked(thiselement, question_id) {
		var select_element = $(thiselement).parent().parent();
		var na_value = select_element.find('#is_na_id' + question_id).val();
		if (na_value != 0) {
			select_element.find('#is_na_id' + question_id).val(0);
			select_element.find(".NAMarked" + question_id).removeClass("active-icon");

			/*Disable all other options */
			$(thiselement).parents().eq(3).css("background", "none");
			$(thiselement).parents().eq(3).css("pointer-events", "all");
			$(thiselement).parents().eq(3).find("[data-custom-validation1]").each(function() {
				$(this).removeAttr("data-custom-validation1"); // remove the  custom validation attribute
				$(this).attr("required", "true"); // add 'required' attribute
			});
			// $(thiselement).parents().eq(3).find("input").prop('required',true);
			$(thiselement).parents().eq(3).find("select").prop('required', true);
			/* end */

		} else {
			select_element.find('#is_na_id' + question_id).val(1);
			$(thiselement).parents().eq(3).find('#numberidv' + question_id).val('');
			$(thiselement).parents().eq(3).find('#Textbox' + question_id).val('');
			$(thiselement).parents().eq(3).find('#emailId' + question_id).val('');
			$(thiselement).parents().eq(3).find('#dateId' + question_id).val('');
			$(thiselement).parents().eq(3).find('#dateTimeId' + question_id).val('');
			$(thiselement).parents().eq(3).find('#timeId' + question_id).val('');
			$(thiselement).parents().eq(3).find('#QrBarCodeid' + question_id).val('');
			$(thiselement).parents().eq(3).find('.radioId' + question_id).prop("checked", false);
			$(thiselement).parents().eq(3).find('#answer_remark' + question_id).val('');
			$(thiselement).parents().eq(3).find('#audit_temp_image_id' + question_id).val('');
			$(thiselement).parents().eq(3).find('#audit_temp_image_file_id' + question_id).val('');
			$(thiselement).parents().eq(3).find('#answer_attachment_file' + question_id).val('');
			$(thiselement).parents().eq(3).find('#audit_temp_file_id' + question_id).val('');
			$(thiselement).parents().eq(3).find('#answer_file' + question_id).val('');
			$(thiselement).parents().eq(3).find('.cameraImagePreview' + question_id).html('');
			$(thiselement).parents().eq(3).find('#numberidv' + question_id).attr('style', 'border-color:lightgray !important');
			$(thiselement).parents().eq(3).find('#numberidv' + question_id + '-error').attr('style', 'display: none');

			$(thiselement).parents().eq(3).find('.checkboxquestion' + question_id).prop("checked", false);
			$(thiselement).parents().eq(3).find('#dropdownAnswertype' + question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#resourceAnswertype' + question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#userAnswertype' + question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#materialAnswertype' + question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#apiAnswertype' + question_id).val('').trigger('change');
			$(thiselement).parents().eq(3).find('#linkedAnswertype' + question_id).val('').trigger('change'); //answer_attachment_file109418
			$(thiselement).parents().eq(3).find('#shiftAnswertype' + question_id).val('').trigger('change');
			select_element.find(".NAMarked" + question_id).addClass("active-icon");
			<?php if ($is_range == '1') { ?>
				if (range_que.includes(question_id)) {
					var minval = $('#vrange_slider' + question_id).data('slider').min;
					$('#vrange_slider' + question_id).slider('setValue', minval);
					$('#vrange_slider' + question_id).removeClass('slide_changed');
					$('#vrange_slider' + question_id).trigger('slideStart');
					rangeslidervalue();
				}
			<?php } ?>

			// for nc

			let qndiv = $(thiselement).closest('.question-ans-options');
			let ansopdiv = $(thiselement).closest('.answer-extra-options');
			let ncmarkedDiv = $(ansopdiv).find('#NCmarkedDiv' + question_id);
			$(ansopdiv).find('.NCMarked' + question_id).removeClass('active-icon');
			$(ansopdiv).find('#workflow_userids' + question_id).val('');
			$(ansopdiv).find('#workflow_type' + question_id).val('');
			$(ansopdiv).find('#workflow_target_date' + question_id).val('');
			$(ansopdiv).find("#workflow_ncform_id" + question_id).val('');
			ncmarkedDiv.hide();
			let ncmarked_input = $(ansopdiv).find('#is_nc_marked_id' + question_id);
			ncmarked_input.val('0');

			//end

			/*Disable all other options */
			$(thiselement).parents().eq(3).css("background", "whitesmoke");
			$(thiselement).parents().eq(3).css("pointer-events", "none");
			// $(thiselement).parents().eq(3).find("input").prop('required',false);
			$(thiselement).parents().eq(3).find("[required]").each(function() {
				$(this).removeAttr("required"); // remove the 'required' attribute
				$(this).attr("data-custom-validation1", "true"); // add a custom validation attribute
			});
			var clone = $(".answer_number_field_" + question_id).first().clone().val('');
			$('#AnswerNumberFieldDiv' + question_id).html(clone);
			$(thiselement).parents().eq(3).find("select").prop('required', false);
			$(thiselement).css('pointer-events', 'all');
			/* end */

			//@kiran@18102023
			$(thiselement).parents().eq(5).find('.radio-view-button').removeAttr('style');
			$(thiselement).parents().eq(1);

		}

	}

	function markedAsImprovement(thiselement, question_id) {
		var select_element = $(thiselement).parent().parent();
		var imp_value = select_element.find('#is_improvement_id' + question_id).val();
		if (imp_value != 0) {
			select_element.find('#is_improvement_id' + question_id).val(0);
			select_element.find(".IMarked" + question_id).removeClass("active-icon");
		} else {
			select_element.find('#is_improvement_id' + question_id).val(1);
			select_element.find(".IMarked" + question_id).addClass("active-icon");
		}
	}

	function markedASNcHold(thiselement, question_id) {
		let select_element = $(thiselement).closest('.question-ans-options');
		//var select_element = $(thiselement).parent().parent().parent();
		var nchold_value = select_element.find('#is_nc_hold' + question_id).val();
		if (nchold_value != 0) {
			select_element.find('#is_nc_hold' + question_id).val(0);
			select_element.find(".NCHoldMarked" + question_id).removeClass("active-icon");
		} else {
			select_element.find('#is_nc_hold' + question_id).val(1);
			select_element.find(".NCHoldMarked" + question_id).addClass("active-icon");
		}
	}

	function apiDropdownChange(thiselement, question_id,clone_number) {
		getDrillDownSelect(question_id,'api',clone_number);
		$(thiselement).parent().parent().find(".apitype_labeldata" + question_id+"_"+clone_number).html("");
		var apioption_json = $('option:selected', thiselement).attr('api_parameters_object');
		if (apioption_json) {
			var apidata = JSON.parse(apioption_json);
			if(apidata.length){
				var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
				for (var i = 0; i < apidata.length; i++) {
					htmlappend += "<p><strong>" + apidata[i].key + "</strong> : " + apidata[i].value + "</p>";
				}
				htmlappend += "</div>";
				$(thiselement).parent().parent().find(".apitype_labeldata" + question_id+"_"+clone_number).html(htmlappend);
			}
		}
		//@kiran@19062024 - Store option ID for api answer
        selected_option_id = $(thiselement).find('option:selected').attr('data-optionid');
        $(thiselement).closest('td').find('#fvf_main_field_option_id' + question_id+'_'+clone_number).val(selected_option_id);
        //End
	}

	function radioOptionSelected(thiselement, question_id, enable_color_code_flag, is_color_flag, a, is_option_remark_required,clone_number) {
		getDrillDownSelect(question_id,'radio',clone_number,thiselement);

		let resultdata = a;
		getOptionId(thiselement, question_id, 'checked', 'idname',clone_number);
		if (is_option_remark_required == '1') {
			//alert('hii');
			$('#AnswerRemarkDiv' + question_id).show();
			var select_element = $(thiselement).closest(".question-ans-options");
			var remarkdiv = select_element.find('#AnswerRemarkDiv' + question_id).find('textarea');
			remarkdiv.attr('required', true);
			//$('#AnswerRemarkDiv'+question_id).attr('required', true); 
			//vipin@10Jan2023
			select_element.find('.AnswerRemarkAdd' + question_id).addClass('active-icon');
			select_element.find('.AnswerRemarkAdd' + question_id).attr('onclick', "return answerRemarkClicked(this,'" + question_id + "',false)");
			//end
		} else if (is_option_remark_required == '0') {
			var select_element = $(thiselement).closest(".question-ans-options");
			var remarkdiv = select_element.find('#AnswerRemarkDiv' + question_id).find('textarea');
			remarkdiv.removeAttr('required');

			remarkdiv.val('');
			//vipin@10Jan2023
			$('#AnswerRemarkDiv' + question_id).hide();
			select_element.find('.AnswerRemarkAdd' + question_id).removeClass('active-icon');
			select_element.find('.AnswerRemarkAdd' + question_id).attr('onclick', "return answerRemarkClicked(this,'" + question_id + "',true)");
			//end
		}

		/*@kiran@31-5-23 radio as button color change on select*/
		$(thiselement).parents('.question-ans-options').find('.radio-view-button').css('background-color', '#eee');
		$(thiselement).parents('.question-ans-options').find('.radio-view-button').css('color', '#000');
		$(thiselement).closest('.radio-view-button').css('color', '#fff');
		if (enable_color_code_flag == '1' && is_color_flag != '') {
			$(thiselement).closest('.radio-view-button').css('background-color', is_color_flag);
		} else {
			$(thiselement).closest('.radio-view-button').css('background-color', '#000');
		}
		/*end */

		/*@Kiran@14-6-23&&23-10-2023 Calculate Radio answer as score */
		let max_number = parseFloat($(thiselement).attr("maxqnum"));
		let scoreradio_value = parseFloat($(thiselement).attr("radiovalue"));
		scoreradio_value = !isNaN(scoreradio_value) ? scoreradio_value : 0;
		if (!isNaN(max_number) && !isNaN(scoreradio_value)) {
			totalScoreGivenAr[question_id] = scoreradio_value;
			totalScoreAr[question_id] = max_number;
			calculateTotalScoreValue();
		}
		/*end*/


		var is_notok_flag = $(thiselement).attr("rel");
		var workflow_type = $(thiselement).attr("data-rel");
		var select_element = $(thiselement).closest(".question-ans-options");

		if (is_notok_flag && is_notok_flag != 0) {
			var thisnc = $(thiselement).parents('.question-ans-options').find('.NCMarked' + question_id);
			$(thisnc).removeClass('active-icon');
			markAsNCchecked(thisnc, question_id);
			return;
		}

		var remarkcheck = $(thiselement).attr("remarkcheck");
		var remarkdiv = select_element.find('#AnswerRemarkDiv' + question_id).find('textarea');
		
		select_element.find("#NCmarkedDiv" + question_id).hide();
		select_element.find('#is_nc_marked_id' + question_id).val(0);
		select_element.find(".NCMarked" + question_id).removeClass("active-icon");

		return;
	}
</script>

<?php
if(false)
{
?>
<!-- Signature -->
<script type="text/javascript" src="<?= site_url(); ?>assets/js/signaturepad/signature_pad.min.js"></script>
<script type="text/javascript">
	var signaturePad = new SignaturePad(document.getElementById('signature-pad'));
	var saveButton = document.getElementById('save_signature');
	var cancelButton = document.getElementById('clear_signature');
	cancelButton.addEventListener('click', function(event) {
		signaturePad.clear();
		document.getElementById('auditor_signature').value = "";
	});
	$('form').submit(function(e) {
		if (signaturePad.isEmpty()) {
			document.getElementById('auditor_signature').value = "";
		} else {
			var data = signaturePad.toDataURL('image/png');
			if (data) {
				document.getElementById('auditor_signature').value = data;
			}
		}
	});
</script>
<!-- end signature -->
<?php
}
?>

<!-- Material qty api -->
<script type="text/javascript">
	function materialSelected(thiselement, type, id,clone_number) {
		$(thiselement).parent().find("#materialqtyDiv" + type + id +"_"+clone_number).show();
		$(thiselement).parent().find("#materialQtyLabel" + type + id +"_"+clone_number).text("");
		if (type == 'Main') {
			getOptionId(thiselement, id, 'selected', 'data-id',clone_number);
		}
	}

	function fetchMaterialQty(thiselement, type, id,clone_number) {
		var material_id = $(thiselement).parent().parent().find("#materialAnswerType" + type + id +"_"+ clone_number).find(":selected").attr("data-id");
		if (material_id) {
			$.ajax({
				url: site_url + "admin/web/formviaform/findmaterialqty?is_open_url=<?= $is_open_url ?>",
				type: "GET",
				data: {
					material_id: material_id
				},
				success: function(res) {
					$(thiselement).parent().find("#materialQtyLabel" + type + id +"_"+ clone_number).text(res);
				}
			});
		}
	}
</script>
<!-- End -->

<!-- Check is nc assigned -->
<script type="text/javascript">
	/* 
	//@mitesh@02072024-is_single_nc key not exist in new api
	var is_single_nc = "<?= "";//$other_data->is_single_nc;//@mitesh@02072024-is_single_nc key not exist in new api ?>";
	var single_nc_fieldid = '<?= $single_nc_fieldid; ?>';
	
	if (is_single_nc == 1) {
		$(document).on('submit', function(e) {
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
	*/
</script>
<!-- End -->

<style type="text/css">
	.democlass {
		display: block;
		margin-left: 965px;
		margin-bottom: 16px;
	}
</style>

<script type="text/javascript">


	var is_fvf_main_plant = "<?= $other_data->is_fvf_main_plant; ?>";
	var is_fvf_main_area = "<?= $other_data->is_fvf_main_area; ?>";
	var is_fvf_main_line = "<?= $other_data->is_fvf_main_line; ?>";
	var is_fvf_main_resource = "<?= $other_data->is_fvf_main_resource; ?>";
	var is_fvf_main_subresource = "<?= $other_data->is_fvf_main_subresource; ?>";
	var fvf_schedule_id = "<?= $fvf_schedule_id; ?>";
	var form_id = "<?= $fvf_main_form_id; ?>";
	var sitecount = "<?= $sitecount; ?>";
	var plantlist = "<?= isset($plantlist) ? count($plantlist) : 0; ?>";

	if (is_fvf_main_plant != 0) {
		var trigger = sitecount == 1 ? "change" : "none";
		$("#infra_siteid").on("change", function(e) {
			var site_id = $(this).val();
			$("#infra_plantid").empty();
			$("#infra_areaid").empty();
			plantlistInfra(site_id);
		}).trigger(trigger);

		function plantlistInfra(site_id) {
			$.ajax({
				type: 'GET',
				url: site_url + "admin/web/formviaform/infra/plantlist?is_open_url=<?= $is_open_url ?>",
				data: {
					site_id: site_id,
					form_id: form_id,
					fvf_schedule_id: fvf_schedule_id
				},
				dataType: "json",
				success: function(data) {
					var plants_dp = $("#infra_plantid");
					plants_dp.empty();

					var plantcount = data.length;
					if (plantcount != 1) {
						plants_dp.append("<option value=\"\"></option>");
					}

					$.each(data, function(key, value) {
						plants_dp.append("<option value=\"" + value.plant_id + "\">" + value.plant_name + "</option>");
					});

					if (is_fvf_main_area != 0 && plantcount == 1) {
						arealistInfra(data[0].plant_id);
					}
				}
			});
		}
	}
	if (is_fvf_main_area != 0) {
		var trigger = plantlist == 1 ? "change" : "none";
		$("#infra_plantid").on("change", function(e) {
			var plant_id = $(this).val();
			$("#infra_areaid").empty();
			arealistInfra(plant_id);
		}).trigger(trigger);

		function arealistInfra(plant_id) {
			$.ajax({
				type: 'GET',
				url: site_url + "admin/web/formviaform/infra/arealist?is_open_url=<?= $is_open_url ?>",
				data: {
					plant_id: plant_id,
					form_id: form_id,
					fvf_schedule_id: fvf_schedule_id
				},
				dataType: "json",
				success: function(data) {
					var area_dp = $("#infra_areaid");
					area_dp.empty();

					var areacount = data.length;
					if (typeof areacount != 'undefined' && areacount != 1) {
						area_dp.append("<option value=\"\"></option>");
					}

					$.each(data, function(key, value) {
						area_dp.append("<option value=\"" + value.department_id + "\">" + value.department_name + "</option>");
					});

					if (is_fvf_main_line != 0 && typeof areacount != 'undefined' && areacount == 1) {
						linelistInfra(data[0].department_id);
					} else if (is_fvf_main_resource != 0 && typeof areacount != 'undefined' && areacount == 1) {
						resourcelistInfra(data[0].department_id);
					}
				}
			});
		}
	}

	/* Area wise responsiblity change */
	$("#infra_areaid").on("change", function(e) {
		var area_id = $(this).val();
		areaNcUsers(area_id);
	}).trigger("change"); //@kiran@10072023 added trigger-change
	function areaNcUsers(area_id) {
		$.ajax({
			type: 'GET',
			url: site_url + "admin/form_via_form/webaudit/FormViaFormWebController/areaNcUsers?is_open_url=<?= $is_open_url ?>",
			data: {
				area_id: area_id,
				form_id: form_id
			},
			dataType: "json",
			success: function(data) {
				var ncdrp = $(".ncusers_cls");
				ncdrp.empty();
				var areacount = data.length;
				if (typeof areacount != 'undefined' && areacount != 1) {
					ncdrp.append("<option value=\"\"></option>");
				}
				$.each(data, function(key, value) {
					ncdrp.append("<option value=\"" + value.user_id + "\">" + value.name + "</option>");
				});
			}
		});
	}
	/* end */

	if (is_fvf_main_line != 0) {

		$("#infra_areaid").on("change", function(e) {
			var area_id = $(this).val();
			$("#infra_lineid").empty();
			$("#infra_resourceid").empty();
			linelistInfra(area_id);
		}).trigger("change");

		function linelistInfra(area_id) {
			$.ajax({
				type: 'GET',
				url: site_url + "admin/web/formviaform/infra/linelist?is_open_url=<?= $is_open_url ?>",
				data: {
					area_id: area_id,
					form_id: form_id,
					fvf_schedule_id: fvf_schedule_id
				},
				dataType: "json",
				success: function(data) {
					var line_dp = $("#infra_lineid");
					line_dp.empty();
					var linecount = data.length;
					if (linecount != 1) {
						line_dp.append("<option value=\"\"></option>");
					}
					$.each(data, function(key, value) {
						line_dp.append("<option value=\"" + value.line_id + "\">" + value.line_name + "</option>");
					});

					if (is_fvf_main_resource != 0 && typeof linecount != 'undefined' && linecount == 1) {
						resourcelinelistInfra(data[0].line_id);
					}
				}
			});
		}
	} else if (is_fvf_main_resource != 0) {

		$("#infra_areaid").on("change", function(e) {
			var area_id = $(this).val();
			$("#infra_resourceid").empty();
			resourcelistInfra(area_id);
		}).trigger("change");

		function resourcelistInfra(area_id) {
			$.ajax({
				type: 'GET',
				url: site_url + "admin/web/formviaform/infra/resourcelist?is_open_url=<?= $is_open_url ?>",
				data: {
					area_id: area_id,
					form_id: form_id,
					fvf_schedule_id: fvf_schedule_id
				},
				dataType: "json",
				success: function(data) {
					var resource_dp = $("#infra_resourceid");
					resource_dp.empty();
					var resourcecount = data.length;
					if (resourcecount != 1) {
						resource_dp.append("<option value=\"\"></option>");
					}
					$.each(data, function(key, value) {
						resource_dp.append("<option value=\"" + value.resource_id + "\">" + value.resource_name + "</option>");
					});

					if (is_fvf_main_subresource != 0 && typeof resourcecount != 'undefined' && resourcecount == 1) {
						subResourcelistInfra(data[0].resource_id);
					}
				}
			});
		}
	}

	if (is_fvf_main_resource != 0) {

		$("#infra_lineid").on("change", function(e) {
			var line_id = $(this).val();
			$("#infra_resourceid").empty();
			resourcelinelistInfra(line_id);
		}).trigger("change");

		function resourcelinelistInfra(line_id) {
			$.ajax({
				type: 'GET',
				url: site_url + "admin/web/formviaform/infra/resourcelinelist?is_open_url=<?= $is_open_url ?>",
				data: {
					line_id: line_id,
					form_id: form_id,
					fvf_schedule_id: fvf_schedule_id
				},
				dataType: "json",
				success: function(data) {
					var resource_dp = $("#infra_resourceid");
					resource_dp.empty();
					var resourcecount = data.length;
					if (resourcecount != 1) {
						resource_dp.append("<option value=\"\"></option>");
					}
					$.each(data, function(key, value) {
						resource_dp.append("<option value=\"" + value.resource_id + "\">" + value.resource_name + "</option>");
					});

					if (is_fvf_main_subresource != 0 && typeof resourcecount != 'undefined' && resourcecount == 1) {
						subResourcelistInfra(data[0].resource_id);
					}
				}
			});
		}
	}

	if (is_fvf_main_subresource != 0) {

		$("#infra_resourceid").on("change", function(e) {
			var resource_id = $(this).val();
			$("#infra_subresourceid").empty();
			subResourcelistInfra(resource_id);
		}).trigger("change");

		function subResourcelistInfra(resource_id) {
			$.ajax({
				type: 'GET',
				url: site_url + "admin/web/formviaform/infra/subresourcelist?is_open_url=<?= $is_open_url ?>",
				data: {
					resource_id: resource_id,
					form_id: form_id,
					fvf_schedule_id: fvf_schedule_id
				},
				dataType: "json",
				success: function(data) {
					var subresource_dp = $("#infra_subresourceid");
					subresource_dp.empty();
					var subresourcecount = data.length;
					if (subresourcecount != 1) {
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
	function fetchApiDataHideQuestion(thiselement, question_id) {

		var ingredientQn = 15587;
		if (ingredientQn != question_id) {
			return;
		}

		var drpAnswer = $(thiselement).val();
		var drpAnswerId = $(thiselement).find('option:selected', "#dropdownAnswertype" + question_id).attr("idname");

		$.ajax({
			type: 'GET',
			url: site_url + "admin/web/formviaform/auto-answer/hide-question?is_open_url=<?= $is_open_url ?>",
			data: {
				question_id: question_id,
				drpAnswer: drpAnswer,
				drpAnswerId: drpAnswerId
			},
			dataType: "json",
			success: function(data) {
				var batchNumberQn = data.batchNoId;
				var expiryDateQn = data.expDateId;
				var weightId = data.weightId;
				var temperatureId = data.temperatureId;
				$(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + batchNumberQn).val(data.batch_no);
				$(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + expiryDateQn).val(data.expiry_date);
				$(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + weightId).val(data.weight);
				$(thiselement).parent().find(".hideanswer" + ingredientQn + '-' + temperatureId).val(data.temprature);
			}
		});
	}
</script>

<script type="text/javascript">
	var is_error = 0;
	$("#fvfAuditForm").validate({
		errorPlacement: function (error, element) {
			console.log(element);
			// Example: for select2 dropdowns
			if (element.hasClass("select2-hidden-accessible")) {
				error.insertAfter(element.next(".select2")); // place error after the visible select2
			} else if (element.is(":radio")) {
				error.appendTo(element.closest(".radio-div")); // place radio errors after group
			} else {
				error.insertAfter(element); // default placement
			}
		}
	});

	function fnCheckRpnValue(event) {
		is_error = 0;
		// console.log($("#fvfAuditForm").valid());
		// console.log("hii");
		if ($("#fvfAuditForm").valid()) {
			event.preventDefault();
			//alert("Submit 2");
			var is_hira_checksheet = "<?= $other_data->is_hira_checksheet; ?>";
			if (is_hira_checksheet == 1) {
				var rpn_qtn = '<?= json_encode($rpn_qtn); ?>';
				var rpn_qtn_ar = JSON.parse(rpn_qtn);
				var rpn_value = 1;
				rpn_qtn_ar.forEach(function(element, index) {
					var answer_drp = $("#dropdownAnswertype" + element + " option:selected").val();
					if (answer_drp) {
						rpn_value = parseInt(answer_drp) * parseInt(rpn_value);
					}
				});
				var rpn_confirm = confirm("Your RPN value is " + rpn_value + ". Do you wish to continue? (Fill decision matrix if value is >= 12)");
				if (!rpn_confirm) {
					// event.preventDefault();
					is_error = 1;
				}
			}

			// for radio button
			var allRadioIds = [];
			$("#fvfAuditForm .radioInput").each(function() {
				var radioId = $(this).attr('data-radioid');
				allRadioIds.push(radioId); // Push the data-radioid into the array
			});
			var uniqueArray = [...new Set(allRadioIds)];
			//console.log(uniqueArray);

			for (var i = 0; i < uniqueArray.length; i++) {
				$('#radio-button-error' + uniqueArray[i]).hide();
				var radioGroupChecked = $('.radioid_' + uniqueArray[i] + ':checked').length > 0;
				if (!radioGroupChecked) {
					$('#radio-button-error' + uniqueArray[i]).show();
					is_error = 1;
					//event.preventDefault();
				}
			}

			// for dropdown button
			var allDropdownIds = [];
			$("#fvfAuditForm .select2Dropdown").each(function() {
				var dropdownId = $(this).attr('id');
				allDropdownIds.push(dropdownId);
			});
			var uniqueArray = [...new Set(allDropdownIds)];

			for (var i = 0; i < allDropdownIds.length; i++) {
				$('#dropdown-error-' + uniqueArray[i]).hide();
				var dropdownVal = $('#'+allDropdownIds[i]).val();
				if (!dropdownVal) {
					$('#' + uniqueArray[i]).focus();
					if(!$("#"+uniqueArray[i]+"-error").length)
					{
						$('#dropdown-error-' + uniqueArray[i]).show();
					}
					else
					{
						$('#dropdown-error-' + uniqueArray[i]).hide();
					}
					is_error = 1;
					rebindSelec2ForUi_issue();
					//event.preventDefault();
				}
			}

			// for checkbox
			var allCheckboxIds = [];
			$("#fvfAuditForm .checkboxInput").each(function() {
				var checkboxId = $(this).attr('data-checkboxid');
				allCheckboxIds.push(checkboxId);
			});
			var uniqueArrayCheckbox = [...new Set(allCheckboxIds)];
			//console.log(uniqueArray);

			for (var i = 0; i < uniqueArrayCheckbox.length; i++) {
				$('#checkbox-button-error' + uniqueArrayCheckbox[i]).hide();
				var checkboxGroupChecked = $('.checkboxid_' + uniqueArrayCheckbox[i] + ':checked').length > 0;
				if (!checkboxGroupChecked) {
					$('#checkbox-button-error' + uniqueArrayCheckbox[i]).show();
					is_error = 1;
					//event.preventDefault();
				}
			}

			allSlidersInteracted = true;
			for (var sliderId in sliderInteracted) {
				if(!sliderInteracted[sliderId]){ //User not interacted with any slider
					allSlidersInteracted = false;
					$("#"+sliderId).siblings(".slider_error").show();
				}
				else
				{
					$("#"+sliderId).siblings(".slider_error").hide();
				}
			}

			if (!allSlidersInteracted) {
				event.preventDefault();
				// swal.fire("Please interact with all sliders");
				return false;
			}

			$("#fvfAuditForm input[required]").each(function() {
				if(!$(this).val())
				{
					is_error = 1;
				}
			});
			$("#fvfAuditForm textarea[required]").each(function() {
				if(!$(this).val())
				{
					is_error = 1;
				}
			});

			if(is_error == 1)
			{
				$(".error, .custom-error").off("click").on("click", function() {
					rebindSelec2ForUi_issue();
				});
				return false;
			}

			//@mitesh@03022025 #Style4Submission-ViaAjax
			var submitBtn = $('#submitBtn');
			//submitBtn.prop('disabled', true);

			//event.preventDefault();

			//Form Submission
			// Gather form data
			var formData = $("#fvfAuditForm").serialize();
			// console.log(formData);
			// alert(2);
			// Get the form action URL dynamically
			var actionUrl = $("#fvfAuditForm").attr('action');
			// Perform the AJAX request
			$.ajax({
				url: actionUrl, // Replace with your server endpoint URL
				type: 'POST', // HTTP method (POST or GET)
				data: formData, // Data to be sent to the server
				dataType: 'json', // Expected response type
				success: function(response) {
					
					if (response.redirection_url) {
						if (response.redirection_url == "backStep2") {
							window.history.go(-2);
						} else {
							// Check if the redirection URL starts with "https://" or "http://"
							if (response.redirection_url.startsWith("https://") || response.redirection_url.startsWith("http://")) {
								window.location.href = response.redirection_url; // Use the URL as is
							} else {
								// Prepend the base URL if it's not an absolute URL
								window.location.href = "<?= site_url() ?>" + response.redirection_url;
							}
						}
					} else {
						swal.fire(response.message);
						// Re-enable the buttons
						submitBtn.prop('disabled', false);
					}

				},
				error: function(xhr, status, error) {
					// Handle AJAX errors
					// console.log(xhr);
					// console.log(status);
					// console.log(error);
					swal.fire("An error occurred: " + error);
					// Re-enable the buttons
					submitBtn.prop('disabled', false);
				}
			});
		}
		else
		{
			$(".error, .custom-error").off("click").on("click", function() {
				rebindSelec2ForUi_issue();
			});
			rebindSelec2ForUi_issue();
		}
	}

	function rebindSelec2ForUi_issue()
	{
		//@mitesh@21052025#Style4UiIssue - if form has dropdown with select2 at the last question then on submit the ui is disturbed due to selec2-- so fixed by code below
			var $dropdown = $(".main_table .select2Dropdown");
			if ($dropdown.hasClass("select2-hidden-accessible")) {
				// Only destroy select2 if it is initialized
				$dropdown.select2('destroy');
			}
			// Reinitialize select2
			setTimeout(function() {
				$dropdown.select2();
			}, 100);  // 1000 milliseconds = 1 second
	}
</script>

<script type="text/javascript">
	function cloneNumberValue(question_id) {
		//vipin@02May2023
		var clone = $(".answer_number_field_" + question_id).first().clone().val('');
		// clone.find("input").val("");
		clone.appendTo('#AnswerNumberFieldDiv' + question_id);
	}

	function checkNumberRange(thisa, range_object) {
		var current_val = $(thisa).val();
		$(thisa).attr('style', 'border-color:lightgray !important');

		//NC trigger if out of range
		var thisnc = $(thisa).parent().find('.NCMarked' + range_object.question_id);
		var select_element = $(thisnc).parent().parent();
		var nc_value = select_element.find('#is_nc_marked_id' + range_object.question_id).val();
		if (nc_value == 1) {
			markAsNCchecked(thisnc, range_object.question_id);
		}
		//vipin@16Feb2023
		var is_remark_outrange = range_object.is_remark_outrange;
		var is_answer_remark = range_object.is_answer_remark;
		var is_answer_remark_required = range_object.is_answer_remark_required;
		var remarkdiv = $(thisa).parent().find('#AnswerRemarkDiv' + range_object.question_id).find('textarea');
		if (is_answer_remark_required != 1 && is_answer_remark == 1) {
			$(thisa).parent().parent().find('.AnswerRemarkAdd' + range_object.question_id).removeClass('active-icon');
			$(thisa).parent().parent().find('#AnswerRemarkDiv' + range_object.question_id).css('display', 'none');
			$(thisa).parent().parent().find('.AnswerRemarkAdd' + range_object.question_id).attr('onclick', "return answerRemarkClicked(this,'" + range_object.question_id + "',true)");
			remarkdiv.val('');
		}
		if (is_answer_remark_required != 1) {
			remarkdiv.removeAttr('required');
			$(thisa).parent().parent().find('#AnswerRemarkDiv' + range_object.question_id).css('display', 'none');
		}
		//end

		// Check if the value has more than 4 digits after the decimal point
		var parts = current_val.split('.');
		if (parts.length > 1 && parts[1].length > 4) {
			$(thisa).val(parts[0] + '.' + parts[1].substr(0, 4)); // Limit to 4 digits after decimal
		}

		if (range_object.is_number_range && (current_val < range_object.number_min_range || current_val > range_object.number_max_range) && current_val != '') {
			if (is_remark_outrange == 1) {
				//vipin@10Jan2023
				$(thisa).parent().parent().find('.AnswerRemarkAdd' + range_object.question_id).addClass('active-icon');
				$(thisa).parent().parent().find('#AnswerRemarkDiv' + range_object.question_id).css('display', 'block');
				$(thisa).parent().parent().find('.AnswerRemarkAdd' + range_object.question_id).attr('onclick', "return answerRemarkClicked(this,'" + range_object.question_id + "',false)");
				//end
				remarkdiv.attr('required', true);
			}
			$(thisa).attr('style', 'border-color:red !important');
			// if(range_object.is_nc_flag){
			markAsNCchecked(thisnc, range_object.question_id); //NC trigger if out range

			// }
		}
	}

	/*
    // @mitesh@02072024-function commented as planned_value not exist in new api

	function checkNumberRangedata(thisa, range_object) {

		var current_val = $(thisa).val();
		if (current_val == "" || current_val == null) {
			$(thisa).attr('style', 'style="border-color:lightgray !important;background-color: #fff;');
			return true;
		}

		//NC trigger if out of range
		var thisnc = $(thisa).parent().find('.NCMarked' + range_object.question_id);
		var select_element = $(thisnc).parent().parent();
		var nc_value = select_element.find('#is_nc_marked_id' + range_object.question_id).val();
		var planned_value = range_object.planned_value;
		var displayIngreaterEqual = range_object.displayIngreaterEqual;
		var displayInlesserEqual = range_object.displayInlesserEqual;

		if (displayIngreaterEqual == 1 && displayInlesserEqual == 1) {
			alert("Cannot apply both conditions for auditing the specific question to raise nc");
			return 1;
		}

		if (nc_value == 1) {
			markAsNCchecked(thisnc, range_object.question_id);
		}

		if (displayIngreaterEqual == 1) {
			if (current_val >= planned_value) {
				$(thisa).attr('style', 'border-color:lightgray !important;background-color: #ff4242');
				if (range_object.is_nc_flag) {
					markAsNCchecked(thisnc, range_object.question_id); //NC trigger if out range
				}
			} else {
				$(thisa).attr('style', 'border-color:lightgray !important;background-color: #25e525');
			}
		} else if (displayInlesserEqual == 1) {
			if (current_val <= planned_value) {
				$(thisa).attr('style', 'border-color:lightgray !important;background-color: #ff4242');
				if (range_object.is_nc_flag) {
					markAsNCchecked(thisnc, range_object.question_id); //NC trigger if out range
				}
			} else {
				$(thisa).attr('style', 'border-color:lightgray !important;background-color: #25e525');
			}
		} else {
			$(thisa).attr('style', 'border-color:lightgray !important;background-color: #25e525');
		}
	}
	*/
</script>

<script type="text/javascript">
	var cloneIdM = 0;

	function cloneMultiImageDiv(question_id) {
		var clone = $(".MultipleImageDiv" + question_id).last().clone();
		clone.find("input").val("");
		clone.find("img").attr("src", "");
		clone.appendTo('.multiImageClone' + question_id);
	}

	function cloneAnswerImageDiv(question_id) {
		var clone = $(".AnswerImageDiv" + question_id).last().clone();
		clone.find("input").val("");
		clone.find("img").attr("src", "");
		clone.appendTo('.answerImageClone' + question_id);
	}
</script>

<script type="text/javascript">
	var is_hide_submit_btn = '<?= $other_data->is_hide_submit_btn; ?>';

	function imgRadioClicked(thisa, id, enable_color_code_flag, is_color_flag, a,clone_number=null) {
		var spanid = '#color_code_' + id + '_' + enable_color_code_flag + '_' + a;
		var colordata = 'outline: 2px solid ' + is_color_flag + ' !important';

		var colorvalchangeid = $("#colorvalchangeinfo").val();
		$("#colorvalchangeinfo").val(spanid);
		$(colorvalchangeid).attr('style', 'outline: 2px solid black !important');
		if ((enable_color_code_flag == '1') && ($(thisa).is(':checked'))) {
			//console.log('hii');
			$(spanid).attr('style', 'outline: 2px solid black !important');
			// return 1;
		} else {
			$(spanid).attr('style', colordata);
			// return 1;
		}

		$(thisa).prev().attr('checked', true);
		var thisb = $(thisa).prev();
		radioOptionSelected(thisb, id, enable_color_code_flag, is_color_flag, a, is_option_remark_required,clone_number);
		//console.log("data");
		if (is_hide_submit_btn == 1) {
			submitAudit();
		}
	}

	function submitAudit() {
		$("#fvfAuditForm").submit();
	}
</script>

<script type="text/javascript">
	var fvf_main_field_id_is_dir = "<?= $fvf_main_field_id_is_dir; ?>";
	$(document).ready(function() {
		if (fvf_main_field_id_is_dir > 0) {
			//checkDirectoryImages();
			//setInterval(function(){checkDirectoryImages()}, 10000);
		}
	});

	function checkDirectoryImages() {
		var fvf_main_field_id = $(".fvf_main_field_id_class").val();
		var fvf_section_id = $(".fvf_section_id_class").val();
		var local_directory_path = $("#local_directory_path" + fvf_main_field_id).val();
		$.ajax({
			type: 'GET',
			url: site_url + "admin/form_via_form/webaudit/FormViaFormWebController/fnCheckDirectoryImages?is_open_url=<?= $is_open_url ?>",
			data: {
				local_directory_path: local_directory_path
			},
			dataType: "json",
			success: function(data) {
				var html_dir = "";
				data.forEach(function(img, index) {
					var index_new = index + 1;
					html_dir += `
				    <div class="col-md-3 mt-3" id="img-auto-div${index_new}${fvf_main_field_id}">
						<input type="hidden" id="answer_image_local${index_new}${fvf_main_field_id}" name="answer_image_local[${fvf_section_id}][0-0][${fvf_main_field_id}][][]" value="${img.image_name}">
						<img src="${img.image_url}" width="200" height="200" style="border:2px solid grey;padding:5px;">
					</div>`;
					/*<i class="fa fa-trash-o img-delete-icon" 
						onclick="deleteImgName(${index_new}${fvf_main_field_id})">
						</i>*/
				});
				$(".load-directory-images" + fvf_main_field_id).html(html_dir);
			}
		});
	}

	function deleteImgName(id) {
		$("#img-auto-div" + id).remove();
	}
</script>

<script type="text/javascript">
	var video_data;
	var canvas;
	var answer_type_img;
	//we don't need auto open camera #vipin@12may2023
	var image_question_id = '<?= $image_question_data->fvf_main_field_id; ?>';
	if (image_question_id) {
		fnStartCamera(null, image_question_id);
	}

	function fnStartCamera(thisa, question_id) {
		if (thisa == null) {
			$(".cameraDiv" + question_id).css("display", 'block');
			$(".cameraView" + question_id).css("display", 'block');
			video = document.querySelector("#video" + question_id);
		} else {
			$(thisa).parent('div').parent('div').find(".cameraDiv" + question_id).css("display", 'block');
			//vipin@12may2023
			$(thisa).parent('div').parent('div').find(".cameraView" + question_id).css("display", 'block');
			answer_type_img = $(thisa).attr("data-rel");
			video = $(thisa).parent('div').parent('div').find("#video" + question_id)[0];

		}

		var mediaDevices = navigator.mediaDevices.getUserMedia({
			video: true,
			audio: false,
		}).then((stream) => {
			if(video)
			{
				video.srcObject = stream;
				video.addEventListener("loadedmetadata", () => {
					video.play();
				});
				video_data = video;
			}
		}).catch((error) => {
            swal.fire('Error accessing camera, ' + error);
        });
		webcamthis = thisa;
	}

	function fnCapureImage(thisa, question_id) {
		var photocanvas = document.getElementById("photocanvas");
		canvas = document.querySelector("#capture" + question_id);
		var context = canvas.getContext('2d');
		context.drawImage(video, 0, 0, canvas.width, canvas.height);
		var data_base64 = canvas.toDataURL('image/png');
		/*Upload image direct*/
		var image_asfile = convertBase64File(data_base64);
		var this_preview = $(thisa).parent('div').parent('div').find(".cameraImagePreview" + question_id);
		var image_name_div = $(thisa).parent('div').parent('div').parent('div').find("#audit_temp_image_id" + question_id);
		uploadFileCamera(image_asfile).done(function(value) {
			var data_return = JSON.parse(value);
			var old_names = image_name_div.val();
			var new_names = old_names != '' ? old_names + "," + data_return.audit_temp_image : data_return.audit_temp_image;
			image_name_div.val(new_names);
			var image_html = `<div class="mt-2">
    		<i class="fa fa-close closeiconimage" 
	    	onclick='deleteCaptureImage(this,${question_id})' 
	    	rel="${data_return.audit_temp_image}"></i>
	    	<img src="${data_base64}" rel="${data_return.audit_temp_image}"
	    	style="margin-right:2px;border:1px solid grey;padding:3px;width:100%;height:auto;">
    		</div>`;
			this_preview.append(image_html);
			var inputElement = document.querySelector('#answer_file' + question_id);
			if (inputElement && inputElement.hasAttribute('required')) {
				inputElement.setAttribute('data-custom-validation11', 'true');
				inputElement.removeAttribute('required');
			}
		});
		/*end*/
	}

	function deleteCaptureImage(thisa, question_id) {
		$(thisa).parent('div').remove();
		var image_name = $(thisa).attr('rel');
		var image_name_div = $('.cameraDiv' + question_id).parent('div').find("#audit_temp_image_id" + question_id);
		var old_names = image_name_div.val();
		var string_ar = old_names.split(',');
		var filteredArray = string_ar.filter(function(e) {
			return e !== image_name
		})
		var filterData = filteredArray.join(',');
		image_name_div.val(filterData);
		if (filterData == undefined || filterData == '') {
			var inputElement = document.querySelector('#answer_file' + question_id);
			if (inputElement && inputElement.hasAttribute('data-custom-validation11')) {
				inputElement.setAttribute('required', 'true');
				inputElement.removeAttribute('data-custom-validation11');
			}
			// $("#answer_file"+question_id).find("[data-custom-validation11]").each(function() {
			// 	$(this).removeAttr("data-custom-validation11"); // remove the 'required' attribute
			// 	$(this).attr("required", "true"); // add a custom validation attribute
			// });
		}
	}

	function uploadImageAjaxWebcam(data) {
		return $.ajax({
			url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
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
		for (var n = 0; n < imageContent.length; n++) {
			view[n] = imageContent.charCodeAt(n);
		}
		return new File([buffer], 'camera.png', {
			type: type
		});
	}

	function uploadFileCamera(image_asfile, question_id) {
		var data = new FormData();
		data.append('answer_image', image_asfile);
		data.append('csrf_token', $("#csrf_token_id").val());
		return uploadImageAjaxWebcam(data).done(function(value) {});
	}

	function closeCamera(thia, id) {
		myImages = [];
		video_data.srcObject.getTracks().forEach(function(track) {
			track.stop();
		});
		//Hide camera div section
		// $(".cameraDiv"+id).css('display','none');
		// to hide camera only #vipin@12may2023
		// $(".cameraView"+id).css('display','none');
		$(thia).parent('div').parent('div').find(".cameraView" + id).css('display', 'none');
		// cameraView
	}

	function isRemarkClear(thiselement, question_id) {
		$('#answer_remark' + question_id).val('');
		// answer_remark
	}
</script>
<script type="text/javascript">
	var is_hide_submit_btn = '<?= $other_data->is_hide_submit_btn; ?>';
	if (is_hide_submit_btn == 1) {
		$(function() {
			$('body').keydown(function(e) {
				e.preventDefault();
				if (e.altKey && e.keyCode == 78) { //alt + a
					$("form#fvfAuditForm").submit();
				}
			});
		});
	}
</script>

<script type="text/javascript">
	<?php if ($is_range == '1') { ?>
		rangeslidervalue();
	<?php } ?>

	function rangeslidervalue(thisa) {
		$(thisa).addClass('slide_changed');
		$(thisa).trigger('keyup');
		let qid = $(thisa).parents().find('.fvf_main_field_id_class').val();
		var scoresar = $(".slide_changed").map(function() {
			return parseInt($(this).val());
		}).get();
		totalScoreGivenAr[qid] = scoresar.reduce((partialSum, a) => partialSum + a, 0);

		var totalar = $(".slide_changed").map(function() {
			return parseInt($(this).attr('data-slider-max'));
		}).get();
		totalScoreAr[qid] = totalar.reduce((partialSum, a) => partialSum + a, 0);
		calculateTotalScoreValue();
	}

	//@kiran@14-6-2023&&23102023 Dynamic caluculation of Scoring and Radio type
	var totalScoreSum = 0;
	calculateTotalScore();

	function calculateTotalScore() { //@kiran@23102023
		const elements = document.querySelectorAll('[data-slider-max], [maxqnum]');
		let totalSum = 0;
		let element_name = '';
		elements.forEach(element => {
			const dataSliderMaxValue = parseFloat(element.getAttribute('data-slider-max'));
			const maxqnumValue = parseFloat(element.getAttribute('maxqnum'));
			const elementnameValue = element.getAttribute('name');
			// Check if the values are not NaN and add them to the totalSum
			if (elementnameValue != element_name) {
				if (!isNaN(dataSliderMaxValue)) {
					totalSum += dataSliderMaxValue;
				}
				if (!isNaN(maxqnumValue)) {
					totalSum += maxqnumValue;
				}
			}
			element_name = elementnameValue;
		});
		totalScoreSum = totalSum;
		calculateTotalScoreValue();
	}

	function calculateTotalScoreValue() {
		//let totalScoreSum = totalScoreAr.reduce((sum, current) => sum + current, 0);
		let totalScoreGivenSum = totalScoreGivenAr.reduce((sum, current) => sum + current, 0);
		let totalPerc = totalScoreSum != 0 ? ((totalScoreGivenSum / totalScoreSum) * 100).toFixed(2) : '0';
		let totalScore = totalScoreGivenSum + '/' + totalScoreSum + '(' + totalPerc + '%)';
		$("#totalscorevalue").text(totalScore);
	}
</script>
<?php $this->load->view('layout/cdn/mathjs'); ?>
<script type="text/javascript">
	function checkFormValidation(thiselement, range_object) {
		checkNumberRange(thiselement, range_object);
		var fields_array = JSON.parse('<?= json_encode($validation_fields) ?>');
		for (let i = 0; i < fields_array.length; i++) {
			var isAllValueFilled = true;
			for (let key in fields_array[i]) {
				var formula = $("#numberidv" + key).attr("esg_answer_formula");
				if (fields_array[i].hasOwnProperty(key)) {
					const values = fields_array[i][key];
					values.forEach(function(element) {
						var fieldInputValue = parseFloat($("#numberidv" + element).val());
						if (isNaN(fieldInputValue)) {
							isAllValueFilled = false;
							$("#numberidv" + key).val('');
						} else {
							formula = formula.split(element).join(fieldInputValue);
						}

					})
				}
				if (isAllValueFilled) {
					formula = formula.split('{').join('(');
					formula = formula.split('}').join(')');
					const result = math.evaluate(formula);
					$("#numberidv" + key).val(result);

					// var current_val = $(thisa).val();
					$("#numberidv" + key).attr('style', 'border-color:lightgray !important');

					//NC trigger if out of range
					var thisnc = $("#numberidv" + key).parent().find('.NCMarked' + key);
					var select_element = $(thisnc).parent().parent();
					var nc_value = select_element.find('#is_nc_marked_id' + key).val();
					if (nc_value == 1) {
						markAsNCchecked(thisnc, key);
					}
					var number_min_range = $("#numberidv" + key).attr("number_min_range")
					var number_max_range = $("#numberidv" + key).attr("number_max_range")
					if (result < number_min_range || result > number_max_range) {
						$("#numberidv" + key).attr('style', 'border-color:red !important');
						markAsNCchecked(thisnc, key); //NC trigger if out range
					}
				}
			}
		}
	}
</script>

<script type="text/javascript">
	function markAsNcType(thiselement, question_id, type) {

		var select_element = $(thiselement).parent().parent();
		$("#markAsNcTypeFirst" + question_id).css("background", 'lightgrey');
		$("#markAsNcTypeSecond" + question_id).css("background", 'lightgrey');
		$("#markAsNcTypeThird" + question_id).css("background", 'lightgrey');
		$("#markAsNcTypeFourth" + question_id).css("background", 'lightgrey');
		if (type == 1) {
			$("#markAsNcTypeFirst" + question_id).css("background", '#ffc107');
			$("#marked_nc_type" + question_id).val(type);
		} else if (type == 2) {
			$("#markAsNcTypeSecond" + question_id).css("background", '#ffc107');
			$("#marked_nc_type" + question_id).val(type);
		} else if (type == 3) {
			$("#markAsNcTypeThird" + question_id).css("background", '#ffc107');
			$("#marked_nc_type" + question_id).val(type);
		} else if (type == 4) {
			$("#markAsNcTypeFourth" + question_id).css("background", '#ffc107');
			$("#marked_nc_type" + question_id).val(type);
		}
	}


	// $('.select2removed').select2();
</script>

<script type="text/javascript">
	/*@kiran@08012024 - ExternalApi answer type api functions*/
	function fetchExternalApiData(thisa, question_id) {
		let answer = $(`#externalApiAnswer${question_id}`).val();
		if (!answer) {
			return false;
		}
		$.ajax({
			url: site_url + "admin/form_via_form/webaudit/FormViaFormWebController/getExternalApiData",
			type: "GET",
			data: {
				question_id: question_id,
				answer: answer
			},
			success: function(res) {
				let dataview_div = $(`.external_apidata${question_id}`);
				var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
				if (!res) {
					dataview_div.html('Something went wrong with api');
				} else {
					res.forEach(function(value, index) {
						for (var key in value) {
							htmlappend += "<p><strong>" + key + "</strong> : " + value[key] + "</p>";
						}
						htmlappend += "<hr>";
					});
				}
				htmlappend += "</div>";
				dataview_div.html(htmlappend);
			}
		});
	}
	/*End*/
</script>

<script type="text/javascript">
	function getOptionId(thiselement, question_id, type, attrName = 'idname',clone_number=null) {
		var selected_option_id = '';
		var selected_radiovalue = '';
		if (type == 'selected') {
			selected_option_id = $(thiselement).find('option:selected').attr(attrName);
		}
		if (type == 'checked') {
			selected_option_id = $(thiselement).parent().parent().find('input:checked').map(function() {
				return $(this).attr(attrName);
			}).get().join(',');

			selected_radiovalue = $(thiselement).parent().parent().find('input:checked').map(function() {
				return $(this).attr('radiovalue');
			}).get().join(',');

		}
	
		$('#fvf_main_field_option_id' + question_id+'_'+clone_number).val(selected_option_id);
		$('#fvf_main_field_option_value' + question_id+'_'+clone_number).val(selected_radiovalue);
	}
</script>

<script type="text/javascript">
	// to calculate min max and avg on bluetooth,range,number,radio
	var minValue;
	var maxValue;
	var avgValue;
	$(document).ready(function() {
		$('form :input').on('change keyup', function(event) {
			inputValues = [];
			$('[id*="vrange_slider"]').each(function() {
				if ($(this).hasClass('slide_changed')) {
					inputValues.push(parseInt($(this).val()));
				}
			});
			$('[id*="numberidv"]').each(function() {
				var num = $(this).val();
				if (!isNaN(parseInt(num)) && parseInt(num) == num) {
					inputValues.push(parseInt(num));
				}
			});

			$('[id*="bluetooth"]').each(function() {
				var num = $(this).val();
				if (!isNaN(parseInt(num)) && parseInt(num) == num) {
					inputValues.push(parseInt(num));
				}
			});

			$('[class*="radioId"]').each(function() {
				if ($(this).prop('checked')) {
					var num = $(this).attr('radiovalue');
					if (!isNaN(parseInt(num)) && parseInt(num) == num) {
						inputValues.push(parseInt(num));
					}
				}
			});
			minValue = 0;
			maxValue = 0;
			avgValue = 0;
			if (inputValues.length > 0) {
				var minValue = Math.min.apply(null, inputValues);
				var maxValue = Math.max.apply(null, inputValues);
				var sum = inputValues.reduce((acc, val) => acc + val, 0);
				var avgValue = sum / inputValues.length;
				avgValue = Number.isInteger(avgValue) ? avgValue : avgValue.toFixed(2);
			}
			$('#minValue').html(minValue);
			$('#maxValue').html(maxValue);
			$('#avgValue').html(avgValue);
		});
	});
</script>
<script type="text/javascript">
	function autoResize(thiselement,question_id) {
		thiselement.style.height = 'auto'; // Reset the height to auto
		thiselement.style.height = thiselement.scrollHeight + 'px'; // Set the height based on the content
		var thisnc = $(thiselement).parent().find('.NCMarked'+question_id);
		var select_element = $(thisnc).parent().parent();
		var nc_value = select_element.find('#is_nc_marked_id'+question_id).val();
		if(nc_value == 1){
			markAsNCchecked(thisnc,question_id);
		}
	}

	function confirmSwal()
	{
		swal.fire({
				title: 'Are you sure want to exit?',
				text: "You won't be able to revert this!",
				//icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Yes!',
				cancelButtonText: 'No, cancel!',
				allowOutsideClick: false, // This prevents closing the modal on outside click
			}).then((result) => {
				if (result.isConfirmed) {
					history.go(-1);
				}
		});
	}

	function convertText(textarea, conversionType = '') {
        if (conversionType) {
            let text = textarea.value;
            let convertedText;
            switch (conversionType) {
                case 'toLowerCase':
                    convertedText = text.toLowerCase();
                    break;
                case 'toUpperCase':
                    convertedText = text.toUpperCase();
                    break;
                case 'toTitleCase':
                    convertedText = text.replace(/\w\S*/g, function(txt) {
                        return txt.charAt(0).toUpperCase() + txt
                            .substr(1).toLowerCase();
                    });
                    break;
                default:
                    convertedText = text;
            }
            textarea.value = convertedText;
        }
    }

	function checkForAutoFillAns(cloneNumber) //@mitesh@27042026-Added parameter cloneNumber
	{
		//@mitesh@27042026-Added [data-clone-no="+cloneNumber+"]
		$(".dropDownAnsType[data-clone-no="+cloneNumber+"]").each(function(){
			if($(this).attr("data-clone-no")!="#clone_number#")
			{
				if($(this).val() && $(this).attr("data-is-default-ans-accept")== 1)
				{
					drpdownOptionSelectedForDrillDown($(this),$(this).attr("data-fvf_main_field_id"),$(this).attr("data-clone-no"))
				}				
			}
		});
	}

	function callRadioOptionSelect(selector, fvf_main_field_id, enable_color_code_flag, is_color_flag, a, is_option_remark_required, taskResponsibleId, calledOn, uniqueSectionCount, fvf_main_field_option_id) {
        //This function is called on load #@mitesh@30012025 - #TotalScroreRepeatSection
        var radio = document.querySelector(selector);
        radioOptionSelected(radio, fvf_main_field_id, enable_color_code_flag, is_color_flag, a, is_option_remark_required, taskResponsibleId, calledOn, uniqueSectionCount, fvf_main_field_option_id);
    }
</script>
