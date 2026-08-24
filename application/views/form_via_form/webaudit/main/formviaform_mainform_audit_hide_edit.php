<style type="text/css">
	.select2{
		width: 100% !important;
	}
	.select2-container--open {
	    z-index: 9999999
	}
	/* //@mitesh@23042025#DateAndSliderInAuditEdit */
	.datepicker {
        z-index: 1060 !important;
    }
</style>
<div class="edit_view">
	<div class="detail_view">
		<p><strong>Question : </strong><?=$audit_data->opt_question_name;?></p>
		<p>
		<?php if($audit_data->answer_type == 'Image'):?>
			<img src="<?=$audit_data->image_answer_url;?>" width="100">
		<?php else:?>
			<strong>Answer : </strong><?=$audit_data->answer;?>
		<?php endif;?>
		</p>
	</div>
	<form method="post" action="<?=site_url();?>admin/web/formviaform/webaudit/mainform/audit-hide-edit-store">
	    
	    <input type="hidden" name="fvf_main_op_quest_audit_id" value="<?=$audit_data->fvf_main_op_quest_audit_id;?>">
	    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	    <input type="hidden" name="date" id="date_id" value="<?=$audit_data->created_at;?>">

		<input type="hidden" name="ans_opt_question_id" class="ans_opt_question_id_<?=$audit_data->opt_question_id;?>" value="<?=$audit_data->ans_opt_question_id?>">
		<input type="hidden" name="ans_opt_question_value" class="ans_opt_question_value_<?=$audit_data->opt_question_id;?>" value="<?=$audit_data->ans_opt_question_value?>">

	    <label>New Answer</label>
	    <?php if($audit_data->answer_type == "Textbox") { ?>
			<input type="text" name="answer" value="<?=$audit_data->answer;?>" class="form-control" required>
		<?php } ?>

		<?php if($audit_data->answer_type == "Number") { ?>
			<input type="number" name="answer" value="<?=$audit_data->answer;?>" class="form-control" step="any" required>
		<?php } ?>


		<?php if($audit_data->answer_type == "Date") {
		//@mitesh@23042025#DateAndSliderInAuditEdit
		// @Nilesh@04052026## - Handle date range for date type question in audit edit form
		$pastDays = isset($audit_data->past_days) ? (int) $audit_data->past_days : 0;
		$futureDays = isset($audit_data->future_days) ? (int) $audit_data->future_days : 0;
		$minDate = "";
		$maxDate = "";
		$currentDate = date('Y-m-d');
		if ($pastDays === 1 && $futureDays === 1) {
			$minDate = $currentDate;
			$maxDate = $currentDate;
		} elseif ($pastDays === 0 && $futureDays > 0) {
			$maxDate = date('Y-m-d', strtotime("+{$futureDays} days"));
		} elseif ($futureDays === 0 && $pastDays > 0) {
			$minDate = date('Y-m-d', strtotime("-{$pastDays} days"));
		} elseif ($pastDays > 0 && $futureDays > 0) {
			$minDate = date('Y-m-d', strtotime("-{$pastDays} days"));
			$maxDate = date('Y-m-d', strtotime("+{$futureDays} days"));
		}
		// end @Nilesh@04052026##
		?>
			<input type="text" name="answer" value="<?=$audit_data->answer;?>" class="form-control m_datetimepicker_date test" data-start-date="<?= $minDate ?>" data-end-date="<?= $maxDate ?>" placeholder="yyyy-mm-dd" required readonly>
		<?php 
			}
		?>

		<?php if($audit_data->answer_type == "DateTime") { ?>
			<input type="text" name="answer" value="<?=$audit_data->answer;?>" class="form-control m_datetimepicker_datetime" required>
		<?php } ?>

		<?php if($audit_data->answer_type == "Dropdown") { ?>
			<select 
			class="form-control DynamicSelect" 
			name="answer"
			onchange="updateHiddenQuestionData(
                            this,
                            'select',
                            <?=$audit_data->opt_question_id;?>
                            )" 
			required>
				<option value="">--- Select Value ---</option>
				<?php
					foreach ($audit_data->option_question_options as $key_op => $value_op) {
				?>
					<option 
						data-ans_opt_question_id="<?= $value_op->ans_opt_question_id; ?>"
                        data-ans_opt_question_value="<?= $value_op->ans_opt_question_value; ?>"
						value="<?=$value_op->ans_opt_question_name;?>" 
						<?php echo ($value_op->ans_opt_question_name == $audit_data->answer ) ?  ' selected="selected"' : "" ;  ?> 
					>
					<?=$value_op->ans_opt_question_name;?>
				</option>
				<?php
					}
				?>
			</select>
		<?php } ?>

		<?php if($audit_data->answer_type == "Radio") { ?>
			<?php
				foreach ($audit_data->option_question_options as $key_op => $value_op) {
			?>
				<div class="RadioDiv row">
					<div class="col-1">
						<input 
						onchange="updateHiddenQuestionData(
							this,
							'radio',
							<?=$audit_data->opt_question_id;?>
							'<?= $value_op->ans_opt_question_id; ?>',
							'<?= $value_op->ans_opt_question_value; ?>'
						)"
						type="radio" name="answer" value="<?=$value_op->ans_opt_question_name;?>" <?php echo ($value_op->ans_opt_question_name == $audit_data->answer ) ?  "checked" : "" ;  ?> style="width: 20px;height: 20px;" required>
					</div>
					<div class="col-10 p-0">
						<label class="" style=""><?=$value_op->ans_opt_question_name;?></label>
					</div>
				</div>
			<?php
				}
			?>
		<?php } ?>

		<?php if($audit_data->answer_type == "Checkbox") { ?>
			<input type="hidden" name="answer" class="checkboxquestionvalue<?=$audit_data->opt_question_id;?>" value="<?=$audit_data->answer;?>">
			<?php
				$answer_ex = explode(',',$audit_data->answer);
				foreach ($audit_data->option_question_options as $key_op => $value_op) {
			?>
				<div class="" style="display: block;width: 100%;">
					<input 
					type="checkbox" 
					data-ans_opt_question_id="<?= $value_op->ans_opt_question_id; ?>"
					data-ans_opt_question_value="<?= $value_op->ans_opt_question_value; ?>"
					value="<?=$value_op->ans_opt_question_name;?>" 
					<?=in_array($value_op->ans_opt_question_name,$answer_ex) ? 'checked' : '';?> 
					style="width: 20px; height: 20px;" 
					class="checkboxquestion<?=$audit_data->opt_question_id;?>" 
					onclick="checkboxchecked(this,<?=$audit_data->opt_question_id;?>)">&nbsp;&nbsp;&nbsp;
					<strong >
						<font><?=$value_op->ans_opt_question_name;?></font>
					</strong>
				</div>
			<?php
				}
			?>
		<?php } ?>

		<?php if($audit_data->answer_type == "Image") { ?>
			<div class="mt-3 ml-3">
				<input type="hidden" name="answer" value="<?=$audit_data->answer;?>" class="audit_temp_image_cls" id="audit_temp_image_id">
				<input type="file" name="answer_image" id="answer_file" class="form-control" onchange="readImageUploadQues(this);" <?=$audit_data->image_attachment_mandatory ? "required" : "";?>>
				<img id="imagepreview" src="" alt="" />
			</div>
		<?php } ?>

		<button type="Submit" class="btn btn-primary m-btn m-btn--custom mt-3">
			Submit
		</button>

	</form>
</div>

<script type="text/javascript">
	$(".DynamicSelect").select2({
		placeholder:"Select Here"
	});
    $(document).on('focus', '.m_datepicker_targetdate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
	$(".m_datetimepicker_datetime").datetimepicker();

	//@mitesh@23042025#DateAndSliderInAuditEdit
    $(document).on('focus', '.m_datetimepicker_date', function() {
        var $this = $(this);

        if ($this.data('datepicker')) {
            return; // already initialized
        }

        var options = {
            format: 'yyyy-mm-dd',
            todayHighlight: true,
            autoclose: true
        };
		// @Nilesh@04052026## - Get date range for date type question in audit edit form
        var startDate = $this.attr('data-start-date');
        var endDate = $this.attr('data-end-date');

        if (startDate) {
            options.startDate = startDate;
        }

        if (endDate) {
            options.endDate = endDate;
        }
		// end @Nilesh@04052026

        $this.datepicker(options);
    });
</script>

<script type="text/javascript">
	function checkboxchecked(thisa,id) {
		var selectedId = ".checkboxquestion"+id;
		var data = $(selectedId+':checked').map(function() {
			return this.value;
		}).get().join(',');

		var ansOptQuestionIds = $(selectedId + ':checked').map(function() {
            return $(this).attr('data-ans_opt_question_id');
        }).get().join(',');

		$(".checkboxquestionvalue"+id).val(data?data:"");
		$(".ans_opt_question_id_"+id).val(ansOptQuestionIds?ansOptQuestionIds:"");
	}
	function readImageUploadQues(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $(input).closest('div').find('#imagepreview')
                    .attr('src', e.target.result)
                    .width(100)
                    .height(100);
            };
            reader.readAsDataURL(input.files[0]);
            uploadAnswerImage(input,input.files[0]);
        }
    }
    function uploadAnswerImage(thisa,file,id)
    {
        var data = new FormData();
	    data.append('answer_image', $(thisa).closest('div').find("#answer_file").get(0).files[0]);
	    data.append('csrf_token', $("#csrf_token_id").val());
    	uploadImageAjax(thisa,data);
    }
    
    function uploadImageAjax(thisa,data,id){
    	
    	let datepass = $('#date_id').val();
    	data.append('date',datepass);
    	
    	$.ajax({
		    url: site_url+"admin/web/formviaform/tempimage/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		      	var data = JSON.parse(res);
		      	$("#audit_temp_image_id").val(data.audit_temp_image);
		    }
		});
    }

	//@mitesh@05022025 #StoreHiddenQuestionId
	function updateHiddenQuestionData(
		currentElement,
		questionType,
		id,
		hiddenQuestionId=null,
		hiddenQuestionVal=null
	)
	{
		var hiddenQuestionId = hiddenQuestionId;
        var hiddenQuestionVal = hiddenQuestionVal;

		if (questionType == 'select' || questionType == 'material') {
            hiddenQuestionId = $(currentElement).find('option:selected').attr('data-ans_opt_question_id');
            hiddenQuestionVal = $(currentElement).find('option:selected').attr('data-ans_opt_question_value');
        }

		hiddenQuestionId = hiddenQuestionId ? hiddenQuestionId : null;
        hiddenQuestionVal = hiddenQuestionVal ? hiddenQuestionVal : null;

        //@mitesh@05022025 #StoreHiddenQuestionId
        $(".ans_opt_question_id_" + id).val(hiddenQuestionId ? hiddenQuestionId : "");
        $(".ans_opt_question_value_" + id).val(hiddenQuestionVal ? hiddenQuestionVal : "");
	}
</script>