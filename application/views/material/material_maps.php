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
<form action="<?=site_url();?>admin/mapmaterial/store" method="post">
	<input type="hidden" name="material_id" value="<?=$material_id;?>">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<div class="row col-md-12">
		<p class="mb-3 pl-0">Material Name:&nbsp;<?=$material_data->material_name;?></p>
		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label class="form-label">Modules</label>
				<select class="form-control m-select2" placeholder="Modules" id="user_modules" name="user_modules[]" multiple>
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

		<div class="m-portlet__foot m-portlet__foot--fit">
			<div class="m-form__actions">
				<div class="row">
					<div class="col-10">
						<button type="Submit" class="btn btn-success">
							Submit
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>

<!-- <script type="text/javascript">
	var plant_id = "<?=$user_data->plant_id;?>";
	var department_id_select2 = "<?=$user_data->department_id;?>";
</script> -->

<script src="<?=site_url();?>assets/js/serverJS/select2AjaxCall_user.js?<?=time();?>" type="text/javascript"></script>
<script type="text/javascript">
	/*$('#siteList_user').select2({
		placeholder:"Select Site"
    });  
    $('#plantList_user').select2({
		placeholder:"Select Plant"
    });
    $('#departmentListSelect2').select2({
		placeholder:"Select Department"
    });*/
    $('#user_modules').select2({
		placeholder:"Select Modules"
    });
    $('#user_role_id').select2({
    });
</script>