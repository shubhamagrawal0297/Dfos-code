<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<div class="row">
				<div class="col-md-6">
					<div class="datefilter row mb-3">
						<div class="col-md-6">
							<h5><strong>User wise Visits</strong></h5>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="row"> 
						<div class="col-md-6"></div>
						<div class="col-md-6">
							<!-- <label>Date</label> -->
							<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
							<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
							<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
							    <i class="fa fa-calendar"></i>&nbsp;
							    <span></span> <i class="fa fa-caret-down"></i>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="filter_div" class="table-responsive">
				<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
					<thead>
						<tr>
							<th>S.No</th>
							<th>Name</th>
							<th>Employee Id</th>
							<th>Visits count</th>
							<th>Department</th>
						</tr>
					</thead>
					<tbody>
						<?php if(!empty($patient_visit)){
							$i_count = 0;
							foreach ($patient_visit as $p_key => $p_row) { $i_count++; ?>
							<tr>
								<td><?=$i_count;?></td>
								<td><?=$p_row->employee_name;?></td>
								<td><?=$p_row->employee_id_no;?></td>
								<td><?=$p_row->total_visit;?></td>
								<td><?=$p_row->department_name;?></td>
							</tr>
							<?php }
						} ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
	var i_active = 0;
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
    var start = moment().set('hour', 0).set('minute',0);	//moment().subtract(29, 'days');	//To pass default one month
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        $('#fromdate').attr('value', start.format('YYYY-MM-DD'));
        $('#todate').attr('value', end.format('YYYY-MM-DD'));
        if(i_active > 0){
        	functionFilterReport();
        }
        i_active++;
    }
    $('#datepicker_todate').daterangepicker({
    	timePicker: true,
    	timePicker24Hour: true,
    	timePickerSeconds: false,
    	timePickerIncrement:30,
    	alwaysShowCalendars: true,
        startDate: start,
        endDate: end,
        autoUpdateInput: false,
        locale: {
		  	cancelLabel: 'Clear'
		},
        ranges: {
           'Today': [moment().set('hour', 0), moment().set('hour', 23)],
           'Yesterday': [moment().subtract(1, 'days').set('hour',0), moment().subtract(1, 'days').set('hour',23)],
           'Last 7 Days': [moment().subtract(6, 'days').set('hour', 0), moment().set('hour', 23)],
           'Last 30 Days': [moment().subtract(29, 'days').set('hour', 0), moment().set('hour', 23)],
           'This Month': [moment().startOf('month').set('hour', 0), moment().endOf('month').set('hour', 23)],
           'Last Month': [moment().subtract(1, 'month').startOf('month').set('hour', 0), moment().subtract(1, 'month').endOf('month').set('hour', 23)]
        }
    }, cb);

    cb(start, end);
    $("#department_id").on("change", function(){
    	functionFilterReport();
    });
    function functionFilterReport(){
    	var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/opd/OPDDashboardController/filterUserWiseVisitsReport",
			data : {fromdate:fromdate,todate:todate},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
    }
</script>
