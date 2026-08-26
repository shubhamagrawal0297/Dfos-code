<form method="post" action="<?=site_url();?>admin/digitaltwin/areamapping/store" enctype="multipart/form-data">
  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
  <input type="hidden" name="area_id" value="<?=$area_id;?>">
  <div class="modal-body">
      <div class="row col-md-12">
        <div class="form-group" style="width: 100%;">
          <label>Area modules</label><br>
          <select class="form-control areamodules m-select2" name="area_modules[]" multiple="" style="width: 100%;">
            <?php
              $area_modules = $area_data->area_modules ? explode(',',$area_data->area_modules) : array();
              foreach ($module_list as $key => $value_d) {
            ?>
              <option value="<?=$value_d->module_id;?>" <?=in_array($value_d->module_id, $area_modules) ? "selected" : "";?>><?=$value_d->module_name;?></option>
            <?php
              }
            ?>
          </select>
        </div>
        <div class="form-group" style="width: 100%;">
          <label>Area Resources</label><br>
          <select class="form-control arearesources m-select2" name="area_resources[]" multiple="" style="width: 100%;">
            
            <?php foreach ($area_resources as $value_d):?>
              <option value="<?=$value_d->location_id;?>" selected><?=$value_d->location_name;?></option>
            <?php endforeach;?>

            <?php foreach ($resource_list as $value_d):?>
              <option value="<?=$value_d->location_id;?>"><?=$value_d->location_name;?></option>
            <?php endforeach;?>

          </select>
        </div>
        
      </div>
  </div>
  <div class="modal-footer">
    <button type="Submit" class="btn btn-success">Submit</button>
      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
  </div>
</form>

<script type="text/javascript">
  $(".areamodules").select2({placeholder:"Select Module"});
  $(".arearesources").select2({placeholder:"Select Resource"});
</script>