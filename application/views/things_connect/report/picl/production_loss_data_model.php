<?php
$edit_loss_category = (!empty($edit_data) && is_object($edit_data) && !empty($edit_data->loss_category)) ? $edit_data->loss_category : '';
$edit_loss_reason = (!empty($edit_data) && is_object($edit_data) && !empty($edit_data->loss_reason)) ? $edit_data->loss_reason : '';
$edit_department = (!empty($edit_data) && is_object($edit_data) && !empty($edit_data->department)) ? $edit_data->department : '';
$edit_remark = (!empty($edit_data) && is_object($edit_data) && isset($edit_data->remark)) ? $edit_data->remark : '';
?>
<style type="text/css">
	.sf-loss-edit {
		--sf-le-border: #e2e8f0;
		--sf-le-accent: #5670F1;
		--sf-le-muted: #64748b;
		--sf-le-text: #1e293b;
		margin: 0;
	}

	.sf-loss-edit .sf-le-body {
		padding: 0;
	}

	.sf-loss-edit .form-group {
		margin-bottom: 16px;
	}

	.sf-loss-edit .form-group label {
		display: block;
		font-size: 12px;
		font-weight: 600;
		color: var(--sf-le-muted);
		text-transform: uppercase;
		letter-spacing: 0.02em;
		margin-bottom: 6px;
	}

	.sf-loss-edit .form-control,
	.sf-loss-edit .select2-container--default .select2-selection--single {
		height: 38px !important;
		min-height: 38px !important;
		border: 1px solid var(--sf-le-border) !important;
		border-radius: 8px !important;
		background: #fff !important;
		box-shadow: none !important;
		font-size: 13px;
		color: #334155;
		padding: 8px 12px;
	}

	.sf-loss-edit textarea.form-control {
		height: auto !important;
		min-height: 90px !important;
		resize: vertical;
		padding: 10px 12px !important;
	}

	.sf-loss-edit .form-control:focus {
		border-color: #93c5fd !important;
		box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
	}

	.sf-loss-edit .select2-container {
		width: 100% !important;
	}

	.sf-loss-edit .select2-container .select2-selection--single {
		display: flex !important;
		align-items: center !important;
		padding: 0 12px !important;
	}

	.sf-loss-edit .select2-container--default .select2-selection--single .select2-selection__rendered {
		line-height: 36px !important;
		padding: 0 !important;
		color: #334155 !important;
		font-size: 13px;
	}

	.sf-loss-edit .select2-container--default .select2-selection--single .select2-selection__arrow {
		height: 36px !important;
		top: 1px !important;
		right: 8px !important;
	}

	.sf-loss-edit .sf-le-actions {
		display: flex;
		align-items: center;
		justify-content: flex-end;
		gap: 10px;
		margin: 20px -20px -20px;
		padding: 14px 20px;
		border-top: 1px solid var(--sf-le-border);
		background: #f8fafc;
	}

	.sf-loss-edit .btn-success {
		background: var(--sf-le-accent) !important;
		border-color: var(--sf-le-accent) !important;
		border-radius: 8px !important;
		font-weight: 600 !important;
		padding: 8px 18px !important;
		font-size: 13px !important;
		box-shadow: none !important;
		min-height: 38px;
	}

	.sf-loss-edit .btn-success:hover {
		background: #4559d8 !important;
		border-color: #4559d8 !important;
	}

	.sf-loss-edit .btn-secondary {
		border-radius: 8px !important;
		font-weight: 500 !important;
		padding: 8px 16px !important;
		font-size: 13px !important;
		border: 1px solid #dbe3ee !important;
		background: #fff !important;
		color: #475569 !important;
		min-height: 38px;
	}

	.sf-loss-edit .btn-secondary:hover {
		background: #f8fafc !important;
		border-color: #cbd5e1 !important;
		color: #334155 !important;
	}
</style>

<form class="m-form m-form--fit m-form--label-align-right sf-loss-edit" method="post" id="ticketClosureForm" action="<?=site_url();?>admin/things_connect/ThingsConnectReportController/productionLossUpdate" enctype="multipart/form-data" novalidate>
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<input type="hidden" name="row_id" value="<?=$row_id?>">
	<div class="sf-le-body">
		<div class="form-group">
			<label for="loss_category">Loss Category</label>
			<select class="form-control m-input sf-le-select" id="loss_category" name="loss_category" required>
				<option value="">Select Loss Category</option>
				<?php if(!empty($loss_category)): ?>
					<?php foreach($loss_category as $category): ?>
						<option value="<?=$category->fvf_main_field_option_name?>" <?=($edit_loss_category == $category->fvf_main_field_option_name) ? 'selected' : ''?>><?=$category->fvf_main_field_option_name?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>
		<div class="form-group">
			<label for="loss_reason">Loss Reason</label>
			<select class="form-control m-input sf-le-select" id="loss_reason" name="loss_reason" required>
				<option value="">Select Loss Reason</option>
				<?php if(!empty($loss_reason)): ?>
					<?php foreach($loss_reason as $reason): ?>
						<option value="<?=$reason->fvf_main_field_option_name?>" <?=($edit_loss_reason == $reason->fvf_main_field_option_name) ? 'selected' : ''?>><?=$reason->fvf_main_field_option_name?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>
		<div class="form-group">
			<label for="department">Department</label>
			<select class="form-control m-input sf-le-select" id="department" name="department" required>
				<option value="">Select Department</option>
				<?php if(!empty($department)): ?>
					<?php foreach($department as $dept): ?>
						<option value="<?=$dept->fvf_main_field_option_name?>" <?=($edit_department == $dept->fvf_main_field_option_name) ? 'selected' : ''?>><?=$dept->fvf_main_field_option_name?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>
		<div class="form-group">
			<label for="remark">Remark</label>
			<textarea class="form-control m-input" id="remark" name="remarks" rows="3" placeholder="Enter remark..."><?=htmlspecialchars($edit_remark)?></textarea>
		</div>
	</div>
	<div class="sf-le-actions">
		<button type="submit" class="btn btn-success">Submit</button>
		<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
	</div>
</form>
<script type="text/javascript">
	(function() {
		var $modal = $('#editRowModal');
		var $parent = $modal.length ? $modal : $('body');
		$('.sf-loss-edit .sf-le-select').each(function() {
			var $el = $(this);
			if ($el.hasClass('select2-hidden-accessible')) {
				$el.select2('destroy');
			}
			$el.select2({
				width: '100%',
				dropdownParent: $parent,
				placeholder: $el.find('option:first').text() || 'Select',
				allowClear: false
			});
		});
	})();
</script>
