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
                <div class="m-portlet__head-title" style="width:100%;">
                    <h3 class="m-portlet__head-text">
                        Multi Resource shift Wise Report
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row">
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
                                <option value="<?=$qtval->qua_table;?>" data-id="<?=$qtval->qtr_q;?>" data-id2="<?=$qtval->qtr_year;?>" ><?=$printQ;?></option>
                            <?php }
                        } ?>
                    </select>
				</div>
				<div class="col-md-2">
					<div class='input-group date' id='datefilter'>
                        <input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('m/d/Y',strtotime($fromdate)) : date('m/d/Y') );?>" readonly  placeholder="MM/DD/YYYY"/>
                        <span class="input-group-addon">
                            <i class="la la-calendar"></i>
                        </span>
                    </div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<select class="form-control m-input" name="resource_id[]" id="resource_id" multiple >
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($resource_id) && $resource_id == $l_row->location_id ? "selected" : (!empty($machine_list) && $machine_list[0]->location_id == $l_row->location_id ? 'selected' : ''));?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
						<label><input type="checkbox" id="checkAll" name="checkAll">Select All</label>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<select class="form-control m-input " name="shift_id" id="shift_id">
							<option value="">All Shift</option>
							<?php if(!empty($shift_list)) : ?>
								<?php foreach ($shift_list as $key => $sval): ?>
									<option value="<?=$sval->shift_id;?>"><?=$sval->shift_name;?> (<?=$sval->start_time;?> - <?=$sval->end_time;?>)</option>
								<?php endforeach ?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<select class="form-control m-input " name="operator_id" id="operator_id">
							<option value="">All Operator</option>
							<?php if(!empty($users)) : ?>
								<?php foreach ($users as $key => $uval): ?>
									<option value="<?=$uval->user_id;?>"><?=$uval->firstname;?> <?=$uval->lastname;?>)</option>
								<?php endforeach ?>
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
	$("#resource_id").select2({placeholder:"Select Resources"});
	$("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#resource_id > option").prop("selected", "selected");
            $("#resource_id").trigger("change");
	    }else{
	    	$("#resource_id").val('').change();
	    }
	});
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
	function filterReport(){
		var resource_id = $("#resource_id").val();
		var fromdate = $('input[name=formdate').val();
		var shift_id = $("#shift_id").val();
		var operator_id = $("#operator_id").val();
		var quarter_table = $("#quarter_table").val();
		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/computervision/ThingsConnectReportController/filterShiftMISReport",
				data : {resource_id:resource_id,fromdate:fromdate,shift_id:shift_id,quarter_table:quarter_table,operator_id:operator_id},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
	}
</script>