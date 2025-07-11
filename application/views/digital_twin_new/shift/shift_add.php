<style type="text/css">
  .select2-dropdown {
    z-index: 1050 !important;
  }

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
</style>

<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/digital-twin-new/shift-add-store" id="submit_shift">

  <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

  <?php if (isset($shift_edit->shift_id)) { ?>
    <input type="hidden" name="shift_id" value="<?= $shift_edit->shift_id; ?>">
  <?php } ?>
  <input type="hidden" name="module_id" value="<?= $module_id; ?>">
  <div class="m-portlet__body">
    <div class="row col-md-12">
      <div class="form-group m-form__group col-md-12" style=" text-align: left;">
        <label for="example-email-input" class="form-label">
          Shift Name <span class="required-star">*</span>
        </label>
        <input class="form-control m-input" type="text" value="<?= (!empty($shift_edit) ? $shift_edit->shift_name : ''); ?>" name="shift_name" required="" placeholder="Shift Name*">
      </div>
      <div class="form-group m-form__group col-md-6" style="padding-top: 0; text-align: left;">
        <label for="example-email-input" class="form-label">
          Start Time <span class="required-star">*</span>
        </label>
        <input class="form-control m-input" onchange="calculatehour();" id="start_time" type="text" required value="<?= (!empty($shift_edit) ? $shift_edit->start_time : ''); ?>" name="start_time" required="" placeholder="00:00:00">
      </div>
      <div class="form-group m-form__group col-md-6" style="padding-top: 0; text-align: left;">
        <label for="example-email-input" class="form-label">
          End Time <span class="required-star">*</span>
        </label>
        <input class="form-control m-input" id="end_time" type="text" required value="<?= (!empty($shift_edit) ? $shift_edit->end_time : ''); ?>" onchange="calculatehour();" name="end_time" placeholder="00:00:00">
        <!-- readonly -->
      </div>
      <div class="m-form__group form-group col-md-6">
        <label for="start_day_status">Start Day <span class="required-star">*</span></label>
        <select class="form-control" name="start_day_status" id="start_day_status" required onchange="calculatehour();">
          <option value="0" <?= (!empty($shift_edit) && $shift_edit->start_day == '0' ? 'selected' : ''); ?>>Current Day</option>
          <option value="1" <?= (!empty($shift_edit) && $shift_edit->start_day == '1' ? 'selected' : ''); ?>>Next Day</option>
        </select>
      </div>


      <div class="m-form__group form-group col-md-6">
        <label for="end_day_status">End Day <span class="required-star">*</span></label>
        <select class="form-control" name="end_day_status" id="end_day_status" required onchange="calculatehour();">
          <option value="0" <?= (!empty($shift_edit) && $shift_edit->end_day == '0' ? 'selected' : ''); ?>>Current Day</option>
          <option value="1" <?= (!empty($shift_edit) && $shift_edit->end_day == '1' ? 'selected' : ''); ?>>Next Day</option>
        </select>
      </div>

      <div class="form-group m-form__group col-md-12" style="padding-top: 0; text-align: left;">
        <label for="example-email-input" class="form-label">
          Total Hours <span class="required-star">*</span>
        </label>
        <input class="form-control m-input" id="total_hours" type="number" value="<?= (!empty($shift_edit) ? $shift_edit->total_hours : 1); ?>" name="total_hours" min="1" max="24" required="">
      </div>

      <!--    <div class="form-group m-form__group col-md-2 mt-4">
             
            </div>  -->
      <div class="form-group m-form__group col-md-12  pt-0">
        <label for="working_days" class="form-label ">Days <span class="required-star">*</span></label>

        <div class="d-flex flex-wrap" id="working_days_group" style="gap: 11px;">
          <?php
          $dayShort = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];
          $dayFull = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
          $active_days = !empty($shift_edit) && !empty($shift_edit->working_days) ? explode(",", $shift_edit->working_days) : [];

          foreach ($dayFull as $i => $fullDay) {
            $isActive = in_array($fullDay, $active_days) ? 'active' : '';
            $isChecked = in_array($fullDay, $active_days) ? 'checked' : '';
            echo '<label class="btn btn-workingdays ' . $isActive . ' mr-2 mb-2">
            <input type="checkbox" name="working_days[]" value="' . $fullDay . '" class="d-none" ' . $isChecked . '> 
            <span>' . $dayShort[$i] . '</span>
        </label>';
          }
          ?>
        </div>

        <div class="m-checkbox-inline mt-2">
          <label class="m-checkbox m-checkbox--brand">
            <input type="checkbox" value="1" id="checkAll" name="checkAll" <?= (!empty($shift_edit) && $shift_edit->all_days == '1' ? 'checked' : ''); ?>>
            All working Days
            <span></span>
          </label>
        </div>
        <?php if (empty($shift_edit)) : ?>


          <div class="m-checkbox-inline mt-2">
            <label class="m-checkbox m-checkbox--brand">
              <input type="checkbox" value="1" id="auto_population" name="auto_population" <?= (!empty($shift_edit) && $shift_edit->auto_population == '1' ? 'checked' : ''); ?>>
              Auto Population Shift Hour ?
              <span></span>
            </label>

          </div>

        <?php endif; ?>
      </div>

    </div>
  </div>
  <div class="m-portlet__foot m-portlet__foot--fit">
    <div class="m-form__actions text-left">
      <div class="row">
        <div class="col-12">
          <button type="Submit" class="btn btn-success">
            Submit
          </button>
          <a href="<?= site_url('admin/module/shift'); ?>/<?= $module_id; ?>" type="reset" class="btn btn-secondary">
            Cancel
          </a>
        </div>
      </div>
    </div>
  </div>
</form>

<script type="text/javascript">
  $('#start_time').timepicker({
    defaultTime: '00:00:00',
    minuteStep: 1,
    secondStep: 1,
    showSeconds: true,
    showMeridian: false
  });
  $('#end_time').timepicker({
    defaultTime: '00:00:00',
    minuteStep: 1,
    secondStep: 1,
    showSeconds: true,
    showMeridian: false
  });

  $("#working_days").select2({
    placeholder: "Select Working Days"
  });


  $("#checkAll").click(function() {
    if ($(this).prop('checked') == true) {
      $("#working_days > option").prop("selected", "selected");
      $("#working_days").trigger("change");
    } else {
      $("#working_days").val('').change();
    }
  });
  // @maulik-07062024 - commented this code due to selected days not visible properlyin days dropdown
  // if($("#checkAll").prop('checked') == true ){
  //   $("#working_days > option").prop("selected", "selected");
  //   $("#working_days").trigger("change");
  // }else{
  //   // $("#working_days").val('').change();
  // }
</script>
<script type="text/javascript">
  $("#submit_shift").submit(function(e) {
    e.preventDefault();
    if (!$(this).valid()) {
      return;
    }
    if ($(this).valid()) {
      $.ajax({
        type: 'post',
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function(data) {
          var data_ar = JSON.parse(data);
          $(".error-message").html("");
          if (data_ar.status == 1) {
            // $('#sample_1').DataTable().ajax.reload(null, false);
            $('#ajax_data_modal').modal('hide');
            location.reload();
            // return;
          }
          $(".error-message").html(data_ar.message);
        }
      });
    }
  });

  $(document).ready(function() {
    // Handle label click toggle
    $('#working_days_group label').click(function(e) {
      e.preventDefault(); // Prevent label default behavior

      const checkbox = $(this).find('input[type="checkbox"]');
      checkbox.prop('checked', !checkbox.prop('checked'));
      $(this).toggleClass('active', checkbox.prop('checked'));
    });

    // Handle checkAll toggle
    $('#checkAll').change(function() {
      const isChecked = $(this).is(':checked');
      $('#working_days_group label').each(function() {
        const checkbox = $(this).find('input[type="checkbox"]');
        checkbox.prop('checked', isChecked);
        $(this).toggleClass('active', isChecked);
      });
    });
  });
</script>