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

<form action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/shiftDashboardSettingAdd');?>" method="post" id="submit_map" >
   <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
   <input type="hidden" name="id" value="<?=(!empty($shift_data) ? $shift_data->id : '');?>">
  <input type="hidden" name="resource_id" value="<?=$machine_data->location_id;?>">
  <div class="form-group">
    <label>Key Tag</label>
    <select class="form-control m-input"  name="boolean_tag" style="border-radius: 0;" required >
      <option value="">Select Key Tag</option>
      <?php 
      $booleanTagList = $this->DigitalTwinModel->getResourceWiseTagList($machine_data->location_id);
      if(!empty($booleanTagList)){
        foreach ($booleanTagList as $bk => $bv) {?>
          <option value="<?=$bv->tag_id;?>" <?=(!empty($shift_data) && $shift_data->key_tag == $bv->tag_id ? 'selected' : '');?> ><?=$bv->tag_type;?></option>
        <?php }
      }
      ?>
    </select>
  </div>
  <div class="form-group">
    <label>Value Tag</label>
    <select class="form-control m-input" name="value_tag" style="border-radius: 0;" required >
      <option value="">Select Value Tag</option>
      <?php 
      $counterTagList = $this->DigitalTwinModel->getResourceWiseTagList($machine_data->location_id,"counter");
      if(!empty($counterTagList)){
        foreach ($counterTagList as $ck => $cv) {?>
          <option value="<?=$cv->tag_id;?>" <?=(!empty($shift_data) && $shift_data->value_tag == $cv->tag_id ? 'selected' : '');?> ><?=$cv->tag_type;?></option>
        <?php }
      }
      ?>
    </select>
  </div>
  <div class="form-group">
    <input type="submit" name="Submit" value="<?=(!empty($shift_data) ? 'Update' : 'Add');?>" class="btn btn-success" >
  </div>
  </form>

<script type="text/javascript">
    $('#user_modules').select2({
    placeholder:"Select Modules"
    });
    $('#user_role_id').select2({
    });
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
        $('#dashboardSettingModel').modal('hide');
      }
    });
  });
</script>