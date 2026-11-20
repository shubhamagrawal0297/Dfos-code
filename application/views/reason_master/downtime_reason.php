<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
$this->load->view("layout/header");
?>
<style type="text/css">
	.timePlan {
		background-color: #ebedf2 !important;
	}

	/* #samplenew_1>thead {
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
	} */
	.rowCheckbox {
		transform: scale(1.5); /* Increase size */
		margin: 5px; /* Add some spacing */
	}

	#btnDelete:disabled {
		opacity: 0.45;
		cursor: not-allowed;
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
	div.dt-buttons{
		right: 0 !important;
	}

	#samplenew_1 {
		width: 100% !important;
		table-layout: fixed;
	}
	#samplenew_1 th:nth-child(1),
	#samplenew_1 td:nth-child(1) { width: 18%; }
	#samplenew_1 th:nth-child(2),
	#samplenew_1 td:nth-child(2) { width: 24%; }
	#samplenew_1 th:nth-child(3),
	#samplenew_1 td:nth-child(3) { width: 24%; }
	#samplenew_1 th:nth-child(4),
	#samplenew_1 td:nth-child(4) { width: 28%; }
	#samplenew_1 th:nth-child(5),
	#samplenew_1 td:nth-child(5) { width: 6%; }
	#samplenew_1 td .form-control,
	#samplenew_1 .select2-container {
		width: 100% !important;
		max-width: 100%;
		box-sizing: border-box;
	}
	#samplenew_1 .select2-container {
		display: block;
	}
	#samplenew_1 .select2-container--default .select2-selection--single,
	#samplenew_1 .select2-container--default .select2-selection--multiple {
		position: relative;
	}
	#samplenew_1 .select2-container--default .select2-selection--single .select2-selection__rendered {
		display: block;
		width: 100%;
		box-sizing: border-box;
		padding-right: 2.2rem;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
	}
	#samplenew_1 .select2-container--default .select2-selection--multiple .select2-selection__rendered {
		width: 100%;
		box-sizing: border-box;
		padding-right: 2.2rem !important;
	}
	#registerForm .table-responsive {
		overflow-x: hidden;
	}
	#samplenew_1 .select2-container--default .select2-selection--multiple .select2-search--inline,
	#samplenew_1 .select2-container--default .select2-selection--multiple .select2-search__field {
		width: 100% !important;
		max-width: 100% !important;
		min-width: 0 !important;
	}
	#samplenew_1 .select2-container--default .select2-selection--multiple .select2-search__field {
		text-overflow: ellipsis;
	}
	#samplenew_1 .select2-container--default .select2-selection--single .select2-selection__arrow,
	#samplenew_1 .select2-container--default .select2-selection--multiple .select2-selection__arrow {
		position: absolute;
		top: 50%;
		right: 8px;
		left: auto;
		z-index: 2;
	}
	#samplenew_1 .rejection-select-all {
		display: block;
		margin: 8px 0 0;
	}
	#samplenew_1 .rejection-select-all label.m-checkbox {
		margin-bottom: 0 !important;
	}
	/* 9228 */

</style>
<div class="m-content">
	<?php $this->load->view('reason_master/master_header'); ?>
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" style="width:100%;">
					<h3 class="m-portlet__head-text">
						<span  style="float: left;margin-top:8px;" >Downtime Reason</span>
						<a href="<?=site_url();?>admin/reason/master/downtime/reason/csv_upload" class="btn btn-white hidden" style="float: right; background-color:rgb(248, 250, 252);"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</b></a>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/rejectionStore'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="reason_type" value="downtime">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="m-portlet__body table-responsive">
					<table id="samplenew_1" class="table table-bordered resourceTbl" style="width:100%;">
						<thead>
							<tr>
								<th>Reason</th>
								<th>Planned/Unplanned Downtime</th>
								<th>Module</th>
								<th>Resources</th>
								<th id="col-sm" class="text-center">Action</th>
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
										<select class="form-control m-input m-select2" id="planned_reason_1" name="planned_reason[1]" style="width: 100% !important;" >
											<option value="1" <?=!empty($edit_data) && $edit_data->planned_reason == 1 ? 'selected' : '';?> >Planned Downtime </option>
											<option value="0" <?=!empty($edit_data) && $edit_data->planned_reason == 0 ? 'selected' : '';?> >Unplanned Downtime </option>
										</select>
									</td>
									<td>
										<select class="form-control m-input m-select2 module-id" id="module_id_1" name="module_id[1]" onchange="functionModuleChange(this,1)" required style="width: 100% !important;" >
											<option value="">Select Module </option>
											<?php foreach ($module_list as $mkey => $mrow) : ?>
												<option value="<?=$mrow->module_id;?>" <?=!empty($edit_data) && $edit_data->module_id == $mrow->module_id ? 'selected' : '';?> ><?=$mrow->module_name;?></option>
											<?php endforeach ?>
										</select>
									</td>
									<td>
										<select class="form-control m-input m-select2 resource-id" id="resourced_id_1" name="resource_id[1][]" multiple required>
											<!-- <option value="">Select Location </option> -->
											<?php $updteids = !empty($edit_data->resource_ids) ? explode(",", $edit_data->resource_ids) : array(); ?>
											<?php foreach ($location_list as $key => $lrow) : ?>
												<option value="<?= $lrow->location_id; ?>" <?= in_array($lrow->location_id, $updteids) ? 'selected' : ''; ?>><?= $lrow->location_name; ?></option>
											<?php endforeach ?>
										</select>
										<div class="m-checkbox-inline rejection-select-all"><label class="m-checkbox m-checkbox--state-primary"><input type="checkbox" onchange="checkAllFunction(this,1)" id="checkAll" name="checkAll"> Select All<span></span></label></div>
									</td>
									<td id="col-sm" align="center">
										<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id="<?=(!empty($edit_data) ? $edit_data->id : '');?>">
									</td>
								</tr>
							<?php else : ?>
								<tr>
									<td>
										<input type="hidden" value="" name="id[1]">
										<input type="text" class="form-control m-input" value="" name="rejection_reason[1]" placeholder="Downtime Reason..." required >
									</td>
									<td>
										<select class="form-control m-input m-select2" id="planned_reason_1" name="planned_reason[1]" style="width: 100% !important;" >
											<option value="1" >Planned Downtime </option>
											<option value="0" selected >Unplanned Downtime </option>
										</select>
									</td>
									<td>
										<select class="form-control m-input m-select2 module-id" id="module_id_1" name="module_id[1]" onchange="functionModuleChange(this,1)" required style="width: 100% !important;" >
											<option value="">Select Module </option>
											<?php foreach ($module_list as $mkey => $mrow) : ?>
												<option value="<?=$mrow->module_id;?>"><?=$mrow->module_name;?></option>
											<?php endforeach ?>
										</select>
									</td>
									<td>
										<select class="form-control m-input m-select2 resource-id" id="resourced_id_1" name="resource_id[1][]" multiple required>
											<!-- <option value="">Select Location </option> -->
											<?php foreach ($location_list as $key => $lrow) : ?>
												<option value="<?= $lrow->location_id; ?>"><?= $lrow->location_name; ?></option>
											<?php endforeach ?>
										</select>
										<div class="m-checkbox-inline rejection-select-all"><label class="m-checkbox m-checkbox--state-primary"><input type="checkbox" onchange="checkAllFunction(this,1)" id="checkAll" name="checkAll"> Select All<span></span></label></div>
									</td>
									<td id="col-sm" align="center">
										<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id="">
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
							<div class="col-md-6">
								<button type="button" class="btn btn-add addNewKpiRow mb-2" id="btnAddUser" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
							</div>
                            <div class="col-md-6">
                                <button type="Submit" class="btn btn-success mb-2">Submit</button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/reason/master/downtime/reason/add');?>'" class="btn btn-secondary mb-2">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<!-- <div class="col-4 pl-0 hidden" style="display: flex; position: absolute; margin-left: calc(16vw); margin-top: -22px; z-index: 1;">
				<div>
                    <button type="button" class="btn btn-success btn-custom" id="btnDelete" style="padding: 9px 30px;">Delete</button>
                </div>
			</div> -->
			<table id="sample_1" class="table-bordered display hidden" style="width:100%">
				<thead>
					<tr>
						<th><input type="checkbox" class="checkAll rowCheckbox" rel="" /> Sr.No</th>
						<th title="Field #3">Downtime Reason</th>
						<th>Planned/Unplanned Downtime</th>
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
							if (!empty($rids)) {
								$location_name = $this->ThingsConnectModel->get_group_location_list($rids);
								$location_name = str_replace(',', ', ', $location_name);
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
									<!-- <a class="" href="<?= site_url('admin/reason/master/downtime-sub-reason/add/'); ?><?= $row->id; ?>" title="Add SubReason" ><i class="fa fa fa-tag deleteIcon control_icons"></i></a> -->

									<!-- <a href="<?= site_url('admin/reason/master/downtime/reason/add'); ?>?reason_id=<?= $row->id; ?>"><i class="flaticon-edit-1 editIcon control_icons" title="Edit"></i></a> -->


									<!-- <a class="" href="<?= site_url('admin/reason_master/ReasonMasterController/deleteRejectionReason/'); ?><?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a> -->

									<div class="dropdown">
										<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                			<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                            			</a>
						  				<div class="dropdown-menu dropdown-menu-right">
											<a class="dropdown-item mapUser" href="<?= site_url('admin/reason/master/downtime-sub-reason/add/'); ?><?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?&gt;" alt="Add SubReason"> Add SubReason </a>

											<a class="dropdown-item editSapBtn" href="<?= site_url('admin/reason/master/downtime/reason/add'); ?>?reason_id=<?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" style="width: 17px; height: 17px;"> Edit </a>
											<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="<?= site_url('admin/reason_master/ReasonMasterController/deleteRejectionReason/'); ?><?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>
						  				</div>
									</div>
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
    }

    .dataTables_filter label {
        width: 100%;
        display: flex !important;
        align-items: center;
    }

    .dataTables_filter input {
        width: 100% !important;
        margin-left: 10px !important;
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
}
</style>
<!-- @end -->
<script type="text/javascript">
	$("#planned_reason_1").select2();
	$(".resource-id").select2({
		placeholder: "Select Resources"
	});
	$(".module-id").select2();
	$('#sample_1').dataTable({
		order: [],
        dom: 'fBrtlip',
        scrollX: true,
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                    format: {
                        body: function(data, row, column, node) {
                            if (column === 3 || column === 4) {
                                // For columns 3 and 4, format the data as text
                                return '="' + data + '"';  // Excel formula to force text
                            }
                            return data;
                        }
                    }
                }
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
        //  Append the QR button once the table initializes
			$("div.dt-buttons").prepend(
				'<button type="button" class="btn btn-success btn-custom" id="btnDelete" style="padding: 9px 30px;" disabled>Delete</button>'
			);
		},
	});

	$("#btnDelete").on("click", function(){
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
			showDtConfirmSwal('Delete', 'Are you sure you want to delete the selected items?', 'Yes, Delete').then(function(result) {
				if (!result.isConfirmed) {
					return;
				}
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
			});
		} else {
			alert("Please select at least one checkbox.");
		}
	});

	function syncDowntimeDeleteButton() {
		var hasSelectedRow = $('#sample_1 tbody .rowCheckbox:checked').length > 0;
		$('#btnDelete').prop('disabled', !hasSelectedRow);
	}

	$(document).ready(function () {
		// When checkAll checkbox is clicked
		$('.checkAll').on('change', function () {
			// Check or uncheck all checkboxes based on the state of checkAll
			$('.rowCheckbox').prop('checked', $(this).prop('checked'));
			syncDowntimeDeleteButton();
		});

		// Optional: If any individual checkbox is unchecked, uncheck the checkAll checkbox
		$(document).on('change', '.rowCheckbox', function () {
			if (!$('.rowCheckbox:checked').length) {
				$('.checkAll').prop('checked', false);
			} else if ($('.rowCheckbox:checked').length === $('.rowCheckbox').length) {
				$('.checkAll').prop('checked', true);
			}
			syncDowntimeDeleteButton();
		});
		syncDowntimeDeleteButton();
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
		var row_html = '<tr><td><input type="hidden" value="" name="id[' + q_countar + ']"><input type="text" class="form-control m-input" value="" name="rejection_reason[' + q_countar + ']" placeholder="Downtime Reason..." required ></td><td><select class="form-control m-input m-select2" id="planned_reason_' + q_countar + '" name="planned_reason[' + q_countar + ']" ><option value="1" >Planned Downtime </option><option value="0" selected >Unplanned Downtime </option></select></td><td><select class="form-control m-input m-select2 module-id" id="' + moduleIdd + '" name="module_id[' + q_countar + ']" onchange="functionModuleChange(this,' + q_countar + ')" required ><option value="">Select Module </option><?php foreach ($module_list as $mkey => $mrow) : ?><option value="<?=$mrow->module_id;?>"><?=$mrow->module_name;?></option><?php endforeach ?></select></td><td><select class="form-control m-input m-select2 resource-id" id="resourced_id_' + q_countar + '" name="resource_id[' + q_countar + '][]" multiple required ><?php foreach ($location_list as $key => $lrow) : ?><option value="<?= $lrow->location_id; ?>"><?= $lrow->location_name; ?></option><?php endforeach ?></select><div class="m-checkbox-inline rejection-select-all"><label class="m-checkbox m-checkbox--state-primary"><input type="checkbox" id="checkAll" onchange="checkAllFunction(this,'+q_countar+')" name="checkAll"> Select All<span></span></label></div></td><td id="col-sm" align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id=""></td></tr>';
		$("#samplenew_1").append(row_html);
		$(".resource-id").select2({placeholder : 'Select Resources'});
		$("#" + moduleIdd).select2();
		$("#planned_reason_" + q_countar ).select2();
	});
	$("#samplenew_1").on('click', '.deleteRow', function() {
		var id = $(this).attr("data-id");
		var $row = $(this).parent().parent();
		if (typeof id != 'undefined' && id != '') {
			showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
				if (!result.isConfirmed) {
					return;
				}
				$row.remove();
				delete_kpi(id);
			});
			return;
		}
		$row.remove();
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
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>