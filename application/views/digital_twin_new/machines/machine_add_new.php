<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
</style>
<form class="m-form m-form--fit" method="post" action="<?=site_url();?>admin/digital-twin-new/machines/machine-add-store" id="machine_insert_form" novalidate>
  <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
  <input type="hidden" id="machine_id_id" name="machine_id" value="<?=$machine_data->location_id ?? '';?>">
  <input type="hidden" name="resource_qrcode" value="<?=$machine_data->resource_qrcode ?? '';?>">
  <div class="m-portlet__body">
    <div class="row col-md-12 userCreate">
      <label class="error-message" style="color:red;"></label>
      

        <div class="col-md-6">
             <div class="form-group m-form__group row">
                <label class="form-label">
                    Name <span id="alert">*</span>
                </label>
                <input class="form-control m-input" type="text" value="<?=$machine_data->location_name ?? '';?>" name="machine_name" required="" placeholder="Name *">
            
             </div>
        </div>

        <div class="col-md-6">
            <div class="form-group m-form__group row">
              <label class="form-label">
                   Resource IP :
              </label>
              <input class="form-control m-input" type="text" value="<?=$machine_data->resource_address ?? '';?>"  name="resource_address" placeholder="Optional">
            </div>
        
        </div>
      
      <?php if(!$machine_data):?>
      <div class="col-md-12  mt-3">
        <div class="form-group m-form__group row">
          <label>Assign Modules</label>
          <select class="modulelist user_module_select" name="machine_modules[]" style="width: 100%;" multiple>
            <option value="">Select Module</option>
            <?php $selected_modules = $machine_data->assigned_modules;?>
            <?php foreach($module_list as $module):?>
              <option value="<?=$module->module_id;?>" <?=($selected_modules && is_array($selected_modules) && in_array($module->module_id,$selected_modules)) ? 'selected' : '';?>><?=$module->module_name;?></option>
            <?php endforeach;?>
          </select>
        </div>
      </div>
      <?php endif;?>
        
        <div class="col-md-6 mt-4">
            <div class="form-check-inline">
                <label class="form-check-label">
                    Planning Required ?
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label">
                    <input type="radio" class="form-check-input" <?=!empty($machine_data) && $machine_data->planning_required_status == 0 ? '' : 'checked';?> value="1"  name="planning_required_status">Yes
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label">
                    <input type="radio" class="form-check-input" <?=!empty($machine_data) && $machine_data->planning_required_status == 0 ? 'checked' : '';?> value="0" name="planning_required_status">No
                </label>
            </div>
      </div>
    </div>
  </div>
  <div class="m-portlet__foot m-portlet__foot--fit">
    <div class="m-form__actions">
      <div class="row">
        <div class="col-12" style="text-align:left;">
          <button type="Submit" class="btn btn-success" style="padding: 8px 35px;font-size: 16px;">
            Submit
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</form>

<script type="text/javascript">
  $(".user_module_select").select2({
    placeholder:"Select Modules"
  });
</script>

<script type="text/javascript">
  $("#machine_insert_form").submit(function(e) {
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
              $('#machineAddEditView').modal('hide');
              return;
            }
            $(".error-message").html(data_ar.message);
          }
        });
      }
  });
</script>