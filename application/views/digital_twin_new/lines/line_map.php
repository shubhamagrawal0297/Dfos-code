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
<form id="submit_map" method="post" action="<?=site_url();?>admin/digitaltwin/linemapping/store" enctype="multipart/form-data">
  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
  <input type="hidden" name="line_id" value="<?=$line_id;?>">
    <div class="m-portlet__body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label>Line Resources</label><br>
            <select class="form-control lineresources m-select2" name="line_resources[]" multiple="" style="width: 100%;">
              
              <?php foreach ($line_resources as $value_d):?>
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
            <button type="Submit" class="btn btn-success"> Submit </button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>
</form>
<!-- Changes of multiselect keep open and does not scroll top #vipin@20Apr2023 -->
<script type="text/javascript">
    $(".linemodules").select2({
        placeholder:"Select Module",
        closeOnSelect: false
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));;
    $(".lineresources").select2({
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
			 	$('#map-linemodel').modal('hide');
			}
		});
	});
</script>