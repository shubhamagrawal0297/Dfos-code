<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
</style>
<form class="m-form m-form--fit" method="post" action="<?=site_url();?>admin/digital-twin-new/materials/material-add-store" id="material_insert_form" novalidate>
  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
  <input type="hidden" id="material_id_id" name="material_id" value="<?=$material_data->material_id ?? '';?>">
  <input type="hidden" name="material_qrcode" value="<?=$material_data->material_qrcode ?? '';?>">
  <div class="m-portlet__body">
    <div class="row col-md-12 userCreate">
      <label class="error-message" style="color:red;"></label>
      <div class="col-md-12">
          <div class="form-group m-form__group row">
              <label class="form-label">
                  Name <span id="alert">*</span>
              </label>
              <input class="form-control m-input" type="text" value="<?=$material_data->material_name ?? '';?>" name="material_name" required="" placeholder="Name *">
          </div>
      </div>

      <div class="col-md-12">
          <div class="form-group m-form__group row">
              <label class="form-label">
                  Sub Sku Code <span id="alert">*</span>
              </label>
              <input class="form-control m-input" type="text" value="<?=$material_data->material_code ?? '';?>" name="material_code" required="" placeholder="Code *">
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
  $("#material_insert_form").submit(function(e) {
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
              $('#materialAddEditView').modal('hide');
              return;
            }
            $(".error-message").html(data_ar.message);
          }
        });
      }
  });
</script>