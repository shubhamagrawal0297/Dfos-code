<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
</style>
<form class="m-form m-form--fit" method="post" action="<?=site_url();?>admin/digital-twin-new/sap-add-store" id="sap_insert_form" novalidate>
  <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
  <input type="hidden" id="sap_id_id" name="sap_id" value="<?=$sap_data->sap_id ?? '';?>">
  <div class="m-portlet__body">
    <div class="row col-md-12 userCreate">
      <label class="error-message" style="color:red;"></label>
      <div class="col-md-12">
          <div class="form-group m-form__group row">
              <label class="form-label">
                Api Name <span id="alert">*</span>
              </label>
              <input class="form-control m-input" type="text" value="<?=$sap_data->sap_name ?? '';?>" name="sap_name" required="" placeholder="Name *">
          </div>
          <div class="form-group m-form__group row">
              <label class="form-label">
                Api URL <span id="alert">*</span>
              </label>
              <!-- Change text to url #vipin@25Apr2023 -->
              <input class="form-control m-input" type="url" value="<?=$sap_data->sap_url ?? '';?>" name="sap_url" required="" placeholder="URL *">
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
  $("#sap_insert_form").submit(function(e) {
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
              $('#sapAddEditView').modal('hide');
              return;
            }
            $(".error-message").html(data_ar.message);
          }
        });
      }
  });
</script>