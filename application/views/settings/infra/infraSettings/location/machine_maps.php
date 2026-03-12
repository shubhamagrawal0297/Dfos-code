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
<form action="<?=site_url();?>admin/mapmachine/store" method="post">

	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	
	<input type="hidden" name="machine_id" value="<?=$machine_id;?>">
		<p class="mb-3 pl-0" style="text-align: left;">Machine Name:&nbsp;<?=$machine_data->location_name;?></p>
		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label class="form-label">Modules</label>
				<select class="form-control m-select2" placeholder="Modules" id="user_modules" name="user_modules[]" multiple>
					<?php foreach ($module_list as $key => $value) { 
						$selected_modules = $modules_assigned ? explode(',',$modules_assigned) : array();
					?>
					<option value="<?=$value->module_id;?>" <?=in_array($value->module_id, $selected_modules) ? "selected" : "";?>><?=$value->module_name;?></option>
					<?php
					}
					?>
				</select>
			</div>
			<div class="m-form__actions">
				<div class="row">
					<button type="Submit" class="btn btn-success">
						Submit
					</button>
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