<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
  .select2-container{
    text-align: left;
  }
  .select2-search__field{
    width: 100% !important;
  }
</style>
<form method="post" action="<?=site_url();?>admin/digitaltwin/area_approver/store" enctype="multipart/form-data" id="submit_map">
  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
  <input type="hidden" name="area_id" value="<?=$area_id;?>">
  <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group" style="width: 100%;">
            <label>Approver 1</label><br>
            <select class="form-control user_list m-select2" name="approver_1" style="width: 100%;" required>
              <option value="">No Approver</option>
              <?php foreach ($user_areas as $key => $value_d) { ?>
                <option value="<?=$value_d->user_id;?>" <?=$value_d->user_id == $approver_1 ? 'selected' : '';?>><?=$value_d->name;?></option>
              <?php
                }
              ?>
            </select>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group" style="width: 100%;">
            <label>Approver 2</label><br>
            <select class="form-control user_list m-select2" name="approver_2" style="width: 100%;">
              <option value="">No Approver</option>
              <?php foreach ($user_areas as $key => $value_d) { ?>
                <option value="<?=$value_d->user_id;?>" <?=$value_d->user_id == $approver_2 ? 'selected' : '';?>><?=$value_d->name;?></option>
              <?php
                }
              ?>
            </select>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group" style="width: 100%;">
            <label>Approver 3</label><br>
            <select class="form-control user_list m-select2" name="approver_3" style="width: 100%;">
              <option value="">No Approver</option>
              <?php foreach ($user_areas as $key => $value_d) { ?>
                <option value="<?=$value_d->user_id;?>" <?=$value_d->user_id == $approver_3 ? 'selected' : '';?>><?=$value_d->name;?></option>
              <?php
                }
              ?>
            </select>
          </div>
        </div>
      </div>
  </div>
  <div class="modal-footer">
    <button type="Submit" class="btn btn-success">Submit</button>
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
  </div>
</form>

<script type="text/javascript">
  $(".user_list").select2();
</script>

<script type="text/javascript">
  $("#submit_map").submit(function(e) {
      e.preventDefault();
      $.ajax({
      type: 'post',
      url: $(this).attr('action'),
      data: $(this).serialize(),
      success: function () {
        $('#sample_1').DataTable().ajax.reload(null, false);
        $('#map_area_approver').modal('hide');
      }
    });
  });
</script>