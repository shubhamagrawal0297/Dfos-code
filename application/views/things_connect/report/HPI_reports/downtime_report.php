<?php $this->load->view("layout/header");?>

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
                    	<?=(!empty($report_data) && $report_data->report_name != '' ? $report_data->report_name : 'Downtime Report');?>
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
                <div class="col-md-3"></div>
				<div class="col-md-2">
					<label>Date</label>
					<div class='input-group date' id='datefilter'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('d-m-Y',strtotime($fromdate)) : date('d-m-Y') );?>" readonly  placeholder="DD-MM-YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input" name="resource_id[]" id="resource_id" multiple>
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($machine_array) && is_array($machine_array) && in_array($l_row->location_id,$machine_array) ? "selected" : ($machine_id == $l_row->location_id ? "selected" : ''));?> > <?=($l_row->location_id);?> - <?=($l_row->location_name);?> </option>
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
			<div class="m-portlet__body pt-0">
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="table-responsive">
					<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>
								<th>Action</th>
								<th id="mxwidcol">Date</th>
								<th id="mxwidcol">Hour</th>
								<th id="mxwidcol">Machine Name</th>
								<th align="right">Uptime</th>
								<th align="right">Available Minutes</th>
								<th align="right">NPA</th>
								<!-- <th>Stop Time</th> -->
								<th>Downtime (mins.)</th>
								<th>Planned Downtime (mins.)</th>
								<th>Downtime Reason</th>
								<th>Station Master</th>
								<th>Remark</th>
								<!-- <th>Mark As No Plan</th> -->
							</tr>
						</thead>
						<tfoot>
							<tr>
								<th>Total</th> <!-- Empty for the action column -->
								<th></th>
								<th></th> <!-- Total will be inserted here for 'hours' -->
								<th></th>
								<th></th> <!-- Total will be inserted here for 'uptime' -->
								<!-- <th></th> -->
								<th></th>
								<th></th>
								<th></th> <!-- Total will be inserted here for 'downtime' -->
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
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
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
     $('#datefilter').datepicker({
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

	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		    ajaxTableLoad();
	});

	$(document).ready(function() {
        ajaxTableLoad();
    });
	
	function ajaxTableLoad(is_filter = null) {
        var fromdate = $('input[name=formdate').val();
		var resource_id = $("#resource_id").val();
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
            // pageLength: 50,
            pageLength: -1,
            paging: false,
            "drawCallback": function(settings) {
                /* $(".resource_status").bootstrapSwitch();
                 $(".batch_status").bootstrapSwitch();
                 $(".location_compatibility").bootstrapSwitch();*/
            },
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/things-connect/downtime-report-filter',
                'data': function(data) {
                    data.fromdate = fromdate,
					data.resource_id = resource_id,
					data.shift = shift
                }
            },
            'columns': [
				{
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if (detail.machine_id && detail.machine_id) {
                            // html_action += `<a href="${detail.machine_id}" class=" ml-2" target="_blank" title="Qrcode" style="padding: 15px 10px 12px 10px;"><img src="${detail.machine_id}" width="30"></a>`;
							html_action += `<a class="btn action_btn editModal" data-id="${detail.downtime}" data-id2="${detail.hours}" data-id3="${detail.shift_date}" rel="${detail.machine_id}" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>`;
                        }
                        return html_action;
                    },
                },
                {data: 'shift_date'},
                {data: 'hours'},
				{data: 'machine_name'},
				{data: 'uptime',className: 'text-right'},
				{data: 'available_minutes',className: 'text-right'},
				{data: 'npa',className: 'text-right'},
			//	{data: 'stoptime',className: 'text-right'},
				{data: 'downtime',className: 'text-right'},
				{data: 'planned_downtime',className: 'text-right'},
				{data: 'reasons_list'},
				{data: 'station_master'},
				{data: 'remark'}
				// {data: 'mark_as_no_plan'},
				// {data: 'machine_id'},
                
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
					var total = api
						.column(columnIndex)
						.data()
						.reduce(function(a, b) {
							return intVal(a) + intVal(b);
						}, 0);

					return total / api.column(columnIndex).data().length;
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
				$(api.column(4).footer()).html(samVal(4).toFixed(2));
				$(api.column(5).footer()).html(samVal(5).toFixed(2));
				$(api.column(6).footer()).html(samVal(6).toFixed(2));
				$(api.column(7).footer()).html(samVal(7).toFixed(2));
				$(api.column(8).footer()).html(samVal(8).toFixed(2));
				// $(api.column(9).footer()).html(samVal(9).toFixed(2));
			}
        });
    }

	// downtime insert model 
	$("#sample_1").on("click", ".editModal", function(){
		var machine_ids = $("#resource_id").val();
		var total_downtime = $(this).attr("data-id");
		var hours = $(this).attr("data-id2");
		var resource_id = $(this).attr("rel");
		var fromdate = $(this).attr("data-id3");
		$.ajax({
			type: 'get',
			url: site_url+'admin/things_connect/ThingsConnectReportController/downtimeAdd',
			data:{resource_id:resource_id,fromdate:fromdate,total_downtime:total_downtime,hours:hours,machine_ids:machine_ids},   
			success:function(data){
			$(".rejection_div").html(data);
				$('#downtimeReasonModel').modal('toggle');
			}
		});
  	});
</script>