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
	/* end*/
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        IOT Hourly Processed Report
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="row mb-3">
				<div class="col-md-2">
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
				<div class="col-md-2">
					<div class="form-group">
						<!-- <label>Resource</label> -->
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
					<div class="form-group">
						<!-- <label>Tag</label> -->
						<select class="form-control m-input m-select2" name="tag_id[]" id="tag_id" multiple>
							<?php if(!empty($tags_list)) : ?>
								<?php foreach ($tags_list as $tkey => $t_row)  : ?>
									<option value="<?=($t_row->tag_id);?>" <?=(!empty($tags_list) && $tags_list[0]->tag_id == $t_row->tag_id ? 'selected' : '');?> ><?=($t_row->tag_type);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
						<label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label>
					</div>
				</div>
				<div class="col-md-3">
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="<?=(!empty($search_data) && $search_data->formdate != '' ? date('m/d/Y H',strtotime($search_data->formdate)) : '');?>" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="<?=(!empty($search_data) && $search_data->todate != '' ? date('d/m/Y H',strtotime($search_data->todate)) : '');?>"  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<!-- <label>Resource</label> -->
						<select class="form-control m-input" name="shift_id" id="shift_id">
							<?php if(!empty($shift_list)) : ?>
								<option value="all">All</option>
								<?php foreach ($shift_list as $key => $s_row)  : ?>
									<option value="<?=($s_row->shift_id);?>" ><?=($s_row->shift_name);?>(<?=$s_row->start_time;?> - <?=$s_row->end_time?>)</option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-1">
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
	$("#quarter_table").select2();
	$("#shift_id").select2();
	$("#resource_id").select2({placeholder:"Select Resource"});
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
    $('#tag_id').select2({
		placeholder:"Select Tags"
    });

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
    $("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#tag_id > option").prop("selected", "selected");
            $("#tag_id").trigger("change");
	    }else{
	    	$("#tag_id").val('').change();
	    }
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
	$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		if(resource_id) {
			$('#tag_id').empty();
			$('#quarter_table').empty();
			$("#quarter_table").append('<option value="current_q" selected >Current Quarter</option>');
			$("#checkAll").prop( "checked", false );
			$.ajax({
				type: 'GET',
				url: site_url+"admin/alarms/iot/IOTReportController/get_report_data",
				data : {resource_id:resource_id,report_type:"analog"},
				success: function (data){
					var dataObject = JSON.parse(data);
					$.each(dataObject.tags_list, function(key, value) {
						$('#tag_id').append("<option value="+ value.tag_id +" >" + value.tag_type+ "</option>");
					});
					if(dataObject.tags_list.length > 0){
						$("#checkAll").prop( "checked", true );
						$("#tag_id > option").prop("selected", "selected");
            			$("#tag_id").trigger("change");
					}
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
		var shift_id = $("#shift_id").find("option:selected").val();
		var quarter_table = $("#quarter_table").find("option:selected").val();
		if(shift_id == 'all'){
			shift_id = 0;
		}
		var tag_id = $("#tag_id").val();
		// var fromdate = $('input[name=formdate').val();

		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();

		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/alarms/iot/IOTReportController/iotHoulyProcessReportFilter",
				data : {resource_id:resource_id,tag_id:tag_id,fromdate:fromdate,todate:todate,shift_id:shift_id,quarter_table:quarter_table},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
	}
</script>