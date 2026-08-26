<?php 
// error_reporting(1); ini_set('display_errors',1); 
?>
<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
</style>
<form class="m-form m-form--fit" method="post" action="<?=site_url();?>admin/user/insert" id="userInsert" novalidate>
  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
  <input type="hidden" id="user_id_id" name="user_id" value="<?=$user_data->user_id ?? '';?>">
  <input type="hidden" name="user_qrcode" value="<?=$user_data->user_qrcode ?? '';?>">
  <!-- #vipin@12Apr2023 -->
  <input type="hidden" name="user_type" value="<?=$user_data->user_type ?? '';?>">
  <input type="hidden" name="user_role" value="<?=$user_data->user_role ?? '';?>">
  <!-- end -->
  <div class="m-portlet__body">
    <div class="row col-md-12 userCreate">
      <div class="col-md-6">
          <div class="form-group m-form__group row">
              <label class="form-label">
                  First Name <span id="alert">*</span>
              </label>
              <!-- add onkeypress #vipin@10Apr2023 -->
              <input class="form-control m-input" type="text" value="<?=$user_data->firstname ?? '';?>" name="firstname" required="" placeholder="First Name *" onkeypress="return (event.charCode > 64 && 
        event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)" >
          </div>
      </div>
      <div class="col-md-6">
          <div class="form-group m-form__group row">
              <label class="form-label">Last Name</label>
              <input class="form-control m-input" type="text" value="<?=$user_data->lastname ?? '';?>" name="lastname" placeholder="Last Name *" onkeypress="return (event.charCode > 64 && 
        event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)">
          </div>
          <!-- End add onkeypress #vipin@10Apr2023 -->
      </div>
      <div class="col-md-6 mt-3">
          <div class="form-group m-form__group row">
              <label class="form-label">Email <span id="alert">*</span></label>
              <input class="form-control m-input" type="email" value="<?=$user_data->email ?? '';?>"  name="email" required="" placeholder="Email *">
          </div>
      </div>
      <div class="col-md-6 mt-3">
        <div class="form-group m-form__group row">
          <label class="form-label">Password <span id="alert">*</span></label>
          <input class="form-control m-input" type="text" value="<?=$user_data->password_de ?? '';?>"  name="password" placeholder="Password" required>
        </div>
      </div>
      <div class="col-md-7 mt-3">
        <div class="form-group m-form__group row">
          <label class="form-label" style="width:100%;">Employee ID <span id="alert">*</span></label>
          <div style="display:inline-flex;width: 100%;">
            <?php
              if(!$user_data):
            ?>
              <input type="text" class="form-control" name="emp_id_prefix" id="emp_id_prefix" value="<?=$emp_id_prefix;?>" style="width: auto;" readonly>
            <?php endif;?>
            <input class="form-control m-input" type="text" value="<?=$user_data->employee_id ?? '';?>"  name="employee_id"  placeholder="Employee Id" required>
          </div>
        </div>
      </div>
      <div class="col-md-5 mt-3">
        <div class="form-group m-form__group row">
            <label class="form-label">Mobile number</label>
            <!-- add maxlength and minlength #vipin@17Apr2023 -->
            <input class="form-control m-input" type="number" value="<?=$user_data->mobile_number ?? '';?>" maxlength ='10' minlength ='10' name="mobile_number" placeholder="Mobile number *">
        </div>
      </div>
      <div class="col-md-12  mt-3">
        <div class="form-group m-form__group row">
          <label>User modules</label>
          <select class="modulelist user_module_select" name="user_modules[]" style="width: 100%;" multiple>
            <option value="">Select Module</option>
            <?php foreach($module_list as $module):?>
              <?php $selected_modules = $user_data->user_modules ?? array();?>
              <option value="<?=$module->module_id;?>" <?=(is_array($selected_modules) && in_array($module->module_id,$selected_modules)) ? 'selected' : '';?>><?=$module->module_name;?></option>
            <?php endforeach;?>
          </select>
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

<script src="<?=site_url();?>assets/js/validator/validation.js?<?=time();?>" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script type="text/javascript">
  $(".user_module_select").select2({
    placeholder:"Select Modules"
  });
</script>

<script type="text/javascript">
  $("#userInsert").submit(function(e) {
      e.preventDefault();
      if(!$(this).valid()){
        return;
      }
      if($(this).valid()){
        $.ajax({
          type: 'post',
          url: $(this).attr('action'),
          data: $(this).serialize(),
          success: function () {
            $('#sample_1').DataTable().ajax.reload(null, false);
            $('#userAddEditView').modal('hide');
          }
        });
      }
  });
</script>