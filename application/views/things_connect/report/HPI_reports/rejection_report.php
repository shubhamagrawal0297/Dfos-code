<?php 
	$this->load->view("layout/header");
	$cl_date = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"date");
    $cl_shift = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"shift");
    $cl_hour = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"hour");
    $cl_machine_name = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"machine_name");
    $cl_production = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"production");
    $cl_model = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"model");
    $cl_rejection_qty = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_qty");
	$cl_rejection_reasons = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_reasons");
	$cl_rejection_weight = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_weight");
	$cl_station_master = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"station_master");
	$cl_rework_trial_qty = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rework_trial_qty");
	$cl_rejection_action = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_action");
	$cl_remark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"remark");
?>

<style type="text/css">
    .buttons-excel {
        margin-left: 10px;
    }

    th {
        text-transform: uppercase;
    }

    .control_icons {
        cursor: pointer;
    }

    .resourceOperatorBtn {
        font-size: 20px;
    }

    table#sample_1 > thead th#actionCol{
        max-width: 550px;
        min-width: 100px;
    }
    table#sample_1 > thead th#mxwidcol{
        max-width: 350px;
        min-width: 150px;
    }
    /* table#sample_1 > tbody td{ */
        /* max-width: 350px; */
        /* min-width: 50px; */
    /* } */

    /* CSS to make the header sticky and scrollable */
    .dataTables_wrapper {
        position: relative;
    }
    .dataTables_scroll {
        position: relative;
        overflow: auto;
    }
    .dataTables_scrollHead {
        /* position: sticky; */
        position: static!important; 
        top: 0;
        z-index: 9999;
        /* background-color: white;  */
    }
    .dataTables_scrollBody {
        overflow: auto;
        max-height: 450px; /* Adjust as needed */
    }

    .dataTable > thead{
        background: rgb(17, 28, 49) !important;
        color: white;
    }

	div.modal-lg{
		max-width: 1150px !important;
	}
	.modal-content, .modal-content-preview{
		margin-left: auto !important;
	}

</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                    	<?=(!empty($report_data) && $report_data->report_name != '' ? $report_data->report_name : 'Rejection Report');?>
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
                <div class="col-md-2">
					<div class="form-group">
						<label>Planning Type</label>
						<select class="form-control m-input" name="planning_type" id="planning_type" >
							<option value="">All</option>
							<option value="1">Planning Active</option>
							<option value="2">Planning InActive</option>
						</select>
					</div>
				</div>
				<div class="col-md-3">
					<label>Date</label>
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input" name="resource_id[]" id="resource_id" multiple>
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($machine_array) && is_array($machine_array) && in_array($l_row->location_id,$machine_array) ? "selected" : ($machine_id == $l_row->location_id ? "selected" : ""));?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
						<label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label>
					</div>
				</div>
				<div class="col-md-2">
					<label>Shift</label>
					<select class="form-control m-input" name="shift" id="shift">
						<option value=""> -- All Shift -- </option>
						<?php if(!empty($shift_list)) : ?>
							<?php foreach ($shift_list as $skey => $s_row)  : ?>
								<option value="<?=($s_row->shift_name);?>" ><?=($s_row->shift_name);?>(<?=(date('h:i a',strtotime($s_row->start_time)));?> - <?=(date('h:i a',strtotime($s_row->end_time)));?>)</option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div>
				<div class="col-md-1 mt-2">
					<div class="form-group mt-4">
						<button class="btn default applydatefilter ml-4">Apply</button>
					</div>
				</div>
			</div>
			<div class=" pt-0">
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="table-responsive">
					<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>
								<th>Action</th>
								<?php if($cl_date->is_display): ?>
									<th id="mxwidcol"><?=$cl_date->columnName;?></th>	
								<?php endif;?>
								<?php if($cl_shift->is_display): ?>
                                	<th><?=$cl_shift->columnName;?></th>
								<?php endif;?>
								<?php if($cl_hour->is_display): ?>
									<th id="mxwidcol"><?=$cl_hour->columnName;?></th>
								<?php endif;?>
								<?php if($cl_machine_name->is_display): ?>
									<th id="mxwidcol"><?=$cl_machine_name->columnName;?></th>
								<?php endif;?>
								<?php if($cl_model->is_display): ?>
									<th id="mxwidcol"><?=$cl_model->columnName;?></th>
								<?php endif;?>
								<?php if($cl_production->is_display): ?>
									<th align="right"><?=$cl_production->columnName;?></th>
								<?php endif;?>
								<?php if($cl_rejection_qty->is_display): ?>
									<th align="right"><?=$cl_rejection_qty->columnName;?></th>
								<?php endif;?>
								<?php if($cl_rejection_reasons->is_display): ?>
									<th><?=$cl_rejection_reasons->columnName;?></th>
								<?php endif;?>
								<?php if($cl_rejection_weight->is_display): ?>
									<th><?=$cl_rejection_weight->columnName;?></th>
								<?php endif;?>
								<?php if($cl_station_master->is_display): ?>
									<th><?=$cl_station_master->columnName;?></th>
								<?php endif;?>
								<?php if($cl_rework_trial_qty->is_display): ?>
									<th><?=$cl_rework_trial_qty->columnName;?></th>
								<?php endif;?>
								<?php if($cl_remark->is_display): ?>
									<th><?=$cl_remark->columnName;?></th>
								<?php endif;?>
							</tr>
						</thead>
						<tfoot>
							<tr>
								<th>Total</th> 
								<?php if($cl_date->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_shift->is_display): ?>
									<th></th> 
								<?php endif;?>
								<?php if($cl_hour->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_machine_name->is_display): ?>
									<th></th> 
								<?php endif;?>
								<?php if($cl_model->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_production->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_rejection_qty->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_rejection_reasons->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_rejection_weight->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_station_master->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_rework_trial_qty->is_display): ?>
									<th></th>
								<?php endif;?>
								<?php if($cl_remark->is_display): ?>
									<th></th>
								<?php endif;?>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- downtime reason model -->
<div class="modal fade" id="editModalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Hourly Rejection Entry
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="rejection_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<!-- end -->
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<!-- @Nilesh@24012025 date-range-filter apply -->
<script>
    // Set default start and end dates to the last 7 days
    // var start = moment().set('hour', 0).set('minute', 0); // 7 days ago at midnight
    // var end = moment().set('hour', 23).set('minute', 59); // Today at 11:59 PM

	var start = moment("<?=$fromdate;?>", "YYYY-MM-DD").set('hour', 0).set('minute', 0); // Specific start date
	var end = moment("<?=$todate;?>", "YYYY-MM-DD").set('hour', 23).set('minute', 59); // Specific end date

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
    }
    $('#datepicker_todate').daterangepicker({
        format: 'dd-mm-yyyy',
        changeMonth: true,
        changeYear: true,
        alwaysShowCalendars: true,
        startDate: start, // Set default start date
        endDate: end, // Set default end date
        maxDate: moment(), // Ensure future dates are not selectable
        minDate: moment().subtract(1, 'year'), // Example: limit date range to the past year
        autoUpdateInput: false,
        locale: {
            cancelLabel: 'Clear'
        },
    }, cb);

    // Call the callback to set the initial display
    cb(start, end);

</script>
<!-- end -->
<script type="text/javascript">
	$("#resource_id").select2({placeholder:"Select Resources"});
	$("#shift").select2();
	$("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#resource_id > option").prop("selected", "selected");
            $("#resource_id").trigger("change");
	    }else{
	    	$("#resource_id").val('').change();
	    }
	});
</script>
<script type="text/javascript">

	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		    ajaxTableLoad();
	});

	$(document).ready(function() {
        ajaxTableLoad();
    });
	
	function ajaxTableLoad(is_filter = null) {
        var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate').val();
		var resource_id = $("#resource_id").val();
		var shift = $("#shift").find("option:selected").val();
		var planning_type = $("#planning_type").find("option:selected").val();
        $('#sample_1').DataTable().destroy();
        $('#sample_1').dataTable({
            scrollY: '500px', /* Adjust as needed */
            scrollX: true,
            scrollCollapse: true,
            order: [],
            dom: 'lBfrtip',
            scrollX: true,
            buttons: [
                'excel',
					{
                    text: 'Custom Excel', // <-- NEW BUTTON TEXT
                    className: 'btn-custom-2', // <-- NEW CUSTOM CLASS
                    id: 'newCustomButtonExcel', // <-- NEW ID
                    action: function (e, dt, node, config) {
                        // --- Custom Excel Download Logic ---
						var downloadUrl = site_url + 'admin/things_connect/ThingsConnectReportController/RejectionExcel'; 

						var fromdate = $('input[name=fromdate').val();
						var todate = $('input[name=todate').val();
						var resource_id = $("#resource_id").val();
						var shift = $("#shift").find("option:selected").val();

						// 2. Construct the parameters object
						var params = {
							fromdate: fromdate,
							todate: todate,
							resource_id: resource_id,
							shift: shift
						};
						
						// Convert the parameters object to a URL-encoded string (using jQuery.param)
						var queryString = $.param(params);

						// 3. Trigger the file download by creating a temporary link
						var link = document.createElement('a');
						link.href = downloadUrl + '?' + queryString;
						link.target = '_blank'; // Optional: opens download in a new tab

						// Append and click the link to force download
						document.body.appendChild(link);
						link.click();
						
						// Clean up
						document.body.removeChild(link);

						// Optional feedback
						// alert('Custom Excel download initiated. Check your downloads folder.');
                    }
                }
            ],
            pageLength: 50,
			paging: true,     // Enable pagination
            "lengthMenu": [50, 100, 200, 500, 1000, 1500, 2000, 3000],
            // pageLength: -1,
            // paging: false,
            "drawCallback": function(settings) {
                /* $(".resource_status").bootstrapSwitch();
                 $(".batch_status").bootstrapSwitch();
                 $(".location_compatibility").bootstrapSwitch();*/
            },
            // "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/things-connect/rejection-report-filter',
                'data': function(data) {
                    data.fromdate = fromdate,
					data.todate = todate,
					data.resource_id = resource_id,
					data.shift = shift,
					data.planning_type = planning_type
                }
            },
            'columns': [
				{
                    data: null,
					orderable: false,
					searchable: false,
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if (detail.machine_id && detail.actual_production > 0 && detail.plan_production > 0) {
							html_action += `<a class="btn action_btn editModal" rel="${detail.shift_date}" data-id="${detail.actual_production}" data-id1="${detail.model_id}" data-id2="${detail.hours}" data-id3="${detail.machine_id}" href="javascript:void(0)" title="Add Rejection" ><i class="flaticon-edit-1"></i></a>`;
                        }
                        return html_action;
                    },
                },
				<?php if($cl_date->is_display): ?> {data: 'shift_date'}, <?php endif;?>
				<?php if($cl_shift->is_display): ?> {data: 'shift'}, <?php endif;?>
                <?php if($cl_hour->is_display): ?> {data: 'hours'}, <?php endif;?>
				<?php if($cl_machine_name->is_display): ?> {data: 'machine_name'}, <?php endif;?>
				<?php if($cl_model->is_display): ?> {data: 'model_name'}, <?php endif;?>
				<?php if($cl_production->is_display): ?>{data: 'actual_production',className: 'text-right'}, <?php endif;?>
				<?php if($cl_rejection_qty->is_display): ?> {data: 'rejection_qty',className: 'text-right'}, <?php endif;?>
				<?php if($cl_rejection_reasons->is_display): ?> {data: 'rejection_reason',className: 'text-right'}, <?php endif;?>
				<?php if($cl_rejection_weight->is_display): ?> {data: 'rejection_weight',className: 'text-right'}, <?php endif;?>
				<?php if($cl_station_master->is_display): ?> {data: 'station_master'}, <?php endif;?>
				<?php if($cl_rework_trial_qty->is_display): ?> {data: 'rework_trial_qty'}, <?php endif;?>
				<?php if($cl_remark->is_display): ?> {data: 'remark'} <?php endif;?>
                
            ],
			"footerCallback": function(row, data, start, end, display) {

				var api = this.api();
				
				// Helper function to format numbers
				var intVal = function(i) {
					return typeof i === 'string' ?
						i.replace(/[\$,]/g, '') * 1 :
						typeof i === 'number' ?
						i : 0;
				};

				// sum function
				var samVal = function(columnIndex) {
					var total = api
						.column(columnIndex)
						.data()
						.reduce(function(a, b) {
							return intVal(a) + intVal(b);
						}, 0);

					return total;
				};
				// end

				// Update the footer with the total values
				api.columns().every(function(index) {
					var data = api.column(index).data().toArray(); // convert to JS array

					var isNumeric = data.every(function(val) {
						return val !== null && val !== "" && !isNaN(intVal(val));
					});

					if(index == 0){
						$(api.column(index).footer()).html('Total');
					}else{
						if (isNumeric) {
							$(api.column(index).footer()).html(samVal(index).toFixed(2));
						} else {
							$(api.column(index).footer()).html('');
						}
					}
				});
			}
        });
    }

	// rejection insert model 
	$("#sample_1").on("click", ".editModal", function(){
		var machine_ids = $("#resource_id").val();
		// var fromdate = $('input[name=formdate').val();

		var filterFrom = $('input[name=fromdate').val();
		var filterTo = $('input[name=todate').val();

		var fromdate = $(this).attr("rel");
		var production = $(this).attr("data-id");
		var model_id = $(this).attr("data-id1");
		var hours = $(this).attr("data-id2");
		var resource_id = $(this).attr("data-id3");
		$.ajax({
			type: 'get',
			url: site_url+'admin/things_connect/ThingsConnectReportController/rejectionAdd',
			data:{resource_id:resource_id,hours:hours,model_id:model_id,fromdate:fromdate,production:production,machine_ids:machine_ids,filterFrom:filterFrom,filterTo:filterTo},   
			success:function(data){
			$(".rejection_div").html(data);
				$('#editModalData').modal('toggle');
			}
		});
  	});
</script>