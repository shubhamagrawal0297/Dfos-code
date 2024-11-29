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
				<div class="col-md-4">
					<h5>Single Resource Performance Report</h5>
				</div>
			</div>
			<div class="datefilter row mb-3">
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
				<div class="col-md-3">
					<!-- <label>Date</label> -->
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
						<select class="form-control m-input m-select2" name="resource_id" id="resource_id" >
							<?php if(!empty($location_list)) : ?>
								<?php foreach ($location_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($location_list) && $location_list[0]->location_id == $l_row->location_id ? 'selected' : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<!-- <label>Tag</label> -->
						<select class="form-control m-input m-select2" name="tag_id[]" id="tag_id" multiple>
							<?php if(!empty($tag_list) && $tag_list != false){
								foreach ($tag_list as $tkey => $trow) { ?>
									<option value="tag<?=$trow->tag_id;?>"  selected ><?=$trow->tag_type;?></option>
								<?php }
							} ?>
						</select>
						<label><input type="checkbox" id="checkAll"  name="checkAll" checked > Select All</label>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group mt-2">
						<div class="form-check form-check-inline mt-2">
						  	<input class="form-check-input" type="radio" name="filter_report_type" id="inlineRadio1" value="hourly" checked /><label class="form-check-label pl-0" for="inlineRadio1">Hourly</label>
						</div>
						<div class="form-check form-check-inline mt-2 ml-4">
						  	<input class="form-check-input" type="radio" name="filter_report_type" id="inlineRadio2" value="date" /><label class="form-check-label pl-0" for="inlineRadio2">Date</label>
						</div>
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
	$("#quarter_table").select2();
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": "No Analogue Tags Found!"
	    }
    });

    $('#tag_id').select2({
		placeholder:"Select Tags"
    });
    $('#resource_id').select2({
		placeholder:"Select Tags"
    });
    $("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#tag_id > option").prop("selected", "selected");
            $("#tag_id").trigger("change");
	    }else{
	    	$("#tag_id").val('').change();
	    }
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
</script>
<script type="text/javascript">
	$('document').ready(function(){
		// alert("htest-----");
		// var status_rp = get_tag_list();
		// if(status_rp){
			filterReport();
		// }
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();

		filterReport();
	});

	function filterReport(){
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var report_type = "analog";
		var resource_id = $("#resource_id").val();
		var tag_id = $("#tag_id").val();
		var quarter_table = $("#quarter_table").find("option:selected").val();
		var filter_type = $('input[name="filter_report_type"]:checked').val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/alarms/iot/IOTReportController/iotMultiResourceReportFilter",
			data : {fromdate:fromdate,todate:todate,resource_id:resource_id,report_type:report_type,tag_id:tag_id,filter_type:filter_type,quarter_table:quarter_table},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}
	function get_tag_list(){
		
		return true;
	}

	$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		var report_type = "counter";
		$('#tag_id').empty();
		if(resource_id && resource_id.length  != 0) {
			$.ajax({
				type: 'GET',
				url: site_url+"admin/alarms/iot/IOTReportController/get_tag_new",
				data : {resource_id:resource_id,report_type:report_type},
				success: function (data){	
					$.each(JSON.parse(data), function(key, value) {
						$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" >" + value.tag_type+ "</option>");
					});
					$("#checkAll").prop("checked",true);
					$("#tag_id > option").prop("selected", "selected");
            		$("#tag_id").trigger("change");
				}
			});
		}
	});
</script>