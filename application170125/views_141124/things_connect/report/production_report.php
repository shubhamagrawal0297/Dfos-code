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
                        <?=(!empty($report_data) && $report_data->report_name != '' ? $report_data->report_name : 'Hourly Rejection Report');?>
                    </h3>
                    <!-- <a href="<?=site_url('admin/iot/production/mis/daily/report')?>" class="btn btn-blueButton mt-3" style="float: right;"  >Back</a> -->
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-3"></div>

				<div class="col-md-2">
				<?php	if ($domain_name != 'devn.dfos.co') : ?>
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
				<?php endif; ?>
                </div>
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
				<!-- <div class="col-md-2">
					<label>Boolean Tags</label>
					<select class="form-control m-input" name="tag_id" id="tag_id">
						<option value=""> -- Select Tag -- </option>
						<?php if(!empty($tag_list)) : ?>
							<?php foreach ($tag_list as $tkey => $t_row)  : ?>
								<option value="tag<?=($t_row->tag_id);?>" <?=(!empty($tag_id) && $tag_id == $t_row->tag_id ? 'selected' : (!empty($tag_list) && $tag_list[0]->tag_id == $t_row->tag_id ? 'selected' : ''));?>><?=($t_row->tag_type);?></option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div> -->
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
				<!-- <div class="col-md-2">
					
				</div> -->
				<div class="col-md-1 ">
					<div class="form-group">
						<!-- <label class="mt-2"><input type="checkbox" name="disp_total" value="1" class="form-group ml-3 disp_total"  /> Display Total</label> -->
						<!-- <label class="mt-2 counter_option" style="display: <?=!empty($tag_list) ? 'contents' : 'none';?>;" ><input type="checkbox" name="disp_counter" value="1" class="form-group ml-3 disp_counter"  /> Display Tag Data</label> -->
						<button class="btn default applydatefilter ml-4">Apply</button>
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
	$("#shift").select2();
	$("#resource_id").select2({placeholder:"Select Resource"});
</script>
<script type="text/javascript">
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
        changeMonth: true,
		changeYear: true,
        startDate: new Date(new_startdate),
        endDate: new Date(new_enddate),
        keyboardNavigation: false,
        // format: 'dd/mm/yyyy',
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
	        changeMonth: true,
    		changeYear: true,
            setDate: new Date(start_data),
            startDate: new Date(new_startdate),
            endDate: new Date(new_enddate),
            // format: 'dd/mm/yyyy',
            keyboardNavigation: false,
            forceParse: false,
            calendarWeeks: true,
            autoclose: true
        });
    });
	$("#tag_id").on("change", function(){
		if($(this).val()){
			// alert($(this).val());
			$(".counter_option").show();
		}else{
			$(".counter_option").hide();
		}
	});

	$('document').ready(function(){
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	/*$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		if(resource_id) {
			$.ajax({
				type: 'GET',
				url: site_url+"admin/computervision/ComputerVisionController/getBooleanTagVirtualOn",
				data : {resource_id:resource_id, report_type:'boolean'},
				success: function (data){
					$('#tag_id').empty();
					$.each(JSON.parse(data), function(key, value) {
						$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" >" + value.tag_type+ "</option>");
					});
				}
			});
		}
	});*/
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
		// var tag_id = $("#tag_id").find("option:selected").val(); tag_id:tag_id,
		var fromdate = $('input[name=formdate').val();
		var shift = $("#shift").val();
		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/computervision/ThingsConnectReportController/productionMISReportFilter",
				data : {resource_id:resource_id,quarter_table:quarter_table,fromdate:fromdate,shift_id:shift},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
		
	}
</script>