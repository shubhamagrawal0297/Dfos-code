<style type="text/css">
	.select2-dropdown {
		z-index: 1050 !important;
	}

	.select2-container {
		text-align: left;
	}

	.select2-search__field {
		width: 100% !important;
	}
</style>
<form id="submit_map" action="<?= site_url(); ?>admin/mapmachine/store" method="post">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<input type="hidden" name="machine_id" value="<?= $machine_id; ?>">
	<div class="m-portlet__body">
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label class="form-label">Resource Name</label> 
					<input class="form-control m-input" type="text" value="<?= $machine_data->location_name ?? ''; ?>" placeholder="Resource Name" disabled>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label class="form-label">Assign Modules</label> 
					<select class="form-control m-select2" placeholder="Modules" id="user_modules" name="user_modules[]" style="width:100%;" multiple>
						<?php foreach ($module_list as $key => $value) {
							$selected_modules = $modules_assigned ? explode(',', $modules_assigned) : array();
						?>
							<option value="<?= $value->module_id; ?>" <?= in_array($value->module_id, $selected_modules) ? "selected" : ""; ?>><?= $value->module_name; ?></option>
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
					<label class="form-label">Assign Area</label> 
					<select class="form-control m-select2" placeholder="Area" id="user_areas" name="user_area" style="width:100%;">
						<option value="0">Select Area</option>
						<?php foreach ($department_list as $key => $value) { ?>
							<option value="<?= $value->department_id; ?>" <?= ($assigned_data->area_id == $value->department_id ? 'selected' : '') ?>><?= $value->department_name; ?></option>
						<?php } ?>
					</select>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label class="form-label">Assign Line</label> 
					<select class="form-control m-select2" placeholder="Line" id="user_line" name="user_line" style="width:100%;">
						<option value="0">Select Line</option>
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
<!-- Include Select2 CSS -->


<!-- Include Select2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script type="text/javascript">
	$('#user_modules').select2({
		placeholder: "Select Modules"
	});
	$('#user_areas').select2({
		placeholder: "Select Area",
		//dropdownParent: $("#map-machinemodel")

	});
	$('#user_line').select2({
		placeholder: "Select Line",
		//dropdownParent: $("#map-machinemodel")
	});
	$('#user_role_id').select2({});
</script>

<script type="text/javascript">
	$("#submit_map").submit(function(e) {
		e.preventDefault();
		$.ajax({
			type: 'post',
			url: $(this).attr('action'),
			data: $(this).serialize(),
			success: function() {
				$('#sample_1').DataTable().ajax.reload(null, false);
				$('#map-machinemodel').modal('hide');
			}
		});
	});
	$("#user_areas").change();
	var line = '<?= (!empty($assigned_data->line_id) ? $assigned_data->line_id : '0'); ?>';
	$("#user_areas").change(function(e) {
		var $select_line = $("#user_line");
		$select_line.empty();
		$select_line.append("<option selected value='0'>Select Line</option>");
		var area_id = $("#user_areas").val();
		console.log('area_id', area_id)
		$.ajax({
			url: site_url + "admin/settings/infra/infraSettings/LineController/lineListAjaxNew",
			type: 'GET',
			data: {
				area_id: area_id
			},
			timeout: 20000,
			dataType: "json",
			success: function(data) {

				$.each(data, function(key, value) {
					$select_line.append("<option value=\"" + value.line_id + "\">" + value.line_name + "</option>");
				});
				$select_line.val(line);
			}
		});
	}).trigger('change');
</script>