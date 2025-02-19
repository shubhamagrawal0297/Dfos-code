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
                    	<?=($report_name);?>
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
                <div class="col-md-4"></div>
				<div class="col-md-2">
                    <label>Date</label>
                    <div class='input-group date' id='datefilter'>
                        <input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=date('Y-m-d');?>" readonly  placeholder="YYYY-MM-DD"/>
                        <span class="input-group-addon">
                            <i class="la la-calendar"></i>
                        </span>
                    </div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input" name="resource_id" id="resource_id" >
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($machine_array) && is_array($machine_array) && in_array($l_row->location_id,$machine_array) ? "selected" : ($machine_id == $l_row->location_id ? "selected" : ""));?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
						<!-- <label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label> -->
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
						<button class="btn default applydatefilter ">Apply</button>
					</div>
				</div>
			</div>
			<div class="m-portlet__body pt-0">
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="table-responsive">
					<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>
								<th>Shift Date</th>
								<th>Report DateTime</th>
                                <th>Shift</th>
								<th>Machine Id</th>
								<th>Machine Name</th>
                                <th>Model Id</th>
								<th>Model Name</th>
								<th>IdealCycleTime</th>
								<th>Per Minute IdealCycleTime</th>
								<th>Available Minute</th>
								<th>NPA</th>
								<th>Uptime</th>
								<th>Downtime</th>
								<th>Plan Production</th>
								<th>Actual Production</th>
                                <th>Active Multipler</th>
                                <th>ICT Frequency</th>
                                <th>Cavity Weight</th>
                                <th>Machine Production</th>
                                <th>CreatedAt</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<!-- @Nilesh@24012025 date-range-filter apply -->

<!-- end -->
<script type="text/javascript">
	$("#resource_id").select2({placeholder:"Select Resources"});
	
	$("#datefilter").datepicker({
        format: 'yyyy-mm-dd',
        // startDate: new Date(new_startdate),
        // endDate: new Date(new_enddate),
        keyboardNavigation: false,
        forceParse: false,
        calendarWeeks: true,
        autoclose: true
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
        var fromdate = $("#formdate").val();
		var resource_id = $("#resource_id").find("option:selected").val();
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
                'url': site_url + 'admin/things-connect/partition-data-report-filter',
                'data': function(data) {
                    data.fromdate = fromdate,
					data.resource_id = resource_id,
					data.shift = shift
                }
            },
            'columns': [
                {data: 'shift_date'},
				{data: 'report_datetime'},
                {data: 'shift'},
				{data: 'machine_id'},
				{data: 'machine_name'},
				{data: 'model_id'},
				{data: 'model_name'},

				{data: 'ideal_cycle_time',className: 'text-right'},
				{data: 'per_min_ideal_cycle_time_min',className: 'text-right'},
				{data: 'available_minutes',className: 'text-right'},
				{data: 'npa',className: 'text-right'},
                {data: 'uptime',className: 'text-right'},
                {data: 'downtime',className: 'text-right'},
                {data: 'plan_production',className: 'text-right'},
                {data: 'actual_production',className: 'text-right'},
                {data: 'active_multipler',className: 'text-right'},
                {data: 'ict_frequency',className: 'text-right'},
                {data: 'cavity_weight',className: 'text-right'},
                {data: 'machine_production',className: 'text-right'},
				{data: 'created_at'}
                
            ]
        });
    }

	
</script>