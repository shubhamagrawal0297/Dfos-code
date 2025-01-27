<?php $this->load->view("layout/header");?>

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
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-3">
					<h5><?=(!empty($module_label) ? $module_label : '');?></h5>
				</div>
				<div class="col-md-3"></div>
				<div class="col-md-3">
					<!-- <label>Date</label> -->
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<!-- <label>Resource</label> -->
						<select class="form-control m-input" name="resource_id" id="resource_id">
							<?php if(!empty($location_list)) : ?>
								<?php foreach ($location_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($location_list) && $location_list[0]->location_id == $l_row->location_id ? 'selected' : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-1 ">
					<button class="btn default applydatefilter">Apply</button>
				</div>
			</div>
			<div id="filter_div">
				
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
	var message_txt = "";
	<?php if(!empty($report_type) && $report_type == 'analog'){ ?>
		message_txt = "No Analogue Tags Found!";
	<?php } else{ ?>
		message_txt = "No Counter tags Found!";
	<?php } ?>
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": message_txt
	    }
    });

    $('#tag_id').select2({
		placeholder:"Select Tags"
    });

    var start = moment().set('hour', 0).set('minute',0);	//moment().subtract(29, 'days');	//To pass default one month
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        console.log('start :'+start.format('MM/DD/YYYY HH'));
        console.log('end :'+end.format('MM/DD/YYYY HH'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY HH'));
        $('#todate').attr('value', end.format('MM/DD/YYYY HH'));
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
		// alert("htest-----");
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});

	function filterReport(){
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var report_type = "analog";
		var resource_id = $("#resource_id").find("option:selected").val();
		var is_limit_count = 0;
		<?php if($module_label == 'IOT Performance Report'):?>
		if($('[name="is_limit_count"]').prop('checked')) {
			is_limit_count = 1;
		}
		<?php endif;?>
		$.ajax({
			type: 'GET',
			url: site_url+"admin/alarms/iot/IOTReportController/IOTBatchReportFilter",
			data : {fromdate:fromdate,todate:todate,resource_id:resource_id,report_type:report_type,is_limit:is_limit_count},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}
</script>