<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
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

	/* // @shiv-shankar - UI change showing Delete as inactive until a table row is selected */
	#btnDelete:disabled {
		opacity: 0.45;
		cursor: not-allowed;
	}

	/* // @shiv-shankar - UI change highlighting invalid reason fields with the same red border used on the other forms */
	#registerForm .form-control.error,
	#registerForm select.error + .select2-container .select2-selection,
	#registerForm select.error + div.error + .select2-container .select2-selection,
	#registerForm select.error + label.error + .select2-container .select2-selection {
		border-color: #EF4444 !important;
		box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
	}

	#sample_2 {
		width: 100% !important;
		table-layout: fixed;
	}
	#sample_2 th:nth-child(1),
	#sample_2 td:nth-child(1) { width: 18%; }
	#sample_2 th:nth-child(2),
	#sample_2 td:nth-child(2) { width: 24%; }
	#sample_2 th:nth-child(3),
	#sample_2 td:nth-child(3) { width: 24%; }
	#sample_2 th:nth-child(4),
	#sample_2 td:nth-child(4) { width: 28%; }
	#sample_2 th:nth-child(5),
	#sample_2 td:nth-child(5) { width: 6%; }
	#sample_2 td .form-control,
	#sample_2 .select2-container {
		width: 100% !important;
		max-width: 100%;
		box-sizing: border-box;
	}
	#sample_2 .select2-container {
		display: block;
	}
	#sample_2 .select2-container--default .select2-selection--single,
	#sample_2 .select2-container--default .select2-selection--multiple {
		position: relative;
	}
	#sample_2 .select2-container--default .select2-selection--single .select2-selection__rendered {
		display: block;
		width: 100%;
		box-sizing: border-box;
		padding-right: 2.2rem;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
	}
	#sample_2 .select2-container--default .select2-selection--multiple .select2-selection__rendered {
		width: 100%;
		box-sizing: border-box;
		padding-right: 2.2rem !important;
	}
	#registerForm .table-responsive {
		overflow-x: hidden;
	}
	#sample_2 .select2-container--default .select2-selection--multiple .select2-search--inline,
	#sample_2 .select2-container--default .select2-selection--multiple .select2-search__field {
		width: 100% !important;
		max-width: 100% !important;
		min-width: 0 !important;
	}
	#sample_2 .select2-container--default .select2-selection--multiple .select2-search__field {
		text-overflow: ellipsis;
	}
	#sample_2 .select2-container--default .select2-selection--single .select2-selection__arrow,
	#sample_2 .select2-container--default .select2-selection--multiple .select2-selection__arrow {
		position: absolute;
		top: 50%;
		right: 8px;
		left: auto;
		z-index: 2;
	}
	#sample_2 .rejection-select-all {
		display: block;
		margin: 8px 0 0;
	}
	#sample_2 .rejection-select-all label.m-checkbox {
		margin-bottom: 0 !important;
	}

	@media (max-width: 991px) {
		#registerForm .table-responsive,
		#sample_2_wrapper {
			overflow: visible;
			width: 100%;
			max-width: 100%;
		}
		#sample_2,
		#sample_2 tbody,
		#sample_2 tr,
		#sample_2 td {
			display: block !important;
			width: 100% !important;
			max-width: 100% !important;
			box-sizing: border-box;
		}
		#sample_2 {
			table-layout: auto !important;
			border: 0 !important;
		}
		#sample_2 thead {
			display: none !important;
		}
		#sample_2 tr {
			margin: 0 0 12px;
			border: 1px solid #E1E2E9;
			border-radius: 8px;
			padding: 8px 8px 4px;
			background: #fff;
		}
		#sample_2 td {
			border: 0 !important;
			padding: 8px 4px !important;
			text-align: left !important;
		}
		#sample_2 td::before {
			display: block;
			margin-bottom: 6px;
			font-size: 13px;
			font-weight: 500;
			color: #2C2D33;
			white-space: normal;
		}
		#sample_2 td:nth-child(1)::before { content: "Reason"; }
		#sample_2 td:nth-child(2)::before { content: "Planned/Unplanned Rejection"; }
		#sample_2 td:nth-child(3)::before { content: "Module"; }
		#sample_2 td:nth-child(4)::before { content: "Resources"; }
		#sample_2 td:nth-child(5)::before { content: "Action"; }
		#sample_2 .select2-container--default .select2-selection--single,
		#sample_2 .select2-container--default .select2-selection--multiple {
			height: auto !important;
			min-height: 38px;
		}
		#sample_2 .select2-container--default .select2-selection--single .select2-selection__rendered,
		#sample_2 .select2-container--default .select2-selection--multiple .select2-selection__rendered {
			white-space: normal;
			text-overflow: unset;
			overflow: visible;
			line-height: 1.4;
		}
	}

</style>
<div class="m-content">
	<?php $this->load->view('reason_master/master_header'); ?>
	<?php $this->load->view("layout/flash_messages"); ?>
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" style="width:100%;">
					<h3 class="m-portlet__head-text">
						<span  style="float: left;margin-top:8px;" >Rejection Reason</span>
						<a href="<?=site_url();?>admin/reason/master/csv_upload" class="btn btn-white hidden" style="float: right;background-color:rgb(248, 250, 252);"><img src="<?=site_url();?>/assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</b></a>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/rejectionStore'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate data-trim-fields="rejection_reason">
				<input type="hidden" name="reason_type" value="rejection">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="m-portlet__body table-responsive">
					<table id="sample_2" class="table table-bordered resourceTbl" style="width:100%;">
						<thead>
							<tr>
								<th>Reason</th>
								<th>Planned/Unplanned Rejection</th>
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
										<input type="text" class="form-control m-input" value="<?= (!empty($edit_data) ? $edit_data->reason : ''); ?>" name="rejection_reason[1]" placeholder="Rejection Reason..." required >
									</td>
									<td>
										<select class="form-control m-input m-select2" id="planned_reason_1" name="planned_reason[1]" >
											<option value="1" <?=!empty($edit_data) && $edit_data->planned_reason == 1 ? 'selected' : '';?> >Planned Rejection </option>
											<option value="0" <?=!empty($edit_data) && $edit_data->planned_reason == 0 ? 'selected' : '';?> >Unplanned Rejection </option>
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
										<!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?= (!empty($edit_data) ? $edit_data->id : ''); ?>" data-rel="checkboxOptionTable"></i> -->

										<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id="<?=(!empty($edit_data) ? $edit_data->id : '');?>">
									</td>
								</tr>
							<?php else : ?>
								<tr>
									<td>
										<input type="hidden" value="" name="id[1]">
										<input type="text" class="form-control m-input" value="" name="rejection_reason[1]" placeholder="Rejection Reason..." required >
									</td>
									<td>
										<select class="form-control m-input m-select2" id="planned_reason_1" name="planned_reason[1]" >
											<option value="1" >Planned Rejection </option>
											<option value="0" selected >Unplanned Rejection </option>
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
										<div class="m-checkbox-inline rejection-select-all"><label class="m-checkbox m-checkbox--state-primary"><input type="checkbox" onchange="checkAllFunction(this,1)" id="checkAll" name="checkAll"> Select All<span></span></label></div>
									</td>
									<td id="col-sm" align="center">
										<!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i> -->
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
                                <button type="button" onclick="window.location.href='<?=site_url('admin/reason/master/');?>'" class="btn btn-secondary mb-2">Cancel</button>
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
						<th title="Field #3">Rejection Reason</th>
						<th>Planned/Unplanned Rejection</th>
						<th>Module</th>
						<th>Resources</th>
						<th>CreatedAt</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($result)) : $i = 0; ?>
						<?php foreach ($result as $key => $row) {
							$i++;
							$location_name = "";
							if (!empty($row->resource_ids)) {
								// $location_name = $row->resource_ids;
								$location_name = $this->ThingsConnectModel->get_group_location_list($row->resource_ids);
							}
							$module_name = $this->SitefunctionIot->get_data_by_id("modules","module_id",$row->module_id,"module_name")[0]->module_name ?? "";
						?>
							<tr>
								<td><input type="checkbox" class="rowCheckbox" rel="<?= $row->id; ?>" />  <?= $i; ?></td>
								<td><?= (!empty($row) ? $row->reason : ''); ?></td>
								<td><?=($row->planned_reason == 1 ? "Planned Rejection" : "Unplanned Rejection");?></td>
								<td><?=$module_name;?></td>
								<td><?= $location_name; ?></td>
								<td><?= date('d/m/Y h:i A', strtotime($row->created_at)); ?></td>
								<td>
									<div class="dropdown">
										<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                			<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                            			</a>
						  				<div class="dropdown-menu dropdown-menu-right">
											<a class="dropdown-item editSapBtn" href="<?= site_url('admin/reason/master'); ?>?reason_id=<?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" style="width: 17px; height: 17px;"> Edit </a>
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
	$(".resource-id").select2({
		placeholder: "Select Resources"
	});
	$("#planned_reason_1").select2();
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

		// Select all checked checkboxes
		const checkedCheckboxes = Array.from(document.querySelectorAll('.rowCheckbox:checked'));

		// Map the checked checkboxes into an array of objects
		const selectedData = checkedCheckboxes.map(cb => ({
			mould_id: cb.getAttribute('rel') // `rel` attribute
		}));

		// Output the resulting array
		

		var reason_id = String(Array.from(document.querySelectorAll('.rowCheckbox:checked')).map(cb => cb.getAttribute('rel')));

		
		// console.log(reason_id);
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
						window.location.replace(site_url + "admin/reason/master");
					}
				});
			});
		} else {
			alert("Please select at least one checkbox.");
		}
	});
	$('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
	
	// @shiv-shankar - UI change enabling Delete only when a rejection reason row is selected
	function syncReasonDeleteButton() {
		var hasSelectedRow = $('#sample_1 tbody .rowCheckbox:checked').length > 0;
		$('#btnDelete').prop('disabled', !hasSelectedRow);
	}

	$(document).ready(function () {
		// When checkAll checkbox is clicked
		$('.checkAll').on('change', function () {
			// Check or uncheck all checkboxes based on the state of checkAll
			$('.rowCheckbox').prop('checked', $(this).prop('checked'));
			syncReasonDeleteButton();
		});

		// Optional: If any individual checkbox is unchecked, uncheck the checkAll checkbox
		$(document).on('change', '.rowCheckbox', function () {
			if (!$('.rowCheckbox:checked').length) {
				$('.checkAll').prop('checked', false);
			} else if ($('.rowCheckbox:checked').length === $('.rowCheckbox').length) {
				$('.checkAll').prop('checked', true);
			}
			syncReasonDeleteButton();
		});
		syncReasonDeleteButton();
	});


	var q_countar = 1;
	$(".addNewKpiRow").click(function() {
		q_countar++;

		var moduleIdd = "module_id_"+q_countar;
		var row_html = '<tr><td><input type="hidden" value="" name="id[' + q_countar + ']"><input type="text" class="form-control m-input" value="" name="rejection_reason[' + q_countar + ']" placeholder="Rejection Reason..." required ></td><td><select class="form-control m-input" id="planned_reason_' + q_countar + '" name="planned_reason[' + q_countar + ']" ><option value="1" >Planned Downtime </option><option value="0" selected >Unplanned Downtime </option></select></td><td><select class="form-control m-input m-select2 module-id" id="' + moduleIdd + '" name="module_id[' + q_countar + ']" onchange="functionModuleChange(this,' + q_countar + ')" required ><option value="">Select Module </option><?php foreach ($module_list as $mkey => $mrow) : ?><option value="<?=$mrow->module_id;?>"><?=$mrow->module_name;?></option><?php endforeach ?></select></td><td><select class="form-control m-input m-select2 resource-id" id="resourced_id_' + q_countar + '" name="resource_id[' + q_countar + '][]" multiple required ><?php foreach ($location_list as $key => $lrow) : ?><option value="<?= $lrow->location_id; ?>"><?= $lrow->location_name; ?></option><?php endforeach ?></select><div class="m-checkbox-inline rejection-select-all"><label class="m-checkbox m-checkbox--state-primary"><input type="checkbox" id="checkAll" onchange="checkAllFunction(this,'+q_countar+')" name="checkAll"> Select All<span></span></label></div></td><td id="col-sm" align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id=""></td></tr>';


		$("#sample_2").append(row_html);
		$(".resource-id").select2({placeholder : 'Select Location'});
		$("#" + moduleIdd).select2();
		$("#planned_reason_" + q_countar).select2();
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
	var j = 1;
	$(".addNewRow").on("click", function() {
		j++;
		var rowHtml = '<div class="row col-md-12" id="rowId_' + j + '" ><div class="col-md-8"><div class="form-group"><input type="hidden" value="" name="id[]"><input type="text" class="form-control m-input" value="" name="rejection_reason[]" placeholder="Rejection Reason..." ></div></div><div class="col-md-2"><div class="form-group" style="display: flex;" ><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow(' + j + ')" data-id="" data-rel="checkboxOptionTable"></i></div></div></div>';
		$(".boxList").append(rowHtml);
	});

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