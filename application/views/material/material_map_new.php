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
<form action="<?=site_url();?>admin/material/map/store" method="post" id="submit_map">
	<input type="hidden" name="material_id" value="<?=$material_data->materialtype_id;?>">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<div class="m-portlet__body">
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label class="form-label">Material Name</label>
					<input class="form-control m-input" type="text" value="<?= $material_data->material_type ?? ''; ?>" placeholder="Material Type">
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label class="form-label">Modules</label>
					<select class="form-control m-select2" placeholder="Modules" id="user_modules" name="user_modules[]" style="width:100%;" multiple>
						<?php foreach ($module_list as $key => $value) { 
							$selected_modules = $modules_assigned ? explode(',', $modules_assigned) : array();
						?>
						<option value="<?=$value->module_id;?>" <?=in_array($value->module_id, $selected_modules) ? "selected" : "";?>><?=$value->module_name;?></option> 
						<?php
						}
						?>
					</select>
				</div>
			</div>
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
			 	// $('#sample_1').DataTable().ajax.reload(null, false);
			 	$('#map-materialmodel').modal('hide');
			}
		});
	});
</script>