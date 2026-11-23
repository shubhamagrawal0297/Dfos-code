<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
// echo "<pre>";print_r($resource_list);exit();
$this->load->view("layout/header");
?>
<style type="text/css">
	.timePlan {
		background-color: #ebedf2 !important;
	}
	.rowCheckbox {
		transform: scale(1.5); /* Increase size */
		margin: 5px; /* Add some spacing */
	}
	div.dt-buttons{
		right: 0 !important;
	}
	table {
  		/* table-layout: fixed; */
  		width: 100%;
	}
	#sample_2 th, #sample_2 td{
		max-width: 350px !important;
		min-width: 150px !important;
	}
	th#minCol, td#minCol{
		max-width: 150px !important;
		min-width: 120px !important;
	}
	#sample_2>thead>tr>th {
        word-break: normal;
    }
	.form-control[readonly] {
		background-color: #e5e8eb !important;
		cursor: not-allowed;
	}

	/* Resource, Model and FG/SAP stay narrow so the form table scrolls less */
	#sample_2 #rchader,
	#sample_2 th:nth-child(1),
	#sample_2 td:nth-child(1) {
		width: 180px !important;
		min-width: 170px !important;
		max-width: 190px !important;
	}
	#sample_2 #mdskuth,
	#sample_2 th:nth-child(2),
	#sample_2 td:nth-child(2),
	#sample_2 th:nth-child(3),
	#sample_2 td:nth-child(3) {
		width: 155px !important;
		min-width: 145px !important;
		max-width: 165px !important;
	}
	.req-star {
		color: #f4516c;
		font-weight: 700;
		margin-left: 2px;
	}
	#sample_2 > thead > tr > th {
		background: #f8fafc;
		vertical-align: middle;
		line-height: 1.35;
		white-space: normal;
	}
	#sample_2 tbody td {
		vertical-align: top !important;
		padding: 12px 8px !important;
	}
	#sample_2 .form-group {
		margin-bottom: 0;
	}
	#sample_2 .select2-container {
		width: 100% !important;
	}
	#sample_2 label.model-field-error,
	#sample_2 label.error {
		color: #f4516c !important;
		font-size: 11px !important;
		font-weight: 500;
		display: block !important;
		width: 100% !important;
		max-width: 100%;
		margin: 4px 0 0 !important;
		line-height: 1.35;
		text-align: left;
		white-space: normal !important;
		word-break: break-word;
		position: static !important;
	}
	#sample_2 .form-control.error,
	#sample_2 .select2-selection.model-field-invalid {
		border-color: #f4516c !important;
	}

</style>
<div class="m-content model-plan-page">
	<?php $this->load->view('reason_master/master_header'); ?>
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption w-100">
				<div class="model-head-toolbar d-flex align-items-center justify-content-between flex-wrap w-100">
					<h3 class="m-portlet__head-text mb-0">Add Model Planning</h3>
					<a href="<?=site_url('admin/model/bulk/upload-new');?>" class="btn btn-white model-btn-bulk-upload"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" alt="">BULK UPLOAD</a>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/model_store'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="m-portlet__body table-responsive">
					<table id="sample_2" class="table table-bordered resourceTbl model-plan-table" style="width: 100%;">
						<thead>
							<tr>
								<th id="rchader">Resource<span class="req-star">*</span></th>
								<th id="mdskuth" class="model-col-sku"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Model', 'unitTip' => 'Product / SKU', 'unitRequired' => true)); ?></th>
								<th id="mdskuth">FG/SAP Code<span class="req-star">*</span></th>
								<th id="minCol">Multiplier<span class="req-star">*</span></th>
								<th>Active Multiplier<span class="req-star">*</span></th>
								<th class="model-col-weight"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Cavity Weight', 'unitTip' => 'In Gram', 'unitRequired' => true)); ?></th>
								<th>Energy Multiplier<span class="req-star">*</span></th>
								<th class="model-col-ict"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Ideal Cycle Time', 'unitTip' => 'In ml Sec. (1 Sec = 1000 mlSec)', 'unitRequired' => true)); ?></th>
								<th id="minCol">UploadImage</th>
								<th id="minCol" class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td id="rchader">
									<select class="form-control m-input m-select2 resource_id" id="" name="resource_id[0][]" multiple required data-msg-required="Please select a resource.">
										<option value="">Select Resource</option>
										<?php if (!empty($resource_list)) :
											$resourceids = !empty($edit_data) && !empty($edit_data->resource_ids) ? explode(",", $edit_data->resource_ids) : array();
										?>
											<?php foreach ($resource_list as $key => $rrow) : ?>
												<option value="<?= $rrow->location_id; ?>" <?= !empty($resourceids) && in_array($rrow->location_id, $resourceids) ? "selected" : ''; ?>><?= $rrow->location_name; ?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
									<div class="m-checkbox-inline mb-2">
										<label class="m-checkbox m-checkbox--state-primary">
											<input type="checkbox" class="select-all-checkbox"> Select All
											<span></span>
										</label>
									</div>
								</td>
								<td id="mdskuth">
									<input type="hidden" value="<?= (!empty($edit_data) ? $edit_data->mould_id : ''); ?>" name="id[]">
									<div class="form-group">
										<input type='text' class="form-control m-input" value="<?= (!empty($edit_data) ? $edit_data->mould_name : ''); ?>" name="mould_name[]" placeholder="Model Name" <?= !empty($edit_data) ? 'readonly' : 'required' ?> data-msg-required="Please enter model name." />
									</div>
								</td>
								<td id="mdskuth">
									<input type='text' class="form-control m-input" name="sap_code[]" value="<?= (!empty($edit_data) ? $edit_data->sap_code : ''); ?>" placeholder="FG/SAP Code" <?= !empty($edit_data) ? 'readonly' : 'required' ?> data-msg-required="Please enter FG/SAP code." />
								</td>
								<td id="minCol">
									<input type='number' class="form-control m-input" name="no_of_cavities[]" min="1" value="<?= (!empty($edit_data) ? $edit_data->no_of_cavities : 1); ?>"  placeholder="No. Of Cavities" required data-msg-required="Please enter multiplier." data-msg-min="Multiplier must be at least 1." />
								</td>
								<td>
									<input type='number' class="form-control m-input" name="active_cavities[]" step="0.01" min="0" value="<?= (!empty($edit_data) ? $edit_data->active_cavities : ""); ?>" placeholder="No. of Active Cavities" required data-msg-required="Please enter active multiplier." data-rule-activenotgreater="true" />
								</td>
								<td>
									<input type='number' class="form-control m-input" name="cavity_weight[]" value="<?= (!empty($edit_data) ? $edit_data->cavity_weight : ""); ?>" min="0" placeholder="e.g. 12" required data-msg-required="Please enter cavity weight." data-msg-min="Cavity weight cannot be negative." />
								</td>
								<td>
									<input type='number' class="form-control m-input" name="energy_multipler[]" value="<?= (!empty($edit_data) ? $edit_data->energy_multipler : ""); ?>"  min="0"  placeholder="Energy Multiplier" required data-msg-required="Please enter energy multiplier." data-msg-min="Energy multiplier cannot be negative." />
								</td>
								<td id="minCol">
									<input type='number' class="form-control m-input" name="ideal_cycle_time[]" min="1" value="<?= (!empty($edit_data) ? $edit_data->ideal_cycle_time : 1); ?>" placeholder="e.g. 1500" required data-msg-required="Please enter ideal cycle time." data-msg-min="Ideal cycle time must be at least 1." />
									<span class="model-unit-note">1 sec = 1000 ms</span>
								</td>
								<!-- <td>
									<input type='number' class="form-control m-input" name="ict_frequency[]" min="0" value="<?= (!empty($edit_data) ? $edit_data->ict_frequency : ""); ?>" placeholder="No. of Active Cavities" required />
								</td> -->
								<td id="minCol">
									<label for="file-upload" class="file-upload-button" data-text="Choose File">
										<input type="file" accept="image/*" class="form-control m-input" name="model_image[]" id="file-upload">
									</label>
									<?php if (!empty($edit_data->model_image)) : ?>
										<a href="<?= site_url(); ?>/uploads/model_image/<?= $edit_data->model_image; ?>" target="_blank" rel="noopener noreferrer">
											<img src="<?= site_url(); ?>/uploads/model_image/<?= $edit_data->model_image; ?>" width="100px">
										</a>
									<?php endif; ?>
									<!-- <input type="file" class="form-control m-input" accept="image/*" name="model_image[]"> -->
								</td>
								<td id="minCol" align="center">
									<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id="<?= (!empty($edit_data) ? $edit_data->mould_id : ''); ?>">
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
							<div class="col-md-6">
								<button type="button" class="btn btn-add addNewRow mb-2" id="btnAddUser" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
							</div>
                            <div class="col-md-6">
                                <button type="Submit" class="btn btn-success mb-2">Submit</button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/model/add');?>'" class="btn btn-secondary mb-2">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!-- <div class="col-4 pl-0 hidden" style="display: flex; position: absolute; margin-left: calc(16vw); maragin-top: -22px; z-index: 1;">
				<div>
                    <button type="button" class="btn btn-white btn-custom" id="btnDelete" style="padding: 9px 30px;">
						<img src="<?=site_url();?>assets/image_used/Delete.svg" width="16px" style="margin-right: 8px;"> Delete
					</button>
                </div>
			</div> -->
			<table id="sample_1" class="table-bordered display hidden model-plan-table" style="width:100%">
				<thead>
					<tr>
						<th class="model-col-sr"><div class="model-sr"><input type="checkbox" class="checkAll rowCheckbox" rel="" /><span>Sr.No</span></div></th>
						<th style="min-width: 160px;">Resources</th>
						<th>Model Id</th>
						<th class="model-col-sku"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Model', 'unitTip' => 'Product / SKU', 'unitRequired' => false)); ?></th>
						<th>QRCode</th>
						<th>FG/SAP Code</th>
						<th>SAP QRCode</th>
						<th>Multiplier</th>
						<th>Active Multiplier</th>
						<th class="model-col-weight"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Cavity Weight', 'unitTip' => 'In Gram', 'unitRequired' => false)); ?></th>
						<th>Energy Multiplier</th>
						<th class="model-col-ict"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Ideal Cycle Time', 'unitTip' => 'In ml Sec. (1 Sec = 1000 mlSec)', 'unitRequired' => false)); ?></th>
						<th>ICT Frequency</th>
						<th class="model-col-status">Status</th>
						<th>Image</th>
						<th>Action</th>
					</tr>
				</thead>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view('layout/model_unit_tip_assets'); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- Responsive UI design for mobile, tablet, and desktop matching schedule list pattern -->
<style>
	.model-plan-page .model-btn-bulk-upload {
		display: inline-flex !important;
		align-items: center !important;
		justify-content: center !important;
		gap: 8px !important;
		visibility: visible !important;
		background-color: #fff !important;
		border: 1px solid #E0E0E0 !important;
		border-radius: 4px !important;
		color: #6C7D91 !important;
		font-size: 14px !important;
		font-weight: 400 !important;
		text-transform: uppercase !important;
		height: 38px !important;
		padding: 0 16px !important;
		text-decoration: none !important;
	}
	.model-plan-page .model-btn-bulk-upload img {
		margin: 0 !important;
		width: 16px !important;
		height: 16px !important;
	}
	.model-plan-page .model-btn-bulk-upload:hover {
		background-color: #F8FAFC !important;
		color: #2C2D33 !important;
	}

	.model-plan-page .table-toolbar {
		display: flex;
		flex-direction: column;
		gap: 8px;
		width: 100%;
		margin-bottom: 12px;
	}
	.model-plan-page .table-filter-row {
		display: grid;
		grid-template-columns: minmax(0, 1fr);
		gap: 8px;
		align-items: center;
		width: 100%;
		min-width: 0;
	}
	.model-plan-page .table-filter-row .dataTables_filter {
		float: none !important;
		width: 100% !important;
		min-width: 0 !important;
		margin: 0 !important;
		position: static !important;
	}
	.model-plan-page .table-filter-row .dataTables_filter label {
		width: 100% !important;
		max-width: 100% !important;
		margin: 0 !important;
		display: block !important;
		position: relative !important;
	}
	.model-plan-page .table-filter-row .dataTables_filter img {
		display: none !important;
	}
	.model-plan-page .table-filter-row .dataTables_filter input,
	.model-plan-page .table-filter-row .dataTables_filter input[type="search"] {
		box-sizing: border-box !important;
		width: 100% !important;
		min-width: 0 !important;
		height: 38px !important;
		padding: 0 16px 0 42px !important;
		margin: 0 !important;
		border: 1px solid #dbe3ee !important;
		border-radius: 4px !important;
		background-color: #fff !important;
		background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
		background-repeat: no-repeat !important;
		background-position: 14px center !important;
		background-size: 16px 16px !important;
		color: #6C7D91 !important;
		font-size: 14px !important;
	}
	.model-plan-page .table-actions-line {
		display: grid;
		grid-template-columns: minmax(0, 1fr);
		gap: 8px;
		width: 100%;
	}
	.model-plan-page .table-actions-line .dt-buttons {
		display: contents;
	}
	.model-plan-page .table-actions-line .dt-button,
	.model-plan-page .table-actions-line .btn {
		width: 100% !important;
		float: none !important;
		margin: 0 !important;
		display: inline-flex !important;
		align-items: center;
		justify-content: center;
		gap: 8px;
		min-height: 38px;
		height: 38px;
		white-space: nowrap;
		background-color: #fff !important;
		border: 1px solid #E0E0E0 !important;
		border-radius: 4px !important;
		color: #6C7D91 !important;
		font-size: 14px !important;
		font-weight: 400 !important;
		text-transform: uppercase;
		padding: 0 16px !important;
		text-decoration: none !important;
	}
	.model-plan-page .table-actions-line .dt-button img,
	.model-plan-page .table-actions-line .btn img {
		margin: 0 !important;
		width: 16px !important;
		height: 16px !important;
	}
	.model-plan-page .table-actions-line .dt-button:hover,
	.model-plan-page .table-actions-line .btn:hover {
		background-color: #F8FAFC !important;
		color: #2C2D33 !important;
	}
	.model-plan-page div.dt-buttons {
		position: static !important;
		float: none !important;
		right: auto !important;
	}

	@media (min-width: 768px) and (max-width: 1099px) {
		.model-plan-page .table-actions-line {
			grid-template-columns: repeat(3, minmax(0, 1fr));
		}
	}

	@media (min-width: 1100px) {
		.model-plan-page .table-toolbar {
			display: grid;
			grid-template-columns: minmax(220px, 340px) 1fr;
			align-items: center;
			gap: 12px;
		}
		.model-plan-page .table-filter-row {
			width: 100%;
		}
		.model-plan-page .table-actions-line {
			display: flex;
			flex-direction: row;
			justify-content: flex-end;
			align-items: center;
			gap: 8px;
			width: auto;
		}
		.model-plan-page .table-actions-line .dt-buttons {
			display: flex;
			gap: 8px;
			width: auto;
		}
		.model-plan-page .table-actions-line .dt-button,
		.model-plan-page .table-actions-line .btn {
			width: auto !important;
			min-width: 120px;
		}
	}

	@media (max-width: 767px) {
		.model-plan-page .model-head-toolbar {
			flex-direction: column !important;
			align-items: stretch !important;
			gap: 10px;
		}
		.model-plan-page .model-btn-bulk-upload {
			width: 100% !important;
		}
		.model-plan-page .m-form__actions .row > div {
			width: 100% !important;
		}
		.model-plan-page .m-form__actions .btn-add {
			width: 100% !important;
			margin-bottom: 10px !important;
		}
		.model-plan-page .m-form__actions .btn-success,
		.model-plan-page .m-form__actions .btn-secondary {
			width: 48% !important;
			float: none !important;
			display: inline-block !important;
			text-align: center;
		}
		#sample_1_wrapper .dataTables_length,
		#sample_1_wrapper .dataTables_info,
		#sample_1_wrapper .dataTables_paginate {
			float: none !important;
			width: 100% !important;
			text-align: left !important;
			margin-left: 0 !important;
			margin-top: 8px !important;
		}
		#sample_1_wrapper .dataTables_paginate {
			display: flex;
			justify-content: flex-start;
			overflow-x: auto;
		}
	}
</style>
<script type="text/javascript">
	$(document).ready(function(){
    	ajaxTableLoad();
	});
	base_url = '<?=site_url();?>';

	function releaseTableToolbar() {
		var $wrapper = $('#sample_1_wrapper');
		var $toolbar = $wrapper.children('.table-toolbar');
		if ($toolbar.length) {
			$wrapper.prepend($toolbar.find('.dataTables_filter'));
			$wrapper.prepend($toolbar.find('div.dt-buttons'));
			$toolbar.remove();
		}
	}

	function buildTableToolbar() {
		var $wrapper = $('#sample_1_wrapper');
		if (!$wrapper.length || $wrapper.children('.table-toolbar').length) {
			return;
		}
		var $toolbar = $('<div class="table-toolbar"></div>');
		var $filters = $('<div class="table-filter-row"></div>');
		var $actions = $('<div class="table-actions-line"></div>');

		$filters.append($wrapper.children('#sample_1_filter, .dataTables_filter'));
		$actions.append($wrapper.children('div.dt-buttons'));

		$toolbar.append($filters);
		$toolbar.append($actions);
		$wrapper.prepend($toolbar);
	}

	function ajaxTableLoad(is_filter=null){    
		var offset_start = 0;
		var page_limit = 50;
		var pdf_url = base_url+"admin/model/qr/pdf?offset=0&limit=50";
		releaseTableToolbar();
		if ($.fn.DataTable.isDataTable('#sample_1')) {
			$('#sample_1').DataTable().destroy();
		}
		$('#sample_1').dataTable({
			order: [],
			dom: 'fBrtlip',
			scrollX: true,
			buttons: [
				{
					extend: 'excelHtml5',
					text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" alt=""> EXCEL',
					titleAttr: 'Excel',
					exportOptions: {
						columns: ':not(:first-child):not(:last-child)', // Skip first & last
						format: {
							header: function (data, column, node) {
								var $el = $('<div>' + data + '</div>');
								$el.find('.model-info, .model-info-tip').remove();
								return $.trim($el.text());
							},
							body: function (data, row, column, node) {
								// If data looks like HTML → parse with jQuery
								if (/<[a-z][\s\S]*>/i.test(data)) {
									let $el = $('<div>' + data + '</div>'); // wrap safely

									if ($el.find('img').length) {
										return $el.find('img').attr('src'); // image URL
									}
									if ($el.find('a').length) {
										return $el.find('a').attr('href'); // link URL
									}

									return $el.text();
								}

								// If it's plain text, return as-is
								return data;
							}
						}
					},

				},
			],
		"language": {
				"search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
				"searchPlaceholder": "Search",
				"lengthMenu": '_MENU_ items per page',
				"info": '_START_ - _END_ of _TOTAL_ items',
			},
			pageLength: 50,
			initComplete: function() {
				var $dtButtons = $("div.dt-buttons");
				if (!$('#qrcode-btn').length) {
					$dtButtons.append(
						'<a href="javascript:void(0)" class="btn btn-white ml-2" rel="0" data-id="50" id="qrcode-btn">' +
						'<img src="' + site_url + 'assets/image_used/Group 1181.svg" width="16px" alt=""> QR CODE PDF</a>'
					);
				}

				if (!$('#btnDelete').length) {
					$dtButtons.append(
						`<button type="button" class="btn btn-white btn-custom ml-2" id="btnDelete">
							<img src="<?=site_url();?>assets/image_used/Delete.svg" width="16px" alt=""> DELETE
						</button>`
					);
				}
				buildTableToolbar();
			},

			"drawCallback": function( settings ) {
				// console.log("page lenght = "+settings.oAjaxData.length);
				page_limit = settings.oAjaxData.length;
				offset_start = settings.oAjaxData.start;
				var pdf_url = base_url+"admin/model/qr/pdf?offset="+offset_start+"&limit="+page_limit;
				if ($('#qrcode-btn').length) {
					$('#qrcode-btn')
						.attr('rel', offset_start)
						.attr('data-id', page_limit);
						// .attr('href', pdf_url);
				} else {
					console.warn('QR Code button not found in DOM');
				}
				// $("#qrcode-btn").attr("href", pdf_url);
			},
			// initComplete: function(){
			//   	$("div.dt-buttons").append('<a href="javascript:void(0)" class="btn btn-white" rel="' + offset_start + '" data-id="' + offset_start + '"  id="qrcode-btn" > <img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> QR Code PDF</a>');           
			// },       
			"lengthMenu": [ 10, 20, 50 , 100 , 200 , 500 ,1000,2000],
			"bSort":false,
			'processing': true,
			'serverSide': true,
			"ordering": false,
			'serverMethod': 'post',
			'ajax': {
				// 'url':site_url+'admin/digital-twin-new/users-filter',
				'url':site_url+'admin/reason_master/ReasonMasterController/reportModelFilter',
				'data': function(data){
					// data.mindate = $('#min').val(),
					// data.maxdate = $('#max').val()
				},

			},
			'deferRender': true,
			'columns': [
				// { data: 'sr_no'},
				{
					data: '',
					className: 'model-col-sr',
					render: function(data, type, detail, meta) {
						var html_action = '<div class="model-sr">';
						if (detail.mould_id) {
							html_action += '<input type="checkbox" class="rowCheckbox" rel="' + detail.mould_id + '" />';
						}
						html_action += '<span class="model-sr-num">' + (detail.sr_no ? detail.sr_no : '') + '</span></div>';
						return html_action;
					},
				},
				{ data: 'location_name'},
				{ data: 'mould_id'},
				{ data: 'mould_name'},
				{ 
					data:'',
					render: function (data, type, detail, meta) {
						var html_action = '';
						if(detail.model_qrcode != ''){
							html_action = `<a href="${detail.model_qrcode}" class=" ml-2" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 10px;"><img src="${detail.model_qrcode}" width="30"></a>`;
						}
						return html_action;
					},
				},
				{ data: 'sap_code'},
				{ 
					data:'',
					render: function (data, type, detail, meta) {
						var html_action = '';
						if(detail.sap_code_qrcode != ''){
							html_action = `<a href="${detail.sap_code_qrcode}" class="" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 10px;"><img src="${detail.sap_code_qrcode}" width="30"></a>`;
						}else{
							html_action = `<a class="" href="${site_url}admin/model/sap-qr-code/generate/${detail.mould_id}" title="Download SAP Qrcode"><img title="Download SAP Qrcode" src="${site_url}assets/image_used/importicon.svg?&gt;" class="importIcon"></a>`;
						}
						return html_action;
					},
				},
				{ data: 'no_of_cavities'},
				{ data: 'active_cavities'},
				{ data: 'cavity_weight'},
				{ data: 'energy_multipler'},
				{ data: 'ideal_cycle_time'},
				{ data: 'ict_frequency'},
				{ 
					data:'',
					className: 'model-col-status',
					render: function (data, type, detail, meta) {
						var is_checkd = detail.model_status == 1 ? 'checked' : '';

						var status_text = detail.model_status == 1 ? 'Active' : 'Inactive';

						return '<div class="model-status-cell"><span class="m-switch m-switch--outline m-switch--warning m-0"><label class="mb-0"><input type="checkbox" class="model_status" name="model_status" rel="' + detail.mould_id + '" ' + is_checkd + ' id="model_status"><span></span></label></span><span class="status-text ml-2">' + status_text + '</span></div>';

					},
				},
				{ 
					data:'',
					render: function (data, type, detail, meta) {
						var html_action = '';
						if(detail.model_image != ''){
							html_action = `<a href="${detail.model_image}" class=" ml-2" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 10px;"><img src="${detail.model_image}" width="30"></a>`;
						}
						return html_action;
					},
				},
				{
					data:'',
					class:'text-center',
					render: function (data, type, detail, meta) {
						var html_action = '';
					
						html_action +=  `<a class="dropdown-item editShiftBtn" href="${site_url}admin/model/add?mould_id=${detail.mould_id}" title="Edit"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;
					
						html_action +=  `<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="${site_url}admin/settings/digital_twin/DigitaltwinController/deletemould/${detail.mould_id}" title="Delete"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete"> Delete </a>`;

						return '\
							<div class="dropdown">\
								<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
									<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">\
								</a>\
								<div class="dropdown-menu dropdown-menu-right">\
									'+html_action+'\
								</div>\
							</div>\
						';
					},

				},
			]
		});
	}

	$(document).on("click", "#btnDelete", function(){
		// Define what happens when the button is clicked
		// Select all checked checkboxes
		const checkedCheckboxes = Array.from(document.querySelectorAll('.rowCheckbox:checked'));

		// Map the checked checkboxes into an array of objects
		const selectedData = checkedCheckboxes.map(cb => ({
			mould_id: cb.getAttribute('rel') // `rel` attribute
		}));

		// Output the resulting array
		

		var mould_id = String(Array.from(document.querySelectorAll('.rowCheckbox:checked')).map(cb => cb.getAttribute('rel')));
		if (mould_id.length > 0) {
			showDtConfirmSwal('Delete', 'Are you sure you want to delete the selected items?', 'Yes, Delete').then(function(result) {
				if (!result.isConfirmed) {
					return;
				}
				$.ajax({
					type: 'get',
					url: site_url + "admin/reason_master/ReasonMasterController/deleteMultiModel",
					data: {
						mould_id: mould_id
					},
					success: function(data) {
						window.location.replace(site_url + "admin/model/add");
					}
				});
			});
		} else {
			alert("Please select at least one checkbox.");
		}
	});

	$(document).ready(function () {
		// When checkAll checkbox is clicked
		$('.checkAll').on('change', function () {
			// Check or uncheck all checkboxes based on the state of checkAll
			$('.rowCheckbox').prop('checked', $(this).prop('checked'));
		});

		// Optional: If any individual checkbox is unchecked, uncheck the checkAll checkbox
		$(document).on('change', '.rowCheckbox', function () {
			if (!$('.rowCheckbox:checked').length) {
				$('.checkAll').prop('checked', false);
			} else if ($('.rowCheckbox:checked').length === $('.rowCheckbox').length) {
				$('.checkAll').prop('checked', true);
			}
		});
	});

	
	// @Nilesh@16082024##- model status chagnes 
	$(document).on('change', '.model_status', function(e) {
		e.preventDefault(); // Prevent immediate toggle
    	var $this = $(this);
		var status_state = e.target.checked; // Use the `state` parameter to determine the status
    	var status = status_state == true ? 'Enable' : 'Disable';
    	var model_id = $this.attr("rel");

		//var model_id = $(thisStatus).attr("rel");
		//var $this = $(thisStatus);
		//status = thisStatus.checked == true ? 'Enable' : 'Disable';
		var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

		// SweetAlert confirmation dialog
		Swal.fire({
			title: 'Are you sure?',
			text: "Do you really want to change the model status?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				// User confirmed the change, proceed with the status update
				$.ajax({
					type: 'POST',
					url: site_url + 'admin/reason_master/ReasonMasterController/modelStatusChange',
					data: {
						status: status,
						id: model_id,
						'csrf_token': csrf_token
					},
					success: function(data) {
						Swal.fire(
							'Updated!',
							'Model status has been updated successfully.',
							'success'
						);
						$('#sample_1').dataTable().fnDestroy();

						ajaxTableLoad();
					},
					error: function(xhr, status, error) {
						$this.prop('checked', !status_state);
						Swal.fire(
							'Error!',
							'An error occurred while updating model statuts.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.prop('checked', !status_state);
			}
		});
    });
	// end

	
	$('#sample_2').dataTable({
		"paging": false,
		"ordering": false,
		"info": false,
		"searching": false
	});
	$(".resource_id").select2({
		placeholder: "Select Resource"
	});
	var j = 0;
	$(".addNewRow").on("click", function() {
		j++;
		var rowHtml = '<tr><td><select class="form-control m-input m-select2 resource_id" id="" name="resource_id[' + j + '][]" multiple required data-msg-required="Please select a resource."><option value="">Select Resource</option><?php if (!empty($resource_list)) : ?><?php foreach ($resource_list as $key => $rrow) : ?><option value="<?= $rrow->location_id; ?>"><?= $rrow->location_name; ?></option><?php endforeach; ?><?php endif; ?></select><div class="m-checkbox-inline mb-2"><label class="m-checkbox m-checkbox--state-primary"><input type="checkbox" class="select-all-checkbox"> Select All<span></span></label></div></td><td><input type="hidden" value="" name="id[]"><div class="form-group"><input type="text" class="form-control m-input" value="" name="mould_name[]"    placeholder="Model Name" required data-msg-required="Please enter model name." /></div></td><td><input type="text" class="form-control m-input" name="sap_code[]"  value=""   placeholder="FG/SAP Code" required data-msg-required="Please enter FG/SAP code." /></td><td id="minCol"><input type="number" class="form-control m-input" name="no_of_cavities[]" min="1"  value="1"   placeholder="No. Of Cavities" required data-msg-required="Please enter multiplier." data-msg-min="Multiplier must be at least 1." /></td><td><input type="number" class="form-control m-input" name="active_cavities[]" step="0.01" min="0" value=""    placeholder="No. of Active Cavities" required data-msg-required="Please enter active multiplier." data-rule-activenotgreater="true" /></td><td><input type="number" class="form-control m-input" name="cavity_weight[]" value=""    placeholder="e.g. 12" required data-msg-required="Please enter cavity weight." /></td><td><input type="number" class="form-control m-input" name="energy_multipler[]" value="" placeholder="Energy Multiplier" required data-msg-required="Please enter energy multiplier." /></td><td id="minCol"><input type="number" class="form-control m-input" name="ideal_cycle_time[]" min="1" value="1" placeholder="e.g. 1500" required data-msg-required="Please enter ideal cycle time." data-msg-min="Ideal cycle time must be at least 1." /><span class="model-unit-note">1 sec = 1000 ms</span></td><td id="minCol"><label for="file-upload" class="file-upload-button" data-text="Choose File"><input type="file" accept="image/*" class="form-control m-input" name="model_image[]" id="file-upload"></label></td><td id="minCol" align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id=""></td></tr>';
		var $newRow = $(rowHtml);
		assignModelPlanRowIds($newRow);
		$("#sample_2").append($newRow);
		$(".resource_id").select2({
			placeholder: "Select Resource"
		});
		
	});
	$("#sample_2").on('click', '.deleteRow', function() {
		var id = $(this).attr("data-id");
		var $row = $(this).parent().parent();
		if (typeof id != 'undefined' && id != '') {
			showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
				if (!result.isConfirmed) {
					return;
				}
				$row.remove();
				delete_mould(id);
			});
			return;
		}
		$row.remove();
	});

	function delete_mould(id) {
		var url = site_url + "admin/model/add";
		$.ajax({
			type: 'get',
			url: site_url + "admin/settings/digital_twin/DigitaltwinController/deletemould/" + id,
			data: {
				id: id
			},
			success: function(data) {
				window.location.replace(url);
			}
		});
	}

	function functionDeleteRow(deleteId = "1") {
		var id = $(this).attr("data-id");
		var divRow = "#rowId_" + deleteId;
		if (typeof id != 'undefined' && id != '') {
			showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
				if (result.isConfirmed) {
					$(divRow).remove();
				}
			});
			return false;
		}
		$(divRow).remove();
	}
</script>

<script>
	//  Works even for dynamically created buttons
	$(document).on("click", "#qrcode-btn", function() {
		let offset_start = $(this).attr('rel');
		let page_limit   = $(this).attr('data-id');

		// console.log("QR Button clicked");
		// console.log("Offset:", offset_start, "Limit:", page_limit);

		// Example: open the PDF in a new tab
		var pdf_url = base_url + "admin/model/qr/pdf?offset=" + offset_start + "&limit=" + page_limit;

		// Select all checked checkboxes
		const checkedCheckboxes = Array.from(document.querySelectorAll('.rowCheckbox:checked'));

		// Map the checked checkboxes into an array of objects
		const selectedData = checkedCheckboxes.map(cb => ({
			mould_id: cb.getAttribute('rel') // `rel` attribute
		}));

		// Output the resulting array
		

		var mould_id = String(Array.from(document.querySelectorAll('.rowCheckbox:checked')).map(cb => cb.getAttribute('rel')));


		// console.log(mould_id);

		if (mould_id.length > 0) {
			var pdf_url = base_url + "admin/model/qr/pdf?mould_ids= " + mould_id;
		}else{
			// Example: open the PDF in a new tab
			var pdf_url = base_url + "admin/model/qr/pdf?offset=" + offset_start + "&limit=" + page_limit;
		}
		
		window.open(pdf_url);
	});

	$(document).ready(function() {
    
		// Handle the Check All functionality
		$(document).on('change', '.select-all-checkbox', function() {
			// Find the select element in the same table cell
			var $select = $(this).closest('td').find('.resource_id');
			
			if ($(this).is(':checked')) {
				// Select all options except the empty placeholder
				$select.find('option').prop('selected', true);
				$select.find('option[value=""]').prop('selected', false);
			} else {
				// Deselect all options
				$select.find('option').prop('selected', false);
			}
			
			// Trigger change for Select2 to refresh the UI
			$select.trigger('change');
		});

		// Optional: Uncheck the "Select All" box if a user manually deselects an item
		$(document).on('change', '.resource_id', function() {
			var $td = $(this).closest('td');
			var totalOptions = $(this).find('option[value!=""]').length;
			var selectedOptions = $(this).val() ? $(this).val().length : 0;
			
			if (selectedOptions < totalOptions) {
				$td.find('.select-all-checkbox').prop('checked', false);
			} else if (selectedOptions === totalOptions && totalOptions > 0) {
				$td.find('.select-all-checkbox').prop('checked', true);
			}
		});
	});

	function isActiveMultiplierAllowed(value, element) {
		var activeValue = Number(value);
		if (isNaN(activeValue) || activeValue <= 0) {
			return false;
		}
		var multiplierValue = Number($(element).closest("tr").find('input[name="no_of_cavities[]"]').val());
		if (!isNaN(multiplierValue) && multiplierValue > 0 && activeValue > multiplierValue) {
			return false;
		}
		return true;
	}

	function activeMultiplierErrorMessage(element) {
		var activeValue = Number($(element).val());
		if (isNaN(activeValue) || activeValue <= 0) {
			return "Active multiplier must be greater than 0.";
		}
		var multiplierValue = Number($(element).closest("tr").find('input[name="no_of_cavities[]"]').val());
		return "Active multiplier cannot be greater than multiplier (" + multiplierValue + ").";
	}

	function placeModelPlanError(error, element) {
		error.addClass("model-field-error");
		if (element.hasClass("resource_id")) {
			var $select2 = element.next(".select2");
			if ($select2.length) {
				error.insertAfter($select2);
				return;
			}
		}
		error.insertAfter(element);
	}

	function markModelPlanInvalid(element, errorClass, validClass) {
		if (element.type === "radio") {
			this.findByName(element.name).addClass(errorClass).removeClass(validClass);
		} else {
			$(element).addClass(errorClass).removeClass(validClass);
		}
		if ($(element).hasClass("resource_id")) {
			$(element).next(".select2").find(".select2-selection").addClass("model-field-invalid");
		}
	}

	function markModelPlanValid(element, errorClass, validClass) {
		if (element.type === "radio") {
			this.findByName(element.name).removeClass(errorClass).addClass(validClass);
		} else {
			$(element).removeClass(errorClass).addClass(validClass);
		}
		if ($(element).hasClass("resource_id")) {
			$(element).next(".select2").find(".select2-selection").removeClass("model-field-invalid");
		}
	}

	function shouldRecheckModelField($field) {
		return $field.hasClass("error") || $.trim($field.val()) !== "";
	}

	var modelPlanFieldSeq = 0;

	function ensureModelPlanFieldId(element) {
		if (!element || element.id) {
			return;
		}
		modelPlanFieldSeq += 1;
		element.id = "model_plan_field_" + modelPlanFieldSeq;
	}

	function assignModelPlanRowIds($row) {
		$row.find("input, select, textarea").each(function () {
			if (this.type === "hidden" || this.type === "file" || this.type === "checkbox") {
				return;
			}
			ensureModelPlanFieldId(this);
		});
	}

	function collectModelPlanElements() {
		var validator = this;
		var seen = {};
		return $(this.currentForm)
			.find("input, select, textarea, [contenteditable]")
			.not(":submit, :reset, :image, :disabled")
			.not(this.settings.ignore)
			.filter(function () {
				if (!this.name) {
					return false;
				}
				ensureModelPlanFieldId(this);
				var key = validator.idOrName(this);
				if (seen[key] || !validator.objectLength($(this).rules())) {
					return false;
				}
				seen[key] = true;
				return true;
			});
	}

	$(document).ready(function () {
		if (!$.fn.validate) {
			return;
		}
		$.validator.addMethod("activenotgreater", function (value, element) {
			if (this.optional(element)) {
				return true;
			}
			return isActiveMultiplierAllowed(value, element);
		}, function (params, element) {
			return activeMultiplierErrorMessage(element);
		});

		$("#sample_2 tbody tr").each(function () {
			assignModelPlanRowIds($(this));
		});

		var $form = $("#registerForm");
		var validator = $form.data("validator") || $form.validate();
		validator.settings.errorPlacement = placeModelPlanError;
		validator.settings.highlight = markModelPlanInvalid;
		validator.settings.unhighlight = markModelPlanValid;
		validator.elements = collectModelPlanElements;
	});

	$(document).on("input change", 'input[name="active_cavities[]"]', function () {
		ensureModelPlanFieldId(this);
		if (shouldRecheckModelField($(this))) {
			$(this).valid();
		}
	});

	$(document).on("input change", 'input[name="no_of_cavities[]"]', function () {
		var $active = $(this).closest("tr").find('input[name="active_cavities[]"]');
		ensureModelPlanFieldId($active.get(0));
		if ($.trim($active.val()) !== "") {
			$active.valid();
		}
	});

	$(document).on("change", ".resource_id", function () {
		var selected = $(this).val();
		if ($(this).hasClass("error") || (selected && selected.length)) {
			$(this).valid();
		}
	});
</script>


<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>