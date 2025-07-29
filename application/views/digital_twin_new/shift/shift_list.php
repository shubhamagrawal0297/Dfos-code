<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	.form-check-input {
		margin-left: 0;
	}
</style>
<div class="m-content">
	<a href="<?= site_url(); ?>/admin/module/list/controls/<?= $module_id ?>" class="btn btn-secondary mb-2 ml-0">BACK</a>
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption" style="display:inline-flex;margin-top: 20px;width: 100%;">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								SHIFT-LIST
							</h3>
						</div>
						<a href="javascript:void(0)" style="margin-left:auto;" class="btn btn-success btn-shift" rel="<?= $module_id; ?>">Add Shift</a>
					</div>
				</div>
				<div class="m-portlet__body table-responsive">
					<!--begin: Datatable -->
					<table id="sample_1" class="table table-bordered nowrap" style="width:100%">
						<thead>
							<tr>
								<th>
									ID
								</th>
								<th title="Field #2">
									ACTION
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
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($shift_list)) : ?>
								<?php foreach ($shift_list as $key => $row) :

								?>
									<tr>
										<td><?= $row->shift_id; ?></td>
										<td>
											<i rel="<?= $row->shift_id; ?>" class="flaticon-edit-1 editShiftBtn control_icons" title="Edit"></i>
											<i rel="<?= $row->shift_id; ?>" class="ml-2 fa fa-clock-o editShiftHour deleteIcon control_icons" title="Shift Dashboard Setting"></i>
											<a href="<?= site_url(); ?>/admin/digital-twin-new/shift-delete/<?= $row->shift_id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>
										</td>
										<td><?= $row->shift_name; ?></td>
										<td><?= $row->start_time; ?></td>
										<td><?= $row->end_time; ?></td>
										<td><?= $row->total_hours; ?></td>
										<td><?= $row->working_days ?? ''; ?></td>
									</tr>
								<?php endforeach ?>
							<?php endif; ?>
						</tbody>
					</table>
					<!--end: Datatable -->
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="ajax_data_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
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
  <div class="modal-dialog modal-lg" role="document" style="max-width: 999px;" >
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
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
	$('#datepicker_todate').datepicker({
		dateFormat: 'mm/dd/yyyy'
	});
	$('#sample_1').dataTable({
		order: [],
		dom: 'Bfrtip',
		buttons: [
			'excel'
		],
		"drawCallback": function(settings) {
			$(".company_status_change").bootstrapSwitch();
			$(".company_notification_change").bootstrapSwitch();
		},
		aoColumnDefs: [{
			bSortable: false,
			aTargets: [-1]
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
	$("#sample_1").on("click", ".editShiftBtn", function(e) {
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

	$("#sample_1").on("click", ".editShiftHour", function(){
	    var shift_id = $(this).attr("rel");
	    $.ajax({
	        type: 'get',
	        url: site_url+'admin/digital_twin_new/DigitalTwinNewShiftController/shiftHourEditView',
	        data:{shift_id:shift_id},
	        success:function(data){
	            $(".edit-shifthourdiv").html(data);
	            $('#shiftHourEditView').modal('toggle');
	        }
	    });
	});
</script>
<script>
	//vipin@20Feb2024
	function calculatehour() {
    var start_time  = $('#start_time').val();
    var end_time  = $('#end_time').val();
    var start_day_status = $("input[name='start_day_status']:checked").val();
    var end_day_status = $("input[name='end_day_status']:checked").val();
    var currentDate = moment().format("YYYY-MM-DD");
    var nextDate =  moment().add(1, 'days').format("YYYY-MM-DD");
    // var timeDiff = moment.duration(nextDate.diff(currentDate)).asHours()
    if(start_day_status == 0){
        var start_day = currentDate +' '+ start_time;
    }
    if(start_day_status == 1)
    {
        var start_day = nextDate+' '+start_time;
    }

    if(end_day_status == 0){
        var end_day = currentDate+' '+end_time;
    }
    if(end_day_status == 1)
    {
        var end_day = nextDate+' '+end_time;
    }

    var startDate = moment(start_day, "YYYY-MM-DD H:mm:ss");
  var endDate = moment(end_day, "YYYY-MM-DD H:mm:ss");

  // Calculate the time difference
  var duration = moment.duration(endDate.diff(startDate));
    // var hours = duration.asHours();
	var hours = duration.asHours();

    // Round to 2 decimal places
    var roundedHours = parseFloat(hours.toFixed(2));
    $('#total_hours').val(roundedHours);
    // total_hours

    // debugger;
    // console.log('test');
  }
</script>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>