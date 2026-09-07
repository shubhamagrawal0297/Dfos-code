<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
</style>
<form class="m-form m-form--fit" method="post" action="<?=site_url();?>admin/digital-twin-new/bot-add-store" id="bot_insert_form" novalidate>
  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
  <input type="hidden" id="bot_id_id" name="bot_id" value="<?=$bot_data->bot_id ?? '';?>">
  <div class="m-portlet__body">
    <label class="error-message" style="color:red;display:none;"></label>
     <div class="row">
        <div class="col-md-12">
          <div class="form-group">
              <label class="form-label">
                Bot Name <span id="alert">*</span>
              </label>
              <input class="form-control m-input" type="text" value="<?=$bot_data->bot_name ?? '';?>" name="bot_name" required="" placeholder="Name *">
          </div>
        </div>
     </div>
     <div class="row">
        <div class="col-md-12">
          <div class="form-group">
              <label class="form-label">
                Bot URL <span id="alert">*</span>
              </label>
              <!-- Change text to url #vipin@15may2023-->
              <input class="form-control m-input" type="url" value="<?=$bot_data->bot_url ?? '';?>" name="bot_url" required="" placeholder="URL *">
          </div>
        </div>
     </div>
  </div>
  <div class="m-portlet__foot m-portlet__foot--fit">
      <div class="m-form__actions">
        <div class="row">
          <div class="col-md-12">
            <button type="Submit" class="btn btn-success"> Submit </button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
  </div>
</form>

<script type="text/javascript">
  $("#bot_insert_form").submit(function(e) {
      e.preventDefault();
      if(!$(this).valid()){
        return;
      }
      if($(this).valid()){
        $(".error-message").hide();
        $.ajax({
          type: 'post',
          url: $(this).attr('action'),
          data: $(this).serialize(),
          success: function (data) {
            var data_ar = JSON.parse(data);
            
            if(data_ar.status == 1){
              $('#sample_1').DataTable().ajax.reload(null, false);
              $('#botAddEditView').modal('hide');
              return;
            }
            $(".error-message").show();
            $(".error-message").html(data_ar.message);
          }
        });
      }
  });
</script>