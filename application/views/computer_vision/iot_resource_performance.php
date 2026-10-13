<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();

$this->load->view("layout/header"); ?>

<style type="text/css">
	.Pending {
		color: orange;
	}

	.Approved {
		color: green;
	}

	.Rejected {
		color: red;
	}

	.moduleButton {
		margin-right: 10px;
		background: #f4f5f8;
		color: #000;
	}

	.moduleButtonActive {
		background: #5867dd;
		border-color: #5867dd;
		color: #fff;
	}

	.editableCol {
		display: none;
		float: left;
		margin-right: 10px;
	}

	span.editableCol input {
		width: 60px;
	}

	.colEdit,
	.targetEDit {
		margin-top: 5px;
		float: right;
		cursor: pointer;
	}

	span.actualVal {
		margin-right: 10px;
		width: 60px;
		display: block;
		float: left;
	}
</style>
<div class="m-content">
	<!-- #Maulik#20-03-2024 -->
	<a href="<?= site_url() ?>admin/audit/myaudit/list" class="btn btn-secondary mb-2 ml-0">BACK</a>
	<!-- Counter -->
	<div class="m-portlet m-portlet--mobile">
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Activity / <?= (!empty($resource) && $resource->location_name != '' ? $resource->location_name . ' /' : ''); ?> IOT Performance
					</h3>
				</div>
			</div>
			<?php if (isset($plc_dashboard_counter) && count($plc_dashboard_counter) > 0) : ?>
				<div class="row">
					<div class="col-md-12">
						<button class="btn btn-blueButton counterManualData mt-4" data-toggle="modal" data-target="#manualData" data-rel="counter" style="float: right;">Add manual Hour</button>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-3">
					<label>Date</label>
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="" />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
						<i class="fa fa-calendar"></i>&nbsp;
						<span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
				<div class="col-md-2 mt-2">
					<button class="btn default applyCounterDatefilter mt-4">Apply</button>
				</div>
			</div>
			<div id="filter_div">

			</div>
			<!--end: Datatable -->
		</div>
	</div>

	<!-- Analog -->
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Activity / <?= (!empty($resource) && $resource->location_name != '' ? $resource->location_name . ' /' : ''); ?> IOT SPC
					</h3>
				</div>
			</div>
			<?php if (isset($plc_dashboard_analog) && count($plc_dashboard_analog) > 0) : ?>
				<div class="row">
					<div class="col-md-12">
						<button class="btn btn-blueButton analogManualData mt-4" data-toggle="modal" data-target="#manualData" data-rel="analog" style="float: right;">Add manual Hour</button>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-3">
					<label>Date</label>
					<input class="form-control form-control-inline" size="16" type="hidden" name="afromdate" id="afromdate" value="" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="atodate" id="atodate" value="" />
					<div id="adatepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
						<i class="fa fa-calendar"></i>&nbsp;
						<span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
				<div class="col-md-2 mt-2">
					<button class="btn default applyAnalogDatefilter mt-4">Apply</button>
				</div>
			</div>

			<div id="afilter_div">

			</div>
			<!--end: Datatable -->
		</div>
	</div>


	<!-- Common Modal -->
	<div class="modal fade" id="manualData" tabindex="-1" role="dialog" aria-hidden="true" data-rel="">
		<div class="modal-dialog" style="max-width: 800px !important;">
			<div class="modal-content">
				<form name="limitForm" method="post" action="<?= site_url(); ?>admin/computervision/ComputerVisionController/manualHourDataStore">

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<div class="modal-header">
						<h5 class="modal-title">
							Add Limit
						</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">
								&times;
							</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="row col-md-12">
								<input type="hidden" name="location_id" value="<?= $resource_id ?>">
								<div class="form-group col-md-6">
									<label for="shift_date" class="form-label">
										Date
									</label>
									<input type="date" name="shift_date" class="form-control" placeholder="Enter Date" value="" required="" />
								</div>
								<div class="form-group col-md-6">
									<label for="upper_limit" class="form-label">
										Hour (in 24hour)
									</label>
									<input type="number" name="shift_hour" min="0" class="form-control" placeholder="Enter Hour" value="" required="" />
								</div>
								<div class="form-group col-md-6">
									<label for="limit_count" class="form-label">
										limit count (number of value above limit set)
									</label>
									<input type="number" min="0" name="limit_count" class="form-control" placeholder="Limit count" value="" />
								</div>
								<div class="form-group col-md-6">
									<label for="total_count" class="form-label">
										total count
									</label>
									<input type="number" min="0" name="total_count" class="form-control" placeholder="Total count" value="" />
								</div>
								<div class="form-group col-md-6">
									<label for="Target" class="form-label">
										Target
									</label>
									<input type="number" min="0" name="Target" class="form-control" placeholder="Enter Target" value="" />
								</div>
								<div class="form-group col-md-6">

								</div>
								<?php
								if (isset($plc_dashboard_counter) && $plc_dashboard_counter != '') {
									foreach ($plc_dashboard_counter as $ckey => $cvalue) {
										$columnName = 'tag' . $cvalue->tag_type;
										$column = 'tag' . $cvalue->tag_id;
										$field = '<input type="text" name="' . $column . '" value="" class="form-control" />';

										if ($cvalue->field_type == 'integer') {
											$field = '<input type="number" name="' . $column . '" min="1" oninput="this.value=(parseInt(this.value)||1)" value="" class="form-control" />';
										}

										if ($cvalue->field_type == 'decimal') {
											$field = '<input type="number" name="' . $column . '" min="1" step="any" value="" class="form-control" />';
										}

										echo $edit = '<div class="form-group col-md-6 counterShow">
														<label for="' . $columnName . '" class="form-label">
															' . $columnName . '
														</label>
														' . $field . '
													</div>';
									}
								}

								if (isset($plc_dashboard_analog) && $plc_dashboard_analog != '') {
									foreach ($plc_dashboard_analog as $akey => $avalue) {
										$columnName = 'tag' . $avalue->tag_type;

										$filename_min = 'tag' . $avalue->tag_id . '_min';
										$filename_max = 'tag' . $avalue->tag_id . '_max';
										$filename_avg = 'tag' . $avalue->tag_id . '_avg';

										$edit = '<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_min" class="form-label">
															' . $columnName . '_min
														</label>
														<input type="text" name="' . $filename_min . '" value="" class="form-control" />
													</div>
													<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_max" class="form-label">
															' . $columnName . '_max
														</label>
														<input type="text" name="' . $filename_max . '" value="" class="form-control" />
													</div>
													<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_avg" class="form-label">
															' . $columnName . '_avg
														</label>
														<input type="text" name="' . $filename_avg . '" value="" class="form-control" />
													</div>';

										if ($avalue->field_type == 'integer') {
											$edit = '<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_min" class="form-label">
															' . $columnName . '_min
														</label>
														<input type="number" name="' . $filename_min . '" min="1" oninput="this.value=(parseInt(this.value)||1)" value="" class="form-control" />
													</div>
													<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_max" class="form-label">
															' . $columnName . '_max
														</label>
														<input type="number" name="' . $filename_max . '" min="1" oninput="this.value=(parseInt(this.value)||1)" value="" class="form-control" />
													</div>
													<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_avg" class="form-label">
															' . $columnName . '_avg
														</label>
														<input type="number" name="' . $filename_avg . '" min="1" oninput="this.value=(parseInt(this.value)||1)" value="" class="form-control" />
													</div>';
										}

										if ($avalue->field_type == 'decimal') {
											$edit = '<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_min" class="form-label">
															' . $columnName . '_min
														</label>
														<input type="number" name="' . $filename_min . '" min="1" step="any" value="" class="form-control" />
													</div>
													<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_max" class="form-label">
															' . $columnName . '_max
														</label>
														<input type="number" name="' . $filename_max . '" min="1" step="any" value="" class="form-control" />
													</div>
													<div class="form-group col-md-6 analogShow">
														<label for="' . $columnName . '_avg" class="form-label">
															' . $columnName . '_avg
														</label>
														<input type="number" name="' . $filename_avg . '" min="1" step="any" value="" class="form-control" />
													</div>';
										}
										echo $edit;
									}
								}
								?>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="Submit" class="btn btn-success">Submit</button>
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- End Modal -->


</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
	//$('#datepicker_fromdate').datepicker();
	//$('#datepicker_todate').datepicker();

	var start = moment().set('hour', 0).set('minute', 0); //moment().subtract(29, 'days');	//To pass default one month
	var end = moment().set('hour', 23);

	function cb(start, end) {
		$('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
		// console.log('start :'+start.format('MM/DD/YYYY HH'));
		// console.log('end :'+end.format('MM/DD/YYYY HH'));

		$('#fromdate').attr('value', start.format('MM/DD/YYYY'));
		$('#todate').attr('value', end.format('MM/DD/YYYY'));
	}

	$('#datepicker_todate').daterangepicker({
		//timePicker: true,
		//timePicker24Hour: true,
		//timePickerSeconds: false,
		//timePickerIncrement:30,
		format: 'dd-mm-yyyy',
		alwaysShowCalendars: true,
		startDate: start,
		endDate: end,
		autoUpdateInput: false,
		locale: {
			cancelLabel: 'Clear'
		},
		ranges: {
			'Today': [moment(), moment()],
			'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
			'Last 7 Days': [moment().subtract(6, 'days'), moment()],
			'Last 30 Days': [moment().subtract(29, 'days'), moment()],
			'This Month': [moment().startOf('month'), moment().endOf('month')],
			'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
		}
	}, cb);

	cb(start, end);

	//analog
	function acb(start, end) {
		$('#adatepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
		console.log('start :' + start.format('MM/DD/YYYY HH'));
		console.log('end :' + end.format('MM/DD/YYYY HH'));

		$('#afromdate').attr('value', start.format('MM/DD/YYYY'));
		$('#atodate').attr('value', end.format('MM/DD/YYYY'));
	}

	$('#adatepicker_todate').daterangepicker({
		//timePicker: true,
		//timePicker24Hour: true,
		//timePickerSeconds: false,
		//timePickerIncrement:30,
		format: 'dd-mm-yyyy',
		alwaysShowCalendars: true,
		startDate: start,
		endDate: end,
		autoUpdateInput: false,
		locale: {
			cancelLabel: 'Clear'
		},
		ranges: {
			'Today': [moment(), moment()],
			'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
			'Last 7 Days': [moment().subtract(6, 'days'), moment()],
			'Last 30 Days': [moment().subtract(29, 'days'), moment()],
			'This Month': [moment().startOf('month'), moment().endOf('month')],
			'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
		}
	}, acb);
	acb(start, end);

	$('#sample_1, #sample_2').dataTable({
		dom: 'Bfrtip',
		order: [],
		buttons: [{
				extend: 'excel',
				text: 'Export to Excel'
			} //'excel'
		],
		aoColumnDefs: [{
			bSortable: false,
			aTargets: [-1]
		}]
	});
	$(document).on('click', '.resetFilter', function() {
		$('#sample_1').DataTable().destroy();

		$("#sample_1").DataTable({
			dom: 'Bfrtip',
			order: [],
			buttons: [{
					extend: 'excel',
					text: 'Export to Excel'
				} //'excel'
			],
			aoColumnDefs: [{
				bSortable: false,
				aTargets: [-1]
			}]
		});
	});

	$(document).on('click', '.analogManualData, .counterManualData', function() {
		//$('#manualData').trigger('click');
		if ($(this).attr('data-rel') == 'analog') {
			$('.analogShow').show();
			$('.counterShow').hide();
			$('.counterShow').find('input').prop('disabled', true);
			$('.analogShow').find('input').prop('disabled', false);
		}

		if ($(this).attr('data-rel') == 'counter') {
			$('.counterShow').show();
			$('.analogShow').hide();
			$('.analogShow').find('input').prop('disabled', true);
			$('.counterShow').find('input').prop('disabled', false);
		}
	});

	// $(document).on('click', '.close', function(){
	// 	$('#manualData').hide();
	// });

	/*$(document).on('click', 'td', function(e){ 
    	 var container = $(".colEdit");

	    // if the target of the click isn't the container nor a descendant of the container
	    if (!container.is(e.target)) 
	    {
	        $('.editableCol').hide();
    		$('.actualVal').show();
    		$(this).parent('td').find('.editableCol').show();
	    }
    });*/

	$(document).on('click', '.colEdit, .targetEDit', function() {
		$('.editableCol').hide();
		$('.actualVal').show();
		$(this).parent('td').find('.actualVal').hide();
		$(this).parent('td').find('.editableCol').show();
	});

	$(document).on('change', '.editableCol select', function() {
		var value = $(this).val();
		var col = $(this).parent('.editableCol').attr('data-col');
		var id = $(this).parent('.editableCol').attr('data-rel');

		editManualData(col, id, value);
	});

	$(document).on('keypress', '.editableCol input', function(event) {

		var keycode = (event.keyCode ? event.keyCode : event.which);

		if (keycode == '13') {
			var value = $(this).val();
			var col = $(this).parent().attr('data-col');

			var id = $(this).parent().attr('data-rel');

			//$(this).parent().find('.actualVal').show();
			editManualData(col, id, value);
		}

		//9=TAB 27=ESC
		if (keycode == '9' || keycode == '27') {
			$('.editableCol').hide();
			$('.actualVal').show();
		}
	});

	function editManualData(col, id, val) {
		$('[data-rel="' + id + '"]').parent('td.' + col).find('.actualVal').text(val);

		var resource_id = '<?= $resource_id; ?>';

		$.ajax({
			type: 'GET',
			data: {
				'resource_id': resource_id,
				'column': col,
				'id': id,
				'value': val
			},
			url: site_url + "admin/computervision/ComputerVisionController/editManualDataTagDashboard",
			success: function(data) {
				console.log(data);
				$('.editableCol').hide();
				$('.actualVal').show();
			}
		});
	}

	$('document').ready(function() {
		// alert("htest-----");
		filterCounterReport();
		filterAnalogReport();
	});
	$('.applyCounterDatefilter').on('click', function(e) {
		e.preventDefault();
		filterCounterReport();
	});

	function filterCounterReport() {
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var resource_id = '<?= $resource_id ?>';
		$.ajax({
			type: 'GET',
			url: site_url + "admin/computervision/ComputerVisionController/iotResourcePerformanceFilter",
			data: {
				fromdate: fromdate,
				todate: todate,
				resource_id: resource_id
			},
			success: function(data) {
				$("#filter_div").html(data);
			}
		});
	}

	$('.applyAnalogDatefilter').on('click', function(e) {
		e.preventDefault();
		filterAnalogReport();
	});

	function filterAnalogReport() {
		var fromdate = $('input[name=afromdate').val();
		var todate = $('input[name=atodate]').val();
		var resource_id = '<?= $resource_id ?>';
		$.ajax({
			type: 'GET',
			url: site_url + "admin/computervision/ComputerVisionController/iotResourceSPCFilter",
			data: {
				fromdate: fromdate,
				todate: todate,
				resource_id: resource_id
			},
			success: function(data) {
				$("#afilter_div").html(data);
			}
		});
	}
</script>