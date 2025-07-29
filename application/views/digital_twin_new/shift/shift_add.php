<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
</style>

<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/digital-twin-new/shift-add-store" id="submit_shift">

    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />

    <?php if(isset($shift_edit->shift_id)) { ?>
        <input type="hidden" name="shift_id" value="<?=$shift_edit->shift_id;?>">
    <?php } ?>
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <div class="m-portlet__body">
        <div class="row col-md-12">
            <div class="form-group m-form__group col-md-12" style=" text-align: left;">
                <label for="example-email-input" class="form-label">
                    Shift Name <span class="required-star">*</span>
                </label>
                <input class="form-control m-input" type="text" value="<?=(!empty($shift_edit) ? $shift_edit->shift_name : '');?>" name="shift_name" required="" placeholder="Shift Name*">
            </div>
            <div class="form-group m-form__group col-md-6" style="padding-top: 0; text-align: left;">
              <label for="example-email-input" class="form-label">
                    Start Time <span class="required-star">*</span>
                </label>
                <input class="form-control m-input" onchange="calculatehour();" id="start_time" type="text" required value="<?=(!empty($shift_edit) ? $shift_edit->start_time : '');?>" name="start_time" required="" placeholder="00:00:00"  >
            </div>
            <div class="m-form__group form-group col-md-6">
                <label for="">Start Day <span class="required-star">*</span></label>
                <div class="m-radio-inline">
                    <label class="m-radio"><input type="radio" id="start_day" required name="start_day_status" value="0" <?=(!empty($shift_edit) && $shift_edit->start_day == '0' ? 'checked' : '');?> onchange="calculatehour();" >Current Day<span></span></label>
                    <label class="m-radio"><input type="radio" id="start_day" required name="start_day_status" <?=(!empty($shift_edit) && $shift_edit->start_day == '1' ? 'checked' : '');?> value="1" onchange="calculatehour();">Next Day<span></span></label>
                </div>
            </div>
            <hr / style="width: 100%;">
            <div class="form-group m-form__group col-md-6" style="padding-top: 0; text-align: left;">
              <label for="example-email-input" class="form-label">
                    End Time <span class="required-star">*</span>
                </label>
                <input class="form-control m-input" id="end_time" type="text" required value="<?=(!empty($shift_edit) ? $shift_edit->end_time : '');?>" onchange="calculatehour();" name="end_time"  placeholder="00:00:00"  >
                <!-- readonly -->
            </div>
            <div class="m-form__group form-group col-md-6">
                <label for="">End Day <span class="required-star">*</span></label>
                <div class="m-radio-inline">
                    <label class="m-radio"><input type="radio" id="end_day" name="end_day_status" required value="0" <?=(!empty($shift_edit) && $shift_edit->end_day == '0' ? 'checked' : '');?> onchange="calculatehour();" >Current Day<span></span></label>
                    <label class="m-radio"><input type="radio" id="end_day" name="end_day_status" required value="1" <?=(!empty($shift_edit) && $shift_edit->end_day == '1' ? 'checked' : '');?> onchange="calculatehour();" >Next Day<span></span></label>
                </div>
            </div>
            <hr / style="width: 100%;">
            <div class="form-group m-form__group col-md-4" style="padding-top: 0; text-align: left;">
              <label for="example-email-input" class="form-label">
                    Total Hours <span class="required-star">*</span>
                </label>
                <input class="form-control m-input" id="total_hours" type="number" value="<?=(!empty($shift_edit) ? round($shift_edit->total_hours, 2) : 1);?>" name="total_hours" min="0.25" max="24" step="0.01"  required="" readonly >
            </div>

         <!--    <div class="form-group m-form__group col-md-2 mt-4">
             
            </div>  -->
            <div class="form-group m-form__group col-md-4 text-left pt-0">
              <label for="working_days" class="form-label text-left">Days <span class="required-star">*</span></label>
              <select class="form-control m-input m-select2" name="working_days[]" required id="working_days" style="width:100%;" multiple>
                <!-- <option value="">Select Working Days</option> -->
                <?php $timestamp = strtotime('next Sunday');
                  $active_days = !empty($shift_edit) && !empty($shift_edit->working_days) ? explode(",",$shift_edit->working_days) : array();

                  for ($i = 0; $i < 7; $i++) {
                      $timestamp = strtotime('+1 day', $timestamp);
                      $daysName = strftime('%A', $timestamp); ?>
                      <option value="<?=$daysName;?>" <?=!empty($active_days) && in_array($daysName,$active_days) ? "selected" : "";?> ><?=$daysName;?></option>
                  <?php } ?>
              </select>
               <label><input type="checkbox" value="1" id="checkAll" <?=(!empty($shift_edit) && $shift_edit->all_days == '1' ? 'checked' : '');?> name="checkAll"> All working Days</label>
            </div>
            <?php if(empty($shift_edit)) : ?>
            <div class="form-group m-form__group col-md-4 pl-0 pr-0" style="padding-top: 0; text-align: left;">
              <label for="example-email-input" class="form-label"><br>&nbsp;</label>
                <label><input type="checkbox" value="1" id="auto_population" checked name="auto_population"> Auto Population Shift Hour ?</label>
            </div>
          <?php endif; ?>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions text-left">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success">
                        Submit
                    </button>
                    <a  href="<?=site_url('admin/module/shift');?>/<?=$module_id;?>" type="reset" class="btn btn-secondary">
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
</script>
