<div class="modal-header">
    <h5 class="modal-title">Machine : <?=$machine_data->location_name ?? '';?> / Batch Compatible Machine Setting.</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">
        &times;
      </span>
    </button>
</div>
<div class="modal-body">
	<div class="m-portlet__body">
		<?php $this->load->view("layout/flash_messages"); ?>
		<form class="m-login__form m-form" action="<?=site_url('admin/digital_twin_new/DigitalTwinNewMachineController/updatedBatchData');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
			<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
			<input type="hidden" name="machine_id" value="<?=$machine_id;?>">
			<div class="m-portlet__body">
				<div class="row">
					<div class="col-md-12">
						<div class="form-group ">
							<label for="batch_resource_id">IOT Compatible Resource</label>
							<select class="form-control m-input" id="batch_resource_id" name="batch_resource_id">
								<option>Select IOT Compatible Resource</option>
								<?php if(!empty($machine_list)) : ?>
									<?php foreach ($machine_list as $key => $row) : ?>
										<option value="<?=$row->location_id;?>" <?=(!empty($batch_machine_data) && $batch_machine_data->location_id == $row->location_id ? 'selected' : '');?> ><?=$row->location_id;?> - <?=$row->location_name;?></option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3">
						<div class="form-group">
							<div class="m-checkbox-inline">
								<label class="m-checkbox">
									<input type="checkbox" name="batch_status" <?=(!empty($batch_machine_data) && $batch_machine_data->batch_status == '1' ? 'checked' : '');?> value="1" >
									Enable Batch Form
									<span></span>
								</label>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<div class="m-radio-inline">
								<label for="">
									Display Machine On Dashboard : 
								</label>
								<label class="m-radio">
									<input type="radio" name="hide_machine_dashboard_status" <?=(!empty($machine_data) && $machine_data->dashboard_status == '1' ? 'checked' : '');?> value="1">
									Yes
									<span></span>
								</label>
								<label class="m-radio">
									<input type="radio" name="hide_machine_dashboard_status" <?=(!empty($machine_data) && $machine_data->dashboard_status == '0' ? 'checked' : '');?> value="0">
									No
									<span></span>
								</label>
							</div>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<div class="m-radio-inline">
								<label for="">
									Display Machine On Report : 
								</label>
								<label class="m-radio">
									<input type="radio" name="hide_machine_report_status" <?=(!empty($machine_data) && $machine_data->report_status == '1' ? 'checked' : '');?> value="1">
									Yes
									<span></span>
								</label>
								<label class="m-radio">
									<input type="radio" name="hide_machine_report_status" <?=(!empty($machine_data) && $machine_data->report_status == '0' ? 'checked' : '');?> value="0">
									No
									<span></span>
								</label>
							</div>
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
	</div>
	<div class="row">
	    <div class="col-md-12">
	        <?php $this->load->view("layout/flash_messages"); ?>
			
	    </div>
	</div>
</div>
