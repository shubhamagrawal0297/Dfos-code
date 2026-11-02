<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
</style>
<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/schedule/store" id="schedule_edit_form">

    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
    <input type="hidden" name="id" value="<?=$edit_data->fvf_schedule_id;?>">
    <input type="hidden" name="is_ajax_edit" value="1">

    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group row pb-0">
                   <label style="width:100%;text-align: left;" class="form-label"><strong>Id : </strong><?=$edit_data->fvf_schedule_id;?></label>
                    <label style="width:100%;text-align: left;" class="form-label"><strong>Frequency : </strong><?=$edit_data->fvf_schedule_frequency;?></label>
                    <?php if($edit_data->fvf_schedule_frequency == 'Custom'):?>
                    <label style="width:100%;text-align: left;" class="form-label"><strong>Frequency Days: </strong><?= htmlspecialchars((string)$edit_data->fvf_schedule_frequency_days, ENT_QUOTES, 'UTF-8'); ?></label>
                    <?php endif;?>
                    <label style="width:100%;text-align: left;" class="form-label"><strong>Start-date : </strong><?=$edit_data->fvf_schedule_startdate;?></label>
                    <label style="width:100%;text-align: left;" class="form-label"><strong>End-date : </strong><?=$edit_data->fvf_schedule_enddate;?></label>
                </div>
                <div class="form-group m-form__group row mb-3">
                    <label class="form-label">Users<span id="alert">*</span></label>
                    <select class="form-control m-select2" id="schedule_users" name="fvf_schedule_users[]" multiple="" required style="width:100%;">
                        <option value="">All</option>
                        <?php
                            foreach ($userlist as $key => $value) {
                                if($edit_data && $edit_data->fvf_schedule_users && in_array($value->user_id, explode(',', $edit_data->fvf_schedule_users))) {
                                    $selected = "selected";
                                }else{
                                    $selected = "";
                                }
                        ?>
                            <option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
                        <?php
                            }
                        ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions p-0">
            <div class="col-12 ml-3">
                <button type="Submit" class="btn btn-success">
                    Submit
                </button>
                <a data-dismiss="modal" class="btn btn-secondary"> Cancel</a>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $('#scheduleTypeId').select2({
        placeholder:"Select Type"
    });
    $("#schedule_users").select2({
        //placeholder:"Select User",
    });
    $("#scheduleFrequency").select2({
        placeholder:"Select Frequency",
    });
    $("#area_id").select2({
        placeholder:"Select Area",
    });
    $("#resource_id").select2({
        placeholder:"Select Resource",
    });
    $("#subresource_id").select2({
        placeholder:"Select Resource",
    });
    $("#schedule_start_date_id").datepicker({
        todayHighlight: true,
        startDate: "now()",
        orientation: "bottom auto",
    }).on('changeDate', function(ev){
        var startDate = new Date();
        var year = startDate.getFullYear();
        var month = startDate.getMonth();
        var day = startDate.getDate();
        $('#schedule_end_date_id').datepicker('setDate', new Date(year + 2, month, day));
    });
    $("#schedule_end_date_id").datepicker({
        todayHighlight: true,
        startDate: "now()",
        orientation: "bottom auto",
    });
</script>

<script type="text/javascript">
    $('#scheduleFrequency').on('change', function(){
        var frequency = $(this).val();
        $('#scheduleFrequencyDays').hide();
        $('#scheduleFrequencyDaily').hide();
        $('#fvf_schedule_frequency_days_id').val('');
        if(frequency == 'Custom'){
            $('#scheduleFrequencyDays').show();
        }
        if(frequency == 'Daily'){
            $('#scheduleFrequencyDaily').show();
        }
    });
</script>

<script type="text/javascript">

    var area_id_edit = '<?=$edit_data ? $edit_data->area_id : "";?>';
    var resource_id_edit = '<?=$edit_data ? $edit_data->resource_id : "";?>';
    var subresource_id_edit = '<?=$edit_data ? $edit_data->subresource_id : "";?>';

    if(area_id_edit){
        resourcelistInfra(area_id_edit);
    }
    $("#area_id").on("change",function(e){
        var area_id = $(this).val();
        if(area_id){
            $("#resource_id").empty();
            resourcelistInfra(area_id);
        }
    });

    if(resource_id_edit){
        subResourcelistInfra(resource_id_edit);
    }
    function resourcelistInfra(area_id){
        var form_id = '<?=$fvf_main_form_id;?>';
        $.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/FormViaFormScheduleController/resourceListArea",
            data : {area_id:area_id,form_id:form_id},
            dataType: "json",
            success: function (data){
                var resource_dp = $("#resource_id");
                resource_dp.empty();
                resource_dp.append("<option value=''></option>");
                $.each(data, function(key, value) {

                    if(resource_id_edit && resource_id_edit == value.resource_id){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }

                    resource_dp.append("<option value=\"" + value.resource_id + "\" "+selected+">" + value.resource_name + "</option>");
                });
            }
        });
    }
    $("#resource_id").on("change",function(e){
        var resource_id = $(this).val();
        if(resource_id){
            $("#subresource_id").empty();
            subResourcelistInfra(resource_id);
        }
    });
    function subResourcelistInfra(resource_id){
        var form_id = '<?=$fvf_main_form_id;?>';
        $.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/FormViaFormScheduleController/subresourceListResource",
            data : {resource_id:resource_id,form_id:form_id},
            dataType: "json",
            success: function (data){
                var subresource_dp = $("#subresource_id");
                subresource_dp.empty();
                subresource_dp.append("<option value=''></option>");
                $.each(data, function(key, value) {
                    if(subresource_id_edit && subresource_id_edit == value.subresource_id){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    subresource_dp.append("<option value=\"" + value.subresource_id + "\" "+selected+">" + value.subresource_name + "</option>");
                });
            }
        });
    }
</script>

<script type="text/javascript">
    $('#schedule_users').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#schedule_users > option").prop("selected","selected");
            $("#schedule_users").trigger("change");
        }
    });
</script>

<script type="text/javascript">
  $("#schedule_edit_form").submit(function(e) {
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
              $('#schedule-editmodel').modal('hide');
              return;
            }
            $(".error-message").html(data_ar.message);
          }
        });
      }
  });
</script>