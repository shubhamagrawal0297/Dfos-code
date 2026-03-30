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
<form id="submit_map" method="post" action="<?=site_url();?>admin/digitaltwin/areamapping/store" enctype="multipart/form-data">
  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
  <input type="hidden" name="area_id" value="<?=$area_id;?>">
  <div class="m-portlet__body">
    <div class="row">
      <div class="col-md-12">
        <div class="form-group">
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
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="form-group">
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
  </div>
  <div class="m-portlet__foot m-portlet__foot--fit">
    <div class="m-form__actions">
      <div class="row">
        <div class="col-md-12">
          <button type="Submit" class="btn btn-success">Submit</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</form>
<!-- Changes of multiselect keep open and does not scroll top #vipin@20Apr2023 -->
<script type="text/javascript">
    $(".areamodules").select2({
        placeholder:"Select Module",
        closeOnSelect: false
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));;
    $(".arearesources").select2({
        placeholder:"Select Resource",
        closeOnSelect: false
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));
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
			 	$('#map-areamodel').modal('hide');
			}
		});
	});
</script>