<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
  /* #working_days_group label.active {
		background-color: #007bff;
		color: white;
		border-color: #605c5c;
	} */

	.btn-workingdays {
		color: #333;
		background-color: #f0f0f0;
		border-radius: 20px;
		border-color: lightgrey;
	}
	.btn-workingdays.active {
		background-color: #605c5c  !important;
		color: white;
		border-color: #605c5c;
	}
	.btn-workingdays:hover {
		/* background-color: #007bff  !important;
		color: white;
		border-color: #007bff; */
		background-color: #605c5c  !important;
		color: white;
		border-color: #605c5c;

	}
	#shiftAddEditView .modal-content{
        width: 75% !important;
        left: 100px !important;
    }

	/* Hide native checkbox */
	.custom-checkbox-label input[type="checkbox"] {
		display: none;
	}

	/* Circle design */
	.custom-checkbox {
		display: inline-block;
		height: 20px;
		width: 20px;
		border-radius: 50%;
		background-color: #ccc;
		margin-right: 10px;
		vertical-align: middle;
		position: relative;
		transition: all 0.3s ease;
	}

	/* When checkbox is checked */
	.custom-checkbox-label input[type="checkbox"]:checked + .custom-checkbox {
		background-color: #6e6e72; /* green */
		box-shadow: 0 0 0 2px #6e6e72;
	}

	/* Checkmark */
	.custom-checkbox::after {
		content: '';
		position: absolute;
		top: 3px;
		left: 7px;
		width: 6px;
		height: 11px;
		border: solid white;
		border-width: 0 2px 2px 0;
		transform: rotate(45deg);
		opacity: 0;
		transition: all 0.2s ease;
	}

	/* Show checkmark when checked */
	.custom-checkbox-label input[type="checkbox"]:checked + .custom-checkbox::after {
		opacity: 1;
	}
	.position-relative {
    	position: relative;
	}

	.time-input-icon {
		position: absolute;
		right: 12px;
		top: 50%;
		transform: translateY(-50%);
		pointer-events: none;
	}
</style>

<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/digital-twin-new/shift-add-store" id="submit_shift">

    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />

    <?php if(isset($shift_edit->shift_id)) { ?>
        <input type="hidden" name="shift_id" value="<?=$shift_edit->shift_id;?>">
    <?php } ?>

    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="example-email-input" class="form-label">
                        Shift Name <span class="required-star">*</span>
                    </label>
                    <input class="form-control m-input" type="text" value="<?=(!empty($shift_edit) ? $shift_edit->shift_name : '');?>" name="shift_name" required="" placeholder="Shift Name*">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="example-email-input" class="form-label">
                        Start Time <span class="required-star">*</span>
                    </label>
                    <div class="position-relative"><input class="form-control m-input" onchange="calculatehour();" id="start_time" type="text" required value="<?=(!empty($shift_edit) ? $shift_edit->start_time : '');?>" name="start_time" required="" placeholder="Enter Time"><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px"></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="example-email-input" class="form-label">
                            End Time <span class="required-star">*</span>
                        </label>
                        <div class="position-relative"><input class="form-control m-input" id="end_time" type="text" required value="<?=(!empty($shift_edit) ? $shift_edit->end_time : '');?>" onchange="calculatehour();" name="end_time"  placeholder="Enter Time"><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px"></div>
                        <!-- readonly -->
                    </div>
                </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="start_day">Start Day <span class="required-star">*</span></label>
                    <div class="m-radio-inline">
						<select class="form-control m-input m-select2" name="start_day_status" required id="start_day" style="width:100%;">
							<option value="" disabled selected>Select Start Day</option>
							<option value="0" <?= (!empty($shift_edit) && $shift_edit->start_day == '0' ? 'selected' : ''); ?>>Current Day</option>
							<option value="1" <?= (!empty($shift_edit) && $shift_edit->start_day == '1' ? 'selected' : ''); ?>>Next Day</option>
						</select>
                        <!-- <label class="m-radio"><input type="radio" id="start_day" required name="start_day_status" value="0" <?=(!empty($shift_edit) && $shift_edit->start_day == '0' ? 'checked' : '');?> onchange="calculatehour();" >Current Day<span></span></label> -->
                        <!-- <label class="m-radio"><input type="radio" id="start_day" required name="start_day_status" <?=(!empty($shift_edit) && $shift_edit->start_day == '1' ? 'checked' : '');?> value="1" onchange="calculatehour();">Next Day<span></span></label> -->
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="end_day">End Day <span class="required-star">*</span></label>
					<select class="form-control m-input m-select2" name="end_day_status" required id="end_day" style="width:100%;">
						<option value="" disabled selected>Select End Day</option>
						<option value="0" <?= (!empty($shift_edit) && $shift_edit->end_day == '0' ? 'selected' : ''); ?>>Current Day</option>
						<option value="1" <?= (!empty($shift_edit) && $shift_edit->end_day == '1' ? 'selected' : ''); ?>>Next Day</option>
					</select>
                    <!-- <div class="m-radio-inline"> -->
                        <!-- <label class="m-radio"><input type="radio" id="end_day" name="end_day_status" required value="0" <?=(!empty($shift_edit) && $shift_edit->end_day == '0' ? 'checked' : '');?> onchange="calculatehour();" >Current Day<span></span></label> -->
                        <!-- <label class="m-radio"><input type="radio" id="end_day" name="end_day_status" required value="1" <?=(!empty($shift_edit) && $shift_edit->end_day == '1' ? 'checked' : '');?> onchange="calculatehour();" >Next Day<span></span></label> -->
                    <!-- </div> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
					<label for="example-email-input" class="form-label">
						Total Hours <span class="required-star">*</span>
					</label>
					<input class="form-control m-input" id="total_hours" type="number" value="<?=(!empty($shift_edit) ? ceil($shift_edit->total_hours) : 1);?>" name="total_hours" min="1" max="24" required="" readonly>
                </div>
            </div>
        </div>
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="working_days" class="form-label text-left">Working Days <span class="required-star">*</span></label>
					<div class="d-flex flex-wrap" id="working_days_group" style="gap: 5px;">
						<?php
						$dayShort = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
						$dayFull = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
						$active_days = !empty($shift_edit) && !empty($shift_edit->working_days) ? explode(",", $shift_edit->working_days) : [];

						foreach ($dayFull as $i => $fullDay) {
							$isActive = in_array($fullDay, $active_days) ? 'active' : '';
							$isChecked = in_array($fullDay, $active_days) ? 'checked' : '';
							echo '<label class="btn btn-workingdays m-1 '.$isActive.'">
									<input type="checkbox" name="working_days[]" value="'.$fullDay.'" class="d-none" '.$isChecked.'> '.$dayShort[$i].'
								</label>';
						}
						?>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
            <div class="col-md-12">
				<div class="form-group">
					<label class="custom-checkbox-label">
						<input type="checkbox" value="1" id="checkAll" name="checkAll" <?=(!empty($shift_edit) && $shift_edit->all_days == '1' ? 'checked' : '');?>>
						<span class="custom-checkbox"></span>
						All Working Days
					</label>
				</div>

				<!-- <?php if(empty($shift_edit)) : ?>
				<div class="form-group">
					<label class="custom-checkbox-label">
						<input type="checkbox" value="1" id="auto_population" name="auto_population" checked>
						<span class="custom-checkbox"></span>
						Auto Population Shift Hour?
					</label>
				</div>
				<?php endif; ?> -->
			</div>
		</div>
		
        <!-- </div> -->
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions text-left">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success">
                        Submit
                    </button>
                    <a  href="<?=site_url('admin/digital-twin-new/shift');?>" type="reset" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">

  $('#start_time').timepicker({defaultTime: '00:00:00',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
  $('#end_time').timepicker({defaultTime: '00:00:00',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});

  $("#working_days").select2({placeholder:"Select Working Days"});

  $("#checkAll").click(function(){
      if($(this).prop('checked') == true ){
          $("#working_days > option").prop("selected", "selected");
          $("#working_days").trigger("change");
      }else{
        $("#working_days").val('').change();
      }
  });
//   if($("#checkAll").prop('checked') == true ){
//     $("#working_days > option").prop("selected", "selected");
//     $("#working_days").trigger("change");
//   }else{
//     // $("#working_days").val('').change();
//   }
</script>
<script type="text/javascript">
  $("#submit_shift").submit(function(e) {
      e.preventDefault();
      if(!$(this).valid()){
        return;
      }
      if($(this).valid()){
        $.ajax({
          type: 'post',
          url: $(this).attr('action'),
          data: $(this).serialize(),
          success: function (data) {
            var data_ar = JSON.parse(data);
            $(".error-message").html("");
            if(data_ar.status == 1){
              $('#sample_1').DataTable().ajax.reload(null, false);
              $('#shiftAddEditView').modal('hide');
              return;
            }
            $(".error-message").html(data_ar.message);
          }
        });
      }
  });

  	$("#start_day").select2({
    	placeholder: "Select Start Day",
		dropdownParent: $("#shiftAddEditView")
	});
	$("#end_day").select2({
		placeholder: "Select End Day",
		dropdownParent: $("#shiftAddEditView")
	});

	// Add onchange event using jQuery
	$("#start_day, #end_day").on("change", function () {
		calculatehour();
	});

	$(document).ready(function () {
		// Handle label click toggle
		$('#working_days_group label').click(function (e) {
			e.preventDefault(); // Prevent label default behavior

			const checkbox = $(this).find('input[type="checkbox"]');
			checkbox.prop('checked', !checkbox.prop('checked'));
			$(this).toggleClass('active', checkbox.prop('checked'));
		});

		// Handle checkAll toggle
		$('#checkAll').change(function () {
			const isChecked = $(this).is(':checked');
			$('#working_days_group label').each(function () {
				const checkbox = $(this).find('input[type="checkbox"]');
				checkbox.prop('checked', isChecked);
				$(this).toggleClass('active', isChecked);
			});
		});
	});
  
</script>
