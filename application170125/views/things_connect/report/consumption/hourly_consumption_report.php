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
		<div class="m-portlet__body">
			<div class="datefilter row">
				<div class="col-md-3">
                    <h3 class="m-head-title"><?=(!empty($report_data) && $report_data->report_name != '' ? $report_data->report_name : 'Hourly Consumption Report');?></h3>
				</div>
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
                                <option value="<?=$qtval->qua_table;?>" data-id="<?=$qtval->qtr_q;?>" data-id2="<?=$qtval->qtr_year;?>" ><?=$printQ;?></option>
                            <?php }
                        } ?>
                    </select>
                </div>
				<div class="col-md-2">
					<!-- <label>Date</label> -->
                    <div class='input-group date' id='datefilter'>
                        <input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('m/d/Y',strtotime($fromdate)) : date('m/d/Y') );?>" readonly  placeholder="MM/DD/YYYY"/>
                        <span class="input-group-addon">
                            <i class="la la-calendar"></i>
                        </span>
                    </div>
				</div>
                <div class="col-md-2">
                    <div class="form-group">
                        <select class="form-control m-input m-select2" id="location_id" name="location_id" >
                            <?php if(!empty($machine_list)) : ?>
                                <?php foreach ($machine_list as $key => $value): ?>
                                    <option value="<?=$value->location_id;?>" <?=$machine_list[0]->location_id == $value->location_id ? 'selected' : '';?> ><?=$value->location_id;?> - <?=$value->location_name;?></option>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <!-- <label>Shift</label> -->
                    <select class="form-control m-input" name="shift" id="shift">
                        <option value=""> -- All Shift -- </option>
                        <?php if(!empty($shift_list)) : ?>
                            <?php foreach ($shift_list as $skey => $s_row)  : ?>
                                <option value="<?=($s_row->shift_id);?>" ><?=($s_row->shift_name);?>(<?=(date('h:i a',strtotime($s_row->start_time)));?> - <?=(date('h:i a',strtotime($s_row->end_time)));?>)</option>
                            <?php endforeach;?>
                        <?php endif; ?>
                    </select>
                </div>
				<div class="col-md-1">
					<div class="form-group">
						<button class="btn default applydatefilter">Apply</button>
					</div>
				</div>
			</div>
			<div id="filter_div" class="table-responsive"></div>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $("#quarter_table").select2();
    $("#shift").select2();
    $("#location_id").select2({placeholder:"Select Machine"});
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

    $("#datefilter").datepicker({
        format: 'dd-mm-yyyy',
        startDate: new Date(new_startdate),
        endDate: new Date(new_enddate),
        keyboardNavigation: false,
        forceParse: false,
        calendarWeeks: true,
        autoclose: true
    });
    $("#quarter_table").on("change", function(){
        $("#datefilter").datepicker('destroy');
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
        $("#datefilter").datepicker({
            format: 'dd-mm-yyyy',
            setDate: new Date(start_data),
            startDate: new Date(new_startdate),
            endDate: new Date(new_enddate),
            keyboardNavigation: false,
            forceParse: false,
            calendarWeeks: true,
            autoclose: true
        });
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
	function filterReport(){
		var fromdate = $('input[name=formdate').val();
		// var todate = $('input[name=todate').val();
        var shift = $("#shift").val();
        var location_id = $("#location_id").find("option:selected").val();
		var quarter_table = $("#quarter_table").find("option:selected").val();
		$.ajax({
			type: 'get',
			url: site_url+"admin/computervision/ThingsConnectReportController/iotConsumptionReportHourlyFilter",
			data : {location_id:location_id,fromdate:fromdate,quarter_table:quarter_table,shift_id:shift},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}
</script>