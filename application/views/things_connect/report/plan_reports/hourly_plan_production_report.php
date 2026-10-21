<?php
$this->load->view("layout/header");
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

</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Hourly OEE Monitoring Report
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="datefilter row mb-3">
                <div class="col-md-3"></div>
				<div class="col-md-3">
                    <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
                </div>
				<div class="col-md-3">
					<div class="form-group">
						<select class="form-control m-input" name="resource_id" id="resource_id">
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($machine_list) && $machine_list[0]->location_id == $l_row->location_id ? 'selected' : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-2">
					<select class="form-control m-input" name="shift" id="shift">
						<option value=""> -- All Shift -- </option>
						<?php if(!empty($shift_list)) : ?>
							<?php foreach ($shift_list as $skey => $s_row)  : ?>
								<option value="<?=($s_row->shift_name);?>" ><?=($s_row->shift_name);?>(<?=(date('h:i a',strtotime($s_row->start_time)));?> - <?=(date('h:i a',strtotime($s_row->end_time)));?>)</option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div> 
				<div class="col-md-1">
					<div class="form-group">
						<button class="btn default applydatefilter ml-4">Apply</button>
					</div>
				</div>
			</div>
            <div class="table-responsive">
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th id="actionCol">Date</th><!-- id="actionCol" -->
                            <th>Hour Range</th> 
                            <th>Shift </th>
                            <th>Machine ID</th>
                            <th id="mxwidcol">Machine Name</th>
                            <th id="mxwidcol">Model</th>
                            <th>Up Time (Min)</th>
                            <th>Downtime (Min)</th>
                            <th>Available Minutes</th>
                            <th>Plan  Production</th>
                            <th>Actual Production</th>
                            <th>Rejections</th>
                            <th>Availability</th>
                            <th>Performance</th>
                            <th>Quality</th>
                            <th>OEE</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- downtime reason model -->
<div class="modal fade" id="downtimeReasonModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Downtime Reason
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

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- @Nilesh@24012025 date-range-filter apply -->
<script>
    // Set default start and end dates to the last 7 days
    var start = moment().set('hour', 0).set('minute', 0); // 7 days ago at midnight
    var end = moment().set('hour', 23).set('minute', 59); // Today at 11:59 PM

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
    var table_alert = "<?=(isset($table_alert) && $table_alert != '' ? $table_alert : '');?>";

    $('#monthyear').on('change', function() {
        updateDatepicker();
    });
    $('.applydatefilter').on('click',function(e){
		e.preventDefault();
        if(table_alert != ''){
            alert(table_alert);
        }else{
		    ajaxTableLoad();
        }
	});

    $(document).ready(function() {
        if(table_alert != ''){
            alert(table_alert);
        }else{
            ajaxTableLoad();
        }
    });
    function ajaxTableLoad(is_filter = null) {
        var machine_id = $("#resource_id").find("option:selected").val();
		var fromdate = $('input[name=fromdate').val();
        var todate = $('input[name=todate').val();
        var shift = $("#shift").find("option:selected").val();

        $('#sample_1').DataTable().destroy();
        $('#sample_1').dataTable({
            scrollY: '500px', /* Adjust as needed */
            scrollX: true,
            scrollCollapse: true,
            order: [],
            dom: 'lBfrtip',
            scrollX: true,
            buttons: [
                'excel'
            ],
            pageLength: 10,
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                // 'url': site_url + 'admin/digital-twin-new/machines-filter',
                'url': site_url + 'admin/things-connect/hourly-plan-production/report-filter',
                'data': function(data) {
                    data.fromdate = fromdate,
                    data.todate = todate,
                    data.machine_id = machine_id,
                    data.shift = shift
                }
            },
            'columns': [
                {data: 'shift_date'},
                {data: 'Hourr'},
                {data: 'shift'},
                {data: 'machine_id'},
                {data: 'machine_name'},
                {data: 'Model'},
                {data: 'uptime'},
                {data: 'down'},
                {data: 'am'},
                {data: 'pp'},
                {data: 'ap'},
                {data: 'Rej'},
                {data: 'A'},
                {data: 'P'},
                {data: 'Q'},
                {data: 'OEE'},
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if (detail.machine_id && detail.machine_id) {
                            // html_action += `<a href="${detail.machine_id}" class=" ml-2" target="_blank" rel="noopener noreferrer" title="Qrcode" style="padding: 15px 10px 12px 10px;"><img src="${detail.machine_id}" width="30"></a>`;
							html_action += `<a class="btn action_btn editModal" data-id="${detail.down}" data-id2="${detail.Hourr}" data-id3="${detail.shift_date}" rel="${detail.machine_id}" href="javascript:void(0)" title="Planned Downtime Add" ><i class="flaticon-edit-1"></i></a>`;
                        }
                        return html_action;
                    },
                },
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

				// avg function 
				var avgVal = function(columnIndex) {
					// Get all data in the column
                    var columnData = api.column(columnIndex).data();

                    // Filter out 0 or less values
                    var filteredData = columnData.filter(function(value) {
                        return intVal(value) > 0;
                    });

                    // Calculate the total sum of the filtered data
                    var total = filteredData.reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    // Calculate the average by dividing by the number of non-zero entries
                    var average = filteredData.length > 0 ? (total / filteredData.length) : 0;

                    return average;
				};
				// end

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
                $(api.column(6).footer()).html(samVal(6).toFixed(2));
				$(api.column(7).footer()).html(samVal(7).toFixed(2));
				$(api.column(8).footer()).html(samVal(8).toFixed(2));
				$(api.column(9).footer()).html(samVal(9).toFixed(2));
				$(api.column(10).footer()).html(samVal(10).toFixed(2));
				$(api.column(11).footer()).html(samVal(11).toFixed(2));
				$(api.column(12).footer()).html(avgVal(12).toFixed(2));
                $(api.column(13).footer()).html(avgVal(13).toFixed(2));
                $(api.column(14).footer()).html(avgVal(14).toFixed(2));
                $(api.column(15).footer()).html(avgVal(15).toFixed(2));
			}
        });
    }

    // downtime insert model 
	$("#sample_1").on("click", ".editModal", function(){
		var total_downtime = $(this).attr("data-id");
		var hours = $(this).attr("data-id2");
		var resource_id = $(this).attr("rel");
		var fromdate = $(this).attr("data-id3");
		$.ajax({
			type: 'get',
			url: site_url+'admin/things_connect/ThingsConnectReportController/downtimeAdd',
			data:{resource_id:resource_id,fromdate:fromdate,total_downtime:total_downtime,hours:hours},   
			success:function(data){
			$(".rejection_div").html(data);
				$('#downtimeReasonModel').modal('toggle');
			}
		});
  	});
    // end

</script>