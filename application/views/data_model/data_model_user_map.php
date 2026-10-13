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
<form id="submit_map" action="<?= site_url('admin/data_model/DataModelController/dataModelUserMapStore'); ?>" method="post">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<input type="hidden" name="tag_id" value="<?= $tag_id; ?>">
	<div class="m-portlet__body">
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label class="form-label">Assign User</label> 
					<select class="form-control m-select2" placeholder="Select Users" id="users" name="userss[]" style="width:100%;" multiple>
						<?php 
						if(isset($users) && !empty($users)) {
							foreach ($users as $key => $value) {
							$selected_users = $users_assigned ? explode(',', $users_assigned) : array();
							?>
								<option value="<?= $value->user_id; ?>" <?= in_array($value->user_id, $selected_users) ? "selected" : ""; ?>><?= $value->name; ?></option>
							<?php
							}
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
<!-- Include Select2 CSS -->


<!-- Include Select2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script type="text/javascript">
	$('#modules').select2({
		placeholder: "Select Modules"
	});
	$('#users').select2({
		placeholder:"Select Users"
	});
</script>

<script type="text/javascript">

</script>