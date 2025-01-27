<?php 
	$this->load->view("layout/header");
	$domain_name = parse_url(base_url(), PHP_URL_HOST);
?>

<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}

	/* Status Color*/
	.Pending{
		background: orange;
	}
	.Approved{
		background:green;
		color: white;
	}
	.Rejected{
		background:red;
	}
	.contain_nc{
		background: red;
	}
	.allok{
		background: green;
		color:white;
	}
	/* @Maulik@05062024 formst issue in hourly production mis report*/
	.dataTables_scroll {
		z-index: 1;
	}
	/* end*/
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($report_data) && $report_data->report_name != '' ? $report_data->report_name : 'Hourly Production MIS Report');?>
                    </h3>
                    <!-- <a href="<?=site_url('admin/iot/production/mis/daily/report')?>" class="btn btn-blueButton mt-3" style="float: right;"  >Back</a> -->
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-5"></div>
				<div class="col-md-2">
					<!-- <label>Date</label> -->
					<div class='input-group date' id='datefilter'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('d-m-Y',strtotime($fromdate)) : date('d-m-Y') );?>" readonly  placeholder="DD-MM-YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<!-- <label>Resource</label> -->
						<select class="form-control m-input" name="resource_id" id="resource_id">
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($location_id) && $location_id == $l_row->location_id ? "selected" : (!empty($machine_list) && $machine_list[0]->location_id == $l_row->location_id ? 'selected' : ''));?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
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
				<!-- <div class="col-md-2">
					
				</div> -->
				<div class="col-md-1 ">
					<div class="form-group">
						<button class="btn default applydatefilter ml-4">Apply</button>
					</div>
				</div>
			</div>
			<div id="filter_div" class="table-responsive" >
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th id="actionCol">Date</th><!-- id="actionCol" -->
                            <th>Hour Range</th> 
                            <!-- <th>Production Start</th>  -->
                            <!-- <th>Production End</th>  -->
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
                        </tr>
                    </tfoot>
                </table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	$("#shift").select2();
	$("#resource_id").select2({placeholder:"Select Resource"});
</script>
<script type="text/javascript">
    $("#datefilter").datepicker({
    	format: 'dd-mm-yyyy',
        changeMonth: true,
		changeYear: true,
        // startDate: new Date(new_startdate),
        // endDate: new Date(new_enddate),
        keyboardNavigation: false,
        // format: 'dd/mm/yyyy',
        forceParse: false,
        calendarWeeks: true,
        autoclose: true
    });

    $('.applydatefilter').on('click',function(e){
		e.preventDefault();
		ajaxTableLoad();
	});
    $(document).ready(function() {
        ajaxTableLoad();
    });

    function ajaxTableLoad(is_filter = null) {
        var machine_id = $("#resource_id").find("option:selected").val();
		var fromdate = $('input[name=formdate').val();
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
                'url': site_url + 'admin/oee/production/mis/report-filter',
                'data': function(data) {
                    data.fromdate = fromdate,
                    data.machine_id = machine_id,
                    data.shift = shift
                }
            },
            'columns': [
                {data: 'shift_date'},
                {data: 'Hourr'},
                // {data: 'prod_start'},
                // {data: 'prod_end'},
                {data: 'shift_name'},
                {data: 'machine_id'},
                {data: 'machine_name'},
                {data: 'Model'},
                {data: 'uptime'},
                {data: 'downtime'},
                {data: 'available_minutes'},
                {data: 'plan_production'},
                {data: 'actual_production'},
                {data: 'rejection'},
                {data: 'availability'},
                {data: 'performance'},
                {data: 'quality'},
                {data: 'oee'}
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


</script>