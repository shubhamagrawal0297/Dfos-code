<?php 
	$this->load->view("layout/header");
	$current_time = date('H:i:s');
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
	.editableCol { display: none; float: left; margin-right: 10px; }
	span.editableCol input { width: 80%; }
	.colEdit,.colSave { margin-top: 5px; float: right; cursor: pointer; }
	span.actualVal {
	    margin-right: 10px;
	    width: 60px;
	    display: block;
	    float: left;
	}
	/* end*/
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-8">
					<h5>Consumption Report</h5>
				</div>
				<div class="col-md-3">
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
					<!-- <div class='input-group date' id='formdatepicker'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=date('m/d/Y');?>" readonly  placeholder="MM/DD/YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div> -->
				</div>
				<!-- <div class="col-md-2" >
					<select class="form-control m-input" id="shift_id">
						<?php if(!empty($shift)) : ?>
							<?php foreach ($shift as $key => $svalue) : ?>
								<?php 
									$begintime = date("H:i:s",strtotime($svalue->start_time));
                                    $endtime = date("H:i:s",strtotime($svalue->end_time)); 
                                ?>
								<option value="<?=$svalue->shift_id;?>" <?=($current_time >= $begintime && $current_time <= $endtime ? "selected" : "" );?> ><?=$svalue->shift_name;?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div> -->
				<div class="col-md-1">
					<button class="btn default applydatefilter">Apply</button>
				</div>
			</div>
			<div id="filter_div"></div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });

    $('#tag_id').select2({
		placeholder:"Select Tags"
    });
    $('#formdatepicker').datepicker({
    	'dateFormat': 'dd-mm-yy',
    	todayBtn: "linked",
    	clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });

    var start = moment().set('hour', 0).set('minute',0);	//moment().subtract(29, 'days');	//To pass default one month
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        console.log('start :'+start.format('MM/DD/YYYY HH'));
        console.log('end :'+end.format('MM/DD/YYYY HH'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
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
</script>
<script type="text/javascript">
	$('document').ready(function(){
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	function filterReport(){
		// var fromdate = $('input[name=formdate').val();
		// var shift_id = $("#shift_id").find("option:selected").val();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/alarms/iot/IOTReportController/consumptionReportFilter",
			data : {fromdate:fromdate,todate:todate},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}
</script>