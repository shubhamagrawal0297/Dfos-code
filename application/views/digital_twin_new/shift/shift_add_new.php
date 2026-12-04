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
		/* color: #333;
		background-color: #FFFFFF;
		border-color: #BBC5CB;
		width: 66px;
		height: 28px;
		border-radius: 28px;
		border-width: 0.5px;
		padding: 6px; */
		color: #6E7079;
		background-color: #FFFFFF;
		border-color: #BBC5CB;
		height: 28px;
		border-radius: 28px;
		border-width: 0.5px;
		padding: 2.5px 18.5px;
		line-height: 22px;
		text-align: center;
		font-size: 12px !important;

	}
	.btn-workingdays.active {
		background-color: #5570F1 !important;
		color: #FFF;
		/* border-color: #BBC5CB; */
	}
	.btn-workingdays:hover {
		background-color: #5670f1 !important;
		color: white;
		border-color: #5670f1;
	}
	#shiftAddEditView .modal-content{
        width: 75% !important;
        left: 100px !important;
    }

	#submit_shift .m-checkbox > span {
		border: 1px solid #CFD3D4;
		border-radius: 8px;
		height: 24px;
		width: 24px;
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
	#submit_shift label.m-checkbox {
		margin-top: 2px;
		margin-bottom: 3px !important;
		line-height: 24px;
		padding-left: 35px;
	}
	.form-control[readonly] {
        border-color: #E1E2E9 !important;
        background-color: #F8FAFC !important;
    }
	#submit_shift label.error {
		display: block;
	}
	.note-text{
		display: block;
		font-size: 12px;
    	color: #6E7079;
	}
</style>

<!-- [Shiv shankar - 27 Nov 2026 - skip the browser tooltip and keep jQuery validation] -->
<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/digital-twin-new/shift-add-store" id="submit_shift" novalidate data-existing-shifts="<?= htmlspecialchars(isset($existing_shifts_json) ? $existing_shifts_json : '[]', ENT_QUOTES, 'UTF-8'); ?>">

    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

    <?php if(isset($shift_edit->shift_id)) { ?>
        <input type="hidden" name="shift_id" value="<?=$shift_edit->shift_id;?>">
    <?php } ?>

    <div class="m-portlet__body">
        <label class="error-message"></label>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="example-email-input" class="form-label">
                        Shift Name <span class="required-star">*</span>
                    </label>
                    <input class="form-control m-input" type="text" value="<?= htmlspecialchars((string) (!empty($shift_edit) ? $shift_edit->shift_name : ''), ENT_QUOTES, 'UTF-8'); ?>" name="shift_name" required="" placeholder="Shift Name*">
                    <!-- [Shiv shankar - 27 Nov 2026 - duplicate shift name error under the field] -->
                    <label id="shift_name_error"></label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="example-email-input" class="form-label">
                        Start Time <span class="required-star">*</span>
                    </label>
                    <div class="position-relative"><input class="form-control m-input" onchange="calculatehour();" id="start_time" type="text" required value="<?=(!empty($shift_edit) ? $shift_edit->start_time : '');?>" name="start_time" required="" placeholder="Enter Time"><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="example-email-input" class="form-label">
                            End Time <span class="required-star">*</span>
                        </label>
                        <div class="position-relative"><input class="form-control m-input" id="end_time" type="text" required value="<?=(!empty($shift_edit) ? $shift_edit->end_time : '');?>" onchange="calculatehour();" name="end_time"  placeholder="Enter Time"><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                        <!-- readonly -->
                    </div>
                </div>
        </div>
        <!-- [Shiv shankar - 27 Nov 2026 - shift time error under start and end time] -->
        <div class="row">
            <div class="col-md-12">
                <label id="shift_time_error"></label>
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
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
					<label for="example-email-input" class="form-label">
						Total Hours <span class="required-star">*</span>
					</label>
					<input class="form-control m-input" id="total_hours" type="number" value="<?=(!empty($shift_edit) ? round($shift_edit->total_hours, 2) : 1);?>" name="total_hours" min="0.25" max="24" step="0.01"  required="" readonly >
					<span class="note-text">Automatically calculated based on start and end times</span>
                </div>
            </div>
        </div>
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="working_days" class="form-label text-left">Working Days <span class="required-star">*</span></label>
					<div class="d-flex flex-wrap" id="working_days_group" style="gap: 11px;">
						<?php
						$dayShort = ['MON','TUE','WED','THU','FRI','SAT','SUN'];
						$dayFull = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
						$active_days = !empty($shift_edit) && !empty($shift_edit->working_days) ? explode(",", $shift_edit->working_days) : [];

						foreach ($dayFull as $i => $fullDay) {
							$isActive = in_array($fullDay, $active_days) ? 'active' : '';
							$isChecked = in_array($fullDay, $active_days) ? 'checked' : '';
							echo '<label class="btn btn-workingdays '.$isActive.'">
									<input type="checkbox" name="working_days[]" value="'.$fullDay.'" class="d-none" '.$isChecked.'> <span>'.$dayShort[$i].'</span>
								</label>';
						}
						?>
					</div>
					<!-- [Shiv shankar - 27 Nov 2026 - working day error under the day buttons] -->
					<label id="shift_days_error"></label>
				</div>
			</div>
		</div>
		<div class="row">
            <div class="col-md-12">
				<div class="form-group">
					<div class="m-checkbox-list">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" value="1" id="checkAll" name="checkAll" <?=(!empty($shift_edit) && $shift_edit->all_days == '1' ? 'checked' : '');?>>All Working Days
							<span></span>
						</label>
					</div>
				</div>

				<?php if(empty($shift_edit)) : ?>
				<div class="form-group">
					<div class="m-checkbox-list">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" value="1" id="auto_population" name="auto_population" checked>Auto Population Shift Hour?
							<span></span>
						</label>
					</div>
				</div>
				<?php endif; ?>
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
  // [Shiv shankar - 27 Nov 2026 - place each shift error under the field that failed]
  function setShiftErrorLabel(node, message) {
    if (!node) {
      return;
    }
    node.textContent = message;
    node.className = message === '' ? '' : 'error-message';
  }

  function showShiftFieldError(message) {
    var nameText = '';
    var daysText = '';
    var timeText = '';
    var topText = '';
    var topError = document.querySelector('#submit_shift .m-portlet__body > .error-message');
    if (message === 'This shift name already exists.') {
      nameText = message;
    } else if (message === 'Select at least one working day.') {
      daysText = message;
    } else if (message === 'Enter a valid start and end time.' || message === 'This shift overlaps an existing shift. No time is left in this window.') {
      timeText = message;
    } else if (message) {
      topText = message;
    }
    setShiftErrorLabel(document.getElementById('shift_name_error'), nameText);
    setShiftErrorLabel(document.getElementById('shift_days_error'), daysText);
    setShiftErrorLabel(document.getElementById('shift_time_error'), timeText);
    if (topError) {
      topError.textContent = topText;
    }
  }

  $("#submit_shift").submit(function(e) {
      e.preventDefault();
      if(!$(this).valid()){
        showShiftFieldError('');
        return;
      }
      var shiftError = window.dtShiftSubmitError ? window.dtShiftSubmitError($(this)) : '';
      if (shiftError) {
        showShiftFieldError(shiftError);
        return;
      }
      if($(this).valid()){
        $.ajax({
          type: 'post',
          url: $(this).attr('action'),
          data: $(this).serialize(),
          success: function (data) {
            var data_ar = JSON.parse(data);
            showShiftFieldError('');
            if(data_ar.status == 1){
              $('#sample_1').DataTable().ajax.reload(null, false);
              $('#shiftAddEditView').modal('hide');
              return;
            }
            showShiftFieldError(data_ar.message || '');
          }
        });
      }
  });

  	$("#start_day").select2({
    	placeholder: "Select Start Day",
		//dropdownParent: $("#shiftAddEditView")
	});
	$("#end_day").select2({
		placeholder: "Select End Day",
		//dropdownParent: $("#shiftAddEditView")
	});

	// [Shiv shankar - 27 Nov 2026 - Start Day and End Day errors sit under the dropdown]
	$("#submit_shift").validate({
		errorPlacement: function (error, element) {
			var select2 = element.next(".select2-container");
			if (select2.length) {
				error.insertAfter(select2);
				return;
			}
			error.insertAfter(element);
		}
	});

	// Add onchange event using jQuery
	$("#start_day, #end_day").on("change", function () {
		calculatehour();
		setShiftErrorLabel(document.getElementById('shift_time_error'), '');
	});
	$("#start_time, #end_time").on("change", function () {
		setShiftErrorLabel(document.getElementById('shift_time_error'), '');
	});
	$('input[name="shift_name"]').on('input', function () {
		setShiftErrorLabel(document.getElementById('shift_name_error'), '');
	});

	$(document).ready(function () {
		// Handle label click toggle
		$('#working_days_group label').click(function (e) {
			e.preventDefault(); // Prevent label default behavior

			const checkbox = $(this).find('input[type="checkbox"]');
			checkbox.prop('checked', !checkbox.prop('checked'));
			$(this).toggleClass('active', checkbox.prop('checked'));
			setShiftErrorLabel(document.getElementById('shift_days_error'), '');
		});

		// Handle checkAll toggle
		$('#checkAll').change(function () {
			const isChecked = $(this).is(':checked');
			$('#working_days_group label').each(function () {
				const checkbox = $(this).find('input[type="checkbox"]');
				checkbox.prop('checked', isChecked);
				$(this).toggleClass('active', isChecked);
			});
			setShiftErrorLabel(document.getElementById('shift_days_error'), '');
		});
	});
  
</script>
