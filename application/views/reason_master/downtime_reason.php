<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
$this->load->view("layout/header");
?>
<style type="text/css">
	.timePlan {
		background-color: #ebedf2 !important;
	}

	#samplenew_1>thead {
		border: 0;
		background: rgb(17, 28, 49) !important;
		color: white;
		vertical-align: middle;
	}

	#samplenew_1 thead th {
		max-width: 750px !important;
		min-width: 250px !important;
		white-space: normal;
	}

	#samplenew_1 tbody td {
		max-width: 750px !important;
		min-width: 250px !important;
		white-space: normal;
	}

	#samplenew_1 thead th#col-sm {
		max-width: 750px !important;
		min-width: 50px !important;
		white-space: normal;
	}

	#samplenew_1 tbody td#col-sm {
		max-width: 750px !important;
		min-width: 50px !important;
		white-space: normal;
	}
	.rowCheckbox {
		transform: scale(1.5); /* Increase size */
		margin: 5px; /* Add some spacing */
	}

	#sample_1 thead th{
		max-width: 750px !important;
		min-width: 150px !important;
		white-space: normal;
	}
	#sample_1 tbody td{
		max-width: 750px !important;
		min-width: 150px !important;
		white-space: normal;
	}

</style>
<div class="m-content">
	<?php $this->load->view('reason_master/master_header'); ?>
	<!-- <div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title" style="width:100%;">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								<a class="btn btn-blueButton" href="<?= site_url('admin/reason/master') ?>">Rejection Reason</a>
								<a class="btn btn-success" href="<?= site_url('admin/reason/master/downtime/reason/add') ?>">Downtime Reason</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/station/master/add') ?>"><?= $stationMasterDynamicLabel ?></a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/model/add') ?>">Add Model Planning</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/model/interlock-mapping') ?>">Interlock Mapping</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/department/master/add') ?>">Department Master</a>
							</h3>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div> -->
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title" style="width:100%;">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								<span  style="float: left;margin-top:8px;" >Downtime Reason</span>
								<a href="<?=site_url('admin/reason/master/downtime/reason/csv_upload');?>" class="btn" style="float: right;"><b><img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px">Bulk Upload</b></a>
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/rejectionStore'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="reason_type" value="downtime">
					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="m-portlet__body">
						<table id="samplenew_1" class="table table-bordered display table-responsive">
							<thead>
								<tr>
									<th>Reason</th>
									<th>Planned/Unplanned DOWNTIME</th>
									<th>Module</th>
									<th>Resources</th>
									<th id="col-sm">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($edit_data)) : ?>
									<tr>
										<td>
											<input type="hidden" value="<?= (!empty($edit_data) ? $edit_data->id : ''); ?>" name="id[1]">
											<input type="text" class="form-control m-input" value="<?= (!empty($edit_data) ? $edit_data->reason : ''); ?>" name="rejection_reason[1]" placeholder="Downtime Reason..." required >
										</td>
										<td>
											<select class="form-control m-input" id="planned_reason_1" name="planned_reason[1]" >
												<option value="1" <?=!empty($edit_data) && $edit_data->planned_reason == 1 ? 'selected' : '';?> >Planned Downtime </option>
												<option value="0" <?=!empty($edit_data) && $edit_data->planned_reason == 0 ? 'selected' : '';?> >Unplanned Downtime </option>
											</select>
										</td>
										<td>
											<select class="form-control m-input m-select2 module-id" id="module_id_1" name="module_id[1]" onchange="functionModuleChange(this,1)" required >
												<option value="">Select Module </option>
												<?php foreach ($module_list as $mkey => $mrow) : ?>
													<option value="<?=$mrow->module_id;?>" <?=!empty($edit_data) && $edit_data->module_id == $mrow->module_id ? 'selected' : '';?> ><?=$mrow->module_name;?></option>
												<?php endforeach ?>
											</select>
										</td>
										<td>
											<select class="form-control m-input m-select2 resource-id" id="resourced_id_1" name="resource_id[1][]" multiple required >
												<!-- <option value="">Select Location </option> -->
												<?php $updteids = !empty($edit_data->resource_ids) ? explode(",", $edit_data->resource_ids) : array(); ?>
												<?php foreach ($location_list as $key => $lrow) : ?>
													<option value="<?= $lrow->location_id; ?>" <?= in_array($lrow->location_id, $updteids) ? 'selected' : ''; ?>><?= $lrow->location_name; ?></option>
												<?php endforeach ?>
											</select>
											<label><input type="checkbox" onchange="checkAllFunction(this,1)" id="checkAll" name="checkAll"> Select All</label>
										</td>
										<td id="col-sm">
											<i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?= (!empty($edit_data) ? $edit_data->id : ''); ?>" data-rel="checkboxOptionTable"></i>
										</td>
									</tr>
								<?php else : ?>
									<tr>
										<td>
											<input type="hidden" value="" name="id[1]">
											<input type="text" class="form-control m-input" value="" name="rejection_reason[1]" placeholder="Downtime Reason..." required >
										</td>
										<td>
											<select class="form-control m-input" id="planned_reason_1" name="planned_reason[1]" >
												<option value="1" >Planned Downtime </option>
												<option value="0" selected >Unplanned Downtime </option>
											</select>
										</td>
										<td>
											<select class="form-control m-input m-select2 module-id" id="module_id_1" name="module_id[1]" onchange="functionModuleChange(this,1)" required >
												<option value="">Select Module </option>
												<?php foreach ($module_list as $mkey => $mrow) : ?>
													<option value="<?=$mrow->module_id;?>"><?=$mrow->module_name;?></option>
												<?php endforeach ?>
											</select>
										</td>
										<td>
											<select class="form-control m-input m-select2 resource-id" id="resourced_id_1" name="resource_id[1][]" multiple required >
												<!-- <option value="">Select Location </option> -->
												<?php foreach ($location_list as $key => $lrow) : ?>
													<option value="<?= $lrow->location_id; ?>"><?= $lrow->location_name; ?></option>
												<?php endforeach ?>
											</select>
											<label><input type="checkbox" onchange="checkAllFunction(this,1)" id="checkAll" name="checkAll"> Select All</label>
										</td>
										<td id="col-sm">
											<i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i>
										</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
						<!-- <div class="row">
							<div class="row col-md-12">
								<div class="col-md-8"><label>Reason</label></div>
								<div class="col-md-2"><label>Action</label></div>
							</div>
							<div class="boxList" style="width:100%;" >
								<div class="row col-md-12" id="rowId_1">
									<div class="col-md-8">
										<div class="form-group">
											<input type="hidden" value="<?= (!empty($edit_data) ? $edit_data->id : ''); ?>" name="id[]">
											<input type="text" class="form-control m-input" value="<?= (!empty($edit_data) ? $edit_data->reason : ''); ?>" name="rejection_reason[]" placeholder="Downtime Reason..." >
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group" style="display: flex;" >
											<i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('1')" data-id="" data-rel="checkboxOptionTable"></i>
										</div>
									</div>
								</div>
							</div>
						</div> -->
						<div class="row">
							<div class="col-8 text-left">
								<!-- <strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong> -->
								<strong style="text-decoration: underline;cursor: pointer;" class="addNewKpiRow" data-rel="checkboxOptionTable">Add New Value</strong>
							</div>
							<div class="col-4 text-right">
								<button type="Submit" class="btn btn-success">
									Submit
								</button>
								<!-- <a href="<?= site_url(); ?>admin/digital/twin?machine=2" class="btn btn-secondary"> Cancel</a> -->
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body table-responsive">
			<!--begin: Datatable -->
			<table id="sample_1" class=" table-bordered display nowrap " style="width:100%">
				<thead>
					<tr>
						<th><input type="checkbox" class="checkAll rowCheckbox" rel="" /> Sr.No</th>
						<th title="Field #3">Downtime Reason</th>
						<th>Planned/Unplanned DOWNTIME</th>
						<th>Module</th>
						<th>Resources</th>
						<th>CreatedAt</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($result)) : $i = 0; ?>
						<?php foreach ($result as $key => $row) {
							$rids = !empty($row->resource_ids) ? $row->resource_ids : 0;
							$location_name = "";
							if(!empty($rids)){
								$location_name = $this->ThingsConnectModel->get_group_location_list($rids);
							}
							$module_name = $this->SitefunctionIot->get_data_by_id("modules","module_id",$row->module_id,"module_name")[0]->module_name ?? "";
							$i++;
						?>
							<tr>
								<td><input type="checkbox" class="rowCheckbox" rel="<?= $row->id; ?>" />  <?= $i; ?></td>
								<td><?= (!empty($row) ? $row->reason : ''); ?></td>
								<td><?=($row->planned_reason == 1 ? "Planned Downtime" : "Unplanned Downtime");?></td>
								<td><?=$module_name;?></td>
								<td><?= $location_name; ?></td>
								<td><?= date("d/m/Y H:i:s", strtotime($row->created_at)); ?></td>
								<td>
									<a class="" href="<?= site_url('admin/reason/master/downtime-sub-reason/add/'); ?><?= $row->id; ?>" title="Add SubReason" ><i class="fa fa fa-tag deleteIcon control_icons"></i></a>

									<a href="<?= site_url('admin/reason/master/downtime/reason/add'); ?>?reason_id=<?= $row->id; ?>"><i class="flaticon-edit-1 editIcon control_icons" title="Edit"></i></a>

									<!-- <a href="<?= site_url('admin/reason/master/downtime-sub-reason/add/'); ?><?= $row->id; ?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a> -->

									<a class="" href="<?= site_url('admin/reason_master/ReasonMasterController/deleteRejectionReason/'); ?><?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>
								</td>
							</tr>
						<?php } ?>
					<?php endif; ?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
	$(".resource-id").select2({
		placeholder: "Select Resources"
	});
	$(".module-id").select2();
	$('#sample_1').dataTable({
		order: [],
		dom: 'Bfrtip',
		buttons: 
		[
			'excel',
			{
				text: 'Delete', // Text for the custom button
				className: 'btn-custom', // Add a custom class for styling
				id: 'updateButton',
				action: function (e, dt, node, config) {
					// Define what happens when the button is clicked

					// Select all checked checkboxes
					const checkedCheckboxes = Array.from(document.querySelectorAll('.rowCheckbox:checked'));

					// Map the checked checkboxes into an array of objects
					const selectedData = checkedCheckboxes.map(cb => ({
						mould_id: cb.getAttribute('rel') // `rel` attribute
					}));

					// Output the resulting array
					

					var reason_id = String(Array.from(document.querySelectorAll('.rowCheckbox:checked')).map(cb => cb.getAttribute('rel')));
					if (reason_id.length > 0) {
						$.ajax({
							type: 'get',
							url: site_url + "admin/reason_master/ReasonMasterController/deleteMultiReason",
							data: {
								reason_id: reason_id
							},
							success: function(data) {
								window.location.replace(site_url + "admin/reason/master/downtime/reason/add");
							}
						});
					} else {
						alert("Please select at least one checkbox.");
					}

				}
			}
		],
		aoColumnDefs: [
		{
            "bSortable": false,  // Disable sorting
            "aTargets": [0]      // Target the first column (index 0)
        },{
			bSortable: false,
			aTargets: [-1]
		}]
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

	$('#samplenew_1').dataTable({
		"paging": false,
		"ordering": false,
		"info": false,
		"searching": false
	});
	var q_countar = 1;
	$(".addNewKpiRow").click(function() {
		q_countar++;
		var moduleIdd = "module_id_"+q_countar;
		var row_html = '<tr><td><input type="hidden" value="" name="id[' + q_countar + ']"><input type="text" class="form-control m-input" value="" name="rejection_reason[' + q_countar + ']" placeholder="Downtime Reason..." required ></td><td><select class="form-control m-input" id="planned_reason_1" name="planned_reason[' + q_countar + ']" ><option value="1" >Planned Downtime </option><option value="0" selected >Unplanned Downtime </option></select></td><td><select class="form-control m-input m-select2 module-id" id="' + moduleIdd + '" name="module_id[' + q_countar + ']" onchange="functionModuleChange(this,' + q_countar + ')" required ><option value="">Select Module </option><?php foreach ($module_list as $mkey => $mrow) : ?><option value="<?=$mrow->module_id;?>"><?=$mrow->module_name;?></option><?php endforeach ?></select></td><td><select class="form-control m-input m-select2 resource-id" id="resourced_id_' + q_countar + '" name="resource_id[' + q_countar + '][]" multiple required ><?php foreach ($location_list as $key => $lrow) : ?><option value="<?= $lrow->location_id; ?>"><?= $lrow->location_name; ?></option><?php endforeach ?></select><label><input type="checkbox" id="checkAll" onchange="checkAllFunction(this,'+q_countar+')" name="checkAll"> Select All</label></td><td id="col-sm"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
		$("#samplenew_1").append(row_html);
		$(".resource-id").select2({placeholder : 'Select Location'});
		$("#" + moduleIdd).select2();
	});
	$("#samplenew_1").on('click', '.remove_kpi', function() {
		var id = $(this).attr("data-id");
		if (typeof id != 'undefined' && id != '') {
			var confirm_action = confirm("Are you sure to delete!");
			if (confirm_action == true) {
				$(this).parent().parent().remove();
				delete_kpi(id);
			} else {
				return false;
			}
		} else {
			$(this).parent().parent().remove();
		}
	});

	function delete_kpi(id) {
		$.ajax({
			type: 'get',
			url: site_url + "admin/reason_master/ReasonMasterController/deletedReason",
			data: {
				id: id
			},
			success: function(data) {

			}
		});
	}
	function checkAllFunction(object,indexCount = 1){
		// alert(indexCount);
		var resourceId = "#resourced_id_"+indexCount;
		if($(object).prop('checked') == true ){
	        $(resourceId+" > option").prop("selected", "selected");
            $(resourceId).trigger("change");
	    }else{
	    	$(resourceId).val('').change();
	    }
	}
</script>
<!-- @Nilesh@26062024##module wise resources show -->
<script>
	function functionModuleChange(obj,counter){

		var module_id = $(obj).find("option:selected").val();
		var resourceId = "#resourced_id_"+counter;
		// alert(resourceId);
		if(module_id > 0){
			$(resourceId).empty();
			// $(resourceId).append("<option value=''>Select Resource </option>");
			$.ajax({
				type: 'get',
				url: site_url + "admin/reason_master/ReasonMasterController/getLocationList",
				data: {
					module_id: module_id
				},
				success: function(data) {
					// console.log(data);
					if(JSON.parse(data) !== undefined){
						$.each(JSON.parse(data), function(key, value) {
							$(resourceId).append("<option value=\""+ value.location_id + "\" >" + value.location_name+ "</option>");
						});
					}
				}
			});
		}
		
	}
</script>
<!-- end -->

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>