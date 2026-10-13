<style type="text/css">
  .select2-dropdown {
    z-index: 1050 !important;
  }
</style>
<form class="m-form m-form--fit" method="post" action="<?= site_url(); ?>admin/digital-twin-new/machines/machine-add-store" id="machine_insert_form" novalidate>
  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
  <input type="hidden" id="machine_id_id" name="machine_id" value="<?= $machine_data->location_id ?? ''; ?>">
  <input type="hidden" name="resource_qrcode" value="<?= $machine_data->resource_qrcode ?? ''; ?>">
  <div class="m-portlet__body">
    <div class="row userCreate">
      <div class="error-message col-md-12" style="color:red;"></div>      
      <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">
                Name <span id="alert">*</span>
            </label>
            <input class="form-control m-input" type="text" value="<?= $machine_data->location_name ?? ''; ?>" name="machine_name" required="" placeholder="Name *">
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">Resource IP :</label>
            <input class="form-control m-input" type="text" value="<?= $machine_data->resource_address ?? ''; ?>" name="resource_address" placeholder="Optional">
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label class="form-label">Planning Required ?</label>
          <div class="m-radio-inline">
            <label class="m-radio">
              <input type="radio" name="planning_required_status" value="1" <?= !empty($machine_data) && $machine_data->planning_required_status == 0 ? '' : 'checked'; ?> >
              Yes
              <span></span>
            </label>
            <label class="m-radio">
              <input type="radio" name="planning_required_status" value="0" <?= !empty($machine_data) && $machine_data->planning_required_status == 0 ? 'checked' : ''; ?>>
              No
              <span></span>
            </label>
          </div>
        </div>
      </div>
      <?php if (!$machine_data): ?>
      <div class="col-md-6">
        <div class="form-group">
          <label class="form-label">Assign Modules</label> 
          <select class="modulelist user_module_select" name="machine_modules[]" style="width: 100%;" multiple>
              <option value="">Select Module</option>
              <?php $selected_modules = $machine_data->assigned_modules; ?>
              <?php foreach ($module_list as $module): ?>
                  <option value="<?= $module->module_id; ?>" <?= ($selected_modules && is_array($selected_modules) && in_array($module->module_id, $selected_modules)) ? 'selected' : ''; ?>>
                      <?= $module->module_name; ?>
                  </option>
              <?php endforeach; ?>
          </select>
        </div>
      </div>
      <?php endif; ?>
    </div>  
  </div>
  <div class="m-portlet__foot m-portlet__foot--fit">
    <div class="m-form__actions">
        <div class="row">
            <div class="col-12">
                <button type="Submit" class="btn btn-success">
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
    placeholder: "Select Modules"
  });
</script>

<script type="text/javascript">
  $("#machine_insert_form").submit(function(e) {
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