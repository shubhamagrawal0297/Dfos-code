<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
	.editIcon,
	.deleteIcon,
	.qrcodeBtn {
		font-size: 16px !important;
		margin-left: 0px !important;
	}

	.action_btn {
		display: initial !important;
		background: rgba(239, 239, 239) !important;
	}

	.action_btn:hover {
		text-decoration: none;
	}
	.datepicker {
	    z-index: 1051 !important;
	}

</style>
<div class="m-content">
	<!-- #Maulik#15March2024 Add back button -->
	<a href="<?= site_url(); ?>admin/alarm/list" class="btn btn-secondary mb-2 ml-0">BACK</a>
	<!-- Modal -->
	<div class="modal fade" id="tagModal" role="dialog" style="display:none">
		<div class="modal-dialog">

			<!-- Modal content-->
			<div class="modal-content" style="margin-top: 150px;width: 1136px;margin-left: -242px;">
				<div class="modal-header">

					<h4 class="modal-title"><strong>Trigger Push Notification</strong></h4>
				</div>
				<div class="modal-body">

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>

		</div>
	</div>
	<!-- Modal -->

	<div class="m-portlet m-portlet--mobile">

		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" style="width:100%;">
					<div class="row">
						<div class="col-md-6">
							&nbsp;&nbsp;
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								IOT Alarms <?= (!empty($alarmData) && $alarmData->alarm_name != '' ? '/ ' . $alarmData->alarm_name : ''); ?> / Triggers
							</h3>
						</div>
						<div class="col-md-6 mt-3">
							<div class="datefilter row mb-3">
								<div class="col-md-9">
									<label>Date</label>
									<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
									<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="" />
									<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
										<i class="fa fa-calendar"></i>&nbsp;
										<span></span> <i class="fa fa-caret-down"></i>
									</div>
								</div>
								<div class="col-md-2 mt-2">
									<button class="btn default applydatefilter mt-4">Apply</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="m-portlet__body">
			<div class="form-group">
				<span class="btn btn-blueButton resetFilter">Reset</span>
				<div class="btn btn-blueButton multiClosure" style="float: right; margin-bottom: 10px;">Multiple Closure</div>
			</div>
			<div id="divFilter">
				<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
							<th>Action</th>
							<th width="20%">Alarm Name</th>
							<th>Parameter Name</th>
							<th>Parameter Value</th>
							<th>Parameter Type</th>

							<th>User Name</th>
							<!--<th>Email</th>-->
							<th>Date Time</th>
							<!--<th>Notification Title</th>-->
							<th>Notification</th>
							<th><input type="checkbox" name="alarmCheckboxAll"> All</th>
							<th>Closure Action</th>
						</tr>
					</thead>
					<tbody>
						<?php
						if ($result) {
							foreach ($result as $key => $value) {
								$chkClosure = $this->Sitefunction->getIdWiseData('alarm_closure', 'alarm_trigger_id', $value->id);
								// print_r($value); exit;	

						?>
								<tr>
									<td>
										<?php if ($chkClosure) {

											$audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits", array("alarm_notification_id" => $value->id, "alarm_type" => "alarm_audit"), "fvf_main_audit_id")[0] ?? "";
											$value->fvf_main_audit_id = $audit_data->fvf_main_audit_id ?? "";
										?>
											<?php if ($value->fvf_main_audit_id) : ?>
												<a href="<?= site_url(); ?>admin/web/formviaform/main/auditedform/detail/<?= $value->fvf_main_audit_id; ?>?alarm_id=<?=$value->alarm_id?>" class="btn action_btn">
													<i class="fa fa-eye" style="color: <?= ($chkClosure->closure_by) ? 'limegreen' : '#000' ?>" title="View"></i>
												</a>
											<?php else : ?>
												<a class="btn action_btn">
													<i class="fa fa-eye" style="color: <?= ($chkClosure->closure_by) ? 'limegreen' : '#000' ?>" title="View" <?php if ($chkClosure->closure_by) : ?>data-toggle="modal" data-target="#alarmClosureViewModal<?= $value->id ?>" <?php endif; ?>></i>
												</a>
											<?php endif; ?>
											<div class="modal fade" id="alarmClosureViewModal<?= $value->id ?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?= $value->id ?>">
												<div class="modal-dialog">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">
																Alarm Closure
															</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">
																	&times;
																</span>
															</button>
														</div>

														<div class="modal-body">
															<div class="addLimitDiv">
																<div class="row col-md-12">
																	<div class="form-group col-md-12">
																		<label for="min" class="form-label">
																			Remark
																		</label>
																		<textarea name="remark" class="form-control" rows="3"><?= $chkClosure->remark ?></textarea>
																	</div>
																	<div class="form-group col-md-6">
																		<label for="max" class="form-label">
																			Date
																		</label>
																		<div class='input-group date' id='datefilternew'>
																			<input type='text' class="form-control m-input" name="date" id="formdate" value="<?=(!empty($chkClosure->date) ? date('d-m-Y',strtotime($chkClosure->date)) : date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY"/>
																			<span class="input-group-addon">
																				<i class="la la-calendar"></i>
																			</span>
																		</div>

																		<!-- <input type="date" name="date" class="form-control" placeholder="Enter Date" value="<?= $chkClosure->date ?>" /> -->
																	</div>
																	<div class="form-group col-md-12">
																		<label for="control-limit-3" class="form-label">
																			Upload Image
																		</label>
																		<?php
																			$img_url = 'https://devn.dfos.co/app/uploads/alarmClosure/' . $chkClosure->image;
																		?>
																		<a href="javascript:void(0)">
																		<img src="<?= $img_url; ?>" onclick="showDetails('<?= $img_url ?>')" alt="" style="object-fit: contain; width: 150px; margin-top: 10px;" />
																		</a>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
														</div>
													</div>
												</div>
											</div>
										<?php } ?>
									</td>
									<td><?= $value->alarm_name; ?></td>
									<td><?= $value->tag_type; ?></td>
									<td><?= $value->tag_value; ?></td>
									<td><?= strtoupper($value->parameter_name); ?></td>

									<td><?= $value->user_name; ?></td>
									<!--<td><?= $value->email; ?></td>-->
									<td><?= $value->created_at; ?></td>
									<!--<td><?= $value->title; ?></td>-->
									<td><?= $value->description; ?></td>
									<td><?php if (!$chkClosure) { ?><input type="checkbox" name="alarmCheckbox" value="<?= $value->id ?>"><?php } ?></td>
									<td>
										<?php if (!$chkClosure) { ?>

											<!-- Alarm Closure -->

											<?php if ($value->closure_form_id) : 
												
        										set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
												
												?>

												<a href="<?= site_url(); ?>admin/web/formviaform/main/formfields/<?= $value->closure_form_id; ?>?closure_module_id=<?= $value->closure_module_id; ?>&alarm_notification_id=<?= $value->id; ?>&alarm_type=alarm_audit&alarm_id=<?=$alarm_id;?>" class="btn btn-primary">Alarm Closure</a>


											<?php else : ?>
												<button type="button" name="alarmClosure" class="btn btn-blueButton" data-toggle="modal" data-target="#alarmClosureModal<?= $value->id ?>">Alarm Closure</button>
											<?php endif; ?>

											<!-- end Alarm -->

											<!-- <button type="button" name="alarmClosure" class="btn btn-blueButton" data-toggle="modal" data-target="#alarmClosureModal<?= $value->id ?>">Alarm Closure</button> -->

											<div class="modal fade" id="alarmClosureModal<?= $value->id ?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?= $value->id ?>">
												<div class="modal-dialog">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">
																Alarm Closure
															</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">
																	&times;
																</span>
															</button>
														</div>
														<!-- <?= site_url(); ?>admin/computervision/ComputerVisionController/tagControlLimitStore -->
														<form name="closureForm" method="post" action="<?= site_url(); ?>admin/alarms/alarm/AlarmController/alarmClosure" enctype="multipart/form-data">

															<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

															<input type="hidden" name="id" value="<?= $value->id; ?>">
															<div class="modal-body">
																<div class="addLimitDiv">
																	<div class="row col-md-12">
																		<div class="form-group col-md-12">
																			<label for="min" class="form-label">
																				Remark
																			</label>
																			<textarea name="remark" class="form-control" required="" rows="3"></textarea>
																		</div>
																		<div class="form-group col-md-6">
																			<label for="max" class="form-label">
																				Date
																			</label>
																			<!-- <input type="date" name="date" class="form-control" placeholder="Enter Date" value="<?=date('d-m-Y');?>" required="" /> -->
																			<div class='input-group date' id='datefilternew1'>
																				<input type='text' class="form-control m-input" name="date" id="formdate" value="<?=(date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY"/>
																				<span class="input-group-addon">
																					<i class="la la-calendar"></i>
																				</span>
																			</div>
																		</div>
																		<div class="form-group col-md-12">
																			<label for="control-limit-3" class="form-label">
																				Upload Image
																			</label>
																			<input type="file" accept="image/*" name="alarmClosureImage" class="form-control" onchange="readImageUpload(this);" />
																			<img id="imagepreview" src="" alt="" />
																		</div>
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

										<?php } ?>
									</td>
								</tr>
						<?php
							}
						}
						?>
					</tbody>
				</table>
			</div>
			<div class="form-group text-left">
				<span class="btn btn-blueButton resetFilter">Reset</span>&nbsp;
				<!-- <a href="javascript:void(0)" class="btn btn-success btn_filter">Load More</a> -->
			</div>
		</div>

	</div>
</div>



<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/image_preview"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
	$('#sample_1').dataTable({
		dom: 'Bfrtip',
		order: [],
		buttons: [{
				extend: 'excel',
				text: 'Export to Excel'
			} //'excel'
		],
		"drawCallback": function(settings) {
			$(".checksheet_status_change").bootstrapSwitch();
		},
		aoColumnDefs: [{
			bSortable: false,
			aTargets: [0]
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
			"drawCallback": function(settings) {
				$(".checksheet_status_change").bootstrapSwitch();
			},
			aoColumnDefs: [{
				bSortable: false,
				aTargets: [0]
			}]
		});
	});
	
	$('#datefilternew1').datepicker({
    	format: 'dd-mm-yyyy',
    	todayBtn: "linked",
    	clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });

	$('#datefilternew').datepicker({
    	format: 'dd-mm-yyyy',
    	todayBtn: "linked",
    	clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });

	var start = moment().subtract(6, 'days'); //moment().subtract(29, 'days');	//To pass default one month
	var end = moment();

	function cb(start, end) {
		$('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
		console.log('start :' + start.format('MM/DD/YYYY'));
		console.log('end :' + end.format('MM/DD/YYYY'));

		$('#fromdate').attr('value', start.format('MM/DD/YYYY'));
		$('#todate').attr('value', end.format('MM/DD/YYYY'));
	}

	$('#datepicker_todate').daterangepicker({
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
</script>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type='text/javascript'>
	$(document).ready(function() {
		$('.notificationInfo').click(function() {
			var info_id = $(this).data('info_id');
			var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
			//alert("notificationInfo"+info_id);
			$.ajax({
				url: '<?php echo site_url("admin/alarms/alarm/AlarmController/infoModelPopupData"); ?>',
				type: 'GET',
				data: {
					info_id: info_id
				},
				success: function(response) {
					if (response != '') {
						$("#tagModal").modal({
							backdrop: false
						});
						$('.modal-body').html(response);
						$('#tagModal').modal('show');
						console.log(response);
					}

				}
			});
		});
	});
</script>

<script type="text/javascript">
	var resource_label = "<?= $dylabels->resource_label; ?>";
	$('#alarm_users').select2({
		placeholder: "Select User"
	});
	$('#parameter_id').select2({
		placeholder: "Select Paramter"
	});
	$('#location_id').select2({
		placeholder: "Select " + resource_label
	});
</script>
<script type="text/javascript">
	var parameter_id = "<?= isset($alarm_id) ? $edit_data->parameter_id : ''; ?>";

	$("#location_id").on("change", function(e) {
		var resource_id = $(this).val();
		if (resource_id) {
			getParameterList(resource_id);
		}
	}).trigger("change");

	function getParameterList(resource_id) {
		$.ajax({
			url: site_url + "admin/alarms/alarm/AlarmController/getParametersFromResource",
			type: 'GET',
			timeout: 20000,
			cache: false,
			data: {
				resource_id: resource_id
			},
			success: function(data) {
				$('#parameter_id').find('option').remove();
				if (data) {
					var data = JSON.parse(data);
					$.each(data, function(key, value) {
						$('#parameter_id').append($("<option></option>").attr("value", value.tag_id).text(value.tag_type));
					});
					/* edit code */
					if (typeof parameter_id != 'undefined') {
						$('#parameter_id option[value="' + parameter_id + '"]').attr("selected", "selected");
					}
					/* end */
				}
			},
			error: function(request, error) {
				$("#loading_ajax").hide();
				return;
			}
		});
	}
</script>

<script type="text/javascript">
	$(document).on('click', '.btn_filter', function() {
		var alarm_id = '<?php echo $this->uri->segment(4); ?>';
		$.ajax({
			type: 'GET',
			data: {
				alarm_id: alarm_id
			},
			timeout: 20000,
			cache: false,
			url: site_url + "admin/alarms/alarm/AlarmController/tableIotTriggerFilter",
			type: 'GET',
			success: function(data) {
				console.log(data);
				$('#divFilter').html(data);
				$('.btn_filter').hide();
			}
		});
	});

	$(document).on('click', '.resetFilter', function() {
		location.reload();
	});
</script>
<script type="text/javascript">
	$('.applydatefilter').on('click', function(e) {
		e.preventDefault();
		filterReport();
	});

	function filterReport() {
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var alarm_id = "<?= $alarm_id; ?>";
		$.ajax({
			type: 'GET',
			url: site_url + "admin/alarms/alarm/AlarmController/tableIotTriggerFilter",
			// url: site_url+"admin/alarms/alarm/AlarmController/sendMainNotificaitonListFilter",
			data: {
				alarm_id: alarm_id,
				fromdate: fromdate,
				todate: todate
			},
			success: function(data) {
				$("#divFilter").html(data);
			}
		});
	}

	$(document).on('click', '[name="alarmCheckboxAll"]', function() {
		if (this.checked) {
			$('[name="alarmCheckbox"]').prop('checked', true);
		} else {
			$('[name="alarmCheckbox"]').prop('checked', false);
		}

	});

	$(document).on('click', '.multiClosure', function() {
		var checkedValues = $('input[name="alarmCheckbox"]:checked').map(function() {
			return this.value;
		}).get();
		var alarmTriggerId = checkedValues.join(',');
		if (alarmTriggerId) {
			$.ajax({
				type: 'POST',
				url: site_url + "admin/alarms/alarm/AlarmController/alarmClosure",
				data: {
					id: alarmTriggerId
				},
				success: function(data) {
					window.location.reload();
				}
			});
		}
	});
</script>