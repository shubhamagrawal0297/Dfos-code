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
<form id="submit_map"  action="<?=site_url();?>admin/digital_twin_new/DigitalTwinNewMachineController/updateOperator" method="post">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<input type="hidden" name="machine_id" value="<?=$machine_id;?>">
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
					<label class="form-label">Assign Operator</label> 
					<select class="form-control m-select2" placeholder="Operator" id="operator_assigned" name="operator_assigned[]" style="width:100%;" multiple>
						<?php 
						$selected_modules = !empty($machine_data->operator_assigned) ? explode(',',$machine_data->operator_assigned) : array();
						foreach ($users_list as $key => $value) { ?>
							<option value="<?= $value->user_id; ?>" <?=in_array($value->user_id, $selected_modules) ? "selected" : "";?>><?=$value->firstname;?> <?=$value->lastname;?></option>
						<?php } ?>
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
    $('#operator_assigned').select2({
		placeholder:"Select Operator"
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
			 	$('#map-operatormachinemodel').modal('hide');
			}
		});
	});
</script>