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
			<div class="row mb-3">
				<div class="col-md-4">
					<h5><?=(!empty($module_data) ? $module_data->module_name.' / ' : '');?>Shift Dashboard</h5>
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-md-1"></div>
				<div class="col-md-2">
					<label>Quarter</label>
					<select class="form-control m-input" id="quarter_table" style="width:100%;margin-left: 5px;" >
                        <option value="current_q" selected >Current Quarter</option>
                        <?php if(!empty($quarter_data)){
                            foreach ($quarter_data as $qtkey => $qtval) { 
                                $printQ = "";
                                if($qtval->qtr_q == 'q1'){
                                    $printQ = "Q1-January,February,March-".$qtval->qtr_year;
                                }else if($qtval->qtr_q == 'q2'){
                                    $printQ = "Q2-April,May,June-".$qtval->qtr_year;
                                }else if($qtval->qtr_q == 'q3'){
                                    $printQ = "Q3-July,August,September-".$qtval->qtr_year;
                                }else{
                                    $printQ = "Q4-October,November,December-".$qtval->qtr_year;
                                }
                             ?>
                                <option value="<?=$qtval->qtr_q;?>" data-id="<?=$qtval->qtr_year;?>" ><?=$printQ;?></option>
                            <?php }
                        } ?>
                    </select>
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
				<div class="col-md-3">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input m-select2" name="resource_id" id="resource_id" style="width:100%;" multiple >
							<?php if(!empty($location_list)) : ?>
								<?php foreach ($location_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($location_list) && $location_list[0]->location_id == $l_row->location_id ? 'selected' : '');?>  ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
						<label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<label>Shift</label>
						<select class="form-control m-input m-select2" name="shift_id" id="shift_id" style="width:100%;" >
							<?php if(!empty($shift_data)) : ?>
                                <?php foreach ($shift_data as $key => $s_row)  :
                                    $begintime = date("H:i:s",strtotime($s_row->start_time));
                                    $endtime = date("H:i:s",strtotime($s_row->end_time));
                                ?>
                                <!--  <?=($shift_data[0]->shift_id == $s_row->shift_id ? 'selected' : '');?> -->
                                    <option value="<?=($s_row->shift_id);?>" <?=($current_time >= $begintime && $current_time <= $endtime ? "selected" : "" );?> ><?=($s_row->shift_name);?></option>
                                <?php endforeach;?>
                            <?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-1 mt-2">
					<button class="btn default applydatefilter mt-4">Apply</button>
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
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
    $('#resource_id').select2({
		placeholder:"Select Resource"
    });
    $('#shift_id').select2({
		placeholder:"Select Shift"
    });

    var start = moment().set('hour', 0).set('minute',0);	//moment().subtract(29, 'days');	//To pass default one month
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
    }
    var today = new Date();
    var quarter = Math.floor((today.getMonth() + 3) / 3);
    if(quarter == 4){
        var start_data = '01.10.'+today.getFullYear();
        var end_data = '31.12.'+today.getFullYear();
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");
    }else if(quarter == 3){
        var start_data = '01.07.'+today.getFullYear;
        var end_data = '30.09.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");
    }else if(quarter == 2){
        var start_data = '01.04.'+today.getFullYear;
        var end_data = '30.06.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");
    }else{
        var start_data = '01.01.'+today.getFullYear;
        var end_data = '31.03.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");
    }
    $('#datepicker_todate').daterangepicker({
    	alwaysShowCalendars: true,
        startDate: start,
        endDate: end,
        maxDate : new_enddate,
        minDate : new_startdate,
        autoUpdateInput: false,
        locale: {
		  	cancelLabel: 'Clear'
		},
    }, cb);
    cb(start, end);

    $('#datepicker_todate span').html(new_startdate.format('MMMM D, YYYY') + ' - ' + new_enddate.format('MMMM D, YYYY'));
    $('#fromdate').attr('value', new_startdate.format('MM/DD/YYYY'));
    $('#todate').attr('value', new_enddate.format('MM/DD/YYYY'));


	$("#quarter_table").on("change", function(){
		var quarter_hour = $(this).find(":selected").data('id');
        var quarter_year = $(this).find(":selected").data('id2');
        var start_data = moment();   //moment().subtract(29, 'days');    //To pass default one month
        var end_data = moment();
        if(quarter_hour == 'q4'){
            var start_data = '01.10.'+quarter_year;
            var end_data = '31.12.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q3'){
            var start_data = '01.07.'+quarter_year;
            var end_data = '30.09.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q2'){
            var start_data = '01.04.'+quarter_year;
            var end_data = '30.06.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q1'){
            var start_data = '01.01.'+quarter_year;
            var end_data = '31.03.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else{
            var today = new Date();
            var quarter = Math.floor((today.getMonth() + 3) / 3);
            if(quarter == 4){
                var start_data = '01.10.'+today.getFullYear();
                var end_data = '31.12.'+today.getFullYear();
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else if(quarter == 3){
                var start_data = '01.07.'+today.getFullYear;
                var end_data = '30.09.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else if(quarter == 2){
                var start_data = '01.04.'+today.getFullYear;
                var end_data = '30.06.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else{
                var start_data = '01.01.'+today.getFullYear;
                var end_data = '31.03.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }
        }
        $('#datepicker_todate').daterangepicker({
            startDate: start,
            endDate: end,
            maxDate : new_enddate,
            minDate : new_startdate,
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        }, cb);
        $('#datepicker_todate span').html(new_startdate.format('MMMM D, YYYY') + ' - ' + new_enddate.format('MMMM D, YYYY'));

	    $('#fromdate').attr('value', new_startdate.format('MM/DD/YYYY'));
	    $('#todate').attr('value', new_enddate.format('MM/DD/YYYY'));
	});
</script>
<script type="text/javascript">
	$('document').ready(function(){
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	$("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#resource_id > option").prop("selected", "selected");
            $("#resource_id").trigger("change");
	    }else{
	    	$("#resource_id").val('').change();
	    }
	});
	function filterReport(){
		var resource_id = $("#resource_id").val();
		var quarter_table = $("#quarter_table").val();
		var quarter_year = $("#quarter_table").find(":selected").data('id');
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();

		var shift_id = $("#shift_id").find("option:selected").val();
		if(!shift_id && shift_id != ""){
			alert("Please select shift");
		}
		if(!resource_id && resource_id != ""){
			alert("Please select Resource");
		}
		if(shift_id != "" && resource_id != ""){
			$.ajax({
				type: 'GET',
				url: site_url+"admin/alarms/iot/IOTReportController/filterShiftReport",
				data : {resource_id:resource_id,shift_id:shift_id,fromdate:fromdate,todate:todate,quarter_table:quarter_table,quarter_year:quarter_year},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
	}
</script>