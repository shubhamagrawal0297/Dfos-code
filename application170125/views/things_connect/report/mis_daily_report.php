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
	h3.m-head-title{
		display: table-cell;
	    vertical-align: middle;
	    font-size: 1.3rem;
	    font-weight: 500;
	    font-family: Roboto;
	}
	div.m-demo__preview{
		border: none !important;
		padding: 0 !important;
		padding-top: 10px !important;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
           <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;">
                    <h3 class="m-portlet__head-text">
                        <h3 class="m-head-title"><?=(!empty($report_data) && $report_data->report_name != '' ? $report_data->report_name : 'Daily MIS Production Report');?></h3>
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row">
				<div class="col-md-2">
                    <!-- <label>Quarter</label> -->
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
                                <option value="<?=$qtval->table_name_quarter_name;?>" data-id="<?=$qtval->qtr_q;?>" data-id2="<?=$qtval->qtr_year;?>" ><?=$printQ;?></option>
                            <?php }
                        } ?>
                    </select>
                </div>
				<div class="col-md-4">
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
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($resource_id) && $resource_id == $l_row->location_id ? "selected" : (!empty($machine_list) && $machine_list[0]->location_id == $l_row->location_id ? 'selected' : ''));?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-1">
					<div class="form-group">
						<button class="btn default applydatefilter">Apply</button>
					</div>
				</div>
			</div>
			<div id="filter_div" class="table-responsive" >
				
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	$("#quarter_table").select2();
	$("#resource_id").select2({placeholder: "Select Resource"});
	var start = moment().set('hour', 0).set('minute',0);	//moment().subtract(29, 'days')
	// var start = moment().subtract(0, 'days');	//moment().subtract(29, 'days');	
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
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

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
        
    }else if(quarter == 3){
        var start_data = '01.07.'+today.getFullYear;
        var end_data = '30.09.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
    }else if(quarter == 2){
        var start_data = '01.04.'+today.getFullYear;
        var end_data = '30.06.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");

    }else{
        var start_data = '01.01.'+today.getFullYear;
        var end_data = '31.03.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
    }
    $('#datepicker_todate').daterangepicker({
    	format: 'dd-mm-yyyy',
        changeMonth: true,
		changeYear: true,
    	alwaysShowCalendars: true,
        startDate: startNew,
        endDate: startNew,
        maxDate : new_enddate,
        minDate : new_startdate,
        autoUpdateInput: false,
        locale: {
		  	cancelLabel: 'Clear'
		},
    }, cb);
    cb(start, end);
    $('#datepicker_todate span').html(startNew.format('DD-MM-YYYY') + ' - ' + startNew.format('DD-MM-YYYY'));
    $('#fromdate').attr('value', startNew.format('MM/DD/YYYY'));
    $('#todate').attr('value', startNew.format('MM/DD/YYYY'));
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
        	format: 'dd-mm-yyyy',
        	changeMonth: true,
			changeYear: true,
            startDate: start,
            endDate: end,
            maxDate : new_enddate,
            minDate : new_startdate,
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        }, cb);
        $('#datepicker_todate span').html(new_startdate.format('DD-MM-YYYY') + ' - ' + new_enddate.format('DD-MM-YYYY'));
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
	// $(document).on('change', '#resource_id', function() {
	// 	var resource_id = $(this).val();
	// 	if(resource_id) {
	// 		$.ajax({
	// 			type: 'GET',
	// 			url: site_url+"admin/computervision/ComputerVisionController/getBooleanTagVirtualOn",
	// 			data : {resource_id:resource_id, report_type:'boolean'},
	// 			success: function (data){
	// 				$('#tag_id').empty();
	// 				$.each(JSON.parse(data), function(key, value) {
	// 					$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" >" + value.tag_type+ "</option>");
	// 				});
	// 			}
	// 		});
	// 	}
	// });
	$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		if(resource_id) {
			// $('#tag_id').empty();
			$('#quarter_table').empty();
			$("#quarter_table").append('<option value="current_q" selected >Current Quarter</option>');
			$.ajax({
				type: 'GET',
				url: site_url+"admin/computervision/IOTReportControllerNew/tags_quarters_boolean",
				data : {resource_id:resource_id, report_type:'boolean'},
				success: function (data){
					var dataObject = JSON.parse(data);
					/*$.each(dataObject.tags_list, function(key, value) {
						$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\"  >" + value.tag_type+ "</option>");
					});*/
					$.each(dataObject.quarter_data, function(key, value) {
						var printQ = "";
                        if(value.qtr_q == 'q1'){
                            printQ = "Q1-January,February,March-"+value.qtr_year;
                        }else if(value.qtr_q == 'q2'){
                            printQ = "Q2-April,May,June-"+value.qtr_year;
                        }else if(value.qtr_q == 'q3'){
                            printQ = "Q3-July,August,September-"+value.qtr_year;
                        }else{
                            printQ = "Q4-October,November,December-"+value.qtr_year;
                        }
						$('#quarter_table').append("<option value=\""+ value.table_name_quarter_name + "\" data-id=\""+ value.qtr_q + "\" data-id2=\""+ value.qtr_year +"\"  >" + printQ + "</option>");
					});
				}
			});
		}
	});
	function filterReport(){
		var resource_id = $("#resource_id").find("option:selected").val();
		var quarter_table = $("#quarter_table").find("option:selected").val();
		var tag_id = $("#tag_id").find("option:selected").val();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate').val();
		var shift = $("#shift").val();
		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/computervision/ThingsConnectReportController/daily_mis_filter",
				data : {resource_id:resource_id,quarter_table:quarter_table,tag_id:tag_id,fromdate:fromdate,todate:todate,shift_id:shift},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
	}
</script>