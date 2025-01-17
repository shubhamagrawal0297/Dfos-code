<style type="text/css">
	.mobile-title{
		/*text-align: center;*/
	}
	.mobile-title > strong{
		font-size: 17px;
    	color: #1A7EBC;
	}
	.main-div{
		width: 450px;
	    height: 480px;
	    overflow-y: scroll;
	    border: 2px solid lightgrey;
	    /*margin: 0 auto;*/
	}
	.section-div{
		background: lightgrey;
    	padding: 10px;
	}
	.section-div > i {
		font-size: 9px;
    	vertical-align: text-top;
	}
	.section-div > span{
		font-size: 15px;
		margin-left: 10px;
    	vertical-align: middle;
	}

	.question-div{
		background: white;
	    margin:8px 4px;
	    padding: 8px;
	    border-radius: 6px;
	    box-shadow: 0px 0px 2px 1px lightgrey;
	}
	.question-name > i{
	    color: lightgrey;
	    float: right;
	    line-height: 18px;
	}
	.answer-option > input{
		border-color: black !important;
	}
	.question-image > img {
	    width: 100%;
	    height: 100px;
	}
	.radio-div{
		display: inline-flex;
		width: 100%;
	}
	.radio-options{
		width: 32%;
	}
	.radio-options > input{
		height: 18px;
		width:18px;
		vertical-align: top;
	}

	.checkbox-div{
		width: 100%;
	}
	.checkbox-options > input{
		height: 18px;
		width:18px;
		vertical-align: top;
	}

	.icon-flag{
		background: lightgrey;
	    padding: 6px 12px;
	    border: 1px solid lightgrey;
	    font-size: 18px;
	    border-radius: 5px;
	}
	.text-flag{
		font-weight: 100;
	    padding: 12px 12px 7px 12px;
	    font-size: 12px;
	}
	.signature-div{
		background: white;
	    border: 1px solid lightgrey;
	    height: 100px;
	    width: 100%;
	    margin-bottom: 10px;
	}
	.signature-div > p{
		text-align: center;
    	margin: 15% auto;
	}
	.notes-section > p {
	    font-size: 15px;
	}
</style>

<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--mobile row" style="padding:15px;">
				<div class="col-md-6">
					<!-- <div class="mobile-title">
						<strong>Mobile Preview</strong>
					</div> -->
					<div class="main-div">
						<?php
							foreach ($question_list as $key => $value) {

								$is_signature = $value->is_signature;
						?>
							<div class="col-md-12" style="padding: 0">
								<div style="pointer-events:none">
									<div class="section-div">
										<i class="fa fa-circle"></i>
										<span class="m-accordion__item-title">
											<?=$value->section_name;?>
										</span>
									</div>
									<?php
										foreach ($value->question_list as $keyQ => $value_q) {
											$index = $keyQ+1;
									?>
										<div class="question-div">
											<div class="question-name">
												<span>Que <?=$index;?>. &nbsp; <?=$value_q->question_name;?></span>
												<i class="fa fa-info-circle"></i>
											</div>
											
											<?php
												if($value_q->question_image) {
											?>
											<div class="question-image mt-3 mb-3 ml-2">
												<img src="<?=$value_q->question_image;?>">
											</div>
											<?php
												}
											?>

											<div class="question-options mt-3 ml-2">

												<?php
													if($value_q->answer_type =='Textbox') {
												?>
													<div class="answer-option">
														<input type="text" class="form-control" placeholder="Enter answer" required>
													</div>
												<?php } ?>

												<?php
													if($value_q->answer_type =='Number') {
												?>
													<div class="answer-option">
														<input type="number" class="form-control" placeholder="Enter answer" required>
													</div>
												<?php } ?>

												<?php
													if($value_q->answer_type =='Date') {
												?>
													<div class="answer-option">
														<input type="date" class="form-control" placeholder="Enter answer" required>
													</div>
												<?php } ?>

												<?php
													if($value_q->answer_type =='Textarea') {
												?>
													<div class="answer-option">
														<textarea placeholder="Enter Answer" class="form-control col-lg-12"></textarea>
													</div>
												<?php } ?>

												<?php
													if($value_q->answer_type =='Scoring') {
												?>
													<div class="range_sliderdiv">
														<input class="ex5" type="text" name="answer[<?=$value_q->question_id;?>]" data-slider-min="<?=$value_q->scoring_min_range;?>" data-slider-max="<?=$value_q->scoring_max_range;?>" data-slider-step="<?=$value_q->scoring_step_range;?>" data-slider-value="0"/>
													</div>
												<?php } ?>

												<?php
													if($value_q->answer_type =='Radio') 
													{
												?>
													<div class="radio-div mt-2">
														<?php
															foreach ($value_q->answer_option as $keyA => $value_a) {
														?>
														<div class="radio-options mr-1">
															<input type="radio" name="answer_radio<?=$value_q->question_id;?>">
															&nbsp;<label><?=$value_a->ans_option_name;?></label>
														</div>
														<?php
															}
														?>
													</div>
												<?php } ?>

												<?php
													if($value_q->answer_type =='Checkbox') 
													{
												?>
													<div class="checkbox-div mt-2">
														<?php
															foreach ($value_q->answer_option as $keyA => $value_a) {
														?>
														<div class="checkbox-options mr-1">
															<input type="checkbox" name="answer_checkbox<?=$value_q->question_id;?>">
															&nbsp;<label><?=$value_a->ans_option_name;?></label>
														</div>
														<?php
															}
														?>
													</div>
												<?php } ?>

												<?php
													if($value_q->answer_type =='Dropdown') 
													{
												?>
													<select name="answer[<?=$value_q->question_id;?>]" class="form-control m-select2 DynamicSelect" required>
														<option value="">------ Select Answer ------</option>
													<?php
														if(!empty($value_q->answer_option))	{
															foreach ($value_q->answer_option as $key => $value_op) {
													?>
														<option value="<?=$value_op->ans_option_name;?>"><?=$value_op->ans_option_name;?></option>
													<?php
															}
														}
													?>
													</select>
												<?php
													}
												?>

												<?php if($value_q->is_value == 1) { ?>
													<input placeholder="Enter Value" type="text" class="form-control mt-3">
												<?php } ?>

											</div>

											<div class="question-flag-div mt-3 ml-2" style='<?=$value_q->show_external_view_flag !=1 ? 'display:none' : "";?>'>
												<div class="question-flags-icons">
													<i class="fa fa-pencil icon-flag"></i>
													<span class="icon-flag text-flag" style="<?=$value_q->answer_type =='Radio' ? 
													'display:none' : '';?>">NC</span>
													<span class="icon-flag text-flag">I</span>
													<span class="icon-flag text-flag">RNC</span>
													<i class="fa fa-camera icon-flag"></i>
												</div>
											</div>

											<div class="question-is-value mt-3 ml-2">
												<?php if($value_q->is_scoring_value == 1){?>
													<input type="number" class="form-control" placeholder="Enter score" required>
												<?php
													}
												?>
												<?php if($value_q->is_description == 1){?>
													<textarea placeholder="Enter Description" name="answer_description[<?=$value_q->question_id;?>]" type="text" class="form-control mt-2"></textarea>
												<?php
													}
												?>
											</div>
										</div>
									<?php
										}
									?>
								</div>
							</div>
						<?php
							}
						?>
						<?php if($is_signature == 1){ ?>
						<div class="col-md-12 mt-3">
							<div class="signature-div">
								<p>Click here to signature</p>
			                </div>
						</div>
						<?php } ?>
					</div>
				</div>
				<div class="col-md-6">
					<div class="notes-section mt-5">
						<p class="mb-3"><strong>Notes : </strong></p>
						<p>* This is just preview of your actual checksheet.</p>
						<p>* Please verify your look & feel before conducting an audit.</p>
						<p>* To perform actual audit use techfiles mobile application</p>
						<p>* You can not conduct an audit from this preview.</p>
						<p>* To modify or create question for this checksheet use create checksheet tab.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Range slider -->
<link rel="stylesheet" type="text/css" href="https://seiyria.com/bootstrap-slider/css/bootstrap-slider.css">
<script type="text/javascript" src="https://seiyria.com/bootstrap-slider/js/bootstrap-slider.js"></script>
<script type="text/javascript">
	$(".ex5").slider({
		tooltip: ''
	});
</script>
<!-- end -->

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"Select Answer"
    });
</script>