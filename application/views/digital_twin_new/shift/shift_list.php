<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style>
	.dt-buttons {
		right: 0px !important;
	}

	.form-check-input {
		margin-left: 0;
	}

	.weekday-badge {
		display: inline-block;
		padding: 4px 11px;
		margin: 2px;
		border: 0.5px solid #BBC5CB;
		border-radius: 28px;
		background-color: #FAFBFF;
		font-size: 12px;
		color: #6E7079;
		text-transform: uppercase;
		text-align: center;
	}
	.top { display: flow-root; margin-top: -140px;}
	.middle { margin-top: 72px; padding: 20px; border-radius: 0px 0px 5px 5px; background-color: #fff; }
	table.dataTable.no-footer { border-bottom: none !important; }
	.resourceTbl2 th:nth-child(1), .resourceTbl2 td:nth-child(1) {
		border-left: 0px solid #E1E2E9 !important;
	}
	.resourceTbl2 th, .resourceTbl2 td {
		border-right: 0px solid #E1E2E9 !important; padding: 10px !important;
	}
</style>
<div class="m-content">

	<?php $this->load->view('module/module_new/module_header'); ?>
	<!-- <br> -->
	<?php $this->load->view('module/module_new/module_sub_header'); ?>
	<!-- <br> -->
	<!-- <a href="<?= site_url(); ?>/admin/module/list/controls/<?= $module_id ?>" class="btn btn-secondary mb-2 ml-0">BACK</a> -->
	<div class="m-portlet m-portlet--mobile ">
		<div class="m-portlet__head bg-white" style="margin-top: 75px; border-radius: 5px 5px 0px 0px;">
			<div class="m-portlet__head-caption" style="display:inline-flex;margin-top: 20px;width: 100%;">
				<div class="m-portlet__head-title">
					<span class="m-portlet__head-icon m--hide">
						<i class="la la-gear"></i>
					</span>
					<h3 class="m-portlet__head-text">
						SHIFT-LIST
					</h3>
				</div>
				<!-- <a href="javascript:void(0)" style="margin-left:auto;" class="btn btn-success btn-shift" rel="<?= $module_id; ?>">Add Shift</a> -->
			</div>
		</div>
		<div class="m-portlet m-portlet--mobile">
			<div class="m-portlet__body">
				<button type="button" class="btn btn-white btn-shift hidden" rel="<?= $module_id; ?>" style="position: absolute; right: 175px; z-index:1; padding: 12px 18px;"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;" alt="">Add Shift</button>
				<!--begin: Datatable -->
				<table id="sample_1" class="table table-bordered nowrap resourceTbl2" style="width:99.8%">
					<thead>
						<tr>
							<th>
								ID
							</th>

							<th title="Field #2">
								SHIFT NAME
							</th>
							<th title="Field #3">
								START TIME
							</th>
							<th>
								END TIME
							</th>
							<th>
								TOTAL HOURS
							</th>
							<th>
								WORKING DAYS
							</th>
							<th title="Field #2" class="text-center">
								ACTION
							</th>
						</tr>
					</thead>
					<tbody>
						<?php if (!empty($shift_list)) : ?>
							<?php foreach ($shift_list as $key => $row) :

							?>
								<tr>
									<td><?= $row->shift_id; ?></td>

									<td><?= $row->shift_name; ?></td>
									<td><?= $row->start_time; ?></td>
									<td><?= $row->end_time; ?></td>
									<td><?= $row->total_hours; ?></td>


									<td><?php
										$working_days = $row->working_days ?? '';
										if (!empty($working_days)) {
											$days = explode(',', $working_days);
											foreach ($days as $day) {
												echo '<span class="weekday-badge">' . strtoupper(substr(trim($day), 0, 3)) . '</span> ';
											}
										}
										?></td>

									<!-- <td>
										<i rel="<?= $row->shift_id; ?>" class="flaticon-edit-1 editShiftBtn control_icons" title="Edit"></i>
										<i rel="<?= $row->shift_id; ?>" class="ml-2 fa fa-clock-o editShiftHour deleteIcon control_icons" title="Shift Dashboard Setting"></i>
										<a href="<?= site_url(); ?>/admin/digital-twin-new/shift-delete/<?= $row->shift_id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>
									</td> -->


									<td class="text-center">
										<div class="dropdown">
											<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
												<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px" alt="More actions">
											</a>
											<div class="dropdown-menu dropdown-menu-right">

												<!-- Edit Shift -->
												<a class="dropdown-item editShiftBtn" href="javascript:void(0);" rel="<?= $row->shift_id; ?>">
													<img src="<?= site_url(); ?>assets/image_used/edit.svg" alt="Edit"> Edit
												</a>

												<!-- Shift Dashboard Setting -->
												<a class="dropdown-item editShiftHour" href="javascript:void(0);" rel="<?= $row->shift_id; ?>">
													<img src="<?= site_url(); ?>assets/image_used/clock.svg" alt="Dashboard"> Dashboard
												</a>

												<!-- Delete Shift -->
												<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="<?= site_url(); ?>/admin/digital-twin-new/shift-delete/<?= $row->shift_id; ?>">
													<img src="<?= site_url(); ?>assets/image_used/Delete.svg" alt="Delete" class="deleteIcon ml-0"> Delete
												</a>

											</div>
										</div>
									</td>



								</tr>
							<?php endforeach ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
			<!--end: Datatable -->
		</div>
	</div>

</div>
<div class="modal fade" id="ajax_data_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document" style="max-width: 600px;">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">
					Shift Add/Edit
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="ajax_data_div">

				</div>
			</div>
		</div>
	</div>
</div>
<!-- Shift Hours model -->
<div class="modal fade" id="shiftHourEditView" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document" style="max-width: 1280px;">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					Shift Hours
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="edit-shifthourdiv"></div>
			</div>
		</div>
	</div>
</div>
<!-- end shift hours model -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<style type="text/css">
	#shiftHourEditView.show {
		position: fixed !important;
		top: 0 !important;
		right: 0 !important;
		bottom: 0 !important;
		left: 0 !important;
		width: 100% !important;
		padding-left: 0 !important;
		padding-right: 0 !important;
	}
	#shiftHourEditView.show .modal-dialog {
		width: 1280px !important;
		max-width: calc(100vw - 32px) !important;
		margin-top: 7% !important;
		margin-right: auto !important;
		margin-bottom: 1.75rem !important;
		margin-left: auto !important;
		min-height: 0 !important;
		height: auto !important;
		display: block !important;
		transform: none !important;
		left: auto !important;
		right: auto !important;
	}
	#shiftHourEditView.show .modal-content {
		margin: 0 !important;
	}
</style>
<script type="text/javascript">
	function placeShiftHourModalOnBody(modal) {
		if (modal && modal.parentNode !== document.body) {
			document.body.appendChild(modal);
		}
	}
	$(document).on('show.bs.modal', '#shiftHourEditView', function () {
		placeShiftHourModalOnBody(this);
	});
</script>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
	$('#datepicker_todate').datepicker({
		dateFormat: 'mm/dd/yyyy'
	});
	$('#sample_1').dataTable({
		"bSort": false,
		"ordering": false,
		order: [],
		dom: '<"top"fB><"middle"rt><"bottom"lip>', //'fBrtlip',
		buttons: [{
			extend: 'excelHtml5',
			text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;" alt=""> EXCEL',
			titleAttr: 'Excel',
			exportOptions: {
				columns: ':not(:last-child)', // Export all columns except the last one (Action column)
			}
		}, ],
		"language": {
			"search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;" alt="">',
			"searchPlaceholder": "Search",
			"lengthMenu": '_MENU_ items per page',
			"info": '_START_ - _END_ of _TOTAL_ items',
		},
		"drawCallback": function(settings) {
			$(".company_status_change").bootstrapSwitch(); // optional toggle activation
		},
		aoColumnDefs: [{
			bSortable: false,
			aTargets: [-1] // Disable sorting for the last column (commonly action buttons)
		}]
	});

	$(document).on("click", ".btn-shift", function(e) {
		e.preventDefault();
		var module_id = $(this).attr('rel');
		if (module_id) {
			$.ajax({
				type: 'get',
				url: site_url + 'admin/digital_twin_new/DigitalTwinNewShiftController/updateShift',
				data: {
					module_id: module_id
				},
				success: function(response) {
					$(".ajax_data_div").html(response);
					$('#ajax_data_modal').modal('toggle');
				}
			});
		}
	});
	$(document).on("click", ".editShiftBtn", function(e) {
		e.preventDefault();
		var shift_id = $(this).attr("rel");
		addEditShift(shift_id);
	});

	function addEditShift(shift_id = null) {
		var module_id = "<?= $module_id; ?>";
		$.ajax({
			type: 'get',
			url: site_url + 'admin/digital_twin_new/DigitalTwinNewShiftController/updateShift',
			data: {
				shift_id: shift_id,
				module_id: module_id
			},
			success: function(response) {
				$(".ajax_data_div").html(response);
				$('#ajax_data_modal').modal('toggle');
			}
		});
	}

	$(document).on("click", ".editShiftHour", function() {
		var shift_id = $(this).attr("rel");

		$.ajax({
			type: 'get',
			url: site_url + 'admin/digital_twin_new/DigitalTwinNewShiftController/shiftHourEditView',
			data: {
				shift_id: shift_id
			},
			success: function(data) {
				$(".edit-shifthourdiv").html(data);
				placeShiftHourModalOnBody(document.getElementById('shiftHourEditView'));
				$('#shiftHourEditView').modal('toggle');
			}
		});
	});
</script>
<script>
	//vipin@20Feb2024
	function calculatehour() {
		var start_time = $('#start_time').val();
		var end_time = $('#end_time').val();
		var start_day_status = $("select[name='start_day_status']").val();
		var end_day_status = $("select[name='end_day_status']").val();
		var currentDate = moment().format("YYYY-MM-DD");
		var nextDate = moment().add(1, 'days').format("YYYY-MM-DD");
		// var timeDiff = moment.duration(nextDate.diff(currentDate)).asHours()
		if (start_day_status == 0) {
			var start_day = currentDate + ' ' + start_time;
		}
		if (start_day_status == 1) {
			var start_day = nextDate + ' ' + start_time;
		}

		if (end_day_status == 0) {
			var end_day = currentDate + ' ' + end_time;
		}
		if (end_day_status == 1) {
			var end_day = nextDate + ' ' + end_time;
		}
		console.log('start_time', start_time);
		console.log('end_time', end_time);
		console.log('start_day_status', start_day_status);
		console.log('end_day_status', end_day_status);
		console.log('start_day', start_day);
		console.log('end_day', end_day);
		var startDate = moment(start_day, "YYYY-MM-DD H:mm:ss");
		var endDate = moment(end_day, "YYYY-MM-DD H:mm:ss");
		
		// Calculate the time difference
		var duration = moment.duration(endDate.diff(startDate));
		var hours = duration.asHours();

		// var hours = duration.asHours();

    	// Round to 2 decimal places
    	var roundedHours = parseFloat(hours.toFixed(2));

		if(start_day_status == '' || end_day_status == '') {
			hours = 0;
			$('#total_hours').val(hours);
		} else {
			//hours = hours.toFixed(2); // Round to 2 decimal places
			$('#total_hours').val(roundedHours);
		}
		//$('#total_hours').val(hours);
		// total_hours

		// debugger;
		// console.log('test');
	}
</script>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
